# Khung thanh toán tour trong ngày — đối chiếu mẫu netlify với bản thử #88097 (21/12/2026)

Chị Hân gửi 2 ảnh khung thanh toán mẫu: «cái nào có thì giữ nguyên, không thì bổ sung, xong bổ thêm dựa vào bảng giá trên wiki».

Nguồn giá: wiki KHU 01 · 02.1–02.8 (bảng giá bán từng tour, đọc lại 21/12/2026). Ngày cập nhật wiki: 02.1 / 02.2 / 02.3 / 02.6 / 02.7 = 25/10/2026; 02.8 = 24/10/2026; 02.4 = 08/11/2026; 02.5 = 10/11/2026. **Wiki chưa có giá mới từ 02/01/2027** — giá ghép mới đang chạy theo khung «Giá theo ngày đi». Kiss of the Sea không có trong wiki. Bản xuất wiki để ngoài repo (có cột giá Net).

## Đối chiếu từng mục

| # | Mục trên khung mẫu | Bản thử hiện tại | Wiki có dữ liệu? |
|---|---|---|---|
| 1 | Đơn giá / người lớn, giá gốc gạch, «Giảm 100k/khách» | CÓ | — |
| 2 | Đổi tiền tệ VND / USD / KRW / JPY / CNY / RUB | THIẾU | Không có tỷ giá trong wiki |
| 3 | 1. Ngày khởi hành | CÓ | — |
| 4 | 2. Chọn loại tour kèm mã «Tour ghép (G4) / Tour riêng (V4)» | CÓ nút gói, THIẾU mã | CÓ mã từng tour (G4·V4, G2·V2, GLAND5·VLAND5…) |
| 5 | Liên kết «Bảng giá tour riêng (V4) →» | THIẾU | CÓ bảng giá tour riêng theo số khách (2 → 24+ khách) |
| 6 | Dòng ưu đãi «✓ G4: Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé» | Đang hiện ghi chú gói của theme | CÓ khối «Ưu đãi khách lẻ» từng tour |
| 7 | 3. Số khách Người lớn / Trẻ em / Em bé + chiều cao | CÓ (thiếu chữ «(50%)» ở trẻ em) | CÓ «1m–dưới 1m4: 1/2 vé» |
| 8 | 4. Điểm đón: chọn nhóm khu vực (A miễn phí / B phụ thu / C tự túc), ô địa chỉ, ghi chú giờ đón | CÓ ô địa chỉ; THIẾU chọn khu vực + phụ thu | CÓ bảng phụ thu đón theo khu vực (tour ghép, theo nhóm); tự túc giảm 50.000đ/khách; tour riêng phụ thu theo loại xe |
| 9 | Hành lý chiếm ghế xe +100.000đ/ghế | THIẾU | CÓ (chỉ tour ghép) |
| 10 | 5. Không dùng bữa trưa −200.000đ/khách | THIẾU | CÓ, mức từng tour (3 đảo 200k, Symphony 240k bữa tối, Rạch Vẹm 225k, Nam đảo 140k…) |
| 11 | Khách cũ đặt lại −10% (ô SĐT + nút Kiểm tra) | THIẾU | CÓ quy tắc «giảm 10% sau mọi ưu đãi, điều kiện 01.1 mục 4» — cách kiểm cần chốt |
| 12 | Hướng dẫn viên (tour riêng): ngoại ngữ / không dùng HDV | THIẾU | CÓ: Anh 500k · Trung 1tr · Hàn 1,2tr / ngày; không dùng HDV −500k / đoàn |
| 13 | 6. Trải nghiệm mở rộng tại đảo (Seawalker) | THIẾU | Giá Seawalker ở wiki 04.3 (1.250.000 / 1.550.000 / 2.150.000) |
| 14 | 7. Ghi chú cho Rooty Trip | CÓ | — |
| 15 | 8. Tạm tính, nhãn «Tiết kiệm», «Đã gồm VAT 8%» | CÓ, THIẾU dòng VAT | CÓ «Đã gồm VAT 8%» |
| 16 | Thanh toán ngay / Tư vấn | CÓ | — |
| 17 | «Hủy miễn phí trước 22h00 ngày trước ngày đi» | THIẾU | CÓ (cáp treo Hòn Thơm: trước 16h30) |
| 18 | Ngày lễ +20% (không hiện trên khung, ảnh hưởng giá) | Chưa áp cho tour | CÓ «giá sau ưu đãi × 1,2» theo lịch lễ 00/01.1 |

## Cách làm đề xuất (NEED APPROVAL)

- Không gõ cứng: thêm khung CMS «Bảng giá đặt tour» trong trang sửa từng tour (mã tour, bảng giá tour riêng theo số khách, ưu đãi, phụ thu đón theo khu vực, tự túc, hành lý, giảm bữa ăn, HDV, giờ huỷ miễn phí, VAT). Em nạp sẵn số từ wiki; sau này đổi giá sửa trong CMS.
- Máy chủ tính lại mọi khoản (phụ thu đón, hành lý, giảm bữa ăn, khách cũ, HDV, Seawalker, ngày lễ) sau khi theme tạo đơn, giống cách đang sửa giá theo ngày đi; không tin số trình duyệt gửi. Đặt thử đơn rồi xoá.
- Làm trên tour 3 đảo trước, chị duyệt rồi áp cho các tour còn lại.

## Cần chị chốt

1. Tour riêng (VIP): cho đặt và thanh toán online theo bảng giá số khách của wiki, hay chỉ gửi yêu cầu chờ Rooty xác nhận?
2. Khách cũ −10%: kiểm thế nào?
3. Đổi tiền tệ: chỉ hiển thị giá quy đổi (vẫn thanh toán VND) — tỷ giá lấy ở đâu? hay bỏ?
4. Seawalker: bán kèm trong đơn tour, hay chỉ ghi chú / tư vấn?
5. Bảng giá tour riêng, phụ thu… trên wiki là bản 10–11/2026: dùng luôn, hay chờ wiki cập nhật giá 2027?

## Chị chốt (21/12/2026) và đã làm

Chị chốt: tour riêng **đặt + thanh toán online**; khách cũ **chỉ ghi nhận, CSKH xác nhận** (không trừ online); tiền tệ **hiện quy đổi, tỷ giá nhập CMS**; Seawalker **bán kèm trong đơn**.

Đã làm trên WPCode #88097 (bản thử `?giao_dien=moi`, noindex — khách chưa thấy):
- Khung CMS **«Rooty · Bảng giá đặt tour (theo wiki 02.x)»** trong trang sửa từng tour (4 tab: Chung · Tour riêng · Điểm đón · Dịch vụ) và trang **«Sản phẩm › Cài đặt tour trong ngày»** (tỷ giá, loại xe theo số khách, Seawalker). Nạp sẵn từ wiki bằng nút «Nạp bảng giá» (đã nạp 9 tour; Kiss of the Sea không có trong wiki → vẫn «Liên hệ»). Nguồn: `reports/tour-trong-ngay-moi/lay_bang_gia_wiki.py` → `bang-gia-wiki.json` (chỉ giá bán).
- Khung thanh toán đủ mục như mẫu: tiền tệ (ẩn tới khi nhập tỷ giá) · mã gói (G4 / V4…) · «Bảng giá tour riêng (V4) →» · dòng ưu đãi · người lớn / trẻ em / em bé · điểm đón Nhóm A miễn phí / B phụ thu / C tự túc (tour riêng: phụ thu theo loại xe, không dùng xe) · hành lý · không dùng bữa ăn · HDV ngoại ngữ / không dùng HDV · vé đi kèm tự chọn · khách cũ (SĐT) · Seawalker · ghi chú · tạm tính + «Tiết kiệm» + «Đã gồm VAT 8%» · dòng huỷ.
- Máy chủ tính lại theo CMS sau khi theme tạo đơn (không dùng số tiền trình duyệt gửi): tour riêng sửa dòng tour theo bậc số vé; phụ thu / giảm trừ / Seawalker thành **dòng phí riêng** trong đơn; ghi chú em bé, khách cũ, bậc giá vào đơn.

Kiểm (PASS, đơn thử đã vào Thùng rác):
- #88111 tour ghép 3 đảo 10/01/2027 · 2 NL + 1 em bé · đón Hàm Ninh · 1 ghế hành lý · không ăn trưa · 1 Seawalker · khách cũ → tour 1.600.000 + 200.000 + 100.000 − 400.000 + 1.250.000 = **2.750.000đ**, khớp trang.
- #88112 tour riêng V4 · 3 NL + 1 TE · đón Sân bay · HDV tiếng Anh → bậc 3 vé 2.600.000 / TE 1.300.000 = 9.100.000 + 100.000 (xe 7 chỗ) + 500.000 = **9.700.000đ**, khớp trang.
- #88113 tour ghép · đón Bánh Xèo → 800.000 + 100.000, snippet vẫn bật sau khi tạo đơn.
- 10 tour mở được, noindex; khách (không tham số) vẫn giao diện cũ.
- Sự cố đã sửa: dòng `setcookie` chạy ở shutdown gây «headers already sent» → WPCode tự tắt snippet (21/12 lúc 11:03); đã bỏ dòng này, bật lại, kiểm lại.

## Cần chị xác nhận (NEED VERIFICATION)

1. **Phí «3% service fee»** của theme chỉ tính trên tiền tour, không tính phụ thu / Seawalker (theme tính lại khoản này ở trang thanh toán). Giữ như vậy hay phải tính cả phụ thu?
2. **Bậc giá tour riêng khi có trẻ em** (nửa vé): đang làm tròn xuống (3 NL + 1 TE = 3,5 vé → bậc 3 khách). Đúng chưa?
3. **Loại xe theo số khách** (7 chỗ ≤ 6 khách, 16 chỗ ≤ 14, 29 chỗ ≤ 26, 34 chỗ ≤ 31, 45 chỗ): ngưỡng lấy theo mẫu netlify, wiki không ghi. Sửa được ở trang Cài đặt.
4. **Em bé tour 4 đảo (riêng)**: wiki ghi «miễn phí phần tour – thu đủ tiền vé cáp treo + buffet» nhưng không ghi giá vé em bé → chưa tính.
5. **Giá wiki là bản 10–11/2026**; giá tour riêng từ 02/01/2027 chưa có trên wiki. Giá ghép mới đang chạy theo «Giá theo ngày đi».
6. **Seawalker** dùng giá wiki 04.3 đã đọc đợt 12/2026 (1.250.000 / 1.550.000 / 2.150.000).
7. **Tỷ giá** chưa nhập → nút đổi tiền đang ẩn; chị / đội nhập ở «Sản phẩm › Cài đặt tour trong ngày».
8. **Ngày lễ +20%** chưa tự áp cho tour; hiện nhập qua «Giá theo ngày đi».

