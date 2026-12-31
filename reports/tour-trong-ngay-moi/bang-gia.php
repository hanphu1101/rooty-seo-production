
/* ===================================================================================================
 * Bảng giá đặt tour trong ngày (chị Hân 21/12/2026) — khung CMS + bộ tính giá dùng chung cho trang và máy chủ.
 * Số liệu: wiki KHU 01 · 02.1–02.8 (giá bán, đọc 21/12/2026), nạp bằng nút ở «Sản phẩm › Cài đặt tour trong ngày».
 * - Tour ghép: giá gói theme (+ «Giá theo ngày đi», − ưu đãi nhóm #87044) + phụ thu đón / hành lý / Seawalker − tự túc / bữa ăn.
 * - Tour riêng: giá theo bậc số vé (trẻ em = 1/2 vé), tối thiểu N khách, giảm % theo wiki, + vé đi kèm, phụ thu đón theo loại xe, HDV.
 * - Khách cũ: chỉ ghi nhận SĐT vào đơn để CSKH xác nhận (chị chốt 21/12/2026), không trừ tiền online.
 * Máy chủ tính lại từ CMS sau khi theme tạo đơn; không dùng số tiền trình duyệt gửi.
 * =================================================================================================== */

/** Tour đã bật giao diện mới cho khách (ô «Bật giao diện mới cho khách», tab ①) — chị Hân 22/12/2026 bật trước 2 tour. */
function rooty_tnd_bat( $id ) {
	return function_exists( 'get_field' ) && (bool) get_field( 'rt_bt_bat', rooty_tnd_vi( $id ) );
}

function rooty_tnd_vi( $id ) {
	$vi = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', true, 'vi' );
	return $vi ?: (int) $id;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f   = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $n, 'name' => 'rt_bt_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$s   = function ( $p, $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t ), $x );
	};
	$w   = function ( $x ) {
		return array( 'wrapper' => array( 'width' => (string) $x ) );
	};
	$tab = function ( $n, $l ) {
		return array( 'key' => 'field_rtbt_tab_' . $n, 'label' => $l, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rtbt',
		'title'      => 'Rooty · Tour trong ngày (giao diện mới)',
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'location'   => array( array( array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:tour-trong-ngay' ) ) ),
		'fields'     => array(
			$tab( 'chung', '① Gói & bảng giá' ),
			$f( 'bat', 'Bật giao diện mới cho khách', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Bật: khách mở trang tour (tiếng Việt) thấy giao diện mới (đặt + thanh toán trên giao diện mới). Tắt: khách thấy giao diện cũ; xem thử giao diện mới bằng nút «Xem thử» (?giao_dien=moi).' ) ),
			$f( 'ngung', 'Ngưng bán (trang danh mục)', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Bật: thẻ tour ở trang «Tour Phú Quốc trong ngày» hiện «Ngưng bán» và nút «Xem tour». Tắt: tour chưa có giá hiện «Liên hệ».' ) ),
			$f( 'kv', 'Khu vực (trang danh mục)', 'select', $w( 50 ) + array( 'choices' => array( '' => 'Tự động theo tên tour', 'nam-dao' => 'Nam Đảo', 'bac-dao' => 'Bắc Đảo' ), 'default_value' => '', 'instructions' => 'Nút lọc ở trang «Tour Phú Quốc trong ngày». Tên nút sửa ở «Cài đặt tour trong ngày».' ) ),
			$f( 'bat_ngoai', 'Bật cả các ngôn ngữ khác (EN · RU · ZH · KO · JA)', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Cần bật ô bên trái. Trang bản dịch dùng giao diện mới: chữ giao diện dịch sẵn, nội dung lấy từ bản dịch của tour, giá / gói / phụ thu theo bản tiếng Việt. Chỉ nhập ở bản tiếng Việt.' ) ),
			array( 'key' => 'field_rtbt_goi_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Gói dịch vụ (tên + giá thường) và giá theo ngày / tháng / mùa của tour ghép nhập ở đây — trang đang bán (giao diện cũ) và giao diện mới cùng dùng. Đợt lễ Tết cho nhiều tour cùng lúc: «Sản phẩm › Phụ thu lễ Tết (vé + tour)». Giờ chốt đặt, loại xe, trải nghiệm, vùng đón: «Sản phẩm › Cài đặt tour trong ngày». <a id="rtt-cms-xem" target="_blank" rel="noopener">Xem thử giao diện mới ↗</a></div><div id="rtt-cms-goi"></div><div id="rtt-cms-gnd"></div>' ),
			$f( 'ma_ghep', 'Mã tour ghép (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'G4' ) ),
			$f( 'ma_rieng', 'Mã tour riêng (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'V4' ) ),
			$f( 'vat', 'Ghi chú VAT (hiện ở bảng giá tour riêng)', 'text', $w( 50 ) + array( 'placeholder' => 'Đã gồm VAT 8%' ) ),
			$f( 'uu_dai', 'Dòng ưu đãi tour ghép (hiện dưới nút chọn gói)', 'text', $w( 50 ) + array( 'placeholder' => 'Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé' ) ),
			$f( 'huy', 'Dòng huỷ dưới nút thanh toán', 'text', $w( 50 ) + array( 'placeholder' => 'Hủy miễn phí trước 22h00 ngày trước ngày đi' ) ),
			$f( 'b2c', 'Ưu đãi B2C / khách · giá gạch = giá bán tour ghép + mức này (0 = không gạch)', 'number', $w( 25 ) + array( 'instructions' => 'Theo 01.1 mục 4. Có số ở đây thì ô «Giá gạch cũ» của gói không dùng nữa; để 0 / trống thì giá gạch lấy ô «Giá gạch cũ».' ) ),
			$f( 'b2c_den', 'Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi', 'date_picker', $w( 25 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'instructions' => 'Trống = luôn áp (chính sách bán hàng −100k + giảm nhóm áp mọi ngày đi; vd G4 / G2 từ 02/01/2027: gạch 900.000 / 1.650.000, bán 800.000 / 1.550.000 theo dòng giá theo ngày — chị Hân 22/12/2026). Điền ngày = ngày đi sau mốc này bán đúng giá, không gạch giá, không giảm nhóm.' ) ),
			$tab( 'rieng', '② Tour riêng (VIP)' ),
			$f( 'rieng_bat', 'Cho đặt + thanh toán tour riêng online', 'true_false', $w( 25 ) + array( 'ui' => 1 ) ),
			$f( 'rieng_min', 'Số khách tối thiểu', 'number', $w( 25 ) + array( 'instructions' => 'Đoàn ít hơn trả bằng tổng tiền mức tối thiểu.' ) ),
			$f( 'rieng_giam', 'Giảm % tour riêng', 'select', $w( 25 ) + array( 'choices' => array( 'khong' => 'Không giảm', 'tu10' => 'Giảm từ 10 vé', 'luon' => 'Luôn giảm' ) ) ),
			$f( 'rieng_giam_pt', 'Mức giảm (%)', 'number', $w( 25 ) ),
			$f( 'rieng_bac', 'Bậc giá tour riêng theo số vé (trẻ em 1m–1m4 = 1/2 vé)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'rieng_bac', 'tu', 'Từ (vé)', 'number' ),
					$s( 'rieng_bac', 'den', 'Đến (vé) · trống = trở lên', 'number' ),
					$s( 'rieng_bac', 'nl', 'Giá / khách (0 = điều hành báo giá)', 'number' ),
					$s( 'rieng_bac', 'te', 'Giá trẻ em / khách · trống = 1/2', 'number' ),
				),
			) ),
			$f( 've_ten', 'Vé đi kèm tour riêng (tên)', 'text', $w( 40 ) ),
			$f( 've_nl', 'Vé đi kèm · người lớn', 'number', $w( 20 ) ),
			$f( 've_te', 'Vé đi kèm · trẻ em', 'number', $w( 20 ) ),
			$f( 've_tu_chon', 'Vé đi kèm do khách chọn', 'true_false', $w( 20 ) + array( 'ui' => 1 ) ),
			$f( 'gia_ngay', 'Giá tour riêng theo ngày / mùa / lễ (cộng / trừ trên bảng giá theo số khách)', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm khoảng ngày',
				'instructions' => 'Tour riêng tính giá theo số khách nên theo ngày chỉ cộng / trừ: % hoặc số tiền mỗi khách (số âm = giảm). Dòng trên được ưu tiên. Đợt lễ Tết áp hàng loạt ở «Sản phẩm › Phụ thu lễ Tết (vé + tour)» tự ghi vào đây.',
				'sub_fields'   => array(
					$s( 'gia_ngay', 'tu', 'Từ ngày', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'den', 'Đến ngày (trống = 1 ngày)', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'kieu', 'Kiểu', 'select', array( 'choices' => array( 'pt' => 'Cộng / trừ %', 'cong' => 'Cộng / trừ tiền mỗi khách' ) ) ),
					$s( 'gia_ngay', 'nl', 'Mức (% hoặc đ / người lớn)', 'number' ),
					$s( 'gia_ngay', 'te', 'Trẻ em (đ, chỉ kiểu tiền · trống = 0)', 'number' ),
					$s( 'gia_ngay', 'ghi', 'Ghi chú hiện cho khách', 'text' ),
				),
			) ),
			$tab( 'don', '③ Điểm đón & dịch vụ' ),
			$f( 'don_mien_phi', 'Tour ghép miễn phí đưa đón mọi khu vực', 'true_false', $w( 33 ) + array( 'ui' => 1 ) ),
			$f( 'tu_tuc', 'Tour ghép · khách tự túc giảm (đ / khách) · 0 = không cho chọn', 'number', $w( 33 ) ),
			$f( 'hanh_ly', 'Tour ghép · hành lý chiếm ghế (đ / ghế)', 'number', $w( 33 ) ),
			$f( 'don', 'Phụ thu đón ngoài khu vực · tour ghép', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Mức theo nhóm khách; -1 = tour ghép không đón ở khu vực này. «Theo khách» (nếu có) thay mức nhóm, dạng 1-2:100000,3-4:50000 (đ / khách theo cỡ nhóm). Khu vực trung tâm luôn miễn phí.',
				'sub_fields'   => array(
					$s( 'don', 'ten', 'Khu vực', 'text' ),
					$s( 'don', 'muc', 'Mức / nhóm', 'number' ),
					$s( 'don', 'bac', 'Theo khách', 'text' ),
				),
			) ),
			$f( 'don_rieng', 'Phụ thu đón / điểm ngoài lịch trình · tour riêng (đ / xe; -1 = liên hệ vận hành)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'don_rieng', 'ten', 'Khu vực / điểm', 'text' ),
					$s( 'don_rieng', 'x7', 'Xe 7', 'number' ),
					$s( 'don_rieng', 'x16', 'Xe 16', 'number' ),
					$s( 'don_rieng', 'x29', 'Xe 29', 'number' ),
					$s( 'don_rieng', 'x34', 'Xe 34', 'number' ),
					$s( 'don_rieng', 'x45', 'Xe 45', 'number' ),
				),
			) ),
			$f( 'khong_xe', 'Tour riêng · cho chọn «không dùng xe» (giảm theo loại xe ở Cài đặt)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			array( 'key' => 'field_rtbt_dv_ghi', 'label' => 'Dịch vụ', 'name' => '', 'type' => 'message', 'message' => 'Bữa ăn, hướng dẫn viên, trải nghiệm mở rộng.' ),
			$f( 'an_ten', 'Bữa ăn được giảm khi không dùng (tên)', 'text', $w( 25 ) + array( 'placeholder' => 'bữa trưa' ) ),
			$f( 'an_nl', 'Giảm · người lớn (đ / khách) · trống = không có mục này', 'number', $w( 25 ) ),
			$f( 'an_te', 'Giảm · trẻ em · trống = như người lớn', 'number', $w( 25 ) ),
			$f( 'an_rieng', 'Giảm · tour riêng (nếu khác)', 'number', $w( 25 ) ),
			$f( 'hdv', 'Phụ thu HDV ngoại ngữ · tour riêng (đ / ngày)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $s( 'hdv', 'ten', 'Ngôn ngữ', 'text' ), $s( 'hdv', 'muc', 'Phụ thu', 'number' ) ),
			) ),
			$f( 'khong_hdv', 'Tour riêng · không dùng HDV giảm (đ / đoàn) · 0 = không cho chọn', 'number', $w( 50 ) ),
			$f( 'seawalker', 'Bán kèm trải nghiệm mở rộng (danh sách ở «Cài đặt tour trong ngày»)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			$tab( 'noidung', '④ Nội dung trang tour' ),
			$f( 'phan', 'Khối nào hiện ở phần nào (máy tự ghi từ ô «Hiện ở phần» của từng khối)', 'textarea', array( 'rows' => 2 ) ),
			$f( 'h2_ten', 'Tên ngắn của tour dùng trong tiêu đề H2 các phần', 'text', $w( 40 ) + array( 'placeholder' => 'vd: tour 3 đảo Phú Quốc', 'instructions' => 'Trống = tự lấy phần đầu tên tour (trước dấu «–»). Viết thường như giữa câu.' ) ),
			$f( 'h2_1', 'Tiêu đề H2 Phần 1 · Giới thiệu', 'text', $w( 60 ) + array( 'placeholder' => '[Tên ngắn] có gì nổi bật? (trống = tự ghép)' ) ),
			array( 'key' => 'field_rtbt_nd_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Sắp theo đúng Phần 1 – 4 trên trang tour. Giao diện cũ và mới cùng đọc các ô này.</div><div id="rtt-cms-nd"></div>' ),
		),
	) );
	if ( function_exists( 'acf_add_options_sub_page' ) ) {
		acf_add_options_sub_page( array(
			'page_title'  => 'Cài đặt đặt tour trong ngày',
			'menu_title'  => 'Cài đặt tour trong ngày',
			'menu_slug'   => 'rooty-tnd-cai-dat',
			'parent_slug' => 'edit.php?post_type=product',
			'capability'  => 'manage_woocommerce',
		) );
	}
	$o = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rttnd_' . $n, 'name' => 'rt_tnd_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$q = function ( $p, $n, $l, $t ) {
		return array( 'key' => 'field_rttnd_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rttnd',
		'title'    => 'Khung thanh toán tour trong ngày',
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'rooty-tnd-cai-dat' ) ) ),
		'fields'   => array(
			$o( 'xe', 'Loại xe tour riêng theo số khách (phụ thu đón theo xe, giảm khi không dùng xe)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $q( 'xe', 'cho', 'Xe (chỗ)', 'number' ), $q( 'xe', 'den', 'Đến (khách)', 'number' ), $q( 'xe', 'giam', 'Không dùng xe giảm (đ / tour)', 'number' ) ),
			) ),
			$o( 'chot_gio', 'Giờ chốt đặt online (giờ Việt Nam, 0–23)', 'number', array( 'default_value' => 15, 'min' => 0, 'max' => 23, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 15 = phải đặt trước 15:00. Chỉ dùng để khoá ngày, không hiện giờ chốt ra ngoài.' ) ),
			$o( 'chot_ngay', 'Số ngày phải đặt trước ngày đi', 'number', array( 'default_value' => 1, 'min' => 0, 'max' => 30, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 1 + 15 giờ: đi ngày 22 phải đặt trước 15:00 ngày 21. Ngày bị khoá: khách thấy «không còn nhận đặt online, chọn ngày khác hoặc gọi hotline».' ) ),
			$o( 'dm_bat', 'Trang danh mục «Tour Phú Quốc trong ngày» · bật giao diện mới cho khách', 'true_false', array( 'ui' => 1, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Bật: khách mở trang danh mục tiếng Việt thấy giao diện mới (không đổi URL, tiêu đề, SEO). Tắt: giao diện cũ; xem thử bằng ?giao_dien=moi.' ) ),
			$o( 'dm_bat_ngoai', 'Trang danh mục · bật cả các ngôn ngữ khác (EN · RU · ZH · KO · JA)', 'true_false', array( 'ui' => 1, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Cần bật ô bên trái. Chữ giao diện dịch sẵn; tiêu đề, mô tả, nội dung SEO lấy từ bản dịch của trang; danh sách tour + thứ tự theo bản tiếng Việt.' ) ),
			$o( 'kv_tat', 'Trang danh mục · nút «tất cả»', 'text', array( 'default_value' => 'Tất cả', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Nút lọc khu vực ở trang «Tour Phú Quốc trong ngày» (số tour tự thêm trong ngoặc).' ) ),
			$o( 'kv_nam', 'Trang danh mục · nút Nam Đảo', 'text', array( 'default_value' => '🏝️ Nam Đảo', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Tour nào thuộc nhóm nào: ô «Khu vực (trang danh mục)» trong tab ① của từng tour.' ) ),
			$o( 'kv_bac', 'Trang danh mục · nút Bắc Đảo', 'text', array( 'default_value' => '⭐ Bắc Đảo', 'wrapper' => array( 'width' => '33' ) ) ),
			$o( 'vung', 'Vùng đón trên bản đồ (khách gõ địa chỉ / kéo ghim → tự nhận vùng → phụ thu theo bảng «Điểm đón» của từng tour)', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Vẽ / sửa vùng trên bản đồ bên dưới. «Khớp tên điểm đón»: chữ có trong tên dòng điểm đón của tour (cách nhau dấu ;), vd «Cửa Cạn». Chỉ các vùng khớp dòng điểm đón có tiền trong bảng của tour mới phụ thu; điểm ngoài mọi vùng = không phụ thu (0đ). Dòng «liên hệ» → khách thấy «Vận hành sẽ xác nhận phụ thu qua Zalo».',
				'sub_fields'   => array(
					$q( 'vung', 'ten', 'Tên vùng', 'text' ), $q( 'vung', 'khop', 'Khớp tên điểm đón (;)', 'text' ), $q( 'vung', 'mien_phi', 'Miễn phụ thu (1 = có)', 'number' ),
					$q( 'vung', 'poly', 'Toạ độ vùng (JSON [[vĩ độ, kinh độ], …] – vẽ trên bản đồ)', 'textarea' ),
				),
			) ),
			$o( 'seawalker', 'Trải nghiệm mở rộng bán kèm tour (wiki 04.3 · OCEAN, giá niêm yết)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$q( 'seawalker', 'nhom', 'Nhóm (vd Lặn biển / Thể thao biển)', 'text' ), $q( 'seawalker', 'ten', 'Dịch vụ', 'text' ), $q( 'seawalker', 'mo_ta', 'Mô tả ngắn', 'text' ),
					$q( 'seawalker', 'gia', 'Giá', 'number' ), $q( 'seawalker', 'dv', 'Tính theo (khách / lượt)', 'text' ), $q( 'seawalker', 'goc', 'Giá gạch (nếu có)', 'number' ),
				),
			) ),
		),
	) );
} );

/** Số nguyên từ ô CMS; '' giữ nguyên rỗng khi $rong. */
function rooty_tnd_so( $v, $rong = false ) {
	if ( $rong && ( null === $v || '' === $v ) ) {
		return '';
	}
	return (int) round( (float) $v );
}

/** Cấu hình bảng giá của tour (đọc từ bản tiếng Việt). null = tour chưa có bảng giá. */
function rooty_tnd_cfg( $pid ) {
	static $c = array();
	$vi = rooty_tnd_vi( $pid );
	if ( isset( $c[ $vi ] ) ) {
		return $c[ $vi ];
	}
	$g = function ( $k ) use ( $vi ) {
		return get_field( 'rt_bt_' . $k, $vi );
	};
	$bac = array();
	foreach ( (array) $g( 'rieng_bac' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['tu'] ?? 0 ) > 0 ) {
			$bac[] = array( 'tu' => (int) $r['tu'], 'den' => rooty_tnd_so( $r['den'] ?? '', true ), 'nl' => rooty_tnd_so( $r['nl'] ?? 0 ), 'te' => rooty_tnd_so( $r['te'] ?? '', true ) );
		}
	}
	usort( $bac, function ( $a, $b ) { return $a['tu'] <=> $b['tu']; } );
	$don = array();
	foreach ( (array) $g( 'don' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$don[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ), 'bac' => trim( (string) ( $r['bac'] ?? '' ) ) );
		}
	}
	$dr = array();
	foreach ( (array) $g( 'don_rieng' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$x = array( 'ten' => trim( $r['ten'] ) );
			foreach ( array( 7, 16, 29, 34, 45 ) as $ch ) {
				$x[ 'x' . $ch ] = rooty_tnd_so( $r[ 'x' . $ch ] ?? -1, true );
			}
			$dr[] = $x;
		}
	}
	$hdv = array();
	foreach ( (array) $g( 'hdv' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$hdv[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ) );
		}
	}
	$cfg = array(
		'ma_ghep' => trim( (string) $g( 'ma_ghep' ) ), 'ma_rieng' => trim( (string) $g( 'ma_rieng' ) ), 'vat' => trim( (string) $g( 'vat' ) ),
		'uu_dai' => trim( (string) $g( 'uu_dai' ) ), 'huy' => trim( (string) $g( 'huy' ) ), 'b2c' => rooty_tnd_so( $g( 'b2c' ) ), 'b2c_den' => (string) $g( 'b2c_den' ),
		'rieng_bat' => (bool) $g( 'rieng_bat' ) && $bac, 'rieng_min' => max( 1, (int) $g( 'rieng_min' ) ), 'rieng_giam' => (string) ( $g( 'rieng_giam' ) ?: 'khong' ),
		'rieng_giam_pt' => (float) $g( 'rieng_giam_pt' ), 'rieng_bac' => $bac,
		've_ten' => trim( (string) $g( 've_ten' ) ), 've_nl' => rooty_tnd_so( $g( 've_nl' ) ), 've_te' => rooty_tnd_so( $g( 've_te' ) ), 've_tu_chon' => (bool) $g( 've_tu_chon' ),
		'don_mien_phi' => (bool) $g( 'don_mien_phi' ), 'tu_tuc' => rooty_tnd_so( $g( 'tu_tuc' ) ), 'hanh_ly' => rooty_tnd_so( $g( 'hanh_ly' ) ),
		'don' => $don, 'don_rieng' => $dr, 'khong_xe' => (bool) $g( 'khong_xe' ),
		'an_ten' => trim( (string) $g( 'an_ten' ) ), 'an_nl' => rooty_tnd_so( $g( 'an_nl' ), true ), 'an_te' => rooty_tnd_so( $g( 'an_te' ), true ), 'an_rieng' => rooty_tnd_so( $g( 'an_rieng' ), true ),
		'hdv' => $hdv, 'khong_hdv' => rooty_tnd_so( $g( 'khong_hdv' ) ), 'seawalker' => (bool) $g( 'seawalker' ),
		'gia_ngay' => rooty_tnd_doc_gia( $g( 'gia_ngay' ), false ),
	);
	$co = $cfg['ma_ghep'] || $bac || $don || $cfg['hanh_ly'] || '' !== $cfg['an_nl'];
	return $c[ $vi ] = $co ? $cfg : null;
}

/** Cài đặt chung: tỷ giá, loại xe, Seawalker. */
function rooty_tnd_opt() {
	static $o = null;
	if ( null !== $o ) {
		return $o;
	}
	$o = array( 'ty_gia' => array(), 'xe' => array(), 'seawalker' => array(), 'vung' => array() );
	// «Cài đặt tour trong ngày» nhập một lần ở bản tiếng Việt: trang / đơn bản dịch (EN, RU…) cũng đọc bản đó
	// (WPML tách trang cài đặt theo ngôn ngữ → trước đây trang tiếng Anh không có dịch vụ biển, vùng đón — chị Hân 22/12/2026)
	$vi_opt = function () { return 'vi'; };
	add_filter( 'acf/settings/current_language', $vi_opt, 100 );
	foreach ( (array) get_field( 'rt_tnd_vung', 'option' ) as $r ) {
		$p = is_array( $r ) ? json_decode( (string) ( $r['poly'] ?? '' ), true ) : null;
		if ( is_array( $p ) && count( $p ) >= 3 && trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$o['vung'][] = array(
				'ten'  => trim( $r['ten'] ),
				'khop' => array_values( array_filter( array_map( 'trim', explode( ';', (string) ( $r['khop'] ?? '' ) ) ) ) ),
				'mp'   => (bool) (int) ( $r['mien_phi'] ?? 0 ),
				'poly' => array_values( array_map( function ( $x ) { return array( round( (float) $x[0], 6 ), round( (float) $x[1], 6 ) ); }, array_filter( $p, function ( $x ) { return is_array( $x ) && 2 === count( $x ); } ) ) ),
			);
		}
	}
	if ( ! function_exists( 'get_field' ) ) {
		remove_filter( 'acf/settings/current_language', $vi_opt, 100 );
		return $o;
	}
	// Tỷ giá: dùng chung trang «Cài đặt tiền tệ» của theme (ACF g_curr_list: 1 VNĐ = x ngoại tệ), không nhập lại
	foreach ( (array) get_field( 'g_curr_list', 'option' ) as $ma => $x ) {
		if ( is_string( $ma ) && (float) $x > 0 ) {
			$o['ty_gia'][] = array( 'ma' => strtoupper( $ma ), 'vnd' => 1 / (float) $x );
		}
	}
	foreach ( (array) get_field( 'rt_tnd_xe', 'option' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['cho'] ?? 0 ) > 0 ) {
			$o['xe'][] = array( 'cho' => (int) $r['cho'], 'den' => (int) ( $r['den'] ?? 0 ) ?: 999, 'giam' => rooty_tnd_so( $r['giam'] ?? 0 ) );
		}
	}
	usort( $o['xe'], function ( $a, $b ) { return $a['den'] <=> $b['den']; } );
	foreach ( (array) get_field( 'rt_tnd_seawalker', 'option' ) as $r ) {
		if ( is_array( $r ) && trim( (string) ( $r['ten'] ?? '' ) ) && (int) ( $r['gia'] ?? 0 ) > 0 ) {
			$o['seawalker'][] = array(
				'nhom' => trim( (string) ( $r['nhom'] ?? '' ) ), 'ten' => trim( $r['ten'] ), 'mo_ta' => trim( (string) ( $r['mo_ta'] ?? '' ) ),
				'gia' => rooty_tnd_so( $r['gia'] ), 'dv' => trim( (string) ( $r['dv'] ?? '' ) ) ?: 'khách', 'goc' => rooty_tnd_so( $r['goc'] ?? 0 ),
			);
		}
	}
	$o['dm_bat']       = (bool) get_field( 'rt_tnd_dm_bat', 'option' ); // trang danh mục: bật giao diện mới
	$o['dm_bat_ngoai'] = (bool) get_field( 'rt_tnd_dm_bat_ngoai', 'option' );
	$o['kv'] = array( // tên 3 nút lọc khu vực ở trang danh mục
		'all'     => trim( (string) get_field( 'rt_tnd_kv_tat', 'option' ) ) ?: 'Tất cả',
		'nam-dao' => trim( (string) get_field( 'rt_tnd_kv_nam', 'option' ) ) ?: '🏝️ Nam Đảo',
		'bac-dao' => trim( (string) get_field( 'rt_tnd_kv_bac', 'option' ) ) ?: '⭐ Bắc Đảo',
	);
	$g             = get_field( 'rt_tnd_chot_gio', 'option' );
	$n             = get_field( 'rt_tnd_chot_ngay', 'option' );
	$o['chot_gio']  = '' === (string) $g || null === $g ? 15 : max( 0, min( 23, (int) $g ) );
	$o['chot_ngay'] = '' === (string) $n || null === $n ? 1 : max( 0, min( 30, (int) $n ) );
	remove_filter( 'acf/settings/current_language', $vi_opt, 100 );
	return $o;
}

/** Dòng giá theo ngày / tháng từ CMS → mảng gọn (bỏ dòng thiếu dữ liệu). */
function rooty_tnd_doc_gia( $rows, $thang ) {
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( ! is_array( $r ) || '' === (string) ( $r['nl'] ?? '' ) || ( $thang ? empty( $r['thang'] ) : empty( $r['tu'] ) ) ) {
			continue;
		}
		$x = array( 'kieu' => (string) ( ( $r['kieu'] ?? '' ) ?: 'pt' ), 'nl' => (int) $r['nl'], 'te' => '' === (string) ( $r['te'] ?? '' ) ? '' : (int) $r['te'], 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ) );
		if ( $thang ) {
			$x['thang'] = (int) $r['thang'];
			$x['nam']   = (int) ( $r['nam'] ?? 0 );
		} else {
			$x['tu']  = (string) $r['tu'];
			$x['den'] = (string) ( ( $r['den'] ?? '' ) ?: $r['tu'] );
		}
		$out[] = $x;
	}
	return $out;
}

