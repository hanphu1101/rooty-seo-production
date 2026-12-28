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
/* Trang chi tiết khách sạn — CSS theo mẫu chị Hân gửi 26/12/2026, gói trong .rt-ks (không đụng header / footer theme) */
.rt-ks { --rt-teal: #31827B; --rt-teal-dark: #164E49; --rt-teal-light: #EBF5F4; --rt-coral: #EE826C; --rt-coral-dark: #E06A52; --rt-coral-bg: #FFF3F0; --rt-gold: #F59E0B;
  --rt-bg-cream: #FFFBF4; --rt-surface: #FFFFFF; --rt-border: #EAE3D5; --rt-text-dark: #1E293B; --rt-text-muted: #64748B; --rt-radius-lg: 16px; --rt-radius-md: 12px; --rt-radius-sm: 8px;
  font-family: 'Be Vietnam Pro', sans-serif; background-color: var(--rt-bg-cream); color: var(--rt-text-dark); line-height: 1.5; font-size: 16px; }
.rt-ks *, .rt-ks *::before, .rt-ks *::after { box-sizing: border-box; }
.rt-ks h1, .rt-ks h2, .rt-ks h3, .rt-ks p { margin: 0; padding: 0; }
.rt-ks a { color: inherit; text-decoration: none; }
.rt-ks .rt-container { max-width: 1200px; margin: 0 auto; padding: 20px 16px 60px; }
.rt-ks .rt-breadcrumb { font-size: 12.5px; color: var(--rt-text-muted); margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.rt-ks .rt-breadcrumb a:hover { color: var(--rt-teal); }
.rt-ks .rt-hotel-header { margin-bottom: 20px; }
.rt-ks .rt-badges-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 8px; }
.rt-ks .rt-badge { font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px; }
.rt-ks .rt-badge-area { background: var(--rt-teal-light); color: var(--rt-teal-dark); }
.rt-ks .rt-badge-priority { background: #9B7436; color: #FFFFFF; }
.rt-ks .rt-stars { color: var(--rt-gold); font-size: 14px; letter-spacing: 1px; }
.rt-ks .rt-hotel-title { font-size: 28px; font-weight: 800; color: var(--rt-teal-dark); letter-spacing: -0.02em; margin-bottom: 6px; text-transform: uppercase; line-height: 1.2; }
.rt-ks .rt-hotel-address { font-size: 13.5px; color: var(--rt-text-muted); display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 14px; }
.rt-ks .rt-map-link { color: var(--rt-teal); font-weight: 600; text-decoration: underline; }
.rt-ks .rt-highlight-pills { display: flex; flex-wrap: wrap; gap: 8px; }
.rt-ks .rt-pill { font-size: 12.5px; font-weight: 500; color: var(--rt-teal-dark); background: #FFFFFF; border: 1px solid #D9E6E4; padding: 5px 12px; border-radius: 999px; display: inline-flex; align-items: center; gap: 5px; }
.rt-ks .rt-gallery { display: grid; grid-template-columns: 1.5fr 1fr 1fr; grid-template-rows: 195px 195px; gap: 10px; border-radius: var(--rt-radius-lg); overflow: hidden; margin-bottom: 24px; }
.rt-ks .rt-gallery-item { position: relative; overflow: hidden; background: #E2E8F0; }
.rt-ks .rt-gallery-item.main { grid-row: span 2; }
.rt-ks .rt-gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.3s ease; }
.rt-ks .rt-gallery-item:hover img { transform: scale(1.03); }
.rt-ks .rt-gallery-trong { display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; font-weight: 700; padding: 12px; }
.rt-ks .rt-gallery-btn { position: absolute; right: 12px; bottom: 12px; background: rgba(15, 23, 42, 0.78); color: #FFFFFF; font-family: inherit; font-size: 12px; font-weight: 600; padding: 7px 14px; border-radius: var(--rt-radius-sm); border: none; cursor: pointer; backdrop-filter: blur(4px); }
.rt-ks .rt-subnav { display: flex; gap: 24px; border-bottom: 1px solid var(--rt-border); margin-bottom: 24px; overflow-x: auto; white-space: nowrap; }
.rt-ks .rt-subnav-link { font-size: 14px; font-weight: 600; color: var(--rt-text-muted); padding: 12px 0; border-bottom: 2.5px solid transparent; transition: all 0.2s ease; }
.rt-ks .rt-subnav-link.active, .rt-ks .rt-subnav-link:hover { color: var(--rt-teal-dark); border-bottom-color: var(--rt-teal); }
.rt-ks .rt-main-layout { display: grid; grid-template-columns: 1fr 350px; gap: 28px; align-items: start; }
.rt-ks .rt-section { margin-bottom: 32px; scroll-margin-top: 90px; }
.rt-ks .rt-section-title { font-size: 19px; font-weight: 800; color: var(--rt-teal-dark); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
.rt-ks .rt-desc { font-size: 14px; color: #334155; margin-bottom: 16px; line-height: 1.65; }
.rt-ks .rt-desc p + p { margin-top: 10px; }
.rt-ks .rt-quick-info-row { display: flex; flex-wrap: wrap; gap: 10px; }
.rt-ks .rt-info-chip { font-size: 12.5px; font-weight: 500; background: #FFFFFF; border: 1px solid var(--rt-border); padding: 7px 12px; border-radius: var(--rt-radius-sm); display: inline-flex; align-items: center; gap: 6px; color: var(--rt-text-dark); }
.rt-ks .rt-room-list { display: flex; flex-direction: column; gap: 14px; }
.rt-ks .rt-room-card { background: var(--rt-surface); border: 1px solid var(--rt-border); border-radius: var(--rt-radius-md); padding: 14px; display: grid; grid-template-columns: 180px 1fr 155px; gap: 16px; align-items: center; transition: border-color 0.2s ease, box-shadow 0.2s ease; }
.rt-ks .rt-room-card.khong-anh { grid-template-columns: 1fr 155px; }
.rt-ks .rt-room-card:hover { border-color: var(--rt-teal); box-shadow: 0 6px 18px rgba(49, 130, 123, 0.08); }
.rt-ks .rt-room-thumb { width: 100%; height: 122px; border-radius: var(--rt-radius-sm); overflow: hidden; background: #E2E8F0; }
.rt-ks .rt-room-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.rt-ks .rt-room-details { display: flex; flex-direction: column; gap: 6px; }
.rt-ks .rt-room-name { font-size: 15.5px; font-weight: 700; color: var(--rt-text-dark); }
.rt-ks .rt-room-specs { font-size: 12.5px; color: var(--rt-text-muted); line-height: 1.45; }
.rt-ks .rt-room-perks { font-size: 12.5px; color: var(--rt-teal-dark); font-weight: 500; line-height: 1.45; }
.rt-ks .rt-room-action { text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 4px; border-left: 1px dashed var(--rt-border); padding-left: 14px; }
.rt-ks .rt-contact-price { font-size: 13px; font-weight: 700; color: var(--rt-coral-dark); margin-bottom: 4px; }
.rt-ks .rt-btn-coral { background: var(--rt-teal); color: #FFFFFF; font-family: inherit; font-size: 13px; font-weight: 700; border: none; border-radius: var(--rt-radius-sm); padding: 9px 16px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s ease; white-space: nowrap; }
.rt-ks .rt-btn-coral:hover { background: var(--rt-teal-dark); } /* nút màu xanh của web (chị Hân 28/12/2026) */
.rt-ks .rt-btn-coral:disabled { opacity: .6; cursor: wait; }
.rt-ks .rt-amenities-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px 16px; background: #FFFFFF; border: 1px solid var(--rt-border); border-radius: var(--rt-radius-md); padding: 18px; }
.rt-ks .rt-amenity-item { font-size: 13.5px; color: var(--rt-text-dark); display: flex; align-items: center; gap: 8px; }
.rt-ks .rt-check { color: var(--rt-teal); font-weight: 800; }
.rt-ks .rt-policy { background: #FFFFFF; border: 1px solid var(--rt-border); border-radius: var(--rt-radius-md); padding: 16px 18px; font-size: 13.5px; color: #334155; }
.rt-ks .rt-policy li { margin: 0 0 6px 18px; }
.rt-ks .rt-map { border-radius: var(--rt-radius-md); overflow: hidden; border: 1px solid var(--rt-border); height: 300px; }
.rt-ks .rt-map iframe { width: 100%; height: 100%; border: 0; }
.rt-ks .rt-sidebar { position: sticky; top: 90px; }
.rt-ks .rt-booking-card { background: var(--rt-surface); border: 1px solid var(--rt-border); border-radius: var(--rt-radius-lg); overflow: hidden; box-shadow: 0 10px 28px rgba(22, 78, 73, 0.08); }
.rt-ks .rt-booking-banner { background: var(--rt-teal-dark); color: #FFFFFF; font-size: 12px; font-weight: 700; letter-spacing: 0.03em; padding: 11px 18px; display: flex; align-items: center; gap: 6px; text-transform: uppercase; }
.rt-ks .rt-booking-body { padding: 20px 18px; }
.rt-ks .rt-booking-title { font-size: 17px; font-weight: 800; color: var(--rt-text-dark); margin-bottom: 14px; }
.rt-ks .rt-form-group { margin-bottom: 12px; }
.rt-ks .rt-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.rt-ks .rt-form-group label { display: block; font-size: 11.5px; font-weight: 700; color: var(--rt-text-muted); margin-bottom: 3px; }
.rt-ks .rt-input, .rt-ks .rt-select { width: 100%; font-family: inherit; font-size: 13.5px; color: var(--rt-text-dark); background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: var(--rt-radius-sm); padding: 10px 12px; outline: none; transition: border-color 0.2s ease; height: auto; }
.rt-ks .rt-input:focus, .rt-ks .rt-select:focus { border-color: var(--rt-teal); }
.rt-ks .rt-price-box { background: var(--rt-coral-bg); border: 1px solid #FBD5CC; border-radius: var(--rt-radius-md); padding: 14px; margin: 16px 0; }
.rt-ks .rt-price-label { font-size: 12px; color: var(--rt-text-muted); margin-bottom: 2px; }
.rt-ks .rt-price-main { font-size: 20px; font-weight: 800; color: var(--rt-coral-dark); }
.rt-ks .rt-price-sub { font-size: 11.5px; font-weight: 600; color: #9A3412; margin-top: 3px; }
.rt-ks .rt-btn-full { width: 100%; padding: 12px 16px; font-size: 14.5px; }
.rt-ks .rt-trust-list { margin-top: 14px; display: flex; flex-direction: column; gap: 6px; font-size: 12.5px; color: #334155; }
.rt-ks .rt-loi { font-size: 12.5px; font-weight: 600; color: var(--rt-coral-dark); margin: 6px 0 0; }
.rt-ks .rt-ts { margin: 8px 0; min-height: 66px; }
.rt-ks .rt-xong { text-align: center; padding: 26px 18px; }
.rt-ks .rt-xong h3 { font-size: 17px; font-weight: 800; color: var(--rt-teal-dark); margin-bottom: 8px; }
.rt-ks .rt-xong p { font-size: 13px; color: #334155; }
.rt-ks-cf7 { position: absolute; left: -10000px; top: 0; width: 320px; height: 90px; overflow: hidden; }
@media (max-width: 1024px) { .rt-ks .rt-main-layout { grid-template-columns: 1fr; } .rt-ks .rt-sidebar { position: static; } }
@media (max-width: 768px) {
  .rt-ks .rt-gallery { grid-template-columns: 1fr 1fr; grid-template-rows: 220px 120px; }
  .rt-ks .rt-gallery-item.main { grid-column: span 2; grid-row: span 1; }
  .rt-ks .rt-gallery-item:nth-child(n+4) { display: none; }
  .rt-ks .rt-room-card, .rt-ks .rt-room-card.khong-anh { grid-template-columns: 1fr; }
  .rt-ks .rt-room-action { border-left: none; border-top: 1px dashed var(--rt-border); padding-left: 0; padding-top: 12px; flex-direction: row; justify-content: space-between; align-items: center; width: 100%; }
  .rt-ks .rt-amenities-grid { grid-template-columns: repeat(2, 1fr); }
  .rt-ks .rt-hotel-title { font-size: 22px; }
}

/* Khung xem ảnh */
.rt-xem { position: fixed; inset: 0; z-index: 100000; background: rgba(8, 20, 19, .92); display: flex; align-items: center; justify-content: center; padding: 16px; }
.rt-xem[hidden] { display: none; }
.rt-xem figure { margin: 0; max-width: min(1200px, 100%); text-align: center; }
.rt-xem img { max-width: 100%; max-height: calc(100vh - 110px); border-radius: 8px; display: block; margin: 0 auto; }
.rt-xem figcaption { color: #e6f0ee; font: 500 14px/1.4 'Be Vietnam Pro', sans-serif; margin-top: 10px; }
.rt-xem button { position: absolute; background: rgba(255, 255, 255, .14); color: #fff; border: 0; border-radius: 50%; width: 46px; height: 46px; font-size: 30px; line-height: 1; cursor: pointer; }
.rt-xem button:hover { background: rgba(255, 255, 255, .28); }
.rt-xem-dong { top: 16px; right: 16px; }
.rt-xem-lui { left: 16px; top: 50%; transform: translateY(-50%); }
.rt-xem-toi { right: 16px; top: 50%; transform: translateY(-50%); }
.rt-ks .rt-room-thumb { position: relative; }
.rt-ks .rt-room-sl { position: absolute; right: 8px; bottom: 8px; background: rgba(0, 0, 0, .62); color: #fff; font-size: 12px; font-weight: 600; padding: 3px 8px; border-radius: 12px; }
.rt-ks .rt-gallery-btn { cursor: zoom-in; }

/* Thẻ phòng kiểu «Chọn phòng» (chị Hân 26/12/2026) */
.rt-ks .rt-room-card { grid-template-columns: 300px 1fr 190px; align-items: stretch; padding: 16px; }
.rt-ks .rt-room-card.khong-anh { grid-template-columns: 1fr 190px; }
.rt-ks .rt-room-thumb { height: 190px; border-radius: 10px; }
.rt-ks .rt-room-sl { display: inline-flex; align-items: center; gap: 5px; right: 10px; bottom: 10px; padding: 4px 10px; font-size: 13px; }
.rt-ks .rt-room-sl svg { width: 15px; height: 15px; fill: none; stroke: #fff; stroke-width: 2; }
.rt-ks .rt-room-details { gap: 10px; justify-content: flex-start; }
.rt-ks .rt-room-name { font-size: 17px; }
.rt-ks .rt-room-tags { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px 18px; font-size: 13.5px; color: var(--rt-text-dark); }
.rt-ks .rt-room-tags.phu { color: var(--rt-text-muted); }
.rt-ks .rt-room-tags li { display: inline-flex; align-items: center; gap: 7px; }
.rt-ks .rt-room-tags svg { width: 17px; height: 17px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.rt-ks .rt-room-info { align-self: flex-start; background: none; border: 0; padding: 0; font: inherit; font-size: 13.5px; color: var(--rt-text-dark); text-decoration: underline; text-underline-offset: 3px; cursor: pointer; margin-top: auto; }
.rt-ks .rt-room-action { justify-content: flex-end; gap: 10px; }
.rt-ks .rt-sl { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: var(--rt-text-muted); }
.rt-ks .rt-sl button { width: 30px; height: 30px; border-radius: 50%; border: 1px solid var(--rt-border); background: #fff; font-size: 17px; line-height: 1; cursor: pointer; color: var(--rt-text-dark); }
.rt-ks .rt-sl button:hover { border-color: var(--rt-teal); color: var(--rt-teal); }
.rt-ks .rt-sl b { min-width: 18px; text-align: center; color: var(--rt-text-dark); font-size: 15px; }
.rt-ks .rt-room-action .rt-btn-coral { width: 100%; padding: 11px 14px; font-size: 14px; }
.rt-ks .rt-chon { border: 1px dashed var(--rt-border); border-radius: 8px; padding: 8px 10px; font-size: 13px; }
.rt-ks .rt-chon-trong { margin: 0; color: var(--rt-text-muted); line-height: 1.45; }
.rt-ks .rt-chon-dong { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 5px 0; border-bottom: 1px solid var(--rt-border); }
.rt-ks .rt-chon-dong button { border: 0; background: none; font-size: 18px; line-height: 1; cursor: pointer; color: var(--rt-text-muted); }
.rt-ks .rt-chon-tong { margin: 6px 0 0; font-weight: 700; color: var(--rt-teal-dark); }
@media (max-width: 900px) {
  .rt-ks .rt-room-card, .rt-ks .rt-room-card.khong-anh { grid-template-columns: 1fr; }
  .rt-ks .rt-room-thumb { height: 210px; }
  .rt-ks .rt-room-action { flex-wrap: wrap; }
  .rt-ks .rt-room-action .rt-btn-coral { width: auto; }
}

/* Hộp «Thông tin phòng» · «Xem thêm loại phòng» · thanh mục dính (kiểu Trip.com, chị Hân 26/12/2026) */
.rt-hop { position: fixed; inset: 0; z-index: 99990; background: rgba(15, 23, 22, .55); display: flex; align-items: center; justify-content: center; padding: 24px; }
.rt-hop[hidden] { display: none; }
.rt-ks .rt-room-an { display: none; }
.rt-ks .rt-room-them { display: block; width: 100%; margin-top: 14px; padding: 12px; background: var(--rt-surface); border: 1px solid var(--rt-border); border-radius: var(--rt-radius-md); font: inherit; font-size: 14px; font-weight: 600; color: var(--rt-text-dark); cursor: pointer; }
.rt-ks .rt-room-them:hover { border-color: var(--rt-teal); color: var(--rt-teal-dark); }
.rt-ks .rt-subnav { position: sticky; top: 0; z-index: 50; background: var(--rt-bg-cream); align-items: center; justify-content: space-between; overflow: visible; }
.rt-ks .rt-subnav-ds { display: flex; gap: 24px; overflow-x: auto; }
.rt-ks .rt-subnav-nut { flex: none; background: var(--rt-coral); color: #fff; font-size: 13.5px; font-weight: 700; padding: 8px 18px; border-radius: var(--rt-radius-sm); text-decoration: none; }
.rt-ks .rt-subnav-nut:hover { background: var(--rt-coral-dark); color: #fff; }
@media (max-width: 760px) {
  .rt-hop { padding: 0; }
  .rt-ks .rt-subnav-nut { display: none; }
}
/* Giá từ (chị Hân 28/12/2026 — giống trang Routine: «Giá từ … /đêm») */
.rt-ks .rt-contact-price.co-gia { display: flex; flex-direction: column; align-items: flex-end; gap: 1px; color: var(--rt-text-dark); font-weight: 500; }
.rt-ks .rt-contact-price.co-gia small { font-size: 11.5px; color: var(--rt-text-muted); font-weight: 500; }
.rt-ks .rt-contact-price.co-gia b { font-size: 19px; font-weight: 800; color: var(--rt-coral-dark); line-height: 1.2; }
.rt-ks .rt-price-main small { font-size: 13px; font-weight: 600; margin-left: 2px; }
.rt-ks .rt-room-tags.phu li::before { content: "✓"; color: var(--rt-teal); font-weight: 700; }
.rt-ks .rt-room-tags.phu li svg { display: none; }
.rt-ks .rt-room-them-ud { margin: 6px 0 0; font-size: 12.5px; color: var(--rt-teal); font-weight: 600; }

/* Hộp «Thông tin phòng» theo mẫu Routine (chị Hân 28/12/2026) */
.rt-hop-khung { position: relative; background: #fff; border-radius: 16px; width: min(1240px, 100%); height: min(780px, calc(100vh - 48px)); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, .25); }
.rt-hop-dau { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 24px; border-bottom: 1px solid var(--rt-border); }
.rt-hop-ks { display: block; font-size: 13px; color: var(--rt-text-muted); }
.rt-hop-ten { margin: 2px 0 0; font-size: 20px; font-weight: 700; color: var(--rt-text-dark); }
.rt-hop-dong { width: 38px; height: 38px; border: 0; border-radius: 50%; background: #f1f5f4; font-size: 24px; line-height: 1; cursor: pointer; color: #1f2d2b; flex: none; }
.rt-hop-than { flex: 1; min-height: 0; display: grid; grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr); }
.rt-hop-anh { padding: 24px 12px 24px 24px; display: flex; flex-direction: column; gap: 12px; min-height: 0; }
.rt-hop-lon { position: relative; flex: 1; min-height: 0; border-radius: 14px; overflow: hidden; background: #eef3f2; }
.rt-hop-lon img { width: 100%; height: 100%; object-fit: cover; display: block; cursor: zoom-in; }
.rt-hop-lon button { position: absolute; border: 0; cursor: pointer; }
.rt-hop-lui, .rt-hop-toi { top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 50%; background: rgba(255, 255, 255, .92); font-size: 22px; line-height: 1; color: #1f2d2b; box-shadow: 0 2px 8px rgba(0, 0, 0, .15); }
.rt-hop-lui { left: 12px; } .rt-hop-toi { right: 12px; }
.rt-hop-xem { right: 12px; bottom: 12px; padding: 8px 14px; border-radius: 999px; background: rgba(20, 28, 27, .82); color: #fff; font: 600 13.5px 'Be Vietnam Pro', sans-serif; }
.rt-hop-nho { display: flex; gap: 10px; overflow-x: auto; flex: none; scrollbar-width: thin; }
.rt-hop-nho img { width: 130px; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer; flex: none; opacity: .75; border: 2px solid transparent; }
.rt-hop-nho img.dang { opacity: 1; border-color: var(--rt-teal-dark); }
.rt-hop-trong { display: none; color: var(--rt-text-muted); }
.rt-hop-anh.trong .rt-hop-lon, .rt-hop-anh.trong .rt-hop-nho { display: none; }
.rt-hop-anh.trong .rt-hop-trong { display: block; }
.rt-hop-anh.mot .rt-hop-lui, .rt-hop-anh.mot .rt-hop-toi, .rt-hop-anh.mot .rt-hop-nho { display: none; }
.rt-hop-ben { display: flex; flex-direction: column; min-height: 0; }
.rt-hop-nd { flex: 1; overflow-y: auto; padding: 24px 28px 16px 20px; font-size: 14.5px; color: var(--rt-text-dark); }
.rt-hop-nd .rt-room-mota { margin: 0 0 18px; font-size: 15.5px; line-height: 1.55; }
.rt-hop-ts { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 24px; margin-bottom: 6px; }
.rt-hop-ts > div { display: flex; gap: 10px; align-items: flex-start; }
.rt-hop-ts i, .rt-hop-luoi i { flex: none; display: inline-flex; align-items: center; justify-content: center; color: var(--rt-teal-dark); }
.rt-hop-ts i svg { width: 20px; height: 20px; }
.rt-hop-ts small { display: block; font-size: 12px; color: var(--rt-text-muted); }
.rt-hop-ts span { font-weight: 500; line-height: 1.35; }
.rt-hop-nd h4 { margin: 22px 0 12px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--rt-text-muted); }
.rt-hop-luoi { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 12px 20px; }
.rt-hop-luoi li { display: flex; align-items: center; gap: 12px; line-height: 1.4; }
.rt-hop-luoi i { width: 36px; height: 36px; border-radius: 50%; background: var(--rt-teal-light); }
.rt-hop-luoi i svg { width: 18px; height: 18px; }
.rt-hop-luoi.cs li { align-items: flex-start; }
.rt-hop-ts svg, .rt-hop-luoi svg { fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.rt-hop-chan { flex: none; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 28px 16px 20px; border-top: 1px solid var(--rt-border); }
.rt-hop-chan .rt-contact-price { margin: 0; }
.rt-hop-chan .rt-contact-price.co-gia { align-items: flex-start; }
.rt-hop-chon { padding: 12px 28px; font-size: 15px; }
@media (max-width: 860px) {
  .rt-hop { padding: 0; }
  .rt-hop-khung { height: 100%; border-radius: 0; }
  .rt-hop-than { grid-template-columns: 1fr; overflow-y: auto; }
  .rt-hop-anh { padding: 12px; }
  .rt-hop-lon { flex: none; aspect-ratio: 4 / 3; }
  .rt-hop-ben { min-height: auto; }
  .rt-hop-nd { overflow: visible; padding: 12px 16px; }
  .rt-hop-ts, .rt-hop-luoi { grid-template-columns: 1fr; }
  .rt-hop-chan { position: sticky; bottom: 0; background: #fff; padding: 12px 16px; }
}
/* Tạm tính theo từng đêm trong khung đặt phòng */
.rt-ks .rt-tam { list-style: none; margin: 6px 0 8px; padding: 0; display: flex; flex-direction: column; gap: 4px; font-size: 12.5px; color: var(--rt-text-dark); }
.rt-ks .rt-tam b { color: var(--rt-coral-dark); }
RTKS;
?>
</style>
<script id="rt-ks-js">
<?php echo 'window.RT_KS_TEN = ' . wp_json_encode( get_the_title( $id ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ";\nwindow.RT_KS_GIA = " . wp_json_encode( rooty_ks_gia_data( $id ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . ";\n"; ?>
<?php echo <<<'RTKS'
/* Trang chi tiết khách sạn: chọn hạng phòng → điền vào khung bên phải; gửi yêu cầu qua Contact Form 7 (form ẩn .rt-ks-cf7, Turnstile); gửi xong mới báo «đã gửi». */
(function () {
  var f = document.getElementById('rt-ks-form');
  if (!f) return;
  var $ = function (id) { return document.getElementById(id); };
  var iso = function (n) { var d = new Date(); d.setDate(d.getDate() + n); return d.toISOString().slice(0, 10); };
  $('rtks-nhan').min = iso(0); $('rtks-tra').min = iso(1);
  $('rtks-nhan').addEventListener('change', function () { if ($('rtks-tra').value <= this.value) { var d = new Date(this.value); d.setDate(d.getDate() + 1); $('rtks-tra').value = d.toISOString().slice(0, 10); } });
  // Chọn phòng: mỗi hạng có ô số phòng; «Chọn Phòng» đưa hạng đó (kèm số phòng) vào khung yêu cầu — chọn được nhiều hạng.
  var chon = {}, hop = $('rtks-chon');
  var veChon = function () {
    var ten = Object.keys(chon);
    hop.innerHTML = ten.length ? ten.map(function (t) {
      return '<div class="rt-chon-dong"><span><b>' + chon[t] + ' ×</b> ' + t.replace(/</g, '&lt;') + '</span><button type="button" data-bo="' + t.replace(/"/g, '&quot;') + '" aria-label="Bỏ">×</button></div>';
    }).join('') + '<p class="rt-chon-tong">Tổng: ' + ten.reduce(function (n, t) { return n + chon[t]; }, 0) + ' phòng</p>'
      : '<p class="rt-chon-trong">Chưa chọn — bấm «Chọn Phòng» ở hạng phòng muốn đặt (chọn được nhiều hạng), hoặc để Rooty tư vấn.</p>';
    hop.querySelectorAll('[data-bo]').forEach(function (x) { x.onclick = function () { delete chon[x.getAttribute('data-bo')]; veChon(); }; });
    tinh();
  };
  // Tạm tính theo từng đêm (chị Hân 28/12/2026): giai đoạn của hạng phòng ghi đè «Giá từ», cộng phụ thu chung; chỉ là tạm tính, Rooty báo giá chốt.
  var G = window.RT_KS_GIA || { phong: {}, pt: [] }, hopGia = f.querySelector('.rt-price-box'), giaGoc = hopGia ? hopGia.innerHTML : '', tamTinh = '';
  var vnd = function (n) { return n.toLocaleString('vi-VN') + 'đ'; };
  var giaDem = function (p, d) { // null = ngưng bán / chưa có giá
    var gd = (p.gd || []).filter(function (x) { return x.tu <= d && d <= x.den; })[0];
    var g = gd ? (gd.dung ? null : gd.gia) : p.g;
    if (!g) return null;
    (G.pt || []).forEach(function (x) { if (x.tu <= d && d <= x.den) g += x.cong; });
    return g;
  };
  var tinh = function () {
    tamTinh = '';
    if (!hopGia) return;
    var a = $('rtks-nhan').value, b = $('rtks-tra').value, ten = Object.keys(chon);
    if (!a || !b || b <= a || !ten.length) { hopGia.innerHTML = giaGoc; return; }
    var dem = [], d = new Date(a + 'T00:00:00Z'), het = new Date(b + 'T00:00:00Z');
    for (; d < het && dem.length < 60; d.setUTCDate(d.getUTCDate() + 1)) dem.push(d.toISOString().slice(0, 10));
    var tong = 0, du = true, dong = [], ghi = [];
    ten.forEach(function (t) {
      var p = G.phong[t] || {}, cong = 0, thieu = [];
      dem.forEach(function (x) { var g = giaDem(p, x); if (g === null) thieu.push(x.slice(8, 10) + '/' + x.slice(5, 7)); else cong += g; });
      if (thieu.length) { du = false; dong.push('<li>' + chon[t] + ' × ' + t.replace(/</g, '&lt;') + ': <b>liên hệ</b> (đêm ' + thieu.join(', ') + ' chưa có giá / ngưng bán)</li>'); ghi.push(chon[t] + ' × ' + t + ': liên hệ'); return; }
      tong += cong * chon[t];
      dong.push('<li>' + chon[t] + ' × ' + t.replace(/</g, '&lt;') + ' · ' + dem.length + ' đêm: <b>' + vnd(cong * chon[t]) + '</b></li>');
      ghi.push(chon[t] + ' × ' + t + ' · ' + dem.length + ' đêm: ' + vnd(cong * chon[t]));
    });
    hopGia.innerHTML = '<div class="rt-price-label">Tạm tính ' + dem.length + ' đêm</div><ul class="rt-tam">' + dong.join('') + '</ul>'
      + (tong ? '<div class="rt-price-main">' + vnd(tong) + (du ? '' : '<small> + phần liên hệ</small>') + '</div>' : '')
      + '<div class="rt-price-sub">Giá theo từng đêm, đã gồm thuế phí. Đây là tạm tính — Rooty xác nhận phòng trống rồi báo giá chốt.</div>';
    tamTinh = 'Tạm tính: ' + ghi.join('; ') + (tong ? ' — tổng ' + vnd(tong) : '');
  };
  $('rtks-nhan').addEventListener('change', function () { setTimeout(tinh, 0); });
  $('rtks-tra').addEventListener('change', tinh);
  document.querySelectorAll('[data-sl]').forEach(function (w) {
    var so = w.querySelector('b');
    w.querySelector('[data-sl-tru]').onclick = function () { so.textContent = Math.max(1, +so.textContent - 1); };
    w.querySelector('[data-sl-cong]').onclick = function () { so.textContent = Math.min(20, +so.textContent + 1); };
  });
  document.querySelectorAll('[data-ks-phong]').forEach(function (b) {
    b.addEventListener('click', function () {
      var w = b.parentNode.querySelector('[data-sl] b');
      chon[b.getAttribute('data-ks-phong')] = w ? +w.textContent : 1;
      veChon();
      $('rtBookingFormBox').scrollIntoView({ behavior: 'smooth', block: 'center' });
      setTimeout(function () { (!$('rtks-nhan').value ? $('rtks-nhan') : $('rtks-ten')).focus(); }, 400);
    });
  });
  document.querySelectorAll('.rt-ks .rt-subnav-link').forEach(function (a) {
    a.addEventListener('click', function () { document.querySelectorAll('.rt-ks .rt-subnav-link').forEach(function (x) { x.classList.toggle('active', x === a); }); });
  });

  var cf = document.querySelector('.rt-ks-cf7 form.wpcf7-form'), loi = $('rtks-loi'), nut = f.querySelector('button[type="submit"]');
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var bao = function (t) { loi.textContent = t; loi.hidden = !t; };
  var ngay = function (s) { var p = String(s || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  f.addEventListener('submit', function (e) {
    e.preventDefault();
    var ten = $('rtks-ten').value.trim(), sdt = $('rtks-sdt').value.trim();
    if (!$('rtks-nhan').value || !$('rtks-tra').value) { bao('Vui lòng chọn ngày nhận và trả phòng.'); return; }
    if (!ten || sdt.replace(/\D/g, '').length < 9) { bao('Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
    if (!cf) { bao('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    set('noi-dung', ['[Dịch vụ] Đặt phòng khách sạn – ' + (window.RT_KS_TEN || ''), '(trang chi tiết khách sạn)', 'Nhận phòng: ' + ngay($('rtks-nhan').value), 'Trả phòng: ' + ngay($('rtks-tra').value),
      'Số khách: ' + $('rtks-nl').value + ' người lớn, ' + $('rtks-te').value + ' trẻ em',
      'Phòng: ' + (Object.keys(chon).map(function (t) { return chon[t] + ' × ' + t; }).join('; ') || 'Để Rooty tư vấn'), tamTinh, 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      bao(''); nut.disabled = true;
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut.disabled = false;
        if (ev.type === 'wpcf7mailsent') {
          f.innerHTML = '<div class="rt-xong"><h3>Đã gửi yêu cầu đặt phòng</h3><p>Yêu cầu này <strong>chưa phải xác nhận đặt phòng</strong>. Rooty Trip sẽ kiểm tra phòng trống với khách sạn, gọi hoặc nhắn Zalo báo giá; phòng chỉ được giữ khi Rooty đã xác nhận.</p></div>';
          return;
        }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        bao((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    var o = f.querySelector('.rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts'; nut.before(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    bao('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  });
})();

/* Khung xem ảnh: bấm ảnh đầu trang / ảnh phòng → xem to, trước / sau, phím ← → Esc. */
(function () {
  var el = document.getElementById('rt-ks-anh');
  if (!el) return;
  var ds = JSON.parse(el.textContent || '{}'), list = [], i = 0;
  var o = document.createElement('div');
  o.className = 'rt-xem'; o.hidden = true;
  o.innerHTML = '<button type="button" class="rt-xem-dong" aria-label="Đóng">×</button><button type="button" class="rt-xem-lui" aria-label="Ảnh trước">‹</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" class="rt-xem-toi" aria-label="Ảnh sau">›</button>';
  document.body.appendChild(o);
  var img = o.querySelector('img'), cap = o.querySelector('figcaption');
  var ve = function () { img.src = list[i].u; img.alt = list[i].a; cap.textContent = list[i].a + ' · ' + (i + 1) + '/' + list.length; };
  var di = function (n) { i = (i + n + list.length) % list.length; ve(); };
  var dong = function () { o.hidden = true; document.body.style.overflow = document.querySelector('.rt-hop:not([hidden])') ? 'hidden' : ''; };
  window.rtXemAnh = function (k, n) { list = ds[k] || []; if (!list.length) return; i = n || 0; ve(); o.hidden = false; document.body.style.overflow = 'hidden'; };
  document.querySelectorAll('[data-xem]').forEach(function (b) {
    var l = ds[b.getAttribute('data-xem')] || [];
    if (!l.length) return;
    b.style.cursor = 'zoom-in';
    b.addEventListener('click', function () { list = l; i = +b.getAttribute('data-i') || 0; ve(); o.hidden = false; document.body.style.overflow = 'hidden'; });
  });
  o.querySelector('.rt-xem-dong').onclick = dong;
  o.querySelector('.rt-xem-lui').onclick = function () { di(-1); };
  o.querySelector('.rt-xem-toi').onclick = function () { di(1); };
  o.addEventListener('click', function (e) { if (e.target === o) dong(); });
  document.addEventListener('keydown', function (e) { if (o.hidden) return; if (e.key === 'Escape') { e.preventDefault(); dong(); } if (e.key === 'ArrowLeft') di(-1); if (e.key === 'ArrowRight') di(1); });
})();

/* Hộp «Thông tin phòng» theo mẫu Routine (chị Hân 28/12/2026): đầu hộp tên KS + tên phòng; trái ảnh lớn ‹ › + hàng ảnh nhỏ + «Xem N ảnh»;
 * phải mô tả, ô thông số, Quyền lợi / Tiện nghi / Chính sách; chân hộp giá + «Chọn phòng». «Xem thêm N loại phòng»; thanh mục dính đầu trang. */
(function () {
  var el = document.getElementById('rt-ks-anh');
  var ds = el ? JSON.parse(el.textContent || '{}') : {};
  var m = document.createElement('div');
  m.className = 'rt-ks rt-hop'; m.hidden = true;
  m.innerHTML = '<div class="rt-hop-khung" role="dialog" aria-modal="true"><div class="rt-hop-dau"><div><small class="rt-hop-ks"></small><h3 class="rt-hop-ten"></h3></div><button type="button" class="rt-hop-dong" aria-label="Đóng">×</button></div>'
    + '<div class="rt-hop-than"><div class="rt-hop-anh"><div class="rt-hop-lon"><img alt=""><button type="button" class="rt-hop-lui" aria-label="Ảnh trước">‹</button><button type="button" class="rt-hop-toi" aria-label="Ảnh sau">›</button><button type="button" class="rt-hop-xem"></button></div><div class="rt-hop-nho"></div><p class="rt-hop-trong">Ảnh phòng đang cập nhật.</p></div>'
    + '<div class="rt-hop-ben"><div class="rt-hop-nd"></div><div class="rt-hop-chan"><div class="rt-hop-gia-o"></div><button type="button" class="rt-btn-coral rt-hop-chon">Chọn phòng</button></div></div></div></div>';
  document.body.appendChild(m);
  var h1 = document.querySelector('.rt-ks h1');
  m.querySelector('.rt-hop-ks').textContent = h1 ? h1.textContent.trim() : '';
  var the = null, list = [], k = 0, key = '';
  var lon = m.querySelector('.rt-hop-lon img'), nho = m.querySelector('.rt-hop-nho');
  var ve = function () {
    if (!list.length) return;
    lon.src = list[k].u; lon.alt = list[k].a;
    nho.querySelectorAll('img').forEach(function (x, n) { x.classList.toggle('dang', n === k); });
  };
  var di = function (n) { k = (k + n + list.length) % list.length; ve(); };
  var dong = function () { m.hidden = true; document.body.style.overflow = ''; };
  document.querySelectorAll('.rt-room-thumb[data-phong-i], .rt-room-info[data-phong-i]').forEach(function (b) {
    b.addEventListener('click', function () {
      key = 'p' + b.getAttribute('data-phong-i'); list = ds[key] || []; k = 0;
      the = b.closest('.rt-room-card');
      var nd = m.querySelector('.rt-hop-nd');
      nd.innerHTML = the.querySelector('.rt-room-tpl').innerHTML;
      var ten = nd.querySelector('.rt-room-name');
      m.querySelector('.rt-hop-ten').textContent = ten ? ten.textContent : '';
      if (ten) ten.remove();
      var gia = nd.querySelector('.rt-hop-gia');
      m.querySelector('.rt-hop-gia-o').innerHTML = gia ? gia.innerHTML : '';
      if (gia) gia.remove();
      m.querySelector('.rt-hop-anh').classList.toggle('trong', !list.length);
      m.querySelector('.rt-hop-anh').classList.toggle('mot', list.length < 2);
      m.querySelector('.rt-hop-xem').textContent = '⤢ Xem ' + list.length + ' ảnh';
      nho.innerHTML = list.map(function (a, n) { return '<img src="' + a.u + '" alt="' + a.a.replace(/"/g, '&quot;') + '" data-k="' + n + '" loading="lazy">'; }).join('');
      nho.querySelectorAll('img').forEach(function (x) { x.onclick = function () { k = +x.getAttribute('data-k'); ve(); }; });
      ve();
      m.querySelector('.rt-hop-ben').scrollTop = 0;
      m.hidden = false; document.body.style.overflow = 'hidden';
    });
  });
  m.querySelector('.rt-hop-lui').onclick = function () { di(-1); };
  m.querySelector('.rt-hop-toi').onclick = function () { di(1); };
  var xem = function () { if (window.rtXemAnh && list.length) window.rtXemAnh(key, k); };
  m.querySelector('.rt-hop-xem').onclick = xem;
  lon.onclick = xem;
  m.querySelector('.rt-hop-dong').onclick = dong;
  m.addEventListener('click', function (e) { if (e.target === m) dong(); });
  document.addEventListener('keydown', function (e) {
    var xv = document.querySelector('.rt-xem');
    if (m.hidden || e.defaultPrevented || (xv && !xv.hidden)) return;
    if (e.key === 'Escape') dong();
    if (e.key === 'ArrowLeft') di(-1);
    if (e.key === 'ArrowRight') di(1);
  });
  m.querySelector('.rt-hop-chon').onclick = function () { dong(); if (the) the.querySelector('[data-ks-phong]').click(); };

  var them = document.querySelector('.rt-room-them');
  if (them) them.onclick = function () { document.querySelectorAll('.rt-room-an').forEach(function (x) { x.classList.remove('rt-room-an'); }); them.remove(); };

  // thanh mục dính: đặt dưới thanh admin / header cố định (nếu có); tô mục đang xem
  var nav = document.querySelector('.rt-ks .rt-subnav');
  if (!nav) return;
  // header theme chỉ «fixed» khi đã cuộn (lớp .sticky, có lúc trượt ẩn) → đo lại mỗi lần cuộn
  var dinh = function () {
    var ab = document.getElementById('wpadminbar'), y = ab && getComputedStyle(ab).position === 'fixed' ? ab.getBoundingClientRect().bottom : 0;
    document.querySelectorAll('header').forEach(function (h) {
      if (h.closest('.rt-ks') || getComputedStyle(h).position !== 'fixed') return;
      var r = h.getBoundingClientRect();
      if (r.bottom > y && r.top < y + 5) y = r.bottom;
    });
    nav.style.top = Math.max(0, Math.round(y)) + 'px';
  };
  var cho = 0;
  dinh(); window.addEventListener('resize', dinh); window.addEventListener('load', dinh);
  document.querySelectorAll('header').forEach(function (h) { h.addEventListener('transitionend', dinh); h.addEventListener('animationend', dinh); });
  window.addEventListener('scroll', function () { if (!cho) cho = requestAnimationFrame(function () { cho = 0; dinh(); }); }, { passive: true });
  var muc = [].slice.call(nav.querySelectorAll('.rt-subnav-link')).map(function (a) { return [a, document.querySelector(a.getAttribute('href'))]; }).filter(function (x) { return x[1]; });
  window.addEventListener('scroll', function () {
    var top = nav.getBoundingClientRect().bottom + 20, cur = muc[0];
    muc.forEach(function (x) { if (x[1].getBoundingClientRect().top <= top) cur = x; });
    muc.forEach(function (x) { x[0].classList.toggle('active', x === cur); });
  }, { passive: true });
})();
RTKS;
?>
</script>
	<?php
	get_footer();
	exit;
} );
