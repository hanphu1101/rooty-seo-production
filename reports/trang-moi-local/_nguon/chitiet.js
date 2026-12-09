
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              primary: '#32685B',
              hover: '#254F45',
              soft: '#EDF5F3',
              border: '#C2DDD6',
              accent: '#E16516',
              accentHover: '#C4530E',
              cream: '#FFF1E5',
              creamBorder: '#FCD9BD'
            },
            ink: {
              DEFAULT: '#0F172A',
              body: '#475569',
              muted: '#64748B',
              light: '#94A3B8'
            },
            surface: {
              DEFAULT: '#FFFFFF',
              alt: '#F8FAFC',
              line: '#E2E8F0'
            }
          },
          fontFamily: {
            heading: ['"Plus Jakarta Sans"', 'sans-serif'],
            sans: ['"Inter"', 'sans-serif']
          },
          boxShadow: {
            'card': '0 4px 20px -2px rgba(15, 23, 42, 0.05)',
            'widget': '0 16px 40px -10px rgba(50, 104, 91, 0.16)',
            'cta': '0 10px 25px -5px rgba(50, 104, 91, 0.35)'
          }
        }
      }
    };
  

    // 1. DỮ LIỆU TRẢI NGHIỆM MỞ RỘNG TẠI ĐẢO
    const SEAWALKER_SERVICES = [
      { id: 'sw-exp', name: 'Mũ trải nghiệm 10p', listPrice: 1250000, price: 1000000, unit: 'khách' },
      { id: 'sw-std', name: 'Mũ tiêu chuẩn 15p + Media', listPrice: 1550000, price: 1240000, unit: 'khách' },
      { id: 'sw-vip', name: 'Mũ VIP 20p + Media', listPrice: 1850000, price: 1480000, unit: 'khách' },
      { id: 'scuba-34', name: 'Lặn bình khí 3–4m 20p + Media', listPrice: 1400000, price: 1120000, unit: 'khách' }
    ];

    const WATERSPORT_SERVICES = [
      { id: 'ws-para1', name: 'Dù bay đơn', listPrice: 950000, price: 800000, unit: 'lượt' },
      { id: 'ws-para2', name: 'Dù bay đôi', listPrice: 1750000, price: 1500000, unit: 'lượt' },
      { id: 'ws-banana', name: 'Phao chuối (/nhóm)', listPrice: 1100000, price: 900000, unit: 'nhóm' },
      { id: 'ws-sofa', name: 'Phao sofa (/nhóm)', listPrice: 1200000, price: 950000, unit: 'nhóm' },
      { id: 'ws-jetski', name: 'Moto nước Jetski 15p', listPrice: 900000, price: 750000, unit: 'lượt' }
    ];

    // 2. DỮ LIỆU KHU VỰC ĐÓN / TRẢ KHÁCH
    const PICKUP_ZONES = {
      'std-main': {
        group: 'standard',
        label: 'Dương Đông / Bãi Trường / An Thới / Sunset Town / Bãi Kem',
        groupSurcharge: 0,
        note: '* Xe đón tận sảnh khách sạn từ 07:30 – 08:30 (Không phụ thu).'
      },
      'std-airport': {
        group: 'standard',
        label: 'Sân bay Phú Quốc',
        groupSurcharge: 0,
        note: '* Đón tại Sân bay Phú Quốc — Không phụ thu (0đ).'
      },
      'std-suoida': {
        group: 'standard',
        label: 'Suối Đá / Suối Đá Bàn',
        groupSurcharge: 0,
        note: '* Đón tại khu vực Suối Đá / Suối Đá Bàn tuyến chính — Không phụ thu (0đ).'
      },
      'std-premier': {
        group: 'standard',
        label: 'Premier Village',
        groupSurcharge: 0,
        note: '* Đón tại Premier Village — Không phụ thu (0đ).'
      },
      'std-onglang': {
        group: 'standard',
        label: 'Ông Lang / Cửa Cạn',
        groupSurcharge: 0,
        note: '* Đón tại Ông Lang / Cửa Cạn — Không phụ thu (0đ).'
      },
      'std-vinpearl': {
        group: 'standard',
        label: 'Vũng Bầu → Vinpearl',
        groupSurcharge: 0,
        note: '* Đón tuyến Vũng Bầu → Vinpearl — Không phụ thu (0đ).'
      },
      'out-daiduc': {
        group: 'outside',
        label: 'Bánh Xèo Đại Đức',
        groupSurcharge: 100000,
        note: '* Phụ thu đón ngoài khu vực: +100.000đ / nhóm (áp dụng Tour Ghép G4; VIP V4 miễn phí).'
      },
      'out-cuaduong': {
        group: 'outside',
        label: 'UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn ngoài tuyến',
        groupSurcharge: 200000,
        note: '* Phụ thu đón ngoài khu vực: +200.000đ / nhóm (áp dụng Tour Ghép G4; VIP V4 miễn phí).'
      },
      'out-hamninh': {
        group: 'outside',
        label: 'Hàm Ninh - Cây Sao',
        groupSurcharge: 200000,
        note: '* Phụ thu đón ngoài khu vực: +200.000đ / nhóm (áp dụng Tour Ghép G4; VIP V4 miễn phí).'
      },
      'self-port': {
        group: 'self',
        label: 'Tự túc tập trung tại Cảng An Thới (Không dùng xe đưa đón)',
        groupSurcharge: 0,
        note: ''
      }
    };

    // 3. CẤU HÌNH CMS 3 TẦNG QUY TẮC (ĐỒNG BỘ QUA LOCALSTORAGE)
    const CMS_STORAGE_KEY = 'rootytrip_g4_v4_cms_v2';

    function createDefaultCmsState() {
      return {
        tier1: {
          g4ListAdult: 800000,
          g4Disc1to4: 100000,
          g4Disc5Plus: 150000,
          cutoffHour: 15
        },
        seasons: [
          {
            id: 's-aug-oct',
            name: 'Mùa Hè & Thu tiêu chuẩn (01/08 – 24/10)',
            start: '2026-08-01',
            end: '2026-10-24',
            adultSalePrice: 700000,
            active: true
          },
          {
            id: 's-late-oct',
            name: 'Cao điểm cuối tháng 10 (25/10 – 30/10)',
            start: '2026-10-25',
            end: '2026-10-30',
            adultSalePrice: 800000,
            active: true
          }
        ],
        holidays: [
          {
            id: 'h-hung-vuong',
            name: 'Giỗ Tổ Hùng Vương',
            start: '2026-04-26',
            end: '2026-04-26',
            surchargePct: 20,
            active: true
          },
          {
            id: 'h-30-4',
            name: 'Lễ 30/4 – 1/5',
            start: '2026-04-30',
            end: '2026-05-03',
            surchargePct: 20,
            active: true
          },
          {
            id: 'h-2-9',
            name: 'Quốc khánh 2/9',
            start: '2026-09-02',
            end: '2026-09-03',
            surchargePct: 20,
            active: true
          },
          {
            id: 'h-noel-ny',
            name: 'Giáng Sinh & Tết Dương lịch',
            start: '2026-12-24',
            end: '2027-01-02',
            surchargePct: 20,
            active: true
          },
          {
            id: 'h-tet-2027',
            name: 'Tết Nguyên Đán 2027',
            start: '2027-02-05',
            end: '2027-02-12',
            surchargePct: 20,
            active: true
          }
        ]
      };
    }

    function loadCmsState() {
      try {
        const raw = localStorage.getItem(CMS_STORAGE_KEY);
        if (raw) {
          const parsed = JSON.parse(raw);
          if (parsed && parsed.tier1 && Array.isArray(parsed.seasons) && Array.isArray(parsed.holidays)) {
            return parsed;
          }
        }
      } catch (e) {}
      return createDefaultCmsState();
    }

    function persistCmsState() {
      try {
        localStorage.setItem(CMS_STORAGE_KEY, JSON.stringify(cmsState));
      } catch (e) {}
    }

    let cmsState = loadCmsState();

    function resolveDatePricingRules(isoDateStr) {
      const activeSeason = cmsState.seasons.find(
        s => s.active && isoDateStr >= s.start && isoDateStr <= s.end
      ) || null;

      const activeHoliday = cmsState.holidays.find(
        h => h.active && isoDateStr >= h.start && isoDateStr <= h.end
      ) || null;

      let baseAdult1to4 = cmsState.tier1.g4ListAdult - cmsState.tier1.g4Disc1to4;
      if (activeSeason) {
        baseAdult1to4 = activeSeason.adultSalePrice;
      }

      const extra5PlusDiscount = Math.max(0, cmsState.tier1.g4Disc5Plus - cmsState.tier1.g4Disc1to4);
      const baseAdult5Plus = Math.max(0, baseAdult1to4 - extra5PlusDiscount);

      const holidayMultiplier = activeHoliday ? (1 + activeHoliday.surchargePct / 100) : 1;
      const finalAdult1to4 = Math.round(baseAdult1to4 * holidayMultiplier);
      const finalAdult5Plus = Math.round(baseAdult5Plus * holidayMultiplier);

      return {
        activeSeason,
        activeHoliday,
        baseAdult1to4,
        baseAdult5Plus,
        holidayMultiplier,
        finalAdult1to4,
        finalAdult5Plus
      };
    }

    // 4. QUY ĐỔI ĐA TIỀN TỆ & GALLERY
    const GALLERY_IMAGES = [
      {
        url: 'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=1200&q=85',
        caption: 'Hòn Móng Tay — Thiên đường biển xanh Nam Đảo Phú Quốc'
      },
      {
        url: 'https://images.unsplash.com/photo-1540202404-a2f29016b523?auto=format&fit=crop&w=1000&q=85',
        caption: 'Tặng 100% ảnh máy cơ & video Flycam trên ván SUP'
      },
      {
        url: 'https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=1000&q=85',
        caption: 'Lặn ngắm san hô tự nhiên ở độ sâu 1m–3m tại Hòn Gầm Ghì'
      },
      {
        url: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=85',
        caption: 'Hòn Mây Rút & Bữa trưa hải sản 8 món tươi ngon trên đảo'
      }
    ];

    let lightboxIndex = 0;
    let simulatedAfter15 = false;

    let bookingState = {
      mode: 'group',        // 'group' (G4) | 'private' (V4)
      adult: 2,
      child: 0,
      infant: 0,
      pickupKey: 'std-main',
      luggageSeats: 0,
      vipGuideMode: 'vn',   // 'vn' | 'none' | 'en' | 'zh' | 'ko' | 'other'
      addons: {},
      returningVerified: false,
      returningCode: '',
      isDateBlocked: false,
      activeSeason: null,
      activeHoliday: null
    };

    // 5. CHUYỂN ĐỔI CHẾ ĐỘ KHÁCH HÀNG <-> CMS QUẢN TRỊ GIÁ
    function switchAppMode(mode) {
      const sfView = document.getElementById('view-storefront');
      const cmsView = document.getElementById('view-cms');
      const btnSf = document.getElementById('tab-mode-storefront');
      const btnCms = document.getElementById('tab-mode-cms');

      if (mode === 'cms') {
        sfView.classList.add('hidden');
        cmsView.classList.remove('hidden');
        btnCms.className = 'px-3.5 py-1.5 rounded-lg bg-brand-primary text-white font-heading font-bold text-xs flex items-center gap-1.5 shadow-xs transition-all';
        btnSf.className = 'px-3.5 py-1.5 rounded-lg text-gray-300 hover:text-white font-heading font-semibold text-xs flex items-center gap-1.5 transition-all';
        syncTier1InputsFromState();
        renderCmsLists();
        renderCmsCalendar();
      } else {
        cmsView.classList.add('hidden');
        sfView.classList.remove('hidden');
        btnSf.className = 'px-3.5 py-1.5 rounded-lg bg-brand-primary text-white font-heading font-bold text-xs flex items-center gap-1.5 shadow-xs transition-all';
        btnCms.className = 'px-3.5 py-1.5 rounded-lg text-gray-300 hover:text-white font-heading font-semibold text-xs flex items-center gap-1.5 transition-all';
        handleDateChange();
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // 6. LOGIC GIỜ VIỆT NAM (GMT+7) & CUT-OFF 15H00 NGÀY N-1
    function getVietnamTimeInfo() {
      const now = new Date();
      const utcMs = now.getTime() + now.getTimezoneOffset() * 60000;
      const vnDateObj = new Date(utcMs + 7 * 3600000);
      const cutoffHour = cmsState.tier1.cutoffHour || 15;

      let hours = vnDateObj.getHours();
      let minutes = vnDateObj.getMinutes();

      if (simulatedAfter15 === false) {
        hours = Math.min(hours, cutoffHour - 1);
        if (hours < 8) hours = 13;
      } else if (simulatedAfter15 === true) {
        hours = cutoffHour;
        minutes = 15;
      }

      const isAfterCutoff = hours >= cutoffHour;
      const hh = String(hours).padStart(2, '0');
      const mm = String(minutes).padStart(2, '0');

      const todayStr = formatIsoDate(vnDateObj);
      const tomorrowObj = new Date(vnDateObj.getTime() + 86400000);
      const tomorrowStr = formatIsoDate(tomorrowObj);
      const dayAfterObj = new Date(vnDateObj.getTime() + 2 * 86400000);
      const dayAfterStr = formatIsoDate(dayAfterObj);

      const earliestValidStr = isAfterCutoff ? dayAfterStr : tomorrowStr;

      return {
        clockText: `${hh}:${mm}`,
        cutoffHour,
        isAfterCutoff,
        todayStr,
        tomorrowStr,
        dayAfterStr,
        earliestValidStr
      };
    }

    function formatIsoDate(d) {
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${y}-${m}-${day}`;
    }

    function formatDisplayDateVN(isoStr) {
      if (!isoStr || isoStr.length < 10) return isoStr;
      const [y, m, d] = isoStr.split('-');
      return `${d}/${m}/${y}`;
    }

    function setSimulatedCutoff(after15) {
      simulatedAfter15 = after15;
      const vnInfo = getVietnamTimeInfo();
      const dateInput = document.getElementById('bk-date');
      if (dateInput) {
        dateInput.min = vnInfo.earliestValidStr;
        dateInput.value = vnInfo.earliestValidStr;
      }
      handleDateChange();
      showToast(
        after15
          ? `Mô phỏng sau ${vnInfo.cutoffHour}h00 (${vnInfo.clockText} VN): Khóa ngày mai (${formatDisplayDateVN(vnInfo.tomorrowStr)}), tự chuyển sang ${formatDisplayDateVN(vnInfo.dayAfterStr)}!`
          : `Mô phỏng trước ${vnInfo.cutoffHour}h00 (${vnInfo.clockText} VN): Mở đặt online cho ngày mai (${formatDisplayDateVN(vnInfo.tomorrowStr)})!`
      );
    }

    function resetToEarliestValidDate() {
      const vnInfo = getVietnamTimeInfo();
      const dateInput = document.getElementById('bk-date');
      if (dateInput) {
        dateInput.min = vnInfo.earliestValidStr;
        dateInput.value = vnInfo.earliestValidStr;
      }
      handleDateChange();
    }

    function handleDateChange() {
      const vnInfo = getVietnamTimeInfo();
      const dateInput = document.getElementById('bk-date');
      const selectedDate = dateInput ? dateInput.value : vnInfo.earliestValidStr;

      if (dateInput) {
        dateInput.min = vnInfo.earliestValidStr;
      }

      const topClock = document.getElementById('topbar-vn-clock');
      if (topClock) {
        topClock.textContent = `Giờ VN (GMT+7): ${vnInfo.clockText} · Chốt đơn ${vnInfo.cutoffHour}h00`;
      }

      const clockBadge = document.getElementById('vn-clock-badge');
      if (clockBadge) {
        clockBadge.textContent = `Giờ VN: ${vnInfo.clockText} · Chốt ${vnInfo.cutoffHour}h00`;
      }

      const simBeforeBtn = document.getElementById('sim-before-btn');
      const simAfterBtn = document.getElementById('sim-after-btn');
      if (simBeforeBtn && simAfterBtn) {
        simBeforeBtn.className = simulatedAfter15 === false
          ? 'px-1.5 py-0.5 rounded border border-brand-primary bg-brand-soft text-[10px] font-heading font-bold text-brand-primary'
          : 'px-1.5 py-0.5 rounded border border-surface-line bg-white hover:border-brand-primary text-[10px] font-heading font-semibold text-ink-muted';
        simAfterBtn.className = simulatedAfter15 === true
          ? 'px-1.5 py-0.5 rounded border border-brand-primary bg-brand-soft text-[10px] font-heading font-bold text-brand-primary'
          : 'px-1.5 py-0.5 rounded border border-surface-line bg-white hover:border-brand-primary text-[10px] font-heading font-semibold text-ink-muted';
      }

      const cutoffText = document.getElementById('cutoff-status-text');
      if (cutoffText) {
        if (vnInfo.isAfterCutoff) {
          cutoffText.className = 'leading-snug text-brand-accent font-medium';
          cutoffText.innerHTML = `⏱ Đã qua ${vnInfo.cutoffHour}h00 hôm nay: Khóa ngày mai (${formatDisplayDateVN(vnInfo.tomorrowStr)}), mở từ <strong>${formatDisplayDateVN(vnInfo.earliestValidStr)}</strong>.`;
        } else {
          cutoffText.className = 'leading-snug text-brand-primary font-medium';
          cutoffText.innerHTML = `✓ Còn nhận đặt online cho ngày mai (${formatDisplayDateVN(vnInfo.tomorrowStr)}) đến trước <strong>${vnInfo.cutoffHour}h00 hôm nay</strong>.`;
        }
      }

      const isBlocked = !selectedDate || selectedDate < vnInfo.earliestValidStr;
      bookingState.isDateBlocked = isBlocked;

      const blockedAlert = document.getElementById('date-blocked-alert');
      const blockedReason = document.getElementById('date-blocked-reason');
      const submitBtn = document.getElementById('btn-submit-booking');

      if (isBlocked) {
        blockedAlert.classList.remove('hidden');
        if (selectedDate === vnInfo.tomorrowStr && vnInfo.isAfterCutoff) {
          blockedReason.innerHTML = `Hiện tại đã qua <strong>${vnInfo.cutoffHour}h00 ngày hôm nay (${formatDisplayDateVN(vnInfo.todayStr)})</strong> nên hệ thống khóa đặt online cho ngày <strong>${formatDisplayDateVN(vnInfo.tomorrowStr)}</strong>. Vui lòng chọn từ <strong>${formatDisplayDateVN(vnInfo.earliestValidStr)}</strong> hoặc liên hệ CSKH.`;
        } else {
          blockedReason.innerHTML = `Ngày <strong>${formatDisplayDateVN(selectedDate)}</strong> không thể đặt online (hệ thống chốt đặt trước <strong>${vnInfo.cutoffHour}h00 ngày N-1</strong>).`;
        }
        submitBtn.disabled = true;
        submitBtn.className = 'w-full bg-gray-300 text-gray-500 cursor-not-allowed font-heading font-extrabold text-sm py-3.5 px-5 rounded-xl flex items-center justify-center gap-2';
      } else {
        blockedAlert.classList.add('hidden');
        submitBtn.disabled = false;
        submitBtn.className = 'w-full bg-brand-primary hover:bg-brand-hover text-white font-heading font-extrabold text-sm py-3.5 px-5 rounded-xl shadow-cta transition-all flex items-center justify-center gap-2';
      }

      const rules = resolveDatePricingRules(selectedDate);
      bookingState.activeSeason = rules.activeSeason;
      bookingState.activeHoliday = rules.activeHoliday;

      const seasonPill = document.getElementById('season-rate-pill');
      if (seasonPill) {
        if (rules.activeSeason) {
          seasonPill.classList.remove('hidden');
          seasonPill.textContent = `📅 ${rules.activeSeason.name}: ${formatMoney(rules.activeSeason.adultSalePrice)}/NL`;
        } else {
          seasonPill.classList.add('hidden');
        }
      }

      const holidayBanner = document.getElementById('holiday-banner');
      const holidayBannerText = document.getElementById('holiday-banner-text');
      const holidayMultBadge = document.getElementById('holiday-mult-badge');

      if (rules.activeHoliday) {
        holidayBanner.classList.remove('hidden');
        holidayBannerText.textContent = `🎉 ${rules.activeHoliday.name}: Phụ thu +${rules.activeHoliday.surchargePct}% sau ưu đãi`;
        if (holidayMultBadge) {
          holidayMultBadge.textContent = `+${rules.activeHoliday.surchargePct}%`;
        }
      } else {
        holidayBanner.classList.add('hidden');
      }

      recalculateBooking();
    }

    // 7. TIỀN TỆ & TRẢI NGHIỆM MỞ RỘNG TẠI ĐẢO
    function formatMoney(vndAmount) {
      return window.RootyLocale.money(vndAmount);
    }

    function setCurrency(code) {
      window.RootyLocale.setCurrency(code);
    }

    function syncCurrencyButtons() {
      for (const button of document.querySelectorAll('button[id^="cur-"]')) {
        const active = button.id === 'cur-' + window.RootyLocale.currency;
        button.className = active
          ? 'px-2 py-0.5 rounded bg-brand-primary text-white'
          : 'px-1.5 py-0.5 rounded text-ink-muted hover:text-ink';
        button.setAttribute('aria-pressed', String(active));
      }
    }

    window.addEventListener('rooty:locale', () => {
      syncCurrencyButtons();
      recalculateBooking();
    });

    function renderWidgetAddons() {
      const wSw = document.getElementById('widget-seawalker-list');
      if (wSw) {
        wSw.innerHTML = SEAWALKER_SERVICES.map(s => `
          <div id="w-row-${s.id}" class="flex items-center justify-between gap-2 p-2 rounded-xl border border-transparent transition-colors">
            <div class="min-w-0">
              <div class="font-semibold text-ink truncate">${s.name}</div>
              <div class="text-[10.5px] text-brand-accent font-bold">${s.price.toLocaleString('vi-VN')}đ/${s.unit} <span class="text-ink-light line-through font-normal">${s.listPrice.toLocaleString('vi-VN')}đ</span></div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" onclick="updateAddonQty('${s.id}', -1)" class="w-6 h-6 rounded-lg bg-surface-alt border border-surface-line hover:border-brand-primary font-bold">−</button>
              <span id="w-qty-${s.id}" class="w-4 text-center font-heading font-extrabold text-ink">0</span>
              <button type="button" onclick="updateAddonQty('${s.id}', 1)" class="w-6 h-6 rounded-lg bg-surface-alt border border-surface-line hover:border-brand-primary font-bold">+</button>
            </div>
          </div>
        `).join('');
      }

      const wWs = document.getElementById('widget-watersports-list');
      if (wWs) {
        wWs.innerHTML = WATERSPORT_SERVICES.map(s => `
          <div id="w-row-${s.id}" class="flex items-center justify-between gap-2 p-2 rounded-xl border border-transparent transition-colors">
            <div class="min-w-0">
              <div class="font-semibold text-ink truncate">${s.name}</div>
              <div class="text-[10.5px] text-brand-accent font-bold">${s.price.toLocaleString('vi-VN')}đ/${s.unit} <span class="text-ink-light line-through font-normal">${s.listPrice.toLocaleString('vi-VN')}đ</span></div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" onclick="updateAddonQty('${s.id}', -1)" class="w-6 h-6 rounded-lg bg-surface-alt border border-surface-line hover:border-brand-primary font-bold">−</button>
              <span id="w-qty-${s.id}" class="w-4 text-center font-heading font-extrabold text-ink">0</span>
              <button type="button" onclick="updateAddonQty('${s.id}', 1)" class="w-6 h-6 rounded-lg bg-surface-alt border border-surface-line hover:border-brand-primary font-bold">+</button>
            </div>
          </div>
        `).join('');
      }
    }

    function updateAddonQty(serviceId, delta) {
      const cur = bookingState.addons[serviceId] || 0;
      const next = Math.max(0, cur + delta);
      if (next === 0) delete bookingState.addons[serviceId];
      else bookingState.addons[serviceId] = next;

      let totalSelected = 0;
      [...SEAWALKER_SERVICES, ...WATERSPORT_SERVICES].forEach(s => {
        const q = bookingState.addons[s.id] || 0;
        totalSelected += q;
        const wQty = document.getElementById(`w-qty-${s.id}`);
        const wRow = document.getElementById(`w-row-${s.id}`);
        if (wQty) wQty.textContent = q;
        if (wRow) {
          wRow.className = q > 0
            ? 'flex items-center justify-between gap-2 p-2 rounded-xl border border-brand-creamBorder bg-brand-cream/70 transition-colors'
            : 'flex items-center justify-between gap-2 p-2 rounded-xl border border-transparent transition-colors';
        }
      });

      const badge = document.getElementById('addon-total-badge');
      if (badge) {
        badge.textContent = totalSelected;
        badge.classList.toggle('hidden', totalSelected === 0);
      }

      recalculateBooking();
    }

    function toggleWidgetAddons() {
      const body = document.getElementById('widget-addons-body');
      const btn = document.getElementById('toggle-addons-btn');
      const isHidden = body.classList.toggle('hidden');
      btn.textContent = isHidden ? 'Mở chọn' : 'Thu gọn';
    }

    // 8. XỬ LÝ LOẠI TOUR, SỐ KHÁCH, ĐIỂM ĐÓN 3 NHÓM, HÀNH LÝ, HDV VIP & KHÁCH CŨ
    function setBookingMode(mode) {
      bookingState.mode = mode;
      const gBtn = document.getElementById('opt-group');
      const vBtn = document.getElementById('opt-private');
      const noteEl = document.getElementById('mode-helper-note');
      const vipGuideSec = document.getElementById('vip-guide-section');

      if (mode === 'group') {
        gBtn.className = 'py-2.5 px-2.5 rounded-xl border-2 border-brand-primary bg-brand-soft text-brand-primary font-heading font-bold text-xs text-center transition-all';
        vBtn.className = 'py-2.5 px-2.5 rounded-xl border border-surface-line bg-white text-ink hover:bg-surface-alt font-heading font-semibold text-xs text-center transition-all';
        noteEl.textContent = `✓ G4: Vé 1–4 giảm ${(cmsState.tier1.g4Disc1to4 / 1000)}k/vé · Từ vé thứ 5 giảm ${(cmsState.tier1.g4Disc5Plus / 1000)}k/vé.`;
        vipGuideSec.classList.add('hidden');
      } else {
        vBtn.className = 'py-2.5 px-2.5 rounded-xl border-2 border-brand-primary bg-brand-soft text-brand-primary font-heading font-bold text-xs text-center transition-all';
        gBtn.className = 'py-2.5 px-2.5 rounded-xl border border-surface-line bg-white text-ink hover:bg-surface-alt font-heading font-semibold text-xs text-center transition-all';
        noteEl.textContent = '✓ V4: Cano riêng + Xe riêng + HDV riêng + Ăn trưa theo quy mô đoàn.';
        vipGuideSec.classList.remove('hidden');
      }

      updatePickupAndLuggageUI();
      recalculateBooking();
    }

    function updateQty(type, delta) {
      const minVal = type === 'adult' ? 1 : 0;
      bookingState[type] = Math.max(minVal, bookingState[type] + delta);
      updatePickupAndLuggageUI();
      recalculateBooking();
    }

    function updateLuggageSeats(delta) {
      bookingState.luggageSeats = Math.max(0, bookingState.luggageSeats + delta);
      document.getElementById('qty-luggage').textContent = bookingState.luggageSeats;
      recalculateBooking();
    }

    function togglePickupPicker(force) {
      const panel = document.getElementById('pickup-picker-panel');
      const icon = document.getElementById('pickup-chevron-icon');
      if (!panel) return;
      const shouldShow = typeof force === 'boolean' ? force : panel.classList.contains('hidden');
      panel.classList.toggle('hidden', !shouldShow);
      if (icon) {
        icon.style.transform = shouldShow ? 'rotate(180deg)' : 'rotate(0deg)';
      }
      if (shouldShow) {
        renderPickupTable();
      }
    }

    function selectPickupZone(key) {
      bookingState.pickupKey = key;
      togglePickupPicker(false);
      updatePickupAndLuggageUI();
      recalculateBooking();
    }

    function renderPickupTable() {
      const container = document.getElementById('pickup-table-container');
      if (!container) return;

      const paidPax = bookingState.adult + bookingState.child;
      const totalPeople = bookingState.adult + bookingState.child + bookingState.infant;
      const vipVeh = getVipVehicleDeductionInfo(totalPeople);

      const groups = [
        {
          id: 'standard',
          title: 'NHÓM A · MIỄN PHÍ ĐƯA ĐÓN (0Đ)',
          sub: 'Áp dụng cho cả Tour Ghép (G4) & Tour Riêng VIP (V4)',
          headerBg: 'bg-brand-soft text-brand-primary',
          keys: ['std-main', 'std-airport', 'std-suoida', 'std-premier', 'std-onglang', 'std-vinpearl']
        },
        {
          id: 'outside',
          title: 'NHÓM B · ĐÓN NGOÀI KHU VỰC',
          sub: bookingState.mode === 'group'
            ? 'Tour Ghép (G4): Phụ thu theo nhóm · Xe đón tận nơi'
            : 'Tour Riêng VIP (V4): Miễn phí 0đ (đã bao gồm xe riêng)',
          headerBg: 'bg-brand-cream text-brand-accent',
          keys: ['out-daiduc', 'out-cuaduong', 'out-hamninh']
        },
        {
          id: 'self',
          title: 'NHÓM C · TỰ TÚC RA CẢNG AN THỚI (09:00)',
          sub: 'Không dùng xe đưa đón → Tự động giảm trừ tiền xe',
          headerBg: 'bg-surface-alt text-ink',
          keys: ['self-port']
        }
      ];

      container.innerHTML = groups.map(grp => {
        const rowsHtml = grp.keys.map(k => {
          const z = PICKUP_ZONES[k];
          const isSelected = bookingState.pickupKey === k;
          let badgeHtml = '';

          if (z.group === 'standard') {
            badgeHtml = `<span class="px-2 py-0.5 rounded bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]">0đ</span>`;
          } else if (z.group === 'outside') {
            if (bookingState.mode === 'group') {
              badgeHtml = `<span class="px-2 py-0.5 rounded bg-brand-cream text-brand-accent font-heading font-extrabold text-[10.5px]">+${formatMoney(z.groupSurcharge)}/nhóm</span>`;
            } else {
              badgeHtml = `<span class="px-2 py-0.5 rounded bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]">0đ (VIP)</span>`;
            }
          } else {
            const dedAmt = bookingState.mode === 'group' ? paidPax * 50000 : vipVeh.deduction;
            badgeHtml = `<span class="px-2 py-0.5 rounded bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]">−${formatMoney(dedAmt)}</span>`;
          }

          return `
            <button type="button" onclick="selectPickupZone('${k}')" class="w-full px-3 py-2.5 text-left flex items-center justify-between gap-2.5 transition-colors border-t border-surface-line/70 ${isSelected ? 'bg-brand-cream/75' : 'bg-white hover:bg-surface-alt'}">
              <div class="flex items-start gap-2 min-w-0">
                <span class="w-4 h-4 rounded-full mt-0.5 flex items-center justify-center text-[10px] font-bold shrink-0 ${isSelected ? 'bg-brand-primary text-white' : 'border border-surface-line bg-white text-transparent'}">✓</span>
                <div class="min-w-0">
                  <div class="font-heading ${isSelected ? 'font-extrabold text-brand-primary' : 'font-semibold text-ink'} text-[11.5px] leading-snug">
                    ${z.label}
                  </div>
                  ${z.group === 'self' ? `<div class="text-[10px] text-ink-muted mt-0.5">${bookingState.mode === 'group' ? 'Giảm 50.000đ/khách có ghế' : `Giảm theo ${vipVeh.label}`}</div>` : ''}
                </div>
              </div>
              <div class="shrink-0">${badgeHtml}</div>
            </button>
          `;
        }).join('');

        return `
          <div>
            <div class="px-3 py-1.5 ${grp.headerBg} flex flex-wrap items-center justify-between gap-1">
              <span class="font-heading font-extrabold text-[10px] tracking-wider">${grp.title}</span>
              <span class="text-[10px] opacity-85 font-medium">${grp.sub}</span>
            </div>
            <div>${rowsHtml}</div>
          </div>
        `;
      }).join('');
    }

    function getVipVehicleDeductionInfo(totalPeople) {
      const pax = Math.max(1, totalPeople);
      if (pax <= 6) return { seats: 7, deduction: 700000, label: 'Xe 7 chỗ (1–6 khách)' };
      if (pax <= 14) return { seats: 16, deduction: 1000000, label: 'Xe 16 chỗ (7–14 khách)' };
      if (pax <= 26) return { seats: 29, deduction: 1200000, label: 'Xe 29 chỗ (15–26 khách)' };
      if (pax <= 31) return { seats: 34, deduction: 1500000, label: 'Xe 34 chỗ (27–31 khách)' };
      return { seats: 45, deduction: 2200000, label: 'Xe 45 chỗ (≥32 khách)' };
    }

    function updatePickupAndLuggageUI() {
      const zoneObj = PICKUP_ZONES[bookingState.pickupKey] || PICKUP_ZONES['std-main'];
      const statusBadge = document.getElementById('pickup-status-badge');
      const trigGroup = document.getElementById('pickup-trigger-group');
      const trigLabel = document.getElementById('pickup-trigger-label');
      const trigTag = document.getElementById('pickup-trigger-tag');
      const hotelBox = document.getElementById('pickup-hotel-box');
      const zoneNote = document.getElementById('pickup-zone-note');
      const selfBox = document.getElementById('self-port-box');
      const luggageWrapper = document.getElementById('luggage-seat-wrapper');
      const luggageGroupRow = document.getElementById('luggage-group-row');
      const luggageVipNote = document.getElementById('luggage-vip-note');

      const paidPax = bookingState.adult + bookingState.child;
      const totalPeople = bookingState.adult + bookingState.child + bookingState.infant;

      if (trigLabel) trigLabel.textContent = zoneObj.label;

      if (zoneObj.group === 'self') {
        hotelBox.classList.add('hidden');
        selfBox.classList.remove('hidden');
        luggageWrapper.classList.add('hidden');
        if (trigGroup) {
          trigGroup.textContent = 'Nhóm C · Tự túc ra Cảng An Thới';
          trigGroup.className = 'text-[10px] font-heading font-bold uppercase tracking-wider text-brand-primary';
        }

        if (bookingState.mode === 'group') {
          const ded = paidPax * 50000;
          statusBadge.textContent = `Giảm −${formatMoney(ded)}`;
          statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';
          if (trigTag) {
            trigTag.textContent = `−${formatMoney(ded)}`;
            trigTag.className = 'px-2 py-0.5 rounded-md bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]';
          }
          selfBox.innerHTML = `✓ Tự túc ra <strong>Cảng An Thới (09:00)</strong>: Giảm trừ <strong>−50.000đ × ${paidPax} khách có ghế = −${formatMoney(ded)}</strong>.`;
        } else {
          const veh = getVipVehicleDeductionInfo(totalPeople);
          statusBadge.textContent = `Giảm −${formatMoney(veh.deduction)}`;
          statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';
          if (trigTag) {
            trigTag.textContent = `−${formatMoney(veh.deduction)}`;
            trigTag.className = 'px-2 py-0.5 rounded-md bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]';
          }
          selfBox.innerHTML = `✓ Tour VIP không dùng xe đưa đón (${veh.label}): Giảm trừ <strong>−${formatMoney(veh.deduction)} / tour</strong>.`;
        }
      } else {
        hotelBox.classList.remove('hidden');
        selfBox.classList.add('hidden');
        luggageWrapper.classList.remove('hidden');
        zoneNote.textContent = zoneObj.note;

        if (zoneObj.group === 'outside') {
          if (trigGroup) {
            trigGroup.textContent = 'Nhóm B · Đón ngoài khu vực';
            trigGroup.className = 'text-[10px] font-heading font-bold uppercase tracking-wider text-brand-accent';
          }
          if (bookingState.mode === 'group') {
            statusBadge.textContent = `+${formatMoney(zoneObj.groupSurcharge)}/nhóm`;
            statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-cream border border-brand-creamBorder text-brand-accent font-heading font-bold text-[10.5px]';
            if (trigTag) {
              trigTag.textContent = `+${formatMoney(zoneObj.groupSurcharge)}/nhóm`;
              trigTag.className = 'px-2 py-0.5 rounded-md bg-brand-cream text-brand-accent font-heading font-extrabold text-[10.5px]';
            }
          } else {
            statusBadge.textContent = 'Không phụ thu (0đ)';
            statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';
            if (trigTag) {
              trigTag.textContent = '0đ (VIP)';
              trigTag.className = 'px-2 py-0.5 rounded-md bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]';
            }
          }
        } else {
          if (trigGroup) {
            trigGroup.textContent = 'Nhóm A · Miễn phí đưa đón';
            trigGroup.className = 'text-[10px] font-heading font-bold uppercase tracking-wider text-brand-primary';
          }
          statusBadge.textContent = 'Không phụ thu (0đ)';
          statusBadge.className = 'px-2 py-0.5 rounded-md bg-brand-soft border border-brand-border text-brand-primary font-heading font-bold text-[10.5px]';
          if (trigTag) {
            trigTag.textContent = '0đ';
            trigTag.className = 'px-2 py-0.5 rounded-md bg-brand-soft text-brand-primary font-heading font-extrabold text-[10.5px]';
          }
        }

        if (bookingState.mode === 'group') {
          luggageGroupRow.classList.remove('hidden');
          luggageVipNote.classList.add('hidden');
        } else {
          luggageGroupRow.classList.add('hidden');
          luggageVipNote.classList.remove('hidden');
        }
      }

      renderPickupTable();
    }

    function handleVipGuideChange() {
      const sel = document.getElementById('opt-vip-guide');
      bookingState.vipGuideMode = sel.value;
      const otherAlert = document.getElementById('vip-guide-other-alert');
      otherAlert.classList.toggle('hidden', sel.value !== 'other');
      recalculateBooking();
    }

    function fillSampleReturningPhone() {
      const input = document.getElementById('returning-code-input');
      if (input) input.value = '0909123456';
      verifyReturningCustomer();
    }

    function verifyReturningCustomer() {
      const input = document.getElementById('returning-code-input');
      const raw = (input ? input.value : '').trim();
      if (!raw) {
        showToast('Vui lòng nhập SĐT đã đi tour hoặc mã voucher khách cũ (VD: 0909123456 hoặc RT2026)!');
        if (input) input.focus();
        return;
      }

      const cleanPhone = raw.replace(/\s+/g, '');
      const isPhoneValid = /^0\d{8,10}$/.test(cleanPhone);
      const isCodeValid = /^RT[A-Z0-9]{3,}$/i.test(raw);

      if (!isPhoneValid && !isCodeValid) {
        showToast('SĐT hoặc mã khách cũ chưa đúng định dạng. Vui lòng nhập SĐT (VD: 0909123456) hoặc mã RT2026');
        return;
      }

      bookingState.returningVerified = true;
      bookingState.returningCode = raw;

      document.getElementById('returning-input-box').classList.add('hidden');
      document.getElementById('returning-verified-card').classList.remove('hidden');
      document.getElementById('returning-verified-sub').textContent = `Mã/SĐT xác thực: ${raw}`;

      recalculateBooking();
      showToast('Đã xác thực khách hàng thân thiết Rooty Trip (−10% sau ưu đãi)!');
    }

    function cancelReturningCustomer() {
      bookingState.returningVerified = false;
      bookingState.returningCode = '';
      document.getElementById('returning-verified-card').classList.add('hidden');
      document.getElementById('returning-input-box').classList.remove('hidden');
      recalculateBooking();
      showToast('Đã hủy áp dụng ưu đãi khách cũ.');
    }

    // 9. BẢNG GIÁ TOUR RIÊNG VIP (V4) THEO QUY MÔ ĐOÀN
    function getVipBasePackage(adultCount, childCount) {
      const paidPax = Math.max(1, adultCount + childCount);
      let pkgBase = 3800000;
      let tierLabel = 'Đoàn 1–3 khách';

      if (paidPax <= 3) {
        pkgBase = 3800000;
        tierLabel = 'Đoàn 1–3 khách';
      } else if (paidPax <= 6) {
        pkgBase = 4500000;
        tierLabel = 'Đoàn 4–6 khách';
      } else if (paidPax <= 10) {
        pkgBase = 5500000;
        tierLabel = 'Đoàn 7–10 khách';
      } else if (paidPax <= 15) {
        pkgBase = 7200000;
        tierLabel = 'Đoàn 11–15 khách';
      } else if (paidPax <= 22) {
        pkgBase = 9900000;
        tierLabel = 'Đoàn 16–22 khách';
      } else if (paidPax <= 29) {
        pkgBase = 12600000;
        tierLabel = 'Đoàn 23–29 khách';
      } else if (paidPax <= 35) {
        pkgBase = 14800000;
        tierLabel = 'Đoàn 30–35 khách';
      } else {
        const extra = paidPax - 35;
        pkgBase = 14800000 + extra * 420000;
        tierLabel = `Đoàn ${paidPax} khách (+${extra} khách phát sinh)`;
      }

      const childDiscount = childCount * 200000;
      const netBase = Math.max(0, pkgBase - childDiscount);

      return { pkgBase, childDiscount, netBase, tierLabel };
    }

    // 10. CÔNG THỨC TÍNH TỔNG THANH TOÁN TRỌN GÓI (100%)
    function recalculateBooking() {
      document.getElementById('qty-adult').textContent = bookingState.adult;
      document.getElementById('qty-child').textContent = bookingState.child;
      document.getElementById('qty-infant').textContent = bookingState.infant;
      document.getElementById('qty-luggage').textContent = bookingState.luggageSeats;

      const selectedDate = document.getElementById('bk-date')?.value || '';
      const dateRules = resolveDatePricingRules(selectedDate);

      const paidPax = bookingState.adult + bookingState.child;
      const totalPeople = bookingState.adult + bookingState.child + bookingState.infant;
      const noLunch = document.getElementById('opt-no-lunch').checked;
      const zoneObj = PICKUP_ZONES[bookingState.pickupKey] || PICKUP_ZONES['std-main'];

      let lines = [];
      let totalSavedVnd = 0;
      let tourAfterPromo = 0;
      let displayUnit = 700000;
      let displayOld = 800000;
      let tagLabel = 'Giảm 100k/khách';

      if (bookingState.mode === 'group') {
        const listAdultUnit = Math.max(cmsState.tier1.g4ListAdult, dateRules.baseAdult1to4);
        const saleAdult1to4 = dateRules.baseAdult1to4;
        const saleAdult5Plus = dateRules.baseAdult5Plus;

        const saleChild1to4 = Math.round(saleAdult1to4 / 2);
        const saleChild5Plus = Math.round(saleAdult5Plus / 2);

        const first4Adults = Math.min(4, bookingState.adult);
        const remAdults = Math.max(0, bookingState.adult - first4Adults);
        const slotsLeftInFirst4 = Math.max(0, 4 - first4Adults);
        const first4Children = Math.min(slotsLeftInFirst4, bookingState.child);
        const remChildren = Math.max(0, bookingState.child - first4Children);

        tourAfterPromo =
          (first4Adults * saleAdult1to4) +
          (remAdults * saleAdult5Plus) +
          (first4Children * saleChild1to4) +
          (remChildren * saleChild5Plus);

        const fullListTotal = (bookingState.adult * listAdultUnit) + (bookingState.child * Math.round(listAdultUnit / 2));
        totalSavedVnd += Math.max(0, fullListTotal - tourAfterPromo);

        displayUnit = paidPax >= 5 ? dateRules.finalAdult5Plus : dateRules.finalAdult1to4;
        displayOld = listAdultUnit > displayUnit ? Math.round(listAdultUnit * dateRules.holidayMultiplier) : null;
        tagLabel = paidPax >= 5
          ? `Giảm ${(cmsState.tier1.g4Disc5Plus / 1000)}k/khách`
          : `Giảm ${(cmsState.tier1.g4Disc1to4 / 1000)}k/khách`;

        lines.push({
          label: `1. Giá tour G4 (${bookingState.adult} NL${bookingState.child > 0 ? `, ${bookingState.child} TE` : ''}${bookingState.infant > 0 ? `, ${bookingState.infant} EB` : ''})${dateRules.activeSeason ? ' · Giá mùa CMS' : ''}`,
          val: tourAfterPromo
        });
      } else {
        const vipPkg = getVipBasePackage(bookingState.adult, bookingState.child);
        tourAfterPromo = vipPkg.netBase;
        if (vipPkg.childDiscount > 0) {
          totalSavedVnd += vipPkg.childDiscount;
        }

        displayUnit = Math.round((tourAfterPromo / Math.max(1, paidPax)) * dateRules.holidayMultiplier);
        displayOld = null;
        tagLabel = `VIP ${vipPkg.tierLabel}`;

        lines.push({
          label: `1. Giá tour trọn gói VIP V4 (${vipPkg.tierLabel}${bookingState.child > 0 ? ` · đã giảm ${bookingState.child} TE` : ''})`,
          val: tourAfterPromo
        });
      }

      if (bookingState.returningVerified && tourAfterPromo > 0) {
        const retDisc = Math.round(tourAfterPromo * 0.1);
        tourAfterPromo -= retDisc;
        totalSavedVnd += retDisc;
        lines.push({
          label: `2. Giảm khách cũ đặt lại tour (−10% · ${bookingState.returningCode})`,
          val: -retDisc,
          isDiscount: true
        });
      }

      let holidaySurcharge = 0;
      if (dateRules.activeHoliday && tourAfterPromo > 0) {
        const pct = dateRules.activeHoliday.surchargePct;
        holidaySurcharge = Math.round(tourAfterPromo * (pct / 100));
        lines.push({
          label: `3. Phụ thu ${dateRules.activeHoliday.name} (+${pct}%)`,
          val: holidaySurcharge,
          isHoliday: true
        });
      }

      let lunchDeduction = 0;
      if (noLunch && paidPax > 0) {
        lunchDeduction = paidPax * 200000;
        totalSavedVnd += lunchDeduction;
        lines.push({
          label: `4. Giảm trừ không dùng bữa trưa (${paidPax} khách × 200k)`,
          val: -lunchDeduction,
          isDiscount: true
        });
      }

      let noCarDeduction = 0;
      if (zoneObj.group === 'self') {
        if (bookingState.mode === 'group') {
          noCarDeduction = paidPax * 50000;
          totalSavedVnd += noCarDeduction;
          lines.push({
            label: `5. Giảm trừ tự túc xe đưa đón G4 (${paidPax} khách × 50k)`,
            val: -noCarDeduction,
            isDiscount: true
          });
        } else {
          const veh = getVipVehicleDeductionInfo(totalPeople);
          noCarDeduction = veh.deduction;
          totalSavedVnd += noCarDeduction;
          lines.push({
            label: `5. Giảm trừ tự túc xe VIP (${veh.label})`,
            val: -noCarDeduction,
            isDiscount: true
          });
        }
      }

      let vipGuideAdjustment = 0;
      if (bookingState.mode === 'private') {
        if (bookingState.vipGuideMode === 'none') {
          vipGuideAdjustment = -500000;
          totalSavedVnd += 500000;
          lines.push({
            label: '6. Giảm trừ không dùng HDV (Tour VIP)',
            val: -500000,
            isDiscount: true
          });
        } else if (bookingState.vipGuideMode === 'en') {
          vipGuideAdjustment = 500000;
          lines.push({ label: '6. Phụ thu HDV Tiếng Anh (VIP / đoàn)', val: 500000 });
        } else if (bookingState.vipGuideMode === 'zh') {
          vipGuideAdjustment = 500000;
          lines.push({ label: '6. Phụ thu HDV Tiếng Trung (VIP / đoàn)', val: 500000 });
        } else if (bookingState.vipGuideMode === 'ko') {
          vipGuideAdjustment = 500000;
          lines.push({ label: '6. Phụ thu HDV Tiếng Hàn (VIP / đoàn)', val: 500000 });
        }
      }

      let outsidePickupSurcharge = 0;
      if (bookingState.mode === 'group' && zoneObj.group === 'outside' && zoneObj.groupSurcharge > 0) {
        outsidePickupSurcharge = zoneObj.groupSurcharge;
        lines.push({
          label: `7. Phụ thu đón ngoài khu vực (${zoneObj.label} · nhóm)`,
          val: outsidePickupSurcharge
        });
      }

      let luggageSurcharge = 0;
      if (bookingState.mode === 'group' && zoneObj.group !== 'self' && bookingState.luggageSeats > 0) {
        luggageSurcharge = bookingState.luggageSeats * 100000;
        lines.push({
          label: `8. Phụ thu hành lý chiếm ghế xe (${bookingState.luggageSeats} ghế × 100k)`,
          val: luggageSurcharge
        });
      }

      let addonsTotal = 0;
      [...SEAWALKER_SERVICES, ...WATERSPORT_SERVICES].forEach(s => {
        const qty = bookingState.addons[s.id] || 0;
        if (qty > 0) {
          const sub = qty * s.price;
          addonsTotal += sub;
          totalSavedVnd += qty * (s.listPrice - s.price);
          lines.push({
            label: `9. ${s.name} (×${qty} ${s.unit})`,
            val: sub,
            isAddon: true
          });
        }
      });

      const grandTotal = Math.max(
        0,
        tourAfterPromo +
        holidaySurcharge -
        lunchDeduction -
        noCarDeduction +
        vipGuideAdjustment +
        outsidePickupSurcharge +
        luggageSurcharge +
        addonsTotal
      );

      document.getElementById('bk-unit-price').textContent = formatMoney(displayUnit);
      const oldEl = document.getElementById('bk-old-price');
      if (displayOld) {
        oldEl.textContent = formatMoney(displayOld);
        oldEl.classList.remove('hidden');
      } else {
        oldEl.classList.add('hidden');
      }
      document.getElementById('bk-discount-tag').textContent = tagLabel;

      const savedPill = document.getElementById('total-saved-pill');
      if (savedPill) {
        if (totalSavedVnd > 0) {
          savedPill.classList.remove('hidden');
          savedPill.textContent = `Tiết kiệm ${formatMoney(totalSavedVnd)}`;
        } else {
          savedPill.classList.add('hidden');
        }
      }

      document.getElementById('bk-breakdown').innerHTML = lines.map(item => {
        let labelClass = 'text-ink-body';
        if (item.isDiscount) labelClass = 'text-brand-primary font-medium';
        else if (item.isHoliday) labelClass = 'text-brand-accent font-semibold';
        else if (item.isAddon) labelClass = 'text-brand-accent font-semibold';

        return `
          <div class="flex items-start justify-between gap-2 text-[11.5px]">
            <span class="${labelClass}">${item.label}</span>
            <span class="font-heading font-bold shrink-0 ${item.isDiscount ? 'text-brand-primary' : 'text-ink'}">
              ${item.val < 0 ? '−' + formatMoney(Math.abs(item.val)) : formatMoney(item.val)}
            </span>
          </div>
        `;
      }).join('');

      document.getElementById('bk-total').textContent = formatMoney(grandTotal);

      return { grandTotal, lines };
    }

    // 11. LOGIC QUẢN TRỊ CMS (3 TẦNG QUY TẮC & XEM TRƯỚC LỊCH GIÁ THÁNG)
    function syncTier1InputsFromState() {
      document.getElementById('cms-g4-list').value = cmsState.tier1.g4ListAdult;
      document.getElementById('cms-g4-disc14').value = cmsState.tier1.g4Disc1to4;
      document.getElementById('cms-g4-disc5plus').value = cmsState.tier1.g4Disc5Plus;
      document.getElementById('cms-cutoff-hour').value = cmsState.tier1.cutoffHour;
    }

    function saveCmsTier1() {
      const listAdult = parseInt(document.getElementById('cms-g4-list').value, 10) || 800000;
      const disc14 = parseInt(document.getElementById('cms-g4-disc14').value, 10) || 0;
      const disc5Plus = parseInt(document.getElementById('cms-g4-disc5plus').value, 10) || 0;
      const cutoffHour = parseInt(document.getElementById('cms-cutoff-hour').value, 10) || 15;

      cmsState.tier1 = {
        g4ListAdult: Math.max(0, listAdult),
        g4Disc1to4: Math.max(0, disc14),
        g4Disc5Plus: Math.max(0, disc5Plus),
        cutoffHour
      };

      persistCmsState();
      renderCmsCalendar();
      showToast('Đã lưu cấu hình Tầng 1 (Giá chuẩn mặc định & Giờ Cut-off)!');
    }

    function addSeasonRule(e) {
      e.preventDefault();
      const name = document.getElementById('new-season-name').value.trim();
      const price = parseInt(document.getElementById('new-season-price').value, 10) || 700000;
      const start = document.getElementById('new-season-start').value;
      const end = document.getElementById('new-season-end').value;

      if (!name || !start || !end || end < start) {
        showToast('Vui lòng nhập đầy đủ Tên giai đoạn và đảm bảo Đến ngày >= Từ ngày!');
        return;
      }

      cmsState.seasons.unshift({
        id: 's-' + Date.now(),
        name,
        start,
        end,
        adultSalePrice: Math.max(0, price),
        active: true
      });

      persistCmsState();
      e.target.reset();
      renderCmsLists();
      renderCmsCalendar();
      showToast(`Đã thêm giai đoạn giá mùa "${name}" (${price.toLocaleString('vi-VN')}đ/NL)!`);
    }

    function toggleSeasonRule(id) {
      const item = cmsState.seasons.find(s => s.id === id);
      if (item) {
        item.active = !item.active;
        persistCmsState();
        renderCmsLists();
        renderCmsCalendar();
      }
    }

    function deleteSeasonRule(id) {
      cmsState.seasons = cmsState.seasons.filter(s => s.id !== id);
      persistCmsState();
      renderCmsLists();
      renderCmsCalendar();
      showToast('Đã xóa giai đoạn giá mùa vụ.');
    }

    function addHolidayRule(e) {
      e.preventDefault();
      const name = document.getElementById('new-holiday-name').value.trim();
      const pct = parseInt(document.getElementById('new-holiday-pct').value, 10) || 20;
      const start = document.getElementById('new-holiday-start').value;
      const end = document.getElementById('new-holiday-end').value;

      if (!name || !start || !end || end < start) {
        showToast('Vui lòng nhập đầy đủ Tên dịp Lễ và đảm bảo Đến ngày >= Từ ngày!');
        return;
      }

      cmsState.holidays.unshift({
        id: 'h-' + Date.now(),
        name,
        start,
        end,
        surchargePct: pct,
        active: true
      });

      persistCmsState();
      e.target.reset();
      document.getElementById('new-holiday-pct').value = '20';
      renderCmsLists();
      renderCmsCalendar();
      showToast(`Đã thêm dịp Lễ/Tết "${name}" (+${pct}%)!`);
    }

    function toggleHolidayRule(id) {
      const item = cmsState.holidays.find(h => h.id === id);
      if (item) {
        item.active = !item.active;
        persistCmsState();
        renderCmsLists();
        renderCmsCalendar();
      }
    }

    function deleteHolidayRule(id) {
      cmsState.holidays = cmsState.holidays.filter(h => h.id !== id);
      persistCmsState();
      renderCmsLists();
      renderCmsCalendar();
      showToast('Đã xóa lịch phụ thu Lễ/Tết.');
    }

    function resetCmsDefaults() {
      cmsState = createDefaultCmsState();
      persistCmsState();
      syncTier1InputsFromState();
      renderCmsLists();
      renderCmsCalendar();
      showToast('Đã khôi phục toàn bộ cấu hình CMS mặc định!');
    }

    function renderCmsLists() {
      const sContainer = document.getElementById('cms-season-list');
      if (sContainer) {
        if (cmsState.seasons.length === 0) {
          sContainer.innerHTML = '<div class="text-ink-muted italic p-3 rounded-xl bg-surface-alt">Chưa có giai đoạn giá mùa nào. Hệ thống đang áp dụng Giá chuẩn Tầng 1.</div>';
        } else {
          sContainer.innerHTML = cmsState.seasons.map(s => `
            <div class="p-3 rounded-xl border ${s.active ? 'border-brand-border bg-brand-soft' : 'border-surface-line bg-surface-alt opacity-60'} flex items-center justify-between gap-3">
              <div>
                <div class="font-heading font-bold text-ink">${s.name}</div>
                <div class="text-[11px] text-ink-muted mt-0.5">
                  📅 ${formatDisplayDateVN(s.start)} → ${formatDisplayDateVN(s.end)} ·
                  <strong class="text-brand-primary">${s.adultSalePrice.toLocaleString('vi-VN')}đ / NL</strong>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" onclick="toggleSeasonRule('${s.id}')" class="px-2.5 py-1 rounded-lg border border-surface-line bg-white font-heading font-bold text-[10.5px] ${s.active ? 'text-brand-primary' : 'text-ink-muted'}">
                  ${s.active ? 'Đang bật' : 'Tắt'}
                </button>
                <button type="button" onclick="deleteSeasonRule('${s.id}')" class="px-2 py-1 rounded-lg border border-brand-creamBorder bg-white text-brand-accent font-heading font-bold text-[10.5px] hover:bg-brand-cream">
                  Xóa
                </button>
              </div>
            </div>
          `).join('');
        }
      }

      const hContainer = document.getElementById('cms-holiday-list');
      if (hContainer) {
        if (cmsState.holidays.length === 0) {
          hContainer.innerHTML = '<div class="text-ink-muted italic p-3 rounded-xl bg-surface-alt">Chưa có lịch phụ thu Lễ/Tết nào.</div>';
        } else {
          hContainer.innerHTML = cmsState.holidays.map(h => `
            <div class="p-3 rounded-xl border ${h.active ? 'border-brand-creamBorder bg-brand-cream' : 'border-surface-line bg-surface-alt opacity-60'} flex items-center justify-between gap-3">
              <div>
                <div class="font-heading font-bold text-ink">${h.name}</div>
                <div class="text-[11px] text-ink-muted mt-0.5">
                  🎉 ${formatDisplayDateVN(h.start)} → ${formatDisplayDateVN(h.end)} ·
                  <strong class="text-brand-accent">+${h.surchargePct}% (× ${(1 + h.surchargePct / 100).toFixed(2).replace('.', ',')})</strong>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" onclick="toggleHolidayRule('${h.id}')" class="px-2.5 py-1 rounded-lg border border-surface-line bg-white font-heading font-bold text-[10.5px] ${h.active ? 'text-brand-primary' : 'text-ink-muted'}">
                  ${h.active ? 'Đang bật' : 'Tắt'}
                </button>
                <button type="button" onclick="deleteHolidayRule('${h.id}')" class="px-2 py-1 rounded-lg border border-brand-creamBorder bg-white text-brand-accent font-heading font-bold text-[10.5px] hover:bg-brand-cream">
                  Xóa
                </button>
              </div>
            </div>
          `).join('');
        }
      }
    }

    function setPreviewMonth(ym) {
      const input = document.getElementById('cms-preview-month');
      if (input) input.value = ym;
      renderCmsCalendar();
    }

    function renderCmsCalendar() {
      const monthVal = document.getElementById('cms-preview-month')?.value || '2026-12';
      const [yStr, mStr] = monthVal.split('-');
      const year = parseInt(yStr, 10);
      const month = parseInt(mStr, 10);

      const firstDayObj = new Date(year, month - 1, 1);
      const startWeekday = (firstDayObj.getDay() + 6) % 7;
      const daysInMonth = new Date(year, month, 0).getDate();

      let cellsHtml = '';
      for (let i = 0; i < startWeekday; i++) {
        cellsHtml += '<div class="h-20 rounded-xl bg-surface-alt/40 border border-dashed border-surface-line/70"></div>';
      }

      for (let d = 1; d <= daysInMonth; d++) {
        const dd = String(d).padStart(2, '0');
        const mm = String(month).padStart(2, '0');
        const iso = `${year}-${mm}-${dd}`;
        const rules = resolveDatePricingRules(iso);

        let cardClass = 'bg-surface-alt border-surface-line hover:border-brand-primary';
        let badgeText = 'Chuẩn';
        let badgeClass = 'text-ink-muted';

        if (rules.activeHoliday) {
          cardClass = 'bg-brand-cream border-brand-creamBorder hover:border-brand-accent';
          badgeText = `+${rules.activeHoliday.surchargePct}% Lễ`;
          badgeClass = 'text-brand-accent font-bold';
        } else if (rules.activeSeason) {
          cardClass = 'bg-brand-soft border-brand-border hover:border-brand-primary';
          badgeText = 'Giá mùa';
          badgeClass = 'text-brand-primary font-bold';
        }

        cellsHtml += `
          <button type="button" onclick="jumpFromCmsToDate('${iso}')" title="Bấm để mở Trang Khách hàng ngày ${dd}/${mm}/${year}" class="h-20 p-2 rounded-xl border ${cardClass} flex flex-col justify-between text-left transition-all group">
            <div class="flex items-center justify-between w-full">
              <span class="font-heading font-extrabold text-xs text-ink group-hover:text-brand-primary">${dd}/${mm}</span>
              <span class="text-[9.5px] ${badgeClass}">${badgeText}</span>
            </div>
            <div>
              <div class="font-heading font-extrabold text-xs sm:text-[13px] text-brand-accent">${(rules.finalAdult1to4 / 1000).toLocaleString('vi-VN')}k</div>
              <div class="text-[9.5px] text-ink-muted truncate">5+ vé: ${(rules.finalAdult5Plus / 1000).toLocaleString('vi-VN')}k</div>
            </div>
          </button>
        `;
      }

      const grid = document.getElementById('cms-calendar-grid');
      if (grid) grid.innerHTML = cellsHtml;
    }

    function jumpFromCmsToDate(isoDate) {
      switchAppMode('storefront');
      const dateInput = document.getElementById('bk-date');
      if (dateInput) {
        dateInput.value = isoDate;
      }
      handleDateChange();
      showToast(`Đã chọn ngày khởi hành ${formatDisplayDateVN(isoDate)} từ Lịch CMS!`);
    }

    // 12. MODAL XÁC NHẬN ĐƠN HÀNG & THANH TOÁN TRỌN GÓI 100%
    function openPaymentModal() {
      if (bookingState.isDateBlocked) {
        showToast(`Ngày khởi hành này đã khóa đặt online sau ${cmsState.tier1.cutoffHour}h00 ngày N-1. Vui lòng chọn ngày khác hoặc gọi 0886 068 886!`);
        return;
      }

      const zoneObj = PICKUP_ZONES[bookingState.pickupKey] || PICKUP_ZONES['std-main'];
      const hotelInput = document.getElementById('bk-pickup-hotel');
      if (zoneObj.group !== 'self' && !hotelInput.value.trim()) {
        showToast('Vui lòng nhập Tên khách sạn / Resort hoặc địa chỉ để xe đến đón!');
        hotelInput.focus();
        return;
      }

      const calc = recalculateBooking();
      const dateVal = formatDisplayDateVN(document.getElementById('bk-date')?.value || '');
      const modeText = bookingState.mode === 'group' ? 'Tour Ghép (G4)' : 'Tour Riêng VIP (V4)';
      const hotelName = (hotelInput?.value || '').trim();

      document.getElementById('modal-summary-meta').textContent =
        `Ngày đi: ${dateVal}${bookingState.activeHoliday ? ` (${bookingState.activeHoliday.name})` : ''} • ${modeText} • ${bookingState.adult} Người lớn` +
        (bookingState.child > 0 ? `, ${bookingState.child} Trẻ em` : '') +
        (bookingState.infant > 0 ? `, ${bookingState.infant} Em bé` : '');

      document.getElementById('modal-pickup-meta').textContent =
        zoneObj.group === 'self'
          ? '📍 Điểm đón: Tự túc tập trung tại Cảng An Thới (09:00)'
          : `🚐 Điểm đón: ${zoneObj.label}${hotelName ? ` — KS/ĐC: ${hotelName}` : ''}`;

      document.getElementById('modal-lines-box').innerHTML = calc.lines.map(l => `
        <div class="flex items-center justify-between gap-2">
          <span>${l.label}</span>
          <span class="font-heading font-bold text-ink">${l.val < 0 ? '−' + formatMoney(Math.abs(l.val)) : formatMoney(l.val)}</span>
        </div>
      `).join('');

      document.getElementById('modal-grand-total').textContent = formatMoney(calc.grandTotal);

      document.getElementById('payment-form').classList.remove('hidden');
      document.getElementById('payment-success-result').classList.add('hidden');

      const modal = document.getElementById('payment-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closePaymentModal() {
      const modal = document.getElementById('payment-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function submitPaymentOrder(e) {
      e.preventDefault();
      const name = document.getElementById('cust-name').value.trim();
      const phone = document.getElementById('cust-phone').value.trim();
      const calc = recalculateBooking();
      const orderCode = 'RT-PQ-' + Math.floor(10000 + Math.random() * 90000);

      document.getElementById('generated-booking-code').textContent = orderCode;
      document.getElementById('qr-customer-summary').textContent = `Khách hàng: ${name} • SĐT/Zalo: ${phone}`;
      document.getElementById('qr-amount-text').textContent = formatMoney(calc.grandTotal);
      document.getElementById('qr-transfer-memo').textContent = `${orderCode} ${phone.replace(/\s+/g, '')}`;

      document.getElementById('payment-form').classList.add('hidden');
      document.getElementById('payment-success-result').classList.remove('hidden');

      showToast(`Đặt giữ chỗ thành công! Mã booking của quý khách là ${orderCode}.`);
    }

    function copyBankAccount() {
      const acc = '0091000638886';
      const temp = document.createElement('textarea');
      temp.value = acc;
      document.body.appendChild(temp);
      temp.select();
      document.execCommand('copy');
      document.body.removeChild(temp);
      showToast('Đã sao chép số tài khoản Vietcombank: 0091000638886');
    }

    // 13. MODAL BẢNG GIÁ VIP, TẢI LỊCH TRÌNH TXT, LIGHTBOX & MOBILE NAV
    function openPriceSheetModal() {
      const m = document.getElementById('price-sheet-modal');
      m.classList.remove('hidden');
      m.classList.add('flex');
    }

    function closePriceSheetModal() {
      const m = document.getElementById('price-sheet-modal');
      m.classList.add('hidden');
      m.classList.remove('flex');
    }

    function downloadItineraryTxt() {
      const content = [
        'ROOTY TRIP PHÚ QUỐC - TOUR CANO 4 ĐẢO NAM ĐẢO (G4/V4) – TẶNG SUP & FLYCAM',
        '==========================================================================',
        'Hotline Phú Quốc: 0886 068 886 · TP.HCM: 0933 555 222 (08:00 – 22:00)',
        `Chính sách: Thanh toán trọn gói 100% (Đã gồm VAT 8%) · Chốt đặt online trước ${cmsState.tier1.cutoffHour}h00 ngày N-1 · Hủy miễn phí trước 22h00 ngày N-1`,
        '',
        '1. LỊCH TRÌNH CHI TIẾT (07:30 – 16:00):',
        '- 07:30 – 08:30: Xe đón tại khách sạn (hoặc 09:00 tập trung tại Cảng An Thới).',
        '- 09:30: Lên cano cao tốc xuất bến.',
        '- 10:15: Hòn Móng Tay / Hòn Mây Rút (tắm biển, chụp ảnh máy cơ & quay Flycam cùng SUP).',
        '- 11:45: Dùng bữa trưa hải sản 8 món trên đảo.',
        '- 13:30: Hòn Gầm Ghì (lặn ngắm san hô tự nhiên 1m–3m).',
        '- 14:45: Hòn Thơm / Bãi Trào (nghỉ ngơi, check-in, thể thao biển).',
        '- 16:00: Về lại Cảng An Thới, xe đưa về điểm đón ban đầu.',
        '',
        '2. THỰC ĐƠN TRƯA 8 MÓN:',
        'Gỏi cá trích Phú Quốc, Mực hấp gừng/nướng, Cá bớp kho tộ, Tôm hấp/nướng, Sò điệp nướng mỡ hành, Lẩu chua cá bớp, Trứng chiên, Cơm trắng + Trái cây + Trà đá.'
      ].join('\n');

      const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'Lich-Trinh-Tour-Cano-4-Dao-G4-V4-RootyTrip.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
      showToast('Đã tải file lịch trình chi tiết (.txt)!');
    }

    function openLightbox(index) {
      lightboxIndex = index;
      updateLightboxImage();
      const modal = document.getElementById('lightbox-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeLightbox() {
      const modal = document.getElementById('lightbox-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function stepLightbox(dir) {
      const total = GALLERY_IMAGES.length;
      lightboxIndex = (lightboxIndex + dir + total) % total;
      updateLightboxImage();
    }

    function updateLightboxImage() {
      const item = GALLERY_IMAGES[lightboxIndex];
      document.getElementById('lightbox-img').src = item.url;
      document.getElementById('lightbox-caption').textContent = item.caption;
      document.getElementById('lightbox-counter').textContent = `${lightboxIndex + 1} / ${GALLERY_IMAGES.length}`;

      const thumbsEl = document.getElementById('lightbox-thumbs');
      if (thumbsEl) {
        thumbsEl.innerHTML = GALLERY_IMAGES.map((img, idx) => `
          <button type="button" onclick="openLightbox(${idx})" class="h-14 sm:h-16 rounded-xl overflow-hidden border-2 ${idx === lightboxIndex ? 'border-brand-accent ring-2 ring-brand-accent/50' : 'border-white/20 opacity-65 hover:opacity-100'} transition-all">
            <img src="${img.url}" alt="${img.caption}" class="w-full h-full object-cover" />
          </button>
        `).join('');
      }
    }

    function toggleMobileNav(force) {
      const nav = document.getElementById('mobile-nav');
      const show = typeof force === 'boolean' ? force : nav.classList.contains('hidden');
      nav.classList.toggle('hidden', !show);
    }

    let toastTimer = null;
    function showToast(msg) {
      const box = document.getElementById('toast-box');
      document.getElementById('toast-msg').textContent = msg;
      box.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
      box.classList.add('translate-y-0', 'opacity-100');
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        box.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
        box.classList.remove('translate-y-0', 'opacity-100');
      }, 4200);
    }

    document.addEventListener('DOMContentLoaded', () => {
      syncCurrencyButtons();
      renderWidgetAddons();
      updatePickupAndLuggageUI();
      syncTier1InputsFromState();
      renderCmsLists();
      renderCmsCalendar();
      const vnInfo = getVietnamTimeInfo();
      const dateInput = document.getElementById('bk-date');
      if (dateInput) {
        dateInput.min = vnInfo.earliestValidStr;
        dateInput.value = vnInfo.earliestValidStr;
      }
      handleDateChange();
    });
  