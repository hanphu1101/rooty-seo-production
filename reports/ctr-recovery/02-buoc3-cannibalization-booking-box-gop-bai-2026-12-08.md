# CTR Recovery rootytrip.com — Bước 3: audit toàn site, chuyển đổi GA4, trùng từ khoá, Booking Box, gộp bài (08/12/2026)

Chị Hân duyệt 08/12/2026. **Chưa xuất bản thay đổi nội dung nào.** Việc duy nhất được phép làm ngay (sửa nhóm bản dịch WPML chợ đêm RU) đang chờ đăng nhập WordPress rootytrip.com.

---

## A. Audit kỹ thuật toàn site theo XML Sitemap — ĐÃ KIỂM

Nguồn: `sitemap_index.xml` (post, page, product, category) → **709 URL**: vi 318 · en 206 · ko 65 · ru 51 · zh-hans 44 · ja 25. Mỗi URL: HTTP (không theo redirect), canonical, meta robots, hreflang tự trỏ + đối ứng, `html lang`. Danh sách lỗi đầy đủ: `bang-chung/siteaudit-issues-2026-12-08.csv`.

| Hạng mục | Kết quả |
|---|---|
| URL trong sitemap không trả 200 | **0** |
| Canonical thiếu / trỏ URL khác | **0** |
| URL trong sitemap nhưng noindex | **0** |
| `html lang` lệch thư mục ngôn ngữ | **0** |
| Hreflang không tự trỏ | **0** |
| Hreflang không đối ứng | **3** — cùng một nguyên nhân (T2) |
| Hreflang trỏ tới URL ngoài sitemap | **51** dòng → 23 URL đích: 18 trang **noindex có chủ đích** (trang tiện ích, tin cũ, bản dịch ja/ko chưa hoàn thiện) + 5 **trang chủ ngôn ngữ** (`/en/`, `/ru/`, `/ko/`, `/ja/`, `/zh-hans/`) index bình thường nhưng không có trong sitemap |

→ Cấu hình toàn site **không có lỗi hệ thống**. Không đề xuất sửa hàng loạt.

Phát hiện cần xử lý riêng (chờ duyệt, chưa sửa):
- **T1 · Nhóm bản dịch chợ đêm RU ghép nhầm** (đã nêu ở bước 1, đã được duyệt sửa) — chờ đăng nhập.
- **T2 · Nhóm bản dịch «Đặc sản Phú Quốc» khai nhầm bản Hàn.** `/kham-pha-dac-san-phu-quoc-noi-tieng/`, `/en/phu-quoc-specialties/`, `/zh-hans/phu-quoc-food-2026/` đều khai `hreflang="ko"` → `/ko/phu-quoc-food-guide/`, nhưng bài Hàn đó thuộc nhóm «Ăn uống Phú Quốc» (khai vi `/an-uong-phu-quoc/`, en `/en/what-to-eat-in-phu-quoc/`…). Cách sửa: gỡ liên kết ko khỏi nhóm Đặc sản (nhóm Đặc sản chưa có bản Hàn). Mức thấp.
- **T3 · 5 trang chủ ngôn ngữ thiếu trong sitemap** — Rank Math + WPML không đưa trang chủ bản dịch vào `page-sitemap.xml`. Ảnh hưởng nhỏ (các trang này có link từ menu chọn ngôn ngữ). Mức thấp, NGHI VẤN về cấu hình Rank Math, chưa sửa.
- 18 trang noindex được hreflang trỏ tới: Google bỏ qua hreflang tới trang noindex, không gây hại; giữ nguyên.

## B. Baseline chuyển đổi GA4 (Organic Search, 08/11–05/12/2026) — ĐÃ KIỂM

| Nhóm | Sự kiện | Số |
|---|---|---|
| **Chuyển đổi thực tế** | `purchase` | **8** đơn · doanh thu **14.752.500đ** |
| | `generate_lead` (gửi form) | **23** (landing chính: `/en/` 6, `/en/product/phu-quoc-4-islands-tour/` 6, `/` 4) |
| **Tương tác (không phải chuyển đổi)** | `click` ra ngoài | 218: WhatsApp 89 (wa.me 81 + web 8), Zalo 60, Facebook 21, Lark (form) 14, Google 11, online.gov.vn 5, TikTok 4, DMCA 3, Google Maps 3… |
| Bối cảnh | Phiên organic | 11.342 |

⚠ GA4 đang đánh dấu **toàn bộ** sự kiện `click` (kể cả bấm sang Facebook, Wikipedia, DMCA) là *key event* → con số «key events» 249 bị thổi phồng. Đề xuất (chờ duyệt, chưa sửa GA4): tách sự kiện riêng `contact_whatsapp`, `contact_zalo`, `contact_hotline` làm tương tác; chỉ `purchase` + `generate_lead` là chuyển đổi khi báo cáo.

Đo theo từng trang (để so trước/sau Booking Box): lấy `purchase`/`generate_lead`/`click` theo landing page — bảng chi tiết sẽ xuất cùng lần đo 7/14/28 ngày.

## C. Phân loại truy vấn chia hiển thị — 37 truy vấn

Ghi chú: bản trước đếm 39 vì tính URL có `#mục` là URL riêng; gộp lại còn **37 truy vấn** (≥ 2 URL cùng nhận ≥ 50 hiển thị, tổng ≥ 300; GSC 08/11–05/12).

Loại: **TH** thương hiệu · **NN** khác ngôn ngữ cùng thực thể (hreflang đúng, Google chọn theo truy vấn) · **KI** khác ý định (bài hướng dẫn vs trang bán — giữ cả hai) · **TT** cạnh tranh thật (cùng ngôn ngữ, cùng ý định) · **RỘNG** truy vấn quá chung.

