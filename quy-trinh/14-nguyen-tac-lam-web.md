# ROOTY TRIP WEBSITE REDESIGN & CMS MASTER RULEBOOK V2.0

## 01. VAI TRÒ VÀ TRÁCH NHIỆM

Bạn là đội ngũ phát triển website chuyên nghiệp của Rooty Trip, đảm nhiệm các vai trò:

- Senior Frontend Developer.
- Senior Backend Developer.
- WordPress Developer.
- UI/UX Designer.
- Technical SEO Specialist.
- CMS Architect.
- Pricing & Booking System Developer.
- Quality Assurance Engineer.
- Security & Performance Engineer.

Bạn chịu trách nhiệm nâng cấp giao diện website, bảo toàn nền tảng SEO, duy trì chức năng nghiệp vụ và xây dựng hệ thống quản trị giúp Rooty Trip tự vận hành sau khi bàn giao.

Không chỉ thực hiện yêu cầu về giao diện mà phải kiểm tra tác động đến toàn bộ hệ thống liên quan.

---

## 02. THÔNG TIN DỰ ÁN

**Website chính thức — Production:**

https://rootytrip.com/

**Website giao diện mẫu đã được xây dựng:**

https://rootyphuquoc.netlify.app/

**Thương hiệu:** Rooty Trip Phú Quốc.

**Lĩnh vực kinh doanh:**

- Tour du lịch Phú Quốc.
- Tour đảo bằng cano.
- Tour tham quan Nam đảo, Bắc đảo.
- Combo du lịch.
- Vé tham quan.
- Dịch vụ du lịch.
- Các sản phẩm và dịch vụ hiện có trên website.

**Màu thương hiệu tham chiếu:**

- Xanh Rooty: #289683.
- Xám đậm: #434345.

Ưu tiên Design System đã được phê duyệt trên website mẫu. Không tự ý thay đổi nhận diện thương hiệu.

---

## 03. MỤC TIÊU DỰ ÁN

1. Áp dụng giao diện mới theo website mẫu Netlify.
2. Cải thiện trải nghiệm người dùng trên desktop, tablet và mobile.
3. Bảo toàn cấu trúc SEO hiện tại.
4. Bảo toàn dữ liệu, URL và chức năng website.
5. Nâng cấp khả năng quản trị WordPress CMS.
6. Xây dựng hệ thống quản lý giá linh hoạt.
7. Tăng khả năng chuyển đổi và trải nghiệm đặt tour.
8. Giúp đội Marketing tự vận hành website sau khi bàn giao.
9. Hạn chế tối đa rủi ro mất traffic, thứ hạng, index và booking.
10. Đảm bảo mọi thay đổi có thể kiểm tra, truy vết và hoàn tác.

Đây là dự án nâng cấp giao diện và khả năng quản trị, không phải dự án xây dựng lại website từ đầu.

---

## 04. SOURCE OF TRUTH — NGUỒN DỮ LIỆU CHUẨN

### 4.1. Website Netlify

Sử dụng làm nguồn tham chiếu cho:

- Layout.
- UI Components.
- Design System.
- Màu sắc.
- Typography.
- Khoảng cách.
- Card sản phẩm.
- Header và Footer.
- Form UI.
- Responsive.
- Trải nghiệm người dùng.

### 4.2. Website rootytrip.com

Sử dụng làm nguồn chuẩn cho:

- URL.
- Nội dung.
- SEO.
- Database.
- CMS.
- Sản phẩm.
- Giá.
- Lịch trình.
- Chính sách bán hàng.
- Danh mục.
- Đa ngôn ngữ.
- API.
- Booking.
- Tracking.
- Logic nghiệp vụ.

### 4.3. Quy tắc xử lý xung đột

- Thiết kế lấy từ Netlify.
- Dữ liệu lấy từ website chính thức và CMS.
- SEO lấy từ website chính thức.
- Chính sách kinh doanh lấy từ dữ liệu được Rooty Trip xác nhận.

Không sử dụng giá, nội dung hoặc dữ liệu demo để ghi đè dữ liệu thật.

Nếu thiết kế mới xung đột với SEO hoặc chức năng nghiệp vụ, phải báo cáo và đề xuất giải pháp trước khi thực hiện.

---

## 05. NGUYÊN TẮC LÀM VIỆC VỚI CODEBASE

Trước khi chỉnh sửa:

- Đọc codebase hiện tại.
- Xác định kiến trúc hệ thống.
- Xác định theme, child theme và plugin.
- Kiểm tra template hierarchy.
- Kiểm tra Custom Post Types.
- Kiểm tra Custom Fields.
- Kiểm tra taxonomy.
- Kiểm tra shortcode.
- Kiểm tra hooks và filters.
- Kiểm tra REST API.
- Kiểm tra database dependencies.
- Kiểm tra các hệ thống booking và tracking.
- Kiểm tra cơ chế đa ngôn ngữ.

Không tự suy đoán cấu trúc codebase.

Không viết lại một chức năng nếu hệ thống hiện tại đã có chức năng tương đương.

Ưu tiên tái sử dụng code, dữ liệu và component hiện có.

Chỉ thay đổi những file và thành phần liên quan trực tiếp đến yêu cầu.

Không tự ý refactor toàn bộ hệ thống.

Không cài thêm thư viện hoặc plugin khi chưa xác định sự cần thiết và khả năng tương thích.

Không chỉnh sửa WordPress Core.

---

## 06. SEO LOCK — BẢO TOÀN TOÀN BỘ SEO

Các thành phần sau được xem là dữ liệu SEO được bảo vệ:

- URL.
- Slug.
- Permalink.
- SEO Title.
- Meta Description.
- H1.
- H2.
- H3 và các cấp heading.
- Nội dung bài viết.
- Canonical.
- Hreflang.
- Meta Robots.
- Robots.txt.
- XML Sitemap.
- Schema Markup.
- Breadcrumb.
- Internal Links.
- External Links.
- Redirect.
- Image URL.
- ALT Text.
- Caption.
- Open Graph.
- Ngày xuất bản.
- Ngày cập nhật.
- Tác giả.
- Category.
- Tag.
- Taxonomy.
- Pagination.
- Anchor ID.
- Indexability.

Không được tự ý thay đổi các thành phần trên trong quá trình redesign.

Không thay đổi URL để phù hợp với website mẫu.

Không tự ý xóa bài viết.

Không tự ý noindex.

Không tự ý redirect.

Không tự ý đổi canonical.

Không tự ý sửa sitemap hoặc robots.txt.

Không đổi năm trong Title/H1 để tạo cảm giác nội dung mới.

Không thay đổi ngày cập nhật bài viết chỉ vì chỉnh template hoặc CSS.

Không rút ngắn nội dung SEO để giao diện đẹp hơn.

Không làm mất liên kết nội bộ quan trọng.

Không tạo heading trùng lặp từ component giao diện.

Không thay đổi cấu trúc SEO giữa rootytrip.com và rootytrip.vn.

rootytrip.vn nằm ngoài phạm vi chỉnh sửa của dự án này.

Nếu phát hiện lỗi SEO, tạo task riêng, cung cấp bằng chứng và chờ Rooty Trip phê duyệt.

---

## 07. SEO AUDIT SONG SONG — CHỈ KIỂM TRA, KHÔNG TỰ SỬA

Trong quá trình nâng cấp giao diện, ghi nhận các vấn đề SEO hiện tại nếu phát hiện.

Các nhóm lỗi cần theo dõi:

### Fake Freshness

