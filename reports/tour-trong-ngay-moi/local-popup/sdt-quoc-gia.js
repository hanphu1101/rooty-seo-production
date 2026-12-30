/* Bản thử local (chị Hân 30/12/2026): trang ngôn ngữ khác — ô «Phone / WhatsApp» + chọn mã quốc gia (mặc định theo ngôn ngữ trang).
 * Gửi đi: «+<mã> <số>» (bỏ số 0 đầu). Khách gõ sẵn «+…» thì giữ nguyên số khách gõ. Trên máy: chặn gửi thật. */
(function () {
  var QG = [
    ['VN', '🇻🇳', 'Vietnam', '84'], ['KR', '🇰🇷', 'South Korea', '82'], ['CN', '🇨🇳', 'China', '86'], ['RU', '🇷🇺', 'Russia', '7'],
    ['JP', '🇯🇵', 'Japan', '81'], ['TW', '🇹🇼', 'Taiwan', '886'], ['HK', '🇭🇰', 'Hong Kong', '852'], ['SG', '🇸🇬', 'Singapore', '65'],
    ['MY', '🇲🇾', 'Malaysia', '60'], ['TH', '🇹🇭', 'Thailand', '66'], ['PH', '🇵🇭', 'Philippines', '63'], ['ID', '🇮🇩', 'Indonesia', '62'],
    ['IN', '🇮🇳', 'India', '91'], ['KZ', '🇰🇿', 'Kazakhstan', '7'], ['AU', '🇦🇺', 'Australia', '61'], ['NZ', '🇳🇿', 'New Zealand', '64'],
    ['US', '🇺🇸', 'United States', '1'], ['CA', '🇨🇦', 'Canada', '1'], ['GB', '🇬🇧', 'United Kingdom', '44'], ['FR', '🇫🇷', 'France', '33'],
    ['DE', '🇩🇪', 'Germany', '49'], ['IT', '🇮🇹', 'Italy', '39'], ['ES', '🇪🇸', 'Spain', '34'], ['NL', '🇳🇱', 'Netherlands', '31'],
    ['IL', '🇮🇱', 'Israel', '972'], ['AE', '🇦🇪', 'United Arab Emirates', '971'], ['UA', '🇺🇦', 'Ukraine', '380'], ['BY', '🇧🇾', 'Belarus', '375'],
    ['PL', '🇵🇱', 'Poland', '48'], ['CZ', '🇨🇿', 'Czechia', '420'], ['SE', '🇸🇪', 'Sweden', '46'], ['CH', '🇨🇭', 'Switzerland', '41']
  ];
  var lang = (document.documentElement.lang || 'en').slice(0, 2).toLowerCase();
  var macDinh = { ru: 'RU', zh: 'CN', ko: 'KR', ja: 'JP' }[lang];
  if (!macDinh) { var r = (navigator.language || '').split('-')[1]; macDinh = r && QG.some(function (q) { return q[0] === r.toUpperCase(); }) ? r.toUpperCase() : 'VN'; }
  var pm = document.querySelector('.rtt-pm');
  if (!pm) return;
  var f = pm.querySelector('form'), tel = f.elements.phone, lb = tel.closest('label');
  // nhãn: «Phone / WhatsApp *»
  [].forEach.call(lb.childNodes, function (n) { if (n.nodeType === 3 && /Zalo/.test(n.textContent)) n.textContent = n.textContent.replace(/Zalo/, 'WhatsApp'); });
  var hop = document.createElement('span');
  hop.className = 'rtt-sdt';
  var sel = document.createElement('select');
  sel.setAttribute('aria-label', 'Country code');
  sel.innerHTML = QG.map(function (q) { return '<option value="' + q[3] + '" data-qg="' + q[0] + '"' + (q[0] === macDinh ? ' selected' : '') + '>' + q[1] + ' ' + q[2] + ' (+' + q[3] + ')</option>'; }).join('');
  var nhan = document.createElement('span');
  nhan.className = 'rtt-sdt-ma';
  var ve = function () { var o = sel.options[sel.selectedIndex]; nhan.textContent = o.getAttribute('data-qg') + ' +' + o.value; }; // máy Windows không vẽ cờ emoji → hiện mã nước
  sel.addEventListener('change', ve); ve();
  var khung = document.createElement('span'); khung.className = 'rtt-sdt-chon'; khung.appendChild(nhan); khung.appendChild(sel);
  tel.parentNode.insertBefore(hop, tel); hop.appendChild(khung); hop.appendChild(tel);
  tel.placeholder = '912 345 678';
  lb.classList.add('rtt-sdt-o'); // ô điện thoại một hàng riêng cho đủ chỗ chọn mã nước
  var soDayDu = function () { var v = tel.value.trim(); return /^\+/.test(v) ? v : '+' + sel.value + ' ' + v.replace(/^0+/, ''); };
  // Máy local: chặn gửi thật, báo số sẽ gửi
  document.addEventListener('submit', function (e) {
    if (e.target !== f) return;
    e.preventDefault(); e.stopImmediatePropagation();
    var m = f.querySelector('.rtt-msg'); m.hidden = false;
    m.textContent = 'Local preview — number sent to Rooty Trip: ' + soDayDu() + ' (WhatsApp). Payment: ' + f.elements.cach_tt.value;
  }, true);
})();
