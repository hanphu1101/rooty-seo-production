# SOP 15 · AIO · AXO · SXO — ba mảng bổ sung cho SEO 2027

**Nguồn:** hình «SEO in 2027» chị Hân gửi 24/12/2026, đối chiếu với quy trình đang có. SEO, AEO, GEO đã có trong SOP 05, 06, 10 và `CLAUDE.md`. SOP này chỉ thêm 3 mảng còn thiếu. **Phạm vi:** rootytrip.com (rootytrip.vn làm sau khi .com xong và có số đo).

Công đoạn tương ứng trong kế hoạch (`quy-trinh/cong-doan.json`, tab Kế hoạch của app): **AIO**, **AXO**, **SXO**.

Không đưa vào quy tắc: con số McKinsey «3–5 nghìn tỷ USD» và chữ «LCP» trong hình (chưa có nguồn kiểm được).

---

## AIO · AI mô tả Rooty Trip cho đúng

**Vì sao:** khách hỏi ChatGPT / Gemini / Perplexity / AI Overview về Rooty và AI trả lời theo trang cũ: giá cũ, hotline cũ 0983.267.889, «HDV tiếng Hàn đi kèm», gói không còn bán. Đo «có được nhắc tên» (SOP 10, `rooty-do-hien-dien-ai`) chưa đủ, phải đo **nhắc có đúng không**.

**Làm gì:**
1. **Một nguồn sự thật:** `00-context/brand.md` + trang hồ sơ `/ban-bien-tap-rooty-trip/` là bản chuẩn: tên pháp nhân, giấy phép LHQT, MSDN, địa chỉ, hotline/Zalo/WhatsApp 088.606.8886, email cskh@rootytrip.com, TripAdvisor (số + tháng), chính sách huỷ, HDV ngoại ngữ thuê ngoài theo yêu cầu, đại lý chính thức Sun Group / Vingroup.
2. **Bộ câu hỏi thương hiệu** (≥ 20 câu, 6 ngôn ngữ ưu tiên VI/EN/KO): «Rooty Trip có uy tín không», «hotline Rooty Trip», «Rooty Trip có HDV tiếng Hàn không», «giá tour 4 đảo Rooty Trip», «Rooty Trip huỷ tour hoàn tiền thế nào»… Hỏi 4 công cụ (ChatGPT, Gemini, Perplexity, Google AI Overview/AI Mode).
3. **Chấm từng câu trả lời:** Đúng · Sai · Lỗi thời · Không nhắc. Câu sai/lỗi thời → ghi **AI dẫn nguồn nào** (link AI trích, hoặc tìm câu sai trên Google bằng dấu ngoặc kép).
4. **Sửa tận gốc:** nguồn là trang Rooty → sửa trang (ghi Nhật ký + Phép kiểm); nguồn là OTA, mạng xã hội, danh bạ → sửa hồ sơ (SOP 08, 09); nguồn là báo/blog bên ngoài → liên hệ xin sửa (soạn nháp, chị Hân gửi). Không sửa được thì ghi lại, không bịa thông tin bù.
5. **Đồng bộ hồ sơ:** Google Business Profile, Facebook, TripAdvisor, Klook, Traveloka, LinkedIn công ty (tạo/cập nhật nếu chưa có) khớp đúng bản chuẩn.
6. **Không tự viết Wikipedia về Rooty** (vi phạm quy định xung đột lợi ích của Wikipedia, dễ bị xoá). Chỉ được nhắc khi có báo chí độc lập viết về Rooty.

**Đo:** mỗi tháng một lần, cùng bộ câu hỏi, ghi vào bảng hiện diện AI (app · GEO · AI Search). Chỉ số: **số câu trả lời sai/lỗi thời về Rooty** (mục tiêu giảm dần về 0).

---

## AXO · Sẵn sàng cho AI agent so sánh và đặt tour

**Vì sao:** trợ lý AI (ChatGPT agent, Gemini, trình duyệt có AI) bắt đầu tự đọc giá, xem còn chỗ, đọc chính sách huỷ và đặt thay khách. Dữ liệu lệch nhau (giá trang ≠ giá schema ≠ giá giỏ) thì agent bỏ qua hoặc báo sai — đúng loại lỗi như 17 chỗ giá lệch bảng giá tháng 12/2026.

**Làm gì (theo `quy-trinh/14-nguyen-tac-lam-web.md` và luật schema trong `CLAUDE.md`):**
1. **Một giá:** giá hiện trên trang = giá trong schema `Offer` = giá backend tính ở giỏ/thanh toán, cho từng loại khách (người lớn, trẻ em) và từng ngôn ngữ. Giá lấy theo wiki bảng giá, ghi mốc tháng.
2. **Dữ liệu máy đọc được trên mỗi trang tour / vé / combo đang bán:** `Product` hoặc `TouristTrip` (giá 0) + `Offer` có `price`, `priceCurrency`, `availability`, `url`; điều kiện huỷ/hoàn ghi bằng chữ trên trang và link tới trang chính sách. Không `aggregateRating` tự chấm.
3. **Còn chỗ / lịch khởi hành** hiện bằng chữ trên trang (không chỉ trong ảnh hay popup); ngày bị khoá báo rõ «không còn nhận đặt online».
4. **Form đặt agent dùng được:** ô có `label`, nút có chữ, không bắt CAPTCHA trước khi xem giá, không giấu giá sau đăng nhập.
5. **Không chặn bot AI** đọc trang sản phẩm (robots.txt, tường lửa — mục T25, M04 trong audit kỹ thuật).
6. **Máy kiểm lệch giá hằng tuần** (bảng kiểm giá Lark + app) — mỗi dòng lệch là một lỗi AXO.

**Đo:** số trang sản phẩm có giá lệch (trang / schema / giỏ) = 0 hai tuần liền; % trang sản phẩm đang bán có `Offer` đủ trường (mục tiêu 100%).

---

## SXO · Biến lượt vào từ Google và AI thành đơn

**Vì sao:** bài cẩm nang lên top nhưng khách đọc xong không sang trang tour / vé, hoặc sang rồi không bấm đặt. SEO kéo người vào, SXO lo phần sau đó.

**Làm gì:**
1. **Đo phễu 4 bước trong GA4** (key events): đọc bài cẩm nang → mở trang sản phẩm → bấm đặt / Zalo / gọi → thanh toán xong. Tách theo nguồn organic Google và giới thiệu từ AI (chatgpt.com, perplexity.ai, gemini…).
2. **Trang khớp câu hỏi:** bài thông tin trả lời trước rồi mới mời đặt; trang sản phẩm có giá, lịch trình, gồm/không gồm, nút đặt ngay màn đầu trên điện thoại.
3. **Một bước tiếp theo rõ ràng:** mỗi bài cẩm nang có **1 CTA chính** dẫn đúng sản phẩm liên quan (đã kiểm sản phẩm có điểm đến đó, theo SOP 13 mục 8), không rải nhiều CTA.
4. **Nhanh trên điện thoại:** Core Web Vitals mobile đạt (LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1) cho trang sản phẩm và 20 bài traffic cao nhất.
5. **Sửa theo số:** mỗi tháng lấy 10 bài traffic cao nhất, xem tỉ lệ sang trang sản phẩm; bài thấp nhất → sửa CTA / chọn lại sản phẩm, ghi Nhật ký, đo lại sau 28 ngày.

**Đo:** tỉ lệ bài cẩm nang → trang sản phẩm; tỉ lệ trang sản phẩm → bấm đặt; số đơn / lượt liên hệ từ organic và từ AI (GA4, theo tháng).