/** «Cộng / trừ tiền» (ô trẻ em trống = 0) hoặc «%» (ô người lớn là %, áp cả trẻ em), làm tròn 1.000 đ. */
function rooty_tnd_dieu_chinh( $gia, $qt, $muc ) {
	if ( 'pt' === $qt['kieu'] ) {
		return $gia > 0 ? max( 0, (int) ( round( $gia * ( 100 + $qt['nl'] ) / 100 / 1000 ) * 1000 ) ) : 0;
	}
	return max( 0, $gia + (int) $muc );
}

/** Giá tour riêng theo ngày (tab Tour riêng): dòng trên cùng khớp ngày đi; null = không có. Tour ghép theo ngày dùng «Giá theo ngày đi». */
function rooty_tnd_quy_tac( $cfg, $ngay ) {
	foreach ( $ngay ? $cfg['gia_ngay'] : array() as $r ) {
		if ( 'gia' !== $r['kieu'] && $ngay >= $r['tu'] && $ngay <= $r['den'] ) {
			return $r;
		}
	}
	return null;
}

/** Ngày đi sớm nhất còn nhận đặt online (giờ Việt Nam): đi ngày D phải đặt trước «giờ chốt» của ngày D − «số ngày». */
function rooty_tnd_ngay_som() {
	$o   = rooty_tnd_opt();
	$now = new DateTime( 'now', new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	$som = ( clone $now )->setTime( 0, 0 )->modify( '+' . ( $o['chot_ngay'] + ( (int) $now->format( 'G' ) >= $o['chot_gio'] ? 1 : 0 ) ) . ' day' );
	return $som->format( 'Y-m-d' );
}

function rooty_tnd_la_ghep( $ten, $pid = 0 ) {
	if ( preg_match( '/gh[eé]p|join|shared|group/iu', wp_strip_all_tags( (string) $ten ) ) ) {
		return true;
	}
	// bản dịch («Групповой тур», «拼团游»…): theo gói cùng vị trí ở bản tiếng Việt
	if ( $pid && rooty_tnd_vi( $pid ) !== (int) $pid && function_exists( 'rooty_tnd_goi' ) ) {
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten ) ) {
				return ! empty( $g['ghep'] );
			}
		}
	}
	return false;
}

