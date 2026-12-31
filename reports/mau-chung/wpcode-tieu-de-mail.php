<?php
/**
 * Rooty · Mail tư vấn / đặt chỗ / booking theo 8 mẫu chị Hân duyệt 30/12/2026 (reports/mau-chung/mau-mail-duyet.html).
 * - Khung chung: nền kem, thẻ trắng, dòng đầu slogan «Your Trip. Our Passion | DMC Phu Quoc», chân hotline / địa chỉ.
 * - Form CF7 #83196 (form ẩn các trang giao diện mới): tiêu đề «[Rootytrip.com] Tư vấn / Đặt chỗ <mã> – …», mail sales (mẫu 4),
 *   mail tự động cho khách khi khách nhập email (mẫu 2).
 * - Form CF7 kiểu cũ: «Đặt dịch vụ» / «Đặt khách sạn» = Đặt chỗ (khung mẫu 4) · «Liên hệ» = Tư vấn (chỉ đổi tiêu đề).
 * - Mail WooCommerce: Đơn hàng mới gửi sales (mẫu 3 / 6 / 7), mail khách tạm giữ / đang xử lý / hoàn thành của đơn tiếng Việt
 *   (mẫu 1 / 5 / 8). Đơn ngôn ngữ khác giữ mail cũ. Mã booking = DH<số đơn> (trùng nội dung chuyển khoản «Rootytrip DH…»).
 * WPCode: PHP Snippet · Run Everywhere.
 */

/* ---------- Khung mail chung ---------- */
/** Dòng đầu thư: slogan + dòng tiếng Việt (chị Hân 31/12/2026). */
function rooty_dau_thu() {
	return 'YOUR TRIP. OUR PASSION <span style="color:#cbd5e1;font-weight:400">|</span> DMC PHU QUOC'
		. '<div style="margin-top:4px;font-size:13px;font-weight:600;color:#475569;letter-spacing:0">Dẫn Đầu Du Lịch Phú Quốc - Trải Nghiệm Đẳng Cấp!</div>';
}
function rooty_the( $goc, $than, $chan = 'sales' ) {
	$h  = '<div style="background:#f6f4ee;padding:28px 12px;font-family:Arial,Helvetica,sans-serif;color:#1f2937"><div style="max-width:600px;margin:0 auto">';
	$h .= '<div style="background:#fff;border-radius:14px;padding:22px 28px 26px">';
	$h .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;border-bottom:1px solid #e5e7eb"><tr>'
		. '<td style="padding:0 0 12px;font-size:15px;font-weight:700;color:#31827b;letter-spacing:.2px">' . rooty_dau_thu() . '</td>'
		. '<td align="right" style="padding:0 0 12px;font-size:13px;color:#64748b">' . esc_html( $goc ) . '</td></tr></table>';
	$h .= $than . '</div>';
	$h .= 'khach' === $chan
		? '<p style="margin:14px 0 0;font-size:12.5px;line-height:1.6;color:#475569">Cần hỗ trợ: Hotline / Zalo / WhatsApp 088.606.8886 · <a href="mailto:cskh@rootytrip.com" style="color:#31827b">cskh@rootytrip.com</a><br>Rooty Trip · 191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang</p>'
		: '<p style="margin:14px 0 0;font-size:12.5px;line-height:1.6;color:#475569">Rooty Trip · Hotline 088.606.8886 · Zalo 088.606.8886 · <a href="mailto:sales@rootytrip.com" style="color:#31827b">sales@rootytrip.com</a><br>191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang</p>';
	return $h . '</div></div>';
}
/** Một dòng «Nhãn: giá trị đậm»; giá trị nhiều dòng (• Đêm 1 …) xuống hàng dưới nhãn. $gt là HTML đã escape. */
function rooty_the_dong( $nhan, $gt, $phu = '' ) {
	$xuong = false !== strpos( $gt, '<br>' );
	return '<p style="margin:0 0 9px;font-size:15px;line-height:1.55"><span style="color:#64748b">' . esc_html( $nhan ) . ':</span>'
		. ( $xuong ? '<br><b style="display:inline-block;margin-top:4px">' : ' <b>' ) . $gt . '</b>' . ( '' !== $phu ? ' ' . $phu : '' ) . '</p>';
}
function rooty_the_muc( $chu ) {
	return '<h2 style="margin:20px 0 10px;font-size:13px;letter-spacing:.06em;color:#31827b">' . esc_html( $chu ) . '</h2>';
}
function rooty_the_hop( $mau, $chu ) {
	$m = array(
		'vang' => 'background:#fff7e0;border:1px solid #e0a100;color:#7a5600',
		'xanh' => 'background:#e8f7ef;border:1px solid #1f9d55;color:#14633a',
		'do'   => 'background:#fdecec;border:1px solid #dc143c;color:#8a0f26',
	);
	return '<div style="margin:0 0 18px;padding:12px 14px;border-radius:10px;' . $m[ $mau ] . ';font-weight:700;font-size:14.5px;line-height:1.5">' . esc_html( $chu ) . '</div>';
}
function rooty_the_nut( $chu, $url ) {
	return '<a href="' . esc_url( $url ) . '" style="display:inline-block;padding:9px 16px;border-radius:9px;background:#31827b;color:#fff;text-decoration:none;font-weight:700;font-size:14px">' . esc_html( $chu ) . '</a>';
}
function rooty_the_phu( $chu ) {
	return '<span style="font-size:12.5px;color:#64748b">' . esc_html( $chu ) . '</span>';
}
function rooty_vnd( $n ) {
	$n = (float) $n;
	return ( $n < 0 ? '−' : '' ) . number_format( abs( $n ), 0, ',', '.' ) . 'đ';
}
/** Thứ trong tuần tiếng Việt cho ngày d/m/Y (tính lại, không tin chữ «Thứ …» trang gửi lên). */
function rooty_thu( $d, $m, $y ) {
	$t = array( 'Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy' );
	$ts = gmmktime( 0, 0, 0, (int) $m, (int) $d, (int) $y );
	return $t[ (int) gmdate( 'w', $ts ) ] . ' ' . gmdate( 'd/m/Y', $ts );
}
function rooty_ngay_thu( $s ) {
	return preg_replace_callback(
		'#(?:(?:Thứ\s*(?:[2-7]|Hai|Ba|Tư|Năm|Sáu|Bảy)|Chủ nhật|CN)\s*,?\s*)?\b(\d{1,2})/(\d{1,2})/(\d{4})\b(?:\s*\((?:Thứ[^)]*|CN|Chủ nhật)\))?#iu',
		function ( $m ) {
			return checkdate( (int) $m[2], (int) $m[1], (int) $m[3] ) ? rooty_thu( $m[1], $m[2], $m[3] ) : $m[0];
		},
		$s
	);
}

