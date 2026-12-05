"""Bản tiếng Hàn (ko) cho trang vé mới — dịch từ bản tiếng Việt (vn_nguon.json), 05/12/2026.

Bản dịch chỉ chứa CHỮ. Ảnh, giá, lịch, ngày bán, hạn đặt lấy từ bản tiếng Việt.
ID bản KO (WPML): danh mục 45037 (/ko/ticket/); Hòn Thơm 58833; VinWonders 58836; Safari 58839;
Symphony 66639; Grand World 58847; Seawalker 58818.
Gói KO: «ten_goi» = tên gói theme bản KO (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá.
Gói VN không bán ở bản KO (bỏ): Hòn Thơm «Combo vé Hòn Thơm 1 chiều + Buffet Mango», «Vé Buffet trưa nhà hàng Mango (Hòn Thơm, 11:00–14:30)».
Dòng nguồn có [CẦN KIỂM CHỨNG] đã bỏ.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


KB = '키스 브리지(Kiss Bridge)'

HON_THOM = {
    'the_tieu_de': '혼텀 케이블카 왕복',
    'thoi_gian': '반나절',
    'the_loai': '케이블카 & 워터파크',
    'the_goc': '인기 상품',
    'the_nhan': KB + ' 티켓 증정\nAquatopia, Exotica Park 포함\n음료 1잔 증정',
    'the_tick': '케이블카 하루 3회 운행, 편도 15–30분',
    'tim': '혼텀 케이블카 티켓 Hon Thom cable car Sun World Aquatopia Exotica',
    'noi_bat': ('**케이블카 캐빈에서 안터이(An Thoi) 바다 감상**: Anh Duong 역과 혼텀 섬 사이를 운행하며, 편도 약 15–30분 걸립니다.\n'
                '**Aquatopia 워터파크와 Exotica Park**를 혼텀 섬에서 즐길 수 있으며, 티켓에 포함되어 있습니다.\n'
                '**Sunset Town의 ' + KB + ' 티켓 증정**, **Sun KraftBeer 1잔** 또는 다른 음료 1잔 증정.\n'
                '**결제 후 이메일로 QR 코드 수령**, Anh Duong 역 게이트에서 스캔하면 되며 티켓 출력은 필요 없습니다.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Anh Duong 역, An Thoi, 푸꾸옥',
    'tra_loi': ('<p>혼텀 케이블카 왕복권은 성인 850,000동, 어린이(키 1 m 이상 1.4 m 미만) 700,000동이며, 키 1 m 미만 어린이는 무료입니다. '
                '티켓에는 Anh Duong 역(An Thoi)에서 혼텀 섬까지 왕복 케이블카, Aquatopia 워터파크와 Exotica Park 입장, '
                + KB + ' 티켓과 음료 1잔 증정이 포함됩니다.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '소요 시간', 'gia_tri': '반나절'},
        {'icon': '🎫', 'nhan': 'QR 티켓', 'gia_tri': '이메일로 수령, 게이트에서 스캔'},
        {'icon': '📏', 'nhan': '어린이 기준', 'gia_tri': '1 m 미만 무료 · 1 m – 1.4 m 미만 어린이 요금'},
        {'icon': '🚡', 'nhan': '케이블카 운행', 'gia_tri': '하루 3회, 편도 15–30분'},
    ],
    'goi': [
        {'ten_goi': '혼텀 케이블카 왕복권', 'goc': 'Vé cáp treo 2 chiều',
         'tieu_de': '혼텀 케이블카 왕복권', 'nhan': '가장 많이 선택',
         'mo_ta': '왕복 케이블카 + Aquatopia + Exotica Park + ' + KB + ' 티켓과 음료 1잔 증정.',
         'bao_gom': ul('Anh Duong 역 – 혼텀 왕복 케이블카', 'Aquatopia 워터파크와 Exotica Park 입장',
                       KB + ' 티켓과 Sun KraftBeer 1잔 또는 다른 음료 1잔 증정'),
         'khong_bao_gom': ul('망고(Mango) 레스토랑 점심 뷔페', 'Anh Duong 역까지의 이동 및 섬 안 이동', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', 'Anh Duong 역 게이트에서 코드를 스캔하고 09:30–11:30 또는 13:30–14:00 회차 탑승',
                         '혼텀 역에서 돌아올 때 다시 스캔하도록 코드 보관'),
         'van_hanh': ''},
        {'ten_goi': '혼텀 케이블카 왕복권 + 점심 뷔페 포함', 'goc': 'Vé cáp treo 2 chiều và Buffet trưa',
         'tieu_de': '혼텀 케이블카 왕복 + 망고(Mango) 뷔페 콤보', 'nhan': '따로 사는 것보다 90,000동 저렴',
         'mo_ta': '왕복 케이블카 + Aquatopia + Exotica Park + 망고 점심 뷔페 11:00–14:30 + ' + KB + ' 티켓 증정.',
         'bao_gom': ul('Anh Duong 역 – 혼텀 왕복 케이블카', 'Aquatopia와 Exotica Park 입장', '망고(Mango) 레스토랑 점심 뷔페(11:00–14:30)',
                       KB + ' 티켓과 Sun KraftBeer 1잔 또는 다른 음료 1잔 증정'),
         'khong_bao_gom': ul('Anh Duong 역까지의 이동 및 섬 안 이동', '추가 주문 음료, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', 'Anh Duong 역 게이트에서 스캔; 뷔페 시간에 맞추려면 오전 09:30–11:30 회차 추천',
                         '망고 레스토랑에서 코드를 보여 주고, 돌아올 때 스캔하도록 코드 보관'),
         'van_hanh': ''},
    ],
    'goi_nguon': ('표시 가격은 Sun World 요금표 기준입니다: 케이블카 01/01/2026부터, 망고 뷔페 단품 13/11/2026부터 적용. '
                  '운영 시간과 규정은 rootytrip.com 상품 페이지 기준이며 04/12/2026에 확인했습니다.'),
    'faq': [
        {'hoi': '혼텀 케이블카 티켓은 얼마인가요?',
         'dap': ('혼텀 케이블카 왕복권은 성인 850,000동, 키 1 m 이상 1.4 m 미만 어린이 700,000동입니다(Sun World 요금표, 01/01/2026부터 적용). '
                 '망고 점심 뷔페가 포함된 왕복 콤보는 성인 1,150,000동, 어린이 900,000동입니다.')},
        {'hoi': '혼텀 케이블카 티켓에 Aquatopia 워터파크가 포함되나요?',
         'dap': '네. 케이블카가 포함된 패키지는 모두 혼텀 섬의 Aquatopia 워터파크와 Exotica Park 입장이 포함됩니다.'},
        {'hoi': '혼텀 케이블카는 하루에 몇 번 운행하나요?',
         'dap': ('혼텀 케이블카는 Anh Duong 역(An Thoi)과 혼텀 섬 사이를 하루 3회 운행합니다: 오전 09:30–11:30, '
                 '낮 13:30–14:00, 오후 15:30–17:30. 편도 약 15–30분 걸립니다.')},
        {'hoi': '혼텀 케이블카 티켓은 환불, 취소, 날짜 변경이 되나요?',
         'dap': ('안 됩니다. 결제 후에는 티켓 종류와 이용일을 바꿀 수 없고, 취소 시 100% 수수료가 부과됩니다. '
                 '날씨나 고장 같은 불가항력으로 Sun World가 운행을 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.')},
        {'hoi': '혼텀 케이블카는 어느 회차를 타는 게 좋나요?',
         'dap': ('오전 회차(09:30–11:30)를 타면 Aquatopia, Exotica Park, 점심까지 여유 있게 즐기고 오후 회차(15:30–17:30)로 돌아올 수 있습니다. '
                 '증정 ' + KB + ' 티켓은 17:30 전 또는 20:15 이후에 입장할 수 있으니, 같은 날 다리에 가려면 오후 이른 회차로 돌아오세요.')},
        {'hoi': '혼텀 케이블카 역은 어디에 있나요?',
         'dap': ('혼텀 케이블카 출발역은 푸꾸옥 남부 An Thoi의 Anh Duong 역으로, Sunset Town 구역에 있습니다. '
                 '티켓에는 역까지의 픽업이 포함되지 않습니다.')},
    ],
    'vh_gio': ul(
        '<strong>케이블카</strong> 하루 3회: 오전 09:30–11:30, 낮 13:30–14:00, 오후 15:30–17:30; 편도 약 15–30분.',
        '<strong>섬 안:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, 해변 09:30–16:00, 망고 뷔페 11:00–14:30.',
        '<strong>' + KB + ' 티켓</strong>(Sunset Town): 07:00부터 17:30 전까지 또는 20:15 이후 입장.',
        '<strong>캐빈 반입 금지:</strong> 길이 80 cm 초과 또는 무게 30 kg 초과 짐, 동물, 금지 물품, 무기, 냄새가 강하거나 냉동된 음식, 화학 물질, 인화성·폭발성 물질.',
        '<strong>망고 뷔페</strong>는 혼텀 섬에서 11:00–14:30에 운영합니다.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.'),
    'vh_hoan_huy': ul('<strong>환불, 취소, 날짜 변경:</strong> 예약 시 100% 결제; 결제 후 티켓 종류와 날짜 변경 불가; '
                      '취소 시 100% 수수료; 결제 오류는 100% 환불. Sun World가 불가항력(날씨, 고장)으로 취소하면 '
                      '다른 날짜를 선택하거나 환불을 요청할 수 있습니다.'),
}

VINWONDERS = {
    'the_tieu_de': '빈원더스 푸꾸옥',
    'thoi_gian': '1일',
    'the_loai': '테마파크',
    'the_goc': '가족 여행 추천',
    'the_nhan': 'Teddy Bear Museum 티켓 증정\n빈원더스 + 사파리 1일 콤보 있음',
    'the_tick': '운영 09:00–21:00, 입장 마감 19:00',
    'tim': '빈원더스 푸꾸옥 테마파크 입장권 VinWonders Phu Quoc',
    'noi_bat': ('**100개 이상의 놀이기구**: 가벼운 것부터 스릴 있는 것까지 6개 구역으로 나뉘어 있습니다.\n'
                '**해왕 궁전(Cung điện Hải Vương)**: 거북이 모양 아쿠아리움으로, 11:00와 14:00에 인어 공연이 있습니다.\n'
                '**워터파크**: 다양한 튜브 슬라이드가 있으며 티켓에 포함되어 있습니다.\n'
                '**Once 실경 쇼**: 매일 저녁 19:00–19:20.\n'
                '**빈원더스 단품 티켓 구매 시 그랜드월드의 Teddy Bear Museum 티켓 증정**.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Bai Dai, Ganh Dau, 푸꾸옥 북부',
    'tra_loi': ('<p>빈원더스 푸꾸옥 입장권은 성인 1,050,000동, 키 1 m 이상 1.4 m 미만 어린이와 60세 이상 경로 800,000동이며, '
                '키 1 m 미만 어린이는 무료입니다. 티켓에는 놀이기구 구역, 워터파크, Once 쇼 입장이 포함되고 그랜드월드의 Teddy Bear Museum 티켓이 증정됩니다. '
                '빈원더스는 09:00–21:00에 운영하며 입장은 19:00까지입니다.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '운영 시간', 'gia_tri': '09:00–21:00, 입장 마감 19:00'},
        {'icon': '🎫', 'nhan': 'QR 티켓', 'gia_tri': '이메일로 수령, 게이트에서 스캔'},
        {'icon': '📏', 'nhan': '어린이, 경로', 'gia_tri': '1 m 미만 무료 · 60세 이상 경로 요금'},
        {'icon': '🎭', 'nhan': 'Once 쇼', 'gia_tri': '매일 저녁 19:00–19:20'},
    ],
    'nhan_ct': '경로(60세 이상)',
    'goi': [
        {'ten_goi': '빈원더스 푸꾸옥 입장권', 'goc': 'Vé VinWonders Phú Quốc',
         'tieu_de': '빈원더스 푸꾸옥 1일 입장권', 'nhan': 'Teddy Bear Museum 티켓 증정',
         'mo_ta': '빈원더스 입장: 놀이기구 구역, 워터파크, 아쿠아리움, Once 쇼.',
         'bao_gom': ul('선택한 날짜의 빈원더스 푸꾸옥 입장권', '각 구역의 놀이기구와 워터파크',
                       'Once 실경 쇼 관람(19:00–19:20)', '그랜드월드 Teddy Bear Museum 티켓 1매 증정'),
         'khong_bao_gom': ul('빈원더스까지의 이동', '식사',
                             '단지 내 전동카(1인 80,000–100,000동), 유모차·파라솔 대여 및 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜 19:00 전에 빈원더스 게이트에서 코드 스캔',
                         '경로 고객은 신분증 또는 여권 지참'),
         'van_hanh': ''},
        {'ten_goi': '빈원더스 + 사파리 1일 콤보', 'goc': 'Combo VinWonders + Safari 1 ngày',
         'tieu_de': '빈원더스 + 빈펄 사파리 1일 콤보', 'nhan': '하루에 두 공원',
         'mo_ta': '오전에는 빈펄 사파리, 오후에는 빈원더스를 같은 날 이용합니다.',
         'bao_gom': ul('빈펄 사파리 입장권', '같은 날 빈원더스 입장권(워터파크와 Once 쇼 포함)'),
         'khong_bao_gom': ul('두 공원까지의 이동', '식사', '단지 내 전동카, 동물 먹이 주기, 동물과 사진 촬영'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜에 두 공원 모두 이용',
                         '오전에 사파리(운영 09:00–16:00), 오후에 빈원더스 추천'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 빈원더스 – 사파리 요금표 기준이며 01/10/2026부터 적용됩니다.',
    'faq': [
        {'hoi': '빈원더스 푸꾸옥 입장권은 얼마인가요?',
         'dap': ('빈원더스 푸꾸옥 입장권은 성인 1,050,000동, 키 1 m 이상 1.4 m 미만 어린이와 60세 이상 경로 800,000동이며 01/10/2026부터 적용됩니다. '
                 '키 1 m 미만은 무료입니다. 빈원더스 + 사파리 1일 콤보는 성인 1,500,000동, 어린이와 경로 1,100,000동입니다.')},
        {'hoi': '빈원더스 푸꾸옥은 몇 시에 문을 여나요?',
         'dap': '빈원더스 푸꾸옥은 매일 09:00–21:00에 운영하며 19:00 이후에는 입장할 수 없습니다. Once 쇼는 19:00–19:20이니 쇼를 보려면 19:00 전에 입장하세요.'},
        {'hoi': '빈원더스 입장권에 워터파크가 포함되나요?',
         'dap': '네. 빈원더스 입장권에는 각 구역 놀이기구, 워터파크, Once 쇼가 포함됩니다. 식사, 단지 내 전동카, 대여 물품은 별도입니다.'},
        {'hoi': '빈원더스와 사파리를 하루에 다 볼 수 있나요?',
         'dap': '오전에 빈펄 사파리(운영 09:00–16:00)를 보고 오후에 빈원더스로 가면 가능합니다. 1일 콤보는 선택한 날짜에 두 공원을 모두 이용하는 티켓입니다.'},
    ],
    'vh_gio': ul('<strong>빈원더스 운영 시간:</strong> 09:00–21:00, 19:00 이후 입장 불가.',
                 '<strong>Once 쇼:</strong> 19:00–19:20 신비의 성(Lâu đài Huyền bí); 해왕 궁전 인어 공연 11:00, 14:00.',
                 '<strong>사파리 운영 시간:</strong> 09:00–16:00.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.',
                    '<strong>경로:</strong> 60세 이상, 게이트에서 신분증 또는 여권 제시.'),
    'vh_hoan_huy': ul('<strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.'),
}

SAFARI = {
    'the_tieu_de': '빈펄 사파리 푸꾸옥',
    'thoi_gian': '반나절',
    'the_loai': '반야생 사파리 동물원',
    'the_goc': '가족 인기',
    'the_nhan': 'Teddy Bear Museum 티켓 증정',
    'the_tick': '150종 이상의 동물, 버스를 타고 동물 구역 관람',
    'tim': '빈펄 사파리 푸꾸옥 동물원 입장권 Vinpearl Safari Phu Quoc',
    'noi_bat': ('**사람은 차 안에, 동물은 자유롭게**: 전용 차량을 타고 반야생 구역을 둘러봅니다.\n'
                '**동물 쇼와 줄루 댄스**: 09:20, 11:20, 15:30.\n'
                '**기린, 코끼리 먹이 주기**: 현장 구매(1회분 30,000동).\n'
                '**Kid Zoo**: 아이가 사육사 체험을 할 수 있습니다.\n'
                '**사파리 단품 티켓 구매 시 그랜드월드의 Teddy Bear Museum 티켓 증정**.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Ganh Dau, 푸꾸옥 북부',
    'tra_loi': ('<p>빈펄 사파리 푸꾸옥 입장권은 성인 950,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 710,000동이며, 키 1 m 미만 어린이는 무료입니다. '
                '티켓에는 공원 내 관람 시설 입장이 포함되고 그랜드월드의 Teddy Bear Museum 티켓이 증정됩니다. '
                '빈펄 사파리는 09:00–16:00에 운영하며, 시원한 오전에 가는 것을 추천합니다.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '운영 시간', 'gia_tri': '09:00–16:00'},
        {'icon': '🎫', 'nhan': 'QR 티켓', 'gia_tri': '이메일로 수령, 게이트에서 스캔'},
        {'icon': '📏', 'nhan': '어린이, 경로', 'gia_tri': '1 m 미만 무료 · 60세 이상 경로 요금'},
        {'icon': '🦒', 'nhan': '동물 쇼', 'gia_tri': '09:20 · 11:20 · 15:30'},
    ],
    'nhan_ct': '경로(60세 이상)',
    'goi': [
        {'ten_goi': '사파리 입장권', 'goc': 'Vé Safari',
         'tieu_de': '빈펄 사파리 푸꾸옥 입장권', 'nhan': 'Teddy Bear Museum 티켓 증정',
         'mo_ta': '반야생 동물 구역을 포함한 빈펄 사파리 관람 시설 입장.',
         'bao_gom': ul('빈펄 사파리 관람 시설 입장권', '그랜드월드 Teddy Bear Museum 티켓 1매 증정'),
         'khong_bao_gom': ul('사파리까지의 이동', '코끼리 또는 기린 먹이 주기(1회분 30,000동)',
                             '동물과 사진 촬영(1회 50,000동), 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '운영 시간 09:00–16:00에 사파리 게이트에서 코드 스캔'),
         'van_hanh': ''},
        {'ten_goi': '사파리 + 빈원더스 1일 콤보 티켓', 'goc': 'Combo Safari + VinWonders 1 ngày',
         'tieu_de': '빈펄 사파리 + 빈원더스 1일 콤보', 'nhan': '하루에 두 공원',
         'mo_ta': '같은 날 오전에는 사파리, 오후에는 빈원더스.',
         'bao_gom': ul('빈펄 사파리 입장권', '같은 날 빈원더스 입장권(워터파크와 Once 쇼 포함)'),
         'khong_bao_gom': ul('두 공원까지의 이동', '식사, 단지 내 전동카, 동물 먹이 주기'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜에 두 공원 모두 이용',
                         '사파리는 16:00 전에 입장, 빈원더스는 19:00까지 입장 가능'),
         'van_hanh': ''},
        {'ten_goi': '푸꾸옥 사파리 입장권 + 주 트램 탑승 + 우선 입장', 'goc': 'Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari',
         'tieu_de': '사파리 입장권 + Zoo Tram 탑승 + 우선 입장', 'nhan': '덜 걷는 코스',
         'mo_ta': '사파리 입장권에 공원 내 Zoo Tram 탑승과 우선 입장 게이트 포함, Teddy Bear Museum 티켓 증정.',
         'bao_gom': ul('빈펄 사파리 관람 시설 입장권', '공원 내 Zoo Tram 탑승', '사파리 우선 입장 게이트',
                       '그랜드월드 Teddy Bear Museum 티켓 1매 증정'),
         'khong_bao_gom': ul('사파리까지의 이동', '동물 먹이 주기, 동물과 사진 촬영', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '사파리 게이트의 우선 입장 통로에서 코드 스캔'),
         'van_hanh': ''},
        {'ten_goi': '푸꾸옥 나이트 사파리 입장권', 'goc': 'Vé Night Safari Phú Quốc',
         'tieu_de': '푸꾸옥 나이트 사파리 입장권', 'nhan': '저녁 관람',
         'mo_ta': '저녁 시간에 빈펄 사파리를 관람합니다.',
         'bao_gom': ul('선택한 날짜의 푸꾸옥 나이트 사파리 입장권'),
         'khong_bao_gom': ul('사파리까지의 이동', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 빈원더스 – 사파리 요금표 기준이며 01/10/2026부터 적용됩니다.',
    'faq': [
        {'hoi': '빈펄 사파리 푸꾸옥 입장권은 얼마인가요?',
         'dap': ('빈펄 사파리 입장권은 성인 950,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 710,000동이며 01/10/2026부터 적용됩니다. '
                 '키 1 m 미만은 무료입니다. Zoo Tram 탑승과 우선 입장이 포함된 티켓은 성인 1,200,000동입니다.')},
        {'hoi': '빈펄 사파리는 몇 시에 문을 여나요?',
         'dap': '빈펄 사파리는 매일 09:00–16:00에 운영합니다. 동물 쇼와 줄루 댄스는 09:20, 11:20, 15:30에 열립니다.'},
        {'hoi': '빈펄 사파리는 오전과 오후 중 언제 가는 게 좋나요?',
         'dap': '시원한 오전에 가는 것이 좋습니다. 정오 무렵에는 햇볕이 강해 많은 동물이 쉬러 들어가 보기 어려워집니다.'},
        {'hoi': '빈펄 사파리에 음식을 가지고 들어갈 수 있나요?',
         'dap': '빈펄 사파리는 음식 반입이 안 됩니다. 어린 아기와 함께하는 가족은 아기용 음식을 조금 가져갈 수 있습니다.'},
    ],
    'vh_gio': ul('<strong>사파리 운영 시간:</strong> 09:00–16:00.',
                 '<strong>동물 쇼와 줄루 댄스:</strong> 09:20, 11:20, 15:30, 정문 구역.',
                 '<strong>빈원더스 운영 시간:</strong> 09:00–21:00, 19:00 이후 입장 불가.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.',
                    '<strong>경로:</strong> 60세 이상, 게이트에서 신분증 또는 여권 제시.'),
    'vh_hoan_huy': ul('<strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.'),
}

SYMPHONY = {
    'the_tieu_de': 'Symphony of the Sea 쇼',
    'thoi_gian': '저녁',
    'the_loai': '바다 위 불꽃 쇼',
    'the_goc': '야간 쇼',
    'the_nhan': KB + ' 티켓 증정\n음료와 팝콘 증정',
    'the_tick': 'Sunset Town 메인 쇼 19:30–20:05',
    'tim': 'Symphony of the Sea 불꽃 쇼 티켓 Sunset Town 선셋타운',
    'noi_bat': ('**3,000 m² 무대**: Sunset Town 바다 위에 200 m 길이로 펼쳐집니다.\n'
                '**제트스키 14대와 플라이보드 8대**가 불꽃, 음악, 조명과 함께 공연합니다.\n'
                '**메인 쇼 19:30–20:05**, 고공 불꽃 21:30–21:35.\n'
                '**관람석 티켓에 ' + KB + ' 티켓**, 음료 1잔과 팝콘 증정.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Sunset Town, An Thoi, 푸꾸옥 남부',
    'tra_loi': ('<p>Symphony of the Sea 관람석 티켓은 700,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만 어린이는 무료입니다. '
                '메인 쇼는 Sunset Town(An Thoi) 바다 위에서 19:30–20:05에 열립니다. 관람석 티켓에는 ' + KB + ' 티켓, 음료 1잔과 팝콘이 증정되며, '
                '저녁 뷔페 포함 패키지나 Kiss of the Sea 포함 패키지도 있습니다.</p>'),
    'thong_so': [
        {'icon': '🎆', 'nhan': '메인 쇼', 'gia_tri': '매일 저녁 19:30–20:05'},
        {'icon': '🏟️', 'nhan': '관람석 오픈', 'gia_tri': '18:00부터, 30분 일찍 도착 추천'},
        {'icon': '📏', 'nhan': '어린이', 'gia_tri': '1 m 미만 무료'},
        {'icon': '🎁', 'nhan': '관람석 티켓 혜택', 'gia_tri': KB + ' 티켓 + 음료 + 팝콘'},
    ],
    'goi': [
        {'ten_goi': 'Symphony of The Sea 공연 티켓', 'goc': 'Symphony of the Sea',
         'tieu_de': 'Symphony of the Sea 티켓 – 관람석', 'nhan': KB + ' 티켓 증정',
         'mo_ta': '관람석 좌석, ' + KB + ' 티켓, 음료 1잔과 팝콘 증정.',
         'bao_gom': ul('관람석에서 Symphony of the Sea 쇼 관람', KB + ' 입장권', '음료 1잔과 팝콘'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '관람석은 18:00부터 입장, 30분 일찍 도착 추천',
                         KB + ' 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of The Sea 2인 콤보', 'goc': 'Combo Kiss of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea 콤보(2매)', 'nhan': '1인 800,000동, 2인 단위 구매',
         'mo_ta': '2인 콤보 가격 1,600,000동, ' + KB + ' 티켓 증정.',
         'bao_gom': ul('Kiss of the Sea 쇼 관람권 2매', KB + ' 입장권'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '2인 단위 콤보: 인원을 짝수(2, 4, 6…)로 예약',
                         KB + ' 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장'),
         'van_hanh': ''},
        {'ten_goi': '2개 공연 콤보', 'goc': 'Combo 2 Show',
         'tieu_de': '2개 쇼 콤보: Symphony of the Sea + Kiss of the Sea', 'nhan': '하룻밤에 쇼 2개',
         'mo_ta': '19:30 Symphony of the Sea와 21:00 Kiss of the Sea 관람, ' + KB + ' 티켓 증정.',
         'bao_gom': ul('Symphony of the Sea 티켓', 'Kiss of the Sea 티켓', KB + ' 입장권'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', KB + ' 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장'),
         'van_hanh': ''},
        {'ten_goi': 'Chill Show', 'goc': 'Chill Show Bãi Biển',
         'tieu_de': 'Chill Show – 선셋 베이(Vinh Hoang Hon) 해변에서 관람', 'nhan': '음식 포함',
         'mo_ta': '해변에서 음식과 음료(F&B)와 함께 Symphony of the Sea 관람.',
         'bao_gom': ul('선셋 베이 해변의 Symphony of the Sea 관람 자리', '패키지별 음식과 음료(F&amp;B)', KB + ' 입장권'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '해변 구역은 18:00부터 오픈'),
         'van_hanh': ''},
        {'ten_goi': 'Dinner Show (일요일~목요일)', 'goc': 'Dinner Show – CN đến T5',
         'tieu_de': 'Dinner Show(일요일 – 목요일)', 'nhan': '저녁 뷔페',
         'mo_ta': 'Sun Bavaria에서 Symphony of the Sea + 저녁 뷔페 + 무제한 음료.',
         'bao_gom': ul('Sun Bavaria 레스토랑에서 Symphony of the Sea 관람', '저녁 뷔페와 무제한 음료', KB + ' 입장권'),
         'khong_bao_gom': ul('바다 앞 VIP 테이블 추가 요금: 4인석 800,000동, 8인석 1,600,000동, 16인석 3,200,000동',
                             '픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '일요일부터 목요일까지만 이용 가능', '뷔페 운영 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Dinner Show (금요일~토요일)', 'goc': 'Dinner Show – T6 & T7',
         'tieu_de': 'Dinner Show(금요일, 토요일)', 'nhan': '주말 저녁 뷔페',
         'mo_ta': 'Sun Bavaria에서 Symphony of the Sea + 저녁 뷔페 + 무제한 음료.',
         'bao_gom': ul('Sun Bavaria 레스토랑에서 Symphony of the Sea 관람', '저녁 뷔페와 무제한 음료', KB + ' 입장권'),
         'khong_bao_gom': ul('바다 앞 VIP 테이블 추가 요금: 4인석 800,000동, 8인석 1,600,000동, 16인석 3,200,000동',
                             '픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '금요일과 토요일에만 이용 가능', '뷔페 운영 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Night Paradise', 'goc': 'Night Paradise',
         'tieu_de': 'Night Paradise: Kiss of the Sea + 저녁 뷔페 + Symphony of the Sea', 'nhan': '저녁 풀코스',
         'mo_ta': '저녁 뷔페, 무제한 음료, Symphony of the Sea와 Kiss of the Sea 모두 관람.',
         'bao_gom': ul('Symphony of the Sea 관람', 'Kiss of the Sea 티켓', '저녁 뷔페와 무제한 음료', KB + ' 입장권'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '뷔페 운영 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Sun Paradise 2일 패키지', 'goc': 'Sun Paradise 2 ngày',
         'tieu_de': 'Sun Paradise 2일', 'nhan': '2일 패키지',
         'mo_ta': '혼텀 케이블카 왕복 + 망고 뷔페 + Kiss of the Sea + Symphony of the Sea + 저녁 뷔페.',
         'bao_gom': ul('혼텀 케이블카 왕복권과 망고(Mango) 점심 뷔페', 'Kiss of the Sea 티켓',
                       '저녁 뷔페와 무제한 음료를 곁들인 Symphony of the Sea 관람', KB + ' 입장권'),
         'khong_bao_gom': ul('픽업', '패키지 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 Sun World – Sunset Town 및 Bavaria 레스토랑 요금표 기준이며 08/11/2026부터 적용됩니다.',
    'faq': [
        {'hoi': 'Symphony of the Sea 티켓은 얼마인가요?',
         'dap': ('Symphony of the Sea 관람석 티켓은 700,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). '
                 '해변의 Chill Show는 800,000동, Dinner Show는 1,200,000동(일요일 – 목요일), 1,300,000동(금요일, 토요일)입니다.')},
        {'hoi': 'Symphony of the Sea 쇼는 몇 시에 하나요?',
         'dap': 'Symphony of the Sea 메인 쇼는 Sunset Town 바다 위에서 19:30–20:05에 열리고, 고공 불꽃은 21:30–21:35입니다. 관람석은 18:00부터 입장할 수 있습니다.'},
        {'hoi': 'Symphony of the Sea 티켓에 ' + KB + ' 티켓이 포함되나요?',
         'dap': ('네. 관람석 티켓에는 ' + KB + ' 티켓, 음료 1잔과 팝콘이 증정됩니다. '
                 + KB + '는 07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있어, 쇼를 본 뒤 다리에 올라갈 수 있습니다.')},
        {'hoi': 'Symphony of the Sea 티켓을 취소하면 환불되나요?',
         'dap': ('24시간 전에 취소하면 80% 환불됩니다. 공연 24시간 이내 취소, 지각, 불참은 환불되지 않습니다. '
                 '날씨로 쇼가 연기되면 날짜를 변경하거나 100% 환불받을 수 있습니다.')},
    ],
    'vh_gio': ul('<strong>메인 쇼:</strong> 19:30–20:05; 고공 불꽃 21:30–21:35.',
                 '<strong>관람석과 해변</strong>은 18:00부터 오픈; Sun Bavaria 레스토랑 17:00–23:00, 뷔페 18:00–21:00.',
                 '<strong>Kiss of the Sea:</strong> 21:00–21:30, 화요일 휴무.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금(Sun Paradise만 1 m – 1.4 m 미만 어린이 요금 있음).'),
    'vh_hoan_huy': ul('<strong>티켓 취소:</strong> 24시간 전 취소 시 80% 환불; 공연 24시간 이내 취소, 지각, 불참은 환불 불가.',
                      '<strong>악천후:</strong> 쇼가 임시 연기될 수 있으며, 일정을 다시 잡을 수 없으면 관람일 변경 또는 100% 환불.'),
}

GRAND_WORLD = {
    'the_tieu_de': '그랜드월드 푸꾸옥',
    'thoi_gian': '반나절',
    'the_loai': '야간 거리 & 실경 쇼',
    'the_goc': '야간 쇼',
    'the_nhan': 'Venice River 곤돌라 보트\nTeddy Bear Museum',
    'the_tick': '저녁 빅쇼 20:15–21:00',
    'tim': '그랜드월드 푸꾸옥 입장권 Grand World The Quintessence of Vietnam Teddy Bear Museum Venice',
    'noi_bat': ('**The Quintessence of Vietnam 쇼**: 저녁 빅쇼 20:15–21:00.\n'
                '**Venice 운하 곤돌라 보트** 07:30–10:30, 15:30–18:30.\n'
                '**Teddy Bear Museum** 운영 08:00–22:00.\n'
                '**단지 운영 06:00–23:59**, 15:30부터 다양한 거리 공연.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Bai Dai, Ganh Dau, 푸꾸옥 북부',
    'tra_loi': ('<p>그랜드월드 푸꾸옥의 The Quintessence of Vietnam 쇼 티켓은 성인 300,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 230,000동입니다. '
                'Teddy Bear Museum 또는 곤돌라 보트 티켓은 200,000동, 2–3개 서비스 콤보는 300,000–500,000동입니다. '
                '그랜드월드 단지는 06:00–23:59에 운영하며, The Quintessence of Vietnam 빅쇼는 20:15–21:00에 열립니다.</p>'),
    'thong_so': [
        {'icon': '🕕', 'nhan': '단지 운영', 'gia_tri': '매일 06:00–23:59'},
        {'icon': '🎭', 'nhan': 'The Quintessence of Vietnam', 'gia_tri': '빅쇼 20:15–21:00'},
        {'icon': '🛶', 'nhan': '곤돌라 보트', 'gia_tri': '07:30–10:30 · 15:30–18:30'},
        {'icon': '🧸', 'nhan': 'Teddy Bear Museum', 'gia_tri': '08:00–22:00'},
    ],
    'goi': [
        {'ten_goi': 'The Quintessence of Vietnam 공연 티켓', 'goc': 'Vé show Tinh Hoa Việt Nam',
         'tieu_de': 'The Quintessence of Vietnam 쇼 티켓', 'nhan': '야간 쇼',
         'mo_ta': '그랜드월드 실경 빅쇼 20:15–21:00.',
         'bao_gom': ul('The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '공연 시작 20:15 전에 도착'),
         'van_hanh': ''},
        {'ten_goi': 'Teddy Bear Museum 입장권', 'goc': 'Vé bảo tàng Gấu Teddy',
         'tieu_de': 'Teddy Bear Museum 입장권', 'nhan': '',
         'mo_ta': 'Teddy Bear Museum 관람, 운영 08:00–22:00.',
         'bao_gom': ul('Teddy Bear Museum'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '운영 시간 08:00–22:00에 입장'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 보트 체험', 'goc': 'Vé đi thuyền Gondola',
         'tieu_de': 'Venice 운하 곤돌라 보트 티켓', 'nhan': '',
         'mo_ta': 'Venice 운하에서 곤돌라 보트 타기.',
         'bao_gom': ul('Venice 운하 곤돌라 보트'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '07:30–10:30 또는 15:30–18:30에 탑승'),
         'van_hanh': ''},
        {'ten_goi': 'The Quintessence of Vietnam + Teddy Bear Museum 콤보', 'goc': 'Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': 'The Quintessence of Vietnam + Teddy Bear Museum 콤보', 'nhan': '2개 서비스 콤보',
         'mo_ta': 'The Quintessence of Vietnam 빅쇼 관람과 Teddy Bear Museum 관람.',
         'bao_gom': ul('The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜에 두 서비스 모두 이용'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 보트 + Teddy Bear Museum 콤보', 'goc': 'Chèo thuyền Venice + Bảo Tàng Gấu',
         'tieu_de': 'Venice 곤돌라 보트 + Teddy Bear Museum 콤보', 'nhan': '2개 서비스 콤보',
         'mo_ta': 'Venice 운하 곤돌라 보트와 Teddy Bear Museum 관람.',
         'bao_gom': ul('Venice 운하 곤돌라 보트', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜에 두 서비스 모두 이용'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 보트 + The Quintessence of Vietnam 콤보', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam',
         'tieu_de': 'Venice 곤돌라 보트 + The Quintessence of Vietnam 콤보', 'nhan': '2개 서비스 콤보',
         'mo_ta': '오후에 곤돌라 보트를 타고 The Quintessence of Vietnam 빅쇼 관람.',
         'bao_gom': ul('Venice 운하 곤돌라 보트', 'The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '15:30–18:30에 보트 탑승, 20:15 쇼 관람'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 보트 + The Quintessence of Vietnam + Teddy Bear Museum 콤보',
         'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': '3개 서비스 콤보: Venice 보트 + The Quintessence of Vietnam + Teddy Bear Museum', 'nhan': '그랜드월드 풀코스',
         'mo_ta': '곤돌라 보트, Teddy Bear Museum 관람, The Quintessence of Vietnam 빅쇼 관람.',
         'bao_gom': ul('Venice 운하 곤돌라 보트', 'Teddy Bear Museum', 'The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)'),
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '선택한 날짜에 세 서비스 모두 이용'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World Daily Tour – Phu Quoc Tron Vi', 'goc': 'Daily Tour Grand World – Phú Quốc Trọn Vị',
         'tieu_de': '그랜드월드 데일리 투어 – Phu Quoc Tron Vi', 'nhan': '1일 투어',
         'mo_ta': '그랜드월드 1일 투어 패키지 «Phu Quoc Tron Vi».',
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World Daily Tour – Phu Quoc Het Y', 'goc': 'Daily Tour Grand World – Phú Quốc Hết Ý',
         'tieu_de': '그랜드월드 데일리 투어 – Phu Quoc Het Y', 'nhan': '1일 투어',
         'mo_ta': '그랜드월드 1일 투어 패키지 «Phu Quoc Het Y».',
         'khong_bao_gom': ul('그랜드월드까지의 이동', '단지 내 전동카(1인 100,000동)', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 그랜드월드 푸꾸옥 요금표 기준이며 01/10/2026부터 적용됩니다.',
    'faq': [
        {'hoi': '그랜드월드 푸꾸옥 입장권은 얼마인가요?',
         'dap': ('그랜드월드는 서비스별로 티켓을 따로 판매합니다: The Quintessence of Vietnam 쇼 300,000동, Teddy Bear Museum과 곤돌라 보트는 각 200,000동입니다'
                 '(성인 가격, 01/10/2026부터). 3개 서비스 콤보는 성인 500,000동입니다.')},
        {'hoi': 'The Quintessence of Vietnam 쇼는 몇 시에 하나요?',
         'dap': 'The Quintessence of Vietnam 빅쇼는 저녁 20:15–21:00에 열리고, 오전에는 08:00–12:00에 미니 쇼가 있습니다. 일정은 날씨에 따라 바뀔 수 있습니다.'},
        {'hoi': '그랜드월드 곤돌라 보트는 몇 시에 타나요?',
         'dap': 'Venice 운하 곤돌라 보트는 07:30–10:30, 15:30–18:30에 운행합니다. 오후에 보트를 타고 20:15 The Quintessence of Vietnam 쇼까지 보는 일정이 좋습니다.'},
        {'hoi': '그랜드월드 티켓은 환불이나 취소가 되나요?',
         'dap': '구매한 티켓은 환불, 취소, 변경이 안 됩니다. 불가항력인 경우에는 날짜를 변경하거나 환불을 요청할 수 있습니다.'},
    ],
    'vh_gio': ul('<strong>그랜드월드 단지:</strong> 매일 06:00–23:59.',
                 '<strong>The Quintessence of Vietnam 쇼:</strong> 빅쇼 20:15–21:00, 오전 미니 쇼 08:00–12:00.',
                 '<strong>Venice 운하 곤돌라 보트:</strong> 07:30–10:30, 15:30–18:30.',
                 '<strong>Teddy Bear Museum:</strong> 08:00–22:00.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 14세 미만은 성인 동반 필수.'),
    'vh_hoan_huy': ul('<strong>환불, 취소, 날짜 변경:</strong> 구매한 티켓은 환불, 취소, 변경 불가; 불가항력인 경우 날짜 변경 또는 환불 요청 가능.'),
}

SEAWALKER = {
    'the_tieu_de': '바닷속 씨워킹 Seawalker',
    'thoi_gian': '반나절',
    'the_loai': '바닷속 걷기 체험',
    'the_goc': '바다 체험',
    'the_nhan': '수영 못해도 가능\n4세부터 65세까지',
    'the_tick': '패키지에 따라 바닷속 10–20분 걷기',
    'tim': '씨워킹 바닷속 걷기 산호 티켓 Seawalker Phu Quoc',
    'noi_bat': ('**수영 못해도 가능**: 전용 헬멧을 쓰고 평소처럼 숨 쉬며, 머리도 젖지 않습니다.\n'
                '**패키지에 따라 바닷속 10–20분 걷기**, 산호를 보고 물고기 먹이 주기.\n'
                '**다이버가 물속에서 동행**합니다.\n'
                '**스탠다드와 VIP 패키지**는 수중 사진과 영상 촬영 포함.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': '산호 공원, 푸꾸옥 섬 스피드보트 투어와 함께 진행',
    'tra_loi': ('<p>씨워킹 Seawalker 티켓은 체험 패키지(10분) 1,250,000동, 스탠다드 패키지(15분, 사진·영상 촬영 포함) 1,550,000동, '
                'VIP 패키지(20분) 2,150,000동이며 모든 고객 같은 가격입니다. 수영을 못해도 되며, 건강한 4세부터 65세까지 참여할 수 있습니다.</p>'),
    'thong_so': [
        {'icon': '🤿', 'nhan': '수영 못해도 가능', 'gia_tri': '전용 헬멧 착용'},
        {'icon': '👨‍👩‍👧', 'nhan': '나이', 'gia_tri': '4세부터 65세까지'},
        {'icon': '⏱️', 'nhan': '물속 시간', 'gia_tri': '패키지에 따라 10–20분'},
        {'icon': '🚤', 'nhan': '함께 진행', 'gia_tri': '섬 스피드보트 투어'},
    ],
    'nhan_nl': '1인(4세부터 65세까지)',
    'ghi_chu_gia': '모든 고객 같은 가격',
    'goi': [
        {'ten_goi': '체험', 'goc': 'Gói Trải nghiệm',
         'tieu_de': '체험 패키지 – 10분', 'nhan': '처음 해 보는 분께',
         'mo_ta': '바닷속을 걸으며 산호 공원 10분 탐험, 물고기 먹이 주기.',
         'bao_gom': ul('바닷속 걷기 10분', '바닷속 물고기 먹이 주기', '전용 헬멧, 다이버 동행'),
         'khong_bao_gom': ul('수중 사진·영상 촬영', '다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)', '기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '심혈관 질환이나 호흡기 질환이 있으면 참여 불가'),
         'van_hanh': ''},
        {'ten_goi': '스탠다드', 'goc': 'Gói Tiêu chuẩn',
         'tieu_de': '스탠다드 패키지 – 15분, 사진 촬영 포함', 'nhan': '사진과 영상 포함',
         'mo_ta': '바닷속 걷기 15분, 물고기 먹이 주기, 사진·영상 촬영 콤보.',
         'bao_gom': ul('바닷속 걷기 15분', '바닷속 물고기 먹이 주기', '수중 사진·영상 촬영 콤보', '전용 헬멧, 다이버 동행'),
         'khong_bao_gom': ul('다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)', '기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '심혈관 질환이나 호흡기 질환이 있으면 참여 불가'),
         'van_hanh': ''},
        {'ten_goi': 'VIP', 'goc': 'Gói VIP',
         'tieu_de': 'VIP 패키지 – 20분', 'nhan': '가장 긴 시간',
         'mo_ta': '바닷속 걷기 20분, 물고기 먹이 주기, 버블 댄스, 사진·영상 촬영.',
         'bao_gom': ul('바닷속 걷기 20분', '바닷속 물고기 먹이 주기', '수중 버블 댄스', '수중 사진·영상 촬영 콤보', '전용 헬멧, 다이버 동행'),
         'khong_bao_gom': ul('다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)', '기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '심혈관 질환이나 호흡기 질환이 있으면 참여 불가'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 씨워킹 Seawalker 서비스 요금표(wiki 04.3) 기준이며 05/12/2026에 상품 페이지와 대조했습니다.',
    'faq': [
        {'hoi': '씨워킹 Seawalker 티켓은 얼마인가요?',
         'dap': ('Seawalker 티켓은 체험 패키지(10분) 1,250,000동, 스탠다드 패키지(15분, 사진·영상 촬영 포함) 1,550,000동, '
                 'VIP 패키지(20분) 2,150,000동입니다. 모든 고객 같은 가격입니다.')},
        {'hoi': '수영을 못해도 바닷속 걷기를 할 수 있나요?',
         'dap': '네. 전용 헬멧을 쓰고 물속에서 평소처럼 숨을 쉬며, 다이버가 동행하므로 수영을 못해도 됩니다.'},
        {'hoi': '아이는 몇 살부터 Seawalker를 할 수 있나요?',
         'dap': 'Seawalker는 건강한 4세부터 65세까지 참여할 수 있습니다. 심혈관 질환이나 호흡기 질환이 있는 분은 참여하지 않는 것이 좋습니다.'},
    ],
    'vh_tre_em': ul('<strong>나이:</strong> 4세부터 65세까지, 건강한 분.',
                    '<strong>건강:</strong> 물속에 들어가면 압력이 변하므로 심혈관 질환이나 호흡기 질환이 있으면 참여 불가.'),
    'vh_hoan_huy': ul('<strong>환불, 취소:</strong> Rooty Trip 결제 및 환불·취소 정책에 따릅니다.'),
}

DANH_MUC = {
    'dm_h1': '푸꾸옥 입장권',
    'dm_mo_dau': ('Rooty Trip은 푸꾸옥의 주요 입장권 6가지를 판매합니다: 남부의 혼텀 케이블카(850,000동부터), Symphony of the Sea(700,000동부터), '
                  '씨워킹 Seawalker(1,250,000동부터), 북부의 빈원더스(1,050,000동부터), 빈펄 사파리(950,000동부터), 그랜드월드(300,000동부터). '
                  '위 가격은 Sun World와 빈펄 요금표 기준 성인 가격이며 12/2026에 업데이트했습니다. '
                  '티켓 페이지에서 날짜, 패키지, 인원을 바로 선택하고 온라인으로 결제하면 이메일로 QR 코드를 받아 게이트에서 스캔하면 됩니다.'),
    'dm_seo': ('<h2>2026년 12월 푸꾸옥 입장권 가격은 얼마인가요?</h2>\n'
               '<p>2026년 12월 푸꾸옥 성인 입장권 가격은 300,000동(그랜드월드 The Quintessence of Vietnam 쇼)부터 1,250,000동'
               '(씨워킹 Seawalker 체험 패키지)까지입니다. 키 1 m 이상 1.4 m 미만 어린이는 어린이 요금이고, Sun World와 빈펄 시설에서는 키 1 m 미만 어린이가 무료입니다.</p>\n'
               '<div class="rt-table-scroll">\n<table>\n<thead><tr><th scope="col">티켓</th><th scope="col">지역</th><th scope="col">성인</th><th scope="col">어린이 1 m – 1.4 m 미만</th></tr></thead>\n<tbody>\n'
               '<tr><td>혼텀 케이블카 왕복</td><td>남부</td><td>850,000동</td><td>700,000동</td></tr>\n'
               '<tr><td>Symphony of the Sea(관람석)</td><td>남부</td><td>700,000동</td><td>700,000동</td></tr>\n'
               '<tr><td>씨워킹 Seawalker 체험 패키지</td><td>남부</td><td>1,250,000동</td><td>1,250,000동(4세부터)</td></tr>\n'
               '<tr><td>빈원더스 푸꾸옥</td><td>북부</td><td>1,050,000동</td><td>800,000동</td></tr>\n'
               '<tr><td>빈펄 사파리</td><td>북부</td><td>950,000동</td><td>710,000동</td></tr>\n'
               '<tr><td>그랜드월드: The Quintessence of Vietnam 쇼</td><td>북부</td><td>300,000동</td><td>230,000동</td></tr>\n'
               '</tbody>\n</table>\n</div>\n'
               '<p class="rt-src">출처: Rooty Trip 요금표(Sun World 01/01/2026 및 08/11/2026부터 적용; 빈펄, 그랜드월드 01/10/2026부터; '
               'Seawalker는 공급사 요금표 기준), 04/12/2026 상품 페이지와 대조.</p>\n'
               '<h3>푸꾸옥 남부에서 하루를 보낸다면 어떤 티켓이 좋나요?</h3>\n'
               '<p>푸꾸옥 남부에서 가장 좋은 하루 일정은 오전에 혼텀 케이블카를 타고, 15:30–17:30 회차로 Anh Duong 역에 돌아와 '
               '19:30에 Sunset Town에서 Symphony of the Sea를 보는 것입니다. 케이블카 티켓과 Symphony 티켓 모두 ' + KB + ' 티켓이 증정됩니다. '
               '일반 티켓은 ' + KB + '에 07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있으므로, 일몰은 Sunset Town 해변에서 보세요.</p>\n'
               '<h3>푸꾸옥 북부에서 하루를 보낸다면 어떤 티켓이 좋나요?</h3>\n'
               '<p>푸꾸옥 북부에서는 어린아이가 있는 가족이 보통 오전에 빈펄 사파리(운영 09:00–16:00), 오후에 빈원더스를 '
               '빈원더스 + 사파리 1일 콤보(성인 1,500,000동)로 함께 이용합니다. 저녁에는 같은 Ganh Dau 지역의 그랜드월드에 들러 '
               'The Quintessence of Vietnam 쇼를 보거나 Venice 운하에서 곤돌라 보트를 탈 수 있습니다.</p>'),
    'dm_faq': [
        {'hoi': 'Rooty Trip에서 예약한 입장권은 어떻게 받나요?',
         'dap': ('결제 후 Rooty Trip이 이메일로 QR 코드를 보내 드립니다. 휴대폰의 QR 코드를 게이트에서 스캔하면 되며 종이 티켓은 필요 없습니다. '
                 '코드를 받지 못했다면 전화 또는 WhatsApp / Zalo 088.606.8886으로 연락하세요(매일 08:00–22:00).')},
        {'hoi': '아이는 키가 몇 cm부터 티켓을 사야 하나요?',
         'dap': ('Sun World와 빈펄 시설에서는 키 1 m 미만 어린이는 무료, 1 m 이상 1.4 m 미만은 어린이 요금, 1.4 m 이상은 성인 요금입니다. '
                 'Seawalker는 모든 고객 같은 가격이며 4세 이상만 참여할 수 있습니다.')},
        {'hoi': '구매한 티켓은 날짜 변경이나 환불이 되나요?',
         'dap': ('혼텀 케이블카 티켓은 구매 후 환불, 취소, 변경이 안 됩니다. 날씨나 불가항력으로 Sun World가 운행을 중단하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다. '
                 '티켓별 조건은 각 티켓 페이지의 «운영 정보 & 규정» 항목에 나와 있습니다.')},
        {'hoi': '경로 요금이 따로 있나요?',
         'dap': ('빈원더스, 빈펄 사파리, 그랜드월드는 경로 요금이 있습니다(60세 이상, 게이트에서 신분증 또는 여권 제시). 입장권의 경로 요금은 어린이 요금과 같습니다. '
                 '현재 Sun World 요금표에는 혼텀 케이블카와 Symphony of the Sea의 별도 경로 요금이 없습니다.')},
    ],
    'dm_ck': [
        {'tieu_de': '공급사 요금표 기준 가격', 'mo_ta': '티켓 가격은 Sun World, 빈펄, Seawalker 공급사 요금표에서 가져오며 적용 날짜를 함께 표시합니다.'},
        {'tieu_de': '이메일로 QR 코드 발송', 'mo_ta': '온라인으로 결제하고 이메일로 QR 코드를 받아 게이트에서 스캔하세요. 티켓 출력은 필요 없습니다.'},
        {'tieu_de': '매일 08:00–22:00 고객 지원', 'mo_ta': 'Hotline, Zalo, WhatsApp 088.606.8886 · 이메일 cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc.'},
    ],
}

VE = {
    58833: HON_THOM,
    58836: VINWONDERS,
    58839: SAFARI,
    66639: SYMPHONY,
    58847: GRAND_WORLD,
    58818: SEAWALKER,
    45037: DANH_MUC,
}

UI = {
    'Bắc đảo': '북부',
    'Nam đảo': '남부',
    'Chỉ từ': '최저',
    'Liên hệ': '문의하기',
    'Xem chi tiết →': '자세히 보기 →',
    'Ảnh banner {n}': '배너 이미지 {n}',
    'Trang chủ': '홈',
    'Vé tham quan': '입장권',
    'Tìm tên vé: Hòn Thơm, Safari, Seawalker…': '티켓 검색: 혼텀, 사파리, Seawalker…',
    'Tìm theo tên vé': '티켓 이름으로 검색',
    'Lọc theo khu vực': '지역별 필터',
    'Tất cả': '전체',
    'Show tối': '야간 쇼',
    'Sắp xếp': '정렬',
    'Sắp xếp: Mặc định': '정렬: 기본순',
    'Giá: thấp đến cao': '가격: 낮은 순',
    'Giá: cao đến thấp': '가격: 높은 순',
    'Hiển thị {a} / {b} vé': '티켓 {a} / {b}개 표시',
    'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.': '맞는 티켓이 없습니다. 필터를 해제하거나 다른 이름으로 검색해 보세요.',
    'Câu hỏi thường gặp về vé tham quan Phú Quốc': '푸꾸옥 입장권 자주 묻는 질문',
    'Cam kết của Rooty Trip': 'Rooty Trip의 약속',
    'Cẩm nang Phú Quốc nên đọc trước khi đi': '출발 전에 읽어 볼 푸꾸옥 가이드',
    'Giờ hoạt động / lịch chạy': '운영 시간 / 운행 일정',
    'Trẻ em và đối tượng': '어린이 및 이용 대상',
    'Hoàn, huỷ và đổi vé': '환불, 취소 및 변경',
    'Bớt 1 {x}': '{x} 1명 빼기',
    'Thêm 1 {x}': '{x} 1명 추가',
    'Người lớn (từ 1,4 m)': '성인(키 1.4 m 이상)',
    'Trẻ em (1 m – dưới 1,4 m)': '어린이(키 1 m – 1.4 m 미만)',
    'Người cao tuổi': '경로',
    'Dưới 1 m: miễn phí': '1 m 미만: 무료',
    'Cao tuổi: {x}': '경로: {x}',
    'Trẻ em: {x}': '어린이: {x}',
    'Bao gồm': '포함 사항',
    'Không bao gồm': '불포함 사항',
    'Cách sử dụng vé': '티켓 이용 방법',
    'Thông tin vận hành & quy định': '운영 정보 & 규정',
    'Chi tiết gói ▾': '패키지 상세 ▾',
    'Thu gọn ▴': '접기 ▴',
    'Giá thay đổi theo ngày': '날짜별로 가격이 다릅니다',
    'Bán: {x}': '판매: {x}',
    'Chọn gói': '선택',
    'Đang chọn ✓': '선택됨 ✓',
    'Ngày sử dụng vé': '이용일',
    'Chọn ngày sử dụng': '이용일 선택',
    'Hôm nay': '오늘',
    'Ngày mai': '내일',
    'Chưa chọn ngày sử dụng.': '이용일을 아직 선택하지 않았습니다.',
    'Số lượng khách': '인원',
    ' / vé': ' / 1매',
    ' / vé · dưới 1 m miễn phí': ' / 1매 · 1 m 미만 무료',
    'Họ và tên khách đặt': '예약자 이름',
    'Họ và tên khách đặt *': '예약자 이름 *',
    'Số điện thoại nhận vé': '전화번호',
    'Số điện thoại / Zalo *': '전화번호 / WhatsApp *',
    'Email nhận vé điện tử QR': 'QR 전자 티켓 받을 이메일',
    'Email nhận vé QR *': 'QR 티켓 받을 이메일 *',
    'Tổng tiền thanh toán:': '총 결제 금액:',
    'Thanh toán ngay': '지금 결제',
    'Dữ liệu sẽ gửi:': '전송할 정보:',
    'Ảnh trước': '이전 이미지',
    'Ảnh sau': '다음 이미지',
    'Chọn ảnh': '이미지 선택',
    'Xem ảnh': '이미지 보기',
    'Đóng ảnh': '이미지 닫기',
    'Điểm nổi bật trải nghiệm': '체험 하이라이트',
    'Giá từ': '최저가',
    'Chọn gói vé & Đặt ngay ▾': '패키지 선택 & 예약 ▾',
    'Chọn gói {x}': '{x} 패키지 선택',
    'Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.': '«패키지 상세»를 눌러 포함 내용을 확인하고, «선택»을 눌러 날짜와 인원을 고르세요.',
    'Câu hỏi thường gặp về {x}': '{x} 자주 묻는 질문',
    'T2': '월',
    'T3': '화',
    'T4': '수',
    'T5': '목',
    'T6': '금',
    'T7': '토',
    'CN': '일',
    'Xác nhận thông tin': '다음',
    'Nhập thông tin để hoàn tất đặt tour': '예약을 완료하려면 정보를 입력하세요',
    'Thông tin đặt tour': '예약 정보',
    'Người lớn': '성인',
    'Trẻ em': '어린이',
    'Tổng phụ thu': '추가 요금 합계',
    'Ngày khởi hành': '이용일',
    'Loại tour': '패키지',
    'Tổng tiền': '합계',
    'Chủ nhật': '일요일',
    'Thứ 2': '월요일',
    'Thứ 3': '화요일',
    'Thứ 4': '수요일',
    'Thứ 5': '목요일',
    'Thứ 6': '금요일',
    'Thứ 7': '토요일',
    'Vé này cần đặt trước': '사전 예약 필요:',
    ' {n} ngày': ' 이용 {n}일 전까지',
    ', chốt {g} hằng ngày': ', 매일 {g}(베트남 시간) 마감',
    '. Ngày sớm nhất: {d}.': '. 가장 빠른 이용일: {d}.',
    'Sớm nhất {d}': '최소 {d}부터',
    '{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.': '이 패키지는 {w}에는 판매하지 않습니다({t}만 판매). 다른 날짜를 선택해 주세요.',
    'Ngày sử dụng: {w}, {d}': '이용일: {w}, {d}',
    ' · giá áp dụng {k}': ' · {k} 적용 가격',
    'từ {d}': '{d}부터',
    'Chọn ngày sử dụng trước': '먼저 날짜를 선택하세요',
    'Đang chuyển sang trang thanh toán…': '결제 페이지로 이동 중…',
    'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.': '아래 인증을 완료하면 결제 페이지로 자동 이동합니다.',
    'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.': '예약 정보를 보내지 못했습니다. 방금 열린 창의 입력란을 다시 확인해 주세요.',
    'Gói không bán vào ngày đã chọn': '선택한 날짜에는 판매하지 않는 패키지입니다',
}
