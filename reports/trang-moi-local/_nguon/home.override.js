/* Rooty · Trang chủ mới — thay dữ liệu demo bằng dữ liệu thật (chị Hân 09/12/2026: «em chốt đi», không bịa).
 * Dữ liệu: lay_trang_chu.py → trang-chu.json (build_local.py chèn vào chỗ đánh dấu DATA):
 * tour trong ngày / trọn gói / combo (tên, giá, ảnh, link như trang chủ rootytrip.com), vé (giao diện vé mới),
 * bài báo + logo báo, logo đối tác, bài Cùng đọc. Thẻ sản phẩm dẫn tới trang sản phẩm thật (đặt & thanh toán ở đó).
 * Gỡ: lời khen có tên tự đặt, giá gạch / % giảm tự đặt, ảnh Unsplash, video stock.
 */
(function () {
  var D = /*DATA*/{};
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  function vnd(n) { return n ? n.toLocaleString('vi-VN') + 'đ' : 'Liên hệ'; }
  function $(s) { return document.querySelector(s); }

  function giaHtml(p, donVi) {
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
      '<h4 class="card-title">' + esc(p.name) + '</h4>' +
      (ds.length > 3 ? '<p class="card-text">' + esc(ds.slice(3).join(' · ')) + '</p>' : '') + '</div>' +
      '<div class="card-footer">' + giaHtml(p, loai === 'day' ? '' : '/khách') +
      '<a class="btn-card" href="' + esc(p.url) + '">' + (loai === 'combo' ? 'Xem combo' : 'Xem tour') + '</a></div></div></article>';
  }

  function theVe(v) {
    return '<article class="product-card"><div class="card-thumb ticket-ratio"><img src="' + esc(v.img) + '" alt="' + esc(v.name) + '" loading="lazy" />' +
      '<span class="card-badge green">' + esc(v.region.replace('📍 ', '')) + '</span></div>' +
      '<div class="card-body"><div><div class="card-meta accent">' + esc(v.cat) + '</div><h3 class="card-title">' + esc(v.name) + '</h3>' +
      '<p class="card-text">' + esc(v.perk) + '</p></div><div class="card-footer"><div><span style="display:block;font-size:11px;color:#64748b;">Chỉ từ</span>' +
      '<span class="price-now"><span>' + vnd(v.price) + '</span></span></div><a class="btn-card warm" href="' + esc(v.url) + '">Đặt vé →</a></div></div></article>';
  }

  function luoi(sel, html) { var el = $(sel); if (el) el.innerHTML = html; }

  luoi('#group-day-tours .cards-grid-3', D.day.map(function (p) { return theTour(p, 'day'); }).join(''));
  luoi('#group-package-tours .cards-grid-3', D.package.map(function (p) { return theTour(p, 'package'); }).join(''));
  var nut = { 'tab-btn-all': 'Tất cả (' + (D.day.length + D.package.length) + ')', 'tab-btn-day': 'Tour trong ngày (' + D.day.length + ')', 'tab-btn-package': 'Tour trọn gói (' + D.package.length + ')' };
  Object.keys(nut).forEach(function (id) { var b = document.getElementById(id); if (b) b.textContent = nut[id]; });

  luoi('#sec-tickets .tickets-grid', D.tickets.map(theVe).join(''));

  var combo = document.querySelectorAll('#sec-combo .cards-grid-3');
  if (combo[0]) combo[0].innerHTML = D.combo.map(function (p) { return theTour(p, 'combo'); }).join('');
  for (var i = 1; i < combo.length; i++) combo[i].remove();
  document.querySelectorAll('#sec-combo .extra-combo-item').forEach(function (e) { e.remove(); });
  var tg = document.getElementById('btn-toggle-more-combos');
  if (tg) { var a = document.createElement('a'); a.href = 'https://rootytrip.com/combo-du-lich-phu-quoc/'; a.className = tg.className; a.setAttribute('style', tg.getAttribute('style')); a.textContent = 'Xem tất cả combo →'; tg.replaceWith(a); }

  /* Báo chí thật thay lời khen tự đặt */
  var rv = $('#sec-review .cards-grid-3');
  if (rv) rv.innerHTML = D.press.slice(0, 3).map(function (b) {
    var bao = (b.url.match(/\/\/(?:www\.)?([^\/]+)/) || [])[1] || '';
    return '<article class="review-card"><div><div class="review-top"><span class="source-pill">📰 ' + esc(bao) + '</span></div>' +
      '<h3 class="card-title" style="margin-top:12px;">' + esc(b.title) + '</h3><p class="card-text" style="margin-top:8px;font-size:13.5px;">' + esc(b.desc) + '</p></div>' +
      '<div class="review-author"><a class="group-link" href="' + esc(b.url) + '" target="_blank" rel="noopener">Đọc bài trên ' + esc(bao) + ' →</a></div></article>';
  }).join('');
  var nutRv = $('#sec-review .section-head button');
  if (nutRv) {
    var ta = document.createElement('a');
    ta.href = 'https://www.tripadvisor.com.vn/Attraction_Review-g469418-d12848148-Reviews-Rooty_Trip-Phu_Quoc_Island_Kien_Giang_Province.html';
    ta.target = '_blank'; ta.rel = 'noopener'; ta.className = nutRv.className; ta.setAttribute('style', nutRv.getAttribute('style'));
    ta.textContent = 'Tripadvisor 4,9/5 · 610 đánh giá →'; nutRv.replaceWith(ta);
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
      '<div class="card-body"><div><div class="card-meta accent">Cùng đọc</div><h3 class="card-title">' + esc(b.title) + '</h3>' +
      '<p class="card-text">' + esc(b.desc.slice(0, 160)) + (b.desc.length > 160 ? '…' : '') + '</p></div>' +
      '<a class="group-link" style="text-align:left;" href="' + esc(b.url) + '">Đọc chi tiết →</a></div></article>';
  }).join(''));

  /* ===== Nội dung lấy từ trang chủ rootytrip.com (chị Hân 09/12/2026: «thông tin trang chủ lấy trên web») ===== */

  /* Banner: 5 banner đang chạy (đã có chữ thiết kế sẵn) → bỏ chữ / video / con dấu của demo, ảnh riêng cho điện thoại */
  var hero = $('.hero-carousel');
  if (hero && D.banners.length) {
    hero.querySelectorAll('.hero-slide, .hero-seal-badge').forEach(function (e) { e.remove(); });
    var dauHero = hero.firstChild;
    D.banners.forEach(function (b, i) {
      var s = document.createElement('div');
      s.className = 'hero-slide' + (i ? '' : ' active');
      s.innerHTML = (b.url ? '<a class="rt-bn" href="' + esc(b.url) + '">' : '<div class="rt-bn">') +
        '<picture><source media="(max-width: 768px)" srcset="' + esc(b.mob) + '"><img class="rt-bn-img" src="' + esc(b.desk) + '" alt="Banner Rooty Trip Phú Quốc ' + (i + 1) + '"' + (i ? ' loading="lazy"' : '') + '></picture>' +
        (b.url ? '</a>' : '</div>');
      hero.insertBefore(s, dauHero);
    });
    var dots = hero.querySelector('.hero-dots');
    if (dots) dots.innerHTML = D.banners.map(function (b, i) {
      return '<button type="button" class="hero-dot' + (i ? '' : ' active') + '" aria-label="Banner ' + (i + 1) + '" onclick="goToHeroSlide(' + i + ')"></button>';
    }).join('');
    heroSlides = document.querySelectorAll('.hero-slide');
    heroDots = document.querySelectorAll('.hero-dot');
    renderHeroSlide(0);
  }

  function khoi(id, cls, html) {
    var s = document.createElement('section');
    s.id = id; s.className = 'section-block ' + (cls || '');
    s.innerHTML = '<div class="container">' + html + '</div>';
    return s;
  }
  function dau(pill, tieu, mo, h) {
    return '<div class="section-head"><div>' + (pill ? '<span class="section-pill">' + pill + '</span>' : '') +
      '<' + (h || 'h2') + ' class="section-title">' + tieu + '</' + (h || 'h2') + '>' + (mo ? '<p class="section-desc">' + mo + '</p>' : '') + '</div></div>';
  }

  /* 4 cam kết + đoạn giới thiệu, ngay dưới lối tắt dịch vụ */
  var qs = $('.quick-services-section');
  if (qs && D.usp.length) {
    qs.after(khoi('rt-cam-ket', 'rt-gon',
      '<div class="rt-usp">' + D.usp.map(function (u) {
        return '<div class="rt-usp-i"><img src="' + esc(u.icon) + '" alt="" width="44" height="44" /><div><strong>' + esc(u.title) + '</strong><span>' + esc(u.sub) + '</span></div></div>';
      }).join('') + '</div>' + (D.intro ? '<p class="rt-intro">' + esc(D.intro) + '</p>' : '')));
  }

  /* Tiêu đề khối tour theo trang chủ web */
  var tt = $('#sec-tours .section-title'), tm = $('#sec-tours .section-desc');
  if (tt) tt.textContent = 'Khám Phá Phú Quốc Cuối Năm';
  if (tm) tm.textContent = 'Đặt tour sớm – ưu đãi tốt, tận hưởng biển đảo Phú Quốc dịp cuối năm!';

  /* Cảm nhận khách hàng: ảnh chụp đánh giá thật trên web; báo chí xuống dưới */
  var rvs = $('#sec-review');
  if (rvs && D.reviews.length) {
    var th = rvs.querySelector('.section-title'), tp = rvs.querySelector('.section-pill');
    if (th) th.textContent = 'Cảm nhận của khách hàng về Rooty Trip';
    if (tp) tp.textContent = '⭐ ĐÁNH GIÁ CỦA KHÁCH';
    var g = rvs.querySelector('.cards-grid-3');
    var anhDg = document.createElement('div');
    anhDg.className = 'rt-dg';
    anhDg.innerHTML = D.reviews.map(function (u, i) { return '<img src="' + esc(u) + '" alt="Đánh giá của khách hàng về Rooty Trip ' + (i + 1) + '" loading="lazy" />'; }).join('');
    g.before(anhDg);
    var bc = document.createElement('h3');
    bc.className = 'rt-sub'; bc.textContent = 'Báo chí viết về Rooty Trip';
    g.before(bc);
  }
  if (D.partners_text) {
    var lg = $('#sec-review .logos-strip-box');
    if (lg) { var p = document.createElement('p'); p.className = 'rt-dt-chu'; p.textContent = D.partners_text; lg.appendChild(p); }
  }

  /* «Du lịch Phú Quốc cùng Rooty Trip» (H1 của trang chủ web) + «Đi du lịch Phú Quốc cùng HDV bản địa» — trước Cùng đọc */
  var blog = $('#sec-blog');
  if (blog && D.places.length) {
    blog.before(khoi('rt-dia-diem', '',
      dau('📍 TRONG TOUR CỦA ROOTY TRIP', 'Du lịch Phú Quốc cùng Rooty Trip', 'Những địa điểm tham quan &amp; trải nghiệm trong tour của Rooty Trip', 'h1') +
      '<div class="rt-dd">' + D.places.map(function (d) {
        return '<figure><img src="' + esc(d.img) + '" alt="' + esc(d.title) + '" loading="lazy" /><figcaption>' + esc(d.title) + '</figcaption></figure>';
      }).join('') + '</div>'));
  }
  if (blog && D.team.length) {
    blog.before(khoi('rt-doi-ngu', 'section-soft',
      dau('🤝 ĐỘI NGŨ ROOTY TRIP', 'Đi du lịch Phú Quốc cùng HDV bản địa', '') +
      '<div class="cards-grid-3">' + D.team.map(function (t) {
        return '<article class="product-card"><div class="card-thumb rt-tron rt-sang"><img class="rt-anh" src="' + esc(t.img) + '" alt="' + esc(t.title) + '" loading="lazy" /></div>' +
          '<div class="card-body"><div><h3 class="card-title">' + esc(t.title) + '</h3><p class="card-text">' + esc(t.desc) + '</p></div></div></article>';
      }).join('') + '</div>'));
  }
})();
