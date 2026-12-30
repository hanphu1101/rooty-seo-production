<?php
/* ===================================================================================================
 * Rooty · «Tour Phú Quốc trọn gói» giao diện mới — snippet riêng (không dùng chung snippet tour trong ngày / vé / combo / tour đoàn / dịch vụ).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/tour-phu-quoc-tron-goi/, theo mẫu rootyphuquoc.netlify.app/tour-phu-quoc-tron-goi/).
 *   Header / footer là của theme (get_header / get_footer); bỏ thanh 4 tab, danh mục combo, chi tiết combo của mẫu (combo có trang riêng).
 * - Trang danh sách: page 2496 /tour-phu-quoc-tron-goi/ — chỉ phần «Danh mục tour»; bấm thẻ tour mở trang sản phẩm thật.
 * - Trang chi tiết: 9 tour trọn gói có sẵn (so slug, rooty_tg_slugs) + sản phẩm bật ô «Thuộc trang Tour trọn gói giao diện mới» (rt_tg_moi; tour mới tạo
 *   trong danh mục Tour trọn gói tự bật, chị Hân 30/12/2026) — phần «Chi tiết tour» của mẫu với đúng tour đó.
 * - URL / title / canonical / schema giữ của Rank Math (snippet không chèn schema).
 * - Dữ liệu: bản local (tron-goi.json, giá CT7–CT10 theo wiki 03.2) làm mặc định; tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_TG_SP).
 * - Đặt tour = gửi yêu cầu qua Contact Form 7 #83196 (form ẩn, cùng hộp thư + Turnstile), chưa phải xác nhận — Rooty gọi / Zalo báo giá.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_tg_bat) ở page 2496 và ở từng sản phẩm. Chưa bật: người có quyền sửa xem thử ?giao_dien=moi (noindex).
 *   ?giao_dien=cu: giao diện cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_TG_TRANG' ) ) {
	define( 'ROOTY_TG_TRANG', 2496 );
}
if ( ! defined( 'ROOTY_TG_CF7' ) ) {
	define( 'ROOTY_TG_CF7', 83196 );
}

/** Slug 9 sản phẩm tour trọn gói (D.tron_goi.tours của bản local). */
function rooty_tg_slugs() {
	return array( /*SLUGS*/ );
}

/** Nhóm khách cho ô «Nhóm khách phù hợp» (danh sách chị Hân gửi 30/12/2026). */
function rooty_tg_nhom_ds() {
	return array(
		'Gia đình (có trẻ em, người lớn tuổi)',
		'Gia đình (chỉ người lớn)',
		'Cặp đôi trải nghiệm chụp ảnh đẹp',
		'Đoàn công ty (Team Building Gala)',
		'Nghỉ dưỡng ít di chuyển (3-5 sao)',
		'Tour khám phá, trải nghiệm',
		'Tour riêng',
		'Combo tự túc, tour tiết kiệm',
		'Khách muốn trải nghiệm trọn vẹn, cao cấp (cặp đôi/gia đình/khách lẻ)',
	);
}

/** ID sản phẩm tour trọn gói giao diện mới (bản tiếng Việt): 9 tour có sẵn + sản phẩm bật ô rt_tg_moi. $lai = true: đọc lại (vừa đổi ô). */
function rooty_tg_ids( $lai = false ) {
	static $ds = null;
	if ( null !== $ds && ! $lai ) {
		return $ds;
	}
	global $wpdb;
	$ds = array();
	foreach ( rooty_tg_slugs() as $s ) {
		$p = get_page_by_path( $s, OBJECT, 'product' );
		if ( $p && 'trash' !== $p->post_status ) {
			$ds[] = (int) $p->ID;
		}
	}
	$moi = $wpdb->get_col( "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'rt_tg_moi' AND m.meta_value = '1' WHERE p.post_type = 'product' AND p.post_status NOT IN ( 'trash', 'inherit', 'auto-draft' ) ORDER BY p.post_date ASC" );
	foreach ( array_map( 'intval', $moi ) as $id ) {
		$ng = apply_filters( 'wpml_element_language_code', null, array( 'element_id' => $id, 'element_type' => 'product' ) );
		if ( ( ! $ng || 'vi' === $ng ) && ! in_array( $id, $ds, true ) ) {
			$ds[] = $id;
		}
	}
	return $ds;
}

/** «Xem thêm tour» (chị Hân 30/12/2026): mọi tour đang đăng trong danh mục «Tour trọn gói» chưa thuộc giao diện mới — trang danh mục để sau nút
 *  «Xem thêm … tour», bấm mới hiện. Khách chỉ thấy khi bật ô «Hiện nút Xem thêm tour cho khách» (rt_tgds_xem_them, page 2496);
 *  chưa bật: chỉ người có quyền sửa mở ?giao_dien=moi thấy (thẻ ghi «Xem thử · khách chưa thấy»). */
function rooty_tg_xem_them_khach() {
	return function_exists( 'get_field' ) && (bool) get_field( 'rt_tgds_xem_them', ROOTY_TG_TRANG );
}
function rooty_tg_xem_thu() {
	return ! is_admin() && 'moi' === ( $_GET['giao_dien'] ?? '' ) && current_user_can( 'edit_pages' );
}
function rooty_tg_xem_them() {
	static $ds = null;
	if ( null !== $ds ) {
		return $ds;
	}
	$ds = array();
	if ( is_admin() || ! ( rooty_tg_xem_thu() || rooty_tg_xem_them_khach() ) ) {
		return $ds;
	}
	$q = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => false, 'orderby' => 'date', 'order' => 'DESC',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => 54, 'include_children' => true ) ) ) );
	foreach ( array_map( 'intval', $q ) as $id ) {
		if ( ! in_array( $id, rooty_tg_ids(), true ) ) {
			$ds[] = $id;
		}
	}
	return $ds;
}

/** Sản phẩm có thuộc tour trọn gói giao diện mới không. */
function rooty_tg_la_tour( $id ) {
	// bản nháp vừa tạo bằng nút «+ Thêm …» (chưa lưu lần nào) cũng tính, để trang «Thêm» mở ra là khung mới
	return in_array( (int) $id, rooty_tg_ids(), true ) || ( 'auto-draft' === get_post_status( $id ) && get_post_meta( (int) $id, 'rt_tg_moi', true ) )
		|| in_array( (int) $id, rooty_tg_xem_them(), true );
}

/** Khoá dữ liệu của tour trong window.RT_TG_SP: slug; bản nháp chưa có slug → «sp-ID». */
function rooty_tg_khoa( $id ) {
	$s = (string) get_post_field( 'post_name', $id );
	return '' !== $s ? $s : 'sp-' . (int) $id;
}

/** false = giao diện cũ · 'bat' = đã bật cho khách · 'xem' = người có quyền sửa xem thử (?giao_dien=moi). */
function rooty_tg_che_do( $id ) {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_tg_bat', $id ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_post', $id ) ) ? 'xem' : false;
}

/** Tên, giá, link, ảnh (đại diện + thư viện, cỡ large) của các sản phẩm tour trọn gói đang bán → ghi đè dữ liệu bản local theo slug. */
function rooty_tg_sp() {
	$out = array();
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $out;
	}
	$xem = is_singular( 'product' ) ? (int) get_queried_object_id() : 0; // trang chi tiết đang xem (kể cả bản nháp xem thử)
	foreach ( array_merge( rooty_tg_ids(), rooty_tg_xem_them() ) as $pid ) {
		$p = get_post( $pid );
		if ( ! $p || ( 'publish' !== $p->post_status && $pid !== $xem ) ) {
			continue;
		}
		$slug = rooty_tg_khoa( $pid );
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
			'url'   => in_array( $pid, rooty_tg_xem_them(), true ) && rooty_tg_xem_thu() ? add_query_arg( 'giao_dien', 'moi', get_permalink( $p ) ) : get_permalink( $p ),
			'them'  => in_array( $pid, rooty_tg_xem_them(), true ), // để sau nút «Xem thêm tour»
			'xem'   => in_array( $pid, rooty_tg_xem_them(), true ) && ! rooty_tg_xem_them_khach(), // khách chưa thấy (chỉ xem thử)
			'imgs'  => array_values( array_unique( $anh ) ),
			'ngung' => function_exists( 'get_field' ) && (bool) get_field( 'rt_tg_ngung', $p->ID ),
			'moi'   => ! in_array( $slug, rooty_tg_slugs(), true ), // tour thêm sau (không có trong bản mẫu)
			'lt'    => rooty_tg_lt( $p->ID ),
			'ct'    => rooty_tg_ct( $p->ID ),
		);
	}
	return $out;
}

