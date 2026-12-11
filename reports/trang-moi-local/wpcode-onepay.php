<?php
/**
 * Rooty Trip · Cổng thanh toán OnePay cho trang tour mới (WPCode → PHP Snippet, chạy «Run Everywhere»).
 * Soạn 11/12/2026 cho chị Hân — CHƯA CÀI LÊN WEB. Khóa OnePay chị tự điền vào 3 hằng số bên dưới (không gửi khóa qua chat/GitHub).
 *
 * Luồng:
 *  1. Trang tour (nút «Thanh toán đặt tour», chọn OnePay) gọi POST /wp-json/rooty/v1/onepay/tao
 *     { ma_don, so_tien, tour, ngay_di, ten, sdt, email }  → trả { url } → trình duyệt chuyển sang cổng OnePay
 *     (trang chọn Thẻ tín dụng / ATM / Apple Pay / Google Pay / VietQR… như mẫu chị gửi).
 *  2. Khách thanh toán xong, OnePay đưa khách về /wp-json/rooty/v1/onepay/ve  → kiểm chữ ký → chuyển tới trang cảm ơn / báo lỗi.
 *  3. OnePay gọi IPN /wp-json/rooty/v1/onepay/ipn (cài URL này trong trang quản trị OnePay) → kiểm chữ ký → ghi nhận, trả «confirm-success».
 *
 * LƯU Ý AN TOÀN: số tiền đang lấy từ trang tour (trình duyệt gửi lên). Trước khi bật thật, phải đối chiếu số tiền OnePay báo về
 * (vpc_Amount trong nhật ký đơn) với giá tour / đơn đặt; nhân viên xác nhận đơn theo số tiền thực nhận. Tốt hơn: tính lại giá trên máy chủ.
 */

// ===== Khóa OnePay (chị Hân điền sau — lấy trong hợp đồng / email OnePay cấp) =====
define('ROOTY_ONEPAY_MERCHANT', '');     // vpc_Merchant
define('ROOTY_ONEPAY_ACCESS_CODE', '');  // vpc_AccessCode
define('ROOTY_ONEPAY_HASH_KEY', '');     // khóa bí mật (chuỗi hex) để ký HMAC-SHA256
define('ROOTY_ONEPAY_TEST', true);       // true = cổng thử mtf.onepay.vn · false = cổng thật onepay.vn
define('ROOTY_ONEPAY_TRANG_CAM_ON', home_url('/dat-tour-thanh-cong/'));  // trang báo thành công (tạo trang này trên web)
define('ROOTY_ONEPAY_TRANG_LOI', home_url('/lien-he/'));               // trang khi thanh toán không thành công

function rooty_onepay_ky($ts) {
    // Chữ ký OnePay: các tham số bắt đầu bằng vpc_ hoặc user_, bỏ vpc_SecureHash/vpc_SecureHashType và giá trị rỗng,
    // xếp theo tên tăng dần, nối «khóa=giá trị» bằng &, HMAC-SHA256 với khóa hex, viết HOA.
    $ds = [];
    foreach ($ts as $k => $v) {
        if ((strpos($k, 'vpc_') === 0 || strpos($k, 'user_') === 0) && !in_array($k, ['vpc_SecureHash', 'vpc_SecureHashType'], true) && $v !== '' && $v !== null) {
            $ds[$k] = $v;
        }
    }
    ksort($ds);
    $chuoi = [];
    foreach ($ds as $k => $v) { $chuoi[] = $k . '=' . $v; }
    return strtoupper(hash_hmac('sha256', implode('&', $chuoi), pack('H*', ROOTY_ONEPAY_HASH_KEY)));
}

function rooty_onepay_ghi($ma_don, $du_lieu) {
    // Nhật ký đơn OnePay (option, 500 dòng gần nhất) — xem bằng: get_option('rooty_onepay_log')
    $log = get_option('rooty_onepay_log', []);
    $log[] = ['luc' => current_time('mysql'), 'ma_don' => $ma_don] + $du_lieu;
    update_option('rooty_onepay_log', array_slice($log, -500), false);
}