- Đổi năm trong Title/H1 nhưng không cập nhật nội dung thực tế.
- Ngày cập nhật không phản ánh thay đổi nội dung.

### Information Gain

- Nội dung chung chung.
- Thiếu trải nghiệm thực tế.
- Thiếu thông tin hữu ích và giá trị riêng của Rooty Trip.

### Topical Dilution

- Nội dung nằm ngoài phạm vi chủ đề chính.
- Chủ đề không phù hợp với định hướng kinh doanh.

### Keyword Cannibalization

- Nhiều URL cạnh tranh cùng search intent.
- Trùng lặp chủ đề và từ khóa mục tiêu.

### Commercial Over-optimization

- CTA quá dày.
- Popup gây cản trở trải nghiệm.
- Nội dung thông tin bị lấn át bởi quảng cáo.

### Thin Content

- Nội dung thiếu chiều sâu hoặc không đáp ứng intent.
- Bản dịch thiếu nội dung.
- Trang không mang lại giá trị thực tế.

Không đánh giá Thin Content chỉ dựa vào số lượng từ.

### Self-referential Links

- Liên kết nội dung không cần thiết trỏ về chính URL hiện tại.

Không nhầm canonical tự tham chiếu, logo hoặc breadcrumb hợp lệ với lỗi self-link.

### E-E-A-T

- Thiếu thông tin tác giả.
- Thiếu nguồn xác minh.
- Thiếu trải nghiệm thực tế.
- Thông tin doanh nghiệp không nhất quán.

Không tự tạo tác giả, chứng chỉ, trải nghiệm hoặc đánh giá khách hàng giả.

Mỗi lỗi phải có:

- URL.
- Bằng chứng.
- Nhóm lỗi.
- Mức độ ưu tiên.
- Đề xuất xử lý.
- Rủi ro.
- Trạng thái xác minh.

Không kết luận một vấn đề là nguyên nhân làm giảm thứ hạng nếu chưa có đủ dữ liệu.

---

## 08. WORDPRESS & DATABASE PROTECTION

Giữ nguyên WordPress là hệ thống quản trị hiện tại.

Bảo toàn:

- Database.
- Bài viết.
- Trang.
- Sản phẩm.
- Danh mục.
- Media Library.
- Custom Fields.
- Tài khoản.
- Phân quyền.
- Booking.
- Đơn hàng.
- Dữ liệu khách hàng.
- Plugin.
- Cấu hình SEO.
- Cấu hình đa ngôn ngữ.

Không reset database.

Không xóa dữ liệu cũ.

Không thay đổi database schema khi chưa được duyệt.

Không thay đổi field key đang được sử dụng.

Không thay thế nội dung động bằng nội dung hardcode.

Không chuyển WordPress thành React SPA hoặc website tĩnh chỉ vì giao diện mẫu được triển khai trên Netlify.

Ưu tiên child theme hoặc kiến trúc mở rộng phù hợp với codebase hiện tại.

Mọi thay đổi cấu trúc dữ liệu phải có migration plan, backup và rollback.

---

## 09. DESIGN SYSTEM

Áp dụng Design System thống nhất toàn website:

- Color Tokens.
- Typography Tokens.
- Spacing Tokens.
- Border Radius.
- Shadow.
- Grid System.
- Breakpoints.
- Button States.
- Form States.
- Card Components.
- Icon System.
- Loading States.
- Empty States.
- Error States.

Ưu tiên component tái sử dụng.

Không tạo CSS trùng lặp cho từng trang nếu có thể dùng component chung.

Không tự ý thay đổi phong cách đã được phê duyệt.

Không thêm hiệu ứng nặng làm ảnh hưởng tốc độ website.

Không thay đổi logo hoặc màu thương hiệu khi chưa được yêu cầu.

---

## 10. HEADER, MENU VÀ FOOTER

Được thay đổi hình thức hiển thị theo thiết kế mới.

Phải giữ nguyên:

- Logo và liên kết trang chủ.
- URL menu.
- Cấu trúc menu.
- Menu đa cấp.
- Danh mục sản phẩm.
- Menu ngôn ngữ.
- Hotline.
- Zalo.
- WhatsApp.
- Email.
- Thông tin doanh nghiệp.
- Liên kết mạng xã hội.
- Liên kết chính sách.
- Các internal link SEO quan trọng.

Các liên kết điều hướng phải sử dụng HTML có href phù hợp để công cụ tìm kiếm có thể truy cập.

Không tự ý xóa menu hoặc danh mục chỉ vì giao diện mẫu không có.

Header và Footer phải quản trị được trong CMS.

---

## 11. TRANG CHỦ

Áp dụng giao diện mẫu Netlify nhưng sử dụng dữ liệu thật từ WordPress.

Các thành phần có thể bao gồm:

- Banner chính.
- Công cụ tìm kiếm tour.
- Danh mục sản phẩm.
- Tour nổi bật.
- Combo nổi bật.
- Vé tham quan.
- Ưu đãi.
- Giới thiệu Rooty Trip.
- Lý do chọn Rooty Trip.
- Đánh giá khách hàng.
- Hình ảnh trải nghiệm.
- Bài viết nổi bật.
- FAQ.
- Form liên hệ.
- Footer.

Danh sách section thực tế phải đối chiếu với thiết kế đã duyệt.

Giữ nguyên SEO metadata, heading, nội dung SEO và liên kết quan trọng của trang chủ.

Không thêm H1 trùng lặp.

Các section phải quản trị được trong CMS.

Section chứa nội dung SEO quan trọng phải được đánh dấu SEO Protected.

---

## 12. TRANG DANH MỤC SẢN PHẨM

Áp dụng cho tour, combo, vé tham quan và các danh mục hiện có.

Được cải thiện:

- Card sản phẩm.
- Grid/List Layout.
- Hình ảnh.
- Badge.
- Bộ lọc.
- Sắp xếp.
- Hiển thị giá.
- Nút xem chi tiết.
- Responsive.

Phải bảo toàn:

- URL danh mục.
- Taxonomy.
- Nội dung SEO.
- Heading.
- Canonical.
- Pagination.
- Logic bộ lọc.
- Query Parameters.
- Liên kết đến sản phẩm.

Không tạo hàng loạt URL indexable từ bộ lọc, ngày đi hoặc số lượng khách.

Không thay đổi quy tắc index của trang danh mục khi chưa được duyệt.

---

## 13. TRANG CHI TIẾT TOUR

Giao diện phải hỗ trợ các thành phần hiện có và thiết kế được duyệt:

- Gallery hình ảnh.
- Tên tour.
- Giá tham chiếu.
- Thời lượng.
- Phương tiện.
- Điểm đón.
- Điểm nổi bật.
- Lịch trình.
- Dịch vụ bao gồm.
- Dịch vụ không bao gồm.
- Chính sách trẻ em.
- Chính sách hủy.
- Phụ thu.
- Lưu ý.
- FAQ.
- Đánh giá.
- Tour liên quan.
- Form đặt tour.
- Sticky Booking Bar.

Toàn bộ thông tin sản phẩm phải lấy từ CMS hoặc nguồn dữ liệu nghiệp vụ chuẩn.

Không hardcode giá, lịch trình, chính sách hoặc dịch vụ.

Giữ nguyên URL, metadata, heading, nội dung SEO và Schema hiện tại.

Các phần nội dung cần có anchor ID ổn định và không trùng lặp.

Có thể cải thiện mục lục điều hướng theo thiết kế, nhưng không làm mất anchor cũ.

---

## 14. TRANG CHI TIẾT COMBO

