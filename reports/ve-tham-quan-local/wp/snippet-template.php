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
	'rt_vtq_dat_bat', 'rt_vtq_dat_truoc', 'rt_vtq_dat_gio', 'rt_vtq_diem', 'rt_vtq_ngung', 'rt_vtq_dm_banner', 'rt_vtq_dm_banner_them', 'rt_vtq_dm_ve', 'rt_vtq_bai_cd' );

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
			'Hiển thị {a} / {b} vé' => 'Showing {a} / {b} tickets', 'Đại lý chính thức Sun Group & Vingroup' => 'Official agent of Sun Group & Vingroup', 'Loại vé đang bán' => 'Tickets on sale', 'Nhận vé qua email' => 'Tickets sent by email', 'Giá cập nhật' => 'Prices updated', 'Khu vực' => 'Area', 'Loại hình' => 'Type', 'Từ khóa' => 'Keyword', 'Tất cả ({n} vé)' => 'All ({n} tickets)', 'Nam Đảo ({n})' => 'South island ({n})', 'Bắc Đảo ({n})' => 'North island ({n})', 'Show buổi tối ({n})' => 'Night shows ({n})', 'Tất cả loại vé' => 'All ticket types', 'VD: Hòn Thơm, Safari' => 'e.g. Hon Thom, Safari', 'Tìm vé ngay →' => 'Find tickets →', 'Vé Nam Đảo' => 'South island tickets', 'Vé Bắc Đảo' => 'North island tickets', 'Cáp treo Hòn Thơm ({n})' => 'Hon Thom cable car ({n})', 'Công viên chủ đề & Safari ({n})' => 'Theme parks & Safari ({n})', 'Show & pháo hoa ({n})' => 'Shows & fireworks ({n})', 'Biển & check-in ({n})' => 'Sea & photo spots ({n})', 'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.' => 'No matching tickets. Clear the filter or try another name.',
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
			'Tổng tiền thanh toán:' => 'Total:', 'Tóm tắt đơn hàng' => 'Order summary', 'Ngày: {d}' => 'Date: {d}', 'Chưa chọn ngày' => 'No date selected', 'Thanh toán ngay' => 'Pay now', 'Dữ liệu sẽ gửi:' => 'Data to be sent:',
			'Ảnh trước' => 'Previous image', 'Ảnh sau' => 'Next image', 'Chọn ảnh' => 'Choose image', 'Xem ảnh' => 'Image viewer', 'Đóng ảnh' => 'Close image',
			'Điểm nổi bật trải nghiệm' => 'Experience highlights', 'Giá từ' => 'From', 'Chọn gói vé & Đặt ngay ▾' => 'Choose a package & Book ▾',
			'Chọn gói {x}' => 'Choose your {x} package',
			'Ngưng bán' => 'Not available', 'Liên hệ Rooty Trip' => 'Contact Rooty Trip',
			'Dịch vụ này hiện ngưng bán. Vui lòng chọn dịch vụ khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.' => 'This service is currently not available. Please choose another one or contact Rooty Trip (+84 886 068 886) for advice.',
			'Vé này hiện ngưng bán. Vui lòng chọn vé khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.' => 'This ticket is currently not available. Please choose another ticket or contact Rooty Trip (+84 886 068 886) for advice.',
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
			'Chọn cách thanh toán' => 'Choose a payment method', 'Thẻ qua OnePay' => 'Card via OnePay', '+3% phí thanh toán' => '+3% payment fee', 'ATM nội địa' => 'Vietnam ATM card', 'Chuyển khoản ngân hàng' => 'Bank transfer', 'Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.' => 'Scan VietQR. Confirmed once Rooty Trip receives the payment.', 'Phí thanh toán OnePay (3%)' => 'OnePay payment fee (3%)', 'Chọn ngày từ {a} đến {b}.' => 'Please choose a date from {a} to {b}.',
			'Đang chuyển sang trang thanh toán…' => 'Taking you to payment…',
			'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.' => 'Please complete the check below; you will be taken to payment automatically.',
			'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.' => 'Your booking details could not be sent. Please check the fields in the form that just opened.',
			'Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.' => 'We could not create your booking. Please tap «Pay now» again or call / WhatsApp +84 886 068 886 so Rooty Trip can hold your spot.', 'Gói không bán vào ngày đã chọn' => 'Not available on the selected date',
		),
	);
	static $them = null;
	if ( null === $them ) {
		$them = (array) json_decode( <<<'RTVTQ'
/*UI*/
RTVTQ
		, true );
	}
	return ( $bang[ $ngu ] ?? array() ) + ( $them[ $ngu ] ?? array() );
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
			array( 'key' => $k( 'ngung' ), 'label' => 'Ngưng bán', 'name' => 'rt_vtq_ngung', 'type' => 'true_false', 'ui' => 1,
				'ui_on_text' => 'Ngưng bán', 'ui_off_text' => 'Đang bán',
				'instructions' => 'Bật: trang vé và thẻ ở trang danh mục hiện «Ngưng bán», khách không chọn gói / thanh toán được (máy chủ cũng chặn). Áp cho mọi ngôn ngữ, chỉ bật ở bản tiếng Việt.' ),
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
			array( 'key' => $k( 'nhan_ct' ), 'label' => 'Nhãn người cao tuổi', 'name' => 'rt_vtq_nhan_ct', 'type' => 'text', 'placeholder' => 'Người cao tuổi (từ 60 tuổi)', 'wrapper' => $w( 25 ) ),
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
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $s ) ), function ( $d ) {
		return '' !== $d && false === mb_stripos( $d, 'CẦN KIỂM CHỨNG' );
	} ) );
}

