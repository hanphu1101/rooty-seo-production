/* ===================================================================================================
 * Rooty · Trang chủ giao diện mới — snippet riêng (không dùng chung snippet vé / tour / combo).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/trang-chu/, đúng mẫu rootyphuquoc.netlify.app).
 *   Header / footer là của theme (get_header / get_footer); bỏ header + footer riêng của mẫu.
 * - URL / title / canonical / schema giữ của Rank Math + WPCode (snippet không chèn schema). H1 giữ chữ của trang chủ đang chạy.
 * - Dữ liệu (CMS) theo trang chủ cũ — page 15651, khung «Home Field new» của theme, sửa ở đó là trang cũ lẫn trang mới cùng đổi:
 *   «Product Tour Home» (3 dòng: Tour trong ngày · Tour trọn gói · Combo — tên + danh mục sản phẩm), «Product Hot» (tiêu đề khối tour),
 *   «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm). Vé: danh sách vé của trang Vé tham quan (page 286).
 *   Thêm (khung «Rooty · Trang chủ (giao diện mới)»): banner 3 slide của mẫu, logo đối tác. Đánh giá Google: nguyên văn trên Google Maps (11/12/2026).
 * - Form «Tư vấn» = gửi yêu cầu qua Contact Form 7 #83196 (cùng form tour trọn gói), chưa phải xác nhận — Rooty gọi / Zalo.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_tc_bat) ở page 15651. Chưa bật: người có quyền sửa xem thử /?giao_dien=moi (noindex).
 * =================================================================================================== */

if ( ! defined( 'ROOTY_TC_TRANG' ) ) {
	define( 'ROOTY_TC_TRANG', 15651 );
}
if ( ! defined( 'ROOTY_TC_CF7' ) ) {
	define( 'ROOTY_TC_CF7', 83196 );
}

function rooty_tc_che_do() {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_tc_bat', ROOTY_TC_TRANG ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_page', ROOTY_TC_TRANG ) ) ? 'xem' : false;
}

/* ---------- Khung nhập ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$o = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TC_TRANG ) ) );
	acf_add_local_field_group( array(
		'key'      => 'group_rttc_bat',
		'title'    => 'Rooty · Trang chủ (giao diện mới)',
		'position' => 'side',
		'location' => $o,
		'fields'   => array(
			array( 'key' => 'field_rttc_bat', 'name' => 'rt_tc_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Tắt: khách thấy trang chủ cũ. Xem thử (người có quyền sửa): https://rootytrip.com/?giao_dien=moi. Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'        => 'group_rttc_nd',
		'title'      => 'Rooty · Trang chủ (giao diện mới) — banner & đối tác',
		'position'   => 'normal',
		'menu_order' => 99,
		'location'   => $o,
		'fields'     => array(
			array( 'key' => 'field_rttc_ghi', 'label' => '', 'name' => '', 'type' => 'message',
				'message' => 'Trang chủ mới lấy dữ liệu ở khung <strong>Home Field new</strong> (của trang chủ cũ): «Product Tour Home» (Tour trong ngày · Tour trọn gói · Combo nghỉ dưỡng — tên khối + danh mục sản phẩm, 6 sản phẩm đầu danh mục), «Product Hot» (tiêu đề + mô tả khối tour), «Home Paper Slider» (logo báo), «Exp Travel Home» (danh mục bài Kinh nghiệm, 3 bài mới nhất). Vé tham quan: 6 vé đầu ở «Danh sách vé» của trang Vé tham quan. Ở đây chỉ nhập phần trang cũ không có.' ),
			array( 'key' => 'field_rttc_tab1', 'label' => 'Banner (3 slide)', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_hero', 'name' => 'rt_tc_hero', 'label' => 'Slide banner', 'type' => 'repeater', 'layout' => 'block', 'max' => 3, 'button_label' => '+ Thêm slide',
				'instructions' => 'Theo thứ tự slide 1–3 của mẫu. Ô trống = giữ chữ của mẫu; ảnh trống = ảnh Rooty mặc định (ảnh vé Hòn Thơm, Seawalker, Symphony). Ảnh nền không có chữ in sẵn, ngang, ≥ 1800px.',
				'sub_fields' => array(
					array( 'key' => 'field_rttc_h_anh', 'name' => 'anh', 'label' => 'Ảnh nền', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_h_nhan', 'name' => 'nhan', 'label' => 'Dòng nhỏ trên cùng', 'type' => 'text', 'wrapper' => array( 'width' => 70 ), 'placeholder' => '⭐ TRIPADVISOR 4,9/5 · 610 ĐÁNH GIÁ • ĐƠN VỊ LỮ HÀNH BẢN ĐỊA PHÚ QUỐC' ),
					array( 'key' => 'field_rttc_h_to', 'name' => 'tieu_de', 'label' => 'Chữ lớn', 'type' => 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Slide 1: chữ lớn là thương hiệu, H1 vẫn giữ «Du lịch Phú Quốc cùng Rooty Trip».' ),
					array( 'key' => 'field_rttc_h_phu', 'name' => 'phu_de', 'label' => 'Dòng đậm dưới chữ lớn', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_ng', 'name' => 'nghieng', 'label' => 'Dòng chữ nghiêng', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_mt', 'name' => 'mo_ta', 'label' => 'Đoạn mô tả', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'wrapper' => array( 'width' => 50 ) ),
					array( 'key' => 'field_rttc_h_nut', 'name' => 'nut', 'label' => 'Chữ nút', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
					array( 'key' => 'field_rttc_h_link', 'name' => 'link', 'label' => 'Link nút', 'type' => 'text', 'wrapper' => array( 'width' => 70 ), 'placeholder' => '#sec-tours hoặc https://rootytrip.com/…' ),
				),
			),
			array( 'key' => 'field_rttc_tab2', 'label' => 'Logo đối tác', 'type' => 'tab' ),
			array( 'key' => 'field_rttc_dt', 'name' => 'rt_tc_doi_tac', 'label' => 'Logo đối tác (chạy ngang)', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'insert' => 'append',
				'instructions' => 'Ảnh logo nền trong; chữ thay thế (alt) của ảnh = tên đối tác. Trống = 6 logo đối tác đang có trên trang chủ cũ.' ),
		),
	) );
} );

/* ---------- Ghi chú tiếng Việt cho các ô của khung «Home Field new» mà trang chủ GIAO DIỆN MỚI dùng — chị Hân 30/12/2026 ----------
 * Chỉ đổi chữ hiển thị trong trang sửa Trang chủ (nhãn tiếng Việt + tên gốc, ghi chú trang mới lấy gì); ô chỉ của trang cũ giữ nguyên. Không đổi tên ô, không đổi dữ liệu. */
function rooty_tc_ghi_o() {
	// Chỉ các ô trang chủ GIAO DIỆN MỚI đang dùng (ô chỉ của trang cũ giữ nguyên nhãn gốc, không ghi chú)
	return array(
		'product_hot'                => array( 'Khối sản phẩm nổi bật', 'Trang chủ mới lấy «Tiêu đề» + «Mô tả» của dòng ĐẦU TIÊN đang bật làm tiêu đề khối tour (vd «Khám Phá Phú Quốc Cuối Năm»).' ),
		'title_produce_hot'          => array( 'Tiêu đề khối tour', 'Hiện ở trang chủ mới (dòng đầu đang bật).' ),
		'desc_produce_hot'           => array( 'Mô tả dưới tiêu đề', 'Hiện ở trang chủ mới (dòng đầu đang bật).' ),
		'active_product_hot'         => array( 'Bật dòng này', 'Trang chủ mới lấy dòng đầu tiên đang bật.' ),
		'home_paper_slider'          => array( 'Báo chí viết về Rooty Trip', 'Trang chủ mới chỉ lấy LOGO báo (dải logo chạy ngang).' ),
		'home_paper_slider_logo'     => array( 'Logo báo', 'Hiện ở dải logo báo chí của trang chủ mới.' ),
		'product_tour_home'          => array( 'Khối sản phẩm theo danh mục', 'Trang chủ mới dùng 3 dòng ĐẦU: dòng 1 = Tour trong ngày · dòng 2 = Tour trọn gói · dòng 3 = Combo. Lấy «Tên khối» + «Danh mục sản phẩm», hiện 6 sản phẩm đầu của danh mục. Không đổi thứ tự 3 dòng này.' ),
		'title_product_tour_home'    => array( 'Tên khối', 'Tên nút lọc ở khối tour của trang chủ mới.' ),
		'category_product_tour_home' => array( 'Danh mục sản phẩm', 'Đổi danh mục là đổi sản phẩm hiện trong khối ở trang chủ mới.' ),
		'exp_travel_home'            => array( 'Khối Kinh nghiệm du lịch (bài viết)', 'Trang chủ mới lấy «Danh mục bài» của dòng đầu, hiện 3 bài mới nhất.' ),
		'list_exp_trvavel_home'      => array( 'Danh mục bài', 'Trang chủ mới hiện 3 bài mới nhất của danh mục này.' ),
	);
}
add_filter( 'acf/prepare_field', function ( $field ) {
	if ( empty( $field['name'] ) || ! is_admin() ) {
		return $field;
	}
	global $post;
	if ( ! $post || ROOTY_TC_TRANG !== (int) $post->ID ) {
		return $field;
	}
	$m = rooty_tc_ghi_o();
	// ô con của repeater có name dạng acf[...][row][key] khi hiển thị → so theo _name (tên gốc)
	$ten = ! empty( $field['_name'] ) ? $field['_name'] : $field['name'];
	if ( ! isset( $m[ $ten ] ) ) {
		return $field;
	}
	$goc = trim( (string) $field['label'] );
	$field['label'] = $m[ $ten ][0] . ( $goc && $goc !== $m[ $ten ][0] ? ' (' . $goc . ')' : '' );
	if ( '' !== $m[ $ten ][1] ) {
		$field['instructions'] = $m[ $ten ][1] . ( ! empty( $field['instructions'] ) ? ' ' . $field['instructions'] : '' );
	}
	return $field;
} );

/* ---------- Dữ liệu ---------- */
function rooty_tc_anh( $id, $co = 'large' ) {
	$u = $id ? wp_get_attachment_image_url( (int) $id, $co ) : '';
	return $u ? $u : '';
}

/** Thẻ sản phẩm như trang chủ cũ: tên, link, ảnh đại diện, giá gốc / giá bán WooCommerce, giờ tour hoặc nhãn góc, các dòng ✓ (Ưu đãi của Single Product). */
function rooty_tc_the( $pid ) {
	$sp = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	if ( ! $sp ) {
		return null;
	}
	$gi    = function_exists( 'get_field' ) ? (array) get_field( 'group_info', $pid ) : array();
	$nhan  = trim( wp_strip_all_tags( (string) ( $gi['time_single_product'] ?? '' ) ) );
	$items = array();
	foreach ( (array) ( function_exists( 'get_field' ) ? get_field( 'endow_single_product', $pid ) : array() ) as $r ) {
		$t = is_array( $r ) ? trim( wp_strip_all_tags( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) : '';
		if ( '' !== $t ) {
			$items[] = html_entity_decode( $t, ENT_QUOTES, 'UTF-8' );
		}
	}
	$gio = preg_match( '/\d{1,2}:\d{2}\s*[AP]M\s*-\s*\d{1,2}:\d{2}\s*[AP]M/i', $nhan ) ? str_replace( ' ', '', $nhan ) : '';
	if ( ! $gio && '' !== $nhan ) {
		array_unshift( $items, $nhan );
	}
	$goc = (float) $sp->get_regular_price();
	$ban = (float) $sp->get_price();
	return array(
		'name'  => html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' ),
		'url'   => get_permalink( $pid ),
		'img'   => rooty_tc_anh( $sp->get_image_id() ),
		'old'   => $goc > $ban ? (int) round( $goc ) : 0,
		'price' => $ban > 0 ? (int) round( $ban ) : 0,
		'time'  => $gio,
		'items' => array_slice( $items, 0, 7 ),
		'ngung' => function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $pid ),
	);
}

/* Điện thoại tải chậm (chị Hân 31/12/2026): khung mẫu có ảnh Unsplash + video stock, JS thay bằng ảnh thật sau khi tải
   → máy chủ đặt sẵn ảnh banner thật, bỏ video, ảnh mẫu trong các lưới thẻ (JS thay cả lưới) không tải nữa (~3 MB / lượt). */
function rooty_tc_gon( $h ) {
	$d   = rooty_tc_d();
	$t   = (array) ( $d['tickets'] ?? array() );
	$hr  = (array) ( $d['hero'] ?? array() );
	$mau = array( 'photo-1589394815804-964ed0be2eb5', 'photo-1544551763-46a013bb70d5', 'photo-1514525253161-7a46d19cd819' );
	$du  = array( $t[0]['img'] ?? '', $t[5]['img'] ?? '', $t[3]['img'] ?? '' ); // như JS: Hòn Thơm · san hô · Symphony
	$h   = preg_replace( '#<video class="hero-media".*?</video>#s', '', $h );
	// khung video ẩn (chỉ mở khi bấm «xem video»): không tải ảnh bìa 350 KB + video từ đầu
	$h   = str_replace( ' poster="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1400&q=85"', ' preload="none"', $h );
	foreach ( $mau as $i => $m ) {
		$anh = ( $hr[ $i ]['img'] ?? '' ) ?: $du[ $i ];
		if ( $anh ) {
			$h = str_replace( 'https://images.unsplash.com/' . $m . '?auto=format&fit=crop&w=1800&q=85', esc_url( $anh ), $h );
		}
	}
	return preg_replace( '#src="https://images\.unsplash\.com/photo-(?!1529156069898)[^"]*&w=(?:800|900)&q=80"#', 'src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"', $h );
}

