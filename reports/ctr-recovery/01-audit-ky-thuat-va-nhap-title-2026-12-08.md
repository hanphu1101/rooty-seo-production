# CTR Recovery rootytrip.com — Bước 1: Audit kỹ thuật, bài chợ đêm RU, nháp Title/Meta (08/12/2026)

Chị Hân duyệt hướng 08/12/2026. File này: kết quả audit + nháp để **duyệt trước khi sửa web**. Chưa sửa gì trên website.

Baseline đã lưu (GSC 28 ngày **08/11–05/12/2026**, rootytrip.com):
- `baseline-trang-2026-11-08_2026-12-05.csv` — 1.449 trang (nhấp, hiển thị, CTR, vị trí)
- `baseline-truyvan-trang-2026-11-08_2026-12-05.csv` — 27.759 cặp truy vấn × trang
- `123-url-ctr-thap.csv` — đủ 123 URL (≥ 1.000 hiển thị, vị trí 4–10,5, CTR < 2,5%) + 3 truy vấn chính mỗi URL

Organic Conversion chưa có trong baseline (GA4 rootytrip.com cần lấy riêng chỉ số chuyển đổi/đơn hàng) — **chưa làm**.

---

## 1. Audit hreflang · canonical · WPML · indexability — 5 cụm ưu tiên

Phạm vi: 16 URL gốc (VinWonders, Safari, Gondola, Cáp treo Hòn Thơm, Kiss Bridge + Grand World, Ocsen, chợ đêm RU) → đi theo hreflang ra **63 URL**, 6 ngôn ngữ (vi, en, ru, ko, ja, zh-hans). Mỗi URL: mã HTTP (không theo redirect), `<html lang>`, canonical, `<link hreflang>`, meta robots, title/H1.

**Kết quả — ĐÃ KIỂM:**

| Hạng mục | Kết quả |
|---|---|
| HTTP | 63/63 trả 200 |
| Canonical | 63/63 tự trỏ về chính URL |
| Robots | Không trang nào noindex |
| Hreflang tự trỏ + đối ứng | Đủ ở mọi cặp (A khai B thì B khai lại A) |
| `html lang` khớp mã hreflang | Khớp (vi-VN, en-US, ru-RU, ko-KR, ja, zh-hans) |
| x-default | Trỏ về bản tiếng Việt — đúng với site gốc tiếng Việt, **không phải lỗi** |
| Chữ đúng ngôn ngữ | Đúng. (Script đầu tiên báo nhầm 6 trang `ja` là «chữ Trung» — kiểm lại có chữ kana tiếng Nhật, tức đúng.) |

→ **Không có lỗi hreflang/canonical ở 5 cụm ưu tiên.** Việc người Việt gõ «vin wonders» thấy trang tiếng Anh (`/en/product/vinwonders-phu-quoc-ticket/` 1.248 hiển thị, 0 nhấp) **không do cấu hình hreflang** — hreflang chỉ là gợi ý, Google đang chọn trang EN cho truy vấn không dấu. Đề xuất xử lý bằng nội dung (title/meta trang VI `/san-pham/ve-vinwonders-phu-quoc/` khớp «vin wonders/vinwonders», link nội bộ tiếng Việt về trang VI), **không sửa cấu hình toàn site**.

**Lỗi thật phát hiện — ĐÃ KIỂM (bằng chứng HTML):**

**L1. Bài RU «Ночной рынок» bị ghép nhầm nhóm bản dịch (WPML).** Bài chợ đêm bản RU đang là bản dịch của bài *Chợ Dương Đông* (chợ ban ngày), không phải bài *Chợ đêm*:

```html
<!-- https://rootytrip.com/ru/phu-quoc-night-market/  (title: «Ночной рынок Фукуока: что поесть и купить») -->
<link rel="alternate" hreflang="vi" href="https://rootytrip.com/cho-duong-dong-phu-quoc/" />      ← «Chợ Dương Đông Phú Quốc: Ăn Gì, Mua Gì»
<link rel="alternate" hreflang="en" href="https://rootytrip.com/en/duong-dong-market/" />         ← «Duong Dong Phu Quoc Market»
<link rel="alternate" hreflang="ru" href="https://rootytrip.com/ru/phu-quoc-night-market/" />
<link rel="alternate" hreflang="x-default" href="https://rootytrip.com/cho-duong-dong-phu-quoc/" />
```
Nhóm đúng của chợ đêm đang tồn tại riêng, **thiếu RU**:
```html
<!-- https://rootytrip.com/review-cho-dem-phu-quoc/ -->
<link rel="alternate" hreflang="vi" href="https://rootytrip.com/review-cho-dem-phu-quoc/" />
<link rel="alternate" hreflang="en" href="https://rootytrip.com/en/phu-quoc-night-market/" />
```
**Sửa đề xuất (After):** trong WPML, gỡ bài RU khỏi nhóm *Chợ Dương Đông*, gắn vào nhóm *Review chợ đêm* (vi `/review-cho-dem-phu-quoc/`, en `/en/phu-quoc-night-market/`, ru `/ru/phu-quoc-night-market/`). Nhóm *Chợ Dương Đông* sẽ còn vi + en (RU để trống hoặc dịch sau). Chỉ sửa 1 bài, không đụng cấu hình WPML toàn site. **Chờ duyệt.**

