"""Bộ màu mới cho toàn web rootytrip.com (xanh ngọc · vàng · hồng cam — chị Hân gửi mẫu 09/12/2026).

Cách làm: không sửa file theme, không thêm lớp CSS đè. Khi xem bằng ?mau=moi, máy chủ đổi mã màu cũ → mã màu mới ngay trong
HTML trả về: CSS liên kết của rootytrip.com (thay <link> bằng <style> cùng vị trí, đã đổi màu, lưu tạm 1 ngày), mọi khối <style>,
thuộc tính style="" và fill/stroke của SVG. Thứ tự và độ ưu tiên CSS giữ nguyên như cũ → không vỡ bố cục.
(Bản đầu dùng lớp CSS đè !important làm đảo ưu tiên: dải cam kết trang chủ .as.bg-white thành nền xanh đậm → bỏ.)
Đầu ra: wpcode-bo-mau-moi.php (WPCode PHP · Run Everywhere) — CHẾ ĐỘ THỬ: chỉ chạy khi link có ?mau=moi
(link có tham số không bị WP Rocket lưu cache; JS giữ ?mau=moi khi bấm sang trang khác).
Chạy: python -X utf8 reports/bo-mau-moi/build.py
"""
from pathlib import Path

ROOT = Path(__file__).parent

# Màu cũ → màu mới. Màu trong ảnh mẫu (#5ED3B4 · #F2C94C · #F08A7E trên nền #13232B) được làm đậm hơn để đọc rõ trên nền trắng.
DOI = {
    # xanh lá-ngọc chính → xanh ngọc
    '#299683': '#12a594', '#289683': '#12a594', '#389683': '#12a594', '#2e9d92': '#12a594', '#4ab19c': '#2fbfa5',
    '#2d7d6f': '#0e8577',
    # xanh đậm (header, footer, tiêu đề) → xanh ngọc đậm
    '#065749': '#123b45', '#1e6b5d': '#18505a', '#1b4d3e': '#123b45', '#0d5a49': '#123b45', '#0a493d': '#0f3139',
    '#06372f': '#0c2830', '#24302d': '#13232b', '#45544f': '#3b5058', '#5a6864': '#4e6168',
    # nền nhạt
    '#eaf5f3': '#eaf8f5', '#e6eeed': '#e7f4f1', '#e3ebe8': '#e4f2ef', '#dfe5e1': '#dcefea', '#ecfdf5': '#eaf8f5',
    '#91f2cf': '#9be7d5',
    # vàng → vàng ấm
    '#fde800': '#f2c94c',
    # cam → hồng cam
    '#ff6600': '#ea6a5e', '#f26a1b': '#ea6a5e', '#f6732a': '#ef7d70', '#f05123': '#e35a4e', '#e65c00': '#d4574b',
    '#f59e0b': '#f2c94c',
}

