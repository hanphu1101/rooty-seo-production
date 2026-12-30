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
/* ---------- Khung mail HTML gửi về sales@ (chị Hân 30/12/2026, theo mẫu mail Rooty Yacht): nền kem, thẻ trắng, logo, các dòng
 * «Nhãn: giá trị đậm», lời nhắn, link, chân mail hotline / địa chỉ. $dong = [[nhãn, giá trị HTML đã escape], …]. */
function rooty_mail_the( $goc, $tieu, $dong, $loi = '', $link = array(), $tra_loi = false ) {
	$h  = '<div style="background:#f6f4ee;padding:28px 12px;font-family:Arial,Helvetica,sans-serif;color:#1f2937">';
	$h .= '<div style="max-width:600px;margin:0 auto">';
	$h .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 14px"><tr>'
		. '<td><span style="display:inline-block;background:#31827b;border-radius:10px;padding:8px 12px;line-height:0"><img src="https://rootytrip.com/wp-content/uploads/2026/03/logo-cong-ty-rooty-trip-phu-quoc-trang.png" alt="Rooty Trip" height="30" style="height:30px;width:auto;display:block"></span></td>'
		. '<td align="right" style="font-size:13px;color:#475569">' . esc_html( $goc ) . '</td></tr></table>';
	$h .= '<div style="background:#fff;border-radius:14px;padding:26px 28px">';
	$h .= '<h1 style="margin:0 0 18px;font-size:22px;line-height:1.35;color:#111827">' . esc_html( $tieu ) . ' <a href="https://rootytrip.com" style="color:#31827b">rootytrip.com</a></h1>';
	foreach ( $dong as $d ) {
		$h .= '<p style="margin:0 0 9px;font-size:15px;line-height:1.55"><span style="color:#64748b">' . esc_html( $d[0] ) . ':</span> <b>' . $d[1] . '</b></p>';
	}
	if ( '' !== $loi ) {
		$h .= '<p style="margin:18px 0 6px;font-size:15px;color:#64748b">Lời nhắn:</p><p style="margin:0;font-size:15px;line-height:1.6">' . nl2br( esc_html( $loi ) ) . '</p>';
	}
	foreach ( $link as $txt => $url ) {
		$h .= '<p style="margin:20px 0 0;font-size:15px"><a href="' . esc_url( $url ) . '" style="color:#31827b">' . esc_html( $txt ) . '</a></p>';
	}
	if ( $tra_loi ) {
		$h .= '<p style="margin:18px 0 0;font-size:12.5px;color:#475569">Trả lời email này là gửi thẳng tới khách.</p>';
	}
	$h .= '</div>';
	$h .= '<p style="margin:14px 0 0;font-size:12.5px;line-height:1.6;color:#475569">Rooty Trip · Hotline 088.606.8886 · Zalo 088.606.8886 · <a href="mailto:sales@rootytrip.com" style="color:#31827b">sales@rootytrip.com</a><br>191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang</p>';
	return $h . '</div></div>';
}

