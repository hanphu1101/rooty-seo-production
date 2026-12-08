"""Nội dung trang vé mới cho 5 sản phẩm còn lại (nạp vào ô nhập ACF; sửa tiếp trong CMS).

Nguồn (đối chiếu 05/12/2026):
- Tên gói + giá NL/TE: ô «Loại gói dịch vụ» trên từng trang sản phẩm rootytrip.com.
- Giá người cao tuổi: wiki 04.2 Vé VinWonders – Safari – Grand World (từ 01/10/2026).
- Giờ, quy định, hoàn huỷ: phần mô tả trên từng trang sản phẩm. Sun World (Symphony): wiki 04.1, Kiss of the Sea 21:00.
- Seawalker: trang sản phẩm + wiki 04.3 (một giá cho mọi khách).
Chỗ chưa có nguồn ghi [CẦN KIỂM CHỨNG].
"""

QR = 'Nhận mã QR qua email sau khi thanh toán'
TREM = '**Trẻ em:** dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.'
HUY_VIN = ('**Hoàn, huỷ, đổi ngày:** không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, '
           'bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.')
CT60 = '**Người cao tuổi:** từ 60 tuổi, mang CCCD hoặc hộ chiếu để xuất trình tại cổng.'
DANH_GIA = {'diem': '4,9/5', 'diem_chu': '610 đánh giá Tripadvisor'}


def L(*dong):
    return '\n'.join(dong)


# ---------------- VinWonders (1524) ----------------
VH_VW = L('**Giờ mở cửa VinWonders:** 09:00–21:00, ngừng nhận khách sau 19:00.',
          '**Show Once:** 19:00–19:20 tại Lâu đài Huyền bí; nàng tiên cá ở Cung điện Hải Vương 11:00 và 14:00.',
          TREM, CT60, HUY_VIN)
VW = {
    'gallery': [87692, 87723, 87729, 87735],
    'noi_bat': L('**Hơn 100 trò chơi** từ nhẹ nhàng đến cảm giác mạnh, chia trong 6 phân khu.',
                 '**Cung điện Hải Vương**: thủy cung hình rùa, có màn nàng tiên cá lúc 11:00 và 14:00.',
                 '**Công viên nước** nhiều đường trượt ống, đã gồm trong vé.',
                 '**Show thực cảnh Once** lúc 19:00–19:20 mỗi tối.',
                 '**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé VinWonders lẻ.'),
    **DANH_GIA,
    'dia_diem': 'Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc',
    'tra_loi': ('Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi '
                'từ 60 tuổi; trẻ dưới 1 m miễn phí. Vé gồm vào cổng các phân khu trò chơi, công viên nước và show Once, tặng vé '
                'Bảo Tàng Gấu ở Grand World. VinWonders mở 09:00–21:00, nhận khách đến 19:00.'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': 'Giờ mở cửa', 'gia_tri': '09:00–21:00, nhận khách đến 19:00'},
        {'icon': '🎫', 'nhan': 'Vé QR', 'gia_tri': 'Nhận qua email, quét tại cổng'},
        {'icon': '📏', 'nhan': 'Trẻ em, cao tuổi', 'gia_tri': 'Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi'},
        {'icon': '🎭', 'nhan': 'Show Once', 'gia_tri': '19:00–19:20 mỗi tối'},
    ],
    'nhan_ct': 'Người cao tuổi (từ 60 tuổi)',
    'goi': [
        {'ten_goi': 'Vé VinWonders Phú Quốc', 'tieu_de': 'Vé VinWonders Phú Quốc 1 ngày', 'nhan': 'Tặng vé Bảo Tàng Gấu',
         'mo_ta': 'Vào cổng VinWonders: các phân khu trò chơi, công viên nước, thủy cung và show Once.',
         'anh': 87729, 'gia_cao_tuoi': 800000,
         'bao_gom': L('Vé vào cổng VinWonders Phú Quốc trong ngày đã chọn', 'Trò chơi trong các phân khu và công viên nước',
                      'Xem show thực cảnh Once (19:00–19:20)', 'Tặng 1 vé Bảo Tàng Gấu ở Grand World'),
         'khong_bao_gom': L('Di chuyển đến VinWonders', 'Ăn uống',
                            'Xe điện nội khu (80.000–100.000 đ/khách), thuê xe đẩy, dù và chi phí cá nhân khác'),
         'cach_dung': L(QR, 'Quét mã tại cổng VinWonders trong ngày đã chọn, trước 19:00',
                        'Khách cao tuổi mang CCCD hoặc hộ chiếu'),
         'van_hanh': VH_VW},
        {'ten_goi': 'Combo VinWonders + Safari 1 ngày', 'tieu_de': 'Combo VinWonders + Vinpearl Safari 1 ngày',
         'nhan': 'Hai công viên trong 1 ngày',
         'mo_ta': 'Vinpearl Safari buổi sáng và VinWonders buổi chiều, dùng trong cùng một ngày.',
         'anh': 87723, 'gia_cao_tuoi': 1100000,
         'bao_gom': L('Vé vào cổng Vinpearl Safari', 'Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once'),
         'khong_bao_gom': L('Di chuyển đến hai công viên', 'Ăn uống',
                            'Xe điện nội khu, cho thú ăn, chụp ảnh cùng động vật'),
         'cach_dung': L(QR, 'Dùng cả hai công viên trong đúng ngày đã chọn',
                        'Nên vào Safari buổi sáng (mở 09:00–16:00), sang VinWonders buổi chiều'),
         'van_hanh': L('**Giờ mở cửa Safari:** 09:00–16:00.', '**Giờ mở cửa VinWonders:** 09:00–21:00, ngừng nhận khách sau 19:00.',
                       TREM, CT60, HUY_VIN)},
    ],
    'goi_nguon': 'Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.',
    'faq': [
        {'hoi': 'Vé VinWonders Phú Quốc bao nhiêu tiền?',
         'dap': ('Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi từ '
                 '60 tuổi, áp dụng từ 01/10/2026; trẻ dưới 1 m miễn phí. Combo VinWonders + Safari 1 ngày giá 1.500.000 đ người lớn, '
                 '1.100.000 đ trẻ em và người cao tuổi.')},
        {'hoi': 'VinWonders Phú Quốc mở cửa mấy giờ?',
         'dap': 'VinWonders Phú Quốc mở cửa 09:00–21:00 hằng ngày và ngừng nhận khách sau 19:00. Show Once diễn 19:00–19:20, nên vào trước 19:00 nếu muốn xem.'},
        {'hoi': 'Vé VinWonders có gồm công viên nước không?',
         'dap': 'Có. Vé VinWonders gồm các trò chơi trong phân khu, công viên nước và show Once; ăn uống, xe điện nội khu và thuê đồ tính riêng.'},
        {'hoi': 'Đi VinWonders và Safari trong 1 ngày có kịp không?',
         'dap': 'Kịp nếu vào Vinpearl Safari buổi sáng (mở 09:00–16:00) rồi sang VinWonders buổi chiều. Combo 1 ngày dùng cả hai công viên trong đúng ngày đã chọn.'},
    ],
}

