<?php
/* ===================================================================================================
 * Rooty · Trang chi tiết khách sạn (chị Hân 26/12/2026) — snippet riêng, loại nội dung «Khách sạn» (khach_san), URL /khach-san/<slug>/.
 * - Giao diện: mẫu chị gửi 26/12/2026 (header + 5 ảnh + mục + hạng phòng + tiện ích + khung yêu cầu báo giá bên phải).
 * - Dữ liệu: wiki «KHÁCH SẠN · Thông Tin KS Chi Tiết» (qua danh sách khách sạn của trang Dịch vụ) + ô CMS từng khách sạn (ảnh, mô tả, chi tiết hạng phòng…).
 *   Không giá, không giá gạch, không «cam kết rẻ hơn», «5 phút», «24/7» khi chưa có nguồn; ô trống thì ẩn phần đó.
 * - Luật trang hàng loạt (CLAUDE.md): làm 1–3 trang mẫu (nháp) cho chị duyệt trước, mỗi đợt ≤ 20 trang.
 * - Form gửi qua Contact Form 7 (#83196 như trang Dịch vụ), đặt phòng = gửi yêu cầu chờ Rooty xác nhận.
 * =================================================================================================== */

add_action( 'init', function () {
	register_post_type( 'khach_san', array(
		'labels'       => array( 'name' => 'Khách sạn', 'singular_name' => 'Khách sạn', 'add_new_item' => 'Thêm khách sạn', 'edit_item' => 'Sửa khách sạn', 'menu_name' => 'Khách sạn (trang chi tiết)' ),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'khach-san', 'with_front' => false ),
		'menu_icon'    => 'dashicons-building',
		'menu_position'=> 26,
		'supports'     => array( 'title', 'thumbnail', 'revisions' ),
		'show_in_rest' => true,
	) );
	if ( '1' !== get_option( 'rooty_ks_rewrite' ) ) { // đường dẫn /khach-san/… chạy ngay lần đầu, không phải vào Cài đặt › Đường dẫn
		flush_rewrite_rules( false );
		update_option( 'rooty_ks_rewrite', '1' );
	}
} );