/** Mail form ẩn #83196 (tư vấn / đặt chỗ từ các trang mới) → khung HTML: tách các dòng «Nhãn: giá trị» của ô nội dung thành từng dòng. */
function rooty_mail_83196( $sub, $loai ) {
	$g   = function ( $n ) use ( $sub ) { return trim( (string) $sub->get_posted_data( $n ) ); };
	$nd  = preg_split( '/\r?\n/', $g( 'noi-dung' ) );
	$dau = trim( (string) array_shift( $nd ) );
	$ten = preg_replace( '/^\[[^\]]*\]\s*(Tư vấn|Giữ chỗ)?\s*[–-]?\s*/u', '', $dau );
	$nhom = preg_match( '/^\[([^\]]+)\]/u', $dau, $m ) ? $m[1] : '';
	$dong = array();
	$ma   = $g( 'ma-yeu-cau' );
	if ( '' !== $ma ) {
		$dong[] = array( 'Mã yêu cầu', esc_html( $ma ) );
	}
	if ( '' !== $ten ) {
		$dong[] = array( '' !== $nhom ? $nhom : 'Yêu cầu', esc_html( $ten ) );
	}
	$trang = ''; $loi = ''; $truoc = -1;
	foreach ( $nd as $l ) {
		$l = trim( $l );
		if ( '' === $l ) {
			continue;
		}
		if ( preg_match( '#^\(?(https?://[^\s)]+)\)?$#', $l, $m ) ) {
			$trang = $m[1];
			continue;
		}
		if ( preg_match( '/^(Họ tên|Điện thoại\s*\/\s*Zalo)\s*:/iu', $l ) ) {
			continue; // đã có ở ô họ tên / điện thoại bên dưới
		}
		if ( preg_match( '/^Ghi chú của khách\s*:\s*(.*)$/iu', $l, $m ) ) {
			$loi = $m[1];
			continue;
		}
		if ( preg_match( '/^[•·\-–]\s*(.+)$/u', $l, $m ) && $truoc >= 0 ) {
			$dong[ $truoc ][1] .= ( '' !== $dong[ $truoc ][1] ? '<br>' : '' ) . '• ' . esc_html( $m[1] );
			continue;
		}
		if ( preg_match( '/^([^:]{2,40}):\s*(.*)$/u', $l, $m ) ) {
			$nhan = trim( $m[1] );
			if ( preg_match( '/^(Vé bay|Vé máy bay|Vé tàu)/iu', $nhan ) ) {
				$nhan = 'Vé tàu / bay';
			} elseif ( preg_match( '/^(Phân bổ lưu trú|Lưu trú|Khách sạn)/iu', $nhan ) ) {
				$nhan = 'Khách sạn';
			} elseif ( preg_match( '/^(Mã yêu cầu|Họ tên|Điện thoại)/iu', $nhan ) ) {
				continue;
			}
			$dong[] = array( $nhan, esc_html( trim( $m[2] ) ) );
			$truoc  = count( $dong ) - 1;
			continue;
		}
		if ( $truoc >= 0 && '' === $dong[ $truoc ][1] ) { // «Nhãn:» một dòng, giá trị ở dòng sau
			$dong[ $truoc ][1] = esc_html( $l );
			continue;
		}
		$dong[] = array( 'Thông tin', esc_html( $l ) );
		$truoc  = count( $dong ) - 1;
	}
	// Tour trọn gói / combo: luôn có dòng «Vé tàu / bay» và «Khách sạn» (khách chưa chọn → «Chưa chọn»)
	if ( preg_match( '/Tour trọn gói|Combo/iu', $nhom ) ) {
		$co = array_column( $dong, 0 );
		foreach ( array( 'Vé tàu / bay', 'Khách sạn' ) as $nhan ) {
			if ( ! in_array( $nhan, $co, true ) ) {
				$dong[] = array( $nhan, 'Chưa chọn' );
			}
		}
	}
	foreach ( array( 'loai-doan' => 'Loại đoàn', 'so-khach' => 'Số khách', 'ngay-du-kien' => 'Ngày dự kiến' ) as $k => $nhan ) {
		$v = $g( $k );
		if ( '' !== $v && ! preg_match( '/chọn loại đoàn/iu', $v ) ) {
			$dong[] = array( $nhan, esc_html( $v ) );
		}
	}
	$dong[] = array( 'Họ tên', esc_html( $g( 'ho-ten' ) ) );
	if ( is_email( $g( 'email-kh' ) ) ) {
		$dong[] = array( 'Email', '<a href="mailto:' . esc_attr( $g( 'email-kh' ) ) . '" style="color:#31827b">' . esc_html( $g( 'email-kh' ) ) . '</a>' );
	}
	$dong[] = array( 'Số điện thoại', esc_html( $g( 'dien-thoai' ) ) );
	$url  = $trang ?: (string) $sub->get_meta( 'url' );
	$link = $url ? array( 'Mở trang khách gửi yêu cầu' => $url ) : array();
	return rooty_mail_the( 'Đặt chỗ' === $loai ? 'Đặt chỗ' : 'Tư vấn', 'Yêu cầu ' . mb_strtolower( $loai ) . ' từ', $dong, '' !== $loi ? $loi : '(Không có)', $link, is_email( $g( 'email-kh' ) ) );
}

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
		$ma           = $sub ? trim( (string) $sub->get_posted_data( 'ma-yeu-cau' ) ) : '';
		$c['subject'] = '[Rootytrip.com] ' . $loai . ( '' !== $ma ? ' ' . $ma : '' ) . ' – ' . implode( ' – ', array_filter( array( mb_substr( $ten, 0, 90 ), $ho, $sdt ) ) );
		if ( $sub ) { // khung mail HTML (form #83196 bật «Use HTML content type»)
			$c['body'] = rooty_mail_83196( $sub, $loai );
			$em        = trim( (string) $sub->get_posted_data( 'email-kh' ) );
			if ( is_email( $em ) ) {
				$c['additional_headers'] = trim( $c['additional_headers'] . "\nReply-To: " . $em );
			}
		}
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

