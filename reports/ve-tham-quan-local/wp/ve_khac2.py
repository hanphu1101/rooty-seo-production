"""Nội dung trang vé mới cho 3 sản phẩm: Kiss of the Sea (68718), Cầu Hôn (34829), Sunset Sanato (2448).

Cùng định dạng với ve_khac.py (nạp vào ô nhập ACF; sửa tiếp trong CMS).

Nguồn (đối chiếu 05/12/2026):
- Tên gói: ô «Loại gói dịch vụ» (p.text.m-tour) trên từng trang sản phẩm rootytrip.com — chép y tên theme.
- Mô tả, giờ, quy định, hoàn huỷ: phần mô tả trên từng trang sản phẩm.
- Giá Kiss of the Sea, Cầu Hôn và «combo Kiss tặng vé Cầu Hôn»: wiki 04.1 Vé Sun World, mục Sunset Town áp dụng từ 08/11/2026.
- Đã được chị Hân xác nhận: Kiss of the Sea 21:00–21:30, nghỉ thứ 3; Cầu Hôn 100.000 đ một giá, vé thường bị mời ra
  lúc 17:30 (không khuyên đứng trên cầu xem hoàng hôn; giờ đẹp 16:00–17:30, ngắm hoàng hôn từ bãi biển Sunset Town);
  vé show Symphony có kèm vé Cầu Hôn; Tripadvisor 4,9/5, 610 đánh giá.
- Ảnh (ID Media Library, tra qua /wp-json/wp/v2/media, đều gắn với chính sản phẩm):
  Kiss 68724 (ảnh đại diện) + 68729–68769 (kiss-of-the-sea-phu-quoc-1…9, gallery trang);
  Cầu Hôn 34840 (ảnh đại diện) + 34832–34850 (ve-cau-hon-kiss-bridge-phu-quoc, -1…-9, gallery trang);
  Sanato 62115 (ảnh đại diện) + 62106–62121 (gallery trang) + 34407/34411/34429 (wp-image trong bài).
Dòng nào chưa có nguồn thì không viết (giờ mở cửa Sanato, hoàn huỷ vé Cầu Hôn).
"""

from ve_khac import QR, L, DANH_GIA, CAU_HON

KHONG_T3 = ['1', '3', '4', '5', '6', '0']  # nghỉ thứ 3
HUY_SUN = L('**Huỷ vé:** huỷ trước 24 giờ hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn.',
            '**Thời tiết xấu:** show có thể tạm hoãn; vé được đổi ngày xem hoặc hoàn 100% nếu không sắp xếp lại được.')

# ---------------- Kiss of the Sea (68718) ----------------
VH_KISS = L('**Kiss of the Sea:** 21:00–21:30, nghỉ thứ 3.',
            '**Pháo hoa:** từ 21/06/2026, show kết màn bằng pháo hoa khoảng 4 phút (đến khi có thông báo mới).',
            '**Soát vé:** có mặt trước 20:30 ở cổng khán đài, Quảng trường Nụ Hôn (Sunset Town).',
            '**Trẻ em:** dưới 1 m miễn phí; từ 1 m tính như người lớn.',
            HUY_SUN)
