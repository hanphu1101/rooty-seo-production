/* ===================================================================================================
 * Trang danh mục «Tour Phú Quốc trong ngày» giao diện mới (chị Hân 22/12/2026) — xem thử ?giao_dien=moi (noindex).
 * Thiết kế theo bản mẫu netlify (reports/trang-moi-local/tour-phu-quoc-trong-ngay): banner + ô tìm, khối tour gợi ý,
 * thanh lọc khu vực / khung giờ, lưới thẻ tour, khối cam kết. Dữ liệu lấy từ web, không nhập lại:
 * - H1 = ô «title_product_page» của trang; mô tả banner = mô tả SEO của trang (Rank Math).
 * - Khối gợi ý (thẻ gọn theo mẫu 22/12) = các nhóm «product_hot» của trang (tên tab + tour chọn trong quản trị, không giới hạn số tour); tiêu đề khối sửa ở «Cài đặt tour trong ngày».
 * - Lưới tour = sản phẩm trong danh mục ô «mona_page_tour_cat»: ảnh, tên, giờ tour, điểm nổi bật, giá gói đầu (CMS tour).
 * - Nội dung SEO bên dưới = ô «content_tour_page» giữ nguyên (H2/H3 như cũ).
 * Bỏ số liệu không có nguồn của bản mẫu (lượt khách/tuần, «Nổi bật #1», đời xe…).
 * =================================================================================================== */

/** Một thẻ tour cho trang danh mục (dữ liệu từ ô theme + CMS giá của tour). */
function rooty_tnd_dm_the( $pid ) {
	$ten = html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' );
	$goi = function_exists( 'rooty_tnd_goi' ) ? rooty_tnd_goi( $pid ) : array();
	$g   = array( 'nl' => 0, 'goc' => 0 );
	foreach ( $goi as $x ) { // gói đầu có giá (thường là tour ghép)
		if ( $x['nl'] > 0 ) {
			$g = $x;
			break;
		}
	}
	$wc = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	if ( ! $g['nl'] && $wc && (float) $wc->get_price() > 0 ) { // gói chưa nhập giá → giá WooCommerce (trang cũ đang hiện)
		$g = array( 'nl' => (int) $wc->get_price(), 'goc' => (int) $wc->get_regular_price() );
	}
	$cfg = function_exists( 'rooty_tnd_cfg' ) ? rooty_tnd_cfg( $pid ) : null;
	$goc = 0;
	if ( $g['nl'] && $cfg && $cfg['b2c'] && ( ! $cfg['b2c_den'] || wp_date( 'Y-m-d' ) <= $cfg['b2c_den'] ) ) {
		$goc = $g['nl'] + $cfg['b2c']; // giá gạch = giá bán + ưu đãi B2C (như trang tour)
	} elseif ( ! empty( $g['goc'] ) && $g['goc'] > $g['nl'] ) {
		$goc = $g['goc'];
	}
	$hl = array();
	foreach ( (array) get_field( 'endow_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$hl[] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	// giờ đi – về = mốc giờ đầu / cuối của lịch trình (như trang tour); ô «Giờ tour» của theme chỉ dùng khi có dạng giờ
	$moc = '';
	foreach ( function_exists( 'rooty_tnd_muc' ) ? rooty_tnd_muc( $pid ) : array() as $m ) {
		$moc .= (string) ( $m['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			$moc .= is_array( $b ) ? (string) ( $b['desc_faqs_list_desc_single_product'] ?? '' ) : '';
		}
	}
	$tg = function_exists( 'rooty_tnd_gio_html' ) ? rooty_tnd_gio_html( rooty_tnd_moc( wpautop( $moc ) ) ) : '';
	$o  = trim( wp_strip_all_tags( (string) get_field( 'time_single_product', $pid ) ) );
	if ( ! $tg && preg_match( '/\d{1,2}[:h]\d{2}/', $o ) ) {
		$tg = $o;
	}
	$gio = preg_match( '/(\d{1,2})[:h]/', $tg, $m ) ? (int) $m[1] : 8;
	$kv  = function_exists( 'rooty_tnd_vi' ) ? (string) get_field( 'rt_bt_kv', rooty_tnd_vi( $pid ) ) : ''; // chọn tay ở CMS tour (tab ①)
	$bac = 'bac-dao' === $kv || ( '' === $kv ) && (bool) preg_match( '/bắc đảo|rạch vẹm|vinwonders|safari|grand world|gành dầu|cửa cạn/iu', $ten ) && ! preg_match( '/đảo phú quốc và cáp treo|cano|nam đảo/iu', $ten );
	$img = get_the_post_thumbnail_url( $pid, 'large' );
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $pid ), '_wp_attachment_image_alt', true ) ) ?: $ten;
	return array(
		'id'   => (int) $pid,
		'ten'  => $ten,
		'url'  => get_permalink( $pid ),
		'img'  => $img ? $img : '',
		'alt'  => $alt,
		'tg'   => $tg,
		'ca'   => $gio >= 13 ? 'afternoon' : 'morning',
		'kv'   => $bac ? 'bac-dao' : 'nam-dao',
		'hl'   => array_slice( $hl, 0, 3 ),
		'gia'  => (int) $g['nl'],
		'goc'  => (int) $goc,
	);
}