/** Bỏ mục / đoạn còn ghi «[CẦN KIỂM CHỨNG]» trước khi hiện cho khách (ghi chú nội bộ, chỉ thấy trong CMS). */
function rooty_vtq_an_kc( $html ) {
	if ( false === mb_stripos( $html, 'CẦN KIỂM CHỨNG' ) ) {
		return $html;
	}
	$html = preg_replace( '#<(li|p)\b[^>]*>(?:(?!</\1>).)*CẦN KIỂM CHỨNG(?:(?!</\1>).)*</\1>\s*#isu', '', $html );
	$html = preg_replace( '#<(ul|ol)\b[^>]*>\s*</\1>#iu', '', $html );
	return trim( $html );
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
		return rooty_vtq_an_kc( wp_kses_post( wpautop( $s ) ) );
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
	$chi_vi   = array( 'gallery', 'the_anh', 'khu_vuc', 'gia_tu', 'mot_gia', 'pt_lich', 'dat_bat', 'dat_truoc', 'dat_gio', 'diem', 'ngung', 'gia_note',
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
			foreach ( array( 'nl', 'te', 'ct', 'ct_theo_nl', 'lich', 'thu' ) as $x ) {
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
		// Gói chưa nhập giá người cao tuổi → vẫn cho chọn khách từ 60 tuổi, tính bằng giá người lớn (chị Hân 19/12/2026)
		$r['ct_theo_nl'] = ! $r['ct'] && $r['nl'];
		if ( $r['ct_theo_nl'] ) {
			$r['ct'] = $r['nl'];
		}
		$r['khop']    = isset( $gia[ $ten ] );
		$out[]        = $r;
	}
	return $out;
}

/** Ô «Ngưng bán» (tab ①, theo bản tiếng Việt) — chị Hân 29/12/2026. */
function rooty_vtq_ngung( $pid ) {
	return function_exists( 'get_field' ) && (bool) rooty_vtq_f( 'rt_vtq_ngung', $pid );
}

/** «Ngưng bán» của bất kỳ sản phẩm nào (vé, tour trọn gói, combo, tour trong ngày), đọc ở bản tiếng Việt → áp cho mọi ngôn ngữ, cả trang giao diện cũ. */
function rooty_sp_ngung( $pid ) {
	if ( ! function_exists( 'get_field' ) || 'product' !== get_post_type( $pid ) ) {
		return false;
	}
	$vi = (int) apply_filters( 'wpml_object_id', (int) $pid, 'product', true, 'vi' ) ?: (int) $pid;
	foreach ( array( 'rt_vtq_ngung', 'rt_tg_ngung', 'rt_cb_ngung', 'rt_bt_ngung' ) as $n ) {
		if ( get_field( $n, $vi ) ) {
			return true;
		}
	}
	return false;
}

// Trang sản phẩm giao diện cũ (theme) đang bật «Ngưng bán»: ẩn «Thanh toán ngay», hiện thông báo (giữ nút «Tư vấn»)
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) || ! rooty_sp_ngung( get_queried_object_id() ) ) {
		return;
	}
	?>
<style>.m-contact-product[data-action="checkout"]{display:none!important}.rt-ngung-cu{margin:0 0 10px;padding:10px 12px;border-radius:10px;background:#fef3f2;border:1px solid #fecdca;color:#b42318;font-size:14px;line-height:1.5;font-weight:600}</style>
<script>(function () {
	document.querySelectorAll('.m-contact-product[data-action="checkout"]').forEach(function (b) {
		if (b.closest('.rt-theme-bridge') || b.parentNode.querySelector('.rt-ngung-cu')) return;
		var p = document.createElement('p');
		p.className = 'rt-ngung-cu';
		p.textContent = <?php echo wp_json_encode( rooty_vtq_t( 'Dịch vụ này hiện ngưng bán. Vui lòng chọn dịch vụ khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.' ) ); ?>;
		b.parentNode.insertBefore(p, b);
	});
})();</script>
	<?php
}, 30 );