/* ---------- CMS từng khách sạn ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f = function ( $k, $l, $t = 'text', $x = array() ) {
		return array_merge( array( 'key' => 'field_rtks_' . $k, 'name' => 'ks_' . $k, 'label' => $l, 'type' => $t ), $x );
	};
	$w = function ( $n ) {
		return array( 'wrapper' => array( 'width' => (string) $n ) );
	};
	$ta = array( 'rows' => 4, 'new_lines' => '' );
	acf_add_local_field_group( array(
		'key'      => 'group_rtks',
		'title'    => 'Rooty · Trang chi tiết khách sạn',
		'position' => 'acf_after_title',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'khach_san' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtks_tab_1', 'label' => '① Thông tin chính', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'sao', 'Hạng sao (0 = căn hộ)', 'number', $w( 15 ) + array( 'min' => 0, 'max' => 5 ) ),
			$f( 'khu', 'Khu vực', 'select', $w( 25 ) + array( 'choices' => array( 'Dương Đông' => 'Dương Đông', 'Bãi Trường' => 'Bãi Trường', 'An Thới / Địa Trung Hải' => 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl' => 'Bắc Đảo / Vinpearl' ) ) ),
			$f( 'uu_tien', 'Nhãn «Rooty ưu tiên đặt»', 'true_false', $w( 20 ) + array( 'ui' => 1 ) ),
			$f( 'dia_chi', 'Địa chỉ', 'text', $w( 40 ) ),
			$f( 'ban_do', 'Link Google Maps (nút «Xem trên bản đồ» + khung bản đồ)', 'url', $w( 60 ) ),
			$f( 'noi_bat', 'Điểm nổi bật dưới tên (mỗi dòng một ý; trống = ăn sáng + tiện ích)', 'textarea', $w( 40 ) + $ta ),
			$f( 'anh', 'Ảnh (ảnh đầu = ảnh lớn; 5 ảnh hiện ở đầu trang). Chỉ dùng ảnh Rooty / khách sạn cho phép.', 'gallery', array( 'return_format' => 'array', 'preview_size' => 'thumbnail', 'insert' => 'append' ) ),
			$f( 'anh_goc', 'Thư mục ảnh gốc của khách sạn (Drive, chỉ để đội tải ảnh — không hiện ngoài trang; tránh thư mục «Do Not Use»)', 'url', array() ),
			$f( 'mo_ta', 'Giới thiệu (trống = câu tự ghép từ thông tin bên dưới)', 'textarea', array( 'rows' => 6, 'new_lines' => 'wpautop' ) ),
			array( 'key' => 'field_rtks_tab_2', 'label' => '② Hạng phòng', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'phong', 'Hạng phòng (ô «Giá từ» trống = hiện «Liên hệ báo giá»)', 'repeater', array(
				'layout' => 'block', 'button_label' => 'Thêm hạng phòng', 'collapsed' => 'field_rtks_phong__ten',
				'sub_fields' => array(
					array( 'key' => 'field_rtks_phong__ten', 'name' => 'ten', 'label' => 'Tên hạng phòng', 'type' => 'text', 'wrapper' => array( 'width' => '40' ) ),
					array( 'key' => 'field_rtks_phong__anh', 'name' => 'anh', 'label' => 'Ảnh phòng (khoảng 5 ảnh; ảnh đầu hiện trên thẻ)', 'type' => 'gallery', 'return_format' => 'array', 'preview_size' => 'thumbnail', 'insert' => 'append', 'max' => 8, 'wrapper' => array( 'width' => '20' ) ),
					array( 'key' => 'field_rtks_phong__thong_so', 'name' => 'thong_so', 'label' => 'Thông số (diện tích · sức chứa · giường…)', 'type' => 'text', 'wrapper' => array( 'width' => '40' ) ),
					array( 'key' => 'field_rtks_phong__gia', 'name' => 'gia', 'label' => 'Giá từ (VNĐ/đêm, đã gồm thuế phí — giá bán công khai; trống = «Liên hệ báo giá»)', 'type' => 'number', 'min' => 0, 'wrapper' => array( 'width' => '30' ) ),
					array( 'key' => 'field_rtks_phong__gd', 'name' => 'gd', 'label' => 'Giá theo giai đoạn (ngày nằm trong giai đoạn dùng giá này; ngoài các giai đoạn dùng «Giá từ»). Vd tháng 1: 01/01 – 31/01', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm giai đoạn',
						'sub_fields' => array(
							array( 'key' => 'field_rtks_phong__gd__tu', 'name' => 'tu', 'label' => 'Từ ngày', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'wrapper' => array( 'width' => '20' ) ),
							array( 'key' => 'field_rtks_phong__gd__den', 'name' => 'den', 'label' => 'Đến ngày (gồm cả ngày này)', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'wrapper' => array( 'width' => '20' ) ),
							array( 'key' => 'field_rtks_phong__gd__gia', 'name' => 'gia', 'label' => 'Giá / đêm (VNĐ)', 'type' => 'number', 'min' => 0, 'wrapper' => array( 'width' => '20' ) ),
							array( 'key' => 'field_rtks_phong__gd__dung', 'name' => 'dung', 'label' => 'Ngưng bán', 'type' => 'true_false', 'ui' => 1, 'wrapper' => array( 'width' => '12' ) ),
							array( 'key' => 'field_rtks_phong__gd__ghi', 'name' => 'ghi', 'label' => 'Ghi chú (vd Tháng 1, Hè…)', 'type' => 'text', 'wrapper' => array( 'width' => '28' ) ),
						),
					),
					array( 'key' => 'field_rtks_phong__mo_ta', 'name' => 'mo_ta', 'label' => 'Mô tả ngắn (hiện trong hộp «Thông tin phòng»)', 'type' => 'text', 'wrapper' => array( 'width' => '70' ) ),
					array( 'key' => 'field_rtks_phong__uu_dai', 'name' => 'uu_dai', 'label' => 'Bao gồm (mỗi dòng một ý)', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
				),
			) ),
			array( 'key' => 'field_rtks_pt', 'name' => 'ks_pt', 'label' => 'Phụ thu chung theo ngày — cộng thêm cho MỌI hạng phòng (vd Lễ Tết +500.000/đêm; số âm = giảm)', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm phụ thu',
				'sub_fields' => array(
					array( 'key' => 'field_rtks_pt__tu', 'name' => 'tu', 'label' => 'Từ ngày', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'wrapper' => array( 'width' => '22' ) ),
					array( 'key' => 'field_rtks_pt__den', 'name' => 'den', 'label' => 'Đến ngày (gồm cả ngày này)', 'type' => 'date_picker', 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'first_day' => 1, 'wrapper' => array( 'width' => '22' ) ),
					array( 'key' => 'field_rtks_pt__cong', 'name' => 'cong', 'label' => 'Cộng thêm / đêm (VNĐ)', 'type' => 'number', 'wrapper' => array( 'width' => '22' ) ),
					array( 'key' => 'field_rtks_pt__ten', 'name' => 'ten', 'label' => 'Tên (vd Lễ Tết)', 'type' => 'text', 'wrapper' => array( 'width' => '34' ) ),
				),
			),
			array( 'key' => 'field_rtks_tab_3', 'label' => '③ Tiện ích & chính sách', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'tien_ich', 'Tiện ích (mỗi dòng một ý)', 'textarea', $w( 50 ) + $ta ),
			$f( 'di_chuyen', 'Thời gian di chuyển (mỗi dòng: nơi | phút)', 'textarea', $w( 50 ) + $ta ),
			$f( 'an_sang', 'Ăn sáng', 'text', $w( 34 ) ),
			$f( 'nhan_phong', 'Giờ nhận phòng', 'text', $w( 33 ) ),
			$f( 'tra_phong', 'Giờ trả phòng', 'text', $w( 33 ) ),
			$f( 'huy', 'Chính sách huỷ (ngắn)', 'text', $w( 50 ) ),
			$f( 'chinh_sach', 'Chính sách khác (mỗi dòng một ý: trẻ em, giường phụ, thú cưng…)', 'textarea', $w( 50 ) + $ta ),
		),
	) );
} );

/* Tạo trang nháp từ danh sách khách sạn của trang Dịch vụ (wiki) — mỗi lần ≤ 20 trang (luật trang hàng loạt). */
add_action( 'admin_notices', function () {
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'edit-khach_san' !== $sc->id || ! function_exists( 'rooty_dv_ks' ) ) {
		return;
	}
	$co = array();
	foreach ( get_posts( array( 'post_type' => 'khach_san', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
		$co[ (string) get_post_meta( $id, 'ks_ma', true ) ] = 1;
	}
	$o = '';
	foreach ( rooty_dv_ks() as $h ) {
		if ( empty( $co[ $h['name'] ] ) ) {
			$o .= '<label style="display:inline-block;width:24%;margin:2px 0"><input type="checkbox" name="ks[]" value="' . esc_attr( $h['name'] ) . '"> ' . esc_html( $h['name'] ) . '</label>';
		}
	}
	if ( ! $o ) {
		return;
	}
	echo '<div class="notice notice-info"><form method="post"><p><strong>Tạo trang khách sạn (nháp) từ danh sách wiki</strong> — chọn tối đa 20 khách sạn / lần (luật trang hàng loạt: duyệt trang mẫu trước). Trang tạo ra ở dạng Nháp, điền ảnh / mô tả / hạng phòng rồi mới đăng.</p><p>' . $o . '</p><p>'
		. wp_nonce_field( 'rooty_ks_tao', '_rtks', true, false ) . '<input type="hidden" name="rooty_ks_tao" value="1"><button class="button button-primary">Tạo trang nháp</button></p></form></div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_ks_tao'] ) || ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'rooty_ks_tao', '_rtks' ) || ! function_exists( 'rooty_dv_ks' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$chon = array_slice( array_map( 'sanitize_text_field', (array) ( $_POST['ks'] ?? array() ) ), 0, 20 );
	foreach ( rooty_dv_ks() as $h ) {
		if ( ! in_array( $h['name'], $chon, true ) ) {
			continue;
		}
		$ten = $h['name'] . ( false === stripos( $h['name'], 'phú quốc' ) ? ' Phú Quốc' : '' );
		$id  = wp_insert_post( array( 'post_type' => 'khach_san', 'post_status' => 'draft', 'post_title' => $ten, 'post_name' => sanitize_title( remove_accents( $ten ) ) ) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, 'ks_ma', $h['name'] );
		$dc = array();
		foreach ( (array) $h['travel'] as $noi => $phut ) {
			$dc[] = $noi . ' | ' . $phut;
		}
		$set = array( 'sao' => (int) $h['stars'], 'khu' => $h['area'], 'uu_tien' => empty( $h['top'] ) ? 0 : 1, 'dia_chi' => $h['address'], 'tien_ich' => implode( "\n", (array) $h['amenities'] ),
			'di_chuyen' => implode( "\n", $dc ), 'an_sang' => $h['breakfast'], 'nhan_phong' => $h['checkin'], 'tra_phong' => $h['checkout'], 'huy' => $h['cancel'] );
		foreach ( $set as $k => $v ) {
			update_field( 'field_rtks_' . $k, $v, $id );
		}
		update_field( 'field_rtks_phong', array_map( function ( $r ) {
			return array( 'field_rtks_phong__ten' => $r );
		}, (array) $h['rooms'] ), $id );
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=khach_san&post_status=draft' ) );
	exit;
} );

