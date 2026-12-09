/* Rooty · Tour trong ngày mới — đúng bố cục mẫu demo, dữ liệu tour lấy từ trang /tour-phu-quoc-trong-ngay/ đang chạy
 * (lay_trang_chu.py → trang-chu.json «day_all»; build_local.py chèn vào chỗ đánh dấu DATA).
 * Tên, giá, giá gạch, ảnh, giờ tour, điểm nổi bật, link như trang tour; bỏ tour «Liên hệ» (Grand World ngưng bán).
 * Gỡ số liệu tự đặt của mẫu: «142 khách tuần qua», giá trẻ em 50%, «Best Seller Số 1».
 * Đặt tour = gửi yêu cầu giữ chỗ, Rooty xác nhận (đặt & thanh toán online ở trang tour).
 */
(function () {
  var D = /*DATA*/{};
  var BAC = /VinWonders|Safari|Rạch Vẹm|Grand World|Bắc đảo|Bắc Đảo/i;

  function gio(t) {  // «8:40AM-06:30PM» → «08:40 – 18:30»
    return t.split('-').map(function (x) {
      var m = x.match(/(\d{1,2}):(\d{2})\s*([AP]M)/i);
      if (!m) return x;
      var h = +m[1] % 12 + (/PM/i.test(m[3]) && +m[1] < 12 ? 12 : 0);
      if (+m[1] >= 13) h = +m[1];  // «14:30PM» trên web
      return String(h).padStart(2, '0') + ':' + m[2];
    }).join(' – ');
  }

  var ds = D.day_all.filter(function (p) { return p.price > 0; });
  TOURS_DATA.length = 0;
  ds.forEach(function (p, i) {
    var bac = BAC.test(p.name);
    var gt = gio(p.time);
    var chieu = +(gt.slice(0, 2)) >= 12;
    TOURS_DATA.push({
      id: 't' + (i + 1), url: p.url.replace(/^https:\/\/rootytrip\.com/, ''), title: p.name,  // trang chi tiết: /san-pham/<slug>/ (bản local + web)
      regionKey: bac ? 'bac-dao' : 'nam-dao', regionLabel: bac ? 'Bắc Đảo' : 'Nam Đảo',
      timeText: gt || 'Theo lịch tour', timeCategory: chieu ? 'afternoon' : 'morning',
      badge: chieu ? 'Chiều – tối' : 'Trong ngày', badgeAccent: chieu,
      originalPrice: p.old > p.price ? p.old : 0, price: p.price, image: p.img,
      highlights: p.items.slice(0, 3).length ? p.items.slice(0, 3) : ['Xem lịch trình chi tiết trên trang tour'],
      itinerary: (p.items.length ? p.items.join(' · ') + '. ' : '') + 'Lịch trình chi tiết, giá trẻ em và phụ thu xem trên trang tour.'
    });
  });

  /* Khối «Nổi bật» / «Gợi ý»: thứ tự như trang danh mục web, không ghi số khách tự đặt */
  SPOTLIGHT_CONFIG.featured = TOURS_DATA.slice(0, 3).map(function (t, i) { return { tourId: t.id, rankBadge: '🔥 Nổi bật #' + (i + 1), isGreen: false }; });
  SPOTLIGHT_CONFIG.bestseller = TOURS_DATA.slice(3, 6).map(function (t) { return { tourId: t.id, rankBadge: '⭐ Rooty gợi ý · ' + t.regionLabel, isGreen: true }; });
  selectedModalTour = TOURS_DATA[0];

  /* Tên tour → trang tour thật (mẫu chỉ nối tour đầu sang /chi-tiet-tour/) */
  var veLuoi = renderToursGrid, veNoiBat = renderSpotlightGrid;
  function noiLink(sel) {
    document.querySelectorAll(sel).forEach(function (h) {
      var the = h.closest('article'); if (!the) return;
      var t = TOURS_DATA.filter(function (x) { return x.title === h.textContent; })[0];
      if (!t) return;
      var a = h.closest('a') || document.createElement('a');
      a.href = t.url; a.style.cssText = 'display:block;color:inherit;text-decoration:none';
      h.removeAttribute('onclick');
      if (!a.parentNode) { h.replaceWith(a); a.appendChild(h); }
    });
  }
  /* Ảnh tour web là ảnh vuông có chữ in sẵn: giữ khung ngang của mẫu, hiện trọn ảnh + nền mờ cùng ảnh (như trang chủ) */
  function anhTron(sel) {
    document.querySelectorAll(sel).forEach(function (m) {
      var im = m.querySelector('img:not(.rt-nen)');
      if (!im || m.querySelector('.rt-nen')) return;
      m.classList.add('rt-tron');
      im.classList.add('rt-anh');
      var nen = im.cloneNode(); nen.className = 'rt-nen'; nen.alt = ''; nen.setAttribute('aria-hidden', 'true');
      m.insertBefore(nen, im);
    });
  }
  window.renderToursGrid = function (x) { veLuoi(x); noiLink('#tours-grid .card-title'); anhTron('#tours-grid .card-media'); };
  window.renderSpotlightGrid = function () { veNoiBat(); noiLink('#spotlight-grid .spotlight-card-title'); anhTron('#spotlight-grid .spotlight-media'); };

  /* Ảnh ghép ở banner: ảnh mạng của mẫu → ảnh chụp thật của Rooty (bộ ảnh trang vé 12/2026): san hô · Hòn Thơm · VinWonders */
  var anhB = [D.tickets[5], D.tickets[0], D.tickets[1]];
  document.querySelectorAll('.rt-b1-card img').forEach(function (im, i) { if (anhB[i]) { im.src = anhB[i].img; im.alt = anhB[i].name; } });

  /* Modal: không tự tính giá trẻ em (mẫu lấy 50% — không có nguồn); gửi = yêu cầu giữ chỗ */
  var tinhCu = updateModalEstimatedTotal;
  window.updateModalEstimatedTotal = function () {
    tinhCu();
    var a = parseInt(document.getElementById('m-adults').value, 10) || 2;
    var c = parseInt(document.getElementById('m-children').value, 10) || 0;
    document.getElementById('m-total-price').textContent = formatVND(a * selectedModalTour.price);
    var o = document.getElementById('m-old-row');
    if (o && selectedModalTour.originalPrice) document.getElementById('m-old-price').textContent = formatVND(a * selectedModalTour.originalPrice);
    document.getElementById('m-unit-note').textContent = '(' + formatVND(selectedModalTour.price) + '/NL' + (c ? ', chưa gồm trẻ em' : '') + ')';
  };
  window.submitQuickBooking = function (e) {
    e.preventDefault();
    var name = document.getElementById('m-name').value.trim();
    closeBookingModal();
    showToast('Đã gửi yêu cầu giữ chỗ của ' + name + ' — «' + selectedModalTour.title + '». Rooty Trip sẽ gọi/Zalo xác nhận chỗ và giá trước khi giữ tour.');
  };

  /* Số tour trong chữ của mẫu (12 / 8 Nam Đảo / 4 Bắc Đảo) → số tour thật */
  var tong = TOURS_DATA.length, nam = TOURS_DATA.filter(function (t) { return t.regionKey === 'nam-dao'; }).length;
  document.querySelectorAll('.rt-b1-stat strong').forEach(function (s) { if (/^\d+\+$/.test(s.textContent)) s.textContent = tong; });
  var w = document.createTreeWalker(document.querySelector('.rt-v2'), NodeFilter.SHOW_TEXT), n;
  while ((n = w.nextNode())) {
    var v = n.nodeValue;
    if (!/\d/.test(v)) continue;
    v = v.replace(/\(12( tour)?\)/g, '(' + tong + '$1)').replace(/\/ 12\b/g, '/ ' + tong)
      .replace(/(Nam Đảo[^()]*)\(8( tour)?\)/g, '$1(' + nam + '$2)').replace(/(Bắc Đảo[^()]*)\(4( tour)?\)/g, '$1(' + (tong - nam) + '$2)');
    if (v !== n.nodeValue) n.nodeValue = v;
  }
  document.querySelectorAll('.rt-v2 option').forEach(function (o) {
    o.textContent = o.textContent.replace(/\(12 tour\)/, '(' + tong + ' tour)').replace(/\(8 tour\)/, '(' + nam + ' tour)').replace(/\(4 tour\)/, '(' + (tong - nam) + ' tour)');
  });

  initCatalogPage();
})();
