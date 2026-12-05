<?php
/**
 * Rooty · Vé tham quan giao diện mới. Không đổi URL: trang / vé nào bật «Sử dụng giao diện mới» (CMS, từng ngôn ngữ)
 * thì khách thấy giao diện mới; chưa bật thì chỉ xem thử bằng ?giao_dien=moi (noindex).
 *
 * Nội dung nhập trong WordPress (CMS), không viết cứng trong snippet:
 *  - Sản phẩm vé → khung «Rooty · Giao diện vé mới»: thẻ ngoài danh mục, ảnh, điểm nổi bật, thông số, gói vé
 *    (Bao gồm / Không bao gồm / Cách dùng / Vận hành, giá người cao tuổi), câu hỏi thường gặp.
 *    Giá người lớn / trẻ em của gói lấy từ ô «Loại gói dịch vụ» có sẵn của theme (khớp theo tên gói) → đặt vé đúng giá.
 *  - Trang Vé tham quan (286) → khung «Rooty · Trang danh mục vé mới»: tiêu đề, ảnh banner, đoạn mở đầu,
 *    danh sách vé, nội dung SEO, câu hỏi thường gặp, thẻ cam kết.
 * Một sản phẩm hiện giao diện mới khi đã có ít nhất 1 dòng «Gói vé». Link thử gắn noindex, schema Rank Math giữ nguyên.
 * Nút «Thanh toán ngay» gọi luồng đặt vé của theme: created_order_fake → popup CF7 66867 → trang thanh toán.
 * Người cao tuổi: luồng của theme chỉ nhận NL/TE → ghi số khách cao tuổi vào tên gói và cộng vào tổng tiền.
 *
 * Nạp nội dung mẫu (quản trị viên): /wp-admin/?rooty_vtq_nap=1 (chỉ điền ô đang trống; &ghi_de=1 ghi đè;
 *   &chi=1524,558:noi_bat chỉ nạp bài 1524 và ô «noi_bat» của bài 558).
 * Nguồn: reports/ve-tham-quan-local/ · dựng bằng wp/build.py, KHÔNG sửa tay file này.
 * WPCode: PHP Snippet · Run Everywhere.
 */
const ROOTY_VTQ_TRANG = 286;
// Form thanh toán (popup CF7 của theme) theo ngôn ngữ. Ngôn ngữ chưa có ở đây → giữ giao diện cũ.
// Thêm ngôn ngữ: ghi ID form «Form Complete Combo» của ngôn ngữ đó, nhập chữ bản dịch trong CMS, dịch chữ giao diện ở WPML › String Translation.
const ROOTY_VTQ_CF7 = array( 'vi' => 66867, 'en' => 31318, 'ko' => 52161, 'zh-hans' => 66871, 'ru' => 66868, 'ja' => 66867 ); // theo form theme đang dùng ở trang vé từng ngôn ngữ (05/12/2026)
// Nhóm chữ giao diện trong WPML › String Translation
const ROOTY_VTQ_WPML = 'Rooty · Vé tham quan';
// Ô dùng chung: bản dịch không nhập lại, lấy từ bản tiếng Việt (ảnh, giá, lịch, ngày bán, hạn đặt, danh sách vé)
const ROOTY_VTQ_CHUNG = array( 'rt_vtq_gallery', 'rt_vtq_the_anh', 'rt_vtq_khu_vuc', 'rt_vtq_gia_tu', 'rt_vtq_mot_gia', 'rt_vtq_pt_lich',
	'rt_vtq_dat_bat', 'rt_vtq_dat_truoc', 'rt_vtq_dat_gio', 'rt_vtq_diem', 'rt_vtq_dm_banner', 'rt_vtq_dm_banner_them', 'rt_vtq_dm_ve', 'rt_vtq_bai_cd' );

function rooty_vtq_ngu() {
	return defined( 'ICL_LANGUAGE_CODE' ) && ICL_LANGUAGE_CODE ? ICL_LANGUAGE_CODE : 'vi';
}

/** Bản tiếng Việt của bài / trang (bản dịch lấy phần dùng chung từ đây). */
function rooty_vtq_goc( $id ) {
	$goc = apply_filters( 'wpml_object_id', (int) $id, get_post_type( $id ), true, 'vi' );
	return $goc ? (int) $goc : (int) $id;
}

/** Bản dịch của bài sang ngôn ngữ đang xem; chưa dịch → 0. */
function rooty_vtq_dich( $id, $ngu = '' ) {
	$d = apply_filters( 'wpml_object_id', (int) $id, get_post_type( $id ), false, $ngu ?: rooty_vtq_ngu() );
	return $d ? (int) $d : 0;
}

/** Đọc ô: ô dùng chung của bản dịch lấy từ bản tiếng Việt (danh sách bài đổi sang bản dịch tương ứng). */
function rooty_vtq_f( $n, $id ) {
	$goc = rooty_vtq_goc( $id );
	if ( $goc === (int) $id || ! in_array( $n, ROOTY_VTQ_CHUNG, true ) ) {
		return get_field( $n, $id );
	}
	$v = get_field( $n, $goc );
	if ( in_array( $n, array( 'rt_vtq_dm_ve', 'rt_vtq_bai_cd' ), true ) ) {
		$v = array_values( array_filter( array_map( function ( $x ) {
			return rooty_vtq_dich( is_object( $x ) ? $x->ID : $x );
		}, (array) $v ) ) );
	}
	return $v;
}

/** Chữ giao diện theo ngôn ngữ; khoá = chữ tiếng Việt, {x} = chỗ điền. Bảng này cũng gửi cho ticket.js. */
function rooty_vtq_bang( $ngu ) {
	$bang = array(
		'en' => array(
			'_locale' => 'en-US', '_donvi' => ' VND',
			// danh mục
			'Bắc đảo' => 'North island', 'Nam đảo' => 'South island', 'Chỉ từ' => 'From', 'Liên hệ' => 'Contact us', 'Xem chi tiết →' => 'View details →',
			'Ảnh banner {n}' => 'Banner image {n}', 'Trang chủ' => 'Home', 'Vé tham quan' => 'Attraction tickets',
			'Tìm tên vé: Hòn Thơm, Safari, Seawalker…' => 'Search tickets: Hon Thom, Safari, Seawalker…', 'Tìm theo tên vé' => 'Search by ticket name',
			'Lọc theo khu vực' => 'Filter by area', 'Tất cả' => 'All', 'Show tối' => 'Night shows', 'Sắp xếp' => 'Sort',
			'Sắp xếp: Mặc định' => 'Sort: Default', 'Giá: thấp đến cao' => 'Price: low to high', 'Giá: cao đến thấp' => 'Price: high to low',
			'Hiển thị {a} / {b} vé' => 'Showing {a} / {b} tickets', 'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.' => 'No matching tickets. Clear the filter or try another name.',
			'Câu hỏi thường gặp về vé tham quan Phú Quốc' => 'FAQ about Phu Quoc attraction tickets', 'Cam kết của Rooty Trip' => 'Rooty Trip commitments',
			// chi tiết
			'Cẩm nang Phú Quốc nên đọc trước khi đi' => 'Phu Quoc guides to read before you go',
			'Giờ hoạt động / lịch chạy' => 'Opening hours / schedule', 'Trẻ em và đối tượng' => 'Children and eligibility', 'Hoàn, huỷ và đổi vé' => 'Refunds, cancellations and changes',
			'Bớt 1 {x}' => 'Remove 1 {x}', 'Thêm 1 {x}' => 'Add 1 {x}',
			'Người lớn (từ 1,4 m)' => 'Adult (1.4 m and taller)', 'Trẻ em (1 m – dưới 1,4 m)' => 'Child (1 m – under 1.4 m)', 'Người cao tuổi' => 'Senior',
			'Dưới 1 m: miễn phí' => 'Under 1 m: free', 'Cao tuổi: {x}' => 'Senior: {x}', 'Trẻ em: {x}' => 'Child: {x}',
			'Bao gồm' => 'Includes', 'Không bao gồm' => 'Excludes', 'Cách sử dụng vé' => 'How to use the ticket', 'Thông tin vận hành & quy định' => 'Operating information & rules',
			'Chi tiết gói ▾' => 'Package details ▾', 'Thu gọn ▴' => 'Show less ▴', 'Giá thay đổi theo ngày' => 'Price varies by date', 'Bán: {x}' => 'On sale: {x}',
			'Chọn gói' => 'Select', 'Đang chọn ✓' => 'Selected ✓', 'Ngày sử dụng vé' => 'Date of visit', 'Chọn ngày sử dụng' => 'Choose date of visit',
			'Hôm nay' => 'Today', 'Ngày mai' => 'Tomorrow', 'Chưa chọn ngày sử dụng.' => 'No date selected yet.', 'Số lượng khách' => 'Number of guests',
			' / vé' => ' / ticket', ' / vé · dưới 1 m miễn phí' => ' / ticket · under 1 m free',
			'Họ và tên khách đặt' => 'Full name', 'Họ và tên khách đặt *' => 'Full name *', 'Số điện thoại nhận vé' => 'Phone number',
			'Số điện thoại / Zalo *' => 'Phone / WhatsApp *', 'Email nhận vé điện tử QR' => 'Email for your QR e-ticket', 'Email nhận vé QR *' => 'Email for QR ticket *',
			'Tổng tiền thanh toán:' => 'Total:', 'Thanh toán ngay' => 'Pay now', 'Dữ liệu sẽ gửi:' => 'Data to be sent:',
			'Ảnh trước' => 'Previous image', 'Ảnh sau' => 'Next image', 'Chọn ảnh' => 'Choose image', 'Xem ảnh' => 'Image viewer', 'Đóng ảnh' => 'Close image',
			'Điểm nổi bật trải nghiệm' => 'Experience highlights', 'Giá từ' => 'From', 'Chọn gói vé & Đặt ngay ▾' => 'Choose a package & Book ▾',
			'Chọn gói {x}' => 'Choose your {x} package',
			'Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.' => 'Tap “Package details” to see what is included, then “Select” to choose a date and the number of guests.',
			'Câu hỏi thường gặp về {x}' => 'FAQ about {x}',
			'T2' => 'Mon', 'T3' => 'Tue', 'T4' => 'Wed', 'T5' => 'Thu', 'T6' => 'Fri', 'T7' => 'Sat', 'CN' => 'Sun',
			'Xác nhận thông tin' => 'Next',
			// popup thanh toán (khung của theme)
			'Nhập thông tin để hoàn tất đặt tour' => 'Enter your information to complete the booking', 'Thông tin đặt tour' => 'Booking information',
			'Người lớn' => 'Adult', 'Trẻ em' => 'Children', 'Tổng phụ thu' => 'Total surcharge', 'Ngày khởi hành' => 'Date of visit', 'Loại tour' => 'Package', 'Tổng tiền' => 'Total',
			// ticket.js
			'Chủ nhật' => 'Sunday', 'Thứ 2' => 'Monday', 'Thứ 3' => 'Tuesday', 'Thứ 4' => 'Wednesday', 'Thứ 5' => 'Thursday', 'Thứ 6' => 'Friday', 'Thứ 7' => 'Saturday',
			'Vé này cần đặt trước' => 'This ticket must be booked', ' {n} ngày' => ' {n} day(s) in advance', ', chốt {g} hằng ngày' => ', cut-off {g} daily (Vietnam time)',
			'. Ngày sớm nhất: {d}.' => '. Earliest date: {d}.', 'Sớm nhất {d}' => 'Earliest {d}',
			'{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.' => 'This package is not available on {w} (only {t}). Please choose another date.',
			'Ngày sử dụng: {w}, {d}' => 'Date of visit: {w}, {d}', ' · giá áp dụng {k}' => ' · price valid {k}', 'từ {d}' => 'from {d}',
			'Chọn ngày sử dụng trước' => 'Choose a date first',
			'Đang chuyển sang trang thanh toán…' => 'Taking you to payment…',
			'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.' => 'Please complete the check below; you will be taken to payment automatically.',
			'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.' => 'Your booking details could not be sent. Please check the fields in the form that just opened.', 'Gói không bán vào ngày đã chọn' => 'Not available on the selected date',
		),
	);
	return $bang[ $ngu ] ?? array();
}

function rooty_vtq_t( $s, $v = array() ) {
	$ngu = rooty_vtq_ngu();
	$out = $s;
	if ( 'vi' !== $ngu ) {
		// Chưa có bản dịch riêng của ngôn ngữ → dùng chữ tiếng Anh
		$out = rooty_vtq_bang( $ngu )[ $s ] ?? ( rooty_vtq_bang( 'en' )[ $s ] ?? $s );
		// Bản dịch nhập ở WPML › String Translation (nhóm «Rooty · Vé tham quan») được ưu tiên
		if ( '_' !== substr( $s, 0, 1 ) ) {
			$wpml = apply_filters( 'wpml_translate_single_string', $s, ROOTY_VTQ_WPML, rooty_vtq_ten_chuoi( $s ), $ngu );
			if ( is_string( $wpml ) && '' !== $wpml && $wpml !== $s ) {
				$out = $wpml;
			}
		}
	}
	foreach ( $v as $k => $x ) {
		$out = str_replace( '{' . $k . '}', $x, $out );
	}
	return $out;
}

/** Tên chuỗi trong WPML (tối đa 160 ký tự). */
function rooty_vtq_ten_chuoi( $s ) {
	return mb_substr( $s, 0, 120 ) . ( mb_strlen( $s ) > 120 ? ' #' . substr( md5( $s ), 0, 6 ) : '' );
}

/** Bảng chữ gửi cho ticket.js theo ngôn ngữ đang xem (đã qua WPML). */
function rooty_vtq_bang_js() {
	$ngu  = rooty_vtq_ngu();
	$khoa = array_keys( rooty_vtq_bang( 'en' ) );
	$out  = array_combine( $khoa, array_map( 'rooty_vtq_t', $khoa ) );
	$out['_locale'] = array( 'en' => 'en-US', 'ko' => 'ko-KR', 'ja' => 'ja-JP', 'zh-hans' => 'zh-CN', 'ru' => 'ru-RU' )[ $ngu ] ?? 'en-US';
	$out['_donvi']  = ' VND';
	return $out;
}

// Đăng ký chữ giao diện vào WPML › String Translation (chạy lại khi danh sách chữ đổi)
add_action( 'admin_init', function () {
	if ( ! has_action( 'wpml_register_single_string' ) ) {
		return;
	}
	$khoa = array_filter( array_keys( rooty_vtq_bang( 'en' ) ), function ( $x ) {
		return '_' !== substr( $x, 0, 1 );
	} );
	$ban = md5( implode( '|', $khoa ) );
	if ( get_option( 'rooty_vtq_wpml_ban' ) === $ban ) {
		return;
	}
	foreach ( $khoa as $x ) {
		do_action( 'wpml_register_single_string', ROOTY_VTQ_WPML, rooty_vtq_ten_chuoi( $x ), $x );
	}
	update_option( 'rooty_vtq_wpml_ban', $ban, false );
} );

// Khung nhập hiện ở mọi sản phẩm thuộc «Vé tham quan» (cả bản dịch), không phụ thuộc ngôn ngữ đang chọn trong quản trị:
// WPML đổi danh mục của bài sang ngôn ngữ quản trị nên luật «product_cat:ve-tham-quan» của ACF có lúc không khớp → kiểm thẳng trong CSDL theo bản tiếng Việt.
add_filter( 'acf/location/rule_match/post_taxonomy', function ( $match, $rule, $screen ) {
	if ( $match || '==' !== ( $rule['operator'] ?? '' ) || 'product_cat:ve-tham-quan' !== ( $rule['value'] ?? '' ) || empty( $screen['post_id'] ) || ! is_numeric( $screen['post_id'] ) ) {
		return $match;
	}
	global $wpdb;
	return (bool) $wpdb->get_var( $wpdb->prepare(
		"SELECT 1 FROM {$wpdb->term_relationships} tr JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tr.object_id = %d AND tt.term_id = 59 LIMIT 1",
		rooty_vtq_goc( (int) $screen['post_id'] )
	) );
}, 10, 3 );

/** Link xem thử: ?giao_dien=moi (chỉ để duyệt, gắn noindex). */
function rooty_vtq_bat() {
	return isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
}

/** Khách thấy giao diện mới khi nút «Dùng giao diện vé mới» của trang / vé (ở ngôn ngữ đó) đang bật. */
function rooty_vtq_mo( $id ) {
	return function_exists( 'get_field' ) && (bool) get_field( 'product' === get_post_type( $id ) ? 'rt_vtq_bat_moi' : 'rt_vtq_dm_bat_moi', $id );
}

/** Link tới trang vé / danh mục: đang xem thử thì giữ chế độ thử cho trang chưa bật. */
function rooty_vtq_link( $id ) {
	$link = get_permalink( $id );
	return rooty_vtq_bat() && ! rooty_vtq_mo( $id ) ? add_query_arg( 'giao_dien', 'moi', $link ) : $link;
}