KBG_KISS = L('Đưa đón', 'Ăn uống, chi tiêu cá nhân ngoài chương trình')
KISS_VE = {
    'the_tieu_de': 'Show Kiss of the Sea',
    'the_anh': 68724,
    'khu_vuc': ['nam', 'show'],
    'thoi_gian': 'Buổi tối',
    'the_loai': 'Show nhạc nước, laser và pháo hoa',
    'the_goc': 'Show tối',
    'the_nhan': 'Pháo hoa kết màn khoảng 4 phút\nCombo 2 vé tặng vé Cầu Hôn',
    'the_tick': 'Diễn 21:00–21:30 tại Sunset Town, nghỉ thứ 3',
    'tim': 'Vé Kiss of the Sea Kiss The Stars show nhạc nước pháo hoa Sunset Town',
    'gallery': [68724, 68729, 68734, 68739, 68759, 68769],
    'noi_bat': L('**Nhạc nước, laser, lửa và trình chiếu** trên nền biển đêm Sunset Town.',
                 '**Pháo hoa kết màn** khoảng 4 phút, triển khai lại từ 21/06/2026.',
                 '**Câu chuyện về tình yêu và biển cả** trên sân khấu ngoài trời cạnh Cầu Hôn.',
                 '**Diễn 21:00–21:30 mỗi tối, nghỉ thứ 3**; nên có mặt trước 20:30.',
                 '**Combo 2 vé tặng vé Cầu Hôn**.'),
    **DANH_GIA,
    'dia_diem': 'Sunset Town, An Thới, Nam đảo Phú Quốc',
    'tra_loi': ('Vé Kiss of the Sea giá 800.000 đ một khách, trẻ em từ 1 m cùng giá người lớn, trẻ dưới 1 m miễn phí. '
                'Show diễn 21:00–21:30 mỗi tối trừ thứ 3 tại Sunset Town (Nam đảo Phú Quốc), kết hợp nhạc nước, laser, lửa, '
                'trình chiếu và kết màn bằng pháo hoa khoảng 4 phút. Combo 2 vé giá 1.600.000 đ, tặng vé Cầu Hôn.'),
    'thong_so': [
        {'icon': '⏰', 'nhan': 'Giờ diễn', 'gia_tri': '21:00–21:30, nghỉ thứ 3'},
        {'icon': '🎆', 'nhan': 'Pháo hoa', 'gia_tri': 'Khoảng 4 phút cuối show'},
        {'icon': '📏', 'nhan': 'Trẻ em', 'gia_tri': 'Dưới 1 m miễn phí'},
        {'icon': '🎫', 'nhan': 'Vé QR', 'gia_tri': 'Nhận qua email, quét tại cổng'},
    ],
    'goi': [
        {'ten_goi': 'Kiss of the sea', 'thu': KHONG_T3, 'tieu_de': 'Vé Kiss of the Sea', 'nhan': 'Vé lẻ',
         'mo_ta': 'Vé xem show Kiss of the Sea 21:00–21:30 tại Sunset Town, mua theo từng khách.', 'anh': 68729,
         'bao_gom': L('Vé xem show Kiss of the Sea trong ngày đã chọn',
                      'Nhân viên tại khu vực show hướng dẫn cổng soát vé và khu ghế ngồi'),
         'khong_bao_gom': KBG_KISS,
         'cach_dung': L(QR, 'Có mặt trước 20:30 để soát vé và ổn định chỗ ngồi', 'Show nghỉ thứ 3: chọn ngày khác'),
         'van_hanh': VH_KISS},
        {'ten_goi': 'Vé Combo Kiss Of The Sea (2 vé)', 'thu': KHONG_T3, 'tieu_de': 'Combo Kiss of the Sea (2 vé)',
         'nhan': '800.000 đ/khách, tặng vé Cầu Hôn',
         'mo_ta': 'Giá 1.600.000 đ cho combo 2 vé xem Kiss of the Sea, tặng vé tham quan Cầu Hôn.', 'anh': 68734,
         'bao_gom': L('2 vé xem show Kiss of the Sea', 'Vé tham quan Cầu Hôn',
                      'Nhân viên tại khu vực show hướng dẫn cổng soát vé và khu ghế ngồi'),
         'khong_bao_gom': KBG_KISS,
         'cach_dung': L(QR, 'Có mặt trước 20:30 để soát vé và ổn định chỗ ngồi', CAU_HON),
         'van_hanh': VH_KISS},
    ],
    'goi_nguon': 'Giá theo bảng giá Sun World – Sunset Town áp dụng từ 08/11/2026.',
    'faq': [
        {'hoi': 'Vé Kiss of the Sea bao nhiêu tiền?',
         'dap': ('Vé Kiss of the Sea giá 800.000 đ một khách, trẻ em từ 1 m cùng giá người lớn, trẻ dưới 1 m miễn phí (bảng giá '
                 'Sun World từ 08/11/2026). Combo 2 vé giá 1.600.000 đ và tặng vé tham quan Cầu Hôn.')},
        {'hoi': 'Show Kiss of the Sea diễn mấy giờ?',
         'dap': 'Kiss of the Sea diễn 21:00–21:30 mỗi tối, nghỉ thứ 3. Nên có mặt trước 20:30 để soát vé, ổn định chỗ ngồi và chọn góc nhìn đẹp.'},
        {'hoi': 'Kiss of the Sea có bắn pháo hoa không?',
         'dap': 'Có. Từ 21/06/2026, show Kiss of the Sea kết màn bằng pháo hoa khoảng 4 phút, áp dụng đến khi Sun World có thông báo mới.'},
        {'hoi': 'Xem show Kiss of the Sea ở đâu?',
         'dap': ('Kiss of the Sea diễn ở Sunset Town (Thị trấn Hoàng Hôn), Nam đảo Phú Quốc. Khách soát vé tại cổng khán đài ở '
                 'Quảng trường Nụ Hôn; nhân viên hướng dẫn đúng cổng và khu ghế theo loại vé.')},
        {'hoi': 'Có xem được cả Symphony of the Sea và Kiss of the Sea trong một tối không?',
         'dap': ('Được. Symphony of the Sea diễn 19:30–20:05, Kiss of the Sea diễn 21:00–21:30, cùng ở Sunset Town. Rooty Trip có '
                 'gói Combo 2 Show cho cả hai show, đặt ở trang vé Symphony of the Sea.')},
        {'hoi': 'Huỷ vé Kiss of the Sea có được hoàn tiền không?',
         'dap': ('Huỷ trước 24 giờ được hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn. '
                 'Nếu show hoãn vì thời tiết xấu, vé được đổi ngày xem hoặc hoàn 100%.')},
    ],
}

