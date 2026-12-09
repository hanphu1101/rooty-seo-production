
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'sans-serif'],
                        heading: ['"Plus Jakarta Sans"', '"Be Vietnam Pro"', 'sans-serif'],
                    },
                    colors: {
                        rooty: {
                            teal: '#32685B',
                            tealDark: '#254F45',
                            tealLight: '#EDF5F3',
                            tealBorder: '#C2DDD6',
                            ocean: '#0A1D18',
                            oceanLight: '#122E26',
                            coral: '#EA580C',
                            amber: '#F59E0B',
                            sand: '#F8FAFC',
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(10, 29, 24, 0.08)',
                        'card': '0 4px 24px rgba(50, 104, 91, 0.08)',
                        'glow': '0 10px 30px -5px rgba(234, 88, 12, 0.4)',
                    }
                }
            }
        }
    
;

        // 1. DATA: 6 GÓI TOUR DOANH NGHIỆP PHÚ QUỐC TIÊU BIỂU
        const tourPackages = [
            {
                id: 'pkg-1',
                category: '3n2d',
                badge: 'Best Seller • 3N2Đ',
                title: 'Tour Đoàn Phú Quốc 3N2Đ: Bùng Nổ Team Building Bãi Khem & Gala Dinner Đêm Sao',
                duration: '3 Ngày 2 Đêm',
                size: '30 – 500 khách',
                hotel: 'Resort 4★ Bãi Trường / Dương Đông',
                price: '3.690.000đ/khách',
                image: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                highlights: ['Team Building bãi biển Bãi Khem', 'Gala Dinner sân khấu & LED', 'Cano 3 đảo Hòn Móng Tay – Mây Rút', 'Tặng Media & Flycam đoàn'],
                days: [
                    {
                        day: 'Ngày 1: Đón Sân Bay Phú Quốc – Check-in Sunset Town – Cầu Hôn',
                        detail: 'Xe đời mới & HDV Rooty Trip đón đoàn tại sân bay Phú Quốc. Dùng bữa trưa đặc sản gỏi cá trích, nhận phòng Resort 4★. Chiều tham quan Thị trấn Hoàng Hôn (Sunset Town), check-in Cầu Hôn (Kiss Bridge) và thưởng thức show diễn nghệ thuật.'
                    },
                    {
                        day: 'Ngày 2: Cano Riêng 3 Đảo – Team Building Bãi Khem – Gala Dinner Bùng Nổ',
                        detail: 'Sáng lên cano riêng khám phá Hòn Móng Tay, Hòn Gầm Ghì (lặn ngắm san hô), dùng bữa trưa hải sản trên đảo. Chiều tập trung tại Bãi Khem tham gia chương trình Team Building độc bản. Tối bùng nổ cảm xúc với Gala Dinner vinh danh & bốc thăm trúng thưởng.'
                    },
                    {
                        day: 'Ngày 3: Tham Quan Cơ Sở Đặc Sản – Tiễn Sân Bay Phú Quốc',
                        detail: 'Dùng buffet sáng tại Resort, tự do tắm biển/hồ bơi. Đoàn tham quan Vườn tiêu, Nhà thùng nước mắm truyền thống, mua sắm đặc sản làm quà. Xe tiễn đoàn ra sân bay Phú Quốc, bàn giao kho ảnh & video recap.'
                    }
                ]
            },
            {
                id: 'pkg-2',
                category: '3n2d',
                badge: 'VIP Experience • 3N2Đ',
                title: 'Tour Đoàn Phú Quốc 3N2Đ VIP: Private Cano 3 Đảo & Tiệc Hoàng Hôn Địa Trung Hải',
                duration: '3 Ngày 2 Đêm',
                size: '30 – 250 khách',
                hotel: 'Khách sạn 4-5★ Sunset Town',
                price: '4.450.000đ/khách',
                image: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80',
                highlights: ['Lưu trú tại trung tâm Sunset Town', 'Private Cano VIP + SUP & Flycam', 'Gala Dinner view biển ngắm pháo hoa', 'Cáp treo vượt biển Hòn Thơm'],
                days: [
                    {
                        day: 'Ngày 1: Đón Đoàn – Trải Nghiệm Cáp Treo Hòn Thơm – Sunset Town',
                        detail: 'Đón sân bay Phú Quốc, dùng bữa trưa hải sản. Chiều trải nghiệm tuyến cáp treo 3 dây vượt biển dài nhất thế giới sang Hòn Thơm, vui chơi tại công viên nước Aquatopia. Nhận phòng khách sạn boutique tại Sunset Town.'
                    },
                    {
                        day: 'Ngày 2: Private Cano Khám Phá Đảo Ngọc – Team Building – Gala Pháo Hoa',
                        detail: 'Hành trình cano riêng khám phá quần đảo An Thới, chụp ảnh ván SUP & Flycam miễn phí từng thành viên. Chiều Team Building gắn kết trên bãi biển. Tối Gala Dinner tại nhà hàng ven biển kết hợp ngắm pháo hoa Kiss of the Sea.'
                    },
                    {
                        day: 'Ngày 3: Dinh Cậu – Chùa Hộ Quốc – Tiễn Đoàn',
                        detail: 'Buffet sáng, tham quan Chùa Hộ Quốc tựa sơn hướng thủy tuyệt đẹp. Dùng bữa trưa, mua sắm ngọc trai & đặc sản Phú Quốc trước khi ra sân bay.'
                    }
                ]
            },
            {
                id: 'pkg-3',
                category: '4n3d',
                badge: 'Gia Đình & Nhân Viên • 4N3Đ',
                title: 'Tour Đoàn Phú Quốc 4N3Đ Trọn Gói: Nam Đảo – Hòn Thơm – VinWonders & Safari',
                duration: '4 Ngày 3 Đêm',
                size: '40 – 500 khách',
                hotel: 'Resort 4★ (2 đêm Nam/Trung tâm + 1 đêm Bắc Đảo)',
                price: '5.390.000đ/khách',
                image: 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=800&q=80',
                highlights: ['Tối ưu cho đoàn có gia đình & trẻ nhỏ', 'Trọn gói VinWonders & Vinpearl Safari', 'Khám phá Grand World không ngủ', 'Team Building + Gala Dinner hoành tráng'],
                days: [
                    {
                        day: 'Ngày 1: Đón Sân Bay – Dinh Cậu – Grand World Thành Phố Không Ngủ',
                        detail: 'Đón đoàn tại sân bay Phú Quốc, nhận phòng khu vực Bắc Đảo. Chiều dạo chơi Grand World, đi thuyền trên sông Venice, xem show Tinh Hoa Việt Nam.'
                    },
                    {
                        day: 'Ngày 2: Vinpearl Safari – Công Viên Chủ Đề VinWonders',
                        detail: 'Sáng tham quan vườn thú bán hoang dã Vinpearl Safari. Chiều thỏa sức chinh phục hơn 100 trò chơi tại VinWonders và thủy cung Cung Điện Hải Vương.'
                    },
                    {
                        day: 'Ngày 3: Nam Đảo Cano 3 Đảo – Team Building – Gala Dinner',
                        detail: 'Di chuyển về Nam Đảo, trải nghiệm tour cano 3 đảo VIP. Chiều tham gia Team Building bãi biển và đêm tiệc Gala Dinner ấm cúng gắn kết đại gia đình công ty.'
                    },
                    {
                        day: 'Ngày 4: Thư Giãn Resort – Mua Sắm Đặc Sản – Tiễn Sân Bay',
                        detail: 'Tự do nghỉ dưỡng tại Resort, thưởng thức đặc sản bún quậy Kiến Xây, mua sắm quà lưu niệm và tiễn sân bay Phú Quốc.'
                    }
                ]
            },
            {
                id: 'pkg-4',
                category: 'mice',
                badge: 'MICE & Hội Nghị • 3N2Đ',
                title: 'Gói MICE & Hội Nghị 3N2Đ Tại Vinpearl / Wyndham Grand Phú Quốc',
                duration: '3 Ngày 2 Đêm',
                size: '80 – 1.000+ khách',
                hotel: 'Resort 5★ Vinpearl / Wyndham Grand',
                price: '4.890.000đ/khách',
                image: 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=800&q=80',
                highlights: ['Ballroom hội nghị 5★ chuẩn quốc tế', 'Tea-break 2 buổi + Hệ thống LED/Audio', 'Gala Dinner vinh danh đối tác', 'Hỗ trợ truyền thông & quay phim sự kiện'],
                days: [
                    {
                        day: 'Ngày 1: Đón Tiếp VIP Sân Bay – Check-in Resort 5★ – Tiệc Chào Mừng',
                        detail: 'Đón đoàn bằng đội xe đồng bộ, làm thủ tục check-in ưu tiên tại Resort 5★. Chiều chạy thử chương trình (Rehearsal) tại Ballroom. Tối tiệc chào mừng thân mật.'
                    },
                    {
                        day: 'Ngày 2: Hội Nghị Khách Hàng / Kick-Off – Gala Dinner Đẳng Cấp',
                        detail: 'Cả ngày tổ chức Hội nghị tại Ballroom tiêu chuẩn quốc tế (bao gồm 2 tiệc trà Tea-break, màn hình LED, âm thanh hội nghị). Tối Gala Dinner sang trọng tôn vinh đối tác & nhân sự xuất sắc.'
                    },
                    {
                        day: 'Ngày 3: Tham Quan Bắc Đảo / Safari – Tiễn Đoàn',
                        detail: 'Buffet sáng tại Resort, tự do trải nghiệm tiện ích 5★ hoặc tham quan Vinpearl Safari trước khi xe tiễn đoàn ra sân bay.'
                    }
                ]
            },
            {
                id: 'pkg-5',
                category: 'mice',
                badge: 'Executive VIP • 3N2Đ',
                title: 'Gói Incentive Travel 3N2Đ Dành Cho Ban Lãnh Đạo / Top Sales',
                duration: '3 Ngày 2 Đêm',
                size: '15 – 60 khách',
                hotel: 'Resort 5★ Bãi Khem (JW Marriott / Premier Village)',
                price: '6.950.000đ/khách',
                image: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
                highlights: ['Nghỉ dưỡng Biệt thự biển 5★ Bãi Khem', 'Du thuyền riêng ngắm hoàng hôn & câu cá', 'Tiệc tối Fine Dining riêng tư bên bờ biển', 'Tùy chọn trải nghiệm Golf 18 hố'],
                days: [
                    {
                        day: 'Ngày 1: Đón VIP – Nghỉ Dưỡng Villa 5★ Bãi Khem',
                        detail: 'Xe limousine / xe VIP đón sân bay, nhận phòng Resort 5★ đẳng cấp tại Bãi Khem. Tự do tận hưởng spa, hồ bơi vô cực và tiệc tối hải sản thượng hạng.'
                    },
                    {
                        day: 'Ngày 2: Du Thuyền Riêng Khám Phá Đảo – Tiệc Tối Riêng Tư Bãi Biển',
                        detail: 'Trải nghiệm du thuyền riêng tham quan các hòn đảo hoang sơ phía Nam, lặn ngắm san hô, thưởng thức tiệc nhẹ trên boong tàu. Tối tổ chức tiệc tri ân Top Sales bên bờ biển.'
                    },
                    {
                        day: 'Ngày 3: Trải Nghiệm Golf / Thư Giãn – Tiễn Sân Bay',
                        detail: 'Tự do chơi Golf hoặc nghỉ dưỡng tại biệt thự biển. Xe VIP tiễn đoàn ra sân bay Phú Quốc.'
                    }
                ]
            },
            {
                id: 'pkg-6',
                category: '3n2d',
                badge: 'Tối Ưu Ngân Sách • 3N2Đ',
                title: 'Tour Company Trip Tiết Kiệm 3N2Đ: Khám Phá Đảo Ngọc Chuẩn Bản Địa',
                duration: '3 Ngày 2 Đêm',
                size: '25 – 300 khách',
                hotel: 'Khách sạn 3★+ Trung tâm Dương Đông',
                price: '2.890.000đ/khách',
                image: 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=800&q=80',
                highlights: ['Tối ưu ngân sách cho doanh nghiệp SME', 'Vẫn đầy đủ Team Building + Gala Dinner', 'Khám phá trọn vẹn Nam Đảo & Chợ Đêm', 'Tặng gói chụp ảnh đoàn chuyên nghiệp'],
                days: [
                    {
                        day: 'Ngày 1: Đón Sân Bay – Check-in Nam Đảo – Chợ Đêm Phú Quốc',
                        detail: 'Đón đoàn tại sân bay, nhận phòng khách sạn 3★+ gần biển. Chiều tham quan Sunset Town, Chùa Hộ Quốc. Tối tự do khám phá ẩm thực Chợ Đêm Phú Quốc.'
                    },
                    {
                        day: 'Ngày 2: Tour Cano Đảo – Team Building Bãi Biển – Gala Dinner',
                        detail: 'Sáng trải nghiệm tour cano khám phá đảo hoang sơ. Chiều tổ chức Team Building sôi động tại bãi biển. Tối Gala Dinner vui nhộn với thực đơn hải sản địa phương.'
                    },
                    {
                        day: 'Ngày 3: Tham Quan Cơ Sở Đặc Sản – Tiễn Sân Bay',
                        detail: 'Ăn sáng, tham quan cơ sở sản xuất rượu sim, nước mắm, tiêu Phú Quốc và tiễn đoàn ra sân bay.'
                    }
                ]
            }
        ];

        // 2. DATA: CASE STUDIES CHI TIẾT
        const caseStudies = [
            {
                tag: 'Tập Đoàn Công Nghệ • 320 Nhân Sự • 3N2Đ',
                title: 'Hành Trình "Vượt Sóng Vươn Xa" Tại Bãi Khem & Sunset Town',
                img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
                stats: [
                    { label: 'Quy mô', val: '320 Khách' },
                    { label: 'Đội tàu', val: '8 Cano riêng' },
                    { label: 'Gala Dinner', val: '32 Bàn tiệc' }
                ],
                challenge: 'Đoàn có quy mô lớn tới 320 nhân sự bay từ cả Hà Nội và TP.HCM lệch khung giờ, yêu cầu di chuyển ra đảo đồng loạt và tổ chức Team Building kết hợp Gala Dinner quy mô lớn nhưng vẫn đảm bảo an toàn tuyệt đối.',
                solution: 'Rooty Trip bố trí 8 điều hành viên chuyên trách chia theo 8 màu áo đội, huy động 8 xe 45 chỗ và 8 cano riêng xuất bến đồng loạt tại cảng An Thới. Thiết kế 8 trạm Team Building liên hoàn tại Bãi Khem và dựng sân khấu LED 40m² trong nhà hàng tiệc.',
                feedback: '"Đội ngũ Rooty Trip tại Phú Quốc điều phối quá mượt mà. 320 anh em ai cũng có ảnh đẹp mang về, video recap chiếu ngay đêm Gala khiến cả hội trường vỡ òa!" – Chị Minh Thư, Trưởng phòng Nhân sự.'
            },
            {
                tag: 'Hội Nghị Tri Ân • 180 Đối Tác • MICE 5★',
                title: 'Hội Nghị Khách Hàng VIP & Đêm Nhạc Acoustic Bãi Biển',
                img: 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800&q=80',
                stats: [
                    { label: 'Khách mời', val: '180 Đối tác' },
                    { label: 'Địa điểm', val: 'Wyndham Grand' },
                    { label: 'Hài lòng', val: '4.95 / 5.0' }
                ],
                challenge: 'Yêu cầu chuẩn mực đón tiếp khắt khe cho 180 đại lý & đối tác chiến lược toàn quốc, kết hợp hội nghị trang trọng ban ngày và không gian giao lưu thư giãn, tinh tế vào buổi tối.',
                solution: 'Setup Ballroom hội nghị tiêu chuẩn 5 sao tại Wyndham Grand Phú Quốc với hệ thống âm thanh ánh sáng hiện đại. Buổi tối chuyển đổi không gian sang tiệc BBQ hải sản bên bờ biển kèm ban nhạc Acoustic và pháo hoa tầm thấp.',
                feedback: '"Làm việc trực tiếp với đầu mối tại Phú Quốc giúp công ty tiết kiệm được gần 20% chi phí so với báo giá qua agency trung gian mà chất lượng chăm sóc khách VIP lại vượt mong đợi." – Anh Hoàng Nam, Giám đốc Marketing.'
            },
            {
                tag: 'Công Ty Dược Phẩm • 95 Thành Viên • 3N2Đ',
                title: 'Chuyến Đi Gắn Kết Nam Đảo & Video Highlight 4K Flycam',
                img: 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=800&q=80',
                stats: [
                    { label: 'Quy mô', val: '95 Thành viên' },
                    { label: 'Điểm nhấn', val: 'Cáp treo Hòn Thơm' },
                    { label: 'Quà tặng', val: 'Video 4K Flycam' }
                ],
                challenge: 'Đoàn có nhiều độ tuổi khác nhau từ Gen Z đến quản lý trung niên, cần lịch trình cân bằng giữa vận động gắn kết và tham quan nghỉ dưỡng nhẹ nhàng, không bị mệt.',
                solution: 'Thiết kế lịch trình tinh gọn tại Nam Đảo, kết hợp cáp treo vượt biển Hòn Thơm ngắm toàn cảnh biển đảo từ trên cao và kịch bản Team Building "Trí tuệ & Đồng đội" nhẹ nhàng nhưng giàu tiếng cười.',
                feedback: '"Cảm ơn Rooty Trip đã lo chu đáo từ bữa ăn kiêng cho nhân sự đến từng tấm ảnh flycam trên đảo. Chắc chắn năm sau công ty sẽ tiếp tục đồng hành." – Chị Thanh Hà, Hành chính Nhân sự.'
            }
        ];

        // 3. RENDER TOUR PACKAGES
        function renderPackages(filter = 'all') {
            const grid = document.getElementById('tour-packages-grid');
            const filtered = filter === 'all' ? tourPackages : tourPackages.filter(p => p.category === filter);

            grid.innerHTML = filtered.map(pkg => `
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-card overflow-hidden flex flex-col justify-between hover:border-rooty-teal/50 hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="relative h-52 overflow-hidden">
                            <img src="${pkg.image}" onerror="this.src='https://placehold.co/700x450/006D77/FFFFFF?text=Rooty+Trip+Phu+Quoc'" alt="${pkg.title}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 bg-rooty-ocean/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                                ${pkg.badge}
                            </div>
                            <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm text-rooty-ocean text-xs font-extrabold px-3 py-1 rounded-xl shadow">
                                <i class="fa-solid fa-users text-rooty-teal mr-1"></i> ${pkg.size}
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="text-xs font-semibold text-rooty-teal mb-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-hotel"></i> ${pkg.hotel}
                            </div>
                            <h3 class="font-heading font-bold text-lg text-rooty-ocean leading-snug line-clamp-2">
                                ${pkg.title}
                            </h3>

                            <ul class="mt-4 space-y-2 text-xs sm:text-sm text-slate-600">
                                ${pkg.highlights.map(h => `
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-circle-check text-rooty-teal text-xs shrink-0"></i>
                                        <span>${h}</span>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 border-t border-slate-100 bg-slate-50/60">
                        <div class="flex items-baseline justify-between mb-4">
                            <span class="text-xs text-slate-500 font-medium">Trọn gói chỉ từ:</span>
                            <span class="font-heading font-extrabold text-lg text-rooty-coral">${pkg.price}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <button onclick="openItineraryModal('${pkg.id}')" class="py-2.5 px-3 rounded-xl border border-rooty-teal text-rooty-teal hover:bg-rooty-tealLight font-bold text-xs transition-colors">
                                Xem Lịch Trình Mẫu
                            </button>
                            <button onclick="selectPackageForQuote('${pkg.id}')" class="py-2.5 px-3 rounded-xl bg-rooty-teal hover:bg-rooty-tealDark text-white font-bold text-xs shadow-sm transition-colors">
                                Báo Giá Đoàn Này
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Filter Event Listeners
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('active', 'bg-rooty-teal', 'text-white', 'shadow-sm');
                    b.classList.add('bg-slate-100', 'text-slate-700');
                });
                btn.classList.add('active', 'bg-rooty-teal', 'text-white', 'shadow-sm');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
                renderPackages(btn.dataset.filter);
            });
        });

        // 4. MODAL FUNCTIONS (ITINERARY, CASE STUDY, FEEDBACK)
        function openItineraryModal(pkgId) {
            const pkg = tourPackages.find(p => p.id === pkgId);
            if (!pkg) return;

            document.getElementById('modal-tour-badge').textContent = pkg.badge;
            document.getElementById('modal-tour-title').textContent = pkg.title;
            document.getElementById('modal-tour-duration').textContent = pkg.duration;
            document.getElementById('modal-tour-size').textContent = pkg.size;
            document.getElementById('modal-tour-price').textContent = pkg.price;

            const daysContainer = document.getElementById('modal-tour-days');
            daysContainer.innerHTML = pkg.days.map((d, idx) => `
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center gap-2 font-heading font-bold text-sm text-rooty-teal mb-1.5">
                        <span class="w-6 h-6 rounded-full bg-rooty-teal text-white text-xs flex items-center justify-center shrink-0">${idx + 1}</span>
                        <span>${d.day}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pl-8">${d.detail}</p>
                </div>
            `).join('');

            const selectBtn = document.getElementById('modal-select-tour-btn');
            selectBtn.onclick = () => {
                closeModal('itinerary-modal');
                selectPackageForQuote(pkg.id);
            };

            showModal('itinerary-modal');
        }

        function openCaseModal(index) {
            const cs = caseStudies[index];
            if (!cs) return;

            document.getElementById('case-modal-img').src = cs.img;
            document.getElementById('case-modal-tag').textContent = cs.tag;
            document.getElementById('case-modal-title').textContent = cs.title;
            document.getElementById('case-modal-challenge').textContent = cs.challenge;
            document.getElementById('case-modal-solution').textContent = cs.solution;
            document.getElementById('case-modal-feedback').textContent = cs.feedback;

            document.getElementById('case-modal-stats').innerHTML = cs.stats.map(s => `
                <div class="p-2.5 rounded-xl bg-rooty-sand border border-slate-200">
                    <div class="text-[11px] text-slate-500">${s.label}</div>
                    <div class="font-extrabold text-xs sm:text-sm text-rooty-ocean mt-0.5">${s.val}</div>
                </div>
            `).join('');

            showModal('case-modal');
        }

        function openZaloModal() {
            document.getElementById('feedback-icon').className = 'w-16 h-16 rounded-2xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-3xl mx-auto mb-4 font-extrabold';
            document.getElementById('feedback-icon').innerHTML = 'Zalo';
            document.getElementById('feedback-title').textContent = 'Kết Nối Zalo Phòng Đoàn Rooty Trip';
            document.getElementById('feedback-message').textContent = 'Chuyên viên phụ trách MICE & Corporate tại Phú Quốc đang trực tuyến sẵn sàng gửi kịch bản mẫu và báo giá nhanh qua Zalo.';
            document.getElementById('feedback-summary').innerHTML = `
                <p><strong>• Zalo Official / Hotline:</strong> 0886 068 886 (Rooty Trip MICE)</p>
                <p><strong>• Thời gian phản hồi:</strong> Dưới 5 phút trong giờ hành chính</p>
                <p><strong>• Hỗ trợ:</strong> Gửi Hồ sơ năng lực, Bảng giá Resort & Kịch bản Team Building mẫu</p>
            `;
            showModal('feedback-modal');
        }

        function showModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // Close modals on backdrop click
        ['itinerary-modal', 'case-modal', 'feedback-modal'].forEach(id => {
            document.getElementById(id).addEventListener('click', (e) => {
                if (e.target.id === id) closeModal(id);
            });
        });

        // 5. SELECT PACKAGE -> AUTO-FILL PROPOSAL FORM
        function selectPackageForQuote(pkgId) {
            const pkg = tourPackages.find(p => p.id === pkgId);
            if (!pkg) return;

            const badge = document.getElementById('selected-package-badge');
            badge.textContent = 'Đang chọn: ' + pkg.badge;
            badge.classList.remove('hidden');

            // Match duration
            const durVal = pkg.duration.includes('4') ? '4N3Đ' : '3N2Đ';
            document.querySelectorAll('.dur-btn').forEach(btn => {
                if (btn.dataset.val === durVal) btn.click();
            });

            // Match hotel tier
            let hotelVal = '4★ Tiêu chuẩn';
            if (pkg.hotel.includes('5★')) hotelVal = '5★ Cao cấp';
            else if (pkg.hotel.includes('3★')) hotelVal = '3★ Tiết kiệm';

            document.querySelectorAll('.hotel-btn').forEach(btn => {
                if (btn.dataset.val === hotelVal) btn.click();
            });

            document.getElementById('bao-gia').scrollIntoView({ behavior: 'smooth' });
        }

        function preselectService(serviceName) {
            document.querySelectorAll('.service-cb').forEach(cb => {
                if (cb.value === serviceName) cb.checked = true;
            });
        }

        // 6. INTERACTIVE PROPOSAL BUILDER & LIVE PRICE ESTIMATOR
        function updateLiveEstimate() {
            const dur = document.getElementById('duration-input').value;
            const hotel = document.getElementById('hotel-input').value;
            const checkedServices = Array.from(document.querySelectorAll('.service-cb:checked')).map(c => c.value);

            let baseMin = 2850000;
            let baseMax = 3450000;

            if (dur === '2N1Đ') { baseMin -= 700000; baseMax -= 750000; }
            if (dur === '4N3Đ') { baseMin += 1250000; baseMax += 1450000; }

            if (hotel === '4★ Tiêu chuẩn') { baseMin += 600000; baseMax += 750000; }
            if (hotel === '5★ Cao cấp') { baseMin += 1950000; baseMax += 2450000; }

            if (checkedServices.includes('Vé máy bay đoàn')) { baseMin += 2200000; baseMax += 2800000; }
            if (checkedServices.includes('VinWonders/Safari')) { baseMin += 950000; baseMax += 1150000; }

            const fmt = (num) => num.toLocaleString('vi-VN') + 'đ';
            document.getElementById('live-estimate-price').innerHTML = `${fmt(baseMin)} – ${fmt(baseMax)} <span class="text-sm font-normal text-white">/ khách</span>`;
            
            const svcText = checkedServices.length > 0 ? checkedServices.join(', ') : 'Lưu trú & Ăn uống trọn gói';
            document.getElementById('live-estimate-desc').textContent = `Gói ${dur} (${hotel}) • Bao gồm: ${svcText} + Tặng Media & Flycam.`;
        }

        // Duration buttons
        document.querySelectorAll('.dur-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.dur-btn').forEach(b => {
                    b.classList.remove('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal');
                    b.classList.add('border', 'border-slate-200', 'text-slate-700');
                });
                btn.classList.add('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal');
                btn.classList.remove('border', 'border-slate-200', 'text-slate-700');
                document.getElementById('duration-input').value = btn.dataset.val;
                updateLiveEstimate();
            });
        });

        // Hotel tier buttons
        document.querySelectorAll('.hotel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.hotel-btn').forEach(b => {
                    b.classList.remove('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal');
                    b.classList.add('border', 'border-slate-200', 'text-slate-700');
                });
                btn.classList.add('active', 'border-2', 'border-rooty-teal', 'bg-rooty-tealLight', 'text-rooty-teal');
                btn.classList.remove('border', 'border-slate-200', 'text-slate-700');
                document.getElementById('hotel-input').value = btn.dataset.val;
                updateLiveEstimate();
            });
        });

        document.querySelectorAll('.service-cb').forEach(cb => {
            cb.addEventListener('change', updateLiveEstimate);
        });

        // Form Submission Handler
        document.getElementById('proposal-form').addEventListener('submit', (e) => {
            e.preventDefault();

            const name = document.getElementById('contact-name').value.trim();
            const phone = document.getElementById('contact-phone').value.trim();
            const company = document.getElementById('company-name').value.trim();
            const size = document.getElementById('group-size').value;
            const dur = document.getElementById('duration-input').value;
            const hotel = document.getElementById('hotel-input').value;
            const services = Array.from(document.querySelectorAll('.service-cb:checked')).map(c => c.value);

            document.getElementById('feedback-icon').className = 'w-16 h-16 rounded-2xl bg-rooty-tealLight text-rooty-teal flex items-center justify-center text-3xl mx-auto mb-4';
            document.getElementById('feedback-icon').innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            document.getElementById('feedback-title').textContent = 'Gửi Yêu Cầu Báo Giá Thành Công!';
            document.getElementById('feedback-message').textContent = `Cảm ơn ${name} (${company}). Chuyên viên MICE tại trụ sở Phú Quốc của Rooty Trip đã nhận được thông tin và sẽ gửi 2 phương án kịch bản + báo giá chi tiết qua Zalo/SĐT ${phone} trong vòng 2 giờ.`;

            document.getElementById('feedback-summary').innerHTML = `
                <p><strong>• Doanh nghiệp:</strong> ${company} (${size})</p>
                <p><strong>• Thời gian & Lưu trú:</strong> ${dur} – ${hotel}</p>
                <p><strong>• Hạng mục yêu cầu:</strong> ${services.length ? services.join(', ') : 'Tour trọn gói tiêu chuẩn'}</p>
                <p><strong>• Ưu đãi đính kèm:</strong> Miễn phí thiết kế Backdrop & Ekip Media Flycam đoàn</p>
            `;

            showModal('feedback-modal');
            e.target.reset();
        });

        // 7. MOBILE MENU TOGGLE
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });

        // Initialize on load
        window.addEventListener('DOMContentLoaded', () => {
            renderPackages('all');
            updateLiveEstimate();
        });
    