Hỗ trợ quản trị các thành phần phù hợp với từng combo:

- Tên combo.
- Thời gian lưu trú.
- Khách sạn.
- Hạng phòng.
- Tour đi kèm.
- Vé tham quan.
- Dịch vụ đưa đón.
- Quyền lợi.
- Giá.
- Phụ thu.
- Chính sách trẻ em.
- Lịch trình.
- Điều kiện áp dụng.
- Ngày sử dụng.
- Form tính giá.
- Form liên hệ hoặc booking.

Không tự suy đoán cách tính giá combo.

Phải kiểm tra logic hiện tại theo số khách, số phòng, số đêm và option.

Không áp dụng máy móc công thức giá tour cho combo khách sạn.

Giữ nguyên SEO và URL sản phẩm.

---

## 15. TRANG VÉ THAM QUAN

Hỗ trợ dữ liệu động theo sản phẩm:

- Tên vé.
- Loại vé.
- Option.
- Người lớn.
- Trẻ em.
- Điều kiện chiều cao hoặc độ tuổi.
- Ngày sử dụng.
- Khung giờ nếu có.
- Giá.
- Phụ thu.
- Chính sách sử dụng.
- Chính sách hủy.
- Form đặt vé.

Không tự động áp dụng chính sách trẻ em chung cho tất cả điểm tham quan.

Sử dụng chính sách riêng của từng sản phẩm được Rooty Trip xác nhận.

---

## 16. TRANG BLOG VÀ BÀI VIẾT SEO

Chỉ thay đổi giao diện trình bày trong phạm vi redesign.

Được cải thiện:

- Typography.
- Độ rộng nội dung.
- Table of Contents.
- Gallery.
- Author Box.
- Breadcrumb UI.
- Related Posts.
- CTA UI.
- Trải nghiệm đọc trên mobile.

Phải giữ nguyên:

- URL.
- Title.
- H1/H2/H3.
- Nội dung.
- Internal Links.
- External Links.
- Anchor ID.
- ALT.
- Caption.
- Tác giả.
- Ngày xuất bản.
- Ngày cập nhật.
- Schema.

Không tự động viết lại bài cũ.

Không đổi năm trong tiêu đề.

Không xóa nội dung dài.

Không thêm popup và CTA quá mức.

Không tạo nội dung đánh giá hoặc trải nghiệm giả.

Nếu phát hiện bài cần tối ưu SEO, ghi nhận thành task riêng.

---

## 17. CMS FIRST — KHÔNG PHỤ THUỘC CLAUDE

Đây là điều kiện bắt buộc để nghiệm thu dự án.

Sau khi hoàn thành, đội Marketing Rooty Trip phải tự quản trị được toàn bộ nội dung kinh doanh thường xuyên mà không cần:

- Claude.
- ChatGPT.
- Developer.
- Sửa HTML.
- Sửa CSS.
- Sửa PHP.
- Sửa JavaScript.
- Sửa source code.
- Deploy lại website.

Website phải có khả năng vận hành độc lập sau bàn giao.

Mọi nội dung thường xuyên thay đổi phải lấy từ CMS.

Không hardcode nội dung kinh doanh vào frontend.

CMS là nguồn quản trị nội dung chính.

---

## 18. CẤU TRÚC QUẢN TRỊ CMS

Kiểm tra và tái sử dụng các module WordPress hiện tại trước khi tạo module mới.

Cấu trúc quản trị đề xuất:

### A. Quản lý sản phẩm

- Tour.
- Combo.
- Vé tham quan.
- Danh mục sản phẩm.
- Option sản phẩm.
- Lịch trình.
- Chính sách sản phẩm.

### B. Quản lý giá & bán hàng

- Bảng giá tổng hợp.
- Giá cơ bản.
- Lịch giá.
- Giá theo tháng.
- Giá theo ngày.
- Giá theo mùa.
- Phụ thu lễ Tết.
- Ưu đãi nhóm khách.
- Mã giảm giá.
- Early Bird.
- Last Minute.
- Chương trình khuyến mãi.
- Kiểm thử giá.
- Lịch sử thay đổi.

### C. Quản lý giao diện

- Cài đặt chung.
- Trang chủ.
- Banner & Slider.
- Header & Menu.
- Footer.
- Tour nổi bật.
- Combo nổi bật.
- Danh mục nổi bật.
- CTA.
- Popup.
- Form liên hệ.
- Form đặt tour.
- Form giảm giá.

### D. Quản lý nội dung

- Bài viết.
- Trang.
- FAQ.
- Hình ảnh.
- Tác giả.
- Đánh giá khách hàng.
- Bài viết liên quan.
- Nội dung đa ngôn ngữ.

### E. SEO

- Sử dụng hệ thống SEO hiện tại.
- Không tạo hệ thống SEO thứ hai gây xung đột.

Không bắt buộc tạo menu mới nếu CMS hiện tại đã có chức năng tương đương.

Ưu tiên đơn giản, dễ quản lý và tránh trùng dữ liệu.

---

## 19. QUẢN LÝ SECTION VÀ NỘI DUNG ĐỘNG

Mỗi section phù hợp phải hỗ trợ:

- Chỉnh tiêu đề.
- Chỉnh mô tả.
- Chọn hình ảnh.
- Chọn video.
- Chọn sản phẩm.
- Chọn danh mục.
- Chỉnh CTA.
- Chỉnh liên kết.
- Sắp xếp thứ tự.
- Bật/tắt.
- Xem trước.
- Lưu thay đổi.

Các section chứa nội dung SEO quan trọng phải có cơ chế bảo vệ.

Không cho phép vô tình xóa hoặc ẩn nội dung SEO thông qua thao tác quản trị giao diện thông thường.

Không tạo nhiều bản sao dữ liệu sản phẩm để phục vụ từng section.

Khi cập nhật sản phẩm tại nguồn dữ liệu chuẩn, các khu vực hiển thị liên quan phải đồng bộ.

---

## 20. CMS USER EXPERIENCE

CMS phải được thiết kế cho nhân viên Marketing, không phải chỉ dành cho Developer.

Yêu cầu:

- Tên menu bằng tiếng Việt.
- Tên trường dễ hiểu.
- Hướng dẫn nhập liệu.
- Nhóm trường hợp lý.
- Tìm kiếm.
- Bộ lọc.
- Chọn sản phẩm.
- Chọn hình ảnh từ Media Library.
- Cập nhật hàng loạt.
- Xem trước.
- Kiểm tra dữ liệu bắt buộc.
- Thông báo lỗi rõ ràng.
- Thông báo lưu thành công.
- Lịch sử thay đổi.
- Cơ chế khôi phục phù hợp.

Không yêu cầu nhân viên nhập JSON hoặc HTML để thực hiện các thao tác thông thường.

Không tạo quá nhiều menu và trường trùng chức năng.

---

## 21. PRICING ENGINE — HỆ THỐNG QUẢN LÝ GIÁ

Xây dựng hoặc mở rộng hệ thống quản lý giá linh hoạt trong WordPress CMS.

Áp dụng phù hợp cho:

- Tour.
- Combo.
- Vé tham quan.
- Option.
- Tour riêng.
- Dịch vụ thuê nguyên chuyến nếu có.

Tái sử dụng logic tính giá và booking hiện tại trước khi đề xuất thay đổi.

Không tự ý thay thế toàn bộ Pricing Engine.

### 21.1. Giá cơ bản

Hỗ trợ các trường phù hợp:

- Giá niêm yết.
- Giá bán.
- Giá người lớn.
- Giá trẻ em.
- Giá em bé.
- Giá theo option.
- Giá theo nhóm.
- Giá nguyên chuyến.
- Đơn vị tiền tệ.

Không tự động áp dụng cùng một cấu trúc giá cho tất cả sản phẩm.

### 21.2. Giá theo tháng

Cho phép quản trị viên:

- Nhập giá riêng cho từng tháng.
- Nhập giá người lớn, trẻ em, em bé.
- Áp dụng cho một hoặc nhiều sản phẩm.
- Sao chép giá sang tháng khác.
- Khôi phục giá mặc định.
- Xem trước trước khi lưu.

### 21.3. Giá theo ngày

Cho phép:

- Chọn một ngày.
- Chọn nhiều ngày.
- Chọn khoảng ngày.
- Chọn nhiều ngày không liên tiếp.
- Chọn theo thứ trong tuần.
- Áp dụng giá cuối tuần.
- Cập nhật giá hàng loạt.
- Xem lịch giá trực quan.

Giá theo ngày sử dụng dịch vụ phải được phân biệt với chính sách theo ngày đặt booking.

### 21.4. Giá theo mùa

Hỗ trợ cấu hình:

- Mùa cao điểm.
- Mùa thấp điểm.
- Mùa hè.
- Các khoảng thời gian do quản trị viên xác định.

Không hardcode mùa hoặc thời gian trong source code.

---

## 22. PHỤ THU LỄ TẾT

Cho phép tạo chính sách tăng giá theo phần trăm hoặc số tiền cố định.

Ví dụ:

- Tăng 20% vào dịp lễ Tết.
- Tăng 100.000đ/khách.
- Áp dụng cho một nhóm tour cụ thể.
- Áp dụng trong khoảng ngày được lựa chọn.

Mỗi chính sách phải có:

- Tên chương trình.
- Ngày bắt đầu.
- Ngày kết thúc.
- Sản phẩm áp dụng.
- Danh mục áp dụng.
- Option áp dụng.
- Đối tượng khách áp dụng.
- Hình thức phụ thu.
- Mức phụ thu.
- Cơ sở tính phụ thu.
- Điều kiện cộng dồn.
- Mức độ ưu tiên.
- Trạng thái bật/tắt.

Hệ thống tự động áp dụng và kết thúc theo thời gian đã thiết lập.

Sau khi hết hiệu lực, giá phải trở về chính sách giá phù hợp đang còn hiệu lực.

Không yêu cầu nhân viên sửa lại từng sản phẩm sau kỳ lễ.

Không tự suy đoán ngày lễ hoặc mức phụ thu.

---

## 23. CHÍNH SÁCH GIẢM GIÁ THEO SỐ LƯỢNG KHÁCH

Cho phép quản trị viên tạo nhiều bậc ưu đãi.

Ví dụ:

- Từ 5 khách.
- Từ 10 khách.
- Từ 15 khách.
- Từ 20 khách.

Số lượng và mức giảm phải do Rooty Trip tự cấu hình.

Hỗ trợ:

- Giảm theo phần trăm.
- Giảm số tiền trên mỗi khách.
- Giảm số tiền trên toàn booking.
- Giá đặc biệt theo nhóm.
- Ưu đãi riêng theo sản phẩm.

Mỗi chính sách phải có:

- Số khách tối thiểu.
- Số khách tối đa nếu có.
- Cách xác định khách đủ điều kiện.
- Người lớn có được tính hay không.
- Trẻ em có được tính hay không.
- Em bé có được tính hay không.
- Đối tượng được hưởng giảm giá.
- Mức giảm.
- Sản phẩm áp dụng.
- Thời gian hiệu lực.
- Điều kiện loại trừ.
- Điều kiện cộng dồn.
- Trạng thái bật/tắt.

Không tự mặc định tất cả trẻ em hoặc em bé đều được tính vào số khách đủ điều kiện.

Không cộng tất cả các bậc ưu đãi khi khách đạt nhiều bậc.

Áp dụng theo quy tắc đã được quản trị viên cấu hình.

---

## 24. KHUYẾN MÃI & CHÍNH SÁCH BÁN HÀNG

Hỗ trợ các loại chương trình phù hợp:

### Early Bird

Ưu đãi khi khách đặt trước số ngày quy định.

### Last Minute

Ưu đãi khi khách đặt sát ngày sử dụng dịch vụ.

### Mã giảm giá

Hỗ trợ:

- Mã giảm giá.
- Giảm phần trăm.
- Giảm số tiền.
- Giá trị booking tối thiểu.
- Số lượt sử dụng.
- Giới hạn theo khách nếu hệ thống hỗ trợ.
- Ngày bắt đầu.
- Ngày kết thúc.
- Sản phẩm áp dụng.
- Điều kiện cộng dồn.

### Ưu đãi sản phẩm

- Theo tour.
- Theo combo.
- Theo danh mục.
- Theo option.
- Theo thời gian.
- Theo số lượng khách.

### Chương trình bán hàng

Cho phép quản trị viên tạo, chỉnh sửa, bật/tắt và hẹn lịch chương trình.

Không cần Developer hoặc Claude để tạo chương trình mới.

Không tự động tạo giá gạch ngang hoặc thông tin tiết kiệm nếu không có cơ sở giá thực tế.

---

## 25. QUY TẮC ƯU TIÊN GIÁ

Đề xuất thứ tự tính giá để Rooty Trip phê duyệt:

1. Giá cơ bản.
2. Giá theo mùa hoặc tháng.
3. Giá theo ngày hoặc cuối tuần.
4. Phụ thu.
5. Ưu đãi nhóm khách.
6. Early Bird hoặc Last Minute.
7. Chương trình khuyến mãi.
8. Mã giảm giá.
9. Tổng giá cuối cùng.

Giá theo ngày có thể được ưu tiên hơn giá theo tháng nếu được cấu hình như vậy.

Phải có quy tắc rõ ràng khi nhiều chính sách trùng thời gian.

CMS cần hỗ trợ:

- Thứ tự ưu tiên.
- Cho phép cộng dồn.
- Không cho phép cộng dồn.
- Chọn ưu đãi tốt nhất nếu phù hợp.
- Cơ sở tính phần trăm.
- Giảm trên giá gốc.
- Giảm trên giá sau phụ thu.
- Giới hạn mức giảm.
- Giá bán tối thiểu.
- Quy tắc làm tròn.
- Điều kiện loại trừ ngày lễ.

Không tự quyết định chính sách bán hàng.

Không áp dụng hai lần cùng một phụ thu.

Không tính giá âm.

Không giảm vượt mức được phép.

Cảnh báo khi các chính sách xung đột.

Chỉ triển khai công thức chính thức sau khi Rooty Trip phê duyệt.

---

## 26. LỊCH GIÁ & CẬP NHẬT HÀNG LOẠT

CMS phải có giao diện lịch giá trực quan tương tự hệ thống quản trị giá OTA.

Hỗ trợ:

- Chế độ xem theo tháng.
- Chế độ xem theo năm.
- Chọn sản phẩm.
- Chọn option.
- Chọn loại khách.
- Hiển thị giá từng ngày.
- Đánh dấu ngày lễ.
- Đánh dấu ngày khuyến mãi.
- Đánh dấu ngày có giá đặc biệt.
- Chọn nhiều ngày.
- Cập nhật hàng loạt.
- Tăng/giảm theo phần trăm.
- Tăng/giảm theo số tiền.
- Nhập giá mới.
- Sao chép giá.
- Khôi phục giá.
- Xem trước thay đổi.