/* ---------- Ô nhập ACF ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$k = function ( $n ) {
		return 'field_rtvtq_' . $n;
	};
	$hd = 'Mỗi dòng một ý.';
	// Hiện khung cả ở bản dịch (WPML): danh mục vé và trang 286 ở mọi ngôn ngữ
	$vi_tri_sp = array( array(
		array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ),
		array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:ve-tham-quan' ),
	) );
	$vi_tri_dm = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_VTQ_TRANG ) ) );
	foreach ( array_keys( (array) apply_filters( 'wpml_active_languages', null, array() ) ) as $ngu ) {
		global $wpdb;
		$term = (int) apply_filters( 'wpml_object_id', 59, 'product_cat', false, $ngu );
		// Đọc slug thẳng trong CSDL: get_term() bị WPML đổi về danh mục của ngôn ngữ đang xem
		$slug = $term && 59 !== $term ? $wpdb->get_var( $wpdb->prepare( "SELECT slug FROM {$wpdb->terms} WHERE term_id = %d", $term ) ) : '';
		if ( $slug ) {
			$vi_tri_sp[] = array(
				array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ),
				array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:' . $slug ),
			);
		}
		$trang = apply_filters( 'wpml_object_id', ROOTY_VTQ_TRANG, 'page', false, $ngu );
		if ( $trang && ROOTY_VTQ_TRANG !== (int) $trang ) {
			$vi_tri_dm[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $trang ) );
		}
	}
	$w  = function ( $n ) {
		return array( 'width' => (string) $n );
	};
	// Ô soạn thảo gọn: thanh công cụ «Rooty» (đậm, nghiêng, danh sách, link, tô nền), không nút thêm ảnh
	$rt = function ( $key, $label, $name, $ins = '' ) use ( $k ) {
		return array( 'key' => $k( $key ), 'label' => $label, 'name' => $name, 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'rooty', 'media_upload' => 0, 'delay' => 0, 'instructions' => $ins );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rtvtq_sanpham',
		'title'      => 'Rooty · Trang vé tham quan (giao diện mới)',
		'location'   => $vi_tri_sp,
		'menu_order' => 1,
		'position'   => 'acf_after_title',
		'fields'     => array(
			/* ---- Tab 1 ---- */
			array( 'key' => $k( 'bat_moi' ), 'label' => 'Dùng giao diện vé mới (khách thấy)', 'name' => 'rt_vtq_bat_moi', 'type' => 'true_false', 'ui' => 1,
				'ui_on_text' => 'Đang bật', 'ui_off_text' => 'Tắt',
				'instructions' => 'Tắt: khách vẫn thấy trang cũ, chị xem thử bằng link có ?giao_dien=moi (nút ở tab ④). Bật: khách thấy giao diện mới ngay ở link hiện tại (không đổi URL). Mỗi ngôn ngữ bật riêng. Trang cần có ít nhất 1 gói vé.' ),
			array( 'key' => $k( 'ban_dich' ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => '<strong>Bản dịch:</strong> ở đây chỉ nhập <strong>chữ</strong> (tên, mô tả, gói, câu hỏi…). Ảnh, giá, giá theo lịch, % tăng giảm, ngày bán, hạn đặt trước và danh sách vé <strong>lấy từ bản tiếng Việt</strong> — sửa ở bản tiếng Việt. Mỗi gói: «Tên gói trong theme» gõ y hệt tên gói ở «Loại gói dịch vụ» của bản dịch này, «Gói tiếng Việt tương ứng» gõ tên gói của bản tiếng Việt.' ),
			array( 'key' => $k( 'tab_1' ), 'label' => '① Thông tin chung & Ảnh', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => $k( 'the_tieu_de' ), 'label' => 'Tên vé ngắn', 'name' => 'rt_vtq_the_tieu_de', 'type' => 'text', 'wrapper' => $w( 40 ), 'instructions' => 'Hiện trên thẻ danh mục, breadcrumb. Trống = tên sản phẩm. H1 = tên sản phẩm.' ),
			array( 'key' => $k( 'khu_vuc' ), 'label' => 'Khu vực / bộ lọc', 'name' => 'rt_vtq_khu_vuc', 'type' => 'checkbox', 'layout' => 'horizontal', 'wrapper' => $w( 35 ), 'choices' => array( 'nam' => 'Nam đảo', 'bac' => 'Bắc đảo', 'show' => 'Show tối' ) ),
			array( 'key' => $k( 'thoi_gian' ), 'label' => 'Thời gian', 'name' => 'rt_vtq_thoi_gian', 'type' => 'text', 'placeholder' => '1/2 ngày', 'wrapper' => $w( 25 ) ),
			array( 'key' => $k( 'gia_tu' ), 'label' => 'Giá khởi điểm (đ)', 'name' => 'rt_vtq_gia_tu', 'type' => 'number', 'wrapper' => $w( 25 ), 'instructions' => 'Trống = giá NL thấp nhất.' ),
			array( 'key' => $k( 'diem' ), 'label' => 'Điểm đánh giá', 'name' => 'rt_vtq_diem', 'type' => 'text', 'placeholder' => '4,9/5', 'wrapper' => $w( 15 ) ),
			array( 'key' => $k( 'diem_chu' ), 'label' => 'Chữ cạnh điểm', 'name' => 'rt_vtq_diem_chu', 'type' => 'text', 'placeholder' => '610 đánh giá Tripadvisor', 'wrapper' => $w( 30 ) ),
			array( 'key' => $k( 'dia_diem' ), 'label' => 'Địa điểm', 'name' => 'rt_vtq_dia_diem', 'type' => 'text', 'wrapper' => $w( 30 ) ),
			array( 'key' => $k( 'gallery' ), 'label' => 'Thư viện ảnh (kéo thả để đổi vị trí, ảnh đầu là ảnh lớn)', 'name' => 'rt_vtq_gallery', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'insert' => 'append' ),
			array( 'key' => $k( 'noi_bat' ), 'label' => 'Điểm nhấn nổi bật', 'name' => 'rt_vtq_noi_bat', 'type' => 'textarea', 'rows' => 6, 'new_lines' => '', 'wrapper' => $w( 50 ), 'instructions' => $hd . ' Chữ đậm: **Nhãn**.' ),
			$rt( 'tra_loi', 'Mô tả giới thiệu vé (đoạn dưới H1)', 'rt_vtq_tra_loi', '40–60 từ trả lời thẳng: giá, vé gồm gì, giờ.' ) + array( 'wrapper' => $w( 50 ) ),
			array( 'key' => $k( 'thong_so' ), 'label' => '4 ô thông số', 'name' => 'rt_vtq_thong_so', 'type' => 'repeater', 'layout' => 'table', 'max' => 4, 'button_label' => 'Thêm ô', 'sub_fields' => array(
				array( 'key' => $k( 'ts_icon' ), 'label' => 'Biểu tượng', 'name' => 'icon', 'type' => 'text', 'placeholder' => '⏱️', 'wrapper' => $w( 15 ) ),
				array( 'key' => $k( 'ts_nhan' ), 'label' => 'Nhãn', 'name' => 'nhan', 'type' => 'text', 'wrapper' => $w( 30 ) ),
				array( 'key' => $k( 'ts_gt' ), 'label' => 'Nội dung', 'name' => 'gia_tri', 'type' => 'text' ),
			) ),
			array( 'key' => $k( 'acc_the' ), 'label' => 'Thẻ ngoài trang danh mục', 'name' => '', 'type' => 'accordion', 'open' => 0 ),
			array( 'key' => $k( 'the_anh' ), 'label' => 'Ảnh thẻ', 'name' => 'rt_vtq_the_anh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'wrapper' => $w( 20 ) ),
			array( 'key' => $k( 'the_loai' ), 'label' => 'Loại vé (dòng nhỏ trên tên)', 'name' => 'rt_vtq_the_loai', 'type' => 'text', 'wrapper' => $w( 40 ) ),
			array( 'key' => $k( 'the_goc' ), 'label' => 'Nhãn cam góc ảnh', 'name' => 'rt_vtq_the_goc', 'type' => 'text', 'wrapper' => $w( 40 ) ),
			array( 'key' => $k( 'the_nhan' ), 'label' => 'Nhãn xanh', 'name' => 'rt_vtq_the_nhan', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '', 'wrapper' => $w( 40 ), 'instructions' => $hd . ' Dòng 2 trở đi gộp vào «+N».' ),
			array( 'key' => $k( 'the_tick' ), 'label' => 'Dòng ✓', 'name' => 'rt_vtq_the_tick', 'type' => 'text', 'wrapper' => $w( 30 ) ),
			array( 'key' => $k( 'tim' ), 'label' => 'Từ khoá tìm', 'name' => 'rt_vtq_tim', 'type' => 'text', 'wrapper' => $w( 30 ) ),
			array( 'key' => $k( 'acc_the_end' ), 'label' => '', 'name' => '', 'type' => 'accordion', 'endpoint' => 1 ),
			/* ---- Tab 2 ---- */
			array( 'key' => $k( 'tab_2' ), 'label' => '② Bảng giá & Gói vé', 'name' => '', 'type' => 'tab' ),
			array( 'key' => $k( 'gia_note' ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'Nhập giá <strong>Người lớn / Trẻ em / Cao tuổi</strong> ngay trong thẻ gói. Bấm «Cập nhật» là giá NL/TE tự lưu về ô «Loại gói dịch vụ» của theme (trang đang bán và nút thanh toán đọc ô đó). Ô giá cũ của theme đã khoá để không nhập hai nơi.' ),
			array( 'key' => $k( 'nhan_nl' ), 'label' => 'Nhãn người lớn', 'name' => 'rt_vtq_nhan_nl', 'type' => 'text', 'placeholder' => 'Người lớn (từ 1,4 m)', 'wrapper' => $w( 25 ) ),
			array( 'key' => $k( 'nhan_te' ), 'label' => 'Nhãn trẻ em', 'name' => 'rt_vtq_nhan_te', 'type' => 'text', 'placeholder' => 'Trẻ em (1 m – dưới 1,4 m)', 'wrapper' => $w( 25 ) ),
			array( 'key' => $k( 'nhan_ct' ), 'label' => 'Nhãn người cao tuổi', 'name' => 'rt_vtq_nhan_ct', 'type' => 'text', 'placeholder' => 'Người cao tuổi', 'wrapper' => $w( 25 ) ),
			array( 'key' => $k( 'mot_gia' ), 'label' => 'Một giá cho mọi khách', 'name' => 'rt_vtq_mot_gia', 'type' => 'true_false', 'ui' => 1, 'wrapper' => $w( 25 ), 'instructions' => 'Ẩn dòng trẻ em (vd Seawalker).' ),
			array( 'key' => $k( 'ghi_chu_gia' ), 'label' => 'Dòng ghi chú dưới giá', 'name' => 'rt_vtq_ghi_chu_gia', 'type' => 'text', 'placeholder' => 'Dưới 1 m: miễn phí', 'wrapper' => $w( 50 ) ),
			array( 'key' => $k( 'goi_nguon' ), 'label' => 'Ghi chú nguồn giá (dưới bảng gói)', 'name' => 'rt_vtq_goi_nguon', 'type' => 'text', 'wrapper' => $w( 50 ) ),
			array( 'key' => $k( 'pt_lich' ), 'label' => 'Tăng / giảm giá theo % (áp cho mọi gói của vé này)', 'name' => 'rt_vtq_pt_lich', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm khoảng ngày',
				'instructions' => 'Vd 25/12 – 01/01, 20 → mọi gói tăng 20% (giá NL / TE / CT, làm tròn đến 1.000 đ). Nhập số âm để giảm (vd -10). Nếu gói có «Giá theo lịch» trùng ngày thì giá riêng của gói được ưu tiên. Để trống «Đến ngày» = từ «Từ ngày» trở đi.',
				'sub_fields' => array(
				array( 'key' => $k( 'p_tu' ), 'label' => 'Từ ngày', 'name' => 'tu', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'required' => 1 ),
				array( 'key' => $k( 'p_den' ), 'label' => 'Đến ngày (trống = trở đi)', 'name' => 'den', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1 ),
				array( 'key' => $k( 'p_pt' ), 'label' => 'Tăng / giảm (%)', 'name' => 'pt', 'type' => 'number', 'step' => 1, 'min' => -90, 'max' => 300, 'required' => 1, 'append' => '%' ),
				array( 'key' => $k( 'p_ghi' ), 'label' => 'Ghi chú (vd: Tết Dương lịch)', 'name' => 'ghi', 'type' => 'text' ),
			) ),
			array( 'key' => $k( 'dat_bat' ), 'label' => 'Giới hạn đặt trước', 'name' => 'rt_vtq_dat_bat', 'type' => 'true_false', 'ui' => 1, 'wrapper' => $w( 25 ),
				'instructions' => 'Bật: khách phải đặt trước số ngày bên cạnh. Tắt: đặt được cả trong ngày.' ),
			array( 'key' => $k( 'dat_truoc' ), 'label' => 'Đặt trước tối thiểu (ngày)', 'name' => 'rt_vtq_dat_truoc', 'type' => 'number', 'min' => 0, 'max' => 60, 'step' => 1, 'default_value' => 1, 'wrapper' => $w( 25 ),
				'instructions' => '0 = đặt trong ngày · 1 = sớm nhất là ngày mai…',
				'conditional_logic' => array( array( array( 'field' => $k( 'dat_bat' ), 'operator' => '==', 'value' => '1' ) ) ) ),
			array( 'key' => $k( 'dat_gio' ), 'label' => 'Giờ chốt hằng ngày (tuỳ chọn)', 'name' => 'rt_vtq_dat_gio', 'type' => 'time_picker', 'display_format' => 'H:i', 'return_format' => 'H:i', 'wrapper' => $w( 50 ),
				'instructions' => 'Vd 17:00: sau 17:00 (giờ Việt Nam) ngày sớm nhất lùi thêm 1 ngày. Bỏ trống = không có giờ chốt.',
				'conditional_logic' => array( array( array( 'field' => $k( 'dat_bat' ), 'operator' => '==', 'value' => '1' ) ) ) ),
			array( 'key' => $k( 'goi' ), 'label' => 'Danh sách gói vé (bấm thanh gói để mở / thu)', 'name' => 'rt_vtq_goi', 'type' => 'repeater', 'layout' => 'block', 'collapsed' => $k( 'g_td' ), 'button_label' => '+ Thêm gói', 'sub_fields' => array(
				array( 'key' => $k( 'g_ten' ), 'label' => 'Tên gói trong theme (y hệt ô «Loại gói dịch vụ»)', 'name' => 'ten_goi', 'type' => 'text', 'required' => 1, 'wrapper' => $w( 40 ) ),
				array( 'key' => $k( 'g_goc' ), 'label' => 'Gói tiếng Việt tương ứng (lấy giá, lịch, ngày bán, ảnh)', 'name' => 'goc', 'type' => 'text', 'wrapper' => $w( 40 ),
					'instructions' => 'Chỉ dùng ở bản dịch: gõ y hệt «Tên gói trong theme» của bản tiếng Việt. Trống = gói cùng thứ tự.' ),
				array( 'key' => $k( 'g_td' ), 'label' => 'Tiêu đề hiển thị (H3)', 'name' => 'tieu_de', 'type' => 'text', 'wrapper' => $w( 35 ) ),
				array( 'key' => $k( 'g_nhan' ), 'label' => 'Nhãn cam (vd: Chọn nhiều nhất)', 'name' => 'nhan', 'type' => 'text', 'wrapper' => $w( 25 ) ),
				array( 'key' => $k( 'g_nl' ), 'label' => 'Giá người lớn (đ)', 'name' => 'gia_nl', 'type' => 'number', 'wrapper' => $w( 33 ), 'instructions' => 'Lưu vào ô «Loại gói dịch vụ» (ô thanh toán đọc).' ),
				array( 'key' => $k( 'g_te' ), 'label' => 'Giá trẻ em (đ)', 'name' => 'gia_te', 'type' => 'number', 'wrapper' => $w( 33 ), 'instructions' => 'Lưu vào ô «Loại gói dịch vụ».' ),
				array( 'key' => $k( 'g_ct' ), 'label' => 'Giá người cao tuổi (đ)', 'name' => 'gia_cao_tuoi', 'type' => 'number', 'wrapper' => $w( 34 ), 'instructions' => 'Để trống = không áp dụng.' ),
				array( 'key' => $k( 'g_thu' ), 'label' => 'Ngày bán trong tuần', 'name' => 'thu', 'type' => 'checkbox', 'layout' => 'horizontal', 'toggle' => 0,
					'choices' => array( '1' => 'T2', '2' => 'T3', '3' => 'T4', '4' => 'T5', '5' => 'T6', '6' => 'T7', '0' => 'CN' ),
					'instructions' => 'Bỏ trống = bán mọi ngày. Ngày không bán: khách chọn sẽ thấy báo và không thanh toán được.' ),
				array( 'key' => $k( 'g_lich' ), 'label' => 'Giá theo lịch (tuỳ chọn)', 'name' => 'lich', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm khoảng ngày',
					'instructions' => 'Khách chọn ngày nằm trong khoảng (tính cả ngày đầu và ngày cuối) thì dùng giá này thay giá thường. Ô giá nào để trống thì dùng giá thường của ô đó. Khoảng ở trên được ưu tiên. Để trống «Đến ngày» = áp dụng từ «Từ ngày» trở đi.',
					'sub_fields' => array(
					array( 'key' => $k( 'l_tu' ), 'label' => 'Từ ngày', 'name' => 'tu', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'required' => 1 ),
					array( 'key' => $k( 'l_den' ), 'label' => 'Đến ngày (trống = trở đi)', 'name' => 'den', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1 ),
					array( 'key' => $k( 'l_nl' ), 'label' => 'Người lớn (đ)', 'name' => 'nl', 'type' => 'number' ),
					array( 'key' => $k( 'l_te' ), 'label' => 'Trẻ em (đ)', 'name' => 'te', 'type' => 'number' ),
					array( 'key' => $k( 'l_ct' ), 'label' => 'Cao tuổi (đ)', 'name' => 'ct', 'type' => 'number' ),
					array( 'key' => $k( 'l_ghi' ), 'label' => 'Ghi chú (vd: Giáng sinh)', 'name' => 'ghi', 'type' => 'text' ),
				) ),
				array( 'key' => $k( 'g_anh' ), 'label' => 'Ảnh thumbnail gói', 'name' => 'anh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'wrapper' => $w( 25 ) ),
				array( 'key' => $k( 'g_mota' ), 'label' => 'Mô tả ngắn', 'name' => 'mo_ta', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '', 'wrapper' => $w( 75 ) ),
				$rt( 'g_bg', 'Bao gồm', 'bao_gom' ),
				$rt( 'g_kbg', 'Không bao gồm', 'khong_bao_gom' ),
				$rt( 'g_cd', 'Cách sử dụng vé & giờ áp dụng', 'cach_dung' ),
				$rt( 'g_vh', 'Ghi chú vận hành riêng gói (tuỳ chọn)', 'van_hanh', 'Thông tin chung của vé nhập ở tab ③; ô này chỉ cho điều riêng của gói.' ),
			) ),
			/* ---- Tab 3 ---- */
			array( 'key' => $k( 'tab_3' ), 'label' => '③ Vận hành & Quy định', 'name' => '', 'type' => 'tab' ),
			array( 'key' => $k( 'vh_note' ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'Nhập 1 lần cho cả vé. Trên trang, 3 khối này hiện trong «Chi tiết gói ▾» của mọi gói.' ),
			$rt( 'vh_gio', 'Giờ hoạt động / Lịch chạy', 'rt_vtq_vh_gio' ),
			$rt( 'vh_tre_em', 'Quy định chiều cao trẻ em / đối tượng', 'rt_vtq_vh_tre_em' ),
			$rt( 'vh_hoan_huy', 'Chính sách hoàn / huỷ & đổi vé', 'rt_vtq_vh_hoan_huy' ),
			/* ---- Tab 4 ---- */
			array( 'key' => $k( 'tab_4' ), 'label' => '④ SEO & Cùng đọc', 'name' => '', 'type' => 'tab' ),
			array( 'key' => $k( 'seo_check' ), 'label' => 'Kiểm tra nhanh', 'name' => '', 'type' => 'message', 'message' => '', 'esc_html' => 0, 'new_lines' => '' ),
			array( 'key' => $k( 'bai_cd' ), 'label' => 'Bài «Cùng đọc» hiện dưới trang vé (tối đa 6, kéo để sắp thứ tự)', 'name' => 'rt_vtq_bai_cd', 'type' => 'relationship', 'post_type' => array( 'post' ), 'filters' => array( 'search', 'taxonomy' ), 'max' => 6, 'return_format' => 'id' ),
			array( 'key' => $k( 'faq' ), 'label' => 'Câu hỏi thường gặp', 'name' => 'rt_vtq_faq', 'type' => 'repeater', 'layout' => 'block', 'collapsed' => $k( 'f_hoi' ), 'button_label' => '+ Thêm câu', 'sub_fields' => array(
				array( 'key' => $k( 'f_hoi' ), 'label' => 'Câu hỏi (H3)', 'name' => 'hoi', 'type' => 'text' ),
				array( 'key' => $k( 'f_dap' ), 'label' => 'Trả lời', 'name' => 'dap', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
			) ),
		),
	) );

	acf_add_local_field_group( array(
		'key'      => 'group_rtvtq_danhmuc',
		'title'    => 'Rooty · Trang danh mục vé (giao diện mới)',
		'location' => $vi_tri_dm,
		'fields'   => array(
			array( 'key' => $k( 'dm_bat_moi' ), 'label' => 'Dùng giao diện vé mới (khách thấy)', 'name' => 'rt_vtq_dm_bat_moi', 'type' => 'true_false', 'ui' => 1,
				'ui_on_text' => 'Đang bật', 'ui_off_text' => 'Tắt',
				'instructions' => 'Tắt: khách vẫn thấy trang danh mục cũ (xem thử: thêm ?giao_dien=moi). Bật: khách thấy trang mới ngay ở link hiện tại. Mỗi ngôn ngữ bật riêng.' ),
			array( 'key' => $k( 'dm_ban_dich' ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => '<strong>Bản dịch:</strong> ảnh banner và danh sách vé lấy từ trang tiếng Việt (vé tự đổi sang bản dịch tương ứng). Ở đây nhập chữ: tiêu đề, mở đầu, nội dung SEO, câu hỏi, thẻ cam kết, chữ trên trang vé.' ),
			array( 'key' => $k( 'dm_h1' ), 'label' => 'Tiêu đề H1', 'name' => 'rt_vtq_dm_h1', 'type' => 'text' ),
			array( 'key' => $k( 'dm_banner' ), 'label' => 'Ảnh banner', 'name' => 'rt_vtq_dm_banner', 'type' => 'image', 'return_format' => 'id' ),
			array( 'key' => $k( 'dm_banner_them' ), 'label' => 'Ảnh banner thêm (trình chiếu)', 'name' => 'rt_vtq_dm_banner_them', 'type' => 'gallery', 'return_format' => 'id', 'max' => 8, 'preview_size' => 'medium',
				'instructions' => 'Thêm ảnh ở đây thì banner tự chuyển ảnh mỗi 5 giây (ảnh trên là ảnh đầu tiên). Kéo để đổi thứ tự. Nhớ điền chữ thay thế (alt) cho từng ảnh. Để trống = banner 1 ảnh như cũ.' ),
			array( 'key' => $k( 'dm_mo_dau' ), 'label' => 'Đoạn mở đầu (trả lời thẳng)', 'name' => 'rt_vtq_dm_mo_dau', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '' ),
			array( 'key' => $k( 'dm_ve' ), 'label' => 'Vé hiện trên lưới (kéo để sắp thứ tự)', 'name' => 'rt_vtq_dm_ve', 'type' => 'relationship', 'post_type' => array( 'product' ), 'return_format' => 'id', 'filters' => array( 'search' ) ),
			array( 'key' => $k( 'dm_seo' ), 'label' => 'Nội dung SEO cuối trang', 'name' => 'rt_vtq_dm_seo', 'type' => 'wysiwyg', 'tabs' => 'all', 'media_upload' => 0, 'instructions' => 'Bắt đầu bằng một H2 là câu hỏi thật; các ý con dùng H3.' ),
			array( 'key' => $k( 'dm_faq' ), 'label' => 'Câu hỏi thường gặp', 'name' => 'rt_vtq_faq', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm câu', 'sub_fields' => array(
				array( 'key' => $k( 'dmf_hoi' ), 'label' => 'Câu hỏi (H3)', 'name' => 'hoi', 'type' => 'text' ),
				array( 'key' => $k( 'dmf_dap' ), 'label' => 'Trả lời', 'name' => 'dap', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
			) ),
			array( 'key' => $k( 'acc_chu' ), 'label' => 'Chữ trên trang vé (nút, khung đặt vé) — dùng chung cho mọi vé', 'name' => '', 'type' => 'accordion', 'open' => 0 ),
			array( 'key' => $k( 't_dat' ), 'label' => 'Nút cạnh «Giá từ»', 'name' => 'rt_vtq_t_dat', 'type' => 'text', 'placeholder' => 'Chọn gói vé & Đặt ngay ▾', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_chon' ), 'label' => 'Nút chọn gói', 'name' => 'rt_vtq_t_chon', 'type' => 'text', 'placeholder' => 'Chọn gói', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_dang' ), 'label' => 'Nút gói đang mở', 'name' => 'rt_vtq_t_dang', 'type' => 'text', 'placeholder' => 'Đang chọn ✓', 'wrapper' => array( 'width' => '34' ) ),
			array( 'key' => $k( 't_ngay' ), 'label' => 'Tiêu đề chọn ngày', 'name' => 'rt_vtq_t_ngay', 'type' => 'text', 'placeholder' => 'Ngày sử dụng vé', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_tong' ), 'label' => 'Chữ tổng tiền', 'name' => 'rt_vtq_t_tong', 'type' => 'text', 'placeholder' => 'Tổng tiền thanh toán:', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_tt' ), 'label' => 'Nút thanh toán', 'name' => 'rt_vtq_t_tt', 'type' => 'text', 'placeholder' => 'Thanh toán ngay', 'wrapper' => array( 'width' => '34' ) ),
			array( 'key' => $k( 't_ten' ), 'label' => 'Ô họ tên', 'name' => 'rt_vtq_t_ten', 'type' => 'text', 'placeholder' => 'Họ và tên khách đặt *', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_sdt' ), 'label' => 'Ô số điện thoại', 'name' => 'rt_vtq_t_sdt', 'type' => 'text', 'placeholder' => 'Số điện thoại / Zalo *', 'wrapper' => array( 'width' => '33' ) ),
			array( 'key' => $k( 't_email' ), 'label' => 'Ô email', 'name' => 'rt_vtq_t_email', 'type' => 'text', 'placeholder' => 'Email nhận vé QR *', 'wrapper' => array( 'width' => '34' ) ),
			array( 'key' => $k( 'acc_chu_end' ), 'label' => '', 'name' => '', 'type' => 'accordion', 'endpoint' => 1 ),
			array( 'key' => $k( 'dm_ck' ), 'label' => '3 thẻ cam kết', 'name' => 'rt_vtq_dm_cam_ket', 'type' => 'repeater', 'layout' => 'table', 'max' => 3, 'button_label' => 'Thêm thẻ', 'sub_fields' => array(
				array( 'key' => $k( 'ck_td' ), 'label' => 'Tiêu đề', 'name' => 'tieu_de', 'type' => 'text' ),
				array( 'key' => $k( 'ck_mt' ), 'label' => 'Mô tả', 'name' => 'mo_ta', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
			) ),
		),
	) );
} );

/* ---------- Hàm nhỏ ---------- */
function rooty_vtq_dong( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $s ) ), 'strlen' ) );
}

function rooty_vtq_dam( $s ) {
	return preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', esc_html( $s ) );
}

/** Ô soạn thảo (HTML) hoặc chữ thường (mỗi dòng một ý, **đậm**) → HTML an toàn. */
function rooty_vtq_rich( $s, $ds = true ) {
	$s = trim( (string) $s );
	if ( '' === $s ) {
		return '';
	}
	if ( false !== strpos( $s, '<' ) ) {
		return wp_kses_post( wpautop( $s ) );
	}
	$dong = rooty_vtq_dong( $s );
	if ( ! $ds ) {
		return '<p>' . implode( '<br>', array_map( 'rooty_vtq_dam', $dong ) ) . '</p>';
	}
	return '<ul><li>' . implode( '</li><li>', array_map( 'rooty_vtq_dam', $dong ) ) . '</li></ul>';
}

/* Thanh công cụ gọn cho ô soạn thảo trong trang vé */
add_filter( 'acf/fields/wysiwyg/toolbars', function ( $t ) {
	$t['rooty'] = array( 1 => array( 'formatselect', 'bold', 'italic', 'underline', 'bullist', 'numlist', 'link', 'unlink', 'backcolor', 'removeformat', 'undo', 'redo' ) );
	return $t;
} );

/* Giá NL/TE trong thẻ gói = ô «Loại gói dịch vụ» của theme (một nguồn).
   Mở trang sửa: điền giá theme vào ô mới. Bấm Cập nhật: ghi giá ô mới về ô theme (khớp theo tên gói).
   Ô giá theme bị khoá chỉ đọc (snippet CMS gọn) nên không có hai nơi nhập. */
function rooty_vtq_lap_theme( $pid ) {
	foreach ( array( 'type_product_ticket', 'type_product_tour', 'type_product_combo' ) as $f ) {
		$rows = get_field( $f, $pid, false );
		if ( is_array( $rows ) && $rows ) {
			return array( $f, $rows );
		}
	}
	return array( '', array() );
}

add_filter( 'acf/load_value/key=field_rtvtq_goi', function ( $rows, $pid ) {
	if ( ! is_array( $rows ) || ! is_numeric( $pid ) ) {
		return $rows;
	}
	$gia = rooty_vtq_gia_theme( (int) $pid );
	foreach ( $rows as &$r ) {
		$ten = trim( (string) ( $r['field_rtvtq_g_ten'] ?? '' ) );
		if ( isset( $gia[ $ten ] ) ) {
			$r['field_rtvtq_g_nl'] = $gia[ $ten ][0];
			$r['field_rtvtq_g_te'] = $gia[ $ten ][1];
		}
	}
	return $rows;
}, 20, 2 );

add_action( 'acf/save_post', function ( $pid ) {
	if ( ! is_numeric( $pid ) || 'product' !== get_post_type( $pid ) || empty( $_POST['acf']['field_rtvtq_goi'] ) || ! is_array( $_POST['acf']['field_rtvtq_goi'] ) ) {
		return;
	}
	$moi = array();
	foreach ( wp_unslash( $_POST['acf']['field_rtvtq_goi'] ) as $r ) {
		$ten = trim( (string) ( $r['field_rtvtq_g_ten'] ?? '' ) );
		if ( '' !== $ten ) {
			$moi[ $ten ] = array( $r['field_rtvtq_g_nl'] ?? '', $r['field_rtvtq_g_te'] ?? '' );
		}
	}
	rooty_vtq_ghi_gia_theme( (int) $pid, $moi );
	if ( rooty_vtq_goc( (int) $pid ) === (int) $pid ) {
		rooty_vtq_dong_bo_dich( (int) $pid, $moi );
	}
}, 20 );

/** Ghi giá NL/TE vào «Loại gói dịch vụ» của theme: $moi = tên gói → [NL, TE]. */
function rooty_vtq_ghi_gia_theme( $pid, $moi ) {
	list( $f, $rows ) = rooty_vtq_lap_theme( (int) $pid );
	$cha = $f ? acf_get_field( $f ) : null;
	if ( ! $cha || empty( $cha['sub_fields'] ) ) {
		return;
	}
	$khoa = array();
	foreach ( $cha['sub_fields'] as $sf ) {
		$khoa[ $sf['name'] ] = $sf['key'];
	}
	$k_ten = $khoa[ 'title_' . $f ] ?? '';
	$k_nl  = $khoa[ 'price_' . $f ] ?? ( $khoa[ 'price_by_' . $f ] ?? '' );
	$k_te  = $khoa[ 'price_child_' . $f ] ?? '';
	if ( ! $k_ten || ! $k_nl ) {
		return;
	}
	$doi = false;
	foreach ( $rows as &$r ) {
		$ten = trim( (string) ( $r[ $k_ten ] ?? '' ) );
		if ( ! isset( $moi[ $ten ] ) ) {
			continue;
		}
		foreach ( array( array( $k_nl, $moi[ $ten ][0] ), array( $k_te, $moi[ $ten ][1] ) ) as list( $kk, $v ) ) {
			if ( $kk && '' !== $v && is_numeric( $v ) && (string) (int) $v !== (string) ( $r[ $kk ] ?? '' ) ) {
				$r[ $kk ] = (int) $v;
				$doi      = true;
			}
		}
	}
	if ( $doi ) {
		update_field( $f, $rows, (int) $pid );
	}
}

/* Bản dịch (WPML): ẩn ô dùng chung (lấy từ bản tiếng Việt), hiện ghi chú + ô «gói tiếng Việt tương ứng» */
function rooty_vtq_dang_sua() {
	$pid = isset( $_GET['post'] ) ? (int) $_GET['post'] : ( isset( $_POST['post_ID'] ) ? (int) $_POST['post_ID'] : 0 );
	return $pid && is_admin() ? $pid : 0;
}
add_filter( 'acf/prepare_field', function ( $field ) {
	if ( empty( $field['key'] ) || 0 !== strpos( $field['key'], 'field_rtvtq_' ) ) {
		return $field;
	}
	$pid  = rooty_vtq_dang_sua();
	$dich = $pid && rooty_vtq_goc( $pid ) !== $pid;
	$ngan = substr( $field['key'], 12 );
	$chi_dich = array( 'ban_dich', 'dm_ban_dich', 'g_goc' );
	$chi_vi   = array( 'gallery', 'the_anh', 'khu_vuc', 'gia_tu', 'mot_gia', 'pt_lich', 'dat_bat', 'dat_truoc', 'dat_gio', 'diem', 'gia_note',
		'g_nl', 'g_te', 'g_ct', 'g_thu', 'g_lich', 'dm_banner', 'dm_banner_them', 'dm_ve' );
	if ( ( $dich && in_array( $ngan, $chi_vi, true ) ) || ( ! $dich && in_array( $ngan, $chi_dich, true ) ) ) {
		return false;
	}
	return $field;
} );

/** Lưu giá ở bản tiếng Việt → ghi luôn giá vào «Loại gói dịch vụ» của các bản dịch (khớp qua «Gói tiếng Việt tương ứng»). */
function rooty_vtq_dong_bo_dich( $pid, $moi ) {
	$trid = apply_filters( 'wpml_element_trid', null, $pid, 'post_product' );
	if ( ! $trid ) {
		return;
	}
	foreach ( (array) apply_filters( 'wpml_get_element_translations', null, $trid, 'post_product' ) as $ngu => $tr ) {
		$did = (int) ( $tr->element_id ?? 0 );
		if ( ! $did || $did === (int) $pid ) {
			continue;
		}
		$gia = array();
		foreach ( (array) get_field( 'rt_vtq_goi', $did ) as $j => $r ) {
			$ten = is_array( $r ) ? trim( (string) $r['ten_goi'] ) : '';
			$goc = is_array( $r ) ? trim( (string) ( $r['goc'] ?? '' ) ) : '';
			$vi  = $goc && isset( $moi[ $goc ] ) ? $moi[ $goc ] : ( array_values( $moi )[ $j ] ?? null );
			if ( $ten && $vi ) {
				$gia[ $ten ] = $vi;
			}
		}
		if ( $gia ) {
			rooty_vtq_ghi_gia_theme( $did, $gia );
		}
	}
}

