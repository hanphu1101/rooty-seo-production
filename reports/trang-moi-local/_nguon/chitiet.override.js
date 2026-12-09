/* Rooty · Chi tiết tour mới — đúng bố cục mẫu demo /chi-tiet-tour/, dữ liệu thật:
 * - Giá, ưu đãi, VIP, phụ thu, giảm trừ, cọc/hủy, trẻ em: wiki «02.1 Tour cano 4 đảo Nam đảo (G4/V4)» (hiệu lực 15/10/2026, cập nhật 25/10/2026)
 *   + «01.1 CSBH chung» (ngày lễ: 30/04, 01/05, 02/09/2026 · 01/01/2027 · 30/04, 01/05, 02/09/2027 → +20% sau ưu đãi; Noel, Giỗ Tổ không phụ thu).
 * - Nội dung, ảnh, lịch trình, thực đơn, bao gồm: trang tour thật /san-pham/tour-cano-3-dao-phu-quoc/ (tour web = mã G4).
 * - Seawalker: giá wiki 04.3 (một giá cho mọi khách); bỏ lặn bình khí & trò chơi thể thao biển (không có giá nguồn).
 * - Đặt tour = gửi yêu cầu, Rooty xác nhận; không sinh mã booking / không hiện số tài khoản.
 */