// Lưu sản phẩm (bản tiếng Việt) → xoá cache WP Rocket của các bản dịch và trang danh mục vé / tour trọn gói / combo, để «Ngưng bán» hiện ngay ở mọi ngôn ngữ
add_action( 'acf/save_post', function ( $id ) {
	if ( ! is_numeric( $id ) || 'product' !== get_post_type( (int) $id ) || ! function_exists( 'rocket_clean_post' ) ) {
		return;
	}
	$trid = apply_filters( 'wpml_element_trid', null, (int) $id, 'post_product' );
	foreach ( (array) apply_filters( 'wpml_get_element_translations', null, $trid, 'post_product' ) as $t ) {
		if ( ! empty( $t->element_id ) && (int) $t->element_id !== (int) $id ) {
			rocket_clean_post( (int) $t->element_id );
		}
	}
	foreach ( array( ROOTY_VTQ_TRANG, 2496, 293 ) as $trang ) {
		foreach ( (array) apply_filters( 'wpml_get_element_translations', null, apply_filters( 'wpml_element_trid', null, $trang, 'post_page' ), 'post_page' ) as $t ) {
			if ( ! empty( $t->element_id ) ) {
				rocket_clean_post( (int) $t->element_id );
			}
		}
	}
}, 30 );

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
	$dem_khu  = array( 'nam' => 0, 'bac' => 0, 'show' => 0 );
	$dem_loai = array(); // nhóm loại vé: cap · park · show · bien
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
		foreach ( $kv as $k ) {
			if ( isset( $dem_khu[ $k ] ) ) {
				$dem_khu[ $k ]++;
			}
		}
		// Nhóm loại vé như mẫu netlify (4 nhóm), xét theo «Loại vé (trên thẻ)» của bản tiếng Việt → giống nhau ở mọi ngôn ngữ
		$loai_vi = function_exists( 'get_field' ) ? (string) get_field( 'rt_vtq_the_loai', rooty_vtq_goc( $pid ) ) : '';
		$loai    = preg_match( '/cáp treo/iu', $loai_vi ) ? 'cap' : ( preg_match( '/công viên chủ đề|vườn thú|safari/iu', $loai_vi ) ? 'park' : ( preg_match( '/show/iu', $loai_vi ) ? 'show' : 'bien' ) );
		$dem_loai[ $loai ] = ( $dem_loai[ $loai ] ?? 0 ) + 1;
		$the  .= '<li data-order="' . $i . '" data-name="' . esc_attr( $ten . ' ' . $g( 'rt_vtq_tim' ) ) . '" data-tags="' . esc_attr( implode( ' ', $kv ) ) . '" data-loai="' . esc_attr( $loai ) . '" data-price="' . (int) $gia . '">'
			. '<a class="rt-card" href="' . esc_url( $link ) . '">'
			. '<div class="rt-card-img">' . $anh . ( $badge ? '<span class="rt-badge"><span aria-hidden="true">📍</span> ' . esc_html( $badge ) . '</span>' : '' ) . ( $goc ? '<span class="rt-hot">' . esc_html( $goc ) . '</span>' : '' ) . '</div>'
			. '<div class="rt-card-body">'
			. ( $g( 'rt_vtq_the_loai' ) ? '<p class="rt-cat">' . esc_html( $g( 'rt_vtq_the_loai' ) ) . '</p>' : '' )
			. '<h2>' . esc_html( $ten ) . '</h2>'
			. ( $tags ? '<p class="rt-tags">' . $tags . '</p>' : '' )
			. ( $tick ? '<p class="rt-perk">✓ ' . esc_html( $tick ) . '</p>' : '' )
			. '</div>'
			. '<div class="rt-card-foot"><p class="rt-from">' . ( rooty_vtq_ngung( $pid ) ? '<strong class="rt-ngung">' . rooty_vtq_t( 'Ngưng bán' ) . '</strong>' : '<small>' . rooty_vtq_t( 'Chỉ từ' ) . '</small><strong>' . ( $gia ? rooty_vtq_tien( $gia ) : rooty_vtq_t( 'Liên hệ' ) ) . '</strong>' ) . '</p><span class="rt-card-cta">' . rooty_vtq_t( 'Xem chi tiết →' ) . '</span></div>'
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
      <p class="rt-hero-badge"><span aria-hidden="true">🎟️</span> <?php echo esc_html( rooty_vtq_t( 'Đại lý chính thức Sun Group & Vingroup' ) ); ?></p>
      <h1><?php echo esc_html( $f( 'rt_vtq_dm_h1' ) ?: get_the_title( $page_id ) ); ?></h1>
      <p class="rt-lead"><?php echo esc_html( $f( 'rt_vtq_dm_mo_dau' ) ); ?></p>
      <ul class="rt-hero-stats">
        <li><strong><?php echo (int) $n; ?></strong><span><?php echo esc_html( rooty_vtq_t( 'Loại vé đang bán' ) ); ?></span></li>
        <li><strong>QR</strong><span><?php echo esc_html( rooty_vtq_t( 'Nhận vé qua email' ) ); ?></span></li>
        <li><strong><?php echo esc_html( get_the_modified_date( 'm/Y', $page_id ) ); ?></strong><span><?php echo esc_html( rooty_vtq_t( 'Giá cập nhật' ) ); ?></span></li>
      </ul>
    </div>
  </header>
  <div class="rt-wrap">
    <form class="rt-filter rt-usb" role="search" onsubmit="return false">
      <div class="rt-usb-o"><label for="rt-o-khu"><span aria-hidden="true">📍</span> <?php echo esc_html( rooty_vtq_t( 'Khu vực' ) ); ?></label>
        <select id="rt-o-khu">
          <option value="all"><?php echo esc_html( rooty_vtq_t( 'Tất cả ({n} vé)', array( 'n' => $n ) ) ); ?></option>
          <?php foreach ( array( 'nam' => 'Nam Đảo ({n})', 'bac' => 'Bắc Đảo ({n})', 'show' => 'Show buổi tối ({n})' ) as $k => $nh ) : if ( $dem_khu[ $k ] ) : ?>
          <option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( rooty_vtq_t( $nh, array( 'n' => $dem_khu[ $k ] ) ) ); ?></option>
          <?php endif; endforeach; ?>
        </select></div>
      <div class="rt-usb-o"><label for="rt-o-loai"><span aria-hidden="true">🎟️</span> <?php echo esc_html( rooty_vtq_t( 'Loại hình' ) ); ?></label>
        <select id="rt-o-loai">
          <option value="all"><?php echo esc_html( rooty_vtq_t( 'Tất cả loại vé' ) ); ?></option>
          <?php foreach ( array( 'cap' => 'Cáp treo Hòn Thơm ({n})', 'park' => 'Công viên chủ đề & Safari ({n})', 'show' => 'Show & pháo hoa ({n})', 'bien' => 'Biển & check-in ({n})' ) as $k => $nh ) : if ( ! empty( $dem_loai[ $k ] ) ) : ?>
          <option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( rooty_vtq_t( $nh, array( 'n' => $dem_loai[ $k ] ) ) ); ?></option>
          <?php endif; endforeach; ?>
        </select></div>
      <div class="rt-usb-o"><label for="rt-search"><span aria-hidden="true">🔍</span> <?php echo esc_html( rooty_vtq_t( 'Từ khóa' ) ); ?></label>
        <input id="rt-search" type="search" placeholder="<?php echo esc_attr( rooty_vtq_t( 'VD: Hòn Thơm, Safari' ) ); ?>" autocomplete="off"></div>
      <button type="button" class="rt-usb-nut"><?php echo esc_html( rooty_vtq_t( 'Tìm vé ngay →' ) ); ?></button>
    </form>
    <div class="rt-ve-hang">
      <nav class="rt-pill-dm" aria-label="<?php echo esc_attr( rooty_vtq_t( 'Lọc theo khu vực' ) ); ?>">
        <a href="#rt-grid" data-khu="all" class="on" aria-current="true"><?php echo esc_html( rooty_vtq_t( 'Tất cả' ) ); ?></a>
        <?php if ( $dem_khu['nam'] ) : ?><a href="#rt-grid" data-khu="nam"><?php echo esc_html( rooty_vtq_t( 'Vé Nam Đảo' ) ); ?></a><?php endif; ?>
        <?php if ( $dem_khu['bac'] ) : ?><a href="#rt-grid" data-khu="bac"><?php echo esc_html( rooty_vtq_t( 'Vé Bắc Đảo' ) ); ?></a><?php endif; ?>
      </nav>
      <p class="rt-count" aria-live="polite"><?php echo esc_html( rooty_vtq_t( 'Hiển thị {a} / {b} vé', array( 'a' => $n, 'b' => $n ) ) ); ?></p>
    </div>
    <ul class="rt-grid" id="rt-grid"><?php echo $the; ?></ul>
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
/** Giá theo lịch của một gói: lịch riêng của gói trước, sau đó tăng/giảm % của cả vé (làm tròn 1.000 đ). Dùng cho trang và máy chủ tính giá. */
function rooty_vtq_lich_goi( $r, $pt_lich, $mot ) {
	$lich = array();
	foreach ( (array) ( $r['lich'] ?? array() ) as $l ) {
		if ( ! empty( $l['tu'] ) ) {
			// giá cao tuổi theo người lớn: ngày có giá riêng mà ô cao tuổi trống → lấy giá người lớn của ngày đó
			$ct_l   = (int) $l['ct'] ?: ( ! empty( $r['ct_theo_nl'] ) ? (int) $l['nl'] : 0 );
			$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'] ?: '9999-12-31', 'nl' => (int) $l['nl'], 'te' => $mot ? 0 : (int) $l['te'], 'ct' => $ct_l, 'ghi' => (string) $l['ghi'] );
		}
	}
	foreach ( $pt_lich as $l ) {
		$tinh = function ( $gia ) use ( $l ) {
			return $gia ? (int) ( round( $gia * ( 100 + (float) $l['pt'] ) / 100 / 1000 ) * 1000 ) : 0;
		};
		$ghi_pt = ( $l['pt'] > 0 ? '+' : '' ) . rtrim( rtrim( number_format( (float) $l['pt'], 1, ',', '' ), '0' ), ',' ) . '%';
		$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'] ?: '9999-12-31', 'nl' => $tinh( $r['nl'] ), 'te' => $mot ? 0 : $tinh( $r['te'] ), 'ct' => $tinh( $r['ct'] ),
			'ghi' => trim( $l['ghi'] ) ? trim( $l['ghi'] ) . ', ' . $ghi_pt : $ghi_pt );
	}
	return $lich;
}