function rooty_tc_d() {
	$d = array( 'day' => array(), 'package' => array(), 'combo' => array(), 'tickets' => array(), 'press_logos' => array(), 'partners' => array(), 'blog' => array(), 'tab' => array() );
	if ( ! function_exists( 'get_field' ) ) {
		return $d;
	}
	$p = ROOTY_TC_TRANG;
	// Khối tour / combo: «Product Tour Home» — mỗi dòng một danh mục sản phẩm, 6 sản phẩm đầu (thứ tự như danh mục: thứ tự sắp xếp, mới trước)
	$khoa = array( 'day', 'package', 'combo' );
	foreach ( array_values( (array) get_field( 'product_tour_home', $p ) ) as $i => $r ) {
		if ( ! isset( $khoa[ $i ] ) || ! is_array( $r ) ) {
			continue;
		}
		$d['tab'][ $khoa[ $i ] ] = trim( wp_strip_all_tags( (string) ( $r['title_product_tour_home'] ?? '' ) ) );
		$cat = $r['category_product_tour_home'] ?? null;
		$ids = array_filter( array_map( function ( $c ) {
			return is_object( $c ) ? (int) $c->term_id : (int) $c;
		}, is_array( $cat ) ? $cat : array( $cat ) ) );
		if ( ! $ids ) {
			continue;
		}
		$q = get_posts( array(
			'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 6, 'fields' => 'ids', 'suppress_filters' => false,
			'orderby'   => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $ids ) ),
		) );
		foreach ( $q as $pid ) {
			$t = rooty_tc_the( $pid );
			if ( $t ) {
				$d[ $khoa[ $i ] ][] = $t;
			}
		}
	}
	// Tiêu đề khối tour: dòng đầu «Product Hot» đang bật
	foreach ( (array) get_field( 'product_hot', $p ) as $r ) {
		if ( is_array( $r ) && ! empty( $r['active_product_hot'] ) && '' !== trim( (string) $r['title_produce_hot'] ) ) {
			$d['tieu_de'] = array( 'title' => trim( wp_strip_all_tags( $r['title_produce_hot'] ) ), 'desc' => trim( wp_strip_all_tags( (string) ( $r['desc_produce_hot'] ?? '' ) ) ) );
			break;
		}
	}
	// Vé: 6 vé đầu «Danh sách vé» của trang Vé tham quan (giao diện vé mới, snippet #87722)
	if ( function_exists( 'rooty_vtq_gia_tu' ) ) {
		foreach ( array_slice( array_filter( (array) get_field( 'rt_vtq_dm_ve', 286 ) ), 0, 6 ) as $v ) {
			$vid = is_object( $v ) ? (int) $v->ID : (int) $v;
			if ( 'publish' !== get_post_status( $vid ) ) {
				continue;
			}
			$kv   = (array) get_field( 'rt_vtq_khu_vuc', $vid );
			$vung = in_array( 'bac', $kv, true ) ? 'Bắc đảo' : ( in_array( 'nam', $kv, true ) ? 'Nam đảo' : ( in_array( 'show', $kv, true ) ? 'Show tối' : '' ) );
			$tg   = trim( (string) get_field( 'rt_vtq_thoi_gian', $vid ) );
			$d['tickets'][] = array(
				'name'   => trim( (string) get_field( 'rt_vtq_the_tieu_de', $vid ) ) ?: html_entity_decode( get_the_title( $vid ), ENT_QUOTES, 'UTF-8' ),
				'url'    => get_permalink( $vid ),
				'img'    => rooty_tc_anh( get_field( 'rt_vtq_the_anh', $vid ) ?: get_post_thumbnail_id( $vid ) ),
				'region' => trim( implode( ' · ', array_filter( array( $vung, $tg ) ) ) ),
				'cat'    => trim( (string) get_field( 'rt_vtq_the_loai', $vid ) ),
				'perk'   => trim( (string) get_field( 'rt_vtq_the_tick', $vid ) ),
				'price'  => (int) rooty_vtq_gia_tu( $vid ),
				'ngung'  => function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $vid ),
			);
		}
	}
	// Logo báo: «Home Paper Slider»
	foreach ( (array) get_field( 'home_paper_slider', $p ) as $r ) {
		$id = is_array( $r ) ? ( $r['home_paper_slider_logo'] ?? 0 ) : 0;
		$id = is_array( $id ) ? (int) ( $id['ID'] ?? 0 ) : (int) $id;
		$u  = rooty_tc_anh( $id, '282x282' ); // logo hiện cao 34px; ảnh gốc PNG 160–270 KB, bản 282px 9–30 KB (chị Hân 31/12/2026)
		if ( $u && ! in_array( $u, array_column( $d['press_logos'], 'img' ), true ) ) {
			$d['press_logos'][] = array( 'img' => $u, 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		}
	}
	// Logo đối tác: khung trang chủ mới; trống → logo đang có trên trang chủ cũ
	foreach ( (array) get_field( 'rt_tc_doi_tac', $p ) as $id ) {
		$u = rooty_tc_anh( $id, 'medium' );
		if ( $u ) {
			$d['partners'][] = array( 'img' => $u, 'alt' => (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
		}
	}
	if ( ! $d['partners'] ) {
		$d['partners'] = json_decode( <<<'RTTC'
[{"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vietjet-300x83.png", "alt": "logo-vietjet"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sun-300x171.png", "alt": "logo-sun"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vinwonder-300x155.png", "alt": "logo-vinwonder"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vin-300x170.png", "alt": "logo-vin"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sol-e1736928782439.jpg", "alt": "logo-sol"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sunset-e1736928804169.png", "alt": "logo-sunset"}]
RTTC
		, true );
	}
	// Kinh nghiệm: «Exp Travel Home» — danh mục bài, 3 bài mới nhất
	foreach ( (array) get_field( 'exp_travel_home', $p ) as $r ) {
		$cat = is_array( $r ) ? ( $r['list_exp_trvavel_home'] ?? null ) : null;
		$ids = array_filter( array_map( function ( $c ) {
			return is_object( $c ) ? (int) $c->term_id : (int) $c;
		}, is_array( $cat ) ? $cat : array( $cat ) ) );
		if ( ! $ids ) {
			continue;
		}
		foreach ( get_posts( array( 'post_type' => 'post', 'posts_per_page' => 3, 'category__in' => $ids, 'suppress_filters' => false ) ) as $b ) {
			$d['blog'][] = array(
				'title' => html_entity_decode( get_the_title( $b ), ENT_QUOTES, 'UTF-8' ),
				'url'   => get_permalink( $b ),
				'img'   => rooty_tc_anh( get_post_thumbnail_id( $b ), 'medium_large' ),
				'desc'  => html_entity_decode( wp_strip_all_tags( get_the_excerpt( $b ) ), ENT_QUOTES, 'UTF-8' ),
			);
		}
		break;
	}
	// Banner: khung trang chủ mới
	foreach ( (array) get_field( 'rt_tc_hero', $p ) as $r ) {
		if ( is_array( $r ) ) {
			$d['hero'][] = array(
				'img' => rooty_tc_anh( $r['anh'] ?? 0, 'full' ), 'nhan' => (string) ( $r['nhan'] ?? '' ), 'tieu_de' => (string) ( $r['tieu_de'] ?? '' ),
				'phu_de' => (string) ( $r['phu_de'] ?? '' ), 'nghieng' => (string) ( $r['nghieng'] ?? '' ), 'mo_ta' => (string) ( $r['mo_ta'] ?? '' ),
				'nut' => (string) ( $r['nut'] ?? '' ), 'link' => (string) ( $r['link'] ?? '' ),
			);
		}
	}
	$d['google'] = json_decode( <<<'RTTC'
{"nguon": "Google Maps · Rooty Trip Phú Quốc (191 Trần Hưng Đạo) · lấy ngày 09/12/2026 — chép nguyên văn, đoạn lược ghi «…»", "url": "https://maps.google.com/?cid=5099710776259024009", "diem": "4,8", "so_danh_gia": "1.078", "reviews": [{"name": "Nguyet Pham", "stars": 5, "time": "6 tháng trước", "tour": "Tour 3 đảo", "text": "Mình book tour 3 đảo và đi với bạn Minh. Lúc đầu mình cũng không hy vọng nhiều nhưng ai ngờ thích quá trời. Nhà mình đi có 3 bạn nhỏ nên bạn tour cũng rất để ý giúp mình. Xe đón tận ks mình ở, rất đúng giờ nha. … các bạn photo bên Rooty thì siêu nhiệt tình, quay chụp fancam đủ hết."}, {"name": "Thị Kim Anh Bùi", "stars": 5, "time": "một tháng trước", "tour": "Tour 3 đảo", "text": "… trải nghiệm lần này với Root Trip mình khá hài lòng. Các bạn tour guide cực kỳ nhiệt tình, chu đáo và chăm sóc khách rất tốt. … Đặc biệt lúc lặn ngắm san hô, các bạn còn lặn xuống mò ốc lên cho mình xem, rất đáng yêu."}, {"name": "Tâm Thanh", "stars": 5, "time": "một tháng trước", "tour": "", "text": "Rcm mn book tour bên này nhé, uy tín, nhân viên hỗ trợ nhiệt tình, tour đi ok không bị dồn dập lại còn chill 🫶🏻🫶🏻"}, {"name": "Pe Gau", "stars": 5, "time": "5 tháng trước", "tour": "tour 4ngày 3 đêm", "text": "Gia đình book tour 4ngày 3 đêm . Bên cty rooty rất tuyệt vời. Hdv Phi rất nhiệt tình và vui vẻ. Có dịp quay lại phú quốc sẽ ủng hộ Rooty tiếp."}, {"name": "Khánh Trâm Nguyễn", "stars": 5, "time": "6 tháng trước", "tour": "", "text": "Lần đầu tiên đến với Rooty thật sự không làm mình thất vọng. Rooty sắp xếp chu đáo mọi thứ , các bạn admin và hdv thân thiện, dễ thương, chiều khách vô cùng và đặc biệt làm mình ấn tượng nhất là Rooty rất có tâm khi lo bữa ăn rất đầy đủ và không phải nói là nhiều luôn ấy chứ. Hi vọng trong tương lai không xa sẽ tái ngộ lại Rooty nhiều lần nữa."}, {"name": "Kimha Tran", "stars": 5, "time": "Thời gian chỉnh sửa: 2 tuần trước", "tour": "", "text": "Tổ chức tour chuyên nghiệp, đúng giờ. HDV nhiệt tình."}, {"name": "Amelie Nguyen", "stars": 5, "time": "Thời gian chỉnh sửa: 2 tuần trước", "tour": "", "text": "Tour cùng a HDV 7 baby nhiệt tình, uy tín. Vui và chụp ảnh có tâm hết sức luôn.\nTour đi các rặng san hô rất đẹp, ăn uống cơ bản no nhé cả nhà\nHighly recommend!!!"}, {"name": "Xuyên Mỹ", "stars": 5, "time": "2 tháng trước", "tour": "Tour 3 đảo", "text": "Tour 3 đảo rất vui và cảnh đẹp. Có hdv, thợ chụp ảnh rất chu đáo."}, {"name": "Hồng Hậu Phạm", "stars": 5, "time": "2 tháng trước", "tour": "4n3đ", "text": "GĐ mình vua có chuyến du lich 4n3đ tại Phú Quoc cùng với HDV Phi Cty rooty trip HDV phục vụ gia đình nguo già va trẻ em rat chu đáo, cham sóc tận tình, huong dẩn tham quan rat chi tiet, chuyến di cua gia đình rat vui và ý nghĩa , cảm ơn Cty rooty trip và HDV Phi , sẻ gioi thieu them nhiều bạn bè biết đến Rooty trip"}, {"name": "Vu Long Banh", "stars": 5, "time": "3 tháng trước", "tour": "Tour đảo", "text": "Tour đảo xuất sắc hdv Tracy siêu dễ thương"}, {"name": "Ngọc Bích", "stars": 5, "time": "9 tháng trước", "tour": "tour cano đảo cáp treo", "text": "Bên tour rất nice luôn mọi người ơi. Mình book tour cano đảo cáp treo. Tour sắp xếp được nhiều điểm đẹp, chi phí quá hợp lý. Các bạn nhân viên cực kì nhiệt tình và takecare khách cực tốt. Làm việc rất chuyên nghiệp. Quan tâm khách và nhân viên vui tính, chủ động chụp ảnh hộ mình lun. Bạn Mạnh và Chiêm 100 điểm nha sốp ơii"}, {"name": "Yuu Ly", "stars": 5, "time": "một năm trước", "tour": "4 đảo + cáp treo Hòn Thơm", "text": "Chuyến đi tham quan 4 đảo + cáp treo Hòn Thơm rất thú vị, bạn hdv Tèo rất nhiệt tình, thân thiện và hài hước."}, {"name": "MyLinh Tran", "stars": 5, "time": "một năm trước", "tour": "tour cano đảo và cáp treo Hòn Thơm", "text": "Mình đi tour cano đảo và cáp treo Hòn Thơm của cty Roty Trip rất vui , hướng dẫn viên là bạn Minh dễ thương , nhiệt tình lắm luôn ạ."}]}
RTTC
	, true );
	return $d;
}

/* Ô hướng dẫn đầu trang sửa Trang chủ (chị Hân 30/12/2026: dùng quản trị không cần AI): khối nào lấy dữ liệu ở ô nào. */
add_action( 'admin_notices', function () {
	global $pagenow;
	if ( 'post.php' !== $pagenow || ROOTY_TC_TRANG !== (int) ( $_GET['post'] ?? 0 ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$d    = rooty_tc_d();
	$bat  = (bool) get_field( 'rt_tc_bat', ROOTY_TC_TRANG );
	$canh = array();
	foreach ( array( 'day' => 'Tour trong ngày', 'package' => 'Tour trọn gói', 'combo' => 'Combo' ) as $k => $ten ) {
		if ( ! $d[ $k ] ) {
			$canh[] = 'Khối «' . $ten . '» không có sản phẩm — kiểm «Product Tour Home» (danh mục sản phẩm) trong khung Home Field new.';
		}
	}
	if ( ! $d['tickets'] ) { $canh[] = 'Khối vé trống — kiểm «Danh sách vé» ở trang Vé tham quan.'; }
	if ( ! $d['blog'] ) { $canh[] = 'Khối «Kinh nghiệm» trống — kiểm «Exp Travel Home» (danh mục bài).'; }
	$rows = array(
		array( 'Banner 3 slide', 'Khung «Rooty · Trang chủ (giao diện mới) — banner & đối tác» › tab Banner (ô trống = chữ mẫu)', count( (array) ( $d['hero'] ?? array() ) ) . ' slide đã nhập' ),
		array( 'Tiêu đề khối tour', 'Home Field new › Product Hot (dòng đầu đang bật)', esc_html( $d['tieu_de']['title'] ?? '—' ) ),
		array( 'Tour trong ngày · Tour trọn gói · Combo', 'Home Field new › Product Tour Home (tên khối + danh mục, 6 sản phẩm đầu)', count( $d['day'] ) . ' · ' . count( $d['package'] ) . ' · ' . count( $d['combo'] ) . ' sản phẩm' ),
		array( 'Vé tham quan', 'Trang Vé tham quan › «Danh sách vé» (6 vé đầu)', count( $d['tickets'] ) . ' vé' ),
		array( 'Logo báo chí', 'Home Field new › Home Paper Slider (logo)', count( $d['press_logos'] ) . ' logo' ),
		array( 'Logo đối tác', 'Khung trang chủ mới › tab Logo đối tác (trống = 6 logo cũ)', count( $d['partners'] ) . ' logo' ),
		array( 'Kinh nghiệm đi Phú Quốc', 'Home Field new › Exp Travel Home (danh mục bài, 3 bài mới nhất)', count( $d['blog'] ) . ' bài' ),
		array( 'Đánh giá Google', 'Cố định trong code (nguyên văn Google Maps 11/12/2026) — nhờ cập nhật khi cần', count( (array) ( $d['google']['reviews'] ?? array() ) ) . ' đánh giá' ),
	);
	$hang = implode( '', array_map( function ( $r ) { return '<tr><th>' . esc_html( $r[0] ) . '</th><td>' . esc_html( $r[1] ) . '</td><td>' . $r[2] . '</td></tr>'; }, $rows ) );
	echo '<div class="notice rt-tg-ghi' . ( $canh ? ' rt-canh' : '' ) . '"><p>' . ( $bat ? '<b style="color:#1f6f68">Khách đang thấy trang chủ mới</b>' : '<b>Khách đang thấy trang chủ cũ</b>' )
		. ' · <a target="_blank" href="' . esc_url( home_url( '/?giao_dien=moi' ) ) . '">Xem thử trang chủ mới</a> · <a href="' . esc_url( admin_url( 'admin.php?page=rooty-giao-dien-moi' ) ) . '">Bảng điều khiển (bật / tắt)</a></p>'
		. ( $canh ? '<p><strong>Cần xem lại (' . count( $canh ) . ')</strong></p><ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. '<details><summary><b>Khối nào trên trang chủ mới lấy dữ liệu ở đâu</b></summary><table class="rt-tg-bgia"><tr><th>Khối</th><th>Sửa ở</th><th>Đang có</th></tr>' . $hang . '</table></details></div>'
		. '<style>.rt-tg-ghi{border-left-color:#1f6f68}.rt-tg-ghi.rt-canh{border-left-color:#dba617}.rt-tg-ghi ul{list-style:disc;margin-left:20px}.rt-tg-bgia{border-collapse:collapse;margin:6px 0 10px}.rt-tg-bgia th,.rt-tg-bgia td{border:1px solid #dcdcde;padding:5px 8px;text-align:left;vertical-align:top;font-size:13px}.rt-tg-bgia th{background:#f6f7f7}</style>';
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_front_page() || ROOTY_TC_TRANG !== (int) get_queried_object_id() ) {
		return;
	}
	$che = rooty_tc_che_do();
	if ( ! $che ) {
		return;
	}
	if ( 'xem' === $che ) { // link xem thử khi chưa bật: không cho Google lập chỉ mục
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Cormorant+Garamond:ital,wght@1,600&display=swap">' . "\n";
	}, 20 );
	get_header();
	?>
<style id="rt-tc-css">
<?php echo <<<'RTTC'
.rt-v2{
      --brand-primary: #31827b;
      --brand-hover: #266862;
      --brand-dark: #122226;
      --brand-deep: #122226;
      --brand-soft: #eef6f5;
      --brand-border: #c9e1de;
      --brand-accent: #E0A100;
      --brand-accent-hover: #C99000;
      --brand-cream: #fff7ed;
      --brand-cream-border: #fed7aa;
      --ink-title: #0F172A;
      --ink-body: #475569;
      --ink-muted: #64748B;
      --line: #E2E8F0;
      --shadow-sm: 0 2px 10px rgba(15, 23, 42, 0.05);
      --shadow-md: 0 10px 28px -6px rgba(15, 23, 42, 0.10);
      --shadow-lg: 0 22px 44px -12px rgba(10, 29, 24, 0.22);
    }.rt-v2 *, .rt-v2 *::before, .rt-v2 *::after{
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }.rt-v2{
      scroll-behavior: smooth;
      font-size: 16px;
    }.rt-v2{
      font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--ink-title);
      background-color: #FFFFFF;
      line-height: 1.55;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 .font-heading{
      font-family: 'Be Vietnam Pro', 'Be Vietnam Pro', sans-serif;
    }.rt-v2 .font-editorial{
      font-family: 'Be Vietnam Pro', sans-serif;
    }.rt-v2 a{
      text-decoration: none;
      color: inherit;
    }.rt-v2 button{
      font-family: inherit;
      cursor: pointer;
      border: none;
      background: none;
    }.rt-v2 img{
      display: block;
      max-width: 100%;
    }.rt-v2 .container{
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
    }@media (min-width: 640px){.rt-v2 .container{
        padding: 0 24px;
      }}.rt-v2 .site-header{
      position: sticky;
      top: 0;
      z-index: 50;
      background-color: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    }.rt-v2 .topbar{
      display: none;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-size: 11.5px;
    }@media (min-width: 1024px){.rt-v2 .topbar{
        display: block;
      }}.rt-v2 .topbar-inner{
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }.rt-v2 .topbar-left{
      display: flex;
      align-items: center;
      gap: 20px;
      color: rgba(236, 253, 245, 0.95);
    }.rt-v2 .topbar-right{
      display: flex;
      align-items: center;
      gap: 14px;
    }.rt-v2 .nav-main{
      height: 68px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }.rt-v2 .brand-logo{
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }.rt-v2 .brand-mark{
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 19px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow: 0 4px 12px rgba(50, 104, 91, 0.28);
    }.rt-v2 .brand-dot{
      position: absolute;
      top: -3px;
      right: -3px;
      width: 11px;
      height: 11px;
      border-radius: 50%;
      background-color: var(--brand-accent);
      border: 2px solid #FFFFFF;
    }.rt-v2 .brand-title{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 19px;
      color: var(--brand-primary);
      line-height: 1.1;
      display: block;
    }.rt-v2 .brand-sub{
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--ink-muted);
      display: block;
    }.rt-v2 .desktop-menu{
      display: none;
      align-items: center;
      gap: clamp(12px, calc(10vw - 112px), 16px);
    }@media (min-width: 1240px){.rt-v2 .desktop-menu{
        display: flex;
      }}.rt-v2 .desktop-menu a{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 13.5px;
      color: var(--ink-title);
      transition: color 0.2s;
      white-space: nowrap;
    }.rt-v2 .desktop-menu a:hover{
      color: var(--brand-primary);
    }.rt-v2 .header-actions{
      display: flex;
      align-items: center;
      gap: 8px;
    }.rt-v2 .btn-hotline{
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 14px;
      border-radius: 999px;
      background-color: var(--brand-soft);
      border: 1px solid var(--brand-border);
      color: var(--brand-primary);
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 12.5px;
      transition: all 0.2s;
    }.rt-v2 .btn-hotline:hover{
      background-color: var(--brand-primary);
      color: #FFFFFF;
    }.rt-v2 .btn-consult{
      display: none;
      align-items: center;
      gap: 6px;
      padding: 9px 16px;
      border-radius: 999px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 12.5px;
      box-shadow: 0 6px 16px rgba(50, 104, 91, 0.26);
      transition: background-color 0.2s, transform 0.2s;
    }@media (min-width: 640px){.rt-v2 .btn-consult{
        display: inline-flex;
      }}.rt-v2 .btn-consult:hover{
      background-color: var(--brand-hover);
      transform: translateY(-1px);
    }.rt-v2 .btn-burger{
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 12px;
      border: 1px solid var(--line);
      background-color: #F8FAFC;
      font-size: 18px;
      color: var(--ink-title);
    }@media (min-width: 1240px){.rt-v2 .btn-burger{
        display: none;
      }}.rt-v2 .mobile-drawer{
      position: fixed;
      inset: 0;
      z-index: 60;
      background-color: rgba(10, 29, 24, 0.65);
      backdrop-filter: blur(4px);
      display: none;
    }.rt-v2 .mobile-drawer.open{
      display: block;
    }.rt-v2 .mobile-drawer-panel{
      width: 84%;
      max-width: 320px;
      height: 100%;
      background-color: #FFFFFF;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
      overflow-y: auto;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    }.rt-v2 .mobile-nav-list{
      display: flex;
      flex-direction: column;
      gap: 4px;
      margin-top: 16px;
    }.rt-v2 .mobile-nav-list a{
      padding: 11px 14px;
      border-radius: 12px;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 14px;
      color: var(--ink-title);
      transition: background-color 0.2s, color 0.2s;
    }.rt-v2 .mobile-nav-list a:hover{
      background-color: var(--brand-soft);
      color: var(--brand-primary);
    }.rt-v2 .hero-carousel{
      position: relative;
      width: 100%;
      min-height: 550px;
      height: 82vh;
      max-height: 720px;
      background-color: var(--brand-dark);
      color: #FFFFFF;
      overflow: hidden;
    }.rt-v2 .hero-slide{
      position: absolute;
      inset: 0;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.85s ease, visibility 0.85s ease;
      display: flex;
      align-items: center;
    }.rt-v2 .hero-slide.active{
      opacity: 1;
      visibility: visible;
      z-index: 2;
    }.rt-v2 .hero-media{
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.04);
      transition: transform 6.5s ease-out;
    }.rt-v2 .hero-slide.active .hero-media{
      transform: scale(1);
    }.rt-v2 .hero-ambient-fallback{
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 72% 38%, rgba(225, 101, 22, 0.24) 0%, transparent 45%),
        radial-gradient(circle at 25% 75%, rgba(50, 104, 91, 0.55) 0%, transparent 55%),
        linear-gradient(135deg, #071915 0%, #122226 52%, #0A221B 100%);
    }.rt-v2 .hero-overlay{
      position: absolute;
      inset: 0;
      background: linear-gradient(
        95deg,
        rgba(7, 23, 19, 0.92) 0%,
        rgba(12, 36, 30, 0.78) 52%,
        rgba(7, 23, 19, 0.42) 100%
      );
    }.rt-v2 .hero-content-wrap{
      position: relative;
      z-index: 5;
      width: 100%;
      padding-bottom: 42px;
    }.rt-v2 .hero-content{
      max-width: 760px;
    }.rt-v2 .hero-kicker{
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background-color: rgba(255, 255, 255, 0.11);
      border: 1px solid rgba(252, 217, 189, 0.35);
      backdrop-filter: blur(6px);
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 11.5px;
      letter-spacing: 0.04em;
      color: var(--brand-cream-border);
      margin-bottom: 16px;
    }.rt-v2 .hero-brand-display{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: clamp(38.4px, 5.5vw, 68.8px);
      line-height: 1.04;
      letter-spacing: -0.02em;
      text-transform: uppercase;
      color: #FFFFFF;
      text-shadow: 0 6px 28px rgba(0, 0, 0, 0.38);
    }.rt-v2 .hero-subtitle-bold{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: clamp(17.6px, 2.3vw, 26.4px);
      line-height: 1.25;
      letter-spacing: 0.02em;
      text-transform: uppercase;
      color: #F8FAFC;
      margin-top: 6px;
    }.rt-v2 .hero-italic-tagline{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-style: italic;
      font-weight: 600;
      font-size: clamp(20px, 2.5vw, 29.6px);
      line-height: 1.3;
      color: #fed7aa;
      margin-top: 8px;
      text-shadow: 0 2px 14px rgba(0, 0, 0, 0.45);
    }.rt-v2 .hero-desc{
      font-size: 14px;
      color: rgba(236, 253, 245, 0.88);
      max-width: 600px;
      margin-top: 14px;
      line-height: 1.6;
    }@media (min-width: 640px){.rt-v2 .hero-desc{
        font-size: 15px;
      }}.rt-v2 .hero-cta-row{
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px;
      margin-top: 24px;
    }.rt-v2 .btn-hero-primary{
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 14px 26px;
      border-radius: 999px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 14px;
      box-shadow: 0 12px 28px rgba(50, 104, 91, 0.42);
      transition: all 0.25s;
    }.rt-v2 .btn-hero-primary:hover{
      background-color: var(--brand-hover);
      transform: translateY(-2px);
    }.rt-v2 .btn-hero-video{
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 8px 18px 8px 8px;
      border-radius: 999px;
      background-color: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(6px);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 12px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      transition: all 0.25s;
    }.rt-v2 .btn-hero-video:hover{
      background-color: rgba(255, 255, 255, 0.18);
      border-color: var(--brand-cream-border);
      transform: translateY(-1px);
    }.rt-v2 .play-circle{
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1.5px solid rgba(255, 255, 255, 0.85);
      background-color: rgba(225, 101, 22, 0.88);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      color: #FFFFFF;
      box-shadow: 0 0 0 5px rgba(225, 101, 22, 0.24);
    }.rt-v2 .hero-seal-badge{
      display: none;
      position: absolute;
      right: 28px;
      bottom: 54px;
      z-index: 6;
      align-items: center;
      gap: 12px;
    }@media (min-width: 900px){.rt-v2 .hero-seal-badge{
        display: flex;
      }}.rt-v2 .seal-ring{
      width: 68px;
      height: 68px;
      animation: spinSlow 24s linear infinite;
    }@keyframes spinSlow{from{ transform: rotate(0deg); }to{ transform: rotate(360deg); }}.rt-v2 .seal-text{
      border-left: 1.5px solid rgba(252, 217, 189, 0.55);
      padding-left: 12px;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 10.5px;
      line-height: 1.45;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--brand-cream-border);
    }.rt-v2 .hero-arrow{
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 8;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background-color: rgba(10, 29, 24, 0.55);
      border: 1px solid rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(6px);
      color: #FFFFFF;
      font-size: 16px;
      display: none;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
    }@media (min-width: 768px){.rt-v2 .hero-arrow{
        display: flex;
      }}.rt-v2 .hero-arrow:hover{
      background-color: var(--brand-primary);
      border-color: var(--brand-primary);
    }.rt-v2 .hero-arrow.prev{ left: 18px; }.rt-v2 .hero-arrow.next{ right: 18px; }.rt-v2 .hero-dots{
      position: absolute;
      left: 50%;
      bottom: 36px;
      transform: translateX(-50%);
      z-index: 8;
      display: flex;
      align-items: center;
      gap: 8px;
    }@media (min-width: 640px){.rt-v2 .hero-dots{
        bottom: 44px;
      }}.rt-v2 .hero-dot{
      width: 26px;
      height: 5px;
      border-radius: 999px;
      background-color: rgba(255, 255, 255, 0.35);
      transition: all 0.3s;
    }.rt-v2 .hero-dot.active{
      width: 44px;
      background-color: var(--brand-primary);
    }.rt-v2 .hero-progress-track{
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 3px;
      background-color: rgba(255, 255, 255, 0.15);
      z-index: 9;
    }.rt-v2 .hero-progress-bar{
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--brand-accent), #fed7aa);
    }.rt-v2 .quick-services-section{
      position: relative;
      z-index: 15;
      margin-top: -26px;
    }@media (min-width: 640px){.rt-v2 .quick-services-section{
        margin-top: -34px;
      }}.rt-v2 .quick-services-box{
      background-color: #FFFFFF;
      border: 1px solid var(--line);
      border-radius: 24px;
      padding: 14px;
      box-shadow: var(--shadow-lg);
    }.rt-v2 .quick-services-grid{
      display: flex;
      gap: 10px;
      overflow-x: auto;
      scrollbar-width: none;
    }.rt-v2 .quick-services-grid::-webkit-scrollbar{
      display: none;
    }@media (min-width: 960px){.rt-v2 .quick-services-grid{
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        overflow: visible;
      }}.rt-v2 .qs-card{
      min-width: 175px;
      flex-shrink: 0;
      padding: 14px;
      border-radius: 18px;
      background-color: var(--brand-soft);
      border: 1px solid var(--brand-border);
      display: flex;
      align-items: center;
      gap: 12px;
      transition: all 0.22s ease;
    }@media (min-width: 960px){.rt-v2 .qs-card{
        min-width: 0;
      }}.rt-v2 .qs-card:hover{
      background-color: var(--brand-primary);
      border-color: var(--brand-primary);
      transform: translateY(-2px);
    }.rt-v2 .qs-card.accent-card{
      background-color: var(--brand-cream);
      border-color: var(--brand-cream-border);
    }.rt-v2 .qs-card.accent-card:hover{
      background-color: var(--brand-primary);
      border-color: var(--brand-primary);
    }.rt-v2 .qs-icon{
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background-color: #FFFFFF;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
    }.rt-v2 .qs-title{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 13.5px;
      color: var(--ink-title);
      display: block;
    }.rt-v2 .qs-sub{
      font-size: 11px;
      color: var(--ink-muted);
      display: block;
      margin-top: 2px;
    }.rt-v2 .qs-card:hover .qs-title{
      color: #FFFFFF;
    }.rt-v2 .qs-card:hover .qs-sub{
      color: rgba(255, 255, 255, 0.85);
    }.rt-v2 .section-block{
      padding: 60px 0;
    }@media (min-width: 768px){.rt-v2 .section-block{
        padding: 76px 0;
      }}.rt-v2 .section-soft{
      background-color: var(--brand-soft);
      border-top: 1px solid var(--brand-border);
      border-bottom: 1px solid var(--brand-border);
    }.rt-v2 .section-cream{
      background-color: var(--brand-cream);
      border-top: 1px solid var(--brand-cream-border);
      border-bottom: 1px solid var(--brand-cream-border);
    }.rt-v2 .section-head{
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 32px;
    }@media (min-width: 768px){.rt-v2 .section-head{
        flex-direction: row;
        align-items: flex-end;
        justify-content: space-between;
      }}.rt-v2 .section-pill{
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 999px;
      background-color: var(--brand-soft);
      border: 1px solid var(--brand-border);
      color: var(--brand-primary);
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 8px;
    }.rt-v2 .section-pill.warm{
      background-color: var(--brand-cream);
      border-color: var(--brand-cream-border);
      color: var(--brand-accent);
    }.rt-v2 .section-title{
      font-size: clamp(24px, 2.8vw, 32.8px);
      font-weight: 800;
      color: var(--ink-title);
      line-height: 1.22;
    }.rt-v2 .section-desc{
      font-size: 13.5px;
      color: var(--ink-body);
      margin-top: 6px;
      max-width: 640px;
    }.rt-v2 .tour-tabs{
      display: inline-flex;
      padding: 4px;
      border-radius: 999px;
      background-color: #F1F5F9;
      border: 1px solid var(--line);
      align-self: flex-start;
    }.rt-v2 .tour-tab-btn{
      padding: 8px 16px;
      border-radius: 999px;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: var(--ink-body);
      transition: all 0.2s;
    }.rt-v2 .tour-tab-btn.active{
      background-color: var(--brand-primary);
      color: #FFFFFF;
    }.rt-v2 .group-subhead{
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--line);
      margin-bottom: 20px;
      gap: 10px;
    }.rt-v2 .group-subhead-left{
      display: flex;
      align-items: center;
      gap: 10px;
    }.rt-v2 .group-bar{
      width: 6px;
      height: 22px;
      border-radius: 99px;
      background-color: var(--brand-primary);
    }.rt-v2 .group-bar.accent{
      background-color: var(--brand-accent);
    }.rt-v2 .group-link{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 13px;
      color: var(--brand-primary);
      white-space: nowrap;
    }.rt-v2 .group-link:hover{
      color: var(--brand-accent);
    }.rt-v2 .cards-grid-3{
      display: grid;
      grid-template-columns: 1fr;
      gap: 22px;
    }@media (min-width: 768px){.rt-v2 .cards-grid-3{
        grid-template-columns: repeat(3, 1fr);
      }}.rt-v2 .tickets-grid{
      display: flex;
      gap: 16px;
      overflow-x: auto;
      padding-bottom: 8px;
      scrollbar-width: none;
    }.rt-v2 .tickets-grid::-webkit-scrollbar{
      display: none;
    }@media (min-width: 768px){.rt-v2 .tickets-grid{
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        overflow: visible;
        padding-bottom: 0;
      }}.rt-v2 .product-card{
      min-width: 280px;
      background-color: #FFFFFF;
      border: 1px solid var(--line);
      border-radius: 22px;
      overflow: hidden;
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }@media (min-width: 768px){.rt-v2 .product-card{
        min-width: 0;
      }}.rt-v2 .product-card:hover{
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
      border-color: var(--brand-border);
    }.rt-v2 .card-thumb{
      position: relative;
      aspect-ratio: 16 / 10;
      background: linear-gradient(135deg, #122226 0%, #31827b 100%);
      overflow: hidden;
    }.rt-v2 .card-thumb.ticket-ratio{
      aspect-ratio: 16 / 9;
    }.rt-v2 .card-thumb img{
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }.rt-v2 .product-card:hover .card-thumb img{
      transform: scale(1.05);
    }.rt-v2 .card-badge{
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 4px 11px;
      border-radius: 999px;
      background-color: var(--brand-accent);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 0.02em;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
    }.rt-v2 .card-badge.green{
      background-color: var(--brand-primary);
    }.rt-v2 .card-time-pill{
      position: absolute;
      bottom: 10px;
      left: 12px;
      padding: 4px 10px;
      border-radius: 8px;
      background-color: rgba(10, 29, 24, 0.78);
      backdrop-filter: blur(4px);
      color: #FFFFFF;
      font-size: 11px;
      font-weight: 600;
    }.rt-v2 .card-body{
      padding: 18px 20px 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }.rt-v2 .card-meta{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: var(--brand-primary);
      margin-bottom: 4px;
    }.rt-v2 .card-meta.accent{
      color: var(--brand-accent);
    }.rt-v2 .card-title{
      font-size: 16px;
      font-weight: 800;
      color: var(--ink-title);
      line-height: 1.38;
    }.rt-v2 .card-text{
      font-size: 12.5px;
      color: var(--ink-body);
      margin-top: 6px;
      line-height: 1.5;
    }.rt-v2 .card-footer{
      padding-top: 12px;
      border-top: 1px solid #F1F5F9;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }.rt-v2 .price-old{
      font-size: 12px;
      color: #94A3B8;
      text-decoration: line-through;
      display: block;
    }.rt-v2 .price-now{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 19px;
      color: var(--brand-accent);
      line-height: 1.15;
    }.rt-v2 .price-unit{
      font-size: 11.5px;
      font-weight: 500;
      color: var(--ink-muted);
    }.rt-v2 .btn-card{
      padding: 10px 16px;
      border-radius: 12px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 12.5px;
      white-space: nowrap;
      transition: background-color 0.2s;
    }.rt-v2 .btn-card:hover{
      background-color: var(--brand-hover);
    }.rt-v2 .btn-card.warm{
      background-color: var(--brand-cream);
      border: 1px solid var(--brand-cream-border);
      color: var(--brand-accent);
    }.rt-v2 .btn-card.warm:hover{
      background-color: var(--brand-primary);
      border-color: var(--brand-primary);
      color: #FFFFFF;
    }.rt-v2 .combo-card{
      background-color: #FFFFFF;
      border: 1px solid var(--line);
      border-radius: 22px;
      padding: 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 18px;
      box-shadow: var(--shadow-sm);
      transition: all 0.25s;
    }.rt-v2 .combo-card:hover{
      box-shadow: var(--shadow-md);
      transform: translateY(-3px);
    }.rt-v2 .combo-card.featured{
      border: 2px solid rgba(225, 101, 22, 0.45);
      background-color: rgba(255, 241, 229, 0.38);
    }.rt-v2 .combo-list{
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 7px;
      font-size: 12.5px;
      color: var(--ink-body);
      margin-top: 10px;
    }.rt-v2 .routine-banner{
      margin-top: 32px;
      background-color: var(--brand-soft);
      border: 1.5px solid var(--brand-border);
      border-radius: 24px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      gap: 18px;
    }@media (min-width: 960px){.rt-v2 .routine-banner{
        padding: 28px 32px;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }}.rt-v2 .routine-left{
      display: flex;
      align-items: flex-start;
      gap: 16px;
      max-width: 720px;
    }.rt-v2 .routine-icon{
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-size: 22px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }.rt-v2 .group-tour-section{
      background-color: var(--brand-dark);
      color: #FFFFFF;
      padding: 64px 0;
    }.rt-v2 .group-tour-box{
      background-color: var(--brand-deep);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 26px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr;
    }@media (min-width: 960px){.rt-v2 .group-tour-box{
        grid-template-columns: 5fr 7fr;
      }}.rt-v2 .group-tour-media{
      position: relative;
      min-height: 270px;
      background-color: var(--brand-primary);
    }.rt-v2 .group-tour-media img{
      width: 100%;
      height: 100%;
      object-fit: cover;
    }.rt-v2 .group-tour-caption{
      position: absolute;
      left: 16px;
      right: 16px;
      bottom: 16px;
      padding: 12px 14px;
      border-radius: 14px;
      background-color: rgba(10, 29, 24, 0.78);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      font-size: 12px;
    }.rt-v2 .group-tour-body{
      padding: 28px 24px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 16px;
    }@media (min-width: 768px){.rt-v2 .group-tour-body{
        padding: 40px 44px;
      }}.rt-v2 .group-perks{
      display: grid;
      grid-template-columns: 1fr;
      gap: 10px;
      font-size: 13px;
      color: #eef6f5;
    }@media (min-width: 560px){.rt-v2 .group-perks{
        grid-template-columns: repeat(2, 1fr);
      }}.rt-v2 .perk-item{
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
    }.rt-v2 .perk-check{
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: var(--brand-accent);
      color: #FFFFFF;
      font-size: 11px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }.rt-v2 .review-card{
      background-color: #FFFFFF;
      border: 1px solid var(--brand-cream-border);
      border-radius: 22px;
      padding: 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
      box-shadow: var(--shadow-sm);
    }.rt-v2 .review-top{
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }.rt-v2 .source-pill{
      padding: 3px 10px;
      border-radius: 999px;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 10.5px;
      background-color: #F1F5F9;
      color: var(--ink-muted);
    }.rt-v2 .review-author{
      padding-top: 12px;
      border-top: 1px solid #F1F5F9;
      display: flex;
      align-items: center;
      gap: 10px;
    }.rt-v2 .avatar-circle{
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }.rt-v2 .logos-strip-box{
      margin-top: 28px;
      width: 100%;
      max-width: 100%;
      overflow: hidden;
      background-color: #FFFFFF;
      border: 1.5px solid var(--brand-cream-border);
      border-radius: 22px;
      padding: 20px 22px;
      display: flex;
      flex-direction: column;
      gap: 18px;
      box-shadow: var(--shadow-sm);
    }.rt-v2 .logo-row{
      display: flex;
      flex-direction: column;
      gap: 12px;
      width: 100%;
      min-width: 0;
    }@media (min-width: 960px){.rt-v2 .logo-row{
        flex-direction: row;
        align-items: center;
      }}.rt-v2 .logo-row-label{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--ink-muted);
      width: 175px;
      flex-shrink: 0;
    }.rt-v2 .marquee-viewport{
      flex: 1 1 auto;
      width: 100%;
      max-width: 100%;
      min-width: 0;
      overflow: hidden;
      position: relative;
      mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
      -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
      padding: 4px 0;
    }.rt-v2 .marquee-track{
      display: flex;
      align-items: center;
      gap: 14px;
      width: max-content;
      will-change: transform;
    }.rt-v2 .marquee-track.scroll-left{
      animation: marqueeLeft 34s linear infinite;
    }.rt-v2 .marquee-track.scroll-right{
      animation: marqueeRight 38s linear infinite;
    }.rt-v2 .marquee-viewport:hover .marquee-track, .rt-v2 .marquee-viewport:active .marquee-track{
      animation-play-state: paused;
    }@keyframes marqueeLeft{0%{ transform: translateX(0); }100%{ transform: translateX(-50%); }}@keyframes marqueeRight{0%{ transform: translateX(-50%); }100%{ transform: translateX(0); }}.rt-v2 .logo-img-card{
      height: 54px;
      width: 168px;
      padding: 8px 14px;
      border-radius: 14px;
      background-color: #FFFFFF;
      border: 1px solid var(--line);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }.rt-v2 .logo-img-card svg{
      width: 100%;
      height: 100%;
      display: block;
    }.rt-v2 .logo-img-card:hover{
      transform: translateY(-2px);
      border-color: var(--brand-accent);
      box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
    }.rt-v2 .logo-img-card.partner{
      background-color: #F7FBF9;
      border-color: var(--brand-border);
    }.rt-v2 .logo-img-card.partner:hover{
      border-color: var(--brand-primary);
      background-color: #eef6f5;
    }.rt-v2 .logo-row{
      display: flex;
      flex-direction: column;
      gap: 12px;
    }@media (min-width: 960px){.rt-v2 .logo-row{
        flex-direction: row;
        align-items: center;
      }}.rt-v2 .logo-row-label{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--ink-muted);
      min-width: 175px;
      flex-shrink: 0;
    }.rt-v2 .marquee-viewport{
      flex: 1;
      min-width: 0;
      overflow: hidden;
      position: relative;
      mask-image: linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%);
      -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%);
      padding: 2px 0;
    }.rt-v2 .marquee-track{
      display: flex;
      align-items: center;
      gap: 12px;
      width: max-content;
      will-change: transform;
    }.rt-v2 .marquee-track.scroll-left{
      animation: marqueeLeft 34s linear infinite;
    }.rt-v2 .marquee-track.scroll-right{
      animation: marqueeRight 38s linear infinite;
    }.rt-v2 .marquee-viewport:hover .marquee-track, .rt-v2 .marquee-viewport:active .marquee-track{
      animation-play-state: paused;
    }@keyframes marqueeLeft{0%{ transform: translateX(0); }100%{ transform: translateX(-50%); }}@keyframes marqueeRight{0%{ transform: translateX(-50%); }100%{ transform: translateX(0); }}.rt-v2 .logo-chip{
      height: 44px;
      min-width: 152px;
      padding: 0 18px;
      border-radius: 12px;
      background-color: #F8FAFC;
      border: 1px solid var(--line);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 12.5px;
      white-space: nowrap;
      flex-shrink: 0;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }.rt-v2 .logo-chip:hover{
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }.rt-v2 .logo-chip.partner{
      background-color: rgba(237, 245, 243, 0.78);
      border-color: var(--brand-border);
      color: var(--brand-primary);
      font-size: 11.5px;
      letter-spacing: 0.02em;
    }.rt-v2 .logo-chip.partner:hover{
      background-color: var(--brand-primary);
      border-color: var(--brand-primary);
      color: #FFFFFF;
    }.rt-v2 .site-footer{
      background-color: var(--brand-dark);
      color: #CBD5E1;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }.rt-v2 .footer-grid{
      padding: 52px 0;
      display: grid;
      grid-template-columns: 1fr;
      gap: 32px;
      font-size: 13px;
    }@media (min-width: 768px){.rt-v2 .footer-grid{
        grid-template-columns: repeat(2, 1fr);
      }}@media (min-width: 1024px){.rt-v2 .footer-grid{
        grid-template-columns: 5fr 3fr 4fr;
      }}.rt-v2 .footer-heading{
      font-size: 13.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #FFFFFF;
      margin-bottom: 12px;
    }.rt-v2 .footer-links{
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 9px;
    }.rt-v2 .footer-links a:hover, .rt-v2 .footer-links button:hover{
      color: var(--brand-cream-border);
    }.rt-v2 .footer-bottom{
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 16px;
      text-align: center;
      font-size: 11.5px;
      color: #94A3B8;
    }.rt-v2 .modal-overlay{
      position: fixed;
      inset: 0;
      z-index: 70;
      background-color: rgba(7, 20, 17, 0.82);
      backdrop-filter: blur(6px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }.rt-v2 .modal-overlay.open{
      display: flex;
    }.rt-v2 .video-modal-box{
      width: 100%;
      max-width: 900px;
      background-color: #0E241E;
      border: 1px solid rgba(252, 217, 189, 0.28);
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55);
      color: #FFFFFF;
    }.rt-v2 .video-modal-header{
      padding: 14px 20px;
      background-color: rgba(7, 20, 17, 0.75);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }.rt-v2 .video-stage{
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 9;
      background-color: #050E0C;
    }.rt-v2 .video-stage iframe, .rt-v2 .video-stage video{
      width: 100%;
      height: 100%;
      border: none;
      display: block;
      object-fit: cover;
    }.rt-v2 .video-custom-bar{
      padding: 14px 20px;
      background-color: #122226;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      display: flex;
      flex-direction: column;
      gap: 8px;
    }@media (min-width: 640px){.rt-v2 .video-custom-bar{
        flex-direction: row;
        align-items: center;
      }}.rt-v2 .video-url-input{
      flex: 1;
      padding: 10px 14px;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.22);
      background-color: rgba(255, 255, 255, 0.08);
      color: #FFFFFF;
      font-size: 12.5px;
      outline: none;
    }.rt-v2 .video-url-input::placeholder{
      color: rgba(209, 250, 229, 0.6);
    }.rt-v2 .video-url-input:focus{
      border-color: var(--brand-accent);
    }.rt-v2 .booking-modal-box{
      width: 100%;
      max-width: 460px;
      background-color: #FFFFFF;
      border-radius: 24px;
      overflow: hidden;
      border: 1px solid var(--line);
      box-shadow: 0 28px 60px rgba(0, 0, 0, 0.4);
    }.rt-v2 .booking-modal-head{
      padding: 20px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
    }.rt-v2 .booking-form{
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      font-size: 12.5px;
    }.rt-v2 .form-grid-2{
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }.rt-v2 .field-label{
      display: block;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: var(--ink-title);
      margin-bottom: 5px;
    }.rt-v2 .field-input{
      width: 100%;
      padding: 10px 12px;
      border-radius: 12px;
      border: 1px solid var(--line);
      background-color: #F8FAFC;
      font-size: 13px;
      color: var(--ink-title);
      outline: none;
    }.rt-v2 .field-input:focus{
      border-color: var(--brand-primary);
      background-color: #FFFFFF;
    }.rt-v2 .flight-checkbox-box{
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px;
      border-radius: 14px;
      background-color: var(--brand-cream);
      border: 1px solid var(--brand-cream-border);
      cursor: pointer;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: var(--ink-title);
    }.rt-v2 .hidden{
      display: none !important;
    }