# ---------------- Vinpearl Safari (1525) ----------------
VH_SF = L('**Giờ mở cửa Safari:** 09:00–16:00.', '**Show động vật và nhảy Zulu:** 09:20, 11:20 và 15:30 ở khu cổng chính.',
          TREM, CT60, HUY_VIN)
KBG_SF = L('Di chuyển đến Safari', 'Cho voi hoặc hươu cao cổ ăn (30.000 đ/phần)',
           'Chụp ảnh cùng động vật (50.000 đ/lượt), xe điện (100.000 đ/khách)', 'Ăn uống, chi phí cá nhân khác')
SF = {
    'gallery': [87698, 87741, 87747],
    'noi_bat': L('**Người trong xe, thú thả tự do**: đi xe chuyên dụng vào khu bán hoang dã.',
                 '**Show động vật và nhảy Zulu** lúc 09:20, 11:20 và 15:30.',
                 '**Cho hươu cao cổ, voi ăn** tại chỗ (30.000 đ/phần).',
                 '**Kid Zoo** cho bé thử làm người chăm sóc thú.',
                 '**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé Safari lẻ.'),
    **DANH_GIA,
    'dia_diem': 'Gành Dầu, Bắc đảo Phú Quốc',
    'tra_loi': ('Vé Vinpearl Safari Phú Quốc giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi; '
                'trẻ dưới 1 m miễn phí. Vé vào cửa các điểm tham quan trong công viên và tặng vé Bảo Tàng Gấu ở Grand World. '
                'Vinpearl Safari mở cửa 09:00–16:00, nên đi buổi sáng khi trời mát.'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': 'Giờ mở cửa', 'gia_tri': '09:00–16:00'},
        {'icon': '🎫', 'nhan': 'Vé QR', 'gia_tri': 'Nhận qua email, quét tại cổng'},
        {'icon': '📏', 'nhan': 'Trẻ em, cao tuổi', 'gia_tri': 'Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi'},
        {'icon': '🦒', 'nhan': 'Show động vật', 'gia_tri': '09:20 · 11:20 · 15:30'},
    ],
    'nhan_ct': 'Người cao tuổi (từ 60 tuổi)',
    'goi': [
        {'ten_goi': 'Vé Safari', 'tieu_de': 'Vé Vinpearl Safari Phú Quốc', 'nhan': 'Tặng vé Bảo Tàng Gấu',
         'mo_ta': 'Vào cửa các điểm tham quan của Vinpearl Safari, gồm khu thú bán hoang dã.', 'anh': 87741, 'gia_cao_tuoi': 710000,
         'bao_gom': L('Vé vào cửa các điểm tham quan Vinpearl Safari', 'Tặng 1 vé Bảo Tàng Gấu ở Grand World'),
         'khong_bao_gom': KBG_SF, 'cach_dung': L(QR, 'Quét mã tại cổng Safari, trong giờ 09:00–16:00'), 'van_hanh': VH_SF},
        {'ten_goi': 'Combo Safari + VinWonders 1 ngày', 'tieu_de': 'Combo Vinpearl Safari + VinWonders 1 ngày',
         'nhan': 'Hai công viên trong 1 ngày', 'mo_ta': 'Safari buổi sáng, VinWonders buổi chiều trong cùng một ngày.',
         'anh': 87723, 'gia_cao_tuoi': 1100000,
         'bao_gom': L('Vé vào cổng Vinpearl Safari', 'Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once'),
         'khong_bao_gom': L('Di chuyển đến hai công viên', 'Ăn uống, xe điện nội khu, cho thú ăn'),
         'cach_dung': L(QR, 'Dùng cả hai công viên trong đúng ngày đã chọn', 'Vào Safari trước 16:00, VinWonders nhận khách đến 19:00'),
         'van_hanh': L('**Giờ mở cửa Safari:** 09:00–16:00.', '**Giờ mở cửa VinWonders:** 09:00–21:00, ngừng nhận khách sau 19:00.',
                       TREM, CT60, HUY_VIN)},
        {'ten_goi': 'Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari',
         'tieu_de': 'Vé Safari + xe Zoo Tram + lối vào cổng ưu tiên', 'nhan': 'Đỡ đi bộ',
         'mo_ta': 'Vé Safari kèm xe Zoo Tram trong công viên và lối vào cổng ưu tiên, tặng vé Bảo Tàng Gấu.',
         'anh': 87747, 'gia_cao_tuoi': 960000,
         'bao_gom': L('Vé vào cửa các điểm tham quan Vinpearl Safari', 'Xe Zoo Tram trong công viên', 'Lối vào cổng ưu tiên tại Safari',
                      'Tặng 1 vé Bảo Tàng Gấu ở Grand World'),
         'khong_bao_gom': L('Di chuyển đến Safari', 'Cho thú ăn, chụp ảnh cùng động vật', 'Ăn uống, chi phí cá nhân khác'),
         'cach_dung': L(QR, 'Quét mã tại lối vào ưu tiên của cổng Safari'), 'van_hanh': VH_SF},
        {'ten_goi': 'Vé Night Safari Phú Quốc', 'tieu_de': 'Vé Night Safari Phú Quốc', 'nhan': 'Buổi tối',
         'mo_ta': 'Tham quan Vinpearl Safari vào buổi tối.', 'anh': 87741, 'gia_cao_tuoi': 710000,
         'bao_gom': L('Vé tham quan Night Safari Phú Quốc trong ngày đã chọn'),
         'khong_bao_gom': L('Di chuyển đến Safari', 'Ăn uống, chi phí cá nhân khác'),
         'cach_dung': L(QR, 'Giờ vào Night Safari: [CẦN KIỂM CHỨNG]'),
         'van_hanh': L('**Giờ Night Safari:** [CẦN KIỂM CHỨNG]', TREM, CT60, HUY_VIN)},
    ],
    'goi_nguon': 'Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.',
    'faq': [
        {'hoi': 'Vé Vinpearl Safari Phú Quốc bao nhiêu tiền?',
         'dap': ('Vé Vinpearl Safari giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi, áp dụng từ '
                 '01/10/2026; trẻ dưới 1 m miễn phí. Vé kèm xe Zoo Tram và lối vào ưu tiên giá 1.200.000 đ người lớn.')},
        {'hoi': 'Vinpearl Safari mở cửa mấy giờ?',
         'dap': 'Vinpearl Safari mở cửa 09:00–16:00 hằng ngày. Show động vật và nhảy Zulu diễn lúc 09:20, 11:20 và 15:30.'},
        {'hoi': 'Nên đi Vinpearl Safari buổi sáng hay buổi chiều?',
         'dap': 'Nên đi buổi sáng khi trời mát. Gần trưa trời nắng, nhiều loài thú đi nghỉ nên khó thấy hơn.'},
        {'hoi': 'Có được mang đồ ăn vào Vinpearl Safari không?',
         'dap': 'Vinpearl Safari không cho mang đồ ăn vào. Gia đình có em bé nhỏ có thể mang theo một ít đồ ăn cho bé.'},
    ],
}

