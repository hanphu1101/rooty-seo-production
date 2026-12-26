/* ===================================================================================================
 * Rooty · Trang «Dịch vụ» giao diện mới (chị Hân 26/12/2026) — snippet riêng, không dùng chung snippet tour / vé / tour đoàn.
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/dich-vu/, theo demo webrootytripcom.netlify.app/dich-vu/), đã áp chốt 09/12/2026:
 *   khách sạn & xe «Liên hệ báo giá», không giá mẫu / combo giảm 25% / PNR giả / «đại lý cấp 1»; đặt phòng, xe, vé = gửi yêu cầu chờ Rooty xác nhận.
 * - Trang: page 88153 /dich-vu/ (tạo NHÁP 26/12/2026 — chị duyệt rồi mới đăng).
 * - CMS (trang sửa page): danh sách khách sạn (ảnh, ẩn/hiện, ưu tiên), ô gắn API vé máy bay (chưa nối — chờ nhà cung cấp), ID form.
 * - Form gửi qua Contact Form 7 (mặc định #83196 — form đang nhận yêu cầu ở trang tour đoàn), nội dung ghi rõ loại yêu cầu dịch vụ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_DV_TRANG' ) ) {
	define( 'ROOTY_DV_TRANG', 88153 );
}

/** 58 khách sạn từ wiki «KHÁCH SẠN · Thông Tin KS Chi Tiết» (lay_khach_san.py, 09/12/2026) — dùng khi CMS chưa nạp. */
function rooty_dv_ks_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDV'
[
 {
  "id": "ks1",
  "name": "Wyndham Garden",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Gành Dầu",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks2",
  "name": "Wyndham Grand",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bãi Dài, Gành Dầu",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks3",
  "name": "Times Corner Sorrento",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "201 Sorrento, Sunset Town",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks4",
  "name": "Times Corner Amalfi",
  "stars": 4,
  "starType": "4 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "50 Đ. Amalfi, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks5",
  "name": "Praha Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Tổ 2, Khu Phố Cửa Lấp, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks6",
  "name": "Daystar Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "69b Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 7,
   "sân bay": 20,
   "VinWonders": 40,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "Huỷ phòng mất 100% tiền phòng",
  "top": true
 },
 {
  "id": "ks7",
  "name": "Lyn Hotel 2",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Số 35 Đ. Amalfi, thị trấn Địa Trung Hải",
  "rooms": [
   "Superior",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "14:30",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 5 ngày",
  "top": true
 },
 {
  "id": "ks8",
  "name": "Casepia Sorrento",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "302 - 304 đường Sorrento, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks9",
  "name": "Casepia Tòa 2 Duo",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "235 - 237 đường Sorrento",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks10",
  "name": "Grand Bay",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Grand World, KS 4.1.41, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 03-05 ngày",
  "top": false
 },
 {
  "id": "ks11",
  "name": "Boss Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "KS4.04 Grandworld, Tổ 1, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 03-05 ngày",
  "top": false
 },
 {
  "id": "ks12",
  "name": "Movenpick",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Cửa Dương, Phú Quốc, Kiên Giang, Việt Nam",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 20,
   "sân bay": 40,
   "VinWonders": 25,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks13",
  "name": "Sheraton",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Phu Quoc Special Zone, Tp. Phú Quốc,",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 40,
   "sân bay": 50,
   "VinWonders": 10,
   "cảng An Thới": 70,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks14",
  "name": "Vinholiday",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Khu du lịch Bãi Dài, Đặc khu, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks15",
  "name": "Meliá Vinpearl",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Cửa Cạn - Gành Dầu Bai Dai",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks16",
  "name": "Vinpearl Resort & Spa",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bãi Dài, Gành Dầu, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks17",
  "name": "Radisson Blu",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 35,
   "sân bay": 50,
   "VinWonders": 15,
   "cảng An Thới": 70,
   "Sunset Town": 65
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks18",
  "name": "Tahiti Beach",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "92A Đường Trần Hưng Đạo, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 20,
   "VinWonders": 40,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks19",
  "name": "Homestead",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Tổ 2, ấp Cửa Lấp, Dương Tơ, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks20",
  "name": "Thiên Thanh",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "78 Đường Trần Hưng Đạo, Khu phố 07",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks21",
  "name": "An Phú",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "185 Đ. 30 Tháng 4, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 20,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 20 ngày",
  "top": false
 },
 {
  "id": "ks22",
  "name": "Home Park",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Hẻm 124 Đường Trần Hưng Đạo,",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 20,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks23",
  "name": "PureJoy",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Đ. 30 Tháng 4, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 25,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks24",
  "name": "Santa Resort",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "16, Suối Mây",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 15,
   "VinWonders": 45,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "",
  "top": false
 },
 {
  "id": "ks25",
  "name": "Mai Son Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "63/4 Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks26",
  "name": "The Shells",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "KP9, TT. Dương Đông, Phú Quốc",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks27",
  "name": "Sunset Beach",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "100C2 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks28",
  "name": "Maris Beach",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "152 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 35,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks29",
  "name": "Seashells",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "01 Võ Thị Sáu, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 30,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks30",
  "name": "Aquasun Hotel",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Hẻm 124 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 25,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks31",
  "name": "Amarin",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Đường Trần Hưng Đạo, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Suite"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:30",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 45,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks32",
  "name": "Night Sea",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "124 Đường Trần Hưng Đạo",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks33",
  "name": "Orange Resort",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "88/5 Đường Trần Hưng Đạo",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks34",
  "name": "AVS Hotel",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "100C/2 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 25,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks35",
  "name": "Mercury Resort",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Duong To Hamlet, Duong To Commune",
  "rooms": [
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 20,
   "sân bay": 7,
   "VinWonders": 50,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks36",
  "name": "Long Beach Resort",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Dương Đông",
  "address": "152 Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 35,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks37",
  "name": "Sonaga Beach",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Tổ 5 Ấp, Đường Bào",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 25,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks38",
  "name": "Sol by Meliá",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "ĐT 975, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 25,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks39",
  "name": "Sailing Club",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "City, Group 6,  Đường Bào",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks40",
  "name": "Best Western Premier",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "4XHM+336, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks41",
  "name": "Novotel",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks42",
  "name": "Pullman",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks43",
  "name": "Regent",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks44",
  "name": "InterContinental",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks45",
  "name": "Best Western Premier Sonasea",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks46",
  "name": "La Festa",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks47",
  "name": "Premier Residences",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khem Beach, An Thới, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks48",
  "name": "New World",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khem Beach, An Thới, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks49",
  "name": "Premier Village",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Mũi Ông Đội, An Thới, Tp. Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 60,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks50",
  "name": "Hillside Elyday",
  "stars": 0,
  "starType": "Căn hộ",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Phú Quốc",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks51",
  "name": "Sunset Bay Retreat",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "26 Positano,  Địa Trung Hải",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks52",
  "name": "Season Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks53",
  "name": "Venice Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Sun Primavera, 15 - 17 Đường Venice",
  "rooms": [
   "Superior",
   "Twin",
   "Triple"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks54",
  "name": "Juliets Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Ven07 Sunset Town, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks55",
  "name": "Sakurakyo",
  "stars": 4,
  "starType": "4 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "A44-A46 Đ. Amalfi, Sunset Town",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks56",
  "name": "JM Tropical Villa",
  "stars": 0,
  "starType": "Căn hộ",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khu Tropical Villas Bãi Khem,",
  "rooms": [
   "Superior",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks57",
  "name": "Elyday Tropical Villa",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khu Tropical Villas Bãi Khem,",
  "rooms": [
   "Superior",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks58",
  "name": "Devesun Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "18 Sorrento, Sunset TowN",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 }
]
RTDV
			, true ) ?: array();
	}
	return $m;
}

function rooty_dv_dong( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) $s ) ), 'strlen' ) );
}

/** Danh sách khách sạn đưa ra trang (cùng dạng dữ liệu JS của bản local). */
function rooty_dv_ks() {
	$rows = function_exists( 'get_field' ) ? get_field( 'rt_dv_ks', ROOTY_DV_TRANG ) : null;
	if ( ! $rows ) {
		return rooty_dv_ks_mau();
	}
	$out = array();
	foreach ( (array) $rows as $i => $r ) {
		if ( ! is_array( $r ) || ! empty( $r['an'] ) || '' === trim( (string) ( $r['ten'] ?? '' ) ) ) {
			continue;
		}
		$sao    = (int) ( $r['sao'] ?? 0 );
		$travel = array();
		foreach ( rooty_dv_dong( $r['di_chuyen'] ?? '' ) as $d ) {
			$p = array_map( 'trim', explode( '|', $d ) );
			if ( isset( $p[1] ) && (int) $p[1] > 0 ) {
				$travel[ $p[0] ] = (int) $p[1];
			}
		}
		$out[] = array(
			'id' => 'ks' . ( $i + 1 ), 'name' => trim( $r['ten'] ), 'stars' => $sao, 'starType' => $sao ? $sao . ' Sao' : 'Căn hộ',
			'area' => (string) ( $r['khu'] ?? '' ), 'address' => trim( (string) ( $r['dia_chi'] ?? '' ) ),
			'rooms' => rooty_dv_dong( $r['hang_phong'] ?? '' ), 'amenities' => rooty_dv_dong( $r['tien_ich'] ?? '' ),
			'breakfast' => trim( (string) ( $r['an_sang'] ?? '' ) ), 'checkin' => trim( (string) ( $r['nhan_phong'] ?? '' ) ), 'checkout' => trim( (string) ( $r['tra_phong'] ?? '' ) ),
			'travel' => (object) $travel, 'cancel' => trim( (string) ( $r['huy'] ?? '' ) ), 'top' => ! empty( $r['uu_tien'] ), 'img' => (string) ( ( $r['anh'] ?? '' ) ?: '' ),
		);
	}
	return $out;
}

/** Bảng giá xe công ty từ 01/01/2027 (wiki NCC.4 · «Giá xe Cty từ 1.1.2027» — 1 giá duy nhất Sale báo khách; chị Hân 26/12/2026: «lấy xe của công ty thôi»). */
function rooty_dv_xe_mau() {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( <<<'RTDV'
{
 "_nguon": "wiki NCC.4 · sheet «Giá xe Cty từ 1.1.2027» (Giá xe Công ty – 1 giá duy nhất, khách đi từ 01/01/2027), đọc 26/12/2026",
 "ap_dung_tu": "2027-01-01",
 "ghi_chung": "Cước tạm tính theo bảng giá xe công ty, áp dụng ngày đi từ 01/01/2027. Chưa gồm tip tài xế và phụ thu đón trước 6h / sau 22h (xe 7–16 chỗ 100.000đ/giờ, xe 29–45 chỗ 200.000đ/giờ). Khu đón ngoài bảng hoặc hết xe công ty: Rooty báo giá lại. Đặt xe là gửi yêu cầu — Rooty xác nhận giá và giờ đón.",
 "nhom": [
  {
   "ten": "Đón / tiễn sân bay, bến tàu (1 lượt)",
   "don_vi": "lượt",
   "ghi": "",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 250000,
     "g16": 400000,
     "g29": 700000,
     "g45": 1250000
    },
    {
     "khu": "Bãi Trường",
     "g7": 300000,
     "g16": 500000,
     "g29": 800000,
     "g45": 1500000
    },
    {
     "khu": "Ông Lang",
     "g7": 400000,
     "g16": 600000,
     "g29": 1000000,
     "g45": 1550000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 500000,
     "g16": 750000,
     "g29": 1300000,
     "g45": 2000000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 600000,
     "g16": 850000,
     "g29": 1450000,
     "g45": 2050000
    },
    {
     "khu": "Nam Đảo",
     "g7": 400000,
     "g16": 800000,
     "g29": 1300000,
     "g45": 2050000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 400000,
     "g16": 750000,
     "g29": 1300000,
     "g45": 2050000
    }
   ]
  },
  {
   "ten": "Nam Đảo · đi cano / cáp treo (2 chiều)",
   "don_vi": "chuyến",
   "ghi": "2 chiều = xe chờ và đưa khách về.",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 800000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2650000
    },
    {
     "khu": "Bãi Trường",
     "g7": 800000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2650000
    },
    {
     "khu": "Ông Lang",
     "g7": 900000,
     "g16": 1150000,
     "g29": 2200000,
     "g45": 3450000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 1050000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3450000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 1250000,
     "g16": 1600000,
     "g29": 2750000,
     "g45": 4250000
    },
    {
     "khu": "Nam Đảo",
     "g7": 800000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2650000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 1000000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3450000
    }
   ]
  },
  {
   "ten": "Nam Đảo · land tour đường bộ (2 chiều)",
   "don_vi": "chuyến",
   "ghi": "",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 1050000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2900000
    },
    {
     "khu": "Bãi Trường",
     "g7": 1050000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2900000
    },
    {
     "khu": "Ông Lang",
     "g7": 1100000,
     "g16": 1150000,
     "g29": 2200000,
     "g45": 3450000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 1100000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3450000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 1250000,
     "g16": 1650000,
     "g29": 2750000,
     "g45": 4250000
    },
    {
     "khu": "Nam Đảo",
     "g7": 1050000,
     "g16": 1150000,
     "g29": 1850000,
     "g45": 2900000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 1200000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3450000
    }
   ]
  },
  {
   "ten": "Nam Đảo · land tour đường bộ (1 chiều)",
   "don_vi": "chuyến",
   "ghi": "1 chiều = đưa đi, không chờ.",
   "dong": [
    {
     "khu": "Ông Lang",
     "g7": 750000,
     "g16": 800000,
     "g29": 1550000,
     "g45": 0
    },
    {
     "khu": "Cửa Cạn",
     "g7": 750000,
     "g16": 1000000,
     "g29": 1600000,
     "g45": 0
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 850000,
     "g16": 1150000,
     "g29": 1950000,
     "g45": 0
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 850000,
     "g16": 1000000,
     "g29": 1600000,
     "g45": 0
    }
   ]
  },
  {
   "ten": "Bắc Đảo · Vinpearl / VinWonders / Safari (2 chiều)",
   "don_vi": "chuyến",
   "ghi": "",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 900000,
     "g16": 1200000,
     "g29": 2050000,
     "g45": 2900000
    },
    {
     "khu": "Bãi Trường",
     "g7": 1050000,
     "g16": 1500000,
     "g29": 2300000,
     "g45": 2900000
    },
    {
     "khu": "Ông Lang",
     "g7": 900000,
     "g16": 1200000,
     "g29": 2050000,
     "g45": 2900000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 900000,
     "g16": 1150000,
     "g29": 2050000,
     "g45": 2900000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 900000,
     "g16": 1150000,
     "g29": 2050000,
     "g45": 2900000
    },
    {
     "khu": "Nam Đảo",
     "g7": 1300000,
     "g16": 1650000,
     "g29": 3000000,
     "g45": 4250000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 1300000,
     "g16": 1400000,
     "g29": 2400000,
     "g45": 2900000
    }
   ]
  },
  {
   "ten": "Bắc Đảo · Vinpearl / VinWonders / Safari (1 chiều)",
   "don_vi": "chuyến",
   "ghi": "",
   "dong": [
    {
     "khu": "Bãi Trường",
     "g7": 750000,
     "g16": 1050000,
     "g29": 1600000,
     "g45": 2050000
    },
    {
     "khu": "Nam Đảo",
     "g7": 900000,
     "g16": 1150000,
     "g29": 2100000,
     "g45": 3000000
    }
   ]
  },
  {
   "ten": "Rạch Vẹm 1 ngày (2 chiều)",
   "don_vi": "chuyến",
   "ghi": "",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 1150000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3100000
    },
    {
     "khu": "Bãi Trường",
     "g7": 1300000,
     "g16": 1500000,
     "g29": 2650000,
     "g45": 3100000
    },
    {
     "khu": "Ông Lang",
     "g7": 1150000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3100000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 1150000,
     "g16": 1400000,
     "g29": 2300000,
     "g45": 3100000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 1250000,
     "g16": 1500000,
     "g29": 2300000,
     "g45": 3100000
    },
    {
     "khu": "Nam Đảo",
     "g7": 1550000,
     "g16": 1650000,
     "g29": 3200000,
     "g45": 4500000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 1550000,
     "g16": 0,
     "g29": 2650000,
     "g45": 3100000
    }
   ]
  },
  {
   "ten": "Rạch Vẹm (1 chiều)",
   "don_vi": "chuyến",
   "ghi": "",
   "dong": [
    {
     "khu": "Dương Đông (trung tâm)",
     "g7": 800000,
     "g16": 1000000,
     "g29": 1600000,
     "g45": 2200000
    },
    {
     "khu": "Bãi Trường",
     "g7": 900000,
     "g16": 1050000,
     "g29": 1850000,
     "g45": 2200000
    },
    {
     "khu": "Ông Lang",
     "g7": 800000,
     "g16": 1000000,
     "g29": 1600000,
     "g45": 2200000
    },
    {
     "khu": "Cửa Cạn",
     "g7": 800000,
     "g16": 1000000,
     "g29": 1600000,
     "g45": 2200000
    },
    {
     "khu": "Bắc đảo (Vinpearl)",
     "g7": 850000,
     "g16": 1050000,
     "g29": 1600000,
     "g45": 2200000
    },
    {
     "khu": "Nam Đảo",
     "g7": 1100000,
     "g16": 1150000,
     "g29": 2250000,
     "g45": 3150000
    },
    {
     "khu": "Hàm Ninh, Cây Sao",
     "g7": 1100000,
     "g16": 0,
     "g29": 1850000,
     "g45": 2200000
    }
   ]
  },
  {
   "ten": "Thuê xe theo km (gói 100 km)",
   "don_vi": "gói",
   "ghi": "Mỗi km vượt: xe 7 chỗ 10.000đ · 16 chỗ 12.000đ · 29 chỗ 20.000đ · 45 chỗ 30.000đ.",
   "dong": [
    {
     "khu": "Gói 100 km",
     "g7": 1250000,
     "g16": 1500000,
     "g29": 2700000,
     "g45": 3700000
    }
   ]
  }
 ],
 "khu_mo_ta": "Dương Đông | Trung tâm Dương Đông, bến tàu, sân bay\nBãi Trường | Khu Sol Beach, Novotel, Pullman, InterContinental\nÔng Lang | Từ KS The Shells đến vòng xoay tuyến tránh 2\nCửa Cạn | Cửa Cạn, lân cận Movenpick\nBắc đảo | Khu Vinpearl, Gành Dầu, Bãi Dài\nNam Đảo | An Thới, Suối Lớn, Bãi Khem, JW, New World, Premier, Sunset Town\nHàm Ninh, Cây Sao | Hàm Ninh, Cây Sao (Bãi Thơm, Rạch Vẹm: Rooty báo giá)"
}
RTDV
			, true ) ?: array();
	}
	return $m;
}

/** Bảng giá xe đưa ra trang: CMS trước, trống thì dùng bảng wiki. */
function rooty_dv_xe() {
	$m    = rooty_dv_xe_mau();
	$g    = function ( $k ) {
		return function_exists( 'get_field' ) ? get_field( 'rt_dv_xe_' . $k, ROOTY_DV_TRANG ) : null;
	};
	$rows = $g( 'nhom' );
	$nhom = array();
	if ( $rows ) {
		foreach ( (array) $rows as $r ) {
			if ( ! is_array( $r ) || '' === trim( (string) ( $r['ten'] ?? '' ) ) ) {
				continue;
			}
			$dong = array();
			foreach ( (array) ( $r['dong'] ?? array() ) as $d ) {
				if ( is_array( $d ) && '' !== trim( (string) ( $d['khu'] ?? '' ) ) ) {
					$dong[] = array( 'khu' => trim( $d['khu'] ), 'g7' => (int) ( $d['g7'] ?? 0 ), 'g16' => (int) ( $d['g16'] ?? 0 ), 'g29' => (int) ( $d['g29'] ?? 0 ), 'g45' => (int) ( $d['g45'] ?? 0 ) );
				}
			}
			$nhom[] = array( 'ten' => trim( $r['ten'] ), 'don_vi' => trim( (string) ( $r['don_vi'] ?? '' ) ) ?: 'chuyến', 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ), 'dong' => $dong );
		}
	}
	return array(
		'tu'   => (string) ( $g( 'tu' ) ?: ( $m['ap_dung_tu'] ?? '' ) ),
		'ghi'  => trim( (string) ( $g( 'ghi' ) ?: ( $m['ghi_chung'] ?? '' ) ) ),
		'khu'  => trim( (string) ( $g( 'khu' ) ?: ( $m['khu_mo_ta'] ?? '' ) ) ),
		'nhom' => $nhom ?: ( $m['nhom'] ?? array() ),
	);
}

/* ---------- Khung CMS trên trang sửa page 88153 ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$s = function ( $k, $l, $t = 'text', $x = array() ) {
		return array_merge( array( 'key' => 'field_rtdv_ks__' . $k, 'name' => $k, 'label' => $l, 'type' => $t ), $x );
	};
	$f = function ( $k, $l, $t = 'text', $x = array() ) {
		return array_merge( array( 'key' => 'field_rtdv_' . $k, 'name' => 'rt_dv_' . $k, 'label' => $l, 'type' => $t ), $x );
	};
	$w = function ( $n ) {
		return array( 'wrapper' => array( 'width' => (string) $n ) );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rtdv',
		'title'    => 'Rooty · Trang Dịch vụ (giao diện mới)',
		'position' => 'acf_after_title',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_DV_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtdv_tab_ks', 'label' => '① Khách sạn & Resort', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'ks', 'Danh sách khách sạn (trang hiện «Liên hệ báo giá», đặt phòng = gửi yêu cầu chờ Rooty xác nhận)', 'repeater', array(
				'layout' => 'block', 'button_label' => 'Thêm khách sạn', 'collapsed' => 'field_rtdv_ks__ten',
				'instructions' => 'Trống = dùng 58 khách sạn từ wiki (bấm «Nạp danh sách khách sạn» ở đầu trang để sửa trong ô). Chỉ nhập thông tin công khai — không giá Net, email, Zalo, MST, đại lý.',
				'sub_fields' => array(
					$s( 'ten', 'Tên khách sạn', 'text', $w( 40 ) ),
					$s( 'sao', 'Hạng sao (0 = căn hộ)', 'number', $w( 15 ) + array( 'min' => 0, 'max' => 5 ) ),
					$s( 'khu', 'Khu vực', 'select', $w( 25 ) + array( 'choices' => array( 'Dương Đông' => 'Dương Đông', 'Bãi Trường' => 'Bãi Trường', 'An Thới / Địa Trung Hải' => 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl' => 'Bắc Đảo / Vinpearl' ) ) ),
					$s( 'uu_tien', 'Rooty ưu tiên đặt', 'true_false', $w( 10 ) + array( 'ui' => 1 ) ),
					$s( 'an', 'Ẩn', 'true_false', $w( 10 ) + array( 'ui' => 1 ) ),
					$s( 'anh', 'Ảnh (trống = khung màu)', 'image', $w( 20 ) + array( 'return_format' => 'url', 'preview_size' => 'thumbnail' ) ),
					$s( 'dia_chi', 'Địa chỉ', 'text', $w( 40 ) ),
					$s( 'huy', 'Chính sách huỷ (ngắn)', 'text', $w( 40 ) ),
					$s( 'hang_phong', 'Hạng phòng (mỗi dòng một hạng)', 'textarea', $w( 25 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'tien_ich', 'Tiện ích (mỗi dòng một ý; bộ lọc dùng đúng chữ: Hồ bơi · Gần biển / bãi biển · Khu vui chơi trẻ em · Đón tiễn sân bay miễn phí)', 'textarea', $w( 35 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'di_chuyen', 'Thời gian di chuyển (mỗi dòng: nơi | phút)', 'textarea', $w( 40 ) + array( 'rows' => 4, 'new_lines' => '' ) ),
					$s( 'an_sang', 'Ăn sáng', 'text', $w( 34 ) ),
					$s( 'nhan_phong', 'Giờ nhận phòng', 'text', $w( 33 ) ),
					$s( 'tra_phong', 'Giờ trả phòng', 'text', $w( 33 ) ),
				),
			) ),
			array( 'key' => 'field_rtdv_tab_ve', 'label' => '② Vé máy bay (API)', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_rtdv_api_ghi', 'label' => '', 'name' => '', 'type' => 'message', 'message' => 'Chưa nối API: trang hiện form «Gửi yêu cầu vé máy bay» (Rooty tra chỗ, báo giá, xác nhận rồi mới xuất vé). Khi có nhà cung cấp, nhập thông tin dưới đây — khoá API chị tự nhập. Bật công tắc chỉ có tác dụng sau khi em nối API theo tài liệu nhà cung cấp.' ),
			$f( 'api_bat', 'Bật tra giá vé trực tiếp', 'true_false', $w( 25 ) + array( 'ui' => 1 ) ),
			$f( 'api_ncc', 'Nhà cung cấp', 'text', $w( 25 ) ),
			$f( 'api_url', 'Địa chỉ API (endpoint)', 'url', $w( 50 ) ),
			$f( 'api_key', 'Khoá API', 'password', $w( 50 ) ),
			$f( 'api_tk', 'Mã đại lý / tài khoản (nếu có)', 'text', $w( 50 ) ),
			array( 'key' => 'field_rtdv_tab_xe', 'label' => '③ Thuê xe (giá xe công ty)', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'xe_tu', 'Bảng giá áp dụng cho ngày đi từ', 'date_picker', $w( 30 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'default_value' => '20270101',
				'instructions' => 'Khách chọn ngày đón trước mốc này: trang ghi «Liên hệ báo giá» thay cho cước tạm tính.' ) ),
			$f( 'xe_ghi', 'Ghi chú dưới cước tạm tính', 'textarea', $w( 70 ) + array( 'rows' => 3, 'new_lines' => '', 'instructions' => 'Trống = ghi chú mặc định (chưa gồm tip, phụ thu trước 6h / sau 22h, hết xe công ty Rooty báo giá lại).' ) ),
			$f( 'xe_khu', 'Khu đón gồm những chỗ nào (mỗi dòng: khu | địa điểm)', 'textarea', array( 'rows' => 4, 'new_lines' => '' ) ),
			$f( 'xe_nhom', 'Bảng giá theo tuyến (VNĐ / xe; ô trống hoặc 0 = «Liên hệ báo giá»)', 'repeater', array(
				'layout' => 'block', 'button_label' => 'Thêm tuyến', 'collapsed' => 'field_rtdv_xe__ten',
				'instructions' => 'Trống = dùng bảng «Giá xe Cty từ 1.1.2027» trong wiki NCC.4 (bấm «Nạp bảng giá xe công ty» ở đầu trang để sửa trong ô). Chỉ giá xe công ty — không nhập giá Net nhà xe ngoài.',
				'sub_fields' => array(
					array( 'key' => 'field_rtdv_xe__ten', 'name' => 'ten', 'label' => 'Tên tuyến (nút trên trang)', 'type' => 'text', 'wrapper' => array( 'width' => '50' ) ),
					array( 'key' => 'field_rtdv_xe__don_vi', 'name' => 'don_vi', 'label' => 'Đơn vị (lượt / chuyến / gói)', 'type' => 'text', 'wrapper' => array( 'width' => '15' ) ),
					array( 'key' => 'field_rtdv_xe__ghi', 'name' => 'ghi', 'label' => 'Ghi chú tuyến', 'type' => 'text', 'wrapper' => array( 'width' => '35' ) ),
					array( 'key' => 'field_rtdv_xe__dong', 'name' => 'dong', 'label' => 'Giá theo khu đón', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm khu',
						'sub_fields' => array(
							array( 'key' => 'field_rtdv_xe_dong__khu', 'name' => 'khu', 'label' => 'Khu đón', 'type' => 'text' ),
							array( 'key' => 'field_rtdv_xe_dong__g7', 'name' => 'g7', 'label' => 'Xe 7 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g16', 'name' => 'g16', 'label' => 'Xe 16 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g29', 'name' => 'g29', 'label' => 'Xe 29 chỗ', 'type' => 'number' ),
							array( 'key' => 'field_rtdv_xe_dong__g45', 'name' => 'g45', 'label' => 'Xe 45 chỗ', 'type' => 'number' ),
						) ),
				),
			) ),
			array( 'key' => 'field_rtdv_tab_form', 'label' => '④ Form yêu cầu', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
			$f( 'cf7', 'ID form Contact Form 7 nhận yêu cầu (đặt phòng, vé máy bay, đặt xe, gọi lại)', 'number', $w( 50 ) + array( 'default_value' => 83196,
				'instructions' => 'Mặc định 83196 (form đang nhận yêu cầu trang tour đoàn — email về cùng hộp thư). Nội dung email ghi rõ «[Dịch vụ] Đặt phòng / Vé máy bay / Đặt xe…».' ) ),
		),
	) );
} );

/* Nạp 58 khách sạn từ wiki vào ô CMS (chỉ khi danh sách đang trống, hoặc chọn ghi đè). */
add_action( 'admin_notices', function () {
	global $post;
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || 'post' !== $sc->base || ! $post || ROOTY_DV_TRANG !== (int) $post->ID ) {
		return;
	}
	$co = function_exists( 'get_field' ) && get_field( 'rt_dv_ks', ROOTY_DV_TRANG );
	echo '<div class="notice notice-info"><p><strong>Trang Dịch vụ giao diện mới</strong> — sửa trong khung «Rooty · Trang Dịch vụ» bên dưới. <a href="' . esc_url( get_preview_post_link( ROOTY_DV_TRANG ) ) . '" target="_blank" rel="noopener">Xem thử ↗</a></p>'
		. '<form method="post"><p>' . ( $co ? '' : 'Danh sách khách sạn đang dùng 58 khách sạn từ wiki (chưa có trong ô). ' )
		. wp_nonce_field( 'rooty_dv_nap', '_rtdv', true, false ) . '<input type="hidden" name="rooty_dv_nap" value="1"><button class="button">Nạp danh sách khách sạn</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè danh sách đã có</label></p></form>'
		. '<form method="post"><p>' . ( get_field( 'rt_dv_xe_nhom', ROOTY_DV_TRANG ) ? '' : 'Bảng giá thuê xe đang dùng bảng «Giá xe Cty từ 1.1.2027» (wiki NCC.4, chưa có trong ô). ' )
		. wp_nonce_field( 'rooty_dv_nap', '_rtdv', true, false ) . '<input type="hidden" name="rooty_dv_nap_xe" value="1"><button class="button">Nạp bảng giá xe công ty</button> '
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè bảng đã có</label></p></form></div>';
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_dv_nap_xe'] ) || ! current_user_can( 'edit_page', ROOTY_DV_TRANG ) || ! check_admin_referer( 'rooty_dv_nap', '_rtdv' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( ! empty( $_POST['ghi_de'] ) || ! get_field( 'rt_dv_xe_nhom', ROOTY_DV_TRANG ) ) {
		$rows = array();
		foreach ( (array) ( rooty_dv_xe_mau()['nhom'] ?? array() ) as $n ) {
			$rows[] = array(
				'field_rtdv_xe__ten' => $n['ten'], 'field_rtdv_xe__don_vi' => $n['don_vi'], 'field_rtdv_xe__ghi' => $n['ghi'],
				'field_rtdv_xe__dong' => array_map( function ( $d ) {
					return array( 'field_rtdv_xe_dong__khu' => $d['khu'], 'field_rtdv_xe_dong__g7' => $d['g7'] ?: '', 'field_rtdv_xe_dong__g16' => $d['g16'] ?: '', 'field_rtdv_xe_dong__g29' => $d['g29'] ?: '', 'field_rtdv_xe_dong__g45' => $d['g45'] ?: '' );
				}, (array) $n['dong'] ),
			);
		}
		update_field( 'field_rtdv_xe_nhom', $rows, ROOTY_DV_TRANG );
		$m = rooty_dv_xe_mau();
		update_field( 'field_rtdv_xe_khu', $m['khu_mo_ta'] ?? '', ROOTY_DV_TRANG );
	}
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DV_TRANG . '&action=edit' ) );
	exit;
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_dv_nap'] ) || ! current_user_can( 'edit_page', ROOTY_DV_TRANG ) || ! check_admin_referer( 'rooty_dv_nap', '_rtdv' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( empty( $_POST['ghi_de'] ) && get_field( 'rt_dv_ks', ROOTY_DV_TRANG ) ) {
		wp_safe_redirect( wp_get_referer() );
		exit;
	}
	$rows = array();
	foreach ( rooty_dv_ks_mau() as $h ) {
		$dc = array();
		foreach ( (array) ( $h['travel'] ?? array() ) as $noi => $phut ) {
			$dc[] = $noi . ' | ' . $phut;
		}
		$k      = 'field_rtdv_ks__';
		$rows[] = array(
			$k . 'ten' => $h['name'] ?? '', $k . 'sao' => (int) ( $h['stars'] ?? 0 ), $k . 'khu' => $h['area'] ?? '', $k . 'uu_tien' => empty( $h['top'] ) ? 0 : 1, $k . 'an' => 0,
			$k . 'dia_chi' => $h['address'] ?? '', $k . 'huy' => $h['cancel'] ?? '', $k . 'hang_phong' => implode( "\n", (array) ( $h['rooms'] ?? array() ) ),
			$k . 'tien_ich' => implode( "\n", (array) ( $h['amenities'] ?? array() ) ), $k . 'di_chuyen' => implode( "\n", $dc ),
			$k . 'an_sang' => $h['breakfast'] ?? '', $k . 'nhan_phong' => $h['checkin'] ?? '', $k . 'tra_phong' => $h['checkout'] ?? '',
		);
	}
	update_field( 'field_rtdv_ks', $rows, ROOTY_DV_TRANG );
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'post.php?post=' . ROOTY_DV_TRANG . '&action=edit' ) );
	exit;
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page( ROOTY_DV_TRANG ) ) {
		return;
	}
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n";
	}, 20 );
	$cf7 = function_exists( 'get_field' ) ? (int) get_field( 'rt_dv_cf7', ROOTY_DV_TRANG ) : 0;
	get_header();
	?>