/* Nạp chi tiết từ wiki 05.1 (chị Hân 28/12/2026): dán JSON đã lọc (chỉ thông tin công khai — không giá, không liên hệ KS, không điều kiện huỷ của KS).
 * Mỗi mục: ma (ks_ma), ten, sao, khu, dia_chi, ban_do, mo_ta, phong[{ten, thong_so, gia, mo_ta, uu_dai[]}], an_sang, nhan_phong, tra_phong, tien_ich[], tre_em[], anh_goc.
 * Có trang cùng ks_ma → điền vào (giữ ảnh / mô tả / bản đồ đã nhập); chưa có → tạo Nháp. Ô trống trong JSON không xoá ô đã có. ≤ 20 mục / lần. */
add_action( 'admin_notices', function () {
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'edit-khach_san' !== $sc->id || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$kq = get_transient( 'rooty_ks_nap_kq' );
	if ( $kq ) {
		delete_transient( 'rooty_ks_nap_kq' );
		echo '<div class="notice notice-success"><p>' . esc_html( $kq ) . '</p></div>';
	}
	echo '<div class="notice notice-info"><form method="post"><p><strong>Nạp chi tiết khách sạn (JSON từ wiki 05.1)</strong> — tối đa 20 khách sạn / lần; trang mới tạo ở dạng Nháp.</p>'
		. '<p><textarea name="rooty_ks_json" rows="3" style="width:100%" placeholder="[ { &quot;ma&quot;: &quot;Praha Hotel&quot;, &quot;phong&quot;: [...] } ]"></textarea></p><p>'
		. wp_nonce_field( 'rooty_ks_nap', '_rtksn', true, false ) . '<button class="button">Nạp chi tiết</button></p></form></div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_ks_json'] ) || ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'rooty_ks_nap', '_rtksn' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ds = json_decode( wp_unslash( $_POST['rooty_ks_json'] ), true );
	$tao = $dien = 0;
	foreach ( array_slice( is_array( $ds ) ? $ds : array(), 0, 20 ) as $h ) {
		$ma = sanitize_text_field( $h['ma'] ?? '' );
		if ( '' === $ma ) {
			continue;
		}
		$co = get_posts( array( 'post_type' => 'khach_san', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'ks_ma', 'meta_value' => $ma ) );
		$id = $co ? (int) $co[0] : 0;
		if ( ! $id ) {
			$ten = sanitize_text_field( $h['ten'] ?? $ma );
			$ten .= false === stripos( $ten, 'phú quốc' ) ? ' Phú Quốc' : '';
			$id  = wp_insert_post( array( 'post_type' => 'khach_san', 'post_status' => 'draft', 'post_title' => $ten, 'post_name' => sanitize_title( remove_accents( $ten ) ) ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, 'ks_ma', $ma );
			$tao++;
		} else {
			$dien++;
		}
		// Danh sách KS của trang Dịch vụ (wiki «Thông Tin KS Chi Tiết»): thêm thời gian di chuyển + tiện ích nếu trang chưa có
		foreach ( function_exists( 'rooty_dv_ks' ) ? rooty_dv_ks() : array() as $l ) {
			if ( $l['name'] !== $ma ) {
				continue;
			}
			if ( '' === trim( (string) get_field( 'field_rtks_di_chuyen', $id, false ) ) && ! empty( $l['travel'] ) ) {
				$dc = array();
				foreach ( (array) $l['travel'] as $noi => $phut ) {
					$dc[] = $noi . ' | ' . $phut;
				}
				update_field( 'field_rtks_di_chuyen', implode( "\n", $dc ), $id );
			}
			$h['tien_ich'] = array_merge( (array) $l['amenities'], (array) ( $h['tien_ich'] ?? array() ) );
			foreach ( array( 'dia_chi' => 'address', 'an_sang' => 'breakfast', 'nhan_phong' => 'checkin', 'tra_phong' => 'checkout' ) as $k => $lk ) {
				if ( empty( $h[ $k ] ) && ! empty( $l[ $lk ] ) && '' === trim( (string) get_field( 'field_rtks_' . $k, $id, false ) ) ) {
					$h[ $k ] = $l[ $lk ];
				}
			}
			if ( empty( $h['sao'] ) && ! empty( $l['stars'] ) ) {
				$h['sao'] = (int) $l['stars'];
			}
		}
		$dong = function ( $a ) {
			return implode( "\n", array_filter( array_map( 'sanitize_text_field', (array) $a ), 'strlen' ) );
		};
		$set = array(
			'sao' => isset( $h['sao'] ) && $h['sao'] ? (int) $h['sao'] : null, 'khu' => $h['khu'] ?? '', 'dia_chi' => $h['dia_chi'] ?? '', 'an_sang' => $h['an_sang'] ?? '',
			'nhan_phong' => $h['nhan_phong'] ?? '', 'tra_phong' => $h['tra_phong'] ?? '', 'tien_ich' => $dong( array_unique( array_merge( rooty_ks_dong( get_field( 'field_rtks_tien_ich', $id, false ) ), (array) ( $h['tien_ich'] ?? array() ) ) ) ), // giữ tiện ích đã có + thêm từ wiki
			'chinh_sach' => $dong( $h['tre_em'] ?? array() ), 'anh_goc' => esc_url_raw( $h['anh_goc'] ?? '' ), 'ban_do' => esc_url_raw( $h['ban_do'] ?? '' ), 'mo_ta' => $h['mo_ta'] ?? '',
		);
		foreach ( $set as $k => $v ) {
			if ( null !== $v && '' !== $v ) {
				update_field( 'field_rtks_' . $k, is_string( $v ) ? sanitize_textarea_field( $v ) : $v, $id );
			}
		}
		$ph = array_values( array_filter( (array) ( $h['phong'] ?? array() ), function ( $r ) {
			return is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) );
		} ) );
		if ( $ph ) { // thay danh sách hạng phòng, giữ ảnh / «bao gồm» của hạng cùng tên đã nhập
			$cu = array();
			foreach ( (array) get_field( 'field_rtks_phong', $id, false ) as $r ) {
				$cu[ strtolower( trim( (string) ( $r['field_rtks_phong__ten'] ?? '' ) ) ) ] = $r;
			}
			update_field( 'field_rtks_phong', array_map( function ( $r ) use ( $cu ) {
				$t = sanitize_text_field( $r['ten'] );
				$o = $cu[ strtolower( $t ) ] ?? array();
				return array( 'field_rtks_phong__ten' => $t, 'field_rtks_phong__thong_so' => sanitize_text_field( $r['thong_so'] ?? '' ) ?: ( $o['field_rtks_phong__thong_so'] ?? '' ),
					'field_rtks_phong__anh' => $o['field_rtks_phong__anh'] ?? array(),
					'field_rtks_phong__uu_dai' => ! empty( $r['uu_dai'] ) ? sanitize_textarea_field( implode( "\n", (array) $r['uu_dai'] ) ) : ( $o['field_rtks_phong__uu_dai'] ?? '' ),
					'field_rtks_phong__gia' => ! empty( $r['gia'] ) ? (int) $r['gia'] : ( $o['field_rtks_phong__gia'] ?? '' ),
					'field_rtks_phong__mo_ta' => ! empty( $r['mo_ta'] ) ? sanitize_text_field( $r['mo_ta'] ) : ( $o['field_rtks_phong__mo_ta'] ?? '' ) );
			}, $ph ), $id );
		}
	}
	set_transient( 'rooty_ks_nap_kq', 'Đã nạp chi tiết: điền ' . $dien . ' trang có sẵn, tạo mới ' . $tao . ' trang nháp.', 120 );
	wp_safe_redirect( admin_url( 'edit.php?post_type=khach_san&post_status=draft' ) );
	exit;
} );

