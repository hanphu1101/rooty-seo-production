<?php
/* ===================================================================================================
 * Rooty · Trang «Tour đoàn Phú Quốc» giao diện mới (chị Hân 26/12/2026) — snippet riêng, không dùng chung snippet tour / vé.
 * - Thiết kế: https://rootyphuquoc.netlify.app/tour-doan-phu-quoc/ (bố cục + CSS «rt-v2» của mẫu giữ nguyên).
 * - URL / title / canonical / schema của page 83186 giữ nguyên (Rank Math). H1 theo mẫu — chị duyệt 26/12/2026.
 * - Mọi chữ, ảnh, gói tour, lịch trình mẫu sửa ở trang sửa page «Tour Đoàn Phú Quốc» (khung «Rooty · Trang tour đoàn»).
 * - Form gửi qua Contact Form 7 #83196 (form đang dùng ở trang cũ): cùng người nhận email, cùng Turnstile chống spam.
 * - Bật cho khách: ô «Bật giao diện mới cho khách». Chưa bật: xem thử ?giao_dien=moi (noindex). ?giao_dien=cu: trang cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_DOAN_TRANG' ) ) {
	define( 'ROOTY_DOAN_TRANG', 83186 );
}

/** Nội dung mặc định = chữ của mẫu (reports/tour-doan-moi/noi-dung-mau.json). Ô CMS trống thì dùng mặc định. */
function rooty_doan_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDOAN'
/*MAU*/
RTDOAN
			, true ) ?: array();
	}
	return $m;
}

function rooty_doan_o( $k ) {
	$v = function_exists( 'get_field' ) ? get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) : null;
	if ( ( is_string( $v ) && '' !== trim( $v ) ) || ( is_array( $v ) && $v ) ) {
		return $v;
	}
	return rooty_doan_mau()[ $k ] ?? '';
}

/** Ô «mỗi dòng một mục», các phần cách nhau dấu | */
function rooty_doan_dong( $s ) {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) $s ) as $d ) {
		if ( '' !== trim( $d ) ) {
			$out[] = array_map( 'trim', explode( '|', $d ) );
		}
	}
	return $out;
}

/** Chữ có in đậm (strong / b / em / br / a). */
function rooty_doan_chu( $s ) {
	return wp_kses( (string) $s, array( 'strong' => array(), 'b' => array(), 'em' => array(), 'br' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) );
}

