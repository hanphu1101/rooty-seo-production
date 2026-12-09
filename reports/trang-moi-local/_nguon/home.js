
    // 0. DỮ LIỆU HÌNH LOGO SVG SẮC NÉT CHO BÁO CHÍ & ĐỐI TÁC (CHẠY GỌN TRONG KHUNG)
    var PRESS_LOGOS = [
      {
        name: 'VnExpress',
        svg: '<svg viewBox="0 0 150 38"><rect x="4" y="7" width="24" height="24" rx="6" fill="#9F224E"/><text x="16" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">V</text><text x="35" y="24" fill="#9F224E" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5">VnExpress</text></svg>'
      },
      {
        name: 'Báo Thanh Niên',
        svg: '<svg viewBox="0 0 150 38"><circle cx="16" cy="19" r="12" fill="#005BAA"/><path d="M11 21 L16 12 L21 21 Z" fill="#FBBF24"/><text x="34" y="24" fill="#005BAA" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13.5" letter-spacing="0.4">THANH NIÊN</text></svg>'
      },
      {
        name: 'Báo Tuổi Trẻ',
        svg: '<svg viewBox="0 0 150 38"><rect x="4" y="7" width="24" height="24" rx="12" fill="#D71920"/><text x="16" y="23" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">TT</text><text x="35" y="24" fill="#D71920" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5" letter-spacing="0.5">TUỔI TRẺ</text></svg>'
      },
      {
        name: 'Dân Trí',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="8" width="22" height="22" rx="5" fill="#0F6B3E"/><path d="M12 19 L16 23 L23 14" stroke="#FFFFFF" stroke-width="2.5" fill="none" stroke-linecap="round"/><text x="36" y="24" fill="#0F6B3E" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5" letter-spacing="0.6">DÂN TRÍ</text></svg>'
      },
      {
        name: 'Kênh 14',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="7" width="26" height="24" rx="6" fill="#F37021"/><text x="19" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">14</text><text x="39" y="24" fill="#1E293B" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="15.5">Kênh<tspan fill="#F37021">14</tspan></text></svg>'
      },
      {
        name: 'VietnamNet',
        svg: '<svg viewBox="0 0 150 38"><circle cx="16" cy="19" r="11" fill="none" stroke="#B91C1C" stroke-width="2.4"/><circle cx="16" cy="19" r="4.5" fill="#B91C1C"/><text x="34" y="24" fill="#B91C1C" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5">VietnamNet</text></svg>'
      },
      {
        name: 'Báo Đầu Tư',
        svg: '<svg viewBox="0 0 150 38"><rect x="5" y="8" width="22" height="22" rx="4" fill="#1E3A8A"/><path d="M10 24 L15 17 L18 20 L23 13" stroke="#F59E0B" stroke-width="2.2" fill="none"/><text x="34" y="24" fill="#1E3A8A" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">BÁO ĐẦU TƯ</text></svg>'
      },
      {
        name: 'CafeF',
        svg: '<svg viewBox="0 0 150 38"><rect x="6" y="7" width="24" height="24" rx="6" fill="#047857"/><text x="18" y="24" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">CF</text><text x="38" y="24" fill="#047857" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="16">Cafe<tspan fill="#E16516">F</tspan></text></svg>'
      },
      {
        name: 'Báo Lao Động',
        svg: '<svg viewBox="0 0 150 38"><polygon points="16,7 27,28 5,28" fill="#DC2626"/><text x="34" y="24" fill="#DC2626" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14">LAO ĐỘNG</text></svg>'
      }
    ];

    var PARTNER_LOGOS = [
      {
        name: 'Sun World Hòn Thơm',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="10" fill="#E16516"/><circle cx="17" cy="19" r="13" fill="none" stroke="#E16516" stroke-width="1.5" stroke-dasharray="3 2"/><text x="36" y="17" fill="#0F172A" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">SUN WORLD</text><text x="36" y="29" fill="#E16516" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">HÒN THƠM NATURE PARK</text></svg>'
      },
      {
        name: 'Vinpearl & VinWonders',
        svg: '<svg viewBox="0 0 160 38"><polygon points="17,8 27,27 7,27" fill="#0284C7"/><polygon points="17,14 23,27 11,27" fill="#F59E0B"/><text x="34" y="17" fill="#0369A1" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">VINPEARL</text><text x="34" y="29" fill="#32685B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">VINWONDERS &amp; SAFARI</text></svg>'
      },
      {
        name: 'Routine Hospitality',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="7" width="24" height="24" rx="7" fill="#32685B"/><text x="17" y="24" text-anchor="middle" fill="#FCD9BD" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="13">RH</text><text x="35" y="17" fill="#32685B" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">ROUTINE</text><text x="35" y="29" fill="#64748B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9.5">HOSPITALITY PHÚ QUỐC</text></svg>'
      },
      {
        name: 'Vietnam Airlines',
        svg: '<svg viewBox="0 0 160 38"><ellipse cx="17" cy="19" rx="11" ry="7" fill="#005B7F"/><path d="M11 20 Q17 12 23 20" stroke="#FBBF24" stroke-width="2.2" fill="none"/><text x="34" y="17" fill="#005B7F" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">VIETNAM AIRLINES</text><text x="34" y="29" fill="#B45309" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">GOLDEN LOTUS PARTNER</text></svg>'
      },
      {
        name: 'Vietjet Air',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="8" width="24" height="22" rx="6" fill="#E11D48"/><path d="M10 15 L17 24 L24 14" stroke="#FACC15" stroke-width="2.6" fill="none" stroke-linecap="round"/><text x="36" y="23" fill="#E11D48" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="14.5">Vietjet<tspan fill="#CA8A04">Air</tspan></text></svg>'
      },
      {
        name: 'Bamboo Airways',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="10" fill="#15803D"/><path d="M14 25 L14 13 M20 25 L20 13" stroke="#86EFAC" stroke-width="2.4" stroke-linecap="round"/><text x="34" y="17" fill="#15803D" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11.5">BAMBOO AIRWAYS</text><text x="34" y="29" fill="#0369A1" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">AVIATION PARTNER</text></svg>'
      },
      {
        name: 'JW Marriott Phu Quoc',
        svg: '<svg viewBox="0 0 160 38"><circle cx="17" cy="19" r="11" fill="#1E293B"/><text x="17" y="23" text-anchor="middle" fill="#FCD9BD" font-family="Cormorant Garamond,serif" font-weight="700" font-size="12">JW</text><text x="34" y="17" fill="#0F172A" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">JW MARRIOTT</text><text x="34" y="29" fill="#32685B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">EMERALD BAY RESORT</text></svg>'
      },
      {
        name: 'InterContinental Phu Quoc',
        svg: '<svg viewBox="0 0 160 38"><rect x="5" y="7" width="24" height="24" rx="12" fill="#0F766E"/><text x="17" y="23" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="11">IC</text><text x="35" y="17" fill="#0F766E" font-family="Plus Jakarta Sans,sans-serif" font-weight="800" font-size="10.5">INTERCONTINENTAL</text><text x="35" y="29" fill="#64748B" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="9">LONG BEACH RESORT</text></svg>'
      }
    ];

    function renderLogoMarquees() {
      var pressTrack = document.getElementById('press-marquee-track');
      var partnerTrack = document.getElementById('partner-marquee-track');

      if (pressTrack) {
        var pressItems = PRESS_LOGOS.map(function(item) {
          return '<div class="logo-img-card" title="' + item.name + '">' + item.svg + '</div>';
        }).join('');
        var pressClone = PRESS_LOGOS.map(function(item) {
          return '<div class="logo-img-card" aria-hidden="true">' + item.svg + '</div>';
        }).join('');
        pressTrack.innerHTML = pressItems + pressClone;
      }

      if (partnerTrack) {
        var partnerItems = PARTNER_LOGOS.map(function(item) {
          return '<div class="logo-img-card partner" title="' + item.name + '">' + item.svg + '</div>';
        }).join('');
        var partnerClone = PARTNER_LOGOS.map(function(item) {
          return '<div class="logo-img-card partner" aria-hidden="true">' + item.svg + '</div>';
        }).join('');
        partnerTrack.innerHTML = partnerItems + partnerClone;
      }
    }

    // MỞ RỘNG / THU GỌN THÊM GÓI COMBO NGHỈ DƯỠNG
    var isCombosExpanded = false;
    function toggleMoreCombos() {
      isCombosExpanded = !isCombosExpanded;
      var extras = document.querySelectorAll('.extra-combo-item');
      var btn = document.getElementById('btn-toggle-more-combos');

      for (var i = 0; i < extras.length; i++) {
        if (isCombosExpanded) extras[i].classList.remove('hidden');
        else extras[i].classList.add('hidden');
      }

      if (btn) {
        btn.textContent = isCombosExpanded ? 'Thu gọn combo ↑' : 'Xem thêm combo →';
      }
    }

    // 1. MULTI-BANNER HERO CAROUSEL (TỰ ĐỘNG CHUYỂN 6S/SLIDE + THANH TIẾN ĐỘ)
    var currentHeroIdx = 0;
    var heroSlides = document.querySelectorAll('.hero-slide');
    var heroDots = document.querySelectorAll('.hero-dot');
    var progressBar = document.getElementById('hero-progress-bar');
    var SLIDE_DURATION = 6000;
    var slideStartTime = Date.now();
    var slideAnimFrame = null;

    function renderHeroSlide(index) {
      var total = heroSlides.length;
      currentHeroIdx = (index + total) % total;

      for (var i = 0; i < total; i++) {
        if (i === currentHeroIdx) {
          heroSlides[i].classList.add('active');
          if (heroDots[i]) heroDots[i].classList.add('active');
        } else {
          heroSlides[i].classList.remove('active');
          if (heroDots[i]) heroDots[i].classList.remove('active');
        }
      }
      slideStartTime = Date.now();
    }

    function changeHeroSlide(delta) {
      renderHeroSlide(currentHeroIdx + delta);
    }

    function goToHeroSlide(index) {
      renderHeroSlide(index);
    }

    function tickHeroProgress() {
      var videoModalOpen = document.getElementById('video-modal').classList.contains('open');
      if (!videoModalOpen) {
        var elapsed = Date.now() - slideStartTime;
        var pct = Math.min(100, (elapsed / SLIDE_DURATION) * 100);
        if (progressBar) progressBar.style.width = pct + '%';
        if (elapsed >= SLIDE_DURATION) {
          renderHeroSlide(currentHeroIdx + 1);
        }
      }
      slideAnimFrame = requestAnimationFrame(tickHeroProgress);
    }

    // 2. VIDEO LIGHTBOX MODAL (HỖ TRỢ YOUTUBE & MP4 TRỰC TIẾP)
    var DEFAULT_MP4 = 'https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-a-beach-with-turquoise-water-42874-large.mp4';

    function openVideoModal() {
      var modal = document.getElementById('video-modal');
      var mp4Player = document.getElementById('modal-mp4-player');
      var ytPlayer = document.getElementById('modal-yt-player');
      modal.classList.add('open');

      if (!ytPlayer.classList.contains('hidden') && ytPlayer.src) {
        return;
      }
      mp4Player.classList.remove('hidden');
      ytPlayer.classList.add('hidden');
      mp4Player.play().catch(function() {});
    }

    function closeVideoModal() {
      var modal = document.getElementById('video-modal');
      var mp4Player = document.getElementById('modal-mp4-player');
      var ytPlayer = document.getElementById('modal-yt-player');
      modal.classList.remove('open');
      mp4Player.pause();
      if (!ytPlayer.classList.contains('hidden')) {
        var currentSrc = ytPlayer.src;
        ytPlayer.src = '';
        ytPlayer.src = currentSrc.replace('autoplay=1', 'autoplay=0');
      }
      slideStartTime = Date.now();
    }

    function extractYouTubeId(url) {
      var regExp = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
      var match = url.match(regExp);
      return match ? match[1] : null;
    }

    function loadCustomVideo() {
      var input = document.getElementById('custom-video-url');
      var rawUrl = (input.value || '').trim();
      var mp4Player = document.getElementById('modal-mp4-player');
      var mp4Source = document.getElementById('modal-mp4-source');
      var ytPlayer = document.getElementById('modal-yt-player');

      if (!rawUrl) {
        ytPlayer.classList.add('hidden');
        ytPlayer.src = '';
        mp4Player.classList.remove('hidden');
        mp4Source.src = DEFAULT_MP4;
        mp4Player.load();
        mp4Player.play().catch(function() {});
        return;
      }

      var ytId = extractYouTubeId(rawUrl);
      if (ytId) {
        mp4Player.pause();
        mp4Player.classList.add('hidden');
        ytPlayer.classList.remove('hidden');
        ytPlayer.src = 'https://www.youtube.com/embed/' + ytId + '?autoplay=1&rel=0';
      } else {
        ytPlayer.classList.add('hidden');
        ytPlayer.src = '';
        mp4Player.classList.remove('hidden');
        mp4Source.src = rawUrl;
        mp4Player.load();
        mp4Player.play().catch(function() {});
      }
    }

    // 3. HEADER MOBILE DRAWER & NGÔN NGỮ
    function toggleMobileDrawer(open) {
      var drawer = document.getElementById('mobile-drawer');
      if (!drawer) return;
      if (open) drawer.classList.add('open');
      else drawer.classList.remove('open');
    }

    // 4. TAB CHUYỂN TOUR TRONG NGÀY / TOUR TRỌN GÓI / TẤT CẢ
    function switchTourTab(mode) {
      var dayEl = document.getElementById('group-day-tours');
      var pkgEl = document.getElementById('group-package-tours');
      ['all', 'day', 'package'].forEach(function(m) {
        var btn = document.getElementById('tab-btn-' + m);
        if (!btn) return;
        if (m === mode) btn.classList.add('active');
        else btn.classList.remove('active');
      });

      if (mode === 'all') {
        dayEl.classList.remove('hidden');
        pkgEl.classList.remove('hidden');
      } else if (mode === 'day') {
        dayEl.classList.remove('hidden');
        pkgEl.classList.add('hidden');
      } else {
        dayEl.classList.add('hidden');
        pkgEl.classList.remove('hidden');
      }
    }

    // 5. MODAL ĐẶT DỊCH VỤ & BÁO GIÁ NHANH
    function openQuickModal(title, desc, priceTag, showFlightOption) {
      document.getElementById('qm-title').textContent = title;
      document.getElementById('qm-desc').textContent = desc;
      const price = document.getElementById('qm-price');
      price.dataset.priceVnd = priceTag;
      price.textContent = window.RootyLocale.priceText(priceTag);

      var dateInput = document.getElementById('qm-date');
      if (dateInput && !dateInput.value) {
        var tomorrow = new Date(Date.now() + 86400000).toISOString().split('T')[0];
        dateInput.min = tomorrow;
        dateInput.value = tomorrow;
      }

      var flightWrap = document.getElementById('qm-flight-wrap');
      var flightCheck = document.getElementById('qm-flight');
      if (flightCheck) flightCheck.checked = false;
      if (flightWrap) {
        if (showFlightOption) flightWrap.classList.remove('hidden');
        else flightWrap.classList.add('hidden');
      }

      document.getElementById('qm-form').classList.remove('hidden');
      document.getElementById('qm-success').classList.add('hidden');
      document.getElementById('quick-modal').classList.add('open');
    }

    function closeQuickModal() {
      document.getElementById('quick-modal').classList.remove('open');
    }

    function submitQuickForm(e) {
      e.preventDefault();
      var title = document.getElementById('qm-title').textContent;
      var name = document.getElementById('qm-name').value.trim();
      var phone = document.getElementById('qm-phone').value.trim();
      var adults = document.getElementById('qm-adults').value;
      var children = parseInt(document.getElementById('qm-children').value || '0', 10);
      var dateVal = document.getElementById('qm-date').value;
      var needFlight = document.getElementById('qm-flight').checked;

      var paxText = adults + ' người lớn' + (children > 0 ? ', ' + children + ' trẻ em' : '');
      var flightText = needFlight ? ' (kèm tư vấn Vé máy bay khứ hồi)' : '';

      document.getElementById('qm-success-msg').innerHTML =
        'Cảm ơn <strong>' + name + '</strong>! Điều hành Rooty Trip Phú Quốc đã tiếp nhận yêu cầu <strong>' + title + '</strong> (' + paxText + ', ngày đi ' + dateVal + flightText + ') và sẽ liên hệ qua Zalo <strong>' + phone + '</strong> ngay trong 5 phút.';

      document.getElementById('qm-form').classList.add('hidden');
      document.getElementById('qm-success').classList.remove('hidden');
    }

    // Khởi chạy Carousel & phím tắt ESC
    window.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeVideoModal();
        closeQuickModal();
        toggleMobileDrawer(false);
      }
    });

    renderLogoMarquees();
    slideAnimFrame = requestAnimationFrame(tickHeroProgress);
  