/* Tab ④: kiểm tra nhanh H1, mô tả SEO, schema, ảnh, gói */
add_filter( 'acf/load_field/key=field_rtvtq_seo_check', function ( $field ) {
	$pid = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( ! $pid || ! is_admin() ) {
		return $field;
	}
	$dong = function ( $ok, $nhan, $chi_tiet ) {
		return '<li class="' . ( $ok ? 'ok' : 'warn' ) . '"><b>' . ( $ok ? '✓' : '!' ) . '</b> <strong>' . esc_html( $nhan ) . ':</strong> ' . esc_html( $chi_tiet ) . '</li>';
	};
	$h1    = get_the_title( $pid );
	$mo_ta = trim( (string) get_post_meta( $pid, 'rank_math_description', true ) );
	$tt    = trim( (string) get_post_meta( $pid, 'rank_math_title', true ) );
	$tk    = trim( (string) get_post_meta( $pid, 'rank_math_focus_keyword', true ) );
	$sch   = array();
	foreach ( get_post_meta( $pid ) as $mk => $mv ) {
		if ( 0 === strpos( $mk, 'rank_math_schema_' ) ) {
			$sch[] = substr( $mk, 17 );
		}
	}
	$rich  = (string) get_post_meta( $pid, 'rank_math_rich_snippet', true );
	$anh   = array_filter( (array) get_field( 'rt_vtq_gallery', $pid ) );
	$thieu = count( array_filter( $anh, function ( $a ) {
		return '' === trim( (string) get_post_meta( $a, '_wp_attachment_image_alt', true ) );
	} ) );
	$goi   = rooty_vtq_goi( $pid );
	$lech  = count( array_filter( $goi, function ( $r ) {
		return ! $r['khop'];
	} ) );
	$ml    = mb_strlen( $mo_ta );
	$out   = '<ul class="rtvtq-check">'
		. $dong( '' !== $h1 && mb_strlen( $h1 ) <= 70, 'H1 (tên sản phẩm)', $h1 . ' · ' . mb_strlen( $h1 ) . ' ký tự' )
		. $dong( '' !== $tt, 'Tiêu đề SEO', $tt ?: 'đang dùng mẫu mặc định của Rank Math' )
		. $dong( $ml >= 120 && $ml <= 160, 'Mô tả SEO', $mo_ta ? $ml . ' ký tự (nên 120–160)' : 'chưa nhập' )
		. $dong( '' !== $tk, 'Từ khoá chính', $tk ?: 'chưa nhập' )
		. $dong( true, 'Schema Rank Math', ( $sch ? implode( ', ', $sch ) : ( $rich ?: 'mặc định Product (WooCommerce)' ) ) . ' · không chèn tay thêm' )
		. $dong( $anh && ! $thieu, 'Ảnh', count( $anh ) . ' ảnh, ' . ( $thieu ? $thieu . ' ảnh thiếu alt' : 'đủ alt' ) )
		. $dong( $goi && ! $lech, 'Gói vé', count( $goi ) . ' gói' . ( $lech ? ', ' . $lech . ' gói không khớp tên trong «Loại gói dịch vụ»' : ', khớp giá theme' ) )
		. '</ul><p><a class="button" target="_blank" href="' . esc_url( add_query_arg( 'giao_dien', 'moi', get_permalink( $pid ) ) ) . '">Xem trang thử ↗</a></p>';
	$field['message'] = $out;
	return $field;
} );

/** [1,2,3,4,0] → «T2–T5, CN» (ngày bán trong tuần) */
function rooty_vtq_thu_chu( $thu ) {
	$ten = array_map( 'rooty_vtq_t', array( 1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 0 => 'CN' ) );
	$ra  = array();
	foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $d ) {
		if ( in_array( $d, $thu, true ) ) {
			$ra[] = $ten[ $d ];
		}
	}
	return implode( ', ', $ra );
}

/** Tên vé đặt giữa câu: viết thường chữ đầu nếu là từ thường (Vé, Cáp treo…), giữ nguyên tên riêng (VinWonders, Grand World). */
function rooty_vtq_giua_cau( $s ) {
	if ( 'vi' !== rooty_vtq_ngu() ) {
		return $s;
	}
	$dau = mb_strtolower( strtok( $s, ' ' ) );
	return in_array( $dau, array( 'vé', 'cáp', 'show', 'đi', 'combo', 'tour', 'gói' ), true ) ? mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 ) : $s;
}

/** Chữ trên trang vé (nhập ở trang Vé tham quan, khối «Chữ trên trang vé»); trống = chữ mặc định. */
function rooty_vtq_chu( $ten, $mac_dinh ) {
	static $cache = array();
	if ( ! isset( $cache[ $ten ] ) ) {
		$trang         = rooty_vtq_dich( ROOTY_VTQ_TRANG ) ?: ROOTY_VTQ_TRANG;
		$cache[ $ten ] = function_exists( 'get_field' ) ? trim( (string) get_field( 'rt_vtq_t_' . $ten, $trang ) ) : '';
	}
	return '' !== $cache[ $ten ] ? $cache[ $ten ] : rooty_vtq_t( $mac_dinh );
}

function rooty_vtq_tien( $n ) {
	return 'vi' === rooty_vtq_ngu() ? number_format( (float) $n, 0, ',', '.' ) . ' đ' : number_format( (float) $n, 0, '.', ',' ) . rooty_vtq_t( '_donvi' );
}

function rooty_vtq_anh( $id, $extra = '', $lazy = true ) {
	$src = $id ? wp_get_attachment_image_src( (int) $id, 'full' ) : false;
	if ( ! $src ) {
		return '';
	}
	$alt = trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
	return '<img src="' . esc_url( $src[0] ) . '" alt="' . esc_attr( $alt ) . '" width="' . (int) $src[1] . '" height="' . (int) $src[2] . '"' . ( $lazy ? ' loading="lazy"' : '' ) . $extra . '>';
}

function rooty_vtq_alt( $id ) {
	return trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
}

/** Gói của theme: tên → [người lớn, trẻ em] (ô «Loại gói dịch vụ»). */
function rooty_vtq_gia_theme( $pid ) {
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( array( 'type_product_ticket', 'type_product_tour', 'type_product_combo' ) as $f ) {
		$rows = get_field( $f, $pid );
		if ( ! is_array( $rows ) || ! $rows ) {
			continue;
		}
		foreach ( $rows as $r ) {
			$ten = trim( (string) ( $r[ 'title_' . $f ] ?? '' ) );
			if ( '' !== $ten ) {
				$out[ $ten ] = array( (int) ( $r[ 'price_' . $f ] ?? $r[ 'price_by_' . $f ] ?? 0 ), (int) ( $r[ 'price_child_' . $f ] ?? 0 ) );
			}
		}
		break;
	}
	return $out;
}

/** Gói hiển thị = ô «Gói vé» + giá theme. */
function rooty_vtq_goi( $pid ) {
	$goc = rooty_vtq_goc( $pid );
	if ( $goc !== (int) $pid ) {
		// Bản dịch: chữ của bản dịch, giá / lịch / ngày bán / ảnh của gói tiếng Việt tương ứng
		$nguon = rooty_vtq_goi( $goc );
		$theo  = array_column( $nguon, null, 'ten_goi' );
		$tieu  = rooty_vtq_gia_theme( $pid );
		$out   = array();
		foreach ( (array) ( function_exists( 'get_field' ) ? get_field( 'rt_vtq_goi', $pid ) : array() ) as $j => $r ) {
			$ten = is_array( $r ) ? trim( (string) $r['ten_goi'] ) : '';
			$vi  = $ten ? ( $theo[ trim( (string) ( $r['goc'] ?? '' ) ) ] ?? ( $nguon[ $j ] ?? null ) ) : null;
			if ( ! $vi ) {
				continue;
			}
			foreach ( array( 'nl', 'te', 'ct', 'lich', 'thu' ) as $x ) {
				$r[ $x ] = $vi[ $x ] ?? '';
			}
			$r['anh']     = $r['anh'] ?: $vi['anh'];
			$r['ten_goi'] = $ten;
			$r['khop']    = isset( $tieu[ $ten ] );
			$out[]        = $r;
		}
		return $out;
	}
	$gia  = rooty_vtq_gia_theme( $pid );
	$rows = function_exists( 'get_field' ) ? get_field( 'rt_vtq_goi', $pid ) : array();
	$out  = array();
	foreach ( is_array( $rows ) ? $rows : array() as $r ) {
		$ten = trim( (string) $r['ten_goi'] );
		if ( '' === $ten ) {
			continue;
		}
		$r['ten_goi'] = $ten;
		$r['nl']      = $gia[ $ten ][0] ?? 0;
		$r['te']      = $gia[ $ten ][1] ?? 0;
		$r['ct']      = (int) $r['gia_cao_tuoi'];
		$r['khop']    = isset( $gia[ $ten ] );
		$out[]        = $r;
	}
	return $out;
}

function rooty_vtq_gia_tu( $pid ) {
	$tu = (int) ( function_exists( 'get_field' ) ? rooty_vtq_f( 'rt_vtq_gia_tu', $pid ) : 0 );
	if ( $tu ) {
		return $tu;
	}
	$nl = array_filter( array_column( rooty_vtq_goi( $pid ), 'nl' ) );
	if ( ! $nl ) {
		$nl = array_filter( array_column( rooty_vtq_gia_theme( $pid ), 0 ) );
	}
	return $nl ? min( $nl ) : 0;
}

function rooty_vtq_faq( $rows, $tieu_de ) {
	if ( ! is_array( $rows ) || ! $rows ) {
		return '';
	}
	$h = '<section class="rt-faq" aria-labelledby="rt-faq-h"><h2 id="rt-faq-h">' . esc_html( $tieu_de ) . '</h2>';
	foreach ( $rows as $r ) {
		if ( '' === trim( (string) $r['hoi'] ) ) {
			continue;
		}
		$h .= '<details class="rt-acc"><summary><h3>' . esc_html( $r['hoi'] ) . '</h3></summary><div class="rt-acc-body"><p>' . esc_html( $r['dap'] ) . '</p></div></details>';
	}
	return $h . '</section>';
}

/* ---------- Trang danh mục ---------- */
function rooty_vtq_danh_muc( $page_id ) {
	$f   = function ( $n ) use ( $page_id ) {
		return rooty_vtq_f( $n, $page_id );
	};
	$ve  = array_filter( (array) $f( 'rt_vtq_dm_ve' ) );
	$the = '';
	$i   = 0;
	foreach ( $ve as $pid ) {
		$i++;
		$g     = function ( $n ) use ( $pid ) {
			return rooty_vtq_f( $n, $pid );
		};
		$ten   = trim( (string) $g( 'rt_vtq_the_tieu_de' ) ) ?: get_the_title( $pid );
		$kv    = (array) $g( 'rt_vtq_khu_vuc' );
		$vung  = in_array( 'bac', $kv, true ) ? rooty_vtq_t( 'Bắc đảo' ) : ( in_array( 'nam', $kv, true ) ? rooty_vtq_t( 'Nam đảo' ) : '' );
		$tg    = trim( (string) $g( 'rt_vtq_thoi_gian' ) );
		$badge = implode( ' · ', array_filter( array( $vung, $tg ) ) );
		$nhan  = rooty_vtq_dong( $g( 'rt_vtq_the_nhan' ) );
		$tags  = '';
		if ( $nhan ) {
			$tags = '<span class="rt-tag">' . esc_html( array_shift( $nhan ) ) . '</span>';
			if ( $nhan ) {
				$tags .= '<span class="rt-tag rt-tag-more" title="' . esc_attr( implode( ' · ', $nhan ) ) . '"><span aria-hidden="true">+' . count( $nhan ) . '</span><span class="rt-sr">' . esc_html( implode( '; ', $nhan ) ) . '</span></span>';
			}
		}
		$gia   = rooty_vtq_gia_tu( $pid );
		$link  = rooty_vtq_goi( $pid ) ? rooty_vtq_link( $pid ) : get_permalink( $pid );
		$anh   = rooty_vtq_anh( $g( 'rt_vtq_the_anh' ), '', $i > 2 );
		$goc   = trim( (string) $g( 'rt_vtq_the_goc' ) );
		$tick  = trim( (string) $g( 'rt_vtq_the_tick' ) );
		$the  .= '<li data-order="' . $i . '" data-name="' . esc_attr( $ten . ' ' . $g( 'rt_vtq_tim' ) ) . '" data-tags="' . esc_attr( implode( ' ', $kv ) ) . '" data-price="' . (int) $gia . '">'
			. '<a class="rt-card" href="' . esc_url( $link ) . '">'
			. '<div class="rt-card-img">' . $anh . ( $badge ? '<span class="rt-badge"><span aria-hidden="true">📍</span> ' . esc_html( $badge ) . '</span>' : '' ) . ( $goc ? '<span class="rt-hot">' . esc_html( $goc ) . '</span>' : '' ) . '</div>'
			. '<div class="rt-card-body">'
			. ( $g( 'rt_vtq_the_loai' ) ? '<p class="rt-cat">' . esc_html( $g( 'rt_vtq_the_loai' ) ) . '</p>' : '' )
			. '<h2>' . esc_html( $ten ) . '</h2>'
			. ( $tags ? '<p class="rt-tags">' . $tags . '</p>' : '' )
			. ( $tick ? '<p class="rt-perk">✓ ' . esc_html( $tick ) . '</p>' : '' )
			. '</div>'
			. '<div class="rt-card-foot"><p class="rt-from"><small>' . rooty_vtq_t( 'Chỉ từ' ) . '</small><strong>' . ( $gia ? rooty_vtq_tien( $gia ) : rooty_vtq_t( 'Liên hệ' ) ) . '</strong></p><span class="rt-card-cta">' . rooty_vtq_t( 'Xem chi tiết →' ) . '</span></div>'
			. '</a></li>';
	}
	$n   = count( $ve );
	// Banner: ảnh chính + ảnh thêm → trình chiếu (chuyển ảnh trong ticket.js)
	$ds_ban = array_values( array_unique( array_filter( array_merge( array( (int) $f( 'rt_vtq_dm_banner' ) ), array_map( 'intval', (array) $f( 'rt_vtq_dm_banner_them' ) ) ) ) ) );
	$ban    = '';
	$cham   = '';
	foreach ( $ds_ban as $j => $id_ban ) {
		$ban  .= rooty_vtq_anh( $id_ban, ' class="rt-hero-bg' . ( $j ? '' : ' is-on' ) . '"' . ( $j ? '' : ' fetchpriority="high"' ), $j > 0 );
		$cham .= '<button type="button" class="rt-hero-dot" aria-label="' . esc_attr( rooty_vtq_t( 'Ảnh banner {n}', array( 'n' => $j + 1 ) ) ) . '"' . ( $j ? '' : ' aria-current="true"' ) . '></button>';
	}
	if ( count( $ds_ban ) > 1 ) {
		$ban .= '<div class="rt-hero-dots">' . $cham . '</div>';
	}
	$ck  = '';
	$ic  = array(
		'<path d="M3 7h18v10H3z"/><path d="M7 11h4M7 14h7"/>',
		'<rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h2v2h-2zM18 18h2v2h-2zM14 18h2"/>',
		'<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1"/>',
	);
	foreach ( array_values( (array) $f( 'rt_vtq_dm_cam_ket' ) ) as $j => $c ) {
		$ck .= '<div class="rt-trust-card"><span class="rt-trust-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">' . $ic[ $j % 3 ] . '</svg></span><div><h3>' . esc_html( $c['tieu_de'] ) . '</h3><p>' . esc_html( $c['mo_ta'] ) . '</p></div></div>';
	}
	$seo = (string) $f( 'rt_vtq_dm_seo' );
	ob_start();
	?>
<main class="rt-ticket-v2 rt-ticket-catalog">
  <header class="rt-hero">
    <?php echo $ban; ?>
    <div class="rt-wrap rt-hero-in">
      <nav class="rt-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( apply_filters( 'wpml_home_url', home_url( '/' ) ) ); ?>"><?php echo esc_html( rooty_vtq_t( 'Trang chủ' ) ); ?></a> › <strong aria-current="page"><?php echo esc_html( rooty_vtq_t( 'Vé tham quan' ) ); ?></strong></nav>
      <h1><?php echo esc_html( $f( 'rt_vtq_dm_h1' ) ?: get_the_title( $page_id ) ); ?></h1>
      <p class="rt-lead"><?php echo esc_html( $f( 'rt_vtq_dm_mo_dau' ) ); ?></p>
    </div>
  </header>
  <div class="rt-wrap">
    <form class="rt-filter" role="search" onsubmit="return false">
      <label class="rt-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input id="rt-search" type="search" placeholder="<?php echo esc_attr( rooty_vtq_t( 'Tìm tên vé: Hòn Thơm, Safari, Seawalker…' ) ); ?>" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Tìm theo tên vé' ) ); ?>" autocomplete="off">
      </label>
      <div class="rt-chips" role="group" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Lọc theo khu vực' ) ); ?>">
        <button type="button" class="rt-chip" data-filter="all" aria-pressed="true"><?php echo esc_html( rooty_vtq_t( 'Tất cả' ) ); ?></button>
        <button type="button" class="rt-chip" data-filter="nam" aria-pressed="false"><?php echo esc_html( rooty_vtq_t( 'Nam đảo' ) ); ?></button>
        <button type="button" class="rt-chip" data-filter="bac" aria-pressed="false"><?php echo esc_html( rooty_vtq_t( 'Bắc đảo' ) ); ?></button>
        <button type="button" class="rt-chip" data-filter="show" aria-pressed="false"><?php echo esc_html( rooty_vtq_t( 'Show tối' ) ); ?></button>
      </div>
      <select id="rt-sort" class="rt-sort" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Sắp xếp' ) ); ?>">
        <option value="default"><?php echo esc_html( rooty_vtq_t( 'Sắp xếp: Mặc định' ) ); ?></option>
        <option value="asc"><?php echo esc_html( rooty_vtq_t( 'Giá: thấp đến cao' ) ); ?></option>
        <option value="desc"><?php echo esc_html( rooty_vtq_t( 'Giá: cao đến thấp' ) ); ?></option>
      </select>
    </form>
    <p class="rt-count" aria-live="polite"><?php echo esc_html( rooty_vtq_t( 'Hiển thị {a} / {b} vé', array( 'a' => $n, 'b' => $n ) ) ); ?></p>
    <ul class="rt-grid"><?php echo $the; ?></ul>
    <p class="rt-empty" hidden><?php echo esc_html( rooty_vtq_t( 'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.' ) ); ?></p>
    <?php if ( '' !== trim( $seo ) ) : ?>
    <section class="rt-seo"><?php echo wp_kses_post( wpautop( $seo ) ); ?></section>
    <?php endif; ?>
    <?php echo rooty_vtq_faq( $f( 'rt_vtq_faq' ), rooty_vtq_t( 'Câu hỏi thường gặp về vé tham quan Phú Quốc' ) ); ?>
    <?php if ( $ck ) : ?><section class="rt-trust" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Cam kết của Rooty Trip' ) ); ?>"><?php echo $ck; ?></section><?php endif; ?>
  </div>
</main>
	<?php
	return ob_get_clean();
}