/* Khung mail cũ (mail form #83196 trước đây, mail «Khách báo đã chuyển khoản» của snippet #89528): giữ tên hàm, dùng khung mới. */
function rooty_mail_the( $goc, $tieu, $dong, $loi = '', $link = array(), $tra_loi = false ) {
	$h = '<h1 style="margin:0 0 18px;font-size:22px;line-height:1.35;color:#111827">' . esc_html( $tieu ) . ' <a href="https://rootytrip.com" style="color:#31827b">rootytrip.com</a></h1>';
	foreach ( $dong as $d ) {
		$h .= rooty_the_dong( $d[0], $d[1] );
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
	return rooty_the( $goc, $h );
}

/* ---------- Form ẩn #83196 ---------- */
/** Tách ô nội dung thành các dòng dịch vụ: [ nhóm, tên, dòng [[nhãn, giá trị HTML]], lời nhắn, link trang ]. */
function rooty_mail_83196_dl( $sub ) {
	$g    = function ( $n ) use ( $sub ) {
		$v = $sub->get_posted_data( $n );
		return trim( is_array( $v ) ? implode( ', ', array_filter( array_map( 'strval', $v ) ) ) : (string) $v );
	};
	$nd   = preg_split( '/\r?\n/', $g( 'noi-dung' ) );
	$dau  = trim( (string) array_shift( $nd ) );
	$ten  = preg_replace( '/^\[[^\]]*\]\s*(Tư vấn|Giữ chỗ)?\s*[–-]?\s*/u', '', $dau );
	$nhom = preg_match( '/^\[([^\]]+)\]/u', $dau, $m ) ? $m[1] : '';
	$dong = array();
	$co   = array(); // nhãn đã có → bỏ dòng lặp
	$them = function ( $nhan, $gt ) use ( &$dong, &$co ) {
		if ( isset( $co[ $nhan ] ) ) {
			return -1;
		}
		$co[ $nhan ] = true;
		$dong[]      = array( $nhan, $gt );
		return count( $dong ) - 1;
	};
	if ( '' !== $g( 'ma-yeu-cau' ) ) {
		$them( 'Mã yêu cầu', esc_html( $g( 'ma-yeu-cau' ) ) );
	}
	if ( '' !== $ten ) {
		$them( '' !== $nhom ? $nhom : 'Yêu cầu', esc_html( $ten ) );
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
		if ( preg_match( '/^Ghi chú của khách\s*:\s*(.*)$/iu', $l, $m ) ) {
			$loi = $m[1];
			continue;
		}
		if ( preg_match( '/^[•·\-–]\s*(.+)$/u', $l, $m ) ) {
			if ( $truoc >= 0 ) {
				$dong[ $truoc ][1] .= ( '' !== $dong[ $truoc ][1] ? '<br>' : '' ) . '• ' . esc_html( rooty_ngay_thu( $m[1] ) );
			}
			continue;
		}
		if ( preg_match( '/^([^:]{2,40}):\s*(.*)$/u', $l, $m ) ) {
			$nhan = trim( $m[1] );
			if ( preg_match( '/^(Mã yêu cầu|Họ tên|Điện thoại)/iu', $nhan ) || ( '' !== $ten && preg_match( '/^Chương trình$/iu', $nhan ) ) ) {
				$truoc = -1;
				continue; // đã có ở dòng khác
			}
			if ( preg_match( '/^(Vé bay|Vé máy bay|Vé tàu)/iu', $nhan ) ) {
				$nhan = 'Vé tàu / bay';
			} elseif ( preg_match( '/^(Phân bổ lưu trú|Lưu trú|Khách sạn)/iu', $nhan ) ) {
				$nhan = 'Khách sạn';
			} elseif ( preg_match( '/^Tổng/iu', $nhan ) ) {
				$nhan = 'Tổng dự kiến';
			} elseif ( preg_match( '/^Số (lượng )?khách/iu', $nhan ) ) {
				$nhan = 'Số khách';
			}
			$truoc = $them( $nhan, esc_html( rooty_ngay_thu( trim( $m[2] ) ) ) );
			continue;
		}
		if ( $truoc >= 0 && '' === $dong[ $truoc ][1] ) { // «Nhãn:» một dòng, giá trị ở dòng sau
			$dong[ $truoc ][1] = esc_html( rooty_ngay_thu( $l ) );
			continue;
		}
		$truoc = -1;
		$dong[] = array( 'Thông tin', esc_html( $l ) );
	}
	// Tour trọn gói / combo: luôn có dòng «Vé tàu / bay» và «Khách sạn» (khách chưa chọn → «Chưa chọn»)
	if ( preg_match( '/Tour trọn gói|Combo/iu', $nhom ) ) {
		foreach ( array( 'Vé tàu / bay', 'Khách sạn' ) as $nhan ) {
			$them( $nhan, 'Chưa chọn' );
		}
	}
	foreach ( array( 'loai-doan' => 'Loại đoàn', 'so-khach' => 'Số khách', 'ngay-du-kien' => 'Ngày dự kiến' ) as $k => $nhan ) {
		$v = $g( $k );
		if ( '' !== $v && ! preg_match( '/chọn loại đoàn|^array$/iu', $v ) ) {
			$them( $nhan, esc_html( rooty_ngay_thu( $v ) ) );
		}
	}
	return array(
		'g'    => $g,
		'dong' => $dong,
		'loi'  => $loi,
		'url'  => $trang ?: (string) $sub->get_meta( 'url' ),
	);
}

/** Mail gửi sales (mẫu 4). */
function rooty_mail_83196( $sub, $loai ) {
	$x    = rooty_mail_83196_dl( $sub );
	$g    = $x['g'];
	$dong = array();
	foreach ( $x['dong'] as $d ) {
		$dong[] = 'Tổng dự kiến' === $d[0] ? array( 'Tổng dự kiến trên web', '<span style="color:#DC143C">' . $d[1] . '</span>' ) : $d;
	}
	$dong[] = array( 'Họ tên', esc_html( $g( 'ho-ten' ) ) );
	if ( is_email( $g( 'email-kh' ) ) ) {
		$dong[] = array( 'Email', '<a href="mailto:' . esc_attr( $g( 'email-kh' ) ) . '" style="color:#31827b">' . esc_html( $g( 'email-kh' ) ) . '</a>' );
	}
	$dong[] = array( 'Số điện thoại', esc_html( $g( 'dien-thoai' ) ) );
	$link   = $x['url'] ? array( 'Mở trang khách gửi yêu cầu' => $x['url'] ) : array();
	return rooty_mail_the( 'Đặt chỗ' === $loai ? 'Đặt chỗ' : 'Tư vấn', 'Yêu cầu ' . mb_strtolower( $loai ) . ' từ', $dong, '' !== $x['loi'] ? $x['loi'] : '(Không có)', $link, is_email( $g( 'email-kh' ) ) );
}

function rooty_mail_83196_loai( $sub ) {
	$dau = trim( strtok( (string) $sub->get_posted_data( 'noi-dung' ) . "\n", "\n" ) );
	return preg_match( '/tư vấn|báo giá tour đoàn/iu', $dau ) ? 'Tư vấn' : ( '' !== $dau ? 'Đặt chỗ' : 'Tư vấn' );
}

/** Mail tự động cho khách khi khách có nhập email (mẫu 2) — gửi sau khi mail sales đã gửi được. */
add_action( 'wpcf7_mail_sent', function ( $form ) {
	if ( 83196 !== (int) $form->id() || ! class_exists( 'WPCF7_Submission' ) ) {
		return;
	}
	$sub = WPCF7_Submission::get_instance();
	$em  = $sub ? trim( (string) $sub->get_posted_data( 'email-kh' ) ) : '';
	if ( ! is_email( $em ) ) {
		return;
	}
	$loai = mb_strtolower( rooty_mail_83196_loai( $sub ) );
	$x    = rooty_mail_83196_dl( $sub );
	$g    = $x['g'];
	$ma   = $g( 'ma-yeu-cau' );
	$h    = '<h1 style="margin:0 0 6px;font-size:22px;line-height:1.35;color:#111827">Rooty Trip đã nhận yêu cầu ' . esc_html( $loai ) . ' của anh/chị</h1>';
	$h   .= '<p style="margin:0 0 16px;font-size:14.5px;line-height:1.6;color:#475569">Cảm ơn anh/chị ' . esc_html( $g( 'ho-ten' ) ) . '. Nhân viên Rooty Trip sẽ gọi / nhắn Zalo số ' . esc_html( $g( 'dien-thoai' ) ) . ' để kiểm tra chỗ, báo giá và xác nhận.</p>';
	$h   .= rooty_the_hop( 'vang', 'Đây chưa phải xác nhận đặt chỗ — chỗ chỉ được giữ khi Rooty Trip đã xác nhận.' );
	foreach ( $x['dong'] as $d ) {
		if ( 'Thông tin' === $d[0] ) {
			continue;
		}
		if ( 'Tổng dự kiến' === $d[0] ) {
			$h .= rooty_the_dong( $d[0], '<span style="color:#DC143C">' . $d[1] . '</span>', rooty_the_phu( '(giá cuối Rooty Trip báo lại)' ) );
		} elseif ( 'Số khách' === $d[0] ) {
			$h .= rooty_the_dong( $d[0], mb_strtolower( preg_replace( '/\s*·\s*0 [^·]+/u', '', $d[1] ) ) );
		} else {
			$h .= rooty_the_dong( $d[0], $d[1] );
		}
	}
	$h   .= '<p style="margin:18px 0 0;font-size:14.5px;line-height:1.6">Cần đổi thông tin? Trả lời email này hoặc gọi 088.606.8886.</p>';
	$mail = $form->prop( 'mail' );
	$tu   = is_array( $mail ) && ! empty( $mail['sender'] ) ? wpcf7_mail_replace_tags( $mail['sender'] ) : '';
	$dau  = array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: sales@rootytrip.com' );
	if ( '' !== $tu ) {
		$dau[] = 'From: ' . $tu;
	}
	wp_mail( $em, 'Rooty Trip đã nhận yêu cầu ' . $loai . ( '' !== $ma ? ' ' . $ma : '' ), rooty_the( 'Đã nhận yêu cầu', $h, 'khach' ), $dau );
} );

/** Form «Đặt dịch vụ» / «Đặt khách sạn» kiểu cũ: các dòng «Nhãn: giá trị» của mail → khung mẫu 4. */
function rooty_mail_cu( $body ) {
	$t = (string) $body;
	if ( false !== strpos( $t, '<' ) ) {
		$t = html_entity_decode( wp_strip_all_tags( preg_replace( '#<br\s*/?>|</p>|</div>|</tr>|</li>#i', "\n", $t ) ), ENT_QUOTES, 'UTF-8' );
	}
	$dong = array(); $truoc = -1; $loi = '';
	foreach ( preg_split( '/\r?\n/', $t ) as $l ) {
		$l = trim( $l );
		if ( '' === $l || preg_match( '/^-{2,}$|^(This e-mail|Email này được gửi)/iu', $l ) ) {
			continue;
		}
		if ( preg_match( '/^([^:]{2,40}):\s*(.*)$/u', $l, $m ) && ! preg_match( '#^https?$#i', trim( $m[1] ) ) ) {
			$dong[] = array( trim( $m[1] ), esc_html( rooty_ngay_thu( trim( $m[2] ) ) ) );
			$truoc  = count( $dong ) - 1;
			continue;
		}
		if ( $truoc >= 0 ) {
			$dong[ $truoc ][1] .= ( '' !== $dong[ $truoc ][1] ? '<br>' : '' ) . esc_html( rooty_ngay_thu( $l ) );
		} else {
			$loi .= ( '' !== $loi ? "\n" : '' ) . $l;
		}
	}
	return rooty_mail_the( 'Đặt chỗ', 'Yêu cầu đặt chỗ từ', $dong, $loi, array(), true );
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
		$loai = $sub ? rooty_mail_83196_loai( $sub ) : 'Tư vấn';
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
		// Chỉ đổi tiêu đề: form #66867 là bước gửi tự động của trang tour trong ngày — đổi khung mail làm form không gửi được (30/12/2026)
	} elseif ( in_array( $id, $tu_van, true ) ) {
		$c['subject'] = '[Rootytrip.com] Tư vấn – ' . $cu;
	}
	return $c;
}, 10, 3 );

