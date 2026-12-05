<?php
/**
 * Rooty · Vé tham quan giao diện mới — CHẾ ĐỘ THỬ (chỉ hiện khi link có ?giao_dien=moi).
 *
 * Trang: /ve-tham-quan/ (trang 286) và /san-pham/ve-cap-treo-hon-thom/ (sản phẩm 558), chỉ bản tiếng Việt.
 * Khách vào link thường vẫn thấy giao diện cũ. Link ?giao_dien=moi gắn noindex, canonical giữ link thật.
 * Giữ header, menu, chân trang, wp_head/wp_footer của theme (Rank Math schema, GTM, WPML, WP Rocket…).
 * Nút «Thanh toán ngay» gọi đúng luồng đặt vé của theme: created_order_fake → popup CF7 66867 → trang thanh toán.
 * CSS/JS chỉ in trên 2 trang này.
 *
 * Nguồn: reports/ve-tham-quan-local/ (bản local) · dựng lại bằng wp/build.py, KHÔNG sửa tay file này.
 * WPCode: PHP Snippet · Run Everywhere.
 */
function rooty_vtq_bat() {
	return isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
}

function rooty_vtq_anh( $html ) {
	return preg_replace_callback( '/\{\{IMG:([a-z0-9-]+)\}\}/', function ( $m ) {
		$a = get_page_by_path( $m[1], OBJECT, 'attachment' );
		return $a ? esc_url( wp_get_attachment_url( $a->ID ) ) : '';
	}, $html );
}

