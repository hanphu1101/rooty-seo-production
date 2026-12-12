"""Bản local 2 trang mới theo demo webrootytripcom.netlify.app: Tour đoàn (/tour-doan-phu-quoc/) và Dịch vụ (/dich-vu/).

Nguồn (_nguon/): thân trang demo đã dựng xong (DOM sau khi JS chạy), CSS do Tailwind CDN sinh ra, JS của trang,
và khung header/footer thật của rootytrip.com (shell.html = /tour-doan-phu-quoc/ đang chạy).
Ghép: thân demo bọc trong <div class="rt-v2">, CSS demo chỉ áp trong .rt-v2 (không đụng header/footer theme),
đổi màu demo sang bộ màu mới (xanh ngọc · vàng · hồng cam) và chỉ dùng chữ Be Vietnam Pro.
Chạy: python -X utf8 reports/trang-moi-local/build_local.py → reports/trang-moi-local/<trang>/index.html
"""
import json
import re
from pathlib import Path
from urllib.parse import urljoin

ROOT = Path(__file__).parent
SRC = ROOT / '_nguon'
SCOPE = '.rt-v2'

# Bộ màu (chị Hân chốt 11/12/2026, bản cuối): xanh ngọc trầm #31827b (hover #266862, nền nhạt #eef6f5) cho chữ nhấn, nút,
# tiêu đề, tab lọc đang chọn; vàng #f59e0b cho nhãn thẻ & sao; cam #f97316 cho nút chốt đặt; giá tiền hồng cam #ee826c (chu-toi.js); nền banner tối #122226.
# Mọi màu khác của demo / Tailwind (xanh ngọc, xanh rêu, đỏ giá, vàng nhạt…) quy về bộ này. Chữ trên nền vàng tự chuyển màu tối,
# giá tự đổi sang cam, H1/H2 nền sáng sang xanh (chu-toi.js). Giữ màu logo hãng bay (#005baa, #d71920, #0f6b3e, #f37021).
BAC_HA, BAC_HA_DAM, BAC_HA_NHAT, BAC_HA_VIEN = '#31827b', '#266862', '#eef6f5', '#c9e1de'
HONG_CAM, HONG_CAM_DAM, HONG_CAM_NHAT, HONG_CAM_VIEN = '#f97316', '#ea580c', '#fff7ed', '#fed7aa'
# Vàng nghệ / vàng mù tạt #e5be4b (nền nhạt #fdf8e7, chữ trên nền vàng #4a3800) — chị Hân 11/12/2026, thay #f59e0b
# Vàng thống nhất theo trang Dịch vụ: #fcd34d (amber-300) — chị Hân 11/12/2026, thay #e5be4b
VANG, VANG_DAM, VANG_NHAT = '#fcd34d', '#e5b733', '#fdf8e7'
NEN_TOI = '#122226'
MAU = {}
for _ds, _m in (
    ('#32685b #1e6b5d #0d9488 #12a594 #0f8a7c #277d6d #5ed3b4 #86efac #289683 #299683 #2e9d92 #62dbb8 #1b4d3e #32685b #369388 #389683 #2a9986', BAC_HA),  # #1b4d3e: nút bg-brand trang Combo/Tour trọn gói
    ('#254f45 #165247 #0f766e #115e59 #047857 #059669 #15803d #4cc9a5 #12352b #254f45 #065749 #143c34 #cb1f30', BAC_HA_DAM),  # #065749, #143c34: xanh đậm theme web cũ
    ('#edf5f3 #e6f6f4 #e8f3f1 #e6f6f2 #d1fae5 #ecfdf5 #e8faf4', BAC_HA_NHAT),
    ('#c2ddd6 #bfe6e0 #cbe9e2 #a7f3d0 #bdeedf #91f2cf', BAC_HA_VIEN),
    ('#f97316 #e16516 #ff6600 #ea6a5e #dc2626 #ef4444 #f43f5e #f58b79 #e11d48 #f26a1b #f6732a #f05123 #ff6900 #fe3333', HONG_CAM),  # giá tiền (kể cả text-rose-600) → cam
    ('#ea580c #e65c00 #c4530e #d4574b #b91c1c #b42318 #9f224e #be123c #ef7462', HONG_CAM_DAM),
    ('#fff3eb #fff1e6 #fff1e5 #fff7ed #fff1f2 #fef2f2', HONG_CAM_NHAT),
    ('#fcd9bd #ffe0c2 #f6cdc7 #fed7aa #fecdd3', HONG_CAM_VIEN),
    ('#f59e0b #f5b942 #fbbf24 #f2c94c #facc15 #e7b44c #ecc353 #e5be4b #fde800 #ecb903 #f89500', VANG),  # #fde800…: vàng theme web cũ
    ('#d97706 #ca8a04 #b45309 #b8860b #92400e #d9ad3a #c9a232', VANG_DAM),
    ('#fef3c7 #fff4c2 #fbecc0 #fffbeb #fde68a #fbf3da', VANG_NHAT),
    # xanh rêu / xanh đá đậm (nền banner, tiêu đề đậm) → nền tối
    ('#122e26 #0a1d18 #123b45 #0c2830 #1e3f37 #142b26 #12443b #103e36 #12382e #18362f #21463d #13232b #2a564b '
     '#6b4e00 #78350f #1e3a8a #1d4ed8 #0369a1 #005b7f #0284c7', NEN_TOI),
):
    for _h in _ds.split():
        MAU[_h] = _m


