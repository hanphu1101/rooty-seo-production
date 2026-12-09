"""Lấy danh sách khách sạn cho trang Dịch vụ từ wiki «KHÁCH SẠN» · tab «Thông Tin KS Chi Tiết» (9P6Ayt).

Nguồn: https://rootytrip2.sg.larksuite.com/wiki/FuklwXIvxiTb5HkKaD4lLLTKgeg?sheet=9P6Ayt (KHU 01 · Bán hàng · 05 Khách sạn).
Chỉ giữ thông tin công khai được (tên, hạng sao, khu vực, loại phòng, tiện ích, giờ nhận/trả phòng, thời gian di chuyển,
chính sách huỷ). BỎ: đại lý đặt qua, liên hệ sales, nhóm Zalo, email, mã số thuế, file bảng giá TA, link ảnh Drive nội bộ.
Không có giá: giá phòng là giá đại lý/Net → web hiện «Liên hệ báo giá», đặt phòng = gửi yêu cầu chờ Rooty xác nhận.
Chạy: python -X utf8 reports/trang-moi-local/lay_khach_san.py → _nguon/khach-san.json
"""
import json
import re
import subprocess
import tempfile
from pathlib import Path

TOKEN, SHEET = 'DVxusKQnsh3B6Tt3hTxlRYVjgee', '9P6Ayt'
RA = Path(__file__).parent / '_nguon' / 'khach-san.json'

with tempfile.TemporaryDirectory() as tmp:
    f = Path(tmp) / 'ks.json'
    subprocess.run(['lark-cli', 'sheets', '+cells-get', '--as', 'user', '--spreadsheet-token', TOKEN, '--sheet-id', SHEET,
                    '--range', 'A1:AU80', '--output-path', str(f)], check=True, capture_output=True, shell=True)
    rows = json.loads(f.read_text(encoding='utf-8'))['ranges'][0]['cells']


def v(row, i):
    return str(row[i].get('value', '')).replace('\n', ' ').strip() if i < len(row) else ''


def co(x):
    return x.lower() in ('có', '1') or x.isdigit() and int(x) > 0


def khu(dc, nhom):
    d = dc.lower()
    if re.search(r'gành dầu|bãi dài|bai dai|grand ?world|cửa cạn|cửa dương', d):
        return 'Bắc Đảo / Vinpearl'
    if re.search(r'đường bào', d):
        return 'Bãi Trường'
    if re.search(r'sorrento|amalfi|an thới|sunset|địa trung hải|khem|positano|venice|ông đội', d) or nhom == 'NAM ĐẢO':
        return 'An Thới / Địa Trung Hải'
    return 'Dương Đông'


# Tên trong sheet → tên hiển thị (sửa chính tả, bỏ tên người)
TEN = {'Intercontinetal': 'InterContinental', 'PREMIER RESIDENCED': 'Premier Residences', 'ORANGE RESORT': 'Orange Resort',
       'KS DEVESUN - LÊ BẢO BÌNH': 'Devesun Hotel', 'Melia Vinpearl': 'Meliá Vinpearl', 'Sol By Melia': 'Sol by Meliá',
       'Tahiti beach': 'Tahiti Beach', 'Longbeach Resort': 'Long Beach Resort', 'Avs Hotel': 'AVS Hotel',
       'ELYDAY Tropical (villa)': 'Elyday Tropical Villa', 'JM TropicaL Villa': 'JM Tropical Villa', 'Hill Side - Elyday': 'Hillside Elyday',
       'Western Premier Sonasea': 'Best Western Premier Sonasea', 'Premier Best Western': 'Best Western Premier'}
PHONG = {7: 'Superior', 8: 'Twin', 9: 'Triple', 10: 'Suite', 11: 'Family', 12: 'Villa'}
DI_CHUYEN = {32: 'trung tâm Dương Đông', 33: 'sân bay', 35: 'VinWonders', 37: 'cảng An Thới', 38: 'Sunset Town'}
ks, nhom = [], ''
for row in rows[4:]:
    ten, sao = v(row, 1), v(row, 2)
    if v(row, 0):
        nhom = v(row, 0)
    if not ten or not sao:
        continue
    ten = re.sub(r'\s*\((hạn chế|lyn 1 cũ)\)', '', ten, flags=re.I).strip()
    ten = TEN.get(ten, ten)
    # Việt Nam xếp hạng tối đa 5 sao; sheet ghi 6* cho Regent / InterContinental → hiện 5 sao
    so_sao = min(int(sao[0]), 5) if sao[0].isdigit() else 0
    tien_ich = []
    if co(v(row, 23)):
        tien_ich.append('Hồ bơi')
    if co(v(row, 24)):
        tien_ich.append('Gần biển / bãi biển')
    if co(v(row, 29)):
        tien_ich.append('Khu vui chơi trẻ em')
    if co(v(row, 30)):
        tien_ich.append('Đón tiễn sân bay miễn phí')
    an = 'Ăn sáng buffet' if co(v(row, 25)) else ('Ăn sáng gọi món' if co(v(row, 26)) else '')
    phut = {}
    for i, ten_diem in DI_CHUYEN.items():
        m = re.match(r'\d+', v(row, i))
        if m:
            phut[ten_diem] = int(m.group())
    huy = v(row, 39)
    ks.append({
        'id': 'ks%d' % (len(ks) + 1),
        'name': ten,
        'stars': so_sao,
        'starType': ('%d Sao' % so_sao) if so_sao else sao.capitalize(),
        'area': khu(v(row, 44), nhom),
        'address': v(row, 44),
        'rooms': [n for i, n in PHONG.items() if co(v(row, i))],
        'amenities': tien_ich,
        'breakfast': an,
        'checkin': v(row, 27), 'checkout': v(row, 28),
        'travel': phut,
        'cancel': ('Huỷ miễn phí ' + huy.lower()) if huy.lower().startswith('trước')
        else ('Huỷ phòng mất 100% tiền phòng' if '100%' in huy else huy),
        'top': nhom.upper().startswith('ƯU TIÊN'),
    })

RA.write_text(json.dumps(ks, ensure_ascii=False, indent=1), encoding='utf-8')
print(len(ks), 'khách sạn →', RA)
