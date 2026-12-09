
    // DỮ LIỆU CHÍNH XÁC 12 TOUR THỰC TẾ CỦA ROOTY TRIP PHÚ QUỐC (8 NAM ĐẢO + 4 BẮC ĐẢO)
    var TOURS_DATA = [
      {
        id: 't1',
        title: 'Tour Cano 4 Đảo Nam Phú Quốc (G4/V4 – Tặng SUP & Flycam)',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '08:30 - 16:30',
        timeCategory: 'morning',
        badge: 'Best Seller Số 1',
        badgeAccent: true,
        originalPrice: 800000,
        price: 680000,
        image: 'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Cano cao tốc đời mới chinh phục 4 đảo',
          'Ăn trưa hải sản 8 món tươi ngon trên đảo',
          'Tặng chụp ảnh máy cơ & quay Flycam SUP'
        ],
        itinerary: '08:30 xe đón tận nơi → 09:30 lên cano tại Cảng An Thới → Check-in & chụp ảnh máy cơ + quay Flycam trên ván SUP tại Hòn Móng Tay, Hòn Mây Rút → 11:45 dùng bữa trưa hải sản 8 món → 13:30 lặn ngắm san hô tự nhiên tại Hòn Gầm Ghì → 14:45 thư giãn tại Hòn Thơm → 16:30 cập cảng, xe đưa về khách sạn.'
      },
      {
        id: 't2',
        title: 'Tour 4 Đảo Phú Quốc & Cáp Treo Hòn Thơm 1 Ngày',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '07:30 - 18:30',
        timeCategory: 'morning',
        badge: 'Trọn gói Hòn Thơm',
        badgeAccent: false,
        originalPrice: 1550000,
        price: 1450000,
        image: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Cano 3 đảo + Cáp treo 3 dây vượt biển',
          'Vui chơi công viên nước Aquatopia không giới hạn',
          'Buffet trưa 70 món tại nhà hàng Hòn Thơm'
        ],
        itinerary: '07:30 xe đón tận nơi → Cano tham quan Hòn Móng Tay, Hòn Gầm Ghì, Hòn Mây Rút & chụp Flycam SUP → 12:00 sang Hòn Thơm dùng Buffet trưa 70 món và vui chơi Aquatopia không giới hạn → 16:30 đi cáp treo 3 dây vượt biển ngắm hoàng hôn về Ga An Thới → 18:30 về khách sạn.'
      },
      {
        id: 't3',
        title: 'Tour 3 Đảo Phú Quốc – Khám Phá Đảo Đẹp Như Maldives',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '07:30 - 16:00',
        timeCategory: 'morning',
        badge: 'Giá tốt nhất',
        badgeAccent: false,
        originalPrice: 800000,
        price: 700000,
        image: 'https://images.unsplash.com/photo-1540202404-a2f29016b523?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Hòn Móng Tay – Hòn Gầm Ghì – Hòn Mây Rút',
          'Tặng bộ ảnh máy cơ & video Flycam SUP',
          'Bữa trưa hải sản 8 món & xe đưa đón tận nơi'
        ],
        itinerary: '07:30 xe đón tận nơi → 09:15 xuất bến cano khám phá Hòn Móng Tay & Hòn Mây Rút đẹp tựa Maldives → 11:45 dùng bữa trưa hải sản 8 món trên đảo → 13:30 lặn ngắm san hô tự nhiên tại Hòn Gầm Ghì → 16:00 cập cảng An Thới, xe đưa về khách sạn.'
      },
      {
        id: 't4',
        title: 'Tour Symphony of the Sea Phú Quốc – Trải Nghiệm Chiều Tối',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '14:00 - 22:30',
        timeCategory: 'afternoon',
        badge: 'Show & Pháo hoa',
        badgeAccent: true,
        originalPrice: null,
        price: 1310000,
        image: 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Vé xem đại tiệc Show Symphony of the Sea',
          'Check-in Bãi Khem & Cầu Hôn Sunset Town',
          'Ngắm pháo hoa nghệ thuật & dạo chợ đêm VuiFest'
        ],
        itinerary: '14:00 xe đón khách → Tham quan Bãi Khem cát trắng mịn → 16:30 sang Thị trấn Hoàng Hôn (Sunset Town) check-in Cầu Hôn → Dạo chợ đêm VUI-Fest Bazaar → 19:45 thưởng thức show thể thao mạo hiểm kết hợp pháo hoa Symphony of the Sea → 22:30 về khách sạn.'
      },
      {
        id: 't5',
        title: 'Tour Kiss Of The Sea Phú Quốc – Cầu Hôn & Sunset Town',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '14:30 - 22:30',
        timeCategory: 'afternoon',
        badge: 'Hot Chiều Tối',
        badgeAccent: true,
        originalPrice: 1425000,
        price: 1375000,
        image: 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Vé show Kiss of the Sea & Cầu Hôn',
          'Ăn tối nhà hàng địa phương ven biển',
          'Chiêm ngưỡng pháo hoa nghệ thuật hằng đêm'
        ],
        itinerary: '14:30 đón khách → Khám phá kiến trúc Địa Trung Hải tại Sunset Town & ngắm hoàng hôn trên Cầu Hôn → 18:30 dùng bữa tối tại nhà hàng địa phương ven biển → 21:00 xem show đa phương tiện Kiss of the Sea & pháo hoa nghệ thuật → 22:30 xe đưa về khách sạn.'
      },
      {
        id: 't6',
        title: 'Tour Cáp Treo Hòn Thơm 2 Chiều & Buffet 70 Món',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '08:00 - 17:00',
        timeCategory: 'morning',
        badge: 'Gia đình yêu thích',
        badgeAccent: false,
        originalPrice: 1420000,
        price: 1320000,
        image: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Cáp treo vượt biển 2 chiều + vé Cầu Hôn',
          'Vui chơi Aquatopia & công viên Exotica',
          'Buffet trưa 70 món trên đảo Hòn Thơm'
        ],
        itinerary: '08:00 xe đón khách → 09:15 trải nghiệm cáp treo vượt biển 2 chiều sang Hòn Thơm → Vui chơi Công viên nước Aquatopia & tàu lượn gỗ Mộc Xà Thịnh Nộ → 12:00 dùng Buffet trưa 70 món → 15:30 về lại Ga An Thới check-in Cầu Hôn → 17:00 về khách sạn.'
      },
      {
        id: 't7',
        title: 'Tour Nam Đảo Phú Quốc 1 Ngày – Tham Quan 6 Điểm Nổi Tiếng',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '09:30 - 19:30',
        timeCategory: 'morning',
        badge: 'Check-in 6 điểm',
        badgeAccent: false,
        originalPrice: 1020000,
        price: 970000,
        image: 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Thị trấn Hoàng Hôn & Cầu Hôn (Kiss Bridge)',
          'Chùa Hộ Quốc – Nhà tù Phú Quốc – Bãi Sao',
          'Tham quan Nhà thùng nước mắm truyền thống'
        ],
        itinerary: '09:30 xe đón tận nơi → Tham quan Nhà thùng nước mắm truyền thống & cơ sở ngọc trai → Viếng Chùa Hộ Quốc → 12:00 ăn trưa & tắm biển Bãi Sao → 14:30 tham quan Di tích Nhà tù Phú Quốc → 16:30 ngắm hoàng hôn tại Sunset Town & Cầu Hôn → 19:30 về khách sạn.'
      },
      {
        id: 't8',
        title: 'Tour Tàu Gỗ Phú Quốc Khám Phá Biển & Câu Cá Nam Đảo',
        regionKey: 'nam-dao',
        regionLabel: 'Nam Đảo',
        timeText: '08:30 - 15:00',
        timeCategory: 'morning',
        badge: 'Trải nghiệm ngư dân',
        badgeAccent: false,
        originalPrice: null,
        price: 700000,
        image: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Hải trình Bãi Khem – Giếng Tiên – Mũi Ông Đội',
          'Trải nghiệm câu cá biển & lặn ngắm san hô',
          'Ăn trưa hải sản trên tàu + chụp ảnh máy cơ'
        ],
        itinerary: '08:30 xe đón khách → Khởi hành tàu gỗ 2 tầng rộng rãi qua Bãi Khem – Giếng Tiên – Mũi Ông Đội → 10:00 trải nghiệm câu cá biển & lặn ngắm san hô tự nhiên → 12:00 dùng bữa trưa hải sản tươi trên tàu & chụp ảnh máy cơ miễn phí → 15:00 về lại khách sạn.'
      },
      {
        id: 't9',
        title: 'Tour Rạch Vẹm – Mũi Hàm Rồng Vương Quốc Sao Biển Bắc Đảo',
        regionKey: 'bac-dao',
        regionLabel: 'Bắc Đảo',
        timeText: '08:40 - 18:30',
        timeCategory: 'morning',
        badge: 'Check-in Sao Biển',
        badgeAccent: false,
        originalPrice: 1000000,
        price: 950000,
        image: 'https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Cano sang Mũi Hàm Rồng săn sao biển',
          'Ăn trưa nhà bè hải sản Rạch Vẹm tươi sống',
          'Tham quan Vườn tiêu, Gành Dầu & Grand World'
        ],
        itinerary: '08:40 xe đón khách → Tham quan vườn tiêu Phú Quốc → 10:30 đi cano sang Mũi Hàm Rồng check-in sao biển tự nhiên và chèo Kayak → 12:00 dùng bữa trưa hải sản tại nhà bè Rạch Vẹm → 14:30 tham quan Mũi Gành Dầu & Grand World → 18:30 về lại khách sạn.'
      },
      {
        id: 't10',
        title: 'Tour VinWonders Phú Quốc 1 Ngày Trọn Gói',
        regionKey: 'bac-dao',
        regionLabel: 'Bắc Đảo',
        timeText: '08:00 - 18:45',
        timeCategory: 'morning',
        badge: 'Công viên chủ đề',
        badgeAccent: false,
        originalPrice: 1800000,
        price: 1760000,
        image: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Vé vào cửa VinWonders + 1 bữa trưa trong tour',
          'Khám phá Thủy cung Cung điện Hải Vương',
          'Xem Show nàng tiên cá & công viên nước'
        ],
        itinerary: '08:00 xe đón tại khách sạn → 09:00 vào cổng VinWonders vui chơi 6 phân khu chủ đề → 12:00 dùng bữa trưa trong công viên → 13:30 khám phá Thủy cung Cung điện Hải Vương, xem Show nàng tiên cá & vui chơi công viên nước → 18:45 xe đưa về khách sạn.'
      },
      {
        id: 't11',
        title: 'Tour Safari – VinWonders Phú Quốc 1 Ngày',
        regionKey: 'bac-dao',
        regionLabel: 'Bắc Đảo',
        timeText: '08:00 - 18:45',
        timeCategory: 'morning',
        badge: 'Combo 2 công viên',
        badgeAccent: true,
        originalPrice: 2200000,
        price: 2150000,
        image: 'https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Trọn gói vé Vinpearl Safari & VinWonders',
          'Bữa trưa Buffet tại nhà hàng VinWonders',
          'Xe đưa đón tận nơi & HDV đồng hành suốt tuyến'
        ],
        itinerary: '08:00 xe đón tận nơi → 09:00 khám phá vườn thú bán hoang dã Vinpearl Safari (trải nghiệm xe bus nhốt người thả thú) → 12:00 dùng bữa trưa Buffet tại VinWonders → 13:30 vui chơi thỏa thích tại VinWonders & Thủy cung Hải Vương → 18:45 xe đưa về khách sạn.'
      },
      {
        id: 't12',
        title: 'Tour Grand World Phú Quốc – Thành Phố Không Ngủ',
        regionKey: 'bac-dao',
        regionLabel: 'Bắc Đảo',
        timeText: '15:00 - 22:00',
        timeCategory: 'afternoon',
        badge: 'Tinh Hoa Việt Nam',
        badgeAccent: false,
        originalPrice: 950000,
        price: 890000,
        image: 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=800&q=85',
        highlights: [
          'Xe đưa đón tận khách sạn + HDV nhiệt tình',
          'Check-in kênh đào Venice & Bảo tàng Gấu Teddy',
          'Xem show Tinh Hoa Việt Nam & Nhạc nước'
        ],
        itinerary: '15:00 xe đón khách → Check-in Huyền thoại Tre, kênh đào Venice & tham quan Bảo tàng Gấu Teddy → 18:30 ăn tối hải sản → 20:15 xem show thực cảnh Tinh Hoa Việt Nam & đại nhạc nước Sắc màu Venice → 22:00 xe đưa về khách sạn.'
      }
    ];

    // DỮ LIỆU KHỐI TOUR NỔI BẬT & TOUR CHẠY NHẤT TUẦN
    var SPOTLIGHT_CONFIG = {
      featured: [
        {
          tourId: 't1',
          rankBadge: '🔥 Nổi Bật #1 · Tặng SUP & Flycam',
          isGreen: false
        },
        {
          tourId: 't2',
          rankBadge: '🔥 Nổi Bật #2 · Trọn gói Hòn Thơm',
          isGreen: false
        },
        {
          tourId: 't4',
          rankBadge: '🔥 Nổi Bật #3 · Show & Pháo hoa',
          isGreen: false
        }
      ],
      bestseller: [
        {
          tourId: 't3',
          rankBadge: '⚡ Chốt đơn liên tục · 142 khách tuần qua',
          isGreen: true
        },
        {
          tourId: 't9',
          rankBadge: '⚡ Top Bắc Đảo · 98 khách tuần qua',
          isGreen: true
        },
        {
          tourId: 't11',
          rankBadge: '⚡ Combo Gia Đình · 86 khách tuần qua',
          isGreen: true
        }
      ]
    };

    var REGION_FILTERS = [
      { key: 'all', label: 'Tất cả' },
      { key: 'nam-dao', label: '🏝️ Nam Đảo' },
      { key: 'bac-dao', label: '⭐ Bắc Đảo' }
    ];

    var TIMESLOT_OPTIONS = {
      'all': { icon: '🕒', label: 'Tất cả khung giờ' },
      'morning': { icon: '☀️', label: 'Buổi sáng – Cả ngày (07:30 - 17:30)' },
      'afternoon': { icon: '🌇', label: 'Chiều – Tối & Ngắm pháo hoa (14:00 - 22:30)' }
    };

    var currentSpotlightTab = 'featured';
    var currentRegion = 'all';
    var currentTimeFilter = 'all';
    var selectedModalTour = TOURS_DATA[0];

    function formatVND(amount) {
      return Math.round(amount).toLocaleString('vi-VN') + 'đ';
    }

    function calcDiscountPercent(originalPrice, price) {
      if (!originalPrice || originalPrice <= price) return 0;
      return Math.round(((originalPrice - price) / originalPrice) * 100);
    }

    function normalizeVietnamese(str) {
      return String(str || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd');
    }

    function findTourById(id) {
      for (var i = 0; i < TOURS_DATA.length; i++) {
        if (TOURS_DATA[i].id === id) return TOURS_DATA[i];
      }
      return TOURS_DATA[0];
    }

    // 0. RENDER KHỐI TOUR NỔI BẬT & TOUR CHẠY NHẤT TUẦN
    function switchSpotlightTab(tabKey) {
      currentSpotlightTab = tabKey;
      var btnFeat = document.getElementById('sp-tab-featured');
      var btnBest = document.getElementById('sp-tab-bestseller');
      if (btnFeat) btnFeat.classList.toggle('active', tabKey === 'featured');
      if (btnBest) btnBest.classList.toggle('active', tabKey === 'bestseller');
      renderSpotlightGrid();
    }

    function renderSpotlightGrid() {
      var grid = document.getElementById('spotlight-grid');
      if (!grid) return;

      var items = SPOTLIGHT_CONFIG[currentSpotlightTab] || SPOTLIGHT_CONFIG.featured;
      var html = '';

      for (var i = 0; i < items.length; i++) {
        var entry = items[i];
        var t = findTourById(entry.tourId);
        var pct = calcDiscountPercent(t.originalPrice, t.price);

        var priceHtml = '';
        if (pct > 0) {
          priceHtml =
            '<div class="price-old-row">' +
              '<span class="price-old">' + formatVND(t.originalPrice) + '</span>' +
              '<span class="discount-tag">-' + pct + '%</span>' +
            '</div>' +
            '<span class="price-sale">' + formatVND(t.price) + '</span>';
        } else {
          priceHtml = '<span class="price-sale">' + formatVND(t.price) + '</span>';
        }

        var rankClass = entry.isGreen ? 'spotlight-rank-pill green' : 'spotlight-rank-pill';

        html +=
          '<article class="spotlight-card">' +
            '<div>' +
              '<div class="spotlight-media" onclick="openBookingModal(\'' + t.id + '\')">' +
                '<img src="' + t.image + '" alt="' + t.title + '" onerror="this.src=\'https://placehold.co/800x450/21463D/FCD9BD?text=Rooty+Trip+Phu+Quoc\'" />' +
                '<span class="' + rankClass + '">' + entry.rankBadge + '</span>' +
                '<div class="spotlight-bottom-pill">' +
                  '<span>📍 ' + t.regionLabel + '</span>' +
                  '<span style="opacity:0.5;">•</span>' +
                  '<span>🕒 ' + t.timeText + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="spotlight-body">' +
                (t.id === 't1' ? '<a href="/chi-tiet-tour/" style="display:block;color:inherit;text-decoration:none"><h3 class="spotlight-card-title">' + t.title + '</h3></a>' : '<h3 class="spotlight-card-title" onclick="openBookingModal(\'' + t.id + '\')">' + t.title + '</h3>') +
                '<ul class="spotlight-highlights">' +
                  '<li><span class="check-mark">✓</span><span>' + t.highlights[0] + '</span></li>' +
                  '<li><span class="check-mark">✓</span><span>' + t.highlights[1] + '</span></li>' +
                '</ul>' +
              '</div>' +
            '</div>' +
            '<div class="spotlight-footer">' +
              '<div>' +
                '<span class="price-label">Giá trọn gói/khách</span>' +
                priceHtml +
              '</div>' +
              '<button type="button" class="btn-book" onclick="openBookingModal(\'' + t.id + '\')">Đặt tour ngay</button>' +
            '</div>' +
          '</article>';
      }

      grid.innerHTML = html;
    }

    // 1. RENDER ĐÚNG 3 NÚT PILL LỌC KHU VỰC CÓ SỐ LƯỢNG TỰ ĐỘNG TÍNH
    function renderRegionPills() {
      var container = document.getElementById('region-pills-container');
      if (!container) return;

      var html = '';
      for (var i = 0; i < REGION_FILTERS.length; i++) {
        var item = REGION_FILTERS[i];
        var count = item.key === 'all'
          ? TOURS_DATA.length
          : TOURS_DATA.filter(function(t) { return t.regionKey === item.key; }).length;
        var activeClass = currentRegion === item.key ? ' active' : '';
        html += '<button type="button" class="pill-btn' + activeClass + '" onclick="selectRegion(\'' + item.key + '\')">' +
                  item.label + ' (' + count + ')' +
                '</button>';
      }
      container.innerHTML = html;
    }

    function selectRegion(regionKey) {
      currentRegion = regionKey;
      renderRegionPills();
      handleFilterChange();
    }

    // 2. XỬ LÝ CUSTOM DROPDOWN KHUNG GIỜ
    function toggleTimeslotDropdown(e) {
      if (e) e.stopPropagation();
      var wrap = document.getElementById('custom-timeslot-dropdown');
      var trigger = document.getElementById('timeslot-trigger');
      if (!wrap) return;
      var isOpen = wrap.classList.toggle('open');
      if (trigger) trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    function closeTimeslotDropdown() {
      var wrap = document.getElementById('custom-timeslot-dropdown');
      var trigger = document.getElementById('timeslot-trigger');
      if (wrap) wrap.classList.remove('open');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    }

    function selectTimeslot(timeKey) {
      currentTimeFilter = timeKey;
      var info = TIMESLOT_OPTIONS[timeKey] || TIMESLOT_OPTIONS['all'];

      var iconEl = document.getElementById('timeslot-trigger-icon');
      var textEl = document.getElementById('timeslot-trigger-text');
      if (iconEl) iconEl.textContent = info.icon;
      if (textEl) textEl.textContent = info.label;

      var keys = ['all', 'morning', 'afternoon'];
      for (var i = 0; i < keys.length; i++) {
        var optBtn = document.getElementById('ts-opt-' + keys[i]);
        if (optBtn) {
          optBtn.classList.toggle('selected', keys[i] === timeKey);
        }
      }

      closeTimeslotDropdown();
      handleFilterChange();
    }

    document.addEventListener('click', function(e) {
      var wrap = document.getElementById('custom-timeslot-dropdown');
      if (wrap && !wrap.contains(e.target)) {
        closeTimeslotDropdown();
      }
    });

    // 3. LỌC VÀ HIỂN THỊ LƯỚI 3 CỘT 12 TOUR
    function applyBannerFilters(region) {
      currentRegion = region;
      document.getElementById('tour-search-input').value = document.getElementById('banner-keyword').value;
      renderRegionPills();
      selectTimeslot(document.getElementById('banner-time').value);
    }

    function submitBannerSearch(event) {
      event.preventDefault();
      applyBannerFilters(document.getElementById('banner-region').value);
      document.getElementById('tour-filters').scrollIntoView();
    }

    function handleFilterChange() {
      var searchInput = document.getElementById('tour-search-input');
      document.getElementById('banner-keyword').value = searchInput.value;
      document.getElementById('banner-region').value = currentRegion;
      document.getElementById('banner-time').value = currentTimeFilter;
      document.querySelectorAll('[data-banner-region]').forEach(function(tab) {
        tab.setAttribute('aria-pressed', String(tab.dataset.bannerRegion === currentRegion));
      });
      var keyword = normalizeVietnamese(searchInput ? searchInput.value.trim() : '');
      var timeFilter = currentTimeFilter || 'all';

      var filtered = TOURS_DATA.filter(function(tour) {
        var matchRegion = currentRegion === 'all' || tour.regionKey === currentRegion;
        var matchTime = timeFilter === 'all' || tour.timeCategory === timeFilter;
        var matchSearch = true;
        if (keyword) {
          var haystack = normalizeVietnamese(
            tour.title + ' ' + tour.regionLabel + ' ' + tour.highlights.join(' ')
          );
          matchSearch = haystack.indexOf(keyword) !== -1;
        }
        return matchRegion && matchTime && matchSearch;
      });

      renderToursGrid(filtered);
    }

    function renderToursGrid(tours) {
      var grid = document.getElementById('tours-grid');
      var empty = document.getElementById('empty-state');
      var countEl = document.getElementById('visible-tour-count');

      if (countEl) countEl.textContent = tours.length;
      if (!grid) return;

      if (tours.length === 0) {
        grid.innerHTML = '';
        grid.style.display = 'none';
        if (empty) empty.classList.add('show');
        return;
      }

      grid.style.display = 'grid';
      if (empty) empty.classList.remove('show');

      var cardsHtml = '';
      for (var i = 0; i < tours.length; i++) {
        var t = tours[i];

        var highlightsHtml = '';
        for (var j = 0; j < t.highlights.length; j++) {
          highlightsHtml += '<li><span class="check-mark">✓</span><span>' + t.highlights[j] + '</span></li>';
        }

        var pct = calcDiscountPercent(t.originalPrice, t.price);
        var priceHtml = '';
        if (pct > 0) {
          priceHtml =
            '<div class="price-old-row">' +
              '<span class="price-old">' + formatVND(t.originalPrice) + '</span>' +
              '<span class="discount-tag">-' + pct + '%</span>' +
            '</div>' +
            '<span class="price-sale">' + formatVND(t.price) + '</span>';
        } else {
          priceHtml = '<span class="price-sale">' + formatVND(t.price) + '</span>';
        }

        var badgeClass = t.badgeAccent ? 'card-badge accent' : 'card-badge';

        cardsHtml +=
          '<article class="tour-card">' +
            '<div>' +
              '<div class="card-media" onclick="openBookingModal(\'' + t.id + '\')">' +
                '<img src="' + t.image + '" alt="' + t.title + '" onerror="this.src=\'https://placehold.co/800x500/21463D/FCD9BD?text=Rooty+Trip+Phu+Quoc\'" />' +
                '<span class="' + badgeClass + '">' + t.badge + '</span>' +
                '<div class="card-meta-pill">' +
                  '<span>📍 ' + t.regionLabel + '</span>' +
                  '<span style="opacity:0.5;">•</span>' +
                  '<span>🕒 ' + t.timeText + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="card-body">' +
                (t.id === 't1' ? '<a href="/chi-tiet-tour/" style="display:block;color:inherit;text-decoration:none"><h3 class="card-title">' + t.title + '</h3></a>' : '<h3 class="card-title" onclick="openBookingModal(\'' + t.id + '\')">' + t.title + '</h3>') +
                '<ul class="card-highlights">' + highlightsHtml + '</ul>' +
              '</div>' +
            '</div>' +
            '<div class="card-footer">' +
              '<div>' +
                '<span class="price-label">Giá trọn gói/khách</span>' +
                priceHtml +
              '</div>' +
              '<button type="button" class="btn-book" onclick="openBookingModal(\'' + t.id + '\')">Đặt tour ngay</button>' +
            '</div>' +
          '</article>';
      }

      grid.innerHTML = cardsHtml;
    }

    function resetFilters() {
      var searchInput = document.getElementById('tour-search-input');
      if (searchInput) searchInput.value = '';
      selectTimeslot('all');
      selectRegion('all');
      showToast('Đã hiển thị đầy đủ 12 chương trình Tour Phú Quốc trong ngày!');
    }

    // 4. MODAL XEM NHANH LỊCH TRÌNH & FORM ĐẶT GIỮ CHỖ NHANH
    function openBookingModal(tourId) {
      var found = findTourById(tourId);
      selectedModalTour = found;

      var imgEl = document.getElementById('m-img');
      imgEl.src = found.image;

      document.getElementById('m-badge').textContent = found.badge;
      document.getElementById('m-region').textContent = '📍 ' + found.regionLabel;
      document.getElementById('m-time').textContent = '🕒 ' + found.timeText;
      document.getElementById('m-title').textContent = found.title;
      document.getElementById('m-itinerary').textContent = found.itinerary;

      var hlHtml = '';
      for (var j = 0; j < found.highlights.length; j++) {
        hlHtml += '<li><span class="check-mark">✓</span><span>' + found.highlights[j] + '</span></li>';
      }
      document.getElementById('m-highlights').innerHTML = hlHtml;

      updateModalEstimatedTotal();

      var modal = document.getElementById('booking-modal');
      modal.classList.add('open');
    }

    function closeBookingModal() {
      var modal = document.getElementById('booking-modal');
      modal.classList.remove('open');
    }

    function updateModalEstimatedTotal() {
      var adults = parseInt(document.getElementById('m-adults').value, 10) || 2;
      var children = parseInt(document.getElementById('m-children').value, 10) || 0;
      var childUnit = Math.round(selectedModalTour.price * 0.5);
      var totalSale = (adults * selectedModalTour.price) + (children * childUnit);

      var pct = calcDiscountPercent(selectedModalTour.originalPrice, selectedModalTour.price);
      var oldRow = document.getElementById('m-old-row');
      if (pct > 0) {
        var childOld = Math.round(selectedModalTour.originalPrice * 0.5);
        var totalOld = (adults * selectedModalTour.originalPrice) + (children * childOld);
        oldRow.style.display = 'flex';
        document.getElementById('m-old-price').textContent = formatVND(totalOld);
        document.getElementById('m-disc-badge').textContent = '-' + pct + '%';
      } else {
        oldRow.style.display = 'none';
      }

      var guestText = adults + ' người lớn' + (children > 0 ? ', ' + children + ' trẻ em' : '');
      document.getElementById('m-guest-label').textContent = guestText;
      document.getElementById('m-total-price').textContent = formatVND(totalSale);
      document.getElementById('m-unit-note').textContent = '(' + formatVND(selectedModalTour.price) + '/NL)';
    }

    function submitQuickBooking(e) {
      e.preventDefault();
      var name = document.getElementById('m-name').value.trim();
      var dateVal = document.getElementById('m-date').value;
      var adults = document.getElementById('m-adults').value;
      var children = document.getElementById('m-children').value;
      var phone = document.getElementById('m-phone').value.trim();
      var paxSummary = adults + ' NL' + (parseInt(children, 10) > 0 ? ', ' + children + ' TE' : '');
      closeBookingModal();
      showToast('Đã nhận đặt giữ chỗ cho ' + name + ' — "' + selectedModalTour.title + '" (' + paxSummary + ', ngày ' + dateVal + ') · Zalo: ' + phone);
    }

    var toastTimer = null;
    function showToast(msg) {
      var toast = document.getElementById('toast');
      var text = document.getElementById('toast-text');
      if (!toast || !text) return;
      text.textContent = msg;
      toast.classList.add('show');
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(function() {
        toast.classList.remove('show');
      }, 4500);
    }

    // 5. KHỞI TẠO TRANG KHI DOM SẴN SÀNG
    function initCatalogPage() {
      var dateInput = document.getElementById('m-date');
      if (dateInput && !dateInput.value) {
        var tomorrow = new Date(Date.now() + 86400000);
        var yyyy = tomorrow.getFullYear();
        var mm = String(tomorrow.getMonth() + 1).padStart(2, '0');
        var dd = String(tomorrow.getDate()).padStart(2, '0');
        var iso = yyyy + '-' + mm + '-' + dd;
        dateInput.min = iso;
        dateInput.value = iso;
      }
      renderSpotlightGrid();
      renderRegionPills();
      renderToursGrid(TOURS_DATA);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initCatalogPage);
    } else {
      initCatalogPage();
    }
  