**L2. Nhóm tin chợ đêm tự mâu thuẫn giữa hai ngôn ngữ:**
```html
<!-- VI: https://rootytrip.com/cho-dem-phu-quoc-chinh-thuc-dung-hoat-dong/ -->
<title>Chợ đêm Phú Quốc 2026: vẫn hoạt động, dời vào sâu khu Bạch Đằng - Rootytrip
<link rel="alternate" hreflang="en" href="https://rootytrip.com/en/notice-phu-quoc-night-market-officially-closed/" />  ← bản EN ghi «officially closed»
```
Slug VI «chinh-thuc-dung-hoat-dong» + title «vẫn hoạt động» + bản EN «officially closed» → ba thông điệp khác nhau. Xem mục 2.

---

## 2. Bài chợ đêm Phú Quốc — kiểm nội dung + tình trạng thực tế

**Bản RU `/ru/phu-quoc-night-market/`** (cập nhật 23/11/2026, 1.251 từ, 5.698 hiển thị/28 ngày): viết như chợ đang mở — «Работает по вечерам, обычно примерно с 18:00 до 23:00», «Дуонг-Донг, улица Bạch Đằng, у Динь Кау»; có câu hạn đóng cửa «отсрочили до 28 февраля 2026 года, а власти … подтвердили, что рынок не будут закрывать (газета Tiền Phong, 1 апреля 2026)».