/* ---------- Công tắc trong trang quản trị ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_ds',
		'title'    => 'Rooty · Tour trọn gói (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TG_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttg_bat', 'name' => 'rt_tg_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Tắt: khách thấy trang cũ. Xem thử giao diện mới (người có quyền sửa): thêm ?giao_dien=moi vào link trang. Bật xong nhớ xoá cache WP Rocket.' ),
			array( 'key' => 'field_rttgds_xem_them', 'name' => 'rt_tgds_xem_them', 'label' => 'Hiện nút «Xem thêm tour» cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Nút dưới danh sách tour: bấm mới hiện các tour còn lại trong danh mục «Tour trọn gói». Tắt: chỉ người có quyền sửa xem thử (?giao_dien=moi). Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_sp',
		'title'    => 'Rooty · Tour trọn gói (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttg_sp_bat', 'name' => 'rt_tg_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Trang chi tiết tour theo mẫu mới. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link sản phẩm. Bật xong nhớ xoá cache WP Rocket.' ),
			array( 'key' => 'field_rttg_sp_moi', 'name' => 'rt_tg_moi', 'label' => 'Thuộc trang Tour trọn gói giao diện mới', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Bật: tour có thẻ ở trang /tour-phu-quoc-tron-goi/ mới và trang chi tiết dùng khung nhập mới (lưu xong tải lại trang để thấy các tab mới). Tour mới tạo trong danh mục «Tour trọn gói» tự bật. 9 tour có sẵn luôn thuộc giao diện mới.' ),
			array( 'key' => 'field_rttg_sp_ngung', 'name' => 'rt_tg_ngung', 'label' => 'Ngưng bán', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0, 'ui_on_text' => 'Ngưng bán', 'ui_off_text' => 'Đang bán',
				'instructions' => 'Bật: thẻ tour ở trang danh mục hiện «Ngưng bán», trang chi tiết ẩn nút giữ chỗ / tư vấn, hiện thông báo + nút gọi hotline (giao diện mới).' ),
		),
	) );
} );

/* Nội dung trang danh mục /tour-phu-quoc-tron-goi/ (chị Hân 29/12/2026): banner, số liệu, ảnh banner, Cẩm nang, Câu hỏi thường gặp.
 * Ô trống = trang dùng nội dung mặc định của mẫu (số tour tự đếm, ảnh mặc định…). */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_dsnd',
		'title'    => 'Rooty · Nội dung trang Tour trọn gói (giao diện mới)',
		'position' => 'normal',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TG_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttgds_tab1', 'label' => 'Banner', 'type' => 'tab' ),
			array( 'key' => 'field_rttgds_nhan', 'name' => 'rt_tgds_nhan', 'label' => 'Nhãn nhỏ trên tiêu đề', 'type' => 'text', 'placeholder' => '🏝️ KHỞI HÀNH HẰNG NGÀY CÙNG ROOTY TRIP' ),
			array( 'key' => 'field_rttgds_tieu', 'name' => 'rt_tgds_tieu_de', 'label' => 'Tiêu đề (H1)', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => 'Tour Phú Quốc Trọn Gói' ),
			array( 'key' => 'field_rttgds_mau', 'name' => 'rt_tgds_tieu_de_mau', 'label' => 'Phần tiêu đề tô màu vàng', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => '3N2Đ & 4N3Đ' ),
			array( 'key' => 'field_rttgds_mota', 'name' => 'rt_tgds_mo_ta', 'label' => 'Đoạn mô tả', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
			array( 'key' => 'field_rttgds_so', 'name' => 'rt_tgds_so', 'label' => '3 ô số liệu', 'type' => 'repeater', 'layout' => 'table', 'max' => 3, 'button_label' => '+ Thêm ô',
				'instructions' => 'Trống = 3 ô mặc định (số tour tự đếm · thời lượng · «2025 Đời xe công ty»). Chỉ ghi số liệu có thật.',
				'sub_fields' => array(
					array( 'key' => 'field_rttgds_so_so', 'name' => 'so', 'label' => 'Số / chữ lớn', 'type' => 'text', 'placeholder' => '9' ),
					array( 'key' => 'field_rttgds_so_nhan', 'name' => 'nhan', 'label' => 'Nhãn', 'type' => 'text', 'placeholder' => 'Chương trình tour' ),
				) ),
			array( 'key' => 'field_rttgds_anh', 'name' => 'rt_tgds_anh', 'label' => 'Ảnh banner (3 ảnh: ảnh đầu là ảnh lớn)', 'type' => 'gallery', 'return_format' => 'id', 'max' => 3, 'preview_size' => 'medium',
				'instructions' => 'Trống = ảnh mặc định.' ),
			array( 'key' => 'field_rttgds_tab2', 'label' => 'Cẩm nang', 'type' => 'tab' ),
			array( 'key' => 'field_rttgds_cn_tieu', 'name' => 'rt_tgds_cn_tieu_de', 'label' => 'Tiêu đề khối', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => '📖 Cẩm nang từ chuyên mục «Cùng đọc»' ),
			array( 'key' => 'field_rttgds_cn_nhan', 'name' => 'rt_tgds_cn_nhan', 'label' => 'Nhãn góc phải', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'Kinh nghiệm thực tế 2026' ),
			array( 'key' => 'field_rttgds_cn_bai', 'name' => 'rt_tgds_cn_bai', 'label' => 'Bài viết (2 hoặc 4 bài)', 'type' => 'relationship', 'post_type' => array( 'post' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'max' => 4,
				'instructions' => 'Thẻ lấy ảnh đại diện, chuyên mục, tiêu đề, đoạn tóm tắt và link của bài. Không chọn bài nào = ẩn khối Cẩm nang.' ),
			array( 'key' => 'field_rttgds_tab4', 'label' => '🚢 Vé tàu (dùng cho mọi tour + combo)', 'type' => 'tab' ),
			array( 'key' => 'field_rttgds_tau', 'name' => 'rt_tgds_tau', 'label' => 'Chuyến tàu Rạch Giá / Hà Tiên ⇄ Phú Quốc', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm chuyến',
				'instructions' => 'Hiện ở mục «Vé máy bay / tàu / phà» của trang chi tiết tour khi khách chọn tàu; tổng dự kiến cộng tiền vé khứ hồi (người lớn, trẻ em). Tuyến không có chuyến nào = «Rooty báo giá». Giá là giá vé của hãng, Rooty báo giá chính xác khi đặt.',
				'sub_fields' => array(
					array( 'key' => 'field_rttgds_tau_tuyen', 'name' => 'tuyen', 'label' => 'Tuyến', 'type' => 'select', 'choices' => array( 'ferry' => 'Rạch Giá ⇄ Phú Quốc', 'hatien' => 'Hà Tiên ⇄ Phú Quốc' ) ),
					array( 'key' => 'field_rttgds_tau_chieu', 'name' => 'chieu', 'label' => 'Chiều', 'type' => 'select', 'choices' => array( 'di' => 'Đi Phú Quốc', 've' => 'Về từ Phú Quốc' ) ),
					array( 'key' => 'field_rttgds_tau_hang', 'name' => 'hang', 'label' => 'Hãng / tàu', 'type' => 'text', 'placeholder' => 'Superdong' ),
					array( 'key' => 'field_rttgds_tau_gio', 'name' => 'gio', 'label' => 'Giờ khởi hành', 'type' => 'text', 'placeholder' => '07:10' ),
					array( 'key' => 'field_rttgds_tau_nl', 'name' => 'gia_nl', 'label' => 'Giá người lớn (đ)', 'type' => 'number', 'min' => 0 ),
					array( 'key' => 'field_rttgds_tau_te', 'name' => 'gia_te', 'label' => 'Giá trẻ em (đ)', 'type' => 'number', 'min' => 0 ),
				) ),
			array( 'key' => 'field_rttgds_tau_ghi', 'name' => 'rt_tgds_tau_ghi', 'label' => 'Ghi chú vé tàu (hiện dưới danh sách chuyến)', 'type' => 'text',
				'placeholder' => 'Giá và giờ theo Superdong, cập nhật 29/12/2026; dịp lễ Tết giờ chạy có thể đổi.' ),
			array( 'key' => 'field_rttgds_tab5', 'label' => '🏨 Đi lại & khách sạn (tour + combo)', 'type' => 'tab' ),
			array( 'key' => 'field_rttgds_m1_mota', 'name' => 'rt_tgds_m1_mo_ta', 'label' => 'Mục 1 · dòng mô tả dưới tiêu đề', 'type' => 'text',
				'placeholder' => 'Chọn chặng khởi hành và bấm chọn trực tiếp chuyến đi & chuyến về…', 'instructions' => 'Áp cho mọi tour. Trống = giữ chữ hiện tại.' ),
			array( 'key' => 'field_rttgds_m1_nhan', 'name' => 'rt_tgds_m1_nhan', 'label' => 'Mục 1 · nhãn nhỏ', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'Vé máy bay & tàu/phà · Rooty báo giá' ),
			array( 'key' => 'field_rttgds_land_ten', 'name' => 'rt_tgds_land_ten', 'label' => 'Mục 1 · tên gói tự túc vé', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => 'Gói Land Tour (Tự túc vé bay / vé tàu / vé phà)' ),
			array( 'key' => 'field_rttgds_land_mota', 'name' => 'rt_tgds_land_mo_ta', 'label' => 'Mục 1 · mô tả gói tự túc vé', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '',
				'placeholder' => 'Xe du lịch & HDV Rooty Trip đón tiễn tận sảnh sân bay PQC / cảng Bãi Vòng / cảng Đá Chồng theo giờ đến thực tế.' ),
			array( 'key' => 'field_rttgds_ks_cpt', 'name' => 'rt_tgds_ks_chi_cpt', 'label' => 'Mục 2 · chỉ dùng khách sạn trong «Khách sạn (trang chi tiết)»', 'type' => 'true_false', 'ui' => 1,
				'instructions' => 'Bật: danh sách khách sạn mục 2 lấy hoàn toàn từ «Khách sạn (trang chi tiết)» (khách sạn có Khu vực / địa chỉ thuộc Bắc Đảo hoặc Nam Đảo) — thêm, sửa, bỏ khách sạn ở đó. Tắt: giữ 27 khách sạn của bản mẫu + thêm khách sạn chỉ có trang chi tiết.' ),
			array( 'key' => 'field_rttgds_mac3', 'name' => 'rt_tgds_mac_3n2d', 'label' => 'Mục 2 · khách sạn chọn sẵn tour 3N2Đ (đêm 1, đêm 2)', 'type' => 'post_object', 'post_type' => array( 'khach_san' ), 'post_status' => array( 'publish', 'draft', 'pending' ), 'multiple' => 1, 'return_format' => 'id', 'allow_null' => 1,
				'instructions' => 'Chọn theo thứ tự đêm. Trống = khách sạn đầu danh sách của từng khu.' ),
			array( 'key' => 'field_rttgds_mac4', 'name' => 'rt_tgds_mac_4n3d', 'label' => 'Mục 2 · khách sạn chọn sẵn tour 4N3Đ (đêm 1, 2, 3)', 'type' => 'post_object', 'post_type' => array( 'khach_san' ), 'post_status' => array( 'publish', 'draft', 'pending' ), 'multiple' => 1, 'return_format' => 'id', 'allow_null' => 1 ),
			array( 'key' => 'field_rttgds_tab3', 'label' => 'Câu hỏi thường gặp', 'type' => 'tab' ),
			array( 'key' => 'field_rttgds_faq', 'name' => 'rt_tgds_faq', 'label' => 'Câu hỏi thường gặp', 'type' => 'repeater', 'layout' => 'block', 'button_label' => '+ Thêm câu hỏi',
				'instructions' => 'Trống = ẩn khối câu hỏi. Câu trả lời chỉ ghi điều đúng với cách Rooty đang bán (vd vé bay / tàu: Rooty báo giá).',
				'sub_fields' => array(
					array( 'key' => 'field_rttgds_faq_h', 'name' => 'hoi', 'label' => 'Câu hỏi', 'type' => 'text' ),
					array( 'key' => 'field_rttgds_faq_d', 'name' => 'dap', 'label' => 'Trả lời', 'type' => 'textarea', 'rows' => 3, 'new_lines' => 'br' ),
				) ),
		),
	) );
} );

