# Trang «Dịch vụ» giao diện mới — 26/12/2026

**Trang:** page 88153 «Dịch vụ du lịch Phú Quốc», URL /dich-vu/ — **ĐÃ ĐĂNG 29/12/2026** (chị Hân: «bật giao diện cho khách»). Rank Math: tiêu đề «Dịch Vụ Du Lịch Phú Quốc: Khách Sạn, Vé Máy Bay, Thuê Xe | Rooty Trip», mô tả + từ khoá «dịch vụ du lịch phú quốc». Menu Chính (28): mục «Dịch vụ» sau «Combo Phú Quốc», menu xổ Khách sạn & Resort · Vé máy bay · Thuê xe (/dich-vu/#…).
**Snippet:** WPCode #88154 «Rooty · Trang Dịch vụ giao diện mới» (riêng), nguồn `reports/dich-vu-moi/` → `build.py` → `wpcode-dich-vu.php`.

## Chị Hân chốt (26/12/2026)
- Dựng từ **bản local đã sửa** (`reports/trang-moi-local/dich-vu/`, theo demo webrootytripcom.netlify.app/dich-vu/), không giữ y mẫu netlify — áp chốt 09/12/2026 (`reports/trang-moi-local/CAN-XAC-NHAN.md`): khách sạn & xe «Liên hệ báo giá», không giá mẫu, không combo giảm 25%, không PNR giả, không «đại lý cấp 1 / quỹ sỉ / rẻ hơn OTA 20% / 24/7», bỏ xe tự lái & cano charter, chỉ VND.
- Tạo trang mới ở dạng nháp.

## Đã làm
- Giao diện = bản local (CSS «rt-v2», 4 mục: Tổng quan · Khách sạn & Resort · Vé máy bay · Thuê xe; /dich-vu/#khach-san · #ve-may-bay · #thue-xe mở đúng mục). Header / footer là của theme.
- Bỏ khỏi mã (không chỉ ẩn): thanh menu riêng của mẫu («Đại lý cấp 1…»), khối combo giảm 25%, nút «Tùy chỉnh ảnh Banner»; ẩn dòng «Tiền tệ tham khảo»; «(8 Resort tiêu biểu)» → «Tất cả khu vực Phú Quốc».
- **CMS** (trang sửa page 88153, khung «Rooty · Trang Dịch vụ»):
  - ① Khách sạn & Resort: 58 khách sạn từ wiki đã nạp vào ô (tên, sao, khu vực, ưu tiên, ẩn, **ảnh**, địa chỉ, huỷ, hạng phòng, tiện ích, thời gian di chuyển, ăn sáng, giờ nhận/trả). Có ảnh thì thẻ hiện ảnh, chưa có thì khung màu. Nút «Nạp danh sách khách sạn» (+ ghi đè).
  - ② Vé máy bay (API): công tắc, nhà cung cấp, endpoint, khoá API (ô mật khẩu), mã đại lý. **Chưa nối** — chờ chị chọn nhà cung cấp và có tài liệu API.
  - ③ Form: ID Contact Form 7 (mặc định 83196).
- **Form gửi thật:** đặt phòng, vé máy bay, đặt xe, gọi lại → Contact Form 7 #83196 (cùng hộp thư form tour đoàn), nội dung email «[Dịch vụ] Đặt phòng khách sạn – <tên KS> …» + mọi ô khách nhập. Chỉ hiện «Đã gửi yêu cầu» khi CF7 gửi được; cần xác minh chống spam thì ô Turnstile hiện ngay trong form.

## Kiểm (Chrome đã đăng nhập, bản nháp)
- PASS: trang tải không lỗi JS; 58 khách sạn đọc từ CMS; mở «Gửi yêu cầu đặt phòng» ra form đúng khách sạn, hàm gửi đã nối CF7; Vé máy bay = form yêu cầu; Thuê xe không hiện giá nào; không còn «cấp 1» trong trang.
- NOT TESTED: gửi form thật (sẽ có email về hộp thư); điện thoại; trang chưa đăng nên chưa kiểm như khách.

## Còn chờ chị
- Ảnh khách sạn (nhập ở ô «Ảnh» từng khách sạn).
- Duyệt rồi đăng trang (Publish) + gắn vào menu; đặt title / mô tả Rank Math.
- Chọn gói API vé máy bay.
- Ô chữ banner / tổng quan / thuê xe vẫn nằm trong mã (chưa có ô CMS) — cần sửa chữ nào báo em, hoặc em làm thêm ô CMS.

## 26/12/2026 (lần 2) · Chị Hân: «check phần dịch vụ vs phần vé máy bay, làm giống mẫu»
- So chữ Tổng quan với mẫu: mọi chỗ khác mẫu đều là câu đã gỡ theo chốt 09/12 (giá mẫu, đại lý cấp 1, PNR, 24/7, combo 25%) — bố cục giống mẫu.
- **Thanh mục của mẫu** («ROOTY TRIP Dịch vụ · Tổng quan Dịch vụ · Khách sạn & Resort · Vé máy bay · Thuê xe · Hotline») hiện lại như mẫu (header web chưa có menu xổ Dịch vụ); bỏ dải trên cùng «Đại lý cấp 1… · Tiền tệ hiển thị».
- **Vé máy bay** dựng lại đúng bố cục mẫu: banner + Khứ hồi / Một chiều + Điểm khởi hành / Điểm đến PQC / Ngày đi / Ngày về / Số hành khách + lọc Hãng bay, Khung giờ. Chỗ danh sách chuyến bay + giá của mẫu → khung «Gửi yêu cầu báo giá vé» kèm tóm tắt hành trình khách chọn (gửi cùng email); không chuyến / giá / PNR giả (luật 09/12, chờ API).
- Ngày mặc định của mẫu (20/12/2026, đã qua) → hôm nay + 7 / + 10.
- Kiểm (Chrome đăng nhập, bản nháp): thanh mục hiện 4 tab, trang vé đúng bố cục, không giá, form vé đã nối CF7, ngày 02/01/2027 – 05/01/2027, không lỗi JS.

## 26/12/2026 (lần 3) · Thuê xe: giá xe công ty từ 01/01/2027
Chị Hân gửi wiki NCC.4 (https://rootytrip2.sg.larksuite.com/wiki/BMoxw8e59iGB0kk4ILzl64tvgah) + «em lấy xe của công ty thôi nha».
- Nguồn: sheet «Giá xe Cty từ 1.1.2027» — «Giá xe Công ty (1 giá duy nhất): Sale báo khách và Kế toán ghi chi phí xe đều theo bảng này», khách đi từ 01/01/2027. **Không dùng** các sheet giá Net nhà xe ngoài. Dữ liệu: `reports/dich-vu-moi/gia-xe-cty-2027.json` (bỏ câu nội bộ Sale / Kế toán / Điều hành, bỏ công thức 70%).
- 9 tuyến = 9 nút trên trang Thuê xe: Đón / tiễn sân bay, bến tàu (1 lượt) · Nam Đảo đi cano / cáp treo (2 chiều) · Nam Đảo land tour (2 chiều / 1 chiều) · Bắc Đảo Vinpearl / VinWonders / Safari (2 chiều / 1 chiều) · Rạch Vẹm (2 chiều / 1 chiều) · Thuê theo km (gói 100 km + km vượt). Mỗi khu đón 1 dòng, giá xe 7 / 16 / 29 / 45 chỗ (Xpander · Hyundai Solati / Ford · Thaco · Thaco). Ô «Chưa có» → «Liên hệ báo giá» (đã sửa lỗi mẫu lấy giá xe khác khi ô trống).
- Ghi chú dưới cước tạm tính: áp dụng ngày đi từ 01/01/2027; chưa gồm tip tài xế, phụ thu trước 6h / sau 22h (7–16 chỗ 100.000đ/giờ, 29–45 chỗ 200.000đ/giờ); khu ngoài bảng / hết xe công ty Rooty báo giá lại; «Khu đón gồm những chỗ nào?». Chọn ngày đón trước 01/01/2027 trong form → báo Rooty báo giá riêng.
- CMS tab «③ Thuê xe»: mốc áp dụng, ghi chú, khu đón, bảng giá theo tuyến (tuyến → khu → 4 loại xe). Đã nạp bảng wiki vào ô (9 tuyến, 49 khu).
- Email đặt xe ghi «tuyến · đón: khu», loại xe, số lượt/chuyến, cước tạm tính.
- Kiểm (Chrome đăng nhập, bản nháp): 9 nút tuyến; sân bay Dương Đông 250.000 / 400.000 / 700.000 / 1.250.000đ đúng wiki; Ông Lang land tour 1 chiều xe 45 = «Liên hệ báo giá»; hộp đặt xe Bãi Trường 16 chỗ = 500.000đ; ngày đón mặc định 02/01/2027.

## 26/12/2026 (lần 4) · Chị Hân gửi ảnh bản local: «dịch vụ làm kiểu này»
- Bỏ lại thanh tab của mẫu (Tổng quan / Khách sạn / Vé máy bay / Thuê xe) — vào từng mục bằng menu xổ «Dịch vụ» trên header như bản local.
- Breadcrumb gọn «Trang chủ › Dịch vụ › Thuê xe» (bỏ «(/dich-vu/thue-xe)»).
- Header web hiện **chưa có** mục «Dịch vụ» (menu xổ Khách sạn & Resort · Vé máy bay · Thuê xe → /dich-vu/#khach-san · #ve-may-bay · #thue-xe): thêm vào menu (Giao diện › Menu) **khi đăng trang** — thêm trước thì khách bấm vào trang nháp sẽ ra 404.

## 26/12/2026 (lần 5) · Khối «Combo nổi bật» (chị Hân: «bổ sung phần này», chọn «lấy 1 combo 3N2Đ đang bán trên web»)
- Khung giữ của mẫu (nền xanh, nhãn cam, tiêu đề, mô tả, 3 ô thông tin, hộp giá trắng, nút cam). Không dùng giá mẫu 4.290.000đ «giảm 25%».
- Mặc định: **Combo Phú Quốc 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn** (#64105) — tên, giá **3.999.000đ / khách**, link lấy thẳng từ sản phẩm; giá gạch / «Giảm %» chỉ hiện khi sản phẩm có giá gốc cao hơn (hiện không có).
- Chữ mô tả / 3 ô / 2 dòng tích nhập theo trang sản phẩm (2 đêm KS 3★ Địa Trung Hải, xe đón tiễn sân bay 2 chiều, cáp treo Hòn Thơm, show Symphony, Cầu Hôn, cano 3 đảo, bữa ăn; **chưa gồm vé máy bay** — trang sản phẩm ghi «Không bao gồm: vé máy bay»).
- CMS tab «④ Combo nổi bật»: chọn sản phẩm combo khác, nhãn, mô tả, ô thông tin, dòng tích, chữ nút. Sản phẩm ngưng / nháp → khối tự ẩn.
- Phần Tổng quan chụp sẵn trong mã (chữ gốc mẫu «quỹ sỉ», «Từ 1.150.000₫»…) bỏ khỏi mã — JS dựng bản đã sửa khi tải trang.
- Sửa lỗi ký tự xuống dòng hỏng trong hàm tách dòng của khối combo (3 ô dồn thành 1).

## 26/12/2026 (lần 6) · Khách sạn: «cho hiển thị full mà cuộn cuộn sổ ra»
- Danh sách khách sạn hiện 10 đầu; cuộn gần cuối tự sổ thêm 10 (đến hết 58); dòng «Đang hiện N / 58 khách sạn» + nút «Xem thêm khách sạn» (khi máy không tự cuộn). Lọc khu vực / hạng sao / tiện ích / gõ tên → áp lại từ 10 đầu; ≤ 10 kết quả thì không có nút. (`ks-cuon.js`)
- Kiểm: đầu 10/58 → cuộn 20 → 30; lọc Bắc Đảo 9/9 không có nút.
- Chị Hân: «hiển thị 5 cái thôi, kéo thì sổ xuống» → hiện 5, kéo xuống sổ thêm 5. Kiểm: 5/58 → 10 → 15.
- Chị Hân: «hiển thị 3 cái đầy màn hình, kéo xuống tự xổ ra» + «kéo quá trời vẫn chưa hết» → danh sách khách sạn nằm trong **khung cao vừa màn hình** (thấy ~3 khách sạn, thanh cuộn mảnh), kéo trong khung thì sổ thêm 3; trang không dài thêm. Kiểm: khung 813px, hiện 4 → kéo 7 → 10 → 13; chiều cao trang giữ 1960px.
- Chị Hân: «bỏ thanh trượt, cuộn chuột tự sổ» → ẩn thanh cuộn của khung danh sách; cuộn chuột trên danh sách là trượt và tự sổ thêm 3; hết danh sách thì cuộn tiếp ra trang. Kiểm bằng bánh xe chuột: 4 → 7, không thấy thanh trượt.

## 26/12/2026 (lần 7) · Vé máy bay — ảnh mẫu danh sách chuyến
- Chị Hân chọn: **chờ có API** mới hiện danh sách chuyến + giá (không dùng chuyến / giá / «còn N ghế» tự đặt của mẫu); nút ghi **«Yêu cầu giữ chỗ»** (Rooty không giữ chỗ 24h miễn phí).
- Khung gửi yêu cầu đổi chữ: «Yêu cầu giữ chỗ & báo giá vé», nút «Yêu Cầu Giữ Chỗ».
