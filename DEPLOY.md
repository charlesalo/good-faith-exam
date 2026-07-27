# GitHub Pages Deployment — Good Faith Exam

This branch (`gh-pages`) holds the **static export** of the WordPress site, served at
**https://wp-good-faith-exam.chavbuilds.com**.

Do not edit files on this branch by hand — they are generated. Rebuild in WordPress
on `main`, re-export, and push.

---

## How the export works

The site is a single Elementor page (post ID 8) rendered with the `elementor_canvas`
template, so a full static copy is just `index.html` plus its assets. Export is done by
`deploy/export-static.py` on the `main` branch, which:

1. Fetches `http://localhost:8882/`
2. Collects every local asset it references (`src`, `href`, `srcset`, CSS `url()`, `@import`)
3. Recursively follows CSS for nested references (fonts, background images)
4. Rewrites every `http://localhost:8882/...` reference to a root-relative `/...` path,
   including the JSON-escaped form (`http:\/\/localhost:8882\/`) that Elementor emits
   inside its inline config `<script>`
5. Strips `?ver=` query strings so files land at clean paths

**Why not WP2Static:** it needs admin-UI interaction and adds a plugin to the site.
The script is deterministic, scriptable, and its output is verifiable against the live
site (see Verify below).

---

## Redeploy after changing the site

```bash
# 0. From the repo root, on main, with the Studio site running (studio status)

# 1. Export to a temp dir
python3 deploy/export-static.py /tmp/gfe-static

#    Expect: "Done: 59 assets saved" and "0 leftover localhost refs".
#    A non-zero leftover count means a URL form wasn't rewritten — fix before deploying.

# 2. Drop feeds / API dumps (not useful statically, and they leak the dev URL)
rm -rf /tmp/gfe-static/wp-json /tmp/gfe-static/feed /tmp/gfe-static/comments

# 3. Copy into the gh-pages worktree
#    IMPORTANT: never copy the export into the repo root — the live WordPress
#    install lives there and wp-content/ would be overwritten. Use a worktree:
git worktree add /tmp/gfe-ghpages gh-pages     # first time only
cp -R /tmp/gfe-static/. /tmp/gfe-ghpages/

# 4. Commit and push
cd /tmp/gfe-ghpages
git add -A
git commit -m "Redeploy static export"
git push origin gh-pages
```

GitHub Pages redeploys within ~1–2 minutes.

---

## Verify before pushing

Serve the export and compare it against the live WordPress site:

```bash
cd /tmp/gfe-static && python3 -m http.server 9911 &

# Visual: the two screenshots should be near-identical in size and content
CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
"$CHROME" --headless --disable-gpu --screenshot=/tmp/static.png \
  --window-size=1440,3000 --hide-scrollbars http://localhost:9911/
"$CHROME" --headless --disable-gpu --screenshot=/tmp/live.png \
  --window-size=1440,3000 --hide-scrollbars http://localhost:8882/

# Behavior: FAQ accordion default-open should match (12 false / 1 true on both)
"$CHROME" --headless --disable-gpu --virtual-time-budget=6000 \
  --dump-dom http://localhost:9911/ | grep -o 'aria-expanded="[a-z]*"' | sort | uniq -c
```

Both the FAQ accordion (default-open via `gfe-custom-styles` JS) and the mobile
hamburger nav are plain front-end JS, so they work unchanged in the static build.

---

## One-time GitHub setup

**Repo → Settings → Pages**
- Source: *Deploy from a branch*
- Branch: `gh-pages` / `/ (root)`
- Custom domain: `wp-good-faith-exam.chavbuilds.com` (populated from `CNAME`)
- Enforce HTTPS: on (available once the cert is issued, usually a few minutes)

**DNS at chavbuilds.com**

| Type  | Name                | Value                  |
|-------|---------------------|------------------------|
| CNAME | `wp-good-faith-exam` | `charlesalo.github.io` |

---

## What is / isn't in the static build

**Works:** every section, all images and fonts, the FAQ accordion, the mobile
hamburger nav, `FAQPage` JSON-LD schema, anchor-link navigation.

**Does not work (server-side, expected):** WP admin, search, comments, REST API,
`admin-ajax` endpoints, contact form submissions. The CTA buttons are anchor/`#`
links, so nothing on the page currently depends on a server round-trip.

---

## Files on this branch

| File | Purpose |
|------|---------|
| `CNAME` | Tells GitHub Pages which domain to serve — do not delete |
| `.nojekyll` | Disables Jekyll so `wp-content/` and files are served verbatim |
| `index.html` | The exported page |
| `wp-content/`, `wp-includes/` | Exported CSS, JS, images, fonts |

---

**Repository:** https://github.com/charlesalo/good-faith-exam