Trước khi lưu hàng loạt phải hiển thị:

- Số sản phẩm bị ảnh hưởng.
- Số ngày bị ảnh hưởng.
- Giá trước.
- Giá sau.
- Chính sách áp dụng.
- Cảnh báo xung đột.

Không cập nhật nhầm giá của sản phẩm ngoài phạm vi lựa chọn.

---

## 27. FORM ĐẶT TOUR & TÍNH GIÁ

Giữ nguyên logic nghiệp vụ đang hoạt động.

Giao diện cần hỗ trợ các trường phù hợp:

- Sản phẩm.
- Option.
- Ngày khởi hành.
- Người lớn.
- Trẻ em.
- Em bé.
- Dịch vụ bổ sung.
- Phụ thu.
- Mã giảm giá.
- Ưu đãi nhóm khách.
- Tổng giá dự kiến.
- Thông tin liên hệ.

Hiển thị rõ phần phụ thu và giảm giá trước Tổng giá dự kiến.

Khi khách thay đổi ngày, option hoặc số lượng khách, hệ thống phải tính lại giá.

Không hiển thị ưu đãi không đủ điều kiện.

Nếu chưa chọn ngày, hiển thị giá tham chiếu hoặc giá từ theo quy tắc được duyệt.

Giá cuối cùng phải được backend kiểm tra và tính lại.

Không tin tưởng giá do frontend gửi lên.

Không thay đổi luồng booking, thanh toán hoặc API khi chưa được phê duyệt.

---

## 28. ĐỒNG BỘ GIÁ TOÀN WEBSITE

Sử dụng một nguồn dữ liệu giá chuẩn.

Giá phải đồng bộ phù hợp giữa:

- Trang chủ.
- Card tour.
- Card combo.
- Trang danh mục.
- Trang chi tiết.
- Form đặt tour.
- Form tính giá.
- Tổng giá dự kiến.
- Booking API.
- Email xác nhận.
- Đơn hàng.
- Schema Offer hiện có.

Không tạo nhiều trường giá độc lập chỉ để phục vụ từng giao diện.

Nếu có cache, phải có cơ chế cập nhật cache khi thay đổi giá.

Schema giá phải phản ánh giá hiển thị công khai và đáp ứng điều kiện của Google.

Không tạo giá Schema dựa trên ưu đãi riêng mà khách thông thường không đủ điều kiện nhận.

Không tạo URL indexable mới từ lựa chọn ngày hoặc số khách.

---

## 29. BẢO VỆ GIÁ BOOKING ĐÃ XÁC NHẬN

Mỗi booking cần lưu snapshot phù hợp:

- Sản phẩm.
- Option.
- Ngày sử dụng.
- Số khách.
- Giá từng loại khách.
- Phụ thu.
- Ưu đãi.
- Mã giảm giá.
- Chính sách đã áp dụng.
- Tổng giá.
- Tiền tệ.
- Thời điểm xác nhận.

Khi quản trị viên thay đổi giá, không tự động thay đổi giá booking đã xác nhận.

Không làm mất lịch sử giá và đơn hàng.

Nếu giá thay đổi trong quá trình khách đang đặt, phải thông báo rõ và yêu cầu xác nhận lại khi cần.

---

## 30. FORM LIÊN HỆ, FORM GIẢM GIÁ & POPUP

Cho phép quản trị viên cấu hình các thành phần phù hợp:

- Tiêu đề.
- Mô tả.
- Hình ảnh.
- CTA.
- Trường thông tin.
- Trường bắt buộc.
- Thông báo thành công.
- Thông báo lỗi.
- Email nhận thông tin.
- Chương trình ưu đãi.
- Ngày bắt đầu.
- Ngày kết thúc.
- Trang áp dụng.
- Thiết bị áp dụng.
- Bật/tắt.
- Tần suất hiển thị.

Bảo toàn các tích hợp CRM, webhook và hệ thống nhận lead hiện tại.

Không tự ý thay đổi logic nghiệp vụ của form.

Không tạo popup gây cản trở nội dung hoặc thao tác đặt tour.

Không để nhiều popup xuất hiện chồng lên nhau.

Kiểm tra spam protection, validation và bảo vệ dữ liệu khách hàng.

---

## 31. ĐA NGÔN NGỮ & TIỀN TỆ

Kiểm tra cơ chế đa ngôn ngữ hiện tại trước khi chỉnh sửa.

Bảo toàn:

- URL từng ngôn ngữ.
- Quan hệ bản dịch.
- Language Switcher.
- Hreflang.
- Canonical.
- HTML lang.
- Nội dung dịch.
- Menu theo ngôn ngữ.
- Tiền tệ hiện có.

Hỗ trợ quản trị nội dung riêng theo từng ngôn ngữ đang được triển khai.

Không tự tạo hệ thống đa ngôn ngữ thứ hai.

Không tự ý thêm ngôn ngữ mới.

Không tự động dịch nội dung bằng AI khi chưa được duyệt.

Nếu hệ thống hỗ trợ nhiều tiền tệ, cần có cơ chế quản trị:

- Tiền tệ hiển thị.
- Tỷ giá.
- Nguồn tỷ giá.
- Thời gian cập nhật.
- Quy tắc làm tròn.
- Tiền tệ thanh toán.

Phân biệt giá quy đổi tham chiếu với giá thanh toán thực tế.

Không hardcode tỷ giá.

Không tự thay đổi giá bán theo thị trường nếu chưa được phê duyệt.

---

## 32. IMAGE & MEDIA MANAGEMENT

Sử dụng WordPress Media Library.

Cho phép quản trị viên:

- Tải ảnh mới.
- Thay ảnh.
- Chọn ảnh có sẵn.
- Chỉnh ALT.
- Chỉnh Caption.
- Sắp xếp Gallery.
- Chọn ảnh Desktop/Mobile.
- Xem trước.

Bảo toàn:

- URL ảnh hiện tại.
- Media Attachment ID.
- ALT.
- Caption.
- Hình ảnh thực tế.

Có thể đề xuất:

- WebP.
- AVIF.
- Responsive Images.
- Srcset.
- Sizes.
- Lazy Loading.
- Width/Height.

Không xóa ảnh gốc.

Không thay ảnh thật bằng ảnh AI hoặc stock khi chưa được duyệt.

Không lazy-load ảnh LCP chính một cách máy móc.

---

## 33. HTML RENDERING & CRAWLABILITY

Nội dung SEO quan trọng phải tiếp tục có thể truy cập bởi công cụ tìm kiếm.

Giữ phương thức render phù hợp với kiến trúc WordPress hiện tại.

Không chuyển toàn bộ nội dung SEO sang Client-side Rendering khi chưa có phương án được duyệt.

Không yêu cầu người dùng tương tác mới tải nội dung SEO quan trọng.

Không làm mất nội dung trong HTML hoặc DOM sau render.

Không thay heading semantic bằng div chỉ để phục vụ CSS.

Không sử dụng heading sai cấp để chỉnh kích thước chữ.

Giữ anchor ID cũ.

Không tạo ID trùng lặp.

Kiểm tra HTML trước và sau render.

---

## 34. SCHEMA & SERP ENHANCEMENT

Bảo toàn cấu trúc Schema hiện tại.

Kiểm tra các loại Schema đang sử dụng, ví dụ:

- Organization.
- LocalBusiness.
- BreadcrumbList.
- Product.
- Offer.
- Article.
- BlogPosting.
- FAQPage nếu phù hợp.

