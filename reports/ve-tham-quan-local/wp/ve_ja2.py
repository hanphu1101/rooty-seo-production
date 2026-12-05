"""Bản tiếng Nhật (ja) — vé Kiss of the Sea (VN 68718 → JA 82067), dịch từ vn_nguon2.json, 05/12/2026.

Cùng quy ước với ve_ja.py. Cầu Hôn và Sanato chưa có bản JA → bỏ.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


KISS_OF_THE_SEA = {
    'the_tieu_de': 'Kiss of the Sea ショー',
    'thoi_gian': '夜',
    'the_loai': '噴水・レーザー・花火ショー',
    'the_goc': 'ナイトショー',
    'the_nhan': 'フィナーレに約4分間の花火\n2名分コンボはキスブリッジ（Kiss Bridge）入場券付き',
    'the_tick': '21:00〜21:30 上演（Sunset Town）、火曜休演',
    'tim': 'キス・オブ・ザ・シー 噴水ショー 花火 チケット Kiss of the Sea Kiss The Stars Sunset Town',
    'noi_bat': ('**噴水、レーザー、炎、プロジェクション**：Sunset Town の夜の海を背景に繰り広げられます。\n'
                '**フィナーレの花火**は約4分間。21/06/2026から再開されました。\n'
                '**愛と海の物語**：キスブリッジ（Kiss Bridge）のそばの屋外ステージで上演されます。\n'
                '**毎晩21:00〜21:30、火曜休演**：20:30前の到着がおすすめです。\n'
                '**2名分コンボはキスブリッジ入場券付き**。'),
    'diem_chu': 'Tripadvisor 口コミ610件',
    'dia_diem': 'Sunset Town（An Thoi・フーコック島南部）',
    'tra_loi': ('<p>Kiss of the Sea のチケットは1人800,000ドンで、身長1 m以上の子どもは大人と同料金、身長1 m未満の子どもは無料です。'
                'ショーは火曜を除く毎晩21:00〜21:30に Sunset Town（フーコック島南部）で上演され、噴水、レーザー、炎、プロジェクションを組み合わせ、'
                '最後は約4分間の花火で締めくくります。2名分コンボは1,600,000ドンで、キスブリッジ（Kiss Bridge）入場券が付きます。</p>'),
    'thong_so': [
        {'icon': '⏰', 'nhan': '上演時間', 'gia_tri': '21:00〜21:30、火曜休演'},
        {'icon': '🎆', 'nhan': '花火', 'gia_tri': 'ショーの最後の約4分間'},
        {'icon': '📏', 'nhan': '子ども', 'gia_tri': '身長1 m未満は無料'},
        {'icon': '🎫', 'nhan': 'QRチケット', 'gia_tri': 'メールで受け取り、ゲートでスキャン'},
    ],
    'goi': [
        {'ten_goi': 'キス・オブ・ザ・シー', 'goc': 'Kiss of the sea',
         'tieu_de': 'Kiss of the Sea チケット', 'nhan': '1名分',
         'mo_ta': 'Sunset Town で21:00〜21:30に上演される Kiss of the Sea の観覧チケット。1人ずつ購入できます。',
         'bao_gom': ul('選んだ日の Kiss of the Sea 観覧チケット', 'ショー会場のスタッフによる入場ゲートと座席エリアの案内'),
         'khong_bao_gom': ul('送迎', 'プログラム外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'チケット確認と着席のため20:30前にお越しください',
                         '火曜は休演のため、別の日を選んでください'),
         'van_hanh': ''},
        {'ten_goi': 'キス・オブ・ザ・シー コンボチケット（2名分）', 'goc': 'Vé Combo Kiss Of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea コンボ（2名分）', 'nhan': '1人800,000ドン、キスブリッジ入場券付き',
         'mo_ta': 'Kiss of the Sea 観覧チケット2枚のコンボで1,600,000ドン。キスブリッジ（Kiss Bridge）入場券付き。',
         'bao_gom': ul('Kiss of the Sea 観覧チケット2枚', 'キスブリッジ（Kiss Bridge）入場券',
                       'ショー会場のスタッフによる入場ゲートと座席エリアの案内'),
         'khong_bao_gom': ul('送迎', 'プログラム外の飲食、個人的な費用'),
         'cach_dung': ul('お支払い後、QRコードをメールで受け取ります', 'チケット確認と着席のため20:30前にお越しください',
                         'キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えます'),
         'van_hanh': ''},
    ],
    'goi_nguon': '料金は Sun World – Sunset Town 料金表（08/11/2026から適用）によります。',
    'faq': [
        {'hoi': 'Kiss of the Sea のチケットはいくらですか？',
         'dap': ('Kiss of the Sea のチケットは1人800,000ドンで、身長1 m以上の子どもは大人と同料金、身長1 m未満の子どもは無料です（Sun World 料金表、08/11/2026から）。'
                 '2名分コンボは1,600,000ドンで、キスブリッジ（Kiss Bridge）入場券が付きます。')},
        {'hoi': 'Kiss of the Sea は何時に上演されますか？',
         'dap': 'Kiss of the Sea は毎晩21:00〜21:30に上演され、火曜は休演です。チケット確認、着席、良い席選びのため20:30前の到着がおすすめです。'},
        {'hoi': 'Kiss of the Sea で花火は上がりますか？',
         'dap': 'はい。21/06/2026から、Kiss of the Sea は約4分間の花火でフィナーレを迎えます。Sun World から新たな告知があるまで適用されます。'},
        {'hoi': 'Kiss of the Sea はどこで観られますか？',
         'dap': ('Kiss of the Sea はフーコック島南部の Sunset Town で上演されます。チケット確認は Kiss Square（Quang truong Nu Hon）の観覧席ゲートで行い、'
                 'スタッフがチケットの種類に応じたゲートと座席エリアを案内します。')},
        {'hoi': 'Symphony of the Sea と Kiss of the Sea を同じ夜に両方観られますか？',
         'dap': '観られます。Symphony of the Sea は19:30〜20:05、Kiss of the Sea は21:00〜21:30に、どちらも Sunset Town で上演されます。'},
        {'hoi': 'Kiss of the Sea のチケットをキャンセルすると返金されますか？',
         'dap': ('24時間前までのキャンセルは80%返金されます。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金されません。'
                 '悪天候でショーが延期された場合は、観覧日の変更または100%返金となります。')},
    ],
    'vh_gio': ul(
        '<strong>Kiss of the Sea：</strong>21:00〜21:30、火曜休演。',
        '<strong>花火：</strong>21/06/2026から、ショーのフィナーレに約4分間の花火（新たな告知があるまで）。',
        '<strong>チケット確認：</strong>20:30前に Kiss Square（Quang truong Nu Hon、Sunset Town）の観覧席ゲートへお越しください。'),
    'vh_tre_em': ul('<strong>子ども：</strong>身長1 m未満は無料、1 m以上は大人と同料金。'),
    'vh_hoan_huy': ul(
        '<strong>キャンセル：</strong>24時間前までのキャンセルは80%返金。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金なし。',
        '<strong>悪天候：</strong>ショーが延期になる場合があります。観覧日の変更、または振替できない場合は100%返金。'),
}

VE = {82067: KISS_OF_THE_SEA}
