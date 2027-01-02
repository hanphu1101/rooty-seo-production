# Exotica miễn phí trò chơi + giá đầu trang 3 tour — 02/01/2027

Nguồn: 2 tin nhắn của anh trong nhóm, chị Hân chuyển 02/01/2027 («sửa này cho chị đi em»).
Sửa qua quản trị rootytrip.com (REST WooCommerce + trang sửa sản phẩm). Xoá cache WP Rocket «All languages» 3 lần; kiểm trang khách (không đăng nhập).

## Việc B — giá đầu trang (hạn 12:00 thứ Hai 04/01/2027)

**Nguồn giá đầu trang:** giao diện tour trong ngày #88097 in **giá thường của gói «Tour ghép»** (ô theme «Loại gói dịch vụ» của bản tiếng Việt; bản dịch lấy theo bản VI); giá gạch = giá bán + ưu đãi B2C 100.000. Giá 2027 đang nằm ở dòng «Giá theo ngày đi» *từ 02/01/2027, không ngày kết thúc* → đơn đúng giá mới nhưng đầu trang vẫn in giá cũ. Snippet `reports/gia-ve-2026-12-15/wpcode-gia-tour-g4-g2-2027.php` **chưa lên web** (mở `/wp-admin/?rooty_g4g2=xem` ra bảng tin bình thường) — không dùng.

Cách sửa theo luật 02/01/2027 (giá đổi từ mốc đã qua → vào giá thường, xoá dòng lịch). Giá đối chiếu luật 22/12/2026 trong CLAUDE.md (chị Hân xác nhận: G4 wiki 900.000 → bán 800.000, G2 1.650.000 → 1.550.000; TE theo thông báo công ty 19/12/2026). Không đọc lại wiki KHU 01 · 02.x trực tiếp lần này.

| Sản phẩm | Trước | Sau | Kết quả |
|---|---|---|---|
| Tour 4 đảo + cáp treo Hòn Thơm (30393, G2) | gói Tour ghép 1.450.000 / TE 945.000 / gạch 1.550.000; Woo 1.450.000 / 1.550.000 | 1.550.000 / TE 995.000 / gạch 1.650.000; Woo 1.550.000 / 1.650.000; xoá dòng lịch «từ 02/01/2027» | **PASS** — 6 ngôn ngữ: schema Offer 1.550.000, trang JA đầu trang «1.550.000đ ~~1.650.000đ~~» (ảnh chụp) |
| Tour 3 đảo (514, G4) | 700.000 / TE 350.000 / gạch 800.000; Woo 700.000 / 800.000 | 800.000 / TE 400.000 / gạch 900.000; Woo 800.000 / 900.000; xoá dòng lịch «từ 02/01/2027» | **PASS** — 6 ngôn ngữ: Offer 800.000, giá đầu tiên trên trang 800.000đ |
| Du thuyền hoàng hôn (64244) EN/KO/ZH/RU | ô «giá riêng theo tiền tệ» WCML VND_EN/KO/ZH/RU = 1.900.000 (trang in 2.300.000 theo gói, nhưng Woo / schema / og:price / twitter «Price» = 1.900.000) | 2.300.000 cả 4 ô | ZH, RU, JA **PASS**. EN, KO **NEED VERIFICATION** — xem dưới |

Giữ nguyên: dòng lễ Tết (+20%: 4 đảo 1.680.000 / 1.060.000; 3 đảo 1.080.000 / 540.000), dòng 01/01/2027 (đã qua), dòng khoá 05–06/02/2027. Trang trùng G2 17774 đang **nháp** — không sửa.

**EN / KO du thuyền — NEED VERIFICATION:** bản đã lưu đúng (tải trang có tham số chống cache: Offer 2.300.000). Nhưng file cache WP Rocket của `/en/product/phu-quoc-sunset-cruise/` (tạo 31/12/2026) và `/ko/product/phu-quoc-sunset-cruise/` (tạo 01/01/2027) **không xoá được** bằng «All languages», «English/Korean», «Clear this post» → khách vẫn nhận bản cũ với schema/og 1.900.000 (giá hiện trên trang vẫn 2.300.000đ). Nghi quyền file trên hosting (trang quản trị cũng báo Popup Maker không ghi được file cache). **Cần chị xoá thư mục cache 2 trang này trên hosting** (`wp-content/cache/wp-rocket/rootytrip.com/en/product/phu-quoc-sunset-cruise/`, `…/ko/product/phu-quoc-sunset-cruise/`).

