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
	rooty_qr_khoi( wc_get_order( $order_id ) );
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
	var bat = Date.now(), cho = setInterval(function () {
		var xong = !b.disabled && !(window.jQuery && window.jQuery.active) && Date.now() - bat > 600;
		if (!xong && Date.now() - bat < 12000) return;
		clearInterval(cho);
		if (thu) { m.querySelector('p').textContent = 'Kiểm thử: sẵn sàng bấm ' + b.textContent.trim() + ' (' + c + ')'; return; }
		b.click();
	}, 200);
	setTimeout(function () { m.remove(); }, 15000); // cổng chậm / lỗi: trả lại trang cho khách tự bấm
})();
</script>
	<?php
}, 99 );
