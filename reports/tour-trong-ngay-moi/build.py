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
       # Vùng đón trên bản đồ: NHÁP em vẽ theo mốc wiki (21/12/2026) – Vận hành duyệt / sửa trên bản đồ ở trang Cài đặt
       'vung': [{"ten": "Trung tâm Dương Đông – đến khu 67ha (nháp)", "khop": "", "mien_phi": 1, "poly": "[[10.243, 103.945], [10.243, 103.975], [10.215, 103.982], [10.186, 103.981], [10.178, 103.97], [10.178, 103.955], [10.2, 103.948], [10.225, 103.94]]"}, {"ten": "Sân bay Phú Quốc (nháp)", "khop": "Sân bay", "mien_phi": 0, "poly": "[[10.186, 103.981], [10.186, 104.005], [10.158, 104.005], [10.158, 103.975], [10.178, 103.97]]"}, {"ten": "Ông Lang – 67ha đến Ocean Bay / Mango Bay (nháp)", "khop": "Ông Lang", "mien_phi": 0, "poly": "[[10.243, 103.935], [10.243, 103.962], [10.265, 103.962], [10.265, 103.92], [10.25, 103.92]]"}, {"ten": "Cửa Cạn – Movenpick đến Fusion (nháp)", "khop": "Cửa Cạn", "mien_phi": 0, "poly": "[[10.286, 103.9], [10.286, 103.962], [10.312, 103.962], [10.312, 103.872], [10.298, 103.872]]"}, {"ten": "Vũng Bầu → Vinpearl / Gành Dầu – sau Fusion (nháp)", "khop": "Vinpearl;Vũng Bầu", "mien_phi": 0, "poly": "[[10.298, 103.872], [10.312, 103.872], [10.312, 103.94], [10.41, 103.94], [10.41, 103.82], [10.3, 103.82]]"}, {"ten": "Cửa Dương / Bến Tràm / Suối Đá Bàn / Nguyễn Trung Trực nối dài (nháp)", "khop": "Cửa Dương;Bến Tràm", "mien_phi": 0, "poly": "[[10.243, 103.962], [10.243, 103.975], [10.215, 103.982], [10.2, 103.99], [10.2, 104.042], [10.28, 104.042], [10.28, 103.962]]"}, {"ten": "Bánh Xèo Đại Đức – Hàm Ninh (nháp)", "khop": "Đại Đức", "mien_phi": 0, "poly": "[[10.19, 104.005], [10.19, 104.035], [10.16, 104.035], [10.16, 104.005]]"}, {"ten": "Hàm Ninh (Cây Sao) – bờ Đông (nháp)", "khop": "Hàm Ninh", "mien_phi": 0, "poly": "[[10.19, 104.035], [10.2, 104.042], [10.3, 104.042], [10.3, 104.095], [10.16, 104.095], [10.16, 104.035]]"}, {"ten": "Bãi Sao / Chùa Hộ Quốc (nháp)", "khop": "Bãi Sao", "mien_phi": 0, "poly": "[[10.125, 104.0], [10.125, 104.075], [10.035, 104.075], [10.035, 104.0]]"}, {"ten": "Premier Village / Mũi Ông Đội (nháp)", "khop": "Premier", "mien_phi": 0, "poly": "[[10.025, 104.03], [10.025, 104.065], [9.995, 104.065], [9.995, 104.03]]"}],
       # Trải nghiệm mở rộng: wiki 04.3 · OCEAN – giá niêm yết (ảnh chị Hân gửi 21/12/2026)
       'seawalker': [{"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 3–4 m", "mo_ta": "Có media · 20 phút", "gia": 2100000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 5–7 m", "mo_ta": "Có media · 20 phút", "gia": 2500000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ VIP", "mo_ta": "Có media · 20 phút", "gia": 1950000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ tiêu chuẩn", "mo_ta": "Có media · 15 phút", "gia": 1550000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ trải nghiệm", "mo_ta": "Không gồm media · 10 phút", "gia": 1250000, "dv": "khách"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 2 người", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 1 người", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao bay", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 8 người", "mo_ta": "", "gia": 1900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 5 người", "mo_ta": "", "gia": 1200000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Sofa bay", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Mô tô nước", "mo_ta": "", "gia": 800000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Flycam", "mo_ta": "", "gia": 500000, "dv": "lượt"}]}
bg = bg.replace('/*NAP*/', json.dumps(nap, ensure_ascii=False))
assert 'RTTNAP' not in json.dumps(nap, ensure_ascii=False)
i18n = json.dumps(json.loads((D / 'i18n.json').read_text(encoding='utf-8')), ensure_ascii=False)  # bảng dịch chữ giao diện (EN · RU · ZH · KO · JA)
assert 'RTTI18N' not in i18n
for k, v in {'/*I18N*/': i18n, '/*DANHMUC*/': (D / 'danh-muc.php').read_text(encoding='utf-8').strip(chr(10)),
             '/*DMCSS*/': (D / 'danh-muc.css').read_text(encoding='utf-8').rstrip(chr(10)), '/*DMJS*/': (D / 'danh-muc.js').read_text(encoding='utf-8').rstrip(chr(10)),
             '/*BANGGIA*/': bg, '/*POPUP*/': popup,
             '/*CSS*/': (D / 'tour.css').read_text(encoding='utf-8').rstrip('\n'),
             '/*JS*/': (D / 'tour.js').read_text(encoding='utf-8').rstrip('\n')}.items():
    assert s.count(k) == 1 and 'RTTND' not in v, k
    s = s.replace(k, v)
out = D / 'wpcode-tour-trong-ngay.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự')
