"""Bản tiếng Nhật (ja) cho trang vé mới — dịch từ bản tiếng Việt (vn_nguon.json), 05/12/2026.

Bản dịch chỉ chứa CHỮ. Ảnh, giá, lịch, ngày bán, hạn đặt lấy từ bản tiếng Việt.
ID bản JA (WPML): danh mục 81657 (/ja/tickets/); Hòn Thơm 82072; VinWonders 82076; Safari 82073;
Symphony 82068; Grand World 82071. Seawalker chưa có bản tiếng Nhật → bỏ.
Gói JA: «ten_goi» = tên gói theme bản JA (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá.
Dòng [CẦN KIỂM CHỨNG] trong nguồn đã bỏ. Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


HON_THOM = {
    'the_tieu_de': 'ホントム島ケーブルカー往復',
    'thoi_gian': '半日',
    'the_loai': 'ケーブルカー＆ウォーターパーク',
    'the_goc': '売れ筋',
    'the_nhan': 'キスブリッジ（Kiss Bridge）入場券付き\nAquatopia・Exotica Park 入場込み\nドリンク1杯付き',
    'the_tick': 'ケーブルカーは1日3便、片道15〜30分',
    'tim': 'ホントム島 ケーブルカー チケット Hon Thom cable car Sun World Aquatopia Exotica',
    'noi_bat': ('**ケーブルカーのキャビンから An Thoi の海を一望**：Anh Duong 駅とホントム島の間を片道約15〜30分で結びます。\n'
                '**ウォーターパーク Aquatopia と Exotica Park で遊べます**：ホントム島内の施設で、チケットに含まれています。\n'
                '**キスブリッジ（Kiss Bridge）入場券付き**（Sunset Town）、さらに **Sun KraftBeer 1杯** またはその他のドリンク1杯。\n'
                '**QRコードをメールで受け取り**：お支払い後に届き、Anh Duong 駅のゲートでスキャンします。印刷は不要です。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Anh Duong 駅（An Thoi・フーコック）',
    'tra_loi': ('<p>ホントム島ケーブルカー往復チケットは大人850,000ドン、子ども（身長1 m以上1.4 m未満）700,000ドンで、身長1 m未満の子どもは無料です。'
                'Anh Duong 駅（An Thoi）からホントム島までのケーブルカー往復、ウォーターパーク Aquatopia と Exotica Park の入場、'
                'キスブリッジ（Kiss Bridge）入場券とドリンク1杯が含まれます。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '所要時間', 'gia_tri': '半日'},
        {'icon': '🎫', 'nhan': 'QRチケット', 'gia_tri': 'メールで受け取り、ゲートでスキャン'},
        {'icon': '📏', 'nhan': '子ども料金', 'gia_tri': '1 m未満無料 · 1 m〜1.4 m未満は子ども料金'},
        {'icon': '🚡', 'nhan': 'ケーブルカー運行', 'gia_tri': '1日3便、片道15〜30分'},
    ],
    'goi': [
        {'ten_goi': 'ケーブルカー往復チケット', 'goc': 'Vé cáp treo 2 chiều',
         'tieu_de': 'ホントム島ケーブルカー往復チケット', 'nhan': '一番人気',
         'mo_ta': 'ケーブルカー往復 + Aquatopia + Exotica Park + キスブリッジ（Kiss Bridge）入場券とドリンク1杯付き。',
         'bao_gom': ul('ケーブルカー往復（Anh Duong 駅 – ホントム島）', 'ウォーターパーク Aquatopia と Exotica Park の入場',
                       'キスブリッジ（Kiss Bridge）入場券と Sun KraftBeer 1杯またはその他のドリンク1杯'),
         'khong_bao_gom': ul('Mango レストランのランチビュッフェ', 'Anh Duong 駅までの送迎と島内の移動', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'Anh Duong 駅のゲートでスキャンし、09:30〜11:30 または 13:30〜14:00 の便に乗ります',
                         '帰りにホントム島駅でスキャンするため、コードを保管してください'),
         'van_hanh': ''},
        {'ten_goi': 'ケーブルカー往復チケット＋ランチビュッフェ', 'goc': 'Vé cáp treo 2 chiều và Buffet trưa',
         'tieu_de': 'ホントム島ケーブルカー往復 + Mango ランチビュッフェ コンボ', 'nhan': '個別購入より90,000ドンお得',
         'mo_ta': 'ケーブルカー往復 + Aquatopia + Exotica Park + Mango ランチビュッフェ（11:00〜14:30）+ キスブリッジ（Kiss Bridge）入場券付き。',
         'bao_gom': ul('ケーブルカー往復（Anh Duong 駅 – ホントム島）', 'Aquatopia と Exotica Park の入場', 'Mango レストランのランチビュッフェ（11:00〜14:30）',
                       'キスブリッジ（Kiss Bridge）入場券と Sun KraftBeer 1杯またはその他のドリンク1杯'),
         'khong_bao_gom': ul('Anh Duong 駅までの送迎と島内の移動', '追加注文のドリンク、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'Anh Duong 駅のゲートでスキャンします。ビュッフェに間に合うよう朝の便（09:30〜11:30）がおすすめです',
                         'Mango レストランでコードを提示し、帰りの便でスキャンするため保管してください'),
         'van_hanh': ''},
    ],
    'goi_nguon': ('掲載料金は Sun World の料金表によります（ケーブルカーは01/01/2026から、Mango ビュッフェ単品は13/11/2026から適用）。'
                  '運行時間と規定は rootytrip.com の商品ページによります（04/12/2026に確認）。'),
    'faq': [
        {'hoi': 'ホントム島ケーブルカーのチケットはいくらですか？',
         'dap': ('ホントム島ケーブルカー往復チケットは大人850,000ドン、身長1 m以上1.4 m未満の子ども700,000ドンです（Sun World 料金表、01/01/2026から適用）。'
                 'Mango ランチビュッフェ付きの往復コンボは大人1,150,000ドン、子ども900,000ドンです。')},
        {'hoi': 'ホントム島ケーブルカーのチケットにウォーターパーク Aquatopia は含まれますか？',
         'dap': 'はい。どちらのケーブルカープランにも、ホントム島のウォーターパーク Aquatopia と Exotica Park の入場が含まれます。'},
        {'hoi': 'ホントム島ケーブルカーは1日何便ありますか？',
         'dap': ('ホントム島ケーブルカーは Anh Duong 駅（An Thoi）とホントム島の間を1日3便運行しています。朝 09:30〜11:30、昼 13:30〜14:00、'
                 '午後 15:30〜17:30 の便で、片道約15〜30分です。')},
        {'hoi': 'ホントム島ケーブルカーのチケットはキャンセル・返金・日付変更できますか？',
         'dap': ('できません。お支払い後はチケットの種類や利用日を変更できず、キャンセル料は100%です。'
                 '天候や故障などの不可抗力で Sun World が運休した場合は、別の日を選ぶか返金を申し込めます。')},
        {'hoi': 'ホントム島ケーブルカーはどの便に乗るのがおすすめですか？',
         'dap': ('朝の便（09:30〜11:30）で行けば Aquatopia、Exotica Park、昼食の時間を十分に取れ、午後の便（15:30〜17:30）で戻れます。'
                 '付属のキスブリッジ（Kiss Bridge）入場券は17:30前または20:15以降に使えるため、当日に橋へ行きたい場合は午後の早めの便で戻ってください。')},
        {'hoi': 'ホントム島ケーブルカーの乗り場はどこですか？',
         'dap': ('ホントム島ケーブルカーの出発駅は、フーコック島南部 An Thoi の Sunset Town エリアにある Anh Duong 駅です。'
                 'チケットに駅までの送迎は含まれません。')},
    ],
    'vh_gio': ul(
        '<strong>ケーブルカー：</strong>1日3便（朝 09:30〜11:30、昼 13:30〜14:00、午後 15:30〜17:30）、片道約15〜30分。',
        '<strong>島内：</strong>Aquatopia 10:00〜16:45、Exotica Park 09:30〜16:45、ビーチ 09:30〜16:00、Mango ビュッフェ 11:00〜14:30。',
        '<strong>キスブリッジ（Kiss Bridge）入場券</strong>（Sunset Town）：07:00から17:30前まで、または20:15以降に入場できます。',
        '<strong>キャビンへの持ち込み禁止：</strong>長さ80 cm超または重さ30 kg超の荷物、動物、禁制品、武器、においの強い食品・冷凍食品、化学薬品、可燃物・爆発物。',
        '<strong>Mango ビュッフェ</strong>はホントム島で11:00〜14:30に提供されます。'),
    'vh_tre_em': ul('<strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。'),
    'vh_hoan_huy': ul('<strong>返金・キャンセル・日付変更：</strong>予約時に全額お支払い。お支払い後はチケットの種類と日付を変更できず、キャンセル料は100%。'
                      '決済エラーの場合は100%返金。天候や故障などの不可抗力で Sun World が運休した場合は、別の日を選ぶか返金を申し込めます。'),
}

VINWONDERS = {
    'the_tieu_de': 'VinWonders フーコック',
    'thoi_gian': '1日',
    'the_loai': 'テーマパーク',
    'the_goc': 'ファミリー向け',
    'the_nhan': 'Teddy Bear Museum 入場券付き\nVinWonders + Safari 1日コンボあり',
    'the_tick': '営業 09:00〜21:00、入場受付は19:00まで',
    'tim': 'ヴィンワンダーズ フーコック テーマパーク チケット VinWonders Phu Quoc',
    'noi_bat': ('**100以上のアトラクション**：やさしい乗り物から絶叫系まで、6つのエリアに分かれています。\n'
                '**Hai Vuong Palace（海王宮）**：亀の形をした水族館で、11:00と14:00に人魚ショーがあります。\n'
                '**ウォーターパーク**：チューブスライダーが多数あり、チケットに含まれています。\n'
                '**実景ショー「Once」**：毎晩19:00〜19:20。\n'
                '**Teddy Bear Museum 入場券付き**：VinWonders 単品チケット購入で Grand World の Teddy Bear Museum に入場できます。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Bai Dai, Ganh Dau（フーコック島北部）',
    'tra_loi': ('<p>VinWonders フーコックのチケットは大人1,050,000ドン、身長1 m以上1.4 m未満の子どもと60歳以上のシニアは800,000ドンで、'
                '身長1 m未満の子どもは無料です。各エリアのアトラクション、ウォーターパーク、ショー「Once」の入場が含まれ、'
                'Grand World の Teddy Bear Museum 入場券が付きます。VinWonders の営業時間は09:00〜21:00、入場受付は19:00までです。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '営業時間', 'gia_tri': '09:00〜21:00、入場受付は19:00まで'},
        {'icon': '🎫', 'nhan': 'QRチケット', 'gia_tri': 'メールで受け取り、ゲートでスキャン'},
        {'icon': '📏', 'nhan': '子ども・シニア', 'gia_tri': '1 m未満無料 · 60歳以上はシニア料金'},
        {'icon': '🎭', 'nhan': 'ショー「Once」', 'gia_tri': '毎晩19:00〜19:20'},
    ],
    'nhan_ct': 'シニア（60歳以上）',
    'goi': [
        {'ten_goi': 'VinWonders フーコック チケット', 'goc': 'Vé VinWonders Phú Quốc',
         'tieu_de': 'VinWonders フーコック 1日チケット', 'nhan': 'Teddy Bear Museum 入場券付き',
         'mo_ta': 'VinWonders の入場：各エリアのアトラクション、ウォーターパーク、水族館、ショー「Once」。',
         'bao_gom': ul('選んだ日の VinWonders フーコック入場', '各エリアのアトラクションとウォーターパーク',
                       '実景ショー「Once」の観覧（19:00〜19:20）', 'Grand World の Teddy Bear Museum 入場券1枚'),
         'khong_bao_gom': ul('VinWonders までの移動', '飲食',
                             '園内電動カート（1人80,000〜100,000ドン）、ベビーカー・パラソルのレンタル、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日の19:00までに VinWonders のゲートでスキャンします',
                         'シニアの方は身分証明書またはパスポートをお持ちください'),
         'van_hanh': ''},
        {'ten_goi': 'Safari + VinWonders 1日コンボ', 'goc': 'Combo VinWonders + Safari 1 ngày',
         'tieu_de': 'VinWonders + Vinpearl Safari 1日コンボ', 'nhan': '1日で2つのパーク',
         'mo_ta': '午前は Vinpearl Safari、午後は VinWonders。同じ日に利用します。',
         'bao_gom': ul('Vinpearl Safari の入場', '同日の VinWonders 入場（ウォーターパークとショー「Once」を含む）'),
         'khong_bao_gom': ul('2つのパークまでの移動', '飲食', '園内電動カート、動物へのエサやり、動物との記念撮影'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日に2つのパークを利用します',
                         '午前に Safari（営業 09:00〜16:00）、午後に VinWonders へ行くのがおすすめです'),
         'van_hanh': ''},
    ],
    'goi_nguon': '料金は VinWonders – Safari 料金表（01/10/2026から適用）によります。',
    'faq': [
        {'hoi': 'VinWonders フーコックのチケットはいくらですか？',
         'dap': ('VinWonders フーコックのチケットは大人1,050,000ドン、身長1 m以上1.4 m未満の子どもと60歳以上のシニアは800,000ドンです（01/10/2026から適用）。'
                 '身長1 m未満の子どもは無料です。VinWonders + Safari 1日コンボは大人1,500,000ドン、子どもとシニアは1,100,000ドンです。')},
        {'hoi': 'VinWonders フーコックの営業時間は？',
         'dap': ('VinWonders フーコックは毎日09:00〜21:00に営業し、19:00以降は入場を受け付けません。'
                 'ショー「Once」は19:00〜19:20に上演されるため、観たい場合は19:00前に入場してください。')},
        {'hoi': 'VinWonders のチケットにウォーターパークは含まれますか？',
         'dap': 'はい。VinWonders のチケットには各エリアのアトラクション、ウォーターパーク、ショー「Once」が含まれます。飲食、園内電動カート、レンタル品は別料金です。'},
        {'hoi': 'VinWonders と Safari を1日で回れますか？',
         'dap': '回れます。午前に Vinpearl Safari（営業 09:00〜16:00）、午後に VinWonders へ行けば間に合います。1日コンボは選んだ日に2つのパークを利用できます。'},
    ],
    'vh_gio': ul(
        '<strong>VinWonders 営業時間：</strong>09:00〜21:00、19:00以降は入場不可。',
        '<strong>ショー「Once」：</strong>19:00〜19:20、神秘の城（Lau dai Huyen Bi）にて。人魚ショーは Hai Vuong Palace（海王宮）で11:00と14:00。',
        '<strong>Safari 営業時間：</strong>09:00〜16:00。'),
    'vh_tre_em': ul(
        '<strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。',
        '<strong>シニア：</strong>60歳以上。ゲートで身分証明書またはパスポートを提示してください。'),
    'vh_hoan_huy': ul('<strong>返金・キャンセル・日付変更：</strong>購入後の返金・キャンセル・変更はできません。'
                      '運営会社が不可抗力で休業した場合は、別の日を選ぶか返金を申し込めます。'),
}

SAFARI = {
    'the_tieu_de': 'Vinpearl Safari フーコック',
    'thoi_gian': '半日',
    'the_loai': '半野生のサファリパーク',
    'the_goc': 'ファミリーに人気',
    'the_nhan': 'Teddy Bear Museum 入場券付き',
    'the_tick': '150種以上の動物、専用バスで動物エリアへ',
    'tim': 'フーコック サファリ 動物園 チケット Vinpearl Safari Phu Quoc',
    'noi_bat': ('**人は車内、動物は放し飼い**：専用車で半野生エリアを巡ります。\n'
                '**動物ショーとズールーダンス**：09:20、11:20、15:30。\n'
                '**キリンやゾウにエサやり**ができます（1回30,000ドン）。\n'
                '**Kid Zoo**：子どもが飼育員体験をできます。\n'
                '**Teddy Bear Museum 入場券付き**：Safari 単品チケット購入で Grand World の Teddy Bear Museum に入場できます。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Ganh Dau（フーコック島北部）',
    'tra_loi': ('<p>Vinpearl Safari フーコックのチケットは大人950,000ドン、身長1 m以上1.4 m未満の子どもとシニアは710,000ドンで、'
                '身長1 m未満の子どもは無料です。園内の見どころへの入場が含まれ、Grand World の Teddy Bear Museum 入場券が付きます。'
                'Vinpearl Safari の営業時間は09:00〜16:00で、涼しい午前中の訪問がおすすめです。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '営業時間', 'gia_tri': '09:00〜16:00'},
        {'icon': '🎫', 'nhan': 'QRチケット', 'gia_tri': 'メールで受け取り、ゲートでスキャン'},
        {'icon': '📏', 'nhan': '子ども・シニア', 'gia_tri': '1 m未満無料 · 60歳以上はシニア料金'},
        {'icon': '🦒', 'nhan': '動物ショー', 'gia_tri': '09:20 · 11:20 · 15:30'},
    ],
    'nhan_ct': 'シニア（60歳以上）',
    'goi': [
        {'ten_goi': 'Safari チケット', 'goc': 'Vé Safari',
         'tieu_de': 'Vinpearl Safari フーコック チケット', 'nhan': 'Teddy Bear Museum 入場券付き',
         'mo_ta': '半野生エリアを含む Vinpearl Safari の見どころへの入場。',
         'bao_gom': ul('Vinpearl Safari の見どころへの入場', 'Grand World の Teddy Bear Museum 入場券1枚'),
         'khong_bao_gom': ul('Safari までの移動', 'ゾウやキリンへのエサやり（1回30,000ドン）',
                             '動物との記念撮影（1回50,000ドン）、電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '09:00〜16:00の間に Safari のゲートでスキャンします'),
         'van_hanh': ''},
        {'ten_goi': 'Safari + VinWonders 1日コンボ', 'goc': 'Combo Safari + VinWonders 1 ngày',
         'tieu_de': 'Vinpearl Safari + VinWonders 1日コンボ', 'nhan': '1日で2つのパーク',
         'mo_ta': '午前は Safari、午後は VinWonders。同じ日に利用します。',
         'bao_gom': ul('Vinpearl Safari の入場', '同日の VinWonders 入場（ウォーターパークとショー「Once」を含む）'),
         'khong_bao_gom': ul('2つのパークまでの移動', '飲食、園内電動カート、動物へのエサやり'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日に2つのパークを利用します',
                         'Safari は16:00までに入場、VinWonders の入場受付は19:00まで'),
         'van_hanh': ''},
        {'ten_goi': 'Safari フーコック + Zoo Tram + Safari優先入場', 'goc': 'Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari',
         'tieu_de': 'Safari チケット + Zoo Tram + 優先入場', 'nhan': '歩く距離が少なめ',
         'mo_ta': 'Safari チケットに園内の Zoo Tram と優先入場レーンが付き、Teddy Bear Museum 入場券付き。',
         'bao_gom': ul('Vinpearl Safari の見どころへの入場', '園内の Zoo Tram', 'Safari の優先入場レーン', 'Grand World の Teddy Bear Museum 入場券1枚'),
         'khong_bao_gom': ul('Safari までの移動', '動物へのエサやり、動物との記念撮影', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'Safari ゲートの優先入場レーンでスキャンします'),
         'van_hanh': ''},
        {'ten_goi': 'Night Safari フーコック チケット', 'goc': 'Vé Night Safari Phú Quốc',
         'tieu_de': 'Night Safari フーコック チケット', 'nhan': '夜',
         'mo_ta': '夜の Vinpearl Safari を見学します。',
         'bao_gom': ul('選んだ日の Night Safari フーコック見学チケット'),
         'khong_bao_gom': ul('Safari までの移動', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります'),
         'van_hanh': ''},
    ],
    'goi_nguon': '料金は VinWonders – Safari 料金表（01/10/2026から適用）によります。',
    'faq': [
        {'hoi': 'Vinpearl Safari フーコックのチケットはいくらですか？',
         'dap': ('Vinpearl Safari のチケットは大人950,000ドン、身長1 m以上1.4 m未満の子どもとシニアは710,000ドンです（01/10/2026から適用）。'
                 '身長1 m未満の子どもは無料です。Zoo Tram と優先入場付きのチケットは大人1,200,000ドンです。')},
        {'hoi': 'Vinpearl Safari の営業時間は？',
         'dap': 'Vinpearl Safari は毎日09:00〜16:00に営業しています。動物ショーとズールーダンスは09:20、11:20、15:30に行われます。'},
        {'hoi': 'Vinpearl Safari は午前と午後どちらに行くのがいいですか？',
         'dap': '涼しい午前中がおすすめです。昼近くになると日差しが強くなり、多くの動物が休むため見つけにくくなります。'},
        {'hoi': 'Vinpearl Safari に食べ物を持ち込めますか？',
         'dap': 'Vinpearl Safari は食べ物の持ち込みができません。小さな赤ちゃん連れの家族は、赤ちゃん用の食べ物を少量持ち込めます。'},
    ],
    'vh_gio': ul(
        '<strong>Safari 営業時間：</strong>09:00〜16:00。',
        '<strong>動物ショーとズールーダンス：</strong>09:20、11:20、15:30、メインゲートエリアにて。',
        '<strong>VinWonders 営業時間：</strong>09:00〜21:00、19:00以降は入場不可。'),
    'vh_tre_em': ul(
        '<strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。',
        '<strong>シニア：</strong>60歳以上。ゲートで身分証明書またはパスポートを提示してください。'),
    'vh_hoan_huy': ul('<strong>返金・キャンセル・日付変更：</strong>購入後の返金・キャンセル・変更はできません。'
                      '運営会社が不可抗力で休業した場合は、別の日を選ぶか返金を申し込めます。'),
}

SYMPHONY = {
    'the_tieu_de': 'Symphony of the Sea ショー',
    'thoi_gian': '夜',
    'the_loai': '海上の花火ショー',
    'the_goc': 'ナイトショー',
    'the_nhan': 'キスブリッジ（Kiss Bridge）入場券付き\nドリンクとポップコーン付き',
    'the_tick': 'メインショー 19:30〜20:05（Sunset Town）',
    'tim': 'シンフォニー・オブ・ザ・シー 花火ショー チケット Symphony of the Sea Sunset Town',
    'noi_bat': ('**3,000 m²のステージ**：Sunset Town の海上に長さ200 mで設けられています。\n'
                '**ジェットスキー14台とフライボード8台**が花火、音楽、光とともにパフォーマンス。\n'
                '**メインショー 19:30〜20:05**、高空花火は21:30〜21:35。\n'
                '**観覧席チケットにはキスブリッジ（Kiss Bridge）入場券**、ドリンクとポップコーンが付きます。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Sunset Town（An Thoi・フーコック島南部）',
    'tra_loi': ('<p>Symphony of the Sea の観覧席チケットは700,000ドンで、大人と子どもは同料金、身長1 m未満の子どもは無料です。'
                'メインショーは Sunset Town（An Thoi）の海上で19:30〜20:05に上演されます。観覧席チケットにはキスブリッジ（Kiss Bridge）入場券、'
                'ドリンクとポップコーンが付きます。ディナービュッフェ付きのプランもあります。</p>'),
    'thong_so': [
        {'icon': '🎆', 'nhan': 'メインショー', 'gia_tri': '毎晩19:30〜20:05'},
        {'icon': '🏟️', 'nhan': '観覧席の開場', 'gia_tri': '18:00から、30分前の到着がおすすめ'},
        {'icon': '📏', 'nhan': '子ども', 'gia_tri': '身長1 m未満は無料'},
        {'icon': '🎁', 'nhan': '観覧席チケットの特典', 'gia_tri': 'キスブリッジ入場券 + ドリンク + ポップコーン'},
    ],
    'goi': [
        {'ten_goi': 'Symphony of the Sea 通常チケット', 'goc': 'Symphony of the Sea',
         'tieu_de': 'Symphony of the Sea チケット（観覧席）', 'nhan': 'キスブリッジ入場券付き',
         'mo_ta': '観覧席、キスブリッジ（Kiss Bridge）入場券、ドリンクとポップコーン付き。',
         'bao_gom': ul('観覧席での Symphony of the Sea 観覧チケット', 'キスブリッジ（Kiss Bridge）入場券', 'ドリンクとポップコーン'),
         'khong_bao_gom': ul('送迎', 'プラン外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '観覧席は18:00から入場でき、30分前の到着がおすすめです',
                         'キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えます'),
         'van_hanh': ''},
        {'ten_goi': 'ビーチ・チルショー', 'goc': 'Chill Show Bãi Biển',
         'tieu_de': 'チルショー：Sunset Bay（Vinh Hoang Hon）のビーチで観覧', 'nhan': 'フード付き',
         'mo_ta': 'ビーチで飲食（F&B）付きで Symphony of the Sea を観覧します。',
         'bao_gom': ul('Sunset Bay（Vinh Hoang Hon）のビーチでの Symphony of the Sea 観覧席', 'プランに応じた飲食（F&amp;B）', 'キスブリッジ（Kiss Bridge）入場券'),
         'khong_bao_gom': ul('送迎', 'プラン外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'ビーチエリアは18:00から開場します'),
         'van_hanh': ''},
        {'ten_goi': 'ディナーショー（日曜～木曜）', 'goc': 'Dinner Show – CN đến T5',
         'tieu_de': 'ディナーショー（日曜〜木曜）', 'nhan': 'ディナービュッフェ',
         'mo_ta': 'Symphony of the Sea + ディナービュッフェ + Sun Bavaria でのドリンク飲み放題。',
         'bao_gom': ul('Sun Bavaria レストランから Symphony of the Sea を観覧', 'ディナービュッフェとドリンク飲み放題', 'キスブリッジ（Kiss Bridge）入場券'),
         'khong_bao_gom': ul('海辺の VIP テーブル追加料金：4人席800,000ドン、8人席1,600,000ドン、16人席3,200,000ドン', '送迎', 'プラン外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '日曜〜木曜のみ利用可能', 'ビュッフェは18:00〜21:00'),
         'van_hanh': ''},
        {'ten_goi': 'ディナーショー（金曜・土曜）', 'goc': 'Dinner Show – T6 & T7',
         'tieu_de': 'ディナーショー（金曜・土曜）', 'nhan': '週末のディナービュッフェ',
         'mo_ta': 'Symphony of the Sea + ディナービュッフェ + Sun Bavaria でのドリンク飲み放題。',
         'bao_gom': ul('Sun Bavaria レストランから Symphony of the Sea を観覧', 'ディナービュッフェとドリンク飲み放題', 'キスブリッジ（Kiss Bridge）入場券'),
         'khong_bao_gom': ul('海辺の VIP テーブル追加料金：4人席800,000ドン、8人席1,600,000ドン、16人席3,200,000ドン', '送迎', 'プラン外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '金曜・土曜のみ利用可能', 'ビュッフェは18:00〜21:00'),
         'van_hanh': ''},
    ],
    'goi_nguon': '料金は Sun World – Sunset Town と Bavaria レストランの料金表（08/11/2026から適用）によります。',
    'faq': [
        {'hoi': 'Symphony of the Sea のチケットはいくらですか？',
         'dap': ('Symphony of the Sea の観覧席チケットは700,000ドンで、大人と子どもは同料金、身長1 m未満の子どもは無料です（Sun World 料金表、08/11/2026から）。'
                 'ビーチのチルショーは800,000ドン、ディナーショーは1,200,000ドン（日曜〜木曜）と1,300,000ドン（金曜・土曜）です。')},
        {'hoi': 'Symphony of the Sea は何時に上演されますか？',
         'dap': 'Symphony of the Sea のメインショーは Sunset Town の海上で19:30〜20:05、高空花火は21:30〜21:35です。観覧席は18:00に開場します。'},
        {'hoi': 'Symphony of the Sea のチケットにキスブリッジ（Kiss Bridge）入場券は付きますか？',
         'dap': ('はい。観覧席チケットにはキスブリッジ入場券、ドリンクとポップコーンが付きます。'
                 'キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えるため、ショーの後に橋へ行けます。')},
        {'hoi': 'Symphony of the Sea のチケットをキャンセルすると返金されますか？',
         'dap': ('24時間前までのキャンセルは80%返金されます。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金されません。'
                 '天候でショーが延期された場合は、日付変更または100%返金となります。')},
    ],
    'vh_gio': ul(
        '<strong>メインショー：</strong>19:30〜20:05、高空花火 21:30〜21:35。',
        '<strong>観覧席とビーチ</strong>は18:00に開場。Sun Bavaria レストランは17:00〜23:00、ビュッフェは18:00〜21:00。',
        '<strong>Kiss of the Sea：</strong>21:00〜21:30、火曜休演。'),
    'vh_tre_em': ul('<strong>子ども：</strong>身長1 m未満は無料、1 m以上は大人と同料金。'),
    'vh_hoan_huy': ul(
        '<strong>キャンセル：</strong>24時間前までのキャンセルは80%返金。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金なし。',
        '<strong>悪天候：</strong>ショーが延期になる場合があります。観覧日の変更、または振替できない場合は100%返金。'),
}

GRAND_WORLD = {
    'the_tieu_de': 'グランドワールド・フーコック',
    'thoi_gian': '半日',
    'the_loai': 'ナイトタウン＆実景ショー',
    'the_goc': 'ナイトショー',
    'the_nhan': 'Venice River ボート\nTeddy Bear Museum',
    'the_tick': '夜のビッグショー 20:15〜21:00',
    'tim': 'グランドワールド フーコック チケット Grand World Phu Quoc The Quintessence of Vietnam Teddy Bear Museum Venice',
    'noi_bat': ('**ショー「The Quintessence of Vietnam」**：夜のビッグショー 20:15〜21:00。\n'
                '**Venice River でゴンドラ**：09:00〜12:30 と 14:00〜22:00。\n'
                '**Teddy Bear Museum**：営業 08:00〜22:00。\n'
                '**敷地は06:00〜23:59に開放**、15:30からストリートショーが多数あります。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Bai Dai, Ganh Dau（フーコック島北部）',
    'tra_loi': ('<p>グランドワールド・フーコックのショー「The Quintessence of Vietnam」のチケットは大人300,000ドン、身長1 m以上1.4 m未満の子どもとシニアは230,000ドンです。'
                'Teddy Bear Museum またはゴンドラのチケットは200,000ドン、2〜3種類のコンボは300,000〜500,000ドンです。'
                'Grand World の敷地は06:00〜23:59に開放され、ビッグショー「The Quintessence of Vietnam」は20:15〜21:00に上演されます。</p>'),
    'thong_so': [
        {'icon': '🕕', 'nhan': '敷地', 'gia_tri': '毎日06:00〜23:59'},
        {'icon': '🎭', 'nhan': 'The Quintessence of Vietnam', 'gia_tri': 'ビッグショー 20:15〜21:00'},
        {'icon': '🛶', 'nhan': 'ゴンドラ', 'gia_tri': '09:00〜12:30 · 14:00〜22:00'},
        {'icon': '🧸', 'nhan': 'Teddy Bear Museum', 'gia_tri': '08:00〜22:00'},
    ],
    'goi': [
        {'ten_goi': 'The Quintessence of Vietnam ショーチケット', 'goc': 'Vé show Tinh Hoa Việt Nam',
         'tieu_de': 'ショー「The Quintessence of Vietnam」チケット', 'nhan': 'ナイトショー',
         'mo_ta': 'Grand World で20:15〜21:00に上演される実景ビッグショー。',
         'bao_gom': ul('ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '開演20:15までに会場へお越しください'),
         'van_hanh': ''},
        {'ten_goi': 'Teddy Bear Museum 入場券', 'goc': 'Vé bảo tàng Gấu Teddy',
         'tieu_de': 'Teddy Bear Museum 入場券', 'nhan': '',
         'mo_ta': 'Teddy Bear Museum の見学（営業 08:00〜22:00）。',
         'bao_gom': ul('Teddy Bear Museum'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '08:00〜22:00の間に入館します'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River ボート体験', 'goc': 'Vé đi thuyền Gondola',
         'tieu_de': 'Venice River ゴンドラ乗船チケット', 'nhan': '',
         'mo_ta': 'Venice River でゴンドラに乗ります。',
         'bao_gom': ul('Venice River のゴンドラ乗船'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '09:00〜12:30 または 14:00〜22:00 の時間帯に乗船します'),
         'van_hanh': ''},
        {'ten_goi': 'The Quintessence of Vietnam + Teddy Bear Museum コンボ', 'goc': 'Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': 'The Quintessence of Vietnam + Teddy Bear Museum コンボ', 'nhan': '2種類のコンボ',
         'mo_ta': 'ビッグショー「The Quintessence of Vietnam」の観覧と Teddy Bear Museum の見学。',
         'bao_gom': ul('ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日に2つとも利用します'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River ボート + Teddy Bear Museum コンボ', 'goc': 'Chèo thuyền Venice + Bảo Tàng Gấu',
         'tieu_de': 'Venice River ボート + Teddy Bear Museum コンボ', 'nhan': '2種類のコンボ',
         'mo_ta': 'Venice River でのゴンドラ乗船と Teddy Bear Museum の見学。',
         'bao_gom': ul('Venice River のゴンドラ乗船', 'Teddy Bear Museum'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日に2つとも利用します'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River ボート + The Quintessence of Vietnam コンボ', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam',
         'tieu_de': 'Venice River ボート + The Quintessence of Vietnam コンボ', 'nhan': '2種類のコンボ',
         'mo_ta': '午後にゴンドラに乗り、その後ビッグショー「The Quintessence of Vietnam」を観覧します。',
         'bao_gom': ul('Venice River のゴンドラ乗船', 'ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'ゴンドラは14:00〜22:00、ショーは20:15から'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River + The Quintessence of Vietnam + Teddy Bear Museum コンボ', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': '3種類のコンボ：Venice River ボート + The Quintessence of Vietnam + Teddy Bear Museum', 'nhan': 'Grand World を満喫',
         'mo_ta': 'ゴンドラ乗船、Teddy Bear Museum の見学、ビッグショー「The Quintessence of Vietnam」の観覧。',
         'bao_gom': ul('Venice River のゴンドラ乗船', 'Teddy Bear Museum', 'ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）'),
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', '選んだ日に3つとも利用します'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World デイリーツアー – Phu Quoc Tron Vi', 'goc': 'Daily Tour Grand World – Phú Quốc Trọn Vị',
         'tieu_de': 'Grand World デイリーツアー – Phu Quoc Tron Vi', 'nhan': '日帰りツアー',
         'mo_ta': 'Grand World 日帰りツアー「Phu Quoc Tron Vi」。',
         'bao_gom': '',
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World デイリーツアー – Phu Quoc Het Y', 'goc': 'Daily Tour Grand World – Phú Quốc Hết Ý',
         'tieu_de': 'Grand World デイリーツアー – Phu Quoc Het Y', 'nhan': '日帰りツアー',
         'mo_ta': 'Grand World 日帰りツアー「Phu Quoc Het Y」。',
         'bao_gom': '',
         'khong_bao_gom': ul('Grand World までの移動', '園内電動カート（1人100,000ドン）', '飲食、その他の個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります'),
         'van_hanh': ''},
    ],
    'goi_nguon': '料金はグランドワールド・フーコック料金表（01/10/2026から適用）によります。',
    'faq': [
        {'hoi': 'グランドワールド・フーコックのチケットはいくらですか？',
         'dap': ('Grand World ではサービスごとにチケットを販売しています。ショー「The Quintessence of Vietnam」300,000ドン、'
                 'Teddy Bear Museum とゴンドラは各200,000ドンです（大人料金、01/10/2026から）。3種類のコンボは大人500,000ドンです。')},
        {'hoi': 'ショー「The Quintessence of Vietnam」は何時に上演されますか？',
         'dap': 'ビッグショー「The Quintessence of Vietnam」は夜20:15〜21:00に上演され、午前は08:00〜12:00にミニショーがあります。スケジュールは天候により変わる場合があります。'},
        {'hoi': 'Grand World のゴンドラは何時に乗れますか？',
         'dap': 'Venice River のゴンドラは09:00〜12:30 と 14:00〜22:00 に運航しています。午後に乗ってから、20:15の「The Quintessence of Vietnam」を観るのがおすすめです。'},
        {'hoi': 'Grand World のチケットはキャンセル・返金できますか？',
         'dap': '購入後のチケットは返金・キャンセル・変更できません。不可抗力の場合は、日付変更または返金を申し込めます。'},
    ],
    'vh_gio': ul(
        '<strong>Grand World の敷地：</strong>毎日06:00〜23:59。',
        '<strong>ショー「The Quintessence of Vietnam」：</strong>ビッグショー 20:15〜21:00、午前のミニショー 08:00〜12:00。',
        '<strong>Venice River のゴンドラ：</strong>09:00〜12:30 と 14:00〜22:00。',
        '<strong>Teddy Bear Museum：</strong>08:00〜22:00。'),
    'vh_tre_em': ul('<strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金。14歳未満は大人の同伴が必要です。'),
    'vh_hoan_huy': ul('<strong>返金・キャンセル・日付変更：</strong>購入後のチケットは返金・キャンセル・変更不可。不可抗力の場合は日付変更または返金を申し込めます。'),
}

DANH_MUC = {
    'dm_h1': 'フーコック島観光チケット',
    'dm_mo_dau': ('Rooty Trip ではフーコック島の主要観光チケット6種類を販売しています。南部のホントム島ケーブルカー（850,000ドンから）、'
                  'Symphony of the Sea（700,000ドンから）、Seawalker（1,250,000ドンから）、北部の VinWonders（1,050,000ドンから）、'
                  'Vinpearl Safari（950,000ドンから）、Grand World（300,000ドンから）です。料金は Sun World と Vinpearl の料金表による大人料金で、'
                  '12/2026に更新しました。チケットページで日付・プラン・人数を選び、オンラインで支払うと、ゲートでスキャンする QRコードがメールで届きます。'),
    'dm_seo': ('<h2>2026年12月のフーコック島観光チケットの料金はいくら？</h2>\n'
               '<p>2026年12月のフーコック島の大人チケットは300,000ドン（Grand World のショー「The Quintessence of Vietnam」）から1,250,000ドン'
               '（Seawalker 体験プラン）までです。身長1 m以上1.4 m未満の子どもは子ども料金で、Sun World と Vinpearl の施設では身長1 m未満の子どもは無料です。</p>\n'
               '<div class="rt-table-scroll">\n<table>\n<thead><tr><th scope="col">チケット</th><th scope="col">エリア</th><th scope="col">大人</th><th scope="col">子ども 1 m〜1.4 m未満</th></tr></thead>\n<tbody>\n'
               '<tr><td>ホントム島ケーブルカー往復</td><td>南部</td><td>850,000ドン</td><td>700,000ドン</td></tr>\n'
               '<tr><td>Symphony of the Sea（観覧席）</td><td>南部</td><td>700,000ドン</td><td>700,000ドン</td></tr>\n'
               '<tr><td>Seawalker 体験プラン</td><td>南部</td><td>1,250,000ドン</td><td>1,250,000ドン（4歳から）</td></tr>\n'
               '<tr><td>VinWonders フーコック</td><td>北部</td><td>1,050,000ドン</td><td>800,000ドン</td></tr>\n'
               '<tr><td>Vinpearl Safari</td><td>北部</td><td>950,000ドン</td><td>710,000ドン</td></tr>\n'
               '<tr><td>Grand World：ショー「The Quintessence of Vietnam」</td><td>北部</td><td>300,000ドン</td><td>230,000ドン</td></tr>\n'
               '</tbody>\n</table>\n</div>\n'
               '<p class="rt-src">出典：Rooty Trip 料金表（Sun World は01/01/2026と08/11/2026から適用、Vinpearl・Grand World は01/10/2026から、'
               'Seawalker は提供会社の料金表）、04/12/2026に商品ページと照合。</p>\n'
               '<h3>フーコック島南部で1日過ごすならどのチケット？</h3>\n'
               '<p>南部で過ごす1日なら、午前にホントム島ケーブルカーに乗り、午後の便（15:30〜17:30）で Anh Duong 駅に戻り、19:30から Sunset Town で '
               'Symphony of the Sea を観るのが一番です。ケーブルカーと Symphony のチケットにはどちらもキスブリッジ（Kiss Bridge）入場券が付きます。'
               '通常チケットでキスブリッジに入れるのは07:00から17:30前まで、または20:15以降なので、夕日は Sunset Town のビーチで眺めてください。</p>\n'
               '<h3>フーコック島北部で1日過ごすならどのチケット？</h3>\n'
               '<p>北部では、小さな子ども連れの家族は午前に Vinpearl Safari（営業 09:00〜16:00）、午後に VinWonders へ行くことが多く、'
               'VinWonders + Safari 1日コンボは大人1,500,000ドンです。夜は同じ Ganh Dau エリアの Grand World に立ち寄り、'
               'ショー「The Quintessence of Vietnam」や Venice River のゴンドラを楽しめます。</p>'),
    'dm_faq': [
        {'hoi': 'Rooty Trip で予約した観光チケットはどうやって受け取りますか？',
         'dap': ('お支払い後、Rooty Trip から QRコードがメールで届きます。スマートフォンで QRコードを提示してゲートでスキャンするだけで、紙のチケットは不要です。'
                 'コードが届かない場合は、電話または Zalo・WhatsApp 088.606.8886（毎日08:00〜22:00）までご連絡ください。')},
        {'hoi': '子どもは身長何センチからチケットが必要ですか？',
         'dap': ('Sun World と Vinpearl の施設では、身長1 m未満の子どもは無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金です。'
                 'Seawalker は全員同一料金で、4歳以上の子どものみ参加できます。')},
        {'hoi': '購入したチケットは日付変更や返金ができますか？',
         'dap': ('ホントム島ケーブルカーのチケットは購入後の返金・キャンセル・変更ができません。天候や不可抗力で Sun World が運休した場合は、'
                 '別の日を選ぶか返金を申し込めます。各チケットの条件は、そのチケットページの「運営情報と規定」に記載しています。')},
        {'hoi': 'シニア料金はありますか？',
         'dap': ('VinWonders、Vinpearl Safari、Grand World にはシニア料金があります（60歳以上、ゲートで身分証明書またはパスポートを提示）。'
                 '入場チケットのシニア料金は子ども料金と同じです。現在の Sun World 料金表には、ホントム島ケーブルカーと Symphony of the Sea の'
                 'シニア料金はありません。')},
    ],
    'dm_ck': [
        {'tieu_de': '提供会社の料金表どおりの料金', 'mo_ta': 'チケット料金は Sun World、Vinpearl、Seawalker 提供会社の料金表に基づき、適用開始日を明記しています。'},
        {'tieu_de': 'QRコードをメールでお届け', 'mo_ta': 'オンラインで支払い、メールで届く QRコードをゲートでスキャン。印刷は不要です。'},
        {'tieu_de': '毎日08:00〜22:00サポート', 'mo_ta': 'ホットライン・Zalo・WhatsApp 088.606.8886 · メール cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc'},
    ],
}

VE = {
    82072: HON_THOM,
    82076: VINWONDERS,
    82073: SAFARI,
    82068: SYMPHONY,
    82071: GRAND_WORLD,
    81657: DANH_MUC,
}

UI = {
    'Tóm tắt đơn hàng': 'ご注文内容',
    'Ngày: {d}': '日付：{d}',
    'Chưa chọn ngày': '日付未選択',
    'Cáp treo Hòn Thơm ({n})': 'ホントム・ロープウェイ（{n}）',
    'Công viên chủ đề & Safari ({n})': 'テーマパーク・サファリ（{n}）',
    'Show & pháo hoa ({n})': 'ショー・花火（{n}）',
    'Biển & check-in ({n})': '海・フォトスポット（{n}）',
    'Đại lý chính thức Sun Group & Vingroup': 'Sun Group・Vingroup 公式代理店',
    'Loại vé đang bán': '販売中のチケット',
    'Nhận vé qua email': 'チケットはメールでお届け',
    'Giá cập nhật': '料金更新',
    'Khu vực': 'エリア',
    'Loại hình': '種類',
    'Từ khóa': 'キーワード',
    'Tất cả ({n} vé)': 'すべて（{n}件）',
    'Nam Đảo ({n})': '南部（{n}）',
    'Bắc Đảo ({n})': '北部（{n}）',
    'Show buổi tối ({n})': '夜のショー（{n}）',
    'Tất cả loại vé': 'すべてのチケット種類',
    'VD: Hòn Thơm, Safari': '例：ホントム、サファリ',
    'Tìm vé ngay →': 'チケットを探す →',
    'Vé Nam Đảo': '南部のチケット',
    'Vé Bắc Đảo': '北部のチケット',
    'Bắc đảo': '北部',
    'Nam đảo': '南部',
    'Chỉ từ': '料金',
    'Liên hệ': 'お問い合わせ',
    'Xem chi tiết →': '詳細を見る →',
    'Ảnh banner {n}': 'バナー画像 {n}',
    'Trang chủ': 'ホーム',
    'Vé tham quan': '観光チケット',
    'Tìm tên vé: Hòn Thơm, Safari, Seawalker…': 'チケット名で検索：ホントム島、Safari、Seawalker…',
    'Tìm theo tên vé': 'チケット名で検索',
    'Lọc theo khu vực': 'エリアで絞り込み',
    'Tất cả': 'すべて',
    'Show tối': 'ナイトショー',
    'Sắp xếp': '並べ替え',
    'Sắp xếp: Mặc định': '並べ替え：標準',
    'Giá: thấp đến cao': '料金：安い順',
    'Giá: cao đến thấp': '料金：高い順',
    'Hiển thị {a} / {b} vé': '{b}件中{a}件を表示',
    'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.': '該当するチケットがありません。絞り込みを解除するか、別の名前で検索してください。',
    'Câu hỏi thường gặp về vé tham quan Phú Quốc': 'フーコック島観光チケットのよくある質問',
    'Cam kết của Rooty Trip': 'Rooty Trip のお約束',
    'Cẩm nang Phú Quốc nên đọc trước khi đi': '出発前に読みたいフーコック島ガイド',
    'Giờ hoạt động / lịch chạy': '営業時間・運行スケジュール',
    'Trẻ em và đối tượng': '子ども・対象者',
    'Hoàn, huỷ và đổi vé': '返金・キャンセル・変更',
    'Bớt 1 {x}': '{x}を1人減らす',
    'Thêm 1 {x}': '{x}を1人追加',
    'Người lớn (từ 1,4 m)': '大人（身長1.4 m以上）',
    'Trẻ em (1 m – dưới 1,4 m)': '子ども（1 m〜1.4 m未満）',
    'Người cao tuổi': 'シニア',
    'Dưới 1 m: miễn phí': '1 m未満：無料',
    'Cao tuổi: {x}': 'シニア：{x}',
    'Trẻ em: {x}': '子ども：{x}',
    'Bao gồm': '含まれるもの',
    'Không bao gồm': '含まれないもの',
    'Cách sử dụng vé': 'チケットの使い方',
    'Thông tin vận hành & quy định': '運営情報と規定',
    'Chi tiết gói ▾': 'プラン詳細 ▾',
    'Thu gọn ▴': '閉じる ▴',
    'Giá thay đổi theo ngày': '料金は日付により異なります',
    'Bán: {x}': '販売：{x}',
    'Chọn gói': '選択',
    'Đang chọn ✓': '選択中 ✓',
    'Ngày sử dụng vé': '利用日',
    'Chọn ngày sử dụng': '利用日を選択',
    'Hôm nay': '今日',
    'Ngày mai': '明日',
    'Chưa chọn ngày sử dụng.': '利用日が選択されていません。',
    'Số lượng khách': '人数',
    ' / vé': ' / 枚',
    ' / vé · dưới 1 m miễn phí': ' / 枚 · 身長1 m未満は無料',
    'Họ và tên khách đặt': '氏名',
    'Họ và tên khách đặt *': '氏名 *',
    'Số điện thoại nhận vé': '電話番号',
    'Số điện thoại / Zalo *': '電話番号 / WhatsApp *',
    'Email nhận vé điện tử QR': 'QR電子チケットの受け取り用メール',
    'Email nhận vé QR *': 'QRチケット受け取り用メール *',
    'Tổng tiền thanh toán:': '合計：',
    'Thanh toán ngay': '今すぐ支払う',
    'Dữ liệu sẽ gửi:': '送信するデータ：',
    'Ảnh trước': '前の画像',
    'Ảnh sau': '次の画像',
    'Chọn ảnh': '画像を選択',
    'Xem ảnh': '画像ビューア',
    'Đóng ảnh': '画像を閉じる',
    'Điểm nổi bật trải nghiệm': '体験のハイライト',
    'Giá từ': '料金',
    'Chọn gói vé & Đặt ngay ▾': 'プランを選んで予約 ▾',
    'Chọn gói {x}': '{x}のプランを選択',
    'Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.': '「プラン詳細」で内容を確認し、「選択」で利用日と人数を選んでください。',
    'Câu hỏi thường gặp về {x}': '{x}のよくある質問',
    'T2': '月',
    'T3': '火',
    'T4': '水',
    'T5': '木',
    'T6': '金',
    'T7': '土',
    'CN': '日',
    'Xác nhận thông tin': '次へ',
    'Nhập thông tin để hoàn tất đặt tour': '予約を完了するために情報を入力してください',
    'Thông tin đặt tour': '予約情報',
    'Người lớn': '大人',
    'Trẻ em': '子ども',
    'Tổng phụ thu': '追加料金合計',
    'Ngày khởi hành': '利用日',
    'Loại tour': 'プラン',
    'Tổng tiền': '合計',
    'Chủ nhật': '日曜日',
    'Thứ 2': '月曜日',
    'Thứ 3': '火曜日',
    'Thứ 4': '水曜日',
    'Thứ 5': '木曜日',
    'Thứ 6': '金曜日',
    'Thứ 7': '土曜日',
    'Vé này cần đặt trước': 'このチケットの予約は',
    ' {n} ngày': ' {n}日前まで',
    ', chốt {g} hằng ngày': '、毎日{g}締切（ベトナム時間）',
    '. Ngày sớm nhất: {d}.': '。最短利用日：{d}。',
    'Sớm nhất {d}': '最短 {d}',
    '{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.': 'このプランは{w}は販売していません（販売日：{t}）。別の日付を選んでください。',
    'Ngày sử dụng: {w}, {d}': '利用日：{w}、{d}',
    ' · giá áp dụng {k}': ' · 料金適用 {k}',
    'từ {d}': '{d}から',
    'Chọn ngày sử dụng trước': '先に利用日を選択してください',
    'Đang chuyển sang trang thanh toán…': 'お支払いページへ移動しています…',
    'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.': '下の認証を完了してください。自動的にお支払いページへ移動します。',
    'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.': '予約情報を送信できませんでした。開いたフォームの各項目をご確認ください。',
    'Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.': '予約を作成できませんでした。「今すぐ支払う」をもう一度押すか、+84 886 068 886 にお電話 / WhatsApp ください。Rooty Trip がお席を確保します。',
    'Gói không bán vào ngày đã chọn': '選択した日には販売していません',
    "Chọn cách thanh toán": "お支払い方法を選択",
    "Thẻ qua OnePay": "OnePay カード決済",
    "+3% phí thanh toán": "+3% 決済手数料",
    "ATM nội địa": "ベトナム ATM カード",
    "Chuyển khoản ngân hàng": "銀行振込",
    "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "VietQR をスキャン。Rooty Trip が入金を確認後に確定します。",
    "Phí thanh toán OnePay (3%)": "OnePay 決済手数料 (3%)",
    "Chọn ngày từ {a} đến {b}.": "{a}〜{b} の日付を選択してください。",
}
