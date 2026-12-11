/* Bộ màu 11/12/2026: nút / nhãn nền vàng #f59e0b là màu sáng → chữ trắng khó đọc (nút xanh #31827b, cam #f97316 giữ chữ trắng).
 * Chữ trắng (hoặc gần trắng) nằm trên nền vàng → đổi sang chữ tối #122226 (chị Hân chọn «giữ đúng màu, chữ nút tối»).
 * Chạy lúc tải trang, khi trang vẽ thêm nội dung (thẻ tour, khung đặt, popup…) và khi tab/nút đổi trạng thái. */
(function () {
  var SANG = [[252, 211, 77], [229, 183, 51]];
  var CAM = [[249, 115, 22], [234, 88, 12]];  // chữ màu cam → vàng #fcd34d (chị Hân 11/12/2026)
  var GIA = /\d{1,3}([.,]\d{3})+\s*(đ|₫|VND)(?![a-zà-ỹ])/i;
  function so(s) { var m = String(s).match(/[\d.]+/g); return m ? m.map(Number) : null; }
  function gan(c, ds) {
    return (ds || SANG).some(function (x) { return Math.abs(x[0] - c[0]) + Math.abs(x[1] - c[1]) + Math.abs(x[2] - c[2]) < 45; });
  }
  function nen(el) {
    for (; el && el.nodeType === 1; el = el.parentElement) {
      var cs = getComputedStyle(el), b = so(cs.backgroundColor);
      if (b && (b.length < 4 || b[3] > 0.5)) return b;
      var g = /gradient/.test(cs.backgroundImage) && cs.backgroundImage.match(/rgba?\(([^)]+)\)/);  // màu đầu của nền chuyển sắc
      if (g) return so(g[1]).slice(0, 3);
    }
    return null;
  }
  function sua(goc) {
    if (!goc.querySelectorAll) return;
    [goc].concat([].slice.call(goc.querySelectorAll('*'))).forEach(function (el) {
      if (el.closest('svg')) return;
      if (el.dataset.rtChuToi) { el.style.removeProperty('color'); delete el.dataset.rtChuToi; }  // đổi trạng thái (tab, nút) → xét lại
      var c = so(getComputedStyle(el).color);
      // Giá tiền (chị Hân 11/12/2026): hồng cam đậm #e05a44 (đậm hơn #ee826c, chị Hân 11/12) — mọi chữ giá đang có màu (không tính giá gạch xám, chữ trắng trên nút)
      if (c && !el.children.length && (GIA.test(el.textContent) || el.hasAttribute('data-rt-goc') || /^Liên hệ( báo giá)?$/i.test(el.textContent.trim())) && Math.max(c[0], c[1], c[2]) - Math.min(c[0], c[1], c[2]) > 60 &&
          !/line-through/.test(getComputedStyle(el).textDecorationLine)) { el.style.setProperty('color', '#e05a44', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Chữ màu cam (không phải giá) → vàng #fcd34d
      if (c && gan(c, CAM) && el.textContent.trim()) { el.style.setProperty('color', '#fcd34d', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Tiêu đề chính H1, H2 chữ tối trên nền sáng → xanh ngọc trầm #31827b (không áp tiêu đề trong thẻ tour/vé)
      if (c && /^H[12]$/.test(el.tagName) && c[0] + c[1] + c[2] < 200 && !el.closest('article, .rt-card, [class*="card"]')) {
        var nh = nen(el);
        if (!nh || nh[0] + nh[1] + nh[2] > 690) { el.style.setProperty('color', '#31827b', 'important'); el.dataset.rtChuToi = '1'; return; }
      }
      if (!c || c[0] + c[1] + c[2] < 690) return;
      var b = nen(el);
      if (b && gan(b)) { el.style.setProperty('color', '#4a3800', 'important'); el.dataset.rtChuToi = '1'; }
    });
  }
  var cho = [], hen = 0;
  function chay() { hen = 0; var ds = cho; cho = []; ds.forEach(sua); }
  document.addEventListener('DOMContentLoaded', function () {
    sua(document.body);
    new MutationObserver(function (ms) {
      ms.forEach(function (m) {
        if (m.type === 'attributes') cho.push(m.target);
        [].forEach.call(m.addedNodes, function (n) { cho.push(n.nodeType === 1 ? n : m.target); });  // đổi chữ (tổng tiền…) → xét lại phần tử cha
      });
      if (cho.length && !hen) hen = setTimeout(chay, 300);
    }).observe(document.body, { childList: true, subtree: true, characterData: false, attributes: true, attributeFilter: ['class', 'aria-pressed', 'aria-selected'] });
  });
})();