/** Tên gói là tour riêng / VIP / private (mọi ngôn ngữ). */
function rooty_tnd_la_rieng_ten( $ten ) {
	return (bool) preg_match( '/riêng|rieng|private|vip|私人|包团|프라이빗|プライベート|貸切|индивидуал|частн/iu', wp_strip_all_tags( (string) $ten ) );
}

/** Trang này hiện giao diện mới cho khách: bản tiếng Việt theo ô «Bật giao diện mới cho khách»; bản dịch cần thêm ô «Bật cả các ngôn ngữ khác». */
function rooty_tnd_hien_moi( $id ) {
	if ( ! rooty_tnd_bat( $id ) ) {
		return false;
	}
	return 'vi' === rooty_tnd_ng() || (bool) get_field( 'rt_bt_bat_ngoai', rooty_tnd_vi( $id ) );
}

/** Loại xe theo tổng số người trên xe. */
function rooty_tnd_xe( $nguoi ) {
	foreach ( rooty_tnd_opt()['xe'] as $x ) {
		if ( $nguoi <= $x['den'] ) {
			return $x;
		}
	}
	return null;
}

/** «1-2:100000,3-4:50000» → mức theo cỡ nhóm. */
function rooty_tnd_theo_bac( $s, $n ) {
	foreach ( explode( ',', (string) $s ) as $p ) {
		if ( preg_match( '/^\s*(\d+)\s*-\s*(\d+)\s*:\s*(\d+)/', $p, $m ) && $n >= (int) $m[1] && $n <= (int) $m[2] ) {
			return (int) $m[3];
		}
	}
	return null;
}

/** Lựa chọn của khách (cookie rtt_chon do trang tour mới đặt ngay trước khi tạo đơn) — chỉ nhận số / chuỗi ngắn. */
function rooty_tnd_chon_cookie( $pid ) {
	$c = json_decode( wp_unslash( (string) ( $_COOKIE['rtt_chon'] ?? '' ) ), true );
	if ( ! is_array( $c ) || rooty_tnd_vi( (int) ( $c['pid'] ?? 0 ) ) !== rooty_tnd_vi( $pid ) ) {
		return null;
	}
	$sw = array();
	foreach ( (array) ( $c['sw'] ?? array() ) as $k => $v ) {
		$sw[ (int) $k ] = max( 0, min( 50, (int) $v ) );
	}
	return array(
		'don' => (int) ( $c['don'] ?? -1 ), 'hl' => max( 0, min( 20, (int) ( $c['hl'] ?? 0 ) ) ), 'an' => ! empty( $c['an'] ), 'hdv' => (int) ( $c['hdv'] ?? -1 ),
		've' => ! empty( $c['ve'] ), 'eb' => max( 0, min( 50, (int) ( $c['eb'] ?? 0 ) ) ), 'sw' => $sw,
		'cu' => substr( preg_replace( '/[^0-9+ .()-]/', '', (string) ( $c['cu'] ?? '' ) ), 0, 20 ),
		'tra' => (int) ( $c['tra'] ?? -9 ), 'dlat' => rooty_tnd_toa( $c['dlat'] ?? null, 9.8, 10.5 ), 'dlng' => rooty_tnd_toa( $c['dlng'] ?? null, 103.8, 104.15 ),
		'tlat' => rooty_tnd_toa( $c['tlat'] ?? null, 9.8, 10.5 ), 'tlng' => rooty_tnd_toa( $c['tlng'] ?? null, 103.8, 104.15 ),
	);
}

/** Toạ độ hợp lệ trong khung đảo Phú Quốc, ngoài khung → null. */
function rooty_tnd_toa( $v, $min, $max ) {
	return is_numeric( $v ) && (float) $v >= $min && (float) $v <= $max ? (float) $v : null;
}

/** Điểm (vĩ độ, kinh độ) nằm trong đa giác [[lat, lng], …] (tia cắt). */
function rooty_tnd_trong( $lat, $lng, $p ) {
	$c = false;
	for ( $i = 0, $j = count( $p ) - 1; $i < count( $p ); $j = $i++ ) {
		if ( ( $p[ $i ][0] > $lat ) !== ( $p[ $j ][0] > $lat ) && $lng < ( $p[ $j ][1] - $p[ $i ][1] ) * ( $lat - $p[ $i ][0] ) / ( $p[ $j ][0] - $p[ $i ][0] ) + $p[ $i ][1] ) {
			$c = ! $c;
		}
	}
	return $c;
}

/**
 * Máy chủ tự xác định điểm đón từ toạ độ (không tin lựa chọn trình duyệt khi có toạ độ):
 * -1 = không phụ thu (vùng miễn phụ thu, ngoài mọi vùng, vùng không khớp dòng nào – chị Hân 21/12/2026: chỉ các khu có tiền trong bảng mới phụ thu)
 * · k = dòng điểm đón thứ k của tour · -3 = dòng «liên hệ» → Vận hành xác nhận qua Zalo · -2 = tự túc (giữ nguyên).
 */
function rooty_tnd_diem( $cfg, $rieng, $c, $p, $mac ) {
	if ( -2 === $mac || null === ( $c[ $p . 'lat' ] ?? null ) || null === ( $c[ $p . 'lng' ] ?? null ) ) {
		return $mac;
	}
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( ! rooty_tnd_trong( $c[ $p . 'lat' ], $c[ $p . 'lng' ], $v['poly'] ) ) {
			continue;
		}
		if ( $v['mp'] ) {
			return -1;
		}
		foreach ( $rieng ? $cfg['don_rieng'] : $cfg['don'] as $k => $d ) {
			foreach ( $v['khop'] as $w ) {
				if ( false !== mb_stripos( $d['ten'], $w ) ) {
					return ( ! $rieng && $d['muc'] < 0 ) ? -3 : $k;
				}
			}
		}
		return -1;
	}
	return -1;
}

/** Tên vùng chứa toạ độ (ghi vào đơn). */
function rooty_tnd_ten_vung( $lat, $lng ) {
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( rooty_tnd_trong( $lat, $lng, $v['poly'] ) ) {
			return $v['ten'];
		}
	}
	return 'ngoài các vùng đã vẽ';
}

/**
 * Tính giá một lựa chọn (máy chủ). Trả về:
 * ok · loi · rieng · tour (tiền dòng tour) · phi [[tên, tiền]] · tong · ghi [ghi chú cho đơn] · don_gia_nl / don_gia_te (đơn giá tour để ghi đơn)
 */
function rooty_tnd_tinh( $pid, $ten_goi, $ngay, $nl, $te, $c ) {
	$cfg = rooty_tnd_cfg( $pid );
	$kq  = array( 'ok' => false, 'loi' => '', 'rieng' => false, 'tour' => 0, 'phi' => array(), 'tong' => 0, 'ghi' => array(), 'don_gia_nl' => 0, 'don_gia_te' => 0, 'dc' => false );
	if ( ! $cfg ) {
		// Tour chưa có «Bảng giá đặt tour» (chị Hân 24/12/2026): tính theo giá gói theme — người lớn / trẻ em × số khách, giá theo ngày đi.
		// Gói riêng / VIP / private hoặc chưa có giá → không tính (khách liên hệ), tránh lấy giá cả thuyền nhân đầu người.
		$goi = null;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten_goi ) ) {
				$goi = $g;
			}
		}
		if ( ! $goi || ! $goi['nl'] || rooty_tnd_la_rieng_ten( $goi['ten'] ) ) {
			$kq['loi'] = 'Tour chưa có bảng giá';
			return $kq;
		}
		$p_nl = $goi['nl'];
		$p_te = $goi['te'];
		foreach ( $goi['lich'] as $l ) {
			if ( $ngay && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
				$p_nl = $l['nl'] ?: $p_nl;
				$p_te = $l['te'] ?: $p_te;
				break;
			}
		}
		$kq['ok']         = true;
		$kq['tour']       = max( 0, (int) $nl ) * $p_nl + max( 0, (int) $te ) * $p_te;
		$kq['tong']       = $kq['tour'];
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		return $kq;
	}
	$nl   = max( 0, (int) $nl );
	$te   = max( 0, (int) $te );
	$eb   = (int) ( $c['eb'] ?? 0 );
	$tien = function ( $n ) {
		return number_format( (float) $n, 0, ',', '.' ) . 'đ';
	};
	$kq['rieng'] = ! rooty_tnd_la_ghep( $ten_goi, $pid );
	if ( $kq['rieng'] ) {
		if ( ! $cfg['rieng_bat'] ) {
			$kq['loi'] = 'Tour riêng chưa mở đặt online';
			return $kq;
		}
		$ve  = $nl + $te / 2;
		$bv  = max( (int) floor( $ve ), $cfg['rieng_min'] ); // bậc theo số vé quy đổi, làm tròn xuống (NEED VERIFICATION); dưới mức tối thiểu dùng bậc tối thiểu
		$bac = null;
		foreach ( $cfg['rieng_bac'] as $b ) {
			if ( $bv >= $b['tu'] && ( '' === $b['den'] || 0 === $b['den'] || $bv <= $b['den'] ) ) {
				$bac = $b;
			}
		}
		if ( ! $bac || ! $bac['nl'] ) {
			$kq['loi'] = 'Số khách này cần điều hành báo giá';
			return $kq;
		}
		$g_nl = $bac['nl'];
		$g_te = '' !== $bac['te'] ? $bac['te'] : (int) round( $g_nl / 2 );
		$qt   = rooty_tnd_quy_tac( $cfg, $ngay );
		if ( $qt ) { // tour riêng: cộng / trừ % hoặc tiền mỗi khách theo ngày đi
			$g_nl = rooty_tnd_dieu_chinh( $g_nl, $qt, $qt['nl'] );
			$g_te = rooty_tnd_dieu_chinh( $g_te, $qt, $qt['te'] );
			$kq['ghi'][] = 'Giá theo ngày đi: ' . ( $qt['ghi'] ?: ( $qt['nl'] >= 0 ? '+' : '' ) . ( 'pt' === $qt['kieu'] ? $qt['nl'] . '%' : $tien( $qt['nl'] ) . '/khách' ) );
		}
		$tour = $ve < $cfg['rieng_min'] ? $g_nl * $cfg['rieng_min'] : $nl * $g_nl + $te * $g_te;
		$kq['ghi'][] = 'Tour riêng ' . $cfg['ma_rieng'] . ': bậc ' . $bv . ' vé · ' . $tien( $g_nl ) . '/khách' . ( $te ? ' · trẻ em ' . $tien( $g_te ) : '' ) . ( $ve < $cfg['rieng_min'] ? ' · tính mức tối thiểu ' . $cfg['rieng_min'] . ' khách' : '' );
		if ( $cfg['rieng_giam_pt'] > 0 && ( 'luon' === $cfg['rieng_giam'] || ( 'tu10' === $cfg['rieng_giam'] && $ve >= 10 ) ) ) {
			$gg    = (int) ( round( $tour * $cfg['rieng_giam_pt'] / 100 / 1000 ) * 1000 );
			$tour -= $gg;
			$kq['ghi'][] = 'Ưu đãi tour riêng −' . rtrim( rtrim( number_format( $cfg['rieng_giam_pt'], 1, ',', '' ), '0' ), ',' ) . '%: −' . $tien( $gg );
		}
		if ( $cfg['ve_nl'] && ( ! $cfg['ve_tu_chon'] || ! empty( $c['ve'] ) ) ) {
			$tv    = $nl * $cfg['ve_nl'] + $te * $cfg['ve_te'];
			$tour += $tv;
			$kq['ghi'][] = $cfg['ve_ten'] . ': ' . $nl . ' × ' . $tien( $cfg['ve_nl'] ) . ( $te ? ' + ' . $te . ' × ' . $tien( $cfg['ve_te'] ) : '' );
		}
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $g_nl;
		$kq['don_gia_te'] = $g_te;
		$xe   = rooty_tnd_xe( $nl + $te + $eb );
		$don  = rooty_tnd_diem( $cfg, true, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$tra  = rooty_tnd_diem( $cfg, true, $c, 't', (int) ( $c['tra'] ?? -9 ) );
		// mức phụ thu theo xe của một điểm: 0 = không phụ thu, null = cần Vận hành xác nhận
		$mv   = function ( $k ) use ( $cfg, $xe ) {
			if ( -1 === $k || -9 === $k ) {
				return 0;
			}
			$d = $k >= 0 ? ( $cfg['don_rieng'][ $k ] ?? null ) : null;
			$m = ( $d && $xe ) ? ( $d[ 'x' . $xe['cho'] ] ?? -1 ) : -1;
			return ( '' === $m || $m < 0 ) ? null : (int) $m;
		};
		if ( -2 === $don ) {
			if ( $cfg['khong_xe'] && $xe && $xe['giam'] ) {
				$kq['phi'][] = array( 'Không dùng xe đưa đón (xe ' . $xe['cho'] . ' chỗ)', -$xe['giam'] );
			}
		} else {
			$m1 = $mv( $don );
			$m2 = $mv( $tra );
			if ( null === $m1 || null === $m2 ) {
				$kq['ghi'][] = 'Phụ thu đón / trả: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
			}
			$m = max( (int) $m1, (int) $m2 ); // đón và trả 2 điểm khác nhau: chỉ tính mức cao hơn
			if ( $m > 0 ) {
				$kk = (int) $m1 >= (int) $m2 ? $don : $tra;
				$kq['phi'][] = array( 'Phụ thu đón / trả ' . $cfg['don_rieng'][ $kk ]['ten'] . ' (xe ' . $xe['cho'] . ' chỗ)', $m );
			}
		}
		$h = (int) ( $c['hdv'] ?? -1 );
		if ( $h >= 0 && isset( $cfg['hdv'][ $h ] ) ) {
			$kq['phi'][] = array( 'HDV ' . $cfg['hdv'][ $h ]['ten'], $cfg['hdv'][ $h ]['muc'] );
		} elseif ( -2 === $h && $cfg['khong_hdv'] ) {
			$kq['phi'][] = array( 'Không dùng hướng dẫn viên', -$cfg['khong_hdv'] );
		}
		$an_n = '' !== $cfg['an_rieng'] ? $cfg['an_rieng'] : $cfg['an_nl'];
	} else {
		$goi = null;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten_goi ) ) {
				$goi = $g;
			}
		}
		if ( ! $goi ) {
			$kq['loi'] = 'Gói không khớp';
			return $kq;
		}
		$p_nl = $goi['nl'];
		$p_te = $goi['te'];
		foreach ( $goi['lich'] as $l ) { // dòng trên được ưu tiên, ô trống = giữ giá gói (giống #87722)
			if ( $ngay && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
				$p_nl = $l['nl'] ?: $p_nl;
				$p_te = $l['te'] ?: $p_te;
				break;
			}
		}
		$vq   = $nl + $te / 2;
		$b2c  = ! $cfg['b2c_den'] || ! $ngay || $ngay <= $cfg['b2c_den']; // sau mốc «áp đến» bán giá niêm yết, không giảm nhóm
		$tour = $nl * $p_nl + $te * $p_te - ( $b2c && $goi['giam'] && $vq > 4 ? (int) round( ( $vq - 4 ) * $goi['giam'] ) : 0 );
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		$don = rooty_tnd_diem( $cfg, false, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$d   = $don >= 0 ? ( $cfg['don'][ $don ] ?? null ) : null;
		if ( ( -3 === $don || ( $don >= 0 && ( ! $d || $d['muc'] < 0 ) ) ) && ! $cfg['don_mien_phi'] ) {
			$kq['ghi'][] = 'Phụ thu đón: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
		} elseif ( $don >= 0 && ! $cfg['don_mien_phi'] ) {
			if ( $d['bac'] ) {
				$m = rooty_tnd_theo_bac( $d['bac'], $nl + $te );
				if ( null === $m ) {
					$kq['loi'] = 'Nhóm đông, cần liên hệ để báo phụ thu đón';
					return $kq;
				}
				if ( $m ) {
					$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (' . ( $nl + $te ) . ' khách × ' . $tien( $m ) . ')', $m * ( $nl + $te ) );
				}
			} elseif ( $d['muc'] > 0 ) {
				$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (theo nhóm)', $d['muc'] );
			}
		} elseif ( -2 === $don && $cfg['tu_tuc'] ) {
			$kq['phi'][] = array( 'Tự túc đến điểm tập trung (' . ( $nl + $te ) . ' khách)', -$cfg['tu_tuc'] * ( $nl + $te ) );
		}
		$hl = (int) ( $c['hl'] ?? 0 );
		if ( $hl && $cfg['hanh_ly'] ) {
			$kq['phi'][] = array( 'Hành lý chiếm ghế xe (' . $hl . ' ghế)', $hl * $cfg['hanh_ly'] );
		}
		$an_n = $cfg['an_nl'];
	}
	if ( ! empty( $c['an'] ) && '' !== $an_n ) {
		$an_t = '' !== $cfg['an_te'] ? $cfg['an_te'] : $an_n;
		$ga   = $nl * $an_n + $te * $an_t;
		if ( $ga ) {
			$kq['phi'][] = array( 'Không dùng ' . ( $cfg['an_ten'] ?: 'bữa ăn' ) . ' (' . ( $nl + $te ) . ' khách)', -$ga );
		}
	}
	if ( $cfg['seawalker'] ) {
		foreach ( rooty_tnd_opt()['seawalker'] as $k => $s ) {
			$q = (int) ( $c['sw'][ $k ] ?? 0 );
			if ( $q ) {
				$kq['phi'][] = array( $s['ten'] . ' (' . $q . ' ' . $s['dv'] . ' × ' . $tien( $s['gia'] ) . ')', $q * $s['gia'] );
			}
		}
	}
	foreach ( array( 'd' => 'đón', 't' => 'trả' ) as $p => $chu ) {
		if ( null !== ( $c[ $p . 'lat' ] ?? null ) && null !== ( $c[ $p . 'lng' ] ?? null ) ) {
			$kq['ghi'][] = 'Điểm ' . $chu . ' trên bản đồ: ' . rooty_tnd_ten_vung( $c[ $p . 'lat' ], $c[ $p . 'lng' ] ) . ' · ' . round( $c[ $p . 'lat' ], 6 ) . ', ' . round( $c[ $p . 'lng' ], 6 ) . ' · https://www.google.com/maps?q=' . round( $c[ $p . 'lat' ], 6 ) . ',' . round( $c[ $p . 'lng' ], 6 );
		}
	}
	if ( $eb ) {
		$kq['ghi'][] = 'Em bé dưới 1m (miễn phí): ' . $eb;
	}
	if ( ! empty( $c['cu'] ) ) {
		$kq['ghi'][] = 'KHÁCH CŨ đặt lại (SĐT đã đi: ' . $c['cu'] . ') – CSKH xác nhận rồi giảm 10% trên giá sau ưu đãi (chưa trừ online)';
	}
	$kq['tong'] = max( 0, $kq['tour'] + array_sum( array_column( $kq['phi'], 1 ) ) );
	$kq['ok']   = $kq['tour'] > 0;
	return $kq;
}