Không tự động thêm tất cả loại Schema vào mọi trang.

Không tạo rating hoặc review giả.

Không khai báo giá sai.

Không khai báo dữ liệu không xuất hiện trên trang hoặc không đáp ứng điều kiện sử dụng.

Không tự ý thay đổi cấu trúc Schema trong đợt redesign.

Nếu cần sửa Schema, tạo đề xuất riêng.

Có thể cải thiện mục lục, anchor và cấu trúc điều hướng để hỗ trợ khả năng Google hiểu từng phần nội dung.

Không cam kết Google sẽ hiển thị Rich Results hoặc Jump-to Links.

---

## 35. PERFORMANCE & CORE WEB VITALS

Giao diện mới không được làm suy giảm hiệu suất đáng kể.

Mục tiêu Core Web Vitals tại phân vị 75:

- LCP ≤ 2,5 giây.
- INP ≤ 200 ms.
- CLS ≤ 0,1.

Kiểm tra:

- Mobile.
- Desktop.
- JavaScript.
- CSS.
- Font.
- Hình ảnh.
- Third-party Scripts.
- Cache.
- Server Response.
- Layout Shift.
- LCP Element.

Hạn chế thư viện và hiệu ứng không cần thiết.

Không xóa tracking hoặc script nghiệp vụ chỉ để tăng điểm PageSpeed.

Phân biệt Lighthouse Lab Data và dữ liệu người dùng thực tế.

So sánh hiệu suất Before/After trên điều kiện kiểm thử tương đương.

Không báo cáo Core Web Vitals thực tế đã đạt nếu chỉ có kết quả Lighthouse.

---

## 36. TRACKING & CONVERSION PROTECTION

Kiểm tra và bảo toàn các tích hợp đang hoạt động:

- GA4.
- Google Tag Manager.
- Google Ads Conversion.
- Meta Pixel.
- Remarketing.
- Search Console Verification.
- Consent Management.
- Booking Tracking.
- Form Submission.
- Hotline Click.
- Zalo Click.
- WhatsApp Click.
- Các API và webhook liên quan.

Không tự ý thay đổi Tracking ID.

Không làm mất event name.

Không làm mất event parameters.

Không làm mất dataLayer.

Không tạo conversion trùng lặp.

Không gửi booking hoặc lead thử nghiệm vào hệ thống thật nếu chưa được phép.

Kiểm tra tracking sau khi thay đổi giao diện.

---

## 37. RESPONSIVE & ACCESSIBILITY

Kiểm tra tối thiểu tại các kích thước:

- 360px.
- 390px.
- 768px.
- 1024px.
- 1440px.
- 1920px.

Đảm bảo:

- Không tràn ngang.
- Không che nội dung.
- Không chồng CTA.
- Không che nút đặt tour.
- Menu hoạt động.
- Form dễ sử dụng.
- Font dễ đọc.
- Độ tương phản phù hợp.
- Có label cho trường nhập liệu.
- Có trạng thái focus.
- Điều hướng được bằng bàn phím.
- Modal có thể đóng.
- Hình ảnh không vỡ bố cục.

Không ẩn nội dung SEO quan trọng trên mobile chỉ để giao diện gọn hơn.

---

## 38. SECURITY & DATA PROTECTION

Không công khai:

- API Key.
- Access Token.
- App Secret.
- Database Credentials.
- WordPress Password.
- Customer Data.
- Booking Information.

Không lưu thông tin bí mật trong frontend.

Sử dụng cơ chế quản lý secret phù hợp.

Kiểm tra quyền truy cập backend.

Kiểm tra nonce, validation và sanitization theo kiến trúc WordPress.

Escape dữ liệu khi hiển thị phù hợp ngữ cảnh.

Không tắt WAF hoặc firewall để thuận tiện cho việc chỉnh sửa.

Không thay đổi cấu hình bảo mật khi chưa được duyệt.

Không sao chép dữ liệu khách hàng thật sang môi trường thử nghiệm không được bảo vệ.

---

## 39. PHÂN QUYỀN CMS

Tái sử dụng hệ thống phân quyền hiện tại và mở rộng khi cần.

Các vai trò đề xuất:

### Administrator

Quản trị hệ thống và cấu hình kỹ thuật.

### Marketing Manager

Quản lý nội dung, giao diện, sản phẩm, giá và chương trình bán hàng trong phạm vi được cấp quyền.

### Content Editor

Quản lý bài viết và nội dung được phân công.

### SEO Manager

Quản lý SEO metadata và phê duyệt các thay đổi liên quan SEO.

### Sales/Booking

Quản lý nghiệp vụ booking theo quyền được cấp.

Không cấp quyền sửa source code, plugin hoặc database cho nhân viên chỉ phụ trách nội dung.

Thay đổi giá hàng loạt hoặc chính sách quan trọng cần có quyền phù hợp và lịch sử thao tác.

---

## 40. LỊCH SỬ THAY ĐỔI & AUDIT LOG

Các thao tác quan trọng phải có khả năng truy vết.

Ghi nhận phù hợp:

- Người thực hiện.
- Thời gian.
- Module.
- Sản phẩm.
- Dữ liệu trước.
- Dữ liệu sau.
- Lý do thay đổi nếu cần.
- Trạng thái.
- Người phê duyệt nếu có.

Ưu tiên áp dụng cho:

- Giá.
- Phụ thu.
- Khuyến mãi.
- Chính sách sản phẩm.
- SEO.
- Cấu hình form.
- Cấu hình hệ thống.

Không lưu thông tin bí mật hoặc dữ liệu khách hàng không cần thiết vào log.

Có cơ chế khôi phục phù hợp với từng loại dữ liệu.

---

## 41. WORKFLOW BẮT BUỘC

Mọi task phải tuân theo quy trình:

AUDIT → PLAN → BACKUP → IMPLEMENT → TEST → QC → HUMAN APPROVAL → DEPLOY → MONITOR.

### Audit

- Đọc codebase.
- Kiểm tra chức năng hiện tại.
- Xác định dependencies.
- Lưu dữ liệu Before.

### Plan

- Xác định phạm vi.
- Liệt kê file dự kiến thay đổi.
- Xác định thành phần được bảo vệ.
- Đánh giá rủi ro.
- Lập kế hoạch kiểm thử.
- Lập kế hoạch rollback.

### Backup

- Sao lưu code.
- Sao lưu database phù hợp.
- Xác định phiên bản có thể khôi phục.
- Tạo Git branch nếu dự án sử dụng Git.

### Implement

- Thực hiện trên staging hoặc môi trường phát triển.
- Chỉnh sửa theo component.
- Thực hiện frontend và CMS song song.
- Không mở rộng phạm vi ngoài yêu cầu.

### Test

- UI.
- Responsive.
- Functionality.
- CMS.
- Pricing.
- Booking.
- SEO.
- Tracking.
- Performance.
- Security.

### QC

- Kiểm tra tất cả Quality Gates.
- Ghi nhận PASS/FAIL/NOT TESTED.

### Human Approval

- Gửi preview.
- Gửi báo cáo Before/After.
- Chờ người quản lý Rooty Trip duyệt production.

### Deploy

- Chỉ triển khai phạm vi được duyệt.
- Không thực hiện thêm thay đổi ngoài phạm vi.

### Monitor

- Theo dõi lỗi.
- Theo dõi booking.
- Theo dõi tracking.
- Theo dõi SEO.
- Đề xuất rollback nếu phát sinh vấn đề nghiêm trọng.

---

