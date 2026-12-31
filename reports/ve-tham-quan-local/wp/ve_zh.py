"""Bản tiếng Trung giản thể (zh-hans) cho trang vé mới — dịch từ bản tiếng Việt (vn_nguon.json), 05/12/2026.

Bản dịch chỉ chứa CHỮ. Ảnh, giá, lịch, ngày bán, hạn đặt, danh sách vé lấy từ bản tiếng Việt.
ID bản ZH (WPML): trang danh mục 64814 (/zh-hans/tickets/); Hòn Thơm 66216; VinWonders 66437; Safari 66370;
Symphony 66337; Grand World 66498; Seawalker 66531.
Gói ZH: «ten_goi» = tên gói theme bản ZH (chép y hệt); «goc» = tên gói bản tiếng Việt để lấy giá.
Dòng có [CẦN KIỂM CHỨNG] ở bản Việt đã bỏ hẳn.
Bản dịch do AI dịch, chờ chị Hân / đội Rooty duyệt trước khi bật cho khách.
"""


def ul(*items):
    return '<ul>\n' + '\n'.join('<li>' + i + '</li>' for i in items) + '\n</ul>'


QR_EMAIL = '付款后通过电子邮件接收二维码'

# ---------------------------------------------------------------- Hòn Thơm (558 → 66216)
HON_THOM = {
    'the_tieu_de': 'Hon Thom 往返缆车',
    'thoi_gian': '半天',
    'the_loai': '缆车与水上乐园',
    'the_goc': '热销',
    'the_nhan': '赠送亲吻桥（Kiss Bridge）门票\n含 Aquatopia 与 Exotica Park\n赠送 1 份饮品',
    'the_tick': '缆车每天 3 个班次，单程 15–30 分钟',
    'tim': '富国岛 Hon Thom 缆车票 Sun World Aquatopia Exotica',
    'noi_bat': ('**在缆车车厢里欣赏 An Thoi 海景**，缆车往返于 Anh Duong 站与 Hon Thom 岛之间，单程约 15–30 分钟。\n'
                '**畅玩 Hon Thom 岛上的 Aquatopia 水上乐园和 Exotica Park**，已含在门票内。\n'
                '**赠送 Sunset Town 亲吻桥（Kiss Bridge）门票**，以及 **1 份 Sun KraftBeer 啤酒**或其他饮品 1 份。\n'
                '**付款后通过电子邮件接收二维码**，在 Anh Duong 站闸口扫码即可，无需打印门票。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛 An Thoi，Anh Duong 站',
    'tra_loi': ('<p>Hon Thom 往返缆车票成人 850,000 越南盾，儿童（身高 1 米至 1.4 米以下）700,000 越南盾，身高 1 米以下儿童免费。'
                '门票包含从 Anh Duong 站（An Thoi）往返 Hon Thom 岛的缆车、Aquatopia 水上乐园和 Exotica Park 门票，'
                '并赠送亲吻桥（Kiss Bridge）门票和 1 份饮品。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '游玩时长', 'gia_tri': '半天'},
        {'icon': '🎫', 'nhan': '二维码门票', 'gia_tri': '通过电子邮件接收，闸口扫码'},
        {'icon': '📏', 'nhan': '儿童规定', 'gia_tri': '1 米以下免费 · 1 米至 1.4 米以下购买儿童票'},
        {'icon': '🚡', 'nhan': '缆车时刻', 'gia_tri': '每天 3 个班次，单程 15–30 分钟'},
    ],
    'goi': [
        {'ten_goi': '往返缆车票', 'goc': 'Vé cáp treo 2 chiều',
         'tieu_de': 'Hon Thom 往返缆车票', 'nhan': '最多人选择',
         'mo_ta': '往返缆车 + Aquatopia + Exotica Park + 赠送亲吻桥（Kiss Bridge）门票和 1 份饮品。',
         'bao_gom': ul('Anh Duong 站 – Hon Thom 往返缆车', 'Aquatopia 水上乐园和 Exotica Park 门票',
                       '赠送亲吻桥（Kiss Bridge）门票，以及 1 份 Sun KraftBeer 啤酒或其他饮品 1 份'),
         'khong_bao_gom': ul('Mango 餐厅午餐自助餐', '前往 Anh Duong 站的交通及岛上交通', '餐饮及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '在 Anh Duong 站闸口扫码，乘坐 09:30–11:30 或 13:30–14:00 班次',
                         '保留二维码，返程时在 Hon Thom 站扫码'),
         'van_hanh': ''},
        {'ten_goi': '往返缆车票 + 自助午餐', 'goc': 'Vé cáp treo 2 chiều và Buffet trưa',
         'tieu_de': 'Hon Thom 往返缆车 + Mango 自助午餐套票', 'nhan': '比单独购买便宜 90,000 越南盾',
         'mo_ta': '往返缆车 + Aquatopia + Exotica Park + Mango 自助午餐（11:00–14:30）+ 赠送亲吻桥（Kiss Bridge）门票。',
         'bao_gom': ul('Anh Duong 站 – Hon Thom 往返缆车', 'Aquatopia 和 Exotica Park 门票', 'Mango 餐厅自助午餐（11:00–14:30）',
                       '赠送亲吻桥（Kiss Bridge）门票，以及 1 份 Sun KraftBeer 啤酒或其他饮品 1 份'),
         'khong_bao_gom': ul('前往 Anh Duong 站的交通及岛上交通', '额外点的饮品及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '在 Anh Duong 站闸口扫码；建议乘坐上午 09:30–11:30 班次，以便赶上自助餐',
                         '在 Mango 餐厅出示二维码，并保留二维码用于返程扫码'),
         'van_hanh': ''},
    ],
    'goi_nguon': ('标价依据 Sun World 价目表：缆车自 01/01/2026 起适用，Mango 自助餐单买自 13/11/2026 起适用。'
                  '运营时间和规定依据 rootytrip.com 产品页面，核对日期 04/12/2026。'),
    'faq': [
        {'hoi': 'Hon Thom 缆车票多少钱？',
         'dap': ('Hon Thom 往返缆车票成人 850,000 越南盾，身高 1 米至 1.4 米以下儿童 700,000 越南盾（Sun World 价目表，自 01/01/2026 起适用）。'
                 '往返缆车含 Mango 自助午餐的套票成人 1,150,000 越南盾，儿童 900,000 越南盾。')},
        {'hoi': 'Hon Thom 缆车票包含 Aquatopia 水上乐园吗？',
         'dap': '包含。两种缆车套餐都包含 Hon Thom 岛上 Aquatopia 水上乐园和 Exotica Park 的门票。'},
        {'hoi': 'Hon Thom 缆车每天有几个班次？',
         'dap': ('Hon Thom 缆车每天在 Anh Duong 站（An Thoi）与 Hon Thom 岛之间运行 3 个班次：上午 09:30–11:30、'
                 '中午 13:30–14:00 和下午 15:30–17:30。单程约 15–30 分钟。')},
        {'hoi': 'Hon Thom 缆车票可以退票、取消或改期吗？',
         'dap': ('不可以。付款后，Hon Thom 缆车票不能更换票种或使用日期，取消收取 100% 费用。'
                 '如果 Sun World 因天气或故障等不可抗力取消运营，您可以改选其他日期或申请退款。')},
        {'hoi': 'Hon Thom 缆车应该坐哪个班次？',
         'dap': ('建议乘坐上午班次（09:30–11:30），这样有足够时间玩 Aquatopia、Exotica Park 和吃午餐，再乘下午班次（15:30–17:30）返回。'
                 '赠送的亲吻桥（Kiss Bridge）门票可在 17:30 前或 20:15 后使用，若想当天上桥，请乘下午较早的班次返回。')},
        {'hoi': 'Hon Thom 缆车站在哪里？',
         'dap': ('Hon Thom 缆车的出发站是 Anh Duong 站，位于富国岛南部 An Thoi 的 Sunset Town 区域。'
                 '门票不含前往缆车站的接送。')},
    ],
    'vh_gio': ul(
        '<strong>缆车</strong>每天 3 个班次：上午 09:30–11:30，中午 13:30–14:00，下午 15:30–17:30；单程约 15–30 分钟。',
        '<strong>岛上：</strong>Aquatopia 10:00–16:45，Exotica Park 09:30–16:45，海滩 09:30–16:00，Mango 自助餐 11:00–14:30。',
        '<strong>亲吻桥（Kiss Bridge）门票</strong>（Sunset Town）：07:00 至 17:30 前入场，或 20:15 后入场。',
        '<strong>禁止带入车厢：</strong>长度超过 80 厘米或重量超过 30 公斤的行李、动物、违禁品、武器、气味浓烈或冷冻的食品、化学品、易燃易爆物品。',
        '<strong>Mango 自助餐</strong>在 Hon Thom 岛上供应，时间 11:00–14:30。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。'),
    'vh_hoan_huy': ul('<strong>退票、取消、改期：</strong>预订时全额付款；付款后不能更换票种或日期；取消收取 100% 费用；付款失败全额退款。'
                      '如果 Sun World 因不可抗力（天气、故障）取消运营，您可以改选其他日期或申请退款。'),
}

# ---------------------------------------------------------------- VinWonders (1524 → 66437)
VINWONDERS = {
    'the_tieu_de': 'VinWonders 富国岛',
    'thoi_gian': '1 天',
    'the_loai': '主题乐园',
    'the_goc': '适合家庭',
    'the_nhan': '赠送 Teddy Bear Museum 泰迪熊博物馆门票\n有 VinWonders + Safari 一日联票',
    'the_tick': '开放时间 09:00–21:00，19:00 停止入园',
    'tim': '富国岛 VinWonders 主题乐园门票 VinWonders Phu Quoc',
    'noi_bat': ('**100 多项游乐设施**，从轻松项目到刺激项目，分布在 6 个园区。\n'
                '**海王宫**：海龟造型水族馆，11:00 和 14:00 有美人鱼表演。\n'
                '**水上乐园**有多条管道滑梯，已含在门票内。\n'
                '**Once 实景秀**每晚 19:00–19:20 上演。\n'
                '**单买 VinWonders 门票赠送** Grand World 的 **Teddy Bear Museum 泰迪熊博物馆门票**。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛北部 Ganh Dau，Bai Dai',
    'tra_loi': ('<p>VinWonders 富国岛门票成人 1,050,000 越南盾，身高 1 米至 1.4 米以下儿童及 60 岁以上老人 800,000 越南盾；'
                '身高 1 米以下儿童免费。门票包含各游乐园区、水上乐园和 Once 实景秀，并赠送 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票。'
                'VinWonders 开放时间 09:00–21:00，19:00 停止入园。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '开放时间', 'gia_tri': '09:00–21:00，19:00 停止入园'},
        {'icon': '🎫', 'nhan': '二维码门票', 'gia_tri': '通过电子邮件接收，闸口扫码'},
        {'icon': '📏', 'nhan': '儿童、老人', 'gia_tri': '1 米以下免费 · 60 岁以上购买老人票'},
        {'icon': '🎭', 'nhan': 'Once 实景秀', 'gia_tri': '每晚 19:00–19:20'},
    ],
    'nhan_ct': '老年人（60 岁及以上）',
    'goi': [
        {'ten_goi': 'VinWonders 富国岛门票', 'goc': 'Vé VinWonders Phú Quốc',
         'tieu_de': 'VinWonders 富国岛一日门票', 'nhan': '赠送泰迪熊博物馆门票',
         'mo_ta': 'VinWonders 入园：各游乐园区、水上乐园、水族馆和 Once 实景秀。',
         'bao_gom': ul('所选日期的 VinWonders 富国岛入园门票', '各园区游乐设施和水上乐园',
                       '观看 Once 实景秀（19:00–19:20）', '赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票'),
         'khong_bao_gom': ul('前往 VinWonders 的交通', '餐饮', '园区电瓶车（每人 80,000–100,000 越南盾）、婴儿车和遮阳伞租赁及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '在所选日期 19:00 前到 VinWonders 闸口扫码', '老年游客请携带身份证或护照'),
         'van_hanh': ''},
        {'ten_goi': 'VinWonders + Safari 一日联票', 'goc': 'Combo VinWonders + Safari 1 ngày',
         'tieu_de': 'VinWonders + Vinpearl Safari 一日联票', 'nhan': '一天玩两个乐园',
         'mo_ta': '上午游 Vinpearl Safari，下午玩 VinWonders，须在同一天使用。',
         'bao_gom': ul('Vinpearl Safari 入园门票', '同日 VinWonders 入园门票，含水上乐园和 Once 实景秀'),
         'khong_bao_gom': ul('前往两个乐园的交通', '餐饮', '园区电瓶车、喂食动物、与动物合影'),
         'cach_dung': ul(QR_EMAIL, '两个乐园须在所选日期当天使用', '建议上午去 Safari（开放 09:00–16:00），下午去 VinWonders'),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 VinWonders – Safari 价目表，自 01/10/2026 起适用。',
    'faq': [
        {'hoi': 'VinWonders 富国岛门票多少钱？',
         'dap': ('VinWonders 富国岛门票成人 1,050,000 越南盾，身高 1 米至 1.4 米以下儿童及 60 岁以上老人 800,000 越南盾，自 01/10/2026 起适用；'
                 '身高 1 米以下儿童免费。VinWonders + Safari 一日联票成人 1,500,000 越南盾，儿童及老人 1,100,000 越南盾。')},
        {'hoi': 'VinWonders 富国岛几点开门？',
         'dap': 'VinWonders 富国岛每天 09:00–21:00 开放，19:00 后停止入园。Once 实景秀 19:00–19:20 上演，想看的话请在 19:00 前入园。'},
        {'hoi': 'VinWonders 门票包含水上乐园吗？',
         'dap': '包含。VinWonders 门票包含各园区游乐设施、水上乐园和 Once 实景秀；餐饮、园区电瓶车和物品租赁另行收费。'},
        {'hoi': '一天能玩完 VinWonders 和 Safari 吗？',
         'dap': '可以，上午去 Vinpearl Safari（开放 09:00–16:00），下午再去 VinWonders。一日联票须在所选日期当天使用两个乐园。'},
    ],
    'vh_gio': ul(
        '<strong>VinWonders 开放时间：</strong>09:00–21:00，19:00 后停止入园。',
        '<strong>Once 实景秀：</strong>19:00–19:20，在神秘城堡上演；海王宫美人鱼表演 11:00 和 14:00。',
        '<strong>Safari 开放时间：</strong>09:00–16:00。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。',
                    '<strong>老年人：</strong>60 岁及以上，请携带身份证或护照在闸口出示。'),
    'vh_hoan_huy': ul('<strong>退票、取消、改期：</strong>购买后不可退票、取消或改期；如运营方因不可抗力取消，您可以改选其他日期或申请退款。'),
}

# ---------------------------------------------------------------- Vinpearl Safari (1525 → 66370)
SAFARI = {
    'the_tieu_de': 'Vinpearl Safari 富国岛',
    'thoi_gian': '半天',
    'the_loai': '半开放式野生动物园',
    'the_goc': '家庭最爱',
    'the_nhan': '赠送 Teddy Bear Museum 泰迪熊博物馆门票',
    'the_tick': '150 多种动物，乘巴士进入动物放养区',
    'tim': '富国岛野生动物园门票 Vinpearl Safari Phu Quoc',
    'noi_bat': ('**人在车中，动物自由放养**：乘专用车辆进入半开放式野生区。\n'
                '**动物表演和祖鲁舞**在 09:20、11:20 和 15:30 上演。\n'
                '**现场喂长颈鹿、大象**（每份 30,000 越南盾）。\n'
                '**Kid Zoo** 让孩子体验当一回动物饲养员。\n'
                '**单买 Safari 门票赠送** Grand World 的 **Teddy Bear Museum 泰迪熊博物馆门票**。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛北部 Ganh Dau',
    'tra_loi': ('<p>Vinpearl Safari 富国岛门票成人 950,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 710,000 越南盾；身高 1 米以下儿童免费。'
                '门票包含园内各参观点，并赠送 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票。'
                'Vinpearl Safari 开放时间 09:00–16:00，建议上午天气凉爽时前往。</p>'),
    'thong_so': [
        {'icon': '⏱️', 'nhan': '开放时间', 'gia_tri': '09:00–16:00'},
        {'icon': '🎫', 'nhan': '二维码门票', 'gia_tri': '通过电子邮件接收，闸口扫码'},
        {'icon': '📏', 'nhan': '儿童、老人', 'gia_tri': '1 米以下免费 · 60 岁以上购买老人票'},
        {'icon': '🦒', 'nhan': '动物表演', 'gia_tri': '09:20 · 11:20 · 15:30'},
    ],
    'nhan_ct': '老年人（60 岁及以上）',
    'goi': [
        {'ten_goi': '野生动物园门票', 'goc': 'Vé Safari',
         'tieu_de': 'Vinpearl Safari 富国岛门票', 'nhan': '赠送泰迪熊博物馆门票',
         'mo_ta': 'Vinpearl Safari 各参观点门票，包括半开放式野生动物区。',
         'bao_gom': ul('Vinpearl Safari 各参观点门票', '赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票'),
         'khong_bao_gom': ul('前往 Safari 的交通', '喂大象或长颈鹿（每份 30,000 越南盾）',
                             '与动物合影（每次 50,000 越南盾）、电瓶车（每人 100,000 越南盾）', '餐饮及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '在 09:00–16:00 期间到 Safari 闸口扫码'),
         'van_hanh': ''},
        {'ten_goi': '野生动物园 + VinWonders 一日套票', 'goc': 'Combo Safari + VinWonders 1 ngày',
         'tieu_de': 'Vinpearl Safari + VinWonders 一日联票', 'nhan': '一天玩两个乐园',
         'mo_ta': '上午游 Safari，下午玩 VinWonders，须在同一天使用。',
         'bao_gom': ul('Vinpearl Safari 入园门票', '同日 VinWonders 入园门票，含水上乐园和 Once 实景秀'),
         'khong_bao_gom': ul('前往两个乐园的交通', '餐饮、园区电瓶车、喂食动物'),
         'cach_dung': ul(QR_EMAIL, '两个乐园须在所选日期当天使用', '16:00 前进入 Safari，VinWonders 19:00 停止入园'),
         'van_hanh': ''},
        {'ten_goi': '富国岛野生动物园门票 + 园区电车 + 优先通道入园',
         'goc': 'Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari',
         'tieu_de': 'Safari 门票 + Zoo Tram 园区电车 + 优先通道入园', 'nhan': '少走路',
         'mo_ta': 'Safari 门票含园内 Zoo Tram 电车和优先入园通道，并赠送泰迪熊博物馆门票。',
         'bao_gom': ul('Vinpearl Safari 各参观点门票', '园内 Zoo Tram 电车', 'Safari 优先入园通道',
                       '赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票'),
         'khong_bao_gom': ul('前往 Safari 的交通', '喂食动物、与动物合影', '餐饮及其他个人消费'),
         'cach_dung': ul(QR_EMAIL, '在 Safari 闸口的优先通道扫码'),
         'van_hanh': ''},
        {'ten_goi': '富国岛夜间野生动物园门票', 'goc': 'Vé Night Safari Phú Quốc',
         'tieu_de': '富国岛夜间野生动物园（Night Safari）门票', 'nhan': '夜间',
         'mo_ta': '晚上游览 Vinpearl Safari。',
         'bao_gom': ul('所选日期的富国岛夜间野生动物园（Night Safari）门票'),
         'khong_bao_gom': ul('前往 Safari 的交通', '餐饮及其他个人消费'),
         'cach_dung': ul(QR_EMAIL),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 VinWonders – Safari 价目表，自 01/10/2026 起适用。',
    'faq': [
        {'hoi': 'Vinpearl Safari 富国岛门票多少钱？',
         'dap': ('Vinpearl Safari 门票成人 950,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 710,000 越南盾，自 01/10/2026 起适用；'
                 '身高 1 米以下儿童免费。含 Zoo Tram 电车和优先入园通道的门票成人 1,200,000 越南盾。')},
        {'hoi': 'Vinpearl Safari 几点开门？',
         'dap': 'Vinpearl Safari 每天 09:00–16:00 开放。动物表演和祖鲁舞在 09:20、11:20 和 15:30 上演。'},
        {'hoi': 'Vinpearl Safari 上午去还是下午去好？',
         'dap': '建议上午天气凉爽时去。临近中午阳光强烈，很多动物去休息，比较难看到。'},
        {'hoi': '可以带食物进 Vinpearl Safari 吗？',
         'dap': 'Vinpearl Safari 不允许携带食物入园。带小宝宝的家庭可以给宝宝带少量食物。'},
    ],
    'vh_gio': ul(
        '<strong>Safari 开放时间：</strong>09:00–16:00。',
        '<strong>动物表演和祖鲁舞：</strong>09:20、11:20 和 15:30，在正门区域。',
        '<strong>VinWonders 开放时间：</strong>09:00–21:00，19:00 后停止入园。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。',
                    '<strong>老年人：</strong>60 岁及以上，请携带身份证或护照在闸口出示。'),
    'vh_hoan_huy': ul('<strong>退票、取消、改期：</strong>购买后不可退票、取消或改期；如运营方因不可抗力取消，您可以改选其他日期或申请退款。'),
}

# ---------------------------------------------------------------- Symphony of the Sea (64149 → 66337)
SYMPHONY = {
    'the_tieu_de': 'Symphony of the Sea 演出',
    'thoi_gian': '晚上',
    'the_loai': '海上烟花秀',
    'the_goc': '夜间演出',
    'the_nhan': '赠送亲吻桥（Kiss Bridge）门票\n赠送饮品和爆米花',
    'the_tick': '主秀 19:30–20:05，在 Sunset Town 上演',
    'tim': '富国岛 Symphony of the Sea 烟花秀门票 Sunset Town',
    'noi_bat': ('**3,000 平方米舞台**，在 Sunset Town 海面上绵延 200 米。\n'
                '**14 台水上摩托和 8 台飞行踏板**与烟花、音乐和灯光同台表演。\n'
                '**主秀 19:30–20:05**，高空烟花 21:30–21:35。\n'
                '**看台票赠送亲吻桥（Kiss Bridge）门票**、1 份饮品和爆米花。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛南部 An Thoi，Sunset Town',
    'tra_loi': ('<p>Symphony of the Sea 看台票 700,000 越南盾，成人与儿童同价；身高 1 米以下儿童免费。'
                '主秀 19:30–20:05 在 Sunset Town（An Thoi）海面上演。看台票赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花；'
                '另有含自助晚餐或含 Kiss of the Sea 的观演套餐。</p>'),
    'thong_so': [
        {'icon': '🎆', 'nhan': '主秀', 'gia_tri': '每晚 19:30–20:05'},
        {'icon': '🏟️', 'nhan': '看台开放', 'gia_tri': '18:00 起，建议提前 30 分钟到场'},
        {'icon': '📏', 'nhan': '儿童', 'gia_tri': '1 米以下免费'},
        {'icon': '🎁', 'nhan': '看台票赠品', 'gia_tri': '亲吻桥（Kiss Bridge）门票 + 饮品 + 爆米花'},
    ],
    'goi': [
        {'ten_goi': 'Symphony of The Sea 演出门票', 'goc': 'Symphony of the Sea',
         'tieu_de': 'Symphony of the Sea 门票 – 看台观演', 'nhan': '赠送亲吻桥门票',
         'mo_ta': '看台座位，赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花。',
         'bao_gom': ul('Symphony of the Sea 看台观演门票', '亲吻桥（Kiss Bridge）门票', '1 份饮品和爆米花'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '看台 18:00 开放，建议提前 30 分钟到场', '亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场'),
         'van_hanh': ''},
        {'ten_goi': 'Kiss of The Sea 双人套票', 'goc': 'Combo Kiss of The Sea (2 vé)',
         'tieu_de': 'Kiss of the Sea 双人套票（2 张）', 'nhan': '每人 800,000 越南盾，按两人购买',
         'mo_ta': '套票价格 1,600,000 越南盾 / 2 人，赠送亲吻桥（Kiss Bridge）门票。',
         'bao_gom': ul('2 张 Kiss of the Sea 演出门票', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '套票按两人计算：请预订双数人数（2、4、6…）', '亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场'),
         'van_hanh': ''},
        {'ten_goi': '双演出套餐', 'goc': 'Combo 2 Show',
         'tieu_de': '双演出套餐：Symphony of the Sea + Kiss of the Sea', 'nhan': '一晚看两场演出',
         'mo_ta': '19:30 观看 Symphony of the Sea，21:00 观看 Kiss of the Sea，赠送亲吻桥（Kiss Bridge）门票。',
         'bao_gom': ul('Symphony of the Sea 门票', 'Kiss of the Sea 门票', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场'),
         'van_hanh': ''},
        {'ten_goi': 'Chill Show', 'goc': 'Chill Show Bãi Biển',
         'tieu_de': 'Chill Show – 在日落湾海滩观演', 'nhan': '含餐饮',
         'mo_ta': '在海滩上观看 Symphony of the Sea，含餐饮（F&amp;B）。',
         'bao_gom': ul('日落湾海滩的 Symphony of the Sea 观演位', '套餐内的餐饮（F&amp;B）', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '海滩区域 18:00 开放'),
         'van_hanh': ''},
        {'ten_goi': '晚餐秀（周日至周四）', 'goc': 'Dinner Show – CN đến T5',
         'tieu_de': '晚餐秀（周日至周四）', 'nhan': '自助晚餐',
         'mo_ta': 'Symphony of the Sea + 自助晚餐 + Sun Bavaria 无限畅饮。',
         'bao_gom': ul('在 Sun Bavaria 餐厅观看 Symphony of the Sea', '自助晚餐和无限畅饮', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('海边 VIP 桌附加费：4 人桌 800,000 越南盾，8 人桌 1,600,000 越南盾，16 人桌 3,200,000 越南盾',
                             '接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '仅限周日至周四使用', '自助餐供应时间 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': '晚餐秀（周五及周六）', 'goc': 'Dinner Show – T6 & T7',
         'tieu_de': '晚餐秀（周五、周六）', 'nhan': '周末自助晚餐',
         'mo_ta': 'Symphony of the Sea + 自助晚餐 + Sun Bavaria 无限畅饮。',
         'bao_gom': ul('在 Sun Bavaria 餐厅观看 Symphony of the Sea', '自助晚餐和无限畅饮', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('海边 VIP 桌附加费：4 人桌 800,000 越南盾，8 人桌 1,600,000 越南盾，16 人桌 3,200,000 越南盾',
                             '接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '仅限周五和周六使用', '自助餐供应时间 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Night Paradise', 'goc': 'Night Paradise',
         'tieu_de': 'Night Paradise：Kiss of the Sea + 自助晚餐 + Symphony of the Sea', 'nhan': '完整夜晚',
         'mo_ta': '自助晚餐、无限畅饮，同时观看 Symphony of the Sea 和 Kiss of the Sea。',
         'bao_gom': ul('观看 Symphony of the Sea', 'Kiss of the Sea 门票', '自助晚餐和无限畅饮', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL, '自助餐供应时间 18:00–21:00'),
         'van_hanh': ''},
        {'ten_goi': 'Sun Paradise 两日套餐', 'goc': 'Sun Paradise 2 ngày',
         'tieu_de': 'Sun Paradise 两日套餐', 'nhan': '两日套餐',
         'mo_ta': 'Hon Thom 往返缆车 + Mango 自助餐 + Kiss of the Sea + Symphony of the Sea + 自助晚餐。',
         'bao_gom': ul('Hon Thom 往返缆车票和 Mango 自助午餐', 'Kiss of the Sea 门票',
                       '观看 Symphony of the Sea，含自助晚餐和无限畅饮', '亲吻桥（Kiss Bridge）门票'),
         'khong_bao_gom': ul('接送', '套餐以外的餐饮和个人消费'),
         'cach_dung': ul(QR_EMAIL),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 Sun World – Sunset Town 及 Bavaria 餐厅价目表，自 08/11/2026 起适用。',
    'faq': [
        {'hoi': 'Symphony of the Sea 门票多少钱？',
         'dap': ('Symphony of the Sea 看台票 700,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。'
                 '海滩 Chill Show 800,000 越南盾，晚餐秀 1,200,000 越南盾（周日至周四）和 1,300,000 越南盾（周五、周六）。')},
        {'hoi': 'Symphony of the Sea 几点开演？',
         'dap': 'Symphony of the Sea 主秀 19:30–20:05 在 Sunset Town 海面上演，高空烟花 21:30–21:35。看台 18:00 开放。'},
        {'hoi': 'Symphony of the Sea 门票送亲吻桥门票吗？',
         'dap': ('送。看台票赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花。亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场，'
                 '所以看完演出后可以上桥。')},
        {'hoi': 'Symphony of the Sea 门票取消可以退款吗？',
         'dap': '提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。如演出因天气延期，可改期或全额退款。'},
    ],
    'vh_gio': ul(
        '<strong>主秀：</strong>19:30–20:05；高空烟花 21:30–21:35。',
        '<strong>看台和海滩</strong> 18:00 开放；Sun Bavaria 餐厅 17:00–23:00，自助餐 18:00–21:00。',
        '<strong>Kiss of the Sea：</strong>21:00–21:30，周二停演。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米及以上按成人计价（Sun Paradise 另有 1 米至 1.4 米以下儿童价）。'),
    'vh_hoan_huy': ul('<strong>取消：</strong>提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。',
                      '<strong>恶劣天气：</strong>演出可能暂时延期；可改期观看，如无法重新安排则全额退款。'),
}

# ---------------------------------------------------------------- Grand World (58845 → 66498)
GW_KHONG = ul('前往 Grand World 的交通', '园区电瓶车（每人 100,000 越南盾）', '餐饮及其他个人消费')
GRAND_WORLD = {
    'the_tieu_de': 'Grand World 富国岛',
    'thoi_gian': '半天',
    'the_loai': '夜市小镇与实景演出',
    'the_goc': '夜间演出',
    'the_nhan': 'Venice River 威尼斯河游船\nTeddy Bear Museum 泰迪熊博物馆',
    'the_tick': '晚间大型演出 20:15–21:00',
    'tim': '富国岛 Grand World 门票 The Quintessence of Vietnam Teddy Bear Museum Venice',
    'noi_bat': ('**《The Quintessence of Vietnam》演出**：晚间大型演出 20:15–21:00。\n'
                '**威尼斯运河贡多拉游船** 09:00–12:30 和 14:00–22:00。\n'
                '**Teddy Bear Museum 泰迪熊博物馆**开放时间 08:00–22:00。\n'
                '**园区开放 06:00–23:59**，15:30 起有多场街头表演。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '富国岛北部 Ganh Dau，Bai Dai',
    'tra_loi': ('<p>Grand World 富国岛《The Quintessence of Vietnam》演出门票成人 300,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 230,000 越南盾；'
                'Teddy Bear Museum 泰迪熊博物馆或贡多拉游船门票 200,000 越南盾，2–3 项服务套票 300,000–500,000 越南盾。'
                'Grand World 园区开放时间 06:00–23:59，《The Quintessence of Vietnam》大型演出 20:15–21:00。</p>'),
    'thong_so': [
        {'icon': '🕕', 'nhan': '园区', 'gia_tri': '每天 06:00–23:59'},
        {'icon': '🎭', 'nhan': 'The Quintessence of Vietnam', 'gia_tri': '大型演出 20:15–21:00'},
        {'icon': '🛶', 'nhan': '贡多拉游船', 'gia_tri': '09:00–12:30 · 14:00–22:00'},
        {'icon': '🧸', 'nhan': '泰迪熊博物馆', 'gia_tri': '08:00–22:00'},
    ],
    'goi': [
        {'ten_goi': '《The Quintessence of Vietnam》演出门票', 'goc': 'Vé show Tinh Hoa Việt Nam',
         'tieu_de': '《The Quintessence of Vietnam》演出门票', 'nhan': '夜间演出',
         'mo_ta': 'Grand World 大型实景演出，20:15–21:00。',
         'bao_gom': ul('《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '请在 20:15 开演前到场'),
         'van_hanh': ''},
        {'ten_goi': 'Teddy Bear Museum 泰迪熊博物馆门票', 'goc': 'Vé bảo tàng Gấu Teddy',
         'tieu_de': 'Teddy Bear Museum 泰迪熊博物馆门票', 'nhan': '',
         'mo_ta': '参观 Teddy Bear Museum 泰迪熊博物馆，开放时间 08:00–22:00。',
         'bao_gom': ul('Teddy Bear Museum 泰迪熊博物馆'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '在 08:00–22:00 期间入馆'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 威尼斯河游船', 'goc': 'Vé đi thuyền Gondola',
         'tieu_de': '威尼斯运河贡多拉游船票', 'nhan': '',
         'mo_ta': '乘贡多拉游览威尼斯运河。',
         'bao_gom': ul('威尼斯运河贡多拉游船'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '在 09:00–12:30 或 14:00–22:00 时段上船'),
         'van_hanh': ''},
        {'ten_goi': 'The Quintessence of Vietnam + Teddy Bear Museum 套票', 'goc': 'Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': 'The Quintessence of Vietnam + 泰迪熊博物馆套票', 'nhan': '2 项服务套票',
         'mo_ta': '观看《The Quintessence of Vietnam》大型演出并参观 Teddy Bear Museum 泰迪熊博物馆。',
         'bao_gom': ul('《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）', 'Teddy Bear Museum 泰迪熊博物馆'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '两项服务须在所选日期当天使用'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 游船 + Teddy Bear Museum 套票', 'goc': 'Chèo thuyền Venice + Bảo Tàng Gấu',
         'tieu_de': '威尼斯河游船 + 泰迪熊博物馆套票', 'nhan': '2 项服务套票',
         'mo_ta': '乘贡多拉游览威尼斯运河并参观 Teddy Bear Museum 泰迪熊博物馆。',
         'bao_gom': ul('威尼斯运河贡多拉游船', 'Teddy Bear Museum 泰迪熊博物馆'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '两项服务须在所选日期当天使用'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River 游船 + The Quintessence of Vietnam 套票', 'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam',
         'tieu_de': '威尼斯河游船 + The Quintessence of Vietnam 套票', 'nhan': '2 项服务套票',
         'mo_ta': '下午乘贡多拉游船，晚上观看《The Quintessence of Vietnam》大型演出。',
         'bao_gom': ul('威尼斯运河贡多拉游船', '《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '14:00–22:00 乘船，20:15 观看演出'),
         'van_hanh': ''},
        {'ten_goi': 'Venice River + The Quintessence of Vietnam + Teddy Bear Museum 套票',
         'goc': 'Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu',
         'tieu_de': '3 项服务套票：威尼斯河游船 + The Quintessence of Vietnam + 泰迪熊博物馆', 'nhan': '畅游 Grand World',
         'mo_ta': '乘贡多拉游船、参观泰迪熊博物馆并观看《The Quintessence of Vietnam》大型演出。',
         'bao_gom': ul('威尼斯运河贡多拉游船', 'Teddy Bear Museum 泰迪熊博物馆', '《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）'),
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL, '三项服务须在所选日期当天使用'),
         'van_hanh': ''},
        {'ten_goi': 'Grand World 每日游 – Phu Quoc Tron Vi', 'goc': 'Daily Tour Grand World – Phú Quốc Trọn Vị',
         'tieu_de': 'Grand World 一日游 – Phu Quoc Tron Vi', 'nhan': '一日游',
         'mo_ta': 'Grand World 一日游套餐「Phu Quoc Tron Vi」。',
         'bao_gom': '',
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL),
         'van_hanh': ''},
        {'ten_goi': 'Grand World 每日游 – Phu Quoc Het Y', 'goc': 'Daily Tour Grand World – Phú Quốc Hết Ý',
         'tieu_de': 'Grand World 一日游 – Phu Quoc Het Y', 'nhan': '一日游',
         'mo_ta': 'Grand World 一日游套餐「Phu Quoc Het Y」。',
         'bao_gom': '',
         'khong_bao_gom': GW_KHONG,
         'cach_dung': ul(QR_EMAIL),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 Grand World 富国岛价目表，自 01/10/2026 起适用。',
    'faq': [
        {'hoi': 'Grand World 富国岛门票多少钱？',
         'dap': ('Grand World 的每项服务单独售票：《The Quintessence of Vietnam》演出 300,000 越南盾，Teddy Bear Museum 泰迪熊博物馆和贡多拉游船每张 200,000 越南盾'
                 '（成人价，自 01/10/2026 起）。3 项服务套票成人 500,000 越南盾。')},
        {'hoi': '《The Quintessence of Vietnam》演出几点开始？',
         'dap': '《The Quintessence of Vietnam》大型演出在晚上 20:15–21:00 上演；上午 08:00–12:00 有小型演出。演出时间可能因天气调整。'},
        {'hoi': 'Grand World 贡多拉游船几点开放？',
         'dap': '威尼斯运河贡多拉游船开放时间为 09:00–12:30 和 14:00–22:00。下午乘船后留下来观看 20:15 的《The Quintessence of Vietnam》比较合适。'},
        {'hoi': 'Grand World 门票可以退票或取消吗？',
         'dap': '已购门票不可退票、取消或改期。遇不可抗力时，可以改期或申请退款。'},
    ],
    'vh_gio': ul(
        '<strong>Grand World 园区：</strong>每天 06:00–23:59。',
        '<strong>《The Quintessence of Vietnam》演出：</strong>大型演出 20:15–21:00，上午小型演出 08:00–12:00。',
        '<strong>威尼斯运河贡多拉游船：</strong>09:00–12:30 和 14:00–22:00。',
        '<strong>Teddy Bear Museum 泰迪熊博物馆：</strong>08:00–22:00。'),
    'vh_tre_em': ul('<strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；14 岁以下儿童须由成人陪同。'),
    'vh_hoan_huy': ul('<strong>退票、取消、改期：</strong>已购门票不可退票、取消或改期；遇不可抗力时可改期或申请退款。'),
}

# ---------------------------------------------------------------- Seawalker (18337 → 66531)
SW_NOI = '有心血管或呼吸系统疾病者请勿参加'
SEAWALKER = {
    'the_tieu_de': 'Seawalker 海底漫步',
    'thoi_gian': '半天',
    'the_loai': '海底漫步',
    'the_goc': '海上体验',
    'the_nhan': '不会游泳也可以\n适合 4 至 65 岁游客',
    'the_tick': '海底漫步 10–20 分钟，视套餐而定',
    'tim': '富国岛海底漫步门票 Seawalker 珊瑚 Sea Walker',
    'noi_bat': ('**不会游泳也可以**：戴专用头盔，正常呼吸，头发不会湿。\n'
                '**海底漫步 10–20 分钟**，视套餐而定，欣赏珊瑚、喂鱼。\n'
                '**潜水员**在水下全程陪同。\n'
                '**标准套餐和 VIP 套餐**含水下拍照和摄像。'),
    'diem_chu': 'Tripadvisor 610 条评价',
    'dia_diem': '珊瑚公园，搭配富国岛快艇跳岛游',
    'tra_loi': ('<p>Seawalker 海底漫步门票：体验套餐（10 分钟）1,250,000 越南盾，标准套餐（15 分钟，含拍照、摄像）1,550,000 越南盾，'
                'VIP 套餐（20 分钟）2,150,000 越南盾；所有游客同价。不会游泳也可以参加，接待 4 至 65 岁、身体健康的游客。</p>'),
    'thong_so': [
        {'icon': '🤿', 'nhan': '不会游泳也可以', 'gia_tri': '佩戴专用头盔'},
        {'icon': '👨‍👩‍👧', 'nhan': '年龄', 'gia_tri': '4 至 65 岁'},
        {'icon': '⏱️', 'nhan': '水下时间', 'gia_tri': '10–20 分钟，视套餐而定'},
        {'icon': '🚤', 'nhan': '搭配', 'gia_tri': '快艇跳岛游'},
    ],
    'nhan_nl': '每位游客（4 至 65 岁）',
    'ghi_chu_gia': '所有游客同价',
    'goi': [
        {'ten_goi': '体验套餐（Gói Trải nghiệm）', 'goc': 'Gói Trải nghiệm',
         'tieu_de': '体验套餐 – 10 分钟', 'nhan': '初次尝试',
         'mo_ta': '海底漫步，探索珊瑚公园 10 分钟，喂鱼。',
         'bao_gom': ul('海底漫步 10 分钟', '水下喂鱼', '专用潜水头盔，潜水员陪同'),
         'khong_bao_gom': ul('水下拍照、摄像', '前往潜水点的交通（搭配快艇跳岛游）', '其他个人消费'),
         'cach_dung': ul(QR_EMAIL, SW_NOI),
         'van_hanh': ''},
        {'ten_goi': '标准套餐（Gói Tiêu chuẩn）', 'goc': 'Gói Tiêu chuẩn',
         'tieu_de': '标准套餐 – 15 分钟，含拍照', 'nhan': '含照片和视频',
         'mo_ta': '海底漫步 15 分钟，喂鱼，含拍照和摄像套餐。',
         'bao_gom': ul('海底漫步 15 分钟', '水下喂鱼', '水下拍照和摄像套餐', '专用潜水头盔，潜水员陪同'),
         'khong_bao_gom': ul('前往潜水点的交通（搭配快艇跳岛游）', '其他个人消费'),
         'cach_dung': ul(QR_EMAIL, SW_NOI),
         'van_hanh': ''},
        {'ten_goi': 'VIP 套餐（Gói VIP）', 'goc': 'Gói VIP',
         'tieu_de': 'VIP 套餐 – 20 分钟', 'nhan': '时间最长',
         'mo_ta': '海底漫步 20 分钟，喂鱼，水下泡泡舞，拍照和摄像。',
         'bao_gom': ul('海底漫步 20 分钟', '水下喂鱼', '水下泡泡舞', '水下拍照和摄像套餐', '专用潜水头盔，潜水员陪同'),
         'khong_bao_gom': ul('前往潜水点的交通（搭配快艇跳岛游）', '其他个人消费'),
         'cach_dung': ul(QR_EMAIL, SW_NOI),
         'van_hanh': ''},
    ],
    'goi_nguon': '价格依据 Seawalker 海底漫步服务价目表（wiki 04.3），核对产品页面日期 05/12/2026。',
    'faq': [
        {'hoi': 'Seawalker 海底漫步门票多少钱？',
         'dap': ('Seawalker 门票：体验套餐（10 分钟）1,250,000 越南盾，标准套餐（15 分钟，含拍照、摄像）1,550,000 越南盾，'
                 'VIP 套餐（20 分钟）2,150,000 越南盾。所有游客同价。')},
        {'hoi': '不会游泳可以参加海底漫步吗？',
         'dap': '可以。游客佩戴专用头盔，在水下正常呼吸，有潜水员陪同，不需要会游泳。'},
        {'hoi': '几岁的孩子可以参加 Seawalker？',
         'dap': 'Seawalker 接待 4 至 65 岁、身体健康的游客。有心血管或呼吸系统疾病的人不建议参加。'},
    ],
    'vh_tre_em': ul('<strong>年龄：</strong>4 至 65 岁，身体健康。',
                    '<strong>健康：</strong>有心血管或呼吸系统疾病者请勿参加，因为下水时压力会变化。'),
    'vh_hoan_huy': ul('<strong>退票、取消：</strong>依照 Rooty Trip 的付款及退改政策。'),
}

# ---------------------------------------------------------------- Trang danh mục (286 → 64814)
DANH_MUC = {
    'dm_h1': '富国岛景点门票',
    'dm_mo_dau': ('Rooty Trip 销售富国岛 6 大主要景点门票：岛南部的 Hon Thom 缆车（850,000 越南盾起）、Symphony of the Sea（700,000 越南盾起）'
                  '和 Seawalker（1,250,000 越南盾起）；岛北部的 VinWonders（1,050,000 越南盾起）、Vinpearl Safari（950,000 越南盾起）和 '
                  'Grand World（300,000 越南盾起）。以上为 Sun World 和 Vinpearl 价目表的成人价，更新于 12/2026。'
                  '您可以直接在门票页面选择日期、套餐和人数，在线付款后通过电子邮件接收二维码，在闸口扫码入场。'),
    'dm_seo': ('<h2>2026 年 12 月富国岛景点门票多少钱？</h2>\n'
               '<p>2026 年 12 月富国岛成人门票价格从 300,000 越南盾（Grand World 的《The Quintessence of Vietnam》演出）到 1,250,000 越南盾'
               '（Seawalker 体验套餐）不等。在 Sun World 和 Vinpearl 的景点，身高 1 米至 1.4 米以下儿童购买儿童票，身高 1 米以下儿童免费。</p>\n'
               '<div class="rt-table-scroll">\n<table>\n<thead><tr><th scope="col">门票</th><th scope="col">区域</th><th scope="col">成人</th><th scope="col">儿童 1 米 – 1.4 米以下</th></tr></thead>\n<tbody>\n'
               '<tr><td>Hon Thom 往返缆车</td><td>岛南部</td><td>850,000 越南盾</td><td>700,000 越南盾</td></tr>\n'
               '<tr><td>Symphony of the Sea（看台）</td><td>岛南部</td><td>700,000 越南盾</td><td>700,000 越南盾</td></tr>\n'
               '<tr><td>Seawalker 体验套餐</td><td>岛南部</td><td>1,250,000 越南盾</td><td>1,250,000 越南盾（4 岁起）</td></tr>\n'
               '<tr><td>VinWonders 富国岛</td><td>岛北部</td><td>1,050,000 越南盾</td><td>800,000 越南盾</td></tr>\n'
               '<tr><td>Vinpearl Safari</td><td>岛北部</td><td>950,000 越南盾</td><td>710,000 越南盾</td></tr>\n'
               '<tr><td>Grand World：《The Quintessence of Vietnam》演出</td><td>岛北部</td><td>300,000 越南盾</td><td>230,000 越南盾</td></tr>\n'
               '</tbody>\n</table>\n</div>\n'
               '<p class="rt-src">来源：Rooty Trip 价目表（Sun World 自 01/01/2026 和 08/11/2026 起适用；Vinpearl、Grand World 自 01/10/2026 起；'
               'Seawalker 依据供应商价目表），核对产品页面日期 04/12/2026。</p>\n'
               '<h3>在富国岛南部玩一天，买哪些门票？</h3>\n'
               '<p>在岛南部玩一天，最合适的安排是上午乘 Hon Thom 缆车，乘下午 15:30–17:30 班次返回 Anh Duong 站，晚上 19:30 在 Sunset Town 观看 '
               'Symphony of the Sea。缆车票和 Symphony 门票都赠送亲吻桥（Kiss Bridge）门票；普通门票可在 07:00 至 17:30 前或 20:15 后进入亲吻桥，'
               '所以想看日落请到 Sunset Town 海滩。</p>\n'
               '<h3>在富国岛北部玩一天，买哪些门票？</h3>\n'
               '<p>在岛北部，带小孩的家庭通常上午去 Vinpearl Safari（开放 09:00–16:00），下午用 VinWonders + Safari 一日联票去 VinWonders，'
               '成人票价 1,500,000 越南盾。晚上可以去同在 Ganh Dau 区域的 Grand World，观看《The Quintessence of Vietnam》或乘船游览威尼斯河。</p>'),
    'dm_faq': [
        {'hoi': '在 Rooty Trip 订景点门票，怎么收到门票？',
         'dap': ('付款后，Rooty Trip 会通过电子邮件发送二维码；入场时在手机上出示二维码扫码即可，无需纸质门票。'
                 '如果还没收到二维码，请拨打电话或通过 WhatsApp / Zalo 联系 088.606.8886（每天 08:00–22:00）。')},
        {'hoi': '儿童身高多少需要买票？',
         'dap': ('在 Sun World 和 Vinpearl 的景点，身高 1 米以下儿童免费，1 米至 1.4 米以下购买儿童票，1.4 米及以上购买成人票。'
                 'Seawalker 所有游客同价，仅接待 4 岁及以上儿童。')},
        {'hoi': '已购门票可以改期或退款吗？',
         'dap': ('Hon Thom 缆车票购买后不可退票、取消或改期；如 Sun World 因天气或不可抗力暂停运营，您可以改选其他日期或申请退款。'
                 '每种门票的条件写在该门票页面的「运营信息与规定」部分。')},
        {'hoi': '老年人有专门的票价吗？',
         'dap': ('VinWonders、Vinpearl Safari 和 Grand World 有老年人票价（60 岁及以上，在闸口出示身份证或护照）；入园门票的老年人价与儿童价相同。'
                 '目前 Sun World 价目表中，Hon Thom 缆车和 Symphony of the Sea 没有单独的老年人票价。')},
    ],
    'dm_ck': [
        {'tieu_de': '价格依据供应商价目表', 'mo_ta': '门票价格来自 Sun World、Vinpearl 和 Seawalker 供应商价目表，并注明适用日期。'},
        {'tieu_de': '电子邮件二维码', 'mo_ta': '在线付款，通过电子邮件接收二维码，在闸口扫码，无需打印门票。'},
        {'tieu_de': '每天 08:00–22:00 提供支持', 'mo_ta': '电话、Zalo、WhatsApp 088.606.8886 · 邮箱 cskh@rootytrip.com · 富国岛 191 Tran Hung Dao。'},
    ],
}

VE = {
    66216: HON_THOM,
    66437: VINWONDERS,
    66370: SAFARI,
    66337: SYMPHONY,
    66498: GRAND_WORLD,
    66531: SEAWALKER,
    64814: DANH_MUC,
}

# ---------------------------------------------------------------- Chữ giao diện
UI = {
    'Tóm tắt đơn hàng': '订单摘要',
    'Ngày: {d}': '日期：{d}',
    'Chưa chọn ngày': '未选择日期',
    'Cáp treo Hòn Thơm ({n})': '香岛缆车（{n}）',
    'Công viên chủ đề & Safari ({n})': '主题乐园与野生动物园（{n}）',
    'Show & pháo hoa ({n})': '演出与烟花（{n}）',
    'Biển & check-in ({n})': '海上与打卡点（{n}）',
    'Đại lý chính thức Sun Group & Vingroup': 'Sun Group 与 Vingroup 官方代理',
    'Loại vé đang bán': '在售门票',
    'Nhận vé qua email': '门票邮件发送',
    'Giá cập nhật': '价格更新',
    'Khu vực': '区域',
    'Loại hình': '类型',
    'Từ khóa': '关键词',
    'Tất cả ({n} vé)': '全部（{n} 张门票）',
    'Nam Đảo ({n})': '南岛（{n}）',
    'Bắc Đảo ({n})': '北岛（{n}）',
    'Show buổi tối ({n})': '夜间演出（{n}）',
    'Tất cả loại vé': '全部门票类型',
    'VD: Hòn Thơm, Safari': '例如：香岛、野生动物园',
    'Tìm vé ngay →': '查找门票 →',
    'Vé Nam Đảo': '南岛门票',
    'Vé Bắc Đảo': '北岛门票',
    'Bắc đảo': '岛北部',
    'Nam đảo': '岛南部',
    'Chỉ từ': '起价',
    'Liên hệ': '联系我们',
    'Xem chi tiết →': '查看详情 →',
    'Ảnh banner {n}': '横幅图片 {n}',
    'Trang chủ': '首页',
    'Vé tham quan': '景点门票',
    'Tìm tên vé: Hòn Thơm, Safari, Seawalker…': '搜索门票：Hon Thom、Safari、Seawalker…',
    'Tìm theo tên vé': '按门票名称搜索',
    'Lọc theo khu vực': '按区域筛选',
    'Tất cả': '全部',
    'Show tối': '夜间演出',
    'Sắp xếp': '排序',
    'Sắp xếp: Mặc định': '排序：默认',
    'Giá: thấp đến cao': '价格：从低到高',
    'Giá: cao đến thấp': '价格：从高到低',
    'Hiển thị {a} / {b} vé': '显示 {a} / {b} 张门票',
    'Không có vé phù hợp. Thử bỏ bộ lọc hoặc gõ tên khác.': '没有符合条件的门票。请清除筛选或换个名称试试。',
    'Câu hỏi thường gặp về vé tham quan Phú Quốc': '富国岛景点门票常见问题',
    'Cam kết của Rooty Trip': 'Rooty Trip 的承诺',
    'Cẩm nang Phú Quốc nên đọc trước khi đi': '出发前值得一读的富国岛攻略',
    'Giờ hoạt động / lịch chạy': '营业时间 / 时刻表',
    'Trẻ em và đối tượng': '儿童及适用对象',
    'Hoàn, huỷ và đổi vé': '退票、取消和改期',
    'Bớt 1 {x}': '减少 1 位{x}',
    'Thêm 1 {x}': '增加 1 位{x}',
    'Người lớn (từ 1,4 m)': '成人（身高 1.4 米及以上）',
    'Trẻ em (1 m – dưới 1,4 m)': '儿童（身高 1 米 – 1.4 米以下）',
    'Người cao tuổi': '老年人',
    'Dưới 1 m: miễn phí': '1 米以下：免费',
    'Cao tuổi: {x}': '老年人：{x}',
    'Trẻ em: {x}': '儿童：{x}',
    'Bao gồm': '包含',
    'Không bao gồm': '不包含',
    'Cách sử dụng vé': '门票使用方法',
    'Thông tin vận hành & quy định': '运营信息与规定',
    'Chi tiết gói ▾': '套餐详情 ▾',
    'Thu gọn ▴': '收起 ▴',
    'Giá thay đổi theo ngày': '价格随日期变化',
    'Bán: {x}': '销售日：{x}',
    'Chọn gói': '选择',
    'Đang chọn ✓': '已选择 ✓',
    'Ngày sử dụng vé': '使用日期',
    'Chọn ngày sử dụng': '选择使用日期',
    'Hôm nay': '今天',
    'Ngày mai': '明天',
    'Chưa chọn ngày sử dụng.': '尚未选择使用日期。',
    'Số lượng khách': '游客人数',
    ' / vé': ' / 张',
    ' / vé · dưới 1 m miễn phí': ' / 张 · 1 米以下免费',
    'Họ và tên khách đặt': '姓名',
    'Họ và tên khách đặt *': '姓名 *',
    'Số điện thoại nhận vé': '电话号码',
    'Số điện thoại / Zalo *': '电话 / WhatsApp *',
    'Email nhận vé điện tử QR': '接收二维码电子票的邮箱',
    'Email nhận vé QR *': '接收二维码门票的邮箱 *',
    'Tổng tiền thanh toán:': '应付总额：',
    'Thanh toán ngay': '立即付款',
    'Dữ liệu sẽ gửi:': '将发送的数据：',
    'Ảnh trước': '上一张',
    'Ảnh sau': '下一张',
    'Chọn ảnh': '选择图片',
    'Xem ảnh': '查看图片',
    'Đóng ảnh': '关闭图片',
    'Điểm nổi bật trải nghiệm': '体验亮点',
    'Giá từ': '起价',
    'Chọn gói vé & Đặt ngay ▾': '选择套餐并预订 ▾',
    'Chọn gói {x}': '选择{x}套餐',
    'Bấm «Chi tiết gói» để xem gói gồm gì, bấm «Chọn gói» để chọn ngày và số khách.': '点击「套餐详情」查看包含内容，再点击「选择」选择日期和人数。',
    'Câu hỏi thường gặp về {x}': '{x}常见问题',
    'T2': '周一',
    'T3': '周二',
    'T4': '周三',
    'T5': '周四',
    'T6': '周五',
    'T7': '周六',
    'CN': '周日',
    'Xác nhận thông tin': '下一步',
    'Nhập thông tin để hoàn tất đặt tour': '填写信息以完成预订',
    'Thông tin đặt tour': '预订信息',
    'Người lớn': '成人',
    'Trẻ em': '儿童',
    'Tổng phụ thu': '附加费合计',
    'Ngày khởi hành': '使用日期',
    'Loại tour': '套餐',
    'Tổng tiền': '总计',
    'Chủ nhật': '星期日',
    'Thứ 2': '星期一',
    'Thứ 3': '星期二',
    'Thứ 4': '星期三',
    'Thứ 5': '星期四',
    'Thứ 6': '星期五',
    'Thứ 7': '星期六',
    'Vé này cần đặt trước': '此门票需提前',
    ' {n} ngày': ' {n} 天预订',
    ', chốt {g} hằng ngày': '，每天 {g} 截止（越南时间）',
    '. Ngày sớm nhất: {d}.': '。最早可选日期：{d}。',
    'Sớm nhất {d}': '最早 {d}',
    '{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.': '此套餐{w}不售（仅限{t}）。请选择其他日期。',
    'Ngày sử dụng: {w}, {d}': '使用日期：{w}，{d}',
    ' · giá áp dụng {k}': ' · 价格适用 {k}',
    'từ {d}': '自 {d} 起',
    'Chọn ngày sử dụng trước': '请先选择日期',
    'Đang chuyển sang trang thanh toán…': '正在前往付款页面…',
    'Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.': '请完成下方验证，系统将自动跳转到付款页面。',
    'Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra lại các ô trong khung vừa mở.': '预订信息未能发送。请检查刚打开的表单中的各项内容。',
    'Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.': '未能创建预订。请再次点击「立即付款」，或致电 / WhatsApp +84 886 068 886，Rooty Trip 为您保留名额。',
    'Gói không bán vào ngày đã chọn': '所选日期不售此套餐',
    "Chọn cách thanh toán": "选择付款方式",
    "Thẻ qua OnePay": "OnePay 银行卡",
    "+3% phí thanh toán": "+3% 手续费",
    "ATM nội địa": "越南 ATM 卡",
    "Chuyển khoản ngân hàng": "银行转账",
    "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "扫描 VietQR。Rooty Trip 收到款项后确认。",
    "Phí thanh toán OnePay (3%)": "OnePay 手续费 (3%)",
    "Chọn ngày từ {a} đến {b}.": "请选择 {a} 至 {b} 之间的日期。",
}
