<?php
/**
 * Rooty · Tiêu đề mail yêu cầu theo loại: [Rootytrip.com] Tư vấn / Đặt chỗ (chị Hân 30/12/2026).
 * - Form CF7 #83196 (form ẩn của các trang giao diện mới): loại đọc từ dòng đầu ô «noi-dung» mà trang gửi lên
 *   («[Tour trọn gói] Tư vấn – …», «[Combo] Giữ chỗ – …», «[Dịch vụ] Đặt phòng …», «Yêu cầu báo giá tour đoàn …»).
 * - Form CF7 kiểu cũ: «Đặt dịch vụ» / «Đặt khách sạn» = Đặt chỗ · «Liên hệ» = Tư vấn (theo ID form).
 * - Email «Đơn hàng mới» WooCommerce (Booking) đặt trong WooCommerce › Cài đặt › Email, không ở đây.
 * Chỉ đổi tiêu đề mail gửi cho Rooty (mail 1), không đổi người nhận / nội dung.
 * WPCode: PHP Snippet · Run Everywhere.
 */
add_filter( 'wpcf7_mail_components', function ( $c, $form, $mail ) {
	if ( ! $form || ! $mail || 'mail' !== $mail->name() ) {
		return $c;
	}
	$id     = (int) $form->id();
	$dat    = array( 66867, 31318, 52161, 66868, 66871, 377, 24414 ); // Đặt dịch vụ (VI/EN/KO/RU/ZH), Đặt khách sạn (VI/EN)
	$tu_van = array( 2422, 24412, 70189, 70220, 70221, 85252, 12652, 24410 ); // Liên hệ (các ngôn ngữ), Liên hệ trải nghiệm
	$cu     = trim( preg_replace( '/^\s*(Rootytrip|\{?Rootytrip\}?)\s*:?\s*/iu', '', (string) $c['subject'] ) );
	$cu     = trim( $cu, " \"“”" );
	if ( 83196 === $id ) {
		$sub  = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
		$nd   = $sub ? (string) $sub->get_posted_data( 'noi-dung' ) : '';
		$dau  = trim( strtok( $nd . "\n", "\n" ) );
		$loai = preg_match( '/tư vấn|báo giá tour đoàn/iu', $dau ) ? 'Tư vấn' : ( '' !== $dau ? 'Đặt chỗ' : 'Tư vấn' );
		// tên dịch vụ / tour: phần sau «] … – »; không có thì lấy cả dòng đầu
		$ten  = preg_replace( '/^\[[^\]]*\]\s*(Tư vấn|Giữ chỗ)?\s*[–-]?\s*/u', '', $dau );
		$ho   = $sub ? trim( (string) $sub->get_posted_data( 'ho-ten' ) ) : '';
		$sdt  = $sub ? trim( (string) $sub->get_posted_data( 'dien-thoai' ) ) : '';
		$c['subject'] = '[Rootytrip.com] ' . $loai . ' – ' . implode( ' – ', array_filter( array( mb_substr( $ten, 0, 90 ), $ho, $sdt ) ) );
	} elseif ( in_array( $id, $dat, true ) ) {
		$c['subject'] = '[Rootytrip.com] Đặt chỗ – ' . $cu;
	} elseif ( in_array( $id, $tu_van, true ) ) {
		$c['subject'] = '[Rootytrip.com] Tư vấn – ' . $cu;
	}
	return $c;
}, 10, 3 );
