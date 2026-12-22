/* Bản thử local (chị Hân 22/12/2026): gọn khối Bao gồm / Không bao gồm + khung thanh toán.
   Chỉ sắp lại DOM sau khi tour.js chạy — không đổi tên ô, không đổi cách tính giá. Duyệt xong mới chuyển vào snippet-template.php / tour.css. */
(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- 1. Bao gồm / Không bao gồm ---------- */
  $$('.rtt-cards:not(.rtt-cards-cs)').forEach(function (cards) {
    var ok = $('.rtt-card-ok', cards), no = $('.rtt-card-no', cards);
    if (!ok || !no) return;
    var okRich = $('.rtt-rich', ok), noRich = $('.rtt-rich', no);
    var ul = $('ul', okRich);
    // phần sau danh sách đầu (ưu đãi, lưu ý, nơi dùng coupon…) → ô «Ưu đãi kèm theo»
    var them = [];
    if (ul) { for (var n = ul.nextElementSibling; n; n = n.nextElementSibling) them.push(n); }
    if (ul) {
      ul.classList.add('gon-ds');
      var dem = ul.children.length, t = $('.rtt-card-t', ok);
      if (t) t.innerHTML = t.innerHTML.replace(/\s*\(\d+ hạng mục\)/, '') + ' <small class="gon-dem">' + dem + ' hạng mục</small>';
    }
    if (them.length) {
      var ud = document.createElement('div');
      ud.className = 'gon-ud';
      them.forEach(function (x) { ud.appendChild(x); });
      // danh sách ngắn (tên quầy, tên đồ uống) → dạng thẻ nhỏ
      $$('ul', ud).forEach(function (u) {
        if ($$('li', u).every(function (li) { return li.textContent.trim().length <= 30; })) u.classList.add('gon-chip');
      });
      okRich.appendChild(ud);
    }
    // «Chú ý: giá Lễ Tết» không phải hạng mục loại trừ → dải ghi chú dưới 2 thẻ
    var chu = $$('p', noRich).filter(function (p) { return /chú ý|lễ,? tết/i.test(p.textContent); });
    if (chu.length) {
      var ghi = document.createElement('div');
      ghi.className = 'gon-le';
      chu.forEach(function (p) {
        p.innerHTML = p.innerHTML.replace(/❌\s*/g, '');
        ghi.appendChild(p);
      });
      cards.parentNode.insertBefore(ghi, cards.nextSibling);
    }
    cards.classList.add('gon-cards');
  });

  /* ---------- 2. Khung thanh toán ---------- */
  var form = $('.rtt-form');
  if (!form) return;
  form.classList.add('gon-form');
  // bỏ số thứ tự «1. 2. …» ở đầu bước
  $$('.rtt-step-t', form).forEach(function (t) {
    $$('[data-so-ghi], [data-so-tam]', t).forEach(function (s) { s.remove(); });
    var w = document.createTreeWalker(t, NodeFilter.SHOW_TEXT), x;
    while ((x = w.nextNode())) {
      if (!x.nodeValue.trim()) continue;
      x.nodeValue = x.nodeValue.replace(/^(\D*?)\d*\.\s+/, '$1').replace(/^🤿\s*/, ''); // «1. Ngày…», «🤿 6. Trải…», «. Ghi chú» (sau khi bỏ số)
      break;
    }
  });
  // Ngày + loại tour chung một hàng
  var ngay = $('#rtt-ngay', form), b1 = ngay && ngay.closest('.rtt-step'), b2 = $('.rtt-goi', form) && $('.rtt-goi', form).closest('.rtt-step');
  if (b1 && b2) {
    var hang = document.createElement('div');
    hang.className = 'gon-hang';
    b1.parentNode.insertBefore(hang, b1);
    hang.appendChild(b1); hang.appendChild(b2);
    var bg = $('[data-bg-mo]', b2), gg = $('[data-goi-ghi]', b2);
    if (bg) { bg.textContent = 'Bảng giá tour riêng'; hang.parentNode.insertBefore(bg, hang.nextSibling); bg.classList.add('gon-bg'); }
    if (gg) hang.parentNode.insertBefore(gg, hang.nextSibling);
  }
  // Tùy chọn dịch vụ / lặn biển / ghi chú → gói trong một mục «Thêm tuỳ chọn», đóng sẵn
  var dv = $('[data-dv]', form), sw = $('[data-sw]', form), gh = $('#rtt-ghi', form), ghB = gh && gh.closest('.rtt-step');
  var mo = [dv, sw, ghB].filter(Boolean);
  if (mo.length) {
    var d = document.createElement('details');
    d.className = 'gon-them';
    d.innerHTML = '<summary><span>Thêm tuỳ chọn</span><small data-gon-tom>Khách cũ · lặn biển · ghi chú</small></summary><div class="gon-them-noi"></div>';
    mo[0].parentNode.insertBefore(d, mo[0]);
    mo.forEach(function (x) { $('.gon-them-noi', d).appendChild(x); });
    var tom = function () {
      var c = [];
      if ($('[name="khach_cu"]', d) && $('[name="khach_cu"]', d).value.trim()) c.push('khách cũ');
      $$('input[type=checkbox]', d).forEach(function (k) { if (k.checked) c.push('1 tuỳ chọn'); });
      var sl = 0; $$('[data-sw-ds] output', d).forEach(function (o) { sl += Number(o.textContent) || 0; });
      if (sl) c.push(sl + ' trải nghiệm');
      if (gh && gh.value.trim()) c.push('có ghi chú');
      $('[data-gon-tom]', d).textContent = c.length ? 'Đã chọn: ' + c.join(' · ') : 'Khách cũ · lặn biển · ghi chú';
    };
    d.addEventListener('input', tom); d.addEventListener('click', function () { setTimeout(tom, 50); });
  }
  // Tạm tính + nút thanh toán: một khối chân, dính đáy khung
  var tam = $('.rtt-tam', form), nut = $('.rtt-dat > .rtt-nut', form);
  if (tam && nut) {
    var chan = document.createElement('div');
    chan.className = 'gon-chan';
    tam.parentNode.insertBefore(chan, tam);
    chan.appendChild(tam); chan.appendChild(nut);
    var msg = $('.rtt-dat > .rtt-msg', form), huy = $('.rtt-dat > .rtt-huy', form);
    if (msg) chan.appendChild(msg);
    if (huy) chan.appendChild(huy);
  }
})();