/* ---------- Bài «Cùng đọc» liên quan (tab ④) ---------- */
function rooty_vtq_bai_lien_quan( $ids ) {
	$the = '';
	foreach ( $ids as $id ) {
		if ( 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$the .= '<li><a class="rt-rel-card" href="' . esc_url( get_permalink( $id ) ) . '">'
			. '<span class="rt-rel-img">' . get_the_post_thumbnail( $id, 'medium', array( 'loading' => 'lazy' ) ) . '</span>'
			. '<span class="rt-rel-title">' . esc_html( get_the_title( $id ) ) . '</span></a></li>';
	}
	return $the ? '<section class="rt-related" aria-labelledby="rt-rel-h"><h2 id="rt-rel-h">' . rooty_vtq_t( 'Cẩm nang Phú Quốc nên đọc trước khi đi' ) . '</h2><ul>' . $the . '</ul></section>' : '';
}

/* ---------- Trang chi tiết vé ---------- */
function rooty_vtq_chi_tiet( $pid, $goi ) {
	$g     = function ( $n ) use ( $pid ) {
		return rooty_vtq_f( $n, $pid );
	};
	$ten   = trim( (string) $g( 'rt_vtq_the_tieu_de' ) ) ?: get_the_title( $pid );
	$anh   = array_values( array_filter( (array) $g( 'rt_vtq_gallery' ) ) );
	if ( ! $anh && get_post_thumbnail_id( $pid ) ) {
		$anh = array( get_post_thumbnail_id( $pid ) );
	}
	$thumb = '';
	foreach ( $anh as $j => $id ) {
		$src    = wp_get_attachment_image_src( $id, 'full' );
		$thumb .= '<button type="button" class="rt-thumb" aria-current="' . ( 0 === $j ? 'true' : 'false' ) . '" data-full="' . esc_url( $src ? $src[0] : '' ) . '">' . rooty_vtq_anh( $id ) . '</button>';
	}
	$hl = '';
	foreach ( rooty_vtq_dong( $g( 'rt_vtq_noi_bat' ) ) as $d ) {
		$hl .= '<li>' . rooty_vtq_dam( $d ) . '</li>';
	}
	$ts = '';
	foreach ( (array) $g( 'rt_vtq_thong_so' ) as $r ) {
		$ts .= '<li><span class="rt-spec-ic" aria-hidden="true">' . esc_html( $r['icon'] ) . '</span><span><small>' . esc_html( $r['nhan'] ) . '</small><strong>' . esc_html( $r['gia_tri'] ) . '</strong></span></li>';
	}
	$gia_tu = rooty_vtq_gia_tu( $pid );
	// Vận hành & quy định chung (tab ③) — hiện trong «Chi tiết gói» của mọi gói
	$vh_chung = '';
	foreach ( array( 'rt_vtq_vh_gio' => 'Giờ hoạt động / lịch chạy', 'rt_vtq_vh_tre_em' => 'Trẻ em và đối tượng', 'rt_vtq_vh_hoan_huy' => 'Hoàn, huỷ và đổi vé' ) as $f => $nh ) {
		$noi = rooty_vtq_rich( $g( $f ) );
		if ( $noi ) {
			$vh_chung .= '<div class="rt-ops-part"><h5>' . esc_html( rooty_vtq_t( $nh ) ) . '</h5>' . $noi . '</div>';
		}
	}
	$buoc   = function ( $type, $nhan, $sau, $gia, $min, $so ) {
		$phu = rooty_vtq_tien( $gia ) . $sau;
		return '<div class="rt-qty" data-type="' . $type . '" data-price="' . (int) $gia . '" data-base="' . (int) $gia . '" data-min="' . $min . '" data-max="12">'
			. '<div class="rt-qty-info"><strong>' . esc_html( $nhan ) . '</strong><span class="rt-qty-gia" data-sau="' . esc_attr( $sau ) . '">' . esc_html( $phu ) . '</span></div>'
			. '<div class="rt-step"><button type="button" data-step="-1" aria-label="' . esc_attr( rooty_vtq_t( 'Bớt 1 {x}', array( 'x' => mb_strtolower( $nhan ) ) ) ) . '">−</button><output>' . $so . '</output><button type="button" data-step="1" aria-label="' . esc_attr( rooty_vtq_t( 'Thêm 1 {x}', array( 'x' => mb_strtolower( $nhan ) ) ) ) . '">+</button></div></div>';
	};
	$mot    = (bool) $g( 'rt_vtq_mot_gia' );
	$pt_lich = array();
	foreach ( (array) $g( 'rt_vtq_pt_lich' ) as $l ) {
		if ( is_array( $l ) && ! empty( $l['tu'] ) && is_numeric( $l['pt'] ) && 0 != $l['pt'] ) {
			$pt_lich[] = $l;
		}
	}
	// Hạn đặt trước: bật/tắt theo từng vé
	$dat_truoc = $g( 'rt_vtq_dat_bat' ) ? max( 0, (int) $g( 'rt_vtq_dat_truoc' ) ) : 0;
	$dat_gio   = $g( 'rt_vtq_dat_bat' ) ? trim( (string) $g( 'rt_vtq_dat_gio' ) ) : '';
	$n_nl   = trim( (string) $g( 'rt_vtq_nhan_nl' ) ) ?: rooty_vtq_t( 'Người lớn (từ 1,4 m)' );
	$n_te   = trim( (string) $g( 'rt_vtq_nhan_te' ) ) ?: rooty_vtq_t( 'Trẻ em (1 m – dưới 1,4 m)' );
	$n_ct   = trim( (string) $g( 'rt_vtq_nhan_ct' ) ) ?: rooty_vtq_t( 'Người cao tuổi' );
	$ghi    = trim( (string) $g( 'rt_vtq_ghi_chu_gia' ) ) ?: ( $mot ? '' : rooty_vtq_t( 'Dưới 1 m: miễn phí' ) );
	$goi_h  = '';
	foreach ( $goi as $j => $r ) {
		if ( $mot ) {
			$r['te'] = 0;
		}
		$i      = $j + 1;
		$td     = trim( (string) $r['tieu_de'] ) ?: $r['ten_goi'];
		$gia_ct = $r['ct'] ? '<span>' . esc_html( rooty_vtq_t( 'Cao tuổi: {x}', array( 'x' => rooty_vtq_tien( $r['ct'] ) ) ) ) . '</span>' : '';
		$cot    = '';
		foreach ( array( 'bao_gom' => 'Bao gồm', 'khong_bao_gom' => 'Không bao gồm', 'cach_dung' => 'Cách sử dụng vé' ) as $key => $nh ) {
			$noi = rooty_vtq_rich( $r[ $key ] );
			if ( $noi ) {
				$cot .= '<div class="rt-rich"><h4>' . esc_html( rooty_vtq_t( $nh ) ) . '</h4>' . $noi . '</div>';
			}
		}
		$rieng = rooty_vtq_rich( $r['van_hanh'] );
		if ( $vh_chung || $rieng ) {
			$cot .= '<div class="rt-pack-ops rt-rich"><h4>' . esc_html( rooty_vtq_t( 'Thông tin vận hành & quy định' ) ) . '</h4>' . $rieng . $vh_chung . '</div>';
		}
		$lich = array();
		foreach ( (array) ( $r['lich'] ?? array() ) as $l ) {
			if ( ! empty( $l['tu'] ) ) {
				$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'] ?: '9999-12-31', 'nl' => (int) $l['nl'], 'te' => $mot ? 0 : (int) $l['te'], 'ct' => (int) $l['ct'], 'ghi' => (string) $l['ghi'] );
			}
		}
		// Tăng/giảm % của cả vé: đứng sau lịch riêng của gói (lịch riêng được ưu tiên), làm tròn 1.000 đ
		foreach ( $pt_lich as $l ) {
			$tinh = function ( $gia ) use ( $l ) {
				return $gia ? (int) ( round( $gia * ( 100 + (float) $l['pt'] ) / 100 / 1000 ) * 1000 ) : 0;
			};
			$ghi_pt = ( $l['pt'] > 0 ? '+' : '' ) . rtrim( rtrim( number_format( (float) $l['pt'], 1, ',', '' ), '0' ), ',' ) . '%';
			$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'] ?: '9999-12-31', 'nl' => $tinh( $r['nl'] ), 'te' => $mot ? 0 : $tinh( $r['te'] ), 'ct' => $tinh( $r['ct'] ),
				'ghi' => trim( $l['ghi'] ) ? trim( $l['ghi'] ) . ', ' . $ghi_pt : $ghi_pt );
		}
		$thu = array_map( 'intval', array_filter( (array) ( $r['thu'] ?? array() ), 'strlen' ) );
		$goi_h .= '<article class="rt-pack" data-combo="' . esc_attr( $r['ten_goi'] ) . '"'
			. ( $lich ? " data-lich='" . esc_attr( wp_json_encode( $lich ) ) . "'" : '' )
			. ( $thu ? ' data-thu="' . esc_attr( implode( ',', $thu ) ) . '" data-thu-chu="' . esc_attr( rooty_vtq_thu_chu( $thu ) ) . '"' : '' )
			. ' aria-labelledby="pk' . $i . '-h">'
			. '<div class="rt-pack-row">'
			. '<div class="rt-pack-img">' . rooty_vtq_anh( $r['anh'] ) . '<span class="rt-pack-brand">Rooty Trip</span></div>'
			. '<div class="rt-pack-copy"><div class="rt-pack-title"><h3 id="pk' . $i . '-h">' . esc_html( $td ) . '</h3>' . ( $r['nhan'] ? '<span class="rt-pack-tag">' . esc_html( $r['nhan'] ) . '</span>' : '' ) . '</div>'
			. ( $r['mo_ta'] ? '<p class="rt-pack-sum">' . esc_html( $r['mo_ta'] ) . '</p>' : '' )
			. '<button type="button" class="rt-more" aria-expanded="false" aria-controls="pk' . $i . '-d">' . rooty_vtq_t( 'Chi tiết gói ▾' ) . '</button></div>'
			. '<div class="rt-pack-side"><p class="rt-pack-price"><strong>' . ( $r['nl'] ? rooty_vtq_tien( $r['nl'] ) : rooty_vtq_t( 'Liên hệ' ) ) . '</strong>'
			. ( $r['te'] ? '<span>' . esc_html( rooty_vtq_t( 'Trẻ em: {x}', array( 'x' => rooty_vtq_tien( $r['te'] ) ) ) ) . '</span>' : '' ) . $gia_ct . ( $ghi ? '<span class="rt-free">' . esc_html( $ghi ) . '</span>' : '' )
			. ( $lich ? '<span class="rt-lich">' . rooty_vtq_t( 'Giá thay đổi theo ngày' ) . '</span>' : '' ) . ( $thu ? '<span class="rt-lich">' . esc_html( rooty_vtq_t( 'Bán: {x}', array( 'x' => rooty_vtq_thu_chu( $thu ) ) ) ) . '</span>' : '' ) . '</p>'
			. '<button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk' . $i . '-b">' . esc_html( rooty_vtq_chu( 'chon', 'Chọn gói' ) ) . '</button></div>'
			. '</div>'
			. '<div class="rt-pack-detail" id="pk' . $i . '-d" hidden>' . $cot . '</div>'
			. '<form class="rt-book" id="pk' . $i . '-b" hidden novalidate><div class="rt-book-grid">'
			. '<div class="rt-book-card"><fieldset class="rt-dates-box"><legend><span aria-hidden="true">📅</span> ' . esc_html( rooty_vtq_chu( 'ngay', 'Ngày sử dụng vé' ) ) . '</legend><div class="rt-dates">'
			. '<input type="date" class="rt-date-input" aria-label="' . esc_attr( rooty_vtq_t( 'Chọn ngày sử dụng' ) ) . '" required>'
			. '<button type="button" class="rt-date-pill" aria-pressed="false">' . rooty_vtq_t( 'Hôm nay' ) . '</button><button type="button" class="rt-date-pill" aria-pressed="false">' . rooty_vtq_t( 'Ngày mai' ) . '</button>'
			. '</div><p class="rt-date-note" aria-live="polite">' . rooty_vtq_t( 'Chưa chọn ngày sử dụng.' ) . '</p></fieldset>'
			. '<fieldset class="rt-qty-box"><legend class="rt-sr">' . rooty_vtq_t( 'Số lượng khách' ) . '</legend>'
			. $buoc( 'adult', $n_nl, rooty_vtq_t( ' / vé' ), $r['nl'], 1, 1 )
			. ( $r['te'] ? $buoc( 'child', $n_te, rooty_vtq_t( ' / vé · dưới 1 m miễn phí' ), $r['te'], 0, 0 ) : '' )
			. ( $r['ct'] ? $buoc( 'senior', $n_ct, rooty_vtq_t( ' / vé' ), $r['ct'], 0, 0 ) : '' )
			. '</fieldset></div>'
			. '<div class="rt-book-card rt-buyer"><div class="rt-field-2">'
			. '<label><span class="rt-sr">' . rooty_vtq_t( 'Họ và tên khách đặt' ) . '</span><input type="text" name="name" placeholder="' . esc_attr( rooty_vtq_chu( 'ten', 'Họ và tên khách đặt *' ) ) . '" autocomplete="name" required></label>'
			. '<label><span class="rt-sr">' . rooty_vtq_t( 'Số điện thoại nhận vé' ) . '</span><input type="tel" name="phone" placeholder="' . esc_attr( rooty_vtq_chu( 'sdt', 'Số điện thoại / Zalo *' ) ) . '" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label></div>'
			. '<label><span class="rt-sr">' . rooty_vtq_t( 'Email nhận vé điện tử QR' ) . '</span><input type="email" name="email" placeholder="' . esc_attr( rooty_vtq_chu( 'email', 'Email nhận vé QR *' ) ) . '" autocomplete="email" required></label>'
			. '<div class="rt-total"><span>' . esc_html( rooty_vtq_chu( 'tong', 'Tổng tiền thanh toán:' ) ) . '</span><output aria-live="polite">' . rooty_vtq_tien( $r['nl'] ) . '</output></div>'
			. '<button type="submit" class="rt-btn rt-pay">' . esc_html( rooty_vtq_chu( 'tt', 'Thanh toán ngay' ) ) . '</button>'
			. '<div class="rt-human" hidden></div><p class="rt-pay-msg" role="status" aria-live="polite" hidden></p>'
			. '<div class="rt-preview" hidden><strong>' . rooty_vtq_t( 'Dữ liệu sẽ gửi:' ) . '</strong><br><code></code></div>'
			. '</div></div></form></article>';
	}
	$diem  = trim( (string) $g( 'rt_vtq_diem' ) );
	$main0 = $anh ? $anh[0] : 0;
	ob_start();
	?>
<main class="rt-ticket-v2 rt-ticket-detail" data-product-id="<?php echo (int) $pid; ?>"<?php if ( $g( 'rt_vtq_dat_bat' ) ) : ?> data-dat-truoc="<?php echo (int) $dat_truoc; ?>" data-dat-gio="<?php echo esc_attr( $dat_gio ); ?>"<?php endif; ?> data-t-chon="<?php echo esc_attr( rooty_vtq_chu( 'chon', 'Chọn gói' ) ); ?>" data-t-dang="<?php echo esc_attr( rooty_vtq_chu( 'dang', 'Đang chọn ✓' ) ); ?>">
  <div class="rt-wrap">
    <nav class="rt-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( apply_filters( 'wpml_home_url', home_url( '/' ) ) ); ?>"><?php echo esc_html( rooty_vtq_t( 'Trang chủ' ) ); ?></a> › <a href="<?php echo esc_url( rooty_vtq_link( rooty_vtq_dich( ROOTY_VTQ_TRANG ) ?: ROOTY_VTQ_TRANG ) ); ?>"><?php echo esc_html( rooty_vtq_t( 'Vé tham quan' ) ); ?></a> › <span aria-current="page"><?php echo esc_html( $ten ); ?></span></nav>
    <div class="rt-top">
      <div class="rt-left">
        <div class="rt-box rt-gallery">
          <figure class="rt-gal-main">
            <?php echo rooty_vtq_anh( $main0, ' id="rt-gal-img" fetchpriority="high"', false ); ?>
            <figcaption id="rt-gal-cap"><?php echo esc_html( rooty_vtq_alt( $main0 ) ); ?></figcaption>
            <span class="rt-gal-count">1 / <?php echo count( $anh ); ?></span>
            <button type="button" class="rt-gal-nav rt-gal-prev" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Ảnh trước' ) ); ?>">‹</button>
            <button type="button" class="rt-gal-nav rt-gal-next" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Ảnh sau' ) ); ?>">›</button>
          </figure>
          <div class="rt-thumbs" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Chọn ảnh' ) ); ?>"><?php echo $thumb; ?></div>
        </div>
        <?php if ( $hl ) : ?>
        <section class="rt-box rt-highlights" aria-labelledby="rt-hl-h">
          <h2 id="rt-hl-h"><span aria-hidden="true">✨</span> <?php echo esc_html( rooty_vtq_t( 'Điểm nổi bật trải nghiệm' ) ); ?></h2>
          <ul class="rt-hl"><?php echo $hl; ?></ul>
        </section>
        <?php endif; ?>
      </div>
      <aside class="rt-box rt-summary">
        <div class="rt-meta">
          <?php if ( $diem ) : ?><span class="rt-rating">★ <?php echo esc_html( $diem ); ?></span><?php endif; ?>
          <?php if ( $g( 'rt_vtq_diem_chu' ) ) : ?><span class="rt-muted"><?php echo esc_html( $g( 'rt_vtq_diem_chu' ) ); ?></span><span class="rt-dot" aria-hidden="true">•</span><?php endif; ?>
          <?php if ( $g( 'rt_vtq_dia_diem' ) ) : ?><span class="rt-place"><?php echo esc_html( $g( 'rt_vtq_dia_diem' ) ); ?></span><?php endif; ?>
        </div>
        <h1><?php echo esc_html( get_the_title( $pid ) ); ?></h1>
        <?php if ( $g( 'rt_vtq_tra_loi' ) ) : ?><div class="rt-answer"><?php echo rooty_vtq_rich( $g( 'rt_vtq_tra_loi' ), false ); ?></div><?php endif; ?>
        <?php if ( $ts ) : ?><ul class="rt-specs"><?php echo $ts; ?></ul><?php endif; ?>
        <div class="rt-price-cta">
          <p style="margin:0"><small><?php echo esc_html( rooty_vtq_t( 'Giá từ' ) ); ?></small><strong><?php echo esc_html( $gia_tu ? rooty_vtq_tien( $gia_tu ) : rooty_vtq_t( 'Liên hệ' ) ); ?></strong></p>
          <a class="rt-btn" href="#chon-goi"><?php echo esc_html( rooty_vtq_chu( 'dat', 'Chọn gói vé & Đặt ngay ▾' ) ); ?></a>
        </div>
      </aside>
    </div>
    <section id="chon-goi" class="rt-packs" aria-labelledby="rt-packs-h">
      <h2 id="rt-packs-h"><?php echo esc_html( rooty_vtq_t( 'Chọn gói {x}', array( 'x' => rooty_vtq_giua_cau( $ten ) ) ) ); ?></h2>
      <p><?php echo esc_html( rooty_vtq_t( 'Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.' ) ); ?></p>
      <?php echo $goi_h; ?>
      <?php if ( $g( 'rt_vtq_goi_nguon' ) ) : ?><p class="rt-src"><?php echo esc_html( $g( 'rt_vtq_goi_nguon' ) ); ?></p><?php endif; ?>
    </section>
    <?php echo rooty_vtq_faq( $g( 'rt_vtq_faq' ), rooty_vtq_t( 'Câu hỏi thường gặp về {x}', array( 'x' => rooty_vtq_giua_cau( $ten ) ) ) ); ?>
    <?php echo rooty_vtq_bai_lien_quan( array_filter( (array) $g( 'rt_vtq_bai_cd' ) ) ); ?>
  </div>
</main>
	<?php
	return ob_get_clean();
}

/* ---------- Hiển thị ---------- */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'get_field' ) || ! isset( ROOTY_VTQ_CF7[ rooty_vtq_ngu() ] ) || is_admin() ) {
		return;
	}
	$id  = get_queried_object_id();
	$thu = rooty_vtq_bat();
	if ( ! $id || ( ! $thu && ! rooty_vtq_mo( $id ) ) ) {
		return;
	}
	$goi = array();
	if ( is_page() && ROOTY_VTQ_TRANG === rooty_vtq_goc( $id ) && rooty_vtq_f( 'rt_vtq_dm_ve', $id ) ) {
		$trang = 'catalog';
	} elseif ( is_singular( 'product' ) && ( $goi = rooty_vtq_goi( $id ) ) ) {
		$trang = 'detail';
	} else {
		return;
	}
	// Link xem thử của trang chưa bật: noindex. Trang đã bật: giữ nguyên robots / schema của Rank Math.
	if ( ! rooty_vtq_mo( $id ) ) {
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	$lech = array();
	foreach ( $goi as $r ) {
		if ( ! $r['khop'] ) {
			$lech[] = 'Gói «' . $r['ten_goi'] . '» không khớp tên gói nào trong «Loại gói dịch vụ» của sản phẩm';
		}
	}
	get_header();
	if ( $lech && current_user_can( 'edit_products' ) ) {
		echo '<div style="background:#fff4c2;border:1px solid #e0b400;padding:10px 16px;font-size:14px">Chỉ quản trị thấy · ' . esc_html( implode( ' · ', $lech ) ) . '</div>';
	}
	if ( 'catalog' === $trang ) {
		echo rooty_vtq_danh_muc( $id );
	} else {
		echo rooty_vtq_chi_tiet( $id, $goi );
		?>
<div class="rt-theme-bridge" hidden>
	<input type="hidden" class="m-product-id-default" value="<?php echo (int) $id; ?>">
	<div class="m-tour-class" data-no-price="<?php echo esc_attr( rooty_vtq_t( 'Liên hệ' ) ); ?>" data-currency="đ" data-purchased="">
		<input type="text" class="m-date-start" value="">
		<input type="number" class="m-quantity-people" value="1">
		<input type="number" class="m-quantity-child" value="0">
		<span class="price-main-combo" data-price_total=""></span>
		<div class="spc-item active"><p class="text m-tour" data-price="" data-price-child="" data-price-surcharge="" data-note-type="" data-price-old=""></p></div>
		<a href="javascript:;" class="m-contact-product" data-action="checkout" data-submit-button="<?php echo esc_attr( rooty_vtq_t( 'Xác nhận thông tin' ) ); ?>"></a>
	</div>
</div>
		<?php
		$popup = <<<'RTVTQ'
<div class="popup m-buy-product-popup" data-product-type="ticket">
    <div class="container">
        <div class="popup-con">
            <div class="popup-wr">
                <div class="popup-w">
                    <div class="tour-wrapper">
                        <h2 class="t-title-four mb-24" data-aos="fade-down-cus">
                            Nhập thông tin để hoàn tất đặt tour                        </h2>

                        <div class="dnor side">
                            <div class="dnor-item side-nine">
                                <div class="tour-form">

{{CF7}}
                                </div>
                            </div>

                            <div class="dnor-item side-three">
                                <div class="side-fixed">
                                    <div class="side-fixed-wrap">
                                        <div class="sidebar">
                                            <div class="sidebar-block" data-aos="flip-right">
                                                <div class="sidebar-wrap sidebar-shadown">
                                                    <div class="all">
                                                        <h3 class="t-title-four mb-16 f-mid voucher-title">
                                                            Thông tin đặt tour                                                        </h3>

                                                        <div class="all-block">
                                                            <div class="cmini-item">
                                                                <div class="cmini-img">
                                                                    {{THUMB}}
                                                                </div>
                                                                <div class="cmini-content">
                                                                    <h3 class="cmini-name">{{TITLE}}</h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="all-block">
                                                            <div class="all-fl mb-8s quantity-people">
                                                                <p class="t14">
                                                                    Người lớn                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-people"></p>
                                                            </div>

                                                            <div class="all-fl mb-8s m-quantity-child-1" style="display:none;">
                                                                <p class="t14">
                                                                    Trẻ em                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-child"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block m-surcharge-hotel" style="display:none;">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Tổng phụ thu                                                                </p>
                                                                <p class="t14 fw-7 price-sub surcharge-price-main"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block date-hotel">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Ngày khởi hành                                                                </p>
                                                                <p class="t14 fw-7 m-start-date"></p>
                                                            </div>
                                                        </div>

                                                                                                                    <div class="all-block type-combo" style="display:none;">
                                                                <div class="all-fl mb-8s">
                                                                    <p class="t14">
                                                                        Loại tour                                                                    </p>
                                                                    <p class="t14 fw-7 m-type-combo"></p>
                                                                </div>
                                                            </div>

                                                        <div class="all-block total-order">
                                                            <p class="all-title fw-7 mb-8">
                                                                Tổng tiền                                                            </p>
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14 all-price price m-total-price"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="side-close">
                                        <i class="fas fa-times close icon"></i>
                                    </div>
                                </div>

                                <div class="side-open">
                                    <div class="side-open-wrap">
                                        <i class="fas fa-angle-left icon"></i>
                                    </div>
                                </div>

                                <div class="side-overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="popup-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
    </div>
</div>
RTVTQ;
		// Chữ cố định của popup → theo ngôn ngữ
		$chu_popup = array();
		foreach ( array( 'Nhập thông tin để hoàn tất đặt tour', 'Thông tin đặt tour', 'Người lớn', 'Trẻ em', 'Tổng phụ thu', 'Ngày khởi hành', 'Loại tour', 'Tổng tiền' ) as $c ) {
			$chu_popup[ '>' . $c . '<' ] = '>' . esc_html( rooty_vtq_t( $c ) ) . '<';
		}
		$popup = strtr( preg_replace( '/>\s+([^<>]*?)\s+</u', '>$1<', $popup ), $chu_popup );
		echo strtr( $popup, array(
			'{{CF7}}'   => do_shortcode( '[contact-form-7 id="' . (int) ( ROOTY_VTQ_CF7[ rooty_vtq_ngu() ] ?? 66867 ) . '"]' ),
			'{{TITLE}}' => esc_html( get_the_title( $id ) ),
			'{{THUMB}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
		) );
	}
	?>
<style id="rt-ticket-css">
<?php echo <<<'RTVTQ'
/* Rooty Trip · Hệ thống trang Vé tham quan (bản local 12/2026)
   Mọi quy tắc đều bọc trong .rt-ticket-catalog hoặc .rt-ticket-detail
   để không đụng header, footer, menu của theme monatheme. */

.rt-ticket-catalog,
.rt-ticket-detail {
  --rt-dk: #1e6b5d;
  --rt-dk-2: #164f45;
  --rt-soft: #e9f3f0;
  --rt-tint: #f5faf8;
  --rt-o: #ff6600;   /* cam chủ đạo rootytrip.com (--o) */
  --rt-o-2: #e65c00;
  --rt-ink: #17201d;
  --rt-muted: #5d6b66;
  --rt-line: #dfe6e3;
  --rt-bg: #f7f9f8;
  --rt-r: 14px;
  --rt-shadow: 0 2px 10px rgba(23, 32, 29, .06);
  --rt-shadow-2: 0 10px 28px rgba(23, 32, 29, .10);
  color: var(--rt-ink);
  background: var(--rt-bg);
  font-size: 15px;
  line-height: 1.6;
  padding-bottom: 48px;
}

.rt-ticket-catalog *,
.rt-ticket-detail * { box-sizing: border-box; }

.rt-ticket-catalog img,
.rt-ticket-detail img { display: block; max-width: 100%; }

.rt-ticket-catalog button,
.rt-ticket-detail button,
.rt-ticket-catalog input,
.rt-ticket-detail input,
.rt-ticket-catalog select { font: inherit; color: inherit; }

.rt-ticket-catalog button,
.rt-ticket-detail button { cursor: pointer; }

.rt-ticket-catalog .rt-wrap,
.rt-ticket-detail .rt-wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; }

.rt-ticket-catalog .rt-crumb,
.rt-ticket-detail .rt-crumb { font-size: 13px; color: var(--rt-muted); padding: 14px 0 6px; }

.rt-ticket-catalog .rt-crumb a,
.rt-ticket-detail .rt-crumb a { color: inherit; text-decoration: none; }

.rt-ticket-catalog .rt-crumb a:hover,
.rt-ticket-detail .rt-crumb a:hover { color: var(--rt-dk); }

