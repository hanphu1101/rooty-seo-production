<?php
/* ===================================================================================================
 * Rooty · «Combo du lịch Phú Quốc» giao diện mới — snippet riêng (không dùng chung snippet tour trọn gói / tour trong ngày / vé / tour đoàn / dịch vụ).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/combo-du-lich-phu-quoc/), bố cục theo mẫu webrootytripcom.netlify.app/combo-du-lich-phu-quoc/
 *   (#combo-catalog, #combo-detail). Header / footer của theme (get_header / get_footer); bỏ thanh 4 tab, phần tour trọn gói của mẫu.
 * - Trang danh mục: page 293 /combo-du-lich-phu-quoc/ và 2 trang con /3n2d/ (page 16205), /4n3d/ (page 16207) — giữ nguyên URL;
 *   chỉ phần «Danh mục combo»; trang con lọc sẵn theo số đêm. Bấm thẻ combo mở trang sản phẩm thật.
 * - Trang chi tiết: 12 sản phẩm combo (so slug, danh sách ở rooty_cb_slugs) — phần «Chi tiết combo» của mẫu với đúng combo đó.
 * - URL / title / canonical / schema giữ của Rank Math (snippet không chèn schema). H1 danh mục mặc định = H1 đang chạy của từng URL.
 * - Dữ liệu: bản local (tron-goi.json) làm mặc định; tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_CB_SP).
 *   Giá trẻ em, đổi khách sạn / số đêm, vé máy bay / tàu / phà, vé vui chơi mua kèm: Rooty báo giá (không cộng vào tổng).
 * - Đặt combo = gửi yêu cầu qua Contact Form 7 #83196 (form ẩn, cùng hộp thư + Turnstile), chưa phải xác nhận — Rooty gọi / Zalo báo giá.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_cb_bat) ở page 293 (áp cho cả /3n2d/, /4n3d/) và ở từng sản phẩm combo.
 *   Chưa bật: người có quyền sửa xem thử ?giao_dien=moi (noindex). ?giao_dien=cu: giao diện cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_CB_TRANG' ) ) {
	define( 'ROOTY_CB_TRANG', 293 ); // /combo-du-lich-phu-quoc/ (kiểm 29/12/2026: body page-id-293, shortlink ?p=293)
}
if ( ! defined( 'ROOTY_CB_3N2D' ) ) {
	define( 'ROOTY_CB_3N2D', 16205 ); // /combo-du-lich-phu-quoc/3n2d/ (trang con của 293)
}
if ( ! defined( 'ROOTY_CB_4N3D' ) ) {
	define( 'ROOTY_CB_4N3D', 16207 ); // /combo-du-lich-phu-quoc/4n3d/ (trang con của 293)
}
if ( ! defined( 'ROOTY_CB_CF7' ) ) {
	define( 'ROOTY_CB_CF7', 83196 );
}

/** Slug 12 sản phẩm combo (D.tron_goi.combos của bản local). */
function rooty_cb_slugs() {
	return array( /*SLUGS*/ );
}

/** Sản phẩm có thuộc danh sách combo không. */
function rooty_cb_la_combo( $id ) {
	return in_array( (string) get_post_field( 'post_name', $id ), rooty_cb_slugs(), true );
}

/** Trang danh mục đang xem: '' = tất cả, '3n2d', '4n3d'; null = không phải trang danh mục combo. */
function rooty_cb_loc() {
	if ( is_page( ROOTY_CB_TRANG ) ) {
		return '';
	}
	if ( is_page( ROOTY_CB_3N2D ) ) {
		return '3n2d';
	}
	if ( is_page( ROOTY_CB_4N3D ) ) {
		return '4n3d';
	}
	return null;
}

/** false = giao diện cũ · 'bat' = đã bật cho khách · 'xem' = người có quyền sửa xem thử (?giao_dien=moi). $id = nơi đặt công tắc. */
function rooty_cb_che_do( $id ) {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_cb_bat', $id ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_post', $id ) ) ? 'xem' : false;
}

