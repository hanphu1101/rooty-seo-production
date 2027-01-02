# Trang vé: ô «Ngày sử dụng vé» không gõ được ngày — sửa 02/01/2027

**Chị Hân báo:** lịch ở khung đặt vé (vé Symphony, gói Combo 2 Show) không chọn được ngày.

**Nguyên nhân (FACT, tái hiện trên trang thật):**
- Khách gõ tay ngày, vd gõ «0» rồi «5» cho ngày 05. Sau phím «0», trình duyệt báo ô đang rỗng (ngày chưa hợp lệ).
- Code trang vé (WPCode #87722, `assets/ticket.js`) khi đó ghi `input.value = ''`, nên xoá trắng cả ô. Phím «5» rơi vào ô trống, khách không gõ được ngày nào.
- Lần sửa 31/12/2026 mới xử lý trường hợp năm gõ dở, chưa xử lý ngày / tháng gõ dở.

**Sửa:** sự kiện `change` khi ô chưa thành ngày hợp lệ → `setDate(null, true, true)`: không ghi đè ô, giữ chữ khách đang gõ, hiện gợi ý «Chọn ngày từ … đến …». Một dòng trong `assets/ticket.js`, dựng lại `wp/wpcode-ve-tham-quan-thu.php`. Trên web chỉ chèn đúng dòng đó vào #87722; sau khi chèn, code trên web dài đúng bằng file dựng (204.194 ký tự). Snippet vẫn bật, đã xoá cache WP Rocket tất cả ngôn ngữ.

| Kiểm trên trang thật (vé Symphony · Combo 2 Show) | Kết quả |
|---|---|
| Gõ «07» ở phần ngày | 07/01/2027 · «Ngày sử dụng: Thứ 5, 07/01/2027» · PASS |
| Gõ «05» (thứ Ba, gói không bán) | ô giữ 05/01/2027, báo «Thứ 3 gói này không bán (chỉ bán T2, T4, T5, T6, T7, CN). Vui lòng chọn ngày khác.» · PASS |
| Gõ dở phần năm | ô giữ chữ, gợi ý «Chọn ngày từ 02/01/2027 đến 01/07/2027.» · PASS |
| Nút «Ngày mai» | 03/01/2027 · PASS |
| Bản EN / KO / ZH / RU / JA có code mới | PASS |
| Bấm biểu tượng 📅 mở lịch của trình duyệt | NOT TESTED (ảnh chụp không thấy cửa sổ lịch của trình duyệt); không có gì che biểu tượng |
| Điện thoại (iPhone / Android dùng bánh xe chọn ngày của máy) | NOT TESTED |