# Liên hệ chuẩn + gỡ cam kết không có nguồn (CLAUDE.md 30/11 & 08/12/2026)
SUA_CHU = [
    # Thanh trên cùng của header mẫu: địa chỉ chuẩn (CLAUDE.md)
    ('📍 Văn phòng Phú Quốc: 191 Trần Hưng Đạo, Dương Đông', '📍 Văn phòng: 191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc'),
    ('Suối Mây, Dương Tơ, TP. Phú Quốc, Kiên Giang', '191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang'),
    ('0983.267.889', '088.606.8886'), ('0983267889', '0886068886'), ('0983xxxxxx', '09xxxxxxxx'),
    ('0339062222', '0886068886'), ('0339 062 222', '088.606.8886'), ('0339 06 2222', '088.606.8886'), ('0933555222', '0886068886'),
    ('0933 555 222', '088.606.8886'), ('0936828328', '0886068886'), ('0936 828 328', '088.606.8886'),
    (' (24/7)', ''), ('Hotline / Zalo 24/7', 'Hotline / Zalo'), ('Xử Lý Sự Cố 24/7', 'Xử Lý Sự Cố Tại Chỗ'),
    ('Hỗ trợ bản địa 24/7', 'Hỗ trợ bản địa'), ('Rooty Trip 24/7.', 'Rooty Trip.'), ('Phú Quốc 24/7', 'Phú Quốc'),
    ('đổi giờ bay 24/7', 'đổi giờ bay'), ('Xe điện nội khu 24/7', 'Xe điện nội khu'),
    ('MICE Số 1 Tại Phú Quốc', 'MICE Tại Phú Quốc'), ('Lựa chọn số 1 Gia đình', 'Hợp gia đình'),
    ('Giá tốt nhất phân khúc 5*', 'Phân khúc 5*'),
    # Đặt xe phải chờ Rooty xác nhận (chị Hân 09/12/2026): demo báo «đã lên lịch điều xe» + mã ngẫu nhiên → đổi thành gửi yêu cầu
    ('Xác Nhận Đặt Xe Ngay', 'Gửi Yêu Cầu Đặt Xe'),
    ('Xác Nhận Đặt Xe / Cano', 'Yêu Cầu Đặt Xe / Cano'),
    ('Hoàn Tất Đặt Xe Ngay', 'Gửi Yêu Cầu – Chờ Rooty Xác Nhận'),
    ('Tổng cước trọn gói:', 'Cước tạm tính:'),
    ('Đã Lên Lịch Điều Xe Thành Công!', 'Đã Gửi Yêu Cầu Đặt Xe'),
    ('<p class="text-xs text-slate-600">Mã điều xe: <strong class="text-brand-green">${code}</strong> &bull; Khách hàng: <strong>${guestName}</strong></p>',
     '<p class="text-xs text-slate-600">Khách hàng: <strong>${guestName}</strong></p>'),
    ('Đội điều hành xe Rooty Trip tại Phú Quốc sẽ gửi thông tin biển số xe và số điện thoại tài xế qua Zalo trước giờ đón.',
     'Yêu cầu này <strong>chưa phải xác nhận đặt xe</strong>. Rooty Trip sẽ kiểm tra xe trống, gọi hoặc nhắn Zalo '
     'xác nhận giá và giờ đón; chuyến xe chỉ được giữ khi Rooty đã xác nhận. Thông tin tài xế gửi sau khi xác nhận.'),
    # Khách sạn & vé máy bay cũng chờ xác nhận (chị Hân 09/12/2026): giá phòng là giá đại lý/Net (wiki KHÁCH SẠN),
    # vé máy bay chờ API → bỏ «giữ vé PNR 24h», giá «từ …», «rẻ hơn OTA 20%», voucher không có nguồn
    ('Đặt trực tiếp quỹ phòng Resort 4–5 sao ven biển, giữ chỗ vé máy bay 24h miễn phí và thuê xe du lịch, cano cao tốc đời mới ngay tại đảo với đội ngũ thổ địa Rooty Trip.',
     'Đặt khách sạn, resort, vé máy bay và thuê xe tại Phú Quốc qua đội ngũ Rooty Trip ngay tại đảo: chị gửi yêu cầu, Rooty báo giá và xác nhận.'),
    ('Resort & Villa quỹ sỉ', 'Khách sạn & resort'), ('Quỹ phòng 50+ Resort', '50+ khách sạn & resort'),
    ('Từ ${formatPrice(1150000)} / đêm &rarr;', 'Gửi yêu cầu &rarr;'), ('Từ ${formatPrice(980000)} &rarr;', 'Gửi yêu cầu &rarr;'),
    ('Miễn phí đón tiễn sân bay nhiều hạng phòng', 'Nhiều khách sạn có đón tiễn sân bay miễn phí'),
    ('Tặng vé Cầu Hôn / Show diễn tùy gói Resort', 'Lọc theo khu vực, hạng sao, tiện ích'),
    ('Giữ phòng giá tốt không phụ thu cuối tuần', 'Rooty kiểm tra phòng trống và báo giá trước khi xác nhận'),
    ('Xem quỹ phòng', 'Xem khách sạn'), ('Tìm Phòng Giá Sỉ', 'Xem khách sạn'),
    ('Giữ chỗ 24h miễn phí', 'Gửi yêu cầu báo giá'),
    ('Xuất mã đặt chỗ PNR thật trong 30 giây', 'Rooty tra chỗ và báo giá theo ngày bay'),
    ('Tặng Voucher giảm 10% Tour Cano 4 Đảo', 'Một đầu mối cho vé, phòng, xe và tour'),
    ('Quỹ phòng giá sỉ', 'Đặt phòng qua người tại đảo'),
    ('Ký hợp đồng trực tiếp 50+ Resort 4-5* tại Phú Quốc, rẻ hơn OTA đến 20%.',
     'Rooty Trip đặt phòng tại hơn 50 khách sạn, resort ở Phú Quốc và báo giá theo ngày ở.'),
    ('Giữ chỗ vé bay 24h', 'Báo giá vé máy bay'),
    ('Xuất mã PNR chính hãng Vietnam Airlines, Vietjet Air, Sun PhuQuoc Airways trước khi thanh toán.',
     'Rooty tra chỗ và giá vé các hãng bay đến Phú Quốc, xác nhận với khách trước khi xuất vé.'),
    # ===== Chốt 13 điểm (chị Hân 09/12/2026: «em chốt đi») — không nguồn thì gỡ, có trong wiki thì giữ =====
    # Tour đoàn: giá gói tự đặt → liên hệ; «2H», «tới 20%», «tặng Media/Flycam», «giá gốc/giá sỉ», JW Marriott (không có trong danh sách KS)
    ('Trọn gói chỉ từ:', 'Giá đoàn:'),
    ('Nhận Đề Xuất &amp; Báo Giá Trong 2H', 'Nhận Đề Xuất &amp; Báo Giá'), ('Nhận Báo Giá &amp; Kịch Bản Trong 2H', 'Nhận Báo Giá &amp; Kịch Bản'),
    ('Trụ sở tại Phú Quốc, tối ưu tới 20% chi phí trung gian', 'Trụ sở và đội điều hành ngay tại Phú Quốc'),
    ('tối ưu chi phí tới 20%', 'chủ động chi phí'),
    ('Tặng Media &amp; Flycam đoàn', 'Media &amp; Flycam (tuỳ chọn)'), ('Tặng Media & Flycam đoàn', 'Media & Flycam (tuỳ chọn)'),
    ('Tặng Media &amp; Flycam', 'Media &amp; Flycam theo đoàn'), (' + Tặng Media & Flycam.', '.'),
    ('Tặng gói chụp ảnh đoàn chuyên nghiệp', 'Tuỳ chọn chụp ảnh đoàn'),
    ('Hơn 8 năm kinh nghiệm', '8 năm kinh nghiệm'),  # công ty từ 09/11/2018 (MSDN)
    ('Xuất hóa đơn VAT 100%', 'Xuất hóa đơn VAT'), ('Đoàn từ 20 – 1.000+ khách', 'Đoàn từ 20 khách'), ('80 – 1.000+ khách', '80+ khách'),
    (' mức 100.000.000đ/khách', ''),
    ('Lợi Thế Cạnh Tranh Độc Quyền', 'Vì Sao Chọn Rooty Trip'),
    ('Tiết kiệm 15% – 20% ngân sách', 'Đội ngũ tại đảo'),
    ('Trụ Sở Trực Tiếp Tại Phú Quốc – Giá Gốc Tận Nơi', 'Trụ Sở Và Đội Điều Hành Tại Phú Quốc'),
    ('<strong>1 đầu mối duy nhất tại Phú Quốc:</strong>', '<strong>1 đầu mối tại Phú Quốc:</strong>'),
    ('JW Marriott, ', ''), ('(JW Marriott / Premier Village)', '(Premier Village)'),
    # Dịch vụ: «đại lý cấp 1» chỉ có hợp đồng Sun Group / Vingroup; bỏ xe tự lái & cano charter (không có trong NCC.4)
    ('Giá Đại Lý Cấp 1', 'Một Đầu Mối Tại Đảo'), ('Tra cứu nhanh giá đại lý cấp 1 tại Phú Quốc', 'Gửi yêu cầu, Rooty báo giá'),
    ('Giữ phòng quỹ đại lý cấp 1', 'Gửi yêu cầu đặt phòng'),
    ('Đội xe đời mới 2024–2026', 'Xe công ty đời 2025'),
    ('Sở hữu trực tiếp xe 4–45 chỗ & Cano cao tốc tại cảng An Thới, không qua cò.',
     'Xe công ty 7–45 chỗ đời 2025 (Xpander, Hyundai Solati, Ford, Thaco), thêm nhà xe đối tác khi đoàn cần nhiều xe.'),
    ('<option value="selfdrive">Thuê xe tự lái (Ô tô 4-7 chỗ / Xe máy)</option>', ''),
    ('<option value="cano">Thuê Cano riêng (18–35 chỗ) đi Tour Đảo</option>', ''),
    ("{ id: 'selfdrive', label: 'Thuê xe tự lái (Ô tô / Xe máy)', icon: 'key-round' },", ''),
    ("{ id: 'cano', label: 'Thuê Cano riêng Tour Đảo', icon: 'ship' }", ''),
    ('Thuê xe &amp; Cano', 'Thuê xe'), ('Thuê xe & Cano', 'Thuê xe'), ('Thuê Xe &amp; Cano', 'Thuê Xe'), ('Thuê Xe & Cano', 'Thuê Xe'),
    ('Đặt Xe đưa đón &amp; Cano', 'Đặt xe đưa đón'), ('Đặt Xe đưa đón & Cano', 'Đặt xe đưa đón'), ('Yêu Cầu Đặt Xe / Cano', 'Yêu Cầu Đặt Xe'),
    ('Đưa đón sân bay 3 vùng, thuê xe có tài xế đi Nam/Bắc đảo, thuê xe tự lái giao tận nơi và thuê Cano riêng 18–35 chỗ.',
     'Đưa đón sân bay, thuê xe 4–45 chỗ có tài xế đi Nam/Bắc đảo theo tuyến hoặc theo ngày.'),
    ('03. Xe &amp; Cano', '03. Thuê xe'), ('03. Xe & Cano', '03. Thuê xe'),
    ('Đội xe &amp; Cano tại đảo', 'Xe có tài xế tại đảo'), ('Đội xe & Cano tại đảo', 'Xe có tài xế tại đảo'),
    ('Thuê Xe &amp; Cano Riêng', 'Thuê Xe Có Tài Xế'), ('Thuê Xe & Cano Riêng', 'Thuê Xe Có Tài Xế'),
    ('Di chuyển đường bộ & đường biển', 'Di chuyển trên đảo'), ('Di chuyển đường bộ &amp; đường biển', 'Di chuyển trên đảo'),
    ('Bảng giá niêm yết trọn gói xăng dầu, bến bãi', 'Xe công ty đời 2025 và nhà xe đối tác'),
    ('Tài xế thổ địa kiêm hướng dẫn viên chụp ảnh', 'Tài xế quen đường trên đảo'),
    ('Công cụ tính cước tự động chính xác từng tuyến', 'Chọn tuyến, loại xe rồi gửi yêu cầu'),
    ('ĐỘI XE & CANO VẬN HÀNH TRỰC TIẾP TẠI PHÚ QUỐC', 'THUÊ XE CÓ TÀI XẾ TẠI PHÚ QUỐC'),
    ('Thuê Xe Du Lịch & Cano Cao Tốc Phú Quốc', 'Thuê Xe Du Lịch Phú Quốc'),
    ('Bảng giá niêm yết minh bạch, đã bao gồm xăng dầu, phí bến bãi và bảo hiểm hành khách.',
     'Chọn tuyến và loại xe, gửi yêu cầu: Rooty kiểm tra xe trống, báo giá và xác nhận giờ đón.'),
    ('Từ ${formatPrice(200000)} &rarr;', 'Gửi yêu cầu &rarr;'),
    # Trang chủ: số liệu / ưu đãi / cam kết không nguồn → dữ kiện có nguồn (Tripadvisor 4,9/5 · 610 đánh giá 11/2026,
    # tour cano 3 đảo «Miễn phí chụp hình & Flycam», vé nhận QR qua email — theo trang sản phẩm)
    ('⭐ 4.9/5 TỪ 12.500+ DU KHÁCH', '⭐ TRIPADVISOR 4,9/5 · 610 ĐÁNH GIÁ'),
    ('No Shopping · Go Deeper · Authentic Phu Quoc Journeys', 'Go Deeper · Authentic Phu Quoc Journeys'),
    ('Cam kết không ép mua sắm, tặng 100% ảnh máy cơ &amp; video Flycam trên ván SUP.', 'Tour cano 3 đảo có chụp hình và quay Flycam miễn phí.'),
    ('🔥 ƯU ĐÃI MÙA BIỂN NGỌC (T11 – T4)', '🚤 TOUR CANO NAM ĐẢO'), ('GIẢM ĐẾN 15% + TẶNG FLYCAM SUP', 'LẶN SAN HÔ · CÁP TREO HÒN THƠM'),
    ('Chinh phục Hòn Móng Tay, Hòn Gầm Ghì, Hòn Mây Rút và Công viên nước Aquatopia Hòn Thơm. Bữa trưa hải sản 8 món đặc sản cùng ekip chụp ảnh Flycam theo suốt hành trình.',
     'Cano đi Hòn Móng Tay, Hòn Gầm Ghì, Hòn Mây Rút, lặn ngắm san hô, rồi đi cáp treo vượt biển ra Hòn Thơm vui chơi Aquatopia và ăn buffet trên đảo.'),
    ('🏝️ TIẾT KIỆM ĐẾN 25% SO VỚI ĐẶT LẺ', '🏝️ COMBO 2N1Đ · 3N2Đ · 4N3Đ'),
    ('Gói phòng nghỉ dưỡng cao cấp tại Bãi Trường &amp; Thị Trấn Hoàng Hôn kèm vé Cáp treo Hòn Thơm, Show pháo hoa Symphony of the Sea và xe đón tiễn sân bay riêng.',
     'Combo khách sạn khu Địa Trung Hải kèm cáp treo Hòn Thơm, show Symphony of the Sea, Cầu Hôn và tour cano 3 đảo; hoặc combo Wyndham Garden, Vinpearl ở Bắc đảo.'),
    ('Lịch trình tối ưu theo con nước và hướng nắng tại Phú Quốc, khởi hành hằng ngày, cam kết không ép mua sắm.',
     'Các tour đang bán trên Rooty Trip, giá và lịch trình theo trang sản phẩm.'),
    ('Không cần xếp hàng chờ đợi tại quầy · Nhận mã QR điện tử qua Zalo/Email chỉ sau 3 phút đặt vé.',
     'Chọn ngày, thanh toán online và nhận mã QR qua email để quét tại cổng. Giá người lớn theo bảng giá Sun World, Vinpearl (12/2026).'),
    ('🏝️ TIẾT KIỆM HƠN 25% SO VỚI ĐẶT LẺ', '🏝️ PHÒNG + TOUR / VÉ'),
    ('Combo Nghỉ Dưỡng Phú Quốc 3N2Đ (Phòng + Tour / Vé)', 'Combo Nghỉ Dưỡng Phú Quốc (Phòng + Tour / Vé)'),
    ('Đặt phòng trực tiếp với quỹ phòng giá ưu đãi độc quyền tại chuỗi khách sạn boutique, resort &amp; villa quản lý bởi',
     'Đặt phòng tại chuỗi khách sạn boutique, resort &amp; villa do'),
    ('</strong> — xác nhận tức thì, linh hoạt nâng hạng phòng.', '</strong> quản lý.'),
    ('Hơn 450+ đoàn doanh nghiệp &amp; gia đình lớn', 'Tour đoàn doanh nghiệp &amp; gia đình'),
    ('Dành cho đoàn công ty từ 15–500 khách, nhóm gia đình', 'Dành cho đoàn công ty, nhóm gia đình'),
    ('Cano riêng &amp; Xe du lịch đời mới đón tiễn', 'Cano riêng &amp; xe công ty đời 2025'),
    ('Tặng ekip chụp ảnh &amp; quay Flycam đoàn', 'Chụp ảnh &amp; quay Flycam đoàn (tuỳ chọn)'),
    ('Thiết kế lịch trình &amp; báo giá sau 30 phút', 'Thiết kế lịch trình &amp; báo giá theo đoàn'),
    ('⭐ KHÁCH HÀNG &amp; ĐỐI TÁC TIN TƯỞNG', '📰 BÁO CHÍ VIẾT VỀ ROOTY TRIP'),
    ('Được Tin Chọn Bởi Hàng Chục Nghìn Du Khách &amp; Tập Đoàn Lớn', 'Rooty Trip Trên Báo Chí'),
    ('📰 BÁO CHÍ ĐƯA TIN:', '📰 BÁO CHÍ:'), ('🤝 ĐỐI TÁC CHIẾN LƯỢC:', '🤝 ĐỐI TÁC:'),
    # Tour trong ngày: cam kết / số liệu không nguồn → theo trang tour & chính sách hoàn hủy (CLAUDE.md 28/11/2026)
    ('✨ TOUR BẢN ĐỊA PHÚ QUỐC 100%', '✨ TOUR TRONG NGÀY PHÚ QUỐC'),
    ('Tour Chạy Nhất Tuần', 'Rooty Gợi Ý'),
    ('Giá đã bao gồm VAT 8% · Tặng chụp ảnh máy cơ &amp; Flycam cho tour cano đảo', 'Giá đã bao gồm VAT 8% · Tour cano 3 đảo có chụp hình &amp; Flycam miễn phí'),
    ('Vì sao hàng trăm nghìn du khách chọn Tour trong ngày của Rooty Trip?', 'Vì sao du khách chọn Tour trong ngày của Rooty Trip?'),
    ('lịch trình tối ưu và chi phí minh bạch 100%.', 'lịch trình rõ ràng và giá niêm yết trên từng trang tour.'),
    ('Tặng chụp ảnh &amp; Flycam SUP', 'Chụp hình &amp; Flycam'),
    ('Miễn phí bộ ảnh máy cơ sắc nét và video Flycam trên ván SUP tại các hòn đảo đẹp nhất Nam Đảo, trả ảnh gốc ngay trong ngày.',
     'Tour cano 3 đảo có chụp hình và quay Flycam miễn phí tại các đảo Nam Đảo.'),
    ('Xe du lịch đời mới đón trả tận sảnh khách sạn theo khung giờ cam kết, cano cao tốc SB an toàn tuyệt đối.',
     'Xe đón trả tại khách sạn trong khu vực đón của từng tour; đi đảo bằng cano cao tốc.'),
    ('Trọn gói – Không phát sinh', 'Giá rõ ràng'),
    ('Giá niêm yết đã bao gồm vé tham quan, bữa trưa hải sản tươi ngon, bảo hiểm du lịch và VAT 8%, không phụ thu ẩn.',
     'Giá tour đã gồm VAT 8%; dịch vụ bao gồm và phụ thu đón ngoài khu vực ghi rõ trên trang từng tour.'),
    ('Hoàn hủy linh hoạt 100%', 'Hoàn hủy theo chính sách'),
    ('Miễn phí hủy tour trước 22h00 ngày hôm trước (N-1) và hoàn tiền 100% nếu thời tiết xấu cảng vụ cấm tàu.',
     # CSBH 01.1: tour trong ngày (ghép & riêng) hủy trước 22h ngày N-1 miễn phí, sau 22h thu 100%; riêng cáp treo Hòn Thơm mốc 16h30
     'Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%. Mốc hủy riêng của từng tour ghi trên trang tour.'),
    ('Trẻ em (50%)', 'Trẻ em'), ('Xác nhận đặt giữ chỗ →', 'Gửi yêu cầu giữ chỗ →'),
    # Chi tiết tour: HDV ngoại ngữ theo wiki 02.1 (Anh 500.000 · Trung 1.000.000 · Hàn 1.200.000 /ngày); bỏ hotline cũ
    ('HDV Tiếng Trung (+500.000đ / ngày)', 'HDV Tiếng Trung (+1.000.000đ / ngày)'), ('HDV Tiếng Hàn (+500.000đ / ngày)', 'HDV Tiếng Hàn (+1.200.000đ / ngày)'),
    ("'Hotline Phú Quốc: 0886 068 886 · TP.HCM: 0933 555 222 (08:00 – 22:00)'", "'Hotline / Zalo: 088.606.8886'"),
    # Chị Hân 11/12/2026: bỏ câu đặt cọc 30% (chưa có nguồn chính sách cọc)
    ('Chính sách: Thanh toán trọn gói 100% (Đã gồm VAT 8%) · ', 'Chính sách: Đã gồm VAT 8% · '),
    ('Nhóm 1: Lặn biển &amp; Seawalker (Giảm 20%)', 'Đi bộ dưới đáy biển Seawalker (giá vé, một giá mọi khách)'),
    ('7. Chi tiết thanh toán trọn gói (100%)', '7. Tạm tính giá tour'),
    ('Đã bao gồm VAT 8% · Thanh toán 100%, không nhận cọc', 'Đã gồm VAT 8%'),
    ('<span>Thanh toán ngay (100%)</span>', '<span>Gửi yêu cầu đặt tour</span>'),
    ('Hủy miễn phí trước <strong>22h00 ngày N-1</strong> · Hoàn tiền 100% nếu thời tiết xấu', 'Hủy miễn phí trước <strong>22h00 ngày trước ngày đi</strong>'),
    ('THANH TOÁN TRỌN GÓI 100% · ĐÃ GỒM VAT 8%', 'GỬI YÊU CẦU ĐẶT TOUR · ĐÃ GỒM VAT 8%'),
    ('Xác nhận đặt Tour Cano 4 Đảo', 'Yêu cầu đặt Tour 3 Đảo Phú Quốc'),
    # Tour trọn gói & Combo: bỏ số liệu tự đặt của mẫu (đánh giá, bảo hiểm 50 triệu, phòng đơn 450k, giá vé trẻ em/em bé, trả phòng muộn…)
    ('★ 4.9/5 (248 gia đình đã trải nghiệm)', ''), ('★ 4.9/5 (310 khách đã đặt)', ''),
    ('• HDV bản địa nhiệt tình, chụp ảnh Flycam miễn phí &amp; bảo hiểm du lịch 50.000.000đ/khách.', '• HDV bản địa, bảo hiểm du lịch theo chương trình tour.'),
    ('• Phụ thu phòng đơn (+450.000đ/đêm nếu đi 1 người lớn ngủ riêng 1 phòng).', '• Phụ thu phòng đơn (nếu có): Rooty báo theo khách sạn.'),
    ('• Phụ thu phòng đơn (+450.000đ/đêm) khi đi 01 người lớn ngủ riêng 01 phòng.', '• Phụ thu phòng đơn (nếu có): Rooty báo theo khách sạn.'),
    ('API AirGate &amp; Tàu/Phà · Giá từng chuyến', 'Vé máy bay &amp; tàu/phà · Rooty báo giá'), ('AirGate F1 &amp; Vé Tàu/Phà · Giá niêm yết', 'Vé máy bay &amp; tàu/phà · Rooty báo giá'),
    ('Vé Máy Bay AirGate /', 'Vé Máy Bay /'), ('giá vé AirGate', 'giá vé máy bay'), ('vé AirGate', 'vé máy bay'), ('AirGate', 'hãng bay'),
    ('70% giá Land Tour', '75% giá tour (CT7–CT10) · tour khác Rooty báo giá'),
    ('50% giá phòng + ăn sáng', 'Rooty báo giá theo khách sạn'), ('50% giá gói phòng Combo', 'Rooty báo giá theo khách sạn'),
    ('Miễn phí phòng &amp; ăn sáng', 'Theo quy định khách sạn'), ('Miễn phí phòng (0đ)', 'Theo quy định khách sạn'),
    ('Tặng Flycam &amp; chèo SUP', 'Chụp SUP tại Hòn Mây Rút Ngoài'), ('Hòn Mây Rút &amp; Bữa trưa hải sản 8 món trên đảo', 'Check-in Hòn Mây Rút Trong'),
    ('Tour Cano 4 Đảo Nam Đảo Phú Quốc (G4/V4) – Tặng SUP &amp; Flycam', 'Tour 3 Đảo Phú Quốc – Khám Phá Đảo Đẹp Như Maldives'),
]

