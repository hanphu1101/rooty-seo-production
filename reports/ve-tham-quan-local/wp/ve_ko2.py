"""Bản tiếng Hàn (ko) cho 3 vé mới — dịch từ bản tiếng Việt (vn_nguon2.json), 05/12/2026.

ID bản KO (WPML): Kiss of the Sea 68722; Cầu Hôn (Kiss Bridge) 58897; Sunset Sanato 58906.
Gói KO: «ten_goi» = tên gói theme bản KO (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá.
Cùng quy ước với ve_ko.py. Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


KB = '키스 브리지(Kiss Bridge)'

KISS_OF_THE_SEA = {
    'the_tieu_de': 'Kiss of the Sea 쇼',
    'thoi_gian': '저녁',
    'the_loai': '분수·레이저·불꽃 쇼',
    'the_goc': '야간 쇼',
    'the_nhan': '피날레 불꽃 약 4분\n2매 콤보에 ' + KB + ' 티켓 증정',
    'the_tick': 'Sunset Town에서 21:00–21:30 공연, 화요일 휴무',
    'tim': 'Kiss of the Sea 티켓 바다의 키스 Kiss The Stars 분수 불꽃 쇼 Sunset Town 선셋 타운',
    'noi_bat': ('**분수, 레이저, 불, 영상 연출**이 Sunset Town의 밤바다를 배경으로 펼쳐집니다.\n'
                '**피날레 불꽃** 약 4분, 21/06/2026부터 다시 진행.\n'
                '**사랑과 바다에 관한 이야기**를 ' + KB + ' 옆 야외 무대에서 공연합니다.\n'
                '**매일 저녁 21:00–21:30 공연, 화요일 휴무**; 20:30 전에 도착하세요.\n'
                '**2매 콤보에 ' + KB + ' 티켓 증정**.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Sunset Town, An Thoi, 푸꾸옥 남부',
    'tra_loi': ('<p>Kiss of the Sea 티켓은 1인 800,000동이며, 키 1 m 이상 어린이는 성인과 같은 가격, 1 m 미만은 무료입니다. '
                '쇼는 화요일을 제외한 매일 저녁 21:00–21:30에 Sunset Town(푸꾸옥 남부)에서 열리며, 분수, 레이저, 불, 영상 연출에 약 4분간의 불꽃으로 마무리됩니다. '
                '2매 콤보는 1,600,000동이며 ' + KB + ' 티켓이 증정됩니다.</p>'),
    'thong_so': [
        {'icon': '⏰', 'nhan': '공연 시간', 'gia_tri': '21:00–21:30, 화요일 휴무'},
        {'icon': '🎆', 'nhan': '불꽃', 'gia_tri': '쇼 마지막 약 4분'},
        {'icon': '📏', 'nhan': '어린이', 'gia_tri': '1 m 미만 무료'},
        {'icon': '🎫', 'nhan': 'QR 티켓', 'gia_tri': '이메일로 수령, 게이트에서 스캔'},
    ],
    'goi': [
        {'ten_goi': 'Kiss of the Sea', 'goc': 'Kiss of the sea',
         'tieu_de': 'Kiss of the Sea 티켓', 'nhan': '1인 티켓',
         'mo_ta': 'Sunset Town에서 21:00–21:30에 열리는 Kiss of the Sea 쇼 관람권, 1인 단위 구매.',
         'bao_gom': ul('선택한 날짜의 Kiss of the Sea 쇼 관람권', '쇼 구역 직원이 검표 게이트와 좌석 구역 안내'),
         'khong_bao_gom': ul('픽업', '프로그램 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '검표와 착석을 위해 20:30 전에 도착', '화요일은 휴무이니 다른 날짜 선택'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of the Sea 콤보 티켓 (2매)', 'goc': 'Vé Combo Kiss Of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea 콤보(2매)', 'nhan': '1인 800,000동, ' + KB + ' 티켓 증정',
         'mo_ta': 'Kiss of the Sea 관람권 2매 콤보 1,600,000동, ' + KB + ' 입장권 증정.',
         'bao_gom': ul('Kiss of the Sea 쇼 관람권 2매', KB + ' 입장권', '쇼 구역 직원이 검표 게이트와 좌석 구역 안내'),
         'khong_bao_gom': ul('픽업', '프로그램 외 식사와 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '검표와 착석을 위해 20:30 전에 도착',
                         KB + ' 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 Sun World – Sunset Town 요금표 기준이며 08/11/2026부터 적용됩니다.',
    'faq': [
        {'hoi': 'Kiss of the Sea 티켓은 얼마인가요?',
         'dap': ('Kiss of the Sea 티켓은 1인 800,000동이며, 키 1 m 이상 어린이는 성인과 같은 가격, 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). '
                 '2매 콤보는 1,600,000동이며 ' + KB + ' 입장권이 증정됩니다.')},
        {'hoi': 'Kiss of the Sea 쇼는 몇 시에 하나요?',
         'dap': 'Kiss of the Sea는 매일 저녁 21:00–21:30에 공연하며 화요일은 휴무입니다. 검표, 착석, 좋은 자리 확보를 위해 20:30 전에 도착하세요.'},
        {'hoi': 'Kiss of the Sea에서 불꽃놀이를 하나요?',
         'dap': '네. 21/06/2026부터 Kiss of the Sea 쇼는 약 4분간의 불꽃으로 마무리되며, Sun World의 새 공지가 있을 때까지 적용됩니다.'},
        {'hoi': 'Kiss of the Sea 쇼는 어디에서 보나요?',
         'dap': ('Kiss of the Sea는 푸꾸옥 남부 Sunset Town(선셋 타운)에서 열립니다. 키스 광장(Quang truong Nu Hon)의 관람석 게이트에서 검표하며, '
                 '직원이 티켓 종류에 맞는 게이트와 좌석 구역을 안내합니다.')},
        {'hoi': 'Symphony of the Sea와 Kiss of the Sea를 하룻밤에 모두 볼 수 있나요?',
         'dap': ('네. Symphony of the Sea는 19:30–20:05, Kiss of the Sea는 21:00–21:30에 같은 Sunset Town에서 열립니다. '
                 'Rooty Trip에는 두 쇼를 함께 보는 2개 쇼 콤보가 있으며, Symphony of the Sea 티켓 페이지에서 예약할 수 있습니다.')},
        {'hoi': 'Kiss of the Sea 티켓을 취소하면 환불되나요?',
         'dap': ('24시간 전에 취소하면 80% 환불됩니다. 공연 24시간 이내 취소, 지각, 불참은 환불되지 않습니다. '
                 '악천후로 쇼가 연기되면 관람일을 변경하거나 100% 환불받을 수 있습니다.')},
    ],
    'vh_gio': ul('<strong>Kiss of the Sea:</strong> 21:00–21:30, 화요일 휴무.',
                 '<strong>불꽃:</strong> 21/06/2026부터 쇼 마지막에 약 4분간 불꽃(새 공지가 있을 때까지).',
                 '<strong>검표:</strong> 20:30 전에 키스 광장(Quang truong Nu Hon, Sunset Town) 관람석 게이트 도착.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금.'),
    'vh_hoan_huy': ul('<strong>티켓 취소:</strong> 24시간 전 취소 시 80% 환불; 공연 24시간 이내 취소, 지각, 불참은 환불 불가.',
                      '<strong>악천후:</strong> 쇼가 임시 연기될 수 있으며, 일정을 다시 잡을 수 없으면 관람일 변경 또는 100% 환불.'),
}

KISS_BRIDGE = {
    'the_tieu_de': '푸꾸옥 ' + KB,
    'thoi_gian': '07:00–17:30 · 20:15 이후',
    'the_loai': '바다 위 포토 스폿 다리',
    'the_goc': 'Sunset Town의 상징',
    'the_nhan': '키 1 m 미만 무료\nSymphony 쇼 티켓에 ' + KB + ' 티켓 포함',
    'the_tick': '다리 위 사진 찍기 좋은 시간 16:00–17:30',
    'tim': '키스 브리지 키스 브릿지 입장권 Kiss Bridge Phu Quoc Sunset Town 선셋 타운',
    'noi_bat': ('**두 갈래 다리가 닿을 듯 이어지지 않는 구조**: 50 cm 간격을 두고 있으며, 이탈리아 건축가 Marco Casamonti가 견우와 직녀 이야기를 모티브로 설계했습니다.\n'
                '**다리 위 사진 찍기 좋은 시간: 16:00–17:30.**\n'
                '**일몰은 Sunset Town 해변에서 감상**: 일반 티켓은 17:30에 다리에서 퇴장해야 합니다.\n'
                '**저녁에는 20:15부터 다시 개방**; 21:45부터 23:00까지는 다리 양쪽 끝에서 모두 입장할 수 있습니다.\n'
                '**Symphony of the Sea 쇼 티켓에 ' + KB + ' 티켓이 포함**되어 있어 따로 살 필요가 없습니다.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Sunset Town(선셋 타운), An Thoi, 푸꾸옥 남부',
    'tra_loi': ('<p>푸꾸옥 ' + KB + ' 입장권은 1인 100,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). '
                '07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있습니다. 일반 티켓은 17:30에 퇴장해야 하므로 다리 위 좋은 시간은 16:00–17:30이고, '
                '일몰은 Sunset Town 해변에서 보세요.</p>'),
    'thong_so': [
        {'icon': '🕖', 'nhan': '입장 시간', 'gia_tri': '07:00–17:30 · 20:15 이후'},
        {'icon': '📸', 'nhan': '다리 위 좋은 시간', 'gia_tri': '16:00–17:30'},
        {'icon': '📏', 'nhan': '어린이', 'gia_tri': '1 m 미만 무료'},
        {'icon': '🎁', 'nhan': '쇼 티켓 포함', 'gia_tri': 'Symphony of the Sea 티켓에 ' + KB + ' 티켓 포함'},
    ],
    'nhan_nl': '1인(키 1 m 이상)',
    'ghi_chu_gia': '성인과 키 1 m 이상 어린이 같은 가격; 1 m 미만 무료',
    'goi': [
        {'ten_goi': '07:00~17:30 이전 또는 20:15 이후 입장', 'goc': 'Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15',
         'tieu_de': '푸꾸옥 ' + KB + ' 입장권', 'nhan': '단일 가격 100,000동',
         'mo_ta': 'Sunset Town의 ' + KB + ' 입장권, 07:00부터 17:30 전까지 또는 20:15 이후 입장.',
         'bao_gom': ul('선택한 날짜의 ' + KB + ' 입장권'),
         'khong_bao_gom': ul('Sunset Town까지의 이동', '식사, 기타 개인 비용'),
         'cach_dung': ul('결제 후 이메일로 QR 코드 수령', '07:00부터 17:30 전까지, 또는 20:15부터 북쪽 게이트로 입장',
                         '일반 티켓은 17:30에 퇴장: 16:00쯤 다리에 올라가고, 일몰은 Sunset Town 해변에서 감상'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 Sun World – Sunset Town 요금표 기준이며 08/11/2026부터 적용됩니다.',
    'faq': [
        {'hoi': '푸꾸옥 키스 브리지 입장권은 얼마인가요?',
         'dap': KB + ' 입장권은 1인 100,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터).'},
        {'hoi': '푸꾸옥 키스 브리지는 몇 시에 여나요?',
         'dap': (KB + '는 07:00부터 17:30 전까지 입장할 수 있고, 17:30–20:15에는 입장을 중단했다가 20:15부터 북쪽 게이트로 다시 개방합니다. '
                 '21:45부터 23:00까지는 다리 양쪽 끝에서 모두 입장할 수 있습니다.')},
        {'hoi': '키스 브리지 위에서 일몰을 볼 수 있나요?',
         'dap': '일반 티켓으로는 볼 수 없습니다. 17:30에 다리에서 퇴장해야 하므로 16:00–17:30에 올라가 사진을 찍고, 일몰은 Sunset Town 해변에서 보세요.'},
        {'hoi': 'Symphony of the Sea 티켓이 있으면 키스 브리지 티켓을 따로 사야 하나요?',
         'dap': '아니요. Symphony of the Sea 쇼 티켓에 ' + KB + ' 티켓이 포함되어 있고, Kiss of the Sea 2매 콤보에도 ' + KB + ' 티켓이 증정됩니다.'},
        {'hoi': '푸꾸옥 키스 브리지는 어떻게 가나요?',
         'dap': ('즈엉동(Duong Dong)에서 오토바이로 Bao 도로(DT 975)를 따라 남쪽으로 약 22 km 가면 Sunset Town입니다. '
                 'Sun World 무료 버스가 Tran Hung Dao 거리(Duong Dong)와 Novotel 구역(Bao 도로)에서 출발하며, '
                 '즈엉동에서 택시나 Grab은 편도 약 300,000–500,000동입니다.')},
    ],
    'vh_gio': ul('<strong>관람 시간:</strong> 07:00부터 17:30 전까지; 17:30–20:15 입장 중단; 20:15부터 ' + KB + ' 북쪽 게이트로 재개방.',
                 '<strong>21:45부터 23:00까지</strong>는 다리 양쪽 끝에서 모두 입장 가능.',
                 '<strong>다리 위 좋은 시간:</strong> 16:00–17:30; 일반 티켓은 17:30에 퇴장, 일몰은 Sunset Town 해변에서 감상.'),
    'vh_tre_em': ul('<strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금.'),
}

SUNSET_SANATO = {
    'the_tieu_de': '선셋 사나토 비치 클럽(Sunset Sanato Beach Club)',
    'thoi_gian': '반나절',
    'the_loai': '일몰 감상 비치 클럽',
    'the_goc': '일몰 감상',
    'the_nhan': '수영장 무료\n키 130 cm 이하 어린이 무료',
    'the_tick': 'Bai Truong 바다의 일몰, 다양한 예술 조형물 포토 스폿',
    'tim': '선셋 사나토 비치 클럽 입장권 Sunset Sanato Beach Club Bai Truong 일몰 포토 스폿',
    'noi_bat': ('**Bai Truong 바다에서 일몰 감상**: 해가 서쪽 바다로 곧장 떨어집니다.\n'
                '**해변의 예술 조형물**: 바다 위를 걷는 거대한 코끼리 떼, 거인 얼굴에서 갈라져 나온 하늘의 문, 공중에 매달린 논(non la), 천사 조각상.\n'
                '**나무 위 목조 집**: 공중에 매달린 나무 캐빈 2개에 앉아 바닷바람을 즐길 수 있습니다.\n'
                '**수영장 무료**: 수영하려면 수영복을 챙기세요.\n'
                '**비치 바, 식음료, 음악 이벤트**는 운영 일정에 따라 진행되며, 식음료는 별도입니다.'),
    'diem_chu': 'Tripadvisor 리뷰 610개',
    'dia_diem': 'Bai Truong 북쪽, Duong Bao, 푸꾸옥',
    'tra_loi': ('<p>선셋 사나토 비치 클럽 입장권은 1인 100,000동이며, 키 130 cm 이하 어린이는 무료입니다. '
                '티켓에는 Bai Truong 북쪽 비치 클럽 입장, 해변 예술 조형물과 사진 촬영, 일몰 감상, 일정에 따른 이벤트 참여가 포함되며, 식음료와 이동은 별도입니다.</p>'),
    'thong_so': [
        {'icon': '🌅', 'nhan': '일몰 감상', 'gia_tri': 'Bai Truong 바다'},
        {'icon': '📏', 'nhan': '어린이', 'gia_tri': '키 130 cm 이하 무료'},
        {'icon': '🏊', 'nhan': '수영장', 'gia_tri': '무료'},
        {'icon': '🍹', 'nhan': '식음료', 'gia_tri': '별도'},
    ],
    'nhan_nl': '1인(키 130 cm 초과)',
    'ghi_chu_gia': '키 130 cm 이하 어린이는 무료 입장',
    'goi': [
        {'ten_goi': '선셋 사나토 입장권', 'goc': 'Vé Sunset Sanato',
         'tieu_de': '선셋 사나토 비치 클럽 입장권', 'nhan': '일몰 감상',
         'mo_ta': '선셋 사나토 비치 클럽 입장: 예술 조형물과 사진 촬영, 일몰 감상, 무료 수영장 이용.',
         'bao_gom': ul('선셋 사나토 비치 클럽 입장권', '해변 예술 조형물 관람 및 사진 촬영', 'Bai Truong에서 일몰 감상',
                       '운영 일정에 따른 이벤트, 엔터테인먼트 참여'),
         'khong_bao_gom': ul('이동', '식음료', '해양 스포츠', '기타 개인 비용'),
         'cach_dung': ul('선택한 날짜에 선셋 사나토 게이트에서 티켓 제시', '해양 스포츠(유료)를 하려면 일몰 전에 일찍 도착',
                         '수영복, 완전히 충전한 카메라, 보조 배터리 지참'),
         'van_hanh': ''},
    ],
    'goi_nguon': '가격은 Rooty Trip 상품 페이지 기준이며 05/12/2026에 확인했습니다.',
    'faq': [
        {'hoi': '선셋 사나토 입장권은 얼마인가요?',
         'dap': '선셋 사나토 비치 클럽 입장권은 1인 100,000동입니다(Rooty Trip 페이지 가격, 12/2026). 키 130 cm 이하 어린이는 무료입니다.'},
        {'hoi': '선셋 사나토 입장권에는 무엇이 포함되나요?',
         'dap': ('선셋 사나토 입장권에는 비치 클럽 입장, 해변 예술 조형물과 사진 촬영, Bai Truong 일몰 감상, 일정에 따른 이벤트 참여가 포함됩니다. '
                 '식음료, 이동, 해양 스포츠는 별도입니다.')},
        {'hoi': '선셋 사나토 비치 클럽은 어디에 있나요?',
         'dap': '선셋 사나토 비치 클럽은 푸꾸옥 섬 서쪽 해안, Duong Bao 지역의 Bai Truong 북쪽에 있으며, 해가 바다로 곧장 지는 곳입니다.'},
        {'hoi': '선셋 사나토에 갈 때 무엇을 챙겨야 하나요?',
         'dap': '선셋 사나토에는 무료 수영장이 있으니 수영복을 챙기세요. 완전히 충전한 카메라, 보조 배터리, 예술 조형물과 사진을 찍을 옷 몇 벌도 챙기면 좋습니다.'},
        {'hoi': '선셋 사나토 입장권은 환불이나 취소가 되나요?',
         'dap': '선셋 사나토 입장권은 구매 후 환불, 취소, 변경이 안 됩니다. 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.'},
    ],
    'vh_tre_em': ul('<strong>어린이:</strong> 키 130 cm 이하 무료 입장; 130 cm 초과는 성인과 같은 요금.'),
    'vh_hoan_huy': ul('<strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.'),
}

VE = {
    68722: KISS_OF_THE_SEA,
    58897: KISS_BRIDGE,
    58906: SUNSET_SANATO,
}
