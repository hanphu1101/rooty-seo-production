/* Rooty · Chi tiết tour trong ngày — đúng bố cục mẫu demo /chi-tiet-tour/, một khung cho 10 tour, dữ liệu thật theo từng tour (C):
 * - Nội dung, ảnh, lịch trình, thực đơn, bao gồm, đánh giá: trang tour thật /san-pham/<slug>/ (lay_tour_ngay.py → tour-ngay.json).
 * - Giá ghép người lớn = giá đang bán trên web (chị Hân chốt 09/12/2026 «theo web»); ưu đãi nhóm, trẻ em, tour riêng theo số khách,
 *   vé đi kèm, phụ thu đón, giảm trừ bữa ăn: wiki 02.1–02.8 (bảng giá bán). Tàu gỗ / Kiss of the Sea: giá web, Rooty xác nhận.
 * - Ngày lễ theo «01.1 CSBH chung»: 30/04, 01/05, 02/09/2026 · 01/01/2027 · 30/04, 01/05, 02/09/2027 → +20% sau ưu đãi; Noel, Giỗ Tổ không phụ thu.
 * - Seawalker (tour cano): giá wiki 04.3, một giá cho mọi khách; bỏ trò chơi thể thao biển (không có giá nguồn).
 * - 2 nút như trang tour trên web: «Thanh toán ngay» (chuyển khoản Vietcombank / thẻ qua OnePay) · «Tư vấn»; không sinh mã booking giả.
 */
