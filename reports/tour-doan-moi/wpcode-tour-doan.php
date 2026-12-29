/* ===================================================================================================
 * Rooty · Trang «Tour đoàn Phú Quốc» giao diện mới (chị Hân 26/12/2026) — snippet riêng, không dùng chung snippet tour / vé.
 * - Thiết kế: https://rootyphuquoc.netlify.app/tour-doan-phu-quoc/ (bố cục + CSS «rt-v2» của mẫu giữ nguyên).
 * - URL / title / canonical / schema của page 83186 giữ nguyên (Rank Math). H1 theo mẫu — chị duyệt 26/12/2026.
 * - Mọi chữ, ảnh, gói tour, lịch trình mẫu sửa ở trang sửa page «Tour Đoàn Phú Quốc» (khung «Rooty · Trang tour đoàn»).
 * - Form gửi qua Contact Form 7 #83196 (form đang dùng ở trang cũ): cùng người nhận email, cùng Turnstile chống spam.
 * - Bật cho khách: ô «Bật giao diện mới cho khách». Chưa bật: xem thử ?giao_dien=moi (noindex). ?giao_dien=cu: trang cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_DOAN_TRANG' ) ) {
	define( 'ROOTY_DOAN_TRANG', 83186 );
}

/** Nội dung mặc định = chữ của mẫu (reports/tour-doan-moi/noi-dung-mau.json). Ô CMS trống thì dùng mặc định. */
function rooty_doan_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDOAN'
{
 "hero_the": "🏆 Chuyên Gia Tour Doanh Nghiệp & MICE Tại Phú Quốc",
 "hero_h1": "Tour Doanh Nghiệp Phú Quốc Trọn Gói –",
 "hero_h1_nhan": "Company Trip, Team Building & MICE",
 "hero_mo_ta": "Thiết kế may đo 100% theo văn hóa và ngân sách doanh nghiệp. Trực tiếp vận hành tại bản địa Phú Quốc với đội ngũ điều hành, <strong>Media Flycam & HDV chuyên nghiệp</strong>, giúp HR/Admin <strong>chủ động chi phí</strong> không qua trung gian.",
 "hero_chip": "🏖️ Company Trip\n🏃 Team Building Bãi Biển\n🥂 Gala Dinner\n🎤 MICE & Hội Nghị\n🛥️ Private Cano Đảo\n🎖️ Incentive Travel",
 "hero_nut": "Nhận Đề Xuất & Báo Giá",
 "hero_nut_zalo": "Chat Zalo Chuyên Viên Đoàn",
 "hero_tick": "Khảo sát & lên kịch bản miễn phí\nXuất hóa đơn VAT\nĐoàn từ 20 khách",
 "hero_anh": "https://rootytrip.com/wp-content/uploads/2026/08/tour-phu-quoc-teambuiding-doan-intercontinental-long-beach.jpg",
 "hero_anh_alt": "Tour Doanh Nghiệp & Team Building Resort Phú Quốc",
 "hero_anh_nhan": "Đảo Ngọc Phú Quốc • Trực Tiếp Vận Hành",
 "hero_anh_chu": "Từ Bãi Khem, Sunset Town đến quần đảo An Thới – Trọn vẹn từng khoảnh khắc gắn kết",
 "hero_anh_muc": "fa-ship | Đội tàu Cano riêng\nfa-hotel | Đối tác Resort 4-5★\nfa-video | Ekip Flycam 4K",
 "hero_noi": "fa-map-location-dot | 100% Vận Hành Bản Địa | Trụ sở và đội điều hành ngay tại Phú Quốc\nfa-drone | Media & Flycam theo đoàn | Trả ảnh nhanh trong ngày & dựng video recap đoàn",
 "tc_the": "Giải Pháp Toàn Diện Cho Doanh Nghiệp",
 "tc_h2": "4 Trụ Cột Dịch Vụ MICE & Corporate Tại Phú Quốc",
 "tc_mo_ta": "Từ những chuyến du lịch nghỉ dưỡng gắn kết nội bộ đến các sự kiện hội nghị quy mô hàng trăm khách, Rooty Trip trực tiếp điều phối trọn gói từng điểm chạm.",
 "tc": [
  {
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/tour-phu-quoc-cho-doan-gia-dinh.jpg",
   "nhan": "01 • Company Trip",
   "tieu_de": "Company Trip Phú Quốc",
   "mo_ta": "Du lịch công ty kết hợp nghỉ dưỡng Resort 4-5★, tour cano 3 đảo VIP, check-in Sunset Town, Cầu Hôn và khám phá ẩm thực bản địa đặc sắc.",
   "nhan_duoi": "Nghỉ dưỡng & Khám phá",
   "dich_vu": "Tour Cano Đảo"
  },
  {
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/tour-phu-quoc-ket-hop-team-building.jpg",
   "nhan": "02 • Team Building",
   "tieu_de": "Team Building Bãi Biển & Đảo",
   "mo_ta": "Kịch bản độc bản tại Bãi Khem, Bãi Sao hoặc đảo riêng (Hòn Móng Tay / Mây Rút), âm thanh công suất lớn, đạo cụ khổng lồ và MC hoạt náo chuyên nghiệp.",
   "nhan_duoi": "Kịch bản may đo 100%",
   "dich_vu": "Team Building"
  },
  {
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/tiec-khai-mac-dem-gala-rooty-trip.jpg",
   "nhan": "03 • Gala Dinner",
   "tieu_de": "Gala Dinner & Sự Kiện Kỷ Niệm",
   "mo_ta": "Sân khấu hoành tráng, màn hình LED, kịch bản vinh danh cảm xúc, tiệc hải sản Phú Quốc đặc sắc cùng ekip chụp hình & dựng video recap chuyên nghiệp.",
   "nhan_duoi": "Sân khấu & Tiệc hải sản",
   "dich_vu": "Gala Dinner"
  },
  {
   "anh": "https://rootytrip.com/wp-content/uploads/2020/10/phong-to-chuc-su-kien-hoi-nghi-pullman-phu-quoc.jpg",
   "nhan": "04 • MICE & Incentive",
   "tieu_de": "MICE, Hội Nghị & Incentive Travel",
   "mo_ta": "Tổ chức hội nghị khách hàng, Kick-off tại trung tâm hội nghị Vinpearl, Wyndham Grand, Premier Village, InterContinental Phú Quốc.",
   "nhan_duoi": "Ballroom 5★ Quốc tế",
   "dich_vu": "Hội nghị MICE"
  }
 ],
 "goi_the": "Chương Trình Thiết Kế Riêng",
 "goi_h2": "Các Gói Tour Doanh Nghiệp Phú Quốc Tiêu Biểu",
 "goi_mo_ta": "Lịch trình có thể tùy chỉnh 100% theo giờ bay và ngân sách thực tế của công ty. Bấm <strong>\"Xem Lịch Trình Mẫu\"</strong> để xem chi tiết từng ngày.",
 "goi_loc": "all | Tất cả\n3n2d | 3 Ngày 2 Đêm\n4n3d | 4 Ngày 3 Đêm\nmice | MICE & VIP 5★",
 "goi_luu_y": "<strong>Lưu ý:</strong> Đây là lịch trình mẫu; giá báo theo số khách, ngày đi và khách sạn đoàn chọn.",
 "goi": [
  {
   "nhom": "3n2d",
   "badge": "Best Seller • 3N2Đ",
   "tieu_de": "Tour Đoàn Phú Quốc 3N2Đ: Bùng Nổ Team Building Bãi Khem & Gala Dinner Đêm Sao",
   "thoi_luong": "3 Ngày 2 Đêm",
   "quy_mo": "30 – 500 khách",
   "luu_tru": "Resort 4★ Bãi Trường / Dương Đông",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/bai-khem-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg",
   "diem_nhan": "Team Building bãi biển Bãi Khem\nGala Dinner sân khấu & LED\nCano 3 đảo Hòn Móng Tay – Mây Rút\nMedia & Flycam (tuỳ chọn)",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón Sân Bay Phú Quốc – Check-in Sunset Town – Cầu Hôn",
     "noi_dung": "Xe đời mới & HDV Rooty Trip đón đoàn tại sân bay Phú Quốc. Dùng bữa trưa đặc sản gỏi cá trích, nhận phòng Resort 4★. Chiều tham quan Thị trấn Hoàng Hôn (Sunset Town), check-in Cầu Hôn (Kiss Bridge) và thưởng thức show diễn nghệ thuật."
    },
    {
     "tieu_de": "Ngày 2: Cano Riêng 3 Đảo – Team Building Bãi Khem – Gala Dinner Bùng Nổ",
     "noi_dung": "Sáng lên cano riêng khám phá Hòn Móng Tay, Hòn Gầm Ghì (lặn ngắm san hô), dùng bữa trưa hải sản trên đảo. Chiều tập trung tại Bãi Khem tham gia chương trình Team Building độc bản. Tối bùng nổ cảm xúc với Gala Dinner vinh danh & bốc thăm trúng thưởng."
    },
    {
     "tieu_de": "Ngày 3: Tham Quan Cơ Sở Đặc Sản – Tiễn Sân Bay Phú Quốc",
     "noi_dung": "Dùng buffet sáng tại Resort, tự do tắm biển/hồ bơi. Đoàn tham quan Vườn tiêu, Nhà thùng nước mắm truyền thống, mua sắm đặc sản làm quà. Xe tiễn đoàn ra sân bay Phú Quốc, bàn giao kho ảnh & video recap."
    }
   ]
  },
  {
   "nhom": "3n2d",
   "badge": "VIP Experience • 3N2Đ",
   "tieu_de": "Tour Đoàn Phú Quốc 3N2Đ VIP: Private Cano 3 Đảo & Tiệc Hoàng Hôn Địa Trung Hải",
   "thoi_luong": "3 Ngày 2 Đêm",
   "quy_mo": "30 – 250 khách",
   "luu_tru": "Khách sạn 4-5★ Sunset Town",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2025/05/cano-tour-gam-ghi-island-phu-quoc.jpg",
   "diem_nhan": "Lưu trú tại trung tâm Sunset Town\nPrivate Cano VIP + SUP & Flycam\nGala Dinner view biển ngắm pháo hoa\nCáp treo vượt biển Hòn Thơm",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón Đoàn – Trải Nghiệm Cáp Treo Hòn Thơm – Sunset Town",
     "noi_dung": "Đón sân bay Phú Quốc, dùng bữa trưa hải sản. Chiều trải nghiệm tuyến cáp treo 3 dây vượt biển dài nhất thế giới sang Hòn Thơm, vui chơi tại công viên nước Aquatopia. Nhận phòng khách sạn boutique tại Sunset Town."
    },
    {
     "tieu_de": "Ngày 2: Private Cano Khám Phá Đảo Ngọc – Team Building – Gala Pháo Hoa",
     "noi_dung": "Hành trình cano riêng khám phá quần đảo An Thới, chụp ảnh ván SUP & Flycam miễn phí từng thành viên. Chiều Team Building gắn kết trên bãi biển. Tối Gala Dinner tại nhà hàng ven biển kết hợp ngắm pháo hoa Kiss of the Sea."
    },
    {
     "tieu_de": "Ngày 3: Dinh Cậu – Chùa Hộ Quốc – Tiễn Đoàn",
     "noi_dung": "Buffet sáng, tham quan Chùa Hộ Quốc tựa sơn hướng thủy tuyệt đẹp. Dùng bữa trưa, mua sắm ngọc trai & đặc sản Phú Quốc trước khi ra sân bay."
    }
   ]
  },
  {
   "nhom": "4n3d",
   "badge": "Gia Đình & Nhân Viên • 4N3Đ",
   "tieu_de": "Tour Đoàn Phú Quốc 4N3Đ Trọn Gói: Nam Đảo – Hòn Thơm – VinWonders & Safari",
   "thoi_luong": "4 Ngày 3 Đêm",
   "quy_mo": "40 – 500 khách",
   "luu_tru": "Resort 4★ (2 đêm Nam/Trung tâm + 1 đêm Bắc Đảo)",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/cap-treo-vuot-bien-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg",
   "diem_nhan": "Tối ưu cho đoàn có gia đình & trẻ nhỏ\nTrọn gói VinWonders & Vinpearl Safari\nKhám phá Grand World không ngủ\nTeam Building + Gala Dinner hoành tráng",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón Sân Bay – Dinh Cậu – Grand World Thành Phố Không Ngủ",
     "noi_dung": "Đón đoàn tại sân bay Phú Quốc, nhận phòng khu vực Bắc Đảo. Chiều dạo chơi Grand World, đi thuyền trên sông Venice, xem show Tinh Hoa Việt Nam."
    },
    {
     "tieu_de": "Ngày 2: Vinpearl Safari – Công Viên Chủ Đề VinWonders",
     "noi_dung": "Sáng tham quan vườn thú bán hoang dã Vinpearl Safari. Chiều thỏa sức chinh phục hơn 100 trò chơi tại VinWonders và thủy cung Cung Điện Hải Vương."
    },
    {
     "tieu_de": "Ngày 3: Nam Đảo Cano 3 Đảo – Team Building – Gala Dinner",
     "noi_dung": "Di chuyển về Nam Đảo, trải nghiệm tour cano 3 đảo VIP. Chiều tham gia Team Building bãi biển và đêm tiệc Gala Dinner ấm cúng gắn kết đại gia đình công ty."
    },
    {
     "tieu_de": "Ngày 4: Thư Giãn Resort – Mua Sắm Đặc Sản – Tiễn Sân Bay",
     "noi_dung": "Tự do nghỉ dưỡng tại Resort, thưởng thức đặc sản bún quậy Kiến Xây, mua sắm quà lưu niệm và tiễn sân bay Phú Quốc."
    }
   ]
  },
  {
   "nhom": "mice",
   "badge": "MICE & Hội Nghị • 3N2Đ",
   "tieu_de": "Gói MICE & Hội Nghị 3N2Đ Tại Vinpearl / Wyndham Grand Phú Quốc",
   "thoi_luong": "3 Ngày 2 Đêm",
   "quy_mo": "80+ khách",
   "luu_tru": "Resort 5★ Vinpearl / Wyndham Grand",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2020/10/phong-to-chuc-su-kien-hoi-nghi-pullman-phu-quoc.jpg",
   "diem_nhan": "Ballroom hội nghị 5★ chuẩn quốc tế\nTea-break 2 buổi + Hệ thống LED/Audio\nGala Dinner vinh danh đối tác\nHỗ trợ truyền thông & quay phim sự kiện",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón Tiếp VIP Sân Bay – Check-in Resort 5★ – Tiệc Chào Mừng",
     "noi_dung": "Đón đoàn bằng đội xe đồng bộ, làm thủ tục check-in ưu tiên tại Resort 5★. Chiều chạy thử chương trình (Rehearsal) tại Ballroom. Tối tiệc chào mừng thân mật."
    },
    {
     "tieu_de": "Ngày 2: Hội Nghị Khách Hàng / Kick-Off – Gala Dinner Đẳng Cấp",
     "noi_dung": "Cả ngày tổ chức Hội nghị tại Ballroom tiêu chuẩn quốc tế (bao gồm 2 tiệc trà Tea-break, màn hình LED, âm thanh hội nghị). Tối Gala Dinner sang trọng tôn vinh đối tác & nhân sự xuất sắc."
    },
    {
     "tieu_de": "Ngày 3: Tham Quan Bắc Đảo / Safari – Tiễn Đoàn",
     "noi_dung": "Buffet sáng tại Resort, tự do trải nghiệm tiện ích 5★ hoặc tham quan Vinpearl Safari trước khi xe tiễn đoàn ra sân bay."
    }
   ]
  },
  {
   "nhom": "mice",
   "badge": "Executive VIP • 3N2Đ",
   "tieu_de": "Gói Incentive Travel 3N2Đ Dành Cho Ban Lãnh Đạo / Top Sales",
   "thoi_luong": "3 Ngày 2 Đêm",
   "quy_mo": "15 – 60 khách",
   "luu_tru": "Resort 5★ Bãi Khem (Premier Village)",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2024/05/phu-quoc-3-island-hon-thom-tour.jpg",
   "diem_nhan": "Nghỉ dưỡng Biệt thự biển 5★ Bãi Khem\nDu thuyền riêng ngắm hoàng hôn & câu cá\nTiệc tối Fine Dining riêng tư bên bờ biển\nTùy chọn trải nghiệm Golf 18 hố",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón VIP – Nghỉ Dưỡng Villa 5★ Bãi Khem",
     "noi_dung": "Xe limousine / xe VIP đón sân bay, nhận phòng Resort 5★ đẳng cấp tại Bãi Khem. Tự do tận hưởng spa, hồ bơi vô cực và tiệc tối hải sản thượng hạng."
    },
    {
     "tieu_de": "Ngày 2: Du Thuyền Riêng Khám Phá Đảo – Tiệc Tối Riêng Tư Bãi Biển",
     "noi_dung": "Trải nghiệm du thuyền riêng tham quan các hòn đảo hoang sơ phía Nam, lặn ngắm san hô, thưởng thức tiệc nhẹ trên boong tàu. Tối tổ chức tiệc tri ân Top Sales bên bờ biển."
    },
    {
     "tieu_de": "Ngày 3: Trải Nghiệm Golf / Thư Giãn – Tiễn Sân Bay",
     "noi_dung": "Tự do chơi Golf hoặc nghỉ dưỡng tại biệt thự biển. Xe VIP tiễn đoàn ra sân bay Phú Quốc."
    }
   ]
  },
  {
   "nhom": "3n2d",
   "badge": "Tối Ưu Ngân Sách • 3N2Đ",
   "tieu_de": "Tour Company Trip Tiết Kiệm 3N2Đ: Khám Phá Đảo Ngọc Chuẩn Bản Địa",
   "thoi_luong": "3 Ngày 2 Đêm",
   "quy_mo": "25 – 300 khách",
   "luu_tru": "Khách sạn 3★+ Trung tâm Dương Đông",
   "gia": "Liên hệ báo giá",
   "anh": "https://rootytrip.com/wp-content/uploads/2026/08/tour-phu-quoc-cho-doan-gia-dinh.jpg",
   "diem_nhan": "Tối ưu ngân sách cho doanh nghiệp SME\nVẫn đầy đủ Team Building + Gala Dinner\nKhám phá trọn vẹn Nam Đảo & Chợ Đêm\nTuỳ chọn chụp ảnh đoàn",
   "ngay": [
    {
     "tieu_de": "Ngày 1: Đón Sân Bay – Check-in Nam Đảo – Chợ Đêm Phú Quốc",
     "noi_dung": "Đón đoàn tại sân bay, nhận phòng khách sạn 3★+ gần biển. Chiều tham quan Sunset Town, Chùa Hộ Quốc. Tối tự do khám phá ẩm thực Chợ Đêm Phú Quốc."
    },
    {
     "tieu_de": "Ngày 2: Tour Cano Đảo – Team Building Bãi Biển – Gala Dinner",
     "noi_dung": "Sáng trải nghiệm tour cano khám phá đảo hoang sơ. Chiều tổ chức Team Building sôi động tại bãi biển. Tối Gala Dinner vui nhộn với thực đơn hải sản địa phương."
    },
    {
     "tieu_de": "Ngày 3: Tham Quan Cơ Sở Đặc Sản – Tiễn Sân Bay",
     "noi_dung": "Ăn sáng, tham quan cơ sở sản xuất rượu sim, nước mắm, tiêu Phú Quốc và tiễn đoàn ra sân bay."
    }
   ]
  }
 ],
 "vs_the": "Vì Sao Chọn Rooty Trip",
 "vs_h2": "Tại Sao Chọn Rooty Trip Cho Chuyến Đi Doanh Nghiệp Tại Phú Quốc?",
 "vs_mo_ta": "Sự khác biệt giữa một đơn vị bán tour từ xa và một <strong>chuyên gia bản địa có trụ sở trực tiếp tại Đảo Ngọc</strong>.",
 "vs": [
  {
   "icon": "fa-hand-holding-dollar",
   "mau": "teal",
   "nhan": "Đội ngũ tại đảo",
   "tieu_de": "Trụ Sở Và Đội Điều Hành Tại Phú Quốc",
   "mo_ta": "Không qua đại lý trung gian hay thầu phụ. Rooty Trip làm việc trực tiếp với hệ thống Resort 3-5★, nhà hàng hải sản, đội tàu cano và nhà xe du lịch tại đảo, mang lại mức giá hợp đồng tốt nhất cho doanh nghiệp."
  },
  {
   "icon": "fa-wand-magic-sparkles",
   "mau": "amber",
   "nhan": "May đo theo văn hóa doanh nghiệp",
   "tieu_de": "100% Thiết Kế Độc Bản (Bespoke)",
   "mo_ta": "Nói không với kịch bản rập khuôn. Chúng tôi thiết kế riêng concept chủ đề, backdrop, standee, nón/áo đồng phục và luật chơi Team Building – Gala lồng ghép thông điệp cốt lõi của công ty bạn."
  },
  {
   "icon": "fa-video",
   "mau": "tealDark",
   "nhan": "Đặc quyền miễn phí cho đoàn",
   "tieu_de": "Đội Ngũ Media & Flycam \"In-House\"",
   "mo_ta": "Khác biệt lớn nhất của Rooty Trip: ekip phó nháy & quay phim chuyên nghiệp theo sát đoàn suốt hành trình, trả ảnh đẹp ngay trong ngày để nhân sự đăng mạng xã hội và dựng video recap 4K cực chất."
  },
  {
   "icon": "fa-shield-halved",
   "mau": "tealDark",
   "nhan": "An tâm tuyệt đối cho HR/Admin",
   "tieu_de": "Vận Hành Chuẩn Xác – Xử Lý Sự Cố Tại Chỗ",
   "mo_ta": "Đội ngũ điều hành trực tiếp có mặt tại hiện trường từ lúc đón sân bay Phú Quốc đến khi tiễn đoàn. Luôn có sẵn phương án B dự phòng thời tiết biển đảo và xuất hóa đơn đỏ VAT đầy đủ 100% hạng mục."
  }
 ],
 "ss_the": "Góc Nhìn Dành Cho HR / Admin",
 "ss_h2": "HR/Admin Tự Lên Kế Hoạch | Đồng Hành Cùng Rooty Trip",
 "ss_mo_ta": "Giải phóng bộ phận Nhân sự – Hành chính khỏi hàng chục đầu việc rời rạc khi tổ chức sự kiện ở đảo xa.",
 "ss_trai_tieu_de": "HR/Admin Tự Lên Kế Hoạch Từ Xa",
 "ss_trai_phu": "Nhiều rủi ro phát sinh & quá tải vận hành",
 "ss_trai": "Đau đầu tìm đối tác từ xa: Phải tự liên hệ lẻ từng bên khách sạn, nhà xe, tàu cano, nhà hàng tại Phú Quốc, tốn hàng tuần so sánh báo giá.\nDễ bị kê giá hoặc dịch vụ không đồng bộ: Đặt lẻ số lượng ít không có chiết khấu đoàn, dễ lệch giờ đón tiễn giữa các khâu.\nBị động trước thời tiết biển đảo: Nếu gặp mưa bất chợt hoặc biển động, không có sẵn sân khấu trong nhà hay kịch bản thay thế kịp thời.\nTự lo âm thanh, MC, in ấn backdrop: Khó kiểm soát chất lượng thiết bị sự kiện ngoài đảo và chi phí vận chuyển vật phẩm cồng kềnh.\nThiếu ekip quay chụp chuyên nghiệp: HR vừa phải chạy sự kiện vừa tự chụp ảnh bằng điện thoại, thiếu tư liệu truyền thông nội bộ.\nRối rắm chứng từ & hóa đơn lẻ tẻ: Nhiều hóa đơn nhỏ lẻ từ các hộ kinh doanh khác nhau gây khó khăn khi quyết toán thuế.",
 "ss_phai_nhan": "Khuyên Dùng",
 "ss_phai_tieu_de": "Đồng Hành Cùng Rooty Trip MICE",
 "ss_phai_phu": "1 đầu mối bản địa – Trọn gói A-Z chuẩn chỉnh",
 "ss_phai": "1 đầu mối tại Phú Quốc: Trình bày 1 lần, nhận ngay 2-3 phương án kịch bản & bảng dự toán chi tiết chỉ trong 2 giờ.\nĐặt trực tiếp tại đảo: Rooty đặt phòng, xe, cano, nhà hàng tại Phú Quốc và báo giá trọn gói cho đoàn.\nLuôn có phương án B dự phòng thời tiết: Chủ động giữ sẵn không gian Ballroom / sảnh tiệc trong nhà tại Resort để chuyển đổi mượt mà.\nTrọn gói sản xuất sự kiện tại chỗ: Thiết kế & thi công backdrop, âm thanh ánh sáng, LED, đạo cụ Team Building ngay tại Phú Quốc.\nMedia & Flycam theo đoàn (tuỳ chọn): Chụp ảnh, quay flycam và dựng video recap cho đoàn.\n1 Hợp đồng – 1 Hóa đơn VAT minh bạch: Xuất hóa đơn đỏ đầy đủ 100% hạng mục rõ ràng, hỗ trợ thủ tục thanh toán doanh nghiệp nhanh gọn.",
 "ss_nut": "Nhận Phương Án Cho Doanh Nghiệp Ngay",
 "cl_the": "Checklist A-Z Không Phát Sinh",
 "cl_h2": "8 Hạng Mục Hỗ Trợ Trọn Gói Cho HR / Admin",
 "cl_mo_ta": "Mọi chi tiết nhỏ nhất trong hành trình đều được đội ngũ Rooty Trip chuẩn bị sẵn sàng trước khi đoàn đặt chân xuống sân bay Phú Quốc.",
 "cl": [
  {
   "icon": "fa-plane-arrival",
   "tieu_de": "1. Vé Máy Bay & Đón Tiễn",
   "mo_ta": "Săn vé đoàn giá tốt (Vietnam Airlines, Vietjet, Bamboo) & xe đời mới đón tiễn sân bay Phú Quốc đúng giờ."
  },
  {
   "icon": "fa-hotel",
   "tieu_de": "2. Khảo Sát & Đặt Resort 3-5★",
   "mo_ta": "Đề xuất quỹ phòng phù hợp ngân sách (Sunset Town, Bãi Khem, Dương Đông, Bắc Đảo), hỗ trợ check-in nhanh cho đoàn."
  },
  {
   "icon": "fa-palette",
   "tieu_de": "3. Thiết Kế Concept & POSM",
   "mo_ta": "Thiết kế miễn phí Key Visual, Backdrop sân khấu, Standee, Banner xe, Hashtag cầm tay mang nhận diện thương hiệu."
  },
  {
   "icon": "fa-people-group",
   "tieu_de": "4. Team Building & Âm Thanh",
   "mo_ta": "Cung cấp bãi biển/đảo tổ chức, đạo cụ game hơi khổng lồ, âm thanh công suất lớn và đội ngũ hoạt náo viên chuyên nghiệp."
  },
  {
   "icon": "fa-champagne-glasses",
   "tieu_de": "5. Gala Dinner & Nhân Sự Sự Kiện",
   "mo_ta": "Sân khấu, màn hình LED, MC sự kiện, Ca sĩ, Vũ đoàn, Band nhạc acoustic và kịch bản chương trình vinh danh ấn tượng."
  },
  {
   "icon": "fa-utensils",
   "tieu_de": "6. Ẩm Thực Hải Sản Bản Địa",
   "mo_ta": "Tuyển chọn nhà hàng hải sản tươi ngon chuẩn vị Phú Quốc, thiết kế thực đơn riêng cho nhân sự ăn chay hoặc dị ứng thực phẩm."
  },
  {
   "icon": "fa-gift",
   "tieu_de": "7. Quà Tặng & Vật Phẩm Đoàn",
   "mo_ta": "Sản xuất áo đồng phục, nón tai bèo, túi chống nước đi biển, nước uống suối lạnh & quà đặc sản Phú Quốc mang về."
  },
  {
   "icon": "fa-camera",
   "tieu_de": "8. Media, Flycam & Video Recap",
   "mo_ta": "Nhiếp ảnh gia & quay phim Flycam theo sát mọi hoạt động, bàn giao kho ảnh HD và video highlight chuyên nghiệp."
  }
 ],
 "bg_the": "Phản hồi trong 2 giờ làm việc",
 "bg_h2": "Nhận Đề Xuất Lịch Trình & Báo Giá Đoàn Phú Quốc",
 "bg_mo_ta": "Chỉ cần chọn nhanh nhu cầu bên cạnh, Chuyên viên MICE tại trụ sở Phú Quốc của Rooty Trip sẽ thiết kế <strong>2 phương án kịch bản + dự toán chi tiết</strong> gửi đến bạn.",
 "bg_uoc_tieu_de": "Ước tính ngân sách tham khảo",
 "bg_uoc_nhan": "Giá gốc Phú Quốc",
 "bg_hotline_nhan": "Hotline Trưởng Phòng MICE",
 "bg_hotline": "0886 068 886",
 "bg_zalo": "https://zalo.me/0886068886",
 "bg_dia_chi_nhan": "Trụ sở điều hành trực tiếp",
 "bg_dia_chi": "191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang",
 "f_tieu_de": "Thiết Kế Nhanh Đề Xuất Đoàn",
 "f_quy_mo": "Dưới 30 khách | Dưới 30 khách (Đoàn nhỏ / Ban lãnh đạo)\n30 - 80 khách | 30 – 80 khách (Quy mô tiêu chuẩn) | chọn\n80 - 200 khách | 80 – 200 khách (Quy mô lớn)\nTrên 200 khách | Trên 200 khách (Sự kiện đại đoàn)",
 "f_thoi_gian": "2N1Đ\n3N2Đ | chọn\n4N3Đ",
 "f_luu_tru": "3★ Tiết kiệm | Khách sạn 3★\n4★ Tiêu chuẩn | Resort / KS 4★ | chọn\n5★ Cao cấp | Resort 5★ VIP",
 "f_hang_muc": "Team Building | chọn\nGala Dinner | chọn\nTour Cano Đảo | chọn\nHội nghị MICE\nVé máy bay đoàn\nVinWonders/Safari",
 "f_nut": "Gửi Yêu Cầu – Nhận Báo Giá & Kịch Bản",
 "f_bao_mat": "Bảo mật 100% thông tin doanh nghiệp. Tư vấn hoàn toàn miễn phí.",
 "f_xong_tieu_de": "Gửi Yêu Cầu Báo Giá Thành Công!",
 "f_xong": "Cảm ơn {ten} ({cong_ty}). Chuyên viên MICE tại trụ sở Phú Quốc của Rooty Trip đã nhận được thông tin và sẽ gửi 2 phương án kịch bản + báo giá chi tiết qua Zalo/SĐT {sdt} trong vòng 2 giờ.",
 "f_xong_uu_dai": "Miễn phí thiết kế Backdrop & Ekip Media Flycam đoàn",
 "zalo_tieu_de": "Kết Nối Zalo Phòng Đoàn Rooty Trip",
 "zalo_mo_ta": "Chuyên viên phụ trách MICE & Corporate tại Phú Quốc đang trực tuyến sẵn sàng gửi kịch bản mẫu và báo giá nhanh qua Zalo.",
 "zalo_dong": "Zalo Official / Hotline: 0886 068 886 (Rooty Trip MICE)\nThời gian phản hồi: Dưới 5 phút trong giờ hành chính\nHỗ trợ: Gửi Hồ sơ năng lực, Bảng giá Resort & Kịch bản Team Building mẫu",
 "cf7": "83196"
}
RTDOAN
			, true ) ?: array();
	}
	return $m;
}

