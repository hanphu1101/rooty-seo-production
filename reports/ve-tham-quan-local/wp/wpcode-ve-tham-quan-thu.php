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
{"ko": {"Tóm tắt đơn hàng": "주문 요약", "Ngày: {d}": "날짜: {d}", "Chưa chọn ngày": "날짜 미선택", "Cáp treo Hòn Thơm ({n})": "혼텀 케이블카 ({n})", "Công viên chủ đề & Safari ({n})": "테마파크 & 사파리 ({n})", "Show & pháo hoa ({n})": "쇼 & 불꽃놀이 ({n})", "Biển & check-in ({n})": "바다 & 포토 스폿 ({n})", "Đại lý chính thức Sun Group & Vingroup": "Sun Group & Vingroup 공식 대리점", "Loại vé đang bán": "판매 중인 티켓", "Nhận vé qua email": "이메일로 티켓 수령", "Giá cập nhật": "가격 업데이트", "Khu vực": "지역", "Loại hình": "유형", "Từ khóa": "키워드", "Tất cả ({n} vé)": "전체 ({n}개 티켓)", "Nam Đảo ({n})": "남부 섬 ({n})", "Bắc Đảo ({n})": "북부 섬 ({n})", "Show buổi tối ({n})": "야간 쇼 ({n})", "Tất cả loại vé": "모든 티켓 유형", "VD: Hòn Thơm, Safari": "예: 혼텀, 사파리", "Tìm vé ngay →": "티켓 찾기 →", "Vé Nam Đảo": "남부 섬 티켓", "Vé Bắc Đảo": "북부 섬 티켓", "Bắc đảo": "북부", "Nam đảo": "남부", "Chỉ từ": "최저", "Liên hệ": "문의하기", "Xem chi tiết →": "자세히 보기 →", "Ảnh banner {n}": "배너 이미지 {n}", "Trang chủ": "홈", "Vé tham quan": "입장권", "Tìm tên vé: Hòn Thơm, Safari, Seawalker…": "티켓 검색: 혼텀, 사파리, Seawalker…", "Tìm theo tên vé": "티켓 이름으로 검색", "Lọc theo khu vực": "지역별 필터", "Tất cả": "전체", "Show tối": "야간 쇼", "Sắp xếp": "정렬", "Sắp xếp: Mặc định": "정렬: 기본순", "Giá: thấp đến cao": "가격: 낮은 순", "Giá: cao đến thấp": "가격: 높은 순", "Hiển thị {a} / {b} vé": "티켓 {a} / {b}개 표시", "Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.": "맞는 티켓이 없습니다. 필터를 해제하거나 다른 이름으로 검색해 보세요.", "Câu hỏi thường gặp về vé tham quan Phú Quốc": "푸꾸옥 입장권 자주 묻는 질문", "Cam kết của Rooty Trip": "Rooty Trip의 약속", "Cẩm nang Phú Quốc nên đọc trước khi đi": "출발 전에 읽어 볼 푸꾸옥 가이드", "Giờ hoạt động / lịch chạy": "운영 시간 / 운행 일정", "Trẻ em và đối tượng": "어린이 및 이용 대상", "Hoàn, huỷ và đổi vé": "환불, 취소 및 변경", "Bớt 1 {x}": "{x} 1명 빼기", "Thêm 1 {x}": "{x} 1명 추가", "Người lớn (từ 1,4 m)": "성인(키 1.4 m 이상)", "Trẻ em (1 m – dưới 1,4 m)": "어린이(키 1 m – 1.4 m 미만)", "Người cao tuổi": "경로", "Dưới 1 m: miễn phí": "1 m 미만: 무료", "Cao tuổi: {x}": "경로: {x}", "Trẻ em: {x}": "어린이: {x}", "Bao gồm": "포함 사항", "Không bao gồm": "불포함 사항", "Cách sử dụng vé": "티켓 이용 방법", "Thông tin vận hành & quy định": "운영 정보 & 규정", "Chi tiết gói ▾": "패키지 상세 ▾", "Thu gọn ▴": "접기 ▴", "Giá thay đổi theo ngày": "날짜별로 가격이 다릅니다", "Bán: {x}": "판매: {x}", "Chọn gói": "선택", "Đang chọn ✓": "선택됨 ✓", "Ngày sử dụng vé": "이용일", "Chọn ngày sử dụng": "이용일 선택", "Hôm nay": "오늘", "Ngày mai": "내일", "Chưa chọn ngày sử dụng.": "이용일을 아직 선택하지 않았습니다.", "Số lượng khách": "인원", " / vé": " / 1매", " / vé · dưới 1 m miễn phí": " / 1매 · 1 m 미만 무료", "Họ và tên khách đặt": "예약자 이름", "Họ và tên khách đặt *": "예약자 이름 *", "Số điện thoại nhận vé": "전화번호", "Số điện thoại / Zalo *": "전화번호 / WhatsApp *", "Email nhận vé điện tử QR": "QR 전자 티켓 받을 이메일", "Email nhận vé QR *": "QR 티켓 받을 이메일 *", "Tổng tiền thanh toán:": "총 결제 금액:", "Thanh toán ngay": "지금 결제", "Dữ liệu sẽ gửi:": "전송할 정보:", "Ảnh trước": "이전 이미지", "Ảnh sau": "다음 이미지", "Chọn ảnh": "이미지 선택", "Xem ảnh": "이미지 보기", "Đóng ảnh": "이미지 닫기", "Điểm nổi bật trải nghiệm": "체험 하이라이트", "Giá từ": "최저가", "Chọn gói vé & Đặt ngay ▾": "패키지 선택 & 예약 ▾", "Chọn gói {x}": "{x} 패키지 선택", "Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.": "«패키지 상세»를 눌러 포함 내용을 확인하고, «선택»을 눌러 날짜와 인원을 고르세요.", "Câu hỏi thường gặp về {x}": "{x} 자주 묻는 질문", "T2": "월", "T3": "화", "T4": "수", "T5": "목", "T6": "금", "T7": "토", "CN": "일", "Xác nhận thông tin": "다음", "Nhập thông tin để hoàn tất đặt tour": "예약을 완료하려면 정보를 입력하세요", "Thông tin đặt tour": "예약 정보", "Người lớn": "성인", "Trẻ em": "어린이", "Tổng phụ thu": "추가 요금 합계", "Ngày khởi hành": "이용일", "Loại tour": "패키지", "Tổng tiền": "합계", "Chủ nhật": "일요일", "Thứ 2": "월요일", "Thứ 3": "화요일", "Thứ 4": "수요일", "Thứ 5": "목요일", "Thứ 6": "금요일", "Thứ 7": "토요일", "Vé này cần đặt trước": "사전 예약 필요:", " {n} ngày": " 이용 {n}일 전까지", ", chốt {g} hằng ngày": ", 매일 {g}(베트남 시간) 마감", ". Ngày sớm nhất: {d}.": ". 가장 빠른 이용일: {d}.", "Sớm nhất {d}": "최소 {d}부터", "{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.": "이 패키지는 {w}에는 판매하지 않습니다({t}만 판매). 다른 날짜를 선택해 주세요.", "Ngày sử dụng: {w}, {d}": "이용일: {w}, {d}", " · giá áp dụng {k}": " · {k} 적용 가격", "từ {d}": "{d}부터", "Chọn ngày sử dụng trước": "먼저 날짜를 선택하세요", "Đang chuyển sang trang thanh toán…": "결제 페이지로 이동 중…", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "아래 인증을 완료하면 결제 페이지로 자동 이동합니다.", "Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "예약 정보를 보내지 못했습니다. 방금 열린 창의 입력란을 다시 확인해 주세요.", "Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "예약을 생성하지 못했습니다. «지금 결제»를 다시 누르시거나 +84 886 068 886 으로 전화 / WhatsApp 주시면 Rooty Trip이 자리를 잡아 드립니다.", "Gói không bán vào ngày đã chọn": "선택한 날짜에는 판매하지 않는 패키지입니다", "Chọn cách thanh toán": "결제 방법 선택", "Thẻ qua OnePay": "OnePay 카드 결제", "+3% phí thanh toán": "+3% 결제 수수료", "ATM nội địa": "베트남 ATM 카드", "Chuyển khoản ngân hàng": "계좌 이체", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "VietQR을 스캔하세요. Rooty Trip이 입금을 확인하면 확정됩니다.", "Phí thanh toán OnePay (3%)": "OnePay 결제 수수료 (3%)", "Chọn ngày từ {a} đến {b}.": "{a}부터 {b}까지의 날짜를 선택해 주세요."}, "zh-hans": {"Tóm tắt đơn hàng": "订单摘要", "Ngày: {d}": "日期：{d}", "Chưa chọn ngày": "未选择日期", "Cáp treo Hòn Thơm ({n})": "香岛缆车（{n}）", "Công viên chủ đề & Safari ({n})": "主题乐园与野生动物园（{n}）", "Show & pháo hoa ({n})": "演出与烟花（{n}）", "Biển & check-in ({n})": "海上与打卡点（{n}）", "Đại lý chính thức Sun Group & Vingroup": "Sun Group 与 Vingroup 官方代理", "Loại vé đang bán": "在售门票", "Nhận vé qua email": "门票邮件发送", "Giá cập nhật": "价格更新", "Khu vực": "区域", "Loại hình": "类型", "Từ khóa": "关键词", "Tất cả ({n} vé)": "全部（{n} 张门票）", "Nam Đảo ({n})": "南岛（{n}）", "Bắc Đảo ({n})": "北岛（{n}）", "Show buổi tối ({n})": "夜间演出（{n}）", "Tất cả loại vé": "全部门票类型", "VD: Hòn Thơm, Safari": "例如：香岛、野生动物园", "Tìm vé ngay →": "查找门票 →", "Vé Nam Đảo": "南岛门票", "Vé Bắc Đảo": "北岛门票", "Bắc đảo": "岛北部", "Nam đảo": "岛南部", "Chỉ từ": "起价", "Liên hệ": "联系我们", "Xem chi tiết →": "查看详情 →", "Ảnh banner {n}": "横幅图片 {n}", "Trang chủ": "首页", "Vé tham quan": "景点门票", "Tìm tên vé: Hòn Thơm, Safari, Seawalker…": "搜索门票：Hon Thom、Safari、Seawalker…", "Tìm theo tên vé": "按门票名称搜索", "Lọc theo khu vực": "按区域筛选", "Tất cả": "全部", "Show tối": "夜间演出", "Sắp xếp": "排序", "Sắp xếp: Mặc định": "排序：默认", "Giá: thấp đến cao": "价格：从低到高", "Giá: cao đến thấp": "价格：从高到低", "Hiển thị {a} / {b} vé": "显示 {a} / {b} 张门票", "Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.": "没有符合条件的门票。请清除筛选或换个名称试试。", "Câu hỏi thường gặp về vé tham quan Phú Quốc": "富国岛景点门票常见问题", "Cam kết của Rooty Trip": "Rooty Trip 的承诺", "Cẩm nang Phú Quốc nên đọc trước khi đi": "出发前值得一读的富国岛攻略", "Giờ hoạt động / lịch chạy": "营业时间 / 时刻表", "Trẻ em và đối tượng": "儿童及适用对象", "Hoàn, huỷ và đổi vé": "退票、取消和改期", "Bớt 1 {x}": "减少 1 位{x}", "Thêm 1 {x}": "增加 1 位{x}", "Người lớn (từ 1,4 m)": "成人（身高 1.4 米及以上）", "Trẻ em (1 m – dưới 1,4 m)": "儿童（身高 1 米 – 1.4 米以下）", "Người cao tuổi": "老年人", "Dưới 1 m: miễn phí": "1 米以下：免费", "Cao tuổi: {x}": "老年人：{x}", "Trẻ em: {x}": "儿童：{x}", "Bao gồm": "包含", "Không bao gồm": "不包含", "Cách sử dụng vé": "门票使用方法", "Thông tin vận hành & quy định": "运营信息与规定", "Chi tiết gói ▾": "套餐详情 ▾", "Thu gọn ▴": "收起 ▴", "Giá thay đổi theo ngày": "价格随日期变化", "Bán: {x}": "销售日：{x}", "Chọn gói": "选择", "Đang chọn ✓": "已选择 ✓", "Ngày sử dụng vé": "使用日期", "Chọn ngày sử dụng": "选择使用日期", "Hôm nay": "今天", "Ngày mai": "明天", "Chưa chọn ngày sử dụng.": "尚未选择使用日期。", "Số lượng khách": "游客人数", " / vé": " / 张", " / vé · dưới 1 m miễn phí": " / 张 · 1 米以下免费", "Họ và tên khách đặt": "姓名", "Họ và tên khách đặt *": "姓名 *", "Số điện thoại nhận vé": "电话号码", "Số điện thoại / Zalo *": "电话 / WhatsApp *", "Email nhận vé điện tử QR": "接收二维码电子票的邮箱", "Email nhận vé QR *": "接收二维码门票的邮箱 *", "Tổng tiền thanh toán:": "应付总额：", "Thanh toán ngay": "立即付款", "Dữ liệu sẽ gửi:": "将发送的数据：", "Ảnh trước": "上一张", "Ảnh sau": "下一张", "Chọn ảnh": "选择图片", "Xem ảnh": "查看图片", "Đóng ảnh": "关闭图片", "Điểm nổi bật trải nghiệm": "体验亮点", "Giá từ": "起价", "Chọn gói vé & Đặt ngay ▾": "选择套餐并预订 ▾", "Chọn gói {x}": "选择{x}套餐", "Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.": "点击「套餐详情」查看包含内容，再点击「选择」选择日期和人数。", "Câu hỏi thường gặp về {x}": "{x}常见问题", "T2": "周一", "T3": "周二", "T4": "周三", "T5": "周四", "T6": "周五", "T7": "周六", "CN": "周日", "Xác nhận thông tin": "下一步", "Nhập thông tin để hoàn tất đặt tour": "填写信息以完成预订", "Thông tin đặt tour": "预订信息", "Người lớn": "成人", "Trẻ em": "儿童", "Tổng phụ thu": "附加费合计", "Ngày khởi hành": "使用日期", "Loại tour": "套餐", "Tổng tiền": "总计", "Chủ nhật": "星期日", "Thứ 2": "星期一", "Thứ 3": "星期二", "Thứ 4": "星期三", "Thứ 5": "星期四", "Thứ 6": "星期五", "Thứ 7": "星期六", "Vé này cần đặt trước": "此门票需提前", " {n} ngày": " {n} 天预订", ", chốt {g} hằng ngày": "，每天 {g} 截止（越南时间）", ". Ngày sớm nhất: {d}.": "。最早可选日期：{d}。", "Sớm nhất {d}": "最早 {d}", "{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.": "此套餐{w}不售（仅限{t}）。请选择其他日期。", "Ngày sử dụng: {w}, {d}": "使用日期：{w}，{d}", " · giá áp dụng {k}": " · 价格适用 {k}", "từ {d}": "自 {d} 起", "Chọn ngày sử dụng trước": "请先选择日期", "Đang chuyển sang trang thanh toán…": "正在前往付款页面…", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "请完成下方验证，系统将自动跳转到付款页面。", "Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "预订信息未能发送。请检查刚打开的表单中的各项内容。", "Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "未能创建预订。请再次点击「立即付款」，或致电 / WhatsApp +84 886 068 886，Rooty Trip 为您保留名额。", "Gói không bán vào ngày đã chọn": "所选日期不售此套餐", "Chọn cách thanh toán": "选择付款方式", "Thẻ qua OnePay": "OnePay 银行卡", "+3% phí thanh toán": "+3% 手续费", "ATM nội địa": "越南 ATM 卡", "Chuyển khoản ngân hàng": "银行转账", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "扫描 VietQR。Rooty Trip 收到款项后确认。", "Phí thanh toán OnePay (3%)": "OnePay 手续费 (3%)", "Chọn ngày từ {a} đến {b}.": "请选择 {a} 至 {b} 之间的日期。"}, "ru": {"Tóm tắt đơn hàng": "Сводка заказа", "Ngày: {d}": "Дата: {d}", "Chưa chọn ngày": "Дата не выбрана", "Cáp treo Hòn Thơm ({n})": "Канатная дорога Хон Тхом ({n})", "Công viên chủ đề & Safari ({n})": "Тематические парки и сафари ({n})", "Show & pháo hoa ({n})": "Шоу и фейерверки ({n})", "Biển & check-in ({n})": "Море и фотоспоты ({n})", "Đại lý chính thức Sun Group & Vingroup": "Официальный агент Sun Group и Vingroup", "Loại vé đang bán": "Билетов в продаже", "Nhận vé qua email": "Билет приходит на email", "Giá cập nhật": "Цены обновлены", "Khu vực": "Район", "Loại hình": "Тип", "Từ khóa": "Ключевое слово", "Tất cả ({n} vé)": "Все ({n} билетов)", "Nam Đảo ({n})": "Юг острова ({n})", "Bắc Đảo ({n})": "Север острова ({n})", "Show buổi tối ({n})": "Вечерние шоу ({n})", "Tất cả loại vé": "Все типы билетов", "VD: Hòn Thơm, Safari": "Напр.: Хон Тхом, Сафари", "Tìm vé ngay →": "Найти билеты →", "Vé Nam Đảo": "Билеты на юг острова", "Vé Bắc Đảo": "Билеты на север острова", "Bắc đảo": "Север острова", "Nam đảo": "Юг острова", "Chỉ từ": "От", "Liên hệ": "Связаться", "Xem chi tiết →": "Подробнее →", "Ảnh banner {n}": "Баннер {n}", "Trang chủ": "Главная", "Vé tham quan": "Входные билеты", "Tìm tên vé: Hòn Thơm, Safari, Seawalker…": "Поиск билета: Хон Тхом, Safari, Seawalker…", "Tìm theo tên vé": "Поиск по названию билета", "Lọc theo khu vực": "Фильтр по району", "Tất cả": "Все", "Show tối": "Вечерние шоу", "Sắp xếp": "Сортировка", "Sắp xếp: Mặc định": "Сортировка: по умолчанию", "Giá: thấp đến cao": "Цена: по возрастанию", "Giá: cao đến thấp": "Цена: по убыванию", "Hiển thị {a} / {b} vé": "Показано билетов: {a} из {b}", "Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.": "Подходящих билетов нет. Сбросьте фильтр или введите другое название.", "Câu hỏi thường gặp về vé tham quan Phú Quốc": "Частые вопросы о билетах на достопримечательности Фукуока", "Cam kết của Rooty Trip": "Обязательства Rooty Trip", "Cẩm nang Phú Quốc nên đọc trước khi đi": "Путеводители по Фукуоку: прочитайте перед поездкой", "Giờ hoạt động / lịch chạy": "Часы работы / расписание", "Trẻ em và đối tượng": "Дети и категории гостей", "Hoàn, huỷ và đổi vé": "Возврат, отмена и перенос", "Bớt 1 {x}": "Убрать 1 ({x})", "Thêm 1 {x}": "Добавить 1 ({x})", "Người lớn (từ 1,4 m)": "Взрослый (от 1,4 м)", "Trẻ em (1 m – dưới 1,4 m)": "Ребёнок (1 м – ниже 1,4 м)", "Người cao tuổi": "Пожилой гость", "Dưới 1 m: miễn phí": "Ниже 1 м: бесплатно", "Cao tuổi: {x}": "Пожилые: {x}", "Trẻ em: {x}": "Дети: {x}", "Bao gồm": "Включено", "Không bao gồm": "Не включено", "Cách sử dụng vé": "Как использовать билет", "Thông tin vận hành & quy định": "Информация о работе и правила", "Chi tiết gói ▾": "Подробнее о пакете ▾", "Thu gọn ▴": "Свернуть ▴", "Giá thay đổi theo ngày": "Цена зависит от даты", "Bán: {x}": "В продаже: {x}", "Chọn gói": "Выбрать", "Đang chọn ✓": "Выбрано ✓", "Ngày sử dụng vé": "Дата посещения", "Chọn ngày sử dụng": "Выберите дату посещения", "Hôm nay": "Сегодня", "Ngày mai": "Завтра", "Chưa chọn ngày sử dụng.": "Дата посещения ещё не выбрана.", "Số lượng khách": "Количество гостей", " / vé": " / билет", " / vé · dưới 1 m miễn phí": " / билет · ниже 1 м бесплатно", "Họ và tên khách đặt": "Имя и фамилия", "Họ và tên khách đặt *": "Имя и фамилия *", "Số điện thoại nhận vé": "Номер телефона", "Số điện thoại / Zalo *": "Телефон / WhatsApp *", "Email nhận vé điện tử QR": "E-mail для электронного QR-билета", "Email nhận vé QR *": "E-mail для QR-билета *", "Tổng tiền thanh toán:": "Итого к оплате:", "Thanh toán ngay": "Оплатить", "Dữ liệu sẽ gửi:": "Будут отправлены данные:", "Ảnh trước": "Предыдущее фото", "Ảnh sau": "Следующее фото", "Chọn ảnh": "Выбрать фото", "Xem ảnh": "Просмотр фото", "Đóng ảnh": "Закрыть фото", "Điểm nổi bật trải nghiệm": "Главное о впечатлениях", "Giá từ": "Цена от", "Chọn gói vé & Đặt ngay ▾": "Выбрать пакет и забронировать ▾", "Chọn gói {x}": "Выберите пакет: {x}", "Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.": "Нажмите «Подробнее о пакете», чтобы узнать, что входит, затем «Выбрать», чтобы указать дату и число гостей.", "Câu hỏi thường gặp về {x}": "Частые вопросы: {x}", "T2": "Пн", "T3": "Вт", "T4": "Ср", "T5": "Чт", "T6": "Пт", "T7": "Сб", "CN": "Вс", "Xác nhận thông tin": "Далее", "Nhập thông tin để hoàn tất đặt tour": "Введите данные, чтобы завершить бронирование", "Thông tin đặt tour": "Данные бронирования", "Người lớn": "Взрослые", "Trẻ em": "Дети", "Tổng phụ thu": "Итого доплата", "Ngày khởi hành": "Дата посещения", "Loại tour": "Пакет", "Tổng tiền": "Итого", "Chủ nhật": "воскресенье", "Thứ 2": "понедельник", "Thứ 3": "вторник", "Thứ 4": "среда", "Thứ 5": "четверг", "Thứ 6": "пятница", "Thứ 7": "суббота", "Vé này cần đặt trước": "Этот билет нужно бронировать заранее", " {n} ngày": " за {n} дн.", ", chốt {g} hằng ngày": ", приём заказов ежедневно до {g} (по времени Вьетнама)", ". Ngày sớm nhất: {d}.": ". Самая ранняя дата: {d}.", "Sớm nhất {d}": "Самая ранняя дата: {d}", "{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.": "В выбранный день ({w}) этот пакет недоступен (продаётся только: {t}). Выберите другую дату.", "Ngày sử dụng: {w}, {d}": "Дата посещения: {w}, {d}", " · giá áp dụng {k}": " · цена действует {k}", "từ {d}": "с {d}", "Chọn ngày sử dụng trước": "Сначала выберите дату", "Đang chuyển sang trang thanh toán…": "Переходим к оплате…", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "Пройдите проверку ниже — после неё вы автоматически перейдёте к оплате.", "Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "Не удалось отправить данные бронирования. Проверьте поля в открывшейся форме.", "Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "Не удалось создать бронирование. Нажмите «Оплатить» ещё раз или позвоните / WhatsApp +84 886 068 886 — Rooty Trip забронирует место.", "Gói không bán vào ngày đã chọn": "Пакет недоступен в выбранную дату", "Chọn cách thanh toán": "Выберите способ оплаты", "Thẻ qua OnePay": "Карта через OnePay", "+3% phí thanh toán": "+3% комиссия", "ATM nội địa": "Вьетнамская карта ATM", "Chuyển khoản ngân hàng": "Банковский перевод", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "Сканируйте VietQR. Подтверждение после поступления оплаты в Rooty Trip.", "Phí thanh toán OnePay (3%)": "Комиссия OnePay (3%)", "Chọn ngày từ {a} đến {b}.": "Выберите дату с {a} по {b}."}, "ja": {"Tóm tắt đơn hàng": "ご注文内容", "Ngày: {d}": "日付：{d}", "Chưa chọn ngày": "日付未選択", "Cáp treo Hòn Thơm ({n})": "ホントム・ロープウェイ（{n}）", "Công viên chủ đề & Safari ({n})": "テーマパーク・サファリ（{n}）", "Show & pháo hoa ({n})": "ショー・花火（{n}）", "Biển & check-in ({n})": "海・フォトスポット（{n}）", "Đại lý chính thức Sun Group & Vingroup": "Sun Group・Vingroup 公式代理店", "Loại vé đang bán": "販売中のチケット", "Nhận vé qua email": "チケットはメールでお届け", "Giá cập nhật": "料金更新", "Khu vực": "エリア", "Loại hình": "種類", "Từ khóa": "キーワード", "Tất cả ({n} vé)": "すべて（{n}件）", "Nam Đảo ({n})": "南部（{n}）", "Bắc Đảo ({n})": "北部（{n}）", "Show buổi tối ({n})": "夜のショー（{n}）", "Tất cả loại vé": "すべてのチケット種類", "VD: Hòn Thơm, Safari": "例：ホントム、サファリ", "Tìm vé ngay →": "チケットを探す →", "Vé Nam Đảo": "南部のチケット", "Vé Bắc Đảo": "北部のチケット", "Bắc đảo": "北部", "Nam đảo": "南部", "Chỉ từ": "料金", "Liên hệ": "お問い合わせ", "Xem chi tiết →": "詳細を見る →", "Ảnh banner {n}": "バナー画像 {n}", "Trang chủ": "ホーム", "Vé tham quan": "観光チケット", "Tìm tên vé: Hòn Thơm, Safari, Seawalker…": "チケット名で検索：ホントム島、Safari、Seawalker…", "Tìm theo tên vé": "チケット名で検索", "Lọc theo khu vực": "エリアで絞り込み", "Tất cả": "すべて", "Show tối": "ナイトショー", "Sắp xếp": "並べ替え", "Sắp xếp: Mặc định": "並べ替え：標準", "Giá: thấp đến cao": "料金：安い順", "Giá: cao đến thấp": "料金：高い順", "Hiển thị {a} / {b} vé": "{b}件中{a}件を表示", "Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.": "該当するチケットがありません。絞り込みを解除するか、別の名前で検索してください。", "Câu hỏi thường gặp về vé tham quan Phú Quốc": "フーコック島観光チケットのよくある質問", "Cam kết của Rooty Trip": "Rooty Trip のお約束", "Cẩm nang Phú Quốc nên đọc trước khi đi": "出発前に読みたいフーコック島ガイド", "Giờ hoạt động / lịch chạy": "営業時間・運行スケジュール", "Trẻ em và đối tượng": "子ども・対象者", "Hoàn, huỷ và đổi vé": "返金・キャンセル・変更", "Bớt 1 {x}": "{x}を1人減らす", "Thêm 1 {x}": "{x}を1人追加", "Người lớn (từ 1,4 m)": "大人（身長1.4 m以上）", "Trẻ em (1 m – dưới 1,4 m)": "子ども（1 m〜1.4 m未満）", "Người cao tuổi": "シニア", "Dưới 1 m: miễn phí": "1 m未満：無料", "Cao tuổi: {x}": "シニア：{x}", "Trẻ em: {x}": "子ども：{x}", "Bao gồm": "含まれるもの", "Không bao gồm": "含まれないもの", "Cách sử dụng vé": "チケットの使い方", "Thông tin vận hành & quy định": "運営情報と規定", "Chi tiết gói ▾": "プラン詳細 ▾", "Thu gọn ▴": "閉じる ▴", "Giá thay đổi theo ngày": "料金は日付により異なります", "Bán: {x}": "販売：{x}", "Chọn gói": "選択", "Đang chọn ✓": "選択中 ✓", "Ngày sử dụng vé": "利用日", "Chọn ngày sử dụng": "利用日を選択", "Hôm nay": "今日", "Ngày mai": "明日", "Chưa chọn ngày sử dụng.": "利用日が選択されていません。", "Số lượng khách": "人数", " / vé": " / 枚", " / vé · dưới 1 m miễn phí": " / 枚 · 身長1 m未満は無料", "Họ và tên khách đặt": "氏名", "Họ và tên khách đặt *": "氏名 *", "Số điện thoại nhận vé": "電話番号", "Số điện thoại / Zalo *": "電話番号 / WhatsApp *", "Email nhận vé điện tử QR": "QR電子チケットの受け取り用メール", "Email nhận vé QR *": "QRチケット受け取り用メール *", "Tổng tiền thanh toán:": "合計：", "Thanh toán ngay": "今すぐ支払う", "Dữ liệu sẽ gửi:": "送信するデータ：", "Ảnh trước": "前の画像", "Ảnh sau": "次の画像", "Chọn ảnh": "画像を選択", "Xem ảnh": "画像ビューア", "Đóng ảnh": "画像を閉じる", "Điểm nổi bật trải nghiệm": "体験のハイライト", "Giá từ": "料金", "Chọn gói vé & Đặt ngay ▾": "プランを選んで予約 ▾", "Chọn gói {x}": "{x}のプランを選択", "Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.": "「プラン詳細」で内容を確認し、「選択」で利用日と人数を選んでください。", "Câu hỏi thường gặp về {x}": "{x}のよくある質問", "T2": "月", "T3": "火", "T4": "水", "T5": "木", "T6": "金", "T7": "土", "CN": "日", "Xác nhận thông tin": "次へ", "Nhập thông tin để hoàn tất đặt tour": "予約を完了するために情報を入力してください", "Thông tin đặt tour": "予約情報", "Người lớn": "大人", "Trẻ em": "子ども", "Tổng phụ thu": "追加料金合計", "Ngày khởi hành": "利用日", "Loại tour": "プラン", "Tổng tiền": "合計", "Chủ nhật": "日曜日", "Thứ 2": "月曜日", "Thứ 3": "火曜日", "Thứ 4": "水曜日", "Thứ 5": "木曜日", "Thứ 6": "金曜日", "Thứ 7": "土曜日", "Vé này cần đặt trước": "このチケットの予約は", " {n} ngày": " {n}日前まで", ", chốt {g} hằng ngày": "、毎日{g}締切（ベトナム時間）", ". Ngày sớm nhất: {d}.": "。最短利用日：{d}。", "Sớm nhất {d}": "最短 {d}", "{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.": "このプランは{w}は販売していません（販売日：{t}）。別の日付を選んでください。", "Ngày sử dụng: {w}, {d}": "利用日：{w}、{d}", " · giá áp dụng {k}": " · 料金適用 {k}", "từ {d}": "{d}から", "Chọn ngày sử dụng trước": "先に利用日を選択してください", "Đang chuyển sang trang thanh toán…": "お支払いページへ移動しています…", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "下の認証を完了してください。自動的にお支払いページへ移動します。", "Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "予約情報を送信できませんでした。開いたフォームの各項目をご確認ください。", "Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "予約を作成できませんでした。「今すぐ支払う」をもう一度押すか、+84 886 068 886 にお電話 / WhatsApp ください。Rooty Trip がお席を確保します。", "Gói không bán vào ngày đã chọn": "選択した日には販売していません", "Chọn cách thanh toán": "お支払い方法を選択", "Thẻ qua OnePay": "OnePay カード決済", "+3% phí thanh toán": "+3% 決済手数料", "ATM nội địa": "ベトナム ATM カード", "Chuyển khoản ngân hàng": "銀行振込", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "VietQR をスキャン。Rooty Trip が入金を確認後に確定します。", "Phí thanh toán OnePay (3%)": "OnePay 決済手数料 (3%)", "Chọn ngày từ {a} đến {b}.": "{a}〜{b} の日付を選択してください。"}}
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
/* Kiểu chữ (chị Hân chọn 09/12/2026): Be Vietnam Pro (chữ tròn, chị chọn) cho mọi chữ, kể cả nhãn nhỏ viết hoa (bỏ Space Mono 11/12/2026) — có đủ dấu tiếng Việt */
@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');


