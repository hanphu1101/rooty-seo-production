<?php
/* ===================================================================================================
 * Rooty · «Tour Phú Quốc trọn gói» giao diện mới — snippet riêng (không dùng chung snippet tour trong ngày / vé / combo / tour đoàn / dịch vụ).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/tour-phu-quoc-tron-goi/, theo mẫu rootyphuquoc.netlify.app/tour-phu-quoc-tron-goi/).
 *   Header / footer là của theme (get_header / get_footer); bỏ thanh 4 tab, danh mục combo, chi tiết combo của mẫu (combo có trang riêng).
 * - Trang danh sách: page 2496 /tour-phu-quoc-tron-goi/ — chỉ phần «Danh mục tour»; bấm thẻ tour mở trang sản phẩm thật.
 * - Trang chi tiết: 9 sản phẩm tour trọn gói (so slug, danh sách ở rooty_tg_slugs) — phần «Chi tiết tour» của mẫu với đúng tour đó.
 * - URL / title / canonical / schema giữ của Rank Math (snippet không chèn schema).
 * - Dữ liệu: bản local (tron-goi.json, giá CT7–CT10 theo wiki 03.2) làm mặc định; tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_TG_SP).
 * - Đặt tour = gửi yêu cầu qua Contact Form 7 #83196 (form ẩn, cùng hộp thư + Turnstile), chưa phải xác nhận — Rooty gọi / Zalo báo giá.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_tg_bat) ở page 2496 và ở từng sản phẩm. Chưa bật: người có quyền sửa xem thử ?giao_dien=moi (noindex).
 *   ?giao_dien=cu: giao diện cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_TG_TRANG' ) ) {
	define( 'ROOTY_TG_TRANG', 2496 );
}
if ( ! defined( 'ROOTY_TG_CF7' ) ) {
	define( 'ROOTY_TG_CF7', 83196 );
}

/** Slug 9 sản phẩm tour trọn gói (D.tron_goi.tours của bản local). */
function rooty_tg_slugs() {
	return array( /*SLUGS*/ );
}

/** Sản phẩm đang xem có thuộc danh sách tour trọn gói không. */
function rooty_tg_la_tour( $id ) {
	return in_array( (string) get_post_field( 'post_name', $id ), rooty_tg_slugs(), true );
}

/** false = giao diện cũ · 'bat' = đã bật cho khách · 'xem' = người có quyền sửa xem thử (?giao_dien=moi). */
function rooty_tg_che_do( $id ) {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_tg_bat', $id ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_post', $id ) ) ? 'xem' : false;
}

/** Tên, giá, link, ảnh (đại diện + thư viện, cỡ large) của các sản phẩm tour trọn gói đang bán → ghi đè dữ liệu bản local theo slug. */
function rooty_tg_sp() {
	$out = array();
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $out;
	}
	foreach ( rooty_tg_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p || 'publish' !== $p->post_status ) {
			continue;
		}
		$sp = wc_get_product( $p->ID );
		if ( ! $sp ) {
			continue;
		}
		$anh = array();
		foreach ( array_merge( array( $sp->get_image_id() ), (array) $sp->get_gallery_image_ids() ) as $a ) {
			$u = $a ? wp_get_attachment_image_url( $a, 'large' ) : '';
			if ( $u ) {
				$anh[] = $u;
			}
		}
		$gia          = (float) $sp->get_price();
		$out[ $slug ] = array(
			'name'  => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'price' => $gia > 0 ? (int) round( $gia ) : 0,
			'url'   => get_permalink( $p ),
			'imgs'  => array_values( array_unique( $anh ) ),
			'lt'    => function_exists( 'get_field' ) ? (string) get_field( 'rt_tg_lich_trinh', $p->ID ) : '',
		);
	}
	return $out;
}

/* ---------- Công tắc trong trang quản trị ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_ds',
		'title'    => 'Rooty · Tour trọn gói (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TG_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttg_bat', 'name' => 'rt_tg_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Tắt: khách thấy trang cũ. Xem thử giao diện mới (người có quyền sửa): thêm ?giao_dien=moi vào link trang. Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_sp',
		'title'    => 'Rooty · Tour trọn gói (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttg_sp_bat', 'name' => 'rt_tg_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Trang chi tiết tour theo mẫu mới. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link sản phẩm. Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
} );

/* Ô «Lịch trình (giao diện mới)» từng tour trọn gói (chị Hân 28/12/2026): trống = lịch trình tự đọc từ trang sản phẩm. */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rttg_lt',
		'title'    => 'Rooty · Lịch trình tour trọn gói (giao diện mới)',
		'position' => 'normal',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rttg_lt', 'name' => 'rt_tg_lich_trinh', 'label' => 'Lịch trình (trống = tự lấy từ mô tả sản phẩm)', 'type' => 'textarea', 'rows' => 18, 'new_lines' => '',
				'instructions' => "Mỗi dòng một phần:
## Ngày 1 | Tiêu đề ngày | Bữa ăn (vd Ăn trưa · Ăn tối)
@ 08:30 – 11:30 · Tiêu đề mốc (giờ hoặc Buổi sáng / Buổi trưa / Buổi chiều / Buổi tối)
### Tiêu đề phụ (vd tên đảo)
- Gạch đầu dòng
Dòng thường = đoạn mô tả." ),
		),
	) );
} );
add_filter( 'acf/prepare_field/key=field_rttg_lt', function ( $field ) {
	global $post;
	return ( $post && rooty_tg_la_tour( $post->ID ) ) ? $field : false;
} );

/* Ô công tắc ở sản phẩm chỉ hiện với 9 tour trọn gói. */
add_filter( 'acf/prepare_field/key=field_rttg_sp_bat', function ( $field ) {
	global $post;
	return ( $post && rooty_tg_la_tour( $post->ID ) ) ? $field : false;
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	if ( is_page( ROOTY_TG_TRANG ) ) {
		$id   = ROOTY_TG_TRANG;
		$slug = '';
	} elseif ( is_singular( 'product' ) && rooty_tg_la_tour( get_queried_object_id() ) ) {
		$id   = get_queried_object_id();
		$slug = (string) get_post_field( 'post_name', $id );
	} else {
		return;
	}
	$che = rooty_tg_che_do( $id );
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
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n";
	}, 20 );
	get_header();
	?>
<style id="rt-tg-css">
<?php echo <<<'RTTG'
/*CSS*/
RTTG;
?>
</style>
<script>window.RT_TG_SP = <?php echo wp_json_encode( rooty_tg_sp(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>;
window.RT_TG_CHI_TIET = <?php echo wp_json_encode( $slug ); ?>;</script>
<script id="rt-tg-phu">
<?php echo <<<'RTTG'
/*PHU*/
RTTG;
?>
</script>
<?php if ( '' === $slug ) : ?>
<?php echo <<<'RTTG'
/*BODY_DS*/
RTTG;
?>
<?php else : ?>
<?php echo <<<'RTTG'
/*BODY_CT*/
RTTG;
?>
<div class="rt-tg-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_TG_CF7 . '"]' ); ?></div>
<?php endif; ?>
<script id="rt-tg-js">
<?php echo <<<'RTTG'
/*JS*/
RTTG;
?>
</script>
<?php if ( '' !== $slug ) : ?>
<script id="rt-tg-gui">
<?php echo <<<'RTTG'
/*GUI*/
RTTG;
?>
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
} );
