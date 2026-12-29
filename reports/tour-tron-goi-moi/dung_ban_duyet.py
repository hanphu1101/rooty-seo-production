"""Dựng bản duyệt nội dung «Bao gồm / Không bao gồm / Quà tặng / Lưu ý» + điểm cần xác nhận cho tour trọn gói (soạn theo wiki 03.1, 03.2).

Chạy: python -X utf8 reports/tour-tron-goi-moi/dung_ban_duyet.py
Ra:   reports/tour-tron-goi-moi/ban-duyet-noi-dung-tour.html (chị Hân duyệt trước khi ghi vào khung Single Product, dùng chung với trang khách đang xem)
"""
import html
import json
from pathlib import Path

D = Path(__file__).resolve().parent
nguon = {}
for f in sorted(D.glob('noi-dung-wiki-*.json')):
    nguon.update(json.loads(f.read_text(encoding='utf-8')))

thu_tu = [k for k in ('CT1', 'CT2', 'CT3', 'CT4', 'CT5', 'CT6', 'CT7', 'CT8', 'CT9', 'CT10') if k in nguon]
# Tình trạng / tour trên web tương ứng (chị Hân chốt ghép tour trước khi ghi lên web)
TRANG = {
    'CT3': 'ĐÃ GHI LÊN WEB 29/12/2026 · Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi',
    'CT7': 'Chưa ghi · Tour Phú Quốc 3 Ngày 2 Đêm Nam & Bắc Đảo', 'CT8': 'Chưa ghi · Tour Phú Quốc 3 Ngày 2 Đêm Trải Nghiệm Đảo Ngọc',
    'CT9': 'Chưa ghi · Tour Phú Quốc 3 Ngày 2 Đêm Biển Xanh & VinWonders', 'CT10': 'Chưa ghi · Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari',
    'CT1': '⚠ WIKI: NGỪNG NHẬN ĐƠN MỚI TỪ 27/12/2026 (khách hỏi → giới thiệu CT3 / CT7–CT10) · Chưa ghi · CHƯA RÕ tour web tương ứng (đề xuất: «Dành Cho Khách Lần Đầu Đến Đảo» nếu không phải CT4)',
    'CT2': '⚠ WIKI: NGỪNG NHẬN ĐƠN MỚI TỪ 27/12/2026 (khách hỏi → giới thiệu CT3 / CT7–CT10) · Chưa ghi · đề xuất: «Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình» (hoặc CT5) — chị chốt',
    'CT4': '⚠ WIKI: NGỪNG NHẬN ĐƠN MỚI TỪ 27/12/2026 (khách hỏi → giới thiệu CT3 / CT7–CT10) · Chưa ghi · đề xuất: «Tour Phú Quốc 3N2Đ Dành Cho Khách Lần Đầu Đến Đảo» — chị chốt',
    'CT5': '⚠ WIKI: NGỪNG NHẬN ĐƠN MỚI TỪ 27/12/2026 (khách hỏi → giới thiệu CT3 / CT7–CT10) · Chưa ghi · CHƯA RÕ tour web tương ứng (có thể «Du Lịch 3N2Đ Dành Cho Gia Đình»)',
    'CT6': '⚠ WIKI: NGỪNG NHẬN ĐƠN MỚI TỪ 27/12/2026 (khách hỏi → giới thiệu CT3 / CT7–CT10) · Chưa ghi · đề xuất: «Tour Phú Quốc 3N2Đ Cho Khách Nghỉ Dưỡng Tại Vinpearl» — nhưng wiki ghi chưa gồm khách sạn, web đang ghi gồm 2 đêm VinHolidays',
}
khoi = []
for ma in thu_tu:
    t = nguon[ma]
    ngay = ''.join(
        '<li><strong>Ngày ' + str(i + 1) + ' · ' + html.escape(n['tieu_de']) + '</strong> <span class="an">' + html.escape(n.get('bua_an') or '') + '</span><ul>' +
        ''.join('<li><b>' + html.escape(m.get('gio') or '') + '</b> ' + html.escape(m.get('tieu_de') or '') + (('<div class="nd">' + m['noi_dung'] + '</div>') if m.get('noi_dung') else '') + '</li>' for m in n.get('moc', [])) +
        '</ul></li>' for i, n in enumerate(t['lich_trinh']))
    ghi = ''.join('<li>' + html.escape(g) + '</li>' for g in t.get('ghi_chu', []))
    khoi.append('<section id="' + ma + '"><h2>' + ma + '</h2><p class="tt">' + html.escape(TRANG.get(ma, '')) + '</p><div class="hai"><div><h3>Bao gồm · Không bao gồm · Quà tặng · Lưu ý</h3><div class="bg">' + t['bao_gom_html'] +
                '</div></div><div><h3>Cần chị xác nhận</h3><ul class="ghi">' + ghi + '</ul></div></div><details><summary>Lịch trình (đã nạp vào trang xem thử)</summary><ol>' + ngay + '</ol></details></section>')