# Đổi cả cụm số + nhãn (khoảng trắng giữa các thẻ khác nhau nên dùng regex)
SUA_RE = [
    (r'>24h</span>(\s*<span[^>]*>)Giữ vé PNR miễn phí', r'>3</span>\1Dịch vụ: phòng · vé · xe'),
    (r'>100%</span>(\s*<span[^>]*>)Xe &(?:amp;)? ?Cano chính chủ', r'>2025</span>\1Đời xe công ty'),
    (r'Giá chỉ từ / đêm</span>(\s*<span[^>]*>)(?:\$\{formatPrice\(1150000\)\}|1\.150\.000₫)', r'Giá phòng</span>\1Liên hệ báo giá'),
    (r'Vé 1 chiều chỉ từ</span>(\s*<span[^>]*>)(?:\$\{formatPrice\(980000\)\}|980\.000₫)', r'Giá vé</span>\1Liên hệ báo giá'),
    # Tour đoàn: giá 6 gói demo tự đặt (wiki chưa có giá tour đoàn) → báo giá theo đoàn
    (r'\d\.\d{3}\.\d{3}đ/khách', 'Liên hệ báo giá'),
    (r'<strong>Giá gốc đối tác chiến lược:</strong>[^<]*',
     '<strong>Đặt trực tiếp tại đảo:</strong> Rooty đặt phòng, xe, cano, nhà hàng tại Phú Quốc và báo giá trọn gói cho đoàn.'),
    (r'<strong>Tặng ekip Media &amp; Flycam theo đoàn:</strong>[^<]*',
     '<strong>Media &amp; Flycam theo đoàn (tuỳ chọn):</strong> Chụp ảnh, quay flycam và dựng video recap cho đoàn.'),
    (r'<strong><i class="fa-solid fa-gift[^>]*></i> Đặc quyền Rooty Trip tặng kèm đoàn:</strong>[^<]*',
     '<strong>Lưu ý:</strong> Đây là lịch trình mẫu; giá báo theo số khách, ngày đi và khách sạn đoàn chọn.'),
    (r'<option value="(?:selfdrive|cano)" \$\{[^}]*\}>[^<]*</option>', ''),
    (r'LEADING<br\s*/>\s*', ''),
    # Tour trọn gói & Combo: giá vé kèm theo giá vé thật (trang vé 12/2026), tuyến bay/tàu/phà chưa có giá nguồn
    (r'(data-price=")650000(")', r'\g<1>850000\2'), (r'\+650\.000đ', '+850.000đ'),
    (r'(data-price=")950000(")', r'\g<1>1050000\2'), (r'\+950\.000đ', '+1.050.000đ'),
    (r'(data-price=")680000(" data-name="Tour Cano)', r'\g<1>700000\2'), (r'\+680\.000đ', '+700.000đ'),
    (r'(data-price=")350000(" data-name="Show Symphony)', r'\g<1>700000\2'), (r'\+350\.000đ', '+700.000đ'),
    (r'(\(SGN ⇄ PQC\)|\(HAN ⇄ PQC\)|Rạch Giá ⇄ PQC|Hà Tiên ⇄ Phú Quốc) · (Từ )?[\d.]+đ', r'\1 · Rooty báo giá'),
    (r'Em bé &lt; 2 tuổi phụ thu 350\.000đ khứ hồi; Trẻ em 2–11 tuổi tính 85% giá vé người lớn\.', 'Giá vé trẻ em, em bé theo quy định hãng bay — Rooty báo giá.'),
    (r'Trẻ em dưới 6 tuổi miễn phí vé ngồi chung; Trẻ em 6–11 tuổi tính 70% giá vé hành khách người lớn\.', 'Giá vé trẻ em theo quy định hãng tàu / phà — Rooty báo giá.'),
    (r'Trả phòng muộn từ 12:00[^<]*', 'Trả phòng muộn: theo quy định khách sạn, Rooty báo phụ thu (nếu có).'),
    (r'Vé máy bay hãng bay tính em bé[^<]*', 'Giá vé máy bay, tàu, phà cho trẻ em và em bé theo quy định từng hãng — Rooty báo giá.'),
    (r'\s*24/7', ''), (r' trong (vòng )?15 phút', ''),
    # Khách sạn: số KS theo danh sách thật; nhãn giá trong ô chọn KS → báo giá (giá phòng là Net)
    (r"const priceTag = mode === 'tour'\s*\?[^;]*;", "const priceTag = 'Rooty báo giá';"),
    # chỉ ô chọn KS của trang combo (dòng riêng, thụt 18 dấu cách) — không chạm «Tour Bắc Đảo (4)» của trang Tour trong ngày
    (r'(?<=\n {18})Nam Đảo \(10\)', "Nam Đảo (${PARTNER_HOTELS.filter(x => x.area === 'Nam Đảo').length})"),
    (r'(?<=\n {18})Bắc Đảo \(4\)',"Bắc Đảo (${PARTNER_HOTELS.filter(x => x.area === 'Bắc Đảo').length})"),
    (r'\(14 KS Đối Tác\)|\(14 KS\)', '(khách sạn Nam &amp; Bắc Đảo)'), (r'Chi tiết Combo \(14 KS\)', 'Chi tiết Combo'),
    (r'Chọn nhanh 14 KS:', 'Chọn nhanh khách sạn:'), (r'14 KS Nam Đảo &amp; Bắc Đảo', 'Khách sạn Nam &amp; Bắc Đảo'),
    (r'Áp dụng hệ thống 14 KS Nam &amp; Bắc Đảo', 'Khách sạn Nam &amp; Bắc Đảo · Rooty báo giá phòng'),
    (r'✓ Khởi hành hằng ngày từ 2 khách', '✓ Rooty xác nhận lịch khởi hành'),
    (r'(<div class="font-extrabold text-brand text-sm">)Gói Tiêu Chuẩn(</div>\s*<div class="text-slate-600 mt-1">)Phòng KS \+ Buffet sáng \+ Đón tiễn sân bay \+ Vé Cầu Hôn(</div>\s*<div[^>]*>)Giá gốc gói \(\+0đ\)',
     r'\1Theo chương trình combo\2Dịch vụ trong combo như trang combo trên web\3Giá combo trên web'),
    (r"onclick=\"setComboQuickDate\('2026-12-24'\)\"([^>]*)>24/12 \(Noel • Báo giá thực tế\)", r"onclick=\"setComboQuickDate('2027-01-01')\"\1>01/01 (Lễ • Rooty báo giá)"),
    (r'31/12 \(Tết DL • Báo giá thực tế\)', '31/12 (Rooty báo giá)'),
    # Ngày cao điểm combo theo CSBH 01.1: 01/01/2027 (lễ +20%) và Tết 05–10/02/2027 (không bán giá thường); Noel không phụ thu
    (r"const peakComboDates = \[[^\]]*\];", "const peakComboDates = ['2027-01-01', '2027-02-05', '2027-02-06', '2027-02-07', '2027-02-08', '2027-02-09', '2027-02-10'];"),
    # Chính sách trẻ em combo của mẫu (miễn phí dưới 6 tuổi, 50% từ 6–11…) không có nguồn → theo quy định từng khách sạn
    (r'(?s)(<div class="divide-y divide-slate-100 bg-white">).*?(<div class="p-3.5 bg-sky-50/60 text-sky-950">)',
     r'\1<div class="p-3.5"><strong class="text-slate-900">• Trẻ em, giường phụ:</strong> <span class="text-slate-600">theo quy định của khách sạn trong combo — Rooty báo giá khi đặt.</span></div>\2'),
    (r"'Đã Tiếp Nhận Giữ Chỗ Miễn Phí \(Chưa Thanh Toán\)!'", "'Đã Gửi Yêu Cầu Giữ Chỗ (Chưa Thanh Toán)'"),
    (r'Trẻ em \(6 – 11 tuổi\)', 'Trẻ em'), (r'Em bé \(&lt; 2 tuổi\)', 'Em bé'), (r'\s?\((?:10|4) KS\)', ''),
    (r'🏨 Đối tác trực tiếp 14 Khách Sạn Nam/Bắc Đảo', '🏨 Khách sạn Nam &amp; Bắc Đảo · Rooty báo giá phòng'),
    (r'Xe đón tiễn sân bay / cảng biển 2 chiều', 'Theo chương trình combo'),
    (r'(Tất cả Combo|Combo 2N1Đ|Combo 3N2Đ|Combo 4N3Đ|Danh mục Combo) \(\d+\)', r'<span data-dem="\1">\1</span>'),
    (r'(🌅 Cụm Nam Đảo|🎡 Cụm Bắc Đảo) \(\d+ KS\)', r'<span data-dem="\1">\1</span>'),
    (r'giá Land Tour ngày thường, cuối tuần, Noel hoặc Tết Dương Lịch sẽ cập nhật[^<]*', 'giá tour theo số khách đã chọn; ngày lễ (+20%) và Tết: Rooty báo giá.'),
    (r'TP\.HCM / Hà Nội / Rạch Giá / Hà Tiên', 'Đón tại Phú Quốc (sân bay / bến tàu)'),
    (r'Máy bay / Tàu cao tốc / Phà Hà Tiên', 'Xe du lịch tại đảo · vé bay, tàu: Rooty báo giá'),
    (r'(Quà tặng 2026</div>\s*<div[^>]*>)Tặng vé Cầu Hôn \(Kiss Bridge\)', r'Trong chương trình</div><div class="text-xs sm:text-sm font-extrabold text-amber-900" id="td-qua">Theo lịch trình tour'),
    (r'(Quà tặng 2026</div>\s*<div[^>]*>)Tặng vé Cầu Hôn &amp; Buffet sáng', r'Trong chương trình</div><div class="text-xs sm:text-sm font-extrabold text-amber-900" id="cd-qua">Theo chương trình combo'),
    (r'<strong>100%</strong><span>Cano &amp; xe chính chủ</span>', '<strong>2025</strong><span>Đời xe công ty</span>'),
    (r"(vipGuideMode === 'zh'\) \{\s*vipGuideAdjustment = )500000(;\s*lines\.push\(\{ label: '6\. Phụ thu HDV Tiếng Trung \(VIP / đoàn\)', val: )500000",
     r'\g<1>1000000\g<2>1000000'),
    (r"(vipGuideMode === 'ko'\) \{\s*vipGuideAdjustment = )500000(;\s*lines\.push\(\{ label: '6\. Phụ thu HDV Tiếng Hàn \(VIP / đoàn\)', val: )500000",
     r'\g<1>1200000\g<2>1200000'),  # «Phu Quoc's leading…» không có cách chấm công khai
    (r'Đón sân bay chỉ từ</span>(\s*<span[^>]*>)(?:\$\{formatPrice\(200000\)\}|200\.000₫)', r'Đón sân bay</span>\1Liên hệ báo giá'),
]

