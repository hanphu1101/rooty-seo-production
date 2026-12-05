"""Dựng snippet WPCode «Vé tham quan · giao diện mới (chế độ thử)» từ bản local.

Chạy: python -X utf8 reports/ve-tham-quan-local/wp/build.py
Ra:   reports/ve-tham-quan-local/wp/wpcode-ve-tham-quan-thu.php  (dán vào WPCode · PHP Snippet · Run Everywhere)

Bản local là nguồn duy nhất: HTML lấy trong <main>, CSS/JS lấy từ assets/, popup đặt vé lấy từ wp/popup-theme.html
(khung popup của theme monatheme, chỗ form CF7 thay bằng shortcode).
"""
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / 'wp' / 'wpcode-ve-tham-quan-thu.php'

# Ảnh local → tên file đã đưa lên Media Library (slug attachment = tên file bỏ .webp)
IMG = {
    'hon-thom/cau-hon': 'cau-hon-sunset-town-tru-cap-treo-hon-thom',
    'hon-thom/aquatopia': 'cong-vien-nuoc-aquatopia-hon-thom-tren-cao',
    'hon-thom/truot-nuoc': 'duong-truot-nuoc-aquatopia-hon-thom',
    'hon-thom/exotica': 'tau-luon-go-moc-xa-thinh-no-exotica-park',
    'hon-thom/cap-treo': 'bai-bien-hang-dua-dao-hon-thom',
    'hon-thom/bai-bien': 'bai-bien-cat-trang-dao-hon-thom',
    'hon-thom/buffet': 'buffet-nha-hang-mango-hon-thom',
    'the/vinwonders': 'toan-canh-vinwonders-phu-quoc',
    'the/safari': 'cong-vinpearl-safari-phu-quoc',
    'the/symphony': 'show-symphony-of-the-sea-sunset-town',
    'the/grand-world': 'nhac-nuoc-kenh-venice-grand-world-phu-quoc',
    'the/seawalker': 'san-ho-di-bo-duoi-day-bien-seawalker',
}


def main_block(path):
    html = path.read_text(encoding='utf-8')
    m = re.search(r'<main class="rt-ticket-[a-z]+".*?</main>', html, flags=re.S)
    return m.group(0)


def wp_links(html):
    for local, slug in IMG.items():
        html = re.sub(r'(?:\.\./\.\./)?photos/' + re.escape(local) + r'\.webp', '{{IMG:' + slug + '}}', html)
    assert 'photos/' not in html, 'còn ảnh chưa có trên Media Library'
    html = html.replace('href="san-pham/ve-cap-treo-hon-thom/"', 'href="/san-pham/ve-cap-treo-hon-thom/?giao_dien=moi"')
    html = html.replace('href="../../"', 'href="/ve-tham-quan/?giao_dien=moi"')
    return html


catalog = wp_links(main_block(ROOT / 'index.html'))
detail = wp_links(main_block(ROOT / 'san-pham' / 've-cap-treo-hon-thom' / 'index.html'))
css = (ROOT / 'assets' / 'ticket.css').read_text(encoding='utf-8')
js = (ROOT / 'assets' / 'ticket.js').read_text(encoding='utf-8')
popup = (ROOT / 'wp' / 'popup-theme.html').read_text(encoding='utf-8')

# Giá trong bản local, để so với trường ACF của sản phẩm (báo cho admin nếu web đã đổi giá)
gia = {}
for combo, body in re.findall(r'<article class="rt-pack" data-combo="([^"]+)"(.*?)</article>', detail, flags=re.S):
    a = re.search(r'data-type="adult" data-price="(\d+)"', body).group(1)
    c = re.search(r'data-type="child" data-price="(\d+)"', body).group(1)
    gia[combo] = (int(a), int(c))
gia_php = ',\n\t\t'.join("'%s' => array( %d, %d )" % (k.replace("'", "\\'"), a, c) for k, (a, c) in gia.items())

for name, block in (('catalog', catalog), ('detail', detail), ('css', css), ('js', js), ('popup', popup)):
    assert '\nRTVTQ;' not in block, name