function rooty_vtq_chuan_tnd( $s ) {
	return function_exists( 'rooty_vtq_chuan' ) ? rooty_vtq_chuan( $s ) : mb_strtolower( trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $s ) ) ) );
}

/** Ngày đi trong formData của theme («yyyy/mm/dd» hoặc «dd/mm/yyyy») → Y-m-d. */
function rooty_tnd_ngay( $s ) {
	$s = trim( (string) $s );
	if ( preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $s, $x ) ) {
		return "$x[1]-$x[2]-$x[3]";
	}
	return preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $s, $x ) ? "$x[3]-$x[2]-$x[1]" : '';
}

function rooty_tnd_form() {
	$d = array();
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		parse_str( wp_unslash( (string) ( $_POST['formData'] ?? '' ) ), $d );
	}
	return $d;
}

/* Tour riêng: theme tạo đơn theo giá ô «Loại gói dịch vụ» (gói riêng để trống = 0đ, bị chốt chặn đơn 0đ) →
   trong lúc tạo đơn, gói riêng mang đơn giá tạm theo bảng giá; shutdown sửa lại số tiền chính xác. */
add_filter( 'acf/format_value/name=type_product_tour', function ( $v, $post_id ) {
	static $dang = false; // bản dịch: rooty_tnd_la_ghep → rooty_tnd_goi đọc lại ô này → gọi lại bộ lọc, lặp vô tận → 503 khi đặt tour bản dịch (31/12/2026)
	$d = rooty_tnd_form();
	if ( $dang || ! $d || ! is_array( $v ) || (int) ( $d['proId'] ?? 0 ) !== (int) $post_id || ! rooty_tnd_la( $post_id ) ) {
		return $v;
	}
	$dang = true;
	$k = 'type_product_tour';
	foreach ( $v as $i => $r ) {
		if ( ! is_array( $r ) || rooty_tnd_la_ghep( $r[ 'title_' . $k ] ?? '', $post_id ) || rooty_vtq_chuan_tnd( $r[ 'title_' . $k ] ?? '' ) !== rooty_vtq_chuan_tnd( $d['typeCombo'] ?? '' ) ) {
			continue;
		}
		$c  = rooty_tnd_chon_cookie( $post_id ) ?: array();
		$kq = rooty_tnd_tinh( $post_id, $r[ 'title_' . $k ], rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
		if ( $kq['ok'] ) {
			$v[ $i ][ 'price_' . $k ]           = (int) round( $kq['tour'] / max( 1, (int) ( $d['qtyAdult'] ?? 1 ) ) );
			$v[ $i ][ 'price_child_' . $k ]     = 0;
			$v[ $i ][ 'price_surcharge_' . $k ] = 0;
		}
	}
	$dang = false;
	return $v;
}, 20, 2 );

add_action( 'woocommerce_new_order', function ( $oid ) {
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		$GLOBALS['rooty_tnd_order'] = (int) $oid;
	}
} );
// Sau «Giá theo ngày đi» (ưu tiên 5) và ưu đãi nhóm #87044 (10): sửa tiền tour riêng + thêm dòng phụ thu / giảm trừ
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['rooty_tnd_order'] ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$d   = rooty_tnd_form();
	$pid = (int) ( $d['proId'] ?? 0 );
	if ( ! $pid || ! rooty_tnd_la( $pid ) || ! rooty_tnd_cfg( $pid ) ) {
		return;
	}
	$c     = rooty_tnd_chon_cookie( $pid );
	$order = wc_get_order( $GLOBALS['rooty_tnd_order'] );
	if ( ! $order || $order->get_meta( '_rooty_tnd' ) ) {
		return;
	}
	$nd = rooty_tnd_ngay( $d['dateStart'] ?? '' );
	if ( $nd && $nd < rooty_tnd_ngay_som() ) {
		$order->add_order_note( 'ĐẶT SAU GIỜ CHỐT ONLINE: ngày đi ' . $nd . ', ngày sớm nhất còn nhận đặt online là ' . rooty_tnd_ngay_som() . ' – CSKH kiểm tra chỗ với điều hành trước khi xác nhận.' );
	}
	if ( null === $c ) {
		$order->add_order_note( 'Khung thanh toán mới: không đọc được lựa chọn của khách (điểm đón, dịch vụ) – CSKH kiểm tra lại với khách.' );
		$order->update_meta_data( '_rooty_tnd', 'khong-co-lua-chon' );
		$order->save();
		return;
	}
	$kq = rooty_tnd_tinh( $pid, $d['typeCombo'] ?? '', rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
	if ( ! $kq['ok'] ) {
		$order->add_order_note( 'Khung thanh toán mới: chưa tính được giá (' . $kq['loi'] . ') – CSKH liên hệ khách.' );
		$order->update_meta_data( '_rooty_tnd', 'loi' );
		$order->save();
		return;
	}
	foreach ( $order->get_items() as $item ) {
		if ( $kq['rieng'] || $kq['dc'] ) {
			$item->set_subtotal( $kq['tour'] );
			$item->set_total( $kq['tour'] );
			$item->update_meta_data( 'm-price-people', number_format( $kq['don_gia_nl'], 0, ',', '.' ) );
			if ( (int) ( $d['qtyChild'] ?? 0 ) ) {
				$item->update_meta_data( 'm-price-child', number_format( $kq['don_gia_te'], 0, ',', '.' ) );
			}
		}
		foreach ( $kq['ghi'] as $g ) {
			$item->add_meta_data( 'Ghi chú đặt tour', $g );
		}
		$item->save();
		break; // đơn tour 1 dòng
	}
	foreach ( $kq['phi'] as $p ) {
		$fee = new WC_Order_Item_Fee();
		$fee->set_name( $p[0] );
		$fee->set_amount( $p[1] );
		$fee->set_total( $p[1] );
		$fee->set_tax_status( 'none' );
		$order->add_item( $fee );
	}
	$order->calculate_totals( false );
	$order->update_meta_data( '_rooty_tnd', wp_json_encode( array( 'chon' => $c, 'tour' => $kq['tour'], 'phi' => $kq['phi'], 'tong' => $kq['tong'] ), JSON_UNESCAPED_UNICODE ) );
	$order->add_order_note( 'Khung thanh toán tour mới · tiền tour ' . number_format( $kq['tour'], 0, ',', '.' ) . 'đ' . ( $kq['phi'] ? ' · ' . implode( ' · ', array_map( function ( $p ) { return $p[0] . ': ' . ( $p[1] > 0 ? '+' : '' ) . number_format( $p[1], 0, ',', '.' ) . 'đ'; }, $kq['phi'] ) ) : '' ) . ( $kq['ghi'] ? ' · ' . implode( ' · ', $kq['ghi'] ) : '' ) );
	$order->save();
}, 15 );

/* ---------- Nạp bảng giá từ wiki (nút ở «Sản phẩm › Cài đặt tour trong ngày») ---------- */
function rooty_tnd_du_lieu_nap() {
	return json_decode( <<<'RTTNAP'
/*NAP*/
RTTNAP
	, true );
}

add_action( 'admin_notices', function () {
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || false === strpos( (string) $sc->id, 'rooty-tnd-cai-dat' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	echo '<div class="notice notice-info"><p><strong>Nạp bảng giá từ wiki</strong> (giá bán 02.1–02.8 + 04.3, đọc ' . esc_html( $nap['_ngay'] ?? '' ) . ') vào khung «Bảng giá đặt tour» của ' . count( $nap['tour'] ?? array() ) . ' tour, kèm loại xe và Seawalker ở trang này. Chỉ ghi ô đang trống, trừ khi chọn ghi đè.</p>'
		. '<form method="post"><input type="hidden" name="rooty_tnd_nap" value="1">' . wp_nonce_field( 'rooty_tnd_nap', '_rtnap', true, false )
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè số đang có</label> <button class="button button-primary">Nạp bảng giá</button></form></div>';
	if ( isset( $_GET['rooty_tnd_da_nap'] ) ) {
		echo '<div class="notice notice-success"><p>Đã nạp bảng giá cho ' . (int) $_GET['rooty_tnd_da_nap'] . ' tour.</p></div>';
	}
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_tnd_nap'] ) || ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'rooty_tnd_nap', '_rtnap' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	$de  = ! empty( $_POST['ghi_de'] );
	$rep = function ( $ten, $rows, $cols ) {
		$out = array();
		foreach ( (array) $rows as $r ) {
			$x = array();
			foreach ( $cols as $c ) {
				$x[ 'field_rtbt_' . $ten . '_' . $c ] = $r[ $c ] ?? '';
			}
			$out[] = $x;
		}
		return $out;
	};
	$n = 0;
	foreach ( (array) ( $nap['tour'] ?? array() ) as $pid => $t ) {
		$pid = (int) $pid;
		if ( 'product' !== get_post_type( $pid ) ) {
			continue;
		}
		$ghi = function ( $k, $v ) use ( $pid, $de ) {
			$cu = get_field( 'rt_bt_' . $k, $pid, false );
			if ( $de || null === $cu || '' === $cu || array() === $cu || false === $cu ) {
				update_field( 'field_rtbt_' . $k, $v, $pid );
			}
		};
		foreach ( array( 'ma_ghep', 'ma_rieng', 'vat', 'uu_dai', 'huy', 'b2c', 'rieng_min', 'rieng_giam', 'rieng_giam_pt', 've_ten', 've_nl', 've_te', 'tu_tuc', 'hanh_ly', 'an_ten', 'an_nl', 'an_te', 'an_rieng', 'khong_hdv' ) as $k ) {
			if ( isset( $t[ $k ] ) && '' !== $t[ $k ] ) {
				$ghi( $k, $t[ $k ] );
			}
		}
		foreach ( array( 'rieng_bat', 've_tu_chon', 'don_mien_phi', 'khong_xe', 'seawalker' ) as $k ) {
			if ( isset( $t[ $k ] ) && ( $de || ! get_field( 'rt_bt_' . $k, $pid, false ) ) ) {
				update_field( 'field_rtbt_' . $k, $t[ $k ] ? 1 : 0, $pid );
			}
		}
		$ghi( 'rieng_bac', $rep( 'rieng_bac', $t['rieng_bac'] ?? array(), array( 'tu', 'den', 'nl', 'te' ) ) );
		$ghi( 'don', $rep( 'don', $t['don'] ?? array(), array( 'ten', 'muc', 'bac' ) ) );
		$ghi( 'don_rieng', $rep( 'don_rieng', $t['don_rieng'] ?? array(), array( 'ten', 'x7', 'x16', 'x29', 'x34', 'x45' ) ) );
		$ghi( 'hdv', $rep( 'hdv', $t['hdv'] ?? array(), array( 'ten', 'muc' ) ) );
		$n++;
	}
	foreach ( array( 'xe' => array( 'cho', 'den', 'giam' ), 'seawalker' => array( 'nhom', 'ten', 'mo_ta', 'gia', 'dv', 'goc' ), 'vung' => array( 'ten', 'khop', 'mien_phi', 'poly' ) ) as $k => $cols ) {
		if ( ! empty( $nap[ $k ] ) && ( $de || ! get_field( 'rt_tnd_' . $k, 'option', false ) ) ) {
			$rows = array();
			foreach ( $nap[ $k ] as $r ) {
				$x = array();
				foreach ( $cols as $c ) {
					$x[ 'field_rttnd_' . $k . '_' . $c ] = $r[ $c ] ?? '';
				}
				$rows[] = $x;
			}
			update_field( 'field_rttnd_' . $k, $rows, 'option' );
		}
	}
	wp_safe_redirect( add_query_arg( 'rooty_tnd_da_nap', $n, wp_get_referer() ?: admin_url( 'edit.php?post_type=product&page=rooty-tnd-cai-dat' ) ) );
	exit;
} );

/* Trang tour giao diện theme (khách đang thấy): ô giá gạch = giá bán đang hiện (đã theo «Giá theo ngày đi») + ưu đãi B2C của tour ghép.
   Trước đây ô gạch lấy cứng giá cũ (vd 800.000) nên từ 02/01/2027 hiện «gạch 800.000 · bán 800.000». */
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) || ( isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'] ) ) {
		return;
	}
	$id  = get_queried_object_id();
	if ( rooty_tnd_hien_moi( $id ) ) { // trang đang hiện giao diện mới
		return;
	}
	$cfg = rooty_tnd_la( $id ) ? rooty_tnd_cfg( $id ) : null;
	if ( ! $cfg || ! $cfg['b2c'] ) {
		return;
	}
	?>