function rooty_doan_o( $k ) {
	$v = function_exists( 'get_field' ) ? get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) : null;
	if ( ( is_string( $v ) && '' !== trim( $v ) ) || ( is_array( $v ) && $v ) ) {
		return $v;
	}
	return rooty_doan_mau()[ $k ] ?? '';
}

/** Ô «mỗi dòng một mục», các phần cách nhau dấu | */
function rooty_doan_dong( $s ) {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) $s ) as $d ) {
		if ( '' !== trim( $d ) ) {
			$out[] = array_map( 'trim', explode( '|', $d ) );
		}
	}
	return $out;
}

/** Chữ có in đậm (strong / b / em / br / a). */
function rooty_doan_chu( $s ) {
	return wp_kses( (string) $s, array( 'strong' => array(), 'b' => array(), 'em' => array(), 'br' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) );
}

/* ---------- Khung CMS trên trang sửa page 83186 ---------- */
function rooty_doan_khung() {
	$nhan = array(
		'hero_the' => 'Nhãn nhỏ trên H1', 'hero_h1' => 'H1 · phần đầu', 'hero_h1_nhan' => 'H1 · phần tô màu', 'hero_mo_ta' => 'Đoạn mở đầu (in đậm: <strong>…</strong>)',
		'hero_chip' => 'Các thẻ dịch vụ (mỗi dòng một thẻ)', 'hero_nut' => 'Nút chính', 'hero_nut_zalo' => 'Nút Zalo', 'hero_tick' => 'Dòng tích xanh dưới nút (mỗi dòng một ý)',
		'hero_anh' => 'Ảnh lớn bên phải (trống = ảnh mặc định)', 'hero_anh_alt' => 'Mô tả ảnh (alt)', 'hero_anh_nhan' => 'Nhãn vàng trên ảnh', 'hero_anh_chu' => 'Câu chữ trắng trên ảnh',
		'hero_anh_muc' => '3 mục dưới ảnh (biểu tượng | chữ)', 'hero_noi' => '2 thẻ nổi cạnh ảnh (biểu tượng | tiêu đề | mô tả)',
		'tc_the' => 'Nhãn nhỏ', 'tc_h2' => 'Tiêu đề H2', 'tc_mo_ta' => 'Mô tả',
		'goi_the' => 'Nhãn nhỏ', 'goi_h2' => 'Tiêu đề H2', 'goi_mo_ta' => 'Mô tả', 'goi_loc' => 'Nút lọc (mã nhóm | chữ) — mã «all» = tất cả, số gói tự thêm', 'goi_luu_y' => 'Lưu ý cuối lịch trình mẫu',
		'vs_the' => 'Nhãn nhỏ', 'vs_h2' => 'Tiêu đề H2', 'vs_mo_ta' => 'Mô tả',
		'ss_the' => 'Nhãn nhỏ', 'ss_h2' => 'Tiêu đề H2 (dấu | = chữ «vs» xám)', 'ss_mo_ta' => 'Mô tả', 'ss_trai_tieu_de' => 'Cột trái · tiêu đề', 'ss_trai_phu' => 'Cột trái · dòng phụ',
		'ss_trai' => 'Cột trái · các ý (mỗi dòng: Phần đậm: nội dung)', 'ss_phai_nhan' => 'Cột phải · nhãn góc', 'ss_phai_tieu_de' => 'Cột phải · tiêu đề', 'ss_phai_phu' => 'Cột phải · dòng phụ',
		'ss_phai' => 'Cột phải · các ý (mỗi dòng: Phần đậm: nội dung)', 'ss_nut' => 'Nút cuối cột phải',
		'cl_the' => 'Nhãn nhỏ', 'cl_h2' => 'Tiêu đề H2', 'cl_mo_ta' => 'Mô tả',
		'bg_the' => 'Nhãn vàng', 'bg_h2' => 'Tiêu đề H2', 'bg_mo_ta' => 'Mô tả',
		'bg_uoc_tieu_de' => 'Ô ước tính · tiêu đề', 'bg_uoc_nhan' => 'Ô ước tính · nhãn',
		'bg_hotline_nhan' => 'Nhãn hotline', 'bg_hotline' => 'Hotline', 'bg_zalo' => 'Link Zalo', 'bg_dia_chi_nhan' => 'Nhãn địa chỉ', 'bg_dia_chi' => 'Địa chỉ',
		'f_tieu_de' => 'Form · tiêu đề', 'f_quy_mo' => '1. Quy mô đoàn (giá trị | chữ hiện | chọn)', 'f_thoi_gian' => '2. Thời gian (giá trị | chọn)', 'f_luu_tru' => '3. Hạng lưu trú (giá trị | chữ hiện | chọn)',
		'f_hang_muc' => '4. Hạng mục kèm theo (chữ | chọn)', 'f_nut' => 'Nút gửi', 'f_bao_mat' => 'Dòng dưới nút gửi',
		'f_xong_tieu_de' => 'Gửi xong · tiêu đề', 'f_xong' => 'Gửi xong · lời cảm ơn ({ten} {cong_ty} {sdt} tự thay)', 'f_xong_uu_dai' => 'Gửi xong · dòng ưu đãi đính kèm (trống = không hiện)',
		'zalo_tieu_de' => 'Hộp Zalo · tiêu đề', 'zalo_mo_ta' => 'Hộp Zalo · mô tả', 'zalo_dong' => 'Hộp Zalo · các dòng (Phần đậm: nội dung)', 'cf7' => 'ID form Contact Form 7 nhận yêu cầu',
	);
	$tab = array( 'hero' => '① Đầu trang', 'tc' => '② 4 trụ cột', 'goi' => '③ Gói tour', 'vs' => '④ Vì sao chọn', 'ss' => '⑤ So sánh', 'cl' => '⑥ Checklist 8 hạng mục', 'bg' => '⑦ Báo giá & form' );
	$m   = rooty_doan_mau();
	$o   = function ( $k, $l, $v ) {
		$anh = (bool) preg_match( '/(^|_)anh$/', $k );
		$dai = is_string( $v ) && ( false !== strpos( $v, "\n" ) || mb_strlen( $v ) > 90 || preg_match( '/mo_ta|_chip|_tick|_muc|_noi|_loc|_luu_y|^ss_(trai|phai)$|^f_(quy|thoi|luu|hang)|_dong$/', $k ) );
		return array( 'key' => 'field_rtdoan_' . $k, 'name' => 'rt_doan_' . $k, 'label' => $l, 'type' => $anh ? 'image' : ( $dai ? 'textarea' : 'text' ) )
			+ ( $anh ? array( 'return_format' => 'url', 'preview_size' => 'medium' ) : array( 'default_value' => (string) $v ) ) + ( $dai ? array( 'rows' => 3, 'new_lines' => '' ) : array() );
	};
	$sub = function ( $rep, $k, $l, $t = 'text' ) { // mã ô con có «__»: không trùng mã ô của khối (vd tc_mo_ta)
		return array( 'key' => 'field_rtdoan_' . $rep . '__' . $k, 'name' => $k, 'label' => $l, 'type' => $t ) + ( 'image' === $t ? array( 'return_format' => 'url', 'preview_size' => 'thumbnail' ) : array() ) + ( 'textarea' === $t ? array( 'rows' => 3, 'new_lines' => '' ) : array() );
	};
	$rep = array(
		'tc'  => array( 'Các trụ cột', array( $sub( 'tc', 'anh', 'Ảnh', 'image' ), $sub( 'tc', 'nhan', 'Nhãn trên ảnh' ), $sub( 'tc', 'tieu_de', 'Tiêu đề' ), $sub( 'tc', 'mo_ta', 'Mô tả', 'textarea' ), $sub( 'tc', 'nhan_duoi', 'Nhãn dưới' ), $sub( 'tc', 'dich_vu', 'Bấm «Tư vấn gói» → tích sẵn hạng mục (đúng chữ ở mục 4 form)' ) ) ),
		'goi' => array( 'Các gói tour (giá «Liên hệ báo giá»; lịch trình mẫu hiện khi bấm «Xem Lịch Trình Mẫu»)', array(
			$sub( 'goi', 'nhom', 'Mã nhóm lọc (3n2d / 4n3d / mice …)' ), $sub( 'goi', 'badge', 'Nhãn trên ảnh' ), $sub( 'goi', 'tieu_de', 'Tên gói' ), $sub( 'goi', 'thoi_luong', 'Thời lượng' ),
			$sub( 'goi', 'quy_mo', 'Quy mô' ), $sub( 'goi', 'luu_tru', 'Lưu trú' ), $sub( 'goi', 'gia', 'Giá đoàn (chữ)' ), $sub( 'goi', 'anh', 'Ảnh', 'image' ), $sub( 'goi', 'diem_nhan', 'Điểm nhấn (mỗi dòng một ý)', 'textarea' ),
			array( 'key' => 'field_rtdoan_goi_ngay', 'name' => 'ngay', 'label' => 'Lịch trình mẫu từng ngày', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm ngày',
				'sub_fields' => array( $sub( 'goi_ngay', 'tieu_de', 'Tiêu đề ngày' ), $sub( 'goi_ngay', 'noi_dung', 'Nội dung', 'textarea' ) ) ),
		) ),
		'vs'  => array( 'Các lý do', array( $sub( 'vs', 'icon', 'Biểu tượng (Font Awesome, vd fa-video)' ), $sub( 'vs', 'mau', 'Màu ô biểu tượng (teal / tealDark / amber)' ), $sub( 'vs', 'nhan', 'Nhãn nhỏ' ), $sub( 'vs', 'tieu_de', 'Tiêu đề' ), $sub( 'vs', 'mo_ta', 'Mô tả', 'textarea' ) ) ),
		'cl'  => array( 'Các hạng mục', array( $sub( 'cl', 'icon', 'Biểu tượng (Font Awesome, vd fa-gift)' ), $sub( 'cl', 'tieu_de', 'Tiêu đề' ), $sub( 'cl', 'mo_ta', 'Mô tả', 'textarea' ) ) ),
	);
	$f = array(
		array( 'key' => 'field_rtdoan_tab_bat', 'label' => '① Đầu trang', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
		array( 'key' => 'field_rtdoan_bat', 'name' => 'rt_doan_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1,
			'instructions' => 'Tắt: khách thấy trang cũ; xem thử giao diện mới: thêm ?giao_dien=moi vào link. Ô chữ đang hiện sẵn chữ của mẫu; ô ảnh trống = ảnh mặc định. Biểu tượng: tên Font Awesome 6 (fontawesome.com/icons), vd fa-ship.' ),
	);
	$dang = 'hero';
	foreach ( $m as $k => $v ) {
		$nhom = explode( '_', $k )[0];
		$nhom = isset( $tab[ $nhom ] ) ? $nhom : 'bg'; // f_ / zalo_ / cf7 → tab báo giá
		if ( $nhom !== $dang ) {
			$f[]  = array( 'key' => 'field_rtdoan_tab_' . $nhom, 'label' => $tab[ $nhom ], 'name' => '', 'type' => 'tab', 'placement' => 'top' );
			$dang = $nhom;
		}
		if ( isset( $rep[ $k ] ) ) {
			$f[] = array( 'key' => 'field_rtdoan_' . $k, 'name' => 'rt_doan_' . $k, 'label' => $rep[ $k ][0], 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm', 'sub_fields' => $rep[ $k ][1],
				'instructions' => 'Trống = dùng nội dung mẫu (bấm «Nạp nội dung mẫu vào ô» ở đầu trang để sửa).' );
		} else {
			$f[] = $o( $k, $nhan[ $k ] ?? $k, $v );
		}
		if ( 'bg_uoc_nhan' === $k ) {
			$f = array_merge( $f, rooty_doan_khung_uoc() );
		}
	}
	return $f;
}

/* Ô «Ước tính ngân sách tham khảo» (chị Hân 26/12/2026: ẩn tới khi có giá, nhập trong quản trị như trang vé / tour trong ngày).
   Giá / khách = giá gốc + các mục khách chọn ở form (thời gian, lưu trú, hạng mục). Chỉ là ước tính hiện cho khách — không tính tiền, không đặt. */
function rooty_doan_khung_uoc() {
	$bat = array( array( array( 'field' => 'field_rtdoan_uoc_bat', 'operator' => '==', 'value' => '1' ) ) );
	return array(
		array( 'key' => 'field_rtdoan_uoc_bat', 'name' => 'rt_doan_uoc_bat', 'label' => 'Hiện ô «Ước tính ngân sách» cho khách', 'type' => 'true_false', 'ui' => 1,
			'instructions' => 'Tắt = ẩn ô (chưa có giá). Bật khi đã nhập giá gốc bên dưới; giá gốc trống thì ô vẫn ẩn.' ),
		array( 'key' => 'field_rtdoan_uoc_tu', 'name' => 'rt_doan_uoc_tu', 'label' => 'Giá gốc / khách · từ (đ)', 'type' => 'number', 'min' => 0, 'step' => 1000, 'wrapper' => array( 'width' => '50' ), 'conditional_logic' => $bat,
			'instructions' => 'Mức thấp nhất khi khách chưa chọn mục cộng thêm nào.' ),
		array( 'key' => 'field_rtdoan_uoc_den', 'name' => 'rt_doan_uoc_den', 'label' => 'Giá gốc / khách · đến (đ)', 'type' => 'number', 'min' => 0, 'step' => 1000, 'wrapper' => array( 'width' => '50' ), 'conditional_logic' => $bat ),
		array( 'key' => 'field_rtdoan_uoc_cong', 'name' => 'rt_doan_uoc_cong', 'label' => 'Cộng thêm theo lựa chọn của khách ở form', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm mục', 'conditional_logic' => $bat,
			'instructions' => 'Khách chọn mục nào thì cộng thêm khoảng đó vào giá / khách. Số âm = trừ (vd 2N1Đ rẻ hơn 3N2Đ). Danh sách mục lấy từ phần form (mục 2, 3, 4).',
			'sub_fields' => array(
				array( 'key' => 'field_rtdoan_uoc_cong__muc', 'name' => 'muc', 'label' => 'Khi khách chọn', 'type' => 'select', 'choices' => array(), 'allow_null' => 1, 'ui' => 0 ),
				array( 'key' => 'field_rtdoan_uoc_cong__tu', 'name' => 'tu', 'label' => 'Cộng thêm · từ (đ)', 'type' => 'number', 'step' => 1000 ),
				array( 'key' => 'field_rtdoan_uoc_cong__den', 'name' => 'den', 'label' => 'Cộng thêm · đến (đ)', 'type' => 'number', 'step' => 1000 ),
			) ),
	);
}

/** Lựa chọn «Khi khách chọn» = các lựa chọn đang có ở form (thời gian, hạng lưu trú, hạng mục). */
add_filter( 'acf/load_field/key=field_rtdoan_uoc_cong__muc', function ( $field ) {
	$c = array();
	foreach ( array( 'f_thoi_gian' => 'Thời gian', 'f_luu_tru' => 'Lưu trú', 'f_hang_muc' => 'Hạng mục' ) as $k => $t ) {
		foreach ( rooty_doan_dong( rooty_doan_o( $k ) ) as $d ) {
			$c[ $t ][ $d[0] ] = $d[0];
		}
	}
	$field['choices'] = $c;
	return $field;
} );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'                   => 'group_rtdoan',
		'title'                 => 'Rooty · Trang tour đoàn (giao diện mới)',
		'position'              => 'acf_after_title',
		'location'              => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_DOAN_TRANG ) ) ),
		'fields'                => rooty_doan_khung(),
	) );
} );