/* ---------- Dựng trang ---------- */
function rooty_ks_icon( $t ) { // biểu tượng theo chữ trong thông số phòng
	$d = array(
		'/^không |không có/iu'              => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/>',
		'/trẻ|sức chứa/iu'                  => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M16 11a3 3 0 1 0 0-6M21 20c0-2.6-1.6-4.8-4-5.6"/>',
		'/nhận phòng|trả phòng|giờ/iu'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'/ăn sáng|bữa|buffet/iu'            => '<path d="M4 9h13v4a6 6 0 0 1-6 6h-1a6 6 0 0 1-6-6zM17 10h1.5a2.5 2.5 0 0 1 0 5H17M8 3v3M12 3v3"/>',
		'/wi-?fi/iu'                        => '<path d="M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19" r="1"/>',
		'/nước uống|nước suối|trà|cà phê/iu' => '<path d="M7 3h10l-1.5 17a1.5 1.5 0 0 1-1.5 1.4h-4a1.5 1.5 0 0 1-1.5-1.4zM7.5 8h9"/>',
		'/giặt/iu'                          => '<path d="M8 3l-5 3 2 4 2-1v12h10V9l2 1 2-4-5-3a4 4 0 0 1-8 0z"/>',
		'/vat|phí phục vụ|thuế/iu'                  => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h4"/>',
		'/cáp treo|vé|aquatopia|sun world/iu' => '<path d="M3 8a2 2 0 0 0 0 4v4h18v-4a2 2 0 0 1 0-4V4H3zM14 4v12"/>',
		'/xe |đưa đón|sân bay/iu'           => '<path d="M5 17h14v-5l-2-5H7l-2 5zM5 12h14M7.5 17v2M16.5 17v2"/><circle cx="8" cy="14.5" r=".8"/><circle cx="16" cy="14.5" r=".8"/>',
		'/hồ bơi|bơi/iu'                    => '<path d="M2 18c2 0 2-1.5 4-1.5S8 18 10 18s2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5M7 14V5a2 2 0 0 1 4 0M13 14V5a2 2 0 0 1 4 0M7 9h6"/>',
		'/huỷ|hủy|đặt phòng|thanh toán/iu'  => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
		'/giường/iu'                        => '<path d="M3 18v-7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7M3 14h18M3 18v2M21 18v2M7 9V6h10v3"/>',
		'/m²|m2/iu'                         => '<path d="M4 4h16v16H4zM4 9h5M15 4v5M20 15h-5M9 20v-5"/>',
		'/hướng|view|cửa sổ|ban công/iu'    => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M12 3v18M4 12h16"/>',
		'/người|tối đa|trẻ em/iu'           => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M16 11a3 3 0 1 0 0-6M21 20c0-2.6-1.6-4.8-4-5.6"/>',
		'/hút thuốc/iu'                     => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8M7 13h7M16 13h1"/>',
		'/điều hòa|điều hoà/iu'             => '<rect x="3" y="5" width="18" height="7" rx="1.5"/><path d="M7 15v3M12 15v4M17 15v3"/>',
		'/tắm|bồn/iu'                       => '<path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/>',
	);
	$p = '<path d="M5 12l4 4 10-10"/>';
	foreach ( $d as $re => $v ) {
		if ( preg_match( $re, $t ) ) {
			$p = $v;
			break;
		}
	}
	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $p . '</svg>';
}