add_action( 'template_redirect', function () {
	if ( ! rooty_vtq_bat() || ( defined( 'ICL_LANGUAGE_CODE' ) && 'vi' !== ICL_LANGUAGE_CODE ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( is_page( 286 ) ) {
		$trang = 'catalog';
	} elseif ( is_singular( 'product' ) && 558 === $id ) {
		$trang = 'detail';
	} else {
		return;
	}
	add_filter( 'rank_math/frontend/robots', function ( $r ) {
		$r['index'] = 'noindex';
		return $r;
	} );

	// So giá bản mới với giá gói trong sản phẩm (ACF). Lệch thì chỉ người quản trị thấy cảnh báo.
	$lech = array();
	if ( 'detail' === $trang && function_exists( 'get_field' ) ) {
		$gia = array(
		'Vé cáp treo 2 chiều' => array( 850000, 700000 ),
		'Vé cáp treo 2 chiều và Buffet trưa' => array( 1150000, 900000 ),
		'Combo vé Hòn Thơm 1 chiều + Buffet Mango' => array( 1070000, 800000 ),
		'Vé Buffet trưa nhà hàng Mango (Hòn Thơm, 11:00–14:30)' => array( 390000, 290000 )
		);
		foreach ( array( 'type_product_ticket', 'type_product_tour', 'type_product_combo' ) as $f ) {
			$rows = get_field( $f, $id );
			if ( ! is_array( $rows ) || ! $rows ) {
				continue;
			}
			foreach ( $rows as $r ) {
				$ten = trim( (string) ( $r[ 'title_' . $f ] ?? '' ) );
				$nl  = (int) ( $r[ 'price_' . $f ] ?? $r[ 'price_by_' . $f ] ?? 0 );
				$te  = (int) ( $r[ 'price_child_' . $f ] ?? 0 );
				if ( ! isset( $gia[ $ten ] ) ) {
					$lech[] = 'Gói «' . $ten . '» có trong sản phẩm nhưng chưa có trong giao diện mới';
				} elseif ( $gia[ $ten ] !== array( $nl, $te ) ) {
					$lech[] = 'Gói «' . $ten . '»: sản phẩm ' . $nl . ' / ' . $te . ', giao diện mới ' . $gia[ $ten ][0] . ' / ' . $gia[ $ten ][1];
				}
			}
			break;
		}
	}

	get_header();
	if ( $lech && current_user_can( 'edit_products' ) ) {
		echo '<div style="background:#fff4c2;border:1px solid #e0b400;padding:10px 16px;font-size:14px">Chỉ quản trị thấy · giá lệch, cần dựng lại snippet: ' . esc_html( implode( ' · ', $lech ) ) . '</div>';
	}
	if ( 'catalog' === $trang ) {
		echo rooty_vtq_anh( <<<'RTVTQ'
<main class="rt-ticket-catalog">
  <!-- Banner: đổi ảnh nền ở thẻ img bên dưới (lớp phủ xanh giữ chữ dễ đọc) -->
  <header class="rt-hero">
    <img class="rt-hero-bg" src="{{IMG:cau-hon-sunset-town-tru-cap-treo-hon-thom}}" alt="Cầu Hôn ở Sunset Town và trụ cáp treo Hòn Thơm, Nam đảo Phú Quốc" width="800" height="599" fetchpriority="high">
    <div class="rt-wrap rt-hero-in">
      <nav class="rt-crumb" aria-label="Breadcrumb"><a href="https://rootytrip.com/">Trang chủ</a> › <strong aria-current="page">Vé tham quan</strong></nav>
      <h1>Vé tham quan Phú Quốc</h1>
      <p class="rt-lead">Rooty Trip bán 6 vé tham quan chính ở Phú Quốc: cáp treo Hòn Thơm (từ 850.000 đ), Symphony of the Sea (từ 700.000 đ) và Seawalker (từ 1.250.000 đ) ở Nam đảo; VinWonders (từ 1.050.000 đ), Vinpearl Safari (từ 950.000 đ) và Grand World (từ 200.000 đ) ở Bắc đảo. Giá trên là giá người lớn theo bảng giá Sun World và Vinpearl, cập nhật 12/2026. Bạn chọn ngày, chọn gói và số khách ngay trên trang vé, thanh toán online và nhận mã QR qua email để quét tại cổng.</p>
    </div>
  </header>

  <div class="rt-wrap">

    <form class="rt-filter" role="search" onsubmit="return false">
      <label class="rt-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input id="rt-search" type="search" placeholder="Tìm tên vé: Hòn Thơm, Safari, Seawalker…" aria-label="Tìm theo tên vé" autocomplete="off">
      </label>
      <div class="rt-chips" role="group" aria-label="Lọc theo khu vực">
        <button type="button" class="rt-chip" data-filter="all" aria-pressed="true">Tất cả</button>
        <button type="button" class="rt-chip" data-filter="nam" aria-pressed="false">Nam đảo</button>
        <button type="button" class="rt-chip" data-filter="bac" aria-pressed="false">Bắc đảo</button>
        <button type="button" class="rt-chip" data-filter="show" aria-pressed="false">Show tối</button>
      </div>
      <select id="rt-sort" class="rt-sort" aria-label="Sắp xếp">
        <option value="default">Sắp xếp: Mặc định</option>
        <option value="asc">Giá: thấp đến cao</option>
        <option value="desc">Giá: cao đến thấp</option>
      </select>
    </form>

    <p class="rt-count" aria-live="polite">Hiển thị 6 / 6 vé</p>

    <ul class="rt-grid">
      <li data-order="1" data-name="Vé cáp treo Hòn Thơm Sun World Aquatopia Exotica" data-tags="nam" data-price="850000">
        <a class="rt-card" href="/san-pham/ve-cap-treo-hon-thom/?giao_dien=moi">
          <div class="rt-card-img"><img src="{{IMG:cong-vien-nuoc-aquatopia-hon-thom-tren-cao}}" alt="Công viên nước Aquatopia trên đảo Hòn Thơm nhìn từ trên cao" width="1024" height="576"><span class="rt-badge"><span aria-hidden="true">📍</span> Nam đảo · 1/2 ngày</span><span class="rt-hot">Bán chạy</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Cáp treo &amp; công viên nước</p>
            <h2>Cáp treo Hòn Thơm khứ hồi</h2>
            <p class="rt-tags"><span class="rt-tag">Tặng vé Cầu Hôn</span><span class="rt-tag rt-tag-more" title="Gồm Aquatopia và Exotica Park · Tặng 1 đồ uống"><span aria-hidden="true">+2</span><span class="rt-sr">Gồm Aquatopia và Exotica Park; Tặng 1 đồ uống</span></span></p>
            <p class="rt-perk">✓ Cáp treo 3 chuyến mỗi ngày, 15–30 phút mỗi chiều</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>850.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
      <li data-order="2" data-name="Vé VinWonders Phú Quốc công viên chủ đề" data-tags="bac" data-price="1050000">
        <a class="rt-card" href="https://rootytrip.com/san-pham/ve-vinwonders-phu-quoc/">
          <div class="rt-card-img"><img src="{{IMG:toan-canh-vinwonders-phu-quoc}}" alt="Toàn cảnh lâu đài và đường trượt nước ở VinWonders Phú Quốc" width="1000" height="655"><span class="rt-badge"><span aria-hidden="true">📍</span> Bắc đảo · 1 ngày</span><span class="rt-hot">Hợp gia đình</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Công viên chủ đề</p>
            <h2>VinWonders Phú Quốc</h2>
            <p class="rt-tags"><span class="rt-tag">Tặng vé Bảo Tàng Gấu</span><span class="rt-tag rt-tag-more" title="Có combo VinWonders + Safari 1 ngày"><span aria-hidden="true">+1</span><span class="rt-sr">Có combo VinWonders + Safari 1 ngày</span></span></p>
            <p class="rt-perk">✓ Mở cửa 09:00–21:00, nhận khách đến 19:00</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>1.050.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
      <li data-order="3" data-name="Vé Vinpearl Safari Phú Quốc vườn thú" data-tags="bac" data-price="950000">
        <a class="rt-card" href="https://rootytrip.com/san-pham/ve-vinpearl-safari-phu-quoc/">
          <div class="rt-card-img"><img src="{{IMG:cong-vinpearl-safari-phu-quoc}}" alt="Cổng vào Vinpearl Safari Phú Quốc với tượng voi, hươu cao cổ và tê giác" width="1000" height="523" loading="lazy"><span class="rt-badge"><span aria-hidden="true">📍</span> Bắc đảo · 1/2 ngày</span><span class="rt-hot">Gia đình yêu thích</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Vườn thú bán hoang dã</p>
            <h2>Vinpearl Safari Phú Quốc</h2>
            <p class="rt-tags"><span class="rt-tag">Tặng vé Bảo Tàng Gấu</span></p>
            <p class="rt-perk">✓ Hơn 150 loài động vật, đi xe bus vào khu thú</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>950.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
      <li data-order="4" data-name="Vé Symphony of the Sea show pháo hoa Sunset Town" data-tags="nam show" data-price="700000">
        <a class="rt-card" href="https://rootytrip.com/san-pham/ve-symphony-of-the-sea/">
          <div class="rt-card-img"><img src="{{IMG:show-symphony-of-the-sea-sunset-town}}" alt="Pháo hoa và ánh sáng trên biển trong show Symphony of the Sea ở Sunset Town" width="1024" height="682" loading="lazy"><span class="rt-badge"><span aria-hidden="true">📍</span> Nam đảo · Buổi tối</span><span class="rt-hot">Show tối</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Show pháo hoa trên biển</p>
            <h2>Show Symphony of the Sea</h2>
            <p class="rt-tags"><span class="rt-tag">Tặng vé Cầu Hôn</span><span class="rt-tag rt-tag-more" title="Tặng đồ uống và bỏng ngô"><span aria-hidden="true">+1</span><span class="rt-sr">Tặng đồ uống và bỏng ngô</span></span></p>
            <p class="rt-perk">✓ Show chính 19:30–20:05 tại Sunset Town</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>700.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
      <li data-order="5" data-name="Vé Grand World Phú Quốc Tinh Hoa Việt Nam Bảo Tàng Gấu Venice" data-tags="bac show" data-price="200000">
        <a class="rt-card" href="https://rootytrip.com/san-pham/ve-grand-world-phu-quoc/">
          <div class="rt-card-img"><img src="{{IMG:nhac-nuoc-kenh-venice-grand-world-phu-quoc}}" alt="Nhạc nước và pháo hoa trên kênh Venice ở Grand World Phú Quốc buổi tối" width="1024" height="682" loading="lazy"><span class="rt-badge"><span aria-hidden="true">📍</span> Bắc đảo · 1/2 ngày</span><span class="rt-hot">Show tối</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Phố đêm &amp; show thực cảnh</p>
            <h2>Grand World Phú Quốc</h2>
            <p class="rt-tags"><span class="rt-tag">Chèo thuyền sông Venice</span><span class="rt-tag rt-tag-more" title="Bảo Tàng Gấu"><span aria-hidden="true">+1</span><span class="rt-sr">Bảo Tàng Gấu</span></span></p>
            <p class="rt-perk">✓ Big show buổi tối 20:15–21:00</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>200.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
      <li data-order="6" data-name="Vé đi bộ dưới đáy biển Seawalker lặn san hô" data-tags="nam" data-price="1250000">
        <a class="rt-card" href="https://rootytrip.com/san-pham/ve-di-bo-duoi-day-bien-seawalker/">
          <div class="rt-card-img"><img src="{{IMG:san-ho-di-bo-duoi-day-bien-seawalker}}" alt="San hô và cá vàng dưới biển Phú Quốc khi đi bộ dưới đáy biển Seawalker" width="1000" height="571" loading="lazy"><span class="rt-badge"><span aria-hidden="true">📍</span> Nam đảo · 1/2 ngày</span><span class="rt-hot">Trải nghiệm biển</span></div>
          <div class="rt-card-body">
            <p class="rt-cat">Đi bộ dưới đáy biển</p>
            <h2>Đi bộ dưới đáy biển Seawalker</h2>
            <p class="rt-tags"><span class="rt-tag">Không cần biết bơi</span><span class="rt-tag rt-tag-more" title="Khách từ 4 đến 65 tuổi"><span aria-hidden="true">+1</span><span class="rt-sr">Khách từ 4 đến 65 tuổi</span></span></p>
            <p class="rt-perk">✓ Đi bộ dưới biển 10–20 phút tuỳ gói</p>
          </div>
          <div class="rt-card-foot"><p class="rt-from"><small>Chỉ từ</small><strong>1.250.000 đ</strong></p><span class="rt-card-cta">Xem chi tiết →</span></div>
        </a>
      </li>
    </ul>
    <p class="rt-empty" hidden>Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.</p>

    <section class="rt-seo" aria-labelledby="rt-seo-h">
      <h2 id="rt-seo-h">Giá vé tham quan Phú Quốc tháng 12/2026 là bao nhiêu?</h2>
      <p>Giá vé người lớn ở Phú Quốc tháng 12/2026 dao động từ 200.000 đ (Bảo Tàng Gấu, chèo thuyền sông Venice ở Grand World) đến 1.250.000 đ (Seawalker, gói trải nghiệm). Trẻ em cao 1 m đến dưới 1,4 m mua vé trẻ em, trẻ dưới 1 m được miễn phí ở các điểm của Sun World và Vinpearl.</p>
      <div class="rt-table-scroll">
        <table>
          <thead><tr><th scope="col">Vé</th><th scope="col">Khu vực</th><th scope="col">Người lớn</th><th scope="col">Trẻ em 1 m – dưới 1,4 m</th></tr></thead>
          <tbody>
            <tr><td>Cáp treo Hòn Thơm 2 chiều</td><td>Nam đảo</td><td>850.000 đ</td><td>700.000 đ</td></tr>
            <tr><td>Symphony of the Sea (khán đài)</td><td>Nam đảo</td><td>700.000 đ</td><td>700.000 đ</td></tr>
            <tr><td>Seawalker, gói trải nghiệm</td><td>Nam đảo</td><td>1.250.000 đ</td><td>1.250.000 đ (từ 4 tuổi)</td></tr>
            <tr><td>VinWonders Phú Quốc</td><td>Bắc đảo</td><td>1.050.000 đ</td><td>800.000 đ</td></tr>
            <tr><td>Vinpearl Safari</td><td>Bắc đảo</td><td>950.000 đ</td><td>710.000 đ</td></tr>
            <tr><td>Grand World: Bảo Tàng Gấu</td><td>Bắc đảo</td><td>200.000 đ</td><td>150.000 đ</td></tr>
          </tbody>
        </table>
      </div>
      <p class="rt-src">Nguồn: bảng giá Rooty Trip (Sun World áp dụng từ 01/01/2026 và 08/11/2026; Vinpearl, Grand World từ 01/10/2026; Seawalker theo bảng giá nhà cung cấp), đối chiếu trang sản phẩm ngày 04/12/2026.</p>

      <h3>Một ngày ở Nam đảo nên đi vé gì?</h3>
      <p>Một ngày ở Nam đảo hợp nhất là đi cáp treo Hòn Thơm buổi sáng, về Ga Ánh Dương bằng chuyến chiều 15:30–17:30, rồi xem Symphony of the Sea lúc 19:30 ở Sunset Town. Vé cáp treo và vé Symphony đều tặng vé Cầu Hôn; vé thường vào Cầu Hôn từ 07:00 đến trước 17:30 hoặc sau 20:15, nên muốn ngắm hoàng hôn thì đứng ở bãi biển Sunset Town.</p>

      <h3>Một ngày ở Bắc đảo nên đi vé gì?</h3>
      <p>Ở Bắc đảo, gia đình có trẻ nhỏ thường đi Vinpearl Safari buổi sáng (mở cửa 09:00–16:00) rồi sang VinWonders buổi chiều bằng combo VinWonders + Safari 1 ngày, giá 1.500.000 đ người lớn. Buổi tối có thể ghé Grand World cùng khu Gành Dầu để xem Tinh Hoa Việt Nam hoặc chèo thuyền sông Venice.</p>
    </section>

    <section class="rt-faq" aria-labelledby="rt-faq-h">
      <h2 id="rt-faq-h">Câu hỏi thường gặp về vé tham quan Phú Quốc</h2>
      <details class="rt-acc">
        <summary><h3>Đặt vé tham quan ở Rooty Trip nhận vé bằng cách nào?</h3></summary>
        <div class="rt-acc-body"><p>Sau khi thanh toán, Rooty Trip gửi mã QR qua email; bạn đưa mã QR trên điện thoại để quét tại cổng, không cần in vé giấy. Nếu chưa nhận được mã, gọi hoặc nhắn Zalo 088.606.8886 (08:00–22:00 hằng ngày).</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Trẻ em bao nhiêu cm thì phải mua vé?</h3></summary>
        <div class="rt-acc-body"><p>Ở các điểm của Sun World và Vinpearl, trẻ dưới 1 m được miễn phí, trẻ cao 1 m đến dưới 1,4 m mua vé trẻ em, từ 1,4 m mua vé người lớn. Seawalker tính một giá cho mọi khách và chỉ nhận trẻ từ 4 tuổi.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Vé đã mua có đổi ngày hoặc hoàn tiền được không?</h3></summary>
        <div class="rt-acc-body"><p>Vé cáp treo Hòn Thơm không hoàn, huỷ hay đổi sau khi mua; nếu Sun World tạm ngưng vì thời tiết hoặc sự cố bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền. Điều kiện từng vé ghi trong mục «Thông tin vận hành & Quy định» trên trang vé đó.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Người cao tuổi có giá vé riêng không?</h3></summary>
        <div class="rt-acc-body"><p>VinWonders, Vinpearl Safari và Grand World có giá vé người cao tuổi (từ 60 tuổi, xuất trình CCCD hoặc hộ chiếu tại cổng); với vé vào cổng, giá cao tuổi bằng giá trẻ em. Bảng giá Sun World hiện không có giá cao tuổi riêng cho cáp treo Hòn Thơm và Symphony of the Sea.</p></div>
      </details>
    </section>

    <section class="rt-trust" aria-label="Cam kết của Rooty Trip">
      <div class="rt-trust-card">
        <span class="rt-trust-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7h18v10H3z"/><path d="M7 11h4M7 14h7"/></svg></span>
        <div><h3>Giá theo bảng giá nhà cung cấp</h3><p>Giá vé lấy từ bảng giá Sun World, Vinpearl và nhà cung cấp Seawalker, ghi rõ ngày áp dụng.</p></div>
      </div>
      <div class="rt-trust-card">
        <span class="rt-trust-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h2v2h-2zM18 18h2v2h-2zM14 18h2"/></svg></span>
        <div><h3>Mã QR qua email</h3><p>Thanh toán online, nhận mã QR qua email và quét tại cổng, không cần in vé.</p></div>
      </div>
      <div class="rt-trust-card">
        <span class="rt-trust-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1"/></svg></span>
        <div><h3>Hỗ trợ 08:00–22:00 hằng ngày</h3><p>Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Trần Hưng Đạo, Phú Quốc.</p></div>
      </div>
    </section>
  </div>
</main>
RTVTQ
		);
	} else {
		echo rooty_vtq_anh( <<<'RTVTQ'
<main class="rt-ticket-detail" data-product-id="558">
  <div class="rt-wrap">
    <nav class="rt-crumb" aria-label="Breadcrumb"><a href="https://rootytrip.com/">Trang chủ</a> › <a href="/ve-tham-quan/?giao_dien=moi">Vé tham quan</a> › <span aria-current="page">Vé cáp treo Hòn Thơm</span></nav>

    <div class="rt-top">
      <!-- Cột trái: gallery -->
      <div class="rt-left">
      <div class="rt-box rt-gallery">
        <figure class="rt-gal-main">
          <img id="rt-gal-img" src="{{IMG:cau-hon-sunset-town-tru-cap-treo-hon-thom}}" alt="Cầu Hôn ở Sunset Town, phía sau là trụ cáp treo Hòn Thơm" width="800" height="599" fetchpriority="high">
          <figcaption id="rt-gal-cap">Cầu Hôn ở Sunset Town, phía sau là trụ cáp treo Hòn Thơm</figcaption>
          <span class="rt-gal-count">1 / 7</span>
          <button type="button" class="rt-gal-nav rt-gal-prev" aria-label="Ảnh trước">‹</button>
          <button type="button" class="rt-gal-nav rt-gal-next" aria-label="Ảnh sau">›</button>
        </figure>
        <div class="rt-thumbs" aria-label="Chọn ảnh">
          <button type="button" class="rt-thumb" aria-current="true" data-full="{{IMG:cau-hon-sunset-town-tru-cap-treo-hon-thom}}"><img src="{{IMG:cau-hon-sunset-town-tru-cap-treo-hon-thom}}" alt="Cầu Hôn ở Sunset Town, phía sau là trụ cáp treo Hòn Thơm" width="800" height="599" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:cong-vien-nuoc-aquatopia-hon-thom-tren-cao}}"><img src="{{IMG:cong-vien-nuoc-aquatopia-hon-thom-tren-cao}}" alt="Công viên nước Aquatopia trên đảo Hòn Thơm nhìn từ trên cao" width="1024" height="576" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:duong-truot-nuoc-aquatopia-hon-thom}}"><img src="{{IMG:duong-truot-nuoc-aquatopia-hon-thom}}" alt="Đường trượt nước nhiều làn ở công viên nước Aquatopia, Hòn Thơm" width="800" height="533" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:tau-luon-go-moc-xa-thinh-no-exotica-park}}"><img src="{{IMG:tau-luon-go-moc-xa-thinh-no-exotica-park}}" alt="Tàu lượn gỗ Mộc Xà Thịnh Nộ ở Exotica Park, Hòn Thơm" width="800" height="800" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:bai-bien-hang-dua-dao-hon-thom}}"><img src="{{IMG:bai-bien-hang-dua-dao-hon-thom}}" alt="Bãi biển hàng dừa trên đảo Hòn Thơm nhìn từ trên cao" width="1024" height="576" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:bai-bien-cat-trang-dao-hon-thom}}"><img src="{{IMG:bai-bien-cat-trang-dao-hon-thom}}" alt="Bãi biển cát trắng có ô dù trên đảo Hòn Thơm" width="800" height="599" loading="lazy"></button>
          <button type="button" class="rt-thumb" aria-current="false" data-full="{{IMG:buffet-nha-hang-mango-hon-thom}}"><img src="{{IMG:buffet-nha-hang-mango-hon-thom}}" alt="Quầy buffet món nướng ở nhà hàng Mango, Hòn Thơm" width="800" height="533" loading="lazy"></button>
        </div>
      </div>
      <section class="rt-box rt-highlights" aria-labelledby="rt-hl-h">
        <h2 id="rt-hl-h"><span aria-hidden="true">✨</span> Điểm nổi bật trải nghiệm</h2>
        <ul class="rt-hl">
          <li>Ngắm biển An Thới từ cabin cáp treo chạy giữa Ga Ánh Dương và đảo Hòn Thơm, mỗi chiều khoảng 15–30 phút.</li>
          <li>Vui chơi công viên nước Aquatopia và Exotica Park trên đảo Hòn Thơm, đã gồm trong vé.</li>
          <li>Tặng vé Cầu Hôn ở Sunset Town và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác.</li>
          <li>Nhận mã QR qua email sau khi thanh toán, quét mã tại cổng Ga Ánh Dương, không cần in vé.</li>
        </ul>
      </section>
      </div>

      <!-- Cột phải: H1, đánh giá, điểm nhấn, giá -->
      <aside class="rt-box rt-summary">
        <div class="rt-meta">
          <span class="rt-rating" title="Đánh giá Rooty Trip trên Tripadvisor, 610 lượt (11/2026)">★ 4,9/5</span>
          <span class="rt-muted">610 đánh giá Tripadvisor</span>
          <span class="rt-dot" aria-hidden="true">•</span>
          <span class="rt-place">Ga Ánh Dương, An Thới, Phú Quốc</span>
        </div>
        <h1>Vé Cáp Treo Hòn Thơm – Trải Nghiệm Đẹp Nhất Phú Quốc</h1>
        <p class="rt-answer">Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em (cao 1 m đến dưới 1,4 m), trẻ dưới 1 m miễn phí. Vé gồm cáp treo từ Ga Ánh Dương (An Thới) ra đảo Hòn Thơm và về, vé vào công viên nước Aquatopia, Exotica Park, tặng vé Cầu Hôn và 1 đồ uống.</p>
        <ul class="rt-specs">
          <li><span class="rt-spec-ic" aria-hidden="true">⏱️</span><span><small>Thời gian</small><strong>1/2 ngày</strong></span></li>
          <li><span class="rt-spec-ic" aria-hidden="true">🎫</span><span><small>Vé QR</small><strong>Nhận qua email, quét tại cổng</strong></span></li>
          <li><span class="rt-spec-ic" aria-hidden="true">📏</span><span><small>Quy định trẻ em</small><strong>Dưới 1 m miễn phí · 1 m – dưới 1,4 m vé trẻ em</strong></span></li>
          <li><span class="rt-spec-ic" aria-hidden="true">🚡</span><span><small>Lịch cáp treo</small><strong>3 chuyến/ngày, 15–30 phút mỗi chiều</strong></span></li>
        </ul>
        <div class="rt-price-cta">
          <p style="margin:0"><small>Giá từ</small><strong>850.000 đ</strong></p>
          <a class="rt-btn" href="#chon-goi">Chọn gói vé &amp; Đặt ngay ▾</a>
        </div>
      </aside>
    </div>

    <!-- Bảng gói vé -->
    <section id="chon-goi" class="rt-packs" aria-labelledby="rt-packs-h">
      <h2 id="rt-packs-h">Chọn gói vé cáp treo Hòn Thơm</h2>
      <p>Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.</p>

      <article class="rt-pack" data-combo="Vé cáp treo 2 chiều" aria-labelledby="pk1-h">
        <div class="rt-pack-row">
          <div class="rt-pack-img"><img src="{{IMG:cau-hon-sunset-town-tru-cap-treo-hon-thom}}" alt="Cầu Hôn ở Sunset Town, phía sau là trụ cáp treo Hòn Thơm" width="800" height="599" loading="lazy"><span class="rt-pack-brand">Rooty Trip</span></div>
          <div class="rt-pack-copy">
            <div class="rt-pack-title"><h3 id="pk1-h">Vé cáp treo Hòn Thơm 2 chiều</h3><span class="rt-pack-tag">Chọn nhiều nhất</span></div>
            <p class="rt-pack-sum">Cáp treo khứ hồi + Aquatopia + Exotica Park + tặng vé Cầu Hôn và 1 đồ uống.</p>
            <button type="button" class="rt-more" aria-expanded="false" aria-controls="pk1-d">Chi tiết gói ▾</button>
          </div>
          <div class="rt-pack-side">
            <p class="rt-pack-price"><strong>850.000 đ</strong><span>Trẻ em: 700.000 đ</span><span class="rt-free">Dưới 1 m: miễn phí</span></p>
            <button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk1-b">Chọn gói</button>
          </div>
        </div>
        <div class="rt-pack-detail" id="pk1-d" hidden>
          <div><h4>Bao gồm</h4><ul><li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li><li>Vé vào công viên nước Aquatopia và Exotica Park</li><li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li></ul></div>
          <div><h4>Không bao gồm</h4><ul><li>Buffet trưa nhà hàng Mango</li><li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li><li>Ăn uống, chi phí cá nhân khác</li></ul></div>
          <div><h4>Cách sử dụng vé</h4><ul><li>Nhận mã QR qua email sau khi thanh toán</li><li>Quét mã tại cổng Ga Ánh Dương, chọn chuyến 09:30–11:30 hoặc 13:30–14:00</li><li>Giữ mã để quét ở lượt về từ ga Hòn Thơm</li></ul></div>
          <div class="rt-pack-ops"><h4>Thông tin vận hành &amp; quy định</h4><ul><li><strong>Cáp treo</strong> 3 chuyến mỗi ngày: sáng 09:30–11:30, trưa 13:30–14:00, chiều 15:30–17:30; mỗi chiều khoảng 15–30 phút.</li><li><strong>Trên đảo:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, bãi biển 09:30–16:00, buffet Mango 11:00–14:30.</li><li><strong>Vé Cầu Hôn</strong> (Sunset Town) vào từ 07:00 đến trước 17:30 hoặc sau 20:15.</li><li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li><li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li><li><strong>Không mang lên cabin:</strong> hành lý dài hơn 80 cm hoặc nặng hơn 30 kg, động vật, hàng cấm, vũ khí, thực phẩm nặng mùi hoặc đông lạnh, hoá chất, chất dễ cháy nổ.</li></ul></div>
        </div>
        <form class="rt-book" id="pk1-b" hidden novalidate>
          <div class="rt-book-grid">
            <div class="rt-book-card">
              <fieldset class="rt-dates-box">
                <legend><span aria-hidden="true">📅</span> Ngày sử dụng vé</legend>
                <div class="rt-dates">
                  <input type="date" class="rt-date-input" aria-label="Chọn ngày sử dụng" required>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Hôm nay</button>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Ngày mai</button>
                </div>
                <p class="rt-date-note" aria-live="polite">Chưa chọn ngày sử dụng.</p>
              </fieldset>
              <fieldset class="rt-qty-box">
                <legend class="rt-sr">Số lượng khách</legend>
                <div class="rt-qty" data-type="adult" data-price="850000" data-min="1" data-max="12">
                  <div class="rt-qty-info"><strong>Người lớn (từ 1,4 m)</strong><span>850.000 đ / vé</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 người lớn">−</button><output>1</output><button type="button" data-step="1" aria-label="Thêm 1 người lớn">+</button></div>
                </div>
                <div class="rt-qty" data-type="child" data-price="700000" data-min="0" data-max="12">
                  <div class="rt-qty-info"><strong>Trẻ em (1 m – dưới 1,4 m)</strong><span>700.000 đ / vé · dưới 1 m miễn phí</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 trẻ em">−</button><output>0</output><button type="button" data-step="1" aria-label="Thêm 1 trẻ em">+</button></div>
                </div>
              </fieldset>
            </div>
            <div class="rt-book-card rt-buyer">
              <div class="rt-field-2">
                <label><span class="rt-sr">Họ và tên khách đặt</span><input type="text" name="name" placeholder="Họ và tên khách đặt *" autocomplete="name" required></label>
                <label><span class="rt-sr">Số điện thoại nhận vé</span><input type="tel" name="phone" placeholder="Số điện thoại nhận vé *" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
              </div>
              <label><span class="rt-sr">Email nhận vé điện tử QR</span><input type="email" name="email" placeholder="Email nhận vé điện tử QR *" autocomplete="email" required></label>
              <div class="rt-total"><span>Tổng tiền thanh toán:</span><output aria-live="polite">850.000 đ</output></div>
              <button type="submit" class="rt-btn rt-pay">Thanh toán ngay (Chuyển khoản / Thẻ)</button>
              <div class="rt-preview" hidden><strong>Bản local · dữ liệu sẽ gửi sang checkout thật:</strong><br><code></code></div>
            </div>
          </div>
        </form>
      </article>

      <article class="rt-pack" data-combo="Vé cáp treo 2 chiều và Buffet trưa" aria-labelledby="pk2-h">
        <div class="rt-pack-row">
          <div class="rt-pack-img"><img src="{{IMG:buffet-nha-hang-mango-hon-thom}}" alt="Quầy buffet món nướng ở nhà hàng Mango, Hòn Thơm" width="800" height="533" loading="lazy"><span class="rt-pack-brand">Rooty Trip</span></div>
          <div class="rt-pack-copy">
            <div class="rt-pack-title"><h3 id="pk2-h">Combo cáp treo Hòn Thơm 2 chiều + buffet Mango</h3><span class="rt-pack-tag">Rẻ hơn mua lẻ 90.000 đ</span></div>
            <p class="rt-pack-sum">Cáp treo khứ hồi + Aquatopia + Exotica Park + buffet trưa Mango 11:00–14:30 + tặng vé Cầu Hôn.</p>
            <button type="button" class="rt-more" aria-expanded="false" aria-controls="pk2-d">Chi tiết gói ▾</button>
          </div>
          <div class="rt-pack-side">
            <p class="rt-pack-price"><strong>1.150.000 đ</strong><span>Trẻ em: 900.000 đ</span><span class="rt-free">Dưới 1 m: miễn phí</span></p>
            <button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk2-b">Chọn gói</button>
          </div>
        </div>
        <div class="rt-pack-detail" id="pk2-d" hidden>
          <div><h4>Bao gồm</h4><ul><li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li><li>Vé vào Aquatopia và Exotica Park</li><li>Buffet trưa nhà hàng Mango (11:00–14:30)</li><li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li></ul></div>
          <div><h4>Không bao gồm</h4><ul><li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li><li>Đồ uống gọi thêm, chi phí cá nhân khác</li></ul></div>
          <div><h4>Cách sử dụng vé</h4><ul><li>Nhận mã QR qua email sau khi thanh toán</li><li>Quét mã tại cổng Ga Ánh Dương; nên đi chuyến sáng 09:30–11:30 để kịp buffet</li><li>Đưa mã tại nhà hàng Mango, giữ mã để quét lượt về</li></ul></div>
          <div class="rt-pack-ops"><h4>Thông tin vận hành &amp; quy định</h4><ul><li><strong>Cáp treo</strong> 3 chuyến mỗi ngày: sáng 09:30–11:30, trưa 13:30–14:00, chiều 15:30–17:30; mỗi chiều khoảng 15–30 phút.</li><li><strong>Trên đảo:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, bãi biển 09:30–16:00, buffet Mango 11:00–14:30.</li><li><strong>Vé Cầu Hôn</strong> (Sunset Town) vào từ 07:00 đến trước 17:30 hoặc sau 20:15.</li><li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li><li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li><li><strong>Không mang lên cabin:</strong> hành lý dài hơn 80 cm hoặc nặng hơn 30 kg, động vật, hàng cấm, vũ khí, thực phẩm nặng mùi hoặc đông lạnh, hoá chất, chất dễ cháy nổ.</li></ul></div>
        </div>
        <form class="rt-book" id="pk2-b" hidden novalidate>
          <div class="rt-book-grid">
            <div class="rt-book-card">
              <fieldset class="rt-dates-box">
                <legend><span aria-hidden="true">📅</span> Ngày sử dụng vé</legend>
                <div class="rt-dates">
                  <input type="date" class="rt-date-input" aria-label="Chọn ngày sử dụng" required>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Hôm nay</button>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Ngày mai</button>
                </div>
                <p class="rt-date-note" aria-live="polite">Chưa chọn ngày sử dụng.</p>
              </fieldset>
              <fieldset class="rt-qty-box">
                <legend class="rt-sr">Số lượng khách</legend>
                <div class="rt-qty" data-type="adult" data-price="1150000" data-min="1" data-max="12">
                  <div class="rt-qty-info"><strong>Người lớn (từ 1,4 m)</strong><span>1.150.000 đ / vé</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 người lớn">−</button><output>1</output><button type="button" data-step="1" aria-label="Thêm 1 người lớn">+</button></div>
                </div>
                <div class="rt-qty" data-type="child" data-price="900000" data-min="0" data-max="12">
                  <div class="rt-qty-info"><strong>Trẻ em (1 m – dưới 1,4 m)</strong><span>900.000 đ / vé · dưới 1 m miễn phí</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 trẻ em">−</button><output>0</output><button type="button" data-step="1" aria-label="Thêm 1 trẻ em">+</button></div>
                </div>
              </fieldset>
            </div>
            <div class="rt-book-card rt-buyer">
              <div class="rt-field-2">
                <label><span class="rt-sr">Họ và tên khách đặt</span><input type="text" name="name" placeholder="Họ và tên khách đặt *" autocomplete="name" required></label>
                <label><span class="rt-sr">Số điện thoại nhận vé</span><input type="tel" name="phone" placeholder="Số điện thoại nhận vé *" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
              </div>
              <label><span class="rt-sr">Email nhận vé điện tử QR</span><input type="email" name="email" placeholder="Email nhận vé điện tử QR *" autocomplete="email" required></label>
              <div class="rt-total"><span>Tổng tiền thanh toán:</span><output aria-live="polite">1.150.000 đ</output></div>
              <button type="submit" class="rt-btn rt-pay">Thanh toán ngay (Chuyển khoản / Thẻ)</button>
              <div class="rt-preview" hidden><strong>Bản local · dữ liệu sẽ gửi sang checkout thật:</strong><br><code></code></div>
            </div>
          </div>
        </form>
      </article>

      <article class="rt-pack" data-combo="Combo vé Hòn Thơm 1 chiều + Buffet Mango" aria-labelledby="pk3-h">
        <div class="rt-pack-row">
          <div class="rt-pack-img"><img src="{{IMG:bai-bien-cat-trang-dao-hon-thom}}" alt="Bãi biển cát trắng có ô dù trên đảo Hòn Thơm" width="800" height="599" loading="lazy"><span class="rt-pack-brand">Rooty Trip</span></div>
          <div class="rt-pack-copy">
            <div class="rt-pack-title"><h3 id="pk3-h">Combo cáp treo Hòn Thơm 1 chiều + buffet Mango</h3><span class="rt-pack-tag">Cho khách đi tour cano</span></div>
            <p class="rt-pack-sum">Cáp treo 1 chiều + Aquatopia + Exotica Park + buffet trưa Mango + tặng vé Cầu Hôn.</p>
            <button type="button" class="rt-more" aria-expanded="false" aria-controls="pk3-d">Chi tiết gói ▾</button>
          </div>
          <div class="rt-pack-side">
            <p class="rt-pack-price"><strong>1.070.000 đ</strong><span>Trẻ em: 800.000 đ</span><span class="rt-free">Dưới 1 m: miễn phí</span></p>
            <button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk3-b">Chọn gói</button>
          </div>
        </div>
        <div class="rt-pack-detail" id="pk3-d" hidden>
          <div><h4>Bao gồm</h4><ul><li>Cáp treo 1 chiều từ đảo Hòn Thơm về Ga Ánh Dương <span class="rt-check">[CẦN KIỂM CHỨNG]</span></li><li>Vé vào Aquatopia và Exotica Park</li><li>Buffet trưa nhà hàng Mango (11:00–14:30)</li><li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li></ul></div>
          <div><h4>Không bao gồm</h4><ul><li>Cano hoặc phương tiện ra đảo Hòn Thơm</li><li>Đồ uống gọi thêm, chi phí cá nhân khác</li></ul></div>
          <div><h4>Cách sử dụng vé</h4><ul><li>Nhận mã QR qua email sau khi thanh toán</li><li>Đưa mã tại nhà hàng Mango trên đảo (11:00–14:30)</li><li>Quét mã tại ga Hòn Thơm, về đất liền chuyến 15:30–17:30</li></ul></div>
          <div class="rt-pack-ops"><h4>Thông tin vận hành &amp; quy định</h4><ul><li><strong>Cáp treo</strong> 3 chuyến mỗi ngày: sáng 09:30–11:30, trưa 13:30–14:00, chiều 15:30–17:30; mỗi chiều khoảng 15–30 phút.</li><li><strong>Trên đảo:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, bãi biển 09:30–16:00, buffet Mango 11:00–14:30.</li><li><strong>Vé Cầu Hôn</strong> (Sunset Town) vào từ 07:00 đến trước 17:30 hoặc sau 20:15.</li><li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li><li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li><li><strong>Không mang lên cabin:</strong> hành lý dài hơn 80 cm hoặc nặng hơn 30 kg, động vật, hàng cấm, vũ khí, thực phẩm nặng mùi hoặc đông lạnh, hoá chất, chất dễ cháy nổ.</li></ul></div>
        </div>
        <form class="rt-book" id="pk3-b" hidden novalidate>
          <div class="rt-book-grid">
            <div class="rt-book-card">
              <fieldset class="rt-dates-box">
                <legend><span aria-hidden="true">📅</span> Ngày sử dụng vé</legend>
                <div class="rt-dates">
                  <input type="date" class="rt-date-input" aria-label="Chọn ngày sử dụng" required>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Hôm nay</button>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Ngày mai</button>
                </div>
                <p class="rt-date-note" aria-live="polite">Chưa chọn ngày sử dụng.</p>
              </fieldset>
              <fieldset class="rt-qty-box">
                <legend class="rt-sr">Số lượng khách</legend>
                <div class="rt-qty" data-type="adult" data-price="1070000" data-min="1" data-max="12">
                  <div class="rt-qty-info"><strong>Người lớn (từ 1,4 m)</strong><span>1.070.000 đ / vé</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 người lớn">−</button><output>1</output><button type="button" data-step="1" aria-label="Thêm 1 người lớn">+</button></div>
                </div>
                <div class="rt-qty" data-type="child" data-price="800000" data-min="0" data-max="12">
                  <div class="rt-qty-info"><strong>Trẻ em (1 m – dưới 1,4 m)</strong><span>800.000 đ / vé · dưới 1 m miễn phí</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 trẻ em">−</button><output>0</output><button type="button" data-step="1" aria-label="Thêm 1 trẻ em">+</button></div>
                </div>
              </fieldset>
            </div>
            <div class="rt-book-card rt-buyer">
              <div class="rt-field-2">
                <label><span class="rt-sr">Họ và tên khách đặt</span><input type="text" name="name" placeholder="Họ và tên khách đặt *" autocomplete="name" required></label>
                <label><span class="rt-sr">Số điện thoại nhận vé</span><input type="tel" name="phone" placeholder="Số điện thoại nhận vé *" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
              </div>
              <label><span class="rt-sr">Email nhận vé điện tử QR</span><input type="email" name="email" placeholder="Email nhận vé điện tử QR *" autocomplete="email" required></label>
              <div class="rt-total"><span>Tổng tiền thanh toán:</span><output aria-live="polite">1.070.000 đ</output></div>
              <button type="submit" class="rt-btn rt-pay">Thanh toán ngay (Chuyển khoản / Thẻ)</button>
              <div class="rt-preview" hidden><strong>Bản local · dữ liệu sẽ gửi sang checkout thật:</strong><br><code></code></div>
            </div>
          </div>
        </form>
      </article>

      <article class="rt-pack" data-combo="Vé Buffet trưa nhà hàng Mango (Hòn Thơm, 11:00–14:30)" aria-labelledby="pk4-h">
        <div class="rt-pack-row">
          <div class="rt-pack-img"><img src="{{IMG:duong-truot-nuoc-aquatopia-hon-thom}}" alt="Đường trượt nước nhiều làn ở công viên nước Aquatopia, Hòn Thơm" width="800" height="533" loading="lazy"><span class="rt-pack-brand">Rooty Trip</span></div>
          <div class="rt-pack-copy">
            <div class="rt-pack-title"><h3 id="pk4-h">Vé buffet trưa nhà hàng Mango (Hòn Thơm)</h3><span class="rt-pack-tag">Chỉ buffet</span></div>
            <p class="rt-pack-sum">Buffet trưa trên đảo Hòn Thơm, phục vụ 11:00–14:30. Không gồm cáp treo và vé vui chơi.</p>
            <button type="button" class="rt-more" aria-expanded="false" aria-controls="pk4-d">Chi tiết gói ▾</button>
          </div>
          <div class="rt-pack-side">
            <p class="rt-pack-price"><strong>390.000 đ</strong><span>Trẻ em: 290.000 đ</span><span class="rt-free">Dưới 1 m: miễn phí</span></p>
            <button type="button" class="rt-choose" aria-expanded="false" aria-controls="pk4-b">Chọn gói</button>
          </div>
        </div>
        <div class="rt-pack-detail" id="pk4-d" hidden>
          <div><h4>Bao gồm</h4><ul><li>1 suất buffet trưa nhà hàng Mango (11:00–14:30)</li></ul></div>
          <div><h4>Không bao gồm</h4><ul><li>Cáp treo Hòn Thơm</li><li>Vé vào Aquatopia và Exotica Park</li><li>Đồ uống gọi thêm</li></ul></div>
          <div><h4>Cách sử dụng vé</h4><ul><li>Dành cho khách đã có vé cáp treo hoặc đã ra đảo bằng cano</li><li>Đưa mã QR tại nhà hàng Mango trong giờ 11:00–14:30</li></ul></div>
          <div class="rt-pack-ops"><h4>Thông tin vận hành &amp; quy định</h4><ul><li><strong>Buffet Mango</strong> phục vụ 11:00–14:30 trên đảo Hòn Thơm.</li><li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li><li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li></ul></div>
        </div>
        <form class="rt-book" id="pk4-b" hidden novalidate>
          <div class="rt-book-grid">
            <div class="rt-book-card">
              <fieldset class="rt-dates-box">
                <legend><span aria-hidden="true">📅</span> Ngày sử dụng vé</legend>
                <div class="rt-dates">
                  <input type="date" class="rt-date-input" aria-label="Chọn ngày sử dụng" required>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Hôm nay</button>
                  <button type="button" class="rt-date-pill" aria-pressed="false">Ngày mai</button>
                </div>
                <p class="rt-date-note" aria-live="polite">Chưa chọn ngày sử dụng.</p>
              </fieldset>
              <fieldset class="rt-qty-box">
                <legend class="rt-sr">Số lượng khách</legend>
                <div class="rt-qty" data-type="adult" data-price="390000" data-min="1" data-max="12">
                  <div class="rt-qty-info"><strong>Người lớn (từ 1,4 m)</strong><span>390.000 đ / vé</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 người lớn">−</button><output>1</output><button type="button" data-step="1" aria-label="Thêm 1 người lớn">+</button></div>
                </div>
                <div class="rt-qty" data-type="child" data-price="290000" data-min="0" data-max="12">
                  <div class="rt-qty-info"><strong>Trẻ em (1 m – dưới 1,4 m)</strong><span>290.000 đ / vé · dưới 1 m miễn phí</span></div>
                  <div class="rt-step"><button type="button" data-step="-1" aria-label="Bớt 1 trẻ em">−</button><output>0</output><button type="button" data-step="1" aria-label="Thêm 1 trẻ em">+</button></div>
                </div>
              </fieldset>
            </div>
            <div class="rt-book-card rt-buyer">
              <div class="rt-field-2">
                <label><span class="rt-sr">Họ và tên khách đặt</span><input type="text" name="name" placeholder="Họ và tên khách đặt *" autocomplete="name" required></label>
                <label><span class="rt-sr">Số điện thoại nhận vé</span><input type="tel" name="phone" placeholder="Số điện thoại nhận vé *" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
              </div>
              <label><span class="rt-sr">Email nhận vé điện tử QR</span><input type="email" name="email" placeholder="Email nhận vé điện tử QR *" autocomplete="email" required></label>
              <div class="rt-total"><span>Tổng tiền thanh toán:</span><output aria-live="polite">390.000 đ</output></div>
              <button type="submit" class="rt-btn rt-pay">Thanh toán ngay (Chuyển khoản / Thẻ)</button>
              <div class="rt-preview" hidden><strong>Bản local · dữ liệu sẽ gửi sang checkout thật:</strong><br><code></code></div>
            </div>
          </div>
        </form>
      </article>
      <p class="rt-src">Giá niêm yết theo bảng giá Sun World: cáp treo áp dụng từ 01/01/2026, buffet Mango lẻ từ 13/11/2026. Giờ vận hành và quy định theo trang sản phẩm rootytrip.com, đối chiếu 04/12/2026.</p>
    </section>

    <section class="rt-faq" aria-labelledby="rt-faq-h">
      <h2 id="rt-faq-h">Câu hỏi thường gặp về vé cáp treo Hòn Thơm</h2>
      <details class="rt-acc">
        <summary><h3>Vé cáp treo Hòn Thơm bao nhiêu tiền?</h3></summary>
        <div class="rt-acc-body"><p>Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em cao 1 m đến dưới 1,4 m (bảng giá Sun World áp dụng từ 01/01/2026). Combo 2 chiều kèm buffet trưa Mango giá 1.150.000 đ người lớn, 900.000 đ trẻ em.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Vé cáp treo Hòn Thơm có gồm công viên nước Aquatopia không?</h3></summary>
        <div class="rt-acc-body"><p>Có. Cả 3 gói có cáp treo đều gồm vé vào công viên nước Aquatopia và Exotica Park trên đảo Hòn Thơm. Riêng vé buffet Mango lẻ chỉ có bữa trưa, không gồm cáp treo hay vé vui chơi.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Cáp treo Hòn Thơm chạy mấy chuyến mỗi ngày?</h3></summary>
        <div class="rt-acc-body"><p>Cáp treo Hòn Thơm chạy 3 chuyến mỗi ngày giữa Ga Ánh Dương (An Thới) và đảo Hòn Thơm: chuyến sáng 09:30–11:30, chuyến trưa 13:30–14:00 và chuyến chiều 15:30–17:30. Mỗi chiều đi khoảng 15–30 phút.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Vé cáp treo Hòn Thơm có hoàn, huỷ hoặc đổi ngày được không?</h3></summary>
        <div class="rt-acc-body"><p>Không. Sau khi thanh toán, vé cáp treo Hòn Thơm không đổi loại vé hay ngày sử dụng và huỷ tính phí 100%. Nếu Sun World huỷ vì bất khả kháng như thời tiết hoặc sự cố, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Nên đi chuyến cáp treo Hòn Thơm nào?</h3></summary>
        <div class="rt-acc-body"><p>Đi chuyến sáng (09:30–11:30) để có đủ thời gian chơi Aquatopia, Exotica Park và ăn trưa, rồi về chuyến chiều (15:30–17:30). Vé Cầu Hôn tặng kèm dùng được trước 17:30 hoặc sau 20:15, nên muốn lên cầu trong ngày thì về chuyến chiều sớm.</p></div>
      </details>
      <details class="rt-acc">
        <summary><h3>Ga cáp treo Hòn Thơm ở đâu?</h3></summary>
        <div class="rt-acc-body"><p>Ga đi của cáp treo Hòn Thơm là Ga Ánh Dương ở An Thới, Nam đảo Phú Quốc, thuộc khu Sunset Town. Vé không gồm xe đưa đón đến ga.</p></div>
      </details>
    </section>
  </div>