# ---------------- Cầu Hôn (34829) ----------------
VH_CH = L('**Giờ tham quan:** 07:00 đến trước 17:30; tạm ngưng đón khách 17:30–20:15; từ 20:15 mở lại ở cổng phía Bắc Cầu Hôn.',
          '**Từ 21:45 đến 23:00** khách đi được từ cả hai đầu cầu.',
          '**Giờ đẹp trên cầu:** 16:00–17:30; vé thường được mời ra lúc 17:30, ngắm hoàng hôn từ bãi biển Sunset Town.',
          '**Trẻ em:** dưới 1 m miễn phí; từ 1 m giá như người lớn.')
CAU_HON_VE = {
    'the_tieu_de': 'Cầu Hôn Phú Quốc (Kiss Bridge)',
    'the_anh': 34840,
    'khu_vuc': ['nam'],
    'thoi_gian': '07:00–17:30 · sau 20:15',
    'the_loai': 'Cầu check-in trên biển',
    'the_goc': 'Biểu tượng Sunset Town',
    'the_nhan': 'Trẻ dưới 1 m miễn phí\nVé show Symphony đã kèm vé Cầu Hôn',
    'the_tick': 'Giờ đẹp trên cầu 16:00–17:30',
    'tim': 'Vé Cầu Hôn Phú Quốc Kiss Bridge Sunset Town',
    'gallery': [34840, 34850, 34848, 34846, 34844, 34842, 34834],
    'noi_bat': L('**Hai nhánh cầu chạm gần mà không nối liền**, cách nhau 50 cm, do kiến trúc sư Marco Casamonti (Ý) thiết kế theo tích Ngưu Lang – Chức Nữ.',
                 '**Giờ đẹp để chụp ảnh trên cầu: 16:00–17:30.**',
                 '**Ngắm hoàng hôn từ bãi biển Sunset Town**: vé thường được mời ra khỏi cầu lúc 17:30.',
                 '**Buổi tối mở lại từ 20:15**; từ 21:45 đến 23:00 đi được từ cả hai đầu cầu.',
                 '**Vé show Symphony of the Sea đã kèm vé Cầu Hôn**, không cần mua thêm.'),
    **DANH_GIA,
    'dia_diem': 'Sunset Town (Thị trấn Hoàng Hôn), An Thới, Nam đảo Phú Quốc',
    'tra_loi': ('Vé tham quan Cầu Hôn Phú Quốc giá 100.000 đ một khách, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí '
                '(bảng giá Sun World từ 08/11/2026). Vé vào cầu từ 07:00 đến trước 17:30 hoặc sau 20:15. Khách vé thường được '
                'mời ra lúc 17:30, nên giờ đẹp trên cầu là 16:00–17:30 và ngắm hoàng hôn từ bãi biển Sunset Town.'),
    'thong_so': [
        {'icon': '🕖', 'nhan': 'Giờ vào cầu', 'gia_tri': '07:00–17:30 · sau 20:15'},
        {'icon': '📸', 'nhan': 'Giờ đẹp trên cầu', 'gia_tri': '16:00–17:30'},
        {'icon': '📏', 'nhan': 'Trẻ em', 'gia_tri': 'Dưới 1 m miễn phí'},
        {'icon': '🎁', 'nhan': 'Kèm vé show', 'gia_tri': 'Vé Symphony of the Sea đã gồm vé Cầu Hôn'},
    ],
    'mot_gia': 1,
    'nhan_nl': 'Mỗi khách (từ 1 m)',
    'ghi_chu_gia': 'Một giá cho người lớn và trẻ em từ 1 m; dưới 1 m miễn phí',
    'goi': [
        {'ten_goi': 'Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15', 'tieu_de': 'Vé tham quan Cầu Hôn Phú Quốc',
         'nhan': 'Một giá 100.000 đ',
         'mo_ta': 'Vé lên Cầu Hôn ở Sunset Town, vào từ 07:00 đến trước 17:30 hoặc sau 20:15.', 'anh': 34848,
         'bao_gom': L('Vé tham quan Cầu Hôn (Kiss Bridge) trong ngày đã chọn'),
         'khong_bao_gom': L('Di chuyển đến Sunset Town', 'Ăn uống, chi phí cá nhân khác'),
         'cach_dung': L(QR, 'Vào cầu từ 07:00 đến trước 17:30, hoặc từ 20:15 ở cổng phía Bắc',
                        'Vé thường được mời ra lúc 17:30: lên cầu khoảng 16:00, xem hoàng hôn từ bãi biển Sunset Town'),
         'van_hanh': VH_CH},
    ],
    'goi_nguon': 'Giá theo bảng giá Sun World – Sunset Town áp dụng từ 08/11/2026.',
    'faq': [
        {'hoi': 'Vé Cầu Hôn Phú Quốc bao nhiêu tiền?',
         'dap': 'Vé tham quan Cầu Hôn giá 100.000 đ một khách, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026).'},
        {'hoi': 'Cầu Hôn Phú Quốc mở cửa mấy giờ?',
         'dap': ('Cầu Hôn đón khách từ 07:00 đến trước 17:30, tạm ngưng 17:30–20:15 và mở lại từ 20:15 ở cổng phía Bắc. '
                 'Từ 21:45 đến 23:00, khách đi được từ cả hai đầu cầu.')},
        {'hoi': 'Có đứng trên Cầu Hôn ngắm hoàng hôn được không?',
         'dap': ('Với vé thường thì không: khách được mời ra khỏi cầu lúc 17:30. Nên lên cầu khoảng 16:00–17:30 để chụp ảnh, '
                 'rồi ra bãi biển Sunset Town ngắm hoàng hôn.')},
        {'hoi': 'Mua vé Symphony of the Sea có cần mua thêm vé Cầu Hôn không?',
         'dap': 'Không. Vé show Symphony of the Sea đã kèm vé Cầu Hôn; combo 2 vé Kiss of the Sea cũng tặng vé Cầu Hôn.'},
        {'hoi': 'Đi Cầu Hôn Phú Quốc bằng cách nào?',
         'dap': ('Từ Dương Đông đi xe máy theo đường Bào (ĐT 975) hướng Nam khoảng 22 km đến Sunset Town. Xe bus Sun World miễn phí '
                 'đón ở đường Trần Hưng Đạo (Dương Đông) và khu Novotel (đường Bào); taxi hoặc Grab từ Dương Đông khoảng '
                 '300.000–500.000 đ/lượt.')},
    ],
}