/* Nạp nội dung mẫu vào các danh sách (trụ cột, gói tour, lý do, checklist) còn trống — để chị sửa trong ô thay vì nhìn nội dung ẩn. */
add_action( 'admin_notices', function () {
	global $post;
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'post' !== $sc->base || ! $post || ROOTY_DOAN_TRANG !== (int) $post->ID || ! function_exists( 'get_field' ) ) {
		return;
	}
	$trong = array();
	foreach ( array( 'tc' => '4 trụ cột', 'goi' => 'gói tour', 'vs' => 'vì sao chọn', 'cl' => 'checklist' ) as $k => $t ) {
		if ( ! get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) ) {
			$trong[] = $t;
		}
	}
	$link = add_query_arg( 'giao_dien', 'moi', get_permalink( ROOTY_DOAN_TRANG ) );
	echo '<div class="notice notice-info"><p><strong>Trang tour đoàn giao diện mới</strong> — sửa trong khung «Rooty · Trang tour đoàn» bên dưới. <a href="' . esc_url( $link ) . '" target="_blank" rel="noopener">Xem thử giao diện mới ↗</a></p>';
	echo '<form method="post"><p>' . ( $trong ? 'Các danh sách đang dùng nội dung mẫu (chưa có trong ô): ' . esc_html( implode( ', ', $trong ) ) . '. ' : '' )
		. wp_nonce_field( 'rooty_doan_nap', '_rtdoan', true, false ) . '<input type="hidden" name="rooty_doan_nap" value="1"><button class="button">Nạp nội dung mẫu vào ô</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè danh sách đã có (mất chữ đã sửa)</label></p></form>';
	echo '</div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_doan_nap'] ) || ! current_user_can( 'edit_page', ROOTY_DOAN_TRANG ) || ! check_admin_referer( 'rooty_doan_nap', '_rtdoan' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$m = rooty_doan_mau();
	foreach ( array( 'tc', 'goi', 'vs', 'cl' ) as $k ) {
		if ( empty( $_POST['ghi_de'] ) && get_field( 'rt_doan_' . $k, ROOTY_DOAN_TRANG ) ) {
			continue;
		}
		$rows = array();
		foreach ( (array) ( $m[ $k ] ?? array() ) as $r ) {
			$x = array();
			foreach ( $r as $c => $v ) {
				if ( 'ngay' === $c ) {
					$v = array_map( function ( $n ) {
						return array( 'field_rtdoan_goi_ngay__tieu_de' => $n['tieu_de'], 'field_rtdoan_goi_ngay__noi_dung' => $n['noi_dung'] );
					}, (array) $v );
				}
				if ( 'anh' !== $c ) { // ô ảnh để trống = ảnh mặc định (ảnh ngoài thư viện không gắn được vào ô ảnh)
					$x[ 'field_rtdoan_' . $k . '__' . $c ] = $v;
				}
			}
			$rows[] = $x;
		}
		update_field( 'field_rtdoan_' . $k, $rows, ROOTY_DOAN_TRANG );
	}
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DOAN_TRANG . '&action=edit' ) );
	exit;
} );

