# Trang làm SEO — 10 bước, lưu trên Lark Base

Trang web chạy trên máy để **làm và theo dõi toàn bộ SEO** của rootytrip.com theo 10 bước, 5 giai đoạn. Mỗi tab = một bước, gồm **hướng dẫn chi tiết** (mục tiêu · cách làm · đạt khi · lệnh cho Claude) và **bảng dữ liệu** để làm việc ngay trên trang (thêm, sửa, xoá, lọc, tìm).

```bash
python -X utf8 app/server.py      # → http://localhost:8010
```

## Các tab

| Giai đoạn | Tab | Bảng Lark | Làm gì trên trang |
|---|---|---|---|
| — | **🩺 Chẩn đoán rớt top** | (dùng các bảng khác) | Một nút chạy 4 bước: GSC tìm ngày rớt → đối chiếu core/spam update chính thức → quét toàn bộ bài blog mọi ngôn ngữ qua WordPress REST API tìm 8 loại lỗi (ĐÃ KIỂM / NGHI VẤN) + GEO + chính sách spam → thứ tự sửa. Lỗi tự nạp vào B5 · Sửa lỗi từng trang; báo cáo lưu `reports/chan-doan-rot-top-*.md`. Gõ một câu với Claude Code: skill `/rooty-chan-doan` |
| — | **Tổng quan** | — | Thẻ tiến độ của cả 10 bước + nhật ký; bấm thẻ để mở bước |
| 1 · Discovery | **B1 · Khách hàng & hành trình** | Nguồn dữ liệu khách, Khách hàng, Hành trình khách | ① 9 nguồn dữ liệu cần thu (kèm mẫu khảo sát `quy-trinh/mau-khao-sat-khach.md`) · ② thẻ chân dung đủ 5 phần (nhân khẩu học, tâm lý & lối sống, nhu cầu & động cơ, điểm đau, hành vi tiêu dùng) · ③ bản đồ hành trình 5 giai đoạn × điểm chạm, cảm xúc, rào cản, cơ hội — lọc theo nhóm khách |
| | **B2 · Từ khoá** | Từ khoá gốc, Từ khoá | ① 20 seed mẫu (tên sản phẩm, thương hiệu, tính năng, nhu cầu, địa điểm) + nút **Mở rộng bằng gợi ý Google** (chạy nền) · ② link công cụ (Keyword Planner, GSC, Ahrefs/Semrush, Keywordtool.io) · ③ Nhập CSV mọi công cụ (kể cả file UTF-16 của Keyword Planner), tự đoán ý định Informational/Navigational/Commercial/Transactional, Xuất CSV |
| | **B3 · Cụm chủ đề & silo** | Từ khoá (cột Nhóm URL, Cụm), Trang đích | Bảng cụm: mỗi nhóm URL = 1 bài, tổng lượng tìm, gợi ý Pillar (3.000–5.000 từ) / Cluster (1.000–2.000 từ). Nút **Gợi ý gom nhóm tự động**, **Tạo bài cho nhóm chưa có trang** (đưa vào B6), **Xuất CSV** cho Excel/Sheets |
| | **B4 · Đối thủ** | Đối thủ, Từ khoá đối thủ | Điểm mạnh (nội dung, backlink, UX/tốc độ, thương hiệu/giá) & điểm yếu (content gap, bài cũ, chuyển đổi); nút **Soi website** (tốc độ, title/meta, H1, schema, hreflang, sitemap). Nhập CSV organic keywords từ Ahrefs/Semrush → **Phân loại Common/Gap** → **Chuyển Gap sang Từ khoá** |
| 2 · Improving | **B5 · Audit 5 hạng mục** | Checklist audit | 74 mục chia 5 hạng mục **Technical SEO · Silo · UX/UI · Onsite · Entity**, mỗi hạng mục có thẻ điểm %. Nút **Kiểm tự động** chấm 58 mục (robots, sitemap, meta robots, 404/5xx, redirect, SSL/HSTS, CWV mobile + desktop, schema, hreflang, bot AI · tầng danh mục, breadcrumb, cụm/Pillar, phễu TOFU–MOFU–BOFU, trang mồ côi, link nội bộ · ô tìm kiếm, CTA Zalo/gọi, GA4/GTM · title, meta, H1, H2, trang mỏng, trùng lặp, ảnh alt/WebP/dung lượng · NAP trên web, schema Organization, Person, hồ sơ & citation). Nút **Chạy crawl** quét toàn site |
| | **B5 · Danh sách lỗi & sửa** | Audit, Sửa lỗi từng trang | Lỗi gom từ crawl + GEO audit; mỗi lần crawl lại tự thêm lỗi mới, đóng lỗi đã hết, mở lại lỗi tái phát (chỉ tự đóng khi crawl quét hết site). **Sửa lỗi từng trang**: nhập báo cáo lỗi .xlsx (mỗi tab một loại lỗi, có cột URL / Các URL) → mỗi lỗi × trang một dòng, trạng thái Mới → Đã xác nhận → Đang sửa → Đã sửa (+ Sửa chưa đạt, Tái phát, Hết lỗi, Không phải lỗi, Bỏ qua); đánh dấu Đã sửa tự ghi ngày sửa + chụp lượt nhấp/vị trí GSC làm mốc trước; **Kiểm lại trang** (máy tự kiểm link tự thân, đổi năm giả); **Đo hiệu quả** sau ≥ 4 tuần, so nhóm đã sửa với nhóm chưa sửa (đối chứng) theo từng loại lỗi; nhập đợt quét mới tự đóng lỗi đã hết và đánh dấu tái phát |
| | **B5 · Kiểm nhiều website** | Kiểm nhiều website | Dán tối đa 50 địa chỉ/lần, kiểm song song 4 cái: tên miền → 34 mục tự động như B5 (robots, sitemap, HTTPS/HSTS, tốc độ, bot AI, canonical, hreflang, schema, NAP, ảnh…); link bài → chấm GEO + onpage. Ra điểm %, “Lỗi cần sửa” xếp 🔴 trước, lọc theo nhóm (công ty / đối thủ / khách), Kiểm lại, Xuất CSV |
| 3 · Create & Optimize | **B6 · Content** | Bài viết | Kanban 6 trạm, chấm 4 cổng QC, khoá chuyển trạm khi chưa PASS. Mỗi bài có: ① **Search Intent** (Thông tin/Điều hướng/Cân nhắc/Mua + định dạng phù hợp, nút suy ý định từ nhóm từ khoá B3) · ② **Phân tích SERP** (mở Google đúng từ khoá, ghi loại trang top 10, tick Featured Snippet/PAA/Local Pack/Video/AI Overview, nút lấy câu hỏi thật từ gợi ý Google) · ③ **Chấm bài đã đăng** theo intent (trả lời đầu bài, H1/H2/H3, bullet, bảng, ảnh, video, giá + nút đặt, schema…) ra điểm /100 · ④ **Chấm GEO** theo checklist GTV |
| | **B6 · Giá & dữ kiện** | Giá & dữ kiện | Một nguồn sự thật cho giá/giờ/lịch, có nguồn + ngày kiểm + hạn kiểm lại. **Lấy giá từ trang sản phẩm Rooty** (schema Offer) — chạy lại là tự phát hiện đổi giá, lưu giá cũ + lịch sử. Sửa tay «Giá trị» cũng tự ghi lịch sử. **Dò bài đang ghi giá**: đọc toàn blog, con số tiền đứng ngay sau tên sản phẩm (cùng câu, ≤ 15 chữ) mà khác giá hiện tại → việc «Giá cũ» ở B5 · Sửa lỗi từng trang (đổi số nào thành số nào, ở câu nào), có «Kiểm lại trang» |
| | **B7 · Onpage** | Trang đích (cột onpage) | 5 hạng mục, mỗi hạng mục 1 thẻ điểm: **Title** (50–60 ký tự, từ khoá gần đầu, "\| Rooty Trip" ở cuối) · **Meta** (120–160, có từ khoá, có lời kêu gọi) · **Heading** (1 H1 chứa từ khoá ≈ Title, H2/H3 chứa từ khoá phụ) · **URL** (ngắn, không dấu, gạch ngang, có từ khoá, không từ thừa/ngày tháng) · **Hình ảnh** (tên file, alt, WebP, ≤ 200KB). Nút chấm nhanh mọi trang từ crawl, chấm chi tiết 40 trang quan trọng (chạy nền), chấm từng trang; kèm gợi ý Title/Meta |
| | **B8 · Entity** | Thông tin thương hiệu, Hồ sơ thương hiệu, Thực thể | ① **NAP gốc** (nút lấy từ schema trang chủ) · ② 19 hồ sơ chia nhóm Mạng xã hội / Xác thực bên thứ ba (GBP, Bing Places, Apple, Wikidata) / Danh bạ & citation / OTA & đánh giá; nút **Quét liên kết chéo** (web có link tới hồ sơ? có trong sameAs? link có đúng là hồ sơ không, link trên web và sameAs có khớp?) và **Kiểm NAP** từng hồ sơ · ③ **Sinh JSON-LD** TravelAgency + Organization + WebSite + WebPage, liệt kê chỗ schema trang chủ còn thiếu · ④ Thực thể & dữ kiện |
| | **GEO · AI Search** | Checklist GEO, Bộ câu hỏi AI, Đo hiện diện AI (+ cột Điểm GEO trong Trang đích và Bài viết) | Theo **Checklist GEO của GTV** (32 việc, 6 điểm chạm G0–G5, 🔒 cửa chặn). ① Thẻ tiến độ từng điểm chạm + nút **Tự kiểm từ dữ liệu** (17 việc tự lấy kết quả từ B5, chấm bài, GSC, đo AI) · ② **Chấm GEO từng bài** (#8, #13–20, #22, #24: mở đầu = câu trả lời, H2 = câu hỏi thật, câu đầu sau H2 trả lời 40–50 từ, đoạn tự đứng, mật độ dữ kiện, trích nguồn, thông tin riêng Rooty, tác giả, độ mới, AggregateRating) — chấm 30 bài chạy nền, hoặc từng bài ở B6 · ③ **Đo hiện diện AI**: dán câu trả lời của ChatGPT/Gemini/AI Overview/Perplexity → tự ghi nhắc tên, trích link, thứ tự, đối thủ, số hotline sai; tổng hợp theo máy AI và theo chủ đề, đếm đủ 3 lần/câu/máy, cảnh báo tập trung > 70% |
| 4 · Promotion | **B9 · Link building** | Liên kết | ⓪ **Kế hoạch link cho một trang cần lên top** (silo kim tự tháp): chọn trang + từ khoá → trang đích ở đỉnh, danh mục + bài trụ ở giữa, bài vệ tinh cùng chủ đề ở đáy; liệt kê link nào đã có, link nào thiếu, link chỉ bằng “Đặt ngay!”/ảnh (cần thêm link chữ), anchor theo tỉ lệ an toàn (chính xác ~15% · biến thể ~55% · thương hiệu ~10% · mô tả ~20%, xoay vòng không lặp) + câu đặt link; việc thiếu tự vào bảng Liên kết · ① **Internal link**: crawl ghi bản đồ link nội bộ (`reports/crawl-*.links.tsv`: từ → đến, anchor, rel, vị trí nội dung/menu/footer); thống kê anchor chung chung, trang tour/danh mục/Pillar ít link; nút **Gợi ý link nội bộ** tìm câu trong bài blog đã nhắc tới trang đích mà chưa gắn link (kèm anchor + câu) · ② **Backlink**: chiến lược (Guest post, PR, Broken link, Linkable asset…), DR/DA, liên quan, vị trí → điểm chất lượng; nút **Kiểm backlink còn sống** (còn link? dofollow? trong nội dung?); phân bổ anchor + cảnh báo anchor từ khoá > 30% · ③ **Tìm link gãy** trên trang của site khác, lưu thành cơ hội |
| 5 · Evaluate | **B10 · Review** | Đánh giá tháng, Xung đột từ khoá, Nhật ký thay đổi, Lịch review (+ cột số liệu trong Trang đích) | ① **Nhập CSV** GSC/GA4 — tự nhận file Ngày / Trang / Truy vấn / Truy vấn × Trang / GA4 Trang đích · ② KPI tháng so tháng trước (lượt nhấp, hiển thị, CTR, vị trí, phiên, tương tác, thời gian, tỷ lệ chuyển đổi) + **cảnh báo tuần** (giảm ≥ 20%) + biểu đồ · ③ **Xung đột từ khoá** · ④ **Content audit** tự đề xuất Giữ / Cập nhật / Gộp / Xoá-301 / Noindex kèm lý do → cột Quyết định → tạo việc sang B6 · ⑤ **Change log** đo trước/sau · ⑥ **Lịch review** tuần/tháng/quý, báo việc quá hạn |
| | **B10 · Thuật toán Google** | Cập nhật thuật toán, Tin Google Search Central, Chính sách spam Google | Tự lấy (mỗi 24 giờ khi mở app, hoặc bấm nút) các đợt core/spam update từ **Google Search Status Dashboard** và tin từ **blog Search Central** — chỉ nguồn chính thức. Đo ảnh hưởng mỗi đợt lên Rooty bằng GSC theo ngày (14 ngày trước vs 14 ngày sau), kèm việc cần làm theo loại đợt; banner khi có đợt đang triển khai. Checklist **19 chính sách spam** của Google với rủi ro cụ thể cho Rooty, nút **Tự kiểm** từ dữ liệu app (lỗi từng trang, GEO, backlink trả tiền); danh sách “lên top nhanh mà không vi phạm” |
| Quản lý | **Kế hoạch 10 tháng** | Việc SEO | 37 công đoạn theo pha, việc trễ/đang trong hạn, mở SOP, copy lệnh |

Các bảng nối với nhau qua **URL trang đích**: cột "Trang đích" (Từ khoá), "Từ/Đến URL" (Liên kết), "Trang đáp ứng" (Hành trình), "Link bài" (Bài viết) đều gợi ý từ danh sách URL trong bảng Trang đích.

## Nạp dữ liệu có sẵn
- **B5 → "Chạy crawl"**: quét toàn site ngay trên trang (5–8 phút, chạy nền), xong tự cập nhật Trang đích, Audit và các mục T12–T16. Vẫn chạy được bằng lệnh: `python -X utf8 scripts/crawl_site.py https://rootytrip.com --max-pages 1500`
- **B5 → "Kiểm tự động"**: chấm 26 mục Technical SEO (~40 giây). Lần đầu tự nạp checklist.
- **B3 / B7 → "Nạp trang từ crawl"**: đọc `reports/crawl-*.csv` mới nhất.
- **B5 → "Nạp lỗi từ báo cáo"**: gom lỗi từ crawl + `reports/geo-audit-*.md` mới nhất.
- **B1, B8 → "Nạp dữ liệu mẫu"** (hiện khi bảng trống): 9 nguồn dữ liệu cần thu, 4 chân dung giả định (cần xác nhận bằng dữ liệu thật), 10 ghi nhận hành trình qua 5 giai đoạn, 11 nền tảng hồ sơ, 2 thực thể.
- **B2 → "Nhập CSV"**: file xuất Search Console (Truy vấn) hoặc Keyword Planner/Ahrefs/Semrush.
- Nạp lại nhiều lần không bị trùng (bỏ qua dòng đã có).

## Nối Lark Base (làm một lần, ~10 phút)

1. **Tạo Base** trong Lark **Drive** (không tạo trong Wiki). Mã Base là phần sau `/base/` trên thanh địa chỉ, trước dấu `?`.
2. **Tạo app**: https://open.larksuite.com/app → Create Custom App → lấy **App ID**, **App Secret** (Credentials & Basic Info).
3. **Cấp quyền**: Permissions & Scopes → `bitable:app` → Version Management & Release → phát hành (có thể cần admin duyệt).
4. **Cho app vào Base**: mở Base → **…** → **Add Document App** → chọn app, quyền **có thể quản lý**.
5. **Điền `.env`**: copy `.env.example` → `.env` (thư mục `rooty-seo-production`), tự điền App ID, App Secret, mã Base, `PROJECT_START`.
6. **Chạy lại server** → bấm **Khởi tạo bảng Lark** → trang tự tạo **30 bảng** (thêm Giá & dữ kiện, Kiểm nhiều website, Cập nhật thuật toán, Tin Google Search Central, Chính sách spam Google, Sửa lỗi từng trang, Thông tin thương hiệu, Xung đột từ khoá, Nhật ký thay đổi, Lịch review, Checklist GEO, Bộ câu hỏi AI, Đo hiện diện AI): Bài viết · Việc SEO · Nhật ký · Nguồn dữ liệu khách · Khách hàng · Hành trình khách · Từ khoá gốc · Từ khoá · Trang đích · Đối thủ · Từ khoá đối thủ · Checklist audit · Audit · Thực thể · Hồ sơ thương hiệu · Liên kết · Đánh giá tháng.
7. Đã làm ở chế độ demo trên máy? Bấm **Chuyển dữ liệu máy → Lark** (góc trên): chép mọi bảng trong `app/demo-data.json` lên Lark, chỉ ghi vào bảng Lark còn trống nên bấm lại không bị nhân đôi. Chưa có gì thì bấm các nút nạp dữ liệu ở B3, B5, B1, B8 và "Nạp công đoạn" ở Kế hoạch.

Sau đó mọi thao tác trên trang ghi thẳng vào Lark. Team có thể mở Base để xem, lọc, làm dashboard, hoặc gắn automation (VD báo vào group chat khi có vấn đề 🔴 mới hoặc bài "Chờ duyệt"). Muốn nối bảng bằng trường "Liên kết hai chiều" của Lark thì thêm cột mới trong Lark — đừng đổi tên cột có sẵn.

## Nối Google Search Console + GA4 (tự lấy số, ~15 phút)

Thay cho việc xuất CSV tay ở B10: bấm **Lấy số từ Google (GSC + GA4)** là app kéo về đúng 5 loại số liệu như khi nhập CSV — GSC theo ngày (16 tháng) · theo trang · theo truy vấn · truy vấn × trang (28 ngày) · GA4 trang đích kênh Organic Search (28 ngày) — rồi ghi vào Lark (Đánh giá tháng, Trang đích, Từ khoá, Xung đột từ khoá). Chỉ **đọc** số, không sửa gì trên Google.

1. **Tạo dự án**: https://console.cloud.google.com → chọn/tạo dự án (VD `rooty-seo`).
2. **Bật 2 API**: APIs & Services → Library → bật **Google Search Console API** và **Google Analytics Data API**.
3. **Tạo service account**: APIs & Services → Credentials → Create credentials → Service account → đặt tên `rooty-seo-app` → Done (không cần cấp vai trò).
4. **Tải khoá**: bấm vào service account vừa tạo → Keys → Add key → Create new key → JSON. Lưu file thành `google-key.json` trong thư mục `rooty-seo-production` (đã nằm trong `.gitignore`, không lên GitHub). **Không gửi file này cho ai.**
5. **Cho đọc Search Console**: search.google.com/search-console → chọn thuộc tính rootytrip.com → Cài đặt → Người dùng và quyền → Thêm người dùng → dán email service account (dạng `rooty-seo-app@….iam.gserviceaccount.com`) → quyền **Bị hạn chế**.
6. **Cho đọc GA4**: analytics.google.com → Quản trị → Quản lý quyền truy cập thuộc tính → + → dán cùng email → vai trò **Người xem**. Cũng ở Quản trị → Chi tiết thuộc tính: chép **Mã thuộc tính** (dãy số, không phải `G-XXXX`).
7. **Điền `.env`**:
   ```
   GOOGLE_SA_KEY=google-key.json
   GSC_SITE=sc-domain:rootytrip.com
   GA4_PROPERTY=123456789
   ```
   `GSC_SITE`: thuộc tính **Miền** → `sc-domain:rootytrip.com`; thuộc tính **Tiền tố URL** → `https://rootytrip.com/` (đúng như hiện ở góc trái Search Console).
8. Chạy lại server → tab **B10 · Đánh giá** → **Lấy số từ Google (GSC + GA4)**.

Số liệu GSC trễ khoảng 2–3 ngày nên app lấy đến 3 ngày trước. Nên bấm 1 lần/tuần (cùng lúc review tuần).

## Cấu hình nội dung từng web

Nút **⚙ Cấu hình web** (cạnh ô chọn web) lưu vào bảng «Danh sách website» của Base chính các cột: Loại sản phẩm, Mẫu URL sản phẩm, Nguồn dữ liệu, Link chính sách, CTA chính, Luật thương hiệu, Thương hiệu cấm nhắc. Ô trống = mặc định theo tên miền (`SITE_CFG_DEFAULT` trong `server.py`). Dùng ở: chấm GEO (thương hiệu cấm nhắc), AI chấm cổng + sổ dữ kiện (sản phẩm, CTA, chính sách, luật; nguồn dữ liệu và link chính sách luôn được đưa vào đối chiếu), kiểm AXO X01–X03 (mẫu URL sản phẩm). Không ghi giá Net / wiki nội bộ vào «Nguồn dữ liệu».

## Chạy trong Marketing Hub (Render)

App là một module kiểu `local` của Marketing Hub (repo `vanhun1801-art/mkt-hub`): khi build, Render tải repo này về cạnh `lark-mkt-hub`, Hub tự chạy `python3 -X utf8 app/server.py` ở cổng riêng (chỉ nghe 127.0.0.1) và proxy vào `/m/seo/`, dùng chung đăng nhập Lark của Hub.

Biến môi trường khai trên Render (service **`mkt-hub-tam`** → Environment — dịch vụ `mkt-hub` là app khác, repo `mkt-tracking`). Có `GEMINI_API_KEY` thì nút «AI chấm Cổng N» trong ô chấm cổng QC chạy được:

| Biến | Giá trị |
|---|---|
| `SEO_LARK_BASE_TOKEN` | Mã Base của app SEO. **Không** dùng `LARK_BASE_TOKEN` — tên đó các app khác trong Hub đang dùng, khai vào là chúng trỏ nhầm Base |
| `LARK_APP_ID`, `LARK_APP_SECRET` | Hub đã có sẵn, app SEO dùng chung. App Lark của Hub phải có quyền vào Base của app SEO |
| `GOOGLE_SA_JSON` | Dán nguyên nội dung file khoá service account (ổ đĩa Render là tạm, không để file) |
| `GSC_SITE`, `GA4_PROPERTY` | Như trên máy |
| `PROJECT_START` | Tháng bắt đầu dự án, VD `2026-11` |
| `NHAC_BAT` | `1` = bật **bản tin sáng qua Lark** (chỉ khai trên Render, không khai ở máy để khỏi gửi trùng) |
| `NHAC_EMAIL`, `NHAC_GIO` | Người nhận (mặc định `hanpm@rootytrip.com`) và giờ gửi theo giờ VN (mặc định `8`) |
| `APP_URL` | Link mở app SEO trên Hub — thêm nút «Mở app SEO» vào tin nhắn (để trống thì không có nút) |

**Bản tin sáng** (Tổng quan → 🔔 Bản tin sáng qua Lark): mỗi sáng bot Lark của Hub nhắn cho `NHAC_EMAIL` một thẻ cho từng web đang bật — 🌀 đợt Google update đang chạy / vừa xong (Google Search Status, chỉ ở web chính) + biến động GSC 3 ngày so 14 ngày trước (≥ 20% nhấp hoặc ≥ 1 bậc vị trí thì in đậm) · 📈 GSC 7 ngày gần nhất so tuần trước + trang tăng/giảm nhấp · ⏰ công đoạn Kế hoạch 10 tháng trễ, lỗi B5 quá hạn, Audit 🔴 · 📏 thay đổi/trang đã sửa đủ 28 ngày cần đo, crawl cũ hơn 30 ngày · 🔎 trang có thay đổi trong 14 ngày mà Google chưa index (URL Inspection, bỏ trang 301/404/noindex). App Lark của Hub cần quyền `im:message:send_as_bot`, đã bật tính năng Bot, và người nhận nằm trong phạm vi dùng app. Gửi xong ghi «Bản tin sáng: đã gửi…» vào Nhật ký — khởi động lại trong giờ gửi không gửi trùng.

**Hẹn giờ chắc chắn bằng GitHub Actions** (`.github/workflows/ban-tin-sang.yml`, 8:00 VN mỗi ngày + nút Run workflow): app SEO trên Hub không phải lúc nào cũng chạy nên hẹn giờ trong app có thể lỡ giờ. GitHub → repo → Settings → Secrets and variables → Actions → thêm secret, chép đúng giá trị trên Render: `LARK_APP_ID`, `LARK_APP_SECRET` (app Lark nào thì bot đó gửi — chị Hân chọn «Hân Phù MKT's Lark CLI», giá trị trong `.env` trên máy), `SEO_LARK_BASE_TOKEN`, `GOOGLE_SA_JSON`, `GSC_SITE`, `GA4_PROPERTY`, `PROJECT_START`; tuỳ chọn `NHAC_EMAIL`, `APP_URL`, `GEMINI_API_KEY` (thêm mục «🤖 Gemini nhận xét» đầu bản tin; đổi model bằng `GEMINI_MODEL`, mặc định `gemini-2.5-flash`). Hôm nào đã gửi (theo Nhật ký) thì lần chạy sau tự bỏ qua.

**Chat với bot** (`.github/workflows/chat-bot.yml`, ~5 phút một lần, dùng chung secret trên): chị Hân nhắn câu hỏi cho bot trong Lark → `chat_poll()` gom dữ liệu app (GSC tuần + CTR, việc trễ, cần đo, 25 trang nhiều hiển thị, 15 thay đổi gần đây của mọi web) + vài tin trước đó → Gemini trả lời ngay dưới tin. Khung chat lấy từ Nhật ký («chat oc_…» ghi khi gửi bản tin) hoặc biến `LARK_CHAT_ID`; mốc đã trả lời ghi «Chat bot: đã trả lời đến …» trong Nhật ký. App Lark cần quyền đọc tin nhắn chat riêng với bot.

Ổ đĩa Render bị xoá mỗi lần deploy: báo cáo crawl, số GSC theo ngày sinh ra sau khi deploy sẽ mất (dữ liệu trên Lark vẫn còn). Cập nhật code app SEO lên GitHub xong thì vào Render bấm **Manual Deploy** — Render chỉ tự deploy khi repo Hub đổi.

## Lỗi hay gặp

| Thông báo | Cách sửa |
|---|---|
| `Sai App ID/App Secret?` | Kiểm lại `.env`, không có dấu cách thừa |
| `Lark lỗi 91403` / Forbidden | App chưa được thêm vào Base (bước 4) hoặc chỉ có quyền xem |
| `Lark lỗi 99991672` / thiếu quyền | Chưa thêm `bitable:app` hoặc chưa phát hành phiên bản |
| `Chưa có bảng «…»` | Bấm **Khởi tạo bảng Lark** (bấm lại an toàn — chỉ tạo bảng/cột còn thiếu) |
| `Chưa có báo cáo crawl` | Chạy `scripts/crawl_site.py` trước |
| Dùng Feishu | `LARK_DOMAIN=https://open.feishu.cn` |
| `Google báo lỗi 403` … Search Console | Chưa thêm email service account vào Search Console, hoặc `GSC_SITE` sai dạng (Miền ↔ Tiền tố URL) |
| `Google báo lỗi 403` … GA4 | Chưa thêm email service account vào GA4, hoặc chưa bật Google Analytics Data API |
| `Google báo lỗi 400` … `GA4_PROPERTY` | Điền mã thuộc tính dạng số, không phải mã đo lường `G-XXXX` |
| `Không mở được file khoá` | Kiểm `GOOGLE_SA_KEY` — tên file đúng, nằm trong thư mục `rooty-seo-production` |

## Lưu ý
- Đừng đổi tên bảng/cột trong Lark — trang tìm theo đúng tên. Thêm cột mới thì thoải mái.
- `.env` và `app/demo-data.json` nằm trong `.gitignore`.
- AI không tự sửa website, không tự đăng bài, không gửi gì ra ngoài — chỉ soạn và phân tích.

## Nhiều website (ô chọn web trên đầu app)

Web chính vẫn khai trong `.env` (`SITE_URL`, `SEO_LARK_BASE_TOKEN`/`LARK_BASE_TOKEN`, `GSC_SITE`, `GA4_PROPERTY`) và chạy như cũ.
Web khác khai ở bảng **«Danh sách website»** trong Base chính (app tự tạo bảng): Tên · Website · Mã Base (link hoặc mã Base riêng của web đó) · GSC (`sc-domain:ten-mien` hoặc `https://ten-mien/`) · GA4 (mã thuộc tính) · Bật = Có. Thêm (không bắt buộc): **Bắt đầu dự án** (`YYYY-MM`, cho tab Kế hoạch) · **Loại web** (Tour / Khách sạn — chọn luật «Phân tích & gom nhóm» ở B2) · **Tên thương hiệu** (tên riêng của web, cách nhau dấu phẩy; web khách sạn: từ khoá tên khách sạn khác tự chuyển «Bỏ», trừ truy vấn có số Search Console).

B2 · Từ khoá → «Nhập từ link Google Sheet»: dán link tab có danh sách từ khoá. Sheet phải chia sẻ quyền Xem cho email service account (`doc-search-console@rootytrip-seo.iam.gserviceaccount.com`) hoặc để «Bất kỳ ai có đường liên kết».

- Mỗi web một Lark Base riêng (chia sẻ cho app Lark), chọn web rồi bấm «Khởi tạo bảng Lark» một lần.
- Search Console + GA4 của web đó: thêm email service account của app (quyền Người xem).
- Crawl, báo cáo, số GSC theo ngày của web phụ nằm ở `reports/web/<tên miền>/`; web chính giữ `reports/`.
- Dây chuyền bài viết (B6, thư mục 03–08) hiện chỉ dùng cho rootytrip.com.

## Sửa tự động trên WordPress (link tự thân)

Tab B5 · Danh sách lỗi & sửa → «Sửa tự động: Link tự thân». App gỡ thẻ link trỏ về chính bài (giữ chữ), ghi «Đã sửa gì», chuyển «Đã sửa», thêm dòng Nhật ký thay đổi. WordPress lưu Bản sửa đổi để quay lại.

Cần Mật khẩu ứng dụng của một tài khoản **Biên tập viên** trở lên (web chính):
1. WordPress → Người dùng → Hồ sơ → «Mật khẩu ứng dụng» → tên «App SEO» → Thêm → copy chuỗi 24 ký tự (chỉ hiện 1 lần).
2. `.env` (máy) và Environment trên Render: `WP_USER=<tên đăng nhập>` · `WP_APP_PASSWORD=<chuỗi vừa copy>`.
3. Thu hồi bất cứ lúc nào ở cùng chỗ đó (nút «Thu hồi»).