/** HTML giá của thẻ (giá gạch + % giảm như mẫu). */
function rooty_tnd_dm_gia( $t ) {
	if ( ! $t['gia'] ) {
		return '<span class="price-sale">Liên hệ</span>';
	}
	$o = '';
	if ( $t['goc'] > $t['gia'] ) {
		$o = '<div class="price-old-row"><span class="price-old">' . esc_html( rooty_tnd_tien( $t['goc'] ) ) . '</span><span class="discount-tag">-' . (int) round( ( $t['goc'] - $t['gia'] ) / $t['goc'] * 100 ) . '%</span></div>';
	}
	return $o . '<span class="price-sale">' . esc_html( rooty_tnd_tien( $t['gia'] ) ) . '</span>';
}

function rooty_tnd_dm_trang( $page ) {
	$vi   = (int) apply_filters( 'wpml_object_id', $page, 'page', true, 'vi' );
	$h1   = trim( wp_strip_all_tags( (string) get_field( 'title_product_page', $page ) ) ) ?: get_the_title( $page );
	$mota = trim( wp_strip_all_tags( (string) get_post_meta( $page, 'rank_math_description', true ) ) );
	$term = get_field( 'mona_page_tour_cat', $page ) ?: get_field( 'mona_page_tour_cat', $vi );
	$term = is_array( $term ) ? reset( $term ) : $term;
	$tid  = is_object( $term ) ? $term->term_id : (int) $term;
	$ids  = $tid ? get_posts( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 60,
		'fields'         => 'ids',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $tid ) ), // phpcs:ignore
	) ) : array();
	$ds = array();
	foreach ( $ids as $id ) {
		if ( ( function_exists( 'rooty_tnd_la' ) && ! rooty_tnd_la( $id ) ) || ( function_exists( 'rooty_tnd_cfg' ) && ! rooty_tnd_cfg( $id ) ) ) {
			continue; // chỉ tour đang bán (đã có bảng giá đặt tour trong CMS) — khớp 9 tour trang cũ đang hiện
		}
		$ds[] = rooty_tnd_dm_the( $id );
	}
	$dem = array( 'nam-dao' => 0, 'bac-dao' => 0 );
	$nut = function_exists( 'rooty_tnd_opt' ) ? rooty_tnd_opt()['kv'] : array( 'all' => 'Tất cả', 'nam-dao' => '🏝️ Nam Đảo', 'bac-dao' => '⭐ Bắc Đảo' );
	foreach ( $ds as $t ) {
		$dem[ $t['kv'] ]++;
	}
	$sp_td = function_exists( 'rooty_tnd_opt' ) ? rooty_tnd_opt()['sp_td'] : '✨ Tour được chọn nhiều';
	// Khối gợi ý: nhóm «product_hot» của trang (đang bật)
	$nhom = array();
	foreach ( (array) get_field( 'product_hot', $page ) as $r ) {
		if ( ! is_array( $r ) || empty( $r['active_product_hot'] ) ) {
			continue;
		}
		$the = array();
		foreach ( (array) ( $r['list_product_hot'] ?? array() ) as $p ) {
			$pid = is_object( $p ) ? $p->ID : (int) $p;
			if ( $pid && 'publish' === get_post_status( $pid ) ) {
				$the[] = rooty_tnd_dm_the( $pid );
			}
		}
		if ( $the ) {
			$nhom[] = array( 'ten' => trim( wp_strip_all_tags( (string) ( $r['title_produce_hot'] ?? '' ) ) ), 'mo' => trim( wp_strip_all_tags( (string) ( $r['desc_produce_hot'] ?? '' ) ) ), 'the' => $the );
		}
	}
	$seo = apply_filters( 'the_content', (string) get_field( 'content_tour_page', $page ) );
	$seo = preg_replace( '#<(/?)h1\b#i', '<$1h2', $seo ); // trang chỉ một H1
	$anh = array_values( array_filter( array_slice( $ds, 0, 3 ), function ( $t ) { return $t['img']; } ) );
	$the_html = function ( $t, $lop = 'card' ) {
		$hl = '';
		foreach ( $t['hl'] as $x ) {
			$hl .= '<li><span class="check-mark">✓</span><span>' . esc_html( $x ) . '</span></li>';
		}
		$kv = 'bac-dao' === $t['kv'] ? 'Bắc Đảo' : 'Nam Đảo';
		if ( 'spot' === $lop ) { // thẻ gọn: ảnh trái, chữ phải, giá + nút dưới (mẫu chị Hân 22/12/2026)
			return '<article class="sp-card"><div class="sp-top"><a class="sp-thumb" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' ) . '</a>'
				. '<div class="sp-info"><div class="sp-meta">📍 ' . $kv . ( $t['tg'] ? ' • 🕒 ' . esc_html( $t['tg'] ) : '' ) . '</div>'
				. '<h3 class="sp-title"><a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['ten'] ) . '</a></h3>'
				. ( $t['hl'] ? '<p class="sp-feat">✓ ' . esc_html( implode( ' • ', $t['hl'] ) ) . '</p>' : '' ) . '</div></div>'
				. '<div class="sp-bottom"><div class="sp-price">' . rooty_tnd_dm_gia( $t ) . '</div><a class="sp-btn" href="' . esc_url( $t['url'] ) . '">Đặt ngay →</a></div></article>';
		}
		return '<article class="tour-card" data-kv="' . esc_attr( $t['kv'] ) . '" data-ca="' . esc_attr( $t['ca'] ) . '" data-chu="' . esc_attr( mb_strtolower( $t['ten'] . ' ' . implode( ' ', $t['hl'] ) ) ) . '"><div>'
			. '<a class="card-media" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' )
			. '<div class="card-meta-pill"><span>📍 ' . $kv . '</span>' . ( $t['tg'] ? '<span style="opacity:.5">•</span><span>🕒 ' . esc_html( $t['tg'] ) . '</span>' : '' ) . '</div></a>'
			. '<div class="card-body"><a href="' . esc_url( $t['url'] ) . '" style="display:block;color:inherit;text-decoration:none"><h3 class="card-title">' . esc_html( $t['ten'] ) . '</h3></a><ul class="card-highlights">' . $hl . '</ul></div></div>'
			. '<div class="card-footer"><div><span class="price-label">Giá trọn gói/khách</span>' . rooty_tnd_dm_gia( $t ) . '</div><a class="btn-book" href="' . esc_url( $t['url'] ) . '">Đặt tour ngay</a></div></article>';
	};
	ob_start();
	?>