php = f"""<?php
/**
 * Rooty · Vé tham quan giao diện mới — CHẾ ĐỘ THỬ (chỉ hiện khi link có ?giao_dien=moi).
 *
 * Trang: /ve-tham-quan/ (trang 286) và /san-pham/ve-cap-treo-hon-thom/ (sản phẩm 558), chỉ bản tiếng Việt.
 * Khách vào link thường vẫn thấy giao diện cũ. Link ?giao_dien=moi gắn noindex, canonical giữ link thật.
 * Giữ header, menu, chân trang, wp_head/wp_footer của theme (Rank Math schema, GTM, WPML, WP Rocket…).
 * Nút «Thanh toán ngay» gọi đúng luồng đặt vé của theme: created_order_fake → popup CF7 66867 → trang thanh toán.
 * CSS/JS chỉ in trên 2 trang này.
 *
 * Nguồn: reports/ve-tham-quan-local/ (bản local) · dựng lại bằng wp/build.py, KHÔNG sửa tay file này.
 * WPCode: PHP Snippet · Run Everywhere.
 */
function rooty_vtq_bat() {{
	return isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
}}

function rooty_vtq_anh( $html ) {{
	return preg_replace_callback( '/\\{{\\{{IMG:([a-z0-9-]+)\\}}\\}}/', function ( $m ) {{
		$a = get_page_by_path( $m[1], OBJECT, 'attachment' );
		return $a ? esc_url( wp_get_attachment_url( $a->ID ) ) : '';
	}}, $html );
}}

add_action( 'template_redirect', function () {{
	if ( ! rooty_vtq_bat() || ( defined( 'ICL_LANGUAGE_CODE' ) && 'vi' !== ICL_LANGUAGE_CODE ) ) {{
		return;
	}}
	$id = get_queried_object_id();
	if ( is_page( 286 ) ) {{
		$trang = 'catalog';
	}} elseif ( is_singular( 'product' ) && 558 === $id ) {{
		$trang = 'detail';
	}} else {{
		return;
	}}
	add_filter( 'rank_math/frontend/robots', function ( $r ) {{
		$r['index'] = 'noindex';
		return $r;
	}} );

	// So giá bản mới với giá gói trong sản phẩm (ACF). Lệch thì chỉ người quản trị thấy cảnh báo.
	$lech = array();
	if ( 'detail' === $trang && function_exists( 'get_field' ) ) {{
		$gia = array(
		{gia_php}
		);
		foreach ( array( 'type_product_ticket', 'type_product_tour', 'type_product_combo' ) as $f ) {{
			$rows = get_field( $f, $id );
			if ( ! is_array( $rows ) || ! $rows ) {{
				continue;
			}}
			foreach ( $rows as $r ) {{
				$ten = trim( (string) ( $r[ 'title_' . $f ] ?? '' ) );
				$nl  = (int) ( $r[ 'price_' . $f ] ?? $r[ 'price_by_' . $f ] ?? 0 );
				$te  = (int) ( $r[ 'price_child_' . $f ] ?? 0 );
				if ( ! isset( $gia[ $ten ] ) ) {{
					$lech[] = 'Gói «' . $ten . '» có trong sản phẩm nhưng chưa có trong giao diện mới';
				}} elseif ( $gia[ $ten ] !== array( $nl, $te ) ) {{
					$lech[] = 'Gói «' . $ten . '»: sản phẩm ' . $nl . ' / ' . $te . ', giao diện mới ' . $gia[ $ten ][0] . ' / ' . $gia[ $ten ][1];
				}}
			}}
			break;
		}}
	}}

	get_header();
	if ( $lech && current_user_can( 'edit_products' ) ) {{
		echo '<div style="background:#fff4c2;border:1px solid #e0b400;padding:10px 16px;font-size:14px">Chỉ quản trị thấy · giá lệch, cần dựng lại snippet: ' . esc_html( implode( ' · ', $lech ) ) . '</div>';
	}}
	if ( 'catalog' === $trang ) {{
		echo rooty_vtq_anh( <<<'RTVTQ'
{catalog}
RTVTQ
		);
	}} else {{
		echo rooty_vtq_anh( <<<'RTVTQ'
{detail}
RTVTQ
		);
		// Khối ẩn cho JS đặt vé của theme (default.js) + popup xác nhận đơn
		?>
<div class="rt-theme-bridge" hidden>
	<input type="hidden" class="m-product-id-default" value="<?php echo (int) $id; ?>">
	<div class="m-tour-class" data-no-price="Liên hệ" data-currency="đ" data-purchased="">
		<input type="text" class="m-date-start" value="">
		<input type="number" class="m-quantity-people" value="1">
		<input type="number" class="m-quantity-child" value="0">
		<span class="price-main-combo" data-price_total=""></span>
		<div class="spc-item active"><p class="text m-tour" data-price="" data-price-child="" data-price-surcharge="" data-note-type="" data-price-old=""></p></div>
		<a href="javascript:;" class="m-contact-product" data-action="checkout" data-submit-button="Xác nhận thông tin"></a>
	</div>
</div>
		<?php
		$popup = <<<'RTVTQ'
{popup}
RTVTQ;
		echo strtr( $popup, array(
			'{{{{CF7}}}}'   => do_shortcode( '[contact-form-7 id="66867"]' ),
			'{{{{TITLE}}}}' => esc_html( get_the_title( $id ) ),
			'{{{{THUMB}}}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
		) );
	}}
	?>
<style id="rt-ticket-css">
<?php echo <<<'RTVTQ'
{css}
RTVTQ;
?>
</style>
<script id="rt-ticket-js">
<?php echo <<<'RTVTQ'
{js}
RTVTQ;
?>
</script>
<?php if ( 'detail' === $trang ) : ?>
<script id="rt-ticket-checkout">
/* Nối nút «Thanh toán ngay» vào luồng đặt vé của theme (default.js · .m-contact-product) */
document.addEventListener('rt:checkout', function (e) {{
	var $ = window.jQuery, d = e.detail, box = $ && $('.rt-theme-bridge');
	if (!box || !box.find('.m-contact-product').length) return;
	e.preventDefault();
	box.find('.m-date-start').val(d.dateStart.split('/').reverse().join('/')); // dd/mm/yyyy → yyyy/mm/dd như datepicker theme
	box.find('.m-quantity-people').val(d.qtyAdult);
	box.find('.m-quantity-child').val(d.qtyChild);
	box.find('p.m-tour').text(d.typeCombo)
		.data('price', Number(d.priceAdult)).data('price-child', Number(d.priceChild)).data('price-surcharge', '');
	box.find('.price-main-combo').attr('data-price_total', d.total);
	$("[data-name='your-name'] input").val(d.name);
	$("[data-name='your-tel'] input").val(d.phone);
	$("[data-name='your-email'] input").val(d.email);
	box.find('.m-contact-product').trigger('click');
}});
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
}}, 99 );
"""

OUT.write_text(php, encoding='utf-8', newline='\n')
print(OUT, len(php), 'ký tự ·', len(gia), 'gói:', ', '.join(gia))
