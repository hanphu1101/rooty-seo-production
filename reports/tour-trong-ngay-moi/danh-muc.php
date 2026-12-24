/* ===================================================================================================
 * Trang danh mục «Tour Phú Quốc trong ngày» giao diện mới (chị Hân 22/12/2026) — xem thử ?giao_dien=moi (noindex).
 * Thiết kế theo bản mẫu netlify (reports/trang-moi-local/tour-phu-quoc-trong-ngay): banner + ô tìm, khối tour gợi ý,
 * thanh lọc khu vực / khung giờ, lưới thẻ tour, khối cam kết. Dữ liệu lấy từ web, không nhập lại:
 * - H1 = ô «title_product_page» của trang; mô tả banner = mô tả SEO của trang (Rank Math).
 * - Khối gợi ý (thẻ gọn theo mẫu 22/12) = các nhóm «product_hot» của trang (tên tab + tour chọn trong quản trị, không giới hạn số tour); tiêu đề khối sửa ở «Cài đặt tour trong ngày».
 * - Lưới tour = sản phẩm trong danh mục ô «mona_page_tour_cat»: ảnh, tên, giờ tour, điểm nổi bật, giá gói đầu (CMS tour).
 * - Nội dung SEO bên dưới = ô «content_tour_page» giữ nguyên (H2/H3 như cũ).
 * Bỏ số liệu không có nguồn của bản mẫu (lượt khách/tuần, «Nổi bật #1», đời xe…).
 * =================================================================================================== */

/* Khung quản trị trang danh mục (chị Hân 22/12/2026, kiểu khung trang vé): chữ trên trang sửa trong trang «Tour Phú Quốc trong ngày».
 * Ô để trống = trang hiện chữ mặc định như hiện tại. */
