<?php
/* ===================================================================================================
 * Rooty · Bảng điều khiển giao diện mới (chị Hân 30/12/2026: «sử dụng quản trị không cần dùng AI»).
 * Một trang quản trị (menu trái «Giao diện mới») liệt kê mọi trang giao diện mới: trang chủ, dịch vụ, tour đoàn, vé tham quan,
 * tour trong ngày, tour trọn gói, combo. Mỗi dòng: công tắc «Khách thấy giao diện mới», «Ngưng bán», giá đang bán, nút Sửa / Xem thử / Mở trang.
 * Bật / tắt ghi đúng ô ACF mà khung nhập từng trang đang dùng (không tạo dữ liệu riêng) rồi xoá cache WP Rocket của trang đó.
 * Snippet riêng, chỉ chạy trong quản trị + admin-ajax. Không đụng giao diện khách.
 * =================================================================================================== */

if ( ! function_exists( 'rooty_bdk_nhom' ) ) :

/** Danh sách dòng theo nhóm. Mỗi dòng: id, tên, ô bật (field / 'option'), ô ngưng, link xem thử, giá. */
function rooty_bdk_nhom() {
	$g  = function ( $f, $id ) { return function_exists( 'get_field' ) ? get_field( $f, $id ) : null; };
	$sp = function ( $id ) {
		$p = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
		return $p ? (int) round( (float) $p->get_price() ) : 0;
	};
	$dong = function ( $id, $bat = '', $ngung = '', $gia = 0, $xem = true, $bat_noi = null ) use ( $g ) {
		$noi = null === $bat_noi ? $id : $bat_noi;
		return array(
			'id'    => (int) $id,
			'ten'   => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
			'bat'   => $bat, 'bat_noi' => $noi, 'bat_gt' => $bat ? (bool) $g( $bat, $noi ) : null,
			'ngung' => $ngung, 'ngung_gt' => $ngung ? (bool) $g( $ngung, $id ) : null,
			'gia'   => (int) $gia, 'xem' => $xem, 'trang' => get_post_status( $id ),
		);
	};
	$tim = function ( $slug, $type = 'product' ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		return $p ? (int) $p->ID : 0;
	};
	$nhom = array();

	// Trang chung
	$chung = array();
	if ( get_post( 15651 ) ) { $chung[] = $dong( 15651, 'rt_tc_bat' ) + array( 'ghi' => 'Trang chủ · nội dung: khung «Home Field new» + «Rooty · Trang chủ (giao diện mới)»' ); }
	if ( get_post( 88153 ) ) { $chung[] = $dong( 88153, '', '', 0, false ) + array( 'ghi' => 'Dịch vụ · luôn giao diện mới khi trang đã đăng' ); }
	if ( get_post( 83186 ) ) { $chung[] = $dong( 83186, 'rt_doan_bat' ) + array( 'ghi' => 'Tour đoàn · nội dung: khung 7 tab trên trang' ); }
	$nhom['chung'] = array( 'ten' => 'Trang chung', 'ds' => $chung );

	// Vé tham quan: danh mục + vé trong «Danh sách vé»
	$ve = array();
	if ( get_post( 286 ) ) { $ve[] = $dong( 286, 'rt_vtq_dm_bat_moi' ) + array( 'ghi' => 'Danh mục vé (tiếng Việt; mỗi ngôn ngữ bật riêng trên trang dịch)' ); }
	foreach ( array_filter( (array) $g( 'rt_vtq_dm_ve', 286 ) ) as $v ) {
		$vid = is_object( $v ) ? (int) $v->ID : (int) $v;
		$ve[] = $dong( $vid, 'rt_vtq_bat_moi', 'rt_vtq_ngung', function_exists( 'rooty_vtq_gia_tu' ) ? rooty_vtq_gia_tu( $vid ) : $sp( $vid ) );
	}
	$nhom['ve'] = array( 'ten' => 'Vé tham quan', 'ds' => $ve );

	// Tour trong ngày: danh mục (công tắc ở «Cài đặt tour trong ngày») + sản phẩm danh mục tour-trong-ngay (bản tiếng Việt)
	$tnd = array();
	$dm  = $tim( 'tour-phu-quoc-trong-ngay', 'page' );
	if ( $dm ) { $tnd[] = $dong( $dm, 'rt_tnd_dm_bat', '', 0, true, 'option' ) + array( 'ghi' => 'Danh mục · công tắc ở «Cài đặt tour trong ngày»' ); }
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 60, 'suppress_filters' => false, 'orderby' => 'menu_order title', 'order' => 'ASC',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'tour-trong-ngay' ) ) ) ) as $p ) {
		$tnd[] = $dong( $p->ID, 'rt_bt_bat', 'rt_bt_ngung', $sp( $p->ID ) );
	}
	$nhom['tnd'] = array( 'ten' => 'Tour trong ngày', 'ds' => $tnd );

	// Tour trọn gói
	$tg = array();
	if ( get_post( 2496 ) ) { $tg[] = $dong( 2496, 'rt_tg_bat' ) + array( 'ghi' => 'Danh mục /tour-phu-quoc-tron-goi/ · vé tàu, khách sạn, Cẩm nang, Câu hỏi: khung trên trang này' ); }
	foreach ( function_exists( 'rooty_tg_ids' ) ? rooty_tg_ids() : array() as $id ) {
		$tg[] = $dong( $id, 'rt_tg_bat', 'rt_tg_ngung', $sp( $id ) );
	}
	$nhom['tg'] = array( 'ten' => 'Tour trọn gói', 'ds' => $tg );

	// Combo
	$cb = array();
	if ( get_post( 293 ) ) { $cb[] = $dong( 293, 'rt_cb_bat' ) + array( 'ghi' => 'Danh mục /combo-du-lich-phu-quoc/ + 2 trang con /3n2d/ /4n3d/ (chung 1 công tắc)' ); }
	foreach ( function_exists( 'rooty_cb_ids' ) ? rooty_cb_ids() : array() as $id ) {
		$cb[] = $dong( $id, 'rt_cb_bat', 'rt_cb_ngung', $sp( $id ) );
	}
	$nhom['cb'] = array( 'ten' => 'Combo', 'ds' => $cb );
	return $nhom;
}