/** Khách sạn từ «Khách sạn (trang chi tiết)» (CPT khach_san, snippet #88156) cho mục phân bổ khách sạn: tên mã, khu, địa chỉ, sao, giá từ (giá bán công khai), link khi đã đăng. */
function rooty_tg_ks() {
	$out = array();
	if ( ! post_type_exists( 'khach_san' ) || ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( get_posts( array( 'post_type' => 'khach_san', 'post_status' => array( 'publish', 'draft', 'pending' ), 'numberposts' => -1 ) ) as $p ) {
		$phong = array_filter( (array) get_field( 'ks_phong', $p->ID ), 'is_array' );
		$gia   = function_exists( 'rooty_ks_gia_tu' ) ? array_filter( array_map( 'rooty_ks_gia_tu', $phong ) ) : array();
		$ma    = (string) get_post_meta( $p->ID, 'ks_ma', true );
		$out[] = array(
			'id'   => $p->ID,
			'ma'   => '' !== $ma ? $ma : html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'khu'  => trim( (string) get_field( 'ks_khu', $p->ID ) ),
			'dc'   => trim( (string) get_field( 'ks_dia_chi', $p->ID ) ),
			'sao'  => (int) get_field( 'ks_sao', $p->ID ),
			'gia'  => $gia ? (int) min( $gia ) : 0,
			'url'  => 'publish' === $p->post_status ? get_permalink( $p ) : ( current_user_can( 'edit_post', $p->ID ) ? get_preview_post_link( $p ) : '' ),
		);
	}
	return $out;
}

/** Chuyến tàu (page 2496, tab «Vé tàu») cho mục vé của trang chi tiết tour. */
function rooty_tg_tau() {
	$out = array( 'ds' => array(), 'ghi' => '' );
	if ( ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( (array) get_field( 'rt_tgds_tau', ROOTY_TG_TRANG ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) $r['gio'] ) ) {
			$out['ds'][] = array( 'tuyen' => (string) $r['tuyen'], 'chieu' => (string) $r['chieu'], 'hang' => trim( (string) $r['hang'] ), 'gio' => trim( (string) $r['gio'] ), 'nl' => (int) $r['gia_nl'], 'te' => (int) $r['gia_te'] );
		}
	}
	$out['ghi'] = trim( (string) get_field( 'rt_tgds_tau_ghi', ROOTY_TG_TRANG ) );
	return $out;
}

/** Nội dung trang danh mục từ CMS (chỉ ô có nhập). */
function rooty_tg_ds_nd() {
	$id  = ROOTY_TG_TRANG;
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	foreach ( array( 'nhan', 'tieu_de', 'tieu_de_mau', 'mo_ta', 'cn_tieu_de', 'cn_nhan' ) as $k ) {
		$v = trim( (string) get_field( 'rt_tgds_' . $k, $id ) );
		if ( '' !== $v ) {
			$out[ $k ] = $v;
		}
	}
	foreach ( (array) get_field( 'rt_tgds_so', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) $r['so'] ) ) {
			$out['so'][] = array( trim( (string) $r['so'] ), trim( (string) $r['nhan'] ) );
		}
	}
	foreach ( (array) get_field( 'rt_tgds_anh', $id ) as $a ) {
		$u = $a ? wp_get_attachment_image_url( (int) $a, 'large' ) : '';
		if ( $u ) {
			$out['anh'][] = array( 'img' => $u, 'name' => (string) get_post_meta( (int) $a, '_wp_attachment_image_alt', true ) );
		}
	}
	$out['bai'] = array();
	foreach ( (array) get_field( 'rt_tgds_cn_bai', $id ) as $b ) {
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
	$out['faq'] = array();
	foreach ( (array) get_field( 'rt_tgds_faq', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) $r['hoi'] ) ) {
			$out['faq'][] = array( 'h' => trim( (string) $r['hoi'] ), 'd' => wp_kses_post( (string) $r['dap'] ) );
		}
	}
	return (object) $out;
}

/* Chi tiết tour trọn gói (chị Hân 28/12/2026): nội dung lấy từ khung «Single Product» có sẵn của sản phẩm
 * (mã tour, thông tin tour, «Tour bao gồm», lịch trình, «Chính sách trẻ em») — sửa ở đó là trang cũ lẫn trang mới cùng đổi.
 * Khung dưới đây chỉ có các ô Single Product chưa có. Ô trống = trang tự lấy như cũ. Giá người lớn = giá sản phẩm WooCommerce. */