add_action('rest_api_init', function () {
    register_rest_route('rooty/v1', '/onepay/tao', [
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $r) {
            if (!ROOTY_ONEPAY_MERCHANT || !ROOTY_ONEPAY_ACCESS_CODE || !ROOTY_ONEPAY_HASH_KEY) {
                return new WP_REST_Response(['loi' => 'chua_cai_khoa'], 503);
            }
            $ma = preg_replace('/[^A-Za-z0-9\-]/', '', (string) $r->get_param('ma_don'));
            $tien = (int) $r->get_param('so_tien');
            if (!$ma || strlen($ma) > 30 || $tien < 10000 || $tien > 500000000) {
                return new WP_REST_Response(['loi' => 'du_lieu_khong_hop_le'], 400);
            }
            $tour = mb_substr(sanitize_text_field((string) $r->get_param('tour')), 0, 60);
            $ts = [
                'vpc_Version' => '2',
                'vpc_Currency' => 'VND',
                'vpc_Command' => 'pay',
                'vpc_AccessCode' => ROOTY_ONEPAY_ACCESS_CODE,
                'vpc_Merchant' => ROOTY_ONEPAY_MERCHANT,
                'vpc_Locale' => 'vn',
                'vpc_ReturnURL' => rest_url('rooty/v1/onepay/ve'),
                'vpc_MerchTxnRef' => $ma . '-' . time(),
                'vpc_OrderInfo' => $ma,
                'vpc_Amount' => (string) ($tien * 100),  // OnePay tính theo đơn vị nhỏ nhất (x100)
                'vpc_TicketNo' => sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? ''),
                'AgainLink' => esc_url_raw((string) $r->get_header('referer')),
                'Title' => 'Rooty Trip',
            ];
            $ts['vpc_SecureHash'] = rooty_onepay_ky($ts);
            $cong = ROOTY_ONEPAY_TEST ? 'https://mtf.onepay.vn/paygate/vpcpay.op' : 'https://onepay.vn/paygate/vpcpay.op';
            rooty_onepay_ghi($ma, ['buoc' => 'tao', 'so_tien' => $tien, 'tour' => $tour,
                'ngay_di' => sanitize_text_field((string) $r->get_param('ngay_di')),
                'ten' => sanitize_text_field((string) $r->get_param('ten')),
                'sdt' => sanitize_text_field((string) $r->get_param('sdt')),
                'email' => sanitize_email((string) $r->get_param('email'))]);
            return ['url' => $cong . '?' . http_build_query($ts)];
        },
    ]);

    // Khách quay về từ OnePay
    register_rest_route('rooty/v1', '/onepay/ve', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $r) {
            $ts = $r->get_query_params();
            $dung = isset($ts['vpc_SecureHash']) && hash_equals(rooty_onepay_ky($ts), strtoupper($ts['vpc_SecureHash']));
            $tc = $dung && ($ts['vpc_TxnResponseCode'] ?? '') === '0';
            rooty_onepay_ghi($ts['vpc_OrderInfo'] ?? '', ['buoc' => 've', 'chu_ky_dung' => $dung, 'ma_kq' => $ts['vpc_TxnResponseCode'] ?? '',
                'so_tien' => isset($ts['vpc_Amount']) ? (int) $ts['vpc_Amount'] / 100 : 0, 'ma_gd' => $ts['vpc_TransactionNo'] ?? '']);
            wp_redirect(add_query_arg(['ma_don' => $ts['vpc_OrderInfo'] ?? '', 'kq' => $tc ? 'ok' : 'loi'], $tc ? ROOTY_ONEPAY_TRANG_CAM_ON : ROOTY_ONEPAY_TRANG_LOI));
            exit;
        },
    ]);

    // IPN: OnePay báo kết quả trực tiếp về máy chủ (cài URL trong trang quản trị OnePay)
    register_rest_route('rooty/v1', '/onepay/ipn', [
        'methods' => ['GET', 'POST'],
        'permission_callback' => '__return_true',
        'callback' => function (WP_REST_Request $r) {
            $ts = $r->get_params();
            $dung = isset($ts['vpc_SecureHash']) && hash_equals(rooty_onepay_ky($ts), strtoupper($ts['vpc_SecureHash']));
            rooty_onepay_ghi($ts['vpc_OrderInfo'] ?? '', ['buoc' => 'ipn', 'chu_ky_dung' => $dung, 'ma_kq' => $ts['vpc_TxnResponseCode'] ?? '',
                'so_tien' => isset($ts['vpc_Amount']) ? (int) $ts['vpc_Amount'] / 100 : 0, 'ma_gd' => $ts['vpc_TransactionNo'] ?? '']);
            // TODO khi bật thật: gửi email báo nhân viên / cập nhật đơn khi ma_kq = 0 và chu_ky_dung
            header('Content-Type: text/plain');
            echo $dung ? 'responsecode=1&desc=confirm-success' : 'responsecode=0&desc=confirm-fail';
            exit;
        },
    ]);
});