/* ---------- Khung CMS trên trang sửa page 83186 ---------- */
function rooty_doan_khung() {
	$nhan = array(
		'hero_the' => 'Nhãn nhỏ trên H1', 'hero_h1' => 'H1 · phần đầu', 'hero_h1_nhan' => 'H1 · phần tô màu', 'hero_mo_ta' => 'Đoạn mở đầu (in đậm: <strong>…</strong>)',
		'hero_chip' => 'Các thẻ dịch vụ (mỗi dòng một thẻ)', 'hero_nut' => 'Nút chính', 'hero_nut_zalo' => 'Nút Zalo', 'hero_tick' => 'Dòng tích xanh dưới nút (mỗi dòng một ý)',
		'hero_anh' => 'Ảnh lớn bên phải (trống = ảnh mặc định)', 'hero_anh_alt' => 'Mô tả ảnh (alt)', 'hero_anh_nhan' => 'Nhãn vàng trên ảnh', 'hero_anh_chu' => 'Câu chữ trắng trên ảnh',
		'hero_anh_muc' => '3 mục dưới ảnh (biểu tượng | chữ)', 'hero_noi' => '2 thẻ nổi cạnh ảnh (biểu tượng | tiêu đề | mô tả)',
		'tc_the' => 'Nhãn nhỏ', 'tc_h2' => 'Tiêu đề H2', 'tc_mo_ta' => 'Mô tả',
		'goi_the' => 'Nhãn nhỏ', 'goi_h2' => 'Tiêu đề H2', 'goi_mo_ta' => 'Mô tả', 'goi_loc' => 'Nút lọc (mã nhóm | chữ) — mã «all» = tất cả, số gói tự thêm', 'goi_luu_y' => 'Lưu ý cuối lịch trình mẫu',
		'vs_the' => 'Nhãn nhỏ', 'vs_h2' => 'Tiêu đề H2', 'vs_mo_ta' => 'Mô tả',
		'ss_the' => 'Nhãn nhỏ', 'ss_h2' => 'Tiêu đề H2 (dấu | = chữ «vs» xám)', 'ss_mo_ta' => 'Mô tả', 'ss_trai_tieu_de' => 'Cột trái · tiêu đề', 'ss_trai_phu' => 'Cột trái · dòng phụ',
		'ss_trai' => 'Cột trái · các ý (mỗi dòng: Phần đậm: nội dung)', 'ss_phai_nhan' => 'Cột phải · nhãn góc', 'ss_phai_tieu_de' => 'Cột phải · tiêu đề', 'ss_phai_phu' => 'Cột phải · dòng phụ',
		'ss_phai' => 'Cột phải · các ý (mỗi dòng: Phần đậm: nội dung)', 'ss_nut' => 'Nút cuối cột phải',
		'cl_the' => 'Nhãn nhỏ', 'cl_h2' => 'Tiêu đề H2', 'cl_mo_ta' => 'Mô tả',
		'bg_the' => 'Nhãn vàng', 'bg_h2' => 'Tiêu đề H2', 'bg_mo_ta' => 'Mô tả',
		'bg_uoc_tieu_de' => 'Ô ước tính · tiêu đề', 'bg_uoc_nhan' => 'Ô ước tính · nhãn',
		'bg_hotline_nhan' => 'Nhãn hotline', 'bg_hotline' => 'Hotline', 'bg_zalo' => 'Link Zalo', 'bg_dia_chi_nhan' => 'Nhãn địa chỉ', 'bg_dia_chi' => 'Địa chỉ',
		'f_tieu_de' => 'Form · tiêu đề', 'f_quy_mo' => '1. Quy mô đoàn (giá trị | chữ hiện | chọn)', 'f_thoi_gian' => '2. Thời gian (giá trị | chọn)', 'f_luu_tru' => '3. Hạng lưu trú (giá trị | chữ hiện | chọn)',
		'f_hang_muc' => '4. Hạng mục kèm theo (chữ | chọn)', 'f_nut' => 'Nút gửi', 'f_bao_mat' => 'Dòng dưới nút gửi',
		'f_xong_tieu_de' => 'Gửi xong · tiêu đề', 'f_xong' => 'Gửi xong · lời cảm ơn ({ten} {cong_ty} {sdt} tự thay)', 'f_xong_uu_dai' => 'Gửi xong · dòng ưu đãi đính kèm (trống = không hiện)',
		'zalo_tieu_de' => 'Hộp Zalo · tiêu đề', 'zalo_mo_ta' => 'Hộp Zalo · mô tả', 'zalo_dong' => 'Hộp Zalo · các dòng (Phần đậm: nội dung)', 'cf7' => 'ID form Contact Form 7 nhận yêu cầu',
	);
	$tab = array( 'hero' => '① Đầu trang', 'tc' => '② 4 trụ cột', 'goi' => '③ Gói tour', 'vs' => '④ Vì sao chọn', 'ss' => '⑤ So sánh', 'cl' => '⑥ Checklist 8 hạng mục', 'bg' => '⑦ Báo giá & form' );
	$m   = rooty_doan_mau();
	$o   = function ( $k, $l, $v ) {
		$anh = (bool) preg_match( '/(^|_)anh$/', $k );
		$dai = is_string( $v ) && ( false !== strpos( $v, "\n" ) || mb_strlen( $v ) > 90 || preg_match( '/mo_ta|_chip|_tick|_muc|_noi|_loc|_luu_y|^ss_(trai|phai)$|^f_(quy|thoi|luu|hang)|_dong$/', $k ) );
		return array( 'key' => 'field_rtdoan_' . $k, 'name' => 'rt_doan_' . $k, 'label' => $l, 'type' => $anh ? 'image' : ( $dai ? 'textarea' : 'text' ) )
			+ ( $anh ? array( 'return_format' => 'url', 'preview_size' => 'medium' ) : array( 'default_value' => (string) $v ) ) + ( $dai ? array( 'rows' => 3, 'new_lines' => '' ) : array() );
	};
	$sub = function ( $rep, $k, $l, $t = 'text' ) { // mã ô con có «__»: không trùng mã ô của khối (vd tc_mo_ta)
		return array( 'key' => 'field_rtdoan_' . $rep . '__' . $k, 'name' => $k, 'label' => $l, 'type' => $t ) + ( 'image' === $t ? array( 'return_format' => 'url', 'preview_size' => 'thumbnail' ) : array() ) + ( 'textarea' === $t ? array( 'rows' => 3, 'new_lines' => '' ) : array() );
	};
	$rep = array(
		'tc'  => array( 'Các trụ cột', array( $sub( 'tc', 'anh', 'Ảnh', 'image' ), $sub( 'tc', 'nhan', 'Nhãn trên ảnh' ), $sub( 'tc', 'tieu_de', 'Tiêu đề' ), $sub( 'tc', 'mo_ta', 'Mô tả', 'textarea' ), $sub( 'tc', 'nhan_duoi', 'Nhãn dưới' ), $sub( 'tc', 'dich_vu', 'Bấm «Tư vấn gói» → tích sẵn hạng mục (đúng chữ ở mục 4 form)' ) ) ),
		'goi' => array( 'Các gói tour (giá «Liên hệ báo giá»; lịch trình mẫu hiện khi bấm «Xem Lịch Trình Mẫu»)', array(
			$sub( 'goi', 'nhom', 'Mã nhóm lọc (3n2d / 4n3d / mice …)' ), $sub( 'goi', 'badge', 'Nhãn trên ảnh' ), $sub( 'goi', 'tieu_de', 'Tên gói' ), $sub( 'goi', 'thoi_luong', 'Thời lượng' ),
			$sub( 'goi', 'quy_mo', 'Quy mô' ), $sub( 'goi', 'luu_tru', 'Lưu trú' ), $sub( 'goi', 'gia', 'Giá đoàn (chữ)' ), $sub( 'goi', 'anh', 'Ảnh', 'image' ), $sub( 'goi', 'diem_nhan', 'Điểm nhấn (mỗi dòng một ý)', 'textarea' ),
			array( 'key' => 'field_rtdoan_goi_ngay', 'name' => 'ngay', 'label' => 'Lịch trình mẫu từng ngày', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm ngày',
				'sub_fields' => array( $sub( 'goi_ngay', 'tieu_de', 'Tiêu đề ngày' ), $sub( 'goi_ngay', 'noi_dung', 'Nội dung', 'textarea' ) ) ),
		) ),
		'vs'  => array( 'Các lý do', array( $sub( 'vs', 'icon', 'Biểu tượng (Font Awesome, vd fa-video)' ), $sub( 'vs', 'mau', 'Màu ô biểu tượng (teal / tealDark / amber)' ), $sub( 'vs', 'nhan', 'Nhãn nhỏ' ), $sub( 'vs', 'tieu_de', 'Tiêu đề' ), $sub( 'vs', 'mo_ta', 'Mô tả', 'textarea' ) ) ),
		'cl'  => array( 'Các hạng mục', array( $sub( 'cl', 'icon', 'Biểu tượng (Font Awesome, vd fa-gift)' ), $sub( 'cl', 'tieu_de', 'Tiêu đề' ), $sub( 'cl', 'mo_ta', 'Mô tả', 'textarea' ) ) ),
	);
	$f = array(
		array( 'key' => 'field_rtdoan_tab_bat', 'label' => '① Đầu trang', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
		array( 'key' => 'field_rtdoan_bat', 'name' => 'rt_doan_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1,
			'instructions' => 'Tắt: khách thấy trang cũ; xem thử giao diện mới: thêm ?giao_dien=moi vào link. Ô chữ đang hiện sẵn chữ của mẫu; ô ảnh trống = ảnh mặc định. Biểu tượng: tên Font Awesome 6 (fontawesome.com/icons), vd fa-ship.' ),
	);
	$dang = 'hero';
	foreach ( $m as $k => $v ) {
		$nhom = explode( '_', $k )[0];
		$nhom = isset( $tab[ $nhom ] ) ? $nhom : 'bg'; // f_ / zalo_ / cf7 → tab báo giá
		if ( $nhom !== $dang ) {
			$f[]  = array( 'key' => 'field_rtdoan_tab_' . $nhom, 'label' => $tab[ $nhom ], 'name' => '', 'type' => 'tab', 'placement' => 'top' );
			$dang = $nhom;
		}
		if ( isset( $rep[ $k ] ) ) {
			$f[] = array( 'key' => 'field_rtdoan_' . $k, 'name' => 'rt_doan_' . $k, 'label' => $rep[ $k ][0], 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm', 'sub_fields' => $rep[ $k ][1],
				'instructions' => 'Trống = dùng nội dung mẫu (bấm «Nạp nội dung mẫu vào ô» ở đầu trang để sửa).' );
		} else {
			$f[] = $o( $k, $nhan[ $k ] ?? $k, $v );
		}
		if ( 'bg_uoc_nhan' === $k ) {
			$f = array_merge( $f, rooty_doan_khung_uoc() );
		}
	}
	return $f;
}

/* Ô «Ước tính ngân sách tham khảo» (chị Hân 26/12/2026: ẩn tới khi có giá, nhập trong quản trị như trang vé / tour trong ngày).
   Giá / khách = giá gốc + các mục khách chọn ở form (thời gian, lưu trú, hạng mục). Chỉ là ước tính hiện cho khách — không tính tiền, không đặt. */
function rooty_doan_khung_uoc() {
	$bat = array( array( array( 'field' => 'field_rtdoan_uoc_bat', 'operator' => '==', 'value' => '1' ) ) );
	return array(
		array( 'key' => 'field_rtdoan_uoc_bat', 'name' => 'rt_doan_uoc_bat', 'label' => 'Hiện ô «Ước tính ngân sách» cho khách', 'type' => 'true_false', 'ui' => 1,
			'instructions' => 'Tắt = ẩn ô (chưa có giá). Bật khi đã nhập giá gốc bên dưới; giá gốc trống thì ô vẫn ẩn.' ),
		array( 'key' => 'field_rtdoan_uoc_tu', 'name' => 'rt_doan_uoc_tu', 'label' => 'Giá gốc / khách · từ (đ)', 'type' => 'number', 'min' => 0, 'step' => 1000, 'wrapper' => array( 'width' => '50' ), 'conditional_logic' => $bat,
			'instructions' => 'Mức thấp nhất khi khách chưa chọn mục cộng thêm nào.' ),
		array( 'key' => 'field_rtdoan_uoc_den', 'name' => 'rt_doan_uoc_den', 'label' => 'Giá gốc / khách · đến (đ)', 'type' => 'number', 'min' => 0, 'step' => 1000, 'wrapper' => array( 'width' => '50' ), 'conditional_logic' => $bat ),
		array( 'key' => 'field_rtdoan_uoc_cong', 'name' => 'rt_doan_uoc_cong', 'label' => 'Cộng thêm theo lựa chọn của khách ở form', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm mục', 'conditional_logic' => $bat,
			'instructions' => 'Khách chọn mục nào thì cộng thêm khoảng đó vào giá / khách. Số âm = trừ (vd 2N1Đ rẻ hơn 3N2Đ). Danh sách mục lấy từ phần form (mục 2, 3, 4).',
			'sub_fields' => array(
				array( 'key' => 'field_rtdoan_uoc_cong__muc', 'name' => 'muc', 'label' => 'Khi khách chọn', 'type' => 'select', 'choices' => array(), 'allow_null' => 1, 'ui' => 0 ),
				array( 'key' => 'field_rtdoan_uoc_cong__tu', 'name' => 'tu', 'label' => 'Cộng thêm · từ (đ)', 'type' => 'number', 'step' => 1000 ),
				array( 'key' => 'field_rtdoan_uoc_cong__den', 'name' => 'den', 'label' => 'Cộng thêm · đến (đ)', 'type' => 'number', 'step' => 1000 ),
			) ),
	);
}

/** Lựa chọn «Khi khách chọn» = các lựa chọn đang có ở form (thời gian, hạng lưu trú, hạng mục). */
add_filter( 'acf/load_field/key=field_rtdoan_uoc_cong__muc', function ( $field ) {
	$c = array();
	foreach ( array( 'f_thoi_gian' => 'Thời gian', 'f_luu_tru' => 'Lưu trú', 'f_hang_muc' => 'Hạng mục' ) as $k => $t ) {
		foreach ( rooty_doan_dong( rooty_doan_o( $k ) ) as $d ) {
			$c[ $t ][ $d[0] ] = $d[0];
		}
	}
	$field['choices'] = $c;
	return $field;
} );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'                   => 'group_rtdoan',
		'title'                 => 'Rooty · Trang tour đoàn (giao diện mới)',
		'position'              => 'acf_after_title',
		'location'              => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_DOAN_TRANG ) ) ),
		'fields'                => rooty_doan_khung(),
	) );
} );

