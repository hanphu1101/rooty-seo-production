/* Trang chi tiết khách sạn: chọn hạng phòng → điền vào khung bên phải; gửi yêu cầu qua Contact Form 7 (form ẩn .rt-ks-cf7, Turnstile); gửi xong mới báo «đã gửi». */
(function () {
  var f = document.getElementById('rt-ks-form');
  if (!f) return;
  var $ = function (id) { return document.getElementById(id); };
  var iso = function (n) { var d = new Date(); d.setDate(d.getDate() + n); return d.toISOString().slice(0, 10); };
  $('rtks-nhan').min = iso(0); $('rtks-tra').min = iso(1);
  $('rtks-nhan').addEventListener('change', function () { if ($('rtks-tra').value <= this.value) { var d = new Date(this.value); d.setDate(d.getDate() + 1); $('rtks-tra').value = d.toISOString().slice(0, 10); } });
  // Chọn phòng: mỗi hạng có ô số phòng; «Chọn Phòng» đưa hạng đó (kèm số phòng) vào khung yêu cầu — chọn được nhiều hạng.
  var chon = {}, hop = $('rtks-chon');
  var veChon = function () {
    var ten = Object.keys(chon);
    hop.innerHTML = ten.length ? ten.map(function (t) {
      return '<div class="rt-chon-dong"><span><b>' + chon[t] + ' ×</b> ' + t.replace(/</g, '&lt;') + '</span><button type="button" data-bo="' + t.replace(/"/g, '&quot;') + '" aria-label="Bỏ">×</button></div>';
    }).join('') + '<p class="rt-chon-tong">Tổng: ' + ten.reduce(function (n, t) { return n + chon[t]; }, 0) + ' phòng</p>'
      : '<p class="rt-chon-trong">Chưa chọn — bấm «Chọn Phòng» ở hạng phòng muốn đặt (chọn được nhiều hạng), hoặc để Rooty tư vấn.</p>';
    hop.querySelectorAll('[data-bo]').forEach(function (x) { x.onclick = function () { delete chon[x.getAttribute('data-bo')]; veChon(); }; });
    tinh();
  };
  // Tạm tính theo từng đêm (chị Hân 28/12/2026): giai đoạn của hạng phòng ghi đè «Giá từ», cộng phụ thu chung; chỉ là tạm tính, Rooty báo giá chốt.
  var G = window.RT_KS_GIA || { phong: {}, pt: [] }, hopGia = f.querySelector('.rt-price-box'), giaGoc = hopGia ? hopGia.innerHTML : '', tamTinh = '';
  var vnd = function (n) { return n.toLocaleString('vi-VN') + 'đ'; };
  var giaDem = function (p, d) { // null = ngưng bán / chưa có giá
    var gd = (p.gd || []).filter(function (x) { return x.tu <= d && d <= x.den; })[0];
    var g = gd ? (gd.dung ? null : gd.gia) : p.g;
    if (!g) return null;
    (G.pt || []).forEach(function (x) { if (x.tu <= d && d <= x.den) g += x.cong; });
    return g;
  };
  var tinh = function () {
    tamTinh = '';
    if (!hopGia) return;
    var a = $('rtks-nhan').value, b = $('rtks-tra').value, ten = Object.keys(chon);
    if (!a || !b || b <= a || !ten.length) { hopGia.innerHTML = giaGoc; return; }
    var dem = [], d = new Date(a + 'T00:00:00Z'), het = new Date(b + 'T00:00:00Z');
    for (; d < het && dem.length < 60; d.setUTCDate(d.getUTCDate() + 1)) dem.push(d.toISOString().slice(0, 10));
    var tong = 0, du = true, dong = [], ghi = [];
    ten.forEach(function (t) {
      var p = G.phong[t] || {}, cong = 0, thieu = [];
      dem.forEach(function (x) { var g = giaDem(p, x); if (g === null) thieu.push(x.slice(8, 10) + '/' + x.slice(5, 7)); else cong += g; });
      if (thieu.length) { du = false; dong.push('<li>' + chon[t] + ' × ' + t.replace(/</g, '&lt;') + ': <b>liên hệ</b> (đêm ' + thieu.join(', ') + ' chưa có giá / ngưng bán)</li>'); ghi.push(chon[t] + ' × ' + t + ': liên hệ'); return; }
      tong += cong * chon[t];
      dong.push('<li>' + chon[t] + ' × ' + t.replace(/</g, '&lt;') + ' · ' + dem.length + ' đêm: <b>' + vnd(cong * chon[t]) + '</b></li>');
      ghi.push(chon[t] + ' × ' + t + ' · ' + dem.length + ' đêm: ' + vnd(cong * chon[t]));
    });
    hopGia.innerHTML = '<div class="rt-price-label">Tạm tính ' + dem.length + ' đêm</div><ul class="rt-tam">' + dong.join('') + '</ul>'
      + (tong ? '<div class="rt-price-main">' + vnd(tong) + (du ? '' : '<small> + phần liên hệ</small>') + '</div>' : '')
      + '<div class="rt-price-sub">Giá theo từng đêm, đã gồm thuế phí. Đây là tạm tính — Rooty xác nhận phòng trống rồi báo giá chốt.</div>';
    tamTinh = 'Tạm tính: ' + ghi.join('; ') + (tong ? ' — tổng ' + vnd(tong) : '');
  };
  $('rtks-nhan').addEventListener('change', function () { setTimeout(tinh, 0); });
  $('rtks-tra').addEventListener('change', tinh);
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
      'Phòng: ' + (Object.keys(chon).map(function (t) { return chon[t] + ' × ' + t; }).join('; ') || 'Để Rooty tư vấn'), tamTinh, 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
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
  var dong = function () { o.hidden = true; document.body.style.overflow = document.querySelector('.rt-hop:not([hidden])') ? 'hidden' : ''; };
  window.rtXemAnh = function (k, n) { list = ds[k] || []; if (!list.length) return; i = n || 0; ve(); o.hidden = false; document.body.style.overflow = 'hidden'; };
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
  document.addEventListener('keydown', function (e) { if (o.hidden) return; if (e.key === 'Escape') { e.preventDefault(); dong(); } if (e.key === 'ArrowLeft') di(-1); if (e.key === 'ArrowRight') di(1); });
})();

/* Hộp «Thông tin phòng» theo mẫu Routine (chị Hân 28/12/2026): đầu hộp tên KS + tên phòng; trái ảnh lớn ‹ › + hàng ảnh nhỏ + «Xem N ảnh»;
 * phải mô tả, ô thông số, Quyền lợi / Tiện nghi / Chính sách; chân hộp giá + «Chọn phòng». «Xem thêm N loại phòng»; thanh mục dính đầu trang. */
(function () {
  var el = document.getElementById('rt-ks-anh');
  var ds = el ? JSON.parse(el.textContent || '{}') : {};
  var m = document.createElement('div');
  m.className = 'rt-ks rt-hop'; m.hidden = true;
  m.innerHTML = '<div class="rt-hop-khung" role="dialog" aria-modal="true"><div class="rt-hop-dau"><div><small class="rt-hop-ks"></small><h3 class="rt-hop-ten"></h3></div><button type="button" class="rt-hop-dong" aria-label="Đóng">×</button></div>'
    + '<div class="rt-hop-than"><div class="rt-hop-anh"><div class="rt-hop-lon"><img alt=""><button type="button" class="rt-hop-lui" aria-label="Ảnh trước">‹</button><button type="button" class="rt-hop-toi" aria-label="Ảnh sau">›</button><button type="button" class="rt-hop-xem"></button></div><div class="rt-hop-nho"></div><p class="rt-hop-trong">Ảnh phòng đang cập nhật.</p></div>'
    + '<div class="rt-hop-ben"><div class="rt-hop-nd"></div><div class="rt-hop-chan"><div class="rt-hop-gia-o"></div><button type="button" class="rt-btn-coral rt-hop-chon">Chọn phòng</button></div></div></div></div>';
  document.body.appendChild(m);
  var h1 = document.querySelector('.rt-ks h1');
  m.querySelector('.rt-hop-ks').textContent = h1 ? h1.textContent.trim() : '';
  var the = null, list = [], k = 0, key = '';
  var lon = m.querySelector('.rt-hop-lon img'), nho = m.querySelector('.rt-hop-nho');
  var ve = function () {
    if (!list.length) return;
    lon.src = list[k].u; lon.alt = list[k].a;
    nho.querySelectorAll('img').forEach(function (x, n) { x.classList.toggle('dang', n === k); });
  };
  var di = function (n) { k = (k + n + list.length) % list.length; ve(); };
  var dong = function () { m.hidden = true; document.body.style.overflow = ''; };
  document.querySelectorAll('.rt-room-thumb[data-phong-i], .rt-room-info[data-phong-i]').forEach(function (b) {
    b.addEventListener('click', function () {
      key = 'p' + b.getAttribute('data-phong-i'); list = ds[key] || []; k = 0;
      the = b.closest('.rt-room-card');
      var nd = m.querySelector('.rt-hop-nd');
      nd.innerHTML = the.querySelector('.rt-room-tpl').innerHTML;
      var ten = nd.querySelector('.rt-room-name');
      m.querySelector('.rt-hop-ten').textContent = ten ? ten.textContent : '';
      if (ten) ten.remove();
      var gia = nd.querySelector('.rt-hop-gia');
      m.querySelector('.rt-hop-gia-o').innerHTML = gia ? gia.innerHTML : '';
      if (gia) gia.remove();
      m.querySelector('.rt-hop-anh').classList.toggle('trong', !list.length);
      m.querySelector('.rt-hop-anh').classList.toggle('mot', list.length < 2);
      m.querySelector('.rt-hop-xem').textContent = '⤢ Xem ' + list.length + ' ảnh';
      nho.innerHTML = list.map(function (a, n) { return '<img src="' + a.u + '" alt="' + a.a.replace(/"/g, '&quot;') + '" data-k="' + n + '" loading="lazy">'; }).join('');
      nho.querySelectorAll('img').forEach(function (x) { x.onclick = function () { k = +x.getAttribute('data-k'); ve(); }; });
      ve();
      m.querySelector('.rt-hop-ben').scrollTop = 0;
      m.hidden = false; document.body.style.overflow = 'hidden';
    });
  });
  m.querySelector('.rt-hop-lui').onclick = function () { di(-1); };
  m.querySelector('.rt-hop-toi').onclick = function () { di(1); };
  var xem = function () { if (window.rtXemAnh && list.length) window.rtXemAnh(key, k); };
  m.querySelector('.rt-hop-xem').onclick = xem;
  lon.onclick = xem;
  m.querySelector('.rt-hop-dong').onclick = dong;
  m.addEventListener('click', function (e) { if (e.target === m) dong(); });
  document.addEventListener('keydown', function (e) {
    var xv = document.querySelector('.rt-xem');
    if (m.hidden || e.defaultPrevented || (xv && !xv.hidden)) return;
    if (e.key === 'Escape') dong();
    if (e.key === 'ArrowLeft') di(-1);
    if (e.key === 'ArrowRight') di(1);
  });
  m.querySelector('.rt-hop-chon').onclick = function () { dong(); if (the) the.querySelector('[data-ks-phong]').click(); };

  var them = document.querySelector('.rt-room-them');
  if (them) them.onclick = function () { document.querySelectorAll('.rt-room-an').forEach(function (x) { x.classList.remove('rt-room-an'); }); them.remove(); };

  // thanh mục dính: đặt dưới thanh admin / header cố định (nếu có); tô mục đang xem
  var nav = document.querySelector('.rt-ks .rt-subnav');
  if (!nav) return;
  // header theme chỉ «fixed» khi đã cuộn (lớp .sticky, có lúc trượt ẩn) → đo lại mỗi lần cuộn
  var dinh = function () {
    var ab = document.getElementById('wpadminbar'), y = ab && getComputedStyle(ab).position === 'fixed' ? ab.getBoundingClientRect().bottom : 0;
    document.querySelectorAll('header').forEach(function (h) {
      if (h.closest('.rt-ks') || getComputedStyle(h).position !== 'fixed') return;
      var r = h.getBoundingClientRect();
      if (r.bottom > y && r.top < y + 5) y = r.bottom;
    });
    nav.style.top = Math.max(0, Math.round(y)) + 'px';
  };
  var cho = 0;
  dinh(); window.addEventListener('resize', dinh); window.addEventListener('load', dinh);
  document.querySelectorAll('header').forEach(function (h) { h.addEventListener('transitionend', dinh); h.addEventListener('animationend', dinh); });
  window.addEventListener('scroll', function () { if (!cho) cho = requestAnimationFrame(function () { cho = 0; dinh(); }); }, { passive: true });
  var muc = [].slice.call(nav.querySelectorAll('.rt-subnav-link')).map(function (a) { return [a, document.querySelector(a.getAttribute('href'))]; }).filter(function (x) { return x[1]; });
  window.addEventListener('scroll', function () {
    var top = nav.getBoundingClientRect().bottom + 20, cur = muc[0];
    muc.forEach(function (x) { if (x[1].getBoundingClientRect().top <= top) cur = x; });
    muc.forEach(function (x) { x[0].classList.toggle('active', x === cur); });
  }, { passive: true });
})();