# ---------------- Symphony of the Sea (64149) ----------------
VH_SY = L('**Show chính:** 19:30–20:05; pháo hoa tầm cao 21:30–21:35.',
          '**Khán đài và bãi biển** mở cửa từ 18:00; nhà hàng Sun Bavaria 17:00–23:00, buffet 18:00–21:00.',
          '**Trẻ em:** dưới 1 m miễn phí; từ 1 m tính như người lớn (riêng Sun Paradise có giá trẻ em 1 m – dưới 1,4 m).',
          '**Huỷ vé:** huỷ trước 24 giờ hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn.',
          '**Thời tiết xấu:** show có thể tạm hoãn; vé được đổi ngày xem hoặc hoàn 100% nếu không sắp xếp lại được.')
KISS = '**Kiss of the Sea:** 21:00–21:30, nghỉ thứ 3.'
CAU_HON = 'Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15'
KBG_SY = L('Đưa đón', 'Ăn uống, chi tiêu cá nhân ngoài gói')
SY = {
    'gallery': [87704, 87753, 87759, 87765, 87771],
    'noi_bat': L('**Sân khấu 3.000 m²**, dài 200 m trên mặt biển Sunset Town.',
                 '**14 jetski và 8 flyboard** biểu diễn cùng pháo hoa, âm nhạc và ánh sáng.',
                 '**Show chính 19:30–20:05**, pháo hoa tầm cao 21:30–21:35.',
                 '**Vé khán đài tặng vé Cầu Hôn**, 1 phần đồ uống và bỏng ngô.'),
    **DANH_GIA,
    'dia_diem': 'Sunset Town, An Thới, Nam đảo Phú Quốc',
    'tra_loi': ('Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá; trẻ dưới 1 m miễn phí. Show chính '
                'diễn 19:30–20:05 trên biển Sunset Town (An Thới). Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô; có thêm '
                'gói xem show kèm buffet tối hoặc kèm Kiss of the Sea.'),
    'thong_so': [
        {'icon': '🎆', 'nhan': 'Show chính', 'gia_tri': '19:30–20:05 mỗi tối'},
        {'icon': '🏟️', 'nhan': 'Khán đài mở cửa', 'gia_tri': 'Từ 18:00, nên đến sớm 30 phút'},
        {'icon': '📏', 'nhan': 'Trẻ em', 'gia_tri': 'Dưới 1 m miễn phí'},
        {'icon': '🎁', 'nhan': 'Quà vé khán đài', 'gia_tri': 'Vé Cầu Hôn + đồ uống + bỏng ngô'},
    ],
    'goi': [
        {'ten_goi': 'Symphony of the Sea', 'tieu_de': 'Vé Symphony of the Sea – xem tại khán đài', 'nhan': 'Tặng vé Cầu Hôn',
         'mo_ta': 'Ghế khán đài, tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô.', 'anh': 87753,
         'bao_gom': L('Vé xem show Symphony of the Sea tại khán đài', 'Vé tham quan Cầu Hôn', '1 phần đồ uống và bỏng ngô'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, 'Có mặt ở khán đài từ 18:00, nên đến sớm 30 phút', CAU_HON), 'van_hanh': VH_SY},
        {'ten_goi': 'Combo Kiss of The Sea (2 vé)', 'thu': ['1', '3', '4', '5', '6', '0'], 'tieu_de': 'Combo Kiss of the Sea (2 vé)', 'nhan': '800.000 đ/khách, mua theo cặp',
         'mo_ta': 'Giá combo 1.600.000 đ cho 2 khách, tặng vé Cầu Hôn.', 'anh': 87771,
         'bao_gom': L('2 vé xem show Kiss of the Sea', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, 'Combo tính theo cặp: đặt số khách chẵn (2, 4, 6…)', CAU_HON),
         'van_hanh': L(KISS, VH_SY.split('\n')[2], VH_SY.split('\n')[4])},
        {'ten_goi': 'Combo 2 Show', 'thu': ['1', '3', '4', '5', '6', '0'], 'tieu_de': 'Combo 2 show: Symphony of the Sea + Kiss of the Sea', 'nhan': '2 show trong 1 tối',
         'mo_ta': 'Xem Symphony of the Sea lúc 19:30 và Kiss of the Sea lúc 21:00, tặng vé Cầu Hôn.', 'anh': 87759,
         'bao_gom': L('Vé Symphony of the Sea', 'Vé Kiss of the Sea', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, CAU_HON), 'van_hanh': L(KISS, VH_SY)},
        {'ten_goi': 'Chill Show Bãi Biển', 'tieu_de': 'Chill Show – xem trên bãi biển Vịnh Hoàng Hôn', 'nhan': 'Kèm đồ ăn',
         'mo_ta': 'Xem Symphony of the Sea trên bãi biển kèm đồ ăn, uống (F&B).', 'anh': 87777,
         'bao_gom': L('Chỗ xem Symphony of the Sea ở bãi biển Vịnh Hoàng Hôn', 'Đồ ăn, uống (F&B) theo gói', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, 'Khu bãi biển mở cửa từ 18:00'), 'van_hanh': VH_SY},
        {'ten_goi': 'Dinner Show – CN đến T5', 'thu': ['0', '1', '2', '3', '4'], 'tieu_de': 'Dinner Show (Chủ nhật – thứ 5)', 'nhan': 'Buffet tối',
         'mo_ta': 'Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.', 'anh': 87765,
         'bao_gom': L('Xem Symphony of the Sea tại nhà hàng Sun Bavaria', 'Buffet tối và đồ uống không giới hạn', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': L('Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ', KBG_SY),
         'cach_dung': L(QR, 'Chỉ dùng cho ngày Chủ nhật đến thứ 5', 'Buffet phục vụ 18:00–21:00'), 'van_hanh': VH_SY},
        {'ten_goi': 'Dinner Show – T6 & T7', 'thu': ['5', '6'], 'tieu_de': 'Dinner Show (thứ 6, thứ 7)', 'nhan': 'Buffet tối cuối tuần',
         'mo_ta': 'Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.', 'anh': 87765,
         'bao_gom': L('Xem Symphony of the Sea tại nhà hàng Sun Bavaria', 'Buffet tối và đồ uống không giới hạn', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': L('Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ', KBG_SY),
         'cach_dung': L(QR, 'Chỉ dùng cho thứ 6 và thứ 7', 'Buffet phục vụ 18:00–21:00'), 'van_hanh': VH_SY},
        {'ten_goi': 'Night Paradise', 'thu': ['1', '3', '4', '5', '6', '0'], 'tieu_de': 'Night Paradise: Kiss of the Sea + buffet tối + Symphony of the Sea', 'nhan': 'Trọn buổi tối',
         'mo_ta': 'Buffet tối, đồ uống không giới hạn, xem cả Symphony of the Sea và Kiss of the Sea.', 'anh': 87771,
         'bao_gom': L('Xem Symphony of the Sea', 'Vé Kiss of the Sea', 'Buffet tối và đồ uống không giới hạn', 'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, 'Buffet phục vụ 18:00–21:00'), 'van_hanh': L(KISS, VH_SY)},
        {'ten_goi': 'Sun Paradise 2 ngày', 'tieu_de': 'Sun Paradise 2 ngày', 'nhan': 'Gói 2 ngày',
         'mo_ta': 'Cáp treo Hòn Thơm khứ hồi + buffet Mango + Kiss of the Sea + Symphony of the Sea + buffet tối.', 'anh': 87759,
         'bao_gom': L('Vé cáp treo Hòn Thơm khứ hồi và buffet trưa Mango', 'Vé Kiss of the Sea', 'Xem Symphony of the Sea kèm buffet tối và đồ uống không giới hạn',
                      'Vé tham quan Cầu Hôn'),
         'khong_bao_gom': KBG_SY, 'cach_dung': L(QR, 'Lịch dùng dịch vụ trong 2 ngày: [CẦN KIỂM CHỨNG]'), 'van_hanh': L(KISS, VH_SY)},
    ],
    'goi_nguon': 'Giá theo bảng giá Sun World – Sunset Town và nhà hàng Bavaria áp dụng từ 08/11/2026.',
    'faq': [
        {'hoi': 'Vé Symphony of the Sea bao nhiêu tiền?',
         'dap': ('Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá '
                 'Sun World từ 08/11/2026). Chill Show trên bãi biển giá 800.000 đ, Dinner Show 1.200.000 đ (Chủ nhật – thứ 5) và '
                 '1.300.000 đ (thứ 6, thứ 7).')},
        {'hoi': 'Show Symphony of the Sea diễn mấy giờ?',
         'dap': 'Show chính Symphony of the Sea diễn 19:30–20:05 trên biển Sunset Town, pháo hoa tầm cao 21:30–21:35. Khán đài mở cửa từ 18:00.'},
        {'hoi': 'Vé Symphony of the Sea có tặng vé Cầu Hôn không?',
         'dap': 'Có. Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô. Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15, nên có thể lên cầu sau khi xem show.'},
        {'hoi': 'Huỷ vé Symphony of the Sea có được hoàn tiền không?',
         'dap': 'Huỷ trước 24 giờ được hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn. Nếu show hoãn vì thời tiết, vé được đổi ngày hoặc hoàn 100%.'},
    ],
}

# ---------------- Grand World (58845) ----------------
VH_GW = L('**Khuôn viên Grand World:** 06:00–23:59 hằng ngày.',
          '**Show Tinh Hoa Việt Nam:** big show 20:15–21:00, mini show buổi sáng 08:00–12:00.',
          '**Thuyền gondola kênh Venice:** 09:00–12:30 và 14:00–22:00 (khung giờ mở rộng 16/08–30/12/2026).',
          '**Bảo tàng Gấu Teddy:** 08:00–22:00.',
          '**Trẻ em:** dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; trẻ dưới 14 tuổi đi cùng người lớn.',
          '**Hoàn, huỷ, đổi ngày:** vé đã mua không hoàn, huỷ, đổi; trường hợp bất khả kháng được đổi ngày hoặc yêu cầu hoàn tiền.')
KBG_GW = L('Di chuyển đến Grand World', 'Xe điện nội khu (100.000 đ/khách)', 'Ăn uống, chi phí cá nhân khác')


def gw(ten, tieu_de, nhan, mo_ta, anh, ct, bao_gom, cach):
    return {'ten_goi': ten, 'tieu_de': tieu_de, 'nhan': nhan, 'mo_ta': mo_ta, 'anh': anh, 'gia_cao_tuoi': ct,
            'bao_gom': bao_gom, 'khong_bao_gom': KBG_GW, 'cach_dung': L(QR, cach), 'van_hanh': VH_GW}


TH = 'Show Tinh Hoa Việt Nam (big show 20:15–21:00)'
TB = 'Bảo tàng Gấu Teddy'
VE = 'Chèo thuyền gondola trên kênh Venice'
GW = {
    'gallery': [87710, 87783, 87789, 87795, 87801, 87807],
    'noi_bat': L('**Show Tinh Hoa Việt Nam**: big show buổi tối 20:15–21:00.',
                 '**Chèo thuyền gondola trên kênh Venice** 09:00–12:30 và 14:00–22:00.',
                 '**Bảo tàng Gấu Teddy** mở 08:00–22:00.',
                 '**Khuôn viên mở 06:00–23:59**, nhiều show đường phố từ 15:30.'),
    **DANH_GIA,
    'dia_diem': 'Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc',
    'tra_loi': ('Vé show Tinh Hoa Việt Nam ở Grand World Phú Quốc giá 300.000 đ người lớn, 230.000 đ trẻ em cao 1 m đến dưới 1,4 m và '
                'người cao tuổi; vé Bảo tàng Gấu Teddy hoặc chèo thuyền gondola 200.000 đ, combo 2–3 dịch vụ 300.000–500.000 đ. '
                'Khuôn viên Grand World mở 06:00–23:59, big show Tinh Hoa Việt Nam diễn 20:15–21:00.'),
    'thong_so': [
        {'icon': '🕕', 'nhan': 'Khuôn viên', 'gia_tri': '06:00–23:59 hằng ngày'},
        {'icon': '🎭', 'nhan': 'Tinh Hoa Việt Nam', 'gia_tri': 'Big show 20:15–21:00'},
        {'icon': '🛶', 'nhan': 'Thuyền gondola', 'gia_tri': '09:00–12:30 · 14:00–22:00'},
        {'icon': '🧸', 'nhan': 'Bảo tàng Gấu', 'gia_tri': '08:00–22:00'},
    ],
    'goi': [
        gw('Vé show Tinh Hoa Việt Nam', 'Vé show Tinh Hoa Việt Nam', 'Show tối', 'Big show thực cảnh 20:15–21:00 tại Grand World.', 87783, 230000,
           L(TH), 'Có mặt trước giờ diễn 20:15'),
        gw('Vé đi thuyền Gondola', 'Vé chèo thuyền gondola trên kênh Venice', '', 'Đi thuyền gondola trên kênh Venice.', 87807, 150000,
           L(VE), 'Lên thuyền trong khung 09:00–12:30 hoặc 14:00–22:00'),
        gw('Vé bảo tàng Gấu Teddy', 'Vé Bảo tàng Gấu Teddy', '', 'Tham quan Bảo tàng Gấu Teddy, mở 08:00–22:00.', 87801, 150000,
           L(TB), 'Vào bảo tàng trong giờ 08:00–22:00'),
        gw('Tinh Hoa Việt Nam + Bảo Tàng Gấu', 'Combo Tinh Hoa Việt Nam + Bảo tàng Gấu', 'Combo 2 dịch vụ',
           'Xem big show Tinh Hoa Việt Nam và tham quan Bảo tàng Gấu Teddy.', 87801, 340000, L(TH, TB), 'Dùng cả hai dịch vụ trong ngày đã chọn'),
        gw('Chèo thuyền Venice + Bảo Tàng Gấu', 'Combo chèo thuyền Venice + Bảo tàng Gấu', 'Combo 2 dịch vụ',
           'Đi thuyền gondola trên kênh Venice và tham quan Bảo tàng Gấu Teddy.', 87789, 225000, L(VE, TB), 'Dùng cả hai dịch vụ trong ngày đã chọn'),
        gw('Chèo thuyền Venice + Tinh Hoa Việt Nam', 'Combo chèo thuyền Venice + Tinh Hoa Việt Nam', 'Combo 2 dịch vụ',
           'Đi thuyền gondola buổi chiều rồi xem big show Tinh Hoa Việt Nam.', 87807, 300000, L(VE, TH), 'Đi thuyền 14:00–22:00, xem show 20:15'),
        gw('Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu', 'Combo 3 dịch vụ: thuyền Venice + Tinh Hoa Việt Nam + Bảo tàng Gấu',
           'Trọn Grand World', 'Đi thuyền gondola, tham quan Bảo tàng Gấu và xem big show Tinh Hoa Việt Nam.', 87789, 380000,
           L(VE, TB, TH), 'Dùng cả ba dịch vụ trong ngày đã chọn'),
        gw('Daily Tour Grand World – Phú Quốc Trọn Vị', 'Daily tour Grand World – Phú Quốc Trọn Vị', 'Tour ngày',
           'Gói tour ngày Grand World «Phú Quốc Trọn Vị».', 87795, 350000,
           L('Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]'), 'Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]'),
        gw('Daily Tour Grand World – Phú Quốc Hết Ý', 'Daily tour Grand World – Phú Quốc Hết Ý', 'Tour ngày',
           'Gói tour ngày Grand World «Phú Quốc Hết Ý».', 87795, 350000,
           L('Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]'), 'Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]'),
    ],
    'goi_nguon': 'Giá theo bảng giá Grand World Phú Quốc áp dụng từ 01/10/2026.',
    'faq': [
        {'hoi': 'Vé Grand World Phú Quốc bao nhiêu tiền?',
         'dap': ('Ở Grand World, mỗi dịch vụ bán vé riêng: show Tinh Hoa Việt Nam 300.000 đ, Bảo tàng Gấu Teddy và chèo thuyền '
                 'gondola 200.000 đ mỗi vé (giá người lớn, từ 01/10/2026). Combo 3 dịch vụ giá 500.000 đ người lớn.')},
        {'hoi': 'Show Tinh Hoa Việt Nam diễn mấy giờ?',
         'dap': 'Big show Tinh Hoa Việt Nam diễn buổi tối 20:15–21:00; buổi sáng có mini show 08:00–12:00. Lịch có thể đổi theo thời tiết.'},
        {'hoi': 'Chèo thuyền gondola ở Grand World mấy giờ?',
         'dap': 'Thuyền gondola trên kênh Venice chạy 09:00–12:30 và 14:00–22:00. Đi chuyến chiều rồi ở lại xem Tinh Hoa Việt Nam lúc 20:15 là hợp lý.'},
        {'hoi': 'Vé Grand World có hoàn, huỷ được không?',
         'dap': 'Vé đã mua không hoàn, huỷ hay đổi. Trường hợp bất khả kháng, bạn được đổi ngày hoặc yêu cầu hoàn tiền.'},
    ],
}

# ---------------- Seawalker (18337) ----------------
VH_SW = L('**Độ tuổi:** từ 4 đến 65 tuổi, sức khoẻ tốt.',
          '**Sức khoẻ:** không tham gia nếu có bệnh tim mạch, hô hấp vì áp suất thay đổi khi xuống nước.',
          '**Giờ và điểm lặn:** theo lịch tour cano đảo [CẦN KIỂM CHỨNG].',
          '**Hoàn, huỷ:** theo chính sách thanh toán và hoàn huỷ của Rooty Trip.')
KBG_SW = L('Di chuyển ra điểm lặn (đi kèm tour cano đảo)', 'Chi phí cá nhân khác')
SW = {
    'gallery': [87716, 87813, 87819],
    'noi_bat': L('**Không cần biết bơi**: đội mũ chuyên dụng, thở bình thường, không ướt tóc.',
                 '**Đi bộ dưới đáy biển 10–20 phút** tuỳ gói, ngắm san hô và cho cá ăn.',
                 '**Thợ lặn đi kèm** dưới nước.',
                 '**Gói Tiêu chuẩn và VIP** có chụp hình, quay phim dưới nước.'),
    **DANH_GIA,
    'dia_diem': 'Công viên san hô, đi kèm tour cano đảo Phú Quốc',
    'tra_loi': ('Vé đi bộ dưới đáy biển Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có '
                'chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút); mọi khách cùng giá. Không cần biết bơi, nhận khách từ 4 '
                'đến 65 tuổi có sức khoẻ tốt.'),
    'thong_so': [
        {'icon': '🤿', 'nhan': 'Không cần biết bơi', 'gia_tri': 'Đội mũ chuyên dụng'},
        {'icon': '👨‍👩‍👧', 'nhan': 'Độ tuổi', 'gia_tri': 'Từ 4 đến 65 tuổi'},
        {'icon': '⏱️', 'nhan': 'Dưới nước', 'gia_tri': '10–20 phút tuỳ gói'},
        {'icon': '🚤', 'nhan': 'Đi kèm', 'gia_tri': 'Tour cano đảo'},
    ],
    'mot_gia': 1,
    'nhan_nl': 'Mỗi khách (từ 4 đến 65 tuổi)',
    'ghi_chu_gia': 'Một giá cho mọi khách',
    'goi': [
        {'ten_goi': 'Gói Trải nghiệm', 'tieu_de': 'Gói Trải nghiệm – 10 phút', 'nhan': 'Lần đầu thử',
         'mo_ta': 'Đi bộ dưới đáy biển, khám phá công viên san hô 10 phút, cho cá ăn.', 'anh': 87813,
         'bao_gom': L('Đi bộ dưới đáy biển 10 phút', 'Cho cá ăn dưới biển', 'Mũ lặn chuyên dụng, thợ lặn đi kèm'),
         'khong_bao_gom': L('Chụp hình, quay phim dưới nước', KBG_SW), 'cach_dung': L(QR, 'Không tham gia nếu có bệnh tim mạch, hô hấp'),
         'van_hanh': VH_SW},
        {'ten_goi': 'Gói Tiêu chuẩn', 'tieu_de': 'Gói Tiêu chuẩn – 15 phút, có chụp hình', 'nhan': 'Có ảnh và video',
         'mo_ta': 'Đi bộ dưới đáy biển 15 phút, cho cá ăn, combo chụp hình và quay phim.', 'anh': 87819,
         'bao_gom': L('Đi bộ dưới đáy biển 15 phút', 'Cho cá ăn dưới biển', 'Combo chụp hình và quay phim dưới nước',
                      'Mũ lặn chuyên dụng, thợ lặn đi kèm'),
         'khong_bao_gom': KBG_SW, 'cach_dung': L(QR, 'Không tham gia nếu có bệnh tim mạch, hô hấp'), 'van_hanh': VH_SW},
        {'ten_goi': 'Gói VIP', 'tieu_de': 'Gói VIP – 20 phút', 'nhan': 'Lâu nhất',
         'mo_ta': 'Đi bộ dưới đáy biển 20 phút, cho cá ăn, vũ điệu bong bóng, chụp hình và quay phim.', 'anh': 87716,
         'bao_gom': L('Đi bộ dưới đáy biển 20 phút', 'Cho cá ăn dưới biển', 'Vũ điệu bong bóng dưới nước',
                      'Combo chụp hình và quay phim dưới nước', 'Mũ lặn chuyên dụng, thợ lặn đi kèm'),
         'khong_bao_gom': KBG_SW, 'cach_dung': L(QR, 'Không tham gia nếu có bệnh tim mạch, hô hấp'), 'van_hanh': VH_SW},
    ],
    'goi_nguon': 'Giá theo bảng giá dịch vụ đi bộ dưới đáy biển Seawalker (wiki 04.3), đối chiếu trang sản phẩm 05/12/2026.',
    'faq': [
        {'hoi': 'Vé đi bộ dưới đáy biển Seawalker bao nhiêu tiền?',
         'dap': 'Vé Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút). Mọi khách cùng giá.'},
        {'hoi': 'Không biết bơi có đi bộ dưới đáy biển được không?',
         'dap': 'Được. Khách đội mũ chuyên dụng và thở bình thường dưới nước, có thợ lặn đi kèm, không cần biết bơi.'},
        {'hoi': 'Trẻ em mấy tuổi được đi Seawalker?',
         'dap': 'Seawalker nhận khách từ 4 đến 65 tuổi có sức khoẻ tốt. Người có bệnh tim mạch, hô hấp không nên tham gia.'},
    ],
}

VE_KHAC = {1524: VW, 1525: SF, 64149: SY, 58845: GW, 18337: SW}
