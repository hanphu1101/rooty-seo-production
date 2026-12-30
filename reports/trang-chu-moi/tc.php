<?php
/* ===================================================================================================
 * Rooty · Trang chủ giao diện mới — snippet riêng (không dùng chung snippet vé / tour / combo).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/trang-chu/, đúng mẫu rootyphuquoc.netlify.app).
 *   Header / footer là của theme (get_header / get_footer); bỏ header + footer riêng của mẫu.
 * - URL / title / canonical / schema giữ của Rank Math + WPCode (snippet không chèn schema). H1 giữ chữ của trang chủ đang chạy.
 * - Dữ liệu (CMS) theo trang chủ cũ — page 15651, khung «Home Field new» của theme, sửa ở đó là trang cũ lẫn trang mới cùng đổi:
 *   «Product Tour Home» (3 dòng: Tour trong ngày · Tour trọn gói · Combo — tên + danh mục sản phẩm), «Product Hot» (tiêu đề khối tour),
 *   «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm). Vé: danh sách vé của trang Vé tham quan (page 286).
 *   Thêm (khung «Rooty · Trang chủ (giao diện mới)»): banner 3 slide của mẫu, logo đối tác. Đánh giá Google: nguyên văn trên Google Maps (11/12/2026).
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
	acf_add_local_field_group( array(
		'key'        => 'group_rttc_nd',
		'title'      => 'Rooty · Trang chủ (giao diện mới) — banner & đối tác',
		'position'   => 'normal',
		'menu_order' => 99,
		'location'   => $o,
		'fields'     => array(
			array( 'key' => 'field_rttc_ghi', 'label' => '', 'name' => '', 'type' => 'message',
				'message' => 'Trang chủ mới lấy dữ liệu ở khung <strong>Home Field new</strong> (của trang chủ cũ): «Product Tour Home» (Tour trong ngày · Tour trọn gói · Combo nghỉ dưỡng — tên khối + danh mục sản phẩm, 6 sản phẩm đầu danh mục), «Product Hot» (tiêu đề + mô tả khối tour), «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm, 3 bài mới nhất). Vé tham quan: 6 vé đầu ở «Danh sách vé» của trang Vé tham quan. Ở đây chỉ nhập phần trang cũ không có.' ),
			array( 'key' => 'field_rttc_tab1', 'label' => 'Banner (3 slide)', 'type' => 'tab' ),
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
			array( 'key' => 'field_rttc_tab2', 'label' => 'Logo đối tác', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_dt', 'name' => 'rt_tc_doi_tac', 'label' => 'Logo đối tác (chạy ngang)', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'insert' => 'append',
				'instructions' => 'Ảnh logo nền trong; chữ thay thế (alt) của ảnh = tên đối tác. Trống = 6 logo đối tác đang có trên trang chủ cũ.' ),
		),
	) );
} );

/* ---------- Ghi chú tiếng Việt cho từng ô của khung «Home Field new» (theme) — chị Hân 30/12/2026 ----------
 * Chỉ đổi chữ hiển thị trong trang sửa Trang chủ (nhãn tiếng Việt + tên gốc, ghi chú «dùng ở trang cũ / trang mới»); không đổi tên ô, không đổi dữ liệu. */
