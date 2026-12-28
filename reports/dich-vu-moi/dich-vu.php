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

/** Nối danh sách khách sạn với trang chi tiết khách sạn (snippet #88156, loại nội dung khach_san) — chị Hân 28/12/2026:
 * thẻ lấy ảnh đầu + «Giá từ» của trang chi tiết, bấm mở trang chi tiết; khách sạn chỉ có trang chi tiết (vd Routine) được thêm vào danh sách.
 * Khách chỉ thấy trang đã đăng; người quản trị đang đăng nhập thấy cả bản nháp (mở bằng link xem trước) để duyệt. */
function rooty_dv_ks_noi( $out ) {
	if ( ! post_type_exists( 'khach_san' ) || ! function_exists( 'get_field' ) ) {
		return $out;
	}
	$xem = current_user_can( 'edit_posts' );
	$ds  = array();
	foreach ( get_posts( array( 'post_type' => 'khach_san', 'post_status' => $xem ? array( 'publish', 'draft', 'pending' ) : 'publish', 'numberposts' => -1 ) ) as $p ) {
		$ma = (string) get_post_meta( $p->ID, 'ks_ma', true );
		$ds[ '' !== $ma ? $ma : $p->post_title ] = $p;
	}
	$them = function ( $p, $h ) {
		$anh   = (array) get_field( 'ks_anh', $p->ID );
		$phong = array_filter( (array) get_field( 'ks_phong', $p->ID ), 'is_array' );
		if ( ! empty( $anh[0]['sizes']['medium_large'] ) ) {
			$h['img'] = $anh[0]['sizes']['medium_large'];
		} elseif ( ! empty( $anh[0]['url'] ) ) {
			$h['img'] = $anh[0]['url'];
		}
		$gia = function_exists( 'rooty_ks_gia_tu' ) ? array_filter( array_map( 'rooty_ks_gia_tu', $phong ) ) : array();
		$h['gia'] = $gia ? min( $gia ) : 0;
		$h['url'] = 'publish' === $p->post_status ? get_permalink( $p ) : get_preview_post_link( $p );
		$h['nhap'] = 'publish' !== $p->post_status;
		return $h;
	};
	$co = array();
	foreach ( $out as $i => $h ) {
		if ( isset( $ds[ $h['name'] ] ) ) {
			$out[ $i ] = $them( $ds[ $h['name'] ], $h );
			$co[ $h['name'] ] = 1;
		}
	}
	foreach ( $ds as $ma => $p ) { // khách sạn chỉ có trang chi tiết
		if ( isset( $co[ $ma ] ) ) {
			continue;
		}
		$g      = function ( $k ) use ( $p ) {
			return get_field( 'ks_' . $k, $p->ID );
		};
		$sao    = (int) $g( 'sao' );
		$travel = array();
		foreach ( rooty_dv_dong( $g( 'di_chuyen' ) ) as $d ) {
			$x = array_map( 'trim', explode( '|', $d ) );
			if ( isset( $x[1] ) && (int) $x[1] > 0 ) {
				$travel[ $x[0] ] = (int) $x[1];
			}
		}
		$out[] = $them( $p, array(
			'id' => 'kp' . $p->ID, 'name' => $ma, 'stars' => $sao, 'starType' => $sao ? $sao . ' Sao' : 'Khách sạn',
			'area' => (string) $g( 'khu' ), 'address' => (string) $g( 'dia_chi' ),
			'rooms' => array_values( array_filter( array_map( function ( $r ) {
				return is_array( $r ) ? trim( (string) ( $r['ten'] ?? '' ) ) : '';
			}, (array) $g( 'phong' ) ) ) ),
			'amenities' => array_slice( rooty_dv_dong( $g( 'tien_ich' ) ), 0, 4 ), 'breakfast' => (string) $g( 'an_sang' ),
			'checkin' => (string) $g( 'nhan_phong' ), 'checkout' => (string) $g( 'tra_phong' ), 'travel' => (object) $travel,
			'cancel' => (string) $g( 'huy' ), 'top' => (bool) $g( 'uu_tien' ), 'img' => '',
		) );
	}
	return $out;
}