const ROOTY_TND_DM_TRANG = 41;
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$k   = function ( $n ) {
		return 'field_rttnddm_' . $n;
	};
	$t   = function ( $n, $label, $mac, $w = 33, $them = array() ) use ( $k ) {
		return array( 'key' => $k( $n ), 'label' => $label, 'name' => 'rt_dm_' . $n, 'type' => 'text', 'placeholder' => $mac, 'wrapper' => array( 'width' => (string) $w ) ) + $them;
	};
	$tab = function ( $n, $label ) use ( $k ) {
		return array( 'key' => $k( 'tab_' . $n ), 'label' => $label, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
	};
	$msg = function ( $n, $m ) use ( $k ) {
		return array( 'key' => $k( 'msg_' . $n ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => $m, 'esc_html' => 0 );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rttnd_danhmuc',
		'title'      => 'Rooty · Trang danh mục tour trong ngày (giao diện mới)',
		'location'   => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TND_DM_TRANG ) ) ),
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'fields'     => array(
			$msg( 'chung', 'Ô để trống = trang hiện chữ mặc định (chữ mờ trong ô). Xem thử: <a href="' . esc_url( home_url( '/tour-phu-quoc-trong-ngay/?giao_dien=moi' ) ) . '" target="_blank">mở trang mới ↗</a>. Danh sách tour, ảnh, giá, giờ lấy tự động từ từng tour; số tour tự đếm.' ),
			$tab( 1, '① Banner & ô tìm' ),
			$msg( 'h1', '<strong>Tiêu đề H1</strong> = ô «Tiêu đề trang» (title_product_page) bên dưới; <strong>mô tả dưới H1</strong> = mô tả SEO của Rank Math. Giữ nguyên để không đổi SEO.' ),
			$t( 'nhan', 'Nhãn trên H1', '✨ TOUR TRONG NGÀY PHÚ QUỐC', 34 ),
			$t( 'so_1', 'Chữ ô số 1', 'Tour trong ngày' ),
			$t( 'so_2', 'Chữ ô số 2', 'Tour Nam Đảo' ),
			$t( 'so_3', 'Chữ ô số 3', 'Tour Bắc Đảo', 34 ),
			$t( 'tim_1', 'Tab tìm · tất cả', '🧭 Tất cả Tour Trong Ngày' ),
			$t( 'tim_2', 'Tab tìm · Nam Đảo (số tour tự thêm)', '🚤 Tour Nam Đảo' ),
			$t( 'tim_3', 'Tab tìm · Bắc Đảo (số tour tự thêm)', '🌴 Tour Bắc Đảo', 34 ),
			$t( 'o_kv', 'Nhãn ô khu vực', 'Tuyến khu vực' ),
			$t( 'o_ca', 'Nhãn ô khung giờ', 'Khung giờ khởi hành' ),
			$t( 'o_q', 'Nhãn ô tìm chữ', 'Tìm tên tour / đảo muốn đi', 34 ),
			$t( 'kv_tat', 'Lựa chọn «tất cả tuyến»', 'Tất cả tuyến Phú Quốc' ),
			$t( 'ca_tat', 'Lựa chọn «mọi khung giờ»', 'Mọi khung giờ' ),
			$t( 'goi_y', 'Chữ gợi ý trong ô tìm', 'VD: 3 đảo, Hòn Thơm, Rạch Vẹm…', 34 ),
			$t( 'ca_sang', 'Khung giờ buổi sáng', 'Buổi sáng – Cả ngày' ),
			$t( 'ca_chieu', 'Khung giờ buổi chiều', 'Buổi chiều – Tối' ),
			$t( 'nut_tim', 'Nút tìm', '🔍 Tìm Tour Ngay', 34 ),
			$tab( 2, '② Tour gợi ý & nút lọc' ),
			$msg( 'sp', '<strong>Tab và tour của khối gợi ý</strong>: ô «Sản phẩm nổi bật» bên dưới (mỗi dòng = một tab: tên tab + chọn bao nhiêu tour cũng được; tắt «active» để ẩn tab).' ),
			$t( 'sp_td', 'Tiêu đề khối gợi ý', '✨ Tour được chọn nhiều', 50 ),
			$t( 'sp_nut', 'Nút trên thẻ gợi ý', 'Đặt ngay', 50 ),
			$t( 'kv_1', 'Nút lọc · tất cả (số tour tự thêm)', 'Tất cả' ),
			$t( 'kv_2', 'Nút lọc · Nam Đảo', '🏝️ Nam Đảo' ),
			$t( 'kv_3', 'Nút lọc · Bắc Đảo', '⭐ Bắc Đảo', 34, array( 'instructions' => 'Tour thuộc Nam / Bắc Đảo: ô «Khu vực (trang danh mục)» trong tab ① của từng tour.' ) ),
			$tab( 3, '③ Lưới tour' ),
			$t( 'luoi_1', 'Chữ sau «Đang hiển thị X / Y»', 'chương trình Tour Phú Quốc trong ngày', 50 ),
			$t( 'luoi_2', 'Dòng ghi chú bên phải', 'Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour', 50 ),
			$t( 'gia_nhan', 'Nhãn trên giá', 'Giá trọn gói/khách', 50 ),
			$t( 'nut_dat', 'Nút trên thẻ tour (máy tính)', 'Đặt tour ngay', 25 ),
			$t( 'nut_dat_dd', 'Nút trên thẻ tour (điện thoại, chữ ngắn)', 'Đặt ngay', 25 ),
			$t( 'ngung', 'Thẻ tour ngưng bán · chữ thay giá', 'Ngưng bán', 25, array( 'instructions' => 'Tour nào ngưng bán: bật ô «Ngưng bán» ở tab ① của tour.' ) ),
			$t( 'nut_xem', 'Thẻ tour ngưng bán · chữ nút', 'Xem tour', 25 ),
			$t( 'trong_td', 'Khi lọc không ra tour · tiêu đề', 'Không tìm thấy tour phù hợp', 50 ),
			array( 'key' => $k( 'trong_mt' ), 'label' => 'Khi lọc không ra tour · mô tả', 'name' => 'rt_dm_trong_mt', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.', 'wrapper' => array( 'width' => '50' ) ),
			$tab( 4, '④ Cam kết' ),
			$t( 'ck_nhan', 'Nhãn nhỏ', '🌿 Cam kết của Rooty Trip', 30 ),
			$t( 'ck_td', 'Tiêu đề (H2)', 'Vì sao du khách chọn Tour trong ngày của Rooty Trip?', 70 ),
			array( 'key' => $k( 'ck_mt' ), 'label' => 'Mô tả', 'name' => 'rt_dm_ck_mt', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.' ),
			array( 'key' => $k( 'ck_ds' ), 'label' => 'Các ô cam kết (kéo để đổi thứ tự)', 'name' => 'rt_dm_ck_ds', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm ô',
				'instructions' => 'Để trống cả danh sách = hiện 4 ô mặc định (Chụp hình & Flycam · Đưa đón tận nơi · Giá rõ ràng · Hoàn hủy theo chính sách). Chỉ ghi điều có thật, có nguồn; chính sách hoàn hủy phải khớp trang chính sách.',
				'sub_fields'   => array(
					array( 'key' => $k( 'ck_anh' ), 'label' => 'Ảnh biểu tượng (vuông, nền trong)', 'name' => 'anh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'library' => 'all', 'wrapper' => array( 'width' => '14' ) ),
					array( 'key' => $k( 'ck_icon' ), 'label' => 'Hoặc emoji (khi không có ảnh)', 'name' => 'icon', 'type' => 'text', 'placeholder' => '📸', 'instructions' => 'Windows: bấm phím Windows + dấu chấm (.) để chọn emoji.', 'wrapper' => array( 'width' => '14' ) ),
					array( 'key' => $k( 'ck_ten' ), 'label' => 'Tiêu đề (H3)', 'name' => 'tieu_de', 'type' => 'text', 'wrapper' => array( 'width' => '28' ) ),
					array( 'key' => $k( 'ck_noi' ), 'label' => 'Nội dung', 'name' => 'mo_ta', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
				),
			),
		),
	) );
} );

