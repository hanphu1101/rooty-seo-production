
/* ===================================================================================================
 * Bảng giá đặt tour trong ngày (chị Hân 21/12/2026) — khung CMS + bộ tính giá dùng chung cho trang và máy chủ.
 * Số liệu: wiki KHU 01 · 02.1–02.8 (giá bán, đọc 21/12/2026), nạp bằng nút ở «Sản phẩm › Cài đặt tour trong ngày».
 * - Tour ghép: giá gói theme (+ «Giá theo ngày đi», − ưu đãi nhóm #87044) + phụ thu đón / hành lý / Seawalker − tự túc / bữa ăn.
 * - Tour riêng: giá theo bậc số vé (trẻ em = 1/2 vé), tối thiểu N khách, giảm % theo wiki, + vé đi kèm, phụ thu đón theo loại xe, HDV.
 * - Khách cũ: chỉ ghi nhận SĐT vào đơn để CSKH xác nhận (chị chốt 21/12/2026), không trừ tiền online.
 * Máy chủ tính lại từ CMS sau khi theme tạo đơn; không dùng số tiền trình duyệt gửi.
 * =================================================================================================== */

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
		'title'      => 'Rooty · Bảng giá đặt tour (theo wiki 02.x) — khung thanh toán trang tour mới',
		'menu_order' => 31,
		'location'   => array( array( array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:tour-trong-ngay' ) ) ),
		'fields'     => array(
			$tab( 'chung', 'Chung' ),
			$f( 'ma_ghep', 'Mã tour ghép', 'text', $w( 25 ) + array( 'placeholder' => 'G4' ) ),
			$f( 'ma_rieng', 'Mã tour riêng', 'text', $w( 25 ) + array( 'placeholder' => 'V4' ) ),
			$f( 'vat', 'Ghi chú VAT', 'text', $w( 50 ) + array( 'placeholder' => 'Đã gồm VAT 8%' ) ),
			$f( 'uu_dai', 'Dòng ưu đãi tour ghép (hiện dưới nút chọn gói)', 'text', $w( 50 ) + array( 'placeholder' => 'Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé' ) ),
			$f( 'huy', 'Dòng huỷ dưới nút thanh toán', 'text', $w( 50 ) + array( 'placeholder' => 'Hủy miễn phí trước 22h00 ngày trước ngày đi' ) ),
			$f( 'b2c', 'Ưu đãi B2C / khách (vé 1–4) · giá gạch = giá bán tour ghép + mức này', 'number', $w( 25 ) + array( 'instructions' => 'Theo 01.1 mục 4.' ) ),
			$f( 'b2c_den', 'Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi', 'date_picker', $w( 25 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'instructions' => 'Trống = luôn áp. Ngày đi sau mốc này bán đúng giá niêm yết (vd G4 / G2: 01/01/2027 → từ 02/01/2027 bán 900.000 / 1.650.000, không gạch giá, không giảm nhóm).' ) ),
			$tab( 'rieng', 'Tour riêng (VIP)' ),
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
			$tab( 'don', 'Điểm đón' ),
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
			$tab( 'ngay', 'Giá theo ngày / tháng' ),
			array( 'key' => 'field_rtbt_ngay_ghi', 'label' => 'Cách dùng', 'name' => '', 'type' => 'message', 'message' => 'Thứ tự ưu tiên: giá theo NGÀY → giá theo THÁNG → giá gói / «Giá theo ngày đi». «Đặt giá mới» chỉ áp tour ghép (giá người lớn / trẻ em mới). «Cộng / trừ tiền mỗi khách» và «Cộng / trừ %» áp cả tour ghép và tour riêng (số âm = giảm). Đợt lễ Tết áp hàng loạt ở «Sản phẩm › Phụ thu lễ Tết (vé + tour)» cũng ghi vào đây (tour riêng) và «Giá theo ngày đi» (tour ghép). Phụ thu lễ tết (%) nhập ở «Sản phẩm › Cài đặt tour trong ngày».' ),
			$f( 'gia_ngay', 'Giá theo ngày (một ngày hoặc khoảng ngày)', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm ngày',
				'sub_fields'   => array(
					$s( 'gia_ngay', 'ap', 'Áp cho', 'select', array( 'choices' => array( 'ca' => 'Tour ghép + riêng', 'ghep' => 'Tour ghép', 'rieng' => 'Tour riêng' ) ) ),
					$s( 'gia_ngay', 'tu', 'Từ ngày', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'den', 'Đến ngày (trống = 1 ngày)', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'kieu', 'Kiểu', 'select', array( 'choices' => array( 'gia' => 'Đặt giá mới (tour ghép)', 'cong' => 'Cộng / trừ tiền mỗi khách', 'pt' => 'Cộng / trừ % (nhập % ở ô Người lớn)' ) ) ),
					$s( 'gia_ngay', 'nl', 'Người lớn (đ) · hoặc %', 'number' ),
					$s( 'gia_ngay', 'te', 'Trẻ em (đ) · trống = giữ / 0', 'number' ),
					$s( 'gia_ngay', 'ghi', 'Ghi chú hiện cho khách', 'text' ),
				),
			) ),
			$f( 'gia_thang', 'Giá theo tháng', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm tháng',
				'sub_fields'   => array(
					$s( 'gia_thang', 'ap', 'Áp cho', 'select', array( 'choices' => array( 'ca' => 'Tour ghép + riêng', 'ghep' => 'Tour ghép', 'rieng' => 'Tour riêng' ) ) ),
					$s( 'gia_thang', 'thang', 'Tháng', 'select', array( 'choices' => array_combine( range( 1, 12 ), array_map( function ( $m ) { return 'Tháng ' . $m; }, range( 1, 12 ) ) ) ) ),
					$s( 'gia_thang', 'nam', 'Năm (trống = mọi năm)', 'number' ),
					$s( 'gia_thang', 'kieu', 'Kiểu', 'select', array( 'choices' => array( 'gia' => 'Đặt giá mới (tour ghép)', 'cong' => 'Cộng / trừ tiền mỗi khách', 'pt' => 'Cộng / trừ % (nhập % ở ô Người lớn)' ) ) ),
					$s( 'gia_thang', 'nl', 'Người lớn (đ) · hoặc %', 'number' ),
					$s( 'gia_thang', 'te', 'Trẻ em (đ) · trống = giữ / 0', 'number' ),
					$s( 'gia_thang', 'ghi', 'Ghi chú hiện cho khách', 'text' ),
				),
			) ),
			$tab( 'dv', 'Dịch vụ' ),
			$f( 'an_ten', 'Bữa ăn được giảm khi không dùng (tên)', 'text', $w( 25 ) + array( 'placeholder' => 'bữa trưa' ) ),
			$f( 'an_nl', 'Giảm · người lớn (đ / khách) · trống = không có mục này', 'number', $w( 25 ) ),
			$f( 'an_te', 'Giảm · trẻ em · trống = như người lớn', 'number', $w( 25 ) ),
			$f( 'an_rieng', 'Giảm · tour riêng (nếu khác)', 'number', $w( 25 ) ),
			$f( 'hdv', 'Phụ thu HDV ngoại ngữ · tour riêng (đ / ngày)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $s( 'hdv', 'ten', 'Ngôn ngữ', 'text' ), $s( 'hdv', 'muc', 'Phụ thu', 'number' ) ),
			) ),
			$f( 'khong_hdv', 'Tour riêng · không dùng HDV giảm (đ / đoàn) · 0 = không cho chọn', 'number', $w( 50 ) ),
			$f( 'seawalker', 'Bán kèm trải nghiệm mở rộng OCEAN (danh sách ở Cài đặt)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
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
			$o( 'le', 'Phụ thu lễ tết (% cộng thêm trên tiền tour, áp mọi tour trong ngày)', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm dịp lễ',
				'instructions' => 'Vd Tết Nguyên Đán 16/02–22/02/2027 +20%. Tính trên tiền tour (sau ưu đãi, chưa gồm vé đi kèm, phụ thu đón, dịch vụ thêm); hiện thành dòng «Phụ thu lễ tết» trong tạm tính và đơn.',
				'sub_fields'   => array(
					$q( 'le', 'ten', 'Tên dịp lễ', 'text' ),
					array( 'key' => 'field_rttnd_le_tu', 'name' => 'tu', 'label' => 'Từ ngày', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ),
					array( 'key' => 'field_rttnd_le_den', 'name' => 'den', 'label' => 'Đến ngày', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ),
					array( 'key' => 'field_rttnd_le_pt', 'name' => 'pt', 'label' => 'Cộng thêm (%)', 'type' => 'number', 'default_value' => 20 ),
					array( 'key' => 'field_rttnd_le_ap', 'name' => 'ap', 'label' => 'Áp cho', 'type' => 'select', 'choices' => array( 'ca' => 'Tour ghép + riêng', 'ghep' => 'Tour ghép', 'rieng' => 'Tour riêng' ) ),
				),
			) ),
			$o( 'chot_gio', 'Giờ chốt đặt online (giờ Việt Nam, 0–23)', 'number', array( 'default_value' => 15, 'min' => 0, 'max' => 23, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 15 = phải đặt trước 15:00. Chỉ dùng để khoá ngày, không hiện giờ chốt ra ngoài.' ) ),
			$o( 'chot_ngay', 'Số ngày phải đặt trước ngày đi', 'number', array( 'default_value' => 1, 'min' => 0, 'max' => 30, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 1 + 15 giờ: đi ngày 22 phải đặt trước 15:00 ngày 21. Ngày bị khoá: khách thấy «không còn nhận đặt online, chọn ngày khác hoặc gọi hotline».' ) ),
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
		'gia_ngay' => rooty_tnd_doc_gia( $g( 'gia_ngay' ), false ), 'gia_thang' => rooty_tnd_doc_gia( $g( 'gia_thang' ), true ),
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
	$o['le'] = array();
	foreach ( (array) get_field( 'rt_tnd_le', 'option' ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['tu'] ) && (float) ( $r['pt'] ?? 0 ) ) {
			$o['le'][] = array( 'ten' => trim( (string) ( $r['ten'] ?? '' ) ) ?: 'Lễ tết', 'tu' => (string) $r['tu'], 'den' => (string) ( $r['den'] ?: $r['tu'] ), 'pt' => (float) $r['pt'], 'ap' => (string) ( $r['ap'] ?: 'ca' ) );
		}
	}
	$g             = get_field( 'rt_tnd_chot_gio', 'option' );
	$n             = get_field( 'rt_tnd_chot_ngay', 'option' );
	$o['chot_gio']  = '' === (string) $g || null === $g ? 15 : max( 0, min( 23, (int) $g ) );
	$o['chot_ngay'] = '' === (string) $n || null === $n ? 1 : max( 0, min( 30, (int) $n ) );
	return $o;
}

/** Dòng giá theo ngày / tháng từ CMS → mảng gọn (bỏ dòng thiếu dữ liệu). */
function rooty_tnd_doc_gia( $rows, $thang ) {
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( ! is_array( $r ) || '' === (string) ( $r['nl'] ?? '' ) || ( $thang ? empty( $r['thang'] ) : empty( $r['tu'] ) ) ) {
			continue;
		}
		$x = array( 'ap' => (string) ( $r['ap'] ?: 'ca' ), 'kieu' => (string) ( $r['kieu'] ?: 'gia' ), 'nl' => (int) $r['nl'], 'te' => '' === (string) ( $r['te'] ?? '' ) ? '' : (int) $r['te'], 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ) );
		if ( $thang ) {
			$x['thang'] = (int) $r['thang'];
			$x['nam']   = (int) ( $r['nam'] ?? 0 );
		} else {
			$x['tu']  = (string) $r['tu'];
			$x['den'] = (string) ( $r['den'] ?: $r['tu'] );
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

/** Quy tắc giá cho ngày đi: theo ngày (ưu tiên) rồi theo tháng; null = không có. */
function rooty_tnd_quy_tac( $cfg, $rieng, $ngay ) {
	if ( ! $ngay ) {
		return null;
	}
	$hop = function ( $r ) use ( $rieng ) {
		return 'ca' === $r['ap'] || ( $rieng ? 'rieng' : 'ghep' ) === $r['ap'];
	};
	foreach ( $cfg['gia_ngay'] as $r ) {
		if ( $hop( $r ) && $ngay >= $r['tu'] && $ngay <= $r['den'] ) {
			return $r;
		}
	}
	foreach ( $cfg['gia_thang'] as $r ) {
		if ( $hop( $r ) && (int) substr( $ngay, 5, 2 ) === $r['thang'] && ( ! $r['nam'] || (int) substr( $ngay, 0, 4 ) === $r['nam'] ) ) {
			return $r;
		}
	}
	return null;
}

/** Dịp lễ tết chứa ngày đi (CMS chung); null = không phải lễ. */
function rooty_tnd_le( $rieng, $ngay ) {
	foreach ( $ngay ? rooty_tnd_opt()['le'] : array() as $l ) {
		if ( ( 'ca' === $l['ap'] || ( $rieng ? 'rieng' : 'ghep' ) === $l['ap'] ) && $ngay >= $l['tu'] && $ngay <= $l['den'] ) {
			return $l;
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

function rooty_tnd_la_ghep( $ten ) {
	return (bool) preg_match( '/gh[eé]p|join|shared|group/iu', wp_strip_all_tags( (string) $ten ) );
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
		$kq['loi'] = 'Tour chưa có bảng giá';
		return $kq;
	}
	$nl   = max( 0, (int) $nl );
	$te   = max( 0, (int) $te );
	$eb   = (int) ( $c['eb'] ?? 0 );
	$tien = function ( $n ) {
		return number_format( (float) $n, 0, ',', '.' ) . 'đ';
	};
	$kq['rieng'] = ! rooty_tnd_la_ghep( $ten_goi );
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
		$qt   = rooty_tnd_quy_tac( $cfg, true, $ngay );
		if ( $qt && 'gia' !== $qt['kieu'] ) { // tour riêng nhận «cộng / trừ tiền» hoặc «%» (không «đặt giá mới»)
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
		$le_goc = $tour; // phụ thu lễ tết tính trên tiền tour, chưa gồm vé đi kèm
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
		$qt = rooty_tnd_quy_tac( $cfg, false, $ngay );
		if ( $qt ) {
			if ( 'gia' === $qt['kieu'] ) {
				$p_nl = $qt['nl'];
				$p_te = '' !== $qt['te'] ? $qt['te'] : $p_te;
			} else {
				$p_nl = rooty_tnd_dieu_chinh( $p_nl, $qt, $qt['nl'] );
				$p_te = rooty_tnd_dieu_chinh( $p_te, $qt, $qt['te'] );
			}
			$kq['dc']    = true; // máy chủ ghi lại tiền dòng tour ghép theo giá này
			$kq['ghi'][] = 'Giá theo ngày đi: ' . ( $qt['ghi'] ?: $tien( $p_nl ) . '/người lớn' );
		}
		$vq   = $nl + $te / 2;
		$b2c  = ! $cfg['b2c_den'] || ! $ngay || $ngay <= $cfg['b2c_den']; // sau mốc «áp đến» bán giá niêm yết, không giảm nhóm
		$tour = $nl * $p_nl + $te * $p_te - ( $b2c && $goi['giam'] && $vq > 4 ? (int) round( ( $vq - 4 ) * $goi['giam'] ) : 0 );
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		$le_goc           = $tour;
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
	$le = rooty_tnd_le( $kq['rieng'], $ngay );
	if ( $le && $le_goc > 0 ) {
		$kq['phi'][] = array( 'Phụ thu lễ tết · ' . $le['ten'] . ' +' . rtrim( rtrim( number_format( $le['pt'], 1, ',', '' ), '0' ), ',' ) . '%', (int) ( round( $le_goc * $le['pt'] / 100 / 1000 ) * 1000 ) );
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
	$d = rooty_tnd_form();
	if ( ! $d || ! is_array( $v ) || (int) ( $d['proId'] ?? 0 ) !== (int) $post_id || ! rooty_tnd_la( $post_id ) ) {
		return $v;
	}
	$k = 'type_product_tour';
	foreach ( $v as $i => $r ) {
		if ( ! is_array( $r ) || rooty_tnd_la_ghep( $r[ 'title_' . $k ] ?? '' ) || rooty_vtq_chuan_tnd( $r[ 'title_' . $k ] ?? '' ) !== rooty_vtq_chuan_tnd( $d['typeCombo'] ?? '' ) ) {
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
	echo '<p class="description">Tour ghép: giá ghi vào «Giá theo ngày đi» của tour (giao diện cũ và mới cùng dùng). Tour riêng: ghi vào «Giá theo ngày» kiểu % / cộng tiền.</p>';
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
					$dong = array( 'field_rtbt_gia_ngay_ap' => 'rieng', 'field_rtbt_gia_ngay_tu' => $tu8, 'field_rtbt_gia_ngay_den' => $den8, 'field_rtbt_gia_ngay_kieu' => 'pt' === $f['kieu'] ? 'pt' : 'cong',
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

