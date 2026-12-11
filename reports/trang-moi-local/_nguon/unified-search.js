/* Rooty · Thanh tìm kiếm dùng chung (UnifiedSearchBar) — 3 ô + 1 nút, nằm đè mép dưới banner 4 trang danh mục
 * (Tour trong ngày, Tour trọn gói, Combo, Vé tham quan). Mỗi trang đổi nhãn, danh sách lọc, màu nút theo pageType.
 * Danh sách lọc + số đếm lấy từ dữ liệu thật của trang (không có tour/combo/vé nào thì không có mục lọc đó).
 * Bộ lọc cũ của mẫu (trong banner và thanh lọc bên dưới) ẩn đi, thanh mới điều khiển chúng → không lặp bộ lọc.
 * ?thoi-luong=3n2d|4n3d (menu xổ Tour trọn gói / Combo) → chọn sẵn Ô 2 và lọc ngay, URL gốc + canonical giữ nguyên.
 */
document.addEventListener('DOMContentLoaded', function () {
  var canon = document.querySelector('link[rel="canonical"]');
  if (canon && /[?#]/.test(canon.getAttribute('href'))) canon.setAttribute('href', canon.getAttribute('href').split(/[?#]/)[0]);

  var TL = { '2n1d': '2N1Đ', '3n2d': '3N2Đ', '4n3d': '4N3Đ' };
  var thamTL = TL[(new URLSearchParams(location.search).get('thoi-luong') || '').toLowerCase()] || '';
  function chuan(s) { return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd').toLowerCase().trim(); }
  function dem(ds, f) { return ds.filter(f).length; }
  function gioDau(t) { return (String(t).match(/\d{2}:\d{2}/) || [''])[0]; }
  function khoang(ds) {  // giờ đón sớm nhất – muộn nhất của một nhóm tour
    var g = ds.map(function (t) { return gioDau(t.timeText); }).filter(Boolean).sort();
    return !g.length ? '' : (g[0] === g[g.length - 1] ? g[0] : g[0] + '–' + g[g.length - 1]);
  }
  function loaiVe(cat) {
    if (/cáp treo/i.test(cat)) return 'cap';
    if (/công viên chủ đề|vườn thú|safari/i.test(cat)) return 'park';
    if (/show/i.test(cat)) return 'show';
    return 'bien';
  }

  var TRANG = {
    'tour-ngay': function () {
      var ds = TOURS_DATA;
      var sang = ds.filter(function (t) { return t.timeCategory === 'morning'; }), chieu = ds.filter(function (t) { return t.timeCategory === 'afternoon'; });
      return {
        nut: 'Tìm Tour Ngay →', mau: '#0D9488', dich: '#tours-grid',
        o1: ['🧭', 'Tuyến khu vực', [['all', 'Tất cả (' + ds.length + ' tour)'],
          ['nam-dao', 'Nam Đảo – 4 đảo, Hòn Thơm (' + dem(ds, function (t) { return t.regionKey === 'nam-dao'; }) + ')'],
          ['bac-dao', 'Bắc Đảo – Rạch Vẹm, VinWonders (' + dem(ds, function (t) { return t.regionKey === 'bac-dao'; }) + ')']]],
        o2: ['🕒', 'Thời gian khởi hành', [['all', 'Mọi khung giờ'],
          ['morning', 'Sáng ' + khoang(sang) + ' (' + sang.length + ')'],
          ['afternoon', 'Chiều – tối ' + khoang(chieu) + ' (' + chieu.length + ')']]],
        o3: ['🔍', 'Từ khóa', 'VD: 4 đảo, Rạch Vẹm'],
        loc: function (a, b, kw) {
          currentRegion = a;
          currentTimeFilter = b;
          document.getElementById('tour-search-input').value = kw;
          handleFilterChange();
        }
      };
    },
    'tour-tron-goi': function () {
      var ds = TOURS;
      var TEN = { 'Phú Quốc': 'Đón tại Phú Quốc', 'Rạch Giá / Hà Tiên': 'Rạch Giá / Hà Tiên (vé tàu)' };
      var di = ds.map(function (t) { return t.origin; }).filter(function (x, i, a) { return a.indexOf(x) === i; });
      return {
        nut: 'Tìm Tour Ngay →', mau: '#0D9488', dich: '#tourCatalogGrid',
        o1: ['📍', 'Điểm khởi hành', [['all', 'Tất cả (' + ds.length + ' tour)']].concat(di.map(function (x) {
          return [x, (TEN[x] || x) + ' (' + dem(ds, function (t) { return t.origin === x; }) + ')'];
        }))],
        o2: ['🗓️', 'Thời lượng', [['all', 'Tất cả thời lượng'],
          ['3N2Đ', '3 Ngày 2 Đêm (' + dem(ds, function (t) { return t.duration === '3N2Đ'; }) + ')'],
          ['4N3Đ', '4 Ngày 3 Đêm (' + dem(ds, function (t) { return t.duration === '4N3Đ'; }) + ')']]],
        o3: ['🔍', 'Từ khóa', 'Tên hoặc mã tour, VD: CT7'],
        loc: function (a, b, kw) {
          document.getElementById('tourOriginSelect').value = a;
          document.getElementById('tourSearchInput').value = kw;
          setTourFilter(b);
        }
      };
    },
    'combo': function () {
      var ds = COMBOS;
      return {
        nut: 'Tìm Combo Ngay →', mau: '#0D9488', dich: '#comboCatalogGrid',
        o1: ['🏨', 'Khu vực ở', [['all', 'Tất cả (' + ds.length + ' combo)'],
          ['Nam Đảo', 'Nam Đảo – Địa Trung Hải (' + dem(ds, function (c) { return c.area === 'Nam Đảo'; }) + ')'],
          ['Bắc Đảo', 'Bắc Đảo – Grand World (' + dem(ds, function (c) { return c.area === 'Bắc Đảo'; }) + ')']]],
        o2: ['🌙', 'Số đêm lưu trú', [['all', 'Tất cả số đêm']].concat(['2N1Đ', '3N2Đ', '4N3Đ'].map(function (d) {
          return [d, d.charAt(0) + ' Ngày ' + d.charAt(2) + ' Đêm (' + dem(ds, function (c) { return c.duration === d; }) + ')'];
        }))],
        o3: ['🔍', 'Từ khóa', 'VD: Wyndham, Vinpearl'],
        loc: function (a, b, kw) {
          comboAreaFilter = a;
          comboDurFilter = b;
          comboMood = '';
          document.getElementById('comboSearchInput').value = kw;
          renderComboCatalog();
        }
      };
    },
    've-tham-quan': function () {
      var li = [].slice.call(document.querySelectorAll('.rt-ticket-catalog .rt-grid > li'));
      var ve = li.map(function (x) {
        var cat = (x.querySelector('.rt-cat') || {}).textContent || '';
        return { el: x, khu: (x.dataset.tags || '').split(/\s+/), loai: loaiVe(cat), ten: chuan((x.dataset.name || '') + ' ' + x.textContent) };
      });
      var demKhu = function (k) { return dem(ve, function (v) { return v.khu.indexOf(k) >= 0; }); };
      var demLoai = function (k) { return dem(ve, function (v) { return v.loai === k; }); };
      var o2 = [['all', 'Tất cả loại vé'], ['cap', 'Cáp treo Hòn Thơm (' + demLoai('cap') + ')'],
        ['park', 'Công viên chủ đề & Safari (' + demLoai('park') + ')'], ['show', 'Show & pháo hoa (' + demLoai('show') + ')'],
        ['bien', 'Biển & check-in (' + demLoai('bien') + ')']].filter(function (o) { return !/\(0\)$/.test(o[1]); });
      return {
        nut: 'Tìm Vé Ngay →', mau: '#F97316', dich: '.rt-ticket-catalog .rt-grid',
        o1: ['📍', 'Khu vực', [['all', 'Tất cả (' + ve.length + ' vé)'], ['nam', 'Nam Đảo (' + demKhu('nam') + ')'],
          ['bac', 'Bắc Đảo (' + demKhu('bac') + ')'], ['show', 'Show buổi tối (' + demKhu('show') + ')']]],
        o2: ['🎟️', 'Loại hình', o2],
        o3: ['🔍', 'Từ khóa', 'VD: Hòn Thơm, Safari'],
        loc: function (a, b, kw) {
          var k = chuan(kw), n = 0;
          ve.forEach(function (v) {
            var ok = (a === 'all' || v.khu.indexOf(a) >= 0) && (b === 'all' || v.loai === b) && (!k || v.ten.indexOf(k) >= 0);
            v.el.style.display = ok ? '' : 'none';
            if (ok) n++;
          });
          var c = document.querySelector('.rt-ticket-catalog .rt-count');
          if (c) c.textContent = n ? 'Hiển thị ' + n + ' / ' + ve.length + ' vé' : 'Chưa có vé phù hợp — thử đổi khu vực, loại hình hoặc từ khóa.';
        }
      };
    }
  };

  function loaiTrang(khung) {
    if (khung.closest('.rt-ticket-catalog')) return 've-tham-quan';
    if (khung.closest('#page-tour-catalog')) return 'tour-tron-goi';
    if (khung.closest('#page-combo-catalog')) return 'combo';
    if (typeof TOURS_DATA !== 'undefined' && document.getElementById('tours-grid')) return 'tour-ngay';
    return '';
  }

  function o(id, x, chon) {
    return '<div class="rt-usb-o"><label for="' + id + '"><span aria-hidden="true">' + x[0] + '</span> ' + x[1] + '</label>' +
      '<select id="' + id + '">' + x[2].map(function (v) {
        return '<option value="' + v[0] + '"' + (v[0] === chon ? ' selected' : '') + '>' + v[1] + '</option>';
      }).join('') + '</select></div>';
  }

  var so = 0;
  document.querySelectorAll('.rt-b1-search').forEach(function (khung) {
    var p = loaiTrang(khung);
    if (!p) return;
    var cfg;
    try { cfg = TRANG[p](); } catch (e) { return; }  // trang thiếu dữ liệu → giữ khung tìm cũ
    var id = 'usb' + (++so);
    var co2 = cfg.o2[2].some(function (v) { return v[0] === thamTL; });
    [].forEach.call(khung.children, function (c) { c.classList.add('rt-usb-cu'); });
    khung.insertAdjacentHTML('afterbegin', '<div class="rt-usb" data-page="' + p + '" role="search" style="--usb-nut:' + cfg.mau + '">' +
      o(id + '-1', cfg.o1, 'all') + o(id + '-2', cfg.o2, co2 ? thamTL : 'all') +
      '<div class="rt-usb-o"><label for="' + id + '-3"><span aria-hidden="true">' + cfg.o3[0] + '</span> ' + cfg.o3[1] + '</label>' +
      '<input id="' + id + '-3" type="search" autocomplete="off" placeholder="' + cfg.o3[2] + '"></div>' +
      '<button type="button" class="rt-usb-nut">' + cfg.nut + '</button></div>');
    var o1 = document.getElementById(id + '-1'), o2 = document.getElementById(id + '-2'), o3 = document.getElementById(id + '-3');
    function loc() { cfg.loc(o1.value, o2.value, o3.value.trim()); }
    function xuong() {
      var d = document.querySelector(cfg.dich);
      if (d) { d.style.scrollMarginTop = '96px'; d.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    }
    o1.addEventListener('change', loc);
    o2.addEventListener('change', loc);
    o3.addEventListener('input', loc);
    o3.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); loc(); xuong(); } });
    khung.querySelector('.rt-usb-nut').addEventListener('click', function () { loc(); xuong(); });
    if (p === 'tour-ngay' && typeof resetFilters === 'function') {
      // nút «Xoá bộ lọc» khi không có tour → đưa thanh về mặc định
      var cu = resetFilters;
      window.resetFilters = function () { o1.value = 'all'; o2.value = 'all'; o3.value = ''; cu(); };
    }
    if (co2) loc();  // vào từ menu xổ (?thoi-luong=…): lọc ngay, không tải lại trang
  });
});

