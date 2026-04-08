import os
import re
from urllib.parse import urljoin
from playwright.sync_api import sync_playwright
from bs4 import BeautifulSoup

START_URL = "https://www.livefootballtickets.com/"
OUTDIR = "stadium_maps_all"
os.makedirs(OUTDIR, exist_ok=True)


def normalize_filename(name: str, max_length: int = 80) -> str:
    """حوّل اسم الاستاد لاسم ملف صالح"""
    name = re.sub(r"[^A-Za-z0-9_\-]+", "_", name.strip())
    return name[:max_length] or "stadium"


def scrape_event(page, event_url):
    print(f"\n➡️ Opening match: {event_url}")
    page.goto(event_url, timeout=60000, wait_until="domcontentloaded")
    page.wait_for_timeout(4000)

    html = page.content()
    soup = BeautifulSoup(html, "html.parser")

    # اسم الاستاد من <h2>
    stadium_name = "stadium"
    h2_tag = soup.find("h2", class_=lambda c: c and "text-ltg-black" in c)
    if h2_tag:
        stadium_name = h2_tag.get_text(strip=True)

    safe_name = normalize_filename(stadium_name)
    fname = f"{safe_name}.svg"
    path = os.path.join(OUTDIR, fname)

    # الخريطة
    wrapper = soup.find("div", id="stadiumWrapper")
    svg_tag = None
    if wrapper:
        svg_tag = wrapper.find("svg")
    if not svg_tag:
        svg_tag = soup.find("svg", id="stadium")

    if svg_tag:
        with open(path, "w", encoding="utf-8") as f:
            f.write(str(svg_tag))
        print(f"✅ Saved {path}")
    else:
        print("⚠️ No stadium SVG found in this match")


def crawl_competition(page, comp_url):
    """يسحب كل الماتشات من بطولة (مع صفحات الباجينيشن)"""
    print(f"\n🏆 Competition: {comp_url}")
    visited_pages = set()
    to_visit = [comp_url]

    while to_visit:
        url = to_visit.pop(0)
        if url in visited_pages:
            continue
        visited_pages.add(url)

        try:
            page.goto(url, timeout=60000, wait_until="domcontentloaded")
            html = page.content()
            soup = BeautifulSoup(html, "html.parser")

            # روابط الماتشات
            match_links = [
                urljoin(url, a["href"]) for a in soup.select("a[href*='/fixtures/']")
            ]
            match_links = list(dict.fromkeys(match_links))
            print(f"   ➡️ Found {len(match_links)} matches in {url}")

            for match_url in match_links:
                try:
                    scrape_event(page, match_url)
                except Exception as e:
                    print(f"❌ Error scraping {match_url}: {e}")

            # روابط pagination
            next_pages = [
                urljoin(url, a["href"]) for a in soup.select("a[href*='page-']")
            ]
            for np in next_pages:
                if np not in visited_pages:
                    to_visit.append(np)

        except Exception as e:
            print(f"❌ Error in {url}: {e}")


def crawl_all_events():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=False)
        page = browser.new_page(
            user_agent="Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                       "AppleWebKit/537.36 (KHTML, like Gecko) "
                       "Chrome/129.0.0.0 Safari/537.36"
        )

        print(f"➡️ Opening start page: {START_URL}")
        page.goto(START_URL, timeout=60000, wait_until="domcontentloaded")

        # روابط البطولات
        comp_links = page.eval_on_selector_all(
            "a[href*='-tickets.html']", "els => els.map(e => e.href)"
        )
        comp_links = list(dict.fromkeys(comp_links))
        print(f"🔍 Found {len(comp_links)} competitions")

        for comp_url in comp_links:
            try:
                crawl_competition(page, comp_url)
            except Exception as e:
                print(f"❌ Error in competition {comp_url}: {e}")

        browser.close()


if __name__ == "__main__":
    crawl_all_events()