# CSS ẩn thêm theo trang (khối không có nguồn: báo chí + số liệu, case study, ước tính giá, combo giảm 25%)
AN_THEM = {
    'doan': ('.rt-v2 section.py-10.bg-white.border-y, .rt-v2 #case-study, .rt-v2 a[href="#case-study"],'
             '.rt-v2 div:has(> #live-estimate-price) { display: none !important; }\n'),
    'dichvu': '.rt-v2 #appContent section:has(button[onclick^="openComboBookingModal"]) { display: none !important; }\n',
    # Trang chủ: header theme trong suốt nằm đè banner (như trang chủ đang chạy) → chừa chỗ cho header
    # Chi tiết tour: ẩn nút thử giờ chốt của người dựng mẫu, ẩn nhóm thể thao biển (không có giá nguồn), ẩn công tắc CMS (CMS nằm trong wp-admin)
    'chitiet': ('.rt-v2 #sim-before-btn, .rt-v2 #sim-after-btn, .rt-v2 #widget-watersports-list,'
                '.rt-v2 #widget-addons-body > div:has(+ #widget-watersports-list), .rt-v2 #tab-mode-cms { display: none !important; }\n'
                # Thanh tiêu đề của mẫu tràn ngang trên điện thoại (logo + khẩu hiệu không co) → cho co, ẩn khẩu hiệu
                '@media (max-width: 640px) { .rt-v2 header .rta-container > a.shrink-0 { flex-shrink: 1; min-width: 0; }'
                ' .rt-v2 header .rta-container > a .leading-none > span { display: none; } }\n'),
    # Combo: ẩn 2 gói nâng cấp tự đặt giá (View +450k, Cano +1.25tr) — chỉ giữ gói theo chương trình combo trên web
    'combo': '.rt-v2 #cd-tier-view, .rt-v2 #cd-tier-island { display: none !important; }\n',
    'ngay': (
        '.rt-v2 .rt-tron { background: #0c2830; overflow: hidden; position: relative; }\n'
        '.rt-v2 .rt-tron .rt-nen { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;'
        ' filter: blur(16px) brightness(.75); transform: scale(1.15); }\n'
        '.rt-v2 .rt-tron img.rt-anh { position: relative; z-index: 1; object-fit: contain !important; }\n'
        '.rt-v2 .rt-tron > span, .rt-v2 .rt-tron > div { z-index: 2; }\n'
    ),
    'home': (
        # Bố cục đúng mẫu demo; thanh menu mẫu dùng chung (header_mau)
        # Theme đặt .container cao 100% → khối chữ banner bị kéo cao hết banner và dồn lên sát menu; trả về cao tự nhiên để chữ nằm giữa banner như mẫu
        '.rt-v2 .hero-carousel .hero-content-wrap { height: auto; }\n'
        # Dòng chữ nghiêng dưới tiêu đề: chữ có chân nghiêng, màu kem như mẫu (chị Hân 11/12/2026)
        ".rt-v2 .hero-italic-tagline { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-weight: 600; color: #FCD9BD; }\n"
        # Ảnh tour / combo trên web là ảnh vuông có chữ in sẵn: giữ khung ngang của mẫu nhưng hiện trọn ảnh (nền mờ cùng ảnh)
        '.rt-v2 .card-thumb.rt-tron { background: #0c2830; overflow: hidden; position: relative; }\n'
        '.rt-v2 .card-thumb.rt-tron .rt-nen { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;'
        ' filter: blur(16px) brightness(.75); transform: scale(1.15); }\n'
        '.rt-v2 .card-thumb.rt-tron .rt-anh { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: contain; }\n'
        '.rt-v2 .card-thumb.rt-tron .card-badge, .rt-v2 .card-thumb.rt-tron .card-time-pill { z-index: 2; }\n'
    ),
}