<script>
(function () {
	var B2C = <?php echo (int) $cfg['b2c']; ?>, DEN = <?php echo wp_json_encode( $cfg['b2c_den'] ); ?>;
	var ngayDi = function () {
		var v = (document.querySelector('.m-date-start') || {}).value || '', x;
		if ((x = v.match(/^(\d{4})\/(\d{2})\/(\d{2})$/))) return x[1] + '-' + x[2] + '-' + x[3];
		return (x = v.match(/^(\d{2})\/(\d{2})\/(\d{4})$/)) ? x[3] + '-' + x[2] + '-' + x[1] : '';
	};
	var hop = document.querySelector('.m-tour-class');
	if (!hop) return;
	var ghep = /gh[eé]p|join|shared|group|단체|조인|拼团|сборн|группов|混載/i;
	var dang = false;
	var sua = function () {
		if (dang) return;
		dang = true;
		var t = hop.querySelector('.spc-item.active .m-tour') || hop.querySelector('.m-tour');
		var old = hop.querySelector('.price-gr .price.old');
		var gia = t ? Number(t.getAttribute('data-price')) || 0 : 0;
		var nd = ngayDi(), so = function (s) { return Number((document.querySelector(s) || {}).value) || 0; };
		if (old && DEN && nd && nd > DEN) { // ngày đi sau mốc ưu đãi B2C: bán giá niêm yết, không gạch giá
			if (old.style.display !== 'none') old.style.display = 'none';
		} else if (old && t && gia > 0 && ghep.test(t.textContent)) {
			if (old.style.display === 'none') old.style.display = '';
			// ô gạch là TỔNG tiền như ô giá bán: (giá + B2C) × người lớn + (giá TE + B2C/2) × trẻ em + phụ thu
			var nl = so('.m-quantity-people') || 1, te = so('.m-quantity-child'), gte = Number(t.getAttribute('data-price-child')) || 0;
			var tong = nl * (gia + B2C) + (gte ? te * (gte + B2C / 2) : 0) + (Number(t.getAttribute('data-price-surcharge')) || 0);
			var cur = hop.getAttribute('data-currency') || 'đ', chu = cur + ' ' + tong.toLocaleString('en-US');
			if (old.textContent !== chu) old.textContent = chu; // chỉ ghi khi khác, tránh tự kích hoạt lại
		}
		dang = false;
	};
	// theme ghi lại ô gạch (chữ + style) mỗi lần đổi số khách → theo dõi cả chữ và style; ghi chỉ khi khác nên không lặp vô hạn
	new MutationObserver(function () { setTimeout(sua, 0); }).observe(hop, { subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ['data-price', 'class', 'style'] });
	hop.addEventListener('click', function () { setTimeout(sua, 50); });
	hop.addEventListener('change', function () { setTimeout(sua, 50); });
	document.addEventListener('change', function (e) { if (e.target && e.target.classList && e.target.classList.contains('m-date-start')) setTimeout(sua, 50); }, true);
	sua();
})();
</script>
	<?php
}, 120 );

/* «Sản phẩm › Cài đặt tour trong ngày»: bản đồ vẽ / sửa vùng đón. Mỗi vùng gắn với một dòng của bảng «Vùng đón»;
   kéo đỉnh / vẽ lại → toạ độ ghi vào ô JSON của dòng đó, bấm «Update» để lưu. */
add_action( 'admin_footer', function () {
	if ( ! function_exists( 'get_current_screen' ) || ! get_current_screen() || false === strpos( (string) get_current_screen()->id, 'rooty-tnd-cai-dat' ) ) {
		return;
	}
	?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.js"></script>
<script>
(function () {
	var f = document.querySelector('[data-key="field_rttnd_vung"]');
	if (!f || !window.L) return;
	var hop = document.createElement('div');
	hop.innerHTML = '<p style="margin:8px 0;font-weight:600">Bản đồ vùng đón · bấm «Vẽ» ở một dòng để vẽ lại vùng của dòng đó; kéo đỉnh để sửa. Xong bấm «Update».</p><div id="rtt-vung-map" style="height:460px;border:1px solid #ccd0d4;border-radius:6px"></div>';
	f.querySelector('.acf-input').prepend(hop);
	var map = L.map('rtt-vung-map').setView([10.2, 103.97], 11);
	L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', { subdomains: 'abc', maxZoom: 19, attribution: '© OpenStreetMap contributors · OSM France' }).addTo(map);
	var mau = ['#0d9488', '#d97706', '#2563eb', '#dc2626', '#7c3aed', '#16a34a', '#db2777', '#0891b2', '#ca8a04', '#4b5563'];
	var lop = new Map(), dangVe = null;
	var o = function (row) { return row.querySelector('[name$="[field_rttnd_vung_poly]"]'); };
	var ten = function (row) { return (row.querySelector('[name$="[field_rttnd_vung_ten]"]') || {}).value || ''; };
	var ghi = function (row, layer) { o(row).value = JSON.stringify(layer.getLatLngs()[0].map(function (p) { return [+p.lat.toFixed(6), +p.lng.toFixed(6)]; })); };
	var gan = function (row, layer, k) {
		layer.setStyle({ color: mau[k % mau.length], weight: 2, fillOpacity: .18 });
		layer.bindTooltip(ten(row), { sticky: true });
		layer.on('pm:edit pm:dragend', function () { ghi(row, layer); });
		lop.set(row, layer);
	};
	var ve = function () {
		Array.prototype.forEach.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), function (row, k) {
			if (!row.querySelector('.rtt-ve')) {
				var b = document.createElement('button');
				b.type = 'button'; b.className = 'button rtt-ve'; b.textContent = 'Vẽ'; b.style.marginTop = '4px';
				b.addEventListener('click', function () { dangVe = row; map.pm.enableDraw('Polygon'); });
				o(row).after(b);
			}
			if (lop.has(row)) return;
			try {
				var p = JSON.parse(o(row).value || '[]');
				if (p.length >= 3) { var l = L.polygon(p).addTo(map); l.pm.enable({ allowSelfIntersection: false }); gan(row, l, k); }
			} catch (e) {}
		});
	};
	map.on('pm:create', function (e) {
		if (!dangVe) { map.removeLayer(e.layer); return; }
		var cu = lop.get(dangVe);
		if (cu) map.removeLayer(cu);
		e.layer.pm.enable({ allowSelfIntersection: false });
		gan(dangVe, e.layer, Array.prototype.indexOf.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), dangVe));
		ghi(dangVe, e.layer);
		dangVe = null;
	});
	ve();
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 50); });
})();
</script>
	<?php
} );

/* ---------- Phụ thu lễ Tết hàng loạt cho tour trong ngày (chị Hân 21/12/2026: «để chung vào trang phụ thu của vé») ----------
   Trang «Sản phẩm › Phụ thu lễ Tết (vé + tour)» nằm ở snippet vé #87825, chỉ gọi các chỗ nối dưới đây; phần tour nằm ở đây.
   Tour ghép: ghi dòng «Giá theo ngày đi» (đứng đầu nên được ưu tiên) → giao diện cũ, giao diện mới và máy chủ cùng đọc.
   Tour riêng (giá theo số khách): ghi dòng «Giá theo ngày» kiểu % / cộng tiền, áp cho tour riêng. Gỡ đợt xoá đúng các dòng đó. */
function rooty_tnd_ptl_tour() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 100, 'suppress_filters' => false, 'lang' => 'vi',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'tour-trong-ngay' ) ) ) ) as $p ) {
		if ( rooty_tnd_vi( $p->ID ) === (int) $p->ID && rooty_tnd_goi( $p->ID ) ) {
			$out[ $p->ID ] = html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' );
		}
	}
	return $out;
}

function rooty_tnd_ptl_chon_id( $v ) {
	return is_array( $v ) ? array_values( array_intersect( array_map( 'intval', (array) ( $v['tour'] ?? array() ) ), array_keys( rooty_tnd_ptl_tour() ) ) ) : array();
}

/** Dòng do trang phụ thu tạo: ghi chú kết thúc bằng «+20%» / «-10%» / «… đ/khách». */
function rooty_tnd_ptl_la_dot( $ghi ) {
	return (bool) preg_match( '/[+-]\d+%$|đ\/khách$/u', (string) $ghi );
}

add_action( 'rooty_ptl_chon', function ( $v ) {
	$chon = rooty_tnd_ptl_chon_id( $v );
	echo '<p style="margin:14px 0 4px"><b>Tour trong ngày</b> <label style="margin-left:10px"><input type="checkbox" class="rtptl-all-tour"> Chọn tất cả tour</label></p>';
	foreach ( rooty_tnd_ptl_tour() as $id => $ten ) {
		echo '<label class="rtptl-ve rtptl-tour"><input type="checkbox" name="tour[]" value="' . (int) $id . '"' . checked( in_array( $id, $chon, true ), true, false ) . '> ' . esc_html( $ten ) . '</label>';
	}
	echo '<p class="description">Tour ghép: giá ghi vào «Giá theo ngày đi» của tour (giao diện cũ và mới cùng dùng). Tour riêng: ghi vào «Giá tour riêng theo ngày» (tab Tour riêng) kiểu % / cộng tiền.</p>';
	echo "<script>(function(){var a=document.querySelector('.rtptl-all-tour');if(a)a.addEventListener('change',function(){var c=this.checked;document.querySelectorAll('.rtptl-tour input').forEach(function(i){i.checked=c;});});})();</script>";
} );

add_filter( 'rooty_ptl_ds_tour', function ( $ds ) {
	return $ds + rooty_tnd_ptl_tour();
} );

add_filter( 'rooty_ptl_co_chon', function ( $co, $v ) {
	return $co || (bool) rooty_tnd_ptl_chon_id( $v );
}, 10, 2 );

add_filter( 'rooty_ptl_bang', function ( $kq, $lam, $f, $ghi, $v ) {
	$ds   = rooty_tnd_ptl_tour();
	$tien = function ( $n ) {
		return $n ? number_format( (int) $n, 0, ',', '.' ) : '—';
	};
	$tu8  = str_replace( '-', '', $f['tu'] );
	$den8 = str_replace( '-', '', $f['den'] );
	$nhan = ( $f['muc'] > 0 ? '+' : '' ) . ( 'pt' === $f['kieu'] ? $f['muc'] . '%' : number_format( $f['muc'], 0, ',', '.' ) . ' đ/khách' );
	foreach ( rooty_tnd_ptl_chon_id( $v ) as $pid ) {
		$cfg  = rooty_tnd_cfg( $pid );
		$gnd  = get_field( 'field_rtgnd', $pid, false );
		$gnd  = is_array( $gnd ) ? array_values( $gnd ) : array();
		$moi  = array();
		$dem  = 0;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( ! rooty_tnd_la_ghep( $g['ten'] ) ) {
				if ( ! $cfg || ! $cfg['rieng_bat'] ) {
					continue;
				}
				$dem++;
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] ) . '</td><td colspan="2">giá theo số khách → <b>' . esc_html( $nhan ) . '</b></td><td>—</td></tr>';
				if ( 'ap' === $lam ) {
					$gn   = get_field( 'field_rtbt_gia_ngay', $pid, false );
					$gn   = is_array( $gn ) ? array_values( $gn ) : array();
					$dong = array( 'field_rtbt_gia_ngay_tu' => $tu8, 'field_rtbt_gia_ngay_den' => $den8, 'field_rtbt_gia_ngay_kieu' => 'pt' === $f['kieu'] ? 'pt' : 'cong',
						'field_rtbt_gia_ngay_nl' => $f['muc'], 'field_rtbt_gia_ngay_te' => 'pt' === $f['kieu'] ? '' : $f['muc'], 'field_rtbt_gia_ngay_ghi' => $ghi );
					update_field( 'field_rtbt_gia_ngay', array_merge( array( $dong ), $gn ), $pid );
				}
				continue;
			}
			// giá thường từng ngày (dòng «Giá theo ngày đi» trên cùng khớp ngày, bỏ qua các đợt phụ thu cũ; ô trống = giá gói);
			// đợt kéo qua mốc đổi giá (vd Noel 24/12/2026 → 05/01/2027 qua giá mới 02/01/2027) → chia thành từng đoạn theo giá thường
			$goc  = function ( $ngay ) use ( $g ) {
				foreach ( $g['lich'] as $l ) {
					if ( ! rooty_tnd_ptl_la_dot( $l['ghi'] ) && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
						return array( $l['nl'] ?: $g['nl'], $l['te'] ?: $g['te'] );
					}
				}
				return array( $g['nl'], $g['te'] );
			};
			$doan = array();
			for ( $d = $f['tu']; $d <= $f['den']; $d = ( new DateTime( $d ) )->modify( '+1 day' )->format( 'Y-m-d' ) ) {
				$b = $goc( $d );
				$n = count( $doan );
				if ( $n && $doan[ $n - 1 ]['b'] === $b ) {
					$doan[ $n - 1 ]['den'] = $d;
				} else {
					$doan[] = array( 'tu' => $d, 'den' => $d, 'b' => $b );
				}
			}
			foreach ( $g['lich'] as $l ) {
				if ( rooty_tnd_ptl_la_dot( $l['ghi'] ) && $l['ghi'] !== $ghi && $l['tu'] <= $f['den'] && $f['tu'] <= ( $l['den'] ?: '9999-12-31' ) ) { // trùng một đợt phụ thu khác
					$kq['trung'][ $ds[ $pid ] ] = true;
				}
			}
			foreach ( $doan as $o ) {
				$nl = rooty_ptl_tinh( $o['b'][0], $f['kieu'], $f['muc'] );
				$te = rooty_ptl_tinh( $o['b'][1], $f['kieu'], $f['muc'] );
				$ky = count( $doan ) > 1 ? ' (' . wp_date( 'd/m', strtotime( $o['tu'] . ' 12:00' ) ) . '–' . wp_date( 'd/m/Y', strtotime( $o['den'] . ' 12:00' ) ) . ')' : '';
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] . $ky ) . '</td><td>' . $tien( $o['b'][0] ) . ' → <b>' . $tien( $nl ) . '</b></td><td>' . $tien( $o['b'][1] ) . ' → <b>' . $tien( $te ) . '</b></td><td>—</td></tr>';
				$moi[] = array( 'field_rtgnd_goi' => $g['ten'], 'field_rtgnd_tu' => str_replace( '-', '', $o['tu'] ), 'field_rtgnd_den' => str_replace( '-', '', $o['den'] ), 'field_rtgnd_nl' => $nl ? $nl : '', 'field_rtgnd_te' => $te ? $te : '', 'field_rtgnd_ghi' => $ghi );
			}
			$dem++;
		}
		if ( 'ap' === $lam && $moi ) {
			update_field( 'field_rtgnd', array_merge( $moi, $gnd ), $pid );
		}
		if ( 'ap' === $lam && function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $pid );
		}
		if ( $dem ) {
			$kq['so']   += $dem;
			$kq['ten'][] = $ds[ $pid ];
		}
	}
	return $kq;
}, 10, 5 );

