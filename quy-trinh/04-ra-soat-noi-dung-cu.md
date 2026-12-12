# SOP 04 · Rà soát nội dung cũ (content audit)

**Công đoạn:** ◇06 · 07  **Skill:** `rooty-content-audit`  **Hạn:** xong trong 3 tháng đầu

Rooty đã có nhiều bài (từ 2020) → bắt buộc làm. Bài cũ yếu, trùng chủ đề kéo cả site xuống và làm Google/AI phân vân không biết trang nào là trang chính.

## Bước 1 · Kiểm kê
`scripts/crawl_site.py` → `reports/crawl-<ngày>.csv`. Ghép thêm dữ liệu Search Console 12 tháng (Hiệu suất → Trang → Xuất): clicks, impressions, vị trí trung bình.

## Bước 2 · Gán hành động cho từng URL

| Hành động | Khi nào | Làm gì |
|---|---|---|
| **Giữ** | Có traffic tốt, nội dung còn đúng | Không đụng, chỉ thêm link nội bộ |
| **Cập nhật** | Có impressions nhưng vị trí 8–30; hoặc thông tin cũ (giá, lịch, năm) | Đưa vào dây chuyền ở trạm 1 với cờ "cập nhật" |
| **Gộp** | 2+ bài cùng chủ đề/cùng SERP (ăn thịt từ khoá) | Chọn 1 bài mạnh nhất làm chính, chuyển nội dung tốt sang, 301 bài kia về |
| **Xoá + 301** | Không traffic, không link, có trang thay thế liên quan | 301 về trang gần nghĩa nhất |
| **Xoá (410)** | Không traffic, không liên quan (tin cũ hết hạn, nội dung ngoài ngành) | 410 hoặc noindex |
| **Noindex** | Cần giữ cho người dùng nhưng mỏng (tag, lưu trữ) | noindex, follow |

Quy tắc nhanh:
- 12 tháng **0 click và < 100 impressions** + nội dung mỏng → ứng viên xoá/gộp.
- **Ngoài chủ đề** du lịch Phú Quốc/Kiên Giang/miền Tây (VD tin vé máy bay đi Ấn Độ) → cân nhắc xoá hoặc noindex; giữ nếu có traffic và liên quan khách của Rooty.
- **Ăn thịt từ khoá:** Search Console → một truy vấn có 2+ trang Rooty thay nhau hiện → gộp.

Đầu ra: `nghien-cuu/content-audit.csv` thêm cột `hanh_dong, url_dich_301, ly_do, uu_tien, trang_thai`.

## Quy tắc chấm nội dung theo đợt spam update 12/2026

Nguồn: bài chia sẻ trong nhóm SEO, chị Hân gửi ngày 12/12/2026. Bài nói đây là câu chữ chính thức của Google, nhưng em chưa đối chiếu với văn bản gốc. Mục 1 trùng với chính sách spam của Google (không đổi ngày để trông mới). Áp cho mọi bài và mọi trang sản phẩm/dịch vụ khi rà soát hay cập nhật. Bộ quét `app/blogscan.py` tự bắt «Đổi năm giả», «Nói quá», «Mở bài dài»; các mục còn lại người đọc lại.

**1. Không làm mới giả**
- Sửa nhiều lần không làm bài tốt lên. Bài chỉ đổi ngày đăng, hoặc chỉ đổi tháng/năm trên tiêu đề mà nội dung không có gì mới, bị chấm thấp.
- Bài không có gì để cập nhật thì **giữ ngày cũ** và ghi rõ thời điểm thông tin («Thông tin cập nhật tháng 6/2025»). Bài cũ ghi rõ là cũ vẫn được điểm.
- Chỉ đổi năm/ngày khi thân bài có thông tin thật của năm đó: giá, lịch, giờ mở cửa, sự kiện, mỗi số kèm nguồn và tháng/năm.

**2. Không gây hiểu lầm, không nói quá**
- Áp cả trang tour/vé/combo, không chỉ bài YMYL.
- Không «số 1», «rẻ nhất», «uy tín nhất», «cam kết 100%», «giá tốt nhất», «chính chủ», «best price» khi không có bằng chứng; luật quảng cáo cũng phạt. Thay bằng dữ kiện: «giá từ 850.000đ (12/2026)», «TripAdvisor 4.9/5, 610 đánh giá (11/2026)». «Đại lý chính thức Sun Group / Vingroup» là có thật (hợp đồng), được giữ.
- Không tiêu đề phóng đại hay giật gân (sốc, gây bão, không thể bỏ lỡ…). Tiêu đề nói đúng thứ bài có.
- Câu trả lời / giá / dịch vụ nằm ngay đầu trang. Không đặt banner khuyến mãi, mục lục dài, lời giới thiệu lan man phía trên phần chính. Mở bài tối đa 100–150 từ rồi vào giá và dịch vụ.

**3. Trả lời đủ câu hỏi dài nhiều ý**
- Khách gõ câu dài nhiều ý, VD «tour 4 đảo Phú Quốc đi cuối tuần giá bao nhiêu có đón khách sạn Dương Đông không». Tìm dạng truy vấn này trong GSC (Hiệu suất → Truy vấn, lọc truy vấn ≥ 6 từ, hoặc B10 · Truy vấn × Trang).
- Trang chỉ được điểm cao khi trả lời **đủ từng ý**: dịch vụ gì · khu vực/điểm đón · thời gian (ngày, giờ, mùa) · giá. Thiếu ý nào → bổ sung một câu trả lời trực tiếp cho ý đó, ưu tiên vào H2 hỏi–đáp có sẵn.
- Từ khoá về giá, sản phẩm, xu hướng: bảng giá phải là **giá hiện tại thật**, lấy theo wiki bảng giá, ghi mốc tháng/năm, sửa trong 24–48 giờ khi đội điều hành báo đổi giá và rà lại 3–6 tháng/lần. Giá cũ còn sót hay khuyến mãi đã hết hạn → sửa ngay, xếp ưu tiên cao.

## Bước 3 · Thực hiện (theo đợt, mỗi đợt ≤ 30 URL)
1. Redirect 301 làm bằng plugin (Rank Math/Redirection) hoặc server — **ghi lại mọi redirect**.
2. Sửa link nội bộ đang trỏ vào URL bị xoá/gộp (để không qua redirect).
3. Cập nhật sitemap.
4. Theo dõi Search Console 2–4 tuần sau mỗi đợt.

## Cửa ◇06
Website đã có nội dung? Rooty: **có** → làm công đoạn 07. Ghi quyết định vào tab Việc SEO.