/** Tên, giá, link, ảnh (đại diện + thư viện, cỡ large) + nội dung Single Product của các combo đang bán → ghi đè dữ liệu bản local theo slug. */
function rooty_cb_sp() {
	$out = array();
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $out;
	}
	foreach ( rooty_cb_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p || 'publish' !== $p->post_status ) {
			continue;
		}
		$sp = wc_get_product( $p->ID );
		if ( ! $sp ) {
			continue;
		}
		$anh = array();
		foreach ( array_merge( array( $sp->get_image_id() ), (array) $sp->get_gallery_image_ids() ) as $a ) {
			$u = $a ? wp_get_attachment_image_url( $a, 'large' ) : '';
			if ( $u ) {
				$anh[] = $u;
			}
		}
		$gia          = (float) $sp->get_price();
		$out[ $slug ] = array(
			'name'  => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'price' => $gia > 0 ? (int) round( $gia ) : 0,
			'url'   => get_permalink( $p ),
			'imgs'  => array_values( array_unique( $anh ) ),
			'ngung' => function_exists( 'get_field' ) && (bool) get_field( 'rt_cb_ngung', $p->ID ),
			'ct'    => rooty_cb_ct( $p->ID ),
		);
	}
	return $out;
}

/** Nội dung chi tiết combo từ khung «Single Product» có sẵn của sản phẩm (sửa ở đó là trang cũ lẫn trang mới cùng đổi). */
function rooty_cb_ct( $id ) {
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	foreach ( (array) get_field( 'list_desc_single_product', $id ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$ten = (string) ( $r['title_list_desc_single_product'] ?? '' );
		$nd  = trim( (string) ( $r['normal_list_desc_single_product'] ?? '' ) );
		if ( empty( $out['bao_gom'] ) && preg_match( '/bao gồm/iu', $ten ) && '' !== $nd ) {
			$out['bao_gom'] = wp_kses_post( $nd );
		}
		if ( empty( $out['tre_em'] ) && preg_match( '/trẻ em/iu', $ten ) && '' !== $nd ) {
			$out['tre_em'] = wp_kses_post( $nd );
		}
		foreach ( (array) ( $r['faqs_list_desc_single_product'] ?? array() ) as $f ) {
			if ( empty( $out['tre_em'] ) && is_array( $f ) && preg_match( '/trẻ em/iu', (string) ( $f['title_faqs_list_desc_single_product'] ?? '' ) ) ) {
				$out['tre_em'] = wp_kses_post( (string) $f['desc_faqs_list_desc_single_product'] );
			}
		}
	}
	// Nhãn ngắn trên thẻ combo: các dòng «Ưu đãi» (endow) của Single Product
	foreach ( (array) get_field( 'endow_single_product', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$out['the'][] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	return (object) $out;
}

/** Mục 4 «Mua kèm vé vui chơi & tour đảo» (chị Hân 29/12/2026): giá bán người lớn đang hiện trên web — vé: «giá từ» trang vé (snippet #87722), tour: giá sản phẩm.
 *  Khoá = data-name của ô chọn. Sản phẩm ngưng bán / chưa có giá → không có giá (trang ghi «Rooty báo giá»). */
function rooty_cb_mua() {
	$ds  = array(
		'Vé Cáp treo Hòn Thơm 2 chiều' => array( 've', 've-cap-treo-hon-thom' ),
		'Vé VinWonders & Thủy cung'    => array( 've', 've-vinwonders-phu-quoc' ),
		'Tour Cano 3 Đảo'              => array( 'tour', 'tour-cano-3-dao-phu-quoc' ),
		'Show Symphony of the Sea'     => array( 've', 've-symphony-of-the-sea' ),
	);
	$out = array();
	foreach ( $ds as $ten => $x ) {
		$p = get_page_by_path( $x[1], OBJECT, 'product' );
		if ( ! $p || 'publish' !== $p->post_status || ( function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $p->ID ) ) ) {
			continue;
		}
		$gia = 0;
		if ( 've' === $x[0] && function_exists( 'rooty_vtq_gia_tu' ) ) {
			$gia = (int) rooty_vtq_gia_tu( $p->ID );
		} elseif ( function_exists( 'wc_get_product' ) && ( $sp = wc_get_product( $p->ID ) ) ) {
			$gia = (int) round( (float) $sp->get_price() );
		}
		if ( $gia > 0 ) {
			$out[ $ten ] = array( 'gia' => $gia, 'url' => get_permalink( $p ) );
		}
	}
	return $out;
}

/** Khách sạn từ «Khách sạn (trang chi tiết)» (CPT khach_san, snippet #88156) cho mục phân bổ khách sạn: tên mã, khu, địa chỉ, sao, giá từ (giá bán công khai), link khi đã đăng. */
function rooty_cb_ks() {
	$out = array();
	if ( ! post_type_exists( 'khach_san' ) || ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( get_posts( array( 'post_type' => 'khach_san', 'post_status' => array( 'publish', 'draft', 'pending' ), 'numberposts' => -1 ) ) as $p ) {
		$phong = array_filter( (array) get_field( 'ks_phong', $p->ID ), 'is_array' );
		$gia   = function_exists( 'rooty_ks_gia_tu' ) ? array_filter( array_map( 'rooty_ks_gia_tu', $phong ) ) : array();
		$ma    = (string) get_post_meta( $p->ID, 'ks_ma', true );
		$out[] = array(
			'id'  => $p->ID,
			'ma'  => '' !== $ma ? $ma : html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'khu' => trim( (string) get_field( 'ks_khu', $p->ID ) ),
			'dc'  => trim( (string) get_field( 'ks_dia_chi', $p->ID ) ),
			'sao' => (int) get_field( 'ks_sao', $p->ID ),
			'gia' => $gia ? (int) min( $gia ) : 0,
			'url' => 'publish' === $p->post_status ? get_permalink( $p ) : ( current_user_can( 'edit_post', $p->ID ) ? get_preview_post_link( $p ) : '' ),
		);
	}
	return $out;
}

/** Nội dung trang danh mục: H1 theo URL (giữ H1 đang chạy) + ô nhập ở page 293 (chỉ ô có nhập). */
function rooty_cb_ds_nd( $loc ) {
	$id  = ROOTY_CB_TRANG;
	$out = array( 'loc' => $loc );
	$h1  = array(
		''     => array( 'Combo nghỉ dưỡng & tour', 'tại Phú Quốc' ),
		'3n2d' => array( 'Combo du lịch Phú Quốc', '3 ngày 2 đêm' ),
		'4n3d' => array( 'Combo du lịch Phú Quốc', '4 ngày 3 đêm' ),
	);
	$out['tieu_de']     = $h1[ $loc ][0];
	$out['tieu_de_mau'] = $h1[ $loc ][1];
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	$k = array( 'nhan', 'mo_ta', 'cn_tieu_de', 'cn_nhan' );
	if ( '' === $loc ) {
		$k = array_merge( $k, array( 'tieu_de', 'tieu_de_mau' ) ); // H1 của 2 trang con giữ cố định
	}
	foreach ( $k as $x ) {
		$v = trim( (string) get_field( 'rt_cbds_' . $x, $id ) );
		if ( '' !== $v ) {
			$out[ $x ] = $v;
		}
	}
	$out['bai'] = array();
	foreach ( (array) get_field( 'rt_cbds_cn_bai', $id ) as $b ) {
		$b = (int) $b;
		if ( ! $b || 'publish' !== get_post_status( $b ) ) {
			continue;
		}
		$cat          = get_the_category( $b );
		$out['bai'][] = array(
			'url' => get_permalink( $b ),
			'img' => (string) get_the_post_thumbnail_url( $b, 'medium_large' ),
			'cat' => $cat ? $cat[0]->name : '',
			'ten' => html_entity_decode( get_the_title( $b ), ENT_QUOTES, 'UTF-8' ),
			'tom' => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $b ) ), 24 ),
		);
	}
	return (object) $out;
}

