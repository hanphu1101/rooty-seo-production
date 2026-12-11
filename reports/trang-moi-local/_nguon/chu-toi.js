/* Bộ màu 11/12/2026: nút / nhãn nền hồng cam, vàng là màu sáng (xanh rêu #32685b giữ chữ trắng) → chữ trắng khó đọc.
 * Chữ trắng (hoặc gần trắng) nằm trên nền 2 màu này → đổi sang chữ tối #122226 (chị Hân chọn «giữ đúng màu, chữ nút tối»).
 * Chạy lúc tải trang, khi trang vẽ thêm nội dung (thẻ tour, khung đặt, popup…) và khi tab/nút đổi trạng thái. */
(function () {
  var SANG = [[245, 139, 121], [239, 116, 98], [236, 195, 83], [217, 173, 58]];
  var GIA = /\d{1,3}([.,]\d{3})+\s*(đ|₫|VND)(?![a-zà-ỹ])/i;
  function so(s) { var m = String(s).match(/[\d.]+/g); return m ? m.map(Number) : null; }
  function gan(c) {
    return SANG.some(function (x) { return Math.abs(x[0] - c[0]) + Math.abs(x[1] - c[1]) + Math.abs(x[2] - c[2]) < 45; });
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
      // Giá tiền (chị Hân 11/12/2026): chữ giá đang màu hồng cam → đỏ hồng #e11d48 như giá thẻ combo
      if (c && gan(c) && !el.children.length && GIA.test(el.textContent)) { el.style.setProperty('color', '#e11d48', 'important'); el.dataset.rtChuToi = '1'; return; }
      if (!c || c[0] + c[1] + c[2] < 690) return;
      var b = nen(el);
      if (b && gan(b)) { el.style.setProperty('color', '#122226', 'important'); el.dataset.rtChuToi = '1'; }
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