/* ---------- Thêm sản phẩm theo loại (chị Hân 30/12/2026: thêm tour mới là nhập khung mới luôn) ----------
 * Nút «+ Thêm …» (menu Sản phẩm, bảng này, thông báo ở trang «Thêm sản phẩm»): post-new.php?post_type=product&rt_loai=…
 * Bản nháp tạo sẵn danh mục + «Loại» của khung Single Product → mở ra là khung nhập mới của loại đó.
 * tnd, ve: làm ở đây; tg, cb: snippet tour trọn gói #89496 / combo #89503 tự làm (bật thêm ô «Thuộc trang … giao diện mới»). */
function rooty_bdk_loai() {
	return array(
		'tnd' => array( 'tour trong ngày', 55, 'tour' ),
		've'  => array( 'vé tham quan', 59, 'ticket' ),
		'tg'  => array( 'tour trọn gói', 54, 'tour' ),
		'cb'  => array( 'combo', 56, 'combo' ),
	);
}
function rooty_bdk_link_them( $k ) {
	return admin_url( 'post-new.php?post_type=product&rt_loai=' . $k );
}
add_action( 'wp_insert_post', function ( $id, $p ) {
	$k = isset( $_GET['rt_loai'] ) ? sanitize_key( wp_unslash( $_GET['rt_loai'] ) ) : '';
	if ( 'product' !== $p->post_type || 'auto-draft' !== $p->post_status || ! in_array( $k, array( 'tnd', 've' ), true ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$l = rooty_bdk_loai()[ $k ];
	wp_set_object_terms( $id, array( $l[1] ), 'product_cat' );
	update_post_meta( $id, 'type_single_product', $l[2] );
	update_post_meta( $id, '_type_single_product', 'field_62f0cabddfcae' );
}, 10, 2 );
add_action( 'admin_menu', function () {
	foreach ( rooty_bdk_loai() as $k => $l ) {
		add_submenu_page( 'edit.php?post_type=product', 'Thêm ' . $l[0], '+ Thêm ' . $l[0], 'edit_products', 'post-new.php?post_type=product&rt_loai=' . $k );
	}
}, 20 );
/* Trang «Thêm sản phẩm» kiểu thường: nhắc chọn loại để có khung nhập mới */
add_action( 'admin_notices', function () {
	global $pagenow, $post;
	if ( 'post-new.php' !== $pagenow || ! $post || 'product' !== $post->post_type ) {
		return;
	}
	$k = isset( $_GET['rt_loai'] ) ? sanitize_key( wp_unslash( $_GET['rt_loai'] ) ) : '';
	if ( isset( rooty_bdk_loai()[ $k ] ) ) {
		echo '<div class="notice notice-info"><p>Đang thêm <b>' . esc_html( rooty_bdk_loai()[ $k ][0] ) . '</b> — khung nhập giao diện mới đã mở sẵn. Nhập tên, giá, nội dung rồi bấm «Lưu nháp»; xem thử bằng nút «Xem thử» ở bảng «Giao diện mới». Muốn khách thấy: bật «Bật giao diện mới cho khách» và «Đăng».</p></div>';
		return;
	}
	$nut = '';
	foreach ( rooty_bdk_loai() as $k => $l ) {
		$nut .= ' <a class="button button-primary" href="' . esc_url( rooty_bdk_link_them( $k ) ) . '">+ Thêm ' . esc_html( $l[0] ) . '</a>';
	}
	echo '<div class="notice notice-warning"><p><b>Đây là trang thêm sản phẩm kiểu cũ.</b> Muốn khung nhập giao diện mới, bấm đúng loại:' . $nut . '</p><p>Hoặc ở đây: tích danh mục + chọn «Loại» trong khung Single Product rồi bấm «Lưu nháp» — trang tải lại sẽ ra khung mới.</p></div>';
} );

add_action( 'admin_menu', function () {
	add_menu_page( 'Giao diện mới · Bảng điều khiển', 'Giao diện mới', 'edit_pages', 'rooty-giao-dien-moi', 'rooty_bdk_trang', 'dashicons-layout', 3 );
} );

/** Lưu công tắc (AJAX): ghi ô ACF, xoá cache trang. */
add_action( 'wp_ajax_rooty_bdk_luu', function () {
	check_ajax_referer( 'rooty_bdk', 'nonce' );
	$id    = (int) ( $_POST['id'] ?? 0 );
	$f     = sanitize_key( wp_unslash( $_POST['f'] ?? '' ) );
	$noi   = sanitize_key( wp_unslash( $_POST['noi'] ?? '' ) );
	$gt    = ! empty( $_POST['gt'] ) ? 1 : 0;
	$cho   = array( 'rt_tc_bat', 'rt_doan_bat', 'rt_vtq_dm_bat_moi', 'rt_vtq_bat_moi', 'rt_vtq_ngung', 'rt_tnd_dm_bat', 'rt_bt_bat', 'rt_bt_ngung', 'rt_tg_bat', 'rt_tg_ngung', 'rt_cb_bat', 'rt_cb_ngung' );
	if ( ! in_array( $f, $cho, true ) || ! $id || ! current_user_can( 'edit_post', $id ) || ! function_exists( 'update_field' ) ) {
		wp_send_json_error( 'Không có quyền hoặc ô không hợp lệ.' );
	}
	update_field( $f, $gt, 'option' === $noi ? 'option' : $id );
	if ( function_exists( 'rocket_clean_post' ) ) {
		rocket_clean_post( $id );
		// trang danh mục liên quan (thẻ ở danh mục đổi theo «Ngưng bán» / bật)
		foreach ( array( 2496, 293, 286 ) as $dm ) { rocket_clean_post( $dm ); }
	}
	wp_send_json_success( array( 'gt' => $gt ) );
} );

function rooty_bdk_trang() {
	$nhom  = rooty_bdk_nhom();
	$nonce = wp_create_nonce( 'rooty_bdk' );
	$tien  = function ( $n ) { return $n ? number_format( $n, 0, ',', '.' ) . 'đ' : '—'; };
	?>
<div class="wrap rt-bdk">
<h1>Giao diện mới · Bảng điều khiển</h1>
<p class="rt-bdk-ghi">Bật / tắt giao diện mới cho khách và «Ngưng bán» ngay tại đây — lưu luôn, tự xoá cache trang. Nội dung, giá, ảnh: bấm <b>Sửa</b> để mở khung nhập của trang đó.
<b>Xem thử</b> mở bản giao diện mới kể cả khi khách chưa thấy (chỉ người đăng nhập). Ô xám «—» = trang không có công tắc đó.</p>
<p class="rt-bdk-them"><?php foreach ( rooty_bdk_loai() as $k => $l ) : ?><a class="button button-primary" href="<?php echo esc_url( rooty_bdk_link_them( $k ) ); ?>">+ Thêm <?php echo esc_html( $l[0] ); ?></a> <?php endforeach; ?></p>
<p class="rt-bdk-loc"><input type="search" id="rt-bdk-tim" placeholder="Tìm tên trang / tour / vé…"> <label><input type="checkbox" id="rt-bdk-chua"> Chỉ hiện trang khách chưa thấy giao diện mới</label></p>
<?php foreach ( $nhom as $k => $n ) : if ( ! $n['ds'] ) { continue; } $dem = count( array_filter( $n['ds'], function ( $d ) { return $d['bat_gt']; } ) ); ?>
<h2><?php echo esc_html( $n['ten'] ); ?> <span class="rt-bdk-dem"><?php echo (int) $dem; ?> / <?php echo count( array_filter( $n['ds'], function ( $d ) { return null !== $d['bat_gt']; } ) ); ?> đang bật</span></h2>
<table class="widefat striped rt-bdk-bang">
<thead><tr><th>Trang</th><th class="c">Khách thấy giao diện mới</th><th class="c">Ngưng bán</th><th>Giá đang bán</th><th>Mở</th></tr></thead>
<tbody>
<?php foreach ( $n['ds'] as $d ) : $link = get_permalink( $d['id'] ); ?>
<tr data-ten="<?php echo esc_attr( mb_strtolower( $d['ten'] ) ); ?>" data-bat="<?php echo $d['bat_gt'] ? 1 : 0; ?>">
	<td><strong><?php echo esc_html( $d['ten'] ); ?></strong><?php if ( 'publish' !== $d['trang'] ) : ?> <span class="rt-bdk-nhap"><?php echo esc_html( $d['trang'] ); ?></span><?php endif; ?>
	<?php if ( ! empty( $d['ghi'] ) ) : ?><br><small><?php echo esc_html( $d['ghi'] ); ?></small><?php endif; ?></td>
	<td class="c"><?php if ( $d['bat'] ) : ?><label class="rt-sw"><input type="checkbox" data-id="<?php echo (int) $d['id']; ?>" data-f="<?php echo esc_attr( $d['bat'] ); ?>" data-noi="<?php echo 'option' === $d['bat_noi'] ? 'option' : ''; ?>" <?php checked( $d['bat_gt'] ); ?>><span></span></label><?php else : ?><span class="rt-bdk-x"><?php echo 'publish' === $d['trang'] ? 'Đã đăng' : '—'; ?></span><?php endif; ?></td>
	<td class="c"><?php if ( $d['ngung'] ) : ?><label class="rt-sw do"><input type="checkbox" data-id="<?php echo (int) $d['id']; ?>" data-f="<?php echo esc_attr( $d['ngung'] ); ?>" <?php checked( $d['ngung_gt'] ); ?>><span></span></label><?php else : ?><span class="rt-bdk-x">—</span><?php endif; ?></td>
	<td><?php echo esc_html( $tien( $d['gia'] ) ); ?></td>
	<td class="rt-bdk-nut"><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $d['id'] ) ); ?>">Sửa</a>
	<?php if ( $d['xem'] && $link ) : ?><a class="button button-small" target="_blank" href="<?php echo esc_url( add_query_arg( 'giao_dien', 'moi', $link ) ); ?>">Xem thử</a><?php endif; ?>
	<?php if ( $link ) : ?><a class="button button-small" target="_blank" href="<?php echo esc_url( $link ); ?>">Trang khách</a><?php endif; ?></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php endforeach; ?>
<p class="rt-bdk-ghi"><b>Chỗ nhập dùng chung:</b>
<a href="<?php echo esc_url( get_edit_post_link( 2496 ) ); ?>">Vé tàu Superdong + khách sạn tour/combo</a> (trang Tour trọn gói, tab «Vé tàu», «Đi lại & khách sạn») ·
<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=khach_san' ) ); ?>">Khách sạn (giá từ)</a> ·
<a href="<?php echo esc_url( admin_url( 'admin.php?page=rooty-tnd-cai-dat' ) ); ?>">Cài đặt tour trong ngày</a> ·
<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=rooty-phu-thu-le' ) ); ?>">Phụ thu lễ Tết (vé + tour)</a></p>
</div>
<style>
.rt-bdk-ghi{max-width:980px;color:#3c434a}.rt-bdk h2{margin-top:28px;display:flex;gap:10px;align-items:baseline}.rt-bdk-dem{font-size:13px;font-weight:600;color:#1f6f68;background:#e6f2f0;padding:2px 10px;border-radius:99px}
.rt-bdk-bang{max-width:1180px}.rt-bdk-bang td,.rt-bdk-bang th{vertical-align:middle}.rt-bdk-bang .c{text-align:center;width:150px}.rt-bdk-bang small{color:#646970}
.rt-bdk-nut .button{margin:2px 2px 2px 0}.rt-bdk-x{color:#a7aaad}.rt-bdk-nhap{background:#fcf0e3;color:#9a5b13;border-radius:4px;padding:1px 6px;font-size:11px}
.rt-bdk-loc input[type=search]{min-width:280px}.rt-bdk-loc label{margin-left:14px}
.rt-sw{position:relative;display:inline-block;width:42px;height:22px}.rt-sw input{opacity:0;width:0;height:0}.rt-sw span{position:absolute;inset:0;background:#c3c4c7;border-radius:22px;transition:.2s;cursor:pointer}
.rt-sw span:before{content:'';position:absolute;width:16px;height:16px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.2s}.rt-sw input:checked+span{background:#1f6f68}.rt-sw.do input:checked+span{background:#d63638}
.rt-sw input:checked+span:before{transform:translateX(20px)}.rt-sw.dang span{opacity:.5}
</style>
<script>
(function () {
	var nonce = <?php echo wp_json_encode( $nonce ); ?>;
	document.querySelectorAll('.rt-sw input').forEach(function (c) {
		c.addEventListener('change', function () {
			var ten = c.closest('tr').querySelector('strong').textContent, bat = c.checked;
			var hoi = /ngung/.test(c.dataset.f) ? (bat ? 'Bật «Ngưng bán» cho «' + ten + '»? Khách sẽ không đặt được.' : 'Mở bán lại «' + ten + '»?')
				: (bat ? 'Cho khách thấy giao diện mới ở «' + ten + '»?' : 'Tắt giao diện mới ở «' + ten + '» (khách về trang cũ)?');
			if (!confirm(hoi)) { c.checked = !bat; return; }
			var sw = c.parentNode; sw.classList.add('dang');
			var fd = new FormData(); fd.append('action', 'rooty_bdk_luu'); fd.append('nonce', nonce); fd.append('id', c.dataset.id); fd.append('f', c.dataset.f); fd.append('noi', c.dataset.noi || ''); fd.append('gt', bat ? 1 : 0);
			fetch(ajaxurl, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
				sw.classList.remove('dang');
				if (!j.success) { alert('Chưa lưu được: ' + (j.data || 'lỗi')); c.checked = !bat; return; }
				if (!/ngung/.test(c.dataset.f)) c.closest('tr').dataset.bat = bat ? 1 : 0;
			}).catch(function () { sw.classList.remove('dang'); c.checked = !bat; alert('Chưa lưu được, thử lại.'); });
		});
	});
	var tim = document.getElementById('rt-bdk-tim'), chua = document.getElementById('rt-bdk-chua');
	var loc = function () {
		var q = tim.value.trim().toLowerCase();
		document.querySelectorAll('.rt-bdk-bang tbody tr').forEach(function (tr) {
			tr.style.display = (!q || tr.dataset.ten.indexOf(q) > -1) && (!chua.checked || tr.dataset.bat !== '1') ? '' : 'none';
		});
	};
	tim.addEventListener('input', loc); chua.addEventListener('change', loc);
})();
</script>
	<?php
}

endif;
