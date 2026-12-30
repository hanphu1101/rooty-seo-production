"""Bản thử local trang tiếng Anh (chị Hân 30/12/2026): goc-en.html + sdt-quoc-gia.css/js → index-en.html (xem http://localhost:8031/index-en.html)."""
import os
os.chdir(os.path.dirname(os.path.abspath(__file__)))
s = open('goc-en.html', encoding='utf-8').read()
s = s.replace('<head>', '<head><base href="https://rootytrip.com/">', 1)
s = s.replace('</body>', '<link rel="stylesheet" href="http://localhost:8031/sdt-quoc-gia.css"><script src="http://localhost:8031/sdt-quoc-gia.js"></script></body>', 1)
open('index-en.html', 'w', encoding='utf-8', newline='\n').write(s)
print('index-en.html', len(s))