</main>
RTVTQ
		);
		// Khối ẩn cho JS đặt vé của theme (default.js) + popup xác nhận đơn
		?>
<div class="rt-theme-bridge" hidden>
	<input type="hidden" class="m-product-id-default" value="<?php echo (int) $id; ?>">
	<div class="m-tour-class" data-no-price="Liên hệ" data-currency="đ" data-purchased="">
		<input type="text" class="m-date-start" value="">
		<input type="number" class="m-quantity-people" value="1">
		<input type="number" class="m-quantity-child" value="0">
		<span class="price-main-combo" data-price_total=""></span>
		<div class="spc-item active"><p class="text m-tour" data-price="" data-price-child="" data-price-surcharge="" data-note-type="" data-price-old=""></p></div>
		<a href="javascript:;" class="m-contact-product" data-action="checkout" data-submit-button="Xác nhận thông tin"></a>
	</div>
</div>
		<?php
		$popup = <<<'RTVTQ'
<div class="popup m-buy-product-popup" data-product-type="ticket">
    <div class="container">
        <div class="popup-con">
            <div class="popup-wr">
                <div class="popup-w">
                    <div class="tour-wrapper">
                        <h2 class="t-title-four mb-24" data-aos="fade-down-cus">
                            Nhập thông tin để hoàn tất đặt tour                        </h2>

                        <div class="dnor side">
                            <div class="dnor-item side-nine">
                                <div class="tour-form">

