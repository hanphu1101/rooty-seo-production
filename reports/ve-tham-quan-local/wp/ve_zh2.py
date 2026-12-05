"""Bản tiếng Trung giản thể (zh-hans), đợt 2 — dịch từ bản tiếng Việt (vn_nguon2.json), 05/12/2026.

ID bản ZH (WPML): Kiss of the Sea 68720 (VN 68718); Cầu Hôn / Kiss Bridge 70460 (VN 34829).
Sanato (VN 2448) chưa có bản ZH → bỏ.
Gói ZH: «ten_goi» = tên gói theme bản ZH (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


QR_EMAIL = '付款后通过电子邮件接收二维码'

# ---------------------------------------------------------------- Kiss of the Sea (68718 → 68720)
KISS_OF_THE_SEA = {
    'the_tieu_de': 'Kiss of the Sea（海之吻）演出',
    'thoi_gian': '晚上',
    'the_loai': '音乐喷泉、激光与烟花秀',
    'the_goc': '夜间演出',
    'the_nhan': '约 4 分钟烟花压轴\n双人套票赠送接吻桥（Kiss Bridge）门票',
    'the_tick': '21:00–21:30 在 Sunset Town 上演，周二停演',
    'tim': '富国岛 Kiss of the Sea 海之吻 门票 Kiss The Stars 音乐喷泉 烟花 Sunset Town',
    'noi_bat': ('**音乐喷泉、激光、火焰和投影**，以 Sunset Town 夜海为背景。\n'
                '**烟花压轴**约 4 分钟，自 21/06/2026 起恢复。\n'
                '**讲述爱情与大海的故事**，在接吻桥（Kiss Bridge）旁的露天舞台上演。\n'
                '**每晚 21:00–21:30 上演，周二停演**；建议 20:30 前到场。\n'
                '**双人套票赠送接吻桥（Kiss Bridge）门票**。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛南部 An Thoi，日落小镇（Sunset Town）',
    'tra_loi': ('<p>Kiss of the Sea 门票每人 800,000 越南盾，身高 1 米及以上儿童与成人同价，身高 1 米以下儿童免费。'
                '演出每晚 21:00–21:30 在 Sunset Town（富国岛南部）上演，周二除外，结合音乐喷泉、激光、火焰和投影，并以约 4 分钟的烟花压轴。'
                '双人套票 1,600,000 越南盾，赠送接吻桥（Kiss Bridge）门票。</p>'),
    'thong_so': [
        {'icon': '⏰', 'nhan': '演出时间', 'gia_tri': '21:00–21:30，周二停演'},
        {'icon': '🎆', 'nhan': '烟花', 'gia_tri': '演出最后约 4 分钟'},
        {'icon': '📏', 'nhan': '儿童', 'gia_tri': '1 米以下免费'},
        {'icon': '🎫', 'nhan': '二维码门票', 'gia_tri': '通过电子邮件接收，闸口扫码'},
    ],
    'goi': [
        {'ten_goi': 'Kiss of the Sea 演出门票', 'goc': 'Kiss of the sea',
         'tieu_de': 'Kiss of the Sea 门票', 'nhan': '单人票',
         'mo_ta': 'Kiss of the Sea 演出门票，21:00–21:30 在 Sunset Town 上演，按人购买。',
         'bao_gom': ul('所选日期的 Kiss of the Sea 演出门票', '演出区工作人员指引检票口和座位区'),
         'khong_bao_gom': ul('接送', '活动以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '请在 20:30 前到场检票并就座', '周二停演：请选择其他日期'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of the Sea 双人套票（2 张门票）', 'goc': 'Vé Combo Kiss Of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea 双人套票（2 张）', 'nhan': '每人 800,000 越南盾，赠送接吻桥门票',
         'mo_ta': '2 张 Kiss of the Sea 演出门票套票价格 1,600,000 越南盾，赠送接吻桥（Kiss Bridge）门票。',
         'bao_gom': ul('2 张 Kiss of the Sea 演出门票', '接吻桥（Kiss Bridge）门票', '演出区工作人员指引检票口和座位区'),
         'khong_bao_gom': ul('接送', '活动以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '请在 20:30 前到场检票并就座', '接吻桥门票可在 07:00 至 17:30 前或 20:15 后入场'),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 Sun World – Sunset Town 价目表，自 08/11/2026 起适用。',
    'faq': [
        {'hoi': 'Kiss of the Sea 门票多少钱？',
         'dap': ('Kiss of the Sea 门票每人 800,000 越南盾，身高 1 米及以上儿童与成人同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。'
                 '双人套票 1,600,000 越南盾，并赠送接吻桥（Kiss Bridge）门票。')},
        {'hoi': 'Kiss of the Sea 几点开演？',
         'dap': 'Kiss of the Sea 每晚 21:00–21:30 上演，周二停演。建议 20:30 前到场，以便检票、就座并选个好视角。'},
        {'hoi': 'Kiss of the Sea 有烟花吗？',
         'dap': '有。自 21/06/2026 起，Kiss of the Sea 以约 4 分钟的烟花压轴，直至 Sun World 发布新通知。'},
        {'hoi': '在哪里看 Kiss of the Sea？',
         'dap': ('Kiss of the Sea 在富国岛南部的日落小镇（Sunset Town）上演。游客在亲吻广场（Quang truong Nu Hon）的看台入口检票；'
                 '工作人员会按票种指引正确的入口和座位区。')},
        {'hoi': '一个晚上能同时看 Symphony of the Sea 和 Kiss of the Sea 吗？',
         'dap': ('可以。Symphony of the Sea 19:30–20:05 上演，Kiss of the Sea 21:00–21:30 上演，都在 Sunset Town。'
                 'Rooty Trip 有包含两场演出的双演出套餐，可在 Symphony of the Sea 门票页面预订。')},
        {'hoi': 'Kiss of the Sea 门票取消可以退款吗？',
         'dap': '提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。如演出因恶劣天气延期，可改期观看或全额退款。'},
    ],
    'vh_gio': ul(
        '<strong>Kiss of the Sea：</strong>21:00–21:30，周二停演。',
        '<strong>烟花：</strong>自 21/06/2026 起，演出以约 4 分钟的烟花压轴（直至有新通知）。',
        '<strong>检票：</strong>请在 20:30 前到达 Sunset Town 亲吻广场（Quang truong Nu Hon）的看台入口。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米及以上按成人计价。'),
    'vh_hoan_huy': ul('<strong>取消：</strong>提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。',
                      '<strong>恶劣天气：</strong>演出可能暂时延期；可改期观看，如无法重新安排则全额退款。'),
}

# ---------------------------------------------------------------- Cầu Hôn / Kiss Bridge (34829 → 70460)
KISS_BRIDGE = {
    'the_tieu_de': '富国岛接吻桥（Kiss Bridge）',
    'thoi_gian': '07:00–17:30 · 20:15 后',
    'the_loai': '海上打卡桥',
    'the_goc': 'Sunset Town 地标',
    'the_nhan': '身高 1 米以下儿童免费\nSymphony 演出门票已含接吻桥门票',
    'the_tick': '桥上最佳时段 16:00–17:30',
    'tim': '富国岛接吻桥门票 Kiss Bridge Sunset Town 日落小镇',
    'noi_bat': ('**两段桥身相近却不相连**，相距 50 厘米，由意大利建筑师 Marco Casamonti 根据牛郎织女的传说设计。\n'
                '**桥上拍照最佳时段：16:00–17:30。**\n'
                '**在 Sunset Town 海滩看日落**：普通门票游客 17:30 会被请离桥面。\n'
                '**晚上 20:15 重新开放**；21:45 至 23:00 可从桥的两端上桥。\n'
                '**Symphony of the Sea 演出门票已含接吻桥门票**，无需另买。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛南部 An Thoi，日落小镇（Sunset Town）',
    'tra_loi': ('<p>富国岛接吻桥（Kiss Bridge）门票每人 100,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。'
                '门票可在 07:00 至 17:30 前或 20:15 后上桥。普通门票游客 17:30 会被请离桥面，所以桥上最佳时段是 16:00–17:30，'
                '日落请在 Sunset Town 海滩观赏。</p>'),
    'thong_so': [
        {'icon': '🕖', 'nhan': '上桥时间', 'gia_tri': '07:00–17:30 · 20:15 后'},
        {'icon': '📸', 'nhan': '桥上最佳时段', 'gia_tri': '16:00–17:30'},
        {'icon': '📏', 'nhan': '儿童', 'gia_tri': '1 米以下免费'},
        {'icon': '🎁', 'nhan': '演出门票附赠', 'gia_tri': 'Symphony of the Sea 门票已含接吻桥门票'},
    ],
    'nhan_nl': '每位游客（身高 1 米及以上）',
    'ghi_chu_gia': '成人与 1 米及以上儿童同价；1 米以下免费',
    'goi': [
        {'ten_goi': '07:00至17:30前，或20:15后入场', 'goc': 'Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15',
         'tieu_de': '富国岛接吻桥（Kiss Bridge）门票', 'nhan': '统一价 100,000 越南盾',
         'mo_ta': 'Sunset Town 接吻桥门票，07:00 至 17:30 前或 20:15 后入场。',
         'bao_gom': ul('所选日期的接吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('前往 Sunset Town 的交通', '餐饮及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '07:00 至 17:30 前上桥，或 20:15 起从北侧入口上桥',
                         '普通门票游客 17:30 会被请离桥面：建议 16:00 左右上桥，在 Sunset Town 海滩看日落'),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 Sun World – Sunset Town 价目表，自 08/11/2026 起适用。',
    'faq': [
        {'hoi': '富国岛接吻桥门票多少钱？',
         'dap': '接吻桥（Kiss Bridge）门票每人 100,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。'},
        {'hoi': '富国岛接吻桥几点开放？',
         'dap': '接吻桥 07:00 至 17:30 前接待游客，17:30–20:15 暂停，20:15 起从北侧入口重新开放。21:45 至 23:00 可从桥的两端上桥。'},
        {'hoi': '可以站在接吻桥上看日落吗？',
         'dap': '普通门票不行：游客 17:30 会被请离桥面。建议 16:00–17:30 上桥拍照，然后到 Sunset Town 海滩看日落。'},
        {'hoi': '买了 Symphony of the Sea 门票还需要另买接吻桥门票吗？',
         'dap': '不需要。Symphony of the Sea 演出门票已含接吻桥门票；Kiss of the Sea 双人套票也赠送接吻桥门票。'},
        {'hoi': '怎么去富国岛接吻桥？',
         'dap': ('从 Duong Dong 骑摩托车沿 Bao 路（DT 975）向南行驶约 22 公里到 Sunset Town。'
                 'Sun World 免费巴士在 Tran Hung Dao 路（Duong Dong）和 Novotel 区域（Bao 路）接客；'
                 '从 Duong Dong 乘出租车或 Grab 单程约 300,000–500,000 越南盾。')},
    ],
    'vh_gio': ul(
        '<strong>参观时间：</strong>07:00 至 17:30 前；17:30–20:15 暂停接待；20:15 起从接吻桥北侧入口重新开放。',
        '<strong>21:45 至 23:00</strong>可从桥的两端上桥。',
        '<strong>桥上最佳时段：</strong>16:00–17:30；普通门票游客 17:30 会被请离桥面，请在 Sunset Town 海滩看日落。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米及以上与成人同价。'),
}

VE = {
    68720: KISS_OF_THE_SEA,
    70460: KISS_BRIDGE,
}
