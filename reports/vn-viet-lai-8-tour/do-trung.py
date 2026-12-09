"""Đo trùng: python do-trung.py <file-ban-moi.html|txt> <file-doi-chieu.txt> [...]
In tỷ lệ cụm 6 từ của bản mới có trong từng file đối chiếu (mục tiêu < 15%)."""
import sys,re,html
def words(p):
    t=open(p,encoding='utf-8').read(); t=html.unescape(re.sub(r'<[^>]+>',' ',t)).lower()
    return re.findall(r'[a-z0-9]+',t)
def sh(w,k=6): return {' '.join(w[i:i+k]) for i in range(max(0,len(w)-k+1))}
a=sh(words(sys.argv[1]))
for p in sys.argv[2:]:
    b=sh(words(p)); print(f"{len(a&b)/max(1,len(a))*100:5.1f}%  {p}")
