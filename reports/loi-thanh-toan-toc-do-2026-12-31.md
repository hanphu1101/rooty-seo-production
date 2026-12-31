# Ba lỗi chị Hân báo 31/12/2026 — thanh toán, tốc độ, form tiếng Anh

## 1. Trang thanh toán của đơn hiện bước chọn OnePay / Chuyển khoản thay vì tự chuyển tiếp — **PASS (sửa xong, đã kiểm ở chế độ thử)**

- **Nguyên nhân (đã kiểm):** popup tour vẫn ghi cookie `rtt_tt` đúng, và trang thanh toán (#89528) cũng đọc được cookie. Nhưng plugin «Payment Gateway Based Fees» khoá nút «Book Now» trong lúc tính lại phí 3% (AJAX `update_fees`). Snippet chỉ chờ tối đa 12 giây rồi bấm. Hôm nay web chậm, nên lúc đó nút vẫn còn khoá, bấm không ăn. Sau 15 giây lớp «Đang chuyển…» biến mất và khách thấy trang chọn cũ. Đo trên đơn #89548 (đơn thử của chị): nút bị khoá khoảng 5–6 giây ngay cả lúc web đang nhẹ.
- **Sửa (#89528):** chờ tới khi nút mở khoá, tối đa 90 giây. Sau 12 giây thì bỏ qua các AJAX khác của trang, chỉ cần nút đã mở. Nếu quá 90 giây nút vẫn khoá thì trả lại trang cho khách tự bấm. Lớp chờ chỉ gỡ sau khi đã bấm 30 giây.
- **Kiểm:** đơn #89548 ở chế độ thử `rtt_thu=1` (không bấm thanh toán thật): chuyển khoản → chọn đúng «bacs», chờ khoảng 6 giây rồi sẵn sàng bấm. OnePay → chọn đúng «onepay», tổng 1.648.000đ (có phí 3%). Đã trả đơn #89548 về OnePay như ban đầu.
- **NOT TESTED:** chưa đặt thật từ popup tới cổng OnePay (không tạo đơn thật).

## 2. Web chậm — **NEED APPROVAL (phần chính nằm ở hosting)**

Đo lúc 12:00–12:10 ngày 31/12/2026, khách chưa đăng nhập:

| Trang | Đã có cache (WP Rocket) | Chưa có cache |
|---|---|---|
| Trang chủ `/` | 0,04 giây | 3,5 giây |
| Tour 3 đảo | 0,05 giây | 3,8 giây |
| Vé cáp treo Hòn Thơm | 0,04 giây | — |
| `/en/` | 0,05 giây | 4,4 giây |
| Danh mục vé `/ve-tham-quan/` | 0,06 giây | 3,1 giây |

- Mọi yêu cầu có khởi động WordPress đều mất **2,3–3,3 giây**, kể cả chuyển hướng 301, `wp-json`, `wp-login` và AJAX rỗng. Một file PHP thuần (không chạy WordPress) chỉ mất **0,05 giây**. Khi đã đăng nhập: trang Plugins mất 7,9 giây, AJAX mất 5,9 giây.
- **Snippet WPCode không phải nguyên nhân chính.** Tắt toàn bộ snippet (WPCode safe mode, chỉ cho lượt tải của mình) thì trang vé EN chỉ nhanh hơn khoảng 0,1–0,4 giây (3,7 → 3,6 giây).
- **Nguyên nhân chính (Site Health):** **Opcode cache: Disabled**, tức OPcache đang tắt. Mỗi yêu cầu PHP phải biên dịch lại toàn bộ khoảng 31 plugin (WooCommerce, WPML + WCML, Elementor, Rank Math, ACF…). Ngoài ra không có bộ nhớ đệm đối tượng (persistent object cache). Hosting là CloudLinux (LVE) + LiteSpeed nên có giới hạn CPU và số tiến trình. `max_input_time` = 60 giây, nên những lần lưu sản phẩm lâu bị cắt và hiện «Connection lost».
- **Làm nặng thêm hôm nay:** mỗi lần xoá cache «All languages», WP Rocket preload dựng lại toàn bộ trang của 6 ngôn ngữ, mỗi trang 3–4 giây PHP. Lúc 12:05 hàng đợi còn 79 lượt preload. Trong lúc preload chạy, các lần lưu sản phẩm phải chờ tiến trình rảnh. Lưu sản phẩm còn đồng bộ WPML/WCML sang 5 bản dịch và xoá cache bản dịch cùng trang danh mục (#87722, `acf/save_post`).
- Hàng đợi Action Scheduler có 20.072 tác vụ lỗi, nhưng đều là tác vụ cũ của Rank Math (2024–2025), không gây chậm hôm nay.
- **Việc cần chị duyệt (hosting):** bật **OPcache** cho PHP 8.1 (cPanel › Select PHP Version › Extensions › `opcache`, hoặc nhờ nhà cung cấp hosting bật). Đây là việc có tác dụng lớn nhất. Tuỳ chọn thêm: bật Redis/LSMCD làm object cache, tăng `max_execution_time` / `max_input_time` lên 120–180 giây.
- **Cách làm việc để đỡ tải (không cần cài đặt gì):** sửa xong một sản phẩm thì xoá cache của chính trang đó (snippet đã tự xoá bản dịch và trang danh mục). Chỉ xoá «All languages» khi đổi phần dùng chung (snippet giao diện, menu). Tránh lưu nhiều sản phẩm liên tiếp ngay sau khi xoá «All languages».

## 3. Form tiếng Anh gửi email «Service Booking Request» kiểu cũ — **PASS (sửa xong, đã kiểm mã trên trang thật)**

- **Đã kiểm:** trang vé EN (và KO / ZH / RU / JA) **đang dùng giao diện mới** và cùng luồng với bản tiếng Việt: «Pay now» → máy chủ tạo đơn (`created_order_fake`) → form CF7 ẩn tự gửi → trang thanh toán của đơn. Email CF7 «Service Booking Request» vẫn là email bình thường của luồng này ở mọi ngôn ngữ. Trang tour trong ngày ở cả 5 bản dịch đều đã có popup chọn cách thanh toán (`cach_tt` + cookie `rtt_tt`).
- **Vì sao email đặt vé cáp treo bản EN lúc 04:51 không có đơn:** không có đơn WooCommerce nào trong khoảng 30/12 22:01 – 31/12 09:55. Trang vé chỉ chờ máy chủ tạo đơn **15 giây**. Quá thời gian đó (web chậm) hoặc máy chủ lỗi thì trang **mở lại khung CF7 cũ của theme** để khách tự điền. Khách điền và gửi (lời nhắn «please contact me via email» do khách tự gõ) → chỉ có email, không có đơn, không sang thanh toán. Thử gọi bước tạo đơn của bản EN với đúng dữ liệu đó (3 × 1.170.000, 02/01/2027): máy chủ tạo đơn bình thường (#89549, 3.510.000đ). Đơn thử đã vào thùng rác.
- **Sửa (#87722, áp cho cả 6 ngôn ngữ):** chờ tạo đơn tới 60 giây. Không tạo được đơn thì **không mở khung CF7 cũ**, mà giữ trang, báo «Chưa tạo được đơn đặt vé. Vui lòng bấm lại «Thanh toán ngay» hoặc gọi / Zalo 088.606.8886…» (đã dịch EN / KO / ZH / RU / JA). Cách này giống tour trong ngày (chị Hân 30/12/2026). Nếu đã có đơn mà form CF7 ẩn báo thiếu ô, trang vẫn mở khung để khách sửa; gửi xong khách vẫn sang trang thanh toán của đơn.
- **Kiểm:** sau khi xoá cache, cả 6 trang vé cáp treo (VI / EN / KO / ZH / RU / JA) đều có code mới và câu báo đúng ngôn ngữ. Trang EN không có lỗi JS.
- Bước chọn OnePay / chuyển khoản cho trang vé: đã làm theo yêu cầu chị Hân, xem mục 5.

## 4. Trang danh mục Tour trong ngày lỗi font tên tour — **PASS**

- **Nguyên nhân:** CSS trang danh mục (#88097, `rt-dm-css`) khai font `'Be Vietnam Pro'` nhưng không nạp font này. Chỉ CSS của trang chi tiết tour có `@import` Google Fonts. Vì vậy tên tour (`.sp-title`, chữ đậm 700) hiện bằng font dự phòng của máy. Lỗi này không liên quan WP Rocket hay việc web chậm.
- **Sửa:** thêm `<link id="rt-dm-font">` nạp Be Vietnam Pro 400–800 ngay trước CSS trang danh mục.
- **Kiểm:** sau khi xoá cache, cả 6 trang danh mục (VI / EN / KO / ZH / RU / JA) đều có thẻ nạp font. Trên trang VI, trình duyệt đã tải đủ các độ đậm 400–800, và tên tour hiện đúng Be Vietnam Pro.

## 5. Trang vé: chọn cách thanh toán + lỗi chọn ngày — **PASS (đã kiểm trên trang thật, chưa đặt thật)**

- **Lỗi chọn ngày (đã tái hiện):** gõ tay ngày vào ô (vd 05/02/2027) thì trình duyệt báo «đổi» cả lúc năm còn gõ dở (0002…). Code thấy ngày nhỏ hơn hôm nay nên **xoá trắng ô**, ô hiện «dd/mm/0027» và không chọn được ngày. Chọn bằng nút «Hôm nay / Ngày mai» thì vẫn bình thường.
- **Sửa (#87722):** lúc ngày chưa hợp lệ thì giữ nguyên chữ khách đang gõ, chỉ bỏ chọn ngày và báo «Chọn ngày từ … đến …». Rời ô mà ngày vẫn sai thì mới xoá. Đã kiểm trên trang vé cáp treo: gõ 05/02/2027 → nhận đúng ngày, giá 2027 áp đúng.
- **Chọn cách thanh toán (giống popup Tour trong ngày):** trong khung đặt vé có thêm «Chọn cách thanh toán», gồm OnePay (+3% phí) và Chuyển khoản ngân hàng (VietQR). Chọn OnePay thì tóm tắt có dòng «Phí thanh toán OnePay (3%)» và tổng tiền cộng phí. Chọn chuyển khoản thì không có phí. Khi bấm «Thanh toán ngay», lựa chọn ghi vào cookie `rtt_tt` (10 phút) → trang thanh toán của đơn (#89528) tự chọn đúng cách và chuyển tiếp. Tiền gửi lên máy chủ vẫn là tiền vé chưa có phí; phí 3% do plugin phí cộng ở trang thanh toán.
- **Kiểm:** cả 6 trang vé cáp treo (VI / EN / KO / ZH / RU / JA) đều có khối chọn thanh toán đúng ngôn ngữ và có lệnh ghi cookie. Trên trang VI: OnePay 390.000đ → +11.700đ; chuyển khoản → không phí.
- **NOT TESTED:** chưa bấm «Thanh toán ngay» thật, vì bấm sẽ tạo đơn và gửi email cho sales.

## 6. Tốc độ trên điện thoại — **PASS phần snippet** (đo khung 375px, 31/12/2026)

| Trang | Trước | Sau |
|---|---|---|
| Trang chủ (#89504) | ~6,5 MB · ảnh 4,8 MB | ~4,0 MB · ảnh 2,4 MB |
| Tour trọn gói (#89496) | 6,6 MB · ảnh 5,0 MB | 2,4 MB · ảnh 1,0 MB |
| Combo (#89503) | 4,2 MB · ảnh 2,7 MB | 3,0 MB · ảnh 1,3 MB |

- **Trang chủ:** khung mẫu còn ảnh Unsplash và video stock (mixkit), JS thay bằng ảnh thật sau khi tải, nhưng điện thoại vẫn tải hết (~3 MB). Nay máy chủ đặt sẵn ảnh banner thật, bỏ video và ảnh bìa của khung video ẩn, các ảnh mẫu trong lưới thẻ không còn được tải.
- **Tour trọn gói, combo:** ảnh thẻ danh mục (ảnh gốc 800×800, hiện ở khung 157px) chuyển sang `loading="lazy"`, chỉ tải khi khách cuộn tới gần.
- **Còn lại, cần chị duyệt** (hosting, plugin, ảnh gốc): bật OPcache; nén logo báo chí PNG 160–264 KB và ảnh popup «Ra mắt tour mới» 386 KB; bớt JS theme (jQuery nạp 2 lần, slick / isotope / moment / sweetalert…), ContentSquare 185 KB, font ~0,8 MB.
