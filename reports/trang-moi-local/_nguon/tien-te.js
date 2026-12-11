/* Chọn ngôn ngữ + tiền tệ trên thanh menu (kiểu routinehospitality.vn — chị Hân 11/12/2026).
 * Tỷ giá cài đặt (1 ngoại tệ = … VND), chị Hân gửi 11/12/2026: USD 25.500 · KRW 19 · CNY 3.900 · RUB 330 · JPY 160.
 * Đổi tiền = quy đổi THAM KHẢO trên trang (giá gốc VND giữ trong data-rt-goc); đặt & thanh toán vẫn bằng VND.
 * Ngôn ngữ: VI là bản này; các thứ tiếng khác trỏ về trang chủ tiếng đó đang chạy trên rootytrip.com (hreflang của web). */
(function () {
  var TY_GIA = { VND: 1, USD: 25500, KRW: 19, CNY: 3900, RUB: 330, JPY: 160 };
  var KY = { VND: '₫', USD: '$', KRW: '₩', CNY: '¥', RUB: '₽', JPY: '¥' };
  var NGON_NGU = [['VI', 'Tiếng Việt', '/'], ['EN', 'English', 'https://rootytrip.com/en/'], ['KO', '한국어', 'https://rootytrip.com/ko/'],
    ['RU', 'Русский', 'https://rootytrip.com/ru/'], ['ZH', '中文', 'https://rootytrip.com/zh-hans/'], ['JA', '日本語', 'https://rootytrip.com/ja/']];
  var GIA = /(\d{1,3}(?:[.,]\d{3})+)\s*(đ|₫|VND)(?![a-zà-ỹ])/gi;
  var tien = 'VND';
  try { tien = localStorage.getItem('rt-tien') || 'VND'; } catch (e) {}
  if (!TY_GIA[tien]) tien = 'VND';

  function dinhDang(vnd, ma) {
    var v = vnd / TY_GIA[ma];
    if (ma === 'VND') return Math.round(v).toLocaleString('vi-VN') + '₫';
    var so = v.toLocaleString('en-US', { maximumFractionDigits: ma === 'USD' ? 2 : 0, minimumFractionDigits: 0 });
    return ma === 'RUB' ? so + ' ₽' : KY[ma] + so;
  }

  // Trang mẫu (chi tiết tour, dịch vụ) gọi RootyLocale.money / setCurrency → dùng tỷ giá thật ở trên
  window.RootyLocale = {
    currency: tien,
    rates: TY_GIA,
    label: function (ma) { ma = ma || tien; return ma + ' (' + KY[ma] + ')'; },
    money: function (v) { return dinhDang(v, tien); },
    priceText: function (t) { return t; },
    setCurrency: function (ma) { chon(ma); }
  };

  // Đổi mọi chữ giá «1.450.000đ» trên trang; giữ chữ gốc để đổi lại
  function doi(goc) {
    if (!goc || !goc.querySelectorAll) return;
    [goc].concat([].slice.call(goc.querySelectorAll('*'))).forEach(function (el) {
      if (el.children.length || el.closest('script, style, .rt-tt')) return;
      var g;
      GIA.lastIndex = 0;
      if (GIA.test(el.textContent)) { g = el.textContent; el.setAttribute('data-rt-goc', g); }  // chữ VND mới (cả khi trang vẽ lại tổng tiền)
      else if ((g = el.getAttribute('data-rt-goc')) === null) return;
      var moi = tien === 'VND' ? g : g.replace(GIA, function (_, so) { return dinhDang(+so.replace(/[.,]/g, ''), tien); });
      if (el.textContent !== moi) el.textContent = moi;
    });
  }

  function chon(ma) {
    if (!TY_GIA[ma]) return;
    tien = ma;
    window.RootyLocale.currency = ma;
    try { localStorage.setItem('rt-tien', ma); } catch (e) {}
    document.querySelectorAll('.rt-tt-nut[data-loai="tien"] b').forEach(function (b) { b.textContent = ma; });
    document.querySelectorAll('.rt-tt-nut[data-loai="tien"] i').forEach(function (i) { i.textContent = KY[ma]; });
    document.querySelectorAll('.rt-tt-menu [data-tien]').forEach(function (a) { a.classList.toggle('on', a.dataset.tien === ma); });
    doi(document.body);
    if (typeof window.rtSauDoiTien === 'function') window.rtSauDoiTien(ma);
  }

  function khoi(loai, nhan, ky, ds) {
    return '<div class="rt-tt">' +
      '<button type="button" class="rt-tt-nut" data-loai="' + loai + '" aria-haspopup="true" aria-expanded="false"><i>' + ky + '</i> <b>' + nhan + '</b> <span aria-hidden="true">▾</span></button>' +
      '<div class="rt-tt-menu" role="menu">' + ds + '</div></div>';
  }

  document.addEventListener('DOMContentLoaded', function () {
    var nn = NGON_NGU.map(function (x) {
      return '<a role="menuitem" href="' + x[2] + '"' + (x[0] === 'VI' ? ' class="on"' : '') + '><b>' + x[0] + '</b> ' + x[1] + '</a>';
    }).join('');
    var tt = Object.keys(TY_GIA).map(function (m) {
      return '<a role="menuitem" href="#" data-tien="' + m + '"' + (m === tien ? ' class="on"' : '') + '><b>' + m + '</b> ' + KY[m] +
        (m === 'VND' ? '' : '<small>1 ' + m + ' = ' + TY_GIA[m].toLocaleString('vi-VN') + '₫</small>') + '</a>';
    }).join('') + '<p class="rt-tt-ghi">Giá ngoại tệ là quy đổi tham khảo; đặt và thanh toán bằng VND.</p>';
    var html = '<div class="rt-tt-cum">' + khoi('ngon-ngu', 'VI', '🌐', nn) + khoi('tien', tien, KY[tien], tt) + '</div>';
    var hd = document.querySelector('.rt-hdr .header-actions');
    if (hd) hd.insertAdjacentHTML('afterbegin', html);
    var dr = document.querySelector('#rt-hdr-drawer .rt-locale-menu');
    if (dr) { dr.innerHTML = html; dr.style.display = 'block'; }

    document.addEventListener('click', function (e) {
      var nut = e.target.closest('.rt-tt-nut');
      var mo = nut && nut.parentElement;
      document.querySelectorAll('.rt-tt.mo').forEach(function (x) { if (x !== mo) { x.classList.remove('mo'); x.firstChild.setAttribute('aria-expanded', 'false'); } });
      if (mo) { mo.classList.toggle('mo'); nut.setAttribute('aria-expanded', String(mo.classList.contains('mo'))); return; }
      var a = e.target.closest('.rt-tt-menu [data-tien]');
      if (a) { e.preventDefault(); chon(a.dataset.tien); var t = a.closest('.rt-tt'); if (t) t.classList.remove('mo'); }
    });

    doi(document.body);
    var cho = [], hen = 0;
    new MutationObserver(function (ms) {
      ms.forEach(function (m) { [].forEach.call(m.addedNodes, function (n) { cho.push(n.nodeType === 1 ? n : m.target); }); });
      if (!hen) hen = setTimeout(function () { hen = 0; var ds = cho; cho = []; if (tien !== 'VND') ds.forEach(doi); else ds.forEach(function (n) { if (n.querySelectorAll) doi(n); }); }, 150);
    }).observe(document.body, { childList: true, subtree: true, characterData: true });
  });
})();