<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<style id="rt-dv-css">
<?php echo <<<'RTDV'
.rt-v2 *, .rt-v2 ::before, .rt-v2 ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 ::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 *, .rt-v2 ::after, .rt-v2 ::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}.rt-v2 ::after, .rt-v2 ::before{--tw-content:''}.rt-v2, .rt-v2{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:"Be Vietnam Pro", sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}.rt-v2{margin:0;line-height:inherit}.rt-v2 hr{height:0;color:inherit;border-top-width:1px}.rt-v2 abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6{font-size:inherit;font-weight:inherit}.rt-v2 a{color:inherit;text-decoration:inherit}.rt-v2 b, .rt-v2 strong{font-weight:bolder}.rt-v2 code, .rt-v2 kbd, .rt-v2 pre, .rt-v2 samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}.rt-v2 small{font-size:80%}.rt-v2 sub, .rt-v2 sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}.rt-v2 sub{bottom:-.25em}.rt-v2 sup{top:-.5em}.rt-v2 table{text-indent:0;border-color:inherit;border-collapse:collapse}.rt-v2 button, .rt-v2 input, .rt-v2 optgroup, .rt-v2 select, .rt-v2 textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}.rt-v2 button, .rt-v2 select{text-transform:none}.rt-v2 button, .rt-v2 input:where([type=button]), .rt-v2 input:where([type=reset]), .rt-v2 input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}.rt-v2 :-moz-focusring{outline:auto}.rt-v2 :-moz-ui-invalid{box-shadow:none}.rt-v2 progress{vertical-align:baseline}.rt-v2 ::-webkit-inner-spin-button, .rt-v2 ::-webkit-outer-spin-button{height:auto}.rt-v2 [type=search]{-webkit-appearance:textfield;outline-offset:-2px}.rt-v2 ::-webkit-search-decoration{-webkit-appearance:none}.rt-v2 ::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}.rt-v2 summary{display:list-item}.rt-v2 blockquote, .rt-v2 dd, .rt-v2 dl, .rt-v2 figure, .rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6, .rt-v2 hr, .rt-v2 p, .rt-v2 pre{margin:0}.rt-v2 fieldset{margin:0;padding:0}.rt-v2 legend{padding:0}.rt-v2 menu, .rt-v2 ol, .rt-v2 ul{list-style:none;margin:0;padding:0}.rt-v2 dialog{padding:0}.rt-v2 textarea{resize:vertical}.rt-v2 input::placeholder, .rt-v2 textarea::placeholder{opacity:1;color:#9ca3af}.rt-v2 [role=button], .rt-v2 button{cursor:pointer}.rt-v2 :disabled{cursor:default}.rt-v2 audio, .rt-v2 canvas, .rt-v2 embed, .rt-v2 iframe, .rt-v2 img, .rt-v2 object, .rt-v2 svg, .rt-v2 video{display:block;vertical-align:middle}.rt-v2 img, .rt-v2 video{max-width:100%;height:auto}.rt-v2 [hidden]:where(:not([hidden=until-found])){display:none}.rt-v2 .container{width:100%}@media (min-width: 640px){.rt-v2 .container{max-width:640px}}@media (min-width: 768px){.rt-v2 .container{max-width:768px}}@media (min-width: 1024px){.rt-v2 .container{max-width:1024px}}@media (min-width: 1280px){.rt-v2 .container{max-width:1280px}}@media (min-width: 1536px){.rt-v2 .container{max-width:1536px}}.rt-v2 .fixed{position:fixed}.rt-v2 .absolute{position:absolute}.rt-v2 .relative{position:relative}.rt-v2 .sticky{position:sticky}.rt-v2 .inset-0{inset:0px}.rt-v2 .bottom-2\.5{bottom:10px}.rt-v2 .bottom-3\.5{bottom:14px}.rt-v2 .left-2\.5{left:10px}.rt-v2 .left-3{left:12px}.rt-v2 .left-3\.5{left:14px}.rt-v2 .left-4{left:16px}.rt-v2 .right-2\.5{right:10px}.rt-v2 .right-3\.5{right:14px}.rt-v2 .right-4{right:16px}.rt-v2 .top-0{top:0px}.rt-v2 .top-2\.5{top:10px}.rt-v2 .top-28{top:112px}.rt-v2 .top-3{top:12px}.rt-v2 .top-3\.5{top:14px}.rt-v2 .z-10{z-index:10}.rt-v2 .z-40{z-index:40}.rt-v2 .z-50{z-index:50}.rt-v2 .col-span-2{grid-column:span 2 / span 2}.rt-v2 .col-span-5{grid-column:span 5 / span 5}.rt-v2 .col-span-7{grid-column:span 7 / span 7}.rt-v2 .mx-1{margin-left:4px;margin-right:4px}.rt-v2 .mx-auto{margin-left:auto;margin-right:auto}.rt-v2 .my-1{margin-top:4px;margin-bottom:4px}.rt-v2 .my-4{margin-top:16px;margin-bottom:16px}.rt-v2 .my-auto{margin-top:auto;margin-bottom:auto}.rt-v2 .mb-1{margin-bottom:4px}.rt-v2 .mb-1\.5{margin-bottom:6px}.rt-v2 .mb-2{margin-bottom:8px}.rt-v2 .mb-4{margin-bottom:16px}.rt-v2 .mb-5{margin-bottom:20px}.rt-v2 .mb-6{margin-bottom:24px}.rt-v2 .mb-8{margin-bottom:32px}.rt-v2 .ml-auto{margin-left:auto}.rt-v2 .mr-1{margin-right:4px}.rt-v2 .mt-0\.5{margin-top:2px}.rt-v2 .mt-1{margin-top:4px}.rt-v2 .mt-2{margin-top:8px}.rt-v2 .mt-3{margin-top:12px}.rt-v2 .mt-4{margin-top:16px}.rt-v2 .mt-5{margin-top:20px}.rt-v2 .mt-6{margin-top:24px}.rt-v2 .mt-8{margin-top:32px}.rt-v2 .block{display:block}.rt-v2 .inline-block{display:inline-block}.rt-v2 .flex{display:flex}.rt-v2 .inline-flex{display:inline-flex}.rt-v2 .grid{display:grid}.rt-v2 .hidden{display:none}.rt-v2 .aspect-\[16\/10\]{aspect-ratio:16/10}.rt-v2 .h-10{height:40px}.rt-v2 .h-12{height:48px}.rt-v2 .h-14{height:56px}.rt-v2 .h-16{height:64px}.rt-v2 .h-2{height:8px}.rt-v2 .h-3{height:12px}.rt-v2 .h-3\.5{height:14px}.rt-v2 .h-4{height:16px}.rt-v2 .h-5{height:20px}.rt-v2 .h-6{height:24px}.rt-v2 .h-8{height:32px}.rt-v2 .h-9{height:36px}.rt-v2 .h-\[2px\]{height:2px}.rt-v2 .h-\[42px\]{height:42px}.rt-v2 .h-full{height:100%}.rt-v2 .max-h-\[88vh\]{max-height:88vh}.rt-v2 .min-h-\[124px\]{min-height:124px}.rt-v2 .min-h-\[210px\]{min-height:210px}.rt-v2 .min-h-\[260px\]{min-height:260px}.rt-v2 .min-h-\[75vh\]{min-height:75vh}.rt-v2 .w-10{width:40px}.rt-v2 .w-12{width:48px}.rt-v2 .w-14{width:56px}.rt-v2 .w-16{width:64px}.rt-v2 .w-2{width:8px}.rt-v2 .w-3{width:12px}.rt-v2 .w-3\.5{width:14px}.rt-v2 .w-4{width:16px}.rt-v2 .w-5{width:20px}.rt-v2 .w-6{width:24px}.rt-v2 .w-8{width:32px}.rt-v2 .w-9{width:36px}.rt-v2 .w-full{width:100%}.rt-v2 .max-w-2xl{max-width:672px}.rt-v2 .max-w-7xl{max-width:1280px}.rt-v2 .max-w-\[140px\]{max-width:140px}.rt-v2 .max-w-xl{max-width:576px}.rt-v2 .flex-1{flex:1 1 0%}.rt-v2 .shrink-0{flex-shrink:0}@keyframes pulse{50%{opacity:.5}}.rt-v2 .animate-pulse{animation:pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite}.rt-v2 .cursor-pointer{cursor:pointer}.rt-v2 .grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.rt-v2 .grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .flex-col{flex-direction:column}.rt-v2 .flex-wrap{flex-wrap:wrap}.rt-v2 .items-start{align-items:flex-start}.rt-v2 .items-end{align-items:flex-end}.rt-v2 .items-center{align-items:center}.rt-v2 .items-baseline{align-items:baseline}.rt-v2 .items-stretch{align-items:stretch}.rt-v2 .justify-center{justify-content:center}.rt-v2 .justify-between{justify-content:space-between}.rt-v2 .gap-1{gap:4px}.rt-v2 .gap-1\.5{gap:6px}.rt-v2 .gap-2{gap:8px}.rt-v2 .gap-2\.5{gap:10px}.rt-v2 .gap-3{gap:12px}.rt-v2 .gap-3\.5{gap:14px}.rt-v2 .gap-4{gap:16px}.rt-v2 .gap-5{gap:20px}.rt-v2 .gap-6{gap:24px}.rt-v2 .gap-7{gap:28px}.rt-v2 .gap-8{gap:32px}.rt-v2 .space-y-1 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(4px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(4px * var(--tw-space-y-reverse))}.rt-v2 .space-y-1\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(6px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(6px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(8px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(8px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(10px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(10px * var(--tw-space-y-reverse))}.rt-v2 .space-y-3 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(12px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(12px * var(--tw-space-y-reverse))}.rt-v2 .space-y-3\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(14px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(14px * var(--tw-space-y-reverse))}.rt-v2 .space-y-4 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(16px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(16px * var(--tw-space-y-reverse))}.rt-v2 .space-y-5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(20px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(20px * var(--tw-space-y-reverse))}.rt-v2 .divide-y > :not([hidden]) ~ :not([hidden]){--tw-divide-y-reverse:0;border-top-width:calc(1px * calc(1 - var(--tw-divide-y-reverse)));border-bottom-width:calc(1px * var(--tw-divide-y-reverse))}.rt-v2 .divide-slate-100 > :not([hidden]) ~ :not([hidden]){--tw-divide-opacity:1;border-color:rgb(241 245 249 / var(--tw-divide-opacity, 1))}.rt-v2 .self-start{align-self:flex-start}.rt-v2 .overflow-hidden{overflow:hidden}.rt-v2 .overflow-x-auto{overflow-x:auto}.rt-v2 .overflow-y-auto{overflow-y:auto}.rt-v2 .rounded{border-radius:4px}.rt-v2 .rounded-2xl{border-radius:16px}.rt-v2 .rounded-3xl{border-radius:24px}.rt-v2 .rounded-full{border-radius:9999px}.rt-v2 .rounded-lg{border-radius:8px}.rt-v2 .rounded-md{border-radius:6px}.rt-v2 .rounded-xl{border-radius:12px}.rt-v2 .border{border-width:1px}.rt-v2 .border-2{border-width:2px}.rt-v2 .border-b{border-bottom-width:1px}.rt-v2 .border-t{border-top-width:1px}.rt-v2 .border-brand-green{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .border-emerald-200{--tw-border-opacity:1;border-color:rgb(201 225 222 / var(--tw-border-opacity, 1))}.rt-v2 .border-emerald-200\/50{border-color:rgb(201 225 222 / 0.5)}.rt-v2 .border-emerald-200\/80{border-color:rgb(201 225 222 / 0.8)}.rt-v2 .border-emerald-500\/40{border-color:rgb(16 185 129 / 0.4)}.rt-v2 .border-orange-200{--tw-border-opacity:1;border-color:rgb(254 215 170 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200\/70{border-color:rgb(226 232 240 / 0.7)}.rt-v2 .border-slate-200\/80{border-color:rgb(226 232 240 / 0.8)}.rt-v2 .border-slate-200\/90{border-color:rgb(226 232 240 / 0.9)}.rt-v2 .border-slate-300{--tw-border-opacity:1;border-color:rgb(203 213 225 / var(--tw-border-opacity, 1))}.rt-v2 .border-white\/15{border-color:rgb(255 255 255 / 0.15)}.rt-v2 .border-white\/20{border-color:rgb(255 255 255 / 0.2)}.rt-v2 .border-white\/25{border-color:rgb(255 255 255 / 0.25)}.rt-v2 .bg-amber-600{--tw-bg-opacity:1;background-color:rgb(229 183 51 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-black\/50{background-color:rgb(0 0 0 / 0.5)}.rt-v2 .bg-blue-700{--tw-bg-opacity:1;background-color:rgb(18 34 38 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-cream{--tw-bg-opacity:1;background-color:rgb(252 251 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-green{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-green\/95{background-color:rgb(49 130 123 / 0.95)}.rt-v2 .bg-brand-greenDark{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-greenLight{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-greenLight\/60{background-color:rgb(238 246 245 / 0.6)}.rt-v2 .bg-brand-greenLight\/70{background-color:rgb(238 246 245 / 0.7)}.rt-v2 .bg-brand-orange{--tw-bg-opacity:1;background-color:rgb(249 115 22 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-orange\/90{background-color:rgb(249 115 22 / 0.9)}.rt-v2 .bg-brand-orange\/95{background-color:rgb(249 115 22 / 0.95)}.rt-v2 .bg-brand-orangeLight{--tw-bg-opacity:1;background-color:rgb(255 247 237 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-100{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-50{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-500{--tw-bg-opacity:1;background-color:rgb(16 185 129 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-red-100{--tw-bg-opacity:1;background-color:rgb(254 226 226 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-red-600{--tw-bg-opacity:1;background-color:rgb(249 115 22 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-sky-900{--tw-bg-opacity:1;background-color:rgb(12 74 110 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-300{--tw-bg-opacity:1;background-color:rgb(203 213 225 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900{--tw-bg-opacity:1;background-color:rgb(15 23 42 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900\/60{background-color:rgb(15 23 42 / 0.6)}.rt-v2 .bg-slate-900\/85{background-color:rgb(15 23 42 / 0.85)}.rt-v2 .bg-slate-900\/90{background-color:rgb(15 23 42 / 0.9)}.rt-v2 .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white\/10{background-color:rgb(255 255 255 / 0.1)}.rt-v2 .bg-white\/15{background-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-white\/95{background-color:rgb(255 255 255 / 0.95)}.rt-v2 .bg-gradient-to-br{background-image:linear-gradient(to bottom right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-r{background-image:linear-gradient(to right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-t{background-image:linear-gradient(to top, var(--tw-gradient-stops))}.rt-v2 .from-brand-greenDark{--tw-gradient-from:#266862 var(--tw-gradient-from-position);--tw-gradient-to:rgb(38 104 98 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-brand-greenDark\/95{--tw-gradient-from:rgb(38 104 98 / 0.95) var(--tw-gradient-from-position);--tw-gradient-to:rgb(38 104 98 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-slate-950\/75{--tw-gradient-from:rgb(2 6 23 / 0.75) var(--tw-gradient-from-position);--tw-gradient-to:rgb(2 6 23 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-slate-950\/85{--tw-gradient-from:rgb(2 6 23 / 0.85) var(--tw-gradient-from-position);--tw-gradient-to:rgb(2 6 23 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .via-brand-green{--tw-gradient-to:rgb(49 130 123 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #31827b var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-brand-green\/80{--tw-gradient-to:rgb(49 130 123 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(49 130 123 / 0.8) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-brand-green\/85{--tw-gradient-to:rgb(49 130 123 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(49 130 123 / 0.85) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/15{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.15) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/20{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.2) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/25{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.25) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .to-brand-forest{--tw-gradient-to:#31827b var(--tw-gradient-to-position)}.rt-v2 .to-brand-greenDark\/75{--tw-gradient-to:rgb(38 104 98 / 0.75) var(--tw-gradient-to-position)}.rt-v2 .to-slate-900\/50{--tw-gradient-to:rgb(15 23 42 / 0.5) var(--tw-gradient-to-position)}.rt-v2 .to-teal-800{--tw-gradient-to:#266862 var(--tw-gradient-to-position)}.rt-v2 .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}.rt-v2 .object-cover{object-fit:cover}.rt-v2 .p-1{padding:4px}.rt-v2 .p-1\.5{padding:6px}.rt-v2 .p-10{padding:40px}.rt-v2 .p-12{padding:48px}.rt-v2 .p-3{padding:12px}.rt-v2 .p-3\.5{padding:14px}.rt-v2 .p-4{padding:16px}.rt-v2 .p-5{padding:20px}.rt-v2 .p-6{padding:24px}.rt-v2 .p-7{padding:28px}.rt-v2 .p-8{padding:32px}.rt-v2 .px-1\.5{padding-left:6px;padding-right:6px}.rt-v2 .px-2{padding-left:8px;padding-right:8px}.rt-v2 .px-2\.5{padding-left:10px;padding-right:10px}.rt-v2 .px-3{padding-left:12px;padding-right:12px}.rt-v2 .px-3\.5{padding-left:14px;padding-right:14px}.rt-v2 .px-4{padding-left:16px;padding-right:16px}.rt-v2 .px-5{padding-left:20px;padding-right:20px}.rt-v2 .px-6{padding-left:24px;padding-right:24px}.rt-v2 .py-0\.5{padding-top:2px;padding-bottom:2px}.rt-v2 .py-1{padding-top:4px;padding-bottom:4px}.rt-v2 .py-1\.5{padding-top:6px;padding-bottom:6px}.rt-v2 .py-12{padding-top:48px;padding-bottom:48px}.rt-v2 .py-2{padding-top:8px;padding-bottom:8px}.rt-v2 .py-2\.5{padding-top:10px;padding-bottom:10px}.rt-v2 .py-3{padding-top:12px;padding-bottom:12px}.rt-v2 .py-3\.5{padding-top:14px;padding-bottom:14px}.rt-v2 .py-8{padding-top:32px;padding-bottom:32px}.rt-v2 .pb-12{padding-bottom:48px}.rt-v2 .pb-14{padding-bottom:56px}.rt-v2 .pb-2\.5{padding-bottom:10px}.rt-v2 .pb-3{padding-bottom:12px}.rt-v2 .pb-8{padding-bottom:32px}.rt-v2 .pt-1{padding-top:4px}.rt-v2 .pt-10{padding-top:40px}.rt-v2 .pt-2{padding-top:8px}.rt-v2 .pt-3{padding-top:12px}.rt-v2 .pt-4{padding-top:16px}.rt-v2 .text-left{text-align:left}.rt-v2 .text-center{text-align:center}.rt-v2 .text-2xl{font-size:24px;line-height:32px}.rt-v2 .text-3xl{font-size:30px;line-height:36px}.rt-v2 .text-\[10px\]{font-size:10px}.rt-v2 .text-\[11px\]{font-size:11px}.rt-v2 .text-base{font-size:16px;line-height:24px}.rt-v2 .text-lg{font-size:18px;line-height:28px}.rt-v2 .text-sm{font-size:14px;line-height:20px}.rt-v2 .text-xl{font-size:20px;line-height:28px}.rt-v2 .text-xs{font-size:12px;line-height:16px}.rt-v2 .font-black{font-weight:900}.rt-v2 .font-bold{font-weight:700}.rt-v2 .font-extrabold{font-weight:800}.rt-v2 .font-medium{font-weight:500}.rt-v2 .font-semibold{font-weight:600}.rt-v2 .uppercase{text-transform:uppercase}.rt-v2 .leading-\[1\.15\]{line-height:1.15}.rt-v2 .leading-relaxed{line-height:1.625}.rt-v2 .leading-snug{line-height:1.375}.rt-v2 .leading-tight{line-height:1.25}.rt-v2 .tracking-tight{letter-spacing:-0.025em}.rt-v2 .tracking-wide{letter-spacing:0.025em}.rt-v2 .tracking-wider{letter-spacing:0.05em}.rt-v2 .tracking-widest{letter-spacing:0.1em}.rt-v2 .text-amber-200{--tw-text-opacity:1;color:rgb(253 248 231 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-300{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-500{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-brand-green{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .text-brand-orange{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-100{--tw-text-opacity:1;color:rgb(238 246 245 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-200{--tw-text-opacity:1;color:rgb(201 225 222 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-300{--tw-text-opacity:1;color:rgb(110 231 183 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-50\/95{color:rgb(238 246 245 / 0.95)}.rt-v2 .text-orange-100{--tw-text-opacity:1;color:rgb(255 237 213 / var(--tw-text-opacity, 1))}.rt-v2 .text-red-700{--tw-text-opacity:1;color:rgb(234 88 12 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-900{--tw-text-opacity:1;color:rgb(15 23 42 / var(--tw-text-opacity, 1))}.rt-v2 .text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .line-through{-webkit-text-decoration-line:line-through;text-decoration-line:line-through}.rt-v2 .accent-brand-green{accent-color:#31827b}.rt-v2 .opacity-20{opacity:0.2}.rt-v2 .opacity-35{opacity:0.35}.rt-v2 .opacity-40{opacity:0.4}.rt-v2 .mix-blend-luminosity{mix-blend-mode:luminosity}.rt-v2 .shadow{--tw-shadow:0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color), 0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-lg{--tw-shadow:0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color), 0 4px 6px -4px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-md{--tw-shadow:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-sm{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-xl{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .backdrop-blur{--tw-backdrop-blur:blur(8px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .duration-300{transition-duration:300ms}.rt-v2 .duration-500{transition-duration:500ms}.rt-v2 .hover\:bg-brand-green:hover{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-greenDark:hover{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-orange:hover{--tw-bg-opacity:1;background-color:rgb(249 115 22 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-orangeHover:hover{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-emerald-100:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-100:hover{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200:hover{--tw-bg-opacity:1;background-color:rgb(226 232 240 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-50:hover{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-50\/70:hover{background-color:rgb(248 250 252 / 0.7)}.rt-v2 .hover\:bg-white\/70:hover{background-color:rgb(255 255 255 / 0.7)}.rt-v2 .hover\:text-brand-green:hover{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-slate-900:hover{--tw-text-opacity:1;color:rgb(15 23 42 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:underline:hover{-webkit-text-decoration-line:underline;text-decoration-line:underline}.rt-v2 .hover\:shadow-md:hover{--tw-shadow:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .hover\:shadow-xl:hover{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .focus\:border-brand-green:focus{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.rt-v2 .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.rt-v2 .focus\:ring-amber-300:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(252 211 77 / var(--tw-ring-opacity, 1))}.rt-v2 .active\:scale-\[0\.99\]:active{--tw-scale-x:0.99;--tw-scale-y:0.99;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .disabled\:bg-slate-100:disabled{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .disabled\:text-slate-400:disabled{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .group:hover .group-hover\:scale-105{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .group:hover .group-hover\:bg-brand-greenDark{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}@media (min-width: 640px){.rt-v2 .sm\:col-span-1{grid-column:span 1 / span 1}.rt-v2 .sm\:block{display:block}.rt-v2 .sm\:inline{display:inline}.rt-v2 .sm\:min-h-\[147px\]{min-height:147px}.rt-v2 .sm\:min-h-\[310px\]{min-height:310px}.rt-v2 .sm\:w-auto{width:auto}.rt-v2 .sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .sm\:flex-row{flex-direction:row}.rt-v2 .sm\:items-center{align-items:center}.rt-v2 .sm\:justify-center{justify-content:center}.rt-v2 .sm\:gap-4{gap:16px}.rt-v2 .sm\:p-10{padding:40px}.rt-v2 .sm\:p-6{padding:24px}.rt-v2 .sm\:p-8{padding:32px}.rt-v2 .sm\:px-4{padding-left:16px;padding-right:16px}.rt-v2 .sm\:px-6{padding-left:24px;padding-right:24px}.rt-v2 .sm\:text-2xl{font-size:24px;line-height:32px}.rt-v2 .sm\:text-3xl{font-size:30px;line-height:36px}.rt-v2 .sm\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .sm\:text-base{font-size:16px;line-height:24px}.rt-v2 .sm\:text-lg{font-size:18px;line-height:28px}.rt-v2 .sm\:text-sm{font-size:14px;line-height:20px}.rt-v2 .sm\:text-xl{font-size:20px;line-height:28px}.rt-v2 .sm\:text-xs{font-size:12px;line-height:16px}}@media (min-width: 768px){.rt-v2 .md\:col-span-2{grid-column:span 2 / span 2}.rt-v2 .md\:col-span-3{grid-column:span 3 / span 3}.rt-v2 .md\:col-span-4{grid-column:span 4 / span 4}.rt-v2 .md\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .md\:col-span-8{grid-column:span 8 / span 8}.rt-v2 .md\:inline{display:inline}.rt-v2 .md\:inline-flex{display:inline-flex}.rt-v2 .md\:h-11{height:44px}.rt-v2 .md\:h-20{height:80px}.rt-v2 .md\:w-11{width:44px}.rt-v2 .md\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .md\:flex-row{flex-direction:row}.rt-v2 .md\:items-end{align-items:flex-end}.rt-v2 .md\:items-center{align-items:center}.rt-v2 .md\:self-auto{align-self:auto}.rt-v2 .md\:py-16{padding-top:64px;padding-bottom:64px}.rt-v2 .md\:pb-16{padding-bottom:64px}.rt-v2 .md\:pt-14{padding-top:56px}.rt-v2 .md\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .md\:text-xl{font-size:20px;line-height:28px}}@media (min-width: 1024px){.rt-v2 .lg\:col-span-2{grid-column:span 2 / span 2}.rt-v2 .lg\:col-span-3{grid-column:span 3 / span 3}.rt-v2 .lg\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .lg\:col-span-6{grid-column:span 6 / span 6}.rt-v2 .lg\:col-span-7{grid-column:span 7 / span 7}.rt-v2 .lg\:col-span-9{grid-column:span 9 / span 9}.rt-v2 .lg\:flex{display:flex}.rt-v2 .lg\:hidden{display:none}.rt-v2 .lg\:w-1\/3{width:33.333333%}.rt-v2 .lg\:w-1\/4{width:25%}.rt-v2 .lg\:w-2\/5{width:40%}.rt-v2 .lg\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.rt-v2 .lg\:flex-row{flex-direction:row}.rt-v2 .lg\:flex-col{flex-direction:column}.rt-v2 .lg\:items-end{align-items:flex-end}.rt-v2 .lg\:items-center{align-items:center}.rt-v2 .lg\:justify-end{justify-content:flex-end}.rt-v2 .lg\:gap-10{gap:40px}.rt-v2 .lg\:text-right{text-align:right}.rt-v2 .lg\:text-\[42px\]{font-size:42px}}@media (min-width: 1280px){.rt-v2 .xl\:inline{display:inline}}.rt-v2{
      font-family: 'Be Vietnam Pro', sans-serif;
      background-color: #fcfbf9;
      color: #0F172A;
    }.rt-v2 .no-scrollbar::-webkit-scrollbar{
      display: none;
    }.rt-v2 .no-scrollbar{
      -ms-overflow-style: none;
      scrollbar-width: none;
    }@keyframes fadeIn{from{ opacity: 0; transform: translateY(8px); }to{ opacity: 1; transform: translateY(0); }}.rt-v2 .animate-fade-in{
      animation: fadeIn 0.25s ease-out forwards;
    }.rt-v2 *, .rt-v2 ::before, .rt-v2 ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 ::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 *, .rt-v2 ::after, .rt-v2 ::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}.rt-v2 ::after, .rt-v2 ::before{--tw-content:''}.rt-v2, .rt-v2{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:"Be Vietnam Pro", sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}.rt-v2{margin:0;line-height:inherit}.rt-v2 hr{height:0;color:inherit;border-top-width:1px}.rt-v2 abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6{font-size:inherit;font-weight:inherit}.rt-v2 a{color:inherit;text-decoration:inherit}.rt-v2 b, .rt-v2 strong{font-weight:bolder}.rt-v2 code, .rt-v2 kbd, .rt-v2 pre, .rt-v2 samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}.rt-v2 small{font-size:80%}.rt-v2 sub, .rt-v2 sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}.rt-v2 sub{bottom:-.25em}.rt-v2 sup{top:-.5em}.rt-v2 table{text-indent:0;border-color:inherit;border-collapse:collapse}.rt-v2 button, .rt-v2 input, .rt-v2 optgroup, .rt-v2 select, .rt-v2 textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}.rt-v2 button, .rt-v2 select{text-transform:none}.rt-v2 button, .rt-v2 input:where([type=button]), .rt-v2 input:where([type=reset]), .rt-v2 input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}.rt-v2 :-moz-focusring{outline:auto}.rt-v2 :-moz-ui-invalid{box-shadow:none}.rt-v2 progress{vertical-align:baseline}.rt-v2 ::-webkit-inner-spin-button, .rt-v2 ::-webkit-outer-spin-button{height:auto}.rt-v2 [type=search]{-webkit-appearance:textfield;outline-offset:-2px}.rt-v2 ::-webkit-search-decoration{-webkit-appearance:none}.rt-v2 ::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}.rt-v2 summary{display:list-item}.rt-v2 blockquote, .rt-v2 dd, .rt-v2 dl, .rt-v2 figure, .rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6, .rt-v2 hr, .rt-v2 p, .rt-v2 pre{margin:0}.rt-v2 fieldset{margin:0;padding:0}.rt-v2 legend{padding:0}.rt-v2 menu, .rt-v2 ol, .rt-v2 ul{list-style:none;margin:0;padding:0}.rt-v2 dialog{padding:0}.rt-v2 textarea{resize:vertical}.rt-v2 input::placeholder, .rt-v2 textarea::placeholder{opacity:1;color:#9ca3af}.rt-v2 [role=button], .rt-v2 button{cursor:pointer}.rt-v2 :disabled{cursor:default}.rt-v2 audio, .rt-v2 canvas, .rt-v2 embed, .rt-v2 iframe, .rt-v2 img, .rt-v2 object, .rt-v2 svg, .rt-v2 video{display:block;vertical-align:middle}.rt-v2 img, .rt-v2 video{max-width:100%;height:auto}.rt-v2 [hidden]:where(:not([hidden=until-found])){display:none}.rt-v2 .fixed{position:fixed}.rt-v2 .absolute{position:absolute}.rt-v2 .relative{position:relative}.rt-v2 .sticky{position:sticky}.rt-v2 .inset-0{inset:0px}.rt-v2 .top-0{top:0px}.rt-v2 .bottom-2\.5{bottom:10px}.rt-v2 .bottom-3\.5{bottom:14px}.rt-v2 .left-2\.5{left:10px}.rt-v2 .left-3{left:12px}.rt-v2 .left-3\.5{left:14px}.rt-v2 .left-4{left:16px}.rt-v2 .right-2\.5{right:10px}.rt-v2 .right-3\.5{right:14px}.rt-v2 .right-4{right:16px}.rt-v2 .top-2\.5{top:10px}.rt-v2 .top-3{top:12px}.rt-v2 .top-3\.5{top:14px}.rt-v2 .z-40{z-index:40}.rt-v2 .z-50{z-index:50}.rt-v2 .z-10{z-index:10}.rt-v2 .col-span-2{grid-column:span 2 / span 2}.rt-v2 .col-span-5{grid-column:span 5 / span 5}.rt-v2 .col-span-7{grid-column:span 7 / span 7}.rt-v2 .mx-auto{margin-left:auto;margin-right:auto}.rt-v2 .my-auto{margin-top:auto;margin-bottom:auto}.rt-v2 .my-4{margin-top:16px;margin-bottom:16px}.rt-v2 .ml-auto{margin-left:auto}.rt-v2 .mb-1{margin-bottom:4px}.rt-v2 .mb-4{margin-bottom:16px}.rt-v2 .mb-5{margin-bottom:20px}.rt-v2 .mb-6{margin-bottom:24px}.rt-v2 .mb-8{margin-bottom:32px}.rt-v2 .mt-0\.5{margin-top:2px}.rt-v2 .mt-1{margin-top:4px}.rt-v2 .mt-4{margin-top:16px}.rt-v2 .mt-6{margin-top:24px}.rt-v2 .mt-8{margin-top:32px}.rt-v2 .block{display:block}.rt-v2 .inline-block{display:inline-block}.rt-v2 .flex{display:flex}.rt-v2 .inline-flex{display:inline-flex}.rt-v2 .grid{display:grid}.rt-v2 .hidden{display:none}.rt-v2 .aspect-\[16\/10\]{aspect-ratio:16/10}.rt-v2 .h-10{height:40px}.rt-v2 .h-16{height:64px}.rt-v2 .h-2{height:8px}.rt-v2 .h-3\.5{height:14px}.rt-v2 .h-4{height:16px}.rt-v2 .h-6{height:24px}.rt-v2 .h-5{height:20px}.rt-v2 .h-8{height:32px}.rt-v2 .h-\[42px\]{height:42px}.rt-v2 .h-full{height:100%}.rt-v2 .min-h-\[75vh\]{min-height:75vh}.rt-v2 .min-h-\[124px\]{min-height:124px}.rt-v2 .min-h-\[260px\]{min-height:260px}.rt-v2 .w-10{width:40px}.rt-v2 .w-2{width:8px}.rt-v2 .w-3\.5{width:14px}.rt-v2 .w-4{width:16px}.rt-v2 .w-6{width:24px}.rt-v2 .w-full{width:100%}.rt-v2 .w-5{width:20px}.rt-v2 .w-8{width:32px}.rt-v2 .max-w-7xl{max-width:1280px}.rt-v2 .max-w-xl{max-width:576px}.rt-v2 .max-w-2xl{max-width:672px}.rt-v2 .flex-1{flex:1 1 0%}.rt-v2 .shrink-0{flex-shrink:0}@keyframes pulse{50%{opacity:.5}}.rt-v2 .animate-pulse{animation:pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite}.rt-v2 .cursor-pointer{cursor:pointer}.rt-v2 .grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.rt-v2 .grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .flex-col{flex-direction:column}.rt-v2 .flex-wrap{flex-wrap:wrap}.rt-v2 .items-start{align-items:flex-start}.rt-v2 .items-end{align-items:flex-end}.rt-v2 .items-center{align-items:center}.rt-v2 .items-baseline{align-items:baseline}.rt-v2 .items-stretch{align-items:stretch}.rt-v2 .justify-center{justify-content:center}.rt-v2 .justify-between{justify-content:space-between}.rt-v2 .gap-1\.5{gap:6px}.rt-v2 .gap-2{gap:8px}.rt-v2 .gap-2\.5{gap:10px}.rt-v2 .gap-3{gap:12px}.rt-v2 .gap-4{gap:16px}.rt-v2 .gap-7{gap:28px}.rt-v2 .gap-8{gap:32px}.rt-v2 .space-y-2 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(8px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(8px * var(--tw-space-y-reverse))}.rt-v2 .space-y-4 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(16px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(16px * var(--tw-space-y-reverse))}.rt-v2 .space-y-5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(20px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(20px * var(--tw-space-y-reverse))}.rt-v2 .self-start{align-self:flex-start}.rt-v2 .overflow-hidden{overflow:hidden}.rt-v2 .overflow-x-auto{overflow-x:auto}.rt-v2 .overflow-y-auto{overflow-y:auto}.rt-v2 .rounded{border-radius:4px}.rt-v2 .rounded-2xl{border-radius:16px}.rt-v2 .rounded-full{border-radius:9999px}.rt-v2 .rounded-lg{border-radius:8px}.rt-v2 .rounded-xl{border-radius:12px}.rt-v2 .rounded-3xl{border-radius:24px}.rt-v2 .rounded-md{border-radius:6px}.rt-v2 .border{border-width:1px}.rt-v2 .border-2{border-width:2px}.rt-v2 .border-b{border-bottom-width:1px}.rt-v2 .border-t{border-top-width:1px}.rt-v2 .border-emerald-200{--tw-border-opacity:1;border-color:rgb(201 225 222 / var(--tw-border-opacity, 1))}.rt-v2 .border-emerald-500\/40{border-color:rgb(16 185 129 / 0.4)}.rt-v2 .border-orange-200{--tw-border-opacity:1;border-color:rgb(254 215 170 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200\/80{border-color:rgb(226 232 240 / 0.8)}.rt-v2 .border-emerald-200\/50{border-color:rgb(201 225 222 / 0.5)}.rt-v2 .border-slate-200\/70{border-color:rgb(226 232 240 / 0.7)}.rt-v2 .border-slate-200\/90{border-color:rgb(226 232 240 / 0.9)}.rt-v2 .border-slate-300{--tw-border-opacity:1;border-color:rgb(203 213 225 / var(--tw-border-opacity, 1))}.rt-v2 .border-white\/15{border-color:rgb(255 255 255 / 0.15)}.rt-v2 .border-white\/25{border-color:rgb(255 255 255 / 0.25)}.rt-v2 .bg-brand-green{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-greenDark{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-greenLight{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-orange{--tw-bg-opacity:1;background-color:rgb(249 115 22 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-orangeLight{--tw-bg-opacity:1;background-color:rgb(255 247 237 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-500{--tw-bg-opacity:1;background-color:rgb(16 185 129 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900\/60{background-color:rgb(15 23 42 / 0.6)}.rt-v2 .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white\/95{background-color:rgb(255 255 255 / 0.95)}.rt-v2 .bg-black\/50{background-color:rgb(0 0 0 / 0.5)}.rt-v2 .bg-brand-cream{--tw-bg-opacity:1;background-color:rgb(252 251 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-green\/95{background-color:rgb(49 130 123 / 0.95)}.rt-v2 .bg-brand-orange\/90{background-color:rgb(249 115 22 / 0.9)}.rt-v2 .bg-brand-orange\/95{background-color:rgb(249 115 22 / 0.95)}.rt-v2 .bg-red-100{--tw-bg-opacity:1;background-color:rgb(254 226 226 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900\/90{background-color:rgb(15 23 42 / 0.9)}.rt-v2 .bg-white\/10{background-color:rgb(255 255 255 / 0.1)}.rt-v2 .bg-white\/15{background-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-gradient-to-br{background-image:linear-gradient(to bottom right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-r{background-image:linear-gradient(to right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-t{background-image:linear-gradient(to top, var(--tw-gradient-stops))}.rt-v2 .from-brand-greenDark{--tw-gradient-from:#266862 var(--tw-gradient-from-position);--tw-gradient-to:rgb(38 104 98 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-brand-greenDark\/95{--tw-gradient-from:rgb(38 104 98 / 0.95) var(--tw-gradient-from-position);--tw-gradient-to:rgb(38 104 98 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-slate-950\/75{--tw-gradient-from:rgb(2 6 23 / 0.75) var(--tw-gradient-from-position);--tw-gradient-to:rgb(2 6 23 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-slate-950\/85{--tw-gradient-from:rgb(2 6 23 / 0.85) var(--tw-gradient-from-position);--tw-gradient-to:rgb(2 6 23 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .via-brand-green{--tw-gradient-to:rgb(49 130 123 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #31827b var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-brand-green\/85{--tw-gradient-to:rgb(49 130 123 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(49 130 123 / 0.85) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/15{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.15) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/20{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.2) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .via-slate-900\/25{--tw-gradient-to:rgb(15 23 42 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), rgb(15 23 42 / 0.25) var(--tw-gradient-via-position), var(--tw-gradient-to)}.rt-v2 .to-brand-forest{--tw-gradient-to:#31827b var(--tw-gradient-to-position)}.rt-v2 .to-brand-greenDark\/75{--tw-gradient-to:rgb(38 104 98 / 0.75) var(--tw-gradient-to-position)}.rt-v2 .to-teal-800{--tw-gradient-to:#266862 var(--tw-gradient-to-position)}.rt-v2 .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}.rt-v2 .object-cover{object-fit:cover}.rt-v2 .p-1\.5{padding:6px}.rt-v2 .p-4{padding:16px}.rt-v2 .p-3{padding:12px}.rt-v2 .p-6{padding:24px}.rt-v2 .px-1\.5{padding-left:6px;padding-right:6px}.rt-v2 .px-2\.5{padding-left:10px;padding-right:10px}.rt-v2 .px-3{padding-left:12px;padding-right:12px}.rt-v2 .px-3\.5{padding-left:14px;padding-right:14px}.rt-v2 .px-4{padding-left:16px;padding-right:16px}.rt-v2 .py-0\.5{padding-top:2px;padding-bottom:2px}.rt-v2 .py-1{padding-top:4px;padding-bottom:4px}.rt-v2 .py-1\.5{padding-top:6px;padding-bottom:6px}.rt-v2 .py-2{padding-top:8px;padding-bottom:8px}.rt-v2 .py-2\.5{padding-top:10px;padding-bottom:10px}.rt-v2 .px-2{padding-left:8px;padding-right:8px}.rt-v2 .px-5{padding-left:20px;padding-right:20px}.rt-v2 .py-12{padding-top:48px;padding-bottom:48px}.rt-v2 .py-3\.5{padding-top:14px;padding-bottom:14px}.rt-v2 .pb-2\.5{padding-bottom:10px}.rt-v2 .pt-1{padding-top:4px}.rt-v2 .pb-12{padding-bottom:48px}.rt-v2 .pb-14{padding-bottom:56px}.rt-v2 .pb-3{padding-bottom:12px}.rt-v2 .pb-8{padding-bottom:32px}.rt-v2 .pt-10{padding-top:40px}.rt-v2 .pt-2{padding-top:8px}.rt-v2 .pt-4{padding-top:16px}.rt-v2 .text-left{text-align:left}.rt-v2 .text-center{text-align:center}.rt-v2 .text-\[10px\]{font-size:10px}.rt-v2 .text-\[11px\]{font-size:11px}.rt-v2 .text-lg{font-size:18px;line-height:28px}.rt-v2 .text-sm{font-size:14px;line-height:20px}.rt-v2 .text-xs{font-size:12px;line-height:16px}.rt-v2 .text-2xl{font-size:24px;line-height:32px}.rt-v2 .text-3xl{font-size:30px;line-height:36px}.rt-v2 .text-base{font-size:16px;line-height:24px}.rt-v2 .text-xl{font-size:20px;line-height:28px}.rt-v2 .font-bold{font-weight:700}.rt-v2 .font-extrabold{font-weight:800}.rt-v2 .font-medium{font-weight:500}.rt-v2 .font-semibold{font-weight:600}.rt-v2 .font-black{font-weight:900}.rt-v2 .uppercase{text-transform:uppercase}.rt-v2 .leading-tight{line-height:1.25}.rt-v2 .leading-\[1\.15\]{line-height:1.15}.rt-v2 .leading-relaxed{line-height:1.625}.rt-v2 .leading-snug{line-height:1.375}.rt-v2 .tracking-tight{letter-spacing:-0.025em}.rt-v2 .tracking-wide{letter-spacing:0.025em}.rt-v2 .tracking-wider{letter-spacing:0.05em}.rt-v2 .text-amber-300{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-brand-green{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .text-brand-orange{--tw-text-opacity:1;color:rgb(249 115 22 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-100{--tw-text-opacity:1;color:rgb(238 246 245 / var(--tw-text-opacity, 1))}.rt-v2 .text-orange-100{--tw-text-opacity:1;color:rgb(255 237 213 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85 / var(--tw-text-opacity, 1))}.rt-v2 .text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-200{--tw-text-opacity:1;color:rgb(201 225 222 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-300{--tw-text-opacity:1;color:rgb(110 231 183 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-50\/95{color:rgb(238 246 245 / 0.95)}.rt-v2 .text-red-700{--tw-text-opacity:1;color:rgb(234 88 12 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-900{--tw-text-opacity:1;color:rgb(15 23 42 / var(--tw-text-opacity, 1))}.rt-v2 .line-through{-webkit-text-decoration-line:line-through;text-decoration-line:line-through}.rt-v2 .antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.rt-v2 .opacity-20{opacity:0.2}.rt-v2 .mix-blend-luminosity{mix-blend-mode:luminosity}.rt-v2 .shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-sm{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow{--tw-shadow:0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color), 0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-lg{--tw-shadow:0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color), 0 4px 6px -4px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-xl{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .backdrop-blur{--tw-backdrop-blur:blur(8px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .duration-300{transition-duration:300ms}.rt-v2 .duration-500{transition-duration:500ms}.rt-v2 .selection\:bg-brand-green *::selection{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .selection\:bg-brand-green::selection{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:bg-brand-orangeHover:hover{--tw-bg-opacity:1;background-color:rgb(234 88 12 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-emerald-100:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-greenDark:hover{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-orange:hover{--tw-bg-opacity:1;background-color:rgb(249 115 22 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200:hover{--tw-bg-opacity:1;background-color:rgb(226 232 240 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-50:hover{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-white\/70:hover{background-color:rgb(255 255 255 / 0.7)}.rt-v2 .hover\:text-brand-green:hover{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:shadow-xl:hover{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .focus\:border-brand-green:focus{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.rt-v2 .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.rt-v2 .focus\:ring-amber-300:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(252 211 77 / var(--tw-ring-opacity, 1))}.rt-v2 .active\:scale-\[0\.99\]:active{--tw-scale-x:0.99;--tw-scale-y:0.99;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .group:hover .group-hover\:scale-105{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .group:hover .group-hover\:bg-brand-greenDark{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}@media (min-width: 640px){.rt-v2 .sm\:col-span-1{grid-column:span 1 / span 1}.rt-v2 .sm\:block{display:block}.rt-v2 .sm\:inline{display:inline}.rt-v2 .sm\:min-h-\[147px\]{min-height:147px}.rt-v2 .sm\:min-h-\[310px\]{min-height:310px}.rt-v2 .sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .sm\:gap-4{gap:16px}.rt-v2 .sm\:p-10{padding:40px}.rt-v2 .sm\:p-6{padding:24px}.rt-v2 .sm\:p-8{padding:32px}.rt-v2 .sm\:px-4{padding-left:16px;padding-right:16px}.rt-v2 .sm\:px-6{padding-left:24px;padding-right:24px}.rt-v2 .sm\:text-sm{font-size:14px;line-height:20px}.rt-v2 .sm\:text-2xl{font-size:24px;line-height:32px}.rt-v2 .sm\:text-3xl{font-size:30px;line-height:36px}.rt-v2 .sm\:text-4xl{font-size:36px;line-height:40px}.rt-v2 .sm\:text-base{font-size:16px;line-height:24px}.rt-v2 .sm\:text-lg{font-size:18px;line-height:28px}.rt-v2 .sm\:text-xs{font-size:12px;line-height:16px}}@media (min-width: 768px){.rt-v2 .md\:col-span-3{grid-column:span 3 / span 3}.rt-v2 .md\:col-span-4{grid-column:span 4 / span 4}.rt-v2 .md\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .md\:inline{display:inline}.rt-v2 .md\:inline-flex{display:inline-flex}.rt-v2 .md\:h-11{height:44px}.rt-v2 .md\:h-20{height:80px}.rt-v2 .md\:w-11{width:44px}.rt-v2 .md\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .md\:flex-row{flex-direction:row}.rt-v2 .md\:items-end{align-items:flex-end}.rt-v2 .md\:self-auto{align-self:auto}.rt-v2 .md\:py-16{padding-top:64px;padding-bottom:64px}.rt-v2 .md\:pb-16{padding-bottom:64px}.rt-v2 .md\:pt-14{padding-top:56px}.rt-v2 .md\:text-xl{font-size:20px;line-height:28px}.rt-v2 .md\:text-4xl{font-size:36px;line-height:40px}}@media (min-width: 1024px){.rt-v2 .lg\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .lg\:col-span-6{grid-column:span 6 / span 6}.rt-v2 .lg\:col-span-7{grid-column:span 7 / span 7}.rt-v2 .lg\:flex{display:flex}.rt-v2 .lg\:hidden{display:none}.rt-v2 .lg\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.rt-v2 .lg\:gap-10{gap:40px}.rt-v2 .lg\:text-\[42px\]{font-size:42px}}@media (min-width: 1280px){.rt-v2 .xl\:inline{display:inline}}
.rt-v2 > div.bg-rooty-ocean:first-child, .rt-v2 > div:first-child.text-xs, .rt-v2 #navbar, .rt-v2 .rt-site-footer,.rt-v2 > .fixed.bottom-5.right-5, .rt-v2 > header > div:first-child.bg-brand-green,.rt-v2 button[onclick^="openBannerMediaModal"], .rt-v2 .btn-hero-video, .rt-v2 .site-header, .rt-v2 #mobile-drawer { display: none !important; }
.rt-v2 > header.sticky { position: relative; z-index: 5; }
.rt-v2 { font-family: "Be Vietnam Pro", system-ui, sans-serif; }
.rt-v2 :is(button, input, select, textarea) { font-family: inherit; }
.rt-v2 #appContent section:has(button[onclick^="openComboBookingModal"]) { display: none !important; }
/* Thanh tìm kiếm dùng chung (unified-search.js): 4 cột desktop · 2 cột tablet · 1 cột điện thoại */
.rt-usb-cu { display: none !important; }
.rt-usb {
  display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.3fr) auto; gap: 10px; align-items: end;
  font-family: 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-align: left;
}
.rt-usb-o { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.rt-usb-o label { font-size: 11.5px; font-weight: 700; color: #475569; letter-spacing: .01em; }
.rt-usb-o label span { color: #F59E0B; }
.rt-usb-o :is(select, input) {
  width: 100%; height: 40px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 0 12px;
  font: 500 13px/1.2 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-overflow: ellipsis; margin: 0; box-shadow: none;
}
.rt-usb-o select { appearance: none; -webkit-appearance: none; padding-right: 30px; cursor: pointer;
  background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 20 20' fill='none' stroke='%2332685b' stroke-width='2.4'%3E%3Cpath d='M5 7.5l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 11px center; }
.rt-usb-o :is(select, input):focus { outline: none; border-color: #0D9488; box-shadow: 0 0 0 3px rgba(50, 104, 91, .25); }
.rt-usb .rt-usb-nut {
  height: 40px; padding: 0 18px; border: 0; border-radius: 10px; background: var(--usb-nut, #0D9488) !important; color: #fff !important; cursor: pointer;
  font: 800 13.5px/1 'Be Vietnam Pro', system-ui, sans-serif; white-space: nowrap; transition: filter .2s, transform .2s;
  box-shadow: 0 8px 18px -8px var(--usb-nut, #0D9488);
}
.rt-usb-nut:hover { filter: brightness(.92); transform: translateY(-1px); }
.rt-usb-nut:focus-visible { outline: 3px solid #F59E0B; outline-offset: 2px; }
@media (max-width: 1023px) { .rt-usb { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
@media (max-width: 640px) {
  .rt-usb { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  .rt-usb-nut { width: 100%; }
}
/* Bộ lọc của mẫu bên dưới trùng với thanh dùng chung → ẩn (thanh mới điều khiển chúng); Combo bỏ cả thanh «Chọn nhanh khách sạn» (chị Hân 11/12/2026) */
#tour-filters, #tour-catalog-filters, #combo-catalog-filters { display: none !important; }
/* khung trắng chứa thanh: gọn hơn */
.rt-banner-1.rt-b1-ngoai .rt-b1-search { padding: 12px 16px; border-radius: 18px; }
/* Menu xổ «Tour trọn gói» / «Combo Phú Quốc»: 3 Ngày 2 Đêm · 4 Ngày 3 Đêm (?thoi-luong=…, URL gốc giữ nguyên) */
.rt-hdr .rt-menu-xo { position: relative; display: flex; align-items: center; }
.rt-hdr .rt-menu-xo > a::after { content: ' ▾'; font-size: 10px; color: #64748b; }
.rt-hdr .rt-menu-con {
  position: absolute; top: 100%; left: -12px; min-width: 190px; padding: 8px; margin-top: 10px; background: #fff; border: 1px solid #e2e8f0;
  border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15, 23, 42, .22); display: none; flex-direction: column; z-index: 60;
}
.rt-hdr .rt-menu-con::before { content: ''; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
.rt-hdr .rt-menu-xo:is(:hover, :focus-within) .rt-menu-con { display: flex; }
.rt-hdr .desktop-menu .rt-menu-con a { padding: 9px 12px; border-radius: 10px; font-size: 13px; font-weight: 600; }
.rt-hdr .desktop-menu .rt-menu-con a:hover { background: #e6f6f4; color: #0D9488; }
.rt-hdr .mobile-nav-list a.rt-nav-con { padding-left: 34px; font-size: 13px; font-weight: 600; color: #475569; }
/* Banner danh mục (Tour trong ngày, Tour trọn gói, Combo, Vé, Dịch vụ): nền xanh #275b4f theo mẫu chị Hân gửi 11/12/2026 (thay nền tối #122226) */
.rt-banner-1:not(.rt-b1-ngoai) { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="bg-gradient-to"][class*="from-brand-greenDark"] { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="from-brand-greenDark"] > div.absolute[class*="from-brand-greenDark"] { background: linear-gradient(to right, rgba(39, 91, 79, .96), rgba(39, 91, 79, .88), rgba(40, 93, 81, .6)) !important; }
/* Dòng chữ tuyến điểm trên thẻ tour/combo (in hoa): luôn xanh ngọc trầm #31827b (bộ màu 11/12/2026) */
.rt-v2 .card-meta, .rt-v2 .card-meta.accent { color: #31827b !important; }
/* Trang Dịch vụ: khung tìm nằm đè mép dưới banner như các trang danh mục (unified-search.js) */
.rt-v2 .rt-dv-ngoai { position: relative; z-index: 15; max-width: 1280px; margin: -34px auto 0; padding: 0 16px; }
@media (min-width: 640px) { .rt-v2 .rt-dv-ngoai { padding: 0 24px; } }
@media (max-width: 640px) { .rt-v2 .rt-dv-ngoai { margin-top: -26px; padding: 0 12px; } }
/* Khung tìm Dịch vụ gọn lại (chị Hân 11/12/2026): bớt khoảng đệm, ô cao 40px, chữ 13px như thanh tìm các trang khác */
.rt-v2 .rt-dv-ngoai > div { padding: 12px 16px !important; border-radius: 18px !important; }
.rt-v2 .rt-dv-ngoai :is(input, select) { height: 40px !important; min-height: 0 !important; font-size: 13px !important; padding-top: 0 !important; padding-bottom: 0 !important; }
.rt-v2 .rt-dv-ngoai button { font-size: 13px !important; padding-top: 7px !important; padding-bottom: 7px !important; min-height: 0 !important; }
.rt-v2 .rt-dv-ngoai form button[type="submit"], .rt-v2 .rt-dv-ngoai button[class*="h-1"] { height: 40px !important; }
.rt-v2 .rt-dv-ngoai label { font-size: 11.5px !important; margin-bottom: 3px !important; }
.rt-v2 .rt-dv-ngoai [class*="mb-4"], .rt-v2 .rt-dv-ngoai [class*="mb-5"] { margin-bottom: 10px !important; }
.rt-v2 .rt-dv-ngoai [class*="gap-4"] { gap: 10px !important; }
/* Trang Combo / Tour trọn gói: bỏ thanh tab «1. Danh mục Tour · 2. Danh mục Combo · 3. Chi tiết Tour · 4. Chi tiết Combo» (chị Hân 11/12/2026);
   đi giữa các mục bằng menu chung + nút trên thẻ */
.rt-v2 header:has(.nav-pill) { display: none !important; }
/* Nút trên thẻ tour / combo / vé: nhạt (nền xanh nhạt, chữ xanh), rê chuột thì đậm xanh chữ trắng (chị Hân 11/12/2026) */
.rt-v2 :is(.btn-card, .btn-book), .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button, .rt-ticket-catalog .rt-card-cta,
.rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm {
  background: #eef6f5 !important; color: #31827b !important; border: 1px solid #c9e1de !important; box-shadow: none !important;
  transition: background .2s, color .2s, border-color .2s;
}
.rt-v2 :is(.btn-card, .btn-book):hover, .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button:hover,
.rt-ticket-catalog .rt-card:is(:hover, :focus-visible) .rt-card-cta, .rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm:hover {
  background: #31827b !important; color: #fff !important; border-color: #31827b !important;
}
/* Trang Dịch vụ: bỏ thanh tab «Tổng quan · Khách sạn & Resort · Vé máy bay · Thuê xe» (chị Hân 11/12/2026) — vào từng mục bằng menu xổ «Dịch vụ» */
.rt-v2 header:has(.nav-tab) { display: none !important; }
/* Breadcrumb các trang danh mục: cùng kiểu thanh breadcrumb trang Dịch vụ */
.rt-bc { background: #fff; border-bottom: 1px solid #e2e8f0; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
.rt-bc-wrap { max-width: 1280px; margin: 0 auto; padding: 10px 16px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: 12px; color: #64748b; line-height: 1.4; }
@media (min-width: 640px) { .rt-bc-wrap { padding: 10px 24px; } }
.rt-bc a { color: #64748b; font-weight: 500; text-decoration: none; }
.rt-bc a:hover { color: #31827b; }
.rt-bc-sep { color: #94a3b8; }
.rt-bc-nay { color: #31827b; font-weight: 600; }
/* Vé tham quan: breadcrumb đã ra thanh riêng → ẩn dòng breadcrumb trong banner */
.rt-co-bc .rt-ticket-catalog .rt-banner-1 .rt-crumb { display: none; }
/* Nút viên thuốc danh mục con (Tất cả · 3N2Đ · 4N3Đ) cạnh dòng «Hiển thị N …» — trỏ về URL danh mục con có sẵn */
.rt-pill-dm { display: flex; flex-wrap: wrap; gap: 8px; }
.rt-pill-dm a { padding: 6px 14px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s; }
.rt-pill-dm a:hover { background: #eef6f5; }
.rt-pill-dm a.on { background: #31827b; border-color: #31827b; color: #fff; }
/* Vé tham quan: dòng «Hiển thị N / N vé» cách thanh tìm kiếm 32px như các trang danh mục khác */
.rt-ticket-catalog .rt-count { margin-top: 30px !important; }
/* Vé tham quan: hàng nút Tất cả / Nam Đảo / Bắc Đảo + «Hiển thị N / N vé» */
.rt-ticket-catalog .rt-ve-hang { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 30px 0 18px; }
.rt-ticket-catalog .rt-ve-hang .rt-count { margin: 0 !important; }
/* Trang chủ: khung đánh giá kéo ngang */
.rt-v2 #sec-review .rt-rv-keo { display: flex !important; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding-bottom: 6px; cursor: grab; }
.rt-v2 #sec-review .rt-rv-keo::-webkit-scrollbar { display: none; }
.rt-v2 #sec-review .rt-rv-keo.dang-keo { cursor: grabbing; scroll-snap-type: none; user-select: none; }
.rt-v2 #sec-review .rt-rv-keo > .review-card { flex: 0 0 calc((100% - 40px) / 3); scroll-snap-align: start; }
@media (max-width: 1023px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: calc((100% - 20px) / 2); } }
@media (max-width: 640px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: 86%; } }
.rt-v2 #sec-review .rt-rv-nut { display: flex; justify-content: center; gap: 10px; margin-top: 16px; }
.rt-v2 #sec-review .rt-rv-nut button { width: 40px; height: 40px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 22px; line-height: 1; cursor: pointer; }
.rt-v2 #sec-review .rt-rv-nut button:hover { background: #31827b; color: #fff; border-color: #31827b; }
/* Chọn ngôn ngữ + tiền tệ trên thanh menu (tien-te.js) */
.rt-hdr .rt-tt-cum { display: flex; gap: 6px; align-items: center; }
.rt-hdr .header-actions > .rt-tt-cum { margin-right: 4px; }
@media (max-width: 1023px) { .rt-hdr .header-actions > .rt-tt-cum { display: none; } }
.rt-hdr .rt-tt { position: relative; }
.rt-hdr .rt-tt-nut { display: inline-flex; align-items: center; gap: 4px; padding: 7px 11px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; color: #334155; font-size: 12.5px; font-weight: 600; white-space: nowrap; }
.rt-hdr .rt-tt-nut i { font-style: normal; color: #31827b; }
.rt-hdr .rt-tt-nut span { font-size: 9px; color: #94a3b8; }
.rt-hdr .rt-tt-nut:hover, .rt-hdr .rt-tt.mo .rt-tt-nut { border-color: #31827b; }
.rt-hdr .rt-tt-menu { display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 200px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15,23,42,.22); padding: 6px; z-index: 70; }
.rt-hdr .rt-tt.mo .rt-tt-menu { display: block; }
.rt-hdr .rt-tt-menu a { display: flex; align-items: baseline; gap: 6px; padding: 8px 10px; border-radius: 10px; font-size: 13px; color: #334155; }
.rt-hdr .rt-tt-menu a b { min-width: 34px; color: #0f172a; }
.rt-hdr .rt-tt-menu a small { margin-left: auto; font-size: 11px; color: #94a3b8; }
.rt-hdr .rt-tt-menu a:hover { background: #eef6f5; }
.rt-hdr .rt-tt-menu a.on { background: #eef6f5; color: #31827b; }
.rt-hdr .rt-tt-menu a.on b { color: #31827b; }
.rt-hdr .rt-tt-ghi { margin: 4px 6px 2px; padding-top: 6px; border-top: 1px solid #f1f5f9; font-size: 11px; line-height: 1.4; color: #64748b; }
.rt-hdr #rt-hdr-drawer .rt-tt-menu { left: 0; right: auto; top: auto; bottom: calc(100% + 8px); }
/* Thanh menu chật khi có thêm VI / VND: màn 1024–1399px chỉ hiện biểu tượng 📞 ở nút hotline (số vẫn đọc được qua aria / bấm gọi) */
@media (max-width: 1399px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } .rt-hdr .rt-tt-nut span { display: none; } .rt-hdr .rt-tt-nut { padding: 7px 9px; } }
/* Menu 9 mục (thêm Về Rooty Trip, Liên hệ): màn 1240–1499px chữ menu nhỏ lại, khoảng cách hẹp để không tràn */
@media (max-width: 1699px) {
  .rt-hdr .desktop-menu { gap: 11px !important; }
  .rt-hdr .desktop-menu a { font-size: 12.5px !important; }
  .rt-hdr .brand-sub { display: none; }
}
@media (max-width: 1339px) { .rt-hdr .desktop-menu { gap: 9px !important; } .rt-hdr .desktop-menu a { font-size: 12px !important; } .rt-hdr .header-actions .btn-hotline { display: none !important; } }
@media (max-width: 1599px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } }
/* Chi tiết tour trong ngày: bỏ thanh mục «Giới thiệu & Điểm nhấn · Lịch trình… · Đặt tour ngay» (chị Hân 11/12/2026) */
.rt-v2 header:has(nav[aria-label="Điều hướng chính"]) { display: none !important; }
/* Chi tiết Tour trọn gói / Combo: khung ảnh cao hơn */
@media (min-width: 640px) { .rt-v2 div:has(> #cd-main-img), .rt-v2 div:has(> #td-main-img) { height: 460px !important; } }
/* Lịch trình từng ngày (Tour trọn gói): thẻ NGÀY + nhãn bữa ăn + dòng thời gian (chị Hân 11/12/2026) */
.rt-v2 #td-itinerary-list { gap: 14px; }
.rt-v2 #td-itinerary-list .td-day-box { border: 1px solid #e2e8f0 !important; border-radius: 16px !important; background: #fff; }
.rt-v2 #td-itinerary-list .td-day-box > button { background: #fff !important; flex-direction: column; align-items: flex-start !important; gap: 8px !important; padding: 16px 18px 12px !important; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:first-child { background: #275b4f !important; color: #fff !important; border-radius: 8px; padding: 5px 11px; font-size: 13px; letter-spacing: .02em; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:last-child { font-size: 16px !important; font-weight: 800; color: #0f172a; }
.rt-v2 #td-itinerary-list .td-day-box > button > span { background: #fdf8e7 !important; color: #4a3800 !important; border: 1px solid #f3e1a6; }
.rt-v2 #td-itinerary-list .td-day-body { border-top: 1px solid #f1f5f9 !important; padding: 14px 18px 18px 22px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div { border-left: 2px solid #e2e8f0 !important; padding-left: 20px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > span { background: #e5be4b !important; width: 11px !important; height: 11px !important; left: -26.5px !important; top: 5px !important; box-shadow: 0 0 0 4px #fff; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type { font-size: 13.5px !important; color: #31827b !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:last-of-type { font-size: 15px !important; color: #334155 !important; line-height: 1.6 !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type:empty { display: none; }
.rt-v2 .rt-it-sub { margin: 6px 0 0; padding-left: 18px; list-style: disc; }
.rt-v2 .rt-it-sub li { margin: 3px 0; }
.rt-v2 .rt-it-sub li::marker { color: #31827b; }
/* 4 ô điểm nổi bật đầu trang chi tiết Tour trọn gói / Combo */
.rt-v2 .rt-q4 { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px !important; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
@media (max-width: 1023px) { .rt-v2 .rt-q4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 480px) { .rt-v2 .rt-q4 { grid-template-columns: minmax(0, 1fr); } }
.rt-v2 .rt-q { border: 1px solid #c9e1de; background: #fff; border-radius: 14px; padding: 12px 14px; min-width: 0; }
.rt-v2 .rt-q-nhan { font-size: 11px; font-weight: 800; letter-spacing: .04em; color: #31827b; margin-bottom: 4px; }
.rt-v2 .rt-q-noi { font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.4; overflow-wrap: anywhere; }
.rt-v2 .rt-q-phu { font-size: 11.5px; font-style: italic; color: #64748b; margin-top: 3px; }
.rt-v2 .rt-q.vang { background: #fdf8e7; border-color: #e5be4b; }
.rt-v2 .rt-q.vang .rt-q-nhan { color: #8a6a00; }
.rt-v2 .rt-q.cam { background: #fdf1ee; border-color: #ee826c; }
.rt-v2 .rt-q.cam .rt-q-nhan { color: #c2503a; }
/* Chi tiết Tour trọn gói / Combo: bỏ phần khách sạn trong khung đặt (tóm tắt khách sạn từng đêm) */
.rt-v2 div:has(> #td-sb-nights-summary), .rt-v2 div:has(> #cd-sb-nights-summary) { display: none !important; }
/* Khung ảnh chi tiết Tour trọn gói / Combo / Tour trong ngày: nền trắng (không lộ dải xanh dưới ảnh), cột ảnh nhỏ cao bằng ảnh lớn */
.rt-v2 .grid:has(> div > #td-main-img), .rt-v2 .grid:has(> div > #cd-main-img), .rt-v2 .grid:has(> div [class*="phóng to"]) { background: #fff !important; }
.rt-v2 .grid:has(> div > #td-main-img) > div, .rt-v2 .grid:has(> div > #cd-main-img) > div { background-color: #fff; }
@media (min-width: 640px) { .rt-v2 .grid:has(> div > #td-main-img) > .grid, .rt-v2 .grid:has(> div > #cd-main-img) > .grid { height: 460px !important; } }
/* Chi tiết tour trong ngày: khung ảnh cao 460px như chi tiết Tour trọn gói / Combo (chị Hân 11/12/2026) */
@media (min-width: 768px) { .rt-v2 .grid:has(> div [class*="phóng to"]) > div, .rt-v2 .grid.shadow-card:has(.group.cursor-pointer) > div { height: 460px !important; } }
/* Bảng xổ của ô chọn (chon-dep.js) — thay bảng xổ mặc định của trình duyệt */
.rt-dd { position: fixed; z-index: 2147483000; overflow-y: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px;
  box-shadow: 0 20px 40px -14px rgba(15, 23, 42, .28), 0 2px 6px rgba(15, 23, 42, .06); font: 500 13.5px/1.35 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b;
  animation: rt-dd-vao .12s ease-out; scrollbar-width: thin; }
@keyframes rt-dd-vao { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
.rt-dd-o { position: relative; padding: 9px 34px 9px 12px; border-radius: 10px; cursor: pointer; white-space: nowrap; }
.rt-dd-o.dang { background: #eef6f5; color: #266862; }
.rt-dd-o.on { color: #31827b; font-weight: 700; }
.rt-dd-o.on::after { content: '✓'; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #31827b; font-weight: 800; }
.rt-dd-o.tat { color: #94a3b8; cursor: not-allowed; }
.rt-dd-nhom { padding: 8px 12px 4px; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; }
select[data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Lịch chọn ngày (lich-dep.js) — cùng kiểu bảng xổ */
.rt-lich { width: 300px; padding: 12px; overflow: visible; }
.rt-lich-dau { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.rt-lich-dau strong { font-size: 14px; color: #0f172a; }
.rt-lich-dau button { width: 32px; height: 32px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #31827b; font-size: 18px; line-height: 1; cursor: pointer; }
.rt-lich-dau button:hover { background: #eef6f5; }
.rt-lich-luoi { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; }
.rt-lich-thu { text-align: center; font-size: 11px; font-weight: 800; color: #94a3b8; padding: 4px 0; }
.rt-lich-ngay { height: 36px; border: 0; border-radius: 10px; background: none; font: 600 13px/1 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b; cursor: pointer; }
.rt-lich-ngay:hover:not(:disabled) { background: #eef6f5; color: #266862; }
.rt-lich-ngay.nay { box-shadow: inset 0 0 0 1.5px #c9e1de; }
.rt-lich-ngay.on { background: #31827b !important; color: #fff !important; }
.rt-lich-ngay:disabled { color: #cbd5e1; cursor: not-allowed; }
.rt-lich-chan { display: flex; justify-content: space-between; margin-top: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9; }
.rt-lich-chan button { border: 0; background: none; color: #31827b; font: 700 12.5px 'Be Vietnam Pro', system-ui, sans-serif; cursor: pointer; padding: 4px 6px; border-radius: 8px; }
.rt-lich-chan button:hover { background: #eef6f5; }
input[type="date"][data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Ô tìm tên khách sạn (Dịch vụ): viền xanh khi gõ */
#rt-ks-ten:focus { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18); }
/* Form CF7 nhận yêu cầu: nằm ngoài khung nhìn (không display:none để ô chống spam Turnstile vẫn chạy) */
.rt-dv-cf7 { position: absolute; left: -10000px; top: 0; width: 320px; height: 90px; overflow: hidden; }
.rt-v2 .rt-dv-loi { margin: 4px 0 0; font-size: 12.5px; font-weight: 600; color: #e05a44; }
.rt-v2 .rt-ts { margin: 6px 0 2px; min-height: 66px; }
.rt-v2 form button[type="submit"]:disabled { opacity: .6; cursor: wait; }
/* chỉ VND (chốt 09/12): ẩn dòng «Tiền tệ tham khảo» trên thanh breadcrumb */
.rt-v2 div:has(> #currentCurrencyLabel) { display: none !important; }
/* Thanh mục Dịch vụ của mẫu hiện lại (chị Hân 26/12/2026) — CSS chung từng ẩn thanh này khi dùng menu xổ Dịch vụ */
.rt-v2 > header:has(.nav-tab) { display: block !important; }
RTDV;
?>
</style>
<script>window.RT_DV_KS = <?php echo wp_json_encode( rooty_dv_ks(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;
window.RT_DV_XE = <?php echo wp_json_encode( rooty_dv_xe(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>;</script>
<?php echo <<<'RTDV'
<div class="rt-v2">
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
    <!-- Top Micro Info Bar -->
    <!-- Main Navigation Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex items-center justify-between h-16 md:h-20 gap-3">
        <!-- Brand Logo -->
        <button onclick="navigateTo('overview')" class="flex items-center gap-2.5 text-left group focus:outline-none">
          <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-brand-green flex items-center justify-center text-white shadow-sm group-hover:bg-brand-greenDark transition">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
              <path d="M12 13v8"></path>
              <path d="m9 18 3-3 3 3"></path>
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <span class="font-extrabold text-lg md:text-xl tracking-tight text-brand-green">ROOTY TRIP</span>
              <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-brand-orangeLight text-brand-orange border border-orange-200">Dịch Vụ</span>
            </div>
            <p class="text-[11px] text-slate-500 font-medium hidden sm:block">Hệ Thống Dịch Vụ Du Lịch Phú Quốc</p>
          </div>
        </button>

        <!-- Desktop 4-View Navigation Tabs -->
        <nav class="hidden lg:flex items-center gap-1.5 bg-slate-100 p-1.5 rounded-2xl border border-slate-200/80">
          <button onclick="navigateTo('overview')" data-nav="overview" class="nav-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 bg-brand-green text-white shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="layout-grid" aria-hidden="true" class="lucide lucide-layout-grid w-4 h-4"><rect width="7" height="7" x="3" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="14" rx="1"></rect><rect width="7" height="7" x="3" y="14" rx="1"></rect></svg>
            Tổng quan Dịch vụ
          </button>
          <button onclick="navigateTo('hotels')" data-nav="hotels" class="nav-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 text-slate-600 hover:text-brand-green hover:bg-white/70">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="building-2" aria-hidden="true" class="lucide lucide-building-2 w-4 h-4"><path d="M10 12h4"></path><path d="M10 8h4"></path><path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M6 10H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"></path><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"></path></svg>
            Khách sạn &amp; Resort
          </button>
          <button onclick="navigateTo('flights')" data-nav="flights" class="nav-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 text-slate-600 hover:text-brand-green hover:bg-white/70">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="plane" aria-hidden="true" class="lucide lucide-plane w-4 h-4"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2"></path></svg>
            Vé máy bay
          </button>
          <button onclick="navigateTo('vehicles')" data-nav="vehicles" class="nav-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 text-slate-600 hover:text-brand-green hover:bg-white/70">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="car-front" aria-hidden="true" class="lucide lucide-car-front w-4 h-4"><path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"></path><path d="M7 14h.01"></path><path d="M17 14h.01"></path><rect width="18" height="8" x="3" y="10" rx="2"></rect><path d="M5 18v2"></path><path d="M19 18v2"></path></svg>
            Thuê xe
          </button>
        </nav>

        <!-- Hotline / Zalo CTA & Customize Media Button -->
        <div class="flex items-center gap-2">
          
          <button onclick="openSupportModal()" class="inline-flex items-center gap-2 bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm px-3.5 sm:px-4 py-2.5 rounded-xl shadow-sm transition active:scale-[0.99]">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="phone-call" aria-hidden="true" class="lucide lucide-phone-call w-4 h-4 animate-pulse"><path d="M13 2a9 9 0 0 1 9 9"></path><path d="M13 6a5 5 0 0 1 5 5"></path><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>
            <div class="text-left leading-tight">
              <span class="block text-[10px] font-medium text-orange-100">Hotline / Zalo</span>
              <span>088.606.8886</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Mobile Horizontal Scrollable Navigation Tabs -->
      <div class="flex lg:hidden items-center gap-1.5 overflow-x-auto no-scrollbar pb-2.5 pt-1 border-t border-slate-100">
        <button onclick="navigateTo('overview')" data-nav="overview" class="nav-tab shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 bg-brand-green text-white shadow-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="layout-grid" aria-hidden="true" class="lucide lucide-layout-grid w-3.5 h-3.5"><rect width="7" height="7" x="3" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="14" rx="1"></rect><rect width="7" height="7" x="3" y="14" rx="1"></rect></svg>
          Tổng quan Dịch vụ
        </button>
        <button onclick="navigateTo('hotels')" data-nav="hotels" class="nav-tab shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-600 hover:text-brand-green hover:bg-white/70">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="building-2" aria-hidden="true" class="lucide lucide-building-2 w-3.5 h-3.5"><path d="M10 12h4"></path><path d="M10 8h4"></path><path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M6 10H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"></path><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"></path></svg>
          Khách sạn &amp; Resort
        </button>
        <button onclick="navigateTo('flights')" data-nav="flights" class="nav-tab shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-600 hover:text-brand-green hover:bg-white/70">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="plane" aria-hidden="true" class="lucide lucide-plane w-3.5 h-3.5"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2"></path></svg>
          Vé máy bay
        </button>
        <button onclick="navigateTo('vehicles')" data-nav="vehicles" class="nav-tab shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-600 hover:text-brand-green hover:bg-white/70">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="car-front" aria-hidden="true" class="lucide lucide-car-front w-3.5 h-3.5"><path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"></path><path d="M7 14h.01"></path><path d="M17 14h.01"></path><rect width="18" height="8" x="3" y="10" rx="2"></rect><path d="M5 18v2"></path><path d="M19 18v2"></path></svg>
          Thuê xe
        </button>
      </div>
    </div>
  </header>
<div class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
      <div class="flex items-center gap-1.5 flex-wrap">
        <button onclick="navigateTo('overview')" class="hover:text-brand-green font-medium transition">Trang chủ</button>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-3.5 h-3.5 text-slate-400"><path d="m9 18 6-6-6-6"></path></svg>
        <button onclick="navigateTo('overview')" class="hover:text-brand-green font-medium transition">Dịch vụ</button>
        <span id="breadcrumbDynamic" class="inline-flex items-center gap-1.5 font-semibold text-brand-green"></span>
      </div>
      <div class="flex items-center gap-2 text-[11px] text-slate-500">
        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
        Tiền tệ tham khảo: <strong id="currentCurrencyLabel" class="text-slate-700">VND (₫)</strong>
      </div>
    </div>
  </div>
<main id="appContent" class="min-h-[75vh]">
        <div class="animate-fade-in">
          <!-- SPLIT VISUAL COLLAGE HERO BANNER -->
          <section class="relative bg-gradient-to-br from-brand-greenDark via-brand-green to-brand-forest text-white overflow-hidden">
            <img src="https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Phú Quốc Island Panorama" onerror="this.src='https://placehold.co/1600x900/1e6b5d/ffffff?text=Rooty+Trip+Phu+Quoc'" class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/85 to-brand-greenDark/75"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-14 md:pt-14 md:pb-16">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left Column: Editorial Headline + 3 Key Metrics -->
                <div class="lg:col-span-6 space-y-5">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur border border-white/25 text-xs font-bold text-amber-300">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="sparkles" aria-hidden="true" class="lucide lucide-sparkles w-3.5 h-3.5"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg>
                      HỆ SINH THÁI DỊCH VỤ BẢN ĐỊA PHÚ QUỐC
                    </span>
                    
                  </div>

                  <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15]">
                    Trọn Bộ Dịch Vụ Du Lịch Phú Quốc — <span class="text-amber-300">Một Đầu Mối Tại Đảo</span>
                  </h1>

                  <p class="text-sm sm:text-base text-emerald-50/95 leading-relaxed">
                    Đặt khách sạn, resort, vé máy bay và thuê xe tại Phú Quốc qua đội ngũ Rooty Trip ngay tại đảo: chị gửi yêu cầu, Rooty báo giá và xác nhận.
                  </p>

                  <!-- 3 Key Metrics -->
                  <div class="grid grid-cols-3 gap-3 pt-1">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">50+</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Resort &amp; Villa quỹ sỉ</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">3</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Dịch vụ: phòng · vé · xe</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">2025</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Đời xe công ty</span>
                    </div>
                  </div>
                </div>

                <!-- Right Column: 3-Service Layered Visual Collage -->
                <div class="lg:col-span-6">
                  <div class="grid grid-cols-12 gap-3 sm:gap-4 items-stretch">
                    <!-- Main Featured Image (Hotels & Resort) -->
                    <div onclick="navigateTo('hotels')" class="col-span-7 relative rounded-2xl overflow-hidden border-2 border-white/25 shadow-2xl cursor-pointer group min-h-[260px] sm:min-h-[310px]">
                      <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Khách sạn &amp; Resort Phú Quốc" onerror="this.src='https://placehold.co/800x600/165247/ffffff?text=Khach+San+%26+Resort'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-transparent"></div>
                      <span class="absolute top-3 left-3 bg-brand-green text-white text-[11px] font-bold px-2.5 py-1 rounded-lg shadow">
                        01. Lưu trú 4–5*
                      </span>
                      <div class="absolute bottom-3.5 left-3.5 right-3.5">
                        <p class="font-extrabold text-base sm:text-lg text-white leading-snug">Khách Sạn &amp; Resort</p>
                        <p class="text-xs text-amber-300 font-bold mt-0.5">Từ 1.150.000₫ / đêm →</p>
                      </div>
                    </div>

                    <!-- Right Stacked 2 Cards (Flights + Vehicles/Cano) -->
                    <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
                      <!-- Flights Card -->
                      <div onclick="navigateTo('flights')" class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Vé máy bay đi Phú Quốc" onerror="this.src='https://placehold.co/600x400/E16516/ffffff?text=Ve+May+Bay'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-brand-orange text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                          02. Hàng không
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Vé Máy Bay PQC</p>
                          <p class="text-[11px] text-amber-300 font-bold">Từ 980.000₫ →</p>
                        </div>
                      </div>

                      <!-- Vehicles & Cano Card -->
                      <div onclick="navigateTo('vehicles')" class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Thuê xe Phú Quốc" onerror="this.src='https://placehold.co/600x400/0f172a/ffffff?text=Thue+Xe+%26+Cano'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-slate-900/90 text-amber-300 text-[10px] font-bold px-2 py-0.5 rounded-md">
                          03. Thuê xe
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Thuê Xe</p>
                          <p class="text-[11px] text-amber-300 font-bold">Từ 200.000₫ →</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3-TAB QUICK SEARCH WIDGET -->
              <div class="mt-8 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 sm:p-6 text-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                  <div class="flex flex-wrap items-center gap-2">
                    <button onclick="setOverviewSearchTab('hotels')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition bg-brand-green text-white shadow-sm">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="building-2" aria-hidden="true" class="lucide lucide-building-2 w-4 h-4"><path d="M10 12h4"></path><path d="M10 8h4"></path><path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M6 10H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"></path><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"></path></svg> Tìm Khách sạn &amp; Resort
                    </button>
                    <button onclick="setOverviewSearchTab('flights')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="plane" aria-hidden="true" class="lucide lucide-plane w-4 h-4"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2"></path></svg> Tra Vé máy bay
                    </button>
                    <button onclick="setOverviewSearchTab('vehicles')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="car-front" aria-hidden="true" class="lucide lucide-car-front w-4 h-4"><path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"></path><path d="M7 14h.01"></path><path d="M17 14h.01"></path><rect width="18" height="8" x="3" y="10" rx="2"></rect><path d="M5 18v2"></path><path d="M19 18v2"></path></svg> Đặt xe đưa đón
                    </button>
                  </div>
                  <span class="text-xs text-slate-400 hidden xl:inline">Gửi yêu cầu, Rooty báo giá</span>
                </div>

                
          <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
              <label class="block text-xs font-bold text-slate-600 mb-1">Khu vực lưu trú tại Phú Quốc</label>
              <select id="qsHotelArea" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option value="ALL">Tất cả khu vực Phú Quốc</option>
                <option value="Dương Đông">Trung tâm Dương Đông (Gần Chợ Đêm)</option>
                <option value="Bãi Trường">Bãi Trường (Resort 5* sát biển)</option>
                <option value="An Thới / Địa Trung Hải">An Thới / Thị trấn Địa Trung Hải</option>
                <option value="Bắc Đảo / Vinpearl">Bắc Đảo / Vinpearl / Grand World</option>
              </select>
            </div>
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-600 mb-1">Ngày nhận phòng dự kiến</label>
              <input type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
            </div>
            <div class="md:col-span-3">
              <button onclick="submitQuickHotelSearch()" class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" aria-hidden="true" class="lucide lucide-search w-4 h-4"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg> Xem khách sạn
              </button>
            </div>
          </div>
        
              </div>
            </div>
          </section>

          <!-- 3 LARGE VISUAL CATEGORY CARDS (16:10 ASPECT RATIO + DIRECT IMAGE CUSTOMIZATION) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 md:py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-orange">Danh mục dịch vụ trọng tâm</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Khám Phá 3 Phân Hệ Dịch Vụ Chuyên Sâu</h2>
              </div>
              
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
              <!-- Category Card 1: Khách sạn & Resort -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Khách sạn &amp; Resort Phú Quốc" onerror="this.src='https://placehold.co/960x600/1e6b5d/ffffff?text=Khach+San+%26+Resort+Phu+Quoc'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-green/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      50+ khách sạn & resort
                    </span>
                    
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="building-2" aria-hidden="true" class="lucide lucide-building-2 w-3.5 h-3.5"><path d="M10 12h4"></path><path d="M10 8h4"></path><path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M6 10H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"></path><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"></path></svg> Lưu trú đẳng cấp 4–5 Sao
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Khách Sạn &amp; Resort Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Từ khách sạn trung tâm Dương Đông gần Chợ Đêm đến Resort 5 sao Bãi Trường, Villa Địa Trung Hải &amp; Vinpearl Bắc Đảo.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Nhiều khách sạn có đón tiễn sân bay miễn phí</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Lọc theo khu vực, hạng sao, tiện ích</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Rooty kiểm tra phòng trống và báo giá trước khi xác nhận</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Giá phòng</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('hotels')" class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Xem khách sạn <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-4 h-4"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 2: Vé máy bay -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Vé máy bay đi Phú Quốc" onerror="this.src='https://placehold.co/960x600/E16516/ffffff?text=Ve+May+Bay+Di+Phu+Quoc'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-orange/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      Gửi yêu cầu báo giá
                    </span>
                    
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="plane" aria-hidden="true" class="lucide lucide-plane w-3.5 h-3.5"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2"></path></svg> Hàng không nội địa &amp; quốc tế
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Vé Máy Bay Đi Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    So sánh trực tiếp giờ bay &amp; giá vé từ TP.HCM, Hà Nội, Đà Nẵng, Hải Phòng, Cần Thơ &amp; Seoul đến Cảng HKQT Phú Quốc (PQC).
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Rooty tra chỗ và báo giá theo ngày bay</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Hỗ trợ mua thêm hành lý &amp; đổi giờ bay</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Một đầu mối cho vé, phòng, xe và tour</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Giá vé</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('flights')" class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tra chuyến bay <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-4 h-4"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 3: Thuê xe -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Thuê xe Phú Quốc" onerror="this.src='https://placehold.co/960x600/0f172a/ffffff?text=Thue+Xe+%26+Cano+Phu+Quoc'" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-slate-900/90 backdrop-blur text-amber-300 text-xs font-bold px-3 py-1 rounded-full shadow">
                      Xe có tài xế tại đảo
                    </span>
                    
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="car-front" aria-hidden="true" class="lucide lucide-car-front w-3.5 h-3.5"><path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"></path><path d="M7 14h.01"></path><path d="M17 14h.01"></path><rect width="18" height="8" x="3" y="10" rx="2"></rect><path d="M5 18v2"></path><path d="M19 18v2"></path></svg> Di chuyển trên đảo
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Thuê Xe Riêng</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Đưa đón sân bay, thuê xe 4–45 chỗ có tài xế đi Nam/Bắc đảo theo tuyến hoặc theo ngày.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Xe công ty đời 2025 và nhà xe đối tác</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Tài xế quen đường trên đảo</li>
                    <li class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-4 h-4 text-brand-green shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg> Chọn tuyến, loại xe rồi gửi yêu cầu</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Đón sân bay</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('vehicles')" class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tính cước &amp; Đặt xe <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-4 h-4"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>
                  </div>
                </div>
              </article>
            </div>
          </section>

          <!-- LOCAL PHU QUOC ADVANTAGE STRIP (4 TRUST BADGES) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-12">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
              <div class="text-center max-w-2xl mx-auto mb-6">
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-green">Tại sao nên đặt dịch vụ qua Rooty Trip?</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Lợi Thế Thổ Địa Phú Quốc — Không Qua Trung Gian</h2>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="badge-percent" aria-hidden="true" class="lucide lucide-badge-percent w-5 h-5"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76"></path><path d="m15 9-6 6"></path><path d="M9 9h.01"></path><path d="M15 15h.01"></path></svg>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Đặt phòng qua người tại đảo</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rooty Trip đặt phòng tại hơn 50 khách sạn, resort ở Phú Quốc và báo giá theo ngày ở.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="clock-check" aria-hidden="true" class="lucide lucide-clock-check w-5 h-5"><path d="M21.95 13a10 10 0 1 0-8.685 8.92"></path><path d="M12 6v6l4 2"></path><path d="m16 19 2 2 4-4"></path></svg>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Báo giá vé máy bay</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rooty tra chỗ và giá vé các hãng bay đến Phú Quốc, xác nhận với khách trước khi xuất vé.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="car" aria-hidden="true" class="lucide lucide-car w-5 h-5"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"></path><circle cx="7" cy="17" r="2"></circle><path d="M9 17h6"></path><circle cx="17" cy="17" r="2"></circle></svg>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Xe công ty đời 2025</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Sở hữu trực tiếp xe 4–45 chỗ &amp; Cano cao tốc tại cảng An Thới, không qua cò.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="headset" aria-hidden="true" class="lucide lucide-headset w-5 h-5"><path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2z"></path><path d="M21 16v2a4 4 0 0 1-4 4h-5"></path></svg>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Hỗ trợ bản địa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Trụ sở ngay trung tâm Dương Đông, xử lý phát sinh nhận phòng &amp; đổi chuyến trong 5 phút.</p>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- FEATURED COMBO TIẾT KIỆM 3N2Đ (-25%) -->
          
        </div>
      </main>
<footer class="rt-site-footer"><div class="split">
 <div class="L">
  <a class="logo" href="/"><img src="https://rootytrip.com/wp-content/uploads/2026/03/logo-cong-ty-rooty-trip-phu-quoc-trang.png" alt="Rooty Trip"></a>
  <div><h3>Liên hệ Rooty Trip</h3><div class="ct">
<p><span class="lb">Đặt tour / Combo / Vé tham quan</span><br><a class="tel" href="tel:0886068886">0886 068 886</a> <i>Phú Quốc</i> <span class="sep">|</span> <a class="tel" href="tel:0886068886">088.606.8886</a> <i>TP.HCM</i></p>
<p><span class="lb">Trung tâm CSKH – Góp ý / phản ánh</span><br><a class="tel" href="tel:0886068886">088.606.8886</a> <i>Zalo / WhatsApp</i></p>
<p><span class="lb">Đối tác lữ hành – Đại lý</span><br><a class="tel" href="tel:0886068886">088.606.8886</a></p>
<p><span class="lb">Email công ty</span><br><a class="mail" href="mailto:sales@rootytrip.com">sales@rootytrip.com</a></p>
<p class="addr addr-hq"><b>Trụ sở:</b> 191 Trần Hưng Đạo, Khu phố Cửa Lấp, Đặc khu Phú Quốc, An Giang</p>
<p class="addr addr-hcm"><b>Chi nhánh TP.HCM:</b> Tầng 5, Lite The Gateway, 132 Ngô Tất Tố, P. Thạnh Mỹ Tây</p>
<p class="support-hours"><b>Giờ hỗ trợ:</b> 7:30 – 21:00 hàng ngày</p>
</div></div>
 </div>
 <div class="R">
  <div><h3>Rooty Trip Phú Quốc</h3><ul class="menu">
<li><a href="/ve-rooty-trip/">Giới thiệu Rooty Trip</a></li>
<li><a href="/con-nguoi-rooty-trip/">Con người Rooty</a></li>
<li><a href="/review-khach-hang/">Review khách hàng</a></li>
<li><a href="https://rootytrip.com/hop-tac/">Hợp tác</a></li>
<li><a href="/tuyen-dung/">Tuyển dụng</a></li>
<li><a href="/chinh-sach-thanh-toan-hoan-huy/">Chính sách thanh toán &amp; hoàn hủy</a></li>
<li><a href="/chinh-sach-bao-mat/">Chính sách bảo mật thông tin</a></li>
<li><a href="/lien-he/">Liên hệ</a></li>
</ul></div>
  <div><h3>Kết nối với chúng tôi</h3><div class="soc">
<a class="fb" href="https://m.me/rootytripphuquoc" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.7V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.6V14h2.7v8h3.2z"></path></svg></a>
<a class="tt" href="https://www.tiktok.com/@rootytrip.official" aria-label="TikTok" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24"><path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a5.8 5.8 0 1 0 5 5.7V9.1a7.3 7.3 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.3-1.6z"></path></svg></a>
<a class="ta" href="https://www.tripadvisor.com.vn/Attraction_Review-g469418-d12848148-Reviews-Rooty_Trip-Phu_Quoc_Island_Kien_Giang_Province.html" target="_blank" rel="noopener" aria-label="TripAdvisor"><svg viewBox="0 0 24 24"><path d="M12 6.5c-2.3 0-4.4.6-6.2 1.7H2l1.7 1.9A5 5 0 1 0 12 15.6a5 5 0 1 0 8.3-5.5L22 8.2h-3.8A11.6 11.6 0 0 0 12 6.5zM7 16.6a3.3 3.3 0 1 1 0-6.6 3.3 3.3 0 0 1 0 6.6zm10 0a3.3 3.3 0 1 1 0-6.6 3.3 3.3 0 0 1 0 6.6zM7 11.6a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4zm10 0a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4zM12 8.2c1.3 0 2.6.3 3.7.8A5 5 0 0 0 12 13.5 5 5 0 0 0 8.3 9c1.1-.5 2.4-.8 3.7-.8z"></path></svg></a>
<a class="za" href="https://zalo.me/0886068886" target="_blank" rel="noopener" aria-label="Zalo"><svg viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 5.9 2 10.7c0 2.6 1.3 4.9 3.4 6.5-.1 1.2-.6 2.9-1.4 4.1 2.2-.3 4-1.3 5-2 .9.2 1.9.3 3 .3 5.5 0 10-3.9 10-8.7S17.5 2 12 2zm-4.6 6.2h4.2v.9l-2.9 3.9h2.9v1H7.2v-.9l2.9-3.9H7.4v-1zm5.2 2.1c1 0 1.8.8 1.8 1.9s-.8 1.9-1.8 1.9c-.5 0-.9-.2-1.1-.5v.4h-1V7.9h1v2.8c.2-.3.6-.4 1.1-.4zm3.9 0c1.1 0 1.9.8 1.9 1.9s-.8 1.9-1.9 1.9-1.9-.8-1.9-1.9.8-1.9 1.9-1.9zm-3.9.9c-.5 0-.9.4-.9 1s.4 1 .9 1 .9-.4.9-1-.4-1-.9-1zm3.9 0c-.5 0-.9.4-.9 1s.4 1 .9 1 .9-.4.9-1-.4-1-.9-1z"></path></svg></a>
<a class="wa" href="https://wa.me/84886068886" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.8-1.4.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.8 4.5 3.9 1.7.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.5-.3z"></path></svg></a>
<a class="yt" href="https://www.youtube.com/@RootyTripPh%C3%BAQu%E1%BB%91c" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24"><path d="M22.5 7.2a2.8 2.8 0 0 0-2-2C18.8 4.8 12 4.8 12 4.8s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2C1.1 8.9 1.1 12 1.1 12s0 3.1.4 4.8a2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2c.4-1.7.4-4.8.4-4.8s0-3.1-.4-4.8zM9.8 15.1V8.9l5.6 3.1-5.6 3.1z"></path></svg></a>
</div><div class="payrow"><p>Chúng tôi chấp nhận thanh toán bằng: <b>tiền mặt – chuyển khoản – cà thẻ</b></p><div class="tiles"><span title="Visa"><img src="https://webrootytripcom.netlify.app/assets/footer/visa.png" alt="Visa" loading="lazy"></span><span title="Mastercard"><img src="https://webrootytripcom.netlify.app/assets/footer/mastercard.png" alt="Mastercard" loading="lazy"></span><span title="JCB"><img src="https://webrootytripcom.netlify.app/assets/footer/jcb.png" alt="JCB" loading="lazy"></span><span title="American Express"><img src="https://webrootytripcom.netlify.app/assets/footer/amex.png" alt="American Express" loading="lazy"></span><span title="ATM nội địa"><img src="https://webrootytripcom.netlify.app/assets/footer/atm.png" alt="ATM nội địa" loading="lazy"></span><span title="Thanh toán không tiếp xúc"><img src="https://webrootytripcom.netlify.app/assets/footer/tap-to-pay.png" alt="Thanh toán không tiếp xúc" loading="lazy"></span><span title="VNPay QR"><img src="https://webrootytripcom.netlify.app/assets/footer/vnpay.png" alt="VNPay QR" loading="lazy"></span><span title="OnePay"><img src="https://webrootytripcom.netlify.app/assets/footer/onepay.png" alt="OnePay" loading="lazy"></span></div></div></div>
  <div class="qrbox"><h3>Quét mã nhanh</h3><div class="qrs">
<figure><img src="https://webrootytripcom.netlify.app/assets/footer/qr-booking.png" alt="QR đặt tour Zalo" loading="lazy"><figcaption>Đặt tour<small>Zalo 0886 068 886</small></figcaption></figure>
<figure><img src="https://webrootytripcom.netlify.app/assets/footer/qr-support.png" alt="QR CSKH Rooty Trip" loading="lazy"><figcaption>Góp ý · CSKH<small>Zalo 088.606.8886</small></figcaption></figure>
<figure><img src="https://webrootytripcom.netlify.app/assets/footer/qr-payment.png" alt="QR chuyển khoản Vietcombank" loading="lazy"><figcaption>Thanh toán<small>Chuyển khoản Vietcombank</small></figcaption></figure>
<figure><img src="https://webrootytripcom.netlify.app/assets/footer/qr-company.png" alt="QR hồ sơ năng lực Rooty Trip" loading="lazy"><figcaption>Hồ sơ năng lực<small>Profile Rooty Trip</small></figcaption></figure>
</div></div>
<div class="companybox legal">
<p class="co">Công ty Cổ phần Rooty Trip Phú Quốc</p>
<p class="legal-main">Lữ hành quốc tế &amp; nội địa · GP số 91-041/2023/TCDL-GP LHQT</p>
<p class="legal-main">MSDN 1702144879 do Sở KH&amp;ĐT Kiên Giang cấp ngày 09/11/2018</p>
<p class="legal-main">Đại diện pháp luật ông Phạm Quang Hậu</p>
<div class="badges"><a href="https://online.gov.vn/nen-tang/c445f812-e2a9-4c84-8817-c4fcc2fe5e35" target="_blank" rel="noopener"><img src="https://rootytrip.com/wp-content/uploads/2026/09/logo-bo-cong-thuong.png" alt="Đã thông báo Bộ Công Thương" loading="lazy"></a><a href="//www.dmca.com/Protection/Status.aspx?ID=775c14cf-5522-42f7-80a7-d4dfac56cba5" title="DMCA.com Protection Status" class="dmca-badge"><img src="https://images.dmca.com/Badges/dmca_protected_23_120.png?ID=775c14cf-5522-42f7-80a7-d4dfac56cba5" alt="DMCA.com Protection Status"></a><a href="https://tourist.com/p/10580?s=website" target="_blank" rel="noopener noreferrer"><img src="https://badge.tourist.com/badge/10580.svg?variant=featured&amp;theme=dark&amp;msg=offers&amp;lang=en&amp;v=2" alt="Tourist Friendly" loading="lazy"></a></div>

</div></div></div>

<div class="copy"><span class="copy-spacer"></span><span class="copy-text">© 2018–2026 Công ty CP Rooty Trip Phú Quốc. All Rights Reserved.</span></div></footer>
<div id="globalModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
    <div id="modalContainer" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl overflow-hidden animate-fade-in my-auto">
      <!-- Modal content injected dynamically -->
    </div>
  </div>
</div>
RTDV;
?>
<div class="rt-dv-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . ( $cf7 ?: 83196 ) . '"]' ); ?></div>
<script id="rt-dv-js">
<?php echo <<<'RTDV'
window.RootyLocale = window.RootyLocale || { currency: 'VND', setCurrency: function () {},
  label: function () { return 'VND (₫)'; },
  money: function (v) { return Math.round(v).toLocaleString('vi-VN') + '₫'; },
  priceText: function (t) { return t; } };

    window.__tailwindConfig = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Be Vietnam Pro"', 'sans-serif'],
            display: ['"Be Vietnam Pro"', 'sans-serif'],
          },
          colors: {
            brand: {
              green: '#31827b',
              greenDark: '#266862',
              greenLight: '#eef6f5',
              forest: '#31827b',
              orange: '#f97316',
              orangeHover: '#ea580c',
              orangeLight: '#fff7ed',
              cream: '#fcfbf9',
            }
          }
        }
      }
    }
  
;

    const DEFAULT_MEDIA = {
      heroMain: 'https://images.unsplash.com/photo-1589394815804-964ed0be2eb5?auto=format&fit=crop&w=1400&q=85',
      hotelsCard: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1100&q=85',
      flightsCard: 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1100&q=85',
      vehiclesCard: 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1100&q=85'
    };

    let state = {
      currentView: 'overview', // 'overview' | 'hotels' | 'flights' | 'vehicles'
      mediaAssets: { ...DEFAULT_MEDIA },
      overviewSearchTab: 'hotels',
      hotelFilters: {
        area: 'ALL',
        starType: 'ALL',
        maxPriceVND: 10000000,
        amenity: 'ALL'
      },
      flightSearch: {
        tripType: 'roundtrip',
        origin: 'SGN',
        departDate: '2026-12-20',
        returnDate: '2026-12-23',
        passengers: 2,
        airlineFilter: 'ALL',
        timeFilter: 'ALL'
      },
      vehicleTab: 'airport',
      calcState: {
        category: 'airport',
        routeId: 'ap_dd',
        seatType: '7',
        days: 1
      }
    };

    function formatPrice(amountVND) {
      return window.RootyLocale.money(amountVND, window.RootyLocale.currency, '₫');
    }

    function changeCurrency(code) {
      window.RootyLocale.setCurrency(code);
    }

    function syncCurrency() {
      const code = window.RootyLocale.currency;
      document.getElementById('currencySelector').value = code;
      document.getElementById('currentCurrencyLabel').textContent = window.RootyLocale.label(code);
    }

    window.addEventListener('rooty:locale', () => {
      syncCurrency();
      renderApp();
    });

    // 2. REALISTIC PHU QUOC DATA REPOSITORY
    const HOTELS_DATA = [
      {
        id: 'ht1',
        name: 'Premier Village Phu Quoc Resort',
        area: 'An Thới / Địa Trung Hải',
        starType: 'Villa Hồ bơi',
        stars: 5,
        rating: 9.6,
        reviews: 428,
        roomType: 'Villa Hướng Vườn Hồ Bơi Riêng (3 Phòng Ngủ)',
        priceVND: 6850000,
        originalPriceVND: 8900000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet 6 khách', 'Đưa đón sân bay 2 chiều', 'Xe điện nội khu'],
        image: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
        badge: 'Bán chạy nhất Nam Đảo'
      },
      {
        id: 'ht2',
        name: 'InterContinental Phu Quoc Long Beach Resort',
        area: 'Bãi Trường',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.5,
        reviews: 612,
        roomType: 'Classic Ocean View King Room',
        priceVND: 4450000,
        originalPriceVND: 5600000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng quốc tế', 'Miễn phí đón tiễn sân bay', 'Tặng voucher Sky Bar INK 360'],
        image: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80',
        badge: 'Đẳng cấp 5* Bãi Trường'
      },
      {
        id: 'ht3',
        name: 'La Festa Phu Quoc, Curio Collection by Hilton',
        area: 'An Thới / Địa Trung Hải',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.4,
        reviews: 315,
        roomType: 'King Capri Terrace Ocean View (View Cầu Hôn)',
        priceVND: 4890000,
        originalPriceVND: 6200000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng'],
        inclusions: ['Ăn sáng Buffet', 'Tặng vé Cầu Hôn & Show Kiss of the Sea', 'View pháo hoa hằng đêm'],
        image: 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=900&q=80',
        badge: 'View Cầu Hôn & Pháo Hoa'
      },
      {
        id: 'ht4',
        name: 'Seashells Phu Quoc Hotel & Spa',
        area: 'Dương Đông',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.1,
        reviews: 840,
        roomType: 'Classic City & Ocean View (Ngay Chợ Đêm)',
        priceVND: 2150000,
        originalPriceVND: 2850000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay theo lịch', 'Cách Chợ Đêm 2 phút đi bộ'],
        image: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80',
        badge: 'Trung tâm Dương Đông'
      },
      {
        id: 'ht5',
        name: 'Sol by Meliá Phu Quoc',
        area: 'Bãi Trường',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.2,
        reviews: 530,
        roomType: 'Standard Garden View With Balcony',
        priceVND: 2350000,
        originalPriceVND: 3100000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay miễn phí', 'Xe đạp & chèo Kayak miễn phí'],
        image: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=80',
        badge: 'Phân khúc 5*'
      },
      {
        id: 'ht6',
        name: 'Vinpearl Resort & Spa Phu Quoc',
        area: 'Bắc Đảo / Vinpearl',
        starType: '5 Sao Resort',
        stars: 5,
        rating: 9.3,
        reviews: 920,
        roomType: 'Deluxe Garden View (Gần Grand World & Safari)',
        priceVND: 2790000,
        originalPriceVND: 3650000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'],
        inclusions: ['Ăn sáng Buffet', 'Đón tiễn sân bay + Xe bus Grand World', 'Ưu đãi vé VinWonders & Safari'],
        image: 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?auto=format&fit=crop&w=900&q=80',
        badge: 'Hợp gia đình'
      },
      {
        id: 'ht7',
        name: 'Venice Hotel Phu Quoc - Sunset Town',
        area: 'An Thới / Địa Trung Hải',
        starType: 'Khách sạn trung tâm',
        stars: 4,
        rating: 9.0,
        reviews: 275,
        roomType: 'Deluxe Sea View Balcony',
        priceVND: 1150000,
        originalPriceVND: 1550000,
        amenities: ['Bãi biển riêng'],
        inclusions: ['Ăn sáng tại nhà hàng ven biển', 'Tặng vé tham quan Cầu Hôn', 'Hỗ trợ thuê xe máy tại sảnh'],
        image: 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=900&q=80',
        badge: 'Boutique Địa Trung Hải'
      },
      {
        id: 'ht8',
        name: 'Sunset Beach Resort & Spa',
        area: 'Dương Đông',
        starType: '4 Sao',
        stars: 4,
        rating: 9.1,
        reviews: 690,
        roomType: 'Deluxe Ocean View (Sát Sunset Sanato & Beach Bar)',
        priceVND: 1590000,
        originalPriceVND: 2100000,
        amenities: ['Hồ bơi vô cực', 'Bãi biển riêng'],
        inclusions: ['Ăn sáng Buffet', '2 hồ bơi trong nhà & ngoài trời', 'Ngắm hoàng hôn trực diện biển'],
        image: 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=900&q=80',
        badge: 'Ngắm hoàng hôn đẹp nhất'
      }
    ];

    const AIRPORTS = {
      SGN: 'TP. Hồ Chí Minh (SGN)',
      HAN: 'Hà Nội (HAN)',
      DAD: 'Đà Nẵng (DAD)',
      HPH: 'Hải Phòng (HPH)',
      VCA: 'Cần Thơ (VCA)',
      ICN: 'Seoul - Incheon (ICN)'
    };

    const FLIGHTS_DATA = [
      {
        id: 'fl1',
        airline: 'Vietnam Airlines',
        code: 'VN 1823',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'SGN',
        departTime: '08:15',
        arriveTime: '09:20',
        period: 'morning',
        duration: '1g 05p',
        aircraft: 'Airbus A321',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 1490000,
        seatsLeft: 5
      },
      {
        id: 'fl2',
        airline: 'Vietjet Air',
        code: 'VJ 325',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'SGN',
        departTime: '10:40',
        arriveTime: '11:40',
        period: 'morning',
        duration: '1g 00p',
        aircraft: 'Airbus A321neo',
        baggage: '7kg xách tay (Hỗ trợ mua thêm ký gửi)',
        baseFareVND: 980000,
        seatsLeft: 8
      },
      {
        id: 'fl4',
        airline: 'Vietnam Airlines',
        code: 'VN 1235',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'HAN',
        departTime: '07:30',
        arriveTime: '09:40',
        period: 'morning',
        duration: '2g 10p',
        aircraft: 'Boeing 787-9 Dreamliner',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 2290000,
        seatsLeft: 6
      },
      {
        id: 'fl5',
        airline: 'Vietjet Air',
        code: 'VJ 457',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'HAN',
        departTime: '13:15',
        arriveTime: '15:25',
        period: 'afternoon',
        duration: '2g 10p',
        aircraft: 'Airbus A321',
        baggage: '7kg xách tay',
        baseFareVND: 1650000,
        seatsLeft: 9
      },
      {
        id: 'fl6',
        airline: 'Sun PhuQuoc Airways',
        code: 'SP 809',
        badgeColor: 'bg-amber-600 text-white',
        origin: 'DAD',
        departTime: '11:00',
        arriveTime: '12:45',
        period: 'morning',
        duration: '1g 45p',
        aircraft: 'Airbus A321neo',
        baggage: '7kg xách tay + 20kg ký gửi',
        baseFareVND: 1420000,
        seatsLeft: 7
      },
      {
        id: 'fl7',
        airline: 'Vietjet Air',
        code: 'VJ 731',
        badgeColor: 'bg-red-600 text-amber-200',
        origin: 'HPH',
        departTime: '09:50',
        arriveTime: '12:00',
        period: 'morning',
        duration: '2g 10p',
        aircraft: 'Airbus A321',
        baggage: '7kg xách tay',
        baseFareVND: 1580000,
        seatsLeft: 5
      },
      {
        id: 'fl8',
        airline: 'Vietnam Airlines',
        code: 'VN 8015',
        badgeColor: 'bg-sky-900 text-amber-300',
        origin: 'VCA',
        departTime: '12:20',
        arriveTime: '13:15',
        period: 'afternoon',
        duration: '0g 55p',
        aircraft: 'ATR 72-500',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 1120000,
        seatsLeft: 6
      },
      {
        id: 'fl9',
        airline: 'Korean Air',
        code: 'KE 485',
        badgeColor: 'bg-blue-700 text-white',
        origin: 'ICN',
        departTime: '17:45',
        arriveTime: '21:35',
        period: 'evening',
        duration: '5g 50p',
        aircraft: 'Airbus A330-300',
        baggage: '10kg xách tay + 23kg ký gửi',
        baseFareVND: 4650000,
        seatsLeft: 4
      }
    ];

    const VEHICLE_PRICING = {
      airport: {
        label: 'Đưa đón Sân bay Phú Quốc (1 chiều)',
        unitLabel: 'chuyến',
        routes: {
          ap_dd: { name: 'Sân bay PQC ↔ Dương Đông / Bãi Trường', prices: { '4': 200000, '7': 250000, '16': 450000, '29': 850000, '45': 1250000 } },
          ap_at: { name: 'Sân bay PQC ↔ An Thới / Địa Trung Hải', prices: { '4': 280000, '7': 330000, '16': 550000, '29': 950000, '45': 1400000 } },
          ap_bd: { name: 'Sân bay PQC ↔ Bắc Đảo / Vinpearl / Grand World', prices: { '4': 380000, '7': 450000, '16': 700000, '29': 1200000, '45': 1700000 } }
        },
        seats: [
          { id: '4', label: 'Xe 4 chỗ (Vios / Accent 2024)' },
          { id: '7', label: 'Xe 7 chỗ (Xpander / Innova / Veloz)' },
          { id: '16', label: 'Xe 16 chỗ (Ford Transit / Solati)' },
          { id: '29', label: 'Xe 29 chỗ (Thaco Town / Samco)' },
          { id: '45', label: 'Xe 45 chỗ (Hyundai Universe)' }
        ]
      },
      driver: {
        label: 'Thuê xe có tài xế theo tuyến / ngày',
        unitLabel: 'ngày',
        routes: {
          dr_south: { name: 'Tuyến Nam Đảo (Cảng An Thới - Cầu Hôn - Bãi Sao - Nhà Tù)', prices: { '4': 750000, '7': 850000, '16': 1250000, '29': 2100000, '45': 2900000 } },
          dr_north: { name: 'Tuyến Bắc Đảo (VinWonders - Safari - Grand World - Rạch Vẹm)', prices: { '4': 850000, '7': 950000, '16': 1400000, '29': 2300000, '45': 3200000 } },
          dr_full: { name: 'Thuê trọn gói tự do 10 tiếng (Không giới hạn điểm nội đảo)', prices: { '4': 1100000, '7': 1250000, '16': 1750000, '29': 2700000, '45': 3600000 } }
        },
        seats: [
          { id: '4', label: 'Xe 4 chỗ đời mới (Kèm tài xế thổ địa)' },
          { id: '7', label: 'Xe 7 chỗ rộng rãi (Kèm tài xế thổ địa)' },
          { id: '16', label: 'Xe 16 chỗ Solati (Kèm tài xế đoàn)' },
          { id: '29', label: 'Xe 29 chỗ (Kèm tài xế chuyên tour)' },
          { id: '45', label: 'Xe 45 chỗ Universe (Kèm tài xế MICE)' }
        ]
      },
      selfdrive: {
        label: 'Thuê xe tự lái (Giao tận sân bay / khách sạn)',
        unitLabel: 'ngày',
        routes: {
          sd_delivery_dd: { name: 'Giao nhận miễn phí tại Sân bay PQC & Dương Đông', prices: { 'moto_gear': 120000, 'moto_auto': 150000, 'car_4': 650000, 'car_7': 850000 } },
          sd_delivery_island: { name: 'Giao tận nơi An Thới / Bắc Đảo (+Phụ phí giao 1 lần)', prices: { 'moto_gear': 150000, 'moto_auto': 180000, 'car_4': 700000, 'car_7': 900000 } }
        },
        seats: [
          { id: 'moto_gear', label: 'Xe máy số (Wave Alpha / Sirius đời mới)' },
          { id: 'moto_auto', label: 'Xe tay ga (AirBlade / Vision / Lead 2024)' },
          { id: 'car_4', label: 'Ô tô tự lái 4-5 chỗ (Mazda 3 / Kia K3 / Accent)' },
          { id: 'car_7', label: 'Ô tô tự lái 7 chỗ (Xpander Cross / Fortuner)' }
        ]
      },
      cano: {
        label: 'Thuê Cano riêng (Charter) đi Tour Đảo An Thới',
        unitLabel: 'chuyến',
        routes: {
          cn_3island: { name: 'Charter Cano riêng 3 Đảo (Móng Tay - Gầm Ghì - Mây Rút)', prices: { 'cano_18': 3200000, 'cano_25': 3800000, 'cano_35': 4600000 } },
          cn_4island: { name: 'Charter Cano riêng 4 Đảo + Hòn Thơm (Cả ngày)', prices: { 'cano_18': 3900000, 'cano_25': 4500000, 'cano_35': 5400000 } }
        },
        seats: [
          { id: 'cano_18', label: 'Cano Composite SB 18 chỗ (Nhóm dưới 12 khách)' },
          { id: 'cano_25', label: 'Cano Cao Tốc 25 chỗ (Nhóm 12–20 khách)' },
          { id: 'cano_35', label: 'Cano Lớn 35 chỗ 2 máy (Đoàn 20–32 khách)' }
        ]
      }
    };

    // 3. NAVIGATION & BREADCRUMB CONTROLLER
    function navigateTo(view, presetOptions = null) {
      state.currentView = view;

      if (presetOptions) {
        if (view === 'hotels' && presetOptions.area) {
          state.hotelFilters.area = presetOptions.area;
        }
        if (view === 'flights' && presetOptions.origin) {
          state.flightSearch.origin = presetOptions.origin;
          if (presetOptions.departDate) state.flightSearch.departDate = presetOptions.departDate;
        }
        if (view === 'vehicles' && presetOptions.vehicleTab) {
          state.vehicleTab = presetOptions.vehicleTab;
          state.calcState.category = presetOptions.vehicleTab;
          state.calcState.routeId = Object.keys(VEHICLE_PRICING[presetOptions.vehicleTab].routes)[0];
          state.calcState.seatType = VEHICLE_PRICING[presetOptions.vehicleTab].seats[0].id;
        }
      }

      document.querySelectorAll('.nav-tab').forEach(btn => {
        const target = btn.getAttribute('data-nav');
        if (target === view) {
          btn.classList.add('bg-brand-green', 'text-white', 'shadow-sm');
          btn.classList.remove('text-slate-600', 'hover:text-brand-green', 'hover:bg-white/70');
        } else {
          btn.classList.remove('bg-brand-green', 'text-white', 'shadow-sm');
          btn.classList.add('text-slate-600', 'hover:text-brand-green', 'hover:bg-white/70');
        }
      });

      const breadcrumbEl = document.getElementById('breadcrumbDynamic');
      const mapTitles = {
        overview: '',
        hotels: 'Khách sạn & Resort (/dich-vu/khach-san)',
        flights: 'Vé máy bay (/dich-vu/ve-may-bay)',
        vehicles: 'Thuê xe (/dich-vu/thue-xe)'
      };
      if (view === 'overview') {
        breadcrumbEl.innerHTML = '';
      } else {
        breadcrumbEl.innerHTML = `<i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i><span>${mapTitles[view]}</span>`;
      }

      window.scrollTo({ top: 0, behavior: 'smooth' });
      renderApp();
    }

    // 4. RENDER VIEWS
    function renderApp() {
      const container = document.getElementById('appContent');
      if (state.currentView === 'overview') {
        container.innerHTML = renderOverviewPage();
      } else if (state.currentView === 'hotels') {
        container.innerHTML = renderHotelsPage();
      } else if (state.currentView === 'flights') {
        container.innerHTML = renderFlightsPage();
      } else if (state.currentView === 'vehicles') {
        container.innerHTML = renderVehiclesPage();
      }
      lucide.createIcons();
    }

    // ==================== VIEW 0: TỔNG QUAN DỊCH VỤ (/dich-vu) ====================
    function renderOverviewPage() {
      const media = state.mediaAssets;
      return `
        <div class="animate-fade-in">
          <!-- SPLIT VISUAL COLLAGE HERO BANNER -->
          <section class="relative bg-gradient-to-br from-brand-greenDark via-brand-green to-brand-forest text-white overflow-hidden">
            <img src="${media.heroMain}"
                 alt="Phú Quốc Island Panorama"
                 onerror="this.src='https://placehold.co/1600x900/1e6b5d/ffffff?text=Rooty+Trip+Phu+Quoc'"
                 class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-luminosity" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/85 to-brand-greenDark/75"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-14 md:pt-14 md:pb-16">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left Column: Editorial Headline + 3 Key Metrics -->
                <div class="lg:col-span-6 space-y-5">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur border border-white/25 text-xs font-bold text-amber-300">
                      <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                      HỆ SINH THÁI DỊCH VỤ BẢN ĐỊA PHÚ QUỐC
                    </span>
                    <button onclick="openBannerMediaModal()"
                      class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-orange/90 hover:bg-brand-orange text-white text-xs font-bold shadow-sm transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i> Tùy chỉnh ảnh Banner
                    </button>
                  </div>

                  <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15]">
                    Trọn Bộ Dịch Vụ Du Lịch Phú Quốc — <span class="text-amber-300">Một Đầu Mối Tại Đảo</span>
                  </h1>

                  <p class="text-sm sm:text-base text-emerald-50/95 leading-relaxed">
                    Đặt khách sạn, resort, vé máy bay và thuê xe tại Phú Quốc qua đội ngũ Rooty Trip ngay tại đảo: chị gửi yêu cầu, Rooty báo giá và xác nhận.
                  </p>

                  <!-- 3 Key Metrics -->
                  <div class="grid grid-cols-3 gap-3 pt-1">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">50+</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Khách sạn & resort</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">3</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Dịch vụ: phòng · vé · xe</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-3">
                      <span class="text-xl sm:text-2xl font-extrabold text-amber-300 block">2025</span>
                      <span class="text-[11px] sm:text-xs text-emerald-100">Đời xe công ty</span>
                    </div>
                  </div>
                </div>

                <!-- Right Column: 3-Service Layered Visual Collage -->
                <div class="lg:col-span-6">
                  <div class="grid grid-cols-12 gap-3 sm:gap-4 items-stretch">
                    <!-- Main Featured Image (Hotels & Resort) -->
                    <div onclick="navigateTo('hotels')"
                      class="col-span-7 relative rounded-2xl overflow-hidden border-2 border-white/25 shadow-2xl cursor-pointer group min-h-[260px] sm:min-h-[310px]">
                      <img src="${media.hotelsCard}"
                           alt="Khách sạn & Resort Phú Quốc"
                           onerror="this.src='https://placehold.co/800x600/165247/ffffff?text=Khach+San+%26+Resort'"
                           class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-transparent"></div>
                      <span class="absolute top-3 left-3 bg-brand-green text-white text-[11px] font-bold px-2.5 py-1 rounded-lg shadow">
                        01. Lưu trú 4–5*
                      </span>
                      <div class="absolute bottom-3.5 left-3.5 right-3.5">
                        <p class="font-extrabold text-base sm:text-lg text-white leading-snug">Khách Sạn & Resort</p>
                        <p class="text-xs text-amber-300 font-bold mt-0.5">Gửi yêu cầu &rarr;</p>
                      </div>
                    </div>

                    <!-- Right Stacked 2 Cards (Flights + Vehicles/Cano) -->
                    <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
                      <!-- Flights Card -->
                      <div onclick="navigateTo('flights')"
                        class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="${media.flightsCard}"
                             alt="Vé máy bay đi Phú Quốc"
                             onerror="this.src='https://placehold.co/600x400/E16516/ffffff?text=Ve+May+Bay'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-brand-orange text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                          02. Hàng không
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Vé Máy Bay PQC</p>
                          <p class="text-[11px] text-amber-300 font-bold">Gửi yêu cầu &rarr;</p>
                        </div>
                      </div>

                      <!-- Vehicles & Cano Card -->
                      <div onclick="navigateTo('vehicles')"
                        class="relative flex-1 rounded-2xl overflow-hidden border-2 border-white/25 shadow-xl cursor-pointer group min-h-[124px] sm:min-h-[147px]">
                        <img src="${media.vehiclesCard}"
                             alt="Thuê xe Phú Quốc"
                             onerror="this.src='https://placehold.co/600x400/0f172a/ffffff?text=Thue+Xe+%26+Cano'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/25 to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 bg-slate-900/90 text-amber-300 text-[10px] font-bold px-2 py-0.5 rounded-md">
                          03. Thuê xe
                        </span>
                        <div class="absolute bottom-2.5 left-3 right-2.5">
                          <p class="font-extrabold text-sm text-white leading-tight">Thuê Xe</p>
                          <p class="text-[11px] text-amber-300 font-bold">Gửi yêu cầu &rarr;</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- 3-TAB QUICK SEARCH WIDGET -->
              <div class="mt-8 bg-white rounded-2xl shadow-xl border border-slate-200 p-4 sm:p-6 text-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 mb-4">
                  <div class="flex flex-wrap items-center gap-2">
                    <button onclick="setOverviewSearchTab('hotels')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'hotels' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="building-2" class="w-4 h-4"></i> Tìm Khách sạn & Resort
                    </button>
                    <button onclick="setOverviewSearchTab('flights')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'flights' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="plane" class="w-4 h-4"></i> Tra Vé máy bay
                    </button>
                    <button onclick="setOverviewSearchTab('vehicles')"
                      class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 transition ${state.overviewSearchTab === 'vehicles' ? 'bg-brand-green text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'}">
                      <i data-lucide="car-front" class="w-4 h-4"></i> Đặt xe đưa đón
                    </button>
                  </div>
                  <span class="text-xs text-slate-400 hidden xl:inline">Gửi yêu cầu, Rooty báo giá</span>
                </div>

                ${renderOverviewQuickForm()}
              </div>
            </div>
          </section>

          <!-- 3 LARGE VISUAL CATEGORY CARDS (16:10 ASPECT RATIO + DIRECT IMAGE CUSTOMIZATION) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 md:py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-orange">Danh mục dịch vụ trọng tâm</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Khám Phá 3 Phân Hệ Dịch Vụ Chuyên Sâu</h2>
              </div>
              <button onclick="openBannerMediaModal()"
                class="self-start md:self-auto inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-sm transition">
                <i data-lucide="image-plus" class="w-4 h-4 text-brand-green"></i> Thay đổi hình ảnh các danh mục
              </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
              <!-- Category Card 1: Khách sạn & Resort -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.hotelsCard}"
                       alt="Khách sạn & Resort Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/1e6b5d/ffffff?text=Khach+San+%26+Resort+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-green/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      50+ khách sạn & resort
                    </span>
                    <button onclick="openBannerMediaModal('hotelsCard')" title="Đổi ảnh thẻ Khách sạn"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Lưu trú đẳng cấp 4–5 Sao
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Khách Sạn & Resort Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Từ khách sạn trung tâm Dương Đông gần Chợ Đêm đến Resort 5 sao Bãi Trường, Villa Địa Trung Hải & Vinpearl Bắc Đảo.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Nhiều khách sạn có đón tiễn sân bay miễn phí</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Lọc theo khu vực, hạng sao, tiện ích</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Rooty kiểm tra phòng trống và báo giá trước khi xác nhận</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Giá phòng</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('hotels')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Xem khách sạn <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 2: Vé máy bay -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.flightsCard}"
                       alt="Vé máy bay đi Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/E16516/ffffff?text=Ve+May+Bay+Di+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-brand-orange/95 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                      Gửi yêu cầu báo giá
                    </span>
                    <button onclick="openBannerMediaModal('flightsCard')" title="Đổi ảnh thẻ Vé máy bay"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                      <i data-lucide="plane" class="w-3.5 h-3.5"></i> Hàng không nội địa & quốc tế
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Vé Máy Bay Đi Phú Quốc</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    So sánh trực tiếp giờ bay & giá vé từ TP.HCM, Hà Nội, Đà Nẵng, Hải Phòng, Cần Thơ & Seoul đến Cảng HKQT Phú Quốc (PQC).
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Rooty tra chỗ và báo giá theo ngày bay</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Hỗ trợ mua thêm hành lý & đổi giờ bay</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Một đầu mối cho vé, phòng, xe và tour</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Giá vé</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('flights')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tra chuyến bay <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>

              <!-- Category Card 3: Thuê xe -->
              <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                  <img src="${media.vehiclesCard}"
                       alt="Thuê xe Phú Quốc"
                       onerror="this.src='https://placehold.co/960x600/0f172a/ffffff?text=Thue+Xe+%26+Cano+Phu+Quoc'"
                       class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent"></div>

                  <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                    <span class="bg-slate-900/90 backdrop-blur text-amber-300 text-xs font-bold px-3 py-1 rounded-full shadow">
                      Xe có tài xế tại đảo
                    </span>
                    <button onclick="openBannerMediaModal('vehiclesCard')" title="Đổi ảnh thẻ Thuê xe"
                      class="w-8 h-8 rounded-full bg-black/50 hover:bg-brand-orange text-white flex items-center justify-center backdrop-blur transition">
                      <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>

                  <div class="absolute bottom-3.5 left-4 right-4 text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                      <i data-lucide="car-front" class="w-3.5 h-3.5"></i> Di chuyển trên đảo
                    </span>
                    <h3 class="text-xl font-extrabold mt-0.5 leading-snug">Thuê Xe Riêng</h3>
                  </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Đưa đón sân bay, thuê xe 4–45 chỗ có tài xế đi Nam/Bắc đảo theo tuyến hoặc theo ngày.
                  </p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Xe công ty đời 2025 và nhà xe đối tác</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Tài xế quen đường trên đảo</li>
                    <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0"></i> Chọn tuyến, loại xe rồi gửi yêu cầu</li>
                  </ul>
                  <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                      <span class="text-[11px] text-slate-400 block">Đón sân bay</span>
                      <span class="text-lg font-extrabold text-brand-orange">Liên hệ báo giá</span>
                    </div>
                    <button onclick="navigateTo('vehicles')"
                      class="px-4 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center gap-1.5 shadow-sm">
                      Tính cước & Đặt xe <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                  </div>
                </div>
              </article>
            </div>
          </section>

          <!-- LOCAL PHU QUOC ADVANTAGE STRIP (4 TRUST BADGES) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-12">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
              <div class="text-center max-w-2xl mx-auto mb-6">
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand-green">Tại sao nên đặt dịch vụ qua Rooty Trip?</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Lợi Thế Thổ Địa Phú Quốc — Không Qua Trung Gian</h2>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <i data-lucide="badge-percent" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Đặt phòng qua người tại đảo</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rooty Trip đặt phòng tại hơn 50 khách sạn, resort ở Phú Quốc và báo giá theo ngày ở.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <i data-lucide="clock-check" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Báo giá vé máy bay</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rooty tra chỗ và giá vé các hãng bay đến Phú Quốc, xác nhận với khách trước khi xuất vé.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0">
                    <i data-lucide="car" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Xe công ty đời 2025</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Xe công ty 7–45 chỗ đời 2025 (Xpander, Hyundai Solati, Ford, Thaco), thêm nhà xe đối tác khi đoàn cần nhiều xe.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-cream border border-slate-200/70">
                  <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center shrink-0">
                    <i data-lucide="headset" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-bold text-sm text-slate-900">Hỗ trợ bản địa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Trụ sở ngay trung tâm Dương Đông, xử lý phát sinh nhận phòng & đổi chuyến trong 5 phút.</p>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- FEATURED COMBO TIẾT KIỆM 3N2Đ (-25%) -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-8">
            <div class="rounded-3xl bg-gradient-to-r from-brand-greenDark via-brand-green to-teal-800 text-white p-6 sm:p-10 shadow-xl relative overflow-hidden">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-7 space-y-4">
                  <div class="inline-flex items-center gap-2 bg-brand-orange text-white text-xs font-black px-3.5 py-1.5 rounded-full uppercase tracking-wide shadow">
                    <i data-lucide="flame" class="w-4 h-4"></i> Ưu Đãi Độc Quyền — Tiết Kiệm 25%
                  </div>
                  <h2 class="text-2xl sm:text-3xl md:text-4xl font-black leading-tight">
                    Combo Phú Quốc 3N2Đ: Resort 5 Sao + Vé Máy Bay Khứ Hồi + Đón Tiễn Sân Bay
                  </h2>
                  <p class="text-sm sm:text-base text-emerald-100 leading-relaxed">
                    Gói dịch vụ kết hợp thông minh dành cho gia đình & cặp đôi: Nghỉ dưỡng 2 đêm tại <strong>Sol by Meliá / Seashells 5*</strong>, vé máy bay khứ hồi giờ đẹp, xe riêng đón tiễn sân bay 2 chiều và miễn phí Buffet sáng hằng ngày.
                  </p>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15">
                      <span class="text-xs text-emerald-200 block">Lưu trú 3N2Đ</span>
                      <span class="font-bold text-sm">Resort 5* Biển</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15">
                      <span class="text-xs text-emerald-200 block">Di chuyển</span>
                      <span class="font-bold text-sm">Vé Bay + Xe Riêng</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-3 border border-white/15 col-span-2 sm:col-span-1">
                      <span class="text-xs text-emerald-200 block">Quà tặng kèm</span>
                      <span class="font-bold text-sm">Vé Cầu Hôn / Sunset</span>
                    </div>
                  </div>
                </div>

                <div class="lg:col-span-5">
                  <div class="bg-white text-slate-900 rounded-2xl p-6 shadow-2xl border border-emerald-200/50">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                      <span class="text-xs font-bold uppercase text-slate-500">Giá trọn gói / 1 khách</span>
                      <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-extrabold text-xs">Giảm 25%</span>
                    </div>
                    <div class="my-4">
                      <span class="text-sm text-slate-400 line-through block">${formatPrice(5720000)}</span>
                      <div class="flex items-baseline gap-2">
                        <span class="text-3xl sm:text-4xl font-black text-brand-orange">${formatPrice(4290000)}</span>
                        <span class="text-xs text-slate-500 font-medium">/ khách (từ 2 khách)</span>
                      </div>
                    </div>
                    <ul class="space-y-2 text-xs text-slate-600 mb-5">
                      <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green"></i> Áp dụng khởi hành từ TP.HCM / Hà Nội / Cần Thơ</li>
                      <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green"></i> Hỗ trợ dời ngày linh hoạt nếu thay đổi lịch trình</li>
                    </ul>
                    <button onclick="openComboBookingModal()"
                      class="w-full py-3.5 px-5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow-lg transition flex items-center justify-center gap-2">
                      <i data-lucide="calendar-check" class="w-4 h-4"></i> Đặt Combo 3N2Đ Ngay
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      `;
    }

    function setOverviewSearchTab(tab) {
      state.overviewSearchTab = tab;
      renderApp();
    }

    function renderOverviewQuickForm() {
      if (state.overviewSearchTab === 'hotels') {
        return `
          <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
              <label class="block text-xs font-bold text-slate-600 mb-1">Khu vực lưu trú tại Phú Quốc</label>
              <select id="qsHotelArea" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option value="ALL">Tất cả khu vực Phú Quốc</option>
                <option value="Dương Đông">Trung tâm Dương Đông (Gần Chợ Đêm)</option>
                <option value="Bãi Trường">Bãi Trường (Resort 5* sát biển)</option>
                <option value="An Thới / Địa Trung Hải">An Thới / Thị trấn Địa Trung Hải</option>
                <option value="Bắc Đảo / Vinpearl">Bắc Đảo / Vinpearl / Grand World</option>
              </select>
            </div>
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-600 mb-1">Ngày nhận phòng dự kiến</label>
              <input type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
            </div>
            <div class="md:col-span-3">
              <button onclick="submitQuickHotelSearch()"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
                <i data-lucide="search" class="w-4 h-4"></i> Xem khách sạn
              </button>
            </div>
          </div>
        `;
      }
      if (state.overviewSearchTab === 'flights') {
        return `
          <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-4">
              <label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label>
              <select id="qsFlightOrigin" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option value="SGN">TP. Hồ Chí Minh (SGN) → Phú Quốc (PQC)</option>
                <option value="HAN">Hà Nội (HAN) → Phú Quốc (PQC)</option>
                <option value="DAD">Đà Nẵng (DAD) → Phú Quốc (PQC)</option>
                <option value="HPH">Hải Phòng (HPH) → Phú Quốc (PQC)</option>
                <option value="VCA">Cần Thơ (VCA) → Phú Quốc (PQC)</option>
                <option value="ICN">Seoul (ICN) → Phú Quốc (PQC)</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <label class="block text-xs font-bold text-slate-600 mb-1">Ngày bay đi</label>
              <input id="qsFlightDate" type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs font-bold text-slate-600 mb-1">Hành khách</label>
              <select class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                <option>2 Người lớn</option>
                <option>1 Người lớn</option>
                <option>4 Người lớn</option>
              </select>
            </div>
            <div class="md:col-span-3">
              <button onclick="submitQuickFlightSearch()"
                class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
                <i data-lucide="plane-takeoff" class="w-4 h-4"></i> Tra Vé & Giữ Chỗ
              </button>
            </div>
          </div>
        `;
      }
      return `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
          <div class="md:col-span-5">
            <label class="block text-xs font-bold text-slate-600 mb-1">Nhu cầu di chuyển tại Phú Quốc</label>
            <select id="qsVehicleCategory" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
              <option value="airport">Đưa đón Sân bay Phú Quốc (4–45 chỗ)</option>
              <option value="driver">Thuê xe có tài xế tham quan Nam / Bắc Đảo</option>
              
              
            </select>
          </div>
          <div class="md:col-span-4">
            <label class="block text-xs font-bold text-slate-600 mb-1">Ngày sử dụng xe / cano</label>
            <input type="date" value="2026-12-20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
          </div>
          <div class="md:col-span-3">
            <button onclick="submitQuickVehicleSearch()"
              class="w-full py-2.5 px-4 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition flex items-center justify-center gap-2 h-[42px]">
              <i data-lucide="calculator" class="w-4 h-4"></i> Tính Cước Ngay
            </button>
          </div>
        </div>
      `;
    }

    function submitQuickHotelSearch() {
      const area = document.getElementById('qsHotelArea').value;
      navigateTo('hotels', { area });
    }
    function submitQuickFlightSearch() {
      const origin = document.getElementById('qsFlightOrigin').value;
      const departDate = document.getElementById('qsFlightDate').value;
      navigateTo('flights', { origin, departDate });
    }
    function submitQuickVehicleSearch() {
      const vehicleTab = document.getElementById('qsVehicleCategory').value;
      navigateTo('vehicles', { vehicleTab });
    }

    // ==================== VIEW 1: KHÁCH SẠN & RESORT (/dich-vu/khach-san) ====================
    function renderHotelsPage() {
      const { area, starType, maxPriceVND, amenity } = state.hotelFilters;

      const filteredHotels = HOTELS_DATA.filter(h => {
        if (area !== 'ALL' && h.area !== area) return false;
        if (starType !== 'ALL' && h.starType !== starType) return false;
        if (h.priceVND > maxPriceVND) return false;
        if (amenity !== 'ALL' && !h.amenities.includes(amenity)) return false;
        return true;
      });

      const areas = ['ALL', 'Dương Đông', 'Bãi Trường', 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl'];
      const starTypes = ['ALL', '5 Sao Resort', '4 Sao', 'Khách sạn trung tâm', 'Villa Hồ bơi'];
      const amenities = ['ALL', 'Hồ bơi vô cực', 'Bãi biển riêng', 'Đón tiễn sân bay miễn phí'];

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner with Background Photo -->
          <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white mb-6 shadow-md">
            <img src="${state.mediaAssets.hotelsCard}" alt="Khách sạn & Resort Phú Quốc"
                 class="absolute inset-0 w-full h-full object-cover opacity-40" />
            <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
            <div class="relative p-6 sm:p-8">
              <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i> QUỸ PHÒNG ĐẠI LÝ CẤP 1 TẠI PHÚ QUỐC
                  </span>
                  <h1 class="text-2xl sm:text-3xl font-extrabold">Khách Sạn & Resort Phú Quốc</h1>
                  <p class="text-sm text-emerald-100 mt-1 max-w-2xl">Cam kết giá thấp hơn các trang đặt phòng quốc tế, hỗ trợ giữ phòng và đón tiễn sân bay miễn phí.</p>
                </div>
                <div class="flex items-center gap-2 text-xs bg-white/15 backdrop-blur border border-white/20 text-white px-4 py-3 rounded-2xl shrink-0">
                  <i data-lucide="info" class="w-4 h-4 text-amber-300 shrink-0"></i>
                  <span>Đang hiển thị <strong>${filteredHotels.length}</strong> / ${HOTELS_DATA.length} resort còn quỹ phòng</span>
                </div>
              </div>

              <!-- Area Quick Pills -->
              <div class="mt-5 pt-4 border-t border-white/15 flex items-center gap-2 overflow-x-auto no-scrollbar">
                <span class="text-xs font-bold text-emerald-200 shrink-0 mr-1">Khu vực:</span>
                ${areas.map(a => `
                  <button onclick="updateHotelFilter('area', '${a}')"
                    class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold border transition ${area === a ? 'bg-brand-orange text-white border-brand-orange shadow' : 'bg-white/10 text-white border-white/20 hover:bg-white/20'}">
                    ${a === 'ALL' ? 'Tất cả khu vực' : a}
                  </button>
                `).join('')}
              </div>
            </div>
          </div>

          <!-- Main Grid: Sidebar Filter + Hotel Cards -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Filter Sidebar -->
            <aside class="lg:col-span-3 space-y-5">
              <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                  <h2 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-green"></i> Bộ Lọc Tìm Kiếm
                  </h2>
                  <button onclick="resetHotelFilters()" class="text-xs font-semibold text-brand-orange hover:underline">Đặt lại</button>
                </div>

                <!-- Star Rating / Type -->
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-2">Hạng sao & Loại hình</label>
                  <div class="space-y-1.5">
                    ${starTypes.map(st => `
                      <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">
                        <input type="radio" name="starTypeFilter" ${starType === st ? 'checked' : ''}
                          onchange="updateHotelFilter('starType', '${st}')"
                          class="accent-brand-green w-4 h-4" />
                        <span>${st === 'ALL' ? 'Tất cả hạng phòng' : st}</span>
                      </label>
                    `).join('')}
                  </div>
                </div>

                <!-- Max Price Range -->
                <div class="pt-3 border-t border-slate-100">
                  <div class="flex items-center justify-between mb-1.5">
                    <label class="text-xs font-bold text-slate-700">Ngân sách tối đa / đêm</label>
                  </div>
                  <div class="text-sm font-black text-brand-orange mb-2">${formatPrice(maxPriceVND)}</div>
                  <input type="range" min="1000000" max="10000000" step="500000" value="${maxPriceVND}"
                    onchange="updateHotelFilter('maxPriceVND', Number(this.value))"
                    class="w-full accent-brand-green cursor-pointer" />
                  <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                    <span>${formatPrice(1000000)}</span>
                    <span>${formatPrice(10000000)}</span>
                  </div>
                </div>

                <!-- Amenities -->
                <div class="pt-3 border-t border-slate-100">
                  <label class="block text-xs font-bold text-slate-700 mb-2">Tiện ích nổi bật</label>
                  <div class="space-y-1.5">
                    ${amenities.map(am => `
                      <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">
                        <input type="radio" name="amenityFilter" ${amenity === am ? 'checked' : ''}
                          onchange="updateHotelFilter('amenity', '${am}')"
                          class="accent-brand-green w-4 h-4" />
                        <span>${am === 'ALL' ? 'Tất cả tiện ích' : am}</span>
                      </label>
                    `).join('')}
                  </div>
                </div>
              </div>
            </aside>

            <!-- Hotel Results List -->
            <div class="lg:col-span-9 space-y-5">
              ${filteredHotels.length === 0 ? `
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
                  <i data-lucide="search-x" class="w-12 h-12 text-slate-300 mx-auto"></i>
                  <h3 class="text-lg font-bold text-slate-800">Không tìm thấy khách sạn phù hợp bộ lọc</h3>
                  <p class="text-sm text-slate-500">Chị có thể nới rộng mức giá hoặc đặt lại bộ lọc để xem toàn bộ quỹ phòng tại Phú Quốc.</p>
                  <button onclick="resetHotelFilters()" class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Xem tất cả 8 Resort</button>
                </div>
              ` : filteredHotels.map(hotel => `
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">
                  <div class="md:col-span-4 relative min-h-[210px]">
                    <img src="${hotel.image}" alt="${hotel.name}" class="w-full h-full object-cover" />
                    <span class="absolute top-3 left-3 bg-slate-900/85 backdrop-blur text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-lg">
                      ${hotel.badge}
                    </span>
                  </div>
                  <div class="md:col-span-8 p-5 flex flex-col justify-between">
                    <div>
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                          <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-brand-greenLight text-brand-green">${hotel.area}</span>
                          <span class="text-xs font-semibold text-amber-500">${'★'.repeat(hotel.stars)} (${hotel.starType})</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs">
                          <span class="bg-brand-green text-white font-extrabold px-2 py-0.5 rounded-lg">${hotel.rating}</span>
                          <span class="text-slate-500 font-medium">(${hotel.reviews} đánh giá)</span>
                        </div>
                      </div>

                      <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">${hotel.name}</h3>
                      <p class="text-xs font-semibold text-slate-700 mt-1 flex items-center gap-1.5">
                        <i data-lucide="bed-double" class="w-4 h-4 text-brand-green"></i> ${hotel.roomType}
                      </p>

                      <!-- Inclusions -->
                      <div class="mt-3 flex flex-wrap gap-1.5">
                        ${hotel.inclusions.map(inc => `
                          <span class="inline-flex items-center gap-1 text-[11px] font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                            <i data-lucide="check" class="w-3 h-3 text-brand-green"></i> ${inc}
                          </span>
                        `).join('')}
                      </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-end justify-between gap-4">
                      <div>
                        <span class="text-xs text-slate-400 line-through">${formatPrice(hotel.originalPriceVND)}</span>
                        <div class="flex items-baseline gap-1.5">
                          <span class="text-2xl font-black text-brand-orange">${formatPrice(hotel.priceVND)}</span>
                          <span class="text-xs text-slate-500">/ đêm (Đã gồm thuế phí)</span>
                        </div>
                      </div>
                      <button onclick="openHotelBookingModal('${hotel.id}')"
                        class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i> Giữ phòng giá tốt
                      </button>
                    </div>
                  </div>
                </article>
              `).join('')}
            </div>
          </div>
        </div>
      `;
    }

    function updateHotelFilter(key, value) {
      state.hotelFilters[key] = value;
      renderApp();
    }

    function resetHotelFilters() {
      state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 10000000, amenity: 'ALL' };
      renderApp();
    }

    // ==================== VIEW 2: VÉ MÁY BAY (/dich-vu/ve-may-bay) ====================
    function renderFlightsPage() {
      const { tripType, origin, departDate, returnDate, passengers, airlineFilter, timeFilter } = state.flightSearch;

      const filteredFlights = FLIGHTS_DATA.filter(f => {
        if (f.origin !== origin) return false;
        if (airlineFilter !== 'ALL' && f.airline !== airlineFilter) return false;
        if (timeFilter !== 'ALL' && f.period !== timeFilter) return false;
        return true;
      });

      const airlines = ['ALL', 'Vietnam Airlines', 'Vietjet Air', 'Sun PhuQuoc Airways', 'Korean Air'];

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner + Flight Search Box -->
          <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6">
            <div class="relative bg-slate-900 text-white p-6 sm:p-8">
              <img src="${state.mediaAssets.flightsCard}" alt="Vé máy bay đi Phú Quốc"
                   class="absolute inset-0 w-full h-full object-cover opacity-35" />
              <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
              <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-1.5">
                    <i data-lucide="plane" class="w-3.5 h-3.5"></i> XUẤT VÉ TRỰC TIẾP & GIỮ CHỖ 24H MIỄN PHÍ
                  </span>
                  <h1 class="text-2xl sm:text-3xl font-extrabold">Vé Máy Bay Đi Phú Quốc (PQC)</h1>
                </div>

                <!-- Trip Type Toggle -->
                <div class="inline-flex bg-white/15 backdrop-blur p-1 rounded-xl border border-white/20">
                  <button onclick="updateFlightSearch('tripType', 'roundtrip')"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ${tripType === 'roundtrip' ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white'}">
                    Khứ hồi
                  </button>
                  <button onclick="updateFlightSearch('tripType', 'oneway')"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ${tripType === 'oneway' ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white'}">
                    Một chiều
                  </button>
                </div>
              </div>
            </div>

            <!-- Search Controls -->
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
              <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label>
                <select onchange="updateFlightSearch('origin', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                  ${Object.entries(AIRPORTS).map(([code, name]) => `
                    <option value="${code}" ${origin === code ? 'selected' : ''}>${name}</option>
                  `).join('')}
                </select>
              </div>
              <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-slate-600 mb-1">Điểm đến</label>
                <input type="text" readonly value="Phú Quốc (PQC)"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-brand-green" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày đi</label>
                <input type="date" value="${departDate}" onchange="updateFlightSearch('departDate', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày về</label>
                <input type="date" value="${returnDate}" ${tripType === 'oneway' ? 'disabled' : ''}
                  onchange="updateFlightSearch('returnDate', this.value)"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green disabled:bg-slate-100 disabled:text-slate-400" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Số hành khách</label>
                <select onchange="updateFlightSearch('passengers', Number(this.value))"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                  ${[1, 2, 3, 4, 5, 6].map(n => `<option value="${n}" ${passengers === n ? 'selected' : ''}>${n} Hành khách</option>`).join('')}
                </select>
              </div>
            </div>
          </div>

          <!-- Filter Bar -->
          <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-bold text-slate-500">Hãng bay:</span>
              ${airlines.map(al => `
                <button onclick="updateFlightSearch('airlineFilter', '${al}')"
                  class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ${airlineFilter === al ? 'bg-brand-green text-white border-brand-green' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-brand-green'}">
                  ${al === 'ALL' ? 'Tất cả hãng' : al}
                </button>
              `).join('')}
            </div>

            <div class="flex items-center gap-2">
              <span class="text-xs font-bold text-slate-500">Khung giờ:</span>
              <select onchange="updateFlightSearch('timeFilter', this.value)"
                class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="ALL" ${timeFilter === 'ALL' ? 'selected' : ''}>Tất cả giờ bay</option>
                <option value="morning" ${timeFilter === 'morning' ? 'selected' : ''}>Buổi sáng (06:00 - 12:00)</option>
                <option value="afternoon" ${timeFilter === 'afternoon' ? 'selected' : ''}>Buổi chiều (12:00 - 18:00)</option>
                <option value="evening" ${timeFilter === 'evening' ? 'selected' : ''}>Buổi tối (Sau 18:00)</option>
              </select>
            </div>
          </div>

          <!-- Flight Results List -->
          <div class="space-y-4">
            ${filteredFlights.length === 0 ? `
              <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-3">
                <i data-lucide="plane-off" class="w-10 h-10 text-slate-300 mx-auto"></i>
                <h3 class="text-base font-bold text-slate-800">Chưa có chuyến bay khớp bộ lọc hãng/giờ hiện tại</h3>
                <button onclick="updateFlightSearch('airlineFilter', 'ALL'); updateFlightSearch('timeFilter', 'ALL');"
                  class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Hiển thị tất cả chuyến bay từ ${origin}</button>
              </div>
            ` : filteredFlights.map(fl => {
              const multiplier = tripType === 'roundtrip' ? 1.92 : 1;
              const displayFare = Math.round(fl.baseFareVND * multiplier);
              return `
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                  <!-- Airline Info -->
                  <div class="flex items-center gap-3.5 lg:w-1/4">
                    <div class="w-12 h-12 rounded-xl ${fl.badgeColor} flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                      ${fl.code.split(' ')[0]}
                    </div>
                    <div>
                      <h3 class="font-extrabold text-slate-900 text-base">${fl.airline}</h3>
                      <p class="text-xs text-slate-500 font-medium">${fl.code} &bull; ${fl.aircraft}</p>
                      <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-brand-green border border-emerald-200">
                        Còn ${fl.seatsLeft} ghế giá ưu đãi
                      </span>
                    </div>
                  </div>

                  <!-- Route Timeline -->
                  <div class="flex items-center justify-between sm:justify-center gap-4 lg:w-2/5 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">
                    <div class="text-center">
                      <span class="text-lg sm:text-xl font-black text-slate-900 block">${fl.departTime}</span>
                      <span class="text-xs font-bold text-slate-500">${fl.origin}</span>
                    </div>
                    <div class="flex-1 max-w-[140px] text-center">
                      <span class="text-[11px] font-semibold text-slate-500 block">${fl.duration} (Bay thẳng)</span>
                      <div class="relative flex items-center my-1">
                        <div class="w-full h-[2px] bg-slate-300"></div>
                        <i data-lucide="plane" class="w-4 h-4 text-brand-green mx-1 shrink-0"></i>
                        <div class="w-full h-[2px] bg-slate-300"></div>
                      </div>
                      <span class="text-[10px] text-brand-green font-bold">${tripType === 'roundtrip' ? 'Giá đã tính Khứ hồi' : 'Giá vé 1 chiều'}</span>
                    </div>
                    <div class="text-center">
                      <span class="text-lg sm:text-xl font-black text-slate-900 block">${fl.arriveTime}</span>
                      <span class="text-xs font-bold text-brand-green">PQC</span>
                    </div>
                  </div>

                  <!-- Baggage & Hold CTA -->
                  <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-3 lg:w-1/3">
                    <div class="text-left lg:text-right">
                      <span class="text-[11px] text-slate-500 flex items-center lg:justify-end gap-1">
                        <i data-lucide="luggage" class="w-3.5 h-3.5 text-brand-green"></i> ${fl.baggage}
                      </span>
                      <div class="mt-1">
                        <span class="text-2xl font-black text-brand-orange">${formatPrice(displayFare)}</span>
                        <span class="text-xs text-slate-500"> / khách</span>
                      </div>
                    </div>
                    <button onclick="openFlightHoldModal('${fl.id}', ${displayFare})"
                      class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-bold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2 shadow-sm">
                      <i data-lucide="ticket" class="w-4 h-4"></i> Gửi yêu cầu báo giá
                    </button>
                  </div>
                </div>
              `;
            }).join('')}
          </div>
        </div>
      `;
    }

    function updateFlightSearch(key, value) {
      state.flightSearch[key] = value;
      renderApp();
    }

    // ==================== VIEW 3: THUÊ XE & CANO (/dich-vu/thue-xe) ====================
    function renderVehiclesPage() {
      const cat = state.vehicleTab;
      const calc = state.calcState;
      const activeGroup = VEHICLE_PRICING[calc.category];
      const activeRoute = activeGroup.routes[calc.routeId] || Object.values(activeGroup.routes)[0];
      const unitFare = calc.seatType in activeRoute.prices ? activeRoute.prices[calc.seatType] : 0;
      const totalEstimatedVND = unitFare * calc.days;

      const tabs = Object.keys(VEHICLE_PRICING).map(function (k) { return { id: k, label: VEHICLE_PRICING[k].tab || VEHICLE_PRICING[k].label, icon: VEHICLE_PRICING[k].icon || 'car-front' }; });

      return `
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">
          <!-- Sub-Banner + 4 Service Category Tabs -->
          <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6">
            <div class="relative bg-slate-900 text-white p-6 sm:p-8">
              <img src="${state.mediaAssets.vehiclesCard}" alt="Thuê xe Phú Quốc"
                   class="absolute inset-0 w-full h-full object-cover opacity-35" />
              <div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>
              <div class="relative">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2">
                  <i data-lucide="car-front" class="w-3.5 h-3.5"></i> THUÊ XE CÓ TÀI XẾ TẠI PHÚ QUỐC
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Thuê Xe Du Lịch Phú Quốc</h1>
                <p class="text-sm text-emerald-100 mt-1">Chọn tuyến và loại xe, gửi yêu cầu: Rooty kiểm tra xe trống, báo giá và xác nhận giờ đón.</p>
              </div>
            </div>

            <!-- 4 Service Category Tabs -->
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
              ${tabs.map(t => `
                <button onclick="switchVehicleTab('${t.id}')"
                  class="p-3 rounded-xl text-left border transition flex items-center gap-2.5 ${cat === t.id ? 'bg-brand-green text-white border-brand-green shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-brand-green'}">
                  <i data-lucide="${t.icon}" class="w-4 h-4 shrink-0"></i>
                  <span class="text-xs font-bold leading-snug">${t.label}</span>
                </button>
              `).join('')}
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left 7 Cols: Detailed Price Table for Selected Category -->
            <div class="lg:col-span-7 space-y-5">
              <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900 mb-1">${VEHICLE_PRICING[cat].label}</h2>
                <p class="text-xs text-slate-500 mb-4">Chọn nhanh tuyến đường bên dưới hoặc dùng công cụ tính cước tự động bên phải.</p>

                <div class="space-y-4">
                  ${Object.entries(VEHICLE_PRICING[cat].routes).map(([rKey, rObj]) => `
                    <div class="rounded-xl border border-slate-200 overflow-hidden">
                      <div class="bg-slate-50 px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h3 class="font-bold text-sm text-slate-900">${rObj.name}</h3>
                        <button onclick="selectRouteForCalc('${cat}', '${rKey}')"
                          class="text-xs font-bold text-brand-green hover:underline shrink-0">
                          Chọn khu đón này →
                        </button>
                      </div>
                      <div class="divide-y divide-slate-100">
                        ${VEHICLE_PRICING[cat].seats.map(s => `
                          <div class="px-4 py-2.5 flex items-center justify-between text-xs sm:text-sm hover:bg-slate-50/70">
                            <span class="text-slate-700 font-medium">${s.label}</span>
                            <div class="flex items-center gap-3">
                              <span class="font-extrabold text-brand-orange">${formatPrice(rObj.prices[s.id])}</span>
                              <button onclick="quickBookVehicle('${cat}', '${rKey}', '${s.id}')"
                                class="px-2.5 py-1 rounded-lg bg-brand-greenLight hover:bg-brand-green text-brand-green hover:text-white font-bold text-xs transition">
                                Đặt
                              </button>
                            </div>
                          </div>
                        `).join('')}
                      </div>
                    </div>
                  `).join('')}
                </div>
              </div>
            </div>

            <!-- Right 5 Cols: Interactive Fare Calculator & Instant Booking -->
            <div class="lg:col-span-5">
              <div class="bg-white rounded-2xl border-2 border-brand-green p-6 shadow-lg sticky top-28 space-y-4">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
                  <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center">
                    <i data-lucide="calculator" class="w-5 h-5"></i>
                  </div>
                  <div>
                    <h3 class="font-extrabold text-base text-slate-900">Tính Cước Tự Động & Đặt Xe</h3>
                    <p class="text-[11px] text-slate-500">Cước tạm tính theo bảng giá xe công ty</p>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">1. Loại hình dịch vụ</label>
                  <select onchange="updateCalcCategory(this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">
                    ${Object.keys(VEHICLE_PRICING).map(k => `<option value="${k}" ${calc.category === k ? 'selected' : ''}>${VEHICLE_PRICING[k].label}</option>`).join('')}
                    
                    
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">2. Tuyến đường / Khu vực</label>
                  <select onchange="updateCalcField('routeId', this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                    ${Object.entries(activeGroup.routes).map(([k, v]) => `
                      <option value="${k}" ${calc.routeId === k ? 'selected' : ''}>${v.name}</option>
                    `).join('')}
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">3. Chọn dòng xe / sức chứa</label>
                  <select onchange="updateCalcField('seatType', this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green">
                    ${activeGroup.seats.map(s => `
                      <option value="${s.id}" ${calc.seatType === s.id ? 'selected' : ''}>${s.label}</option>
                    `).join('')}
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">4. Số lượng (${activeGroup.unitLabel})</label>
                  <div class="flex items-center gap-3">
                    <button onclick="updateCalcField('days', Math.max(1, ${calc.days} - 1))"
                      class="w-10 h-10 rounded-xl border border-slate-300 font-bold text-lg hover:bg-slate-100">-</button>
                    <span class="flex-1 text-center font-extrabold text-base bg-slate-50 py-2 rounded-xl border border-slate-200">
                      ${calc.days} ${activeGroup.unitLabel}
                    </span>
                    <button onclick="updateCalcField('days', ${calc.days} + 1)"
                      class="w-10 h-10 rounded-xl border border-slate-300 font-bold text-lg hover:bg-slate-100">+</button>
                  </div>
                </div>

                <!-- Summary Box -->
                <div class="bg-brand-greenLight/60 rounded-xl p-4 border border-emerald-200 space-y-1.5">
                  <div class="flex justify-between text-xs text-slate-600">
                    <span>Đơn giá / ${activeGroup.unitLabel}:</span>
                    <strong class="text-slate-900">${formatPrice(unitFare)}</strong>
                  </div>
                  <div class="flex justify-between items-baseline pt-2 border-t border-emerald-200/80">
                    <span class="text-xs font-bold text-slate-800 uppercase">Cước tạm tính:</span>
                    <span class="text-2xl font-black text-brand-orange">${formatPrice(totalEstimatedVND)}</span>
                  </div>
                </div>

                <button onclick="openVehicleBookingModal()"
                  class="w-full py-3.5 px-5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2">
                  <i data-lucide="check-circle" class="w-4 h-4"></i> Gửi Yêu Cầu Đặt Xe
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function switchVehicleTab(tabId) {
      state.vehicleTab = tabId;
      updateCalcCategory(tabId);
    }

    function updateCalcCategory(catId) {
      state.vehicleTab = catId;
      state.calcState.category = catId;
      state.calcState.routeId = Object.keys(VEHICLE_PRICING[catId].routes)[0];
      state.calcState.seatType = VEHICLE_PRICING[catId].seats[0].id;
      renderApp();
    }

    function updateCalcField(field, val) {
      state.calcState[field] = val;
      renderApp();
    }

    function selectRouteForCalc(catId, routeId) {
      state.calcState.category = catId;
      state.calcState.routeId = routeId;
      renderApp();
    }

    function quickBookVehicle(catId, routeId, seatId) {
      state.calcState.category = catId;
      state.calcState.routeId = routeId;
      state.calcState.seatType = seatId;
      openVehicleBookingModal();
    }

    // ==================== 5. INTERACTIVE MODALS ====================
    function showModal(htmlContent) {
      const modal = document.getElementById('globalModal');
      const container = document.getElementById('modalContainer');
      container.innerHTML = htmlContent;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      lucide.createIcons();
    }

    function closeModal() {
      const modal = document.getElementById('globalModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Support / Hotline Modal
    function openSupportModal() {
      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
              <div class="w-10 h-10 rounded-xl bg-brand-orangeLight text-brand-orange flex items-center justify-center">
                <i data-lucide="phone-call" class="w-5 h-5"></i>
              </div>
              <div>
                <h3 class="font-extrabold text-lg text-slate-900">Tổng Đài Điều Hành Rooty Trip</h3>
                <p class="text-xs text-slate-500">Hỗ trợ trực tiếp tại Dương Đông, Phú Quốc</p>
              </div>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="bg-brand-greenLight/60 border border-emerald-200 rounded-xl p-4 space-y-2">
            <p class="text-xs text-slate-600">Hotline / Zalo Chuyên viên Dịch vụ:</p>
            <div class="flex items-center justify-between">
              <span class="text-2xl font-black text-brand-green">088.606.8886</span>
              <button onclick="copyHotline()" id="copyPhoneBtn"
                class="px-3 py-1.5 rounded-lg bg-brand-green text-white text-xs font-bold hover:bg-brand-greenDark transition">
                Sao chép số
              </button>
            </div>
          </div>

          <form onsubmit="submitQuickCallback(event)" class="space-y-3">
            <p class="text-xs font-bold text-slate-700">Hoặc để lại số điện thoại để chuyên viên gọi lại sau 3 phút:</p>
            <input type="text" required placeholder="Họ và tên của chị / quý khách"
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-brand-green" />
            <input type="tel" required placeholder="Số điện thoại / Zalo nhận báo giá"
              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-brand-green" />
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-sm transition">
              Yêu Cầu Gọi Lại Ngay
            </button>
          </form>
        </div>
      `);
    }

    function copyHotline() {
      const temp = document.createElement('input');
      temp.value = '0886068886';
      document.body.appendChild(temp);
      temp.select();
      document.execCommand('copy');
      document.body.removeChild(temp);
      document.getElementById('copyPhoneBtn').textContent = 'Đã sao chép ✓';
    }

    function submitQuickCallback(e) {
      e.preventDefault();
      showModal(`
        <div class="p-8 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="check-circle-2" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Tiếp Nhận Yêu Cầu!</h3>
          <p class="text-sm text-slate-600">Chuyên viên điều hành tại Phú Quốc sẽ liên hệ Zalo/Điện thoại cho chị trong vòng <strong>3 phút</strong>.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button>
        </div>
      `);
    }

    // Hotel Booking Modal
    function openHotelBookingModal(hotelId) {
      const hotel = HOTELS_DATA.find(h => h.id === hotelId);
      window._activeHotel = hotel;

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Gửi yêu cầu đặt phòng</span>
              <h3 class="font-extrabold text-lg text-slate-900">${hotel.name}</h3>
              <p class="text-xs text-slate-500">${hotel.roomType}</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <form onsubmit="confirmHotelBooking(event)" class="space-y-3.5">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày nhận phòng</label>
                <input type="date" id="hbCheckIn" value="2026-12-20" onchange="recalcHotelModal()" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày trả phòng</label>
                <input type="date" id="hbCheckOut" value="2026-12-22" onchange="recalcHotelModal()" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số phòng</label>
                <input type="number" id="hbRooms" min="1" max="10" value="1" onchange="recalcHotelModal()"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Người lớn</label>
                <input type="number" min="1" max="20" value="2"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Trẻ em</label>
                <input type="number" min="0" max="10" value="0"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên khách đặt</label>
                <input type="text" id="hbGuestName" required placeholder="Nguyễn Thị Lan"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo</label>
                <input type="tel" id="hbGuestPhone" required placeholder="0909xxxxxx"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
              </div>
            </div>

            <div id="hbTotalBox" class="bg-brand-greenLight/70 border border-emerald-200 rounded-xl p-4 flex items-center justify-between">
              <div>
                <span class="text-xs text-slate-600 block">Tạm tính (<strong id="hbNightsText">2 đêm</strong> &times; <strong id="hbRoomsText">1 phòng</strong>)</span>
                <span class="text-[11px] text-brand-green font-semibold">Đã bao gồm ăn sáng & thuế phí</span>
              </div>
              <span id="hbTotalPrice" class="text-xl font-black text-brand-orange">${formatPrice(hotel.priceVND * 2)}</span>
            </div>

            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Xác Nhận Giữ Phòng Giá Tốt
            </button>
          </form>
        </div>
      `);
    }

    function recalcHotelModal() {
      const hotel = window._activeHotel;
      const d1 = new Date(document.getElementById('hbCheckIn').value);
      const d2 = new Date(document.getElementById('hbCheckOut').value);
      const rooms = Math.max(1, Number(document.getElementById('hbRooms').value || 1));
      let nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
      if (isNaN(nights) || nights < 1) nights = 1;

      document.getElementById('hbNightsText').textContent = nights + ' đêm';
      document.getElementById('hbRoomsText').textContent = rooms + ' phòng';
      document.getElementById('hbTotalPrice').textContent = formatPrice(hotel.priceVND * nights * rooms);
    }

    function confirmHotelBooking(e) {
      e.preventDefault();
      const code = 'RT-HT' + Math.floor(100000 + Math.random() * 900000);
      const name = document.getElementById('hbGuestName').value;
      const total = document.getElementById('hbTotalPrice').textContent;
      showModal(`
        <div class="p-7 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="badge-check" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Giữ Quỹ Phòng Thành Công!</h3>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-left text-xs space-y-1.5">
            <p>Mã giữ phòng: <strong class="text-brand-green text-sm">${code}</strong></p>
            <p>Khách hàng: <strong>${name}</strong></p>
            <p>Khách sạn: <strong>${window._activeHotel.name}</strong></p>
            <p>Tổng thanh toán: <strong class="text-brand-orange">${total}</strong></p>
          </div>
          <p class="text-xs text-slate-500">Bộ phận booking Rooty Trip đã gửi xác nhận quỹ phòng qua Zalo và sẽ liên hệ hoàn tất thủ tục nhận phòng cho chị.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Hoàn Tất</button>
        </div>
      `);
    }

    // Flight Hold Modal (Generates 6-char PNR + 10% Island Tour Voucher)
    function openFlightHoldModal(flightId, baseFareVND) {
      const flight = FLIGHTS_DATA.find(f => f.id === flightId);
      const pax = state.flightSearch.passengers;
      window._activeFlight = { flight, baseFareVND, pax };

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-orange">Giữ chỗ chính hãng 24h miễn phí</span>
              <h3 class="font-extrabold text-lg text-slate-900">${flight.airline} (${flight.code})</h3>
              <p class="text-xs text-slate-500">${AIRPORTS[flight.origin]} → Phú Quốc (PQC) &bull; ${pax} hành khách</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <form onsubmit="confirmFlightHold(event)" class="space-y-3.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên hành khách đại diện (Không dấu như CCCD/Hộ chiếu)</label>
              <input type="text" id="flPaxName" required placeholder="NGUYEN THI LAN"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm uppercase font-semibold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo nhận mã PNR</label>
              <input type="tel" id="flPaxPhone" required placeholder="09xxxxxxxx"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Mua thêm hành lý ký gửi (Tùy chọn)</label>
              <select id="flExtraBag" onchange="recalcFlightModal()"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                <option value="0">Giữ nguyên hành lý tiêu chuẩn (${formatPrice(0)})</option>
                <option value="220000">Thêm gói +15kg ký gửi (+${formatPrice(220000)})</option>
                <option value="340000">Thêm gói +23kg ký gửi (+${formatPrice(340000)})</option>
              </select>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-between">
              <span class="text-xs font-bold text-slate-700">Tổng giá giữ chỗ (${pax} khách):</span>
              <span id="flTotalDisplay" class="text-xl font-black text-brand-orange">${formatPrice(baseFareVND * pax)}</span>
            </div>

            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-extrabold text-sm shadow transition">
              Xuất Mã Giữ Chỗ PNR Ngay
            </button>
          </form>
        </div>
      `);
    }

    function recalcFlightModal() {
      const { baseFareVND, pax } = window._activeFlight;
      const bagFee = Number(document.getElementById('flExtraBag').value || 0);
      document.getElementById('flTotalDisplay').textContent = formatPrice((baseFareVND + bagFee) * pax);
    }

    function confirmFlightHold(e) {
      e.preventDefault();
      const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
      let pnr = '';
      for (let i = 0; i < 6; i++) pnr += chars.charAt(Math.floor(Math.random() * chars.length));

      const paxName = document.getElementById('flPaxName').value.toUpperCase();
      const total = document.getElementById('flTotalDisplay').textContent;

      showModal(`
        <div class="p-6 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="ticket-check" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Giữ Chỗ Vé Máy Bay Thành Công!</h3>
          <div class="bg-slate-900 text-white rounded-2xl p-4 space-y-1">
            <span class="text-[11px] uppercase tracking-wider text-slate-400">Mã Đặt Chỗ Hãng (PNR)</span>
            <div class="text-3xl font-black tracking-widest text-amber-300">${pnr}</div>
            <p class="text-xs text-emerald-300">Hiệu lực giữ giá trong 24 giờ &bull; Tổng vé: ${total}</p>
          </div>
          <div class="bg-brand-orangeLight border border-orange-200 rounded-xl p-3.5 text-left">
            <span class="text-xs font-extrabold text-brand-orange block">🎁 Quà Tặng Kèm Khi Giữ Vé Tại Rooty Trip:</span>
            <p class="text-xs text-slate-700 mt-1">Mã ưu đãi <strong>ROOTYFLY10</strong> — Giảm ngay <strong>10%</strong> khi đặt Tour Cano 4 Đảo hoặc Xe đón sân bay Phú Quốc cho hành khách <strong>${paxName}</strong>.</p>
          </div>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng & Lưu Mã PNR</button>
        </div>
      `);
    }

    // Vehicle Booking Modal
    function openVehicleBookingModal() {
      const calc = state.calcState;
      const activeGroup = VEHICLE_PRICING[calc.category];
      const activeRoute = activeGroup.routes[calc.routeId];
      const seatObj = activeGroup.seats.find(s => s.id === calc.seatType);
      const totalVND = activeRoute.prices[calc.seatType] * calc.days;

      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Điều xe trực tiếp tại Phú Quốc</span>
              <h3 class="font-extrabold text-lg text-slate-900">Yêu Cầu Đặt Xe</h3>
              <p class="text-xs text-slate-500">${activeRoute.name}</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs space-y-1">
            <p>Phương tiện: <strong>${seatObj.label}</strong></p>
            <p>Thời lượng: <strong>${calc.days} ${activeGroup.unitLabel}</strong></p>
            <p>Cước tạm tính: <strong class="text-base text-brand-orange">${formatPrice(totalVND)}</strong></p>
          </div>

          <form onsubmit="confirmVehicleBooking(event)" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ngày & Giờ đón</label>
                <input type="datetime-local" value="2026-12-20T09:30" required
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-medium" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Điểm đón (Mã chuyến bay / Tên KS)</label>
                <input type="text" required placeholder="VD: Chuyến VN1823 / KS Seashells"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên người đặt</label>
                <input type="text" id="vhGuestName" required placeholder="Nguyễn Thị Lan"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo</label>
                <input type="tel" required placeholder="09xxxxxxxx"
                  class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
              </div>
            </div>
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Gửi Yêu Cầu – Chờ Rooty Xác Nhận
            </button>
          </form>
        </div>
      `);
    }

    function confirmVehicleBooking(e) {
      e.preventDefault();
      const guestName = document.getElementById('vhGuestName').value;
      const code = 'RT-XE' + Math.floor(10000 + Math.random() * 90000);
      showModal(`
        <div class="p-7 text-center space-y-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto">
            <i data-lucide="car-front" class="w-8 h-8"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900">Đã Gửi Yêu Cầu Đặt Xe</h3>
          <p class="text-xs text-slate-600">Khách hàng: <strong>${guestName}</strong></p>
          <p class="text-xs text-slate-500">Yêu cầu này <strong>chưa phải xác nhận đặt xe</strong>. Rooty Trip sẽ kiểm tra xe trống, gọi hoặc nhắn Zalo xác nhận giá và giờ đón; chuyến xe chỉ được giữ khi Rooty đã xác nhận. Thông tin tài xế gửi sau khi xác nhận.</p>
          <button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button>
        </div>
      `);
    }

    // Combo 3N2D Booking Modal
    function openComboBookingModal() {
      showModal(`
        <div class="p-6 space-y-4">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-orange">Ưu đãi tiết kiệm 25%</span>
              <h3 class="font-extrabold text-lg text-slate-900">Đặt Combo Phú Quốc 3N2Đ Trọn Gói</h3>
              <p class="text-xs text-slate-500">Resort 5* + Vé máy bay khứ hồi + Đưa đón sân bay 2 chiều</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>
          <form onsubmit="submitQuickCallback(event)" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Khởi hành từ</label>
                <select class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                  <option>TP. Hồ Chí Minh (SGN)</option>
                  <option>Hà Nội (HAN)</option>
                  <option>Cần Thơ (VCA)</option>
                  <option>Đà Nẵng (DAD)</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Số khách dự kiến</label>
                <input type="number" min="2" value="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Họ tên liên hệ</label>
              <input type="text" required placeholder="Nguyễn Thị Lan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Số điện thoại / Zalo nhận lịch bay & báo giá</label>
              <input type="tel" required placeholder="09xxxxxxxx" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
            </div>
            <button type="submit"
              class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">
              Nhận Tư Vấn & Giữ Suất Combo 3N2Đ
            </button>
          </form>
        </div>
      `);
    }

    // Banner & Category Image Customizer Modal (URL or Local File Upload)
    function openBannerMediaModal(focusTarget = 'heroMain') {
      const m = state.mediaAssets;
      const items = [
        { key: 'heroMain', label: 'Ảnh nền Banner Tổng Quan (/dich-vu)', url: m.heroMain },
        { key: 'hotelsCard', label: 'Ảnh Danh mục 1: Khách sạn & Resort', url: m.hotelsCard },
        { key: 'flightsCard', label: 'Ảnh Danh mục 2: Vé máy bay Phú Quốc', url: m.flightsCard },
        { key: 'vehiclesCard', label: 'Ảnh Danh mục 3: Thuê xe', url: m.vehiclesCard }
      ];

      showModal(`
        <div class="p-6 space-y-4 max-h-[88vh] overflow-y-auto">
          <div class="flex items-start justify-between border-b border-slate-100 pb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-brand-green">Tùy chỉnh giao diện trực quan</span>
              <h3 class="font-extrabold text-lg text-slate-900">Chèn / Thay Ảnh Banner & Danh Mục</h3>
              <p class="text-xs text-slate-500">Chị có thể dán link ảnh trực tuyến hoặc chọn tệp ảnh từ máy tính để xem thử ngay.</p>
            </div>
            <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="space-y-4">
            ${items.map(it => `
              <div class="p-3.5 rounded-2xl border ${focusTarget === it.key ? 'border-brand-orange bg-brand-orangeLight/30' : 'border-slate-200 bg-slate-50/60'} space-y-2.5">
                <div class="flex items-center justify-between gap-3">
                  <label class="text-xs font-extrabold text-slate-800">${it.label}</label>
                  <img id="preview_${it.key}" src="${it.url}" alt="${it.label}"
                       class="w-16 h-10 rounded-lg object-cover border border-slate-300 shrink-0" />
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                  <input type="url" id="inputUrl_${it.key}" value="${it.url}"
                    oninput="previewMediaUrl('${it.key}', this.value)"
                    placeholder="Dán đường dẫn ảnh (https://...)"
                    class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs focus:outline-none focus:border-brand-green" />
                  <label class="shrink-0 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-xs font-bold text-slate-700 cursor-pointer transition">
                    <i data-lucide="upload" class="w-3.5 h-3.5 text-brand-green"></i> Chọn ảnh máy tính
                    <input type="file" accept="image/*" class="hidden" onchange="handleLocalImageUpload('${it.key}', this)" />
                  </label>
                </div>
              </div>
            `).join('')}
          </div>

          <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100">
            <button type="button" onclick="resetDefaultMedia()"
              class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-100">
              Khôi phục ảnh mặc định
            </button>
            <button type="button" onclick="saveBannerMediaChanges()"
              class="px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-greenDark text-white font-extrabold text-xs sm:text-sm shadow transition">
              Áp Dụng Hình Ảnh Mới
            </button>
          </div>
        </div>
      `);
    }

    function previewMediaUrl(key, url) {
      const img = document.getElementById('preview_' + key);
      if (img && url.trim()) img.src = url.trim();
    }

    function handleLocalImageUpload(key, inputEl) {
      const file = inputEl.files && inputEl.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (e) {
        const dataUrl = e.target.result;
        document.getElementById('inputUrl_' + key).value = dataUrl;
        const img = document.getElementById('preview_' + key);
        if (img) img.src = dataUrl;
      };
      reader.readAsDataURL(file);
    }

    function saveBannerMediaChanges() {
      ['heroMain', 'hotelsCard', 'flightsCard', 'vehiclesCard'].forEach(key => {
        const val = document.getElementById('inputUrl_' + key).value.trim();
        if (val) state.mediaAssets[key] = val;
      });
      closeModal();
      renderApp();
    }

    function resetDefaultMedia() {
      state.mediaAssets = { ...DEFAULT_MEDIA };
      closeModal();
      renderApp();
    }

    // Close modal when clicking backdrop
    document.getElementById('globalModal').addEventListener('click', function (e) {
      if (e.target === this) closeModal();
    });

    // Initial boot
    window.addEventListener('DOMContentLoaded', () => {
      syncCurrency();
      navigateTo('overview');
    });
  
/* Rooty · Dịch vụ — phần thay demo (chị Hân 09/12/2026)
 * 1. Khách sạn: danh sách lấy từ wiki «KHÁCH SẠN · Thông Tin KS Chi Tiết» (lay_khach_san.py → khach-san.json, build_local.py chèn vào chỗ đánh dấu KS).
 *    Không hiện giá (giá đại lý/Net, không công bố), không điểm đánh giá / số lượt đánh giá tự đặt.
 *    Đặt phòng = gửi yêu cầu, Rooty kiểm phòng trống và báo giá rồi mới xác nhận; không sinh mã giữ phòng.
 * 2. Vé máy bay: chưa có API giá vé (CMS sẽ có ô gắn API) → form yêu cầu, không danh sách chuyến/giá mẫu, không mã PNR giả.
 * Các hàm khai báo ở script demo là biến toàn cục → gán lại ở đây là renderApp() dùng bản mới.
 */
(function () {
  var KS = window.RT_DV_KS || [];
  HOTELS_DATA.length = 0;
  KS.forEach(function (h) { HOTELS_DATA.push(h); });
  state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 0, amenity: 'ALL', ten: '' };
  // tìm theo tên / địa chỉ, gõ không dấu cũng được (chị Hân 12/12/2026)
  function khongDau(s) { return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd').toLowerCase().trim(); }

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }

  var KHU = ['ALL', 'Dương Đông', 'Bãi Trường', 'An Thới / Địa Trung Hải', 'Bắc Đảo / Vinpearl'];
  var HANG = ['ALL', '5 Sao', '4 Sao', '3 Sao', 'Căn hộ'];
  var TIEN_ICH = ['ALL', 'Hồ bơi', 'Gần biển / bãi biển', 'Khu vui chơi trẻ em', 'Đón tiễn sân bay miễn phí'];
  var MAU_KHU = { 'Dương Đông': '#31827b', 'Bãi Trường': '#266862', 'An Thới / Địa Trung Hải': '#f97316', 'Bắc Đảo / Vinpearl': '#e5b733' };

  function locKS() {
    var f = state.hotelFilters;
    return HOTELS_DATA.filter(function (h) {
      if (f.area !== 'ALL' && h.area !== f.area) return false;
      if (f.starType !== 'ALL' && h.starType !== f.starType) return false;
      if (f.amenity !== 'ALL' && h.amenities.indexOf(f.amenity) < 0) return false;
      if (f.ten && khongDau(h.name + ' ' + (h.address || '') + ' ' + h.area).indexOf(khongDau(f.ten)) < 0) return false;
      return true;
    }).sort(function (a, b) { return (b.top - a.top) || (b.stars - a.stars); });
  }

  function radio(name, list, cur, key, nhanAll) {
    return list.map(function (x) {
      return '<label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer hover:text-slate-900">' +
        '<input type="radio" name="' + name + '" ' + (cur === x ? 'checked' : '') + ' onchange="updateHotelFilter(\'' + key + '\', \'' + x + '\')" class="accent-brand-green w-4 h-4" />' +
        '<span>' + (x === 'ALL' ? nhanAll : x) + '</span></label>';
    }).join('');
  }

  function theKS(h) {
    var diChuyen = Object.keys(h.travel).filter(function (k) { return h.travel[k] > 0; }).slice(0, 3)
      .map(function (k) { return '~' + h.travel[k] + ' phút tới ' + k; }).join(' · ');
    var nhan = [h.breakfast].concat(h.amenities).filter(Boolean);
    return '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 md:grid-cols-12">' +
      '<div class="md:col-span-4 relative min-h-[210px] flex items-center justify-center text-white" style="background:linear-gradient(135deg,' + (MAU_KHU[h.area] || '#31827b') + ',#122226)">' +
        (h.img ? '<img src="' + esc(h.img) + '" alt="' + esc(h.name) + '" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">' : '<div class="text-center px-4"><i data-lucide="building-2" class="w-10 h-10 mx-auto opacity-80"></i>' +
        '<div class="text-lg font-extrabold mt-2">' + esc(h.name) + '</div><div class="text-xs opacity-80 mt-1">Ảnh khách sạn: đang cập nhật</div></div>') +
        (h.top ? '<span class="absolute top-3 left-3 bg-slate-900/85 backdrop-blur text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-lg">Rooty ưu tiên đặt</span>' : '') +
      '</div>' +
      '<div class="md:col-span-8 p-5 flex flex-col justify-between"><div>' +
        '<div class="flex flex-wrap items-center gap-2">' +
          '<span class="text-xs font-bold px-2.5 py-0.5 rounded bg-brand-greenLight text-brand-green">' + esc(h.area) + '</span>' +
          '<span class="text-xs font-semibold text-amber-500">' + (h.stars ? '★'.repeat(h.stars) : esc(h.starType)) + '</span></div>' +
        '<h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">' + esc(h.name) + '</h3>' +
        (h.address ? '<p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-green"></i> ' + esc(h.address) + '</p>' : '') +
        (h.rooms.length ? '<p class="text-xs font-semibold text-slate-700 mt-1 flex items-center gap-1.5"><i data-lucide="bed-double" class="w-4 h-4 text-brand-green"></i> Hạng phòng: ' + esc(h.rooms.join(', ')) + '</p>' : '') +
        '<div class="mt-3 flex flex-wrap gap-1.5">' + nhan.map(function (x) {
          return '<span class="inline-flex items-center gap-1 text-[11px] font-medium bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg"><i data-lucide="check" class="w-3 h-3 text-brand-green"></i> ' + esc(x) + '</span>';
        }).join('') + '</div>' +
        '<p class="text-[11px] text-slate-500 mt-2">' + [h.checkin && ('Nhận phòng ' + h.checkin + ' · trả phòng ' + h.checkout), diChuyen, h.cancel].filter(Boolean).map(esc).join(' · ') + '</p>' +
      '</div>' +
      '<div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-end justify-between gap-4">' +
        '<div><span class="text-xs text-slate-400">Giá phòng theo ngày & hạng phòng</span><div class="text-lg font-black text-brand-orange">Liên hệ báo giá</div></div>' +
        '<button onclick="openHotelBookingModal(\'' + h.id + '\')" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">' +
          '<i data-lucide="send" class="w-4 h-4"></i> Gửi yêu cầu đặt phòng</button>' +
      '</div></div></article>';
  }

  window.renderHotelsPage = function () {
    var f = state.hotelFilters, ds = locKS();
    return '<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">' +
      '<div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white mb-6 shadow-md">' +
        '<div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>' +
        '<div class="relative p-6 sm:p-8"><div class="flex flex-col md:flex-row md:items-center justify-between gap-4"><div>' +
          '<span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-2"><i data-lucide="building-2" class="w-3.5 h-3.5"></i> KHÁCH SẠN ROOTY ĐANG ĐẶT TẠI PHÚ QUỐC</span>' +
          '<h1 class="text-2xl sm:text-3xl font-extrabold">Khách Sạn & Resort Phú Quốc</h1>' +
          '<p class="text-sm text-emerald-100 mt-1 max-w-2xl">Chọn khách sạn và gửi yêu cầu: Rooty Trip kiểm tra phòng trống, báo giá theo ngày ở và hạng phòng, rồi mới xác nhận đặt phòng.</p></div>' +
          '<div class="flex items-center gap-2 text-xs bg-white/15 backdrop-blur border border-white/20 text-white px-4 py-3 rounded-2xl shrink-0"><i data-lucide="info" class="w-4 h-4 text-amber-300 shrink-0"></i>' +
          '<span>Đang hiển thị <strong id="rt-ks-dem">' + ds.length + '</strong> / ' + HOTELS_DATA.length + ' khách sạn</span></div></div>' +
          '<div class="mt-5 pt-4 border-t border-white/15 flex items-center gap-2 overflow-x-auto no-scrollbar"><span class="text-xs font-bold text-emerald-200 shrink-0 mr-1">Khu vực:</span>' +
          KHU.map(function (a) {
            return '<button onclick="updateHotelFilter(\'area\', \'' + a + '\')" class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold border transition ' +
              (f.area === a ? 'bg-brand-orange text-white border-brand-orange shadow' : 'bg-white/10 text-white border-white/20 hover:bg-white/20') + '">' + (a === 'ALL' ? 'Tất cả khu vực' : a) + '</button>';
          }).join('') + '</div></div></div>' +
      '<div class="grid grid-cols-1 lg:grid-cols-12 gap-6"><aside class="lg:col-span-3 space-y-5"><div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5">' +
        '<div class="flex items-center justify-between border-b border-slate-100 pb-3"><h2 class="font-extrabold text-sm text-slate-900 flex items-center gap-2"><i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-green"></i> Bộ Lọc Tìm Kiếm</h2>' +
        '<button onclick="resetHotelFilters()" class="text-xs font-semibold text-brand-orange hover:underline">Đặt lại</button></div>' +
        '<div><label for="rt-ks-ten" class="block text-xs font-bold text-slate-700 mb-2">Tìm tên khách sạn</label>' +
        // kiểu ô viết thẳng (style) — lớp Tailwind pl-9/translate không có trong CSS dựng sẵn nên biểu tượng đè chữ
        '<div style="position:relative"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="position:absolute;left:12px;top:50%;width:16px;height:16px;transform:translateY(-50%);pointer-events:none"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>' +
        '<input id="rt-ks-ten" type="search" autocomplete="off" value="' + esc(f.ten || '') + '" oninput="rtTimKS(this.value)" placeholder="VD: Wyndham, Sol, Vinpearl…" ' +
        'style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px 0 36px;font-size:13px;background:#fff;outline:none" ' +
        '></div></div>' +
        '<div><label class="block text-xs font-bold text-slate-700 mb-2">Hạng sao & loại hình</label><div class="space-y-1.5">' + radio('starTypeFilter', HANG, f.starType, 'starType', 'Tất cả') + '</div></div>' +
        '<div class="pt-3 border-t border-slate-100"><label class="block text-xs font-bold text-slate-700 mb-2">Tiện ích</label><div class="space-y-1.5">' + radio('amenityFilter', TIEN_ICH, f.amenity, 'amenity', 'Tất cả tiện ích') + '</div></div>' +
      '</div></aside><div id="rt-ks-ds" class="lg:col-span-9 space-y-5">' + dsHtml(ds) +
      '</div></div></div>';
  };

  function dsHtml(ds) {
    return ds.length ? ds.map(theKS).join('') :
      '<div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3"><h3 class="text-lg font-bold text-slate-800">Không có khách sạn khớp bộ lọc</h3>' +
      '<p class="text-xs text-slate-500">Chưa thấy khách sạn bạn cần? Gửi yêu cầu, Rooty Trip báo giá khách sạn theo tên bạn muốn.</p>' +
      '<button onclick="resetHotelFilters()" class="px-4 py-2 rounded-xl bg-brand-green text-white text-xs font-bold">Xem tất cả khách sạn</button></div>';
  }
  // Gõ tên: chỉ vẽ lại danh sách (không vẽ lại cả trang → ô nhập không mất con trỏ)
  window.rtTimKS = function (v) {
    state.hotelFilters.ten = v;
    var ds = locKS(), khung = document.getElementById('rt-ks-ds'), dem = document.getElementById('rt-ks-dem');
    if (khung) khung.innerHTML = dsHtml(ds);
    if (dem) dem.textContent = ds.length;
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  window.resetHotelFilters = function () {
    state.hotelFilters = { area: 'ALL', starType: 'ALL', maxPriceVND: 0, amenity: 'ALL', ten: '' };
    renderApp();
  };

  function oNhap(lbl, html) { return '<div><label class="block text-xs font-bold text-slate-700 mb-1">' + lbl + '</label>' + html + '</div>'; }
  var IN = 'class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"';

  function daGui(tieuDe, noiDung) {
    showModal('<div class="p-7 text-center space-y-4"><div class="w-14 h-14 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center mx-auto"><i data-lucide="send" class="w-8 h-8"></i></div>' +
      '<h3 class="text-xl font-black text-slate-900">' + tieuDe + '</h3><p class="text-xs text-slate-500">' + noiDung + '</p>' +
      '<button onclick="closeModal()" class="px-6 py-2.5 rounded-xl bg-brand-green text-white font-bold text-sm">Đóng</button></div>');
  }

  window.openHotelBookingModal = function (id) {
    var h = HOTELS_DATA.find(function (x) { return x.id === id; }) || {};
    showModal('<div class="p-6 space-y-4"><div class="flex items-start justify-between border-b border-slate-100 pb-3"><div>' +
      '<span class="text-[11px] font-bold uppercase text-brand-green">Yêu cầu đặt phòng</span><h3 class="font-extrabold text-lg text-slate-900">' + esc(h.name) + '</h3>' +
      '<p class="text-xs text-slate-500">' + esc(h.area) + (h.cancel ? ' · ' + esc(h.cancel) : '') + '</p></div>' +
      '<button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400"><i data-lucide="x" class="w-5 h-5"></i></button></div>' +
      '<form onsubmit="confirmHotelBooking(event)" class="space-y-3"><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        oNhap('Ngày nhận phòng', '<input type="date" required ' + IN + ' />') + oNhap('Ngày trả phòng', '<input type="date" required ' + IN + ' />') +
        oNhap('Hạng phòng mong muốn', '<select ' + IN + '>' + ['Để Rooty tư vấn'].concat(h.rooms || []).map(function (r) { return '<option>' + esc(r) + '</option>'; }).join('') + '</select>') +
        oNhap('Số phòng · người lớn · trẻ em', '<input type="text" placeholder="VD: 1 phòng · 2 người lớn · 1 trẻ 6 tuổi" ' + IN + ' />') +
        oNhap('Họ tên', '<input type="text" id="hbGuestName" required ' + IN + ' />') + oNhap('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
      '</div><button type="submit" class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">Gửi Yêu Cầu – Chờ Rooty Xác Nhận</button></form></div>');
  };

  window.confirmHotelBooking = function (e) {
    e.preventDefault();
    daGui('Đã Gửi Yêu Cầu Đặt Phòng', 'Yêu cầu này <strong>chưa phải xác nhận đặt phòng</strong>. Rooty Trip sẽ kiểm tra phòng trống với khách sạn, gọi hoặc nhắn Zalo báo giá; phòng chỉ được giữ khi Rooty đã xác nhận.');
  };

  /* Vé máy bay: chờ API (CMS có ô gắn API) */
  window.renderFlightsPage = function () {
    return '<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 animate-fade-in"><div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">' +
      '<div><span class="text-[11px] font-bold uppercase text-brand-green">Vé máy bay đi Phú Quốc (PQC)</span><h1 class="text-2xl font-extrabold text-slate-900 mt-1">Gửi yêu cầu vé máy bay</h1>' +
      '<p class="text-sm text-slate-600 mt-1">Rooty Trip tra chỗ và giá vé theo ngày bay, gọi hoặc nhắn Zalo báo giá trước khi xuất vé. Tra giá vé trực tiếp trên trang đang được kết nối.</p></div>' +
      '<form onsubmit="confirmFlightHold(event)" class="space-y-3"><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        oNhap('Bay từ', '<select ' + IN + '><option>TP. Hồ Chí Minh (SGN)</option><option>Hà Nội (HAN)</option><option>Đà Nẵng (DAD)</option><option>Hải Phòng (HPH)</option><option>Cần Thơ (VCA)</option><option>Nơi khác (ghi ở ghi chú)</option></select>') +
        oNhap('Loại vé', '<select ' + IN + '><option>Khứ hồi</option><option>Một chiều</option></select>') +
        oNhap('Ngày đi', '<input type="date" required ' + IN + ' />') + oNhap('Ngày về', '<input type="date" ' + IN + ' />') +
        oNhap('Số khách (người lớn · trẻ em · em bé)', '<input type="text" required placeholder="VD: 2 người lớn · 1 trẻ em" ' + IN + ' />') +
        oNhap('Ghi chú (giờ bay, hãng, hành lý)', '<input type="text" ' + IN + ' />') +
        oNhap('Họ tên', '<input type="text" required ' + IN + ' />') + oNhap('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
      '</div><button type="submit" class="w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition">Gửi Yêu Cầu Báo Giá Vé</button></form></div></div>';
  };
  window.openFlightHoldModal = function () { navigateTo('flights'); };
  window.confirmFlightHold = function (e) {
    e.preventDefault();
    daGui('Đã Gửi Yêu Cầu Vé Máy Bay', 'Rooty Trip sẽ tra chỗ và giá vé, gọi hoặc nhắn Zalo báo giá. <strong>Vé chỉ được giữ / xuất khi Rooty đã xác nhận</strong> và khách đồng ý giá.');
  };

  /* Thuê xe (chốt 09/12/2026): giá trong wiki NCC.4 là Net, chưa có bảng giá bán → không hiện giá; bỏ xe tự lái & cano charter
     (không có trong NCC.4); tên xe theo xe công ty đời 2025 */
  delete VEHICLE_PRICING.selfdrive;
  delete VEHICLE_PRICING.cano;
  var TEN_XE = { '4': 'Xe 4 chỗ', '7': 'Xe 7 chỗ (Xpander)', '16': 'Xe 16 chỗ (Hyundai Solati / Ford)', '29': 'Xe 29 chỗ (Thaco)', '45': 'Xe 45 chỗ (Thaco)' };
  Object.keys(VEHICLE_PRICING).forEach(function (k) {
    var g = VEHICLE_PRICING[k];
    Object.keys(g.routes).forEach(function (r) { Object.keys(g.routes[r].prices).forEach(function (s) { g.routes[r].prices[s] = 0; }); });
    g.seats.forEach(function (s) { if (TEN_XE[s.id]) s.label = TEN_XE[s.id]; });
  });
  var giaCu = formatPrice;
  window.formatPrice = function (v) { return v ? giaCu(v) : 'Liên hệ báo giá'; };

  if (state.currentView !== 'overview') renderApp();
})();
/* Bộ màu 11/12/2026: nút / nhãn nền vàng #f59e0b là màu sáng → chữ trắng khó đọc (nút xanh #31827b, cam #f97316 giữ chữ trắng).
 * Chữ trắng (hoặc gần trắng) nằm trên nền vàng → đổi sang chữ tối #122226 (chị Hân chọn «giữ đúng màu, chữ nút tối»).
 * Chạy lúc tải trang, khi trang vẽ thêm nội dung (thẻ tour, khung đặt, popup…) và khi tab/nút đổi trạng thái. */
(function () {
  var SANG = [[252, 211, 77], [229, 183, 51]];
  var CAM = [[249, 115, 22], [234, 88, 12]];  // chữ màu cam → vàng #fcd34d (chị Hân 11/12/2026)
  var GIA = /\d{1,3}([.,]\d{3})+\s*(đ|₫|VND)(?![a-zà-ỹ])/i;
  function so(s) { var m = String(s).match(/[\d.]+/g); return m ? m.map(Number) : null; }
  function gan(c, ds) {
    return (ds || SANG).some(function (x) { return Math.abs(x[0] - c[0]) + Math.abs(x[1] - c[1]) + Math.abs(x[2] - c[2]) < 45; });
  }
  function nen(el) {
    for (; el && el.nodeType === 1; el = el.parentElement) {
      var cs = getComputedStyle(el), b = so(cs.backgroundColor);
      if (b && (b.length < 4 || b[3] > 0.5)) return b;
      var g = /gradient/.test(cs.backgroundImage) && cs.backgroundImage.match(/rgba?\(([^)]+)\)/);  // màu đầu của nền chuyển sắc
      if (g) return so(g[1]).slice(0, 3);
    }
    return null;
  }
  function sua(goc) {
    if (!goc.querySelectorAll) return;
    [goc].concat([].slice.call(goc.querySelectorAll('*'))).forEach(function (el) {
      if (el.closest('svg')) return;
      if (el.dataset.rtChuToi) { el.style.removeProperty('color'); delete el.dataset.rtChuToi; }  // đổi trạng thái (tab, nút) → xét lại
      var c = so(getComputedStyle(el).color);
      // Giá tiền (chị Hân 11/12/2026): hồng cam đậm #e05a44 (đậm hơn #ee826c, chị Hân 11/12) — mọi chữ giá đang có màu (không tính giá gạch xám, chữ trắng trên nút)
      if (c && !el.children.length && (GIA.test(el.textContent) || el.hasAttribute('data-rt-goc') || /^Liên hệ( báo giá)?$/i.test(el.textContent.trim())) && Math.max(c[0], c[1], c[2]) - Math.min(c[0], c[1], c[2]) > 60 &&
          !/line-through/.test(getComputedStyle(el).textDecorationLine)) { el.style.setProperty('color', '#e05a44', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Chữ màu cam (không phải giá) → vàng #fcd34d
      if (c && gan(c, CAM) && el.textContent.trim()) { el.style.setProperty('color', '#fcd34d', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Tiêu đề chính H1, H2 chữ tối trên nền sáng → xanh ngọc trầm #31827b (không áp tiêu đề trong thẻ tour/vé)
      if (c && /^H[12]$/.test(el.tagName) && c[0] + c[1] + c[2] < 200 && !el.closest('article, .rt-card, [class*="card"]')) {
        var nh = nen(el);
        if (!nh || nh[0] + nh[1] + nh[2] > 690) { el.style.setProperty('color', '#31827b', 'important'); el.dataset.rtChuToi = '1'; return; }
      }
      if (!c || c[0] + c[1] + c[2] < 690) return;
      var b = nen(el);
      if (b && gan(b)) { el.style.setProperty('color', '#4a3800', 'important'); el.dataset.rtChuToi = '1'; }
    });
  }
  var cho = [], hen = 0;
  function chay() { hen = 0; var ds = cho; cho = []; ds.forEach(sua); }
  document.addEventListener('DOMContentLoaded', function () {
    sua(document.body);
    new MutationObserver(function (ms) {
      ms.forEach(function (m) {
        if (m.type === 'attributes') cho.push(m.target);
        [].forEach.call(m.addedNodes, function (n) { cho.push(n.nodeType === 1 ? n : m.target); });  // đổi chữ (tổng tiền…) → xét lại phần tử cha
      });
      if (cho.length && !hen) hen = setTimeout(chay, 300);
    }).observe(document.body, { childList: true, subtree: true, characterData: false, attributes: true, attributeFilter: ['class', 'aria-pressed', 'aria-selected'] });
  });
})();

/* Bảng xổ của mọi ô chọn (select) trên trang mới (chị Hân 12/12/2026): thay bảng xổ mặc định của trình duyệt (khung xanh,
 * chữ hệ thống) bằng bảng xổ cùng kiểu trang — bo góc, đổ bóng, dòng đang chọn có ✓ xanh. Ô chọn giữ nguyên hình dạng và giá trị;
 * chọn trong bảng = đặt giá trị cho ô + phát sự kiện change (mọi bộ lọc / tính giá chạy như cũ).
 * Chỉ áp cho chuột / bàn di (pointer: fine); điện thoại giữ bảng chọn của máy. Bàn phím: Enter / Space / Alt+↓ mở, ↑↓ chọn, Esc đóng. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var bang = null, oChon = null, dangChon = -1;

  function dong() {
    if (bang) { bang.remove(); bang = null; }
    if (oChon) { oChon.removeAttribute('data-rt-dd-mo'); oChon = null; }
  }
  function chon(s, i) {
    if (s.selectedIndex !== i) {
      s.selectedIndex = i;
      s.dispatchEvent(new Event('input', { bubbles: true }));
      s.dispatchEvent(new Event('change', { bubbles: true }));
    }
    dong();
    s.focus();
  }
  function danhDau(i) {
    if (!bang) return;
    var ds = bang.querySelectorAll('.rt-dd-o');
    ds.forEach(function (o) { o.classList.toggle('dang', +o.dataset.i === i); });
    var o = bang.querySelector('.rt-dd-o[data-i="' + i + '"]');
    if (o) o.scrollIntoView({ block: 'nearest' });
    dangChon = i;
  }
  function mo(s) {
    dong();
    oChon = s;
    s.setAttribute('data-rt-dd-mo', '1');
    var r = s.getBoundingClientRect();
    bang = document.createElement('div');
    bang.className = 'rt-dd';
    bang.setAttribute('role', 'listbox');
    var html = '', nhom = null;
    [].forEach.call(s.options, function (o, i) {
      if (o.hidden) return;
      var g = o.parentElement.tagName === 'OPTGROUP' ? o.parentElement.label : null;
      if (g !== nhom) { nhom = g; if (g) html += '<div class="rt-dd-nhom">' + g.replace(/</g, '&lt;') + '</div>'; }
      html += '<div class="rt-dd-o' + (i === s.selectedIndex ? ' on' : '') + (o.disabled ? ' tat' : '') + '" role="option" data-i="' + i + '"' +
        ' aria-selected="' + (i === s.selectedIndex) + '">' + o.textContent.replace(/</g, '&lt;') + '</div>';
    });
    bang.innerHTML = html;
    document.body.appendChild(bang);
    var cao = Math.min(bang.scrollHeight, 320), duoi = innerHeight - r.bottom - 8;
    bang.style.minWidth = Math.max(r.width, 160) + 'px';
    bang.style.maxHeight = '320px';
    bang.style.left = Math.max(8, Math.min(r.left, innerWidth - Math.max(r.width, 160) - 8)) + 'px';
    if (duoi < cao && r.top > duoi) bang.style.top = Math.max(8, r.top - cao - 6) + 'px';
    else bang.style.top = (r.bottom + 6) + 'px';
    danhDau(s.selectedIndex);
    bang.addEventListener('mousedown', function (e) { e.preventDefault(); });
    bang.addEventListener('click', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat')) chon(s, +o.dataset.i);
    });
    bang.addEventListener('mousemove', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat') && +o.dataset.i !== dangChon) danhDau(+o.dataset.i);
    });
  }

  document.addEventListener('mousedown', function (e) {
    var s = e.target.closest && e.target.closest('select');
    if (bang && !e.target.closest('.rt-dd')) { var cu = oChon; dong(); if (s && s === cu) { e.preventDefault(); return; } }
    if (!s || s.multiple || s.disabled || s.size > 1) return;
    e.preventDefault();
    s.focus();
    mo(s);
  }, true);

  document.addEventListener('keydown', function (e) {
    var s = document.activeElement;
    if (bang && oChon) {
      var ds = [].filter.call(bang.querySelectorAll('.rt-dd-o'), function (o) { return !o.classList.contains('tat'); }).map(function (o) { return +o.dataset.i; });
      var k = ds.indexOf(dangChon);
      if (e.key === 'ArrowDown') { e.preventDefault(); danhDau(ds[Math.min(ds.length - 1, k + 1)]); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); danhDau(ds[Math.max(0, k - 1)]); }
      else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chon(oChon, dangChon); }
      else if (e.key === 'Escape' || e.key === 'Tab') { dong(); }
      return;
    }
    if (s && s.tagName === 'SELECT' && !s.multiple && (e.key === 'Enter' || e.key === ' ' || (e.altKey && e.key === 'ArrowDown'))) {
      e.preventDefault();
      mo(s);
    }
  }, true);

  window.addEventListener('scroll', function (e) { if (bang && !(e.target.closest && e.target.closest('.rt-dd'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();

/* Lịch chọn ngày của mọi ô ngày (input type=date) trên trang mới (chị Hân 12/12/2026): thay lịch mặc định của trình duyệt bằng lịch
 * cùng kiểu bảng xổ (chon-dep.js) — tháng tiếng Việt, tuần bắt đầu Thứ 2, ngày ngoài khoảng min/max mờ đi, ngày đang chọn nền xanh.
 * Chọn ngày = đặt giá trị yyyy-mm-dd cho ô + phát input/change (khóa ngày, tính giá… chạy như cũ). Ô vẫn gõ tay được.
 * Chỉ áp cho chuột / bàn di; điện thoại giữ lịch của máy. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var THU = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
  var lich = null, oNgay = null, thang = null;
  function iso(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function doc(v) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], m[2] - 1, +m[3]) : null; }
  function dong() {
    if (lich) { lich.remove(); lich = null; }
    if (oNgay) { oNgay.removeAttribute('data-rt-dd-mo'); oNgay = null; }
  }
  function ve() {
    var o = oNgay, chon = o.value, min = o.min, max = o.max, homNay = iso(new Date());
    var dau = new Date(thang.getFullYear(), thang.getMonth(), 1), lech = (dau.getDay() + 6) % 7;
    var so = new Date(thang.getFullYear(), thang.getMonth() + 1, 0).getDate();
    var h = '<div class="rt-lich-dau"><button type="button" data-di="-1" aria-label="Tháng trước">‹</button>' +
      '<strong>Tháng ' + (thang.getMonth() + 1) + ', ' + thang.getFullYear() + '</strong>' +
      '<button type="button" data-di="1" aria-label="Tháng sau">›</button></div><div class="rt-lich-luoi">' +
      THU.map(function (t) { return '<span class="rt-lich-thu">' + t + '</span>'; }).join('');
    for (var i = 0; i < lech; i++) h += '<span></span>';
    for (var d = 1; d <= so; d++) {
      var v = iso(new Date(thang.getFullYear(), thang.getMonth(), d));
      var tat = (min && v < min) || (max && v > max);
      h += '<button type="button" class="rt-lich-ngay' + (v === chon ? ' on' : '') + (v === homNay ? ' nay' : '') + '"' +
        (tat ? ' disabled' : '') + ' data-v="' + v + '">' + d + '</button>';
    }
    lich.innerHTML = h + '</div><div class="rt-lich-chan"><button type="button" data-v="xoa">Xóa</button>' +
      (((!min || homNay >= min) && (!max || homNay <= max)) ? '<button type="button" data-v="' + homNay + '">Hôm nay</button>' : '') + '</div>';
  }
  function mo(o) {
    dong();
    oNgay = o;
    o.setAttribute('data-rt-dd-mo', '1');
    thang = doc(o.value) || doc(o.min) || new Date();
    thang = new Date(thang.getFullYear(), thang.getMonth(), 1);
    lich = document.createElement('div');
    lich.className = 'rt-dd rt-lich';
    lich.setAttribute('role', 'dialog');
    lich.setAttribute('aria-label', 'Chọn ngày');
    document.body.appendChild(lich);
    ve();
    var r = o.getBoundingClientRect(), cao = lich.offsetHeight, rong = lich.offsetWidth;
    lich.style.left = Math.max(8, Math.min(r.left, innerWidth - rong - 8)) + 'px';
    lich.style.top = (innerHeight - r.bottom - 8 < cao && r.top > cao + 8 ? r.top - cao - 6 : r.bottom + 6) + 'px';
    lich.addEventListener('mousedown', function (e) { e.preventDefault(); });
    lich.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      if (b.dataset.di) { thang = new Date(thang.getFullYear(), thang.getMonth() + +b.dataset.di, 1); ve(); return; }
      var v = b.dataset.v === 'xoa' ? '' : b.dataset.v, oo = oNgay;
      if (oo.value !== v) {
        oo.value = v;
        oo.dispatchEvent(new Event('input', { bubbles: true }));
        oo.dispatchEvent(new Event('change', { bubbles: true }));
      }
      dong();
    });
  }
  function laNgay(t) { return t && t.tagName === 'INPUT' && t.type === 'date' && !t.disabled && !t.readOnly; }
  document.addEventListener('mousedown', function (e) {
    if (lich && !e.target.closest('.rt-lich')) { var cu = oNgay; dong(); if (e.target === cu) { e.preventDefault(); return; } }
    if (!laNgay(e.target)) return;
    e.preventDefault();  // không mở lịch của trình duyệt
    e.target.focus();
    mo(e.target);
  }, true);
  document.addEventListener('click', function (e) { if (laNgay(e.target)) e.preventDefault(); }, true);
  document.addEventListener('keydown', function (e) {
    if (lich && e.key === 'Escape') { dong(); return; }
    if (laNgay(document.activeElement) && (e.key === 'Enter' || (e.altKey && e.key === 'ArrowDown'))) { e.preventDefault(); mo(document.activeElement); }
  }, true);
  window.addEventListener('scroll', function (e) { if (lich && !(e.target.closest && e.target.closest('.rt-lich'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();

/* Trang Dịch vụ: khung tìm (Khách sạn / Vé máy bay / Đặt xe) ra ngoài banner, đè lên mép dưới banner như các trang danh mục khác
 * (chị Hân 11/12/2026, nội dung khung giữ nguyên). Trang vẽ lại nội dung khi đổi mục → làm lại mỗi lần vẽ. */
(function () {
  function dua() {
    document.querySelectorAll('.rt-v2 section[class*="from-brand-greenDark"]').forEach(function (s) {
      var k = s.querySelector(':scope > .relative > .mt-8.bg-white');
      if (!k) return;
      var o = document.createElement('div');
      o.className = 'rt-dv-ngoai';
      k.classList.remove('mt-8');
      o.appendChild(k);
      s.after(o);
    });
  }
  document.addEventListener('DOMContentLoaded', function () {
    dua();
    var app = document.getElementById('appContent');
    if (app) new MutationObserver(dua).observe(app, { childList: true, subtree: true });
  });
})();

/* Trang Dịch vụ: /dich-vu/#khach-san · #ve-may-bay · #thue-xe (menu xổ «Dịch vụ») mở đúng mục, kể cả khi bấm menu ngay trên trang */
(function () {
  var MUC = { 'khach-san': 'hotels', 've-may-bay': 'flights', 'thue-xe': 'vehicles' };
  function mo() {
    var v = MUC[location.hash.slice(1)];
    if (v && typeof navigateTo === 'function') { navigateTo(v); window.scrollTo(0, 0); }
  }
  document.addEventListener('DOMContentLoaded', function () { setTimeout(mo, 0); });
  window.addEventListener('hashchange', mo);
})();
/* Vé máy bay (chị Hân 26/12/2026: «làm giống mẫu»): bố cục như mẫu — banner + khứ hồi / một chiều + điểm đi / đến / ngày / số khách + lọc hãng, khung giờ.
 * Chưa có API giá vé (CLAUDE.md 09/12/2026: không danh sách chuyến / giá mẫu / mã PNR giả) → chỗ danh sách chuyến của mẫu là khung «Gửi yêu cầu báo giá»
 * mang đúng lựa chọn khách vừa chọn; Rooty tra chỗ, báo giá, xác nhận rồi mới xuất vé. Gửi qua CF7 (gui.js bọc confirmFlightHold). */
window.renderFlightsPage = function () {
  var s = state.flightSearch, rt = s.tripType === 'roundtrip';
  var hang = ['ALL', 'Vietnam Airlines', 'Vietjet Air', 'Sun PhuQuoc Airways', 'Korean Air'];
  var gio = { ALL: 'Tất cả giờ bay', morning: 'Buổi sáng (06:00 - 12:00)', afternoon: 'Buổi chiều (12:00 - 18:00)', evening: 'Buổi tối (Sau 18:00)' };
  var ngay = function (d) { var p = String(d || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  var tom = [rt ? 'Khứ hồi' : 'Một chiều', (AIRPORTS[s.origin] || s.origin) + ' → Phú Quốc (PQC)', 'đi ' + ngay(s.departDate) + (rt && s.returnDate ? ' · về ' + ngay(s.returnDate) : ''),
    s.passengers + ' hành khách', 'hãng: ' + (s.airlineFilter === 'ALL' ? 'tất cả' : s.airlineFilter), 'giờ bay: ' + gio[s.timeFilter].toLowerCase()].join(' · ');
  var o = function (lbl, html) { return '<div><label class="block text-xs font-bold text-slate-600 mb-1">' + lbl + '</label>' + html + '</div>'; };
  var IN = 'class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green"';
  return '<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 animate-fade-in">' +
    '<div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm mb-6"><div class="relative bg-slate-900 text-white p-6 sm:p-8">' +
      '<img src="' + state.mediaAssets.flightsCard + '" alt="Vé máy bay đi Phú Quốc" class="absolute inset-0 w-full h-full object-cover opacity-35" />' +
      '<div class="absolute inset-0 bg-gradient-to-r from-brand-greenDark/95 via-brand-green/80 to-slate-900/50"></div>' +
      '<div class="relative flex flex-wrap items-center justify-between gap-4"><div>' +
        '<span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 bg-white/15 backdrop-blur px-3 py-1 rounded-full mb-1.5"><i data-lucide="plane" class="w-3.5 h-3.5"></i> GỬI YÊU CẦU · ROOTY TRA CHỖ &amp; BÁO GIÁ</span>' +
        '<h1 class="text-2xl sm:text-3xl font-extrabold">Vé Máy Bay Đi Phú Quốc (PQC)</h1></div>' +
        '<div class="inline-flex bg-white/15 backdrop-blur p-1 rounded-xl border border-white/20">' +
          '<button onclick="updateFlightSearch(\'tripType\', \'roundtrip\')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ' + (rt ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white') + '">Khứ hồi</button>' +
          '<button onclick="updateFlightSearch(\'tripType\', \'oneway\')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition ' + (!rt ? 'bg-brand-orange text-white shadow-sm' : 'text-white/80 hover:text-white') + '">Một chiều</button>' +
      '</div></div></div>' +
      '<div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">' +
        '<div class="lg:col-span-3"><label class="block text-xs font-bold text-slate-600 mb-1">Điểm khởi hành</label><select onchange="updateFlightSearch(\'origin\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">' +
          Object.keys(AIRPORTS).map(function (c) { return '<option value="' + c + '"' + (s.origin === c ? ' selected' : '') + '>' + AIRPORTS[c] + '</option>'; }).join('') + '</select></div>' +
        '<div class="lg:col-span-3"><label class="block text-xs font-bold text-slate-600 mb-1">Điểm đến</label><input type="text" readonly value="Phú Quốc (PQC)" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-brand-green" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Ngày đi</label><input type="date" value="' + s.departDate + '" onchange="updateFlightSearch(\'departDate\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Ngày về</label><input type="date" value="' + s.returnDate + '"' + (rt ? '' : ' disabled') + ' onchange="updateFlightSearch(\'returnDate\', this.value)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-brand-green disabled:bg-slate-100 disabled:text-slate-400" /></div>' +
        '<div class="lg:col-span-2"><label class="block text-xs font-bold text-slate-600 mb-1">Số hành khách</label><select onchange="updateFlightSearch(\'passengers\', Number(this.value))" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-green">' +
          [1, 2, 3, 4, 5, 6].map(function (n) { return '<option value="' + n + '"' + (s.passengers === n ? ' selected' : '') + '>' + n + ' Hành khách</option>'; }).join('') + '</select></div>' +
      '</div></div>' +
    '<div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 flex flex-wrap items-center justify-between gap-4"><div class="flex flex-wrap items-center gap-2"><span class="text-xs font-bold text-slate-500">Hãng bay:</span>' +
      hang.map(function (al) { return '<button onclick="updateFlightSearch(\'airlineFilter\', \'' + al + '\')" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ' + (s.airlineFilter === al ? 'bg-brand-green text-white border-brand-green' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-brand-green') + '">' + (al === 'ALL' ? 'Tất cả hãng' : al) + '</button>'; }).join('') +
      '</div><div class="flex items-center gap-2"><span class="text-xs font-bold text-slate-500">Khung giờ:</span><select onchange="updateFlightSearch(\'timeFilter\', this.value)" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-700">' +
      Object.keys(gio).map(function (k) { return '<option value="' + k + '"' + (s.timeFilter === k ? ' selected' : '') + '>' + gio[k] + '</option>'; }).join('') + '</select></div></div>' +
    '<div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm"><div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">' +
      '<div class="flex items-start gap-3.5 lg:w-2/5"><div class="w-12 h-12 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center shrink-0"><i data-lucide="plane" class="w-6 h-6"></i></div>' +
        '<div><h3 class="font-extrabold text-slate-900 text-base">Gửi yêu cầu báo giá vé</h3><p class="text-xs text-slate-500 mt-1 leading-relaxed">Rooty Trip tra chỗ và giá vé các hãng theo hành trình bạn chọn, gọi hoặc nhắn Zalo báo giá. <strong>Vé chỉ được giữ / xuất khi Rooty đã xác nhận</strong> và bạn đồng ý giá. Tra giá vé trực tiếp trên trang đang được kết nối.</p>' +
        '<div class="mt-3 text-xs font-semibold text-brand-green bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 flex items-start gap-1.5"><i data-lucide="route" class="w-4 h-4 shrink-0"></i><span>' + tom + '</span></div></div></div>' +
      '<form onsubmit="confirmFlightHold(event)" class="lg:w-3/5 grid grid-cols-1 sm:grid-cols-2 gap-3">' +
        '<input type="text" readonly tabindex="-1" name="Hành trình" aria-label="Hành trình" value="' + tom.replace(/"/g, '') + '" class="hidden" />' +
        o('Họ tên', '<input type="text" required placeholder="Nguyễn Thị Lan" ' + IN + ' />') + o('Số điện thoại / Zalo', '<input type="tel" required placeholder="09xxxxxxxx" ' + IN + ' />') +
        '<div class="sm:col-span-2">' + o('Ghi chú (giờ bay mong muốn, hành lý, trẻ em / em bé)', '<input type="text" ' + IN + ' />') + '</div>' +
        '<button type="submit" class="sm:col-span-2 w-full py-3 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-extrabold text-sm shadow transition inline-flex items-center justify-center gap-2"><i data-lucide="send" class="w-4 h-4"></i> Gửi Yêu Cầu Báo Giá Vé</button>' +
      '</form></div></div>' +
  '</div>';
};
/* Ngày mặc định của mẫu (20/12/2026) đã qua → ngày đi = hôm nay + 7, ngày về = + 3 đêm; ô ngày đã qua trên trang (tìm nhanh) cũng đẩy lên */
(function () {
  var iso = function (n) { var d = new Date(); d.setDate(d.getDate() + n); return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); };
  var hom = iso(0), s = state.flightSearch;
  if (!s.departDate || s.departDate < hom) { s.departDate = iso(7); s.returnDate = iso(10); }
  var sua = function () { document.querySelectorAll('.rt-v2 input[type="date"], #modalContainer input[type="date"], #modalContainer input[type="datetime-local"]').forEach(function (i) { if (i.value && i.value.slice(0, 10) < hom) i.value = i.type === 'datetime-local' ? iso(7) + i.value.slice(10) : iso(7); }); };
  sua();
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(sua).observe(app, { childList: true, subtree: true });
  var mc = document.getElementById('modalContainer');
  if (mc) new MutationObserver(sua).observe(mc, { childList: true, subtree: true });
  if (typeof renderApp === 'function' && state.currentView === 'flights') renderApp();
})();
/* Thuê xe (chị Hân 26/12/2026: «lấy xe của công ty thôi»): bảng giá xe công ty từ 01/01/2027 (CMS · window.RT_DV_XE, nạp từ wiki NCC.4 «Giá xe Cty từ 1.1.2027»).
 * Giao diện giữ của mẫu (nút tuyến, bảng giá theo tuyến, máy tính cước bên phải); mỗi tuyến = 1 nút, mỗi khu đón = 1 dòng, giá theo xe 7 / 16 / 29 / 45 chỗ.
 * Ô trống / 0 = «Liên hệ báo giá». Ngày đón trước mốc áp dụng = «Liên hệ báo giá». Đặt xe vẫn là gửi yêu cầu chờ Rooty xác nhận. */
(function () {
  var X = window.RT_DV_XE || {}, N = X.nhom || [];
  if (!N.length || typeof VEHICLE_PRICING === 'undefined') return;
  var XE = [{ id: '7', label: 'Xe 7 chỗ (Xpander)' }, { id: '16', label: 'Xe 16 chỗ (Hyundai Solati / Ford)' }, { id: '29', label: 'Xe 29 chỗ (Thaco)' }, { id: '45', label: 'Xe 45 chỗ (Thaco)' }];
  var ICON = ['plane-landing', 'ship', 'map', 'map-pin', 'ferris-wheel', 'map-pin', 'mountain', 'map-pin', 'gauge'];
  Object.keys(VEHICLE_PRICING).forEach(function (k) { delete VEHICLE_PRICING[k]; });
  N.forEach(function (n, i) {
    var routes = {};
    n.dong.forEach(function (d, j) { routes['r' + j] = { name: d.khu, prices: { '7': d.g7 || 0, '16': d.g16 || 0, '29': d.g29 || 0, '45': d.g45 || 0 } }; });
    VEHICLE_PRICING[i ? 'xe' + i : 'airport'] = { label: n.ten, tab: n.ten, ghi: n.ghi, icon: ICON[i] || 'car-front', unitLabel: n.don_vi || 'chuyến', routes: routes, seats: XE };
  });
  var dau = Object.keys(VEHICLE_PRICING)[0];
  state.vehicleTab = dau;
  state.calcState = { category: dau, routeId: Object.keys(VEHICLE_PRICING[dau].routes)[0], seatType: '7', days: 1 };

  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); };
  var ngay = function (s) { var p = String(s || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; };
  var goc = window.renderVehiclesPage;
  window.renderVehiclesPage = function () {
    var g = VEHICLE_PRICING[state.calcState.category] || VEHICLE_PRICING[dau], out = goc();
    var ghiTuyen = g.ghi ? '<p class="text-xs text-slate-500 -mt-2 mb-4">' + esc(g.ghi) + '</p>' : '';
    out = out.replace(esc(VEHICLE_PRICING[state.vehicleTab].label) + '</h2>', esc(VEHICLE_PRICING[state.vehicleTab].label) + '</h2>' + ghiTuyen);
    var khu = String(X.khu || '').split(/\r?\n/).filter(Boolean).map(function (d) { var p = d.split('|'); return '<li><strong>' + esc(p[0].trim()) + ':</strong> ' + esc((p[1] || '').trim()) + '</li>'; }).join('');
    var note = '<div class="text-[11px] leading-relaxed text-slate-600 bg-slate-50 border border-slate-200 rounded-xl p-3">' +
      (X.tu ? '<p class="font-bold text-slate-800 mb-1">Bảng giá xe công ty · ngày đi từ ' + ngay(X.tu) + '</p>' : '') + '<p>' + esc(X.ghi || '') + '</p>' +
      (khu ? '<details class="mt-1.5"><summary class="cursor-pointer font-bold text-brand-green">Khu đón gồm những chỗ nào?</summary><ul class="mt-1 space-y-0.5">' + khu + '</ul></details>' : '') + '</div>';
    return out.replace('<!-- Summary Box -->', note + '<!-- Summary Box -->');
  };

  /* Hộp đặt xe: dòng dưới tiêu đề ghi «tuyến · đón: khu» (mẫu chỉ có tên khu) — gửi kèm email */
  var gocM = window.openVehicleBookingModal;
  window.openVehicleBookingModal = function () {
    gocM.apply(window, arguments);
    var p = document.querySelector('#modalContainer h3 + p'), g = VEHICLE_PRICING[state.calcState.category];
    if (p && g) p.textContent = g.label + ' · đón: ' + p.textContent;
  };

  /* Ô «Thuê xe» ở khung tìm nhanh trang Tổng quan: lựa chọn theo đúng tuyến trong bảng giá */
  var ds = Object.keys(VEHICLE_PRICING).map(function (k) { return '<option value="' + k + '">' + esc(VEHICLE_PRICING[k].label) + '</option>'; }).join('');
  var sua = function () {
    var s = document.getElementById('qsVehicleCategory');
    if (s && !s.querySelector('option[value="' + dau + '"][data-rt]')) { s.innerHTML = ds; if (s.firstChild) s.firstChild.setAttribute('data-rt', '1'); }
  };
  sua();
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(sua).observe(app, { childList: true, subtree: true });

  /* Ngày đón trong form đặt xe trước mốc áp dụng → báo «Liên hệ báo giá» ngay trong form */
  document.addEventListener('change', function (e) {
    var i = e.target;
    if (!X.tu || !i.matches || !i.matches('#modalContainer input[type="datetime-local"]')) return;
    var p = i.closest('form'), b = p && p.querySelector('.rt-xe-moc');
    if (!b) { b = document.createElement('p'); b.className = 'rt-xe-moc rt-dv-loi'; i.parentNode.appendChild(b); }
    b.textContent = i.value && i.value.slice(0, 10) < X.tu ? 'Bảng giá áp dụng từ ' + ngay(X.tu) + ' — ngày này Rooty sẽ báo giá riêng.' : '';
  });

  if (state.currentView === 'vehicles' && typeof renderApp === 'function') renderApp();
})();
RTDV;
?>
</script>
<script id="rt-dv-gui">
<?php echo <<<'RTDV'
/* Trang Dịch vụ: 4 form (đặt phòng, vé máy bay, đặt xe, gọi lại) gửi thật qua Contact Form 7 (form ẩn .rt-dv-cf7) rồi mới hiện lời «đã gửi yêu cầu» của trang.
 * Bản local chỉ hiện thông báo, không gửi đi đâu. Chống spam: Turnstile của form CF7; cần bấm xác minh thì hiện ô xác minh ngay trong form đang gửi. */
(function () {
  var cf = document.querySelector('.rt-dv-cf7 form.wpcf7-form');
  var LOAI = { confirmHotelBooking: 'Đặt phòng khách sạn', confirmFlightHold: 'Vé máy bay', confirmVehicleBooking: 'Đặt xe đưa đón', submitQuickCallback: 'Gọi lại tư vấn' };
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';

  function nhanCua(el, form) {
    var l = el.id && form.querySelector('label[for="' + el.id + '"]');
    for (var p = el.parentElement; !l && p && p !== form; p = p.parentElement) l = p.querySelector(':scope > label');
    return ((l && l.textContent) || el.placeholder || el.name || '').replace(/\s+/g, ' ').replace(/\*/g, '').trim();
  }
  function thu(form) {
    var x = { ten: '', sdt: '', dong: [] };
    form.querySelectorAll('input, select, textarea').forEach(function (el) {
      if (/^(hidden|submit|button)$/.test(el.type) || el.closest('.rt-ts')) return;
      if (/^(checkbox|radio)$/.test(el.type) && !el.checked) return;
      var v = String(el.value || '').trim(), t = nhanCua(el, form);
      if (!v) return;
      if (!x.ten && /họ tên|tên người|họ và tên/i.test(t)) x.ten = v;
      if (!x.sdt && (el.type === 'tel' || /điện thoại|zalo/i.test(t))) x.sdt = v;
      x.dong.push((t || 'Thông tin') + ': ' + v);
    });
    return x;
  }
  /* tóm tắt trong hộp đặt (tuyến, xe, cước tạm tính…) nằm ngoài form → gửi kèm */
  function tomTat(form) {
    var m = form.closest('#modalContainer');
    if (!m) return [];
    return [].slice.call(m.querySelectorAll('p')).filter(function (p) { return !form.contains(p) && p.textContent.trim(); }).map(function (p) { return p.textContent.replace(/\s+/g, ' ').trim(); });
  }
  function loi(form, t) {
    var p = form.querySelector('.rt-dv-loi');
    if (!p) { p = document.createElement('p'); p.className = 'rt-dv-loi'; var n = form.querySelector('button[type="submit"]'); n ? n.before(p) : form.appendChild(p); }
    p.textContent = t; p.hidden = !t;
  }
  function nut(form, ban) { var n = form.querySelector('button[type="submit"]'); if (n) n.disabled = ban; }

  function gui(form, loai, x, xong) {
    if (!cf) { loi(form, 'Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var tieu = ((form.closest('#modalContainer, #globalModal') || document).querySelector('h3, h1') || {}).textContent || '';
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', x.ten); set('dien-thoai', x.sdt);
    set('noi-dung', ['[Dịch vụ] ' + loai + (tieu ? ' – ' + tieu.trim() : ''), '(trang /dich-vu/ – giao diện mới)'].concat(tomTat(form), x.dong).join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(form, ''); nut(form, true);
      var w = cf.closest('.wpcf7') || cf.parentNode;
      var bo = function () { ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (k) { w.removeEventListener(k, nghe); }); nut(form, false); };
      var nghe = function (ev) {
        bo();
        if (ev.type === 'wpcf7mailsent') { xong(); return; }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi(form, (m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        if (window.turnstile && form.querySelector('.rt-ts')) try { turnstile.reset(form.querySelector('.rt-ts')); } catch (e) {}
      };
      ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    // chưa có mã chống spam → hiện ô xác minh ngay trong form, xác minh xong tự gửi
    var o = form.querySelector('.rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts';
      var n = form.querySelector('button[type="submit"]'); n ? n.before(o) : form.appendChild(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi(form, 'Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  }

  Object.keys(LOAI).forEach(function (fn) {
    var goc = window[fn];
    if (typeof goc !== 'function') return;
    window[fn] = function (e) {
      if (e && e.preventDefault) e.preventDefault();
      var form = e && e.target && e.target.closest ? e.target.closest('form') : null;
      if (!form) return goc.apply(window, arguments);
      var x = thu(form), args = arguments;
      if (!x.ten || !x.sdt) { loi(form, 'Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
      gui(form, LOAI[fn], x, function () { goc.apply(window, args); });
    };
  });
})();
RTDV;
?>
</script>
	<?php
	get_footer();
	exit;
} );
