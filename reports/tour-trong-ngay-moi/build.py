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
for k, v in {'/*POPUP*/': popup,
             '/*CSS*/': (D / 'tour.css').read_text(encoding='utf-8').rstrip('\n'),
             '/*JS*/': (D / 'tour.js').read_text(encoding='utf-8').rstrip('\n')}.items():
    assert s.count(k) == 1 and 'RTTND' not in v, k
    s = s.replace(k, v)
out = D / 'wpcode-tour-trong-ngay.php'
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự')