/** Dòng «Tăng / giảm theo %» hợp lệ của vé. */
function rooty_vtq_pt_lich( $pid ) {
	$out = array();
	foreach ( (array) rooty_vtq_f( 'rt_vtq_pt_lich', $pid ) as $l ) {
		if ( is_array( $l ) && ! empty( $l['tu'] ) && is_numeric( $l['pt'] ) && 0 != $l['pt'] ) {
			$out[] = $l;
		}
	}
	return $out;
}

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
	$pt_lich = rooty_vtq_pt_lich( $pid );
	// Hạn đặt trước: bật/tắt theo từng vé
	$dat_truoc = $g( 'rt_vtq_dat_bat' ) ? max( 0, (int) $g( 'rt_vtq_dat_truoc' ) ) : 0;
	$dat_gio   = $g( 'rt_vtq_dat_bat' ) ? trim( (string) $g( 'rt_vtq_dat_gio' ) ) : '';
	$n_nl   = trim( (string) $g( 'rt_vtq_nhan_nl' ) ) ?: rooty_vtq_t( 'Người lớn (từ 1,4 m)' );
	$n_te   = trim( (string) $g( 'rt_vtq_nhan_te' ) ) ?: rooty_vtq_t( 'Trẻ em (1 m – dưới 1,4 m)' );
	$n_ct   = trim( (string) $g( 'rt_vtq_nhan_ct' ) ) ?: rooty_vtq_t( 'Người cao tuổi' ) . ( 'vi' === rooty_vtq_ngu() ? ' (từ 60 tuổi)' : ' (60+)' ); // chị Hân 19/12/2026
	$ghi    = trim( (string) $g( 'rt_vtq_ghi_chu_gia' ) ) ?: ( $mot ? '' : rooty_vtq_t( 'Dưới 1 m: miễn phí' ) );
	$ngung  = rooty_vtq_ngung( $pid );
	$goi_h  = '';
	foreach ( $goi as $j => $r ) {
		if ( $mot ) {
			$r['te'] = 0;
		}
		$i      = $j + 1;
		$td     = trim( (string) $r['tieu_de'] ) ?: $r['ten_goi'];
		$gia_ct = $r['ct'] && empty( $r['ct_theo_nl'] ) ? '<span>' . esc_html( rooty_vtq_t( 'Cao tuổi: {x}', array( 'x' => rooty_vtq_tien( $r['ct'] ) ) ) ) . '</span>' : '';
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
		$lich = rooty_vtq_lich_goi( $r, $pt_lich, $mot );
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
			. '<button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk' . $i . '-b"' . ( $ngung ? ' disabled' : '' ) . '>' . esc_html( $ngung ? rooty_vtq_t( 'Ngưng bán' ) : rooty_vtq_chu( 'chon', 'Chọn gói' ) ) . '</button></div>'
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
			// Chọn cách thanh toán như popup Tour trong ngày (chị Hân 31/12/2026)
			. '<div class="rt-tt"><p class="rt-tt-t">' . rooty_vtq_t( 'Chọn cách thanh toán' ) . '</p>'
			. '<label class="rt-tt-o"><input type="radio" name="cach_tt" value="onepay" checked><span class="rt-tt-ten">' . rooty_vtq_t( 'Thẻ qua OnePay' ) . '<small>' . rooty_vtq_t( '+3% phí thanh toán' ) . '</small></span>'
			. '<span class="rt-tt-the"><span class="visa">VISA</span><span class="mc"><i></i><i></i></span><span class="jcb">JCB</span><span class="amex">AMEX</span><span class="atm">' . rooty_vtq_t( 'ATM nội địa' ) . '</span></span></label>'
			. '<label class="rt-tt-o"><input type="radio" name="cach_tt" value="bacs"><span class="rt-tt-ten">' . rooty_vtq_t( 'Chuyển khoản ngân hàng' ) . '</span><span class="rt-tt-phu">' . rooty_vtq_t( 'Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.' ) . '</span></label></div>'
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
<main class="rt-ticket-v2 rt-ticket-detail<?php echo $ngung ? ' rt-ve-ngung' : ''; ?>" data-product-id="<?php echo (int) $pid; ?>"<?php if ( $g( 'rt_vtq_dat_bat' ) ) : ?> data-dat-truoc="<?php echo (int) $dat_truoc; ?>" data-dat-gio="<?php echo esc_attr( $dat_gio ); ?>"<?php endif; ?> data-t-chon="<?php echo esc_attr( rooty_vtq_chu( 'chon', 'Chọn gói' ) ); ?>" data-t-dang="<?php echo esc_attr( rooty_vtq_chu( 'dang', 'Đang chọn ✓' ) ); ?>">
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
        <?php if ( $ngung ) : ?>
        <p class="rt-ngung-tin" role="status"><?php echo esc_html( rooty_vtq_t( 'Vé này hiện ngưng bán. Vui lòng chọn vé khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.' ) ); ?></p>
        <div class="rt-price-cta">
          <p style="margin:0"><strong class="rt-ngung"><?php echo esc_html( rooty_vtq_t( 'Ngưng bán' ) ); ?></strong></p>
          <a class="rt-btn" href="tel:0886068886"><?php echo esc_html( rooty_vtq_t( 'Liên hệ Rooty Trip' ) ); ?></a>
        </div>
        <?php else : ?>
        <div class="rt-price-cta">
          <p style="margin:0"><small><?php echo esc_html( rooty_vtq_t( 'Giá từ' ) ); ?></small><strong><?php echo esc_html( $gia_tu ? rooty_vtq_tien( $gia_tu ) : rooty_vtq_t( 'Liên hệ' ) ); ?></strong></p>
          <a class="rt-btn" href="#chon-goi"><?php echo esc_html( rooty_vtq_chu( 'dat', 'Chọn gói vé & Đặt ngay ▾' ) ); ?></a>
        </div>
        <?php endif; ?>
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
/*POPUP*/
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
/*CSS*/
RTVTQ;
?>
</style>
<?php if ( 'vi' !== rooty_vtq_ngu() ) : ?><script>window.RT_VTQ_T = <?php echo wp_json_encode( rooty_vtq_bang_js() ); ?>;</script><?php endif; ?>
<script id="rt-ticket-js">
<?php echo <<<'RTVTQ'
/*JS*/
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
		loi: '<?php echo esc_js( rooty_vtq_t( 'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.' ) ); ?>',
		het: '<?php echo esc_js( rooty_vtq_t( 'Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.' ) ); ?>' };
	var bao = function (t) { msg.textContent = t; msg.hidden = !t; };
	var popup = document.querySelector('.m-buy-product-popup');
	var form = popup && popup.querySelector('form.wpcf7-form');
	// Lỗi → mở lại khung của theme để khách tự sửa (đường dự phòng)
	var mo_khung = function () { pay.disabled = false; bao(chu.loi); popup.classList.add('open'); };
	// Chưa tạo được đơn (máy chủ chậm / lỗi): không mở khung CF7 cũ — khung đó chỉ gửi email «Service Booking Request», không có đơn (chị Hân 31/12/2026)
	var khong_don = function () { pay.disabled = false; human.hidden = true; popup.classList.remove('open'); bao(chu.het); };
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
		// Cách thanh toán khách chọn → trang thanh toán của đơn tự chọn đúng cách và chuyển tiếp (WPCode #89528), giữ 10 phút
		if (book.elements.cach_tt) document.cookie = 'rtt_tt=' + book.elements.cach_tt.value + ';path=/;max-age=600;SameSite=Lax';
		bao(chu.di);
		popup.classList.remove('open');
		$(bridge).trigger('click');
		// Theme tạo đơn tạm (created_order_fake) xong thì mở khung → đóng ngay, tự gửi form
		var cho = 0;
		var doi = setInterval(function () {
			if (popup.classList.contains('open') || ++cho > 300) { // chờ tới 60 giây: web chậm thì tạo đơn có lúc quá 15 giây
				clearInterval(doi);
				popup.classList.remove('open');
				if (!form || !document.querySelector('.m-tour-class').getAttribute('data-payment-url')) { khong_don(); return; }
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

/* ---------- Máy chủ tính giá khi tạo đơn vé (chị Hân duyệt 19/12/2026, Rulebook mục 27) ----------
   Theme (controllers/product.class.php → created_order_fake) chỉ tính giá thường của gói theo tên gói, bỏ qua giá theo lịch,
   và tính 0 đ khi tên gói có ghép số khách cao tuổi. Với sản phẩm vé có «Gói vé» trong CMS, bước này chạy trước theme:
   tính lại giá theo ngày sử dụng từ CMS (giá gói, Giá theo lịch, % của vé, người cao tuổi), kiểm ngày bán / hạn đặt,
   rồi tạo đơn giống hệt theme. Không tin giá trình duyệt gửi. Sản phẩm khác: để theme xử lý như cũ.
   Tắt nhanh (về luồng theme): đặt ROOTY_VTQ_GIA_MAY_CHU = false. */
const ROOTY_VTQ_GIA_MAY_CHU = true;

function rooty_vtq_chuan( $s ) {
	return mb_strtolower( preg_replace( '/\s+/u', '', (string) $s ) );
}

/** Tính giá một lượt đặt vé. Trả mảng giá hoặc WP_Error. $ngay: Y-m-d. */
function rooty_vtq_tinh_gia( $pid, $combo, $ngay, $nl, $te, $ct ) {
	$goi = rooty_vtq_goi( $pid );
	$c   = rooty_vtq_chuan( $combo );
	$r   = null;
	foreach ( $goi as $x ) {
		$t = rooty_vtq_chuan( $x['ten_goi'] );
		if ( $c === $t || 0 === strpos( $c, $t . '·' ) ) {
			if ( ! $r || mb_strlen( $t ) > mb_strlen( rooty_vtq_chuan( $r['ten_goi'] ) ) ) {
				$r = $x;
			}
		}
	}
	if ( ! $r ) {
		return new WP_Error( 'goi', 'Không tìm thấy gói vé' );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $ngay ) ) {
		return new WP_Error( 'ngay', 'Ngày sử dụng không hợp lệ' );
	}
	$mot = (bool) rooty_vtq_f( 'rt_vtq_mot_gia', $pid );
	if ( $mot ) {
		$r['te'] = 0;
	}
	// Ngày sớm nhất theo giờ Việt Nam (giống trang): hôm nay + đặt trước tối thiểu, qua giờ chốt thì thêm 1 ngày
	$vn   = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
	$bay  = new DateTime( 'now', $vn );
	$hom  = $bay->format( 'Y-m-d' );
	$som  = 0;
	if ( rooty_vtq_f( 'rt_vtq_dat_bat', $pid ) ) {
		$som = max( 0, (int) rooty_vtq_f( 'rt_vtq_dat_truoc', $pid ) );
		$gio = trim( (string) rooty_vtq_f( 'rt_vtq_dat_gio', $pid ) );
		if ( $gio && $bay->format( 'H:i' ) >= $gio ) {
			$som++;
		}
	}
	$min = ( new DateTime( $hom, $vn ) )->modify( '+' . $som . ' day' )->format( 'Y-m-d' );
	$max = ( new DateTime( $hom, $vn ) )->modify( '+180 day' )->format( 'Y-m-d' );
	if ( $ngay < $min || $ngay > $max ) {
		return new WP_Error( 'han', 'Ngày sử dụng ngoài khoảng được đặt' );
	}
	$thu = array_map( 'intval', array_filter( (array) ( $r['thu'] ?? array() ), 'strlen' ) );
	if ( $thu && ! in_array( (int) ( new DateTime( $ngay, $vn ) )->format( 'w' ), $thu, true ) ) {
		return new WP_Error( 'thu', 'Gói không bán ngày này' );
	}
	$ky = null;
	foreach ( rooty_vtq_lich_goi( $r, rooty_vtq_pt_lich( $pid ), $mot ) as $l ) {
		if ( $l['tu'] <= $ngay && $ngay <= $l['den'] ) {
			$ky = $l;
			break;
		}
	}
	// Ô giá của khoảng ngày để trống → giá thường của gói (giống trang)
	$g_nl = (int) ( ( $ky && $ky['nl'] ) ? $ky['nl'] : $r['nl'] );
	$g_te = (int) ( ( $ky && $ky['te'] ) ? $ky['te'] : $r['te'] );
	$g_ct = (int) ( ( $ky && $ky['ct'] ) ? $ky['ct'] : $r['ct'] );
	$nl   = max( 0, min( 12, (int) $nl ) );
	$te   = $g_te ? max( 0, min( 12, (int) $te ) ) : 0;
	$ct   = $g_ct ? max( 0, min( 12, (int) $ct ) ) : 0;
	if ( ! $g_nl ) {
		return new WP_Error( 'gia', 'Gói chưa có giá, cần liên hệ' );
	}
	if ( $nl + $te + $ct < 1 || $nl < 1 ) {
		return new WP_Error( 'khach', 'Số khách không hợp lệ' );
	}
	return array( 'goi' => $r['ten_goi'], 'nl' => $g_nl, 'te' => $g_te, 'ct' => $g_ct, 'so_nl' => $nl, 'so_te' => $te, 'so_ct' => $ct,
		'tong' => $nl * $g_nl + $te * $g_te + $ct * $g_ct, 'ky' => $ky ? trim( $ky['ghi'] ) : '' );
}

function rooty_vtq_tao_don_ajax() {
	if ( ! ROOTY_VTQ_GIA_MAY_CHU || empty( $_POST['formData'] ) || ! function_exists( 'wc_create_order' ) ) {
		return;
	}
	$data = array();
	parse_str( wp_unslash( (string) $_POST['formData'] ), $data );
	$pid = (int) ( $data['proId'] ?? 0 );
	if ( ( $data['submitType'] ?? '' ) === 'checkout' && rooty_sp_ngung( $pid ) ) {
		wp_send_json_error( array( 'status' => rooty_vtq_t( 'Dịch vụ này hiện ngưng bán. Vui lòng chọn dịch vụ khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.' ) ) );
	}
	// Ngày khoá trong «Giá theo ngày đi» (chị Hân 31/12/2026): không tạo đơn, kể cả khi ai đó vẫn gửi ngày đó lên
	if ( ( $data['submitType'] ?? '' ) === 'checkout' && rooty_gnd_khoa( $pid, $data['typeCombo'] ?? '', $data['dateStart'] ?? '' ) ) {
		wp_send_json_error( array( 'status' => rooty_vtq_t( 'Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.' ) ) );
	}
	if ( ( $data['submitType'] ?? '' ) !== 'checkout' || 'product' !== get_post_type( $pid ) || ! rooty_vtq_goi( $pid ) ) {
		rooty_vtq_chan_0d( $data, $pid ); // tour / combo / vé cũ: theme tính giá, chỉ chặn đơn 0 đ
		return; // không phải vé giao diện mới → theme xử lý
	}
	$combo = sanitize_text_field( (string) ( $data['typeCombo'] ?? '' ) );
	// Số khách cao tuổi: trang ghép «· <nhãn>: N × giá» vào tên gói (theme chỉ nhận NL / TE); chỉ lấy N, giá tính lại
	$so_ct = preg_match( '/·[^·:]*:\s*(\d+)\s*×/u', $combo, $m ) ? (int) $m[1] : 0;
	$d     = trim( (string) ( $data['dateStart'] ?? '' ) );
	if ( preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $d, $x ) ) {
		$ngay = "$x[1]-$x[2]-$x[3]";
	} elseif ( preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $d, $x ) ) {
		$ngay = "$x[3]-$x[2]-$x[1]";
	} else {
		$ngay = '';
	}
	$gia = rooty_vtq_tinh_gia( $pid, $combo, $ngay, $data['qtyAdult'] ?? 0, $data['qtyChild'] ?? 0, $so_ct );
	if ( is_wp_error( $gia ) ) {
		wp_send_json_error( array( 'status' => $gia->get_error_message() ) );
	}
	$product = wc_get_product( $pid );
	$order   = wc_create_order( array( 'status' => 'pending' ) );
	$order->add_product( $product, 1 );
	$order->set_address( array( 'first_name' => 'billingname', 'email' => 'billing@email.com', 'phone' => 'billingphone' ), 'billing' ); // giống theme, form CF7 điền sau
	$order->calculate_totals();
	$order->save();
	$oid = $order->get_id();
	if ( get_current_user_id() ) {
		update_post_meta( $oid, '_customer_user', get_current_user_id() );
	}
	update_post_meta( $oid, 'is_checked', 'no' );
	$order = wc_get_order( $oid );
	$f     = function ( $n ) { return number_format( (int) $n, 0, ',', '.' ); };
	foreach ( $order->get_items() as $item ) {
		$loai = function_exists( 'get_field' ) ? get_field( 'type_single_product', $pid ) : '';
		$sc   = array( 'ticket' => 'VTQ', 'tour' => 'TO', 'hotel' => 'KS', 'combo' => 'CB' )[ $loai ] ?? '';
		$item->set_subtotal( $gia['tong'] );
		$item->set_total( $gia['tong'] );
		$item->calculate_taxes();
		$item->update_meta_data( 'm-code-product', 'RT' . $sc . wp_date( 'm' ) . wp_date( 'Y' ) . $oid );
		$item->update_meta_data( 'm-type-combo', $combo );
		$item->update_meta_data( 'm-qty-people', $gia['so_nl'] );
		$item->update_meta_data( 'm-price-people', $f( $gia['nl'] ) );
		if ( $gia['so_te'] ) {
			$item->update_meta_data( 'm-qty-child', $gia['so_te'] );
			$item->update_meta_data( 'm-price-child', $f( $gia['te'] ) );
		}
		if ( $gia['so_ct'] ) {
			$item->update_meta_data( 'm-qty-senior', $gia['so_ct'] );
			$item->update_meta_data( 'm-price-senior', $f( $gia['ct'] ) );
		}
		if ( $gia['ky'] ) {
			$item->update_meta_data( 'm-price-note', $gia['ky'] );
		}
		$item->update_meta_data( 'm-start-date', $d );
		$item->save();
	}
	$order->calculate_totals();
	$order->save();
	wp_send_json_success( array( 'status' => 'success', 'orderId' => $oid, 'payment_url' => $order->get_checkout_payment_url() ) );
}
/** Chốt chặn đơn 0 đ cho sản phẩm đi đường theme (chị Hân duyệt 19/12/2026): theme khớp tên gói khách gửi với tên gói
 *  trong ô «Loại gói dịch vụ»; không khớp (vd trình duyệt dịch «Tour ghép» thành «Group tour») hoặc gói chưa có giá thì
 *  theme tạo đơn 0 đ. Tính y như theme; tổng ≤ 0 → báo lỗi, không tạo đơn. */
