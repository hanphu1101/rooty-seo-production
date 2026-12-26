"""Nội dung mặc định trang tour đoàn = chữ của mẫu https://rootyphuquoc.netlify.app/tour-doan-phu-quoc/ (chị Hân 26/12/2026: «giữ y như mẫu»).
Ảnh Unsplash của mẫu thay bằng ảnh đang dùng trên trang https://rootytrip.com/tour-doan-phu-quoc/ (page 83186).
Ô «ước tính ngân sách» để trống: mẫu dùng số tự đặt, chưa có nguồn giá → ẩn khối cho tới khi nhập bảng ước tính trong CMS.

Chạy: python -X utf8 reports/tour-doan-moi/tao_noi_dung_mau.py <goi-mau.json lấy từ JS của mẫu>
Ra:   reports/tour-doan-moi/noi-dung-mau.json
"""
import json
import sys
from pathlib import Path

D = Path(__file__).resolve().parent
U = 'https://rootytrip.com/wp-content/uploads/'
ANH = {
    'hero': U + '2026/08/tour-phu-quoc-teambuiding-doan-intercontinental-long-beach.jpg',
    'company': U + '2026/08/tour-phu-quoc-cho-doan-gia-dinh.jpg',
    'team': U + '2026/08/tour-phu-quoc-ket-hop-team-building.jpg',
    'gala': U + '2026/08/tiec-khai-mac-dem-gala-rooty-trip.jpg',
    'mice': U + '2020/10/phong-to-chuc-su-kien-hoi-nghi-pullman-phu-quoc.jpg',
    'bai_khem': U + '2026/08/bai-khem-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg',
    'cano': U + '2025/05/cano-tour-gam-ghi-island-phu-quoc.jpg',
    'cap_treo': U + '2026/08/cap-treo-vuot-bien-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg',
    'hon_thom': U + '2024/05/phu-quoc-3-island-hon-thom-tour.jpg',
}
goi_anh = ['bai_khem', 'cano', 'cap_treo', 'mice', 'hon_thom', 'company']

goi = []
for i, p in enumerate(json.loads(Path(sys.argv[1]).read_text(encoding='utf-8'))):
    goi.append({
        'nhom': p['category'], 'badge': p['badge'], 'tieu_de': p['title'], 'thoi_luong': p['duration'], 'quy_mo': p['size'],
        'luu_tru': p['hotel'], 'gia': p['price'], 'anh': ANH[goi_anh[i]], 'diem_nhan': '\n'.join(p['highlights']),
        'ngay': [{'tieu_de': x['day'], 'noi_dung': x['detail']} for x in p['days']],
    })

