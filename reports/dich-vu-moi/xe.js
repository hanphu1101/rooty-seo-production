/* Thuê xe (chị Hân 26/12/2026: «lấy xe của công ty thôi»): bảng giá xe công ty từ 01/01/2027 (CMS · window.RT_DV_XE, nạp từ wiki NCC.4 «Giá xe Cty từ 1.1.2027»).
 * Giao diện giữ của mẫu (nút tuyến, bảng giá theo tuyến, máy tính cước bên phải); mỗi tuyến = 1 nút, mỗi khu đón = 1 dòng, giá theo xe 7 / 16 / 29 / 45 chỗ.
 * Ô trống / 0 = «Liên hệ báo giá». Ngày đón trước mốc áp dụng = «Liên hệ báo giá». Đặt xe vẫn là gửi yêu cầu chờ Rooty xác nhận. */
(function () {
  var X = window.RT_DV_XE || {}, N = X.nhom || [];
  if (!N.length || typeof VEHICLE_PRICING === 'undefined') return;
  var XE = [{ id: '7', label: 'Xe 7 chỗ (Xpander)' }, { id: '16', label: 'Xe 16 chỗ (Hyundai Solati / Ford)' }, { id: '29', label: 'Xe 29 chỗ (Thaco)' }, { id: '45', label: 'Xe 45 chỗ (Thaco)' }];
  var ICON = ['plane-landing', 'ship', 'ship', 'map', 'map-pin', 'ferris-wheel', 'map-pin', 'mountain', 'map-pin', 'gauge'];
  Object.keys(VEHICLE_PRICING).forEach(function (k) { delete VEHICLE_PRICING[k]; });
  N.forEach(function (n, i) {
    var routes = {};
    n.dong.forEach(function (d, j) { routes['r' + j] = { name: d.khu, prices: { '7': d.g7 || 0, '16': d.g16 || 0, '29': d.g29 || 0, '45': d.g45 || 0 } }; });
    VEHICLE_PRICING[i ? 'xe' + i : 'airport'] = { label: n.ten, tab: n.ten, ghi: n.ghi, icon: ICON[i] || 'car-front', unitLabel: n.don_vi || 'chuyến', routes: routes, seats: XE };
  });
  var dau = Object.keys(VEHICLE_PRICING)[0];
  state.vehicleTab = dau;
  state.calcState = { category: dau, routeId: Object.keys(VEHICLE_PRICING[dau].routes)[0], seatType: '7', days: 1 };

  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); };
  var ngay = function (s) { var p = String(s || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  var goc = window.renderVehiclesPage;
  window.renderVehiclesPage = function () {
    var g = VEHICLE_PRICING[state.calcState.category] || VEHICLE_PRICING[dau], out = goc();
    var ghiTuyen = g.ghi ? '<p class="text-xs text-slate-500 -mt-2 mb-4">' + esc(g.ghi) + '</p>' : '';
    out = out.replace(esc(VEHICLE_PRICING[state.vehicleTab].label) + '</h2>', esc(VEHICLE_PRICING[state.vehicleTab].label) + '</h2>' + ghiTuyen);
    var khu = String(X.khu || '').split(/\r?\n/).filter(Boolean).map(function (d) { var p = d.split('|'); return '<li><strong>' + esc(p[0].trim()) + ':</strong> ' + esc((p[1] || '').trim()) + '</li>'; }).join('');
    var note = '<div class="text-[11px] leading-relaxed text-slate-600 bg-slate-50 border border-slate-200 rounded-xl p-3">' +
      (X.tu ? '<p class="font-bold text-slate-800 mb-1">Bảng giá xe công ty · ngày đi từ ' + ngay(X.tu) + '</p>' : '') + '<p>' + esc(X.ghi || '') + '</p>' +
      (khu ? '<details class="mt-1.5"><summary class="cursor-pointer font-bold text-brand-green">Khu đón gồm những chỗ nào?</summary><ul class="mt-1 space-y-0.5">' + khu + '</ul></details>' : '') + '</div>';
    return out.replace('<!-- Summary Box -->', note + '<!-- Summary Box -->');
  };

  /* Hộp đặt xe: dòng dưới tiêu đề ghi «tuyến · đón: khu» (mẫu chỉ có tên khu) — gửi kèm email */
  var gocM = window.openVehicleBookingModal;
  window.openVehicleBookingModal = function () {
    gocM.apply(window, arguments);
    var p = document.querySelector('#modalContainer h3 + p'), g = VEHICLE_PRICING[state.calcState.category];
    if (p && g) p.textContent = g.label + ' · đón: ' + p.textContent;
  };

  /* Ô «Thuê xe» ở khung tìm nhanh trang Tổng quan: lựa chọn theo đúng tuyến trong bảng giá */
  var ds = Object.keys(VEHICLE_PRICING).map(function (k) { return '<option value="' + k + '">' + esc(VEHICLE_PRICING[k].label) + '</option>'; }).join('');
  var sua = function () {
    var s = document.getElementById('qsVehicleCategory');
    if (s && !s.querySelector('option[value="' + dau + '"][data-rt]')) { s.innerHTML = ds; if (s.firstChild) s.firstChild.setAttribute('data-rt', '1'); }
  };
  sua();
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(sua).observe(app, { childList: true, subtree: true });

  /* Ngày đón trong form đặt xe trước mốc áp dụng → báo «Liên hệ báo giá» ngay trong form */
  document.addEventListener('change', function (e) {
    var i = e.target;
    if (!X.tu || !i.matches || !i.matches('#modalContainer input[type="datetime-local"]')) return;
    var p = i.closest('form'), b = p && p.querySelector('.rt-xe-moc');
    if (!b) { b = document.createElement('p'); b.className = 'rt-xe-moc rt-dv-loi'; i.parentNode.appendChild(b); }
    b.textContent = i.value && i.value.slice(0, 10) < X.tu ? 'Bảng giá áp dụng từ ' + ngay(X.tu) + ' — ngày này Rooty sẽ báo giá riêng.' : '';
  });

  if (state.currentView === 'vehicles' && typeof renderApp === 'function') renderApp();
})();