**Tình trạng thực tế theo báo chí — NGHI VẤN (nguồn mâu thuẫn, chưa xác minh tận nơi):**
- Hợp đồng thuê đất 10 năm hết **31/12/2025**; đặc khu cho hơn 100 gian hàng kinh doanh **đến hết 28/02/2026** ([VTV](https://vtv.vn/cho-dem-phu-quoc-dung-hoat-dong-sau-tet-nguyen-dan-2026-100260111074711843.htm), [Phụ Nữ](https://www.phunuonline.com.vn/cho-dem-phu-quoc-se-cham-dut-hoat-dong-sau-ngay-28-2-a1575692.html), [Dân Việt](https://danviet.vn/chinh-thuc-dung-hoat-dong-cho-dem-phu-quoc-sau-10-nam-hoat-dong-vi-sao-d1393095.html)).
- **01/04/2026**: Chủ tịch UBND đặc khu khẳng định **không dẹp chợ đêm, sẽ bố trí địa điểm mới** ([Thanh Niên](https://thanhnien.vn/phu-quoc-khang-dinh-khong-dep-cho-dem-se-bo-tri-dia-diem-moi-185260401114219629.htm), [Tuổi Trẻ](https://tuoitre.vn/phu-quoc-khang-dinh-se-khong-dep-bo-cho-dem-vi-day-la-kinh-te-dem-cua-dao-20260401100446852.htm)).
- Sau đó các nguồn mâu thuẫn: bài VI của Rootytrip (11/2026) ghi «vẫn hoạt động, dời vào sâu khu Bạch Đằng»; veve.vn (10/2026) ghi «Bạch Đằng đã đóng» sau 28/02/2026.

→ **Chưa cập nhật bài RU.** Cần người ở Phú Quốc (anh Nguyên/đội điều hành) xác nhận tận nơi: tháng 12/2026 chợ đêm có họp không, ở đâu (trong khu Bạch Đằng hay địa điểm mới), giờ họp. Có xác nhận → đồng bộ cả nhóm VI/EN/RU + tin + các bài rootytrip.vn.

⚠ **Liên quan rootytrip.vn:** ngày 04/12 em đã sửa 4 bài .vn theo thông báo cũ của Rooty («closed on 31 December 2025»). Theo báo chí, mốc đúng là **chợ được gia hạn đến 28/02/2026**, sau đó đặc khu nói sẽ bố trí chỗ mới. Các bài .vn cần sửa lại cùng đợt khi có xác nhận tình trạng hiện tại: `/phu-quoc-night-market/`, `/best-hotels-phu-quoc-near-night-market/`, `/how-many-days-to-spend-in-phu-quoc/`, `/sunset-town-phu-quoc/` (dòng nhắc chợ), tin `/notice-phu-quoc-night-market-officially-closed/`.

---

## 3. Thông tin sai / chưa xác minh trên 10 trang — ĐÃ KIỂM

| Trang | Vấn đề |
|---|---|
| `/en/product/vinwonders-phu-quoc-ticket/`, `/ru/product/vinwonders-phu-quoc-tickets/`, `/en/product/gondola-boat-ticket/` | Địa chỉ còn «Kien Giang» → An Giang (địa danh hành chính mới) |
| `/en/product/phu-quoc-kiss-bridge-ticket/` | Title «Sunset Show», meta «Enjoy sunset views, the Kiss of the Sea show» — trái quy định đã chốt: vé thường **bị mời ra lúc 17:30**, vé Cầu Hôn **không kèm** show Kiss of the Sea (ngược lại: vé show Symphony mới kèm vé Cầu Hôn) |
| `/en/product/gondola-boat-ticket/` | «Time: 06:00 – 11:30 and 15:30 – 18:45» — chưa có nguồn trong wiki `[CẦN KIỂM CHỨNG]` |
| `/en/product/grand-world-phu-quoc-tickets/` | Truy vấn chính là «show timings» nhưng trang **không có giờ diễn** — title nói «timings» là sai nếu chưa bổ sung giờ `[CẦN KIỂM CHỨNG giờ show]` |
| `/symphony-of-the-sea-phu-quoc/` | Meta «giá vé từ 700.000đ» — wiki: giá Symphony đổi theo ngày (600.000–900.000đ, VD 10/01/2027: 750.000/600.000; 24/12: 900.000) → «từ 700.000đ» sai; truy vấn chính «show symphony mấy giờ» (265 hiển thị) cần giờ diễn có nguồn; đồng bộ tên **Season 3** |
| `/lang-chai-ham-ninh-co-gi-an/` | 150 hiển thị, vị trí 19 — không phải trang CTR; bản .vn ghi «cầu gỗ Hàm Ninh đang sửa (2026)» → kiểm bài VI còn nhắc «đi bộ ra cầu cảng» không `[CẦN KIỂM CHỨNG tình trạng cầu]` |
| 6 trang vé EN/RU | Title gắn «2026» + «Best Price / best offers / 24h support / instant» — cam kết chưa xác minh, năm trên title dễ thành «fake freshness» khi qua năm |

---

## 4. Nháp Title/Meta — chờ duyệt

Nguyên tắc: khớp truy vấn chính (GSC 28 ngày), không gắn năm, không «best price/24h», không giá cụ thể trên title (giá đổi theo ngày); số giờ/giá trong meta chỉ dùng khi đã có trên trang + quy định đã chốt.

| # | Trang · truy vấn chính | Title hiện tại | **Title đề xuất** | **Meta đề xuất** |
|---|---|---|---|---|
| 1 | `/en/product/vinwonders-phu-quoc-ticket/` · vin wonders, vinwonders, vinwonders phu quoc | VinWonders Phu Quoc Tickets 2026: Price & Instant Booking | VinWonders Phu Quoc Tickets: Prices, Opening Hours & Shows (58) | VinWonders Phu Quoc ticket prices for adults, children and seniors, opening hours 09:00–21:00 and the daily show schedule. Book online with Rooty Trip. (151) |
| 2 | `/ru/product/phu-quoc-safari-tickets/` · сафари парк фукуок (+цена) | Билеты в Vinpearl Safari Фукуок - Цены и комбо | Сафари парк Фукуок (Vinpearl Safari): цены и шоу (48) | Цены на билеты в сафари парк Фукуок (Vinpearl Safari) для взрослых, детей и пожилых, расписание шоу и кормления животных. Онлайн-бронирование Rooty Trip. (152) |
| 3 | `/en/product/gondola-boat-ticket/` · gondola ride phu quoc, venice boat ride | Grand World Gondola Boat Tickets 2026: Book Online | Gondola Ride Phu Quoc: Grand World Venice Boat Tickets (53) | Take a gondola ride on Grand World's Venice-style canal in Phu Quoc: ticket price, what the ride includes and how to book online with Rooty Trip. (146) |
| 4 | `/ru/product/vinwonders-phu-quoc-tickets/` · океанариум фукуок, vinwonders | Цены на билеты VinWonders Фукуок | VinWonders и океанариум Фукуок: цены на билеты (46) | Билеты в VinWonders Фукуок с океанариумом: цены для взрослых, детей и пожилых, часы работы 09:00–21:00 и расписание шоу. Бронирование в Rooty Trip. (146) |
| 5 | `/en/product/grand-world-phu-quoc-tickets/` · grand world show timings | Grand World Phu Quoc Tickets 2026: Best Price & Fast Booking | Grand World Phu Quoc Tickets & Show Timings (43) — **chỉ dùng khi đã thêm giờ show có nguồn vào trang** | Grand World Phu Quoc tickets and show timings: Tinh Hoa Viet Nam show, Teddy Bear Museum and gondola rides on the Venice canal. Book online with Rooty Trip. (150) |
| 6 | `/en/product/phu-quoc-cable-car-ticket-price/` · phu quoc cable car ticket price | Hon Thom Cable Car Tickets 2026: Book Online & Save | Phu Quoc Cable Car Ticket Price: Hon Thom Tickets & Combos (57) | Hon Thom cable car ticket prices for adults and children, plus combos with the water park and Mango lunch buffet. Book e-tickets with Rooty Trip. (144) |
| 7 | `/en/product/phu-quoc-kiss-bridge-ticket/` · kiss bridge timings, kiss bridge ticket | Kiss Bridge Phu Quoc Tickets 2026: Sunset Show & Booking | Kiss Bridge Phu Quoc: Ticket Price & Opening Hours (49) | Kiss Bridge (Cau Hon) ticket in Sunset Town: 100,000 VND, free under 1 m. Open 07:00–17:30 and after 20:15; regular tickets must leave at 17:30. (147) |
| 8 | `/en/product/grand-world-phu-quoc-tour/` · grand world, grand world phu quoc | Grand World Phu Quoc Tour: Night Shows & Venice Canal | Grand World Phu Quoc Tour: Evening Trip with Hotel Pickup (55) | Afternoon-to-evening Grand World Phu Quoc tour with hotel pickup from 15:00: Venice-style canal, cultural landmarks and free time for photos. (139) |
| 9 | `/symphony-of-the-sea-phu-quoc/` · show symphony of the sea phú quốc mấy giờ | Vị Trí Xem Symphony of the Sea Phú Quốc Đẹp Nhất | Symphony of the Sea Phú Quốc: Giờ Diễn, Giá Vé, Chỗ Ngồi (55) — **cần giờ diễn có nguồn trong bài** | Show Symphony of the Sea mùa 3 ở Bãi Khem diễn mấy giờ, giá vé thay đổi theo ngày và nên ngồi đâu xem pháo hoa đẹp; vé show kèm vé vào Cầu Hôn. (148) |
| 10 | `/lang-chai-ham-ninh-co-gi-an/` · làng chài hàm ninh, ghẹ hàm ninh | Làng chài Hàm Ninh: Khám phá "thiên đường" hải sản tươi sống | Làng Chài Hàm Ninh Phú Quốc: Ăn Gì, Mua Ghẹ Ở Đâu (49) | Kinh nghiệm đi làng chài Hàm Ninh Phú Quốc: món nên thử, chỗ mua ghẹ Hàm Ninh, cách hỏi giá hải sản trước khi gọi món và đường đi từ Dương Đông. (147) |

Dữ kiện dùng trong meta: giờ VinWonders 09:00–21:00 (trang sản phẩm); giá cao tuổi VinWonders/Safari (wiki 04.2, trang vé 04/12); giá + giờ Cầu Hôn, vé Symphony kèm Cầu Hôn (quy định chị Hân xác nhận 28/11); combo cáp treo + công viên nước + buffet Mango (trang sản phẩm); đón khách 15:00 tour Grand World (lịch trình trang sản phẩm); Symphony ở Bãi Khem, mùa 3 (trang Symphony rootytrip.vn).

---

## 5. Việc tiếp theo (theo thứ tự chị duyệt)

1. **Chị duyệt** mục 1 (L1 — sửa nhóm bản dịch RU chợ đêm) và mục 4 (title/meta, có thể sửa câu chữ).
2. **Xác minh tận nơi** tình trạng chợ đêm (mục 2) → đồng bộ VI/EN/RU + rootytrip.vn.
3. Bổ sung giờ show Grand World, giờ Symphony, giờ gondola có nguồn → mới dùng title #5, #9.
4. Bước 3 kế hoạch: phân loại đủ 39 truy vấn chia hiển thị (Primary URL + intent), Booking Box 5 cụm.
5. Bước 4: hồ sơ gộp 3 cặp blog (URL nguồn → đích, GSC, backlink, phương án hợp nhất) — chờ duyệt lần cuối.
6. Đo lại 7/14/28 ngày sau mỗi lần sửa; không kết luận khi core update tháng 12 còn chạy.
