import requests
from bs4 import BeautifulSoup
import os
import re
from urllib.parse import urljoin

BASE_URL = "https://yourticketnet.com"
HEADERS = {"User-Agent": "Mozilla/5.0"}
OUTDIR = "stadium_maps"

os.makedirs(OUTDIR, exist_ok=True)

def normalize_filename(name: str, max_length: int = 80) -> str:
    """تنضيف الاسم ليكون صالح كملف"""
    name = re.sub(r"[^A-Za-z0-9_\-]+", "_", name.strip())
    return (name[:max_length]) or "stadium"

def fetch_html(url: str):
    resp = requests.get(url, headers=HEADERS, timeout=20)
    resp.raise_for_status()
    return resp.text

def extract_svg_from_event(event_url: str, downloaded_stadiums: set):
    try:
        html = fetch_html(event_url)
    except Exception as e:
        print(f"⚠️ خطأ في تحميل {event_url}: {e}")
        return

    soup = BeautifulSoup(html, "html.parser")

    # استخراج اسم الاستاد من div.title-stadium
    stadium_name = "stadium"
    title_div = soup.find("div", class_="title-stadium")
    if title_div:
        full_text = title_div.get_text(strip=True)
        if "," in full_text:
            stadium_name = full_text.split(",")[0]
        else:
            stadium_name = full_text
    stadium_name = normalize_filename(stadium_name)

    # لو الاستاد اتحفظ قبل كده → تجاهل
    if stadium_name in downloaded_stadiums:
        print(f"⏩ تم تخطي {stadium_name} (موجود بالفعل)")
        return

    # ابحث عن div بالخريطة
    map_div = soup.find("div", class_="new-map-svg")
    if not map_div:
        print(f"❌ لا يوجد div new-map-svg في {event_url}")
        return

    # استخرج أول svg داخله
    svg_tag = map_div.find("svg")
    if not svg_tag:
        print(f"❌ لا يوجد <svg> داخل div في {event_url}")
        return

    # خزّن الملف
    fname = f"{stadium_name}.svg"
    path = os.path.join(OUTDIR, fname)
    with open(path, "w", encoding="utf-8") as f:
        f.write(str(svg_tag))

    downloaded_stadiums.add(stadium_name)
    print(f"✅ تم حفظ الخريطة: {path}")

def crawl_all_events():
    downloaded_stadiums = set()
    page = 1

    while True:
        # الصفحة الأولى مختلفة (بدون /page/1/)
        url = f"{BASE_URL}/events/" if page == 1 else f"{BASE_URL}/events/page/{page}/"
        print(f"🔎 تحميل: {url}")

        try:
            html = fetch_html(url)
        except requests.HTTPError as e:
            if e.response.status_code == 404:
                print("📍 لا توجد صفحات إضافية (انتهى الباجينيشن).")
                break
            else:
                print(f"⚠️ خطأ في {url}: {e}")
                break

        soup = BeautifulSoup(html, "html.parser")
        event_links = [urljoin(BASE_URL, a["href"]) for a in soup.select("a[href*='/event/']")]
        event_links = list(dict.fromkeys(event_links))  # إزالة التكرارات في الصفحة

        if not event_links:
            print("📍 لا مزيد من الأحداث في هذه الصفحة.")
            break

        for link in event_links:
            print(f"➡️ معالجة: {link}")
            extract_svg_from_event(link, downloaded_stadiums)

        page += 1

if __name__ == "__main__":
    crawl_all_events()