def sua_chu(s):
    for a, b in SUA_CHU:
        s = s.replace(a, b)
    for a, b in SUA_RE:
        s = re.sub(a, b, s)
    return s


def hex_rgb(h):
    h = h.lstrip('#')
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))


def doi_mau(s):
    for a, b in MAU.items():
        s = re.sub(re.escape(a) + r'(?![0-9a-f])', b, s, flags=re.I)
        ra, rb = hex_rgb(a), hex_rgb(b)
        s = s.replace('rgb(%d %d %d' % ra, 'rgb(%d %d %d' % rb).replace('rgba(%d,%d,%d' % ra, 'rgba(%d,%d,%d' % rb)
        s = s.replace('rgb(%d, %d, %d' % ra, 'rgb(%d, %d, %d' % rb)
    return s


def scope_sel(sel):
    out = []
    for s in sel.split(','):
        s = s.strip()
        if not s:
            continue
        if re.match(r'^(html|body|:root|:host)\b', s):
            s = re.sub(r'^(html|body|:root|:host)', SCOPE, s)
            out.append(s)
        elif s.startswith(SCOPE):
            out.append(s)
        else:
            out.append(f'{SCOPE} {s}')
    return ', '.join(out)


def scope_css(css):
    css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)
    out, i, n = [], 0, len(css)

    def doc(i, chua_keyframes=False):
        buf = []
        while i < n:
            j, k = css.find('{', i), css.find('}', i)
            if k != -1 and (j == -1 or k < j):
                return ''.join(buf), k + 1
            if j == -1:
                break
            sel = css[i:j].strip()
            if sel.startswith('@'):
                kf = bool(re.match(r'@(-webkit-)?keyframes', sel))
                if re.match(r'@(media|supports|layer|container)', sel) or kf:
                    inner, i = doc(j + 1, kf)
                    buf.append(f'{sel}{{{inner}}}')
                    continue
                # @font-face, @property…: giữ nguyên
                d, p = 1, j + 1
                while p < n and d:
                    d += {'{': 1, '}': -1}.get(css[p], 0)
                    p += 1
                buf.append(css[i:p])
                i = p
                continue
            k = css.find('}', j)
            body = css[j + 1:k]
            buf.append(f'{sel if chua_keyframes else scope_sel(sel)}{{{body}}}')
            i = k + 1
        return ''.join(buf), n

    res, _ = doc(0)
    # Theme đặt html{font-size:10px} → rem của Tailwind (gốc 16px) bị thu nhỏ: đổi rem → px
    res = re.sub(r'(?<![\w.-])(-?\d*\.?\d+)rem', lambda m: f'{float(m.group(1)) * 16:g}px', res)
    return res


def tach_demo(ma, file_demo):
    """Trang demo viết CSS/JS thường (trang chủ): tách <style>, thân <body> (bỏ <script>) và script nội tuyến thành nguồn."""
    h = (SRC / file_demo).read_text(encoding='utf-8')
    (SRC / f'{ma}.css').write_text('\n'.join(re.findall(r'<style[^>]*>(.*?)</style>', h, re.S)), encoding='utf-8')
    than = re.search(r'<body[^>]*>(.*)</body>', h, re.S).group(1)
    (SRC / f'{ma}.body.html').write_text(re.sub(r'<script\b.*?</script>', '', than, flags=re.S), encoding='utf-8')
    (SRC / f'{ma}.js').write_text('\n'.join(re.findall(r'<script(?![^>]*\bsrc=)[^>]*>(.*?)</script>', h, re.S)), encoding='utf-8')