.rt-ticket-catalog,
.rt-ticket-detail {
  --rt-dk: #31827b;   /* xanh ngọc trầm — bộ màu 11/12/2026 */
  --rt-dk-2: #122226;
  --rt-soft: #eef6f5;
  --rt-tint: #f3fbf9;
  --rt-o: #E0A100;   /* cam — giá & nút chốt đặt (bộ màu 11/12/2026) */
  --rt-o-2: #C99000;
  --rt-gia: #DC143C;   /* giá: hồng cam / cam san hô (chị Hân 11/12/2026) */
  --rt-ink: #122226;
  --rt-muted: #5b6b70;
  --rt-line: #dce9e6;
  --rt-bg: #f6faf9;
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
.rt-ticket-detail .rt-check { background: #fdf8e7; padding: 0 4px; border-radius: 4px; font-size: .9em; }

/* ============ TRANG DANH MỤC ============ */

/* Banner nền xanh có ảnh */
.rt-ticket-catalog .rt-hero {
  position: relative; overflow: hidden; color: #fff;
  background: #122226; padding: 8px 0 64px;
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
  background: linear-gradient(100deg, rgba(19, 35, 43, .94) 0%, rgba(18, 59, 69, .82) 50%, rgba(18, 165, 148, .45) 100%);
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
  position: absolute; left: 10px; bottom: 10px; max-width: calc(100% - 20px);   /* góc dưới: không đè nhãn «Bán chạy…» ở góc trên phải (chị Hân 11/12/2026) */
  background: rgba(23, 32, 29, .78); color: #fff;
  font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
}

.rt-ticket-catalog .rt-card-body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }

.rt-ticket-catalog .rt-card-body h2 { font-size: 18px; font-weight: 800; line-height: 1.3; margin: 0 0 6px; }

.rt-ticket-catalog .rt-tags { display: flex; flex-wrap: wrap; gap: 4px; margin: 0 0 8px; }

.rt-ticket-catalog .rt-tag {
  background: #fdf8e7; color: #4a3800; font-size: 13px; font-weight: 600;
  padding: 2px 7px; border-radius: 4px; line-height: 1.4;
}

.rt-ticket-catalog .rt-sr,
.rt-ticket-detail .rt-sr {
  position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap;
}

.rt-ticket-catalog .rt-hot {
  position: absolute; right: 10px; top: 10px;
  background: #fcd34d; color: #4a3800; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 999px;
}

.rt-ticket-catalog .rt-cat { margin: 0 0 4px; font-size: 13px; font-weight: 700; color: #33464c; }

.rt-ticket-catalog .rt-perk { margin: 0; font-size: 14px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-card-foot {
  display: flex; align-items: flex-end; justify-content: space-between; gap: 10px;
  padding: 12px 16px 14px; border-top: 1px solid #edf6f4; background: #fafdfc;
}

.rt-ticket-catalog .rt-from { margin: 0; }

.rt-ticket-catalog .rt-from small { display: block; font-size: 13px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-from strong { font-size: 24px; font-weight: 800; color: var(--rt-gia); line-height: 1.2; }

.rt-ticket-catalog .rt-card-cta {
  padding: 9px 15px; border-radius: 10px; background: #31827b; color: #fff;   /* nút xanh ngọc như «Xem lịch trình» các trang (chị Hân 11/12/2026) */
  border: 1px solid #31827b; font-weight: 700; font-size: 14px; white-space: nowrap;
  transition: background .2s, color .2s;
}

.rt-ticket-catalog .rt-card:hover .rt-card-cta,
.rt-ticket-catalog .rt-card:focus-visible .rt-card-cta { background: #266862; border-color: #266862; color: #fff; }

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

.rt-ticket-catalog .rt-seo p { margin: 0 0 10px; color: #2c3f45; }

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

.rt-ticket-detail .rt-hl { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; font-size: 14.5px; color: #2c3f45; }

.rt-ticket-detail .rt-hl li { padding-left: 24px; position: relative; }

.rt-ticket-detail .rt-hl li::before { content: "✓"; position: absolute; left: 2px; color: #31827b; font-weight: 800; }

.rt-ticket-detail .rt-hl strong { font-weight: 700; color: var(--rt-ink); }

.rt-ticket-detail .rt-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; align-items: center; font-size: 13px; margin-bottom: 8px; }

.rt-ticket-detail .rt-rating { background: #fdf8e7; color: #e5b733; font-weight: 800; padding: 3px 9px; border-radius: 6px; }

.rt-ticket-detail .rt-muted { color: var(--rt-muted); font-weight: 600; }

.rt-ticket-detail .rt-dot { color: var(--rt-muted); }

.rt-ticket-detail .rt-place { color: var(--rt-dk); font-weight: 700; }

.rt-ticket-detail h1 { font-size: clamp(22px, 2.6vw, 27px); line-height: 1.3; margin: 0 0 10px; }

.rt-ticket-detail .rt-answer { margin: 0 0 14px; color: #2c3f45; }

.rt-ticket-detail .rt-answer p { margin: 0 0 8px; }

.rt-ticket-detail .rt-answer p:last-child { margin-bottom: 0; }

.rt-ticket-detail .rt-specs { list-style: none; margin: 0 0 16px; padding: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

.rt-ticket-detail .rt-specs li {
  display: flex; gap: 10px; align-items: flex-start;
  background: var(--rt-bg); border: 1px solid #edf6f4; border-radius: 10px; padding: 10px 12px;
}

.rt-ticket-detail .rt-spec-ic { font-size: 18px; line-height: 1.2; }

.rt-ticket-detail .rt-specs small { display: block; font-size: 12px; color: var(--rt-muted); }

.rt-ticket-detail .rt-specs strong { display: block; font-size: 13.5px; line-height: 1.4; }

.rt-ticket-detail .rt-price-cta {
  display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
  background: var(--rt-tint); border: 1px solid #c9e1de; border-radius: 12px; padding: 14px;
}

.rt-ticket-detail .rt-price-cta small { display: block; font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-price-cta strong { font-size: 25px; color: var(--rt-gia); line-height: 1.2; }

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

.rt-ticket-detail .rt-pack.is-active { border-color: var(--rt-dk); box-shadow: 0 8px 22px rgba(98,219,184,.10); }

.rt-ticket-detail .rt-pack-row { display: grid; grid-template-columns: 150px minmax(0, 1fr) auto; gap: 18px; padding: 18px 20px; align-items: center; }

.rt-ticket-detail .rt-pack-img { position: relative; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; background: var(--rt-soft); }

.rt-ticket-detail .rt-pack-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-pack-brand {
  position: absolute; left: 7px; top: 7px; background: rgba(23, 32, 29, .75); color: #fff;
  font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px;
}

.rt-ticket-detail .rt-pack-title { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; margin-bottom: 6px; }

.rt-ticket-detail .rt-pack h3 { font-size: 17px; line-height: 1.35; margin: 0; }

.rt-ticket-detail .rt-pack-tag { font-size: 12px; font-weight: 700; color: var(--rt-o-2); background: #fff4e8; border: 1px solid #fed7aa; border-radius: 6px; padding: 2px 8px; }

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

.rt-ticket-detail .rt-pack-detail ul { margin: 0; padding-left: 18px; color: #33464c; }

.rt-ticket-detail .rt-pack-detail li { margin-bottom: 4px; }

.rt-ticket-detail .rt-pack-ops { grid-column: 1 / -1; background: #fff; border: 1px solid #c9e1de; border-radius: 10px; padding: 12px 14px; }

.rt-ticket-detail .rt-pack-ops strong { color: var(--rt-ink); }

/* Chữ từ ô soạn thảo trong «Chi tiết gói» */
.rt-ticket-detail .rt-rich p { margin: 0 0 6px; color: #33464c; }

.rt-ticket-detail .rt-rich ol { margin: 0 0 6px; padding-left: 20px; color: #33464c; }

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

.rt-ticket-detail .rt-dates-box { padding-bottom: 12px !important; border-bottom: 1px solid #edf6f4 !important; }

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

.rt-ticket-detail .rt-date-note.is-err { color: #C99000; font-weight: 700; }

.rt-ticket-detail .rt-pack-price .rt-lich { color: var(--rt-dk-2); font-weight: 700; font-size: 12.5px; }

.rt-ticket-detail .rt-qty { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 0; border-bottom: 1px solid #edf6f4; }

.rt-ticket-detail .rt-qty:last-of-type { border-bottom: 0; padding-bottom: 0; }

.rt-ticket-detail .rt-qty-info strong { display: block; font-size: 14.5px; }

.rt-ticket-detail .rt-qty-info span { font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-step { display: flex; align-items: center; gap: 12px; }

.rt-ticket-detail .rt-step button {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid #c7dcd8; background: #fff; font-size: 18px; font-weight: 700; line-height: 1;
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

.rt-ticket-detail .rt-total { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin: 2px 0 0; padding-top: 12px; border-top: 1px dashed #c7dcd8; }

.rt-ticket-detail .rt-total span { color: var(--rt-muted); font-weight: 600; font-size: 14px; }

.rt-ticket-detail .rt-total output { font-size: 24px; font-weight: 800; color: var(--rt-gia); }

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


/* ---------- Kiểu chữ ---------- */
.rt-ticket-catalog, .rt-ticket-detail,
.rt-ticket-catalog :is(h1, h2, h3, h4, h5, p, li, a, span, strong, small, button, input, select, textarea, label, output),
.rt-ticket-detail :is(h1, h2, h3, h4, h5, p, li, a, span, strong, small, button, input, select, textarea, label, output) {
  font-family: 'Be Vietnam Pro', system-ui, -apple-system, 'Segoe UI', sans-serif;
}
.rt-ticket-catalog :is(.rt-cat, .rt-count, .rt-from small, .rt-badge, .rt-hot),
.rt-ticket-detail :is(.rt-price-cta small, .rt-specs small, .rt-pack-tag, .rt-gal-count, .rt-crumb, .rt-free) {
  font-family: 'Be Vietnam Pro', system-ui, -apple-system, 'Segoe UI', sans-serif;   /* bỏ chữ vuông Space Mono (chị Hân 11/12/2026) */
}
.rt-ticket-catalog :is(.rt-cat, .rt-from small),
.rt-ticket-detail :is(.rt-price-cta small, .rt-specs small) {
  text-transform: uppercase; letter-spacing: .03em; font-size: 11.5px;
}
.rt-ticket-detail .rt-pack-tag { background: #fdecea; border-color: #fed7aa; }

/* ---------- Tô màu cụm từ trong tiêu đề ---------- */
.rt-ticket-catalog .rt-to-ngoc, .rt-ticket-detail .rt-to-ngoc { color: var(--rt-dk); }
.rt-ticket-catalog .rt-to-vang, .rt-ticket-detail .rt-to-vang { color: #e5b733; }   /* vàng đậm: đọc rõ trên nền trắng (bỏ vệt bút dạ theo ý chị Hân) */
/* Trên banner nền tối: tô chữ trực tiếp như mẫu */
.rt-ticket-catalog .rt-hero .rt-to-ngoc { color: #31827b; }
.rt-ticket-catalog .rt-hero .rt-to-vang { color: #fcd34d; }

/* ---------- Banner danh mục kiểu «Tour trong ngày» (chị Hân 10/12/2026) ----------
   Nền xanh ngọc chuyển màu, chữ bên trái, 3 ảnh banner xếp ghép bên phải (1 ảnh lớn + 2 ảnh nhỏ) thay cho ảnh nền chuyển động. */
.rt-ticket-catalog .rt-hero {
  display: grid; align-items: center; column-gap: 14px; row-gap: 14px;
  grid-template-columns: minmax(0, 1.05fr) minmax(0, .56fr) minmax(0, .5fr);
  grid-template-rows: 165px 165px;
  background: linear-gradient(135deg, #266862 0%, #31827b 55%, #31827b 100%);
  padding: 40px max(20px, calc((100% - 1200px) / 2)) 76px;
}
.rt-ticket-catalog .rt-hero::after, .rt-ticket-catalog .rt-hero-dots { display: none; }
.rt-ticket-catalog .rt-hero-in { grid-column: 1; grid-row: 1 / 3; max-width: none; margin: 0 18px 0 0; padding: 0; }
.rt-ticket-catalog .rt-hero-bg {
  position: relative; inset: auto; opacity: 1; transition: transform .45s ease;
  width: 100%; height: 100%; object-fit: cover; border-radius: 18px;
  border: 2px solid rgba(255, 255, 255, .22); box-shadow: 0 14px 30px rgba(0, 0, 0, .22);
}
.rt-ticket-catalog .rt-hero-bg:nth-of-type(1) { grid-column: 2; grid-row: 1 / 3; }
.rt-ticket-catalog .rt-hero-bg:nth-of-type(2) { grid-column: 3; grid-row: 1; }
.rt-ticket-catalog .rt-hero-bg:nth-of-type(3) { grid-column: 3; grid-row: 2; }
.rt-ticket-catalog .rt-hero-bg:only-of-type { grid-column: 2 / 4; }
.rt-ticket-catalog .rt-hero h1 { font-size: clamp(28px, 3.2vw, 38px); line-height: 1.22; font-weight: 800; }
.rt-ticket-catalog .rt-hero .rt-to-ngoc, .rt-ticket-catalog .rt-hero .rt-to-vang { color: #fcd34d; }
.rt-ticket-catalog .rt-lead { color: rgba(255, 255, 255, .88); line-height: 1.65; }
@media (max-width: 900px) {
  .rt-ticket-catalog .rt-hero {
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); grid-template-rows: auto 140px 140px;
    padding-top: 24px; padding-bottom: 64px;
  }
  .rt-ticket-catalog .rt-hero-in { grid-column: 1 / 3; grid-row: 1; margin: 0 0 6px; }
  .rt-ticket-catalog .rt-hero-bg:nth-of-type(1) { grid-column: 1; grid-row: 2 / 4; }
  .rt-ticket-catalog .rt-hero-bg:nth-of-type(2) { grid-column: 2; grid-row: 2; }
  .rt-ticket-catalog .rt-hero-bg:nth-of-type(3) { grid-column: 2; grid-row: 3; }
  .rt-ticket-catalog .rt-hero-bg:only-of-type { grid-column: 1 / 3; }
}


/* ---------- Danh mục vé theo mẫu netlify (chị Hân 19/12/2026) ----------
   Nhãn đại lý + 3 ô số liệu trên banner; thanh tìm 3 ô đè mép dưới banner; nút viên thuốc Tất cả / Nam Đảo / Bắc Đảo cạnh dòng «Hiển thị». */
.rt-ticket-catalog .rt-hero-badge {
  display: inline-flex; align-items: center; gap: 6px; margin: 0 0 14px;
  background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .2); color: #fcd34d;
  font-size: 12px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; padding: 6px 14px; border-radius: 999px;
}
.rt-ticket-catalog .rt-hero-stats { list-style: none; margin: 20px 0 0; padding: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; max-width: 560px; }
.rt-ticket-catalog .rt-hero-stats li { background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .16); border-radius: 14px; padding: 12px 14px; }
.rt-ticket-catalog .rt-hero-stats strong { display: block; font-size: 20px; font-weight: 800; color: #fcd34d; margin-bottom: 2px; }
.rt-ticket-catalog .rt-hero-stats span { font-size: 12.5px; color: rgba(255, 255, 255, .85); }
.rt-ticket-catalog .rt-filter.rt-usb {
  position: relative; top: auto; margin-top: -44px; margin-bottom: 0; padding: 14px 16px; border-radius: 18px;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.3fr) auto; align-items: end; gap: 10px;
}
.rt-ticket-catalog .rt-usb-o { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.rt-ticket-catalog .rt-usb-o label { font-size: 11.5px; font-weight: 700; color: #475569; letter-spacing: .01em; margin: 0; }
.rt-ticket-catalog .rt-usb-o label span { color: #fcd34d; }
.rt-ticket-catalog .rt-usb-o :is(select, input) {
  width: 100%; height: 40px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 0 12px; margin: 0;
  font: 500 13px/1.2 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-overflow: ellipsis; box-shadow: none;
}
.rt-ticket-catalog .rt-usb-o select { appearance: none; -webkit-appearance: none; padding-right: 30px; cursor: pointer;
  background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 20 20' fill='none' stroke='%2331827b' stroke-width='2.4'%3E%3Cpath d='M5 7.5l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 11px center; }
.rt-ticket-catalog .rt-usb-o :is(select, input):focus { outline: none; border-color: #31827b; box-shadow: 0 0 0 3px rgba(49, 130, 123, .22); }
.rt-ticket-catalog .rt-usb-nut {
  height: 40px; padding: 0 18px; border: 0; border-radius: 10px; background: #E0A100; color: #fff; cursor: pointer;
  font: 800 13.5px/1 'Be Vietnam Pro', system-ui, sans-serif; white-space: nowrap; box-shadow: 0 8px 18px -8px #E0A100; transition: filter .2s, transform .2s;
}
.rt-ticket-catalog .rt-usb-nut:hover { filter: brightness(.92); transform: translateY(-1px); }
.rt-ticket-catalog .rt-usb-nut:focus-visible { outline: 3px solid #fcd34d; outline-offset: 2px; }
.rt-ticket-catalog .rt-ve-hang { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 30px 0 18px; }
.rt-ticket-catalog .rt-ve-hang .rt-count { margin: 0; }
.rt-ticket-catalog .rt-pill-dm { display: flex; flex-wrap: wrap; gap: 8px; }
.rt-ticket-catalog .rt-pill-dm a { padding: 6px 14px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s; }
.rt-ticket-catalog .rt-pill-dm a:hover { background: #eef6f5; }
.rt-ticket-catalog .rt-pill-dm a.on { background: #31827b; border-color: #31827b; color: #fff; }
@media (max-width: 1023px) { .rt-ticket-catalog .rt-filter.rt-usb { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
@media (max-width: 640px) {
  .rt-ticket-catalog .rt-filter.rt-usb { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  .rt-ticket-catalog .rt-usb-nut { width: 100%; }
  .rt-ticket-catalog .rt-hero-stats { gap: 8px; }
  .rt-ticket-catalog .rt-hero-stats li { padding: 10px 8px; }
}
/* Banner cao theo nội dung (nhãn + 3 ô số liệu) để thanh tìm không đè lên ô số liệu */
.rt-ticket-catalog .rt-hero { grid-template-rows: minmax(165px, auto) minmax(165px, auto); }
@media (max-width: 900px) { .rt-ticket-catalog .rt-hero { grid-template-rows: auto 140px 140px; } }
/* Tóm tắt đơn hàng trong khung đặt vé (chị Hân 19/12/2026) */
.rt-ticket-detail .rt-tom { background: #f6faf9; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; margin: 4px 0 0; }
.rt-ticket-detail .rt-tom-dau { display: flex; justify-content: space-between; gap: 10px; padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid #e2e8f0;
  font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: #5b6b70; }
.rt-ticket-detail .rt-tom-ngay { color: #31827b; }
.rt-ticket-detail .rt-tom p { display: flex; justify-content: space-between; gap: 10px; margin: 4px 0; font-size: 14px; color: #122226; }
.rt-ticket-detail .rt-tom p strong { font-weight: 700; white-space: nowrap; }
/* Chọn cách thanh toán (như popup Tour trong ngày, chị Hân 31/12/2026) */
.rt-ticket-detail .rt-tom-phi { color: #64748b; }
.rt-ticket-detail .rt-tt { border: 1px solid #ece7dc; background: #fffdf8; border-radius: 14px; padding: 12px; display: grid; gap: 8px; margin: 4px 0 0; }
.rt-ticket-detail .rt-tt-t { margin: 0; font-size: 14.5px; font-weight: 800; color: #0f172a; }
.rt-ticket-detail .rt-tt-o { display: grid; grid-template-columns: 18px 1fr; gap: 4px 10px; align-items: start; border: 1px solid #d6d3cc; border-radius: 12px; padding: 10px 12px; background: #fff; cursor: pointer; margin: 0; }
.rt-ticket-detail .rt-tt-o:has(input:checked) { border: 2px solid #1e293b; padding: 9px 11px; }
.rt-ticket-detail .rt-tt-o input { width: 18px; height: 18px; margin: 1px 0 0; padding: 0; accent-color: #1e293b; grid-row: span 2; min-height: 0; box-shadow: none; }
.rt-ticket-detail .rt-tt-ten { font-size: 14px; font-weight: 700; color: #0f172a; }
.rt-ticket-detail .rt-tt-ten small { font-weight: 500; color: #64748b; font-size: 11.5px; margin-left: 4px; }
.rt-ticket-detail .rt-tt-phu { font-size: 12px; color: #64748b; line-height: 1.45; }
.rt-ticket-detail .rt-tt-the { display: flex; flex-wrap: wrap; gap: 6px; }
.rt-ticket-detail .rt-tt-the span { display: inline-flex; align-items: center; height: 24px; padding: 0 8px; border: 1px solid #e2e8f0; border-radius: 5px; background: #fff; font: 800 10.5px/1 system-ui, sans-serif; color: #0f172a; }
.rt-ticket-detail .rt-tt-the .visa { color: #1a1f71; font-style: italic; font-size: 11.5px; }
.rt-ticket-detail .rt-tt-the .jcb { color: #0b7a3e; }
.rt-ticket-detail .rt-tt-the .amex { background: #2e77bb; color: #fff; border-color: #2e77bb; font-size: 9px; }
.rt-ticket-detail .rt-tt-the .mc { gap: 0; padding: 0 7px; }
.rt-ticket-detail .rt-tt-the .mc i { width: 12px; height: 12px; border-radius: 50%; background: #eb001b; display: block; }
.rt-ticket-detail .rt-tt-the .mc i + i { background: #f79e1b; margin-left: -5px; opacity: .9; }
.rt-ticket-detail .rt-tt-the .atm { font: 600 11px/1 'Be Vietnam Pro', system-ui, sans-serif; }

/* Ngưng bán (ô CMS tab ①) */
.rt-ticket-v2 .rt-ngung{color:#b42318}
.rt-ticket-v2 .rt-ngung-tin{margin:12px 0 0;padding:10px 12px;border-radius:10px;background:#fef3f2;border:1px solid #fecdca;color:#b42318;font-size:14px;line-height:1.5}
.rt-ticket-v2 .rt-choose:disabled{background:#e5e7eb;color:#6b7280;border-color:#e5e7eb;cursor:not-allowed}

/* Điện thoại — gọn như trang Tour trong ngày (chị Hân 29/12/2026): thẻ vé 2 cột, ảnh vuông, tên 2 dòng, giá + nút; thanh «Giá từ · Chọn gói» dính dưới đáy trang vé */
@media (max-width: 639px) {
  .rt-ticket-catalog .rt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px; }
  .rt-ticket-catalog .rt-card { border-radius: 12px; box-shadow: none; min-width: 0; }
  .rt-ticket-catalog .rt-card:hover { transform: none; }
  .rt-ticket-catalog .rt-card-img { aspect-ratio: 1 / 1; }
  .rt-ticket-catalog .rt-badge { left: 6px; bottom: 6px; max-width: calc(100% - 12px); font-size: 10px; padding: 2px 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-ticket-catalog .rt-hot { right: 6px; top: 6px; font-size: 10px; padding: 2px 7px; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-ticket-catalog .rt-card-body { padding: 8px 10px 2px; }
  .rt-ticket-catalog .rt-card-body h2 { font-size: 13.5px; line-height: 1.35; min-height: 36px; margin: 0;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .rt-ticket-catalog :is(.rt-cat, .rt-tags, .rt-perk, .rt-from small) { display: none; }
  .rt-ticket-catalog .rt-card-foot { padding: 4px 10px 10px; border-top: 0; background: #fff; align-items: center; gap: 6px; }
  .rt-ticket-catalog .rt-from strong { font-size: 14.5px; white-space: nowrap; }
  .rt-ticket-catalog .rt-card-cta { font-size: 0; padding: 6px 10px; border-radius: 8px; }
  .rt-ticket-catalog .rt-card-cta::after { content: 'Đặt ngay'; font-size: 11.5px; }
}
.rt-ve-mbar { display: none; }
/* Điện thoại / máy tính bảng: tên vé + giá ngay dưới ảnh, điểm nổi bật xuống sau (như Tour trong ngày) */
@media (max-width: 1024px) {
  .rt-ticket-detail .rt-top { display: flex; flex-direction: column; align-items: stretch; gap: 16px; }
  .rt-ticket-detail .rt-left { display: contents; }
  .rt-ticket-detail .rt-gallery { order: 1; }
  .rt-ticket-detail .rt-summary { order: 2; }
  .rt-ticket-detail .rt-highlights { order: 3; }
}
@media (max-width: 767px) {
  .rt-ve-mbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; position: fixed; left: 0; right: 0; bottom: 0; z-index: 9980;
    background: #fff; border-top: 1px solid #e2e8f0; box-shadow: 0 -6px 18px rgba(15, 23, 42, .08); padding: 10px 16px calc(10px + env(safe-area-inset-bottom)); transition: transform .2s ease; }
  .rt-ve-mbar.an { transform: translateY(110%); }
  .rt-ve-mbar small { display: block; font-size: 11px; color: #64748b; }
  .rt-ve-mbar strong { font-size: 17px; font-weight: 800; color: #DC143C; line-height: 1.2; }
  .rt-ve-mbar a { background: #31827b; color: #fff !important; font-weight: 700; font-size: 14px; padding: 10px 18px; border-radius: 10px; text-decoration: none; white-space: nowrap; }
  html.rt-co-mbar :is(.gsb-buttons, #pancake-chat-plugin-root, .back-to-top) { bottom: 84px !important; }
  html.rt-co-mbar .pc-contact-bar { bottom: 150px !important; }
  .rt-ticket-detail { padding-bottom: 72px; }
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
    // Thanh tìm 3 ô (Khu vực · Loại hình · Từ khóa) + nút viên thuốc Tất cả / Nam Đảo / Bắc Đảo — theo mẫu netlify (chị Hân 19/12/2026)
    var search = catalog.querySelector('#rt-search');
    var oKhu = catalog.querySelector('#rt-o-khu');
    var oLoai = catalog.querySelector('#rt-o-loai');
    var pills = catalog.querySelectorAll('.rt-pill-dm a[data-khu]');
    var nut = catalog.querySelector('.rt-usb-nut');
    var count = catalog.querySelector('.rt-count');
    var empty = catalog.querySelector('.rt-empty');

    var plain = function (s) {
      return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };

    var render = function () {
      var q = plain(search.value.trim()), khu = oKhu ? oKhu.value : 'all', loai = oLoai ? oLoai.value : 'all';
      var shown = items.filter(function (li) {
        var ok = (khu === 'all' || li.dataset.tags.split(' ').indexOf(khu) !== -1)
          && (loai === 'all' || li.dataset.loai === loai)
          && (!q || plain(li.dataset.name).indexOf(q) !== -1);
        li.hidden = !ok;
        return ok;
      });
      count.textContent = T('Hiển thị {a} / {b} vé', { a: shown.length, b: items.length });
      empty.hidden = shown.length > 0;
      Array.prototype.forEach.call(pills, function (a) {
        var on = a.dataset.khu === khu;
        a.classList.toggle('on', on);
        if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
      });
    };
    var xuong = function () { grid.style.scrollMarginTop = '96px'; grid.scrollIntoView({ behavior: 'smooth', block: 'start' }); };

    Array.prototype.forEach.call(pills, function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        if (oKhu) oKhu.value = a.dataset.khu;
        render();
      });
    });
    if (oKhu) oKhu.addEventListener('change', render);
    if (oLoai) oLoai.addEventListener('change', render);
    search.addEventListener('input', render);
    search.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); render(); xuong(); } });
    if (nut) nut.addEventListener('click', function () { render(); xuong(); });
    render();
  }

  /* ---------- Trang chi tiết vé ---------- */
  /* ---------- Tô màu cụm từ trong tiêu đề (mẫu chị Hân 09/12/2026) ----------
     Tên vé → xanh ngọc; phần sau dấu «–» trong H1 → vàng. Chỉ bọc <span>, chữ giữ nguyên (không ảnh hưởng SEO). */
  var to = function (el, cum, lop) {
    if (!el || !cum) return false;
    var i = el.textContent.toLowerCase().indexOf(cum.toLowerCase());
    if (i < 0 || el.querySelector('.' + lop)) return false;
    var w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), n, vt = 0;
    while ((n = w.nextNode())) {
      if (i >= vt && i + cum.length <= vt + n.length) {
        var r = document.createRange();
        r.setStart(n, i - vt);
        r.setEnd(n, i - vt + cum.length);
        var sp = document.createElement('span');
        sp.className = 'rt-to ' + lop;
        r.surroundContents(sp);
        return true;
      }
      vt += n.length;
    }
    return false;
  };
  // Cụm chung dài nhất (theo từ) giữa hai câu — tìm tên vé nằm trong H1
  var chung = function (a, b) {
    var x = a.split(/\s+/), y = b.toLowerCase().split(/\s+/), tot = '';
    for (var i = 0; i < x.length; i++) {
      for (var j = i + 1; j <= x.length; j++) {
        var c = x.slice(i, j).join(' ');
        if (c.length > tot.length && (' ' + y.join(' ') + ' ').indexOf(' ' + c.toLowerCase() + ' ') >= 0) tot = c;
      }
    }
    return tot;
  };
  var cat = document.querySelector('.rt-ticket-catalog');
  if (cat) {
    var h = cat.querySelector('.rt-hero h1');
    var tu = h && h.textContent.trim().split(/\s+/);
    if (tu && tu.length > 2) to(h, tu.slice(-2).join(' '), 'rt-to-ngoc');
  }
  var dt = document.querySelector('.rt-ticket-detail');
  if (dt) {
    var detail = dt, ten = (detail.querySelector('.rt-crumb [aria-current]') || {}).textContent || '';
    var h1 = detail.querySelector('.rt-summary h1');
    if (h1) {
      var phan = h1.textContent.split(/\s[–—-]\s|\s?[|｜]\s?|：/);
      var c = chung(phan[0].trim(), ten);
      if (c.split(' ').length >= 1 && c.length >= 3) to(h1, c, 'rt-to-ngoc');
      if (phan.length > 1 && phan[phan.length - 1].trim().length > 1) to(h1, phan[phan.length - 1].trim(), 'rt-to-vang');
    }
    ['#rt-packs-h', '#rt-faq-h'].forEach(function (s) { to(detail.querySelector(s), ten.trim(), 'rt-to-ngoc'); });
  }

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
    var setDate = function (iso, fromInput, giuO) {
      date = iso;
      Array.prototype.forEach.call(pills, function (p) { p.setAttribute('aria-pressed', !fromInput && p.dataset.date === iso ? 'true' : 'false'); });
      input.classList.toggle('is-on', !!iso);
      if (!giuO) input.value = iso || ''; // đang gõ tay ngày chưa hợp lệ: giữ chữ khách đang gõ
      blocked = !!(iso && thu && thu.indexOf(new Date(iso + 'T00:00:00Z').getUTCDay()) < 0);
      var ky = applyPrices(iso);
      dateNote.classList.toggle('is-err', blocked);
      dateNote.textContent = !iso ? (giuO ? T('Chọn ngày từ {a} đến {b}.', { a: vnDate(earliest), b: vnDate(input.max) }) : hanDat || T('Chưa chọn ngày sử dụng.'))
        : blocked ? T('{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.', { w: weekday(iso), t: pack.dataset.thuChu })
        : T('Ngày sử dụng: {w}, {d}', { w: weekday(iso), d: vnDate(iso) })
          + (ky ? T(' · giá áp dụng {k}', { k: ky.den === '9999-12-31' ? T('từ {d}', { d: vnDate(ky.tu) }) : vnDate(ky.tu) + '–' + vnDate(ky.den) }) + (ky.ghi ? ' (' + ky.ghi + ')' : '') : '');
      update();
    };
    Array.prototype.forEach.call(pills, function (p) {
      p.addEventListener('click', function () { setDate(p.dataset.date, false); });
    });
    // Gõ tay: trình duyệt báo «đổi» cả lúc năm còn gõ dở (0002…) → trước đây ô bị xoá trắng, không gõ được ngày (chị Hân 31/12/2026)
    input.addEventListener('change', function () {
      if (input.value && input.value >= earliest && input.value <= input.max) setDate(input.value, true);
      // ngày / tháng gõ dở (gõ «0» của «05») trình duyệt báo rỗng → không ghi đè ô, giữ chữ khách đang gõ (chị Hân 02/01/2027)
      else setDate(null, true, true);
    });
    input.addEventListener('blur', function () { if (!date && input.value) input.value = ''; });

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
    // Tóm tắt đơn hàng dưới ô email: ngày sử dụng + từng loại khách × giá (chị Hân 19/12/2026)
    var tom = document.createElement('div');
    tom.className = 'rt-tom';
    tom.setAttribute('aria-live', 'polite');
    total.parentNode.parentNode.insertBefore(tom, total.parentNode);
    var TEN_KHACH = { adult: T('Người lớn'), child: T('Trẻ em'), senior: T('Người cao tuổi') };
    var pay = book.querySelector('.rt-pay');
    var preview = book.querySelector('.rt-preview');
    var sum = function () {
      return rows.reduce(function (s, row) {
        return row.dataset.price === '' ? s : s + qty[row.dataset.type] * Number(row.dataset.price);
      }, 0);
    };
    function update() {
      var people = rows.reduce(function (s, row) { return s + qty[row.dataset.type]; }, 0);
      // Chọn cách thanh toán (chị Hân 31/12/2026): OnePay cộng 3% phí vào tóm tắt + tổng; trang thanh toán của đơn tự chọn đúng cách (#89528)
      var op = book.elements.cach_tt && book.elements.cach_tt.value === 'onepay', phi = op ? Math.round(sum() * 0.03) : 0;
      total.textContent = dong(sum() + phi);
      var dong_tom = rows.filter(function (row) { return row.dataset.price !== '' && qty[row.dataset.type] > 0; }).map(function (row) {
        var k = row.dataset.type, n = qty[k];
        return '<p><span>' + n + 'x ' + (TEN_KHACH[k] || k) + '</span><strong>' + dong(n * Number(row.dataset.price)) + '</strong></p>';
      });
      tom.innerHTML = '<div class="rt-tom-dau"><span>' + T('Tóm tắt đơn hàng') + '</span><span class="rt-tom-ngay">'
        + (date ? T('Ngày: {d}', { d: vnDate(date) }) : T('Chưa chọn ngày')) + '</span></div>' + dong_tom.join('')
        + (phi ? '<p class="rt-tom-phi"><span>' + T('Phí thanh toán OnePay (3%)') + '</span><strong>+' + dong(phi) + '</strong></p>' : '');
      tom.hidden = !dong_tom.length;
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

    [].forEach.call(book.querySelectorAll('input[name="cach_tt"]'), function (o) { o.addEventListener('change', update); });
    update();
  });

})();

/* Điện thoại: thanh «Giá từ · Chọn gói» dính dưới đáy trang vé (như Tour trong ngày, chị Hân 29/12/2026); ẩn khi đang ở khu chọn gói */
(function () {
  var main = document.querySelector('.rt-ticket-detail');
  var cta = main && main.querySelector('.rt-price-cta');
  if (!cta || main.classList.contains('rt-ve-ngung')) return;
  var gia = cta.querySelector('strong'), nho = cta.querySelector('small'), nut = cta.querySelector('a.rt-btn');
  var bar = document.createElement('div');
  bar.className = 'rt-ve-mbar';
  bar.innerHTML = '<div>' + (nho ? '<small>' + nho.textContent + '</small>' : '') + '<strong>' + (gia ? gia.textContent : '') + '</strong></div>' +
    '<a href="#chon-goi">' + (window.RT_VTQ_T && window.RT_VTQ_T['Chọn gói'] ? window.RT_VTQ_T['Chọn gói'] : (document.documentElement.lang || 'vi').indexOf('vi') === 0 ? 'Chọn gói' : 'Select') + '</a>';
  document.body.appendChild(bar);
  document.documentElement.classList.add('rt-co-mbar');
  var goi = document.getElementById('chon-goi');
  var xem = function () {
    var r = goi ? goi.getBoundingClientRect() : null, c = cta.getBoundingClientRect();
    var an = c.bottom > 0 && c.top < window.innerHeight; // nút giá ở đầu trang còn thấy
    if (r && r.top < window.innerHeight * 0.6 && r.bottom > 120) an = true; // đang ở khu chọn gói
    bar.classList.toggle('an', an);
  };
  window.addEventListener('scroll', xem, { passive: true });
  xem();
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

