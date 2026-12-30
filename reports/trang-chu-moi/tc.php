<?php
/* ===================================================================================================
 * Rooty · Trang chủ giao diện mới — snippet riêng (không dùng chung snippet vé / tour / combo).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/trang-chu/, đúng mẫu rootyphuquoc.netlify.app).
 *   Header / footer là của theme (get_header / get_footer); bỏ header + footer riêng của mẫu.
 * - URL / title / canonical / schema giữ của Rank Math + WPCode (snippet không chèn schema). H1 giữ chữ của trang chủ đang chạy.
 * - Dữ liệu (CMS) theo trang chủ cũ — page 15651, khung «Home Field new» của theme, sửa ở đó là trang cũ lẫn trang mới cùng đổi:
 *   «Product Tour Home» (3 dòng: Tour trong ngày · Tour trọn gói · Combo — tên + danh mục sản phẩm), «Product Hot» (tiêu đề khối tour),
 *   «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm). Vé: danh sách vé của trang Vé tham quan (page 286).
 *   Bổ sung (tab 🆕 gộp vào khung «Home Field new»): banner 3 slide của mẫu, logo đối tác, đánh giá Google (nguyên văn Google Maps).
 * - Form «Tư vấn» = gửi yêu cầu qua Contact Form 7 #83196 (cùng form tour trọn gói), chưa phải xác nhận — Rooty gọi / Zalo.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_tc_bat) ở page 15651. Chưa bật: người có quyền sửa xem thử /?giao_dien=moi (noindex).
 * =================================================================================================== */

if ( ! defined( 'ROOTY_TC_TRANG' ) ) {
	define( 'ROOTY_TC_TRANG', 15651 );
}
if ( ! defined( 'ROOTY_TC_CF7' ) ) {
	define( 'ROOTY_TC_CF7', 83196 );
}

function rooty_tc_che_do() {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_tc_bat', ROOTY_TC_TRANG ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_page', ROOTY_TC_TRANG ) ) ? 'xem' : false;
}

