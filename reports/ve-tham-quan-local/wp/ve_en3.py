"""Bản tiếng Anh cho 3 vé mới của trang vé — dịch từ bản tiếng Việt (vn_nguon2.json), 05/12/2026.

Cùng định dạng ve_en_mau.py / ve_en2.py. ID bản EN (WPML): Kiss of the Sea 68719; Cầu Hôn (Kiss Bridge) 58896; Sunset Sanato 24353.
«ten_goi» = tên gói theme EN (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá. Lịch bán theo thứ («thu») lấy từ gói VN qua «goc».
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


KISS_OF_THE_SEA = {
    'the_tieu_de': 'Kiss of the Sea show',
    'thoi_gian': 'Evening',
    'the_loai': 'Water, laser and fireworks show',
    'the_goc': 'Night show',
    'the_nhan': 'About 4 minutes of closing fireworks\nFree Kiss Bridge ticket with the 2-ticket combo',
    'the_tick': 'Shows 21:00–21:30 at Sunset Town, no show on Tuesdays',
    'tim': 'Kiss of the Sea Kiss The Stars water show fireworks Sunset Town ticket',
    'noi_bat': ('**Water music, lasers, fire and projections** against the night sea at Sunset Town.\n'
                '**Closing fireworks** of about 4 minutes, back since 21/06/2026.\n'
                '**A story of love and the sea** on an outdoor stage next to the Kiss Bridge.\n'
                '**Shows 21:00–21:30 every evening, no show on Tuesdays**; arrive before 20:30.\n'
                '**The 2-ticket combo includes a free Kiss Bridge ticket**.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Sunset Town, An Thoi, south of Phu Quoc island',
    'tra_loi': ('<p>The Kiss of the Sea ticket costs 800,000 VND per guest; children from 1 m pay the adult price, and children under 1 m go free. '
                'The show runs 21:00–21:30 every evening except Tuesday at Sunset Town (south of Phu Quoc), combining water music, lasers, fire and projections, '
                'and ends with about 4 minutes of fireworks. The 2-ticket combo costs 1,600,000 VND and includes a free Kiss Bridge ticket.</p>'),
    'thong_so': [
        {'icon': '⏰', 'nhan': 'Show time', 'gia_tri': '21:00–21:30, no show on Tuesdays'},
        {'icon': '🎆', 'nhan': 'Fireworks', 'gia_tri': 'About 4 minutes at the end of the show'},
        {'icon': '📏', 'nhan': 'Children', 'gia_tri': 'Under 1 m free'},
        {'icon': '🎫', 'nhan': 'QR ticket', 'gia_tri': 'Sent by email, scan at the gate'},
    ],
    'goi': [
        {'ten_goi': 'Kiss of the sea', 'goc': 'Kiss of the sea',
         'tieu_de': 'Kiss of the Sea ticket', 'nhan': 'Single ticket',
         'mo_ta': 'Ticket for the Kiss of the Sea show 21:00–21:30 at Sunset Town, sold per guest.',
         'bao_gom': ul('Kiss of the Sea show ticket on the chosen date', 'Staff at the show area guide you to the ticket gate and seating area'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the programme'),
         'cach_dung': ul('Get your QR code by email after payment', 'Arrive before 20:30 for ticket check and seating',
                         'No show on Tuesdays: choose another date'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of the Sea Combo Ticket (2 Tickets)', 'goc': 'Vé Combo Kiss Of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea combo (2 tickets)', 'nhan': '800,000 VND per guest, free Kiss Bridge ticket',
         'mo_ta': '1,600,000 VND for a combo of 2 Kiss of the Sea tickets, with a free Kiss Bridge entry ticket.',
         'bao_gom': ul('2 Kiss of the Sea show tickets', 'Kiss Bridge entry ticket',
                       'Staff at the show area guide you to the ticket gate and seating area'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the programme'),
         'cach_dung': ul('Get your QR code by email after payment', 'Arrive before 20:30 for ticket check and seating',
                         'The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Sun World – Sunset Town price list from 08/11/2026.',
    'faq': [
        {'hoi': 'How much is a Kiss of the Sea ticket?',
         'dap': ('The Kiss of the Sea ticket costs 800,000 VND per guest; children from 1 m pay the adult price, and children under 1 m go free '
                 '(Sun World price list from 08/11/2026). The 2-ticket combo costs 1,600,000 VND and includes a free Kiss Bridge entry ticket.')},
        {'hoi': 'What time is the Kiss of the Sea show?',
         'dap': ('Kiss of the Sea runs 21:00–21:30 every evening, with no show on Tuesdays. '
                 'Arrive before 20:30 for ticket check, seating and a good viewing spot.')},
        {'hoi': 'Does Kiss of the Sea have fireworks?',
         'dap': 'Yes. Since 21/06/2026, the Kiss of the Sea show ends with about 4 minutes of fireworks, until Sun World announces otherwise.'},
        {'hoi': 'Where do I watch the Kiss of the Sea show?',
         'dap': ('Kiss of the Sea takes place at Sunset Town, in the south of Phu Quoc. Tickets are checked at the grandstand gate on Kiss Square; '
                 'staff guide you to the right gate and seating area for your ticket type.')},
        {'hoi': 'Can I watch both Symphony of the Sea and Kiss of the Sea in one evening?',
         'dap': ('Yes. Symphony of the Sea runs 19:30–20:05 and Kiss of the Sea runs 21:00–21:30, both at Sunset Town. '
                 'Rooty Trip has a 2-Show Combo for both shows, booked on the Symphony of the Sea ticket page.')},
        {'hoi': 'Can I get a refund if I cancel a Kiss of the Sea ticket?',
         'dap': ('Cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded. '
                 'If the show is postponed because of bad weather, you can change the date or get a 100% refund.')},
    ],
    'vh_gio': ul(
        '<strong>Kiss of the Sea:</strong> 21:00–21:30, no show on Tuesdays.',
        '<strong>Fireworks:</strong> since 21/06/2026, the show ends with about 4 minutes of fireworks (until further notice).',
        '<strong>Ticket check:</strong> arrive before 20:30 at the grandstand gate, Kiss Square (Sunset Town).'),
    'vh_tre_em': ul('<strong>Children:</strong> under 1 m free; from 1 m charged as adults.'),
    'vh_hoan_huy': ul(
        '<strong>Cancellation:</strong> cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded.',
        '<strong>Bad weather:</strong> the show may be postponed; you can change the date or get a 100% refund if it cannot be rescheduled.'),
}

KISS_BRIDGE = {
    'the_tieu_de': 'Kiss Bridge Phu Quoc',
    'thoi_gian': '07:00–17:30 · after 20:15',
    'the_loai': 'Photo-spot bridge over the sea',
    'the_goc': 'Sunset Town icon',
    'the_nhan': 'Children under 1 m free\nSymphony show tickets include a Kiss Bridge ticket',
    'the_tick': 'Best time on the bridge 16:00–17:30',
    'tim': 'Kiss Bridge Phu Quoc ticket Sunset Town',
    'noi_bat': ('**Two bridge arms that almost touch but never join**, 50 cm apart, designed by Italian architect Marco Casamonti after the legend of the Cowherd and the Weaver Girl.\n'
                '**Best time for photos on the bridge: 16:00–17:30.**\n'
                '**Watch the sunset from Sunset Town beach**: regular ticket holders are asked to leave the bridge at 17:30.\n'
                '**Reopens in the evening from 20:15**; from 21:45 to 23:00 you can walk on from both ends.\n'
                '**Symphony of the Sea show tickets already include a Kiss Bridge ticket**, no need to buy one separately.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Sunset Town, An Thoi, south of Phu Quoc island',
    'tra_loi': ('<p>The Kiss Bridge Phu Quoc ticket costs 100,000 VND per guest, the same price for adults and children; children under 1 m go free '
                '(Sun World price list from 08/11/2026). The ticket gives entry from 07:00 to before 17:30, or after 20:15. Regular ticket holders are asked to leave at 17:30, '
                'so the best time on the bridge is 16:00–17:30, and the sunset is best watched from Sunset Town beach.</p>'),
    'thong_so': [
        {'icon': '🕖', 'nhan': 'Bridge entry', 'gia_tri': '07:00–17:30 · after 20:15'},
        {'icon': '📸', 'nhan': 'Best time on the bridge', 'gia_tri': '16:00–17:30'},
        {'icon': '📏', 'nhan': 'Children', 'gia_tri': 'Under 1 m free'},
        {'icon': '🎁', 'nhan': 'With show tickets', 'gia_tri': 'Symphony of the Sea tickets include the Kiss Bridge'},
    ],
    'nhan_nl': 'Per guest (from 1 m)',
    'ghi_chu_gia': 'One price for adults and children from 1 m; under 1 m free',
    'goi': [
        {'ten_goi': 'Entry from 07:00 until before 17:30, or after 20:15', 'goc': 'Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15',
         'tieu_de': 'Kiss Bridge Phu Quoc entry ticket', 'nhan': 'One price, 100,000 VND',
         'mo_ta': 'Entry to the Kiss Bridge at Sunset Town, from 07:00 to before 17:30, or after 20:15.',
         'bao_gom': ul('Kiss Bridge entry ticket on the chosen date'),
         'khong_bao_gom': ul('Transfer to Sunset Town', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Enter the bridge from 07:00 to before 17:30, or from 20:15 at the north gate',
                         'Regular ticket holders are asked to leave at 17:30: go up around 16:00 and watch the sunset from Sunset Town beach'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Sun World – Sunset Town price list from 08/11/2026.',
    'faq': [
        {'hoi': 'How much is a Kiss Bridge Phu Quoc ticket?',
         'dap': ('The Kiss Bridge entry ticket costs 100,000 VND per guest, the same price for adults and children; children under 1 m go free '
                 '(Sun World price list from 08/11/2026).')},
        {'hoi': 'What are the Kiss Bridge Phu Quoc opening hours?',
         'dap': ('The Kiss Bridge welcomes guests from 07:00 to before 17:30, closes 17:30–20:15 and reopens from 20:15 at the north gate. '
                 'From 21:45 to 23:00, you can walk on from both ends of the bridge.')},
        {'hoi': 'Can I watch the sunset from the Kiss Bridge?',
         'dap': ('Not with a regular ticket: guests are asked to leave the bridge at 17:30. '
                 'Go up around 16:00–17:30 for photos, then head to Sunset Town beach to watch the sunset.')},
        {'hoi': 'Do I need a separate Kiss Bridge ticket if I buy a Symphony of the Sea ticket?',
         'dap': 'No. The Symphony of the Sea show ticket already includes a Kiss Bridge ticket; the 2-ticket Kiss of the Sea combo also comes with a free Kiss Bridge ticket.'},
        {'hoi': 'How do I get to the Kiss Bridge Phu Quoc?',
         'dap': ('From Duong Dong, ride a motorbike south along Bao road (DT 975) for about 22 km to Sunset Town. '
                 'The free Sun World bus picks up on Tran Hung Dao street (Duong Dong) and at the Novotel area (Bao road); '
                 'a taxi or Grab from Duong Dong costs about 300,000–500,000 VND per trip.')},
    ],
    'vh_gio': ul(
        '<strong>Visiting hours:</strong> 07:00 to before 17:30; no entry 17:30–20:15; from 20:15 the bridge reopens at the north gate.',
        '<strong>From 21:45 to 23:00</strong> you can walk on from both ends of the bridge.',
        '<strong>Best time on the bridge:</strong> 16:00–17:30; regular ticket holders are asked to leave at 17:30, so watch the sunset from Sunset Town beach.'),
    'vh_tre_em': ul('<strong>Children:</strong> under 1 m free; from 1 m same price as adults.'),
}

SUNSET_SANATO = {
    'the_tieu_de': 'Sunset Sanato Beach Club',
    'thoi_gian': 'Half day',
    'the_loai': 'Sunset beach club',
    'the_goc': 'Sunset spot',
    'the_nhan': 'Free swimming pool\nChildren 130 cm and under go free',
    'the_tick': 'Sunset over Bai Truong beach, many art sculptures for photos',
    'tim': 'Sunset Sanato Beach Club ticket Bai Truong sunset photo spot',
    'noi_bat': ('**Watch the sunset over Bai Truong beach**, where the sun sets straight into the sea to the west.\n'
                '**Art sculptures on the beach**: a herd of giant elephants walking into the sea, a heaven gate split from a giant face, floating conical hats, angel statues.\n'
                '**Tree house** with 2 hanging wooden pods to sit in the sea breeze.\n'
                '**Free swimming pool**: bring swimwear if you want to swim.\n'
                '**Beach bar, food and music events** according to the event schedule; food and drinks are paid separately.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'North of Bai Truong beach, Bao road, Phu Quoc',
    'tra_loi': ('<p>The Sunset Sanato Beach Club ticket costs 100,000 VND per guest; children 130 cm tall and under enter free. '
                'The ticket covers entry to the beach club in the north of Bai Truong beach, photos with the art sculptures on the beach, the sunset, '
                'and events according to the schedule; food, drinks and transport are paid separately.</p>'),
    'thong_so': [
        {'icon': '🌅', 'nhan': 'Sunset view', 'gia_tri': 'Bai Truong beach'},
        {'icon': '📏', 'nhan': 'Children', 'gia_tri': '130 cm and under free'},
        {'icon': '🏊', 'nhan': 'Swimming pool', 'gia_tri': 'Free'},
        {'icon': '🍹', 'nhan': 'Food and drinks', 'gia_tri': 'Paid separately'},
    ],
    'nhan_nl': 'Per guest (over 130 cm)',
    'ghi_chu_gia': 'Children 130 cm and under enter free',
    'goi': [
        {'ten_goi': 'Sunset Sanato Ticket', 'goc': 'Vé Sunset Sanato',
         'tieu_de': 'Sunset Sanato Beach Club entry ticket', 'nhan': 'Sunset view',
         'mo_ta': 'Entry to Sunset Sanato Beach Club: photos with the art sculptures, sunset views and the free swimming pool.',
         'bao_gom': ul('Sunset Sanato Beach Club entry ticket', 'Visiting and taking photos with the art installations on the beach',
                       'Watching the sunset over Bai Truong beach', 'Events and entertainment according to the schedule'),
         'khong_bao_gom': ul('Transport', 'Food and drinks', 'Water sports', 'Other personal expenses'),
         'cach_dung': ul('Show your ticket at the Sunset Sanato gate on the chosen date',
                         'For water sports (paid separately), arrive early, before sunset',
                         'Bring swimwear, a fully charged camera and a power bank'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Rooty Trip product page, checked on 05/12/2026.',
    'faq': [
        {'hoi': 'How much is a Sunset Sanato ticket?',
         'dap': ('The Sunset Sanato Beach Club entry ticket costs 100,000 VND per guest (price on the Rooty Trip page, 12/2026). '
                 'Children 130 cm tall and under enter free.')},
        {'hoi': 'What does the Sunset Sanato ticket include?',
         'dap': ('The Sunset Sanato ticket includes entry to the beach club, photos with the art sculptures on the beach, the sunset over Bai Truong beach '
                 'and events according to the schedule. Food, drinks, transport and water sports are paid separately.')},
        {'hoi': 'Where is Sunset Sanato Beach Club?',
         'dap': ('Sunset Sanato Beach Club is in the north of Bai Truong beach, in the Bao road area on the west coast of Phu Quoc island, '
                 'where the sun sets straight into the sea.')},
        {'hoi': 'What should I bring to Sunset Sanato?',
         'dap': ('Sunset Sanato has a free swimming pool, so bring swimwear; also bring a fully charged camera, a power bank and a few outfits '
                 'for photos with the art sculptures on the beach.')},
        {'hoi': 'Can I cancel or get a refund on a Sunset Sanato ticket?',
         'dap': ('Sunset Sanato tickets cannot be refunded, cancelled or changed after purchase. '
                 'If the operator cancels for force majeure, you can choose another date or ask for a refund.')},
    ],
    'vh_tre_em': ul('<strong>Children:</strong> 130 cm tall and under enter free; taller than 130 cm charged as adults.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; '
                      'if the operator cancels for force majeure, you can choose another date or ask for a refund.'),
}

VE = {
    68719: KISS_OF_THE_SEA,
    58896: KISS_BRIDGE,
    24353: SUNSET_SANATO,
}
