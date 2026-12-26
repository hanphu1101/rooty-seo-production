<?php
/* ===================================================================================================
 * Rooty · Trang «Dịch vụ» giao diện mới (chị Hân 26/12/2026) — snippet riêng, không dùng chung snippet tour / vé / tour đoàn.
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/dich-vu/, theo demo webrootytripcom.netlify.app/dich-vu/), đã áp chốt 09/12/2026:
 *   khách sạn & xe «Liên hệ báo giá», không giá mẫu / combo giảm 25% / PNR giả / «đại lý cấp 1»; đặt phòng, xe, vé = gửi yêu cầu chờ Rooty xác nhận.
 * - Trang: page 88153 /dich-vu/ (tạo NHÁP 26/12/2026 — chị duyệt rồi mới đăng).
 * - CMS (trang sửa page): danh sách khách sạn (ảnh, ẩn/hiện, ưu tiên), ô gắn API vé máy bay (chưa nối — chờ nhà cung cấp), ID form.
 * - Form gửi qua Contact Form 7 (mặc định #83196 — form đang nhận yêu cầu ở trang tour đoàn), nội dung ghi rõ loại yêu cầu dịch vụ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_DV_TRANG' ) ) {
	define( 'ROOTY_DV_TRANG', 88153 );
}

/** 58 khách sạn từ wiki «KHÁCH SẠN · Thông Tin KS Chi Tiết» (lay_khach_san.py, 09/12/2026) — dùng khi CMS chưa nạp. */
function rooty_dv_ks_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDV'
/*KSMAU*/
RTDV
			, true ) ?: array();
	}
	return $m;
}

function rooty_dv_dong( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) $s ) ), 'strlen' ) );
}

/** Danh sách khách sạn đưa ra trang (cùng dạng dữ liệu JS của bản local). */
function rooty_dv_ks() {
	$rows = function_exists( 'get_field' ) ? get_field( 'rt_dv_ks', ROOTY_DV_TRANG ) : null;
	if ( ! $rows ) {
		return rooty_dv_ks_mau();
	}
	$out = array();
	foreach ( (array) $rows as $i => $r ) {
		if ( ! is_array( $r ) || ! empty( $r['an'] ) || '' === trim( (string) ( $r['ten'] ?? '' ) ) ) {
			continue;
		}
		$sao    = (int) ( $r['sao'] ?? 0 );
		$travel = array();
		foreach ( rooty_dv_dong( $r['di_chuyen'] ?? '' ) as $d ) {
			$p = array_map( 'trim', explode( '|', $d ) );
			if ( isset( $p[1] ) && (int) $p[1] > 0 ) {
				$travel[ $p[0] ] = (int) $p[1];
			}
		}
		$out[] = array(
			'id' => 'ks' . ( $i + 1 ), 'name' => trim( $r['ten'] ), 'stars' => $sao, 'starType' => $sao ? $sao . ' Sao' : 'Căn hộ',
			'area' => (string) ( $r['khu'] ?? '' ), 'address' => trim( (string) ( $r['dia_chi'] ?? '' ) ),
			'rooms' => rooty_dv_dong( $r['hang_phong'] ?? '' ), 'amenities' => rooty_dv_dong( $r['tien_ich'] ?? '' ),
			'breakfast' => trim( (string) ( $r['an_sang'] ?? '' ) ), 'checkin' => trim( (string) ( $r['nhan_phong'] ?? '' ) ), 'checkout' => trim( (string) ( $r['tra_phong'] ?? '' ) ),
			'travel' => (object) $travel, 'cancel' => trim( (string) ( $r['huy'] ?? '' ) ), 'top' => ! empty( $r['uu_tien'] ), 'img' => (string) ( ( $r['anh'] ?? '' ) ?: '' ),
		);
	}
	return $out;
}