{{CF7}}
                                </div>
                            </div>

                            <div class="dnor-item side-three">
                                <div class="side-fixed">
                                    <div class="side-fixed-wrap">
                                        <div class="sidebar">
                                            <div class="sidebar-block" data-aos="flip-right">
                                                <div class="sidebar-wrap sidebar-shadown">
                                                    <div class="all">
                                                        <h3 class="t-title-four mb-16 f-mid voucher-title">
                                                            Thông tin đặt tour                                                        </h3>

                                                        <div class="all-block">
                                                            <div class="cmini-item">
                                                                <div class="cmini-img">
                                                                    {{THUMB}}
                                                                </div>
                                                                <div class="cmini-content">
                                                                    <h3 class="cmini-name">{{TITLE}}</h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="all-block">
                                                            <div class="all-fl mb-8s quantity-people">
                                                                <p class="t14">
                                                                    Người lớn                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-people"></p>
                                                            </div>

                                                            <div class="all-fl mb-8s m-quantity-child-1" style="display:none;">
                                                                <p class="t14">
                                                                    Trẻ em                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-child"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block m-surcharge-hotel" style="display:none;">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Tổng phụ thu                                                                </p>
                                                                <p class="t14 fw-7 price-sub surcharge-price-main"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block date-hotel">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Ngày khởi hành                                                                </p>
                                                                <p class="t14 fw-7 m-start-date"></p>
                                                            </div>
                                                        </div>

                                                                                                                    <div class="all-block type-combo" style="display:none;">
                                                                <div class="all-fl mb-8s">
                                                                    <p class="t14">
                                                                        Loại tour                                                                    </p>
                                                                    <p class="t14 fw-7 m-type-combo"></p>
                                                                </div>
                                                            </div>

                                                        <div class="all-block total-order">
                                                            <p class="all-title fw-7 mb-8">
                                                                Tổng tiền                                                            </p>
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14 all-price price m-total-price"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="side-close">
                                        <i class="fas fa-times close icon"></i>
                                    </div>
                                </div>

                                <div class="side-open">
                                    <div class="side-open-wrap">
                                        <i class="fas fa-angle-left icon"></i>
                                    </div>
                                </div>

                                <div class="side-overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="popup-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
    </div>