<div class="rt-v2 rt-dm">
  <section id="top" class="rt-banner-1"><div class="rt-b1-wrap">
    <div class="rt-b1-grid">
      <div>
        <div class="rt-b1-badge">✨ TOUR TRONG NGÀY PHÚ QUỐC</div>
        <h1 class="rt-b1-title"><?php echo esc_html( $h1 ); ?></h1>
        <?php if ( $mota ) : ?><p class="rt-b1-desc"><?php echo esc_html( $mota ); ?></p><?php endif; ?>
        <div class="rt-b1-stats">
          <div class="rt-b1-stat"><strong><?php echo count( $ds ); ?></strong><span>Tour trong ngày</span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['nam-dao']; ?></strong><span>Tour Nam Đảo</span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['bac-dao']; ?></strong><span>Tour Bắc Đảo</span></div>
        </div>
      </div>
      <?php if ( $anh ) : ?><div class="rt-b1-collage"><?php foreach ( $anh as $k => $t ) : ?><a class="rt-b1-card<?php echo $k ? '' : ' large'; ?>" href="<?php echo esc_url( $t['url'] ); ?>" aria-label="<?php echo esc_attr( $t['ten'] ); ?>"><img src="<?php echo esc_url( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['alt'] ); ?>"><span class="rt-b1-hover-cta" aria-hidden="true">Xem tour →</span></a><?php endforeach; ?></div><?php endif; ?>
    </div>
    <form class="rt-b1-search" data-dm-tim aria-label="Tìm tour trong ngày">
      <div class="rt-b1-tabs">
        <button type="button" class="rt-b1-tab" data-kv-nut="all" aria-pressed="true">🧭 Tất cả Tour Trong Ngày</button>
        <button type="button" class="rt-b1-tab" data-kv-nut="nam-dao" aria-pressed="false">🚤 Tour Nam Đảo (<?php echo (int) $dem['nam-dao']; ?>)</button>
        <button type="button" class="rt-b1-tab" data-kv-nut="bac-dao" aria-pressed="false">🌴 Tour Bắc Đảo (<?php echo (int) $dem['bac-dao']; ?>)</button>
      </div>
      <div class="rt-b1-fields">
        <div class="rt-b1-field"><label for="dm-kv">Tuyến khu vực</label><select id="dm-kv" data-dm-kv><option value="all">Tất cả tuyến Phú Quốc (<?php echo count( $ds ); ?> tour)</option><option value="nam-dao">Nam Đảo (<?php echo (int) $dem['nam-dao']; ?> tour)</option><option value="bac-dao">Bắc Đảo (<?php echo (int) $dem['bac-dao']; ?> tour)</option></select></div>
        <div class="rt-b1-field"><label for="dm-ca">Khung giờ khởi hành</label><select id="dm-ca" data-dm-ca><option value="all">Mọi khung giờ</option><option value="morning">Buổi sáng – Cả ngày</option><option value="afternoon">Buổi chiều – Tối</option></select></div>
        <div class="rt-b1-field"><label for="dm-q">Tìm tên tour / đảo muốn đi</label><input id="dm-q" type="search" data-dm-q placeholder="VD: 3 đảo, Hòn Thơm, Rạch Vẹm…"></div>
        <button type="submit" class="rt-b1-btn">🔍 Tìm Tour Ngay</button>
      </div>
    </form>
  </div></section>
  <?php if ( $nhom ) : ?>
  <section id="sec-spotlight" class="sp-wrap"><div class="container"><div class="spotlight-box"><?php // tab + tour: ô «Sản phẩm nổi bật» (product_hot) của trang, thêm / bớt nhóm và tour trong quản trị ?>
    <div class="sp-header">
      <h2 class="sp-heading"><?php echo esc_html( $sp_td ); ?></h2>
      <div class="sp-tabs" role="tablist"><?php foreach ( $nhom as $k => $n ) : ?><button type="button" class="sp-tab<?php echo $k ? '' : ' active'; ?>" data-sp-nut="<?php echo (int) $k; ?>"><?php echo esc_html( $n['ten'] ); ?></button><?php endforeach; ?></div>
    </div>
    <?php foreach ( $nhom as $k => $n ) : ?><div class="sp-grid" data-sp="<?php echo (int) $k; ?>"<?php echo $k ? ' hidden' : ''; ?>><?php foreach ( $n['the'] as $t ) { echo $the_html( $t, 'spot' ); } // phpcs:ignore ?></div><?php endforeach; ?>
  </div></div></section>
  <?php endif; ?>
  <div id="tour-filters" class="filter-bar-wrap"><div class="container filter-bar">
    <div class="region-pills"><?php // chị Hân 22/12/2026: thanh lọc chỉ 3 nút khu vực; tên nút sửa ở «Cài đặt tour trong ngày» ?>
      <button type="button" class="pill-btn active" data-kv-nut="all"><?php echo esc_html( $nut['all'] ); ?> (<?php echo count( $ds ); ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="nam-dao"><?php echo esc_html( $nut['nam-dao'] ); ?> (<?php echo (int) $dem['nam-dao']; ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="bac-dao"><?php echo esc_html( $nut['bac-dao'] ); ?> (<?php echo (int) $dem['bac-dao']; ?>)</button>
    </div>
  </div></div>
  <main id="sec-catalog" class="catalog-section"><div class="container">
    <div class="catalog-meta"><span>Đang hiển thị <strong data-dm-dem><?php echo count( $ds ); ?></strong> / <?php echo count( $ds ); ?> chương trình Tour Phú Quốc trong ngày</span><span>Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour</span></div>
    <div class="tours-grid" data-dm-luoi><?php foreach ( $ds as $t ) { echo $the_html( $t ); } // phpcs:ignore ?></div>
    <div class="empty-state" data-dm-trong><div style="font-size:36px;margin-bottom:10px;">🏝️</div><h3 style="font-size:18px;font-weight:800;color:#0F172A;margin-bottom:6px;">Không tìm thấy tour phù hợp</h3><p style="font-size:13.5px;color:#64748B;max-width:440px;margin:0 auto 16px;">Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.</p><button type="button" class="btn-book" data-dm-xoa>↺ Xem tất cả <?php echo count( $ds ); ?> tour</button></div>
  </div></main>
  <section id="sec-trust" class="trust-section"><div class="container"><div class="trust-banner">
    <div class="trust-header"><span class="trust-badge">🌿 Cam kết của Rooty Trip</span><h2>Vì sao du khách chọn Tour trong ngày của Rooty Trip?</h2><p>Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.</p></div>
    <div class="trust-grid">
      <div class="trust-item"><div class="trust-icon">📸</div><h3>Chụp hình &amp; Flycam</h3><p>Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.</p></div>
      <div class="trust-item"><div class="trust-icon">🚐</div><h3>Đưa đón tận nơi</h3><p>Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.</p></div>
      <div class="trust-item"><div class="trust-icon">🧾</div><h3>Giá rõ ràng</h3><p>Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.</p></div>
      <div class="trust-item"><div class="trust-icon">🛡️</div><h3>Hoàn hủy theo chính sách</h3><p>Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.</p></div>
    </div>
  </div></div></section>
  <?php if ( trim( wp_strip_all_tags( $seo ) ) ) : ?><section class="rt-dm-seo"><div class="container rtt-rich"><?php echo $seo; // phpcs:ignore ?></div></section><?php endif; ?>
</div>
	<?php
	return ob_get_clean();
}