/* ---------- Mã yêu cầu + email khách cho form ẩn #83196 (chị Hân 30/12/2026) ----------
 * Mã: TV-yymmdd-XXXX (tư vấn) / DC-yymmdd-XXXX (đặt chỗ) — tạo lúc khách gửi, ghi vào dữ liệu gửi (ô «ma-yeu-cau» + dòng đầu nội dung)
 * để mail, tiêu đề và Google Sheet (nếu form có nối) cùng một mã; tìm lại yêu cầu bằng mã này trong hộp thư sales@.
 * Email: ô «Email (không bắt buộc)» tự chèn dưới ô số điện thoại của các form trang mới (script bên dưới) → ô «email-kh». */
add_filter( 'wpcf7_posted_data', function ( $d ) {
	if ( 83196 !== (int) ( $_POST['_wpcf7'] ?? 0 ) || ! is_array( $d ) ) {
		return $d;
	}
	$nd   = (string) ( $d['noi-dung'] ?? '' );
	$dau  = trim( strtok( $nd . "\n", "\n" ) );
	$tv   = preg_match( '/tư vấn|báo giá tour đoàn/iu', $dau ) || '' === $dau;
	$chu  = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$ngau = '';
	for ( $i = 0; $i < 4; $i++ ) {
		$ngau .= $chu[ wp_rand( 0, strlen( $chu ) - 1 ) ];
	}
	$d['ma-yeu-cau'] = ( $tv ? 'TV' : 'DC' ) . '-' . wp_date( 'ymd' ) . '-' . $ngau;
	$d['noi-dung']   = $nd . "\nMã yêu cầu: " . $d['ma-yeu-cau'];
	return $d;
} );
add_action( 'wp_footer', function () {
	?>
<script>
/* Ô «Email (không bắt buộc)» dưới ô số điện thoại của form trang mới; khi gửi form ẩn #83196 kèm email vào ô email-kh */
(function () {
	var cf = document.querySelector('.wpcf7 form input[name="_wpcf7"][value="83196"]');
	if (!cf) return;
	var emailKh = '';
	var chen = function () {
		[].forEach.call(document.querySelectorAll('input[type="tel"]'), function (tel) {
			if (tel.closest('.wpcf7') || tel.dataset.rtEmail) return;
			var o = tel.parentElement;
			if (!o || o.querySelectorAll('input, select, textarea').length !== 1) return;
			tel.dataset.rtEmail = '1';
			var moi = o.cloneNode(true), inp = moi.querySelector('input');
			inp.type = 'email'; inp.value = ''; inp.removeAttribute('required'); inp.removeAttribute('pattern'); inp.removeAttribute('name');
			inp.setAttribute('autocomplete', 'email'); inp.placeholder = 'email@gmail.com';
			inp.id = (tel.id || 'rt-tel') + '-email'; inp.removeAttribute('data-rt-email');
			var lb = moi.querySelector('label');
			if (lb) { lb.textContent = 'Email (không bắt buộc)'; lb.setAttribute('for', inp.id); }
			inp.addEventListener('input', function () { emailKh = inp.value.trim(); });
			o.insertAdjacentElement('afterend', moi);
		});
	};
	chen();
	var hen; // popup / form vẽ sau: quét lại (gom 300 ms)
	new MutationObserver(function () { clearTimeout(hen); hen = setTimeout(chen, 300); }).observe(document.body, { childList: true, subtree: true });
	document.addEventListener('wpcf7beforesubmit', function (e) {
		var f = e.detail && e.detail.formData;
		if (f && String(f.get('_wpcf7')) === '83196' && /@/.test(emailKh)) f.set('email-kh', emailKh);
	});
})();
</script>
	<?php
}, 99 );