add_filter( 'rooty_ptl_go', function ( $kq, $p ) {
	$khop = function ( $tu, $den, $ghi ) use ( $p ) { // cùng ghi chú, nằm trong khoảng đợt (đợt tour ghép có thể chia nhiều đoạn)
		return (string) $ghi === $p[2] && (string) $tu >= $p[0] && ( '' === $p[1] ? (string) $tu === $p[0] : (string) $den <= $p[1] && '' !== (string) $den );
	};
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$so = 0;
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			$rows = get_field( $fk, $pid, false );
			if ( ! is_array( $rows ) || ! $rows ) {
				continue;
			}
			$con = array_values( array_filter( $rows, function ( $r ) use ( $khop, $c ) {
				return ! ( is_array( $r ) && $khop( $r[ $c[0] ] ?? '', $r[ $c[1] ] ?? '', $r[ $c[2] ] ?? '' ) );
			} ) );
			if ( count( $con ) !== count( $rows ) ) {
				$so += count( $rows ) - count( $con );
				update_field( $fk, $con, $pid );
			}
		}
		if ( $so ) {
			$kq['so']   += $so;
			$kq['ten'][] = $ten;
			if ( function_exists( 'rocket_clean_post' ) ) {
				rocket_clean_post( $pid );
			}
		}
	}
	return $kq;
}, 10, 2 );

add_filter( 'rooty_ptl_dot', function ( $dot ) {
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$gop = array(); // ghi chú → [từ nhỏ nhất, đến lớn nhất]
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			foreach ( (array) get_field( $fk, $pid, false ) as $r ) {
				if ( is_array( $r ) && ! empty( $r[ $c[0] ] ) && rooty_tnd_ptl_la_dot( $r[ $c[2] ] ?? '' ) ) {
					$k = (string) $r[ $c[2] ];
					$a = (string) $r[ $c[0] ];
					$b = (string) ( $r[ $c[1] ] ?? '' );
					$gop[ $k ] = isset( $gop[ $k ] ) ? array( min( $gop[ $k ][0], $a ), max( $gop[ $k ][1], $b ) ) : array( $a, $b );
				}
			}
		}
		foreach ( $gop as $k => $ab ) {
			$dot[ $ab[0] . '|' . $ab[1] . '|' . $k ][ $ten ] = true;
		}
	}
	return $dot;
} );

/* ---------- Trang sửa tour trong ngày: CMS gọn như «Vé tham quan» (chị Hân 21/12/2026) ----------
   Khung «Rooty · Tour trong ngày (giao diện mới)» ngay dưới tiêu đề, 4 tab: ① gói + giá thường (ô theme) + giá theo ngày đi kèm lịch tháng,
   ② tour riêng, ③ điểm đón & dịch vụ, ④ nội dung trang (khung theme dời vào). Chỉ dời chỗ hiển thị trong form — tên ô, cách lưu không đổi. */
function rooty_tnd_cms_la() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	global $post;
	return $s && 'post' === $s->base && 'product' === $s->post_type && $post && rooty_tnd_la( $post->ID );
}
add_filter( 'admin_body_class', function ( $c ) {
	return rooty_tnd_cms_la() ? $c . ' rt-cms-tour' : $c;
} );

