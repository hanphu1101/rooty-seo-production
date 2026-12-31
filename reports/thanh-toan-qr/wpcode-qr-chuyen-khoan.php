<?php
/**
 * Rooty · Mã QR chuyển khoản (VietQR) cho đơn chọn «Chuyển khoản ngân hàng» (chị Hân 30/12/2026).
 * - Trang «Đã nhận đơn» (thank-you) + trang xem đơn của khách: mã QR có sẵn số tiền đơn và nội dung «Rootytrip DH<số đơn>»,
 *   khách mở app ngân hàng quét là chuyển. Mã dựng ngay trên trình duyệt (thư viện qrcodejs, cdnjs) — không gửi dữ liệu ra dịch vụ ngoài.
 * - Mail gửi khách (đơn tạm giữ, chuyển khoản): dòng số tiền + nội dung chuyển khoản + link mở trang có mã QR.
 * - Số tài khoản / tên / ngân hàng ĐỌC từ WooCommerce › Cài đặt › Thanh toán › Chuyển khoản ngân hàng (tài khoản đầu tiên).
 *   Đổi tài khoản ở đó là mã QR đổi theo. Ngân hàng không có trong bảng mã BIN bên dưới → không hiện QR (vẫn hiện thông tin chuyển khoản của WooCommerce).
 * - Chỉ hiện mã, KHÔNG tự xác nhận tiền về: kế toán kiểm tiền, chuyển đơn sang «Đang xử lý» → web gửi mail «ĐÃ THANH TOÁN» (snippet #89527).
 * WPCode: PHP Snippet · Run Everywhere.
 */

/** Tài khoản nhận + mã BIN ngân hàng (chuẩn VietQR / NAPAS). */
function rooty_qr_tk() {
	$ds = (array) get_option( 'woocommerce_bacs_accounts', array() );
	$tk = $ds ? reset( $ds ) : array();
	$so = preg_replace( '/\D/', '', (string) ( $tk['account_number'] ?? '' ) );
	$nh = (string) ( $tk['bank_name'] ?? '' );
	$bin = array(
		'970436' => '/vietcombank|\bvcb\b|ngoại thương/iu',
		'970415' => '/vietinbank|công thương|\bctg\b/iu',
		'970418' => '/\bbidv\b|đầu tư và phát triển/iu',
		'970405' => '/agribank|nông nghiệp/iu',
		'970407' => '/techcombank|\btcb\b|kỹ thương/iu',
		'970422' => '/\bmb\b|mbbank|quân đội/iu',
		'970416' => '/\bacb\b|á châu/iu',
		'970432' => '/vpbank|việt nam thịnh vượng/iu',
		'970403' => '/sacombank|sài gòn thương tín/iu',
		'970423' => '/tpbank|tiên phong/iu',
	);
	foreach ( $bin as $ma => $re ) {
		if ( preg_match( $re, $nh ) ) {
			return '' !== $so ? array( 'bin' => $ma, 'so' => $so, 'ten' => (string) ( $tk['account_name'] ?? '' ), 'nh' => $nh ) : null;
		}
	}
	return null;
}

/** Nội dung chuyển khoản (không dấu, ≤ 25 ký tự). */
function rooty_qr_nd( $order ) {
	return 'Rootytrip DH' . $order->get_order_number();
}

/** Chuỗi VietQR (EMVCo) có số tiền + nội dung. */
function rooty_qr_chuoi( $order ) {
	$tk = rooty_qr_tk();
	if ( ! $tk || 'VND' !== $order->get_currency() || (int) round( (float) $order->get_total() ) <= 0 ) {
		return '';
	}
	$t   = function ( $id, $v ) { return $id . str_pad( (string) strlen( $v ), 2, '0', STR_PAD_LEFT ) . $v; };
	$nhan = $t( '00', 'A000000727' ) . $t( '01', $t( '00', $tk['bin'] ) . $t( '01', $tk['so'] ) ) . $t( '02', 'QRIBFTTA' );
	$s   = $t( '00', '01' ) . $t( '01', '12' ) . $t( '38', $nhan ) . $t( '53', '704' )
		. $t( '54', (string) (int) round( (float) $order->get_total() ) ) . $t( '58', 'VN' ) . $t( '62', $t( '08', rooty_qr_nd( $order ) ) ) . '6304';
	$crc = 0xFFFF; // CRC-16/CCITT-FALSE
	for ( $i = 0, $n = strlen( $s ); $i < $n; $i++ ) {
		$crc ^= ord( $s[ $i ] ) << 8;
		for ( $b = 0; $b < 8; $b++ ) {
			$crc = ( $crc & 0x8000 ) ? ( ( $crc << 1 ) ^ 0x1021 ) & 0xFFFF : ( $crc << 1 ) & 0xFFFF;
		}
	}
	return $s . strtoupper( str_pad( dechex( $crc ), 4, '0', STR_PAD_LEFT ) );
}

