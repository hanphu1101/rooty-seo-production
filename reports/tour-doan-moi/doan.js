/* Trang tour đoàn giao diện mới — lọc gói, lịch trình mẫu, ước tính ngân sách (khi CMS có bảng), gửi yêu cầu qua Contact Form 7. */
(function () {
  var root = document.getElementById('rt-doan');
  if (!root) return;
  var C = {};
  try { C = JSON.parse(document.getElementById('rt-doan-cfg').textContent) || {}; } catch (e) { C = {}; }
  var $ = function (s, r) { return (r || root).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || root).querySelectorAll(s)); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var goi = function (id) { return (C.goi || []).filter(function (g) { return g.id === id; })[0]; };
  var dam = function (s) { var p = String(s).split(':'); return p.length > 1 ? '<strong>• ' + esc(p.shift().trim()) + ':</strong> ' + esc(p.join(':').trim()) : '• ' + esc(s); };

  /* hộp */
  function mo(id) { var el = document.getElementById(id); el.classList.remove('hidden'); el.classList.add('flex'); document.body.style.overflow = 'hidden'; }
  function dong(el) { el.classList.add('hidden'); el.classList.remove('flex'); document.body.style.overflow = ''; }
  $$('#itinerary-modal, #feedback-modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-doan-dong]')) dong(m); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') $$('#itinerary-modal.flex, #feedback-modal.flex').forEach(dong); });
  function bao(tieuDe, loi, dongs, zalo) {
    $('#feedback-icon').innerHTML = zalo ? 'Zalo' : '<i class="fa-solid fa-circle-check"></i>';
    $('#feedback-icon').classList.toggle('font-extrabold', !!zalo);
    $('#feedback-title').textContent = tieuDe;
    $('#feedback-message').textContent = loi;
    $('#feedback-summary').innerHTML = dongs.map(function (d) { return '<p>' + dam(d) + '</p>'; }).join('');
    $('#feedback-summary').classList.toggle('hidden', !dongs.length);
    $('#feedback-zalo').classList.toggle('hidden', !zalo);
    mo('feedback-modal');
  }
  $$('[data-doan-zalo]').forEach(function (b) { b.addEventListener('click', function () { bao(C.zalo_tieu_de || '', C.zalo_mo_ta || '', C.zalo_dong || [], true); }); });

  /* lọc gói (thẻ đã dựng sẵn ở PHP) */
  $$('.filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      $$('.filter-btn').forEach(function (b) { b.classList.remove('active', 'bg-rooty-teal', 'text-white', 'shadow-sm'); b.classList.add('bg-slate-100', 'text-slate-700'); });
      btn.classList.add('active', 'bg-rooty-teal', 'text-white', 'shadow-sm'); btn.classList.remove('bg-slate-100', 'text-slate-700');
      var f = btn.getAttribute('data-filter');
      $$('#tour-packages-grid > [data-nhom]').forEach(function (c) { c.style.display = f === 'all' || c.getAttribute('data-nhom') === f ? '' : 'none'; });
    });
  });

  /* lịch trình mẫu */
  function lich(id) {
    var g = goi(id); if (!g) return;
    $('#modal-tour-badge').textContent = g.badge; $('#modal-tour-title').textContent = g.tieu_de;
    $('#modal-tour-duration').textContent = g.thoi_luong; $('#modal-tour-size').textContent = g.quy_mo; $('#modal-tour-price').textContent = g.gia;
    $('#modal-tour-days').innerHTML = g.ngay.map(function (d, i) {
      return '<div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80"><div class="flex items-center gap-2 font-heading font-bold text-sm text-rooty-teal mb-1.5">'
        + '<span class="w-6 h-6 rounded-full bg-rooty-teal text-white text-xs flex items-center justify-center shrink-0">' + (i + 1) + '</span><span>' + esc(d.tieu_de) + '</span></div>'
        + '<p class="text-xs sm:text-sm text-slate-600 leading-relaxed pl-8">' + esc(d.noi_dung) + '</p></div>';
    }).join('');
    $('#modal-select-tour-btn').onclick = function () { dong(document.getElementById('itinerary-modal')); chon(id); };
    mo('itinerary-modal');
  }
  $$('[data-doan-lich]').forEach(function (b) { b.addEventListener('click', function () { lich(b.getAttribute('data-doan-lich')); }); });

  /* nút chọn (thời gian / lưu trú) */
  function nhom(lop, input) {
    $$('.' + lop).forEach(function (btn) {
      btn.addEventListener('click', function () {
        $$('.' + lop).forEach(function (b) { b.classList.remove('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal'); b.classList.add('border', 'border-slate-200', 'text-slate-700'); });
        btn.classList.add('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal'); btn.classList.remove('border', 'border-slate-200', 'text-slate-700');
        $('#' + input).value = btn.getAttribute('data-val');
        uoc();
      });
    });
  }
  nhom('dur-btn', 'duration-input');
  nhom('hotel-btn', 'hotel-input');
  var dv = function () { return $$('.service-cb:checked').map(function (c) { return c.value; }); };
  $$('.service-cb').forEach(function (c) { c.addEventListener('change', uoc); });

  /* gói → điền sẵn form */
  function bam(lop, val) { $$('.' + lop).forEach(function (b) { if (b.getAttribute('data-val') === val) b.click(); }); }
  var daChon = '';
  function chon(id) {
    var g = goi(id); if (!g) return;
    daChon = g.tieu_de;
    var b = $('#selected-package-badge'); b.textContent = 'Đang chọn: ' + g.badge; b.classList.remove('hidden');
    var t = (g.thoi_luong.match(/(\d)\s*Ngày\s*(\d)\s*Đêm/i) || g.badge.match(/(\d)N(\d)Đ/i));
    if (t) bam('dur-btn', t[1] + 'N' + t[2] + 'Đ');
    var h = /5★/.test(g.luu_tru) ? '5★' : /3★/.test(g.luu_tru) ? '3★' : /4/.test(g.luu_tru) ? '4★' : '';
    if (h) $$('.hotel-btn').forEach(function (x) { if (x.getAttribute('data-val').indexOf(h) === 0) x.click(); });
    document.getElementById('bao-gia').scrollIntoView({ behavior: 'smooth' });
  }
  $$('[data-doan-chon]').forEach(function (b) { b.addEventListener('click', function () { chon(b.getAttribute('data-doan-chon')); }); });
  $$('[data-doan-dv]').forEach(function (a) { a.addEventListener('click', function () { var v = a.getAttribute('data-doan-dv'); $$('.service-cb').forEach(function (c) { if (c.value === v) c.checked = true; }); uoc(); }); });

  /* ước tính ngân sách: chỉ khi CMS có bảng (dòng «gốc» + các mục cộng thêm) */
  function uoc() {
    var gia = $('#live-estimate-price'), U = C.uoc || {};
    if (!gia || !U['gốc']) return;
    var d = $('#duration-input').value, h = $('#hotel-input').value, s = dv(), lo = U['gốc'][0], hi = U['gốc'][1];
    [d, h].concat(s).forEach(function (k) { if (U[k]) { lo += U[k][0]; hi += U[k][1]; } });
    var f = function (n) { return n.toLocaleString('vi-VN') + 'đ'; };
    gia.innerHTML = f(lo) + ' – ' + f(hi) + ' <span class="text-sm font-normal text-white">/ khách</span>';
    $('#live-estimate-desc').textContent = 'Gói ' + d + ' (' + h + ') • Bao gồm: ' + (s.length ? s.join(', ') : 'Lưu trú & Ăn uống trọn gói') + '.';
  }
  uoc();

  /* gửi yêu cầu: điền vào form Contact Form 7 (#83196 – cùng người nhận email, Turnstile) rồi gửi */
  var cf = $('.rt-doan-cf7 form.wpcf7-form');
  if (cf) {
    Array.prototype.slice.call(cf.children).forEach(function (n) {
      if (n.matches('fieldset.hidden-fields-container, .wpcf7-response-output') || n.querySelector('.cf-turnstile, [class*="turnstile"]') || /turnstile/.test(n.className)) return;
      n.style.display = 'none';
    });
  }
  var form = $('#proposal-form'), loi = $('#rt-doan-loi'), guiNut = root.querySelector('button[form="proposal-form"]'), cho = null;
  function baoLoi(t) { loi.textContent = t; loi.classList.toggle('hidden', !t); }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var ten = $('#contact-name').value.trim(), sdt = $('#contact-phone').value.trim(), ct = $('#company-name').value.trim();
    if (!ten || !sdt || !ct) { baoLoi('Vui lòng nhập họ tên, số điện thoại / Zalo và tên doanh nghiệp.'); return; }
    if (sdt.replace(/\D/g, '').length < 9) { baoLoi('Số điện thoại chưa đúng.'); return; }
    if (!cf) { baoLoi('Chưa gửi được, anh/chị vui lòng gọi hotline.'); return; }
    baoLoi('');
    var q = $('#group-size').value, d = $('#duration-input').value, h = $('#hotel-input').value, s = dv();
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    set('noi-dung', ['Yêu cầu báo giá tour đoàn (trang tour đoàn – giao diện mới)', 'Doanh nghiệp: ' + ct, 'Quy mô: ' + q, 'Thời gian: ' + d, 'Lưu trú: ' + h,
      'Hạng mục: ' + (s.length ? s.join(', ') : '—'), 'Gói quan tâm: ' + (daChon || '—')].join('\n'));
    cho = { ten: ten, sdt: sdt, ct: ct, q: q, d: d, h: h, s: s };
    if (guiNut) guiNut.disabled = true;
    if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
  });
  if (cf) {
    cf.parentNode.addEventListener('wpcf7submit', function () { if (guiNut) guiNut.disabled = false; });
    cf.parentNode.addEventListener('wpcf7mailsent', function () {
      var x = cho || {};
      var thay = function (t) { return String(t || '').replace('{ten}', x.ten || '').replace('{cong_ty}', x.ct || '').replace('{sdt}', x.sdt || ''); };
      bao(C.xong_tieu_de || '', thay(C.xong), ['Doanh nghiệp: ' + x.ct + ' (' + x.q + ')', 'Thời gian & Lưu trú: ' + x.d + ' – ' + x.h,
        'Hạng mục yêu cầu: ' + (x.s && x.s.length ? x.s.join(', ') : 'Tour trọn gói tiêu chuẩn')].concat(C.xong_uu_dai ? ['Ưu đãi đính kèm: ' + C.xong_uu_dai] : []), false);
      form.reset(); daChon = ''; $('#selected-package-badge').classList.add('hidden');
    });
  }
})();
