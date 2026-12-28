# Cổng 3 · Kiểm chứng dữ kiện

Ghi vào `06-verified/<slug>/_gate.md` một bảng:

| # | Câu trong bài | Dữ kiện | Nguồn (URL + ngày xem) | Kết quả | Mức chắc chắn |
|---|---|---|---|---|---|

**Kết quả**: ĐÚNG · SAI (ghi bản đúng) · LỖI THỜI (ghi bản mới) · KHÔNG TÌM ĐƯỢC NGUỒN.
**Mức chắc chắn**: cao (trang chính thức) · vừa (báo lớn, OTA lớn) · thấp (blog, mạng xã hội).

## Điều kiện PASS
**Cách kiểm** (cuối mỗi dòng): [MÁY · mục] = máy chấm GEO đo, đạt là tính đạt · [AI] = AI đánh giá (chưa có thì người chấm) · [KẾT HỢP · mục] = máy/AI đưa bằng chứng, người duyệt mới tính đạt · [NGƯỜI] = chỉ người. Máy báo chưa đạt ở bản đang chấm thì không duyệt đạt được. N/A phải ghi lý do, không dùng N/A cho tiêu chí máy đo được.
1. (B) 100% dữ kiện dạng **giá, giờ mở cửa, lịch, khoảng cách, số liệu** đã có trong bảng. [KẾT HỢP]
2. (B) Không còn dòng SAI hoặc LỖI THỜI chưa sửa trong bản ở `06-verified/`. [KẾT HỢP]
3. (B) Không còn `[CẦN KIỂM CHỨNG]` trong bài — hoặc xoá câu đó, hoặc có nguồn. [MÁY · pending]
4. (B) Giá vé/giá dịch vụ lấy từ **trang chính thức** (Sun World, VinWonders, Grand World…) hoặc bảng giá Rooty, kèm ngày xem. [KẾT HỢP]
5. Dữ kiện mức "thấp" không quá 10% và không nằm ở câu trả lời đầu H2. [KẾT HỢP]
6. Không trích "nghiên cứu", "thống kê" mà không truy được về nguồn gốc. [AI]

Không cite từ trí nhớ model. Chưa mở được nguồn → KHÔNG TÌM ĐƯỢC NGUỒN.