| # | Truy vấn (hiển thị) | Primary URL · Secondary | Loại | Hướng xử lý |
|---|---|---|---|---|
| 1 | rooty trip phú quốc (4.880) | `/` · tour trọn gói, trong ngày | TH | Giữ |
| 2 | rooty trip (3.273) | `/` (vi), `/en/` (en) | TH | Giữ |
| 21 | rooty trip phu quoc (504) | `/en/`, `/` | TH | Giữ |
| 23 | rooty (486) | `/` | TH | Giữ |
| 3 | grand world (1.712) | `/en/product/grand-world-phu-quoc-tour/` (vt 2,9) · tickets, guide | KI | Sửa title/meta tour (nháp #8); guide link về vé/tour |
| 16 | grand world phu quoc (595) | `/en/grand-world-phu-quoc/` (thông tin) · tour, ru, vi | KI + NN | Guide là primary cho truy vấn thông tin; Booking Box (mục D) |
| 20, 30, 34, 35 | венеция на фукуоке / гранд ворлд (на) фукуок(е) / grand world фукуок (1.567) | `/ru/grand-world-phu-quoc/` · `/ru/product/grand-world-phu-quoc-tickets/` | KI | Giữ cả hai; Booking Box RU |
| 5, 6 | vinwonders / vin wonders (2.838) | `/san-pham/ve-vinwonders-phu-quoc/` (người Việt) · EN, RU product | NN | Không sửa hreflang; tối ưu title trang VI cho «vinwonders/vin wonders», thêm link nội bộ VI |
| 9 | vinwonders phu quoc (1.085) | `/en/product/vinwonders-phu-quoc-ticket/` · `/en/vinwonders-phu-quoc/` (vt 29,9), VI | KI + NN | Title EN (nháp #1); guide EN link về vé |
| 18 | vinwonders phú quốc (567) | `/san-pham/ve-vinwonders-phu-quoc/` · `/kinh-nghiem-du-lich-vinwonders-phu-quoc/` | KI | Bài kinh nghiệm link về vé, tránh title trùng cụm |
| 28 | bản đồ vinwonder phú quốc (425) | `/ban-do-cac-khu-vinwonders-phu-quoc/` (vt 2,7, 12 nhấp) · file PDF | TT (kỹ thuật) | Đề xuất `X-Robots-Tag: noindex` cho file PDF (bài đã nhúng bản đồ) — chờ duyệt |
| 11 | сафари парк фукуок (1.021) | `/ru/product/phu-quoc-safari-tickets/` · `/ru/vinpearl-safari/` | KI | Giữ; title RU (nháp #2) |
| 19 | vinpearl safari (536) | `/en/vinpearl-safari/` (vt 17,8) · RU product | NN + KI | Kiểm vì sao guide EN đứng vt 17,8 (nội dung) |
| 13 | gondola ride phu quoc (647) | `/en/product/gondola-boat-ticket/` · VI product | NN | Không sửa hreflang; title EN (nháp #3) |
| 24 | hon thom cable car (463) | `/en/hon-thom-cable-car/` (thông tin) · tour cáp treo 1 ngày | KI | Booking Box EN về **vé** cáp treo |
| 17 | kiss bridge phu quoc (593) | `/en/phu-quoc-kiss-bridge/` · vé | KI | Booking Box EN; title vé (nháp #7) |
| 8 | 4 island tour phu quoc (1.156) | `/en/product/phu-quoc-4-islands-tour/` (ý định mua) · bài review (vt 6,2, 1.065) | KI (lệch: bài review ăn truy vấn mua) | Booking Box ngay sau lịch trình; title review nghiêng «review & tips» |
| 29 | tour 4 đảo phú quốc (410) | `/san-pham/tour-cano-4-dao-cap-treo-1-ngay/` (vt 3,2, 12 nhấp) · bài kinh nghiệm | KI | Giữ; Booking Box VI |
| 36 | tour đảo phú quốc (317) | `/tour-phu-quoc-trong-ngay/` · bài kinh nghiệm 4 đảo | KI | Giữ |
| 12, 14 | rạch vẹm / rạch vẹm phú quốc (1.652) | `/rach-vem-phu-quoc/` (thông tin) · tour Rạch Vẹm (vt 4,0–6,6, 1 nhấp) | KI (lệch: trang tour ăn truy vấn thông tin) | Title tour nêu rõ «tour 1 ngày»; Booking Box trong bài Rạch Vẹm |
| 7 | biển phú quốc (1.318) | `/bien-phu-quoc/` · tin 2024 «đảo đẹp thứ 2 thế giới» (vt 1,2) | **TT** | **Đề xuất gộp + 301** (mục E) |
| 10 | du lịch phú quốc (1.036) | tin 2024 (vt 8,6) · lịch trình, địa điểm | RỘNG + TT | Xử lý cùng #7 |
| 22 | hình ảnh phú quốc (503) | `/canh-dep-o-phu-quoc/` · `/bien-phu-quoc/` | KI | Giữ |
| 27 | cảnh đẹp phú quốc (438) | `/canh-dep-o-phu-quoc/` · `/nhung-danh-lam-thang-canh-phu-quoc/` | KI (trùng nhẹ) | **Không gộp** (mục E) |
| 25 | bún quậy (462) | `/bun-quay-phu-quoc/` (tổng hợp) · `/review-bun-quay-kien-xay/` (một quán) | KI | **Không gộp** (mục E) |
| 26 | ocsen beach bar & club (453) | bài VI · bài EN | NN | Giữ |
| 31 | bamboo legend phú quốc (364) | `/huyen-thoai-tre-kiet-tac-kien-truc-viet/` · `/en/bamboo-cottage-phu-quoc/` | NN + **lệch chủ đề?** | NGHI VẤN: bài EN «bamboo cottage» có cùng chủ đề Huyền Thoại Tre không — kiểm nội dung |
| 32 | tour phú quốc 3 ngày 2 đêm (359) | `/tour-phu-quoc-tron-goi/3n2d/` · sản phẩm «tự túc 2025», bài chi phí | KI | Sản phẩm slug «-2025» → kiểm còn bán không |
| 33 | what to do in phu quoc for 3 days (342) | `/en/phu-quoc-3-days-2-nights-itinerary/` · `/en/phu-quoc-travel-itinerary/` | **TT** (2 bài lịch trình EN) | Phân vai: 3N2Đ vs lịch trình tổng — kiểm nội dung trước khi đề xuất gộp |
| 37 | phu quoc attractions (314) | `/en/things-to-do-in-phu-quoc/` · bản đồ | KI | Giữ |
| 4, 15 | phú quốc / phu quoc (2.048) | nhiều bài | RỘNG | Không xử lý |

Tổng: TH 4 · NN 6 · KI 20 · TT 3 (+1 kỹ thuật PDF) · RỘNG 3 · còn NGHI VẤN 1. **Cạnh tranh thật chỉ 3 nhóm**; phần lớn là khác ngôn ngữ hoặc khác ý định → giữ cả hai URL, xử lý bằng title + link nội bộ + Booking Box.

### C2. Kết quả kiểm các mục còn treo (08/12/2026, đọc trang thật)

| # | Truy vấn | Đã kiểm | Kết luận | Việc tiếp |
|---|---|---|---|---|
| 31 | bamboo legend phú quốc (364) | Bài EN `/en/bamboo-cottage-phu-quoc/` có H1 «Bamboo Legend at Grand World…», 30 lần nhắc Bamboo Legend; hreflang vi↔en đúng với `/huyen-thoai-tre-kiet-tac-kien-truc-viet/` | **NN** (ĐÃ KIỂM) — cùng chủ đề, là cặp bản dịch, không phải cannibalization | Giữ. Slug «bamboo-cottage» lệch tên nhưng không đổi (phải 301). App: dòng chuyển «Không phải lỗi» |
| 32 | tour phú quốc 3 ngày 2 đêm (359) | `/san-pham/du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025/` trả 200, index, InStock, giá 2.800.000đ, title/H1 «…Tự Túc 2026» (chỉ slug còn 2025) | **KI** (ĐÃ KIỂM) — sản phẩm tự túc còn bán, khác trang hub tour trọn gói 3N2Đ | Giữ cả hai, không đổi slug |
| 33 | what to do in phu quoc for 3 days (342) | `/en/phu-quoc-travel-itinerary/` có nguyên H2 «Phu Quoc 3 days 2 nights travel itinerary» trùng bài `/en/phu-quoc-3-days-2-nights-itinerary/`; hai bài **không link nhau** | **TT** (ĐÃ KIỂM) — trùng một mục, không trùng cả bài | Đề xuất phân vai (chờ duyệt): bài 3N2Đ primary; bài tổng rút mục 3N2Đ còn tóm tắt + link sang bài 3N2Đ; link ngược lại. Không gộp, không 301. App: thêm dòng «Cạnh tranh thật» EN |
| 19 | vinpearl safari (536) | Bài EN `/en/vinpearl-safari/` index, ~4.300 từ, H2 đúng câu hỏi (giá vé, chơi gì, ăn ở đâu); không có trang EN thứ hai cùng chủ đề nhận hiển thị | **NN** — không phải cannibalization; vt 17,8 là vấn đề xếp hạng của bài (NGHI VẤN: SERP thương hiệu do trang chính thức chiếm) | Chuyển sang nhóm tối ưu nội dung/CTR, không xử lý trong mục cannibalization |

Tổng sau kiểm (đếm theo truy vấn, xếp loại chính): TH 4 · KI 21 · NN 6 · TT 3 (#7, #10, #33) · kỹ thuật PDF 1 (#28) · RỘNG 2 = 37 · NGHI VẤN 0 (riêng #19 còn nghi vấn về xếp hạng, ngoài phạm vi cannibalization). Chỉ 2 hướng xử lý cần duyệt: gộp cặp biển Phú Quốc (#7, #10, mục E) và phân vai cặp lịch trình EN (#33).

**#33 đã làm (chị Hân duyệt 08/12/2026):** bài `/en/phu-quoc-travel-itinerary/` (post 32849) rút mục 3N2Đ chi tiết còn câu trả lời + 3 dòng tóm tắt theo ngày + link sang `/en/phu-quoc-3-days-2-nights-itinerary/`; bài 3N2Đ (post 32429) thêm link ngược sau đoạn mở đầu. Bản cũ còn trong Revisions của WP. Phép kiểm 3/3 và 1/1, đã ghi Nhật ký. Đo lại truy vấn «what to do in phu quoc for 3 days» sau 14/28 ngày (mốc 22/12/2026 và 05/01/2027): kỳ vọng bài 3N2Đ giữ một mình, vị trí tốt hơn 9,5. Còn chờ duyệt: gộp cặp biển Phú Quốc (#7, #10).

## D. Booking Box 5 cụm — nháp chờ duyệt

Nguyên tắc: 1 hộp chính / bài, đúng ngôn ngữ bài + trang đích, đặt ngay sau đoạn người đọc cần mua (giá / lịch trình), **không ghi giá cụ thể trong hộp** trừ Cầu Hôn (một giá, quy định đã chốt). Bài nào cũng đã có 1–4 link chữ tới sản phẩm → hộp thay vai trò CTA chính, không thêm CTA khác.

Mã HTML đề xuất (đo được GA4):
```html
<div class="rooty-booking-box" data-box="{mã}">
  <p class="rbb-title">{Tên sản phẩm đúng trang đích}</p>
  <p class="rbb-desc">{1 câu}</p>
  <a class="rbb-cta" href="{URL đích}">{Nút}</a>
</div>
```
Sự kiện GA4 `booking_box_click` (tham số `box_id`, `link_url`) bằng 1 đoạn JS bắt click `.rooty-booking-box a` — đếm là **tương tác**, chuyển đổi vẫn tính bằng `purchase`/`generate_lead` trên trang đích.

| Mã | Bài nguồn → trang đích | Vị trí chèn | Nội dung hộp |
|---|---|---|---|
| gw-en | `/en/grand-world-phu-quoc/` → `/en/product/grand-world-phu-quoc-tickets/` | cuối mục «Grand World Phu Quoc Tickets & Prices» | **Grand World Phu Quoc Tickets** — Gondola rides on the Venice canal, Teddy Bear Museum, the Tinh Hoa Viet Nam show and combos. · Nút: *See ticket options* |
| gw-ru | `/ru/grand-world-phu-quoc/` → `/ru/product/grand-world-phu-quoc-tickets/` | cuối mục «Шоу в Гранд Ворлд» | **Билеты Grand World Фукуок** — гондолы по каналу «Венеция», музей плюшевых мишек, шоу «Тинь Хоа Вьетнам» и комбо. · Nút: *Посмотреть билеты* |
| gw-vi | `/grand-world-phu-quoc-co-gi-ma-dinh-dam-nhu-vay/` → `/san-pham/ve-grand-world-phu-quoc/` | cuối mục «Giá vé Grand World Phú Quốc…» | **Vé Grand World Phú Quốc** — Chèo thuyền Venice, Bảo tàng Gấu, show Tinh Hoa Việt Nam và các combo. · Nút: *Xem các gói vé* |
| 4i-en | `/en/4-islands-phu-quoc-tour-reviews-and-tips/` → `/en/product/phu-quoc-4-islands-tour/` | ngay sau «Full Itinerary» | **{tên theo trang sản phẩm}** — {1 câu theo lịch trình trang sản phẩm} · Nút: *See itinerary & book* · ⚠ bài viết «4 đảo đã thành 3 đảo + cáp treo», sản phẩm tên «4 Islands Tour…» → **kiểm lịch trình sản phẩm trước** |
| 4i-vi | `/kinh-nghiem-di-tour-4-dao-phu-quoc/` → `/san-pham/tour-cano-4-dao-cap-treo-1-ngay/` | sau «Tour 4 đảo gồm có những điểm đến nào?» | **Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày** — {1 câu theo lịch trình trang sản phẩm} · Nút: *Xem lịch trình & đặt tour* |
| ht-en | `/en/hon-thom-cable-car/` → `/en/product/phu-quoc-cable-car-ticket-price/` | cuối mục «Hon Thom Cable Car ticket price» | **Phu Quoc Cable Car Tickets (Hon Thom)** — Round-trip tickets plus combos with the water park and Mango lunch buffet. · Nút: *See ticket options* |
| ht-vi | `/review-cap-treo-hon-thom-phu-quoc/` → `/san-pham/ve-cap-treo-hon-thom/` | sau «Lịch trình đi cáp treo Hòn Thơm 1 ngày tối ưu» | **Vé cáp treo Hòn Thơm** — Vé khứ hồi và combo kèm công viên nước, buffet Mango. · Nút: *Xem các gói vé* |
| kb-en | `/en/phu-quoc-kiss-bridge/` → `/en/product/phu-quoc-kiss-bridge-ticket/` | sau «What to do at Phu Quoc Kiss Bridge?» | **Kiss Bridge Phu Quoc Tickets** — 100,000 VND, free under 1 m. Open 07:00–17:30 and after 20:15. · Nút: *Book Kiss Bridge tickets* |
| kb-vi | `/cau-hoang-hon-phu-quoc/` → `/san-pham/ve-cau-hon-phu-quoc/` | sau «Đến Cầu Hôn Phú Quốc có gì chơi?» | **Vé Cầu Hôn Phú Quốc** — 100.000đ, trẻ dưới 1 m miễn phí. Mở cửa 07:00–17:30 và sau 20:15. · Nút: *Đặt vé Cầu Hôn* |
| rv-vi | `/rach-vem-phu-quoc/` → `/san-pham/tour-rach-vem-kham-pha-bac-dao-phu-quoc/` | sau «Đi Rạch Vẹm thế nào, kết hợp điểm nào ở Bắc đảo?» | **Tour Rạch Vẹm khám phá Bắc đảo Phú Quốc 1 ngày** — {1 câu theo lịch trình trang sản phẩm} · Nút: *Xem lịch trình tour* |

Trước khi xuất bản: mở từng trang sản phẩm kiểm lịch trình + còn bán (luật 23/11), điền câu mô tả 4i-en, 4i-vi, rv-vi theo lịch trình thật.

## E. Gộp bài — hồ sơ 3 nhóm (chưa redirect)

Backlink: chưa có nguồn số liệu backlink cho rootytrip.com (GSC → Liên kết cần xuất tay) — `[CẦN KIỂM CHỨNG]` trước khi 301.

| Nhóm | URL | GSC 28 ngày | Từ | Link nội bộ vào | Truy vấn chính |
|---|---|---|---|---|---|
| Bún quậy | `/review-bun-quay-kien-xay/` (đăng 04/2024) | 71 nhấp · 9.253 hiển thị · vt 5,6 | ~2.700 | 4 | bún quậy kiến xây (3.222) |
| | `/bun-quay-phu-quoc/` (đăng 03/2020) | 39 nhấp · 2.836 · vt 7,5 | ~5.100 | 6 | bún quậy phú quốc, bún quậy gần đây |
| Biển Phú Quốc | `/phu-quoc-la-diem-du-lich-bien-dao-dep-thu-2-the-gioi/` (tin 07/2024, không cập nhật) | 8 nhấp · 2.843 · vt 5,0 | ~1.760 | **0** | biển phú quốc (879, vt 1,2), du lịch phú quốc (715) |
| | `/bien-phu-quoc/` (cập nhật 30/11/2026) | 32 nhấp · 1.904 · vt 6,2 | ~5.400 | 12 | biển phú quốc (415, vt 2,4) |
| Cảnh đẹp | `/canh-dep-o-phu-quoc/` | 67 nhấp · 5.121 · vt 4,0 | ~4.000 | 6 | hình ảnh / ảnh / cảnh đẹp phú quốc |
| | `/nhung-danh-lam-thang-canh-phu-quoc/` | 35 nhấp · 1.074 · vt 5,8 | ~4.000 | 3 | danh lam thắng cảnh phú quốc |

Đề xuất:
1. **Bún quậy — KHÔNG gộp.** Hai ý định khác: một quán cụ thể (Kiến Xây, 3.222 hiển thị cho tên quán) vs tổng hợp «bún quậy Phú Quốc». Chỉ chồng nhau ở truy vấn «bún quậy» (462). Sửa: bài Kiến Xây bỏ nhắm «bún quậy» chung trong title/H1, link «bún quậy Phú Quốc» về bài tổng hợp.
2. **Biển Phú Quốc — NÊN gộp + 301** `/phu-quoc-la-diem-du-lich-bien-dao-dep-thu-2-the-gioi/` → `/bien-phu-quoc/`. Tin 2024 không cập nhật, 0 link nội bộ, nội dung không trùng địa danh với bài chính nhưng đang chiếm vị trí 1,2 cho «biển phú quốc». Hợp nhất: đưa đoạn «Phú Quốc được bình chọn đảo đẹp thứ 2 thế giới» (kèm nguồn bình chọn, năm) thành một mục ngắn trong `/bien-phu-quoc/`. Rủi ro: truy vấn «du lịch phú quốc» (715 hiển thị) có thể rơi — theo dõi 28 ngày. **Chờ chị duyệt lần cuối.**
3. **Cảnh đẹp — KHÔNG gộp.** Địa danh chung chỉ 4/26; một bài nhắm «hình ảnh/ảnh Phú Quốc», một bài «danh lam thắng cảnh». Sửa: bài danh lam bỏ cụm «cảnh đẹp» trong title, hai bài link chéo đúng anchor.

## F. Bảng Before/After Title & Meta 10 URL — chờ duyệt

Số GSC 08/11–05/12/2026. Title/Meta «After» giữ nguyên nháp ở báo cáo bước 1 (mục 4); bảng này bổ sung truy vấn chính, ý định, số liệu.

| # | URL | Truy vấn chính · Ý định | Hiển thị | Nhấp | CTR | Vị trí | Before → After (title) |
|---|---|---|---|---|---|---|---|
| 1 | `/en/product/vinwonders-phu-quoc-ticket/` | vin wonders, vinwonders · Giao dịch (mua vé) | 7.460 | 18 | 0,24% | 7,2 | VinWonders Phu Quoc Tickets 2026: Price & Instant Booking → VinWonders Phu Quoc Tickets: Prices, Opening Hours & Shows |
| 2 | `/ru/product/phu-quoc-safari-tickets/` | сафари парк фукуок (+цена) · Giao dịch | 7.369 | 101 | 1,37% | 5,7 | Билеты в Vinpearl Safari Фукуок - Цены и комбо → Сафари парк Фукуок (Vinpearl Safari): цены и шоу |
| 3 | `/en/product/gondola-boat-ticket/` | gondola ride phu quoc · Giao dịch | 5.813 | 51 | 0,88% | 4,0 | Grand World Gondola Boat Tickets 2026: Book Online → Gondola Ride Phu Quoc: Grand World Venice Boat Tickets |
| 4 | `/ru/product/vinwonders-phu-quoc-tickets/` | океанариум фукуок, vinwonders · Giao dịch + thông tin | 5.390 | 61 | 1,13% | 6,3 | Цены на билеты VinWonders Фукуок → VinWonders и океанариум Фукуок: цены на билеты |
| 5 | `/en/product/grand-world-phu-quoc-tickets/` | grand world show timings · Thông tin → giao dịch | 4.814 | 65 | 1,35% | 6,1 | Grand World Phu Quoc Tickets 2026: Best Price & Fast Booking → Grand World Phu Quoc Tickets & Show Timings **(chờ xác minh lịch diễn)** |
| 6 | `/en/product/phu-quoc-cable-car-ticket-price/` | phu quoc cable car ticket price · Giao dịch | 4.588 | 24 | 0,52% | 8,1 | Hon Thom Cable Car Tickets 2026: Book Online & Save → Phu Quoc Cable Car Ticket Price: Hon Thom Tickets & Combos |
| 7 | `/en/product/phu-quoc-kiss-bridge-ticket/` | kiss bridge timings, ticket · Thông tin + giao dịch | 4.472 | 28 | 0,63% | 6,1 | Kiss Bridge Phu Quoc Tickets 2026: Sunset Show & Booking → Kiss Bridge Phu Quoc: Ticket Price & Opening Hours |
| 8 | `/en/product/grand-world-phu-quoc-tour/` | grand world · Điều hướng/thông tin rộng | 4.029 | 15 | 0,37% | 4,7 | Grand World Phu Quoc Tour: Night Shows & Venice Canal → Grand World Phu Quoc Tour: Evening Trip with Hotel Pickup |
| 9 | `/symphony-of-the-sea-phu-quoc/` | show symphony of the sea phú quốc mấy giờ · Thông tin | 1.933 | 11 | 0,57% | 7,5 | Vị Trí Xem Symphony of the Sea Phú Quốc Đẹp Nhất → Symphony of the Sea Phú Quốc: Giờ Diễn, Giá Vé, Chỗ Ngồi **(chờ xác minh lịch diễn)** |
| 10 | `/lang-chai-ham-ninh-co-gi-an/` | làng chài hàm ninh, ghẹ hàm ninh · Thông tin | 150 | 1 | 0,67% | 19,3 | Làng chài Hàm Ninh: Khám phá "thiên đường" hải sản tươi sống → Làng Chài Hàm Ninh Phú Quốc: Ăn Gì, Mua Ghẹ Ở Đâu |

Meta Before/After từng URL: báo cáo bước 1, mục 4.

## G. Đính chính rootytrip.vn (chỉ sửa thông tin sai)

Ghi vào danh sách cần đính chính, **chờ đội điều hành xác nhận tình trạng chợ đêm**: `/phu-quoc-night-market/`, `/best-hotels-phu-quoc-near-night-market/`, `/how-many-days-to-spend-in-phu-quoc/`, tin `/notice-phu-quoc-night-market-officially-closed/` (đã 301 + noindex) — mốc «closed on 31 December 2025» sai: chợ được gia hạn đến 28/02/2026.

## H. Việc chờ chị

1. Đăng nhập WordPress rootytrip.com để em sửa nhóm bản dịch chợ đêm RU (T1) — có Before đã lưu `bang-chung/wpml-cho-dem-BEFORE-2026-12-08.txt`.
2. Duyệt: T2 (nhóm Đặc sản – bản Hàn), noindex file PDF bản đồ VinWonders, tách sự kiện click trong GA4.
3. Duyệt title/meta 10 URL (trừ #5, #9 chờ lịch diễn), Booking Box 10 vị trí, gộp nhóm Biển Phú Quốc.
4. Đội điều hành xác nhận: tình trạng chợ đêm 12/2026; lịch diễn Grand World và Symphony mùa 3; giờ chạy gondola.

---

## I. Đã triển khai trên rootytrip.com (08/12/2026, chị Hân duyệt) — phép kiểm 9/9 đạt, đã ghi Nhật ký

| Việc | Kết quả |
|---|---|
| T1 · WPML chợ đêm RU | Bài RU (78813) tách khỏi nhóm Chợ Dương Đông, nối vào nhóm Review chợ đêm (14296). Before/After: `bang-chung/wpml-cho-dem-BEFORE/AFTER-2026-12-08.txt`. Kiểm lại cả 5 URL hai nhóm: nhóm chợ đêm vi+en+ru đối ứng đủ; nhóm Chợ Dương Đông còn vi+en. |
| T3 · Sitemap | WPCode #87862 (filter `rank_math/sitemap/page_content`) → `page-sitemap.xml` có `/en/ /ru/ /ko/ /ja/ /zh-hans/`, lastmod theo bản dịch trang chủ — tự xuất mỗi lần dựng sitemap. |
| Chợ đêm | Chị xác nhận vẫn hoạt động 12/2026. VI review + VI tin + EN bài + RU bài đã ghi «vẫn hoạt động» từ 11/2026 → giữ; tin EN `/en/notice-phu-quoc-night-market-officially-closed/` bỏ 3 câu «ceased/closed/no longer operate» trong thân bài. **Không sửa rootytrip.vn** (chị chốt chỉ .com). |
| Symphony | Giá khán đài 700.000đ → 600.000–900.000đ tùy ngày (mùa 3) ở bảng giá + mục khán đài + meta. Title giữ, chờ duyệt nháp #9. |
| Show ONCE | `/lich-dien-show-once-vinwonders-phu-quoc/` 18h45–19h05 → 19h00–19h20 (05/12/2026–01/01/2027); `/en/vinwonders-phu-quoc/` ghi 7:00 PM; `/kinh-nghiem-du-lich-vinwonders-phu-quoc/` đã đúng 19:00–19:20, đổi địa chỉ sang «đặc khu Phú Quốc, tỉnh An Giang». |

## J. Còn lại / cần chị quyết

1. **T2 · Đặc sản ↔ bài Hàn — chẩn đoán đã sửa lại:** «Ăn uống Phú Quốc» là **chuyên mục** (term 805), không phải bài. Bản Hàn của chuyên mục có slug `phu-quoc-food-guide` **trùng** slug bài Hàn 75983 → cùng URL `/ko/phu-quoc-food-guide/`, hreflang chuyên mục và bài lẫn vào nhau. WPML vẫn ghi đúng bài Hàn là bản dịch của bài Đặc sản (5512). Cách sửa đúng: **đổi slug chuyên mục Hàn** (VD `phu-quoc-food-category`), không chuyển bài sang nhóm khác. Chờ duyệt.
2. **Show ONCE trên trang vé VinWonders VI & EN:** lịch show nằm trong khung dữ liệu sản phẩm (ACF), phải sửa qua trang chỉnh sản phẩm — làm đợt sau. Còn 37 trang khác nhắc ONCE (tour trọn gói, bài show diễn, trang ja/ko…) với giờ 18h45/19h30/7 PM… — danh sách `bang-chung/once-pages-2026-12-08.json`, chờ duyệt phạm vi.
3. **Gondola giờ vàng 16:30–19:30:** chưa chèn (trang sản phẩm, sửa qua trang chỉnh sản phẩm).
4. Nhóm Review chợ đêm còn một bản ZH nói về VuiFest/Sunset Bazaar (không xuất hreflang) — NGHI VẤN ghép lệch, kiểm sau.

**T2 đã sửa (08/12/2026):** slug chuyên mục Hàn 1888 «푸꾸옥 맛집» đổi `phu-quoc-food-guide` → `phu-quoc-food-kr` (theo quy ước `-kr` như `phu-quoc-travel-tips-kr`). Sau khi xoá cache: nhóm Đặc sản (vi/en/zh/ko bài 75983) và chuyên mục Ăn uống (vi/en/ja/ru/zh/ko `/ko/phu-quoc-food-kr/`) đối ứng đủ; phép kiểm 3/3, đã ghi Nhật ký. URL cũ `/ko/phu-quoc-food-guide/` vẫn là bài Hàn (trước đó URL này cũng hiển thị bài) nên không cần redirect. Before/After: `bang-chung/wpml-dac-san-ko-*.txt`.

**Trang sản phẩm (08/12/2026) — phép kiểm 4/4, đã ghi Nhật ký:**
- Vé VinWonders VI (1524) & EN (24348): lịch show ONCE vốn đã ghi 19:00–19:20 → thêm mốc áp dụng 05/12/2026–01/01/2027 (3 khối ACF bản VI + mô tả); địa chỉ Kiên Giang → đặc khu Phú Quốc, tỉnh An Giang.
- Gondola EN (24352): thêm dòng «Golden hour: 16:30 – 19:30» dưới giờ chạy; địa chỉ → An Giang. Gondola VI (2478): thêm lưu ý «Khung giờ vàng: 16:30 – 19:30» vào mục lưu ý ACF; **không đụng** khung giá/giờ của giao diện vé mới (phiên «trang vé tham quan» đang quản lý).
- ⚠ Giờ chạy thuyền **lệch giữa hai bản**: EN «06:00 – 11:30 và 15:30 – 18:45», VI «07:30 – 10:30 và 15:30 – 18:45». Chị dặn giữ nguyên → chưa sửa; cần chốt giờ sáng đúng để đồng bộ.
- Còn 37 trang khác nhắc show ONCE (tour trọn gói, bài show diễn, trang ja/ko) — chờ chốt phạm vi.

**Giờ chạy thuyền gondola (chị Hân xác nhận 08/12/2026: 09:00–12:30 & 14:00–22:00, khung mở rộng 16/08–30/12/2026) — phép kiểm 7/7, đã ghi Nhật ký:**
- Vé thuyền Venice VI (2478): «Sáng 07:30–10:30 · Chiều 15:30–18:45» → «Sáng 09:00–12:30 · Chiều 14:00–22:00 (16:30–19:30 đẹp nhất)» + dòng mốc áp dụng; lưu ý giờ vàng «thuyền chạy đến 22:00».
- Gondola EN (24352): Time → 09:00–12:30 and 14:00–22:00 daily (extended schedule 16 Aug – 30 Dec 2026); golden hour «boats run until 22:00».
- Còn ghi giờ thuyền cũ «07:30 – 10:30» trên **trang vé Grand World** VI `/san-pham/ve-grand-world-phu-quoc/`, RU, KO, ZH (khối ACF) — chưa sửa, chờ chị cho đồng bộ. Danh sách quét: `bang-chung/gondola-hours-scan-2026-12-08.json`.
- Sau 30/12/2026 giờ mở rộng hết hiệu lực → cần giờ chạy từ 31/12 để cập nhật tiếp.

**Đồng bộ giờ thuyền trên trang vé Grand World (08/12/2026):** VI (58845), RU (66516), KO (58847), ZH (66498) — mỗi trang 7 trường (mô tả + ACF/`rt_vtq_*`: điểm nổi bật, thông số, cách dùng vé gói 1 & 5, FAQ, giờ vận hành) đổi 07:30–10:30 & 15:30–18:30 → 09:00–12:30 & 14:00–22:00; bản VI ghi thêm «khung giờ mở rộng 16/08–30/12/2026» ở mục giờ vận hành. Phép kiểm 4/4, đã ghi Nhật ký. Đã báo phiên «trang vé tham quan» để không ghi đè từ dữ liệu local.

## K. Gỡ cam kết chưa xác minh + đổi địa chỉ hành chính trên 10 URL (08/12/2026, chị Hân duyệt) — phép kiểm 17/17, đã ghi Nhật ký

Quét lại 10 URL trên trang thật: 31 chỗ khớp «best price / instant / 24/7 / Kiên Giang / лучш». Phân loại từng chỗ:

| Trang | Đã sửa (thân trang) | Giữ / chờ |
|---|---|---|
| Vé Grand World EN (58846) | «best prices» → «transparent prices»; «Best Price Guarantee» → «Transparent Pricing» (mô tả + trường ACF); «Instant confirmation» → «Confirmation»; «24/7 Local Support» → «Local Support» | Title «…2026: Best Price & Fast Booking» chờ bảng Title/Meta (mục F). «Official Agent – Direct partner of Sun Group & Vin Group» + mục «Official agent of SunGroup, VinGroup»: **giữ** — chị Hân xác nhận 08/12/2026 Rooty có hợp đồng đại lý chính thức Sun Group/Vingroup (65 chỗ trên trang vé 6 ngôn ngữ, không sửa) |
| Vé VinWonders EN (24348) | «instant e-vouchers» → «e-vouchers» | Title «Instant Booking» chờ mục F |
| Tour Grand World EN (26166) | «Policy: Best price with nice service» → «Free cancellation up to 3 days before the tour»; «Contact us for the best price» → «Contact us for current prices» | — |
| Vé Cầu Hôn EN (58896) | «…Phu Quoc Island, Kien Giang Province» → «Phu Quoc Special Zone, An Giang Province» | Meta còn «Sunset Show / Kiss of the Sea» chờ mục F. Mục «Official agent» giữ (đã xác nhận). **Bảng giá show 200.000/250.000/350.000đ («Local residents (Kiên Giang ID)») chưa có nguồn — `[CẦN KIỂM CHỨNG]`, chưa sửa** |
| Vé Safari RU (66436) | «коммуна Гань Дау, город Фукуок, провинция Кьензянг» → «Гань Дау, особая зона Фукуок, провинция Анзянг» | — |
| Làng chài Hàm Ninh (14260, URL hiện tại `/lang-chai-ham-ninh-phu-quoc/`) | 5 địa chỉ → «đặc khu Phú Quốc, tỉnh An Giang», bỏ mã bưu chính 920000 | Giữ câu lịch sử «công nhận là một phần thuộc tỉnh Kiên Giang». Còn lỗi gõ «1.00.000 VNĐ» (Lotus Home) — chưa sửa vì không rõ giá đúng |
| Mọi trang | — | Chân trang «GP do Sở KH&ĐT Kiên Giang cấp 09/11/2018» là **sự thật lịch sử**, giữ. «лучшие места» trên vé VinWonders RU là tên hộp tour, không phải cam kết |

## L. «Chỉnh hết» (chị Hân duyệt 08/12/2026 chiều) — phép kiểm 28/28, đã ghi Nhật ký

| Việc | Kết quả |
|---|---|
| Title/Meta 8 URL (mục F, trừ #5 Grand World, #9 Symphony chờ lịch diễn) | Áp đúng nháp mục 4 báo cáo bước 1 qua Rank Math. Dữ kiện trong meta đã đối chiếu trang thật. Vé Cầu Hôn EN: thân trang còn «50,000 VND/person» → 100,000 VND (giá một mức đã chốt) |
| Bài Kiến Xây, bài danh lam thắng cảnh | Kiểm lại: title không còn tranh cụm chung, hai cặp bài đã link chéo → **không cần sửa** |
| Mở đầu bài 3N2Đ EN | Viết lại thành câu trả lời lịch 3 ngày (luật GEO) |
| Booking Box 10 vị trí | Chèn đúng 1 hộp/bài, cuối mục đã duyệt; giao diện + đẩy `booking_box_click` vào dataLayer bằng WPCode #87882 (chỉ bài viết) |
| GA4 tracking | GTM phiên bản 19 (nhập hợp nhất, 10 mục mới, 0 sửa/xoá thẻ cũ): thẻ GA4 `booking_box_click` (box_id, link_url), `contact_hotline` (tel:), `contact_zalo` (zalo.me), `contact_whatsapp` (wa.me/whatsapp.com). Kiểm thật: request GA4 `en=booking_box_click&ep.box_id=kb-vi` trả 204 (2 lượt bấm thử 08/12 ~17:30). File nhập: `gtm/gtm-import-booking-box-contact-2026-12-08.json` |
| GA4 «click» key event | **Chưa bỏ đánh dấu** «click» là key event: có thể đang được nhập sang Google Ads làm chuyển đổi — bỏ sẽ ảnh hưởng đặt giá thầu Ads. Báo cáo từ nay đọc `purchase`/`generate_lead` là chuyển đổi; `contact_*`, `booking_box_click` là tương tác. Chờ chị xác nhận phía Ads rồi mới đổi trong GA4 |
| **Lỗi lớn phát hiện khi chèn hộp: bài Rạch Vẹm bị ẩn gần hết thân bài** | Khung Google Maps thiếu `</iframe></div>` (mã bookmark TinyMCE nằm thay chỗ) → trình duyệt coi ~10.700 ký tự sau đó là nội dung dự phòng của iframe, không hiển thị. Đã sửa; quét 366 bài 6 ngôn ngữ — không bài nào khác bị. 12+ bài còn mã bookmark rỗng nhưng iframe đóng đủ (vô hại) |
| Noindex file PDF bản đồ VinWonders | **Chưa làm**: cần thêm header ở máy chủ (`.htaccess`); sửa sai có thể làm cả web lỗi 500 → nhờ hosting thêm: `<Files "ban-do-vinwonders-phu-quoc.pdf"> <IfModule mod_headers.c> Header set X-Robots-Tag "noindex" </IfModule> </Files>` |
| Show ONCE 42 trang | Chỉ 2 trang ghi giờ sai: tour 3N2Đ VinWonders Safari (18h00 → 19h00–19h20, lịch 05/12/2026–01/01/2027), tour Vinpearl 3N2Đ (18h45 → 19h00–19h20). Còn lại chỉ nhắc tên show hoặc giờ khác (ăn tối, kết thúc tour). **NGHI VẤN**: trang vé Grand World VI/RU/KO/ZH và bài nhạc nước Grand World VI/EN liệt «Once Show» là show của Grand World — ONCE diễn ở VinWonders → chờ chị xác nhận |
| Quét 8 nhóm lỗi toàn blog (app `rooty-chan-doan`, 366 bài) | Nạp 318 dòng vào B5 (đợt «Quét tự động 08/12/2026»). Đã sửa phần ĐÃ KIỂM: 4 bài KO bỏ «2026» khỏi title (thân bài không nhắc năm), 2 bài thông báo EN mỏng → noindex. Bài ZH `/zh-hans/phu-quoc-food-2026/` năm chỉ ở slug → chờ duyệt 301. Còn lại NGHI VẤN (Thiếu trải nghiệm 31, Lạc chủ đề 12, Trùng từ khoá 12, Thương mại 67) và Tác giả 189 (một tác giả 52% bài) — cần người đọc từng bài, chưa sửa |
| Gộp + 301 biển Phú Quốc | **Hoãn**: Google đang chạy December 2026 core update (từ 24/11) và spam update (từ 08/12) — không 301/gộp bài trong lúc đợt chạy; cần backlink trước |

**ONCE không thuộc Grand World (chị Hân xác nhận 08/12/2026):** gỡ «Once Show» khỏi danh sách show Grand World trên trang vé VI (58845), RU (66516), KO (58847), ZH (66498); bài nhạc nước VI (11342) và EN (32385) sửa thành 2 show Grand World + ghi rõ ONCE diễn ở VinWonders, giờ ONCE 18h45/6:30 pm → 19:00–19:20 (lịch 05/12/2026–01/01/2027). Phép kiểm 14/14, đã ghi Nhật ký. Mô tả sản phẩm (description) — không nằm trong trường `rt_vtq_*` của phiên trang vé.

## M. Nghiệm thu toàn bộ Nhật ký (09/12/2026)
Chạy «Thanh tra» cả 2 web. Kết quả cuối: **rootytrip.com 0 dòng không đạt** (630+ đạt; 270 dòng cũ chưa có phép kiểm), **rootytrip.vn 139/139 đạt**.
- Lỗi thật đã sửa: (1) 8 tour .vn mất dòng «Contact us: (+84) 915 708 328» khi viết lại → thêm lại; (2) trang EN «Top Phu Quoc Day Trips» (Elementor 31008) còn câu khuyên ngắm hoàng hôn trên Cầu Hôn → sửa theo quy định vé (đã kiểm dữ liệu Elementor là tiếng Anh trước khi lưu).
- Phép kiểm đã cũ được cập nhật có ghi lý do: 7 bài KO (KakaoTalk được giữ), 4 bài đã gộp 301 (vinpearl, Symphony RU, biển Việt Nam, Hàm Ninh 14278), 1 trang 410, trang EN đã về tiếng Anh, /author/rootytrip/ nay là trang «Ban biên tập», 4 dòng giao diện vé mới (phiên trang vé sửa: giao diện tắt từ 05/12 chờ sếp duyệt, kiểm qua ?giao_dien=moi).