## Giá G4 / G2 mới + trải nghiệm mở rộng (21/12/2026, chị Hân gửi thông báo giá + wiki 04.3)

**Giá G4 / G2** — nguồn: thông báo công ty chị dán (wiki 02.1 / 02.2 vẫn bản 25/10/2026, chưa cập nhật). Giá niêm yết booking đặt từ 19/12/2026 + ngày đi từ 02/01/2027: G4 900.000 / 450.000, G2 1.650.000 / 1.045.000 (đã gồm phí bến cảng), ưu đãi B2C theo 01.1 mục 4.
- Giá bán trên web (đã có từ 19/12, «Giá theo ngày đi»): G4 800.000 / 400.000 · G2 1.550.000 / 995.000 — đúng niêm yết − B2C (100.000 NL, 50.000 TE). Đơn hàng tính đúng.
- LỖI đã sửa: trang tour khách đang thấy hiện **giá gạch 800.000 = giá bán 800.000** (G2: 1.550.000 = 1.550.000) cho ngày đi từ 02/01/2027, vì ô gạch lấy cứng giá gốc cũ của gói. Nay giá gạch = giá bán đang hiện + ưu đãi B2C (ô CMS mới «Ưu đãi B2C / khách»): 2027 → gạch 900.000 / bán 800.000, G2 gạch 1.650.000 / bán 1.550.000; 2026 giữ gạch 800.000 / bán 700.000 (G2 1.550.000 / 1.450.000). Bản thử cũng vậy, kèm nhãn «Giảm 100k/khách». Chỉ áp cho 3 tour khớp số: G4, G2, G2CHONTHOM (Cáp treo). Tour Land «theo web» không luôn khớp (vd VinWonders) → giữ giá gạch của theme.
- Nút đổi tiền của khung mới dùng chung tỷ giá trang «Cài đặt tiền tệ» của theme (USD / KRW / CNY / RUB) — bỏ ô tỷ giá trùng.
- Chưa làm: dòng «giá đã gồm phí bến cảng» dưới giá (cần sửa ô ghi chú «Giá theo ngày đi» của 2 tour, phải lưu sản phẩm).

**Trải nghiệm mở rộng (wiki 04.3 «Lặn biển & thể thao biển trong tour đảo», 7 NCC, cập nhật 15/11/2026):**
- Giá Seawalker đang bán (1.250.000 / 1.550.000 / 2.150.000, người lớn và trẻ em cùng giá) **khớp giá niêm yết NCC Namaste** («Đi bộ dưới đáy biển Seawalker»: Trải nghiệm / Tiêu chuẩn / VIP).
- LỖI đã sửa: tên gói trên web ghi «10 phút / 15 phút + chụp hình / 20 phút» — thời lượng đó là mô tả gói «mũ» của NCC OCEAN, không phải của Namaste → đổi tên đúng wiki «Đi bộ dưới đáy biển Seawalker · gói Trải nghiệm / Tiêu chuẩn / VIP».
- Cần chị chốt: NCC nào cho từng tour? OCEAN «mũ VIP» 1.950.000 (có media, 20 phút) khác Namaste VIP 2.150.000. Wiki còn: lặn bình khí OCEAN 3–4 m 2.100.000 · 5–7 m 2.500.000; Eco Beach Hòn Thơm (Sun World) 1.400.000 – 1.950.000 (giá bán cho Sales chờ anh Hậu chốt); thể thao biển (dù bay, phao, mô tô nước, flycam) của OCEAN / Bãi Sao / Mây Trong theo lượt. Mẫu có nhóm «Thể thao biển» — chưa đưa lên vì chưa rõ NCC theo tour.

## Đợt 21/12/2026 chiều — giá sau 02/01/2027, bảng giá tour riêng, OCEAN, điểm đón trên bản đồ

