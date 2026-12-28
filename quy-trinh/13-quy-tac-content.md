# SOP 13 · Bộ quy tắc content SEO & GEO Rooty Trip

**Nguồn:** chị Hân gửi 18/12/2026. **Phạm vi:** rootytrip.com và rootytrip.vn. Bài trên web Routine cũng làm theo, trừ các chỗ ghi «Rooty Trip» thì hiểu là thương hiệu của web đó (Routine không nhắc Rooty Trip, xem `CLAUDE.md` · Luật học được 14/12/2026).

App SEO tự chấm được các mục có dấu **[máy]** (mục ④ Chấm GEO, `app/geocheck.py`). Các mục còn lại do người kiểm ở cổng QC (`gates/`).

## 1. Sáu tiêu chuẩn đánh giá nội dung

| Tiêu chuẩn | Yêu cầu |
|---|---|
| SEO | Đúng từ khóa, Search Intent, cấu trúc heading và liên kết nội bộ |
| GEO | Trả lời trực tiếp, dữ liệu rõ ràng, dễ trích dẫn và kiểm chứng |
| E-E-A-T | Trải nghiệm thực tế, chuyên môn, tác giả và nguồn đáng tin cậy |
| Information Gain | Có thông tin hữu ích, khác biệt so với đối thủ |
| Conversion | Điều hướng khách đến đúng sản phẩm, đúng nhu cầu |
| Văn phong | Tự nhiên, dễ đọc, không mang văn phong AI |

## 2. Quy trình thực hiện mỗi bài viết

1. Đọc toàn bộ bài hiện tại.
2. Kiểm tra dữ liệu GSC và thứ hạng từ khóa.
3. Kiểm tra các bài cùng chủ đề trên website để tránh cạnh tranh từ khóa.
4. Nghiên cứu Search Intent, đối thủ và nguồn tham khảo.
5. Xác nhận thông tin thực tế với đội ngũ Rooty Trip.
6. Viết hoặc chỉnh sửa nội dung.
7. Kiểm tra chất lượng sau khi xuất bản (mục 13).
8. Đo lại hiệu quả sau 28 ngày (app tự ghi «sau» ở bảng Sửa lỗi / Nhật ký thay đổi khi đủ 4 tuần).

## 3. Quy tắc bảo toàn SEO

- Không tự ý thay đổi URL, slug, canonical hoặc ngày xuất bản gốc.
- Giữ nguyên tác giả thực tế của bài viết.
- Không thay đổi hàng loạt nội dung đang có thứ hạng tốt nếu chưa phân tích dữ liệu.
- Bảo toàn các anchor mục lục cũ có giá trị SEO.
- Không tự ý xóa bài, noindex hoặc redirect 301.
- Không làm mất bản dịch và liên kết hreflang khi xử lý bài viết đa ngôn ngữ.
- Theo dõi riêng hiệu quả của rootytrip.com và rootytrip.vn.

## 4. Quy chuẩn nội dung SEO On-page

- Mỗi bài có một từ khóa chính phù hợp với Search Intent.
- Chỉ sử dụng một H1. H1 ngắn gọn, chứa từ khóa chính.
- Meta Title ưu tiên khoảng 45–60 ký tự, có lý do để người dùng nhấp chuột.
- Meta Description ưu tiên khoảng 120–155 ký tự, mô tả đúng nội dung.
- Sapo vàng gồm một câu ngắn, cung cấp giá trị hoặc điểm khác biệt.
- Đoạn mở đầu trả lời trực tiếp nhu cầu tìm kiếm. **[máy]**
- H2 và H3 phân cấp logic, không trùng nội dung.
- Không nhồi từ khóa hoặc lặp lại tên địa điểm không cần thiết.
- Không tự động thêm năm vào tiêu đề để tạo cảm giác nội dung mới. **[máy — quét blog «Đổi năm giả»]**

## 5. Quy chuẩn GEO