/** Bảng giá xe công ty từ 01/01/2027 (wiki NCC.4 · «Giá xe Cty từ 1.1.2027» — 1 giá duy nhất Sale báo khách; chị Hân 26/12/2026: «lấy xe của công ty thôi»). */
function rooty_dv_xe_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDV'
/*XEMAU*/
RTDV
			, true ) ?: array();
	}
	return $m;
}

/** Bảng giá xe đưa ra trang: CMS trước, trống thì dùng bảng wiki. */
function rooty_dv_xe() {
	$m    = rooty_dv_xe_mau();
	$g    = function ( $k ) {
		return function_exists( 'get_field' ) ? get_field( 'rt_dv_xe_' . $k, ROOTY_DV_TRANG ) : null;
	};
	$rows = $g( 'nhom' );
	$nhom = array();
	if ( $rows ) {
		foreach ( (array) $rows as $r ) {
			if ( ! is_array( $r ) || '' === trim( (string) ( $r['ten'] ?? '' ) ) ) {
				continue;
			}
			$dong = array();
			foreach ( (array) ( $r['dong'] ?? array() ) as $d ) {
				if ( is_array( $d ) && '' !== trim( (string) ( $d['khu'] ?? '' ) ) ) {
					$dong[] = array( 'khu' => trim( $d['khu'] ), 'g7' => (int) ( $d['g7'] ?? 0 ), 'g16' => (int) ( $d['g16'] ?? 0 ), 'g29' => (int) ( $d['g29'] ?? 0 ), 'g45' => (int) ( $d['g45'] ?? 0 ) );
				}
			}
			$nhom[] = array( 'ten' => trim( $r['ten'] ), 'don_vi' => trim( (string) ( $r['don_vi'] ?? '' ) ) ?: 'chuyến', 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ), 'dong' => $dong );
		}
	}
	return array(
		'tu'   => (string) ( $g( 'tu' ) ?: ( $m['ap_dung_tu'] ?? '' ) ),
		'ghi'  => trim( (string) ( $g( 'ghi' ) ?: ( $m['ghi_chung'] ?? '' ) ) ),
		'khu'  => trim( (string) ( $g( 'khu' ) ?: ( $m['khu_mo_ta'] ?? '' ) ) ),
		'nhom' => $nhom ?: ( $m['nhom'] ?? array() ),
	);
}

