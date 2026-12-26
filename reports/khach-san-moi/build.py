"""Dựng snippet WPCode «Rooty · Trang chi tiết khách sạn» (riêng).

Chạy: python -X utf8 reports/khach-san-moi/build.py
Ra:   reports/khach-san-moi/wpcode-khach-san.php (WPCode · PHP Snippet · Run Everywhere)
Cần snippet Dịch vụ (#88154) đang bật: danh sách khách sạn (rooty_dv_ks) dùng để tạo trang nháp.
"""
from pathlib import Path

D = Path(__file__).resolve().parent
s = (D / 'ks.php').read_text(encoding='utf-8')
for k, v in {'/*CSS*/': (D / 'ks.css').read_text(encoding='utf-8').strip(), '/*JS*/': (D / 'ks.js').read_text(encoding='utf-8').rstrip()}.items():
    assert s.count(k) == 1 and 'RTKS' not in v, k
    s = s.replace(k, v)
s = s.replace('<?php\n', '', 1)
out = D / 'wpcode-khach-san.php'
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự')
