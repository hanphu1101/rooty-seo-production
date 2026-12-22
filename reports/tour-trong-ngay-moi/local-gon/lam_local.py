"""Dựng bản thử local: goc.html (trang thật ?giao_dien=moi tải về) + gon.css + gon.js → index.html.
"""Tải lại trang gốc: curl -sL "https://rootytrip.com/san-pham/tour-cano-4-dao-cap-treo-1-ngay/?giao_dien=moi" -o goc.html"""
Chỉ để xem thử trên máy (python -m http.server 8030), không đưa lên web."""
import os
os.chdir(os.path.dirname(os.path.abspath(__file__)))
s = open('goc.html', encoding='utf-8').read()
s = s.replace('<head>', '<head><base href="https://rootytrip.com/">', 1)
s = s.replace('</body>', '<link rel="stylesheet" href="http://localhost:8030/gon.css"><script src="http://localhost:8030/gon.js"></script></body>', 1)
open('index.html', 'w', encoding='utf-8', newline='\n').write(s)
print('index.html', len(s))