/* Giá theo ngày (chị Hân 28/12/2026): «Giá từ» = giá mặc định; giai đoạn của hạng phòng ghi đè; phụ thu chung cộng thêm cho mọi hạng. */
function rooty_ks_gd( $r ) {
	$o = array();
	foreach ( (array) ( $r['gd'] ?? array() ) as $x ) {
		if ( is_array( $x ) && ! empty( $x['tu'] ) && ! empty( $x['den'] ) ) {
			$o[] = array( 'tu' => (string) $x['tu'], 'den' => (string) $x['den'], 'gia' => (int) ( $x['gia'] ?? 0 ), 'dung' => ! empty( $x['dung'] ) );
		}
	}
	return $o;
}
function rooty_ks_gia_tu( $r ) { // giá thấp nhất từ hôm nay trở đi (giá mặc định + giai đoạn chưa qua, đang bán)
	$hn = wp_date( 'Y-m-d' );
	$l  = array_filter( array_merge( array( (int) ( $r['gia'] ?? 0 ) ), array_map( function ( $x ) use ( $hn ) {
		return ( $x['den'] >= $hn && ! $x['dung'] ) ? $x['gia'] : 0;
	}, rooty_ks_gd( $r ) ) ) );
	return $l ? min( $l ) : 0;
}
function rooty_ks_gia_data( $id ) {
	$ph = array();
	foreach ( (array) get_field( 'ks_phong', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$ph[ trim( $r['ten'] ) ] = array( 'g' => (int) ( $r['gia'] ?? 0 ), 'gd' => rooty_ks_gd( $r ) );
		}
	}
	$pt = array();
	foreach ( (array) get_field( 'ks_pt', $id ) as $x ) {
		if ( is_array( $x ) && ! empty( $x['tu'] ) && ! empty( $x['den'] ) && (int) ( $x['cong'] ?? 0 ) ) {
			$pt[] = array( 'tu' => (string) $x['tu'], 'den' => (string) $x['den'], 'cong' => (int) $x['cong'], 'ten' => sanitize_text_field( $x['ten'] ?? '' ) );
		}
	}
	return array( 'phong' => $ph, 'pt' => $pt );
}

function rooty_ks_nhan( $t ) { // nhãn cho ô thông số phòng (hộp «Thông tin phòng»)
	foreach ( array( '/m²|m2/iu' => 'Diện tích', '/hướng|view|nhìn/iu' => 'Hướng nhìn', '/người|khách|trẻ em/iu' => 'Sức chứa', '/giường/iu' => 'Giường', '/tầng/iu' => 'Tầng' ) as $re => $n ) {
		if ( preg_match( $re, $t ) ) {
			return $n;
		}
	}
	return 'Đặc điểm';
}

function rooty_ks_dong( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) $s ) ), 'strlen' ) );
}

