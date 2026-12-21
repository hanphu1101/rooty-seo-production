"""Bảng giá đặt tour trong ngày từ wiki KHU 01 · 02.1–02.8 → bang-gia-wiki.json (nạp vào khung CMS «Bảng giá đặt tour» của #88097).

Chỉ lấy GIÁ BÁN (không lấy cột giá Net). Bản xuất wiki (txt, có cột Net) để ngoài repo.
Chạy: python -X utf8 reports/tour-trong-ngay-moi/lay_bang_gia_wiki.py <thư mục txt wiki>

- Đọc tự động từ wiki: phụ thu đón tour ghép (theo nhóm), phụ thu đón tour riêng theo loại xe, phụ thu HDV ngoại ngữ, hành lý.
- Ghi tay theo bảng wiki (đọc 21/12/2026, giữ nguyên số): mã tour, bậc giá tour riêng, số khách tối thiểu, giảm 10% tour riêng,
  vé đi kèm (giá niêm yết), giảm trừ bữa ăn, tự túc, không dùng HDV, huỷ.
"""
import json
import re
import sys
from pathlib import Path

W = Path(sys.argv[1])
OUT = Path(__file__).parent / 'bang-gia-wiki.json'


def so(s):
    d = re.sub(r'\D', '', s)
    return int(d) if d else None


def dong(tok):
    return (W / f'w_{tok}.txt').read_text(encoding='utf-8').split('\n')


def o(d):
    return [x.strip() for x in d.split('|') if x.strip()]


def khoi(ds, dau):
    """Các dòng sau dòng có `dau` tới dòng tiêu đề khối kế tiếp (chữ HOA)."""
    ra, vao = [], False
    for d in ds:
        c = o(d)
        if not c:
            continue
        if vao and re.match(r'^[A-ZÀ-Ỹ]{2,}[A-ZÀ-Ỹ ()·/&,+–-]{6,}', c[0]):
            break
        if vao:
            ra.append(c)
        if dau in d:
            vao = True
    return ra


def don_ghep(ds):
    """Phụ thu đón tour ghép. muc: theo nhóm (-1 = không đón ở khu vực này); bac: theo khách, giảm dần theo cỡ nhóm («1-2:100000,3-4:50000»)."""
    ra, cot = [], None
    for c in khoi(ds, 'PHỤ THU ĐÓN NGOÀI KHU VỰC · TOUR GHÉP'):
        if c[0] == 'Tour ghép' and 'MIỄN PHÍ' in ' '.join(c):
            return 'mien_phi'
        if c[0].startswith('Khu vực / điểm'):
            cot = [re.match(r'(\d+)[–-](\d+)', x).groups() for x in c[1:] if re.match(r'\d+[–-]\d+ khách', x)]
            continue
        if len(c) < 2:
            continue
        if cot:  # bảng theo khách
            gt = c[1:1 + len(cot)]
            if gt and gt[0].startswith('Không áp dụng'):
                ra.append({'ten': c[0], 'muc': -1, 'bac': ''})
            elif gt and all(x[:1].isdigit() for x in gt):
                ra.append({'ten': c[0], 'muc': 0, 'bac': ','.join('%s-%s:%d' % (k[0], k[1], so(v)) for k, v in zip(cot, gt))})
            continue
        ten, gt = c[0], c[1]
        if gt[:1].isdigit():
            ra.append({'ten': ten, 'muc': so(gt), 'bac': ''})
        elif gt.startswith('Không phụ thu'):
            ra.append({'ten': ten, 'muc': 0, 'bac': ''})
        elif gt.startswith('Không áp dụng'):
            ra.append({'ten': ten, 'muc': -1, 'bac': ''})  # tour ghép không đón ở khu vực này
    return ra


def don_rieng(ds):
    ra = []
    dau = next((d for d in ds if 'PHỤ THU ĐÓN' in d and 'TOUR RIÊNG' in d), '')
    for c in khoi(ds, o(dau)[0] if dau else '@@'):
        if len(c) < 6 or c[0].startswith(('Khu vực / điểm', 'Điểm đón')):
            continue
        v = [so(x) if x[:1].isdigit() else -1 for x in c[1:6]]  # -1 = liên hệ Vận hành
        ra.append({'ten': c[0], 'x7': v[0], 'x16': v[1], 'x29': v[2], 'x34': v[3], 'x45': v[4]})
    return ra


def hdv(ds):
    ra = []
    for c in khoi(ds, 'PHỤ THU HDV NGOẠI NGỮ'):
        if len(c) >= 2 and c[1][:1].isdigit():
            ra.append({'ten': c[0], 'muc': so(c[1])})
    return ra