def header_mau():
    """Thanh menu + menu điện thoại của mẫu (trang chủ demo) cho MỌI trang mới (chị Hân 11/12/2026), bỏ thanh văn phòng trên cùng.
    Đặt trong khung .rt-hdr riêng (ngoài .rt-v2) → CSS header không đụng CSS từng trang."""
    b = (SRC / 'home.body.html').read_text(encoding='utf-8')
    hdr = re.search(r'<header class="site-header">.*?</header>', b, re.S).group(0)
    hdr = re.sub(r'\s*<div class="topbar">.*?(?=<div class="container nav-main">)', '\n    ', hdr, count=1, flags=re.S)
    ngan = re.search(r'<div id="mobile-drawer".*?(?=\s*<!-- =+ -->)', b, re.S).group(0)
    html = (hdr + '\n' + ngan).replace('class="container nav-main"', 'class="rt-hdr-wrap nav-main"')
    # Chị Hân 11/12/2026: bỏ mục «Tour đảo 3D» (chưa dựng)
    html = re.sub(r'\s*<a href="/tour-3-dao-3d/"[^>]*>[^<]*</a>', '', html)
    # Menu xổ «Tour trọn gói» / «Combo Phú Quốc»: 3 Ngày 2 Đêm · 4 Ngày 3 Đêm — trỏ về URL danh mục con có sẵn (thanh tìm kiếm chung đọc đường dẫn và lọc sẵn)
    # Menu xổ «Dịch vụ»: Khách sạn & Resort · Vé máy bay · Thuê xe (chị Hân 11/12/2026) — /dich-vu/#… mở đúng mục (unified-search.js)
    MENU_CON = {
        # URL danh mục con có sẵn trên web (giữ nguyên slug để bảo toàn SEO, chị Hân 11/12/2026)
        'package': [(f'/tour-phu-quoc-tron-goi/{k}/', t) for k, t in (('3n2d', '3 Ngày 2 Đêm'), ('4n3d', '4 Ngày 3 Đêm'))],
        'combo': [(f'/combo-du-lich-phu-quoc/{k}/', t) for k, t in (('3n2d', '3 Ngày 2 Đêm'), ('4n3d', '4 Ngày 3 Đêm'))],
        'services': [('/dich-vu/#khach-san', 'Khách sạn & Resort'), ('/dich-vu/#ve-may-bay', 'Vé máy bay'), ('/dich-vu/#thue-xe', 'Thuê xe')],
    }
    # Chị Hân 11/12/2026: bỏ menu xổ Tour trọn gói / Combo (đã có nút viên thuốc Tất cả · 3N2Đ · 4N3Đ trên trang), giữ menu xổ Dịch vụ
    for nav, ten in (('services', 'Dịch vụ'),):
        con = MENU_CON[nav]
        html = re.sub(r'(<a href="[^"]*" data-locale-nav="%s">%s</a>)' % (nav, ten),
                      lambda m: '<div class="rt-menu-xo">' + m.group(1) + '<div class="rt-menu-con">' +
                      ''.join(f'<a href="{u}">{t}</a>' for u, t in con) + '</div></div>', html, count=1)
        # menu điện thoại: mục con thụt vào ngay dưới mục cha
        html = re.sub(r'(<a href="[^"]*" data-locale-nav="%s">(?!%s<)[^<]*</a>)' % (nav, ten),
                      lambda m: m.group(1) + ''.join(f'\n          <a href="{u}" class="rt-nav-con">↳ {t}</a>' for u, t in con), html, count=1)
    # Mục cha trỏ về URL danh mục thật trên web
    html = html.replace('href="/combo-du-lich-phu-quoc/#tour-catalog"', 'href="/tour-phu-quoc-tron-goi/"').replace('href="/combo-du-lich-phu-quoc/#combo-catalog"', 'href="/combo-du-lich-phu-quoc/"')
    html = html.replace('id="mobile-drawer"', 'id="rt-hdr-drawer"').replace('toggleMobileDrawer(', 'rtHdrDrawer(')
    html = html.replace('href="#top" class="brand-logo"', 'href="/" class="brand-logo"')
    # Màn 1024–1399px chỉ hiện 📞 ở nút hotline (chỗ cho VI / VND) → giữ tên nút cho trình đọc màn hình
    html = html.replace('<a href="tel:0886068886" class="btn-hotline">', '<a href="tel:0886068886" class="btn-hotline" aria-label="Gọi hotline 0886 068 886">', 1)
    html = html.replace('href="#sec-review" onclick="rtHdrDrawer(false)"', 'href="/trang-chu/#sec-review"')
    html = html.replace('href="#sec-footer" onclick="rtHdrDrawer(false)"', 'href="/trang-chu/#sec-footer"')
    # Chị Hân 11/12/2026: thêm «Về Rooty Trip» + «Liên hệ» lên thanh menu (trang đang chạy trên web)
    html = html.replace('<a href="/cung-doc/" data-locale-nav="blog">Cùng đọc</a>',
                        '<a href="/cung-doc/" data-locale-nav="blog">Cùng đọc</a>\n        <a href="/ve-rooty-trip/">Về Rooty Trip</a>\n'
                        '        <a href="/lien-he/">Liên hệ</a>', 1)
    html = html.replace('<a href="/cung-doc/" data-locale-nav="blog">📖 Cùng đọc</a>',
                        '<a href="/cung-doc/" data-locale-nav="blog">📖 Cùng đọc</a>\n          <a href="/ve-rooty-trip/">🏡 Về Rooty Trip</a>', 1)
    html = html.replace('<a href="/trang-chu/#sec-footer">📍 Liên hệ &amp; Pháp lý</a>', '<a href="/lien-he/">📍 Liên hệ</a>', 1)
    # Nút «Tư vấn ngay»: trang có khung tư vấn của mẫu (trang chủ) thì mở khung, trang khác gọi hotline
    html = re.sub(r'onclick="openQuickModal\(([^"]*)\)"',
                  lambda m: 'onclick="if (typeof openQuickModal === \'function\') openQuickModal(' + m.group(1) + '); else location.href = \'tel:0886068886\';"', html)
    html = re.sub(r"font-family:\s*'Plus Jakarta Sans'[^;\"]*", "font-family:'Be Vietnam Pro',sans-serif", html)
    c = (SRC / 'home.css').read_text(encoding='utf-8')
    bien = re.search(r':root\s*\{(.*?)\}', c, re.S).group(1)
    phan = c[c.index('2. HEADER CỐ ĐỊNH'): c.index('/* ====', c.index('3. HERO BANNER') - 400)]
    phan = phan[phan.index('*/') + 2:]
    css = ('.rt-hdr {' + bien + '}\n'
           '.rt-hdr, .rt-hdr * { box-sizing: border-box; }\n'
           '.rt-hdr a { text-decoration: none; color: inherit; }\n'
           '.rt-hdr button { font-family: inherit; cursor: pointer; border: none; background: none; }\n'
           '.rt-hdr .rt-hdr-wrap { width: 100%; max-width: 1280px; margin: 0 auto; padding: 0 16px; }\n'
           '@media (min-width: 640px) { .rt-hdr .rt-hdr-wrap { padding: 0 24px; } }\n' + phan +
           '\n.site-header :is(.btn-hotline, .btn-consult) { white-space: nowrap; }\n')
    css = css.replace('Plus Jakarta Sans', 'Be Vietnam Pro')
    css = doi_mau(scope_css(css)).replace(SCOPE + ' .rt-hdr', '.rt-hdr').replace(SCOPE + ' ', '.rt-hdr ').replace('.rt-hdr .rt-hdr', '.rt-hdr')
    css = css.replace('.rt-hdr .rt-hdr-wrap', '.rt-hdr .rt-hdr-wrap')
    js = ("function rtHdrDrawer(mo) { var d = document.getElementById('rt-hdr-drawer'); if (d) d.classList.toggle('open', !!mo); }\n"
          # Thanh phụ của từng trang mẫu (Combo, Chi tiết tour, Dịch vụ) có logo + hotline riêng → ẩn phần trùng với thanh menu chung,
          # giữ các tab / mục của trang; thanh phụ dính ngay dưới thanh menu chung
          "document.addEventListener('DOMContentLoaded', function () {\n"
          "  var chinh = document.querySelector('.rt-hdr .site-header');\n"
          "  document.querySelectorAll('.rt-v2 header').forEach(function (h) {\n"
          "    if (h.classList.contains('site-header') || getComputedStyle(h).display === 'none') return;\n"
          "    var la = [].filter.call(h.querySelectorAll('*'), function (e) { return !e.children.length && /rooty trip/i.test(e.textContent); })[0];\n"
          "    while (la && la !== h && !/^(A|BUTTON)$/.test(la.tagName)) la = la.parentElement;\n"
          "    if (la && la !== h) la.style.display = 'none';\n"
          "    h.querySelectorAll('a[href^=\"tel:\"]').forEach(function (a) { a.style.display = 'none'; });\n"
          "    [].forEach.call(h.querySelectorAll('*'), function (e) { if (!e.children.length && /^Hotline/i.test(e.textContent.trim())) { var o = e.closest('a, button, [class*=\"rounded\"]'); if (o && o !== h) o.style.display = 'none'; } });\n"
          "    if (chinh && getComputedStyle(h).position === 'sticky') h.style.top = chinh.offsetHeight + 'px';\n"
          "  });\n"
          # Khung tìm kiếm của banner (Tour trong ngày, Tour trọn gói, Combo, Vé tham quan) nằm như khung 5 lối tắt ở trang chủ:
          # ra ngoài banner, đè lên mép dưới banner (chị Hân 11/12/2026)
          "  document.querySelectorAll('.rt-banner-1').forEach(function (b) {\n"
          "    var t = b.querySelector('.rt-b1-search');\n"
          "    if (!t) return;\n"
          "    var o = document.createElement('div');\n"
          "    o.className = 'rt-b1-ngoai rt-banner-1';\n"
          "    o.appendChild(t);\n"
          "    b.after(o);\n"
          "  });\n"
          "});\n")
    css += ('\n.rt-banner-1.rt-b1-ngoai { background: none !important; padding: 0 20px !important; margin: -34px auto 0 !important; max-width: 1240px; position: relative; z-index: 15; color: #1e293b !important; }'
            '\n.rt-banner-1.rt-b1-ngoai .rt-b1-search { margin-top: 0; border: 1px solid #e2e8f0; border-radius: 24px; }'
            '\n@media (max-width: 640px) { .rt-banner-1.rt-b1-ngoai { margin-top: -26px !important; padding: 0 12px !important; } }\n')
    # Thanh tìm kiếm dùng chung 3 ô + nút (chị Hân 11/12/2026) — chạy sau khi khung tìm đã ra ngoài banner
    css += '\n' + (SRC / 'unified-search.css').read_text(encoding='utf-8')
    js += (SRC / 'unified-search.js').read_text(encoding='utf-8')
    js += (SRC / 'chu-toi.js').read_text(encoding='utf-8')
    js += (SRC / 'tien-te.js').read_text(encoding='utf-8')  # chọn ngôn ngữ + tiền tệ trên thanh menu
    js += (SRC / 'chon-dep.js').read_text(encoding='utf-8')  # bảng xổ đẹp cho mọi ô chọn
    js += (SRC / 'lich-dep.js').read_text(encoding='utf-8')  # lịch chọn ngày cùng kiểu
    return (f'<style id="rt-hdr-css">\n{css}\n</style>\n<div class="rt-hdr" style="display:contents;font-family:\'Be Vietnam Pro\',system-ui,sans-serif">\n{html}\n</div>\n'
            f'<script>{js}</script>\n')