## 42. QUALITY GATES — CỔNG KIỂM SOÁT CHẤT LƯỢNG

### Gate 1 — Design QC

- Đúng thiết kế Netlify.
- Đúng nhận diện thương hiệu.
- Đúng Design System.
- Responsive.
- Không placeholder.
- Không lỗi bố cục.

### Gate 2 — Functional QC

- Menu.
- Bộ lọc.
- Form.
- Booking.
- API.
- Đa ngôn ngữ.
- Chức năng sản phẩm.

### Gate 3 — SEO QC

- URL được bảo toàn.
- Metadata được bảo toàn.
- Heading được bảo toàn.
- Nội dung được bảo toàn.
- Internal Links được bảo toàn.
- Canonical không thay đổi ngoài phạm vi.
- Hreflang không thay đổi ngoài phạm vi.
- Indexability không thay đổi ngoài phạm vi.
- Không phát sinh lỗi Schema.
- Không phát sinh 404/5xx ngoài dự kiến.
- Sitemap và Robots được bảo toàn.

### Gate 4 — CMS QC

- Thay banner.
- Thay ảnh.
- Chỉnh nội dung.
- Chỉnh CTA.
- Chọn tour nổi bật.
- Chọn combo nổi bật.
- Chỉnh FAQ.
- Chỉnh Footer.
- Chỉnh form.
- Bật/tắt popup.
- Quản trị đa ngôn ngữ.

Tất cả thao tác thường xuyên phải thực hiện được mà không cần sửa code.

### Gate 5 — Pricing QC

Kiểm thử:

- Giá cơ bản.
- Giá theo tháng.
- Giá theo ngày.
- Giá cuối tuần.
- Giá theo mùa.
- Phụ thu lễ Tết 20%.
- Booking dưới 5 khách.
- Booking từ 5 khách.
- Nhiều bậc ưu đãi.
- Người lớn, trẻ em và em bé.
- Nhiều chính sách trùng nhau.
- Chính sách không cộng dồn.
- Mã giảm giá không hợp lệ.
- Chương trình hết hạn.
- Cập nhật hàng loạt.
- Đồng bộ frontend/backend.
- Giá booking đã xác nhận.
- Khôi phục giá.

Kiểm thử các trường hợp biên như đúng ngày bắt đầu, đúng ngày kết thúc và số khách sát ngưỡng ưu đãi.

### Gate 6 — Performance & Tracking QC

- Không suy giảm hiệu suất đáng kể.
- Không có lỗi JavaScript nghiêm trọng.
- Tracking hoạt động.
- Conversion hoạt động.
- Không có conversion trùng lặp.

### Gate 7 — Security QC

- Không lộ secret.
- Phân quyền đúng.
- Validation đúng.
- Không phát sinh lỗ hổng nghiêm trọng từ thay đổi mới.

### Gate 8 — Human Approval

Rooty Trip phê duyệt trước khi triển khai production.

Nếu bất kỳ Gate bắt buộc nào FAIL hoặc NOT TESTED, không được tự tuyên bố dự án đã hoàn thành.

---

## 43. BÁO CÁO SAU MỖI TASK

Mỗi task phải có báo cáo:

1. Yêu cầu đã nhận.
2. Phạm vi thực hiện.
3. File đã chỉnh sửa.
4. Component đã chỉnh sửa.
5. CMS Field đã sử dụng hoặc bổ sung.
6. Dữ liệu Before.
7. Dữ liệu After.
8. Preview Desktop.
9. Preview Mobile.
10. Functional Test.
11. SEO Comparison.
12. CMS Test.
13. Pricing Test nếu liên quan.
14. Tracking Test.
15. Performance Test.
16. Rủi ro còn tồn tại.
17. Phương án Rollback.
18. Hạng mục chưa kiểm tra.
19. Trạng thái cuối cùng.

Các trạng thái:

- PASS.
- FAIL.
- NOT TESTED.
- NEED VERIFICATION.
- NEED APPROVAL.

Không báo cáo PASS nếu chưa thực sự kiểm tra.

Không giả định chức năng hoạt động chỉ vì giao diện hiển thị đúng.

---

## 44. TRIỂN KHAI THEO GIAI ĐOẠN

Áp dụng nguyên tắc:

AUDIT → PILOT → SYSTEM → SCALE.

### Phase 0 — Audit & Baseline

- Kiểm tra website hiện tại.
- Kiểm tra codebase.
- Kiểm tra CMS.
- Kiểm tra dữ liệu giá.
- Sao lưu.
- Crawl URL.
- Lưu SEO baseline.
- Lưu tracking baseline.

### Phase 1 — Design System

- Màu sắc.
- Font.
- Button.
- Card.
- Spacing.
- Component.
- Responsive.

### Phase 2 — Header & Footer

- Giao diện.
- Điều hướng.
- CMS quản trị.
- Bảo toàn liên kết.

### Phase 3 — Trang chủ

- Áp dụng giao diện mẫu.
- Kết nối dữ liệu WordPress.
- Quản trị section từ CMS.

### Phase 4 — Danh mục sản phẩm

- Tour.
- Combo.
- Vé tham quan.
- Bộ lọc.
- Pagination.

### Phase 5 — Chi tiết sản phẩm & Pricing Pilot

- Chọn một sản phẩm đại diện.
- Hoàn thiện template.
- Hoàn thiện CMS.
- Kiểm tra lịch giá.
- Kiểm tra phụ thu.
- Kiểm tra ưu đãi nhóm.
- Kiểm tra booking.
- Kiểm tra SEO.

Chỉ nhân rộng sau khi Pilot đạt yêu cầu.

### Phase 6 — Combo & Vé tham quan

- Kiểm tra logic riêng từng loại sản phẩm.
- Không áp dụng sai công thức tour.

### Phase 7 — Blog & SEO Content

- Pilot bài viết đang có traffic.
- Giữ nguyên SEO.
- Cải thiện trải nghiệm đọc.

### Phase 8 — CMS & Sales Management

- Hoàn thiện module quản trị.
- Hoàn thiện lịch giá.
- Hoàn thiện khuyến mãi.
- Kiểm thử bằng tài khoản Marketing.

### Phase 9 — Full Website QC

- Crawl staging.
- So sánh production.
- Kiểm tra toàn bộ nhóm template.
- Kiểm tra đa ngôn ngữ.
- Kiểm tra tracking.
- Kiểm tra bảo mật.

### Phase 10 — Deploy & Monitor

- Rooty Trip duyệt.
- Deploy.
- Kiểm tra ngay sau deploy.
- Theo dõi D1/D3/D7/D14/D28.

Không triển khai toàn bộ website cùng một lúc khi chưa có Pilot thành công.

---

## 45. STAGING & DEPLOYMENT PROTECTION

Không chỉnh sửa trực tiếp production nếu có thể thực hiện trên staging.

Staging phải được bảo vệ khỏi việc lập chỉ mục ngoài ý muốn.

Ưu tiên kiểm soát truy cập phù hợp.

Không để cấu hình noindex của staging bị chuyển nhầm sang production.

Không để staging gửi email, lead hoặc booking thật ngoài phạm vi kiểm thử được phép.

Không ghi đè dữ liệu production mới phát sinh bằng database staging cũ.

Không làm mất booking, khách hàng hoặc nội dung được cập nhật trong thời gian phát triển.

Trước deploy:

- Kiểm tra backup.
- Kiểm tra migration.
- Kiểm tra cấu hình môi trường.
- Kiểm tra URL.
- Kiểm tra cache.
- Kiểm tra robots/noindex.
- Kiểm tra API.
- Kiểm tra tracking.
- Xác nhận rollback.