- Trả lời câu hỏi chính ngay đầu bài hoặc đầu từng section. **[máy]**
- Sử dụng bảng thông tin khi có dữ liệu cần so sánh, tổng hợp. **[máy]**
- Trình bày rõ giá vé, địa chỉ, thời gian, điều kiện và đối tượng áp dụng.
- Phân biệt dữ kiện đã xác minh, thông tin tham khảo và truyền thuyết dân gian.
- Ưu tiên nguồn chính quyền, cơ quan du lịch, đơn vị vận hành và báo chí uy tín.
- Có nguồn tham khảo cụ thể ở cuối bài. **[máy — có mục «Nguồn tham khảo»]**
- Không tạo số liệu, trích dẫn hoặc nguồn giả.
- Không cam kết bài viết sẽ được AI Overview hoặc các công cụ AI lựa chọn.
- **H3 = câu hỏi nối tiếp (query fan-out)** (bổ sung 28/12/2026): dưới mỗi H2, thêm H3 là những câu khách và AI hay hỏi tiếp theo câu chính — lấy từ «Mọi người cũng hỏi», gợi ý tìm kiếm, GSC, câu khách hỏi sale. VD dưới «Vé cáp treo Hòn Thơm bao nhiêu tiền?» có «Trẻ em cao bao nhiêu thì phải mua vé?», «Mua vé cáp treo ở đâu?». Mỗi H3 trả lời ngay 40–60 từ, có số liệu, rồi mới giải thích. Số H3 theo câu hỏi thật, **không ép khung cố định** (kiểu «mọi bài đúng 5 H2 × 2 H3») — nhiều bài cùng một khung là dấu vết nội dung làm theo mẫu.
- **Khung 3 lớp cho phần hướng dẫn** (bổ sung 28/12/2026) — áp cho mục «cách đi», «cách đặt vé», «kinh nghiệm đi tour», «chuẩn bị gì»: (1) **Chuẩn bị** — giấy tờ, đồ mang theo, đặt trước gì, giờ nên có mặt; (2) **Các bước** — danh sách có số (`<ol>`), mỗi bước một hành động cụ thể, có mốc thời gian hoặc điều kiện; (3) **Lưu ý và xử lý khi gặp vấn đề** — trễ giờ, thời tiết, hết vé, trẻ em, hoàn huỷ. Chỉ ghi bước đã kiểm thực tế hoặc có nguồn.

**Không lấy theo** (đã cân nhắc 28/12/2026, trái luật đã chốt): đăng dồn hàng trăm bài một lúc (mỗi đợt ≤ 20 URL, nhịp ~2 URL/ngày — SOP 05) · tự chèn bộ schema BlogPosting/Person/LocalBusiness/FAQPage vào đầu bài (mỗi bài chỉ một bộ schema Rank Math, không FAQPage — `CLAUDE.md` luật 21/11 và 25/11) · nhúng thẻ `<style>` CSS vào thân bài (mục 11).

## 6. Quy chuẩn E-E-A-T và trải nghiệm Rooty Trip

- Khai thác kinh nghiệm thực địa của hướng dẫn viên và đội ngũ điều hành.
- Bổ sung kinh nghiệm tổ chức tour, tình trạng đường đi, thời tiết, dịch vụ và lưu ý thực tế.
- Chỉ ghi những trải nghiệm đã được xác nhận. Thiếu thông tin thì hỏi lại đội ngũ Rooty Trip trước khi viết.
- Không dựng câu chuyện khách hàng, review, lời kể hướng dẫn viên hoặc số lượng khách.
- Không nhận ảnh sưu tầm là ảnh do Rooty Trip chụp.
- Không sử dụng số năm kinh nghiệm chưa được xác thực.
- Kiểm tra giá, giờ hoạt động và tình trạng điểm đến trước khi xuất bản.

## 7. Quy chuẩn Information Gain

Mỗi bài cần bổ sung thông tin thực sự giúp người đọc ra quyết định, chẳng hạn: thời điểm tham quan phù hợp · những hạn chế khi đến điểm du lịch · tình trạng đường đi thực tế · cách kết hợp điểm tham quan với lịch trình · trải nghiệm của khách đi tour và khách tự túc · chi phí phát sinh hoặc lưu ý khi sử dụng dịch vụ.

Không kéo dài bài bằng cách diễn giải lại cùng một thông tin dưới nhiều tiêu đề.

## 8. Quy chuẩn liên kết nội bộ và Conversion

