#!/usr/bin/env python3
"""
Static-export the Good Faith Exam WordPress site for GitHub Pages.

Crawls http://localhost:8882/, downloads every local asset it references
(CSS, JS, images, fonts), recursively follows url() references inside CSS,
and rewrites every absolute http://localhost:8882/ URL to a root-relative
path so the output works when served from a domain root.

Query strings (?ver=6.8) are stripped from both saved filenames and the
rewritten references so the files land at clean paths on disk.
"""

import os
import re
import sys
import urllib.request
import urllib.parse
from html.parser import HTMLParser

SRC = "http://localhost:8882"
OUT = sys.argv[1] if len(sys.argv) > 1 else "/tmp/gfe-static"

downloaded = set()
queue = []


def local_path(url):
    """Map an absolute site URL to a path inside OUT."""
    p = urllib.parse.urlsplit(url).path
    if p.endswith("/") or p == "":
        p = p + "index.html"
    return os.path.join(OUT, p.lstrip("/"))


def is_local(url):
    return url.startswith(SRC)


def normalize(url, base=SRC):
    """Absolutize + strip query/fragment. Returns None if not a local asset."""
    if not url:
        return None
    url = url.strip()
    if url.startswith(("data:", "mailto:", "tel:", "javascript:", "#")):
        return None
    url = urllib.parse.urljoin(base, url)
    if not is_local(url):
        return None
    s = urllib.parse.urlsplit(url)
    return urllib.parse.urlunsplit((s.scheme, s.netloc, s.path, "", ""))


def fetch(url):
    req = urllib.request.Request(url, headers={"User-Agent": "gfe-static-export"})
    with urllib.request.urlopen(req, timeout=30) as r:
        return r.read(), r.headers.get_content_type()


def save(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "wb") as f:
        f.write(data)


def rewrite(text):
    """Rewrite absolute localhost URLs -> root-relative, stripping ?ver= query strings."""
    # http://localhost:8882/foo/bar.css?ver=1.2  ->  /foo/bar.css
    text = re.sub(
        re.escape(SRC) + r"(/[^\s\"'\)>]*)",
        lambda m: m.group(1).split("?")[0].split("#")[0],
        text,
    )
    # Protocol-relative form, just in case
    text = re.sub(r"//localhost:8882(/[^\s\"'\)>]*)",
                  lambda m: m.group(1).split("?")[0], text)
    # JSON-escaped form inside inline <script> config:
    #   "http:\/\/localhost:8882\/wp-content\/..."  ->  "\/wp-content\/..."
    text = re.sub(
        r"http:\\/\\/localhost:8882((?:\\/[^\"\\]*)*)",
        lambda m: m.group(1) or "\\/",
        text,
    )
    return text


class AssetParser(HTMLParser):
    """Collect every local asset URL referenced by the page."""

    ATTRS = ("href", "src", "content", "data-src", "poster")

    def __init__(self):
        super().__init__()
        self.found = []

    def handle_starttag(self, tag, attrs):
        d = dict(attrs)
        for a in self.ATTRS:
            if a in d:
                # Only follow href for stylesheets/icons, not page links
                if a == "href" and tag == "a":
                    continue
                if a == "content" and tag != "meta":
                    continue
                u = normalize(d[a])
                if u:
                    self.found.append(u)
        # srcset: "url1 1x, url2 2x"
        for key in ("srcset", "data-srcset", "imagesrcset"):
            if key in d:
                for part in d[key].split(","):
                    u = normalize(part.strip().split(" ")[0])
                    if u:
                        self.found.append(u)


def enqueue(url):
    if url and url not in downloaded:
        downloaded.add(url)
        queue.append(url)


def main():
    print(f"Crawling {SRC} -> {OUT}\n")

    # 1. Front page
    html, _ = fetch(SRC + "/")
    text = html.decode("utf-8", "replace")

    parser = AssetParser()
    parser.feed(text)
    for u in parser.found:
        enqueue(u)

    save(os.path.join(OUT, "index.html"), rewrite(text).encode())
    print(f"  page  index.html  ({len(text):,} bytes, {len(queue)} assets queued)")

    # 2. Assets (CSS files can pull in more via url())
    css_re = re.compile(r"url\(\s*['\"]?([^'\")]+)['\"]?\s*\)")
    import_re = re.compile(r"@import\s+['\"]([^'\"]+)['\"]")

    ok = fail = 0
    while queue:
        url = queue.pop(0)
        try:
            data, ctype = fetch(url)
        except Exception as e:
            print(f"  MISS  {url.replace(SRC, '')}  ({e})")
            fail += 1
            continue

        path = local_path(url)

        if "css" in ctype or url.endswith(".css"):
            css = data.decode("utf-8", "replace")
            for m in list(css_re.finditer(css)) + list(import_re.finditer(css)):
                sub = normalize(m.group(1), base=url)
                if sub:
                    enqueue(sub)
            data = rewrite(css).encode()
        elif "javascript" in ctype or url.endswith(".js"):
            data = rewrite(data.decode("utf-8", "replace")).encode()
        elif "html" in ctype:
            # e.g. the canonical <link href="/"> re-queues the front page.
            # Without this branch the raw copy would overwrite the rewritten one.
            data = rewrite(data.decode("utf-8", "replace")).encode()

        save(path, data)
        ok += 1

    print(f"\nDone: {ok} assets saved, {fail} missing.")

    # Sanity check
    idx = os.path.join(OUT, "index.html")
    body = open(idx, encoding="utf-8").read()
    leftover = body.count("localhost:8882")
    print(f"index.html: {len(body):,} bytes, {leftover} leftover localhost refs")
    return 0 if leftover == 0 else 1


if __name__ == "__main__":
    sys.exit(main())
