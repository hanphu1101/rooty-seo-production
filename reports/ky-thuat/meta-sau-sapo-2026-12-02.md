# GEO · Khối meta chen giữa H1 và câu trả lời · sửa 02/12/2026

**Trước khi sửa:**
- Thứ tự là `<h1>`, rồi `.exp-wrap` (chip chuyên mục + `.post-meta` tác giả · ngày đăng · cập nhật · lượt xem), rồi `.mona-content` mở bằng đoạn sapo.
- Lỗi này đã nằm trong luật học được từ 08/11/2026.

**Sửa ở `wp-content/themes/monatheme/single.php`** (Theme File Editor, lưu thành công):
1. Bọc khối `.exp-wrap` bằng `ob_start()` … `$rooty_meta = ob_get_clean();`. Khối này không còn in ra trước nội dung.
2. Thay `<?php the_content(); ?>` bằng đoạn sau:
   - Lấy nội dung bài vào `$rooty_ct`.
   - Nếu nội dung mở đầu bằng `<p`, cắt sau `</p>` đầu tiên (đoạn sapo).
   - In theo thứ tự: sapo, đóng `div.mona-content`, khối meta, mở lại `div.exp-detail-content.mona-content` cho phần còn lại.
   - Bài không mở đầu bằng `<p>` (Elementor, mở bằng ảnh) thì vẫn in meta trước nội dung như cũ, để không vỡ bố cục.
3. Bản gốc lưu ở localStorage của trình duyệt admin, khoá `rooty_single_bak_20261202`. Muốn quay lại thì bỏ 2 dòng `ob_start`/`ob_get_clean` và trả `the_content()` về như cũ.

**Lưu ý:** sửa thẳng file theme thì bản cập nhật theme (nếu Mona phát hành) sẽ ghi đè. Khi cập nhật theme phải làm lại bước này.

**Nghiệm thu:**
- Đã xoá cache WP Rocket toàn trang.
- Kiểm trên trang thật 5 bài: /kinh-nghiem-di-tour-4-dao-phu-quoc/, /bai-sao-phu-quoc/, /dia-trung-hai-phu-quoc/, /en/vinpearl-safari/, /ru/grand-world-phu-quoc/. Tất cả đều đúng thứ tự H1 → sapo → khối meta, giao diện không vỡ.
- Ngoại lệ: 2 bài EN dựng bằng Elementor (/en/sunset-sanato/, /en/phu-quoc-daily-tours-review/) vẫn để meta trước nội dung.
- Đã ghi 5 dòng Nhật ký B11. Dòng Audit «Khối meta chen giữa H1 và câu trả lời» chuyển sang Đã sửa.