**«Còn 5 chỗ» nhưng tin nhắn chỉ có 3 mục — NEED APPROVAL:** đã hỏi chị Hân 2 chỗ còn lại là gì, chưa có trả lời.

Giá tạo đơn: **NOT TESTED** (không tạo đơn thử). Máy chủ #88097 đọc cùng ô giá gói đã sửa; trước khi sửa, dòng lịch cũng cho đơn 1.550.000 / 800.000.

## Việc A — Exotica miễn phí trò chơi 02/01–30/06/2027 (hạn 17:00 thứ Hai 04/01/2027)

Câu mới (dịch theo ngôn ngữ trang):
- VI «Công viên chủ đề Exotica: miễn phí toàn bộ trò chơi đến hết 30/06/2027.»
- EN «Exotica theme park: all rides are free until 30/06/2027.»
- KO «Exotica 테마파크: 2027년 6월 30일까지 모든 놀이기구 무료.»
- ZH «Exotica 主题乐园：至 2027 年 6 月 30 日所有游乐项目免费。»
- RU «Тематический парк Exotica: все аттракционы бесплатно до 30.06.2027.»
- JA «Exotica テーマパーク：2027年6月30日まで全アトラクション無料。»

Cách thay (luật ở `luat-thay.js`, chạy thử → duyệt từng đoạn → ghi):
1. Câu chỉ nói giá 3 trò («Ngày đi từ 01/01/2027: các trò Mộc Xà, Vòng Xoay Thần Long, Cánh Cam Đại Chiến – khách tự trả 50.000đ/khách/trò», «Ba trò … tính phí 50.000 đ/lượt hoặc 100.000 đ/3 lượt» và bản dịch) → thay hẳn bằng câu mới; dòng «❌» đổi thành «✅».
2. Bỏ phần giá trò trong ngoặc («; mỗi trò 50.000đ/khách», «; rides 50,000đ per guest per ride»…).
3. Câu «Aquatopia và các trò Mộc Xà, Vòng Xoay Thần Long, Cánh Cam Đại Chiến không gồm / tự túc», «… Aquatopia và công viên chủ đề (3 trò tính phí) …», «Mộc Xà Thịnh Nộ (từ 01/01/2027 tính phí, mua tại quầy)» → bỏ phần 3 trò, **giữ Aquatopia tự túc** (giá 300.000 / 250.000 giữ nguyên), thêm câu mới ở cuối đoạn. RU đổi «не входят … их» → «не входит … его» cho đúng số ít.

Ô đã sửa: mô tả chính, ô nội dung trang tour (lịch trình, bao gồm / không bao gồm, hỏi đáp) ở 27 sản phẩm (lượt 1: 44 ô / 16 sản phẩm; lượt 2 thêm kiểu câu tour trọn gói: 24 ô / 15 sản phẩm, có ô sửa ở cả 2 lượt). Không đụng ô giá, tiêu đề, URL, schema.