def hanh_ly(ds):
    for d in ds:
        if 'Hành lý chiếm ghế xe' in d:
            c = o(d)
            return so(c[1]) if len(c) > 1 and c[1][:1].isdigit() else None
    return None


def bac(s):
    """«2:3500000, 4-5:1200000, 21+:0» → bậc; nl 0 = điều hành báo giá."""
    ra = []
    for x in s.split(','):
        k, v = x.strip().split(':')
        vs = [int(y) for y in v.split('/')]
        if k.endswith('+'):
            tu, den = int(k[:-1]), 0
        elif '-' in k:
            tu, den = map(int, k.split('-'))
        else:
            tu = den = int(k)
        ra.append({'tu': tu, 'den': den, 'nl': vs[0], 'te': vs[1] if len(vs) > 1 else ''})
    return ra


G4_UD = 'Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé'
CHUNG = dict(tu_tuc=50000, khong_hdv=500000, khong_xe=True, huy='Hủy miễn phí trước 22h00 ngày trước ngày đi', vat='Đã gồm VAT 8%')
TOUR = {
    514: ('K10jsBMsth1dlhtmZH3llDhBgtf', dict(ma_ghep='G4', ma_rieng='V4', uu_dai=G4_UD, rieng_min=2, rieng_giam='tu10',
          rieng_bac=bac('2:3500000,3:2600000,4:2100000,5:1700000,6:1500000,7:1300000,8:1200000,9:1100000,10:1100000,11:990000,12:900000,13:900000,14:850000,15:850000,16:850000,17:800000,18:800000,19:750000,20:750000,21:750000,22:700000,23:700000,24+:700000'),
          an_ten='bữa trưa', an_nl=200000, an_te='', seawalker=True)),
    30393: ('OtTqsHidEhbc8gt3ZytlQ78Cg4d', dict(ma_ghep='G2', ma_rieng='V2', uu_dai=G4_UD, rieng_min=2, rieng_giam='tu10',
            rieng_bac=bac('2:3500000,3:2500000,4:1800000,5:1500000,6:1200000,7:1100000,8:1050000,9:900000,10:900000,11:800000,12:800000,13:700000,14:700000,15:650000,16:650000,17:650000,18:550000,19:550000,20:550000,21:500000,22:500000,23:500000,24+:450000'),
            ve_ten='Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango', ve_nl=1070000, ve_te=800000, seawalker=True)),
    64237: ('Cg22srYkQhrb3Ltxgn4lxTmGgDf', dict(ma_ghep='GLAND5', ma_rieng='VLAND5', uu_dai='Giảm 50.000đ/vé', rieng_min=2, rieng_giam='luon',
            rieng_bac=bac('2:1900000,3:1500000,4-5:1200000,6-7:1100000,8-9:990000,10-11:890000,12-13:790000,14-17:690000,18-20:590000,21+:0'),
            ve_ten='Vé Show Symphony of The Sea', ve_nl=700000, ve_te=700000, ve_tu_chon=True, an_ten='bữa tối set menu', an_nl=240000, an_te='')),
    12496: ('SgXgsbihUhynWKt0JCnlpwDbgTe', dict(ma_ghep='GLAND_RV', ma_rieng='VLAND_RV', uu_dai='Giảm 50.000đ/vé', rieng_min=2, rieng_giam='luon',
            rieng_bac=bac('2:2600000,3:2100000,4:1600000,5:1400000,6:1300000,7-9:1200000,10-12:1090000,13-14:990000,15-18:890000,19-24:790000,25+:750000'),
            an_ten='bữa trưa', an_nl=225000, an_te='')),
    31893: ('WrlSsQ79hhv9dLt2X2mlfAt9gpf', dict(ma_ghep='GLAND_VIN', ma_rieng='VLAND_VIN', uu_dai='Giảm 50.000đ/vé', rieng_min=2, rieng_giam='luon',
            rieng_bac=bac('2:1650000/825000,3:1150000/575000,4:1050000/525000,5:950000/475000,6:840000/420000,7:740000/370000,8-9:640000/320000,10-11:550000/275000,12-13:500000/250000,14-16:450000/225000,17-19:400000/200000,20-24:350000/175000,25+:300000/150000'),
            ve_ten='Vé VinWonders + Buffet 350K', ve_nl=1330000, ve_te=930000, an_ten='bữa trưa (đổi vé VinWonders không ăn)', an_nl=150000, an_te=0, tu_tuc=0, khong_xe=False)),
    85570: ('WrlSsQ79hhv9dLt2X2mlfAt9gpf', dict(ma_ghep='GLAND_VIN_SAF', ma_rieng='VLAND_VIN_SAF', uu_dai='Giảm 50.000đ/vé', rieng_min=2, rieng_giam='luon',
            rieng_bac=bac('2:1650000/825000,3:1150000/575000,4:1050000/525000,5:950000/475000,6:840000/420000,7:740000/370000,8-9:640000/320000,10-11:550000/275000,12-13:500000/250000,14-16:450000/225000,17-19:400000/200000,20-24:350000/175000,25+:300000/150000'),
            ve_ten='Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K', ve_nl=1760000, ve_te=1210000, an_ten='bữa trưa (đổi vé combo không ăn)', an_nl=240000, an_te=101200, tu_tuc=0, khong_xe=False)),
    31814: ('TfrLsyAP0hmp6CtmlFjlYh1jgMg', dict(ma_ghep='G2CHONTHOM', ma_rieng='V2CHONTHOM', uu_dai=G4_UD, rieng_min=2, rieng_giam='luon',
            rieng_bac=bac('2:1500000,3:990000,4:890000,5:790000,6:690000,7:590000,8:490000,9-12:390000,13-17:350000,18-23:290000,24+:250000'),
            ve_ten='Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango', ve_nl=1150000, ve_te=900000, huy='Hủy miễn phí trước 16h30 ngày trước ngày đi')),
    79728: ('NLWPsAmuchRPv2tOu9ClVGtigp4', dict(ma_ghep='GTAUGO', ma_rieng='VTAUGO', uu_dai='', rieng_min=4, rieng_giam='khong',
            rieng_bac=bac('4:1450000,5:1300000,6:1230000,7:980000,8:910000,9:850000,10:810000,11:770000,12:750000,13:720000,14:770000,15:740000,16:720000,17:700000,18:680000,19:670000,20:660000,21:650000,22:640000,23:630000,24:620000,25:620000,26:610000,27:610000,28:630000,29:620000,30:610000,31+:600000'),
            an_ten='bữa trưa', an_nl=80000, an_te='', an_rieng=200000, tu_tuc=100000)),
    509: ('U2fFsPi0chFqaOtffqSlQj8Vg8d', dict(ma_ghep='GLAND1', ma_rieng='VLAND1', uu_dai='Giảm 50.000đ/vé', rieng_min=2, rieng_giam='luon',
          rieng_bac=bac('2:1900000,3:1500000,4:1200000,5:1100000,6-7:990000,8-9:890000,10-11:790000,12-13:690000,14-20:590000,21+:550000'),
          an_ten='bữa trưa', an_nl=140000, an_te='')),
}