/* ---------- Công tắc + nội dung danh mục trong trang quản trị ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_ds',
		'title'    => 'Rooty · Combo (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_CB_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcb_bat', 'name' => 'rt_cb_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Áp cho /combo-du-lich-phu-quoc/ và 2 trang con /3n2d/, /4n3d/. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link trang. Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_sp',
		'title'    => 'Rooty · Combo (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcb_sp_bat', 'name' => 'rt_cb_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Trang chi tiết combo theo mẫu mới. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link sản phẩm. Bật xong nhớ xoá cache WP Rocket.' ),
			array( 'key' => 'field_rtcb_sp_ngung', 'name' => 'rt_cb_ngung', 'label' => 'Ngưng bán', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0, 'ui_on_text' => 'Ngưng bán', 'ui_off_text' => 'Đang bán',
				'instructions' => 'Bật: thẻ combo ở trang danh mục hiện «Ngưng bán», trang chi tiết ẩn nút giữ chỗ / tư vấn, hiện thông báo + nút gọi hotline (giao diện mới).' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_dsnd',
		'title'    => 'Rooty · Nội dung trang Combo (giao diện mới)',
		'position' => 'normal',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_CB_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcbds_tab1', 'label' => 'Banner', 'type' => 'tab' ),
			array( 'key' => 'field_rtcbds_nhan', 'name' => 'rt_cbds_nhan', 'label' => 'Nhãn nhỏ trên tiêu đề', 'type' => 'text', 'placeholder' => '🌊 CHỌN COMBO PHÚ QUỐC THEO SỞ THÍCH CỦA BẠN' ),
			array( 'key' => 'field_rtcbds_tieu', 'name' => 'rt_cbds_tieu_de', 'label' => 'Tiêu đề (H1) trang /combo-du-lich-phu-quoc/', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => 'Combo nghỉ dưỡng & tour',
				'instructions' => 'Trống = giữ H1 đang chạy. 2 trang con /3n2d/, /4n3d/ giữ H1 «Combo du lịch Phú Quốc 3 ngày 2 đêm / 4 ngày 3 đêm».' ),
			array( 'key' => 'field_rtcbds_mau', 'name' => 'rt_cbds_tieu_de_mau', 'label' => 'Phần tiêu đề tô màu', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'tại Phú Quốc' ),
			array( 'key' => 'field_rtcbds_mota', 'name' => 'rt_cbds_mo_ta', 'label' => 'Đoạn mô tả', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
			array( 'key' => 'field_rtcbds_tab2', 'label' => 'Cẩm nang', 'type' => 'tab' ),
			array( 'key' => 'field_rtcbds_cn_tieu', 'name' => 'rt_cbds_cn_tieu_de', 'label' => 'Tiêu đề khối', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => '📖 Kinh nghiệm đặt Combo Phú Quốc từ chuyên mục «Cùng đọc»' ),
			array( 'key' => 'field_rtcbds_cn_nhan', 'name' => 'rt_cbds_cn_nhan', 'label' => 'Nhãn góc phải', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'Cẩm nang thực tế 2026' ),
			array( 'key' => 'field_rtcbds_cn_bai', 'name' => 'rt_cbds_cn_bai', 'label' => 'Bài viết (3 bài)', 'type' => 'relationship', 'post_type' => array( 'post' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'max' => 3,
				'instructions' => 'Thẻ lấy ảnh đại diện, chuyên mục, tiêu đề, đoạn tóm tắt và link của bài. Không chọn bài nào = ẩn khối Cẩm nang.' ),
		),
	) );
} );

/* Ô công tắc ở sản phẩm chỉ hiện với 12 combo. */
add_filter( 'acf/prepare_field/key=field_rtcb_sp_ngung', function ( $field ) {
	global $post;
	return ( $post && rooty_cb_la_combo( $post->ID ) ) ? $field : false;
} );
add_filter( 'acf/prepare_field/key=field_rtcb_sp_bat', function ( $field ) {
	global $post;
	return ( $post && rooty_cb_la_combo( $post->ID ) ) ? $field : false;
} );

