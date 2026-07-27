# GitHub Pages Deployment — Good Faith Exam Website

This branch (`gh-pages`) is configured for static deployment to GitHub Pages at **wp-good-faith-exam.chavbuilds.com**.

## 📋 Prerequisites

- WP2Static plugin installed on local WordPress Studio site
- Git configured locally
- Access to DNS settings for chavbuilds.com domain

## 🚀 Deployment Steps

### Step 1: Export WordPress as Static HTML

1. **Login to WordPress admin**: http://localhost:8882/wp-admin
2. **Install WP2Static plugin**:
   ```bash
   studio wp plugin install wp2static --activate
   ```
3. **Configure WP2Static**:
   - Go to **WP2Static → Settings** in WordPress admin
   - Set **Crawl Start URL**: `http://localhost:8882/`
   - Set **Public Path** (export destination): `/tmp/wp2static-export/`
   - Enable all content types (posts, pages, custom content)
   - Under **Post Types**, ensure all sections are included
4. **Export the site**:
   - Click **WP2Static → Generate static files**
   - Wait for crawl to complete (should crawl all 14 sections + navigation)
5. **Download the exported files**:
   - Files will be in `/tmp/wp2static-export/`
   - Or use the plugin's download feature to get a ZIP

### Step 2: Prepare Files for GitHub Pages

```bash
# Navigate to project root (you should already be on gh-pages branch)
cd /Users/chav/Studio/good-faith-exam

# Copy ALL exported files into the root of this directory
# (This will include index.html, CSS, JS, images, etc.)
# Example if exporting to a folder:
cp -r /tmp/wp2static-export/* .

# Verify files are in place
ls -la
# Should show: index.html, css/, js/, wp-content/, etc.
```

### Step 3: Commit & Push to GitHub

```bash
# Make sure you're on gh-pages branch
git branch  # Should show * gh-pages

# Stage all files
git add -A

# Commit
git commit -m "Deploy static site export via WP2Static

- Exported WordPress site to static HTML/CSS/JS
- All 14 sections included (header + 12 content + footer)
- Ready for GitHub Pages deployment
- Custom domain: wp-good-faith-exam.chavbuilds.com"

# Push to GitHub
git push -u origin gh-pages
```

### Step 4: Configure GitHub Pages

1. Go to **GitHub Repository Settings → Pages**
2. Verify:
   - **Source**: Deploy from branch
   - **Branch**: `gh-pages` / `/ (root)`
   - **Custom domain**: Should auto-populate from CNAME file
3. Click **Save**
4. Wait for the green checkmark (deployment complete, usually 1-2 min)

### Step 5: Configure DNS

Add a CNAME record in your **chavbuilds.com** domain DNS settings:

| Type | Name | Value |
|------|------|-------|
| CNAME | wp-good-faith-exam | charlesalo.github.io |

**Where to add this:**
- If using Cloudflare, GoDaddy, Namecheap, etc. — go to DNS settings
- Point the `wp-good-faith-exam` subdomain to GitHub's CDN

### Step 6: Verify Deployment

1. Visit **wp-good-faith-exam.chavbuilds.com** in your browser
2. You should see the complete website with all sections
3. Check **GitHub Pages status** in Settings → Pages (look for green checkmark)
4. DNS may take 5-10 minutes to propagate globally

## 🔄 Redeploying After Updates

Every time you rebuild the WordPress site and want to update the live site:

```bash
# 1. Export from WordPress again via WP2Static (same as Step 1)
# 2. Copy new files to gh-pages directory
# 3. Push to GitHub:

git add -A
git commit -m "Update static export with latest changes"
git push origin gh-pages
```

GitHub Pages will auto-redeploy within 1-2 minutes.

## 📝 Notes

- **CNAME file** (`wp-good-faith-exam.chavbuilds.com`): tells GitHub which domain to serve this site on
- **.nojekyll file**: tells GitHub NOT to process with Jekyll (we want static files as-is)
- **Main branch** (main): still contains the WordPress build scripts and documentation
- **gh-pages branch**: contains ONLY the static exported site (no WordPress code)

## ⚠️ Important

- **Do NOT edit files directly on gh-pages** — always re-export from WordPress
- **Images & assets** must be included in the WP2Static export (check plugin settings)
- **Relative URLs** in exported HTML — WP2Static handles this automatically
- **Cache**: GitHub Pages caches aggressively — hard-refresh browser if updates don't appear

## Troubleshooting

**Site not appearing at custom domain?**
- Check DNS CNAME record is correct in your domain registrar
- Wait 5-10 minutes for DNS propagation
- Verify GitHub Pages shows green checkmark in Settings

**Images/CSS not loading?**
- Ensure WP2Static exported the full wp-content/ folder with assets
- Check browser console for 404 errors on missing files
- Re-export from WordPress and push again

**Pages show 404?**
- Verify index.html exists in root of gh-pages branch
- Check that all HTML files were exported by WP2Static
- Review WP2Static crawl log for errors

---

**Custom Domain**: wp-good-faith-exam.chavbuilds.com  
**Repository**: https://github.com/charlesalo/good-faith-exam  
**GitHub Pages Docs**: https://docs.github.com/en/pages