/* Trang Dịch vụ: khung tìm (Khách sạn / Vé máy bay / Đặt xe) ra ngoài banner, đè lên mép dưới banner như các trang danh mục khác
 * (chị Hân 11/12/2026, nội dung khung giữ nguyên). Trang vẽ lại nội dung khi đổi mục → làm lại mỗi lần vẽ. */
(function () {
  function dua() {
    document.querySelectorAll('.rt-v2 section[class*="from-brand-greenDark"]').forEach(function (s) {
      var k = s.querySelector(':scope > .relative > .mt-8.bg-white');
      if (!k) return;
      var o = document.createElement('div');
      o.className = 'rt-dv-ngoai';
      k.classList.remove('mt-8');
      o.appendChild(k);
      s.after(o);
    });
  }
  document.addEventListener('DOMContentLoaded', function () {
    dua();
    var app = document.getElementById('appContent');
    if (app) new MutationObserver(dua).observe(app, { childList: true, subtree: true });
  });
})();

/* Trang Dịch vụ: /dich-vu/#khach-san · #ve-may-bay · #thue-xe (menu xổ «Dịch vụ») mở đúng mục, kể cả khi bấm menu ngay trên trang */
(function () {
  var MUC = { 'khach-san': 'hotels', 've-may-bay': 'flights', 'thue-xe': 'vehicles' };
  function mo() {
    var v = MUC[location.hash.slice(1)];
    if (v && typeof navigateTo === 'function') { navigateTo(v); window.scrollTo(0, 0); }
  }
  document.addEventListener('DOMContentLoaded', function () { setTimeout(mo, 0); });
  window.addEventListener('hashchange', mo);
})();
