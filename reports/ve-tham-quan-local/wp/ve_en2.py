"""Bản tiếng Anh cho 5 vé còn lại của trang vé mới — dịch từ bản tiếng Việt (vn_nguon.json), 05/12/2026.

Cùng định dạng ve_en_mau.py (Hòn Thơm 30620 + danh mục 24136 đã làm ở đó, không lặp lại ở đây).
ID bản EN (WPML): VinWonders 24348; Safari 24349; Symphony 64150; Grand World 58846; Seawalker 30479.
Gói EN: «ten_goi» = tên gói ở «Loại gói dịch vụ» của sản phẩm EN (chép y hệt theme);
«goc» = tên gói bản tiếng Việt để lấy giá. Lịch bán theo thứ («thu») lấy từ gói tiếng Việt qua «goc».
Dòng nguồn có [CẦN KIỂM CHỨNG] đã bỏ hẳn.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


VINWONDERS = {
    'the_tieu_de': 'VinWonders Phu Quoc',
    'thoi_gian': 'Full day',
    'the_loai': 'Theme park',
    'the_goc': 'Family favourite',
    'the_nhan': 'Free Teddy Bear Museum ticket\nVinWonders + Safari 1-day combo available',
    'the_tick': 'Open 09:00–21:00, last entry 19:00',
    'tim': 'VinWonders Phu Quoc theme park ticket',
    'noi_bat': ('**Over 100 rides and games**, from gentle to thrilling, across 6 zones.\n'
                '**Sea Kingdom Palace**: a turtle-shaped aquarium with a mermaid show at 11:00 and 14:00.\n'
                '**Water park** with many tube slides, included in the ticket.\n'
                '**Once live show** at 19:00–19:20 every evening.\n'
                '**Free Teddy Bear Museum ticket** at Grand World with a single VinWonders ticket.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Bai Dai, Ganh Dau, north of Phu Quoc island',
    'tra_loi': ('<p>The VinWonders Phu Quoc ticket costs 1,050,000 VND for adults and 800,000 VND for children 1 m to under 1.4 m tall '
                'and seniors aged 60 and over; children under 1 m go free. The ticket covers entry to the ride zones, the water park and the Once show, '
                'plus a free Teddy Bear Museum ticket at Grand World. VinWonders is open 09:00–21:00, with last entry at 19:00.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': 'Opening hours', 'gia_tri': '09:00–21:00, last entry 19:00'},
        {'icon': '🎫', 'nhan': 'QR ticket', 'gia_tri': 'Sent by email, scan at the gate'},
        {'icon': '📏', 'nhan': 'Children, seniors', 'gia_tri': 'Under 1 m free · 60 and over senior ticket'},
        {'icon': '🎭', 'nhan': 'Once show', 'gia_tri': '19:00–19:20 every evening'},
    ],
    'nhan_ct': 'Senior (60 and over)',
    'goi': [
        {'ten_goi': 'VinWonders Phu Quoc ticket', 'goc': 'Vé VinWonders Phú Quốc',
         'tieu_de': 'VinWonders Phu Quoc 1-day ticket', 'nhan': 'Free Teddy Bear Museum ticket',
         'mo_ta': 'Entry to VinWonders: the ride zones, water park, aquarium and the Once show.',
         'bao_gom': ul('Entry to VinWonders Phu Quoc on the chosen date', 'Rides in the zones and the water park',
                       'The Once live show (19:00–19:20)', '1 free Teddy Bear Museum ticket at Grand World'),
         'khong_bao_gom': ul('Transfer to VinWonders', 'Food and drinks',
                             'Electric buggy inside the park (80,000–100,000 VND per guest), stroller and umbrella rental, other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Scan it at the VinWonders gate on the chosen date, before 19:00',
                         'Seniors bring an ID card or passport'),
         'van_hanh': ''},
        {'ten_goi': 'Combo VinWonders + Safari 1 day', 'goc': 'Combo VinWonders + Safari 1 ngày',
         'tieu_de': 'VinWonders + Vinpearl Safari 1-day combo', 'nhan': 'Two parks in 1 day',
         'mo_ta': 'Vinpearl Safari in the morning and VinWonders in the afternoon, used on the same day.',
         'bao_gom': ul('Entry to Vinpearl Safari', 'Entry to VinWonders on the same day, including the water park and the Once show'),
         'khong_bao_gom': ul('Transfer to the two parks', 'Food and drinks', 'Electric buggy inside the parks, animal feeding, photos with animals'),
         'cach_dung': ul('Get your QR code by email after payment', 'Use both parks on the chosen date only',
                         'Visit Safari in the morning (open 09:00–16:00), then VinWonders in the afternoon'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the VinWonders – Safari price list from 01/10/2026.',
    'faq': [
        {'hoi': 'How much is a VinWonders Phu Quoc ticket?',
         'dap': ('The VinWonders Phu Quoc ticket costs 1,050,000 VND for adults and 800,000 VND for children 1 m to under 1.4 m tall and seniors aged 60 and over, '
                 'from 01/10/2026; children under 1 m go free. The VinWonders + Safari 1-day combo costs 1,500,000 VND for adults and 1,100,000 VND for children and seniors.')},
        {'hoi': 'What time does VinWonders Phu Quoc open?',
         'dap': ('VinWonders Phu Quoc is open 09:00–21:00 every day and stops admitting guests after 19:00. '
                 'The Once show runs 19:00–19:20, so enter before 19:00 if you want to see it.')},
        {'hoi': 'Does the VinWonders ticket include the water park?',
         'dap': ('Yes. The VinWonders ticket includes the rides in the zones, the water park and the Once show; '
                 'food, drinks, the electric buggy and rentals are paid separately.')},
        {'hoi': 'Can I visit VinWonders and Safari in 1 day?',
         'dap': ('Yes, if you visit Vinpearl Safari in the morning (open 09:00–16:00) and VinWonders in the afternoon. '
                 'The 1-day combo covers both parks on the chosen date only.')},
    ],
    'vh_gio': ul(
        '<strong>VinWonders opening hours:</strong> 09:00–21:00, no entry after 19:00.',
        '<strong>Once show:</strong> 19:00–19:20 at the Mystic Castle; mermaid show at Sea Kingdom Palace at 11:00 and 14:00.',
        '<strong>Safari opening hours:</strong> 09:00–16:00.'),
    'vh_tre_em': ul(
        '<strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.',
        '<strong>Seniors:</strong> 60 and over, bring an ID card or passport to show at the gate.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; '
                      'if the operator cancels for force majeure, you can choose another date or ask for a refund.'),
}

SAFARI = {
    'the_tieu_de': 'Vinpearl Safari Phu Quoc',
    'thoi_gian': 'Half day',
    'the_loai': 'Open-range safari park',
    'the_goc': 'Family favourite',
    'the_nhan': 'Free Teddy Bear Museum ticket',
    'the_tick': 'Over 150 animal species, bus ride through the open zone',
    'tim': 'Vinpearl Safari Phu Quoc zoo ticket',
    'noi_bat': ('**People in the vehicle, animals roaming free**: ride a special vehicle through the open-range zone.\n'
                '**Animal show and Zulu dance** at 09:20, 11:20 and 15:30.\n'
                '**Feed giraffes and elephants** on site (30,000 VND per portion).\n'
                '**Kid Zoo** lets children try being animal keepers.\n'
                '**Free Teddy Bear Museum ticket** at Grand World with a single Safari ticket.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Ganh Dau, north of Phu Quoc island',
    'tra_loi': ('<p>The Vinpearl Safari Phu Quoc ticket costs 950,000 VND for adults and 710,000 VND for children 1 m to under 1.4 m tall and seniors; '
                'children under 1 m go free. The ticket covers entry to the attractions in the park and comes with a free Teddy Bear Museum ticket at Grand World. '
                'Vinpearl Safari is open 09:00–16:00; go in the morning when it is cooler.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': 'Opening hours', 'gia_tri': '09:00–16:00'},
        {'icon': '🎫', 'nhan': 'QR ticket', 'gia_tri': 'Sent by email, scan at the gate'},
        {'icon': '📏', 'nhan': 'Children, seniors', 'gia_tri': 'Under 1 m free · 60 and over senior ticket'},
        {'icon': '🦒', 'nhan': 'Animal show', 'gia_tri': '09:20 · 11:20 · 15:30'},
    ],
    'nhan_ct': 'Senior (60 and over)',
    'goi': [
        {'ten_goi': 'Safari Ticket', 'goc': 'Vé Safari',
         'tieu_de': 'Vinpearl Safari Phu Quoc ticket', 'nhan': 'Free Teddy Bear Museum ticket',
         'mo_ta': 'Entry to the Vinpearl Safari attractions, including the open-range zone.',
         'bao_gom': ul('Entry to the Vinpearl Safari attractions', '1 free Teddy Bear Museum ticket at Grand World'),
         'khong_bao_gom': ul('Transfer to Safari', 'Feeding elephants or giraffes (30,000 VND per portion)',
                             'Photos with animals (50,000 VND per photo), electric buggy (100,000 VND per guest)',
                             'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Scan it at the Safari gate between 09:00 and 16:00'),
         'van_hanh': ''},
        {'ten_goi': 'Safari + VinWonders 1-Day Combo Ticket', 'goc': 'Combo Safari + VinWonders 1 ngày',
         'tieu_de': 'Vinpearl Safari + VinWonders 1-day combo', 'nhan': 'Two parks in 1 day',
         'mo_ta': 'Safari in the morning, VinWonders in the afternoon, on the same day.',
         'bao_gom': ul('Entry to Vinpearl Safari', 'Entry to VinWonders on the same day, including the water park and the Once show'),
         'khong_bao_gom': ul('Transfer to the two parks', 'Food, drinks, electric buggy inside the parks, animal feeding'),
         'cach_dung': ul('Get your QR code by email after payment', 'Use both parks on the chosen date only',
                         'Enter Safari before 16:00; VinWonders admits guests until 19:00'),
         'van_hanh': ''},
        {'ten_goi': 'Phu Quoc Safari Ticket + Zoo Tram Ride + Priority Entrance', 'goc': 'Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari',
         'tieu_de': 'Safari ticket + Zoo Tram + priority entrance', 'nhan': 'Less walking',
         'mo_ta': 'Safari ticket with the Zoo Tram inside the park and priority entrance, plus a free Teddy Bear Museum ticket.',
         'bao_gom': ul('Entry to the Vinpearl Safari attractions', 'Zoo Tram inside the park', 'Priority entrance at the Safari gate',
                       '1 free Teddy Bear Museum ticket at Grand World'),
         'khong_bao_gom': ul('Transfer to Safari', 'Animal feeding, photos with animals', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Scan it at the priority entrance of the Safari gate'),
         'van_hanh': ''},
        {'ten_goi': 'Phu Quoc Night Safari Ticket', 'goc': 'Vé Night Safari Phú Quốc',
         'tieu_de': 'Phu Quoc Night Safari ticket', 'nhan': 'Evening',
         'mo_ta': 'Visit Vinpearl Safari in the evening.',
         'bao_gom': ul('Night Safari Phu Quoc ticket on the chosen date'),
         'khong_bao_gom': ul('Transfer to Safari', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the VinWonders – Safari price list from 01/10/2026.',
    'faq': [
        {'hoi': 'How much is a Vinpearl Safari Phu Quoc ticket?',
         'dap': ('The Vinpearl Safari ticket costs 950,000 VND for adults and 710,000 VND for children 1 m to under 1.4 m tall and seniors, from 01/10/2026; '
                 'children under 1 m go free. The ticket with the Zoo Tram and priority entrance costs 1,200,000 VND for adults.')},
        {'hoi': 'What time does Vinpearl Safari open?',
         'dap': 'Vinpearl Safari is open 09:00–16:00 every day. The animal show and Zulu dance take place at 09:20, 11:20 and 15:30.'},
        {'hoi': 'Is it better to visit Vinpearl Safari in the morning or the afternoon?',
         'dap': 'Go in the morning when it is cooler. Around noon it gets hot and many animals rest, so they are harder to see.'},
        {'hoi': 'Can I bring food into Vinpearl Safari?',
         'dap': 'Vinpearl Safari does not allow outside food. Families with small babies can bring a little food for the baby.'},
    ],
    'vh_gio': ul(
        '<strong>Safari opening hours:</strong> 09:00–16:00.',
        '<strong>Animal show and Zulu dance:</strong> 09:20, 11:20 and 15:30 at the main gate area.',
        '<strong>VinWonders opening hours:</strong> 09:00–21:00, no entry after 19:00.'),
    'vh_tre_em': ul(
        '<strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.',
        '<strong>Seniors:</strong> 60 and over, bring an ID card or passport to show at the gate.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; '
                      'if the operator cancels for force majeure, you can choose another date or ask for a refund.'),
}

SYMPHONY = {
    'the_tieu_de': 'Symphony of the Sea show',
    'thoi_gian': 'Evening',
    'the_loai': 'Fireworks show on the sea',
    'the_goc': 'Night show',
    'the_nhan': 'Free Kiss Bridge ticket\nFree drink and popcorn',
    'the_tick': 'Main show 19:30–20:05 at Sunset Town',
    'tim': 'Symphony of the Sea fireworks show Sunset Town ticket',
    'noi_bat': ('**A 3,000 m² stage**, 200 m long, on the sea at Sunset Town.\n'
                '**14 jet skis and 8 flyboards** perform with fireworks, music and lights.\n'
                '**Main show 19:30–20:05**, high-altitude fireworks 21:30–21:35.\n'
                '**Grandstand tickets include a free Kiss Bridge ticket**, 1 drink and popcorn.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Sunset Town, An Thoi, south of Phu Quoc island',
    'tra_loi': ('<p>The Symphony of the Sea grandstand ticket costs 700,000 VND, the same price for adults and children; children under 1 m go free. '
                'The main show runs 19:30–20:05 on the sea at Sunset Town (An Thoi). The grandstand ticket comes with a free Kiss Bridge ticket, 1 drink and popcorn; '
                'there are also packages with a dinner buffet or with Kiss of the Sea.</p>'),
    'thong_so': [
        {'icon': '🎆', 'nhan': 'Main show', 'gia_tri': '19:30–20:05 every evening'},
        {'icon': '🏟️', 'nhan': 'Grandstand opens', 'gia_tri': 'From 18:00, arrive 30 minutes early'},
        {'icon': '📏', 'nhan': 'Children', 'gia_tri': 'Under 1 m free'},
        {'icon': '🎁', 'nhan': 'Grandstand ticket gifts', 'gia_tri': 'Kiss Bridge ticket + drink + popcorn'},
    ],
    'goi': [
        {'ten_goi': 'Symphony of the Sea Show Ticket', 'goc': 'Symphony of the Sea',
         'tieu_de': 'Symphony of the Sea ticket – grandstand seat', 'nhan': 'Free Kiss Bridge ticket',
         'mo_ta': 'Grandstand seat, free Kiss Bridge ticket, 1 drink and popcorn.',
         'bao_gom': ul('Symphony of the Sea show ticket in the grandstand', 'Kiss Bridge entry ticket', '1 drink and popcorn'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'The grandstand opens at 18:00; arrive 30 minutes early',
                         'The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of The Sea 2-Ticket Combo', 'goc': 'Combo Kiss of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea combo (2 tickets)', 'nhan': '800,000 VND per guest, sold in pairs',
         'mo_ta': 'Combo price 1,600,000 VND for 2 guests, with a free Kiss Bridge ticket.',
         'bao_gom': ul('2 Kiss of the Sea show tickets', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'The combo is sold in pairs: book an even number of guests (2, 4, 6…)',
                         'The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15'),
         'van_hanh': ''},
        {'ten_goi': '2-Show Combo', 'goc': 'Combo 2 Show',
         'tieu_de': '2-show combo: Symphony of the Sea + Kiss of the Sea', 'nhan': '2 shows in 1 evening',
         'mo_ta': 'Watch Symphony of the Sea at 19:30 and Kiss of the Sea at 21:00, with a free Kiss Bridge ticket.',
         'bao_gom': ul('Symphony of the Sea ticket', 'Kiss of the Sea ticket', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15'),
         'van_hanh': ''},
        {'ten_goi': 'Chill Show', 'goc': 'Chill Show Bãi Biển',
         'tieu_de': 'Chill Show – watch from Sunset Bay beach', 'nhan': 'With food',
         'mo_ta': 'Watch Symphony of the Sea from the beach with food and drinks (F&B).',
         'bao_gom': ul('A spot to watch Symphony of the Sea on Sunset Bay beach', 'Food and drinks (F&amp;B) as per the package', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'The beach area opens at 18:00'),
         'van_hanh': ''},
        {'ten_goi': 'Dinner Show – Sunday to Thursday', 'goc': 'Dinner Show – CN đến T5',
         'tieu_de': 'Dinner Show (Sunday – Thursday)', 'nhan': 'Dinner buffet',
         'mo_ta': 'Symphony of the Sea + dinner buffet + free-flow drinks at Sun Bavaria.',
         'bao_gom': ul('Watch Symphony of the Sea from Sun Bavaria restaurant', 'Dinner buffet and free-flow drinks', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Surcharge for a VIP seafront table: 800,000 VND for 4 seats, 1,600,000 VND for 8 seats, 3,200,000 VND for 16 seats',
                             'Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'Valid Sunday to Thursday only', 'Buffet served 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Dinner Show – Friday & Saturday', 'goc': 'Dinner Show – T6 & T7',
         'tieu_de': 'Dinner Show (Friday, Saturday)', 'nhan': 'Weekend dinner buffet',
         'mo_ta': 'Symphony of the Sea + dinner buffet + free-flow drinks at Sun Bavaria.',
         'bao_gom': ul('Watch Symphony of the Sea from Sun Bavaria restaurant', 'Dinner buffet and free-flow drinks', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Surcharge for a VIP seafront table: 800,000 VND for 4 seats, 1,600,000 VND for 8 seats, 3,200,000 VND for 16 seats',
                             'Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'Valid Friday and Saturday only', 'Buffet served 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Night Paradise', 'goc': 'Night Paradise',
         'tieu_de': 'Night Paradise: Kiss of the Sea + dinner buffet + Symphony of the Sea', 'nhan': 'The whole evening',
         'mo_ta': 'Dinner buffet, free-flow drinks, and both Symphony of the Sea and Kiss of the Sea.',
         'bao_gom': ul('Watch Symphony of the Sea', 'Kiss of the Sea ticket', 'Dinner buffet and free-flow drinks', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment', 'Buffet served 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Sun Paradise 2-Day Package', 'goc': 'Sun Paradise 2 ngày',
         'tieu_de': 'Sun Paradise 2-day package', 'nhan': '2-day package',
         'mo_ta': 'Hon Thom round-trip cable car + Mango buffet + Kiss of the Sea + Symphony of the Sea + dinner buffet.',
         'bao_gom': ul('Hon Thom round-trip cable car ticket and Mango lunch buffet', 'Kiss of the Sea ticket',
                       'Symphony of the Sea with dinner buffet and free-flow drinks', 'Kiss Bridge entry ticket'),
         'khong_bao_gom': ul('Transfers', 'Food, drinks and personal expenses outside the package'),
         'cach_dung': ul('Get your QR code by email after payment'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Sun World – Sunset Town and Bavaria restaurant price list from 08/11/2026.',
    'faq': [
        {'hoi': 'How much is a Symphony of the Sea ticket?',
         'dap': ('The Symphony of the Sea grandstand ticket costs 700,000 VND, the same price for adults and children; children under 1 m go free '
                 '(Sun World price list from 08/11/2026). The Chill Show on the beach costs 800,000 VND, and the Dinner Show costs 1,200,000 VND '
                 '(Sunday – Thursday) and 1,300,000 VND (Friday, Saturday).')},
        {'hoi': 'What time is the Symphony of the Sea show?',
         'dap': ('The main Symphony of the Sea show runs 19:30–20:05 on the sea at Sunset Town, with high-altitude fireworks at 21:30–21:35. '
                 'The grandstand opens at 18:00.')},
        {'hoi': 'Does the Symphony of the Sea ticket include a Kiss Bridge ticket?',
         'dap': ('Yes. The grandstand ticket comes with a free Kiss Bridge ticket, 1 drink and popcorn. The Kiss Bridge ticket is valid from 07:00 to before 17:30, '
                 'or after 20:15, so you can walk on the bridge after the show.')},
        {'hoi': 'Can I get a refund if I cancel a Symphony of the Sea ticket?',
         'dap': ('Cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded. '
                 'If the show is postponed because of weather, you can change the date or get a 100% refund.')},
    ],
    'vh_gio': ul(
        '<strong>Main show:</strong> 19:30–20:05; high-altitude fireworks 21:30–21:35.',
        '<strong>The grandstand and beach</strong> open from 18:00; Sun Bavaria restaurant 17:00–23:00, buffet 18:00–21:00.',
        '<strong>Kiss of the Sea:</strong> 21:00–21:30, no show on Tuesdays.'),
    'vh_tre_em': ul('<strong>Children:</strong> under 1 m free; from 1 m charged as adults (only Sun Paradise has a child price for 1 m – under 1.4 m).'),
    'vh_hoan_huy': ul(
        '<strong>Cancellation:</strong> cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded.',
        '<strong>Bad weather:</strong> the show may be postponed; you can change the date or get a 100% refund if it cannot be rescheduled.'),
}

GRAND_WORLD = {
    'the_tieu_de': 'Grand World Phu Quoc',
    'thoi_gian': 'Half day',
    'the_loai': 'Night town & live show',
    'the_goc': 'Night show',
    'the_nhan': 'Venice river gondola\nTeddy Bear Museum',
    'the_tick': 'Big evening show 20:15–21:00',
    'tim': 'Grand World Phu Quoc Essence of Vietnam Teddy Bear Museum Venice ticket',
    'noi_bat': ('**Essence of Vietnam show**: the big evening show at 20:15–21:00.\n'
                '**Gondola ride on the Venice canal** 09:00–12:30 and 14:00–22:00.\n'
                '**Teddy Bear Museum** open 08:00–22:00.\n'
                '**Grounds open 06:00–23:59**, with many street shows from 15:30.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Bai Dai, Ganh Dau, north of Phu Quoc island',
    'tra_loi': ('<p>The Essence of Vietnam show ticket at Grand World Phu Quoc costs 300,000 VND for adults and 230,000 VND for children 1 m to under 1.4 m tall and seniors; '
                'a Teddy Bear Museum or gondola ride ticket costs 200,000 VND, and combos of 2–3 services cost 300,000–500,000 VND. '
                'The Grand World grounds are open 06:00–23:59, and the big Essence of Vietnam show runs 20:15–21:00.</p>'),
    'thong_so': [
        {'icon': '🕕', 'nhan': 'Grounds', 'gia_tri': '06:00–23:59 daily'},
        {'icon': '🎭', 'nhan': 'Essence of Vietnam', 'gia_tri': 'Big show 20:15–21:00'},
        {'icon': '🛶', 'nhan': 'Gondola ride', 'gia_tri': '09:00–12:30 · 14:00–22:00'},
        {'icon': '🧸', 'nhan': 'Teddy Bear Museum', 'gia_tri': '08:00–22:00'},
    ],
    'goi': [
        {'ten_goi': 'The Quintessence of Vietnam Show Ticket', 'goc': 'Vé show Tinh Hoa Việt Nam',
         'tieu_de': 'Essence of Vietnam show ticket', 'nhan': 'Evening show',
         'mo_ta': 'Big live show 20:15–21:00 at Grand World.',
         'bao_gom': ul('Essence of Vietnam show (big show 20:15–21:00)'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Arrive before the 20:15 show time'),
         'van_hanh': ''},
        {'ten_goi': 'Teddy Bear Museum Ticket', 'goc': 'Vé bảo tàng Gấu Teddy',
         'tieu_de': 'Teddy Bear Museum ticket', 'nhan': '',
         'mo_ta': 'Visit the Teddy Bear Museum, open 08:00–22:00.',
         'bao_gom': ul('Teddy Bear Museum'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Enter the museum between 08:00 and 22:00'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River Boat Ride', 'goc': 'Vé đi thuyền Gondola',
         'tieu_de': 'Gondola ride on the Venice canal', 'nhan': '',
         'mo_ta': 'Ride a gondola on the Venice canal.',
         'bao_gom': ul('Gondola ride on the Venice canal'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Board the boat between 09:00–12:30 or 14:00–22:00'),
         'van_hanh': ''},
        {'ten_goi': 'The Quintessence of Vietnam + Teddy Bear Museum Combo', 'goc': 'Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': 'Essence of Vietnam + Teddy Bear Museum combo', 'nhan': '2-service combo',
         'mo_ta': 'Watch the big Essence of Vietnam show and visit the Teddy Bear Museum.',
         'bao_gom': ul('Essence of Vietnam show (big show 20:15–21:00)', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Use both services on the chosen date'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River Boat Ride + Teddy Bear Museum Combo', 'goc': 'Chèo thuyền Venice + Bảo Tàng Gấu',
         'tieu_de': 'Venice gondola ride + Teddy Bear Museum combo', 'nhan': '2-service combo',
         'mo_ta': 'Ride a gondola on the Venice canal and visit the Teddy Bear Museum.',
         'bao_gom': ul('Gondola ride on the Venice canal', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Use both services on the chosen date'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River Boat Ride + The Quintessence of Vietnam Combo', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam',
         'tieu_de': 'Venice gondola ride + Essence of Vietnam combo', 'nhan': '2-service combo',
         'mo_ta': 'Take an afternoon gondola ride, then watch the big Essence of Vietnam show.',
         'bao_gom': ul('Gondola ride on the Venice canal', 'Essence of Vietnam show (big show 20:15–21:00)'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Gondola ride 14:00–22:00, show at 20:15'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River Boat Ride + The Quintessence of Vietnam + Teddy Bear Museum Combo', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': '3-service combo: Venice gondola + Essence of Vietnam + Teddy Bear Museum', 'nhan': 'All of Grand World',
         'mo_ta': 'Ride a gondola, visit the Teddy Bear Museum and watch the big Essence of Vietnam show.',
         'bao_gom': ul('Gondola ride on the Venice canal', 'Teddy Bear Museum', 'Essence of Vietnam show (big show 20:15–21:00)'),
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Use all three services on the chosen date'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World Daily Tour – Phu Quoc Tron Vi', 'goc': 'Daily Tour Grand World – Phú Quốc Trọn Vị',
         'tieu_de': 'Grand World daily tour – Phu Quoc Tron Vi', 'nhan': 'Day tour',
         'mo_ta': 'Grand World day tour package “Phu Quoc Tron Vi”.',
         'bao_gom': '',
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World Daily Tour – Phu Quoc Het Y', 'goc': 'Daily Tour Grand World – Phú Quốc Hết Ý',
         'tieu_de': 'Grand World daily tour – Phu Quoc Het Y', 'nhan': 'Day tour',
         'mo_ta': 'Grand World day tour package “Phu Quoc Het Y”.',
         'bao_gom': '',
         'khong_bao_gom': ul('Transfer to Grand World', 'Electric buggy inside the grounds (100,000 VND per guest)', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Grand World Phu Quoc price list from 01/10/2026.',
    'faq': [
        {'hoi': 'How much are Grand World Phu Quoc tickets?',
         'dap': ('At Grand World, each service has its own ticket: the Essence of Vietnam show costs 300,000 VND, the Teddy Bear Museum and the gondola ride '
                 'cost 200,000 VND each (adult prices, from 01/10/2026). The 3-service combo costs 500,000 VND for adults.')},
        {'hoi': 'What time is the Essence of Vietnam show?',
         'dap': ('The big Essence of Vietnam show runs in the evening, 20:15–21:00; in the morning there is a mini show 08:00–12:00. '
                 'The schedule may change with the weather.')},
        {'hoi': 'What time are the gondola rides at Grand World?',
         'dap': ('Gondolas on the Venice canal run 09:00–12:30 and 14:00–22:00. '
                 'Taking an afternoon ride and staying for the Essence of Vietnam show at 20:15 works well.')},
        {'hoi': 'Can I cancel or get a refund on Grand World tickets?',
         'dap': 'Tickets cannot be refunded, cancelled or changed after purchase. In case of force majeure, you can change the date or ask for a refund.'},
    ],
    'vh_gio': ul(
        '<strong>Grand World grounds:</strong> 06:00–23:59 daily.',
        '<strong>Essence of Vietnam show:</strong> big show 20:15–21:00, morning mini show 08:00–12:00.',
        '<strong>Venice canal gondolas:</strong> 09:00–12:30 and 14:00–22:00.',
        '<strong>Teddy Bear Museum:</strong> 08:00–22:00.'),
    'vh_tre_em': ul('<strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; children under 14 must be accompanied by an adult.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations, date changes:</strong> tickets cannot be refunded, cancelled or changed after purchase; '
                      'in case of force majeure, you can change the date or ask for a refund.'),
}

SEAWALKER = {
    'the_tieu_de': 'Seawalker underwater walk',
    'thoi_gian': 'Half day',
    'the_loai': 'Underwater sea walk',
    'the_goc': 'Sea experience',
    'the_nhan': 'No swimming needed\nAges 4 to 65',
    'the_tick': '10–20 minutes on the seabed, depending on package',
    'tim': 'Seawalker underwater walk coral ticket',
    'noi_bat': ('**No swimming needed**: wear a special helmet, breathe normally, and your hair stays dry.\n'
                '**Walk on the seabed for 10–20 minutes** depending on the package, see the coral and feed the fish.\n'
                '**A diver goes with you** under water.\n'
                '**Standard and VIP packages** include underwater photos and video.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Coral park, combined with a Phu Quoc island speedboat tour',
    'tra_loi': ('<p>The Seawalker underwater walk ticket costs 1,250,000 VND for the Experience package (10 minutes), 1,550,000 VND for the Standard package '
                '(15 minutes, with photos and video) and 2,150,000 VND for the VIP package (20 minutes); all guests pay the same price. '
                'No swimming is needed; guests aged 4 to 65 in good health are accepted.</p>'),
    'thong_so': [
        {'icon': '🤿', 'nhan': 'No swimming needed', 'gia_tri': 'Special diving helmet'},
        {'icon': '👨‍👩‍👧', 'nhan': 'Ages', 'gia_tri': '4 to 65'},
        {'icon': '⏱️', 'nhan': 'Under water', 'gia_tri': '10–20 minutes depending on package'},
        {'icon': '🚤', 'nhan': 'Combined with', 'gia_tri': 'Island speedboat tour'},
    ],
    'nhan_nl': 'Per guest (ages 4 to 65)',
    'ghi_chu_gia': 'One price for all guests',
    'goi': [
        {'ten_goi': 'Experience Package', 'goc': 'Gói Trải nghiệm',
         'tieu_de': 'Experience package – 10 minutes', 'nhan': 'First try',
         'mo_ta': 'Walk on the seabed and explore the coral park for 10 minutes, and feed the fish.',
         'bao_gom': ul('10-minute walk on the seabed', 'Feeding fish under the sea', 'Special diving helmet, diver alongside'),
         'khong_bao_gom': ul('Underwater photos and video', 'Transfer to the dive site (combined with the island speedboat tour)', 'Other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Do not take part if you have heart or respiratory conditions'),
         'van_hanh': ''},
        {'ten_goi': 'Standard Package', 'goc': 'Gói Tiêu chuẩn',
         'tieu_de': 'Standard package – 15 minutes, with photos', 'nhan': 'Photos and video',
         'mo_ta': 'Walk on the seabed for 15 minutes, feed the fish, with a photo and video combo.',
         'bao_gom': ul('15-minute walk on the seabed', 'Feeding fish under the sea', 'Underwater photo and video combo',
                       'Special diving helmet, diver alongside'),
         'khong_bao_gom': ul('Transfer to the dive site (combined with the island speedboat tour)', 'Other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Do not take part if you have heart or respiratory conditions'),
         'van_hanh': ''},
        {'ten_goi': 'VIP Package', 'goc': 'Gói VIP',
         'tieu_de': 'VIP package – 20 minutes', 'nhan': 'Longest',
         'mo_ta': 'Walk on the seabed for 20 minutes, feed the fish, bubble dance, photos and video.',
         'bao_gom': ul('20-minute walk on the seabed', 'Feeding fish under the sea', 'Underwater bubble dance',
                       'Underwater photo and video combo', 'Special diving helmet, diver alongside'),
         'khong_bao_gom': ul('Transfer to the dive site (combined with the island speedboat tour)', 'Other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Do not take part if you have heart or respiratory conditions'),
         'van_hanh': ''},
    ],
    'goi_nguon': 'Prices follow the Seawalker underwater walk price list (wiki 04.3), checked against the product page on 05/12/2026.',
    'faq': [
        {'hoi': 'How much is a Seawalker underwater walk ticket?',
         'dap': ('The Seawalker ticket costs 1,250,000 VND for the Experience package (10 minutes), 1,550,000 VND for the Standard package '
                 '(15 minutes, with photos and video) and 2,150,000 VND for the VIP package (20 minutes). All guests pay the same price.')},
        {'hoi': 'Can I walk on the seabed if I cannot swim?',
         'dap': 'Yes. You wear a special helmet and breathe normally under water, with a diver alongside, so you do not need to swim.'},
        {'hoi': 'How old do children need to be for Seawalker?',
         'dap': 'Seawalker accepts guests aged 4 to 65 in good health. People with heart or respiratory conditions should not take part.'},
    ],
    'vh_tre_em': ul(
        '<strong>Ages:</strong> 4 to 65, in good health.',
        '<strong>Health:</strong> do not take part if you have heart or respiratory conditions, because the pressure changes under water.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations:</strong> according to the Rooty Trip payment and refund/cancellation policy.'),
}

VE = {
    24348: VINWONDERS,
    24349: SAFARI,
    64150: SYMPHONY,
    58846: GRAND_WORLD,
    30479: SEAWALKER,
}
