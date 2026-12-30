"""Dựng snippet WPCode «Rooty · Trang tour đoàn giao diện mới» (riêng, không dùng chung snippet tour trong ngày / vé).

Chạy: python -X utf8 reports/tour-doan-moi/build.py
Ra:   reports/tour-doan-moi/wpcode-tour-doan.php (WPCode · PHP Snippet · Run Everywhere)

- doan.php: khung CMS trên page 83186 + dựng trang + form gửi qua Contact Form 7 #83196.
- rt-v2.css: CSS của mẫu netlify (Tailwind đã biên dịch, gói trong .rt-v2) + doan.css (phần thêm).
- doan.js: lọc gói, lịch trình mẫu, ước tính, gửi form.
- noi-dung-mau.json: chữ mặc định = chữ mẫu (tao_noi_dung_mau.py).
"""
from pathlib import Path

D = Path(__file__).resolve().parent
s = (D / 'doan.php').read_text(encoding='utf-8')
css = (D / 'rt-v2.css').read_text(encoding='utf-8').strip('\n') + '\n' + (D / 'doan.css').read_text(encoding='utf-8').strip('\n')
css += '\n' + (D.parent / 'mobile-chung' / 'keo.css').read_text(encoding='utf-8').strip('\n')  # điện thoại: thẻ to vuốt ngang
for k, v in {'/*MAU*/': (D / 'noi-dung-mau.json').read_text(encoding='utf-8').strip('\n'), '/*CSS*/': css,
             '/*JS*/': (D / 'doan.js').read_text(encoding='utf-8').rstrip('\n') + '\n' + (D.parent / 'mobile-chung' / 'keo.js').read_text(encoding='utf-8').rstrip('\n')}.items():
    assert s.count(k) == 1 and 'RTDOAN' not in v, k
    s = s.replace(k, v)
s = s.replace('<?php\n', '', 1)  # WPCode tự thêm <?php
out = D / 'wpcode-tour-doan.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự')
