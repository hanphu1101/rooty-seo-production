# Giá đầu trang 3 tour — kiểm 02/01/2027 (chị Hân nhờ theo tin anh trong nhóm)

Yêu cầu: tour 4 đảo + cáp treo 1.550.000 (giá gạch 1.650.000) và tour 3 đảo 800.000 (giá gạch 900.000), cả 6 ngôn ngữ; du thuyền hoàng hôn bản EN/KO/ZH/RU 2.300.000.

## Kết quả

Bản tiếng Việt của cả 3 sản phẩm đã được lưu lúc 12:04–12:11 ngày 02/01/2027, trước khi phiên này kiểm. Phiên «Sửa Exotica + giá tour» xác nhận đã làm (commit d576012):
- gói «Tour ghép» + giá Woo của 514 và 30393;
- xoá dòng «Giá theo ngày đi» từ 02/01/2027;
- du thuyền: đổi ô giá WCML `_custom_regular_price` VND của EN/KO/ZH/RU.

Phiên đó báo file cache EN/KO du thuyền cũ không xoá được. Sau khi phiên này xoá cache theo ngôn ngữ, máy chủ đã trả 2.300.000 cho EN và KO (đo `no-store`). Phiên này **không sửa giá**, chỉ kiểm và xoá cache WP Rocket bản EN, KO (nút «English», «Korean» trên thanh quản trị).

| Tour | Ngôn ngữ | Giá đầu trang | Giá gạch | Schema / og | Trạng thái |
|---|---|---|---|---|---|
| 4 đảo + cáp treo Hòn Thơm (30393) | VI EN KO ZH RU JA | 1.550.000đ | 1.650.000đ | 1550000 | PASS |
| 3 đảo (514) | VI EN KO ZH RU JA | 800.000đ | 900.000đ | 800000 | PASS |
| Du thuyền hoàng hôn (64244) | VI EN KO ZH RU JA | 2.300.000đ | — | 2300000 | PASS |

- Giá đầu trang và giá gạch đọc trên trang thật sau khi JS chạy (chạm trang cho WP Rocket tải JS). Schema / og đọc trong HTML, không dùng bộ nhớ trình duyệt.
- WooCommerce: 514 giá thường 900.000 / khuyến mãi 800.000; 30393 giá thường 1.650.000 / khuyến mãi 1.550.000; 64244 giá thường 2.300.000 (mọi bản dịch đồng bộ).
- Bản JA tour 3 đảo còn «đ 700,000» trong một đoạn HTML bị chú thích (`<!-- … ve-price … -->`), khách không thấy. Không sửa.
- Lần đo đầu thấy bản EN/KO du thuyền còn 1.900.000 trong thẻ meta / schema. Đó là bản lưu trong trình duyệt; đo lại với `cache: no-store` thì máy chủ trả 2.300.000.
- Giá khi tạo đơn: NOT TESTED (không tạo đơn thử).
- «2 chỗ còn lại» trong tin «web chỉ còn 5 chỗ»: chị Hân để sau.