/* Nạp nội dung mẫu vào các danh sách (trụ cột, gói tour, lý do, checklist) còn trống — để chị sửa trong ô thay vì nhìn nội dung ẩn. */
add_action( 'admin_notices', function () {
	global $post;
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'post' !== $sc->base || ! $post || ROOTY_DOAN_TRANG !== (int) $post->ID || ! function_exists( 'get_field' ) ) {
		return;
	}
	$trong = array();
	foreach ( array( 'tc' => '4 trụ cột', 'goi' => 'gói tour', 'vs' => 'vì sao chọn', 'cl' => 'checklist' ) as $k => $t ) {
		if ( ! get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) ) {
			$trong[] = $t;
		}
	}
	$link = add_query_arg( 'giao_dien', 'moi', get_permalink( ROOTY_DOAN_TRANG ) );
	echo '<div class="notice notice-info"><p><strong>Trang tour đoàn giao diện mới</strong> — sửa trong khung «Rooty · Trang tour đoàn» bên dưới. <a href="' . esc_url( $link ) . '" target="_blank" rel="noopener">Xem thử giao diện mới ↗</a></p>';
	echo '<form method="post"><p>' . ( $trong ? 'Các danh sách đang dùng nội dung mẫu (chưa có trong ô): ' . esc_html( implode( ', ', $trong ) ) . '. ' : '' )
		. wp_nonce_field( 'rooty_doan_nap', '_rtdoan', true, false ) . '<input type="hidden" name="rooty_doan_nap" value="1"><button class="button">Nạp nội dung mẫu vào ô</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè danh sách đã có (mất chữ đã sửa)</label></p></form>';
	echo '</div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_doan_nap'] ) || ! current_user_can( 'edit_page', ROOTY_DOAN_TRANG ) || ! check_admin_referer( 'rooty_doan_nap', '_rtdoan' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$m = rooty_doan_mau();
	foreach ( array( 'tc', 'goi', 'vs', 'cl' ) as $k ) {
		if ( empty( $_POST['ghi_de'] ) && get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) ) {
			continue;
		}
		$rows = array();
		foreach ( (array) ( $m[ $k ] ?? array() ) as $r ) {
			$x = array();
			foreach ( $r as $c => $v ) {
				if ( 'ngay' === $c ) {
					$v = array_map( function ( $n ) {
						return array( 'field_rtdoan_goi_ngay__tieu_de' => $n['tieu_de'], 'field_rtdoan_goi_ngay__noi_dung' => $n['noi_dung'] );
					}, (array) $v );
				}
				if ( 'anh' !== $c ) { // ô ảnh để trống = ảnh mặc định (ảnh ngoài thư viện không gắn được vào ô ảnh)
					$x[ 'field_rtdoan_' . $k . '__' . $c ] = $v;
				}
			}
			$rows[] = $x;
		}
		update_field( 'field_rtdoan_' . $k, $rows, ROOTY_DOAN_TRANG );
	}
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DOAN_TRANG . '&action=edit' ) );
	exit;
} );