def lam(ten, ma, duong_dan, tieu_de, them_link, file_shell='shell.html', tour=None):
    css = (SRC / f'{ma}.css').read_text(encoding='utf-8')
    tw = SRC / f'{ma}.tw.css'
    if tw.exists():
        # CSS Tailwind sinh cho mọi lớp có trong thân + JS demo (cả các tab/modal chưa mở lúc chụp) — đặt trước để CSS riêng của demo thắng
        css = tw.read_text(encoding='utf-8') + '\n' + css
    for f in ('Plus Jakarta Sans', 'Cormorant Garamond'):
        css = css.replace(f, 'Be Vietnam Pro')
    css = re.sub(r'Georgia,\s*serif', 'sans-serif', css)
    if ma == 'combo':
        # Banner 2 danh mục (tour trọn gói, combo) theo kiểu banner Tour trong ngày (chị Hân 10/12/2026): lấy nguyên CSS banner của trang đó
        b1 = (SRC / 'ngay.css').read_text(encoding='utf-8')
        b1 = b1[b1.index('/* Banner Tour trong ngày */'): b1.index('/* =====', b1.index('/* Banner Tour trong ngày */'))]
        css += '\n' + b1.replace('var(--brand-primary)', '#1e6b5d').replace('var(--brand-hover)', '#165247')
        # ô tìm của mẫu nằm trong khung trắng: bỏ nền/bóng riêng, kéo rộng hết khung; ô nhập có viền như ô của Tour trong ngày
        css += ('\n.rt-b1-search :is(.rt-b2-bar, .rt-b3-search) { max-width: none; margin: 0; padding: 0; box-shadow: none; background: none; border-radius: 0; }'
                '\n.rt-b1-search .rt-b3-search input { height: 44px; border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 14px; }'
                '\n.rt-b1-search .rt-b3-search button { border-radius: 12px; }')
    css = doi_mau(scope_css(css))
    body = (SRC / f'{ma}.body.html').read_text(encoding='utf-8')
    body = sua_chu(doi_mau(body).replace('font-heading', 'font-sans'))
    body = re.sub(r"font-family:\s*'(?:Plus Jakarta Sans|Cormorant Garamond)'[^;\"]*", "font-family:'Be Vietnam Pro',sans-serif", body)
    js = (SRC / f'{ma}.js').read_text(encoding='utf-8')
    js = re.sub(r'tailwind\.config\s*=', 'window.__tailwindConfig =', js)
    js = sua_chu(doi_mau(js))
    if 'RootyLocale' in js:
        # Demo nạp /assets/locale-settings.js (đổi tiền tệ); bản local chỉ hiển thị VND
        js = ("window.RootyLocale = window.RootyLocale || { currency: 'VND', setCurrency: function () {},\n"
              "  label: function () { return 'VND (₫)'; },\n"
              "  money: function (v) { return Math.round(v).toLocaleString('vi-VN') + '₫'; },\n"
              "  priceText: function (t) { return t; } };\n") + js
    them = SRC / f'{ma}.override.js'
    if them.exists():
        # Phần thay demo bằng dữ liệu thật (khách sạn từ wiki; trang chủ: tour/vé/combo/báo chí từ rootytrip.com)
        ks = (SRC / 'khach-san.json').read_text(encoding='utf-8').replace('</', '<\\/')
        _tc = json.loads((SRC / 'trang-chu.json').read_text(encoding='utf-8'))
        # Đánh giá thêm (nguyên văn, Google Maps) cho khung kéo ngang ở trang chủ (chị Hân 11/12/2026)
        _them = SRC / 'danh-gia-them.json'
        if _them.exists() and _tc.get('google'):
            _ten = {r['name'] for r in _tc['google']['reviews']}
            _tc['google']['reviews'] += [r for r in json.loads(_them.read_text(encoding='utf-8'))['reviews'] if r['name'] not in _ten]
        tc = json.dumps(_tc, ensure_ascii=False).replace('</', '<\\/')
        js += '\n' + them.read_text(encoding='utf-8').replace('/*KS*/[]', ks).replace('/*DATA*/{}', tc)
        if tour:
            # Chi tiết tour trong ngày: dữ liệu riêng của tour (tour-ngay.json, lay_tour_ngay.py)
            js = js.replace('/*TOUR*/{}', json.dumps(tour, ensure_ascii=False).replace('</', '<\\/'))
    shell = (SRC / file_shell).read_text(encoding='utf-8')
    dau = shell.index('<header class="header ')
    dau = shell.index('</header>', dau) + len('</header>')
    cuoi = shell.index('<footer class="RT o3c">')
    # CSS footer web (<style id="rt-footer-css">) nằm ngay trước footer, trong vùng thân bị thay → giữ lại, nếu không footer mất định dạng
    _fcss = re.search(r'<style id="rt-footer-css">.*?</style>', shell[dau:cuoi], re.S)
    if _fcss:
        cuoi = shell.index(_fcss.group(0), dau)
    an = (f'{SCOPE} > div.bg-rooty-ocean:first-child, {SCOPE} > div:first-child.text-xs, {SCOPE} #navbar, {SCOPE} .rt-site-footer,'
          f'{SCOPE} > .fixed.bottom-5.right-5, {SCOPE} > header > div:first-child.bg-brand-green,'
          f'{SCOPE} button[onclick^="openBannerMediaModal"], {SCOPE} .btn-hero-video'
          + f', {SCOPE} .site-header, {SCOPE} #mobile-drawer'
          + f' {{ display: none !important; }}\n'
          # Thanh mục Dịch vụ của demo: không dính đầu trang (header theme đã sticky) → nằm ngay dưới header theme
          f'{SCOPE} > header.sticky {{ position: relative; z-index: 5; }}\n'
          f'{SCOPE} {{ font-family: "Be Vietnam Pro", system-ui, sans-serif; }}\n'
          f'{SCOPE} :is(button, input, select, textarea) {{ font-family: inherit; }}\n' + AN_THEM.get(ma, ''))
    khoi = (f'\n<!-- ===== Trang mới (bản local, demo netlify) ===== -->\n'
            f'<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">\n'
            + them_link +
            f'<style id="rt-v2-css">\n{css}\n{an}</style>\n<div class="rt-v2">\n{body}\n</div>\n'
            f'<script id="rt-v2-js">\n{js}\n</script>\n')
    # Mọi trang dùng thanh menu của mẫu (chị Hân 11/12/2026): bỏ header theme, chèn header + menu điện thoại của mẫu
    dau0 = shell.index('<header class="header ')
    html = shell[:dau0] + HEADER + doi_mau(khoi) + shell[cuoi:]  # doi_mau cả JS ghi đè (màu viết tay)
    html = re.sub(r'<title>.*?</title>', f'<title>{tieu_de} (bản local)</title>', html, count=1, flags=re.S)
    ra = ROOT / ten / 'index.html'
    ra.parent.mkdir(parents=True, exist_ok=True)
    ra.write_text(theme_local(html), encoding='utf-8')
    print(ra.relative_to(ROOT), len(html), 'ký tự · CSS', len(css))


HEADER = doi_mau(header_mau())

# Theme web (header/footer, trang thông tin): CSS tải từ rootytrip.com về _nguon/theme, đổi sang bộ màu mới, đặt tại đúng đường dẫn
# trên bản local (/template/css/…, /wp-content/themes/monatheme/…) để màu đồng nhất với trang mới (chị Hân 11/12/2026)
THEME = ['template/css/style.css', 'template/css/responsive.css', 'template/css/backdoor.css',
         'wp-content/themes/monatheme/css/mona-custom.css', 'wp-content/themes/monatheme/style.css',
         'wp-content/plugins/mona-filter-login/css/style.css']
for _t in THEME:
    _css = (SRC / 'theme' / _t.replace('/', '_')).read_text(encoding='utf-8', errors='ignore')
    _goc = 'https://rootytrip.com/' + _t.rsplit('/', 1)[0] + '/'
    _css = re.sub(r'url\((["\']?)(?!data:|https?:|//)([^)"\']+)\1\)',
                  lambda m: 'url(' + m.group(1) + (('https://rootytrip.com' + m.group(2)) if m.group(2).startswith('/') else urljoin(_goc, m.group(2))) + m.group(1) + ')', _css)
    (ROOT / _t).parent.mkdir(parents=True, exist_ok=True)
    (ROOT / _t).write_text(doi_mau(_css), encoding='utf-8')

# Trang thông tin dựng local (menu chung + màu đồng nhất); link tới các trang này trong mọi trang → đường dẫn local
TRANG_TT = ['ve-rooty-trip', 'lien-he', 'con-nguoi-rooty-trip', 'review-khach-hang', 'hop-tac-truyen-thong', 'tuyen-dung',
            'chinh-sach-thanh-toan-hoan-huy', 'chinh-sach-bao-mat', 'cung-doc']


# Footer web (giữ bố cục cũ, chị Hân 12/12/2026): liên hệ chuẩn (CLAUDE.md) — chỉ hotline/Zalo/WhatsApp 088.606.8886 và cskh@rootytrip.com;
# bỏ số TP.HCM 0933 555 222, CSKH 0339 06 2222, đối tác 0936 828 328, email sales@ và ô mã QR Zalo CSKH cũ
SUA_FOOTER = [
    (r'(<a class="tel" href="tel:0886068886">0886 068 886</a>\s*)<i>Phú Quốc</i>\s*<span class="sep">\|</span>\s*<a class="tel" href="tel:0933555222">0933 555 222</a>\s*<i>TP\.HCM</i>',
     r'\1<i>Hotline · Zalo · WhatsApp</i>'),
    (r'<p>\s*<span class="lb">Trung tâm CSKH[^<]*</span>\s*<br>\s*<a class="tel" href="tel:0339062222">[^<]*</a>\s*<i>[^<]*</i>\s*</p>\s*', ''),
    (r'<p>\s*<span class="lb">Đối tác lữ hành[^<]*</span>\s*<br>\s*<a class="tel" href="tel:0936828328">[^<]*</a>\s*</p>\s*', ''),
    (r'<span class="lb">Email công ty</span>(\s*<br>\s*)<a class="mail" href="mailto:sales@rootytrip\.com">sales@rootytrip\.com</a>',
     r'<span class="lb">Email</span>\1<a class="mail" href="mailto:cskh@rootytrip.com">cskh@rootytrip.com</a></p>'
     # chị Hân 12/12/2026: thay dòng số đối tác cũ bằng link trang Hợp tác truyền thông đang có trên web
     r'<p><span class="lb">Hợp tác – Đối tác lữ hành</span>\1<a class="mail" href="https://rootytrip.com/hop-tac-truyen-thong/">Hợp tác truyền thông &amp; đối tác</a>'),
    (r'<figure>(?:(?!</figure>).)*?footer-qr-cskh-zalo(?:(?!</figure>).)*?</figure>\s*', ''),
]


def sua_footer(html):
    i = html.rfind('<footer')
    if i < 0:
        return html
    j = html.find('</footer>', i)
    f = html[i:j]
    for a, b in SUA_FOOTER:
        f = re.sub(a, b, f, flags=re.S)
    return html[:i] + f + html[j:]


def theme_local(html):
    html = sua_footer(html)
    for _t in THEME:
        html = re.sub(r'(?:https:)?//rootytrip\.com/' + re.escape(_t) + r'(?:\?[^"\']*)?', '/' + _t, html)
    return re.sub(r'(<a\b[^>]*\bhref=")https://rootytrip\.com/(' + '|'.join(TRANG_TT) + r')/"', r'\1/\2/"', html)

lam('tour-doan-phu-quoc', 'doan', '/tour-doan-phu-quoc/', 'Tour Doanh Nghiệp Phú Quốc',
    '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">\n')
lam('dich-vu', 'dichvu', '/dich-vu/', 'Dịch Vụ Du Lịch Rooty Trip Phú Quốc',
    '<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>\n')
tach_demo('home', 'home.demo.html')
lam('trang-chu', 'home', '/', 'Rooty Trip Phú Quốc – Tour, Combo, Vé Tham Quan',
    '<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,600&display=swap" rel="stylesheet">\n', 'shell-home.html')
tach_demo('combo', 'combo-du-lich-phu-quoc.demo.html')
lam('combo-du-lich-phu-quoc', 'combo', '/combo-du-lich-phu-quoc/', 'Tour Trọn Gói & Combo Phú Quốc', '', 'shell-combo-du-lich-phu-quoc.html')
# URL danh mục thật + danh mục con có sẵn trên web (chị Hân 11/12/2026): bản local cùng trang Tour trọn gói & Combo,
# mỗi URL canonical về chính nó, tiêu đề như trang web đang chạy; JS mở đúng danh mục + chọn sẵn thời lượng theo đường dẫn
_cb = (ROOT / 'combo-du-lich-phu-quoc' / 'index.html').read_text(encoding='utf-8')
for _duong, _tieu in (('tour-phu-quoc-tron-goi', 'Tour Phú Quốc Trọn Gói 2026 - Giá Tốt, Lịch Trình Hoàn Hảo!'),
                      ('tour-phu-quoc-tron-goi/3n2d', 'Tour Phú Quốc 3 Ngày 2 Đêm Trọn Gói: Top Bán Chạy 2026'),
                      ('tour-phu-quoc-tron-goi/4n3d', 'Tour Phú Quốc 4 Ngày 3 Đêm Trọn Gói – Đi Đủ Điểm Hot'),
                      ('combo-du-lich-phu-quoc/3n2d', 'Combo Phú Quốc 3 Ngày 2 Đêm: Resort + Vé Vui Chơi 2026'),
                      ('combo-du-lich-phu-quoc/4n3d', 'Combo Phú Quốc 4 Ngày 3 Đêm – Resort + Vé Vui Chơi')):
    _h = _cb.replace('<link rel="canonical" href="https://rootytrip.com/combo-du-lich-phu-quoc/" />',
                     f'<link rel="canonical" href="https://rootytrip.com/{_duong}/" />')
    _h = re.sub(r'<title>.*?</title>', f'<title>{_tieu} (bản local)</title>', _h, count=1, flags=re.S)
    (ROOT / _duong).mkdir(parents=True, exist_ok=True)
    (ROOT / _duong / 'index.html').write_text(_h, encoding='utf-8')
    print(_duong + '/index.html')