.rt-v2 > div.bg-rooty-ocean:first-child, .rt-v2 > div:first-child.text-xs, .rt-v2 #navbar, .rt-v2 .rt-site-footer,.rt-v2 > .fixed.bottom-5.right-5, .rt-v2 > header > div:first-child.bg-brand-green,.rt-v2 button[onclick^="openBannerMediaModal"], .rt-v2 .btn-hero-video, .rt-v2 .site-header, .rt-v2 #mobile-drawer { display: none !important; }
.rt-v2 > header.sticky { position: relative; z-index: 5; }
.rt-v2 { font-family: "Be Vietnam Pro", system-ui, sans-serif; }
.rt-v2 :is(button, input, select, textarea) { font-family: inherit; }
.rt-v2 .hero-carousel .hero-content-wrap { height: auto; }
.rt-v2 .hero-italic-tagline { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-weight: 600; color: #fed7aa; }
.rt-v2 .card-thumb.rt-tron { background: #122226; overflow: hidden; position: relative; }
.rt-v2 .card-thumb.rt-tron .rt-nen { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(16px) brightness(.75); transform: scale(1.15); }
.rt-v2 .card-thumb.rt-tron .rt-anh { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: contain; }
.rt-v2 .card-thumb.rt-tron .card-badge, .rt-v2 .card-thumb.rt-tron .card-time-pill { z-index: 2; }
.rt-banner-1.rt-b1-ngoai { background: none !important; padding: 0 20px !important; margin: -34px auto 0 !important; max-width: 1240px; position: relative; z-index: 15; color: #1e293b !important; }
.rt-banner-1.rt-b1-ngoai .rt-b1-search { margin-top: 0; border: 1px solid #e2e8f0; border-radius: 24px; }
@media (max-width: 640px) { .rt-banner-1.rt-b1-ngoai { margin-top: -26px !important; padding: 0 12px !important; } }

/* Thanh tìm kiếm dùng chung (unified-search.js): 4 cột desktop · 2 cột tablet · 1 cột điện thoại */
.rt-usb-cu { display: none !important; }
.rt-usb {
  display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.3fr) auto; gap: 10px; align-items: end;
  font-family: 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-align: left;
}
.rt-usb-o { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.rt-usb-o label { font-size: 11.5px; font-weight: 700; color: #475569; letter-spacing: .01em; }
.rt-usb-o label span { color: #fcd34d; }
.rt-usb-o :is(select, input) {
  width: 100%; height: 40px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 0 12px;
  font: 500 13px/1.2 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-overflow: ellipsis; margin: 0; box-shadow: none;
}
.rt-usb-o select { appearance: none; -webkit-appearance: none; padding-right: 30px; cursor: pointer;
  background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 20 20' fill='none' stroke='%2332685b' stroke-width='2.4'%3E%3Cpath d='M5 7.5l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 11px center; }
.rt-usb-o :is(select, input):focus { outline: none; border-color: #31827b; box-shadow: 0 0 0 3px rgba(50, 104, 91, .25); }
.rt-usb .rt-usb-nut {
  height: 40px; padding: 0 18px; border: 0; border-radius: 10px; background: var(--usb-nut, #31827b) !important; color: #fff !important; cursor: pointer;
  font: 800 13.5px/1 'Be Vietnam Pro', system-ui, sans-serif; white-space: nowrap; transition: filter .2s, transform .2s;
  box-shadow: 0 8px 18px -8px var(--usb-nut, #31827b);
}
.rt-usb-nut:hover { filter: brightness(.92); transform: translateY(-1px); }
.rt-usb-nut:focus-visible { outline: 3px solid #fcd34d; outline-offset: 2px; }
@media (max-width: 1023px) { .rt-usb { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
@media (max-width: 640px) {
  .rt-usb { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  .rt-usb-nut { width: 100%; }
}
/* Bộ lọc của mẫu bên dưới trùng với thanh dùng chung → ẩn (thanh mới điều khiển chúng); Combo bỏ cả thanh «Chọn nhanh khách sạn» (chị Hân 11/12/2026) */
#tour-filters, #tour-catalog-filters, #combo-catalog-filters { display: none !important; }
/* khung trắng chứa thanh: gọn hơn */
.rt-banner-1.rt-b1-ngoai .rt-b1-search { padding: 12px 16px; border-radius: 18px; }
/* Menu xổ «Tour trọn gói» / «Combo Phú Quốc»: 3 Ngày 2 Đêm · 4 Ngày 3 Đêm (?thoi-luong=…, URL gốc giữ nguyên) */
.rt-hdr .rt-menu-xo { position: relative; display: flex; align-items: center; }
.rt-hdr .rt-menu-xo > a::after { content: ' ▾'; font-size: 10px; color: #64748b; }
.rt-hdr .rt-menu-con {
  position: absolute; top: 100%; left: -12px; min-width: 190px; padding: 8px; margin-top: 10px; background: #fff; border: 1px solid #e2e8f0;
  border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15, 23, 42, .22); display: none; flex-direction: column; z-index: 60;
}
.rt-hdr .rt-menu-con::before { content: ''; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
.rt-hdr .rt-menu-xo:is(:hover, :focus-within) .rt-menu-con { display: flex; }
.rt-hdr .desktop-menu .rt-menu-con a { padding: 9px 12px; border-radius: 10px; font-size: 13px; font-weight: 600; }
.rt-hdr .desktop-menu .rt-menu-con a:hover { background: #eef6f5; color: #31827b; }
.rt-hdr .mobile-nav-list a.rt-nav-con { padding-left: 34px; font-size: 13px; font-weight: 600; color: #475569; }
/* Banner danh mục (Tour trong ngày, Tour trọn gói, Combo, Vé, Dịch vụ): nền xanh #275b4f theo mẫu chị Hân gửi 11/12/2026 (thay nền tối #122226) */
.rt-banner-1:not(.rt-b1-ngoai) { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="bg-gradient-to"][class*="from-brand-greenDark"] { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="from-brand-greenDark"] > div.absolute[class*="from-brand-greenDark"] { background: linear-gradient(to right, rgba(39, 91, 79, .96), rgba(39, 91, 79, .88), rgba(40, 93, 81, .6)) !important; }
/* Dòng chữ tuyến điểm trên thẻ tour/combo (in hoa): luôn xanh ngọc trầm #31827b (bộ màu 11/12/2026) */
.rt-v2 .card-meta, .rt-v2 .card-meta.accent { color: #31827b !important; }
/* Trang Dịch vụ: khung tìm nằm đè mép dưới banner như các trang danh mục (unified-search.js) */
.rt-v2 .rt-dv-ngoai { position: relative; z-index: 15; max-width: 1280px; margin: -34px auto 0; padding: 0 16px; }
@media (min-width: 640px) { .rt-v2 .rt-dv-ngoai { padding: 0 24px; } }
@media (max-width: 640px) { .rt-v2 .rt-dv-ngoai { margin-top: -26px; padding: 0 12px; } }
/* Khung tìm Dịch vụ gọn lại (chị Hân 11/12/2026): bớt khoảng đệm, ô cao 40px, chữ 13px như thanh tìm các trang khác */
.rt-v2 .rt-dv-ngoai > div { padding: 12px 16px !important; border-radius: 18px !important; }
.rt-v2 .rt-dv-ngoai :is(input, select) { height: 40px !important; min-height: 0 !important; font-size: 13px !important; padding-top: 0 !important; padding-bottom: 0 !important; }
.rt-v2 .rt-dv-ngoai button { font-size: 13px !important; padding-top: 7px !important; padding-bottom: 7px !important; min-height: 0 !important; }
.rt-v2 .rt-dv-ngoai form button[type="submit"], .rt-v2 .rt-dv-ngoai button[class*="h-1"] { height: 40px !important; }
.rt-v2 .rt-dv-ngoai label { font-size: 11.5px !important; margin-bottom: 3px !important; }
.rt-v2 .rt-dv-ngoai [class*="mb-4"], .rt-v2 .rt-dv-ngoai [class*="mb-5"] { margin-bottom: 10px !important; }
.rt-v2 .rt-dv-ngoai [class*="gap-4"] { gap: 10px !important; }
/* Trang Combo / Tour trọn gói: bỏ thanh tab «1. Danh mục Tour · 2. Danh mục Combo · 3. Chi tiết Tour · 4. Chi tiết Combo» (chị Hân 11/12/2026);
   đi giữa các mục bằng menu chung + nút trên thẻ */
.rt-v2 header:has(.nav-pill) { display: none !important; }
/* Nút trên thẻ tour / combo / vé: nhạt (nền xanh nhạt, chữ xanh), rê chuột thì đậm xanh chữ trắng (chị Hân 11/12/2026) */
.rt-v2 :is(.btn-card, .btn-book), .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button, .rt-ticket-catalog .rt-card-cta,
.rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm {
  background: #eef6f5 !important; color: #31827b !important; border: 1px solid #c9e1de !important; box-shadow: none !important;
  transition: background .2s, color .2s, border-color .2s;
}
.rt-v2 :is(.btn-card, .btn-book):hover, .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button:hover,
.rt-ticket-catalog .rt-card:is(:hover, :focus-visible) .rt-card-cta, .rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm:hover {
  background: #31827b !important; color: #fff !important; border-color: #31827b !important;
}
/* Trang Dịch vụ: bỏ thanh tab «Tổng quan · Khách sạn & Resort · Vé máy bay · Thuê xe» (chị Hân 11/12/2026) — vào từng mục bằng menu xổ «Dịch vụ» */
.rt-v2 header:has(.nav-tab) { display: none !important; }
/* Breadcrumb các trang danh mục: cùng kiểu thanh breadcrumb trang Dịch vụ */
.rt-bc { background: #fff; border-bottom: 1px solid #e2e8f0; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
.rt-bc-wrap { max-width: 1280px; margin: 0 auto; padding: 10px 16px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: 12px; color: #64748b; line-height: 1.4; }
@media (min-width: 640px) { .rt-bc-wrap { padding: 10px 24px; } }
.rt-bc a { color: #64748b; font-weight: 500; text-decoration: none; }
.rt-bc a:hover { color: #31827b; }
.rt-bc-sep { color: #94a3b8; }
.rt-bc-nay { color: #31827b; font-weight: 600; }
/* Vé tham quan: breadcrumb đã ra thanh riêng → ẩn dòng breadcrumb trong banner */
.rt-co-bc .rt-ticket-catalog .rt-banner-1 .rt-crumb { display: none; }
/* Nút viên thuốc danh mục con (Tất cả · 3N2Đ · 4N3Đ) cạnh dòng «Hiển thị N …» — trỏ về URL danh mục con có sẵn */
.rt-pill-dm { display: flex; flex-wrap: wrap; gap: 8px; }
.rt-pill-dm a { padding: 6px 14px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s; }
.rt-pill-dm a:hover { background: #eef6f5; }
.rt-pill-dm a.on { background: #31827b; border-color: #31827b; color: #fff; }
/* Vé tham quan: dòng «Hiển thị N / N vé» cách thanh tìm kiếm 32px như các trang danh mục khác */
.rt-ticket-catalog .rt-count { margin-top: 30px !important; }
/* Vé tham quan: hàng nút Tất cả / Nam Đảo / Bắc Đảo + «Hiển thị N / N vé» */
.rt-ticket-catalog .rt-ve-hang { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 30px 0 18px; }
.rt-ticket-catalog .rt-ve-hang .rt-count { margin: 0 !important; }
/* Trang chủ: khung đánh giá kéo ngang */
.rt-v2 #sec-review .rt-rv-keo { display: flex !important; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding-bottom: 6px; cursor: grab; }
.rt-v2 #sec-review .rt-rv-keo::-webkit-scrollbar { display: none; }
.rt-v2 #sec-review .rt-rv-keo.dang-keo { cursor: grabbing; scroll-snap-type: none; user-select: none; }
.rt-v2 #sec-review .rt-rv-keo > .review-card { flex: 0 0 calc((100% - 40px) / 3); scroll-snap-align: start; }
@media (max-width: 1023px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: calc((100% - 20px) / 2); } }
@media (max-width: 640px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: 86%; } }
.rt-v2 #sec-review .rt-rv-nut { display: flex; justify-content: center; gap: 10px; margin-top: 16px; }
.rt-v2 #sec-review .rt-rv-nut button { width: 40px; height: 40px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 22px; line-height: 1; cursor: pointer; }
.rt-v2 #sec-review .rt-rv-nut button:hover { background: #31827b; color: #fff; border-color: #31827b; }
/* Chọn ngôn ngữ + tiền tệ trên thanh menu (tien-te.js) */
.rt-hdr .rt-tt-cum { display: flex; gap: 6px; align-items: center; }
.rt-hdr .header-actions > .rt-tt-cum { margin-right: 4px; }
@media (max-width: 1023px) { .rt-hdr .header-actions > .rt-tt-cum { display: none; } }
.rt-hdr .rt-tt { position: relative; }
.rt-hdr .rt-tt-nut { display: inline-flex; align-items: center; gap: 4px; padding: 7px 11px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; color: #334155; font-size: 12.5px; font-weight: 600; white-space: nowrap; }
.rt-hdr .rt-tt-nut i { font-style: normal; color: #31827b; }
.rt-hdr .rt-tt-nut span { font-size: 9px; color: #94a3b8; }
.rt-hdr .rt-tt-nut:hover, .rt-hdr .rt-tt.mo .rt-tt-nut { border-color: #31827b; }
.rt-hdr .rt-tt-menu { display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 200px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15,23,42,.22); padding: 6px; z-index: 70; }
.rt-hdr .rt-tt.mo .rt-tt-menu { display: block; }
.rt-hdr .rt-tt-menu a { display: flex; align-items: baseline; gap: 6px; padding: 8px 10px; border-radius: 10px; font-size: 13px; color: #334155; }
.rt-hdr .rt-tt-menu a b { min-width: 34px; color: #0f172a; }
.rt-hdr .rt-tt-menu a small { margin-left: auto; font-size: 11px; color: #94a3b8; }
.rt-hdr .rt-tt-menu a:hover { background: #eef6f5; }
.rt-hdr .rt-tt-menu a.on { background: #eef6f5; color: #31827b; }
.rt-hdr .rt-tt-menu a.on b { color: #31827b; }
.rt-hdr .rt-tt-ghi { margin: 4px 6px 2px; padding-top: 6px; border-top: 1px solid #f1f5f9; font-size: 11px; line-height: 1.4; color: #64748b; }
.rt-hdr #rt-hdr-drawer .rt-tt-menu { left: 0; right: auto; top: auto; bottom: calc(100% + 8px); }
/* Thanh menu chật khi có thêm VI / VND: màn 1024–1399px chỉ hiện biểu tượng 📞 ở nút hotline (số vẫn đọc được qua aria / bấm gọi) */
@media (max-width: 1399px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } .rt-hdr .rt-tt-nut span { display: none; } .rt-hdr .rt-tt-nut { padding: 7px 9px; } }
/* Menu 9 mục (thêm Về Rooty Trip, Liên hệ): màn 1240–1499px chữ menu nhỏ lại, khoảng cách hẹp để không tràn */
@media (max-width: 1699px) {
  .rt-hdr .desktop-menu { gap: 11px !important; }
  .rt-hdr .desktop-menu a { font-size: 12.5px !important; }
  .rt-hdr .brand-sub { display: none; }
}
@media (max-width: 1339px) { .rt-hdr .desktop-menu { gap: 9px !important; } .rt-hdr .desktop-menu a { font-size: 12px !important; } .rt-hdr .header-actions .btn-hotline { display: none !important; } }
@media (max-width: 1599px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } }
/* Chi tiết tour trong ngày: bỏ thanh mục «Giới thiệu & Điểm nhấn · Lịch trình… · Đặt tour ngay» (chị Hân 11/12/2026) */
.rt-v2 header:has(nav[aria-label="Điều hướng chính"]) { display: none !important; }
/* Chi tiết Tour trọn gói / Combo: khung ảnh cao hơn */
@media (min-width: 640px) { .rt-v2 div:has(> #cd-main-img), .rt-v2 div:has(> #td-main-img) { height: 460px !important; } }
/* Lịch trình từng ngày (Tour trọn gói): thẻ NGÀY + nhãn bữa ăn + dòng thời gian (chị Hân 11/12/2026) */
.rt-v2 #td-itinerary-list { gap: 14px; }
.rt-v2 #td-itinerary-list .td-day-box { border: 1px solid #e2e8f0 !important; border-radius: 16px !important; background: #fff; }
.rt-v2 #td-itinerary-list .td-day-box > button { background: #fff !important; flex-direction: column; align-items: flex-start !important; gap: 8px !important; padding: 16px 18px 12px !important; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:first-child { background: #275b4f !important; color: #fff !important; border-radius: 8px; padding: 5px 11px; font-size: 13px; letter-spacing: .02em; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:last-child { font-size: 16px !important; font-weight: 800; color: #0f172a; }
.rt-v2 #td-itinerary-list .td-day-box > button > span { background: #fdf8e7 !important; color: #4a3800 !important; border: 1px solid #f3e1a6; }
.rt-v2 #td-itinerary-list .td-day-body { border-top: 1px solid #f1f5f9 !important; padding: 14px 18px 18px 22px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div { border-left: 2px solid #e2e8f0 !important; padding-left: 20px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > span { background: #fcd34d !important; width: 11px !important; height: 11px !important; left: -26.5px !important; top: 5px !important; box-shadow: 0 0 0 4px #fff; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type { font-size: 13.5px !important; color: #31827b !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:last-of-type { font-size: 15px !important; color: #334155 !important; line-height: 1.6 !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type:empty { display: none; }
.rt-v2 .rt-it-sub { margin: 6px 0 0; padding-left: 18px; list-style: disc; }
.rt-v2 .rt-it-sub li { margin: 3px 0; }
.rt-v2 .rt-it-sub li::marker { color: #31827b; }
/* 4 ô điểm nổi bật đầu trang chi tiết Tour trọn gói / Combo */
.rt-v2 .rt-q4 { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px !important; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
@media (max-width: 1023px) { .rt-v2 .rt-q4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 480px) { .rt-v2 .rt-q4 { grid-template-columns: minmax(0, 1fr); } }
.rt-v2 .rt-q { border: 1px solid #c9e1de; background: #fff; border-radius: 14px; padding: 12px 14px; min-width: 0; }
.rt-v2 .rt-q-nhan { font-size: 11px; font-weight: 800; letter-spacing: .04em; color: #31827b; margin-bottom: 4px; }
.rt-v2 .rt-q-noi { font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.4; overflow-wrap: anywhere; }
.rt-v2 .rt-q-phu { font-size: 11.5px; font-style: italic; color: #64748b; margin-top: 3px; }
.rt-v2 .rt-q.vang { background: #fdf8e7; border-color: #fcd34d; }
.rt-v2 .rt-q.vang .rt-q-nhan { color: #8a6a00; }
.rt-v2 .rt-q.cam { background: #fdf1ee; border-color: #DC143C; }
.rt-v2 .rt-q.cam .rt-q-nhan { color: #c2503a; }
/* Chi tiết Tour trọn gói / Combo: bỏ phần khách sạn trong khung đặt (tóm tắt khách sạn từng đêm) */
.rt-v2 div:has(> #td-sb-nights-summary), .rt-v2 div:has(> #cd-sb-nights-summary) { display: none !important; }
/* Khung ảnh chi tiết Tour trọn gói / Combo / Tour trong ngày: nền trắng (không lộ dải xanh dưới ảnh), cột ảnh nhỏ cao bằng ảnh lớn */
.rt-v2 .grid:has(> div > #td-main-img), .rt-v2 .grid:has(> div > #cd-main-img), .rt-v2 .grid:has(> div [class*="phóng to"]) { background: #fff !important; }
.rt-v2 .grid:has(> div > #td-main-img) > div, .rt-v2 .grid:has(> div > #cd-main-img) > div { background-color: #fff; }
@media (min-width: 640px) { .rt-v2 .grid:has(> div > #td-main-img) > .grid, .rt-v2 .grid:has(> div > #cd-main-img) > .grid { height: 460px !important; } }
/* Chi tiết tour trong ngày: khung ảnh cao 460px như chi tiết Tour trọn gói / Combo (chị Hân 11/12/2026) */
@media (min-width: 768px) { .rt-v2 .grid:has(> div [class*="phóng to"]) > div, .rt-v2 .grid.shadow-card:has(.group.cursor-pointer) > div { height: 460px !important; } }
/* Bảng xổ của ô chọn (chon-dep.js) — thay bảng xổ mặc định của trình duyệt */
.rt-dd { position: fixed; z-index: 2147483000; overflow-y: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px;
  box-shadow: 0 20px 40px -14px rgba(15, 23, 42, .28), 0 2px 6px rgba(15, 23, 42, .06); font: 500 13.5px/1.35 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b;
  animation: rt-dd-vao .12s ease-out; scrollbar-width: thin; }
@keyframes rt-dd-vao { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
.rt-dd-o { position: relative; padding: 9px 34px 9px 12px; border-radius: 10px; cursor: pointer; white-space: nowrap; }
.rt-dd-o.dang { background: #eef6f5; color: #266862; }
.rt-dd-o.on { color: #31827b; font-weight: 700; }
.rt-dd-o.on::after { content: '✓'; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #31827b; font-weight: 800; }
.rt-dd-o.tat { color: #94a3b8; cursor: not-allowed; }
.rt-dd-nhom { padding: 8px 12px 4px; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; }
select[data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Lịch chọn ngày (lich-dep.js) — cùng kiểu bảng xổ */
.rt-lich { width: 300px; padding: 12px; overflow: visible; }
.rt-lich-dau { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.rt-lich-dau strong { font-size: 14px; color: #0f172a; }
.rt-lich-dau button { width: 32px; height: 32px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #31827b; font-size: 18px; line-height: 1; cursor: pointer; }
.rt-lich-dau button:hover { background: #eef6f5; }
.rt-lich-luoi { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; }
.rt-lich-thu { text-align: center; font-size: 11px; font-weight: 800; color: #94a3b8; padding: 4px 0; }
.rt-lich-ngay { height: 36px; border: 0; border-radius: 10px; background: none; font: 600 13px/1 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b; cursor: pointer; }
.rt-lich-ngay:hover:not(:disabled) { background: #eef6f5; color: #266862; }
.rt-lich-ngay.nay { box-shadow: inset 0 0 0 1.5px #c9e1de; }
.rt-lich-ngay.on { background: #31827b !important; color: #fff !important; }
.rt-lich-ngay:disabled { color: #cbd5e1; cursor: not-allowed; }
.rt-lich-chan { display: flex; justify-content: space-between; margin-top: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9; }
.rt-lich-chan button { border: 0; background: none; color: #31827b; font: 700 12.5px 'Be Vietnam Pro', system-ui, sans-serif; cursor: pointer; padding: 4px 6px; border-radius: 8px; }
.rt-lich-chan button:hover { background: #eef6f5; }
input[type="date"][data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Ô tìm tên khách sạn (Dịch vụ): viền xanh khi gõ */
#rt-ks-ten:focus { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18); }
.rt-tg-cf7 { position: absolute; left: -10000px; top: 0; width: 320px; height: 90px; overflow: hidden; }
.rt-v2 h1.hero-subtitle-bold { margin: 0; }

/* Điện thoại — gọn như trang Tour trong ngày (chị Hân 29/12/2026): thẻ 2 cột kiểu Klook, thanh mục dính ở trang chi tiết,
   nút chat nổi trên thanh đặt. Dùng chung: trang chủ, Tour trọn gói, Combo (reports/mobile-chung, các build.py chèn vào CSS trang). */
.rt-mnav { display: none; }
@media (max-width: 639px) {
  /* Danh mục Tour trọn gói / Combo: lưới 2 cột, thẻ gọn — ảnh vuông, tên 2 dòng, giá + nút */
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article { border-radius: 12px !important; box-shadow: none !important; min-width: 0 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article:hover { transform: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child { aspect-ratio: 1 / 1 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span { font-size: 10px !important; padding: 2px 6px !important; border-radius: 6px !important; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:first-of-type { top: 6px !important; left: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:nth-of-type(2) { top: 6px !important; right: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:last-of-type { bottom: 6px !important; left: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child { padding: 8px 10px 10px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article h3 { font-size: 13.5px !important; line-height: 1.35 !important; min-height: 36px !important; margin-bottom: 4px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:not(:last-child) { display: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child { border-top: 0 !important; padding-top: 2px !important; display: grid !important; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 6px; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child > div > div { display: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child strong { font-size: 15px !important; line-height: 1.2; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article button { font-size: 0 !important; padding: 6px 10px !important; border-radius: 8px !important; line-height: 1.2 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article button::after { content: 'Xem'; font-size: 11.5px; }

  /* Trang chủ: khối tour / combo 2 cột, thẻ gọn */
  .rt-v2 :is(#sec-tours, #sec-combo) .cards-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .product-card { border-radius: 12px; box-shadow: none; min-width: 0 !important; width: auto !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .product-card:hover { transform: none; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-thumb { aspect-ratio: 1 / 1 !important; height: auto !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-badge { top: 6px; left: 6px; font-size: 10px; padding: 2px 7px; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-time-pill { left: 6px; bottom: 6px; font-size: 10px; padding: 2px 6px; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-body { padding: 8px 10px 10px !important; gap: 4px; }
  .rt-v2 :is(#sec-tours, #sec-combo) :is(.card-meta, .card-text, .price-unit) { display: none !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-title { font-size: 13.5px !important; line-height: 1.35 !important; min-height: 36px; margin: 0 0 2px !important;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-footer { border-top: 0 !important; padding-top: 0 !important; margin-top: auto; gap: 6px; flex-wrap: nowrap; align-items: flex-end; }
  .rt-v2 :is(#sec-tours, #sec-combo) .price-now { font-size: 15px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .price-old { font-size: 11px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .btn-card { padding: 6px 10px !important; font-size: 11.5px !important; border-radius: 8px !important; white-space: nowrap; }
}
@media (max-width: 767px) {
  /* Trang chi tiết: thanh mục dính dưới menu (như «Giới thiệu · Lịch trình · Bao gồm» của Tour trong ngày) */
  .rt-mnav { display: flex; position: sticky; top: var(--rt-hdr, 60px); z-index: 30; gap: 4px; overflow-x: auto; background: #fff; border-bottom: 1px solid #e2e8f0;
    padding: 8px 12px; margin: 0 -16px 12px; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
  .rt-mnav::-webkit-scrollbar { display: none; }
  .rt-mnav a { flex: 0 0 auto; white-space: nowrap; font-size: 13px; font-weight: 600; color: #334155; padding: 6px 12px; border-radius: 999px; text-decoration: none; }
  .rt-mnav a.on { background: #e6f2f0; color: #1f6f68; }
  /* 4 ô đầu trang chi tiết: 2 × 2 */
  .rt-v2 .rt-q4 { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 8px !important; }
  .rt-v2 .rt-q4 .rt-q { padding: 10px !important; font-size: 12.5px !important; line-height: 1.4; min-width: 0; }
  .rt-v2 .rt-q4 .rt-q-nhan { font-size: 10px !important; }
  /* Điểm nhấn: danh sách gọn */
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) { gap: 6px !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div { padding: 8px 10px !important; gap: 10px !important; align-items: center !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:first-child { width: 28px !important; height: 28px !important; font-size: 14px !important; border-radius: 8px !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:last-child > div:first-child { display: none !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:last-child > div:last-child { margin-top: 0 !important; font-size: 13px !important; font-weight: 700 !important; }
}
/* Nút chat / avatar / lên đầu trang nổi phía trên thanh đặt dưới đáy (trang có thanh đặt) */
@media (max-width: 980px) {
  html.rt-co-mbar :is(.gsb-buttons, #pancake-chat-plugin-root, .back-to-top) { bottom: 84px !important; }
  html.rt-co-mbar .pc-contact-bar { bottom: 150px !important; }
}
/* Trang chủ — điện thoại (chị Hân 30/12/2026) */
@media (max-width: 767px) {
  /* Bỏ nút «Xem tour» / «Xem combo» / «Đặt vé» trên thẻ: nút phủ trong suốt cả thẻ, bấm thẻ là vào trang sản phẩm */
  .rt-v2 .product-card { position: relative; }
  .rt-v2 .product-card .btn-card { position: absolute; inset: 0; z-index: 2; opacity: 0; font-size: 0; padding: 0; margin: 0; border: 0; background: transparent; }

  /* Dải vé: thẻ nhỏ lại, thấy thẻ kế bên */
  .rt-v2 #sec-tickets .tickets-grid > .product-card { flex: 0 0 72% !important; max-width: 72% !important; }
  .rt-v2 #sec-tickets .card-thumb { aspect-ratio: 16 / 10; }
  .rt-v2 #sec-tickets .card-body { padding: 12px 14px !important; }
  .rt-v2 #sec-tickets .card-title { font-size: 15px !important; }
  .rt-v2 #sec-tickets .card-text { font-size: 12.5px !important; -webkit-line-clamp: 2; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; }

  /* Đánh giá Google: thẻ hẹp hơn, chữ nhỏ, cắt 5 dòng */
  .rt-v2 #sec-review .review-card { flex: 0 0 80% !important; max-width: 80% !important; padding: 16px !important; min-height: 0 !important; }
  .rt-v2 #sec-review .review-card .card-text { font-size: 12.5px !important; line-height: 1.55 !important; margin-top: 8px !important;
    display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden; }
  .rt-v2 #sec-review .review-author { padding-top: 10px !important; margin-top: 10px !important; }
  .rt-v2 #sec-review .avatar-circle { width: 30px !important; height: 30px !important; font-size: 11px !important; }
  .rt-v2 #sec-review .cards-grid-3 { align-items: stretch; }

  /* Bài viết: dạng danh sách gọn — ảnh nhỏ bên trái, tiêu đề bên phải, bấm cả thẻ để đọc */
  .rt-v2 #sec-blog .cards-grid-3 { gap: 10px !important; }
  .rt-v2 #sec-blog .product-card { display: grid; grid-template-columns: 112px 1fr; align-items: center; border-radius: 14px; }
  .rt-v2 #sec-blog .card-thumb { width: 112px; height: 84px; aspect-ratio: auto; }
  .rt-v2 #sec-blog .card-thumb img { width: 100%; height: 100%; object-fit: cover; }
  .rt-v2 #sec-blog .card-body { padding: 8px 12px !important; }
  .rt-v2 #sec-blog .card-meta { font-size: 10px !important; margin-bottom: 2px !important; }
  .rt-v2 #sec-blog .card-title { font-size: 13.5px !important; line-height: 1.35 !important; margin: 0 !important;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
  .rt-v2 #sec-blog .card-text { display: none !important; }
  .rt-v2 #sec-blog .card-body .group-link { position: absolute; inset: 0; z-index: 2; opacity: 0; font-size: 0; }
}
RTTC;
?>
</style>
<script>window.RT_TC_D = <?php echo wp_json_encode( rooty_tc_d(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;</script>
<script id="rt-tc-phu">
<?php echo <<<'RTTC'
/* Bộ màu 11/12/2026: nút / nhãn nền vàng #fcd34d là màu sáng → chữ trắng khó đọc (nút xanh #31827b, cam #E0A100 giữ chữ trắng).
 * Chữ trắng (hoặc gần trắng) nằm trên nền vàng → đổi sang chữ tối #122226 (chị Hân chọn «giữ đúng màu, chữ nút tối»).
 * Chạy lúc tải trang, khi trang vẽ thêm nội dung (thẻ tour, khung đặt, popup…) và khi tab/nút đổi trạng thái. */
(function () {
  var SANG = [[252, 211, 77], [229, 183, 51]];
  var CAM = [[249, 115, 22], [234, 88, 12]];  // chữ màu cam → vàng #fcd34d (chị Hân 11/12/2026)
  var GIA = /\d{1,3}([.,]\d{3})+\s*(đ|₫|VND)(?![a-zà-ỹ])/i;
  function so(s) { var m = String(s).match(/[\d.]+/g); return m ? m.map(Number) : null; }
  function gan(c, ds) {
    return (ds || SANG).some(function (x) { return Math.abs(x[0] - c[0]) + Math.abs(x[1] - c[1]) + Math.abs(x[2] - c[2]) < 45; });
  }
  function nen(el) {
    for (; el && el.nodeType === 1; el = el.parentElement) {
      var cs = getComputedStyle(el), b = so(cs.backgroundColor);
      if (b && (b.length < 4 || b[3] > 0.5)) return b;
      var g = /gradient/.test(cs.backgroundImage) && cs.backgroundImage.match(/rgba?\(([^)]+)\)/);  // màu đầu của nền chuyển sắc
      if (g) return so(g[1]).slice(0, 3);
    }
    return null;
  }
  function sua(goc) {
    if (!goc.querySelectorAll) return;
    [goc].concat([].slice.call(goc.querySelectorAll('*'))).forEach(function (el) {
      if (el.closest('svg')) return;
      if (el.dataset.rtChuToi) { el.style.removeProperty('color'); delete el.dataset.rtChuToi; }  // đổi trạng thái (tab, nút) → xét lại
      var c = so(getComputedStyle(el).color);
      // Giá tiền (chị Hân 11/12/2026): hồng cam đậm #DC143C (đậm hơn #DC143C, chị Hân 11/12) — mọi chữ giá đang có màu (không tính giá gạch xám, chữ trắng trên nút)
      if (c && !el.children.length && (GIA.test(el.textContent) || el.hasAttribute('data-rt-goc') || /^Liên hệ( báo giá)?$/i.test(el.textContent.trim())) && Math.max(c[0], c[1], c[2]) - Math.min(c[0], c[1], c[2]) > 60 &&
          !/line-through/.test(getComputedStyle(el).textDecorationLine)) { el.style.setProperty('color', '#DC143C', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Chữ màu cam (không phải giá) → vàng #fcd34d
      if (c && gan(c, CAM) && el.textContent.trim()) { el.style.setProperty('color', '#fcd34d', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Tiêu đề chính H1, H2 chữ tối trên nền sáng → xanh ngọc trầm #31827b (không áp tiêu đề trong thẻ tour/vé)
      if (c && /^H[12]$/.test(el.tagName) && c[0] + c[1] + c[2] < 200 && !el.closest('article, .rt-card, [class*="card"]')) {
        var nh = nen(el);
        if (!nh || nh[0] + nh[1] + nh[2] > 690) { el.style.setProperty('color', '#31827b', 'important'); el.dataset.rtChuToi = '1'; return; }
      }
      if (!c || c[0] + c[1] + c[2] < 690) return;
      var b = nen(el);
      if (b && gan(b)) { el.style.setProperty('color', '#4a3800', 'important'); el.dataset.rtChuToi = '1'; }
    });
  }
  var cho = [], hen = 0;
  function chay() { hen = 0; var ds = cho; cho = []; ds.forEach(sua); }
  document.addEventListener('DOMContentLoaded', function () {
    sua(document.body);
    new MutationObserver(function (ms) {
      ms.forEach(function (m) {
        if (m.type === 'attributes') cho.push(m.target);
        [].forEach.call(m.addedNodes, function (n) { cho.push(n.nodeType === 1 ? n : m.target); });  // đổi chữ (tổng tiền…) → xét lại phần tử cha
      });
      if (cho.length && !hen) hen = setTimeout(chay, 300);
    }).observe(document.body, { childList: true, subtree: true, characterData: false, attributes: true, attributeFilter: ['class', 'aria-pressed', 'aria-selected'] });
  });
})();
/* Bảng xổ của mọi ô chọn (select) trên trang mới (chị Hân 12/12/2026): thay bảng xổ mặc định của trình duyệt (khung xanh,
 * chữ hệ thống) bằng bảng xổ cùng kiểu trang — bo góc, đổ bóng, dòng đang chọn có ✓ xanh. Ô chọn giữ nguyên hình dạng và giá trị;
 * chọn trong bảng = đặt giá trị cho ô + phát sự kiện change (mọi bộ lọc / tính giá chạy như cũ).
 * Chỉ áp cho chuột / bàn di (pointer: fine); điện thoại giữ bảng chọn của máy. Bàn phím: Enter / Space / Alt+↓ mở, ↑↓ chọn, Esc đóng. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var bang = null, oChon = null, dangChon = -1;

  function dong() {
    if (bang) { bang.remove(); bang = null; }
    if (oChon) { oChon.removeAttribute('data-rt-dd-mo'); oChon = null; }
  }
  function chon(s, i) {
    if (s.selectedIndex !== i) {
      s.selectedIndex = i;
      s.dispatchEvent(new Event('input', { bubbles: true }));
      s.dispatchEvent(new Event('change', { bubbles: true }));
    }
    dong();
    s.focus();
  }
  function danhDau(i) {
    if (!bang) return;
    var ds = bang.querySelectorAll('.rt-dd-o');
    ds.forEach(function (o) { o.classList.toggle('dang', +o.dataset.i === i); });
    var o = bang.querySelector('.rt-dd-o[data-i="' + i + '"]');
    if (o) o.scrollIntoView({ block: 'nearest' });
    dangChon = i;
  }
  function mo(s) {
    dong();
    oChon = s;
    s.setAttribute('data-rt-dd-mo', '1');
    var r = s.getBoundingClientRect();
    bang = document.createElement('div');
    bang.className = 'rt-dd';
    bang.setAttribute('role', 'listbox');
    var html = '', nhom = null;
    [].forEach.call(s.options, function (o, i) {
      if (o.hidden) return;
      var g = o.parentElement.tagName === 'OPTGROUP' ? o.parentElement.label : null;
      if (g !== nhom) { nhom = g; if (g) html += '<div class="rt-dd-nhom">' + g.replace(/</g, '&lt;') + '</div>'; }
      html += '<div class="rt-dd-o' + (i === s.selectedIndex ? ' on' : '') + (o.disabled ? ' tat' : '') + '" role="option" data-i="' + i + '"' +
        ' aria-selected="' + (i === s.selectedIndex) + '">' + o.textContent.replace(/</g, '&lt;') + '</div>';
    });
    bang.innerHTML = html;
    document.body.appendChild(bang);
    var cao = Math.min(bang.scrollHeight, 320), duoi = innerHeight - r.bottom - 8;
    bang.style.minWidth = Math.max(r.width, 160) + 'px';
    bang.style.maxHeight = '320px';
    bang.style.left = Math.max(8, Math.min(r.left, innerWidth - Math.max(r.width, 160) - 8)) + 'px';
    if (duoi < cao && r.top > duoi) bang.style.top = Math.max(8, r.top - cao - 6) + 'px';
    else bang.style.top = (r.bottom + 6) + 'px';
    danhDau(s.selectedIndex);
    bang.addEventListener('mousedown', function (e) { e.preventDefault(); });
    bang.addEventListener('click', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat')) chon(s, +o.dataset.i);
    });
    bang.addEventListener('mousemove', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat') && +o.dataset.i !== dangChon) danhDau(+o.dataset.i);
    });
  }

  document.addEventListener('mousedown', function (e) {
    var s = e.target.closest && e.target.closest('select');
    if (bang && !e.target.closest('.rt-dd')) { var cu = oChon; dong(); if (s && s === cu) { e.preventDefault(); return; } }
    if (!s || s.multiple || s.disabled || s.size > 1) return;
    e.preventDefault();
    s.focus();
    mo(s);
  }, true);

  document.addEventListener('keydown', function (e) {
    var s = document.activeElement;
    if (bang && oChon) {
      var ds = [].filter.call(bang.querySelectorAll('.rt-dd-o'), function (o) { return !o.classList.contains('tat'); }).map(function (o) { return +o.dataset.i; });
      var k = ds.indexOf(dangChon);
      if (e.key === 'ArrowDown') { e.preventDefault(); danhDau(ds[Math.min(ds.length - 1, k + 1)]); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); danhDau(ds[Math.max(0, k - 1)]); }
      else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chon(oChon, dangChon); }
      else if (e.key === 'Escape' || e.key === 'Tab') { dong(); }
      return;
    }
    if (s && s.tagName === 'SELECT' && !s.multiple && (e.key === 'Enter' || e.key === ' ' || (e.altKey && e.key === 'ArrowDown'))) {
      e.preventDefault();
      mo(s);
    }
  }, true);

  window.addEventListener('scroll', function (e) { if (bang && !(e.target.closest && e.target.closest('.rt-dd'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
/* Lịch chọn ngày của mọi ô ngày (input type=date) trên trang mới (chị Hân 12/12/2026): thay lịch mặc định của trình duyệt bằng lịch
 * cùng kiểu bảng xổ (chon-dep.js) — tháng tiếng Việt, tuần bắt đầu Thứ 2, ngày ngoài khoảng min/max mờ đi, ngày đang chọn nền xanh.
 * Chọn ngày = đặt giá trị yyyy-mm-dd cho ô + phát input/change (khóa ngày, tính giá… chạy như cũ). Ô vẫn gõ tay được.
 * Chỉ áp cho chuột / bàn di; điện thoại giữ lịch của máy. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var THU = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
  var lich = null, oNgay = null, thang = null;
  function iso(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function doc(v) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], m[2] - 1, +m[3]) : null; }
  function dong() {
    if (lich) { lich.remove(); lich = null; }
    if (oNgay) { oNgay.removeAttribute('data-rt-dd-mo'); oNgay = null; }
  }
  function ve() {
    var o = oNgay, chon = o.value, min = o.min, max = o.max, homNay = iso(new Date());
    var dau = new Date(thang.getFullYear(), thang.getMonth(), 1), lech = (dau.getDay() + 6) % 7;
    var so = new Date(thang.getFullYear(), thang.getMonth() + 1, 0).getDate();
    var h = '<div class="rt-lich-dau"><button type="button" data-di="-1" aria-label="Tháng trước">‹</button>' +
      '<strong>Tháng ' + (thang.getMonth() + 1) + ', ' + thang.getFullYear() + '</strong>' +
      '<button type="button" data-di="1" aria-label="Tháng sau">›</button></div><div class="rt-lich-luoi">' +
      THU.map(function (t) { return '<span class="rt-lich-thu">' + t + '</span>'; }).join('');
    for (var i = 0; i < lech; i++) h += '<span></span>';
    for (var d = 1; d <= so; d++) {
      var v = iso(new Date(thang.getFullYear(), thang.getMonth(), d));
      var tat = (min && v < min) || (max && v > max);
      h += '<button type="button" class="rt-lich-ngay' + (v === chon ? ' on' : '') + (v === homNay ? ' nay' : '') + '"' +
        (tat ? ' disabled' : '') + ' data-v="' + v + '">' + d + '</button>';
    }
    lich.innerHTML = h + '</div><div class="rt-lich-chan"><button type="button" data-v="xoa">Xóa</button>' +
      (((!min || homNay >= min) && (!max || homNay <= max)) ? '<button type="button" data-v="' + homNay + '">Hôm nay</button>' : '') + '</div>';
  }
  function mo(o) {
    dong();
    oNgay = o;
    o.setAttribute('data-rt-dd-mo', '1');
    thang = doc(o.value) || doc(o.min) || new Date();
    thang = new Date(thang.getFullYear(), thang.getMonth(), 1);
    lich = document.createElement('div');
    lich.className = 'rt-dd rt-lich';
    lich.setAttribute('role', 'dialog');
    lich.setAttribute('aria-label', 'Chọn ngày');
    document.body.appendChild(lich);
    ve();
    var r = o.getBoundingClientRect(), cao = lich.offsetHeight, rong = lich.offsetWidth;
    lich.style.left = Math.max(8, Math.min(r.left, innerWidth - rong - 8)) + 'px';
    lich.style.top = (innerHeight - r.bottom - 8 < cao && r.top > cao + 8 ? r.top - cao - 6 : r.bottom + 6) + 'px';
    lich.addEventListener('mousedown', function (e) { e.preventDefault(); });
    lich.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      if (b.dataset.di) { thang = new Date(thang.getFullYear(), thang.getMonth() + +b.dataset.di, 1); ve(); return; }
      var v = b.dataset.v === 'xoa' ? '' : b.dataset.v, oo = oNgay;
      if (oo.value !== v) {
        oo.value = v;
        oo.dispatchEvent(new Event('input', { bubbles: true }));
        oo.dispatchEvent(new Event('change', { bubbles: true }));
      }
      dong();
    });
  }
  function laNgay(t) { return t && t.tagName === 'INPUT' && t.type === 'date' && !t.disabled && !t.readOnly; }
  document.addEventListener('mousedown', function (e) {
    if (lich && !e.target.closest('.rt-lich')) { var cu = oNgay; dong(); if (e.target === cu) { e.preventDefault(); return; } }
    if (!laNgay(e.target)) return;
    e.preventDefault();  // không mở lịch của trình duyệt
    e.target.focus();
    mo(e.target);
  }, true);
  document.addEventListener('click', function (e) { if (laNgay(e.target)) e.preventDefault(); }, true);
  document.addEventListener('keydown', function (e) {
    if (lich && e.key === 'Escape') { dong(); return; }
    if (laNgay(document.activeElement) && (e.key === 'Enter' || (e.altKey && e.key === 'ArrowDown'))) { e.preventDefault(); mo(document.activeElement); }
  }, true);
  window.addEventListener('scroll', function (e) { if (lich && !(e.target.closest && e.target.closest('.rt-lich'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
RTTC;
?>
</script>
<?php echo rooty_tc_gon( <<<'RTTC'
<div class="rt-v2">


  <!-- ===================================================================== -->
  <!-- 1. HEADER CỐ ĐỊNH TRÊN CÙNG (ROOTY TRIP PHÚ QUỐC)                     -->
  <!-- ===================================================================== -->
  

  <!-- Mobile Navigation Drawer -->
  

  <!-- ===================================================================== -->
  <!-- 2. HERO BANNER SLIDER ĐIỆN ẢNH ĐA SLIDE & KHUNG VIDEO (CINEMATIC)      -->
  <!-- ===================================================================== -->
  <section id="top" class="hero-carousel" aria-label="Banner nổi bật Rooty Trip Phú Quốc">
    <!-- SLIDE 1: H1 CHUẨN SEO + NỀN VIDEO BIỂN ĐẢO & NÚT XEM VIDEO HÀNH TRÌNH -->
    <div class="hero-slide active" data-slide="0">
      <div class="hero-ambient-fallback"></div>
      <img
        src="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1800&q=85"
        alt="Biển ngọc Nam Phú Quốc – Rooty Trip"
        class="hero-media"
        onerror="this.style.display='none'"
      />
      <video class="hero-media" autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1800&q=85">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-a-beach-with-turquoise-water-42874-large.mp4" type="video/mp4" />
      </video>
      <div class="hero-overlay"></div>

      <div class="container hero-content-wrap">
        <div class="hero-content">
          <div class="hero-kicker">
            <span>⭐ TRIPADVISOR 4,9/5 · 610 ĐÁNH GIÁ</span>
            <span style="opacity:0.45;">•</span>
            <span>ĐƠN VỊ LỮ HÀNH BẢN ĐỊA PHÚ QUỐC</span>
          </div>

          <div class="hero-brand-display">ROOTY TRIP</div>
          <h1 class="hero-subtitle-bold">Du lịch Phú Quốc cùng Rooty Trip</h1>
          <p class="hero-italic-tagline">Go Deeper · Authentic Phu Quoc Journeys</p>

          <p class="hero-desc">
            Trọn bộ Tour đảo cano cao tốc, Tour trọn gói, Combo nghỉ dưỡng và Vé tham quan chính hãng Sun World &amp; Vinpearl. Tour cano 3 đảo có chụp hình và quay Flycam miễn phí.
          </p>

          <div class="hero-cta-row">
            <a href="#sec-tours" class="btn-hero-primary">
              <span>Xem tour Phú Quốc</span>
              <span>→</span>
            </a>
            <button type="button" class="btn-hero-video" onclick="openVideoModal()">
              <span class="play-circle">▶</span>
              <span>XEM VIDEO HÀNH TRÌNH</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 2: TOUR 4 ĐẢO NAM ĐẢO & HÒN THƠM – ƯU ĐÃI MÙA BIỂN NGỌC -->
    <div class="hero-slide" data-slide="1">
      <div class="hero-ambient-fallback"></div>
      <img
        src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1800&q=85"
        alt="Tour Cano 4 Đảo Nam Đảo & Hòn Thơm Phú Quốc"
        class="hero-media"
        onerror="this.style.display='none'"
      />
      <div class="hero-overlay"></div>

      <div class="container hero-content-wrap">
        <div class="hero-content">
          <div class="hero-kicker">
            <span>🚤 TOUR CANO NAM ĐẢO</span>
            <span style="opacity:0.45;">•</span>
            <span>LẶN SAN HÔ · CÁP TREO HÒN THƠM</span>
          </div>

          <div class="hero-brand-display">NAM ĐẢO 4 ĐẢO &amp; HÒN THƠM</div>
          <div class="hero-subtitle-bold">CANO CAO TỐC · LẶN SAN HÔ · CÁP TREO 3 DÂY VƯỢT BIỂN</div>
          <p class="hero-italic-tagline">Crystal Emerald Waters · Coral Reefs · Sunset Over Hon Thom</p>

          <p class="hero-desc">
            Cano đi Hòn Móng Tay, Hòn Gầm Ghì, Hòn Mây Rút, lặn ngắm san hô, rồi đi cáp treo vượt biển ra Hòn Thơm vui chơi Aquatopia và ăn buffet trên đảo.
          </p>

          <div class="hero-cta-row">
            <a href="#sec-tours" onclick="switchTourTab('day')" class="btn-hero-primary">
              <span>Khám phá Tour Đảo</span>
              <span>→</span>
            </a>
            <button type="button" class="btn-hero-video" onclick="openVideoModal()">
              <span class="play-circle">▶</span>
              <span>XEM VIDEO HÀNH TRÌNH</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 3: COMBO NGHỈ DƯỠNG & SHOW SYMPHONY OF THE SEA -->
    <div class="hero-slide" data-slide="2">
      <div class="hero-ambient-fallback"></div>
      <img
        src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1800&q=85"
        alt="Combo Nghỉ Dưỡng 5 Sao & Show Symphony of the Sea Sunset Town"
        class="hero-media"
        onerror="this.style.display='none'"
      />
      <div class="hero-overlay"></div>

      <div class="container hero-content-wrap">
        <div class="hero-content">
          <div class="hero-kicker">
            <span>🏝️ COMBO 2N1Đ · 3N2Đ · 4N3Đ</span>
            <span style="opacity:0.45;">•</span>
            <span>HỖ TRỢ VÉ MÁY BAY KHỨ HỒI</span>
          </div>

          <div class="hero-brand-display">COMBO NGHỈ DƯỠNG &amp; SHOW ĐỈNH CAO</div>
          <div class="hero-subtitle-bold">KHÁCH SẠN 4–5 SAO · SUNSET TOWN · SYMPHONY OF THE SEA</div>
          <p class="hero-italic-tagline">Bespoke Island Retreats · Kiss Bridge · Fireworks By The Sea</p>

          <p class="hero-desc">
            Combo khách sạn khu Địa Trung Hải kèm cáp treo Hòn Thơm, show Symphony of the Sea, Cầu Hôn và tour cano 3 đảo; hoặc combo Wyndham Garden, Vinpearl ở Bắc đảo.
          </p>

          <div class="hero-cta-row">
            <a href="#sec-combo" class="btn-hero-primary">
              <span>Xem gói Combo</span>
              <span>→</span>
            </a>
            <button type="button" class="btn-hero-video" onclick="openVideoModal()">
              <span class="play-circle">▶</span>
              <span>XEM VIDEO HÀNH TRÌNH</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Con dấu thương hiệu tròn xoay nhẹ ở góc dưới bên phải -->
    <div class="hero-seal-badge" aria-hidden="true">
      <svg class="seal-ring" viewBox="0 0 100 100">
        <defs>
          <path id="sealCirclePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" />
        </defs>
        <circle cx="50" cy="50" r="46" fill="rgba(18,34,38,0.55)" stroke="rgba(254,215,170,0.55)" stroke-width="1" />
        <text fill="#fed7aa" font-size="8.2" font-weight="700" letter-spacing="2.1">
          <textPath href="#sealCirclePath">• ROOTY TRIP PHU QUOC • LOCAL EXPERT </textPath>
        </text>
        <text x="50" y="54" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="14">RT</text>
      </svg>
      <div class="seal-text">
        PHU QUOC'S<br />
        LOCAL TRAVEL<br />
        COMPANY
      </div>
    </div>

    <!-- Nút điều hướng trái / phải -->
    <button type="button" class="hero-arrow prev" aria-label="Slide trước" onclick="changeHeroSlide(-1)">❮</button>
    <button type="button" class="hero-arrow next" aria-label="Slide tiếp theo" onclick="changeHeroSlide(1)">❯</button>

    <!-- Chấm chuyển slide -->
    <div class="hero-dots" role="tablist" aria-label="Chọn banner">
      <button type="button" class="hero-dot active" aria-label="Banner 1" onclick="goToHeroSlide(0)"></button>
      <button type="button" class="hero-dot" aria-label="Banner 2" onclick="goToHeroSlide(1)"></button>
      <button type="button" class="hero-dot" aria-label="Banner 3" onclick="goToHeroSlide(2)"></button>
    </div>

    <!-- Thanh tiến độ chuyển slide -->
    <div class="hero-progress-track">
      <div id="hero-progress-bar" class="hero-progress-bar"></div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 3. KHỐI CHỌN DỊCH VỤ NHANH NGAY DƯỚI BANNER (5 LỐI TẮT)               -->
  <!-- ===================================================================== -->
  <section class="quick-services-section" aria-label="Chọn dịch vụ nhanh">
    <div class="container">
      <div class="quick-services-box">
        <div class="quick-services-grid">
          <a href="/tour-phu-quoc-trong-ngay/" class="qs-card">
            <span class="qs-icon">🚤</span>
            <div>
              <span class="qs-title">Tour trong ngày</span>
              <span class="qs-sub">Cano 3–4 đảo, Rạch Vẹm</span>
            </div>
          </a>

          <a href="/combo-du-lich-phu-quoc/#tour-catalog" class="qs-card">
            <span class="qs-icon">🧳</span>
            <div>
              <span class="qs-title">Tour trọn gói</span>
              <span class="qs-sub">Lịch trình 3N2Đ · 4N3Đ</span>
            </div>
          </a>

          <a href="/combo-du-lich-phu-quoc/#combo-catalog" class="qs-card accent-card">
            <span class="qs-icon">🏝️</span>
            <div>
              <span class="qs-title">Combo</span>
              <span class="qs-sub">Phòng 4–5★ + Tour/Vé</span>
            </div>
          </a>

          <a href="/ve-tham-quan/" class="qs-card">
            <span class="qs-icon">🎟️</span>
            <div>
              <span class="qs-title">Vé tham quan</span>
              <span class="qs-sub">Hòn Thơm, VinWonders...</span>
            </div>
          </a>

          <a href="#sec-routine" class="qs-card">
            <span class="qs-icon">🏨</span>
            <div>
              <span class="qs-title">Khách sạn</span>
              <span class="qs-sub">Routine Hospitality</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 4. KHỐI TOUR NỔI BẬT (TOUR TRONG NGÀY & TOUR TRỌN GÓI)                -->
  <!-- ===================================================================== -->
  <section id="sec-tours" class="section-block">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-pill">🚤 HÀNH TRÌNH ĐƯỢC YÊU THÍCH NHẤT</span>
          <h2 class="section-title">Tour Phú Quốc Nổi Bật Chuẩn Thổ Địa</h2>
          <p class="section-desc">
            Các tour đang bán trên Rooty Trip, giá và lịch trình theo trang sản phẩm.
          </p>
        </div>

        <div class="tour-tabs" role="tablist">
          <button type="button" id="tab-btn-all" class="tour-tab-btn active" onclick="switchTourTab('all')">Tất cả (6)</button>
          <button type="button" id="tab-btn-day" class="tour-tab-btn" onclick="switchTourTab('day')">Tour trong ngày (3)</button>
          <button type="button" id="tab-btn-package" class="tour-tab-btn" onclick="switchTourTab('package')">Tour trọn gói (3)</button>
        </div>
      </div>

      <!-- NHÓM 4A: TOUR TRONG NGÀY -->
      <div id="group-day-tours" style="margin-bottom:44px;">
        <div class="group-subhead">
          <div class="group-subhead-left">
            <span class="group-bar"></span>
            <h3 style="font-size:19px;font-weight:800;">Tour trong ngày Phú Quốc</h3>
          </div>
          <a href="/tour-phu-quoc-trong-ngay/" class="group-link">Xem tất cả →</a>
        </div>

        <div class="cards-grid-3">
          <!-- Tour 1 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=900&q=80" alt="Tour Cano 4 Đảo Nam Đảo & Hòn Thơm" onerror="this.style.display='none'" />
              <span class="card-badge">Bán chạy #1 · -12%</span>
              <span class="card-time-pill">🕒 07:30 – 17:30 · Tặng SUP &amp; Flycam</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta">Hòn Móng Tay · Gầm Ghì · Mây Rút · Hòn Thơm</div>
                <h4 class="card-title">Tour Cano 4 Đảo Nam Đảo &amp; Cáp Treo Hòn Thơm 1 Ngày</h4>
                <p class="card-text">
                  Trải nghiệm cano cao tốc lặn ngắm san hô tự nhiên, cáp treo 3 dây vượt biển, vui chơi Aquatopia và buffet trưa trên đảo.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="1.450.000đ">1.450.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="1.280.000đ">1.280.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Tour Cano 4 Đảo Nam Đảo & Hòn Thơm', 'Bao gồm xe đưa đón, cano cao tốc, vé cáp treo Hòn Thơm & ăn trưa', 'Liên hệ báo giá')">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>

          <!-- Tour 2 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80" alt="Tour 3 Đảo Hòn Móng Tay – Gầm Ghì – Mây Rút" onerror="this.style.display='none'" />
              <span class="card-badge green">Chuẩn thổ địa · -13%</span>
              <span class="card-time-pill">📸 Tặng bộ ảnh máy cơ &amp; Flycam SUP</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta">Hòn Móng Tay · Hòn Gầm Ghì · Hòn Mây Rút</div>
                <a href="/tour-3-dao-3d/" style="display:block"><h4 class="card-title">Tour Cano 3 Đảo Nam Phú Quốc (Ăn Trưa Hải Sản 8 Món)</h4></a>
                <p class="card-text">
                  Khám phá 3 hòn đảo đẹp nhất quần đảo An Thới, lặn ngắm rạn san hô nông và thưởng thức bữa trưa hải sản 8 món tươi ngon.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="800.000đ">800.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="700.000đ">700.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Tour Cano 3 Đảo Hòn Móng Tay – Gầm Ghì – Mây Rút', 'Bao gồm xe đưa đón, cano, bữa trưa hải sản 8 món & Flycam SUP', '700.000đ/khách')">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>

          <!-- Tour 3 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80" alt="Tour Rạch Vẹm Sao Biển & Mũi Hàm Rồng" onerror="this.style.display='none'" />
              <span class="card-badge">Bắc Đảo · -15%</span>
              <span class="card-time-pill">⭐ Check-in Vương quốc Sao Biển</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta">Làng chài Rạch Vẹm · Mũi Hàm Rồng · Gành Dầu</div>
                <h4 class="card-title">Tour Rạch Vẹm Sao Biển &amp; Mũi Hàm Rồng Bắc Phú Quốc</h4>
                <p class="card-text">
                  Đi cano ra bãi sao biển tự nhiên Mũi Hàm Rồng, ăn trưa hải sản tươi sống trên nhà bè Rạch Vẹm và tham quan mũi Gành Dầu.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="750.000đ">750.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="640.000đ">640.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Tour Rạch Vẹm Sao Biển & Mũi Hàm Rồng', 'Xe đời mới, cano ra Mũi Hàm Rồng & bữa trưa hải sản nhà bè', '640.000đ/khách')">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>
        </div>
      </div>

      <!-- NHÓM 4B: TOUR TRỌN GÓI -->
      <div id="group-package-tours">
        <div class="group-subhead">
          <div class="group-subhead-left">
            <span class="group-bar accent"></span>
            <h3 style="font-size:19px;font-weight:800;">Tour trọn gói Phú Quốc (3N2Đ · 4N3Đ)</h3>
          </div>
          <a href="/combo-du-lich-phu-quoc/#tour-catalog" class="group-link">Xem tất cả →</a>
        </div>

        <div class="cards-grid-3">
          <!-- Package 1 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?auto=format&fit=crop&w=900&q=80" alt="Phú Quốc 3N2Đ Trọn Gói Chuẩn Thổ Địa" onerror="this.style.display='none'" />
              <span class="card-badge green">3N2Đ · Giảm 14%</span>
              <span class="card-time-pill">🏨 Khách sạn 4★ + Cano 4 Đảo</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta accent">Cano 4 Đảo · Sunset Town · Cầu Hôn</div>
                <h4 class="card-title">Phú Quốc 3N2Đ Trọn Gói Chuẩn Thổ Địa (Khách Sạn 4 Sao)</h4>
                <p class="card-text">
                  Trọn gói 2 đêm khách sạn 4 sao trung tâm, xe đón tiễn sân bay, 5 bữa ăn đặc sản và trọn ngày khám phá 4 đảo Nam Phú Quốc.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="3.490.000đ">3.490.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="2.990.000đ">2.990.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Phú Quốc 3N2Đ Trọn Gói Chuẩn Thổ Địa', '2 đêm khách sạn 4★, xe sân bay, Tour Cano 4 Đảo & 5 bữa ăn', 'Liên hệ báo giá', true)">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>

          <!-- Package 2 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80" alt="Phú Quốc 4N3Đ Nam Đảo & Grand World" onerror="this.style.display='none'" />
              <span class="card-badge">4N3Đ · Gia đình · -15%</span>
              <span class="card-time-pill">🎡 Nam Đảo + Bắc Đảo Không Ngủ</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta accent">Nam Đảo · VinWonders · Safari · Grand World</div>
                <h4 class="card-title">Phú Quốc 4N3Đ Nam Đảo &amp; Grand World Thành Phố Không Ngủ</h4>
                <p class="card-text">
                  Hành trình cân bằng giữa nghỉ dưỡng biển đảo phía Nam và vui chơi VinWonders, Safari, Grand World phía Bắc đảo ngọc.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="4.690.000đ">4.690.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="3.990.000đ">3.990.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Phú Quốc 4N3Đ Nam Đảo & Grand World', '3 đêm khách sạn 4★, Cano 4 Đảo, Grand World & 7 bữa ăn đặc sản', 'Liên hệ báo giá', true)">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>

          <!-- Package 3 -->
          <article class="product-card">
            <div class="card-thumb">
              <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=80" alt="Phú Quốc 3N2Đ Nghỉ Dưỡng 5 Sao" onerror="this.style.display='none'" />
              <span class="card-badge green">Resort 5★ · -14%</span>
              <span class="card-time-pill">🌴 Bãi Trường · Cano Riêng / Ghép</span>
            </div>
            <div class="card-body">
              <div>
                <div class="card-meta accent">Cặp đôi · Gia đình · Thiết kế linh hoạt</div>
                <h4 class="card-title">Phú Quốc 3N2Đ Nghỉ Dưỡng 5 Sao Sát Biển &amp; Tour Đảo</h4>
                <p class="card-text">
                  Tận hưởng kỳ nghỉ sang trọng tại Resort 5 sao Bãi Trường, thưởng thức buffet sáng quốc tế và hành trình khám phá Nam Đảo.
                </p>
              </div>
              <div class="card-footer">
                <div>
                  <span class="price-old"><span data-price-vnd="5.200.000đ">5.200.000đ</span></span>
                  <span class="price-now"><span data-price-vnd="4.450.000đ">4.450.000đ</span></span>
                </div>
                <button type="button" class="btn-card" onclick="openQuickModal('Phú Quốc 3N2Đ Nghỉ Dưỡng 5 Sao', '2 đêm Resort 5★ sát biển, buffet sáng, xe đón tiễn & tour đảo', 'Liên hệ báo giá', true)">
                  Đặt tour ngay
                </button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 5. KHỐI VÉ THAM QUAN CHÍNH HÃNG (6 VÉ ĐÃ DUYỆT MẪU)                   -->
  <!-- ===================================================================== -->
  <section id="sec-tickets" class="section-block section-soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-pill" style="background:#fff;">🎟️ ĐẠI LÝ CHÍNH HÃNG SUN WORLD &amp; VINPEARL</span>
          <h2 class="section-title">Vé Tham Quan Phú Quốc – Xuất QR Vào Cổng Trực Tiếp</h2>
          <p class="section-desc">
            Chọn ngày, thanh toán online và nhận mã QR qua email để quét tại cổng. Giá người lớn theo bảng giá Sun World, Vinpearl (12/2026).
          </p>
        </div>
        <a href="/ve-tham-quan/" class="group-link">
          Xem bảng giá tất cả vé →
        </a>
      </div>

      <div class="tickets-grid">
        <!-- Vé 1 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80" alt="Cáp treo Hòn Thơm Sun World" onerror="this.style.display='none'" />
            <span class="card-badge green">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Sun World Hon Thom</div>
              <h3 class="card-title">Vé Cáp Treo Hòn Thơm Sun World &amp; Công Viên Nước Aquatopia</h3>
              <p class="card-text">Bao gồm cáp treo 3 dây vượt biển 2 chiều + 20+ trò chơi công viên nước &amp; tặng vé Cầu Hôn.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="750.000đ">750.000đ</span></span>
                <span class="price-now"><span data-price-vnd="690.000đ">690.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé Cáp Treo Hòn Thơm Sun World', 'Mã QR chính hãng – Khứ hồi cáp treo + Công viên nước Aquatopia', '690.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>

        <!-- Vé 2 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80" alt="Show Symphony of the Sea" onerror="this.style.display='none'" />
            <span class="card-badge">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Sunset Town · Thị Trấn Hoàng Hôn</div>
              <h3 class="card-title">Vé Show Symphony of the Sea &amp; Pháo Hoa Nghệ Thuật</h3>
              <p class="card-text">Đại tiệc trình diễn Jetski, Flyboard ánh sáng kết hợp pháo hoa nghệ thuật rực rỡ trên mặt biển.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="600.000đ">600.000đ</span></span>
                <span class="price-now"><span data-price-vnd="520.000đ">520.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé Show Symphony of the Sea', 'Khán đài trung tâm Sunset Town – Bao gồm pháo hoa nghệ thuật trên biển', '520.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>

        <!-- Vé 3 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80" alt="VinWonders Phú Quốc" onerror="this.style.display='none'" />
            <span class="card-badge green">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta">Phú Quốc United Center</div>
              <h3 class="card-title">Vé VinWonders Phú Quốc &amp; Cung Điện Hải Vương</h3>
              <p class="card-text">Khám phá 6 phân khu chủ đề, thủy cung hình rùa lớn nhất thế giới &amp; show thực cảnh triệu đô Once.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="950.000đ">950.000đ</span></span>
                <span class="price-now"><span data-price-vnd="890.000đ">890.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé VinWonders Phú Quốc', 'Trọn gói 6 phân khu chủ đề, Cung điện Hải Vương & Show Once 19:00', '890.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>

        <!-- Vé 4 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?auto=format&fit=crop&w=800&q=80" alt="Vinpearl Safari Phú Quốc" onerror="this.style.display='none'" />
            <span class="card-badge green">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta">Công Viên Bảo Tồn Bán Hoang Dã</div>
              <h3 class="card-title">Vé Vinpearl Safari Phú Quốc (Nhốt Người Thả Thú)</h3>
              <p class="card-text">Trải nghiệm xe buýt chuyên dụng khám phá hơn 150 loài động vật quý hiếm sống trong môi trường tự nhiên.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="750.000đ">750.000đ</span></span>
                <span class="price-now"><span data-price-vnd="690.000đ">690.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé Vinpearl Safari Phú Quốc', 'Bao gồm xe buýt tham quan khu bán hoang dã & biểu diễn động vật', '690.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>

        <!-- Vé 5 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" alt="Đi bộ dưới biển Seawalker Hòn Rỏi" onerror="this.style.display='none'" />
            <span class="card-badge">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Công Viên San Hô Namaste Hòn Rỏi</div>
              <h3 class="card-title">Vé Đi Bộ Dưới Biển Seawalker Hòn Rỏi (Không Cần Biết Bơi)</h3>
              <p class="card-text">Đội mũ phi hành gia cung cấp oxy, bước đi trên cát trắng ở độ sâu 4,5m ngắm 250 loài san hô rực rỡ.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="1.250.000đ">1.250.000đ</span></span>
                <span class="price-now"><span data-price-vnd="1.050.000đ">1.050.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé Đi Bộ Dưới Biển Seawalker Hòn Rỏi', '15–20 phút đi bộ dưới đáy biển cùng thợ lặn chuyên nghiệp 1-kèm-1', '1.050.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>

        <!-- Vé 6 -->
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?auto=format&fit=crop&w=800&q=80" alt="Grand World Phú Quốc" onerror="this.style.display='none'" />
            <span class="card-badge green">QR vào cổng trực tiếp</span>
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta">Bắc Đảo Phú Quốc · Thành Phố Không Ngủ</div>
              <h3 class="card-title">Vé Grand World Phú Quốc (Tinh Hoa Việt Nam · Gondola · Teddy)</h3>
              <p class="card-text">Du ngoạn kênh đào Venice trên thuyền Gondola, bảo tàng Gấu Teddy và show thực cảnh Tinh Hoa Việt Nam.</p>
            </div>
            <div class="card-footer">
              <div>
                <span class="price-old"><span data-price-vnd="300.000đ">300.000đ</span></span>
                <span class="price-now"><span data-price-vnd="250.000đ">250.000đ</span></span>
              </div>
              <button type="button" class="btn-card warm" onclick="openQuickModal('Vé Grand World Phú Quốc', 'Tùy chọn vé Show Tinh Hoa Việt Nam / Thuyền Gondola / Bảo tàng Gấu Teddy', '250.000đ/vé')">
                Đặt vé →
              </button>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 6. KHỐI COMBO & KHÁCH SẠN (ROUTINE HOSPITALITY)                       -->
  <!-- ===================================================================== -->
  <section id="sec-combo" class="section-block">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-pill warm">🏝️ PHÒNG + TOUR / VÉ</span>
          <h2 class="section-title">Combo Nghỉ Dưỡng Phú Quốc (Phòng + Tour / Vé)</h2>
          <p class="section-desc">
            Tự do sắp xếp giờ giấc, không gò bó theo đoàn. Quý khách có thể tích chọn hỏi kèm <strong>Vé máy bay khứ hồi</strong> ngay trong bước gửi yêu cầu báo giá.
          </p>
        </div>

        <button type="button" id="btn-toggle-more-combos" class="group-link" style="padding:10px 18px;border-radius:999px;background-color:var(--brand-soft);border:1px solid var(--brand-border);" onclick="toggleMoreCombos()">
          Xem thêm combo →
        </button>
      </div>

      <div class="cards-grid-3">
        <!-- Combo 1 -->
        <div class="combo-card">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="section-pill" style="margin-bottom:0;">COMBO 3N2Đ · 4 SAO</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−22%</span>
            </div>
            <h3 class="card-title">Combo 3N2Đ Khách Sạn 4 Sao Trung Tâm + Tour Cano 4 Đảo</h3>
            <ul class="combo-list">
              <li>✓ 02 đêm phòng Deluxe 4★ kèm buffet sáng hằng ngày</li>
              <li>✓ 01 ngày Tour Cano 4 Đảo (ăn trưa 8 món + Flycam SUP)</li>
              <li>✓ Xe đón tiễn sân bay Phú Quốc 2 chiều miễn phí</li>
            </ul>
          </div>
          <div class="card-footer">
            <div>
              <span class="price-old"><span data-price-vnd="2.650.000đ">2.650.000đ</span></span>
              <span class="price-now"><span data-price-vnd="2.090.000đ">2.090.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 3N2Đ Khách Sạn 4★ + Tour Cano 4 Đảo', '2 đêm phòng 4★, Tour Cano 4 Đảo & xe đón tiễn sân bay', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>

        <!-- Combo 2 (Featured) -->
        <div class="combo-card featured">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="card-badge" style="position:static;">BÁN CHẠY NHẤT · 3N2Đ</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−25%</span>
            </div>
            <h3 class="card-title">Combo 3N2Đ Sunset Town + Cáp Treo Hòn Thơm &amp; Show Pháo Hoa</h3>
            <ul class="combo-list">
              <li>✓ 02 đêm khách sạn view biển Thị Trấn Hoàng Hôn</li>
              <li>✓ Vé Cáp treo Hòn Thơm + Công viên nước Aquatopia</li>
              <li>✓ Tặng vé tham quan Cầu Hôn (Kiss Bridge) hoàng hôn</li>
            </ul>
          </div>
          <div class="card-footer" style="border-top-color:var(--brand-cream-border);">
            <div>
              <span class="price-old"><span data-price-vnd="2.990.000đ">2.990.000đ</span></span>
              <span class="price-now"><span data-price-vnd="2.250.000đ">2.250.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 3N2Đ Sunset Town + Cáp Treo Hòn Thơm', '2 đêm KS view biển Sunset Town + Vé Hòn Thơm + Cầu Hôn', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>

        <!-- Combo 3 -->
        <div class="combo-card">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="section-pill" style="margin-bottom:0;">COMBO 3N2Đ · RESORT 5★</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−24%</span>
            </div>
            <h3 class="card-title">Combo 3N2Đ Resort 5 Sao Bãi Trường + VinWonders &amp; Safari</h3>
            <ul class="combo-list">
              <li>✓ 02 đêm Resort 5★ sát biển Bãi Trường (hồ bơi vô cực)</li>
              <li>✓ Combo vé vui chơi VinWonders + Vinpearl Safari</li>
              <li>✓ Xe đưa đón sân bay riêng theo giờ hạ cánh</li>
            </ul>
          </div>
          <div class="card-footer">
            <div>
              <span class="price-old"><span data-price-vnd="4.350.000đ">4.350.000đ</span></span>
              <span class="price-now"><span data-price-vnd="3.290.000đ">3.290.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 3N2Đ Resort 5★ Bãi Trường + VinWonders & Safari', '2 đêm Resort 5★ + Vé VinWonders & Safari + Xe sân bay', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>

        <!-- Combo 4 (Mở rộng khi bấm Xem thêm combo) -->
        <div class="combo-card extra-combo-item hidden">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="section-pill" style="margin-bottom:0;">COMBO 3N2Đ · BẮC ĐẢO</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−21%</span>
            </div>
            <h3 class="card-title">Combo 3N2Đ Sol by Meliá + Tour Rạch Vẹm Sao Biển</h3>
            <ul class="combo-list">
              <li>✓ 02 đêm nghỉ dưỡng Sol by Meliá Phu Quoc kèm buffet sáng</li>
              <li>✓ 01 ngày Tour Rạch Vẹm – Mũi Hàm Rồng săn sao biển</li>
              <li>✓ Xe đón tiễn sân bay &amp; tặng bộ ảnh check-in bãi biển</li>
            </ul>
          </div>
          <div class="card-footer">
            <div>
              <span class="price-old"><span data-price-vnd="3.680.000đ">3.680.000đ</span></span>
              <span class="price-now"><span data-price-vnd="2.890.000đ">2.890.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 3N2Đ Sol by Meliá + Tour Rạch Vẹm Sao Biển', '2 đêm Sol by Meliá + Tour Rạch Vẹm Mũi Hàm Rồng + Xe sân bay', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>

        <!-- Combo 5 (Mở rộng khi bấm Xem thêm combo) -->
        <div class="combo-card extra-combo-item hidden">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="section-pill warm" style="margin-bottom:0;">COMBO 4N3Đ · LUXURY 5★</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−23%</span>
            </div>
            <h3 class="card-title">Combo 4N3Đ JW Marriott Emerald Bay + Du Thuyền Hoàng Hôn</h3>
            <ul class="combo-list">
              <li>✓ 03 đêm phòng Emerald Bay View tại JW Marriott Bãi Khem</li>
              <li>✓ Trải nghiệm du thuyền ngắm hoàng hôn &amp; câu mực đêm</li>
              <li>✓ Xe riêng đưa đón sân bay &amp; đặc quyền lounge cao cấp</li>
            </ul>
          </div>
          <div class="card-footer">
            <div>
              <span class="price-old"><span data-price-vnd="9.800.000đ">9.800.000đ</span></span>
              <span class="price-now"><span data-price-vnd="7.550.000đ">7.550.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 4N3Đ JW Marriott Emerald Bay + Du Thuyền Hoàng Hôn', '3 đêm JW Marriott Bãi Khem + Du thuyền hoàng hôn + Xe riêng', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>

        <!-- Combo 6 (Mở rộng khi bấm Xem thêm combo) -->
        <div class="combo-card extra-combo-item hidden">
          <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
              <span class="section-pill" style="margin-bottom:0;">COMBO 3N2Đ · GIA ĐÌNH</span>
              <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:12px;color:var(--brand-accent);">−20%</span>
            </div>
            <h3 class="card-title">Combo 3N2Đ Khách Sạn Dương Đông + Vé VinWonders &amp; Safari</h3>
            <ul class="combo-list">
              <li>✓ 02 đêm khách sạn 3★+ trung tâm Dương Đông gần chợ đêm</li>
              <li>✓ Vé vui chơi trọn ngày VinWonders &amp; Vinpearl Safari</li>
              <li>✓ Xe đưa đón sân bay 2 chiều &amp; hỗ trợ lịch trình tự túc</li>
            </ul>
          </div>
          <div class="card-footer">
            <div>
              <span class="price-old"><span data-price-vnd="2.450.000đ">2.450.000đ</span></span>
              <span class="price-now"><span data-price-vnd="1.950.000đ">1.950.000đ</span> <span class="price-unit">/khách</span></span>
            </div>
            <button type="button" class="btn-card" onclick="openQuickModal('Combo 3N2Đ Khách Sạn Dương Đông + Vé VinWonders & Safari', '2 đêm KS trung tâm Dương Đông + Vé VinWonders & Safari + Xe sân bay', 'Liên hệ báo giá', true)">
              Hỏi Combo
            </button>
          </div>
        </div>
      </div>

      <!-- Khối nổi bật riêng: Routine Hospitality Phú Quốc -->
      <div id="sec-routine" class="routine-banner">
        <div class="routine-left">
          <div class="routine-icon">🏨</div>
          <div>
            <span style="font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:11px;text-transform:uppercase;letter-spacing:0.05em;color:var(--brand-primary);display:block;margin-bottom:4px;">
              HỆ THỐNG LƯU TRÚ ĐỐI TÁC · ROUTINE HOSPITALITY
            </span>
            <h3 style="font-size:18px;font-weight:800;color:var(--ink-title);">
              Chỉ cần đặt phòng? Khám phá hệ thống Routine Hospitality Phú Quốc
            </h3>
            <p style="font-size:13px;color:var(--ink-body);margin-top:4px;">
              Đặt phòng tại chuỗi khách sạn boutique, resort &amp; villa do <strong>Routine Hospitality</strong> quản lý.
            </p>
          </div>
        </div>
        <a href="https://routinehospitality.com" target="_blank" rel="noopener noreferrer" class="btn-card" style="padding:13px 22px;font-size:13px;">
          Đặt phòng Routine Hospitality →
        </a>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 7. KHỐI TOUR ĐOÀN & TOUR RIÊNG                                        -->
  <!-- ===================================================================== -->
  <section id="sec-group" class="group-tour-section">
    <div class="container">
      <div class="group-tour-box">
        <div class="group-tour-media">
          <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1000&q=80" alt="Đoàn khách doanh nghiệp Team Building Phú Quốc Rooty Trip" onerror="this.style.display='none'" />
          <div class="group-tour-caption">
            <strong style="color:#fed7aa;display:block;">Tour đoàn doanh nghiệp &amp; gia đình</strong>
            <span style="color:#E2E8F0;font-size:11px;">Tổ chức MICE, Team Building bãi biển &amp; Gala Dinner trọn gói tại Phú Quốc</span>
          </div>
        </div>

        <div class="group-tour-body">
          <span class="section-pill warm" style="align-self:flex-start;margin-bottom:0;">🤝 MICE · TEAM BUILDING · GALA DINNER</span>
          <h2 class="section-title" style="color:#FFFFFF;">Tour Đoàn &amp; Tour Riêng Thiết Kế Riêng Tại Phú Quốc</h2>
          <p style="font-size:14px;color:rgba(238,246,245,0.88);line-height:1.6;">
            Dành cho đoàn công ty, nhóm gia đình hoặc đoàn hội nghị. Rooty Trip trực tiếp điều hành xe riêng, cano riêng, kịch bản Team Building bãi biển, âm thanh ánh sáng Gala Dinner và xuất hóa đơn VAT đầy đủ.
          </p>

          <div class="group-perks">
            <div class="perk-item"><span class="perk-check">✓</span><span>Cano riêng &amp; xe công ty đời 2025</span></div>
            <div class="perk-item"><span class="perk-check">✓</span><span>MC Team Building &amp; Gala Dinner trọn gói</span></div>
            <div class="perk-item"><span class="perk-check">✓</span><span>Chụp ảnh &amp; quay Flycam đoàn (tuỳ chọn)</span></div>
            <div class="perk-item"><span class="perk-check">✓</span><span>Thiết kế lịch trình &amp; báo giá theo đoàn</span></div>
          </div>

          <div style="display:flex;flex-wrap:wrap;gap:12px;padding-top:6px;">
            <a href="/tour-doan-phu-quoc/#bao-gia" class="btn-hero-primary">
              Nhận báo giá Tour đoàn Phú Quốc →
            </a>
            <a href="tel:0886068886" class="btn-hero-video" style="padding:12px 18px;">
              📞 Gọi phòng MICE: 0886 068 886
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 8. KHỐI REVIEW KHÁCH HÀNG THỰC TẾ (GIỮ NGUYÊN 3 THẺ ĐÁNH GIÁ)         -->
  <!-- ===================================================================== -->
  <section id="sec-review" class="section-block section-cream">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-pill warm" style="background:#FFFFFF;">📰 BÁO CHÍ VIẾT VỀ ROOTY TRIP</span>
          <h2 class="section-title">Rooty Trip Trên Báo Chí</h2>
        </div>
        <button type="button" class="group-link" style="padding:10px 18px;border-radius:999px;background:#FFFFFF;border:1px solid var(--brand-cream-border);color:var(--brand-accent);" onclick="openQuickModal('Hồ Sơ Năng Lực & Đánh Giá Khách Hàng Rooty Trip', 'Tổng hợp hơn 2.400+ đánh giá 5 sao trên Google Maps, Tripadvisor & hồ sơ tổ chức sự kiện MICE tại Phú Quốc', 'Xem hồ sơ')">
          Xem thêm đánh giá &amp; hồ sơ năng lực →
        </button>
      </div>

      <div class="cards-grid-3">
        <!-- Review 1 -->
        <article class="review-card">
          <div>
            <div class="review-top">
              <span style="color:#fcd34d;font-weight:800;font-size:13px;">★★★★★ <strong style="color:var(--ink-title);">5.0</strong></span>
              <span class="source-pill">Google Maps 5.0</span>
            </div>
            <p class="card-text" style="margin-top:12px;font-size:13.5px;">
              “Gia đình mình đi Tour Cano 4 Đảo của Rooty Trip rất ưng ý. Bạn hướng dẫn viên bản địa nhiệt tình, hỗ trợ bế bé nhỏ lên xuống cano an toàn, chụp ảnh SUP và quay Flycam đẹp xuất sắc mà không thu thêm phí.”
            </p>
          </div>
          <div class="review-author">
            <div class="avatar-circle">MT</div>
            <div>
              <strong style="display:block;font-size:13.5px;color:var(--ink-title);">Chị Minh Thư (TP. Hồ Chí Minh)</strong>
              <span style="font-size:11.5px;color:var(--ink-muted);">Đã đi Tour Cano 4 Đảo Nam Đảo</span>
            </div>
          </div>
        </article>

        <!-- Review 2 -->
        <article class="review-card">
          <div>
            <div class="review-top">
              <span style="color:#fcd34d;font-weight:800;font-size:13px;">★★★★★ <strong style="color:var(--ink-title);">5.0</strong></span>
              <span class="source-pill" style="background:var(--brand-soft);color:var(--brand-primary);">Tripadvisor 5.0</span>
            </div>
            <p class="card-text" style="margin-top:12px;font-size:13.5px;">
              “Đặt Combo 3N2Đ Sunset Town kèm vé Cáp treo Hòn Thơm qua Rooty Trip tiết kiệm hơn tự đặt trên app gần 600k/người. Mã QR vào cổng quét 1 giây là qua, lịch trình tư vấn chuẩn khung giờ nắng đẹp.”
            </p>
          </div>
          <div class="review-author">
            <div class="avatar-circle" style="background:var(--brand-accent);">HA</div>
            <div>
              <strong style="display:block;font-size:13.5px;color:var(--ink-title);">Anh Hoàng Anh (Hà Nội)</strong>
              <span style="font-size:11.5px;color:var(--ink-muted);">Đã đặt Combo 3N2Đ &amp; Vé Hòn Thơm</span>
            </div>
          </div>
        </article>

        <!-- Review 3 -->
        <article class="review-card">
          <div>
            <div class="review-top">
              <span style="color:#fcd34d;font-weight:800;font-size:13px;">★★★★★ <strong style="color:var(--ink-title);">5.0</strong></span>
              <span class="source-pill" style="background:#EFF6FF;color:#122226;">Facebook Review</span>
            </div>
            <p class="card-text" style="margin-top:12px;font-size:13.5px;">
              “Công ty mình 65 người tổ chức Team Building và Gala Dinner bãi biển tại Phú Quốc do Rooty Trip lo trọn gói. Cano riêng chạy êm, đồ ăn hải sản tươi rói, hợp đồng và hóa đơn VAT nhanh gọn.”
            </p>
          </div>
          <div class="review-author">
            <div class="avatar-circle">QL</div>
            <div>
              <strong style="display:block;font-size:13.5px;color:var(--ink-title);">Chị Quỳnh Lan – HR Manager</strong>
              <span style="font-size:11.5px;color:var(--ink-muted);">Đoàn doanh nghiệp 65 khách</span>
            </div>
          </div>
        </article>
      </div>

      <!-- Khung Báo chí & Đối tác chiến lược (đặt ngay dưới phần bình luận, khóa chặt trong khung) -->
      <div class="logos-strip-box">
        <div class="logo-row">
          <div class="logo-row-label">📰 BÁO CHÍ:</div>
          <div class="marquee-viewport">
            <div id="press-marquee-track" class="marquee-track scroll-left"></div>
          </div>
        </div>

        <div style="height:1px;background-color:var(--brand-cream-border);width:100%;"></div>

        <div class="logo-row">
          <div class="logo-row-label">🤝 ĐỐI TÁC:</div>
          <div class="marquee-viewport">
            <div id="partner-marquee-track" class="marquee-track scroll-right"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 9A. KHỐI CẨM NANG DU LỊCH PHÚ QUỐC ("CÙNG ĐỌC" - 3 BÀI HỮU ÍCH)       -->
  <!-- ===================================================================== -->
  <section id="sec-blog" class="section-block">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-pill">📖 CÙNG ĐỌC</span>
          <h2 class="section-title">Kinh Nghiệm Đi Phú Quốc Mới Nhất</h2>
        </div>
        <a href="/cung-doc/" class="group-link">
          Xem tất cả bài viết →
        </a>
      </div>

      <div class="cards-grid-3">
        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=800&q=80" alt="Thời điểm đẹp nhất đi Phú Quốc" onerror="this.style.display='none'" />
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Cẩm nang mùa biển · 4 phút đọc</div>
              <h3 class="card-title">Thời Điểm Đẹp Nhất Đi Phú Quốc: Mùa Biển Ngọc Tháng Mấy Sóng Êm Nhất?</h3>
              <p class="card-text">Phân tích thời tiết Nam Đảo &amp; Bắc Đảo theo từng tháng trong năm để bạn chọn đúng khung giờ nắng vàng biển trong vắt.</p>
            </div>
            <button type="button" class="group-link" style="text-align:left;" onclick="openQuickModal('Thời điểm đẹp nhất đi Phú Quốc', 'Từ tháng 11 đến tháng 4 hằng năm là mùa khô tại Phú Quốc: biển êm, nước xanh ngọc bích và nắng đẹp nhất để đi tour đảo.', 'Bài viết Cùng đọc')">
              Đọc chi tiết →
            </button>
          </div>
        </article>

        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80" alt="Kinh nghiệm chọn Tour Cano 3 Đảo & 4 Đảo" onerror="this.style.display='none'" />
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Kinh nghiệm đi đảo · 5 phút đọc</div>
              <h3 class="card-title">Kinh Nghiệm Chọn Tour Cano 3 Đảo &amp; 4 Đảo: Nên Đi Hòn Nào Đẹp Nhất?</h3>
              <p class="card-text">So sánh chi tiết lịch trình Tour 3 Đảo và Tour 4 Đảo kèm Cáp treo Hòn Thơm, bí quyết chuẩn bị đồ chụp SUP &amp; Flycam.</p>
            </div>
            <button type="button" class="group-link" style="text-align:left;" onclick="openQuickModal('Kinh nghiệm chọn Tour Cano 3 Đảo & 4 Đảo', 'Nếu thích lặn san hô và chụp SUP thư thái nên chọn Tour 3 Đảo; nếu muốn đi thêm Cáp treo & công viên nước hãy chọn Tour 4 Đảo Hòn Thơm.', 'Bài viết Cùng đọc')">
              Đọc chi tiết →
            </button>
          </div>
        </article>

        <article class="product-card">
          <div class="card-thumb ticket-ratio">
            <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?auto=format&fit=crop&w=800&q=80" alt="Gợi ý lịch trình 3N2Đ tiết kiệm cho gia đình" onerror="this.style.display='none'" />
          </div>
          <div class="card-body">
            <div>
              <div class="card-meta accent">Lịch trình gợi ý · 6 phút đọc</div>
              <h3 class="card-title">Gợi Ý Lịch Trình 3N2Đ Tiết Kiệm Cho Gia Đình Có Trẻ Nhỏ &amp; Người Lớn Tuổi</h3>
              <p class="card-text">Sắp xếp tuyến điểm khoa học theo trục Bắc – Trung – Nam Đảo giúp cả nhà vui chơi trọn vẹn mà không bị mệt.</p>
            </div>
            <button type="button" class="group-link" style="text-align:left;" onclick="openQuickModal('Gợi ý lịch trình Phú Quốc 3N2Đ cho gia đình', 'Ngày 1: Trung tâm & Sunset Town · Ngày 2: Cano 4 Đảo ăn trưa trên đảo · Ngày 3: Vinpearl Safari & mua đặc sản.', 'Bài viết Cùng đọc')">
              Đọc chi tiết →
            </button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- 9B. FOOTER ĐẦY ĐỦ THÔNG TIN PHÁP LÝ & LIÊN HỆ ROOTY TRIP PHÚ QUỐC     -->
  <!-- ===================================================================== -->
  

  <!-- ===================================================================== -->
  <!-- 10A. VIDEO LIGHTBOX MODAL (CHÈN LINK YOUTUBE HOẶC MP4 PHÁT NGAY)      -->
  <!-- ===================================================================== -->
  <div id="video-modal" class="modal-overlay" onclick="closeVideoModal()">
    <div class="video-modal-box" onclick="event.stopPropagation()">
      <div class="video-modal-header">
        <div style="display:flex;align-items:center;gap:10px;">
          <span style="padding:4px 10px;border-radius:8px;background:var(--brand-accent);font-family:'Be Vietnam Pro',sans-serif;font-weight:800;font-size:11px;">VIDEO HÀNH TRÌNH</span>
          <strong style="font-family:'Be Vietnam Pro',sans-serif;font-size:14px;">Khám Phá Biển Đảo Phú Quốc Cùng Rooty Trip</strong>
        </div>
        <button type="button" onclick="closeVideoModal()" style="width:34px;height:34px;border-radius:10px;background:rgba(255,255,255,0.14);color:#fff;font-weight:800;">✕</button>
      </div>

      <div id="video-stage" class="video-stage">
        <video id="modal-mp4-player" controls playsinline poster="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1400&q=85">
          <source id="modal-mp4-source" src="https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-a-beach-with-turquoise-water-42874-large.mp4" type="video/mp4" />
        </video>
        <iframe id="modal-yt-player" class="hidden" src="" title="Video Rooty Trip Phú Quốc" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>

      <div class="video-custom-bar">
        <input type="text" id="custom-video-url" class="video-url-input" placeholder="Dán link video YouTube (youtube.com/watch?v=...) hoặc file .mp4 của Rooty Trip tại đây..." />
        <button type="button" class="btn-hero-primary" style="padding:10px 18px;font-size:12.5px;border-radius:12px;" onclick="loadCustomVideo()">
          ▶ Phát video này
        </button>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 10B. MODAL ĐẶT DỊCH VỤ & BÁO GIÁ NHANH (ĐẦY ĐỦ TÍNH NĂNG)             -->
  <!-- ===================================================================== -->
  <div id="quick-modal" class="modal-overlay" onclick="closeQuickModal()">
    <div class="booking-modal-box" onclick="event.stopPropagation()">
      <div class="booking-modal-head">
        <div>
          <span id="qm-price" class="card-badge" style="position:static;display:inline-block;margin-bottom:6px;">Liên hệ báo giá</span>
          <h3 id="qm-title" style="font-size:17px;font-weight:800;color:#FFFFFF;line-height:1.3;">Đặt dịch vụ Rooty Trip Phú Quốc</h3>
          <p id="qm-desc" style="font-size:12px;color:rgba(238,246,245,0.88);margin-top:4px;">Rooty Trip gọi hoặc nhắn Zalo để tư vấn, báo giá.</p>
        </div>
        <button type="button" onclick="closeQuickModal()" style="width:32px;height:32px;border-radius:10px;background:rgba(255,255,255,0.16);color:#fff;font-weight:800;flex-shrink:0;">✕</button>
      </div>

      <form id="qm-form" class="booking-form" onsubmit="submitQuickForm(event)">
        <div>
          <label class="field-label" for="qm-date">Ngày khởi hành dự kiến *</label>
          <input type="date" id="qm-date" class="field-input" required />
        </div>

        <div class="form-grid-2">
          <div>
            <label class="field-label" for="qm-adults">Người lớn (≥1m4) *</label>
            <input type="number" id="qm-adults" class="field-input" min="1" value="2" required />
          </div>
          <div>
            <label class="field-label" for="qm-children">Trẻ em (1m–1m39)</label>
            <input type="number" id="qm-children" class="field-input" min="0" value="0" />
          </div>
        </div>

        <div class="form-grid-2">
          <div>
            <label class="field-label" for="qm-name">Họ và tên quý khách *</label>
            <input type="text" id="qm-name" class="field-input" placeholder="Nguyễn Văn A" required />
          </div>
          <div>
            <label class="field-label" for="qm-phone">Số điện thoại / Zalo *</label>
            <input type="tel" id="qm-phone" class="field-input" placeholder="0909 123 456" required />
          </div>
        </div>

        <label id="qm-flight-wrap" class="flight-checkbox-box">
          <input type="checkbox" id="qm-flight" style="width:17px;height:17px;accent-color:var(--brand-accent);" />
          <span>✈️ Hỏi kèm báo giá Vé máy bay khứ hồi đi Phú Quốc</span>
        </label>

        <button type="submit" class="btn-hero-primary" style="width:100%;justify-content:center;border-radius:14px;">
          Gửi yêu cầu giữ chỗ / Nhận báo giá →
        </button>
      </form>

      <div id="qm-success" class="hidden" style="padding:26px 22px;text-align:center;">
        <div style="width:48px;height:48px;border-radius:50%;background:var(--brand-soft);color:var(--brand-primary);font-weight:800;font-size:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">✓</div>
        <h4 style="font-size:17px;font-weight:800;color:var(--ink-title);margin-bottom:8px;">Đã tiếp nhận yêu cầu thành công!</h4>
        <p id="qm-success-msg" style="font-size:13px;color:var(--ink-body);line-height:1.6;margin-bottom:16px;"></p>
        <button type="button" class="btn-card" style="width:100%;padding:12px;" onclick="closeQuickModal()">
          Đóng cửa sổ
        </button>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- 11. JAVASCRIPT THUẦN ĐỘC LẬP (CAROUSEL + VIDEO + MODAL + TABS)        -->
  <!-- ===================================================================== -->
  

</div>
RTTC
); // ảnh mẫu → ảnh thật / bỏ ảnh mẫu (chị Hân 31/12/2026)
?>
<div class="rt-tg-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_TC_CF7 . '"]' ); ?></div>
<script id="rt-tc-js">
<?php echo <<<'RTTC'
window.RootyLocale = window.RootyLocale || { currency: 'VND', setCurrency: function () {},
  label: function () { return 'VND (₫)'; },
  money: function (v) { return Math.round(v).toLocaleString('vi-VN') + '₫'; },
  priceText: function (t) { return t; } };

    // 0. DỮ LIỆU HÌNH LOGO SVG SẮC NÉT CHO BÁO CHÍ & ĐỐI TÁC (CHẠY GỌN TRONG KHUNG)
    var PRESS_LOGOS = [
      {
        name: 'VnExpress',
        svg: '<svg viewBox="0 0 150 38"><rect x="4" y="7" width="24" height="24" rx="6" fill="#ea580c"/><text x="16" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">V</text><text x="35" y="24" fill="#ea580c" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5">VnExpress</text></svg>'
      },
      {
        name: 'Báo Thanh Niên',
        svg: '<svg viewBox="0 0 150 38"><circle cx="16" cy="19" r="12" fill="#005BAA"/><path d="M11 21 L16 12 L21 21 Z" fill="#fcd34d"/><text x="34" y="24" fill="#005BAA" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13.5" letter-spacing="0.4">THANH NIÊN</text></svg>'
      },
      {
        name: 'Báo Tuổi Trẻ',
        svg: '<svg viewBox="0 0 150 38"><rect x="4" y="7" width="24" height="24" rx="12" fill="#D71920"/><text x="16" y="23" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">TT</text><text x="35" y="24" fill="#D71920" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5" letter-spacing="0.5">TUỔI TRẺ</text></svg>'
      },
      {
        name: 'Dân Trí',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="8" width="22" height="22" rx="5" fill="#0F6B3E"/><path d="M12 19 L16 23 L23 14" stroke="#FFFFFF" stroke-width="2.5" fill="none" stroke-linecap="round"/><text x="36" y="24" fill="#0F6B3E" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5" letter-spacing="0.6">DÂN TRÍ</text></svg>'
      },
      {
        name: 'Kênh 14',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="7" width="26" height="24" rx="6" fill="#F37021"/><text x="19" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">14</text><text x="39" y="24" fill="#1E293B" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5">Kênh<tspan fill="#F37021">14</tspan></text></svg>'
      },
      {
        name: 'VietnamNet',
        svg: '<svg viewBox="0 0 150 38"><circle cx="16" cy="19" r="11" fill="none" stroke="#ea580c" stroke-width="2.4"/><circle cx="16" cy="19" r="4.5" fill="#ea580c"/><text x="34" y="24" fill="#ea580c" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5">VietnamNet</text></svg>'
      },
      {
        name: 'Báo Đầu Tư',
        svg: '<svg viewBox="0 0 150 38"><rect x="5" y="8" width="22" height="22" rx="4" fill="#122226"/><path d="M10 24 L15 17 L18 20 L23 13" stroke="#fcd34d" stroke-width="2.2" fill="none"/><text x="34" y="24" fill="#122226" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">BÁO ĐẦU TƯ</text></svg>'
      },
      {
        name: 'CafeF',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="7" width="24" height="24" rx="6" fill="#266862"/><text x="18" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">CF</text><text x="38" y="24" fill="#266862" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="16">Cafe<tspan fill="#f97316">F</tspan></text></svg>'
      },
      {
        name: 'Báo Lao Động',
        svg: '<svg viewBox="0 0 150 38"><polygon points="16,7 27,28 5,28" fill="#f97316"/><text x="34" y="24" fill="#f97316" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">LAO ĐỘNG</text></svg>'
      }
    ];

    var PARTNER_LOGOS = [
      {
        name: 'Sun World Hòn Thơm',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="10" fill="#f97316"/><circle cx="17" cy="19" r="13" fill="none" stroke="#f97316" stroke-width="1.5" stroke-dasharray="3 2"/><text x="36" y="17" fill="#0F172A" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">SUN WORLD</text><text x="36" y="29" fill="#f97316" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">HÒN THƠM NATURE PARK</text></svg>'
      },
      {
        name: 'Vinpearl & VinWonders',
        svg: '<svg viewBox="0 0 160 38"><polygon points="17,8 27,27 7,27" fill="#122226"/><polygon points="17,14 23,27 11,27" fill="#fcd34d"/><text x="34" y="17" fill="#122226" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">VINPEARL</text><text x="34" y="29" fill="#31827b" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">VINWONDERS &amp; SAFARI</text></svg>'
      },
      {
        name: 'Routine Hospitality',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="7" width="24" height="24" rx="7" fill="#31827b"/><text x="17" y="24" text-anchor="middle" fill="#fed7aa" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">RH</text><text x="35" y="17" fill="#31827b" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">ROUTINE</text><text x="35" y="29" fill="#64748B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">HOSPITALITY PHÚ QUỐC</text></svg>'
      },
      {
        name: 'Vietnam Airlines',
        svg: '<svg viewBox="0 0 160 38"><ellipse cx="17" cy="19" rx="11" ry="7" fill="#122226"/><path d="M11 20 Q17 12 23 20" stroke="#fcd34d" stroke-width="2.2" fill="none"/><text x="34" y="17" fill="#122226" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">VIETNAM AIRLINES</text><text x="34" y="29" fill="#e5b733" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">GOLDEN LOTUS PARTNER</text></svg>'
      },
      {
        name: 'Vietjet Air',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="8" width="24" height="22" rx="6" fill="#f97316"/><path d="M10 15 L17 24 L24 14" stroke="#fcd34d" stroke-width="2.6" fill="none" stroke-linecap="round"/><text x="36" y="23" fill="#f97316" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5">Vietjet<tspan fill="#e5b733">Air</tspan></text></svg>'
      },
      {
        name: 'Bamboo Airways',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="10" fill="#266862"/><path d="M14 25 L14 13 M20 25 L20 13" stroke="#31827b" stroke-width="2.4" stroke-linecap="round"/><text x="34" y="17" fill="#266862" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">BAMBOO AIRWAYS</text><text x="34" y="29" fill="#122226" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">AVIATION PARTNER</text></svg>'
      },
      {
        name: 'JW Marriott Phu Quoc',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="11" fill="#1E293B"/><text x="17" y="23" text-anchor="middle" fill="#fed7aa" font-family="Cormorant Garamond,serif" font-weight="700" font-size="12">JW</text><text x="34" y="17" fill="#0F172A" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">JW MARRIOTT</text><text x="34" y="29" fill="#31827b" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">EMERALD BAY RESORT</text></svg>'
      },
      {
        name: 'InterContinental Phu Quoc',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="7" width="24" height="24" rx="12" fill="#266862"/><text x="17" y="23" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">IC</text><text x="35" y="17" fill="#266862" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="10.5">INTERCONTINENTAL</text><text x="35" y="29" fill="#64748B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">LONG BEACH RESORT</text></svg>'
      }
    ];

    function renderLogoMarquees() {
      var pressTrack = document.getElementById('press-marquee-track');
      var partnerTrack = document.getElementById('partner-marquee-track');

      if (pressTrack) {
        var pressItems = PRESS_LOGOS.map(function(item) {
          return '<div class="logo-img-card" title="' + item.name + '">' + item.svg + '</div>';
        }).join('');
        var pressClone = PRESS_LOGOS.map(function(item) {
          return '<div class="logo-img-card" aria-hidden="true">' + item.svg + '</div>';
        }).join('');
        pressTrack.innerHTML = pressItems + pressClone;
      }

      if (partnerTrack) {
        var partnerItems = PARTNER_LOGOS.map(function(item) {
          return '<div class="logo-img-card partner" title="' + item.name + '">' + item.svg + '</div>';
        }).join('');
        var partnerClone = PARTNER_LOGOS.map(function(item) {
          return '<div class="logo-img-card partner" aria-hidden="true">' + item.svg + '</div>';
        }).join('');
        partnerTrack.innerHTML = partnerItems + partnerClone;
      }
    }

    // MỞ RỘNG / THU GỌN THÊM GÓI COMBO NGHỈ DƯỠNG
    var isCombosExpanded = false;
    function toggleMoreCombos() {
      isCombosExpanded = !isCombosExpanded;
      var extras = document.querySelectorAll('.extra-combo-item');
      var btn = document.getElementById('btn-toggle-more-combos');

      for (var i = 0; i < extras.length; i++) {
        if (isCombosExpanded) extras[i].classList.remove('hidden');
        else extras[i].classList.add('hidden');
      }

      if (btn) {
        btn.textContent = isCombosExpanded ? 'Thu gọn combo ↑' : 'Xem thêm combo →';
      }
    }

    // 1. MULTI-BANNER HERO CAROUSEL (TỰ ĐỘNG CHUYỂN 6S/SLIDE + THANH TIẾN ĐỘ)
    var currentHeroIdx = 0;
    var heroSlides = document.querySelectorAll('.hero-slide');
    var heroDots = document.querySelectorAll('.hero-dot');
    var progressBar = document.getElementById('hero-progress-bar');
    var SLIDE_DURATION = 6000;
    var slideStartTime = Date.now();
    var slideAnimFrame = null;

    function renderHeroSlide(index) {
      var total = heroSlides.length;
      currentHeroIdx = (index + total) % total;

      for (var i = 0; i < total; i++) {
        if (i === currentHeroIdx) {
          heroSlides[i].classList.add('active');
          if (heroDots[i]) heroDots[i].classList.add('active');
        } else {
          heroSlides[i].classList.remove('active');
          if (heroDots[i]) heroDots[i].classList.remove('active');
        }
      }
      slideStartTime = Date.now();
    }

    function changeHeroSlide(delta) {
      renderHeroSlide(currentHeroIdx + delta);
    }

    function goToHeroSlide(index) {
      renderHeroSlide(index);
    }

    function tickHeroProgress() {
      var videoModalOpen = document.getElementById('video-modal').classList.contains('open');
      if (!videoModalOpen) {
        var elapsed = Date.now() - slideStartTime;
        var pct = Math.min(100, (elapsed / SLIDE_DURATION) * 100);
        if (progressBar) progressBar.style.width = pct + '%';
        if (elapsed >= SLIDE_DURATION) {
          renderHeroSlide(currentHeroIdx + 1);
        }
      }
      slideAnimFrame = requestAnimationFrame(tickHeroProgress);
    }

    // 2. VIDEO LIGHTBOX MODAL (HỖ TRỢ YOUTUBE & MP4 TRỰC TIẾP)
    var DEFAULT_MP4 = 'https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-a-beach-with-turquoise-water-42874-large.mp4';

    function openVideoModal() {
      var modal = document.getElementById('video-modal');
      var mp4Player = document.getElementById('modal-mp4-player');
      var ytPlayer = document.getElementById('modal-yt-player');
      modal.classList.add('open');

      if (!ytPlayer.classList.contains('hidden') && ytPlayer.src) {
        return;
      }
      mp4Player.classList.remove('hidden');
      ytPlayer.classList.add('hidden');
      mp4Player.play().catch(function() {});
    }

    function closeVideoModal() {
      var modal = document.getElementById('video-modal');
      var mp4Player = document.getElementById('modal-mp4-player');
      var ytPlayer = document.getElementById('modal-yt-player');
      modal.classList.remove('open');
      mp4Player.pause();
      if (!ytPlayer.classList.contains('hidden')) {
        var currentSrc = ytPlayer.src;
        ytPlayer.src = '';
        ytPlayer.src = currentSrc.replace('autoplay=1', 'autoplay=0');
      }
      slideStartTime = Date.now();
    }

    function extractYouTubeId(url) {
      var regExp = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
      var match = url.match(regExp);
      return match ? match[1] : null;
    }

    function loadCustomVideo() {
      var input = document.getElementById('custom-video-url');
      var rawUrl = (input.value || '').trim();
      var mp4Player = document.getElementById('modal-mp4-player');
      var mp4Source = document.getElementById('modal-mp4-source');
      var ytPlayer = document.getElementById('modal-yt-player');

      if (!rawUrl) {
        ytPlayer.classList.add('hidden');
        ytPlayer.src = '';
        mp4Player.classList.remove('hidden');
        mp4Source.src = DEFAULT_MP4;
        mp4Player.load();
        mp4Player.play().catch(function() {});
        return;
      }

      var ytId = extractYouTubeId(rawUrl);
      if (ytId) {
        mp4Player.pause();
        mp4Player.classList.add('hidden');
        ytPlayer.classList.remove('hidden');
        ytPlayer.src = 'https://www.youtube.com/embed/' + ytId + '?autoplay=1&rel=0';
      } else {
        ytPlayer.classList.add('hidden');
        ytPlayer.src = '';
        mp4Player.classList.remove('hidden');
        mp4Source.src = rawUrl;
        mp4Player.load();
        mp4Player.play().catch(function() {});
      }
    }

    // 3. HEADER MOBILE DRAWER & NGÔN NGỮ
    function toggleMobileDrawer(open) {
      var drawer = document.getElementById('mobile-drawer');
      if (!drawer) return;
      if (open) drawer.classList.add('open');
      else drawer.classList.remove('open');
    }

    // 4. TAB CHUYỂN TOUR TRONG NGÀY / TOUR TRỌN GÓI / TẤT CẢ
    function switchTourTab(mode) {
      var dayEl = document.getElementById('group-day-tours');
      var pkgEl = document.getElementById('group-package-tours');
      ['all', 'day', 'package'].forEach(function(m) {
        var btn = document.getElementById('tab-btn-' + m);
        if (!btn) return;
        if (m === mode) btn.classList.add('active');
        else btn.classList.remove('active');
      });

      if (mode === 'all') {
        dayEl.classList.remove('hidden');
        pkgEl.classList.remove('hidden');
      } else if (mode === 'day') {
        dayEl.classList.remove('hidden');
        pkgEl.classList.add('hidden');
      } else {
        dayEl.classList.add('hidden');
        pkgEl.classList.remove('hidden');
      }
    }

    // 5. MODAL ĐẶT DỊCH VỤ & BÁO GIÁ NHANH
    function openQuickModal(title, desc, priceTag, showFlightOption) {
      document.getElementById('qm-title').textContent = title;
      document.getElementById('qm-desc').textContent = desc;
      const price = document.getElementById('qm-price');
      price.dataset.priceVnd = priceTag;
      price.textContent = window.RootyLocale.priceText(priceTag);

      var dateInput = document.getElementById('qm-date');
      if (dateInput && !dateInput.value) {
        var tomorrow = new Date(Date.now() + 86400000).toISOString().split('T')[0];
        dateInput.min = tomorrow;
        dateInput.value = tomorrow;
      }

      var flightWrap = document.getElementById('qm-flight-wrap');
      var flightCheck = document.getElementById('qm-flight');
      if (flightCheck) flightCheck.checked = false;
      if (flightWrap) {
        if (showFlightOption) flightWrap.classList.remove('hidden');
        else flightWrap.classList.add('hidden');
      }

      document.getElementById('qm-form').classList.remove('hidden');
      document.getElementById('qm-success').classList.add('hidden');
      document.getElementById('quick-modal').classList.add('open');
    }

    function closeQuickModal() {
      document.getElementById('quick-modal').classList.remove('open');
    }

    function submitQuickForm(e) {
      e.preventDefault();
      var title = document.getElementById('qm-title').textContent;
      var name = document.getElementById('qm-name').value.trim();
      var phone = document.getElementById('qm-phone').value.trim();
      var adults = document.getElementById('qm-adults').value;
      var children = parseInt(document.getElementById('qm-children').value || '0', 10);
      var dateVal = document.getElementById('qm-date').value;
      var needFlight = document.getElementById('qm-flight').checked;

      var paxText = adults + ' người lớn' + (children > 0 ? ', ' + children + ' trẻ em' : '');
      var flightText = needFlight ? ' (kèm tư vấn Vé máy bay khứ hồi)' : '';

      document.getElementById('qm-success-msg').innerHTML =
        'Cảm ơn <strong>' + name + '</strong>! Điều hành Rooty Trip Phú Quốc đã tiếp nhận yêu cầu <strong>' + title + '</strong> (' + paxText + ', ngày đi ' + dateVal + flightText + ') và sẽ liên hệ qua Zalo <strong>' + phone + '</strong> ngay trong 5 phút.';

      document.getElementById('qm-form').classList.add('hidden');
      document.getElementById('qm-success').classList.remove('hidden');
    }

    // Khởi chạy Carousel & phím tắt ESC
    window.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeVideoModal();
        closeQuickModal();
        toggleMobileDrawer(false);
      }
    });

    renderLogoMarquees();
    slideAnimFrame = requestAnimationFrame(tickHeroProgress);
  
/* Rooty · Trang chủ mới — thay dữ liệu demo bằng dữ liệu thật (chị Hân 09/12/2026: «em chốt đi», không bịa).
 * Dữ liệu: lay_trang_chu.py → trang-chu.json (build_local.py chèn vào chỗ đánh dấu DATA):
 * tour trong ngày / trọn gói / combo (tên, giá, ảnh, link như trang chủ rootytrip.com), vé (giao diện vé mới),
 * bài báo + logo báo, logo đối tác, bài Cùng đọc. Thẻ sản phẩm dẫn tới trang sản phẩm thật (đặt & thanh toán ở đó).
 * Gỡ: lời khen có tên tự đặt, giá gạch / % giảm tự đặt, ảnh Unsplash, video stock.
 */
(function () {
  var D = window.RT_TC_D || {};
  D.day = D.day || [];
  D.blog = D.blog || [];
  D.partners = D.partners || [];
  D.press_logos = D.press_logos || [];
  D.tickets = D.tickets || [];
  D.combo = D.combo || [];
  D.package = D.package || [];
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  function vnd(n) { return n ? n.toLocaleString('vi-VN') + 'đ' : 'Liên hệ'; }
  function $(s) { return document.querySelector(s); }

  function giaHtml(p, donVi) {
    if (p.ngung) return '<div><span class="price-now"><span style="color:#b42318">Ngưng bán</span></span></div>';
    return '<div>' + (p.old && p.old > p.price ? '<span class="price-old"><span>' + vnd(p.old) + '</span></span>' : '') +
      '<span class="price-now"><span>' + vnd(p.price) + '</span>' + (donVi ? ' <span class="price-unit">' + donVi + '</span>' : '') + '</span></div>';
  }

  /* Tour: ngày → nhãn giờ tour; gói/combo → mục đầu là nhãn góc (Best Seller, CT7, HOT…).
     Ảnh tour trên web là ảnh vuông / dọc có chữ in sẵn → khung vuông, hiện trọn ảnh (không cắt), nền mờ cùng ảnh lấp chỗ trống */
  function theTour(p, loai) {
    var nhan = loai === 'day' ? '' : (p.items[0] || '');
    var ds = loai === 'day' ? p.items : p.items.slice(1);
    return '<article class="product-card"><div class="card-thumb rt-tron"><img class="rt-nen" src="' + esc(p.img) + '" alt="" aria-hidden="true" loading="lazy" />' +
      '<img class="rt-anh" src="' + esc(p.img) + '" alt="' + esc(p.name) + '" loading="lazy" />' +
      (nhan ? '<span class="card-badge">' + esc(nhan) + '</span>' : '') +
      (p.time ? '<span class="card-time-pill">🕒 ' + esc(p.time.replace('-', ' – ')) + '</span>' : '') + '</div>' +
      '<div class="card-body"><div><div class="card-meta">' + esc(ds.slice(0, 3).join(' · ')) + '</div>' +
      '<h4 class="card-title"><a href="' + esc(p.url) + '" style="color:inherit;text-decoration:none">' + esc(p.name) + '</a></h4>' + // tiêu đề bấm được (chị Hân 31/12/2026)
      (ds.length > 3 ? '<p class="card-text">' + esc(ds.slice(3).join(' · ')) + '</p>' : '') + '</div>' +
      '<div class="card-footer">' + giaHtml(p, '/khách') +
      '<a class="btn-card" href="' + esc(p.url) + '">' + (loai === 'combo' ? 'Xem combo' : 'Xem tour') + '</a></div></div></article>';
  }

  function theVe(v) {
    return '<article class="product-card"><div class="card-thumb ticket-ratio"><img src="' + esc(v.img) + '" alt="' + esc(v.name) + '" loading="lazy" />' +
      '<span class="card-badge green">' + esc((v.region || '').replace('📍 ', '')) + '</span></div>' +
      '<div class="card-body"><div><div class="card-meta accent">' + esc(v.cat) + '</div><h3 class="card-title"><a href="' + esc(v.url) + '" style="color:inherit;text-decoration:none">' + esc(v.name) + '</a></h3>' +
      '<p class="card-text">' + esc(v.perk) + '</p></div><div class="card-footer"><div><span style="display:block;font-size:11px;color:#64748b;">Chỉ từ</span>' +
      '<span class="price-now"><span' + (v.ngung ? ' style="color:#b42318">Ngưng bán' : '>' + vnd(v.price)) + '</span>' + (v.ngung ? '' : ' <span class="price-unit">/vé</span>') + '</span></div><a class="btn-card warm" href="' + esc(v.url) + '">Đặt vé →</a></div></div></article>';
  }

  function luoi(sel, html) { var el = $(sel); if (el) el.innerHTML = html; }

  luoi('#group-day-tours .cards-grid-3', D.day.map(function (p) { return theTour(p, 'day'); }).join(''));
  luoi('#group-package-tours .cards-grid-3', D.package.map(function (p) { return theTour(p, 'package'); }).join(''));
  var TB = D.tab || {};
  var nut = { 'tab-btn-all': 'Tất cả (' + (D.day.length + D.package.length) + ')', 'tab-btn-day': (TB.day || 'Tour trong ngày') + ' (' + D.day.length + ')', 'tab-btn-package': (TB.package || 'Tour trọn gói') + ' (' + D.package.length + ')' };
  Object.keys(nut).forEach(function (id) { var b = document.getElementById(id); if (b) b.textContent = nut[id]; });

  luoi('#sec-tickets .tickets-grid', D.tickets.map(theVe).join(''));

  var combo = document.querySelectorAll('#sec-combo .cards-grid-3');
  if (combo[0]) combo[0].innerHTML = D.combo.map(function (p) { return theTour(p, 'combo'); }).join('');
  for (var i = 1; i < combo.length; i++) combo[i].remove();
  document.querySelectorAll('#sec-combo .extra-combo-item').forEach(function (e) { e.remove(); });
  var tg = document.getElementById('btn-toggle-more-combos');
  if (tg) { var a = document.createElement('a'); a.href = 'https://rootytrip.com/combo-du-lich-phu-quoc/'; a.className = tg.className; a.setAttribute('style', tg.getAttribute('style')); a.textContent = 'Xem tất cả combo →'; tg.replaceWith(a); }

  /* Đánh giá: 3 bài thật trên Google Maps (nguyên văn, có tên như trên Google), đúng thẻ review-card của mẫu */
  var G = D.google;
  var rv = $('#sec-review .cards-grid-3');
  if (rv && G) rv.innerHTML = G.reviews.map(function (r) {
    var tat = r.name.split(/\s+/).map(function (w) { return w[0]; }).join('').slice(-2).toUpperCase();
    return '<article class="review-card"><div><div class="review-top">' +
      '<span style="color:#fcd34d;font-weight:800;font-size:13px;">' + '★'.repeat(r.stars) + ' <strong style="color:var(--ink-title);">' + r.stars + '.0</strong></span>' +
      '<span class="source-pill">Google Maps</span></div>' +
      '<p class="card-text" style="margin-top:12px;font-size:13.5px;">“' + esc(r.text) + '”</p></div>' +
      '<div class="review-author"><div class="avatar-circle">' + esc(tat) + '</div><div>' +
      '<strong style="display:block;font-size:13.5px;color:var(--ink-title);">' + esc(r.name) + '</strong>' +
      '<span style="font-size:11.5px;color:var(--ink-muted);">' + esc((r.tour ? r.tour + ' · ' : '') + 'Google Maps, ' + r.time) + '</span></div></div></article>';
  }).join('');
  /* Khung đánh giá kéo ngang (chị Hân 11/12/2026): kéo chuột / vuốt / bấm mũi tên để xem thêm */
  if (rv && G && G.reviews.length > 3) {
    rv.classList.add('rt-rv-keo');
    var dk = document.createElement('div');
    dk.className = 'rt-rv-nut';
    dk.innerHTML = '<button type="button" aria-label="Đánh giá trước">‹</button><button type="button" aria-label="Đánh giá tiếp">›</button>';
    rv.after(dk);
    var buoc = function () { var c = rv.querySelector('.review-card'); return c ? c.offsetWidth + 20 : 320; };
    dk.children[0].onclick = function () { rv.scrollBy({ left: -buoc(), behavior: 'smooth' }); };
    dk.children[1].onclick = function () { rv.scrollBy({ left: buoc(), behavior: 'smooth' }); };
    var keo = null;
    rv.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') return; keo = { x: e.clientX, l: rv.scrollLeft }; rv.classList.add('dang-keo'); });
    window.addEventListener('pointermove', function (e) { if (keo) rv.scrollLeft = keo.l - (e.clientX - keo.x); });
    window.addEventListener('pointerup', function () { if (keo) { rv.classList.remove('dang-keo'); keo = null; } });
  }
  if (G) {
    var pill = $('#sec-review .section-pill'), tit = $('#sec-review .section-title');
    if (pill) pill.textContent = '⭐ ĐÁNH GIÁ TRÊN GOOGLE MAPS';
    if (tit) tit.textContent = 'Khách Hàng Nói Gì Về Rooty Trip';
    var nutRv = $('#sec-review .section-head button');
    if (nutRv) {
      var ta = document.createElement('a');
      ta.href = G.url; ta.target = '_blank'; ta.rel = 'noopener'; ta.className = nutRv.className; ta.setAttribute('style', nutRv.getAttribute('style'));
      ta.textContent = 'Google Maps ' + G.diem + '/5 · ' + G.so_danh_gia + ' đánh giá →'; nutRv.replaceWith(ta);
    }
  }
  function logo(ds, cls) {
    var one = ds.map(function (l) { return '<div class="logo-img-card ' + cls + '" title="' + esc(l.alt) + '"><img src="' + esc(l.img) + '" alt="' + esc(l.alt) + '" style="max-height:34px;max-width:120px;object-fit:contain;" /></div>'; }).join('');
    return one + one.replace(/class="logo-img-card/g, 'aria-hidden="true" class="logo-img-card');
  }
  window.renderLogoMarquees = function () {
    luoi('#press-marquee-track', logo(D.press_logos, ''));
    luoi('#partner-marquee-track', logo(D.partners, 'partner'));
  };
  renderLogoMarquees();

  /* Cùng đọc: 3 bài thật */
  luoi('#sec-blog .cards-grid-3', D.blog.slice(0, 3).map(function (b) {
    return '<article class="product-card"><div class="card-thumb ticket-ratio"><img src="' + esc(b.img) + '" alt="' + esc(b.title) + '" loading="lazy" /></div>' +
      '<div class="card-body"><div><div class="card-meta accent">Cùng đọc</div><h3 class="card-title"><a href="' + esc(b.url) + '" style="color:inherit;text-decoration:none">' + esc(b.title) + '</a></h3>' +
      '<p class="card-text">' + esc(b.desc.slice(0, 160)) + (b.desc.length > 160 ? '…' : '') + '</p></div>' +
      '<a class="group-link" style="text-align:left;" href="' + esc(b.url) + '">Đọc chi tiết →</a></div></article>';
  }).join(''));

  /* ===== Bố cục giữ ĐÚNG mẫu demo (chị Hân 09/12/2026: «phải theo mẫu chị gửi, không dựng sai mẫu»):
     chỉ thay dữ liệu trong các khối có sẵn của mẫu, không thêm khối mới ===== */

  /* Banner: giữ kiểu mẫu (ảnh nền + chữ đè + nút), ảnh nền đổi sang ảnh chụp thật của Rooty (bộ ảnh trang vé 12/2026,
     không chữ in đè): Hòn Thơm · san hô Nam Đảo · Symphony of the Sea; bỏ video stock */
  var anhHero = [D.tickets[0] && D.tickets[0].img, D.tickets[5] && D.tickets[5].img, D.tickets[3] && D.tickets[3].img];
  var HR = D.hero || [];
  document.querySelectorAll('.hero-slide').forEach(function (s, i) {
    s.querySelectorAll('video').forEach(function (v) { v.remove(); });
    var r = HR[i] || {}, im = s.querySelector('img.hero-media'), anh = r.img || anhHero[i];
    if (im && anh) { im.src = anh; im.style.display = ''; }
    var dat = function (sel, v) { var e = s.querySelector(sel); if (e && v) e.textContent = v; };
    if (r.nhan) { var k = s.querySelector('.hero-kicker'); if (k) k.innerHTML = '<span>' + esc(r.nhan) + '</span>'; }
    dat(i ? '.hero-brand-display' : 'div.hero-brand-display', r.tieu_de);
    if (i) dat('.hero-subtitle-bold', r.phu_de);
    dat('.hero-italic-tagline', r.nghieng);
    dat('.hero-desc', r.mo_ta);
    var nt = s.querySelector('.btn-hero-primary');
    if (nt && r.nut) { var c = nt.querySelector('span'); if (c) c.textContent = r.nut; }
    if (nt && r.link) { nt.setAttribute('href', r.link); nt.removeAttribute('onclick'); }
  });

  /* Tiêu đề khối tour theo trang chủ web (chỉ đổi chữ, giữ khối) */
  var tt = $('#sec-tours .section-title'), tm = $('#sec-tours .section-desc');
  if (tt && D.tieu_de && D.tieu_de.title) tt.textContent = D.tieu_de.title;
  if (tm && D.tieu_de && D.tieu_de.desc) tm.textContent = D.tieu_de.desc;
})();


(function () {
  var g = document.querySelector('.rt-v2 .quick-services-grid');
  if (!g) return;
  var dung = false, huong = 1, t;
  ['touchstart', 'pointerdown', 'wheel', 'mouseenter'].forEach(function (e) {
    g.addEventListener(e, function () { dung = true; clearTimeout(t); t = setTimeout(function () { dung = false; }, 6000); }, { passive: true });
  });
  setInterval(function () {
    if (dung || window.innerWidth >= 960 || g.scrollWidth <= g.clientWidth + 4 || document.hidden) return;
    var c = g.querySelector('.qs-card'), buoc = c ? c.offsetWidth + 10 : 180, max = g.scrollWidth - g.clientWidth;
    if (g.scrollLeft >= max - 4) huong = -1; else if (g.scrollLeft <= 4) huong = 1;
    g.scrollBy({ left: huong * buoc, behavior: 'smooth' });
  }, 2500);
})();

(function () {
  var cf = document.querySelector('.rt-tg-cf7 form.wpcf7-form');
  var key = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var $ = function (id) { return document.getElementById(id); };
  var loi = function (t) {
    var p = $('qm-loi'), f = $('qm-form');
    if (!p && f) { p = document.createElement('p'); p.id = 'qm-loi'; p.style.cssText = 'color:#b42318;font-size:13px;font-weight:600;margin:0'; f.querySelector('button[type="submit"]').before(p); }
    if (p) { p.textContent = t; p.hidden = !t; }
  };
  window.submitQuickForm = function (e) {
    e.preventDefault();
    var ten = $('qm-name').value.trim(), sdt = $('qm-phone').value.trim();
    if (!ten || sdt.replace(/\D/g, '').length < 9) { loi('Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
    if (!cf) { loi('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var tieu = $('qm-title').textContent.trim(), nl = $('qm-adults').value, te = parseInt($('qm-children').value || '0', 10);
    var ngay = $('qm-date').value, bay = $('qm-flight') && $('qm-flight').checked;
    var dat = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    dat('ho-ten', ten); dat('dien-thoai', sdt);
    dat('noi-dung', ['[Trang chủ] Tư vấn – ' + tieu, 'Ngày đi dự kiến: ' + (ngay || 'chưa chọn'), 'Số khách: ' + nl + ' người lớn' + (te > 0 ? ', ' + te + ' trẻ em' : ''),
      bay ? 'Hỏi kèm vé máy bay khứ hồi' : '', 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
    var nut = $('qm-form').querySelector('button[type="submit"]');
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(''); nut.disabled = true;
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut.disabled = false;
        if (ev.type === 'wpcf7mailsent') {
          $('qm-success-msg').innerHTML = 'Cảm ơn <strong>' + ten.replace(/[&<>"']/g, '') + '</strong>! Rooty Trip đã nhận yêu cầu <strong>' + tieu.replace(/[&<>"']/g, '') +
            '</strong>. Yêu cầu chưa phải xác nhận đặt chỗ — Rooty Trip sẽ gọi hoặc nhắn Zalo số <strong>' + sdt.replace(/[&<>"']/g, '') + '</strong> để tư vấn và báo giá.';
          $('qm-form').classList.add('hidden'); $('qm-success').classList.remove('hidden');
          return;
        }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        var o = document.querySelector('#quick-modal .rt-ts');
        if (window.turnstile && o) try { turnstile.reset(o); } catch (x) {}
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !key || !window.turnstile) { di(); return; }
    var o = document.querySelector('#quick-modal .rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts'; nut.before(o);
      turnstile.render(o, { sitekey: key, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  };
})();
/* Điện thoại — thanh mục dính ở trang chi tiết Tour trọn gói / Combo (như Tour trong ngày, chị Hân 29/12/2026); đánh dấu trang có thanh đặt dưới đáy để nâng nút chat. */
(function () {
  var TEN = [[/hạng gói/i, 'Hạng gói'], [/thời lượng|nhận phòng/i, 'Ngày & đêm'], [/bảng giá|khởi hành/i, 'Giá & ngày'], [/vé máy bay|tàu cao tốc|phà/i, 'Vé đi lại'], [/khách sạn|lưu trú/i, 'Khách sạn'], [/điểm nhấn|nổi bật/i, 'Điểm nhấn'],
    [/lịch trình/i, 'Lịch trình'], [/bao gồm/i, 'Bao gồm'], [/chính sách|lưu ý|quy định|điều khoản/i, 'Chính sách'], [/câu hỏi/i, 'Hỏi đáp']];
  var cao = function () {
    var h = document.querySelector('header.header, header');
    var p = h ? getComputedStyle(h).position : '';
    return h && (p === 'sticky' || p === 'fixed') ? h.offsetHeight : 0;
  };
  var lam = function () {
    var mb = document.getElementById('mobileStickyBar');
    document.documentElement.classList.toggle('rt-co-mbar', !!(mb && mb.offsetParent));
    if (window.innerWidth > 767) return;
    var trang = [].filter.call(document.querySelectorAll('#page-tour-detail, #page-combo-detail'), function (t) { return t.offsetParent; })[0];
    if (!trang || trang.querySelector('.rt-mnav')) return;
    var muc = [];
    [].forEach.call(trang.querySelectorAll('section h2'), function (h, i) {
      if (!h.offsetParent) return;
      var m = TEN.filter(function (x) { return x[0].test(h.textContent); })[0];
      if (!m || muc.some(function (x) { return x.t === m[1]; })) return;
      var s = h.closest('section');
      if (!s.id) s.id = 'rt-muc-' + i;
      muc.push({ t: m[1], s: s });
    });
    if (muc.length < 3) return;
    var hd = cao();
    document.documentElement.style.setProperty('--rt-hdr', hd + 'px');
    var nav = document.createElement('nav');
    nav.className = 'rt-mnav';
    nav.setAttribute('aria-label', 'Mục trong trang');
    nav.innerHTML = muc.map(function (x) { return '<a href="#' + x.s.id + '">' + x.t + '</a>'; }).join('');
    muc.forEach(function (x) { x.s.style.scrollMarginTop = (hd + 60) + 'px'; });
    // đặt ở đầu cột nội dung (trước mục đầu tiên cùng cột với «Vé đi lại» / mục đầu)
    var dau = (muc.filter(function (x) { return x.t === 'Vé đi lại'; })[0] || muc[0]).s;
    var cot = dau.parentElement, truoc = [].filter.call(cot.children, function (c) { return c.tagName === 'SECTION'; })[0] || dau;
    truoc.before(nav);
    var a = [].slice.call(nav.querySelectorAll('a'));
    var danh = function () {
      var y = hd + 70, on = 0;
      muc.forEach(function (x, i) { if (x.s.getBoundingClientRect().top <= y) on = i; });
      a.forEach(function (l, i) {
        if (l.classList.contains('on') !== (i === on)) {
          l.classList.toggle('on', i === on);
          if (i === on) nav.scrollTo({ left: l.offsetLeft - 12, behavior: 'smooth' });
        }
      });
    };
    window.addEventListener('scroll', danh, { passive: true });
    danh();
  };
  document.addEventListener('DOMContentLoaded', function () { lam(); setTimeout(lam, 1500); });
  window.addEventListener('resize', function () { lam(); });
})();
/* Trang chủ — điện thoại (chị Hân 30/12/2026): dải vé tự chạy qua lại (mỗi 3 giây trượt 1 thẻ, tới cuối thì chạy ngược về).
 * Khách chạm / kéo dải vé thì dừng, 6 giây sau chạy tiếp. Máy tính giữ nguyên. */
(function () {
  if (!matchMedia('(max-width: 767px)').matches) return;
  var dai = document.querySelector('.rt-v2 #sec-tickets .tickets-grid');
  if (!dai || dai.children.length < 2) return;
  var chieu = 1, nghiDen = 0;
  var buoc = function () {
    var the = dai.children[0];
    return the.getBoundingClientRect().width + (parseFloat(getComputedStyle(dai).columnGap) || 12);
  };
  var dung = function () { nghiDen = Date.now() + 6000; };
  ['touchstart', 'pointerdown', 'wheel'].forEach(function (ev) { dai.addEventListener(ev, dung, { passive: true }); });
  setInterval(function () {
    if (Date.now() < nghiDen || document.hidden) return;
    var r = dai.getBoundingClientRect();
    if (r.bottom < 0 || r.top > innerHeight) return; // chỉ chạy khi đang thấy dải vé
    var cuoi = dai.scrollWidth - dai.clientWidth - 2;
    if (chieu > 0 && dai.scrollLeft >= cuoi) chieu = -1;
    else if (chieu < 0 && dai.scrollLeft <= 2) chieu = 1;
    dai.scrollBy({ left: chieu * buoc(), behavior: 'smooth' });
  }, 3000);
})();
RTTC;
?>
</script>
	<?php
	get_footer();
	exit;
} );