/* ---------- Dựng trang ---------- */
function rooty_doan_trang() {
	$o    = 'rooty_doan_o';
	$e    = function ( $s ) {
		return esc_html( (string) $s );
	};
	$m    = rooty_doan_mau();
	$anh  = function ( $v, $mac ) {
		return esc_url( $v ? $v : $mac );
	};
	$the  = function ( $t, $cls = 'bg-rooty-tealLight text-rooty-teal' ) use ( $e ) {
		return '<span class="inline-block px-3.5 py-1 rounded-full ' . $cls . ' font-bold text-xs uppercase tracking-wider mb-3">' . $e( $t ) . '</span>';
	};
	$dau  = function ( $k, $cls = '' ) use ( $o, $e, $the ) {
		return '<div class="text-center max-w-3xl mx-auto mb-12">' . $the( $o( $k . '_the' ), $cls ?: 'bg-rooty-tealLight text-rooty-teal' )
			. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( $o( $k . '_h2' ) ) . '</h2>'
			. '<p class="text-slate-600 mt-3 text-sm sm:text-base">' . rooty_doan_chu( $o( $k . '_mo_ta' ) ) . '</p></div>';
	};
	$y    = function ( $s ) { // «Phần đậm: nội dung»
		$p = explode( ':', $s, 2 );
		return 2 === count( $p ) ? '<strong>' . esc_html( trim( $p[0] ) ) . ':</strong> ' . esc_html( trim( $p[1] ) ) : esc_html( $s );
	};
	$fa   = function ( $c ) {
		return esc_attr( preg_replace( '/[^a-z0-9 -]/', '', strtolower( (string) $c ) ) );
	};
	$h    = '<div class="rt-v2" id="rt-doan">';

	// ① Đầu trang
	$h .= '<section class="relative overflow-hidden bg-gradient-to-b from-white via-rooty-tealLight/30 to-rooty-sand pt-8 pb-16 lg:pt-14 lg:pb-24">'
		. '<div class="absolute top-0 right-0 -mr-24 -mt-24 w-96 h-96 rounded-full bg-rooty-teal/10 blur-3xl pointer-events-none"></div><div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-96 h-96 rounded-full bg-rooty-amber/10 blur-3xl pointer-events-none"></div>'
		. '<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10"><div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center"><div class="lg:col-span-7 space-y-6">'
		. '<div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-rooty-tealLight border border-rooty-teal/20 text-rooty-teal font-bold text-xs sm:text-sm shadow-sm">' . preg_replace( '/^([^\p{L}\p{N}\s]{1,4})\s+(.+)$/u', '<span>$1</span><span>$2</span>', $e( $o( 'hero_the' ) ) ) . '</div>'
		. '<h1 class="font-sans font-extrabold text-3xl sm:text-4xl lg:text-[46px] text-rooty-ocean leading-[1.18] tracking-tight">' . $e( $o( 'hero_h1' ) ) . ' <span class="text-transparent bg-clip-text bg-gradient-to-r from-rooty-teal to-rooty-teal">' . $e( $o( 'hero_h1_nhan' ) ) . '</span></h1>'
		. '<p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">' . rooty_doan_chu( $o( 'hero_mo_ta' ) ) . '</p><div class="flex flex-wrap gap-2 pt-1">';
	foreach ( rooty_doan_dong( $o( 'hero_chip' ) ) as $c ) {
		$h .= '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm">' . $e( $c[0] ) . '</span>';
	}
	$h .= '</div><div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-3">'
		. '<a href="#bao-gia" class="inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl font-bold text-white bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 shadow-glow transition-all transform hover:-translate-y-0.5 text-base"><i class="fa-solid fa-file-invoice-dollar text-lg"></i><span>' . $e( $o( 'hero_nut' ) ) . '</span></a>'
		. '<button type="button" data-doan-zalo class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl font-bold text-rooty-ocean bg-white border-2 border-rooty-teal/20 hover:border-rooty-teal hover:bg-rooty-tealLight/50 transition-all text-base shadow-sm"><span class="w-6 h-6 rounded-full bg-rooty-teal text-white text-xs font-extrabold flex items-center justify-center">Z</span> <span>' . $e( $o( 'hero_nut_zalo' ) ) . '</span></button>'
		. '</div><div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-xs sm:text-sm text-slate-500 font-medium">';
	foreach ( rooty_doan_dong( $o( 'hero_tick' ) ) as $c ) {
		$h .= '<span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-rooty-teal"></i> ' . $e( $c[0] ) . '</span>';
	}
	$h .= '</div></div><div class="lg:col-span-5 relative"><div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-rooty-ocean">'
		. '<img src="' . $anh( get_field( 'rt_doan_hero_anh', ROOTY_DOAN_TRANG ), $m['hero_anh'] ) . '" alt="' . esc_attr( $o( 'hero_anh_alt' ) ) . '" class="w-full h-[420px] sm:h-[480px] object-cover object-center opacity-95" fetchpriority="high">'
		. '<div class="absolute inset-0 bg-gradient-to-t from-rooty-ocean via-rooty-ocean/25 to-transparent"></div><div class="absolute bottom-0 inset-x-0 p-6 text-white">'
		. '<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-rooty-amber mb-1.5"><i class="fa-solid fa-star"></i><span>' . $e( $o( 'hero_anh_nhan' ) ) . '</span></div>'
		. '<p class="font-sans font-bold text-lg sm:text-xl leading-snug">' . $e( $o( 'hero_anh_chu' ) ) . '</p><div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-slate-200">';
	foreach ( rooty_doan_dong( $o( 'hero_anh_muc' ) ) as $c ) {
		$h .= '<span><i class="fa-solid ' . $fa( $c[0] ) . ' text-rooty-tealBorder mr-1"></i> ' . $e( $c[1] ?? '' ) . '</span>';
	}
	$h .= '</div></div></div>';
	foreach ( array_slice( rooty_doan_dong( $o( 'hero_noi' ) ), 0, 2 ) as $i => $c ) {
		$h .= '<div class="' . ( $i ? 'animate-float-delay hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 absolute top-1/3 -right-5 max-w-[245px]' : 'animate-float hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-100 absolute -top-5 -left-6 max-w-[255px]' ) . '">'
			. '<div class="w-11 h-11 rounded-xl ' . ( $i ? 'bg-amber-100 text-rooty-coral' : 'bg-rooty-tealLight text-rooty-teal' ) . ' flex items-center justify-center shrink-0 text-xl"><i class="fa-solid ' . $fa( $c[0] ) . '"></i></div>'
			. '<div><p class="text-xs font-extrabold text-rooty-ocean">' . $e( $c[1] ?? '' ) . '</p><p class="text-[11px] text-slate-500 leading-tight mt-0.5">' . $e( $c[2] ?? '' ) . '</p></div></div>';
	}
	$h .= '</div></div></div></section>';

	// ② 4 trụ cột
	$h .= '<section id="dich-vu" class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'tc' ) . '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">';
	foreach ( (array) $o( 'tc' ) as $i => $c ) {
		$mac = $m['tc'][ $i ]['anh'] ?? $m['hero_anh'];
		$h  .= '<div class="group bg-white rounded-3xl overflow-hidden shadow-card border border-slate-100 hover:-translate-y-1.5 transition-all duration-300 flex flex-col"><div class="relative h-48 overflow-hidden">'
			. '<img src="' . $anh( $c['anh'] ?? '', $mac ) . '" alt="' . esc_attr( $c['tieu_de'] ?? '' ) . '" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">'
			. '<div class="absolute top-3 left-3 bg-rooty-ocean/85 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">' . $e( $c['nhan'] ?? '' ) . '</div></div>'
			. '<div class="p-6 flex-1 flex flex-col justify-between"><div><h3 class="font-sans font-bold text-lg text-rooty-ocean group-hover:text-rooty-teal transition-colors">' . $e( $c['tieu_de'] ?? '' ) . '</h3>'
			. '<p class="text-sm text-slate-600 mt-2.5 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div><div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">'
			. '<span class="text-xs font-bold text-rooty-teal">' . $e( $c['nhan_duoi'] ?? '' ) . '</span><a href="#bao-gia" data-doan-dv="' . esc_attr( $c['dich_vu'] ?? '' ) . '" class="text-xs font-bold text-rooty-coral hover:underline">Tư vấn gói <i class="fa-solid fa-arrow-right ml-1"></i></a></div></div></div>';
	}
	$h .= '</div></div></section>';

	// ③ Gói tour (thẻ dựng sẵn bằng PHP cho máy tìm kiếm đọc được; JS chỉ lọc + mở lịch trình)
	$goi = array();
	foreach ( (array) $o( 'goi' ) as $i => $g ) {
		$goi[] = array(
			'id' => 'goi-' . ( $i + 1 ), 'nhom' => trim( (string) ( $g['nhom'] ?? '' ) ), 'badge' => (string) ( $g['badge'] ?? '' ), 'tieu_de' => (string) ( $g['tieu_de'] ?? '' ),
			'thoi_luong' => (string) ( $g['thoi_luong'] ?? '' ), 'quy_mo' => (string) ( $g['quy_mo'] ?? '' ), 'luu_tru' => (string) ( $g['luu_tru'] ?? '' ), 'gia' => (string) ( $g['gia'] ?? '' ),
			'anh' => ( $g['anh'] ?? '' ) ?: ( $m['goi'][ $i ]['anh'] ?? $m['hero_anh'] ), 'diem_nhan' => array_column( rooty_doan_dong( $g['diem_nhan'] ?? '' ), 0 ),
			'ngay' => array_values( array_filter( array_map( function ( $n ) {
				return is_array( $n ) ? array( 'tieu_de' => (string) ( $n['tieu_de'] ?? '' ), 'noi_dung' => (string) ( $n['noi_dung'] ?? '' ) ) : null;
			}, (array) ( $g['ngay'] ?? array() ) ) ) ),
		);
	}
	$h .= '<section id="goi-tour" class="py-16 lg:py-24 bg-white"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10"><div>'
		. $the( $o( 'goi_the' ) ) . '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( $o( 'goi_h2' ) ) . '</h2>'
		. '<p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl">' . rooty_doan_chu( $o( 'goi_mo_ta' ) ) . '</p></div><div class="flex flex-wrap gap-2" id="tour-filters">';
	foreach ( rooty_doan_dong( $o( 'goi_loc' ) ) as $i => $c ) {
		$so  = 'all' === $c[0] ? count( $goi ) : count( array_filter( $goi, function ( $g ) use ( $c ) {
			return $g['nhom'] === $c[0];
		} ) );
		$h  .= '<button type="button" data-filter="' . esc_attr( $c[0] ) . '" class="filter-btn' . ( $i ? ' px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all' : ' active px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-rooty-teal text-white shadow-sm transition-all' ) . '">'
			. $e( ( $c[1] ?? $c[0] ) . ( 'all' === $c[0] ? ' (' . $so . ')' : '' ) ) . '</button>';
	}
	$h .= '</div></div><div id="tour-packages-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">';
	foreach ( $goi as $g ) {
		$h .= '<div data-nhom="' . esc_attr( $g['nhom'] ) . '" class="bg-white rounded-3xl border border-slate-200/90 shadow-card overflow-hidden flex flex-col justify-between hover:border-rooty-teal/50 hover:-translate-y-1 transition-all duration-300"><div><div class="relative h-52 overflow-hidden">'
			. '<img src="' . esc_url( $g['anh'] ) . '" alt="' . esc_attr( $g['tieu_de'] ) . '" loading="lazy" class="w-full h-full object-cover">'
			. '<div class="absolute top-3 left-3 bg-rooty-ocean/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">' . $e( $g['badge'] ) . '</div>'
			. '<div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm text-rooty-ocean text-xs font-extrabold px-3 py-1 rounded-xl shadow"><i class="fa-solid fa-users text-rooty-teal mr-1"></i> ' . $e( $g['quy_mo'] ) . '</div></div>'
			. '<div class="p-6"><div class="text-xs font-semibold text-rooty-teal mb-1.5 flex items-center gap-1.5"><i class="fa-solid fa-hotel"></i> ' . $e( $g['luu_tru'] ) . '</div>'
			. '<h3 class="font-sans font-bold text-lg text-rooty-ocean leading-snug line-clamp-2">' . $e( $g['tieu_de'] ) . '</h3><ul class="mt-4 space-y-2 text-xs sm:text-sm text-slate-600">';
		foreach ( $g['diem_nhan'] as $d ) {
			$h .= '<li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-rooty-teal text-xs shrink-0"></i><span>' . $e( $d ) . '</span></li>';
		}
		$h .= '</ul></div></div><div class="px-6 pb-6 pt-4 border-t border-slate-100 bg-slate-50/60"><div class="flex items-baseline justify-between mb-4"><span class="text-xs text-slate-500 font-medium">Giá đoàn:</span>'
			. '<span class="rt-gia font-sans font-extrabold text-lg text-rooty-coral">' . $e( $g['gia'] ) . '</span></div><div class="grid grid-cols-2 gap-2.5">'
			. ( $g['ngay'] ? '<button type="button" data-doan-lich="' . esc_attr( $g['id'] ) . '" class="py-2.5 px-3 rounded-xl border border-rooty-teal text-rooty-teal hover:bg-rooty-tealLight font-bold text-xs transition-colors">Xem Lịch Trình Mẫu</button>' : '<span></span>' )
			. '<button type="button" data-doan-chon="' . esc_attr( $g['id'] ) . '" class="py-2.5 px-3 rounded-xl bg-rooty-teal hover:bg-rooty-tealDark text-white font-bold text-xs shadow-sm transition-colors">Báo Giá Đoàn Này</button></div></div></div>';
	}
	$h .= '</div></div></section>';

	// ④ Vì sao chọn
	$h .= '<section id="tai-sao-chon" class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'vs' ) . '<div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">';
	foreach ( (array) $o( 'vs' ) as $c ) {
		$mau = trim( (string) ( $c['mau'] ?? '' ) ); // teal / tealDark / amber — như mẫu: ô 1 xanh ngọc (nhãn cam), ô 2 vàng (nhãn xanh), ô 3–4 xanh đậm
		$o_  = array( 'amber' => array( 'bg-amber-100 text-rooty-coral', 'text-rooty-teal bg-rooty-tealLight' ), 'tealDark' => array( 'bg-rooty-tealLight text-rooty-tealDark', 'text-rooty-tealDark bg-rooty-tealLight' ) )[ $mau ]
			?? array( 'bg-rooty-tealLight text-rooty-teal', 'text-rooty-coral bg-orange-50' );
		$h  .= '<div class="bg-white p-7 sm:p-8 rounded-3xl shadow-soft border border-slate-100 flex gap-5 items-start"><div class="w-14 h-14 rounded-2xl ' . $o_[0] . ' flex items-center justify-center shrink-0 text-2xl"><i class="fa-solid ' . $fa( $c['icon'] ?? '' ) . '"></i></div>'
			. '<div><div class="inline-block text-xs font-bold ' . $o_[1] . ' px-2.5 py-0.5 rounded-md mb-2">' . $e( $c['nhan'] ?? '' ) . '</div>'
			. '<h3 class="font-sans font-bold text-xl text-rooty-ocean">' . $e( $c['tieu_de'] ?? '' ) . '</h3><p class="text-sm text-slate-600 mt-2.5 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div></div>';
	}
	$h .= '</div></div></section>';

	// ⑤ So sánh
	$h2 = explode( '|', (string) $o( 'ss_h2' ), 2 );
	$h .= '<section id="so-sanh" class="py-16 lg:py-24 bg-white border-y border-slate-200/70"><div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"><div class="text-center max-w-3xl mx-auto mb-12">' . $the( $o( 'ss_the' ), 'bg-orange-100 text-rooty-coral' )
		. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl text-rooty-ocean">' . $e( trim( $h2[0] ) ) . ( isset( $h2[1] ) ? ' <span class="text-slate-400 font-normal">vs</span> ' . $e( trim( $h2[1] ) ) : '' ) . '</h2>'
		. '<p class="text-slate-600 mt-3 text-sm sm:text-base">' . rooty_doan_chu( $o( 'ss_mo_ta' ) ) . '</p></div><div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch">'
		. '<div class="rounded-3xl bg-slate-50 border border-slate-200 p-7 sm:p-8 flex flex-col justify-between"><div><div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-200"><div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-lg"><i class="fa-solid fa-triangle-exclamation"></i></div>'
		. '<div><h3 class="font-sans font-bold text-lg sm:text-xl text-slate-800">' . $e( $o( 'ss_trai_tieu_de' ) ) . '</h3><p class="text-xs text-slate-500">' . $e( $o( 'ss_trai_phu' ) ) . '</p></div></div><ul class="space-y-4 text-sm text-slate-600">';
	foreach ( preg_split( '/\r?\n/', (string) $o( 'ss_trai' ), -1, PREG_SPLIT_NO_EMPTY ) as $d ) {
		$h .= '<li class="flex items-start gap-3"><i class="fa-solid fa-circle-xmark text-rose-500 mt-1 shrink-0"></i><span>' . $y( trim( $d ) ) . '</span></li>';
	}
	$h .= '</ul></div></div><div class="rounded-3xl bg-gradient-to-br from-rooty-ocean to-rooty-tealDark text-white p-7 sm:p-8 shadow-2xl border-2 border-rooty-teal relative overflow-hidden flex flex-col justify-between">'
		. ( '' !== trim( (string) $o( 'ss_phai_nhan' ) ) ? '<div class="absolute top-4 right-4 bg-rooty-amber text-rooty-ocean text-[11px] font-extrabold uppercase px-3 py-1 rounded-full">' . $e( $o( 'ss_phai_nhan' ) ) . '</div>' : '' )
		. '<div><div class="flex items-center gap-3 pb-5 mb-6 border-b border-white/15"><div class="w-11 h-11 rounded-2xl bg-rooty-teal text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-crown text-rooty-amber"></i></div>'
		. '<div><h3 class="font-sans font-bold text-lg sm:text-xl text-white">' . $e( $o( 'ss_phai_tieu_de' ) ) . '</h3><p class="text-xs text-rooty-tealLight">' . $e( $o( 'ss_phai_phu' ) ) . '</p></div></div><ul class="space-y-4 text-sm text-slate-100">';
	foreach ( preg_split( '/\r?\n/', (string) $o( 'ss_phai' ), -1, PREG_SPLIT_NO_EMPTY ) as $d ) {
		$h .= '<li class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-rooty-tealBorder mt-1 shrink-0"></i><span>' . $y( trim( $d ) ) . '</span></li>';
	}
	$h .= '</ul></div><div class="mt-8 pt-5 border-t border-white/15"><a href="#bao-gia" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 text-white font-bold text-sm shadow-glow transition-all"><span>'
		. $e( $o( 'ss_nut' ) ) . '</span><i class="fa-solid fa-arrow-right"></i></a></div></div></div></div></section>';

	// ⑥ Checklist
	$h .= '<section class="py-16 lg:py-24 bg-rooty-sand"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">' . $dau( 'cl' ) . '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">';
	foreach ( (array) $o( 'cl' ) as $c ) {
		$h .= '<div class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-rooty-teal transition-all shadow-sm"><div class="w-11 h-11 rounded-xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-lg mb-4"><i class="fa-solid ' . $fa( $c['icon'] ?? '' ) . '"></i></div>'
			. '<h3 class="font-sans font-bold text-base text-rooty-ocean">' . $e( $c['tieu_de'] ?? '' ) . '</h3><p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">' . $e( $c['mo_ta'] ?? '' ) . '</p></div>';
	}
	$h .= '</div></div></section>';

	// ⑦ Báo giá + form (gửi qua Contact Form 7)
	$uoc = array();
	$g   = function ( $n ) {
		return get_field( 'rt_doan_' . $n, ROOTY_DOAN_TRANG );
	};
	if ( $g( 'uoc_bat' ) && (int) $g( 'uoc_tu' ) > 0 ) { // chưa bật / chưa có giá gốc → ẩn ô ước tính
		$uoc['gốc'] = array( (int) $g( 'uoc_tu' ), max( (int) $g( 'uoc_tu' ), (int) $g( 'uoc_den' ) ) );
		foreach ( (array) $g( 'uoc_cong' ) as $c ) {
			if ( is_array( $c ) && '' !== (string) ( $c['muc'] ?? '' ) ) {
				$uoc[ (string) $c['muc'] ] = array( (int) ( $c['tu'] ?? 0 ), (int) ( ( $c['den'] ?? '' ) !== '' ? $c['den'] : ( $c['tu'] ?? 0 ) ) );
			}
		}
	}
	$tel = preg_replace( '/[^\d+]/', '', (string) $o( 'bg_hotline' ) );
	$h  .= '<section id="bao-gia" class="py-16 lg:py-24 bg-white relative overflow-hidden"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="bg-gradient-to-br from-rooty-ocean via-rooty-oceanLight to-rooty-tealDark rounded-[2rem] shadow-2xl overflow-hidden border border-white/10"><div class="grid grid-cols-1 lg:grid-cols-12">'
		. '<div class="lg:col-span-5 p-8 sm:p-10 lg:p-12 text-white flex flex-col justify-between bg-rooty-ocean/40"><div>'
		. '<span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-rooty-amber/20 text-rooty-amber font-bold text-xs uppercase tracking-wider mb-4 border border-rooty-amber/30"><i class="fa-solid fa-bolt"></i> ' . $e( $o( 'bg_the' ) ) . '</span>'
		. '<h2 class="font-sans font-extrabold text-2xl sm:text-3xl lg:text-4xl leading-tight">' . $e( $o( 'bg_h2' ) ) . '</h2><p class="text-slate-300 mt-4 text-sm sm:text-base leading-relaxed">' . rooty_doan_chu( $o( 'bg_mo_ta' ) ) . '</p>'
		. ( isset( $uoc['gốc'] ) ? '<div class="mt-7 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15"><div class="flex items-center justify-between text-xs text-rooty-tealLight font-semibold uppercase tracking-wider"><span>' . $e( $o( 'bg_uoc_tieu_de' ) ) . '</span><span class="bg-rooty-tealBorder/20 text-rooty-tealBorder px-2 py-0.5 rounded">' . $e( $o( 'bg_uoc_nhan' ) ) . '</span></div>'
			. '<div id="live-estimate-price" class="font-sans font-extrabold text-2xl sm:text-3xl text-rooty-amber mt-1.5"></div><p id="live-estimate-desc" class="text-xs text-slate-300 mt-1.5"></p></div>' : '' )
		. '</div><div class="mt-8 pt-6 border-t border-white/15 space-y-3 text-sm">'
		. '<div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-rooty-teal flex items-center justify-center shrink-0"><i class="fa-solid fa-phone-volume text-white"></i></div><div><p class="text-xs text-slate-300">' . $e( $o( 'bg_hotline_nhan' ) ) . '</p><a href="tel:' . esc_attr( $tel ) . '" class="font-bold text-base text-white hover:text-rooty-amber">' . $e( $o( 'bg_hotline' ) ) . '</a></div></div>'
		. '<div class="flex items-center gap-3"><div class="w-9 h-9 rounded-xl bg-rooty-teal flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot text-white"></i></div><div><p class="text-xs text-slate-300">' . $e( $o( 'bg_dia_chi_nhan' ) ) . '</p><p class="font-semibold text-white">' . $e( $o( 'bg_dia_chi' ) ) . '</p></div></div>'
		. '</div></div><div class="lg:col-span-7 bg-white p-8 sm:p-10 lg:p-12"><form id="proposal-form" class="space-y-5" novalidate>'
		. '<div class="flex items-center justify-between border-b border-slate-100 pb-4"><h3 class="font-sans font-bold text-lg sm:text-xl text-rooty-ocean">' . $e( $o( 'f_tieu_de' ) ) . '</h3><span id="selected-package-badge" class="hidden text-xs font-bold bg-rooty-tealLight text-rooty-teal px-3 py-1 rounded-full"></span></div>'
		. '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2" for="group-size">1. Quy mô đoàn dự kiến *</label>'
		. '<select id="group-size" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm font-semibold text-slate-800 outline-none transition-all">';
	foreach ( rooty_doan_dong( $o( 'f_quy_mo' ) ) as $c ) {
		$h .= '<option value="' . esc_attr( $c[0] ) . '"' . ( 'chọn' === ( $c[2] ?? '' ) ? ' selected' : '' ) . '>' . $e( $c[1] ?? $c[0] ) . '</option>';
	}
	$nut = function ( $k, $lop, $id, $cot ) use ( $o, $e ) {
		$r   = rooty_doan_dong( $o( $k ) );
		$cho = '';
		$s   = '<div class="grid ' . $cot . ' gap-2" id="' . $id . '-selector">';
		foreach ( $r as $c ) {
			$on  = in_array( 'chọn', $c, true );
			$cho = $on ? $c[0] : $cho;
			$s  .= '<button type="button" data-val="' . esc_attr( $c[0] ) . '" class="' . $lop . ( $on ? ' active py-3 px-2 rounded-xl border-2 border-rooty-teal bg-rooty-tealLight text-rooty-teal text-xs sm:text-sm font-bold transition-all' : ' py-3 px-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 hover:border-rooty-teal transition-all' ) . '">'
				. $e( isset( $c[1] ) && 'chọn' !== $c[1] ? $c[1] : $c[0] ) . '</button>';
		}
		return $s . '</div><input type="hidden" id="' . $id . '-input" value="' . esc_attr( $cho ?: ( $r[0][0] ?? '' ) ) . '">';
	};
	$h .= '</select></div><div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">2. Thời gian dự kiến *</label>' . $nut( 'f_thoi_gian', 'dur-btn', 'duration', 'grid-cols-3' ) . '</div></div>'
		. '<div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">3. Hạng lưu trú mong muốn *</label>' . $nut( 'f_luu_tru', 'hotel-btn', 'hotel', 'grid-cols-3' ) . '</div>'
		. '<div><label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">4. Hạng mục cần tổ chức kèm theo</label><div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">';
	foreach ( rooty_doan_dong( $o( 'f_hang_muc' ) ) as $c ) {
		$h .= '<label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-rooty-tealLight/40 cursor-pointer text-xs sm:text-sm font-semibold text-slate-700"><input type="checkbox" value="' . esc_attr( $c[0] ) . '"' . ( 'chọn' === ( $c[1] ?? '' ) ? ' checked' : '' ) . ' class="service-cb w-4 h-4 accent-rooty-teal rounded"><span>' . $e( $c[0] ) . '</span></label>';
	}
	$h .= '</div></div><div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-1">'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="contact-name">Họ &amp; Tên Anh/Chị *</label><input type="text" id="contact-name" required autocomplete="name" placeholder="VD: Chị Lan Anh (HR)" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="contact-phone">Số điện thoại / Zalo *</label><input type="tel" id="contact-phone" required autocomplete="tel" placeholder="0909 xxx xxx" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '<div><label class="block text-xs font-bold text-slate-600 mb-1.5" for="company-name">Tên Doanh Nghiệp *</label><input type="text" id="company-name" required autocomplete="organization" placeholder="VD: Công ty ABC" class="w-full px-3.5 py-3 rounded-xl border border-slate-200 focus:border-rooty-teal focus:ring-2 focus:ring-rooty-teal/20 text-sm outline-none"></div>'
		. '</div><p id="rt-doan-loi" class="hidden text-sm font-semibold text-rose-600"></p></form>'
		. '<div class="rt-doan-cf7">' . do_shortcode( '[contact-form-7 id="' . (int) $o( 'cf7' ) . '"]' ) . '</div>'
		. '<button type="submit" form="proposal-form" class="mt-5 w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 text-white font-bold text-base shadow-glow transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2.5"><i class="fa-solid fa-paper-plane"></i><span>' . $e( $o( 'f_nut' ) ) . '</span></button>'
		. '<p class="text-center text-xs text-slate-400 mt-3"><i class="fa-solid fa-lock mr-1"></i> ' . $e( $o( 'f_bao_mat' ) ) . '</p>'
		. '</div></div></div></div></section>';

	// Hộp lịch trình mẫu + hộp thông báo (như mẫu)
	$h .= '<div id="itinerary-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-rooty-ocean/75 backdrop-blur-sm"><div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">'
		. '<div class="p-6 bg-gradient-to-r from-rooty-ocean to-rooty-teal text-white flex items-start justify-between gap-4"><div><span id="modal-tour-badge" class="inline-block text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full mb-1.5"></span><h3 id="modal-tour-title" class="font-sans font-extrabold text-lg sm:text-xl leading-snug"></h3></div>'
		. '<button type="button" data-doan-dong aria-label="Đóng" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white shrink-0 transition-colors"><i class="fa-solid fa-xmark"></i></button></div>'
		. '<div class="p-6 overflow-y-auto space-y-5 flex-1"><div class="grid grid-cols-3 gap-3 p-3.5 rounded-2xl bg-rooty-sand border border-slate-200/80 text-center">'
		. '<div><p class="text-[11px] text-slate-500 font-semibold">Thời lượng</p><p id="modal-tour-duration" class="text-xs sm:text-sm font-extrabold text-rooty-ocean mt-0.5"></p></div>'
		. '<div class="border-x border-slate-200"><p class="text-[11px] text-slate-500 font-semibold">Quy mô phù hợp</p><p id="modal-tour-size" class="text-xs sm:text-sm font-extrabold text-rooty-ocean mt-0.5"></p></div>'
		. '<div><p class="text-[11px] text-slate-500 font-semibold">Giá tham khảo</p><p id="modal-tour-price" class="rt-gia text-xs sm:text-sm font-extrabold text-rooty-coral mt-0.5"></p></div></div>'
		. '<div id="modal-tour-days" class="space-y-4"></div><div class="p-4 rounded-2xl bg-rooty-tealLight/60 border border-rooty-teal/20 text-xs text-rooty-ocean">' . rooty_doan_chu( $o( 'goi_luu_y' ) ) . '</div></div>'
		. '<div class="p-5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3"><button type="button" data-doan-dong class="w-full sm:w-auto px-5 py-3 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200/70 transition-colors">Đóng lại</button>'
		. '<button type="button" id="modal-select-tour-btn" class="w-full sm:w-auto px-6 py-3 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-rooty-coral to-rooty-amber hover:from-orange-600 hover:to-amber-600 shadow-md transition-all flex items-center justify-center gap-2"><i class="fa-solid fa-check-circle"></i><span>Chọn Gói Này Để Nhận Báo Giá</span></button></div></div></div>'
		. '<div id="feedback-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-rooty-ocean/75 backdrop-blur-sm"><div class="bg-white rounded-3xl max-w-md w-full p-7 text-center shadow-2xl">'
		. '<div id="feedback-icon" class="w-16 h-16 rounded-2xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-3xl mx-auto mb-4"><i class="fa-solid fa-circle-check"></i></div>'
		. '<h3 id="feedback-title" class="font-sans font-extrabold text-xl text-rooty-ocean"></h3><p id="feedback-message" class="text-sm text-slate-600 mt-2.5 leading-relaxed"></p>'
		. '<div id="feedback-summary" class="mt-4 p-4 rounded-2xl bg-rooty-sand border border-slate-200 text-left text-xs text-slate-700 space-y-1.5"></div><div class="mt-6 flex flex-col gap-2.5">'
		. '<a id="feedback-zalo" href="' . esc_url( $o( 'bg_zalo' ) ) . '" target="_blank" rel="noopener" class="hidden w-full py-3 rounded-xl font-bold text-sm text-white bg-rooty-teal hover:bg-rooty-tealDark transition-colors">Chat Zalo ngay</a>'
		. '<a href="tel:' . esc_attr( $tel ) . '" class="w-full py-3 rounded-xl font-bold text-sm text-white bg-rooty-coral hover:bg-orange-600 transition-colors"><i class="fa-solid fa-phone mr-1.5"></i> Gọi Ngay Chuyên Viên: ' . $e( $o( 'bg_hotline' ) ) . '</a>'
		. '<button type="button" data-doan-dong class="w-full py-2.5 rounded-xl font-bold text-xs text-slate-500 hover:bg-slate-100">Đóng thông báo</button></div></div></div>';

	$cfg = array(
		'goi' => $goi, 'uoc' => $uoc,
		'xong_tieu_de' => (string) $o( 'f_xong_tieu_de' ), 'xong' => (string) $o( 'f_xong' ), 'xong_uu_dai' => (string) $o( 'f_xong_uu_dai' ),
		'zalo_tieu_de' => (string) $o( 'zalo_tieu_de' ), 'zalo_mo_ta' => (string) $o( 'zalo_mo_ta' ), 'zalo_dong' => array_map( function ( $d ) {
			return implode( ' | ', $d );
		}, rooty_doan_dong( $o( 'zalo_dong' ) ) ),
	);
	return $h . '<script type="application/json" id="rt-doan-cfg">' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . '</script></div>';
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page( ROOTY_DOAN_TRANG ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	if ( ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) || ( ! $xem && ! get_field( 'rt_doan_bat', ROOTY_DOAN_TRANG ) ) ) {
		return;
	}
	if ( ! get_field( 'rt_doan_bat', ROOTY_DOAN_TRANG ) ) { // link xem thử khi chưa bật: không cho Google lập chỉ mục
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	add_action( 'wp_head', function () {
		echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">' . "\n"
			. '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n"; // phông như mẫu
	}, 20 );
	get_header();
	echo rooty_doan_trang(); // phpcs:ignore — đã escape từng ô
	?>
<style id="rt-doan-css">
<?php echo <<<'RTDOAN'
.rt-v2 *, .rt-v2 ::before, .rt-v2 ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 ::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 *, .rt-v2 ::after, .rt-v2 ::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}.rt-v2 ::after, .rt-v2 ::before{--tw-content:''}.rt-v2, .rt-v2{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:"Be Vietnam Pro", sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}.rt-v2{margin:0;line-height:inherit}.rt-v2 hr{height:0;color:inherit;border-top-width:1px}.rt-v2 abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6{font-size:inherit;font-weight:inherit}.rt-v2 a{color:inherit;text-decoration:inherit}.rt-v2 b, .rt-v2 strong{font-weight:bolder}.rt-v2 code, .rt-v2 kbd, .rt-v2 pre, .rt-v2 samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}.rt-v2 small{font-size:80%}.rt-v2 sub, .rt-v2 sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}.rt-v2 sub{bottom:-.25em}.rt-v2 sup{top:-.5em}.rt-v2 table{text-indent:0;border-color:inherit;border-collapse:collapse}.rt-v2 button, .rt-v2 input, .rt-v2 optgroup, .rt-v2 select, .rt-v2 textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}.rt-v2 button, .rt-v2 select{text-transform:none}.rt-v2 button, .rt-v2 input:where([type=button]), .rt-v2 input:where([type=reset]), .rt-v2 input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}.rt-v2 :-moz-focusring{outline:auto}.rt-v2 :-moz-ui-invalid{box-shadow:none}.rt-v2 progress{vertical-align:baseline}.rt-v2 ::-webkit-inner-spin-button, .rt-v2 ::-webkit-outer-spin-button{height:auto}.rt-v2 [type=search]{-webkit-appearance:textfield;outline-offset:-2px}.rt-v2 ::-webkit-search-decoration{-webkit-appearance:none}.rt-v2 ::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}.rt-v2 summary{display:list-item}.rt-v2 blockquote, .rt-v2 dd, .rt-v2 dl, .rt-v2 figure, .rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6, .rt-v2 hr, .rt-v2 p, .rt-v2 pre{margin:0}.rt-v2 fieldset{margin:0;padding:0}.rt-v2 legend{padding:0}.rt-v2 menu, .rt-v2 ol, .rt-v2 ul{list-style:none;margin:0;padding:0}.rt-v2 dialog{padding:0}.rt-v2 textarea{resize:vertical}.rt-v2 input::placeholder, .rt-v2 textarea::placeholder{opacity:1;color:#9ca3af}.rt-v2 [role=button], .rt-v2 button{cursor:pointer}.rt-v2 :disabled{cursor:default}.rt-v2 audio, .rt-v2 canvas, .rt-v2 embed, .rt-v2 iframe, .rt-v2 img, .rt-v2 object, .rt-v2 svg, .rt-v2 video{display:block;vertical-align:middle}.rt-v2 img, .rt-v2 video{max-width:100%;height:auto}.rt-v2 [hidden]:where(:not([hidden=until-found])){display:none}.rt-v2 .pointer-events-none{pointer-events:none}.rt-v2 .fixed{position:fixed}.rt-v2 .absolute{position:absolute}.rt-v2 .relative{position:relative}.rt-v2 .sticky{position:sticky}.rt-v2 .inset-0{inset:0px}.rt-v2 .inset-x-0{left:0px;right:0px}.rt-v2 .-left-6{left:-24px}.rt-v2 .-right-5{right:-20px}.rt-v2 .-top-5{top:-20px}.rt-v2 .bottom-0{bottom:0px}.rt-v2 .bottom-3{bottom:12px}.rt-v2 .bottom-4{bottom:16px}.rt-v2 .bottom-5{bottom:20px}.rt-v2 .left-0{left:0px}.rt-v2 .left-3{left:12px}.rt-v2 .left-6{left:24px}.rt-v2 .right-0{right:0px}.rt-v2 .right-3{right:12px}.rt-v2 .right-4{right:16px}.rt-v2 .right-5{right:20px}.rt-v2 .right-6{right:24px}.rt-v2 .top-0{top:0px}.rt-v2 .top-1\/3{top:33.333333%}.rt-v2 .top-3{top:12px}.rt-v2 .top-4{top:16px}.rt-v2 .z-10{z-index:10}.rt-v2 .z-40{z-index:40}.rt-v2 .z-50{z-index:50}.rt-v2 .mx-auto{margin-left:auto;margin-right:auto}.rt-v2 .-mb-24{margin-bottom:-96px}.rt-v2 .-ml-24{margin-left:-96px}.rt-v2 .-mr-24{margin-right:-96px}.rt-v2 .-mt-24{margin-top:-96px}.rt-v2 .mb-1{margin-bottom:4px}.rt-v2 .mb-1\.5{margin-bottom:6px}.rt-v2 .mb-10{margin-bottom:40px}.rt-v2 .mb-12{margin-bottom:48px}.rt-v2 .mb-14{margin-bottom:56px}.rt-v2 .mb-2{margin-bottom:8px}.rt-v2 .mb-3{margin-bottom:12px}.rt-v2 .mb-4{margin-bottom:16px}.rt-v2 .mb-6{margin-bottom:24px}.rt-v2 .mb-8{margin-bottom:32px}.rt-v2 .ml-1{margin-left:4px}.rt-v2 .mr-1{margin-right:4px}.rt-v2 .mr-1\.5{margin-right:6px}.rt-v2 .mt-0\.5{margin-top:2px}.rt-v2 .mt-1{margin-top:4px}.rt-v2 .mt-1\.5{margin-top:6px}.rt-v2 .mt-2{margin-top:8px}.rt-v2 .mt-2\.5{margin-top:10px}.rt-v2 .mt-3{margin-top:12px}.rt-v2 .mt-4{margin-top:16px}.rt-v2 .mt-5{margin-top:20px}.rt-v2 .mt-6{margin-top:24px}.rt-v2 .mt-7{margin-top:28px}.rt-v2 .mt-8{margin-top:32px}.rt-v2 .line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}.rt-v2 .block{display:block}.rt-v2 .inline-block{display:inline-block}.rt-v2 .flex{display:flex}.rt-v2 .inline-flex{display:inline-flex}.rt-v2 .grid{display:grid}.rt-v2 .hidden{display:none}.rt-v2 .h-11{height:44px}.rt-v2 .h-14{height:56px}.rt-v2 .h-16{height:64px}.rt-v2 .h-2{height:8px}.rt-v2 .h-4{height:16px}.rt-v2 .h-48{height:192px}.rt-v2 .h-52{height:208px}.rt-v2 .h-6{height:24px}.rt-v2 .h-7{height:28px}.rt-v2 .h-9{height:36px}.rt-v2 .h-96{height:384px}.rt-v2 .h-\[420px\]{height:420px}.rt-v2 .h-full{height:100%}.rt-v2 .max-h-\[90vh\]{max-height:90vh}.rt-v2 .w-11{width:44px}.rt-v2 .w-14{width:56px}.rt-v2 .w-16{width:64px}.rt-v2 .w-2{width:8px}.rt-v2 .w-4{width:16px}.rt-v2 .w-6{width:24px}.rt-v2 .w-7{width:28px}.rt-v2 .w-9{width:36px}.rt-v2 .w-96{width:384px}.rt-v2 .w-full{width:100%}.rt-v2 .max-w-2xl{max-width:672px}.rt-v2 .max-w-3xl{max-width:768px}.rt-v2 .max-w-6xl{max-width:1152px}.rt-v2 .max-w-7xl{max-width:1280px}.rt-v2 .max-w-\[245px\]{max-width:245px}.rt-v2 .max-w-\[255px\]{max-width:255px}.rt-v2 .max-w-md{max-width:448px}.rt-v2 .max-w-xl{max-width:576px}.rt-v2 .flex-1{flex:1 1 0%}.rt-v2 .shrink-0{flex-shrink:0}.rt-v2 .transform{transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .animate-\[fadeIn_0\.2s_ease-out\]{animation:fadeIn 0.2s ease-out}@keyframes bounce{0%, 100%{transform:translateY(-25%);animation-timing-function:cubic-bezier(0.8,0,1,1)}50%{transform:none;animation-timing-function:cubic-bezier(0,0,0.2,1)}}.rt-v2 .animate-bounce{animation:bounce 1s infinite}@keyframes ping{75%, 100%{transform:scale(2);opacity:0}}.rt-v2 .animate-ping{animation:ping 1s cubic-bezier(0, 0, 0.2, 1) infinite}.rt-v2 .cursor-pointer{cursor:pointer}.rt-v2 .grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.rt-v2 .grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .flex-col{flex-direction:column}.rt-v2 .flex-wrap{flex-wrap:wrap}.rt-v2 .items-start{align-items:flex-start}.rt-v2 .items-center{align-items:center}.rt-v2 .items-baseline{align-items:baseline}.rt-v2 .items-stretch{align-items:stretch}.rt-v2 .justify-end{justify-content:flex-end}.rt-v2 .justify-center{justify-content:center}.rt-v2 .justify-between{justify-content:space-between}.rt-v2 .gap-1\.5{gap:6px}.rt-v2 .gap-10{gap:40px}.rt-v2 .gap-2{gap:8px}.rt-v2 .gap-2\.5{gap:10px}.rt-v2 .gap-3{gap:12px}.rt-v2 .gap-3\.5{gap:14px}.rt-v2 .gap-4{gap:16px}.rt-v2 .gap-5{gap:20px}.rt-v2 .gap-6{gap:24px}.rt-v2 .gap-7{gap:28px}.rt-v2 .gap-x-6{column-gap:24px}.rt-v2 .gap-y-2{row-gap:8px}.rt-v2 .space-x-10 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(40px * var(--tw-space-x-reverse));margin-left:calc(40px * calc(1 - var(--tw-space-x-reverse)))}.rt-v2 .space-x-7 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(28px * var(--tw-space-x-reverse));margin-left:calc(28px * calc(1 - var(--tw-space-x-reverse)))}.rt-v2 .space-y-1\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(6px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(6px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(8px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(8px * var(--tw-space-y-reverse))}.rt-v2 .space-y-3 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(12px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(12px * var(--tw-space-y-reverse))}.rt-v2 .space-y-4 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(16px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(16px * var(--tw-space-y-reverse))}.rt-v2 .space-y-5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(20px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(20px * var(--tw-space-y-reverse))}.rt-v2 .space-y-6 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(24px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(24px * var(--tw-space-y-reverse))}.rt-v2 .overflow-hidden{overflow:hidden}.rt-v2 .overflow-y-auto{overflow-y:auto}.rt-v2 .whitespace-nowrap{white-space:nowrap}.rt-v2 .rounded{border-radius:4px}.rt-v2 .rounded-2xl{border-radius:16px}.rt-v2 .rounded-3xl{border-radius:24px}.rt-v2 .rounded-\[32px\]{border-radius:32px}.rt-v2 .rounded-full{border-radius:9999px}.rt-v2 .rounded-md{border-radius:6px}.rt-v2 .rounded-xl{border-radius:12px}.rt-v2 .border{border-width:1px}.rt-v2 .border-2{border-width:2px}.rt-v2 .border-4{border-width:4px}.rt-v2 .border-x{border-left-width:1px;border-right-width:1px}.rt-v2 .border-y{border-top-width:1px;border-bottom-width:1px}.rt-v2 .border-b{border-bottom-width:1px}.rt-v2 .border-t{border-top-width:1px}.rt-v2 .border-rooty-amber\/30{border-color:rgb(252 211 77 / 0.3)}.rt-v2 .border-rooty-teal{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .border-rooty-teal\/20{border-color:rgb(49 130 123 / 0.2)}.rt-v2 .border-rooty-tealBorder{--tw-border-opacity:1;border-color:rgb(201 225 222 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200\/70{border-color:rgb(226 232 240 / 0.7)}.rt-v2 .border-slate-200\/80{border-color:rgb(226 232 240 / 0.8)}.rt-v2 .border-slate-200\/90{border-color:rgb(226 232 240 / 0.9)}.rt-v2 .border-white{--tw-border-opacity:1;border-color:rgb(255 255 255 / var(--tw-border-opacity, 1))}.rt-v2 .border-white\/10{border-color:rgb(255 255 255 / 0.1)}.rt-v2 .border-white\/15{border-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-amber-100{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-black\/40{background-color:rgb(0 0 0 / 0.4)}.rt-v2 .bg-orange-100{--tw-bg-opacity:1;background-color:rgb(255 237 213 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-orange-50{--tw-bg-opacity:1;background-color:rgb(255 247 237 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-amber{--tw-bg-opacity:1;background-color:rgb(252 211 77 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-amber\/10{background-color:rgb(252 211 77 / 0.1)}.rt-v2 .bg-rooty-amber\/20{background-color:rgb(252 211 77 / 0.2)}.rt-v2 .bg-rooty-coral{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-ocean{--tw-bg-opacity:1;background-color:rgb(18 34 38 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-ocean\/40{background-color:rgb(18 34 38 / 0.4)}.rt-v2 .bg-rooty-ocean\/75{background-color:rgb(18 34 38 / 0.75)}.rt-v2 .bg-rooty-ocean\/85{background-color:rgb(18 34 38 / 0.85)}.rt-v2 .bg-rooty-ocean\/90{background-color:rgb(18 34 38 / 0.9)}.rt-v2 .bg-rooty-sand{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-teal{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-teal\/10{background-color:rgb(49 130 123 / 0.1)}.rt-v2 .bg-rooty-tealBorder\/20{background-color:rgb(201 225 222 / 0.2)}.rt-v2 .bg-rooty-tealLight{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-tealLight\/60{background-color:rgb(238 246 245 / 0.6)}.rt-v2 .bg-rose-100{--tw-bg-opacity:1;background-color:rgb(255 228 230 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50\/60{background-color:rgb(248 250 252 / 0.6)}.rt-v2 .bg-slate-50\/70{background-color:rgb(248 250 252 / 0.7)}.rt-v2 .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white\/10{background-color:rgb(255 255 255 / 0.1)}.rt-v2 .bg-white\/15{background-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-white\/20{background-color:rgb(255 255 255 / 0.2)}.rt-v2 .bg-white\/5{background-color:rgb(255 255 255 / 0.05)}.rt-v2 .bg-white\/95{background-color:rgb(255 255 255 / 0.95)}.rt-v2 .bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-br{background-image:linear-gradient(to bottom right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-r{background-image:linear-gradient(to right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-t{background-image:linear-gradient(to top, var(--tw-gradient-stops))}.rt-v2 .from-rooty-coral{--tw-gradient-from:#ea580c var(--tw-gradient-from-position);--tw-gradient-to:rgb(234 88 12 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-rooty-ocean{--tw-gradient-from:#122226 var(--tw-gradient-from-position);--tw-gradient-to:rgb(18 34 38 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-rooty-teal{--tw-gradient-from:#31827b var(--tw-gradient-from-position);--tw-gradient-to:rgb(49 130 123 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-white{--tw-gradient-from:#fff var(--tw-gradient-from-position);--tw-gradient-to:rgb(255 255 255 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .via-rooty-ocean\/25{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(18 34 38 / 0.25) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-ocean\/40{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(18 34 38 / 0.4) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-oceanLight{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #122226 var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-tealLight\/30{--tw-gradient-to:rgb(238 246 245 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(238 246 245 / 0.3) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .to-rooty-amber{--tw-gradient-to:#fcd34d var(--tw-gradient-to-position)}.rt-v2 .to-rooty-ocean{--tw-gradient-to:#122226 var(--tw-gradient-to-position)}.rt-v2 .to-rooty-sand{--tw-gradient-to:#F8FAFC var(--tw-gradient-to-position)}.rt-v2 .to-rooty-teal{--tw-gradient-to:#31827b var(--tw-gradient-to-position)}.rt-v2 .to-rooty-tealDark{--tw-gradient-to:#266862 var(--tw-gradient-to-position)}.rt-v2 .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}.rt-v2 .bg-clip-text{-webkit-background-clip:text;background-clip:text}.rt-v2 .object-cover{object-fit:cover}.rt-v2 .object-center{object-position:center}.rt-v2 .p-2\.5{padding:10px}.rt-v2 .p-3\.5{padding:14px}.rt-v2 .p-4{padding:16px}.rt-v2 .p-5{padding:20px}.rt-v2 .p-6{padding:24px}.rt-v2 .p-7{padding:28px}.rt-v2 .p-8{padding:32px}.rt-v2 .px-2{padding-left:8px;padding-right:8px}.rt-v2 .px-2\.5{padding-left:10px;padding-right:10px}.rt-v2 .px-3{padding-left:12px;padding-right:12px}.rt-v2 .px-3\.5{padding-left:14px;padding-right:14px}.rt-v2 .px-4{padding-left:16px;padding-right:16px}.rt-v2 .px-5{padding-left:20px;padding-right:20px}.rt-v2 .px-6{padding-left:24px;padding-right:24px}.rt-v2 .px-7{padding-left:28px;padding-right:28px}.rt-v2 .py-0\.5{padding-top:2px;padding-bottom:2px}.rt-v2 .py-1{padding-top:4px;padding-bottom:4px}.rt-v2 .py-1\.5{padding-top:6px;padding-bottom:6px}.rt-v2 .py-10{padding-top:40px;padding-bottom:40px}.rt-v2 .py-16{padding-top:64px;padding-bottom:64px}.rt-v2 .py-2{padding-top:8px;padding-bottom:8px}.rt-v2 .py-2\.5{padding-top:10px;padding-bottom:10px}.rt-v2 .py-3{padding-top:12px;padding-bottom:12px}.rt-v2 .py-3\.5{padding-top:14px;padding-bottom:14px}.rt-v2 .py-4{padding-top:16px;padding-bottom:16px}.rt-v2 .pb-16{padding-bottom:64px}.rt-v2 .pb-4{padding-bottom:16px}.rt-v2 .pb-5{padding-bottom:20px}.rt-v2 .pb-6{padding-bottom:24px}.rt-v2 .pl-3\.5{padding-left:14px}.rt-v2 .pl-8{padding-left:32px}.rt-v2 .pr-4{padding-right:16px}.rt-v2 .pt-1{padding-top:4px}.rt-v2 .pt-2{padding-top:8px}.rt-v2 .pt-3{padding-top:12px}.rt-v2 .pt-4{padding-top:16px}.rt-v2 .pt-5{padding-top:20px}.rt-v2 .pt-6{padding-top:24px}.rt-v2 .pt-8{padding-top:32px}.rt-v2 .text-left{text-align:left}.rt-v2 .text-center{text-align:center}.rt-v2 .font-heading{font-family:"Be Vietnam Pro", "Be Vietnam Pro", sans-serif}.rt-v2 .text-2xl{font-size:24px;line-height:32px}.rt-v2 .text-3xl{font-size:30px;line-height:36px}.rt-v2 .text-\[10px\]{font-size:10px}.rt-v2 .text-\[11px\]{font-size:11px}.rt-v2 .text-base{font-size:16px;line-height:24px}.rt-v2 .text-lg{font-size:18px;line-height:28px}.rt-v2 .text-sm{font-size:14px;line-height:20px}.rt-v2 .text-xl{font-size:20px;line-height:28px}.rt-v2 .text-xs{font-size:12px;line-height:16px}.rt-v2 .font-bold{font-weight:700}.rt-v2 .font-extrabold{font-weight:800}.rt-v2 .font-medium{font-weight:500}.rt-v2 .font-normal{font-weight:400}.rt-v2 .font-semibold{font-weight:600}.rt-v2 .uppercase{text-transform:uppercase}.rt-v2 .leading-\[1\.18\]{line-height:1.18}.rt-v2 .leading-relaxed{line-height:1.625}.rt-v2 .leading-snug{line-height:1.375}.rt-v2 .leading-tight{line-height:1.25}.rt-v2 .tracking-tight{letter-spacing:-0.025em}.rt-v2 .tracking-wider{letter-spacing:0.05em}.rt-v2 .tracking-widest{letter-spacing:0.1em}.rt-v2 .text-rooty-amber{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-coral{--tw-text-opacity:1;color:rgb(234 88 12 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-ocean{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-oceanLight{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-teal{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealBorder{--tw-text-opacity:1;color:rgb(201 225 222 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealDark{--tw-text-opacity:1;color:rgb(38 104 98 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealLight{--tw-text-opacity:1;color:rgb(238 246 245 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-500{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-600{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-100{--tw-text-opacity:1;color:rgb(241 245 249 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-200{--tw-text-opacity:1;color:rgb(226 232 240 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59 / var(--tw-text-opacity, 1))}.rt-v2 .text-transparent{color:transparent}.rt-v2 .text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .text-white\/30{color:rgb(255 255 255 / 0.3)}.rt-v2 .accent-rooty-teal{accent-color:#31827b}.rt-v2 .opacity-10{opacity:0.1}.rt-v2 .opacity-75{opacity:0.75}.rt-v2 .opacity-95{opacity:0.95}.rt-v2 .shadow{--tw-shadow:0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color), 0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-card{--tw-shadow:0 4px 24px rgba(50, 104, 91, 0.08);--tw-shadow-colored:0 4px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-glow{--tw-shadow:0 10px 30px -5px rgba(234, 88, 12, 0.4);--tw-shadow-colored:0 10px 30px -5px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-md{--tw-shadow:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-sm{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-soft{--tw-shadow:0 10px 40px -10px rgba(10, 29, 24, 0.08);--tw-shadow-colored:0 10px 40px -10px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-xl{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .outline-none{outline:2px solid transparent;outline-offset:2px}.rt-v2 .blur-3xl{--tw-blur:blur(64px);filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.rt-v2 .backdrop-blur-md{--tw-backdrop-blur:blur(12px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .transition-all{transition-property:all;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .transition-colors{transition-property:color, background-color, border-color, fill, stroke, -webkit-text-decoration-color;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, -webkit-text-decoration-color;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .transition-transform{transition-property:transform;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .duration-300{transition-duration:300ms}.rt-v2 .duration-500{transition-duration:500ms}.rt-v2 .hover\:-translate-y-0\.5:hover{--tw-translate-y:-2px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:-translate-y-1:hover{--tw-translate-y:-4px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:-translate-y-1\.5:hover{--tw-translate-y:-6px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:border-rooty-teal:hover{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .hover\:border-rooty-teal\/40:hover{border-color:rgb(49 130 123 / 0.4)}.rt-v2 .hover\:border-rooty-teal\/50:hover{border-color:rgb(49 130 123 / 0.5)}.rt-v2 .hover\:border-rooty-tealBorder\/40:hover{border-color:rgb(201 225 222 / 0.4)}.rt-v2 .hover\:bg-black\/60:hover{background-color:rgb(0 0 0 / 0.6)}.rt-v2 .hover\:bg-orange-600:hover{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-teal:hover{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealDark:hover{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealLight:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealLight\/40:hover{background-color:rgb(238 246 245 / 0.4)}.rt-v2 .hover\:bg-rooty-tealLight\/50:hover{background-color:rgb(238 246 245 / 0.5)}.rt-v2 .hover\:bg-slate-100:hover{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200:hover{--tw-bg-opacity:1;background-color:rgb(226 232 240 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200\/70:hover{background-color:rgb(226 232 240 / 0.7)}.rt-v2 .hover\:bg-slate-200\/80:hover{background-color:rgb(226 232 240 / 0.8)}.rt-v2 .hover\:bg-white\/25:hover{background-color:rgb(255 255 255 / 0.25)}.rt-v2 .hover\:from-orange-600:hover{--tw-gradient-from:#ea580c var(--tw-gradient-from-position);--tw-gradient-to:rgb(234 88 12 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .hover\:to-amber-600:hover{--tw-gradient-to:#e5b733 var(--tw-gradient-to-position)}.rt-v2 .hover\:text-amber-300:hover{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-rooty-amber:hover{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-rooty-teal:hover{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:underline:hover{-webkit-text-decoration-line:underline;text-decoration-line:underline}.rt-v2 .focus\:border-rooty-teal:focus{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .focus\:bg-white:focus{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.rt-v2 .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.rt-v2 .focus\:ring-rooty-teal\/20:focus{--tw-ring-color:rgb(49 130 123 / 0.2)}.rt-v2 .group:hover .group-hover\:scale-105{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .group:hover .group-hover\:text-rooty-teal{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}@media (min-width: 640px){.rt-v2 .sm\:flex{display:flex}.rt-v2 .sm\:h-20{height:80px}.rt-v2 .sm\:h-\[480px\]{height:480px}.rt-v2 .sm\:w-auto{width:auto}.rt-v2 .sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .sm\:flex-row{flex-direction:row}.rt-v2 .sm\:items-center{align-items:center}.rt-v2 .sm\:gap-10{gap:40px}.rt-v2 .sm\:gap-6{gap:24px}.rt-v2 .sm\:p-10{padding:40px}.rt-v2 .sm\:p-6{padding:24px}.rt-v2 .sm\:p-8{padding:32px}.rt-v2 .sm\:px-6{padding-left:24px;padding-right:24px}.rt-v2 .sm\:text-3xl{font-size:30px;line-height:36px}.rt-v2 .sm\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .sm\:text-base{font-size:16px;line-height:24px}.rt-v2 .sm\:text-lg{font-size:18px;line-height:28px}.rt-v2 .sm\:text-sm{font-size:14px;line-height:20px}.rt-v2 .sm\:text-xl{font-size:20px;line-height:28px}}@media (min-width: 768px){.rt-v2 .md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .md\:flex-row{flex-direction:row}.rt-v2 .md\:items-end{align-items:flex-end}}@media (min-width: 1024px){.rt-v2 .lg\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .lg\:col-span-7{grid-column:span 7 / span 7}.rt-v2 .lg\:flex{display:flex}.rt-v2 .lg\:hidden{display:none}.rt-v2 .lg\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.rt-v2 .lg\:flex-row{flex-direction:row}.rt-v2 .lg\:items-end{align-items:flex-end}.rt-v2 .lg\:gap-12{gap:48px}.rt-v2 .lg\:gap-8{gap:32px}.rt-v2 .lg\:p-12{padding:48px}.rt-v2 .lg\:px-8{padding-left:32px;padding-right:32px}.rt-v2 .lg\:py-24{padding-top:96px;padding-bottom:96px}.rt-v2 .lg\:pb-24{padding-bottom:96px}.rt-v2 .lg\:pt-14{padding-top:56px}.rt-v2 .lg\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .lg\:text-\[46px\]{font-size:46px}}@keyframes marquee{0%{ transform: translateX(0%); }100%{ transform: translateX(-50%); }}.rt-v2 .animate-marquee{
            display: flex;
            width: max-content;
            animation: marquee 32s linear infinite;
        }.rt-v2 .animate-marquee:hover{
            animation-play-state: paused;
        }@keyframes floatSlow{0%, 100%{ transform: translateY(0px); }50%{ transform: translateY(-8px); }}.rt-v2 .animate-float{
            animation: floatSlow 4s ease-in-out infinite;
        }.rt-v2 .animate-float-delay{
            animation: floatSlow 4.5s ease-in-out 1.5s infinite;
        }.rt-v2 ::-webkit-scrollbar{
            width: 8px;
        }.rt-v2 ::-webkit-scrollbar-track{
            background: #F8FAFC;
        }.rt-v2 ::-webkit-scrollbar-thumb{
            background: #CBD5E1;
            border-radius: 9999px;
        }.rt-v2 ::-webkit-scrollbar-thumb:hover{
            background: #31827b;
        }.rt-v2 *, .rt-v2 ::before, .rt-v2 ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 ::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 *, .rt-v2 ::after, .rt-v2 ::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}.rt-v2 ::after, .rt-v2 ::before{--tw-content:''}.rt-v2, .rt-v2{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:"Be Vietnam Pro", sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}.rt-v2{margin:0;line-height:inherit}.rt-v2 hr{height:0;color:inherit;border-top-width:1px}.rt-v2 abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6{font-size:inherit;font-weight:inherit}.rt-v2 a{color:inherit;text-decoration:inherit}.rt-v2 b, .rt-v2 strong{font-weight:bolder}.rt-v2 code, .rt-v2 kbd, .rt-v2 pre, .rt-v2 samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}.rt-v2 small{font-size:80%}.rt-v2 sub, .rt-v2 sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}.rt-v2 sub{bottom:-.25em}.rt-v2 sup{top:-.5em}.rt-v2 table{text-indent:0;border-color:inherit;border-collapse:collapse}.rt-v2 button, .rt-v2 input, .rt-v2 optgroup, .rt-v2 select, .rt-v2 textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}.rt-v2 button, .rt-v2 select{text-transform:none}.rt-v2 button, .rt-v2 input:where([type=button]), .rt-v2 input:where([type=reset]), .rt-v2 input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}.rt-v2 :-moz-focusring{outline:auto}.rt-v2 :-moz-ui-invalid{box-shadow:none}.rt-v2 progress{vertical-align:baseline}.rt-v2 ::-webkit-inner-spin-button, .rt-v2 ::-webkit-outer-spin-button{height:auto}.rt-v2 [type=search]{-webkit-appearance:textfield;outline-offset:-2px}.rt-v2 ::-webkit-search-decoration{-webkit-appearance:none}.rt-v2 ::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}.rt-v2 summary{display:list-item}.rt-v2 blockquote, .rt-v2 dd, .rt-v2 dl, .rt-v2 figure, .rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6, .rt-v2 hr, .rt-v2 p, .rt-v2 pre{margin:0}.rt-v2 fieldset{margin:0;padding:0}.rt-v2 legend{padding:0}.rt-v2 menu, .rt-v2 ol, .rt-v2 ul{list-style:none;margin:0;padding:0}.rt-v2 dialog{padding:0}.rt-v2 textarea{resize:vertical}.rt-v2 input::placeholder, .rt-v2 textarea::placeholder{opacity:1;color:#9ca3af}.rt-v2 [role=button], .rt-v2 button{cursor:pointer}.rt-v2 :disabled{cursor:default}.rt-v2 audio, .rt-v2 canvas, .rt-v2 embed, .rt-v2 iframe, .rt-v2 img, .rt-v2 object, .rt-v2 svg, .rt-v2 video{display:block;vertical-align:middle}.rt-v2 img, .rt-v2 video{max-width:100%;height:auto}.rt-v2 [hidden]:where(:not([hidden=until-found])){display:none}.rt-v2 .pointer-events-none{pointer-events:none}.rt-v2 .fixed{position:fixed}.rt-v2 .absolute{position:absolute}.rt-v2 .relative{position:relative}.rt-v2 .sticky{position:sticky}.rt-v2 .inset-0{inset:0px}.rt-v2 .inset-x-0{left:0px;right:0px}.rt-v2 .-left-6{left:-24px}.rt-v2 .-right-5{right:-20px}.rt-v2 .-top-5{top:-20px}.rt-v2 .bottom-0{bottom:0px}.rt-v2 .bottom-4{bottom:16px}.rt-v2 .bottom-5{bottom:20px}.rt-v2 .left-0{left:0px}.rt-v2 .left-3{left:12px}.rt-v2 .left-6{left:24px}.rt-v2 .right-0{right:0px}.rt-v2 .right-4{right:16px}.rt-v2 .right-5{right:20px}.rt-v2 .right-6{right:24px}.rt-v2 .top-0{top:0px}.rt-v2 .top-1\/3{top:33.333333%}.rt-v2 .top-3{top:12px}.rt-v2 .top-4{top:16px}.rt-v2 .bottom-3{bottom:12px}.rt-v2 .right-3{right:12px}.rt-v2 .z-10{z-index:10}.rt-v2 .z-40{z-index:40}.rt-v2 .z-50{z-index:50}.rt-v2 .mx-auto{margin-left:auto;margin-right:auto}.rt-v2 .-mb-24{margin-bottom:-96px}.rt-v2 .-ml-24{margin-left:-96px}.rt-v2 .-mr-24{margin-right:-96px}.rt-v2 .-mt-24{margin-top:-96px}.rt-v2 .mb-1{margin-bottom:4px}.rt-v2 .mb-1\.5{margin-bottom:6px}.rt-v2 .mb-10{margin-bottom:40px}.rt-v2 .mb-12{margin-bottom:48px}.rt-v2 .mb-14{margin-bottom:56px}.rt-v2 .mb-2{margin-bottom:8px}.rt-v2 .mb-3{margin-bottom:12px}.rt-v2 .mb-4{margin-bottom:16px}.rt-v2 .mb-6{margin-bottom:24px}.rt-v2 .mb-8{margin-bottom:32px}.rt-v2 .ml-1{margin-left:4px}.rt-v2 .mr-1{margin-right:4px}.rt-v2 .mr-1\.5{margin-right:6px}.rt-v2 .mt-0\.5{margin-top:2px}.rt-v2 .mt-1{margin-top:4px}.rt-v2 .mt-1\.5{margin-top:6px}.rt-v2 .mt-2{margin-top:8px}.rt-v2 .mt-2\.5{margin-top:10px}.rt-v2 .mt-3{margin-top:12px}.rt-v2 .mt-4{margin-top:16px}.rt-v2 .mt-5{margin-top:20px}.rt-v2 .mt-6{margin-top:24px}.rt-v2 .mt-7{margin-top:28px}.rt-v2 .mt-8{margin-top:32px}.rt-v2 .line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}.rt-v2 .block{display:block}.rt-v2 .inline-block{display:inline-block}.rt-v2 .flex{display:flex}.rt-v2 .inline-flex{display:inline-flex}.rt-v2 .grid{display:grid}.rt-v2 .hidden{display:none}.rt-v2 .h-11{height:44px}.rt-v2 .h-14{height:56px}.rt-v2 .h-16{height:64px}.rt-v2 .h-2{height:8px}.rt-v2 .h-4{height:16px}.rt-v2 .h-48{height:192px}.rt-v2 .h-52{height:208px}.rt-v2 .h-6{height:24px}.rt-v2 .h-7{height:28px}.rt-v2 .h-9{height:36px}.rt-v2 .h-96{height:384px}.rt-v2 .h-\[420px\]{height:420px}.rt-v2 .h-full{height:100%}.rt-v2 .max-h-\[90vh\]{max-height:90vh}.rt-v2 .w-11{width:44px}.rt-v2 .w-14{width:56px}.rt-v2 .w-16{width:64px}.rt-v2 .w-2{width:8px}.rt-v2 .w-4{width:16px}.rt-v2 .w-6{width:24px}.rt-v2 .w-7{width:28px}.rt-v2 .w-9{width:36px}.rt-v2 .w-96{width:384px}.rt-v2 .w-full{width:100%}.rt-v2 .max-w-2xl{max-width:672px}.rt-v2 .max-w-3xl{max-width:768px}.rt-v2 .max-w-6xl{max-width:1152px}.rt-v2 .max-w-7xl{max-width:1280px}.rt-v2 .max-w-\[245px\]{max-width:245px}.rt-v2 .max-w-\[255px\]{max-width:255px}.rt-v2 .max-w-md{max-width:448px}.rt-v2 .max-w-xl{max-width:576px}.rt-v2 .flex-1{flex:1 1 0%}.rt-v2 .shrink-0{flex-shrink:0}.rt-v2 .transform{transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .animate-\[fadeIn_0\.2s_ease-out\]{animation:fadeIn 0.2s ease-out}@keyframes bounce{0%, 100%{transform:translateY(-25%);animation-timing-function:cubic-bezier(0.8,0,1,1)}50%{transform:none;animation-timing-function:cubic-bezier(0,0,0.2,1)}}.rt-v2 .animate-bounce{animation:bounce 1s infinite}@keyframes ping{75%, 100%{transform:scale(2);opacity:0}}.rt-v2 .animate-ping{animation:ping 1s cubic-bezier(0, 0, 0.2, 1) infinite}.rt-v2 .cursor-pointer{cursor:pointer}.rt-v2 .grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.rt-v2 .grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .flex-col{flex-direction:column}.rt-v2 .flex-wrap{flex-wrap:wrap}.rt-v2 .items-start{align-items:flex-start}.rt-v2 .items-center{align-items:center}.rt-v2 .items-baseline{align-items:baseline}.rt-v2 .items-stretch{align-items:stretch}.rt-v2 .justify-end{justify-content:flex-end}.rt-v2 .justify-center{justify-content:center}.rt-v2 .justify-between{justify-content:space-between}.rt-v2 .gap-1\.5{gap:6px}.rt-v2 .gap-10{gap:40px}.rt-v2 .gap-2{gap:8px}.rt-v2 .gap-2\.5{gap:10px}.rt-v2 .gap-3{gap:12px}.rt-v2 .gap-3\.5{gap:14px}.rt-v2 .gap-4{gap:16px}.rt-v2 .gap-5{gap:20px}.rt-v2 .gap-6{gap:24px}.rt-v2 .gap-7{gap:28px}.rt-v2 .gap-x-6{column-gap:24px}.rt-v2 .gap-y-2{row-gap:8px}.rt-v2 .space-x-10 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(40px * var(--tw-space-x-reverse));margin-left:calc(40px * calc(1 - var(--tw-space-x-reverse)))}.rt-v2 .space-x-7 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(28px * var(--tw-space-x-reverse));margin-left:calc(28px * calc(1 - var(--tw-space-x-reverse)))}.rt-v2 .space-y-1\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(6px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(6px * var(--tw-space-y-reverse))}.rt-v2 .space-y-3 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(12px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(12px * var(--tw-space-y-reverse))}.rt-v2 .space-y-4 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(16px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(16px * var(--tw-space-y-reverse))}.rt-v2 .space-y-5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(20px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(20px * var(--tw-space-y-reverse))}.rt-v2 .space-y-6 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(24px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(24px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(8px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(8px * var(--tw-space-y-reverse))}.rt-v2 .overflow-hidden{overflow:hidden}.rt-v2 .overflow-y-auto{overflow-y:auto}.rt-v2 .scroll-smooth{scroll-behavior:smooth}.rt-v2 .whitespace-nowrap{white-space:nowrap}.rt-v2 .rounded{border-radius:4px}.rt-v2 .rounded-2xl{border-radius:16px}.rt-v2 .rounded-3xl{border-radius:24px}.rt-v2 .rounded-\[32px\]{border-radius:32px}.rt-v2 .rounded-full{border-radius:9999px}.rt-v2 .rounded-md{border-radius:6px}.rt-v2 .rounded-xl{border-radius:12px}.rt-v2 .border{border-width:1px}.rt-v2 .border-2{border-width:2px}.rt-v2 .border-4{border-width:4px}.rt-v2 .border-x{border-left-width:1px;border-right-width:1px}.rt-v2 .border-y{border-top-width:1px;border-bottom-width:1px}.rt-v2 .border-b{border-bottom-width:1px}.rt-v2 .border-t{border-top-width:1px}.rt-v2 .border-rooty-amber\/30{border-color:rgb(252 211 77 / 0.3)}.rt-v2 .border-rooty-teal{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .border-rooty-teal\/20{border-color:rgb(49 130 123 / 0.2)}.rt-v2 .border-rooty-tealBorder{--tw-border-opacity:1;border-color:rgb(201 225 222 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200\/70{border-color:rgb(226 232 240 / 0.7)}.rt-v2 .border-slate-200\/80{border-color:rgb(226 232 240 / 0.8)}.rt-v2 .border-slate-200\/90{border-color:rgb(226 232 240 / 0.9)}.rt-v2 .border-white{--tw-border-opacity:1;border-color:rgb(255 255 255 / var(--tw-border-opacity, 1))}.rt-v2 .border-white\/10{border-color:rgb(255 255 255 / 0.1)}.rt-v2 .border-white\/15{border-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-amber-100{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-black\/40{background-color:rgb(0 0 0 / 0.4)}.rt-v2 .bg-orange-100{--tw-bg-opacity:1;background-color:rgb(255 237 213 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-orange-50{--tw-bg-opacity:1;background-color:rgb(255 247 237 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-amber{--tw-bg-opacity:1;background-color:rgb(252 211 77 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-amber\/10{background-color:rgb(252 211 77 / 0.1)}.rt-v2 .bg-rooty-amber\/20{background-color:rgb(252 211 77 / 0.2)}.rt-v2 .bg-rooty-coral{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-ocean{--tw-bg-opacity:1;background-color:rgb(18 34 38 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-ocean\/40{background-color:rgb(18 34 38 / 0.4)}.rt-v2 .bg-rooty-ocean\/75{background-color:rgb(18 34 38 / 0.75)}.rt-v2 .bg-rooty-ocean\/85{background-color:rgb(18 34 38 / 0.85)}.rt-v2 .bg-rooty-sand{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-teal{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-teal\/10{background-color:rgb(49 130 123 / 0.1)}.rt-v2 .bg-rooty-tealBorder\/20{background-color:rgb(201 225 222 / 0.2)}.rt-v2 .bg-rooty-tealLight{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rooty-tealLight\/60{background-color:rgb(238 246 245 / 0.6)}.rt-v2 .bg-rose-100{--tw-bg-opacity:1;background-color:rgb(255 228 230 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50\/70{background-color:rgb(248 250 252 / 0.7)}.rt-v2 .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white\/10{background-color:rgb(255 255 255 / 0.1)}.rt-v2 .bg-white\/15{background-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-white\/20{background-color:rgb(255 255 255 / 0.2)}.rt-v2 .bg-white\/5{background-color:rgb(255 255 255 / 0.05)}.rt-v2 .bg-white\/95{background-color:rgb(255 255 255 / 0.95)}.rt-v2 .bg-rooty-ocean\/90{background-color:rgb(18 34 38 / 0.9)}.rt-v2 .bg-slate-50\/60{background-color:rgb(248 250 252 / 0.6)}.rt-v2 .bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-br{background-image:linear-gradient(to bottom right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-r{background-image:linear-gradient(to right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-t{background-image:linear-gradient(to top, var(--tw-gradient-stops))}.rt-v2 .from-rooty-coral{--tw-gradient-from:#ea580c var(--tw-gradient-from-position);--tw-gradient-to:rgb(234 88 12 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-rooty-ocean{--tw-gradient-from:#122226 var(--tw-gradient-from-position);--tw-gradient-to:rgb(18 34 38 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-rooty-teal{--tw-gradient-from:#31827b var(--tw-gradient-from-position);--tw-gradient-to:rgb(49 130 123 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-white{--tw-gradient-from:#fff var(--tw-gradient-from-position);--tw-gradient-to:rgb(255 255 255 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .via-rooty-ocean\/25{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(18 34 38 / 0.25) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-ocean\/40{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(18 34 38 / 0.4) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-oceanLight{--tw-gradient-to:rgb(18 34 38 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #122226 var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-rooty-tealLight\/30{--tw-gradient-to:rgb(238 246 245 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(238 246 245 / 0.3) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .to-rooty-amber{--tw-gradient-to:#fcd34d var(--tw-gradient-to-position)}.rt-v2 .to-rooty-ocean{--tw-gradient-to:#122226 var(--tw-gradient-to-position)}.rt-v2 .to-rooty-sand{--tw-gradient-to:#F8FAFC var(--tw-gradient-to-position)}.rt-v2 .to-rooty-teal{--tw-gradient-to:#31827b var(--tw-gradient-to-position)}.rt-v2 .to-rooty-tealDark{--tw-gradient-to:#266862 var(--tw-gradient-to-position)}.rt-v2 .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}.rt-v2 .bg-clip-text{-webkit-background-clip:text;background-clip:text}.rt-v2 .object-cover{object-fit:cover}.rt-v2 .object-center{object-position:center}.rt-v2 .p-2\.5{padding:10px}.rt-v2 .p-3\.5{padding:14px}.rt-v2 .p-4{padding:16px}.rt-v2 .p-5{padding:20px}.rt-v2 .p-6{padding:24px}.rt-v2 .p-7{padding:28px}.rt-v2 .p-8{padding:32px}.rt-v2 .px-2{padding-left:8px;padding-right:8px}.rt-v2 .px-2\.5{padding-left:10px;padding-right:10px}.rt-v2 .px-3{padding-left:12px;padding-right:12px}.rt-v2 .px-3\.5{padding-left:14px;padding-right:14px}.rt-v2 .px-4{padding-left:16px;padding-right:16px}.rt-v2 .px-5{padding-left:20px;padding-right:20px}.rt-v2 .px-6{padding-left:24px;padding-right:24px}.rt-v2 .px-7{padding-left:28px;padding-right:28px}.rt-v2 .py-0\.5{padding-top:2px;padding-bottom:2px}.rt-v2 .py-1{padding-top:4px;padding-bottom:4px}.rt-v2 .py-1\.5{padding-top:6px;padding-bottom:6px}.rt-v2 .py-10{padding-top:40px;padding-bottom:40px}.rt-v2 .py-16{padding-top:64px;padding-bottom:64px}.rt-v2 .py-2{padding-top:8px;padding-bottom:8px}.rt-v2 .py-2\.5{padding-top:10px;padding-bottom:10px}.rt-v2 .py-3{padding-top:12px;padding-bottom:12px}.rt-v2 .py-3\.5{padding-top:14px;padding-bottom:14px}.rt-v2 .py-4{padding-top:16px;padding-bottom:16px}.rt-v2 .pb-16{padding-bottom:64px}.rt-v2 .pb-4{padding-bottom:16px}.rt-v2 .pb-5{padding-bottom:20px}.rt-v2 .pb-6{padding-bottom:24px}.rt-v2 .pl-3\.5{padding-left:14px}.rt-v2 .pr-4{padding-right:16px}.rt-v2 .pt-1{padding-top:4px}.rt-v2 .pt-2{padding-top:8px}.rt-v2 .pt-3{padding-top:12px}.rt-v2 .pt-4{padding-top:16px}.rt-v2 .pt-5{padding-top:20px}.rt-v2 .pt-6{padding-top:24px}.rt-v2 .pt-8{padding-top:32px}.rt-v2 .text-left{text-align:left}.rt-v2 .text-center{text-align:center}.rt-v2 .font-heading{font-family:"Be Vietnam Pro", "Be Vietnam Pro", sans-serif}.rt-v2 .text-2xl{font-size:24px;line-height:32px}.rt-v2 .text-3xl{font-size:30px;line-height:36px}.rt-v2 .text-\[10px\]{font-size:10px}.rt-v2 .text-\[11px\]{font-size:11px}.rt-v2 .text-base{font-size:16px;line-height:24px}.rt-v2 .text-lg{font-size:18px;line-height:28px}.rt-v2 .text-sm{font-size:14px;line-height:20px}.rt-v2 .text-xl{font-size:20px;line-height:28px}.rt-v2 .text-xs{font-size:12px;line-height:16px}.rt-v2 .font-bold{font-weight:700}.rt-v2 .font-extrabold{font-weight:800}.rt-v2 .font-medium{font-weight:500}.rt-v2 .font-normal{font-weight:400}.rt-v2 .font-semibold{font-weight:600}.rt-v2 .uppercase{text-transform:uppercase}.rt-v2 .leading-\[1\.18\]{line-height:1.18}.rt-v2 .leading-relaxed{line-height:1.625}.rt-v2 .leading-snug{line-height:1.375}.rt-v2 .leading-tight{line-height:1.25}.rt-v2 .tracking-tight{letter-spacing:-0.025em}.rt-v2 .tracking-wider{letter-spacing:0.05em}.rt-v2 .tracking-widest{letter-spacing:0.1em}.rt-v2 .text-rooty-amber{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-coral{--tw-text-opacity:1;color:rgb(234 88 12 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-ocean{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-oceanLight{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-teal{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealBorder{--tw-text-opacity:1;color:rgb(201 225 222 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealDark{--tw-text-opacity:1;color:rgb(38 104 98 / var(--tw-text-opacity, 1))}.rt-v2 .text-rooty-tealLight{--tw-text-opacity:1;color:rgb(238 246 245 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-500{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-600{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-100{--tw-text-opacity:1;color:rgb(241 245 249 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-200{--tw-text-opacity:1;color:rgb(226 232 240 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59 / var(--tw-text-opacity, 1))}.rt-v2 .text-transparent{color:transparent}.rt-v2 .text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .text-white\/30{color:rgb(255 255 255 / 0.3)}.rt-v2 .antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.rt-v2 .accent-rooty-teal{accent-color:#31827b}.rt-v2 .opacity-10{opacity:0.1}.rt-v2 .opacity-75{opacity:0.75}.rt-v2 .opacity-95{opacity:0.95}.rt-v2 .shadow{--tw-shadow:0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color), 0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-card{--tw-shadow:0 4px 24px rgba(50, 104, 91, 0.08);--tw-shadow-colored:0 4px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-glow{--tw-shadow:0 10px 30px -5px rgba(234, 88, 12, 0.4);--tw-shadow-colored:0 10px 30px -5px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-md{--tw-shadow:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-sm{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-soft{--tw-shadow:0 10px 40px -10px rgba(10, 29, 24, 0.08);--tw-shadow-colored:0 10px 40px -10px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-xl{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .outline-none{outline:2px solid transparent;outline-offset:2px}.rt-v2 .blur-3xl{--tw-blur:blur(64px);filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.rt-v2 .backdrop-blur-md{--tw-backdrop-blur:blur(12px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .transition-all{transition-property:all;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .transition-colors{transition-property:color, background-color, border-color, fill, stroke, -webkit-text-decoration-color;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, -webkit-text-decoration-color;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .transition-transform{transition-property:transform;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .duration-300{transition-duration:300ms}.rt-v2 .duration-500{transition-duration:500ms}.rt-v2 .selection\:bg-rooty-teal *::selection{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .selection\:bg-rooty-teal::selection{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:-translate-y-0\.5:hover{--tw-translate-y:-2px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:-translate-y-1\.5:hover{--tw-translate-y:-6px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:-translate-y-1:hover{--tw-translate-y:-4px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:border-rooty-teal:hover{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .hover\:border-rooty-teal\/40:hover{border-color:rgb(49 130 123 / 0.4)}.rt-v2 .hover\:border-rooty-tealBorder\/40:hover{border-color:rgb(201 225 222 / 0.4)}.rt-v2 .hover\:border-rooty-teal\/50:hover{border-color:rgb(49 130 123 / 0.5)}.rt-v2 .hover\:bg-black\/60:hover{background-color:rgb(0 0 0 / 0.6)}.rt-v2 .hover\:bg-orange-600:hover{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-teal:hover{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealDark:hover{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealLight:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-rooty-tealLight\/40:hover{background-color:rgb(238 246 245 / 0.4)}.rt-v2 .hover\:bg-rooty-tealLight\/50:hover{background-color:rgb(238 246 245 / 0.5)}.rt-v2 .hover\:bg-slate-100:hover{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200:hover{--tw-bg-opacity:1;background-color:rgb(226 232 240 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200\/70:hover{background-color:rgb(226 232 240 / 0.7)}.rt-v2 .hover\:bg-slate-200\/80:hover{background-color:rgb(226 232 240 / 0.8)}.rt-v2 .hover\:bg-white\/25:hover{background-color:rgb(255 255 255 / 0.25)}.rt-v2 .hover\:from-orange-600:hover{--tw-gradient-from:#ea580c var(--tw-gradient-from-position);--tw-gradient-to:rgb(234 88 12 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .hover\:to-amber-600:hover{--tw-gradient-to:#e5b733 var(--tw-gradient-to-position)}.rt-v2 .hover\:text-amber-300:hover{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-rooty-amber:hover{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-rooty-teal:hover{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:underline:hover{-webkit-text-decoration-line:underline;text-decoration-line:underline}.rt-v2 .focus\:border-rooty-teal:focus{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .focus\:bg-white:focus{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.rt-v2 .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.rt-v2 .focus\:ring-rooty-teal\/20:focus{--tw-ring-color:rgb(49 130 123 / 0.2)}.rt-v2 .group:hover .group-hover\:scale-105{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .group:hover .group-hover\:text-rooty-teal{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}@media (min-width: 640px){.rt-v2 .sm\:flex{display:flex}.rt-v2 .sm\:h-20{height:80px}.rt-v2 .sm\:h-\[480px\]{height:480px}.rt-v2 .sm\:w-auto{width:auto}.rt-v2 .sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .sm\:flex-row{flex-direction:row}.rt-v2 .sm\:items-center{align-items:center}.rt-v2 .sm\:gap-10{gap:40px}.rt-v2 .sm\:gap-6{gap:24px}.rt-v2 .sm\:p-10{padding:40px}.rt-v2 .sm\:p-6{padding:24px}.rt-v2 .sm\:p-8{padding:32px}.rt-v2 .sm\:px-6{padding-left:24px;padding-right:24px}.rt-v2 .sm\:text-3xl{font-size:30px;line-height:36px}.rt-v2 .sm\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .sm\:text-base{font-size:16px;line-height:24px}.rt-v2 .sm\:text-lg{font-size:18px;line-height:28px}.rt-v2 .sm\:text-sm{font-size:14px;line-height:20px}.rt-v2 .sm\:text-xl{font-size:20px;line-height:28px}}@media (min-width: 768px){.rt-v2 .md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .md\:flex-row{flex-direction:row}.rt-v2 .md\:items-end{align-items:flex-end}}@media (min-width: 1024px){.rt-v2 .lg\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .lg\:col-span-7{grid-column:span 7 / span 7}.rt-v2 .lg\:flex{display:flex}.rt-v2 .lg\:hidden{display:none}.rt-v2 .lg\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.rt-v2 .lg\:flex-row{flex-direction:row}.rt-v2 .lg\:items-end{align-items:flex-end}.rt-v2 .lg\:gap-12{gap:48px}.rt-v2 .lg\:gap-8{gap:32px}.rt-v2 .lg\:p-12{padding:48px}.rt-v2 .lg\:px-8{padding-left:32px;padding-right:32px}.rt-v2 .lg\:py-24{padding-top:96px;padding-bottom:96px}.rt-v2 .lg\:pb-24{padding-bottom:96px}.rt-v2 .lg\:pt-14{padding-top:56px}.rt-v2 .lg\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .lg\:text-\[46px\]{font-size:46px}}
.rt-v2 > div.bg-rooty-ocean:first-child, .rt-v2 > div:first-child.text-xs, .rt-v2 #navbar, .rt-v2 .rt-site-footer,.rt-v2 > .fixed.bottom-5.right-5, .rt-v2 > header > div:first-child.bg-brand-green,.rt-v2 button[onclick^="openBannerMediaModal"], .rt-v2 .btn-hero-video, .rt-v2 .site-header, .rt-v2 #mobile-drawer { display: none !important; }
.rt-v2 > header.sticky { position: relative; z-index: 5; }
.rt-v2 { font-family: "Be Vietnam Pro", system-ui, sans-serif; }
.rt-v2 :is(button, input, select, textarea) { font-family: inherit; }
.rt-v2 section.py-10.bg-white.border-y, .rt-v2 #case-study, .rt-v2 a[href="#case-study"],.rt-v2 div:has(> #live-estimate-price) { display: none !important; }
/* Phần thêm ngoài CSS mẫu (rt-v2): khung form Contact Form 7 nằm dưới form thiết kế (chỉ hiện ô chống spam + thông báo), hộp đóng mở. */
.rt-v2 .rt-doan-cf7 { margin-top: 14px; }
.rt-v2 .rt-doan-cf7 .wpcf7-form { margin: 0; }
.rt-v2 .rt-doan-cf7 .wpcf7-response-output { margin: 10px 0 0; padding: 10px 14px; border-radius: 12px; font-size: 13px; }
.rt-v2 .rt-doan-cf7 .wpcf7-spinner { display: none; }
.rt-v2 button[form="proposal-form"]:disabled { opacity: .6; cursor: wait; }
.rt-v2 #feedback-icon.font-extrabold { font-size: 18px; }
/* Bộ màu 11/12/2026 của mẫu (mẫu tô bằng script sau khi tải trang — ở đây viết thành CSS cố định, chỉ trong trang tour đoàn):
   H1 / H2 chữ tối trên nền sáng → xanh ngọc trầm #31827b · chữ giá → #e05a44 · chữ cam (không phải giá) → vàng #fcd34d */
.rt-v2#rt-doan h1.text-rooty-ocean, .rt-v2#rt-doan h2.text-rooty-ocean { color: #31827b !important; }
.rt-v2#rt-doan .rt-gia { color: #e05a44 !important; }
.rt-v2#rt-doan :is(a, span).text-rooty-coral:not(.rt-gia), .rt-v2#rt-doan div.text-rooty-coral:not(:has(> i)) { color: #fcd34d !important; } /* ô chỉ có biểu tượng giữ màu cam như mẫu */
/* Mẫu ẩn nút lọc gói (#tour-filters) */
.rt-v2#rt-doan #tour-filters { display: none !important; }
/* Điện thoại: khối thẻ to (dịch vụ, gói tour đoàn, lý do chọn) → vuốt ngang, thấy mép thẻ sau, chấm báo vị trí (chị Hân 29/12/2026).
   Dùng cho Tour đoàn, Dịch vụ — keo.js gắn lớp .rt-keo vào lưới có ≥ 2 thẻ cao. */
.rt-keo-cham { display: none; }
@media (max-width: 767px) {
  .rt-v2 .rt-keo { display: flex !important; overflow-x: auto; scroll-snap-type: x mandatory; gap: 12px !important; padding: 2px 16px 8px !important;
    margin-left: -16px !important; margin-right: -16px !important; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
  .rt-v2 .rt-keo::-webkit-scrollbar { display: none; }
  .rt-v2 .rt-keo > * { flex: 0 0 84% !important; max-width: 84% !important; min-width: 0 !important; scroll-snap-align: center; margin: 0 !important; }
  .rt-keo-cham { display: flex; justify-content: center; gap: 6px; margin: 4px 0 8px; }
  .rt-keo-cham i { width: 6px; height: 6px; border-radius: 99px; background: #cbd5e1; transition: width .2s, background .2s; }
  .rt-keo-cham i.on { width: 18px; background: #1f6f68; }
  /* Dịch vụ › Khách sạn: thẻ ngang gọn (ảnh trái, tên · khu · giá · nút phải), bỏ dòng tiện ích dài */
  .rt-v2 #rt-ks-ds > article { display: grid !important; grid-template-columns: 112px minmax(0, 1fr) !important; border-radius: 14px !important; }
  .rt-v2 #rt-ks-ds > article > div:first-child { min-height: 0 !important; height: 100%; }
  .rt-v2 #rt-ks-ds > article > div:first-child img { width: 100%; height: 100%; object-fit: cover; }
  .rt-v2 #rt-ks-ds > article > div:last-child { padding: 10px 12px !important; }
  .rt-v2 #rt-ks-ds > article h3 { font-size: 15px !important; line-height: 1.3 !important; margin-top: 4px !important; }
  .rt-v2 #rt-ks-ds > article h3 > span { display: none; }
  .rt-v2 #rt-ks-ds > article > div:last-child > div:first-child > :is(p:nth-of-type(2), div.mt-3) { display: none !important; }
  .rt-v2 #rt-ks-ds > article > div:last-child > div:first-child > p { font-size: 11.5px !important; }
  .rt-v2 #rt-ks-ds > article > div:last-child > div:last-child { margin-top: 8px !important; padding-top: 8px !important; gap: 8px !important; align-items: center; }
  .rt-v2 #rt-ks-ds > article > div:last-child > div:last-child a { padding: 7px 12px !important; font-size: 12px !important; }
  /* Bộ lọc khách sạn: thu gọn, bấm tiêu đề để mở */
  .rt-v2 .rt-loc-gon > :not(:first-child) { display: none !important; }
  .rt-v2 .rt-loc-nut { cursor: pointer; }
  .rt-v2 .rt-loc-nut::after { content: ' ▾'; color: #1f6f68; }
  .rt-v2 .rt-loc-mo .rt-loc-nut::after { content: ' ▴'; }
}
RTDOAN;
?>
</style>
<script id="rt-doan-js">
<?php echo <<<'RTDOAN'
/* Trang tour đoàn giao diện mới — lọc gói, lịch trình mẫu, ước tính ngân sách (khi CMS có bảng), gửi yêu cầu qua Contact Form 7. */
(function () {
  var root = document.getElementById('rt-doan');
  if (!root) return;
  var C = {};
  try { C = JSON.parse(document.getElementById('rt-doan-cfg').textContent) || {}; } catch (e) { C = {}; }
  var $ = function (s, r) { return (r || root).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || root).querySelectorAll(s)); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var goi = function (id) { return (C.goi || []).filter(function (g) { return g.id === id; })[0]; };
  var dam = function (s) { var p = String(s).split(':'); return p.length > 1 ? '<strong>• ' + esc(p.shift().trim()) + ':</strong> ' + esc(p.join(':').trim()) : '• ' + esc(s); };

  /* hộp */
  function mo(id) { var el = document.getElementById(id); el.classList.remove('hidden'); el.classList.add('flex'); document.body.style.overflow = 'hidden'; }
  function dong(el) { el.classList.add('hidden'); el.classList.remove('flex'); document.body.style.overflow = ''; }
  $$('#itinerary-modal, #feedback-modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-doan-dong]')) dong(m); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') $$('#itinerary-modal.flex, #feedback-modal.flex').forEach(dong); });
  function bao(tieuDe, loi, dongs, zalo) {
    $('#feedback-icon').innerHTML = zalo ? 'Zalo' : '<i class="fa-solid fa-circle-check"></i>';
    $('#feedback-icon').classList.toggle('font-extrabold', !!zalo);
    $('#feedback-title').textContent = tieuDe;
    $('#feedback-message').textContent = loi;
    $('#feedback-summary').innerHTML = dongs.map(function (d) { return '<p>' + dam(d) + '</p>'; }).join('');
    $('#feedback-summary').classList.toggle('hidden', !dongs.length);
    $('#feedback-zalo').classList.toggle('hidden', !zalo);
    mo('feedback-modal');
  }
  $$('[data-doan-zalo]').forEach(function (b) { b.addEventListener('click', function () { bao(C.zalo_tieu_de || '', C.zalo_mo_ta || '', C.zalo_dong || [], true); }); });

  /* lọc gói (thẻ đã dựng sẵn ở PHP) */
  $$('.filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      $$('.filter-btn').forEach(function (b) { b.classList.remove('active', 'bg-rooty-teal', 'text-white', 'shadow-sm'); b.classList.add('bg-slate-100', 'text-slate-700'); });
      btn.classList.add('active', 'bg-rooty-teal', 'text-white', 'shadow-sm'); btn.classList.remove('bg-slate-100', 'text-slate-700');
      var f = btn.getAttribute('data-filter');
      $$('#tour-packages-grid > [data-nhom]').forEach(function (c) { c.style.display = f === 'all' || c.getAttribute('data-nhom') === f ? '' : 'none'; });
    });
  });

  /* lịch trình mẫu */
  function lich(id) {
    var g = goi(id); if (!g) return;
    $('#modal-tour-badge').textContent = g.badge; $('#modal-tour-title').textContent = g.tieu_de;
    $('#modal-tour-duration').textContent = g.thoi_luong; $('#modal-tour-size').textContent = g.quy_mo; $('#modal-tour-price').textContent = g.gia;
    $('#modal-tour-days').innerHTML = g.ngay.map(function (d, i) {
      return '<div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80"><div class="flex items-center gap-2 font-heading font-bold text-sm text-rooty-teal mb-1.5">'
        + '<span class="w-6 h-6 rounded-full bg-rooty-teal text-white text-xs flex items-center justify-center shrink-0">' + (i + 1) + '</span><span>' + esc(d.tieu_de) + '</span></div>'
        + '<p class="text-xs sm:text-sm text-slate-600 leading-relaxed pl-8">' + esc(d.noi_dung) + '</p></div>';
    }).join('');
    $('#modal-select-tour-btn').onclick = function () { dong(document.getElementById('itinerary-modal')); chon(id); };
    mo('itinerary-modal');
  }
  $$('[data-doan-lich]').forEach(function (b) { b.addEventListener('click', function () { lich(b.getAttribute('data-doan-lich')); }); });

  /* nút chọn (thời gian / lưu trú) */
  function nhom(lop, input) {
    $$('.' + lop).forEach(function (btn) {
      btn.addEventListener('click', function () {
        $$('.' + lop).forEach(function (b) { b.classList.remove('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal'); b.classList.add('border', 'border-slate-200', 'text-slate-700'); });
        btn.classList.add('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal'); btn.classList.remove('border', 'border-slate-200', 'text-slate-700');
        $('#' + input).value = btn.getAttribute('data-val');
        uoc();
      });
    });
  }
  nhom('dur-btn', 'duration-input');
  nhom('hotel-btn', 'hotel-input');
  var dv = function () { return $$('.service-cb:checked').map(function (c) { return c.value; }); };
  $$('.service-cb').forEach(function (c) { c.addEventListener('change', uoc); });

  /* gói → điền sẵn form */
  function bam(lop, val) { $$('.' + lop).forEach(function (b) { if (b.getAttribute('data-val') === val) b.click(); }); }
  var daChon = '';
  function chon(id) {
    var g = goi(id); if (!g) return;
    daChon = g.tieu_de;
    var b = $('#selected-package-badge'); b.textContent = 'Đang chọn: ' + g.badge; b.classList.remove('hidden');
    var t = (g.thoi_luong.match(/(\d)\s*Ngày\s*(\d)\s*Đêm/i) || g.badge.match(/(\d)N(\d)Đ/i));
    if (t) bam('dur-btn', t[1] + 'N' + t[2] + 'Đ');
    var h = /5★/.test(g.luu_tru) ? '5★' : /3★/.test(g.luu_tru) ? '3★' : /4/.test(g.luu_tru) ? '4★' : '';
    if (h) $$('.hotel-btn').forEach(function (x) { if (x.getAttribute('data-val').indexOf(h) === 0) x.click(); });
    document.getElementById('bao-gia').scrollIntoView({ behavior: 'smooth' });
  }
  $$('[data-doan-chon]').forEach(function (b) { b.addEventListener('click', function () { chon(b.getAttribute('data-doan-chon')); }); });
  $$('[data-doan-dv]').forEach(function (a) { a.addEventListener('click', function () { var v = a.getAttribute('data-doan-dv'); $$('.service-cb').forEach(function (c) { if (c.value === v) c.checked = true; }); uoc(); }); });

  /* ước tính ngân sách: chỉ khi CMS có bảng (dòng «gốc» + các mục cộng thêm) */
  function uoc() {
    var gia = $('#live-estimate-price'), U = C.uoc || {};
    if (!gia || !U['gốc']) return;
    var d = $('#duration-input').value, h = $('#hotel-input').value, s = dv(), lo = U['gốc'][0], hi = U['gốc'][1];
    [d, h].concat(s).forEach(function (k) { if (U[k]) { lo += U[k][0]; hi += U[k][1]; } });
    var f = function (n) { return n.toLocaleString('vi-VN') + 'đ'; };
    gia.innerHTML = f(lo) + ' – ' + f(hi) + ' <span class="text-sm font-normal text-white">/ khách</span>';
    $('#live-estimate-desc').textContent = 'Gói ' + d + ' (' + h + ') • Bao gồm: ' + (s.length ? s.join(', ') : 'Lưu trú & Ăn uống trọn gói') + '.';
  }
  uoc();

  /* gửi yêu cầu: điền vào form Contact Form 7 (#83196 – cùng người nhận email, Turnstile) rồi gửi */
  var cf = $('.rt-doan-cf7 form.wpcf7-form');
  if (cf) {
    Array.prototype.slice.call(cf.children).forEach(function (n) {
      if (n.matches('fieldset.hidden-fields-container, .wpcf7-response-output') || n.querySelector('.cf-turnstile, [class*="turnstile"]') || /turnstile/.test(n.className)) return;
      n.style.display = 'none';
    });
  }
  var form = $('#proposal-form'), loi = $('#rt-doan-loi'), guiNut = root.querySelector('button[form="proposal-form"]'), cho = null;
  function baoLoi(t) { loi.textContent = t; loi.classList.toggle('hidden', !t); }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var ten = $('#contact-name').value.trim(), sdt = $('#contact-phone').value.trim(), ct = $('#company-name').value.trim();
    if (!ten || !sdt || !ct) { baoLoi('Vui lòng nhập họ tên, số điện thoại / Zalo và tên doanh nghiệp.'); return; }
    if (sdt.replace(/\D/g, '').length < 9) { baoLoi('Số điện thoại chưa đúng.'); return; }
    if (!cf) { baoLoi('Chưa gửi được, anh/chị vui lòng gọi hotline.'); return; }
    baoLoi('');
    var q = $('#group-size').value, d = $('#duration-input').value, h = $('#hotel-input').value, s = dv();
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    set('noi-dung', ['Yêu cầu báo giá tour đoàn (trang tour đoàn – giao diện mới)', 'Doanh nghiệp: ' + ct, 'Quy mô: ' + q, 'Thời gian: ' + d, 'Lưu trú: ' + h,
      'Hạng mục: ' + (s.length ? s.join(', ') : '—'), 'Gói quan tâm: ' + (daChon || '—')].join('\n'));
    cho = { ten: ten, sdt: sdt, ct: ct, q: q, d: d, h: h, s: s };
    if (guiNut) guiNut.disabled = true;
    if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
  });
  if (cf) {
    cf.parentNode.addEventListener('wpcf7submit', function () { if (guiNut) guiNut.disabled = false; });
    cf.parentNode.addEventListener('wpcf7mailsent', function () {
      var x = cho || {};
      var thay = function (t) { return String(t || '').replace('{ten}', x.ten || '').replace('{cong_ty}', x.ct || '').replace('{sdt}', x.sdt || ''); };
      bao(C.xong_tieu_de || '', thay(C.xong), ['Doanh nghiệp: ' + x.ct + ' (' + x.q + ')', 'Thời gian & Lưu trú: ' + x.d + ' – ' + x.h,
        'Hạng mục yêu cầu: ' + (x.s && x.s.length ? x.s.join(', ') : 'Tour trọn gói tiêu chuẩn')].concat(C.xong_uu_dai ? ['Ưu đãi đính kèm: ' + C.xong_uu_dai] : []), false);
      form.reset(); daChon = ''; $('#selected-package-badge').classList.add('hidden');
    });
  }
})();
/* Điện thoại: lưới thẻ to → vuốt ngang + chấm vị trí; bộ lọc khách sạn (Dịch vụ) thu gọn (chị Hân 29/12/2026). */
(function () {
  var lam = function () {
    if (window.innerWidth > 767) return;
    [].forEach.call(document.querySelectorAll('.rt-v2 .grid'), function (g) {
      if (g.classList.contains('rt-keo') || !g.offsetParent || g.closest('.rt-keo, #rt-ks-ds, form, header, nav')) return;
      var con = [].slice.call(g.children);
      if (con.length < 3 || con.length > 8) return;
      var cao = con.filter(function (c) { return c.getBoundingClientRect().height > 250; }).length;
      if (cao < 2 || cao < con.length - 1) return;
      g.classList.add('rt-keo');
      var ch = document.createElement('div');
      ch.className = 'rt-keo-cham';
      ch.innerHTML = con.map(function (c, i) { return '<i' + (i ? '' : ' class="on"') + '></i>'; }).join('');
      g.after(ch);
      var dots = [].slice.call(ch.children);
      g.addEventListener('scroll', function () {
        var mid = g.scrollLeft + g.clientWidth / 2, on = 0, gan = 1e9;
        con.forEach(function (c, i) { var d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - mid); if (d < gan) { gan = d; on = i; } });
        dots.forEach(function (d, i) { d.classList.toggle('on', i === on); });
      }, { passive: true });
    });
    // Bộ lọc khách sạn ở Dịch vụ: thu gọn, bấm tiêu đề để mở
    var ds = document.getElementById('rt-ks-ds');
    var aside = ds && ds.parentElement.querySelector('aside');
    var hop = aside && aside.firstElementChild;
    if (hop && !hop.dataset.rtGon && hop.children.length > 1) {
      hop.dataset.rtGon = '1';
      hop.classList.add('rt-loc-gon');
      var dau = hop.firstElementChild;
      var tieu = [].filter.call(dau.querySelectorAll('*'), function (e) { return !e.children.length && /Bộ Lọc/i.test(e.textContent); })[0] || dau;
      tieu.classList.add('rt-loc-nut');
      tieu.addEventListener('click', function () { hop.classList.toggle('rt-loc-gon'); hop.classList.toggle('rt-loc-mo'); });
    }
  };
  document.addEventListener('DOMContentLoaded', function () { setTimeout(lam, 300); setTimeout(lam, 1500); });
  window.addEventListener('hashchange', function () { setTimeout(lam, 300); });
})();
RTDOAN;
?>
</script>
	<?php
	get_footer();
	exit;
} );
