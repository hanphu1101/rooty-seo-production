
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              DEFAULT: '#1B4D3E',
              dark: '#12352B',
              light: '#ECFDF5',
              accent: '#F59E0B',
              accentDark: '#D97706',
              sand: '#FAFAF8'
            }
          },
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
          }
        }
      }
    }
  

    // 1. DỮ LIỆU 9 TOUR PHÚ QUỐC TRỌN GÓI CHUẨN WEB ROOTY TRIP
    const TOURS = [
      {
        id: 'fam01',
        code: 'RT-PQ3N2D-FAM01',
        title: 'Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi',
        badge: 'Best Seller 2026',
        badgeColor: 'bg-brand-accent',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: '1đ Bắc Đảo + 1đ Nam Đảo',
        price: 5700000,
        tags: ['VinWonders 6 phân khu', 'Cáp treo Hòn Thơm & Buffet 70 món', 'Cano 3 Đảo & Tặng vé Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🎡', label: 'Vui chơi Bắc Đảo', val: 'VinWonders 6 phân khu & Cung điện Hải Vương' },
          { icon: '🚡', label: 'Vui chơi Nam Đảo', val: 'Cáp treo Hòn Thơm 2 chiều & Công viên Aquatopia' },
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo Hòn Mây Rút – Móng Tay – Gầm Ghì' },
          { icon: '🍽️', label: 'Ẩm thực trọn gói', val: '07 bữa (gồm Buffet 70 món & Hải sản 8 món)' },
          { icon: '🏨', label: 'Lưu trú 2 đầu đảo', val: '1 đêm Bắc Đảo + 1 đêm Thị Trấn Hoàng Hôn' },
          { icon: '🎁', label: 'Quà tặng độc quyền', val: 'Tặng vé Cầu Hôn (Kiss Bridge) & chụp Flycam' }
        ],
        itinerary: [
          {
            day: 'NGÀY 1',
            title: 'Đón Sân Bay – VinWonders 6 Phân Khu – Grand World & Show Sắc Màu Venice',
            meals: 'Buffet trưa · Ăn tối',
            slots: [
              { time: '08:30 – 11:30', desc: 'Xe du lịch & HDV Rooty Trip đón đoàn tại sân bay Phú Quốc (PQC), di chuyển lên Bắc Đảo, dùng bữa trưa Buffet và nhận phòng khách sạn khu vực Grand World.' },
              { time: '13:30 – 17:30', desc: 'Vui chơi trọn vẹn 6 phân khu tại VinWonders Phú Quốc: Đại lộ Châu Âu, Thế giới Lốc Xoáy, Cung điện Hải Vương (Thủy cung lớn top 5 thế giới) & xem Show Once.' },
              { time: '18:30 – 21:30', desc: 'Ăn tối đặc sản, tự do dạo phố không ngủ Grand World, check-in Nhà Tre, kênh đào Venice và xem show thực cảnh Sắc Màu Venice.' }
            ]
          },
          {
            day: 'NGÀY 2',
            title: 'Tour Cano 3 Đảo Lặn San Hô – Thị Trấn Hoàng Hôn & Tặng Vé Cầu Hôn',
            meals: 'Ăn sáng · Trưa hải sản 8 món · Ăn tối',
            slots: [
              { time: '08:30 – 12:00', desc: 'Trả phòng Bắc Đảo, xuống cảng An Thới lên Cano cao tốc khám phá 3 đảo: Hòn Mây Rút (chụp ảnh máy cơ & quay Flycam miễn phí), Hòn Gầm Ghì (lặn ngắm san hô tự nhiên) & Hòn Móng Tay.' },
              { time: '12:30 – 15:30', desc: 'Thưởng thức thực đơn trưa 8 món hải sản tươi sống trên đảo, sau đó về nhận phòng khách sạn tại Thị Trấn Hoàng Hôn – Địa Trung Hải.' },
              { time: '16:30 – 21:00', desc: 'Dạo bước ngắm hoàng hôn trên Cầu Hôn (Kiss Bridge – đã tặng kèm vé vào cổng), khám phá chợ đêm bên biển VUIFest Bazaar & ngắm pháo hoa.' }
            ]
          },
          {
            day: 'NGÀY 3',
            title: 'Cáp Treo Hòn Thơm 2 Chiều – Công Viên Nước Aquatopia – Buffet 70 Món – Tiễn Bay',
            meals: 'Ăn sáng · Buffet trưa 70 món',
            slots: [
              { time: '08:30 – 11:45', desc: 'Trả phòng, di chuyển ra Ga Ánh Dương trải nghiệm Cáp treo 3 dây vượt biển dài nhất thế giới sang đảo Hòn Thơm, vui chơi Công viên nước Aquatopia & làng Exotica.' },
              { time: '12:00 – 14:00', desc: 'Dùng bữa Buffet trưa tự chọn hơn 70 món Á – Âu & hải sản tại nhà hàng Mango trên đảo Hòn Thơm.' },
              { time: '14:30 – 17:30', desc: 'Đi cáp treo trở về đất liền, ghé mua sắm đặc sản (nước mắm, tiêu, ngọc trai) và xe đưa đoàn ra sân bay PQC làm thủ tục bay về.' }
            ]
          }
        ]
      },
      {
        id: 'ct7',
        code: 'RT-PQ3N2D-CT7',
        title: 'Tour Phú Quốc 3N2Đ Nam & Bắc Đảo (Mã CT7)',
        badge: 'Tiết kiệm nhất',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Khách sạn 3★ – 4★ Trung tâm',
        price: 3750000,
        tags: ['Cano 3 Đảo Nam', 'Grand World Bắc đảo', 'Tặng vé Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo, Sunset Town & Grand World' },
          { icon: '🦞', label: 'Ẩm thực', val: '05 bữa ăn đặc sản hải sản Phú Quốc' },
          { icon: '🏨', label: 'Khách sạn', val: '02 đêm khách sạn 3★–4★ Nam/Bắc Đảo' },
          { icon: '👫', label: 'Đối tượng', val: 'Cặp đôi, nhóm bạn thích khám phá' },
          { icon: '📅', label: 'Thời gian', val: 'Khởi hành hằng ngày' },
          { icon: '📸', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Đoàn – Check-in Thị Trấn Hoàng Hôn – Cầu Hôn', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 20:30', desc: 'Đón sân bay, ăn trưa gỏi cá trích và tham quan Thị trấn Địa Trung Hải, Cầu Hôn.' }] },
          { day: 'NGÀY 2', title: 'Tour Cano 3 Đảo Lặn San Hô – Hòn Móng Tay – Hòn Mây Rút', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 15:30', desc: 'Khám phá quần đảo An Thới bằng cano cao tốc, tắm biển và lặn san hô.' }] },
          { day: 'NGÀY 3', title: 'Bắc Đảo Grand World – Dinh Cậu – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 16:30', desc: 'Tham quan Grand World, viếng Dinh Cậu và xe tiễn sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct8',
        code: 'RT-PQ3N2D-CT8',
        title: 'Tour Phú Quốc 3N2Đ Trải Nghiệm Đảo Ngọc (Mã CT8)',
        badge: 'Kèm Vé Máy Bay',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Máy Bay',
        origin: 'TP.HCM',
        hotel: 'Resort 4★ Gần Biển',
        price: 4350000,
        tags: ['Cáp treo Hòn Thơm', 'Cano 3 Đảo', 'Sunset Town'],
        img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚡', label: 'Điểm tham quan', val: 'Cáp treo Hòn Thơm & Cano 3 Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: 'Buffet 70 món Hòn Thơm + Hải sản' },
          { icon: '🏖️', label: 'Lưu trú', val: '02 đêm khách sạn Nam & Bắc Đảo' },
          { icon: '✈️', label: 'Vé máy bay', val: 'Chọn chuyến bay trực tiếp có giá niêm yết' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Bay TP.HCM – Phú Quốc – Sunset Town & Cầu Hôn', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 20:30', desc: 'Đón đoàn tại sân bay PQC, nhận phòng và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 2', title: 'Cano 3 Đảo & Cáp Treo Hòn Thơm – Buffet 70 Món', meals: 'Sáng · Buffet trưa · Tối', slots: [{ time: '08:30 – 16:30', desc: 'Lên cano khám phá 3 đảo và đi cáp treo Hòn Thơm.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển – Mua Đặc Sản – Bay Về TP.HCM', meals: 'Sáng · Trưa', slots: [{ time: '08:00 – 16:45', desc: 'Tắm biển, ăn trưa và xe tiễn ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct9',
        code: 'RT-PQ3N2D-CT9',
        title: 'Tour Phú Quốc 3N2Đ Biển Xanh & VinWonders (Mã CT9)',
        badge: 'Giá tốt 2026',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Aurora Grand World / VinHolidays',
        price: 3500000,
        tags: ['VinWonders Phú Quốc', 'Grand World', 'Tắm biển Bãi Dài'],
        img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🎢', label: 'Điểm tham quan', val: 'VinWonders & Thành phố Grand World' },
          { icon: '🍜', label: 'Ẩm thực', val: '05 bữa ăn đặc sản Phú Quốc' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn Bắc Đảo' },
          { icon: '👨‍👩‍👧', label: 'Đối tượng', val: 'Gia đình trẻ, nhóm bạn' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày' },
          { icon: '🚌', label: 'Di chuyển', val: 'Xe đưa đón sân bay & VinBus miễn phí' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Sân Bay – Nhận Phòng – Grand World', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 21:00', desc: 'Nhận phòng và khám phá Grand World về đêm.' }] },
          { day: 'NGÀY 2', title: 'Trọn Ngày Vui Chơi Tại VinWonders & Thủy Cung', meals: 'Sáng · Trưa · Tối', slots: [{ time: '09:00 – 19:30', desc: 'Vui chơi toàn bộ phân khu tại VinWonders và xem show Once.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển Bãi Dài – Mua Đặc Sản – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:00', desc: 'Tắm biển Bãi Dài và xe tiễn sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct10',
        code: 'RT-PQ4N3D-CT10',
        title: 'Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari (Mã CT10)',
        badge: 'Trọn vẹn 4N3Đ',
        badgeColor: 'bg-brand-accent',
        duration: '4N3Đ',
        transport: 'Vé Máy Bay',
        origin: 'Hà Nội',
        hotel: '2đ Bắc Đảo + 1đ Nam Đảo',
        price: 5815000,
        tags: ['Vinpearl Safari', 'VinWonders', 'Cáp treo Hòn Thơm & Cano 3 Đảo'],
        img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🦁', label: 'Điểm tham quan', val: 'Full VinWonders, Safari & Hòn Thơm' },
          { icon: '🍽️', label: 'Ẩm thực', val: '09 bữa ăn (gồm Buffet Hòn Thơm)' },
          { icon: '🏨', label: 'Lưu trú', val: '2đ Bắc Đảo + 1đ Địa Trung Hải' },
          { icon: '✈️', label: 'Phù hợp bay xa', val: 'Lý tưởng cho khách bay từ Hà Nội' },
          { icon: '📅', label: 'Thời lượng', val: '4 Ngày 3 Đêm thong thả' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Bay Hà Nội – Phú Quốc – Grand World', meals: 'Trưa · Tối', slots: [{ time: '10:00 – 21:00', desc: 'Đón đoàn tại PQC, nhận phòng Bắc Đảo và dạo Grand World.' }] },
          { day: 'NGÀY 2', title: 'Vinpearl Safari – VinWonders & Thủy Cung', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 19:30', desc: 'Sáng tham quan vườn thú Safari; chiều vui chơi VinWonders.' }] },
          { day: 'NGÀY 3', title: 'Cano 3 Đảo Nam Phú Quốc – Cầu Hôn Sunset Town', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo, nhận phòng Địa Trung Hải và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 4', title: 'Cáp Treo Hòn Thơm – Buffet 70 Món – Bay Về Hà Nội', meals: 'Sáng · Buffet trưa', slots: [{ time: '08:30 – 16:30', desc: 'Đi cáp treo Hòn Thơm, ăn Buffet 70 món và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'vinpearl',
        code: 'RT-PQ3N2D-VP06',
        title: 'Tour Phú Quốc 3N2Đ Nghỉ Dưỡng Tại Vinpearl (Family)',
        badge: 'Nghỉ dưỡng 5★',
        badgeColor: 'bg-brand-accent',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Vinpearl Resort & Spa 5★',
        price: 5600000,
        tags: ['Vinpearl Resort 5★', 'VinWonders & Safari', 'Buffet sáng 5★'],
        img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🏰', label: 'Lưu trú 5★', val: '02 đêm Vinpearl Resort 5★ Bãi Dài' },
          { icon: '🦁', label: 'Vui chơi', val: 'VinWonders + Vinpearl Safari không giới hạn' },
          { icon: '🥐', label: 'Ẩm thực', val: 'Buffet sáng 5★ + 04 bữa chính đặc sản' },
          { icon: '👨‍👩‍👧‍👦', label: 'Đối tượng', val: 'Gia đình nghỉ dưỡng cao cấp' },
          { icon: '🚐', label: 'Đón tiễn', val: 'Xe riêng đón tiễn sân bay PQC' },
          { icon: '✨', label: 'Tiện ích', val: 'Hồ bơi vô cực, bãi biển riêng Vinpearl' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Sân Bay – Check-in Vinpearl 5★ – Grand World', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 21:00', desc: 'Nhận phòng Vinpearl Resort 5★ và khám phá Grand World.' }] },
          { day: 'NGÀY 2', title: 'Vinpearl Safari & VinWonders Phú Quốc', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 19:30', desc: 'Trọn ngày trải nghiệm Safari và VinWonders.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển Bãi Dài – Spa & Nghỉ Dưỡng – Tiễn Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:00 – 15:00', desc: 'Thư giãn tại bãi biển riêng Vinpearl và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'firsttime',
        code: 'RT-PQ3N2D-FT07',
        title: 'Tour Phú Quốc 3N2Đ Dành Cho Khách Lần Đầu Đến Đảo',
        badge: 'Lịch trình chuẩn',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Khách sạn 3★–4★ Nam & Bắc Đảo',
        price: 3699000,
        tags: ['Đủ điểm check-in hot', 'Cano 3 Đảo', 'Grand World & Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🧭', label: 'Thiết kế tối ưu', val: 'Đi trọn Bắc – Trung – Nam đảo trong 3N2Đ' },
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo lặn san hô + chụp Flycam' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn tiện đi chợ đêm' },
          { icon: '🍽️', label: 'Ẩm thực', val: '05 bữa ăn đặc sản địa phương' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé tham quan Cầu Hôn' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày từ 2 khách' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Đoàn – Dinh Cậu – Grand World Bắc Đảo', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 21:00', desc: 'Tham quan Dinh Cậu và vui chơi Grand World.' }] },
          { day: 'NGÀY 2', title: 'Tour Cano 3 Đảo – Cầu Hôn Sunset Town', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo và ngắm hoàng hôn trên Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Chợ Dương Đông – Cơ Sở Nước Mắm & Ngọc Trai – Tiễn Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:00', desc: 'Tham quan làng nghề truyền thống và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'family08',
        code: 'RT-PQ3N2D-FM08',
        title: 'Tour Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình Thong Thả',
        badge: 'Xe & HDV Riêng',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Máy Bay',
        origin: 'TP.HCM',
        hotel: 'Resort 4★ Gia Đình',
        price: 5999000,
        tags: ['Xe & HDV riêng gia đình', 'Cáp treo Hòn Thơm', 'VinWonders'],
        img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚐', label: 'Đặc quyền', val: 'Xe du lịch riêng & HDV riêng không ghép đoàn' },
          { icon: '🎡', label: 'Điểm tham quan', val: 'VinWonders, Cáp treo Hòn Thơm & Cầu Hôn' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn Family Nam & Bắc Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: '06 bữa ăn thực đơn riêng cho gia đình' },
          { icon: '⏰', label: 'Linh hoạt', val: 'Chủ động giờ khởi hành phù hợp trẻ nhỏ' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh gia đình' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Xe Riêng Đón Sân Bay – VinWonders & Thủy Cung', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 20:00', desc: 'Xe riêng đón gia đình tại PQC, đi VinWonders và ăn tối.' }] },
          { day: 'NGÀY 2', title: 'Cáp Treo Hòn Thơm – Buffet 70 Món – Cầu Hôn', meals: 'Sáng · Buffet trưa · Tối', slots: [{ time: '09:00 – 20:00', desc: 'Trải nghiệm cáp treo Hòn Thơm, ăn Buffet và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Nghỉ Ngơi Tại Khách Sạn – Mua Đặc Sản – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:30', desc: 'Tự do nghỉ ngơi và xe riêng đưa ra sân bay.' }] }
        ]
      },
      {
        id: 'ferry09',
        code: 'RT-PQ3N2D-TAU09',
        title: 'Tour Phú Quốc 3N2Đ Vé Tàu / Phà Hà Tiên – Rạch Giá Trọn Gói',
        badge: 'Trọn gói Vé Tàu & Phà',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Tàu',
        origin: 'Rạch Giá / Hà Tiên',
        hotel: 'Khách sạn 3★–4★ Nam & Bắc Đảo',
        price: 5590000,
        tags: ['Vé tàu cao tốc / Phà Thạnh Thới', 'Cano 3 Đảo & Hòn Thơm', 'Đón Rạch Giá / Hà Tiên'],
        img: 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚢', label: 'Vé tàu / phà trọn gói', val: 'Chọn Tàu cao tốc Rạch Giá hoặc Phà Hà Tiên ⇄ Phú Quốc' },
          { icon: '🚤', label: 'Tham quan', val: 'Cano 3 Đảo, Cáp treo Hòn Thơm & Grand World' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn 3★–4★ Nam & Bắc Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: '06 bữa ăn đặc sản Phú Quốc' },
          { icon: '🚐', label: 'Đón tiễn', val: 'Xe đón tận Cảng Bãi Vòng / Cảng Đá Chồng Phú Quốc' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Tàu / Phà Ra Phú Quốc – Đón Cảng Đá Chồng / Bãi Vòng – Grand World', meals: 'Trưa · Tối', slots: [{ time: '07:30 – 21:00', desc: 'Khởi hành từ bến tàu Rạch Giá hoặc cảng Thạnh Thới (Hà Tiên) ra Phú Quốc, xe đón nhận phòng và tham quan Grand World.' }] },
          { day: 'NGÀY 2', title: 'Cano 3 Đảo & Cáp Treo Hòn Thơm – Cầu Hôn', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo, đi cáp treo Hòn Thơm và check-in Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Dinh Cậu – Chợ Dương Đông – Tàu / Phà Về Đất Liền', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:30', desc: 'Mua sắm đặc sản và xe đưa ra cảng làm thủ tục về Hà Tiên / Rạch Giá.' }] }
        ]
      }
    ];

    // 2. DỮ LIỆU 14 KHÁCH SẠN ĐỐI TÁC NAM ĐẢO (10) & BẮC ĐẢO (4)
    const PARTNER_HOTELS = [
      { id: 'amalfi', name: 'Time Corner Amalfi Hotel', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Deluxe Sea View Balcony', perk: 'View Cầu Hôn & Pháo hoa trực diện', pricePerNight: 1150000, tourSurcharge: 125000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'venice', name: 'Venice Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Superior Venetian Style', perk: 'Sát Quảng trường Con Sò & Chợ đêm VuiFest', pricePerNight: 1050000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'routine', name: 'Routine Hotel (Hòn Thơm)', area: 'Nam Đảo', location: 'Đảo Hòn Thơm – An Thới', stars: '4★ Resort Style', room: 'Ocean Breeze Room', perk: 'Gần ga Cáp treo & Công viên nước Aquatopia', pricePerNight: 1100000, tourSurcharge: 150000, img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80' },
      { id: 'calista', name: 'Calista Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Deluxe City & Sea View', perk: 'Thiết kế Địa Trung Hải trẻ trung, đi bộ ra Cầu Hôn', pricePerNight: 950000, tourSurcharge: 75000, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'sorrento', name: 'Time Corner Sorrento', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Premier Sunset Room', perk: 'Sân thượng ngắm hoàng hôn & pháo hoa cực đẹp', pricePerNight: 1080000, tourSurcharge: 100000, img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'pito', name: 'Pito Hotel Phú Quốc', area: 'Nam Đảo', location: 'An Thới – Nam Đảo', stars: '3★ Tiêu chuẩn', room: 'Standard Double / Twin', perk: 'Giá siêu tiết kiệm, sát cảng Cano 3 Đảo', pricePerNight: 780000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80' },
      { id: 'season', name: 'Season Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Nam Đảo', stars: '3.5★', room: 'Deluxe Balcony', perk: 'Phòng mới 2025–2026, bữa sáng phong phú', pricePerNight: 890000, tourSurcharge: 60000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'lyn2', name: 'Lyn 2 Hotel Phú Quốc', area: 'Nam Đảo', location: 'An Thới – Sunset Town', stars: '3★', room: 'Superior Double', perk: 'Gần chợ đêm VuiFest Bazaar & nhà hàng hải sản', pricePerNight: 820000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'casepia', name: 'Casepia Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Classic Mediterranean', perk: 'Ban công ngắm toàn cảnh phố Địa Trung Hải', pricePerNight: 920000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'juliet', name: 'Juliet Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Romantic Balcony Room', perk: 'Phong cách lãng mạn, lý tưởng cho cặp đôi', pricePerNight: 940000, tourSurcharge: 90000, img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'aurora', name: 'Aurora Grand World Hotel', area: 'Bắc Đảo', location: 'Grand World – Bắc Đảo', stars: '4★ Boutique', room: 'Deluxe Venice Canal View', perk: 'Nằm ngay trung tâm Grand World, sát sông Venice', pricePerNight: 980000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80' },
      { id: 'laracine', name: 'La Racine Hotel Phú Quốc', area: 'Bắc Đảo', location: 'Gành Dầu – Bắc Đảo', stars: '4★', room: 'Deluxe Garden & Pool View', perk: 'Không gian xanh yên tĩnh, gần VinWonders & Safari', pricePerNight: 950000, tourSurcharge: 75000, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'boss', name: 'Boss Hotel Grand World', area: 'Bắc Đảo', location: 'Grand World – Bắc Đảo', stars: '3.5★', room: 'Superior Grand World', perk: 'Đi bộ 2 phút ra quảng trường Nhạc nước & Teddy Bear', pricePerNight: 850000, tourSurcharge: 50000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'grandbay', name: 'Grand Bay Hotel Phú Quốc', area: 'Bắc Đảo', location: 'Bãi Dài – Bắc Đảo', stars: '4★', room: 'Premier Bay View', perk: 'Gần biển Bãi Dài & trạm xe điện VinBus miễn phí', pricePerNight: 1020000, tourSurcharge: 100000, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' }
    ];

    // 3. DỮ LIỆU 9 COMBO THỰC TẾ 2026
    const COMBOS = [
      { id: 'cb1', code: 'CB-WG-3N2D', title: 'Combo 3N2Đ Wyndham Garden Grand World 4★', duration: '3N2Đ', nights: 2, area: 'Bắc Đảo', defaultHotelId: 'aurora', badge: 'Bán chạy Bắc Đảo', price: 2700000, tags: ['02 đêm KS 4★ Bắc Đảo', 'Buffet sáng & Đón sân bay', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb2', code: 'CB-DTH-3N2D', title: 'Combo 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn & Pháo Hoa', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'amalfi', badge: 'Hot Sunset Town', price: 3999000, tags: ['Time Corner Amalfi / Venice', 'Tặng vé Cầu Hôn', 'Đón tiễn sân bay PQC'], img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb3', code: 'CB-WG-4N3D', title: 'Combo 4N3Đ Nghỉ Dưỡng Bắc Đảo & Vui Chơi VinWonders', duration: '4N3Đ', nights: 3, area: 'Bắc Đảo', defaultHotelId: 'laracine', badge: 'Trọn vẹn 4N3Đ', price: 5900000, tags: ['03 đêm KS Bắc Đảo', 'Vé VinWonders & Safari', 'Xe đưa đón sân bay'], img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb4', code: 'CB-VP-2N1D', title: 'Combo Vinpearl 2N1Đ 5★ Ăn 3 Bữa Buffet', duration: '2N1Đ', nights: 1, area: 'Bắc Đảo', defaultHotelId: 'grandbay', badge: 'Full Board 5★', price: 2499000, tags: ['01 đêm Resort 5★ Bãi Dài', 'Ăn 3 bữa Buffet sang trọng', 'Đón tiễn sân bay'], img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb5', code: 'CB-TT-2N1D', title: 'Combo Du Lịch Phú Quốc 2N1Đ Tự Túc Tiết Kiệm', duration: '2N1Đ', nights: 1, area: 'Nam Đảo', defaultHotelId: 'pito', badge: 'Siêu tiết kiệm', price: 1799000, tags: ['Pito / Lyn 2 Hotel', 'Buffet sáng hằng ngày', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb6', code: 'CB-TT-3N2D', title: 'Combo Du Lịch Phú Quốc 3N2Đ Nửa Tour Nửa Tự Túc', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'calista', badge: 'Linh hoạt nhất', price: 2800000, tags: ['Calista / Season Hotel', 'Kèm Tour Cano 3 Đảo', 'Đón tiễn sân bay PQC'], img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb7', code: 'CB-HS-2N1D', title: 'Combo Hillside 2N1Đ Ngắm Pháo Hoa Từ Ban Công', duration: '2N1Đ', nights: 1, area: 'Nam Đảo', defaultHotelId: 'sorrento', badge: 'View Pháo Hoa', price: 1799000, tags: ['Time Corner Sorrento / Juliet', 'Ban công ngắm pháo hoa', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb8', code: 'CB-VP-3N2D-VUI', title: 'Combo 3N2Đ Tự Túc Bắc Đảo Chơi Trọn Vũ Trụ Vin', duration: '3N2Đ', nights: 2, area: 'Bắc Đảo', defaultHotelId: 'boss', badge: 'Vui chơi VinWonders', price: 3300000, tags: ['Boss Hotel Grand World', 'Vé VinWonders Phú Quốc', 'Xe VinBus & đón sân bay'], img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb9', code: 'CB-HT-3N2D', title: 'Combo 3N2Đ Nghỉ Dưỡng Hòn Thơm & Cáp Treo Vượt Biển', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'routine', badge: 'Đảo Hòn Thơm', price: 3200000, tags: ['Routine Hotel (Hòn Thơm)', 'Vé Cáp treo Hòn Thơm', 'Công viên nước Aquatopia'], img: 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=800&q=80' }
    ];

    // 4. LỊCH KHỞI HÀNH & CHUYẾN BAY AIRGATE / TÀU / PHÀ HÀ TIÊN
    const TOUR_CALENDAR = {
      '2026-12': [
        { iso: '2026-12-10', label: '10/12', weekday: 'Thứ 5 (Ngày thường)', surcharge: 0, seats: 'Còn 8 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-12', label: '12/12', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 6 chỗ', hot: true, consultOnly: false },
        { iso: '2026-12-15', label: '15/12', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 9 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-19', label: '19/12', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 5 chỗ', hot: true, consultOnly: false },
        { iso: '2026-12-22', label: '22/12', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 7 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-24', label: '24/12', weekday: 'Lễ Noel', surcharge: 450000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Dịp Lễ Noel (24/12) quỹ phòng Địa Trung Hải & giá vé AirGate thay đổi theo từng giờ.' },
        { iso: '2026-12-27', label: '27/12', weekday: 'Chủ nhật', surcharge: 250000, seats: 'Còn 6 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-31', label: '31/12', weekday: 'Tết Dương Lịch', surcharge: 750000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Cao điểm Tết Dương Lịch (31/12) — cần kiểm tra trực tiếp quỹ phòng & vé bay AirGate thực tế.' }
      ],
      '2027-01': [
        { iso: '2027-01-01', label: '01/01', weekday: 'Tết Dương Lịch', surcharge: 750000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Ngày Lễ 01/01 — giá vé máy bay & khách sạn cần nhân viên xác nhận thực tế trước khi giữ chỗ.' },
        { iso: '2027-01-05', label: '05/01', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 9 chỗ', hot: false, consultOnly: false },
        { iso: '2027-01-09', label: '09/01', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 6 chỗ', hot: true, consultOnly: false },
        { iso: '2027-01-14', label: '14/01', weekday: 'Thứ 5 (Ngày thường)', surcharge: 0, seats: 'Còn 8 chỗ', hot: false, consultOnly: false }
      ]
    };

    const FLIGHT_OPTIONS = {
      sgn: {
        label: 'TP.HCM (SGN ⇄ PQC)',
        outbound: [
          { id: 'vj-out', airline: 'Vietjet Air', code: 'VJ321', dep: '07:15', arr: '08:20', bag: '7kg xách tay + 20kg ký gửi', price: 1190000, checkFare: false },
          { id: 'qh-out', airline: 'Bamboo Airways', code: 'QH1521', dep: '08:00', arr: '09:05', bag: '7kg xách tay + 20kg ký gửi', price: 1390000, checkFare: false },
          { id: 'vn-out', airline: 'Vietnam Airlines', code: 'VN1825', dep: '08:30', arr: '09:35', bag: '10kg xách tay + 23kg ký gửi', price: 1590000, checkFare: true }
        ],
        inbound: [
          { id: 'vj-in', airline: 'Vietjet Air', code: 'VJ332', dep: '17:10', arr: '18:15', bag: '7kg xách tay + 20kg ký gửi', price: 1190000, checkFare: false },
          { id: 'qh-in', airline: 'Bamboo Airways', code: 'QH1524', dep: '16:50', arr: '17:55', bag: '7kg xách tay + 20kg ký gửi', price: 1390000, checkFare: false },
          { id: 'vn-in', airline: 'Vietnam Airlines', code: 'VN1828', dep: '16:45', arr: '17:50', bag: '10kg xách tay + 23kg ký gửi', price: 1590000, checkFare: true }
        ]
      },
      han: {
        label: 'Hà Nội (HAN ⇄ PQC)',
        outbound: [
          { id: 'vj-han-out', airline: 'Vietjet Air', code: 'VJ457', dep: '07:05', arr: '09:15', bag: '7kg xách tay + 20kg ký gửi', price: 1690000, checkFare: false },
          { id: 'qh-han-out', airline: 'Bamboo Airways', code: 'QH1621', dep: '07:45', arr: '09:55', bag: '7kg xách tay + 20kg ký gửi', price: 1890000, checkFare: false },
          { id: 'vn-han-out', airline: 'Vietnam Airlines', code: 'VN1235', dep: '08:00', arr: '10:10', bag: '10kg xách tay + 23kg ký gửi', price: 2150000, checkFare: true }
        ],
        inbound: [
          { id: 'vj-han-in', airline: 'Vietjet Air', code: 'VJ462', dep: '16:40', arr: '18:50', bag: '7kg xách tay + 20kg ký gửi', price: 1690000, checkFare: false },
          { id: 'qh-han-in', airline: 'Bamboo Airways', code: 'QH1624', dep: '16:25', arr: '18:35', bag: '7kg xách tay + 20kg ký gửi', price: 1890000, checkFare: false },
          { id: 'vn-han-in', airline: 'Vietnam Airlines', code: 'VN1238', dep: '16:15', arr: '18:25', bag: '10kg xách tay + 23kg ký gửi', price: 2150000, checkFare: true }
        ]
      },
      ferry: {
        label: 'Tàu cao tốc Rạch Giá ⇄ PQC',
        portNote: 'Cảng Rạch Giá ⇄ Cảng Bãi Vòng Phú Quốc (2h15p · Đã gồm trung chuyển cảng)',
        outbound: [
          { id: 'sd-out', airline: 'Tàu Superdong / Phú Quốc Express', code: 'RG-PQ 08:00', dep: '08:00', arr: '10:15', bag: '15kg hành lý miễn cước · Cập cảng Bãi Vòng', price: 340000, checkFare: false },
          { id: 'pqe-out', airline: 'Phú Quốc Express (Tàu 2 thân)', code: 'RG-PQ 10:30', dep: '10:30', arr: '12:45', bag: '15kg hành lý miễn cước · Cập cảng Bãi Vòng', price: 340000, checkFare: false }
        ],
        inbound: [
          { id: 'sd-in', airline: 'Tàu Superdong / Phú Quốc Express', code: 'PQ-RG 13:30', dep: '13:30', arr: '15:45', bag: '15kg hành lý miễn cước · Rời cảng Bãi Vòng', price: 340000, checkFare: false },
          { id: 'pqe-in', airline: 'Phú Quốc Express (Tàu 2 thân)', code: 'PQ-RG 16:00', dep: '16:00', arr: '18:15', bag: '15kg hành lý miễn cước · Rời cảng Bãi Vòng', price: 340000, checkFare: false }
        ]
      },
      hatien: {
        label: 'Phà Hà Tiên ⇄ Phú Quốc (Thạnh Thới)',
        portNote: 'Cảng Thạnh Thới (Hà Tiên) ⇄ Cảng Đá Chồng / Bãi Thơm Phú Quốc (2h30p · Hỗ trợ chở xe máy & ô tô)',
        outbound: [
          { id: 'tt-out-1', airline: 'Phà Thạnh Thới (Chuyến sáng)', code: 'HT-PQ 07:30', dep: '07:30', arr: '10:00', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-out-2', airline: 'Phà Thạnh Thới (Chuyến trưa)', code: 'HT-PQ 10:15', dep: '10:15', arr: '12:45', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-out-3', airline: 'Phà Thạnh Thới (Chuyến chiều)', code: 'HT-PQ 13:30', dep: '13:30', arr: '16:00', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false }
        ],
        inbound: [
          { id: 'tt-in-1', airline: 'Phà Thạnh Thới (Chuyến sáng)', code: 'PQ-HT 09:45', dep: '09:45', arr: '12:15', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-in-2', airline: 'Phà Thạnh Thới (Chuyến chiều)', code: 'PQ-HT 13:00', dep: '13:00', arr: '15:30', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-in-3', airline: 'Phà Thạnh Thới (Chuyến muộn)', code: 'PQ-HT 16:00', dep: '16:00', arr: '18:30', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false }
        ]
      }
    };

    const FERRY_VEHICLES = {
      none: { label: 'Chỉ hành khách (Không mang xe)', price: 0, requireCheck: false },
      motorbike: { label: 'Gửi kèm Xe máy khứ hồi (+160.000đ)', price: 160000, requireCheck: false },
      car: { label: 'Gửi kèm Ô tô 4–7 chỗ khứ hồi (+1.400.000đ)', price: 1400000, requireCheck: true }
    };

    // STATE VARIABLES
    let currentPageId = 'tour-catalog';
    let currentModalType = 'tour';
    let currentModalMode = 'hold';
    let tourCatFilter = 'all';
    let comboDurFilter = 'all';
    const COMBO_MOODS = {
      islands: ['cb6'],
      'cable-car': ['cb9'],
      family: ['cb3', 'cb8'],
      sunset: ['cb2', 'cb7']
    };

    let comboMood = '';
    let comboAreaFilter = 'all';

    let activeTour = TOURS[0];
    let tourMonth = '2026-12';
    let tourDateObj = TOUR_CALENDAR['2026-12'][1];
    let tourRouteKey = 'land';
    let selectedOutIdx = 0;
    let selectedInIdx = 0;
    let tourFerryVehicle = 'none';
    let tourPax = { adult: 2, child: 0, infant: 0 };
    let allTourDaysOpen = true;
    let tourNightsConfig = [
      { area: 'Bắc Đảo', hotelId: 'aurora' },
      { area: 'Nam Đảo', hotelId: 'venice' }
    ];

    let activeCombo = COMBOS[1];
    let comboTierKey = 'std';
    let comboRouteKey = 'none';
    let comboOutIdx = 0;
    let comboInIdx = 0;
    let comboFerryVehicle = 'none';
    let comboPax = { adult: 2, child: 0, infant: 0 };
    let comboNightsConfig = [
      { area: 'Bắc Đảo', hotelId: 'aurora' },
      { area: 'Nam Đảo', hotelId: 'amalfi' }
    ];

    function fmtVND(n) {
      return Math.round(n).toLocaleString('vi-VN') + 'đ';
    }

    function showToast(msg) {
      const box = document.getElementById('toastBox');
      box.textContent = msg;
      box.classList.remove('hidden');
      clearTimeout(window._toastTimer);
      window._toastTimer = setTimeout(() => box.classList.add('hidden'), 3200);
    }

    function openLightbox(src) {
      document.getElementById('lightboxImg').src = src;
      const modal = document.getElementById('lightboxModal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    // NAVIGATION SWITCHER
    function switchPage(pageId, syncUrl = true, detailKey = '') {
      if (syncUrl) {
        const itemKey = detailKey || (pageId === 'tour-detail' ? activeTour.id : pageId === 'combo-detail' ? activeCombo.id : '');
        const hash = '#' + pageId + (itemKey ? '/' + itemKey : '');
        if (window.location.hash !== hash) history.pushState(null, '', hash);
      }

      currentPageId = pageId;
      document.querySelectorAll('.page-view').forEach(el => el.classList.add('hidden'));
      document.getElementById('page-' + pageId).classList.remove('hidden');

      document.querySelectorAll('.nav-pill').forEach(btn => {
        btn.className = 'nav-pill px-3.5 py-2 rounded-xl text-xs sm:text-[13px] font-bold whitespace-nowrap transition text-slate-600 hover:text-slate-900';
      });

      const activeTab = document.getElementById('tab-' + pageId);
      if (activeTab) {
        activeTab.className = 'nav-pill px-3.5 py-2 rounded-xl text-xs sm:text-[13px] font-bold whitespace-nowrap transition bg-brand text-white shadow-sm';
      }

      const mobBar = document.getElementById('mobileStickyBar');
      if (pageId === 'tour-detail' || pageId === 'combo-detail') {
        mobBar.classList.remove('hidden');
      } else {
        mobBar.classList.add('hidden');
      }

      if (pageId === 'tour-detail') renderTourDetail();
      if (pageId === 'combo-detail') renderComboDetail();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function triggerMobileAction(mode) {
      const target = currentPageId === 'combo-detail' ? 'combo' : 'tour';
      openBookingModal(target, mode);
    }

    // ================= PAGE 1: TOUR CATALOG =================
    function setTourFilter(value) {
      tourCatFilter = value;
      document.querySelectorAll('.tour-pill').forEach(pill => {
        const active = pill.dataset.tourFilter === value;
        pill.className = 'tour-pill px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap ' +
          (active ? 'bg-brand text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
        pill.setAttribute('aria-pressed', String(active));
      });
      document.getElementById('tourBannerDuration').value =
        value === '3N2Đ' || value === '4N3Đ' ? value : 'all';
      renderTourCatalog();
    }

    function submitTourBannerSearch(event) {
      event.preventDefault();
      document.getElementById('tourSearchInput').value = document.getElementById('tourBannerSearch').value;
      setTourFilter(document.getElementById('tourBannerDuration').value);
      document.getElementById('tour-catalog-filters').scrollIntoView();
    }

    function renderTourCatalog() {
      const origin = document.getElementById('tourOriginSelect').value;
      const search = document.getElementById('tourSearchInput').value;
      document.getElementById('tourBannerSearch').value = search;
      const kw = search.trim().toLowerCase();
      const sort = document.getElementById('tourSortSelect').value;

      let list = TOURS.filter(t => {
        if (tourCatFilter === '3N2Đ' || tourCatFilter === '4N3Đ') {
          if (t.duration !== tourCatFilter) return false;
        } else if (tourCatFilter !== 'all') {
          if (t.transport !== tourCatFilter) return false;
        }
        if (origin !== 'all' && t.origin !== origin) return false;
        if (kw && !t.title.toLowerCase().includes(kw) && !t.code.toLowerCase().includes(kw)) return false;
        return true;
      });

      if (sort === 'asc') list.sort((a, b) => a.price - b.price);
      if (sort === 'desc') list.sort((a, b) => b.price - a.price);

      document.getElementById('tourCatalogCount').textContent = list.length;
      document.getElementById('tourCatalogGrid').innerHTML = list.map(t => `
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full">
          <div class="relative aspect-[16/10] bg-brand overflow-hidden cursor-pointer group" onclick="openTourDetail('${t.id}')">
            <img src="${t.img}" alt="${t.title}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/800x500/1B4D3E/FFFFFF?text=Rooty+Trip'" />
            <span class="absolute top-3 left-3 ${t.badgeColor} text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${t.badge}</span>
            <span class="absolute top-3 right-3 bg-white/95 text-brand text-[11px] font-extrabold px-2 py-0.5 rounded-md">${t.code.split('-').pop()}</span>
            <span class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">⏱️ ${t.duration} · ${t.transport}</span>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <h3 onclick="openTourDetail('${t.id}')" class="font-extrabold text-base text-slate-900 leading-snug line-clamp-2 min-h-[44px] mb-2 cursor-pointer hover:text-brand transition">
              ${t.title}
            </h3>
            <div class="text-xs text-slate-500 space-y-1 mb-3">
              <div>📍 Khởi hành: <strong class="text-slate-700">${t.origin}</strong> (Hằng ngày)</div>
              <div>🏨 Lưu trú: <strong class="text-slate-700">${t.hotel}</strong></div>
            </div>
            <div class="flex flex-wrap gap-1.5 mb-4">
              ${t.tags.map(tag => `<span class="px-2 py-0.5 rounded-md bg-brand-light text-brand text-[11px] font-bold">✓ ${tag}</span>`).join('')}
            </div>
            <div class="mt-auto pt-3.5 border-t border-slate-100 flex items-end justify-between gap-2">
              <div>
                <div class="text-[11px] text-slate-400 font-medium">Giá Land Tour từ</div>
                <strong class="text-lg sm:text-xl font-extrabold text-rose-600">${fmtVND(t.price)}</strong>
              </div>
              <button type="button" onclick="openTourDetail('${t.id}')" class="px-3.5 py-2 rounded-xl bg-brand text-white text-xs font-extrabold hover:bg-brand-dark transition whitespace-nowrap">
                Xem lịch trình →
              </button>
            </div>
          </div>
        </article>
      `).join('');
    }

    function openTourDetail(id, syncUrl = true) {
      activeTour = TOURS.find(t => t.id === id) || TOURS[0];
      if (activeTour.transport === 'Vé Tàu') tourRouteKey = 'hatien';
      else if (activeTour.transport === 'Vé Máy Bay') tourRouteKey = activeTour.origin === 'Hà Nội' ? 'han' : 'sgn';
      else tourRouteKey = 'land';
      selectedOutIdx = 0;
      selectedInIdx = 0;
      tourFerryVehicle = 'none';
      if (activeTour.duration === '4N3Đ') {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      }
      switchPage('tour-detail', syncUrl);
    }

    // ================= PAGE 2: COMBO CATALOG =================
    function setComboFilter(val, btn) {
      comboDurFilter = val;
      comboAreaFilter = 'all';
      document.querySelectorAll('.combo-pill').forEach(p => {
        p.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap';
      });
      btn.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand text-white whitespace-nowrap';
      renderComboCatalog();
    }

    function setComboArea(area) {
      comboAreaFilter = comboAreaFilter === area ? 'all' : area;
      renderComboCatalog();
    }

    function setComboMood(mood) {
      comboMood = comboMood === mood ? '' : mood;
      document.querySelectorAll('[data-combo-mood]').forEach(button => {
        button.setAttribute('aria-pressed', String(button.dataset.comboMood === comboMood));
      });
      document.getElementById('comboSearchInput').value = document.getElementById('comboBannerSearch').value;
      renderComboCatalog();
    }

    function submitComboBannerSearch(event) {
      event.preventDefault();
      document.getElementById('comboSearchInput').value = document.getElementById('comboBannerSearch').value;
      renderComboCatalog();
      document.getElementById('combo-catalog-filters').scrollIntoView();
    }

    function renderComboCatalog() {
      const search = document.getElementById('comboSearchInput').value;
      document.getElementById('comboBannerSearch').value = search;
      const kw = search.trim().toLowerCase();
      const moodCombos = COMBO_MOODS[comboMood];
      const list = COMBOS.filter(c => {
        if (moodCombos && !moodCombos.includes(c.id)) return false;
        if (comboDurFilter !== 'all' && c.duration !== comboDurFilter) return false;
        if (comboAreaFilter !== 'all' && c.area !== comboAreaFilter) return false;
        if (kw && !c.title.toLowerCase().includes(kw) && !c.tags.join(' ').toLowerCase().includes(kw)) return false;
        return true;
      });

      document.getElementById('comboCatalogCount').textContent = list.length;
      const grid = document.getElementById('comboCatalogGrid');
      if (!list.length) {
        grid.innerHTML = '<p class="col-span-full rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-700">Chưa tìm thấy combo phù hợp. Hãy thử đổi từ khóa hoặc bộ lọc.</p>';
        return;
      }
      grid.innerHTML = list.map(c => `
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full">
          <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden cursor-pointer group" onclick="openComboDetail('${c.id}')">
            <img src="${c.img}" alt="${c.title}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/800x500/1B4D3E/FFFFFF?text=Combo+Phu+Quoc'" />
            <span class="absolute top-3 left-3 bg-brand-accent text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${c.badge}</span>
            <span class="absolute top-3 right-3 bg-white/95 text-slate-800 text-[11px] font-extrabold px-2 py-0.5 rounded-md">${c.area}</span>
            <span class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">🏨 ${c.duration} · Đón tiễn sân bay</span>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <h3 onclick="openComboDetail('${c.id}')" class="font-extrabold text-base text-slate-900 leading-snug line-clamp-2 min-h-[44px] mb-2.5 cursor-pointer hover:text-brand transition">
              ${c.title}
            </h3>
            <div class="flex flex-wrap gap-1.5 mb-4">
              ${c.tags.map(tag => `<span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-200/70 text-[11px] font-bold">✓ ${tag}</span>`).join('')}
            </div>
            <div class="mt-auto pt-3.5 border-t border-slate-100 flex items-end justify-between gap-2">
              <div>
                <div class="text-[11px] text-slate-400 font-medium">Giá Combo từ</div>
                <strong class="text-lg sm:text-xl font-extrabold text-rose-600">${fmtVND(c.price)}</strong>
              </div>
              <button type="button" onclick="openComboDetail('${c.id}')" class="px-3.5 py-2 rounded-xl bg-brand text-white text-xs font-extrabold hover:bg-brand-dark transition whitespace-nowrap">
                Chọn KS &amp; Đặt →
              </button>
            </div>
          </div>
        </article>
      `).join('');
    }

    function openComboDetail(comboId, syncUrl = true) {
      activeCombo = COMBOS.find(c => c.id === comboId) || COMBOS[1];
      const defHotel = PARTNER_HOTELS.find(h => h.id === activeCombo.defaultHotelId) || PARTNER_HOTELS[0];
      const nights = activeCombo.nights || 2;
      document.getElementById('cd-nights-select').value = String(nights);
      if (nights === 2) {
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: defHotel.area, hotelId: defHotel.id }
        ];
      } else {
        comboNightsConfig = Array.from({ length: nights }, () => ({ area: defHotel.area, hotelId: defHotel.id }));
      }
      switchPage('combo-detail', syncUrl);
    }

    function openComboWithHotel(hotelId, syncUrl = true) {
      const h = PARTNER_HOTELS.find(x => x.id === hotelId) || PARTNER_HOTELS[0];
      activeCombo = COMBOS.find(c => c.area === h.area) || COMBOS[1];
      document.getElementById('cd-nights-select').value = '2';
      comboNightsConfig = [
        { area: h.area, hotelId: h.id },
        { area: h.area, hotelId: h.id }
      ];
      switchPage('combo-detail', syncUrl, 'hotel/' + h.id);
    }

    // ================= HELPER RENDER NIGHT-BY-NIGHT HOTEL CARDS =================
    function renderNightHotelCards(containerId, configArr, mode) {
      const container = document.getElementById(containerId);
      container.innerHTML = configArr.map((item, idx) => {
        const hotelsInArea = PARTNER_HOTELS.filter(h => h.area === item.area);
        const curHotel = PARTNER_HOTELS.find(h => h.id === item.hotelId) || hotelsInArea[0];
        const isNam = item.area === 'Nam Đảo';
        return `
          <div class="rounded-xl border ${isNam ? 'border-amber-200 bg-amber-50/40' : 'border-emerald-200 bg-emerald-50/40'} p-3.5">
            <div class="flex items-center justify-between gap-2 mb-2">
              <span class="px-2.5 py-0.5 rounded-lg ${isNam ? 'bg-amber-500 text-white' : 'bg-brand text-white'} text-[11px] font-extrabold">
                🌙 Đêm ${idx + 1}
              </span>
              <div class="flex bg-white p-0.5 rounded-lg border border-slate-200 text-[11px]">
                <button type="button" onclick="changeNightArea('${mode}', ${idx}, 'Nam Đảo')"
                  class="px-2 py-0.5 rounded-md font-extrabold transition ${isNam ? 'bg-amber-500 text-white' : 'text-slate-600 hover:text-slate-900'}">
                  Nam Đảo (10)
                </button>
                <button type="button" onclick="changeNightArea('${mode}', ${idx}, 'Bắc Đảo')"
                  class="px-2 py-0.5 rounded-md font-extrabold transition ${!isNam ? 'bg-brand text-white' : 'text-slate-600 hover:text-slate-900'}">
                  Bắc Đảo (4)
                </button>
              </div>
            </div>

            <select onchange="changeNightHotel('${mode}', ${idx}, this.value)"
              class="w-full px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-extrabold text-slate-900 focus:outline-none focus:border-brand">
              ${hotelsInArea.map(h => {
                const priceTag = mode === 'tour'
                  ? (h.tourSurcharge === 0 ? 'Tiêu chuẩn (+0đ)' : `+${fmtVND(h.tourSurcharge)}/khách`)
                  : `${fmtVND(h.pricePerNight)}/đêm`;
                return `<option value="${h.id}" ${h.id === curHotel.id ? 'selected' : ''}>${h.name} (${priceTag})</option>`;
              }).join('')}
            </select>

            <div class="text-[11px] text-slate-600 mt-1.5 flex items-center justify-between gap-2">
              <span class="truncate">📍 ${curHotel.location}</span>
              <span class="font-bold text-amber-800 shrink-0">${curHotel.stars}</span>
            </div>
          </div>
        `;
      }).join('');
    }

    function changeNightArea(mode, idx, newArea) {
      const firstHotel = PARTNER_HOTELS.find(h => h.area === newArea) || PARTNER_HOTELS[0];
      if (mode === 'tour') {
        tourNightsConfig[idx] = { area: newArea, hotelId: firstHotel.id };
        renderTourNightHotels();
        updateTourStickyBox();
      } else {
        comboNightsConfig[idx] = { area: newArea, hotelId: firstHotel.id };
        renderComboNightHotels();
        updateComboCalculation();
      }
    }

    function changeNightHotel(mode, idx, hotelId) {
      if (mode === 'tour') {
        tourNightsConfig[idx].hotelId = hotelId;
        renderTourNightHotels();
        updateTourStickyBox();
      } else {
        comboNightsConfig[idx].hotelId = hotelId;
        renderComboNightHotels();
        updateComboCalculation();
      }
    }

    // ================= PAGE 3: TOUR DETAIL LOGIC =================
    function getSelectedFlightTotal() {
      if (tourRouteKey === 'land') return 0;
      const r = FLIGHT_OPTIONS[tourRouteKey];
      const outF = r.outbound[selectedOutIdx] || r.outbound[0];
      const inF = r.inbound[selectedInIdx] || r.inbound[0];
      return outF.price + inF.price;
    }

    function setTourNights(n) {
      document.getElementById('td-nights-2').className = n === 2
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-nights-3').className = n === 3
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';

      document.getElementById('td-spec-dur').textContent = n === 3 ? '4 Ngày 3 Đêm' : '3 Ngày 2 Đêm';
      if (n === 2) {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      } else {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      }
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function applyTourHotelPreset(preset) {
      if (preset === '1b1n') {
        setTourNights(2);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      } else if (preset === '2n0b') {
        setTourNights(2);
        tourNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '1b2n') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2b1n') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Bắc Đảo', hotelId: 'laracine' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '3n0b') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' },
          { area: 'Nam Đảo', hotelId: 'routine' }
        ];
      }
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function renderTourNightHotels() {
      const n = tourNightsConfig.length;
      document.getElementById('td-nights-2').className = n === 2
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-nights-3').className = n === 3
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';

      document.getElementById('td-hotel-presets').innerHTML = `
        <span class="text-[11px] font-extrabold text-slate-500">Chọn nhanh phân bổ:</span>
        <button type="button" onclick="applyTourHotelPreset('1b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Bắc + 1 Nam (3N2Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('2n0b')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-900 text-[11px] font-bold text-slate-700 transition">2 Đêm Nam – Không Bắc (3N2Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('1b2n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Bắc + 2 Nam (4N3Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('2b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">2 Bắc + 1 Nam (4N3Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('3n0b')" class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 hover:bg-amber-100 text-[11px] font-extrabold text-amber-900 transition">3 Đêm Nam Đảo – Không Bắc (4N3Đ)</button>
      `;

      renderNightHotelCards('td-nights-hotel-list', tourNightsConfig, 'tour');
    }

    function renderTourDetail() {
      document.getElementById('td-breadcrumb').textContent = activeTour.title;
      document.getElementById('td-code').textContent = 'Mã tour: ' + activeTour.code;
      document.getElementById('td-badge').textContent = activeTour.badge;
      document.getElementById('td-title').textContent = activeTour.title;
      document.getElementById('td-spec-dur').textContent = tourNightsConfig.length === 3 ? '4 Ngày 3 Đêm' : '3 Ngày 2 Đêm';
      document.getElementById('td-main-img').src = activeTour.img;

      document.getElementById('td-sub-gallery').innerHTML = activeTour.subImgs.map(u => `
        <div class="overflow-hidden cursor-pointer group" onclick="document.getElementById('td-main-img').src='${u}'">
          <img src="${u}" alt="Ảnh tour" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/500x350/1B4D3E/FFFFFF?text=Rooty+Trip'" />
        </div>
      `).join('');

      document.getElementById('td-highlights-grid').innerHTML = activeTour.highlights6.map(h => `
        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3.5 flex items-start gap-3">
          <div class="w-9 h-9 rounded-xl bg-brand-light text-brand flex items-center justify-center text-lg shrink-0">${h.icon}</div>
          <div>
            <div class="text-[11px] font-bold text-slate-400">${h.label}</div>
            <div class="text-xs font-extrabold text-slate-900 mt-0.5 leading-snug">${h.val}</div>
          </div>
        </div>
      `).join('');

      allTourDaysOpen = true;
      document.getElementById('td-toggle-days-btn').textContent = 'Thu gọn tất cả';
      document.getElementById('td-itinerary-list').innerHTML = activeTour.itinerary.map(d => `
        <div class="td-day-box border border-slate-200 rounded-xl overflow-hidden">
          <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden')" class="w-full px-4 py-3.5 bg-slate-50 flex flex-wrap items-center justify-between gap-2 text-left">
            <div class="flex items-center gap-2.5 flex-wrap">
              <span class="px-2.5 py-1 rounded-lg bg-brand text-white text-xs font-extrabold">${d.day}</span>
              <span class="font-extrabold text-xs sm:text-sm text-slate-900">${d.title}</span>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">🍽️ ${d.meals}</span>
          </button>
          <div class="td-day-body p-4 bg-white border-t border-slate-100">
            <div class="border-l-2 border-slate-200 ml-2 pl-4 space-y-3">
              ${d.slots.map(s => `
                <div class="relative">
                  <span class="w-2.5 h-2.5 rounded-full bg-brand-accent ring-4 ring-white absolute -left-[21px] top-1"></span>
                  <div class="text-xs font-extrabold text-brand">${s.time}</div>
                  <div class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">${s.desc}</div>
                </div>
              `).join('')}
            </div>
          </div>
        </div>
      `).join('');

      renderTourCalendar();
      renderTourFlights();
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function toggleAllTourDays() {
      allTourDaysOpen = !allTourDaysOpen;
      document.querySelectorAll('.td-day-body').forEach(el => {
        el.classList.toggle('hidden', !allTourDaysOpen);
      });
      document.getElementById('td-toggle-days-btn').textContent = allTourDaysOpen ? 'Thu gọn tất cả' : 'Mở tất cả';
    }

    function switchTourMonth(m) {
      tourMonth = m;
      document.getElementById('td-m-12').className = m === '2026-12' ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition' : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-m-01').className = m === '2027-01' ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition' : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      tourDateObj = TOUR_CALENDAR[m][0];
      renderTourCalendar();
      renderTourFlights();
      updateTourStickyBox();
    }

    function selectTourDate(iso) {
      tourDateObj = TOUR_CALENDAR[tourMonth].find(d => d.iso === iso) || TOUR_CALENDAR[tourMonth][0];
      renderTourCalendar();
      renderTourFlights();
      updateTourStickyBox();
    }

    function renderTourCalendar() {
      document.getElementById('td-calendar-grid').innerHTML = TOUR_CALENDAR[tourMonth].map(d => {
        const isSel = d.iso === tourDateObj.iso;
        const landUnit = activeTour.price + d.surcharge;
        const badgeCls = d.consultOnly
          ? 'bg-amber-100 text-amber-800 border border-amber-300'
          : (d.hot ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700');
        return `
          <button type="button" onclick="selectTourDate('${d.iso}')"
            class="p-3 rounded-xl border-2 text-left transition ${isSel ? (d.consultOnly ? 'border-amber-500 bg-amber-50/70 shadow-sm' : 'border-brand bg-brand-light shadow-sm') : 'border-slate-200 bg-white hover:border-brand/50'}">
            <div class="flex items-center justify-between gap-1 text-[11px] font-bold text-slate-500 mb-1">
              <span class="truncate">${d.weekday}</span>
              <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold shrink-0 ${badgeCls}">${d.seats}</span>
            </div>
            <div class="text-sm font-extrabold text-slate-900">${d.label}/${tourMonth.slice(0, 4)}</div>
            <div class="text-xs font-extrabold ${d.consultOnly ? 'text-amber-800' : 'text-rose-600'} mt-0.5">
              ${d.consultOnly ? 'Từ ' + fmtVND(landUnit) : fmtVND(landUnit)}
            </div>
          </button>
        `;
      }).join('');
    }

    function setTourRoute(rKey) {
      tourRouteKey = rKey;
      selectedOutIdx = 0;
      selectedInIdx = 0;
      if (rKey !== 'hatien') tourFerryVehicle = 'none';
      renderTourFlights();
      updateTourStickyBox();
    }

    function setTourFerryVehicle(vKey) {
      tourFerryVehicle = vKey;
      renderTourFlights();
      updateTourStickyBox();
    }

    function selectTourFlight(dir, idx) {
      if (dir === 'out') selectedOutIdx = idx;
      if (dir === 'in') selectedInIdx = idx;
      renderTourFlights();
      updateTourStickyBox();
    }

    function renderTourFlights() {
      ['land', 'sgn', 'han', 'ferry', 'hatien'].forEach(k => {
        const btn = document.getElementById('td-route-' + k);
        if (!btn) return;
        btn.className = k === tourRouteKey
          ? 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-brand text-white border border-brand transition'
          : 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition';
      });

      const box = document.getElementById('td-flight-selector-box');
      if (tourRouteKey === 'land') {
        box.innerHTML = `
          <div class="bg-brand-light/70 border border-emerald-200 rounded-xl p-4 flex items-center justify-between gap-3 text-xs sm:text-sm">
            <div class="flex items-start gap-3">
              <span class="text-2xl">🚐</span>
              <div>
                <strong class="text-slate-900 block">Gói Land Tour (Tự túc vé bay / vé tàu / vé phà)</strong>
                <p class="text-slate-600 mt-0.5">Xe du lịch &amp; HDV Rooty Trip đón tiễn tận sảnh sân bay PQC / cảng Bãi Vòng / cảng Đá Chồng theo giờ đến thực tế.</p>
              </div>
            </div>
            <strong class="text-brand font-extrabold whitespace-nowrap">+0đ</strong>
          </div>
        `;
        return;
      }

      const r = FLIGHT_OPTIONS[tourRouteKey];
      const outF = r.outbound[selectedOutIdx] || r.outbound[0];
      const inF = r.inbound[selectedInIdx] || r.inbound[0];
      const roundTripTotal = outF.price + inF.price;
      const isSea = tourRouteKey === 'ferry' || tourRouteKey === 'hatien';
      const legUnitLabel = isSea ? 'Giá vé / khách' : 'Giá / khách';

      const portNoticeHtml = r.portNote ? `
        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-950 flex flex-wrap items-center justify-between gap-2">
          <span>⚓ <strong>Tuyến bến cảng:</strong> ${r.portNote}</span>
          <span class="text-[11px] font-bold text-teal-700">Trẻ &lt; 6 tuổi miễn phí vé phà/tàu</span>
        </div>
      ` : '';

      const hatienVehicleHtml = tourRouteKey === 'hatien' ? `
        <div class="mt-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
          <div class="text-xs font-extrabold text-amber-950 mb-2">🛵 Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên ⇄ Phú Quốc (Tính theo xe khứ hồi):</div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            ${Object.keys(FERRY_VEHICLES).map(vk => {
              const v = FERRY_VEHICLES[vk];
              const active = tourFerryVehicle === vk;
              return `
                <button type="button" onclick="setTourFerryVehicle('${vk}')"
                  class="p-2.5 rounded-xl border-2 text-left text-xs transition ${active ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-amber-400'}">
                  <div class="font-extrabold text-slate-900">${v.label.split(' (')[0]}</div>
                  <div class="font-bold mt-0.5 ${v.price > 0 ? 'text-rose-600' : 'text-brand'}">${v.price === 0 ? '+0đ' : '+' + fmtVND(v.price) + ' / xe'}</div>
                </button>
              `;
            }).join('')}
          </div>
        </div>
      ` : '';

      box.innerHTML = `
        ${portNoticeHtml}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU ĐI' : '🛫 CHỌN CHUYẾN CHIỀU ĐI'} (${tourDateObj.label})</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.outbound.map((f, idx) => `
              <button type="button" onclick="selectTourFlight('out', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === selectedOutIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === selectedOutIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>

          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU VỀ' : '🛬 CHỌN CHUYẾN CHIỀU VỀ'} (NGÀY CUỐI)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.inbound.map((f, idx) => `
              <button type="button" onclick="selectTourFlight('in', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === selectedInIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === selectedInIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>
        </div>
        ${hatienVehicleHtml}
        <div class="mt-3 bg-sky-900 text-white rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
          <span>Tổng vé khứ hồi đã chọn: <strong>${outF.code} (${fmtVND(outF.price)})</strong> + <strong>${inF.code} (${fmtVND(inF.price)})</strong></span>
          <strong class="text-sm text-amber-300">= ${fmtVND(roundTripTotal)} / khách</strong>
        </div>
      `;
    }

    function updateTourPax(type, delta) {
      tourPax[type] = Math.max(0, tourPax[type] + delta);
      if (tourPax.adult === 0 && tourPax.child === 0) tourPax.adult = 1;
      document.getElementById('td-pax-adult').textContent = tourPax.adult;
      document.getElementById('td-pax-child').textContent = tourPax.child;
      document.getElementById('td-pax-infant').textContent = tourPax.infant;
      updateTourStickyBox();
    }

    function updateTourStickyBox() {
      const nightsCount = tourNightsConfig.length;
      const extraNightLand = nightsCount === 3 && activeTour.duration !== '4N3Đ' ? 1150000 : 0;
      const landUnit = activeTour.price + tourDateObj.surcharge + extraNightLand;
      const flightUnit = getSelectedFlightTotal();

      let hotelAdd = 0;
      const summaryLines = tourNightsConfig.map((item, idx) => {
        const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
        hotelAdd += h.tourSurcharge;
        return `<div class="flex justify-between gap-2 text-[11px]">
          <span class="text-slate-500">Đêm ${idx + 1} (${h.area}):</span>
          <span class="text-slate-900 text-right">${h.name}</span>
        </div>`;
      });

      const adultUnit = landUnit + flightUnit + hotelAdd;
      const childTransportFactor = (tourRouteKey === 'ferry' || tourRouteKey === 'hatien') ? 0.70 : 0.85;
      const childUnit = Math.round(landUnit * 0.7) + Math.round(flightUnit * childTransportFactor) + Math.round(hotelAdd * 0.5);
      const infantUnit = (tourRouteKey === 'sgn' || tourRouteKey === 'han') ? 350000 : 0;

      const vehicleFee = tourRouteKey === 'hatien' ? (FERRY_VEHICLES[tourFerryVehicle]?.price || 0) : 0;
      const singleSurcharge = (tourPax.adult === 1 && tourPax.child === 0) ? (450000 * nightsCount) : 0;
      const total = (tourPax.adult * adultUnit) + (tourPax.child * childUnit) + (tourPax.infant * infantUnit) + singleSurcharge + vehicleFee;

      document.getElementById('td-sb-unit').textContent = fmtVND(adultUnit);
      document.getElementById('td-sb-breakdown-mini').textContent = `Land Tour: ${fmtVND(landUnit)} + Vé bay/tàu/phà: ${fmtVND(flightUnit)} + Phụ thu KS: ${fmtVND(hotelAdd)}`;
      document.getElementById('td-sb-date').textContent = `${tourDateObj.label}/${tourMonth.slice(0, 4)} (${tourDateObj.weekday.split(' ')[0]})`;
      document.getElementById('td-sb-dur-label').textContent = `${nightsCount + 1}N${nightsCount}Đ (${nightsCount} đêm KS)`;

      if (tourRouteKey === 'land') {
        document.getElementById('td-sb-trans').textContent = 'Tự túc vé (+0đ)';
      } else {
        const r = FLIGHT_OPTIONS[tourRouteKey];
        const outF = r.outbound[selectedOutIdx] || r.outbound[0];
        const inF = r.inbound[selectedInIdx] || r.inbound[0];
        const vehText = vehicleFee > 0 ? ` + ${FERRY_VEHICLES[tourFerryVehicle].label.split(' (')[0]} (${fmtVND(vehicleFee)})` : '';
        document.getElementById('td-sb-trans').textContent = `${outF.code} & ${inF.code} (${fmtVND(flightUnit)})${vehText}`;
      }

      document.getElementById('td-sb-nights-summary').innerHTML = summaryLines.join('');
      document.getElementById('td-sb-seats').textContent = tourDateObj.seats;

      document.getElementById('td-sb-adult-sub').textContent = fmtVND(adultUnit) + ' / khách';
      document.getElementById('td-sb-child-sub').textContent = fmtVND(childUnit) + ' / bé';
      document.getElementById('td-sb-infant-sub').textContent = infantUnit > 0 ? `${fmtVND(infantUnit)} (phí vé bay em bé)` : 'Miễn phí vé & Land Tour (0đ)';

      document.getElementById('td-single-note').classList.toggle('hidden', singleSurcharge === 0);
      document.getElementById('td-sb-total').textContent = fmtVND(total);

      // Kiểm tra trạng thái consultOnly (ngày cao điểm, chuyến bay cần check giá, hoặc chở ô tô qua phà)
      let isFlightCheckFare = false;
      if (tourRouteKey !== 'land') {
        const r = FLIGHT_OPTIONS[tourRouteKey];
        const outF = r.outbound[selectedOutIdx] || r.outbound[0];
        const inF = r.inbound[selectedInIdx] || r.inbound[0];
        isFlightCheckFare = !!(outF.checkFare || inF.checkFare);
      }
      const isFerryCarCheck = tourRouteKey === 'hatien' && !!(FERRY_VEHICLES[tourFerryVehicle]?.requireCheck);

      const requireConsultOnly = !!(tourDateObj.consultOnly || isFlightCheckFare || isFerryCarCheck);
      const consultNotice = document.getElementById('td-consult-notice');
      const consultReason = document.getElementById('td-consult-reason');
      const holdBtn = document.getElementById('td-btn-hold');
      const consultBtn = document.getElementById('td-btn-consult');

      if (requireConsultOnly) {
        consultNotice.classList.remove('hidden');
        consultReason.textContent = tourDateObj.consultOnly
          ? tourDateObj.reason
          : (isFerryCarCheck
            ? 'Vé chở ô tô 4–7 chỗ qua Phà Thạnh Thới Hà Tiên ⇄ Phú Quốc cần kiểm tra sàn xe thực tế theo chuyến trước khi chốt giữ chỗ.'
            : 'Hạng vé Vietnam Airlines đang chọn có giá biến động theo giờ trên AirGate — nhân viên cần kiểm tra giá thực tế trước khi giữ chỗ.');
        holdBtn.classList.add('hidden');
        consultBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-brand-accent to-amber-600 text-white font-extrabold text-sm shadow-md shadow-amber-500/25 hover:brightness-95 transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Yêu cầu tư vấn &amp; Kiểm tra chỗ thực tế</span>';
      } else {
        consultNotice.classList.add('hidden');
        holdBtn.classList.remove('hidden');
        consultBtn.className = 'w-full py-2.5 px-4 rounded-xl border-2 border-brand bg-brand-light/60 text-brand font-extrabold text-xs sm:text-sm hover:bg-brand-light transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Nhận tư vấn báo giá</span>';
      }

      if (currentPageId === 'tour-detail') {
        document.getElementById('mob-bar-total').textContent = fmtVND(total);
        document.getElementById('mob-btn-hold').classList.toggle('hidden', requireConsultOnly);
        document.getElementById('mob-btn-consult').className = requireConsultOnly
          ? 'px-3.5 py-2.5 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow'
          : 'px-3 py-2.5 rounded-xl border-2 border-brand bg-brand-light text-brand font-extrabold text-xs';
        document.getElementById('mob-btn-consult').textContent = requireConsultOnly ? '💬 Kiểm tra giá thực tế' : '💬 Tư vấn';
      }
    }

    // ================= PAGE 4: COMBO DETAIL LOGIC =================
    function setComboQuickDate(isoStr) {
      document.getElementById('cd-checkin-input').value = isoStr;
      updateComboCalculation();
    }

    function setComboTier(tier) {
      comboTierKey = tier;
      const styles = {
        std: document.getElementById('cd-tier-std'),
        view: document.getElementById('cd-tier-view'),
        island: document.getElementById('cd-tier-island')
      };
      Object.keys(styles).forEach(k => {
        styles[k].className = k === tier
          ? 'p-3.5 rounded-xl border-2 border-brand bg-brand-light text-left transition'
          : 'p-3.5 rounded-xl border border-slate-200 bg-slate-50 text-left hover:border-brand transition';
      });
      updateComboCalculation();
    }

    function onComboNightsChange() {
      const n = parseInt(document.getElementById('cd-nights-select').value, 10) || 2;
      while (comboNightsConfig.length < n) {
        comboNightsConfig.push({ area: 'Nam Đảo', hotelId: 'amalfi' });
      }
      if (comboNightsConfig.length > n) {
        comboNightsConfig = comboNightsConfig.slice(0, n);
      }
      renderComboNightHotels();
      updateComboCalculation();
    }

    function applyComboHotelPreset(preset) {
      if (preset === '1b1n') {
        document.getElementById('cd-nights-select').value = '2';
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2b2n') {
        document.getElementById('cd-nights-select').value = '4';
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Bắc Đảo', hotelId: 'laracine' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2n') {
        document.getElementById('cd-nights-select').value = '2';
        comboNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '3n') {
        document.getElementById('cd-nights-select').value = '3';
        comboNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' },
          { area: 'Nam Đảo', hotelId: 'routine' }
        ];
      }
      renderComboNightHotels();
      updateComboCalculation();
    }

    function renderComboNightHotels() {
      document.getElementById('cd-hotel-presets').innerHTML = `
        <span class="text-[11px] font-extrabold text-slate-500">Mẫu phân bổ nhanh:</span>
        <button type="button" onclick="applyComboHotelPreset('1b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Đêm Bắc + 1 Đêm Nam (3N2Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('2b2n')" class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-[11px] font-extrabold text-brand transition">2 Đêm Bắc + 2 Đêm Nam (5N4Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('2n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-900 text-[11px] font-bold text-slate-700 transition">2 Đêm Nam Đảo (3N2Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('3n')" class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 hover:bg-amber-100 text-[11px] font-extrabold text-amber-900 transition">3 Đêm Nam Đảo (4N3Đ)</button>
      `;
      renderNightHotelCards('cd-nights-hotel-list', comboNightsConfig, 'combo');
    }

    function setComboRoute(rKey) {
      comboRouteKey = rKey;
      comboOutIdx = 0;
      comboInIdx = 0;
      if (rKey !== 'hatien') comboFerryVehicle = 'none';
      renderComboFlights();
      updateComboCalculation();
    }

    function setComboFerryVehicle(vKey) {
      comboFerryVehicle = vKey;
      renderComboFlights();
      updateComboCalculation();
    }

    function selectComboFlight(dir, idx) {
      if (dir === 'out') comboOutIdx = idx;
      if (dir === 'in') comboInIdx = idx;
      renderComboFlights();
      updateComboCalculation();
    }

    function getComboFlightTotal() {
      if (comboRouteKey === 'none') return 0;
      const r = FLIGHT_OPTIONS[comboRouteKey];
      const outF = r.outbound[comboOutIdx] || r.outbound[0];
      const inF = r.inbound[comboInIdx] || r.inbound[0];
      return outF.price + inF.price;
    }

    function renderComboFlights() {
      ['none', 'sgn', 'han', 'ferry', 'hatien'].forEach(k => {
        const btn = document.getElementById('cd-route-' + k);
        if (!btn) return;
        btn.className = k === comboRouteKey
          ? 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-brand text-white border border-brand transition'
          : 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition';
      });

      const box = document.getElementById('cd-flight-selector-box');
      if (comboRouteKey === 'none') {
        box.innerHTML = `
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between text-xs">
            <span class="text-slate-600 font-semibold">Quý khách tự túc phương tiện ra Phú Quốc (Xe Rooty Trip vẫn đón tiễn sân bay PQC / cảng tàu 2 chiều).</span>
            <strong class="text-brand font-extrabold">+0đ</strong>
          </div>
        `;
        return;
      }

      const r = FLIGHT_OPTIONS[comboRouteKey];
      const outF = r.outbound[comboOutIdx] || r.outbound[0];
      const inF = r.inbound[comboInIdx] || r.inbound[0];
      const roundTripTotal = outF.price + inF.price;
      const isSea = comboRouteKey === 'ferry' || comboRouteKey === 'hatien';
      const legUnitLabel = isSea ? 'Giá vé / khách' : 'Giá / khách';

      const portNoticeHtml = r.portNote ? `
        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-950 flex flex-wrap items-center justify-between gap-2">
          <span>⚓ <strong>Tuyến bến cảng:</strong> ${r.portNote}</span>
          <span class="text-[11px] font-bold text-teal-700">Trẻ &lt; 6 tuổi miễn phí vé phà/tàu</span>
        </div>
      ` : '';

      const hatienVehicleHtml = comboRouteKey === 'hatien' ? `
        <div class="mt-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
          <div class="text-xs font-extrabold text-amber-950 mb-2">🛵 Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên ⇄ Phú Quốc (Tính theo xe khứ hồi):</div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            ${Object.keys(FERRY_VEHICLES).map(vk => {
              const v = FERRY_VEHICLES[vk];
              const active = comboFerryVehicle === vk;
              return `
                <button type="button" onclick="setComboFerryVehicle('${vk}')"
                  class="p-2.5 rounded-xl border-2 text-left text-xs transition ${active ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-amber-400'}">
                  <div class="font-extrabold text-slate-900">${v.label.split(' (')[0]}</div>
                  <div class="font-bold mt-0.5 ${v.price > 0 ? 'text-rose-600' : 'text-brand'}">${v.price === 0 ? '+0đ' : '+' + fmtVND(v.price) + ' / xe'}</div>
                </button>
              `;
            }).join('')}
          </div>
        </div>
      ` : '';

      box.innerHTML = `
        ${portNoticeHtml}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU ĐI' : '🛫 CHỌN CHUYẾN CHIỀU ĐI'} (NGÀY CHECK-IN)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.outbound.map((f, idx) => `
              <button type="button" onclick="selectComboFlight('out', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === comboOutIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === comboOutIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>

          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU VỀ' : '🛬 CHỌN CHUYẾN CHIỀU VỀ'} (NGÀY CHECK-OUT)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.inbound.map((f, idx) => `
              <button type="button" onclick="selectComboFlight('in', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === comboInIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === comboInIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>
        </div>
        ${hatienVehicleHtml}
        <div class="mt-3 bg-sky-900 text-white rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
          <span>Tổng vé khứ hồi đã chọn: <strong>${outF.code} (${fmtVND(outF.price)})</strong> + <strong>${inF.code} (${fmtVND(inF.price)})</strong></span>
          <strong class="text-sm text-amber-300">= ${fmtVND(roundTripTotal)} / khách</strong>
        </div>
      `;
    }

    function renderComboDetail() {
      document.getElementById('cd-breadcrumb').textContent = activeCombo.title;
      document.getElementById('cd-code').textContent = 'Mã Combo: ' + activeCombo.code;
      document.getElementById('cd-title').textContent = activeCombo.title;
      renderComboNightHotels();
      renderComboFlights();
      updateComboCalculation();
    }

    function updateComboPax(type, delta) {
      comboPax[type] = Math.max(0, comboPax[type] + delta);
      if (comboPax.adult === 0 && comboPax.child === 0) comboPax.adult = 1;
      document.getElementById('cd-pax-adult').textContent = comboPax.adult;
      document.getElementById('cd-pax-child').textContent = comboPax.child;
      document.getElementById('cd-pax-infant').textContent = comboPax.infant;
      updateComboCalculation();
    }

    function updateComboCalculation() {
      const nights = comboNightsConfig.length;
      const checkinStr = document.getElementById('cd-checkin-input').value || '2026-12-12';
      const dt = new Date(checkinStr + 'T00:00:00');
      const outDt = new Date(dt);
      outDt.setDate(dt.getDate() + nights);

      const fmtShort = d => String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0');
      const checkoutStr = fmtShort(outDt) + '/' + outDt.getFullYear() + ' (12:00)';
      document.getElementById('cd-checkout-display').textContent = checkoutStr;
      document.getElementById('cd-spec-dur').textContent = `${nights + 1} Ngày ${nights} Đêm`;

      let totalRoomCostPerAdult = 0;
      const summaryLines = comboNightsConfig.map((item, idx) => {
        const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
        totalRoomCostPerAdult += h.pricePerNight;
        return `<div class="flex justify-between gap-2 text-[11px]">
          <span class="text-slate-500">Đêm ${idx + 1} (${h.area}):</span>
          <span class="text-slate-900 text-right">${h.name}</span>
        </div>`;
      });

      const lastNightHotel = PARTNER_HOTELS.find(x => x.id === comboNightsConfig[nights - 1].hotelId) || PARTNER_HOTELS[0];
      document.getElementById('cd-main-img').src = lastNightHotel.img;
      document.getElementById('cd-img-caption').textContent = `${lastNightHotel.name} – ${lastNightHotel.location}`;

      const tierAdd = comboTierKey === 'view' ? 450000 : (comboTierKey === 'island' ? 1250000 : 0);
      const tierNames = { std: 'Gói Tiêu Chuẩn', view: 'Gói View Biển & Pháo Hoa', island: 'Gói Kèm Cano 3 Đảo & Hòn Thơm' };

      const flightAdd = getComboFlightTotal();
      const comboVehicleFee = comboRouteKey === 'hatien' ? (FERRY_VEHICLES[comboFerryVehicle]?.price || 0) : 0;
      let flightLabel = 'Tự túc vé (+0đ)';
      if (comboRouteKey !== 'none') {
        const r = FLIGHT_OPTIONS[comboRouteKey];
        const outF = r.outbound[comboOutIdx] || r.outbound[0];
        const inF = r.inbound[comboInIdx] || r.inbound[0];
        const vehText = comboVehicleFee > 0 ? ` + ${FERRY_VEHICLES[comboFerryVehicle].label.split(' (')[0]} (${fmtVND(comboVehicleFee)})` : '';
        flightLabel = `${outF.code} & ${inF.code} (${fmtVND(flightAdd)})${vehText}`;
      }

      let addonPerPax = 0;
      document.querySelectorAll('.cd-addon-chk:checked').forEach(chk => {
        addonPerPax += parseInt(chk.dataset.price, 10) || 0;
      });

      const baseComboPerAdult = totalRoomCostPerAdult + 490000 + tierAdd + flightAdd + addonPerPax;
      const childTransportFactor = (comboRouteKey === 'ferry' || comboRouteKey === 'hatien') ? 0.70 : 0.85;
      const childUnit = Math.round((totalRoomCostPerAdult + 490000) * 0.5) + Math.round(flightAdd * childTransportFactor) + addonPerPax;
      const infantUnit = (comboRouteKey === 'sgn' || comboRouteKey === 'han') ? 350000 : 0;
      const singleSurcharge = (comboPax.adult === 1 && comboPax.child === 0) ? (450000 * nights) : 0;

      const total = (comboPax.adult * baseComboPerAdult) + (comboPax.child * childUnit) + (comboPax.infant * infantUnit) + singleSurcharge + comboVehicleFee;

      document.getElementById('cd-sb-unit').textContent = fmtVND(baseComboPerAdult);
      document.getElementById('cd-sb-tier').textContent = tierNames[comboTierKey];
      document.getElementById('cd-sb-dates').textContent = `${fmtShort(dt)} → ${fmtShort(outDt)} (${nights} đêm)`;
      document.getElementById('cd-sb-nights-summary').innerHTML = summaryLines.join('');
      document.getElementById('cd-sb-flight').textContent = flightLabel;

      document.getElementById('cd-sb-adult-sub').textContent = `${fmtVND(baseComboPerAdult)} / khách`;
      document.getElementById('cd-sb-child-sub').textContent = `${fmtVND(childUnit)} / bé`;
      document.getElementById('cd-sb-infant-sub').textContent = infantUnit > 0 ? `${fmtVND(infantUnit)} (phí vé bay em bé)` : 'Miễn phí vé & phòng (0đ)';

      document.getElementById('cd-single-note').classList.toggle('hidden', singleSurcharge === 0);
      document.getElementById('cd-sb-total').textContent = fmtVND(total);

      // Kiểm tra ngày cao điểm lễ Tết, chuyến bay cần check giá thực tế, hoặc chở ô tô qua phà Hà Tiên
      const peakComboDates = ['2026-12-24', '2026-12-25', '2026-12-30', '2026-12-31', '2027-01-01', '2027-01-02'];
      const isPeakDate = peakComboDates.includes(checkinStr);
      let isComboFlightCheckFare = false;
      if (comboRouteKey !== 'none') {
        const r = FLIGHT_OPTIONS[comboRouteKey];
        const outF = r.outbound[comboOutIdx] || r.outbound[0];
        const inF = r.inbound[comboInIdx] || r.inbound[0];
        isComboFlightCheckFare = !!(outF.checkFare || inF.checkFare);
      }
      const isComboFerryCarCheck = comboRouteKey === 'hatien' && !!(FERRY_VEHICLES[comboFerryVehicle]?.requireCheck);

      const requireComboConsultOnly = isPeakDate || isComboFlightCheckFare || isComboFerryCarCheck;
      const dateBadge = document.getElementById('cd-date-status-badge');
      const consultNotice = document.getElementById('cd-consult-notice');
      const consultReason = document.getElementById('cd-consult-reason');
      const holdBtn = document.getElementById('cd-btn-hold');
      const consultBtn = document.getElementById('cd-btn-consult');

      if (requireComboConsultOnly) {
        dateBadge.className = 'text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300';
        dateBadge.textContent = '⚠️ Báo giá thực tế';
        consultNotice.classList.remove('hidden');
        consultReason.textContent = isPeakDate
          ? 'Giai đoạn Lễ Noel / Tết Dương Lịch quỹ phòng khách sạn & giá vé AirGate biến động liên tục, nhân viên cần kiểm tra trực tiếp trước khi chốt chỗ.'
          : (isComboFerryCarCheck
            ? 'Vé chở ô tô 4–7 chỗ qua Phà Thạnh Thới Hà Tiên ⇄ Phú Quốc cần kiểm tra sàn xe thực tế theo chuyến trước khi chốt giữ chỗ.'
            : 'Hạng vé Vietnam Airlines đang chọn có giá biến động theo giờ trên AirGate — nhân viên cần kiểm tra giá thực tế trước khi giữ chỗ.');
        holdBtn.classList.add('hidden');
        consultBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-brand-accent to-amber-600 text-white font-extrabold text-sm shadow-md shadow-amber-500/25 hover:brightness-95 transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Yêu cầu tư vấn &amp; Kiểm tra giá thực tế</span>';
      } else {
        dateBadge.className = 'text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200';
        dateBadge.textContent = '✓ Sẵn quỹ phòng giữ chỗ';
        consultNotice.classList.add('hidden');
        holdBtn.classList.remove('hidden');
        consultBtn.className = 'w-full py-2.5 px-4 rounded-xl border-2 border-brand bg-brand-light/60 text-brand font-extrabold text-xs sm:text-sm hover:bg-brand-light transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Nhận tư vấn báo giá</span>';
      }

      if (currentPageId === 'combo-detail') {
        document.getElementById('mob-bar-total').textContent = fmtVND(total);
        document.getElementById('mob-btn-hold').classList.toggle('hidden', requireComboConsultOnly);
        document.getElementById('mob-btn-consult').className = requireComboConsultOnly
          ? 'px-3.5 py-2.5 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow'
          : 'px-3 py-2.5 rounded-xl border-2 border-brand bg-brand-light text-brand font-extrabold text-xs';
        document.getElementById('mob-btn-consult').textContent = requireComboConsultOnly ? '💬 Kiểm tra giá thực tế' : '💬 Tư vấn';
      }
    }

    // ================= BOOKING & CONSULT MODAL =================
    function openBookingModal(type, mode = 'hold') {
      currentModalType = type;
      currentModalMode = mode;

      document.getElementById('modalFormStep').classList.remove('hidden');
      document.getElementById('modalSuccessStep').classList.add('hidden');

      const overlay = document.getElementById('bookingModalOverlay');
      const rows = document.getElementById('modalSummaryRows');
      const headerBar = document.getElementById('modalHeaderBar');
      const noticeBanner = document.getElementById('modalNoticeBanner');
      const submitBtn = document.getElementById('modalSubmitBtn');

      if (mode === 'consult') {
        headerBar.className = 'bg-slate-900 text-white px-5 py-4 flex items-center justify-between sticky top-0 z-10';
        document.getElementById('modalTitle').textContent = 'Yêu Cầu Tư Vấn & Kiểm Tra Giá Thực Tế';
        document.getElementById('modalSubtitle').textContent = 'Hệ thống tự động đính kèm toàn bộ cấu hình Tour/Combo bạn đã chọn';
        noticeBanner.className = 'p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed';
        noticeBanner.innerHTML = '💬 <strong>Tư vấn báo giá chính xác:</strong> Chuyên viên Rooty Trip sẽ kiểm tra giá vé thực tế trên AirGate / cảng tàu phà và quỹ phòng khách sạn theo đúng cấu hình bên dưới, sau đó gọi lại / nhắn Zalo báo giá chốt trong 15 phút.';
        submitBtn.className = 'py-2.5 px-3 rounded-xl bg-brand text-white font-extrabold text-xs shadow-md hover:bg-brand-dark transition';
        submitBtn.textContent = '💬 Gửi yêu cầu tư vấn ngay';
      } else {
        headerBar.className = 'bg-brand text-white px-5 py-4 flex items-center justify-between sticky top-0 z-10';
        document.getElementById('modalTitle').textContent = 'Đặt Giữ Chỗ Miễn Phí (Chưa Thanh Toán)';
        document.getElementById('modalSubtitle').textContent = 'Nhân viên kiểm tra giá vé & phòng thực tế trước khi liên hệ chốt đơn';
        noticeBanner.className = 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 leading-relaxed';
        noticeBanner.innerHTML = '✓ <strong>Chưa cần thanh toán ngay:</strong> Đơn giữ chỗ tạm thời hoàn toàn miễn phí. Nhân viên Rooty Trip sẽ kiểm tra quỹ phòng &amp; vé thực tế, liên hệ qua Zalo/SĐT để xác nhận giá cuối cùng và hướng dẫn thanh toán.';
        submitBtn.className = 'py-2.5 px-3 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow-md hover:bg-amber-600 transition';
        submitBtn.textContent = '✓ Xác nhận giữ chỗ miễn phí';
      }

      if (type === 'tour') {
        const nightsHtml = tourNightsConfig.map((item, idx) => {
          const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
          return `<div>• Đêm ${idx + 1} (${h.area}): <strong>${h.name}</strong></div>`;
        }).join('');
        rows.innerHTML = `
          <div class="flex justify-between gap-2"><span class="text-slate-500">Chương trình:</span><strong class="text-slate-900 text-right">${activeTour.title}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Ngày khởi hành:</span><strong class="text-brand">${document.getElementById('td-sb-date').textContent}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Vé bay / Tàu / Phà:</span><strong class="text-slate-900 text-right">${document.getElementById('td-sb-trans').textContent}</strong></div>
          <div class="pt-1.5 border-t border-slate-200"><span class="text-slate-500 block mb-1">Phân bổ lưu trú:</span>${nightsHtml}</div>
          <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="text-slate-500">Số lượng khách:</span><strong>${tourPax.adult} Người lớn · ${tourPax.child} Trẻ em · ${tourPax.infant} Em bé</strong></div>
          <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
            <span class="font-extrabold text-slate-900">Tổng dự kiến:</span>
            <strong class="text-lg font-extrabold text-rose-600">${document.getElementById('td-sb-total').textContent}</strong>
          </div>
        `;
      } else {
        const nightsHtml = comboNightsConfig.map((item, idx) => {
          const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
          return `<div>• Đêm ${idx + 1} (${h.area}): <strong>${h.name}</strong></div>`;
        }).join('');
        rows.innerHTML = `
          <div class="flex justify-between gap-2"><span class="text-slate-500">Gói Combo:</span><strong class="text-slate-900 text-right">${activeCombo.title} (${document.getElementById('cd-sb-tier').textContent})</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Lưu trú:</span><strong>${document.getElementById('cd-sb-dates').textContent}</strong></div>
          <div class="pt-1.5 border-t border-slate-200"><span class="text-slate-500 block mb-1">Phân bổ lưu trú:</span>${nightsHtml}</div>
          <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="text-slate-500">Vé bay / Tàu / Phà:</span><strong class="text-slate-900 text-right">${document.getElementById('cd-sb-flight').textContent}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Số lượng khách:</span><strong>${comboPax.adult} Người lớn · ${comboPax.child} Trẻ em · ${comboPax.infant} Em bé</strong></div>
          <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
            <span class="font-extrabold text-slate-900">Tổng dự kiến:</span>
            <strong class="text-lg font-extrabold text-rose-600">${document.getElementById('cd-sb-total').textContent}</strong>
          </div>
        `;
      }

      overlay.classList.remove('hidden');
      overlay.classList.add('flex');
    }

    function closeBookingModal() {
      const overlay = document.getElementById('bookingModalOverlay');
      overlay.classList.add('hidden');
      overlay.classList.remove('flex');
    }

    function submitBookingDemo() {
      const name = document.getElementById('modalCustName').value.trim();
      const phone = document.getElementById('modalCustPhone').value.trim();
      const note = document.getElementById('modalCustNote').value.trim();

      if (!name || !phone) {
        showToast('⚠️ Vui lòng nhập Họ tên và Số điện thoại / Zalo để nhân viên liên hệ!');
        return;
      }

      const isConsult = currentModalMode === 'consult';
      const refCode = isConsult ? 'RT-TV-2026' : 'RT-HOLD-2026';

      document.getElementById('successCodeBadge').textContent = `Mã tiếp nhận: ${refCode}`;
      document.getElementById('successHeading').textContent = isConsult
        ? 'Đã Gửi Yêu Cầu Tư Vấn Báo Giá Thực Tế!'
        : 'Đã Tiếp Nhận Giữ Chỗ Miễn Phí (Chưa Thanh Toán)!';
      document.getElementById('successMessage').textContent = isConsult
        ? 'Nhân viên tư vấn Rooty Trip đang kiểm tra giá vé AirGate / tàu phà & quỹ phòng khách sạn thực tế, sẽ liên hệ qua Zalo/SĐT trong 15 phút để báo giá chính xác nhất.'
        : 'Nhân viên tư vấn Rooty Trip đang kiểm tra quỹ phòng & vé thực tế, sẽ liên hệ qua Zalo/SĐT trong 15 phút để chốt giá và hướng dẫn thanh toán.';

      const summaryHtml = document.getElementById('modalSummaryRows').innerHTML;
      document.getElementById('successReceiptBox').innerHTML = `
        <div class="flex justify-between gap-2 pb-1.5 border-b border-slate-200">
          <span class="text-slate-500">Khách hàng:</span>
          <strong class="text-slate-900">${name} · ${phone}</strong>
        </div>
        ${note ? `<div class="pb-1.5 border-b border-slate-200 text-slate-600"><strong>Ghi chú:</strong> ${note}</div>` : ''}
        ${summaryHtml}
      `;

      document.getElementById('modalFormStep').classList.add('hidden');
      document.getElementById('modalSuccessStep').classList.remove('hidden');
    }

    function showLinkedPage() {
      const [page, itemKey, hotelId] = window.location.hash.slice(1).split('/');
      switch (page) {
        case 'tour-detail':
          openTourDetail(itemKey, false);
          break;
        case 'combo-detail':
          if (itemKey === 'hotel') openComboWithHotel(hotelId, false);
          else openComboDetail(itemKey, false);
          break;
        case 'combo-catalog':
          switchPage('combo-catalog', false);
          break;
        default:
          switchPage('tour-catalog', false);
      }
    }

    window.addEventListener('hashchange', showLinkedPage);

    // INIT ON LOAD
    window.addEventListener('DOMContentLoaded', () => {
      renderTourCatalog();
      renderComboCatalog();
      renderTourDetail();
      renderComboDetail();
      showLinkedPage();
    });
  