M = {
    # ① Đầu trang
    'hero_the': '🏆 Chuyên Gia Tour Doanh Nghiệp & MICE Tại Phú Quốc',
    'hero_h1': 'Tour Doanh Nghiệp Phú Quốc Trọn Gói –',
    'hero_h1_nhan': 'Company Trip, Team Building & MICE',
    'hero_mo_ta': 'Thiết kế may đo 100% theo văn hóa và ngân sách doanh nghiệp. Trực tiếp vận hành tại bản địa Phú Quốc với đội ngũ điều hành, <strong>Media Flycam & HDV chuyên nghiệp</strong>, giúp HR/Admin <strong>chủ động chi phí</strong> không qua trung gian.',
    'hero_chip': '🏖️ Company Trip\n🏃 Team Building Bãi Biển\n🥂 Gala Dinner\n🎤 MICE & Hội Nghị\n🛥️ Private Cano Đảo\n🎖️ Incentive Travel',
    'hero_nut': 'Nhận Đề Xuất & Báo Giá',
    'hero_nut_zalo': 'Chat Zalo Chuyên Viên Đoàn',
    'hero_tick': 'Khảo sát & lên kịch bản miễn phí\nXuất hóa đơn VAT\nĐoàn từ 20 khách',
    'hero_anh': ANH['hero'],
    'hero_anh_alt': 'Tour Doanh Nghiệp & Team Building Resort Phú Quốc',
    'hero_anh_nhan': 'Đảo Ngọc Phú Quốc • Trực Tiếp Vận Hành',
    'hero_anh_chu': 'Từ Bãi Khem, Sunset Town đến quần đảo An Thới – Trọn vẹn từng khoảnh khắc gắn kết',
    'hero_anh_muc': 'fa-ship | Đội tàu Cano riêng\nfa-hotel | Đối tác Resort 4-5★\nfa-video | Ekip Flycam 4K',
    'hero_noi': 'fa-map-location-dot | 100% Vận Hành Bản Địa | Trụ sở và đội điều hành ngay tại Phú Quốc\nfa-drone | Media & Flycam theo đoàn | Trả ảnh nhanh trong ngày & dựng video recap đoàn',
    # ② 4 trụ cột
    'tc_the': 'Giải Pháp Toàn Diện Cho Doanh Nghiệp',
    'tc_h2': '4 Trụ Cột Dịch Vụ MICE & Corporate Tại Phú Quốc',
    'tc_mo_ta': 'Từ những chuyến du lịch nghỉ dưỡng gắn kết nội bộ đến các sự kiện hội nghị quy mô hàng trăm khách, Rooty Trip trực tiếp điều phối trọn gói từng điểm chạm.',
    'tc': [
        {'anh': ANH['company'], 'nhan': '01 • Company Trip', 'tieu_de': 'Company Trip Phú Quốc', 'mo_ta': 'Du lịch công ty kết hợp nghỉ dưỡng Resort 4-5★, tour cano 3 đảo VIP, check-in Sunset Town, Cầu Hôn và khám phá ẩm thực bản địa đặc sắc.', 'nhan_duoi': 'Nghỉ dưỡng & Khám phá', 'dich_vu': 'Tour Cano Đảo'},
        {'anh': ANH['team'], 'nhan': '02 • Team Building', 'tieu_de': 'Team Building Bãi Biển & Đảo', 'mo_ta': 'Kịch bản độc bản tại Bãi Khem, Bãi Sao hoặc đảo riêng (Hòn Móng Tay / Mây Rút), âm thanh công suất lớn, đạo cụ khổng lồ và MC hoạt náo chuyên nghiệp.', 'nhan_duoi': 'Kịch bản may đo 100%', 'dich_vu': 'Team Building'},
        {'anh': ANH['gala'], 'nhan': '03 • Gala Dinner', 'tieu_de': 'Gala Dinner & Sự Kiện Kỷ Niệm', 'mo_ta': 'Sân khấu hoành tráng, màn hình LED, kịch bản vinh danh cảm xúc, tiệc hải sản Phú Quốc đặc sắc cùng ekip chụp hình & dựng video recap chuyên nghiệp.', 'nhan_duoi': 'Sân khấu & Tiệc hải sản', 'dich_vu': 'Gala Dinner'},
        {'anh': ANH['mice'], 'nhan': '04 • MICE & Incentive', 'tieu_de': 'MICE, Hội Nghị & Incentive Travel', 'mo_ta': 'Tổ chức hội nghị khách hàng, Kick-off tại trung tâm hội nghị Vinpearl, Wyndham Grand, Premier Village, InterContinental Phú Quốc.', 'nhan_duoi': 'Ballroom 5★ Quốc tế', 'dich_vu': 'Hội nghị MICE'},
    ],
    # ③ Gói tour
    'goi_the': 'Chương Trình Thiết Kế Riêng',
    'goi_h2': 'Các Gói Tour Doanh Nghiệp Phú Quốc Tiêu Biểu',
    'goi_mo_ta': 'Lịch trình có thể tùy chỉnh 100% theo giờ bay và ngân sách thực tế của công ty. Bấm <strong>"Xem Lịch Trình Mẫu"</strong> để xem chi tiết từng ngày.',
    'goi_loc': 'all | Tất cả\n3n2d | 3 Ngày 2 Đêm\n4n3d | 4 Ngày 3 Đêm\nmice | MICE & VIP 5★',
    'goi_luu_y': '<strong>Lưu ý:</strong> Đây là lịch trình mẫu; giá báo theo số khách, ngày đi và khách sạn đoàn chọn.',
    'goi': goi,
    # ④ Vì sao chọn
    'vs_the': 'Vì Sao Chọn Rooty Trip',
    'vs_h2': 'Tại Sao Chọn Rooty Trip Cho Chuyến Đi Doanh Nghiệp Tại Phú Quốc?',
    'vs_mo_ta': 'Sự khác biệt giữa một đơn vị bán tour từ xa và một <strong>chuyên gia bản địa có trụ sở trực tiếp tại Đảo Ngọc</strong>.',
    'vs': [
        {'icon': 'fa-hand-holding-dollar', 'mau': 'teal', 'nhan': 'Đội ngũ tại đảo', 'tieu_de': 'Trụ Sở Và Đội Điều Hành Tại Phú Quốc', 'mo_ta': 'Không qua đại lý trung gian hay thầu phụ. Rooty Trip làm việc trực tiếp với hệ thống Resort 3-5★, nhà hàng hải sản, đội tàu cano và nhà xe du lịch tại đảo, mang lại mức giá hợp đồng tốt nhất cho doanh nghiệp.'},
        {'icon': 'fa-wand-magic-sparkles', 'mau': 'amber', 'nhan': 'May đo theo văn hóa doanh nghiệp', 'tieu_de': '100% Thiết Kế Độc Bản (Bespoke)', 'mo_ta': 'Nói không với kịch bản rập khuôn. Chúng tôi thiết kế riêng concept chủ đề, backdrop, standee, nón/áo đồng phục và luật chơi Team Building – Gala lồng ghép thông điệp cốt lõi của công ty bạn.'},
        {'icon': 'fa-video', 'mau': 'tealDark', 'nhan': 'Đặc quyền miễn phí cho đoàn', 'tieu_de': 'Đội Ngũ Media & Flycam "In-House"', 'mo_ta': 'Khác biệt lớn nhất của Rooty Trip: ekip phó nháy & quay phim chuyên nghiệp theo sát đoàn suốt hành trình, trả ảnh đẹp ngay trong ngày để nhân sự đăng mạng xã hội và dựng video recap 4K cực chất.'},
        {'icon': 'fa-shield-halved', 'mau': 'tealDark', 'nhan': 'An tâm tuyệt đối cho HR/Admin', 'tieu_de': 'Vận Hành Chuẩn Xác – Xử Lý Sự Cố Tại Chỗ', 'mo_ta': 'Đội ngũ điều hành trực tiếp có mặt tại hiện trường từ lúc đón sân bay Phú Quốc đến khi tiễn đoàn. Luôn có sẵn phương án B dự phòng thời tiết biển đảo và xuất hóa đơn đỏ VAT đầy đủ 100% hạng mục.'},
    ],
    # ⑤ So sánh
    'ss_the': 'Góc Nhìn Dành Cho HR / Admin',
    'ss_h2': 'HR/Admin Tự Lên Kế Hoạch | Đồng Hành Cùng Rooty Trip',
    'ss_mo_ta': 'Giải phóng bộ phận Nhân sự – Hành chính khỏi hàng chục đầu việc rời rạc khi tổ chức sự kiện ở đảo xa.',
    'ss_trai_tieu_de': 'HR/Admin Tự Lên Kế Hoạch Từ Xa',
    'ss_trai_phu': 'Nhiều rủi ro phát sinh & quá tải vận hành',
    'ss_trai': 'Đau đầu tìm đối tác từ xa: Phải tự liên hệ lẻ từng bên khách sạn, nhà xe, tàu cano, nhà hàng tại Phú Quốc, tốn hàng tuần so sánh báo giá.\nDễ bị kê giá hoặc dịch vụ không đồng bộ: Đặt lẻ số lượng ít không có chiết khấu đoàn, dễ lệch giờ đón tiễn giữa các khâu.\nBị động trước thời tiết biển đảo: Nếu gặp mưa bất chợt hoặc biển động, không có sẵn sân khấu trong nhà hay kịch bản thay thế kịp thời.\nTự lo âm thanh, MC, in ấn backdrop: Khó kiểm soát chất lượng thiết bị sự kiện ngoài đảo và chi phí vận chuyển vật phẩm cồng kềnh.\nThiếu ekip quay chụp chuyên nghiệp: HR vừa phải chạy sự kiện vừa tự chụp ảnh bằng điện thoại, thiếu tư liệu truyền thông nội bộ.\nRối rắm chứng từ & hóa đơn lẻ tẻ: Nhiều hóa đơn nhỏ lẻ từ các hộ kinh doanh khác nhau gây khó khăn khi quyết toán thuế.',
    'ss_phai_nhan': 'Khuyên Dùng',
    'ss_phai_tieu_de': 'Đồng Hành Cùng Rooty Trip MICE',
    'ss_phai_phu': '1 đầu mối bản địa – Trọn gói A-Z chuẩn chỉnh',
    'ss_phai': '1 đầu mối tại Phú Quốc: Trình bày 1 lần, nhận ngay 2-3 phương án kịch bản & bảng dự toán chi tiết chỉ trong 2 giờ.\nĐặt trực tiếp tại đảo: Rooty đặt phòng, xe, cano, nhà hàng tại Phú Quốc và báo giá trọn gói cho đoàn.\nLuôn có phương án B dự phòng thời tiết: Chủ động giữ sẵn không gian Ballroom / sảnh tiệc trong nhà tại Resort để chuyển đổi mượt mà.\nTrọn gói sản xuất sự kiện tại chỗ: Thiết kế & thi công backdrop, âm thanh ánh sáng, LED, đạo cụ Team Building ngay tại Phú Quốc.\nMedia & Flycam theo đoàn (tuỳ chọn): Chụp ảnh, quay flycam và dựng video recap cho đoàn.\n1 Hợp đồng – 1 Hóa đơn VAT minh bạch: Xuất hóa đơn đỏ đầy đủ 100% hạng mục rõ ràng, hỗ trợ thủ tục thanh toán doanh nghiệp nhanh gọn.',
    'ss_nut': 'Nhận Phương Án Cho Doanh Nghiệp Ngay',
    # ⑥ Checklist
    'cl_the': 'Checklist A-Z Không Phát Sinh',
    'cl_h2': '8 Hạng Mục Hỗ Trợ Trọn Gói Cho HR / Admin',
    'cl_mo_ta': 'Mọi chi tiết nhỏ nhất trong hành trình đều được đội ngũ Rooty Trip chuẩn bị sẵn sàng trước khi đoàn đặt chân xuống sân bay Phú Quốc.',
    'cl': [
        {'icon': 'fa-plane-arrival', 'tieu_de': '1. Vé Máy Bay & Đón Tiễn', 'mo_ta': 'Săn vé đoàn giá tốt (Vietnam Airlines, Vietjet, Bamboo) & xe đời mới đón tiễn sân bay Phú Quốc đúng giờ.'},
        {'icon': 'fa-hotel', 'tieu_de': '2. Khảo Sát & Đặt Resort 3-5★', 'mo_ta': 'Đề xuất quỹ phòng phù hợp ngân sách (Sunset Town, Bãi Khem, Dương Đông, Bắc Đảo), hỗ trợ check-in nhanh cho đoàn.'},
        {'icon': 'fa-palette', 'tieu_de': '3. Thiết Kế Concept & POSM', 'mo_ta': 'Thiết kế miễn phí Key Visual, Backdrop sân khấu, Standee, Banner xe, Hashtag cầm tay mang nhận diện thương hiệu.'},
        {'icon': 'fa-people-group', 'tieu_de': '4. Team Building & Âm Thanh', 'mo_ta': 'Cung cấp bãi biển/đảo tổ chức, đạo cụ game hơi khổng lồ, âm thanh công suất lớn và đội ngũ hoạt náo viên chuyên nghiệp.'},
        {'icon': 'fa-champagne-glasses', 'tieu_de': '5. Gala Dinner & Nhân Sự Sự Kiện', 'mo_ta': 'Sân khấu, màn hình LED, MC sự kiện, Ca sĩ, Vũ đoàn, Band nhạc acoustic và kịch bản chương trình vinh danh ấn tượng.'},
        {'icon': 'fa-utensils', 'tieu_de': '6. Ẩm Thực Hải Sản Bản Địa', 'mo_ta': 'Tuyển chọn nhà hàng hải sản tươi ngon chuẩn vị Phú Quốc, thiết kế thực đơn riêng cho nhân sự ăn chay hoặc dị ứng thực phẩm.'},
        {'icon': 'fa-gift', 'tieu_de': '7. Quà Tặng & Vật Phẩm Đoàn', 'mo_ta': 'Sản xuất áo đồng phục, nón tai bèo, túi chống nước đi biển, nước uống suối lạnh & quà đặc sản Phú Quốc mang về.'},
        {'icon': 'fa-camera', 'tieu_de': '8. Media, Flycam & Video Recap', 'mo_ta': 'Nhiếp ảnh gia & quay phim Flycam theo sát mọi hoạt động, bàn giao kho ảnh HD và video highlight chuyên nghiệp.'},
    ],
    # ⑦ Báo giá + form
    'bg_the': 'Phản hồi trong 2 giờ làm việc',
    'bg_h2': 'Nhận Đề Xuất Lịch Trình & Báo Giá Đoàn Phú Quốc',
    'bg_mo_ta': 'Chỉ cần chọn nhanh nhu cầu bên cạnh, Chuyên viên MICE tại trụ sở Phú Quốc của Rooty Trip sẽ thiết kế <strong>2 phương án kịch bản + dự toán chi tiết</strong> gửi đến bạn.',
    'bg_uoc_tieu_de': 'Ước tính ngân sách tham khảo',
    'bg_uoc_nhan': 'Giá gốc Phú Quốc',
    'bg_uoc': '',
    'bg_hotline_nhan': 'Hotline Trưởng Phòng MICE',
    'bg_hotline': '0886 068 886',
    'bg_zalo': 'https://zalo.me/0886068886',
    'bg_dia_chi_nhan': 'Trụ sở điều hành trực tiếp',
    'bg_dia_chi': '191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang',
    'f_tieu_de': 'Thiết Kế Nhanh Đề Xuất Đoàn',
    'f_quy_mo': 'Dưới 30 khách | Dưới 30 khách (Đoàn nhỏ / Ban lãnh đạo)\n30 - 80 khách | 30 – 80 khách (Quy mô tiêu chuẩn) | chọn\n80 - 200 khách | 80 – 200 khách (Quy mô lớn)\nTrên 200 khách | Trên 200 khách (Sự kiện đại đoàn)',
    'f_thoi_gian': '2N1Đ\n3N2Đ | chọn\n4N3Đ',
    'f_luu_tru': '3★ Tiết kiệm | Khách sạn 3★\n4★ Tiêu chuẩn | Resort / KS 4★ | chọn\n5★ Cao cấp | Resort 5★ VIP',
    'f_hang_muc': 'Team Building | chọn\nGala Dinner | chọn\nTour Cano Đảo | chọn\nHội nghị MICE\nVé máy bay đoàn\nVinWonders/Safari',
    'f_nut': 'Gửi Yêu Cầu – Nhận Báo Giá & Kịch Bản',
    'f_bao_mat': 'Bảo mật 100% thông tin doanh nghiệp. Tư vấn hoàn toàn miễn phí.',
    'f_xong_tieu_de': 'Gửi Yêu Cầu Báo Giá Thành Công!',
    'f_xong': 'Cảm ơn {ten} ({cong_ty}). Chuyên viên MICE tại trụ sở Phú Quốc của Rooty Trip đã nhận được thông tin và sẽ gửi 2 phương án kịch bản + báo giá chi tiết qua Zalo/SĐT {sdt} trong vòng 2 giờ.',
    'f_xong_uu_dai': 'Miễn phí thiết kế Backdrop & Ekip Media Flycam đoàn',
    'zalo_tieu_de': 'Kết Nối Zalo Phòng Đoàn Rooty Trip',
    'zalo_mo_ta': 'Chuyên viên phụ trách MICE & Corporate tại Phú Quốc đang trực tuyến sẵn sàng gửi kịch bản mẫu và báo giá nhanh qua Zalo.',
    'zalo_dong': 'Zalo Official / Hotline: 0886 068 886 (Rooty Trip MICE)\nThời gian phản hồi: Dưới 5 phút trong giờ hành chính\nHỗ trợ: Gửi Hồ sơ năng lực, Bảng giá Resort & Kịch bản Team Building mẫu',
    'cf7': '83196',
}
out = D / 'noi-dung-mau.json'
out.write_text(json.dumps(M, ensure_ascii=False, indent=1), encoding='utf-8', newline='\n')
print(out.name, len(goi), 'gói')