bang = ",\n\t\t".join(f"'{k[1:]}' => '{v}'" for k, v in DOI.items())
php = """<?php
/**
 * Rooty · Bộ màu mới toàn web (xanh ngọc · vàng · hồng cam) — CHẾ ĐỘ THỬ: chỉ chạy khi link có ?mau=moi.
 * Dựng bằng reports/bo-mau-moi/build.py, không sửa tay. Không sửa file theme: đổi mã màu cũ → mới ngay trong HTML trả về
 * (CSS liên kết của rootytrip.com, khối <style>, style="", fill/stroke SVG) → giữ nguyên thứ tự & độ ưu tiên CSS.
 * Link thử không bị WP Rocket lưu cache; JS giữ ?mau=moi khi bấm sang trang khác.
 * WPCode: PHP Snippet · Run Everywhere.
 */
function rooty_mau_moi_bat() {
	return ! is_admin() && isset( $_GET['mau'] ) && 'moi' === $_GET['mau'];
}

function rooty_mau_moi_bang() {
	return array(
		/*BANG*/
	);
}

/** Đổi mã màu cũ → mới trong một đoạn văn bản (CSS / thuộc tính). */
function rooty_mau_moi_doi( $s ) {
	static $re = null, $bang = null;
	if ( null === $re ) {
		$bang = rooty_mau_moi_bang();
		$re   = '/#(' . implode( '|', array_keys( $bang ) ) . ')(?![0-9a-f])/i';
	}
	return preg_replace_callback( $re, function ( $m ) use ( $bang ) {
		return $bang[ strtolower( $m[1] ) ];
	}, $s );
}

/** CSS liên kết của rootytrip.com → khối <style> cùng vị trí, đã đổi màu (lưu tạm 1 ngày theo URL có ?ver=). */
function rooty_mau_moi_link( $m ) {
	if ( ! preg_match( '#href=([\\'"])([^\\'"]+)\\1#i', $m[0], $h ) ) {
		return $m[0];
	}
	$u = html_entity_decode( $h[2] );
	if ( 0 === strpos( $u, '//' ) ) {
		$u = 'https:' . $u;
	}
	if ( false === strpos( $u, '://rootytrip.com/' ) ) {
		return $m[0];
	}
	$khoa = 'rt_mau_moi_' . md5( $u );
	$css  = get_transient( $khoa );
	if ( false === $css ) {
		$r   = wp_remote_get( $u, array( 'timeout' => 15 ) );
		$css = ( is_wp_error( $r ) || 200 !== wp_remote_retrieve_response_code( $r ) ) ? '' : wp_remote_retrieve_body( $r );
		set_transient( $khoa, $css, DAY_IN_SECONDS );
	}
	if ( '' === $css || rooty_mau_moi_doi( $css ) === $css ) {
		return $m[0];
	}
	// url() tương đối trong CSS → tuyệt đối theo thư mục file gốc
	$goc = trailingslashit( dirname( strtok( $u, '?' ) ) );
	$css = preg_replace_callback( '#url\\(\\s*([\\'"]?)(?!data:|https?:|//|/)([^\\'")]+)\\1\\s*\\)#i', function ( $x ) use ( $goc ) {
		return 'url(' . $x[1] . $goc . $x[2] . $x[1] . ')';
	}, $css );
	$media = preg_match( '#media=([\\'"])([^\\'"]+)\\1#i', $m[0], $md ) && 'all' !== strtolower( trim( $md[2] ) ) ? $md[2] : '';
	$css   = rooty_mau_moi_doi( $css );
	return '<style data-rt-mau-moi="' . esc_attr( $u ) . '">' . ( $media ? '@media ' . $media . '{' . $css . '}' : $css ) . '</style>';
}

add_action( 'template_redirect', function () {
	if ( ! rooty_mau_moi_bat() ) {
		return;
	}
	ob_start( function ( $html ) {
		if ( false === stripos( $html, '<html' ) ) {
			return $html;
		}
		$html = preg_replace_callback( '#<link\\b[^>]*rel=([\\'"])stylesheet\\1[^>]*>#i', 'rooty_mau_moi_link', $html );
		$html = preg_replace_callback( '#<style\\b[^>]*>.*?</style>#is', function ( $m ) {
			return rooty_mau_moi_doi( $m[0] );
		}, $html );
		$html = preg_replace_callback( '#\\s(?:style|fill|stroke|stop-color)=("[^"]*"|\\'[^\\']*\\')#i', function ( $m ) {
			return rooty_mau_moi_doi( $m[0] );
		}, $html );
		return $html;
	} );
}, 0 );

add_action( 'wp_footer', function () {
	if ( ! rooty_mau_moi_bat() ) {
		return;
	}
	?>
<script>
/* Giữ ?mau=moi khi bấm sang trang khác trong web */
document.addEventListener('click', function (e) {
	var a = e.target.closest && e.target.closest('a[href]');
	if (!a || a.target === '_blank') return;
	var u = new URL(a.href, location.href);
	if (u.host !== location.host || /\\/wp-admin|\\.(jpg|jpeg|png|webp|pdf)$/i.test(u.pathname)) return;
	u.searchParams.set('mau', 'moi');
	a.href = u.toString();
}, true);
</script>
	<?php
}, 99999 );
"""
(ROOT / 'wpcode-bo-mau-moi.php').write_text(php.replace('/*BANG*/', bang), encoding='utf-8', newline='\n')
print('wpcode-bo-mau-moi.php xong ·', len(DOI), 'màu đổi')
