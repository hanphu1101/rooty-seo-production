"""Bộ màu chung giao diện mới (chị Hân 30/12/2026): áp lúc dựng mỗi snippet (build.py gọi doi_mau trước khi ghi file).

- Giá: hồng cam #e05a44 / #ee826c → đỏ hồng (đỏ nhiều hơn) #DC143C.
- Nền / chữ cam #f97316, #ea580c, #c2410c → vàng nghệ đậm (nền) / vàng đậm (chữ).
- Không đổi logo đối tác (dòng có SVG fill= / stroke=) — màu thương hiệu của họ.
Muốn đổi lại màu: sửa bảng MAU rồi dựng lại các snippet.
"""
import re

# mã cũ → mã mới (so không phân biệt hoa thường)
MAU = {
    '#e05a44': '#DC143C',  # giá
    '#ee826c': '#DC143C',  # giá (bản nhạt cũ)
    '#f97316': '#E0A100',  # cam chính → vàng nghệ đậm
    '#ea580c': '#C99000',  # cam đậm (nút khi rê, chữ) → vàng nghệ sẫm
    '#c2410c': '#A87800',  # chữ cam đậm → vàng sẫm
}
# Tailwind dựng sẵn ghi màu dạng «r g b»
RGB = {
    '224 90 68': '220 20 60',
    '238 130 108': '220 20 60',
    '249 115 22': '224 161 0',
    '234 88 12': '201 144 0',
    '194 65 12': '168 120 0',
}
_hex = re.compile('|'.join(re.escape(k) for k in MAU) + r'(?![0-9a-fA-F])', re.I)
_rgb = re.compile('|'.join(re.escape(k) for k in RGB))


# Giá dùng màu nhấn (var(--brand-accent)) trong CSS mẫu chung, vd `.price-sale` ở danh mục tour trong ngày → màu giá
_gia_nhan = re.compile(r'(\.price-sale\{[^}]*?color:\s*)var\(--brand-accent\)')


def doi_mau(s):
    s = _gia_nhan.sub(lambda m: m.group(1) + MAU['#e05a44'], s)
    out = []
    for dong in s.split('\n'):
        if 'fill="#' in dong or 'stroke="#' in dong:  # logo đối tác (SVG): giữ màu gốc
            out.append(dong)
            continue
        dong = _hex.sub(lambda m: MAU[m.group(0).lower()], dong)
        dong = _rgb.sub(lambda m: RGB[m.group(0)], dong)
        out.append(dong)
    return '\n'.join(out)
