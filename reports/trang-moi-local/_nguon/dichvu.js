
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Be Vietnam Pro"', 'sans-serif'],
            display: ['"Be Vietnam Pro"', 'sans-serif'],
          },
          colors: {
            brand: {
              green: '#1e6b5d',
              greenDark: '#165247',
              greenLight: '#e8f3f1',
              forest: '#32685B',
              orange: '#E16516',
              orangeHover: '#e65c00',
              orangeLight: '#fff3eb',
              cream: '#fcfbf9',
            }
          }
        }
      }
    }
  
;

    const DEFAULT_MEDIA = {
      heroMain: 'https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1400&q=85',
      hotelsCard: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1100&q=85',
      flightsCard: 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1100&q=85',
      vehiclesCard: 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1100&q=85'
    };

    let state = {
      currentView: 'overview', // 'overview' | 'hotels' | 'flights' | 'vehicles'
      mediaAssets: { ...DEFAULT_MEDIA },
      overviewSearchTab: 'hotels',
      hotelFilters: {
        area: 'ALL',
        starType: 'ALL',
        maxPriceVND: 10000000,
        amenity: 'ALL'
      },
      flightSearch: {
        tripType: 'roundtrip',
        origin: 'SGN',
        departDate: '2026-12-20',
        returnDate: '2026-12-23',
        passengers: 2,
        airlineFilter: 'ALL',
        timeFilter: 'ALL'
      },
      vehicleTab: 'airport',
      calcState: {
        category: 'airport',
        routeId: 'ap_dd',
        seatType: '7',
        days: 1
      }
    };

    function formatPrice(amountVND) {
      return window.RootyLocale.money(amountVND, window.RootyLocale.currency, '₫');
    }

    function changeCurrency(code) {
      window.RootyLocale.setCurrency(code);
    }

    function syncCurrency() {
      const code = window.RootyLocale.currency;
      document.getElementById('currencySelector').value = code;
      document.getElementById('currentCurrencyLabel').textContent = window.RootyLocale.label(code);
    }

    window.addEventListener('rooty:locale', () => {
      syncCurrency();
      renderApp();
    });

    // 2. REALISTIC PHU QUOC DATA REPOSITORY
    const HOTELS_DATA = [
      {
        id: 'ht1',
        name: 'Premier Village Phu Quoc Resort',
        area: 'An Thới / Địa Trung Hải',
        starType: 'Villa Hồ bơi',
        stars: 5,
        rating: 9.6,
        reviews: 428,
        roomType: 'Villa Hướng Vườn Hồ Bơi Riêng (3 Phòng Ngủ)',
        priceVND: 6850000,
        originalPriceVND: 8900000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet 6 khách', 'Đưa đón sân bay 2 chiều', 'Xe điện nội khu 24/7'],
        image: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
        badge: 'Bán chạy nhất Nam Đảo'
      },
      {
        id: 'ht2',
        name: 'InterContinental Phu Quoc Long Beach Resort',
        area: 'Bãi Trường',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.5,
        reviews: 612,
        roomType: 'Classic Ocean View King Room',
        priceVND: 4450000,
        originalPriceVND: 5600000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng quốc tế', 'Miễn phí đón tiễn sân bay', 'Tặng voucher Sky Bar INK 360'],
        image: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80',
        badge: 'Đẳng cấp 5* Bãi Trường'
      },
      {
        id: 'ht3',
        name: 'La Festa Phu Quoc, Curio Collection by Hilton',
        area: 'An Thới / Địa Trung Hải',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.4,
        reviews: 315,
        roomType: 'King Capri Terrace Ocean View (View Cầu Hôn)',
        priceVND: 4890000,
        originalPriceVND: 6200000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng'],
        inclusions: ['Ăn sáng Buffet', 'Tặng vé Cầu Hôn & Show Kiss of the Sea', 'View pháo hoa hằng đêm'],
        image: 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=900&q=80',
        badge: 'View Cầu Hôn & Pháo Hoa'
      },
      {
        id: 'ht4',
        name: 'Seashells Phu Quoc Hotel & Spa',
        area: 'Dương Đông',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.1,
        reviews: 840,
        roomType: 'Classic City & Ocean View (Ngay Chợ Đêm)',
        priceVND: 2150000,
        originalPriceVND: 2850000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay theo lịch', 'Cách Chợ Đêm 2 phút đi bộ'],
        image: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80',
        badge: 'Trung tâm Dương Đông'
      },
      {
        id: 'ht5',
        name: 'Sol by Meliá Phu Quoc',
        area: 'Bãi Trường',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.2,
        reviews: 530,
        roomType: 'Standard Garden View With Balcony',
        priceVND: 2350000,
        originalPriceVND: 3100000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay miễn phí', 'Xe đạp & chèo Kayak miễn phí'],
        image: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=80',
        badge: 'Giá tốt nhất phân khúc 5*'
      },
      {
        id: 'ht6',
        name: 'Vinpearl Resort & Spa Phu Quoc',
        area: 'Bắc Đảo / Vinpearl',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.3,
        reviews: 920,
        roomType: 'Deluxe Garden View (Gần Grand World & Safari)',
        priceVND: 2790000,
        originalPriceVND: 3650000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay + Xe bus Grand World', 'Ưu đãi vé VinWonders & Safari'],
        image: 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=900&q=80',
        badge: 'Lựa chọn số 1 Gia đình'
      },
      {
        id: 'ht7',
        name: 'Venice Hotel Phu Quoc - Sunset Town',
        area: 'An Thới / Địa Trung Hải',
        starType: 'Khách sạn trung tâm',
        stars: 4,
        rating: 9.0,
        reviews: 275,
        roomType: 'Deluxe Sea View Balcony',
        priceVND: 1150000,
        originalPriceVND: 1550000,
        amenities: ['Bãi biển riêng'],
        inclusions: ['Ăn sáng tại nhà hàng ven biển', 'Tặng vé tham quan Cầu Hôn', 'Hỗ trợ thuê xe máy tại sảnh'],
        image: 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=900&q=80',
        badge: 'Boutique Địa Trung Hải'
      },
      {
        id: 'ht8',
        name: 'Sunset Beach Resort & Spa',
        area: 'Dương Đông',
        starType: '4 Sao',
        stars: 4,
        rating: 9.1,
        reviews: 690,
        roomType: 'Deluxe Ocean View (Sát Sunset Sanato & Beach Bar)',
        priceVND: 1590000,
        originalPriceVND: 2100000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng'],
        inclusions: ['Ăn sáng Buffet', '2 hồ bơi trong nhà & ngoài trời', 'Ngắm hoàng hôn trực diện biển'],
        image: 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=900&q=80',
        badge: 'Ngắm hoàng hôn đẹp nhất'
      }
    ];

    const AIRPORTS = {
      SGN: 'TP. Hồ Chí Minh (SGN)',
      HAN: 'Hà Nội (HAN)',
      DAD: 'Đà Nẵng (DAD)',
      HPH: 'Hải Phòng (HPH)',
      VCA: 'Cần Thơ (VCA)',
      ICN: 'Seoul - Incheon (ICN)'
    };

    const FLIGHTS_DATA = [
      {
        id: 'fl1',
        airline: 'Vietnam Airlines',
        code: 'VN 1823',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'SGN',
        departTime: '08:15',
        arriveTime: '09:20',
        period: 'morning',
        duration: '1g 05p',
        aircraft: 'Airbus A321',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 1490000,
        seatsLeft: 5
      },
      {
        id: 'fl2',
        airline: 'Vietjet Air',
        code: 'VJ 325',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'SGN',
        departTime: '10:40',
        arriveTime: '11:40',
        period: 'morning',
        duration: '1g 00p',
        aircraft: 'Airbus A321neo',
        baggage: '7kg xách tay (Hỗ trợ mua thêm ký gửi)',
        baseFareVND: 980000,
        seatsLeft: 8
      },
      {
        id: 'fl4',
        airline: 'Vietnam Airlines',
        code: 'VN 1235',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'HAN',
        departTime: '07:30',
        arriveTime: '09:40',
        period: 'morning',
        duration: '2g 10p',
        aircraft: 'Boeing 787-9 Dreamliner',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 2290000,
        seatsLeft: 6
      },
      {
        id: 'fl5',
        airline: 'Vietjet Air',
        code: 'VJ 457',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'HAN',
        departTime: '13:15',
        arriveTime: '15:25',
        period: 'afternoon',
        duration: '2g 10p',
        aircraft: 'Airbus A321',
        baggage: '7kg xách tay',
        baseFareVND: 1650000,
        seatsLeft: 9
      },
      {
        id: 'fl6',
        airline: 'Sun PhuQuoc Airways',
        code: 'SP 809',
        badgeColor: 'bg-amber-600 text-white',
        origin: 'DAD',
        departTime: '11:00',
        arriveTime: '12:45',
        period: 'morning',
        duration: '1g 45p',
        aircraft: 'Airbus A321neo',
        baggage: '7kg xách tay + 20kg ký gửi',
        baseFareVND: 1420000,
        seatsLeft: 7
      },
      {
        id: 'fl7',
        airline: 'Vietjet Air',
        code: 'VJ 731',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'HPH',
        departTime: '09:50',
        arriveTime: '12:00',
        period: 'morning',
        duration: '2g 10p',
        aircraft: 'Airbus A321',
        baggage: '7kg xách tay',
        baseFareVND: 1580000,
        seatsLeft: 5
      },
      {
        id: 'fl8',
        airline: 'Vietnam Airlines',
        code: 'VN 8015',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'VCA',
        departTime: '12:20',
        arriveTime: '13:15',
        period: 'afternoon',
        duration: '0g 55p',
        aircraft: 'ATR 72-500',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 1120000,
        seatsLeft: 6
      },
      {
        id: 'fl9',
        airline: 'Korean Air',
        code: 'KE 485',
        badgeColor: 'bg-blue-700 text-white',
        origin: 'ICN',
        departTime: '17:45',
        arriveTime: '21:35',
        period: 'evening',
        duration: '5g 50p',
        aircraft: 'Airbus A330-300',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 4650000,
        seatsLeft: 4
      }
    ];

    const VEHICLE_PRICING = {
      airport: {
        label: 'Đưa đón Sân bay Phú Quốc (1 chiều)',
        unitLabel: 'chuyến',
        routes: {
          ap_dd: { name: 'Sân bay PQC ↔ Dương Đông / Bãi Trường', prices: { '4': 200000, '7': 250000, '16': 450000, '29': 850000, '45': 1250000 } },
          ap_at: { name: 'Sân bay PQC ↔ An Thới / Địa Trung Hải', prices: { '4': 280000, '7': 330000, '16': 550000, '29': 950000, '45': 1400000 } },
          ap_bd: { name: 'Sân bay PQC ↔ Bắc Đảo / Vinpearl / Grand World', prices: { '4': 380000, '7': 450000, '16': 700000, '29': 1200000, '45': 1700000 } }
        },
        seats: [
          { id: '4', label: 'Xe 4 chỗ (Vios / Accent 2024)' },
          { id: '7', label: 'Xe 7 chỗ (Xpander / Innova / Veloz)' },
          { id: '16', label: 'Xe 16 chỗ (Ford Transit / Solati)' },
          { id: '29', label: 'Xe 29 chỗ (Thaco Town / Samco)' },
          { id: '45', label: 'Xe 45 chỗ (Hyundai Universe)' }
        ]
      },
      driver: {
        label: 'Thuê xe có tài xế theo tuyến / ngày',
        unitLabel: 'ngày',
        routes: {
          dr_south: { name: 'Tuyến Nam Đảo (Cảng An Thới - Cầu Hôn - Bãi Sao - Nhà Tù)', prices: { '4': 750000, '7': 850000, '16': 1250000, '29': 2100000, '45': 2900000 } },
          dr_north: { name: 'Tuyến Bắc Đảo (VinWonders - Safari - Grand World - Rạch Vẹm)', prices: { '4': 850000, '7': 950000, '16': 1400000, '29': 2300000, '45': 3200000 } },
          dr_full: { name: 'Thuê trọn gói tự do 10 tiếng (Không giới hạn điểm nội đảo)', prices: { '4': 1100000, '7': 1250000, '16': 1750000, '29': 2700000, '45': 3600000 } }
        },
        seats: [
          { id: '4', label: 'Xe 4 chỗ đời mới (Kèm tài xế thổ địa)' },
          { id: '7', label: 'Xe 7 chỗ rộng rãi (Kèm tài xế thổ địa)' },
          { id: '16', label: 'Xe 16 chỗ Solati (Kèm tài xế đoàn)' },
          { id: '29', label: 'Xe 29 chỗ (Kèm tài xế chuyên tour)' },
          { id: '45', label: 'Xe 45 chỗ Universe (Kèm tài xế MICE)' }
        ]
      },
      selfdrive: {
        label: 'Thuê xe tự lái (Giao tận sân bay / khách sạn)',
        unitLabel: 'ngày',
        routes: {
          sd_delivery_dd: { name: 'Giao nhận miễn phí tại Sân bay PQC & Dương Đông', prices: { 'moto_gear': 120000, 'moto_auto': 150000, 'car_4': 650000, 'car_7': 850000 } },
          sd_delivery_island: { name: 'Giao tận nơi An Thới / Bắc Đảo (+Phụ phí giao 1 lần)', prices: { 'moto_gear': 150000, 'moto_auto': 180000, 'car_4': 700000, 'car_7': 900000 } }
        },
        seats: [
          { id: 'moto_gear', label: 'Xe máy số (Wave Alpha / Sirius đời mới)' },
          { id: 'moto_auto', label: 'Xe tay ga (AirBlade / Vision / Lead 2024)' },
          { id: 'car_4', label: 'Ô tô tự lái 4-5 chỗ (Mazda 3 / Kia K3 / Accent)' },
          { id: 'car_7', label: 'Ô tô tự lái 7 chỗ (Xpander Cross / Fortuner)' }
        ]
      },
      cano: {
        label: 'Thuê Cano riêng (Charter) đi Tour Đảo An Thới',
        unitLabel: 'chuyến',
        routes: {
          cn_3island: { name: 'Charter Cano riêng 3 Đảo (Móng Tay - Gầm Ghì - Mây Rút)', prices: { 'cano_18': 3200000, 'cano_25': 3800000, 'cano_35': 4600000 } },
          cn_4island: { name: 'Charter Cano riêng 4 Đảo + Hòn Thơm (Cả ngày)', prices: { 'cano_18': 3900000, 'cano_25': 4500000, 'cano_35': 5400000 } }
        },
        seats: [
          { id: 'cano_18', label: 'Cano Composite SB 18 chỗ (Nhóm dưới 12 khách)' },
          { id: 'cano_25', label: 'Cano Cao Tốc 25 chỗ (Nhóm 12–20 khách)' },
          { id: 'cano_35', label: 'Cano Lớn 35 chỗ 2 máy (Đoàn 20–32 khách)' }
        ]
      }
    };

    // 3. NAVIGATION & BREADCRUMB CONTROLLER
    function navigateTo(view, presetOptions = null) {
      state.currentView = view;

      if (presetOptions) {
        if (view === 'hotels' && presetOptions.area) {
          state.hotelFilters.area = presetOptions.area;
        }
        if (view === 'flights' && presetOptions.origin) {
          state.flightSearch.origin = presetOptions.origin;
          if (presetOptions.departDate) state.flightSearch.departDate = presetOptions.departDate;
        }
        if (view === 'vehicles' && presetOptions.vehicleTab) {
          state.vehicleTab = presetOptions.vehicleTab;
          state.calcState.category = presetOptions.vehicleTab;
          state.calcState.routeId = Object.keys(VEHICLE_PRICING[presetOptions.vehicleTab].routes)[0];
          state.calcState.seatType = VEHICLE_PRICING[presetOptions.vehicleTab].seats[0].id;
        }
      }

      document.querySelectorAll('.nav-tab').forEach(btn => {
        const target = btn.getAttribute('data-nav');
        if (target === view) {
          btn.classList.add('bg-brand-green', 'text-white', 'shadow-sm');
          btn.classList.remove('text-slate-600', 'hover:text-brand-green', 'hover:bg-white/70');
        } else {
          btn.classList.remove('bg-brand-green', 'text-white', 'shadow-sm');
          btn.classList.add('text-slate-600', 'hover:text-brand-green', 'hover:bg-white/70');
        }
      });

      const breadcrumbEl = document.getElementById('breadcrumbDynamic');
      const mapTitles = {
        overview: '',
        hotels: 'Khách sạn & Resort (/dich-vu/khach-san)',
        flights: 'Vé máy bay (/dich-vu/ve-may-bay)',
        vehicles: 'Thuê xe & Cano (/dich-vu/thue-xe)'
      };
      if (view === 'overview') {
        breadcrumbEl.innerHTML = '';
      } else {
        breadcrumbEl.innerHTML = `<i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i><span>${mapTitles[view]}</span>`;
      }

      window.scrollTo({ top: 0, behavior: 'smooth' });
      renderApp();
    }

    // 4. RENDER VIEWS
    function renderApp() {
      const container = document.getElementById('appContent');
      if (state.currentView === 'overview') {
        container.innerHTML = renderOverviewPage();
      } else if (state.currentView === 'hotels') {
        container.innerHTML = renderHotelsPage();
      } else if (state.currentView === 'flights') {
        container.innerHTML = renderFlightsPage();
      } else if (state.currentView === 'vehicles') {
        container.innerHTML = renderVehiclesPage();
      }
      lucide.createIcons();
    }

    // ==================== VIEW 0: TỔNG QUAN DỊCH VỤ (/dich-vu) ====================
    function renderOverviewPage() {
      const media = state.mediaAssets;
      return `
        <div class="animate-fade-in">
          <!-- SPLIT VISUAL COLLAGE HERO BANNER -->
          <section class="relative bg-gradient-to-br from-brand-greenDark via-brand-green to-brand-forest text-white overflow-hidden">
            <img src="${media.heroMain}"
                 alt="Phú Quốc Island Panorama"
                 onerror="this.src='https://placehold.co/1600x900/1e6b5d/ffffff?text=Rooty+Trip+Phu+Quoc'"
                 class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-luminosity" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/85 to-brand-greenDark/75"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-14 md:pt-14 md:pb-16">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left Column: Editorial Headline + 3 Key Metrics -->
                <div class="lg:col-span-6 space-y-5">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur border border-white/25 text-xs font-bold text-amber-300">
                      <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                      HỆ SINH THÁI DỊCH VỤ BẢN ĐỊA PHÚ QUỐC
                    </span>
                    <button onclick="openBannerMediaModal()"
                      class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-orange/90 hover:bg-brand-orange text-white text-xs font-bold shadow-sm transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i> Tùy chỉnh ảnh Banner
                    </button>
                  </div>

                  <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15]">
                    Trọn Bộ Dịch Vụ Du Lịch Phú Quốc — <span class="text-amber-300">Giá Đại Lý Cấp 1</span>
                  </h1>

                  <p class="text-sm sm:text-base text-emerald-50/95 leading-relaxed">
                    Đặt trực tiếp quỹ phòng Resort 4–5 sao ven biển, giữ chỗ vé máy bay 24h miễn phí và thuê xe du lịch, cano cao tốc đời mới ngay tại đảo với đội ngũ thổ địa Rooty Trip 24/7.
                  </p>

                  <!-- 3 Key Metrics -->
                  <div class="grid grid-cols-3 gap-3 pt-1">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">50+</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Resort & Villa quỹ sỉ</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">24h</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Giữ vé PNR miễn phí</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">100%</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Xe & Cano chính chủ</span>
                    </div>
                  </div>
                </div>

                <!-- Right Column: 3-Service Layered Visual Collage -->
                <div class="lg:col-span-6">
                  <div class="grid grid-cols-12 gap-3 sm:gap-4 items-stretch">
                    <!-- Main Featured Image (Hotels & Resort) -->
                    <div onclick="navigateTo('hotels')"
                      class="col-span-7 relative rounded-2xl overflow-hidden border-2 border-white/25 shadow-2xl cursor-pointer group min-h-[260px] sm:min-h-[310px]">
                      <img src="${media.hotelsCard}"
                           alt="Khách sạn & Resort Phú Quốc"
                           onerror="this.src='https://placehold.co/800x600/165247/ffffff?text=Khach+San+%26+Resort'"
                           class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-transparent"></div>
                      <span class="absolute top-3 left-3 bg-brand-green text-white text-[11px] font-bold px-2.5 py-1 rounded-lg shadow">
                        01. Lưu trú 4–5*
                      </span>
                      <div class="absolute bottom-3.5 left-3.5 right-3.5">
                        <p class="font-extrabold text-base sm:text-lg text-white leading-snug">Khách Sạn & Resort</p>
                        <p class="text-xs text-amber-300 font-bold mt-0.5">Từ ${formatPrice(1150000)} / đêm &rarr;</p>
                      </div>
                    </div>

                    <!-- Right Stacked 2 Cards (Flights + Vehicles/Cano) -->
                    <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
                      <!-- Flights Card -->
                      <div onclick="navigateTo('flights')"
                        class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="${media.flightsCard}"
                             alt="Vé máy bay đi Phú Quốc"
                             onerror="this.src='https://placehold.co/600x400/E16516/ffffff?text=Ve+May+Bay'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-brand-orange text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                          02. Hàng không
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Vé Máy Bay PQC</p>
                          <p class="text-[11px] text-amber-300 font-bold">Từ ${formatPrice(980000)} &rarr;</p>
                        </div>
                      </div>

                      <!-- Vehicles & Cano Card -->
                      <div onclick="navigateTo('vehicles')"
                        class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="${media.vehiclesCard}"
                             alt="Thuê xe & Cano Phú Quốc"
                             onerror="this.src='https://placehold.co/600x400/0f172a/ffffff?text=Thue+Xe+%26+Cano'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-slate-900/90 text-amber-300 text-[10px] font-bold px-2 py-0.5 rounded-md">
                          03. Xe & Cano
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Thuê Xe & Cano</p>
                          <p class="text-[11px] text-amber-300 font-bold">Từ ${formatPrice(200000)} &rarr;</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3-TAB QUICK SEARCH WIDGET -->
              <div class="mt-8 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 sm:p-6 text-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                  <div class="flex flex-wrap items-center gap-2">
                    <button onclick="setOverviewSearchTab('hotels')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'hotels' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="building-2" class="w-4 h-4"></i> Tìm Khách sạn & Resort
                    </button>
                    <button onclick="setOverviewSearchTab('flights')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'flights' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="plane" class="w-4 h-4"></i> Tra Vé máy bay
                    </button>
                    <button onclick="setOverviewSearchTab('vehicles')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'vehicles' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="car-front" class="w-4 h-4"></i> Đặt Xe đưa đón & Cano
                    </button>
                  </div>
                  <span class="text-xs text-slate-400 hidden xl:inline">Tra cứu nhanh giá đại lý cấp 1 tại Phú Quốc</span>
                </div>

                ${renderOverviewQuickForm()}
              </div>
            </div>
          </section>

          <!-- 3 LARGE VISUAL CATEGORY CARDS (16:10 ASPECT RATIO + DIRECT IMAGE CUSTOMIZATION) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 md:py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-orange">Danh mục dịch vụ trọng tâm</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Khám Phá 3 Phân Hệ Dịch Vụ Chuyên Sâu</h2>
              </div>
              <button onclick="openBannerMediaModal()"
                class="self-start md:self-auto inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-sm transition">
                <i data-lucide="image-plus" class="w-4 h-4 text-brand-green"></i> Thay đổi hình ảnh các danh mục
              </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
              <!-- Category Card 1: Khách sạn & Resort -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.hotelsCard}"
                       alt="Khách sạn & Resort Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/1e6b5d/ffffff?text=Khach+San+%26+Resort+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-green/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      Quỹ phòng 50+ Resort
                    </span>
                    <button onclick="openBannerMediaModal('hotelsCard')" title="Đổi ảnh thẻ Khách sạn"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Lưu trú đẳng cấp 4–5 Sao
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Khách Sạn & Resort Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Từ khách sạn trung tâm Dương Đông gần Chợ Đêm đến Resort 5 sao Bãi Trường, Villa Địa Trung Hải & Vinpearl Bắc Đảo.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Miễn phí đón tiễn sân bay nhiều hạng phòng</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Tặng vé Cầu Hôn / Show diễn tùy gói Resort</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Giữ phòng giá tốt không phụ thu cuối tuần</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Giá chỉ từ / đêm</span>
                      <span class="text-lg font-extrabold text-brand-orange">${formatPrice(1150000)}</span>
                    </div>
                    <button onclick="navigateTo('hotels')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Xem quỹ phòng <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 2: Vé máy bay -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.flightsCard}"
                       alt="Vé máy bay đi Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/E16516/ffffff?text=Ve+May+Bay+Di+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-orange/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      Giữ chỗ 24h miễn phí
                    </span>
                    <button onclick="openBannerMediaModal('flightsCard')" title="Đổi ảnh thẻ Vé máy bay"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                      <i data-lucide="plane" class="w-3.5 h-3.5"></i> Hàng không nội địa & quốc tế
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Vé Máy Bay Đi Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    So sánh trực tiếp giờ bay & giá vé từ TP.HCM, Hà Nội, Đà Nẵng, Hải Phòng, Cần Thơ & Seoul đến Cảng HKQT Phú Quốc (PQC).
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Xuất mã đặt chỗ PNR thật trong 30 giây</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Hỗ trợ mua thêm hành lý & đổi giờ bay 24/7</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Tặng Voucher giảm 10% Tour Cano 4 Đảo</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Vé 1 chiều chỉ từ</span>
                      <span class="text-lg font-extrabold text-brand-orange">${formatPrice(980000)}</span>
                    </div>
                    <button onclick="navigateTo('flights')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tra chuyến bay <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 3: Thuê xe & Cano -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.vehiclesCard}"
                       alt="Thuê xe & Cano Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/0f172a/ffffff?text=Thue+Xe+%26+Cano+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-slate-900/90 backdrop-blur text-amber-300 text-xs font-bold px-3 py-1 rounded-full shadow">
                      Đội xe & Cano tại đảo
                    </span>
                    <button onclick="openBannerMediaModal('vehiclesCard')" title="Đổi ảnh thẻ Thuê xe & Cano"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <i data-lucide="car-front" class="w-3.5 h-3.5"></i> Di chuyển đường bộ & đường biển
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Thuê Xe & Cano Riêng</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Đưa đón sân bay 3 vùng, thuê xe có tài xế đi Nam/Bắc đảo, thuê xe tự lái giao tận nơi và thuê Cano riêng 18–35 chỗ.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Bảng giá niêm yết trọn gói xăng dầu, bến bãi</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Tài xế thổ địa kiêm hướng dẫn viên chụp ảnh</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Công cụ tính cước tự động chính xác từng tuyến</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Đón sân bay chỉ từ</span>
                      <span class="text-lg font-extrabold text-brand-orange">${formatPrice(200000)}</span>
                    </div>
                    <button onclick="navigateTo('vehicles')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tính cước & Đặt xe <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>
            </div>
          </section>

          <!-- LOCAL PHU QUOC ADVANTAGE STRIP (4 TRUST BADGES) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-12">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
              <div class="text-center max-w-2xl mx-auto mb-6">
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-green">Tại sao nên đặt dịch vụ qua Rooty Trip?</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Lợi Thế Thổ Địa Phú Quốc — Không Qua Trung Gian</h2>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <i data-lucide="badge-percent" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Quỹ phòng giá sỉ</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ký hợp đồng trực tiếp 50+ Resort 4-5* tại Phú Quốc, rẻ hơn OTA đến 20%.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <i data-lucide="clock-check" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Giữ chỗ vé bay 24h</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Xuất mã PNR chính hãng Vietnam Airlines, Vietjet Air, Sun PhuQuoc Airways trước khi thanh toán.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <i data-lucide="car" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Đội xe đời mới 2024–2026</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Sở hữu trực tiếp xe 4–45 chỗ & Cano cao tốc tại cảng An Thới, không qua cò.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <i data-lucide="headset" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Hỗ trợ bản địa 24/7</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Trụ sở ngay trung tâm Dương Đông, xử lý phát sinh nhận phòng & đổi chuyến trong 5 phút.</p>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- FEATURED COMBO TIẾT KIỆM 3N2Đ (-25%) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-8">
            <div class="rounded-3xl bg-gradient-to-r from-brand-greenDark via-brand-green to-teal-800 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-7 space-y-4">
                  <div class="inline-flex items-center gap-2 bg-brand-orange text-white text-xs font-black px-3.5 py-1.5 rounded-full uppercase tracking-wide shadow">
                    <i data-lucide="flame" class="w-4 h-4"></i> Ưu Đãi Độc Quyền — Tiết Kiệm 25%
                  </div>
                  <h2 class="text-2xl sm:text-3xl md:text-4xl font-black leading-tight">
                    Combo Phú Quốc 3N2Đ: Resort 5 Sao + Vé Máy Bay Khứ Hồi + Đón Tiễn Sân Bay
                  </h2>
                  <p class="text-sm sm:text-base text-emerald-100 leading-relaxed">
                    Gói dịch vụ kết hợp thông minh dành cho gia đình & cặp đôi: Nghỉ dưỡng 2 đêm tại <strong>Sol by Meliá / Seashells 5*</strong>, vé máy bay khứ hồi giờ đẹp, xe riêng đón tiễn sân bay 2 chiều và miễn phí Buffet sáng hằng ngày.
                  </p>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15">
                      <span class="text-xs text-emerald-200 block">Lưu trú 3N2Đ</span>
                      <span class="font-bold text-sm">Resort 5* Biển</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15">
                      <span class="text-xs text-emerald-200 block">Di chuyển</span>
                      <span class="font-bold text-sm">Vé Bay + Xe Riêng</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15 col-span-2 sm:col-span-1">
                      <span class="text-xs text-emerald-200 block">Quà tặng kèm</span>
                      <span class="font-bold text-sm">Vé Cầu Hôn / Sunset</span>
                    </div>
                  </div>
                </div>

                <div class="lg:col-span-5">
                  <div class="bg-white text-slate-900 rounded-2xl p-6 shadow-2xl border border-emerald-200/50">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                      <span class="text-xs font-bold uppercase text-slate-500">Giá trọn gói / 1 khách</span>
                      <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-extrabold text-xs">Giảm 25%</span>
                    </div>
                    <div class="my-4">
                      <span class="text-sm text-slate-400 line-through block">${formatPrice(5720000)}</span>
                      <div class="flex items-baseline gap-2">
                        <span class="text-3xl sm:text-4xl font-black text-brand-orange">${formatPrice(4290000)}</span>
                        <span class="text-xs text-slate-500 font-medium">/ khách (từ 2 khách)</span>
                      </div>
                    </div>
                    <ul class="space-y-2 text-xs text-slate-600 mb-5">
                      <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green"></i> Áp dụng khởi hành từ TP.HCM / Hà Nội / Cần Thơ</li>
                      <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green"></i> Hỗ trợ dời ngày linh hoạt nếu thay đổi lịch trình</li>
                    </ul>
                    <button onclick="openComboBookingModal()"
                      class="w-full py-3.5 px-5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow-lg transition flex items-center justify-center gap-2">
                      <i data-lucide="calendar-check" class="w-4 h-4"></i> Đặt Combo 3N2Đ Ngay
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      `;
    }

    function setOverviewSearchTab(tab) {
      state.overviewSearchTab = tab;
      renderApp();
    }

    function renderOverviewQuickForm() {
      if (state.overviewSearchTab === 'hotels') {
        return `
          <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
              <label class="block text-xs font-bold text-slate-600 mb-1">Khu vực lưu trú tại Phú Quốc</label>
              <select id="qsHotelArea" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option value="ALL">Tất cả khu vực Phú Quốc (8 Resort tiêu biểu)</option>
                <option value="Dương Đông">Trung tâm Dương Đông (Gần Chợ Đêm)</option>
                <option value="Bãi Trường">Bãi Trường (Resort 5* sát biển)</option>
                <option value="An Thới / Địa Trung Hải">An Thới / Thị trấn Địa Trung Hải</option>
                <option value="Bắc Đảo / Vinpearl">Bắc Đảo / Vinpearl / Grand World</option>
              </select>
            </div>
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-600 mb-1">Ngày nhận phòng dự kiến</label>
              <input type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
            </div>
            <div class="md:col-span-3">
              <button onclick="submitQuickHotelSearch()"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
                <i data-lucide="search" class="w-4 h-4"></i> Tìm Phòng Giá Sỉ
              </button>
            </div>
          </div>
        `;
      }
      if (state.overviewSearchTab === 'flights') {
        return `
          <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label>
              <select id="qsFlightOrigin" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option value="SGN">TP. Hồ Chí Minh (SGN) → Phú Quốc (PQC)</option>
                <option value="HAN">Hà Nội (HAN) → Phú Quốc (PQC)</option>
                <option value="DAD">Đà Nẵng (DAD) → Phú Quốc (PQC)</option>
                <option value="HPH">Hải Phòng (HPH) → Phú Quốc (PQC)</option>
                <option value="VCA">Cần Thơ (VCA) → Phú Quốc (PQC)</option>
                <option value="ICN">Seoul (ICN) → Phú Quốc (PQC)</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <label class="block text-xs font-bold text-slate-600 mb-1">Ngày bay đi</label>
              <input id="qsFlightDate" type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs font-bold text-slate-600 mb-1">Hành khách</label>
              <select class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option>2 Người lớn</option>
                <option>1 Người lớn</option>
                <option>4 Người lớn</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <button onclick="submitQuickFlightSearch()"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
                <i data-lucide="plane-takeoff" class="w-4 h-4"></i> Tra Vé & Giữ Chỗ
              </button>
            </div>
          </div>
        `;
      }
      return `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
          <div class="md:col-span-5">
            <label class="block text-xs font-bold text-slate-600 mb-1">Nhu cầu di chuyển tại Phú Quốc</label>
            <select id="qsVehicleCategory" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
              <option value="airport">Đưa đón Sân bay Phú Quốc (4–45 chỗ)</option>
              <option value="driver">Thuê xe có tài xế tham quan Nam / Bắc Đảo</option>
              <option value="selfdrive">Thuê xe tự lái (Ô tô 4-7 chỗ / Xe máy)</option>
              <option value="cano">Thuê Cano riêng (18–35 chỗ) đi Tour Đảo</option>
            </select>
          </div>
          <div class="md:col-span-4">
            <label class="block text-xs font-bold text-slate-600 mb-1">Ngày sử dụng xe / cano</label>
            <input type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
          </div>
          <div class="md:col-span-3">
            <button onclick="submitQuickVehicleSearch()"
              class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
              <i data-lucide="calculator" class="w-4 h-4"></i> Tính Cước Ngay
            </button>
          </div>
        </div>
      `;
    }

    function submitQuickHotelSearch() {
      const area = document.getElementById('qsHotelArea').value;
      navigateTo('hotels', { area });
    }
    function submitQuickFlightSearch() {
      const origin = document.getElementById('qsFlightOrigin').value;
      const departDate = document.getElementById('qsFlightDate').value;
      navigateTo('flights', { origin, departDate });
    }
    function submitQuickVehicleSearch() {
      const vehicleTab = document.getElementById('qsVehicleCategory').value;
      navigateTo('vehicles', { vehicleTab });
    }

    // ==================== VIEW 1: KHÁCH SẠN & RESORT (/dich-vu/khach-san) ====================
    function renderHotelsPage() {
      const { area, starType, maxPriceVND, amenity } = state.hotelFilters;

      const filteredHotels = HOTELS_DATA.filter(h => {
        if (area !== 'ALL' && h.area !== area) return false;
        if (starType !== 'ALL' && h.starType !== starType) return false;
        if (h.priceVND > maxPriceVND) return false;
        if (amenity !== 'ALL' && !h.amenities.includes(amenity)) return false;
        return true;
      });

      const areas = ['ALL', 'Dương Đông', 'Bãi Trường', 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl'];
      const starTypes = ['ALL', '5 Sao Resort', '4 Sao', 'Khách sạn trung tâm', 'Villa Hồ bơi'];
      const amenities = ['ALL', 'Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'];

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner with Background Photo -->
          <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white mb-6 shadow-md">
            <img src="${state.mediaAssets.hotelsCard}" alt="Khách sạn & Resort Phú Quốc"
                 class="absolute inset-0 w-full h-full object-cover opacity-40" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
            <div class="relative p-6 sm:p-8">
              <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i> QUỸ PHÒNG ĐẠI LÝ CẤP 1 TẠI PHÚ QUỐC
                  </span>
                  <h1 class="text-2xl sm:text-3xl font-extrabold">Khách Sạn & Resort Phú Quốc</h1>
                  <p class="text-sm text-emerald-100 mt-1 max-w-2xl">Cam kết giá thấp hơn các trang đặt phòng quốc tế, hỗ trợ giữ phòng và đón tiễn sân bay miễn phí.</p>
                </div>
                <div class="flex items-center gap-2 text-xs bg-white/15 backdrop-blur border border-white/20 text-white px-4 py-3 rounded-2xl shrink-0">
                  <i data-lucide="info" class="w-4 h-4 text-amber-300 shrink-0"></i>
                  <span>Đang hiển thị <strong>${filteredHotels.length}</strong> / ${HOTELS_DATA.length} resort còn quỹ phòng</span>
                </div>
              </div>

              <!-- Area Quick Pills -->
              <div class="mt-5 pt-4 border-t border-white/15 flex items-center gap-2 overflow-x-auto no-scrollbar">
                <span class="text-xs font-bold text-emerald-200 shrink-0 mr-1">Khu vực:</span>
                ${areas.map(a => `
                  <button onclick="updateHotelFilter('area', '${a}')"
                    class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold border transition ${area === a ? 'bg-brand-orange text-white border-brand-orange shadow' : 'bg-white/10 text-white border-white/20 hover:bg-white/20'}">
                    ${a === 'ALL' ? 'Tất cả khu vực' : a}
                  </button>
                `).join('')}
              </div>
            </div>
          </div>

          <!-- Main Grid: Sidebar Filter + Hotel Cards -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Filter Sidebar -->
            <aside class="lg:col-span-3 space-y-5">
              <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                  <h2 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-green"></i> Bộ Lọc Tìm Kiếm
                  </h2>
                  <button onclick="resetHotelFilters()" class="text-xs font-semibold text-brand-orange hover:underline">Đặt lại</button>
                </div>

                <!-- Star Rating / Type -->
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-2">Hạng sao & Loại hình</label>
                  <div class="space-y-1.5">
                    ${starTypes.map(st => `
                      <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">
                        <input type="radio" name="starTypeFilter" ${starType === st ? 'checked' : ''}
                          onchange="updateHotelFilter('starType', '${st}')"
                          class="accent-brand-green w-4 h-4" />
                        <span>${st === 'ALL' ? 'Tất cả hạng phòng' : st}</span>
                      </label>
                    `).join('')}
                  </div>
                </div>

                <!-- Max Price Range -->
                <div class="pt-3 border-t border-slate-100">
                  <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-bold text-slate-700">Ngân sách tối đa / đêm</label>
                  </div>
                  <div class="text-sm font-black text-brand-orange mb-2">${formatPrice(maxPriceVND)}</div>
                  <input type="range" min="1000000" max="10000000" step="500000" value="${maxPriceVND}"
                    onchange="updateHotelFilter('maxPriceVND', Number(this.value))"
                    class="w-full accent-brand-green cursor-pointer" />
                  <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                    <span>${formatPrice(1000000)}</span>
                    <span>${formatPrice(10000000)}</span>
                  </div>
                </div>

                <!-- Amenities -->
                <div class="pt-3 border-t border-slate-100">
                  <label class="block text-xs font-bold text-slate-700 mb-2">Tiện ích nổi bật</label>
                  <div class="space-y-1.5">
                    ${amenities.map(am => `
                      <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">
                        <input type="radio" name="amenityFilter" ${amenity === am ? 'checked' : ''}
                          onchange="updateHotelFilter('amenity', '${am}')"
                          class="accent-brand-green w-4 h-4" />
                        <span>${am === 'ALL' ? 'Tất cả tiện ích' : am}</span>
                      </label>
                    `).join('')}
                  </div>
                </div>
              </div>
            </aside>

            <!-- Hotel Results List -->
            <div class="lg:col-span-9 space-y-5">
              ${filteredHotels.length === 0 ? `
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
                  <i data-lucide="search-x" class="w-12 h-12 text-slate-300 mx-auto"></i>
                  <h3 class="text-lg font-bold text-slate-800">Không tìm thấy khách sạn phù hợp bộ lọc</h3>
                  <p class="text-sm text-slate-500">Chị có thể nới rộng mức giá hoặc đặt lại bộ lọc để xem toàn bộ quỹ phòng tại Phú Quốc.</p>
                  <button onclick="resetHotelFilters()" class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Xem tất cả 8 Resort</button>
                </div>
              ` : filteredHotels.map(hotel => `
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">
                  <div class="md:col-span-4 relative min-h-[210px]">
                    <img src="${hotel.image}" alt="${hotel.name}" class="w-full h-full object-cover" />
                    <span class="absolute top-3 left-3 bg-slate-900/85 backdrop-blur text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-lg">
                      ${hotel.badge}
                    </span>
                  </div>
                  <div class="md:col-span-8 p-5 flex flex-col justify-between">
                    <div>
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                          <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-brand-greenLight text-brand-green">${hotel.area}</span>
                          <span class="text-xs font-semibold text-amber-500">${'★'.repeat(hotel.stars)} (${hotel.starType})</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs">
                          <span class="bg-brand-green text-white font-extrabold px-2 py-0.5 rounded-lg">${hotel.rating}</span>
                          <span class="text-slate-500 font-medium">(${hotel.reviews} đánh giá)</span>
                        </div>
                      </div>

                      <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">${hotel.name}</h3>
                      <p class="text-xs font-semibold text-slate-700 mt-1 flex items-center gap-1.5">
                        <i data-lucide="bed-double" class="w-4 h-4 text-brand-green"></i> ${hotel.roomType}
                      </p>

                      <!-- Inclusions -->
                      <div class="mt-3 flex flex-wrap gap-1.5">
                        ${hotel.inclusions.map(inc => `
                          <span class="inline-flex items-center gap-1 text-[11px] font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                            <i data-lucide="check" class="w-3 h-3 text-brand-green"></i> ${inc}
                          </span>
                        `).join('')}
                      </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-end justify-between gap-4">
                      <div>
                        <span class="text-xs text-slate-400 line-through">${formatPrice(hotel.originalPriceVND)}</span>
                        <div class="flex items-baseline gap-1.5">
                          <span class="text-2xl font-black text-brand-orange">${formatPrice(hotel.priceVND)}</span>
                          <span class="text-xs text-slate-500">/ đêm (Đã gồm thuế phí)</span>
                        </div>
                      </div>
                      <button onclick="openHotelBookingModal('${hotel.id}')"
                        class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i> Giữ phòng giá tốt
                      </button>
                    </div>
                  </div>
                </article>
              `).join('')}
            </div>
          </div>
        </div>
      `;
    }

    function updateHotelFilter(key, value) {
      state.hotelFilters[key] = value;
      renderApp();
    }

    function resetHotelFilters() {
      state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 10000000, amenity: 'ALL' };
      renderApp();
    }

    // ==================== VIEW 2: VÉ MÁY BAY (/dich-vu/ve-may-bay) ====================
    function renderFlightsPage() {
      const { tripType, origin, departDate, returnDate, passengers, airlineFilter, timeFilter } = state.flightSearch;

      const filteredFlights = FLIGHTS_DATA.filter(f => {
        if (f.origin !== origin) return false;
        if (airlineFilter !== 'ALL' && f.airline !== airlineFilter) return false;
        if (timeFilter !== 'ALL' && f.period !== timeFilter) return false;
        return true;
      });

      const airlines = ['ALL', 'Vietnam Airlines', 'Vietjet Air', 'Sun PhuQuoc Airways', 'Korean Air'];

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner + Flight Search Box -->
          <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6">
            <div class="relative bg-slate-900 text-white p-6 sm:p-8">
              <img src="${state.mediaAssets.flightsCard}" alt="Vé máy bay đi Phú Quốc"
                   class="absolute inset-0 w-full h-full object-cover opacity-35" />
              <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
              <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-1.5">
                    <i data-lucide="plane" class="w-3.5 h-3.5"></i> XUẤT VÉ TRỰC TIẾP & GIỮ CHỖ 24H MIỄN PHÍ
                  </span>
                  <h1 class="text-2xl sm:text-3xl font-extrabold">Vé Máy Bay Đi Phú Quốc (PQC)</h1>
                </div>

                <!-- Trip Type Toggle -->
                <div class="inline-flex bg-white/15 backdrop-blur p-1 rounded-xl border border-white/20">
                  <button onclick="updateFlightSearch('tripType', 'roundtrip')"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ${tripType === 'roundtrip' ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white'}">
                    Khứ hồi
                  </button>
                  <button onclick="updateFlightSearch('tripType', 'oneway')"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ${tripType === 'oneway' ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white'}">
                    Một chiều
                  </button>
                </div>
              </div>
            </div>

            <!-- Search Controls -->
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
              <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label>
                <select onchange="updateFlightSearch('origin', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                  ${Object.entries(AIRPORTS).map(([code, name]) => `
                    <option value="${code}" ${origin === code ? 'selected' : ''}>${name}</option>
                  `).join('')}
                </select>
              </div>
              <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-600 mb-1">Điểm đến</label>
                <input type="text" readonly value="Phú Quốc (PQC)"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-brand-green" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày đi</label>
                <input type="date" value="${departDate}" onchange="updateFlightSearch('departDate', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày về</label>
                <input type="date" value="${returnDate}" ${tripType === 'oneway' ? 'disabled' : ''}
                  onchange="updateFlightSearch('returnDate', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green disabled:bg-slate-100 disabled:text-slate-400" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Số hành khách</label>
                <select onchange="updateFlightSearch('passengers', Number(this.value))"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                  ${[1, 2, 3, 4, 5, 6].map(n => `<option value="${n}" ${passengers === n ? 'selected' : ''}>${n} Hành khách</option>`).join('')}
                </select>
              </div>
            </div>
          </div>

          <!-- Filter Bar -->
          <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-bold text-slate-500">Hãng bay:</span>
              ${airlines.map(al => `
                <button onclick="updateFlightSearch('airlineFilter', '${al}')"
                  class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ${airlineFilter === al ? 'bg-brand-green text-white border-brand-green' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-brand-green'}">
                  ${al === 'ALL' ? 'Tất cả hãng' : al}
                </button>
              `).join('')}
            </div>

            <div class="flex items-center gap-2">
              <span class="text-xs font-bold text-slate-500">Khung giờ:</span>
              <select onchange="updateFlightSearch('timeFilter', this.value)"
                class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="ALL" ${timeFilter === 'ALL' ? 'selected' : ''}>Tất cả giờ bay</option>
                <option value="morning" ${timeFilter === 'morning' ? 'selected' : ''}>Buổi sáng (06:00 - 12:00)</option>
                <option value="afternoon" ${timeFilter === 'afternoon' ? 'selected' : ''}>Buổi chiều (12:00 - 18:00)</option>
                <option value="evening" ${timeFilter === 'evening' ? 'selected' : ''}>Buổi tối (Sau 18:00)</option>
              </select>
            </div>
          </div>

          <!-- Flight Results List -->
          <div class="space-y-4">
            ${filteredFlights.length === 0 ? `
              <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-3">
                <i data-lucide="plane-off" class="w-10 h-10 text-slate-300 mx-auto"></i>
                <h3 class="text-base font-bold text-slate-800">Chưa có chuyến bay khớp bộ lọc hãng/giờ hiện tại</h3>
                <button onclick="updateFlightSearch('airlineFilter', 'ALL'); updateFlightSearch('timeFilter', 'ALL');"
                  class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Hiển thị tất cả chuyến bay từ ${origin}</button>
              </div>
            ` : filteredFlights.map(fl => {
              const multiplier = tripType === 'roundtrip' ? 1.92 : 1;
              const displayFare = Math.round(fl.baseFareVND * multiplier);
              return `
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                  <!-- Airline Info -->
                  <div class="flex items-center gap-3.5 lg:w-1/4">
                    <div class="w-12 h-12 rounded-xl ${fl.badgeColor} flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                      ${fl.code.split(' ')[0]}
                    </div>
                    <div>
                      <h3 class="font-extrabold text-slate-900 text-base">${fl.airline}</h3>
                      <p class="text-xs text-slate-500 font-medium">${fl.code} &bull; ${fl.aircraft}</p>
                      <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-brand-green border border-emerald-200">
                        Còn ${fl.seatsLeft} ghế giá ưu đãi
                      </span>
                    </div>
                  </div>

                  <!-- Route Timeline -->
                  <div class="flex items-center justify-between sm:justify-center gap-4 lg:w-2/5 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">
                    <div class="text-center">
                      <span class="text-lg sm:text-xl font-black text-slate-900 block">${fl.departTime}</span>
                      <span class="text-xs font-bold text-slate-500">${fl.origin}</span>
                    </div>
                    <div class="flex-1 max-w-[140px] text-center">
                      <span class="text-[11px] font-semibold text-slate-500 block">${fl.duration} (Bay thẳng)</span>
                      <div class="relative flex items-center my-1">
                        <div class="w-full h-[2px] bg-slate-300"></div>
                        <i data-lucide="plane" class="w-4 h-4 text-brand-green mx-1 shrink-0"></i>
                        <div class="w-full h-[2px] bg-slate-300"></div>
                      </div>
                      <span class="text-[10px] text-brand-green font-bold">${tripType === 'roundtrip' ? 'Giá đã tính Khứ hồi' : 'Giá vé 1 chiều'}</span>
                    </div>
                    <div class="text-center">
                      <span class="text-lg sm:text-xl font-black text-slate-900 block">${fl.arriveTime}</span>
                      <span class="text-xs font-bold text-brand-green">PQC</span>
                    </div>
                  </div>

                  <!-- Baggage & Hold CTA -->
                  <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-3 lg:w-1/3">
                    <div class="text-left lg:text-right">
                      <span class="text-[11px] text-slate-500 flex items-center lg:justify-end gap-1">
                        <i data-lucide="luggage" class="w-3.5 h-3.5 text-brand-green"></i> ${fl.baggage}
                      </span>
                      <div class="mt-1">
                        <span class="text-2xl font-black text-brand-orange">${formatPrice(displayFare)}</span>
                        <span class="text-xs text-slate-500"> / khách</span>
                      </div>
                    </div>
                    <button onclick="openFlightHoldModal('${fl.id}', ${displayFare})"
                      class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2 shadow-sm">
                      <i data-lucide="ticket" class="w-4 h-4"></i> Giữ chỗ 24h miễn phí
                    </button>
                  </div>
                </div>
              `;
            }).join('')}
          </div>
        </div>
      `;
    }

    function updateFlightSearch(key, value) {
      state.flightSearch[key] = value;
      renderApp();
    }

    // ==================== VIEW 3: THUÊ XE & CANO (/dich-vu/thue-xe) ====================
    function renderVehiclesPage() {
      const cat = state.vehicleTab;
      const calc = state.calcState;
      const activeGroup = VEHICLE_PRICING[calc.category];
      const activeRoute = activeGroup.routes[calc.routeId] || Object.values(activeGroup.routes)[0];
      const unitFare = activeRoute.prices[calc.seatType] || Object.values(activeRoute.prices)[0];
      const totalEstimatedVND = unitFare * calc.days;

      const tabs = [
        { id: 'airport', label: 'Đưa đón Sân bay (3 vùng)', icon: 'plane-landing' },
        { id: 'driver', label: 'Thuê xe có tài xế theo ngày', icon: 'user-check' },
        { id: 'selfdrive', label: 'Thuê xe tự lái (Ô tô / Xe máy)', icon: 'key-round' },
        { id: 'cano', label: 'Thuê Cano riêng Tour Đảo', icon: 'ship' }
      ];

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner + 4 Service Category Tabs -->
          <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6">
            <div class="relative bg-slate-900 text-white p-6 sm:p-8">
              <img src="${state.mediaAssets.vehiclesCard}" alt="Thuê xe & Cano Phú Quốc"
                   class="absolute inset-0 w-full h-full object-cover opacity-35" />
              <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
              <div class="relative">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2">
                  <i data-lucide="car-front" class="w-3.5 h-3.5"></i> ĐỘI XE & CANO VẬN HÀNH TRỰC TIẾP TẠI PHÚ QUỐC
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Thuê Xe Du Lịch & Cano Cao Tốc Phú Quốc</h1>
                <p class="text-sm text-emerald-100 mt-1">Bảng giá niêm yết minh bạch, đã bao gồm xăng dầu, phí bến bãi và bảo hiểm hành khách.</p>
              </div>
            </div>

            <!-- 4 Service Category Tabs -->
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
              ${tabs.map(t => `
                <button onclick="switchVehicleTab('${t.id}')"
                  class="p-3 rounded-xl text-left border transition flex items-center gap-2.5 ${cat === t.id ? 'bg-brand-green text-white border-brand-green shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-brand-green'}">
                  <i data-lucide="${t.icon}" class="w-4 h-4 shrink-0"></i>
                  <span class="text-xs font-bold leading-snug">${t.label}</span>
                </button>
              `).join('')}
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left 7 Cols: Detailed Price Table for Selected Category -->
            <div class="lg:col-span-7 space-y-5">
              <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900 mb-1">${VEHICLE_PRICING[cat].label}</h2>
                <p class="text-xs text-slate-500 mb-4">Chọn nhanh tuyến đường bên dưới hoặc dùng công cụ tính cước tự động bên phải.</p>

                <div class="space-y-4">
                  ${Object.entries(VEHICLE_PRICING[cat].routes).map(([rKey, rObj]) => `
                    <div class="rounded-xl border border-slate-200 overflow-hidden">
                      <div class="bg-slate-50 px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm text-slate-900">${rObj.name}</h3>
                        <button onclick="selectRouteForCalc('${cat}', '${rKey}')"
                          class="text-xs font-bold text-brand-green hover:underline shrink-0">
                          Chọn tuyến này →
                        </button>
                      </div>
                      <div class="divide-y divide-slate-100">
                        ${VEHICLE_PRICING[cat].seats.map(s => `
                          <div class="px-4 py-2.5 flex items-center justify-between text-xs sm:text-sm hover:bg-slate-50/70">
                            <span class="text-slate-700 font-medium">${s.label}</span>
                            <div class="flex items-center gap-3">
                              <span class="font-extrabold text-brand-orange">${formatPrice(rObj.prices[s.id])}</span>
                              <button onclick="quickBookVehicle('${cat}', '${rKey}', '${s.id}')"
                                class="px-2.5 py-1 rounded-lg bg-brand-greenLight hover:bg-brand-green text-brand-green hover:text-white font-bold text-xs transition">
                                Đặt
                              </button>
                            </div>
                          </div>
                        `).join('')}
                      </div>
                    </div>
                  `).join('')}
                </div>
              </div>
            </div>

            <!-- Right 5 Cols: Interactive Fare Calculator & Instant Booking -->
            <div class="lg:col-span-5">
              <div class="bg-white rounded-2xl border-2 border-brand-green p-6 shadow-lg sticky top-28 space-y-4">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
                  <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center">
                    <i data-lucide="calculator" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-extrabold text-base text-slate-900">Tính Cước Tự Động & Đặt Xe</h3>
                    <p class="text-[11px] text-slate-500">Báo giá trọn gói chính xác không phát sinh</p>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">1. Loại hình dịch vụ</label>
                  <select onchange="updateCalcCategory(this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                    <option value="airport" ${calc.category === 'airport' ? 'selected' : ''}>Đưa đón Sân bay Phú Quốc</option>
                    <option value="driver" ${calc.category === 'driver' ? 'selected' : ''}>Thuê xe có tài xế theo ngày/tuyến</option>
                    <option value="selfdrive" ${calc.category === 'selfdrive' ? 'selected' : ''}>Thuê xe tự lái (Ô tô / Xe máy)</option>
                    <option value="cano" ${calc.category === 'cano' ? 'selected' : ''}>Thuê Cano riêng đi Tour Đảo</option>
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">2. Tuyến đường / Khu vực</label>
                  <select onchange="updateCalcField('routeId', this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                    ${Object.entries(activeGroup.routes).map(([k, v]) => `
                      <option value="${k}" ${calc.routeId === k ? 'selected' : ''}>${v.name}</option>
                    `).join('')}
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">3. Chọn dòng xe / sức chứa</label>
                  <select onchange="updateCalcField('seatType', this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                    ${activeGroup.seats.map(s => `
                      <option value="${s.id}" ${calc.seatType === s.id ? 'selected' : ''}>${s.label}</option>
                    `).join('')}
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">4. Số lượng (${activeGroup.unitLabel})</label>
                  <div class="flex items-center gap-3">
                    <button onclick="updateCalcField('days', Math.max(1, ${calc.days} - 1))"
                      class="w-10 h-10 rounded-xl border border-slate-300 font-bold text-lg hover:bg-slate-100">-</button>
                    <span class="flex-1 text-center font-extrabold text-base bg-slate-50 py-2 rounded-xl border border-slate-200">
                      ${calc.days} ${activeGroup.unitLabel}
                    </span>
                    <button onclick="updateCalcField('days', ${calc.days} + 1)"
                      class="w-10 h-10 rounded-xl border border-slate-300 font-bold text-lg hover:bg-slate-100">+</button>
                  </div>
                </div>

                <!-- Summary Box -->
                <div class="bg-brand-greenLight/60 rounded-xl p-4 border border-emerald-200 space-y-1.5">
                  <div class="flex justify-between text-xs text-slate-600">
                    <span>Đơn giá / ${activeGroup.unitLabel}:</span>
                    <strong class="text-slate-900">${formatPrice(unitFare)}</strong>
                  </div>
                  <div class="flex justify-between items-baseline pt-2 border-t border-emerald-200/80">
                    <span class="text-xs font-bold text-slate-800 uppercase">Tổng cước trọn gói:</span>
                    <span class="text-2xl font-black text-brand-orange">${formatPrice(totalEstimatedVND)}</span>
                  </div>
                </div>

                <button onclick="openVehicleBookingModal()"
                  class="w-full py-3.5 px-5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2">
                  <i data-lucide="check-circle" class="w-4 h-4"></i> Xác Nhận Đặt Xe Ngay
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function switchVehicleTab(tabId) {
      state.vehicleTab = tabId;
      updateCalcCategory(tabId);
    }

    function updateCalcCategory(catId) {
      state.vehicleTab = catId;
      state.calcState.category = catId;
      state.calcState.routeId = Object.keys(VEHICLE_PRICING[catId].routes)[0];
      state.calcState.seatType = VEHICLE_PRICING[catId].seats[0].id;
      renderApp();
    }

    function updateCalcField(field, val) {
      state.calcState[field] = val;
      renderApp();
    }

    function selectRouteForCalc(catId, routeId) {
      state.calcState.category = catId;
      state.calcState.routeId = routeId;
      renderApp();
    }

    function quickBookVehicle(catId, routeId, seatId) {
      state.calcState.category = catId;
      state.calcState.routeId = routeId;
      state.calcState.seatType = seatId;
      openVehicleBookingModal();
    }

    // ==================== 5. INTERACTIVE MODALS ====================
    function showModal(htmlContent) {
      const modal = document.getElementById('globalModal');
      const container = document.getElementById('modalContainer');
      container.innerHTML = htmlContent;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      lucide.createIcons();
    }

    function closeModal() {
      const modal = document.getElementById('globalModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Support / Hotline Modal
    function openSupportModal() {
      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
              <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center">
                <i data-lucide="phone-call" class="w-5 h-5"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-lg text-slate-900">Tổng Đài Điều Hành Rooty Trip</h3>
                <p class="text-xs text-slate-500">Hỗ trợ trực tiếp tại Dương Đông, Phú Quốc 24/7</p>
              </div>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="bg-brand-greenLight/60 border border-emerald-200 rounded-xl p-4 space-y-2">
            <p class="text-xs text-slate-600">Hotline / Zalo Chuyên viên Dịch vụ:</p>
            <div class="flex items-center justify-between">
              <span class="text-2xl font-black text-brand-green">0983.267.889</span>
              <button onclick="copyHotline()" id="copyPhoneBtn"
                class="px-3 py-1.5 rounded-lg bg-brand-green text-white text-xs font-bold hover:bg-brand-greenDark transition">
                Sao chép số
              </button>
            </div>
          </div>

          <form onsubmit="submitQuickCallback(event)" class="space-y-3">
            <p class="text-xs font-bold text-slate-700">Hoặc để lại số điện thoại để chuyên viên gọi lại sau 3 phút:</p>
            <input type="text" required placeholder="Họ và tên của chị / quý khách"
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-brand-green" />
            <input type="tel" required placeholder="Số điện thoại / Zalo nhận báo giá"
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-brand-green" />
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition">
              Yêu Cầu Gọi Lại Ngay
            </button>
          </form>
        </div>
      `);
    }

    function copyHotline() {
      const temp = document.createElement('input');
      temp.value = '0983267889';
      document.body.appendChild(temp);
      temp.select();
      document.execCommand('copy');
      document.body.removeChild(temp);
      document.getElementById('copyPhoneBtn').textContent = 'Đã sao chép ✓';
    }

    function submitQuickCallback(e) {
      e.preventDefault();
      showModal(`
        <div class="p-8 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="check-circle-2" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Tiếp Nhận Yêu Cầu!</h3>
          <p class="text-sm text-slate-600">Chuyên viên điều hành tại Phú Quốc sẽ liên hệ Zalo/Điện thoại cho chị trong vòng <strong>3 phút</strong>.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button>
        </div>
      `);
    }

    // Hotel Booking Modal
    function openHotelBookingModal(hotelId) {
      const hotel = HOTELS_DATA.find(h => h.id === hotelId);
      window._activeHotel = hotel;

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Giữ phòng quỹ đại lý cấp 1</span>
              <h3 class="font-extrabold text-lg text-slate-900">${hotel.name}</h3>
              <p class="text-xs text-slate-500">${hotel.roomType}</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <form onsubmit="confirmHotelBooking(event)" class="space-y-3.5">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày nhận phòng</label>
                <input type="date" id="hbCheckIn" value="2026-12-20" onchange="recalcHotelModal()" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày trả phòng</label>
                <input type="date" id="hbCheckOut" value="2026-12-22" onchange="recalcHotelModal()" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số phòng</label>
                <input type="number" id="hbRooms" min="1" max="10" value="1" onchange="recalcHotelModal()"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Người lớn</label>
                <input type="number" min="1" max="20" value="2"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Trẻ em</label>
                <input type="number" min="0" max="10" value="0"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên khách đặt</label>
                <input type="text" id="hbGuestName" required placeholder="Nguyễn Thị Lan"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo</label>
                <input type="tel" id="hbGuestPhone" required placeholder="0909xxxxxx"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div id="hbTotalBox" class="bg-brand-greenLight/70 border border-emerald-200 rounded-xl p-4 flex items-center justify-between">
              <div>
                <span class="text-xs text-slate-600 block">Tạm tính (<strong id="hbNightsText">2 đêm</strong> &times; <strong id="hbRoomsText">1 phòng</strong>)</span>
                <span class="text-[11px] text-brand-green font-semibold">Đã bao gồm ăn sáng & thuế phí</span>
              </div>
              <span id="hbTotalPrice" class="text-xl font-black text-brand-orange">${formatPrice(hotel.priceVND * 2)}</span>
            </div>

            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Xác Nhận Giữ Phòng Giá Tốt
            </button>
          </form>
        </div>
      `);
    }

    function recalcHotelModal() {
      const hotel = window._activeHotel;
      const d1 = new Date(document.getElementById('hbCheckIn').value);
      const d2 = new Date(document.getElementById('hbCheckOut').value);
      const rooms = Math.max(1, Number(document.getElementById('hbRooms').value || 1));
      let nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
      if (isNaN(nights) || nights < 1) nights = 1;

      document.getElementById('hbNightsText').textContent = nights + ' đêm';
      document.getElementById('hbRoomsText').textContent = rooms + ' phòng';
      document.getElementById('hbTotalPrice').textContent = formatPrice(hotel.priceVND * nights * rooms);
    }

    function confirmHotelBooking(e) {
      e.preventDefault();
      const code = 'RT-HT' + Math.floor(100000 + Math.random() * 900000);
      const name = document.getElementById('hbGuestName').value;
      const total = document.getElementById('hbTotalPrice').textContent;
      showModal(`
        <div class="p-7 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="badge-check" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Giữ Quỹ Phòng Thành Công!</h3>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-left text-xs space-y-1.5">
            <p>Mã giữ phòng: <strong class="text-brand-green text-sm">${code}</strong></p>
            <p>Khách hàng: <strong>${name}</strong></p>
            <p>Khách sạn: <strong>${window._activeHotel.name}</strong></p>
            <p>Tổng thanh toán: <strong class="text-brand-orange">${total}</strong></p>
          </div>
          <p class="text-xs text-slate-500">Bộ phận booking Rooty Trip đã gửi xác nhận quỹ phòng qua Zalo và sẽ liên hệ hoàn tất thủ tục nhận phòng cho chị.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Hoàn Tất</button>
        </div>
      `);
    }

    // Flight Hold Modal (Generates 6-char PNR + 10% Island Tour Voucher)
    function openFlightHoldModal(flightId, baseFareVND) {
      const flight = FLIGHTS_DATA.find(f => f.id === flightId);
      const pax = state.flightSearch.passengers;
      window._activeFlight = { flight, baseFareVND, pax };

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-orange">Giữ chỗ chính hãng 24h miễn phí</span>
              <h3 class="font-extrabold text-lg text-slate-900">${flight.airline} (${flight.code})</h3>
              <p class="text-xs text-slate-500">${AIRPORTS[flight.origin]} → Phú Quốc (PQC) &bull; ${pax} hành khách</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <form onsubmit="confirmFlightHold(event)" class="space-y-3.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên hành khách đại diện (Không dấu như CCCD/Hộ chiếu)</label>
              <input type="text" id="flPaxName" required placeholder="NGUYEN THI LAN"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm uppercase font-semibold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo nhận mã PNR</label>
              <input type="tel" id="flPaxPhone" required placeholder="0983xxxxxx"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Mua thêm hành lý ký gửi (Tùy chọn)</label>
              <select id="flExtraBag" onchange="recalcFlightModal()"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                <option value="0">Giữ nguyên hành lý tiêu chuẩn (${formatPrice(0)})</option>
                <option value="220000">Thêm gói +15kg ký gửi (+${formatPrice(220000)})</option>
                <option value="340000">Thêm gói +23kg ký gửi (+${formatPrice(340000)})</option>
              </select>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-between">
              <span class="text-xs font-bold text-slate-700">Tổng giá giữ chỗ (${pax} khách):</span>
              <span id="flTotalDisplay" class="text-xl font-black text-brand-orange">${formatPrice(baseFareVND * pax)}</span>
            </div>

            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-extrabold text-sm shadow transition">
              Xuất Mã Giữ Chỗ PNR Ngay
            </button>
          </form>
        </div>
      `);
    }

    function recalcFlightModal() {
      const { baseFareVND, pax } = window._activeFlight;
      const bagFee = Number(document.getElementById('flExtraBag').value || 0);
      document.getElementById('flTotalDisplay').textContent = formatPrice((baseFareVND + bagFee) * pax);
    }

    function confirmFlightHold(e) {
      e.preventDefault();
      const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
      let pnr = '';
      for (let i = 0; i < 6; i++) pnr += chars.charAt(Math.floor(Math.random() * chars.length));

      const paxName = document.getElementById('flPaxName').value.toUpperCase();
      const total = document.getElementById('flTotalDisplay').textContent;

      showModal(`
        <div class="p-6 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="ticket-check" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Giữ Chỗ Vé Máy Bay Thành Công!</h3>
          <div class="bg-slate-900 text-white rounded-2xl p-4 space-y-1">
            <span class="text-[11px] uppercase tracking-wider text-slate-400">Mã Đặt Chỗ Hãng (PNR)</span>
            <div class="text-3xl font-black tracking-widest text-amber-300">${pnr}</div>
            <p class="text-xs text-emerald-300">Hiệu lực giữ giá trong 24 giờ &bull; Tổng vé: ${total}</p>
          </div>
          <div class="bg-brand-orangeLight border border-orange-200 rounded-xl p-3.5 text-left">
            <span class="text-xs font-extrabold text-brand-orange block">🎁 Quà Tặng Kèm Khi Giữ Vé Tại Rooty Trip:</span>
            <p class="text-xs text-slate-700 mt-1">Mã ưu đãi <strong>ROOTYFLY10</strong> — Giảm ngay <strong>10%</strong> khi đặt Tour Cano 4 Đảo hoặc Xe đón sân bay Phú Quốc cho hành khách <strong>${paxName}</strong>.</p>
          </div>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng & Lưu Mã PNR</button>
        </div>
      `);
    }

    // Vehicle Booking Modal
    function openVehicleBookingModal() {
      const calc = state.calcState;
      const activeGroup = VEHICLE_PRICING[calc.category];
      const activeRoute = activeGroup.routes[calc.routeId];
      const seatObj = activeGroup.seats.find(s => s.id === calc.seatType);
      const totalVND = activeRoute.prices[calc.seatType] * calc.days;

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Điều xe trực tiếp tại Phú Quốc</span>
              <h3 class="font-extrabold text-lg text-slate-900">Xác Nhận Đặt Xe / Cano</h3>
              <p class="text-xs text-slate-500">${activeRoute.name}</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs space-y-1">
            <p>Phương tiện: <strong>${seatObj.label}</strong></p>
            <p>Thời lượng: <strong>${calc.days} ${activeGroup.unitLabel}</strong></p>
            <p>Tổng cước trọn gói: <strong class="text-base text-brand-orange">${formatPrice(totalVND)}</strong></p>
          </div>

          <form onsubmit="confirmVehicleBooking(event)" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày & Giờ đón</label>
                <input type="datetime-local" value="2026-12-20T09:30" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-medium" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Điểm đón (Mã chuyến bay / Tên KS)</label>
                <input type="text" required placeholder="VD: Chuyến VN1823 / KS Seashells"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên người đặt</label>
                <input type="text" id="vhGuestName" required placeholder="Nguyễn Thị Lan"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo</label>
                <input type="tel" required placeholder="0983xxxxxx"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
            </div>
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Hoàn Tất Đặt Xe Ngay
            </button>
          </form>
        </div>
      `);
    }

    function confirmVehicleBooking(e) {
      e.preventDefault();
      const guestName = document.getElementById('vhGuestName').value;
      const code = 'RT-XE' + Math.floor(10000 + Math.random() * 90000);
      showModal(`
        <div class="p-7 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="car-front" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Lên Lịch Điều Xe Thành Công!</h3>
          <p class="text-xs text-slate-600">Mã điều xe: <strong class="text-brand-green">${code}</strong> &bull; Khách hàng: <strong>${guestName}</strong></p>
          <p class="text-xs text-slate-500">Đội điều hành xe Rooty Trip tại Phú Quốc sẽ gửi thông tin biển số xe và số điện thoại tài xế qua Zalo trước giờ đón.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button>
        </div>
      `);
    }

    // Combo 3N2D Booking Modal
    function openComboBookingModal() {
      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-orange">Ưu đãi tiết kiệm 25%</span>
              <h3 class="font-extrabold text-lg text-slate-900">Đặt Combo Phú Quốc 3N2Đ Trọn Gói</h3>
              <p class="text-xs text-slate-500">Resort 5* + Vé máy bay khứ hồi + Đưa đón sân bay 2 chiều</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>
          <form onsubmit="submitQuickCallback(event)" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Khởi hành từ</label>
                <select class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                  <option>TP. Hồ Chí Minh (SGN)</option>
                  <option>Hà Nội (HAN)</option>
                  <option>Cần Thơ (VCA)</option>
                  <option>Đà Nẵng (DAD)</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số khách dự kiến</label>
                <input type="number" min="2" value="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên liên hệ</label>
              <input type="text" required placeholder="Nguyễn Thị Lan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo nhận lịch bay & báo giá</label>
              <input type="tel" required placeholder="0983xxxxxx" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
            </div>
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Nhận Tư Vấn & Giữ Suất Combo 3N2Đ
            </button>
          </form>
        </div>
      `);
    }

    // Banner & Category Image Customizer Modal (URL or Local File Upload)
    function openBannerMediaModal(focusTarget = 'heroMain') {
      const m = state.mediaAssets;
      const items = [
        { key: 'heroMain', label: 'Ảnh nền Banner Tổng Quan (/dich-vu)', url: m.heroMain },
        { key: 'hotelsCard', label: 'Ảnh Danh mục 1: Khách sạn & Resort', url: m.hotelsCard },
        { key: 'flightsCard', label: 'Ảnh Danh mục 2: Vé máy bay Phú Quốc', url: m.flightsCard },
        { key: 'vehiclesCard', label: 'Ảnh Danh mục 3: Thuê xe & Cano', url: m.vehiclesCard }
      ];

      showModal(`
        <div class="p-6 space-y-4 max-h-[88vh] overflow-y-auto">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Tùy chỉnh giao diện trực quan</span>
              <h3 class="font-extrabold text-lg text-slate-900">Chèn / Thay Ảnh Banner & Danh Mục</h3>
              <p class="text-xs text-slate-500">Chị có thể dán link ảnh trực tuyến hoặc chọn tệp ảnh từ máy tính để xem thử ngay.</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="space-y-4">
            ${items.map(it => `
              <div class="p-3.5 rounded-2xl border ${focusTarget === it.key ? 'border-brand-orange bg-brand-orangeLight/30' : 'border-slate-200 bg-slate-50/60'} space-y-2.5">
                <div class="flex items-center justify-between gap-3">
                  <label class="text-xs font-extrabold text-slate-800">${it.label}</label>
                  <img id="preview_${it.key}" src="${it.url}" alt="${it.label}"
                       class="w-16 h-10 rounded-lg object-cover border border-slate-300 shrink-0" />
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                  <input type="url" id="inputUrl_${it.key}" value="${it.url}"
                    oninput="previewMediaUrl('${it.key}', this.value)"
                    placeholder="Dán đường dẫn ảnh (https://...)"
                    class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs focus:outline-none focus:border-brand-green" />
                  <label class="shrink-0 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-xs font-bold text-slate-700 cursor-pointer transition">
                    <i data-lucide="upload" class="w-3.5 h-3.5 text-brand-green"></i> Chọn ảnh máy tính
                    <input type="file" accept="image/*" class="hidden" onchange="handleLocalImageUpload('${it.key}', this)" />
                  </label>
                </div>
              </div>
            `).join('')}
          </div>

          <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100">
            <button type="button" onclick="resetDefaultMedia()"
              class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-100">
              Khôi phục ảnh mặc định
            </button>
            <button type="button" onclick="saveBannerMediaChanges()"
              class="px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-extrabold text-xs sm:text-sm shadow transition">
              Áp Dụng Hình Ảnh Mới
            </button>
          </div>
        </div>
      `);
    }

    function previewMediaUrl(key, url) {
      const img = document.getElementById('preview_' + key);
      if (img && url.trim()) img.src = url.trim();
    }

    function handleLocalImageUpload(key, inputEl) {
      const file = inputEl.files && inputEl.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (e) {
        const dataUrl = e.target.result;
        document.getElementById('inputUrl_' + key).value = dataUrl;
        const img = document.getElementById('preview_' + key);
        if (img) img.src = dataUrl;
      };
      reader.readAsDataURL(file);
    }

    function saveBannerMediaChanges() {
      ['heroMain', 'hotelsCard', 'flightsCard', 'vehiclesCard'].forEach(key => {
        const val = document.getElementById('inputUrl_' + key).value.trim();
        if (val) state.mediaAssets[key] = val;
      });
      closeModal();
      renderApp();
    }

    function resetDefaultMedia() {
      state.mediaAssets = { ...DEFAULT_MEDIA };
      closeModal();
      renderApp();
    }

    // Close modal when clicking backdrop
    document.getElementById('globalModal').addEventListener('click', function (e) {
      if (e.target === this) closeModal();
    });

    // Initial boot
    window.addEventListener('DOMContentLoaded', () => {
      syncCurrency();
      navigateTo('overview');
    });
  