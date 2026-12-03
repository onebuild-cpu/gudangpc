import urllib.request
import xml.etree.ElementTree as ET

HOST = "gudangpc.com"
KEY = "f29be7cee6844e189535828fcd701327"
KEY_LOCATION = f"https://{HOST}/{KEY}.txt"

SITEMAPS = [
    f"https://{HOST}/sitemap.xml",
    f"https://{HOST}/sitemap-articles.xml",
    f"https://{HOST}/sitemap-search.xml",
]

OUTPUT_FILE = "submit-indexnow.ps1"


def fetch_urls_from_sitemap(sitemap_url: str) -> list[str]:
    req = urllib.request.Request(
        sitemap_url,
        headers={"User-Agent": "Mozilla/5.0 (compatible; IndexNowGenerator/1.0)"},
    )
    with urllib.request.urlopen(req, timeout=15) as response:
        xml_bytes = response.read()

    root = ET.fromstring(xml_bytes)
    urls = []
    for elem in root.iter():
        if elem.tag.endswith("loc") and elem.text:
            clean_url = elem.text.strip()
            if clean_url.startswith(f"https://{HOST}"):
                urls.append(clean_url)
    return urls


def main() -> None:
    all_urls = []
    seen = set()

    for sm_url in SITEMAPS:
        try:
            found = fetch_urls_from_sitemap(sm_url)
            print(f"[OK] {sm_url} -> {len(found)} URLs")
            for u in found:
                if u not in seen:
                    seen.add(u)
                    all_urls.append(u)
        except Exception as exc:
            print(f"[WARN] Failed to fetch {sm_url}: {exc}")

    # IndexNow allows up to 10,000 URLs per POST request
    all_urls = all_urls[:10000]

    formatted_urls = ",\n".join(f'        "{u}"' for u in all_urls)

    ps_script = f"""$body = @{{
    host        = "{HOST}"
    key         = "{KEY}"
    keyLocation = "{KEY_LOCATION}"
    urlList     = @(
{formatted_urls}
    )
}} | ConvertTo-Json -Depth 4

Invoke-WebRequest -Uri "https://api.indexnow.org/indexnow" -Method Post -ContentType "application/json; charset=utf-8" -Body $body -UseBasicParsing | Select-Object StatusCode
"""

    with open(OUTPUT_FILE, "w", encoding="utf-8") as f:
        f.write(ps_script)

    print(f"\nGenerated {OUTPUT_FILE} with {len(all_urls)} unique URLs.")


if __name__ == "__main__":
    main()