/** Chữ trang danh mục: ô quản trị của trang, trống thì dùng chữ mặc định. */
function rooty_tnd_dm_chu( $page, $ten, $mac ) {
	$v = trim( (string) get_field( 'rt_dm_' . $ten, $page ) );
	return '' !== $v ? $v : $mac;
}

/** Một thẻ tour cho trang danh mục (dữ liệu từ ô theme + CMS giá của tour). */
function rooty_tnd_dm_the( $pid ) {
	$ten = html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' );
	$goi = function_exists( 'rooty_tnd_goi' ) ? rooty_tnd_goi( $pid ) : array();
	$g   = array( 'nl' => 0, 'goc' => 0 );
	foreach ( $goi as $x ) { // gói đầu có giá (thường là tour ghép)
		if ( $x['nl'] > 0 ) {
			$g = $x;
			break;
		}
	}
	$wc = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	if ( ! $g['nl'] && $wc && (float) $wc->get_price() > 0 ) { // gói chưa nhập giá → giá WooCommerce (trang cũ đang hiện)
		$g = array( 'nl' => (int) $wc->get_price(), 'goc' => (int) $wc->get_regular_price() );
	}
	$cfg = function_exists( 'rooty_tnd_cfg' ) ? rooty_tnd_cfg( $pid ) : null;
	$goc = 0;
	if ( $g['nl'] && $cfg && $cfg['b2c'] && ( ! $cfg['b2c_den'] || wp_date( 'Y-m-d' ) <= $cfg['b2c_den'] ) ) {
		$goc = $g['nl'] + $cfg['b2c']; // giá gạch = giá bán + ưu đãi B2C (như trang tour)
	} elseif ( ! empty( $g['goc'] ) && $g['goc'] > $g['nl'] ) {
		$goc = $g['goc'];
	}
	$hl = array();
	foreach ( (array) get_field( 'endow_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$hl[] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	// giờ đi – về = mốc giờ đầu / cuối của lịch trình (như trang tour); ô «Giờ tour» của theme chỉ dùng khi có dạng giờ
	$moc = '';
	foreach ( function_exists( 'rooty_tnd_muc' ) ? rooty_tnd_muc( $pid ) : array() as $m ) {
		$moc .= (string) ( $m['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			$moc .= is_array( $b ) ? (string) ( $b['desc_faqs_list_desc_single_product'] ?? '' ) : '';
		}
	}
	$tg = function_exists( 'rooty_tnd_gio_html' ) ? rooty_tnd_gio_html( rooty_tnd_moc( wpautop( $moc ) ) ) : '';
	$o  = trim( wp_strip_all_tags( (string) get_field( 'time_single_product', $pid ) ) );
	if ( ! $tg && preg_match( '/\d{1,2}[:h]\d{2}/', $o ) ) {
		$tg = $o;
	}
	$gio = preg_match( '/(\d{1,2})[:h]/', $tg, $m ) ? (int) $m[1] : 8;
	$kv  = function_exists( 'rooty_tnd_vi' ) ? (string) get_field( 'rt_bt_kv', rooty_tnd_vi( $pid ) ) : ''; // chọn tay ở CMS tour (tab ①)
	$tvi = function_exists( 'rooty_tnd_vi' ) ? html_entity_decode( get_the_title( rooty_tnd_vi( $pid ) ), ENT_QUOTES, 'UTF-8' ) : $ten; // đoán khu vực theo tên tiếng Việt
	$bac = 'bac-dao' === $kv || ( '' === $kv ) && (bool) preg_match( '/bắc đảo|rạch vẹm|vinwonders|safari|grand world|gành dầu|cửa cạn/iu', $tvi ) && ! preg_match( '/đảo phú quốc và cáp treo|cano|nam đảo/iu', $tvi );
	$img = get_the_post_thumbnail_url( $pid, 'large' );
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $pid ), '_wp_attachment_image_alt', true ) ) ?: $ten;
	return array(
		'id'   => (int) $pid,
		'ten'  => $ten,
		'url'  => get_permalink( $pid ),
		'img'  => $img ? $img : '',
		'alt'  => $alt,
		'tg'   => $tg,
		'ca'   => $gio >= 13 ? 'afternoon' : 'morning',
		'kv'   => $bac ? 'bac-dao' : 'nam-dao',
		'hl'   => array_slice( $hl, 0, 3 ),
		'gia'  => (int) $g['nl'],
		'goc'  => (int) $goc,
		'ngung' => function_exists( 'rooty_tnd_vi' ) && (bool) get_field( 'rt_bt_ngung', rooty_tnd_vi( $pid ) ), // ô «Ngưng bán» tab ① của tour
	);
}