- Kiểm tra URL đích trước khi chèn. Chỉ sử dụng URL sạch.
- Không chèn tham số `utm_source=chatgpt.com`. **[máy]**
- Không chèn liên kết tự thân trong nội dung. **[máy — quét blog «Link tự thân»]**
- Bản nháp: 3–8 link nội bộ, anchor mô tả rõ, link sống không qua redirect, URL sạch, có ≥ 1 link tới tour / vé / combo. **[máy — mục ④ chấm bản nháp, tick sẵn Cổng 2 #19]**
- Không gắn liên kết không liên quan để tăng số lượng internal link.
- Anchor text tự nhiên, mô tả đúng nội dung trang đích.
- Ưu tiên liên kết đến đúng tour, combo, vé tham quan hoặc bài cẩm nang liên quan; kiểm tra sản phẩm thực sự có điểm tham quan/dịch vụ được giới thiệu.
- Không tạo CTA quá dày hoặc làm gián đoạn trải nghiệm đọc. **[máy — quét blog «Thương mại»]**

## 9. Quy chuẩn viết tự nhiên, tránh văn phong AI

- Viết ngắn gọn, trực diện, có góc nhìn thực tế.
- Không dùng cụm sáo rỗng: không thể phủ nhận, đóng vai trò then chốt, thiên đường tuyệt đẹp, vẻ đẹp mê hoặc, trải nghiệm khó quên, sự kết hợp hoàn hảo. **[máy]**
- Không lạm dụng cấu trúc «không chỉ... mà còn...». **[máy — > 2 lần]**
- Không lạm dụng dấu chấm than, dấu nháy kép hoặc dấu gạch ngang dài.
- Không dùng lời chào của chatbot trong bài viết. **[máy]**
- Không kết bài bằng lời chúc hoặc lời mời phản hồi sáo rỗng; không viết đoạn kết chỉ để lặp lại nội dung đã trình bày.
- Dùng đúng ngôn ngữ của từng phiên bản bài viết, không trộn ngôn ngữ không cần thiết.

## 10. Quy chuẩn hình ảnh

- Ưu tiên ảnh thực tế của Rooty Trip. Sử dụng WebP và tối ưu dung lượng.
- ALT mô tả chính xác nội dung từng hình ảnh; không dùng cùng một ALT cho toàn bộ ảnh; không nhồi từ khóa trong ALT.
- Chú thích ảnh phải phù hợp với nội dung thực tế. Ảnh sưu tầm cần ghi nguồn chính xác.

## 11. Quy chuẩn HTML (xuất nội dung để đăng WordPress)

- HTML chuẩn, UTF-8.
- Không để sót cú pháp Markdown. **[máy]**
- Không tạo thẻ rỗng, dòng trống hoặc thẻ xuống dòng liên tiếp.
- Không chèn chú thích HTML không cần thiết; không tự ý thêm CSS/JavaScript làm ảnh hưởng giao diện.
- Kiểm tra cấu trúc bảng và khả năng hiển thị trên điện thoại.
- Nội dung xuất bản không chứa ghi chú biên tập nội bộ. **[máy — «[CẦN KIỂM CHỨNG]», «TODO», «ghi chú:», lời nhắn cho người biên tập]**

## 12. Quy tắc xử lý Keyword Cannibalization

Khi phát hiện nhiều URL cùng chủ đề:

1. Kiểm tra GSC trong 3 tháng và mở rộng thời gian nếu cần.
2. So sánh lượt nhấp, hiển thị, CTR và vị trí.
3. Kiểm tra toàn bộ nhóm truy vấn của từng URL.
4. Xác định URL chủ lực dựa trên dữ liệu, không chỉ dựa vào tuổi đời bài viết.
5. Nếu Search Intent khác nhau, phân tách nội dung và từ khóa.
6. Nếu Search Intent trùng nhau, xem xét gộp bài.
7. Chuyển nội dung hữu ích vào URL chủ lực.
8. Kiểm tra backlink, internal link, canonical, sitemap và hreflang.
9. Trình quản lý duyệt danh sách URL nguồn và URL đích.
10. Chỉ thực hiện redirect 301 sau khi được duyệt.

## 13. Checklist kiểm tra sau xuất bản

- [ ] Nội dung mới đã hiển thị trên website công khai.
- [ ] URL giữ nguyên. Canonical chính xác. Không bị noindex ngoài ý muốn.
- [ ] H1, Meta Title và Meta Description chính xác. Heading không trùng lặp.
- [ ] Mục lục hoạt động đúng; các anchor quan trọng được bảo toàn.
- [ ] Không có internal link lỗi hoặc liên kết tự thân.
- [ ] ALT hình ảnh đúng nội dung.
- [ ] Trải nghiệm thực tế đã được xác minh; nguồn tham khảo chính xác.
- [ ] Link chuyển đổi đúng sản phẩm.
- [ ] Không có lỗi Markdown, HTML hoặc ký tự tiếng Việt.
- [ ] Ghi nhận ngày triển khai (Nhật ký thay đổi, kèm Phép kiểm) để đánh giá lại sau 28 ngày.

## 14. Nguyên tắc đánh giá hiệu quả

Đánh giá riêng từng website dựa trên: lượt nhấp organic · lượt hiển thị · CTR · vị trí từ khóa · chuyển đổi organic · mức độ cạnh tranh từ khóa giữa các URL · khả năng xuất hiện và được trích dẫn trong kết quả tìm kiếm AI.

**Điểm chấm nội dung chỉ là công cụ đánh giá biên tập nội bộ, không phải điểm Google hoặc bằng chứng bài viết chắc chắn tăng hạng.**