/* ---------- Khung nhập ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$o = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TC_TRANG ) ) );
	acf_add_local_field_group( array(
		'key'      => 'group_rttc_bat',
		'title'    => 'Rooty · Trang chủ (giao diện mới)',
		'position' => 'side',
		'location' => $o,
		'fields'   => array(
			array( 'key' => 'field_rttc_bat', 'name' => 'rt_tc_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Tắt: khách thấy trang chủ cũ. Xem thử (người có quyền sửa): https://rootytrip.com/?giao_dien=moi. Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	// Các ô bổ sung: gộp vào khung «Home Field new» của trang chủ cũ thành tab riêng (acf/load_fields bên dưới); nhóm này không tự hiện (vị trí không khớp)
	acf_add_local_field_group( array(
		'key'        => 'group_rttc_nd',
		'title'      => 'Rooty · Trang chủ (giao diện mới) — bổ sung',
		'position'   => 'normal',
		'menu_order' => 99,
		'location'   => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => '-1' ) ) ),
		'fields'     => rooty_tc_o(),
	) );
} );

/** Ô bổ sung của trang chủ mới (phần trang cũ không có): banner 3 slide, logo đối tác, đánh giá Google. */
function rooty_tc_o() {
	return array(
			array( 'key' => 'field_rttc_tab1', 'label' => '🆕 Banner giao diện mới (3 slide)', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_ghi', 'label' => '', 'name' => '', 'type' => 'message',
				'message' => 'Các tab có biểu tượng 🆕 chỉ dùng cho <strong>trang chủ giao diện mới</strong> (phần trang cũ không có). Các ô còn lại của khung này dùng chung trang cũ + mới: «Product Hot» (tiêu đề khối tour), «Product Tour Home» (Tour trong ngày · Tour trọn gói · Combo — tên khối + danh mục, 6 sản phẩm đầu), «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm). Vé tham quan: 6 vé đầu ở «Danh sách vé» của trang Vé tham quan.' ),
			array( 'key' => 'field_rttc_hero', 'name' => 'rt_tc_hero', 'label' => 'Slide banner', 'type' => 'repeater', 'layout' => 'block', 'max' => 3, 'button_label' => '+ Thêm slide',
				'instructions' => 'Theo thứ tự slide 1–3 của mẫu. Ô trống = giữ chữ của mẫu; ảnh trống = ảnh Rooty mặc định (ảnh vé Hòn Thơm, Seawalker, Symphony). Ảnh nền không có chữ in sẵn, ngang, ≥ 1800px.',
				'sub_fields' => array(
					array( 'key' => 'field_rttc_h_anh', 'name' => 'anh', 'label' => 'Ảnh nền', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_h_nhan', 'name' => 'nhan', 'label' => 'Dòng nhỏ trên cùng', 'type' => 'text', 'wrapper' => array( 'width' => 70 ), 'placeholder' => '⭐ TRIPADVISOR 4,9/5 · 610 ĐÁNH GIÁ • ĐƠN VỊ LỮ HÀNH BẢN ĐỊA PHÚ QUỐC' ),
					array( 'key' => 'field_rttc_h_to', 'name' => 'tieu_de', 'label' => 'Chữ lớn', 'type' => 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Slide 1: chữ lớn là thương hiệu, H1 vẫn giữ «Du lịch Phú Quốc cùng Rooty Trip».' ),
					array( 'key' => 'field_rttc_h_phu', 'name' => 'phu_de', 'label' => 'Dòng đậm dưới chữ lớn', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_ng', 'name' => 'nghieng', 'label' => 'Dòng chữ nghiêng', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_mt', 'name' => 'mo_ta', 'label' => 'Đoạn mô tả', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_nut', 'name' => 'nut', 'label' => 'Chữ nút', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_h_link', 'name' => 'link', 'label' => 'Link nút', 'type' => 'text', 'wrapper' => array( 'width' => 70 ), 'placeholder' => '#sec-tours hoặc https://rootytrip.com/…' ),
				),
			),
			array( 'key' => 'field_rttc_tab2', 'label' => '🆕 Logo đối tác', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_dt', 'name' => 'rt_tc_doi_tac', 'label' => 'Logo đối tác (chạy ngang)', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'insert' => 'append',
				'instructions' => 'Ảnh logo nền trong; chữ thay thế (alt) của ảnh = tên đối tác. Trống = 6 logo đối tác đang có trên trang chủ cũ.' ),
			array( 'key' => 'field_rttc_tab3', 'label' => '🆕 Đánh giá Google', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_gg_diem', 'name' => 'rt_tc_gg_diem', 'label' => 'Điểm Google Maps', 'type' => 'text', 'wrapper' => array( 'width' => 20 ), 'placeholder' => '4,8' ),
			array( 'key' => 'field_rttc_gg_so', 'name' => 'rt_tc_gg_so', 'label' => 'Số đánh giá', 'type' => 'text', 'wrapper' => array( 'width' => 20 ), 'placeholder' => '1.078' ),
			array( 'key' => 'field_rttc_gg_url', 'name' => 'rt_tc_gg_url', 'label' => 'Link trang Google Maps', 'type' => 'url', 'wrapper' => array( 'width' => 60 ) ),
			array( 'key' => 'field_rttc_gg', 'name' => 'rt_tc_gg', 'label' => 'Đánh giá (kéo ngang trên trang)', 'type' => 'repeater', 'layout' => 'block', 'button_label' => '+ Thêm đánh giá', 'collapsed' => 'field_rttc_gg_ten',
				'instructions' => 'Chép nguyên văn từ Google Maps (không sửa chữ, không tự viết lời khách). Sắp xếp kéo thả. Đã điền sẵn các đánh giá đang hiện — bấm «Cập nhật» để lưu.',
				'sub_fields' => array(
					array( 'key' => 'field_rttc_gg_ten', 'name' => 'ten', 'label' => 'Tên trên Google', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_gg_sao', 'name' => 'sao', 'label' => 'Số sao', 'type' => 'number', 'min' => 1, 'max' => 5, 'default_value' => 5, 'wrapper' => array( 'width' => 10 ) ),
					array( 'key' => 'field_rttc_gg_tour', 'name' => 'tour', 'label' => 'Tour (nếu có)', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_gg_tg', 'name' => 'thoi_gian', 'label' => 'Thời gian (như Google ghi)', 'type' => 'text', 'wrapper' => array( 'width' => 30 ), 'placeholder' => '2 tháng trước' ),
					array( 'key' => 'field_rttc_gg_nd', 'name' => 'noi_dung', 'label' => 'Nội dung (nguyên văn)', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
				),
			),
	);
}

/** Đánh giá Google mặc định (nguyên văn Google Maps, lấy 11/12/2026) — dùng khi ô trong quản trị chưa lưu. */
function rooty_tc_gg_mac() {
	static $g = null;
	if ( null === $g ) {
		$g = (array) json_decode( <<<'RTTC'
/*GOOGLE*/
RTTC
		, true );
	}
	return $g;
}

// Gộp ô bổ sung vào khung «Home Field new» (theme) khi sửa trang chủ: một khung duy nhất, tab 🆕 ở cuối
add_filter( 'acf/load_fields', function ( $fields, $parent ) {
	if ( empty( $parent['key'] ) || 'group_64afb6f1edc7a' !== $parent['key'] || ! is_admin() ) {
		return $fields;
	}
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : ( isset( $_POST['post_ID'] ) ? (int) $_POST['post_ID'] : 0 );
	if ( ROOTY_TC_TRANG !== $id ) {
		return $fields;
	}
	array_unshift( $fields, array( 'key' => 'field_rttc_tab0', 'label' => 'Trang chủ (dùng chung trang cũ + mới)', 'name' => '', 'type' => 'tab', 'parent' => $parent['key'] ) );
	foreach ( rooty_tc_o() as $o ) {
		$fields[] = acf_get_field( $o['key'] ) ?: $o;
	}
	return $fields;
}, 20, 2 );

// Ô đánh giá chưa lưu lần nào → hiện sẵn đánh giá đang dùng trên trang (lưu là thành dữ liệu quản trị)
add_filter( 'acf/load_value/key=field_rttc_gg', function ( $v, $post_id ) {
	if ( ! empty( $v ) || ( (int) $post_id !== ROOTY_TC_TRANG ) || '' !== (string) get_post_meta( ROOTY_TC_TRANG, 'rt_tc_gg', true ) ) {
		return $v;
	}
	$rows = array();
	foreach ( (array) ( rooty_tc_gg_mac()['reviews'] ?? array() ) as $r ) {
		$rows[] = array( 'field_rttc_gg_ten' => $r['name'] ?? '', 'field_rttc_gg_sao' => (int) ( $r['stars'] ?? 5 ), 'field_rttc_gg_tour' => $r['tour'] ?? '', 'field_rttc_gg_tg' => $r['time'] ?? '', 'field_rttc_gg_nd' => $r['text'] ?? '' );
	}
	return $rows;
}, 10, 2 );
foreach ( array( 'diem' => 'diem', 'so' => 'so_danh_gia', 'url' => 'url' ) as $o => $k ) {
	add_filter( 'acf/load_value/key=field_rttc_gg_' . $o, function ( $v, $post_id ) use ( $k ) {
		return ( '' === (string) $v && (int) $post_id === ROOTY_TC_TRANG ) ? (string) ( rooty_tc_gg_mac()[ $k ] ?? '' ) : $v;
	}, 10, 2 );
}

/* ---------- Dữ liệu ---------- */
function rooty_tc_anh( $id, $co = 'large' ) {
	$u = $id ? wp_get_attachment_image_url( (int) $id, $co ) : '';
	return $u ? $u : '';
}

/** Thẻ sản phẩm như trang chủ cũ: tên, link, ảnh đại diện, giá gốc / giá bán WooCommerce, giờ tour hoặc nhãn góc, các dòng ✓ (Ưu đãi của Single Product). */
function rooty_tc_the( $pid ) {
	$sp = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	if ( ! $sp ) {
		return null;
	}
	$gi    = function_exists( 'get_field' ) ? (array) get_field( 'group_info', $pid ) : array();
	$nhan  = trim( wp_strip_all_tags( (string) ( $gi['time_single_product'] ?? '' ) ) );
	$items = array();
	foreach ( (array) ( function_exists( 'get_field' ) ? get_field( 'endow_single_product', $pid ) : array() ) as $r ) {
		$t = is_array( $r ) ? trim( wp_strip_all_tags( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) : '';
		if ( '' !== $t ) {
			$items[] = html_entity_decode( $t, ENT_QUOTES, 'UTF-8' );
		}
	}
	$gio = preg_match( '/\d{1,2}:\d{2}\s*[AP]M\s*-\s*\d{1,2}:\d{2}\s*[AP]M/i', $nhan ) ? str_replace( ' ', '', $nhan ) : '';
	if ( ! $gio && '' !== $nhan ) {
		array_unshift( $items, $nhan );
	}
	$goc = (float) $sp->get_regular_price();
	$ban = (float) $sp->get_price();
	return array(
		'name'  => html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' ),
		'url'   => get_permalink( $pid ),
		'img'   => rooty_tc_anh( $sp->get_image_id() ),
		'old'   => $goc > $ban ? (int) round( $goc ) : 0,
		'price' => $ban > 0 ? (int) round( $ban ) : 0,
		'time'  => $gio,
		'items' => array_slice( $items, 0, 7 ),
		'ngung' => function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $pid ),
	);
}

function rooty_tc_d() {
	$d = array( 'day' => array(), 'package' => array(), 'combo' => array(), 'tickets' => array(), 'press_logos' => array(), 'partners' => array(), 'blog' => array(), 'tab' => array() );
	if ( ! function_exists( 'get_field' ) ) {
		return $d;
	}
	$p = ROOTY_TC_TRANG;
	// Khối tour / combo: «Product Tour Home» — mỗi dòng một danh mục sản phẩm, 6 sản phẩm đầu (thứ tự như danh mục: thứ tự sắp xếp, mới trước)
	$khoa = array( 'day', 'package', 'combo' );
	foreach ( array_values( (array) get_field( 'product_tour_home', $p ) ) as $i => $r ) {
		if ( ! isset( $khoa[ $i ] ) || ! is_array( $r ) ) {
			continue;
		}
		$d['tab'][ $khoa[ $i ] ] = trim( wp_strip_all_tags( (string) ( $r['title_product_tour_home'] ?? '' ) ) );
		$cat = $r['category_product_tour_home'] ?? null;
		$ids = array_filter( array_map( function ( $c ) {
			return is_object( $c ) ? (int) $c->term_id : (int) $c;
		}, is_array( $cat ) ? $cat : array( $cat ) ) );
		if ( ! $ids ) {
			continue;
		}
		$q = get_posts( array(
			'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 6, 'fields' => 'ids', 'suppress_filters' => false,
			'orderby'   => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $ids ) ),
		) );
		foreach ( $q as $pid ) {
			$t = rooty_tc_the( $pid );
			if ( $t ) {
				$d[ $khoa[ $i ] ][] = $t;
			}
		}
	}
	// Tiêu đề khối tour: dòng đầu «Product Hot» đang bật
	foreach ( (array) get_field( 'product_hot', $p ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['active_product_hot'] ) && '' !== trim( (string) $r['title_produce_hot'] ) ) {
			$d['tieu_de'] = array( 'title' => trim( wp_strip_all_tags( $r['title_produce_hot'] ) ), 'desc' => trim( wp_strip_all_tags( (string) ( $r['desc_produce_hot'] ?? '' ) ) ) );
			break;
		}
	}
	// Vé: 6 vé đầu «Danh sách vé» của trang Vé tham quan (giao diện vé mới, snippet #87722)
	if ( function_exists( 'rooty_vtq_gia_tu' ) ) {
		foreach ( array_slice( array_filter( (array) get_field( 'rt_vtq_dm_ve', 286 ) ), 0, 6 ) as $v ) {
			$vid = is_object( $v ) ? (int) $v->ID : (int) $v;
			if ( 'publish' !== get_post_status( $vid ) ) {
				continue;
			}
			$kv   = (array) get_field( 'rt_vtq_khu_vuc', $vid );
			$vung = in_array( 'bac', $kv, true ) ? 'Bắc đảo' : ( in_array( 'nam', $kv, true ) ? 'Nam đảo' : ( in_array( 'show', $kv, true ) ? 'Show tối' : '' ) );
			$tg   = trim( (string) get_field( 'rt_vtq_thoi_gian', $vid ) );
			$d['tickets'][] = array(
				'name'   => trim( (string) get_field( 'rt_vtq_the_tieu_de', $vid ) ) ?: html_entity_decode( get_the_title( $vid ), ENT_QUOTES, 'UTF-8' ),
				'url'    => get_permalink( $vid ),
				'img'    => rooty_tc_anh( get_field( 'rt_vtq_the_anh', $vid ) ?: get_post_thumbnail_id( $vid ) ),
				'region' => trim( implode( ' · ', array_filter( array( $vung, $tg ) ) ) ),
				'cat'    => trim( (string) get_field( 'rt_vtq_the_loai', $vid ) ),
				'perk'   => trim( (string) get_field( 'rt_vtq_the_tick', $vid ) ),
				'price'  => (int) rooty_vtq_gia_tu( $vid ),
				'ngung'  => function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $vid ),
			);
		}
	}
	// Logo báo: «Home Paper Slider»
	foreach ( (array) get_field( 'home_paper_slider', $p ) as $r ) {
		$id = is_array( $r ) ? ( $r['home_paper_slider_logo'] ?? 0 ) : 0;
		$id = is_array( $id ) ? (int) ( $id['ID'] ?? 0 ) : (int) $id;
		$u  = rooty_tc_anh( $id, 'medium' );
		if ( $u && ! in_array( $u, array_column( $d['press_logos'], 'img' ), true ) ) {
			$d['press_logos'][] = array( 'img' => $u, 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		}
	}
	// Logo đối tác: khung trang chủ mới; trống → logo đang có trên trang chủ cũ
	foreach ( (array) get_field( 'rt_tc_doi_tac', $p ) as $id ) {
		$u = rooty_tc_anh( $id, 'medium' );
		if ( $u ) {
			$d['partners'][] = array( 'img' => $u, 'alt' => (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
		}
	}
	if ( ! $d['partners'] ) {
		$d['partners'] = json_decode( <<<'RTTC'
/*DOITAC*/
RTTC
		, true );
	}
	// Kinh nghiệm: «Exp Travel Home» — danh mục bài, 3 bài mới nhất
	foreach ( (array) get_field( 'exp_travel_home', $p ) as $r ) {
		$cat = is_array( $r ) ? ( $r['list_exp_trvavel_home'] ?? null ) : null;
		$ids = array_filter( array_map( function ( $c ) {
			return is_object( $c ) ? (int) $c->term_id : (int) $c;
		}, is_array( $cat ) ? $cat : array( $cat ) ) );
		if ( ! $ids ) {
			continue;
		}
		foreach ( get_posts( array( 'post_type' => 'post', 'posts_per_page' => 3, 'category__in' => $ids, 'suppress_filters' => false ) ) as $b ) {
			$d['blog'][] = array(
				'title' => html_entity_decode( get_the_title( $b ), ENT_QUOTES, 'UTF-8' ),
				'url'   => get_permalink( $b ),
				'img'   => rooty_tc_anh( get_post_thumbnail_id( $b ), 'medium_large' ),
				'desc'  => html_entity_decode( wp_strip_all_tags( get_the_excerpt( $b ) ), ENT_QUOTES, 'UTF-8' ),
			);
		}
		break;
	}
	// Banner: khung trang chủ mới
	foreach ( (array) get_field( 'rt_tc_hero', $p ) as $r ) {
		if ( is_array( $r ) ) {
			$d['hero'][] = array(
				'img' => rooty_tc_anh( $r['anh'] ?? 0, 'full' ), 'nhan' => (string) ( $r['nhan'] ?? '' ), 'tieu_de' => (string) ( $r['tieu_de'] ?? '' ),
				'phu_de' => (string) ( $r['phu_de'] ?? '' ), 'nghieng' => (string) ( $r['nghieng'] ?? '' ), 'mo_ta' => (string) ( $r['mo_ta'] ?? '' ),
				'nut' => (string) ( $r['nut'] ?? '' ), 'link' => (string) ( $r['link'] ?? '' ),
			);
		}
	}
	// Đánh giá Google: tab «🆕 Đánh giá Google» (chưa lưu thì hiện sẵn bản nguyên văn 11/12/2026)
	$mac = rooty_tc_gg_mac();
	$rv  = array();
	foreach ( (array) get_field( 'rt_tc_gg', $p ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['noi_dung'] ?? '' ) ) ) {
			$rv[] = array( 'name' => trim( (string) $r['ten'] ), 'stars' => max( 1, min( 5, (int) ( $r['sao'] ?: 5 ) ) ), 'text' => trim( (string) $r['noi_dung'] ), 'tour' => trim( (string) $r['tour'] ), 'time' => trim( (string) $r['thoi_gian'] ) );
		}
	}
	if ( ! $rv && '' === (string) get_post_meta( $p, 'rt_tc_gg', true ) ) { // ô chưa lưu lần nào → bản nguyên văn đang dùng
		$rv = array_values( (array) ( $mac['reviews'] ?? array() ) );
	}
	$d['google'] = array(
		'url'         => (string) ( get_field( 'rt_tc_gg_url', $p ) ?: ( $mac['url'] ?? '' ) ),
		'diem'        => (string) ( get_field( 'rt_tc_gg_diem', $p ) ?: ( $mac['diem'] ?? '' ) ),
		'so_danh_gia' => (string) ( get_field( 'rt_tc_gg_so', $p ) ?: ( $mac['so_danh_gia'] ?? '' ) ),
		'reviews'     => $rv,
	);
	return $d;
}

/* Ô hướng dẫn đầu trang sửa Trang chủ (chị Hân 30/12/2026: dùng quản trị không cần AI): khối nào lấy dữ liệu ở ô nào. */
add_action( 'admin_notices', function () {
	global $pagenow;
	if ( 'post.php' !== $pagenow || ROOTY_TC_TRANG !== (int) ( $_GET['post'] ?? 0 ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$d    = rooty_tc_d();
	$bat  = (bool) get_field( 'rt_tc_bat', ROOTY_TC_TRANG );
	$canh = array();
	foreach ( array( 'day' => 'Tour trong ngày', 'package' => 'Tour trọn gói', 'combo' => 'Combo' ) as $k => $ten ) {
		if ( ! $d[ $k ] ) {
			$canh[] = 'Khối «' . $ten . '» không có sản phẩm — kiểm «Product Tour Home» (danh mục sản phẩm) trong khung Home Field new.';
		}
	}
	if ( ! $d['tickets'] ) { $canh[] = 'Khối vé trống — kiểm «Danh sách vé» ở trang Vé tham quan.'; }
	if ( ! $d['blog'] ) { $canh[] = 'Khối «Kinh nghiệm» trống — kiểm «Exp Travel Home» (danh mục bài).'; }
	$rows = array(
		array( 'Banner 3 slide', 'Khung Home Field new › tab 🆕 Banner giao diện mới (ô trống = chữ mẫu)', count( (array) ( $d['hero'] ?? array() ) ) . ' slide đã nhập' ),
		array( 'Tiêu đề khối tour', 'Home Field new › Product Hot (dòng đầu đang bật)', esc_html( $d['tieu_de']['title'] ?? '—' ) ),
		array( 'Tour trong ngày · Tour trọn gói · Combo', 'Home Field new › Product Tour Home (tên khối + danh mục, 6 sản phẩm đầu)', count( $d['day'] ) . ' · ' . count( $d['package'] ) . ' · ' . count( $d['combo'] ) . ' sản phẩm' ),
		array( 'Vé tham quan', 'Trang Vé tham quan › «Danh sách vé» (6 vé đầu)', count( $d['tickets'] ) . ' vé' ),
		array( 'Logo báo chí', 'Home Field new › Home Paper Slider (logo)', count( $d['press_logos'] ) . ' logo' ),
		array( 'Logo đối tác', 'Khung Home Field new › tab 🆕 Logo đối tác (trống = 6 logo cũ)', count( $d['partners'] ) . ' logo' ),
		array( 'Kinh nghiệm đi Phú Quốc', 'Home Field new › Exp Travel Home (danh mục bài, 3 bài mới nhất)', count( $d['blog'] ) . ' bài' ),
		array( 'Đánh giá Google', 'Khung Home Field new › tab 🆕 Đánh giá Google', count( (array) ( $d['google']['reviews'] ?? array() ) ) . ' đánh giá' ),
	);
	$hang = implode( '', array_map( function ( $r ) { return '<tr><th>' . esc_html( $r[0] ) . '</th><td>' . esc_html( $r[1] ) . '</td><td>' . $r[2] . '</td></tr>'; }, $rows ) );
	echo '<div class="notice rt-tg-ghi' . ( $canh ? ' rt-canh' : '' ) . '"><p>' . ( $bat ? '<b style="color:#1f6f68">Khách đang thấy trang chủ mới</b>' : '<b>Khách đang thấy trang chủ cũ</b>' )
		. ' · <a target="_blank" href="' . esc_url( home_url( '/?giao_dien=moi' ) ) . '">Xem thử trang chủ mới</a> · <a href="' . esc_url( admin_url( 'admin.php?page=rooty-giao-dien-moi' ) ) . '">Bảng điều khiển (bật / tắt)</a></p>'
		. ( $canh ? '<p><strong>Cần xem lại (' . count( $canh ) . ')</strong></p><ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. '<details><summary><b>Khối nào trên trang chủ mới lấy dữ liệu ở đâu</b></summary><table class="rt-tg-bgia"><tr><th>Khối</th><th>Sửa ở</th><th>Đang có</th></tr>' . $hang . '</table></details></div>'
		. '<style>.rt-tg-ghi{border-left-color:#1f6f68}.rt-tg-ghi.rt-canh{border-left-color:#dba617}.rt-tg-ghi ul{list-style:disc;margin-left:20px}.rt-tg-bgia{border-collapse:collapse;margin:6px 0 10px}.rt-tg-bgia th,.rt-tg-bgia td{border:1px solid #dcdcde;padding:5px 8px;text-align:left;vertical-align:top;font-size:13px}.rt-tg-bgia th{background:#f6f7f7}</style>';
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_front_page() || ROOTY_TC_TRANG !== (int) get_queried_object_id() ) {
		return;
	}
	$che = rooty_tc_che_do();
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
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Cormorant+Garamond:ital,wght@1,600&display=swap">' . "\n";
	}, 20 );
	get_header();
	?>
<style id="rt-tc-css">
<?php echo <<<'RTTC'
/*CSS*/
RTTC;
?>
</style>
<script>window.RT_TC_D = <?php echo wp_json_encode( rooty_tc_d(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;</script>
<script id="rt-tc-phu">
<?php echo <<<'RTTC'
/*PHU*/
RTTC;
?>
</script>
<?php echo <<<'RTTC'
/*BODY*/
RTTC;
?>
<div class="rt-tg-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_TC_CF7 . '"]' ); ?></div>
<script id="rt-tc-js">
<?php echo <<<'RTTC'
/*JS*/
RTTC;
?>
</script>
	<?php
	get_footer();
	exit;
} );