(function () {
  var D = /*DATA*/{};
  var T = D.tour_g4;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  function $(s) { return document.querySelector(s); }

  /* ---- Bảng giá & quy tắc ---- */
  SEAWALKER_SERVICES.length = 0;
  [['sw-exp', 'Seawalker gói Trải nghiệm 10 phút', 1250000], ['sw-std', 'Seawalker gói Tiêu chuẩn 15 phút + chụp hình', 1550000], ['sw-vip', 'Seawalker gói VIP 20 phút', 2150000]]
    .forEach(function (x) { SEAWALKER_SERVICES.push({ id: x[0], name: x[1], listPrice: x[2], price: x[2], unit: 'khách' }); });
  WATERSPORT_SERVICES.length = 0;

  window.createDefaultCmsState = function () {
    function le(id, ten, a, b) { return { id: id, name: ten, start: a, end: b, surchargePct: 20, active: true }; }
    return {
      tier1: { g4ListAdult: 800000, g4Disc1to4: 100000, g4Disc5Plus: 150000, cutoffHour: 15 },
      seasons: [],  // wiki 02.1: một giá từ 15/10/2026, không chia mùa
      holidays: [
        le('h-2026-30-4', 'Lễ 30/4 – 1/5', '2026-04-30', '2026-05-01'), le('h-2026-2-9', 'Quốc khánh 2/9', '2026-09-02', '2026-09-02'),
        le('h-2027-1-1', 'Tết Dương lịch', '2027-01-01', '2027-01-01'), le('h-2027-30-4', 'Lễ 30/4 – 1/5', '2027-04-30', '2027-05-01'),
        le('h-2027-2-9', 'Quốc khánh 2/9', '2027-09-02', '2027-09-02')
      ]
    };
  };
  try { localStorage.removeItem(CMS_STORAGE_KEY); } catch (e) {}
  cmsState = createDefaultCmsState();

  /* Tour riêng V4: giá mỗi khách theo tổng số vé trong đoàn (tối thiểu 2 khách); trẻ 1m–1m4 = 1/2 vé; từ 10 vé giảm 10% */
  var V4 = [[2, 3500000], [3, 2600000], [4, 2100000], [5, 1700000], [6, 1500000], [7, 1300000], [8, 1200000], [9, 1100000], [10, 1100000], [11, 990000],
    [12, 900000], [13, 900000], [14, 850000], [15, 850000], [16, 850000], [17, 800000], [18, 800000], [19, 750000], [20, 750000], [21, 750000], [22, 700000], [23, 700000], [24, 700000]];
  window.getVipBasePackage = function (nl, te) {
    var ve = nl + te, so = Math.min(Math.max(ve, 2), 24);
    var mot = V4.filter(function (x) { return x[0] === so; })[0][1];
    var tong = ve < 2 ? 2 * mot : nl * mot + te * mot / 2;
    var giam = ve >= 10 ? Math.round(tong * 0.1) : 0;
    return { pkgBase: tong, childDiscount: giam, netBase: tong - giam, tierLabel: 'Đoàn ' + Math.max(ve, 1) + ' khách · ' + mot.toLocaleString('vi-VN') + 'đ/khách' + (giam ? ' · giảm 10% từ 10 vé' : '') };
  };

  /* ---- Ảnh: ảnh thật của trang tour ---- */
  GALLERY_IMAGES.length = 0;
  T.gallery.forEach(function (g) { GALLERY_IMAGES.push({ url: g.img, caption: g.cap }); });
  document.querySelectorAll('[onclick^="openLightbox("] img').forEach(function (im) {
    var i = +(im.closest('[onclick^="openLightbox("]').getAttribute('onclick').match(/\d+/) || [0])[0];
    if (T.gallery[i]) { im.src = T.gallery[i].img; im.alt = T.gallery[i].cap; }
  });

  /* ---- Tên, nhãn, đánh giá ---- */
  var h1 = $('#top h1'); if (h1) h1.textContent = T.name;
  var bc = document.querySelector('#top nav[aria-label="Breadcrumb"] span.text-brand-primary'); if (bc) bc.textContent = T.short;
  document.querySelectorAll('#top span').forEach(function (s) {
    if (s.children.length) return;
    var t = s.textContent.trim();
    if (t === '🔥 Bestseller Nam Đảo') s.textContent = '🚤 Tour cano Nam Đảo';
    if (t === 'Tặng SUP & Flycam miễn phí') s.textContent = 'Chụp ảnh máy cơ & flycam miễn phí';
    if (t === '★ 4.9/5') s.textContent = '★ ' + T.rating + '/5';
    if (t === '(1.280+ đánh giá)') s.textContent = '(' + T.reviews + ' đánh giá)';
  });

  /* ---- Các phần nội dung (giữ khung, thẻ và lớp của mẫu) ---- */
  function dau(phan, tieu) {
    return '<div><span class="inline-flex items-center gap-1.5 bg-brand-soft text-brand-primary border border-brand-border font-heading font-bold text-[11px] uppercase tracking-wider px-3 py-1 rounded-full mb-2.5">' + phan + '</span>' +
      '<h2 class="font-heading font-extrabold text-xl sm:text-2xl text-ink">' + tieu + '</h2></div>';
  }
  var ov = $('#sec-overview');
  if (ov) ov.innerHTML = dau('PHẦN 1 · GIỚI THIỆU &amp; ĐIỂM NHẤN', esc(T.lead)) +
    T.intro.map(function (p) { return '<p class="text-ink-body text-xs sm:text-[13.5px] leading-relaxed">' + esc(p) + '</p>'; }).join('') +
    '<div class="rounded-2xl bg-brand-soft border border-brand-border p-5 space-y-2.5"><div class="font-heading font-extrabold text-sm text-brand-primary">★ Điểm nổi bật của tour</div>' +
    '<ul class="space-y-2 text-xs sm:text-[13px] text-ink">' + T.highlights.map(function (x) {
      return '<li class="flex items-start gap-2.5"><span class="text-brand-primary font-bold mt-0.5 shrink-0">✓</span><span>' + esc(x) + '</span></li>';
    }).join('') + '</ul></div>';

  var it = $('#sec-itinerary');
  if (it) it.innerHTML = dau('PHẦN 2 · LỊCH TRÌNH &amp; ẨM THỰC', 'Lịch trình chi tiết (07:30 – 16:00) &amp; Thực đơn bữa trưa trên đảo') +
    '<div class="relative pl-6 border-l-2 border-brand-border space-y-5 text-xs sm:text-[13.5px]">' + T.itinerary.map(function (s, i, a) {
      var cuoi = i === a.length - 1;
      return '<div class="relative"><span class="absolute -left-[31px] top-0.5 w-3.5 h-3.5 rounded-full ' + (cuoi ? 'bg-brand-accent ring-4 ring-brand-cream' : 'bg-brand-primary ring-4 ring-brand-soft') + '"></span>' +
        '<div class="font-heading font-extrabold ' + (cuoi ? 'text-brand-accent' : 'text-brand-primary') + '">' + esc(s.time + ' · ' + s.title) + '</div>' +
        '<p class="text-ink-body mt-1 leading-relaxed">' + esc(s.text) + '</p></div>';
    }).join('') + '</div>' +
    '<div class="rounded-2xl bg-surface-alt border border-surface-line p-5"><div class="flex flex-wrap items-center justify-between gap-2 mb-3">' +
    '<h3 class="font-heading font-extrabold text-base text-ink">🍽️ Thực đơn bữa trưa hải sản trên đảo</h3>' +
    '<span class="text-[11px] font-heading font-bold text-brand-primary bg-brand-soft px-2.5 py-1 rounded-full border border-brand-border">Báo trước nếu dùng món chay</span></div>' +
    '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 text-xs">' + T.menu.map(function (m, i) {
      return '<div class="flex items-center gap-2 bg-white px-3 py-2.5 rounded-xl border border-surface-line"><span class="w-5 h-5 rounded-full bg-brand-soft text-brand-primary font-heading font-bold text-[11px] flex items-center justify-center shrink-0">' + (i + 1) + '</span><span class="font-semibold text-ink">' + esc(m) + '</span></div>';
    }).join('') + '</div><p class="text-[11px] text-ink-muted mt-3">Thực đơn có thể thay đổi để đảm bảo chất lượng tốt nhất.</p></div>';

  function cot(co, ds, tieu, phu) {
    var mau = co ? 'brand-primary' : 'brand-accent';
    return '<div class="rounded-2xl ' + (co ? 'bg-brand-soft border border-brand-border' : 'bg-brand-cream border border-brand-creamBorder') + ' p-5 space-y-3">' +
      '<div class="flex items-center gap-2.5 pb-2.5 border-b ' + (co ? 'border-brand-border' : 'border-brand-creamBorder') + '"><span class="w-7 h-7 rounded-xl bg-' + mau + ' text-white flex items-center justify-center font-bold text-sm shrink-0">' + (co ? '✓' : '✕') + '</span>' +
      '<div><h3 class="font-heading font-extrabold text-sm sm:text-base text-' + mau + '">' + tieu + ' (' + ds.length + ' hạng mục)</h3><div class="text-[11px] font-medium text-' + mau + '">' + phu + '</div></div></div>' +
      '<ul class="space-y-2.5 ' + (co ? 'text-ink' : 'text-ink-body') + '">' + ds.map(function (x) {
        return '<li class="flex items-start gap-2.5"><span class="text-' + mau + ' font-bold mt-0.5 shrink-0">' + (co ? '✓' : '✕') + '</span><span>' + esc(x) + '</span></li>';
      }).join('') + '</ul></div>';
  }
  var inc = $('#sec-included');
  if (inc) inc.innerHTML = dau('PHẦN 3 · BAO GỒM &amp; KHÔNG BAO GỒM', 'Chi tiết Dịch vụ Bao gồm &amp; Không bao gồm') +
    '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-[13px] leading-relaxed">' +
    cot(true, T.included, 'Dịch vụ BAO GỒM', 'Đã gồm trong giá tour (đã gồm VAT 8%)') + cot(false, T.excluded, 'Dịch vụ KHÔNG BAO GỒM', 'Chi phí tự túc hoặc chọn thêm') + '</div>';

  var pol = $('#sec-policy');
  if (pol) pol.innerHTML = dau('PHẦN 4 · CHÍNH SÁCH &amp; LƯU Ý', 'Chính sách đặt cọc, hoàn hủy &amp; Lưu ý quan trọng') +
    '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-[13px] text-ink-body">' +
    '<div class="p-4 rounded-2xl bg-brand-soft border border-brand-border space-y-1.5"><div class="font-heading font-extrabold text-sm text-brand-primary">✓ Đặt cọc, hoàn hủy &amp; ngày lễ</div>' +
    T.policy.map(function (p) { return '<p>• <strong>' + esc(p[0]) + ':</strong> ' + esc(p[1]) + '</p>'; }).join('') + '</div>' +
    '<div class="p-4 rounded-2xl bg-surface-alt border border-surface-line space-y-1.5"><div class="font-heading font-extrabold text-sm text-ink">📏 Trẻ em &amp; Lưu ý đi đảo</div>' +
    T.notes.map(function (p) { return '<p>• <strong>' + esc(p[0]) + ':</strong> ' + esc(p[1]) + '</p>'; }).join('') + '</div></div>';

  /* ---- Đặt tour = gửi yêu cầu (Rooty xác nhận chỗ rồi gửi thông tin thanh toán) ---- */
  window.submitPaymentOrder = function (e) {
    e.preventDefault();
    var name = document.getElementById('cust-name').value.trim();
    var ok = document.getElementById('payment-success-result');
    ok.innerHTML = '<div class="p-4 rounded-2xl bg-brand-soft border border-brand-border space-y-2">' +
      '<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-primary text-white font-heading font-bold text-[11px]">✓ ĐÃ GỬI YÊU CẦU ĐẶT TOUR</div>' +
      '<div class="font-heading font-extrabold text-base text-ink">Cảm ơn ' + esc(name) + '</div>' +
      '<p class="text-ink-body">Yêu cầu này <strong>chưa phải xác nhận đặt tour</strong>. Rooty Trip kiểm tra chỗ trống, gọi hoặc nhắn Zalo xác nhận ngày đi, điểm đón và giá, ' +
      'rồi gửi thông tin đặt cọc (tối thiểu 30% giá trị tour). Phần còn lại thanh toán vào đầu tour.</p></div>' +
      '<button type="button" onclick="closePaymentModal()" class="w-full py-3 rounded-xl bg-brand-primary hover:bg-brand-hover text-white font-heading font-bold text-xs">Quay lại trang tour</button>';
    document.getElementById('payment-form').classList.add('hidden');
    ok.classList.remove('hidden');
    showToast('Đã gửi yêu cầu đặt tour — Rooty Trip sẽ liên hệ xác nhận.');
  };

  /* Khung «Bảng giá Tour Riêng VIP (V4)»: bảng giá mỗi khách theo số khách (wiki 02.1) thay bảng giá đoàn tự đặt của mẫu */
  var psm = document.getElementById('price-sheet-modal');
  if (psm) {
    var mo = [].filter.call(psm.querySelectorAll('p, div'), function (e) { return /^Trọn gói Cano riêng/.test(e.textContent.trim()) && !e.querySelector('p, div'); })[0];
    if (mo) mo.textContent = 'Tour riêng V4 đi theo lịch trình tour, thời gian linh động tại từng điểm. Giá mỗi khách tính theo tổng số khách trong đoàn (tối thiểu 2 khách); trẻ em 1m – dưới 1m4 tính 1/2 vé; từ 10 vé giảm 10%.';
    var tb = psm.querySelector('table');
    if (tb) {
      var th = tb.querySelectorAll('thead th');
      ['Số khách', 'Giá / khách', 'Tổng đoàn (người lớn)', 'Ưu đãi'].forEach(function (x, i) { if (th[i]) th[i].textContent = x; });
      var mau = tb.querySelector('tbody tr'), cls = mau ? [].map.call(mau.children, function (c) { return c.className; }) : [];
      tb.querySelector('tbody').innerHTML = V4.map(function (x) {
        var tong = x[0] * x[1];
        return '<tr class="' + (mau ? mau.className : '') + '">' + [(x[0] === 24 ? 'Từ 24 khách' : x[0] + ' khách'), x[1].toLocaleString('vi-VN') + 'đ', (x[0] === 24 ? '—' : tong.toLocaleString('vi-VN') + 'đ'), (x[0] >= 10 ? 'Giảm 10%' : '—')]
          .map(function (v, i) { return '<td class="' + (cls[i] || '') + '">' + v + '</td>'; }).join('') + '</tr>';
      }).join('');
    }
  }

  /* «Tải lịch trình»: nội dung theo dữ liệu thật */
  window.downloadItineraryTxt = function () {
    var dong = ['ROOTY TRIP PHÚ QUỐC – ' + T.name.toUpperCase(), '', 'Hotline / Zalo: 088.606.8886 · cskh@rootytrip.com', '', 'LỊCH TRÌNH'];
    T.itinerary.forEach(function (s) { dong.push(s.time + ' · ' + s.title + ': ' + s.text); });
    dong.push('', 'THỰC ĐƠN TRƯA: ' + T.menu.join(', '), '', 'BAO GỒM: ' + T.included.join('; '), 'KHÔNG BAO GỒM: ' + T.excluded.join('; '), '', 'CHÍNH SÁCH');
    T.policy.concat(T.notes).forEach(function (p) { dong.push('- ' + p[0] + ': ' + p[1]); });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([dong.join('\n')], { type: 'text/plain;charset=utf-8' }));
    a.download = 'lich-trinh-tour-3-dao-phu-quoc-rooty-trip.txt';
    a.click();
  };

  renderWidgetAddons();
  recalculateBooking();
})();