/* ---------- Khung CMS trên trang sửa page 88153 ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$s = function ( $k, $l, $t = 'text', $x = array() ) {
		return array_merge( array( 'key' => 'field_rtdv_ks__' . $k, 'name' => $k, 'label' => $l, 'type' => $t ), $x );
	};
	$f = function ( $k, $l, $t = 'text', $x = array() ) {
		return array_merge( array( 'key' => 'field_rtdv_' . $k, 'name' => 'rt_dv_' . $k, 'label' => $l, 'type' => $t ), $x );
	};
	$w = function ( $n ) {
		return array( 'wrapper' => array( 'width' => (string) $n ) );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rtdv',
		'title'    => 'Rooty · Trang Dịch vụ (giao diện mới)',
		'position' => 'acf_after_title',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_DV_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtdv_tab_ks', 'label' => '① Khách sạn & Resort', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'ks', 'Danh sách khách sạn (trang hiện «Liên hệ báo giá», đặt phòng = gửi yêu cầu chờ Rooty xác nhận)', 'repeater', array(
				'layout' => 'block', 'button_label' => 'Thêm khách sạn', 'collapsed' => 'field_rtdv_ks__ten',
				'instructions' => 'Trống = dùng 58 khách sạn từ wiki (bấm «Nạp danh sách khách sạn» ở đầu trang để sửa trong ô). Chỉ nhập thông tin công khai — không giá Net, email, Zalo, MST, đại lý.',
				'sub_fields' => array(
					$s( 'ten', 'Tên khách sạn', 'text', $w( 40 ) ),
					$s( 'sao', 'Hạng sao (0 = căn hộ)', 'number', $w( 15 ) + array( 'min' => 0, 'max' => 5 ) ),
					$s( 'khu', 'Khu vực', 'select', $w( 25 ) + array( 'choices' => array( 'Dương Đông' => 'Dương Đông', 'Bãi Trường' => 'Bãi Trường', 'An Thới / Địa Trung Hải' => 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl' => 'Bắc Đảo / Vinpearl' ) ) ),
					$s( 'uu_tien', 'Rooty ưu tiên đặt', 'true_false', $w( 10 ) + array( 'ui' => 1 ) ),
					$s( 'an', 'Ẩn', 'true_false', $w( 10 ) + array( 'ui' => 1 ) ),
					$s( 'anh', 'Ảnh (trống = khung màu)', 'image', $w( 20 ) + array( 'return_format' => 'url', 'preview_size' => 'thumbnail' ) ),
					$s( 'dia_chi', 'Địa chỉ', 'text', $w( 40 ) ),
					$s( 'huy', 'Chính sách huỷ (ngắn)', 'text', $w( 40 ) ),
					$s( 'hang_phong', 'Hạng phòng (mỗi dòng một hạng)', 'textarea', $w( 25 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'tien_ich', 'Tiện ích (mỗi dòng một ý; bộ lọc dùng đúng chữ: Hồ bơi · Gần biển / bãi biển · Khu vui chơi trẻ em · Đón tiễn sân bay miễn phí)', 'textarea', $w( 35 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'di_chuyen', 'Thời gian di chuyển (mỗi dòng: nơi | phút)', 'textarea', $w( 40 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'an_sang', 'Ăn sáng', 'text', $w( 34 ) ),
					$s( 'nhan_phong', 'Giờ nhận phòng', 'text', $w( 33 ) ),
					$s( 'tra_phong', 'Giờ trả phòng', 'text', $w( 33 ) ),
				),
			) ),
			array( 'key' => 'field_rtdv_tab_ve', 'label' => '② Vé máy bay (API)', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_rtdv_api_ghi', 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'Chưa nối API: trang hiện form «Gửi yêu cầu vé máy bay» (Rooty tra chỗ, báo giá, xác nhận rồi mới xuất vé). Khi có nhà cung cấp, nhập thông tin dưới đây — khoá API chị tự nhập. Bật công tắc chỉ có tác dụng sau khi em nối API theo tài liệu nhà cung cấp.' ),
			$f( 'api_bat', 'Bật tra giá vé trực tiếp', 'true_false', $w( 25 ) + array( 'ui' => 1 ) ),
			$f( 'api_ncc', 'Nhà cung cấp', 'text', $w( 25 ) ),
			$f( 'api_url', 'Địa chỉ API (endpoint)', 'url', $w( 50 ) ),
			$f( 'api_key', 'Khoá API', 'password', $w( 50 ) ),
			$f( 'api_tk', 'Mã đại lý / tài khoản (nếu có)', 'text', $w( 50 ) ),
			array( 'key' => 'field_rtdv_tab_form', 'label' => '③ Form yêu cầu', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'cf7', 'ID form Contact Form 7 nhận yêu cầu (đặt phòng, vé máy bay, đặt xe, gọi lại)', 'number', $w( 50 ) + array( 'default_value' => 83196,
				'instructions' => 'Mặc định 83196 (form đang nhận yêu cầu trang tour đoàn — email về cùng hộp thư). Nội dung email ghi rõ «[Dịch vụ] Đặt phòng / Vé máy bay / Đặt xe…».' ) ),
		),
	) );
} );

/* Nạp 58 khách sạn từ wiki vào ô CMS (chỉ khi danh sách đang trống, hoặc chọn ghi đè). */
add_action( 'admin_notices', function () {
	global $post;
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'post' !== $sc->base || ! $post || ROOTY_DV_TRANG !== (int) $post->ID ) {
		return;
	}
	$co = function_exists( 'get_field' ) && get_field( 'rt_dv_ks', ROOTY_DV_TRANG );
	echo '<div class="notice notice-info"><p><strong>Trang Dịch vụ giao diện mới</strong> — sửa trong khung «Rooty · Trang Dịch vụ» bên dưới. <a href="' . esc_url( get_preview_post_link( ROOTY_DV_TRANG ) ) . '" target="_blank" rel="noopener">Xem thử ↗</a></p>'
		. '<form method="post"><p>' . ( $co ? '' : 'Danh sách khách sạn đang dùng 58 khách sạn từ wiki (chưa có trong ô). ' )
		. wp_nonce_field( 'rooty_dv_nap', '_rtdv', true, false ) . '<input type="hidden" name="rooty_dv_nap" value="1"><button class="button">Nạp danh sách khách sạn</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè danh sách đã có</label></p></form></div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_dv_nap'] ) || ! current_user_can( 'edit_page', ROOTY_DV_TRANG ) || ! check_admin_referer( 'rooty_dv_nap', '_rtdv' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( empty( $_POST['ghi_de'] ) && get_field( 'rt_dv_ks', ROOTY_DV_TRANG ) ) {
		wp_safe_redirect( wp_get_referer() );
		exit;
	}
	$rows = array();
	foreach ( rooty_dv_ks_mau() as $h ) {
		$dc = array();
		foreach ( (array) ( $h['travel'] ?? array() ) as $noi => $phut ) {
			$dc[] = $noi . ' | ' . $phut;
		}
		$k      = 'field_rtdv_ks__';
		$rows[] = array(
			$k . 'ten' => $h['name'] ?? '', $k . 'sao' => (int) ( $h['stars'] ?? 0 ), $k . 'khu' => $h['area'] ?? '', $k . 'uu_tien' => empty( $h['top'] ) ? 0 : 1, $k . 'an' => 0,
			$k . 'dia_chi' => $h['address'] ?? '', $k . 'huy' => $h['cancel'] ?? '', $k . 'hang_phong' => implode( "\n", (array) ( $h['rooms'] ?? array() ) ),
			$k . 'tien_ich' => implode( "\n", (array) ( $h['amenities'] ?? array() ) ), $k . 'di_chuyen' => implode( "\n", $dc ),
			$k . 'an_sang' => $h['breakfast'] ?? '', $k . 'nhan_phong' => $h['checkin'] ?? '', $k . 'tra_phong' => $h['checkout'] ?? '',
		);
	}
	update_field( 'field_rtdv_ks', $rows, ROOTY_DV_TRANG );
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DV_TRANG . '&action=edit' ) );
	exit;
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page( ROOTY_DV_TRANG ) ) {
		return;
	}
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n";
	}, 20 );
	$cf7 = function_exists( 'get_field' ) ? (int) get_field( 'rt_dv_cf7', ROOTY_DV_TRANG ) : 0;
	get_header();
	?>
/*LUCIDE*/
<style id="rt-dv-css">
<?php echo <<<'RTDV'
/*CSS*/
RTDV;
?>
</style>
<script>window.RT_DV_KS = <?php echo wp_json_encode( rooty_dv_ks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;</script>
<?php echo <<<'RTDV'
/*BODY*/
RTDV;
?>
<div class="rt-dv-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . ( $cf7 ?: 83196 ) . '"]' ); ?></div>
<script id="rt-dv-js">
<?php echo <<<'RTDV'
/*JS*/
RTDV;
?>
</script>
<script id="rt-dv-gui">
<?php echo <<<'RTDV'
/*GUI*/
RTDV;
?>
</script>
	<?php
	get_footer();
	exit;
} );
