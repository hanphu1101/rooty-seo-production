"""Dựng snippet WPCode «Rooty · Tour trong ngày giao diện mới» (riêng, tách khỏi snippet vé #87722).

Chạy: python -X utf8 reports/tour-trong-ngay-moi/build.py
Ra:   reports/tour-trong-ngay-moi/wpcode-tour-trong-ngay.php (WPCode · PHP Snippet · Run Everywhere)

- snippet-template.php: PHP (dựng trang từ ô theme, nối đặt tour của theme).
- tour.css, tour.js: giao diện + khung đặt tour.
- Popup đặt tour của theme: dùng chung file khung với trang vé (reports/ve-tham-quan-local/wp/popup-theme.html), đổi loại thành tour.
"""
from pathlib import Path

D = Path(__file__).resolve().parent
popup = (D.parent / 've-tham-quan-local' / 'wp' / 'popup-theme.html').read_text(encoding='utf-8').rstrip('\n')
popup = popup.replace('data-product-type="ticket"', 'data-product-type="tour"', 1)
s = (D / 'snippet-template.php').read_text(encoding='utf-8')
import json
bg = (D / 'bang-gia.php').read_text(encoding='utf-8').strip('\n')
nap = {'_ngay': '21/12/2026', 'tour': json.loads((D / 'bang-gia-wiki.json').read_text(encoding='utf-8')),
       # Loại xe theo số khách: ngưỡng theo mẫu netlify (NEED VERIFICATION) · giảm khi không dùng xe: wiki 02.x «mức chung các tour»
       'xe': [{'cho': 7, 'den': 6, 'giam': 700000}, {'cho': 16, 'den': 14, 'giam': 1000000}, {'cho': 29, 'den': 26, 'giam': 1200000}, {'cho': 34, 'den': 31, 'giam': 1500000}, {'cho': 45, 'den': 999, 'giam': 2200000}],
       # Seawalker: wiki 04.3 · NCC Namaste «Đi bộ dưới đáy biển Seawalker» – giá niêm yết, người lớn và trẻ em cùng giá (đọc 21/12/2026)
       'seawalker': [{'ten': 'Đi bộ dưới đáy biển Seawalker · gói Trải nghiệm', 'gia': 1250000}, {'ten': 'Đi bộ dưới đáy biển Seawalker · gói Tiêu chuẩn', 'gia': 1550000}, {'ten': 'Đi bộ dưới đáy biển Seawalker · gói VIP', 'gia': 2150000}]}
bg = bg.replace('/*NAP*/', json.dumps(nap, ensure_ascii=False))
assert 'RTTNAP' not in json.dumps(nap, ensure_ascii=False)
for k, v in {'/*BANGGIA*/': bg, '/*POPUP*/': popup,
             '/*CSS*/': (D / 'tour.css').read_text(encoding='utf-8').rstrip('\n'),
             '/*JS*/': (D / 'tour.js').read_text(encoding='utf-8').rstrip('\n')}.items():
    assert s.count(k) == 1 and 'RTTND' not in v, k
    s = s.replace(k, v)
out = D / 'wpcode-tour-trong-ngay.php'
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự')