| Trang | ID | Câu mới trên trang | Câu tính phí còn | Kết quả |
|---|---|---|---|---|
| EN hon-thom-cable-car-round-trip-tour-in-one-day | 56801 | 4 | 0 | PASS |
| EN phu-quoc-4-islands-tour | 56814 | 3 | 0 | PASS |
| JA hon-thom-cable-car-tour | 81989 | 4 | 0 | PASS |
| JA phu-quoc-3-island-hon-thom-tour | 81919 | 3 | 0 | PASS |
| KO hon-thom-cable-car-round-trip-tour-in-one-day | 56802 | 2 | 0 | PASS |
| KO phu-quoc-3-island-cable-car-tour | 73746 | 2 | 0 | PASS |
| RU hon-thom-cable-car-phu-quoc | 67967 | 4 | 0 | PASS |
| RU phu-quoc-3-island-cable-car-tour | 73778 | 3 | 0 | PASS |
| ZH hon-thom-cable-car-round-trip | 67447 | 4 | 0 | PASS |
| ZH phu-quoc-3-island-cable-car-tour | 73777 | 3 | 0 | PASS |
| VI dat-ngay-tour-phu-quoc-4n3d | 64558 | 2 | 0 | PASS |
| VI tour-cano-4-dao-cap-treo-1-ngay | 30393 | 4 | 0 | PASS |
| VI tour-cap-treo-hon-thom-phu-quoc | 31814 | 4 | 0 | PASS |
| VI tour-cap-treo-ngam-san-ho-phu-quoc | 33685 | 3 | 0 | PASS |
| VI tour-ha-noi-phu-quoc-3n2d | 13687 | 2 | 0 | PASS |
| VI tour-ho-chi-minh-phu-quoc-3n2d | 13682 | 2 | 0 | PASS |
| VI tour-phu-quoc-3n2d-nam-bac-dao | 80728 | 2 | 0 | PASS |
| VI tour-phu-quoc-3n2d-tham-quan-dong-nam-dao | 13634 | 2 | 0 | PASS |
| VI tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc | 80794 | 1 | 0 | PASS |
| VI tour-phu-quoc-4-ngay-3-dem-5-sao | 17437 | 2 | 0 | PASS |
| VI tour-phu-quoc-4-ngay-3-dem-vinpearl | 61465 | 2 | 0 | PASS |
| VI tour-phu-quoc-4n3d-hon-thom-vinwonders-safari | 80976 | 2 | 0 | PASS |
| VI tour-phu-quoc-4n3d-khu-hoi-ve-tau-rach-gia | 61425 | 2 | 0 | PASS |
| VI tour-phu-quoc-4n3d-tron-goi | 31131 | 2 | 0 | PASS |
| VI tour-phu-quoc-4n3d-vinpearl | 61341 | 2 | 0 | PASS |
| VI tour-tron-goi-phu-quoc-2n1d | 61221 | 2 | 0 | PASS |
| VI ve-cap-treo-hon-thom | 558 | 4 | 0 | PASS |
| rootytrip.vn /tour/hon-thom-cable-car-ticket/ | 597 | đã có sẵn «All rides are free from 2 January to 30 June 2027» | 0 | PASS — không cần sửa |

«Câu tính phí còn» = quét chữ trang khách: tên Vòng Xoay Thần Long / Cánh Cam Đại Chiến, «/lượt», «mỗi trò», «tính phí, mua tại quầy», «3 trò tính phí», «per ride», «1인 1회», «每人每项», «за аттракцион», «1名1回». Câu giới thiệu trò (vd «trò cảm giác mạnh như Mộc Xà Thịnh Nộ, Mắt Đại Bàng») giữ nguyên vì không nói giá.

Giá vé / giá tour: không đổi (chỉ gửi ô nội dung). Bản dịch vẫn đúng ngôn ngữ sau khi lưu bản VI (trang EN/KO/ZH/RU/JA hiện câu mới theo ngôn ngữ của trang).

**Ghi chú:** mô tả chính lấy qua REST đã qua `wpautop` nên khi ghi lại thêm thẻ `<p>` (không có shortcode, hiển thị không đổi). Bản sao nội dung cũ: không xuất được ra file (giới hạn trình duyệt); câu gốc từng kiểu ghi ở mục «Cách thay» và trong `luat-thay.js`.

### Mô tả tour trên OTA — chị tự sửa (NEED APPROVAL / chị làm)

Em không đăng nhập OTA. Ở mọi mô tả tour Hòn Thơm / 4 đảo + cáp treo / tour trọn gói có Hòn Thơm trên các kênh OTA (Klook, KKday, Traveloka, GetYourGuide, Viator, Tripadvisor…), tìm các câu sau và sửa:

- Xoá: tên 3 trò **Mộc Xà (Thịnh Nộ), Vòng Xoay Thần Long, Cánh Cam Đại Chiến** kèm giá **50.000đ/lượt (khách/trò)**, **100.000đ/3 lượt**, «3 trò tính phí», «tính phí, mua tại quầy»; bản EN «rides 50,000đ per guest per ride», «paid by guests».
- Giữ: công viên nước Aquatopia không gồm trong giá (người lớn 300.000đ, trẻ em 250.000đ — theo trang rootytrip.com).
- Thêm câu theo ngôn ngữ mô tả (6 câu ở đầu mục việc A).

## Việc khác thấy khi làm (không sửa)
- rootytrip.vn ghi vé Aquatopia **240.000 / 200.000đ**, rootytrip.com ghi **300.000 / 250.000đ** — cần chị chốt giá nào đúng.
- Snippet `wpcode-gia-tour-g4-g2-2027.php` trong repo chưa lên web và không còn cần (giá đã vào ô giá thường).