function rooty_vtq_chan_0d( $data, $pid ) {
	if ( ( $data['submitType'] ?? '' ) !== 'checkout' || 'product' !== get_post_type( $pid ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$loai = (string) get_field( 'type_single_product', $pid );
	$rows = $loai ? get_field( 'type_product_' . $loai, $pid ) : null;
	if ( ! is_array( $rows ) || ! $rows ) {
		return;
	}
	$k   = 'type_product_' . $loai;
	$c   = rooty_vtq_chuan( $data['typeCombo'] ?? '' );
	$so  = function ( $v ) { return (int) str_replace( ',', '', (string) $v ); };
	$tim = null;
	foreach ( $rows as $r ) {
		if ( rooty_vtq_chuan( $r[ 'title_' . $k ] ?? '' ) === $c ) {
			$tim = $r;
			break;
		}
	}
	$tong = $tim ? (int) ( $data['qtyAdult'] ?? 0 ) * $so( $tim[ 'price_' . $k ] ?? 0 ) + (int) ( $data['qtyChild'] ?? 0 ) * $so( $tim[ 'price_child_' . $k ] ?? 0 ) + $so( $tim[ 'price_surcharge_' . $k ] ?? 0 ) : 0;
	if ( $tong <= 0 ) {
		wp_send_json_error( array( 'status' => $tim ? 'Gói chưa có giá, cần liên hệ' : 'Tên gói không khớp gói của sản phẩm' ) );
	}
}

/* Tên gói trên trang sản phẩm: không cho trình duyệt dịch (Chrome / Google Dịch) và trả lại tên gốc trước khi theme đọc để tạo đơn */
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	?>
<script nowprocket data-no-optimize="1">
(function () {
	var ds = document.querySelectorAll('.m-tour-class .text.m-tour');
	Array.prototype.forEach.call(ds, function (e) {
		if (e.closest('.rt-theme-bridge')) return;
		e.setAttribute('translate', 'no');
		e.classList.add('notranslate');
		e.setAttribute('data-rt-goc', e.innerHTML);
	});
	document.addEventListener('click', function (ev) {
		if (!ev.target.closest || !ev.target.closest('.m-contact-product')) return;
		Array.prototype.forEach.call(document.querySelectorAll('.m-tour[data-rt-goc]'), function (e) {
			if (e.innerHTML !== e.getAttribute('data-rt-goc')) e.innerHTML = e.getAttribute('data-rt-goc');
		});
	}, true);
})();
</script>
	<?php
}, 99 );
/* ---------- Giá tour theo ngày đi (chị Hân 19/12/2026) ----------
   Tour trong ngày đang dùng giao diện / luồng đặt của theme (giá = ô «Loại gói dịch vụ»). Khung «Giá theo ngày đi» trong trang
   sửa tour (chỉ nhập ở bản tiếng Việt): gói + khoảng ngày đi + giá NL / TE (giá web, đã trừ ưu đãi vé 1–4). Khách chọn ngày đi
   trong khoảng → trang tour đổi đơn giá và tổng; máy chủ sửa lại tiền đơn theo ngày đi sau khi theme tạo đơn, trước khi
   ưu đãi nhóm (#87044) trừ tiếp. Bản dịch dùng giá của bản tiếng Việt, khớp gói theo thứ tự gói trong theme. */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'        => 'group_rtgnd',
		'title'      => 'Rooty · Giá theo ngày đi (tour trong ngày)',
		'menu_order' => 1,
		'position'   => 'normal',
		'location'   => array( array( array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:tour-trong-ngay' ) ) ),
		'fields'     => array(
			array( 'key' => 'field_rtgnd', 'label' => 'Giá theo ngày đi', 'name' => 'rt_gnd', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm khoảng ngày',
				'instructions' => 'Chỉ nhập ở bản tiếng Việt (bản dịch tự dùng theo). Khách chọn ngày đi nằm trong khoảng (tính cả ngày đầu, ngày cuối) thì dùng giá này thay giá gói. Giá nhập là giá bán trên web (đã trừ ưu đãi vé 1–4); ưu đãi từ vé thứ 5 vẫn tự trừ thêm. «Đến ngày» để trống = từ «Từ ngày» trở đi. Ô giá để trống = giữ giá gói. Dòng trên được ưu tiên.',
				'sub_fields'   => array(
					array( 'key' => 'field_rtgnd_goi', 'label' => 'Gói (y hệt tên trong «Loại gói dịch vụ»)', 'name' => 'goi', 'type' => 'text', 'required' => 1, 'placeholder' => 'Tour ghép' ),
					array( 'key' => 'field_rtgnd_tu', 'label' => 'Từ ngày đi', 'name' => 'tu', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'required' => 1 ),
					array( 'key' => 'field_rtgnd_den', 'label' => 'Đến ngày đi (trống = trở đi)', 'name' => 'den', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1 ),
					array( 'key' => 'field_rtgnd_nl', 'label' => 'Người lớn (đ)', 'name' => 'nl', 'type' => 'number' ),
					array( 'key' => 'field_rtgnd_te', 'label' => 'Trẻ em (đ)', 'name' => 'te', 'type' => 'number' ),
					array( 'key' => 'field_rtgnd_ghi', 'label' => 'Ghi chú', 'name' => 'ghi', 'type' => 'text', 'placeholder' => 'vd: Giá mới từ 02/01/2027' ),
					// chị Hân 31/12/2026: dòng khoá = gói này không nhận đặt online các ngày trong khoảng (bỏ qua ô giá)
					array( 'key' => 'field_rtgnd_khoa', 'label' => 'Khoá ngày (không nhận đặt online)', 'name' => 'khoa', 'type' => 'true_false', 'ui' => 1 ),
				) ),
		),
	) );
} );