</div>



RTVTQ;
		echo strtr( $popup, array(
			'{{CF7}}'   => do_shortcode( '[contact-form-7 id="66867"]' ),
			'{{TITLE}}' => esc_html( get_the_title( $id ) ),
			'{{THUMB}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
		) );
	}
	?>
<style id="rt-ticket-css">
<?php echo <<<'RTVTQ'
/* Rooty Trip · Hệ thống trang Vé tham quan (bản local 12/2026)
   Mọi quy tắc đều bọc trong .rt-ticket-catalog hoặc .rt-ticket-detail
   để không đụng header, footer, menu của theme monatheme. */

.rt-ticket-catalog,
.rt-ticket-detail {
  --rt-dk: #1e6b5d;
  --rt-dk-2: #164f45;
  --rt-soft: #e9f3f0;
  --rt-tint: #f5faf8;
  --rt-o: #ff6600;   /* cam chủ đạo rootytrip.com (--o) */
  --rt-o-2: #e65c00;
  --rt-ink: #17201d;
  --rt-muted: #5d6b66;
  --rt-line: #dfe6e3;
  --rt-bg: #f7f9f8;
  --rt-r: 14px;
  --rt-shadow: 0 2px 10px rgba(23, 32, 29, .06);
  --rt-shadow-2: 0 10px 28px rgba(23, 32, 29, .10);
  color: var(--rt-ink);
  background: var(--rt-bg);
  font-size: 15px;
  line-height: 1.6;
  padding-bottom: 48px;
}

.rt-ticket-catalog *,
.rt-ticket-detail * { box-sizing: border-box; }

.rt-ticket-catalog img,
.rt-ticket-detail img { display: block; max-width: 100%; }

.rt-ticket-catalog button,
.rt-ticket-detail button,
.rt-ticket-catalog input,
.rt-ticket-detail input,
.rt-ticket-catalog select { font: inherit; color: inherit; }

.rt-ticket-catalog button,
.rt-ticket-detail button { cursor: pointer; }

.rt-ticket-catalog .rt-wrap,
.rt-ticket-detail .rt-wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; }

.rt-ticket-catalog .rt-crumb,
.rt-ticket-detail .rt-crumb { font-size: 13px; color: var(--rt-muted); padding: 14px 0 6px; }

.rt-ticket-catalog .rt-crumb a,
.rt-ticket-detail .rt-crumb a { color: inherit; text-decoration: none; }

.rt-ticket-catalog .rt-crumb a:hover,
.rt-ticket-detail .rt-crumb a:hover { color: var(--rt-dk); }

.rt-ticket-catalog .rt-check,
.rt-ticket-detail .rt-check { background: #fff4c2; padding: 0 4px; border-radius: 4px; font-size: .9em; }

/* ============ TRANG DANH MỤC ============ */

/* Banner nền xanh có ảnh */
.rt-ticket-catalog .rt-hero {
  position: relative; overflow: hidden; color: #fff;
  background: #065749; padding: 8px 0 64px;
}

.rt-ticket-catalog .rt-hero-bg {
  position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
}

.rt-ticket-catalog .rt-hero::after {
  content: ""; position: absolute; inset: 0;
  background: linear-gradient(100deg, rgba(6, 60, 50, .94) 0%, rgba(6, 87, 73, .82) 50%, rgba(41, 150, 131, .45) 100%);
}

.rt-ticket-catalog .rt-hero-in { position: relative; z-index: 1; }

.rt-ticket-catalog .rt-hero .rt-crumb { color: rgba(255, 255, 255, .85); }

.rt-ticket-catalog .rt-hero .rt-crumb a:hover { color: #fff; }

.rt-ticket-catalog .rt-hero h1 {
  font-size: clamp(26px, 3.4vw, 36px); line-height: 1.2; color: #fff; margin: 6px 0 12px;
}

.rt-ticket-catalog .rt-lead { max-width: 760px; color: rgba(255, 255, 255, .93); margin: 0; font-size: 15px; }

.rt-ticket-catalog .rt-filter {
  margin-top: -40px;
  position: sticky;
  top: 0;
  z-index: 5;
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) auto minmax(0, .8fr);
  gap: 10px;
  align-items: center;
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  box-shadow: var(--rt-shadow);
  padding: 12px;
  margin-bottom: 14px;
}

.rt-ticket-catalog .rt-search { position: relative; }

.rt-ticket-catalog .rt-search input,
.rt-ticket-catalog .rt-sort {
  width: 100%;
  min-height: 44px;
  border: 1px solid var(--rt-line);
  border-radius: 10px;
  background: var(--rt-bg);
  padding: 0 12px;
}

.rt-ticket-catalog .rt-search input { padding-left: 38px; }

.rt-ticket-catalog .rt-search svg {
  position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
  width: 18px; height: 18px; color: var(--rt-muted);
}

.rt-ticket-catalog .rt-search input:focus,
.rt-ticket-catalog .rt-sort:focus { outline: 2px solid var(--rt-dk); outline-offset: 1px; background: #fff; }

.rt-ticket-catalog .rt-chips { display: flex; gap: 6px; flex-wrap: wrap; }

.rt-ticket-catalog .rt-chip {
  min-height: 40px;
  padding: 0 14px;
  border-radius: 999px;
  border: 1px solid var(--rt-line);
  background: #fff;
  font-size: 14px;
  font-weight: 600;
  white-space: nowrap;
}

.rt-ticket-catalog .rt-chip[aria-pressed="true"] { background: var(--rt-dk); border-color: var(--rt-dk); color: #fff; }

.rt-ticket-catalog .rt-count { font-size: 13px; color: var(--rt-muted); margin: 0 0 12px; }

.rt-ticket-catalog .rt-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  list-style: none;
  padding: 0;
  margin: 0 0 40px;
}

.rt-ticket-catalog .rt-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  overflow: hidden;
  box-shadow: var(--rt-shadow);
  color: inherit;
  text-decoration: none;
  transition: transform .2s ease, box-shadow .2s ease;
}

.rt-ticket-catalog .rt-card:hover { transform: translateY(-3px); box-shadow: var(--rt-shadow-2); }

.rt-ticket-catalog .rt-card-img { position: relative; aspect-ratio: 16 / 10; background: var(--rt-soft); overflow: hidden; }

.rt-ticket-catalog .rt-card-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-catalog .rt-badge {
  position: absolute; left: 10px; top: 10px;
  background: rgba(23, 32, 29, .78); color: #fff;
  font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
}

.rt-ticket-catalog .rt-card-body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }

.rt-ticket-catalog .rt-card-body h2 { font-size: 18px; font-weight: 800; line-height: 1.3; margin: 0 0 6px; }

.rt-ticket-catalog .rt-tags { display: flex; flex-wrap: wrap; gap: 4px; margin: 0 0 8px; }

.rt-ticket-catalog .rt-tag {
  background: #c6efa8; color: #1f4d12; font-size: 13px; font-weight: 600;
  padding: 2px 7px; border-radius: 4px; line-height: 1.4;
}

.rt-ticket-catalog .rt-sr,
.rt-ticket-detail .rt-sr {
  position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap;
}

.rt-ticket-catalog .rt-hot {
  position: absolute; right: 10px; top: 10px;
  background: #f5a00b; color: #fff; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 999px;
}

.rt-ticket-catalog .rt-cat { margin: 0 0 4px; font-size: 13px; font-weight: 700; color: #3c4844; }

.rt-ticket-catalog .rt-perk { margin: 0; font-size: 14px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-card-foot {
  display: flex; align-items: flex-end; justify-content: space-between; gap: 10px;
  padding: 12px 16px 14px; border-top: 1px solid #eef2f0; background: #fbfcfb;
}

.rt-ticket-catalog .rt-from { margin: 0; }

.rt-ticket-catalog .rt-from small { display: block; font-size: 13px; color: var(--rt-muted); }

.rt-ticket-catalog .rt-from strong { font-size: 24px; font-weight: 800; color: var(--rt-o); line-height: 1.2; }

.rt-ticket-catalog .rt-card-cta {
  padding: 9px 15px; border-radius: 10px; background: #fff; color: var(--rt-dk-2);
  border: 1px solid var(--rt-dk-2); font-weight: 700; font-size: 14px; white-space: nowrap;
  transition: background .2s, color .2s;
}

.rt-ticket-catalog .rt-card:hover .rt-card-cta,
.rt-ticket-catalog .rt-card:focus-visible .rt-card-cta { background: var(--rt-dk-2); color: #fff; }

.rt-ticket-catalog .rt-empty { padding: 24px; text-align: center; background: #fff; border-radius: var(--rt-r); border: 1px dashed var(--rt-line); }

.rt-ticket-catalog .rt-seo,
.rt-ticket-catalog .rt-faq,
.rt-ticket-detail .rt-faq {
  background: #fff;
  border: 1px solid var(--rt-line);
  border-radius: var(--rt-r);
  box-shadow: var(--rt-shadow);
  padding: 22px 24px;
  margin-bottom: 22px;
}

.rt-ticket-catalog .rt-seo h2,
.rt-ticket-catalog .rt-faq h2,
.rt-ticket-detail .rt-faq h2 { font-size: 21px; line-height: 1.3; margin: 0 0 12px; }

.rt-ticket-catalog .rt-seo h3 { font-size: 17px; margin: 18px 0 6px; }

.rt-ticket-catalog .rt-seo p { margin: 0 0 10px; color: #34413c; }

.rt-ticket-catalog .rt-seo table { width: 100%; border-collapse: collapse; font-size: 14px; margin: 6px 0 10px; }

.rt-ticket-catalog .rt-seo th,
.rt-ticket-catalog .rt-seo td { border: 1px solid var(--rt-line); padding: 8px 10px; text-align: left; vertical-align: top; }

.rt-ticket-catalog .rt-seo th { background: var(--rt-tint); }

.rt-ticket-catalog .rt-table-scroll { overflow-x: auto; }

.rt-ticket-catalog .rt-src,
.rt-ticket-detail .rt-src { font-size: 12.5px; color: var(--rt-muted); }

/* Accordion dùng <details> cho FAQ và khối vận hành */
.rt-ticket-catalog .rt-acc,
.rt-ticket-detail .rt-acc { border: 1px solid var(--rt-line); border-radius: 12px; margin-bottom: 10px; background: var(--rt-bg); overflow: hidden; }

.rt-ticket-catalog .rt-acc summary,
.rt-ticket-detail .rt-acc summary {
  list-style: none; cursor: pointer; padding: 13px 44px 13px 16px; position: relative;
  font-weight: 700; color: var(--rt-ink);
}

.rt-ticket-catalog .rt-acc summary::-webkit-details-marker,
.rt-ticket-detail .rt-acc summary::-webkit-details-marker { display: none; }

.rt-ticket-catalog .rt-acc summary::after,
.rt-ticket-detail .rt-acc summary::after {
  content: ""; position: absolute; right: 18px; top: 50%; width: 9px; height: 9px;
  border-right: 2px solid currentColor; border-bottom: 2px solid currentColor;
  transform: translateY(-70%) rotate(45deg); transition: transform .2s;
}

.rt-ticket-catalog .rt-acc[open] summary::after,
.rt-ticket-detail .rt-acc[open] summary::after { transform: translateY(-30%) rotate(-135deg); }

.rt-ticket-catalog .rt-acc summary h3,
.rt-ticket-detail .rt-acc summary h3 { display: inline; font-size: 15.5px; margin: 0; }

.rt-ticket-catalog .rt-acc-body,
.rt-ticket-detail .rt-acc-body { padding: 12px 16px 14px; background: #fff; border-top: 1px solid var(--rt-line); font-size: 14.5px; }

.rt-ticket-catalog .rt-acc-body p,
.rt-ticket-detail .rt-acc-body p { margin: 0 0 8px; }

.rt-ticket-catalog .rt-acc-body ul,
.rt-ticket-detail .rt-acc-body ul { margin: 0 0 8px; padding-left: 20px; }

.rt-ticket-catalog .rt-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 22px; }

.rt-ticket-catalog .rt-trust-card {
  display: flex; gap: 12px; align-items: flex-start;
  background: #fff; border: 1px solid var(--rt-line); border-radius: var(--rt-r); padding: 18px;
}

.rt-ticket-catalog .rt-trust-ic {
  flex: 0 0 42px; height: 42px; border-radius: 11px; background: var(--rt-soft); color: var(--rt-dk);
  display: grid; place-items: center;
}

.rt-ticket-catalog .rt-trust-ic svg { width: 22px; height: 22px; }

.rt-ticket-catalog .rt-trust-card h3 { font-size: 15.5px; margin: 0 0 4px; }

.rt-ticket-catalog .rt-trust-card p { margin: 0; font-size: 13.5px; color: var(--rt-muted); }

/* ============ TRANG CHI TIẾT VÉ ============ */

.rt-ticket-detail .rt-top { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 24px; align-items: start; margin-top: 6px; }

.rt-ticket-detail .rt-box { background: #fff; border: 1px solid var(--rt-line); border-radius: var(--rt-r); box-shadow: var(--rt-shadow); padding: 16px; }

.rt-ticket-detail .rt-gal-main { position: relative; aspect-ratio: 16 / 10; border-radius: 11px; overflow: hidden; background: var(--rt-soft); margin: 0; }

.rt-ticket-detail .rt-gal-main img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-gal-main figcaption {
  position: absolute; left: 0; right: 0; bottom: 0; padding: 18px 12px 8px;
  font-size: 13px; color: #fff; background: linear-gradient(transparent, rgba(0,0,0,.55));
}

.rt-ticket-detail .rt-gal-count {
  position: absolute; right: 10px; top: 10px; background: rgba(23,32,29,.75); color: #fff;
  font-size: 12px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
}

.rt-ticket-detail .rt-gal-nav {
  position: absolute; top: 50%; transform: translateY(-50%); width: 38px; height: 38px;
  border-radius: 50%; border: 0; background: rgba(255,255,255,.88); font-size: 20px; line-height: 1;
}

.rt-ticket-detail .rt-gal-main img { cursor: zoom-in; }

.rt-ticket-detail .rt-pack-img img { cursor: zoom-in; }

.rt-ticket-detail .rt-pack-row { cursor: pointer; }

/* Xem ảnh toàn màn hình */
.rt-ticket-detail .rt-lightbox {
  width: 100vw; height: 100vh; max-width: none; max-height: none; margin: 0; padding: 0; border: 0;
  background: rgba(8, 14, 12, .94); color: #fff;
}

.rt-ticket-detail .rt-lightbox[open] { display: grid; place-items: center; }

.rt-ticket-detail .rt-lightbox::backdrop { background: rgba(0, 0, 0, .6); }

.rt-ticket-detail .rt-lightbox figure { margin: 0; max-width: calc(100vw - 120px); text-align: center; }

.rt-ticket-detail .rt-lightbox img { max-width: 100%; max-height: calc(100vh - 90px); object-fit: contain; border-radius: 8px; margin: 0 auto; }

.rt-ticket-detail .rt-lightbox figcaption { margin-top: 10px; font-size: 14px; opacity: .9; }

.rt-ticket-detail .rt-lb-close,
.rt-ticket-detail .rt-lb-nav {
  position: fixed; border: 0; border-radius: 50%; width: 46px; height: 46px;
  background: rgba(255, 255, 255, .16); color: #fff; font-size: 28px; line-height: 1;
}

.rt-ticket-detail .rt-lb-close { top: 14px; right: 14px; }

.rt-ticket-detail .rt-lb-prev { left: 14px; top: 50%; transform: translateY(-50%); }

.rt-ticket-detail .rt-lb-next { right: 14px; top: 50%; transform: translateY(-50%); }

.rt-ticket-detail .rt-lb-close:hover,
.rt-ticket-detail .rt-lb-nav:hover { background: rgba(255, 255, 255, .3); }

.rt-ticket-detail .rt-lightbox.is-single .rt-lb-nav { display: none; }

.rt-ticket-detail .rt-gal-prev { left: 10px; }
.rt-ticket-detail .rt-gal-next { right: 10px; }

.rt-ticket-detail .rt-thumbs { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 8px; margin-top: 10px; }

.rt-ticket-detail .rt-thumb {
  aspect-ratio: 4 / 3; padding: 0; border: 2px solid transparent; border-radius: 8px; overflow: hidden;
  background: var(--rt-soft); opacity: .7;
}

.rt-ticket-detail .rt-thumb img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-thumb[aria-current="true"],
.rt-ticket-detail .rt-thumb:hover { border-color: var(--rt-dk); opacity: 1; }

.rt-ticket-detail .rt-summary { position: sticky; top: 16px; }

.rt-ticket-detail .rt-left { display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; min-width: 0; }

.rt-ticket-detail .rt-highlights h2 { font-size: 18px; margin: 0 0 12px; }

.rt-ticket-detail .rt-hl { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; font-size: 14.5px; color: #34413c; }

.rt-ticket-detail .rt-hl li { padding-left: 24px; position: relative; }

.rt-ticket-detail .rt-hl li::before { content: "✓"; position: absolute; left: 2px; color: #10b981; font-weight: 800; }

.rt-ticket-detail .rt-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; align-items: center; font-size: 13px; margin-bottom: 8px; }

.rt-ticket-detail .rt-rating { background: #fef3c7; color: #b45309; font-weight: 800; padding: 3px 9px; border-radius: 6px; }

.rt-ticket-detail .rt-muted { color: var(--rt-muted); font-weight: 600; }

.rt-ticket-detail .rt-dot { color: var(--rt-muted); }

.rt-ticket-detail .rt-place { color: var(--rt-dk); font-weight: 700; }

.rt-ticket-detail h1 { font-size: clamp(22px, 2.6vw, 27px); line-height: 1.3; margin: 0 0 10px; }

.rt-ticket-detail .rt-answer { margin: 0 0 14px; color: #34413c; }

.rt-ticket-detail .rt-specs { list-style: none; margin: 0 0 16px; padding: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

.rt-ticket-detail .rt-specs li {
  display: flex; gap: 10px; align-items: flex-start;
  background: var(--rt-bg); border: 1px solid #eef2f0; border-radius: 10px; padding: 10px 12px;
}

.rt-ticket-detail .rt-spec-ic { font-size: 18px; line-height: 1.2; }

.rt-ticket-detail .rt-specs small { display: block; font-size: 12px; color: var(--rt-muted); }

.rt-ticket-detail .rt-specs strong { display: block; font-size: 13.5px; line-height: 1.4; }

.rt-ticket-detail .rt-price-cta {
  display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
  background: var(--rt-tint); border: 1px solid #cfe2dc; border-radius: 12px; padding: 14px;
}

.rt-ticket-detail .rt-price-cta small { display: block; font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-price-cta strong { font-size: 25px; color: var(--rt-o); line-height: 1.2; }

.rt-ticket-detail .rt-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  min-height: 46px; padding: 0 18px; border-radius: 11px; border: 0;
  background: var(--rt-o); color: #fff; font-weight: 800; text-decoration: none;
}

.rt-ticket-detail .rt-btn:hover { background: var(--rt-o-2); }

.rt-ticket-detail .rt-btn[disabled] { background: #b9c2bf; cursor: not-allowed; }

/* Bảng gói */
.rt-ticket-detail .rt-packs { scroll-margin-top: 16px; margin: 6px 0 22px; }

.rt-ticket-detail .rt-packs > h2 { font-size: 22px; margin: 0 0 4px; }

.rt-ticket-detail .rt-packs > p { margin: 0 0 14px; color: var(--rt-muted); font-size: 14px; }

.rt-ticket-detail .rt-pack {
  background: #fff; border: 1.5px solid var(--rt-line); border-radius: var(--rt-r);
  margin-bottom: 14px; overflow: hidden; transition: border-color .2s, box-shadow .2s;
}

.rt-ticket-detail .rt-pack.is-active { border-color: var(--rt-dk); box-shadow: 0 8px 22px rgba(30,107,93,.10); }

.rt-ticket-detail .rt-pack-row { display: grid; grid-template-columns: 150px minmax(0, 1fr) auto; gap: 18px; padding: 18px 20px; align-items: center; }

.rt-ticket-detail .rt-pack-img { position: relative; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; background: var(--rt-soft); }

.rt-ticket-detail .rt-pack-img img { width: 100%; height: 100%; object-fit: cover; }

.rt-ticket-detail .rt-pack-brand {
  position: absolute; left: 7px; top: 7px; background: rgba(23, 32, 29, .75); color: #fff;
  font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px;
}

.rt-ticket-detail .rt-pack-title { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; margin-bottom: 6px; }

.rt-ticket-detail .rt-pack h3 { font-size: 17px; line-height: 1.35; margin: 0; }

.rt-ticket-detail .rt-pack-tag { font-size: 12px; font-weight: 700; color: var(--rt-o-2); background: #fff4e8; border: 1px solid #ffe0c2; border-radius: 6px; padding: 2px 8px; }

.rt-ticket-detail .rt-pack-sum { margin: 0 0 8px; font-size: 14px; color: #475451; }

.rt-ticket-detail .rt-more { border: 0; background: none; padding: 2px 0; color: var(--rt-ink); font-weight: 700; font-size: 14px; }

.rt-ticket-detail .rt-pack-side { display: flex; align-items: center; gap: 18px; }

.rt-ticket-detail .rt-pack-price { margin: 0; text-align: right; }

.rt-ticket-detail .rt-pack-price strong { display: block; font-size: 21px; color: var(--rt-dk-2); line-height: 1.2; }

.rt-ticket-detail .rt-pack-price span { display: block; font-size: 12.5px; color: var(--rt-muted); margin-top: 2px; }

.rt-ticket-detail .rt-pack-price .rt-free { color: var(--rt-ink); font-weight: 600; }

.rt-ticket-detail .rt-choose {
  min-height: 44px; padding: 0 22px; white-space: nowrap; border-radius: 10px; border: 1.5px solid var(--rt-dk);
  background: var(--rt-soft); color: var(--rt-dk); font-weight: 800;
}

.rt-ticket-detail .rt-pack.is-active .rt-choose,
.rt-ticket-detail .rt-choose:hover { background: var(--rt-dk); color: #fff; }

.rt-ticket-detail .rt-pack-detail {
  display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px;
  margin: 0 16px 16px; padding: 14px; background: var(--rt-bg); border: 1px solid var(--rt-line); border-radius: 12px; font-size: 14px;
}

.rt-ticket-detail .rt-pack-detail[hidden] { display: none; }

.rt-ticket-detail .rt-pack-detail h4 { font-size: 14px; margin: 0 0 6px; }

.rt-ticket-detail .rt-pack-detail ul { margin: 0; padding-left: 18px; color: #3c4844; }

.rt-ticket-detail .rt-pack-detail li { margin-bottom: 4px; }

.rt-ticket-detail .rt-pack-ops { grid-column: 1 / -1; background: #fff; border: 1px solid #cfe2dc; border-radius: 10px; padding: 12px 14px; }

.rt-ticket-detail .rt-pack-ops strong { color: var(--rt-ink); }

/* Ô đặt vé trong gói */
.rt-ticket-detail .rt-book { border-top: 1px solid #d5e5df; background: var(--rt-tint); padding: 20px; margin: 0; }

.rt-ticket-detail .rt-book[hidden] { display: none; }

.rt-ticket-detail .rt-book-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 20px; align-items: start; }

.rt-ticket-detail .rt-book-card { background: #fff; border: 1px solid #dce7e3; border-radius: 12px; padding: 16px; min-width: 0; }

.rt-ticket-detail .rt-book fieldset { border: 0; padding: 0; margin: 0; min-width: 0; }

.rt-ticket-detail .rt-dates-box { padding-bottom: 12px !important; border-bottom: 1px solid #eef2f0 !important; }

.rt-ticket-detail .rt-book legend { font-weight: 800; font-size: 14.5px; padding: 0; margin-bottom: 10px; }

.rt-ticket-detail .rt-dates { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }

.rt-ticket-detail .rt-date-input {
  min-height: 40px; padding: 0 10px; border-radius: 10px; border: 1.5px solid var(--rt-line); background: #fff; font-weight: 700;
}

.rt-ticket-detail .rt-date-input.is-on { border-color: var(--rt-dk-2); }

.rt-ticket-detail .rt-date-pill {
  min-height: 40px; padding: 0 16px; border-radius: 999px; border: 1px solid var(--rt-line); background: #eef2f6; font-weight: 700; font-size: 14px;
}

.rt-ticket-detail .rt-date-pill[aria-pressed="true"] { background: var(--rt-dk-2); border-color: var(--rt-dk-2); color: #fff; }

.rt-ticket-detail .rt-date-note { font-size: 13px; color: var(--rt-muted); margin: 8px 0 0; }

.rt-ticket-detail .rt-qty { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 0; border-bottom: 1px solid #eef2f0; }

.rt-ticket-detail .rt-qty:last-of-type { border-bottom: 0; padding-bottom: 0; }

.rt-ticket-detail .rt-qty-info strong { display: block; font-size: 14.5px; }

.rt-ticket-detail .rt-qty-info span { font-size: 12.5px; color: var(--rt-muted); }

.rt-ticket-detail .rt-step { display: flex; align-items: center; gap: 12px; }

.rt-ticket-detail .rt-step button {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid #c8d3cf; background: #fff; font-size: 18px; font-weight: 700; line-height: 1;
}

.rt-ticket-detail .rt-step button:hover:not([disabled]) { border-color: var(--rt-dk); color: var(--rt-dk); background: var(--rt-soft); }

.rt-ticket-detail .rt-step button[disabled] { opacity: .35; cursor: not-allowed; }

.rt-ticket-detail .rt-step output { min-width: 22px; text-align: center; font-weight: 800; font-size: 16px; }

.rt-ticket-detail .rt-buyer { display: grid; gap: 12px; }

.rt-ticket-detail .rt-field-2 { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 12px; }

.rt-ticket-detail .rt-buyer input {
  width: 100%; min-height: 44px; padding: 0 12px; border: 1px solid var(--rt-line); border-radius: 10px; background: #fff;
}

.rt-ticket-detail .rt-buyer input:focus { outline: 2px solid var(--rt-dk); outline-offset: 0; border-color: var(--rt-dk); }

.rt-ticket-detail .rt-total { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin: 2px 0 0; padding-top: 12px; border-top: 1px dashed #c8d3cf; }

.rt-ticket-detail .rt-total span { color: var(--rt-muted); font-weight: 600; font-size: 14px; }

.rt-ticket-detail .rt-total output { font-size: 24px; font-weight: 800; color: var(--rt-o); }

.rt-ticket-detail .rt-pay { width: 100%; min-height: 52px; font-size: 15px; box-shadow: 0 4px 14px rgba(255, 102, 0, .28); }

.rt-ticket-detail .rt-preview { margin-top: 10px; background: #fff; border: 1px dashed var(--rt-dk); border-radius: 10px; padding: 10px 12px; font-size: 13px; }

.rt-ticket-detail .rt-preview[hidden] { display: none; }

.rt-ticket-detail .rt-preview code { word-break: break-all; }

/* ============ MÀN HÌNH NHỎ ============ */

@media (max-width: 1024px) {
  .rt-ticket-catalog .rt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .rt-ticket-catalog .rt-filter { grid-template-columns: minmax(0, 1fr) minmax(0, .6fr); }
  .rt-ticket-catalog .rt-chips { grid-column: 1 / -1; order: 3; }
  .rt-ticket-detail .rt-top { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-detail .rt-summary { position: static; }
}

@media (max-width: 680px) {
  .rt-ticket-catalog .rt-grid,
  .rt-ticket-catalog .rt-trust { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-catalog .rt-filter { position: relative; grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-catalog .rt-chips { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 2px; }
  .rt-ticket-catalog .rt-hero { padding-bottom: 56px; }
  .rt-ticket-catalog .rt-lead { font-size: 14px; }
  .rt-ticket-catalog .rt-seo,
  .rt-ticket-catalog .rt-faq,
  .rt-ticket-detail .rt-faq { padding: 16px; }
  .rt-ticket-detail .rt-thumbs { grid-template-columns: repeat(7, 64px); overflow-x: auto; }
  .rt-ticket-detail .rt-lightbox figure { max-width: 100vw; }
  .rt-ticket-detail .rt-lb-prev,
  .rt-ticket-detail .rt-lb-next { top: auto; bottom: 14px; transform: none; }
  .rt-ticket-detail .rt-pack-row { grid-template-columns: 96px minmax(0, 1fr); gap: 12px; padding: 12px; }
  .rt-ticket-detail .rt-pack-side { grid-column: 1 / -1; justify-content: space-between; }
  .rt-ticket-detail .rt-pack-price { text-align: left; }
  .rt-ticket-detail .rt-pack-detail { grid-template-columns: minmax(0, 1fr); margin: 0 12px 12px; }
  .rt-ticket-detail .rt-book { padding: 12px; }
  .rt-ticket-detail .rt-book-grid,
  .rt-ticket-detail .rt-field-2 { grid-template-columns: minmax(0, 1fr); }
  .rt-ticket-detail .rt-price-cta .rt-btn { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
  .rt-ticket-catalog .rt-card { transition: none; }
}

RTVTQ;
?>
</style>
<script id="rt-ticket-js">
<?php echo <<<'RTVTQ'
/* Rooty Trip · Vé tham quan (bản local 12/2026)
   Không phụ thuộc jQuery; chỉ chạy trong .rt-ticket-catalog / .rt-ticket-detail. */
(function () {
  'use strict';

  var money = new Intl.NumberFormat('vi-VN');
  var dong = function (n) { return money.format(n) + ' đ'; };

  /* ---------- Trang danh mục: tìm, lọc, sắp xếp ---------- */
  var catalog = document.querySelector('.rt-ticket-catalog');
  if (catalog) {
    var grid = catalog.querySelector('.rt-grid');
    var items = Array.prototype.slice.call(grid.children);
    var search = catalog.querySelector('#rt-search');
    var sort = catalog.querySelector('#rt-sort');
    var chips = catalog.querySelectorAll('.rt-chip');
    var count = catalog.querySelector('.rt-count');
    var empty = catalog.querySelector('.rt-empty');
    var filter = 'all';

    var plain = function (s) {
      return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };

    var render = function () {
      var q = plain(search.value.trim());
      var shown = items.filter(function (li) {
        var okFilter = filter === 'all' || li.dataset.tags.split(' ').indexOf(filter) !== -1;
        var okText = !q || plain(li.dataset.name).indexOf(q) !== -1;
        li.hidden = !(okFilter && okText);
        return !li.hidden;
      });
      var ordered = items.slice();
      if (sort.value === 'asc' || sort.value === 'desc') {
        var dir = sort.value === 'asc' ? 1 : -1;
        ordered.sort(function (a, b) { return (a.dataset.price - b.dataset.price) * dir; });
      } else {
        ordered.sort(function (a, b) { return a.dataset.order - b.dataset.order; });
      }
      ordered.forEach(function (li) { grid.appendChild(li); });
      count.textContent = 'Hiển thị ' + shown.length + ' / ' + items.length + ' vé';
      empty.hidden = shown.length > 0;
    };

    Array.prototype.forEach.call(chips, function (chip) {
      chip.addEventListener('click', function () {
        filter = chip.dataset.filter;
        Array.prototype.forEach.call(chips, function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        render();
      });
    });
    search.addEventListener('input', render);
    sort.addEventListener('change', render);
    render();
  }

  /* ---------- Trang chi tiết vé ---------- */
  var detail = document.querySelector('.rt-ticket-detail');
  if (!detail) return;

  // Gallery ảnh lớn + thumbnail
  var mainImg = detail.querySelector('#rt-gal-img');
  var mainCap = detail.querySelector('#rt-gal-cap');
  var galCount = detail.querySelector('.rt-gal-count');
  var thumbs = Array.prototype.slice.call(detail.querySelectorAll('.rt-thumb'));
  var current = 0;
  var show = function (i) {
    current = (i + thumbs.length) % thumbs.length;
    var img = thumbs[current].querySelector('img');
    mainImg.src = thumbs[current].dataset.full;
    mainImg.alt = img.alt;
    mainCap.textContent = img.alt;
    galCount.textContent = (current + 1) + ' / ' + thumbs.length;
    thumbs.forEach(function (t, k) { t.setAttribute('aria-current', k === current ? 'true' : 'false'); });
  };
  thumbs.forEach(function (t, k) { t.addEventListener('click', function () { show(k); }); });
  detail.querySelector('.rt-gal-prev').addEventListener('click', function () { show(current - 1); });
  detail.querySelector('.rt-gal-next').addEventListener('click', function () { show(current + 1); });

  // Xem ảnh toàn màn hình: bấm ảnh lớn (cả bộ ảnh) hoặc ảnh của gói (1 ảnh)
  var box = document.createElement('dialog');
  box.className = 'rt-lightbox';
  box.setAttribute('aria-label', 'Xem ảnh');
  box.innerHTML = '<button type="button" class="rt-lb-close" aria-label="Đóng ảnh">×</button>' +
    '<button type="button" class="rt-lb-nav rt-lb-prev" aria-label="Ảnh trước">‹</button>' +
    '<figure><img alt=""><figcaption aria-live="polite"></figcaption></figure>' +
    '<button type="button" class="rt-lb-nav rt-lb-next" aria-label="Ảnh sau">›</button>';
  detail.appendChild(box);
  var lbImg = box.querySelector('img');
  var lbCap = box.querySelector('figcaption');
  var lbList = [];
  var lbAt = 0;
  var lbShow = function (i) {
    lbAt = (i + lbList.length) % lbList.length;
    lbImg.src = lbList[lbAt].src;
    lbImg.alt = lbList[lbAt].alt;
    lbCap.textContent = lbList[lbAt].alt + (lbList.length > 1 ? ' · ' + (lbAt + 1) + ' / ' + lbList.length : '');
  };
  var lbOpen = function (list, i) {
    lbList = list;
    box.classList.toggle('is-single', list.length < 2);
    lbShow(i);
    box.showModal();
  };
  box.querySelector('.rt-lb-close').addEventListener('click', function () { box.close(); });
  box.querySelector('.rt-lb-prev').addEventListener('click', function () { lbShow(lbAt - 1); });
  box.querySelector('.rt-lb-next').addEventListener('click', function () { lbShow(lbAt + 1); });
  box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
  box.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') lbShow(lbAt - 1);
    if (e.key === 'ArrowRight') lbShow(lbAt + 1);
  });
  var galleryList = thumbs.map(function (t) { return { src: t.dataset.full, alt: t.querySelector('img').alt }; });
  mainImg.tabIndex = 0;
  mainImg.addEventListener('click', function () { lbOpen(galleryList, current); });
  mainImg.addEventListener('keydown', function (e) { if (e.key === 'Enter') lbOpen(galleryList, current); });
  Array.prototype.forEach.call(detail.querySelectorAll('.rt-pack-img img'), function (img) {
    img.addEventListener('click', function (e) {
      e.stopPropagation();
      lbOpen([{ src: img.currentSrc || img.src, alt: img.alt }], 0);
    });
  });

  // Ngày theo giờ Việt Nam
  var ymd = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Ho_Chi_Minh', year: 'numeric', month: '2-digit', day: '2-digit' });
  var today = ymd.format(new Date());
  var addDays = function (iso, n) {
    var d = new Date(iso + 'T00:00:00Z');
    d.setUTCDate(d.getUTCDate() + n);
    return d.toISOString().slice(0, 10);
  };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };
  var weekday = function (iso) {
    return ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(iso + 'T00:00:00Z').getUTCDay()];
  };

  var packs = Array.prototype.slice.call(detail.querySelectorAll('.rt-pack'));
  var productId = detail.dataset.productId;

  packs.forEach(function (pack) {
    var more = pack.querySelector('.rt-more');
    var info = pack.querySelector('.rt-pack-detail');
    more.addEventListener('click', function () {
      var open = info.hidden;
      info.hidden = !open;
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.textContent = open ? 'Thu gọn ▴' : 'Chi tiết gói ▾';
    });

    var book = pack.querySelector('.rt-book');
    var choose = pack.querySelector('.rt-choose');
    // Bấm vào hàng gói (ngoài nút) = mở / thu gói
    pack.querySelector('.rt-pack-row').addEventListener('click', function (e) {
      if (!e.target.closest('button, a, input, img')) choose.click();
    });
    choose.addEventListener('click', function () {
      var opening = book.hidden;
      packs.forEach(function (p) {
        p.classList.remove('is-active');
        if (p !== pack || !opening) {
          p.querySelector('.rt-pack-detail').hidden = true;
          p.querySelector('.rt-more').setAttribute('aria-expanded', 'false');
          p.querySelector('.rt-more').textContent = 'Chi tiết gói ▾';
        }
        p.querySelector('.rt-book').hidden = true;
        p.querySelector('.rt-choose').setAttribute('aria-expanded', 'false');
        p.querySelector('.rt-choose').textContent = 'Chọn gói';
      });
      if (opening) {
        pack.classList.add('is-active');
        book.hidden = false;
        choose.setAttribute('aria-expanded', 'true');
        choose.textContent = 'Đang chọn ✓';
        if (!date) setDate(today, false);
        book.querySelector('.rt-date-pill').focus({ preventScroll: true });
        book.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });

    // Ngày sử dụng
    var date = null;
    var pills = book.querySelectorAll('.rt-date-pill');
    var input = book.querySelector('.rt-date-input');
    var dateNote = book.querySelector('.rt-date-note');
    input.min = today;
    input.max = addDays(today, 180);
    pills[0].dataset.date = today;
    pills[1].dataset.date = addDays(today, 1);
    var setDate = function (iso, fromInput) {
      date = iso;
      Array.prototype.forEach.call(pills, function (p) { p.setAttribute('aria-pressed', !fromInput && p.dataset.date === iso ? 'true' : 'false'); });
      input.classList.toggle('is-on', !!iso);
      input.value = iso || '';
      dateNote.textContent = iso ? 'Ngày sử dụng: ' + weekday(iso) + ', ' + vnDate(iso) : 'Chưa chọn ngày sử dụng.';
      update();
    };
    Array.prototype.forEach.call(pills, function (p) {
      p.addEventListener('click', function () { setDate(p.dataset.date, false); });
    });
    input.addEventListener('change', function () {
      if (input.value && input.value >= today) setDate(input.value, true);
      else setDate(null, false);
    });

    // Bộ tăng giảm số lượng
    var rows = Array.prototype.slice.call(book.querySelectorAll('.rt-qty'));
    var qty = {};
    rows.forEach(function (row) {
      var key = row.dataset.type;
      var min = Number(row.dataset.min);
      var max = Number(row.dataset.max);
      var out = row.querySelector('output');
      var minus = row.querySelector('[data-step="-1"]');
      var plus = row.querySelector('[data-step="1"]');
      var enabled = row.dataset.price !== '';
      qty[key] = enabled ? min : 0;
      var paint = function () {
        out.textContent = qty[key];
        minus.disabled = !enabled || qty[key] <= min;
        plus.disabled = !enabled || qty[key] >= max;
      };
      [minus, plus].forEach(function (b) {
        b.addEventListener('click', function () {
          qty[key] = Math.min(max, Math.max(min, qty[key] + Number(b.dataset.step)));
          paint();
          update();
        });
      });
      paint();
    });

    var total = book.querySelector('.rt-total output');
    var pay = book.querySelector('.rt-pay');
    var preview = book.querySelector('.rt-preview');
    var sum = function () {
      return rows.reduce(function (s, row) {
        return row.dataset.price === '' ? s : s + qty[row.dataset.type] * Number(row.dataset.price);
      }, 0);
    };
    function update() {
      var people = rows.reduce(function (s, row) { return s + qty[row.dataset.type]; }, 0);
      total.textContent = dong(sum());
      pay.disabled = !date || people < 1;
      pay.title = !date ? 'Chọn ngày sử dụng trước' : '';
      preview.hidden = true;
    }

    // Bản local: chưa gửi đi đâu, chỉ hiện dữ liệu sẽ truyền cho checkout thật
    book.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!book.checkValidity()) { book.reportValidity(); return; }
      var price = function (type) {
        var row = book.querySelector('.rt-qty[data-type="' + type + '"]');
        return row && row.dataset.price !== '' ? row.dataset.price : '';
      };
      var data = {
        proId: productId,
        typeCombo: pack.dataset.combo,
        dateStart: vnDate(date),
        qtyAdult: qty.adult || 0,
        priceAdult: price('adult'),
        qtyChild: qty.child || 0,
        priceChild: price('child'),
        total: sum(),
        name: book.elements.name.value.trim(),
        phone: book.elements.phone.value.trim(),
        email: book.elements.email.value.trim()
      };
      if (qty.senior !== undefined) {
        data.qtySenior = qty.senior;
        data.priceSenior = price('senior');
      }
      // Trên web: đoạn nối checkout (WPCode) bắt sự kiện này và gọi luồng thanh toán của theme.
      // Bản local: không ai bắt → hiện dữ liệu sẽ gửi đi.
      var handled = !book.dispatchEvent(new CustomEvent('rt:checkout', { detail: data, bubbles: true, cancelable: true }));
      if (handled) return;
      preview.querySelector('code').textContent = Object.keys(data).map(function (k) { return k + '=' + data[k]; }).join(' · ');
      preview.hidden = false;
    });

    update();
  });
})();

RTVTQ;
?>
</script>
<?php if ( 'detail' === $trang ) : ?>
<script id="rt-ticket-checkout">
/* Nối nút «Thanh toán ngay» vào luồng đặt vé của theme (default.js · .m-contact-product) */
document.addEventListener('rt:checkout', function (e) {
	var $ = window.jQuery, d = e.detail, box = $ && $('.rt-theme-bridge');
	if (!box || !box.find('.m-contact-product').length) return;
	e.preventDefault();
	box.find('.m-date-start').val(d.dateStart.split('/').reverse().join('/')); // dd/mm/yyyy → yyyy/mm/dd như datepicker theme
	box.find('.m-quantity-people').val(d.qtyAdult);
	box.find('.m-quantity-child').val(d.qtyChild);
	box.find('p.m-tour').text(d.typeCombo)
		.data('price', Number(d.priceAdult)).data('price-child', Number(d.priceChild)).data('price-surcharge', '');
	box.find('.price-main-combo').attr('data-price_total', d.total);
	$("[data-name='your-name'] input").val(d.name);
	$("[data-name='your-tel'] input").val(d.phone);
	$("[data-name='your-email'] input").val(d.email);
	box.find('.m-contact-product').trigger('click');
});
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
}, 99 );