function rooty_ks_trang( $id ) {
	$g    = function ( $k ) use ( $id ) {
		return get_field( 'ks_' . $k, $id );
	};
	$e    = 'esc_html';
	$ten  = get_the_title( $id );
	$sao  = (int) $g( 'sao' );
	$khu  = (string) $g( 'khu' );
	$dc   = array();
	foreach ( rooty_ks_dong( $g( 'di_chuyen' ) ) as $d ) {
		$p = array_map( 'trim', explode( '|', $d ) );
		if ( isset( $p[1] ) && (int) $p[1] > 0 ) {
			$dc[ $p[0] ] = (int) $p[1];
		}
	}
	$ti   = rooty_ks_dong( $g( 'tien_ich' ) );
	$nb   = rooty_ks_dong( $g( 'noi_bat' ) ) ?: array_filter( array_merge( array( (string) $g( 'an_sang' ) ), array_slice( $ti, 0, 4 ) ) );
	$tat  = array_values( array_filter( (array) $g( 'anh' ), 'is_array' ) ); // gallery trống trả '' → bỏ
	$anh  = array_slice( $tat, 0, 5 );
	$tong = count( $tat );
	$phong = array_values( array_filter( (array) $g( 'phong' ), function ( $r ) {
		return is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) );
	} ) );
	$giamin = min( array_merge( array( PHP_INT_MAX ), array_filter( array_map( function ( $r ) {
		return rooty_ks_gia_tu( $r );
	}, $phong ) ) ) );
	$giamin = PHP_INT_MAX === $giamin ? 0 : $giamin;
	$map  = (string) $g( 'ban_do' );
	$gan  = '';
	if ( $dc ) {
		asort( $dc );
		$gan = 'Khoảng ' . reset( $dc ) . ' phút tới ' . key( $dc );
	}
	$mo   = (string) $g( 'mo_ta' );
	if ( '' === trim( wp_strip_all_tags( $mo ) ) ) { // câu tự ghép từ dữ liệu có thật (wiki), không thêm số liệu
		$c   = array( $ten . ' là ' . ( $sao ? 'khách sạn ' . $sao . ' sao' : 'khách sạn' ) . ( $khu ? ' ở khu ' . $khu : '' ) . ( $g( 'dia_chi' ) ? ', địa chỉ ' . $g( 'dia_chi' ) : '' ) . '.' );
		if ( $dc ) {
			$c[] = 'Từ khách sạn đi ' . implode( ', ', array_map( function ( $n, $p ) {
				return $n . ' khoảng ' . $p . ' phút';
			}, array_keys( $dc ), $dc ) ) . '.';
		}
		if ( $ti ) {
			$c[] = 'Tiện ích: ' . mb_strtolower( implode( ', ', $ti ) ) . '.';
		}
		$c[] = 'Rooty Trip kiểm tra phòng trống và báo giá theo ngày ở, hạng phòng; phòng chỉ được giữ khi Rooty đã xác nhận.';
		$mo  = '<p>' . esc_html( implode( ' ', $c ) ) . '</p>';
	}
	$h  = '<div class="rt-ks"><main class="rt-container">';
	$h .= '<nav class="rt-breadcrumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Trang chủ</a> <span>/</span> <a href="' . esc_url( home_url( '/dich-vu/#khach-san' ) ) . '">Khách sạn Phú Quốc</a>'
		. ( $khu ? ' <span>/</span> <span>' . $e( $khu ) . '</span>' : '' ) . ' <span>/</span> <strong>' . $e( $ten ) . '</strong></nav>';
	$h .= '<header class="rt-hotel-header"><div class="rt-badges-row">' . ( $khu ? '<span class="rt-badge rt-badge-area">📍 ' . $e( $khu ) . '</span>' : '' )
		. ( $sao ? '<span class="rt-stars" aria-label="' . $sao . ' sao">' . str_repeat( '★', $sao ) . '</span>' : '' )
		. ( $g( 'uu_tien' ) ? '<span class="rt-badge rt-badge-priority">🏷️ Rooty Ưu Tiên Đặt</span>' : '' ) . '</div>'
		. '<h1 class="rt-hotel-title">' . $e( $ten ) . '</h1><div class="rt-hotel-address">' . ( $g( 'dia_chi' ) ? '<span>📍 ' . $e( $g( 'dia_chi' ) ) . '</span>' : '' )
		. ( $map ? '<span>—</span><a href="' . esc_url( $map ) . '" class="rt-map-link" target="_blank" rel="noopener">Xem trên bản đồ</a>' : '' ) . ( $gan ? '<span>(' . $e( $gan ) . ')</span>' : '' ) . '</div>';
	if ( $nb ) {
		$h .= '<div class="rt-highlight-pills">' . implode( '', array_map( function ( $x ) {
			return '<span class="rt-pill"><span class="rt-check">✓</span> ' . esc_html( $x ) . '</span>';
		}, $nb ) ) . '</div>';
	}
	$xem = array( 'chung' => $tat ); // ảnh cho khung xem ảnh (ks.js)
	$h .= '</header><section class="rt-gallery">';
	if ( $anh ) {
		foreach ( $anh as $i => $a ) {
			$h .= '<div class="rt-gallery-item' . ( $i ? '' : ' main' ) . '" data-xem="chung" data-i="' . $i . '"><img src="' . esc_url( $a['sizes'][ $i ? 'medium_large' : 'large' ] ?? $a['url'] ) . '" alt="' . esc_attr( $a['alt'] ?: $ten ) . '"' . ( $i ? ' loading="lazy"' : '' ) . '>'
				. ( 4 === $i && $tong > 5 ? '<span class="rt-gallery-btn">📷 ' . $tong . ' ảnh</span>' : '' ) . '</div>';
		}
		for ( $i = count( $anh ); $i < 5; $i++ ) {
			$h .= '<div class="rt-gallery-item' . ( $i ? '' : ' main' ) . '" style="background:linear-gradient(135deg,#31827b,#164e49)"></div>';
		}
	} else {
		$h .= '<div class="rt-gallery-item main rt-gallery-trong" style="background:linear-gradient(135deg,#31827b,#164e49)">' . $e( $ten ) . '<br><small style="opacity:.8;font-weight:500">Ảnh khách sạn: đang cập nhật</small></div>';
		for ( $i = 1; $i < 5; $i++ ) {
			$h .= '<div class="rt-gallery-item" style="background:linear-gradient(135deg,#eaf3ef,#c9e1de)"></div>';
		}
	}
	$h .= '</section><nav class="rt-subnav"><div class="rt-subnav-ds"><a href="#gioi-thieu" class="rt-subnav-link active">Giới thiệu</a>' . ( $phong ? '<a href="#hang-phong" class="rt-subnav-link">Hạng phòng</a>' : '' )
		. ( $ti && ! $phong ? '<a href="#tien-ich" class="rt-subnav-link">Tiện ích</a>' : '' ) . ( $dc || $map ? '<a href="#vi-tri" class="rt-subnav-link">Vị trí</a>' : '' ) . ( $phong ? '' : '<a href="#chinh-sach" class="rt-subnav-link">Chính sách</a>' ) . '</div>' . '</nav>';
	$h .= '<div class="rt-main-layout"><div class="rt-content"><section id="gioi-thieu" class="rt-section"><h2 class="rt-section-title">Giới thiệu ' . $e( $ten ) . '</h2><div class="rt-desc">' . wp_kses_post( $mo ) . '</div></section>';
	// Hộp «Thông tin phòng» theo mẫu Routine (chị Hân 28/12/2026): thông số có nhãn; Quyền lợi / Tiện nghi / Chính sách xếp lưới 2 cột có biểu tượng.
	// Nhận/trả phòng, ăn sáng, tiện ích, chính sách chỉ nằm trong hộp; KS chưa có hạng phòng thì Tiện ích / Chính sách vẫn hiện thành mục trên trang.
	$cs = array_filter( array_merge( array( $g( 'nhan_phong' ) ? 'Nhận phòng: ' . $g( 'nhan_phong' ) : '', $g( 'tra_phong' ) ? 'Trả phòng: ' . $g( 'tra_phong' ) : '', $g( 'an_sang' ) ? (string) $g( 'an_sang' ) : '', $g( 'huy' ) ? 'Huỷ phòng: ' . $g( 'huy' ) : '' ), rooty_ks_dong( $g( 'chinh_sach' ) ), array( 'Đặt phòng qua Rooty Trip là gửi yêu cầu: Rooty kiểm tra phòng trống với khách sạn, báo giá theo ngày ở và hạng phòng; phòng chỉ được giữ khi Rooty đã xác nhận.' ) ) );
	$luoi = function ( $tieu, $list, $cls = '' ) {
		return $list ? '<h4>' . esc_html( $tieu ) . '</h4><ul class="rt-hop-luoi' . $cls . '">' . implode( '', array_map( function ( $x ) {
			return '<li><i>' . rooty_ks_icon( $x ) . '</i><span>' . esc_html( $x ) . '</span></li>';
		}, $list ) ) . '</ul>' : '';
	};
	$tich = $luoi( 'Tiện nghi khách sạn', $ti );
	$csh  = $luoi( 'Chính sách', array_values( $cs ), ' cs' );
	if ( $phong ) {
		$h .= '<section id="hang-phong" class="rt-section"><h2 class="rt-section-title">🏷️ Hạng phòng ' . $e( $ten ) . '</h2><div class="rt-room-list">';
		foreach ( $phong as $pi => $r ) {
			$uu = rooty_ks_dong( $r['uu_dai'] ?? '' );
			$gia = rooty_ks_gia_tu( $r );
			$giah = $gia ? '<div class="rt-contact-price co-gia"><small>Giá từ</small><b>' . number_format( $gia, 0, ',', '.' ) . 'đ</b><small>/đêm · đã gồm thuế phí</small></div>' : '<div class="rt-contact-price">Liên hệ báo giá</div>';
			$pa = array_values( array_filter( (array) ( $r['anh'] ?? array() ), 'is_array' ) );
			$xem[ 'p' . $pi ] = $pa;
			$tags = array_values( array_filter( array_map( 'trim', explode( '·', (string) ( $r['thong_so'] ?? '' ) ) ), 'strlen' ) );
			$the  = function ( $list, $cls ) {
				return $list ? '<ul class="rt-room-tags' . $cls . '">' . implode( '', array_map( function ( $x ) {
					return '<li>' . rooty_ks_icon( $x ) . esc_html( $x ) . '</li>';
				}, $list ) ) . '</ul>' : '';
			};
			$h .= '<article class="rt-room-card' . ( $pa ? '' : ' khong-anh' ) . ( $pi > 3 ? ' rt-room-an' : '' ) . '" data-phong-i="' . $pi . '">' . ( $pa ? '<div class="rt-room-thumb" data-phong-i="' . $pi . '"><img src="' . esc_url( $pa[0]['sizes']['medium_large'] ?? $pa[0]['url'] ) . '" alt="' . esc_attr( $pa[0]['alt'] ?: $r['ten'] ) . '" loading="lazy">'
				. '<span class="rt-room-sl"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>' . count( $pa ) . '</span></div>' : '' )
				. '<div class="rt-room-details"><h3 class="rt-room-name">' . $e( $r['ten'] ) . '</h3>' . $the( $tags, '' )
				. '<button type="button" class="rt-room-info" data-phong-i="' . $pi . '">Thông tin phòng</button>'
				. '<template class="rt-room-tpl"><h3 class="rt-room-name">' . $e( $r['ten'] ) . '</h3>' . ( ! empty( $r['mo_ta'] ) ? '<p class="rt-room-mota">' . $e( $r['mo_ta'] ) . '</p>' : '' )
					. ( $tags ? '<div class="rt-hop-ts">' . implode( '', array_map( function ( $x ) {
						return '<div><i>' . rooty_ks_icon( $x ) . '</i><span><small>' . esc_html( rooty_ks_nhan( $x ) ) . '</small>' . esc_html( $x ) . '</span></div>';
					}, $tags ) ) . '</div>' : '' )
					. $luoi( 'Quyền lợi phòng', $uu ) . $tich . $csh . '<div class="rt-hop-gia">' . $giah . '</div></template></div>'
				. '<div class="rt-room-action">' . $giah
				. '<div class="rt-sl" data-sl><span>Số phòng</span><button type="button" data-sl-tru aria-label="Bớt 1 phòng">−</button><b>1</b><button type="button" data-sl-cong aria-label="Thêm 1 phòng">+</button></div>'
				. '<button type="button" class="rt-btn-coral" data-ks-phong="' . esc_attr( $r['ten'] ) . '">Chọn Phòng</button></div></article>';
		}
		$h .= '</div>' . ( count( $phong ) > 4 ? '<button type="button" class="rt-room-them">Xem ' . ( count( $phong ) - 4 ) . ' loại phòng còn lại ▾</button>' : '' ) . '</section>';
	}
	if ( $ti && ! $phong ) {
		$h .= '<section id="tien-ich" class="rt-section"><h2 class="rt-section-title">Tiện ích nổi bật</h2><div class="rt-amenities-grid">' . implode( '', array_map( function ( $x ) {
			return '<div class="rt-amenity-item"><span class="rt-check">✓</span> ' . esc_html( $x ) . '</div>';
		}, $ti ) ) . '</div></section>';
	}
	if ( $dc || $map ) {
		$h .= '<section id="vi-tri" class="rt-section"><h2 class="rt-section-title">Vị trí & thời gian di chuyển</h2>' . ( $dc ? '<div class="rt-quick-info-row" style="margin-bottom:14px">' . implode( '', array_map( function ( $n, $p ) {
			return '<span class="rt-info-chip">🚗 ~' . (int) $p . ' phút tới ' . esc_html( $n ) . '</span>';
		}, array_keys( $dc ), $dc ) ) . '</div>' : '' )
			. ( $map ? '<div class="rt-map"><iframe loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=' . rawurlencode( $ten . ' ' . $g( 'dia_chi' ) ) . '&output=embed" title="Bản đồ ' . esc_attr( $ten ) . '"></iframe></div>' : '' ) . '</section>';
	}
	$h .= ( $phong ? '' : '<section id="chinh-sach" class="rt-section"><h2 class="rt-section-title">Chính sách</h2><ul class="rt-policy">' . implode( '', array_map( function ( $x ) {
		return '<li>' . esc_html( $x ) . '</li>';
	}, $cs ) ) . '</ul></section>' ) . '</div>';
	// khung gửi yêu cầu đặt phòng (chị Hân 28/12/2026; vẫn chờ Rooty xác nhận)
	$h .= '<aside class="rt-sidebar"><div class="rt-booking-card" id="rtBookingFormBox"><div class="rt-booking-banner">🏨 Đặt phòng qua Rooty Trip</div>'
		. '<form class="rt-booking-body" id="rt-ks-form" novalidate><h3 class="rt-booking-title">Gửi yêu cầu đặt phòng</h3>'
		. '<div class="rt-form-group rt-form-row"><div><label for="rtks-nhan">Nhận phòng</label><input type="date" class="rt-input" id="rtks-nhan" required></div><div><label for="rtks-tra">Trả phòng</label><input type="date" class="rt-input" id="rtks-tra" required></div></div>'
		. '<div class="rt-form-group rt-form-row"><div><label for="rtks-nl">Người lớn</label><input type="number" class="rt-input" id="rtks-nl" min="1" max="50" value="2"></div><div><label for="rtks-te">Trẻ em</label><input type="number" class="rt-input" id="rtks-te" min="0" max="30" value="0"></div></div>'
		. '<div class="rt-form-group"><label>Phòng muốn đặt</label><div id="rtks-chon" class="rt-chon"><p class="rt-chon-trong">Chưa chọn — bấm «Chọn Phòng» ở hạng phòng muốn đặt (chọn được nhiều hạng), hoặc để Rooty tư vấn.</p></div></div>'
		. '<div class="rt-form-group"><label for="rtks-ten">Họ tên</label><input type="text" class="rt-input" id="rtks-ten" autocomplete="name" required></div>'
		. '<div class="rt-form-group"><label for="rtks-sdt">Số điện thoại / Zalo</label><input type="tel" class="rt-input" id="rtks-sdt" autocomplete="tel" placeholder="09xxxxxxxx" required></div>'
		. ( $giamin ? '<div class="rt-price-box"><div class="rt-price-label">Giá phòng từ</div><div class="rt-price-main">' . number_format( $giamin, 0, ',', '.' ) . 'đ<small>/đêm</small></div><div class="rt-price-sub">Đã gồm thuế phí · giá theo ngày ở, Rooty xác nhận phòng trống rồi báo giá chốt</div></div>'
			: '<div class="rt-price-box"><div class="rt-price-label">Giá theo ngày ở & hạng phòng</div><div class="rt-price-main">LIÊN HỆ BÁO GIÁ</div><div class="rt-price-sub">Rooty kiểm tra phòng trống rồi báo giá</div></div>' )
		. '<p class="rt-loi" id="rtks-loi" hidden></p><button type="submit" class="rt-btn-coral rt-btn-full">✉️ Gửi Yêu Cầu Đặt Phòng</button>'
		. '<div class="rt-trust-list"><div><span class="rt-check">✓</span> Tư vấn miễn phí qua điện thoại / Zalo</div><div><span class="rt-check">✓</span> Phòng chỉ giữ khi Rooty đã xác nhận</div><div><span class="rt-check">✓</span> Đặt kèm vé VinWonders, tour, xe đưa đón</div></div>'
		. '</form></div></aside></div></main></div>';
	$ds = array();
	foreach ( $xem as $k => $list ) {
		$ds[ $k ] = array_map( function ( $a ) use ( $ten ) {
			return array( 'u' => $a['sizes']['large'] ?? $a['url'], 'a' => $a['alt'] ?: $ten );
		}, $list );
	}
	$h .= '<script type="application/json" id="rt-ks-anh">' . wp_json_encode( $ds, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>';
	return $h;
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'khach_san' ) ) {
		return;
	}
	$id = get_queried_object_id();
	// Xem trước: ACF đọc bản revision (trống ô) thay vì bài → đọc thẳng bài (bấm «Lưu nháp» rồi xem trước).
	add_filter( 'acf/validate_post_id', function ( $p, $goc ) {
		return $goc;
	}, 20, 2 );
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap">' . "\n";
	}, 20 );
	get_header();
	echo rooty_ks_trang( $id ); // phpcs:ignore — đã escape từng ô
	echo '<div class="rt-ks-cf7" aria-hidden="true">' . do_shortcode( '[contact-form-7 id="83196"]' ) . '</div>';
	?>
<style id="rt-ks-css">
<?php echo <<<'RTKS'
/*CSS*/
RTKS;
?>
</style>
<script id="rt-ks-js">
<?php echo 'window.RT_KS_TEN = ' . wp_json_encode( get_the_title( $id ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ";\nwindow.RT_KS_GIA = " . wp_json_encode( rooty_ks_gia_data( $id ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ";\n"; ?>
<?php echo <<<'RTKS'
/*JS*/
RTKS;
?>
</script>
	<?php
	get_footer();
	exit;
} );