(function () {
  var D = /*DATA*/{};
  var C = /*TOUR*/{};
  var G4 = C.slug === 'tour-cano-3-dao-phu-quoc';
  var T = G4 ? Object.assign({}, C, D.tour_g4) : C;  // Tour 3 đảo: giữ phần chữ đã duyệt (tour-g4.json)
  var MA = C.ma.split(' · '), MAG = MA[0], MAV = MA[1] || '';
  var CO_VIP = C.vip.length > 0, XN = !!C.xac_nhan;
  var CANO_AT = G4 || C.slug === 'tour-cano-4-dao-cap-treo-1-ngay';  // tour xuất bến Cảng An Thới
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  function $(s) { return document.querySelector(s); }
  function tien(v) { return Math.round(v).toLocaleString('vi-VN') + 'đ'; }
  function k(v) { return (v / 1000).toLocaleString('vi-VN') + 'k'; }
  // Sửa thân hàm của mẫu (hàm toàn cục) bằng cách thay chuỗi rồi gán lại
  function va(ten, doi) {
    var s = window[ten].toString();
    doi.forEach(function (p) { s = s.split(p[0]).join(p[1]); });
    (0, eval)('window.' + ten + ' = ' + s);
  }
  var gio = T.itinerary.length ? T.itinerary[0].time.split(/\s*–\s*/)[0] + ' – ' + T.itinerary[T.itinerary.length - 1].time.split(/\s*–\s*/).pop() : '';
  if (!T.short) T.short = T.name.split(' – ')[0];
  if (!T.lead) T.lead = T.name;

  /* ---- Chính sách & lưu ý (tour khác Tour 3 đảo dựng từ CSBH 01.1 + wiki của tour) ---- */
  if (!G4) {
    T.policy = [
      ['Chốt đặt online', '15h ngày trước ngày đi (giờ Việt Nam); sau 15h vui lòng gọi hotline kiểm tra chỗ'],
      ['Đặt cọc', 'Tối thiểu 30% giá trị tour; phần còn lại thanh toán vào đầu tour, kèm phụ thu phát sinh trong ngày đi'],
      C.huy || ['Hủy tour', 'Miễn phí nếu hủy trước 22h ngày trước ngày đi; hủy sau 22h thu 100% số tiền đã thu'],
      ['Ngày lễ', 'Giá sau ưu đãi × 1,2 (+20%) các ngày 30/4, 1/5, 2/9/2026 · 1/1/2027 · 30/4, 1/5, 2/9/2027. Tết Nguyên Đán 2027 (5–10/2) liên hệ báo giá'],
      ['Khách cũ', 'Giảm thêm 10% trên giá bán, tính sau các ưu đãi khác']
    ];
    if (XN) T.policy.unshift(['Giá & chỗ', 'Giá theo trang tour trên rootytrip.com; Rooty Trip xác nhận chỗ, giá trẻ em và điểm đón khi nhận yêu cầu']);
    T.notes = [
      ['Em bé dưới 1m', 'Miễn phí'],
      ['Trẻ em 1m – dưới 1m4', C.ghep_te ? 'Tour ghép ' + tien(C.ghep_te) + '/khách' + (CO_VIP ? '; tour riêng tính 1/2 vé' + (C.ve[1] ? ' + vé trẻ em đi kèm' : '') : '') : 'Rooty Trip báo giá'],
      ['Từ 1m4 trở lên', 'Tính vé người lớn'],
      ['Lưu ý', 'Lịch trình có thể thay đổi theo thời tiết và điều kiện vận hành thực tế. Khách ăn chay vui lòng báo trước']
    ];
  }

  // Chị Hân 11/12/2026: giờ chốt đặt online cài trong trang quản trị, bên ngoài không hiển thị
  T.policy = T.policy.filter(function (p) { return p[0] !== 'Chốt đặt online'; });

  /* ---- Bảng giá & quy tắc ---- */
  SEAWALKER_SERVICES.length = 0;
  if (CANO_AT) {
    [['sw-exp', 'Seawalker gói Trải nghiệm 10 phút', 1250000], ['sw-std', 'Seawalker gói Tiêu chuẩn 15 phút + chụp hình', 1550000], ['sw-vip', 'Seawalker gói VIP 20 phút', 2150000]]
      .forEach(function (x) { SEAWALKER_SERVICES.push({ id: x[0], name: x[1], listPrice: x[2], price: x[2], unit: 'khách' }); });
  }
  WATERSPORT_SERVICES.length = 0;

  window.createDefaultCmsState = function () {
    function le(id, ten, a, b) { return { id: id, name: ten, start: a, end: b, surchargePct: 20, active: true }; }
    return {
      // Giá niêm yết = giá web + ưu đãi vé 1–4 (wiki); giá bán vé 1–4 = giá web
      tier1: { g4ListAdult: C.gia + C.g1, g4Disc1to4: C.g1, g4Disc5Plus: C.g5, cutoffHour: 15 },
      seasons: [],  // wiki: một giá cả năm, không chia mùa
      holidays: [
        le('h-2026-30-4', 'Lễ 30/4 – 1/5', '2026-04-30', '2026-05-01'), le('h-2026-2-9', 'Quốc khánh 2/9', '2026-09-02', '2026-09-02'),
        le('h-2027-1-1', 'Tết Dương lịch', '2027-01-01', '2027-01-01'), le('h-2027-30-4', 'Lễ 30/4 – 1/5', '2027-04-30', '2027-05-01'),
        le('h-2027-2-9', 'Quốc khánh 2/9', '2027-09-02', '2027-09-02')
      ]
    };
  };
  try { localStorage.removeItem(CMS_STORAGE_KEY); } catch (e) {}
  cmsState = createDefaultCmsState();

  /* Trẻ em tour ghép: giá wiki (đã gồm vé trẻ em đi kèm, sau ưu đãi vé 1–4); mức 1: từ vé thứ 5; mức 2: giá niêm yết */
  window.__rtTeGhep = function (gia, muc) {
    if (!C.ghep_te) return 0;  // chưa có giá nguồn → Rooty báo giá
    return muc === 1 ? C.ghep_te - (C.g5 - C.g1) : muc === 2 ? C.ghep_te + C.g1 : C.ghep_te;
  };
  window.__rtAn = C.an || 0;
  window.__rtCu = C.gia_cu || 0;  // giá gạch ngang = giá cũ đang hiện trên web (không có thì không gạch)

  /* Tour riêng: giá land mỗi khách theo tổng số khách trong đoàn (wiki); trẻ 1m–1m4 theo cột trẻ em hoặc 1/2 vé;
     ưu đãi 10% trên giá land (luôn / từ 10 vé tùy tour); vé đi kèm cộng theo giá niêm yết */
  function bac(so) {
    var r = C.vip.filter(function (x) { return so >= x[0] && so <= x[1]; })[0];
    return r || (so < C.vip[0][0] ? C.vip[0] : C.vip[C.vip.length - 1]);
  }
  window.getVipBasePackage = function (nl, te) {
    var ve = nl + te, toiThieu = C.vip[0][0], r = bac(Math.max(ve, toiThieu));
    var teGia = r[3] != null ? r[3] : r[2] / 2;
    var land = ve < toiThieu ? toiThieu * r[2] : nl * r[2] + te * teGia;
    var giam = (C.vip10 === 'luon' || (C.vip10 === 'tu10' && ve >= 10)) ? Math.round(land * 0.1) : 0;
    var vePhu = nl * C.ve[0] + te * C.ve[1];
    return { pkgBase: land + vePhu, childDiscount: giam, netBase: land + vePhu - giam,
      tierLabel: 'Đoàn ' + Math.max(ve, 1) + ' khách · ' + r[2].toLocaleString('vi-VN') + 'đ/khách' + (giam ? ' · giảm 10%' : '') + (vePhu ? ' + vé đi kèm' : '') };
  };

  /* ---- Điểm đón theo wiki của tour ---- */
  Object.keys(PICKUP_ZONES).forEach(function (key) { delete PICKUP_ZONES[key]; });
  var donGio = T.itinerary.length ? T.itinerary[0].time : '';
  PICKUP_ZONES['std-main'] = { group: 'standard', label: 'Khách sạn / điểm hẹn khu trung tâm (Dương Đông, Bãi Trường, An Thới…)', groupSurcharge: 0,
    note: XN ? '* Rooty Trip xác nhận điểm đón khi nhận yêu cầu' + (donGio ? ' · giờ đón ' + donGio : '') + '.' : '* Xe đón tận sảnh khách sạn' + (donGio ? ' ' + donGio : '') + ' (không phụ thu).' };
  if (Array.isArray(C.don)) {
    C.don.forEach(function (d, i) {
      var key = (d[1] ? 'out-' : 'std-') + i;
      PICKUP_ZONES[key] = { group: d[1] ? 'outside' : 'standard', label: d[0], groupSurcharge: d[1],
        note: d[1] ? '* Phụ thu đón ngoài khu vực (tour ghép): +' + tien(d[1]) + ' / nhóm. Tour riêng: phụ thu theo loại xe, Rooty báo khi xác nhận.' : '* Đón tại ' + d[0] + ' — không phụ thu.' };
    });
  }
  // Tự túc (không dùng xe): giảm 50.000đ/khách ghép, tour riêng theo loại xe (mức chung các tour); VinWonders/Safari không giảm trừ xe (wiki 02.7)
  var TU_TUC = !XN && !/vinwonders/.test(C.slug);
  var NOI_TU_TUC = CANO_AT ? 'Cảng An Thới (09:00)' : 'điểm hẹn theo lịch trình';
  if (TU_TUC) PICKUP_ZONES['self-port'] = { group: 'self', label: 'Tự túc đến ' + NOI_TU_TUC + ' (không dùng xe đưa đón)', groupSurcharge: 0, note: '' };
  bookingState.pickupKey = 'std-main';

  var VIP_DON = 'Tour riêng: phụ thu theo loại xe (Rooty báo)';
  va('renderPickupTable', [
    ["keys: ['std-main', 'std-airport', 'std-suoida', 'std-premier', 'std-onglang', 'std-vinpearl']", "keys: Object.keys(PICKUP_ZONES).filter(x => PICKUP_ZONES[x].group === 'standard')"],
    ["keys: ['out-daiduc', 'out-cuaduong', 'out-hamninh']", "keys: Object.keys(PICKUP_ZONES).filter(x => PICKUP_ZONES[x].group === 'outside')"],
    ["keys: ['self-port']", "keys: Object.keys(PICKUP_ZONES).filter(x => PICKUP_ZONES[x].group === 'self')"],
    ['container.innerHTML = groups.map(', 'container.innerHTML = groups.filter(g => g.keys.length).map('],
    ["'Áp dụng cho cả Tour Ghép (G4) & Tour Riêng VIP (V4)'", "'Không phụ thu'"],
    ["'Tour Ghép (G4): Phụ thu theo nhóm · Xe đón tận nơi'", "'Tour ghép: phụ thu theo nhóm · Xe đón tận nơi'"],
    ["'Tour Riêng VIP (V4): Miễn phí 0đ (đã bao gồm xe riêng)'", "'" + VIP_DON + "'"],
    ['0đ (VIP)</span>', 'Theo xe</span>'],
    ["'NHÓM C · TỰ TÚC RA CẢNG AN THỚI (09:00)'", "'NHÓM C · TỰ TÚC ĐẾN " + NOI_TU_TUC.toUpperCase() + "'"]
  ]);
  va('updatePickupAndLuggageUI', [
    ["'Nhóm C · Tự túc ra Cảng An Thới'", "'Nhóm C · Tự túc'"],
    ['✓ Tự túc ra <strong>Cảng An Thới (09:00)</strong>', '✓ Tự túc đến <strong>' + NOI_TU_TUC + '</strong>'],
    ["statusBadge.textContent = 'Không phụ thu (0đ)';\n            statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';\n            if (trigTag) {\n              trigTag.textContent = '0đ (VIP)';",
     "statusBadge.textContent = 'Phụ thu theo loại xe';\n            statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';\n            if (trigTag) {\n              trigTag.textContent = 'Theo xe';"]
  ]);
  va('openPaymentModal', [
    ["'Tour Ghép (G4)' : 'Tour Riêng VIP (V4)'", "'Tour ghép (" + MAG + ")' : 'Tour riêng (" + MAV + ")'"],
    ["'📍 Điểm đón: Tự túc tập trung tại Cảng An Thới (09:00)'", "'📍 Điểm đón: tự túc đến " + NOI_TU_TUC + "'"],
    ['hoặc gọi 0886 068 886', 'hoặc gọi 088.606.8886'],
    ['Ngày khởi hành này đã khóa đặt online sau ${cmsState.tier1.cutoffHour}h00 ngày N-1. Vui lòng chọn ngày khác', 'Ngày khởi hành này không còn nhận đặt online. Vui lòng chọn ngày khác']
  ]);
  var noteGhep = XN ? '✓ Giá theo trang tour · Rooty Trip xác nhận chỗ và giá khi nhận yêu cầu.'
    : C.g1 === C.g5 ? '✓ ' + MAG + ': Ưu đãi ' + k(C.g1) + '/vé.' : null;
  va('setBookingMode', [
    ["'✓ V4: Cano riêng + Xe riêng + HDV riêng + Ăn trưa theo quy mô đoàn.'",
     "'✓ " + MAV + ": " + (CANO_AT ? 'Cano riêng + ' : '') + "Xe riêng + HDV riêng, giá mỗi khách theo số khách trong đoàn" + (C.ve[0] ? ' + vé đi kèm' : '') + ".'"]
  ].concat(noteGhep ? [["noteEl.textContent = `✓ G4: Vé 1–4 giảm ${(cmsState.tier1.g4Disc1to4 / 1000)}k/vé · Từ vé thứ 5 giảm ${(cmsState.tier1.g4Disc5Plus / 1000)}k/vé.`;", "noteEl.textContent = '" + noteGhep + "';"]] : [])
    .concat([['✓ G4:', '✓ ' + MAG + ':']]));
  va('recalculateBooking', [
    ['displayOld = listAdultUnit > displayUnit ? Math.round(listAdultUnit * dateRules.holidayMultiplier) : null;',
     'displayOld = __rtCu > displayUnit / dateRules.holidayMultiplier ? Math.round(__rtCu * dateRules.holidayMultiplier) : null;'],
    ['Math.round(saleAdult1to4 / 2)', '__rtTeGhep(saleAdult1to4, 0)'],
    ['Math.round(saleAdult5Plus / 2)', '__rtTeGhep(saleAdult5Plus, 1)'],
    ['Math.round(listAdultUnit / 2)', '__rtTeGhep(listAdultUnit, 2)'],
    ['paidPax * 200000', '(bookingState.adult + (' + (G4 ? 'bookingState.child' : '0') + ')) * __rtAn'],
    ['khách × 200k)', 'khách × ' + k(C.an) + ')'],
    ['4. Giảm trừ không dùng bữa trưa (${paidPax}', '4. Giảm trừ không dùng ' + (C.an_ten || 'bữa trưa') + ' (${bookingState.adult + (' + (G4 ? 'bookingState.child' : '0') + ')}'],
    ['1. Giá tour G4 (', '1. Giá tour ghép ' + MAG + ' ('],
    ['1. Giá tour trọn gói VIP V4 (', '1. Giá tour riêng ' + MAV + ' ('],
    ['· đã giảm ${bookingState.child} TE', '· ${bookingState.child} TE'],
    ['5. Giảm trừ tự túc xe đưa đón G4', '5. Giảm trừ tự túc xe đưa đón (tour ghép)'],
    ['5. Giảm trừ tự túc xe VIP', '5. Giảm trừ tự túc xe (tour riêng)']
  ].concat(XN ? [["if (bookingState.returningVerified && tourAfterPromo > 0) {",
    "if (bookingState.mode === 'group' && bookingState.child > 0) lines.push({ label: `Trẻ em (${bookingState.child}): Rooty Trip báo giá`, val: 0 });\n      if (bookingState.returningVerified && tourAfterPromo > 0) {"]] : []));

  /* ---- Ảnh: ảnh thật của trang tour ---- */
  GALLERY_IMAGES.length = 0;
  // alt ảnh trên web có chỗ ghi nhầm tên sản phẩm khác («combo …») → dùng tên tour
  T.gallery.forEach(function (g) { if (!g.cap || /combo/i.test(g.cap)) g.cap = T.short; });
  T.gallery.forEach(function (g) { GALLERY_IMAGES.push({ url: g.img, caption: g.cap }); });
  document.querySelectorAll('[onclick^="openLightbox("]').forEach(function (o) {
    var i = +(o.getAttribute('onclick').match(/\d+/) || [0])[0];
    var im = o.querySelector('img');
    if (!T.gallery[i]) { o.style.display = 'none'; return; }
    if (im) { im.src = T.gallery[i].img; im.alt = T.gallery[i].cap; }
    // chú thích chữ trên ảnh của mẫu (tên đảo của tour cano 4 đảo) → chú thích ảnh thật
    [].forEach.call(o.querySelectorAll('span, p, div'), function (e) { if (!e.children.length && e.textContent.trim() && !e.closest('button')) e.textContent = T.gallery[i].cap; });
  });

  /* ---- Tên, nhãn, đánh giá, chữ cố định của mẫu ---- */
  var h1 = $('#top h1'); if (h1) h1.textContent = T.name;
  var bc = document.querySelector('#top nav[aria-label="Breadcrumb"] span.text-brand-primary'); if (bc) bc.textContent = T.short;
  var chup = T.included.filter(function (x) { return /chụp|media|flycam/i.test(x); })[0];
  document.querySelectorAll('#top span').forEach(function (s) {
    if (s.children.length) return;
    var t = s.textContent.trim();
    if (t === '🔥 Bestseller Nam Đảo') s.textContent = G4 ? '🚤 Tour cano Nam Đảo' : '🗓️ Tour trong ngày';
    if (t === 'Tặng SUP & Flycam miễn phí') { if (G4) s.textContent = 'Chụp ảnh máy cơ & flycam miễn phí'; else if (chup) s.textContent = chup; else s.style.display = 'none'; }
    if (t === 'Mã: G4 · V4') s.textContent = 'Mã: ' + C.ma;
    if (t === '★ 4.9/5') { if (T.rating) s.textContent = '★ ' + T.rating + '/5'; else s.parentNode.style.display = 'none'; }
    if (t === '(1.280+ đánh giá)') s.textContent = '(' + T.reviews + ' đánh giá)';
    if (t === 'Cảng An Thới, Phú Quốc' && !CANO_AT) s.textContent = 'Đón tại khách sạn, Phú Quốc';
    if (t === '07:30 – 16:00' && gio) s.textContent = gio;
  });
  var CHU = [
    ['Giảm đến 20% khi đặt trước cùng tour', 'Giá vé Seawalker, một giá mọi khách'],
    ['Bảng giá Tour Riêng VIP (V4) →', 'Bảng giá tour riêng (' + MAV + ') →'],
    ['Tour Ghép (G4)', 'Tour ghép (' + MAG + ')'], ['Tour Riêng VIP (V4)', 'Tour riêng (' + MAV + ')'],
    ['Hướng dẫn viên (Tour Riêng VIP V4):', 'Hướng dẫn viên (tour riêng ' + MAV + '):'],
    ['Bảng giá Tour Riêng VIP (Mã: V4)', 'Bảng giá tour riêng (mã ' + MAV + ')'], ['Chọn đặt Tour VIP (V4) →', 'Chọn đặt tour riêng →'],
    ['Lưu ý ưu đãi Tour Riêng VIP (V4):', 'Lưu ý tour riêng (' + MAV + '):'],
    ['Yêu cầu đặt Tour 3 Đảo Phú Quốc', 'Yêu cầu đặt ' + T.short]
  ];
  if (!G4) CHU.push(['1m–1m39 (50%)', '1m–1m39'], ['✓ Tour Riêng VIP: Miễn phí hành lý (đã thuê nguyên xe, dùng ghế tùy ý)', '✓ Tour riêng: không phụ thu ghế hành lý (đã thuê nguyên xe)']);
  var di = document.createTreeWalker(document.querySelector('.rt-v2'), NodeFilter.SHOW_TEXT), nut;
  while ((nut = di.nextNode())) {
    var v = nut.nodeValue, tv = v.trim();
    CHU.forEach(function (p) { if (tv === p[0]) v = v.replace(p[0], p[1]); });
    if (v !== nut.nodeValue) nut.nodeValue = v;
  }
  if (!SEAWALKER_SERVICES.length) { var ad = document.getElementById('widget-addons-body'); if (ad) ad.parentElement.style.display = 'none'; }
  var lunch = document.getElementById('opt-no-lunch');
  if (lunch) {
    var nhan = lunch.closest('label');
    if (!C.an) nhan.style.display = 'none';
    else nhan.querySelector('span').textContent = 'Không dùng ' + (C.an_ten || 'bữa trưa') + ' (−' + tien(C.an) + '/khách' + (G4 ? ' có suất ăn' : ' người lớn') + ')';
  }
  if (!CO_VIP) {
    // Tour chỉ đi ghép: ẩn nút tour riêng và bảng giá tour riêng
    var ob = document.getElementById('opt-private'); if (ob) ob.style.display = 'none';
    var gb = document.getElementById('opt-group'); if (gb) gb.parentElement.classList.remove('grid-cols-2');
    document.querySelectorAll('button[onclick="openPriceSheetModal()"]').forEach(function (b) { b.style.display = 'none'; });
  }

  /* ---- Các phần nội dung (giữ khung, thẻ và lớp của mẫu) ---- */
  function dau(phan, tieu) {
    return '<div><span class="inline-flex items-center gap-1.5 bg-brand-soft text-brand-primary border border-brand-border font-heading font-bold text-[11px] uppercase tracking-wider px-3 py-1 rounded-full mb-2.5">' + phan + '</span>' +
      '<h2 class="font-heading font-extrabold text-xl sm:text-2xl text-ink">' + tieu + '</h2></div>';
  }
  var ov = $('#sec-overview');
  if (ov) ov.innerHTML = dau('PHẦN 1 · GIỚI THIỆU &amp; ĐIỂM NHẤN', esc(T.lead)) +
    T.intro.map(function (p) { return '<p class="text-ink-body text-xs sm:text-[13.5px] leading-relaxed">' + esc(p) + '</p>'; }).join('') +
    (T.highlights.length ? '<div class="rounded-2xl bg-brand-soft border border-brand-border p-5 space-y-2.5"><div class="font-heading font-extrabold text-sm text-brand-primary">★ Điểm nổi bật của tour</div>' +
    '<ul class="space-y-2 text-xs sm:text-[13px] text-ink">' + T.highlights.map(function (x) {
      return '<li class="flex items-start gap-2.5"><span class="text-brand-primary font-bold mt-0.5 shrink-0">✓</span><span>' + esc(x) + '</span></li>';
    }).join('') + '</ul></div>' : '');

  var it = $('#sec-itinerary');
  if (it) it.innerHTML = dau('PHẦN 2 · LỊCH TRÌNH' + (T.menu.length ? ' &amp; ẨM THỰC' : ''),
      G4 ? 'Lịch trình chi tiết (07:30 – 16:00) &amp; Thực đơn bữa trưa trên đảo' : 'Lịch trình chi tiết' + (gio ? ' (' + gio + ')' : '') + (T.menu.length ? ' &amp; Thực đơn' : '')) +
    '<div class="relative pl-6 border-l-2 border-brand-border space-y-5 text-xs sm:text-[13.5px]">' + T.itinerary.map(function (s, i, a) {
      var cuoi = i === a.length - 1;
      return '<div class="relative"><span class="absolute -left-[31px] top-0.5 w-3.5 h-3.5 rounded-full ' + (cuoi ? 'bg-brand-accent ring-4 ring-brand-cream' : 'bg-brand-primary ring-4 ring-brand-soft') + '"></span>' +
        '<div class="font-heading font-extrabold ' + (cuoi ? 'text-brand-accent' : 'text-brand-primary') + '">' + esc(s.time + ' · ' + s.title) + '</div>' +
        (s.text ? '<p class="text-ink-body mt-1 leading-relaxed">' + esc(s.text) + '</p>' : '') + '</div>';
    }).join('') + '</div>' +
    (T.menu.length ? '<div class="rounded-2xl bg-surface-alt border border-surface-line p-5"><div class="flex flex-wrap items-center justify-between gap-2 mb-3">' +
    '<h3 class="font-heading font-extrabold text-base text-ink">🍽️ ' + (G4 ? 'Thực đơn bữa trưa hải sản trên đảo' : 'Thực đơn theo chương trình') + '</h3>' +
    '<span class="text-[11px] font-heading font-bold text-brand-primary bg-brand-soft px-2.5 py-1 rounded-full border border-brand-border">Báo trước nếu dùng món chay</span></div>' +
    '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 text-xs">' + T.menu.map(function (m, i) {
      return '<div class="flex items-center gap-2 bg-white px-3 py-2.5 rounded-xl border border-surface-line"><span class="w-5 h-5 rounded-full bg-brand-soft text-brand-primary font-heading font-bold text-[11px] flex items-center justify-center shrink-0">' + (i + 1) + '</span><span class="font-semibold text-ink">' + esc(m) + '</span></div>';
    }).join('') + '</div><p class="text-[11px] text-ink-muted mt-3">Thực đơn có thể thay đổi để đảm bảo chất lượng tốt nhất.</p></div>' : '');

  function cot(co, ds, tieu, phu) {
    var mau = co ? 'brand-primary' : 'brand-accent';
    return '<div class="rounded-2xl ' + (co ? 'bg-brand-soft border border-brand-border' : 'bg-brand-cream border border-brand-creamBorder') + ' p-5 space-y-3">' +
      '<div class="flex items-center gap-2.5 pb-2.5 border-b ' + (co ? 'border-brand-border' : 'border-brand-creamBorder') + '"><span class="w-7 h-7 rounded-xl bg-' + mau + ' text-white flex items-center justify-center font-bold text-sm shrink-0">' + (co ? '✓' : '✕') + '</span>' +
      '<div><h3 class="font-heading font-extrabold text-sm sm:text-base text-' + mau + '">' + tieu + ' (' + ds.length + ' hạng mục)</h3><div class="text-[11px] font-medium text-' + mau + '">' + phu + '</div></div></div>' +
      '<ul class="space-y-2.5 ' + (co ? 'text-ink' : 'text-ink-body') + '">' + ds.map(function (x) {
        return '<li class="flex items-start gap-2.5"><span class="text-' + mau + ' font-bold mt-0.5 shrink-0">' + (co ? '✓' : '✕') + '</span><span>' + esc(x) + '</span></li>';
      }).join('') + '</ul></div>';
  }
  var khong = T.excluded.length ? T.excluded : ['Chi phí cá nhân và các phát sinh ngoài chương trình tour'];
  var inc = $('#sec-included');
  if (inc) inc.innerHTML = dau('PHẦN 3 · BAO GỒM &amp; KHÔNG BAO GỒM', 'Chi tiết Dịch vụ Bao gồm &amp; Không bao gồm') +
    '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-[13px] leading-relaxed">' +
    cot(true, T.included, 'Dịch vụ BAO GỒM', 'Đã gồm trong giá tour (đã gồm VAT 8%)') + cot(false, khong, 'Dịch vụ KHÔNG BAO GỒM', 'Chi phí tự túc hoặc chọn thêm') + '</div>';

  var pol = $('#sec-policy');
  if (pol) pol.innerHTML = dau('PHẦN 4 · CHÍNH SÁCH &amp; LƯU Ý', 'Chính sách đặt cọc, hoàn hủy &amp; Lưu ý quan trọng') +
    '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-[13px] text-ink-body">' +
    '<div class="p-4 rounded-2xl bg-brand-soft border border-brand-border space-y-1.5"><div class="font-heading font-extrabold text-sm text-brand-primary">✓ Đặt cọc, hoàn hủy &amp; ngày lễ</div>' +
    T.policy.map(function (p) { return '<p>• <strong>' + esc(p[0]) + ':</strong> ' + esc(p[1]) + '</p>'; }).join('') + '</div>' +
    '<div class="p-4 rounded-2xl bg-surface-alt border border-surface-line space-y-1.5"><div class="font-heading font-extrabold text-sm text-ink">📏 Trẻ em &amp; Lưu ý</div>' +
    T.notes.map(function (p) { return '<p>• <strong>' + esc(p[0]) + ':</strong> ' + esc(p[1]) + '</p>'; }).join('') + '</div></div>';

  /* ---- Ô ghi chú sau mục 6 (chị Hân 10/12/2026); đánh số mục tạm tính theo số mục đang hiện ---- */
  var khoi6 = document.getElementById('widget-addons-body').parentElement;
  var soGhiChu = khoi6.style.display === 'none' ? 6 : 7;
  khoi6.insertAdjacentHTML('afterend', '<div class="p-3.5 rounded-xl bg-surface-alt border border-surface-line space-y-1.5 text-xs">' +
    '<label for="bk-note" class="block text-[11px] font-heading font-bold uppercase tracking-wider text-ink">' + soGhiChu + '. Ghi chú cho Rooty Trip</label>' +
    '<textarea id="bk-note" rows="3" placeholder="Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…" ' +
    'class="w-full px-3 py-2 rounded-xl border border-surface-line bg-white focus:outline-none focus:border-brand-primary text-xs text-ink resize-y"></textarea></div>');
  var di2 = document.createTreeWalker(document.querySelector('.rt-v2 aside') || document.body, NodeFilter.SHOW_TEXT), n2;
  while ((n2 = di2.nextNode())) if (n2.nodeValue.trim() === '7. Tạm tính giá tour') n2.nodeValue = n2.nodeValue.replace('7.', (soGhiChu + 1) + '.');

  /* ---- 2 nút như trang tour trên web: «Thanh toán ngay» (chuyển khoản / OnePay) · «Tư vấn» ---- */
  var nutCu = document.getElementById('btn-submit-booking');
  nutCu.insertAdjacentHTML('beforebegin', '<div class="grid grid-cols-2 gap-2">' +
    '<button type="button" id="btn-pay-now" onclick="openRtModal(\'pay\')" class="bg-brand-primary hover:bg-brand-hover text-white font-heading font-extrabold text-sm py-3.5 px-3 rounded-xl shadow-cta transition-all">Thanh toán ngay →</button>' +
    '<button type="button" id="btn-advise" onclick="openRtModal(\'tuvan\')" class="bg-white hover:bg-brand-soft border-2 border-brand-primary text-brand-primary font-heading font-extrabold text-sm py-3.5 px-3 rounded-xl transition-all">Tư vấn</button></div>');
  nutCu.style.display = 'none';
  var CHE_DO = 'pay';
  var moModal = openPaymentModal;
  var form = document.getElementById('payment-form');
  var phone = document.getElementById('cust-phone');
  phone.closest('.grid').insertAdjacentHTML('afterend', '<div><label class="block font-heading font-bold text-ink mb-1">Danh xưng</label>' +
    '<select id="cust-title" class="w-full px-3 py-2.5 rounded-xl border border-surface-line bg-surface-alt text-ink font-medium"><option>Anh</option><option>Chị</option><option>Ông</option><option>Bà</option></select></div>' +
    '<div><label class="block font-heading font-bold text-ink mb-1">Email nhận xác nhận <span id="cust-email-sao">*</span></label>' +
    '<input type="email" id="cust-email" placeholder="ten@email.com" class="w-full px-3 py-2.5 rounded-xl border border-surface-line bg-surface-alt focus:bg-white focus:outline-none focus:border-brand-primary text-ink font-medium" /></div>');
  window.openRtModal = function (cd) {
    CHE_DO = cd;
    moModal();
    var hop = document.getElementById('payment-modal');
    var nhan = hop.querySelector('span.inline-block'), tieu = hop.querySelector('h3');
    if (nhan) nhan.textContent = cd === 'pay' ? 'THANH TOÁN ONLINE · ĐÃ GỒM VAT 8%' : 'YÊU CẦU TƯ VẤN · MIỄN PHÍ';
    if (tieu) tieu.textContent = (cd === 'pay' ? 'Thanh toán ' : 'Tư vấn ') + T.short;
    form.querySelector('button[type="submit"]').textContent = cd === 'pay' ? 'Chọn phương thức thanh toán →' : 'Gửi tư vấn →';
    document.getElementById('cust-email').required = cd === 'pay';
    document.getElementById('cust-email-sao').style.display = cd === 'pay' ? '' : 'none';
    document.getElementById('cust-note').value = document.getElementById('bk-note').value;
  };
  window.openPaymentModal = function () { window.openRtModal('pay'); };

  var WEB = 'https://rootytrip.com/wp-content/uploads/2026/09/';
  window.submitPaymentOrder = function (e) {
    e.preventDefault();
    var name = document.getElementById('cust-name').value.trim(), sdt = phone.value.trim();
    var tong = document.getElementById('modal-grand-total').textContent;
    var ok = document.getElementById('payment-success-result');
    if (CHE_DO === 'tuvan') {
      ok.innerHTML = '<div class="p-4 rounded-2xl bg-brand-soft border border-brand-border space-y-2">' +
        '<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-primary text-white font-heading font-bold text-[11px]">✓ ĐÃ GỬI YÊU CẦU TƯ VẤN</div>' +
        '<div class="font-heading font-extrabold text-base text-ink">Cảm ơn ' + esc(name) + '</div>' +
        '<p class="text-ink-body">Rooty Trip sẽ gọi hoặc nhắn Zalo số ' + esc(sdt) + ' để tư vấn ngày đi, điểm đón và giá ' + esc(T.short) + '.</p></div>' +
        '<button type="button" onclick="closePaymentModal()" class="w-full py-3 rounded-xl bg-brand-primary hover:bg-brand-hover text-white font-heading font-bold text-xs">Quay lại trang tour</button>';
      showToast('Đã gửi yêu cầu tư vấn — Rooty Trip sẽ liên hệ.');
    } else {
      // Đúng trang «Xác nhận thanh toán» trên web (chị Hân gửi 10/12/2026): thông tin khách · chọn OnePay (phí dịch vụ +3%) hoặc
      // chuyển khoản Vietcombank (nội dung: Tên + SĐT + Ngày đi) · tóm tắt đặt tour · nút thanh toán
      var tinh = recalculateBooking(), goc = tinh.grandTotal;
      var iso = (document.getElementById('bk-date') || {}).value || '';
      var ngay = iso ? iso.split('-').reverse().join('/') : '';
      var xung = document.getElementById('cust-title').value, mail = document.getElementById('cust-email').value.trim();
      // Điểm đón: khu vực đã chọn + khách sạn / địa chỉ khách nhập (tự túc → điểm hẹn)
      var vung = PICKUP_ZONES[bookingState.pickupKey] || PICKUP_ZONES['std-main'];
      var ks = (document.getElementById('bk-pickup-hotel').value || '').trim();
      var diemDon = vung.group === 'self' ? 'Tự túc đến ' + NOI_TU_TUC : (ks ? ks + ' · ' : '') + vung.label;
      // Mã đơn ngắn làm nội dung chuyển khoản: hệ thống đối soát tiền về theo mã này (trên web: mã đơn của theme)
      var MA_DON = 'RT' + String(Math.floor(100000 + Math.random() * 900000));
      var chep = function (v) { return '<button type="button" class="rt-chep shrink-0 px-2 py-0.5 rounded-md border border-surface-line text-[10.5px] font-bold text-brand-primary" data-v="' + v + '">Chép</button>'; };
      var dong = function (a, b) { return '<div class="flex justify-between gap-3 py-1.5 border-b border-dashed border-surface-line"><span class="text-ink-muted">' + a + '</span><strong class="text-right text-ink">' + b + '</strong></div>'; };
      var the = [['visa', 'Visa'], ['mastercard', 'Mastercard'], ['jcb', 'JCB'], ['amex', 'American Express'], ['atm-noi-dia', 'ATM nội địa']]
        .map(function (x) { return '<img src="' + WEB + 'footer-' + x[0] + '.png" alt="' + x[1] + '" class="h-5 w-auto">'; }).join('');
      ok.innerHTML = '<div class="text-left space-y-3">' +
        '<div class="font-heading font-extrabold text-lg text-brand-primary">Xác nhận thanh toán</div>' +
        '<div class="p-3.5 rounded-2xl bg-white border border-surface-line grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5">' +
        '<div><strong>Tên người đặt:</strong> ' + esc(name) + '</div><div><strong>Danh xưng:</strong> ' + esc(xung) + '</div>' +
        '<div><strong>Email:</strong> ' + esc(mail || '—') + '</div><div><strong>Số điện thoại:</strong> ' + esc(sdt) + '</div>' +
        '<div><strong>Ngày khởi hành:</strong> ' + esc(ngay) + '</div>' +
        '<div style="grid-column:1/-1"><strong>Điểm đón:</strong> ' + esc(diemDon) + '</div></div>' +
        '<div class="font-heading font-bold text-ink">Chọn phương thức thanh toán của bạn:</div>' +
        '<label class="flex items-start gap-3 p-3.5 rounded-2xl bg-white border border-surface-line cursor-pointer">' +
        '<input type="radio" name="rt-pt" value="onepay" class="mt-1"><div class="space-y-1.5"><div><strong class="text-ink">OnePay</strong> ' +
        '<span class="text-brand-primary font-semibold">3% service fee: +3%</span></div><div class="flex flex-wrap items-center gap-1.5">' + the + '</div></div></label>' +
        '<label class="flex items-start gap-3 p-3.5 rounded-2xl bg-white border border-surface-line cursor-pointer">' +
        '<input type="radio" name="rt-pt" value="ck" checked class="mt-1"><div class="space-y-2 w-full"><strong class="text-ink">Chuyển khoản nhanh · quét mã VietQR</strong> ' +
        '<span class="text-brand-primary font-semibold">tự xác nhận khi tiền về</span>' +
        '<p class="text-ink-body">Mở app ngân hàng bất kỳ, quét mã: số tài khoản, số tiền và nội dung đã điền sẵn — bạn chỉ cần bấm chuyển.</p>' +
        '<div class="flex flex-col sm:flex-row gap-3 items-center rounded-xl border border-surface-line p-3">' +
        '<img id="rt-vietqr" src="https://img.vietqr.io/image/970436-1055039999-compact2.png?amount=' + goc + '&addInfo=' + MA_DON + '&accountName=' + encodeURIComponent('CTY CP ROOTY TRIP PHU QUOC') + '" alt="Mã VietQR chuyển khoản Vietcombank Rooty Trip" style="width:130px;height:auto" class="rounded-lg shrink-0">' +
        '<div class="space-y-1 w-full">' +
        '<div><strong>Ngân hàng:</strong> Vietcombank – VCB, Phu Quoc branch</div><div><strong>Tên tài khoản:</strong> CTY CP ROOTY TRIP PHU QUOC</div>' +
        '<div class="flex items-center justify-between gap-2"><span><strong>Số tài khoản:</strong> 1055 03 9999</span>' + chep('1055039999') + '</div>' +
        '<div class="flex items-center justify-between gap-2"><span><strong>Số tiền:</strong> ' + goc.toLocaleString('vi-VN') + 'đ</span>' + chep(String(goc)) + '</div>' +
        '<div class="flex items-center justify-between gap-2"><span><strong>Nội dung:</strong> <span class="text-brand-accent font-bold">' + MA_DON + '</span></span>' + chep(MA_DON) + '</div>' +
        '</div></div></div></label>' +
        '<div class="p-3.5 rounded-2xl border border-dashed border-brand-primary space-y-1">' +
        '<div class="font-heading font-extrabold text-sm text-brand-primary uppercase">Tóm tắt thông tin đặt tour</div>' +
        '<div class="font-heading font-bold text-brand-primary pb-1">' + esc(T.name) + '</div>' +
        dong('Gói dịch vụ', bookingState.mode === 'group' ? 'Tour ghép' : 'Tour riêng') +
        tinh.lines.map(function (l) { return dong(l.label.replace(/^\d+\.\s*/, ''), (l.val < 0 ? '−' : '') + Math.abs(l.val).toLocaleString('vi-VN')); }).join('') +
        '<div id="rt-phi" class="hidden">' + dong('Phí dịch vụ OnePay (3%)', Math.round(goc * 0.03).toLocaleString('vi-VN')) + '</div>' +
        '<div class="text-center font-heading font-extrabold text-base text-ink pt-2" id="rt-tong-tt">' + goc.toLocaleString('en-US') + ' VND</div></div>' +
        '<p class="text-[11px] text-ink-muted">Thông tin cá nhân của bạn sẽ được sử dụng để xử lý đơn hàng, tăng trải nghiệm sử dụng website, và cho các mục đích cụ thể khác đã được mô tả trong ' +
        'chính sách bảo mật của chúng tôi.</p>' +
        '<button type="button" id="btn-pay-booking" class="w-full py-3 rounded-xl bg-brand-primary hover:bg-brand-hover text-white font-heading font-extrabold text-sm">Thanh toán đặt tour</button>' +
        '<button type="button" onclick="closePaymentModal()" class="w-full py-2.5 rounded-xl bg-surface-alt text-ink font-heading font-bold text-xs">Quay lại trang tour</button></div>';
      // OnePay cộng 3% phí dịch vụ vào tổng (như trang web)
      ok.querySelectorAll('input[name="rt-pt"]').forEach(function (r) {
        r.addEventListener('change', function () {
          var op = ok.querySelector('input[name="rt-pt"]:checked').value === 'onepay';
          ok.querySelector('#rt-phi').classList.toggle('hidden', !op);
          ok.querySelector('#rt-tong-tt').textContent = Math.round(op ? goc * 1.03 : goc).toLocaleString('en-US') + ' VND';
        });
      });
      // Bản local không có cổng thanh toán; trên web nút này đi theo luồng thanh toán của theme (như trang vé tham quan)
      ok.querySelectorAll('.rt-chep').forEach(function (b) {
        b.addEventListener('click', function (ev) {
          ev.preventDefault();
          try { navigator.clipboard.writeText(b.dataset.v); } catch (x) {}
          b.textContent = 'Đã chép';
        });
      });
      ok.querySelector('#btn-pay-booking').addEventListener('click', function () {
        var op = ok.querySelector('input[name="rt-pt"]:checked').value === 'onepay';
        if (op) {
          // OnePay (chị Hân 11/12/2026): máy chủ (wpcode-onepay.php) ký tham số bằng khóa OnePay rồi trả link cổng thanh toán
          // (Thẻ tín dụng / ATM / Apple Pay / Google Pay / VietQR…). Khóa chưa cài hoặc bản local → báo rõ, không giả lập.
          var nut = this, tien = Math.round(goc * 1.03);
          nut.disabled = true; nut.textContent = 'Đang chuyển sang cổng OnePay…';
          fetch('/wp-json/rooty/v1/onepay/tao', { method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ma_don: MA_DON, so_tien: tien, tour: T.name, ngay_di: ngay, ten: name, sdt: sdt, email: mail }) })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
            .then(function (d) { if (d && d.url) location.href = d.url; else return Promise.reject('url'); })
            .catch(function () {
              nut.disabled = false; nut.textContent = 'Thanh toán đặt tour';
              if (!ok.querySelector('#rt-op-chua')) nut.insertAdjacentHTML('beforebegin', '<div id="rt-op-chua" class="p-3 rounded-xl bg-brand-cream border border-brand-creamBorder text-[12px] text-ink-body">' +
                '<strong>Cổng OnePay chưa bật.</strong> Khi cài khóa OnePay trên web, nút này chuyển sang trang OnePay để khách chọn thẻ tín dụng, ATM, Apple Pay, Google Pay hoặc VietQR — đơn <strong>' +
                MA_DON + '</strong>, số tiền <strong>' + tien.toLocaleString('en-US') + ' VND</strong>. Hiện bạn có thể chọn chuyển khoản VietQR ở trên.</div>');
            });
          return;
        }
        // Chờ tiền về: trên web, dịch vụ đối soát ngân hàng (SePay / PayOS…) báo về khi có giao dịch đúng mã đơn + số tiền → trang tự chuyển «Đã thanh toán»
        this.style.display = 'none';
        this.insertAdjacentHTML('afterend', '<div id="rt-cho" class="p-3.5 rounded-2xl bg-brand-cream border border-brand-creamBorder space-y-2 text-center">' +
          '<div class="font-heading font-extrabold text-brand-accent">⏳ Đang chờ tiền về tài khoản Rooty Trip…</div>' +
          '<p class="text-ink-body">Chuyển khoản xong, trang này tự báo «Đã thanh toán» sau vài giây và gửi xác nhận qua email / Zalo. Bạn không cần gửi ảnh chụp màn hình.</p>' +
          '<button type="button" id="rt-gia-lap" class="px-3 py-2 rounded-xl border-2 border-dashed border-brand-primary text-brand-primary font-heading font-bold text-[11px]">Bản mẫu: bấm để giả lập «ngân hàng báo tiền về»</button></div>');
        ok.querySelector('#rt-gia-lap').addEventListener('click', function () {
          ok.querySelector('#rt-cho').outerHTML = '<div class="p-4 rounded-2xl bg-brand-soft border border-brand-border space-y-1.5 text-center">' +
            '<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-primary text-white font-heading font-bold text-[11px]">✓ ĐÃ NHẬN THANH TOÁN</div>' +
            '<div class="font-heading font-extrabold text-base text-ink">' + goc.toLocaleString('vi-VN') + 'đ · mã đơn ' + MA_DON + '</div>' +
            '<p class="text-ink-body">Tour đã được giữ chỗ. Rooty Trip gửi xác nhận và thông tin đón qua email ' + esc(mail || '') + ' và Zalo ' + esc(sdt) + '.</p></div>';
          showToast('Đã nhận thanh toán — mã đơn ' + MA_DON);
        });
      });
    }
    form.classList.add('hidden');
    ok.classList.remove('hidden');
  };

  /* Khung «Bảng giá tour riêng»: giá mỗi khách theo số khách (wiki của tour) thay bảng giá đoàn tự đặt của mẫu */
  var psm = document.getElementById('price-sheet-modal');
  if (psm && CO_VIP) {
    var mo = [].filter.call(psm.querySelectorAll('p, div'), function (e) { return /^Trọn gói Cano riêng/.test(e.textContent.trim()) && !e.querySelector('p, div'); })[0];
    if (mo) mo.textContent = 'Tour riêng ' + MAV + ' đi theo lịch trình tour, thời gian linh động tại từng điểm. Giá mỗi khách tính theo tổng số khách trong đoàn (tối thiểu ' + C.vip[0][0] + ' khách); ' +
      'trẻ em 1m – dưới 1m4 ' + (C.vip[0][3] != null ? 'theo giá trẻ em của bậc' : 'tính 1/2 vé') +
      (C.vip10 === 'luon' ? '; giảm 10% trên giá tour' : C.vip10 === 'tu10' ? '; từ 10 vé giảm 10%' : '') +
      (C.ve[0] ? '. Giá chưa gồm vé đi kèm: người lớn ' + tien(C.ve[0]) + ', trẻ em ' + tien(C.ve[1]) + ' mỗi khách.' : '.');
    var tb = psm.querySelector('table');
    if (tb) {
      var th = tb.querySelectorAll('thead th');
      ['Số khách', 'Giá / khách', 'Tổng đoàn (người lớn)', 'Ưu đãi'].forEach(function (x, i) { if (th[i]) th[i].textContent = x; });
      var mau = tb.querySelector('tbody tr'), cls = mau ? [].map.call(mau.children, function (c) { return c.className; }) : [];
      tb.querySelector('tbody').innerHTML = C.vip.map(function (x) {
        var nhan = x[1] >= 999 ? 'Từ ' + x[0] + ' khách' : x[0] === x[1] ? x[0] + ' khách' : x[0] + '–' + x[1] + ' khách';
        var uu = C.vip10 === 'luon' || (C.vip10 === 'tu10' && x[0] >= 10) ? 'Giảm 10%' : '—';
        return '<tr class="' + (mau ? mau.className : '') + '">' + [nhan, tien(x[2]) + (x[3] != null ? ' · TE ' + tien(x[3]) : ''), (x[0] === x[1] ? tien(x[0] * x[2]) : '—'), uu]
          .map(function (v, i) { return '<td class="' + (cls[i] || '') + '">' + v + '</td>'; }).join('') + '</tr>';
      }).join('');
    }
  }

  /* «Tải lịch trình»: nội dung theo dữ liệu thật */
  window.downloadItineraryTxt = function () {
    var dong = ['ROOTY TRIP PHÚ QUỐC – ' + T.name.toUpperCase(), '', 'Hotline / Zalo: 088.606.8886 · cskh@rootytrip.com', '', 'LỊCH TRÌNH'];
    T.itinerary.forEach(function (s) { dong.push(s.time + ' · ' + s.title + (s.text ? ': ' + s.text : '')); });
    if (T.menu.length) dong.push('', 'THỰC ĐƠN: ' + T.menu.join(', '));
    dong.push('', 'BAO GỒM: ' + T.included.join('; '), 'KHÔNG BAO GỒM: ' + khong.join('; '), '', 'CHÍNH SÁCH');
    T.policy.concat(T.notes).forEach(function (p) { dong.push('- ' + p[0] + ': ' + p[1]); });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([dong.join('\n')], { type: 'text/plain;charset=utf-8' }));
    a.download = 'lich-trinh-' + C.slug + '-rooty-trip.txt';
    a.click();
  };

  // Ẩn đồng hồ «Giờ VN · Chốt 15h00» và dòng báo giờ chốt dưới ô ngày; khung báo khóa ngày dùng câu chung
  ['vn-clock-badge', 'topbar-vn-clock'].forEach(function (id) { var e = document.getElementById(id); if (e) e.style.display = 'none'; });
  var dongChot = document.getElementById('cutoff-status-text'); if (dongChot) dongChot.parentElement.style.display = 'none';
  var doiNgayCu = handleDateChange;
  window.handleDateChange = function () {
    doiNgayCu();
    var ly = document.getElementById('date-blocked-reason');
    if (ly) ly.textContent = 'Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.';
  };
  handleDateChange();

  setBookingMode('group');
  renderWidgetAddons();
  recalculateBooking();
})();
