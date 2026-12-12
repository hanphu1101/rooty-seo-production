/* Rooty · Dịch vụ — phần thay demo (chị Hân 09/12/2026)
 * 1. Khách sạn: danh sách lấy từ wiki «KHÁCH SẠN · Thông Tin KS Chi Tiết» (lay_khach_san.py → khach-san.json, build_local.py chèn vào chỗ đánh dấu KS).
 *    Không hiện giá (giá đại lý/Net, không công bố), không điểm đánh giá / số lượt đánh giá tự đặt.
 *    Đặt phòng = gửi yêu cầu, Rooty kiểm phòng trống và báo giá rồi mới xác nhận; không sinh mã giữ phòng.
 * 2. Vé máy bay: chưa có API giá vé (CMS sẽ có ô gắn API) → form yêu cầu, không danh sách chuyến/giá mẫu, không mã PNR giả.
 * Các hàm khai báo ở script demo là biến toàn cục → gán lại ở đây là renderApp() dùng bản mới.
 */
(function () {
  var KS = /*KS*/[];
  HOTELS_DATA.length = 0;
  KS.forEach(function (h) { HOTELS_DATA.push(h); });
  state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 0, amenity: 'ALL', ten: '' };
  // tìm theo tên / địa chỉ, gõ không dấu cũng được (chị Hân 12/12/2026)
  function khongDau(s) { return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd').toLowerCase().trim(); }

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }

  var KHU = ['ALL', 'Dương Đông', 'Bãi Trường', 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl'];
  var HANG = ['ALL', '5 Sao', '4 Sao', '3 Sao', 'Căn hộ'];
  var TIEN_ICH = ['ALL', 'Hồ bơi', 'Gần biển / bãi biển', 'Khu vui chơi trẻ em', 'Đón tiễn sân bay miễn phí'];
  var MAU_KHU = { 'Dương Đông': '#0d9488', 'Bãi Trường': '#0f766e', 'An Thới / Địa Trung Hải': '#f97316', 'Bắc Đảo / Vinpearl': '#b8860b' };

  function locKS() {
    var f = state.hotelFilters;
    return HOTELS_DATA.filter(function (h) {
      if (f.area !== 'ALL' && h.area !== f.area) return false;
      if (f.starType !== 'ALL' && h.starType !== f.starType) return false;
      if (f.amenity !== 'ALL' && h.amenities.indexOf(f.amenity) < 0) return false;
      if (f.ten && khongDau(h.name + ' ' + (h.address || '') + ' ' + h.area).indexOf(khongDau(f.ten)) < 0) return false;
      return true;
    }).sort(function (a, b) { return (b.top - a.top) || (b.stars - a.stars); });
  }

  function radio(name, list, cur, key, nhanAll) {
    return list.map(function (x) {
      return '<label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">' +
        '<input type="radio" name="' + name + '" ' + (cur === x ? 'checked' : '') + ' onchange="updateHotelFilter(\'' + key + '\', \'' + x + '\')" class="accent-brand-green w-4 h-4" />' +
        '<span>' + (x === 'ALL' ? nhanAll : x) + '</span></label>';
    }).join('');
  }

  function theKS(h) {
    var diChuyen = Object.keys(h.travel).filter(function (k) { return h.travel[k] > 0; }).slice(0, 3)
      .map(function (k) { return '~' + h.travel[k] + ' phút tới ' + k; }).join(' · ');
    var nhan = [h.breakfast].concat(h.amenities).filter(Boolean);
    return '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">' +
      '<div class="md:col-span-4 relative min-h-[210px] flex items-center justify-center text-white" style="background:linear-gradient(135deg,' + (MAU_KHU[h.area] || '#0d9488') + ',#123b45)">' +
        '<div class="text-center px-4"><i data-lucide="building-2" class="w-10 h-10 mx-auto opacity-80"></i>' +
        '<div class="text-lg font-extrabold mt-2">' + esc(h.name) + '</div><div class="text-xs opacity-80 mt-1">Ảnh khách sạn: đang cập nhật</div></div>' +
        (h.top ? '<span class="absolute top-3 left-3 bg-slate-900/85 backdrop-blur text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-lg">Rooty ưu tiên đặt</span>' : '') +
      '</div>' +
      '<div class="md:col-span-8 p-5 flex flex-col justify-between"><div>' +
        '<div class="flex flex-wrap items-center gap-2">' +
          '<span class="text-xs font-bold px-2.5 py-0.5 rounded bg-brand-greenLight text-brand-green">' + esc(h.area) + '</span>' +
          '<span class="text-xs font-semibold text-amber-500">' + (h.stars ? '★'.repeat(h.stars) : esc(h.starType)) + '</span></div>' +
        '<h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">' + esc(h.name) + '</h3>' +
        (h.address ? '<p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-green"></i> ' + esc(h.address) + '</p>' : '') +
        (h.rooms.length ? '<p class="text-xs font-semibold text-slate-700 mt-1 flex items-center gap-1.5"><i data-lucide="bed-double" class="w-4 h-4 text-brand-green"></i> Hạng phòng: ' + esc(h.rooms.join(', ')) + '</p>' : '') +
        '<div class="mt-3 flex flex-wrap gap-1.5">' + nhan.map(function (x) {
          return '<span class="inline-flex items-center gap-1 text-[11px] font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg"><i data-lucide="check" class="w-3 h-3 text-brand-green"></i> ' + esc(x) + '</span>';
        }).join('') + '</div>' +
        '<p class="text-[11px] text-slate-500 mt-2">' + [h.checkin && ('Nhận phòng ' + h.checkin + ' · trả phòng ' + h.checkout), diChuyen, h.cancel].filter(Boolean).map(esc).join(' · ') + '</p>' +
      '</div>' +
      '<div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-end justify-between gap-4">' +
        '<div><span class="text-xs text-slate-400">Giá phòng theo ngày & hạng phòng</span><div class="text-lg font-black text-brand-orange">Liên hệ báo giá</div></div>' +
        '<button onclick="openHotelBookingModal(\'' + h.id + '\')" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">' +
          '<i data-lucide="send" class="w-4 h-4"></i> Gửi yêu cầu đặt phòng</button>' +
      '</div></div></article>';
  }

  window.renderHotelsPage = function () {
    var f = state.hotelFilters, ds = locKS();
    return '<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">' +
      '<div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white mb-6 shadow-md">' +
        '<div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>' +
        '<div class="relative p-6 sm:p-8"><div class="flex flex-col md:flex-row md:items-center justify-between gap-4"><div>' +
          '<span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2"><i data-lucide="building-2" class="w-3.5 h-3.5"></i> KHÁCH SẠN ROOTY ĐANG ĐẶT TẠI PHÚ QUỐC</span>' +
          '<h1 class="text-2xl sm:text-3xl font-extrabold">Khách Sạn & Resort Phú Quốc</h1>' +
          '<p class="text-sm text-emerald-100 mt-1 max-w-2xl">Chọn khách sạn và gửi yêu cầu: Rooty Trip kiểm tra phòng trống, báo giá theo ngày ở và hạng phòng, rồi mới xác nhận đặt phòng.</p></div>' +
          '<div class="flex items-center gap-2 text-xs bg-white/15 backdrop-blur border border-white/20 text-white px-4 py-3 rounded-2xl shrink-0"><i data-lucide="info" class="w-4 h-4 text-amber-300 shrink-0"></i>' +
          '<span>Đang hiển thị <strong id="rt-ks-dem">' + ds.length + '</strong> / ' + HOTELS_DATA.length + ' khách sạn</span></div></div>' +
          '<div class="mt-5 pt-4 border-t border-white/15 flex items-center gap-2 overflow-x-auto no-scrollbar"><span class="text-xs font-bold text-emerald-200 shrink-0 mr-1">Khu vực:</span>' +
          KHU.map(function (a) {
            return '<button onclick="updateHotelFilter(\'area\', \'' + a + '\')" class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold border transition ' +
              (f.area === a ? 'bg-brand-orange text-white border-brand-orange shadow' : 'bg-white/10 text-white border-white/20 hover:bg-white/20') + '">' + (a === 'ALL' ? 'Tất cả khu vực' : a) + '</button>';
          }).join('') + '</div></div></div>' +
      '<div class="grid grid-cols-1 lg:grid-cols-12 gap-6"><aside class="lg:col-span-3 space-y-5"><div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5">' +
        '<div class="flex items-center justify-between border-b border-slate-100 pb-3"><h2 class="font-extrabold text-sm text-slate-900 flex items-center gap-2"><i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-green"></i> Bộ Lọc Tìm Kiếm</h2>' +
        '<button onclick="resetHotelFilters()" class="text-xs font-semibold text-brand-orange hover:underline">Đặt lại</button></div>' +
        '<div><label for="rt-ks-ten" class="block text-xs font-bold text-slate-700 mb-2">Tìm tên khách sạn</label>' +
        // kiểu ô viết thẳng (style) — lớp Tailwind pl-9/translate không có trong CSS dựng sẵn nên biểu tượng đè chữ
        '<div style="position:relative"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="position:absolute;left:12px;top:50%;width:16px;height:16px;transform:translateY(-50%);pointer-events:none"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>' +
        '<input id="rt-ks-ten" type="search" autocomplete="off" value="' + esc(f.ten || '') + '" oninput="rtTimKS(this.value)" placeholder="VD: Wyndham, Sol, Vinpearl…" ' +
        'style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px 0 36px;font-size:13px;background:#fff;outline:none" ' +
        '></div></div>' +
        '<div><label class="block text-xs font-bold text-slate-700 mb-2">Hạng sao & loại hình</label><div class="space-y-1.5">' + radio('starTypeFilter', HANG, f.starType, 'starType', 'Tất cả') + '</div></div>' +
        '<div class="pt-3 border-t border-slate-100"><label class="block text-xs font-bold text-slate-700 mb-2">Tiện ích</label><div class="space-y-1.5">' + radio('amenityFilter', TIEN_ICH, f.amenity, 'amenity', 'Tất cả tiện ích') + '</div></div>' +
      '</div></aside><div id="rt-ks-ds" class="lg:col-span-9 space-y-5">' + dsHtml(ds) +
      '</div></div></div>';
  };

  function dsHtml(ds) {
    return ds.length ? ds.map(theKS).join('') :
      '<div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3"><h3 class="text-lg font-bold text-slate-800">Không có khách sạn khớp bộ lọc</h3>' +
      '<p class="text-xs text-slate-500">Chưa thấy khách sạn bạn cần? Gửi yêu cầu, Rooty Trip báo giá khách sạn theo tên bạn muốn.</p>' +
      '<button onclick="resetHotelFilters()" class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Xem tất cả khách sạn</button></div>';
  }
  // Gõ tên: chỉ vẽ lại danh sách (không vẽ lại cả trang → ô nhập không mất con trỏ)
  window.rtTimKS = function (v) {
    state.hotelFilters.ten = v;
    var ds = locKS(), khung = document.getElementById('rt-ks-ds'), dem = document.getElementById('rt-ks-dem');
    if (khung) khung.innerHTML = dsHtml(ds);
    if (dem) dem.textContent = ds.length;
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  window.resetHotelFilters = function () {
    state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 0, amenity: 'ALL', ten: '' };
    renderApp();
  };

  function oNhap(lbl, html) { return '<div><label class="block text-xs font-bold text-slate-700 mb-1">' + lbl + '</label>' + html + '</div>'; }
  var IN = 'class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"';

  function daGui(tieuDe, noiDung) {
    showModal('<div class="p-7 text-center space-y-4"><div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto"><i data-lucide="send" class="w-8 h-8"></i></div>' +
      '<h3 class="text-xl font-black text-slate-900">' + tieuDe + '</h3><p class="text-xs text-slate-500">' + noiDung + '</p>' +
      '<button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button></div>');
  }

  window.openHotelBookingModal = function (id) {
    var h = HOTELS_DATA.find(function (x) { return x.id === id; }) || {};
    showModal('<div class="p-6 space-y-4"><div class="flex items-start justify-between border-b border-slate-100 pb-3"><div>' +
      '<span class="text-[11px] font-bold uppercase text-brand-green">Yêu cầu đặt phòng</span><h3 class="font-extrabold text-lg text-slate-900">' + esc(h.name) + '</h3>' +
      '<p class="text-xs text-slate-500">' + esc(h.area) + (h.cancel ? ' · ' + esc(h.cancel) : '') + '</p></div>' +
      '<button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400"><i data-lucide="x" class="w-5 h-5"></i></button></div>' +
      '<form onsubmit="confirmHotelBooking(event)" class="space-y-3"><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        oNhap('Ngày nhận phòng', '<input type="date" required ' + IN + ' />') + oNhap('Ngày trả phòng', '<input type="date" required ' + IN + ' />') +
        oNhap('Hạng phòng mong muốn', '<select ' + IN + '>' + ['Để Rooty tư vấn'].concat(h.rooms || []).map(function (r) { return '<option>' + esc(r) + '</option>'; }).join('') + '</select>') +
        oNhap('Số phòng · người lớn · trẻ em', '<input type="text" placeholder="VD: 1 phòng · 2 người lớn · 1 trẻ 6 tuổi" ' + IN + ' />') +
        oNhap('Họ tên', '<input type="text" id="hbGuestName" required ' + IN + ' />') + oNhap('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
      '</div><button type="submit" class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">Gửi Yêu Cầu – Chờ Rooty Xác Nhận</button></form></div>');
  };

  window.confirmHotelBooking = function (e) {
    e.preventDefault();
    daGui('Đã Gửi Yêu Cầu Đặt Phòng', 'Yêu cầu này <strong>chưa phải xác nhận đặt phòng</strong>. Rooty Trip sẽ kiểm tra phòng trống với khách sạn, gọi hoặc nhắn Zalo báo giá; phòng chỉ được giữ khi Rooty đã xác nhận.');
  };

  /* Vé máy bay: chờ API (CMS có ô gắn API) */
  window.renderFlightsPage = function () {
    return '<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 animate-fade-in"><div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">' +
      '<div><span class="text-[11px] font-bold uppercase text-brand-green">Vé máy bay đi Phú Quốc (PQC)</span><h1 class="text-2xl font-extrabold text-slate-900 mt-1">Gửi yêu cầu vé máy bay</h1>' +
      '<p class="text-sm text-slate-600 mt-1">Rooty Trip tra chỗ và giá vé theo ngày bay, gọi hoặc nhắn Zalo báo giá trước khi xuất vé. Tra giá vé trực tiếp trên trang đang được kết nối.</p></div>' +
      '<form onsubmit="confirmFlightHold(event)" class="space-y-3"><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        oNhap('Bay từ', '<select ' + IN + '><option>TP. Hồ Chí Minh (SGN)</option><option>Hà Nội (HAN)</option><option>Đà Nẵng (DAD)</option><option>Hải Phòng (HPH)</option><option>Cần Thơ (VCA)</option><option>Nơi khác (ghi ở ghi chú)</option></select>') +
        oNhap('Loại vé', '<select ' + IN + '><option>Khứ hồi</option><option>Một chiều</option></select>') +
        oNhap('Ngày đi', '<input type="date" required ' + IN + ' />') + oNhap('Ngày về', '<input type="date" ' + IN + ' />') +
        oNhap('Số khách (người lớn · trẻ em · em bé)', '<input type="text" required placeholder="VD: 2 người lớn · 1 trẻ em" ' + IN + ' />') +
        oNhap('Ghi chú (giờ bay, hãng, hành lý)', '<input type="text" ' + IN + ' />') +
        oNhap('Họ tên', '<input type="text" required ' + IN + ' />') + oNhap('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
      '</div><button type="submit" class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">Gửi Yêu Cầu Báo Giá Vé</button></form></div></div>';
  };
  window.openFlightHoldModal = function () { navigateTo('flights'); };
  window.confirmFlightHold = function (e) {
    e.preventDefault();
    daGui('Đã Gửi Yêu Cầu Vé Máy Bay', 'Rooty Trip sẽ tra chỗ và giá vé, gọi hoặc nhắn Zalo báo giá. <strong>Vé chỉ được giữ / xuất khi Rooty đã xác nhận</strong> và khách đồng ý giá.');
  };

  /* Thuê xe (chốt 09/12/2026): giá trong wiki NCC.4 là Net, chưa có bảng giá bán → không hiện giá; bỏ xe tự lái & cano charter
     (không có trong NCC.4); tên xe theo xe công ty đời 2025 */
  delete VEHICLE_PRICING.selfdrive;
  delete VEHICLE_PRICING.cano;
  var TEN_XE = { '4': 'Xe 4 chỗ', '7': 'Xe 7 chỗ (Xpander)', '16': 'Xe 16 chỗ (Hyundai Solati / Ford)', '29': 'Xe 29 chỗ (Thaco)', '45': 'Xe 45 chỗ (Thaco)' };
  Object.keys(VEHICLE_PRICING).forEach(function (k) {
    var g = VEHICLE_PRICING[k];
    Object.keys(g.routes).forEach(function (r) { Object.keys(g.routes[r].prices).forEach(function (s) { g.routes[r].prices[s] = 0; }); });
    g.seats.forEach(function (s) { if (TEN_XE[s.id]) s.label = TEN_XE[s.id]; });
  });
  var giaCu = formatPrice;
  window.formatPrice = function (v) { return v ? giaCu(v) : 'Liên hệ báo giá'; };

  if (state.currentView !== 'overview') renderApp();
})();