/** Gói trong ô theme của sản phẩm: tên + phụ thu (theo thứ tự). */
function rooty_gnd_goi_theme( $pid ) {
	if ( ! function_exists( 'get_field' ) ) {
		return array();
	}
	$loai = (string) get_field( 'type_single_product', $pid );
	$k    = 'type_product_' . $loai;
	$out  = array();
	foreach ( (array) ( $loai ? get_field( $k, $pid ) : array() ) as $r ) {
		if ( is_array( $r ) ) {
			$out[] = array( 'ten' => (string) ( $r[ 'title_' . $k ] ?? '' ), 'phu_thu' => (int) str_replace( ',', '', (string) ( $r[ 'price_surcharge_' . $k ] ?? 0 ) ) );
		}
	}
	return $out;
}

/** Khoảng giá theo ngày đi của từng gói (khoá = thứ tự gói trong theme), lấy từ bản tiếng Việt. */
function rooty_gnd_theo_goi( $pid ) {
	if ( ! function_exists( 'get_field' ) || ! function_exists( 'rooty_vtq_goc' ) ) {
		return array();
	}
	$goc  = rooty_vtq_goc( $pid );
	$dong = get_field( 'rt_gnd', $goc );
	if ( ! is_array( $dong ) || ! $dong ) {
		return array();
	}
	$idx = array();
	foreach ( rooty_gnd_goi_theme( $goc ) as $i => $g ) {
		$idx[ rooty_vtq_chuan( $g['ten'] ) ] = $i;
	}
	$out = array();
	foreach ( $dong as $r ) {
		$c = is_array( $r ) ? rooty_vtq_chuan( $r['goi'] ?? '' ) : '';
		if ( ! $c || empty( $r['tu'] ) || ! isset( $idx[ $c ] ) ) {
			continue;
		}
		$out[ $idx[ $c ] ][] = array( 'tu' => $r['tu'], 'den' => $r['den'] ?: '9999-12-31', 'nl' => (int) $r['nl'], 'te' => (int) $r['te'], 'ghi' => trim( (string) $r['ghi'] ), 'khoa' => ! empty( $r['khoa'] ) );
	}
	return $out;
}