.rt-ticket-catalog .rt-check,
.rt-ticket-detail .rt-check { background: #fff4c2; padding: 0 4px; border-radius: 4px; font-size: .9em; }

/* ============ TRANG DANH MỤC ============ */

/* Banner nền xanh có ảnh */
.rt-ticket-catalog .rt-hero {
  position: relative; overflow: hidden; color: #fff;
  background: #065749; padding: 8px 0 64px;
}

.rt-ticket-catalog .rt-hero-bg {
  position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
  opacity: 0; transition: opacity .9s ease;
}

.rt-ticket-catalog .rt-hero-bg.is-on { opacity: 1; }

/* Chấm chuyển ảnh banner (khi có nhiều ảnh) */
.rt-ticket-catalog .rt-hero-dots {
  position: absolute; z-index: 2; right: 16px; bottom: 14px; display: flex; gap: 8px;
}

.rt-ticket-catalog .rt-hero-dot {
  width: 10px; height: 10px; padding: 0; border-radius: 50%; border: 1.5px solid #fff;
  background: rgba(255, 255, 255, .35); cursor: pointer;
}

.rt-ticket-catalog .rt-hero-dot[aria-current="true"] { background: #fff; width: 24px; border-radius: 999px; }

@media (prefers-reduced-motion: reduce) { .rt-ticket-catalog .rt-hero-bg { transition: none; } }

.rt-ticket-catalog .rt-hero::after {
  content: ""; position: absolute; inset: 0;
  background: linear-gradient(100deg, rgba(6, 60, 50, .94) 0%, rgba(6, 87, 73, .82) 50%, rgba(41, 150, 131, .45) 100%);
}

.rt-ticket-catalog .rt-hero-in { position: relative; z-index: 1; }

.rt-ticket-catalog .rt-hero .rt-crumb { color: rgba(255, 255, 255, .85); }

.rt-ticket-catalog .rt-hero .rt-crumb a:hover { color: #fff; }

.rt-ticket-catalog .rt-hero h1 {
  font-size: clamp(26px, 3.4vw, 36px); line-height: 1.2; color: #fff; margin: 6px 0 12px;
}

.rt-ticket-catalog .rt-lead { max-width: 760px; color: rgba(255, 255, 255, .93); margin: 0; font-size: 15px; }

.rt-ticket-catalog .rt-filter {
  margin-top: -40px;
  position: sticky;
  top: 0;
  z-index: 5;
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) auto minmax(0, .8fr);
  gap: 10px;
  align-items: center;
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  box-shadow: var(--rt-shadow);
  padding: 12px;
  margin-bottom: 14px;
}

.rt-ticket-catalog .rt-search { position: relative; }

.rt-ticket-catalog .rt-search input,
.rt-ticket-catalog .rt-sort {
  width: 100%;
  min-height: 44px;
  border: 1px solid var(--rt-line);
  border-radius: 10px;
  background: var(--rt-bg);
  padding: 0 12px;
}

.rt-ticket-catalog .rt-search input { padding-left: 38px; }

.rt-ticket-catalog .rt-search svg {
  position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
  width: 18px; height: 18px; color: var(--rt-muted);
}

.rt-ticket-catalog .rt-search input:focus,
.rt-ticket-catalog .rt-sort:focus { outline: 2px solid var(--rt-dk); outline-offset: 1px; background: #fff; }

.rt-ticket-catalog .rt-chips { display: flex; gap: 6px; flex-wrap: wrap; }

.rt-ticket-catalog .rt-chip {
  min-height: 40px;
  padding: 0 14px;
  border-radius: 999px;
  border: 1px solid var(--rt-line);
  background: #fff;
  font-size: 14px;
  font-weight: 600;
  white-space: nowrap;
}

.rt-ticket-catalog .rt-chip[aria-pressed="true"] { background: var(--rt-dk); border-color: var(--rt-dk); color: #fff; }

.rt-ticket-catalog .rt-count { font-size: 13px; color: var(--rt-muted); margin: 0 0 12px; }

.rt-ticket-catalog .rt-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  list-style: none;
  padding: 0;
  margin: 0 0 40px;
}

.rt-ticket-catalog .rt-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  overflow: hidden;
  box-shadow: var(--rt-shadow);
  color: inherit;
  text-decoration: none;
  transition: transform .2s ease, box-shadow .2s ease;
}

.rt-ticket-catalog .rt-card:hover { transform: translateY(-3px); box-shadow: var(--rt-shadow-2); }

.rt-ticket-catalog .rt-card-img { position: relative; aspect-ratio: 16 / 10; background: var(--rt-soft); overflow: hidden; }

.rt-ticket-catalog .rt-card-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-catalog .rt-badge {
  position: absolute; left: 10px; top: 10px;
  background: rgba(23, 32, 29, .78); color: #fff;
  font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
}

.rt-ticket-catalog .rt-card-body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }

.rt-ticket-catalog .rt-card-body h2 { font-size: 18px; font-weight: 800; line-height: 1.3; margin: 0 0 6px; }

.rt-ticket-catalog .rt-tags { display: flex; flex-wrap: wrap; gap: 4px; margin: 0 0 8px; }

.rt-ticket-catalog .rt-tag {
  background: #c6efa8; color: #1f4d12; font-size: 13px; font-weight: 600;
  padding: 2px 7px; border-radius: 4px; line-height: 1.4;
}

.rt-ticket-catalog .rt-sr,
.rt-ticket-detail .rt-sr {
  position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap;
}

.rt-ticket-catalog .rt-hot {
  position: absolute; right: 10px; top: 10px;
  background: #f5a00b; color: #fff; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 999px;
}

.rt-ticket-catalog .rt-cat { margin: 0 0 4px; font-size: 13px; font-weight: 700; color: #3c4844; }

.rt-ticket-catalog .rt-perk { margin: 0; font-size: 14px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-card-foot {
  display: flex; align-items: flex-end; justify-content: space-between; gap: 10px;
  padding: 12px 16px 14px; border-top: 1px solid #eef2f0; background: #fbfcfb;
}

.rt-ticket-catalog .rt-from { margin: 0; }

.rt-ticket-catalog .rt-from small { display: block; font-size: 13px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-from strong { font-size: 24px; font-weight: 800; color: var(--rt-o); line-height: 1.2; }

.rt-ticket-catalog .rt-card-cta {
  padding: 9px 15px; border-radius: 10px; background: #fff; color: var(--rt-dk-2);
  border: 1px solid var(--rt-dk-2); font-weight: 700; font-size: 14px; white-space: nowrap;
  transition: background .2s, color .2s;
}

.rt-ticket-catalog .rt-card:hover .rt-card-cta,
.rt-ticket-catalog .rt-card:focus-visible .rt-card-cta { background: var(--rt-dk-2); color: #fff; }

.rt-ticket-catalog .rt-empty { padding: 24px; text-align: center; background: #fff; border-radius: var(--rt-r); border: 1px dashed var(--rt-line); }

.rt-ticket-catalog .rt-seo,
.rt-ticket-catalog .rt-faq,
.rt-ticket-detail .rt-faq {
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  box-shadow: var(--rt-shadow);
  padding: 22px 24px;
  margin-bottom: 22px;
}

.rt-ticket-catalog .rt-seo h2,
.rt-ticket-catalog .rt-faq h2,
.rt-ticket-detail .rt-faq h2 { font-size: 21px; line-height: 1.3; margin: 0 0 12px; }

.rt-ticket-catalog .rt-seo h3 { font-size: 17px; margin: 18px 0 6px; }

.rt-ticket-catalog .rt-seo p { margin: 0 0 10px; color: #34413c; }

.rt-ticket-catalog .rt-seo table { width: 100%; border-collapse: collapse; font-size: 14px; margin: 6px 0 10px; }

.rt-ticket-catalog .rt-seo th,
.rt-ticket-catalog .rt-seo td { border: 1px solid var(--rt-line); padding: 8px 10px; text-align: left; vertical-align: top; }

.rt-ticket-catalog .rt-seo th { background: var(--rt-tint); }

.rt-ticket-catalog .rt-table-scroll { overflow-x: auto; }

.rt-ticket-catalog .rt-src,
.rt-ticket-detail .rt-src { font-size: 12.5px; color: var(--rt-muted); }

/* Accordion dùng <details> cho FAQ và khối vận hành */
.rt-ticket-catalog .rt-acc,
.rt-ticket-detail .rt-acc { border: 1px solid var(--rt-line); border-radius: 12px; margin-bottom: 10px; background: var(--rt-bg); overflow: hidden; }

.rt-ticket-catalog .rt-acc summary,
.rt-ticket-detail .rt-acc summary {
  list-style: none; cursor: pointer; padding: 13px 44px 13px 16px; position: relative;
  font-weight: 700; color: var(--rt-ink);
}

.rt-ticket-catalog .rt-acc summary::-webkit-details-marker,
.rt-ticket-detail .rt-acc summary::-webkit-details-marker { display: none; }

.rt-ticket-catalog .rt-acc summary::after,
.rt-ticket-detail .rt-acc summary::after {
  content: ""; position: absolute; right: 18px; top: 50%; width: 9px; height: 9px;
  border-right: 2px solid currentColor; border-bottom: 2px solid currentColor;
  transform: translateY(-70%) rotate(45deg); transition: transform .2s;
}

.rt-ticket-catalog .rt-acc[open] summary::after,
.rt-ticket-detail .rt-acc[open] summary::after { transform: translateY(-30%) rotate(-135deg); }

.rt-ticket-catalog .rt-acc summary h3,
.rt-ticket-detail .rt-acc summary h3 { display: inline; font-size: 15.5px; margin: 0; }

.rt-ticket-catalog .rt-acc-body,
.rt-ticket-detail .rt-acc-body { padding: 12px 16px 14px; background: #fff; border-top: 1px solid var(--rt-line); font-size: 14.5px; }

.rt-ticket-catalog .rt-acc-body p,
.rt-ticket-detail .rt-acc-body p { margin: 0 0 8px; }

.rt-ticket-catalog .rt-acc-body ul,
.rt-ticket-detail .rt-acc-body ul { margin: 0 0 8px; padding-left: 20px; }

.rt-ticket-catalog .rt-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 22px; }

.rt-ticket-catalog .rt-trust-card {
  display: flex; gap: 12px; align-items: flex-start;
  background: #fff; border: 1px solid var(--rt-line); border-radius: var(--rt-r); padding: 18px;
}

.rt-ticket-catalog .rt-trust-ic {
  flex: 0 0 42px; height: 42px; border-radius: 11px; background: var(--rt-soft); color: var(--rt-dk);
  display: grid; place-items: center;
}

.rt-ticket-catalog .rt-trust-ic svg { width: 22px; height: 22px; }

.rt-ticket-catalog .rt-trust-card h3 { font-size: 15.5px; margin: 0 0 4px; }

.rt-ticket-catalog .rt-trust-card p { margin: 0; font-size: 13.5px; color: var(--rt-muted); }

/* ============ TRANG CHI TIẾT VÉ ============ */

.rt-ticket-detail .rt-top { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 24px; align-items: start; margin-top: 6px; }

.rt-ticket-detail .rt-box { background: #fff; border: 1px solid var(--rt-line); border-radius: var(--rt-r); box-shadow: var(--rt-shadow); padding: 16px; }

.rt-ticket-detail .rt-gal-main { position: relative; aspect-ratio: 16 / 10; border-radius: 11px; overflow: hidden; background: var(--rt-soft); margin: 0; }

.rt-ticket-detail .rt-gal-main img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-gal-main figcaption {
  position: absolute; left: 0; right: 0; bottom: 0; padding: 18px 12px 8px;
  font-size: 13px; color: #fff; background: linear-gradient(transparent, rgba(0,0,0,.55));
}

.rt-ticket-detail .rt-gal-count {
  position: absolute; right: 10px; top: 10px; background: rgba(23,32,29,.75); color: #fff;
  font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
}

.rt-ticket-detail .rt-gal-nav {
  position: absolute; top: 50%; transform: translateY(-50%); width: 38px; height: 38px;
  border-radius: 50%; border: 0; background: rgba(255,255,255,.88); font-size: 20px; line-height: 1;
}

.rt-ticket-detail .rt-gal-main img { cursor: zoom-in; }

.rt-ticket-detail .rt-pack-img img { cursor: zoom-in; }

.rt-ticket-detail .rt-pack-row { cursor: pointer; }

/* Xem ảnh toàn màn hình */
.rt-ticket-detail .rt-lightbox {
  width: 100vw; height: 100vh; max-width: none; max-height: none; margin: 0; padding: 0; border: 0;
  background: rgba(8, 14, 12, .94); color: #fff;
}

.rt-ticket-detail .rt-lightbox[open] { display: grid; place-items: center; }

.rt-ticket-detail .rt-lightbox::backdrop { background: rgba(0, 0, 0, .6); }

.rt-ticket-detail .rt-lightbox figure { margin: 0; max-width: calc(100vw - 120px); text-align: center; }

.rt-ticket-detail .rt-lightbox img { max-width: 100%; max-height: calc(100vh - 90px); object-fit: contain; border-radius: 8px; margin: 0 auto; }

.rt-ticket-detail .rt-lightbox figcaption { margin-top: 10px; font-size: 14px; opacity: .9; }

.rt-ticket-detail .rt-lb-close,
.rt-ticket-detail .rt-lb-nav {
  position: fixed; border: 0; border-radius: 50%; width: 46px; height: 46px;
  background: rgba(255, 255, 255, .16); color: #fff; font-size: 28px; line-height: 1;
}

.rt-ticket-detail .rt-lb-close { top: 14px; right: 14px; }

.rt-ticket-detail .rt-lb-prev { left: 14px; top: 50%; transform: translateY(-50%); }

.rt-ticket-detail .rt-lb-next { right: 14px; top: 50%; transform: translateY(-50%); }

.rt-ticket-detail .rt-lb-close:hover,
.rt-ticket-detail .rt-lb-nav:hover { background: rgba(255, 255, 255, .3); }

.rt-ticket-detail .rt-lightbox.is-single .rt-lb-nav { display: none; }

.rt-ticket-detail .rt-gal-prev { left: 10px; }
.rt-ticket-detail .rt-gal-next { right: 10px; }

.rt-ticket-detail .rt-thumbs { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 8px; margin-top: 10px; }

.rt-ticket-detail .rt-thumb {
  aspect-ratio: 4 / 3; padding: 0; border: 2px solid transparent; border-radius: 8px; overflow: hidden;
  background: var(--rt-soft); opacity: .7;
}

.rt-ticket-detail .rt-thumb img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-thumb[aria-current="true"],
.rt-ticket-detail .rt-thumb:hover { border-color: var(--rt-dk); opacity: 1; }

.rt-ticket-detail .rt-summary { position: sticky; top: 16px; }

.rt-ticket-detail .rt-left { display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; min-width: 0; }

.rt-ticket-detail .rt-highlights h2 { font-size: 18px; margin: 0 0 12px; }

.rt-ticket-detail .rt-hl { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; font-size: 14.5px; color: #34413c; }

.rt-ticket-detail .rt-hl li { padding-left: 24px; position: relative; }

.rt-ticket-detail .rt-hl li::before { content: "✓"; position: absolute; left: 2px; color: #10b981; font-weight: 800; }

.rt-ticket-detail .rt-hl strong { font-weight: 700; color: var(--rt-ink); }

.rt-ticket-detail .rt-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; align-items: center; font-size: 13px; margin-bottom: 8px; }

.rt-ticket-detail .rt-rating { background: #fef3c7; color: #b45309; font-weight: 800; padding: 3px 9px; border-radius: 6px; }

.rt-ticket-detail .rt-muted { color: var(--rt-muted); font-weight: 600; }

.rt-ticket-detail .rt-dot { color: var(--rt-muted); }

.rt-ticket-detail .rt-place { color: var(--rt-dk); font-weight: 700; }

.rt-ticket-detail h1 { font-size: clamp(22px, 2.6vw, 27px); line-height: 1.3; margin: 0 0 10px; }

.rt-ticket-detail .rt-answer { margin: 0 0 14px; color: #34413c; }

.rt-ticket-detail .rt-answer p { margin: 0 0 8px; }

.rt-ticket-detail .rt-answer p:last-child { margin-bottom: 0; }

.rt-ticket-detail .rt-specs { list-style: none; margin: 0 0 16px; padding: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

.rt-ticket-detail .rt-specs li {
  display: flex; gap: 10px; align-items: flex-start;
  background: var(--rt-bg); border: 1px solid #eef2f0; border-radius: 10px; padding: 10px 12px;
}

.rt-ticket-detail .rt-spec-ic { font-size: 18px; line-height: 1.2; }

.rt-ticket-detail .rt-specs small { display: block; font-size: 12px; color: var(--rt-muted); }

.rt-ticket-detail .rt-specs strong { display: block; font-size: 13.5px; line-height: 1.4; }

.rt-ticket-detail .rt-price-cta {
  display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
  background: var(--rt-tint); border: 1px solid #cfe2dc; border-radius: 12px; padding: 14px;
}

.rt-ticket-detail .rt-price-cta small { display: block; font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-price-cta strong { font-size: 25px; color: var(--rt-o); line-height: 1.2; }

.rt-ticket-detail .rt-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  min-height: 46px; padding: 0 18px; border-radius: 11px; border: 0;
  background: var(--rt-o); color: #fff; font-weight: 800; text-decoration: none;
}

.rt-ticket-detail .rt-btn:hover { background: var(--rt-o-2); }

.rt-ticket-detail .rt-btn[disabled] { background: #b9c2bf; cursor: not-allowed; }

/* Bảng gói */
.rt-ticket-detail .rt-packs { scroll-margin-top: 16px; margin: 6px 0 22px; }

.rt-ticket-detail .rt-packs > h2 { font-size: 22px; margin: 0 0 4px; }

.rt-ticket-detail .rt-packs > p { margin: 0 0 14px; color: var(--rt-muted); font-size: 14px; }

.rt-ticket-detail .rt-pack {
  background: #fff; border: 1.5px solid var(--rt-line); border-radius: var(--rt-r);
  margin-bottom: 14px; overflow: hidden; transition: border-color .2s, box-shadow .2s;
}

.rt-ticket-detail .rt-pack.is-active { border-color: var(--rt-dk); box-shadow: 0 8px 22px rgba(30,107,93,.10); }

.rt-ticket-detail .rt-pack-row { display: grid; grid-template-columns: 150px minmax(0, 1fr) auto; gap: 18px; padding: 18px 20px; align-items: center; }

.rt-ticket-detail .rt-pack-img { position: relative; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; background: var(--rt-soft); }

.rt-ticket-detail .rt-pack-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-pack-brand {
  position: absolute; left: 7px; top: 7px; background: rgba(23, 32, 29, .75); color: #fff;
  font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px;
}

.rt-ticket-detail .rt-pack-title { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; margin-bottom: 6px; }

.rt-ticket-detail .rt-pack h3 { font-size: 17px; line-height: 1.35; margin: 0; }

.rt-ticket-detail .rt-pack-tag { font-size: 12px; font-weight: 700; color: var(--rt-o-2); background: #fff4e8; border: 1px solid #ffe0c2; border-radius: 6px; padding: 2px 8px; }

.rt-ticket-detail .rt-pack-sum { margin: 0 0 8px; font-size: 14px; color: #475451; }

.rt-ticket-detail .rt-more { border: 0; background: none; padding: 2px 0; color: var(--rt-ink); font-weight: 700; font-size: 14px; }

.rt-ticket-detail .rt-pack-side { display: flex; align-items: center; gap: 18px; }

.rt-ticket-detail .rt-pack-price { margin: 0; text-align: right; }

.rt-ticket-detail .rt-pack-price strong { display: block; font-size: 21px; color: var(--rt-dk-2); line-height: 1.2; }

.rt-ticket-detail .rt-pack-price span { display: block; font-size: 12.5px; color: var(--rt-muted); margin-top: 2px; }

.rt-ticket-detail .rt-pack-price .rt-free { color: var(--rt-ink); font-weight: 600; }

.rt-ticket-detail .rt-choose {
  min-height: 44px; padding: 0 22px; white-space: nowrap; border-radius: 10px; border: 1.5px solid var(--rt-dk);
  background: var(--rt-soft); color: var(--rt-dk); font-weight: 800;
}

.rt-ticket-detail .rt-pack.is-active .rt-choose,
.rt-ticket-detail .rt-choose:hover { background: var(--rt-dk); color: #fff; }

.rt-ticket-detail .rt-pack-detail {
  display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px;
  margin: 0 16px 16px; padding: 14px; background: var(--rt-bg); border: 1px solid var(--rt-line); border-radius: 12px; font-size: 14px;
}

.rt-ticket-detail .rt-pack-detail[hidden] { display: none; }

.rt-ticket-detail .rt-pack-detail h4 { font-size: 14px; margin: 0 0 6px; }

.rt-ticket-detail .rt-pack-detail ul { margin: 0; padding-left: 18px; color: #3c4844; }

.rt-ticket-detail .rt-pack-detail li { margin-bottom: 4px; }

.rt-ticket-detail .rt-pack-ops { grid-column: 1 / -1; background: #fff; border: 1px solid #cfe2dc; border-radius: 10px; padding: 12px 14px; }

.rt-ticket-detail .rt-pack-ops strong { color: var(--rt-ink); }

/* Chữ từ ô soạn thảo trong «Chi tiết gói» */
.rt-ticket-detail .rt-rich p { margin: 0 0 6px; color: #3c4844; }

.rt-ticket-detail .rt-rich ol { margin: 0 0 6px; padding-left: 20px; color: #3c4844; }

.rt-ticket-detail .rt-rich a { color: var(--rt-dk); text-decoration: underline; }

.rt-ticket-detail .rt-ops-part { margin-top: 10px; }

.rt-ticket-detail .rt-ops-part h5 { font-size: 13.5px; margin: 0 0 4px; color: var(--rt-dk-2); }

/* Cẩm nang «Cùng đọc» dưới trang vé */
.rt-ticket-detail .rt-related { margin: 6px 0 22px; }

.rt-ticket-detail .rt-related h2 { font-size: 21px; margin: 0 0 12px; }

.rt-ticket-detail .rt-related ul { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }

.rt-ticket-detail .rt-rel-card { display: block; height: 100%; background: #fff; border: 1px solid var(--rt-line); border-radius: var(--rt-r); overflow: hidden; color: inherit; text-decoration: none; box-shadow: var(--rt-shadow); }

.rt-ticket-detail .rt-rel-card:hover { box-shadow: var(--rt-shadow-2); }

.rt-ticket-detail .rt-rel-img { display: block; aspect-ratio: 16 / 10; background: var(--rt-soft); overflow: hidden; }

.rt-ticket-detail .rt-rel-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-rel-title { display: block; padding: 12px 14px; font-weight: 700; line-height: 1.4; }

/* Ô đặt vé trong gói */
.rt-ticket-detail .rt-book { border-top: 1px solid #d5e5df; background: var(--rt-tint); padding: 20px; margin: 0; }

.rt-ticket-detail .rt-book[hidden] { display: none; }

.rt-ticket-detail .rt-book-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: 20px; align-items: start; }

.rt-ticket-detail .rt-book-card { background: #fff; border: 1px solid #dce7e3; border-radius: 12px; padding: 16px; min-width: 0; }

.rt-ticket-detail .rt-book fieldset { border: 0; padding: 0; margin: 0; min-width: 0; }

.rt-ticket-detail .rt-dates-box { padding-bottom: 12px !important; border-bottom: 1px solid #eef2f0 !important; }

.rt-ticket-detail .rt-book legend { font-weight: 800; font-size: 14.5px; padding: 0; margin-bottom: 10px; }

.rt-ticket-detail .rt-dates { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }

.rt-ticket-detail .rt-date-input {
  min-height: 40px; padding: 0 10px; border-radius: 10px; border: 1.5px solid var(--rt-line); background: #fff; font-weight: 700;
}

.rt-ticket-detail .rt-date-input.is-on { border-color: var(--rt-dk-2); }

.rt-ticket-detail .rt-date-pill {
  min-height: 40px; padding: 0 16px; border-radius: 999px; border: 1px solid var(--rt-line); background: #eef2f6; font-weight: 700; font-size: 14px; white-space: nowrap;
}

.rt-ticket-detail .rt-date-pill[hidden] { display: none; }

.rt-ticket-detail .rt-date-pill[aria-pressed="true"] { background: var(--rt-dk-2); border-color: var(--rt-dk-2); color: #fff; }

.rt-ticket-detail .rt-date-note { font-size: 13px; color: var(--rt-muted); margin: 8px 0 0; }

.rt-ticket-detail .rt-date-note.is-err { color: #b42318; font-weight: 700; }

.rt-ticket-detail .rt-pack-price .rt-lich { color: var(--rt-dk-2); font-weight: 700; font-size: 12.5px; }

.rt-ticket-detail .rt-qty { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 0; border-bottom: 1px solid #eef2f0; }

.rt-ticket-detail .rt-qty:last-of-type { border-bottom: 0; padding-bottom: 0; }

.rt-ticket-detail .rt-qty-info strong { display: block; font-size: 14.5px; }

.rt-ticket-detail .rt-qty-info span { font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-step { display: flex; align-items: center; gap: 12px; }

.rt-ticket-detail .rt-step button {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid #c8d3cf; background: #fff; font-size: 18px; font-weight: 700; line-height: 1;
}

.rt-ticket-detail .rt-step button:hover:not([disabled]) { border-color: var(--rt-dk); color: var(--rt-dk); background: var(--rt-soft); }

.rt-ticket-detail .rt-step button[disabled] { opacity: .35; cursor: not-allowed; }

.rt-ticket-detail .rt-step output { min-width: 22px; text-align: center; font-weight: 800; font-size: 16px; }

.rt-ticket-detail .rt-buyer { display: grid; gap: 12px; }

.rt-ticket-detail .rt-field-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 12px; }

.rt-ticket-detail .rt-buyer input {
  width: 100%; min-height: 44px; padding: 0 12px; border: 1px solid var(--rt-line); border-radius: 10px; background: #fff;
}

.rt-ticket-detail .rt-buyer input:focus { outline: 2px solid var(--rt-dk); outline-offset: 0; border-color: var(--rt-dk); }

.rt-ticket-detail .rt-total { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin: 2px 0 0; padding-top: 12px; border-top: 1px dashed #c8d3cf; }

.rt-ticket-detail .rt-total span { color: var(--rt-muted); font-weight: 600; font-size: 14px; }

.rt-ticket-detail .rt-total output { font-size: 24px; font-weight: 800; color: var(--rt-o); }

.rt-ticket-detail .rt-pay { width: 100%; min-height: 52px; font-size: 15px; white-space: normal; line-height: 1.3; box-shadow: 0 4px 14px rgba(255, 102, 0, .28); }

.rt-ticket-detail .rt-pay-msg { margin: 8px 0 0; font-size: 13.5px; color: var(--rt-dk); font-weight: 600; text-align: center; }

.rt-ticket-detail .rt-pay-msg[hidden], .rt-ticket-detail .rt-human[hidden] { display: none; }

.rt-ticket-detail .rt-human { margin-top: 10px; display: flex; justify-content: center; }

.rt-ticket-detail .rt-preview { margin-top: 10px; background: #fff; border: 1px dashed var(--rt-dk); border-radius: 10px; padding: 10px 12px; font-size: 13px; }

.rt-ticket-detail .rt-preview[hidden] { display: none; }

.rt-ticket-detail .rt-preview code { word-break: break-all; }

/* Theme monatheme đặt h1–h6 và strong về độ đậm 400 → ép lại trong khung vé */
.rt-ticket-catalog h1, .rt-ticket-catalog h2, .rt-ticket-catalog h3, .rt-ticket-catalog h4, .rt-ticket-catalog h5,
.rt-ticket-detail h1, .rt-ticket-detail h2, .rt-ticket-detail h3, .rt-ticket-detail h4, .rt-ticket-detail h5 { font-weight: 800 !important; }

.rt-ticket-catalog strong, .rt-ticket-catalog b,
.rt-ticket-detail strong, .rt-ticket-detail b { font-weight: 700 !important; }

.rt-ticket-detail .rt-price-cta strong,
.rt-ticket-detail .rt-pack-price strong,
.rt-ticket-catalog .rt-from strong { font-weight: 800 !important; }

/* ============ MÀN HÌNH NHỎ ============ */

@media (max-width: 1024px) {
  .rt-ticket-catalog .rt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .rt-ticket-catalog .rt-filter { grid-template-columns: minmax(0, 1fr) minmax(0, .6fr); }
  .rt-ticket-catalog .rt-chips { grid-column: 1 / -1; order: 3; }
  .rt-ticket-detail .rt-top { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-detail .rt-summary { position: static; }
}

@media (max-width: 680px) {
  .rt-ticket-detail .rt-related ul { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-catalog .rt-grid,
  .rt-ticket-catalog .rt-trust { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-catalog .rt-filter { position: relative; grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-catalog .rt-chips { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 2px; }
  .rt-ticket-catalog .rt-hero { padding-bottom: 56px; }
  .rt-ticket-catalog .rt-lead { font-size: 14px; }
  .rt-ticket-catalog .rt-seo,
  .rt-ticket-catalog .rt-faq,
  .rt-ticket-detail .rt-faq { padding: 16px; }
  .rt-ticket-detail .rt-thumbs { grid-template-columns: repeat(7, 64px); overflow-x: auto; }
  .rt-ticket-detail .rt-lightbox figure { max-width: 100vw; }
  .rt-ticket-detail .rt-lb-prev,
  .rt-ticket-detail .rt-lb-next { top: auto; bottom: 14px; transform: none; }
  .rt-ticket-detail .rt-pack-row { grid-template-columns: 96px minmax(0, 1fr); gap: 12px; padding: 12px; }
  .rt-ticket-detail .rt-pack-side { grid-column: 1 / -1; justify-content: space-between; }
  .rt-ticket-detail .rt-pack-price { text-align: left; }
  .rt-ticket-detail .rt-pack-detail { grid-template-columns: minmax(0, 1fr); margin: 0 12px 12px; }
  .rt-ticket-detail .rt-book { padding: 12px; }
  .rt-ticket-detail .rt-book-grid,
  .rt-ticket-detail .rt-field-2 { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-detail .rt-price-cta .rt-btn { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
  .rt-ticket-catalog .rt-card { transition: none; }
}
RTVTQ;
?>
</style>
<?php if ( 'vi' !== rooty_vtq_ngu() ) : ?><script>window.RT_VTQ_T = <?php echo wp_json_encode( rooty_vtq_bang_js() ); ?>;</script><?php endif; ?>
<script id="rt-ticket-js">
<?php echo <<<'RTVTQ'
/* Rooty Trip · Vé tham quan (bản local 12/2026)
   Không phụ thuộc jQuery; chỉ chạy trong .rt-ticket-catalog / .rt-ticket-detail. */
(function () {
  'use strict';

  // Chữ theo ngôn ngữ: trang tiếng Việt không có bảng dịch → giữ nguyên chữ gốc.
  // Bảng dịch (window.RT_VTQ_T) do WPCode in ra cho trang EN…; khoá = chữ tiếng Việt, {x} = chỗ điền.
  var T = function (s, v) {
    var t = (window.RT_VTQ_T && window.RT_VTQ_T[s]) || s;
    for (var k in v || {}) t = t.split('{' + k + '}').join(v[k]);
    return t;
  };
  var money = new Intl.NumberFormat(T('_locale') === '_locale' ? 'vi-VN' : T('_locale'));
  var dong = function (n) { return money.format(n) + (T('_donvi') === '_donvi' ? ' đ' : T('_donvi')); };

  /* ---------- Trang danh mục: tìm, lọc, sắp xếp ---------- */
  var catalog = document.querySelector('.rt-ticket-catalog');
  if (catalog) {
    // Banner nhiều ảnh: tự chuyển 5 giây/ảnh, bấm chấm để chọn; dừng khi rê chuột hoặc tab ẩn
    var slides = catalog.querySelectorAll('.rt-hero-bg');
    var dots = catalog.querySelectorAll('.rt-hero-dot');
    if (slides.length > 1) {
      var cur = 0;
      var show = function (n) {
        cur = (n + slides.length) % slides.length;
        Array.prototype.forEach.call(slides, function (s, j) { s.classList.toggle('is-on', j === cur); if (j === cur) s.loading = 'eager'; });
        Array.prototype.forEach.call(dots, function (d, j) { if (j === cur) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      };
      Array.prototype.forEach.call(dots, function (d, j) { d.addEventListener('click', function () { show(j); }); });
      var hero = catalog.querySelector('.rt-hero');
      var hover = false;
      hero.addEventListener('mouseenter', function () { hover = true; });
      hero.addEventListener('mouseleave', function () { hover = false; });
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(function () { if (!hover && !document.hidden) show(cur + 1); }, 5000);
      }
    }
    var grid = catalog.querySelector('.rt-grid');
    var items = Array.prototype.slice.call(grid.children);
    var search = catalog.querySelector('#rt-search');
    var sort = catalog.querySelector('#rt-sort');
    var chips = catalog.querySelectorAll('.rt-chip');
    var count = catalog.querySelector('.rt-count');
    var empty = catalog.querySelector('.rt-empty');
    var filter = 'all';

    var plain = function (s) {
      return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };

    var render = function () {
      var q = plain(search.value.trim());
      var shown = items.filter(function (li) {
        var okFilter = filter === 'all' || li.dataset.tags.split(' ').indexOf(filter) !== -1;
        var okText = !q || plain(li.dataset.name).indexOf(q) !== -1;
        li.hidden = !(okFilter && okText);
        return !li.hidden;
      });
      var ordered = items.slice();
      if (sort.value === 'asc' || sort.value === 'desc') {
        var dir = sort.value === 'asc' ? 1 : -1;
        ordered.sort(function (a, b) { return (a.dataset.price - b.dataset.price) * dir; });
      } else {
        ordered.sort(function (a, b) { return a.dataset.order - b.dataset.order; });
      }
      ordered.forEach(function (li) { grid.appendChild(li); });
      count.textContent = T('Hiển thị {a} / {b} vé', { a: shown.length, b: items.length });
      empty.hidden = shown.length > 0;
    };

    Array.prototype.forEach.call(chips, function (chip) {
      chip.addEventListener('click', function () {
        filter = chip.dataset.filter;
        Array.prototype.forEach.call(chips, function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        render();
      });
    });
    search.addEventListener('input', render);
    sort.addEventListener('change', render);
    render();
  }

  /* ---------- Trang chi tiết vé ---------- */
  var detail = document.querySelector('.rt-ticket-detail');
  if (!detail) return;

  // Gallery ảnh lớn + thumbnail
  var mainImg = detail.querySelector('#rt-gal-img');
  var mainCap = detail.querySelector('#rt-gal-cap');
  var galCount = detail.querySelector('.rt-gal-count');
  var thumbs = Array.prototype.slice.call(detail.querySelectorAll('.rt-thumb'));
  var current = 0;
  var show = function (i) {
    current = (i + thumbs.length) % thumbs.length;
    var img = thumbs[current].querySelector('img');
    mainImg.src = thumbs[current].dataset.full;
    mainImg.alt = img.alt;
    mainCap.textContent = img.alt;
    galCount.textContent = (current + 1) + ' / ' + thumbs.length;
    thumbs.forEach(function (t, k) { t.setAttribute('aria-current', k === current ? 'true' : 'false'); });
  };
  thumbs.forEach(function (t, k) { t.addEventListener('click', function () { show(k); }); });
  detail.querySelector('.rt-gal-prev').addEventListener('click', function () { show(current - 1); });
  detail.querySelector('.rt-gal-next').addEventListener('click', function () { show(current + 1); });

  // Xem ảnh toàn màn hình: bấm ảnh lớn (cả bộ ảnh) hoặc ảnh của gói (1 ảnh)
  var box = document.createElement('dialog');
  box.className = 'rt-lightbox';
  box.setAttribute('aria-label', T('Xem ảnh'));
  box.innerHTML = '<button type="button" class="rt-lb-close" aria-label="' + T('Đóng ảnh') + '">×</button>' +
    '<button type="button" class="rt-lb-nav rt-lb-prev" aria-label="' + T('Ảnh trước') + '">‹</button>' +
    '<figure><img alt=""><figcaption aria-live="polite"></figcaption></figure>' +
    '<button type="button" class="rt-lb-nav rt-lb-next" aria-label="' + T('Ảnh sau') + '">›</button>';
  detail.appendChild(box);
  var lbImg = box.querySelector('img');
  var lbCap = box.querySelector('figcaption');
  var lbList = [];
  var lbAt = 0;
  var lbShow = function (i) {
    lbAt = (i + lbList.length) % lbList.length;
    lbImg.src = lbList[lbAt].src;
    lbImg.alt = lbList[lbAt].alt;
    lbCap.textContent = lbList[lbAt].alt + (lbList.length > 1 ? ' · ' + (lbAt + 1) + ' / ' + lbList.length : '');
  };
  var lbOpen = function (list, i) {
    lbList = list;
    box.classList.toggle('is-single', list.length < 2);
    lbShow(i);
    box.showModal();
  };
  box.querySelector('.rt-lb-close').addEventListener('click', function () { box.close(); });
  box.querySelector('.rt-lb-prev').addEventListener('click', function () { lbShow(lbAt - 1); });
  box.querySelector('.rt-lb-next').addEventListener('click', function () { lbShow(lbAt + 1); });
  box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
  box.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') lbShow(lbAt - 1);
    if (e.key === 'ArrowRight') lbShow(lbAt + 1);
  });
  var galleryList = thumbs.map(function (t) { return { src: t.dataset.full, alt: t.querySelector('img').alt }; });
  mainImg.tabIndex = 0;
  mainImg.addEventListener('click', function () { lbOpen(galleryList, current); });
  mainImg.addEventListener('keydown', function (e) { if (e.key === 'Enter') lbOpen(galleryList, current); });
  Array.prototype.forEach.call(detail.querySelectorAll('.rt-pack-img img'), function (img) {
    img.addEventListener('click', function (e) {
      e.stopPropagation();
      lbOpen([{ src: img.currentSrc || img.src, alt: img.alt }], 0);
    });
  });

  // Ngày theo giờ Việt Nam
  var ymd = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Ho_Chi_Minh', year: 'numeric', month: '2-digit', day: '2-digit' });
  var today = ymd.format(new Date());
  var addDays = function (iso, n) {
    var d = new Date(iso + 'T00:00:00Z');
    d.setUTCDate(d.getUTCDate() + n);
    return d.toISOString().slice(0, 10);
  };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };
  var weekday = function (iso) {
    return T(['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(iso + 'T00:00:00Z').getUTCDay()]);
  };

  var packs = Array.prototype.slice.call(detail.querySelectorAll('.rt-pack'));
  var productId = detail.dataset.productId;
  // Chữ nút sửa được trong CMS (trang Vé tham quan › «Chữ trên trang vé»)
  var tChon = detail.dataset.tChon || T('Chọn gói');
  var tDang = detail.dataset.tDang || T('Đang chọn ✓');
  // Hạn đặt trước (bật/tắt theo từng vé trong CMS): ngày sớm nhất khách được chọn
  var earliest = today;
  var hanDat = '';
  if (detail.dataset.datTruoc !== undefined) {
    var nTruoc = Number(detail.dataset.datTruoc) || 0;
    var gio = detail.dataset.datGio;
    var bayGio = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Ho_Chi_Minh', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).format(new Date());
    if (gio && bayGio >= gio) nTruoc += 1;
    earliest = addDays(today, nTruoc);
    hanDat = T('Vé này cần đặt trước') + (Number(detail.dataset.datTruoc) ? T(' {n} ngày', { n: detail.dataset.datTruoc }) : '')
      + (gio ? T(', chốt {g} hằng ngày', { g: gio }) : '') + T('. Ngày sớm nhất: {d}.', { d: vnDate(earliest) });
  }

  packs.forEach(function (pack) {
    var more = pack.querySelector('.rt-more');
    var info = pack.querySelector('.rt-pack-detail');
    more.addEventListener('click', function () {
      var open = info.hidden;
      info.hidden = !open;
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.textContent = open ? T('Thu gọn ▴') : T('Chi tiết gói ▾');
    });

    var book = pack.querySelector('.rt-book');
    var choose = pack.querySelector('.rt-choose');
    // Bấm vào hàng gói (ngoài nút) = mở / thu gói
    pack.querySelector('.rt-pack-row').addEventListener('click', function (e) {
      if (!e.target.closest('button, a, input, img')) choose.click();
    });
    choose.addEventListener('click', function () {
      var opening = book.hidden;
      packs.forEach(function (p) {
        p.classList.remove('is-active');
        if (p !== pack || !opening) {
          p.querySelector('.rt-pack-detail').hidden = true;
          p.querySelector('.rt-more').setAttribute('aria-expanded', 'false');
          p.querySelector('.rt-more').textContent = T('Chi tiết gói ▾');
        }
        p.querySelector('.rt-book').hidden = true;
        p.querySelector('.rt-choose').setAttribute('aria-expanded', 'false');
        p.querySelector('.rt-choose').textContent = tChon;
      });
      if (opening) {
        pack.classList.add('is-active');
        book.hidden = false;
        choose.setAttribute('aria-expanded', 'true');
        choose.textContent = tDang;
        if (!date) setDate(earliest, false);
        book.querySelector('.rt-date-pill:not([hidden])').focus({ preventScroll: true });
        book.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });

    // Ngày sử dụng
    var date = null;
    var pills = book.querySelectorAll('.rt-date-pill');
    var input = book.querySelector('.rt-date-input');
    var dateNote = book.querySelector('.rt-date-note');
    input.min = earliest;
    input.max = addDays(today, 180);
    pills[0].dataset.date = today;
    pills[1].dataset.date = addDays(today, 1);
    // Hôm nay / Ngày mai trước ngày sớm nhất → ẩn, thêm nút ngày sớm nhất
    Array.prototype.forEach.call(pills, function (p) { if (p.dataset.date < earliest) p.hidden = true; });
    if (earliest > pills[1].dataset.date) {
      var nutSom = pills[1].cloneNode(false);
      nutSom.hidden = false;
      nutSom.dataset.date = earliest;
      nutSom.textContent = T('Sớm nhất {d}', { d: vnDate(earliest).slice(0, 5) });
      pills[1].after(nutSom);
    }
    pills = book.querySelectorAll('.rt-date-pill:not([hidden])');
    // Giá theo lịch + ngày bán trong tuần (nhập trong CMS, từng gói)
    var lich = pack.dataset.lich ? JSON.parse(pack.dataset.lich) : [];
    var thu = pack.dataset.thu ? pack.dataset.thu.split(',').map(Number) : null;
    var blocked = false;
    var applyPrices = function (iso) {
      var ky = null;
      if (iso) {
        for (var i = 0; i < lich.length; i++) {
          if (lich[i].tu <= iso && iso <= lich[i].den) { ky = lich[i]; break; }
        }
      }
      var khoa = { adult: 'nl', child: 'te', senior: 'ct' };
      rows.forEach(function (row) {
        if (row.dataset.price === '') return;
        var gia = (ky && ky[khoa[row.dataset.type]]) || Number(row.dataset.base);
        row.dataset.price = gia;
        var span = row.querySelector('.rt-qty-info span');
        var cu = span.dataset.goc;
        span.textContent = dong(gia) + (span.dataset.sau !== undefined ? span.dataset.sau : cu.slice(cu.indexOf(' / vé')));
      });
      return ky;
    };
    var setDate = function (iso, fromInput) {
      date = iso;
      Array.prototype.forEach.call(pills, function (p) { p.setAttribute('aria-pressed', !fromInput && p.dataset.date === iso ? 'true' : 'false'); });
      input.classList.toggle('is-on', !!iso);
      input.value = iso || '';
      blocked = !!(iso && thu && thu.indexOf(new Date(iso + 'T00:00:00Z').getUTCDay()) < 0);
      var ky = applyPrices(iso);
      dateNote.classList.toggle('is-err', blocked);
      dateNote.textContent = !iso ? (hanDat || T('Chưa chọn ngày sử dụng.'))
        : blocked ? T('{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.', { w: weekday(iso), t: pack.dataset.thuChu })
        : T('Ngày sử dụng: {w}, {d}', { w: weekday(iso), d: vnDate(iso) })
          + (ky ? T(' · giá áp dụng {k}', { k: ky.den === '9999-12-31' ? T('từ {d}', { d: vnDate(ky.tu) }) : vnDate(ky.tu) + '–' + vnDate(ky.den) }) + (ky.ghi ? ' (' + ky.ghi + ')' : '') : '');
      update();
    };
    Array.prototype.forEach.call(pills, function (p) {
      p.addEventListener('click', function () { setDate(p.dataset.date, false); });
    });
    input.addEventListener('change', function () {
      if (input.value && input.value >= earliest) setDate(input.value, true);
      else setDate(null, false);
    });

    // Bộ tăng giảm số lượng
    var rows = Array.prototype.slice.call(book.querySelectorAll('.rt-qty'));
    var qty = {};
    rows.forEach(function (row) {
      var key = row.dataset.type;
      var min = Number(row.dataset.min);
      var max = Number(row.dataset.max);
      var out = row.querySelector('output');
      var minus = row.querySelector('[data-step="-1"]');
      var plus = row.querySelector('[data-step="1"]');
      var enabled = row.dataset.price !== '';
      if (!row.dataset.base) row.dataset.base = row.dataset.price;
      var span = row.querySelector('.rt-qty-info span');
      span.dataset.goc = span.textContent;
      qty[key] = enabled ? min : 0;
      var paint = function () {
        out.textContent = qty[key];
        minus.disabled = !enabled || qty[key] <= min;
        plus.disabled = !enabled || qty[key] >= max;
      };
      [minus, plus].forEach(function (b) {
        b.addEventListener('click', function () {
          qty[key] = Math.min(max, Math.max(min, qty[key] + Number(b.dataset.step)));
          paint();
          update();
        });
      });
      paint();
    });

    var total = book.querySelector('.rt-total output');
    var pay = book.querySelector('.rt-pay');
    var preview = book.querySelector('.rt-preview');
    var sum = function () {
      return rows.reduce(function (s, row) {
        return row.dataset.price === '' ? s : s + qty[row.dataset.type] * Number(row.dataset.price);
      }, 0);
    };
    function update() {
      var people = rows.reduce(function (s, row) { return s + qty[row.dataset.type]; }, 0);
      total.textContent = dong(sum());
      pay.disabled = !date || blocked || people < 1;
      pay.title = !date ? T('Chọn ngày sử dụng trước') : blocked ? T('Gói không bán vào ngày đã chọn') : '';
      preview.hidden = true;
    }

    // Bản local: chưa gửi đi đâu, chỉ hiện dữ liệu sẽ truyền cho checkout thật
    book.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!book.checkValidity()) { book.reportValidity(); return; }
      var price = function (type) {
        var row = book.querySelector('.rt-qty[data-type="' + type + '"]');
        return row && row.dataset.price !== '' ? row.dataset.price : '';
      };
      var data = {
        proId: productId,
        typeCombo: pack.dataset.combo,
        dateStart: vnDate(date),
        qtyAdult: qty.adult || 0,
        priceAdult: price('adult'),
        qtyChild: qty.child || 0,
        priceChild: price('child'),
        total: sum(),
        name: book.elements.name.value.trim(),
        phone: book.elements.phone.value.trim(),
        email: book.elements.email.value.trim()
      };
      if (qty.senior !== undefined) {
        data.qtySenior = qty.senior;
        data.priceSenior = price('senior');
      }
      // Trên web: đoạn nối checkout (WPCode) bắt sự kiện này và gọi luồng thanh toán của theme.
      // Bản local: không ai bắt → hiện dữ liệu sẽ gửi đi.
      var handled = !book.dispatchEvent(new CustomEvent('rt:checkout', { detail: data, bubbles: true, cancelable: true }));
      if (handled) return;
      preview.querySelector('code').textContent = Object.keys(data).map(function (k) { return k + '=' + data[k]; }).join(' · ');
      preview.hidden = false;
    });

    update();
  });
})();
RTVTQ;
?>
</script>
<?php if ( 'detail' === $trang ) : ?>
<script id="rt-ticket-checkout">
/* Nối «Thanh toán ngay» vào luồng đặt vé của theme (default.js · .m-contact-product).
   Theme chỉ nhận người lớn / trẻ em → khách cao tuổi ghi vào tên gói, tiền cộng vào tổng. */
document.addEventListener('rt:checkout', function (e) {
	var bridge = document.querySelector('.rt-theme-bridge .m-contact-product');
	if (!bridge) return;
	e.preventDefault();
	var d = e.detail, book = e.target, lan = 0;
	var pay = book.querySelector('.rt-pay'), msg = book.querySelector('.rt-pay-msg'), human = book.querySelector('.rt-human');
	var chu = { di: '<?php echo esc_js( rooty_vtq_t( 'Đang chuyển sang trang thanh toán…' ) ); ?>',
		xm: '<?php echo esc_js( rooty_vtq_t( 'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.' ) ); ?>',
		loi: '<?php echo esc_js( rooty_vtq_t( 'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.' ) ); ?>' };
	var bao = function (t) { msg.textContent = t; msg.hidden = !t; };
	var popup = document.querySelector('.m-buy-product-popup');
	var form = popup && popup.querySelector('form.wpcf7-form');
	// Lỗi → mở lại khung của theme để khách tự sửa (đường dự phòng)
	var mo_khung = function () { pay.disabled = false; bao(chu.loi); popup.classList.add('open'); };
	// Gửi form CF7 ẩn; theme nghe «wpcf7submit / mail_sent» rồi chuyển sang trang thanh toán
	var gui = function () {
		var nghe = function (ev) {
			if (!form.contains(ev.target)) return;
			['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.removeEventListener(t, nghe); });
			mo_khung();
		};
		['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.addEventListener(t, nghe); });
		if (form.requestSubmit) form.requestSubmit(); else window.jQuery(form).trigger('submit');
	};
	// Cloudflare Turnstile: dùng mã sẵn có của form; hết hạn / cần bấm xác minh → hiện ô xác minh ngay trong khung đặt vé
	var xac_minh = function () {
		var o = form.querySelector('[name="cf-turnstile-response"]'), w = form.querySelector('.cf-turnstile'), ts = window.turnstile;
		if (!o || !w || !ts) { gui(); return; }
		var het = false;
		try { het = ts.isExpired('#' + w.id); } catch (x) { het = false; }
		if (o.value && !het) { gui(); return; }
		bao(chu.xm);
		human.hidden = false;
		human.innerHTML = '';
		ts.render(human, { sitekey: w.getAttribute('data-sitekey'), action: w.getAttribute('data-action') || 'contact-form-7',
			language: w.getAttribute('data-language') || 'auto',
			callback: function (tok) { o.value = tok; human.hidden = true; bao(chu.di); gui(); } });
	};
	// WP Rocket tải jQuery / script theme trễ (chạy khi khách chạm trang) → chờ tới khi nút của theme đã gắn sự kiện
	var go = function () {
		var $ = window.jQuery;
		var san = $ && $._data && ($._data(bridge, 'events') || {}).click;
		if (!san) {
			if (++lan < 40) setTimeout(go, 250);
			return;
		}
		var box = $('.rt-theme-bridge');
		var money = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
		var combo = d.typeCombo + (d.qtySenior ? ' · <?php echo esc_js( rooty_vtq_t( 'Người cao tuổi' ) ); ?>: ' + d.qtySenior + ' × ' + money(d.priceSenior) : '');
		box.find('.m-date-start').val(d.dateStart.split('/').reverse().join('/')); // dd/mm/yyyy → yyyy/mm/dd như datepicker theme
		box.find('.m-quantity-people').val(d.qtyAdult);
		box.find('.m-quantity-child').val(d.qtyChild);
		box.find('p.m-tour').text(combo)
			.data('price', Number(d.priceAdult)).data('price-child', Number(d.priceChild || 0)).data('price-surcharge', '');
		box.find('.price-main-combo').attr('data-price_total', d.total);
		// Lúc tải trang theme tính khung ẩn (chưa có giá) là «không mua được» → đặt lại trước khi bấm
		box.find('.m-tour-class').attr('data-purchased', 'true');
		$("[data-name='your-name'] input").val(d.name);
		$("[data-name='your-tel'] input").val(d.phone);
		$("[data-name='your-email'] input").val(d.email);
		pay.disabled = true;
		bao(chu.di);
		popup.classList.remove('open');
		$(bridge).trigger('click');
		// Theme tạo đơn tạm (created_order_fake) xong thì mở khung → đóng ngay, tự gửi form
		var cho = 0;
		var doi = setInterval(function () {
			if (popup.classList.contains('open') || ++cho > 75) {
				clearInterval(doi);
				popup.classList.remove('open');
				if (!form || !document.querySelector('.m-tour-class').getAttribute('data-payment-url')) { mo_khung(); return; }
				xac_minh();
			}
		}, 200);
	};
	go();
});
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
}, 99 );

/* ---------- Nạp nội dung mẫu vào ô nhập (1 lần) ---------- */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_vtq_nap'] ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ghi_de = ! empty( $_GET['ghi_de'] );
	$chi    = empty( $_GET['chi'] ) ? array() : array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_GET['chi'] ) ) ) ); // vd &chi=558:noi_bat,1524
	$data   = json_decode( <<<'RTVTQ'
[
 {
  "id": 558,
  "fields": {
   "field_rtvtq_the_tieu_de": "Cáp treo Hòn Thơm khứ hồi",
   "field_rtvtq_the_anh": 87656,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Cáp treo & công viên nước",
   "field_rtvtq_the_goc": "Bán chạy",
   "field_rtvtq_the_nhan": "Tặng vé Cầu Hôn\nGồm Aquatopia và Exotica Park\nTặng 1 đồ uống",
   "field_rtvtq_the_tick": "Cáp treo 3 chuyến mỗi ngày, 15–30 phút mỗi chiều",
   "field_rtvtq_gia_tu": 850000,
   "field_rtvtq_tim": "Vé cáp treo Hòn Thơm Sun World Aquatopia Exotica",
   "field_rtvtq_gallery": [
    87650,
    87656,
    87662,
    87668,
    87674,
    87680,
    87686
   ],
   "field_rtvtq_noi_bat": "**Ngắm biển An Thới từ cabin cáp treo** chạy giữa Ga Ánh Dương và đảo Hòn Thơm, mỗi chiều khoảng 15–30 phút.\n**Vui chơi công viên nước Aquatopia và Exotica Park** trên đảo Hòn Thơm, đã gồm trong vé.\n**Tặng vé Cầu Hôn** ở Sunset Town và **1 phần bia Sun KraftBeer** hoặc 1 đồ uống khác.\n**Nhận mã QR qua email** sau khi thanh toán, quét mã tại cổng Ga Ánh Dương, không cần in vé.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Ga Ánh Dương, An Thới, Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em (cao 1 m đến dưới 1,4 m), trẻ dưới 1 m miễn phí. Vé gồm cáp treo từ Ga Ánh Dương (An Thới) ra đảo Hòn Thơm và về, vé vào công viên nước Aquatopia, Exotica Park, tặng vé Cầu Hôn và 1 đồ uống.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Thời gian",
     "gia_tri": "1/2 ngày"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Quy định trẻ em",
     "gia_tri": "Dưới 1 m miễn phí · 1 m – dưới 1,4 m vé trẻ em"
    },
    {
     "icon": "🚡",
     "nhan": "Lịch cáp treo",
     "gia_tri": "3 chuyến/ngày, 15–30 phút mỗi chiều"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé cáp treo 2 chiều",
     "tieu_de": "Vé cáp treo Hòn Thơm 2 chiều",
     "nhan": "Chọn nhiều nhất",
     "mo_ta": "Cáp treo khứ hồi + Aquatopia + Exotica Park + tặng vé Cầu Hôn và 1 đồ uống.",
     "anh": 87650,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li>\n<li>Vé vào công viên nước Aquatopia và Exotica Park</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Buffet trưa nhà hàng Mango</li>\n<li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Ga Ánh Dương, chọn chuyến 09:30–11:30 hoặc 13:30–14:00</li>\n<li>Giữ mã để quét ở lượt về từ ga Hòn Thơm</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Combo cáp treo Hòn Thơm 2 chiều + buffet Mango",
     "nhan": "Rẻ hơn mua lẻ 90.000 đ",
     "mo_ta": "Cáp treo khứ hồi + Aquatopia + Exotica Park + buffet trưa Mango 11:00–14:30 + tặng vé Cầu Hôn.",
     "anh": 87686,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Buffet trưa nhà hàng Mango (11:00–14:30)</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li>\n<li>Đồ uống gọi thêm, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Ga Ánh Dương; nên đi chuyến sáng 09:30–11:30 để kịp buffet</li>\n<li>Đưa mã tại nhà hàng Mango, giữ mã để quét lượt về</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo vé Hòn Thơm 1 chiều + Buffet Mango",
     "tieu_de": "Combo cáp treo Hòn Thơm 1 chiều + buffet Mango",
     "nhan": "Cho khách đi tour cano",
     "mo_ta": "Cáp treo 1 chiều + Aquatopia + Exotica Park + buffet trưa Mango + tặng vé Cầu Hôn.",
     "anh": 87680,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 1 chiều từ đảo Hòn Thơm về Ga Ánh Dương</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Buffet trưa nhà hàng Mango (11:00–14:30)</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Cano hoặc phương tiện ra đảo Hòn Thơm</li>\n<li>Đồ uống gọi thêm, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Đưa mã tại nhà hàng Mango trên đảo (11:00–14:30)</li>\n<li>Quét mã tại ga Hòn Thơm, về đất liền chuyến 15:30–17:30</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Buffet trưa nhà hàng Mango (Hòn Thơm, 11:00–14:30)",
     "tieu_de": "Vé buffet trưa nhà hàng Mango (Hòn Thơm)",
     "nhan": "Chỉ buffet",
     "mo_ta": "Buffet trưa trên đảo Hòn Thơm, phục vụ 11:00–14:30. Không gồm cáp treo và vé vui chơi.",
     "anh": 87662,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>1 suất buffet trưa nhà hàng Mango (11:00–14:30)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Cáp treo Hòn Thơm</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Đồ uống gọi thêm</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Dành cho khách đã có vé cáp treo hoặc đã ra đảo bằng cano</li>\n<li>Đưa mã QR tại nhà hàng Mango trong giờ 11:00–14:30</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá niêm yết theo bảng giá Sun World: cáp treo áp dụng từ 01/01/2026, buffet Mango lẻ từ 13/11/2026. Giờ vận hành và quy định theo trang sản phẩm rootytrip.com, đối chiếu 04/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé cáp treo Hòn Thơm bao nhiêu tiền?",
     "dap": "Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em cao 1 m đến dưới 1,4 m (bảng giá Sun World áp dụng từ 01/01/2026). Combo 2 chiều kèm buffet trưa Mango giá 1.150.000 đ người lớn, 900.000 đ trẻ em."
    },
    {
     "hoi": "Vé cáp treo Hòn Thơm có gồm công viên nước Aquatopia không?",
     "dap": "Có. Cả 3 gói có cáp treo đều gồm vé vào công viên nước Aquatopia và Exotica Park trên đảo Hòn Thơm. Riêng vé buffet Mango lẻ chỉ có bữa trưa, không gồm cáp treo hay vé vui chơi."
    },
    {
     "hoi": "Cáp treo Hòn Thơm chạy mấy chuyến mỗi ngày?",
     "dap": "Cáp treo Hòn Thơm chạy 3 chuyến mỗi ngày giữa Ga Ánh Dương (An Thới) và đảo Hòn Thơm: chuyến sáng 09:30–11:30, chuyến trưa 13:30–14:00 và chuyến chiều 15:30–17:30. Mỗi chiều đi khoảng 15–30 phút."
    },
    {
     "hoi": "Vé cáp treo Hòn Thơm có hoàn, huỷ hoặc đổi ngày được không?",
     "dap": "Không. Sau khi thanh toán, vé cáp treo Hòn Thơm không đổi loại vé hay ngày sử dụng và huỷ tính phí 100%. Nếu Sun World huỷ vì bất khả kháng như thời tiết hoặc sự cố, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền."
    },
    {
     "hoi": "Nên đi chuyến cáp treo Hòn Thơm nào?",
     "dap": "Đi chuyến sáng (09:30–11:30) để có đủ thời gian chơi Aquatopia, Exotica Park và ăn trưa, rồi về chuyến chiều (15:30–17:30). Vé Cầu Hôn tặng kèm dùng được trước 17:30 hoặc sau 20:15, nên muốn lên cầu trong ngày thì về chuyến chiều sớm."
    },
    {
     "hoi": "Ga cáp treo Hòn Thơm ở đâu?",
     "dap": "Ga đi của cáp treo Hòn Thơm là Ga Ánh Dương ở An Thới, Nam đảo Phú Quốc, thuộc khu Sunset Town. Vé không gồm xe đưa đón đến ga."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Cáp treo</strong> 3 chuyến mỗi ngày: sáng 09:30–11:30, trưa 13:30–14:00, chiều 15:30–17:30; mỗi chiều khoảng 15–30 phút.</li>\n<li><strong>Trên đảo:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, bãi biển 09:30–16:00, buffet Mango 11:00–14:30.</li>\n<li><strong>Vé Cầu Hôn</strong> (Sunset Town) vào từ 07:00 đến trước 17:30 hoặc sau 20:15.</li>\n<li><strong>Không mang lên cabin:</strong> hành lý dài hơn 80 cm hoặc nặng hơn 30 kg, động vật, hàng cấm, vũ khí, thực phẩm nặng mùi hoặc đông lạnh, hoá chất, chất dễ cháy nổ.</li>\n<li><strong>Buffet Mango</strong> phục vụ 11:00–14:30 trên đảo Hòn Thơm.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 1524,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders Phú Quốc",
   "field_rtvtq_the_anh": 87692,
   "field_rtvtq_khu_vuc": [
    "bac"
   ],
   "field_rtvtq_thoi_gian": "1 ngày",
   "field_rtvtq_the_loai": "Công viên chủ đề",
   "field_rtvtq_the_goc": "Hợp gia đình",
   "field_rtvtq_the_nhan": "Tặng vé Bảo Tàng Gấu\nCó combo VinWonders + Safari 1 ngày",
   "field_rtvtq_the_tick": "Mở cửa 09:00–21:00, nhận khách đến 19:00",
   "field_rtvtq_gia_tu": 1050000,
   "field_rtvtq_tim": "Vé VinWonders Phú Quốc công viên chủ đề",
   "field_rtvtq_gallery": [
    87692,
    87723,
    87729,
    87735
   ],
   "field_rtvtq_noi_bat": "**Hơn 100 trò chơi** từ nhẹ nhàng đến cảm giác mạnh, chia trong 6 phân khu.\n**Cung điện Hải Vương**: thủy cung hình rùa, có màn nàng tiên cá lúc 11:00 và 14:00.\n**Công viên nước** nhiều đường trượt ống, đã gồm trong vé.\n**Show thực cảnh Once** lúc 19:00–19:20 mỗi tối.\n**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé VinWonders lẻ.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi từ 60 tuổi; trẻ dưới 1 m miễn phí. Vé gồm vào cổng các phân khu trò chơi, công viên nước và show Once, tặng vé Bảo Tàng Gấu ở Grand World. VinWonders mở 09:00–21:00, nhận khách đến 19:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Giờ mở cửa",
     "gia_tri": "09:00–21:00, nhận khách đến 19:00"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em, cao tuổi",
     "gia_tri": "Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi"
    },
    {
     "icon": "🎭",
     "nhan": "Show Once",
     "gia_tri": "19:00–19:20 mỗi tối"
    }
   ],
   "field_rtvtq_nhan_ct": "Người cao tuổi (từ 60 tuổi)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé VinWonders Phú Quốc",
     "tieu_de": "Vé VinWonders Phú Quốc 1 ngày",
     "nhan": "Tặng vé Bảo Tàng Gấu",
     "mo_ta": "Vào cổng VinWonders: các phân khu trò chơi, công viên nước, thủy cung và show Once.",
     "anh": 87729,
     "gia_cao_tuoi": 800000,
     "bao_gom": "<ul>\n<li>Vé vào cổng VinWonders Phú Quốc trong ngày đã chọn</li>\n<li>Trò chơi trong các phân khu và công viên nước</li>\n<li>Xem show thực cảnh Once (19:00–19:20)</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến VinWonders</li>\n<li>Ăn uống</li>\n<li>Xe điện nội khu (80.000–100.000 đ/khách), thuê xe đẩy, dù và chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng VinWonders trong ngày đã chọn, trước 19:00</li>\n<li>Khách cao tuổi mang CCCD hoặc hộ chiếu</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "Combo VinWonders + Vinpearl Safari 1 ngày",
     "nhan": "Hai công viên trong 1 ngày",
     "mo_ta": "Vinpearl Safari buổi sáng và VinWonders buổi chiều, dùng trong cùng một ngày.",
     "anh": 87723,
     "gia_cao_tuoi": 1100000,
     "bao_gom": "<ul>\n<li>Vé vào cổng Vinpearl Safari</li>\n<li>Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến hai công viên</li>\n<li>Ăn uống</li>\n<li>Xe điện nội khu, cho thú ăn, chụp ảnh cùng động vật</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai công viên trong đúng ngày đã chọn</li>\n<li>Nên vào Safari buổi sáng (mở 09:00–16:00), sang VinWonders buổi chiều</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé VinWonders Phú Quốc bao nhiêu tiền?",
     "dap": "Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi từ 60 tuổi, áp dụng từ 01/10/2026; trẻ dưới 1 m miễn phí. Combo VinWonders + Safari 1 ngày giá 1.500.000 đ người lớn, 1.100.000 đ trẻ em và người cao tuổi."
    },
    {
     "hoi": "VinWonders Phú Quốc mở cửa mấy giờ?",
     "dap": "VinWonders Phú Quốc mở cửa 09:00–21:00 hằng ngày và ngừng nhận khách sau 19:00. Show Once diễn 19:00–19:20, nên vào trước 19:00 nếu muốn xem."
    },
    {
     "hoi": "Vé VinWonders có gồm công viên nước không?",
     "dap": "Có. Vé VinWonders gồm các trò chơi trong phân khu, công viên nước và show Once; ăn uống, xe điện nội khu và thuê đồ tính riêng."
    },
    {
     "hoi": "Đi VinWonders và Safari trong 1 ngày có kịp không?",
     "dap": "Kịp nếu vào Vinpearl Safari buổi sáng (mở 09:00–16:00) rồi sang VinWonders buổi chiều. Combo 1 ngày dùng cả hai công viên trong đúng ngày đã chọn."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ mở cửa VinWonders:</strong> 09:00–21:00, ngừng nhận khách sau 19:00.</li>\n<li><strong>Show Once:</strong> 19:00–19:20 tại Lâu đài Huyền bí; nàng tiên cá ở Cung điện Hải Vương 11:00 và 14:00.</li>\n<li><strong>Giờ mở cửa Safari:</strong> 09:00–16:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n<li><strong>Người cao tuổi:</strong> từ 60 tuổi, mang CCCD hoặc hộ chiếu để xuất trình tại cổng.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 1525,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari Phú Quốc",
   "field_rtvtq_the_anh": 87698,
   "field_rtvtq_khu_vuc": [
    "bac"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Vườn thú bán hoang dã",
   "field_rtvtq_the_goc": "Gia đình yêu thích",
   "field_rtvtq_the_nhan": "Tặng vé Bảo Tàng Gấu",
   "field_rtvtq_the_tick": "Hơn 150 loài động vật, đi xe bus vào khu thú",
   "field_rtvtq_gia_tu": 950000,
   "field_rtvtq_tim": "Vé Vinpearl Safari Phú Quốc vườn thú",
   "field_rtvtq_gallery": [
    87698,
    87741,
    87747
   ],
   "field_rtvtq_noi_bat": "**Người trong xe, thú thả tự do**: đi xe chuyên dụng vào khu bán hoang dã.\n**Show động vật và nhảy Zulu** lúc 09:20, 11:20 và 15:30.\n**Cho hươu cao cổ, voi ăn** tại chỗ (30.000 đ/phần).\n**Kid Zoo** cho bé thử làm người chăm sóc thú.\n**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé Safari lẻ.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Vinpearl Safari Phú Quốc giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi; trẻ dưới 1 m miễn phí. Vé vào cửa các điểm tham quan trong công viên và tặng vé Bảo Tàng Gấu ở Grand World. Vinpearl Safari mở cửa 09:00–16:00, nên đi buổi sáng khi trời mát.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Giờ mở cửa",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em, cao tuổi",
     "gia_tri": "Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi"
    },
    {
     "icon": "🦒",
     "nhan": "Show động vật",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "Người cao tuổi (từ 60 tuổi)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé Safari",
     "tieu_de": "Vé Vinpearl Safari Phú Quốc",
     "nhan": "Tặng vé Bảo Tàng Gấu",
     "mo_ta": "Vào cửa các điểm tham quan của Vinpearl Safari, gồm khu thú bán hoang dã.",
     "anh": 87741,
     "gia_cao_tuoi": 710000,
     "bao_gom": "<ul>\n<li>Vé vào cửa các điểm tham quan Vinpearl Safari</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Cho voi hoặc hươu cao cổ ăn (30.000 đ/phần)</li>\n<li>Chụp ảnh cùng động vật (50.000 đ/lượt), xe điện (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Safari, trong giờ 09:00–16:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Combo Vinpearl Safari + VinWonders 1 ngày",
     "nhan": "Hai công viên trong 1 ngày",
     "mo_ta": "Safari buổi sáng, VinWonders buổi chiều trong cùng một ngày.",
     "anh": 87723,
     "gia_cao_tuoi": 1100000,
     "bao_gom": "<ul>\n<li>Vé vào cổng Vinpearl Safari</li>\n<li>Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến hai công viên</li>\n<li>Ăn uống, xe điện nội khu, cho thú ăn</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai công viên trong đúng ngày đã chọn</li>\n<li>Vào Safari trước 16:00, VinWonders nhận khách đến 19:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Vé Safari + xe Zoo Tram + lối vào cổng ưu tiên",
     "nhan": "Đỡ đi bộ",
     "mo_ta": "Vé Safari kèm xe Zoo Tram trong công viên và lối vào cổng ưu tiên, tặng vé Bảo Tàng Gấu.",
     "anh": 87747,
     "gia_cao_tuoi": 960000,
     "bao_gom": "<ul>\n<li>Vé vào cửa các điểm tham quan Vinpearl Safari</li>\n<li>Xe Zoo Tram trong công viên</li>\n<li>Lối vào cổng ưu tiên tại Safari</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Cho thú ăn, chụp ảnh cùng động vật</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại lối vào ưu tiên của cổng Safari</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Night Safari Phú Quốc",
     "tieu_de": "Vé Night Safari Phú Quốc",
     "nhan": "Buổi tối",
     "mo_ta": "Tham quan Vinpearl Safari vào buổi tối.",
     "anh": 87741,
     "gia_cao_tuoi": 710000,
     "bao_gom": "<ul>\n<li>Vé tham quan Night Safari Phú Quốc trong ngày đã chọn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Giờ vào Night Safari: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Vinpearl Safari Phú Quốc bao nhiêu tiền?",
     "dap": "Vé Vinpearl Safari giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi, áp dụng từ 01/10/2026; trẻ dưới 1 m miễn phí. Vé kèm xe Zoo Tram và lối vào ưu tiên giá 1.200.000 đ người lớn."
    },
    {
     "hoi": "Vinpearl Safari mở cửa mấy giờ?",
     "dap": "Vinpearl Safari mở cửa 09:00–16:00 hằng ngày. Show động vật và nhảy Zulu diễn lúc 09:20, 11:20 và 15:30."
    },
    {
     "hoi": "Nên đi Vinpearl Safari buổi sáng hay buổi chiều?",
     "dap": "Nên đi buổi sáng khi trời mát. Gần trưa trời nắng, nhiều loài thú đi nghỉ nên khó thấy hơn."
    },
    {
     "hoi": "Có được mang đồ ăn vào Vinpearl Safari không?",
     "dap": "Vinpearl Safari không cho mang đồ ăn vào. Gia đình có em bé nhỏ có thể mang theo một ít đồ ăn cho bé."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ mở cửa Safari:</strong> 09:00–16:00.</li>\n<li><strong>Show động vật và nhảy Zulu:</strong> 09:20, 11:20 và 15:30 ở khu cổng chính.</li>\n<li><strong>Giờ mở cửa VinWonders:</strong> 09:00–21:00, ngừng nhận khách sau 19:00.</li>\n<li><strong>Giờ Night Safari:</strong> [CẦN KIỂM CHỨNG]</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n<li><strong>Người cao tuổi:</strong> từ 60 tuổi, mang CCCD hoặc hộ chiếu để xuất trình tại cổng.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 64149,
  "fields": {
   "field_rtvtq_the_tieu_de": "Show Symphony of the Sea",
   "field_rtvtq_the_anh": 87704,
   "field_rtvtq_khu_vuc": [
    "nam",
    "show"
   ],
   "field_rtvtq_thoi_gian": "Buổi tối",
   "field_rtvtq_the_loai": "Show pháo hoa trên biển",
   "field_rtvtq_the_goc": "Show tối",
   "field_rtvtq_the_nhan": "Tặng vé Cầu Hôn\nTặng đồ uống và bỏng ngô",
   "field_rtvtq_the_tick": "Show chính 19:30–20:05 tại Sunset Town",
   "field_rtvtq_gia_tu": 700000,
   "field_rtvtq_tim": "Vé Symphony of the Sea show pháo hoa Sunset Town",
   "field_rtvtq_gallery": [
    87704,
    87753,
    87759,
    87765,
    87771
   ],
   "field_rtvtq_noi_bat": "**Sân khấu 3.000 m²**, dài 200 m trên mặt biển Sunset Town.\n**14 jetski và 8 flyboard** biểu diễn cùng pháo hoa, âm nhạc và ánh sáng.\n**Show chính 19:30–20:05**, pháo hoa tầm cao 21:30–21:35.\n**Vé khán đài tặng vé Cầu Hôn**, 1 phần đồ uống và bỏng ngô.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town, An Thới, Nam đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá; trẻ dưới 1 m miễn phí. Show chính diễn 19:30–20:05 trên biển Sunset Town (An Thới). Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô; có thêm gói xem show kèm buffet tối hoặc kèm Kiss of the Sea.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "Show chính",
     "gia_tri": "19:30–20:05 mỗi tối"
    },
    {
     "icon": "🏟️",
     "nhan": "Khán đài mở cửa",
     "gia_tri": "Từ 18:00, nên đến sớm 30 phút"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em",
     "gia_tri": "Dưới 1 m miễn phí"
    },
    {
     "icon": "🎁",
     "nhan": "Quà vé khán đài",
     "gia_tri": "Vé Cầu Hôn + đồ uống + bỏng ngô"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of the Sea",
     "tieu_de": "Vé Symphony of the Sea – xem tại khán đài",
     "nhan": "Tặng vé Cầu Hôn",
     "mo_ta": "Ghế khán đài, tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô.",
     "anh": 87753,
     "bao_gom": "<ul>\n<li>Vé xem show Symphony of the Sea tại khán đài</li>\n<li>Vé tham quan Cầu Hôn</li>\n<li>1 phần đồ uống và bỏng ngô</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt ở khán đài từ 18:00, nên đến sớm 30 phút</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo Kiss of The Sea (2 vé)",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Combo Kiss of the Sea (2 vé)",
     "nhan": "800.000 đ/khách, mua theo cặp",
     "mo_ta": "Giá combo 1.600.000 đ cho 2 khách, tặng vé Cầu Hôn.",
     "anh": 87771,
     "bao_gom": "<ul>\n<li>2 vé xem show Kiss of the Sea</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Combo tính theo cặp: đặt số khách chẵn (2, 4, 6…)</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo 2 Show",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Combo 2 show: Symphony of the Sea + Kiss of the Sea",
     "nhan": "2 show trong 1 tối",
     "mo_ta": "Xem Symphony of the Sea lúc 19:30 và Kiss of the Sea lúc 21:00, tặng vé Cầu Hôn.",
     "anh": 87759,
     "bao_gom": "<ul>\n<li>Vé Symphony of the Sea</li>\n<li>Vé Kiss of the Sea</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show – xem trên bãi biển Vịnh Hoàng Hôn",
     "nhan": "Kèm đồ ăn",
     "mo_ta": "Xem Symphony of the Sea trên bãi biển kèm đồ ăn, uống (F&B).",
     "anh": 87777,
     "bao_gom": "<ul>\n<li>Chỗ xem Symphony of the Sea ở bãi biển Vịnh Hoàng Hôn</li>\n<li>Đồ ăn, uống (F&amp;B) theo gói</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Khu bãi biển mở cửa từ 18:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – CN đến T5",
     "thu": [
      "0",
      "1",
      "2",
      "3",
      "4"
     ],
     "tieu_de": "Dinner Show (Chủ nhật – thứ 5)",
     "nhan": "Buffet tối",
     "mo_ta": "Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.",
     "anh": 87765,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea tại nhà hàng Sun Bavaria</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ</li>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Chỉ dùng cho ngày Chủ nhật đến thứ 5</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – T6 & T7",
     "thu": [
      "5",
      "6"
     ],
     "tieu_de": "Dinner Show (thứ 6, thứ 7)",
     "nhan": "Buffet tối cuối tuần",
     "mo_ta": "Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.",
     "anh": 87765,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea tại nhà hàng Sun Bavaria</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ</li>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Chỉ dùng cho thứ 6 và thứ 7</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Paradise",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Night Paradise: Kiss of the Sea + buffet tối + Symphony of the Sea",
     "nhan": "Trọn buổi tối",
     "mo_ta": "Buffet tối, đồ uống không giới hạn, xem cả Symphony of the Sea và Kiss of the Sea.",
     "anh": 87771,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea</li>\n<li>Vé Kiss of the Sea</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Sun Paradise 2 ngày",
     "tieu_de": "Sun Paradise 2 ngày",
     "nhan": "Gói 2 ngày",
     "mo_ta": "Cáp treo Hòn Thơm khứ hồi + buffet Mango + Kiss of the Sea + Symphony of the Sea + buffet tối.",
     "anh": 87759,
     "bao_gom": "<ul>\n<li>Vé cáp treo Hòn Thơm khứ hồi và buffet trưa Mango</li>\n<li>Vé Kiss of the Sea</li>\n<li>Xem Symphony of the Sea kèm buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Lịch dùng dịch vụ trong 2 ngày: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Sun World – Sunset Town và nhà hàng Bavaria áp dụng từ 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Symphony of the Sea bao nhiêu tiền?",
     "dap": "Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026). Chill Show trên bãi biển giá 800.000 đ, Dinner Show 1.200.000 đ (Chủ nhật – thứ 5) và 1.300.000 đ (thứ 6, thứ 7)."
    },
    {
     "hoi": "Show Symphony of the Sea diễn mấy giờ?",
     "dap": "Show chính Symphony of the Sea diễn 19:30–20:05 trên biển Sunset Town, pháo hoa tầm cao 21:30–21:35. Khán đài mở cửa từ 18:00."
    },
    {
     "hoi": "Vé Symphony of the Sea có tặng vé Cầu Hôn không?",
     "dap": "Có. Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô. Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15, nên có thể lên cầu sau khi xem show."
    },
    {
     "hoi": "Huỷ vé Symphony of the Sea có được hoàn tiền không?",
     "dap": "Huỷ trước 24 giờ được hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn. Nếu show hoãn vì thời tiết, vé được đổi ngày hoặc hoàn 100%."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Show chính:</strong> 19:30–20:05; pháo hoa tầm cao 21:30–21:35.</li>\n<li><strong>Khán đài và bãi biển</strong> mở cửa từ 18:00; nhà hàng Sun Bavaria 17:00–23:00, buffet 18:00–21:00.</li>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, nghỉ thứ 3.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; từ 1 m tính như người lớn (riêng Sun Paradise có giá trẻ em 1 m – dưới 1,4 m).</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Huỷ vé:</strong> huỷ trước 24 giờ hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn.</li>\n<li><strong>Thời tiết xấu:</strong> show có thể tạm hoãn; vé được đổi ngày xem hoặc hoàn 100% nếu không sắp xếp lại được.</li>\n</ul>"
  }
 },
 {
  "id": 58845,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World Phú Quốc",
   "field_rtvtq_the_anh": 87710,
   "field_rtvtq_khu_vuc": [
    "bac",
    "show"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Phố đêm & show thực cảnh",
   "field_rtvtq_the_goc": "Show tối",
   "field_rtvtq_the_nhan": "Chèo thuyền sông Venice\nBảo Tàng Gấu",
   "field_rtvtq_the_tick": "Big show buổi tối 20:15–21:00",
   "field_rtvtq_gia_tu": 300000,
   "field_rtvtq_tim": "Vé Grand World Phú Quốc Tinh Hoa Việt Nam Bảo Tàng Gấu Venice",
   "field_rtvtq_gallery": [
    87710,
    87783,
    87789,
    87795,
    87801,
    87807
   ],
   "field_rtvtq_noi_bat": "**Show Tinh Hoa Việt Nam**: big show buổi tối 20:15–21:00.\n**Chèo thuyền gondola trên kênh Venice** 07:30–10:30 và 15:30–18:30.\n**Bảo tàng Gấu Teddy** mở 08:00–22:00.\n**Khuôn viên mở 06:00–23:59**, nhiều show đường phố từ 15:30.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé show Tinh Hoa Việt Nam ở Grand World Phú Quốc giá 300.000 đ người lớn, 230.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi; vé Bảo tàng Gấu Teddy hoặc chèo thuyền gondola 200.000 đ, combo 2–3 dịch vụ 300.000–500.000 đ. Khuôn viên Grand World mở 06:00–23:59, big show Tinh Hoa Việt Nam diễn 20:15–21:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "Khuôn viên",
     "gia_tri": "06:00–23:59 hằng ngày"
    },
    {
     "icon": "🎭",
     "nhan": "Tinh Hoa Việt Nam",
     "gia_tri": "Big show 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "Thuyền gondola",
     "gia_tri": "07:30–10:30 · 15:30–18:30"
    },
    {
     "icon": "🧸",
     "nhan": "Bảo tàng Gấu",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "Vé show Tinh Hoa Việt Nam",
     "nhan": "Show tối",
     "mo_ta": "Big show thực cảnh 20:15–21:00 tại Grand World.",
     "anh": 87783,
     "gia_cao_tuoi": 230000,
     "bao_gom": "<ul>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt trước giờ diễn 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé đi thuyền Gondola",
     "tieu_de": "Vé chèo thuyền gondola trên kênh Venice",
     "nhan": "",
     "mo_ta": "Đi thuyền gondola trên kênh Venice.",
     "anh": 87807,
     "gia_cao_tuoi": 150000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Lên thuyền trong khung 07:30–10:30 hoặc 15:30–18:30</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Vé Bảo tàng Gấu Teddy",
     "nhan": "",
     "mo_ta": "Tham quan Bảo tàng Gấu Teddy, mở 08:00–22:00.",
     "anh": 87801,
     "gia_cao_tuoi": 150000,
     "bao_gom": "<ul>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Vào bảo tàng trong giờ 08:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Combo Tinh Hoa Việt Nam + Bảo tàng Gấu",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Xem big show Tinh Hoa Việt Nam và tham quan Bảo tàng Gấu Teddy.",
     "anh": 87801,
     "gia_cao_tuoi": 340000,
     "bao_gom": "<ul>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Combo chèo thuyền Venice + Bảo tàng Gấu",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Đi thuyền gondola trên kênh Venice và tham quan Bảo tàng Gấu Teddy.",
     "anh": 87789,
     "gia_cao_tuoi": 225000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Combo chèo thuyền Venice + Tinh Hoa Việt Nam",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Đi thuyền gondola buổi chiều rồi xem big show Tinh Hoa Việt Nam.",
     "anh": 87807,
     "gia_cao_tuoi": 300000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Đi thuyền 15:30–18:30, xem show 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Combo 3 dịch vụ: thuyền Venice + Tinh Hoa Việt Nam + Bảo tàng Gấu",
     "nhan": "Trọn Grand World",
     "mo_ta": "Đi thuyền gondola, tham quan Bảo tàng Gấu và xem big show Tinh Hoa Việt Nam.",
     "anh": 87789,
     "gia_cao_tuoi": 380000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Bảo tàng Gấu Teddy</li>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả ba dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Daily tour Grand World – Phú Quốc Trọn Vị",
     "nhan": "Tour ngày",
     "mo_ta": "Gói tour ngày Grand World «Phú Quốc Trọn Vị».",
     "anh": 87795,
     "gia_cao_tuoi": 350000,
     "bao_gom": "<ul>\n<li>Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Daily tour Grand World – Phú Quốc Hết Ý",
     "nhan": "Tour ngày",
     "mo_ta": "Gói tour ngày Grand World «Phú Quốc Hết Ý».",
     "anh": 87795,
     "gia_cao_tuoi": 350000,
     "bao_gom": "<ul>\n<li>Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Grand World Phú Quốc áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Grand World Phú Quốc bao nhiêu tiền?",
     "dap": "Ở Grand World, mỗi dịch vụ bán vé riêng: show Tinh Hoa Việt Nam 300.000 đ, Bảo tàng Gấu Teddy và chèo thuyền gondola 200.000 đ mỗi vé (giá người lớn, từ 01/10/2026). Combo 3 dịch vụ giá 500.000 đ người lớn."
    },
    {
     "hoi": "Show Tinh Hoa Việt Nam diễn mấy giờ?",
     "dap": "Big show Tinh Hoa Việt Nam diễn buổi tối 20:15–21:00; buổi sáng có mini show 08:00–12:00. Lịch có thể đổi theo thời tiết."
    },
    {
     "hoi": "Chèo thuyền gondola ở Grand World mấy giờ?",
     "dap": "Thuyền gondola trên kênh Venice chạy 07:30–10:30 và 15:30–18:30. Đi chuyến chiều rồi ở lại xem Tinh Hoa Việt Nam lúc 20:15 là hợp lý."
    },
    {
     "hoi": "Vé Grand World có hoàn, huỷ được không?",
     "dap": "Vé đã mua không hoàn, huỷ hay đổi. Trường hợp bất khả kháng, bạn được đổi ngày hoặc yêu cầu hoàn tiền."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Khuôn viên Grand World:</strong> 06:00–23:59 hằng ngày.</li>\n<li><strong>Show Tinh Hoa Việt Nam:</strong> big show 20:15–21:00, mini show buổi sáng 08:00–12:00.</li>\n<li><strong>Thuyền gondola kênh Venice:</strong> 07:30–10:30 và 15:30–18:30.</li>\n<li><strong>Bảo tàng Gấu Teddy:</strong> 08:00–22:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; trẻ dưới 14 tuổi đi cùng người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> vé đã mua không hoàn, huỷ, đổi; trường hợp bất khả kháng được đổi ngày hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 18337,
  "fields": {
   "field_rtvtq_the_tieu_de": "Đi bộ dưới đáy biển Seawalker",
   "field_rtvtq_the_anh": 87716,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Đi bộ dưới đáy biển",
   "field_rtvtq_the_goc": "Trải nghiệm biển",
   "field_rtvtq_the_nhan": "Không cần biết bơi\nKhách từ 4 đến 65 tuổi",
   "field_rtvtq_the_tick": "Đi bộ dưới biển 10–20 phút tuỳ gói",
   "field_rtvtq_gia_tu": 1250000,
   "field_rtvtq_tim": "Vé đi bộ dưới đáy biển Seawalker lặn san hô",
   "field_rtvtq_gallery": [
    87716,
    87813,
    87819
   ],
   "field_rtvtq_noi_bat": "**Không cần biết bơi**: đội mũ chuyên dụng, thở bình thường, không ướt tóc.\n**Đi bộ dưới đáy biển 10–20 phút** tuỳ gói, ngắm san hô và cho cá ăn.\n**Thợ lặn đi kèm** dưới nước.\n**Gói Tiêu chuẩn và VIP** có chụp hình, quay phim dưới nước.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Công viên san hô, đi kèm tour cano đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé đi bộ dưới đáy biển Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút); mọi khách cùng giá. Không cần biết bơi, nhận khách từ 4 đến 65 tuổi có sức khoẻ tốt.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "Không cần biết bơi",
     "gia_tri": "Đội mũ chuyên dụng"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "Độ tuổi",
     "gia_tri": "Từ 4 đến 65 tuổi"
    },
    {
     "icon": "⏱️",
     "nhan": "Dưới nước",
     "gia_tri": "10–20 phút tuỳ gói"
    },
    {
     "icon": "🚤",
     "nhan": "Đi kèm",
     "gia_tri": "Tour cano đảo"
    }
   ],
   "field_rtvtq_mot_gia": 1,
   "field_rtvtq_nhan_nl": "Mỗi khách (từ 4 đến 65 tuổi)",
   "field_rtvtq_ghi_chu_gia": "Một giá cho mọi khách",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Gói Trải nghiệm",
     "tieu_de": "Gói Trải nghiệm – 10 phút",
     "nhan": "Lần đầu thử",
     "mo_ta": "Đi bộ dưới đáy biển, khám phá công viên san hô 10 phút, cho cá ăn.",
     "anh": 87813,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 10 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Chụp hình, quay phim dưới nước</li>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Gói Tiêu chuẩn",
     "tieu_de": "Gói Tiêu chuẩn – 15 phút, có chụp hình",
     "nhan": "Có ảnh và video",
     "mo_ta": "Đi bộ dưới đáy biển 15 phút, cho cá ăn, combo chụp hình và quay phim.",
     "anh": 87819,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 15 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Combo chụp hình và quay phim dưới nước</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Gói VIP",
     "tieu_de": "Gói VIP – 20 phút",
     "nhan": "Lâu nhất",
     "mo_ta": "Đi bộ dưới đáy biển 20 phút, cho cá ăn, vũ điệu bong bóng, chụp hình và quay phim.",
     "anh": 87716,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 20 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Vũ điệu bong bóng dưới nước</li>\n<li>Combo chụp hình và quay phim dưới nước</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá dịch vụ đi bộ dưới đáy biển Seawalker (wiki 04.3), đối chiếu trang sản phẩm 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé đi bộ dưới đáy biển Seawalker bao nhiêu tiền?",
     "dap": "Vé Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút). Mọi khách cùng giá."
    },
    {
     "hoi": "Không biết bơi có đi bộ dưới đáy biển được không?",
     "dap": "Được. Khách đội mũ chuyên dụng và thở bình thường dưới nước, có thợ lặn đi kèm, không cần biết bơi."
    },
    {
     "hoi": "Trẻ em mấy tuổi được đi Seawalker?",
     "dap": "Seawalker nhận khách từ 4 đến 65 tuổi có sức khoẻ tốt. Người có bệnh tim mạch, hô hấp không nên tham gia."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ và điểm lặn:</strong> theo lịch tour cano đảo [CẦN KIỂM CHỨNG].</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Độ tuổi:</strong> từ 4 đến 65 tuổi, sức khoẻ tốt.</li>\n<li><strong>Sức khoẻ:</strong> không tham gia nếu có bệnh tim mạch, hô hấp vì áp suất thay đổi khi xuống nước.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ:</strong> theo chính sách thanh toán và hoàn huỷ của Rooty Trip.</li>\n</ul>"
  }
 },
 {
  "id": 286,
  "fields": {
   "field_rtvtq_dm_h1": "Vé tham quan Phú Quốc",
   "field_rtvtq_dm_banner": 87650,
   "field_rtvtq_dm_mo_dau": "Rooty Trip bán 6 vé tham quan chính ở Phú Quốc: cáp treo Hòn Thơm (từ 850.000 đ), Symphony of the Sea (từ 700.000 đ) và Seawalker (từ 1.250.000 đ) ở Nam đảo; VinWonders (từ 1.050.000 đ), Vinpearl Safari (từ 950.000 đ) và Grand World (từ 300.000 đ) ở Bắc đảo. Giá trên là giá người lớn theo bảng giá Sun World và Vinpearl, cập nhật 12/2026. Bạn chọn ngày, chọn gói và số khách ngay trên trang vé, thanh toán online và nhận mã QR qua email để quét tại cổng.",
   "field_rtvtq_dm_ve": [
    558,
    1524,
    1525,
    64149,
    58845,
    18337
   ],
   "field_rtvtq_dm_seo": "<h2>Giá vé tham quan Phú Quốc tháng 12/2026 là bao nhiêu?</h2>\n<p>Giá vé người lớn ở Phú Quốc tháng 12/2026 dao động từ 300.000 đ (show Tinh Hoa Việt Nam ở Grand World) đến 1.250.000 đ (Seawalker, gói trải nghiệm). Trẻ em cao 1 m đến dưới 1,4 m mua vé trẻ em, trẻ dưới 1 m được miễn phí ở các điểm của Sun World và Vinpearl.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">Vé</th><th scope=\"col\">Khu vực</th><th scope=\"col\">Người lớn</th><th scope=\"col\">Trẻ em 1 m – dưới 1,4 m</th></tr></thead>\n<tbody>\n<tr><td>Cáp treo Hòn Thơm 2 chiều</td><td>Nam đảo</td><td>850.000 đ</td><td>700.000 đ</td></tr>\n<tr><td>Symphony of the Sea (khán đài)</td><td>Nam đảo</td><td>700.000 đ</td><td>700.000 đ</td></tr>\n<tr><td>Seawalker, gói trải nghiệm</td><td>Nam đảo</td><td>1.250.000 đ</td><td>1.250.000 đ (từ 4 tuổi)</td></tr>\n<tr><td>VinWonders Phú Quốc</td><td>Bắc đảo</td><td>1.050.000 đ</td><td>800.000 đ</td></tr>\n<tr><td>Vinpearl Safari</td><td>Bắc đảo</td><td>950.000 đ</td><td>710.000 đ</td></tr>\n<tr><td>Grand World: show Tinh Hoa Việt Nam</td><td>Bắc đảo</td><td>300.000 đ</td><td>230.000 đ</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">Nguồn: bảng giá Rooty Trip (Sun World áp dụng từ 01/01/2026 và 08/11/2026; Vinpearl, Grand World từ 01/10/2026; Seawalker theo bảng giá nhà cung cấp), đối chiếu trang sản phẩm ngày 04/12/2026.</p>\n<h3>Một ngày ở Nam đảo nên đi vé gì?</h3>\n<p>Một ngày ở Nam đảo hợp nhất là đi cáp treo Hòn Thơm buổi sáng, về Ga Ánh Dương bằng chuyến chiều 15:30–17:30, rồi xem Symphony of the Sea lúc 19:30 ở Sunset Town. Vé cáp treo và vé Symphony đều tặng vé Cầu Hôn; vé thường vào Cầu Hôn từ 07:00 đến trước 17:30 hoặc sau 20:15, nên muốn ngắm hoàng hôn thì đứng ở bãi biển Sunset Town.</p>\n<h3>Một ngày ở Bắc đảo nên đi vé gì?</h3>\n<p>Ở Bắc đảo, gia đình có trẻ nhỏ thường đi Vinpearl Safari buổi sáng (mở cửa 09:00–16:00) rồi sang VinWonders buổi chiều bằng combo VinWonders + Safari 1 ngày, giá 1.500.000 đ người lớn. Buổi tối có thể ghé Grand World cùng khu Gành Dầu để xem Tinh Hoa Việt Nam hoặc chèo thuyền sông Venice.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "Đặt vé tham quan ở Rooty Trip nhận vé bằng cách nào?",
     "dap": "Sau khi thanh toán, Rooty Trip gửi mã QR qua email; bạn đưa mã QR trên điện thoại để quét tại cổng, không cần in vé giấy. Nếu chưa nhận được mã, gọi hoặc nhắn Zalo 088.606.8886 (08:00–22:00 hằng ngày)."
    },
    {
     "hoi": "Trẻ em bao nhiêu cm thì phải mua vé?",
     "dap": "Ở các điểm của Sun World và Vinpearl, trẻ dưới 1 m được miễn phí, trẻ cao 1 m đến dưới 1,4 m mua vé trẻ em, từ 1,4 m mua vé người lớn. Seawalker tính một giá cho mọi khách và chỉ nhận trẻ từ 4 tuổi."
    },
    {
     "hoi": "Vé đã mua có đổi ngày hoặc hoàn tiền được không?",
     "dap": "Vé cáp treo Hòn Thơm không hoàn, huỷ hay đổi sau khi mua; nếu Sun World tạm ngưng vì thời tiết hoặc sự cố bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền. Điều kiện từng vé ghi trong mục «Thông tin vận hành & Quy định» trên trang vé đó."
    },
    {
     "hoi": "Người cao tuổi có giá vé riêng không?",
     "dap": "VinWonders, Vinpearl Safari và Grand World có giá vé người cao tuổi (từ 60 tuổi, xuất trình CCCD hoặc hộ chiếu tại cổng); với vé vào cổng, giá cao tuổi bằng giá trẻ em. Bảng giá Sun World hiện không có giá cao tuổi riêng cho cáp treo Hòn Thơm và Symphony of the Sea."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "Giá theo bảng giá nhà cung cấp",
     "mo_ta": "Giá vé lấy từ bảng giá Sun World, Vinpearl và nhà cung cấp Seawalker, ghi rõ ngày áp dụng."
    },
    {
     "tieu_de": "Mã QR qua email",
     "mo_ta": "Thanh toán online, nhận mã QR qua email và quét tại cổng, không cần in vé."
    },
    {
     "tieu_de": "Hỗ trợ 08:00–22:00 hằng ngày",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Trần Hưng Đạo, Phú Quốc."
    }
   ]
  }
 },
 {
  "id": 30620,
  "fields": {
   "field_rtvtq_the_tieu_de": "Hon Thom round-trip cable car",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Cable car & water park",
   "field_rtvtq_the_goc": "Best seller",
   "field_rtvtq_the_nhan": "Free Kiss Bridge ticket\nIncludes Aquatopia and Exotica Park\nFree drink",
   "field_rtvtq_the_tick": "3 cable car runs a day, 15–30 minutes each way",
   "field_rtvtq_tim": "Hon Thom cable car ticket Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**See the An Thoi sea from the cable car cabin** running between Anh Duong station and Hon Thom island, about 15–30 minutes each way.\n**Play at Aquatopia water park and Exotica Park** on Hon Thom island, included in the ticket.\n**Free Kiss Bridge ticket** at Sunset Town plus **1 Sun KraftBeer** or another drink.\n**Get your QR code by email** after payment and scan it at the Anh Duong station gate, no printing needed.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Anh Duong station, An Thoi, Phu Quoc",
   "field_rtvtq_tra_loi": "<p>The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children (1 m to under 1.4 m tall); children under 1 m go free. The ticket covers the cable car from Anh Duong station (An Thoi) to Hon Thom island and back, entry to Aquatopia water park and Exotica Park, a free Kiss Bridge ticket and 1 drink.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Duration",
     "gia_tri": "Half day"
    },
    {
     "icon": "🎫",
     "nhan": "QR ticket",
     "gia_tri": "Sent by email, scan at the gate"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "Under 1 m free · 1 m – under 1.4 m child ticket"
    },
    {
     "icon": "🚡",
     "nhan": "Cable car schedule",
     "gia_tri": "3 runs a day, 15–30 minutes each way"
    }
   ],
   "field_rtvtq_nhan_nl": "Adult (1.4 m and taller)",
   "field_rtvtq_nhan_te": "Child (1 m – under 1.4 m)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Round-trip Cable Car",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "Hon Thom round-trip cable car ticket",
     "nhan": "Most popular",
     "mo_ta": "Round-trip cable car + Aquatopia + Exotica Park + free Kiss Bridge ticket and 1 drink.",
     "bao_gom": "<ul>\n<li>Round-trip cable car Anh Duong station – Hon Thom</li>\n<li>Entry to Aquatopia water park and Exotica Park</li>\n<li>Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Lunch buffet at Mango restaurant</li>\n<li>Transfer to Anh Duong station and transport on the island</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the Anh Duong station gate and take the 09:30–11:30 or 13:30–14:00 run</li>\n<li>Keep the code to scan for the return trip from Hon Thom station</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Round-trip Cable Car + Lunch buffet",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Hon Thom round-trip cable car + Mango lunch buffet combo",
     "nhan": "90,000 VND cheaper than buying separately",
     "mo_ta": "Round-trip cable car + Aquatopia + Exotica Park + Mango lunch buffet 11:00–14:30 + free Kiss Bridge ticket.",
     "bao_gom": "<ul>\n<li>Round-trip cable car Anh Duong station – Hon Thom</li>\n<li>Entry to Aquatopia and Exotica Park</li>\n<li>Lunch buffet at Mango restaurant (11:00–14:30)</li>\n<li>Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Anh Duong station and transport on the island</li>\n<li>Extra drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the Anh Duong station gate; take the morning run 09:30–11:30 to be in time for the buffet</li>\n<li>Show the code at Mango restaurant and keep it to scan for the return trip</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Listed prices follow the Sun World price list: cable car from 01/01/2026, Mango buffet from 13/11/2026. Operating hours and rules follow the rootytrip.com product page, checked on 04/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is the Hon Thom cable car ticket?",
     "dap": "The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children 1 m to under 1.4 m tall (Sun World price list from 01/01/2026). The round-trip combo with the Mango lunch buffet costs 1,150,000 VND for adults and 900,000 VND for children."
    },
    {
     "hoi": "Does the Hon Thom cable car ticket include Aquatopia water park?",
     "dap": "Yes. Both cable car packages include entry to Aquatopia water park and Exotica Park on Hon Thom island."
    },
    {
     "hoi": "How many cable car runs are there each day?",
     "dap": "The Hon Thom cable car runs 3 times a day between Anh Duong station (An Thoi) and Hon Thom island: morning 09:30–11:30, midday 13:30–14:00 and afternoon 15:30–17:30. Each way takes about 15–30 minutes."
    },
    {
     "hoi": "Can I cancel, get a refund or change the date of a Hon Thom cable car ticket?",
     "dap": "No. After payment the Hon Thom cable car ticket cannot be changed to another ticket type or date, and cancellation is charged 100%. If Sun World cancels for force majeure such as weather or a breakdown, you can choose another date or ask for a refund."
    },
    {
     "hoi": "Which cable car run should I take?",
     "dap": "Take the morning run (09:30–11:30) to have enough time for Aquatopia, Exotica Park and lunch, then come back on the afternoon run (15:30–17:30). The free Kiss Bridge ticket is valid before 17:30 or after 20:15, so take an early afternoon run back if you want to walk on the bridge the same day."
    },
    {
     "hoi": "Where is the Hon Thom cable car station?",
     "dap": "The departure station of the Hon Thom cable car is Anh Duong station in An Thoi, in the south of Phu Quoc, in the Sunset Town area. The ticket does not include transfers to the station."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Cable car:</strong> 3 runs a day: morning 09:30–11:30, midday 13:30–14:00, afternoon 15:30–17:30; about 15–30 minutes each way.</li>\n<li><strong>On the island:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, beach 09:30–16:00, Mango buffet 11:00–14:30.</li>\n<li><strong>Kiss Bridge ticket</strong> (Sunset Town): entry from 07:00 to before 17:30, or after 20:15.</li>\n<li><strong>Not allowed in the cabin:</strong> luggage longer than 80 cm or heavier than 30 kg, animals, prohibited goods, weapons, strong-smelling or frozen food, chemicals, flammable or explosive items.</li>\n<li><strong>Mango buffet</strong> is served 11:00–14:30 on Hon Thom island.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> full payment when booking; after payment the ticket type and date cannot be changed; cancellation is charged 100%; failed payments are refunded 100%. If Sun World cancels for force majeure (weather, breakdown), you can choose another date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 24136,
  "fields": {
   "field_rtvtq_dm_h1": "Phu Quoc attraction tickets",
   "field_rtvtq_dm_mo_dau": "Rooty Trip sells 6 main attraction tickets in Phu Quoc: the Hon Thom cable car (from 850,000 VND), Symphony of the Sea (from 700,000 VND) and Seawalker (from 1,250,000 VND) in the south of the island; VinWonders (from 1,050,000 VND), Vinpearl Safari (from 950,000 VND) and Grand World (from 300,000 VND) in the north. These are adult prices from the Sun World and Vinpearl price lists, updated 12/2026. Choose your date, package and number of guests on the ticket page, pay online and get a QR code by email to scan at the gate.",
   "field_rtvtq_dm_seo": "<h2>How much do Phu Quoc attraction tickets cost in December 2026?</h2>\n<p>Adult tickets in Phu Quoc in December 2026 range from 300,000 VND (Essence of Vietnam show at Grand World) to 1,250,000 VND (Seawalker, experience package). Children 1 m to under 1.4 m tall buy a child ticket, and children under 1 m go free at Sun World and Vinpearl attractions.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">Ticket</th><th scope=\"col\">Area</th><th scope=\"col\">Adult</th><th scope=\"col\">Child 1 m – under 1.4 m</th></tr></thead>\n<tbody>\n<tr><td>Hon Thom round-trip cable car</td><td>South island</td><td>850,000 VND</td><td>700,000 VND</td></tr>\n<tr><td>Symphony of the Sea (grandstand)</td><td>South island</td><td>700,000 VND</td><td>700,000 VND</td></tr>\n<tr><td>Seawalker, experience package</td><td>South island</td><td>1,250,000 VND</td><td>1,250,000 VND (from age 4)</td></tr>\n<tr><td>VinWonders Phu Quoc</td><td>North island</td><td>1,050,000 VND</td><td>800,000 VND</td></tr>\n<tr><td>Vinpearl Safari</td><td>North island</td><td>950,000 VND</td><td>710,000 VND</td></tr>\n<tr><td>Grand World: Essence of Vietnam show</td><td>North island</td><td>300,000 VND</td><td>230,000 VND</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">Source: Rooty Trip price list (Sun World from 01/01/2026 and 08/11/2026; Vinpearl, Grand World from 01/10/2026; Seawalker per supplier price list), checked against the product pages on 04/12/2026.</p>\n<h3>Which tickets suit a day in the south of Phu Quoc?</h3>\n<p>The best day in the south is the Hon Thom cable car in the morning, back to Anh Duong station on the 15:30–17:30 run, then Symphony of the Sea at 19:30 in Sunset Town. Both the cable car and Symphony tickets come with a free Kiss Bridge ticket; a regular ticket enters the Kiss Bridge from 07:00 to before 17:30 or after 20:15, so watch the sunset from Sunset Town beach.</p>\n<h3>Which tickets suit a day in the north of Phu Quoc?</h3>\n<p>In the north, families with young children usually visit Vinpearl Safari in the morning (open 09:00–16:00) and VinWonders in the afternoon with the VinWonders + Safari 1-day combo, 1,500,000 VND per adult. In the evening you can stop at Grand World in the same Ganh Dau area for the Essence of Vietnam show or a gondola ride on the Venice river.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "How do I receive tickets booked with Rooty Trip?",
     "dap": "After payment, Rooty Trip sends a QR code by email; show the QR code on your phone to scan at the gate, no paper ticket needed. If you have not received the code, call or message WhatsApp / Zalo 088.606.8886 (08:00–22:00 daily)."
    },
    {
     "hoi": "From what height do children need a ticket?",
     "dap": "At Sun World and Vinpearl attractions, children under 1 m go free, children 1 m to under 1.4 m buy a child ticket, and from 1.4 m an adult ticket. Seawalker has one price for all guests and only accepts children from age 4."
    },
    {
     "hoi": "Can I change the date or get a refund after buying?",
     "dap": "Hon Thom cable car tickets cannot be refunded, cancelled or changed after purchase; if Sun World suspends operations because of weather or force majeure, you can choose another date or ask for a refund. The conditions for each ticket are listed under “Operating information & rules” on its page."
    },
    {
     "hoi": "Are there senior prices?",
     "dap": "VinWonders, Vinpearl Safari and Grand World have senior prices (60 and over, show your ID card or passport at the gate); for entry tickets the senior price equals the child price. The Sun World price list currently has no separate senior price for the Hon Thom cable car or Symphony of the Sea."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "Prices from supplier price lists",
     "mo_ta": "Ticket prices come from the Sun World, Vinpearl and Seawalker price lists, with the date they apply from."
    },
    {
     "tieu_de": "QR code by email",
     "mo_ta": "Pay online, get a QR code by email and scan it at the gate, no printing needed."
    },
    {
     "tieu_de": "Support 08:00–22:00 daily",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc."
    }
   ]
  }
 },
 {
  "id": 24348,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders Phu Quoc",
   "field_rtvtq_thoi_gian": "Full day",
   "field_rtvtq_the_loai": "Theme park",
   "field_rtvtq_the_goc": "Family favourite",
   "field_rtvtq_the_nhan": "Free Teddy Bear Museum ticket\nVinWonders + Safari 1-day combo available",
   "field_rtvtq_the_tick": "Open 09:00–21:00, last entry 19:00",
   "field_rtvtq_tim": "VinWonders Phu Quoc theme park ticket"
  }
 },
 {
  "id": 24349,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari Phu Quoc",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Open-range safari park",
   "field_rtvtq_the_goc": "Family favourite",
   "field_rtvtq_the_nhan": "Free Teddy Bear Museum ticket",
   "field_rtvtq_the_tick": "Over 150 animal species, bus ride through the open zone",
   "field_rtvtq_tim": "Vinpearl Safari Phu Quoc zoo ticket"
  }
 },
 {
  "id": 64150,
  "fields": {
   "field_rtvtq_the_tieu_de": "Symphony of the Sea show",
   "field_rtvtq_thoi_gian": "Evening",
   "field_rtvtq_the_loai": "Fireworks show on the sea",
   "field_rtvtq_the_goc": "Night show",
   "field_rtvtq_the_nhan": "Free Kiss Bridge ticket\nFree drink and popcorn",
   "field_rtvtq_the_tick": "Main show 19:30–20:05 at Sunset Town",
   "field_rtvtq_tim": "Symphony of the Sea fireworks show Sunset Town ticket"
  }
 },
 {
  "id": 58846,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World Phu Quoc",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Night town & live show",
   "field_rtvtq_the_goc": "Night show",
   "field_rtvtq_the_nhan": "Venice river gondola\nTeddy Bear Museum",
   "field_rtvtq_the_tick": "Big evening show 20:15–21:00",
   "field_rtvtq_tim": "Grand World Phu Quoc Essence of Vietnam Teddy Bear Museum Venice ticket"
  }
 },
 {
  "id": 30479,
  "fields": {
   "field_rtvtq_the_tieu_de": "Seawalker underwater walk",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Underwater sea walk",
   "field_rtvtq_the_goc": "Sea experience",
   "field_rtvtq_the_nhan": "No swimming needed\nAges 4 to 65",
   "field_rtvtq_the_tick": "10–20 minutes on the seabed, depending on package",
   "field_rtvtq_tim": "Seawalker underwater walk coral ticket"
  }
 }
]
RTVTQ
	, true );
	$log    = array();
	foreach ( $data as $muc ) {
		$pid = (int) $muc['id'];
		if ( ! get_post( $pid ) ) {
			$log[] = 'KHÔNG THẤY bài ' . $pid;
			continue;
		}
		foreach ( $muc['fields'] as $key => $val ) {
			$ngan = str_replace( 'field_rtvtq_', '', $key );
			if ( $chi && ! in_array( (string) $pid, $chi, true ) && ! in_array( $pid . ':' . $ngan, $chi, true ) ) {
				continue;
			}
			$cu = get_field( $key, $pid, false );
			if ( ! $ghi_de && ! empty( $cu ) ) {
				$log[] = $pid . ' · ' . $key . ': giữ nguyên (đã có)';
				continue;
			}
			update_field( $key, $val, $pid );
			$log[] = $pid . ' · ' . $key . ': đã ghi';
		}
	}
	wp_die( '<h1>Nạp nội dung vé tham quan</h1><pre>' . esc_html( implode( "\n", $log ) ) . '</pre>', 'Rooty · Nạp nội dung vé', array( 'response' => 200 ) );
} );