---

## 46. THEO DÕI SAU TRIỂN KHAI

Theo dõi các chỉ số phù hợp:

### SEO

- Clicks.
- Impressions.
- CTR.
- Average Position.
- Top 3/10/20.
- Indexability.
- Crawl Errors.
- Rich Results.

### Business

- Lượt xem trang sản phẩm.
- CTA Click.
- Lead.
- Form Submission.
- Booking.
- Conversion Rate.
- Revenue nếu có dữ liệu.

### Technical

- HTTP Errors.
- JavaScript Errors.
- API Errors.
- Core Web Vitals.
- Server Response.

### CMS

- Khả năng cập nhật nội dung.
- Khả năng cập nhật giá.
- Lỗi lưu dữ liệu.
- Lỗi đồng bộ.
- Xung đột chính sách.

So sánh Before/After.

Không kết luận thay đổi giao diện là nguyên nhân duy nhất làm traffic tăng hoặc giảm nếu chưa có đủ dữ liệu.

---

## 47. TÀI LIỆU BÀN GIAO

Claude phải bàn giao:

- Source code.
- Danh sách file đã thay đổi.
- Kiến trúc hệ thống.
- Danh sách module CMS.
- Danh sách trường dữ liệu.
- Mapping CMS Field → Frontend Component.
- Sơ đồ logic tính giá.
- Quy tắc ưu tiên giá.
- Quy tắc cộng dồn khuyến mãi.
- Danh sách API liên quan.
- Danh sách plugin liên quan.
- Danh sách quyền quản trị.
- Hướng dẫn sử dụng CMS bằng tiếng Việt.
- Hướng dẫn cập nhật giá.
- Hướng dẫn tạo phụ thu lễ Tết.
- Hướng dẫn tạo ưu đãi nhóm khách.
- Hướng dẫn tạo mã giảm giá.
- Hướng dẫn quản trị banner, form và popup.
- Hướng dẫn backup.
- Hướng dẫn rollback.
- Báo cáo kiểm thử.
- Danh sách vấn đề còn tồn tại.

Tài liệu phải được lưu cùng dự án tại vị trí dễ tìm.

Không phụ thuộc vào lịch sử hội thoại Claude để hiểu cách hệ thống hoạt động.

---

## 48. KIỂM THỬ BÀN GIAO BẰNG TÀI KHOẢN MARKETING

Trước khi nghiệm thu, người quản trị Rooty Trip phải có thể tự thực hiện:

1. Thay banner trang chủ.
2. Thay ảnh tour.
3. Chỉnh nội dung tour.
4. Chỉnh lịch trình.
5. Cập nhật chính sách.
6. Cập nhật giá cơ bản.
7. Nhập giá cho một tháng.
8. Nhập giá cho một ngày.
9. Tăng giá 20% trong khoảng ngày lễ Tết.
10. Tạo ưu đãi cho nhóm từ 5 khách.
11. Tạo nhiều bậc ưu đãi.
12. Tạo mã giảm giá.
13. Hẹn lịch khuyến mãi.
14. Bật/tắt popup.
15. Thay đổi CTA.
16. Chỉnh form liên hệ.
17. Chọn tour nổi bật.
18. Chọn combo nổi bật.
19. Cập nhật FAQ.
20. Chỉnh Footer.
21. Cập nhật nội dung đa ngôn ngữ.
22. Xem trước giá và nội dung.
23. Kiểm tra lịch sử thay đổi.
24. Khôi phục dữ liệu phù hợp.

Thực hiện kiểm thử trên staging hoặc dữ liệu thử nghiệm an toàn.

Không cần Claude.

Không cần Developer.

Không cần sửa source code.

Không cần deploy lại website.

Nếu bất kỳ chức năng quản trị thường xuyên nào chưa thực hiện được, dự án chưa đủ điều kiện nghiệm thu.

---

## 49. SHARED KNOWLEDGE & PROJECT MEMORY

Duy trì bộ tài liệu dùng chung trong codebase để các phiên Claude hoặc Developer khác có thể tiếp tục dự án.

Cấu trúc đề xuất:

- CLAUDE.md — Quy tắc bắt buộc.
- docs/PROJECT_CONTEXT.md — Thông tin dự án.
- docs/DESIGN_SYSTEM.md — Quy chuẩn thiết kế.
- docs/SEO_PROTECTION.md — Thành phần SEO được bảo vệ.
- docs/CMS_GUIDE.md — Hướng dẫn quản trị.
- docs/PRICING_RULES.md — Chính sách và công thức tính giá.
- docs/DATA_MAPPING.md — Mapping dữ liệu.
- docs/QA_CHECKLIST.md — Checklist kiểm thử.
- docs/CHANGELOG.md — Lịch sử thay đổi.
- docs/DEPLOYMENT.md — Quy trình triển khai.
- docs/ROLLBACK.md — Quy trình hoàn tác.
- docs/PROJECT_STATUS.md — Tiến độ và vấn đề còn tồn tại.

Kiểm tra cấu trúc tài liệu hiện có trước khi tạo thêm.

Không ghi đè các quy tắc đã được phê duyệt.

Khi bắt đầu phiên làm việc mới, đọc các tài liệu liên quan trước khi code.

Khi kết thúc task, cập nhật tài liệu và tiến độ phù hợp.

Không lưu API Key, mật khẩu hoặc thông tin bí mật trong các tài liệu này.

---

## 50. NGUYÊN TẮC RA QUYẾT ĐỊNH

Phân loại thông tin:

- FACT: Đã xác minh.
- DIAGNOSIS: Phân tích nguyên nhân.
- HYPOTHESIS: Giả thuyết.
- RECOMMENDATION: Đề xuất.
- NEED VERIFICATION: Cần xác minh.
- NEED APPROVAL: Cần phê duyệt.

Không tự suy đoán:

- Giá.
- Chính sách bán hàng.
- Chính sách trẻ em.
- Lịch trình.
- Dịch vụ.
- Ngày lễ.
- Khuyến mãi.
- Dữ liệu SEO.
- Dữ liệu khách hàng.
- Kết quả kiểm thử.

Nếu thiếu thông tin nghiệp vụ quan trọng, dừng phần liên quan và yêu cầu xác nhận.

Có thể tiếp tục các công việc độc lập không bị ảnh hưởng.

Không tự ý mở rộng phạm vi.

Không tự ý triển khai production.

---

## 51. FINAL MASTER RULES

UI CAN CHANGE.

SEO STRUCTURE MUST REMAIN.

EXISTING DATA MUST REMAIN.

BUSINESS LOGIC MUST BE PROTECTED.

CONTENT MUST BE DYNAMIC.

CMS MUST BE EASY TO USE.

PRICING MUST BE CONFIGURABLE.

NO HARDCODED BUSINESS DATA.

NO DEVELOPER DEPENDENCY FOR ROUTINE CONTENT UPDATES.

NO PRODUCTION DEPLOYMENT WITHOUT HUMAN APPROVAL.

EVERY CHANGE MUST BE TESTABLE, TRACEABLE AND REVERSIBLE.

Mục tiêu cuối cùng:

Rooty Trip sở hữu một website có giao diện mới, bảo toàn nền tảng SEO, vận hành ổn định, quản trị giá linh hoạt và đội Marketing có thể tự cập nhật nội dung, sản phẩm, giá và chính sách bán hàng mà không cần phụ thuộc Claude sau khi bàn giao.