/** Ngày đi (formData của theme) rơi vào dòng «Khoá ngày» của gói khách chọn → không nhận đặt online (chị Hân 31/12/2026). */
function rooty_gnd_khoa( $pid, $combo, $ds ) {
	$theo = $pid ? rooty_gnd_theo_goi( $pid ) : array();
	$ds   = trim( (string) $ds );
	$ngay = preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $ds, $x ) ? "$x[1]-$x[2]-$x[3]" : ( preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $ds, $x ) ? "$x[3]-$x[2]-$x[1]" : '' );
	if ( ! $theo || ! $ngay ) {
		return false;
	}
	$c = rooty_vtq_chuan( $combo );
	foreach ( rooty_gnd_goi_theme( $pid ) as $i => $g ) {
		if ( rooty_vtq_chuan( $g['ten'] ) !== $c ) {
			continue;
		}
		foreach ( (array) ( $theo[ $i ] ?? array() ) as $r ) {
			if ( $r['khoa'] && $r['tu'] <= $ngay && $ngay <= $r['den'] ) {
				return true;
			}
		}
	}
	return false;
}

// Đơn do theme tạo (created_order_fake) → sửa tiền theo ngày đi ở shutdown, ưu tiên 5 (trước ưu đãi nhóm #87044 ưu tiên 10)
add_action( 'woocommerce_new_order', function ( $oid ) {
	if ( wp_doing_ajax() && isset( $_POST['action'] ) && 'created_order_fake' === $_POST['action'] ) {
		$GLOBALS['rooty_gnd_order'] = (int) $oid;
	}
} );
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['rooty_gnd_order'] ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$d = array();
	parse_str( wp_unslash( (string) ( $_POST['formData'] ?? '' ) ), $d );
	$pid  = (int) ( $d['proId'] ?? 0 );
	$theo = $pid ? rooty_gnd_theo_goi( $pid ) : array();
	if ( ! $theo ) {
		return;
	}
	$goi = rooty_gnd_goi_theme( $pid );
	$c   = rooty_vtq_chuan( $d['typeCombo'] ?? '' );
	$i   = null;
	foreach ( $goi as $j => $g ) {
		if ( rooty_vtq_chuan( $g['ten'] ) === $c ) {
			$i = $j;
			break;
		}
	}
	if ( null === $i || empty( $theo[ $i ] ) ) {
		return;
	}
	$ds   = trim( (string) ( $d['dateStart'] ?? '' ) );
	$ngay = preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $ds, $x ) ? "$x[1]-$x[2]-$x[3]" : ( preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $ds, $x ) ? "$x[3]-$x[2]-$x[1]" : '' );
	$ky   = null;
	foreach ( $theo[ $i ] as $r ) {
		if ( $ngay && ! $r['khoa'] && $r['tu'] <= $ngay && $ngay <= $r['den'] ) {
			$ky = $r;
			break;
		}
	}
	$order = $ky ? wc_get_order( $GLOBALS['rooty_gnd_order'] ) : false;
	if ( ! $order || $order->get_meta( '_rooty_gnd' ) ) {
		return;
	}
	$so   = function ( $v ) { return (int) preg_replace( '/\D/', '', (string) $v ); };
	$q_nl = max( 0, (int) ( $d['qtyAdult'] ?? 0 ) );
	$q_te = max( 0, (int) ( $d['qtyChild'] ?? 0 ) );
	foreach ( $order->get_items() as $item ) {
		$g_nl = $ky['nl'] ? $ky['nl'] : $so( $item->get_meta( 'm-price-people' ) );
		$g_te = $ky['te'] ? $ky['te'] : $so( $item->get_meta( 'm-price-child' ) );
		$tong = $q_nl * $g_nl + $q_te * $g_te + $goi[ $i ]['phu_thu'];
		if ( $tong <= 0 ) {
			return;
		}
		$item->set_subtotal( $tong );
		$item->set_total( $tong );
		$item->update_meta_data( 'm-price-people', number_format( $g_nl, 0, ',', '.' ) );
		if ( $q_te ) {
			$item->update_meta_data( 'm-price-child', number_format( $g_te, 0, ',', '.' ) );
		}
		if ( $ky['ghi'] ) {
			$item->update_meta_data( 'm-price-note', $ky['ghi'] );
		}
		$item->save();
		break; // đơn tour 1 dòng
	}
	$order->calculate_totals();
	$order->update_meta_data( '_rooty_gnd', $ngay );
	$order->add_order_note( 'Giá theo ngày đi ' . $ngay . ( $ky['ghi'] ? ' (' . $ky['ghi'] . ')' : '' ) );
	$order->save();
}, 5 );