tach_demo('chitiet', 'chi-tiet-tour.demo.html')
TOUR_NGAY = json.loads((SRC / 'tour-ngay.json').read_text(encoding='utf-8'))
lam('chi-tiet-tour', 'chitiet', '/san-pham/tour-cano-3-dao-phu-quoc/', 'Tour 3 Đảo Phú Quốc', '', 'sp-tour-3-dao.html',
    TOUR_NGAY['tour-cano-3-dao-phu-quoc'])
for slug, t in TOUR_NGAY.items():
    # 10 trang chi tiết tour trong ngày, vỏ header/footer = trang tour thật đang chạy
    lam(f'san-pham/{slug}', 'chitiet', f'/san-pham/{slug}/', t['name'].split(' – ')[0], '', f'sp/{slug}.html', t)
tach_demo('ngay', 'tour-phu-quoc-trong-ngay.demo.html')
lam('tour-phu-quoc-trong-ngay', 'ngay', '/tour-phu-quoc-trong-ngay/', 'Tour Trong Ngày Phú Quốc', '', 'shell-tour-ngay.html')


def ghep_menu(html, them_dau=''):
    """Trang đã dựng sẵn (HTML đầy đủ có header theme): thay header theme bằng thanh menu chung của mẫu."""
    d = html.index('<header class="header ')
    c = html.index('</header>', d) + len('</header>')
    font = ('<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">\n')
    return theme_local(html[:d] + font + doi_mau(them_dau) + HEADER + html[c:])


# Banner danh mục vé theo khung banner chung (Tour trong ngày / Tour trọn gói / Combo — chị Hân 11/12/2026):
# nhãn + tiêu đề tô vàng + mô tả + 3 ô số liệu bên trái, 3 ảnh ghép bên phải, khung tìm & lọc vé trắng bên dưới
_b1 = (SRC / 'ngay.css').read_text(encoding='utf-8')
_b1 = _b1[_b1.index('/* Banner Tour trong ngày */'): _b1.index('/* =====', _b1.index('/* Banner Tour trong ngày */'))]
VE_BANNER = ('<style id="rt-ve-banner">\n' + _b1.replace('var(--brand-primary)', '#1e6b5d').replace('var(--brand-hover)', '#165247') +
             '\n.rt-banner-1 .rt-crumb { color: rgba(255,255,255,.8); font-size: 13px; margin: 0 0 12px; }'
             '\n.rt-banner-1 .rt-crumb a { color: rgba(255,255,255,.8); } .rt-banner-1 .rt-crumb strong { color: #fff; }'
             '\n.rt-b1-title .rt-to-ngoc, .rt-b1-title .rt-to-vang { color: #f5b942 !important; }'
             '\n.rt-ticket-catalog .rt-b1-search .rt-filter { margin: 0; position: static; border: 0; box-shadow: none; padding: 0; background: none; }'
             '\n</style>\n'
             '<script>\ndocument.addEventListener("DOMContentLoaded", function () {\n'
             '  var cu = document.querySelector(".rt-ticket-catalog .rt-hero");\n'
             '  if (!cu) return;\n'
             '  var h1 = cu.querySelector("h1"), lead = cu.querySelector(".rt-lead"), crumb = cu.querySelector(".rt-crumb");\n'
             '  var anh = [].slice.call(cu.querySelectorAll(".rt-hero-bg"), 0, 3);\n'
             '  var so = document.querySelectorAll(".rt-ticket-catalog .rt-grid > li").length;\n'
             '  // Tiêu đề: tô vàng chữ sau «Vé tham quan» như các banner khác\n'
             '  var t = h1.innerHTML.replace(/^(Vé tham quan)\\s+(.+)$/i, "$1 <span>$2</span>");\n'
             '  var b = document.createElement("div");\n'
             '  b.className = "rt-banner-1";\n'
             '  b.innerHTML = \'<div class="rt-b1-wrap"><div class="rt-b1-grid"><div>\' + (crumb ? crumb.outerHTML : "") +\n'
             '    \'<div class="rt-b1-badge">🎟️ ĐẠI LÝ CHÍNH THỨC SUN GROUP &amp; VINGROUP</div>\' +\n'
             '    \'<h1 class="rt-b1-title">\' + t + \'</h1><p class="rt-b1-desc">\' + lead.innerHTML + \'</p>\' +\n'
             '    \'<div class="rt-b1-stats"><div class="rt-b1-stat"><strong>\' + so + \'</strong><span>Loại vé đang bán</span></div>\' +\n'
             '    \'<div class="rt-b1-stat"><strong>QR</strong><span>Nhận vé qua email</span></div>\' +\n'
             '    \'<div class="rt-b1-stat"><strong>12/2026</strong><span>Giá cập nhật</span></div></div></div>\' +\n'
             '    \'<div class="rt-b1-collage">\' + anh.map(function (im, i) {\n'
             '      return \'<button type="button" class="rt-b1-card\' + (i ? "" : " large") + \'" aria-label="Xem vé"><img src="\' + im.getAttribute("src") + \'" alt="\' + (im.getAttribute("alt") || "") + \'">\' +\n'
             '        \'<span class="rt-b1-hover-cta" aria-hidden="true">Xem vé →</span></button>\';\n'
             '    }).join("") + \'</div></div><div class="rt-b1-search"></div></div>\';\n'
             '  var loc = document.querySelector(".rt-ticket-catalog .rt-filter");\n'
             '  if (loc) b.querySelector(".rt-b1-search").appendChild(loc);\n'
             '  cu.replaceWith(b);\n'
             '  b.querySelectorAll(".rt-b1-card").forEach(function (c) { c.addEventListener("click", function () {\n'
             '    var g = document.querySelector(".rt-ticket-catalog .rt-grid"); if (g) g.scrollIntoView({ behavior: "smooth" }); }); });\n'
             '});\n</script>\n')

# Vé tham quan: bản chụp giao diện vé mới (ve-tham-quan-local/ban-chup/vi, CSS/JS vé trong máy) → /ve-tham-quan/
VE = ROOT.parent / 've-tham-quan-local' / 'ban-chup' / 'vi'
for f in sorted(VE.glob('*.html')):
    ra = ROOT / 've-tham-quan' / f.name
    ra.parent.mkdir(exist_ok=True)
    h = f.read_text(encoding='utf-8').replace('href="../vi/', 'href="')  # bản chụp để trang ở vi/ → cùng thư mục
    ra.write_text(ghep_menu(h, VE_BANNER if f.name == 'index.html' else ''), encoding='utf-8')
    print(ra.relative_to(ROOT))
# Cùng đọc: trang /cung-doc/ đang chạy trên web (giao diện blog mới), lưu ở _nguon/sp/cung-doc.html; link «/…» trỏ về rootytrip.com
cd = (SRC / 'sp' / 'cung-doc.html').read_text(encoding='utf-8')
cd = re.sub(r'((?:href|src|srcset|data-src|data-lazy-src)=")(/(?!/)[^"]*)(")', lambda m: m.group(1) + 'https://rootytrip.com' + m.group(2) + m.group(3), cd)
(ROOT / 'cung-doc').mkdir(exist_ok=True)
# bộ màu 11/12/2026: tiêu đề bài xanh rêu, rê chuột / nhấn vàng (thay cam)
cd = cd.replace('.rtl{--dk:#1e6b5d;--o:#e65c00;', '.rtl{--dk:' + BAC_HA + ';--o:' + VANG + ';')
(ROOT / 'cung-doc' / 'index.html').write_text(ghep_menu(doi_mau(cd)), encoding='utf-8')
print('cung-doc/index.html')

# Trang thông tin (Về Rooty Trip, Liên hệ, Con người, Review khách hàng, Hợp tác, Tuyển dụng, Chính sách hoàn hủy, Bảo mật):
# bản chụp trang đang chạy (_nguon/sp/<slug>.html, lấy 11/12/2026), menu chung của trang mới, màu đồng nhất (chị Hân 11/12/2026)
for _slug in TRANG_TT[:-1]:
    _h = (SRC / 'sp' / f'{_slug}.html').read_text(encoding='utf-8')
    _h = re.sub(r'((?:href|src|srcset|data-src|data-lazy-src)=")(/(?!/)[^"]*)(")', lambda m: m.group(1) + 'https://rootytrip.com' + m.group(2) + m.group(3), _h)
    (ROOT / _slug).mkdir(exist_ok=True)
    # liên hệ chuẩn + gỡ cam kết không nguồn như các trang mới (SUA_CHU)
    (ROOT / _slug / 'index.html').write_text(ghep_menu(sua_chu(doi_mau(_h))), encoding='utf-8')
    print(_slug + '/index.html')

(ROOT / 'index.html').write_text('<!doctype html><meta charset="utf-8"><title>Trang mới — bản local</title>'
                                 '<style>body{font:16px system-ui;margin:32px}a{color:#0d9488}</style>'
                                 '<h1>Trang mới theo demo — bản local</h1><ul>'
                                 '<li><a href="trang-chu/">Trang chủ (/)</a></li>'
                                 '<li><a href="tour-phu-quoc-trong-ngay/">Tour trong ngày (/tour-phu-quoc-trong-ngay/)</a></li>'
                                 '<li><a href="combo-du-lich-phu-quoc/">Tour trọn gói &amp; Combo (/combo-du-lich-phu-quoc/)</a></li>'
                                 '<li>Chi tiết tour trong ngày:<ul>' + ''.join(f'<li><a href="san-pham/{s}/">{t["name"]}</a></li>' for s, t in TOUR_NGAY.items()) + '</ul></li>'
                                 '<li><a href="tour-doan-phu-quoc/">Tour đoàn (/tour-doan-phu-quoc/)</a></li>'
                                 '<li><a href="ve-tham-quan/">Vé tham quan (/ve-tham-quan/ — bản chụp giao diện vé mới)</a></li>'
                                 '<li>Trang thông tin: ' + ' · '.join(f'<a href="{x}/">{x}</a>' for x in TRANG_TT[:-1]) + '</li>'
                                 '<li><a href="cung-doc/">Cùng đọc (/cung-doc/ — trang blog đang chạy)</a></li>'
                                 '<li><a href="dich-vu/">Dịch vụ (/dich-vu/ — trang mới)</a></li></ul>', encoding='utf-8')