/* Ô «Cần xem lại» đầu trang sửa tour (chị Hân 24/12/2026): mở tour là thấy chỗ cần sửa, không phải soi từng khối. Chỉ đọc, không tự sửa gì. */
add_action( 'admin_notices', function () {
	if ( ! rooty_tnd_cms_la() || ! function_exists( 'get_field' ) ) {
		return;
	}
	global $post;
	$pid  = (int) $post->ID;
	$vi   = rooty_tnd_vi( $pid );
	$canh = array();
	$tin  = array();
	$e    = function ( $s ) {
		return '«' . esc_html( $s ) . '»';
	};
	// giá + gói: đọc bản tiếng Việt (bản dịch dùng giá tiếng Việt)
	$cfg = rooty_tnd_cfg( $vi );
	if ( get_field( 'rt_bt_ngung', $vi ) ) {
		$tin[] = 'Đang bật «Ngưng bán»: khách thấy «Ngưng bán», không đặt được.';
	}
	foreach ( rooty_tnd_goi( $vi ) as $g ) {
		$rieng = rooty_tnd_la_rieng_ten( $g['ten'] );
		if ( $cfg && ! $g['ghep'] && ! $rieng ) {
			$canh[] = 'Gói ' . $e( $g['ten'] ) . ' không có chữ «ghép» trong tên → được tính là tour riêng. Tour ghép thì thêm chữ «ghép» vào tên gói.';
		} elseif ( ! $rieng && $g['nl'] <= 0 ) {
			$canh[] = 'Gói ' . $e( $g['ten'] ) . ' chưa có giá người lớn → khách thấy «Liên hệ», không đặt online được.';
		}
		if ( $cfg && $cfg['b2c'] > 0 && $g['goc'] > 0 ) {
			$tin[] = 'Gói ' . $e( $g['ten'] ) . ': ô «Giá gạch cũ» (' . number_format( $g['goc'], 0, ',', '.' ) . 'đ) không dùng vì tour có Ưu đãi B2C — giá gạch = giá bán + ' . number_format( $cfg['b2c'], 0, ',', '.' ) . 'đ.';
		}
		foreach ( $g['lich'] as $l ) {
			if ( ! $l['nl'] && ! $l['te'] && ( ! $l['den'] || $l['den'] >= wp_date( 'Y-m-d' ) ) ) {
				$canh[] = 'Lịch giá theo ngày, gói ' . $e( $g['ten'] ) . ', ' . esc_html( mysql2date( 'd/m/Y', $l['tu'] ) . ( $l['den'] ? ' – ' . mysql2date( 'd/m/Y', $l['den'] ) : ' trở đi' ) ) . ( $l['ghi'] ? ' (' . esc_html( $l['ghi'] ) . ')' : '' ) . ': chưa nhập giá → các ngày này vẫn bán giá thường.';
			}
		}
	}
	// nội dung: bản đang sửa (mỗi ngôn ngữ nhập riêng)
	$khoi = array( 'Bài viết chính' => (string) $post->post_content );
	foreach ( (array) get_field( 'list_desc_single_product', $pid ) as $i => $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$ten          = trim( (string) ( $r['title_list_desc_single_product'] ?? '' ) ) ?: 'Khối ' . ( $i + 1 );
		$khoi[ $ten ] = (string) ( $r['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $r['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			if ( is_array( $b ) ) {
				$khoi[ $ten ] .= ' ' . ( $b['title_faqs_list_desc_single_product'] ?? '' ) . ' ' . ( $b['desc_faqs_list_desc_single_product'] ?? '' );
			}
		}
	}
	$hom = wp_date( 'Y-m-d' );
	foreach ( $khoi as $ten => $html ) {
		$chu = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
		if ( preg_match( '/lorem ipsum/i', $chu ) ) {
			$canh[] = 'Khối ' . $e( $ten ) . ' còn chữ mẫu «Lorem ipsum…» — xoá hoặc thay nội dung thật.';
		}
		preg_match_all( '/(?:đến|tới)(?:\s+hết)?(?:\s+ngày)?\s+(\d{1,2})\/(\d{1,2})\/(\d{4})/iu', $chu, $m, PREG_OFFSET_CAPTURE );
		foreach ( $m[0] as $j => $x ) {
			if ( sprintf( '%04d-%02d-%02d', $m[3][ $j ][0], $m[2][ $j ][0], $m[1][ $j ][0] ) < $hom ) {
				$doan   = trim( mb_substr( substr( $chu, 0, $x[1] ), -60 ) . $x[0] );
				$canh[] = 'Khối ' . $e( $ten ) . ' có ghi chú hết hạn: «…' . esc_html( $doan ) . '» — sửa hoặc xoá.';
			}
		}
	}
	// bản dịch: chỉ nhắc ngày sửa, không đoán nội dung đã cũ hay chưa
	if ( $vi === $pid ) {
		$ds = array();
		foreach ( (array) apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ) as $ma => $ng ) {
			$tid = (int) apply_filters( 'wpml_object_id', $vi, 'product', false, $ma );
			if ( $tid && $tid !== $vi ) {
				$ds[] = strtoupper( 'zh-hans' === $ma ? 'zh' : $ma ) . ' ' . get_the_modified_date( 'd/m/Y', $tid );
			}
		}
		if ( $ds ) {
			$tin[] = 'Bản dịch sửa lần cuối: ' . esc_html( implode( ' · ', $ds ) ) . '. Giá / gói / Ngưng bán dùng theo bản tiếng Việt; nội dung (lịch trình, bao gồm, chú ý) mỗi bản dịch sửa riêng.';
		}
	} else {
		$tin[] = 'Đây là bản dịch: giá, gói, Ngưng bán nhập ở bản tiếng Việt; ở đây chỉ sửa nội dung.';
	}
	if ( ! $canh && ! $tin ) {
		return;
	}
	echo '<div class="notice rtt-cms-ghi' . ( $canh ? ' rtt-canh' : '' ) . '"><p><strong>' . ( $canh ? 'Tour này cần xem lại (' . count( $canh ) . ')' : 'Tour này chưa thấy chỗ cần sửa' ) . '</strong> — ô tự kiểm khi mở trang, chỉ nhắc, không tự sửa.</p>'
		. ( $canh ? '<ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. ( $tin ? '<ul class="rtt-canh-tin"><li>' . implode( '</li><li>', $tin ) . '</li></ul>' : '' ) . '</div>';
} );
add_action( 'admin_footer', function () {
	if ( ! rooty_tnd_cms_la() ) {
		return;
	}
	?>
<style>
body.rt-cms-tour #acf-group_rtbt { border: 1px solid #1b4d3e; border-radius: 10px; overflow: hidden; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header { background: #1b4d3e; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header h2, body.rt-cms-tour #acf-group_rtbt > .postbox-header .handle-actions button { color: #fff; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-wrap { background: #f6f8f7; padding: 10px 12px 0; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li a { border-radius: 8px 8px 0 0; font-weight: 600; padding: 8px 14px; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li.active a { background: #fff; color: #1b4d3e; }
body.rt-cms-tour .rtt-cms-ghi { background: #fff6e5; border-left: 4px solid #f59e0b; padding: 10px 14px; border-radius: 6px; font-size: 13px; line-height: 1.6; margin-bottom: 12px; }
body.rt-cms-tour .rtt-cms-ghi a { font-weight: 600; margin-left: 6px; }
body.rt-cms-tour .rtt-o-ghi { display: block; font-weight: 400; font-size: 11px; line-height: 1.4; color: #8a6d1d; margin-top: 3px; }
body.rt-cms-tour .rtt-xem-gia { background: #eaf3ef; border-radius: 8px; padding: 10px 14px; margin-top: 10px; font-size: 13px; line-height: 1.6; }
body.rt-cms-tour .rtt-xem-gia ul { margin: 4px 0 0 18px; list-style: disc; }
body.rt-cms-tour .rtt-xem-gia li { margin: 0; }
body.rt-cms-tour .rtt-canh { border-left-color: #d63638; }
body.rt-cms-tour .rtt-canh ul { margin: 4px 0 0 18px; list-style: disc; }
body.rt-cms-tour .rtt-canh .rtt-canh-tin { color: #50575e; }
body.rt-cms-tour #rtt-cms-goi > .acf-field, body.rt-cms-tour #rtt-cms-gnd > .acf-field { border: 1px solid #e3e9e6; border-radius: 8px; margin: 0 0 14px; padding: 12px 14px !important; }
body.rt-cms-tour #rtt-cms-nd .acf-fields { border: 0; }
body.rt-cms-tour .postbox.rt-cu > .postbox-header h2 .rt-cu-nhan { font-size: 11px; font-weight: 500; color: #8a6d1d; background: #fff6e5; border-radius: 4px; padding: 1px 6px; margin-left: 6px; }
body.rt-cms-tour .rt-tnd-an { display: none !important; }
body.rt-cms-tour .rtt-nd-phan { border: 1px solid #e3e9e6; border-radius: 10px; margin: 0 0 16px; overflow: hidden; }
body.rt-cms-tour .rtt-nd-phan > h3 { margin: 0; padding: 10px 14px; background: #eaf3ef; color: #1b4d3e; font-size: 14px; }
body.rt-cms-tour .rtt-nd-ghi { margin: 0; padding: 10px 14px; font-size: 12.5px; line-height: 1.6; color: #3d4a45; border-bottom: 1px solid #e3e9e6; }
body.rt-cms-tour .rtt-nd-o > .acf-field { border-top: 0 !important; }
body.rt-cms-tour .rtt-nd-khac { border: 1px dashed #cfd8d4; border-radius: 10px; padding: 8px 12px; }
body.rt-cms-tour .rtt-nd-khac summary { cursor: pointer; font-weight: 600; color: #5f6d68; }
body.rt-cms-tour .rtt-nd-nhan { display: inline-block; margin-left: 8px; font-size: 11px; font-weight: 700; border-radius: 999px; padding: 1px 9px; vertical-align: 1px; }
body.rt-cms-tour .rtt-nd-p2 { background: #e0f2fe; color: #075985; }
body.rt-cms-tour .rtt-nd-p3 { background: #dcfce7; color: #166534; }
body.rt-cms-tour .rtt-nd-p4 { background: #fef3c7; color: #92400e; }
body.rt-cms-tour .rtt-nd-anh { background: #ede9fe; color: #5b21b6; }
body.rt-cms-tour .rtt-nd-nhieu { background: #f1f5f9; color: #334155; }
body.rt-cms-tour .rtt-nd-an { background: #fee2e2; color: #991b1b; }
body.rt-cms-tour select.rtt-nd-chon { margin-left: 8px; font-size: 12px; font-weight: 700; border-radius: 999px; padding: 0 26px 0 10px; min-height: 26px; border: 1px solid #cfd8d4; vertical-align: middle; }
.rtgl { border: 1px solid #e3e9e6; border-radius: 8px; padding: 12px; margin: 0 0 12px; background: #fbfdfc; }
.rtgl-dau { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 8px; }
.rtgl-goi { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.rtgl-goi button { border: 1px solid #cfd8d4; background: #fff; border-radius: 999px; padding: 4px 12px; cursor: pointer; }
.rtgl-goi button.on { background: #1b4d3e; border-color: #1b4d3e; color: #fff; }
.rtgl-thang { font-weight: 700; min-width: 110px; text-align: center; }
.rtgl-thu, .rtgl-luoi { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 4px; }
.rtgl-thu span { text-align: center; font-size: 11px; color: #5f6d68; font-weight: 600; }
.rtgl-o { border: 1px solid #e3e9e6; background: #fff; border-radius: 6px; padding: 4px 2px; text-align: center; cursor: pointer; min-height: 44px; }
.rtgl-o b { display: block; font-size: 12px; }
.rtgl-o small { display: block; font-size: 10.5px; color: #5f6d68; }
.rtgl-o.rtgl-rieng { background: #eaf3ef; border-color: #9cc4b5; }
.rtgl-o.rtgl-le { background: #fff1e6; border-color: #f3b37a; }
.rtgl-o.rtgl-chon { outline: 2px solid #f59e0b; }
.rtgl-o.rtgl-qua { opacity: .45; }
.rtgl-trong { border: 0; background: none; cursor: default; }
.rtgl-nhap { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end; margin-top: 10px; }
.rtgl-nhap label { display: flex; flex-direction: column; font-size: 12px; gap: 2px; }
.rtgl-nhap input[type=number] { width: 120px; }
.rtgl-nhap input[type=text] { width: 200px; }
.rtgl-chu { font-size: 12px; color: #5f6d68; margin: 6px 0 0; }
.rtgl-mau { display: inline-block; width: 12px; height: 12px; border-radius: 3px; border: 1px solid #cfd8d4; vertical-align: -2px; margin: 0 4px 0 10px; }
.rtgl-mau.rtgl-rieng { background: #eaf3ef; } .rtgl-mau.rtgl-le { background: #fff1e6; }
.rtgl-bang-an { display: none; }
</style>
<script>
jQuery(function ($) {
	var $goi = $('#rtt-cms-goi'), $gnd = $('#rtt-cms-gnd'), $nd = $('#rtt-cms-nd');
	if (!$goi.length) return;
	var sl = $('#sample-permalink a').attr('href') || '';
	if (sl) $('#rtt-cms-xem').attr('href', sl + (sl.indexOf('?') < 0 ? '?' : '&') + 'giao_dien=moi');
	else $('#rtt-cms-xem').remove();
	/* ① gói dịch vụ (ô theme «Loại gói dịch vụ» của tour) + «Giá theo ngày đi» dời vào tab ① */
	var $tg = $('#acf-group_62f0caa71b6a2 .acf-field[data-name="type_product_tour"]').first();
	$tg.appendTo($goi).find('> .acf-label label').first().text('Gói dịch vụ — tên gói + giá thường (người lớn / trẻ em)');
	var viet = { title: 'Tên gói (đúng tên khách thấy)', price: 'Giá người lớn (đ)', price_old: 'Giá gạch cũ (đ)', price_child: 'Giá trẻ em (đ)', price_surcharge: 'Phụ thu (đ)', note: 'Ghi chú gói' };
	$.each(viet, function (k, t) { $tg.find('[data-name="' + k + '_type_product_tour"] > .acf-label label, th[data-name="' + k + '_type_product_tour"]').each(function () { $(this).contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); }); });
	/* Ghi chú ngay dưới tên cột + dòng «Khách đang thấy» (chị Hân 24/12/2026: nhập ô nào ra giá nào phải thấy ngay, không đoán) */
	var cot = function (k) { return $tg.find('th[data-name="' + k + '_type_product_tour"]').first(); };
	$.each({ title: 'Tour ghép phải có chữ «ghép» trong tên. Tên có «riêng / VIP» = gói tour riêng.', price: 'Giá bán. Trống / 0 → khách thấy «Liên hệ».' }, function (k, t) { cot(k).append('<small class="rtt-o-ghi">' + t + '</small>'); });
	cot('price_old').append('<small class="rtt-o-ghi" id="rtt-ghi-gach"></small>');
	var $xg = $('<div class="rtt-xem-gia"></div>').insertAfter($tg.find('> .acf-input'));
	var vo = function (key) { return $('.acf-field[data-key="field_rtbt_' + key + '"]'); },
		tt = function (n) { return Number(n).toLocaleString('vi-VN') + 'đ'; };
	function xemGia() {
		var b2c = +(vo('b2c').find('input').val() || 0), ngung = vo('ngung').find('input[type=checkbox]').is(':checked'),
			bac = vo('rieng_bac').find('.acf-row:not(.acf-clone) [data-name="tu"] input').filter(function () { return +this.value > 0; }).length,
			co = $.trim(vo('ma_ghep').find('input').val() || '') || bac || vo('don').find('.acf-row:not(.acf-clone)').length || +(vo('hanh_ly').find('input').val() || 0) || $.trim(vo('an_nl').find('input').val() || '') !== '',
			rb = co && bac && vo('rieng_bat').find('input[type=checkbox]').is(':checked'), den = f8(vo('b2c_den').find('input[type=hidden]').val() || ''), dung = co && b2c > 0;
		$('#rtt-ghi-gach').text(dung ? 'Tour có Ưu đãi B2C ' + tt(b2c) + ' → ô này KHÔNG dùng: giá gạch = giá bán + ' + tt(b2c) + '.' : 'Giá gạch hiện khi lớn hơn giá bán. Trống = không gạch.');
		var h = $.map(dsGoi(), function (g) {
			var ghep = /gh[eé]p|join|shared|group/i.test(g.ten), riengTen = /riêng|rieng|private|vip/i.test(g.ten), ra;
			if (ngung) ra = '<b>Ngưng bán</b> (đang bật «Ngưng bán» ở trên)';
			else if (co ? !ghep : riengTen || !(g.nl > 0)) ra = co && rb ? 'giá theo bảng tour riêng (tab ②)' : '<b>Liên hệ</b>' + (co ? (riengTen ? ' (tour riêng chưa bật đặt online ở tab ②)' : ' (tên gói không có chữ «ghép» nên được tính là tour riêng)') : ' (chưa có giá)');
			else if (!(g.nl > 0)) ra = '<b>Liên hệ</b> (chưa có giá)';
			else {
				var gc = dung ? g.nl + b2c : (g.goc > g.nl ? g.goc : 0);
				ra = '<b>' + tt(g.nl) + '</b>' + (gc ? ', gạch <s>' + tt(gc) + '</s>' + (dung ? ' (= giá bán + B2C' + (den ? ', ngày đi đến ' + den.split('-').reverse().join('/') : '') + ')' : ' (ô «Giá gạch cũ»)') : ', không gạch giá');
			}
			return '<li>' + $('<i>').text(g.ten).html() + ': ' + ra + '</li>';
		}).join('');
		$xg.html('<strong>Khách đang thấy</strong> (giá thường; ngày nào có dòng ở lịch giá theo ngày thì theo dòng đó):<ul>' + (h || '<li>Chưa có gói nào.</li>') + '</ul>');
	}
	$(document).on('change input', '#acf-group_rtbt input', function () { clearTimeout(xemGia.t); xemGia.t = setTimeout(xemGia, 150); });
	var $l = $('#acf-group_rtgnd .acf-field[data-key="field_rtgnd"]').first();
	$l.appendTo($gnd);
	$('#acf-group_rtgnd').addClass('rt-tnd-an');
	/* ④ nội dung: khung theme dời vào tab ④ */
	/* ④ Nội dung: sắp theo đúng Phần 1–4 của trang tour (chị Hân 21/12/2026: nhập và hiển thị phải khớp nhau).
	   Ô theme vẫn là ô theme (tên ô, cách lưu không đổi) — chỉ dời vào đúng phần và gắn nhãn «hiện ở Phần …». */
	var $kho = $('<div></div>');
	$.each(['#acf-group_62f0caa71b6a2', '#acf-group_672450d7d6396', '#acf-group_64631ce3da417'], function (i, id) {
		var $b = $(id);
		if (!$b.length) return;
		$b.find('> .inside').children().appendTo($kho);
		$b.addClass('rt-tnd-an');
	});
	$kho.appendTo($nd).hide();
	var phan = function (tieu, ghi) {
		var $p = $('<div class="rtt-nd-phan"><h3></h3><p class="rtt-nd-ghi"></p><div class="rtt-nd-o"></div></div>').appendTo($nd);
		$p.find('h3').text(tieu); $p.find('.rtt-nd-ghi').html(ghi);
		return $p.find('.rtt-nd-o');
	};
	var o = function (ten) { return $kho.find('.acf-field[data-name="' + ten + '"]').first(); },
		nhan = function ($f, t) { $f.find('> .acf-label label').first().contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); return $f; };
	var $p1 = phan('Phần 1 · Giới thiệu & điểm nhấn', 'Đoạn giới thiệu = <b>khung soạn thảo đầu trang</b> (bài viết chính). Trong bài, đoạn in đậm «Điểm nổi bật…» kèm danh sách gạch đầu dòng sẽ hiện thành ô ★ Điểm nổi bật. Không có đoạn đó thì dùng ô «Điểm nổi bật» dưới đây.');
	$('.acf-field[data-key="field_rtbt_h2_1"], .acf-field[data-key="field_rtbt_h2_ten"]').prependTo($p1);
	nhan(o('endow_single_product'), 'Điểm nổi bật (dùng khi bài không có đoạn «Điểm nổi bật»)').appendTo($p1);
	nhan(o('time_single_product'), 'Giờ tour (vd 07:30 – 16:00)').appendTo($p1);
	nhan(o('info_single_product'), 'Thông tin nhanh (thời gian, điểm xuất phát…) — hiện ở đầu trang, dòng «Xuất phát» dùng cho chữ điểm xuất phát').appendTo($p1);
	var $p24 = phan('Phần 2 · Lịch trình  —  Phần 3 · Bao gồm & không bao gồm  —  Phần 4 · Chính sách & lưu ý',
		'<b>Tiêu đề H2 của Phần 2, 3, 4 = tên khối đầu tiên của phần đó</b> — muốn đổi H2 thì sửa thẳng ô «Tên khối» (vd «Lịch trình tour 3 đảo Phú Quốc 1 ngày»). Khối đầu là 2 thẻ cạnh nhau (Lưu ý / Chính sách) thì H2 tự ghép theo tên ngắn.<br>Mỗi khối hiện ở phần nào: ô «Hiện ở phần» cạnh tên khối (mặc định tự động theo tên):<br>• tên có «Bao gồm» / «Không bao gồm» → <b>Phần 3</b> · • tên có «Lịch trình», «Menu / Thực đơn», «Điểm đến / tham quan», «Vui chơi», «Video» → <b>Phần 2</b> (mốc giờ dạng «07:30 – 08:00 · …» hiện thành dòng thời gian) · • tên khác → <b>Phần 4</b><br>• Kiểu «Hình ảnh» → ảnh đầu trang · • Kiểu hỏi đáp (FAQs) → cuối Phần 4 · • Kiểu «Chi tiết tour» (journeys): mỗi khối con tự vào phần theo tên khối con.');
	nhan(o('list_desc_single_product'), 'Các khối nội dung trang tour').appendTo($p24);
	var $khac = $('<details class="rtt-nd-khac"><summary>Ô khác — chỉ giao diện cũ dùng / ít dùng (tour liên quan, banner, ưu điểm, brochure…)</summary><div class="rtt-nd-o"></div></details>').appendTo($nd);
	$kho.find('> .acf-fields > .acf-field').appendTo($khac.find('.rtt-nd-o'));
	$kho.children().appendTo($khac.find('.rtt-nd-o')); // input ẩn của ACF (giữ trong form)
	$kho.remove();
	/* nhãn «hiện ở Phần …» cho từng khối (cùng quy tắc với rooty_tnd_vao ở trang ngoài) */
	var vao = function (t) {
		t = String(t || '').toLowerCase();
		if (t.indexOf('bao gồm') >= 0) return ['p3', 'Phần 3 · Bao gồm'];
		if (/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video/.test(t)) return ['p2', 'Phần 2 · Lịch trình'];
		return ['p4', 'Phần 4 · Chính sách & lưu ý'];
	};
	var vietNd = { title_list_desc_single_product: 'Tên khối (quyết định hiện ở phần nào)', select_type_list_desc_single_product: 'Kiểu khối',
		faqs_list_desc_single_product: 'Các khối con / câu hỏi (tên + nội dung)', title_faqs_list_desc_single_product: 'Tên khối con', desc_faqs_list_desc_single_product: 'Nội dung',
		normal_list_desc_single_product: 'Nội dung khối', gallery_list_desc_single_product: 'Ảnh của khối' };
	/* Ô «Hiện ở phần» cho từng khối / khối con (chị Hân 21/12/2026): mặc định tự động theo tên, chọn khác thì ghi vào ô ẩn rt_bt_phan (JSON tên khối → phần) */
	var $pm = $('.acf-field[data-key="field_rtbt_phan"]').addClass('rt-tnd-an').find('textarea'), pmap = {};
	try { pmap = JSON.parse($pm.val() || '{}') || {}; } catch (e) { pmap = {}; }
	function chon($dau, ten) {
		var k = String(ten).toLowerCase().trim(), tu = vao(ten), v = pmap[k] || '', $s = $dau.find('select.rtt-nd-chon');
		if (!$s.length) {
			$s = $('<select class="rtt-nd-chon" title="Hiện ở phần nào trên trang tour"></select>').appendTo($dau).on('change', function () {
				var kk = $(this).data('k');
				if (this.value) pmap[kk] = this.value; else delete pmap[kk];
				$pm.val(JSON.stringify(pmap));
			});
		}
		$s.data('k', k).html('<option value="">Tự động theo tên → ' + tu[1] + '</option><option value="p2">Phần 2 · Lịch trình</option><option value="p3">Phần 3 · Bao gồm & không bao gồm</option><option value="p4">Phần 4 · Chính sách & lưu ý</option><option value="an">Ẩn khỏi trang mới</option>').val(v)
			.attr('class', 'rtt-nd-chon rtt-nd-' + (v || tu[0]));
	}
	function gan() {
		var $l = $p24.find('[data-name="list_desc_single_product"]');
		$.each(vietNd, function (k, t) { $l.find('.acf-field[data-name="' + k + '"] > .acf-label label, th[data-name="' + k + '"]').each(function () { var n = $(this).contents().filter(function () { return this.nodeType === 3 && $.trim(this.nodeValue); }).first(); if (n.length && n[0].nodeValue !== t) n.replaceWith(t); }); });
		$l.find('> .acf-input > .acf-repeater > table > tbody > .acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), loai = $r.find('[data-name="select_type_list_desc_single_product"] select').first().val() || '',
				td = $.trim($r.find('[data-name="title_list_desc_single_product"] input').first().val() || ''), n;
			if (loai === 'gal') n = ['anh', 'Ảnh đầu trang'];
			else if (loai === 'faqs') n = ['p4', 'Cuối Phần 4 · Hỏi đáp'];
			else if (loai === 'journeys') n = ['nhieu', 'Chia theo tên từng khối con ↓'];
			else n = td ? vao(td) : ['an', 'Chưa có tên khối → không hiện'];
			var $b = $r.find('> .acf-row-handle.order .rtt-nd-nhan, .rtt-nd-nhan-dau').first();
			var $dau = $r.find('[data-name="title_list_desc_single_product"] > .acf-label').first();
			$dau.find('.rtt-nd-nhan').remove();
			if (td && loai !== 'gal' && loai !== 'faqs' && loai !== 'journeys') chon($dau, td);
			else { $dau.find('select.rtt-nd-chon').remove(); $('<span class="rtt-nd-nhan"></span>').addClass('rtt-nd-' + n[0]).text(n[1]).appendTo($dau); }
			if (loai === 'journeys') {
				$r.find('[data-name="faqs_list_desc_single_product"] .acf-row:not(.acf-clone)').each(function () {
					var $c = $(this), tc = $.trim($c.find('[data-name="title_faqs_list_desc_single_product"] input').first().val() || '') || td, m = vao(tc),
						$d = $c.find('[data-name="title_faqs_list_desc_single_product"] > .acf-label').first();
					$d.find('.rtt-nd-nhan').remove();
					if (tc) chon($d, tc);
				});
			}
		});
	}
	gan();
	$(document).on('input change', '#rtt-cms-nd input, #rtt-cms-nd select:not(.rtt-nd-chon)', function () { clearTimeout(gan.t); gan.t = setTimeout(gan, 200); });
	if (window.acf) acf.addAction('append', function () { setTimeout(gan, 50); });
	/* Hộp phụ ít dùng: thu gọn sẵn */
	var phu = /WP Rocket|Cookiebanner|Insert Script|Content AI|Link Suggestions|Brands|Hạng Sao|Loại hình nơi ở|Loại hình vé|Loại hình du lịch|WPCode Page Scripts|Reviews|Product data/i;
	$('#poststuff .postbox').each(function () {
		if (phu.test($(this).find('.postbox-header h2').text())) $(this).addClass('closed');
	});

	/* Lịch giá tour ghép theo ngày / tháng: chọn gói → chọn ngày (cả tháng, T7–CN…) → nhập giá hoặc % → ghi thành các dòng «Giá theo ngày đi».
	   Dòng «đến ngày» trống (áp từ ngày đó trở đi) giữ nguyên, đứng sau các dòng có khoảng ngày (khoảng ngày được ưu tiên). */
	var pad = function (n) { return (n < 10 ? '0' : '') + n; }, iso = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); },
		ngay = function (s) { var p = s.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }, sau = function (s) { var d = ngay(s); d.setDate(d.getDate() + 1); return iso(d); },
		so = function ($i) { var v = $.trim($i.val() || ''); return v === '' ? '' : +v; }, k = function (n) { n = +n || 0; return n ? (n % 1000 ? n.toLocaleString('vi-VN') : (n / 1000).toLocaleString('vi-VN') + 'k') : '—'; },
		f8 = function (v) { return v && v.length === 8 ? v.slice(0, 4) + '-' + v.slice(4, 6) + '-' + v.slice(6) : ''; },
		tien = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
	function dsGoi() {
		var out = [];
		$tg.find('.acf-row:not(.acf-clone)').each(function () {
			var t = $.trim($(this).find('[data-name="title_type_product_tour"] input').val() || '');
			if (t) out.push({ ten: t, nl: so($(this).find('[data-name="price_type_product_tour"] input')), te: so($(this).find('[data-name="price_child_type_product_tour"] input')), goc: so($(this).find('[data-name="price_old_type_product_tour"] input')) });
		});
		return out;
	}
	function dong() {
		var out = [];
		$l.find('.acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), tu = f8($r.find('[data-key="field_rtgnd_tu"] input[type=hidden]').val());
			if (!tu) return;
			out.push({ $r: $r, goi: $.trim($r.find('[data-key="field_rtgnd_goi"] input').val() || ''), tu: tu, den: f8($r.find('[data-key="field_rtgnd_den"] input[type=hidden]').val()),
				nl: so($r.find('[data-key="field_rtgnd_nl"] input')), te: so($r.find('[data-key="field_rtgnd_te"] input')), ghi: $.trim($r.find('[data-key="field_rtgnd_ghi"] input').val() || ''), khoa: $r.find('[data-key="field_rtgnd_khoa"] input[type=checkbox]').is(':checked') });
		});
		return out;
	}
	var chuan = function (s) { return String(s).toLowerCase().replace(/\s+/g, ' ').trim(); };
	function giaNgay(d, g, rows) {
		for (var i = 0; i < rows.length; i++) {
			var r = rows[i];
			if (!r.khoa && chuan(r.goi) === chuan(g.ten) && r.tu <= d && d <= (r.den || '9999-12-31')) return { nl: r.nl || g.nl, te: r.te || g.te, ghi: r.ghi, le: /[+-]\d+%$|đ\/khách$/.test(r.ghi) };
		}
		return { nl: g.nl, te: g.te, ghi: '' };
	}
	var $cal = $('<div class="rtgl"><div class="rtgl-goi"></div>'
		+ '<div class="rtgl-dau"><button type="button" class="button rtgl-lui">‹</button><span class="rtgl-thang"></span><button type="button" class="button rtgl-toi">›</button>'
		+ '<button type="button" class="button rtgl-ca">Chọn cả tháng</button><button type="button" class="button rtgl-cn">Chọn T7 – CN</button><button type="button" class="button rtgl-tt">Chọn T2 – T6</button><button type="button" class="button-link rtgl-bo">Bỏ chọn</button></div>'
		+ '<div class="rtgl-thu"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div><div class="rtgl-luoi"></div>'
		+ '<p class="rtgl-chu"><span class="rtgl-mau rtgl-rieng"></span>Giá theo ngày <span class="rtgl-mau rtgl-le"></span>Đợt lễ Tết <span class="rtgl-mau"></span>Giá thường · Bấm ngày để chọn, giữ Shift để chọn liền một khoảng.</p>'
		+ '<div class="rtgl-nhap"><strong class="rtgl-dem"></strong><label>Người lớn (đ)<input type="number" min="0" step="1000" class="rtgl-nl"></label><label>Trẻ em (đ)<input type="number" min="0" step="1000" class="rtgl-te"></label>'
		+ '<label>Hoặc tăng / giảm (%)<input type="number" step="1" class="rtgl-pt" placeholder="vd 20 hoặc -10"></label><label>Ghi chú hiện cho khách<input type="text" class="rtgl-ghi" placeholder="vd: Giá mùa cao điểm"></label>'
		+ '<button type="button" class="button button-primary rtgl-ap">Áp giá cho ngày đã chọn</button><button type="button" class="button rtgl-xoa">Về giá thường</button></div>'
		+ '<p class="rtgl-chu">Ô giá trống = giữ giá thường của gói. Lịch tự ghi thành các dòng khoảng ngày trong bảng bên dưới; bấm «Update» của sản phẩm để lưu.</p></div>');
	$cal.insertBefore($l.find('> .acf-input'));
	$l.find('> .acf-input').addClass('rtgl-bang-an');
	$('<button type="button" class="button-link">Xem / sửa dạng bảng khoảng ngày ▾</button>').insertAfter($cal).on('click', function () {
		var $t = $l.find('> .acf-input').toggleClass('rtgl-bang-an');
		$(this).text($t.hasClass('rtgl-bang-an') ? 'Xem / sửa dạng bảng khoảng ngày ▾' : 'Thu bảng khoảng ngày ▴');
	});
	var now = new Date(), st = { y: now.getFullYear(), m: now.getMonth(), chon: {}, cuoi: '', g: 0 };
	function ve() {
		var gs = dsGoi(), g = gs[st.g] || gs[0], rows = dong(), hom = iso(new Date()), d0 = new Date(st.y, st.m, 1), lech = (d0.getDay() + 6) % 7, n = new Date(st.y, st.m + 1, 0).getDate(), h = '';
		$cal.find('.rtgl-goi').html($.map(gs, function (x, i) { return '<button type="button" data-g="' + i + '" class="' + (i === st.g ? 'on' : '') + '">' + $('<i>').text(x.ten).html() + ' · ' + k(x.nl) + '</button>'; }).join(''));
		$cal.find('.rtgl-thang').text('Tháng ' + (st.m + 1) + '/' + st.y);
		if (!g) { $cal.find('.rtgl-luoi').html('<p>Chưa có gói ở bảng «Gói dịch vụ».</p>'); return; }
		for (var i = 0; i < lech; i++) h += '<span class="rtgl-o rtgl-trong"></span>';
		for (var dd = 1; dd <= n; dd++) {
			var d = st.y + '-' + pad(st.m + 1) + '-' + pad(dd), x = giaNgay(d, g, rows);
			h += '<button type="button" data-d="' + d + '" title="' + (x.ghi || '').replace(/"/g, '') + '" class="rtgl-o' + (x.ghi ? (x.le ? ' rtgl-le' : ' rtgl-rieng') : '') + (st.chon[d] ? ' rtgl-chon' : '') + (d < hom ? ' rtgl-qua' : '') + '"><b>' + dd + '</b><small>' + k(x.nl) + '</small></button>';
		}
		$cal.find('.rtgl-luoi').html(h);
		var c = Object.keys(st.chon).length;
		$cal.find('.rtgl-dem').text(c ? 'Đã chọn ' + c + ' ngày' : 'Chưa chọn ngày nào');
	}
	function ghi(gia) {
		var gs = dsGoi(), g = gs[st.g], rows = dong(), field = acf.getField($l), map = {}, giu = [];
		if (!g) return;
		$.each(rows, function (i, r) {
			if (chuan(r.goi) !== chuan(g.ten) || !r.den || r.khoa) { giu.push(r); return; } // dòng «Khoá ngày» giữ nguyên (chị Hân 31/12/2026)
			for (var d = r.tu; d <= r.den; d = sau(d)) if (!map[d]) map[d] = { nl: r.nl, te: r.te, ghi: r.ghi };
		});
		$.each(st.chon, function (d) { if (gia) map[d] = typeof gia === 'function' ? gia(d) : gia; else delete map[d]; });
		var ds = Object.keys(map).sort(), kh = [], cung = function (a, b) { return a.nl === b.nl && a.te === b.te && a.ghi === b.ghi; };
		$.each(ds, function (i, d) { var cu = kh[kh.length - 1]; if (cu && sau(cu.den) === d && cung(cu, map[d])) cu.den = d; else kh.push($.extend({ tu: d, den: d }, map[d])); });
		$.each(rows, function (i, r) { if (giu.indexOf(r) < 0) r.$r.remove(); });
		var them = function (x) {
			var $r = field.add();
			$r.find('[data-key="field_rtgnd_goi"] input').val(g.ten);
			$.each([['field_rtgnd_tu', x.tu], ['field_rtgnd_den', x.den]], function (j, y) { var p = y[1].split('-'); $r.find('[data-key="' + y[0] + '"] input[type=hidden]').val(p.join('')); $r.find('[data-key="' + y[0] + '"] input.input').val(p[2] + '/' + p[1] + '/' + p[0]); });
			$r.find('[data-key="field_rtgnd_nl"] input').val(x.nl); $r.find('[data-key="field_rtgnd_te"] input').val(x.te); $r.find('[data-key="field_rtgnd_ghi"] input').val(x.ghi);
			return $r;
		};
		var moi = $.map(kh, them);
		// khoảng ngày của gói này lên đầu bảng (được ưu tiên hơn dòng «trở đi»)
		var $tb = $l.find('.acf-repeater > table > tbody');
		$.each(moi.reverse(), function (i, $r) { $r.prependTo($tb); });
		field.render && field.render();
		st.chon = {};
		ve();
	}
	$cal.on('click', '.rtgl-goi button', function () { st.g = +$(this).data('g'); st.chon = {}; ve(); });
	$cal.on('click', '.rtgl-lui, .rtgl-toi', function () { var d = new Date(st.y, st.m + ($(this).hasClass('rtgl-toi') ? 1 : -1), 1); st.y = d.getFullYear(); st.m = d.getMonth(); ve(); });
	$cal.on('click', '.rtgl-luoi .rtgl-o[data-d]', function (e) {
		var d = $(this).data('d');
		if (e.shiftKey && st.cuoi) { var a = st.cuoi < d ? st.cuoi : d, b = st.cuoi < d ? d : st.cuoi; for (var x = a; x <= b; x = sau(x)) st.chon[x] = 1; }
		else if (st.chon[d]) delete st.chon[d]; else st.chon[d] = 1;
		st.cuoi = d; ve();
	});
	$cal.on('click', '.rtgl-ca, .rtgl-cn, .rtgl-tt, .rtgl-bo', function () {
		var n = new Date(st.y, st.m + 1, 0).getDate(), c = this.className;
		if (/rtgl-bo/.test(c)) st.chon = {};
		else for (var i = 1; i <= n; i++) { var t = new Date(st.y, st.m, i).getDay(), cuoi = t === 0 || t === 6; if (/rtgl-ca/.test(c) || (/rtgl-cn/.test(c) && cuoi) || (/rtgl-tt/.test(c) && !cuoi)) st.chon[st.y + '-' + pad(st.m + 1) + '-' + pad(i)] = 1; }
		ve();
	});
	$cal.on('click', '.rtgl-ap', function () {
		if (!Object.keys(st.chon).length) { alert('Chọn ít nhất 1 ngày trên lịch.'); return; }
		var g = dsGoi()[st.g], pt = $.trim($cal.find('.rtgl-pt').val() || ''), gh = $.trim($cal.find('.rtgl-ghi').val() || ''), nl = so($cal.find('.rtgl-nl')), te = so($cal.find('.rtgl-te')), rows = dong();
		if (pt !== '' && +pt) {
			var p = +pt, tinh = function (v) { return v ? Math.round(v * (100 + p) / 100 / 1000) * 1000 : ''; };
			// % tính trên giá thường của từng ngày (bỏ qua các dòng đã nhập cho chính ngày đó bằng lịch)
			ghi(function (d) { var b = giaNgay(d, g, rows.filter(function (r) { return !r.den; })); return { nl: tinh(b.nl), te: tinh(b.te), ghi: (gh ? gh + ', ' : '') + (p > 0 ? '+' : '') + p + '%' }; });
		} else if (nl === '' && te === '') { alert('Nhập giá người lớn / trẻ em hoặc % tăng / giảm.'); return; }
		else ghi({ nl: nl, te: te, ghi: gh });
		$cal.find('.rtgl-nl, .rtgl-te, .rtgl-pt').val('');
	});
	$cal.on('click', '.rtgl-xoa', function () {
		var c = Object.keys(st.chon).length;
		if (!c) { alert('Chọn ngày cần trả về giá thường.'); return; }
		if (confirm('Bỏ giá theo ngày của ' + c + ' ngày đã chọn, về giá thường?')) ghi(null);
	});
	$(document).on('change input', '#rtt-cms-goi input, #rtt-cms-gnd .acf-repeater input', function () { ve(); });
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 30); setTimeout(xemGia, 30); });
	ve();
	xemGia();
});
</script>
	<?php
}, 30 );