// Trang tour (giao diện theme): khách chọn ngày đi → đổi đơn giá các gói + ghi chú dưới ô ngày; theme tự tính lại tổng
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	$theo = rooty_gnd_theo_goi( get_the_ID() );
	if ( ! $theo ) {
		return;
	}
	$vi = 'vi' === rooty_vtq_ngu();
	?>
<script nowprocket data-no-optimize="1">
window.addEventListener('load', function () {
	var $ = window.jQuery, G = <?php echo wp_json_encode( $theo ); ?>, VI = <?php echo $vi ? 'true' : 'false'; ?>;
	if (!$ || !$('.m-tour-class').length) return;
	var ds = $('.m-tour-class .m-tour').filter(function () { return !$(this).closest('.rt-theme-bridge').length; });
	ds.each(function () { var t = $(this); t.data('rt-nl', t.attr('data-price') || ''); t.data('rt-te', t.attr('data-price-child') || ''); });
	var o = $('.m-date-start').first(), note = $('<p class="rt-gnd-note" style="margin:6px 0 0;font-size:13px;color:#266862;font-weight:600"></p>').hide();
	o.after(note);
	var ymd = function (v) {
		var m = String(v || '').match(/(\d{4})[\/-](\d{2})[\/-](\d{2})/); if (m) return m[1] + '-' + m[2] + '-' + m[3];
		m = String(v || '').match(/(\d{2})\/(\d{2})\/(\d{4})/); return m ? m[3] + '-' + m[2] + '-' + m[1] : '';
	};
	var tien = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
	var cu = null;
	function ap() {
		var d = ymd(o.val()), act = ds.filter(function () { return $(this).closest('.active').length; })[0], ghi = '';
		var k = d + '|' + (act ? ds.index(act) : -1);
		if (k === cu) return;
		cu = k;
		ds.each(function (i) {
			var t = $(this), ky = null;
			(G[i] || []).forEach(function (r) { if (!ky && !r.khoa && d && r.tu <= d && d <= r.den) ky = r; });
			var nl = ky && ky.nl ? ky.nl : t.data('rt-nl'), te = ky && ky.te ? ky.te : t.data('rt-te');
			t.attr('data-price', nl).data('price', nl === '' ? '' : Number(nl)).attr('data-price-child', te).data('price-child', te === '' ? '' : Number(te));
			if (ky && this === act) ghi = (VI ? 'Giá ngày đi ' : 'Price for ') + d.split('-').reverse().join('/') + ': ' + (VI ? 'người lớn ' : 'adult ') + tien(nl) + (te ? (VI ? ', trẻ em ' : ', child ') + tien(te) : '') + (ky.ghi ? ' · ' + ky.ghi : '');
			// ngày khoá của gói đang chọn (chị Hân 31/12/2026) — máy chủ cũng không tạo đơn
			if (this === act && d && (G[i] || []).some(function (r) { return r.khoa && r.tu <= d && d <= r.den; })) ghi = VI ? 'Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.' : 'Online booking is not available for this date. Please choose another date or call our hotline 088.606.8886.';
		});
		note.text(ghi).toggle(!!ghi);
		$('.m-tour-class .count-input').first().trigger('change');
	}
	o.on('change input', ap);
	$(document).on('click', '.m-tour-child-price', function () { setTimeout(ap, 50); });
	setInterval(ap, 600);
	ap();
});
</script>
	<?php
}, 99 );
add_action( 'wp_ajax_created_order_fake', 'rooty_vtq_tao_don_ajax', 1 );
add_action( 'wp_ajax_nopriv_created_order_fake', 'rooty_vtq_tao_don_ajax', 1 );

/* ---------- Nạp nội dung mẫu vào ô nhập (1 lần) ---------- */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_vtq_nap'] ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ghi_de = ! empty( $_GET['ghi_de'] );
	$chi    = empty( $_GET['chi'] ) ? array() : array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_GET['chi'] ) ) ) ); // vd &chi=558:noi_bat,1524
	$data   = json_decode( <<<'RTVTQ'
/*SEED*/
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

/* ---------- Bật / tắt giao diện mới hàng loạt (quản trị viên) ----------
 * /wp-admin/?rooty_vtq_bat=558,30620,286 → bật «Dùng giao diện vé mới» + xoá cache WP Rocket từng trang; thêm &tat=1 để tắt. */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_vtq_bat'] ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$bat = empty( $_GET['tat'] ) ? 1 : 0;
	$log = array();
	foreach ( array_filter( array_map( 'intval', explode( ',', sanitize_text_field( wp_unslash( $_GET['rooty_vtq_bat'] ) ) ) ) ) as $id ) {
		$loai = get_post_type( $id );
		if ( ! in_array( $loai, array( 'product', 'page' ), true ) ) {
			$log[] = $id . ': không phải sản phẩm / trang';
			continue;
		}
		update_field( 'product' === $loai ? 'field_rtvtq_bat_moi' : 'field_rtvtq_dm_bat_moi', $bat, $id );
		if ( function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $id );
		}
		$log[] = $id . ' · ' . get_the_title( $id ) . ': ' . ( $bat ? 'đã BẬT' : 'đã TẮT' ) . ' + xoá cache';
	}
	wp_die( '<h1>Giao diện vé mới</h1><pre>' . esc_html( implode( "\n", $log ) ) . '</pre>', 'Rooty · Bật giao diện vé', array( 'response' => 200 ) );
} );
