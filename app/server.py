#!/usr/bin/env python3
"""
Rooty SEO Production — trang theo dõi dây chuyền, lưu dữ liệu trên Lark Base.

Chạy:  python app/server.py            → mở http://localhost:8010
Cấu hình Lark trong file .env ở thư mục rooty-seo-production (xem .env.example).
Chưa có .env → chạy chế độ DEMO, dữ liệu lưu tạm ở app/demo-data.json.

Chỉ dùng thư viện chuẩn của Python.
"""
from __future__ import annotations

import html
from html.parser import HTMLParser
import json
import os
import re
import sys
import threading
import time
import urllib.error
import urllib.parse
import urllib.request
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

APP_DIR = Path(os.path.abspath(__file__)).parent
ROOT = APP_DIR.parent
sys.path.insert(0, str(APP_DIR))
import tables as TB  # noqa: E402  — 10 bảng theo 10 bước SEO
STATIC = APP_DIR / "static"
PORT = int(os.environ.get("PORT", "8010"))

# ------------------------------------------------------------------ cấu hình dây chuyền

STAGES = [
    "Hàng đợi", "1 · Nghiên cứu", "2 · Dàn ý", "3 · Viết nháp",
    "4 · Kiểm chứng", "5 · Brief ảnh", "6 · Chuốt giọng", "Đã đăng",
]
STATUSES = ["Đang làm", "Bị trả về", "Cần người", "Chờ duyệt", "Đã đăng"]
# Hai loại bài (chị Hân 14/12/2026): viết trong dây chuyền đi đủ 8 trạm; bài viết sẵn ở ngoài (Google Docs, CTV…)
# không qua trạm nghiên cứu/dàn ý/viết nháp — Hàng đợi → Kiểm chuẩn → Đã đăng. Nhưng vẫn phải qua đủ 4 cổng (chị Hân
# 14/12/2026): rời «Kiểm chuẩn» khi chấm GEO qua cửa chặn + Cổng 1, 2, 3, 4 đều PASS (chấm trên bài đã viết).
KINDS_BAI = ["Viết trong dây chuyền", "Bài viết sẵn (chỉ kiểm)"]
EXT = KINDS_BAI[1]
EXT_STAGES = ["Hàng đợi", "Kiểm chuẩn", "Đã đăng"]
EXT_GATES = ["Cổng 1", "Cổng 2", "Cổng 3", "Cổng 4"]
PAGE_TYPES = ["Cẩm nang địa điểm", "Bảng giá", "So sánh", "Lịch trình", "Danh sách", "Trang tour/combo", "Trang thương hiệu"]
GATE_RESULTS = ["Chưa chấm", "PASS", "FAIL"]
INTENTS = ["Thông tin", "Điều hướng", "Cân nhắc", "Mua"]
# Định dạng phù hợp theo ý định tìm kiếm (Bước 6)
INTENT_FORMATS = {
    "Thông tin": ["Bài blog / cẩm nang", "Hướng dẫn từng bước", "Checklist"],
    "Điều hướng": ["Trang thương hiệu / giới thiệu", "Trang liên hệ"],
    "Cân nhắc": ["Bài so sánh", "Review / đánh giá", "Top list"],
    "Mua": ["Trang tour / sản phẩm", "Trang danh mục", "Landing page"],
}
FORMATS = [f for fs in INTENT_FORMATS.values() for f in fs]
SERP_FEATURES = ["Featured Snippet", "People Also Ask", "Local Pack (bản đồ)", "Video", "Hình ảnh", "Quảng cáo", "AI Overview", "Sitelinks"]
# Muốn rời trạm (key) thì cổng (value) phải PASS
GATE_TO_LEAVE = {"2 · Dàn ý": "Cổng 1", "3 · Viết nháp": "Cổng 2", "4 · Kiểm chứng": "Cổng 3", "6 · Chuốt giọng": "Cổng 4"}
BOARD_STAGES = STAGES[:1] + ["Kiểm chuẩn"] + STAGES[1:]   # cột trên bảng: cả hai loại bài
GATE_FILES = {
    "Cổng 1": "cong-1-dan-y.md", "Cổng 2": "cong-2-ban-nhap.md",
    "Cổng 3": "cong-3-kiem-chung.md", "Cổng 4": "cong-4-nguoi-duyet.md",
}

T_BAI = "Bài viết"
T_LOG = "Nhật ký"
T_VIEC = "Việc SEO"
T_FACT = "Sổ dữ kiện"     # cổng 3: mỗi dữ kiện (câu có số) của bài → 1 dòng: nguồn, ngày lấy, hiệu lực, độ tin cậy, kết quả
T_VER = "Phiên bản bài"   # mỗi lần chấm bản nháp chị chọn lưu → 1 dòng (lịch sử để đối chiếu)

QT_DIR = ROOT / "quy-trinh"
try:
    QT = json.loads((QT_DIR / "cong-doan.json").read_text(encoding="utf-8"))
except (OSError, json.JSONDecodeError):
    QT = {"mang": {}, "pha": [], "cong_doan": []}
MANG = list(QT["mang"].keys())
PHA = QT["pha"]
VIEC_STATUS = ["Chưa làm", "Đang làm", "Xong", "Bị chặn", "Không áp dụng"]
# chỉ số app tự đo được cho việc trong kế hoạch (cột «Chỉ số» + «Mục tiêu» → app điền «Hiện tại»)
METRICS = ["GSC lượt nhấp 28 ngày", "GSC lượt hiển thị 28 ngày", "Số từ khoá top 10 (GSC)", "Số từ khoá top 3 (GSC)",
           "Phiên organic 28 ngày (GA4)", "Chuyển đổi organic 28 ngày (GA4)", "Số bài đã đăng", "Số link nội bộ đang live",
           "Số backlink đang live", "Số đánh giá Google", "Số trang đích đạt onpage", "Số trang qua cửa chặn GEO",
           "Từ khoá trong top (GSC)", "Trang đạt kiểm (đăng + link nội bộ)"]  # 2 chỉ số cuối đo theo từng việc

# Kiểu trường Lark Base: 1 văn bản · 3 chọn một · 5 ngày
def _sel(opts):
    return {"options": [{"name": o} for o in opts]}

SCHEMA = {
    T_BAI: [
        ("Từ khoá", 1, None),          # trường đầu tiên = trường chính
        ("Slug", 1, None),
        ("Trạm", 3, _sel(BOARD_STAGES)),
        ("Loại bài", 3, _sel(KINDS_BAI)),
        ("Trạng thái", 3, _sel(STATUSES)),
        ("Loại trang", 3, _sel(PAGE_TYPES)),
        ("Người phụ trách", 1, None),
        ("Hạn", 5, {"date_formatter": "yyyy/MM/dd"}),
        ("Cổng 1", 3, _sel(GATE_RESULTS)),
        ("Cổng 2", 3, _sel(GATE_RESULTS)),
        ("Cổng 3", 3, _sel(GATE_RESULTS)),
        ("Cổng 4", 3, _sel(GATE_RESULTS)),
        ("Chi tiết cổng", 1, None),
        ("Link bài", 1, None),
        ("Ghi chú", 1, None),
        ("Cập nhật lúc", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
        # Bước 6 · Search Intent & SERP
        ("Ý định", 3, _sel(INTENTS)),
        ("Định dạng", 3, _sel(FORMATS)),
        ("SERP: loại trang top 10", 1, None),
        ("SERP: tính năng", 1, None),
        ("Câu hỏi khách hay hỏi", 1, None),
        ("Kiểm nội dung", 1, None),
        ("Điểm nội dung", 2, {"formatter": "0"}),
        # GEO · AI Search
        ("Điểm GEO", 2, {"formatter": "0"}),
        ("Chấm GEO", 1, None),
        ("Link bản nháp", 1, None),     # Google Docs viết bên ngoài, app chấm GEO trước khi đăng
    ],
    T_VIEC: [
        ("Công đoạn", 1, None),        # trường chính
        ("Mã", 1, None),
        ("Mảng", 3, _sel(MANG)),
        ("Pha", 3, _sel(PHA)),
        ("Từ tháng", 2, {"formatter": "0"}),
        ("Đến tháng", 2, {"formatter": "0"}),
        ("Cửa chặn", 3, _sel(["Có", "Không"])),
        ("Trạng thái", 3, _sel(VIEC_STATUS)),
        ("Người phụ trách", 1, None),
        ("Hạn", 5, {"date_formatter": "yyyy/MM/dd"}),
        ("Đầu ra", 1, None),
        ("Kết quả / link", 1, None),
        ("Ghi chú", 1, None),
        ("Cập nhật lúc", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
        ("Xong lúc", 5, {"date_formatter": "yyyy/MM/dd"}),
        ("Kiểm lại", 1, None),          # kết quả từng mốc kiểm lại: «Tuần 2 · 07/12: …»
        ("Xong khi", 1, None),          # web khác có kế hoạch riêng; trống thì lấy từ cong-doan.json
        ("Chỉ số", 3, _sel(METRICS)),   # app tự đo → «Hiện tại»
        ("Mục tiêu", 2, {"formatter": "0"}),
        ("Hiện tại", 2, {"formatter": "0"}),
        ("Đo lúc", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
        ("Kết quả đo", 1, None),        # chi tiết lần đo: từ khoá nào ở vị trí mấy, thiếu link nào…
        ("Từ khoá theo dõi", 1, None),  # «Từ khoá trong top»: danh sách cách nhau «;»
        ("Top", 2, {"formatter": "0"}),  # vị trí cần đạt (VD 3 = top 3)
        ("URL", 1, None),               # «Trang đạt kiểm»: đường dẫn trang trong kế hoạch
        ("Link nội bộ bắt buộc", 1, None),
        ("Title dự kiến", 1, None),
        ("Nguồn kế hoạch", 1, None),    # bảng sheet sinh ra việc này (một trang có thể nằm ở 2 sheet)
    ],
    T_VER: [
        ("Phiên bản", 1, None),         # trường chính: «slug · dd/mm HH:MM»
        ("Mã bài", 1, None),            # record_id bài trong bảng Bài viết
        ("Slug", 1, None),
        ("Từ khoá", 1, None),
        ("Lúc", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
        ("Nguồn", 3, _sel(["Dán bài", "Google Docs"])),
        ("Link", 1, None),
        ("Điểm GEO", 2, {"formatter": "0"}),
        ("Cửa chặn", 3, _sel(["Qua", "Chưa qua"])),
        ("Số từ", 2, {"formatter": "0"}),
        ("Ghi chú", 1, None),
        ("Chấm GEO", 1, None),
        ("Nội dung", 1, None),          # HTML gọn (chỉ thẻ tiêu đề, đoạn, danh sách, bảng, link) — chấm lại / dán lại được
    ],
    T_FACT: [
        ("Câu trong bài", 1, None),     # trường chính
        ("Mã bài", 1, None),
        ("Slug", 1, None),
        ("Loại", 3, _sel(["Giá", "Giờ / lịch", "Khoảng cách / thời gian", "Số liệu"])),
        ("Kết quả", 3, _sel(["Chưa kiểm", "Đúng", "Sai", "Lỗi thời", "Không tìm được nguồn"])),
        ("Bản đúng", 1, None),
        ("Nguồn", 1, None),
        ("Link nguồn", 1, None),
        ("Ngày lấy", 1, None),          # dd/mm/yyyy
        ("Ngày hiệu lực", 1, None),
        ("Độ tin cậy", 3, _sel(["cao", "vừa", "thấp"])),
        ("Còn trong bài", 3, _sel(["Có", "Không"])),
        ("Người xác nhận", 1, None),
        ("Phiên bản", 1, None),         # dấu bản bài (theo lần chấm GEO) lúc tách
        ("Ghi chú", 1, None),
        ("Cập nhật lúc", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
    ],
    T_LOG: [
        ("Nội dung", 1, None),
        ("Slug", 1, None),
        ("Trạm", 1, None),
        ("Kết quả", 1, None),
        ("Thời gian", 5, {"date_formatter": "yyyy/MM/dd HH:mm"}),
    ],
}


for _k, _t in TB.TABLES.items():
    SCHEMA[_t["name"]] = TB.lark_fields(_k)


def load_env() -> dict:
    env = {}
    f = ROOT / ".env"
    if f.exists():
        for line in f.read_text(encoding="utf-8").splitlines():
            line = line.strip()
            if line and not line.startswith("#") and "=" in line:
                k, v = line.split("=", 1)
                env[k.strip()] = v.strip().strip('"').strip("'")
    for k in ("LARK_APP_ID", "LARK_APP_SECRET", "LARK_BASE_TOKEN", "LARK_DOMAIN", "PROJECT_START", "SITE_URL", "PAGESPEED_API_KEY",
              "GOOGLE_SA_KEY", "GOOGLE_SA_JSON", "GSC_SITE", "GA4_PROPERTY", "WP_USER", "WP_APP_PASSWORD"):
        if os.environ.get(k):
            env[k] = os.environ[k]
    # Chạy trong Marketing Hub: LARK_BASE_TOKEN là biến chung của các app khác trong Hub,
    # nên Base của app SEO khai bằng tên riêng SEO_LARK_BASE_TOKEN.
    if os.environ.get("SEO_LARK_BASE_TOKEN"):
        env["LARK_BASE_TOKEN"] = os.environ["SEO_LARK_BASE_TOKEN"]
    return env


def _gate_item(gid, text, required):
    """Tách nhãn cách kiểm cuối dòng: [MÁY · h2q] / [AI] / [KẾT HỢP · srcend] / [NGƯỜI]."""
    m = re.search(r"\s*\[(MÁY|AI|NGƯỜI|KẾT HỢP)(?:\s*·\s*([a-z0-9_]+))?\]\s*$", text)
    method, key = (m.group(1), m.group(2) or "") if m else ("NGƯỜI", "")
    return {"id": gid, "text": text[:m.start()].strip() if m else text.strip(), "required": required, "method": method, "key": key}


def parse_gates() -> dict:
    """Đọc tiêu chí từng cổng từ gates/*.md → {Cổng N: [{id, text, required, method, key}]}"""
    out = {}
    for gate, fname in GATE_FILES.items():
        items = []
        p = ROOT / "gates" / fname
        if p.exists():
            for line in p.read_text(encoding="utf-8").splitlines():
                m = re.match(r"^\s*(\d+)\.\s+(\(B\)\s*)?(.+)$", line)
                if m:
                    items.append(_gate_item(f"{gate}-{m.group(1)}", m.group(3), bool(m.group(2))))
                    continue
                m = re.match(r"^\s*\[ \]\s+(.+)$", line)
                if m:  # cổng 4 (người duyệt): mọi dòng đều bắt buộc
                    items.append(_gate_item(f"{gate}-{len(items)+1}", m.group(1), True))
        out[gate] = items
    return out


# ------------------------------------------------------------------ kho dữ liệu

class StoreError(Exception):
    pass


class LocalStore:
    """Chế độ demo: lưu vào file JSON, cùng giao diện với LarkStore."""
    mode = "demo"

    def __init__(self, path: Path):
        self.path = path
        self.lock = threading.Lock()
        if not path.exists():
            self._save({T_BAI: [], T_LOG: []})
            self._seed()

    def _load(self):
        return json.loads(self.path.read_text(encoding="utf-8"))

    def _save(self, data):
        self.path.write_text(json.dumps(data, ensure_ascii=False, indent=1), encoding="utf-8")

    def _seed(self):
        now = int(time.time() * 1000)
        demo = [
            ("tour 4 đảo phú quốc nên đi 3 đảo hay 4 đảo", "tour-3-dao-hay-4-dao-phu-quoc", "2 · Dàn ý", "Đang làm", "So sánh", {"Cổng 1": "FAIL"}),
            ("chi phí du lịch phú quốc 3 ngày 2 đêm", "chi-phi-du-lich-phu-quoc-3n2d", "1 · Nghiên cứu", "Đang làm", "Bảng giá", {}),
            ("thị trấn hoàng hôn phú quốc", "thi-tran-hoang-hon-phu-quoc", "6 · Chuốt giọng", "Chờ duyệt", "Cẩm nang địa điểm", {"Cổng 1": "PASS", "Cổng 2": "PASS", "Cổng 3": "PASS"}),
            ("du lịch phú quốc với trẻ nhỏ", "du-lich-phu-quoc-voi-tre-nho", "Hàng đợi", "Đang làm", "Lịch trình", {}),
            ("chính sách huỷ đổi tour rooty trip", "chinh-sach-huy-doi-tour", "3 · Viết nháp", "Cần người", "Trang thương hiệu", {"Cổng 1": "PASS", "Cổng 2": "FAIL"}),
        ]
        for kw, slug, stage, status, ptype, gates in demo:
            f = {"Từ khoá": kw, "Slug": slug, "Trạm": stage, "Trạng thái": status, "Loại trang": ptype,
                 "Người phụ trách": "", "Cập nhật lúc": now}
            for g in GATE_FILES:
                f[g] = gates.get(g, "Chưa chấm")
            self.create(T_BAI, f)
        self.create(T_LOG, {"Nội dung": "Khởi tạo dữ liệu demo", "Slug": "", "Trạm": "", "Kết quả": "", "Thời gian": now})

    def setup(self):
        return {"ok": True, "message": "Chế độ demo không cần khởi tạo bảng."}

    def list(self, table):
        with self.lock:
            return self._load().get(table, [])

    def create(self, table, fields):
        with self.lock:
            data = self._load()
            rec = {"record_id": f"rec{int(time.time()*1e6)}", "fields": fields}
            data.setdefault(table, []).append(rec)
            self._save(data)
            return rec

    def update(self, table, record_id, fields):
        with self.lock:
            data = self._load()
            for r in data.get(table, []):
                if r["record_id"] == record_id:
                    r["fields"].update(fields)
                    self._save(data)
                    return r
        raise StoreError("Không tìm thấy bản ghi")

    def create_many(self, table, records):
        with self.lock:
            data = self._load()
            base = int(time.time() * 1e6)
            out = [{"record_id": f"rec{base + i}", "fields": f} for i, f in enumerate(records)]
            data.setdefault(table, []).extend(out)
            self._save(data)
            return out

    def update_many(self, table, updates: dict):
        with self.lock:
            data = self._load()
            for r in data.get(table, []):
                if r["record_id"] in updates:
                    r["fields"].update(updates[r["record_id"]])
            self._save(data)
            return len(updates)

    def delete(self, table, record_id):
        with self.lock:
            data = self._load()
            before = len(data.get(table, []))
            data[table] = [r for r in data.get(table, []) if r["record_id"] != record_id]
            if len(data[table]) == before:
                raise StoreError("Không tìm thấy bản ghi")
            self._save(data)
            return {"ok": True}


class LarkStore:
    """Đọc/ghi Lark Base (Bitable) qua Open API."""
    mode = "lark"

    def __init__(self, env: dict):
        self.app_id = env["LARK_APP_ID"]
        self.app_secret = env["LARK_APP_SECRET"]
        self.base = env["LARK_BASE_TOKEN"]
        self.domain = env.get("LARK_DOMAIN") or "https://open.larksuite.com"
        self._token, self._token_exp = None, 0
        self._tables: dict[str, str] = {}
        self.lock = threading.Lock()
        # Bộ nhớ tạm cho list(): bảng lớn (Từ khoá ~16 nghìn dòng) đọc từ Lark mất ~25 giây,
        # quá sát mốc 30 giây Marketing Hub cắt yêu cầu. Ghi qua app thì xoá ngay; người sửa
        # thẳng trên Lark thì thấy sau tối đa CACHE_TTL giây.
        self._cache: dict[str, tuple[float, list]] = {}
        self._cache_lock: dict[str, threading.Lock] = {}

    # -- HTTP
    def _req(self, method, path, body=None, auth=True):
        url = self.domain.rstrip("/") + path
        headers = {"Content-Type": "application/json; charset=utf-8"}
        if auth:
            headers["Authorization"] = "Bearer " + self._tenant_token()
        data = json.dumps(body).encode() if body is not None else None
        req = urllib.request.Request(url, data=data, method=method, headers=headers)
        try:
            with urllib.request.urlopen(req, timeout=30) as r:
                res = json.loads(r.read().decode())
        except urllib.error.HTTPError as e:
            try:
                res = json.loads(e.read().decode())
            except Exception:
                raise StoreError(f"Lark trả lỗi HTTP {e.code}")
        except urllib.error.URLError as e:
            raise StoreError(f"Không kết nối được Lark: {e.reason}")
        if res.get("code", 0) != 0:
            raise StoreError(f"Lark lỗi {res.get('code')}: {res.get('msg')}")
        return res.get("data", res)

    def _tenant_token(self):
        if self._token and time.time() < self._token_exp - 60:
            return self._token
        url = self.domain.rstrip("/") + "/open-apis/auth/v3/tenant_access_token/internal"
        body = json.dumps({"app_id": self.app_id, "app_secret": self.app_secret}).encode()
        req = urllib.request.Request(url, data=body, method="POST", headers={"Content-Type": "application/json"})
        try:
            with urllib.request.urlopen(req, timeout=30) as r:
                res = json.loads(r.read().decode())
        except urllib.error.URLError as e:
            raise StoreError(f"Không lấy được token Lark: {e}")
        if res.get("code") != 0:
            raise StoreError(f"Sai App ID/App Secret? Lark lỗi {res.get('code')}: {res.get('msg')}")
        self._token = res["tenant_access_token"]
        self._token_exp = time.time() + int(res.get("expire", 7200))
        return self._token

    # -- bảng
    def _list_tables(self):
        out, page = {}, None
        while True:
            q = "?page_size=100" + (f"&page_token={page}" if page else "")
            d = self._req("GET", f"/open-apis/bitable/v1/apps/{self.base}/tables{q}")
            for t in d.get("items", []):
                out[t["name"]] = t["table_id"]
            if not d.get("has_more"):
                return out
            page = d.get("page_token")

    def _table_id(self, name):
        if name not in self._tables:
            self._tables = self._list_tables()
        if name not in self._tables:
            raise StoreError(f"Chưa có bảng «{name}» trong Base. Bấm «Khởi tạo bảng Lark» trên trang.")
        return self._tables[name]

    def setup(self):
        with self.lock:
            existing = self._list_tables()
            created, added = [], []
            for name, fields in SCHEMA.items():
                if name not in existing:
                    payload = {"table": {"name": name, "default_view_name": "Tất cả",
                                         "fields": [self._field_def(f) for f in fields]}}
                    d = self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables", payload)
                    existing[name] = d.get("table_id")
                    created.append(name)
                else:
                    tid = existing[name]
                    d = self._req("GET", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/fields?page_size=100")
                    have = {f["field_name"] for f in d.get("items", [])}
                    for f in fields:
                        if f[0] not in have:
                            self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/fields", self._field_def(f))
                            added.append(f"{name}.{f[0]}")
            self._tables = existing
            msg = []
            if created:
                msg.append("Đã tạo bảng: " + ", ".join(created))
            if added:
                msg.append("Đã thêm trường: " + ", ".join(added))
            return {"ok": True, "message": "; ".join(msg) or "Base đã đủ bảng và trường."}

    def ensure_table(self, name, fields):
        """Tạo bảng (chỉ khi chưa có) — dùng cho bảng cấu hình ngoài SCHEMA như «Danh sách website»."""
        if name in self._tables:
            return
        with self.lock:
            existing = self._list_tables()
            if name not in existing:
                d = self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables",
                              {"table": {"name": name, "default_view_name": "Tất cả", "fields": [self._field_def(f) for f in fields]}})
                existing[name] = (d.get("table_id") or (d.get("table") or {}).get("table_id"))
            self._tables = existing

    @staticmethod
    def _field_def(f):
        name, ftype, prop = f
        d = {"field_name": name, "type": ftype}
        if prop:
            d["property"] = prop
        return d

    # -- bản ghi
    CACHE_TTL = 600

    def list(self, table):
        with self._cache_lock.setdefault(table, threading.Lock()):  # hai yêu cầu cùng lúc: đọc Lark một lần
            hit = self._cache.get(table)
            if hit and time.time() - hit[0] < self.CACHE_TTL:
                rows = hit[1]
            else:
                rows = self._list_lark(table)
                self._cache[table] = (time.time(), rows)
        # bản sao từng dòng: nơi gọi sửa fields cũng không làm hỏng bộ nhớ tạm
        return [{"record_id": r["record_id"], "fields": dict(r["fields"])} for r in rows]

    def _list_lark(self, table):
        tid = self._table_id(table)
        out, page = [], None
        while True:
            q = "?page_size=500" + (f"&page_token={page}" if page else "")
            d = self._req("GET", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records{q}")
            for it in d.get("items") or []:
                out.append({"record_id": it["record_id"], "fields": self._flatten(it.get("fields", {}), table)})
            if not d.get("has_more"):
                return out
            page = d.get("page_token")

    def create(self, table, fields):
        self._cache.pop(table, None)
        tid = self._table_id(table)
        d = self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records", {"fields": self._clean(fields)})
        r = d.get("record", {})
        return {"record_id": r.get("record_id"), "fields": self._flatten(r.get("fields", {}), table)}

    def update(self, table, record_id, fields):
        self._cache.pop(table, None)
        tid = self._table_id(table)
        # khi sửa: chuỗi rỗng → null để xoá giá trị trong Lark
        body = {k: (None if v == "" else v) for k, v in fields.items()}
        d = self._req("PUT", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records/{record_id}", {"fields": body})
        r = d.get("record", {})
        return {"record_id": r.get("record_id", record_id), "fields": self._flatten(r.get("fields", {}), table)}

    def create_many(self, table, records):
        self._cache.pop(table, None)
        tid = self._table_id(table)
        out = []
        for i in range(0, len(records), 450):  # Lark giới hạn 500 bản ghi / lần
            chunk = [{"fields": self._clean(f)} for f in records[i:i + 450]]
            d = self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records/batch_create", {"records": chunk})
            for r in d.get("records", []):
                out.append({"record_id": r.get("record_id"), "fields": self._flatten(r.get("fields", {}), table)})
        return out

    def update_many(self, table, updates: dict):
        self._cache.pop(table, None)
        tid = self._table_id(table)
        items = [{"record_id": rid, "fields": {k: (None if v == "" else v) for k, v in f.items()}} for rid, f in updates.items()]
        for i in range(0, len(items), 450):
            self._req("POST", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records/batch_update", {"records": items[i:i + 450]})
        return len(items)

    def delete(self, table, record_id):
        self._cache.pop(table, None)
        tid = self._table_id(table)
        self._req("DELETE", f"/open-apis/bitable/v1/apps/{self.base}/tables/{tid}/records/{record_id}")
        return {"ok": True}

    @staticmethod
    def _clean(fields):
        # Lark không nhận chuỗi rỗng cho trường chọn/ngày → bỏ đi
        return {k: v for k, v in fields.items() if v not in ("", None)}

    @staticmethod
    def _flatten(fields, table=None):
        # Văn bản có thể trả về dạng [{"type":"text","text":"..."}]
        # Trường số có định dạng (formatter) Lark trả về chuỗi "44" → đổi lại thành số
        nums = {n for n, t, _ in SCHEMA.get(table, []) if t == 2}
        out = {}
        for k, v in fields.items():
            if isinstance(v, list) and v and isinstance(v[0], dict) and "text" in v[0]:
                out[k] = "".join(x.get("text", "") for x in v)
            elif k in nums and isinstance(v, str):
                try:
                    f = float(v.replace(",", ""))
                    out[k] = int(f) if f.is_integer() else f
                except ValueError:
                    out[k] = v
            else:
                out[k] = v
        return out


def make_store():
    env = load_env()
    if all(env.get(k) for k in ("LARK_APP_ID", "LARK_APP_SECRET", "LARK_BASE_TOKEN")):
        return LarkStore(env)
    return LocalStore(APP_DIR / "demo-data.json")


# ------------------------------------------------------------------ Nhiều website
# Web chính (SITE_URL, Base, GSC_SITE, GA4_PROPERTY trong .env) chạy như cũ. Web khác khai ở bảng
# «Danh sách website» trong Base chính: mỗi web một Base riêng + GSC + GA4 riêng, số không lẫn nhau.
# Mỗi yêu cầu mang tiêu đề X-Seo-Site; việc chạy nền giữ web của lúc bấm.
T_SITES = "Danh sách website"
SITE_FIELDS = [("Tên", 1, None), ("Website", 1, None), ("Mã Base", 1, None), ("GSC", 1, None), ("GA4", 1, None),
               ("Bật", 3, {"options": [{"name": "Có"}, {"name": "Không"}]}), ("Ghi chú", 1, None),
               ("Bắt đầu dự án", 1, None),  # YYYY-MM; trống thì theo PROJECT_START của web chính
               ("Loại web", 3, {"options": [{"name": "Tour"}, {"name": "Khách sạn"}]}),  # chọn bộ luật gom nhóm từ khoá
               ("Tên thương hiệu", 1, None),  # tên riêng của web, cách nhau dấu phẩy: «Routine, PITO, Calista…»
               ("Sheet kế hoạch", 1, None),  # link Google Sheet kế hoạch: tab Kế hoạch tự đọc mỗi lần mở
               ("Tài liệu kế hoạch", 1, None),  # link Google Docs kế hoạch riêng của web (nút ở tab Kế hoạch)
               # cấu hình nội dung từng web (SITE_CFG): trống = mặc định theo tên miền
               ("Loại sản phẩm", 1, None), ("Mẫu URL sản phẩm", 1, None), ("Nguồn dữ liệu", 1, None), ("Link chính sách", 1, None),
               ("CTA chính", 1, None), ("Luật thương hiệu", 1, None), ("Thương hiệu cấm nhắc", 1, None)]
_CFG_COLS = ("Loại sản phẩm", "Mẫu URL sản phẩm", "Nguồn dữ liệu", "Link chính sách", "CTA chính", "Luật thương hiệu", "Thương hiệu cấm nhắc")
MAIN_STORE = make_store()
_SITE = threading.local()
_SITES_CACHE = {"at": 0, "list": []}


def _host(url):
    return urllib.parse.urlparse(url if "://" in (url or "") else "https://" + (url or "")).netloc.lower().removeprefix("www.")


def _main_site():
    env = load_env()
    url = (env.get("SITE_URL") or "https://rootytrip.com").rstrip("/")
    return {"id": "chinh", "name": _host(url), "url": url, "gsc": env.get("GSC_SITE", ""), "ga4": env.get("GA4_PROPERTY", ""),
            "store": MAIN_STORE, "main": True, "kind": "Tour", "brands": ["Rooty"]}


MAIN_SITE = _main_site()


def other_sites(fresh=False):
    """Web khác đọc từ bảng «Danh sách website» (Bật khác Không, có Mã Base). Đọc lại tối đa 1 phút một lần."""
    if MAIN_STORE.mode != "lark":
        return []
    if not fresh and time.time() - _SITES_CACHE["at"] < 60:
        return _SITES_CACHE["list"]
    try:
        MAIN_STORE.ensure_table(T_SITES, SITE_FIELDS)
        rows = MAIN_STORE.list(T_SITES)
    except Exception:
        return _SITES_CACHE["list"]
    old = {x["id"]: x for x in _SITES_CACHE["list"]}
    out = []
    for r in rows:
        f = r["fields"]
        url, base = str(f.get("Website") or "").strip(), str(f.get("Mã Base") or "").strip()
        m = re.search(r"/base/([A-Za-z0-9]+)", base)
        base = m.group(1) if m else base
        if base and not re.fullmatch(r"[A-Za-z0-9]{15,40}", base):
            # 28/12/2026: ô bị ghi tên Base («SEO · routinehospitality.vn») thay mã → mọi bảng của web đó lỗi ngầm.
            # Ô sai thì giữ mã cũ đang chạy (nếu có) và in cảnh báo; dán link Base hoặc mã base (chữ + số) mới đúng.
            print(f"Danh sách website: «Mã Base» của {url} không phải mã Base ({base[:40]}) — dán link Base hoặc mã chữ+số")
            o = old.get(_host(url)) if url else None
            base = o["store"].base if o else ""
        if url and _host(url) == MAIN_SITE["name"]:  # web chính chỉ dùng dòng này để lưu link sheet kế hoạch
            MAIN_SITE["plan_sheet"], MAIN_SITE["row_id"] = str(f.get("Sheet kế hoạch") or "").strip(), r["record_id"]
            MAIN_SITE["plan_doc"] = str(f.get("Tài liệu kế hoạch") or "").strip()
            MAIN_SITE["cfg"] = {c: f.get(c) for c in _CFG_COLS}
        if not url or not base or f.get("Bật") == "Không" or _host(url) == MAIN_SITE["name"]:
            continue
        sid = _host(url)
        o = old.get(sid)
        store = o["store"] if o and o["store"].base == base else LarkStore({**load_env(), "LARK_BASE_TOKEN": base})
        url = url if "://" in url else "https://" + url
        out.append({"id": sid, "name": str(f.get("Tên") or sid), "url": url.rstrip("/"), "gsc": str(f.get("GSC") or "").strip(),
                    "ga4": re.sub(r"\D", "", str(f.get("GA4") or "")), "store": store, "main": False,
                    "start": str(f.get("Bắt đầu dự án") or "").strip(), "kind": str(f.get("Loại web") or "Tour"),
                    "brands": [b.strip() for b in str(f.get("Tên thương hiệu") or "").split(",") if b.strip()],
                    "plan_sheet": str(f.get("Sheet kế hoạch") or "").strip(), "row_id": r["record_id"],
                    "plan_doc": str(f.get("Tài liệu kế hoạch") or "").strip(), "cfg": {c: f.get(c) for c in _CFG_COLS}})
    _SITES_CACHE.update(at=time.time(), list=out)
    return out


def cur_site():
    return getattr(_SITE, "s", None) or MAIN_SITE


def use_site(sid):
    """Chọn web cho luồng hiện tại (mỗi yêu cầu / việc chạy nền)."""
    _SITE.s = next((x for x in other_sites() if x["id"] == sid), MAIN_SITE) if sid and sid != "chinh" else MAIN_SITE
    return _SITE.s


def in_site(fn, site=None):
    """Bọc hàm chạy ở luồng khác để giữ đúng web của lúc bấm."""
    site = site or cur_site()

    def run(*a, **k):
        _SITE.s = site
        return fn(*a, **k)
    return run


def site_dir():
    """Thư mục báo cáo của web: web chính giữ reports/ như cũ, web khác reports/web/<tên miền>/."""
    s = cur_site()
    d = ROOT / "reports" if s["main"] else ROOT / "reports" / "web" / s["id"]
    d.mkdir(parents=True, exist_ok=True)
    return d


def du_lieu(name):
    return site_dir() / "du-lieu" / name


class _SiteStore:
    """STORE dùng chung ở mọi chỗ trong app → trỏ tới Base của web đang chọn."""
    def __getattr__(self, n):
        return getattr(cur_site()["store"], n)


STORE = _SiteStore()


def _prewarm():
    """Đọc sẵn mọi bảng vào bộ nhớ tạm lúc khởi động, để người mở trang đầu tiên không phải chờ."""
    for t in TB.TABLES.values():
        try:
            STORE.list(t["name"])
        except Exception:
            pass


if MAIN_STORE.mode == "lark":
    threading.Thread(target=_prewarm, daemon=True).start()
GATES = parse_gates()
ENV = load_env()


# ------------------------------------------------------------------ SOP (quy-trinh/*.md) → trang tài liệu
def _md_inline(s):
    s = html.escape(s, quote=False)
    s = re.sub(r"`([^`]+)`", r"<code>\1</code>", s)
    # tên SOP khác trong quy-trinh/ → bấm mở được
    s = re.sub(r"<code>([\w.-]+\.md)</code>", lambda m: f'<a href="{m.group(1)}"><code>{m.group(1)}</code></a>'
               if (QT_DIR / m.group(1)).exists() else m.group(0), s)
    s = re.sub(r"\*\*(.+?)\*\*", r"<b>\1</b>", s)
    s = re.sub(r"(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])", r"<i>\1</i>", s)
    s = re.sub(r"\[([^\]]+)\]\(([^)\s]+)\)", lambda m: f'<a href="{m.group(2)}">{m.group(1)}</a>', s)
    return s


def md_html(text):
    """Markdown gọn (tiêu đề, đoạn, danh sách, bảng, khối code, trích dẫn, ô tích) → HTML. Chỉ đủ cho SOP trong quy-trinh/."""
    out, para, lists = [], [], []
    lines = text.replace("\r", "").split("\n")

    def flush():
        if para:
            out.append("<p>" + _md_inline(" ".join(para)) + "</p>")
            para.clear()

    def close_lists(level=-1):
        while lists and lists[-1][0] > level:
            out.append(f"</li></{lists.pop()[1]}>")

    i = 0
    while i < len(lines):
        ln = lines[i]
        if ln.strip().startswith("```"):
            flush(); close_lists()
            j = i + 1
            while j < len(lines) and not lines[j].strip().startswith("```"):
                j += 1
            out.append("<pre>" + html.escape("\n".join(lines[i + 1:j])) + "</pre>")
            i = j + 1
            continue
        if ln.strip().startswith("|") and i + 1 < len(lines) and re.match(r"^\s*\|[\s:|-]+\|\s*$", lines[i + 1]):
            flush(); close_lists()
            cells = lambda r: [c.strip() for c in r.strip().strip("|").split("|")]
            rows = [cells(ln)]
            j = i + 2
            while j < len(lines) and lines[j].strip().startswith("|"):
                rows.append(cells(lines[j]))
                j += 1
            out.append('<div class="tw"><table><thead><tr>' + "".join(f"<th>{_md_inline(c)}</th>" for c in rows[0]) + "</tr></thead><tbody>"
                       + "".join("<tr>" + "".join(f"<td>{_md_inline(c)}</td>" for c in r) + "</tr>" for r in rows[1:]) + "</tbody></table></div>")
            i = j
            continue
        m = re.match(r"^(#{1,4})\s+(.*)", ln)
        if m:
            flush(); close_lists()
            n = len(m.group(1))
            out.append(f"<h{n}>{_md_inline(m.group(2))}</h{n}>")
        elif re.match(r"^\s*(-{3,}|\*{3,})\s*$", ln):
            flush(); close_lists()
            out.append("<hr>")
        elif ln.startswith(">"):
            flush(); close_lists()
            out.append("<blockquote>" + _md_inline(ln.lstrip("> ")) + "</blockquote>")
        elif re.match(r"^\s*([-*]|\d+\.)\s+", ln):
            flush()
            m = re.match(r"^(\s*)([-*]|\d+\.)\s+(.*)", ln)
            level, tag, body = len(m.group(1)) // 2, "ul" if m.group(2) in "-*" else "ol", m.group(3)
            box = re.match(r"^\[( |x)\]\s+(.*)", body)
            item = (("☑ " if box.group(1) == "x" else "☐ ") + _md_inline(box.group(2))) if box else _md_inline(body)
            close_lists(level)  # thụt ra: đóng các mức sâu hơn
            if lists and lists[-1][0] == level:
                out.append("</li><li>" + item)
            else:
                out.append(f"<{tag}><li>" + item)
                lists.append((level, tag))
        elif not ln.strip():
            flush()
            if not (i + 1 < len(lines) and re.match(r"^\s*([-*]|\d+\.)\s+", lines[i + 1])):
                close_lists()
        elif lists and ln.startswith("  "):
            out.append(" " + _md_inline(ln.strip()))
        else:
            close_lists()
            para.append(ln.strip())
        i += 1
    flush(); close_lists()
    return "\n".join(out)


def md_page(text):
    title = next((re.sub(r"^#+\s*", "", ln) for ln in text.splitlines() if ln.startswith("# ")), "Quy trình SEO")
    return f"""<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{html.escape(title)}</title><style>
:root{{--bg:#fff;--ink:#1d2421;--mute:#5b6661;--line:#dde3e0;--soft:#f4f7f6;--brand:#0f7a6c}}
@media (prefers-color-scheme:dark){{:root{{--bg:#141917;--ink:#e6ece9;--mute:#9aa8a2;--line:#2c3532;--soft:#1c2321;--brand:#3cc3ae}}}}
body{{margin:0;background:var(--bg);color:var(--ink);font:16px/1.65 "Be Vietnam Pro",system-ui,-apple-system,"Segoe UI",sans-serif}}
main{{max-width:860px;margin:0 auto;padding:32px 20px 80px}}
h1{{font-size:28px;line-height:1.25;margin:0 0 20px}} h2{{font-size:21px;margin:36px 0 12px;padding-top:12px;border-top:1px solid var(--line)}}
h3{{font-size:17px;margin:24px 0 8px}} h4{{font-size:15px;margin:18px 0 6px}}
a{{color:var(--brand)}} code{{background:var(--soft);padding:1px 5px;border-radius:4px;font-size:.88em}}
pre{{background:var(--soft);padding:12px 14px;border-radius:8px;overflow-x:auto;font-size:13px;line-height:1.45}}
.tw{{overflow-x:auto;margin:12px 0}} table{{border-collapse:collapse;width:100%;font-size:14px}}
th,td{{border:1px solid var(--line);padding:7px 10px;text-align:left;vertical-align:top}} th{{background:var(--soft)}}
blockquote{{margin:12px 0;padding:8px 14px;border-left:3px solid var(--brand);background:var(--soft);border-radius:0 8px 8px 0}}
li{{margin:3px 0}} hr{{border:0;border-top:1px solid var(--line);margin:24px 0}} .raw{{float:right;font-size:13px;color:var(--mute)}}
</style></head><body><main><a class="raw" href="?raw=1">Xem chữ gốc</a>{md_html(text)}</main></body></html>"""


ROOTY_PLAN_DOC = "https://docs.google.com/document/d/1MoGEnXKAtEL5EzOIEifK0vl_8JvkX4MSi_9ebosk1t0/edit"


def plan_docs():
    """Tài liệu kế hoạch của web đang chọn: mỗi web một kế hoạch, không hiện quy trình của Rooty ở web khác."""
    s = cur_site()
    if s.get("main"):
        return [{"label": "Quy trình tổng quan", "url": "docs/00-tong-quan.md"},
                {"label": "Bản Google Docs", "url": s.get("plan_doc") or ROOTY_PLAN_DOC}]
    return [{"label": "Kế hoạch SEO của web (Google Docs)", "url": s["plan_doc"]}] if s.get("plan_doc") else []


# ------------------------------------------------------------------ đọc sheet kế hoạch nhiều phần (mẫu của chị Hân)
# Một tab có nhiều bảng nối nhau, mỗi bảng có dòng tiêu đề riêng: lộ trình theo giai đoạn · KPI · kế hoạch nội dung theo tuần ·
# sitemap & keyword mapping · dàn ý bài. App nhận từng bảng theo tên cột, đổi thành việc trong tab Kế hoạch (có chỉ số tự đo)
# và từ khoá trong bảng Từ khoá.

def _slug(s, n=28):
    return re.sub(r"-+", "-", re.sub(r"[^a-z0-9]+", "-", _norm_spaced(s))).strip("-")[:n]


def _norm_spaced(s):
    import unicodedata
    s = unicodedata.normalize("NFD", str(s or "").lower().replace("đ", "d"))
    return " ".join("".join(c for c in s if unicodedata.category(c) != "Mn").split())


def _months(txt):
    nums = [int(x) for x in re.findall(r"\d+", str(txt or ""))]
    return (nums[0], nums[-1]) if nums else (None, None)


def _paths(txt):
    return [p.strip().split(" ")[0] for p in re.findall(r"(/[\w\-/.]*)", str(txt or "")) if p.strip() not in ("/",)]


def parse_plan_rows(rows):
    """→ (việc, từ khoá, các phần nhận được). Trả None nếu không nhận ra bảng nào."""
    H = lambda r: [_norm_h(c) for c in r]
    kinds = {
        "lotrinh": {"hangmuccongviec"}, "kpi": {"nhomchiso"}, "noidung": {"tieudebaiviettrang", "duongdanurl"},
        "mapping": {"capdo", "duongdanurl", "tukhoachinh"}, "outline": {"baiviet", "thetitleseo"},
        "blog": {"tieudebaivietdexuat", "tukhoachinh"},
    }
    viec, kw, seen, outline = [], [], [], {}
    sec, cols, month = None, {}, 1
    start = project_start()
    y0, m0 = map(int, start.split("-"))
    for r in rows:
        h = H(r)
        cells = [c.strip() for c in r]
        if not any(cells):
            continue
        hit = next((k for k, need in kinds.items() if need <= set(h)), None)
        if hit:
            sec, cols = hit, {x: i for i, x in enumerate(h) if x}
            seen.append(hit)
            continue
        if len([c for c in cells if c]) == 1:  # dòng tiêu đề phần, VD «KẾ HOẠCH SEO & CONTENT THÁNG 1»
            m = re.search(r"thang\s*(\d+)", _norm_spaced(cells[0]))
            month = int(m.group(1)) if m else month
            sec = None if not m else sec
            continue
        g = lambda key: cells[cols[key]] if key in cols and cols[key] < len(cells) else ""
        gs = lambda pre: next((cells[i] for k, i in cols.items() if k.startswith(pre) and i < len(cells)), "")
        if sec == "lotrinh":
            ten = g("hangmuccongviec")
            if not ten:
                continue
            tu, den = _months(g("thoigian"))
            gd = re.search(r"\d", g("giaidoan"))
            viec.append({"Mã": "LT-" + _slug(ten), "Công đoạn": ten, "Pha": f"Pha {gd.group()}" if gd else "",
                         "Từ tháng": tu, "Đến tháng": den, "Người phụ trách": g("bophanphutrach"),
                         "Đầu ra": g("chitietthucthi"), "Xong khi": gs("ketqua")})
        elif sec == "kpi":
            nhom, muc = g("nhomchiso"), g("muctieucamket")
            if not nhom:
                continue
            f = {"Mã": "KPI-" + _slug(nhom), "Công đoạn": f"KPI · {nhom}", "Mảng": "Đo lường & báo cáo", "Pha": "",
                 "Từ tháng": 1, "Đến tháng": 6, "Xong khi": muc, "Đầu ra": "Đo bằng: " + g("congcudoluong")}
            top = re.search(r"top\s*(\d+)(?:\s*-\s*(\d+))?", _norm_spaced(muc))
            inner = re.search(r"\(([^)]+)\)", muc)
            if top and inner:  # «Top 1 - 3 cho … (từ khoá A; từ khoá B; …)» → app đo vị trí từng từ khoá trên GSC
                keys = [k.strip(" .…") for k in inner.group(1).split(";") if k.strip(" .…")]
                f.update({"Chỉ số": "Từ khoá trong top (GSC)", "Top": int(top.group(2) or top.group(1)),
                          "Từ khoá theo dõi": "; ".join(keys), "Mục tiêu": len(keys)})
            elif re.search(r"ga4|chuyen doi", _norm_spaced(nhom + " " + g("congcudoluong"))):
                f["Chỉ số"] = "Chuyển đổi organic 28 ngày (GA4)"
            viec.append(f)
        elif sec == "noidung":
            url, ten = g("duongdanurl"), g("tieudebaiviettrang")
            if not (url or ten):
                continue
            wk = re.search(r"\d+", g("tuan"))
            due = None
            if wk:
                mm = m0 + month - 1
                yy, mm = y0 + (mm - 1) // 12, (mm - 1) % 12 + 1
                due = int(time.mktime((yy, mm, min(int(wk.group()) * 7, 28), 12, 0, 0, 0, 0, -1)) * 1000)
            links = gs("linknoibo")
            st = _norm_h(g("trangthai"))
            viec.append({"Mã": "ND-" + _slug(url or ten), "Công đoạn": ten, "Mảng": "Nội dung", "Pha": "",
                         "Từ tháng": month, "Đến tháng": month, "Hạn": due, "Người phụ trách": "",
                         "Đầu ra": f"{g('loaitrang')} · từ khoá chính «{g('tukhoachinh')}» · phụ: {g('tukhoaphudai')}".strip(" ·"),
                         "Xong khi": f"Trang {url} đã đăng (200) và có link nội bộ tới: {links}" if links else f"Trang {url} đã đăng (200)",
                         "Trạng thái": "Xong" if st in ("xong", "dadang", "hoanthanh") else ("Đang làm" if "dang" in st else ""),
                         "Chỉ số": "Trang đạt kiểm (đăng + link nội bộ)", "URL": url, "Link nội bộ bắt buộc": "; ".join(_paths(links)),
                         "Từ khoá theo dõi": g("tukhoachinh"), "Nguồn kế hoạch": "nội dung theo tuần"})
        elif sec == "blog":  # kế hoạch bài viết: mỗi dòng 1 bài → 1 nhóm từ khoá + 1 việc theo dõi + 1 thẻ bài
            ten, url, k = g("tieudebaivietdexuat"), gs("url"), g("tukhoachinh")
            if not (ten and k):
                continue
            tu, den = _months(g("thoigianuutien"))
            cta = gs("ydinh")
            links = [x for x in _paths(cta) if x.rstrip("/") != url.rstrip("/")]
            st = _norm_h(g("trangthai"))
            full = (cur_site()["url"].rstrip("/") + url) if url.startswith("/") else url
            viec.append({"Mã": "ND-" + _slug(url or ten), "Công đoạn": ten, "Mảng": "Nội dung", "Pha": "", "Từ tháng": tu, "Đến tháng": den,
                         "Đầu ra": f"{g('danhmuc')} · từ khoá chính «{k}» · phụ: {gs('tukhoaphu')} · {cta}".strip(" ·"),
                         "Xong khi": f"Trang {url} đã đăng (200)" + (f" và có link tới: {'; '.join(links)}" if links else ""),
                         "Trạng thái": "Xong" if st in ("xong", "dadang", "hoanthanh") else ("Đang làm" if "dang" in st else ""),
                         "Chỉ số": "Trang đạt kiểm (đăng + link nội bộ)", "URL": url, "Link nội bộ bắt buộc": "; ".join(links),
                         "Từ khoá theo dõi": k, "Nguồn kế hoạch": "kế hoạch bài viết"})
            kst = "Đã gán trang" if st in ("xong", "dadang", "hoanthanh") else ("Đang viết" if "dang" in st else "Cần viết")
            base = {"Nhóm URL": ten, "Trang đích": full, "Cụm chủ đề": gs("cumchude"), "Nguồn": "Kế hoạch", "Trạng thái": kst}
            kw.append({**base, "Từ khoá": k, "Vai trò": "Từ khoá chính", "Ghi chú": f"Theo kế hoạch bài viết · {cta}".strip(" ·")})
            for x in [x.strip() for x in gs("tukhoaphu").split(";") if x.strip()]:
                kw.append({**base, "Từ khoá": x, "Vai trò": "Từ khoá phụ", "Ghi chú": "Theo kế hoạch bài viết"})
        elif sec == "mapping":
            k, url = g("tukhoachinh"), g("duongdanurl")
            if not k:
                continue
            site = cur_site()["url"].rstrip("/")
            kw.append({"Từ khoá": k, "Trang đích": site + url if url.startswith("/") else url, "Vai trò": "Từ khoá chính", "Nguồn": "Kế hoạch",
                       "Nhóm URL": g("tentrangdanhmuc") or k,
                       "Cụm chủ đề": g("tentrangdanhmuc"), "Trạng thái": "Đã gán trang",
                       "Ghi chú": f"Theo sheet kế hoạch · {g('capdo')} · {g('ghichutrienkhai')}".strip(" ·")})
            for p in [x.strip() for x in g("tukhoaphudai").split(";") if x.strip()]:
                kw.append({"Từ khoá": p, "Trang đích": site + url if url.startswith("/") else url, "Vai trò": "Từ khoá phụ", "Nguồn": "Kế hoạch",
                           "Nhóm URL": g("tentrangdanhmuc") or k,
                           "Cụm chủ đề": g("tentrangdanhmuc"), "Trạng thái": "Đã gán trang", "Ghi chú": "Theo sheet kế hoạch"})
        elif sec == "outline":
            if g("baiviet"):
                outline[_norm_spaced(g("baiviet"))] = g("thetitleseo")
    uniq = {}
    for k in kw:  # một từ khoá xuất hiện ở 2 trang (chính ở trang này, phụ ở trang kia) → giữ dòng «chính»
        key = _norm_h(k["Từ khoá"])
        if key not in uniq or (uniq[key]["Vai trò"] == "Từ khoá phụ" and k["Vai trò"] == "Từ khoá chính") or (
                uniq[key]["Vai trò"] == k["Vai trò"] and "kế hoạch bài viết" in k.get("Ghi chú", "") and "kế hoạch bài viết" not in uniq[key].get("Ghi chú", "")):
            uniq[key] = k
    kw = list(uniq.values())
    for f in viec:  # dàn ý → title dự kiến của bài cùng tên (app kiểm <title> khi bài lên)
        if f["Mã"].startswith("ND-"):
            t = next((v for k, v in outline.items() if k and (k in _norm_spaced(f["Công đoạn"]) or _norm_spaced(f["Công đoạn"]) in k)), "")
            if t:
                f["Title dự kiến"] = t
    for f in viec:
        for k in [k for k, v in f.items() if v in ("", None)]:
            del f[k]
    return (viec, kw, seen) if seen else None


def _plan_page_check(f, html_cache):
    """Trang trong kế hoạch: đã đăng (200), có đủ link nội bộ bắt buộc, title đúng dự kiến → (số mục đạt, tổng, ghi chú)."""
    url = f.get("URL", "")
    full = cur_site()["url"].rstrip("/") + url if url.startswith("/") else url
    need = [p for p in str(f.get("Link nội bộ bắt buộc") or "").split(";") if p.strip()]
    total = 1 + len(need) + (1 if f.get("Title dự kiến") else 0)
    if full not in html_cache:
        try:
            st, body, hd, _ = KW.fetch(full)
            html_cache[full] = (st, KW.decode(body, hd) if st == 200 else "")
        except Exception as e:
            html_cache[full] = (0, str(e))
    st, h = html_cache[full]
    if st != 200:
        return 0, total, f"Trang chưa lên (mã {st or 'lỗi'})"
    have = {urllib.parse.urlsplit(urllib.parse.urljoin(full, x)).path.rstrip("/") for x in re.findall(r'href="([^"#]+)', h)}
    miss = [p.strip() for p in need if p.strip().rstrip("/") not in have]
    ok = 1 + len(need) - len(miss)
    note = ["đã đăng"] + ([f"thiếu link: {', '.join(miss)}"] if miss else ([f"đủ {len(need)} link"] if need else []))
    if f.get("Title dự kiến"):
        t = re.search(r"<title[^>]*>(.*?)</title>", h, re.S | re.I)
        tt = html.unescape(t.group(1)) if t else ""
        if _norm_h(f["Title dự kiến"]) in _norm_h(tt):
            ok += 1
            note.append("title đúng dự kiến")
        else:
            note.append(f"title đang là «{tt.strip()[:70]}»")
    return ok, total, " · ".join(note)


def project_start() -> str:
    """Tháng bắt đầu dự án dạng YYYY-MM: web khác lấy ô «Bắt đầu dự án», web chính PROJECT_START trong .env; mặc định tháng hiện tại."""
    v = cur_site().get("start") or ENV.get("PROJECT_START", "")
    if re.match(r"^\d{4}-\d{2}$", v):
        return v
    return time.strftime("%Y-%m")


def current_month_index() -> int:
    y, m = map(int, project_start().split("-"))
    now = time.localtime()
    return (now.tm_year - y) * 12 + (now.tm_mon - m) + 1


# ------------------------------------------------------------------ nghiệp vụ

def now_ms():
    return int(time.time() * 1000)


def log(content, slug="", stage="", result=""):
    try:
        STORE.create(T_LOG, {"Nội dung": content, "Slug": slug, "Trạm": stage, "Kết quả": result, "Thời gian": now_ms()})
    except StoreError:
        pass


def find_bai(record_id):
    for r in STORE.list(T_BAI):
        if r["record_id"] == record_id:
            return r
    raise StoreError("Không tìm thấy bài")


def slugify(s):
    s = s.lower().strip()
    table = str.maketrans("àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ",
                          "aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd")
    s = s.translate(table)
    return re.sub(r"[^a-z0-9]+", "-", s).strip("-")[:80]


# Trạng thái từng tiêu chí cổng QC. Người chỉ đặt được 3 trạng thái cuối; còn lại suy từ máy/AI.
ST_NONE, ST_MAY, ST_AI, ST_WAIT = "Chưa kiểm tra", "Máy kiểm tra đạt", "AI đánh giá đạt", "Chờ người duyệt"
ST_OK, ST_BAD, ST_NA = "Người đã duyệt", "Không đạt", "N/A"
ST_PASS = (ST_MAY, ST_AI, ST_OK)
# mục máy chấm GEO ↔ khoá trong nhãn [MÁY · khoá] ở gates/*.md (theo tên dòng trong GEO.render)
GEO_KEYS = [(r"Mở đầu = câu trả lời", "open"), (r"bảng tóm tắt dữ kiện", "table"), (r"H2 là câu hỏi thật", "h2q"),
            (r"tiêu đề mục rỗng", "empty"), (r"Độ dài 500", "len"), (r"Câu/đoạn đầu sau mỗi H2", "ans"),
            (r"cắt rời vẫn hiểu", "stand"), (r"Dữ kiện dày", "facts"), (r"AggregateRating", "rank"),
            (r"CẦN KIỂM CHỨNG", "pending"), (r"nguồn tham khảo cụ thể ở cuối bài", "srcend"),
            (r"Văn phong không mùi AI", "style"), (r"Bản đăng sạch", "clean"), (r"^.{0,12}Link nội bộ: 3–8 link", "ilink")]


def geo_machine(geo_text: str) -> dict:
    """Kết quả máy từ lần chấm GEO gần nhất → {khoá: (đạt?, dòng bằng chứng)}."""
    out, lines = {}, str(geo_text or "").split("\n")
    for i, line in enumerate(lines):
        m = re.match(r"^(✅|❌) #\d+", line.strip())
        if not m:
            continue
        k = next((k for rx, k in GEO_KEYS if re.search(rx, line)), None)
        if not k:
            continue
        ev = [line.strip()]
        for x in lines[i + 1:i + 6]:  # các dòng thụt lề ngay sau = chi tiết của mục này
            if not x.startswith("   ") or not x.strip():
                break
            ev.append(x.strip())
        out[k] = (m.group(1) == "✅", "\n".join(ev))
    if "clean" in out and "style" in out:  # Cổng 2-25 = bản sạch + văn phong
        out["clean25"] = (out["clean"][0] and out["style"][0], out["clean"][1] + "\n" + out["style"][1])
    return out


def gate_machine(f, gate) -> dict:
    """Kết quả máy cho 1 cổng: máy chấm GEO, cổng 3 thêm sổ dữ kiện."""
    m = geo_machine(f.get("Chấm GEO"))
    return {**m, **ledger_machine(f)} if gate == "Cổng 3" else m


def geo_version(f) -> str:
    """Dấu phiên bản bài theo kết quả chấm GEO gần nhất (bỏ ngày chấm ở đầu: chấm lại cùng nội dung hôm khác vẫn cùng dấu)."""
    import hashlib
    geo = re.sub(r"^\d{1,2}/\d{1,2}/\d{4} · (?:(?:Bài dán vào|Bản nháp Google Docs) · )?", "", str(f.get("Chấm GEO") or ""))
    return hashlib.sha1(geo.encode("utf-8")).hexdigest()[:10]


def gate_state(f, gate) -> dict:
    """Trạng thái người đã lưu của 1 cổng; dữ liệu cũ (danh sách tick) đọc thành «Người đã duyệt»."""
    try:
        d = (json.loads(f.get("Chi tiết cổng") or "{}") or {}).get(gate) or {}
    except json.JSONDecodeError:
        d = {}
    items = dict(d.get("items") or {})
    if "items" not in d and d.get("checked"):
        items = {cid: {"st": ST_OK, "why": "", "by": "người (dữ liệu cũ)", "at": d.get("at")} for cid in d["checked"]}
    elif "items" not in d and not d.get("checked") and f.get(gate) == "PASS":  # PASS chấm ngoài app (file _gate.md của dây chuyền) → giữ, coi như người đã duyệt
        items = {c["id"]: {"st": ST_OK, "why": "PASS chấm trong _gate.md (trước khi có chấm từng tiêu chí)", "by": "dữ liệu cũ"}
                 for c in GATES.get(gate, [])}
    return {"items": items, "note": d.get("note", ""), "at": d.get("at"), "ver": d.get("ver", ""), "ai": d.get("ai") or {},
            "reopen": d.get("reopen") or {}, "history": d.get("history") or []}


def gate_eval(gate, f, items_state=None, machine=None) -> dict:
    """Chấm 1 cổng: trạng thái thực của từng tiêu chí + kết luận.
    PASS = 100% tiêu chí bắt buộc đạt (hoặc N/A có lý do) + ≥ 80% tiêu chí còn lại (trừ N/A).
    Máy báo chưa đạt ở bản đang chấm → «Không đạt» dù người đã duyệt (GEO không thể FAIL mà QC PASS)."""
    crits = GATES.get(gate, [])
    machine = gate_machine(f, gate) if machine is None else machine
    gs = gate_state(f, gate)
    saved = gs["items"] if items_state is None else items_state
    ver = geo_version(f)
    ai = gs["ai"].get("items", {}) if gs["ai"].get("ver") == ver else {}  # AI chấm trên bản cũ → bỏ
    rows = []
    for c in crits:
        s = saved.get(c["id"]) or {}
        m = machine.get(c["key"]) if c["key"] else None
        a = ai.get(c["id"]) if c["method"] in ("AI", "KẾT HỢP") else None
        ev = "\n".join(x for x in [m[1] if m else "", ("AI: " + a["ev"]) if a and a.get("ev") else ""] if x)
        # trạng thái tự động: máy chưa đạt > AI chưa đạt > máy đạt (MÁY) > AI đạt (AI) > chờ người / chưa kiểm
        if m and not m[0]:
            auto, why, fix = ST_BAD, "Máy đo chưa đạt", "Sửa theo dòng máy chấm ở bằng chứng rồi chấm GEO lại."
        elif a and a.get("ok") is False:
            auto, why, fix = ST_BAD, "AI: " + a.get("why", ""), a.get("fix", "")
        elif m and c["method"] == "MÁY":
            auto, why, fix = ST_MAY, "Máy đo đạt", ""
        elif a and a.get("ok") is True and c["method"] == "AI":
            auto, why, fix = ST_AI, "AI: " + a.get("why", ""), ""
        elif m or a or c["method"] in ("NGƯỜI", "KẾT HỢP"):
            auto, fix = ST_WAIT, (a or {}).get("fix", "")
            why = ("AI: " + a.get("why", "") if a else "Máy đo đạt") + " — chờ người xác nhận" if (m or a) else ""
        else:
            auto, why, fix = ST_NONE, "", ""
        st = s.get("st") or ""
        if st == ST_OK and m and not m[0]:
            st, why = ST_BAD, "Máy báo chưa đạt ở bản đang chấm — người đã duyệt trước đó không còn hiệu lực."
        elif st in (ST_OK, ST_BAD, ST_NA):
            why = s.get("why", "")
        else:
            st = auto
            if c["id"] in gs["reopen"]:  # người đã duyệt bản cũ, bài đổi → phải duyệt lại
                why = "Cần duyệt lại — " + gs["reopen"][c["id"]] + (" · " + why if why else "")
        rows.append({**c, "st": st, "why": why, "ev": ev, "fix": fix, "machine": None if m is None else m[0],
                     "ai": None if a is None else a.get("ok"), "set": s.get("st") or "", "auto": auto,
                     "by": s.get("by", ""), "at": s.get("at")})
    app = [r for r in rows if r["st"] != ST_NA]
    req = [r for r in rows if r["required"]]
    opt = [r for r in app if not r["required"]]
    req_ok = all(r["st"] in ST_PASS or r["st"] == ST_NA for r in req)
    opt_pct = (sum(r["st"] in ST_PASS for r in opt) / len(opt)) if opt else 1.0
    passed = sum(r["st"] in ST_PASS for r in rows)
    verdict = "PASS" if rows and req_ok and opt_pct >= 0.8 else ("FAIL" if rows else "Chưa chấm")
    return {"gate": gate, "verdict": verdict, "rows": rows, "passed": passed, "total": len(rows),
            "applicable": len(app), "req_ok": sum(r["st"] in ST_PASS or r["st"] == ST_NA for r in req), "req": len(req),
            "opt_pct": round(opt_pct * 100), "ver": ver,
            "ai_at": gs["ai"].get("at"), "ai_stale": bool(gs["ai"]) and gs["ai"].get("ver") != ver}


def gate_items_from_body(gate, f, body) -> dict:
    """Kiểm dữ liệu người gửi lên khi lưu cổng; trả về items đã hợp lệ (báo lỗi thay vì lưu sai)."""
    crits = {c["id"]: c for c in GATES.get(gate, [])}
    machine = gate_machine(f, gate)
    old = gate_state(f, gate)["items"]
    if "items" in body:
        raw = body.get("items") or {}
    else:  # kiểu cũ: danh sách tick → «Người đã duyệt»
        raw = {cid: {"st": ST_OK} for cid in body.get("checked", [])}
    out, errs = {}, []
    for cid, v in raw.items():
        c = crits.get(cid)
        st, why = str((v or {}).get("st") or ""), str((v or {}).get("why") or "").strip()
        if not c or not st:
            continue
        if st not in (ST_OK, ST_BAD, ST_NA):
            errs.append(f"{cid}: trạng thái «{st}» chỉ máy/AI đặt được")
            continue
        m = machine.get(c["key"]) if c["key"] else None
        no = cid.split("-")[-1]
        if st == ST_OK and m and not m[0]:
            errs.append(f"#{no}: máy chấm GEO báo chưa đạt ở bản đang chấm — sửa bài, chấm lại rồi mới duyệt")
        elif st == ST_NA and len(why) < 5:
            errs.append(f"#{no}: N/A phải ghi lý do")
        elif st == ST_NA and m is not None:
            errs.append(f"#{no}: máy đo được tiêu chí này nên không để N/A")
        elif st == ST_NA and gate == "Cổng 4":
            errs.append(f"#{no}: cổng 4 do người duyệt, không để N/A")
        else:
            prev = old.get(cid) or {}
            same = prev.get("st") == st and prev.get("why", "") == why
            out[cid] = prev if same else {"st": st, "why": why, "by": "người", "at": now_ms()}
    if errs:
        raise StoreError("Chưa lưu được: " + "; ".join(errs))
    return out


def regate(f) -> dict:
    """Sau mỗi lần chấm GEO: tính lại kết luận các cổng đã chấm để QC luôn khớp kết quả máy."""
    ch = {}
    try:
        det = json.loads(f.get("Chi tiết cổng") or "{}") or {}
    except json.JSONDecodeError:
        det = {}
    for g, d in det.items():
        if g in GATE_FILES and isinstance(d, dict) and ("items" in d or d.get("checked")):  # chỉ cổng người đã chấm
            v = gate_eval(g, f)["verdict"]
            if f.get(g) != v:
                ch[g] = v
    return ch


def api_create(body):
    kw = (body.get("Từ khoá") or "").strip()
    if not kw:
        raise StoreError("Cần nhập từ khoá")
    fields = {
        "Từ khoá": kw,
        "Slug": body.get("Slug") or slugify(kw),
        "Trạm": "Hàng đợi",
        "Trạng thái": "Đang làm",
        "Loại trang": body.get("Loại trang") or "",
        "Người phụ trách": body.get("Người phụ trách") or "",
        "Ghi chú": body.get("Ghi chú") or "",
        "Cập nhật lúc": now_ms(),
        "Ý định": body.get("Ý định") or KW.guess_intent(kw),
        "Loại bài": body.get("Loại bài") if body.get("Loại bài") in KINDS_BAI else KINDS_BAI[0],
    }
    fields["Định dạng"] = INTENT_FORMATS[fields["Ý định"]][0] if fields["Ý định"] in INTENT_FORMATS else ""
    if body.get("Hạn"):
        fields["Hạn"] = int(body["Hạn"])
    for g in GATE_FILES:
        fields[g] = "Chưa chấm"
    rec = STORE.create(T_BAI, fields)
    log(f"Thêm bài mới: {kw}", fields["Slug"], "Hàng đợi")
    return rec


def ext_missing(f):
    """Bài viết sẵn: còn thiếu gì mới được rời «Kiểm chuẩn»."""
    miss = []
    geo = f.get("Chấm GEO") or ""
    if not geo:
        miss.append("chưa chấm GEO (dán bài hoặc link Google Docs ở mục ④)")
    elif "CHƯA qua cửa chặn" in geo:
        miss.append(f"lần chấm GEO gần nhất ({f.get('Điểm GEO')}/100) chưa qua cửa chặn 🔒")
    for g in EXT_GATES:
        if f.get(g) != "PASS":
            miss.append(f"{g} chưa PASS")
    return miss


def api_update(record_id, body):
    rec = find_bai(record_id)
    f = rec["fields"]
    changes = {}
    for k in ("Từ khoá", "Loại trang", "Người phụ trách", "Ghi chú", "Link bài", "Trạng thái", "Hạn",
              "Ý định", "Định dạng", "SERP: loại trang top 10", "SERP: tính năng", "Câu hỏi khách hay hỏi"):
        if k in body:
            changes[k] = body[k]

    # đổi loại bài: đưa trạm về đúng luồng của loại mới
    if body.get("Loại bài") in KINDS_BAI and body["Loại bài"] != (f.get("Loại bài") or KINDS_BAI[0]):
        changes["Loại bài"] = body["Loại bài"]
        st = f.get("Trạm") or "Hàng đợi"
        if body["Loại bài"] == EXT and st not in EXT_STAGES:
            changes["Trạm"], changes["Trạng thái"] = "Kiểm chuẩn", "Đang làm"
        elif body["Loại bài"] != EXT and st == "Kiểm chuẩn":
            changes["Trạm"], changes["Trạng thái"] = "Hàng đợi", "Đang làm"
        log(f"Đổi loại bài → {body['Loại bài']}", f.get("Slug", ""), changes.get("Trạm", st))
    kind = changes.get("Loại bài") or f.get("Loại bài") or KINDS_BAI[0]

    # chuyển trạm — bài viết sẵn: luồng ngắn
    if kind == EXT and "Trạm" in body and body["Trạm"] != f.get("Trạm"):
        cur, new = f.get("Trạm") or "Hàng đợi", body["Trạm"]
        if new not in EXT_STAGES:
            raise StoreError("Bài viết sẵn chỉ có: " + " → ".join(EXT_STAGES))
        if cur in EXT_STAGES and EXT_STAGES.index(new) > EXT_STAGES.index(cur) and new == "Đã đăng":
            miss = ext_missing(f)
            if miss:
                raise StoreError("Chưa thể đăng: " + "; ".join(miss))
        changes["Trạm"] = new
        back = cur in EXT_STAGES and EXT_STAGES.index(new) < EXT_STAGES.index(cur)
        changes["Trạng thái"] = "Đã đăng" if new == "Đã đăng" else ("Bị trả về" if back else "Đang làm")
        log(f"Chuyển trạm: {cur} → {new}", f.get("Slug", ""), new, changes["Trạng thái"])
        body = {k: v for k, v in body.items() if k != "Trạm"}

    # chuyển trạm — kiểm cổng
    if "Trạm" in body and body["Trạm"] != f.get("Trạm"):
        cur, new = f.get("Trạm", "Hàng đợi"), body["Trạm"]
        if new not in STAGES:
            raise StoreError("Trạm không hợp lệ")
        if cur not in STAGES:
            cur = "Hàng đợi"
        if STAGES.index(new) > STAGES.index(cur):
            # đi tới: mọi cổng của các trạm bị vượt qua phải PASS
            for s in STAGES[STAGES.index(cur):STAGES.index(new)]:
                g = GATE_TO_LEAVE.get(s)
                if g and f.get(g) != "PASS":
                    raise StoreError(f"Chưa qua {g} — chưa thể rời trạm «{s}».")
        changes["Trạm"] = new
        if new == "Đã đăng":
            changes["Trạng thái"] = "Đã đăng"
        elif STAGES.index(new) < STAGES.index(cur):
            changes["Trạng thái"] = "Bị trả về"
        elif new == "6 · Chuốt giọng":
            changes["Trạng thái"] = "Chờ duyệt"
        else:
            changes["Trạng thái"] = "Đang làm"
        log(f"Chuyển trạm: {cur} → {new}", f.get("Slug", ""), new, changes.get("Trạng thái", ""))

    # chấm cổng
    if "gate" in body:
        gate = body["gate"]
        if gate not in GATE_FILES:
            raise StoreError("Cổng không hợp lệ")
        items = gate_items_from_body(gate, f, body)
        ev = gate_eval(gate, f, items)
        verdict, passed, total = ev["verdict"], ev["passed"], ev["total"]
        detail = {}
        try:
            detail = json.loads(f.get("Chi tiết cổng") or "{}")
        except json.JSONDecodeError:
            pass
        # giữ kết quả AI, sổ dữ kiện, lịch sử của cổng; «checked» (chỗ đọc cũ) = các tiêu chí đang tính đạt
        d = detail[gate] if isinstance(detail.get(gate), dict) else {}
        old_items = gate_state(f, gate)["items"]
        hist = list(d.get("history") or [])
        for cid in sorted(set(old_items) | set(items)):
            a, b = (old_items.get(cid) or {}).get("st", ""), (items.get(cid) or {}).get("st", "")
            if a != b:
                hist.append({"at": now_ms(), "kind": "người chấm", "id": cid, "from": a or "tự động", "to": b or "tự động",
                             "why": (items.get(cid) or {}).get("why", "")})
        d.update({"items": items, "checked": [r["id"] for r in ev["rows"] if r["st"] in ST_PASS],
                  "note": body.get("note", ""), "at": now_ms(), "ver": ev["ver"], "history": hist[-60:],
                  "reopen": {k: v for k, v in (d.get("reopen") or {}).items() if k not in items}})
        detail[gate] = d
        changes[gate] = verdict
        changes["Chi tiết cổng"] = json.dumps(detail, ensure_ascii=False)
        if verdict == "FAIL":
            changes["Trạng thái"] = "Bị trả về"
        elif f.get("Trạng thái") in ("Bị trả về", "Cần người"):
            changes["Trạng thái"] = "Chờ duyệt" if gate == "Cổng 4" else "Đang làm"
        log(f"Chấm {gate}: {verdict} ({passed}/{total})", f.get("Slug", ""), f.get("Trạm", ""), verdict)

    if not changes:
        return rec
    changes["Cập nhật lúc"] = now_ms()
    return STORE.update(T_BAI, record_id, changes)


def api_viec_seed():
    existing = {r["fields"].get("Mã") for r in STORE.list(T_VIEC)}
    added = 0
    for c in QT["cong_doan"]:
        if c["ma"] in existing:
            continue
        STORE.create(T_VIEC, {
            "Công đoạn": c["ten"], "Mã": c["ma"], "Mảng": c["mang"], "Pha": PHA[c["pha"] - 1],
            "Từ tháng": c["tu"], "Đến tháng": c["den"], "Cửa chặn": "Có" if c["cua"] else "Không",
            "Trạng thái": "Chưa làm", "Đầu ra": c.get("dau_ra", ""), "Cập nhật lúc": now_ms(),
        })
        added += 1
    if added:
        log(f"Nạp {added} công đoạn SEO vào bảng Việc SEO")
    return {"ok": True, "message": f"Đã nạp {added} công đoạn" if added else "Đã đủ công đoạn, không nạp thêm."}


def api_viec_list():
    """Bảng Việc SEO + định nghĩa «xong» lấy từ quy-trinh/cong-doan.json (không lưu vào Lark để sửa một chỗ)."""
    qt = {c["ma"]: c for c in QT["cong_doan"]}
    out = []
    for r in STORE.list(T_VIEC):
        c = qt.get(r["fields"].get("Mã"), {})
        out.append({"record_id": r["record_id"], "fields": {**r["fields"], "Xong khi": r["fields"].get("Xong khi") or c.get("xong_khi", ""),
                    "Kiểm lại sau tuần": c.get("kiem_lai_tuan", []), "Chỉ số đo": c.get("chi_so", "")}})
    return out


def api_viec_update(record_id, body):
    rec = next((r for r in STORE.list(T_VIEC) if r["record_id"] == record_id), None)
    if not rec:
        raise StoreError("Không tìm thấy công đoạn")
    changes = {k: body[k] for k in ("Trạng thái", "Người phụ trách", "Hạn", "Kết quả / link", "Ghi chú", "Kiểm lại") if k in body}
    if "Trạng thái" in changes and changes["Trạng thái"] not in VIEC_STATUS:
        raise StoreError("Trạng thái không hợp lệ")
    if not changes:
        return rec
    changes["Cập nhật lúc"] = now_ms()
    # mốc kiểm lại tính từ ngày chuyển sang «Xong»
    if changes.get("Trạng thái") == "Xong" and rec["fields"].get("Trạng thái") != "Xong":
        changes["Xong lúc"] = now_ms()
    elif "Trạng thái" in changes and changes["Trạng thái"] != "Xong":
        changes["Xong lúc"] = ""
    if "Trạng thái" in changes and changes["Trạng thái"] != rec["fields"].get("Trạng thái"):
        f = rec["fields"]
        log(f"Việc SEO {f.get('Mã')}: {f.get('Trạng thái')} → {changes['Trạng thái']}", "", f.get("Mảng", ""), changes["Trạng thái"])
    return STORE.update(T_VIEC, record_id, changes)


# ------------------------------------------------------------------ 10 bảng theo 10 bước

def _tname(key):
    if key not in TB.TABLES:
        raise StoreError("Bảng không tồn tại")
    return TB.TABLES[key]["name"]


def _clean_fields(key, body):
    """Chỉ giữ trường có trong schema, ép kiểu số/ngày."""
    kinds = {f["n"]: f["k"] for f in TB.TABLES[key]["fields"]}
    out = {}
    for k, v in (body or {}).items():
        if k not in kinds:
            continue
        if kinds[k] in ("num", "dec", "date"):
            if v in ("", None):
                v = None
            else:
                try:
                    v = float(v)
                    v = int(v) if kinds[k] in ("num", "date") else round(v, 2)
                except (TypeError, ValueError):
                    raise StoreError(f"«{k}» phải là số")
        elif v is None:
            v = ""
        else:
            v = str(v)
        out[k] = v
    return out


def t_create(key, body):
    f = _clean_fields(key, body)
    if not str(f.get(TB.primary(key), "")).strip():
        raise StoreError(f"Cần nhập «{TB.primary(key)}»")
    return STORE.create(_tname(key), {k: v for k, v in f.items() if v not in ("", None)})


def t_update(key, rid, body):
    f = _clean_fields(key, body)
    if key == "sualoi":
        f = loi_on_update(rid, f)
    if key == "giadukien":
        f = gia_on_update(rid, f)
    if TB.primary(key) in f and not str(f[TB.primary(key)]).strip():
        raise StoreError(f"«{TB.primary(key)}» không được để trống")
    out = STORE.update(_tname(key), rid, f)
    if key == "sualoi":
        audit_sync()
    return out


def t_bulk(key, body):
    recs = [_clean_fields(key, r) for r in (body or {}).get("records", [])]
    recs = [{k: v for k, v in r.items() if v not in ("", None)} for r in recs if str(r.get(TB.primary(key), "")).strip()]
    if not recs:
        raise StoreError("Không có dòng hợp lệ để nhập")
    # bỏ dòng trùng giá trị trường chính với dữ liệu đã có
    have = {str(r["fields"].get(TB.primary(key), "")).strip().lower() for r in STORE.list(_tname(key))}
    seen, new = set(), []
    for r in recs:
        k = str(r[TB.primary(key)]).strip().lower()
        if k in have or k in seen:
            continue
        seen.add(k)
        new.append(r)
    if new:
        STORE.create_many(_tname(key), new)
    log(f"Nhập {len(new)} dòng vào bảng {_tname(key)} (bỏ {len(recs) - len(new)} trùng)")
    return {"ok": True, "message": f"Đã nhập {len(new)} dòng, bỏ qua {len(recs) - len(new)} dòng trùng."}


# ------------------------------------------------------------------ nhập bảng làm ở nơi khác (Google Sheet)
# Dòng tiêu đề của sheet dùng đúng tên cột của bảng (không phân biệt hoa thường, dấu). Dòng đã có (theo khoá) → cập nhật
# các ô sheet có giá trị; dòng chưa có → thêm. Ô trống trong sheet không xoá dữ liệu đang có.
SHEET_KEYS = {"lienket": ["Từ URL", "Đến URL", "Anchor"]}
# tên cột hay gặp trong sheet tự soạn → cột của bảng (so sau khi bỏ dấu, viết liền)
SHEET_ALIASES = {"tukhoa": {"Từ khoá chính": "Từ khoá", "Keyword": "Từ khoá", "Đường dẫn (URL)": "Trang đích", "URL": "Trang đích",
                            "URL đích": "Trang đích", "Lượng tìm kiếm": "Lượng tìm", "Volume": "Lượng tìm", "Search volume": "Lượng tìm",
                            "Cụm": "Cụm chủ đề", "Chủ đề": "Cụm chủ đề", "Intent": "Ý định", "Từ khoá phụ": "Từ khoá cha"}}


def _norm_h(s):
    import unicodedata
    s = unicodedata.normalize("NFD", str(s or "").lower().replace("đ", "d"))
    return re.sub(r"[^a-z0-9]", "", "".join(c for c in s if unicodedata.category(c) != "Mn"))


def _sheet_cell(kind, v):
    v = str(v or "").strip()
    if not v:
        return None
    if kind in ("num", "dec"):
        s = re.sub(r"^[Tt](?=\d)", "", v.replace("%", "").replace(" ", ""))  # «T3» (tháng dự án) → 3
        s = s.replace(".", "").replace(",", ".") if re.fullmatch(r"-?\d{1,3}(\.\d{3})+(,\d+)?", s) else s.replace(",", "")
        try:
            n = float(s)
        except ValueError:
            return None
        return int(n) if kind == "num" else round(n, 2)
    if kind == "date":
        m = re.match(r"^(\d{1,2})[/.-](\d{1,2})[/.-](\d{2,4})", v) or re.match(r"^(\d{4})-(\d{1,2})-(\d{1,2})", v)
        if not m:
            return None
        a, b, c = map(int, m.groups())
        y, mo, d = (a, b, c) if a > 31 else ((c + 2000 if c < 100 else c), b, a)
        try:
            return int(time.mktime((y, mo, d, 12, 0, 0, 0, 0, -1)) * 1000)
        except (OverflowError, ValueError):
            return None
    return v


def _sheet_rows(url):
    import csv
    import io
    return list(csv.reader(io.StringIO(_google_export(url, "sheet"))))


def _upsert(table, recs, keys, fix=None, on_change=None):
    """Dòng đã có (theo khoá) → cập nhật ô có giá trị; chưa có → thêm. Trả về (số thêm, số cập nhật)."""
    key_of = lambda f: tuple(_norm_h(f.get(k)) for k in keys)
    have = {}
    for r in STORE.list(table):
        have.setdefault(key_of(r["fields"]), r)
    new, ups = [], {}
    for f in recs:
        if not any(f.get(k) for k in keys):
            continue
        old = have.get(key_of(f))
        if fix:
            f = fix(f, old["fields"] if old else None)
        if old:
            ch = {k: v for k, v in f.items() if old["fields"].get(k) != v}
            if ch:
                if on_change:
                    on_change(old["fields"], ch)
                ups[old["record_id"]] = ch
        else:
            if on_change:
                on_change(None, f)
            new.append(f)
            have[key_of(f)] = {"record_id": None, "fields": f}
    if new:
        STORE.create_many(table, new)
    if ups:
        STORE.update_many(table, ups)
    return len(new), len(ups)


def _sheet_import(table, kinds, keys, url, fix=None, on_change=None, rows=None, aliases=None):
    """kinds: {tên cột: num|dec|date|text}. Trả về thông báo số dòng thêm / cập nhật."""
    rows = rows if rows is not None else _sheet_rows(url)
    want = {**{_norm_h(a): k for a, k in (aliases or {}).items() if k in kinds}, **{_norm_h(k): k for k in kinds}}
    hi = next((i for i, r in enumerate(rows[:10]) if sum(1 for c in r if _norm_h(c) in want) >= min(2, len(want))), None)
    if hi is None:
        raise StoreError("Không thấy dòng tiêu đề khớp tên cột của bảng. Cột cần có, VD: " + " · ".join(list(kinds)[:8]))
    cols = {i: want[_norm_h(c)] for i, c in enumerate(rows[hi]) if _norm_h(c) in want}
    if not any(k in cols.values() for k in keys):
        raise StoreError("Sheet thiếu cột khoá «" + " / ".join(keys) + "» để biết dòng nào là dòng nào")
    recs = [{cols[i]: v for i, c in enumerate(r) if i in cols for v in [_sheet_cell(kinds[cols[i]], c)] if v is not None} for r in rows[hi + 1:]]
    n_new, n_up = _upsert(table, recs, keys, fix, on_change)
    msg = f"Từ Google Sheet: thêm {n_new} dòng, cập nhật {n_up} dòng ({len(cols)} cột khớp: {', '.join(cols.values())})"
    log(f"{table} · {msg}")
    return {"ok": True, "message": msg}


def t_sheet(key, body):
    tname = _tname(key)
    kinds = {f["n"]: f["k"] if f["k"] in ("num", "dec", "date") else "text" for f in TB.TABLES[key]["fields"]}
    def fix(f, old):  # từ khoá tự soạn = kế hoạch; đường dẫn «/…» → link đầy đủ của web
        if str(f.get("Trang đích", "")).startswith("/"):
            f["Trang đích"] = cur_site()["url"].rstrip("/") + f["Trang đích"]
        return {**f, "Nguồn": f.get("Nguồn") or "Kế hoạch"}
    fix = fix if key == "tukhoa" else None
    if key == "tukhoa":
        rows = _sheet_rows((body or {}).get("url"))
        plan = parse_plan_rows(rows)
        if plan and set(plan[2]) & {"blog", "mapping", "noidung"}:
            return viec_sheet({"rows": rows})
        return _sheet_import(tname, kinds, SHEET_KEYS.get(key, [TB.primary(key)]), None, fix, aliases=SHEET_ALIASES.get(key), rows=rows)
    return _sheet_import(tname, kinds, SHEET_KEYS.get(key, [TB.primary(key)]), (body or {}).get("url"), fix, aliases=SHEET_ALIASES.get(key))


def viec_sheet(body):
    kinds = {n: {2: "num", 5: "date"}.get(t, "text") for n, t, _ in SCHEMA[T_VIEC] if n not in ("Cập nhật lúc", "Xong lúc", "Hiện tại", "Đo lúc", "Kết quả đo", "Nguồn kế hoạch")}

    def fix(f, old):
        # Pha/Mảng/Trạng thái phải đúng tên có sẵn, sai thì tab Kế hoạch không hiện dòng đó
        p = str(f.get("Pha", ""))
        if p and p not in PHA:
            m = re.search(r"[1-5]", p)
            f["Pha"] = PHA[int(m.group()) - 1] if m else next((x for x in PHA if _norm_h(p) in _norm_h(x)), PHA[0])
        if not f.get("Pha") and old is None:
            tu = int(f.get("Từ tháng") or 1)
            f["Pha"] = PHA[0] if tu <= 1 else PHA[1] if tu <= 3 else PHA[2] if tu <= 6 else PHA[3] if tu <= 9 else PHA[4]
        if f.get("Mảng") and f["Mảng"] not in MANG:
            f["Mảng"] = next((x for x in MANG if _norm_h(f["Mảng"]) in _norm_h(x) or _norm_h(x) in _norm_h(f["Mảng"])), f["Mảng"])
        if f.get("Chỉ số") and f["Chỉ số"] not in METRICS:
            f["Chỉ số"] = next((x for x in METRICS if _norm_h(f["Chỉ số"]) in _norm_h(x)), f["Chỉ số"])
        if f.get("Trạng thái") and f["Trạng thái"] not in VIEC_STATUS:
            f["Trạng thái"] = next((x for x in VIEC_STATUS if _norm_h(x) == _norm_h(f["Trạng thái"])), "Chưa làm")
        if f.get("Trạng thái") == "Xong" and (old or {}).get("Trạng thái") != "Xong":
            f["Xong lúc"] = now_ms()  # mốc kiểm lại tính từ đây
        if old is None:
            f.setdefault("Trạng thái", "Chưa làm")
            f["Cập nhật lúc"] = now_ms()
        return f

    def on_change(old, ch):
        # mỗi việc đổi trạng thái từ sheet ghi 1 dòng Nhật ký → xem lại tiến độ theo thời gian
        if old is None:
            log(f"Việc SEO {ch.get('Mã')}: thêm từ sheet ({ch.get('Trạng thái', 'Chưa làm')})", "", ch.get("Mảng", ""), ch.get("Trạng thái", ""))
        else:
            ch["Cập nhật lúc"] = now_ms()
            if "Trạng thái" in ch:
                log(f"Việc SEO {old.get('Mã')}: {old.get('Trạng thái') or 'Chưa làm'} → {ch['Trạng thái']} (sheet)", "", old.get("Mảng", ""), ch["Trạng thái"])
    rows = (body or {}).get("rows") or _sheet_rows((body or {}).get("url"))
    if any("ma" in [_norm_h(c) for c in r] for r in rows[:10]):  # mẫu cột của app (có cột «Mã»)
        return _sheet_import(T_VIEC, kinds, ["Mã"], None, fix, on_change, rows=rows)
    return import_plan(rows, fix, on_change)


def import_plan(rows, fix=None, on_change=None):
    """Nhập sheet kế hoạch nhiều bảng: việc (tab Kế hoạch) + từ khoá (B2) + thẻ bài (B6)."""
    plan = parse_plan_rows(rows)
    if not plan:
        raise StoreError("Không nhận ra bảng kế hoạch: cần cột «Mã» (mẫu của app) hoặc các bảng «Hạng mục công việc», «Nhóm chỉ số», "
                         "«Tiêu đề bài viết / Trang» + «Đường dẫn (URL)», «Cấp độ» + «Từ khóa chính»")
    viec, kw, seen = plan
    for f in viec:
        f.setdefault("Mảng", _guess_mang(f["Công đoạn"] + " " + f.get("Đầu ra", "")))

    def fix2(f, old):
        # cùng một trang ở 2 bảng/sheet khác nhau: bảng thứ hai chỉ điền ô còn trống, không ghi đè qua lại mỗi lần đồng bộ
        if old and old.get("Nguồn kế hoạch") and f.get("Nguồn kế hoạch") and old["Nguồn kế hoạch"] != f["Nguồn kế hoạch"]:
            for k in ("Từ tháng", "Đến tháng", "Hạn", "Đầu ra", "Xong khi", "Link nội bộ bắt buộc", "Công đoạn", "Nguồn kế hoạch", "Title dự kiến",
                      "Từ khoá theo dõi"):
                if old.get(k) not in (None, "") and k in f:
                    del f[k]
        return fix(f, old) if fix else f
    a, b = _upsert(T_VIEC, viec, ["Mã"], fix2, on_change)
    def kfix(f, old):  # từ khoá vừa ở mapping vừa ở kế hoạch bài viết: giữ dòng đã có, chỉ điền ô trống
        src = lambda x: "bv" if "bài viết" in str((x or {}).get("Ghi chú", "")) else "map"
        if old and "Theo" in str(old.get("Ghi chú", "")) and src(old) != src(f):
            for k in ("Nhóm URL", "Vai trò", "Trang đích", "Cụm chủ đề", "Ghi chú", "Trạng thái"):
                if old.get(k) not in (None, "") and k in f:
                    del f[k]
        return f
    c, d = _upsert(_tname("tukhoa"), kw, ["Từ khoá"], kfix) if kw else (0, 0)
    n_post = plan_posts()
    names = {"lotrinh": "lộ trình", "kpi": "KPI", "noidung": "nội dung theo tuần", "mapping": "keyword mapping", "outline": "dàn ý",
             "blog": "kế hoạch bài viết"}
    msg = (f"Từ sheet kế hoạch ({', '.join(names[x] for x in dict.fromkeys(seen))}): việc thêm {a}, cập nhật {b}"
           + (f"; từ khoá thêm {c}, cập nhật {d}" if kw else "") + (f"; tạo {n_post} thẻ bài ở B6" if n_post else ""))
    log(msg)
    return {"ok": True, "message": msg}


def plan_posts():
    """Mỗi trang trong kế hoạch nội dung (việc ND-…) có một thẻ ở B6 · Content để viết đúng kế hoạch. Đã có thẻ cùng slug thì bỏ qua."""
    have = {str(r["fields"].get("Slug") or "") for r in STORE.list(T_BAI)}
    site, n = cur_site()["url"].rstrip("/"), 0
    for r in STORE.list(T_VIEC):
        f = r["fields"]
        if not str(f.get("Mã", "")).startswith("ND-") or not f.get("URL"):
            continue
        slug = f["URL"].rstrip("/").split("/")[-1] or slugify(f.get("Công đoạn", ""))
        if slug in have:
            continue
        kw = (f.get("Từ khoá theo dõi") or f.get("Công đoạn") or "").strip()
        loai, ten = _norm_spaced(f.get("Đầu ra", "").split(" · ")[0]), _norm_spaced(f.get("Công đoạn", ""))  # «Loại trang» của sheet
        kind = ("So sánh" if re.search(r" hay |so sanh", ten) else "Trang tour/combo" if re.search(r"trang dich|money", loai)
                else "Cẩm nang địa điểm")
        note = [f"Theo kế hoạch nội dung: {f.get('Công đoạn', '')}", f.get("Đầu ra", "")]
        if f.get("Title dự kiến"):
            note.append(f"Title dự kiến: {f['Title dự kiến']}")
        if f.get("Link nội bộ bắt buộc"):
            note.append(f"Link nội bộ bắt buộc: {f['Link nội bộ bắt buộc']}")
        rec = api_create({"Từ khoá": kw, "Slug": slug, "Loại trang": kind, "Người phụ trách": f.get("Người phụ trách", ""),
                          "Ghi chú": "\n".join(x for x in note if x), "Hạn": f.get("Hạn")})
        STORE.update(T_BAI, rec["record_id"], {"Link bài": site + f["URL"] if f["URL"].startswith("/") else f["URL"]})
        have.add(slug)
        n += 1
    return n


def _guess_mang(t):
    t = _norm_spaced(t)
    for pat, m in [(r"technical|ky thuat|schema|toc do|core web|pagespeed|sitemap|canonical", "Kỹ thuật"),
                   (r"backlink|pr|koc|blogger|bao chi|offsite", "Offsite & PR"),
                   (r"google business|maps|danh gia|review|local", "Local SEO & đánh giá"),
                   (r"do luong|ga4|search console|chuyen doi|cro|kpi", "Đo lường & báo cáo"),
                   (r"day top|tu khoa tiem nang|on-?page", "Onpage"),
                   (r"noi dung|bai|cam nang|content|trang dich", "Nội dung"),
                   (r"link noi bo|internal", "Liên kết nội bộ")]:
        if re.search(pat, t):
            return m
    return ""


def _sa_key():
    key = (ENV.get("GOOGLE_SA_JSON") or ENV.get("GOOGLE_SA_KEY") or "").strip().lstrip("﻿").strip()  # chép từ Notepad hay dính BOM
    return key if not key or key.startswith("{") or os.path.isabs(key) else str(ROOT / key)


def _metric_values(names):
    """Đo các chỉ số trong METRICS cho web đang chọn → {tên: (giá trị hoặc None, lý do không đo được)}."""
    out, need = {}, set(names)
    count = lambda key, fn: sum(1 for r in STORE.list(_tname(key)) if fn(r["fields"]))
    local = {
        "Số bài đã đăng": lambda: sum(1 for r in STORE.list(T_BAI) if r["fields"].get("Trạng thái") == "Đã đăng"),
        "Số link nội bộ đang live": lambda: count("lienket", lambda f: f.get("Loại") == "Nội bộ" and f.get("Trạng thái") == "Đang live"),
        "Số backlink đang live": lambda: count("lienket", lambda f: f.get("Loại") != "Nội bộ" and f.get("Trạng thái") == "Đang live"),
        "Số đánh giá Google": lambda: sum(int(r["fields"].get("Số đánh giá") or 0) for r in STORE.list(_tname("hoso"))
                                          if re.search(r"google|gbp", _norm_h(r["fields"].get("Nền tảng")))),
        "Số trang đích đạt onpage": lambda: count("trang", lambda f: (f.get("Điểm onpage") or 0) >= 80),
        "Số trang qua cửa chặn GEO": lambda: count("trang", lambda f: f.get("Qua cửa chặn GEO") == "Đạt"),
    }
    for n in need & set(local):
        try:
            out[n] = (local[n](), "")
        except Exception as e:
            out[n] = (None, str(e))
    gsc_need = need & {"GSC lượt nhấp 28 ngày", "GSC lượt hiển thị 28 ngày", "Số từ khoá top 10 (GSC)", "Số từ khoá top 3 (GSC)"}
    ga4_need = need & {"Phiên organic 28 ngày (GA4)", "Chuyển đổi organic 28 ngày (GA4)"}
    if gsc_need or ga4_need:
        token = None
        try:
            token, _ = GAPI.access_token(_sa_key())
        except Exception as e:
            for n in gsc_need | ga4_need:
                out[n] = (None, f"chưa đăng nhập Google được: {e}")
        if token and gsc_need:
            site = cur_site().get("gsc")
            try:
                if not site:
                    raise StoreError("web chưa khai GSC")
                s_, e_ = GAPI._range(28, None, None, 3, None)
                tot = (GAPI._gsc(token, site, s_.isoformat(), e_.isoformat(), []) or [{}])[0]
                qs = GAPI._gsc(token, site, s_.isoformat(), e_.isoformat(), ["query"]) if need & {"Số từ khoá top 10 (GSC)", "Số từ khoá top 3 (GSC)"} else []
                vals = {"GSC lượt nhấp 28 ngày": int(tot.get("clicks", 0)), "GSC lượt hiển thị 28 ngày": int(tot.get("impressions", 0)),
                        "Số từ khoá top 10 (GSC)": sum(1 for q in qs if q["position"] <= 10),
                        "Số từ khoá top 3 (GSC)": sum(1 for q in qs if q["position"] <= 3)}
                for n in gsc_need:
                    out[n] = (vals[n], "")
            except Exception as e:
                for n in gsc_need:
                    out[n] = (None, f"GSC: {e}")
        if token and ga4_need:
            try:
                if not cur_site().get("ga4"):
                    raise StoreError("web chưa khai GA4")
                _, rows = GAPI.ga4_pages(token, cur_site()["ga4"], 28)
                ses = sum(float(r[1] or 0) for r in rows[1:])
                conv = sum(float(r[3] or 0) for r in rows[1:])
                for n in ga4_need:
                    out[n] = (int(ses if "Phiên" in n else conv), "")
            except Exception as e:
                for n in ga4_need:
                    out[n] = (None, f"GA4: {e}")
    return out


_MEASURE = {}  # web → giây lần đo gần nhất


def _gsc_positions():
    """{truy vấn (bỏ dấu, thường): vị trí TB 28 ngày} của web đang chọn; lỗi → chuỗi lý do."""
    try:
        site = cur_site().get("gsc")
        if not site:
            return "web chưa khai GSC"
        token, _ = GAPI.access_token(_sa_key())
        s_, e_ = GAPI._range(28, None, None, 3, None)
        return {_norm_spaced(q["keys"][0]): q["position"] for q in GAPI._gsc(token, site, s_.isoformat(), e_.isoformat(), ["query"])}
    except Exception as e:
        return f"GSC: {e}"


def viec_measure(body):
    """Đo «Hiện tại» cho mọi việc có «Chỉ số». Tự động: cách nhau ≥ 30 phút; bấm «Đo chỉ số» thì đo ngay."""
    sid = cur_site()["id"]
    if not (body or {}).get("force") and time.time() - _MEASURE.get(sid, 0) < 1800:
        return {"ok": True, "measured": False, "message": "Đã đo trong 30 phút gần đây"}
    rows = [r for r in STORE.list(T_VIEC) if r["fields"].get("Chỉ số")]
    if not rows:
        return {"ok": True, "measured": False, "message": "Chưa có việc nào khai «Chỉ số» + «Mục tiêu»"}
    PER_ROW = {"Từ khoá trong top (GSC)", "Trang đạt kiểm (đăng + link nội bộ)"}
    vals = _metric_values({r["fields"]["Chỉ số"] for r in rows} - PER_ROW)
    qpos = _gsc_positions() if any(r["fields"]["Chỉ số"] == "Từ khoá trong top (GSC)" for r in rows) else {}
    pages = {}
    ups, reached, errs = {}, 0, set()
    for r in rows:
        f = r["fields"]
        note = ""
        if f["Chỉ số"] == "Từ khoá trong top (GSC)":
            if isinstance(qpos, str):
                v, err = None, qpos
            else:
                top, keys = int(f.get("Top") or 10), [k.strip() for k in str(f.get("Từ khoá theo dõi") or "").split(";") if k.strip()]
                pos = {k: qpos.get(_norm_spaced(k)) for k in keys}
                v, err = sum(1 for p in pos.values() if p and p <= top), ""
                note = " · ".join(f"{k}: {('%.1f' % p) if p else 'chưa có hiển thị'}" for k, p in pos.items())
        elif f["Chỉ số"] == "Trang đạt kiểm (đăng + link nội bộ)":
            ok, total, note = _plan_page_check(f, pages)
            v, err = ok, ""
            if not f.get("Mục tiêu") or f["Mục tiêu"] != total:
                f["Mục tiêu"] = total
                ups.setdefault(r["record_id"], {})["Mục tiêu"] = total
        else:
            v, err = vals.get(f["Chỉ số"], (None, "app chưa đo được chỉ số này"))
        if v is None:
            errs.add(f"{f['Chỉ số']} ({err})")
            continue
        ups.setdefault(r["record_id"], {}).update({"Hiện tại": v, "Đo lúc": now_ms(), **({"Kết quả đo": note} if note else {})})
        goal = f.get("Mục tiêu")
        if goal and v >= goal and (f.get("Hiện tại") or 0) < goal:
            reached += 1
            log(f"Việc SEO {f.get('Mã')}: đạt mục tiêu «{f['Chỉ số']}» {v}/{goal}", "", f.get("Mảng", ""), "Đạt mục tiêu")
    if ups:
        STORE.update_many(T_VIEC, ups)
    _MEASURE[sid] = time.time()
    msg = f"Đo {len(ups)} việc có chỉ số" + (f", {reached} việc vừa đạt mục tiêu" if reached else "") + (" · chưa đo được: " + "; ".join(sorted(errs)) if errs else "")
    return {"ok": True, "measured": True, "message": msg}


_PLAN_SYNC = {}  # web → {"at": giây, "message": …}
_PLAN_LOCK = threading.Lock()  # hai lần đồng bộ cùng lúc (mở tab + bấm nút) sẽ thêm trùng việc


def viec_sync(body):
    """Đọc lại sheet kế hoạch đã gắn (ô «Sheet kế hoạch»). force=False: bỏ qua nếu vừa đọc trong 60 giây."""
    s = cur_site()
    url = s.get("plan_sheet", "")
    if not url:
        return {"ok": True, "linked": False, "message": "Chưa gắn link sheet kế hoạch"}
    with _PLAN_LOCK:
        last = _PLAN_SYNC.get(s["id"])
        if last and not (body or {}).get("force") and time.time() - last["at"] < 60:
            return {"ok": True, "linked": True, "url": url, **last}
        try:
            msg = viec_sheet({"url": url})["message"]
        except StoreError as e:
            msg = f"Lỗi đọc sheet: {e}"
        m = viec_measure({"force": bool((body or {}).get("force"))})  # đo lại chỉ số theo kế hoạch vừa đọc
        if m.get("measured"):
            msg += " · " + m["message"]
        _PLAN_SYNC[s["id"]] = {"at": time.time(), "message": msg}
    return {"ok": True, "linked": True, "url": url, **_PLAN_SYNC[s["id"]]}


def viec_sheet_link(body):
    """Gắn / bỏ link sheet kế hoạch của web đang chọn (lưu ở bảng «Danh sách website» của Base chính)."""
    url = str((body or {}).get("url") or "").strip()
    if url and not re.search(r"/spreadsheets/d/", url):
        raise StoreError("Link không phải Google Sheet")
    if MAIN_STORE.mode != "lark":
        raise StoreError("Cần chạy với Lark Base để lưu link")
    s = cur_site()
    tid = MAIN_STORE._table_id(T_SITES)
    have = {x["field_name"] for x in MAIN_STORE._req("GET", f"/open-apis/bitable/v1/apps/{MAIN_STORE.base}/tables/{tid}/fields?page_size=100")["items"]}
    for fd in SITE_FIELDS:
        if fd[0] not in have:
            MAIN_STORE._req("POST", f"/open-apis/bitable/v1/apps/{MAIN_STORE.base}/tables/{tid}/fields", MAIN_STORE._field_def(fd))
    if s.get("row_id"):
        MAIN_STORE.update(T_SITES, s["row_id"], {"Sheet kế hoạch": url})
    else:  # web chính chưa có dòng: tạo dòng chỉ để lưu link (Bật = Không nên không thành web thứ hai)
        r = MAIN_STORE.create(T_SITES, {"Tên": s["name"], "Website": s["url"], "Bật": "Không", "Sheet kế hoạch": url})
        s["row_id"] = r["record_id"]
    s["plan_sheet"] = url
    _PLAN_SYNC.pop(s["id"], None)
    return viec_sync({"force": True}) if url else {"ok": True, "linked": False, "message": "Đã bỏ link sheet kế hoạch"}


def site_seed(key):
    """Dữ liệu mẫu cho web đang chọn: web khác thì đổi rootytrip.com trong chữ mẫu thành tên miền của web đó,
    và đổi tên Rooty Trip thành tên web nếu web đó không phải thương hiệu Rooty (vd Routine)."""
    rows = TB.SEEDS[key]
    s = cur_site()
    if s["main"]:
        return rows
    url, name = site_url(), s["name"]
    other_brand = not any("rooty" in b.lower() for b in [name, *s.get("brands", [])])

    def fix(v):
        v = v.replace("https://rootytrip.com", url).replace("rootytrip.com", s["id"])
        if other_brand:
            v = re.sub(r"Rooty Trip|\bRooty\b(?!-)", name, v)
            v = re.sub(r"(?i)\brooty trip\b", name.lower(), v)
        return v
    return [{k: fix(v) if isinstance(v, str) else v for k, v in r.items()} for r in rows]


def t_seed(key):
    if key not in TB.SEEDS:
        raise StoreError("Bảng này không có dữ liệu mẫu")
    if key in TB.MAIN_ONLY_SEEDS and not cur_site()["main"]:
        raise StoreError("Dữ liệu mẫu của bảng này là của rootytrip.com — web này cần làm riêng")
    return t_bulk(key, {"records": site_seed(key)})


def import_crawl():
    rows, src = TB.crawl_rows(site_dir())
    have = {r["fields"].get("URL") for r in STORE.list(_tname("trang"))}
    recs = TB.trang_from_crawl(rows, have)
    if recs:
        STORE.create_many(_tname("trang"), recs)
    log(f"Nạp {len(recs)} trang từ {src} vào Trang đích")
    return {"ok": True, "message": f"Đã nạp {len(recs)} trang từ {src}" if recs else "Không có trang mới để nạp."}


def import_audit():
    """Đồng bộ Audit với báo cáo mới nhất: thêm vấn đề mới, cập nhật số trang,
    mở lại vấn đề 'Đã sửa' nếu vẫn còn, tự đóng vấn đề từ crawl không còn xuất hiện."""
    rows, src = TB.crawl_rows(site_dir())
    existing = {r["fields"].get("Vấn đề"): r for r in STORE.list(_tname("audit"))}
    found = TB.audit_from_reports(rows, src, site_dir(), set())
    found_names = {f["Vấn đề"] for f in found}
    today = time.strftime("%d/%m/%Y")
    new, upd, reopened, closed = [], 0, 0, 0
    for f in found:
        old = existing.get(f["Vấn đề"])
        if not old:
            new.append(f)
            continue
        ch = {"Số trang": f["Số trang"], "URL ví dụ": f["URL ví dụ"], "Nguồn": f["Nguồn"]}
        if old["fields"].get("Trạng thái") == "Đã sửa":
            ch["Trạng thái"] = "Mới"
            ch["Ghi chú"] = (old["fields"].get("Ghi chú") or "") + f"\n{today}: mở lại — báo cáo {src} vẫn thấy {f['Số trang']} trang."
            reopened += 1
        STORE.update(_tname("audit"), old["record_id"], ch)
        upd += 1
    complete = TB.crawl_complete(site_dir())  # crawl dừng giữa chừng thì không tự đóng
    for name, old in existing.items():
        fo = old["fields"]
        if complete and name not in found_names and str(fo.get("Nguồn", "")).startswith("crawl-") and fo.get("Trạng thái") not in ("Đã sửa", "Bỏ qua"):
            STORE.update(_tname("audit"), old["record_id"], {"Trạng thái": "Đã sửa", "Số trang": 0,
                         "Ghi chú": (fo.get("Ghi chú") or "") + f"\n{today}: tự đóng — báo cáo {src} không còn thấy."})
            closed += 1
    if new:
        STORE.create_many(_tname("audit"), new)
    msg = f"Audit: {len(new)} vấn đề mới · cập nhật {upd} · mở lại {reopened} · tự đóng {closed}"
    if not complete:
        msg += " (crawl chưa quét hết site nên không tự đóng vấn đề nào)"
    log(msg)
    return {"ok": True, "message": msg}


def audit_export():
    """Nút «Xuất toàn bộ link lỗi» ở B5: mọi URL của lỗi crawl + mọi dòng bảng Sửa lỗi từng trang."""
    try:
        rows, src = TB.crawl_rows(site_dir())
        st = {r["fields"].get("Vấn đề"): r["fields"].get("Trạng thái") or "" for r in STORE.list(_tname("audit"))}
        out = [{"Nguồn": src, **x, "Trạng thái": st.get(x["Vấn đề"], "")} for x in TB.audit_export_rows(rows, site_dir())]
    except FileNotFoundError:
        out = []
    for r in STORE.list(_tname("sualoi")):
        f = r["fields"]
        out.append({"Nguồn": f.get("Đợt quét") or "Báo cáo lỗi (.xlsx)", "Vấn đề": f.get("Loại lỗi") or "", "Hạng mục": "",
                    "Mức độ": f.get("Mức độ") or "", "URL": f.get("URL") or "", "Chi tiết": f.get("Chi tiết lỗi") or "",
                    "Cách sửa": f.get("Cần sửa gì") or "", "Trạng thái": f.get("Trạng thái") or "", "Đã sửa gì": f.get("Đã sửa gì") or ""})
    host = urllib.parse.urlsplit(site_url()).netloc.replace("www.", "")
    return {"name": f"loi-audit-{host}-{time.strftime('%Y-%m-%d')}.csv", "rows": out}


# ------------------------------------------------------------------ Technical SEO: kiểm tự động + chạy crawl
import subprocess  # noqa: E402
import techcheck  # noqa: E402


def site_url():
    return cur_site()["url"]


def site_brand():
    """Tên thương hiệu để chấm GEO: web chính = Rooty Trip, web khác = tên web (VD «Routine Hospitality»)."""
    s = cur_site()
    return "Rooty Trip" if s["main"] else (s.get("name") or "")


# Cấu hình nội dung từng web (cột trong «Danh sách website»; ô trống → mặc định theo tên miền bên dưới).
SITE_CFG = [  # (cột, khoá, gợi ý)
    ("Loại sản phẩm", "products", "Các loại sản phẩm đang bán, cách nhau dấu phẩy"),
    ("Mẫu URL sản phẩm", "patterns", "Mỗi dòng 1 mẫu: «/hotel/» = trang con là sản phẩm; «/tour-» = trang cấp 1 bắt đầu bằng mẫu, chỉ tính khi có schema sản phẩm"),
    ("Nguồn dữ liệu", "sources", "Trang công khai để đối chiếu dữ kiện (bảng giá, lịch, trang chính thức) — mỗi dòng «Tên | URL»; giá Net / wiki nội bộ không ghi ở đây"),
    ("Link chính sách", "policies", "Trang chính sách huỷ / hoàn / thanh toán — mỗi dòng 1 URL"),
    ("CTA chính", "cta", "Lời kêu gọi chính của bài + nơi dẫn tới"),
    ("Luật thương hiệu", "rules", "Mỗi dòng 1 luật AI phải giữ khi chấm (không hứa gì, không ghi gì…)"),
    ("Thương hiệu cấm nhắc", "forbid", "Tên / tên miền bài trên web này không được nhắc, cách nhau dấu phẩy"),
]
_ROOTY_RULES = ("Không xếp Rooty Trip #1 khi không có cách chấm công khai\n"
                "Không ghi «số 1 / rẻ nhất / cam kết 100% / 24/7 / Best Price» khi không có nguồn\n"
                "HDV tiếng Hàn / tiếng Nga thuê ngoài theo yêu cầu, không ghi là có sẵn\n"
                "Không đưa giá Net lên bài\n"
                "Đặt xe / khách sạn / vé máy bay là gửi yêu cầu, chờ Rooty xác nhận")
SITE_CFG_DEFAULT = {
    "rootytrip.com": {"products": "Tour trong ngày, tour trọn gói, combo nghỉ dưỡng, vé tham quan, thuê xe, khách sạn",
                      "patterns": "/san-pham/\n/product/\n/tour-\n/combo-\n/ve-\n/cano-",
                      "cta": "Đặt tour / combo / vé trên rootytrip.com — hotline, Zalo, WhatsApp 088.606.8886",
                      "rules": _ROOTY_RULES, "forbid": ""},
    "rootytrip.vn": {"products": "Tour trong ngày, tour trọn gói, combo nghỉ dưỡng, vé tham quan",
                     "patterns": "/san-pham/\n/product/\n/tour-\n/combo-\n/ve-",
                     "cta": "Đặt tour / combo / vé trên rootytrip.vn", "rules": _ROOTY_RULES, "forbid": ""},
    "routinehospitality.vn": {"products": "Khách sạn (PITO, Routine Hotel…), hạng phòng, gói phòng, tour trong ngày",
                              "patterns": "/hotel/\n/tour-\n/cano-",
                              "cta": "Đặt phòng / đặt tour trên routinehospitality.vn",
                              "rules": "Bài chỉ đứng tên Routine Hospitality, không nhắc Rooty Trip / rootytrip.com\nKhông đưa giá Net / giá hợp đồng",
                              "forbid": "Rooty Trip, rootytrip.com"},
    "rootyyacht.com": {"products": "Tour du thuyền, thuê du thuyền riêng, thuê cano",
                       "patterns": "/tour-du-thuyen/\n/thue-du-thuyen/\n/thue-cano",
                       "cta": "Đặt tour / thuê du thuyền trên rootyyacht.com", "rules": "Không đưa giá Net", "forbid": ""},
}


def site_cfg(s=None) -> dict:
    """Cấu hình nội dung của web (ô trong bảng, trống thì mặc định theo tên miền)."""
    s = s or cur_site()
    raw, dflt = s.get("cfg") or {}, SITE_CFG_DEFAULT.get(_host(s["url"]), {})
    return {k: (str(raw.get(col) or "").strip() or dflt.get(k, "")) for col, k, _ in SITE_CFG}


def site_forbid() -> list:
    return [x.strip() for x in site_cfg()["forbid"].split(",") if x.strip()]


def site_cfg_prompt() -> str:
    """Khối ngữ cảnh web cho AI (chấm cổng, sổ dữ kiện)."""
    c = site_cfg()
    rows = [f"- Thương hiệu: {site_brand()} ({site_url()}) — trong tiêu chí, chữ «Rooty» nghĩa là thương hiệu của web này"]
    rows += [f"- {lab}: {c[k]}" for lab, k in (("Sản phẩm đang bán", "products"), ("CTA chính", "cta"), ("Link chính sách", "policies")) if c[k]]
    if c["forbid"]:
        rows.append(f"- Bài không được nhắc: {c['forbid']}")
    if c["rules"]:
        rows.append("- Luật thương hiệu:\n" + "\n".join("  · " + x.strip() for x in c["rules"].split("\n") if x.strip()))
    return "CẤU HÌNH WEB:\n" + "\n".join(rows)


def site_cfg_get():
    s, c = cur_site(), site_cfg()
    raw, dflt = s.get("cfg") or {}, SITE_CFG_DEFAULT.get(_host(s["url"]), {})
    return {"site": s["name"], "url": s["url"], "editable": MAIN_STORE.mode == "lark",
            "fields": [{"label": col, "key": k, "hint": hint, "value": c[k], "default": dflt.get(k, ""),
                        "isDefault": not str(raw.get(col) or "").strip()} for col, k, hint in SITE_CFG]}


def site_cfg_save(body):
    """Lưu cấu hình web đang chọn vào bảng «Danh sách website» (web chính chưa có dòng thì tạo dòng Bật = Không)."""
    if MAIN_STORE.mode != "lark":
        raise StoreError("Cần chạy với Lark Base để lưu cấu hình web")
    s = cur_site()
    tid = MAIN_STORE._table_id(T_SITES)
    have = {x["field_name"] for x in MAIN_STORE._req("GET", f"/open-apis/bitable/v1/apps/{MAIN_STORE.base}/tables/{tid}/fields?page_size=100")["items"]}
    for fd in SITE_FIELDS:
        if fd[0] not in have:
            MAIN_STORE._req("POST", f"/open-apis/bitable/v1/apps/{MAIN_STORE.base}/tables/{tid}/fields", MAIN_STORE._field_def(fd))
    ch = {col: str((body or {}).get(col) or "").strip()[:3000] for col, _, _ in SITE_CFG if col in (body or {})}
    if s.get("row_id"):
        MAIN_STORE.update(T_SITES, s["row_id"], ch)
    else:
        r = MAIN_STORE.create(T_SITES, {"Tên": s["name"], "Website": s["url"], "Bật": "Không", **ch})
        s["row_id"] = r["record_id"]
    s["cfg"] = {**(s.get("cfg") or {}), **ch}
    _SITES_CACHE["at"] = 0
    log(f"Cấu hình web {s['name']}: lưu " + ", ".join(k for k, v in ch.items()))
    return {"ok": True, "message": f"Đã lưu cấu hình {s['name']} (ô để trống = dùng mặc định)"}


def sync_checklist():
    """Đưa bảng Checklist audit về đúng danh sách mới nhất (thêm mục mới, cập nhật tên/hạng mục), giữ nguyên kết quả đã chấm."""
    tname = _tname("kythuat")
    recs = STORE.list(tname)
    by_code = {r["fields"].get("Mã"): r for r in recs}
    new, ups = [], {}
    for c, m, a, g, lv, auto, how in TB.TECH_CHECKLIST:
        want = {"Mục kiểm": m, "Hạng mục": a, "Nhóm": g, "Mức độ": lv, "Kiểm tự động": "Có" if auto else "Không", "Cách kiểm / cách sửa": how}
        r = by_code.get(c)
        if not r:
            new.append({**want, "Mã": c, "Kết quả": "Chưa kiểm"})
        elif any(r["fields"].get(k) != v for k, v in want.items()):
            ups[r["record_id"]] = want
    if new:
        STORE.create_many(tname, new)
    if ups:
        STORE.update_many(tname, ups)
    return len(new), len(ups)


def _apply_tech(results: dict):
    tname = _tname("kythuat")
    sync_checklist()
    recs = STORE.list(tname)
    by_code = {r["fields"].get("Mã"): r for r in recs}
    now = now_ms()
    STORE.update_many(tname, {by_code[c]["record_id"]: {"Kết quả": res, "Chi tiết kết quả": detail, "Lần kiểm": now}
                              for c, (res, detail) in results.items() if c in by_code})
    ok = sum(1 for v in results.values() if v[0] == "Đạt")
    bad = sum(1 for v in results.values() if v[0] == "Chưa đạt")
    return ok, bad, len(results)


def _safe_dict(fn, codes):
    try:
        return fn()
    except Exception as e:
        return {c: ("Chưa kiểm", f"Lỗi khi kiểm: {str(e)[:150]}") for c in codes}


def tech_check():
    key = ENV.get("PAGESPEED_API_KEY")
    results = techcheck.check_site(site_url(), key)
    try:
        rows, _ = TB.crawl_rows(site_dir())
    except FileNotFoundError:
        rows = []
    results.update(techcheck.check_crawl(rows, site_dir()))
    results.update(techcheck.check_extra(site_url(), rows, key))
    results.update(_safe_dict(lambda: techcheck.check_agent(site_url(), rows, site_cfg()["patterns"]), ("X01", "X02", "X03")))
    results.update(techcheck.check_tables({k: [r["fields"] for r in STORE.list(_tname(k))] for k in ("trang", "tukhoa", "hoso", "lienket")}))
    ok, bad, n = _apply_tech(results)
    msg = f"Kiểm tự động {n} mục (5 hạng mục): {ok} đạt · {bad} chưa đạt · {n - ok - bad} chưa kiểm được"
    log(msg)
    return {"ok": True, "message": msg}


CRAWLS: dict[str, dict] = {}


def crawl_state():
    return CRAWLS.setdefault(cur_site()["id"], {"running": False, "lines": [], "started": 0, "finished": 0, "rc": None, "result": ""})


class _CrawlProxy:
    """CRAWL cũ → trạng thái crawl của web đang chọn."""
    def __getitem__(self, k):
        return crawl_state()[k]

    def __setitem__(self, k, v):
        crawl_state()[k] = v

    def update(self, **kw):
        crawl_state().update(**kw)


CRAWL = _CrawlProxy()


def _crawl_worker(max_pages):
    cmd = [sys.executable, "-u", "-X", "utf8", str(ROOT / "scripts" / "crawl_site.py"), site_url(),  # -u: in tiến độ ngay, không dồn cuối
           "--max-pages", str(max_pages), "--delay", "0.15", "--out-dir", str(site_dir())]
    try:
        p = subprocess.Popen(cmd, stdout=subprocess.PIPE, stderr=subprocess.STDOUT, text=True,
                             encoding="utf-8", errors="replace", cwd=str(ROOT))
        for line in p.stdout:
            CRAWL["lines"] = (CRAWL["lines"] + [line.rstrip()])[-8:]
        CRAWL["rc"] = p.wait()
        if CRAWL["rc"] == 0:
            parts = [import_crawl()["message"], import_audit()["message"]]
            rows, _ = TB.crawl_rows(site_dir())
            _apply_tech(techcheck.check_crawl(rows, site_dir()))
            parts.append("đã chấm lại các mục kiểm từ crawl trong Checklist audit")
            parts.append(onpage_rescore()["message"].split(" (")[0])
            CRAWL["result"] = " · ".join(parts)
        else:
            CRAWL["result"] = f"Crawl lỗi (mã {CRAWL['rc']}): " + " / ".join(CRAWL["lines"][-3:])
    except Exception as e:
        CRAWL["result"] = f"Crawl lỗi: {e}"
    finally:
        CRAWL["running"] = False
        CRAWL["finished"] = now_ms()
        log("Chạy crawl xong: " + CRAWL["result"][:300])


# ------------------------------------------------------------------ B2–B4: từ khoá, topic cluster, đối thủ
import kwtools as KW  # noqa: E402

JOBS: dict[str, dict] = {}


def job_key(name):
    s = cur_site()
    return name if s["main"] else f"{name}@{s['id']}"


def run_job(name, fn):
    name = job_key(name)
    if JOBS.get(name, {}).get("running"):
        raise StoreError("Việc này đang chạy, đợi xong đã.")
    st = JOBS[name] = {"running": True, "lines": [], "result": "", "started": now_ms(), "finished": 0}

    def say(m):
        st["lines"] = (st["lines"] + [m])[-8:]

    def work():
        try:
            st["result"] = fn(say) or "Xong"
        except Exception as e:
            st["result"] = f"Lỗi: {e}"
        finally:
            st["running"] = False
            st["finished"] = now_ms()
            log(f"{name}: {st['result'][:300]}")
    threading.Thread(target=in_site(work), daemon=True).start()
    return {"ok": True, "message": "Đã bắt đầu — chạy nền, trang tự cập nhật khi xong."}


def kw_expand(body):
    if (body or {}).get("__invalid__"):
        raise StoreError("Dữ liệu gửi lên không phải JSON hợp lệ")
    ids = set((body or {}).get("ids") or [])

    def job(say):
        seeds = [r for r in STORE.list(_tname("tukhoagoc"))
                 if (r["record_id"] in ids) or (not ids and r["fields"].get("Mở rộng") != "Đã mở rộng")]
        if not seeds:
            return "Không có từ khoá gốc nào cần mở rộng (đều đã mở rộng)."
        total_new = 0
        for i, s in enumerate(seeds, 1):
            f = s["fields"]
            seed = f.get("Từ khoá gốc", "").strip()
            say(f"[{i}/{len(seeds)}] Mở rộng «{seed}»…")
            kws = KW.expand_seed(seed, say)
            before = len(STORE.list(_tname("tukhoa")))
            recs = [{"Từ khoá": k, "Ý định": KW.guess_intent(k), "Giai đoạn": KW.INTENT_STAGE[KW.guess_intent(k)],
                     "Nguồn": "Gợi ý Google", "Từ khoá gốc": seed, "Cụm chủ đề": f.get("Cụm dự kiến", ""), "Trạng thái": "Mới"} for k in kws]
            if recs:
                try:
                    t_bulk("tukhoa", {"records": recs})
                except StoreError:
                    pass
            added = len(STORE.list(_tname("tukhoa"))) - before
            total_new += added
            STORE.update(_tname("tukhoagoc"), s["record_id"], {"Mở rộng": "Đã mở rộng", "Số từ khoá tìm được": len(kws),
                                                               "Ghi chú": f"{time.strftime('%d/%m/%Y')}: {len(kws)} gợi ý, thêm mới {added}"})
        return f"Mở rộng {len(seeds)} từ khoá gốc → thêm {total_new} từ khoá mới vào bảng Từ khoá"
    return run_job("expand", job)


def kw_group():
    rows = STORE.list(_tname("tukhoa"))
    ups = KW.suggest_groups(rows, cur_site().get("kind", "Tour"), cur_site().get("brands", []))
    if ups:
        STORE.update_many(_tname("tukhoa"), ups)
    groups = {u.get("Nhóm URL") for u in ups.values() if u.get("Nhóm URL")}
    msg = f"Gợi ý gom nhóm: điền {len(ups)} từ khoá vào {len(groups)} nhóm URL (chỉ điền ô trống — kiểm lại bằng SERP)"
    log(msg)
    return {"ok": True, "message": msg}


def _google_export(url, kind):
    """Tải file Google (sheet → CSV, doc → HTML) từ link người dùng dán: dùng service account (file chia sẻ cho email SA),
    không được thì thử tải công khai (file «Bất kỳ ai có đường liên kết»)."""
    path, fmt, ctype = {"sheet": ("spreadsheets", "csv", "text/csv"), "doc": ("document", "html", "text/html")}[kind]
    m = re.search(rf"/{path}/d/([A-Za-z0-9_-]+)", str(url or ""))
    if not m:
        raise StoreError(f"Link không phải Google {'Sheet' if kind == 'sheet' else 'Docs'} (cần dạng docs.google.com/{path}/d/…)")
    g = re.search(r"[#&?]gid=(\d+)", url) if kind == "sheet" else None
    exp = f"https://docs.google.com/{path}/d/{m.group(1)}/export?format={fmt}" + (f"&gid={g.group(1)}" if g else "")
    key, email, headers = _sa_key(), "", {}
    if key:
        try:
            token, email = GAPI.access_token(key)
            headers["Authorization"] = "Bearer " + token
        except Exception:
            pass
    for h in ([headers, {}] if headers else [{}]):
        try:
            with urllib.request.urlopen(urllib.request.Request(exp, headers=h), timeout=60) as r:
                if ctype in r.headers.get("content-type", ""):
                    return r.read().decode("utf-8-sig")
        except urllib.error.HTTPError:
            continue
    who = f"chia sẻ quyền Xem cho {email}" if email else "bật «Bất kỳ ai có đường liên kết đều xem được»"
    raise StoreError(f"Không đọc được file — mở file → Chia sẻ → {who}, rồi thử lại")


def sheet_csv(body):
    """Tải 1 tab Google Sheet dạng CSV; trang tự phân tích CSV như file tải lên."""
    return {"text": _google_export((body or {}).get("url"), "sheet"), "name": "Google Sheet"}


class _Clean(HTMLParser):
    """HTML dán từ Google Docs/Word → HTML gọn: giữ tiêu đề, đoạn, danh sách, bảng, đậm, link; bỏ style, span, script.
    Docs để tiêu đề bài ở kiểu «Title» (<p class="title">) → đổi thành h1."""
    KEEP = {"h1", "h2", "h3", "h4", "p", "ul", "ol", "li", "table", "tr", "td", "th", "strong", "a", "blockquote"}  # bỏ <b>: Docs bọc cả bài trong <b id="docs-internal-guid…">

    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.out, self.skip, self.stack = [], 0, []

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag in ("script", "style", "head", "title"):
            self.skip += 1
            return
        if tag in ("br", "img", "hr", "meta", "link", "input"):  # thẻ rỗng: không có thẻ đóng
            if tag == "br" and not self.skip:
                self.out.append(" ")
            return
        if tag == "p" and "title" in (a.get("class") or "").split():
            tag = "h1"
        self.stack.append(tag)
        if self.skip or tag not in self.KEEP:
            return
        if tag == "a" and (a.get("href") or "").startswith(("http", "/")):
            self.out.append(f'<a href="{html.escape(a["href"], quote=True)}">')
        elif tag != "a":
            self.out.append(f"<{tag}>")

    def handle_endtag(self, tag):
        if tag in ("script", "style", "head", "title"):
            self.skip = max(0, self.skip - 1)
            return
        if tag == "p" and self.stack and self.stack[-1] == "h1":
            tag = "h1"
        if self.stack:
            self.stack.pop()
        if not self.skip and tag in self.KEEP and tag != "br":
            self.out.append(f"</{tag}>")

    def handle_data(self, d):
        if not self.skip:
            self.out.append(html.escape(d, quote=False))


def clean_html(raw: str) -> str:
    c = _Clean()
    c.feed(raw or "")
    return re.sub(r"<(p|li|td|th|b|strong)>\s*</\1>", "", "".join(c.out))


def bai_versions(rid):
    """Lịch sử các bản nháp đã chấm & lưu của một bài, mới nhất trước."""
    try:
        rows = STORE.list(T_VER)
    except StoreError:
        return []
    rows = [r for r in rows if r["fields"].get("Mã bài") == rid]
    # ô «Nội dung» hiện bằng innerHTML → làm gọn lại lần nữa (ai đó sửa tay trên Lark cũng không chèn được script)
    rows = [{**r, "fields": {**r["fields"], "Nội dung": clean_html(r["fields"].get("Nội dung") or "")}} for r in rows]
    return sorted(rows, key=lambda r: -(r["fields"].get("Lúc") or 0))


def _html_text(h: str) -> str:
    """HTML bài → chữ có đánh dấu tiêu đề (# / ## / ###), gạch đầu dòng và bảng (|) để AI đọc."""
    h = re.sub(r"(?is)<(script|style|nav|header|footer|aside|form|noscript)\b.*?</\1>", " ", h or "")
    # mỗi dòng bảng thành 1 dòng «ô | ô | ô» (giữ nhãn cột đầu đi cùng số liệu)
    h = re.sub(r"(?is)<tr\b[^>]*>(.*?)</tr>", lambda m: "<p>" + " | ".join(
        re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", c)).strip() for c in re.findall(r"(?is)<t[dh]\b[^>]*>(.*?)</t[dh]>", m.group(1))) + "</p>", h)
    for n in (1, 2, 3):
        h = re.sub(rf"(?is)<h{n}\b[^>]*>(.*?)</h{n}>",
                   lambda m, n=n: "\n\n" + "#" * n + " " + re.sub(r"<[^>]+>", "", m.group(1)).strip() + "\n", h)
    h = re.sub(r"(?is)</t[dh]>", " | ", h)
    h = re.sub(r"(?is)<li\b[^>]*>", "\n- ", h)
    h = re.sub(r"(?is)<(br|/p|/li|/tr|/div|/blockquote)\b[^>]*>", "\n", h)
    t = html.unescape(re.sub(r"<[^>]+>", "", h))
    t = re.sub(r"[ \t\xa0]+", " ", t)
    return re.sub(r"\n\s*\n+", "\n\n", t).strip()


def _ai_html(rid, f):
    """HTML đúng bản đã chấm GEO gần nhất: phiên bản đã lưu khớp lần chấm → Google Docs → trang đã đăng (từ H1)."""
    geo = str(f.get("Chấm GEO") or "")
    if not geo:
        raise StoreError("Chấm GEO bài trước (mục ④) — AI và sổ dữ kiện đọc đúng bản máy đã chấm")
    for v in bai_versions(rid):  # mới nhất trước
        vg = str(v["fields"].get("Chấm GEO") or "")
        if vg and vg[:3000] in geo and v["fields"].get("Nội dung"):
            return "phiên bản " + str(v["fields"].get("Phiên bản") or ""), v["fields"]["Nội dung"]
    head = geo[:60]
    if "Bản nháp Google Docs" in head and f.get("Link bản nháp"):
        return "Google Docs", _google_export(f["Link bản nháp"], "doc")
    if "Bài dán vào" not in head and "Bản nháp" not in head and str(f.get("Link bài") or "").startswith("http"):
        st, body, hd, _ = GEO.fetch(f["Link bài"])
        if st != 200:
            raise StoreError(f"Trang bài trả mã {st} — không đọc được")
        h = GEO.decode(body, hd)
        i = h.lower().find("<h1")
        return "trang đã đăng", h[i:] if i >= 0 else h
    raise StoreError("Không tìm thấy nội dung của lần chấm GEO gần nhất — chấm lại bài với ô «Lưu thành phiên bản» đang bật")


def ai_source(rid, f):
    src, h = _ai_html(rid, f)
    return src, _html_text(h)


AI_GATE_RULES = """Luật chấm:
- Chỉ dựa vào nội dung bài bên dưới. Tiêu chí cần dữ liệu bài không có (GSC, top 10 Google, AI Overview, file nghiên cứu, bảng giá nội bộ, ảnh) → "ok": null và ghi rõ người cần kiểm gì.
- "ok": true chỉ khi trích được bằng chứng cụ thể trong bài ("ev" = trích nguyên văn, tối đa 200 ký tự). Không đủ chắc → null.
- Không chấm kinh nghiệm thật / thông tin mới (Information Gain) bằng cách đếm chữ «chúng tôi», «mình», tên thương hiệu. Kinh nghiệm thật phải có chi tiết kiểm được: thời điểm, nơi, việc đã làm, con số có nguồn.
- Thấy trải nghiệm, lời trích, lời khách có tên, đánh giá hoặc con số nghe như bịa / không có nguồn → "ok": false, chép câu đó vào "ev".
- Thấy cam kết «số 1 / rẻ nhất / cam kết 100% / chính chủ» không có bằng chứng → ghi vào "why" của tiêu chí liên quan.
- Bạn không duyệt đăng bài. Chỉ chấm các tiêu chí trong danh sách, mỗi tiêu chí một mục, giữ nguyên "id".
- "why": 1 câu tiếng Việt. "fix": 1 câu gợi ý sửa cụ thể (để trống nếu đạt).
Trả về JSON đúng dạng: {"items":[{"id":"Cổng 2-5","ok":true,"why":"…","ev":"…","fix":""}]}"""


def ai_gate(rid, gate):
    """Lớp AI (Gemini) chấm các tiêu chí AI / KẾT HỢP của cổng 1–3 trên đúng bản đã chấm GEO.
    Kết quả chỉ là «AI đánh giá đạt» (tiêu chí AI) hoặc bằng chứng chờ người duyệt (KẾT HỢP); cổng 4 không giao cho AI."""
    if gate not in ("Cổng 1", "Cổng 2", "Cổng 3"):
        raise StoreError("AI chỉ chấm cổng 1–3 — cổng 4 do người duyệt")
    f = find_bai(rid)["fields"]
    crits = [c for c in GATES.get(gate, []) if c["method"] in ("AI", "KẾT HỢP")]
    src, text = ai_source(rid, f)
    kind = f.get("Loại bài") or KINDS_BAI[0]
    prompt = (f"Bạn là biên tập viên kiểm chất lượng (QC) nội dung SEO cho website {site_brand()} ({site_url()}). "
              f"Chấm bài dưới đây theo từng tiêu chí của {gate}.\n"
              f"Từ khoá chính: {f.get('Từ khoá', '')} · Ý định tìm kiếm: {f.get('Ý định') or KW.guess_intent(f.get('Từ khoá', ''))} · Loại bài: {kind}"
              + (" (bài đã viết sẵn, không có file dàn ý — tiêu chí nói về dàn ý thì chấm trên chính bài này)" if kind == EXT else "") + "\n\n"
              + site_cfg_prompt() + "\n\n" + AI_GATE_RULES + "\n\nTiêu chí:\n"
              + "\n".join(f"- {c['id']}{' (bắt buộc)' if c['required'] else ''}: {c['text'].replace('**', '')}" for c in crits)
              + "\n\nBÀI:\n" + text[:60000])
    raw = _gemini(prompt, json_mode=True)
    if not raw:
        raise StoreError("Chưa có khoá Gemini (GEMINI_API_KEY trong .env / biến môi trường Render) hoặc Gemini đang lỗi — thử lại sau")
    try:
        data = json.loads(re.sub(r"^```(?:json)?\s*|\s*```$", "", raw.strip()))
    except json.JSONDecodeError:
        raise StoreError("AI trả về không đúng dạng JSON — bấm chấm lại")
    ids = {c["id"] for c in crits}
    items = {}
    for it in (data.get("items") if isinstance(data, dict) else data) or []:
        if not isinstance(it, dict) or it.get("id") not in ids:
            continue
        ok = it.get("ok") if it.get("ok") in (True, False) else None
        items[it["id"]] = {"ok": ok, "why": str(it.get("why") or "")[:400], "ev": str(it.get("ev") or "")[:400],
                           "fix": str(it.get("fix") or "")[:300]}
    try:
        detail = json.loads(f.get("Chi tiết cổng") or "{}") or {}
    except json.JSONDecodeError:
        detail = {}
    detail.setdefault(gate, {})["ai"] = {"items": items, "ver": geo_version(f), "at": now_ms(), "src": src}
    ch = {"Chi tiết cổng": json.dumps(detail, ensure_ascii=False)}
    ch.update(regate({**f, **ch}))
    STORE.update(T_BAI, rid, {**ch, "Cập nhật lúc": now_ms()})
    n_ok = sum(v["ok"] is True for v in items.values())
    n_bad = sum(v["ok"] is False for v in items.values())
    msg = f"AI chấm {len(items)}/{len(crits)} tiêu chí {gate} ({src}): {n_ok} đạt · {n_bad} chưa đạt · {len(items) - n_ok - n_bad} cần người kiểm"
    log(msg, f.get("Slug", ""), f.get("Trạm", ""))
    return {"ok": True, "message": msg}


# ------------------------------------------------------------------ sổ dữ kiện (cổng 3)

FACT_RESULTS = ["Chưa kiểm", "Đúng", "Sai", "Lỗi thời", "Không tìm được nguồn"]
FACT_TRUST = ["cao", "vừa", "thấp"]
FACT_KINDS = ["Giá", "Giờ / lịch", "Khoảng cách / thời gian", "Số liệu"]
FACT_EDIT = ("Kết quả", "Nguồn", "Link nguồn", "Ngày lấy", "Ngày hiệu lực", "Độ tin cậy", "Bản đúng", "Ghi chú")


def _fact_kind(s):
    if re.search(r"\d\s*(?:đ\b|₫|vnđ|vnd|đồng|nghìn|ngàn|triệu|tỷ|k\b)|\b\d{2,3}\.000\b(?![.,]\d|\s*(?:m\b|km|mét|người|khách|lượt))", s, re.I):
        return "Giá"
    if re.search(r"\b\d{1,2}[:h]\d{2}\b|giờ mở|giờ đóng|chuyến|lịch|thứ \d|ngày \d{1,2}/\d{1,2}", s, re.I):
        return "Giờ / lịch"
    if re.search(r"\d\s*(?:km|m\b|mét|phút|tiếng|giờ)", s, re.I):
        return "Khoảng cách / thời gian"
    return "Số liệu"


def _norm_fact(s):
    return re.sub(r"\s+", " ", GEO.nfc(s)).strip().lower()


def fact_extract(text):
    """Câu/dòng bảng có số liệu kiểm được (giá, giờ, khoảng cách, năm…) — bỏ phần «Nguồn tham khảo» cuối bài."""
    m = re.search(r"\n#{2,3} [^\n]*(nguồn tham khảo|tài liệu tham khảo|nguồn)\b[^\n]*\n", text, re.I)
    body = text[:m.start()] if m else text
    out, seen = [], set()
    for line in body.split("\n"):
        line = line.strip()
        if not line or line.startswith("#"):
            continue
        parts = [line] if "|" in line else GEO.sentences(line)
        for s in parts:
            s = s.strip(" |-")
            if len(s) < 12 or not GEO.NUM_FACT.search(s):
                continue
            # chỉ có mốc ngày ghi nguồn «(12/2026)», «từ 30/11/2026» → không phải dữ kiện cần đối chiếu
            if not GEO.NUM_FACT.search(re.sub(r"\(?\b(?:tháng\s*)?(?:\d{1,2}/)?\d{1,2}/20\d{2}\)?|\b20\d{2}\b", " ", s)):
                continue
            k = _norm_fact(s)
            if k in seen:
                continue
            seen.add(k)
            out.append({"Câu trong bài": s[:600], "Loại": _fact_kind(s)})
    return out[:80]


def _script_strings(h):
    """Chữ nằm trong script (trang Next.js: payload self.__next_f, JSON-LD Hỏi đáp) — trang dựng bằng JS thì số liệu ở đây."""
    blobs = re.findall(r"(?is)<script\b[^>]*>(.*?)</script>", h or "")
    out, seen = [], set()
    for b in blobs:
        for s in re.findall(r'self\.__next_f\.push\(\[\d+,"((?:[^"\\]|\\.)*)"\]\)', b) or [b]:
            try:
                s = json.loads('"' + s + '"') if b.lstrip().startswith("self.__next_f") else s
            except json.JSONDecodeError:
                continue
            for q in re.findall(r'"((?:[^"\\]|\\.){20,3000})"', s):
                try:
                    q = json.loads('"' + q + '"')
                except json.JSONDecodeError:
                    continue
                q = re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", q))).strip()
                if q not in seen and GEO.NUM_FACT.search(q) and re.search(r"[à-ỹ]", q) and not re.search(r"[{}]|/_next/|\.js\b", q):
                    seen.add(q)
                    out.append(q)
    return "\n".join(out)


def _fact_sources(html_doc, f):
    """Nguồn để đối chiếu: link ngoài trong mục nguồn của bài (hoặc cả bài) + file 02-raw / 03-research của slug."""
    srcs = []
    m = re.search(r"(?is)<h[23][^>]*>[^<]*(?:nguồn tham khảo|tài liệu tham khảo|nguồn)[^<]*</h[23]>(.*)$", html_doc or "")
    zone = m.group(1) if m else (html_doc or "")
    # link trang của chính web (trang khách sạn / tour / chính sách) cũng là nguồn chính thức của đơn vị vận hành
    links = []
    for u in re.findall(r"""href=["'](https?://[^"'#]+)""", zone):
        host = urllib.parse.urlparse(u).netloc.replace("www.", "")
        if host and not re.search(r"facebook|zalo|google\.|youtube|instagram|tiktok|wa\.me", host) and u not in links:
            links.append(u)
    c = site_cfg()  # nguồn dữ liệu + link chính sách khai ở cấu hình web: luôn đưa vào đối chiếu
    for ln in (c["sources"] + "\n" + c["policies"]).split("\n"):
        m = re.search(r"https?://\S+", ln)
        if m and m.group(0) not in links:
            links.append(m.group(0))
    for u in links[:8]:
        try:
            st, body, hd, _ = GEO.fetch(u)
            if st != 200:
                srcs.append({"name": u, "url": u, "excerpt": f"(trang trả mã {st}, không đọc được)"})
                continue
            h = GEO.decode(body, hd)
            t = _html_text(h) + "\n" + _script_strings(h)
            keep = list(dict.fromkeys(ln.strip() for ln in t.split("\n") if GEO.NUM_FACT.search(ln)))
            srcs.append({"name": urllib.parse.urlparse(u).netloc + urllib.parse.urlparse(u).path, "url": u, "excerpt": "\n".join(keep)[:8000]})
        except Exception as e:
            srcs.append({"name": u, "url": u, "excerpt": f"(lỗi tải: {e})"})
    slug = f.get("Slug") or ""
    for folder in ("02-raw", "03-research"):
        d = ROOT / folder / slug
        if slug and d.is_dir():
            for p in sorted(d.glob("*.md"))[:6]:
                srcs.append({"name": f"{folder}/{slug}/{p.name}", "url": "", "excerpt": p.read_text(encoding="utf-8")[:5000]})
    return srcs


FACT_RULES = """Luật đối chiếu (cổng 3 · kiểm chứng dữ kiện):
- Chỉ so với NGUỒN được đưa bên dưới. Không dùng trí nhớ của bạn. Nguồn không nhắc tới dữ kiện → "Không tìm được nguồn".
- "Đúng": nguồn ghi đúng con số. "Sai": nguồn ghi số khác (ghi bản đúng vào "ban_dung"). "Lỗi thời": nguồn mới hơn ghi số khác hoặc nguồn ghi đã đổi (ghi bản mới).
- "tin_cay": cao = trang chính thức của đơn vị vận hành / cơ quan nhà nước / bảng giá nội bộ; vừa = báo lớn, OTA lớn; thấp = blog, mạng xã hội.
- "nguon": tên nguồn đã dùng (đúng tên trong danh sách), "link": URL của nguồn đó (trống nếu là file nội bộ), "hieu_luc": ngày/kỳ áp dụng nguồn ghi (VD "từ 30/11/2026", "12/2026"), trống nếu nguồn không ghi.
- "why": 1 câu tiếng Việt.
Trả về JSON: {"items":[{"i":0,"ket_qua":"Đúng","nguon":"…","link":"…","hieu_luc":"…","tin_cay":"cao","ban_dung":"","why":"…"}]}"""


def _fact_rows(rid):
    try:
        return [r for r in STORE.list(T_FACT) if r["fields"].get("Mã bài") == rid]
    except StoreError:
        return []


def fact_summary(rows, ver):
    """Tóm tắt sổ của bài (chỉ dòng còn trong bài) → lưu vào «Chi tiết cổng» để cổng 3 đọc mà không phải tải bảng."""
    live = [r["fields"] for r in rows if r["fields"].get("Còn trong bài") != "Không"]
    res = lambda x: x.get("Kết quả") or "Chưa kiểm"
    checked = [x for x in live if res(x) != "Chưa kiểm"]
    price_bad = [x for x in live if x.get("Loại") == "Giá" and not (res(x) == "Đúng" and x.get("Nguồn") and x.get("Ngày lấy") and x.get("Độ tin cậy") == "cao")]
    checked = [x for x in checked if res(x) != "Không tìm được nguồn"]  # tỉ lệ nguồn thấp tính trên dòng đã có nguồn
    low = [x for x in checked if x.get("Độ tin cậy") == "thấp"]
    pick = lambda xs: [x.get("Câu trong bài", "")[:120] for x in xs[:3]]
    return {"ver": ver, "at": now_ms(), "n": len(live),
            "unchecked": pick([x for x in live if res(x) == "Chưa kiểm"]), "n_unchecked": sum(res(x) == "Chưa kiểm" for x in live),
            "nosrc": pick([x for x in live if res(x) == "Không tìm được nguồn"]), "n_nosrc": sum(res(x) == "Không tìm được nguồn" for x in live),
            "wrong": pick([x for x in live if res(x) in ("Sai", "Lỗi thời")]), "n_wrong": sum(res(x) in ("Sai", "Lỗi thời") for x in live),
            "price_bad": pick(price_bad), "n_price": sum(x.get("Loại") == "Giá" for x in live), "n_price_bad": len(price_bad),
            "low_pct": round(100 * len(low) / len(checked)) if checked else 0}


def ledger_machine(f) -> dict:
    """Kết quả máy cho cổng 3 từ sổ dữ kiện (chỉ khi sổ làm trên đúng bản đang chấm GEO)."""
    try:
        s = ((json.loads(f.get("Chi tiết cổng") or "{}") or {}).get("Cổng 3") or {}).get("ledger") or {}
    except json.JSONDecodeError:
        return {}
    if not s or s.get("ver") != geo_version(f):
        return {}
    ex = lambda xs: ("\n   " + "\n   ".join("«" + x + "»" for x in xs)) if xs else ""
    n = s["n"]
    return {
        "fcover": (s["n_unchecked"] == 0 and s["n_nosrc"] == 0,
                   f"Sổ dữ kiện: {n} dữ kiện · {s['n_unchecked']} chưa kiểm · {s['n_nosrc']} không tìm được nguồn" + ex(s["unchecked"] + s["nosrc"])),
        "fwrong": (s["n_wrong"] == 0, f"Sổ dữ kiện: {s['n_wrong']} dữ kiện SAI / LỖI THỜI chưa sửa" + ex(s["wrong"])),
        "fprice": (s["n_price_bad"] == 0, f"Sổ dữ kiện: {s['n_price']} giá · {s['n_price_bad']} giá chưa Đúng + nguồn tin cậy cao + ngày lấy" + ex(s["price_bad"])),
        "flow": (s["low_pct"] <= 10, f"Sổ dữ kiện: {s['low_pct']}% dữ kiện chỉ có nguồn tin cậy thấp (cần ≤ 10%)"),
    }


def _save_summary(rid, f, rows):
    try:
        detail = json.loads(f.get("Chi tiết cổng") or "{}") or {}
    except json.JSONDecodeError:
        detail = {}
    detail.setdefault("Cổng 3", {})["ledger"] = fact_summary(rows, geo_version(f))
    ch = {"Chi tiết cổng": json.dumps(detail, ensure_ascii=False)}
    ch.update(regate({**f, **ch}))
    STORE.update(T_BAI, rid, {**ch, "Cập nhật lúc": now_ms()})
    return detail["Cổng 3"]["ledger"]


def fact_run(rid, html_doc=None, src=None, use_ai=True):
    """Tách dữ kiện từ đúng bản đã chấm GEO, giữ dòng người đã xác nhận, AI đối chiếu các dòng còn lại với nguồn của bài.
    use_ai=False (tự chạy sau mỗi lần chấm lại): chỉ khớp câu với sổ cũ, câu mới để «Chưa kiểm»."""
    f = find_bai(rid)["fields"]
    if hasattr(STORE, "ensure_table"):
        STORE.ensure_table(T_FACT, SCHEMA[T_FACT])
    if html_doc is None:
        src, html_doc = _ai_html(rid, f)
    facts = fact_extract(_html_text(html_doc) if "<" in html_doc else html_doc)
    ver, today = geo_version(f), time.strftime("%d/%m/%Y")
    old = {_norm_fact(r["fields"].get("Câu trong bài", "")): r for r in _fact_rows(rid)}
    keep_ids, todo = set(), []
    for x in facts:
        r = old.get(_norm_fact(x["Câu trong bài"]))
        if r:
            keep_ids.add(r["record_id"])
            STORE.update(T_FACT, r["record_id"], {"Còn trong bài": "Có", "Phiên bản": ver})
            if r["fields"].get("Người xác nhận") or (r["fields"].get("Kết quả") or "Chưa kiểm") not in ("Chưa kiểm", "Không tìm được nguồn"):
                continue
            todo.append((x, r["record_id"]))
        else:
            todo.append((x, None))
    for k, r in old.items():  # câu không còn trong bài: giữ lịch sử, đánh dấu
        if r["record_id"] not in keep_ids and r["fields"].get("Còn trong bài") != "Không":
            STORE.update(T_FACT, r["record_id"], {"Còn trong bài": "Không"})
    ai_note = ""
    results = {}
    if todo and use_ai:
        srcs = _fact_sources(html_doc, f)
        if not srcs:
            ai_note = " · bài chưa có link nguồn ngoài / file 02-raw, 03-research — dữ kiện để «Chưa kiểm», người điền nguồn"
        else:
            prompt = (FACT_RULES + "\n\n" + site_cfg_prompt() + "\n\nDỮ KIỆN CẦN ĐỐI CHIẾU:\n"
                      + "\n".join(f"{i}. {x['Câu trong bài']}" for i, (x, _) in enumerate(todo))
                      + "\n\nNGUỒN:\n" + "\n\n".join(f"[{s['name']}] {s['url']}\n{s['excerpt']}" for s in srcs))
            raw = _gemini(prompt, json_mode=True)
            if not raw:
                ai_note = " · chưa có khoá Gemini hoặc Gemini lỗi (thử lại sau) — dòng mới để «Chưa kiểm», dòng cũ giữ nguyên"
            else:
                try:
                    data = json.loads(re.sub(r"^```(?:json)?\s*|\s*```$", "", raw.strip()))
                    for it in (data.get("items") if isinstance(data, dict) else data) or []:
                        if isinstance(it, dict) and isinstance(it.get("i"), int):
                            results[it["i"]] = it
                except json.JSONDecodeError:
                    ai_note = " · AI trả về sai dạng — dữ kiện để «Chưa kiểm»"
    for i, (x, rec_id) in enumerate(todo):
        it = results.get(i) or {}
        if rec_id and not it:  # AI lỗi / bỏ sót: giữ nguyên kết quả cũ của dòng
            continue
        kq = it.get("ket_qua") if it.get("ket_qua") in FACT_RESULTS else "Chưa kiểm"
        row = {"Mã bài": rid, "Slug": f.get("Slug", ""), "Câu trong bài": x["Câu trong bài"], "Loại": x["Loại"],
               "Kết quả": kq, "Còn trong bài": "Có", "Phiên bản": ver, "Cập nhật lúc": now_ms()}
        if it:
            row.update({"Nguồn": re.sub(r"^\[([^\]]+)\]\s*(?:https?://\S+)?", r"\1", str(it.get("nguon") or "")).strip()[:300],
                        "Link nguồn": str(it.get("link") or "")[:500],
                        "Ngày hiệu lực": str(it.get("hieu_luc") or "")[:60], "Bản đúng": str(it.get("ban_dung") or "")[:300],
                        "Ghi chú": "AI: " + str(it.get("why") or "")[:300], "Ngày lấy": today if kq in ("Đúng", "Sai", "Lỗi thời") else ""})
            if it.get("tin_cay") in FACT_TRUST and kq in ("Đúng", "Sai", "Lỗi thời"):
                row["Độ tin cậy"] = it["tin_cay"]
        row = {k: v for k, v in row.items() if v not in ("", None)}
        if rec_id:
            STORE.update(T_FACT, rec_id, row)
        else:
            STORE.create(T_FACT, row)
    s = _save_summary(rid, find_bai(rid)["fields"], _fact_rows(rid))
    msg = (f"Sổ dữ kiện ({src}): {s['n']} dữ kiện · {s['n_wrong']} sai/lỗi thời · {s['n_nosrc']} không tìm được nguồn · "
           f"{s['n_unchecked']} chưa kiểm · AI đối chiếu {len(results)}/{len(todo)} dòng mới" + ai_note)
    log(msg, f.get("Slug", ""), f.get("Trạm", ""))
    return {"ok": True, "message": msg}


def fact_list(rid):
    """Dòng sổ của bài: sai / lỗi thời lên đầu, rồi không nguồn, chưa kiểm, đúng; dòng đã bỏ khỏi bài xuống cuối."""
    pri = {"Sai": 0, "Lỗi thời": 0, "Không tìm được nguồn": 1, "Chưa kiểm": 2, "Đúng": 3}
    return sorted(_fact_rows(rid), key=lambda r: (r["fields"].get("Còn trong bài") == "Không",
                                                  pri.get(r["fields"].get("Kết quả") or "Chưa kiểm", 2)))


def fact_update(fid, body):
    """Người sửa một dòng sổ: đổi kết quả / nguồn / ngày… — ghi «Người xác nhận», tính lại cổng 3 của bài."""
    rec = next((r for r in STORE.list(T_FACT) if r["record_id"] == fid), None)
    if not rec:
        raise StoreError("Không tìm thấy dòng dữ kiện")
    ch = {k: str(body[k]).strip() for k in FACT_EDIT if k in body}
    if ch.get("Kết quả") and ch["Kết quả"] not in FACT_RESULTS:
        raise StoreError("Kết quả không hợp lệ")
    if ch.get("Độ tin cậy") and ch["Độ tin cậy"] not in FACT_TRUST:
        raise StoreError("Độ tin cậy chỉ: cao / vừa / thấp")
    new = {**rec["fields"], **ch}
    if new.get("Kết quả") in ("Đúng", "Sai", "Lỗi thời") and not (new.get("Nguồn") and new.get("Ngày lấy")):
        raise StoreError("Kết quả Đúng / Sai / Lỗi thời phải ghi Nguồn và Ngày lấy (dd/mm/yyyy)")
    if new.get("Kết quả") in ("Sai", "Lỗi thời") and not new.get("Bản đúng"):
        raise StoreError("Sai / Lỗi thời phải ghi Bản đúng (con số theo nguồn)")
    ch = {k: v for k, v in ch.items() if v or k not in ("Kết quả", "Độ tin cậy")}  # ô chọn để trống thì không ghi
    ch.update({"Người xác nhận": "người", "Cập nhật lúc": now_ms()})
    STORE.update(T_FACT, fid, ch)
    rid = rec["fields"].get("Mã bài")
    s = _save_summary(rid, find_bai(rid)["fields"], _fact_rows(rid))
    return {"ok": True, "message": f"Đã lưu dữ kiện · sổ còn {s['n_wrong']} sai/lỗi thời · {s['n_nosrc']} không nguồn · {s['n_unchecked']} chưa kiểm"}


# ------------------------------------------------------------------ bài đổi → huỷ duyệt tiêu chí bị ảnh hưởng

POLICY_RE = re.compile(r"\b(huỷ|hủy|hoàn tiền|hoàn \d|hoàn lại|miễn phí|đón|tiễn|đưa đón|bao gồm|không gồm|không bao gồm|cam kết|đảm bảo|bảo đảm|"
                       r"đổi lịch|phụ thu|chính sách|điều kiện|bảo hiểm|đặt cọc|thanh toán|xác nhận)\b", re.I)
# loại thay đổi → tiêu chí người đã duyệt phải duyệt lại
REOPEN = {
    "dữ kiện": ["Cổng 3-1", "Cổng 3-2", "Cổng 3-3", "Cổng 3-4", "Cổng 3-5", "Cổng 3-6", "Cổng 2-7", "Cổng 2-8", "Cổng 2-10", "Cổng 4-2"],
    "giá / chính sách / cam kết": ["Cổng 4-2", "Cổng 4-4", "Cổng 3-4"],
    "mở đầu": ["Cổng 1-11", "Cổng 2-1", "Cổng 4-1"],
    "link / CTA": ["Cổng 1-15", "Cổng 1-18", "Cổng 2-18", "Cổng 2-19", "Cổng 4-6"],
    "nội dung": ["Cổng 4-7"],  # duyệt đăng gắn với đúng bản đã đọc — đổi gì cũng phải bấm «Đồng ý đăng» lại
}


def _h8(s):
    import hashlib
    return hashlib.sha1(s.encode("utf-8")).hexdigest()[:8]


def content_snapshot(html_doc) -> dict:
    """Dấu nội dung để so bản mới với bản cũ: từng câu dữ kiện, từng câu chính sách/cam kết, mở đầu 150 từ, link, toàn văn."""
    text = _html_text(html_doc)
    facts = sorted({_h8(_norm_fact(x["Câu trong bài"])) for x in fact_extract(text)})
    pol = sorted({_h8(_norm_fact(s)) for ln in text.split("\n") for s in GEO.sentences(ln) if POLICY_RE.search(s)})
    i = text.find("# ")
    opening = " ".join(GEO.words(re.sub(r"^#[^\n]*\n", "", text[i:] if i >= 0 else text, count=1))[:150])
    links = sorted(set(re.findall(r"""href=["']([^"'#]+)""", html_doc or "")))
    return {"f": facts, "p": pol, "o": _h8(_norm_fact(opening)), "l": _h8("|".join(links)), "t": _h8(_norm_fact(text))}


def on_content_change(f, html_doc, label) -> dict:
    """So dấu nội dung bản mới với bản đã lưu; đổi dữ kiện / giá-chính sách / mở đầu / link → huỷ «Người đã duyệt»
    của các tiêu chí liên quan (ghi lịch sử, đánh dấu «cần duyệt lại»). Trả về {«Chi tiết cổng»: …} (chưa regate)."""
    try:
        detail = json.loads(f.get("Chi tiết cổng") or "{}") or {}
    except json.JSONDecodeError:
        detail = {}
    new, old = content_snapshot(html_doc), detail.get("_snap")
    detail["_snap"] = new
    if not old or old.get("t") == new["t"]:
        return {"Chi tiết cổng": json.dumps(detail, ensure_ascii=False)}, ""
    kinds = []
    df = (len(set(new["f"]) - set(old.get("f", []))), len(set(old.get("f", [])) - set(new["f"])))
    dp = (len(set(new["p"]) - set(old.get("p", []))), len(set(old.get("p", [])) - set(new["p"])))
    if any(df):
        kinds.append(("dữ kiện", f"dữ kiện +{df[0]}/−{df[1]} câu"))
    if any(dp):
        kinds.append(("giá / chính sách / cam kết", f"câu giá/chính sách/cam kết +{dp[0]}/−{dp[1]}"))
    if old.get("o") != new["o"]:
        kinds.append(("mở đầu", "đoạn mở đầu đổi"))
    if old.get("l") != new["l"]:
        kinds.append(("link / CTA", "link trong bài đổi"))
    kinds.append(("nội dung", "nội dung đổi"))
    reason = f"{label}: " + " · ".join(t for _, t in kinds)
    reopened = []
    for k, _ in kinds:
        for cid in REOPEN[k]:
            g = cid.rsplit("-", 1)[0]
            d = detail.get(g)
            if not isinstance(d, dict):
                continue
            items = d.get("items")
            if items is None and d.get("checked"):  # dữ liệu cũ dạng tick
                items = {c: {"st": ST_OK, "by": "người (dữ liệu cũ)"} for c in d["checked"]}
                d["items"] = items
            if items and (items.get(cid) or {}).get("st") == ST_OK:
                prev = items.pop(cid)
                d.setdefault("reopen", {})[cid] = reason
                d.setdefault("history", []).append({"at": now_ms(), "kind": "huỷ duyệt", "id": cid, "prev": prev, "why": reason})
                d["history"] = d["history"][-60:]
                reopened.append(cid)
    for g in GATE_FILES:  # «checked» (chỗ đọc cũ) khớp lại với items còn lại
        d = detail.get(g)
        if isinstance(d, dict) and "items" in d:
            d["checked"] = [c for c, v in d["items"].items() if v.get("st") == ST_OK]
    msg = ""
    if reopened:
        by_gate = {}
        for cid in reopened:
            g, n = cid.rsplit("-", 1)
            by_gate.setdefault(g, []).append("#" + n)
        msg = reason + " → cần duyệt lại " + "; ".join(f"{g} {', '.join(v)}" for g, v in by_gate.items())
    return {"Chi tiết cổng": json.dumps(detail, ensure_ascii=False)}, msg


def after_rescore(rid, html_doc, label):
    """Sau mỗi lần chấm GEO có nội dung bài: sổ dữ kiện tự khớp bản mới (không gọi AI), huỷ duyệt nếu bài đổi, tính lại cổng."""
    note = ""
    try:
        if _fact_rows(rid):
            fact_run(rid, html_doc=html_doc, src=label, use_ai=False)
    except StoreError as e:
        note = f" · sổ dữ kiện chưa cập nhật: {e}"
    f = find_bai(rid)["fields"]
    ch, msg = on_content_change(f, html_doc, label)
    ch.update(regate({**f, **ch}))
    STORE.update(T_BAI, rid, ch)
    if msg:
        log("Bài đổi — " + msg, f.get("Slug", ""), f.get("Trạm", ""))
    return (" · " + msg if msg else "") + note


def bai_gates(rid):
    """Chấm từng tiêu chí của cả 4 cổng cho bài (trạng thái, cách kiểm, bằng chứng, gợi ý sửa)."""
    f = find_bai(rid)["fields"]
    out = {}
    for g in GATE_FILES:
        st = gate_state(f, g)
        ev = gate_eval(g, f)
        ev.update(note=st["note"], saved_at=st["at"], stale=bool(st["ver"]) and st["ver"] != ev["ver"],
                  history=st["history"][-30:][::-1], reopen=len(st["reopen"]))
        out[g] = ev
    return out


def draft_check(body):
    """Chấm GEO bản nháp: link Google Docs (url) hoặc bài dán thẳng (html). Có record_id thì lưu điểm vào bài;
    save=true thì lưu thêm 1 phiên bản (nội dung + kết quả chấm) vào bảng «Phiên bản bài» để đối chiếu sau."""
    body = body or {}
    url, rid = str(body.get("url") or "").strip(), body.get("record_id")
    pasted = str(body.get("html") or "").strip()
    f = find_bai(rid)["fields"] if rid else {}
    kw = str(body.get("kw") or f.get("Từ khoá") or "").strip()
    if pasted:
        src, raw = "Dán bài", clean_html(pasted)
        url = ""
    else:
        url = url or f.get("Link bản nháp", "")
        if not url:
            raise StoreError("Dán bài vào ô hoặc điền link Google Docs trước khi chấm")
        src, raw = "Google Docs", _google_export(url, "doc")
    res = GEO.check_draft(raw, kw, f.get("Ý định") or KW.guess_intent(kw), brand=site_brand(), site=site_url(), forbid=site_forbid())
    if res.get("error"):
        raise StoreError(res["error"])
    text = GEO.render(res, kw)
    saved = ""
    if rid:
        ch = {"Điểm GEO": res["score"], "Chấm GEO": f"{time.strftime('%d/%m/%Y')} · {'Bài dán vào' if pasted else 'Bản nháp Google Docs'} · " + text,
              "Cập nhật lúc": now_ms()}
        if url:
            ch["Link bản nháp"] = url
        ch.update(regate({**f, **ch}))
        STORE.update(T_BAI, rid, ch)
        log(f"Chấm bản nháp GEO {res['score']}/100 · G3 {res['g3']}", f.get("Slug", ""), f.get("Trạm", ""))
        changed = after_rescore(rid, raw, src)
        if body.get("save"):
            if hasattr(STORE, "ensure_table"):
                STORE.ensure_table(T_VER, SCHEMA[T_VER])
            content = clean_html(raw)
            words = re.search(r"· (\d+) từ", text)
            STORE.create(T_VER, {k: v for k, v in {
                "Phiên bản": f"{f.get('Slug') or rid} · {time.strftime('%d/%m %H:%M')}", "Mã bài": rid, "Slug": f.get("Slug", ""),
                "Từ khoá": kw, "Lúc": now_ms(), "Nguồn": src, "Link": url, "Điểm GEO": res["score"],
                "Cửa chặn": "Qua" if res["gate_ok"] else "Chưa qua", "Số từ": int(words.group(1)) if words else None,
                "Ghi chú": str(body.get("note") or "").strip(), "Chấm GEO": text[:20000],
                "Nội dung": content[:90000]}.items() if v not in ("", None)})
            saved = " · đã lưu phiên bản" + (" (nội dung dài, cắt ở 90.000 ký tự)" if len(content) > 90000 else "")
    return {"ok": True, "score": res["score"], "gate_ok": res["gate_ok"], "text": text,
            "message": f"Điểm GEO {res['score']}/100 · " + ("qua cửa chặn" if res["gate_ok"] else "CHƯA qua cửa chặn") + saved
                       + (changed if rid else "")}


def kw_create_posts():
    rows = [r for r in STORE.list(_tname("tukhoa")) if r["fields"].get("Trạng thái") != "Bỏ"]
    groups: dict[str, list] = {}
    for r in rows:
        g = r["fields"].get("Nhóm URL")
        if g:
            groups.setdefault(g, []).append(r)
    have_slugs = {r["fields"].get("Slug") for r in STORE.list(T_BAI)}
    created, marked = 0, {}
    for g, rs in groups.items():
        if any(r["fields"].get("Trang đích") for r in rs):
            continue
        slug = KW.slugify(g)
        if slug not in have_slugs:
            kws = ", ".join(r["fields"].get("Từ khoá", "") for r in rs[:15])
            api_create({"Từ khoá": g, "Slug": slug, "Ghi chú": f"Tạo từ nhóm URL (B3). Từ khoá trong nhóm: {kws}"})
            have_slugs.add(slug)
            created += 1
        for r in rs:
            if r["fields"].get("Trạng thái") in (None, "", "Mới"):
                marked[r["record_id"]] = {"Trạng thái": "Cần viết"}
    if marked:
        STORE.update_many(_tname("tukhoa"), marked)
    return {"ok": True, "message": f"Tạo {created} bài mới trong tab Content cho các nhóm chưa có trang; đánh dấu {len(marked)} từ khoá «Cần viết»."}


def bai_intent(rid):
    """Suy ý định cho bài từ các từ khoá trong nhóm URL (B3), hoặc từ chính từ khoá bài."""
    rec = find_bai(rid)
    kw = rec["fields"].get("Từ khoá", "")
    group = [r["fields"] for r in STORE.list(_tname("tukhoa"))
             if (r["fields"].get("Nhóm URL") or "").lower() == kw.lower() and r["fields"].get("Trạng thái") != "Bỏ"]
    if group:
        cnt = {}
        for f in group:
            it = f.get("Ý định") or KW.guess_intent(f.get("Từ khoá", ""))
            cnt[it] = cnt.get(it, 0) + (f.get("Lượng tìm") or f.get("Hiển thị") or 1)
        intent = max(cnt, key=cnt.get)
        why = f"theo {len(group)} từ khoá trong nhóm URL (" + ", ".join(f"{k}: {v}" for k, v in cnt.items()) + ")"
    else:
        intent = KW.guess_intent(kw)
        why = "đoán từ từ khoá chính"
    fmt = INTENT_FORMATS[intent][0]
    STORE.update(T_BAI, rid, {"Ý định": intent, "Định dạng": rec["fields"].get("Định dạng") or fmt, "Cập nhật lúc": now_ms()})
    return {"ok": True, "message": f"Ý định: {intent} ({why}) · định dạng gợi ý: {', '.join(INTENT_FORMATS[intent])}"}


def bai_questions(rid):
    rec = find_bai(rid)
    qs = KW.suggest_questions(rec["fields"].get("Từ khoá", ""))
    if not qs:
        return {"ok": True, "message": "Google không gợi ý câu hỏi nào cho từ khoá này."}
    STORE.update(T_BAI, rid, {"Câu hỏi khách hay hỏi": "\n".join(qs), "Cập nhật lúc": now_ms()})
    return {"ok": True, "message": f"Lấy được {len(qs)} câu hỏi — dùng làm H2/FAQ"}


def bai_check(rid):
    rec = find_bai(rid)
    f = rec["fields"]
    url = (f.get("Link bài") or "").strip()
    if not url.startswith("http"):
        raise StoreError("Cần điền «Link bài» (URL bài đã đăng) trước khi chấm")
    score, detail = KW.content_check(url, f.get("Từ khoá", ""), f.get("Ý định") or KW.guess_intent(f.get("Từ khoá", "")))
    if detail.startswith("Trang trả mã"):  # bài chưa đăng / link sai: không ghi điểm 0 làm như bài dở
        raise StoreError(f"{detail}. Bài chưa đăng thì chấm bản nháp: dán link Google Docs vào «Link bản nháp» rồi bấm chấm GEO bản nháp.")
    STORE.update(T_BAI, rid, {"Kiểm nội dung": f"{time.strftime('%d/%m/%Y')} · {detail}", "Điểm nội dung": score, "Cập nhật lúc": now_ms()})
    log(f"Chấm nội dung {score}/100", f.get("Slug", ""), f.get("Trạm", ""))
    return {"ok": True, "message": f"Điểm nội dung {score}/100"}



# ------------------------------------------------------------------ GEO · AI Search (Checklist GEO của GTV)
import geocheck as GEO  # noqa: E402


def sync_geo():
    """Đưa bảng Checklist GEO về đúng 32 việc của GTV (thêm việc thiếu, cập nhật nội dung), giữ trạng thái đã ghi."""
    tname = _tname("geo")
    have = {int(r["fields"].get("Số") or 0): r for r in STORE.list(tname)}
    new, ups = [], {}
    for it in TB.SEEDS["geo"]:
        r = have.get(it["Số"])
        want = {k: v for k, v in it.items() if k != "Trạng thái"}
        if not r:
            new.append(it)
        elif any(r["fields"].get(k) != v for k, v in want.items()):
            ups[r["record_id"]] = want
    if new:
        STORE.create_many(tname, new)
    if ups:
        STORE.update_many(tname, ups)
    return len(new), len(ups)


def _geo_fields(res):
    return {"Điểm GEO": res["score"], "Chấm GEO": f"{time.strftime('%d/%m/%Y')} · " + GEO.render(res)}


def bai_geo(rid):
    rec = find_bai(rid)
    f = rec["fields"]
    url = (f.get("Link bài") or "").strip()
    if not url.startswith("http"):
        raise StoreError("Cần điền «Link bài» (URL bài đã đăng) trước khi chấm GEO")
    res = GEO.check(url, f.get("Từ khoá", ""), f.get("Ý định") or KW.guess_intent(f.get("Từ khoá", "")), brand=site_brand(), forbid=site_forbid())
    if res.get("error"):
        raise StoreError(res["error"])
    ch = _geo_fields(res)
    STORE.update(T_BAI, rid, {**ch, **regate({**f, **ch}), "Cập nhật lúc": now_ms()})
    log(f"Chấm GEO {res['score']}/100 · G3 {res['g3']}", f.get("Slug", ""), f.get("Trạm", ""))
    changed = ""
    try:
        st, body, hd, _ = GEO.fetch(url)
        h = GEO.decode(body, hd) if st == 200 else ""
        i = h.lower().find("<h1")
        changed = after_rescore(rid, h[i:] if i >= 0 else h, "trang đã đăng") if h else ""
    except Exception as e:
        changed = f" · chưa so được nội dung với bản cũ: {e}"
    return {"ok": True, "message": f"Điểm GEO {res['score']}/100 · G3 đạt {res['g3']} · " + ("qua cửa chặn" if res["gate_ok"] else "CHƯA qua cửa chặn") + changed}


def trang_geo(rid, kw_rows=None):
    rec = next((r for r in STORE.list(_tname("trang")) if r["record_id"] == rid), None)
    if not rec:
        raise StoreError("Không tìm thấy trang")
    f = rec["fields"]
    kw, _ = page_keyword(f, kw_rows)
    intent = KW.guess_intent(kw) if kw else ""
    res = GEO.check(f["URL"], kw or "", intent, brand=site_brand(), forbid=site_forbid())
    if res.get("error"):
        raise StoreError(res["error"])
    STORE.update(_tname("trang"), rid, {**_geo_fields(res), "Qua cửa chặn GEO": "Đạt" if res["gate_ok"] else "Chưa đạt",
                                        "Lần chấm GEO": now_ms()})
    return {"ok": True, "message": f"Điểm GEO {res['score']}/100 · G3 đạt {res['g3']}"}


def geo_batch(body):
    """Chấm GEO hàng loạt các bài viết (ưu tiên bài nhiều hiển thị GSC / nhiều link vào, chưa chấm)."""
    limit = int((body or {}).get("limit") or 30)
    ids = set((body or {}).get("ids") or [])

    def job(say):
        kw_rows = STORE.list(_tname("tukhoa"))
        rows = [r for r in STORE.list(_tname("trang")) if (r["record_id"] in ids) or (
            not ids and r["fields"].get("Loại trang") == "Bài viết" and (r["fields"].get("Số từ") or 0) >= 300
            and not r["fields"].get("Lần chấm GEO"))]
        rows.sort(key=lambda r: (-(r["fields"].get("GSC hiển thị") or 0), -(r["fields"].get("Link vào") or 0)))
        rows = rows[:limit]
        done, errs = 0, 0
        for i, r in enumerate(rows, 1):
            say(f"[{i}/{len(rows)}] {r['fields'].get('URL')}")
            try:
                trang_geo(r["record_id"], kw_rows)
                done += 1
            except Exception:
                errs += 1
        res = geo_sync()["message"]
        return f"Chấm GEO {done} trang" + (f" · bỏ qua {errs} trang (quá ít chữ, không phải bài, hoặc không tải được)" if errs else "") + " · " + res
    return run_job("geo", job)


GEO_LINE = re.compile(r"^(✅|❌) #(\d+)", re.M)


def _page_crit(texts):
    """Từ cột «Chấm GEO» của các trang → {số tiêu chí: [số trang đạt, số trang đo]}."""
    agg = {}
    for t in texts:
        per = {}
        for mark, no in GEO_LINE.findall(t or ""):
            per[int(no)] = per.get(int(no), True) and mark == "✅"
        for no, ok in per.items():
            a = agg.setdefault(no, [0, 0])
            a[0] += ok
            a[1] += 1
    return agg


def geo_sync():
    """Tự điền «Kết quả tự kiểm» cho Checklist GEO từ: Checklist audit (B5), điểm GEO từng bài, đo hiện diện AI, GSC."""
    sync_geo()
    tname = _tname("geo")
    recs = {int(r["fields"].get("Số") or 0): r for r in STORE.list(tname)}
    tech = {r["fields"].get("Mã"): r["fields"] for r in STORE.list(_tname("kythuat"))}
    trang = [r["fields"] for r in STORE.list(_tname("trang"))]
    bai = [r["fields"] for r in STORE.list(T_BAI)]
    crit = _page_crit([f.get("Chấm GEO") for f in trang + bai if f.get("Chấm GEO")])
    q = STORE.list(_tname("cauhoiai"))
    runs = [r["fields"] for r in STORE.list(_tname("aihien"))]
    summ = GEO.presence_summary(runs, len(q))
    out = {}

    for n, codes in TB.GEO_TECH.items():
        got = [(c, tech.get(c, {}).get("Kết quả") or "Chưa kiểm") for c in codes]
        checked = [k for _, k in got if k != "Chưa kiểm"]
        st = None
        if checked:
            st = "Chưa đạt" if "Chưa đạt" in checked else ("Đạt" if len(checked) == len(got) else None)
        out[n] = (st, "B5 · " + " · ".join(f"{c}: {k}" for c, k in got))
    for n in sorted(TB.GEO_AUTO_PAGE):
        if n in crit:
            ok, tot = crit[n]
            pct = round(ok / tot * 100)
            prev_st, prev_txt = out.get(n, (None, ""))
            st = "Chưa đạt" if prev_st == "Chưa đạt" or pct < 80 else "Đạt"
            out[n] = (st, (prev_txt + " · " if prev_txt else "") + f"Chấm bài: {ok}/{tot} trang đạt ({pct}%)")
    gsc = [f for f in trang if f.get("GSC vị trí")]
    if gsc:
        top = sum(1 for f in gsc if f["GSC vị trí"] <= 10)
        out[1] = ("Đạt" if top else "Chưa đạt", f"{top}/{len(gsc)} trang có số liệu GSC đang ở top 10 (vị trí TB)")
    else:
        out[1] = (None, "Chưa có số liệu GSC — nhập ở tab B10")
    base = [f for f in runs if f.get("Ngày chạy") and f.get("Phiên bản mô hình")]
    out[3] = ("Đạt" if len(q) >= 28 and base else ("Đang làm" if q else None),
              f"Bộ câu hỏi {len(q)} câu (GTV: 28–40 cho ngành dịch vụ) · {len(base)} lượt đo có ghi ngày + phiên bản mô hình")
    if runs:
        out[30] = ("Đạt" if summ["pairsUnder3"] == 0 else "Chưa đạt",
                   f"{summ['pairs']} cặp câu × máy AI · {summ['pairsUnder3']} cặp chạy chưa đủ 3 lần")
        eng = ", ".join(f"{e}: nhắc {d['mentionPct']}%" for e, d in summ["engines"].items())
        alert = summ["concentrationAlert"]
        out[31] = ("Chưa đạt" if alert else ("Đạt" if len(summ["engines"]) >= 2 else "Đang làm"),
                   eng + (f" · ⚠ lượt nhắc tập trung > 70% ở {', '.join(alert)}" if alert else ""))
    now = now_ms()
    ups = {}
    for n, (st, txt) in out.items():
        r = recs.get(n)
        if not r:
            continue
        ch = {"Kết quả tự kiểm": txt, "Lần kiểm": now}
        if st and r["fields"].get("Trạng thái") != "Không áp dụng":
            ch["Trạng thái"] = st
        ups[r["record_id"]] = ch
    if ups:
        STORE.update_many(tname, ups)
    done = sum(1 for st, _ in out.values() if st == "Đạt")
    return {"ok": True, "message": f"Tự kiểm {len(ups)}/32 việc từ dữ liệu đã đo · {done} đạt — các việc còn lại chị tự đánh dấu"}


def geo_answer(body):
    """Dán câu trả lời của một máy AI → tự nhận diện Rooty có được nhắc tên / trích link, đối thủ nào xuất hiện."""
    b = body or {}
    if b.get("__invalid__"):
        raise StoreError("Dữ liệu gửi lên không phải JSON hợp lệ")
    text = (b.get("text") or "").strip()
    if len(text) < 20:
        raise StoreError("Dán toàn bộ câu trả lời của AI vào ô «Câu trả lời»")
    if not b.get("engine"):
        raise StoreError("Chọn máy AI")
    qs = {r["fields"].get("Mã câu"): r["fields"] for r in STORE.list(_tname("cauhoiai"))}
    qf = qs.get(b.get("code")) or {}
    question = qf.get("Câu hỏi") or (b.get("question") or "").strip()
    if not question:
        raise StoreError("Chọn câu hỏi trong bộ câu hỏi (hoặc gõ câu hỏi)")
    comps = [r["fields"].get("Đối thủ") for r in STORE.list(_tname("doithu")) if r["fields"].get("Đối thủ")]
    comps = list(dict.fromkeys(comps + GEO.DEFAULT_COMPETITORS))
    _, brand = brand_master()
    a = GEO.analyze_answer(text, comps, brand)
    key = b.get("code") or question
    same = [r for r in STORE.list(_tname("aihien"))
            if (r["fields"].get("Mã câu") or r["fields"].get("Câu hỏi")) == key and r["fields"].get("Máy AI") == b["engine"]]
    n = len(same) + 1
    rec = {"Câu hỏi": question, "Mã câu": b.get("code") or "", "Chủ đề": qf.get("Chủ đề") or "", "Máy AI": b["engine"],
           "Phiên bản mô hình": (b.get("model") or "").strip(), "Ngày chạy": now_ms(), "Lần chạy": n, "Câu trả lời": text[:20000],
           "Nhắc tên Rooty": "Có" if a["mention"] else "Không", "Trích link Rooty": "Có" if a["link"] else "Không",
           "URL được trích": "\n".join(a["urls"][:20]), "Đối thủ xuất hiện": ", ".join(a["competitors"]),
           "Thông tin đúng": ("Sai" if a["issues"] else "Đúng") if a["mention"] else "Không nhắc", "Lỗi sai": "\n".join(a["issues"])}
    if a["rank"]:
        rec["Thứ tự Rooty"] = a["rank"]
    STORE.create_many(_tname("aihien"), [rec])
    msg = (f"Lần {n} · {b['engine']}: " + (("✅ có nhắc Rooty" + (f" (thứ {a['rank']} trong các thương hiệu được nêu)" if a["rank"] else ""))
                                           if a["mention"] else "❌ không nhắc Rooty")
           + (" · có trích link rootytrip.com" if a["link"] else "")
           + (f" · đối thủ: {', '.join(a['competitors'][:6])}" if a["competitors"] else "")
           + (" · ⚠ " + "; ".join(a["issues"]) if a["issues"] else "")
           + (f" · chạy thêm {3 - n} lần nữa cho đủ 3 lần/câu/máy" if n < 3 else "")
           + ("" if rec["Phiên bản mô hình"] else " · nhớ ghi phiên bản mô hình"))
    return {"ok": True, "message": msg}


def geo_summary():
    sync_geo()
    items = [r["fields"] for r in STORE.list(_tname("geo"))]
    by_point = {}
    for f in items:
        p = (f.get("Điểm chạm") or "?").split(" · ")[0]
        d = by_point.setdefault(p, {"name": f.get("Điểm chạm"), "total": 0, "done": 0, "bad": 0, "gate": 0, "gateDone": 0})
        d["total"] += 1
        d["done"] += f.get("Trạng thái") in ("Đạt", "Không áp dụng")
        d["bad"] += f.get("Trạng thái") == "Chưa đạt"
        if f.get("Cửa chặn") == "Có":
            d["gate"] += 1
            d["gateDone"] += f.get("Trạng thái") == "Đạt"
    pages = [r["fields"] for r in STORE.list(_tname("trang")) if r["fields"].get("Điểm GEO") is not None]
    scores = [f["Điểm GEO"] for f in pages]
    runs = [r["fields"] for r in STORE.list(_tname("aihien"))]
    return {"points": dict(sorted(by_point.items())), "pages": len(pages), "avg": round(sum(scores) / len(scores)) if scores else None,
            "gatePass": sum(1 for f in pages if f.get("Qua cửa chặn GEO") == "Đạt"),
            "crit": {str(k): v for k, v in sorted(_page_crit([f.get("Chấm GEO") for f in pages]).items())},
            "presence": GEO.presence_summary(runs, len(STORE.list(_tname("cauhoiai"))))}



# ------------------------------------------------------------------ Theo dõi sửa lỗi từng trang (lỗi × URL × trạng thái × thứ hạng trước/sau)
import base64  # noqa: E402

import fixtrack as FX  # noqa: E402
from geo_audit import decode, fetch  # noqa: E402


def _pages_by_path():
    return {FX.norm_path(r["fields"].get("URL") or ""): r["fields"] for r in STORE.list(_tname("trang"))}


def _gsc_snap(p, prefix):
    """Số liệu GSC hiện có của trang → các cột «… trước» / «… sau»."""
    if not p or p.get("GSC lượt nhấp") is None:
        return {}
    return {f"Nhấp {prefix}": p.get("GSC lượt nhấp"), f"Hiển thị {prefix}": p.get("GSC hiển thị"),
            f"Vị trí {prefix}": p.get("GSC vị trí"), f"Kỳ số liệu {prefix}": p.get("Kỳ số liệu") or ""}


def _level(ket_luan):
    k = (ket_luan or "").upper()
    if "NẶNG" in k:
        return "🔴 Cao"
    if "SUY LUẬN" in k or "KHÔNG ĐÚNG" in k:
        return "🟢 Thấp"
    return "🟡 Vừa"


def loi_import(body):
    b = body or {}
    if b.get("__invalid__") or not b.get("b64"):
        raise StoreError("Chọn file .xlsx (Google Sheets → Tệp → Tải xuống → Microsoft Excel)")
    try:
        sheets = FX.read_xlsx(base64.b64decode(b["b64"]))
    except Exception as e:
        raise StoreError(f"Không đọc được file Excel: {e}")
    items, overview = FX.parse_report(sheets)
    if not items:
        raise StoreError("Không thấy tab nào có cột «URL» hoặc «Các URL»")
    batch = (b.get("name") or "báo cáo").rsplit(".", 1)[0]
    return loi_apply(items, overview, batch)


def _cluster_urls(detail):
    m = re.search(r"Các URL:\s*(.+)$", detail or "")
    return {FX.norm_path(x) for x in re.split(r"\s*·\s*", m.group(1)) if x.strip().startswith("/")} if m else set()


def loi_apply(items, overview, batch, close_kinds=None):
    """Nạp danh sách lỗi × trang vào bảng «Sửa lỗi từng trang». close_kinds: loại lỗi được tự đóng khi không còn thấy
    (mặc định: mọi loại có trong đợt này). Cụm «Trùng từ khóa» khớp cụm cũ nếu trùng ≥ 50% URL."""
    tname = _tname("sualoi")
    have = {r["fields"].get("Lỗi trên trang"): r for r in STORE.list(tname)}
    old_clusters = [(k, _cluster_urls(r["fields"].get("Chi tiết lỗi"))) for k, r in have.items() if r["fields"].get("Loại lỗi") == "Trùng từ khóa"]
    for it in items:
        if it["type"] == "Trùng từ khóa":
            mine = _cluster_urls(it["detail"])
            best = max(old_clusters, key=lambda kc: len(kc[1] & mine), default=None)
            if best and mine and len(best[1] & mine) >= 0.5 * min(len(mine), len(best[1])):
                it["url"] = best[0].split(" · ", 1)[1]
    pages = _pages_by_path()
    now = now_ms()
    new, ups, seen = [], {}, set()
    cnt = {"new": 0, "again": 0, "upd": 0, "gone": 0}
    for it in items:
        k = FX.key(it["type"], it["url"])
        if k in seen:
            continue
        seen.add(k)
        ov = overview.get(it["type"], {})
        r = have.get(k)
        if not r:
            rec = {"Lỗi trên trang": k, "Loại lỗi": it["type"], "URL": site_url() + it["url"], "Ngôn ngữ": it["lang"],
                   "Chi tiết lỗi": it["detail"], "Cần sửa gì": FX.fix_hint(it["type"], it["detail"]), "Mô tả loại lỗi": " · ".join(str(x) for x in (it["note"], ov.get("ket_luan") and f"Kết luận: {ov['ket_luan']}") if x),
                   "Mức độ": _level(ov.get("ket_luan")), "Trạng thái": "Mới", "Ngày phát hiện": now, "Đợt quét": batch,
                   "Hiệu quả": "Chờ đo", **_gsc_snap(pages.get(it["url"]), "trước")}
            new.append(rec)
            cnt["new"] += 1
        else:
            f = r["fields"]
            ch = {"Chi tiết lỗi": it["detail"], "Đợt quét": batch, "Ngôn ngữ": it["lang"]}
            # gợi ý tự động chưa ai sửa tay → làm mới theo chi tiết mới
            if not f.get("Cần sửa gì") or f.get("Cần sửa gì") == FX.fix_hint(it["type"], f.get("Chi tiết lỗi") or ""):
                ch["Cần sửa gì"] = FX.fix_hint(it["type"], it["detail"])
            if f.get("Trạng thái") in FX.FIXED:
                ch.update({"Trạng thái": "Tái phát", "Kiểm lại": f"{time.strftime('%d/%m/%Y')} · đợt «{batch}» vẫn thấy lỗi này"})
                cnt["again"] += 1
            else:
                cnt["upd"] += 1
            ups[r["record_id"]] = ch
    kinds = set(close_kinds) if close_kinds is not None else {it["type"] for it in items}
    for k, r in have.items():
        f = r["fields"]
        if f.get("Loại lỗi") in kinds and k not in seen and f.get("Trạng thái") in FX.OPEN:
            ups[r["record_id"]] = {"Trạng thái": "Hết lỗi (quét lại)", "Ngày sửa": f.get("Ngày sửa") or now,
                                   "Kiểm lại": f"{time.strftime('%d/%m/%Y')} · đợt «{batch}» không còn thấy lỗi này",
                                   **({} if f.get("Nhấp trước") is not None else _gsc_snap(pages.get(FX.norm_path(f.get("URL") or "")), "trước"))}
            cnt["gone"] += 1
    if new:
        STORE.create_many(tname, new)
    if ups:
        STORE.update_many(tname, ups)
    # một dòng tổng cho mỗi loại lỗi ở bảng Audit (danh sách lỗi cấp site)
    aud = {r["fields"].get("Vấn đề"): r for r in STORE.list(_tname("audit"))}
    a_new, a_up = [], {}
    by_kind = {}
    for it in items:
        by_kind.setdefault(it["type"], set()).add(it["url"])
    for kind, urls in by_kind.items():
        ov = overview.get(kind, {})
        name = f"{kind} — {ov['ten']}" if ov.get("ten") else kind
        rec = {"Số trang": len(urls), "Nguồn": batch, "URL ví dụ": "\n".join(sorted(urls)[:5]),
               "Cách sửa": " · ".join(str(x) for x in (ov.get("ket_luan") and f"Kết luận: {ov['ket_luan']}", ov.get("cach_do")) if x)
               + " · Theo dõi từng trang ở mục «Sửa lỗi từng trang»"}
        if name in aud:
            a_up[aud[name]["record_id"]] = rec
        else:
            a_new.append({"Vấn đề": name, "Hạng mục": "Onsite", "Mức độ": _level(ov.get("ket_luan")), "Trạng thái": "Mới", **rec})
    if a_new:
        STORE.create_many(_tname("audit"), a_new)
    if a_up:
        STORE.update_many(_tname("audit"), a_up)
    msg = (f"Đợt «{batch}»: {len(items)} lỗi × trang ({len(by_kind)} loại) · thêm mới {cnt['new']} · cập nhật {cnt['upd']}"
           + (f" · tái phát {cnt['again']}" if cnt["again"] else "") + (f" · hết lỗi {cnt['gone']}" if cnt["gone"] else "")
           + ("" if any(p.get("GSC lượt nhấp") is not None for p in pages.values()) else " · chưa có số liệu GSC theo trang (nhập ở B10) nên chưa ghi được thứ hạng «trước»"))
    log(msg)
    return {"ok": True, "message": msg}


AUDIT_PROG = "Tiến độ (theo «Sửa lỗi từng trang»):"


def audit_sync():
    """Trạng thái dòng Audit (cấp site) đi theo các dòng «Sửa lỗi từng trang» cùng loại lỗi (phần trước « — » của «Vấn đề»):
    hết dòng mở → Đã sửa · có dòng đã xử lý → Đang sửa · chưa dòng nào → giữ Mới. Dòng Audit «Bỏ qua» giữ nguyên;
    dòng Audit không có dòng con (lỗi crawl cấp site) cập nhật tay như cũ. Ghi tiến độ vào «Ghi chú»."""
    loi = {}
    for r in STORE.list(_tname("sualoi")):
        f = r["fields"]
        if f.get("Loại lỗi"):
            loi.setdefault(f["Loại lỗi"], []).append(f.get("Trạng thái") or "Mới")
    ups = {}
    for r in STORE.list(_tname("audit")):
        f = r["fields"]
        sts = loi.get(str(f.get("Vấn đề") or "").split(" — ", 1)[0])
        if not sts or f.get("Trạng thái") == "Bỏ qua":
            continue
        n_open = sum(s in FX.OPEN for s in sts)
        st = "Đã sửa" if not n_open else "Đang sửa" if n_open < len(sts) else (f.get("Trạng thái") if f.get("Trạng thái") in ("Mới", "Đang sửa") else "Mới")
        note = re.sub(r"(?m)^" + re.escape(AUDIT_PROG) + r".*$\n?", "", f.get("Ghi chú") or "").strip()
        note = (note + f"\n{AUDIT_PROG} {len(sts) - n_open}/{len(sts)} trang đã xử lý, còn mở {n_open}").strip()
        ch = {k: v for k, v in (("Trạng thái", st), ("Ghi chú", note)) if (f.get(k) or "") != v}
        if ch:
            ups[r["record_id"]] = ch
    if ups:
        STORE.update_many(_tname("audit"), ups)
    return len(ups)


def loi_fill_hints():
    """Điền «Cần sửa gì» cho dòng lỗi còn trống (dòng nhập trước khi có cột này)."""
    ups = {r["record_id"]: {"Cần sửa gì": FX.fix_hint(r["fields"].get("Loại lỗi") or "", r["fields"].get("Chi tiết lỗi") or "")}
           for r in STORE.list(_tname("sualoi")) if not r["fields"].get("Cần sửa gì")}
    if ups:
        STORE.update_many(_tname("sualoi"), ups)
    return len(ups)


def loi_on_update(rid, f):
    """Đổi trạng thái sang «Đã sửa» → ghi ngày sửa + chụp số liệu GSC lúc sửa làm mốc «trước».
    Ghi «Đã sửa gì» mà để nguyên trạng thái đang mở → hiểu là đã sửa xong."""
    cur = next((r["fields"] for r in STORE.list(_tname("sualoi")) if r["record_id"] == rid), {})
    if ((f.get("Đã sửa gì") or "").strip() and not (cur.get("Đã sửa gì") or "").strip()
            and f.get("Trạng thái", cur.get("Trạng thái")) in FX.OPEN and f.get("Trạng thái", cur.get("Trạng thái")) == cur.get("Trạng thái")):
        f = {**f, "Trạng thái": "Đã sửa"}
    if f.get("Trạng thái") not in FX.FIXED:
        return f
    if cur.get("Trạng thái") in FX.FIXED:
        return f
    out = dict(f)
    if not out.get("Ngày sửa"):  # form gửi ô trống là None → vẫn tự ghi
        out["Ngày sửa"] = now_ms()
    snap = _gsc_snap(_pages_by_path().get(FX.norm_path(cur.get("URL") or "")), "trước")
    if snap:
        out.update(snap)
    if not out.get("Hiệu quả"):
        out["Hiệu quả"] = "Chờ đo"
    return out


def loi_recheck(body):
    """Mở lại từng trang để kiểm lỗi còn hay hết (máy kiểm được: link tự thân, đổi năm giả)."""
    ids = set((body or {}).get("ids") or [])
    only_fixed = bool((body or {}).get("onlyFixed"))

    def job(say):
        rows = [r for r in STORE.list(_tname("sualoi")) if (r["record_id"] in ids) or (not ids and (
            r["fields"].get("Trạng thái") in ({"Đã sửa"} if only_fixed else FX.OPEN | {"Đã sửa"})))]
        pages = _pages_by_path()
        now = now_ms()
        ok = still = manual = 0
        ups = {}
        for i, r in enumerate(rows, 1):
            f = r["fields"]
            say(f"[{i}/{len(rows)}] {f.get('URL')}")
            try:
                bad, detail = FX.recheck(f.get("Loại lỗi") or "", f.get("URL") or "", lambda u: fetch(u, follow=False), decode, f.get("Chi tiết lỗi") or "")
            except Exception as e:
                bad, detail = None, f"lỗi khi tải: {e}"
            ch = {"Kiểm lại": f"{time.strftime('%d/%m/%Y')} · {detail}", "Lần kiểm lại": now}
            if bad is None:
                manual += 1
                continue
            if bad:
                still += 1
                if f.get("Trạng thái") == "Đã sửa":
                    ch["Trạng thái"] = "Sửa chưa đạt"
            else:
                ok += 1
                if f.get("Trạng thái") not in FX.FIXED:
                    ch.update({"Trạng thái": "Đã sửa", "Ngày sửa": f.get("Ngày sửa") or now, "Hiệu quả": f.get("Hiệu quả") or "Chờ đo"})
                    ch.update(_gsc_snap(pages.get(FX.norm_path(f.get("URL") or "")), "trước"))
            ups[r["record_id"]] = ch
        if ups:
            STORE.update_many(_tname("sualoi"), ups)
        return f"Kiểm lại {ok + still} trang: {ok} đã hết lỗi · {still} còn lỗi" + (f" · {manual} dòng loại lỗi phải kiểm tay (bỏ qua)" if manual else "")
    return run_job("loicheck", job)


def _span_days(period):
    """«17/10–13/11/2026 · GSC API (16/11/2026)» → số ngày của kỳ (None nếu không đọc được)."""
    m = re.search(r"(\d{1,2})/(\d{1,2})[–-](\d{1,2})/(\d{1,2})/(\d{4})", period or "")
    if not m:
        return None
    import datetime as dt
    d1, m1, d2, m2, y = map(int, m.groups())
    try:
        a, b = dt.date(y - (m1 > m2), m1, d1), dt.date(y, m2, d2)
    except ValueError:
        return None
    return (b - a).days + 1


import wpfix as WPF  # noqa: E402


def wp_auth():
    """Mật khẩu ứng dụng WordPress của web chính (WP_USER + WP_APP_PASSWORD trong .env / Render). Web phụ: chưa hỗ trợ."""
    if not cur_site()["main"]:
        return None
    u, pw = ENV.get("WP_USER"), (ENV.get("WP_APP_PASSWORD") or "").replace(" ", "")
    return (u, pw) if u and pw else None


def fix_self_links(body):
    """Gỡ link tự thân trên WordPress cho các dòng «Link tự thân» còn mở → ghi «Đã sửa gì», chuyển Đã sửa,
    chụp số GSC «trước», thêm dòng Nhật ký thay đổi. dryRun=True (hoặc chưa có mật khẩu ứng dụng): chỉ xem trước."""
    b = body or {}
    auth = wp_auth()
    apply = not b.get("dryRun") and auth is not None
    if not b.get("dryRun") and auth is None:
        raise StoreError("Chưa có mật khẩu ứng dụng WordPress — điền WP_USER và WP_APP_PASSWORD (xem app/README.md), hoặc bấm «Xem trước»")
    limit = max(1, min(int(b.get("limit") or 300), 500))

    def job(say):
        t = _tname("sualoi")
        rows = [r for r in STORE.list(t) if r["fields"].get("Loại lỗi") == "Link tự thân" and r["fields"].get("Trạng thái") in FX.OPEN][:limit]
        pages = _pages_by_path()
        now, day = now_ms(), time.strftime("%d/%m/%Y")
        ups, logs, cnt = {}, [], {"sửa": 0, "link": 0, "không còn": 0, "lỗi": 0}
        def one(r):   # mỗi bài ~5 giây (tìm bài qua REST) → chạy 6 bài song song
            try:
                return WPF.fix_self_links(r["fields"].get("URL") or "", auth, apply=apply), None
            except Exception as e:
                return None, e
        from concurrent.futures import ThreadPoolExecutor as _TP
        with _TP(6) as ex:
            kq = list(ex.map(one, rows))
        for i, (r, (res, err)) in enumerate(zip(rows, kq), 1):
            f = r["fields"]
            url = f.get("URL") or ""
            if i % 20 == 0:
                say(f"[{i}/{len(rows)}] đã xử lý")
            if err is not None:
                e = err
                cnt["lỗi"] += 1
                ups[r["record_id"]] = {"Kiểm lại": f"{day} · không sửa tự động được: {e}"[:500]}
                continue
            anchors = ", ".join(f"«{a}»" for a in res["removed"][:5]) + (f" +{len(res['removed']) - 5}" if len(res["removed"]) > 5 else "")
            if not res["removed"]:
                cnt["không còn"] += 1
                if apply:
                    ups[r["record_id"]] = {"Trạng thái": "Hết lỗi (quét lại)", "Ngày sửa": f.get("Ngày sửa") or now,
                                           "Kiểm lại": f"{day} · đọc lại bài không còn link tự thân"}
                continue
            if not apply:
                cnt["sửa"] += 1
                cnt["link"] += len(res["removed"])
                ups[r["record_id"]] = {"Kiểm lại": f"{day} · xem trước: sẽ gỡ {len(res['removed'])} link tự thân ({anchors})"[:500]}
                continue
            cnt["sửa"] += 1
            cnt["link"] += len(res["removed"])
            note = f"{day}: app SEO gỡ {len(res['removed'])} link tự thân qua WordPress API, giữ nguyên chữ ({anchors}). Quay lại: Bài viết → Bản sửa đổi."
            ups[r["record_id"]] = {"Trạng thái": "Đã sửa", "Ngày sửa": now, "Đã sửa gì": note, "Người sửa": "App SEO (tự động)",
                                   "Hiệu quả": f.get("Hiệu quả") or "Chờ đo", "Kiểm lại": f"{day} · đã gỡ, bài không còn link tự thân",
                                   **({} if f.get("Nhấp trước") is not None else _gsc_snap(pages.get(FX.norm_path(url)), "trước"))}
            p = pages.get(FX.norm_path(url)) or {}
            logs.append({"Thay đổi": f"Gỡ {len(res['removed'])} link tự thân ({anchors})", "Ngày": now, "URL": url, "Loại": "Liên kết",
                         "Người làm": "App SEO (tự động)", "Lượt nhấp trước": p.get("GSC lượt nhấp"), "Vị trí trước": p.get("GSC vị trí"),
                         "Kết quả": "Chờ đo", "Ghi chú": "Sửa tự động qua WordPress REST API · lỗi «Link tự thân» ở B5"})
            if len(ups) >= 40:
                STORE.update_many(t, ups)
                ups = {}
        if ups:
            STORE.update_many(t, ups)
        if logs:
            STORE.create_many(_tname("changelog"), [{k: v for k, v in x.items() if v is not None} for x in logs])
        msg = (("Đã gỡ" if apply else "Xem trước: sẽ gỡ") + f" {cnt['link']} link tự thân trên {cnt['sửa']} bài"
               + (f" · {cnt['không còn']} bài không còn link tự thân" if cnt["không còn"] else "")
               + (f" · {cnt['lỗi']} bài không sửa tự động được (xem cột Kiểm lại)" if cnt["lỗi"] else ""))
        log(msg)
        return msg
    return run_job("selflink", job)


def loi_measure():
    """Đo hiệu quả: trang đã sửa ≥ 28 ngày + có số liệu GSC kỳ mới hơn kỳ «trước» → ghi «sau» và Tốt lên / Không đổi / Giảm.
    Trang chưa sửa cũng được ghi «sau» để làm nhóm đối chứng."""
    pages = _pages_by_path()
    now = now_ms()
    ups, cnt = {}, {}
    for r in STORE.list(_tname("sualoi")):
        f = r["fields"]
        p = pages.get(FX.norm_path(f.get("URL") or ""))
        if not p or p.get("GSC lượt nhấp") is None:
            continue
        ch = {}
        if f.get("Nhấp trước") is None:
            ch = _gsc_snap(p, "trước")
        elif (p.get("Kỳ số liệu") or "") != (f.get("Kỳ số liệu trước") or ""):
            fixed = f.get("Trạng thái") in FX.FIXED
            if fixed and (now - (f.get("Ngày sửa") or now)) / 864e5 < 28:
                continue
            a, b = _span_days(f.get("Kỳ số liệu trước")), _span_days(p.get("Kỳ số liệu"))
            if a and b and abs(a - b) > 3:
                continue  # kỳ khác độ dài (VD trước 28 ngày, giờ lấy 7 ngày) → so không công bằng, đợi kỳ cùng độ dài
            ch = _gsc_snap(p, "sau")
            if fixed:
                b0, a0 = f.get("Nhấp trước") or 0, p.get("GSC lượt nhấp") or 0
                pb, pa = f.get("Vị trí trước"), p.get("GSC vị trí")
                up = a0 > b0 * 1.1 or (pb and pa and pa <= pb - 1 and a0 >= b0 * 0.9)
                down = a0 < b0 * 0.9 or (pb and pa and pa >= pb + 1 and a0 <= b0 * 1.1)
                ch["Hiệu quả"] = "Tốt lên" if up else ("Giảm" if down else "Không đổi")
                cnt[ch["Hiệu quả"]] = cnt.get(ch["Hiệu quả"], 0) + 1
            else:
                cnt["đối chứng"] = cnt.get("đối chứng", 0) + 1
        if ch:
            ups[r["record_id"]] = ch
            if "Nhấp trước" in ch:
                cnt["ghi mốc trước"] = cnt.get("ghi mốc trước", 0) + 1
    if ups:
        STORE.update_many(_tname("sualoi"), ups)
    return {"ok": True, "message": ("Đo lại: " + " · ".join(f"{k} {v}" for k, v in cnt.items())) if cnt else
            "Chưa có dòng nào đủ điều kiện đo — cần nhập GSC Trang ở B10 (mỗi kỳ một lần), trang đã sửa ≥ 28 ngày"}


ONPAGE_COLS = ("Title", "Meta", "Heading", "URL chuẩn", "Hình ảnh")
# CTR trung bình theo vị trí (số liệu ngành, đã tính cả AI Overview làm giảm nhấp) — chỉ để so tương đối
CTR_KY_VONG = {1: 27.0, 2: 15.0, 3: 10.5, 4: 8.0, 5: 6.0, 6: 4.8, 7: 3.8, 8: 3.2, 9: 2.7, 10: 2.4}


def ctr_thap(min_impr=100):
    """Trang top 10 nhiều hiển thị mà CTR < 60% mức thường gặp ở vị trí đó → viết lại title/meta để kéo nhấp."""
    out = []
    for r in STORE.list(_tname("trang")):
        f = r["fields"]
        impr, pos, ctr = f.get("GSC hiển thị") or 0, f.get("GSC vị trí"), f.get("GSC CTR %")
        if not impr or impr < min_impr or pos is None or pos > 10.5 or ctr is None:
            continue
        ky = CTR_KY_VONG[max(1, min(10, round(pos)))]
        if ctr >= ky * 0.6:
            continue
        out.append({"url": f.get("URL"), "tieuDe": f.get("Tiêu đề") or "", "tuKhoa": f.get("Từ khoá GSC") or "", "viTri": pos,
                    "hienThi": impr, "nhap": f.get("GSC lượt nhấp") or 0, "ctr": ctr, "ctrKyVong": ky,
                    "matNhap": round(impr * (ky - ctr) / 100), "goiYTitle": f.get("Gợi ý Title") or "", "goiYMeta": f.get("Gợi ý Meta") or "",
                    "kySoLieu": f.get("Kỳ số liệu") or ""})
    out.sort(key=lambda x: -x["matNhap"])
    return {"site": site_url(), "trang": out[:200], "tong": len(out), "matNhap": sum(x["matNhap"] for x in out)}


def index_check(body):
    """Kiểm index từng trang qua Search Console (URL Inspection) → cột Index Google / Lý do / Canonical Google.
    Mỗi lượt tối đa 400 trang chưa kiểm hoặc kiểm đã quá 7 ngày; Google cho 2.000 lượt/ngày mỗi thuộc tính."""
    s = cur_site()
    key = ENV.get("GOOGLE_SA_JSON") or ENV.get("GOOGLE_SA_KEY")
    if not (key and s["gsc"]):
        raise StoreError("Web này chưa nối Search Console (GSC) — khai ở bảng «Danh sách website» hoặc .env")
    limit = max(1, min(int((body or {}).get("limit") or 400), 1500))

    def job(say):
        k = key if key.lstrip().startswith("{") or os.path.isabs(key) else str(ROOT / key)
        token, _ = GAPI.access_token(k)
        STORE.setup()
        now = now_ms()
        rows = [r for r in STORE.list(_tname("trang")) if r["fields"].get("Loại trang") != "Ngôn ngữ khác"
                and (now - (r["fields"].get("Lần kiểm index") or 0)) > 7 * 864e5]
        rows.sort(key=lambda r: -(r["fields"].get("GSC hiển thị") or 0))   # trang có hiển thị trước
        rows = rows[:limit]
        ups, cnt, done = {}, {}, [0]

        def one(r):
            u = r["fields"].get("URL")
            try:
                i = GAPI.inspect_url(token, s["gsc"], u)
            except Exception as e:
                return r, None, str(e)[:160]
            return r, i, ""

        from concurrent.futures import ThreadPoolExecutor as _TP
        with _TP(5) as ex:
            for r, i, err in ex.map(one, rows):
                done[0] += 1
                if done[0] % 20 == 0:
                    say(f"[{done[0]}/{len(rows)}] đã kiểm index")
                if i is None:
                    cnt["lỗi"] = cnt.get("lỗi", 0) + 1
                    if "quota" in err.lower() or "429" in err:
                        break
                    continue
                kl = {"PASS": "Đã index", "FAIL": "Chưa index", "NEUTRAL": "Chưa index"}.get(i["verdict"], "Không rõ")
                ok = lambda v: not v or v in ("ALLOWED", "SUCCESSFUL") or v.endswith("_UNSPECIFIED")
                ly = i["coverage"] + ("" if ok(i["robots"]) else f" · robots: {i['robots']}") + ("" if ok(i["fetch"]) else f" · tải trang: {i['fetch']}")
                ch = {"Index Google": kl, "Lý do index": ly[:500], "Lần kiểm index": now}
                if i["googleCanonical"]:
                    ch["Canonical Google"] = i["googleCanonical"]
                ups[r["record_id"]] = ch
                cnt[kl] = cnt.get(kl, 0) + 1
        if ups:
            STORE.update_many(_tname("trang"), ups)
        return f"Kiểm index {len(ups)} trang: " + " · ".join(f"{k} {v}" for k, v in cnt.items())
    return run_job("index", job)


def index_summary():
    rows = [r["fields"] for r in STORE.list(_tname("trang")) if r["fields"].get("Loại trang") != "Ngôn ngữ khác"]
    chua = [f for f in rows if f.get("Index Google") == "Chưa index"]
    ly = {}
    for f in chua:
        k = (f.get("Lý do index") or "Không rõ").split(" · ")[0]
        ly[k] = ly.get(k, 0) + 1
    return {"daKiem": sum(1 for f in rows if f.get("Index Google")), "tong": len(rows),
            "daIndex": sum(1 for f in rows if f.get("Index Google") == "Đã index"), "chuaIndex": len(chua),
            "lyDo": dict(sorted(ly.items(), key=lambda x: -x[1])),
            "trang": [{"url": f.get("URL"), "lyDo": f.get("Lý do index") or "", "canonical": f.get("Canonical Google") or "",
                       "loaiTrang": f.get("Loại trang") or "", "lanKiem": f.get("Lần kiểm index")} for f in chua][:300]}


def _nhom_vi_tri(pos, impr):
    """Nhóm cơ hội theo vị trí GSC trung bình + trọng số điểm ưu tiên."""
    if not impr:
        return "Chưa có hiển thị", 0
    if pos is None:
        return "Chưa rõ vị trí", 0.2
    if pos <= 3:
        return "Đang top 3 · giữ", 0.25
    if pos <= 10:
        return "Vị trí 4–10 · sắp top 3", 1.0
    if pos <= 20:
        return "Trang 2 (11–20)", 0.8
    if pos <= 30:
        return "Trang 3 (21–30)", 0.4
    return "Xa (> 30)", 0.15


def uu_tien():
    """Thứ tự sửa theo từ khoá: mỗi trang có lỗi chưa sửa + số GSC của chính trang đó (hiển thị, vị trí, từ khoá).
    Điểm = hiển thị × trọng số vị trí → trang đang ở vị trí 4–20 với nhiều hiển thị lên đầu: sửa là dễ lên top nhất."""
    site = site_url()
    loi = {}
    for r in STORE.list(_tname("sualoi")):
        f = r["fields"]
        if f.get("Trạng thái") not in FX.OPEN:
            continue
        loi.setdefault(RV.norm_url(f.get("URL"), site), []).append({"loai": f.get("Loại lỗi") or "", "sua": f.get("Cần sửa gì") or "", "muc": f.get("Mức độ") or ""})
    out, khong_so = [], 0
    for r in STORE.list(_tname("trang")):
        f = r["fields"]
        if f.get("Loại trang") == "Ngôn ngữ khác":
            continue
        u = RV.norm_url(f.get("URL"), site)
        ds = list(loi.get(u, []))
        onp = [k for k in ONPAGE_COLS if f.get(k) == "Chưa đạt"]
        if onp:
            ds.append({"loai": "Onpage", "sua": "Chưa đạt: " + ", ".join(onp) + (f" · gợi ý title: {f['Gợi ý Title']}" if f.get("Gợi ý Title") else ""), "muc": ""})
        if f.get("Index Google") == "Chưa index":
            ly = f.get("Lý do index") or ""
            co_y = "noindex" in ly or "robots" in ly   # trang tài khoản/giỏ hàng/trang lọc thường cố ý chặn
            ds.insert(0, {"loai": "Chưa được index", "muc": "🟡 Vừa" if co_y else "🔴 Cao", "sua": ly + (
                " — nếu cố ý (trang tài khoản, giỏ hàng, trang lọc) thì bỏ qua; không cố ý thì bỏ noindex/robots rồi yêu cầu lập chỉ mục"
                if co_y else " — sửa lý do rồi «Yêu cầu lập chỉ mục» trong Search Console")})
        if f.get("Link vào") is not None and f["Link vào"] <= 1 and f.get("Loại trang") not in ("Trang chủ",):
            ds.append({"loai": "Ít link nội bộ", "sua": f"Chỉ {f['Link vào']} link nội bộ trỏ vào — thêm link chữ từ bài cùng chủ đề (tab B9)", "muc": ""})
        if not ds:
            continue
        impr, pos = f.get("GSC hiển thị") or 0, f.get("GSC vị trí")
        nhom, w = _nhom_vi_tri(pos, impr)
        khong_so += not impr
        out.append({"url": f.get("URL"), "tieuDe": f.get("Tiêu đề") or "", "loaiTrang": f.get("Loại trang") or "",
                    "tuKhoa": f.get("Từ khoá GSC") or f.get("Từ khoá chính") or "", "viTri": pos, "hienThi": impr,
                    "nhap": f.get("GSC lượt nhấp") or 0, "nhom": nhom, "diem": round(impr * w), "loi": ds,
                    "kySoLieu": f.get("Kỳ số liệu") or ""})
    out.sort(key=lambda x: (-x["diem"], -len(x["loi"])))
    nhom = {}
    for x in out:
        nhom[x["nhom"]] = nhom.get(x["nhom"], 0) + 1
    return {"site": site, "trang": out, "tong": len(out), "nhom": nhom, "khongSo": khong_so,
            "coTuKhoa": any(x["tuKhoa"] for x in out)}


def loi_summary():
    rows = [r["fields"] for r in STORE.list(_tname("sualoi"))]
    out = {}

    def delta(f):
        b, a = f.get("Nhấp trước"), f.get("Nhấp sau")
        pb, pa = f.get("Vị trí trước"), f.get("Vị trí sau")
        return (a - b if a is not None and b is not None else None, pa - pb if pa and pb else None)
    for f in rows:
        k = f.get("Loại lỗi") or "?"
        d = out.setdefault(k, {"total": 0, "open": 0, "fixed": 0, "skip": 0, "status": {}, "effect": {},
                               "fixClicks": [], "fixPos": [], "ctlClicks": [], "ctlPos": []})
        st = f.get("Trạng thái") or "Mới"
        d["total"] += 1
        d["status"][st] = d["status"].get(st, 0) + 1
        d["open"] += st in FX.OPEN
        d["fixed"] += st in FX.FIXED
        d["skip"] += st in ("Không phải lỗi", "Bỏ qua")
        if f.get("Hiệu quả") and f.get("Hiệu quả") != "Chờ đo":
            d["effect"][f["Hiệu quả"]] = d["effect"].get(f["Hiệu quả"], 0) + 1
        dc, dp = delta(f)
        grp = "fix" if st in FX.FIXED else ("ctl" if st in FX.OPEN else None)
        if grp and dc is not None:
            d[grp + "Clicks"].append(dc)
        if grp and dp is not None:
            d[grp + "Pos"].append(dp)
    med = lambda xs: sorted(xs)[len(xs) // 2] if xs else None
    for d in out.values():
        for k in ("fixClicks", "fixPos", "ctlClicks", "ctlPos"):
            xs = d.pop(k)
            d[k] = {"n": len(xs), "median": med(xs)}
    return {"kinds": out, "total": len(rows)}



# ------------------------------------------------------------------ Thuật toán Google (nguồn chính thức) + chính sách spam
import algo as AL  # noqa: E402

def ALGO_STATE_F():
    return du_lieu("algo-last.json")


def _iso_ms(d):
    try:
        return int(time.mktime(time.strptime(d, "%Y-%m-%d")) * 1000) if d else None
    except ValueError:
        return None


def algo_refresh():
    """Lấy các đợt cập nhật từ Google Search Status Dashboard + tin blog Search Central, đo ảnh hưởng bằng GSC theo ngày."""
    try:
        ups = AL.fetch_updates()
    except Exception as e:
        raise StoreError(f"Không đọc được Google Search Status Dashboard: {e}")
    try:
        posts = AL.fetch_blog()
    except Exception:
        posts = []
    daily = json.loads(DAILY_FILE_F().read_text(encoding="utf-8")) if DAILY_FILE_F().exists() else []
    t = _tname("thuattoan")
    have = {r["fields"].get("Tên đợt"): r for r in STORE.list(t)}
    new, upd, fresh = [], {}, []
    for u in ups:
        im = AL.impact(daily, u["begin"], u["end"])
        rec = {"Loại": u["kind"], "Bắt đầu": _iso_ms(u["begin"]), "Kết thúc": _iso_ms(u["end"]),
               "Trạng thái": "Đã xong" if u["done"] else "Đang triển khai", "Nguồn": u["url"], "Thông báo của Google": u["note"],
               "Ảnh hưởng tới Rooty": im["status"], "Chi tiết ảnh hưởng": im["text"]}
        if im.get("clicks") is not None:
            rec.update({"Lượt nhấp/ngày trước": im["before"], "Lượt nhấp/ngày sau": im["after"], "Thay đổi lượt nhấp %": im["clicks"],
                        "Thay đổi hiển thị %": im["impr"]})
        r = have.get(u["name"])
        if not r:
            new.append({"Tên đợt": u["name"], **rec, "Việc cần làm": AL.TODO.get(u["kind"], AL.TODO["Khác"]), "Đã review": "Chưa"})
            fresh.append(u["name"])
        else:
            ch = {k: v for k, v in rec.items() if r["fields"].get(k) != v}
            if ch:
                upd[r["record_id"]] = ch
    if new:
        STORE.create_many(t, new)
    if upd:
        STORE.update_many(t, upd)
    tb = _tname("tinseo")
    have_p = {r["fields"].get("Tiêu đề") for r in STORE.list(tb)}
    new_p = [{"Tiêu đề": p["title"], "Ngày": _iso_ms(p["date"]), "Link": p["link"], "Tóm tắt": p["desc"],
              "Mức liên quan": p["rel"], "Đã đọc": "Chưa"} for p in posts if p["title"] not in have_p]
    if new_p:
        STORE.create_many(tb, new_p)
    ALGO_STATE_F().parent.mkdir(parents=True, exist_ok=True)
    ALGO_STATE_F().write_text(json.dumps({"at": now_ms(), "updates": len(ups), "posts": len(posts)}), encoding="utf-8")
    active = [u["name"] for u in ups if not u["done"]]
    msg = (f"Google Search Status: {len(ups)} đợt · mới {len(new)}" + (f" ({', '.join(fresh[:3])})" if fresh else "")
           + (f" · ⚠ ĐANG TRIỂN KHAI: {', '.join(active)}" if active else " · không có đợt nào đang triển khai")
           + f" · blog Search Central: {len(new_p)} tin mới"
           + ("" if daily else " · chưa có GSC theo ngày nên chưa đo được ảnh hưởng (nhập file Ngày ở B10)"))
    log(msg)
    return {"ok": True, "message": msg}


def algo_auto_refresh():
    """Tự lấy lại nếu lần trước đã quá 24 giờ (chạy nền khi mở app)."""
    try:
        last = json.loads(ALGO_STATE_F().read_text(encoding="utf-8")).get("at", 0) if ALGO_STATE_F().exists() else 0
        if now_ms() - last > 24 * 3600 * 1000:
            algo_refresh()
    except Exception as e:
        print("Bỏ qua tự cập nhật thuật toán Google:", e)


def policy_check():
    """Chấm rủi ro theo chính sách spam của Google từ dữ liệu đã có trong app; mục không đo được giữ nguyên để kiểm tay."""
    t = _tname("chinhsach")
    if not STORE.list(t):
        STORE.create_many(t, AL.policy_seed())
    rows = {r["fields"].get("Mã"): r for r in STORE.list(t)}
    loi = [r["fields"] for r in STORE.list(_tname("sualoi"))]
    open_ = lambda kind: [f for f in loi if f.get("Loại lỗi") == kind and f.get("Trạng thái") in FX.OPEN]
    res = {}
    if loi:
        x = open_("Thiếu trải nghiệm")
        res["scaled-content"] = ("Có rủi ro" if x else "An toàn",
                                 f"{len(x)} bài nghi thiếu trải nghiệm thật còn mở (B5 · Sửa lỗi từng trang)" if x else "Không còn bài nghi thiếu trải nghiệm")
        x = open_("Trùng từ khóa")
        res["doorways"] = ("Có rủi ro" if x else "An toàn", f"{len(x)} cụm bài trùng từ khoá chưa xử lý" if x else "Không còn cụm trùng")
        x = open_("Đổi năm giả")
        res["fake-freshness"] = ("Có rủi ro" if x else "An toàn", f"{len(x)} bài chỉ đổi năm trên tiêu đề còn chưa sửa" if x else "Đã sửa hết")
        x = open_("Thương mại")
        if x:
            res["thin-affiliate-pages"] = ("Chưa kiểm", f"{len(x)} bài mật độ link đặt tour/CTA cao — chỉ là nghi vấn (báo cáo kiểm chứng: phần lớn không đúng), đọc lại rồi chọn trạng thái")
    geo = [r["fields"].get("Chấm GEO") or "" for r in STORE.list(_tname("trang")) if r["fields"].get("Chấm GEO")]
    if geo:
        fail20 = sum(1 for g in geo if re.search(r"^❌ #20", g, re.M))
        cur = res.get("scaled-content")
        extra = f" · GEO #20: {fail20}/{len(geo)} bài đã chấm chưa có thông tin riêng Rooty"
        res["scaled-content"] = (("Có rủi ro" if (fail20 / len(geo) > 0.3 or (cur and cur[0] == "Có rủi ro")) else (cur[0] if cur else "An toàn")),
                                 (cur[1] if cur else "") + extra)
    links = [r["fields"] for r in STORE.list(_tname("lienket")) if r["fields"].get("Loại") != "Nội bộ"]
    if links:
        paid = [f for f in links if (f.get("Chi phí") or 0) > 0 and f.get("Thuộc tính") == "Dofollow"]
        res["link-spam"] = ("Có rủi ro" if paid else "An toàn",
                            f"{len(paid)} backlink trả tiền đang dofollow (phải gắn rel=sponsored/nofollow)" if paid else f"{len(links)} backlink, không có link trả tiền dofollow")
    now = now_ms()
    ups = {rows[c]["record_id"]: {"Trạng thái": st, "Kết quả tự kiểm": txt, "Lần kiểm": now} for c, (st, txt) in res.items() if c in rows}
    if ups:
        STORE.update_many(t, ups)
    bad = sum(1 for st, _ in res.values() if st in ("Có rủi ro", "Vi phạm — cần sửa"))
    return {"ok": True, "message": f"Tự kiểm {len(ups)} chính sách từ dữ liệu app: {bad} có rủi ro/vi phạm · {len(rows) - len(ups)} mục kiểm tay"}


def algo_summary():
    last = json.loads(ALGO_STATE_F().read_text(encoding="utf-8")) if ALGO_STATE_F().exists() else {}
    ups = [r["fields"] for r in STORE.list(_tname("thuattoan"))]
    return {"last": last.get("at"), "active": [u["Tên đợt"] for u in ups if u.get("Trạng thái") == "Đang triển khai"],
            "unreviewed": sum(1 for u in ups if u.get("Đã review") != "Đã" and u.get("Loại") in ("Core update", "Spam update")),
            "unread": sum(1 for r in STORE.list(_tname("tinseo")) if r["fields"].get("Đã đọc") != "Đã" and r["fields"].get("Mức liên quan") == "Cao"),
            "hasDaily": DAILY_FILE_F().exists()}



# ------------------------------------------------------------------ Kiểm nhiều website / nhiều trang cùng lúc
from concurrent.futures import ThreadPoolExecutor  # noqa: E402

TECH_NAMES = {c: m for c, m, *_ in TB.TECH_CHECKLIST}


def _norm_line(s):
    s = (s or "").strip().strip(",;")
    if not s or s.startswith("#"):
        return None
    if not re.match(r"^https?://", s, re.I):
        s = "https://" + s
    p = urllib.parse.urlsplit(s)
    if not p.netloc or "." not in p.netloc:
        return None
    path = p.path if p.path not in ("", "/") else ""
    return f"{p.scheme.lower()}://{p.netloc.lower()}{path}" + (f"?{p.query}" if p.query and path else "")


def _check_one(target):
    """Cả site (chỉ tên miền) → 34 mục kỹ thuật/UX/onsite/entity như B5. Một trang (có đường dẫn) → chấm GEO + onpage."""
    path = urllib.parse.urlsplit(target).path
    if not path or path == "/":
        R = techcheck.check_site(target, ENV.get("PAGESPEED_API_KEY"))
        R.update(techcheck.check_extra(target, [], ENV.get("PAGESPEED_API_KEY")))
        ok = [c for c, v in R.items() if v[0] == "Đạt"]
        bad = [c for c, v in R.items() if v[0] == "Chưa đạt"]
        skip = [c for c, v in R.items() if v[0] not in ("Đạt", "Chưa đạt")]
        score = round(len(ok) / max(len(ok) + len(bad), 1) * 100)
        lv = {c: lvl for c, _, _, _, lvl, *_ in TB.TECH_CHECKLIST}
        bad.sort(key=lambda c: {"🔴 Cao": 0, "🟡 Vừa": 1}.get(lv.get(c), 2))
        fix = "\n".join(f"{lv.get(c, '')} {c} {TECH_NAMES.get(c, c)} — {str(R[c][1])[:160]}" for c in bad)
        detail = "\n".join(f"{'✅' if v[0] == 'Đạt' else '❌' if v[0] == 'Chưa đạt' else '·'} {c} {TECH_NAMES.get(c, c)} — {str(v[1])[:200]}"
                           for c, v in sorted(R.items()))
        return {"Loại kiểm": "Toàn site", "Điểm %": score, "Đạt": len(ok), "Chưa đạt": len(bad), "Chưa kiểm": len(skip),
                "Lỗi cần sửa": fix or "Không có lỗi trong các mục kiểm tự động", "Chi tiết": detail}
    res = GEO.check(target, "", "", brand=site_brand(), forbid=site_forbid())
    if res.get("error"):
        raise StoreError(res["error"])
    op = OP.deep(target, None)
    bad = [c for c in res["checks"] if c["ok"] is False]
    fix = "\n".join(f"{'🔒' if c['gate'] else '•'} GEO #{c['no']} {c['name'][:90]} — {c['detail'][:140]}" for c in bad)
    if not op.get("error"):
        fix += ("\n" if fix else "") + "\n".join("• Onpage: " + l.strip()[2:] for l in (op.get("detail") or "").splitlines() if l.strip().startswith("❌"))[:1500]
    n_ok = res["passed"] + (sum(1 for l in (op.get("detail") or "").splitlines() if l.strip().startswith("✅")) if not op.get("error") else 0)
    n_bad = len(bad) + (sum(1 for l in (op.get("detail") or "").splitlines() if l.strip().startswith("❌")) if not op.get("error") else 0)
    return {"Loại kiểm": "Một trang", "Điểm %": round(n_ok / max(n_ok + n_bad, 1) * 100), "Đạt": n_ok, "Chưa đạt": n_bad,
            "Chưa kiểm": sum(1 for c in res["checks"] if c["ok"] is None),
            "Lỗi cần sửa": fix or "Không có lỗi trong các mục kiểm tự động",
            "Chi tiết": GEO.render(res) + ("\n\n— Onpage —\n" + op["detail"] if not op.get("error") else "")}


def multi_check(body):
    b = body or {}
    if b.get("__invalid__"):
        raise StoreError("Dữ liệu gửi lên không phải JSON hợp lệ")
    t = _tname("kiemweb")
    have = {r["fields"].get("Website"): r for r in STORE.list(t)}
    ids = set(b.get("ids") or [])
    targets = []
    for line in re.split(r"[\s,;]+", b.get("text") or ""):
        x = _norm_line(line)
        if x and x not in targets:
            targets.append(x)
    targets += [r["fields"]["Website"] for r in have.values() if r["record_id"] in ids and r["fields"]["Website"] not in targets]
    if not targets:
        raise StoreError("Dán danh sách website (mỗi dòng một tên miền, VD rootytrip.com) hoặc link từng trang")
    if len(targets) > 50:
        raise StoreError(f"{len(targets)} địa chỉ — tối đa 50 mỗi lần")
    group = (b.get("group") or "").strip()
    new = [{"Website": x, "Nhóm": group, "Trạng thái": "Đang chờ"} for x in targets if x not in have]
    if new:
        STORE.create_many(t, new)
    have = {r["fields"].get("Website"): r for r in STORE.list(t)}
    STORE.update_many(t, {have[x]["record_id"]: {"Trạng thái": "Đang chờ", **({"Nhóm": group} if group else {})} for x in targets})

    def job(say):
        done = [0]
        errs = []

        def one(x):
            rid = have[x]["record_id"]
            STORE.update(t, rid, {"Trạng thái": "Đang kiểm"})
            try:
                ch = _check_one(x)
                ch.update({"Trạng thái": "Xong", "Lần kiểm": now_ms()})
            except Exception as e:
                ch = {"Trạng thái": "Lỗi", "Lần kiểm": now_ms(), "Lỗi cần sửa": f"Không kiểm được: {e}"}
                errs.append(x)
            STORE.update(t, rid, ch)
            done[0] += 1
            say(f"[{done[0]}/{len(targets)}] xong {x}" + (f" · {ch.get('Điểm %')}%" if ch.get("Điểm %") is not None else " · lỗi"))
        with ThreadPoolExecutor(max_workers=4) as ex:
            list(ex.map(in_site(one), targets))
        return f"Kiểm xong {len(targets) - len(errs)}/{len(targets)} địa chỉ" + (f" · không kiểm được: {', '.join(errs[:5])}" if errs else "")
    return run_job("kiemweb", job)



# ------------------------------------------------------------------ Chẩn đoán rớt top (1 câu → 4 bước)
import blogscan as BS  # noqa: E402
import chandoan as CD  # noqa: E402

def CD_LAST_F():
    return du_lieu("chandoan-last.json")


def chandoan_run(body):
    b = body or {}
    if b.get("__invalid__"):
        raise StoreError("Dữ liệu gửi lên không phải JSON hợp lệ")
    site = (_norm_line(b.get("site") or "") or site_url()).rstrip("/")
    own = urllib.parse.urlsplit(site).netloc.replace("www.", "") == urllib.parse.urlsplit(site_url()).netloc.replace("www.", "")

    def job(say):
        say("① Đọc số liệu GSC theo ngày…")
        daily = json.loads(DAILY_FILE_F().read_text(encoding="utf-8")) if (own and DAILY_FILE_F().exists()) else []
        tr = CD.trend(daily)
        say("② Lấy các đợt cập nhật thuật toán từ Google Search Status…")
        try:
            updates = AL.fetch_updates()
        except Exception:
            updates = [{"name": f.get("Tên đợt"), "kind": f.get("Loại"), "begin": time.strftime("%Y-%m-%d", time.localtime(f["Bắt đầu"] / 1000)) if f.get("Bắt đầu") else "",
                        "end": time.strftime("%Y-%m-%d", time.localtime(f["Kết thúc"] / 1000)) if f.get("Kết thúc") else ""}
                       for f in (r["fields"] for r in STORE.list(_tname("thuattoan")))]
        hits = CD.overlap(tr.get("start"), updates)
        say("③ Quét toàn bộ bài blog…")
        prods = [FX.norm_path(r["fields"].get("URL") or "") for r in STORE.list(_tname("trang"))
                 if r["fields"].get("Loại trang") in ("Trang tour/sản phẩm", "Danh mục")] if own else []
        items, overview, st = BS.scan(site, prods, say=say)
        if not st["posts"]:
            raise StoreError(f"Không đọc được bài viết qua {site}/wp-json/wp/v2/posts (site không phải WordPress hoặc đã tắt REST API)")
        conf = {k: v[0] for k, v in BS.KINDS.items()}
        loi_msg = ""
        geo = None
        policy = []
        if own:
            say("Nạp kết quả vào B5 · Sửa lỗi từng trang…")
            loi_msg = loi_apply(items, overview, f"Quét tự động {time.strftime('%d/%m/%Y')}",
                                close_kinds={k for k, v in BS.KINDS.items() if v[0] == "ĐÃ KIỂM" and k not in ("Đa ngôn ngữ", "Tác giả")})["message"]
            policy_check()
            policy = [(r["fields"].get("Chính sách"), r["fields"].get("Trạng thái")) for r in STORE.list(_tname("chinhsach"))
                      if r["fields"].get("Trạng thái") in ("Có rủi ro", "Vi phạm — cần sửa")]
            pages = [r["fields"] for r in STORE.list(_tname("trang")) if r["fields"].get("Điểm GEO") is not None]
            if pages:
                crit = _page_crit([f.get("Chấm GEO") for f in pages])
                weak = sorted(crit.items(), key=lambda kv: kv[1][0] / kv[1][1])[:3]
                geo = {"pages": len(pages), "avg": round(sum(f["Điểm GEO"] for f in pages) / len(pages)),
                       "gate": sum(1 for f in pages if f.get("Qua cửa chặn GEO") == "Đạt"),
                       "weak": ", ".join(f"#{n} ({a}/{t} đạt)" for n, (a, t) in weak)}
        ranked = CD.rank(st["counts"], conf, hits)
        md = CD.report(site, tr, updates, hits, st, conf, ranked, geo, policy)
        host = urllib.parse.urlsplit(site).netloc.replace("www.", "")
        out = ROOT / "reports" / f"chan-doan-rot-top-{host}-{time.strftime('%Y-%m-%d')}.md"
        out.write_text(md, encoding="utf-8")
        CD_LAST_F().parent.mkdir(parents=True, exist_ok=True)
        CD_LAST_F().write_text(json.dumps({"md": md, "at": now_ms(), "site": site, "file": str(out.relative_to(ROOT)), "counts": st["counts"]},
                                      ensure_ascii=False), encoding="utf-8")
        top = ", ".join(f"{r['kind']} {r['count']}" for r in ranked[:3])
        return (f"Chẩn đoán xong {site}: {st['posts']} bài · " + ("RỚT từ " + tr["start"] if tr.get("drop") else ("chưa có GSC" if not tr["ok"] else "không thấy rớt mạnh"))
                + (f" · trùng {', '.join(u['name'] for u in hits)}" if hits else "") + f" · ưu tiên: {top}"
                + (f" · {loi_msg}" if loi_msg else "") + f" · báo cáo: {out.relative_to(ROOT)}")
    return run_job("chandoan", job)


def chandoan_last():
    return json.loads(CD_LAST_F().read_text(encoding="utf-8")) if CD_LAST_F().exists() else {}



# ------------------------------------------------------------------ Giá & dữ kiện (giá gốc + lịch sử đổi giá + dò bài ghi giá cũ)
import factbook as FB  # noqa: E402


def _hist_line(old, new):
    return f"{time.strftime('%d/%m/%Y')}: {old or '—'} → {new}"


def gia_on_update(rid, f):
    """Đổi «Giá trị» → lưu giá cũ + thêm dòng lịch sử + nhắc dò lại bài."""
    if "Giá trị" not in f:
        return f
    cur = next((r["fields"] for r in STORE.list(_tname("giadukien")) if r["record_id"] == rid), {})
    old = (cur.get("Giá trị") or "").strip()
    new = str(f.get("Giá trị") or "").strip()
    if not old or old == new:
        return f
    out = dict(f)
    out["Giá cũ"] = old
    out["Lịch sử"] = ((cur.get("Lịch sử") or "") + "\n" + _hist_line(old, new)).strip()
    out.setdefault("Ngày kiểm", now_ms())
    out["Trạng thái"] = "Đã đổi — dò lại bài"
    return out


def gia_from_site():
    """Lấy giá từ trang sản phẩm của chính Rooty (schema Offer). Giá khác lần trước → ghi lịch sử đổi giá."""
    urls = [r["fields"]["URL"] for r in STORE.list(_tname("trang")) if r["fields"].get("Loại trang") == "Trang tour/sản phẩm" and r["fields"].get("URL")]
    if not urls:
        raise StoreError("Chưa có trang tour/sản phẩm trong bảng Trang đích — chạy crawl ở tab B5 trước")

    def job(say):
        t = _tname("giadukien")
        have = {(r["fields"].get("Nguồn") or "").rstrip("/"): r for r in STORE.list(t)}
        found = []
        with ThreadPoolExecutor(max_workers=6) as ex:
            for i, res in enumerate(ex.map(lambda u: FB.product_price(u, fetch, decode), urls), 1):
                if i % 10 == 0:
                    say(f"Đọc giá trang sản phẩm {i}/{len(urls)}")
                if res:
                    found.append(res)
        now = now_ms()
        new, ups, changed = [], {}, []
        for x in found:
            val = FB.fmt(x["price"])
            r = have.get(x["url"].rstrip("/"))
            if not r:
                new.append({"Dữ kiện": x["name"] or x["url"], "Loại": "Giá tour/combo/vé", "Sản phẩm / địa điểm": x["name"], "Giá trị": val,
                            "Nguồn": x["url"], "Nguồn từ": "Trang sản phẩm Rooty (schema Offer)", "Ngày kiểm": now, "Kiểm lại sau (ngày)": 30,
                            "Từ khoá tìm trong bài": FB.default_phrases(x["name"], x["url"]), "Trạng thái": "Đúng",
                            "Lịch sử": _hist_line("", val)})
            else:
                f = r["fields"]
                ch = {"Ngày kiểm": now}
                if FB.to_int(f.get("Giá trị")) != x["price"]:
                    ch.update({"Giá cũ": f.get("Giá trị"), "Giá trị": val, "Trạng thái": "Đã đổi — dò lại bài",
                               "Lịch sử": ((f.get("Lịch sử") or "") + "\n" + _hist_line(f.get("Giá trị"), val)).strip()})
                    changed.append(f"{f.get('Dữ kiện')}: {f.get('Giá trị')} → {val}")
                ups[r["record_id"]] = ch
        if new:
            STORE.create_many(t, new)
        if ups:
            STORE.update_many(t, ups)
        msg = f"Đọc {len(found)}/{len(urls)} trang sản phẩm có giá · thêm {len(new)} dữ kiện · " + (
            f"ĐỔI GIÁ {len(changed)}: " + "; ".join(changed[:5]) if changed else "không có giá nào đổi")
        log(msg)
        return msg
    return run_job("giasite", job)


def gia_usage(body):
    """Dò toàn bộ bài blog: bài nào nhắc dữ kiện này kèm giá, giá đó có khớp giá hiện tại không. Bài ghi khác → việc «Giá cũ» ở B5."""
    ids = set((body or {}).get("ids") or [])

    def job(say):
        t = _tname("giadukien")
        facts = [r for r in STORE.list(t) if (not ids or r["record_id"] in ids) and r["fields"].get("Trạng thái") != "Ngừng bán"]
        if not facts:
            return "Chưa có dữ kiện nào — bấm «Lấy giá từ trang sản phẩm» hoặc «+ Thêm»"
        say("Đọc toàn bộ bài blog…")
        posts = BS.fetch_posts(site_url(), say)
        for p in posts:
            p["text"] = BS.text_of(p["html"])
        now = now_ms()
        ups, items, total_wrong = {}, [], 0
        for i, r in enumerate(facts, 1):
            f = r["fields"]
            say(f"[{i}/{len(facts)}] dò «{(f.get('Dữ kiện') or '')[:50]}»")
            rows, n_wrong = FB.find_usage(f, posts)
            total_wrong += n_wrong
            lines = [f"{'✅' if x['ok'] else '❌'} {x['url']} — ghi «{x['written']}» — «{x['sentence']}»" for x in rows]
            ch = {"Bài đang dùng": "\n".join(lines[:60]) or "Không bài nào nhắc dữ kiện này kèm giá",
                  "Số bài ghi khác giá": n_wrong, "Lần dò bài": now}
            if f.get("Trạng thái") == "Đã đổi — dò lại bài":
                ch["Trạng thái"] = "Có bài cần sửa" if n_wrong else "Đúng"
            elif n_wrong:
                ch["Trạng thái"] = "Có bài cần sửa"
            ups[r["record_id"]] = ch
            seen = set()
            for x in rows:
                if x["ok"] or x["url"] in seen:
                    continue
                seen.add(x["url"])
                items.append({"type": "Giá cũ", "url": x["url"], "lang": "VI",
                              "detail": f"Dữ kiện: {f.get('Dữ kiện')} · Giá hiện tại: {f.get('Giá trị')} · Bài đang ghi: {x['written']} · "
                                        f"Câu: {x['sentence']} · Nguồn giá: {f.get('Nguồn') or '—'} · Kiểm ngày: {time.strftime('%d/%m/%Y', time.localtime((f.get('Ngày kiểm') or now) / 1000))}",
                              "note": "Bài ghi giá khác giá hiện tại trong bảng Giá & dữ kiện (có thể là giá cũ, hoặc giá gói/đối tượng khác — người xem lại)."})
        if ups:
            STORE.update_many(t, ups)
        merged = {}
        for it in items:   # một bài nhiều dữ kiện sai → gộp một dòng
            m = merged.setdefault(it["url"], dict(it))
            if m is not it and it["detail"] not in m["detail"]:
                m["detail"] += " ‖ " + it["detail"]
        items = list(merged.values())
        msg = f"Dò {len(posts)} bài cho {len(facts)} dữ kiện: {total_wrong} lượt bài ghi khác giá hiện tại"
        if items or not ids:
            msg += " · " + loi_apply(items, {"Giá cũ": {"ket_luan": "ĐÃ KIỂM"}}, f"Dò giá {time.strftime('%d/%m/%Y')}",
                                     close_kinds={"Giá cũ"} if not ids else set())["message"]
        log(msg)
        return msg
    return run_job("giausage", job)



# ------------------------------------------------------------------ Kế hoạch link cho một trang đích (silo kim tự tháp)
import linkplan as LP  # noqa: E402

def LP_LAST_F():
    return du_lieu("linkplan-last.json")


def _vi_texts(say):
    out, page = {}, 1
    while True:
        try:
            body, hd = BS._get(f"{site_url()}/wp-json/wp/v2/posts?per_page=100&page={page}&status=publish&_fields=link,content")
            data = json.loads(body)
        except Exception:
            break
        if not data:
            break
        for p in data:
            out[p["link"].rstrip("/") + "/"] = BS.text_of(p["content"]["rendered"])
        say(f"Đọc bài tiếng Việt: trang {page}")
        if page >= int(hd.get("X-WP-TotalPages") or hd.get("x-wp-totalpages") or 1):
            break
        page += 1
    return out


def linkplan_run(body):
    b = body or {}
    url = (b.get("url") or "").strip()
    kw = (b.get("keyword") or "").strip()
    if not url.startswith("http") or not kw:
        raise StoreError("Chọn trang đích và nhập từ khoá cần lên top")
    extra = [x.strip() for x in re.split(r"[,\n;]", b.get("terms") or "") if x.strip()]

    def job(say):
        edges = LB.load_edges(site_dir())
        if not edges:
            return "Chưa có bản đồ link nội bộ — chạy crawl ở tab B5 trước."
        pages = [r["fields"] for r in STORE.list(_tname("trang"))]
        kw_rows = [r["fields"] for r in STORE.list(_tname("tukhoa"))]
        texts = _vi_texts(say)
        t = url.rstrip("/") + "/"
        if t not in texts:
            texts[t] = LB.page_text(t)
        say("Dựng kim tự tháp & tìm câu đặt link…")
        plan = LP.build(t, kw, pages, edges, kw_rows, texts, extra)
        plan["at"] = now_ms()
        LP_LAST_F().parent.mkdir(parents=True, exist_ok=True)
        LP_LAST_F().write_text(json.dumps(plan, ensure_ascii=False), encoding="utf-8")
        have = {(r["fields"].get("Từ URL"), r["fields"].get("Đến URL")) for r in STORE.list(_tname("lienket"))}
        recs = [{"Anchor": L["anchor"], "Loại": "Nội bộ", "Chiến lược": "Liên kết nội bộ", "Từ URL": L["from"], "Đến URL": L["to"],
                 "Thuộc tính": "Dofollow", "Vị trí đặt": "Trong nội dung", "Trạng thái": "Kế hoạch", "Câu gắn link": L.get("sentence", ""),
                 "Ghi chú": f"Kế hoạch silo «{kw}» · {L['role']} · anchor {L['kind']} · {L['why']}"}
                for L in plan["links"] if not L["has"] and (L["from"], L["to"]) not in have]
        if recs:
            STORE.create_many(_tname("lienket"), recs)
        miss = sum(1 for L in plan["links"] if not L["has"])
        return (f"Kế hoạch «{kw}»: {len(plan['satellites'])} bài vệ tinh · trụ: {(plan['pillar'] or {}).get('url', 'chưa có')} · "
                f"{len(plan['links'])} link cần có, {len(plan['links']) - miss} đã có, thêm {len(recs)} việc vào bảng Liên kết · "
                f"link vào hiện tại: {plan['inbound_content']} trong nội dung, {plan['generic']} anchor chung chung")
    return run_job("linkplan", job)


def linkplan_last():
    return json.loads(LP_LAST_F().read_text(encoding="utf-8")) if LP_LAST_F().exists() else {}



# ------------------------------------------------------------------ Chuyển dữ liệu demo (máy) → Lark Base
def migrate_to_lark():
    if STORE.mode != "lark":
        raise StoreError("Chưa nối Lark — điền LARK_APP_ID, LARK_APP_SECRET, LARK_BASE_TOKEN vào .env rồi chạy lại server")
    src = APP_DIR / "demo-data.json"
    if not src.exists():
        raise StoreError("Không có file dữ liệu trên máy (app/demo-data.json) để chuyển")
    data = json.loads(src.read_text(encoding="utf-8"))

    def job(say):
        STORE.setup()
        done, skipped, total = [], [], 0
        for name, fields in SCHEMA.items():
            rows = data.get(name) or []
            if not rows:
                continue
            if STORE.list(name):
                skipped.append(name)      # bảng trên Lark đã có dữ liệu → không ghi đè, không nhân đôi
                continue
            names = {f[0] for f in fields}
            recs = [{k: v for k, v in (r.get("fields") or {}).items() if k in names} for r in rows]
            recs = [r for r in recs if r]
            say(f"Chuyển «{name}»: {len(recs)} dòng…")
            STORE.create_many(name, recs)
            done.append(f"{name} {len(recs)}")
            total += len(recs)
        msg = f"Đã chuyển {total} dòng lên Lark ({len(done)} bảng)" + (f" · bỏ qua {len(skipped)} bảng đã có dữ liệu trên Lark: {', '.join(skipped)}" if skipped else "")
        log(msg)
        return msg
    return run_job("migrate", job)


# ------------------------------------------------------------------ Bước 10 · Review
import review as RV  # noqa: E402

def DAILY_FILE_F():
    return du_lieu("gsc-daily.json")


def _page_top_queries(data, c, site, top=5):
    """Truy vấn × Trang → mỗi trang ghi 5 từ khoá GSC nhiều hiển thị nhất (kèm vị trí) vào cột «Từ khoá GSC»
    của bảng Trang đích — để biết sửa trang nào thì đẩy được từ khoá nào."""
    STORE.setup()  # bảo đảm có cột «Từ khoá GSC» (chỉ thêm cột còn thiếu)
    by = {}
    for r in data:
        if max(c["query"], c["page"]) >= len(r):
            continue
        q, im = (r[c["query"]] or "").strip(), RV.num(r[c["impr"]]) if c["impr"] >= 0 else 0
        pos = RV.num(r[c["pos"]], True) if c["pos"] >= 0 else None
        if q and im:
            by.setdefault(RV.norm_url(r[c["page"]], site), []).append((im, q, pos))
    idx = {RV.norm_url(r["fields"].get("URL"), site): r for r in STORE.list(_tname("trang"))}
    ups = {}
    for u, qs in by.items():
        if u in idx:
            qs.sort(reverse=True)
            so = lambda n: f"{int(n):,}".replace(",", ".")
            ups[idx[u]["record_id"]] = {"Từ khoá GSC": " · ".join(
                (f"{q} (vị trí {pos:g} – {so(im)} hiển thị)".replace(f"{pos:g} –", f"{pos:g}".replace(".", ",") + " –") if pos else f"{q} ({so(im)} hiển thị)")
                for im, q, pos in qs[:top])}
    if ups:
        STORE.update_many(_tname("trang"), ups)
    return f"Từ khoá GSC chính: ghi cho {len(ups)} trang"


def review_import_zip(body):
    """File .zip xuất từ GSC (Hiệu suất hoặc AI tạo sinh): nhập từng CSV nhận ra được, bỏ qua Quốc gia/Thiết bị/Bộ lọc."""
    import base64, csv, io, zipfile
    try:
        zf = zipfile.ZipFile(io.BytesIO(base64.b64decode(body.get("zip") or "")))
    except (ValueError, zipfile.BadZipFile):
        raise StoreError("File .zip không đọc được — tải lại từ Search Console (Xuất → Tải xuống CSV).")
    msgs, kinds = [], []
    for n in zf.namelist():
        if not n.lower().endswith(".csv"):
            continue
        rows = list(csv.reader(io.StringIO(zf.read(n).decode("utf-8-sig", "replace"))))
        try:
            r = review_import({"rows": rows, "name": body.get("name") or n, "period": body.get("period") or ""})
        except StoreError:
            continue  # file phụ không dùng
        msgs.append(r["message"])
        kinds.append(r["kind"])
    if not msgs:
        raise StoreError("Trong file .zip không có bảng nào nhận ra được (cần Ngày / Trang / Truy vấn).")
    return {"ok": True, "kind": ",".join(kinds), "message": " · ".join(msgs)}


def review_import(body):
    if (body or {}).get("zip"):
        return review_import_zip(body)
    rows = [r for r in (body or {}).get("rows") or [] if r and not str(r[0]).lstrip().startswith("#")]
    name = (body or {}).get("name") or "file"
    period = (body or {}).get("period") or ""
    hi, kind, c = -1, "unknown", {}
    for i, r in enumerate(rows[:15]):
        k, cc = RV.detect(r)
        if k != "unknown":
            hi, kind, c = i, k, cc
            break
    if hi < 0:
        raise StoreError("Không nhận ra file. Hỗ trợ: GSC (Ngày / Trang / Truy vấn / Truy vấn × Trang) và GA4 (Trang đích có cột Phiên).")
    data = rows[hi + 1:]
    stamp = time.strftime("%d/%m/%Y")
    site = site_url()
    if kind == "gsc_dates":
        months, daily = RV.months_from_dates(data, c)
        DAILY_FILE_F().parent.mkdir(parents=True, exist_ok=True)
        DAILY_FILE_F().write_text(json.dumps(daily), encoding="utf-8")
        have = {r["fields"].get("Tháng"): r for r in STORE.list(_tname("danhgia"))}
        new, ups = [], {}
        for m, v in months.items():
            v = {k: x for k, x in v.items() if x is not None}
            v["Nguồn số liệu"] = f"GSC {name} ({stamp})"
            if m in have:
                ups[have[m]["record_id"]] = v
            else:
                new.append({"Tháng": m, **v})
        if new:
            STORE.create_many(_tname("danhgia"), new)
        if ups:
            STORE.update_many(_tname("danhgia"), ups)
        msg = f"GSC theo ngày: {len(daily)} ngày → {len(months)} tháng (thêm {len(new)}, cập nhật {len(ups)})"
    elif kind == "gsc_ai_dates":
        STORE.setup()  # bảo đảm có trường "Hiển thị AI Google" (chỉ thêm trường còn thiếu)
        by = {}
        for r in data:
            d = RV.parse_date(r[c["date"]]) if c["date"] < len(r) else None
            if d:
                by[d[:7]] = by.get(d[:7], 0) + (RV.num(r[c["impr"]]) or 0)
        _month_upsert({m: {"Hiển thị AI Google": int(v)} for m, v in by.items()}, "GSC AI tạo sinh")
        msg = f"GSC AI tạo sinh theo ngày: {len(data)} ngày → {len(by)} tháng ({min(by) if by else '—'} → {max(by) if by else '—'})"
    elif kind == "gsc_ai_pages":
        STORE.setup()
        idx = {RV.norm_url(r["fields"].get("URL"), site): r for r in STORE.list(_tname("trang"))}
        ups, miss = {}, 0
        for r in data:
            rec = idx.get(RV.norm_url(r[c["page"]], site)) if c["page"] < len(r) else None
            if not rec:
                miss += 1
                continue
            ups[rec["record_id"]] = {"AI Google hiển thị": int(RV.num(r[c["impr"]]) or 0)}
        if ups:
            STORE.update_many(_tname("trang"), ups)
        msg = f"GSC AI tạo sinh theo trang: cập nhật {len(ups)} trang" + (f" · {miss} URL không có trong bảng Trang đích" if miss else "")
    elif kind in ("gsc_pages", "ga4_pages"):
        idx = {RV.norm_url(r["fields"].get("URL"), site): r for r in STORE.list(_tname("trang"))}
        ups, miss = {}, 0
        for r in data:
            if c["page"] >= len(r):
                continue
            rec = idx.get(RV.norm_url(r[c["page"]], site))
            if not rec:
                miss += 1
                continue
            if kind == "gsc_pages":
                v = {"GSC lượt nhấp": RV.num(r[c["clicks"]]) if c["clicks"] >= 0 else None,
                     "GSC hiển thị": RV.num(r[c["impr"]]) if c["impr"] >= 0 else None,
                     "GSC CTR %": RV.num(r[c["ctr"]], True) if c["ctr"] >= 0 else None,
                     "GSC vị trí": RV.num(r[c["pos"]], True) if c["pos"] >= 0 else None}
            else:
                eng = RV.num(r[c["eng"]], True) if c["eng"] >= 0 else None
                if eng is not None and eng <= 1:
                    eng = round(eng * 100, 1)
                v = {"GA4 phiên": RV.num(r[c["sessions"]]), "GA4 tương tác %": eng,
                     "GA4 chuyển đổi": RV.num(r[c["conv"]]) if c["conv"] >= 0 else None}
            v = {k: (int(x) if k in ("GSC lượt nhấp", "GSC hiển thị", "GA4 phiên", "GA4 chuyển đổi") and x is not None else x) for k, x in v.items() if x is not None}
            v["Kỳ số liệu"] = (period + " · " if period else "") + f"{name} ({stamp})"
            ups[rec["record_id"]] = {**ups.get(rec["record_id"], {}), **v}
        if ups:
            STORE.update_many(_tname("trang"), ups)
        msg = f"{'GSC' if kind == 'gsc_pages' else 'GA4'} theo trang: cập nhật {len(ups)} trang" + (f" · {miss} URL không có trong bảng Trang đích (chạy crawl để thêm)" if miss else "")
        if kind == "gsc_pages" and ups:  # có số GSC theo trang mới → tự ghi mốc trước/sau cho Sửa lỗi + Nhật ký thay đổi
            msg += " · Sửa lỗi — " + loi_measure()["message"] + " · Nhật ký — " + review_remeasure()["message"]
    elif kind == "gsc_queries":
        have = {(r["fields"].get("Từ khoá") or "").strip().lower(): r for r in STORE.list(_tname("tukhoa"))}
        ups, new = {}, []
        for r in data:
            q = (r[c["query"]] or "").strip().lower()
            if not q:
                continue
            v = {"Lượt nhấp": RV.num(r[c["clicks"]]) if c["clicks"] >= 0 else None, "Hiển thị": RV.num(r[c["impr"]]) if c["impr"] >= 0 else None,
                 "Vị trí": RV.num(r[c["pos"]], True) if c["pos"] >= 0 else None}
            v = {k: (int(x) if k != "Vị trí" else x) for k, x in v.items() if x is not None}
            if q in have:
                ups[have[q]["record_id"]] = v
            elif (v.get("Hiển thị") or 0) >= 10:  # bỏ truy vấn đuôi dài vài lượt hiển thị
                it = KW.guess_intent(q)
                new.append({"Từ khoá": q, **v, "Nguồn": "Search Console", "Ý định": it, "Giai đoạn": KW.INTENT_STAGE[it], "Trạng thái": "Mới"})
        room = max(0, 19900 - len(have))  # bảng Lark tối đa 20.000 dòng
        new.sort(key=lambda f: -(f.get("Hiển thị") or 0))
        full = len(new) - room if len(new) > room else 0
        new = new[:room]
        if ups:
            STORE.update_many(_tname("tukhoa"), ups)
        if new:
            STORE.create_many(_tname("tukhoa"), new)
        msg = f"GSC truy vấn: cập nhật thứ hạng {len(ups)} từ khoá, thêm {len(new)} từ khoá mới (≥ 10 hiển thị)" + (
            f" · bảng Từ khoá sắp đầy 20.000 dòng, bỏ qua {full} từ khoá — dọn bớt từ khoá cũ không dùng" if full else "")
    else:  # gsc_query_page
        found = RV.cannibalization(data, c, site)
        have = {r["fields"].get("Từ khoá"): r for r in STORE.list(_tname("cannib"))}
        new, ups = [], {}
        for f in found:
            if f["Từ khoá"] in have:
                ups[have[f["Từ khoá"]]["record_id"]] = {k: v for k, v in f.items() if k != "Từ khoá"}
            else:
                new.append({**f, "Trạng thái": "Mới"})
        if new:
            STORE.create_many(_tname("cannib"), new)
        if ups:
            STORE.update_many(_tname("cannib"), ups)
        msg = f"Xung đột từ khoá: {len(found)} từ khoá có ≥ 2 trang Rooty cùng cạnh tranh (thêm {len(new)}, cập nhật {len(ups)})"
        msg += " · " + _page_top_queries(data, c, site)
    log("Nhập số liệu: " + msg)
    return {"ok": True, "kind": kind, "message": msg}


import googleapi as GAPI  # noqa: E402


def google_ready():
    """Đủ cấu hình .env để lấy số qua API chưa → (gsc?, ga4?)"""
    key = ENV.get("GOOGLE_SA_JSON") or ENV.get("GOOGLE_SA_KEY")
    return bool(key and cur_site()["gsc"]), bool(key and cur_site()["ga4"])


def _month_upsert(by_month, src):
    """Ghi {"2026-10": {cột: giá trị}} vào bảng Đánh giá tháng (theo cột Tháng), giữ cột khác nguyên."""
    have = {r["fields"].get("Tháng"): r for r in STORE.list(_tname("danhgia"))}
    new, ups = [], {}
    for m, v in sorted(by_month.items()):
        v = {k: x for k, x in v.items() if x is not None}
        if m in have:
            old = have[m]["fields"].get("Nguồn số liệu") or ""
            ups[have[m]["record_id"]] = {**v, "Nguồn số liệu": old if src in old else (old + " · " if old else "") + src}
        else:
            new.append({"Tháng": m, **v, "Nguồn số liệu": src})
    if new:
        STORE.create_many(_tname("danhgia"), new)
    if ups:
        STORE.update_many(_tname("danhgia"), ups)
    return f"{src} theo tháng: thêm {len(new)}, cập nhật {len(ups)} tháng"


SALES_KINDS = ("Form đặt dịch vụ", "Form tư vấn", "Đơn đặt online", "Email khách trực tiếp")  # bỏ Email đại lý B2B, Đơn thanh toán lỗi


def sales_leads():
    """Đếm khách đăng ký qua sales@rootytrip.com theo tháng từ bảng «Mail khách sales@ — T…» của chị (chỉ đọc)."""
    if STORE.mode != "lark":
        return "Mail sales@: chỉ có khi nối Lark"
    names = [n for n in STORE._list_tables() if n.startswith("Mail khách sales@") and "So sánh" not in n]
    if not names:
        return "Mail sales@: không thấy bảng «Mail khách sales@ — …» trong Base"
    cnt, vn = {}, {}
    for r in STORE.list(names[0]):
        f = r["fields"]
        kind, ts, nhom = f.get("Nguồn"), f.get("Ngày gửi"), f.get("Khách Việt / nước ngoài")
        kind = kind[0] if isinstance(kind, list) else kind
        nhom = nhom[0] if isinstance(nhom, list) else nhom
        if kind not in SALES_KINDS or not ts:
            continue
        m = time.strftime("%Y-%m", time.localtime(int(ts) / 1000))
        cnt.setdefault(m, {k: 0 for k in SALES_KINDS})[kind] += 1
        vn.setdefault(m, {"Việt Nam": 0, "Nước ngoài": 0})
        if nhom in vn[m]:
            vn[m][nhom] += 1
    phien = {r["fields"].get("Tháng"): r["fields"].get("Phiên (mọi kênh)") for r in STORE.list(_tname("danhgia"))}
    by = {}
    for m, c in cnt.items():
        total = sum(c.values())
        by[m] = {"Khách đăng ký sales@": total, "Đặt dịch vụ / tư vấn / đơn online / email khách": " / ".join(str(c[k]) for k in SALES_KINDS),
                 "Khách Việt / nước ngoài (sales@)": f"Khách Việt {vn[m]['Việt Nam']} · nước ngoài {vn[m]['Nước ngoài']}" if any(vn[m].values()) else None,
                 "Tỷ lệ đăng ký %": round(total / phien[m] * 100, 2) if phien.get(m) else None}
    return _month_upsert(by, f"Mail sales@ ({names[0]})")


def sales_mail_summary():
    """Bảng «Mail khách sales@ — So sánh T…» (mỗi dòng một chỉ số, mỗi cột một tháng) cho trang Tổng quan (chỉ đọc).
    Bảng do việc thống kê mail sales@ cuối tháng ghi (thư mục thong-ke-mail-sales của chị Hân)."""
    if STORE.mode != "lark":
        return {"ok": False, "message": "Mail sales@: chỉ có khi nối Lark"}
    names = [n for n in STORE._list_tables() if n.startswith("Mail khách sales@") and "So sánh" in n]
    if not names:
        return {"ok": False, "message": "Không thấy bảng «Mail khách sales@ — So sánh …» trong Base của web này"}
    rows = {}
    for r in STORE.list(names[0]):
        f = r["fields"]
        name = f.get("Chỉ số")
        name = name[0]["text"] if isinstance(name, list) and name and isinstance(name[0], dict) else name
        if name:
            rows[str(name)] = {k: v for k, v in f.items() if k != "Chỉ số" and v is not None}
    months = sorted({int(m.group(1)) for v in rows.values() for k in v for m in [re.match(r"Tháng (\d+)$", k)] if m})
    year = next((k for v in rows.values() for k in v if k.startswith("Cả năm")), "")
    return {"ok": True, "table": names[0], "months": months, "year": year, "rows": rows}


def _google_token():
    key = ENV.get("GOOGLE_SA_JSON") or ENV["GOOGLE_SA_KEY"]  # nội dung JSON (Render) hoặc đường dẫn file (máy)
    if not key.lstrip().startswith("{") and not os.path.isabs(key):
        key = str(ROOT / key)
    return GAPI.access_token(key)


def ga4_auto_sync():
    """Phần GA4 của «Đồng bộ Google» (theo tháng, phiên từ AI, khách sales@) — không gọi GSC. Chạy mỗi ngày (ga4_auto_loop)."""
    _, ga4 = google_ready()
    if not ga4 or STORE.mode != "lark":
        return "bỏ qua: chưa cấu hình GA4 hoặc chưa nối Lark"
    token, _ = _google_token()
    STORE.setup()  # bảo đảm đủ cột của bảng Đánh giá tháng (chỉ thêm cột còn thiếu)
    return " · ".join([_month_upsert(GAPI.ga4_months(token, cur_site()["ga4"]), "GA4 API"),
                       _month_upsert(GAPI.ga4_ai_months(token, cur_site()["ga4"]), "GA4 AI"), sales_leads()])


def google_sync(body=None):
    gsc, ga4 = google_ready()
    body = body or {}
    days = max(1, min(int(body.get("days") or 28), 490))
    rng = {"days": days, "start": body.get("start") or None, "end": body.get("end") or None}
    for k in ("start", "end"):
        if rng[k] and not re.fullmatch(r"\d{4}-\d{2}-\d{2}", rng[k]):
            raise StoreError("Ngày phải dạng NNNN-TT-NN")
    if not (gsc or ga4):
        raise StoreError("Chưa cấu hình — điền GOOGLE_SA_KEY (hoặc GOOGLE_SA_JSON) và GSC_SITE / GA4_PROPERTY vào .env rồi chạy lại server (xem app/README.md)")

    def job(say):
        say("Đăng nhập Google bằng service account…")
        token, email = _google_token()
        done = []
        if gsc:
            say("Lấy Search Console: theo ngày (16 tháng), trang, truy vấn, truy vấn × trang (khoảng đã chọn)…")
            try:
                period, tables = GAPI.gsc_tables(token, cur_site()["gsc"], **rng)
            except GAPI.GoogleError as e:
                raise GAPI.GoogleError(f"{e} — kiểm GSC_SITE và đã thêm {email} vào Search Console chưa")
            for kind, rows in tables.items():
                say(f"Nạp {kind}: {len(rows) - 1} dòng")
                done.append(review_import({"rows": rows, "name": "GSC API", "period": period})["message"])
        if ga4:
            say("Lấy GA4: trang đích, kênh Organic Search (khoảng đã chọn)…")
            try:
                period, rows = GAPI.ga4_pages(token, cur_site()["ga4"], **rng)
            except GAPI.GoogleError as e:
                raise GAPI.GoogleError(f"{e} — kiểm GA4_PROPERTY và đã thêm {email} vào GA4 (quyền Người xem) chưa")
            done.append(review_import({"rows": rows, "name": "GA4 API organic", "period": period})["message"])
            say("Lấy GA4 theo tháng: phiên, người dùng mới/cũ, tương tác, tỷ lệ thoát, thời gian, chuyển đổi…")
            STORE.setup()  # bảo đảm có cột «Người dùng mới», «Người dùng cũ» (chỉ thêm cột còn thiếu)
            done.append(_month_upsert(GAPI.ga4_months(token, cur_site()["ga4"]), "GA4 API"))
            say("Lấy GA4: phiên từ trợ lý AI (ChatGPT, Gemini, Perplexity…) theo tháng…")
            done.append(_month_upsert(GAPI.ga4_ai_months(token, cur_site()["ga4"]), "GA4 AI"))
        say("Đếm khách đăng ký qua sales@ theo tháng…")
        done.append(sales_leads())
        return " · ".join(done)
    return run_job("google", job)


def review_classify():
    rows = [r for r in STORE.list(_tname("trang")) if r["fields"].get("Loại trang") != "Ngôn ngữ khác"]
    h1c = {}
    for r in rows:
        h = (r["fields"].get("H1") or "").strip().lower()
        if h:
            h1c[h] = h1c.get(h, 0) + 1
    dup = {h for h, n in h1c.items() if n > 1}
    ups, cnt = {}, {}
    for r in rows:
        d, why = RV.classify(r["fields"], dup)
        ups[r["record_id"]] = {"Đề xuất audit": d, "Lý do đề xuất": why}
        cnt[d] = cnt.get(d, 0) + 1
    STORE.update_many(_tname("trang"), ups)
    return {"ok": True, "message": "Content audit: " + " · ".join(f"{k} {v}" for k, v in sorted(cnt.items(), key=lambda x: -x[1]))}


def review_tasks():
    rows = [r["fields"] for r in STORE.list(_tname("trang"))
            if (r["fields"].get("Quyết định") or r["fields"].get("Đề xuất audit")) == "Cập nhật / viết lại"
            and r["fields"].get("Quyết định") != "Chưa quyết"]
    rows.sort(key=lambda f: -(f.get("GSC hiển thị") or 0))
    have = {(r["fields"].get("Link bài") or "").rstrip("/") for r in STORE.list(T_BAI)}
    made = 0
    for f in rows[:15]:
        if f["URL"].rstrip("/") in have:
            continue
        kw, _ = page_keyword(f)
        rec = api_create({"Từ khoá": kw or f.get("H1") or f.get("Tiêu đề") or f["URL"], "Slug": KW.slugify(urllib.parse.urlsplit(f["URL"]).path.strip("/").split("/")[-1] or "trang-chu"),
                          "Ghi chú": f"Cập nhật bài cũ (content audit B10): {f.get('Lý do đề xuất', '')}"})
        STORE.update(T_BAI, rec["record_id"], {"Link bài": f["URL"]})
        made += 1
    return {"ok": True, "message": f"Tạo {made} việc cập nhật bài cũ trong tab Content (ưu tiên trang nhiều hiển thị nhất)"}


def review_remeasure():
    pages = {RV.norm_url(r["fields"].get("URL"), site_url()): r["fields"] for r in STORE.list(_tname("trang"))}
    now = now_ms()
    ups, cnt = {}, {}
    for r in STORE.list(_tname("changelog")):
        f = r["fields"]
        p = pages.get(RV.norm_url(f.get("URL") or "", site_url()))
        if not p or p.get("GSC lượt nhấp") is None:
            continue
        ch = {}
        age_days = (now - (f.get("Ngày") or now)) / 864e5
        if f.get("Lượt nhấp trước") is None and age_days <= 7:
            ch = {"Lượt nhấp trước": p.get("GSC lượt nhấp"), "Vị trí trước": p.get("GSC vị trí"), "Kết quả": "Chờ đo"}
        elif f.get("Lượt nhấp trước") is not None and age_days >= 28:
            before, after = f["Lượt nhấp trước"] or 0, p.get("GSC lượt nhấp") or 0
            res = "Tốt lên" if after > before * 1.1 else ("Giảm" if after < before * 0.9 else "Không đổi")
            ch = {"Lượt nhấp sau": after, "Vị trí sau": p.get("GSC vị trí"), "Kết quả": res}
        # mốc giữa kỳ tuần 1, tuần 2 (chỉ ghi số, kết luận vẫn chốt ở tuần 4)
        elif f.get("Lượt nhấp trước") is not None and age_days >= 14 and f.get("Nhấp tuần 2") is None:
            ch = {"Nhấp tuần 2": p.get("GSC lượt nhấp"), "Vị trí tuần 2": p.get("GSC vị trí"), "Kết quả": "Chờ đo"}
        elif f.get("Lượt nhấp trước") is not None and age_days >= 7 and f.get("Nhấp tuần 1") is None:
            ch = {"Nhấp tuần 1": p.get("GSC lượt nhấp"), "Vị trí tuần 1": p.get("GSC vị trí"), "Kết quả": "Chờ đo"}
        if ch:
            ups[r["record_id"]] = ch
            k = ("tuần 2" if "Nhấp tuần 2" in ch else "tuần 1" if "Nhấp tuần 1" in ch else
                 "ghi «trước»" if "Lượt nhấp trước" in ch else ch["Kết quả"])
            cnt[k] = cnt.get(k, 0) + 1
    if ups:
        STORE.update_many(_tname("changelog"), ups)
    msg = ("Đo lại: " + " · ".join(f"{k} {v}" for k, v in cnt.items())) if cnt else \
        "Chưa có thay đổi nào đủ điều kiện đo (cần số liệu GSC theo trang; ghi «trước» trong 7 ngày đầu, mốc tuần 1, tuần 2, chốt kết quả từ tuần 4)"
    return {"ok": True, "message": msg + " · Thanh tra — " + review_inspect()["message"]}


INSPECT_RE = re.compile(r"^\s*(CÓ|KHÔNG|CO|KHONG)\s*:\s*(.+?)\s*$", re.I)


def _inspect_page(url, checks):
    """Chạy phép kiểm trên trang thật (không đăng nhập, bỏ cache). Trả (đạt?, chi tiết)."""
    sep = "&" if "?" in url else "?"
    status, body, headers, _ = fetch(f"{url}{sep}rooty_check={int(time.time())}")
    if status != 200:
        return False, f"Trang trả HTTP {status}"
    page = html.unescape(decode(body, headers))
    text = re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", page))
    bad = []
    for want, s in checks:
        s = html.unescape(s)
        found = s in page or s in text
        if want == "CÓ" and not found:
            bad.append(f"thiếu «{s}»")
        if want == "KHÔNG" and found:
            bad.append(f"vẫn còn «{s}»")
    return not bad, ("; ".join(bad) if bad else f"đạt {len(checks)}/{len(checks)} phép kiểm")


def review_inspect(body=None):
    """Thanh tra: việc AI/người báo «đã sửa» trên web phải qua phép kiểm máy chạy được trên trang thật.
    Mỗi dòng Nhật ký có ô «Phép kiểm» (mỗi dòng «CÓ: chuỗi» / «KHÔNG: chuỗi») → chạy lại mỗi lần bấm,
    ghi Đạt / Không đạt. Dòng không có phép kiểm được đánh dấu để bổ sung."""
    ups, cnt = {}, {}
    for r in STORE.list(_tname("changelog")):
        f = r["fields"]
        checks = []
        for line in str(f.get("Phép kiểm") or "").splitlines():
            m = INSPECT_RE.match(line)
            if m:
                checks.append(("CÓ" if m.group(1).upper() in ("CÓ", "CO") else "KHÔNG", m.group(2)))
        if not checks:
            if f.get("Thanh tra") != "Không có phép kiểm":
                ups[r["record_id"]] = {"Thanh tra": "Không có phép kiểm"}
            cnt["không có phép kiểm"] = cnt.get("không có phép kiểm", 0) + 1
            continue
        if not f.get("URL"):
            continue
        try:
            ok, detail = _inspect_page(f["URL"], checks)
        except Exception as e:  # mạng lỗi → ghi lại, lần sau chạy tiếp
            ok, detail = False, f"Không tải được trang: {e}"
        kq = "Đạt" if ok else "Không đạt"
        ups[r["record_id"]] = {"Thanh tra": kq, "Thanh tra lúc": now_ms(),
                               "Kết quả thanh tra": f"{time.strftime('%d/%m/%Y')} · {detail}"[:1000]}
        cnt[kq] = cnt.get(kq, 0) + 1
    if ups:
        STORE.update_many(_tname("changelog"), ups)
    return {"ok": True, "message": " · ".join(f"{k} {v}" for k, v in cnt.items()) or "chưa có dòng nào"}


def review_summary():
    daily = json.loads(DAILY_FILE_F().read_text(encoding="utf-8")) if DAILY_FILE_F().exists() else []
    return {"week": RV.week_alert(daily), "days": len(daily),
            "lastDay": daily[-1][0] if daily else None}


# ------------------------------------------------------------------ Bước 9 · Link building
import linkbuild as LB  # noqa: E402


def links_stats():
    edges = LB.load_edges(site_dir())
    if not edges:
        return {"ready": False, "message": "Chưa có bản đồ link nội bộ — bấm «Chạy crawl» ở tab B5 (crawl mới ghi thêm file .links.tsv)"}
    st = LB.internal_stats(edges)
    pages = {r["fields"].get("URL"): r["fields"] for r in STORE.list(_tname("trang"))}
    imp = [u for u, f in pages.items() if f.get("Loại trang") in ("Trang tour/sản phẩm", "Danh mục") or f.get("Vai trò silo") == "Pillar (trụ cột)"]
    weak_imp = sorted(((u, st["in_content"].get(u, 0)) for u in imp), key=lambda x: x[1])
    return {"ready": True, "total": st["total"], "content": st["content"], "menuFooter": st["menu_footer"], "zones": st["zones"],
            "generic": len(st["generic"]), "genericEx": [f"«{e['anchor']}» · {e['from']} → {e['to']}" for e in st["generic"][:8]],
            "empty": len(st["empty"]), "heavy": st["heavy"][:5],
            "weakImportant": [{"url": u, "n": n} for u, n in weak_imp[:12]],
            "weakImportantCount": sum(1 for _, n in weak_imp if n < 3), "importantCount": len(imp),
            "file": os.path.basename(LB.latest_links(site_dir()))}


def links_suggest(body):
    limit = int((body or {}).get("targets") or 25)

    def job(say):
        edges = LB.load_edges(site_dir())
        if not edges:
            return "Chưa có bản đồ link nội bộ — chạy crawl trước (tab B5)."
        existing = {(e["from"], e["to"]) for e in edges}
        in_content = LB.internal_stats(edges)["in_content"]
        trang = STORE.list(_tname("trang"))
        kw_rows = STORE.list(_tname("tukhoa"))
        tg = []
        for r in trang:
            f = r["fields"]
            if f.get("Loại trang") in ("Trang tour/sản phẩm", "Danh mục") or f.get("Vai trò silo") == "Pillar (trụ cột)":
                kw, _ = page_keyword(f, kw_rows)
                ph = LB.phrases_for({**f, "Từ khoá chính": kw or f.get("Từ khoá chính")})
                if ph:
                    tg.append({"url": f["URL"], "phrases": ph, "n": in_content.get(f["URL"], 0), "kw": bool(kw)})
        # cụm mà nhiều trang cùng có (VD "tour phú quốc trọn gói" của danh mục và của 1 tour 4N3Đ) → chỉ giao cho
        # trang có cụm đó là từ khoá chính, hoặc trang có URL ngắn nhất (thường là danh mục)
        owners: dict[str, list] = {}
        for t in tg:
            for p in t["phrases"]:
                owners.setdefault(p, []).append(t)
        for p, ts in owners.items():
            if len(ts) > 1:
                keep = min(ts, key=lambda t: (not t["kw"], len(t["url"])))
                for t in ts:
                    if t is not keep:
                        t["phrases"] = [x for x in t["phrases"] if x != p]
        tg = [t for t in tg if t["phrases"]]
        tg.sort(key=lambda t: t["n"])
        tg = tg[:limit]
        sources = [r["fields"]["URL"] for r in trang if r["fields"].get("Loại trang") == "Bài viết" and (r["fields"].get("Số từ") or 0) > 500]
        sources.sort(key=lambda u: -(in_content.get(u, 0)))
        say(f"{len(tg)} trang đích cần thêm link · {len(sources)} bài viết nguồn")
        sug = LB.suggest_internal(tg, sources, existing, say)
        have = {(r["fields"].get("Từ URL"), r["fields"].get("Đến URL")) for r in STORE.list(_tname("lienket"))}
        recs = [{"Anchor": s["anchor"], "Loại": "Nội bộ", "Chiến lược": "Liên kết nội bộ", "Từ URL": s["from"], "Đến URL": s["to"],
                 "Thuộc tính": "Dofollow", "Vị trí đặt": "Trong nội dung", "Trạng thái": "Kế hoạch", "Câu gắn link": s["sentence"],
                 "Ghi chú": f"Gợi ý tự động {time.strftime('%d/%m/%Y')}: bài nguồn đã nhắc «{s['anchor']}» nhưng chưa gắn link"}
                for s in sug if (s["from"], s["to"]) not in have]
        if recs:
            STORE.create_many(_tname("lienket"), recs)
        return f"Gợi ý {len(recs)} link nội bộ cho {len({r['Đến URL'] for r in recs})} trang đích (tour, danh mục, Pillar ít link nhất)"
    return run_job("linksuggest", job)


def links_check():
    def job(say):
        # link nội bộ: kiểm cả dòng «Kế hoạch» (làm ở nơi khác rồi nhập vào) — thấy link đúng trang đích thì chuyển Đang live
        rows = [r for r in STORE.list(_tname("lienket")) if r["fields"].get("Từ URL") and (
                r["fields"].get("Trạng thái") in ("Đã gắn", "Đang live", "Mất link")
                or (r["fields"].get("Loại") == "Nội bộ" and r["fields"].get("Trạng thái") in ("Kế hoạch", None, "")))]
        if not rows:
            return "Chưa có link nào ở trạng thái Đã gắn / Đang live (hoặc link nội bộ Kế hoạch) để kiểm."
        ups, cnt = {}, {}
        for i, r in enumerate(rows, 1):
            f = r["fields"]
            say(f"[{i}/{len(rows)}] {f['Từ URL']}")
            res = LB.check_backlink(f["Từ URL"], f.get("Đến URL") or site_url())
            if f.get("Loại") == "Nội bộ" and res["status"] == "Đang live" and not res.get("exact"):
                # cùng tên miền nên trang nào cũng có link về web — chỉ tính khi trỏ đúng trang đích
                res = {"status": "Mất link", "detail": f"Chưa thấy link tới {f.get('Đến URL')} trên trang nguồn"}
            if res["status"] == "Đang live" and f.get("Anchor") and _norm_h(f["Anchor"]) != _norm_h(res.get("anchor")):
                res["detail"] += f" · ⚠ anchor khác kế hoạch «{f['Anchor']}»"
            if res["status"] == "Mất link" and f.get("Trạng thái") in ("Kế hoạch", None, ""):
                res["status"] = "Chưa gắn"
            ch = {"Kiểm lần cuối": now_ms(), "Kết quả kiểm": res["detail"]}
            if res["status"] == "Đang live":
                ch.update({"Trạng thái": "Đang live", "Thuộc tính": res["attr"], "Vị trí đặt": res["zone"] if res["zone"] in ("Trong nội dung", "Sidebar", "Footer", "Menu/header") else f.get("Vị trí đặt")})
                if not f.get("Anchor"):
                    ch["Anchor"] = res["anchor"]
            elif res["status"] == "Mất link":
                ch["Trạng thái"] = "Mất link"
            if not f.get("Domain nguồn"):
                ch["Domain nguồn"] = urllib.parse.urlsplit(f["Từ URL"]).netloc.replace("www.", "")
            if f.get("Loại") != "Nội bộ":
                ch["Điểm chất lượng"] = LB.quality({**f, **ch})
            ups[r["record_id"]] = ch
            cnt[res["status"]] = cnt.get(res["status"], 0) + 1
        STORE.update_many(_tname("lienket"), ups)
        return "Kiểm link: " + " · ".join(f"{k} {v}" for k, v in cnt.items())
    return run_job("linkcheck", job)


def links_broken(body):
    url = ((body or {}).get("url") or "").strip()
    if not url.startswith("http"):
        raise StoreError("Nhập URL trang cần tìm link gãy (bắt đầu bằng http)")
    try:
        res = LB.find_broken(url)
    except Exception as e:
        raise StoreError(f"Không đọc được trang: {e}")
    return {"ok": True, "page": url, "broken": res,
            "message": f"Tìm thấy {len(res)} link gãy trên trang" if res else "Không thấy link gãy (đã kiểm tối đa 80 link ra ngoài)"}


def links_rescore():
    ups = {r["record_id"]: {"Điểm chất lượng": LB.quality(r["fields"]),
                            **({"Domain nguồn": urllib.parse.urlsplit(r["fields"]["Từ URL"]).netloc.replace("www.", "")}
                               if r["fields"].get("Từ URL") and not r["fields"].get("Domain nguồn") else {})}
           for r in STORE.list(_tname("lienket")) if r["fields"].get("Loại") != "Nội bộ"}
    if ups:
        STORE.update_many(_tname("lienket"), ups)
    return {"ok": True, "message": f"Tính lại điểm chất lượng {len(ups)} backlink"}


# ------------------------------------------------------------------ Bước 8 · Entity
import entity as EN  # noqa: E402


def sync_hoso():
    """Thêm nền tảng còn thiếu vào bảng Hồ sơ thương hiệu và điền cột Nhóm cho dòng cũ."""
    tname = _tname("hoso")
    rows = STORE.list(tname)
    if not rows:
        return 0
    have = {r["fields"].get("Nền tảng"): r for r in rows}
    groups = dict(TB.PROFILES)
    new = [s for s in site_seed("hoso") if s["Nền tảng"] not in have]
    ups = {r["record_id"]: {"Nhóm": groups[n]} for n, r in have.items() if n in groups and not r["fields"].get("Nhóm")}
    if new:
        STORE.create_many(tname, new)
    if ups:
        STORE.update_many(tname, ups)
    return len(new)


def brand_master() -> tuple[dict | None, dict]:
    rows = STORE.list(_tname("brand"))
    if not rows:
        t_seed("brand")
        rows = STORE.list(_tname("brand"))
    return rows[0]["record_id"], rows[0]["fields"]


def entity_from_site():
    rid, master = brand_master()
    live = EN.read_site(site_url())
    ch = {k: v for k, v in live["nap"].items() if not master.get(k) and k in {f["n"] for f in TB.TABLES["brand"]["fields"]}}
    if ch:
        STORE.update(_tname("brand"), rid, ch)
    return {"ok": True, "message": f"Lấy từ schema trang chủ ({live['org_type'] or 'không thấy schema tổ chức'}): điền {len(ch)} ô — " + (", ".join(ch) or "không có ô trống cần điền")}


def entity_scan():
    """Liên kết chéo: website có link tới hồ sơ không, hồ sơ có trong sameAs không, hồ sơ có trỏ về website không."""
    sync_hoso()
    live = EN.read_site(site_url())
    domain = urllib.parse.urlsplit(site_url()).netloc.replace("www.", "")
    rows = STORE.list(_tname("hoso"))
    by_name = {r["fields"].get("Nền tảng"): r for r in rows}
    same_by_platform = {}
    for u in live["sameAs"]:
        n = EN.platform_of(u)
        if n:
            same_by_platform.setdefault(n, []).append(u)
    ups, notes = {}, []
    for name, r in by_name.items():
        f, ch, note = r["fields"], {}, []
        if name.startswith("Website"):
            ch = {"URL": f.get("URL") or site_url(), "Trạng thái": "Đã có", "Web trỏ tới hồ sơ": "Có", "Hồ sơ trỏ về web": "Có", "Đã xác minh": "Không áp dụng"}
            ups[r["record_id"]] = ch
            continue
        web_link = live["social"].get(name)
        all_links = live["social_all"].get(name, [])
        same = same_by_platform.get(name, [])
        url = web_link or f.get("URL") or (same[0] if same else "")
        if url and EN.norm_url(url) != EN.norm_url(f.get("URL") or ""):
            ch["URL"] = url
        if url:
            prob = EN.profile_problem(name, url)
            if prob:
                note.append(f"⚠ {prob} ({url})")
            for u in all_links:
                if EN.norm_url(u) != EN.norm_url(url):
                    p2 = EN.profile_problem(name, u)
                    note.append(f"⚠ Website còn link {name} khác: {u}" + (f" — {p2}" if p2 else ""))
            same_bad = [u for u in same if EN.profile_problem(name, u)]
            for u in same_bad:
                note.append(f"⚠ sameAs: {EN.profile_problem(name, u)} ({u})")
            ch["Trạng thái"] = "Cần sửa" if (prob or same_bad) else "Đã có"
        ch["Web trỏ tới hồ sơ"] = "Có" if web_link else "Chưa"
        ch["Trong sameAs"] = "Có" if same else "Chưa"
        if web_link and same and EN.norm_url(web_link) not in {EN.norm_url(x) for x in same}:
            note.append(f"⚠ Link trên web ({web_link}) khác link trong schema sameAs ({same[0]})")
        if not web_link and same:
            note.append("Có trong sameAs nhưng website chưa đặt link/biểu tượng tới hồ sơ này")
        if web_link and not same:
            note.append("Website có link nhưng schema sameAs chưa khai báo")
        if note:
            ch["Ghi chú"] = time.strftime("%d/%m/%Y") + ": " + " · ".join(note)
            notes += [f"{name}: {x}" for x in note]
        ups[r["record_id"]] = ch
    # hồ sơ trỏ về web (mạng xã hội hay chặn bot → «Chưa kiểm»)
    targets = []
    for r in rows:
        if r["fields"].get("Nền tảng", "").startswith("Website"):
            continue
        u = ups.get(r["record_id"], {}).get("URL") or r["fields"].get("URL")
        if u:
            targets.append((r["record_id"], u))
    from concurrent.futures import ThreadPoolExecutor
    with ThreadPoolExecutor(6) as ex:
        backs = dict(zip([t[0] for t in targets], ex.map(lambda t: EN.profile_links_back(t[1], domain), targets)))
    for rid, v in backs.items():
        ups.setdefault(rid, {})["Hồ sơ trỏ về web"] = v
    # hồ sơ có trong sameAs/website mà bảng chưa có dòng
    extra = [u for u in live["sameAs"] if not EN.platform_of(u)]
    if ups:
        STORE.update_many(_tname("hoso"), ups)
    log("Quét liên kết chéo thương hiệu: " + (" | ".join(notes[:5]) or "không có cảnh báo"))
    msg = f"Website có link tới {len(live['social'])} hồ sơ · sameAs khai báo {len(live['sameAs'])} URL · {len(notes)} cảnh báo"
    if extra:
        msg += f" · sameAs có thêm: {', '.join(extra[:4])}"
    return {"ok": True, "message": msg}


def entity_nap():
    _, master = brand_master()
    if not master.get("Hotline chính") and not master.get("Địa chỉ"):
        raise StoreError("Chưa có NAP gốc — bấm «Lấy từ website» hoặc điền Thông tin thương hiệu trước")
    ups, cnt = {}, {}
    for r in STORE.list(_tname("hoso")):
        f = r["fields"]
        if f.get("Nền tảng", "").startswith("Website"):
            continue
        res, note = EN.compare_nap(master, f)
        if res == "Chưa kiểm" and f.get("Khớp NAP") in ("Khớp", "Lệch"):
            continue
        cnt[res] = cnt.get(res, 0) + 1
        ups[r["record_id"]] = {"Khớp NAP": res, **({"Ghi chú": time.strftime("%d/%m/%Y") + " NAP: " + note} if res != "Chưa kiểm" else {})}
    if ups:
        STORE.update_many(_tname("hoso"), ups)
    return {"ok": True, "message": "Kiểm NAP: " + " · ".join(f"{k} {v}" for k, v in cnt.items()) + " (hồ sơ «Chưa kiểm» = chưa điền Tên/Hotline/Địa chỉ của hồ sơ)"}


def entity_schema():
    _, master = brand_master()
    rows = [r["fields"] for r in STORE.list(_tname("hoso"))]
    same = [f["URL"] for f in rows if f.get("URL") and f.get("Trạng thái") in ("Đã có",) and not f.get("Nền tảng", "").startswith("Website")
            and not EN.profile_problem(f.get("Nền tảng", ""), f["URL"])]
    live = EN.read_site(site_url())
    want = EN.build_jsonld({**live["nap"], **{k: v for k, v in master.items() if v}}, same, "SearchAction" in live["types"])
    return {"jsonld": json.dumps(want, ensure_ascii=False, indent=2), "gaps": EN.schema_gaps(live, want),
            "liveType": live["org_type"], "liveSameAs": live["sameAs"]}


LD_RE = re.compile(r'<script[^>]*application/ld\+json[^>]*>(.*?)</script>', re.I | re.S)


def _ld_nodes(blocks):
    """Các khối JSON-LD → danh sách node cấp trên (bung @graph)."""
    out = []
    for d in blocks:
        for x in (d.get("@graph", [d]) if isinstance(d, dict) else d if isinstance(d, list) else []):
            if isinstance(x, dict):
                out.append(x)
    return out


def _ld_type(x):
    t = x.get("@type", "?")
    return "/".join(t) if isinstance(t, list) else str(t)


def schema_review(text, page):
    """Kiểm một bản schema: cú pháp, loại/@id, @id trùng, dữ liệu cá nhân, chỗ chưa điền, link hỏng, giờ mở cửa so NAP gốc,
    và so với schema đang chạy trên trang thật. → (dòng kết quả, loại schema, khớp trang thật)."""
    lines, blocks = [], []
    parts = LD_RE.findall(text) or [text]
    for i, s in enumerate(parts, 1):
        try:
            blocks.append(json.loads(s))
        except json.JSONDecodeError as e:
            lines.append(f"❌ Khối {i}: JSON lỗi ở dòng {e.lineno}, cột {e.colno} — {e.msg}. Google sẽ bỏ qua cả khối này.")
    nodes = _ld_nodes(blocks)
    if not nodes:
        return lines or ["❌ Không đọc được node schema nào."], "", "Chưa kiểm"
    types = " · ".join(f"{_ld_type(x)}{(' ' + x['@id'].split('#')[-1]) if '#' in str(x.get('@id', '')) else ''}" for x in nodes)
    lines.append(f"✅ JSON hợp lệ: {len(nodes)} node — {types}")
    seen = {}
    for x in nodes:
        if x.get("@id"):
            seen.setdefault(x["@id"], set()).add(_ld_type(x))
    for k, v in seen.items():
        if len(v) > 1:
            lines.append(f"❌ @id {k} dùng cho nhiều loại ({', '.join(sorted(v))}) — Google gộp thành một thực thể.")
    raw = json.dumps(blocks, ensure_ascii=False)
    if re.search(r"__THAY|TODO|xxx", raw, re.I):
        lines.append("⚠ Còn chỗ chưa điền (__THAY… / TODO).")

    def walk(o, fn):
        if isinstance(o, dict):
            fn(o)
            for v in o.values():
                walk(v, fn)
        elif isinstance(o, list):
            for v in o:
                walk(v, fn)
    people, hours, urls = [], [], set()

    def grab(o):
        if _ld_type(o) == "Person" and (o.get("birthDate") or o.get("email")):
            people.append(o.get("name") or o.get("@id", ""))
        if o.get("opens") and o.get("closes"):
            hours.append((str(o["opens"])[:5], str(o["closes"])[:5]))
        for k in ("url", "logo", "image", "hasMap", "sameAs", "mainEntityOfPage"):
            v = o.get(k)
            for u in (v if isinstance(v, list) else [v]):
                if isinstance(u, str) and u.startswith("http") and "wikipedia" not in u and "wikidata" not in u:
                    urls.add(u)
    walk(blocks, grab)
    if people:
        lines.append(f"⚠ Dữ liệu cá nhân (ngày sinh / email riêng) của {', '.join(people)} — Google không cần, nên bỏ.")
    _, master = brand_master()
    want = re.findall(r"(\d{1,2})[:h](\d{2})", master.get("Giờ mở cửa") or "")
    if want and hours:
        w = tuple(f"{int(a):02d}:{b}" for a, b in want[:2])
        for h in sorted(set(hours)):
            if h != w:
                lines.append(f"⚠ Giờ mở cửa {h[0]}–{h[1]} khác NAP gốc ({master['Giờ mở cửa']}).")

    def head(u):
        try:
            st, *_ = fetch(u, follow=True)
            return u, st
        except Exception:
            return u, 0
    with ThreadPoolExecutor(8) as ex:
        bad = [(u, st) for u, st in ex.map(head, sorted(urls)[:30]) if st and st >= 400]
    for u, st in bad:
        lines.append(f"❌ Link lỗi {st}: {u}")
    if urls and not bad:
        lines.append(f"✅ {min(len(urls), 30)} link trong schema đều mở được.")
    match = "Chưa kiểm"
    if page:
        try:
            st, body, hd, _ = fetch(page, follow=True)
            live = []
            for s in LD_RE.findall(decode(body, hd)):
                try:
                    live.append(json.loads(s))
                except json.JSONDecodeError:
                    pass
            lnodes = _ld_nodes(live)
            lid = {}
            for x in lnodes:
                if x.get("@id"):
                    lid.setdefault(x["@id"], []).append(x)
            canon = lambda o: json.dumps(o, ensure_ascii=False, sort_keys=True)
            mine = [x for x in nodes if x.get("@id")]
            same = [x for x in mine if any(canon(y) == canon(x) for y in lid.get(x["@id"], []))]
            found = [x for x in mine if x["@id"] in lid]
            match = "Khớp" if mine and len(same) == len(mine) else ("Lệch" if found else "Chưa gắn")
            lines.append({"Khớp": "✅ Trang thật đang chạy đúng bản này.",
                          "Lệch": f"⚠ Trang thật có {len(found)}/{len(mine)} @id của bản này nhưng nội dung khác (chưa cập nhật, hoặc cache cũ).",
                          "Chưa gắn": "• Trang thật chưa có bản này."}[match])
            clash = [f"{k} = {' + '.join(sorted({_ld_type(y) for y in v}))}" for k, v in lid.items() if len({_ld_type(y) for y in v}) > 1]
            if clash:
                lines.append("⚠ Trang thật đang có @id trùng khác loại: " + "; ".join(clash))
            lines.append("• Trang thật hiện có: " + " · ".join(_ld_type(x) for x in lnodes))
        except Exception as e:
            lines.append(f"⚠ Không tải được trang để so: {e}")
    return lines, types[:500], match


def schema_check(body):
    """Kiểm lại các bản schema đã lưu (ids rỗng = tất cả)."""
    ids = set((body or {}).get("ids") or [])
    STORE.setup()  # bảo đảm có bảng «Schema đã lưu»
    t = _tname("schemas")
    rows = [r for r in STORE.list(t) if not ids or r["record_id"] in ids]
    if not rows:
        raise StoreError("Chưa có bản schema nào — bấm «+ Thêm», dán mã vào ô Nội dung rồi lưu.")
    ups, cnt = {}, {}
    for r in rows:
        f = r["fields"]
        lines, types, match = schema_review(f.get("Nội dung") or "", f.get("Trang") or "")
        cnt[match] = cnt.get(match, 0) + 1
        ups[r["record_id"]] = {"Kết quả kiểm": "\n".join(lines)[:4000], "Loại schema": types, "Khớp trang thật": match, "Ngày kiểm": now_ms()}
    STORE.update_many(t, ups)
    return {"ok": True, "message": f"Đã kiểm {len(rows)} bản schema: " + " · ".join(f"{k} {v}" for k, v in cnt.items())}


# ------------------------------------------------------------------ Bước 7 · Onpage
import onpage as OP  # noqa: E402


def page_keyword(f: dict, kw_rows=None) -> tuple[str | None, list[str]]:
    """Từ khoá chính của trang: cột «Từ khoá chính», hoặc từ khoá trong bảng Từ khoá trỏ về URL này."""
    url = (f.get("URL") or "").rstrip("/")
    rel = [r["fields"] for r in (kw_rows if kw_rows is not None else STORE.list(_tname("tukhoa")))
           if (r["fields"].get("Trang đích") or "").rstrip("/") == url and r["fields"].get("Trạng thái") != "Bỏ"]
    rel.sort(key=lambda x: (x.get("Vai trò") != "Từ khoá chính", -(x.get("Lượng tìm") or x.get("Hiển thị") or 0)))
    main = (f.get("Từ khoá chính") or "").strip() or (rel[0]["Từ khoá"] if rel else None)
    return main, [x["Từ khoá"] for x in rel if x["Từ khoá"] != main][:15]


def onpage_rescore():
    """Chấm nhanh lại mọi trang từ báo cáo crawl mới nhất (Title, Meta, Heading, URL) — không ghi đè trang đã chấm chi tiết."""
    rows, src = TB.crawl_rows(site_dir())
    by_url = {r["url"]: r for r in TB.crawl_pages(rows)}
    kw_rows = STORE.list(_tname("tukhoa"))
    ups = {}
    for r in STORE.list(_tname("trang")):
        f = r["fields"]
        c = by_url.get(f.get("URL"))
        if not c or f.get("Lần chấm onpage"):
            continue
        kw, _ = page_keyword(f, kw_rows)
        res, score = OP.quick(c, kw)
        ups[r["record_id"]] = {**res, "Điểm onpage": score}
    if ups:
        STORE.update_many(_tname("trang"), ups)
    return {"ok": True, "message": f"Chấm nhanh {len(ups)} trang từ {src} (Title, Meta, Heading, URL). Hình ảnh cần «Chấm chi tiết»."}


def onpage_deep(rid):
    rec = next((r for r in STORE.list(_tname("trang")) if r["record_id"] == rid), None)
    if not rec:
        raise StoreError("Không tìm thấy trang")
    f = rec["fields"]
    kw, related = page_keyword(f)
    r = OP.deep(f["URL"], kw, related)
    if r.get("error"):
        raise StoreError(r["error"])
    ch = {**r["res"], "Điểm onpage": r["score"], "Chi tiết onpage": r["detail"], "Gợi ý Title": r["sug_title"],
          "Gợi ý Meta": r["sug_meta"], "Lần chấm onpage": now_ms()}
    if not f.get("Từ khoá chính") and kw:
        ch["Từ khoá chính"] = kw
    if f.get("Onpage") in (None, "", "Chưa làm") and r["score"] < 100:
        ch["Onpage"] = "Đang làm"
    STORE.update(_tname("trang"), rid, ch)
    return {"ok": True, "message": f"Onpage {r['score']}/100 · " + " · ".join(f"{k}: {v}" for k, v in r["res"].items())}


def onpage_deep_batch(body):
    """Chấm chi tiết các trang quan trọng: Pillar, trang sản phẩm, danh mục (tối đa N trang)."""
    limit = int((body or {}).get("limit") or 40)

    def job(say):
        rows = [r for r in STORE.list(_tname("trang")) if not r["fields"].get("Lần chấm onpage") and (
            r["fields"].get("Vai trò silo") == "Pillar (trụ cột)" or r["fields"].get("Loại trang") in ("Trang tour/sản phẩm", "Danh mục", "Trang chủ"))]
        rows.sort(key=lambda r: -(r["fields"].get("Link vào") or 0))
        rows = rows[:limit]
        done = 0
        for i, r in enumerate(rows, 1):
            say(f"[{i}/{len(rows)}] {r['fields'].get('URL')}")
            try:
                onpage_deep(r["record_id"])
                done += 1
            except Exception as e:
                say(f"  lỗi: {e}")
            time.sleep(0.3)
        return f"Chấm chi tiết {done} trang quan trọng (trang chủ, danh mục, Pillar, tour)"
    return run_job("onpage", job)


def dt_scan(body):
    rid = (body or {}).get("id")

    def job(say):
        rows = [r for r in STORE.list(_tname("doithu")) if r["fields"].get("Website") and (not rid or r["record_id"] == rid)]
        if not rows:
            return "Chưa có đối thủ nào có Website."
        for i, r in enumerate(rows, 1):
            say(f"[{i}/{len(rows)}] Soi {r['fields'].get('Website')}…")
            try:
                txt = KW.scan_site(r["fields"]["Website"])
            except Exception as e:
                txt = f"Không soi được: {e}"
            STORE.update(_tname("doithu"), r["record_id"], {"Chỉ số kỹ thuật": txt, "Ngày soi": now_ms()})
        return f"Đã soi {len(rows)} website đối thủ"
    return run_job("scan", job)


def dt_classify():
    ups = KW.classify_competitor_kw(STORE.list(_tname("dtkw")), STORE.list(_tname("tukhoa")))
    if ups:
        STORE.update_many(_tname("dtkw"), ups)
    c = {}
    for u in ups.values():
        c[u["Phân loại"]] = c.get(u["Phân loại"], 0) + 1
    return {"ok": True, "message": "Phân loại: " + (" · ".join(f"{k}: {v}" for k, v in c.items()) or "không có dòng nào")}


def dt_to_keywords():
    rows = [r for r in STORE.list(_tname("dtkw")) if str(r["fields"].get("Phân loại", "")).startswith("Gap") and r["fields"].get("Đã thêm vào Từ khoá") != "Đã thêm"]
    if not rows:
        return {"ok": True, "message": "Không có từ khoá Gap nào chưa chuyển (bấm «Phân loại» trước)."}
    recs = []
    for r in rows:
        f = r["fields"]
        k = f.get("Từ khoá", "")
        it = KW.guess_intent(k)
        recs.append({"Từ khoá": k, "Lượng tìm": f.get("Lượng tìm"), "Nguồn": "Đối thủ", "Ý định": it, "Giai đoạn": KW.INTENT_STAGE[it],
                     "Trạng thái": "Mới", "Ghi chú": f"Gap: {f.get('Đối thủ', '')} đứng vị trí {f.get('Vị trí đối thủ', '?')} · {f.get('URL đối thủ', '')}"})
    msg = t_bulk("tukhoa", {"records": recs})["message"]
    STORE.update_many(_tname("dtkw"), {r["record_id"]: {"Đã thêm vào Từ khoá": "Đã thêm"} for r in rows})
    return {"ok": True, "message": f"Chuyển {len(rows)} từ khoá Gap sang bảng Từ khoá — {msg}"}


def crawl_start(body):
    if CRAWL["running"]:
        raise StoreError("Crawl đang chạy, đợi xong đã.")
    mp = int((body or {}).get("maxPages") or 1200)
    CRAWL.update(running=True, lines=[f"Bắt đầu crawl {site_url()} (tối đa {mp} trang)…"], started=now_ms(), finished=0, rc=None, result="")
    threading.Thread(target=in_site(_crawl_worker), args=(mp,), daemon=True).start()
    return {"ok": True, "message": "Đã bắt đầu crawl — mất vài phút, trang tự cập nhật khi xong."}


def t_meta():
    main = cur_site()["main"]
    return {k: {"name": t["name"], "fields": t["fields"], "seed": k in TB.SEEDS and (main or k not in TB.MAIN_ONLY_SEEDS)}
            for k, t in TB.TABLES.items()}


# ------------------------------------------------------------------ HTTP

class Handler(BaseHTTPRequestHandler):
    def log_message(self, fmt, *args):
        sys.stderr.write("%s %s\n" % (self.command, self.path))

    def _json(self, obj, status=200):
        data = json.dumps(obj, ensure_ascii=False).encode()
        self.send_response(status)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.send_header("Content-Length", str(len(data)))
        self.send_header("Cache-Control", "no-store")
        self.end_headers()
        self.wfile.write(data)

    def _body(self):
        n = int(self.headers.get("Content-Length") or 0)
        if not n:
            return {}
        raw = self.rfile.read(n)
        try:
            return json.loads(raw.decode("utf-8-sig") or "{}")
        except (json.JSONDecodeError, UnicodeDecodeError):
            return {"__invalid__": True}

    def handle_one_request(self):
        # dữ liệu gửi lên không phải JSON hợp lệ → trả 400 thay vì đứt kết nối
        try:
            super().handle_one_request()
        except (ConnectionResetError, BrokenPipeError):
            pass

    def _guard(self, fn):
        try:
            self._json(fn())
        except json.JSONDecodeError:
            self._json({"error": "Dữ liệu gửi lên không phải JSON hợp lệ"}, 400)
        except StoreError as e:
            self._json({"error": str(e)}, 400)
        except Exception as e:  # lỗi không lường trước
            self._json({"error": f"Lỗi máy chủ: {e}"}, 500)

    def do_GET(self):
        use_site(self.headers.get("X-Seo-Site"))
        path = urllib.parse.urlparse(self.path).path
        if path == "/api/site-config":
            return self._guard(site_cfg_get)
        if path == "/api/sites":
            def sites():
                fresh = "fresh=1" in (urllib.parse.urlparse(self.path).query or "")
                ds = [MAIN_SITE] + other_sites(fresh)
                return {"current": cur_site()["id"], "canAdd": MAIN_STORE.mode == "lark", "table": T_SITES,
                        "base": getattr(MAIN_STORE, "base", ""),
                        "sites": [{"id": x["id"], "name": x["name"], "url": x["url"], "gsc": bool(x["gsc"]), "ga4": bool(x["ga4"])} for x in ds]}
            return self._guard(sites)
        if path == "/api/config":
            return self._json({"mode": STORE.mode, "stages": STAGES, "boardStages": BOARD_STAGES, "extStages": EXT_STAGES, "kinds": KINDS_BAI, "extGates": EXT_GATES, "statuses": STATUSES,
                               "pageTypes": PAGE_TYPES, "gates": GATES, "gateToLeave": GATE_TO_LEAVE,
                               "intents": INTENTS, "intentFormats": INTENT_FORMATS, "serpFeatures": SERP_FEATURES, "site": site_url(), "main": cur_site()["main"],
                               "siteName": cur_site()["name"], "brands": cur_site().get("brands", []),
                               "mang": QT["mang"], "pha": PHA, "viecStatus": VIEC_STATUS,
                               "projectStart": project_start(), "currentMonth": current_month_index(), "planDocs": plan_docs(),
                               "google": dict(zip(("gsc", "ga4"), google_ready())),
                               "tables": t_meta()})
        m = re.match(r"^/api/t/(\w+)$", path)
        if m:
            if m.group(1) == "audit":
                try:
                    audit_sync()
                except Exception as e:  # đồng bộ hỏng thì vẫn trả bảng
                    log(f"Đồng bộ trạng thái Audit lỗi: {e}")
            return self._guard(lambda: STORE.list(_tname(m.group(1))))
        if path == "/api/entity/schema":
            return self._guard(entity_schema)
        if path == "/api/links/stats":
            return self._guard(links_stats)
        if path == "/api/linkplan/last":
            return self._guard(linkplan_last)
        if path == "/api/chandoan/last":
            return self._guard(chandoan_last)
        if path == "/api/algo/summary":
            return self._guard(algo_summary)
        if path == "/api/uutien":
            return self._guard(uu_tien)
        if path == "/api/ctrthap":
            return self._guard(ctr_thap)
        if path == "/api/index/summary":
            return self._guard(index_summary)
        if path == "/api/nhac/preview":
            return self._guard(nhac_preview)
        if path == "/api/sales-mail":
            return self._guard(sales_mail_summary)
        if path == "/api/loi/summary":
            return self._guard(loi_summary)
        if path == "/api/audit/export":
            return self._guard(audit_export)
        if path == "/api/geo/summary":
            return self._guard(geo_summary)
        if path == "/api/review/summary":
            return self._guard(review_summary)
        m = re.match(r"^/api/job/(\w+)$", path)
        if m:
            return self._json(JOBS.get(job_key(m.group(1)), {"running": False, "lines": [], "result": "", "finished": 0}))
        if path == "/api/run/status":
            last = TB.latest(str(site_dir() / "crawl-*.csv"))
            return self._json({**crawl_state(), "site": site_url(),
                               "lastReport": os.path.basename(last) if last else None,
                               "lastReportAt": int(os.path.getmtime(last) * 1000) if last else None})
        if path == "/api/bai":
            return self._guard(lambda: STORE.list(T_BAI))
        if path == "/api/viec":
            return self._guard(api_viec_list)
        if path.startswith("/docs/"):
            name = urllib.parse.unquote(path[len("/docs/"):])
            f = QT_DIR / name
            if not re.match(r"^[\w.-]+\.md$", name) or not f.exists():
                return self.send_error(404)
            # mặc định hiện dạng tài liệu dễ đọc; ?raw=1 trả chữ gốc
            raw = "raw=1" in (urllib.parse.urlparse(self.path).query or "")
            data = f.read_bytes() if raw else md_page(f.read_text(encoding="utf-8")).encode("utf-8")
            self.send_response(200)
            self.send_header("Content-Type", f"text/{'plain' if raw else 'html'}; charset=utf-8")
            self.send_header("Content-Length", str(len(data)))
            self.end_headers()
            return self.wfile.write(data)
        m = re.match(r"^/api/bai/([\w-]+)/versions$", path)
        if m:
            return self._guard(lambda: bai_versions(m.group(1)))
        m = re.match(r"^/api/bai/([\w-]+)/facts$", path)
        if m:
            return self._guard(lambda: fact_list(m.group(1)))
        m = re.match(r"^/api/bai/([\w-]+)/gates$", path)
        if m:
            return self._guard(lambda: bai_gates(m.group(1)))
        if path == "/api/log":
            return self._guard(lambda: sorted(STORE.list(T_LOG), key=lambda r: -(r["fields"].get("Thời gian") or 0))[:60])
        # file tĩnh
        f = STATIC / ("index.html" if path in ("/", "") else path.lstrip("/"))
        try:
            f = f.resolve()
            if STATIC.resolve() not in f.parents and f != STATIC.resolve() / "index.html":
                raise FileNotFoundError
            data = f.read_bytes()
        except (FileNotFoundError, IsADirectoryError, OSError):
            self.send_error(404)
            return
        ctype = {"html": "text/html", "js": "text/javascript", "css": "text/css"}.get(f.suffix.lstrip("."), "application/octet-stream")
        self.send_response(200)
        self.send_header("Content-Type", ctype + "; charset=utf-8")
        if ctype == "text/html" and os.environ.get("HUB"):
            # Chạy trong Marketing Hub: xin Hub không chèn bộ CSS/JS dùng chung, giữ giao diện riêng của app
            self.send_header("X-Hub-Khong-Chen", "1")
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def do_POST(self):
        use_site(self.headers.get("X-Seo-Site"))
        path = urllib.parse.urlparse(self.path).path
        if path == "/api/bai":
            return self._guard(lambda: api_create(self._body()))
        if path == "/api/setup":
            return self._guard(STORE.setup)
        if path == "/api/migrate":
            return self._guard(migrate_to_lark)
        if path == "/api/viec/seed":
            return self._guard(api_viec_seed)
        if path == "/api/import/crawl":
            return self._guard(import_crawl)
        if path == "/api/import/audit":
            return self._guard(import_audit)
        if path == "/api/tech/check":
            return self._guard(tech_check)
        simple = {"/api/kw/group": kw_group, "/api/kw/create-posts": kw_create_posts,
                  "/api/dtkw/classify": dt_classify, "/api/dtkw/to-keywords": dt_to_keywords}
        if path in simple:
            return self._guard(simple[path])
        if path == "/api/review/import":
            body = self._body()
            return self._guard(lambda: review_import(body))
        if path == "/api/sheet/csv":
            body = self._body()
            return self._guard(lambda: sheet_csv(body))
        if path == "/api/site-config":
            body = self._body()
            return self._guard(lambda: site_cfg_save(body))
        if path == "/api/draft/check":
            body = self._body()
            return self._guard(lambda: draft_check(body))
        if path == "/api/google/sync":
            body = self._body()
            return self._guard(lambda: google_sync(body))
        rv = {"/api/review/classify": review_classify, "/api/review/tasks": review_tasks, "/api/review/remeasure": review_remeasure,
              "/api/review/inspect": review_inspect}
        if path in rv:
            return self._guard(rv[path])
        if path in ("/api/links/suggest", "/api/links/broken"):
            body = self._body()
            return self._guard(lambda: (links_suggest if path.endswith("suggest") else links_broken)(body))
        if path == "/api/links/check":
            return self._guard(links_check)
        if path == "/api/links/rescore":
            return self._guard(links_rescore)
        entity_api = {"/api/entity/from-site": entity_from_site, "/api/entity/scan": entity_scan, "/api/entity/nap": entity_nap}
        if path in entity_api:
            return self._guard(entity_api[path])
        if path == "/api/schema/check":
            body = self._body()
            return self._guard(lambda: schema_check(body))
        if path == "/api/onpage/rescore":
            return self._guard(onpage_rescore)
        if path == "/api/onpage/batch":
            body = self._body()
            return self._guard(lambda: onpage_deep_batch(body))
        m = re.match(r"^/api/onpage/([\w-]+)/check$", path)
        if m:
            return self._guard(lambda: onpage_deep(m.group(1)))
        if path == "/api/loi/selflink":
            body = self._body()
            return self._guard(lambda: fix_self_links(body))
        if path in ("/api/loi/import", "/api/loi/recheck"):
            body = self._body()
            return self._guard(lambda: (loi_import if path.endswith("import") else loi_recheck)(body))
        if path == "/api/linkplan/run":
            body = self._body()
            return self._guard(lambda: linkplan_run(body))
        if path == "/api/gia/from-site":
            return self._guard(gia_from_site)
        if path == "/api/gia/usage":
            body = self._body()
            return self._guard(lambda: gia_usage(body))
        if path == "/api/chandoan/run":
            body = self._body()
            return self._guard(lambda: chandoan_run(body))
        if path == "/api/kiemweb/run":
            body = self._body()
            return self._guard(lambda: multi_check(body))
        if path == "/api/algo/refresh":
            return self._guard(algo_refresh)
        if path == "/api/nhac/send":
            return self._guard(nhac_send)
        if path == "/api/policy/check":
            return self._guard(policy_check)
        if path == "/api/loi/measure":
            return self._guard(loi_measure)
        if path in ("/api/geo/answer", "/api/geo/batch"):
            body = self._body()
            return self._guard(lambda: (geo_answer if path.endswith("answer") else geo_batch)(body))
        if path == "/api/geo/sync":
            return self._guard(geo_sync)
        m = re.match(r"^/api/geo/page/([\w-]+)$", path)
        if m:
            return self._guard(lambda: trang_geo(m.group(1)))
        m = re.match(r"^/api/bai/([\w-]+)/facts/run$", path)
        if m:
            return self._guard(lambda: fact_run(m.group(1)))
        m = re.match(r"^/api/fact/([\w-]+)$", path)
        if m:
            body = self._body()
            return self._guard(lambda: fact_update(m.group(1), body))
        m = re.match(r"^/api/bai/([\w-]+)/ai-gate$", path)
        if m:
            body = self._body()
            return self._guard(lambda: ai_gate(m.group(1), str(body.get("gate") or "")))
        m = re.match(r"^/api/bai/([\w-]+)/(intent|questions|check|geo)$", path)
        if m:
            fn = {"intent": bai_intent, "questions": bai_questions, "check": bai_check, "geo": bai_geo}[m.group(2)]
            return self._guard(lambda: fn(m.group(1)))
        if path in ("/api/kw/expand", "/api/doithu/scan"):
            body = self._body()
            return self._guard(lambda: (kw_expand if path == "/api/kw/expand" else dt_scan)(body))
        if path == "/api/index/check":
            body = self._body()
            return self._guard(lambda: index_check(body))
        if path == "/api/run/crawl":
            body = self._body()
            return self._guard(lambda: crawl_start(body))
        if path == "/api/viec/sheet":
            body = self._body()
            return self._guard(lambda: viec_sheet(body))
        if path in ("/api/viec/sync", "/api/viec/sheet-link"):
            body = self._body()
            return self._guard(lambda: (viec_sync if path.endswith("sync") else viec_sheet_link)(body))
        if path == "/api/viec/measure":
            body = self._body()
            return self._guard(lambda: viec_measure(body))
        m = re.match(r"^/api/t/(\w+)(/bulk|/seed|/sheet)?$", path)
        if m:
            key, act = m.group(1), m.group(2)
            body = self._body() if act != "/seed" else None
            fn = {None: lambda: t_create(key, body), "/bulk": lambda: t_bulk(key, body), "/seed": lambda: t_seed(key),
                  "/sheet": lambda: t_sheet(key, body)}[act]
            return self._guard(fn)
        self.send_error(404)

    def do_PATCH(self):
        use_site(self.headers.get("X-Seo-Site"))
        path = urllib.parse.urlparse(self.path).path
        m = re.match(r"^/api/t/(\w+)/([\w-]+)$", path)
        if m:
            body = self._body()
            return self._guard(lambda: t_update(m.group(1), m.group(2), body))
        m = re.match(r"^/api/(bai|viec)/([\w-]+)$", path)
        if not m:
            return self.send_error(404)
        body = self._body()
        fn = api_update if m.group(1) == "bai" else api_viec_update
        self._guard(lambda: fn(m.group(2), body))

    def do_DELETE(self):
        use_site(self.headers.get("X-Seo-Site"))
        m = re.match(r"^/api/t/(\w+)/([\w-]+)$", urllib.parse.urlparse(self.path).path)
        if not m:
            return self.send_error(404)
        self._guard(lambda: STORE.delete(_tname(m.group(1)), m.group(2)))


# ------------------------------------------------------------------ Bản tin sáng: báo cáo + nhắc việc qua Lark
# Bot của app Lark đang chạy (trên Render là bot Marketing Hub) nhắn cho NHAC_EMAIL lúc NHAC_GIO giờ sáng (giờ VN).
# Hẹn giờ chỉ chạy khi NHAC_BAT=1 — khai trên Render, không khai ở máy để khỏi gửi trùng. «Gửi thử» chạy ở đâu cũng được.
import datetime as _dt  # noqa: E402

VN = _dt.timezone(_dt.timedelta(hours=7))
NHAC_LOG = "Bản tin sáng: đã gửi"


def _nhac_cfg():
    g = lambda k: os.environ.get(k) or ENV.get(k) or ""
    return {"email": g("NHAC_EMAIL") or "hanpm@rootytrip.com", "gio": int(g("NHAC_GIO") or 8),
            "bat": g("NHAC_BAT") == "1", "url": g("APP_URL")}


def _so(x):
    return f"{x:,.0f}".replace(",", ".")


def _url_of(f):
    u = f.get("URL") or ""
    return (u.get("link") or u.get("text") or "") if isinstance(u, dict) else u


def _nhac_gsc(token, site):
    """7 ngày gần nhất có số (GSC trễ ~3 ngày) so với 7 ngày trước đó + trang tăng/giảm nhấp nhiều nhất."""
    end = _dt.date.today() - _dt.timedelta(days=3)
    a1, b0 = end - _dt.timedelta(days=6), end - _dt.timedelta(days=7)
    a0 = b0 - _dt.timedelta(days=6)
    rows = GAPI._gsc(token, site["gsc"], a0.isoformat(), end.isoformat(), ["date"])

    def week(lo, hi):
        rs = [r for r in rows if lo.isoformat() <= r["keys"][0] <= hi.isoformat()]
        c, i = sum(r["clicks"] for r in rs), sum(r["impressions"] for r in rs)
        return c, i, (sum(r["position"] * r["impressions"] for r in rs) / i if i else None)
    (c1, i1, p1), (c0, i0, p0) = week(a1, end), week(a0, b0)
    pct = lambda a, b: f" ({(a - b) / b * 100:+.0f}%)" if b else ""
    out = [f"{a1:%d/%m}–{end:%d/%m}: **{_so(c1)} nhấp**{pct(c1, c0)} · {_so(i1)} hiển thị{pct(i1, i0)}"
           + (f" · vị trí TB {p1:.1f}".replace(".", ",") + (f" (tuần trước {p0:.1f})".replace(".", ",") if p0 else "") if p1 else "")
           + (f" · CTR {c1 / i1 * 100:.2f}%".replace(".", ",") + (f" (tuần trước {c0 / i0 * 100:.2f}%)".replace(".", ",") if i0 else "") if i1 else "")]
    pg = lambda lo, hi: {r["keys"][0]: r["clicks"] for r in GAPI._gsc(token, site["gsc"], lo.isoformat(), hi.isoformat(), ["page"])}
    n1, n0 = pg(a1, end), pg(a0, b0)
    diff = sorted((n1.get(u, 0) - n0.get(u, 0), u) for u in set(n1) | set(n0))
    path = lambda u: urllib.parse.urlparse(u).path or "/"
    down = [f"{path(u)} {d:+.0f}" for d, u in diff[:3] if d <= -3]
    up = [f"{path(u)} {d:+.0f}" for d, u in diff[::-1][:3] if d >= 3]
    if up:
        out.append("Tăng nhấp: " + " · ".join(up))
    if down:
        out.append("**Giảm nhấp:** " + " · ".join(down))
    return out


def _nhac_google(token, site, show_updates=True):
    """Đợt cập nhật thuật toán đang chạy / vừa xong (Google Search Status) + biến động GSC 3 ngày gần nhất so với 14 ngày trước đó."""
    out, today = [], _dt.date.today()
    if show_updates:
        ups = AL.fetch_updates()
        live = [u for u in ups if not u.get("done") and u.get("begin")]
        for u in live:
            n = (today - _dt.date.fromisoformat(u["begin"])).days + 1
            out.append(f"**Đang chạy: {u['name']}** ({u['kind']}) từ {_dt.date.fromisoformat(u['begin']):%d/%m} — ngày thứ {n}")
        for u in ups:
            if u.get("done") and u.get("end") and (today - _dt.date.fromisoformat(u["end"])).days <= 14:
                out.append(f"Vừa xong: {u['name']} ({_dt.date.fromisoformat(u['begin']):%d/%m}–{_dt.date.fromisoformat(u['end']):%d/%m}) — đo trước/sau từ 2 tuần sau ngày kết thúc")
        if live:
            out.append("Trong lúc đợt chạy: vẫn sửa lỗi thật (sai dữ kiện, kỹ thuật, năm giả); hoãn 301/gộp bài, xoá bài, đổi title hàng loạt; chưa kết luận hiệu quả sửa")
    if token and site.get("gsc"):
        end = today - _dt.timedelta(days=3)
        rows = GAPI._gsc(token, site["gsc"], (end - _dt.timedelta(days=16)).isoformat(), end.isoformat(), ["date"])
        cut = (end - _dt.timedelta(days=2)).isoformat()
        new, old = [r for r in rows if r["keys"][0] >= cut], [r for r in rows if r["keys"][0] < cut]
        if new and old:
            avg = lambda rs: sum(r["clicks"] for r in rs) / len(rs)
            pos = lambda rs: sum(r["position"] * r["impressions"] for r in rs) / max(1, sum(r["impressions"] for r in rs))
            dc = (avg(new) - avg(old)) / avg(old) * 100 if avg(old) else 0
            dp = pos(new) - pos(old)
            flag = "**Biến động mạnh** — " if abs(dc) >= 20 or abs(dp) >= 1 else ""
            out.append(f"{flag}3 ngày đến {end:%d/%m}: {avg(new):.0f} nhấp/ngày ({dc:+.0f}% so 14 ngày trước) · vị trí TB {pos(new):.1f} ({dp:+.1f}; số nhỏ hơn = lên hạng)".replace(".", ","))
    return out


def _nhac_viec():
    """Công đoạn Kế hoạch 10 tháng trễ / đang trong tháng, lỗi B5 quá hạn, vấn đề Audit 🔴 chưa sửa."""
    out, today, cur = [], now_ms(), current_month_index()
    late, due = [], 0
    for r in STORE.list(T_VIEC):
        f = r["fields"]
        if f.get("Trạng thái") in ("Xong", "Không áp dụng"):
            continue
        tu, den = int(f.get("Từ tháng") or 0), int(f.get("Đến tháng") or 0)
        if (den and den < cur) or (f.get("Hạn") and f["Hạn"] < today):
            late.append(f"{f.get('Mã')} {f.get('Công đoạn') or ''}".strip())
        elif tu <= cur <= den:
            due += 1
    if late:
        out.append(f"Kế hoạch 10 tháng: **{len(late)} công đoạn trễ** — " + "; ".join(late[:5]) + (" …" if len(late) > 5 else ""))
    if due:
        out.append(f"{due} công đoạn đang trong tháng T{cur}")
    loi = [r["fields"] for r in STORE.list(_tname("sualoi"))]
    mo = [f for f in loi if f.get("Trạng thái") in FX.OPEN]
    qua = [f for f in mo if f.get("Hạn") and f["Hạn"] < today]
    if mo:
        out.append(f"Sửa lỗi từng trang: {len(mo)} dòng còn mở" + (f", **{len(qua)} quá hạn**" if qua else ""))
    red = [f.get("Vấn đề") for f in (r["fields"] for r in STORE.list(_tname("audit")))
           if "Cao" in str(f.get("Mức độ") or "") and f.get("Trạng thái") not in ("Đã sửa", "Bỏ qua")]
    if red:
        out.append("Audit 🔴 chưa sửa: " + "; ".join(red[:4]) + (" …" if len(red) > 4 else ""))
    return out


def _nhac_do():
    """Thay đổi / trang đã sửa đủ 28 ngày cần đo trước–sau, crawl đã cũ."""
    out, lim = [], now_ms() - 28 * 864e5
    cho = [f for f in (r["fields"] for r in STORE.list(_tname("changelog")))
           if f.get("Kết quả") == "Chờ đo" and (f.get("Ngày") or now_ms()) <= lim]
    if cho:
        out.append(f"Nhật ký thay đổi: **{len(cho)} thay đổi đã ≥ 28 ngày** chờ đo — nhập GSC mới ở B10 rồi ghi kết quả")
    n = sum(1 for r in STORE.list(_tname("sualoi")) if (f := r["fields"]).get("Trạng thái") in FX.FIXED
            and f.get("Hiệu quả") in (None, "", "Chờ đo") and (f.get("Ngày sửa") or now_ms()) <= lim)
    if n:
        out.append(f"Sửa lỗi: {n} trang đã sửa ≥ 28 ngày — bấm «Đo hiệu quả» ở B5")
    f = TB.latest(str(site_dir() / "crawl-*.csv"))
    m = re.search(r"(\d{4}-\d{2}-\d{2})", os.path.basename(f)) if f else None
    if m and (_dt.date.today() - _dt.date.fromisoformat(m.group(1))).days > 30:
        out.append(f"Crawl gần nhất {_dt.date.fromisoformat(m.group(1)):%d/%m/%Y} — chạy crawl lại ở B5 để xác nhận lỗi đã hết")
    return out


class _NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


def _http_status(u):
    """Mã HTTP của trang, không đi theo chuyển hướng (trang đã 301/404 thì không nhắc gửi index)."""
    try:
        return urllib.request.build_opener(_NoRedirect).open(
            urllib.request.Request(u, method="HEAD", headers={"User-Agent": "Mozilla/5.0"}), timeout=20).status
    except urllib.error.HTTPError as e:
        return e.code
    except Exception:
        return 0


def _nhac_index(token, site):
    """Trang có thay đổi trong 14 ngày mà Google chưa index → nhắc bấm Request Indexing (URL Inspection, tối đa 15 trang)."""
    lim, base, urls = now_ms() - 14 * 864e5, site["url"].rstrip("/"), []
    for f in sorted((r["fields"] for r in STORE.list(_tname("changelog"))), key=lambda f: -(f.get("Ngày") or 0)):
        u = _url_of(f)
        if (f.get("Ngày") or 0) >= lim and u.startswith(base) and not re.search(r"\.(xml|txt)$|\?", u) and u not in urls:
            urls.append(u)
    out = []
    for u in urls[:15]:
        try:
            i = GAPI.inspect_url(token, site["gsc"], u)
        except Exception:
            continue
        if i["verdict"] != "PASS" and not re.search(r"chuyển hướng|redirect|noindex", i["coverage"], re.I) and _http_status(u) == 200:
            out.append(f"{urllib.parse.urlparse(u).path} — {i['coverage'] or 'chưa index'}")
    return ([f"**{len(out)} trang mới sửa chưa được index** — vào GSC bấm Request Indexing:"] + out) if out else []


def nhac_build():
    """Bản tin cho mọi web đang bật: [(tên web, [(mục, [dòng])])]. Mục không có gì thì bỏ."""
    prev = cur_site()
    try:
        token = GAPI.access_token(_sa_key())[0] if _sa_key() else None
    except Exception as e:
        print("Bản tin sáng: không lấy được quyền Google —", e)
        token = None
    out = []
    try:
        for s in [MAIN_SITE] + other_sites():
            _SITE.s = s
            secs = []
            parts = [("🌀 Google update & biến động", lambda: _nhac_google(token, s, s is MAIN_SITE)),
                     ("📈 Báo cáo SEO tuần", lambda: _nhac_gsc(token, s) if token and s["gsc"] else []),
                     ("⏰ Việc đến hạn / trễ", _nhac_viec), ("📏 Đo hiệu quả", _nhac_do),
                     ("🔎 Việc tay trên GSC", lambda: _nhac_index(token, s) if token and s["gsc"] else [])]
            for title, fn in parts:
                try:
                    lines = fn()
                except Exception as e:
                    lines = [f"(chưa đọc được: {str(e)[:150]})"]
                if lines:
                    secs.append((title, lines))
            out.append((s["name"], secs))
    finally:
        _SITE.s = prev
    return out


def _nhac_md(data):
    return "\n\n".join(f"🌐 **{name}**\n" + ("\n".join(f"**{t}**\n" + "\n".join("• " + x for x in ls) for t, ls in secs) or "Không có việc gì cần nhắc.")
                       for name, secs in data)


def _gemini_model(key):
    """Model Gemini «flash» mới nhất mà khoá dùng được (tên model đổi theo thời gian nên không ghi cứng)."""
    try:
        req = urllib.request.Request("https://generativelanguage.googleapis.com/v1beta/models?pageSize=200", headers={"x-goog-api-key": key})
        with urllib.request.urlopen(req, timeout=30) as r:
            ms = [m["name"].split("/")[-1] for m in json.loads(r.read()).get("models", [])
                  if "generateContent" in m.get("supportedGenerationMethods", [])]
    except Exception as e:
        print("Bản tin sáng: không đọc được danh sách model Gemini —", e)
        return "gemini-flash-latest"
    if "gemini-flash-latest" in ms:
        return "gemini-flash-latest"
    flash = sorted((m for m in ms if "flash" in m and not re.search(r"lite|image|tts|live|preview|exp", m)), reverse=True)
    return flash[0] if flash else (ms[0] if ms else "gemini-flash-latest")


def _nhac_gemini(text):
    """Gemini đọc bản tin → 3–5 gạch đầu dòng: điều đáng chú ý + việc nên làm trước hôm nay. Không có GEMINI_API_KEY hoặc lỗi → bỏ qua."""
    return _gemini("Bạn là trợ lý SEO của Rooty Trip (tour Phú Quốc). Dưới đây là bản tin SEO sáng nay của các website. "
                   "Viết 3–5 gạch đầu dòng tiếng Việt, mỗi dòng một câu ngắn: điều đáng chú ý nhất và việc nên làm trước hôm nay, xếp theo mức quan trọng. "
                   "Chỉ dùng số liệu có trong bản tin, không bịa số, không chào hỏi, không nhắc lại toàn bộ bản tin.\n\n" + text)


def _gemini(prompt, json_mode=False):
    key = os.environ.get("GEMINI_API_KEY") or ENV.get("GEMINI_API_KEY")
    if not key:
        return ""
    model = os.environ.get("GEMINI_MODEL") or ENV.get("GEMINI_MODEL") or _gemini_model(key)
    req_body = {"contents": [{"parts": [{"text": prompt}]}]}
    if json_mode:  # chấm cổng: trả JSON, ít ngẫu nhiên
        req_body["generationConfig"] = {"responseMimeType": "application/json", "temperature": 0.2}
    body = json.dumps(req_body).encode()
    # Gemini flash hay báo 503/429 lúc quá tải → đổi sang flash-lite, thử lại thêm một lần
    # chấm cổng / sổ dữ kiện (json_mode): bài dài → chờ lâu hơn, thử model chính thêm 1 lần trước khi xuống lite
    tries = [model, model, "gemini-flash-lite-latest", "gemini-flash-lite-latest"] if json_mode else [model, "gemini-flash-lite-latest", "gemini-flash-lite-latest"]
    for i, m in enumerate(tries):
        try:
            req = urllib.request.Request(f"https://generativelanguage.googleapis.com/v1beta/models/{m}:generateContent", data=body,
                                         headers={"Content-Type": "application/json", "x-goog-api-key": key})
            with urllib.request.urlopen(req, timeout=150 if json_mode else 60) as r:
                res = json.loads(r.read())
            return "".join(p.get("text", "") for p in res["candidates"][0]["content"]["parts"]).strip()
        except Exception as e:
            print(f"Bản tin sáng: Gemini ({m}) lỗi lần {i + 1} —", e)
            time.sleep(5 * i)
    return ""


def nhac_preview():
    cfg = _nhac_cfg()
    text = _nhac_md(nhac_build())
    ai = _nhac_gemini(text)
    return {"text": (f"🤖 Gemini nhận xét\n{ai}\n\n" if ai else "") + text, **cfg}


def nhac_send():
    if MAIN_STORE.mode != "lark":
        raise StoreError("Chế độ demo — cần Lark trong .env mới gửi được tin nhắn.")
    cfg = _nhac_cfg()
    data = nhac_build()
    els = []
    ai = _nhac_gemini(_nhac_md(data))
    if ai:
        els.append({"tag": "div", "text": {"tag": "lark_md", "content": f"🤖 **Gemini nhận xét**\n{ai}"[:4000]}})
    for name, secs in data:
        if els:
            els.append({"tag": "hr"})
        body = "\n\n".join(f"**{t}**\n" + "\n".join("• " + x for x in ls) for t, ls in secs) or "Không có việc gì cần nhắc."
        els.append({"tag": "div", "text": {"tag": "lark_md", "content": f"🌐 **{name}**\n{body}"[:9000]}})
    if cfg["url"]:
        els.append({"tag": "action", "actions": [{"tag": "button", "type": "primary", "url": cfg["url"],
                                                   "text": {"tag": "plain_text", "content": "Mở app SEO"}}]})
    card = {"config": {"wide_screen_mode": True},
            "header": {"template": "turquoise", "title": {"tag": "plain_text", "content": f"Bản tin SEO sáng {_dt.datetime.now(VN):%d/%m/%Y}"}},
            "elements": els}
    r = MAIN_STORE._req("POST", "/open-apis/im/v1/messages?receive_id_type=email",
                        {"receive_id": cfg["email"], "msg_type": "interactive", "content": json.dumps(card, ensure_ascii=False)})
    chat = (r.get("data", r) or {}).get("chat_id") or ""
    _SITE.s = MAIN_SITE
    log(f"{NHAC_LOG} cho {cfg['email']}" + (f" (chat {chat})" if chat else ""))
    return {"ok": True, "message": f"Đã gửi bản tin cho {cfg['email']}"}


def nhac_daily(force=False):
    """Gửi bản tin nếu hôm nay (giờ VN) chưa gửi — Nhật ký app ghi lần gửi nên Render và GitHub Actions không gửi trùng.
    force=True (chạy tay, chọn «Gửi lại») thì gửi luôn."""
    now = _dt.datetime.now(VN)
    start = int(_dt.datetime(now.year, now.month, now.day, tzinfo=VN).timestamp() * 1000)
    if not force and any(str(r["fields"].get("Nội dung") or "").startswith(NHAC_LOG) and (r["fields"].get("Thời gian") or 0) >= start
           for r in MAIN_STORE.list(T_LOG)):
        return {"ok": True, "message": "Hôm nay đã gửi bản tin rồi"}
    return nhac_send()


# ------------------------------------------------------------------ Chat với bot: chị Hân nhắn hỏi → Gemini trả lời bằng dữ liệu app
# GitHub Actions (.github/workflows/chat-bot.yml) gọi chat_poll() ~5 phút một lần. Khung chat lấy từ Nhật ký (lần gửi bản tin
# ghi «chat oc_…») hoặc biến LARK_CHAT_ID; tin đã trả lời ghi mốc «Chat bot: đã trả lời đến <ms>» vào Nhật ký.
CHAT_LOG = "Chat bot: đã trả lời đến "


def _chat_text(m):
    try:
        t = json.loads(m.get("body", {}).get("content") or "{}")
    except ValueError:
        return ""
    if m.get("msg_type") == "text":
        return re.sub(r"@_user_\d+\s*", "", t.get("text") or "").strip()
    if m.get("msg_type") == "post":  # tin có định dạng: gom chữ của mọi đoạn
        p = t.get("content") or next((v.get("content") for v in t.values() if isinstance(v, dict)), []) or []
        return " ".join(x.get("text", "") for line in p for x in line if isinstance(x, dict)).strip()
    return ""


def _chat_context():
    """Dữ liệu app gọn cho Gemini: mỗi web — GSC tuần, việc trễ, trang nhiều hiển thị, thay đổi gần đây."""
    prev, out = cur_site(), []
    try:
        token = GAPI.access_token(_sa_key())[0] if _sa_key() else None
    except Exception:
        token = None
    try:
        for s in [MAIN_SITE] + other_sites():
            _SITE.s = s
            part = [f"## Website {s['name']} ({s['url']})"]
            for title, fn in (("GSC 7 ngày gần nhất", lambda: _nhac_gsc(token, s) if token and s["gsc"] else []),
                              ("Việc đến hạn / trễ", _nhac_viec), ("Cần đo hiệu quả", _nhac_do)):
                try:
                    lines = fn()
                except Exception as e:
                    lines = [f"(chưa đọc được: {str(e)[:100]})"]
                if lines:
                    part.append(f"### {title}\n" + "\n".join("- " + x for x in lines))
            tr = sorted((r["fields"] for r in STORE.list(_tname("trang"))), key=lambda f: -(f.get("GSC hiển thị") or 0))[:25]
            if tr:
                part.append(f"### Trang nhiều hiển thị nhất (GSC kỳ {tr[0].get('Kỳ số liệu') or '?'})\n" + "\n".join(
                    f"- {_url_of(f)} · {f.get('GSC lượt nhấp') or 0} nhấp · {f.get('GSC hiển thị') or 0} hiển thị · vị trí {f.get('GSC vị trí') or '?'}"
                    + (f" · từ khoá: {str(f.get('Từ khoá GSC'))[:160]}" if f.get("Từ khoá GSC") else "") for f in tr))
            ch = sorted((r["fields"] for r in STORE.list(_tname("changelog"))), key=lambda f: -(f.get("Ngày") or 0))[:15]
            if ch:
                part.append("### Thay đổi gần đây trên web\n" + "\n".join(
                    f"- {time.strftime('%d/%m/%Y', time.localtime((f.get('Ngày') or 0) / 1000))} · {_url_of(f)} · {str(f.get('Thay đổi') or '')[:180]}"
                    for f in ch))
            out.append("\n".join(part))
    finally:
        _SITE.s = prev
    return "\n\n".join(out)[:60000]


def chat_poll():
    """Đọc tin chị nhắn cho bot sau mốc lần trước → trả lời từng tin (gom các tin liền nhau thành một câu hỏi)."""
    if MAIN_STORE.mode != "lark":
        raise StoreError("Chế độ demo — cần Lark trong .env.")
    logs = sorted((r["fields"] for r in MAIN_STORE.list(T_LOG)), key=lambda f: -(f.get("Thời gian") or 0))
    chat = os.environ.get("LARK_CHAT_ID") or ENV.get("LARK_CHAT_ID") or next(
        (m.group(1) for f in logs if (m := re.search(r"\(chat (oc_\w+)\)", str(f.get("Nội dung") or "")))), "")
    if not chat:
        return {"ok": False, "message": "Chưa biết khung chat — gửi bản tin một lần (hoặc khai LARK_CHAT_ID) rồi chạy lại"}
    mark = next((int(m.group(1)) for f in logs if (m := re.match(re.escape(CHAT_LOG) + r"(\d+)", str(f.get("Nội dung") or "")))),
                now_ms() - 24 * 3600 * 1000)  # lần đầu: trả lời tin trong 24 giờ gần nhất
    r = MAIN_STORE._req("GET", f"/open-apis/im/v1/messages?container_id_type=chat&container_id={chat}"
                               f"&start_time={mark // 1000}&sort_type=ByCreateTimeAsc&page_size=50")
    items = (r.get("data", r) or {}).get("items") or []
    new = [m for m in items if m.get("sender", {}).get("sender_type") == "user" and int(m.get("create_time") or 0) > mark and _chat_text(m)]
    if not new:
        return {"ok": True, "message": "Không có tin mới"}
    q = "\n".join(_chat_text(m) for m in new)
    hist = MAIN_STORE._req("GET", f"/open-apis/im/v1/messages?container_id_type=chat&container_id={chat}&sort_type=ByCreateTimeDesc&page_size=12")
    old = [m for m in reversed((hist.get("data", hist) or {}).get("items") or []) if int(m.get("create_time") or 0) < int(new[0]["create_time"])]
    conv = "\n".join(("Chị Hân: " if m.get("sender", {}).get("sender_type") == "user" else "Bot: ") + _chat_text(m)[:600]
                     for m in old if _chat_text(m))[-4000:]
    ans = _gemini("Bạn là trợ lý SEO của Rooty Trip (tour, combo, vé tham quan Phú Quốc), trả lời chị Hân (trưởng marketing) qua tin nhắn Lark. "
                  "Trả lời tiếng Việt, ngắn gọn, đi thẳng vào câu hỏi, dùng gạch đầu dòng khi liệt kê. Dựa trên DỮ LIỆU APP SEO bên dưới; "
                  "câu hỏi cần số liệu mà dữ liệu không có thì nói rõ là chưa có số và gợi ý xem ở đâu (tab nào trong app SEO, GSC…). "
                  "Không bịa số, không bịa URL.\n\n"
                  f"# DỮ LIỆU APP SEO (hôm nay {_dt.datetime.now(VN):%d/%m/%Y})\n{_chat_context()}\n\n"
                  + (f"# Hội thoại trước\n{conv}\n\n" if conv else "") + f"# Câu hỏi của chị Hân\n{q}")
    ans = re.sub(r"\*\*(.+?)\*\*", r"\1", ans or "Xin lỗi chị, Gemini đang bận, chị nhắn lại sau ít phút nhé.")
    ans = re.sub(r"(?m)^\s*[*-]\s+", "• ", ans)[:4000]
    MAIN_STORE._req("POST", f"/open-apis/im/v1/messages/{new[-1]['message_id']}/reply",
                    {"msg_type": "text", "content": json.dumps({"text": ans}, ensure_ascii=False)})
    _SITE.s = MAIN_SITE
    log(f"{CHAT_LOG}{max(int(m['create_time']) for m in new)} · {q[:80]}")
    return {"ok": True, "message": f"Đã trả lời {len(new)} tin"}


def nhac_loop():
    """Mỗi sáng gửi một lần lúc NHAC_GIO giờ (giờ VN), khi app đang chạy liên tục (NHAC_BAT=1)."""
    while True:
        if _dt.datetime.now(VN).hour == _nhac_cfg()["gio"]:
            try:
                nhac_daily()
            except Exception as e:
                print("Bản tin sáng lỗi:", e)
        time.sleep(300)


def ga4_auto_loop():
    """Số GA4 trên thẻ Tổng quan / B10 không còn đứng yên ở ngày bấm «Đồng bộ Google» gần nhất (chị Hân 31/12/2026:
    tháng 12 kẹt số ngày 02/12). Chạy một lần sau khi mở app, rồi mỗi ngày lúc GA4_TU_GIO giờ (giờ VN, mặc định 7). Tắt: GA4_TU_DONG=0."""
    gio, last = int(os.environ.get("GA4_TU_GIO") or ENV.get("GA4_TU_GIO") or 7), None
    time.sleep(60)  # để app mở xong, bộ nhớ tạm nạp xong
    while True:
        now = _dt.datetime.now(VN)
        if last is None or (now.hour == gio and last != now.date()):
            last = now.date()
            try:
                log("Tự đồng bộ GA4: " + ga4_auto_sync())
            except Exception as e:
                print("Tự đồng bộ GA4 lỗi:", e)
        time.sleep(600)


def main():
    try:
        n = sync_hoso()
        if n:
            print(f"Hồ sơ thương hiệu: thêm {n} nền tảng")
    except StoreError as e:
        print("Bỏ qua đồng bộ hồ sơ:", e)
    try:  # bảng checklist đã có → cập nhật theo danh sách mới nhất (thêm mục, giữ kết quả)
        if STORE.list(_tname("kythuat")):
            n, u = sync_checklist()
            if n or u:
                print(f"Checklist audit: thêm {n} mục, cập nhật {u} mục")
    except StoreError as e:
        print("Bỏ qua đồng bộ checklist:", e)
    try:  # Checklist GEO (GTV) đã có → cập nhật theo bản mới nhất, giữ trạng thái
        if STORE.list(_tname("geo")):
            n, u = sync_geo()
            if n or u:
                print(f"Checklist GEO: thêm {n} việc, cập nhật {u} việc")
    except StoreError as e:
        print("Bỏ qua đồng bộ Checklist GEO:", e)
    try:
        n = loi_fill_hints()
        if n:
            print(f"Sửa lỗi từng trang: điền «Cần sửa gì» cho {n} dòng")
    except StoreError as e:
        print("Bỏ qua điền «Cần sửa gì»:", e)
    threading.Thread(target=algo_auto_refresh, daemon=True).start()   # tin thuật toán Google: tự lấy lại mỗi 24 giờ
    if (os.environ.get("GA4_TU_DONG") or ENV.get("GA4_TU_DONG") or "1") != "0":
        threading.Thread(target=in_site(ga4_auto_loop), daemon=True).start()   # số GA4 theo tháng: tự lấy lại mỗi ngày
    if _nhac_cfg()["bat"]:
        threading.Thread(target=nhac_loop, daemon=True).start()       # bản tin sáng qua Lark (chỉ bật trên Render)
    srv = ThreadingHTTPServer(("127.0.0.1", PORT), Handler)
    print(f"Rooty SEO Production · chế độ: {STORE.mode.upper()} · http://localhost:{PORT}")
    srv.serve_forever()


if __name__ == "__main__":
    main()
