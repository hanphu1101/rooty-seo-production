/* Vé máy bay (chị Hân 26/12/2026: «làm giống mẫu»; danh sách chuyến + giá: CHỜ API — chị chọn 26/12; nút «Yêu cầu giữ chỗ», không «giữ chỗ 24h miễn phí»): bố cục như mẫu — banner + khứ hồi / một chiều + điểm đi / đến / ngày / số khách + lọc hãng, khung giờ.
 * Chưa có API giá vé (CLAUDE.md 09/12/2026: không danh sách chuyến / giá mẫu / mã PNR giả) → chỗ danh sách chuyến của mẫu là khung «Gửi yêu cầu báo giá»
 * mang đúng lựa chọn khách vừa chọn; Rooty tra chỗ, báo giá, xác nhận rồi mới xuất vé. Gửi qua CF7 (gui.js bọc confirmFlightHold). */
window.renderFlightsPage = function () {
  var s = state.flightSearch, rt = s.tripType === 'roundtrip';
  var hang = ['ALL', 'Vietnam Airlines', 'Vietjet Air', 'Sun PhuQuoc Airways', 'Korean Air'];
  var gio = { ALL: 'Tất cả giờ bay', morning: 'Buổi sáng (06:00 - 12:00)', afternoon: 'Buổi chiều (12:00 - 18:00)', evening: 'Buổi tối (Sau 18:00)' };
  var ngay = function (d) { var p = String(d || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  var tom = [rt ? 'Khứ hồi' : 'Một chiều', (AIRPORTS[s.origin] || s.origin) + ' → Phú Quốc (PQC)', 'đi ' + ngay(s.departDate) + (rt && s.returnDate ? ' · về ' + ngay(s.returnDate) : ''),
    s.passengers + ' hành khách', 'hãng: ' + (s.airlineFilter === 'ALL' ? 'tất cả' : s.airlineFilter), 'giờ bay: ' + gio[s.timeFilter].toLowerCase()].join(' · ');
  var o = function (lbl, html) { return '<div><label class="block text-xs font-bold text-slate-600 mb-1">' + lbl + '</label>' + html + '</div>'; };
  var IN = 'class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green"';
  return '<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">' +
    '<div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6"><div class="relative bg-slate-900 text-white p-6 sm:p-8">' +
      '<img src="' + state.mediaAssets.flightsCard + '" alt="Vé máy bay đi Phú Quốc" class="absolute inset-0 w-full h-full object-cover opacity-35" />' +
      '<div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>' +
      '<div class="relative flex flex-wrap items-center justify-between gap-4"><div>' +
        '<span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-1.5"><i data-lucide="plane" class="w-3.5 h-3.5"></i> GỬI YÊU CẦU · ROOTY TRA CHỖ &amp; BÁO GIÁ</span>' +
        '<h1 class="text-2xl sm:text-3xl font-extrabold">Vé Máy Bay Đi Phú Quốc (PQC)</h1></div>' +
        '<div class="inline-flex bg-white/15 backdrop-blur p-1 rounded-xl border border-white/20">' +
          '<button onclick="updateFlightSearch(\'tripType\', \'roundtrip\')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ' + (rt ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white') + '">Khứ hồi</button>' +
          '<button onclick="updateFlightSearch(\'tripType\', \'oneway\')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ' + (!rt ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white') + '">Một chiều</button>' +
      '</div></div></div>' +
      '<div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">' +
        '<div class="lg:col-span-3"><label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label><select onchange="updateFlightSearch(\'origin\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">' +
          Object.keys(AIRPORTS).map(function (c) { return '<option value="' + c + '"' + (s.origin === c ? ' selected' : '') + '>' + AIRPORTS[c] + '</option>'; }).join('') + '</select></div>' +
        '<div class="lg:col-span-3"><label class="block text-xs font-bold text-slate-600 mb-1">Điểm đến</label><input type="text" readonly value="Phú Quốc (PQC)" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-brand-green" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Ngày đi</label><input type="date" value="' + s.departDate + '" onchange="updateFlightSearch(\'departDate\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Ngày về</label><input type="date" value="' + s.returnDate + '"' + (rt ? '' : ' disabled') + ' onchange="updateFlightSearch(\'returnDate\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green disabled:bg-slate-100 disabled:text-slate-400" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Số hành khách</label><select onchange="updateFlightSearch(\'passengers\', Number(this.value))" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">' +
          [1, 2, 3, 4, 5, 6].map(function (n) { return '<option value="' + n + '"' + (s.passengers === n ? ' selected' : '') + '>' + n + ' Hành khách</option>'; }).join('') + '</select></div>' +
      '</div></div>' +
    '<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 flex flex-wrap items-center justify-between gap-4"><div class="flex flex-wrap items-center gap-2"><span class="text-xs font-bold text-slate-500">Hãng bay:</span>' +
      hang.map(function (al) { return '<button onclick="updateFlightSearch(\'airlineFilter\', \'' + al + '\')" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ' + (s.airlineFilter === al ? 'bg-brand-green text-white border-brand-green' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-brand-green') + '">' + (al === 'ALL' ? 'Tất cả hãng' : al) + '</button>'; }).join('') +
      '</div><div class="flex items-center gap-2"><span class="text-xs font-bold text-slate-500">Khung giờ:</span><select onchange="updateFlightSearch(\'timeFilter\', this.value)" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700">' +
      Object.keys(gio).map(function (k) { return '<option value="' + k + '"' + (s.timeFilter === k ? ' selected' : '') + '>' + gio[k] + '</option>'; }).join('') + '</select></div></div>' +
    '<div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm"><div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">' +
      '<div class="flex items-start gap-3.5 lg:w-2/5"><div class="w-12 h-12 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0"><i data-lucide="plane" class="w-6 h-6"></i></div>' +
        '<div><h3 class="font-extrabold text-slate-900 text-base">Yêu cầu giữ chỗ &amp; báo giá vé</h3><p class="text-xs text-slate-500 mt-1 leading-relaxed">Rooty Trip tra chỗ và giá vé các hãng theo hành trình bạn chọn, gọi hoặc nhắn Zalo báo giá. <strong>Vé chỉ được giữ / xuất khi Rooty đã xác nhận</strong> và bạn đồng ý giá. Tra giá vé trực tiếp trên trang đang được kết nối.</p>' +
        '<div class="mt-3 text-xs font-semibold text-brand-green bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 flex items-start gap-1.5"><i data-lucide="route" class="w-4 h-4 shrink-0"></i><span>' + tom + '</span></div></div></div>' +
      '<form onsubmit="confirmFlightHold(event)" class="lg:w-3/5 grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        '<input type="text" readonly tabindex="-1" name="Hành trình" aria-label="Hành trình" value="' + tom.replace(/"/g, '') + '" class="hidden" />' +
        o('Họ tên', '<input type="text" required placeholder="Nguyễn Thị Lan" ' + IN + ' />') + o('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
        '<div class="sm:col-span-2">' + o('Ghi chú (giờ bay mong muốn, hành lý, trẻ em / em bé)', '<input type="text" ' + IN + ' />') + '</div>' +
        '<button type="submit" class="sm:col-span-2 w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition inline-flex items-center justify-center gap-2"><i data-lucide="ticket" class="w-4 h-4"></i> Yêu Cầu Giữ Chỗ</button>' +
      '</form></div></div>' +
  '</div>';
};
/* Ngày mặc định của mẫu (20/12/2026) đã qua → ngày đi = hôm nay + 7, ngày về = + 3 đêm; ô ngày đã qua trên trang (tìm nhanh) cũng đẩy lên */
(function () {
  var iso = function (n) { var d = new Date(); d.setDate(d.getDate() + n); return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); };
  var hom = iso(0), s = state.flightSearch;
  if (!s.departDate || s.departDate < hom) { s.departDate = iso(7); s.returnDate = iso(10); }
  var sua = function () { document.querySelectorAll('.rt-v2 input[type="date"], #modalContainer input[type="date"], #modalContainer input[type="datetime-local"]').forEach(function (i) { if (i.value && i.value.slice(0, 10) < hom) i.value = i.type === 'datetime-local' ? iso(7) + i.value.slice(10) : iso(7); }); };
  sua();
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(sua).observe(app, { childList: true, subtree: true });
  var mc = document.getElementById('modalContainer');
  if (mc) new MutationObserver(sua).observe(mc, { childList: true, subtree: true });
  if (typeof renderApp === 'function' && state.currentView === 'flights') renderApp();
})();
