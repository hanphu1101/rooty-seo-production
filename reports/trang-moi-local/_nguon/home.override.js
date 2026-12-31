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
      '<h4 class="card-title"><a href="' + esc(p.url) + '" style="color:inherit;text-decoration:none">' + esc(p.name) + '</a></h4>' + // tiêu đề bấm được (chị Hân 31/12/2026)
      (ds.length > 3 ? '<p class="card-text">' + esc(ds.slice(3).join(' · ')) + '</p>' : '') + '</div>' +
      '<div class="card-footer">' + giaHtml(p, loai === 'day' ? '' : '/khách') +
      '<a class="btn-card" href="' + esc(p.url) + '">' + (loai === 'combo' ? 'Xem combo' : 'Xem tour') + '</a></div></div></article>';
  }

  function theVe(v) {
    return '<article class="product-card"><div class="card-thumb ticket-ratio"><img src="' + esc(v.img) + '" alt="' + esc(v.name) + '" loading="lazy" />' +
      '<span class="card-badge green">' + esc(v.region.replace('📍 ', '')) + '</span></div>' +
      '<div class="card-body"><div><div class="card-meta accent">' + esc(v.cat) + '</div><h3 class="card-title"><a href="' + esc(v.url) + '" style="color:inherit;text-decoration:none">' + esc(v.name) + '</a></h3>' +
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

  /* Đánh giá: 3 bài thật trên Google Maps (nguyên văn, có tên như trên Google), đúng thẻ review-card của mẫu */
  var G = D.google;
  var rv = $('#sec-review .cards-grid-3');
  if (rv && G) rv.innerHTML = G.reviews.map(function (r) {
    var tat = r.name.split(/\s+/).map(function (w) { return w[0]; }).join('').slice(-2).toUpperCase();
    return '<article class="review-card"><div><div class="review-top">' +
      '<span style="color:#F59E0B;font-weight:800;font-size:13px;">' + '★'.repeat(r.stars) + ' <strong style="color:var(--ink-title);">' + r.stars + '.0</strong></span>' +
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
  document.querySelectorAll('.hero-slide').forEach(function (s, i) {
    s.querySelectorAll('video').forEach(function (v) { v.remove(); });
    var im = s.querySelector('img.hero-media');
    if (im && anhHero[i]) { im.src = anhHero[i]; im.style.display = ''; }
  });

  /* Tiêu đề khối tour theo trang chủ web (chỉ đổi chữ, giữ khối) */
  var tt = $('#sec-tours .section-title'), tm = $('#sec-tours .section-desc');
  if (tt) tt.textContent = 'Khám Phá Phú Quốc Cuối Năm';
  if (tm) tm.textContent = 'Đặt tour sớm – ưu đãi tốt, tận hưởng biển đảo Phú Quốc dịp cuối năm!';
})();