/* Ô «Combo này cần xem lại» + «Giá khách thấy» đầu trang sửa combo (chị Hân 30/12/2026: dùng quản trị không cần AI) — chỉ đọc. */
add_action( 'admin_notices', function () {
	global $pagenow;
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( 'post.php' !== $pagenow || ! $id || ! rooty_cb_la_combo( $id ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$sp   = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	$gia  = $sp ? (int) round( (float) $sp->get_price() ) : 0;
	$t    = function ( $n ) { return number_format( (int) $n, 0, ',', '.' ) . 'đ'; };
	$ct   = (array) rooty_cb_ct( $id );
	$bat  = (bool) get_field( 'rt_cb_bat', $id );
	$ngung = (bool) get_field( 'rt_cb_ngung', $id );
	$link = get_permalink( $id );
	$canh = array();
	$bang = array();
	$bang[] = array( 'Giá combo / người lớn', $gia ? '<b>' . $t( $gia ) . '</b> (giá sản phẩm WooCommerce) · tổng = giá × số người lớn' : '—' );
	if ( ! $gia ) {
		$canh[] = 'Sản phẩm chưa có giá → khách thấy «Liên hệ».';
	}
	$bang[] = array( 'Trẻ em', '<b>Rooty báo giá</b> (khách chọn số trẻ em, tổng ghi «+ trẻ em»)' );
	$tau = function_exists( 'rooty_tg_tau' ) ? rooty_tg_tau() : array();
	$bang[] = array( 'Vé tàu (nếu khách chọn)', ! empty( $tau['ds'] ) ? count( $tau['ds'] ) . ' chuyến Superdong, giá + giờ nhập ở trang Tour trọn gói, tab «🚢 Vé tàu» — cộng vé khứ hồi người lớn + trẻ em vào tổng' : 'Chưa nhập vé tàu → giá mẫu không hiện, khách thấy «Rooty báo giá»' );
	$mua = rooty_cb_mua();
	$bang[] = array( 'Vé mua kèm (mục 4)', $mua ? implode( ' · ', array_map( function ( $k, $v ) use ( $t ) { return esc_html( $k ) . ': <b>+' . $t( $v['gia'] ) . '</b>'; }, array_keys( $mua ), $mua ) ) . ' / người lớn — giá lấy tự động từ trang vé / tour' : 'Rooty báo giá' );
	$bang[] = array( 'Đổi khách sạn / số đêm', 'Khách sạn có «giá từ» (Khách sạn trang chi tiết) → tính chênh lệch; chưa có → hiện «Từ giá combo», Rooty báo chênh lệch' );
	if ( empty( $ct['bao_gom'] ) ) {
		$canh[] = 'Chưa có khối «… bao gồm» trong Single Product → mục bao gồm dùng chữ mặc định.';
	}
	if ( empty( $ct['the'] ) ) {
		$canh[] = 'Chưa có dòng «Ưu đãi» (endow) trong Single Product → thẻ combo ở danh mục không có nhãn ngắn.';
	}
	$tt = ( $bat ? '<b style="color:#1f6f68">Khách đang thấy giao diện mới</b>' : '<b>Khách đang thấy trang cũ</b> (giao diện mới chỉ xem thử)' ) . ( $ngung ? ' · <b style="color:#d63638">Đang bật «Ngưng bán»</b>' : '' )
		. ' · <a target="_blank" href="' . esc_url( add_query_arg( 'giao_dien', 'moi', $link ) ) . '">Xem thử giao diện mới</a> · <a href="' . esc_url( admin_url( 'admin.php?page=rooty-giao-dien-moi' ) ) . '">Bảng điều khiển (bật / tắt)</a>';
	$hang = implode( '', array_map( function ( $b ) { return '<tr><th>' . esc_html( $b[0] ) . '</th><td>' . $b[1] . '</td></tr>'; }, $bang ) );
	echo '<div class="notice rt-tg-ghi' . ( $canh ? ' rt-canh' : '' ) . '"><p>' . $tt . '</p>'
		. '<p><strong>' . ( $canh ? 'Combo này cần xem lại (' . count( $canh ) . ')' : 'Combo này chưa thấy chỗ cần sửa' ) . '</strong> — ô tự kiểm khi mở trang, chỉ nhắc, không tự sửa. Nội dung (bao gồm, trẻ em, ưu đãi) sửa ở khung «Single Product» — trang cũ và trang mới cùng đổi.</p>'
		. ( $canh ? '<ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. '<details open><summary><b>Giá khách sẽ thấy</b></summary><table class="rt-tg-bgia">' . $hang . '</table></details></div>';
	echo '<style>.rt-tg-ghi{border-left-color:#1f6f68}.rt-tg-ghi.rt-canh{border-left-color:#dba617}.rt-tg-ghi ul{list-style:disc;margin-left:20px}.rt-tg-bgia{border-collapse:collapse;margin:6px 0 10px}.rt-tg-bgia th,.rt-tg-bgia td{border:1px solid #dcdcde;padding:5px 8px;text-align:left;vertical-align:top;font-size:13px}.rt-tg-bgia th{background:#f6f7f7;width:220px}</style>';
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	$loc = rooty_cb_loc();
	if ( null !== $loc ) {
		$id   = ROOTY_CB_TRANG; // công tắc chung ở page 293
		$slug = '';
	} elseif ( is_singular( 'product' ) && rooty_cb_la_combo( get_queried_object_id() ) ) {
		$id   = get_queried_object_id();
		$slug = (string) get_post_field( 'post_name', $id );
	} else {
		return;
	}
	$che = rooty_cb_che_do( $id );
	if ( ! $che ) {
		return;
	}
	if ( 'xem' === $che ) { // link xem thử khi chưa bật: không cho Google lập chỉ mục
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n";
	}, 20 );
	get_header();
	$j = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
	?>
<style id="rt-cb-css">
<?php echo <<<'RTCB'
/*CSS*/
RTCB;
?>
</style>
<script>window.RT_CB_SP = <?php echo wp_json_encode( rooty_cb_sp(), $j ); ?>;
window.RT_CB_CHI_TIET = <?php echo wp_json_encode( $slug ); ?>;
<?php if ( '' !== $slug ) : ?>window.RT_CB_KS = <?php echo wp_json_encode( rooty_cb_ks(), $j ); ?>;
window.RT_CB_MUA = <?php echo wp_json_encode( rooty_cb_mua(), $j ); ?>;
<?php if ( function_exists( 'rooty_tg_tau' ) ) : // giá + giờ tàu nhập ở page 2496 tab «Vé tàu (dùng cho mọi tour)» — snippet tour trọn gói #89496 ?>window.RT_TG_TAU = <?php echo wp_json_encode( rooty_tg_tau(), $j ); ?>;<?php endif; ?><?php else : ?>window.RT_CB_DS = <?php echo wp_json_encode( rooty_cb_ds_nd( (string) $loc ), $j ); ?>;<?php endif; ?></script>
<script id="rt-cb-phu">
<?php echo <<<'RTCB'
/*PHU*/
RTCB;
?>
</script>
<?php if ( '' === $slug ) : ?>
<?php echo <<<'RTCB'
/*BODY_DS*/
RTCB;
?>
<?php else : ?>
<?php echo <<<'RTCB'
/*BODY_CT*/
RTCB;
?>
<div class="rt-cb-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_CB_CF7 . '"]' ); ?></div>
<?php endif; ?>
<script id="rt-cb-js">
<?php echo <<<'RTCB'
/*JS*/
RTCB;
?>
</script>
<?php if ( '' !== $slug ) : ?>
<script id="rt-cb-gui">
<?php echo <<<'RTCB'
/*GUI*/
RTCB;
?>
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
} );