function rooty_tg_o_ct() {
	return array(
		array( 'key' => 'field_rttg_tab_chung', 'label' => '📋 4 ô đầu trang & trẻ em', 'type' => 'tab' ),
		array( 'key' => 'field_rttg_nhom', 'name' => 'rt_tg_nhom_khach', 'label' => '👥 Nhóm khách phù hợp (nhãn vàng trên ảnh thẻ tour)', 'type' => 'select', 'allow_null' => 1, 'ui' => 0,
			'choices' => array_combine( rooty_tg_nhom_ds(), rooty_tg_nhom_ds() ),
			'instructions' => 'Hiện ở góc trái ảnh thẻ tour (trang danh sách) thay cho «Mã CT…». Trống = nhãn «Tour trọn gói».' ),
		array( 'key' => 'field_rttg_q1', 'name' => 'rt_tg_q_luu_tru', 'label' => '⏱️ Ô «Lịch trình & lưu trú»', 'type' => 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Trống = tự ghép (vd 3N2Đ · Chưa gồm khách sạn · Rooty báo giá phòng).' ),
		array( 'key' => 'field_rttg_q2', 'name' => 'rt_tg_q_trai_nghiem', 'label' => '✨ Ô «Trải nghiệm nổi bật»', 'type' => 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Trống = 2 điểm nổi bật đầu.' ),
		array( 'key' => 'field_rttg_q3', 'name' => 'rt_tg_q_dac_quyen', 'label' => '🎁 Ô «Đặc quyền Rooty Trip»', 'type' => 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Chỉ ghi quà / quyền lợi có thật trong tour.' ),
		array( 'key' => 'field_rttg_q4', 'name' => 'rt_tg_q_dua_don', 'label' => '🚐 Ô «Đưa đón & hỗ trợ»', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'key' => 'field_rttg_gia_ghi', 'name' => 'rt_tg_gia_ghi_chu', 'label' => 'Dòng ghi chú dưới đơn giá', 'type' => 'text', 'instructions' => 'Trống = «Giá tour đã gồm VAT 8% (, chưa gồm khách sạn) · Phòng, vé bay/tàu/phà: Rooty báo giá».' ),
		array( 'key' => 'field_rttg_nl', 'name' => 'rt_tg_nhan_nl', 'label' => 'Nhãn người lớn (hộp đặt tour)', 'type' => 'text', 'wrapper' => array( 'width' => 33 ), 'instructions' => 'Trống = Người lớn (≥ 1.4m). Ghi theo «Chính sách trẻ em».' ),
		array( 'key' => 'field_rttg_te', 'name' => 'rt_tg_nhan_te', 'label' => 'Nhãn trẻ em', 'type' => 'text', 'wrapper' => array( 'width' => 33 ), 'instructions' => 'Trống = Trẻ em (1m – < 1.4m)' ),
		array( 'key' => 'field_rttg_eb', 'name' => 'rt_tg_nhan_eb', 'label' => 'Nhãn em bé', 'type' => 'text', 'wrapper' => array( 'width' => 34 ), 'instructions' => 'Trống = Em bé (< 1m) · miễn phí tour' ),
		array( 'key' => 'field_rttg_te_pt', 'name' => 'rt_tg_te_pt', 'label' => 'Giá trẻ em (% giá người lớn)', 'type' => 'number', 'min' => 0, 'max' => 100, 'wrapper' => array( 'width' => 33 ),
			'instructions' => 'vd 75. Trống = tour CT7–CT10 tính 75%, tour khác Rooty báo giá. 0 = Rooty báo giá.' ),
		array( 'key' => 'field_rttg_tab_lt', 'label' => '🗺️ Lịch trình', 'type' => 'tab' ),
		array( 'key' => 'field_rttg_ltn', 'name' => 'rt_tg_lt_ngay', 'label' => 'Lịch trình từng ngày', 'type' => 'repeater', 'layout' => 'block',
			'button_label' => '+ Thêm ngày', 'collapsed' => 'field_rttg_ltn_ten',
			'instructions' => 'Trống = lấy lịch trình trong khung Single Product. Mỗi ngày thêm các mốc theo thứ tự; giờ không rõ thì ghi Buổi sáng / Buổi trưa / Buổi chiều / Buổi tối hoặc để trống.',
			'sub_fields' => array(
				array( 'key' => 'field_rttg_ltn_ten', 'name' => 'tieu_de', 'label' => 'Tiêu đề ngày', 'type' => 'text', 'wrapper' => array( 'width' => 65 ), 'placeholder' => 'vd Đón khách – Khám phá Nam Đảo' ),
				array( 'key' => 'field_rttg_ltn_an', 'name' => 'bua_an', 'label' => 'Bữa ăn', 'type' => 'text', 'wrapper' => array( 'width' => 35 ), 'placeholder' => 'vd Ăn trưa · Ăn tối' ),
				array( 'key' => 'field_rttg_ltn_moc', 'name' => 'moc', 'label' => 'Các mốc trong ngày', 'type' => 'repeater', 'layout' => 'block', 'button_label' => '+ Thêm mốc',
					'sub_fields' => array(
						array( 'key' => 'field_rttg_ltm_gio', 'name' => 'gio', 'label' => 'Giờ / buổi', 'type' => 'text', 'wrapper' => array( 'width' => 25 ), 'placeholder' => '08:30 hoặc Buổi sáng' ),
						array( 'key' => 'field_rttg_ltm_ten', 'name' => 'tieu_de', 'label' => 'Việc làm', 'type' => 'text', 'wrapper' => array( 'width' => 75 ), 'placeholder' => 'vd Đi cáp treo Hòn Thơm' ),
						array( 'key' => 'field_rttg_ltm_nd', 'name' => 'noi_dung', 'label' => 'Mô tả thêm (không bắt buộc)', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0, 'tabs' => 'visual' ),
					),
				),
			),
		),
		array( 'key' => 'field_rttg_tab_rieng', 'label' => '⭐ Giá tour riêng (VIP)', 'type' => 'tab' ),
		array( 'key' => 'field_rttg_rieng', 'name' => 'rt_tg_rieng', 'label' => 'Giá tour riêng theo số khách trong đoàn', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm số khách',
			'instructions' => 'Mỗi dòng: số khách trong đoàn (người lớn + trẻ em) và giá mỗi khách. Dòng số khách nhỏ nhất là mức tối thiểu: đoàn ít hơn trả bằng tổng tiền của mức đó. Đoàn lớn hơn dòng cuối = Rooty báo giá. Trẻ em tính theo % ở tab «4 ô đầu trang & giá». Ngày lễ: dòng «+ %» ở tab «Giá theo ngày đi» áp cả tour riêng. Có bảng này thì hộp đặt tour hiện nút chọn «Tour ghép / Tour riêng (VIP)».',
			'sub_fields' => array(
				array( 'key' => 'field_rttg_rieng_so', 'name' => 'so', 'label' => 'Số khách', 'type' => 'number', 'min' => 1, 'required' => 1 ),
				array( 'key' => 'field_rttg_rieng_gia', 'name' => 'gia', 'label' => 'Giá mỗi khách (đ)', 'type' => 'number', 'min' => 0, 'required' => 1 ),
			) ),
		array( 'key' => 'field_rttg_rieng_dan', 'name' => 'rt_tg_rieng_dan', 'label' => 'Dán bảng giá tour riêng từ wiki (nhanh)', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '',
			'instructions' => 'Bôi đen bảng «GIÁ TOUR RIÊNG» trên wiki (cột Số khách + Giá, kể cả 2 cột song song), Ctrl+C rồi dán vào đây, bấm Update: bảng bên trên tự điền lại, ô này tự xoá. Dòng «Từ 43 khách · báo giá» tự đặt số khách tối đa 42.' ),
		array( 'key' => 'field_rttg_rieng_max', 'name' => 'rt_tg_rieng_max', 'label' => 'Số khách tối đa theo bảng', 'type' => 'number', 'min' => 1, 'wrapper' => array( 'width' => 25 ),
			'instructions' => 'Đông hơn = Rooty báo giá. Trống = dòng cuối áp cho mọi đoàn lớn hơn (vd «Từ 38 vé»).' ),
		array( 'key' => 'field_rttg_rieng_duoi', 'name' => 'rt_tg_rieng_duoi', 'label' => 'Đoàn ít hơn dòng đầu', 'type' => 'select', 'wrapper' => array( 'width' => 25 ),
			'choices' => array( 'tinh_min' => 'Trả bằng tổng tiền mức thấp nhất', 'khong_ban' => 'Không bán tour riêng' ), 'default_value' => 'tinh_min' ),
		array( 'key' => 'field_rttg_rieng_te_pt', 'name' => 'rt_tg_te_rieng_pt', 'label' => 'Trẻ em tour riêng (% giá người lớn)', 'type' => 'number', 'min' => 0, 'max' => 100, 'wrapper' => array( 'width' => 25 ),
			'instructions' => 'vd 50 (1/2 vé). Trống = như tour ghép.' ),
		array( 'key' => 'field_rttg_rieng_te_ve', 'name' => 'rt_tg_rieng_te_ve', 'label' => 'Trẻ em tính bao nhiêu khách khi tra bảng', 'type' => 'number', 'min' => 0, 'max' => 1, 'step' => 0.5, 'wrapper' => array( 'width' => 25 ),
			'instructions' => 'vd 0.5 (trẻ em = 1/2 vé). Trống = 1.' ),
		array( 'key' => 'field_rttg_tab_ghep', 'label' => '👥 Giá tour ghép', 'type' => 'tab' ),
		array( 'key' => 'field_rttg_ghep', 'name' => 'rt_tg_ghep', 'label' => 'Giá tour ghép theo số khách (bỏ trống = lấy «Loại gói dịch vụ» của Single Product)', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm bậc',
			'sub_fields' => array(
				array( 'key' => 'field_rttg_ghep_tu', 'name' => 'tu', 'label' => 'Từ (khách)', 'type' => 'number', 'min' => 1, 'required' => 1 ),
				array( 'key' => 'field_rttg_ghep_den', 'name' => 'den', 'label' => 'Đến (trống = trở lên)', 'type' => 'number', 'min' => 1 ),
				array( 'key' => 'field_rttg_ghep_gia', 'name' => 'gia', 'label' => 'Giá người lớn (đ)', 'type' => 'number', 'min' => 0, 'required' => 1 ),
			) ),
		array( 'key' => 'field_rttg_ghep_dan', 'name' => 'rt_tg_ghep_dan', 'label' => 'Dán bảng giá tour ghép từ wiki (nhanh)', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '',
			'instructions' => 'Dán các dòng bậc giá (vd «1–5 khách  4.050.000», «Trên 15 khách  3.750.000»), bấm Update: bảng bên trên tự điền lại, ô này tự xoá.' ),
		array( 'key' => 'field_rttg_ghep_luy', 'name' => 'rt_tg_ghep_luy', 'label' => 'Tính lũy tiến theo thứ tự vé người lớn', 'type' => 'true_false', 'ui' => 1,
			'instructions' => 'Bật (vd CT3): 7 vé = 5 vé × giá bậc 1 + 2 vé × giá bậc 2; chỉ đếm người lớn. Tắt: cả đoàn tính theo một bậc (người lớn + trẻ em).' ),
		array( 'key' => 'field_rttg_ma', 'name' => 'rt_tg_ma', 'label' => 'Mã tour (vd CT3)', 'type' => 'text', 'instructions' => 'Trống = lấy theo nhãn Single Product nếu nhãn dạng CT…' ),
		array( 'key' => 'field_rttg_tab_gnd', 'label' => '📅 Giá theo ngày đi (lễ, Tết)', 'type' => 'tab' ),
		array( 'key' => 'field_rttg_gnd', 'name' => 'rt_tg_gia_ngay', 'label' => 'Giá người lớn theo ngày đi', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm khoảng ngày',
			'instructions' => 'Khách chọn ngày đi nằm trong khoảng (tính cả ngày đầu, ngày cuối) thì dùng giá này thay giá sản phẩm. Theo tháng: vd 01/01/2027 – 31/01/2027. «Đến ngày» trống = từ «Từ ngày» trở đi. Dòng trên được ưu tiên. Trẻ em tự tính theo % ở tab «4 ô đầu trang & giá». Ngày không khớp dòng nào = giá sản phẩm WooCommerce.',
			'sub_fields' => array(
				array( 'key' => 'field_rttg_gnd_tu', 'name' => 'tu', 'label' => 'Từ ngày đi', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'required' => 1 ),
				array( 'key' => 'field_rttg_gnd_den', 'name' => 'den', 'label' => 'Đến ngày đi (trống = trở đi)', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1 ),
				array( 'key' => 'field_rttg_gnd_kieu', 'name' => 'kieu', 'label' => 'Kiểu', 'type' => 'select', 'choices' => array( 'gia' => 'Giá người lớn cố định', 'pt' => '+ % trên giá thường (theo bậc số khách)' ), 'default_value' => 'gia' ),
				array( 'key' => 'field_rttg_gnd_gia', 'name' => 'gia', 'label' => 'Giá (đ) hoặc % (vd 20)', 'type' => 'number', 'min' => 0, 'required' => 1 ),
				array( 'key' => 'field_rttg_gnd_ghi', 'name' => 'ghi', 'label' => 'Ghi chú (hiện cho khách)', 'type' => 'text', 'placeholder' => 'vd Giá Tết Nguyên Đán' ),
			),
		),
	);
}

/* Ô «Dán bảng từ wiki»: tách số khách + giá rồi ghi vào bảng giá tour riêng / tour ghép, xoá ô dán (chị Hân 29/12/2026: 39 dòng giá nhập tay quá nhiều). */
add_action( 'acf/save_post', function ( $id ) {
	if ( ! is_numeric( $id ) || ! rooty_tg_la_tour( (int) $id ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$so = function ( $s ) { return (int) preg_replace( '/\D/', '', $s ); };
	$dan = trim( (string) get_field( 'rt_tg_rieng_dan', $id ) );
	if ( '' !== $dan ) {
		$rows = array();
		$max  = 0;
		// mỗi cặp «N khách|vé … giá» (bảng wiki có 2 cột song song nên một dòng có thể chứa 2 cặp)
		preg_match_all( '/(?:Từ\s+)?(\d{1,3})(?:\s*[–-]\s*\d{1,3})?\s*(?:khách|vé)\s*[\t |,;]*\s*(Điều hành báo giá|báo giá|Không bán|[\d][\d.,]{4,})/iu', $dan, $m, PREG_SET_ORDER );
		foreach ( $m as $x ) {
			if ( preg_match( '/báo giá/iu', $x[2] ) ) {
				$max = (int) $x[1] - 1;
			} elseif ( ! preg_match( '/Không bán/iu', $x[2] ) ) {
				$rows[ (int) $x[1] ] = $so( $x[2] );
			}
		}
		if ( $rows ) {
			ksort( $rows );
			$out = array();
			foreach ( $rows as $k => $g ) {
				$out[] = array( 'so' => $k, 'gia' => $g );
			}
			update_field( 'field_rttg_rieng', $out, $id );
			if ( $max ) {
				update_field( 'field_rttg_rieng_max', $max, $id );
			}
		}
		update_field( 'field_rttg_rieng_dan', '', $id );
	}
	$dan = trim( (string) get_field( 'rt_tg_ghep_dan', $id ) );
	if ( '' !== $dan ) {
		$out = array();
		foreach ( preg_split( '/\R/', $dan ) as $l ) {
			if ( ! preg_match( '/^(.*?(?:khách|vé))\s*[\t |,;]*\s*([\d][\d.,]{4,})/iu', trim( $l ), $x ) || ! preg_match_all( '/\d+/', $x[1], $n ) ) {
				continue;
			}
			$n = array_map( 'intval', $n[0] );
			if ( preg_match( '/trên/iu', $x[1] ) ) {
				$tu = $n[0] + 1; $den = '';
			} elseif ( preg_match( '/dưới/iu', $x[1] ) ) { // «Từ dưới 5 vé» = 1–5 khách (bảng 03.2)
				$tu = 1; $den = $n[0];
			} elseif ( preg_match( '/^từ/iu', trim( $x[1] ) ) && 1 === count( $n ) ) {
				$tu = $n[0]; $den = '';
			} elseif ( count( $n ) >= 2 ) {
				$tu = $n[0]; $den = $n[1];
			} else {
				$tu = 1; $den = $n[0];
			}
			$out[] = array( 'tu' => $tu, 'den' => $den, 'gia' => $so( $x[2] ) );
		}
		if ( $out ) {
			update_field( 'field_rttg_ghep', $out, $id );
		}
		update_field( 'field_rttg_ghep_dan', '', $id );
	}
}, 20 );

/** Lịch trình nhập theo ngày / mốc (ô «Lịch trình (giao diện mới)»); rỗng = trang lấy lịch trình Single Product. */
function rooty_tg_lt( $id ) {
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( (array) get_field( 'rt_tg_lt_ngay', $id ) as $n ) {
		if ( ! is_array( $n ) ) {
			continue;
		}
		$moc = array();
		foreach ( (array) ( $n['moc'] ?? array() ) as $m ) {
			if ( is_array( $m ) && ( '' !== trim( (string) $m['gio'] ) || '' !== trim( (string) $m['tieu_de'] ) || '' !== trim( wp_strip_all_tags( (string) $m['noi_dung'] ) ) ) ) {
				$moc[] = array( 'gio' => trim( (string) $m['gio'] ), 'ten' => trim( (string) $m['tieu_de'] ), 'nd' => wp_kses_post( (string) $m['noi_dung'] ) );
			}
		}
		$out[] = array( 'ten' => trim( (string) $n['tieu_de'] ), 'an' => trim( (string) $n['bua_an'] ), 'moc' => $moc );
	}
	return $out;
}

/** Nội dung chi tiết tour: khung Single Product có sẵn + các ô bổ sung (chỉ ô có nhập). */
function rooty_tg_ct( $id ) {
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	foreach ( rooty_tg_o_ct() as $o ) {
		if ( empty( $o['name'] ) || 'repeater' === $o['type'] ) {
			continue;
		}
		$v = get_field( $o['name'], $id );
		if ( null !== $v && '' !== trim( (string) $v ) ) {
			$out[ substr( $o['name'], 6 ) ] = 'number' === $o['type'] ? (float) $v : trim( (string) $v );
		}
	}
	foreach ( (array) get_field( 'rt_tg_gia_ngay', $id ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['tu'] ) && (int) $r['gia'] > 0 ) {
			$out['gnd'][] = array( 'tu' => $r['tu'], 'den' => $r['den'] ?: '9999-12-31', 'kieu' => 'pt' === ( $r['kieu'] ?? '' ) ? 'pt' : 'gia', 'gia' => (int) $r['gia'], 'ghi' => trim( (string) $r['ghi'] ) );
		}
	}
	foreach ( (array) get_field( 'rt_tg_rieng', $id ) as $r ) {
		if ( is_array( $r ) && (int) $r['so'] > 0 && (int) $r['gia'] > 0 ) {
			$out['rieng'][] = array( (int) $r['so'], (int) $r['gia'] );
		}
	}
	if ( ! empty( $out['rieng'] ) ) {
		usort( $out['rieng'], function ( $a, $b ) { return $a[0] - $b[0]; } );
	}
	foreach ( (array) get_field( 'rt_tg_ghep', $id ) as $r ) {
		if ( is_array( $r ) && (int) $r['tu'] > 0 && (int) $r['gia'] > 0 ) {
			$tu = (int) $r['tu']; $den = (int) $r['den'];
			$out['ghep'][] = array( 'tu' => $tu, 'den' => $den, 'gia' => (int) $r['gia'], 'ten' => $den ? $tu . '–' . $den . ' khách' : 'Trên ' . ( $tu - 1 ) . ' khách' );
		}
	}
	if ( ! empty( $out['ghep'] ) ) {
		usort( $out['ghep'], function ( $a, $b ) { return $a['tu'] - $b['tu']; } );
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_tg_ghep_luy', $id ) ) {
		$out['luy'] = 1;
	}
	// Bậc giá theo số khách: «Loại gói dịch vụ» (type_product_tour) của Single Product, vd «Từ dưới 5 vé» = 1–5 khách (bảng giá 03.2), «Trên 15 vé» = từ 16 khách
	foreach ( (array) get_field( 'type_product_tour', $id ) as $r ) {
		$ten = is_array( $r ) ? trim( (string) ( $r['title_type_product_tour'] ?? '' ) ) : '';
		$gia = is_array( $r ) ? (int) str_replace( array( '.', ',' ), '', (string) ( $r['price_type_product_tour'] ?? '' ) ) : 0;
		if ( $gia <= 0 || ! preg_match_all( '/\d+/', $ten, $so ) ) {
			continue;
		}
		$so = array_map( 'intval', $so[0] );
		if ( preg_match( '/trên/iu', $ten ) ) {
			$tu = $so[0] + 1; $den = 0;
		} elseif ( count( $so ) >= 2 ) {
			$tu = $so[0]; $den = $so[1];
		} else {
			$tu = 1; $den = $so[0];
		}
		$out['bac'][] = array( 'tu' => $tu, 'den' => $den, 'gia' => $gia, 'ten' => $den ? $tu . '–' . $den . ' khách' : 'Trên ' . ( $tu - 1 ) . ' khách' );
	}
	foreach ( (array) get_field( 'group_info_single_product', $id ) as $r ) { // nhãn đầu trang cũ (vd CT7, Family, Best Seller)
		if ( is_array( $r ) && '' !== trim( (string) ( $r['time_single_product'] ?? '' ) ) ) {
			$out['nhan'] = trim( wp_strip_all_tags( $r['time_single_product'] ) );
			break;
		}
	}
	foreach ( (array) get_field( 'info_single_product', $id ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['title_info_single_product'] ) ) {
			$out['info'][] = array( trim( wp_strip_all_tags( $r['title_info_single_product'] ) ), trim( wp_strip_all_tags( (string) $r['desc_info_single_product'] ) ) );
		}
	}
	foreach ( (array) get_field( 'list_desc_single_product', $id ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$ten = (string) ( $r['title_list_desc_single_product'] ?? '' );
		$nd = trim( (string) ( $r['normal_list_desc_single_product'] ?? '' ) );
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
	// Điểm nổi bật: danh sách ngay sau chữ «Điểm nổi bật» trong mô tả sản phẩm
	if ( preg_match( '/Điểm nổi bật.{0,300}?<ul[^>]*>(.*?)<\/ul>/isu', (string) get_post_field( 'post_content', $id ), $m )
		&& preg_match_all( '/<li[^>]*>(.*?)<\/li>/isu', $m[1], $li ) ) {
		$out['noi_bat'] = array_values( array_filter( array_map( function ( $x ) {
			return trim( html_entity_decode( wp_strip_all_tags( $x ), ENT_QUOTES, 'UTF-8' ) );
		}, $li[1] ) ) );
	}
	// Nhãn ngắn trên thẻ tour (vd «Cáp treo Hòn Thơm»): các dòng «Ưu đãi» (endow) của Single Product; không có điểm nổi bật thì dùng luôn
	foreach ( (array) get_field( 'endow_single_product', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$out['the'][] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	if ( empty( $out['noi_bat'] ) && ! empty( $out['the'] ) ) {
		$out['noi_bat'] = $out['the'];
	}
	return (object) $out;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	// Khung riêng không hiện ở đâu (location không khớp): các ô được gắn vào khung «Single Product» bên dưới
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_lt',
		'title'    => 'Rooty · Chi tiết tour trọn gói (giao diện mới)',
		'position' => 'normal',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'rooty_khong_hien' ) ) ),
		'fields'   => rooty_tg_o_ct(),
	) );
} );

/* Chị Hân 28/12/2026 «cho vào chung còn 1 khung»: ở 9 tour trọn gói, khung «Single Product» của theme có thêm các tab
 * «4 ô đầu trang & giá», «Lịch trình (giao diện mới)», «Giá theo ngày đi»; nội dung Single Product nằm ở tab đầu «Nội dung tour». */
function rooty_tg_dang_sua_tour() {
	if ( ! is_admin() ) {
		return false;
	}
	global $post;
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : ( isset( $_POST['post_ID'] ) ? (int) $_POST['post_ID'] : ( $post ? (int) $post->ID : 0 ) );
	return $id && rooty_tg_la_tour( $id );
}
add_filter( 'acf/load_fields', function ( $fields, $parent ) {
	if ( empty( $parent['key'] ) || 'group_62f0caa71b6a2' !== $parent['key'] || ! rooty_tg_dang_sua_tour() ) {
		return $fields;
	}
	array_unshift( $fields, array( 'key' => 'field_rttg_tab_nd', 'label' => '📝 Nội dung tour (bao gồm, lịch trình cũ, ảnh)', 'name' => '', 'type' => 'tab', 'parent' => $parent['key'] ) );
	foreach ( rooty_tg_o_ct() as $o ) {
		$fields[] = acf_get_field( $o['key'] ) ?: $o;
	}
	return $fields;
}, 10, 2 );
/* Khung Single Product luôn hiện và mở ở 9 tour trọn gói (dù đã tắt trong Screen Options) */
add_action( 'admin_head-post.php', function () {
	if ( rooty_tg_dang_sua_tour() ) {
		echo '<style>#acf-group_62f0caa71b6a2{display:block!important}</style>';
		echo "<script>document.addEventListener('DOMContentLoaded',function(){var b=document.getElementById('acf-group_62f0caa71b6a2');if(b){b.classList.remove('closed','hide-if-js');}});</script>";
	}
} );
/* Các ô chỉ hiện ở 9 tour trọn gói */
add_action( 'acf/init', function () {
	foreach ( rooty_tg_o_ct() as $o ) {
		add_filter( 'acf/prepare_field/key=' . $o['key'], function ( $field ) {
			global $post;
			return ( $post && rooty_tg_la_tour( $post->ID ) ) ? $field : false;
		} );
	}
} );

/* Bảng giá tour riêng chi tiết (39 dòng) thu gọn trong khung cuộn — nhập nhanh bằng ô «Dán bảng giá từ wiki» */
add_action( 'admin_head-post.php', function () {
	if ( rooty_tg_dang_sua_tour() ) {
		echo '<style>[data-key="field_rttg_rieng"] > .acf-input{max-height:240px;overflow:auto;border:1px solid #dcdcde;border-radius:6px}</style>';
	}
} );

/* Ô «Mô tả thêm» của mốc lịch trình: font có dấu tiếng Việt rõ (Georgia mặc định của khung soạn thảo hiện dấu lệch). */
add_action( 'acf/input/admin_footer', function () {
	?>
<script>
(function () {
	var font = function (ed) {
		var ta = document.getElementById(ed.id), b = ed.getBody && ed.getBody();
		if (b && ta && ta.closest('[data-key="field_rttg_ltm_nd"]')) { b.style.fontFamily = 'Arial, Helvetica, sans-serif'; b.style.fontSize = '14px'; b.style.lineHeight = '1.6'; }
	};
	if (window.acf) acf.addAction('wysiwyg_tinymce_init', function (ed) { font(ed); });
	var lan = 0, t = setInterval(function () { // khung mở sau (tab, dòng mới) → quét lại vài giây
		(window.tinymce && tinymce.editors || []).forEach(function (ed) { if (ed.initialized) font(ed); });
		if (++lan > 20) clearInterval(t);
	}, 500);
})();
</script>
	<?php
} );

/* Ô «Thuộc trang … giao diện mới»: ẩn ở sản phẩm có sẵn trong bản mẫu (luôn thuộc giao diện mới). */
add_filter( 'acf/prepare_field/key=field_rttg_sp_moi', function ( $field ) {
	global $post;
	if ( ! $post || ( in_array( (string) $post->post_name, rooty_tg_slugs(), true ) && '' !== (string) $post->post_name ) ) {
		return false;
	}
	// chỉ hiện ở sản phẩm đã thuộc giao diện mới hoặc nằm trong danh mục này (vé, tour trong ngày… không thấy ô này)
	$dm = get_term_children( 54, 'product_cat' );
	return ( rooty_tg_la_tour( $post->ID ) || has_term( array_merge( array( 54 ), is_array( $dm ) ? $dm : array() ), 'product_cat', $post ) ) ? $field : false;
} );
/* Khung bên «… (giao diện mới)» ở sản phẩm không liên quan: ẩn (các ô đều trống) */
foreach ( array( 'admin_head-post.php', 'admin_head-post-new.php' ) as $rt_h ) {
	add_action( $rt_h, function () {
		global $post;
		if ( ! $post || 'product' !== $post->post_type || rooty_tg_la_tour( $post->ID ) ) {
			return;
		}
		$dm = get_term_children( 54, 'product_cat' );
		if ( ! has_term( array_merge( array( 54 ), is_array( $dm ) ? $dm : array() ), 'product_cat', $post ) ) {
			echo '<style>#acf-group_rttg_sp{display:none!important}</style>';
		}
	} );
}
/* Ô công tắc ở sản phẩm chỉ hiện với 9 tour trọn gói. */
add_filter( 'acf/prepare_field/key=field_rttg_sp_ngung', function ( $field ) {
	global $post;
	return ( $post && rooty_tg_la_tour( $post->ID ) ) ? $field : false;
} );
add_filter( 'acf/prepare_field/key=field_rttg_sp_bat', function ( $field ) {
	global $post;
	return ( $post && rooty_tg_la_tour( $post->ID ) ) ? $field : false;
} );

/* Ô «Tour này cần xem lại» + «Giá khách thấy» đầu trang sửa tour trọn gói (chị Hân 30/12/2026: dùng quản trị không cần AI) — chỉ đọc, không tự sửa. */
add_action( 'admin_notices', function () {
	if ( ! rooty_tg_dang_sua_tour() || ! function_exists( 'get_field' ) ) {
		return;
	}
	$id   = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	$ct   = (array) rooty_tg_ct( $id );
	$sp   = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	$gia  = $sp ? (int) round( (float) $sp->get_price() ) : 0;
	$t    = function ( $n ) { return number_format( (int) $n, 0, ',', '.' ) . 'đ'; };
	$d    = function ( $s ) { return '9999-12-31' === $s ? 'trở đi' : mysql2date( 'd/m/Y', $s ); };
	$canh = array();
	$bang = array();
	// trạng thái
	$bat  = (bool) get_field( 'rt_tg_bat', $id );
	$ngung = (bool) get_field( 'rt_tg_ngung', $id );
	$link = get_permalink( $id );
	$tt   = ( $bat ? '<b style="color:#1f6f68">Khách đang thấy giao diện mới</b>' : '<b>Khách đang thấy trang cũ</b> (giao diện mới chỉ xem thử)' ) . ( $ngung ? ' · <b style="color:#d63638">Đang bật «Ngưng bán»</b>' : '' )
		. ' · <a target="_blank" href="' . esc_url( add_query_arg( 'giao_dien', 'moi', $link ) ) . '">Xem thử giao diện mới</a> · <a href="' . esc_url( admin_url( 'admin.php?page=rooty-giao-dien-moi' ) ) . '">Bảng điều khiển (bật / tắt)</a>';
	// giá tour ghép
	if ( ! empty( $ct['ghep'] ) ) {
		$bang[] = array( 'Tour ghép · giá / người lớn' . ( ! empty( $ct['luy'] ) ? ' (tính lũy tiến theo số vé)' : ' (theo số khách)' ), implode( ' · ', array_map( function ( $b ) use ( $t ) { return esc_html( $b['ten'] ) . ': <b>' . $t( $b['gia'] ) . '</b>'; }, $ct['ghep'] ) ) );
	} elseif ( ! empty( $ct['bac'] ) ) {
		$bang[] = array( 'Tour ghép · giá / người lớn (từ «Loại gói dịch vụ» của theme)', implode( ' · ', array_map( function ( $b ) use ( $t ) { return esc_html( $b['ten'] ) . ': <b>' . $t( $b['gia'] ) . '</b>'; }, $ct['bac'] ) ) );
	} elseif ( $gia ) {
		$bang[] = array( 'Tour ghép · giá / người lớn', '<b>' . $t( $gia ) . '</b> (giá sản phẩm WooCommerce, mọi số khách)' );
	} else {
		$canh[] = 'Chưa có giá tour ghép (tab «👥 Giá tour ghép» trống, sản phẩm giá 0) → khách thấy «Liên hệ».';
	}
	$pt = isset( $ct['te_pt'] ) ? (float) $ct['te_pt'] : null;
	$bang[] = array( 'Trẻ em (1m – dưới 1m4)', null === $pt ? 'Tour CT7–CT10: 75% · tour khác: <b>Rooty báo giá</b>' : ( $pt > 0 ? '<b>' . (float) $pt . '%</b> giá người lớn' : '<b>Rooty báo giá</b>' ) );
	if ( ! empty( $ct['rieng'] ) ) {
		$r = $ct['rieng'];
		$bang[] = array( 'Tour riêng (VIP) · giá / khách', 'Từ ' . (int) $r[0][0] . ' khách: <b>' . $t( $r[0][1] ) . '</b> … ' . (int) end( $r )[0] . ' khách: <b>' . $t( end( $r )[1] ) . '</b> (' . count( $r ) . ' mức)' . ( ! empty( $ct['rieng_max'] ) ? ' · trên ' . (int) $ct['rieng_max'] . ' khách Rooty báo giá' : '' ) );
	} else {
		$bang[] = array( 'Tour riêng (VIP)', 'Chưa nhập bảng giá → nút «Tour riêng» báo <b>Rooty báo giá</b>' );
	}
	if ( ! empty( $ct['gnd'] ) ) {
		$bang[] = array( 'Giá theo ngày đi', implode( '<br>', array_map( function ( $g ) use ( $t, $d ) { return esc_html( $d( $g['tu'] ) . ( $g['den'] !== $g['tu'] ? ' – ' . $d( $g['den'] ) : '' ) ) . ': <b>' . ( 'pt' === $g['kieu'] ? ( $g['gia'] > 0 ? '+' : '' ) . $g['gia'] . '%' : $t( $g['gia'] ) . ' / người lớn' ) . '</b>' . ( $g['ghi'] ? ' (' . esc_html( $g['ghi'] ) . ')' : '' ); }, $ct['gnd'] ) ) );
	}
	foreach ( (array) get_field( 'rt_tg_gia_ngay', $id ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['tu'] ) && ! ( (int) $r['gia'] ) ) {
			$canh[] = 'Giá theo ngày đi từ ' . esc_html( mysql2date( 'd/m/Y', $r['tu'] ) ) . ': chưa nhập giá / % → các ngày này vẫn tính giá thường.';
		}
	}
	// nội dung
	if ( empty( $ct['bao_gom'] ) ) {
		$canh[] = 'Chưa có khối «Tour bao gồm» trong Single Product → mục «Dịch vụ bao gồm & chưa bao gồm» dùng chữ mặc định.';
	} elseif ( ! preg_match( '/không bao gồm|chưa bao gồm/iu', wp_strip_all_tags( $ct['bao_gom'] ) ) ) {
		$canh[] = 'Khối «Tour bao gồm» chưa có tiêu đề «Tour không bao gồm» → cột «Chưa bao gồm» ghi «Rooty tư vấn cụ thể khi báo giá».';
	}
	if ( ! rooty_tg_lt( $id ) ) {
		$canh[] = 'Tab «🗺️ Lịch trình» trống → trang dùng lịch trình của bản mẫu / Single Product. Nên nhập theo ngày – mốc.';
	}
	if ( empty( $ct['ma'] ) && empty( $ct['nhan'] ) ) {
		$canh[] = 'Chưa có mã tour (ô «Mã tour» hoặc nhãn trong «Thông tin» của Single Product).';
	}
	$hang = implode( '', array_map( function ( $b ) { return '<tr><th>' . esc_html( $b[0] ) . '</th><td>' . $b[1] . '</td></tr>'; }, $bang ) );
	echo '<div class="notice rt-tg-ghi' . ( $canh ? ' rt-canh' : '' ) . '"><p>' . $tt . '</p>'
		. '<p><strong>' . ( $canh ? 'Tour này cần xem lại (' . count( $canh ) . ')' : 'Tour này chưa thấy chỗ cần sửa' ) . '</strong> — ô tự kiểm khi mở trang, chỉ nhắc, không tự sửa.</p>'
		. ( $canh ? '<ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. '<details' . ( $canh ? '' : ' open' ) . '><summary><b>Giá khách sẽ thấy</b> (tính từ các tab giá bên dưới, lưu xong tải lại trang để cập nhật)</summary><table class="rt-tg-bgia">' . $hang . '</table></details></div>';
	echo '<style>.rt-tg-ghi{border-left-color:#1f6f68}.rt-tg-ghi.rt-canh{border-left-color:#dba617}.rt-tg-ghi ul{list-style:disc;margin-left:20px}.rt-tg-bgia{border-collapse:collapse;margin:6px 0 10px}.rt-tg-bgia th,.rt-tg-bgia td{border:1px solid #dcdcde;padding:5px 8px;text-align:left;vertical-align:top;font-size:13px}.rt-tg-bgia th{background:#f6f7f7;width:260px}</style>';
} );

/* ---------- Tour trọn gói mới (chị Hân 30/12/2026: thêm tour mới là nhập khung mới luôn) ----------
 * - «Thêm tour trọn gói» (post-new.php?post_type=product&rt_loai=tg, nút ở menu Sản phẩm / bảng «Giao diện mới»): bản nháp tạo sẵn danh mục
 *   «Tour trọn gói», loại «Tour», ô rt_tg_moi → mở ra là khung nhập mới.
 * - Thêm sản phẩm kiểu thường, tích danh mục «Tour trọn gói» rồi lưu lần đầu → tự bật rt_tg_moi (một lần; tắt tay sau đó thì giữ tắt). */
add_action( 'wp_insert_post', function ( $id, $p ) {
	if ( 'product' !== $p->post_type || 'auto-draft' !== $p->post_status || ! is_admin() || 'tg' !== ( $_GET['rt_loai'] ?? '' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	wp_set_object_terms( $id, array( 54 ), 'product_cat' );
	update_post_meta( $id, 'type_single_product', 'tour' );
	update_post_meta( $id, '_type_single_product', 'field_62f0cabddfcae' );
	update_post_meta( $id, 'rt_tg_moi', 1 );
	update_post_meta( $id, '_rt_tg_moi', 'field_rttg_sp_moi' );
	update_post_meta( $id, '_rt_tg_moi_tu', 1 );
	rooty_tg_ids( true );
}, 10, 2 );
add_action( 'acf/save_post', function ( $id ) {
	if ( ! is_numeric( $id ) || 'product' !== get_post_type( $id ) || get_post_meta( $id, '_rt_tg_moi_tu', true ) || get_post_field( 'post_date', $id ) < '2026-12-30' ) {
		return;
	}
	$dm = get_term_children( 54, 'product_cat' );
	$dm = is_array( $dm ) ? array_merge( array( 54 ), $dm ) : array( 54 );
	if ( has_term( $dm, 'product_cat', $id ) ) {
		update_post_meta( $id, '_rt_tg_moi_tu', 1 );
		update_field( 'rt_tg_moi', 1, $id );
	}
}, 20 );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	if ( is_page( ROOTY_TG_TRANG ) ) {
		$id   = ROOTY_TG_TRANG;
		$slug = '';
	} elseif ( is_singular( 'product' ) && rooty_tg_la_tour( get_queried_object_id() ) ) {
		$id   = get_queried_object_id();
		$slug = rooty_tg_khoa( $id );
	} else {
		return;
	}
	$che = rooty_tg_che_do( $id );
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
	?>
<style id="rt-tg-css">
<?php echo <<<'RTTG'
/*CSS*/
RTTG;
?>
</style>
<script>window.RT_TG_SP = <?php echo wp_json_encode( rooty_tg_sp(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;
window.RT_TG_CHI_TIET = <?php echo wp_json_encode( $slug ); ?>;
window.RT_TG_TAU = <?php echo wp_json_encode( rooty_tg_tau(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;
<?php if ( '' !== $slug ) : ?>window.RT_TG_KS = <?php echo wp_json_encode( rooty_tg_ks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;
window.RT_TG_DL = <?php
	$dl = array();
	if ( function_exists( 'get_field' ) ) {
		foreach ( array( 'm1_mo_ta', 'm1_nhan', 'land_ten', 'land_mo_ta' ) as $k ) {
			$dl[ $k ] = trim( (string) get_field( 'rt_tgds_' . $k, ROOTY_TG_TRANG ) );
		}
		$dl['chi_cpt'] = (bool) get_field( 'rt_tgds_ks_chi_cpt', ROOTY_TG_TRANG );
		$dl['mac']     = array( 2 => array_map( 'intval', (array) get_field( 'rt_tgds_mac_3n2d', ROOTY_TG_TRANG ) ), 3 => array_map( 'intval', (array) get_field( 'rt_tgds_mac_4n3d', ROOTY_TG_TRANG ) ) );
	}
	echo wp_json_encode( $dl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
?>;<?php endif; ?>
<?php if ( '' === $slug ) : ?>window.RT_TG_DS = <?php echo wp_json_encode( rooty_tg_ds_nd(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;<?php endif; ?></script>
<script id="rt-tg-phu">
<?php echo <<<'RTTG'
/*PHU*/
RTTG;
?>
</script>
<?php if ( '' === $slug ) : ?>
<?php echo <<<'RTTG'
/*BODY_DS*/
RTTG;
?>
<?php else : ?>
<?php echo <<<'RTTG'
/*BODY_CT*/
RTTG;
?>
<div class="rt-tg-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_TG_CF7 . '"]' ); ?></div>
<?php endif; ?>
<script id="rt-tg-js">
<?php echo <<<'RTTG'
/*JS*/
RTTG;
?>
</script>
<?php if ( '' !== $slug ) : ?>
<script id="rt-tg-gui">
<?php echo <<<'RTTG'
/*GUI*/
RTTG;
?>
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
} );