function rooty_tc_ghi_o() {
	$cu  = '🔸 Chỉ trang chủ CŨ. Trang chủ mới không dùng ô này.';
	$hai = '✅ Dùng cho CẢ trang chủ cũ và trang chủ mới.';
	return array(
		'home_banner_top'                   => array( 'Banner đầu trang (1 ảnh)', $cu ),
		'home_banner_top_image'             => array( 'Ảnh banner – máy tính', $cu ),
		'home_banner_mobile_top_image'      => array( 'Ảnh banner – điện thoại', $cu ),
		'btn_home_banner'                   => array( 'Nút trên banner', $cu ),
		'title_btn_home_banner'             => array( 'Chữ nút', '' ),
		'link_btn_home_banner'              => array( 'Link nút', '' ),
		'home_banner_top_content'           => array( 'Chữ trên banner', $cu ),
		'link_home_banner_top_content'      => array( 'Link khi bấm banner', $cu ),
		'home_banner_slides'                => array( 'Banner trượt (nhiều ảnh)', $cu . ' Banner trang mới nhập ở khung «Rooty · Trang chủ (giao diện mới)» › tab Banner (ảnh nền trơn, không in chữ).' ),
		'banner_image'                      => array( 'Ảnh – máy tính', '' ),
		'banner_mobile_image'               => array( 'Ảnh – điện thoại', '' ),
		'banner_content'                    => array( 'Chữ trên ảnh', '' ),
		'banner_link'                       => array( 'Link khi bấm ảnh', '' ),
		'button_text'                       => array( 'Chữ nút', '' ),
		'button_link'                       => array( 'Link nút', '' ),
		'product_hot'                       => array( 'Khối sản phẩm nổi bật', '✅ Trang chủ MỚI lấy «Tiêu đề» + «Mô tả» của dòng ĐẦU TIÊN đang bật làm tiêu đề khối tour (vd «Khám Phá Phú Quốc Cuối Năm»). 🔸 Danh sách sản phẩm chọn tay chỉ hiện ở trang cũ.' ),
		'title_produce_hot'                 => array( 'Tiêu đề khối', $hai ),
		'desc_produce_hot'                  => array( 'Mô tả ngắn dưới tiêu đề', $hai ),
		'list_product_hot'                  => array( 'Sản phẩm chọn tay', $cu ),
		'active_product_hot'                => array( 'Bật dòng này', 'Tắt = không hiện. Trang mới lấy dòng đầu tiên đang bật.' ),
		'home_service_below_banner'         => array( '4 ô cam kết dưới banner', $cu ),
		'home_service_below_banner_icon'    => array( 'Biểu tượng', '' ),
		'home_service_below_banner_content' => array( 'Nội dung ô', '' ),
		'home_paper_title'                  => array( 'Tiêu đề khối Báo chí', $cu ),
		'home_paper_slider'                 => array( 'Báo chí viết về Rooty Trip', '✅ Trang chủ MỚI chỉ lấy LOGO báo (dải logo chạy ngang). 🔸 Ảnh, tiêu đề, mô tả, link bài báo chỉ hiện ở trang cũ.' ),
		'home_paper_slider_logo'            => array( 'Logo báo', $hai ),
		'home_paper_slider_banner'          => array( 'Ảnh bài báo', $cu ),
		'home_paper_slider_content'         => array( 'Tiêu đề bài báo', $cu ),
		'home_paper_slider_cap'             => array( 'Mô tả bài báo', $cu ),
		'home_paper_slider_text'            => array( 'Link bài báo gốc', $cu ),
		'product_tour_home'                 => array( 'Khối sản phẩm theo danh mục', '✅ Trang chủ MỚI dùng 3 dòng ĐẦU: dòng 1 = Tour trong ngày · dòng 2 = Tour trọn gói · dòng 3 = Combo. Lấy «Tên khối» + «Danh mục sản phẩm», hiện 6 sản phẩm đầu của danh mục (thứ tự sắp xếp của sản phẩm). Không đổi thứ tự 3 dòng này.' ),
		'title_product_tour_home'           => array( 'Tên khối', $hai ),
		'desc_product_tour_home'            => array( 'Mô tả khối', $cu ),
		'btn_product_tour_home'             => array( 'Nút của khối', $cu ),
		'title_btn_product_tour_home'       => array( 'Chữ nút', '' ),
		'link_btn_product_tour_home'        => array( 'Link nút', '' ),
		'select_type_product_tour_home'     => array( 'Loại sản phẩm', $cu ),
		'category_product_tour_home'        => array( 'Danh mục sản phẩm', $hai . ' Đổi danh mục là đổi sản phẩm hiện trong khối.' ),
		'hintro_home_page'                  => array( 'Giới thiệu & địa điểm', $cu ),
		'home_hintro_title'                 => array( 'Tiêu đề', '' ),
		'home_hintro_desc'                  => array( 'Mô tả', '' ),
		'home_hintro'                       => array( 'Danh sách địa điểm', '' ),
		'home_hintro_image'                 => array( 'Ảnh', '' ),
		'link_home_hintro_image'            => array( 'Link', '' ),
		'home_why_pick_me'                  => array( 'Vì sao chọn Rooty Trip', $cu ),
		'home_why_pick_me_title'            => array( 'Tiêu đề', '' ),
		'home_why_pick_me_list'             => array( 'Danh sách lý do', '' ),
		'home_why_pick_me_list_icon'        => array( 'Biểu tượng', '' ),
		'home_why_pick_me_list_title'       => array( 'Tiêu đề lý do', '' ),
		'home_why_pick_me_list_cap'         => array( 'Mô tả lý do', '' ),
		'home_why_pick_me_background'       => array( 'Ảnh nền khối «Vì sao chọn»', $cu ),
		'exp_travel_home'                   => array( 'Khối Kinh nghiệm du lịch (bài viết)', '✅ Trang chủ MỚI lấy «Danh mục bài» của dòng đầu, hiện 3 bài mới nhất (ảnh đại diện, tiêu đề, đoạn trích).' ),
		'title_exp_travel_home'             => array( 'Tiêu đề khối', $cu ),
		'list_exp_trvavel_home'             => array( 'Danh mục bài', $hai ),
	);
}
add_filter( 'acf/prepare_field', function ( $field ) {
	if ( empty( $field['name'] ) || ! is_admin() ) {
		return $field;
	}
	global $post;
	if ( ! $post || ROOTY_TC_TRANG !== (int) $post->ID ) {
		return $field;
	}
	$m = rooty_tc_ghi_o();
	// ô con của repeater có name dạng acf[...][row][key] khi hiển thị → so theo _name (tên gốc)
	$ten = ! empty( $field['_name'] ) ? $field['_name'] : $field['name'];
	if ( ! isset( $m[ $ten ] ) ) {
		return $field;
	}
	$goc = trim( (string) $field['label'] );
	$field['label'] = $m[ $ten ][0] . ( $goc && $goc !== $m[ $ten ][0] ? ' (' . $goc . ')' : '' );
	if ( '' !== $m[ $ten ][1] ) {
		$field['instructions'] = $m[ $ten ][1] . ( ! empty( $field['instructions'] ) ? ' ' . $field['instructions'] : '' );
	}
	return $field;
} );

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
	$d['google'] = json_decode( <<<'RTTC'
/*GOOGLE*/
RTTC
	, true );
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
		array( 'Banner 3 slide', 'Khung «Rooty · Trang chủ (giao diện mới) — banner & đối tác» › tab Banner (ô trống = chữ mẫu)', count( (array) ( $d['hero'] ?? array() ) ) . ' slide đã nhập' ),
		array( 'Tiêu đề khối tour', 'Home Field new › Product Hot (dòng đầu đang bật)', esc_html( $d['tieu_de']['title'] ?? '—' ) ),
		array( 'Tour trong ngày · Tour trọn gói · Combo', 'Home Field new › Product Tour Home (tên khối + danh mục, 6 sản phẩm đầu)', count( $d['day'] ) . ' · ' . count( $d['package'] ) . ' · ' . count( $d['combo'] ) . ' sản phẩm' ),
		array( 'Vé tham quan', 'Trang Vé tham quan › «Danh sách vé» (6 vé đầu)', count( $d['tickets'] ) . ' vé' ),
		array( 'Logo báo chí', 'Home Field new › Home Paper Slider (logo)', count( $d['press_logos'] ) . ' logo' ),
		array( 'Logo đối tác', 'Khung trang chủ mới › tab Logo đối tác (trống = 6 logo cũ)', count( $d['partners'] ) . ' logo' ),
		array( 'Kinh nghiệm đi Phú Quốc', 'Home Field new › Exp Travel Home (danh mục bài, 3 bài mới nhất)', count( $d['blog'] ) . ' bài' ),
		array( 'Đánh giá Google', 'Cố định trong code (nguyên văn Google Maps 11/12/2026) — nhờ cập nhật khi cần', count( (array) ( $d['google']['reviews'] ?? array() ) ) . ' đánh giá' ),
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
