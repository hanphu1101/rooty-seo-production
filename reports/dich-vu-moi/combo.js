/* Khối «Combo nổi bật» trang Tổng quan (chị Hân 26/12/2026: «bổ sung phần này» + chọn «lấy 1 combo 3N2Đ đang bán trên web»).
 * Khung giữ của mẫu; tên, giá, giá gạch (chỉ khi sản phẩm có giá gốc cao hơn), link lấy từ sản phẩm thật (window.RT_DV_COMBO, chọn trong CMS tab «④ Combo nổi bật»).
 * Không dùng giá 4.290.000đ «giảm 25%» tự đặt của mẫu. Sản phẩm ngưng / chưa chọn → không hiện khối. */
window.rtComboHtml = function () {
  var c = window.RT_DV_COMBO;
  if (!c || !c.url) return '';
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (x) { return '&#' + x.charCodeAt(0) + ';'; }); };
  var giam = c.goc && c.gia ? Math.round((c.goc - c.gia) / c.goc * 100) : 0;
  return '<section class="max-w-7xl mx-auto px-4 sm:px-6 pb-8"><div class="rounded-3xl bg-gradient-to-r from-brand-greenDark via-brand-green to-teal-800 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden">' +
    '<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10"><div class="lg:col-span-7 space-y-4">' +
      '<div class="inline-flex items-center gap-2 bg-brand-orange text-white text-xs font-black px-3.5 py-1.5 rounded-full uppercase tracking-wide shadow"><i data-lucide="flame" class="w-4 h-4"></i> ' + esc(c.nhan) + '</div>' +
      '<h2 class="text-2xl sm:text-3xl md:text-4xl font-black leading-tight">' + esc(c.ten) + '</h2>' +
      (c.mo_ta ? '<p class="text-sm sm:text-base text-emerald-100 leading-relaxed">' + esc(c.mo_ta) + '</p>' : '') +
      (c.o && c.o.length ? '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">' + c.o.map(function (x, i) {
        return '<div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15' + (i === 2 ? ' col-span-2 sm:col-span-1' : '') + '"><span class="text-xs text-emerald-200 block">' + esc(x[0]) + '</span><span class="font-bold text-sm">' + esc(x[1]) + '</span></div>';
      }).join('') + '</div>' : '') +
    '</div><div class="lg:col-span-5"><div class="bg-white text-slate-900 rounded-2xl p-6 shadow-2xl border border-emerald-200/50">' +
      '<div class="flex items-center justify-between border-b border-slate-100 pb-3"><span class="text-xs font-bold uppercase text-slate-500">' + esc(c.nhan_gia) + '</span>' +
        (giam > 0 ? '<span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-extrabold text-xs">Giảm ' + giam + '%</span>' : '') + '</div>' +
      '<div class="my-4">' + (giam > 0 ? '<span class="text-sm text-slate-400 line-through block">' + formatPrice(c.goc) + '</span>' : '') +
        '<div class="flex items-baseline gap-2"><span class="text-3xl sm:text-4xl font-black text-brand-orange">' + (c.gia ? formatPrice(c.gia) : 'Liên hệ báo giá') + '</span>' + (c.gia ? '<span class="text-xs text-slate-500 font-medium">/ khách</span>' : '') + '</div></div>' +
      (c.ds && c.ds.length ? '<ul class="space-y-2 text-xs text-slate-600 mb-5">' + c.ds.map(function (d) { return '<li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green"></i> ' + esc(d) + '</li>'; }).join('') + '</ul>' : '<div class="mb-5"></div>') +
      '<a href="' + esc(c.url) + '" class="w-full py-3.5 px-5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow-lg transition flex items-center justify-center gap-2"><i data-lucide="calendar-check" class="w-4 h-4"></i> ' + esc(c.nut) + '</a>' +
    '</div></div></div></div></section>';
};
if (typeof state !== 'undefined' && state.currentView === 'overview' && typeof renderApp === 'function') renderApp();