# Ưu đãi khách lẻ B2C / khách (vé 1–4) theo khối «ƯU ĐÃI KHÁCH LẺ» của từng tour (01.1 mục 4); tàu gỗ không có
# Chỉ ghi cho tour đã khớp: giá web + B2C = giá niêm yết (G4 900.000, G2 1.650.000 theo thông báo 19/12/2026; G2CHONTHOM khớp giá gốc theme 1.420.000).
# Tour Land «theo web» không luôn khớp (vd VinWonders) → để trống, trang dùng giá gốc của gói theme.
B2C = {514: 100000, 30393: 100000, 31814: 100000}

ra = {}
for pid, (tok, c) in TOUR.items():
    ds = dong(tok)
    x = dict(CHUNG)
    x.update(dict(rieng_bat=True, rieng_giam_pt=10, ve_ten='', ve_nl='', ve_te='', ve_tu_chon=False, an_ten='', an_nl='', an_te='', an_rieng='', seawalker=False))
    x.update(c)
    dg = don_ghep(ds)
    x['don_mien_phi'] = dg == 'mien_phi'
    x['don'] = [] if dg == 'mien_phi' else dg
    x['don_rieng'] = don_rieng(ds)
    x['hdv'] = hdv(ds)
    x['hanh_ly'] = hanh_ly(ds) or 0
    x['b2c'] = B2C.get(pid, 0)
    ra[str(pid)] = x
    print(pid, x['ma_ghep'], len(x['rieng_bac']), 'bậc ·', len(x['don']), 'điểm đón ghép ·', len(x['don_rieng']), 'điểm đón riêng ·', len(x['hdv']), 'HDV · hành lý', x['hanh_ly'])
OUT.write_text(json.dumps(ra, ensure_ascii=False, indent=1), encoding='utf-8')
print('→', OUT.name)