/* ---------- Dựng trang ---------- */
function rooty_doan_trang() {
	$o    = 'rooty_doan_o';
	$e    = function ( $s ) {
		return esc_html( (string) $s );
	};
	$m    = rooty_doan_mau();
	$anh  = function ( $v, $mac ) {
		return esc_url( $v ? $v : $mac );
	};
	$the  = function ( $t, $cls = 'bg-rooty-tealLight text-rooty-teal' ) use ( $e ) {
		return '<span class="inline-block px-3.5 py-1 rounded-full ' . $cls . ' font-bold text-xs uppercase tracking-wider mb-3">' . $e( $t ) . '</span>';
	};
	$dau  = function ( $k, $cls = '' ) use ( $o, $e, $the ) {
		return '<div class="text-center max-w-3xl mx-auto mb-12">' . $the( $o( $k . '_the' ), $cls ?: 'bg-rooty-tealLight text-rooty-teal' )
			. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( $o( $k . '_h2' ) ) . '</h2>'
			. '<p class="text-slate-600 mt-3 text-sm sm:text-base">' . rooty_doan_chu( $o( $k . '_mo_ta' ) ) . '</p></div>';
	};
	$y    = function ( $s ) { // «Phần đậm: nội dung»
		$p = explode( ':', $s, 2 );
		return 2 === count( $p ) ? '<strong>' . esc_html( trim( $p[0] ) ) . ':</strong> ' . esc_html( trim( $p[1] ) ) : esc_html( $s );
	};
	$fa   = function ( $c ) {
		return esc_attr( preg_replace( '/[^a-z0-9 -]/', '', strtolower( (string) $c ) ) );
	};
	$h    = '<div class="rt-v2" id="rt-doan">';

	// ① Đầu trang
	$h .= '<section class="relative overflow-hidden bg-gradient-to-b from-white via-rooty-tealLight/30 to-rooty-sand pt-8 pb-16 lg:pt-14 lg:pb-24">'
		. '<div class="absolute top-0 right-0 -mr-24 -mt-24 w-96 h-96 rounded-full bg-rooty-teal/10 blur-3xl pointer-events-none"></div><div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-96 h-96 rounded-full bg-rooty-amber/10 blur-3xl pointer-events-none"></div>'
		. '<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10"><div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center"><div class="lg:col-span-7 space-y-6">'
		. '<div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-rooty-tealLight border border-rooty-teal/20 text-rooty-teal font-bold text-xs sm:text-sm shadow-sm">' . preg_replace( '/^([^\p{L}\p{N}\s]{1,4})\s+(.+)$/u', '<span>$1</span><span>$2</span>', $e( $o( 'hero_the' ) ) ) . '</div>'
		. '<h1 class="font-sans font-extrabold text-3xl sm:text-4xl lg:text-[46px] text-rooty-ocean leading-[1.18] tracking-tight">' . $e( $o( 'hero_h1' ) ) . ' <span class="text-transparent bg-clip-text bg-gradient-to-r from-rooty-teal to-rooty-teal">' . $e( $o( 'hero_h1_nhan' ) ) . '</span></h1>'
		. '<p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">' . rooty_doan_chu( $o( 'hero_mo_ta' ) ) . '</p><div class="flex flex-wrap gap-2 pt-1">';
	foreach ( rooty_doan_dong( $o( 'hero_chip' ) ) as $c ) {
		$h .= '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm">' . $e( $c[0] ) . '</span>';
	}
	$h .= '</div><div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-3">'
		. '<a href="#bao-gia" class="inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl font-bold text-white bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 shadow-glow transition-all transform hover:-translate-y-0.5 text-base"><i class="fa-solid fa-file-invoice-dollar text-lg"></i><span>' . $e( $o( 'hero_nut' ) ) . '</span></a>'
		. '<button type="button" data-doan-zalo class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl font-bold text-rooty-ocean bg-white border-2 border-rooty-teal/20 hover:border-rooty-teal hover:bg-rooty-tealLight/50 transition-all text-base shadow-sm"><span class="w-6 h-6 rounded-full bg-rooty-teal text-white text-xs font-extrabold flex items-center justify-center">Z</span> <span>' . $e( $o( 'hero_nut_zalo' ) ) . '</span></button>'
		. '</div><div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-xs sm:text-sm text-slate-500 font-medium">';
	foreach ( rooty_doan_dong( $o( 'hero_tick' ) ) as $c ) {
		$h .= '<span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-rooty-teal"></i> ' . $e( $c[0] ) . '</span>';
	}
	$h .= '</div></div><div class="lg:col-span-5 relative"><div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-rooty-ocean">'
		. '<img src="' . $anh( get_field( 'rt_doan_hero_anh', ROOTY_DOAN_TRANG ), $m['hero_anh'] ) . '" alt="' . esc_attr( $o( 'hero_anh_alt' ) ) . '" class="w-full h-[420px] sm:h-[480px] object-cover object-center opacity-95" fetchpriority="high">'
		. '<div class="absolute inset-0 bg-gradient-to-t from-rooty-ocean via-rooty-ocean/25 to-transparent"></div><div class="absolute bottom-0 inset-x-0 p-6 text-white">'
		. '<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-rooty-amber mb-1.5"><i class="fa-solid fa-star"></i><span>' . $e( $o( 'hero_anh_nhan' ) ) . '</span></div>'
		. '<p class="font-sans font-bold text-lg sm:text-xl leading-snug">' . $e( $o( 'hero_anh_chu' ) ) . '</p><div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-slate-200">';
	foreach ( rooty_doan_dong( $o( 'hero_anh_muc' ) ) as $c ) {
		$h .= '<span><i class="fa-solid ' . $fa( $c[0] ) . ' text-rooty-tealBorder mr-1"></i> ' . $e( $c[1] ?? '' ) . '</span>';
	}
	$h .= '</div></div></div>';
	foreach ( array_slice( rooty_doan_dong( $o( 'hero_noi' ) ), 0, 2 ) as $i => $c ) {
		$h .= '<div class="' . ( $i ? 'animate-float-delay hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 absolute top-1/3 -right-5 max-w-[245px]' : 'animate-float hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 absolute -top-5 -left-6 max-w-[255px]' ) . '">'
			. '<div class="w-11 h-11 rounded-xl ' . ( $i ? 'bg-amber-100 text-rooty-coral' : 'bg-rooty-tealLight text-rooty-teal' ) . ' flex items-center justify-center shrink-0 text-xl"><i class="fa-solid ' . $fa( $c[0] ) . '"></i></div>'
			. '<div><p class="text-xs font-extrabold text-rooty-ocean">' . $e( $c[1] ?? '' ) . '</p><p class="text-[11px] text-slate-500 leading-tight mt-0.5">' . $e( $c[2] ?? '' ) . '</p></div></div>';
	}
	$h .= '</div></div></div></section>';

	// ② 4 trụ cột
	$h .= '<section id="dich-vu" class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'tc' ) . '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">';
	foreach ( (array) $o( 'tc' ) as $i => $c ) {
		$mac = $m['tc'][ $i ]['anh'] ?? $m['hero_anh'];
		$h  .= '<div class="group bg-white rounded-3xl overflow-hidden shadow-card border border-slate-100 hover:-translate-y-1.5 transition-all duration-300 flex flex-col"><div class="relative h-48 overflow-hidden">'
			. '<img src="' . $anh( $c['anh'] ?? '', $mac ) . '" alt="' . esc_attr( $c['tieu_de'] ?? '' ) . '" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">'
			. '<div class="absolute top-3 left-3 bg-rooty-ocean/85 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">' . $e( $c['nhan'] ?? '' ) . '</div></div>'
			. '<div class="p-6 flex-1 flex flex-col justify-between"><div><h3 class="font-sans font-bold text-lg text-rooty-ocean group-hover:text-rooty-teal transition-colors">' . $e( $c['tieu_de'] ?? '' ) . '</h3>'
			. '<p class="text-sm text-slate-600 mt-2.5 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div><div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">'
			. '<span class="text-xs font-bold text-rooty-teal">' . $e( $c['nhan_duoi'] ?? '' ) . '</span><a href="#bao-gia" data-doan-dv="' . esc_attr( $c['dich_vu'] ?? '' ) . '" class="text-xs font-bold text-rooty-coral hover:underline">Tư vấn gói <i class="fa-solid fa-arrow-right ml-1"></i></a></div></div></div>';
	}
	$h .= '</div></div></section>';

	// ③ Gói tour (thẻ dựng sẵn bằng PHP cho máy tìm kiếm đọc được; JS chỉ lọc + mở lịch trình)
	$goi = array();
	foreach ( (array) $o( 'goi' ) as $i => $g ) {
		$goi[] = array(
			'id' => 'goi-' . ( $i + 1 ), 'nhom' => trim( (string) ( $g['nhom'] ?? '' ) ), 'badge' => (string) ( $g['badge'] ?? '' ), 'tieu_de' => (string) ( $g['tieu_de'] ?? '' ),
			'thoi_luong' => (string) ( $g['thoi_luong'] ?? '' ), 'quy_mo' => (string) ( $g['quy_mo'] ?? '' ), 'luu_tru' => (string) ( $g['luu_tru'] ?? '' ), 'gia' => (string) ( $g['gia'] ?? '' ),
			'anh' => ( $g['anh'] ?? '' ) ?: ( $m['goi'][ $i ]['anh'] ?? $m['hero_anh'] ), 'diem_nhan' => array_column( rooty_doan_dong( $g['diem_nhan'] ?? '' ), 0 ),
			'ngay' => array_values( array_filter( array_map( function ( $n ) {
				return is_array( $n ) ? array( 'tieu_de' => (string) ( $n['tieu_de'] ?? '' ), 'noi_dung' => (string) ( $n['noi_dung'] ?? '' ) ) : null;
			}, (array) ( $g['ngay'] ?? array() ) ) ) ),
		);
	}
	$h .= '<section id="goi-tour" class="py-16 lg:py-24 bg-white"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10"><div>'
		. $the( $o( 'goi_the' ) ) . '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( $o( 'goi_h2' ) ) . '</h2>'
		. '<p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl">' . rooty_doan_chu( $o( 'goi_mo_ta' ) ) . '</p></div><div class="flex flex-wrap gap-2" id="tour-filters">';
	foreach ( rooty_doan_dong( $o( 'goi_loc' ) ) as $i => $c ) {
		$so  = 'all' === $c[0] ? count( $goi ) : count( array_filter( $goi, function ( $g ) use ( $c ) {
			return $g['nhom'] === $c[0];
		} ) );
		$h  .= '<button type="button" data-filter="' . esc_attr( $c[0] ) . '" class="filter-btn' . ( $i ? ' px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all' : ' active px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-rooty-teal text-white shadow-sm transition-all' ) . '">'
			. $e( ( $c[1] ?? $c[0] ) . ( 'all' === $c[0] ? ' (' . $so . ')' : '' ) ) . '</button>';
	}
	$h .= '</div></div><div id="tour-packages-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">';
	foreach ( $goi as $g ) {
		$h .= '<div data-nhom="' . esc_attr( $g['nhom'] ) . '" class="bg-white rounded-3xl border border-slate-200/90 shadow-card overflow-hidden flex flex-col justify-between hover:border-rooty-teal/50 hover:-translate-y-1 transition-all duration-300"><div><div class="relative h-52 overflow-hidden">'
			. '<img src="' . esc_url( $g['anh'] ) . '" alt="' . esc_attr( $g['tieu_de'] ) . '" loading="lazy" class="w-full h-full object-cover">'
			. '<div class="absolute top-3 left-3 bg-rooty-ocean/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">' . $e( $g['badge'] ) . '</div>'
			. '<div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm text-rooty-ocean text-xs font-extrabold px-3 py-1 rounded-xl shadow"><i class="fa-solid fa-users text-rooty-teal mr-1"></i> ' . $e( $g['quy_mo'] ) . '</div></div>'
			. '<div class="p-6"><div class="text-xs font-semibold text-rooty-teal mb-1.5 flex items-center gap-1.5"><i class="fa-solid fa-hotel"></i> ' . $e( $g['luu_tru'] ) . '</div>'
			. '<h3 class="font-sans font-bold text-lg text-rooty-ocean leading-snug line-clamp-2">' . $e( $g['tieu_de'] ) . '</h3><ul class="mt-4 space-y-2 text-xs sm:text-sm text-slate-600">';
		foreach ( $g['diem_nhan'] as $d ) {
			$h .= '<li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-rooty-teal text-xs shrink-0"></i><span>' . $e( $d ) . '</span></li>';
		}
		$h .= '</ul></div></div><div class="px-6 pb-6 pt-4 border-t border-slate-100 bg-slate-50/60"><div class="flex items-baseline justify-between mb-4"><span class="text-xs text-slate-500 font-medium">Giá đoàn:</span>'
			. '<span class="rt-gia font-sans font-extrabold text-lg text-rooty-coral">' . $e( $g['gia'] ) . '</span></div><div class="grid grid-cols-2 gap-2.5">'
			. ( $g['ngay'] ? '<button type="button" data-doan-lich="' . esc_attr( $g['id'] ) . '" class="py-2.5 px-3 rounded-xl border border-rooty-teal text-rooty-teal hover:bg-rooty-tealLight font-bold text-xs transition-colors">Xem Lịch Trình Mẫu</button>' : '<span></span>' )
			. '<button type="button" data-doan-chon="' . esc_attr( $g['id'] ) . '" class="py-2.5 px-3 rounded-xl bg-rooty-teal hover:bg-rooty-tealDark text-white font-bold text-xs shadow-sm transition-colors">Báo Giá Đoàn Này</button></div></div></div>';
	}
	$h .= '</div></div></section>';

	// ④ Vì sao chọn
	$h .= '<section id="tai-sao-chon" class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'vs' ) . '<div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">';
	foreach ( (array) $o( 'vs' ) as $c ) {
		$mau = trim( (string) ( $c['mau'] ?? '' ) ); // teal / tealDark / amber — như mẫu: ô 1 xanh ngọc (nhãn cam), ô 2 vàng (nhãn xanh), ô 3–4 xanh đậm
		$o_  = array( 'amber' => array( 'bg-amber-100 text-rooty-coral', 'text-rooty-teal bg-rooty-tealLight' ), 'tealDark' => array( 'bg-rooty-tealLight text-rooty-tealDark', 'text-rooty-tealDark bg-rooty-tealLight' ) )[ $mau ]
			?? array( 'bg-rooty-tealLight text-rooty-teal', 'text-rooty-coral bg-orange-50' );
		$h  .= '<div class="bg-white p-7 sm:p-8 rounded-3xl shadow-soft border border-slate-100 flex gap-5 items-start"><div class="w-14 h-14 rounded-2xl ' . $o_[0] . ' flex items-center justify-center shrink-0 text-2xl"><i class="fa-solid ' . $fa( $c['icon'] ?? '' ) . '"></i></div>'
			. '<div><div class="inline-block text-xs font-bold ' . $o_[1] . ' px-2.5 py-0.5 rounded-md mb-2">' . $e( $c['nhan'] ?? '' ) . '</div>'
			. '<h3 class="font-sans font-bold text-xl text-rooty-ocean">' . $e( $c['tieu_de'] ?? '' ) . '</h3><p class="text-sm text-slate-600 mt-2.5 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div></div>';
	}
	$h .= '</div></div></section>';

	// ⑤ So sánh
	$h2 = explode( '|', (string) $o( 'ss_h2' ), 2 );
	$h .= '<section id="so-sanh" class="py-16 lg:py-24 bg-white border-y border-slate-200/70"><div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"><div class="text-center max-w-3xl mx-auto mb-12">' . $the( $o( 'ss_the' ), 'bg-orange-100 text-rooty-coral' )
		. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( trim( $h2[0] ) ) . ( isset( $h2[1] ) ? ' <span class="text-slate-400 font-normal">vs</span> ' . $e( trim( $h2[1] ) ) : '' ) . '</h2>'
		. '<p class="text-slate-600 mt-3 text-sm sm:text-base">' . rooty_doan_chu( $o( 'ss_mo_ta' ) ) . '</p></div><div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch">'
		. '<div class="rounded-3xl bg-slate-50 border border-slate-200 p-7 sm:p-8 flex flex-col justify-between"><div><div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-200"><div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-lg"><i class="fa-solid fa-triangle-exclamation"></i></div>'
		. '<div><h3 class="font-sans font-bold text-lg sm:text-xl text-slate-800">' . $e( $o( 'ss_trai_tieu_de' ) ) . '</h3><p class="text-xs text-slate-500">' . $e( $o( 'ss_trai_phu' ) ) . '</p></div></div><ul class="space-y-4 text-sm text-slate-600">';
	foreach ( preg_split( '/\r?\n/', (string) $o( 'ss_trai' ), -1, PREG_SPLIT_NO_EMPTY ) as $d ) {
		$h .= '<li class="flex items-start gap-3"><i class="fa-solid fa-circle-xmark text-rose-500 mt-1 shrink-0"></i><span>' . $y( trim( $d ) ) . '</span></li>';
	}
	$h .= '</ul></div></div><div class="rounded-3xl bg-gradient-to-br from-rooty-ocean to-rooty-tealDark text-white p-7 sm:p-8 shadow-2xl border-2 border-rooty-teal relative overflow-hidden flex flex-col justify-between">'
		. ( '' !== trim( (string) $o( 'ss_phai_nhan' ) ) ? '<div class="absolute top-4 right-4 bg-rooty-amber text-rooty-ocean text-[11px] font-extrabold uppercase px-3 py-1 rounded-full">' . $e( $o( 'ss_phai_nhan' ) ) . '</div>' : '' )
		. '<div><div class="flex items-center gap-3 pb-5 mb-6 border-b border-white/15"><div class="w-11 h-11 rounded-2xl bg-rooty-teal text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-crown text-rooty-amber"></i></div>'
		. '<div><h3 class="font-sans font-bold text-lg sm:text-xl text-white">' . $e( $o( 'ss_phai_tieu_de' ) ) . '</h3><p class="text-xs text-rooty-tealLight">' . $e( $o( 'ss_phai_phu' ) ) . '</p></div></div><ul class="space-y-4 text-sm text-slate-100">';
	foreach ( preg_split( '/\r?\n/', (string) $o( 'ss_phai' ), -1, PREG_SPLIT_NO_EMPTY ) as $d ) {
		$h .= '<li class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-rooty-tealBorder mt-1 shrink-0"></i><span>' . $y( trim( $d ) ) . '</span></li>';
	}
	$h .= '</ul></div><div class="mt-8 pt-5 border-t border-white/15"><a href="#bao-gia" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 text-white font-bold text-sm shadow-glow transition-all"><span>'
		. $e( $o( 'ss_nut' ) ) . '</span><i class="fa-solid fa-arrow-right"></i></a></div></div></div></div></section>';

	// ⑥ Checklist
	$h .= '<section class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'cl' ) . '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">';
	foreach ( (array) $o( 'cl' ) as $c ) {
		$h .= '<div class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-rooty-teal transition-all shadow-sm"><div class="w-11 h-11 rounded-xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-lg mb-4"><i class="fa-solid ' . $fa( $c['icon'] ?? '' ) . '"></i></div>'
			. '<h3 class="font-sans font-bold text-base text-rooty-ocean">' . $e( $c['tieu_de'] ?? '' ) . '</h3><p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div>';
	}
	$h .= '</div></div></section>';

	// ⑦ Báo giá + form (gửi qua Contact Form 7)
	$uoc = array();
	$g   = function ( $n ) {
		return get_field( 'rt_doan_' . $n, ROOTY_DOAN_TRANG );
	};
	if ( $g( 'uoc_bat' ) && (int) $g( 'uoc_tu' ) > 0 ) { // chưa bật / chưa có giá gốc → ẩn ô ước tính
		$uoc['gốc'] = array( (int) $g( 'uoc_tu' ), max( (int) $g( 'uoc_tu' ), (int) $g( 'uoc_den' ) ) );
		foreach ( (array) $g( 'uoc_cong' ) as $c ) {
			if ( is_array( $c ) && '' !== (string) ( $c['muc'] ?? '' ) ) {
				$uoc[ (string) $c['muc'] ] = array( (int) ( $c['tu'] ?? 0 ), (int) ( ( $c['den'] ?? '' ) !== '' ? $c['den'] : ( $c['tu'] ?? 0 ) ) );
			}
		}
	}
	$tel = preg_replace( '/[^\d+]/', '', (string) $o( 'bg_hotline' ) );
	$h  .= '<section id="bao-gia" class="py-16 lg:py-24 bg-white relative overflow-hidden"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="bg-gradient-to-br from-rooty-ocean via-rooty-oceanLight to-rooty-tealDark rounded-[2rem] shadow-2xl overflow-hidden border border-white/10"><div class="grid grid-cols-1 lg:grid-cols-12">'
		. '<div class="lg:col-span-5 p-8 sm:p-10 lg:p-12 text-white flex flex-col justify-between bg-rooty-ocean/40"><div>'
		. '<span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-rooty-amber/20 text-rooty-amber font-bold text-xs uppercase tracking-wider mb-4 border border-rooty-amber/30"><i class="fa-solid fa-bolt"></i> ' . $e( $o( 'bg_the' ) ) . '</span>'
		. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl leading-tight">' . $e( $o( 'bg_h2' ) ) . '</h2><p class="text-slate-300 mt-4 text-sm sm:text-base leading-relaxed">' . rooty_doan_chu( $o( 'bg_mo_ta' ) ) . '</p>'
		. ( isset( $uoc['gốc'] ) ? '<div class="mt-7 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15"><div class="flex items-center justify-between text-xs text-rooty-tealLight font-semibold uppercase tracking-wider"><span>' . $e( $o( 'bg_uoc_tieu_de' ) ) . '</span><span class="bg-rooty-tealBorder/20 text-rooty-tealBorder px-2 py-0.5 rounded">' . $e( $o( 'bg_uoc_nhan' ) ) . '</span></div>'
			. '<div id="live-estimate-price" class="font-sans font-extrabold text-2xl sm:text-3xl text-rooty-amber mt-1.5"></div><p id="live-estimate-desc" class="text-xs text-slate-300 mt-1.5"></p></div>' : '' )
		. '</div><div class="mt-8 pt-6 border-t border-white/15 space-y-3 text-sm">'
		. '<div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-rooty-teal flex items-center justify-center shrink-0"><i class="fa-solid fa-phone-volume text-white"></i></div><div><p class="text-xs text-slate-300">' . $e( $o( 'bg_hotline_nhan' ) ) . '</p><a href="tel:' . esc_attr( $tel ) . '" class="font-bold text-base text-white hover:text-rooty-amber">' . $e( $o( 'bg_hotline' ) ) . '</a></div></div>'
		. '<div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-rooty-teal flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot text-white"></i></div><div><p class="text-xs text-slate-300">' . $e( $o( 'bg_dia_chi_nhan' ) ) . '</p><p class="font-semibold text-white">' . $e( $o( 'bg_dia_chi' ) ) . '</p></div></div>'
		. '</div></div><div class="lg:col-span-7 bg-white p-8 sm:p-10 lg:p-12"><form id="proposal-form" class="space-y-5" novalidate>'
		. '<div class="flex items-center justify-between border-b border-slate-100 pb-4"><h3 class="font-sans font-bold text-lg sm:text-xl text-rooty-ocean">' . $e( $o( 'f_tieu_de' ) ) . '</h3><span id="selected-package-badge" class="hidden text-xs font-bold bg-rooty-tealLight text-rooty-teal px-3 py-1 rounded-full"></span></div>'
		. '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2" for="group-size">1. Quy mô đoàn dự kiến *</label>'
		. '<select id="group-size" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm font-semibold text-slate-800 outline-none transition-all">';
	foreach ( rooty_doan_dong( $o( 'f_quy_mo' ) ) as $c ) {
		$h .= '<option value="' . esc_attr( $c[0] ) . '"' . ( 'chọn' === ( $c[2] ?? '' ) ? ' selected' : '' ) . '>' . $e( $c[1] ?? $c[0] ) . '</option>';
	}
	$nut = function ( $k, $lop, $id, $cot ) use ( $o, $e ) {
		$r   = rooty_doan_dong( $o( $k ) );
		$cho = '';
		$s   = '<div class="grid ' . $cot . ' gap-2" id="' . $id . '-selector">';
		foreach ( $r as $c ) {
			$on  = in_array( 'chọn', $c, true );
			$cho = $on ? $c[0] : $cho;
			$s  .= '<button type="button" data-val="' . esc_attr( $c[0] ) . '" class="' . $lop . ( $on ? ' active py-3 px-2 rounded-xl border-2 border-rooty-teal bg-rooty-tealLight text-rooty-teal text-xs sm:text-sm font-bold transition-all' : ' py-3 px-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 hover:border-rooty-teal transition-all' ) . '">'
				. $e( isset( $c[1] ) && 'chọn' !== $c[1] ? $c[1] : $c[0] ) . '</button>';
		}
		return $s . '</div><input type="hidden" id="' . $id . '-input" value="' . esc_attr( $cho ?: ( $r[0][0] ?? '' ) ) . '">';
	};
	$h .= '</select></div><div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">2. Thời gian dự kiến *</label>' . $nut( 'f_thoi_gian', 'dur-btn', 'duration', 'grid-cols-3' ) . '</div></div>'
		. '<div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">3. Hạng lưu trú mong muốn *</label>' . $nut( 'f_luu_tru', 'hotel-btn', 'hotel', 'grid-cols-3' ) . '</div>'
		. '<div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">4. Hạng mục cần tổ chức kèm theo</label><div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">';
	foreach ( rooty_doan_dong( $o( 'f_hang_muc' ) ) as $c ) {
		$h .= '<label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-rooty-tealLight/40 cursor-pointer text-xs sm:text-sm font-semibold text-slate-700"><input type="checkbox" value="' . esc_attr( $c[0] ) . '"' . ( 'chọn' === ( $c[1] ?? '' ) ? ' checked' : '' ) . ' class="service-cb w-4 h-4 accent-rooty-teal rounded"><span>' . $e( $c[0] ) . '</span></label>';
	}
	$h .= '</div></div><div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-1">'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="contact-name">Họ &amp; Tên Anh/Chị *</label><input type="text" id="contact-name" required autocomplete="name" placeholder="VD: Chị Lan Anh (HR)" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="contact-phone">Số điện thoại / Zalo *</label><input type="tel" id="contact-phone" required autocomplete="tel" placeholder="0909 xxx xxx" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="company-name">Tên Doanh Nghiệp *</label><input type="text" id="company-name" required autocomplete="organization" placeholder="VD: Công ty ABC" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '</div><p id="rt-doan-loi" class="hidden text-sm font-semibold text-rose-600"></p></form>'
		. '<div class="rt-doan-cf7">' . do_shortcode( '[contact-form-7 id="' . (int) $o( 'cf7' ) . '"]' ) . '</div>'
		. '<button type="submit" form="proposal-form" class="mt-5 w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 text-white font-bold text-base shadow-glow transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2.5"><i class="fa-solid fa-paper-plane"></i><span>' . $e( $o( 'f_nut' ) ) . '</span></button>'
		. '<p class="text-center text-xs text-slate-400 mt-3"><i class="fa-solid fa-lock mr-1"></i> ' . $e( $o( 'f_bao_mat' ) ) . '</p>'
		. '</div></div></div></div></section>';

	// Hộp lịch trình mẫu + hộp thông báo (như mẫu)
	$h .= '<div id="itinerary-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-rooty-ocean/75 backdrop-blur-sm"><div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">'
		. '<div class="p-6 bg-gradient-to-r from-rooty-ocean to-rooty-teal text-white flex items-start justify-between gap-4"><div><span id="modal-tour-badge" class="inline-block text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full mb-1.5"></span><h3 id="modal-tour-title" class="font-sans font-extrabold text-lg sm:text-xl leading-snug"></h3></div>'
		. '<button type="button" data-doan-dong aria-label="Đóng" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white shrink-0 transition-colors"><i class="fa-solid fa-xmark"></i></button></div>'
		. '<div class="p-6 overflow-y-auto space-y-5 flex-1"><div class="grid grid-cols-3 gap-3 p-3.5 rounded-2xl bg-rooty-sand border border-slate-200/80 text-center">'
		. '<div><p class="text-[11px] text-slate-500 font-semibold">Thời lượng</p><p id="modal-tour-duration" class="text-xs sm:text-sm font-extrabold text-rooty-ocean mt-0.5"></p></div>'
		. '<div class="border-x border-slate-200"><p class="text-[11px] text-slate-500 font-semibold">Quy mô phù hợp</p><p id="modal-tour-size" class="text-xs sm:text-sm font-extrabold text-rooty-ocean mt-0.5"></p></div>'
		. '<div><p class="text-[11px] text-slate-500 font-semibold">Giá tham khảo</p><p id="modal-tour-price" class="rt-gia text-xs sm:text-sm font-extrabold text-rooty-coral mt-0.5"></p></div></div>'
		. '<div id="modal-tour-days" class="space-y-4"></div><div class="p-4 rounded-2xl bg-rooty-tealLight/60 border border-rooty-teal/20 text-xs text-rooty-ocean">' . rooty_doan_chu( $o( 'goi_luu_y' ) ) . '</div></div>'
		. '<div class="p-5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3"><button type="button" data-doan-dong class="w-full sm:w-auto px-5 py-3 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200/70 transition-colors">Đóng lại</button>'
		. '<button type="button" id="modal-select-tour-btn" class="w-full sm:w-auto px-6 py-3 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 shadow-md transition-all flex items-center justify-center gap-2"><i class="fa-solid fa-check-circle"></i><span>Chọn Gói Này Để Nhận Báo Giá</span></button></div></div></div>'
		. '<div id="feedback-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-rooty-ocean/75 backdrop-blur-sm"><div class="bg-white rounded-3xl max-w-md w-full p-7 text-center shadow-2xl">'
		. '<div id="feedback-icon" class="w-16 h-16 rounded-2xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-3xl mx-auto mb-4"><i class="fa-solid fa-circle-check"></i></div>'
		. '<h3 id="feedback-title" class="font-sans font-extrabold text-xl text-rooty-ocean"></h3><p id="feedback-message" class="text-sm text-slate-600 mt-2.5 leading-relaxed"></p>'
		. '<div id="feedback-summary" class="mt-4 p-4 rounded-2xl bg-rooty-sand border border-slate-200 text-left text-xs text-slate-700 space-y-1.5"></div><div class="mt-6 flex flex-col gap-2.5">'
		. '<a id="feedback-zalo" href="' . esc_url( $o( 'bg_zalo' ) ) . '" target="_blank" rel="noopener" class="hidden w-full py-3 rounded-xl font-bold text-sm text-white bg-rooty-teal hover:bg-rooty-tealDark transition-colors">Chat Zalo ngay</a>'
		. '<a href="tel:' . esc_attr( $tel ) . '" class="w-full py-3 rounded-xl font-bold text-sm text-white bg-rooty-coral hover:bg-orange-600 transition-colors"><i class="fa-solid fa-phone mr-1.5"></i> Gọi Ngay Chuyên Viên: ' . $e( $o( 'bg_hotline' ) ) . '</a>'
		. '<button type="button" data-doan-dong class="w-full py-2.5 rounded-xl font-bold text-xs text-slate-500 hover:bg-slate-100">Đóng thông báo</button></div></div></div>';

	$cfg = array(
		'goi' => $goi, 'uoc' => $uoc,
		'xong_tieu_de' => (string) $o( 'f_xong_tieu_de' ), 'xong' => (string) $o( 'f_xong' ), 'xong_uu_dai' => (string) $o( 'f_xong_uu_dai' ),
		'zalo_tieu_de' => (string) $o( 'zalo_tieu_de' ), 'zalo_mo_ta' => (string) $o( 'zalo_mo_ta' ), 'zalo_dong' => array_map( function ( $d ) {
			return implode( ' | ', $d );
		}, rooty_doan_dong( $o( 'zalo_dong' ) ) ),
	);
	return $h . '<script type="application/json" id="rt-doan-cfg">' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . '</script></div>';
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page( ROOTY_DOAN_TRANG ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	if ( ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) || ( ! $xem && ! get_field( 'rt_doan_bat', ROOTY_DOAN_TRANG ) ) ) {
		return;
	}
	if ( ! get_field( 'rt_doan_bat', ROOTY_DOAN_TRANG ) ) { // link xem thử khi chưa bật: không cho Google lập chỉ mục
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	add_action( 'wp_head', function () {
		echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">' . "\n"
			. '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n"; // phông như mẫu
	}, 20 );
	get_header();
	echo rooty_doan_trang(); // phpcs:ignore — đã escape từng ô
	?>
<style id="rt-doan-css">
<?php echo <<<'RTDOAN'
/*CSS*/
RTDOAN;
?>
</style>
<script id="rt-doan-js">
<?php echo <<<'RTDOAN'
/*JS*/
RTDOAN;
?>
</script>
	<?php
	get_footer();
	exit;
} );