/** HTML giá của thẻ (giá gạch + % giảm như mẫu). */
function rooty_tnd_dm_gia( $t, $ngung = 'Ngưng bán' ) {
	if ( ! empty( $t['ngung'] ) ) {
		return '<span class="price-sale price-ngung">' . esc_html( $ngung ) . '</span>'; // chỉ tour bật «Ngưng bán» — chị Hân 24/12/2026
	}
	if ( ! $t['gia'] ) {
		return '<span class="price-sale">Liên hệ</span>';
	}
	$o = '';
	if ( $t['goc'] > $t['gia'] ) {
		$o = '<div class="price-old-row"><span class="price-old">' . esc_html( rooty_tnd_tien( $t['goc'] ) ) . '</span><span class="discount-tag">-' . (int) round( ( $t['goc'] - $t['gia'] ) / $t['goc'] * 100 ) . '%</span></div>';
	}
	return $o . '<span class="price-sale">' . esc_html( rooty_tnd_tien( $t['gia'] ) ) . '</span>';
}

function rooty_tnd_dm_trang( $page ) {
	$vi   = (int) apply_filters( 'wpml_object_id', $page, 'page', true, 'vi' );
	$h1   = trim( wp_strip_all_tags( (string) get_field( 'title_product_page', $page ) ) ) ?: get_the_title( $page );
	$mota = trim( wp_strip_all_tags( (string) get_post_meta( $page, 'rank_math_description', true ) ) );
	$term = get_field( 'mona_page_tour_cat', $vi ); // danh sách + thứ tự theo bản tiếng Việt; bản dịch đổi sang sản phẩm dịch tương ứng
	$ngu  = defined( 'ICL_LANGUAGE_CODE' ) ? (string) ICL_LANGUAGE_CODE : 'vi';
	$dich = function ( $id ) use ( $ngu ) { // sản phẩm ở ngôn ngữ đang xem (chưa dịch → bỏ)
		if ( 'vi' === $ngu ) {
			return (int) $id;
		}
		$t = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', false, $ngu );
		return $t && 'publish' === get_post_status( $t ) ? $t : 0;
	};
	$term = is_array( $term ) ? reset( $term ) : $term;
	$tid  = is_object( $term ) ? $term->term_id : (int) $term;
	$ids  = $tid ? get_posts( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 60,
		'fields'         => 'ids',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $tid ) ), // phpcs:ignore
	) ) : array();
	// Thứ tự theo trang «Re-order» (plugin ReOrder Post Within Categories: meta «_rpwc2» = mã danh mục, xếp theo meta_id) như trang danh mục cũ — chị Hân 22/12/2026
	if ( $ids ) {
		global $wpdb;
		$hang = array_flip( array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_rpwc2' AND meta_value = %s ORDER BY meta_id ASC", (string) (int) apply_filters( 'wpml_object_id', $tid, 'product_cat', true, 'vi' ) ) ) ) );
		if ( $hang ) {
			$goc = array_flip( $ids );
			usort( $ids, function ( $a, $b ) use ( $hang, $goc ) {
				$va = rooty_tnd_vi( $a ); // bản dịch: WPML đổi danh mục sang bản dịch → so theo mã tiếng Việt của sản phẩm
				$vb = rooty_tnd_vi( $b );
				$x  = isset( $hang[ $va ] ) ? $hang[ $va ] : PHP_INT_MAX;
				$y  = isset( $hang[ $vb ] ) ? $hang[ $vb ] : PHP_INT_MAX;
				return $x === $y ? $goc[ $a ] <=> $goc[ $b ] : $x <=> $y;
			} );
		}
	}
	$ds = array();
	foreach ( $ids as $id ) {
		if ( function_exists( 'rooty_tnd_la' ) && ! rooty_tnd_la( $id ) ) {
			continue; // mọi tour trong ngày đang đăng, kể cả tour chưa có giá (thẻ hiện «Liên hệ») — chị Hân 24/12/2026
		}
		$cur = $dich( $id );
		if ( $cur ) {
			$ds[] = rooty_tnd_dm_the( $cur );
		}
	}
	$dem = array( 'nam-dao' => 0, 'bac-dao' => 0 );
	$nut = function_exists( 'rooty_tnd_opt' ) ? rooty_tnd_opt()['kv'] : array( 'all' => 'Tất cả', 'nam-dao' => '🏝️ Nam Đảo', 'bac-dao' => '⭐ Bắc Đảo' );
	foreach ( $ds as $t ) {
		$dem[ $t['kv'] ]++;
	}
	$c   = function ( $ten, $mac ) use ( $page ) {
		return rooty_tnd_dm_chu( $page, $ten, $mac );
	};
	$nut = array( 'all' => $c( 'kv_1', $nut['all'] ), 'nam-dao' => $c( 'kv_2', $nut['nam-dao'] ), 'bac-dao' => $c( 'kv_3', $nut['bac-dao'] ) ); // ô trang → (cũ) Cài đặt tour trong ngày → mặc định
	$ck  = array();
	foreach ( (array) get_field( 'rt_dm_ck_ds', $page ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['tieu_de'] ?? '' ) ) ) {
			$ck[] = array( trim( (string) ( $r['icon'] ?? '' ) ), trim( $r['tieu_de'] ), trim( (string) ( $r['mo_ta'] ?? '' ) ), (int) ( $r['anh'] ?? 0 ) );
		}
	}
	if ( ! $ck ) {
		$ck = array(
			array( '📸', 'Chụp hình & Flycam', 'Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.' ),
			array( '🚐', 'Đưa đón tận nơi', 'Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.' ),
			array( '🧾', 'Giá rõ ràng', 'Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.' ),
			array( '🛡️', 'Hoàn hủy theo chính sách', 'Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.' ),
		);
	}
	// Khối gợi ý: nhóm «product_hot» của trang (đang bật)
	$nhom = array();
	$hot = (array) get_field( 'product_hot', $page );
	if ( ! array_filter( $hot ) && $vi !== (int) $page ) {
		$hot = (array) get_field( 'product_hot', $vi ); // bản dịch chưa nhập «Sản phẩm nổi bật» → dùng nhóm của bản tiếng Việt (tour đổi sang bản dịch)
	}
	foreach ( $hot as $r ) {
		if ( ! is_array( $r ) || empty( $r['active_product_hot'] ) ) {
			continue;
		}
		$the = array();
		foreach ( (array) ( $r['list_product_hot'] ?? array() ) as $p ) {
			$pid = is_object( $p ) ? $p->ID : (int) $p;
			$pid = $pid ? $dich( rooty_tnd_vi( $pid ) ) : 0;
			if ( $pid && 'publish' === get_post_status( $pid ) ) {
				$the[] = rooty_tnd_dm_the( $pid );
			}
		}
		if ( $the ) {
			$nhom[] = array( 'ten' => trim( wp_strip_all_tags( (string) ( $r['title_produce_hot'] ?? '' ) ) ), 'mo' => trim( wp_strip_all_tags( (string) ( $r['desc_produce_hot'] ?? '' ) ) ), 'the' => $the );
		}
	}
	// Nội dung SEO = nội dung chính của trang (post_content, trang cũ hiện ngay dưới khối nổi bật) + ô «content_tour_page» — giữ đủ chữ trang cũ
	$seo = apply_filters( 'the_content', (string) get_post_field( 'post_content', $page ) ) . apply_filters( 'the_content', (string) get_field( 'content_tour_page', $page ) );
	$seo = preg_replace( '#<(/?)h1\b#i', '<$1h2', $seo ); // trang chỉ một H1
	$anh = array_values( array_filter( array_slice( $ds, 0, 3 ), function ( $t ) { return $t['img']; } ) );
	$the_html = function ( $t, $lop = 'card' ) use ( $c ) {
		$hl = '';
		foreach ( $t['hl'] as $x ) {
			$hl .= '<li><span class="check-mark">✓</span><span>' . esc_html( $x ) . '</span></li>';
		}
		$kv = 'bac-dao' === $t['kv'] ? 'Bắc Đảo' : 'Nam Đảo';
		if ( 'spot' === $lop ) { // thẻ gọn: ảnh trái, chữ phải, giá + nút dưới (mẫu chị Hân 22/12/2026)
			return '<article class="sp-card"><div class="sp-top"><a class="sp-thumb" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' ) . '</a>'
				. '<div class="sp-info"><div class="sp-meta">📍 ' . $kv . ( $t['tg'] ? ' • 🕒 ' . esc_html( $t['tg'] ) : '' ) . '</div>'
				. '<h3 class="sp-title"><a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['ten'] ) . '</a></h3>'
				. ( $t['hl'] ? '<p class="sp-feat">✓ ' . esc_html( implode( ' • ', $t['hl'] ) ) . '</p>' : '' ) . '</div></div>'
				. '<div class="sp-bottom"><div class="sp-price">' . rooty_tnd_dm_gia( $t, $c( 'ngung', 'Ngưng bán' ) ) . '</div><a class="sp-btn" href="' . esc_url( $t['url'] ) . '">' . esc_html( $c( 'sp_nut', 'Đặt ngay' ) ) . '</a></div></article>';
		}
		return '<article class="tour-card" data-kv="' . esc_attr( $t['kv'] ) . '" data-ca="' . esc_attr( $t['ca'] ) . '" data-chu="' . esc_attr( mb_strtolower( $t['ten'] . ' ' . implode( ' ', $t['hl'] ) ) ) . '"><div>'
			. '<a class="card-media" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' )
			. '<div class="card-meta-pill"><span>📍 ' . $kv . '</span>' . ( $t['tg'] ? '<span style="opacity:.5">•</span><span>🕒 ' . esc_html( $t['tg'] ) . '</span>' : '' ) . '</div></a>'
			. '<div class="card-body"><a href="' . esc_url( $t['url'] ) . '" style="display:block;color:inherit;text-decoration:none"><h3 class="card-title">' . esc_html( $t['ten'] ) . '</h3></a><ul class="card-highlights">' . $hl . '</ul></div></div>'
			. '<div class="card-footer"><div><span class="price-label">' . esc_html( $c( 'gia_nhan', 'Giá trọn gói/khách' ) ) . '</span>' . rooty_tnd_dm_gia( $t, $c( 'ngung', 'Ngưng bán' ) ) . '</div><a class="btn-book" href="' . esc_url( $t['url'] ) . '">' . ( empty( $t['ngung'] ) ? '<span class="nut-pc">' . esc_html( $c( 'nut_dat', 'Đặt tour ngay' ) ) . '</span><span class="nut-dd">' . esc_html( $c( 'nut_dat_dd', 'Đặt ngay' ) ) . '</span>' : esc_html( $c( 'nut_xem', 'Xem tour' ) ) ) . '</a></div></article>';
	};
	ob_start();
	?>
