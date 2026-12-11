/* Rooty · Tour trọn gói & Combo mới — đúng bố cục mẫu demo /combo-du-lich-phu-quoc/, dữ liệu thật (chị Hân 09/12/2026 duyệt cách làm):
 * - 9 tour trọn gói + 12 combo: tên, giá «từ», nhãn, điểm nổi bật, ảnh, lịch trình theo ngày lấy từ web (lay_tron_goi.py → tron-goi.json).
 * - Tour CT7–CT10: giá ghép theo số khách theo wiki 03.2 (01/10–31/12/2026, đã gồm VAT 8%, CHƯA gồm khách sạn); trẻ 1m–dưới 1m4 = 75%; cọc 70%.
 * - Khách sạn: danh sách thật (wiki KHÁCH SẠN), không hiện giá đêm (giá Net) → Rooty báo giá phòng.
 * - Vé máy bay / tàu / phà: chưa có API → Rooty báo giá theo ngày; lịch: ngày lễ +20% & Tết → báo giá; bỏ «còn X chỗ», phụ thu cuối tuần.
 * - Đặt = gửi yêu cầu giữ chỗ (chưa thanh toán), Rooty xác nhận rồi hướng dẫn cọc.
 */
(function () {
  var D = /*DATA*/{}, KS = /*KS*/[];
  var TG = D.tron_goi;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  var fmtCu = fmtVND;
  window.fmtVND = function (n) { return n > 0 ? fmtCu(n) : 'Liên hệ'; };

  /* ---- Khách sạn thật (2 khu như mẫu): Bắc Đảo / Nam Đảo (An Thới – Địa Trung Hải) ---- */
  var anhKhu = { 'Bắc Đảo': D.tickets[1] && D.tickets[1].img, 'Nam Đảo': D.tickets[0] && D.tickets[0].img };
  var BIDANH = { 'Wyndham Garden': 'aurora', 'Wyndham Grand': 'laracine', 'Venice Hotel': 'venice', 'Times Corner Amalfi': 'amalfi', 'Sakurakyo': 'routine' };
  PARTNER_HOTELS.length = 0;
  KS.forEach(function (h) {
    var khu = /Bắc Đảo/.test(h.area) ? 'Bắc Đảo' : (/An Thới/.test(h.area) ? 'Nam Đảo' : '');
    if (!khu) return;
    PARTNER_HOTELS.push({ id: BIDANH[h.name] || h.id, name: h.name, area: khu, location: h.address || khu, stars: h.starType,
      room: h.rooms.join(', ') || 'Theo khách sạn', perk: (h.amenities.join(' · ') || h.breakfast || 'Rooty báo giá theo ngày'),
      pricePerNight: 0, tourSurcharge: 0, img: anhKhu[khu] });
  });

  /* ---- Lịch khởi hành: mỗi ngày từ ngày mai; ngày lễ (CSBH 01.1) +20% → báo giá; Tết 2027 → báo giá ---- */
  var LE = { '2027-01-01': 'Tết Dương lịch', '2027-04-30': 'Lễ 30/4', '2027-05-01': 'Lễ 1/5', '2027-09-02': 'Quốc khánh 2/9' };
  var THU = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
  Object.keys(TOUR_CALENDAR).forEach(function (k) { delete TOUR_CALENDAR[k]; });
  var d = new Date(); d.setHours(0, 0, 0, 0); d.setDate(d.getDate() + 1);
  while (d < new Date(2027, 1, 1)) {
    var iso = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    var m = iso.slice(0, 7), le = LE[iso];
    (TOUR_CALENDAR[m] = TOUR_CALENDAR[m] || []).push({ iso: iso, label: iso.slice(8) + '/' + iso.slice(5, 7), weekday: le || THU[d.getDay()],
      surcharge: 0, seats: le ? 'Báo giá' : 'Rooty xác nhận', hot: false, consultOnly: !!le,
      reason: le ? le + ': giá tour sau ưu đãi × 1,2 (+20%) theo chính sách bán hàng — Rooty báo giá chính xác.' : '' });
    d.setDate(d.getDate() + 1);
  }
  if (!TOUR_CALENDAR['2026-12']) TOUR_CALENDAR['2026-12'] = [];
  tourMonth = TOUR_CALENDAR['2026-12'].length ? '2026-12' : '2027-01';
  tourDateObj = TOUR_CALENDAR[tourMonth][0];

  /* ---- Vé bay / tàu / phà: chờ API → mỗi tuyến một lựa chọn «Rooty báo giá» ---- */
  Object.keys(FLIGHT_OPTIONS).forEach(function (k) {
    var r = FLIGHT_OPTIONS[k];
    var mot = function (h) { return [{ id: k + '-' + h, airline: 'Rooty báo giá theo ngày', code: 'Theo yêu cầu', dep: '—', arr: '—', bag: 'Theo hạng vé / chuyến tàu', price: 0, checkFare: true }]; };
    r.outbound = mot('di'); r.inbound = mot('ve');
  });
  Object.keys(FERRY_VEHICLES).forEach(function (k) {
    FERRY_VEHICLES[k].price = 0;
    FERRY_VEHICLES[k].requireCheck = k !== 'none';
    FERRY_VEHICLES[k].label = FERRY_VEHICLES[k].label.replace(/\s*\(\+[^)]*\)/, k === 'none' ? '' : ' (Rooty báo giá)');
  });

  /* ---- Tour trọn gói ---- */
  /* Lịch trình từng ngày (chị Hân 11/12/2026, kiểu thẻ NGÀY + dòng thời gian): gộp dòng «Tham quan:» + các điểm ngắn
   * bên dưới thành một mục có danh sách; dòng mở đầu bằng giờ (08:30 – 11:30) hoặc buổi (Buổi trưa, Chiều, Tối…) thành nhãn giờ;
   * ngày chỉ ghi «Ngày 1:» thì lấy dòng đầu làm tiêu đề, «Ăn uống: …» làm nhãn bữa ăn, bỏ dòng «Khách sạn: …» / «Lịch trình chi tiết…» */
  function moc(l) {
    var m = l.match(/^(\d{1,2}[:h]\d{2}(?:\s*[–-]\s*\d{1,2}[:h]\d{2})?)\s*[:–-]?\s*(.*)$/);
    if (m) return { time: m[1].replace(/h/, ':').replace(/\s*[–-]\s*/, ' – '), desc: m[2] };
    m = l.match(/^(Buổi sáng|Buổi trưa|Buổi chiều|Buổi tối|Sáng|Trưa|Chiều|Tối|Sau bữa tối|Sau đó)\b[,:]?\s*(.*)$/i);
    if (m && m[2]) return { time: m[1].charAt(0).toUpperCase() + m[1].slice(1), desc: m[2].charAt(0).toUpperCase() + m[2].slice(1) };
    return { time: '', desc: l };
  }
  function nhieuNgay(p) {
    if (!p.days.length) return [{ day: 'LỊCH TRÌNH', title: 'Xem lịch trình chi tiết trên trang tour', meals: 'Theo chương trình', slots: [{ time: '', desc: '<a href="' + esc(p.url) + '" class="text-brand font-bold underline">Mở trang tour trên rootytrip.com →</a>' }] }];
    return p.days.filter(function (x) { return /^Ngày\s*\d/i.test(x.title); }).map(function (x, i) {
      var an = (x.title.match(/\(([^)]*)\)\s*$/) || [])[1] || '';
      var ten = x.title.replace(/^Ngày\s*\d+\s*[:–-]?\s*/i, '').replace(/\s*\([^)]*\)\s*$/, '');
      var dong = x.lines.map(function (l) { return l.replace(/^[–\-•]\s*/, '').replace(/\s+([.,:])/g, '$1').trim(); }).filter(Boolean);
      if (!ten && dong.length) ten = dong.shift();
      var slots = [], dau = null;
      dong.forEach(function (l) {
        var mAn = l.match(/^Ăn uống\s*:\s*(.+)$/i);
        if (mAn) { an = an || mAn[1]; return; }
        if (/^(Khách sạn\s*:|Lịch trình chi tiết)/i.test(l)) return;
        var ngan = l.length <= 70 && !/[.!]$/.test(l);
        if (dau && (ngan || /^[^:]{2,40}:\s/.test(l))) { dau.sub.push(l); return; }
        var m = moc(l);
        dau = /:$/.test(l) ? { time: m.time, desc: m.desc.replace(/:$/, ''), sub: [] } : null;
        slots.push(dau || { time: m.time, desc: m.desc, sub: [] });
      });
      return { day: 'NGÀY ' + (i + 1), title: esc(ten), meals: esc(an || 'Theo chương trình'),
        slots: slots.map(function (s) {
          return { time: esc(s.time), desc: esc(s.desc) + (s.sub.length ? '<ul class="rt-it-sub">' + s.sub.map(function (x) {
            var k = x.match(/^([^:]{2,40}):\s(.+)$/);
            return '<li>' + (k ? '<strong>' + esc(k[1]) + ':</strong> ' + esc(k[2]) : esc(x)) + '</li>';
          }).join('') + '</ul>' : '') };
        }) };
    });
  }
  // Ảnh sản phẩm trên web lẫn biểu tượng nhỏ 16–24px (2023/10: thoi-gian, tien, sao, dia-diem, a, fghf) → bỏ khỏi khung ảnh
  TG.tours.concat(TG.combos).forEach(function (p) {
    p.imgs = p.imgs.filter(function (u) { return !/\/2023\/10\/(thoi-gian|tien|sao|dia-diem|a|fghf)\.jpg$/.test(u); });
  });
  TOURS.length = 0;
  TG.tours.forEach(function (p, i) {
    var tau = /Vé Tàu/i.test(p.name);
    TOURS.push({ id: 't' + (i + 1), code: p.code || ('RT-TG' + (i + 1)), url: p.url, tiers: p.tiers, basePrice: p.price,
      title: p.name, badge: p.tag && p.tag !== p.code ? p.tag : (p.code ? 'Mã ' + p.code : 'Tour trọn gói'), badgeColor: 'bg-brand-accent',
      duration: /4N3Đ|4 ngày/i.test(p.name) ? '4N3Đ' : '3N2Đ', transport: tau ? 'Vé Tàu' : 'Land Tour', origin: tau ? 'Rạch Giá / Hà Tiên' : 'Phú Quốc',
      hotel: p.code ? 'Chưa gồm khách sạn · Rooty báo giá phòng' : 'Khách sạn theo chương trình', price: p.price,
      tags: p.items.slice(0, 3), img: p.imgs[0], subImgs: p.imgs.slice(1, 5),
      highlights6: p.items.slice(0, 6).map(function (x) { return { icon: '✓', label: 'Trong tour', val: esc(x) }; }),
      itinerary: nhieuNgay(p) });
  });
  activeTour = TOURS[0];

  /* ---- Combo ---- */
  COMBOS.length = 0;
  TG.combos.forEach(function (p, i) {
    var n = /4N3Đ|4 ngày/i.test(p.name) ? 3 : (/2N1Đ|2 ngày/i.test(p.name) ? 1 : 2);
    var bac = /Wyndham|Vinpearl|Grand World|Vin\b|Bắc/i.test(p.name + ' ' + p.items.join(' '));
    var ks = PARTNER_HOTELS.filter(function (h) { return (p.name + ' ' + p.items.join(' ')).indexOf(h.name) >= 0; })[0];
    COMBOS.push({ id: 'cb' + (i + 1), code: 'RT-CB' + (i + 1), url: p.url, imgs: p.imgs, title: p.name,
      duration: (n + 1) + 'N' + n + 'Đ', nights: n, area: ks ? ks.area : (bac ? 'Bắc Đảo' : 'Nam Đảo'), defaultHotelId: ks ? ks.id : (bac ? 'aurora' : 'venice'),
      badge: p.tag || 'Combo', price: p.price, tags: p.items.slice(0, 3), img: p.imgs[0] });
  });
  Object.keys(COMBO_MOODS).forEach(function (k) {
    var re = { islands: /đảo|cano/i, 'cable-car': /cáp treo|Hòn Thơm/i, family: /gia đình|Vin/i, sunset: /Địa Trung Hải|hoàng hôn|pháo hoa|Hillside/i }[k];
    COMBO_MOODS[k] = re ? COMBOS.filter(function (c) { return re.test(c.title + ' ' + c.tags.join(' ')); }).map(function (c) { return c.id; }) : [];
  });
  activeCombo = COMBOS[0];

  /* ---- Tính giá tour: giá theo số khách (CT7–CT10) + trẻ em 75%; khách sạn / vé: báo giá ---- */
  // Chị Hân 10/12/2026: bỏ lịch khởi hành & bảng giá theo ngày/số khách — chỉ một giá (giá tour trên web)
  function giaTheoKhach() {
    activeTour.price = activeTour.basePrice;
  }
  var lichSec = document.getElementById('td-calendar-grid');
  if (lichSec) {
    lichSec.closest('section').style.display = 'none';
    // đánh lại số mục (mục 1 đã ẩn)
    document.querySelectorAll('#page-tour-detail section h2').forEach(function (h) {
      var w = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), n;
      while ((n = w.nextNode())) { if (/^\D{0,4}\d+\.\s/.test(n.nodeValue)) { n.nodeValue = n.nodeValue.replace(/(\d+)\./, function (_, so) { return (so - 1) + '.'; }); break; } }
    });
  }
  // Chị Hân 11/12/2026: trang chi tiết Tour trọn gói & Combo bỏ mục «Phân bổ khách sạn lưu trú theo từng đêm»; đánh lại số các mục sau
  ['#page-tour-detail', '#page-combo-detail'].forEach(function (trang) {
    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];
    if (!bo) return;
    var muc = bo.closest('section');
    muc.style.display = 'none';
    var sau = false;
    document.querySelectorAll(trang + ' section h2').forEach(function (h) {
      if (h === bo) { sau = true; return; }
      if (!sau) return;
      var w = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), n;
      while ((n = w.nextNode())) { if (/^\D{0,4}\d+\.\s/.test(n.nodeValue)) { n.nodeValue = n.nodeValue.replace(/(\d+)\./, function (_, so) { return (so - 1) + '.'; }); break; } }
    });
  });
  // Chọn ngày đi bằng ô ngày trong khung đặt tour (thay cho lịch)
  var oNgay = document.getElementById('td-sb-date');
  if (oNgay) {
    var tatCa = [].concat.apply([], Object.keys(TOUR_CALENDAR).sort().map(function (m) { return TOUR_CALENDAR[m]; }));
    oNgay.style.display = 'none';
    oNgay.insertAdjacentHTML('afterend', '<input type="date" id="td-date-input" class="border border-slate-300 rounded-lg px-2 py-1 text-xs font-bold text-brand" min="' +
      tatCa[0].iso + '" max="' + tatCa[tatCa.length - 1].iso + '" value="' + tourDateObj.iso + '" aria-label="Ngày khởi hành">');
    document.getElementById('td-date-input').addEventListener('change', function () {
      var v = this.value, d = tatCa.filter(function (x) { return x.iso === v; })[0];
      if (!d) { this.value = tourDateObj.iso; return; }
      tourMonth = v.slice(0, 7); tourDateObj = d;
      renderTourFlights(); updateTourStickyBox();
    });
  }
  var lichCu = renderTourCalendar;
  window.renderTourCalendar = function () { giaTheoKhach(); lichCu(); };
  /* 4 ô điểm nổi bật đầu trang chi tiết Tour trọn gói / Combo (chị Hân 11/12/2026): Lịch trình & lưu trú · Trải nghiệm nổi bật ·
   * Đặc quyền Rooty Trip · Đưa đón & hỗ trợ. Nội dung lấy từ dữ liệu từng tour trên web (tên, điểm nổi bật, lịch trình);
   * dữ liệu có khối p.quick {luu_tru, trai_nghiem, dac_quyen, dua_don} (ô nhập trong trang quản trị khi lên web) thì dùng khối đó.
   * Không tự đặt quyền lợi: tour không ghi quà tặng thì ô 3 ghi dịch vụ Rooty thật (tư vấn, báo giá miễn phí). */
  function oNhanh(o, ds) {
    var luoi = o && o.closest('.grid');
    if (!luoi) return;
    // giữ khối cũ (ẩn) vì hàm vẽ trang của mẫu còn ghi vào các ô trong đó; khối mới đặt ngay sau
    luoi.style.display = 'none';
    var moi = luoi.nextElementSibling;
    if (!moi || !moi.classList.contains('rt-q4')) { moi = document.createElement('div'); moi.className = 'rt-q4 mb-5'; luoi.after(moi); }
    moi.innerHTML = ds.map(function (x) {
      return '<div class="rt-q ' + x[0] + '"><div class="rt-q-nhan">' + x[1] + '</div><div class="rt-q-noi">' + esc(x[2]) + '</div>' +
        (x[3] ? '<div class="rt-q-phu">' + esc(x[3]) + '</div>' : '') + '</div>';
    }).join('');
  }
  function quick(p, loai) {
    var Q = p.quick || {};
    var chu = [p.title].concat(p.tags || [], (p.days || []).reduce(function (a, d) { return a.concat(d.title, d.lines || []); }, [])).join(' \n ');
    var dong = chu.split(' \n ');
    var tim = function (re) { return dong.filter(function (x) { return re.test(x); })[0]; };
    var ks = (tim(/^Khách sạn\s*:/i) || '').replace(/^Khách sạn\s*:\s*/i, '');
    if (!ks && loai === 'combo') ks = ((p.title.match(/(?:Tại|ở)\s+(.+)$/i) || [])[1] || '').replace(/\s*[–-].*$/, '');
    var tl = p.duration || '';
    var luu = Q.luu_tru || (tl + ' · ' + (ks || (p.hotel && /Chưa gồm/.test(p.hotel) ? 'Chưa gồm khách sạn · Rooty báo giá phòng' : 'Khách sạn theo chương trình')));
    var tn = Q.trai_nghiem || (p.tags || []).filter(function (x) { return !/^(Khách sạn|Căn hộ|Phòng)/i.test(x); }).slice(0, 2).join(' · ') || 'Xem lịch trình chi tiết';
    var dongQua = tim(/(^|\s)Tặng\s|Flycam|quay phim|chụp ảnh miễn phí|miễn phí chụp/i) || '';
    if (/flycam/i.test(dongQua) && !/^\W*Tặng/i.test(dongQua)) dongQua = 'Chụp ảnh & quay Flycam trong tour';
    var qua = Q.dac_quyen || dongQua.replace(/^[–\-•✓]\s*/, '') || 'Rooty tư vấn lịch trình & báo giá miễn phí';
    var don = tim(/đón.*(sân bay|bến tàu|cảng)|(sân bay|bến tàu).*đón/i), hdv = tim(/HDV|hướng dẫn viên/i);
    var dd = Q.dua_don || ((don ? 'Đón tiễn sân bay/bến tàu' : 'Đưa đón theo chương trình') + (hdv ? ' · HDV đi cùng' : ''));
    return [['', '⏱️ LỊCH TRÌNH &amp; LƯU TRÚ', luu.length > 70 ? luu.slice(0, 68) + '…' : luu],
      ['', '✨ TRẢI NGHIỆM NỔI BẬT', tn],
      ['vang', '🎁 ĐẶC QUYỀN ROOTY TRIP', qua.length > 70 ? qua.slice(0, 68) + '…' : qua],
      ['cam', '🚐 ĐƯA ĐÓN &amp; HỖ TRỢ', dd, 'Hỗ trợ báo giá vé máy bay / tàu']];
  }
  var chiTietCu = renderTourDetail;
  window.renderTourDetail = function () {
    chiTietCu();
    var q = document.getElementById('td-qua'); if (q) q.textContent = activeTour.tags[0] || 'Theo lịch trình tour';
    var tg = TG.tours.filter(function (x) { return x.url === activeTour.url; })[0] || {};
    oNhanh(document.getElementById('td-spec-dur'), quick({ title: activeTour.title, tags: activeTour.tags, days: tg.days, duration: activeTour.duration, hotel: activeTour.hotel, quick: tg.quick }, 'tour'));
  };
  var tourCu = updateTourStickyBox;
  window.updateTourStickyBox = function () {
    var t = activeTour, cu = t.price;
    giaTheoKhach();
    if (t.price !== cu) lichCu();  // số khách đổi bậc giá → vẽ lại lịch
    tourCu();
    var nl = t.price, te = t.tiers && t.tiers.length ? Math.round(t.price * 0.75) : 0;
    var tong = tourPax.adult * nl + tourPax.child * te;
    function g(id, v) { var e = document.getElementById(id); if (e) e.textContent = v; }
    g('td-sb-unit', fmtVND(nl));
    g('td-sb-breakdown-mini', 'Giá tour đã gồm VAT 8%' + (t.tiers && t.tiers.length ? ', chưa gồm khách sạn' : '') + ' · Phòng, vé bay/tàu/phà: Rooty báo giá');
    g('td-sb-seats', tourDateObj.seats);
    g('td-sb-adult-sub', fmtVND(nl) + ' / khách');
    g('td-sb-child-sub', te ? fmtVND(te) + ' / bé (75%)' : 'Rooty báo giá');
    g('td-sb-infant-sub', 'Dưới 1m: miễn phí tour');
    g('td-sb-total', fmtVND(tong) + (tourPax.child && !te ? ' + trẻ em' : ''));
    g('mob-bar-total', fmtVND(tong));
    var don = document.getElementById('td-single-note'); if (don) don.classList.add('hidden');
  };

  /* ---- Tính giá combo: giá trọn gói trên web / người lớn; đổi khách sạn, trẻ em, vé: Rooty báo giá ---- */
  var comboCu = updateComboCalculation;
  window.updateComboCalculation = function () {
    comboCu();
    var c = activeCombo, them = 0;
    document.querySelectorAll('.cd-addon-chk:checked').forEach(function (k) { them += parseInt(k.dataset.price, 10) || 0; });
    var nl = c.price ? c.price + them : 0, tong = comboPax.adult * nl;
    function g(id, v) { var e = document.getElementById(id); if (e) e.textContent = v; }
    g('cd-sb-unit', fmtVND(nl));
    g('cd-sb-tier', 'Theo chương trình combo trên web');
    g('cd-sb-adult-sub', fmtVND(nl) + (nl ? ' / khách' : ''));
    g('cd-sb-child-sub', 'Rooty báo giá');
    g('cd-sb-infant-sub', 'Rooty báo giá');
    g('cd-sb-total', fmtVND(tong) + (comboPax.child + comboPax.infant ? ' + trẻ em' : ''));
    g('mob-bar-total', fmtVND(tong));
    var don = document.getElementById('cd-single-note'); if (don) don.classList.add('hidden');
    var b = document.getElementById('cd-date-status-badge');
    if (b && /Sẵn quỹ phòng/.test(b.textContent)) b.textContent = '✓ Rooty kiểm tra phòng';
    var im = document.getElementById('cd-main-img'); if (im && c.img) im.src = c.img;
    g('cd-img-caption', c.title);
    g('cd-qua', c.tags[0] || 'Theo chương trình combo');
    var cg = TG.combos.filter(function (x) { return x.url === c.url; })[0] || {};
    oNhanh(document.getElementById('cd-qua'), quick({ title: c.title, tags: c.tags, days: cg.days, duration: c.duration, quick: cg.quick }, 'combo'));
  };

  /* ---- Gửi yêu cầu: không hứa «15 phút», không mã tiếp nhận ---- */
  var guiCu = submitBookingDemo;
  window.submitBookingDemo = function () {
    guiCu();
    function g(id, v) { var e = document.getElementById(id); if (e) e.textContent = v; }
    g('successCodeBadge', 'Yêu cầu chưa thanh toán');
    g('successMessage', 'Rooty Trip kiểm tra chỗ, khách sạn và vé, gọi hoặc nhắn Zalo báo giá chính xác. Yêu cầu chỉ được giữ khi Rooty đã xác nhận; khi chốt, đặt cọc theo chính sách (tour trọn gói, combo: tối thiểu 70%).');
  };

  /* Số đếm trong nút lọc: theo dữ liệu thật */
  var dem = {
    'Tất cả Combo': COMBOS.length, 'Danh mục Combo': COMBOS.length,
    'Combo 2N1Đ': COMBOS.filter(function (c) { return c.nights === 1; }).length,
    'Combo 3N2Đ': COMBOS.filter(function (c) { return c.nights === 2; }).length,
    'Combo 4N3Đ': COMBOS.filter(function (c) { return c.nights === 3; }).length,
    '🌅 Cụm Nam Đảo': COMBOS.filter(function (c) { return c.area === 'Nam Đảo'; }).length,
    '🎡 Cụm Bắc Đảo': COMBOS.filter(function (c) { return c.area === 'Bắc Đảo'; }).length
  };
  document.querySelectorAll('[data-dem]').forEach(function (s) { s.textContent = s.dataset.dem + ' (' + dem[s.dataset.dem] + ')'; });

  /* Ảnh ghép trang chi tiết combo: ảnh của chính combo đó trên web */
  var comboCu2 = updateComboCalculation;
  window.updateComboCalculation = function () {
    comboCu2();
    var anh = (activeCombo.imgs || []).slice(1);
    var o = 0;
    document.querySelectorAll('#page-combo-detail img').forEach(function (im) {
      if (im.id === 'cd-main-img' || im.closest('#cd-night-hotels, [id*="hotel"]')) return;
      if (/unsplash/.test(im.src) || im.dataset.rtAnh) { if (anh[o]) { im.src = anh[o++]; im.dataset.rtAnh = '1'; } }
    });
  };

  /* Ảnh nền banner 2 danh mục + ảnh nhỏ: ảnh mạng của mẫu → ảnh thật của Rooty */
  var anhRooty = [D.tickets[0], D.tickets[3], D.tickets[1], D.tickets[5], D.tickets[2], D.tickets[4]].filter(Boolean).map(function (x) { return x.img; });
  var k = 0;
  document.querySelectorAll('#page-tour-catalog img, #page-combo-catalog img').forEach(function (im) {
    if (/unsplash/.test(im.src)) im.src = anhRooty[k++ % anhRooty.length];
  });

  /* Banner 2 danh mục theo kiểu banner Tour trong ngày (chị Hân 10/12/2026): nền xanh, chữ trái + 3 ô số liệu, 3 ảnh ghép phải,
     ô tìm kiếm trắng bên dưới. Giữ nguyên nhãn, tiêu đề, mô tả, ô tìm của mẫu; số liệu tính từ dữ liệu thật */
  function thoiLuong(ds) {
    var n = ds.map(function (x) { return x.nights != null ? x.nights : (x.duration === '4N3Đ' ? 3 : 2); });
    var a = Math.min.apply(null, n), b = Math.max.apply(null, n);
    return a === b ? (a + 1) + 'N' + a + 'Đ' : (a + 1) + 'N' + a + 'Đ – ' + (b + 1) + 'N' + b + 'Đ';
  }
  function banner1(cu, so, anh, nhan, nhanTim) {
    if (!cu) return;
    var b = document.createElement('div');
    b.className = 'rt-banner-1';
    b.innerHTML = '<div class="rt-b1-wrap"><div class="rt-b1-grid"><div>' +
      '<div class="rt-b1-badge">' + cu.querySelector('[class$="-badge"]').innerHTML + '</div>' +
      '<h1 class="rt-b1-title">' + cu.querySelector('h1').innerHTML + '</h1>' +
      '<p class="rt-b1-desc">' + cu.querySelector('[class$="-desc"], [class$="-sub"]').innerHTML + '</p>' +
      '<div class="rt-b1-stats">' + so.map(function (x) { return '<div class="rt-b1-stat"><strong>' + x[0] + '</strong><span>' + x[1] + '</span></div>'; }).join('') + '</div></div>' +
      '<div class="rt-b1-collage">' + anh.map(function (x, i) {
        return '<button type="button" class="rt-b1-card' + (i ? '' : ' large') + '" aria-label="' + esc(nhan) + '"><img src="' + x.img + '" alt="' + esc(x.name) + '">' +
          '<span class="rt-b1-hover-cta" aria-hidden="true">' + nhan + ' →</span></button>';
      }).join('') + '</div></div><div class="rt-b1-search"></div></div>';
    var tim = b.querySelector('.rt-b1-search');
    var gu = cu.querySelector('.rt-b3-moods');
    if (gu) {
      gu.className = 'rt-b1-tabs';
      gu.querySelectorAll('.rt-b3-mood').forEach(function (x) { x.classList.add('rt-b1-tab'); });
      gu.insertAdjacentHTML('beforeend', '<span class="rt-b1-note">' + nhanTim + '</span>');
      tim.appendChild(gu);
    } else tim.insertAdjacentHTML('beforeend', '<div class="rt-b1-tabs"><span class="rt-b1-note" style="margin-left:0">' + nhanTim + '</span></div>');
    tim.appendChild(cu.querySelector('form'));
    cu.replaceWith(b);
    // Bấm ảnh ghép → kéo xuống danh sách ngay dưới banner
    b.querySelectorAll('.rt-b1-card').forEach(function (c) { c.addEventListener('click', function () { b.nextElementSibling.scrollIntoView({ behavior: 'smooth' }); }); });
  }
  var V = D.tickets;
  banner1(document.querySelector('#page-tour-catalog .rt-banner-2'),
    [[TOURS.length, 'Chương trình tour'], [thoiLuong(TOURS), 'Lịch trình'], ['2025', 'Đời xe công ty']],
    [V[0], V[3], V[1]], 'Xem tour', 'Lọc nhanh theo thời lượng hoặc tên tour');
  banner1(document.querySelector('#page-combo-catalog .rt-banner-3'),
    [[COMBOS.length, 'Combo đang bán'], [new Set(PARTNER_HOTELS.map(function (h) { return h.name; })).size, 'Khách sạn Nam &amp; Bắc Đảo'], [thoiLuong(COMBOS), 'Thời lượng']],
    [V[4], V[2], V[5]], 'Xem combo', 'Chọn gu trải nghiệm để lọc combo');

  if (typeof renderTourCatalog === 'function') renderTourCatalog();
  if (typeof renderComboCatalog === 'function') renderComboCatalog();
})();