/** Khối «Combo nổi bật» ở trang Tổng quan (chị Hân 26/12/2026): lấy 1 combo đang bán trên web — tên, giá, giá gạch, link đúng sản phẩm. */
function rooty_dv_combo() {
	$g   = function ( $k ) {
		return function_exists( 'get_field' ) ? get_field( 'rt_dv_combo_' . $k, ROOTY_DV_TRANG ) : null;
	};
	$id  = (int) ( $g( 'sp' ) ?: 64105 );
	$sp  = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	if ( ! $sp || 'publish' !== get_post_status( $id ) ) {
		return null;
	}
	$gia = (int) $sp->get_price();
	$goc = (int) $sp->get_regular_price();
	$mo  = trim( (string) $g( 'mo_ta' ) );
	if ( '' === $mo ) {
		$mo = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $id ) ), 45, '…' );
	}
	$dong = function ( $s ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) $s ) ), 'strlen' ) );
	};
	return array(
		'ten' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), 'url' => get_permalink( $id ), 'gia' => $gia, 'goc' => $goc > $gia ? $goc : 0,
		'nhan' => trim( (string) $g( 'nhan' ) ) ?: 'Combo 3N2Đ đang bán trên Rooty Trip', 'mo_ta' => $mo, 'nhan_gia' => trim( (string) $g( 'nhan_gia' ) ) ?: 'Giá combo / 1 khách',
		'o' => array_map( function ( $d ) {
			$p = array_map( 'trim', explode( '|', $d, 2 ) );
			return array( $p[0], $p[1] ?? '' );
		}, $dong( $g( 'o' ) ) ),
		'ds' => $dong( $g( 'ds' ) ), 'nut' => trim( (string) $g( 'nut' ) ) ?: 'Xem & Đặt Combo',
	);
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
			array( 'key' => 'field_rtdv_tab_xe', 'label' => '③ Thuê xe (giá xe công ty)', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'xe_tu', 'Bảng giá áp dụng cho ngày đi từ', 'date_picker', $w( 30 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'default_value' => '20270101',
				'instructions' => 'Khách chọn ngày đón trước mốc này: trang ghi «Liên hệ báo giá» thay cho cước tạm tính.' ) ),
			$f( 'xe_ghi', 'Ghi chú dưới cước tạm tính', 'textarea', $w( 70 ) + array( 'rows' => 3, 'new_lines' => '', 'instructions' => 'Trống = ghi chú mặc định (chưa gồm tip, phụ thu trước 6h / sau 22h, hết xe công ty Rooty báo giá lại).' ) ),
			$f( 'xe_khu', 'Khu đón gồm những chỗ nào (mỗi dòng: khu | địa điểm)', 'textarea', array( 'rows' => 4, 'new_lines' => '' ) ),
			$f( 'xe_nhom', 'Bảng giá theo tuyến (VNĐ / xe; ô trống hoặc 0 = «Liên hệ báo giá»)', 'repeater', array(
				'layout' => 'block', 'button_label' => 'Thêm tuyến', 'collapsed' => 'field_rtdv_xe__ten',
				'instructions' => 'Trống = dùng bảng «Giá xe Cty từ 1.1.2027» trong wiki NCC.4 (bấm «Nạp bảng giá xe công ty» ở đầu trang để sửa trong ô). Chỉ giá xe công ty — không nhập giá Net nhà xe ngoài.',
				'sub_fields' => array(
					array( 'key' => 'field_rtdv_xe__ten', 'name' => 'ten', 'label' => 'Tên tuyến (nút trên trang)', 'type' => 'text', 'wrapper' => array( 'width' => '50' ) ),
					array( 'key' => 'field_rtdv_xe__don_vi', 'name' => 'don_vi', 'label' => 'Đơn vị (lượt / chuyến / gói)', 'type' => 'text', 'wrapper' => array( 'width' => '15' ) ),
					array( 'key' => 'field_rtdv_xe__ghi', 'name' => 'ghi', 'label' => 'Ghi chú tuyến', 'type' => 'text', 'wrapper' => array( 'width' => '35' ) ),
					array( 'key' => 'field_rtdv_xe__dong', 'name' => 'dong', 'label' => 'Giá theo khu đón', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm khu',
						'sub_fields' => array(
							array( 'key' => 'field_rtdv_xe_dong__khu', 'name' => 'khu', 'label' => 'Khu đón', 'type' => 'text' ),
							array( 'key' => 'field_rtdv_xe_dong__g7', 'name' => 'g7', 'label' => 'Xe 7 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g16', 'name' => 'g16', 'label' => 'Xe 16 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g29', 'name' => 'g29', 'label' => 'Xe 29 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g45', 'name' => 'g45', 'label' => 'Xe 45 chỗ', 'type' => 'number' ),
						) ),
				),
			) ),
			array( 'key' => 'field_rtdv_tab_combo', 'label' => '④ Combo nổi bật', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'combo_sp', 'Combo hiện ở khối «Combo nổi bật» (trang Tổng quan)', 'post_object', $w( 50 ) + array( 'post_type' => array( 'product' ), 'return_format' => 'id', 'allow_null' => 1, 'ui' => 1,
				'instructions' => 'Tên, giá, giá gạch, link lấy đúng sản phẩm đang bán (trống = Combo 3N2Đ Địa Trung Hải Show Symphony #64105). Sản phẩm ngưng / nháp → khối tự ẩn.' ) ),
			$f( 'combo_nhan', 'Nhãn cam trên tiêu đề', 'text', $w( 50 ) + array( 'placeholder' => 'Combo 3N2Đ đang bán trên Rooty Trip' ) ),
			$f( 'combo_mo_ta', 'Mô tả (trống = mô tả ngắn của sản phẩm)', 'textarea', array( 'rows' => 3, 'new_lines' => '' ) ),
			$f( 'combo_o', 'Ô thông tin dưới mô tả (mỗi dòng: nhãn | nội dung — vd «Lưu trú | 2 đêm Địa Trung Hải»); trống = không hiện', 'textarea', $w( 50 ) + array( 'rows' => 3, 'new_lines' => '' ) ),
			$f( 'combo_ds', 'Dòng tích xanh dưới giá (mỗi dòng một ý); trống = không hiện', 'textarea', $w( 50 ) + array( 'rows' => 3, 'new_lines' => '' ) ),
			$f( 'combo_nhan_gia', 'Chữ trên giá', 'text', $w( 50 ) + array( 'placeholder' => 'Giá combo / 1 khách' ) ),
			$f( 'combo_nut', 'Chữ nút', 'text', $w( 50 ) + array( 'placeholder' => 'Xem & Đặt Combo' ) ),
			array( 'key' => 'field_rtdv_tab_form', 'label' => '⑤ Form yêu cầu', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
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
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè danh sách đã có</label></p></form>'
		. '<form method="post"><p>' . ( get_field( 'rt_dv_xe_nhom', ROOTY_DV_TRANG ) ? '' : 'Bảng giá thuê xe đang dùng bảng «Giá xe Cty từ 1.1.2027» (wiki NCC.4, chưa có trong ô). ' )
		. wp_nonce_field( 'rooty_dv_nap', '_rtdv', true, false ) . '<input type="hidden" name="rooty_dv_nap_xe" value="1"><button class="button">Nạp bảng giá xe công ty</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè bảng đã có</label></p></form></div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_dv_nap_xe'] ) || ! current_user_can( 'edit_page', ROOTY_DV_TRANG ) || ! check_admin_referer( 'rooty_dv_nap', '_rtdv' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( ! empty( $_POST['ghi_de'] ) || ! get_field( 'rt_dv_xe_nhom', ROOTY_DV_TRANG ) ) {
		$rows = array();
		foreach ( (array) ( rooty_dv_xe_mau()['nhom'] ?? array() ) as $n ) {
			$rows[] = array(
				'field_rtdv_xe__ten' => $n['ten'], 'field_rtdv_xe__don_vi' => $n['don_vi'], 'field_rtdv_xe__ghi' => $n['ghi'],
				'field_rtdv_xe__dong' => array_map( function ( $d ) {
					return array( 'field_rtdv_xe_dong__khu' => $d['khu'], 'field_rtdv_xe_dong__g7' => $d['g7'] ?: '', 'field_rtdv_xe_dong__g16' => $d['g16'] ?: '', 'field_rtdv_xe_dong__g29' => $d['g29'] ?: '', 'field_rtdv_xe_dong__g45' => $d['g45'] ?: '' );
				}, (array) $n['dong'] ),
			);
		}
		update_field( 'field_rtdv_xe_nhom', $rows, ROOTY_DV_TRANG );
		$m = rooty_dv_xe_mau();
		update_field( 'field_rtdv_xe_khu', $m['khu_mo_ta'] ?? '', ROOTY_DV_TRANG );
	}
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DV_TRANG . '&action=edit' ) );
	exit;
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
<script>window.RT_DV_KS = <?php echo wp_json_encode( rooty_dv_ks_noi( rooty_dv_ks() ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;
window.RT_DV_COMBO = <?php echo wp_json_encode( rooty_dv_combo(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;
window.RT_DV_XE = <?php echo wp_json_encode( rooty_dv_xe(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;</script>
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
