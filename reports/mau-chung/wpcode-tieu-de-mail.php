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

/* ---------- Mail «Booking» (Đơn hàng mới WooCommerce) ghi rõ đã / chưa thanh toán (chị Hân 30/12/2026) ----------
 * Đơn chuyển khoản sang «Tạm giữ» (on-hold) là WooCommerce đã gửi mail Đơn hàng mới dù khách CHƯA trả tiền;
 * OnePay trả xong sang «Đang xử lý» (processing) = ĐÃ THANH TOÁN. */
function rooty_mail_tt( $order ) {
	if ( $order->is_paid() ) {
		return 'ĐÃ THANH TOÁN';
	}
	$pm = trim( (string) $order->get_payment_method_title() );
	return 'CHƯA THANH TOÁN' . ( '' !== $pm ? ' (' . $pm . ')' : '' );
}
add_filter( 'woocommerce_email_subject_new_order', function ( $s, $order ) {
	return $order instanceof WC_Order ? $s . ' – ' . rooty_mail_tt( $order ) : $s;
}, 20, 2 );
add_action( 'woocommerce_email_before_order_table', function ( $order, $sent_to_admin, $plain, $email = null ) {
	if ( ! $sent_to_admin || ! $order instanceof WC_Order || ( $email && 'new_order' !== $email->id ) ) {
		return;
	}
	$da  = $order->is_paid();
	$pm  = trim( (string) $order->get_payment_method_title() );
	$luc = $order->get_date_paid() ? ' lúc ' . $order->get_date_paid()->date_i18n( 'H:i d/m/Y' ) : '';
	$chu = $da ? 'ĐÃ THANH TOÁN' . ( $pm ? ' qua ' . $pm : '' ) . $luc . '. Có thể xác nhận dịch vụ cho khách.'
		: 'CHƯA THANH TOÁN' . ( $pm ? ' – khách chọn ' . $pm : '' ) . '. Chưa nhận tiền: kiểm tra tài khoản / liên hệ khách trước khi xác nhận dịch vụ. Khi đã nhận tiền, chuyển đơn sang «Đang xử lý» → web gửi lại mail «ĐÃ THANH TOÁN».';
	if ( $plain ) {
		echo "\n*** " . $chu . " ***\n\n";
		return;
	}
	echo '<div style="margin:0 0 16px;padding:12px 14px;border-radius:8px;font-weight:700;font-size:15px;line-height:1.5;'
		. ( $da ? 'background:#e7f6ec;border:1px solid #34a853;color:#14532d' : 'background:#fdecec;border:1px solid #dc143c;color:#8a0f26' ) . '">'
		. esc_html( $chu ) . '</div>';
}, 5, 4 );
/* Đơn chuyển khoản: tạm giữ → đang xử lý / hoàn thành (đã nhận tiền) → gửi lại mail Booking cho sales, tiêu đề «ĐÃ THANH TOÁN»
 * (WooCommerce mặc định không gửi lại ở bước này). */
function rooty_mail_bao_da_tt( $id ) {
	if ( ! function_exists( 'WC' ) ) {
		return;
	}
	$m = WC()->mailer()->get_emails();
	if ( empty( $m['WC_Email_New_Order'] ) ) {
		return;
	}
	add_filter( 'woocommerce_new_order_email_allows_resend', '__return_true' );
	$m['WC_Email_New_Order']->trigger( $id );
	remove_filter( 'woocommerce_new_order_email_allows_resend', '__return_true' );
}
add_action( 'woocommerce_order_status_on-hold_to_processing', 'rooty_mail_bao_da_tt', 20 );
add_action( 'woocommerce_order_status_on-hold_to_completed', 'rooty_mail_bao_da_tt', 20 );
