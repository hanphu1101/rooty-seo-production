"""Bản tiếng Anh (thử) cho trang vé mới — dịch từ bản tiếng Việt (noi-dung-nap.json), 05/12/2026.

Bản dịch chỉ chứa CHỮ. Ảnh, giá, lịch, ngày bán, hạn đặt, danh sách vé lấy từ bản tiếng Việt (ROOTY_VTQ_CHUNG trong snippet).
ID bản EN (WPML): trang danh mục 24136 (/en/service-ticket/); Hòn Thơm 30620; VinWonders 24348; Safari 24349;
Symphony 64150; Grand World 58846; Seawalker 30479.
Gói EN: «ten_goi» = tên gói ở «Loại gói dịch vụ» của sản phẩm EN (theme EN Hòn Thơm chỉ có 2 gói);
«goc» = tên gói bản tiếng Việt để lấy giá.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


# Thẻ trên trang danh mục EN (5 vé chưa có trang EN mới vẫn mở trang EN cũ)
THE = {
    24348: {'the_tieu_de': 'VinWonders Phu Quoc', 'thoi_gian': 'Full day', 'the_loai': 'Theme park', 'the_goc': 'Family favourite',
            'the_nhan': 'Free Teddy Bear Museum ticket\nVinWonders + Safari 1-day combo available', 'the_tick': 'Open 09:00–21:00, last entry 19:00',
            'tim': 'VinWonders Phu Quoc theme park ticket'},
    24349: {'the_tieu_de': 'Vinpearl Safari Phu Quoc', 'thoi_gian': 'Half day', 'the_loai': 'Open-range safari park', 'the_goc': 'Family favourite',
            'the_nhan': 'Free Teddy Bear Museum ticket', 'the_tick': 'Over 150 animal species, bus ride through the open zone',
            'tim': 'Vinpearl Safari Phu Quoc zoo ticket'},
    64150: {'the_tieu_de': 'Symphony of the Sea show', 'thoi_gian': 'Evening', 'the_loai': 'Fireworks show on the sea', 'the_goc': 'Night show',
            'the_nhan': 'Free Kiss Bridge ticket\nFree drink and popcorn', 'the_tick': 'Main show 19:30–20:05 at Sunset Town',
            'tim': 'Symphony of the Sea fireworks show Sunset Town ticket'},
    58846: {'the_tieu_de': 'Grand World Phu Quoc', 'thoi_gian': 'Half day', 'the_loai': 'Night town & live show', 'the_goc': 'Night show',
            'the_nhan': 'Venice river gondola\nTeddy Bear Museum', 'the_tick': 'Big evening show 20:15–21:00',
            'tim': 'Grand World Phu Quoc Essence of Vietnam Teddy Bear Museum Venice ticket'},
    30479: {'the_tieu_de': 'Seawalker underwater walk', 'thoi_gian': 'Half day', 'the_loai': 'Underwater sea walk', 'the_goc': 'Sea experience',
            'the_nhan': 'No swimming needed\nAges 4 to 65', 'the_tick': '10–20 minutes on the seabed, depending on package',
            'tim': 'Seawalker underwater walk coral ticket'},
}

HON_THOM = {
    'the_tieu_de': 'Hon Thom round-trip cable car',
    'thoi_gian': 'Half day',
    'the_loai': 'Cable car & water park',
    'the_goc': 'Best seller',
    'the_nhan': 'Free Kiss Bridge ticket\nIncludes Aquatopia and Exotica Park\nFree drink',
    'the_tick': '3 cable car runs a day, 15–30 minutes each way',
    'tim': 'Hon Thom cable car ticket Sun World Aquatopia Exotica',
    'noi_bat': ('**See the An Thoi sea from the cable car cabin** running between Anh Duong station and Hon Thom island, about 15–30 minutes each way.\n'
                '**Play at Aquatopia water park and Exotica Park** on Hon Thom island, included in the ticket.\n'
                '**Free Kiss Bridge ticket** at Sunset Town plus **1 Sun KraftBeer** or another drink.\n'
                '**Get your QR code by email** after payment and scan it at the Anh Duong station gate, no printing needed.'),
    'diem_chu': '610 Tripadvisor reviews',
    'dia_diem': 'Anh Duong station, An Thoi, Phu Quoc',
    'tra_loi': ('<p>The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children (1 m to under 1.4 m tall); '
                'children under 1 m go free. The ticket covers the cable car from Anh Duong station (An Thoi) to Hon Thom island and back, '
                'entry to Aquatopia water park and Exotica Park, a free Kiss Bridge ticket and 1 drink.</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': 'Duration', 'gia_tri': 'Half day'},
        {'icon': '🎫', 'nhan': 'QR ticket', 'gia_tri': 'Sent by email, scan at the gate'},
        {'icon': '📏', 'nhan': 'Children', 'gia_tri': 'Under 1 m free · 1 m – under 1.4 m child ticket'},
        {'icon': '🚡', 'nhan': 'Cable car schedule', 'gia_tri': '3 runs a day, 15–30 minutes each way'},
    ],
    'nhan_nl': 'Adult (1.4 m and taller)',
    'nhan_te': 'Child (1 m – under 1.4 m)',
    'goi': [
        {'ten_goi': 'Round-trip Cable Car', 'goc': 'Vé cáp treo 2 chiều',
         'tieu_de': 'Hon Thom round-trip cable car ticket', 'nhan': 'Most popular',
         'mo_ta': 'Round-trip cable car + Aquatopia + Exotica Park + free Kiss Bridge ticket and 1 drink.',
         'bao_gom': ul('Round-trip cable car Anh Duong station – Hon Thom', 'Entry to Aquatopia water park and Exotica Park',
                       'Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink'),
         'khong_bao_gom': ul('Lunch buffet at Mango restaurant', 'Transfer to Anh Duong station and transport on the island', 'Food, drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Scan it at the Anh Duong station gate and take the 09:30–11:30 or 13:30–14:00 run',
                         'Keep the code to scan for the return trip from Hon Thom station'),
         'van_hanh': ''},
        {'ten_goi': 'Round-trip Cable Car + Lunch buffet', 'goc': 'Vé cáp treo 2 chiều và Buffet trưa',
         'tieu_de': 'Hon Thom round-trip cable car + Mango lunch buffet combo', 'nhan': '90,000 VND cheaper than buying separately',
         'mo_ta': 'Round-trip cable car + Aquatopia + Exotica Park + Mango lunch buffet 11:00–14:30 + free Kiss Bridge ticket.',
         'bao_gom': ul('Round-trip cable car Anh Duong station – Hon Thom', 'Entry to Aquatopia and Exotica Park', 'Lunch buffet at Mango restaurant (11:00–14:30)',
                       'Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink'),
         'khong_bao_gom': ul('Transfer to Anh Duong station and transport on the island', 'Extra drinks and other personal expenses'),
         'cach_dung': ul('Get your QR code by email after payment', 'Scan it at the Anh Duong station gate; take the morning run 09:30–11:30 to be in time for the buffet',
                         'Show the code at Mango restaurant and keep it to scan for the return trip'),
         'van_hanh': ''},
    ],
    'goi_nguon': ('Listed prices follow the Sun World price list: cable car from 01/01/2026, Mango buffet from 13/11/2026. '
                  'Operating hours and rules follow the rootytrip.com product page, checked on 04/12/2026.'),
    'faq': [
        {'hoi': 'How much is the Hon Thom cable car ticket?',
         'dap': ('The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children 1 m to under 1.4 m tall '
                 '(Sun World price list from 01/01/2026). The round-trip combo with the Mango lunch buffet costs 1,150,000 VND for adults and 900,000 VND for children.')},
        {'hoi': 'Does the Hon Thom cable car ticket include Aquatopia water park?',
         'dap': 'Yes. Both cable car packages include entry to Aquatopia water park and Exotica Park on Hon Thom island.'},
        {'hoi': 'How many cable car runs are there each day?',
         'dap': ('The Hon Thom cable car runs 3 times a day between Anh Duong station (An Thoi) and Hon Thom island: morning 09:30–11:30, '
                 'midday 13:30–14:00 and afternoon 15:30–17:30. Each way takes about 15–30 minutes.')},
        {'hoi': 'Can I cancel, get a refund or change the date of a Hon Thom cable car ticket?',
         'dap': ('No. After payment the Hon Thom cable car ticket cannot be changed to another ticket type or date, and cancellation is charged 100%. '
                 'If Sun World cancels for force majeure such as weather or a breakdown, you can choose another date or ask for a refund.')},
        {'hoi': 'Which cable car run should I take?',
         'dap': ('Take the morning run (09:30–11:30) to have enough time for Aquatopia, Exotica Park and lunch, then come back on the afternoon run (15:30–17:30). '
                 'The free Kiss Bridge ticket is valid before 17:30 or after 20:15, so take an early afternoon run back if you want to walk on the bridge the same day.')},
        {'hoi': 'Where is the Hon Thom cable car station?',
         'dap': ('The departure station of the Hon Thom cable car is Anh Duong station in An Thoi, in the south of Phu Quoc, in the Sunset Town area. '
                 'The ticket does not include transfers to the station.')},
    ],
    'vh_gio': ul(
        '<strong>Cable car:</strong> 3 runs a day: morning 09:30–11:30, midday 13:30–14:00, afternoon 15:30–17:30; about 15–30 minutes each way.',
        '<strong>On the island:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, beach 09:30–16:00, Mango buffet 11:00–14:30.',
        '<strong>Kiss Bridge ticket</strong> (Sunset Town): entry from 07:00 to before 17:30, or after 20:15.',
        '<strong>Not allowed in the cabin:</strong> luggage longer than 80 cm or heavier than 30 kg, animals, prohibited goods, weapons, strong-smelling or frozen food, chemicals, flammable or explosive items.',
        '<strong>Mango buffet</strong> is served 11:00–14:30 on Hon Thom island.'),
    'vh_tre_em': ul('<strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.'),
    'vh_hoan_huy': ul('<strong>Refunds, cancellations, date changes:</strong> full payment when booking; after payment the ticket type and date cannot be changed; '
                      'cancellation is charged 100%; failed payments are refunded 100%. If Sun World cancels for force majeure (weather, breakdown), '
                      'you can choose another date or ask for a refund.'),
}

DANH_MUC = {
    'dm_h1': 'Phu Quoc attraction tickets',
    'dm_mo_dau': ('Rooty Trip sells 6 main attraction tickets in Phu Quoc: the Hon Thom cable car (from 850,000 VND), Symphony of the Sea (from 700,000 VND) '
                  'and Seawalker (from 1,250,000 VND) in the south of the island; VinWonders (from 1,050,000 VND), Vinpearl Safari (from 950,000 VND) and '
                  'Grand World (from 300,000 VND) in the north. These are adult prices from the Sun World and Vinpearl price lists, updated 12/2026. '
                  'Choose your date, package and number of guests on the ticket page, pay online and get a QR code by email to scan at the gate.'),
    'dm_seo': ('<h2>How much do Phu Quoc attraction tickets cost in December 2026?</h2>\n'
               '<p>Adult tickets in Phu Quoc in December 2026 range from 300,000 VND (Essence of Vietnam show at Grand World) to 1,250,000 VND '
               '(Seawalker, experience package). Children 1 m to under 1.4 m tall buy a child ticket, and children under 1 m go free at Sun World and Vinpearl attractions.</p>\n'
               '<div class="rt-table-scroll">\n<table>\n<thead><tr><th scope="col">Ticket</th><th scope="col">Area</th><th scope="col">Adult</th><th scope="col">Child 1 m – under 1.4 m</th></tr></thead>\n<tbody>\n'
               '<tr><td>Hon Thom round-trip cable car</td><td>South island</td><td>850,000 VND</td><td>700,000 VND</td></tr>\n'
               '<tr><td>Symphony of the Sea (grandstand)</td><td>South island</td><td>700,000 VND</td><td>700,000 VND</td></tr>\n'
               '<tr><td>Seawalker, experience package</td><td>South island</td><td>1,250,000 VND</td><td>1,250,000 VND (from age 4)</td></tr>\n'
               '<tr><td>VinWonders Phu Quoc</td><td>North island</td><td>1,050,000 VND</td><td>800,000 VND</td></tr>\n'
               '<tr><td>Vinpearl Safari</td><td>North island</td><td>950,000 VND</td><td>710,000 VND</td></tr>\n'
               '<tr><td>Grand World: Essence of Vietnam show</td><td>North island</td><td>300,000 VND</td><td>230,000 VND</td></tr>\n'
               '</tbody>\n</table>\n</div>\n'
               '<p class="rt-src">Source: Rooty Trip price list (Sun World from 01/01/2026 and 08/11/2026; Vinpearl, Grand World from 01/10/2026; '
               'Seawalker per supplier price list), checked against the product pages on 04/12/2026.</p>\n'
               '<h3>Which tickets suit a day in the south of Phu Quoc?</h3>\n'
               '<p>The best day in the south is the Hon Thom cable car in the morning, back to Anh Duong station on the 15:30–17:30 run, then Symphony of the Sea '
               'at 19:30 in Sunset Town. Both the cable car and Symphony tickets come with a free Kiss Bridge ticket; a regular ticket enters the Kiss Bridge from '
               '07:00 to before 17:30 or after 20:15, so watch the sunset from Sunset Town beach.</p>\n'
               '<h3>Which tickets suit a day in the north of Phu Quoc?</h3>\n'
               '<p>In the north, families with young children usually visit Vinpearl Safari in the morning (open 09:00–16:00) and VinWonders in the afternoon '
               'with the VinWonders + Safari 1-day combo, 1,500,000 VND per adult. In the evening you can stop at Grand World in the same Ganh Dau area '
               'for the Essence of Vietnam show or a gondola ride on the Venice river.</p>'),
    'dm_faq': [
        {'hoi': 'How do I receive tickets booked with Rooty Trip?',
         'dap': ('After payment, Rooty Trip sends a QR code by email; show the QR code on your phone to scan at the gate, no paper ticket needed. '
                 'If you have not received the code, call or message WhatsApp / Zalo 088.606.8886 (08:00–22:00 daily).')},
        {'hoi': 'From what height do children need a ticket?',
         'dap': ('At Sun World and Vinpearl attractions, children under 1 m go free, children 1 m to under 1.4 m buy a child ticket, and from 1.4 m '
                 'an adult ticket. Seawalker has one price for all guests and only accepts children from age 4.')},
        {'hoi': 'Can I change the date or get a refund after buying?',
         'dap': ('Hon Thom cable car tickets cannot be refunded, cancelled or changed after purchase; if Sun World suspends operations because of weather or '
                 'force majeure, you can choose another date or ask for a refund. The conditions for each ticket are listed under “Operating information & rules” on its page.')},
        {'hoi': 'Are there senior prices?',
         'dap': ('VinWonders, Vinpearl Safari and Grand World have senior prices (60 and over, show your ID card or passport at the gate); for entry tickets the '
                 'senior price equals the child price. The Sun World price list currently has no separate senior price for the Hon Thom cable car or Symphony of the Sea.')},
    ],
    'dm_ck': [
        {'tieu_de': 'Prices from supplier price lists', 'mo_ta': 'Ticket prices come from the Sun World, Vinpearl and Seawalker price lists, with the date they apply from.'},
        {'tieu_de': 'QR code by email', 'mo_ta': 'Pay online, get a QR code by email and scan it at the gate, no printing needed.'},
        {'tieu_de': 'Support 08:00–22:00 daily', 'mo_ta': 'Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc.'},
    ],
}

VE_EN = {30620: HON_THOM, 24136: DANH_MUC}
VE_EN.update(THE)