/* ---------- Mail booking WooCommerce ---------- */
function rooty_mail_tt( $order ) {
	$pm = trim( (string) $order->get_payment_method_title() );
	if ( $order->is_paid() ) {
		return 'ĐÃ THANH TOÁN' . ( 'onepay' === $order->get_payment_method() ? ' (OnePay)' : ( '' !== $pm ? ' (' . $pm . ')' : '' ) );
	}
	return 'CHƯA THANH TOÁN' . ( '' !== $pm ? ' (' . $pm . ')' : '' );
}
add_filter( 'woocommerce_email_subject_new_order', function ( $s, $order ) {
	if ( ! $order instanceof WC_Order ) {
		return $s;
	}
	$n = $order->get_order_number();
	return str_replace( '#' . $n, 'DH' . $n, $s ) . ' – ' . rooty_mail_tt( $order );
}, 20, 2 );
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

/* Mã giao dịch OnePay: cổng OnePay không lưu vào đơn → ghi lại vpc_TransactionNo lúc OnePay trả kết quả (trước khi đơn chuyển
 * đã thanh toán và mail được gửi). Chỉ để hiện trong mail cho sales tra tiền về; đơn đã thanh toán thì không ghi đè. */
add_action( 'init', function () {
	if ( empty( $_REQUEST['vpc_OrderInfo'] ) || empty( $_REQUEST['vpc_TransactionNo'] ) || '0' !== (string) ( $_REQUEST['vpc_TxnResponseCode'] ?? '' ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$o = wc_get_order( absint( $_REQUEST['vpc_OrderInfo'] ) );
	if ( $o && 'onepay' === $o->get_payment_method() && ! $o->is_paid() ) {
		$o->update_meta_data( '_rooty_onepay_txn', substr( preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( (string) $_REQUEST['vpc_TransactionNo'] ) ), 0, 30 ) );
		$o->save_meta_data();
	}
}, 1 );
function rooty_don_op_ma( $o ) {
	$t = (string) $o->get_meta( '_rooty_onepay_txn' );
	return ( '' !== $t ? esc_html( $t ) . ' · ' : '' ) . 'Order Info ' . (int) $o->get_id();
}

function rooty_don_loai( $pid ) {
	foreach ( array( 59 => 'Vé', 56 => 'Combo', 54 => 'Tour trọn gói' ) as $cat => $ten ) {
		if ( $pid && has_term( $cat, 'product_cat', $pid ) ) {
			return $ten;
		}
	}
	return 'Tour';
}
/** Số khách của một dòng đơn: [[«Người lớn», số, giá], …] từ m-qty-* / m-price-* (theme), không có thì số lượng × đơn giá. */
function rooty_don_khach( $it ) {
	$nhan = array( 'people' => 'Người lớn', 'adult' => 'Người lớn', 'child' => 'Trẻ em', 'children' => 'Trẻ em', 'baby' => 'Em bé', 'infant' => 'Em bé' );
	$ds   = array();
	foreach ( $it->get_meta_data() as $md ) {
		if ( preg_match( '/^m-qty-(.+)$/', $md->key, $m ) && (int) $md->value > 0 ) {
			$gia  = (float) preg_replace( '/\D/', '', (string) $it->get_meta( 'm-price-' . $m[1] ) );
			$ds[] = array( $nhan[ $m[1] ] ?? ucfirst( $m[1] ), (int) $md->value, $gia );
		}
	}
	if ( ! $ds ) {
		$sl   = max( 1, (int) $it->get_quantity() );
		$ds[] = array( 'Số lượng', $sl, (float) $it->get_subtotal() / $sl );
	}
	return $ds;
}
function rooty_don_ngay( $it ) {
	$v = trim( (string) $it->get_meta( 'm-start-date' ) );
	if ( preg_match( '#^(\d{4})[/-](\d{1,2})[/-](\d{1,2})#', $v, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
		return rooty_thu( $m[3], $m[2], $m[1] );
	}
	return rooty_ngay_thu( $v );
}
function rooty_don_phi_ten( $ten ) {
	return preg_match( '/3\s*%\s*service fee/i', $ten ) ? 'Phí thanh toán OnePay (3%)' : $ten;
}
/** Khối dịch vụ: tên (link trang sản phẩm), gói, ngày khởi hành, điểm đón. */
function rooty_don_dv( $o, $kh ) {
	$h = '';
	foreach ( $o->get_items() as $it ) {
		$pid = $it->get_product_id();
		$url = $pid ? get_permalink( $pid ) : '';
		$ten = esc_html( $it->get_name() );
		$h  .= rooty_the_dong( rooty_don_loai( $pid ), $url ? '<a href="' . esc_url( $url ) . '" style="color:#31827b">' . $ten . '</a>' : $ten );
		if ( '' !== ( $v = trim( (string) $it->get_meta( 'm-type-combo' ) ) ) ) {
			$h .= rooty_the_dong( 'Gói', esc_html( $v ) );
		}
		if ( '' !== ( $v = rooty_don_ngay( $it ) ) ) {
			$h .= rooty_the_dong( 'Vé' === rooty_don_loai( $pid ) ? 'Ngày sử dụng' : 'Ngày khởi hành', esc_html( $v ), $kh || ! $o->get_date_created() ? '' : '<span style="color:#64748b">(đặt ngày ' . esc_html( $o->get_date_created()->date_i18n( 'd/m/Y' ) ) . ')</span>' );
		}
		if ( '' !== ( $v = trim( (string) $it->get_meta( 'm-pick-up-point' ) ) ) ) {
			$h .= rooty_the_dong( 'Điểm đón', esc_html( $v ) );
		}
	}
	return $h;
}
function rooty_don_kh( $o ) {
	$ten = trim( $o->get_billing_first_name() . ' ' . $o->get_billing_last_name() );
	$em  = $o->get_billing_email();
	return '<b>' . esc_html( $ten ) . '</b> · <b>' . esc_html( $o->get_billing_phone() ) . '</b>'
		. ( $em ? ' · <a href="mailto:' . esc_attr( $em ) . '" style="color:#31827b">' . esc_html( $em ) . '</a>' : '' );
}
function rooty_don_kh_dong( $nhan, $o ) {
	return '<p style="margin:0 0 9px;font-size:15px;line-height:1.55"><span style="color:#64748b">' . esc_html( $nhan ) . ':</span> ' . rooty_don_kh( $o ) . '</p>';
}
function rooty_don_pm( $o ) {
	return 'onepay' === $o->get_payment_method() ? 'OnePay' : trim( (string) $o->get_payment_method_title() );
}

/** Mail khách (mẫu 1 chờ chuyển khoản · 5 đã trả OnePay · 8 chuyển khoản đã về). */
function rooty_don_mail_khach( $o ) {
	$n    = $o->get_order_number();
	$da   = $o->is_paid();
	$pm   = $o->get_payment_method();
	$tong = rooty_vnd( $o->get_total() );
	$ds   = array_values( $o->get_items() );
	$dau  = $ds ? rooty_don_loai( $ds[0]->get_product_id() ) : 'Tour';
	$viec = array( 'Vé' => 'đặt vé', 'Combo' => 'đặt combo' )[ $dau ] ?? 'đặt tour';
	$h    = '<h1 style="margin:0 0 6px;font-size:22px;line-height:1.35;color:#111827">Cảm ơn anh/chị ' . esc_html( trim( $o->get_billing_first_name() . ' ' . $o->get_billing_last_name() ) ) . ' đã ' . $viec . ' cùng Rooty Trip</h1>';
	$h   .= '<p style="margin:0 0 16px;font-size:14.5px;line-height:1.6;color:#475569">'
		. ( $da && 'bacs' === $pm ? 'Rooty Trip đã nhận được tiền chuyển khoản, booking của anh/chị đã được xác nhận.' : 'Rooty Trip đã nhận booking của anh/chị.' )
		. ' Vui lòng kiểm tra lại thông tin bên dưới.</p>';
	if ( $da ) {
		$h .= rooty_the_hop( 'xanh', 'onepay' === $pm ? 'Đã thanh toán qua OnePay — Rooty Trip đã nhận đủ ' . $tong . '.' : 'Đã thanh toán — Rooty Trip đã nhận đủ ' . $tong . ( 'bacs' === $pm ? ' chuyển khoản.' : '.' ) );
	} elseif ( 'bacs' === $pm ) {
		$h .= rooty_the_hop( 'vang', 'Chờ thanh toán — chỗ được giữ khi Rooty Trip nhận được tiền chuyển khoản.' );
	}
	$h .= rooty_the_dong( 'Mã booking', 'DH' . esc_html( $n ) );
	$h .= rooty_the_muc( 'DỊCH VỤ' ) . rooty_don_dv( $o, true );
	$h .= rooty_the_muc( 'KHÁCH HÀNG' ) . rooty_don_kh_dong( 'Người đặt', $o );
	$td = 'padding:6px 0';
	$h .= rooty_the_muc( 'THANH TOÁN' ) . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;border-collapse:collapse">';
	foreach ( $o->get_items() as $it ) {
		foreach ( rooty_don_khach( $it ) as $k ) {
			$h .= '<tr><td style="' . $td . ';color:#64748b">' . esc_html( $k[0] ) . '</td><td align="right" style="' . $td . '">' . $k[1] . ' × ' . rooty_vnd( $k[2] ) . '</td></tr>';
		}
		foreach ( $it->get_meta_data() as $md ) {
			if ( 0 === mb_strpos( $md->key, 'Ưu đãi' ) ) {
				$h .= '<tr><td style="' . $td . ';color:#64748b">' . esc_html( $md->key ) . '</td><td align="right" style="' . $td . '">' . esc_html( (string) $md->value ) . '</td></tr>';
			}
		}
	}
	foreach ( $o->get_fees() as $f ) {
		$h .= '<tr><td style="' . $td . ';color:#64748b">' . esc_html( rooty_don_phi_ten( $f->get_name() ) ) . '</td><td align="right" style="' . $td . '">' . rooty_vnd( $f->get_total() ) . '</td></tr>';
	}
	$h .= '<tr><td style="padding:8px 0;border-top:1px solid #e5e7eb;font-weight:700">Tổng cộng</td><td align="right" style="padding:8px 0;border-top:1px solid #e5e7eb;font-weight:800;color:#DC143C;font-size:17px">' . $tong . '</td></tr>';
	$h .= '<tr><td style="' . $td . ';color:#64748b">Phương thức</td><td align="right" style="' . $td . '">' . esc_html( 'onepay' === $pm ? 'OnePay (thẻ ATM / Visa / Master)' : $o->get_payment_method_title() ) . '</td></tr>';
	if ( $da && 'onepay' === $pm ) {
		$h .= '<tr><td style="' . $td . ';color:#64748b">Mã giao dịch OnePay</td><td align="right" style="' . $td . '"><b>' . rooty_don_op_ma( $o ) . '</b></td></tr>';
	} elseif ( $da && 'bacs' === $pm ) {
		$h .= '<tr><td style="' . $td . ';color:#64748b">Nội dung chuyển khoản</td><td align="right" style="' . $td . '"><b>Rootytrip DH' . esc_html( $n ) . '</b></td></tr>';
	}
	$h .= '</table>';
	if ( ! $da && 'bacs' === $pm ) {
		$tk = function_exists( 'rooty_qr_tk' ) ? rooty_qr_tk() : null;
		$h .= '<div style="margin:20px 0 0;padding:16px;border-radius:12px;background:#f3fbf9;border:1px solid #c9e1de">'
			. '<p style="margin:0 0 10px;font-weight:800;font-size:15.5px;color:#122226">Chuyển khoản để hoàn tất booking</p>'
			. '<p style="margin:0;font-size:14.5px;line-height:1.75">'
			. ( $tk ? 'Ngân hàng: <b>' . esc_html( $tk['nh'] ) . '</b><br>Chủ tài khoản: <b>' . esc_html( $tk['ten'] ) . '</b><br>Số tài khoản: <b>' . esc_html( $tk['so'] ) . '</b><br>' : '' )
			. 'Số tiền: <b style="color:#DC143C">' . $tong . '</b><br>Nội dung: <b>Rootytrip DH' . esc_html( $n ) . '</b></p>'
			. '<p style="margin:12px 0 0">' . rooty_the_nut( 'Mở mã QR & báo đã chuyển khoản', $o->get_checkout_order_received_url() ) . '</p>'
			. '<p style="margin:10px 0 0;font-size:12.5px;color:#475569">Vui lòng giữ đúng nội dung chuyển khoản để Rooty Trip đối chiếu. Rooty Trip gửi mail xác nhận khi nhận được tiền.</p></div>';
	}
	$h .= rooty_the_muc( 'TIẾP THEO' ) . '<p style="margin:0;font-size:14.5px;line-height:1.65">• Trước ngày đi, Rooty Trip gọi / nhắn Zalo để chốt giờ và điểm đón.<br>• Đổi ngày, hoàn / huỷ: theo <a href="https://rootytrip.com/chinh-sach-thanh-toan-hoan-huy/" style="color:#31827b">Chính sách thanh toán &amp; hoàn huỷ</a>.</p>';
	return rooty_the( 'Xác nhận booking', $h, 'khach' );
}

/** Mail sales (mẫu 3 chưa thanh toán · 6 đã trả OnePay · 7 chuyển khoản đã về). */
function rooty_don_mail_rooty( $o ) {
	$n    = $o->get_order_number();
	$da   = $o->is_paid();
	$pm   = $o->get_payment_method();
	$tong = rooty_vnd( $o->get_total() );
	$h    = '<h1 style="margin:0 0 14px;font-size:22px;line-height:1.35;color:#111827">Booking mới DH' . esc_html( $n ) . ' từ <a href="https://rootytrip.com" style="color:#31827b">rootytrip.com</a></h1>';
	if ( $da ) {
		$luc = $o->get_date_paid() ? $o->get_date_paid()->date_i18n( 'H:i d/m/Y' ) : '';
		$h  .= rooty_the_hop( 'xanh', 'ĐÃ THANH TOÁN ' . $tong . ' qua ' . rooty_don_pm( $o ) . ( '' !== $luc ? ( 'bacs' === $pm ? ' · xác nhận tiền về lúc ' : ' lúc ' ) . $luc : '' ) . '.' );
	} else {
		$h  .= rooty_the_hop( 'do', 'CHƯA THANH TOÁN – khách chọn ' . rooty_don_pm( $o ) . '.' . ( 'bacs' === $pm ? ' Kiểm tra tiền về (nội dung «Rootytrip DH' . $n . '») trước khi xác nhận dịch vụ.' : ' Kiểm tra trước khi xác nhận dịch vụ.' ) );
	}
	$h .= rooty_the_dong( 'Mã booking', 'DH' . esc_html( $n ) );
	$h .= rooty_don_dv( $o, false );
	$sk = array();
	foreach ( $o->get_items() as $it ) {
		foreach ( rooty_don_khach( $it ) as $k ) {
			$sk[] = $k[1] . ' ' . mb_strtolower( $k[0] ) . ' × ' . rooty_vnd( $k[2] );
		}
	}
	$h .= rooty_the_dong( 'Số khách', esc_html( implode( ' · ', $sk ) ) );
	$phi = array();
	foreach ( $o->get_fees() as $f ) {
		$phi[] = ( (float) $f->get_total() < 0 ? '− ' : '+ ' ) . rooty_vnd( abs( (float) $f->get_total() ) ) . ' ' . ( 'Phí thanh toán OnePay (3%)' === rooty_don_phi_ten( $f->get_name() ) ? 'phí OnePay 3%' : mb_strtolower( $f->get_name() ) );
	}
	$h .= rooty_the_dong( 'Tổng', '<span style="color:#DC143C">' . $tong . '</span></b> · <b>' . esc_html( rooty_don_pm( $o ) ), $phi ? rooty_the_phu( '(' . rooty_vnd( $o->get_subtotal() ) . ' ' . implode( ' ', $phi ) . ')' ) : '' );
	if ( $da && 'onepay' === $pm ) {
		$h .= rooty_the_dong( 'Mã giao dịch OnePay', rooty_don_op_ma( $o ), rooty_the_phu( '(tra tiền về trên trang quản trị OnePay)' ) );
	} elseif ( $da && 'bacs' === $pm ) {
		$h .= rooty_the_dong( 'Nội dung chuyển khoản', 'Rootytrip DH' . esc_html( $n ), rooty_the_phu( '(tra tiền về trên sao kê ngân hàng)' ) );
	}
	$h .= rooty_don_kh_dong( 'Khách', $o );
	$gc = trim( (string) ( $o->get_customer_note() ?: $o->get_meta( 'order_note' ) ) );
	if ( '' !== $gc && ! preg_match( '/^Khu vực đón/iu', $gc ) ) {
		$h .= rooty_the_dong( 'Ghi chú', nl2br( esc_html( $gc ) ) );
	}
	$h .= '<p style="margin:20px 0 0;font-size:15px">' . rooty_the_nut( 'Mở đơn trong quản trị', $o->get_edit_order_url() ) . '</p>';
	$h .= '<p style="margin:14px 0 0;font-size:12.5px;color:#475569">'
		. ( $da ? ( 'onepay' === $pm ? 'Đơn OnePay tự chuyển trạng thái khi thanh toán xong. ' : '' )
			: ( 'bacs' === $pm ? 'Đã nhận tiền: chuyển đơn sang «Đang xử lý» → web gửi lại mail «ĐÃ THANH TOÁN» cho sales và mail xác nhận cho khách. ' : '' ) )
		. 'Trả lời email này là gửi thẳng tới khách.</p>';
	return rooty_the( 'Booking', $h );
}

function rooty_don_vi( $o ) {
	$l = (string) $o->get_meta( 'wpml_language' );
	return '' === $l || 'vi' === $l;
}
/* Thay toàn bộ nội dung mail (sau khi WooCommerce dựng xong) bằng khung mới. */
add_filter( 'woocommerce_mail_callback_params', function ( $p, $email ) {
	if ( ! $email || ! isset( $email->object ) || ! $email->object instanceof WC_Order || 'text/html' !== $email->get_content_type() ) {
		return $p;
	}
	$o = $email->object;
	if ( 'new_order' === $email->id ) {
		$p[2] = rooty_don_mail_rooty( $o );
	} elseif ( in_array( $email->id, array( 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order' ), true ) && rooty_don_vi( $o ) ) {
		$p[2] = rooty_don_mail_khach( $o );
	}
	return $p;
}, 20, 2 );
foreach ( array( 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order' ) as $rooty_loai_mail ) {
	add_filter( 'woocommerce_email_subject_' . $rooty_loai_mail, function ( $s, $o ) {
		if ( ! $o instanceof WC_Order || ! rooty_don_vi( $o ) ) {
			return $s;
		}
		$ds  = array_values( $o->get_items() );
		$it  = $ds ? $ds[0] : null;
		$ten = $it ? trim( explode( ' – ', $it->get_name() )[0] ) : '';
		return 'Rooty Trip · Xác nhận booking DH' . $o->get_order_number() . ( '' !== $ten ? ' – ' . $ten : '' ) . ( $o->is_paid() ? ' (đã thanh toán)' : ' (chờ thanh toán)' );
	}, 20, 2 );
}

/* Xem trước mail booking của một đơn (chỉ người quản lý cửa hàng, không gửi gì): /wp-admin/?rooty_xem_mail=<số đơn>&kieu=khach|rooty */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_xem_mail'] ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	if ( 'cu' === $_GET['rooty_xem_mail'] ) { // thử khung form Đặt dịch vụ cũ + lỗi gần nhất
		echo esc_html( (string) get_option( 'rooty_mail_loi', 'Không có lỗi' ) ) . rooty_mail_cu( "Họ tên: Han Phu\nNgày khởi hành: 2027/01/02\nĐiểm đón: Dương Đông\nGhi chú: test" ); // phpcs:ignore
		exit;
	}
	$o = wc_get_order( absint( $_GET['rooty_xem_mail'] ) );
	if ( ! $o ) {
		wp_die( 'Không có đơn này.' );
	}
	echo 'khach' === ( $_GET['kieu'] ?? '' ) ? rooty_don_mail_khach( $o ) : rooty_don_mail_rooty( $o ); // phpcs:ignore
	exit;
} );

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

/* Các mail WooCommerce còn lại (đơn thất bại, huỷ, ngôn ngữ khác…) dùng khung của theme: ô logo (ảnh hỏng) + slogan canh phải trong ô hẹp,
 * chữ gãy dòng → thay cả khối đầu thư bằng dòng đầu thư chung (chị Hân 31/12/2026). */
add_filter( 'woocommerce_mail_callback_params', function ( $p ) {
	if ( isset( $p[2] ) && is_string( $p[2] ) && false !== strpos( $p[2], 'class="header"' ) ) {
		$dau  = '<div class="header" style="padding:0 0 12px;margin:0 0 16px;border-bottom:1px solid #e5e7eb;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:#31827b;letter-spacing:.2px;text-align:left">' . rooty_dau_thu() . '</div>';
		$p[2] = preg_replace( '#<div class="header"[^>]*>\s*<table.*?</table>\s*</div>#s', $dau, $p[2], 1 );
	}
	return $p;
}, 30 );

/* Slogan đầu thư WooCommerce của theme (woocommerce/emails/email-header.php: «We don’t sell PRODUCT, we sell EXPERIENCES»)
 * → «Your Trip. Our Passion | DMC Phu Quoc», cùng slogan các mail mới (chị Hân 30/12/2026). Đổi qua bộ dịch, không sửa file theme. */
add_filter( 'gettext_monamedia', function ( $t, $goc ) {
	return in_array( $goc, array( 'We don’t sell PRODUCT, we sell EXPERIENCES', "We don't sell PRODUCT, we sell EXPERIENCES" ), true ) ? 'Your Trip. Our Passion | DMC Phu Quoc' : $t;
}, 20, 2 );