# ---------------- Sunset Sanato Beach Club (2448) ----------------
VH_SN = L('**Trẻ em:** cao từ 130 cm trở xuống vào miễn phí; cao hơn 130 cm tính như người lớn.',
          '**Hoàn, huỷ, đổi ngày:** không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, '
          'bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.')
SANATO = {
    'the_tieu_de': 'Sunset Sanato Beach Club',
    'the_anh': 62115,
    'khu_vuc': ['nam'],
    'thoi_gian': '1/2 ngày',
    'the_loai': 'Beach club ngắm hoàng hôn',
    'the_goc': 'Ngắm hoàng hôn',
    'the_nhan': 'Hồ bơi miễn phí\nTrẻ từ 130 cm trở xuống miễn phí',
    'the_tick': 'Hoàng hôn trên biển Bãi Trường, nhiều tượng nghệ thuật check-in',
    'tim': 'Vé Sunset Sanato Beach Club Bãi Trường hoàng hôn check-in',
    'gallery': [62115, 62109, 62106, 62112, 62118, 62121, 34411, 34429, 34407],
    'noi_bat': L('**Ngắm hoàng hôn trên biển Bãi Trường**, mặt trời lặn thẳng xuống biển phía Tây.',
                 '**Tượng nghệ thuật trên bãi biển**: đàn voi khổng lồ đi trên biển, cổng trời tách từ khuôn mặt người khổng lồ, nón lá treo lơ lửng, tượng thiên thần.',
                 '**Nhà gỗ trên cây** với 2 buồng gỗ treo lơ lửng, ngồi hóng gió biển.',
                 '**Hồ bơi miễn phí**: mang theo đồ bơi nếu muốn bơi.',
                 '**Beach bar, ẩm thực và sự kiện âm nhạc** theo lịch tổ chức; ăn uống tính riêng.'),
    **DANH_GIA,
    'dia_diem': 'Phía Bắc Bãi Trường, Đường Bào, Phú Quốc',
    'tra_loi': ('Vé Sunset Sanato Beach Club giá 100.000 đ một khách; trẻ cao từ 130 cm trở xuống vào miễn phí. Vé gồm vào cổng '
                'khu beach club ở phía Bắc Bãi Trường, chụp ảnh với các tượng nghệ thuật trên bãi biển, ngắm hoàng hôn và tham gia '
                'sự kiện theo lịch tổ chức; ăn uống và di chuyển tính riêng.'),
    'thong_so': [
        {'icon': '🌅', 'nhan': 'Ngắm hoàng hôn', 'gia_tri': 'Biển Bãi Trường'},
        {'icon': '📏', 'nhan': 'Trẻ em', 'gia_tri': 'Từ 130 cm trở xuống miễn phí'},
        {'icon': '🏊', 'nhan': 'Hồ bơi', 'gia_tri': 'Miễn phí'},
        {'icon': '🍹', 'nhan': 'Ăn uống', 'gia_tri': 'Tính riêng'},
    ],
    'mot_gia': 1,
    'nhan_nl': 'Mỗi khách (cao trên 130 cm)',
    'ghi_chu_gia': 'Trẻ cao từ 130 cm trở xuống vào miễn phí',
    'goi': [
        {'ten_goi': 'Vé Sunset Sanato', 'tieu_de': 'Vé vào cổng Sunset Sanato Beach Club', 'nhan': 'Ngắm hoàng hôn',
         'mo_ta': 'Vào cổng Sunset Sanato Beach Club: chụp ảnh với tượng nghệ thuật, ngắm hoàng hôn, dùng hồ bơi miễn phí.',
         'anh': 62112,
         'bao_gom': L('Vé vào cổng Sunset Sanato Beach Club', 'Tham quan, chụp ảnh với các công trình nghệ thuật trên bãi biển',
                      'Ngắm hoàng hôn trên Bãi Trường', 'Tham gia sự kiện, hoạt động giải trí theo lịch tổ chức'),
         'khong_bao_gom': L('Di chuyển', 'Ăn uống', 'Dịch vụ thể thao trên biển', 'Chi phí cá nhân khác'),
         'cach_dung': L('Xuất trình vé tại cổng Sunset Sanato trong ngày đã chọn',
                        'Muốn chơi thể thao biển (tự trả phí) thì đến sớm, trước hoàng hôn',
                        'Mang đồ bơi, máy ảnh sạc đầy pin và sạc dự phòng'),
         'van_hanh': VH_SN},
    ],
    'goi_nguon': 'Giá theo trang sản phẩm Rooty Trip, đối chiếu 05/12/2026.',
    'faq': [
        {'hoi': 'Vé Sunset Sanato bao nhiêu tiền?',
         'dap': 'Vé vào cổng Sunset Sanato Beach Club giá 100.000 đ một khách (giá trên trang Rooty Trip, 12/2026). Trẻ cao từ 130 cm trở xuống vào miễn phí.'},
        {'hoi': 'Vé Sunset Sanato gồm những gì?',
         'dap': ('Vé Sunset Sanato gồm vào cổng khu beach club, chụp ảnh với các tượng nghệ thuật trên bãi biển, ngắm hoàng hôn trên '
                 'Bãi Trường và tham gia sự kiện theo lịch tổ chức. Ăn uống, di chuyển và thể thao biển tính riêng.')},
        {'hoi': 'Sunset Sanato Beach Club ở đâu?',
         'dap': 'Sunset Sanato Beach Club nằm ở phía Bắc Bãi Trường, khu Đường Bào, bờ Tây đảo Phú Quốc, nơi mặt trời lặn thẳng xuống biển.'},
        {'hoi': 'Đi Sunset Sanato nên mang gì?',
         'dap': ('Sunset Sanato có hồ bơi miễn phí nên mang theo đồ bơi; thêm máy ảnh sạc đầy pin, sạc dự phòng và vài bộ trang phục '
                 'để chụp ảnh với các tượng nghệ thuật trên bãi biển.')},
        {'hoi': 'Vé Sunset Sanato có hoàn, huỷ được không?',
         'dap': 'Vé Sunset Sanato không hoàn, huỷ hay đổi sau khi mua. Nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.'},
    ],
}

VE_KHAC2 = {68718: KISS_VE, 34829: CAU_HON_VE, 2448: SANATO}
