"""Bản thử local popup đặt tour (chị Hân 30/12/2026): goc.html (trang thật tải về) + popup.css + popup.js → index.html.
Tải lại trang gốc: curl -sL "https://rootytrip.com/san-pham/tour-cano-3-dao-phu-quoc/" -o goc.html
Xem: python -m http.server 8031 (trong thư mục này) → http://localhost:8031/ . Chỉ để xem trên máy, không đưa lên web."""
import os
os.chdir(os.path.dirname(os.path.abspath(__file__)))
s = open('goc.html', encoding='utf-8').read()
s = s.replace('<head>', '<head><base href="https://rootytrip.com/">', 1)
s = s.replace('</body>', '<link rel="stylesheet" href="http://localhost:8031/popup.css"><script src="http://localhost:8031/popup.js"></script></body>', 1)
open('index.html', 'w', encoding='utf-8', newline='\n').write(s)
print('index.html', len(s))