/** Khối mã QR trên trang của khách. */
function rooty_qr_khoi( $order ) {
	if ( ! $order instanceof WC_Order || 'bacs' !== $order->get_payment_method() || $order->is_paid() ) {
		return;
	}
	$qr = rooty_qr_chuoi( $order );
	if ( '' === $qr ) {
		return;
	}
	$tk   = rooty_qr_tk();
	$tien = number_format( (int) round( (float) $order->get_total() ), 0, ',', '.' ) . ' đ';
	?>
<section class="rt-vietqr">
	<h2>Quét mã QR để chuyển khoản</h2>
	<div class="rt-vietqr-in">
		<div id="rt-vietqr-ma" data-qr="<?php echo esc_attr( $qr ); ?>" aria-label="Mã QR chuyển khoản"></div>
		<ul>
			<li>Số tiền: <b><?php echo esc_html( $tien ); ?></b></li>
			<li>Nội dung chuyển khoản: <b><?php echo esc_html( rooty_qr_nd( $order ) ); ?></b></li>
			<li>Ngân hàng: <b><?php echo esc_html( $tk['nh'] ); ?></b></li>
			<?php if ( '' !== $tk['ten'] ) : ?><li>Chủ tài khoản: <b><?php echo esc_html( $tk['ten'] ); ?></b></li><?php endif; ?>
		</ul>
	</div>
	<div class="rt-vietqr-bao" data-don="<?php echo (int) $order->get_id(); ?>" data-key="<?php echo esc_attr( $order->get_order_key() ); ?>" data-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
		<input type="text" maxlength="200" placeholder="Ghi chú (không bắt buộc), vd: đã chuyển lúc 14:05 từ tài khoản Nguyễn Văn A">
		<button type="button">✅ Tôi đã chuyển khoản</button>
		<p class="rt-vietqr-kq" hidden></p>
	</div>
	<p class="rt-vietqr-ghi">Mở app ngân hàng → Quét QR. Đang xem trên điện thoại: chụp màn hình, rồi trong app chọn quét từ ảnh. Mã đã có sẵn số tiền và nội dung — vui lòng giữ nguyên nội dung để Rooty Trip đối chiếu. Rooty Trip xác nhận đơn sau khi nhận được tiền.</p>
</section>
<style>
.rt-vietqr{margin:24px 0;padding:18px;border:1px solid #c9e1de;border-radius:14px;background:#f3fbf9;font-family:'Be Vietnam Pro',system-ui,sans-serif}
.rt-vietqr h2{margin:0 0 12px;font-size:19px;color:#122226}
.rt-vietqr-in{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
#rt-vietqr-ma{background:#fff;padding:10px;border-radius:10px;border:1px solid #e3e9e6;line-height:0}
#rt-vietqr-ma img,#rt-vietqr-ma canvas{width:220px!important;height:220px!important}
.rt-vietqr ul{margin:0;padding:0;list-style:none;font-size:15px;line-height:1.9;color:#334155}
.rt-vietqr ul b{color:#122226}
.rt-vietqr-ghi{margin:12px 0 0;font-size:13px;line-height:1.6;color:#475569}
.rt-vietqr-bao{margin:14px 0 0;display:flex;gap:8px;flex-wrap:wrap}
.rt-vietqr-bao input{flex:1 1 260px;min-width:0;padding:10px 12px;border:1px solid #c9e1de;border-radius:10px;font:inherit;font-size:14px}
.rt-vietqr-bao button{padding:10px 18px;border:0;border-radius:10px;background:#31827b;color:#fff;font-weight:800;font-size:14px;cursor:pointer}
.rt-vietqr-bao button:disabled{opacity:.6;cursor:default}
.rt-vietqr-kq{flex-basis:100%;margin:4px 0 0;font-size:14px;font-weight:700;color:#14532d}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
	var el = document.getElementById('rt-vietqr-ma');
	if (!el || !window.QRCode) return;
	new QRCode(el, { text: el.getAttribute('data-qr'), width: 440, height: 440, correctLevel: QRCode.CorrectLevel.M });
})();
(function () {
	var b = document.querySelector('.rt-vietqr-bao');
	if (!b) return;
	var nut = b.querySelector('button'), kq = b.querySelector('.rt-vietqr-kq');
	nut.addEventListener('click', function () {
		nut.disabled = true;
		var f = new FormData();
		f.append('action', 'rooty_qr_bao'); f.append('don', b.dataset.don); f.append('key', b.dataset.key); f.append('ghi', b.querySelector('input').value);
		fetch(b.dataset.url, { method: 'POST', body: f, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
			kq.hidden = false; kq.textContent = (j && j.data) || 'Đã gửi.';
			if (!j || !j.success) nut.disabled = false;
		}).catch(function () { kq.hidden = false; kq.textContent = 'Chưa gửi được, vui lòng gọi 088.606.8886.'; nut.disabled = false; });
	});
})();
</script>
	<?php
}
add_action( 'woocommerce_thankyou_bacs', function ( $order_id ) {
	$o = wc_get_order( $order_id );
	if ( ! rooty_nd_dung( $o ) ) { // đơn tiếng Việt: mã QR nằm trong trang nhận đơn mới (bên dưới)
		rooty_qr_khoi( $o );
	}
}, 20 );
add_action( 'woocommerce_view_order', function ( $order_id ) {
	rooty_qr_khoi( wc_get_order( $order_id ) );
}, 5 );

/* Mail gửi khách (đơn chuyển khoản chưa trả): số tiền + nội dung chuyển khoản + link mở trang có mã QR */
add_action( 'woocommerce_email_before_order_table', function ( $order, $sent_to_admin, $plain, $email = null ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order || 'bacs' !== $order->get_payment_method() || $order->is_paid() || '' === rooty_qr_chuoi( $order ) ) {
		return;
	}
	$tien = number_format( (int) round( (float) $order->get_total() ), 0, ',', '.' ) . ' đ';
	$link = $order->get_checkout_order_received_url();
	if ( $plain ) {
		echo "\nChuyển khoản " . $tien . ' – nội dung: ' . rooty_qr_nd( $order ) . "\nMở mã QR chuyển khoản: " . $link . "\n\n";
		return;
	}
	echo '<div style="margin:0 0 16px;padding:12px 14px;border-radius:8px;background:#f3fbf9;border:1px solid #c9e1de;font-size:14px;line-height:1.6;color:#122226">'
		. 'Số tiền cần chuyển: <b>' . esc_html( $tien ) . '</b><br>Nội dung chuyển khoản: <b>' . esc_html( rooty_qr_nd( $order ) ) . '</b><br>'
		. '<a href="' . esc_url( $link ) . '" style="display:inline-block;margin-top:8px;padding:8px 14px;border-radius:8px;background:#31827b;color:#fff;text-decoration:none;font-weight:700">Mở mã QR chuyển khoản</a></div>';
}, 6, 4 );

/* Nút «Tôi đã chuyển khoản» dưới mã QR (chị Hân 30/12/2026): gửi mail báo về sales@rootytrip.com + ghi chú vào đơn.
 * Chỉ nhận khi đúng mã đơn + khóa đơn (order key), đơn chuyển khoản chưa thanh toán; mỗi đơn 1 lần / 10 phút. Không đổi trạng thái đơn. */
function rooty_qr_bao_ajax() {
	$id    = isset( $_POST['don'] ) ? (int) $_POST['don'] : 0;
	$key   = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$order = $id ? wc_get_order( $id ) : null;
	if ( ! $order || ! hash_equals( (string) $order->get_order_key(), $key ) || 'bacs' !== $order->get_payment_method() ) {
		wp_send_json_error( 'Không tìm thấy đơn. Vui lòng gọi 088.606.8886.' );
	}
	if ( $order->is_paid() ) {
		wp_send_json_success( 'Đơn đã được xác nhận thanh toán. Cảm ơn anh/chị!' );
	}
	if ( get_transient( 'rooty_qr_bao_' . $id ) ) {
		wp_send_json_success( 'Rooty Trip đã nhận thông báo. Nhân viên sẽ kiểm tra và xác nhận đơn sớm.' );
	}
	set_transient( 'rooty_qr_bao_' . $id, 1, 10 * MINUTE_IN_SECONDS );
	$ghi  = isset( $_POST['ghi'] ) ? sanitize_text_field( wp_unslash( $_POST['ghi'] ) ) : '';
	$ghi  = mb_substr( $ghi, 0, 200 );
	$tien = number_format( (int) round( (float) $order->get_total() ), 0, ',', '.' ) . ' đ';
	$ten  = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
	$sdt  = $order->get_billing_phone();
	$noi  = array(
		'KHÁCH BÁO ĐÃ CHUYỂN KHOẢN – cần kiểm tra tài khoản trước khi xác nhận',
		'',
		'Đơn: #' . $order->get_order_number(),
		'Số tiền: ' . $tien,
		'Nội dung chuyển khoản đúng: ' . rooty_qr_nd( $order ),
		'Khách: ' . $ten . ( $sdt ? ' – ' . $sdt : '' ),
		'Email khách: ' . $order->get_billing_email(),
		'Ghi chú của khách: ' . ( '' !== $ghi ? $ghi : '(không có)' ),
		'',
		'Đã nhận tiền: mở đơn, chuyển sang «Đang xử lý» → web gửi mail «ĐÃ THANH TOÁN».',
		'Mở đơn: ' . $order->get_edit_order_url(),
	);
	$tieu_mail = '[Rootytrip.com] Khách báo đã chuyển khoản – Booking #' . $order->get_order_number() . ' – ' . $tien;
	if ( function_exists( 'rooty_mail_the' ) ) { // khung mail HTML chung (snippet #89527)
		$em  = $order->get_billing_email();
		$hd  = array( 'Content-Type: text/html; charset=UTF-8' );
		if ( is_email( $em ) && 'billing@email.com' !== $em ) {
			$hd[] = 'Reply-To: ' . $em;
		}
		$dong = array(
			array( 'Đơn', '#' . esc_html( $order->get_order_number() ) ),
			array( 'Số tiền', esc_html( $tien ) ),
			array( 'Nội dung chuyển khoản đúng', esc_html( rooty_qr_nd( $order ) ) ),
			array( 'Khách', esc_html( $ten ) ),
			array( 'Số điện thoại', esc_html( $sdt ) ),
		);
		$noi_html = rooty_mail_the( 'Báo chuyển khoản', 'Khách báo đã chuyển khoản qua', $dong, '' !== $ghi ? $ghi : '(Không có)',
			array( 'Mở đơn trong quản trị' => $order->get_edit_order_url() ), count( $hd ) > 1 )
			. '<p style="font-family:Arial,sans-serif;font-size:13px;color:#8a0f26;text-align:center">Kiểm tra tiền về trước khi xác nhận. Đã nhận tiền: chuyển đơn sang «Đang xử lý» → web gửi mail «ĐÃ THANH TOÁN».</p>';
		wp_mail( 'sales@rootytrip.com', $tieu_mail, $noi_html, $hd );
	} else {
		wp_mail( 'sales@rootytrip.com', $tieu_mail, implode( "\n", $noi ) );
	}
	$order->add_order_note( 'Khách bấm «Tôi đã chuyển khoản» dưới mã QR' . ( '' !== $ghi ? ': ' . $ghi : '' ) . '. Đã gửi mail báo sales@rootytrip.com — cần kiểm tra tiền về.' );
	wp_send_json_success( 'Cảm ơn anh/chị! Rooty Trip đã nhận thông báo, nhân viên sẽ kiểm tra tiền về và xác nhận đơn qua điện thoại / Zalo.' );
}
add_action( 'wp_ajax_rooty_qr_bao', 'rooty_qr_bao_ajax' );
add_action( 'wp_ajax_nopriv_rooty_qr_bao', 'rooty_qr_bao_ajax' );

/* ---------- Trang thanh toán của đơn (order-pay) tự chọn cách thanh toán (chị Hân duyệt 30/12/2026) ----------
 * Khách đã chọn «Thẻ qua OnePay» / «Chuyển khoản ngân hàng» trong popup đặt tour (tour trong ngày, WPCode #88097 ghi cookie
 * «rtt_tt», giữ 10 phút, dùng một lần) → trang này chọn đúng cách và bấm thanh toán luôn: OnePay sang cổng thẻ, chuyển khoản sang trang mã QR.
 * Không có lựa chọn (vào thẳng trang, quá 10 phút) → giữ trang như cũ cho khách tự chọn. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_wc_endpoint_url' ) || ! is_wc_endpoint_url( 'order-pay' ) ) {
		return;
	}
	?>
<style>.rtt-tt-cho{position:fixed;inset:0;z-index:2147483647;background:rgba(255,255,255,.92);display:flex;align-items:center;justify-content:center;font:600 15px/1.5 'Be Vietnam Pro',system-ui,sans-serif;color:#0f172a;text-align:center}
.rtt-tt-cho span{display:block;width:34px;height:34px;margin:0 auto 12px;border:3px solid #cfe3e0;border-top-color:#31827b;border-radius:50%;animation:rtt-tt-xoay .8s linear infinite}
@keyframes rtt-tt-xoay{to{transform:rotate(360deg)}}</style>
<script>
(function () {
	var m1 = /(?:^|;\s*)rtt_tt=(onepay|bacs)\b/.exec(document.cookie);
	if (!m1) return;
	document.cookie = 'rtt_tt=;path=/;max-age=0'; // dùng một lần
	var c = m1[1], o = document.getElementById('payment_method_' + c), b = document.getElementById('place_order');
	if (!o || !b) return;
	o.checked = true;
	// Plugin phí cổng (pgf) tính lại phí theo cách thanh toán bằng AJAX khi bấm chọn, trong lúc đó khoá «Book Now».
	// Lần bấm đầu plugin lấy cách thanh toán đang ghi trong đơn → xoá để plugin lấy đúng cách vừa chọn (chuyển khoản thì bỏ phí 3%).
	if (window.pgf_checkout_order_id) window.pgf_checkout_order_id.payment_method = '';
	if (window.jQuery) window.jQuery(o).trigger('click'); else o.dispatchEvent(new Event('change', { bubbles: true }));
	var thu = /[?&]rtt_thu=1/.test(location.search); // kiểm thử: làm hết trừ bấm thanh toán
	var chu = { en: 'Redirecting to payment…', ru: 'Переход к оплате…', zh: '正在跳转付款…', ko: '결제 페이지로 이동 중…', ja: 'お支払いへ移動中…' }[(document.documentElement.lang || 'vi').slice(0, 2)] || 'Đang chuyển sang thanh toán…';
	var m = document.createElement('div');
	m.className = 'rtt-tt-cho';
	m.innerHTML = '<div><span></span><p></p></div>';
	m.querySelector('p').textContent = chu;
	document.body.appendChild(m);
	// Web chậm (31/12/2026): plugin tính phí có lúc quá 12 giây, bấm lúc nút còn khoá thì không ăn → chờ nút mở khoá, tối đa 90 giây
	var bat = Date.now(), cho = setInterval(function () {
		var lau = Date.now() - bat, xong = !b.disabled && lau > 600 && (lau > 12000 || !(window.jQuery && window.jQuery.active));
		if (!xong && lau < 90000) return;
		clearInterval(cho);
		if (b.disabled) { m.remove(); return; } // quá lâu: trả lại trang cho khách tự bấm
		if (thu) { m.querySelector('p').textContent = 'Kiểm thử: sẵn sàng bấm ' + b.textContent.trim() + ' (' + c + ', ' + Math.round(lau / 1000) + ' giây)'; return; }
		b.click();
		setTimeout(function () { m.remove(); }, 30000); // cổng chậm / lỗi: trả lại trang cho khách tự bấm
	}, 200);
})();
</script>
	<?php
}, 99 );

/* ---------- Trang «Xác nhận yêu cầu» sau khi đặt (order-received) — mẫu chị Hân duyệt 30/12/2026 ----------
 * reports/thanh-toan-qr/mau-trang-nhan-don.html. Đơn tiếng Việt: thay toàn bộ nội dung theme (ẩn các khối cũ) bằng 1 khối:
 * đầu trang theo trạng thái (chờ chuyển khoản / đã thanh toán / chưa thanh toán OnePay) + 3 bước; chuyển khoản chưa trả: 1 khối QR
 * duy nhất (nội dung «Rootytrip DH…», nút chép, lưu ảnh QR, «Tôi đã chuyển khoản»); thông tin booking (mã DH…, ngày có thứ, không
 * hiện toạ độ khu vực đón); tiếp theo + liên hệ. Dùng hàm đọc đơn của snippet mail #89527 (rooty_don_*); thiếu hàm → giữ trang cũ.
 * Đơn ngôn ngữ khác: giữ trang theme + khối QR cũ. */
function rooty_nd_dung( $order ) {
	return $order instanceof WC_Order && function_exists( 'rooty_don_vi' ) && function_exists( 'rooty_don_khach' ) && rooty_don_vi( $order );
}
function rooty_nd_trang( $order_id ) {
	static $da_ve = false; // theme có thể gọi cả hook theo cách thanh toán lẫn hook chung → chỉ vẽ một lần
	$o = wc_get_order( $order_id );
	if ( $da_ve || ! rooty_nd_dung( $o ) ) {
		return;
	}
	$da_ve = true;
	$n    = $o->get_order_number();
	$pm   = $o->get_payment_method();
	$da   = $o->is_paid();
	$ck   = 'bacs' === $pm && ! $da;
	$tong = rooty_vnd( $o->get_total() );
	$em   = $o->get_billing_email();
	$its  = array_values( $o->get_items() );
	$ten  = trim( (string) $o->get_meta( 'm_sex' ) . ' ' . $o->get_billing_first_name() . ' ' . $o->get_billing_last_name() );
	$qr   = $ck ? rooty_qr_chuoi( $o ) : '';
	$tk   = $ck ? rooty_qr_tk() : null;
	if ( $da ) {
		$icon = '✓'; $lop = 'xong';
		$h1   = 'Đặt tour thành công — đã thanh toán';
		$mo   = 'Rooty Trip đã nhận đủ ' . $tong . ( 'onepay' === $pm ? ' qua OnePay' : '' ) . '.' . ( $em ? ' Mail xác nhận đã gửi tới ' . $em . '.' : '' );
		$buoc = array( array( 'xong', '✓', 'Đã nhận booking' ), array( 'xong', '✓', 'Đã thanh toán' ), array( 'dang', '3', 'Rooty Trip chốt giờ đón' ) );
	} elseif ( $ck ) {
		$icon = '!'; $lop = 'cho';
		$h1   = 'Rooty Trip đã nhận booking của anh/chị';
		$mo   = 'Vui lòng chuyển khoản để hoàn tất booking — Rooty Trip xác nhận khi nhận được tiền.';
		$buoc = array( array( 'xong', '✓', 'Đã nhận booking' ), array( 'dang', '2', 'Chuyển khoản' ), array( '', '3', 'Rooty Trip xác nhận' ) );
	} else {
		$icon = '!'; $lop = 'cho';
		$h1   = 'Booking chưa được thanh toán';
		$mo   = 'Giao dịch chưa hoàn tất. Anh/chị có thể thanh toán lại hoặc gọi 088.606.8886 để Rooty Trip hỗ trợ.';
		$buoc = array( array( 'xong', '✓', 'Đã nhận booking' ), array( 'dang', '2', 'Thanh toán' ), array( '', '3', 'Rooty Trip xác nhận' ) );
	}
	$dong = function ( $nhan, $gt ) { return '<div class="dong"><span>' . esc_html( $nhan ) . '</span><b>' . $gt . '</b></div>'; };
	ob_start();
	?>
<div class="rt-nd">
	<div class="rt-nd-tt">
		<div class="rt-nd-tt-dong"><div class="rt-nd-icon <?php echo esc_attr( $lop ); ?>"><?php echo esc_html( $icon ); ?></div>
			<div><h1><?php echo esc_html( $h1 ); ?></h1><p>Mã booking <span class="rt-nd-ma">DH<?php echo esc_html( $n ); ?></span> · <?php echo esc_html( $mo ); ?></p></div></div>
		<div class="rt-nd-buoc"><?php foreach ( $buoc as $b ) : ?><div class="<?php echo esc_attr( $b[0] ); ?>"><i><?php echo esc_html( $b[1] ); ?></i><?php echo esc_html( $b[2] ); ?></div><?php endforeach; ?></div>
	</div>
	<div class="rt-nd-cot<?php echo $ck && $qr ? '' : ' mot'; ?>">
		<?php if ( $ck && $qr ) : ?>
		<div class="rt-nd-the">
			<h2>Chuyển khoản để hoàn tất booking</h2>
			<div class="rt-nd-qr">
				<div class="rt-nd-ma-qr"><div id="rt-vietqr-ma" data-qr="<?php echo esc_attr( $qr ); ?>" aria-label="Mã QR chuyển khoản"></div>
					<a class="rt-nd-luu-qr rt-nd-dt" href="#">⬇ Lưu ảnh mã QR</a></div>
				<div class="rt-nd-dl">
					<div><span>Số tiền</span><b class="tien"><?php echo esc_html( $tong ); ?></b></div>
					<div><span>Nội dung</span><b><?php echo esc_html( rooty_qr_nd( $o ) ); ?><button type="button" class="rt-nd-chep" data-chep="<?php echo esc_attr( rooty_qr_nd( $o ) ); ?>">Chép</button></b></div>
					<div><span>Ngân hàng</span><b><?php echo esc_html( $tk['nh'] ); ?></b></div>
					<?php if ( '' !== $tk['ten'] ) : ?><div><span>Chủ tài khoản</span><b><?php echo esc_html( $tk['ten'] ); ?></b></div><?php endif; ?>
					<div><span>Số tài khoản</span><b><?php echo esc_html( $tk['so'] ); ?><button type="button" class="rt-nd-chep" data-chep="<?php echo esc_attr( $tk['so'] ); ?>">Chép</button></b></div>
				</div>
			</div>
			<p class="rt-nd-luu">Mở app ngân hàng → Quét QR (đang xem trên điện thoại: chụp màn hình rồi chọn quét từ ảnh). Mã đã có sẵn số tiền và nội dung — vui lòng giữ nguyên nội dung để Rooty Trip đối chiếu.</p>
			<div class="rt-vietqr-bao rt-nd-nut" data-don="<?php echo (int) $o->get_id(); ?>" data-key="<?php echo esc_attr( $o->get_order_key() ); ?>" data-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
				<input type="hidden" value="">
				<button type="button" class="chinh">✅ Tôi đã chuyển khoản</button><a class="phu rt-nd-luu-qr" href="#">Lưu ảnh mã QR</a>
				<p class="rt-vietqr-kq" hidden></p>
			</div>
		</div>
		<div class="rt-nd-chot"><span><small>Cần chuyển</small><b><?php echo esc_html( $tong ); ?></b></span><button type="button" class="rt-nd-chot-nut">✅ Tôi đã chuyển khoản</button></div>
		<?php endif; ?>
		<div class="rt-nd-phai">
			<div class="rt-nd-the rt-nd-tom">
				<h2>Thông tin booking</h2>
				<?php foreach ( $its as $it ) :
					$pid = $it->get_product_id(); $url = $pid ? get_permalink( $pid ) : ''; ?>
				<p class="ten"><?php echo $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $it->get_name() ) . '</a>' : esc_html( $it->get_name() ); ?></p>
					<?php
					if ( '' !== ( $v = trim( (string) $it->get_meta( 'm-type-combo' ) ) ) ) {
						echo $dong( 'Gói', esc_html( $v ) ); // phpcs:ignore
					}
					if ( '' !== ( $v = rooty_don_ngay( $it ) ) ) {
						echo $dong( 'Vé' === rooty_don_loai( $pid ) ? 'Ngày sử dụng' : 'Ngày khởi hành', esc_html( $v ) ); // phpcs:ignore
					}
					if ( '' !== ( $v = trim( (string) $it->get_meta( 'm-pick-up-point' ) ) ) ) {
						echo $dong( 'Điểm đón', esc_html( $v ) ); // phpcs:ignore
					}
					foreach ( rooty_don_khach( $it ) as $k ) {
						echo $dong( $k[0], esc_html( $k[1] . ' × ' . rooty_vnd( $k[2] ) ) ); // phpcs:ignore
					}
					foreach ( $it->get_meta_data() as $md ) {
						if ( 0 === mb_strpos( $md->key, 'Ưu đãi' ) ) {
							echo $dong( $md->key, esc_html( (string) $md->value ) ); // phpcs:ignore
						}
					}
				endforeach;
				foreach ( $o->get_fees() as $f ) {
					echo $dong( rooty_don_phi_ten( $f->get_name() ), esc_html( rooty_vnd( $f->get_total() ) ) ); // phpcs:ignore
				}
				echo $dong( 'Người đặt', esc_html( $ten . ' · ' . $o->get_billing_phone() ) ); // phpcs:ignore
				if ( $em ) {
					echo $dong( 'Email', esc_html( $em ) ); // phpcs:ignore
				}
				if ( $da && 'onepay' === $pm ) {
					echo $dong( 'Mã giao dịch OnePay', rooty_don_op_ma( $o ) ); // phpcs:ignore
				}
				if ( $o->get_date_created() ) {
					echo $dong( 'Ngày đặt', esc_html( $o->get_date_created()->date_i18n( 'd/m/Y' ) ) ); // phpcs:ignore
				}
				?>
				<div class="tong"><span><?php echo $da ? 'Đã thanh toán' : 'Tổng thanh toán'; ?></span><b><?php echo esc_html( $tong ); ?></b></div>
				<?php if ( ! $da && ! $ck ) : ?><div class="rt-nd-nut"><a class="chinh" href="<?php echo esc_url( $o->get_checkout_payment_url() ); ?>">Thanh toán lại</a></div><?php endif; ?>
			</div>
			<div class="rt-nd-the rt-nd-tiep">
				<h2>Tiếp theo</h2>
				<ol><?php if ( $ck ) : ?><li>Chuyển khoản đúng số tiền và nội dung ở khối chuyển khoản.</li><li>Rooty Trip gửi mail xác nhận khi nhận được tiền.</li><?php elseif ( $da ) : ?><li>Kiểm tra mail xác nhận booking.</li><?php else : ?><li>Bấm «Thanh toán lại» hoặc gọi 088.606.8886.</li><?php endif; ?>
					<li>Trước ngày đi, Rooty Trip gọi / Zalo để chốt giờ và điểm đón.</li><li>Đổi ngày, hoàn / huỷ theo chính sách bên dưới.</li></ol>
				<p class="rt-nd-lh"><?php echo $em && ! $da ? 'Mail booking đã gửi tới ' . esc_html( $em ) . '. ' : ''; ?>Cần hỗ trợ: Hotline / Zalo / WhatsApp <a href="tel:0886068886">088.606.8886</a> · <a href="mailto:cskh@rootytrip.com">cskh@rootytrip.com</a> · <a href="https://rootytrip.com/chinh-sach-thanh-toan-hoan-huy/">Chính sách thanh toán &amp; hoàn huỷ</a></p>
			</div>
		</div>
	</div>
</div>
<style>
.woocommerce-order:has(.rt-nd)>:not(.rt-nd):not(script):not(style){display:none!important}
.rt-nd{--t:#31827b;--t-dk:#1f5f59;--phu:#64748b;--vien:#e7e2d6;font-family:'Be Vietnam Pro',system-ui,sans-serif;color:#0f172a;margin:0 0 30px;text-align:left}
.rt-nd h1,.rt-nd h2,.rt-nd p{font-family:inherit}
.rt-nd-tt,.rt-nd-the{background:#fff;border:1px solid var(--vien);border-radius:18px;padding:20px 22px}
.rt-nd-tt{display:grid;gap:14px}
.rt-nd-tt-dong{display:flex;gap:14px;align-items:flex-start}
.rt-nd-icon{width:44px;height:44px;border-radius:50%;flex:none;display:grid;place-items:center;font-size:22px;font-weight:800}
.rt-nd-icon.cho{background:#fff7e0;color:#a87800;border:2px solid #E0A100}.rt-nd-icon.xong{background:#e8f7ef;color:#14633a;border:2px solid #1f9d55}
.rt-nd-tt h1{margin:0;font-size:22px;line-height:1.3;color:#0f172a;text-transform:none;letter-spacing:0}
.rt-nd-tt p{margin:4px 0 0;color:#475569;font-size:14px;line-height:1.55}
.rt-nd-ma{display:inline-block;background:#eef6f5;color:var(--t-dk);font-weight:800;border-radius:10px;padding:2px 10px;font-size:15px}
.rt-nd-buoc{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.rt-nd-buoc div{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--phu);font-weight:600}
.rt-nd-buoc i{width:22px;height:22px;border-radius:50%;display:grid;place-items:center;font-style:normal;font-size:12px;background:#eef2f7;color:#94a3b8;flex:none}
.rt-nd-buoc .xong i{background:var(--t);color:#fff}.rt-nd-buoc .dang i{background:#E0A100;color:#fff}.rt-nd-buoc .xong,.rt-nd-buoc .dang{color:#0f172a}
.rt-nd-cot{display:grid;grid-template-columns:1.15fr .85fr;gap:18px;margin-top:18px;align-items:start}
.rt-nd-cot.mot{grid-template-columns:1fr}
.rt-nd-cot.mot .rt-nd-phai{display:grid;grid-template-columns:1fr 1fr;gap:18px;align-items:start}
.rt-nd-cot.mot .rt-nd-tiep{margin-top:0}
.rt-nd-the h2{margin:0 0 14px;font-size:16px;color:#0f172a}
.rt-nd-qr{display:grid;grid-template-columns:200px 1fr;gap:20px;align-items:start}
#rt-vietqr-ma{background:#fff;padding:8px;border-radius:12px;border:1px solid #e3e9e6;line-height:0;width:200px}
#rt-vietqr-ma img,#rt-vietqr-ma canvas{width:182px!important;height:182px!important}
.rt-nd-dl{display:grid;gap:10px}
.rt-nd-dl div{display:flex;justify-content:space-between;gap:10px;align-items:center;border-bottom:1px dashed #e5e7eb;padding-bottom:9px;font-size:14px}
.rt-nd-dl div:last-child{border-bottom:0}.rt-nd-dl span{color:var(--phu)}.rt-nd-dl b{text-align:right}
.rt-nd-dl .tien{color:#DC143C;font-size:18px}
.rt-nd-chep{border:1px solid #cbd5e1;background:#fff;border-radius:8px;padding:3px 9px;font:600 11.5px 'Be Vietnam Pro',sans-serif;color:var(--t-dk);cursor:pointer;margin-left:6px}
.rt-nd-luu{margin:14px 0 0;padding:10px 12px;border-radius:10px;background:#fff7e0;border:1px solid #E0A100;color:#7a5600;font-size:12.5px;line-height:1.55}
.rt-nd-nut{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}
.rt-nd-nut a,.rt-nd-nut button{flex:1;min-width:180px;text-align:center;border-radius:12px;padding:12px 14px;font:700 14px 'Be Vietnam Pro',sans-serif;text-decoration:none;cursor:pointer}
.rt-nd-nut .chinh{background:var(--t);color:#fff;border:0}.rt-nd-nut .phu{background:#fff;color:var(--t-dk);border:1px solid #cfe3e0}
.rt-nd-nut button:disabled{opacity:.6;cursor:default}
.rt-nd .rt-vietqr-kq{flex-basis:100%;margin:2px 0 0;font-size:14px;font-weight:700;color:#14532d}
.rt-nd-tom .dong{display:flex;justify-content:space-between;gap:12px;font-size:13.5px;padding:7px 0;border-bottom:1px solid #f1f5f9}
.rt-nd-tom .dong span{color:var(--phu)}.rt-nd-tom .dong b{text-align:right;font-weight:600}
.rt-nd-tom .ten{font-weight:800;font-size:15px;line-height:1.4;margin:0 0 8px}.rt-nd-tom .ten a{color:var(--t-dk)}
.rt-nd-tom .tong{display:flex;justify-content:space-between;align-items:baseline;padding-top:12px;margin-top:4px;border-top:1px solid #e5e7eb;font-weight:800}
.rt-nd-tom .tong b{color:#DC143C;font-size:20px}
.rt-nd-tiep{margin-top:18px}.rt-nd-tiep ol{margin:0;padding-left:18px;font-size:13.5px;line-height:1.75;color:#334155}
.rt-nd-lh{margin:14px 0 0;font-size:12.5px;color:#475569;line-height:1.6}.rt-nd-lh a{color:var(--t-dk)}
@media (max-width:819px){
 .rt-nd-cot,.rt-nd-cot.mot .rt-nd-phai{grid-template-columns:1fr}
 .rt-nd-qr{grid-template-columns:1fr;justify-items:center}
 #rt-vietqr-ma{width:220px}#rt-vietqr-ma img,#rt-vietqr-ma canvas{width:202px!important;height:202px!important}
 .rt-nd-dl{width:100%}
 .rt-nd-tt,.rt-nd-the{padding:16px}.rt-nd-tt h1{font-size:19px}
 .rt-nd-buoc div{font-size:11.5px;flex-direction:column;text-align:center;gap:4px}
 .rt-nd-nut a,.rt-nd-nut button{min-width:100%}
 /* Điện thoại (chị Hân 30/12/2026): sát đầu trang, nút lưu QR ngay dưới mã, dòng nhãn / giá trị gọn, thanh ghim đáy, ẩn chat nổi */
 .exp-main.checkout-main:has(.rt-nd){padding-top:14px!important}
 .rt-nd{margin-bottom:84px}
 .rt-nd-tt-dong{gap:10px}.rt-nd-icon{width:36px;height:36px;font-size:18px}
 .rt-nd-tt p{font-size:13.5px}
 .rt-nd-cot{margin-top:12px;gap:12px}.rt-nd-tiep{margin-top:12px}
 .rt-nd-ma-qr{display:grid;justify-items:center;gap:10px}
 .rt-nd-dt{display:block!important;width:220px;text-align:center;border:1px solid #cfe3e0;border-radius:10px;padding:9px;font:700 13.5px 'Be Vietnam Pro',sans-serif;color:var(--t-dk);text-decoration:none}
 .rt-nd-nut .rt-nd-luu-qr:not(.rt-nd-dt){display:none}
 .rt-nd-dl div{display:grid;grid-template-columns:92px 1fr;font-size:13.5px}
 .rt-nd-dl b{display:flex;justify-content:flex-end;align-items:center;flex-wrap:wrap;gap:4px}
 .rt-nd-chot{display:flex!important;position:fixed;left:0;right:0;bottom:0;z-index:99990;background:#fff;box-shadow:0 -6px 16px rgba(15,23,42,.1);
  padding:10px 16px calc(10px + env(safe-area-inset-bottom));align-items:center;gap:12px}
 .rt-nd-chot span{display:grid;line-height:1.2}.rt-nd-chot small{font-size:11px;color:var(--phu)}.rt-nd-chot b{font-size:17px;color:#DC143C}
 .rt-nd-chot button{flex:1;border:0;border-radius:12px;background:var(--t);color:#fff;padding:12px;font:700 14px 'Be Vietnam Pro',sans-serif}
 .rt-nd-chot button:disabled{opacity:.6}
 body:has(.rt-nd) #pancake-chat-plugin-root,body:has(.rt-nd) .gsb-buttons,body:has(.rt-nd) .back-to-top,body:has(.rt-nd) .pc-contact-bar{display:none!important}
}
.rt-nd-dt,.rt-nd-chot{display:none}
</style>
<?php if ( $ck && $qr ) : ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<?php endif; ?>
<script>
(function () {
	var nd = document.querySelector('.rt-nd'), wrap = nd && nd.closest('.woocommerce-order');
	if (wrap && wrap.firstElementChild !== nd) wrap.insertBefore(nd, wrap.firstElementChild);
	var el = document.getElementById('rt-vietqr-ma');
	if (el && window.QRCode) new QRCode(el, { text: el.getAttribute('data-qr'), width: 440, height: 440, correctLevel: QRCode.CorrectLevel.M });
	[].forEach.call(document.querySelectorAll('.rt-nd-chep'), function (b) {
		b.addEventListener('click', function () {
			var v = b.getAttribute('data-chep');
			var xong = function () { b.textContent = 'Đã chép'; setTimeout(function () { b.textContent = 'Chép'; }, 1500); };
			if (navigator.clipboard) navigator.clipboard.writeText(v).then(xong, function () {}); else { var t = document.createElement('textarea'); t.value = v; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); xong(); }
		});
	});
	[].forEach.call(document.querySelectorAll('.rt-nd-luu-qr'), function (luu) { luu.addEventListener('click', function (e) {
		e.preventDefault();
		var c = el && el.querySelector('canvas'), src = c ? c.toDataURL('image/png') : (el && el.querySelector('img') || {}).src;
		if (!src) return;
		var a = document.createElement('a'); a.href = src; a.download = 'ma-qr-' + (document.querySelector('.rt-nd-ma') || {}).textContent + '.png'; document.body.appendChild(a); a.click(); a.remove();
	}); });
	var bao = document.querySelector('.rt-nd .rt-vietqr-bao');
	if (bao) {
		var nut = bao.querySelector('button'), kq = bao.querySelector('.rt-vietqr-kq');
		nut.addEventListener('click', function () {
			nut.disabled = true;
			var f = new FormData();
			f.append('action', 'rooty_qr_bao'); f.append('don', bao.dataset.don); f.append('key', bao.dataset.key); f.append('ghi', '');
			fetch(bao.dataset.url, { method: 'POST', body: f, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
				kq.hidden = false; kq.textContent = (j && j.data) || 'Đã gửi.';
				if (!j || !j.success) nut.disabled = false;
			}).catch(function () { kq.hidden = false; kq.textContent = 'Chưa gửi được, vui lòng gọi 088.606.8886.'; nut.disabled = false; });
		});
		var chot = document.querySelector('.rt-nd-chot-nut');
		if (chot) {
			chot.addEventListener('click', function () { nut.click(); kq.scrollIntoView({ block: 'center', behavior: 'smooth' }); });
			new MutationObserver(function () { chot.disabled = nut.disabled; if (!kq.hidden && /đã|ghi nhận|cảm ơn/i.test(kq.textContent)) chot.textContent = '✓ Đã báo Rooty Trip'; })
				.observe(bao, { subtree: true, attributes: true, childList: true, characterData: true });
		}
	}
})();
</script>
	<?php
	echo ob_get_clean(); // phpcs:ignore
}
add_action( 'woocommerce_thankyou_bacs', 'rooty_nd_trang', 1 );
add_action( 'woocommerce_thankyou_onepay', 'rooty_nd_trang', 1 );
add_action( 'woocommerce_thankyou', 'rooty_nd_trang', 1 );
