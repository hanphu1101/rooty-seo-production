/* Trang chi tiết khách sạn: chọn hạng phòng → điền vào khung bên phải; gửi yêu cầu qua Contact Form 7 (form ẩn .rt-ks-cf7, Turnstile); gửi xong mới báo «đã gửi». */
(function () {
  var f = document.getElementById('rt-ks-form');
  if (!f) return;
  var $ = function (id) { return document.getElementById(id); };
  var iso = function (n) { var d = new Date(); d.setDate(d.getDate() + n); return d.toISOString().slice(0, 10); };
  $('rtks-nhan').min = iso(0); $('rtks-tra').min = iso(1);
  $('rtks-nhan').addEventListener('change', function () { if ($('rtks-tra').value <= this.value) { var d = new Date(this.value); d.setDate(d.getDate() + 1); $('rtks-tra').value = d.toISOString().slice(0, 10); } });
  // Chọn phòng: mỗi hạng có ô số phòng; «Kiểm Tra Phòng Trống» đưa hạng đó (kèm số phòng) vào khung yêu cầu — chọn được nhiều hạng.
  var chon = {}, hop = $('rtks-chon');
  var veChon = function () {
    var ten = Object.keys(chon);
    hop.innerHTML = ten.length ? ten.map(function (t) {
      return '<div class="rt-chon-dong"><span><b>' + chon[t] + ' ×</b> ' + t.replace(/</g, '&lt;') + '</span><button type="button" data-bo="' + t.replace(/"/g, '&quot;') + '" aria-label="Bỏ">×</button></div>';
    }).join('') + '<p class="rt-chon-tong">Tổng: ' + ten.reduce(function (n, t) { return n + chon[t]; }, 0) + ' phòng</p>'
      : '<p class="rt-chon-trong">Chưa chọn — bấm «Kiểm Tra Phòng Trống» ở hạng phòng muốn đặt (chọn được nhiều hạng), hoặc để Rooty tư vấn.</p>';
    hop.querySelectorAll('[data-bo]').forEach(function (x) { x.onclick = function () { delete chon[x.getAttribute('data-bo')]; veChon(); }; });
  };
  document.querySelectorAll('[data-sl]').forEach(function (w) {
    var so = w.querySelector('b');
    w.querySelector('[data-sl-tru]').onclick = function () { so.textContent = Math.max(1, +so.textContent - 1); };
    w.querySelector('[data-sl-cong]').onclick = function () { so.textContent = Math.min(20, +so.textContent + 1); };
  });
  document.querySelectorAll('[data-ks-phong]').forEach(function (b) {
    b.addEventListener('click', function () {
      var w = b.parentNode.querySelector('[data-sl] b');
      chon[b.getAttribute('data-ks-phong')] = w ? +w.textContent : 1;
      veChon();
      $('rtBookingFormBox').scrollIntoView({ behavior: 'smooth', block: 'center' });
      setTimeout(function () { (!$('rtks-nhan').value ? $('rtks-nhan') : $('rtks-ten')).focus(); }, 400);
    });
  });
  document.querySelectorAll('.rt-ks .rt-subnav-link').forEach(function (a) {
    a.addEventListener('click', function () { document.querySelectorAll('.rt-ks .rt-subnav-link').forEach(function (x) { x.classList.toggle('active', x === a); }); });
  });

  var cf = document.querySelector('.rt-ks-cf7 form.wpcf7-form'), loi = $('rtks-loi'), nut = f.querySelector('button[type="submit"]');
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var bao = function (t) { loi.textContent = t; loi.hidden = !t; };
  var ngay = function (s) { var p = String(s || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  f.addEventListener('submit', function (e) {
    e.preventDefault();
    var ten = $('rtks-ten').value.trim(), sdt = $('rtks-sdt').value.trim();
    if (!$('rtks-nhan').value || !$('rtks-tra').value) { bao('Vui lòng chọn ngày nhận và trả phòng.'); return; }
    if (!ten || sdt.replace(/\D/g, '').length < 9) { bao('Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
    if (!cf) { bao('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    set('noi-dung', ['[Dịch vụ] Đặt phòng khách sạn – ' + (window.RT_KS_TEN || ''), '(trang chi tiết khách sạn)', 'Nhận phòng: ' + ngay($('rtks-nhan').value), 'Trả phòng: ' + ngay($('rtks-tra').value),
      'Số khách: ' + $('rtks-nl').value + ' người lớn, ' + $('rtks-te').value + ' trẻ em',
      'Phòng: ' + (Object.keys(chon).map(function (t) { return chon[t] + ' × ' + t; }).join('; ') || 'Để Rooty tư vấn'), 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      bao(''); nut.disabled = true;
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut.disabled = false;
        if (ev.type === 'wpcf7mailsent') {
          f.innerHTML = '<div class="rt-xong"><h3>Đã gửi yêu cầu đặt phòng</h3><p>Yêu cầu này <strong>chưa phải xác nhận đặt phòng</strong>. Rooty Trip sẽ kiểm tra phòng trống với khách sạn, gọi hoặc nhắn Zalo báo giá; phòng chỉ được giữ khi Rooty đã xác nhận.</p></div>';
          return;
        }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        bao((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    var o = f.querySelector('.rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts'; nut.before(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    bao('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  });
})();

/* Khung xem ảnh: bấm ảnh đầu trang / ảnh phòng → xem to, trước / sau, phím ← → Esc. */
(function () {
  var el = document.getElementById('rt-ks-anh');
  if (!el) return;
  var ds = JSON.parse(el.textContent || '{}'), list = [], i = 0;
  var o = document.createElement('div');
  o.className = 'rt-xem'; o.hidden = true;
  o.innerHTML = '<button type="button" class="rt-xem-dong" aria-label="Đóng">×</button><button type="button" class="rt-xem-lui" aria-label="Ảnh trước">‹</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" class="rt-xem-toi" aria-label="Ảnh sau">›</button>';
  document.body.appendChild(o);
  var img = o.querySelector('img'), cap = o.querySelector('figcaption');
  var ve = function () { img.src = list[i].u; img.alt = list[i].a; cap.textContent = list[i].a + ' · ' + (i + 1) + '/' + list.length; };
  var di = function (n) { i = (i + n + list.length) % list.length; ve(); };
  var dong = function () { o.hidden = true; document.body.style.overflow = ''; };
  document.querySelectorAll('[data-xem]').forEach(function (b) {
    var l = ds[b.getAttribute('data-xem')] || [];
    if (!l.length) return;
    b.style.cursor = 'zoom-in';
    b.addEventListener('click', function () { list = l; i = +b.getAttribute('data-i') || 0; ve(); o.hidden = false; document.body.style.overflow = 'hidden'; });
  });
  o.querySelector('.rt-xem-dong').onclick = dong;
  o.querySelector('.rt-xem-lui').onclick = function () { di(-1); };
  o.querySelector('.rt-xem-toi').onclick = function () { di(1); };
  o.addEventListener('click', function (e) { if (e.target === o) dong(); });
  document.addEventListener('keydown', function (e) { if (o.hidden) return; if (e.key === 'Escape') dong(); if (e.key === 'ArrowLeft') di(-1); if (e.key === 'ArrowRight') di(1); });
})();