| Việc | Trạng thái | Ghi chú |
|---|---|---|
| G4 / G2 từ 02/01/2027 bán giá niêm yết 900.000 / 450.000 và 1.650.000 / 1.045.000 | PASS (đã lên web) | «Giá theo ngày đi» 514, 30393. Ô CMS mới «Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi» = 01/01/2027: sau mốc không gạch giá, không giảm nhóm (#88097 + #87044). Kiểm 6 NL: 05/01/2027 → 5.400.000, 28/12/2026 → 4.100.000 (gạch 4.800.000). |
| Ô gạch giao diện cũ tính theo tổng tiền | PASS | (giá + B2C) × NL + (giá TE + B2C/2) × TE + phụ thu; ẩn khi ngày đi sau mốc. |
| Khung «Bảng giá đặt tour» không hiện trong trang sửa tour | PASS (đã sửa) | Luật vị trí ACF sai (`product_cat`) → `post_taxonomy = product_cat:tour-trong-ngay`. |
| Bảng giá tour riêng như mẫu | PASS | Chip «Trọn gói · VAT», «Bảng giá tour riêng (mã V4)», mô tả, nút «Chọn đặt tour riêng →» (chọn gói V4), mỗi số khách 1 dòng: giá / khách, tổng đoàn, ưu đãi; khối lưu ý. |
| Trải nghiệm mở rộng = OCEAN wiki 04.3 | PASS | 5 dịch vụ lặn (theo khách, giá người lớn) + 8 thể thao biển (theo lượt), giá niêm yết, sửa trong «Cài đặt tour trong ngày». |
| Điểm đón trên bản đồ | PASS (bản thử) · NEED APPROVAL (vùng) | Gõ địa chỉ (gợi ý Photon/OSM) hoặc bấm / kéo ghim → tự nhận vùng → phụ thu theo bảng «Điểm đón» của tour; tour riêng có «Trả khách ở điểm khác» → lấy mức cao hơn; ngoài vùng / dòng «liên hệ» → «Vận hành sẽ xác nhận phụ thu qua Zalo» (không chặn đặt); «Không tìm thấy địa chỉ trên bản đồ» → chọn khu vực thủ công / tự túc. Máy chủ tự xác định lại vùng từ toạ độ (đơn thử 88115: đón Fusion + trả Vinpearl → +300.000, đã vào thùng rác). Toạ độ + link Google Maps ghi vào đơn. |

**Cần Vận hành duyệt (NEED APPROVAL):** 10 vùng đón là NHÁP em vẽ theo mốc wiki (toạ độ tra OSM 21/12/2026), sửa ngay trên bản đồ ở «Sản phẩm › Cài đặt tour trong ngày» (bấm «Vẽ» hoặc kéo đỉnh, rồi Update). Chưa có vùng cho Long Beach / Bãi Trường phía Nam sân bay, An Thới, đoạn giữa Mango Bay và Movenpick → khách ở đó thấy «Vận hành xác nhận phụ thu».

**Lưu ý kỹ thuật:** mạng VNPT chặn tên miền openstreetmap.org (DNS «không tồn tại») → nền bản đồ dùng máy chủ cộng đồng OSM France (`tile.openstreetmap.fr`, không cần khoá, dùng nhẹ). CARTO đòi khoá API. Lượng khách lớn nên cân nhắc nguồn nền có hợp đồng (vd MapTiler / Stadia, cần khoá).

**Cập nhật 21/12/2026 (chị Hân):** bản đồ chỉ dùng trong quản trị để vẽ / sửa vùng; ngoài trang **không hiện bản đồ**. Khách gõ địa chỉ → chọn một dòng gợi ý (toạ độ OSM qua Photon) → tự nhận vùng → phụ thu; sửa chữ sau khi chọn thì phải chọn lại gợi ý. Không tìm thấy → «Không tìm thấy địa chỉ trong gợi ý» → chọn khu vực thủ công / tự túc. Đã kiểm lại 4 ca (Long Beach → Vận hành xác nhận; VIP Cửa Cạn +200.000; đón Cửa Cạn + trả Vinpearl +300.000), không lỗi console. Trang khách không còn tải Leaflet / nền bản đồ.

**Chị Hân chốt 21/12/2026:** tour ghép chỉ phụ thu 3 khu (Cửa Dương / Bến Tràm / Suối Đá Bàn 200.000, Bánh Xèo Đại Đức 100.000, Hàm Ninh (Cây Sao) 200.000 / nhóm), còn lại 0đ; bỏ nút «Không tìm thấy địa chỉ»; **tour riêng giữ phụ thu theo loại xe như wiki** (đón / trả 2 điểm lấy mức cao hơn).

**Giá theo ngày / tháng + phụ thu lễ tết (21/12/2026):** CMS từng tour, tab «Giá theo ngày / tháng»: dòng theo ngày (từ–đến) và theo tháng (tháng, năm), kiểu «Đặt giá mới» (tour ghép) hoặc «Cộng / trừ tiền mỗi khách» (ghép + riêng); ưu tiên ngày → tháng → «Giá theo ngày đi». CMS chung «Phụ thu lễ tết»: tên, từ–đến, %, áp cho → dòng «Phụ thu lễ tết +x%» tính trên tiền tour. Kiểm bằng dòng thử rồi đã xoá: tháng 3/2027 +100.000 → ghép 1.000.000, riêng 3.600.000/khách; lễ +20% → ghép +180.000, riêng +1.400.000. Áp cho giao diện mới + đơn từ giao diện mới; giao diện cũ vẫn theo «Giá theo ngày đi».

**Phụ thu lễ Tết chung trang vé (21/12/2026, chị Hân):** trang «Sản phẩm › Phụ thu lễ Tết (vé + tour)» (#87825 chỉ thêm chỗ nối) có mục «Tour trong ngày». Tour ghép → dòng «Giá theo ngày đi» đứng đầu (giao diện cũ + mới + máy chủ); tour riêng → dòng «Giá theo ngày» kiểu % / cộng tiền. Thử tour 514, 10/06/2027 +20%: ghép 900.000 → 1.080.000 (cả giao diện cũ), riêng 3.500.000 → 4.200.000/khách; gỡ đợt về giá thường. Sửa kèm: «Giá theo ngày đi» dòng trên được ưu tiên, ô trống giữ giá gói (giống #87722); thêm kiểu «Cộng / trừ %».

**Sửa / Xoá đợt + chia đoạn (21/12/2026):** trang phụ thu có nút Sửa / Xoá. Đợt Noel 24/12/2026–05/01/2027 (11 tour) đã lưu lại theo cách mới (chị duyệt): 3 đảo 840.000 đến 01/01, 1.080.000 từ 02–05/01, 900.000 từ 06/01; 4 đảo 1.740.000 / 1.980.000 / 1.650.000; giao diện cũ khớp.

**Gọn CMS giá (21/12/2026, chị Hân):** bỏ tab «Giá theo ngày / tháng» (trùng khung «Giá theo ngày đi») và mục «Phụ thu lễ tết %» ở Cài đặt (trùng trang «Phụ thu lễ Tết (vé + tour)»). Giá tour ghép theo ngày / tháng / mùa: chỉ nhập ở «Giá theo ngày đi». Giá tour riêng theo ngày: tab «Tour riêng (VIP)» → «Giá tour riêng theo ngày / mùa / lễ» (% hoặc tiền). Tab «Chung & ưu đãi» có hướng dẫn «Nhập giá ở đâu». Trang ngoài bỏ nút tỷ giá và nhãn «Giảm …k/khách». Bản trên web có 7 dòng chữ sửa trực tiếp (bỏ «→», «trưởng đoàn», tên mục trải nghiệm…) — đã gộp, không ghi đè, và chép về nguồn.

**CMS gọn trang sửa tour (21/12/2026, chị Hân: «làm thành 1 tab nhập giao diện mới như vé tham quan»):** khung «Rooty · Tour trong ngày (giao diện mới)» ngay dưới tiêu đề, 4 tab ① Gói & bảng giá (bảng gói theme + lịch giá theo ngày/tháng ghi vào «Giá theo ngày đi», chọn cả tháng / T7–CN / T2–T6, nhập giá hoặc %) · ② Tour riêng · ③ Điểm đón & dịch vụ · ④ Nội dung trang tour (khung theme dời vào). Chỉ dời chỗ hiển thị, cách lưu không đổi: lưu thử không đổi gì → dữ liệu y nguyên; lịch thử 10/06/2027 +20% → 1.080.000 rồi trả về giá thường. Hộp phụ ít dùng thu gọn sẵn.

**Tab ④ khớp Phần 1–4 (21/12/2026):** tab ④ chia «Phần 1 · Giới thiệu & điểm nhấn» (khung soạn bài + điểm nổi bật, giờ tour, thông tin nhanh) và «Phần 2 · 3 · 4» (các khối nội dung, mỗi khối / khối con có nhãn màu «hiện ở Phần …» theo đúng quy tắc tên khối mà trang ngoài dùng, đổi tên là nhãn đổi theo). Ô chỉ giao diện cũ dùng gom vào «Ô khác». Lưu thử: 413/413 ô giữ nguyên.

**Kiểm cấu trúc SEO giao diện mới (21/12/2026, tour 3 đảo, khách không đăng nhập):** 1 H1 (tên tour) → 4 H2 «Giới thiệu & điểm nhấn», «Lịch trình», «Bao gồm & không bao gồm», «Chính sách & lưu ý» (chữ «Phần N ·» chỉ trang trí bằng CSS) → H3 các khối. Đã bỏ H2 lặp tên tour; khối nội dung hạ từ H2 xuống H3. Schema Rank Math giữ nguyên (Organization, WebSite, BreadcrumbList, ItemPage, Product). Ảnh thiếu alt dùng tên tour. Bản thử đang noindex + không canonical (đúng cho bản thử); khi bật cho khách cần kiểm lại robots index + canonical. H2 «Nhập thông tin để hoàn tất đặt tour» là popup của theme (trang cũ cũng có). So với trang đang bán: H2 «Chi tiết tour», «Hình ảnh», «Có thể bạn sẽ thích» không còn trên trang mới (NEED APPROVAL khi bật).

**H2 dạng câu hỏi (21/12/2026):** 4 phần thành H2 có tên tour: «[Tên] có gì nổi bật?» · «Lịch trình [tên]» · «[Tên] bao gồm những gì?» · «Chính sách & lưu ý khi đi [tên]»; tên = phần đầu tên tour trước «–» hoặc ô «Tên ngắn» trong tab ④; 4 ô sửa riêng từng H2. Thanh mục lục giữ chữ ngắn (link, không phải tiêu đề).

**Tên ngắn + bỏ «Phần N ·» + chọn phần cho từng khối (21/12/2026):** 10 tour đã nhập «Tên ngắn» (tab ④) → H2 vd «Tour 3 đảo Phú Quốc có gì nổi bật?». Bỏ chữ «Phần 1 ·…» trước H2. Mỗi khối / khối con có ô «Hiện ở phần»: Tự động theo tên (mặc định) · Phần 2 · Phần 3 · Phần 4 · Ẩn khỏi trang mới (lưu vào ô ẩn rt_bt_phan). Thử: Video trải nghiệm → Ẩn → mất khỏi trang; trả về Tự động → hiện lại.

**H2 = tên khối (22/12/2026, chị Hân chọn):** H2 Phần 2–4 lấy tên khối đầu tiên của phần (khối đó không lặp H3); khối đầu là 2 thẻ cạnh nhau thì H2 tự ghép. Ô «H2 Phần 1» + «Tên ngắn» dời vào khung Phần 1 tab ④; bỏ 3 ô H2 Phần 2–4. Phát hiện nội dung cần sửa: tour 4 đảo (30393) khối «Du lịch vụ bao gồm» (sai chữ), tour Rạch Vẹm (12496) có khối tên «jk».

## 22/12/2026 · Sửa tên khối sai (dữ liệu sản phẩm, không đổi code)

- Tour 4 đảo (30393): khối «Du lịch vụ bao gồm» → «Dịch vụ bao gồm» (chị Hân: «Em sửa giúp»). Kiểm bằng khách không đăng nhập `?giao_dien=moi`: H2 Phần 3 = «Dịch vụ bao gồm». PASS.
- Tour Rạch Vẹm (12496): khối con «jk» (trong khối «Chi tiết tour») chứa danh sách **bao gồm** (xe, HDV, bảo hiểm, nước, VAT, chụp ảnh, kayak/thuyền thúng, tàu Rạch Vẹm – Hàm Rồng, ăn trưa + chú ý giá Lễ Tết). Tên «jk» nên khối đang rơi vào Phần 4. Đề xuất đổi tên thành «Dịch vụ bao gồm» → về Phần 3. NEED APPROVAL (chưa sửa).
- 22/12/2026 (sau): chị Hân duyệt «Đổi tên giúp chị» → khối con «jk» (12496) đổi thành «Dịch vụ bao gồm». Kiểm khách `?giao_dien=moi`: H2 = «Tour Rạch Vẹm Bắc đảo Phú Quốc có gì nổi bật?» / «Lịch trình chi tiết» / «Dịch vụ bao gồm» / «Lưu ý»; không còn chữ «jk». PASS.

## 22/12/2026 · Bỏ nút «Chọn đặt tour riêng →» và mã G4 / V4 trên trang (chị Hân)

- Bảng giá tour riêng: bỏ nút «Chọn đặt tour riêng →» (HTML + JS + CSS).
- Bỏ mã tour (G4, V4…) ở mọi chỗ khách thấy: nút gói «Tour ghép (G4)» → «Tour ghép», nút «Bảng giá tour riêng (V4) →», tiêu đề «(mã V4)», câu mô tả, «Lưu ý tour riêng (V4)», dòng ghi gói «✓ G4: …», dòng tóm tắt «Tour riêng V4 · mức tối thiểu».
- Ô «Mã tour ghép / Mã tour riêng» trong CMS vẫn giữ (ghi nhãn «nội bộ, không hiện trên trang»); ghi chú đơn hàng cho Vận hành vẫn có mã.
- #88097 hash 145492803 → 442153098, «Snippet updated», đang bật. Kiểm khách `?giao_dien=moi` ở 514, 12496, 30393: không còn nút, không còn mã G/V. PASS.
- 22/12/2026 (sau): ô giá khi chọn tour riêng: bỏ nhãn «Đơn giá / khách · tour riêng», giá ghi «3.500.000đ/khách» (chị Hân). Tour ghép giữ «Đơn giá / người lớn · 1.450.000đ». #88097 hash 442153098 → 137665533. Kiểm khách 30393: VIP → nhãn ẩn, «3.500.000đ/khách»; về ghép → nhãn hiện lại. PASS.

## 22/12/2026 · Bản thử LOCAL: gọn khối Bao gồm / Không bao gồm + khung thanh toán (chưa lên web — chị Hân: «dựng local thôi, hiện tại giữ nguyên»)

Xem: `preview tour-gon-local` (http://localhost:8030, thư mục `reports/tour-trong-ngay-moi/local-gon/`): trang thật tải về + `gon.css` + `gon.js` chồng lên. Trang web không đổi.
- Bao gồm: đếm đúng hạng mục chính (10, không cộng danh sách coupon → hết «19 hạng mục»), danh sách 2 cột; phần ưu đãi DRINK COUPON tách thành ô «ưu đãi» riêng, nơi dùng coupon dạng thẻ nhỏ.
- Không bao gồm: thẻ thấp gọn, hết khoảng trống; dòng «Chú ý giá Lễ Tết» (không phải hạng mục loại trừ) chuyển thành dải ghi chú vàng dưới 2 thẻ.
- Khung thanh toán: cao 1396px → ~800px. Bỏ số thứ tự bước, bỏ khung xám từng bước; Ngày + Loại tour chung một hàng; tuỳ chọn dịch vụ / khách cũ / lặn biển / ghi chú gộp vào mục «+ Thêm tuỳ chọn» đóng sẵn (hiện tóm tắt đã chọn); Tạm tính + nút «Thanh toán ngay» dính đáy khung.
- Mobile 375px: không tràn ngang. NOT TESTED: đặt tour thật trên bản local (form gửi về rootytrip.com, chặn bởi CORS/Turnstile ở localhost).
- Chị duyệt xong → chuyển vào snippet-template.php / tour.css / tour.js (#88097) rồi mới lên web.
- 22/12/2026 (sau): chị Hân xem bản local → «để lại cái cũ». Không chuyển gì lên #88097; trang giữ giao diện hiện tại (hash 137665533). Bản thử để lại trong `local-gon/` làm tham khảo.
- 22/12/2026 (sau): chị Hân «dưới chỗ điểm đón cho thêm cái thêm tùy chọn» → bước 5 (dịch vụ, HDV, khách cũ), 6 (lặn biển), 7 (ghi chú) gộp vào mục «+ Thêm tuỳ chọn» ngay dưới Điểm đón, đóng sẵn; dòng tóm tắt hiện «Đã chọn: …». Các phần khác giữ như cũ. #88097 hash 137665533 → 932297239. Kiểm khách 30393: mục có, đóng sẵn, nằm sau bước 4, tóm tắt «Đã chọn: khách cũ · có ghi chú» khi nhập thử; khung đặt 1396 → 997px. PASS.
- 22/12/2026 (sau): **Tạm tính hiện thông tin đã chọn** (chị Hân): Ngày đi · Loại tour · Số khách · Điểm đón (hoặc «Tự túc đến điểm tập trung») · Trả khách (nếu có) · Khách cũ (nếu nhập) · Ghi chú (nếu có, cắt 80 ký tự); chưa chọn ngày / chưa nhập điểm đón → chữ cam «Chưa chọn ngày» / «Chưa nhập điểm đón». Cùng khối hiện trong hộp «Xác nhận đặt tour». Giá các dòng không đổi.
- **Sửa lỗi sót** từ commit 882316e (bỏ G4/V4): tour.js vẫn gọi biến `ma` ở Tạm tính → «ma is not defined», Tạm tính không hiện dòng giá và tổng tiền trên trang mới từ ~08:50 đến lúc sửa. Bản này bỏ hẳn dòng đó.
- #88097 hash 932297239 → 218859535. Kiểm khách 30393 (15/01/2027, 1 NL + 1 TE, điểm đón, ghi chú): khối thông tin đúng, 2 dòng giá, tổng 2.695.000đ, không còn lỗi console. PASS.

## 22/12/2026 · Khối Bao gồm / Không bao gồm gọn lại cho mọi tour (chị Hân: «tối ưu phần này cho từng tour»)

Làm trong `rooty_tnd_the_doi()` (snippet-template.php) + CSS `.rtt-cards-bg` — áp chung, không sửa nội dung từng tour:
- 2 thẻ xếp chồng toàn chiều ngang (hết cảnh thẻ Không bao gồm trống một nửa).
- Thẻ Bao gồm: danh sách đầu = các hạng mục, xếp 2 cột (mobile 1 cột), nhãn đếm «N hạng mục» chỉ đếm danh sách đầu (30393: 19 → 10).
- Phần sau danh sách (ưu đãi DRINK COUPON, lưu ý, nơi dùng coupon…) → ô phụ viền gạch; danh sách ngắn (≤ 30 ký tự/dòng) hiện dạng thẻ nhỏ.
- Đoạn «Chú ý … Lễ, Tết» (ở thẻ nào cũng vậy) → dải ghi chú vàng dưới 2 thẻ, bỏ ký tự ❌.
- Nội dung viết tay «– Xe, cano<br>– HDV…» tự đổi thành danh sách (33685: «2 hạng mục» sai → 9).
- Khối con «Tour bao gồm» / «Tour không bao gồm» tách riêng trong «Chi tiết tour» (85570, 67120, 64244, 12496) cũng gộp thành 2 thẻ; tên khối «bao gồm» đầu giữ làm H2 Phần 3 → H2 không đổi.
- #88097 hash 137665533… → 743844266 (3 lần lên: 725368547, 614930066, 743844266). Kiểm khách 19 sản phẩm danh mục Tour trong ngày: 18 dùng thẻ mới, 73479 (chụp ảnh) không có Phần 3; không lỗi PHP; H2 Phần 3 giữ như trước. PASS.
- 22/12/2026 (sau): **khung thanh toán dời xuống ngang đầu phần Giới thiệu** (chị Hân) — tour.js đặt margin-top cho khung = khoảng từ hàng tab tới đầu #sec-overview (57px), chỉ khi trang 2 cột; điện thoại không đổi. **Live #88097 bị sửa tay 1 dòng** sau lần lên trước (hash 743844266 → 382601653): «Gõ địa chỉ rồi chọn một dòng gợi ý – phụ thu tự tính…» → «(chỉ một số khu ngoài trung tâm có phụ thu).» — đã chép vào snippet-template.php, giữ nguyên. Lên 941784446. Kiểm khách 30393: đầu khung 660 = đầu Giới thiệu 660; mobile margin 0, không tràn ngang. PASS.

## 22/12/2026 · BẬT giao diện mới cho khách — 2 tour đầu (chị Hân: «bật trc 2 tour 3 đảo vs tour đảo cáp treo»)

- Thêm ô CMS **«Bật giao diện mới cho khách»** (tab ①, field `rt_bt_bat`, từng tour). Bật → URL thường hiện giao diện mới, robots theo Rank Math (index); link `?giao_dien=moi` vẫn noindex. Tắt → khách thấy giao diện cũ như trước. Chỉ bản tiếng Việt. Đoạn sửa giá gạch của giao diện cũ bỏ qua trang đã bật.
- #88097 hash 941784446 → 891650050. Bật ở **514** (Tour 3 đảo) và **30393** (Tour 4 đảo + cáp treo Hòn Thơm), Update «Product updated»; xoá cache WP Rocket 2 URL bằng «Purge this URL».
- Kiểm khách (không đăng nhập, không cache): 2 URL hiện giao diện mới, robots «follow, index…», canonical = URL, title + H1 giữ nguyên, không lỗi PHP. Tour chưa bật (33685) vẫn giao diện cũ. PASS.
- NOT TESTED: đặt + thanh toán một đơn thật trên URL thường (cần chị cho phép đặt đơn thử rồi xoá). NEED APPROVAL: 10 vùng phụ thu điểm đón nháp vẫn chờ Vận hành duyệt.
- Ngôn ngữ khác (EN/RU/ZH/KO…): chưa bật — chữ giao diện mới đang viết cứng tiếng Việt; cần dịch giao diện + lấy nội dung bản dịch trước khi bật.

## 22/12/2026 · Giao diện mới cho các ngôn ngữ khác (EN · RU · ZH · KO · JA) — bật 2 tour (chị Hân: «các ngôn ngữ khác luôn»)

- **Chữ khung giao diện**: bảng dịch `reports/tour-trong-ngay-moi/i18n.json` (236 chuỗi × 5 ngôn ngữ, gồm chữ nhập ở CMS đang dùng: ưu đãi, huỷ, VAT, vé đi kèm, HDV, dịch vụ lặn biển, ghi chú giá Lễ Tết). PHP dịch chữ trong HTML trang (chữ giữa thẻ + placeholder/aria-label/title/label; khoá «~» là mẫu có số); JS dùng `T('…')` theo `window.RTT_T`. Trang tiếng Việt không đổi (bảng rỗng). Chuỗi gửi Vận hành trong ghi chú đơn giữ tiếng Việt.
- **Nội dung tour** lấy từ bản dịch của sản phẩm (tên khối, lịch trình, bao gồm, chính sách); tên gói + ghi chú gói theo bản dịch; **giá, giá theo ngày, ưu đãi, phụ thu theo bản tiếng Việt** (`rooty_tnd_goi`); gói ghép/riêng nhận theo vị trí gói tiếng Việt (`ghep`, `rooty_tnd_la_ghep($ten,$pid)`) để máy chủ tính lại giá đúng khi tên gói là «Групповой тур», «VIPツアー»…
- Nhận diện khối (bao gồm / không bao gồm / lịch trình / thực đơn / chính sách trẻ em) thêm từ khoá EN/RU/ZH/KO/JA; H2 tự ghép theo mẫu từng ngôn ngữ; tên ngắn / H2 nhập ở CMS (tiếng Việt) chỉ dùng cho trang tiếng Việt; breadcrumb trỏ trang danh mục cùng ngôn ngữ.
- Ô CMS mới **«Bật cả các ngôn ngữ khác»** (tab ①, `rt_bt_bat_ngoai`, cần bật kèm ô «Bật giao diện mới cho khách»). Đã bật ở 514 và 30393.
- Lỗi gặp khi xem thử: mẫu dịch có «/» làm hỏng biểu thức → chữ không phải Latin (tiếng Nhật…) bị xoá trắng ở link xem thử (chưa tới khách) → đổi dấu bao mẫu, mẫu lỗi thì bỏ qua. Đã sửa trước khi bật.
- #88097: 891650050 → 363810225 → 838954968 → 601938917. Xoá cache WP Rocket 10 URL bản dịch.
- Kiểm khách 12 URL (2 tour × VI/EN/RU/ZH/KO/JA): giao diện mới, robots index, canonical = URL, hreflang 7, không lỗi PHP. JA 4 đảo: gói «混載ツアー / VIPツアー», 15/01/2027 → 1.650.000đ; VIP 3.500.000đ/名, tối thiểu 2 = 7.000.000đ + combo vé 1.070.000đ — khớp bản tiếng Việt. Chữ tiếng Việt còn lại: tên địa danh điểm đón (giữ), chú thích ảnh lấy từ thư viện ảnh. PASS.
- NOT TESTED: đặt + thanh toán đơn thật ở trang bản dịch (cần chị cho phép đặt đơn thử rồi xoá). Chuỗi CMS mới nhập sau này cần thêm vào i18n.json, chưa có thì hiện tiếng Việt.
- 22/12/2026 (sau): **khung thanh toán bản dịch giống bản tiếng Việt** (chị Hân: thiếu dịch vụ biển và đưa đón). Nguyên nhân: WPML tách trang «Cài đặt tour trong ngày» theo ngôn ngữ → trang / đơn bản dịch đọc trang cài đặt trống (0 dịch vụ biển, 0 vùng đón, không có ô địa chỉ đón tính phụ thu). Sửa: `rooty_tnd_opt()` luôn đọc bản cài đặt tiếng Việt (cũng là chỗ máy chủ tính lại phụ thu / dịch vụ biển khi tạo đơn từ trang bản dịch). **Bỏ ô «Khách cũ đặt lại tour» ở các ngôn ngữ khác** (chỉ trang tiếng Việt); tour ghép không còn tuỳ chọn nào thì ẩn khung bước 5; tóm tắt «Thêm tuỳ chọn» / tiêu đề bước 5 bản dịch bỏ chữ «khách cũ»; tên HDV (Tiếng Anh/Trung/Hàn) dịch theo bảng.
- #88097 601938917 → 286413913. Xoá cache 12 URL. Kiểm khách 12 URL: mọi ngôn ngữ 13 dịch vụ biển, 10 vùng đón, có ô địa chỉ đón tính phụ thu; khách cũ chỉ còn ở 2 trang tiếng Việt. PASS. NOT TESTED: đơn thật từ trang bản dịch.
- 22/12/2026 (sau): **«Không dùng bữa trưa −200.000đ»** (chị Hân): nhập CMS tour 30393 (tab ②/③ ô «Bữa ăn được giảm khi không dùng» = «bữa trưa», giảm người lớn 200.000; trẻ em trống = như người lớn) — tour 514 đã có sẵn 200.000. Hiện ở mọi ngôn ngữ (bản dịch đọc CMS bản tiếng Việt). Kiểm EN 30393: tick «No lunch» → 1.650.000 → 1.450.000đ. PASS.
- **Bao gồm / không bao gồm bản dịch giống tiếng Việt**: bộ đọc thêm cách viết của bản dịch — đoạn gạch bằng ✅/✔ → danh sách; tiêu đề «Exclusions», «不包括» nhận là phần không bao gồm; bỏ khung bọc thừa (div/section dán từ nơi khác) trước khi tách. 12 URL (2 tour × 6 ngôn ngữ) đều 2 thẻ, đếm 10 (4 đảo) / 9 (3 đảo) hạng mục như bản tiếng Việt. #88097 → 726021720 → 239572689. PASS. Nội dung mỗi ngôn ngữ vẫn lấy từ bản dịch của tour: chị bổ sung ở bản tiếng Việt thì phải bổ sung bản dịch (EN/RU/ZH/KO/JA) mới hiện ở ngôn ngữ đó.
- 22/12/2026 (sau): **SỬA LỖI của AI** — đã nhập nhầm «Không dùng bữa trưa −200.000đ» cho 30393 (4 đảo + cáp treo). Đọc lại wiki 02 Daily Tour (lark-cli, chỉ đọc khối GIẢM TRỪ, không lấy giá Net): **02.2 G2/V2 không có giảm trừ bữa ăn** (chỉ: không dùng HDV VIP 500k/đoàn, ghép không đi xe 50k/khách, VIP không xe theo loại xe) → đã xoá ô bữa ăn ở 30393, xoá cache 6 URL; kiểm khách 6 ngôn ngữ: không còn ô bữa ăn. Đối chiếu các tour có cấu hình với wiki: 514 G4 200k ✓ · 64237 GLAND5 bữa tối set menu 240k ✓ · 12496 GLAND_RV 225k ✓ · 31893 GLAND_VIN 150k (TE 0) ✓ · 85570 GLAND_VIN_SAF 240k / TE 101.200 ✓ · 79728 GTAUGO 80k, VTAUGO 200k ✓ · 509 GLAND1 140k ✓ · 31814 G2CHONTHOM để trống (wiki: 220k chỉ khi khách mua vé cáp không buffet — điều kiện, không tự áp). **Dịch vụ lặn biển** chỉ bật ở 514 (3 đảo) và 30393 (4 đảo + cáp treo), các tour khác tắt — đúng yêu cầu chị Hân.

## 22/12/2026 · Một H1 + sửa lịch trình bản dịch (chị Hân: «lịch trình tiếng Anh tour đảo lỗi… H1 bên dưới bỏ đi, tất cả các tour»)

- **Một H1**: H1 = tên tour ở đầu trang (giữ hiển thị). Bỏ dòng in đậm mở đầu bài (vd «Discover the Best of South Phu Quoc in One Day», «Trải nghiệm trọn vẹn Nam Đảo…» — CSS cũ làm to như tiêu đề nên trông như H1 thứ hai); H1 nằm trong bài (nếu có) hạ thành H2. Áp mọi tour, mọi ngôn ngữ.
- **Lịch trình bản dịch**: (1) khối «Chi tiết tour» để trống tên (bản RU/KO/ZH tour 4 đảo) trước bị bỏ cả khối → mất lịch trình chi tiết; nay vẫn lấy khối con. (2) EN tour 3 đảo khối tên «Initerary» (gõ sai) không được nhận là lịch trình → thêm «initerar/itinery»; tên khối cha «Trip Information» không lặp thành H3. (3) Khối «行程政策 / Policy / Note / Правила / 정책 / 規定» → Phần 4 (trước bị xếp vào lịch trình vì có chữ «行程»). (4) «目的地详情 / 여행지 상세 정보 / …места назначения» → Phần 2 (Xem thêm) như «Chi tiết các điểm đến».
- #88097 587219447 → 358368494 → 802757546 → 672779479. So sánh 19 tour tiếng Việt trước/sau (H2/H3 + độ dài chữ): không đổi. Xoá cache 12 URL. Kiểm khách: 12 URL đều 1 H1; lịch trình 4 đảo 9 mốc, 3 đảo 6 mốc ở mọi ngôn ngữ. PASS.
- Còn trong dữ liệu bản tiếng Anh tour 3 đảo (25953): tên khối gõ sai «Initerary», «Luch menu» → hiện nguyên trên trang (H2 Phần 2, H3) — chờ chị cho sửa.
- 22/12/2026 (sau): **danh sách ngắn trong phần Chính sách & lưu ý hiện ngang** (chị Hân: «cho cái này ngang») — danh sách ≥ 3 dòng, mỗi dòng ≤ 28 ký tự và không có dấu «:» (vd «Đồ cần mang theo»: hộ chiếu, kem chống nắng, mũ…) → thẻ nhỏ xếp ngang; dòng dài / dạng «Dưới 1m: Miễn phí» giữ danh sách dọc. Mọi tour, mọi ngôn ngữ. #88097 672779479 → 406493706, xoá cache 12 URL. Kiểm EN 3 đảo: «What to bring» 16 mục thành thẻ ngang, «Child Policy», «Know before you go» giữ dọc. PASS.
- 22/12/2026 (sau): chị Hân «trình bày theo hình 1» (thẻ Bao gồm) → danh sách ngắn phần Chính sách đổi từ thẻ nhỏ ngang sang **2 cột có dấu ✓** như thẻ Bao gồm (`ul.rtt-ds2 rtt-ds2-cs`; điện thoại 1 cột). #88097 406493706 → 554832396, xoá cache 12 URL. Kiểm EN 3 đảo «What to bring»: 2 cột ✓. PASS.
- 22/12/2026 (sau): chị Hân «dài nhiều thông tin quá… làm ngang» → thẻ Chính sách / Lưu ý **trải ngang hết chiều rộng** (xếp chồng, không còn 2 thẻ hẹp cạnh nhau); danh sách ngắn 4 cột ✓, danh sách dài 2 cột (điện thoại: ngắn 2 cột, dài 1 cột). #88097 554832396 → 301509802, xoá cache 12 URL. PASS (EN 3 đảo).
- 22/12/2026 (sau): chị Hân «làm lại dọc như cũ» → trả phần Chính sách & lưu ý về như trước 3 lần đổi (fbc3981, 774597d, 372660b): 2 thẻ cạnh nhau, danh sách dọc. snippet-template.php + tour.css lấy lại từ 141c57a; #88097 301509802 → 672779479 (đúng bản đã chạy trước đó), xoá cache 12 URL. Kiểm EN 3 đảo: không còn danh sách ngang / nhiều cột, 2 thẻ cạnh nhau. PASS.

## 22/12/2026 · Trang danh mục «Tour Phú Quốc trong ngày» giao diện mới — BẢN XEM THỬ (chị Hân: «trang tour trong ngày em dựng chưa… dựng cho chị»)

Xem: https://rootytrip.com/tour-phu-quoc-trong-ngay/?giao_dien=moi (noindex). Link thường vẫn giao diện cũ, index (đã kiểm).
- Thiết kế: CSS lấy nguyên khối `rt-v2-css` của bản mẫu netlify (`reports/trang-moi-local/tour-phu-quoc-trong-ngay`) → `reports/tour-trong-ngay-moi/danh-muc.css`; khung HTML theo mẫu: banner (H1 + mô tả + số tour + ảnh tour + ô tìm 3 ô) → khối gợi ý 2 tab → thanh lọc (Tất cả / Nam Đảo / Bắc Đảo, tìm chữ, khung giờ) → lưới thẻ tour → khối cam kết → nội dung SEO cũ. Mã: `danh-muc.php` (dựng phía máy chủ, thẻ có sẵn trong HTML cho SEO), `danh-muc.js` (lọc, tab).
- Dữ liệu từ web, không nhập lại: H1 = ô «title_product_page» (giữ «Tour Phú Quốc trong ngày»); mô tả = mô tả SEO Rank Math của trang; tab gợi ý = nhóm «product_hot» của trang («TOUR "BỎ PHỐ VỀ BIỂN"», «KÈO ĐI CHƠI ĐIỂM NỔI BẬT»); lưới = sản phẩm danh mục «mona_page_tour_cat» có bảng giá đặt tour trong CMS (9 tour — khớp 9 tour trang cũ); giá = gói đầu có giá (chưa có → giá WooCommerce, vd Nam đảo 970.000đ, gạch 1.020.000đ); giá gạch theo ưu đãi B2C như trang tour; giờ đi–về lấy từ mốc đầu/cuối lịch trình (ô «Giờ tour» theme đang ghi «1/2 ngày» cho mọi tour); khu vực Nam/Bắc Đảo theo tên tour; nội dung SEO = ô «content_tour_page» giữ nguyên (8 H2), H1 trong nội dung (nếu có) hạ H2.
- Bỏ số liệu không nguồn của bản mẫu: «142 khách tuần qua», «Nổi bật #1», «12+ tuyến», «2025 đời xe», «Giá đã gồm VAT 8%» chung cho mọi tour. Khối cam kết chỉ giữ ý có nguồn (flycam theo dịch vụ bao gồm, đưa đón theo khu vực, giá ghi rõ, hủy trước 22h N-1 miễn phí — wiki 01.1). Bỏ hộp «đặt nhanh» của mẫu: nút dẫn tới trang tour (đặt + thanh toán ở đó).
- Ảnh tour vuông có chữ: khung ngang của mẫu, hiện trọn ảnh (object-fit: contain).
- #88097 672779479 → 802508889 → 848317896 → 364791638 → 380864356.
- NOT TESTED: điện thoại; bản dịch (EN/RU/ZH/KO/JA) của trang danh mục chưa làm. NEED APPROVAL: bật cho khách (thay giao diện trang thật — đổi bố cục, H1/H2 nội dung SEO giữ nguyên).
- Dữ liệu cần chị xem: tour Nam đảo (509) chưa nhập giá trong «Loại gói dịch vụ» → trang tour (khung đặt) hiện «Liên hệ»; ô «Giờ tour» của theme ghi «1/2 ngày» ở mọi tour.
- 22/12/2026 (sau): trang danh mục — **thanh lọc chỉ còn 3 nút khu vực** (bỏ ô tìm chữ + ô khung giờ ở thanh lọc; ô tìm ở banner giữ). **Sửa được trong quản trị**: «Sản phẩm → Cài đặt tour trong ngày» thêm 3 ô tên nút (Tất cả / 🏝️ Nam Đảo / ⭐ Bắc Đảo, số tour tự thêm); tab ① từng tour thêm ô «Khu vực (trang danh mục)»: Tự động theo tên tour / Nam Đảo / Bắc Đảo. #88097 380864356 → 71962616. Kiểm: 3 ô cài đặt + ô khu vực có trong quản trị; trang xem thử hiện «Tất cả (9) · 🏝️ Nam Đảo (6) · ⭐ Bắc Đảo (3)», không còn ô tìm / khung giờ ở thanh lọc. PASS.
- 22/12/2026 (sau): trang danh mục — **bỏ nền thanh lọc** (không nền trắng, không viền trên/dưới, không bóng, không dính khi cuộn); nút trắng viền mảnh, nút đang chọn nền xanh — như hình chị gửi. #88097 71962616 → 160897347. PASS (ảnh kiểm).

## 22/12/2026 · Trang danh mục — khối «Tour được chọn nhiều» theo mẫu chị Hân (bản xem thử)
- Thẻ gọn theo mẫu: ảnh trái, khu vực + giờ, tên tour, điểm nổi bật 1 dòng, giá gạch + % giảm, giá bán, nút viền «Đặt ngay →»; lưới 3 cột (tablet 2, điện thoại 1); tiêu đề trái, tab phải.
- Không cố định: tab + tour lấy từ ô «Sản phẩm nổi bật» (product_hot) của trang «Tour Phú Quốc trong ngày» — thêm / bớt tab, chọn bao nhiêu tour cũng được, tắt «active» để ẩn tab. Tiêu đề khối: ô mới «Trang danh mục · tiêu đề khối tour gợi ý» trong «Cài đặt tour trong ngày».
- #88097 hash 160897347 → 494640275; kiểm khách: 2 tab, mỗi tab 2 tour (đúng dữ liệu quản trị hiện có), đổi tab chạy. PASS (bản xem thử ?giao_dien=moi).
- 22/12 (sau): khối «Tour được chọn nhiều» bọc lại trong hộp nền kem (spotlight-box của mẫu: nền kem, viền, bo góc, bóng nhẹ) theo hình chị Hân gửi; thẻ gọn giữ nguyên. #88097 hash 494640275 → 480092598; kiểm khách: hộp nền rgb(255,247,237), 6 thẻ theo dữ liệu quản trị. PASS (bản xem thử).

## 22/12/2026 · Trang danh mục — khung quản trị kiểu trang vé (bản xem thử)
- Khung mới «Rooty · Trang danh mục tour trong ngày (giao diện mới)» trong trang sửa trang 41 «Tour Phú Quốc trong ngày», 4 tab:
  ① Banner & ô tìm (nhãn trên H1, chữ 3 ô số, 3 tab tìm, nhãn + lựa chọn ô khu vực / khung giờ, gợi ý ô tìm, nút tìm) ·
  ② Tour gợi ý & nút lọc (tiêu đề khối, nút trên thẻ gợi ý, 3 nút lọc; tab + tour vẫn ở ô «Sản phẩm nổi bật») ·
  ③ Lưới tour (dòng đếm, ghi chú, nhãn giá, nút thẻ, chữ khi lọc không ra tour) ·
  ④ Cam kết (nhãn, H2, mô tả, danh sách ô biểu tượng / tiêu đề / nội dung — thêm, bớt, kéo đổi thứ tự).
- Ô trống = chữ mặc định như cũ (chữ mờ trong ô), nên trang khách thấy không đổi. H1 + mô tả giữ ô cũ (title_product_page, Rank Math) — SEO lock.
- Ô «tiêu đề khối gợi ý» chuyển từ «Cài đặt tour trong ngày» về khung trang (bỏ ô option rt_tnd_sp_td). Nút lọc: ô trang → ô cũ ở «Cài đặt tour trong ngày» → mặc định.
- Trước khi đưa lên: bản live bị sửa tay 1 dòng (nút thẻ gợi ý «Đặt ngay →» → «Đặt ngay») — đã gộp vào nguồn (mặc định «Đặt ngay»).
- #88097 hash 480092598 (sửa tay → 848049146) → 251201354. Kiểm khách: chữ mặc định đủ, 9 thẻ, 4 ô cam kết, 1 H1; kiểm quản trị: khung hiện 4 tab, 31 ô. PASS (bản xem thử ?giao_dien=moi).
- 22/12 (sau): ô cam kết thêm «Ảnh biểu tượng» (tải ảnh từ thư viện, hiện 30×30 trong ô tròn xanh); emoji giữ làm lựa chọn phụ khi không có ảnh (ghi chú Windows + dấu chấm). #88097 hash 251201354 → 287428393; kiểm: quản trị có nút «Add Image» trong dòng cam kết; khách vẫn 4 ô mặc định, 9 tour. PASS (bản xem thử).

## 22/12/2026 · Trang tour (điện thoại) — khung đặt tour trượt từ dưới lên kiểu Klook — ĐÃ LÊN WEB
- Yêu cầu chị Hân: trên điện thoại bấm thanh dưới là thanh toán luôn, không phải kéo lên khung đặt; hoặc hiển thị như Klook.
- Điện thoại (≤ 980px): khung đặt tour không nằm giữa trang nữa mà là khung trượt từ dưới lên (cao 88% màn hình, đầu khung «Chọn ngày & số khách» + nút ×, bấm nền tối để đóng). Thanh dưới:
  khung đóng = «Giá từ … · Đặt tour ngay» (bấm mở khung); khung mở = «Tổng thanh toán …» (tự cập nhật theo lựa chọn) + nút «Thanh toán» → gửi đúng form đặt tour → cửa sổ xác nhận họ tên / SĐT / email như máy tính. Gói chỉ liên hệ → nút «Gọi 088.606.8886». Nút «Thanh toán ngay» trong khung ẩn trên điện thoại (đã nằm ở thanh dưới), giữ «Tư vấn».
- Không di chuyển form (chỉ CSS + nút), luồng gửi đơn / tính giá giữ nguyên; máy tính không đổi. Thêm 4 chữ dịch EN/RU/ZH/KO/JA.
- Kiểm 375×812 (tour 514 ?giao_dien=moi): mở khung OK; «Thanh toán» chưa chọn ngày → báo «Vui lòng chọn ngày khởi hành.»; chọn ngày 27/12 + điểm đón thử → mở cửa sổ xác nhận, tổng 700.000đ — KHÔNG gửi đơn. Sửa thêm: đóng khung trả lại chữ nút «Đặt tour ngay», nút × to rõ.
- #88097 hash 287428393 → 825851107 → 214358741.
- Ghi chú: avatar chat Pancake (z-index tối đa, của plugin ngoài) đè góc phải nút thanh dưới — giữa nút vẫn bấm được.
- Xoá cache WP Rocket 12 trang (514 + 30393 × VI/EN/KO/ZH/RU/JA): 200. Kiểm khách: 12/12 trang có bản mới; trang EN điện thoại: «Book now» → mở khung «Choose date & guests», thanh «Total · Pay now», đóng trả «Book now». PASS.

## 22/12/2026 (tiếp) · Điện thoại: danh mục 2 cột kiểu Klook + chỉnh khung đặt tour
- Trang danh mục (bản xem thử): điện thoại (< 640px) lưới tour 2 cột, thẻ gọn kiểu Klook — ảnh vuông trọn ảnh, khu vực + giờ trên ảnh, tên 2 dòng, giá gạch + % + giá bán; ẩn điểm nổi bật, nhãn giá, nút (bấm ảnh / tên vào trang tour). Máy tính 3 cột như cũ.
- Trang tour (chị Hân: «thanh toán trên web để bình thường, chỉ chỉnh di động»; «tư vấn ở trên, thanh toán ở dưới nhìn không tương thích»):
  - Khung trượt chỉ áp màn hình < 768px (trước: ≤ 980px). Máy tính / cửa sổ hẹp 768–980px: khung thanh toán như cũ.
  - Bỏ hàng «Tư vấn» lẻ cuối khung trên điện thoại; khung mở thì thanh dưới = «Tổng thanh toán …» + [Tư vấn] (viền) + [Thanh toán].
  - Biểu tượng nổi (chat xanh gsb, avatar Pancake, lên đầu trang) đẩy lên trên thanh đặt tour (bottom 84px, thanh liên hệ 150px) — không đè chữ giá / nút; khung đặt mở thì ẩn.
- #88097 hash 214358741 → 515310580 (2 cột) → 220608834. Kiểm: 375px — biểu tượng đáy 728 < thanh 750 (không đè), khung mở hiện «Tư vấn | Thanh toán», hàng nút trong khung ẩn; 900px — khung tĩnh, nút «Thanh toán ngay» hiện; 1280px — khung dính như cũ, thanh dưới ẩn; danh mục 375px — 2 cột, 9 thẻ. PASS.
- 22/12 (sau): thanh dưới điện thoại khi khung mở đổi thứ tự — [Thanh toán] trước, [Tư vấn] sau (chị Hân chọn). #88097 hash 220608834 → 916505296.
- 22/12 (sau): lưới tour trang danh mục mới xếp theo trang «Re-order» (plugin ReOrder Post Within Categories, danh mục Tour trong ngày) — đọc meta «_rpwc2» = mã danh mục theo meta_id; tour chưa xếp nằm sau theo thứ tự cũ. (Thử `suppress_filters => false` trước: plugin không áp cho truy vấn riêng → bỏ.) Kiểm: thứ tự trang mới = danh sách trang Re-order: 3 đảo → 4 đảo + cáp treo → Symphony → Rạch Vẹm → VinWonders → Safari → Cáp treo Hòn Thơm → Tàu gỗ → Nam đảo. #88097 hash 916505296 → 385131912 → 204205060. PASS (bản xem thử).
- Xoá cache 12 trang tour sau đổi thứ tự nút: 12/12 trả 200.
- 22/12 (sau): thẻ tour trang danh mục trên điện thoại hiện nút «Đặt ngay» bên phải giá bán (giá gạch + % nằm hàng trên). Chữ nút điện thoại là ô mới «Nút trên thẻ tour (điện thoại, chữ ngắn)» (mặc định «Đặt ngay») trong tab ③ khung quản trị trang danh mục; máy tính vẫn «Đặt tour ngay». #88097 hash 204205060 → 773657279. Kiểm 375px: 9/9 thẻ có nút, không tràn thẻ; 1280px: «Đặt tour ngay». PASS (bản xem thử).

## 22/12/2026 · Trang danh mục «Tour Phú Quốc trong ngày» — ĐÃ BẬT CHO KHÁCH, 6 ngôn ngữ (chị Hân: «đẩy lên web các ngôn ngữ luôn»)
- Công tắc mới ở «Cài đặt tour trong ngày» (bản tiếng Việt): «Trang danh mục · bật giao diện mới cho khách» + «bật cả các ngôn ngữ khác» — đã bật cả hai (không sửa trang 41 → không đổi ngày cập nhật). Tắt = giao diện cũ ngay. Xem giao diện cũ để đối chiếu: ?giao_dien=cu.
- Áp cho trang 41 và bản dịch: EN /en/phu-quoc-daily-tour/ (26361), KO /ko/phu-quoc-daily-tour/ (38745), ZH /zh-hans/phu-quoc-daily-tour/ (64777), RU /ru/phu-quoc-daily-tour/ (65441), JA /ja/day-tours/ (81646).
- Bản dịch: danh sách tour + thứ tự theo bản tiếng Việt (Re-order, so theo mã tiếng Việt), thẻ = sản phẩm dịch tương ứng (giá theo bản tiếng Việt); khu vực đoán theo tên tiếng Việt; «Sản phẩm nổi bật» bản dịch trống thì dùng nhóm bản tiếng Việt; chữ giao diện dịch bằng bảng i18n (44 chữ mới × 5 ngôn ngữ, gồm 2 tên tab nổi bật hiện có, 4 ô cam kết mặc định). Ô chữ trong khung quản trị trang danh mục nhập riêng từng bản trang; trống = chữ mặc định đã dịch.
- SEO giữ nguyên (kiểm khách 6/6): URL, title, 1 H1 (= H1 trang cũ), canonical, robots index (Rank Math), hreflang 7, số khối schema như cũ.
- Sửa ngay sau khi bật: trang mới thiếu nội dung chính của trang (post_content — trang cũ hiện dưới khối nổi bật; EN 3.992 ký tự, KO, VI…) → thêm vào đầu phần nội dung SEO cuối trang. Đối chiếu ?giao_dien=cu: mọi đoạn > 60 ký tự của trang cũ đều có ở trang mới (6/6); chỉ còn breadcrumb hiển thị của trang cũ không có trên mẫu mới (schema breadcrumb vẫn giữ).
- #88097 hash 773657279 → 654670788 → 564564168 → 642739567 → 51578904. Xoá cache 6 trang danh mục.

## 22/12/2026 · Giá gạch sau 02/01/2027 (chị Hân: «sửa theo wiki — có áp dụng chính sách bán hàng nên trừ đi 100k»)
- Trước: ô «Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi» = 01/01/2027 ở tour 3 đảo (514) và 4 đảo + cáp treo (30393) → ngày đi từ 02/01 bán 800.000 / 1.550.000 (dòng giá theo ngày, đã = giá wiki 900.000 / 1.650.000 − 100k) nhưng không có giá gạch, không giảm nhóm.
- Sửa (CMS, không đổi giá): để trống ô ngày ở 514 và 30393 → chính sách bán hàng (−100k, giá gạch, «Vé 1–4 giảm 100k · từ vé 5 giảm 150k») áp mọi ngày đi. Không sửa «giá thường» của gói (sửa sẽ tăng giá cả những ngày trước 2/1).
- Kiểm khách (chọn ngày trên trang): 4 đảo — 28/12: 1.450.000 gạch 1.550.000; 10/01: 1.550.000 gạch 1.650.000; Tết 08/02: 1.980.000 gạch 2.080.000. 3 đảo — 28/12: 700.000 gạch 800.000; 01/01: 840.000 gạch 940.000; 10/01: 800.000 gạch 900.000. Giá gói / dòng giá theo ngày / B2C 100.000 / dòng ưu đãi giữ nguyên.
- Ghi chú dưới ô ngày trong CMS sửa cho khớp. #88097 hash 51578904 → 596970673. Xoá cache 12 trang tour + 6 trang danh mục.

## 24/12/2026 · Bật giao diện mới cho 6 tour trong ngày còn lại (chị Hân: «cập nhật hết tất cả tour trong ngày đã dựng, hiển thị cho khách»)
- Đã bật «Bật giao diện mới cho khách» + «Bật cả các ngôn ngữ khác»: Symphony of the Sea (64237), Rạch Vẹm (12496), VinWonders (31893), Safari – VinWonders (85570), Cáp treo Hòn Thơm (31814), Tàu gỗ (79728). Cùng 514, 30393 → 8/9 tour trong danh mục đã dùng giao diện mới, 6 ngôn ngữ.
- CHƯA bật: Tour Nam đảo (509) — gói «Loại gói dịch vụ» chưa có giá → giao diện mới chỉ hiện «Liên hệ», không đặt online được. Chờ chị nhập giá gói.
- Kiểm trước khi bật (bản xem thử, khách): giá / giá gạch / tạm tính khi chọn ngày đúng (Symphony 1.310.000; Rạch Vẹm 950.000 gạch 1.000.000; VinWonders 1.760.000 gạch 1.800.000; Safari 2.150.000 gạch 2.200.000; Cáp treo Hòn Thơm 1.320.000 gạch 1.420.000; Tàu gỗ 700.000), 1 H1 = H1 cũ, đủ 4 phần; 5 bản dịch mỗi tour hiện giao diện mới, đúng giá. VinWonders / Cáp treo Hòn Thơm: lịch trình dạng đoạn văn (không tách mốc giờ), đủ nội dung.
- Bảng dịch thêm 13 chữ CMS của các tour (dòng huỷ 16h30, «Giảm 50.000đ/vé», tên vé kèm, tên gói Tour ghép / riêng / VIP, ghi chú giá mới 02/01/2027). #88097 hash 596970673 → 587322099.
- Sau khi bật: robots index (Rank Math), xoá cache 36 trang (6 tour × 6 ngôn ngữ): 36/36 = 200.
- Lỗi console «Cloudflare Turnstile 600010» chỉ gặp ở trình duyệt tự động, không do snippet tour.

## 24/12/2026 · 2 tour có cáp treo — nội dung cho ngày đi từ 01/01/2027 (chị Hân; cách sửa: ghi rõ mốc ngày, cả 6 ngôn ngữ)
- Nội dung chị gửi: vé cáp vẫn gồm Cầu Hôn, bỏ tặng đồ uống; Aquatopia không còn trong gói, khách tự mua (NL 300.000, TE 250.000); Mộc Xà, Cánh Cam Đại Chiến, Đu Quay khách tự trả 50.000/khách/trò.
- Tour 4 đảo + cáp treo (30393 · EN 56814 · KO 73746 · ZH 73777 · RU 73778 · JA 81919) và Tour Cáp treo Hòn Thơm (31814 · EN 56801 · KO 56802 · ZH 67447 · RU 67967 · JA 81989):
  - «Bao gồm»: vé cáp «tặng vé Cầu Hôn» → «gồm vé Cầu Hôn»; vé Aquatopia / vui chơi công viên nước ghi «(ngày đi đến 31/12/2026)»; dòng phiếu đồ uống thêm «ngày đi từ 01/01/2027 không còn phiếu đồ uống».
  - «Không bao gồm» thêm 2 dòng «Ngày đi từ 01/01/2027»: vé Aquatopia khách tự mua (NL 300.000đ, TE 250.000đ); Mộc Xà, Cánh Cam Đại Chiến, Đu Quay 50.000đ/khách/trò.
  - Giới thiệu / điểm nổi bật / lịch trình / ô thông tin: chỗ nhắc Aquatopia ghi mốc ngày; «Tặng / free Kiss Bridge ticket» → «gồm / included».
  - Sửa luôn mốc phiếu đồ uống còn ghi năm cũ «01/04/2025 – 31/12/2025» ở tour Cáp treo Hòn Thơm (VI, EN, KO, ZH, RU, JA) → 01/04/2026 – 31/12/2026 (khớp tour 4 đảo).
- Không đổi: tiêu đề / H1 / URL (SEO lock). Lưu ý: tiêu đề bản ZH tour 4 đảo có chữ «Aquatopia 水上乐园一日游» — giữ nguyên, chờ chị quyết.
- Kiểm khách: 12/12 trang có dòng «Mộc Xà» trong phần không bao gồm; VI hiện đúng thẻ «Bao gồm» / «Không bao gồm». Sau 01/01/2027: gỡ các dòng «(ngày đi đến 31/12/2026)» và phần phiếu đồ uống cho gọn.
- WordPress báo «Connection lost — saving disabled» 1 lần (lần lưu đầu tour 4 đảo không ghi) → kết nối lại rồi lưu; đã kiểm trang khách sau mỗi lần lưu.

## 24/12/2026 (sau) · Bỏ chữ Aquatopia ở tiêu đề / mô tả + danh mục hiện đủ tour (chị Hân)
- Bỏ «Aquatopia» (và cụm công viên nước đi kèm) — chị Hân duyệt đổi:
  - ZH tour 4 đảo (73777): H1 «富国岛三岛快艇游、香岛缆车、自助餐及 Aquatopia 水上乐园一日游» → «富国岛三岛快艇游、香岛缆车及自助餐一日游»; SEO title → «富国岛三岛快艇游 + 香岛缆车 + 自助餐一日游»; mô tả bỏ «水上乐园». URL giữ nguyên.
  - SEO title: KO 73746 «… & 아쿠아토피아» → «… & 뷔페»; RU 73778 → «Тур по 3 островам Фукуока и канатная дорога Хон Тхом»; ZH 67447 bỏ «＋Aquatopia水上乐园».
  - Mô tả Google bỏ Aquatopia: KO 73746, RU 73778, JA 81919, EN 56801, ZH 67447, RU 67967, JA 81989.
  - Kiểm khách: 8/8 trang không còn Aquatopia ở H1 / title / description. Còn «công viên nước» trong mô tả tiếng Việt 30393 / 31814 (không phải chữ Aquatopia) — giữ.
  - Lưu Rank Math bằng wp.data rank-math (updateTitle / updateDescription) rồi Update.
- Trang danh mục: bỏ điều kiện «chỉ tour đã có bảng giá đặt tour» → hiện mọi tour trong ngày đang đăng, thứ tự Re-order: VI 19 tour (tour chưa có giá → «Liên hệ»: Grand World, Câu cá, Hoàng hôn, Cáp treo – buffet & lặn, Lặn san hô). Bản dịch: EN 18, KO 17, ZH 14, RU 14, JA 13 (tour chưa có bản dịch ngôn ngữ đó không hiện). #88097 hash 587322099 → 908201830.
- Lưu ý: Tour Grand World (ghi «ngưng bán» trong Luật học được 23/11) vẫn đang đăng nên hiện «Liên hệ» — chờ chị quyết ẩn / giữ.
- Xoá cache 6 trang danh mục + 8 trang đổi tiêu đề.

## 24/12/2026 (sau) · «Ngưng bán» trên danh mục + bật thêm trang chi tiết
- Danh mục: thẻ tour không có giá hiện «Ngưng bán» (xám) thay «Liên hệ», nút «Xem tour» thay «Đặt tour ngay» (2 ô sửa được ở tab ③ khung quản trị trang danh mục; dịch 5 ngôn ngữ). 5 tour: Grand World, Câu cá – lặn san hô, Hoàng hôn – lặn san hô, Cáp treo – buffet & lặn san hô, Lặn san hô – GoPro.
- Bật giao diện mới (VI + ngôn ngữ khác): Câu mực đêm (62618, 430.000đ — thử tới cửa sổ xác nhận, không gửi đơn) và Kiss of the Sea (25025, 1.375.000đ). Bản dịch: 11/11 trang hiện giao diện mới, đúng giá, 1 H1.
- Tổng: 10 tour trong ngày đang dùng giao diện mới.
- CHƯA bật được (khung đặt lỗi «Liên hệ / NaNđ» vì chưa có bảng giá đặt tour trong CMS, gói theme không phải «Tour ghép»): Chụp ảnh máy cơ (73479), Du thuyền hoàng hôn (64244), Câu cá lớn (67120). Tour Nam đảo (509) chưa có giá gói. 5 tour «Ngưng bán» không bật.
- #88097 hash 908201830 → 521705340. Xoá cache 11 trang tour + 6 trang danh mục.

## 24/12/2026 (sau) · Chỉ Grand World «Ngưng bán» + bật nốt 4 tour (chị Hân: «Làm luôn»)
- Chị Hân: chỉ tour Grand World ngưng bán, tour khác chưa giá để «Liên hệ» bình thường → thêm ô «Ngưng bán (trang danh mục)» ở tab ① từng tour; đã bật cho Grand World (792). Danh mục: Grand World «Ngưng bán» + «Xem tour»; 4 tour chưa giá còn lại «Liên hệ» + nút đặt.
- Tour Nam đảo (509): wiki 02.4 GLAND1 (cập nhật 08/11/2026) — giá ghép NL 1.020.000 / TE 1m–dưới 1m4 510.000, ưu đãi B2C 50.000/vé → nhập gói «Tour ghép» NL 970.000 / TE 485.000 (giá gạch theme 1.020.000), ô «Ưu đãi B2C» = 50.000. Bảng giá đặt tour (GLAND1, giá riêng theo số khách, bữa trưa 140k…) đã có từ trước. Lưu ý: 4 dòng ngày lễ «+20%» của tour này để trống giá → ngày lễ đang tính giá thường (không tự điền).
- Tour chưa có «Bảng giá đặt tour» (Chụp ảnh máy cơ 73479, Du thuyền hoàng hôn 64244, Câu cá lớn 67120, cũng như Câu mực đêm, Kiss of the Sea): giao diện mới + máy chủ tính theo giá gói đang bán trên web (NL / TE × số khách, có giá theo ngày đi); gói tên riêng / VIP / private hoặc giá 0 → «Liên hệ» (vd «Tour du thuyền riêng 26.000.000» không nhân đầu người). Trước đây máy chủ ghi «Tour chưa có bảng giá – CSKH liên hệ khách» cho đơn các tour này.
- Kiểm bản xem thử: Du thuyền bình minh 1.900.000 / hoàng hôn 2.000.000 / riêng «Liên hệ»; Câu cá lớn sáng 3.510.000 / chiều 3.799.000; Chụp ảnh 500.000; Nam đảo 970.000 gạch 1.020.000, mở được cửa sổ xác nhận (không gửi đơn).
- Đã bật giao diện mới (VI + ngôn ngữ khác) cho 509, 64244, 67120, 73479. Kiểm khách 19/19 trang (gồm bản dịch) giao diện mới, đúng giá, 1 H1. Tổng 14 tour đang dùng giao diện mới; chỉ còn Grand World (ngưng bán) và 4 tour chưa giá chưa bật.
- Wiki không có bảng giá riêng cho Chụp ảnh máy cơ, Câu cá lớn; Du thuyền chỉ có 04.7 Nemo Yacht — giá đang lấy theo gói hiện có trên web.
- #88097 hash 521705340 → 276689238 (Ngưng bán theo ô tour) → 456436987 (tính theo giá gói khi chưa có bảng giá).

## 24/12/2026 (sau) · Bật nốt trang chi tiết cho mọi tour trong ngày (chị Hân: «bật chi tiết lên hết»)
- Bật giao diện mới (VI + ngôn ngữ khác) cho 5 tour còn lại: Grand World (792, ngưng bán), Câu cá – lặn san hô (25103), Hoàng hôn – lặn san hô (33711), Cáp treo – buffet & lặn san hô (33685), Lặn san hô – GoPro (33657). Chưa có giá → khung đặt hiện «Liên hệ» + nút gọi / Zalo.
- Tour bật ô «Ngưng bán» (Grand World): khung đặt hiện «Ngưng bán» và «Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.» (dịch 5 ngôn ngữ).
- Kiểm khách 17/17 trang (gồm bản dịch có sẵn) giao diện mới, 1 H1; Grand World 6/6 ngôn ngữ có cờ ngưng bán.
- Tổng: 19/19 tour trong ngày dùng giao diện mới. #88097 hash 456436987 → 257866593. Xoá cache 17 trang.

## 24/12/2026 (sau) · Lịch trình rơi vào «Xem thêm» — rà khối lịch trình 19 tour (chị Hân: «coi khối nào không phù hợp rồi check»)
- Nguyên nhân: hàm dựng dòng thời gian (rooty_tnd_moc) chỉ nhận mốc giờ đứng riêng một đoạn («**07:30 – 08:00 | Đón khách**»). Khối lịch trình viết kiểu khác → cả khối vào «Xem thêm» (vẫn có trong trang cho SEO, nhưng không có dòng thời gian).
- Rà 19 tour: 9 tour lịch trình chính chưa có mốc nào hoặc thiếu mốc — Grand World, Câu mực đêm, Du thuyền hoàng hôn, Câu cá lớn, Câu cá – lặn san hô, Hoàng hôn – lặn san hô, Cáp treo – ngắm san hô, Lặn san hô – GoPro (0 mốc), Kiss of the Sea (2/3 mốc). Kiểu viết chưa nhận: (1) «**15:00 – 15:30:** nội dung» cùng đoạn; (2) giờ «13h», «13h45», «8h – 8h45»; (3) giờ trong danh sách «• **08:00** …» / «• **16h – 17h30**: …»; (4) giờ bọc thẻ <b>.
- Sửa code (không sửa nội dung tour): rooty_tnd_moc nhận thêm 4 kiểu trên; kiểu cũ «giờ | tiêu đề» giữ nguyên một mốc có tiêu đề; danh sách mà mọi dòng là mốc giờ → thành dòng thời gian. Thử trước bằng JS trên HTML thật: 9 tour đang tốt giữ nguyên số mốc (6, 9, 8, 7, 8, 10, 9, 7, 7); 9 tour lỗi: GW 9, Câu mực 5, Du thuyền 15 (bình minh + hoàng hôn), Câu cá lớn 10, Câu cá – lặn 3, Hoàng hôn 3, Cáp treo – ngắm san hô 6, Lặn san hô 3, Kiss 3.
- Kiểm khách sau khi lên: 93/95 trang (19 tour × bản dịch có sẵn) có dòng thời gian, 1 H1. Còn: Chụp ảnh máy cơ không có khối lịch trình (dịch vụ); bản EN «Câu cá – lặn san hô» (/en/product/phu-quoc-snorkeling-and-fishing-tour/) không ghi giờ trong nội dung → cần bổ sung nội dung nếu muốn có dòng thời gian.
- Khối phụ («Lịch trình cano di chuyển», «Chi tiết các điểm đến», «Menu ăn tối»…) vào «Xem thêm» là đúng thiết kế.
- #88097 hash 257866593 → 800308206. Xoá cache 40 trang tour đổi lịch trình + 6 trang danh mục.

## 24/12/2026 · Tour 4 đảo + cáp treo (30393): lịch trình + «Chú ý» nhập trong quản trị không hiện như setup

- **Lịch trình**: chị nhập mốc dạng `<strong>07:00 – 09:00 · Đón khách…</strong>`. Code chỉ nhận dấu `|` / `–` làm dấu tách tiêu đề → tách giờ ra một dòng, tiêu đề «· Đón khách…» thành đoạn riêng. Sửa `rooty_tnd_moc`: nhận thêm dấu `·` → mỗi mốc một dòng «giờ · tiêu đề» (6 mốc: 07:00–09:00 · 09:30–12:00 · 12:30–15:30 · 16:00 · 16:45–17:30 · 18:30).
- **Chú ý**: chị nhập tiêu đề `<strong>❌ Chú ý</strong>` + danh sách 6 dòng. Code chỉ nhặt đoạn chứa chữ «Chú ý» ra ô vàng, danh sách ở lại → 6 dòng chú ý bị gộp vào «Dịch vụ không bao gồm» (9 dòng), ô vàng chỉ còn chữ «Chú ý». Sửa `rooty_tnd_the_doi`: tiêu đề ngắn (≤ 40 ký tự) có «chú ý / lưu ý / ❌» → lấy cả danh sách ngay sau vào ô Chú ý. Kết quả: «không bao gồm» 3 dòng, ô Chú ý đủ 6 dòng; thêm CSS danh sách trong ô `.rtt-le`.
- Nội dung trong quản trị giữ nguyên, không nhập lại. #88097 cập nhật (hash 800308206 → 7637834), khách xem (không cache) VI đã đúng; xoá cache 30393 các ngôn ngữ.
- Còn: khối «Lịch trình cano di chuyển» (lịch trình cũ 7h30…) vẫn nằm trong «Xem thêm» dưới dòng thời gian — trùng với lịch trình mới, chị muốn ẩn thì chọn «Ẩn» ở ô «Hiện ở phần» của khối đó hoặc xoá khối.

## 24/12/2026 · Tối ưu khung nhập tour trong ngày (chị Hân: «Làm cả 1 và 2»)

1. **Ghi chú dưới các ô** (tab ① Gói & bảng giá):
   - Cột «Tên gói»: tour ghép phải có chữ «ghép»; tên có «riêng / VIP» = gói tour riêng.
   - Cột «Giá người lớn»: trống / 0 → khách thấy «Liên hệ».
   - Cột «Giá gạch cũ»: tự đổi theo tour — có Ưu đãi B2C thì báo «ô này KHÔNG dùng, giá gạch = giá bán + B2C»; không có thì «hiện khi lớn hơn giá bán».
   - Dòng **«Khách đang thấy»** dưới bảng gói, cập nhật ngay khi gõ: từng gói ra giá nào, gạch bao nhiêu (lấy từ ô nào), Liên hệ / Ngưng bán / giá theo bảng tour riêng và lý do.
   - Ô «Ưu đãi B2C»: thêm câu «có số ở đây thì ô Giá gạch cũ không dùng».
2. **Ô «Tour này cần xem lại»** đầu trang sửa tour (chỉ nhắc, không tự sửa): gói chưa có giá; gói không có chữ «ghép» bị tính là tour riêng; dòng lịch giá theo ngày chưa nhập giá; khối còn «Lorem ipsum»; ghi chú «đến / đến hết dd/mm/yyyy» đã qua ngày; ô Giá gạch cũ đang bị bỏ qua; ngày sửa cuối của từng bản dịch; đang bật Ngưng bán.
- Kiểm trên quản trị: 30393 báo Lorem ở khối «Hình ảnh» + ưu đãi hết hạn 31/12/2025; 509 Nam đảo báo 4 dòng lễ Tết 2027 (+20%) chưa nhập giá → các ngày đó đang bán giá thường; 79728 Tàu gỗ không có cảnh báo, «Khách đang thấy» đổi đúng khi gõ thử Giá gạch cũ (đã trả lại, không lưu).
- #88097 hash 7637834 → 315300642; trang khách 30393 vẫn chạy bình thường.