trang = '''<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Duyệt nội dung tour trọn gói</title>
<style>
:root{--nen:#f6f8f7;--chu:#1e293b;--xanh:#1f6f68;--vien:#d9e2df;--the:#fff;--vang:#fff7e0}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--nen:#0f1716;--chu:#e2e8f0;--xanh:#6cc5bb;--vien:#29403c;--the:#16211f;--vang:#2b2617}}
body{margin:0;background:var(--nen);color:var(--chu);font:15px/1.6 system-ui,sans-serif}
main{max-width:1100px;margin:0 auto;padding:20px 16px}
h1{font-size:22px}h2{color:var(--xanh);margin:0 0 10px}h3{font-size:14px;text-transform:uppercase;letter-spacing:.03em;color:var(--xanh)}
section{background:var(--the);border:1px solid var(--vien);border-radius:14px;padding:18px;margin:18px 0}
.hai{display:grid;grid-template-columns:3fr 2fr;gap:18px}@media(max-width:760px){.hai{grid-template-columns:1fr}}
.bg h4{margin:12px 0 4px;color:var(--xanh)}.ghi li{background:var(--vang);border-radius:8px;padding:6px 8px;margin:6px 0;list-style:none}.ghi{padding:0}
.tt{margin:-4px 0 10px;font-weight:600;font-size:14px}.ghep td,.ghep th{border:1px solid var(--vien);padding:6px 8px;text-align:left;vertical-align:top}.ghep{border-collapse:collapse;width:100%;font-size:14px}
.an{font-size:13px;opacity:.75}.nd{font-size:14px;opacity:.9}details{margin-top:10px}summary{cursor:pointer;font-weight:700}
</style></head><body><main><h1>Duyệt nội dung chi tiết tour trọn gói (soạn theo wiki 03.1 · 03.2)</h1>
<p>Lịch trình đã nạp vào trang xem thử (giao diện mới). Phần <b>Bao gồm / Không bao gồm / Quà tặng / Lưu ý</b> chưa ghi lên web vì nằm trong khung Single Product, dùng chung với trang khách đang xem — chị duyệt rồi em mới ghi. Ô vàng là chỗ wiki thiếu hoặc lệch. <b>Chị Hân 29/12/2026: soạn tiếp, chưa đăng — trao đổi xong mới đăng toàn bộ web.</b></p>
<section><h2>Ghép tour trên web ↔ mã wiki (chị chốt)</h2><table class="ghep"><tr><th>Tour trên web</th><th>Mã wiki đề xuất</th><th>Chỗ chưa khớp</th></tr>
<tr><td>Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi</td><td>CT3</td><td>Đã ghi lên web</td></tr>
<tr><td>3 Ngày 2 Đêm Nam &amp; Bắc Đảo · Trải Nghiệm Đảo Ngọc · Biển Xanh &amp; VinWonders · 4N3Đ Hòn Thơm, VinWonders &amp; Safari</td><td>CT7 · CT8 · CT9 · CT10</td><td>Khớp theo mã trên web</td></tr>
<tr><td>3N2Đ Cho Khách Nghỉ Dưỡng Tại Vinpearl («Family»)</td><td>CT6?</td><td>Wiki CT6 chưa gồm khách sạn; web ghi gồm 2 đêm VinHolidays Fiesta</td></tr>
<tr><td>3N2Đ Dành Cho Khách Lần Đầu Đến Đảo</td><td>CT4? (hoặc CT1)</td><td>Chưa rõ</td></tr>
<tr><td>Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình</td><td>CT2? (hoặc CT5)</td><td>Web ghi 1 đêm VinHolidays + 1 đêm Địa Trung Hải</td></tr>
<tr><td colspan="3"><b>⚠ Wiki 03.1 (dòng 12–15 từng sheet, nhật ký 26/12/2026): CT1, CT2, CT4, CT5, CT6 ngừng nhận đơn mới từ 27/12/2026, kể cả tour riêng và tour ghép.</b> Nếu 4 tour dưới đây là các mã này thì nên ẩn / bật «Ngưng bán» thay vì đăng nội dung mới.</td></tr>
<tr><td>3N2Đ Vé Tàu Khứ Hồi Trọn Gói</td><td>—</td><td>Wiki 03.1 / 03.2 không có sheet tour có vé tàu</td></tr></table></section>
''' + ''.join(khoi) + '</main></body></html>'
(D / 'ban-duyet-noi-dung-tour.html').write_text(trang, encoding='utf-8')
print('ok', thu_tu)
