<?php
/**
 * Rooty · Chốt số khách khi tạo đơn «Thanh toán ngay» (created_order_fake) — chị Hân duyệt 02/01/2027.
 *
 * Theme tính tiền đơn = qtyAdult × giá NL + qtyChild × giá TE + phụ thu, với số khách lấy nguyên từ trình duyệt
 * (không ép số nguyên, không chặn số âm) → gửi số âm / số lẻ là hạ được tiền đơn.
 * Bước này chạy trước mọi bước khác (ưu tiên 0, trước #87722 ưu tiên 1): người lớn 1–50, trẻ em 0–50, số nguyên;
 * sai → báo lỗi, không tạo đơn. Áp cho mọi sản phẩm đặt qua đường theme (tour, combo, vé, tour trong ngày mới), mọi ngôn ngữ.
 * Gỡ: tắt snippet. Báo cáo: reports/kiem-tinh-tien-dat-tour-theme-2027-01-02.md
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

const ROOTY_CSK_TOI_DA = 50; // số khách tối đa mỗi loại đặt online; đoàn đông hơn liên hệ hotline

/** Số khách hợp lệ (chuỗi số nguyên trong khoảng) → int; sai → null. Trẻ em bỏ trống / «undefined» (trang không có ô trẻ em) = 0. */
function rooty_csk_so( $d, $k, $min ) {
	$v = isset( $d[ $k ] ) && is_scalar( $d[ $k ] ) ? trim( (string) $d[ $k ] ) : '';
	if ( ( '' === $v || 'undefined' === $v ) && 'qtyChild' === $k ) {
		return 0;
	}
	return preg_match( '/^\d{1,4}$/', $v ) && (int) $v >= $min ? (int) $v : null;
}

function rooty_csk_chan() {
	if ( empty( $_POST['formData'] ) || ! is_string( $_POST['formData'] ) ) {
		return;
	}
	$d = array();
	parse_str( wp_unslash( $_POST['formData'] ), $d );
	$t  = function ( $s ) {
		return function_exists( 'rooty_vtq_t' ) ? rooty_vtq_t( $s ) : $s;
	};
	$nl = rooty_csk_so( $d, 'qtyAdult', 1 );
	$te = rooty_csk_so( $d, 'qtyChild', 0 );
	if ( null === $nl || null === $te ) {
		wp_send_json_error( array( 'status' => $t( 'Số khách không hợp lệ. Vui lòng chọn lại số khách hoặc gọi hotline 088.606.8886.' ) ) );
	}
	if ( $nl > ROOTY_CSK_TOI_DA || $te > ROOTY_CSK_TOI_DA ) {
		wp_send_json_error( array( 'status' => $t( 'Đoàn đông vui lòng gọi hotline 088.606.8886 để Rooty Trip báo giá.' ) ) );
	}
	// Theme nhân thẳng chuỗi trẻ em với giá: chuỗi rỗng / «undefined» → lỗi 500 giữa chừng, để lại đơn dở → gửi số 0 thay
	if ( ! isset( $d['qtyChild'] ) || ! is_scalar( $d['qtyChild'] ) || (string) $d['qtyChild'] !== (string) $te ) {
		$d['qtyChild']     = (string) $te;
		$_POST['formData'] = wp_slash( http_build_query( $d ) );
	}
}
add_action( 'wp_ajax_created_order_fake', 'rooty_csk_chan', 0 );
add_action( 'wp_ajax_nopriv_created_order_fake', 'rooty_csk_chan', 0 );