<div class="rt-v2 rt-dm">
  <section id="top" class="rt-banner-1"><div class="rt-b1-wrap">
    <div class="rt-b1-grid">
      <div>
        <div class="rt-b1-badge"><?php echo esc_html( $c( 'nhan', '✨ TOUR TRONG NGÀY PHÚ QUỐC' ) ); ?></div>
        <h1 class="rt-b1-title"><?php echo esc_html( $h1 ); ?></h1>
        <?php if ( $mota ) : ?><p class="rt-b1-desc"><?php echo esc_html( $mota ); ?></p><?php endif; ?>
        <div class="rt-b1-stats">
          <div class="rt-b1-stat"><strong><?php echo count( $ds ); ?></strong><span><?php echo esc_html( $c( 'so_1', 'Tour trong ngày' ) ); ?></span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['nam-dao']; ?></strong><span><?php echo esc_html( $c( 'so_2', 'Tour Nam Đảo' ) ); ?></span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['bac-dao']; ?></strong><span><?php echo esc_html( $c( 'so_3', 'Tour Bắc Đảo' ) ); ?></span></div>
        </div>
      </div>
      <?php if ( $anh ) : ?><div class="rt-b1-collage"><?php foreach ( $anh as $k => $t ) : ?><a class="rt-b1-card<?php echo $k ? '' : ' large'; ?>" href="<?php echo esc_url( $t['url'] ); ?>" aria-label="<?php echo esc_attr( $t['ten'] ); ?>"><img src="<?php echo esc_url( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['alt'] ); ?>"><span class="rt-b1-hover-cta" aria-hidden="true">Xem tour →</span></a><?php endforeach; ?></div><?php endif; ?>
    </div>
    <form class="rt-b1-search" data-dm-tim aria-label="Tìm tour trong ngày">
      <div class="rt-b1-tabs">
        <button type="button" class="rt-b1-tab" data-kv-nut="all" aria-pressed="true"><?php echo esc_html( $c( 'tim_1', '🧭 Tất cả Tour Trong Ngày' ) ); ?></button>
        <button type="button" class="rt-b1-tab" data-kv-nut="nam-dao" aria-pressed="false"><?php echo esc_html( $c( 'tim_2', '🚤 Tour Nam Đảo' ) ); ?> (<?php echo (int) $dem['nam-dao']; ?>)</button>
        <button type="button" class="rt-b1-tab" data-kv-nut="bac-dao" aria-pressed="false"><?php echo esc_html( $c( 'tim_3', '🌴 Tour Bắc Đảo' ) ); ?> (<?php echo (int) $dem['bac-dao']; ?>)</button>
      </div>
      <div class="rt-b1-fields">
        <div class="rt-b1-field"><label for="dm-kv"><?php echo esc_html( $c( 'o_kv', 'Tuyến khu vực' ) ); ?></label><select id="dm-kv" data-dm-kv><option value="all"><?php echo esc_html( $c( 'kv_tat', 'Tất cả tuyến Phú Quốc' ) ); ?> (<?php echo count( $ds ); ?> tour)</option><option value="nam-dao">Nam Đảo (<?php echo (int) $dem['nam-dao']; ?> tour)</option><option value="bac-dao">Bắc Đảo (<?php echo (int) $dem['bac-dao']; ?> tour)</option></select></div>
        <div class="rt-b1-field"><label for="dm-ca"><?php echo esc_html( $c( 'o_ca', 'Khung giờ khởi hành' ) ); ?></label><select id="dm-ca" data-dm-ca><option value="all"><?php echo esc_html( $c( 'ca_tat', 'Mọi khung giờ' ) ); ?></option><option value="morning"><?php echo esc_html( $c( 'ca_sang', 'Buổi sáng – Cả ngày' ) ); ?></option><option value="afternoon"><?php echo esc_html( $c( 'ca_chieu', 'Buổi chiều – Tối' ) ); ?></option></select></div>
        <div class="rt-b1-field"><label for="dm-q"><?php echo esc_html( $c( 'o_q', 'Tìm tên tour / đảo muốn đi' ) ); ?></label><input id="dm-q" type="search" data-dm-q placeholder="<?php echo esc_attr( $c( 'goi_y', 'VD: 3 đảo, Hòn Thơm, Rạch Vẹm…' ) ); ?>"></div>
        <button type="submit" class="rt-b1-btn"><?php echo esc_html( $c( 'nut_tim', '🔍 Tìm Tour Ngay' ) ); ?></button>
      </div>
    </form>
  </div></section>
  <?php if ( $nhom ) : ?>
  <section id="sec-spotlight" class="sp-wrap"><div class="container"><div class="spotlight-box"><?php // tab + tour: ô «Sản phẩm nổi bật» (product_hot) của trang, thêm / bớt nhóm và tour trong quản trị ?>
    <div class="sp-header">
      <h2 class="sp-heading"><?php echo esc_html( $c( 'sp_td', '✨ Tour được chọn nhiều' ) ); ?></h2>
      <div class="sp-tabs" role="tablist"><?php foreach ( $nhom as $k => $n ) : ?><button type="button" class="sp-tab<?php echo $k ? '' : ' active'; ?>" data-sp-nut="<?php echo (int) $k; ?>"><?php echo esc_html( $n['ten'] ); ?></button><?php endforeach; ?></div>
    </div>
    <?php foreach ( $nhom as $k => $n ) : ?><div class="sp-grid" data-sp="<?php echo (int) $k; ?>"<?php echo $k ? ' hidden' : ''; ?>><?php foreach ( $n['the'] as $t ) { echo $the_html( $t, 'spot' ); } // phpcs:ignore ?></div><?php endforeach; ?>
  </div></div></section>
  <?php endif; ?>
  <div id="tour-filters" class="filter-bar-wrap"><div class="container filter-bar">
    <div class="region-pills"><?php // chị Hân 22/12/2026: thanh lọc chỉ 3 nút khu vực; tên nút sửa ở «Cài đặt tour trong ngày» ?>
      <button type="button" class="pill-btn active" data-kv-nut="all"><?php echo esc_html( $nut['all'] ); ?> (<?php echo count( $ds ); ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="nam-dao"><?php echo esc_html( $nut['nam-dao'] ); ?> (<?php echo (int) $dem['nam-dao']; ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="bac-dao"><?php echo esc_html( $nut['bac-dao'] ); ?> (<?php echo (int) $dem['bac-dao']; ?>)</button>
    </div>
  </div></div>
  <main id="sec-catalog" class="catalog-section"><div class="container">
    <div class="catalog-meta"><span>Đang hiển thị <strong data-dm-dem><?php echo count( $ds ); ?></strong> / <?php echo count( $ds ); ?> <?php echo esc_html( $c( 'luoi_1', 'chương trình Tour Phú Quốc trong ngày' ) ); ?></span><span><?php echo esc_html( $c( 'luoi_2', 'Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour' ) ); ?></span></div>
    <div class="tours-grid" data-dm-luoi><?php foreach ( $ds as $t ) { echo $the_html( $t ); } // phpcs:ignore ?></div>
    <div class="empty-state" data-dm-trong><div style="font-size:36px;margin-bottom:10px;">🏝️</div><h3 style="font-size:18px;font-weight:800;color:#0F172A;margin-bottom:6px;"><?php echo esc_html( $c( 'trong_td', 'Không tìm thấy tour phù hợp' ) ); ?></h3><p style="font-size:13.5px;color:#64748B;max-width:440px;margin:0 auto 16px;"><?php echo esc_html( $c( 'trong_mt', 'Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.' ) ); ?></p><button type="button" class="btn-book" data-dm-xoa>↺ Xem tất cả <?php echo count( $ds ); ?> tour</button></div>
  </div></main>
  <section id="sec-trust" class="trust-section"><div class="container"><div class="trust-banner">
    <div class="trust-header"><span class="trust-badge"><?php echo esc_html( $c( 'ck_nhan', '🌿 Cam kết của Rooty Trip' ) ); ?></span><h2><?php echo esc_html( $c( 'ck_td', 'Vì sao du khách chọn Tour trong ngày của Rooty Trip?' ) ); ?></h2><p><?php echo esc_html( $c( 'ck_mt', 'Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.' ) ); ?></p></div>
    <div class="trust-grid">
      <?php foreach ( $ck as $x ) : ?><div class="trust-item"><div class="trust-icon"><?php echo ! empty( $x[3] ) ? wp_get_attachment_image( $x[3], 'thumbnail', false, array( 'class' => 'rt-ck-anh', 'alt' => '', 'loading' => 'lazy' ) ) : esc_html( $x[0] ); ?></div><h3><?php echo esc_html( $x[1] ); ?></h3><p><?php echo esc_html( $x[2] ); ?></p></div><?php endforeach; ?>
    </div>
  </div></div></section>
  <?php if ( trim( wp_strip_all_tags( $seo ) ) ) : ?><section class="rt-dm-seo"><div class="container rtt-rich"><?php echo $seo; // phpcs:ignore ?></div></section><?php endif; ?>
</div>
	<?php
	return ob_get_clean();
}
