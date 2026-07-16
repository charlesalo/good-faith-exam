# Good Faith Exam - Website Build Brief

**Project**: WordPress + Elementor website based on Figma design
**Status**: Phase 5 In Progress - Sections 1-5/11 Complete (Frame 103, 99, 54, 32, 46), building one at a time. Next: Section 6, Frame 112 "Pricing".
**Last Updated**: 2026-07-16

---

## 📋 Overview

Converting the "Good Faith Exam" Figma design into a fully functional WordPress website using Elementor page builder.

**Key Info:**
- **Site URL**: http://localhost:8882/
- **WordPress Version**: 7.0.1
- **PHP Version**: 8.4
- **Page Builder**: Elementor (v4.1.5) - Already Active ✓
- **Database**: SQLite (via WordPress Studio)
- **Admin Credentials**: admin / SQKlO8fRqwKIzkLZZDN8$KBC

---

## 🎨 Design Structure

### Figma File Details
- **File ID**: tfaKYb3ewGawF9KQLyRIf5
- **Canvas Name**: "Good Faith Exam"
- **Page Title**: "GFE - Who We Serve - Locations - Texas"
- **File Depth**: Single page design with nested components

### Page Sections (Top to Bottom) — Content Verified ✓

| # | Section | Frame ID (node) | Title / Purpose | Layout |
|---|---------|------------------|------------------|--------|
| 1 | Header/Nav | Menu (1:245) | Logo + nav links + "Contact Us" CTA | White bar, horizontal |
| 2 | Hero | Frame 33 (1:247) | "Good Faith Exams in Texas" + subhead + 3 CTA buttons | Navy bg, 2-col (text + green vector graphic) |
| 3 | What Is a GFE | Frame 103 (1:81) | Definition of a Good Faith Exam in Texas | 2-col: image left, text right |
| 4 | Why This Matters | Frame 99 (1:266) | Texas regulatory context | 2-col: text left, image right |
| 5 | What Makes It Defensible | Frame 54 (1:336) | 4 defensibility criteria in a green checklist card | 2-col: image left, white card right |
| 6 | How It Works | Frame 32 (1:350) | 4-step numbered process (Intake → Evaluation → Documentation → Move Forward) + 2 CTAs | Section header + 4-card row |
| 7 | Who This Is (and Isn't) For | Frame 46 (1:526) | Fit-checklist (green ✓) vs Not-a-fit checklist (navy card, red ✗) | Header + white "fit" card + navy "not fit" card |
| 8 | Pricing | Frame 112 (1:395) | "$27.99 Per Exam" + 5-point pricing checklist + 2 CTAs | 2-col: image left, gray card right |
| 9 | About Us | Frame 111 (1:594) | "Built by Clinic Operators (Nurse-Owned)" story + 2 CTAs, "We saw firsthand" vs "So we built" comparison cards | Header row + image bg with 2 overlaid cards |
| 10 | Who We Serve | Frame 113 (1:93) | 6-item icon grid of served business types | Header + green-bg icon grid card |
| 11 | Locations Across Texas | Frame 114 (1:883) | Metro areas + regional coverage + "We support" 3-item icon list | 2-col: text cards left, image + overlay card right |
| 12 | Risk Without Process | Frame 106 (1:1017) | Consequences of no clear process + "may:" checklist + 2 CTAs | Navy bg, 2-col: image left, text right |
| 13 | FAQ | Frame 107 (1:1228) | 11 accordion questions (1st expanded with answer shown) | Vertical accordion list |
| 14 | Footer/CTA | Footer (1:1333) | "Ready to Operate With Confidence?" CTA + contact info + copyright/legal links | 2-col CTA + contact, bottom legal bar |

**Total Page Height**: ~9901px · **13 content sections + header + footer**

---

## 🎨 Design Specifications — Verified from Figma Node Data

> ⚠️ **Correction from Phase 1**: The colors set initially (`#48EE37` green, `#182F50` navy) were slightly wrong due to a manual RGB→hex rounding error. Cross-referencing color values across all 13 frames confirmed the correct values below, and the **Elementor Kit has already been updated** to match.

### Color Palette (confirmed, now live in Elementor Kit)
| Swatch | Hex | Usage |
|--------|-----|-------|
| Brand Green | `#489737` | Headings accents, checkmarks, links, primary CTA text/fills, "fit" checklist |
| Dark Navy | `#18314F` | Body headings, primary CTA fills, hero/section dark backgrounds |
| Navy Alt | `#0A1D34` | "Not a fit" card background (Frame 46) — slightly darker navy variant |
| White | `#FFFFFF` | Card backgrounds, text-on-dark, CTA fills |
| Light Green BG | `#EEFFEA` | Checklist card backgrounds (Frame 54, Frame 113) |
| Light Blue BG | `#F2F8FF` | Pricing card inner panel, FAQ collapsed rows (Frame 112, 107) |
| Light Gray BG | `#F6F5F3` | Neutral card backgrounds (Frame 32 step cards, Frame 112 pricing card) |
| Icon Dark Green | `#154E08` | Fill for custom SVG icons in "Who We Serve" / "We support" grids |
| Red | `#CF1F25` | "✗" icon in the "not a fit" checklist |
| Body Gray | `#282828` | Secondary body copy, nav links |
| FAQ Text | `#1E1E1E` | FAQ answer body copy |

All 10 custom colors + 4 system colors are now registered as named swatches in Elementor (Site Settings → Global Colors) for consistent picking while building.

### Typography Scale (Plus Jakarta Sans throughout)
| Role | Size | Weight | Color | Where used |
|------|------|--------|-------|------------|
| Hero H1 | 56px | 800 (ExtraBold) | Green | Hero only |
| Section H2 | 48px | 800 | Navy or White (on dark bg) | Every section header |
| Card H3 | 40px | 800 | Navy | Frame 54, 112 sub-headers |
| Card H3 (sm) | 28px | 800 | Navy / White / Green | Card titles (Frame 46, 112) |
| FAQ Question | 24px | 800 | Navy | Frame 107 |
| Body Lead | 22px | 700 | Navy | Intro paragraphs under H2 |
| Body Lead (alt) | 20-24px | 700-800 | Navy/Green | Subheads, checklist items |
| Body Text | 16px | 400 | Navy/Gray | Paragraph copy |
| Button Label | 14px | 500 | White/Navy | All CTA buttons |
| Nav Link | 14px | 500 (700 active) | `#282828` (Green if active) | Header nav |

### Images/Assets
- **50+ image references** in Figma (hero graphic, section photos, background images on cards)
- **Action Required**: Export images from Figma per-section as we build (via Figma MCP or manual export), or source stock/client-provided photography as placeholders
- **Icons**: Mix of custom multi-path SVG icons (checkmarks, red X, category icons) — best approach is exporting each as SVG and embedding via Elementor's Icon widget or SVG upload, not recreating by hand

---

## 🧩 Component Library (Reusable Patterns)

These patterns repeat across sections — build each once as an Elementor **Saved Template/Global Widget** so styling stays consistent instead of rebuilding from scratch every section.

| Component | Description | Used in |
|-----------|-------------|---------|
| **Pill Button (2 variants)** | Fully-rounded (radius 1000px) button, 44px tall, label + `→` arrow. Variant A: navy fill/white text. Variant B: white fill/navy text (or transparent/white text on dark bg). Always appears in **pairs** (primary + secondary CTA side by side). | Hero, How It Works, Pricing, Risk section, Footer, About Us |
| **Section Header** | H2 (48px/800/navy or white) + supporting paragraph (16-22px) below it. First thing in nearly every section. | Almost all 13 sections |
| **Checklist Item (positive)** | Custom green checkmark icon (24-36px) + bold green or navy text (16-20px/700-800) | Frame 54, 106, 112, 111, 113, 114 |
| **Checklist Item (negative)** | Red circular icon with white X + white/bold text on navy card bg | Frame 46 ("not a fit" list) |
| **Numbered Step Card** | Rounded gray card (`#F6F5F3`), top image, numbered navy circle badge (1-4) + bold title + body text. **True sequence — numbering is meaningful here.** | Frame 32 "How It Works" (4 cards) |
| **Icon + Label Grid Item** | Custom SVG icon (36px) above/beside bold green label text, no border, sits in a light-green card as a grid | Frame 113 "Who We Serve" (6 items), Frame 114 "We support" (3 items) |
| **Comparison Card Pair** | Two side-by-side cards contrasting a "before/problem" state vs "after/solution" state, white cards on photo background | Frame 111 "We saw firsthand" vs "So we built" |
| **Fit / Not-Fit Card Pair** | White card ("great fit if") + Navy card ("may not be a fit if"), each with its own checklist variant | Frame 46 |
| **FAQ Accordion Row** | Pill-shaped row (radius 1000 when collapsed), question text (24px/800/navy) + circular toggle icon (42px). First item defaults expanded with white bg + answer visible; rest collapsed with light-blue bg (`#F2F8FF`) | Frame 107 (11 questions) |
| **Info Card on Image** | White rounded card overlaid on a background photo/image frame | Frame 114 (locations map), Frame 111 (about) |
| **Contact Row** | Small navy circle icon (24px) + label/value text, used in footer | Footer ("Visit Us", "Call Us") |

---

## 🔧 WordPress Setup Status

### ✅ Completed
- [x] WordPress Studio site running
- [x] Elementor plugin installed & active
- [x] Figma MCP configured (.mcp.json)
- [x] Admin access available
- [x] Database (SQLite) working

### ✅ Phase 1: Foundation (Page & Theme Setup) — COMPLETE
- [x] Created WordPress page (Post ID 8, "Good Faith Exams in Texas", slug `good-faith-exams-texas`), set as site front page
- [x] Configured Elementor Global Colors (Kit ID 7) and Typography (Plus Jakarta Sans, weights 400-800) — **colors corrected in Phase 2** (see note above; now `#489737` green / `#18314F` navy, plus 10 named custom swatches)
- [x] Verified responsive breakpoints: Elementor defaults (Mobile ≤767px, Tablet ≤1024px, Desktop 1025px+) already match the brief's strategy — no override needed
- **How it was done**: Elementor Kit settings were updated programmatically via `studio wp eval`, using Elementor's own `Kit::save()` document API (not raw DB writes) with `wp_set_current_user(1)` set first — `save()` silently no-ops without a current user context. Kit cache was cleared afterward via `Plugin::$instance->files_manager->clear_cache()`.

### ✅ Phase 2: Component Analysis & Design System — COMPLETE
- [x] Analyzed all 13 frames (11 content sections + header + footer) via Figma API `/nodes` endpoint, batch-fetched and parsed with a custom Python outline script (recursive walk → text/layout/color/image summary per node, saved to `outlines/*.txt` in scratchpad)
- [x] Identified and documented 11 reusable component patterns (see Component Library table above)
- [x] Corrected Elementor global colors (caught a manual RGB→hex rounding error from Phase 1) and expanded the palette from 3 to 11 named colors based on what's actually used across the design
- [x] Documented full typography scale (10 role/size/weight combinations) and complete section-by-section content map
- **Note**: Elementor "global style templates" (saved/reusable widget templates) will be created *while building* each component in Phase 3+, once actual widget structures exist to save — this is more reliable than pre-building templates with no real content.

### ✅ Phase 3: Build Header/Navigation — COMPLETE
- [x] Set page template to `elementor_canvas` (post meta `_wp_page_template`) so the active block theme (twentytwentyfive) stops wrapping Elementor content in its own header/footer/narrow content column
- [x] Exported the real logo from Figma (node `I1:245;1:792`) via the Images API and uploaded to Media Library (attachment ID 17)
- [x] Built the nav bar: logo (linked home) + 4 flat links (How It Works, Pricing, About Us, Who We Serve [green/bold, current-page indicator]) + 2 dropdown placeholders (Locations, Compliance — chevron-only, no submenu content yet, see Open Items) + navy pill "Contact Us" button, using Elementor's native `button`/`heading`/`image`/`container` widgets (no page builder UI — built headlessly via `wp eval-file` against Elementor's own `Document::save()` API)
- [x] Fixed dropdown chevron icons: initially used a unicode `⌄` character rendered via a `heading` widget, which looked too small/thin and mispositioned like a superscript. Replaced with Elementor's `icon` widget using Font Awesome `fas fa-chevron-down` (`selected_icon: {"value":"fas fa-chevron-down","library":"fa-solid"}`, confirmed bundled locally in the plugin) — renders as a proper, consistently-sized, correctly-centered chevron matching the reference design.
- [x] Verified visually at desktop (1440px), tablet (800px), and mobile (390px) via headless Chrome screenshots — nav links hide below 1024px, leaving just logo + Contact Us button
- [x] Nav links are anchor hrefs (`#how-it-works`, `#pricing`, `#about-us`, `#who-we-serve`, `#contact`) pointing at section IDs that don't exist yet — **when building each section in Phase 5, give its root container `_element_id` matching the anchor** (e.g. Frame 32 "How It Works" section needs `_element_id: how-it-works`) so the nav becomes functional automatically
- **See "Elementor Container Build Notes" below before starting Phase 4/5 — several non-obvious gotchas were debugged here that apply to every future section.**
- [x] **Revision (user feedback)**: header was rendering at 131px instead of Figma's exact 94px spec. Root cause: `nav_group`, `nav_links_row`, and `nav_dropdown` are all nested containers built via the `flex_container()` helper, which never set `padding` — Elementor's base CSS gives every container an un-zeroed 10px default padding on all sides, and it was **stacking through 3 nesting levels**, silently adding ~40-60px of invisible height with nothing visible to point at. Also corrected `header_root`'s own padding from 100px to the exact Figma value (108px horizontal), and the logo width from a guessed 210px to Figma's actual spec (245×54) — the logo was the tallest content element and had been undersized, so even after the padding fix the header was still short until this was corrected too. **Fixed at the helper level** (`flex_container()` in `helpers.php` now defaults every nested container to `padding: 0`, overridable via `$extra`) so Phase 5's 11 remaining sections don't inherit the same bug. Verified the final height (94px) by measuring pixel color transitions directly from a screenshot, the same technique used for the hero height fix.

### ✅ Phase 4: Build Hero Section — COMPLETE
- [x] Built Frame 33 (hero) in Elementor: navy background, "Good Faith Exams / in Texas" H1 (56px/800/green, `<br>` line break — confirmed `wp_kses` allows it in heading titles), white 700-weight subhead paragraph, 3 CTA buttons (1 white-filled primary, 2 transparent/white-outline "ghost" buttons — matches Figma's actual stroke data, confirmed via Figma API rather than guessed), all with a `fa-arrow-right` icon (`icon_align: 'row-reverse'` to place it after the text)
- [x] Exported the hero's decorative graphic from Figma (node `1:265`) — turned out to be a **Texas state silhouette**, not an abstract shape; uploaded to media library (attachment ID 30) and placed right-aligned, hidden on mobile
- [x] **Revision 1 (user feedback)**: "Good Faith Exams" (first line only) recolored to white — `title_color` still applies to the whole heading, so the fix wraps just that line in `<span style="color:#FFFFFF">...</span>` inline in the title HTML (confirmed the `style` attribute is allowed by `wp_kses` here, same allowance that lets `<br>` through). Texas graphic resized from 420px to the exact Figma spec (511×503, desktop) after user supplied the precise dimensions from Figma's own inspector panel.
- [x] **Revision 2 (user feedback, with exact Figma inspector values)**: Frame 34 (text column) corrected from 660px to its exact spec, 600px wide, gap 24 (was 28). Frame 33 (hero root) corrected to exact padding (108 horizontal / 87 vertical, was 100/80) and given `min_height: 530` + `flex_gap: 50`. Site-wide 1440px max-width cap added (see Build Notes #14) — previously both header and hero stretched full-bleed on screens wider than 1440px, not matching Figma's fixed-width canvas. The Texas graphic's "bleed" past the hero's bottom edge into the next section, visible in the Figma prototype, turned out to be **intentional Figma behavior**, not a bug — replicated by taking the image out of normal flex flow. Full details in Build Notes #15–17.
- [x] **Revision 3 (user feedback)**: hero section was still rendering at 677px instead of the exact 530px spec, because the `position: 'absolute'` + `_offset_*` settings had been set directly on the `image` widget — those controls are registered on the `container` element only and don't exist on widgets, so Elementor silently dropped them and the image was still a normal (height-growing) flex child. Fixed by wrapping the image in its own container and moving the absolute-positioning settings there (widgets can't be absolutely positioned directly — always wrap in a container first). Confirmed the fix by measuring the rendered navy section's pixel height directly from a screenshot (677px → exactly 530px). `flex_align_items: 'center'` on the hero root (already in place) now correctly centers the text block vertically within the exact 530px, since the image is no longer part of the flex flow it was centering against.
- [x] **Revision 4 (user feedback)**: fixing the height in Revision 3 required switching the image wrapper's positioning from right/top-flush to `position:absolute` with specific offsets — but the offsets used then (`right:0, top:0`) were a guess, not the actual Figma value, effectively moving the graphic from where it should be. User supplied the exact Figma inspector value (Vector position X=758, Y=87, measured from Frame 33's own top-left corner) — updated `_offset_orientation_h`/`_offset_x` to `'start'`/`758` and `_offset_y` to `87`. Verified with the same debug-border technique from Build Notes #15: a temporary 3px red border on the position wrapper confirmed its box lands at exactly (758, 87) relative to the section. (A naive pixel-color scan for the first non-navy pixel initially seemed to contradict this — off by ~160px — but that was a measurement artifact: Texas's shape is narrower at the top [panhandle] than at its western bulge lower down, so scanning only the first few rows caught the panhandle's edge, not the shape's true bounding-box edge. The debug border sidesteps this by measuring the invisible box, not the irregular graphic inside it.)
- [x] **Revision 5 (user question + feedback)**: user asked why the margin beyond 1440px was black in the Figma *prototype preview* but white on the live site. **Clarified this isn't part of the actual design** — Figma's prototype/presentation viewer (`figma.com/proto/...`) wraps the frame in its own tool chrome, and the area outside the frame is that viewer's background color (a Figma presentation setting), not something defined in the design data itself; there's no "correct" value to match here the way there was for pixel dimensions. User still wanted it applied to the live site as a real styling choice — set via the Elementor Kit's `body_background_background: 'classic'` / `body_background_color: '#000000'` (the same site-wide Kit mechanism used for the color palette in Phase 1), so it's centralized in one place rather than set per-section. Verified at 1920px (margins black) and exactly 1440px (no visible black, content fills edge-to-edge as expected).
- [x] Verified at desktop/tablet/mobile — buttons wrap to multiple rows below ~660px, image drops below text on tablet, image hides entirely on mobile
- **Three new bugs found and fixed, all documented in Container Build Notes below**: (1) button `background_color` silently became `null` because top-level `$var`s aren't truly global inside `wp eval-file` — use `const` instead; (2) primary button rendered with the wrong (global accent) color because `background_background: 'classic'` wasn't set alongside `background_color`; (3) **major finding** — percentage (`%`) width values on nested containers can fail to resolve and cause text to render at its unwrapped intrinsic width instead of wrapping, even though the container's own box is correctly sized (confirmed by inspecting a debug border). Fix: use pixel widths everywhere for container width overrides, never percentages.

#### Phase 5: Build Content Sections (11 sections, content/layout already documented above) — IN PROGRESS, building one at a time per user request
- [x] **Section 1/11 — Frame 103 "What Is a Good Faith Exam in Texas?"** (`build-scripts/03-what-is-gfe.php`): 2-col layout, rounded photo left (552×520, exported from Figma node `1:83`, attachment ID 54) + H2/lead/body text right. `min_height: 720` matches Figma's Frame 103 spec (renders ~739px in practice since text content needs slightly more vertical room than the image — min-height is a floor, not a hard cap, ~2.6% over is not visually significant). "in Texas?" recolored green via the same inline-`<span>` technique as the hero heading.
- [x] **Section 2/11 — Frame 99 "Why This Matters in Texas"** (`build-scripts/04-why-matters.php`): 2-col layout, text left (604px: H2 + one 20px/700 body paragraph — Figma had 2 more paragraphs but both are `visible:false` in the source, draft content not part of the actual design) + rounded photo right (561×582, exported from Figma node `1:335`, attachment ID 66).
- [x] **Revision (user feedback, with exact Figma inspector values)**: two bugs from guessing instead of reading Figma's actual numbers. (1) Assumed Frame 99's 108px position was symmetric left/right padding — it isn't: the frame is 1225px wide positioned at `Left: 108px`, so the right margin is `1440-108-1225=107px`. My symmetric 108/108 guess left only 1224px available for 1225px of content (604+60 gap+561), silently triggering `flex-wrap` and stacking the columns even at full desktop width — I'd "fixed" it by shrinking the gap to 58px, which worked visually but didn't match Figma. Corrected to the real asymmetric padding (108 left / 107 right) with Figma's actual 60px gap restored. (2) Section 2's background was set to white, but it should be `#F6F5F3` (light gray) — confirmed by checking Figma directly: Frame 99 has **no fill of its own** (`fills: []`), so what's visible is the **top-level page canvas's own fill**, which is `#F6F5F3` (confirmed via the canvas node's `fills`/`background` properties, not guessed). Section 1 (Frame 103) correctly looks white because *it* has an explicit `#FFFFFF` fill of its own sitting on top of that same gray canvas — confirmed the same way. **Rule for Sections 3-11: check each frame's own `fills` before defaulting to white — if empty, use `#F6F5F3`, not `#FFFFFF`.** Frame 54 (Section 3, not yet built) already confirmed to also have `fills: []`.
- [x] **Revision 2 (dimension audit, user-requested)**: user flagged "difference in the dimensions in the actual vs the figma design in sections 1 and 2" and asked for a close re-check. Pulled full recursive Figma node data for both frames (every child's `absoluteBoundingBox`, padding, gap, and text `style.fontSize`/`fontWeight`/`lineHeightPx`) and found two real bugs. (1) **Line-height was missing or wrong on all 5 text elements across both sections** (unset on 3, guessed at `1.5em`/`1.6em` on 2) — computing `lineHeightPx ÷ fontSize` from the real Figma data shows a consistent **1.26 ratio across every text style in the design**, not something to pick per-element by eye. Set all 5 to `1.26em`. (2) **Section 2 had an invented 80px top/bottom padding** ("for visual rhythm," since Figma doesn't specify inter-section spacing) that was overriding Figma's real spec — Frame 99 actually has `paddingTop`/`paddingBottom` both unset, and its declared 582px height already equals its tallest child (the image) with zero added space. Removed the padding (`[0,107,0,108]`). Result: Section 2 now renders at exactly **582px** (was 742px); Section 1 at 722px (720px target, 2px off from font rounding). **Rule for Sections 3-11: always compute `lineHeightPx ÷ fontSize` from the real node data rather than picking a plausible-looking line-height, and don't invent padding where Figma specifies none — check the frame's actual `paddingTop`/`paddingBottom` first.**
- [x] **Revision 3 (`/rewind` desync, user-caught)**: user ran Claude Code's `/rewind` and found it didn't undo the site's visual state. Root cause: `/rewind` only reverts file-level checkpoints (the PHP build scripts, this doc) — it has no visibility into the WordPress database, which is where Elementor's actual page content lives (`wp_postmeta._elementor_data` for post 8) and which only changes as a side effect of *running* a script via `studio wp eval-file` (a Bash call, not a file edit). The rewind reverted `03-what-is-gfe.php` and `04-why-matters.php` back to their pre-Revision-2 state (unset/wrong line-heights, the invented 80px padding) and deleted this changelog entry, but the database still held the fixed values from the last script run — so the live site kept rendering correctly while the source files silently drifted out of sync with it. Confirmed via direct DB query (`studio wp post meta get 8 _elementor_data`) before reapplying. **Lesson: after any `/rewind` in this project, diff the build-script files against the live `_elementor_data` before re-running anything — a stale file re-run will silently regress the site to the pre-fix state.** Reapplied both fixes; files and database now match again.
- [x] **Revision 4 (user feedback, with Figma screenshot)**: user flagged the whitespace above Section 2 looked wrong vs. Figma. Revision 2's zero-vertical-padding fix was half right: Frame 99 genuinely has no padding of its own, but it missed a **real 61px gap between the two FRAMES on the Figma canvas** — Frame 103 (Section 1) ends at `y=615+720=1335`, Frame 99 starts at `y=1396` (confirmed both from node data and the user's Figma inspector screenshot showing `Y: 1396`), and `1396-1335=61`. That space isn't inside either frame, but since Frame 99 has no fill and the canvas shows through as the same `#F6F5F3` gray, it reads as extra gray space above the row content, not a seam. Restored as top-only padding on Section 2 (`padding: [61,107,0,108]`) — bottom stays 0 until Section 3 is built and its own gap can be measured the same way (**don't assume symmetry** between rule to a padding value). **Rule for Sections 3-11: check the gap between each pair of adjacent frames' own `absoluteBoundingBox` Y coordinates, not just each frame's own internal padding — inter-frame canvas space is real and needs to be modeled explicitly, usually as top padding on the section below using its own background color.**
- [x] **Section 3/11 — Frame 54 "What Makes a Good Faith Exam Defensible?"** (`build-scripts/05-defensible.php`): 2-col layout, rounded photo left (594×454, attachment ID 75) + white card right (title with green "Defensible?", subtext, a light-green `#EEFFEA` checklist card, closing paragraph). **Built without the /nodes API** — see below.
- [x] **Figma `/v1/files/{key}/nodes` endpoint hit a sustained rate limit (429) that outlasted two different personal access tokens and ~15 minutes of backoff retries** (confirmed via `/v1/me` succeeding instantly on the new token — it's a per-file/expensive-endpoint cooldown, not a bad token). Worked around it with three independent, still-legitimate data sources instead of guessing: (1) the user's own Figma inspector panel screenshot for Frame 54's exact position/size/gap/padding (X=106, Y=2098, 1228×454 Hug, gap=40, padding=0); (2) the `/v1/images` export endpoint, which turned out to be on a **separate, non-throttled quota** — used to fetch the real photo (node guessed as `1:337`, confirmed correct because its exported pixel size, 1188×908, is exactly 594×454 at the requested scale=2); (3) a pre-existing Phase 2 structural outline (`scratchpad/outlines/Frame54.txt`) giving child box dimensions (but not positions/padding/gaps) for every nested frame, from which padding/gaps not directly available were derived by exact arithmetic (e.g. a 534×140 card containing a 474×80 child on all sides implies *exactly* 30px padding — both `534-2*30=474` and `140-2*30=80` check out, not a coincidence) rather than picked by eye. Inter-section gap to Section 2 computed the same way as Revision 4 (Frame 99 ends at `1978`, Frame 54 starts at `2098`, gap `120`, modeled as Section 3's top padding). **Also discovered the checklist here has no icon/vector children in Figma** — just one text node with 4 lines (`4 × 16px × 1.26 line-height ≈ 80.6px`, matching the 80px box almost exactly with ~zero inter-line gap) — so it's built as literal "•" bullets in a single widget, not the Component Library's icon+text row pattern used elsewhere. **Rule for Sections 4-11: if `/nodes` is still rate-limited, `/images` and `/me` are worth trying independently before giving up — they're on a different quota. Arithmetic-derived padding/gap values (exact integer divisions of known box sizes) are acceptable evidence, on par with a directly-read field, but should be flagged as derived in case a future `/nodes` read can confirm them outright.**
- [x] **Section 4/11 — Frame 32 "How It Works"** (`build-scripts/06-how-it-works.php`): centered header ("How " + green "It Works" — inferred two-tone from the user's earlier inspector screenshot showing green in that phrase, since the cached outline had flattened it to one color), 4-card row (each a photo + numbered navy badge + title + body, `#F6F5F3` card bg), 2 CTA buttons. **Built from a batch `/v1/images` sweep of node IDs 1:350-1:394 in one request** (confirmed as Frame 32's full subtree — 1:395 rendered as 1440×795, matching Frame 112 "Pricing" by creation order, not page order) — reading each returned export's actual pixel dimensions (÷2 for scale=2) reconstructed exact box sizes for every nested element directly, no arithmetic-inference needed this time. Confirmed exact: root 1440×750, card row 1226×377, each card 291.5×377, each photo 251.5×175, button row 543×44, buttons 254×44/277×44. Derived exactly from those: card gap 20, card padding 20, button gap 12, root horizontal padding 107. The 4 step photos (intake notes, reviewing a clipboard, check/X decision cards, patient consultation) were downloaded and visually confirmed as real design assets, not stock substitutes — attachment IDs 92-95. **Not derived — flagged as estimates**: root vertical padding (64/64) and the two internal gaps (header-to-cards 48, cards-to-buttons 40) — the images endpoint gives pixel *sizes*, not X/Y *position*, so vertical spacing between siblings can't be recovered from it the way Section 3's inspector screenshot allowed. Re-verify these three numbers if `/nodes` access or a fresh screenshot becomes available.
- [x] **Section 5/11 — Frame 46 "Who This Is (and Isn't) For"** (`build-scripts/07-who-this-is-for.php`): header column + white "fit" card (4 green-checkmark items) + navy `#0A1D34` "not fit" card (3 red-X items). **Both `/nodes` and `/images` were rate-limited for this section** (the large Section 4 sweep apparently used up enough quota to throttle the images endpoint too, even for a 3-id test batch) — built entirely from the pre-existing Phase 2 outline (`scratchpad/outlines/Frame46.txt`) using the same arithmetic-derivation method as Section 3: root 1238×353 (no `fill=` in the outline → confirmed `#F6F5F3` canvas bg like Sections 2-3); children 364+470+364=1198 leaves 40 over 2 gaps = 20 (clean); white card's 470→410 width reduction and navy card's 364→304 both imply the same 30px padding unit already seen in Section 3; item-row gaps in both cards derive cleanly to 20px from exact leftover-height division. Root horizontal padding = (1440-1238)/2 = 101 (exact). **Icons substituted**: the outline shows real custom Figma vector icons (`fi_14090371` green check, `fi_15526491` red X, Flaticon-style assets) but with both APIs down there was no way to export them — used Font Awesome `fa-check-circle`/`fa-times-circle` (confirmed these are the actual bundled names in this Elementor install — the newer FA6 `circle-check`/`circle-xmark` names silently no-op, logged a PHP warning and rendered nothing) at the same 28px size and confirmed colors as a stand-in. **Should be swapped for the real exported SVGs once Figma access returns.** Same vertical-padding caveat as Section 4 (root padding 64/64 and internal title-to-content gaps are estimates, not measured).
- [ ] Sections 6-11 (Frame 112 → 111 → 113 → 114 → 106 → 107) — not yet started
- **Revision (user feedback)**: Texas graphic's Figma-intentional bleed (Build Notes #16) was being hidden behind Section 1's white background instead of overlapping it. Cause: every `.e-con` defaults to `position:relative`, so Section 1 (a later sibling, its own stacking context) painted over the hero's absolutely-positioned graphic by default document order. Fixed with an explicit `z_index: 10` on the hero's image wrapper (container-only control, confirmed via source at `container.php` — maps to `--z-index`).
- **Known open issue (unresolved, deprioritized per user)**: while building Section 1, hit a mobile-only (≤767px) bug where text and an image visibly overflowed a container confirmed correctly-sized via debug border — survived every fix tried (`flex_align_items:stretch`, forcing `min-width:0` site-wide via a small custom plugin at `wp-content/plugins/gfe-custom-styles/`, reducing container nesting depth). Root cause not found. **Also relevant**: Figma only provides a single fixed 1440px desktop frame for every section — there is no separate tablet/mobile design to match, so all responsive behavior sitewide (breakpoint values, stacking, what's hidden) is this build's own adaptation, not a Figma spec. Given that, the pragmatic path for Sections 2-11 is a simpler/more defensive mobile structure rather than continuing to chase this exact mechanism.

#### Phase 6: Build Footer
- [ ] Recreate Footer component in Elementor
- [ ] Add footer content and links
- [ ] Style to match design

#### Phase 7: Testing & QA
- [ ] Test all sections on desktop (1920px+)
- [ ] Test all sections on tablet (768px - 1024px)
- [ ] Test all sections on mobile (375px - 480px)
- [ ] Check image quality and load times
- [ ] Verify typography rendering
- [ ] Test interactive elements (if any)
- [ ] Verify SEO basics (titles, meta, structure)

#### Phase 8: Optimization & Launch
- [ ] Optimize images for web
- [ ] Enable caching/performance optimizations
- [ ] Final visual QA against Figma
- [ ] Deploy to live environment (WordPress.com/Pressable if needed)

---

## 🛠️ Elementor Container Build Notes (learned the hard way in Phase 3)

**Build method**: This site is built headlessly — no Elementor visual editor. Pages are constructed by writing a PHP array matching Elementor's `_elementor_data` schema, then saving via `\Elementor\Plugin::$instance->documents->get($post_id)->save(['elements' => [...]])`. This works reliably but Elementor's container/flexbox CSS has several non-obvious behaviors that cost significant debugging time — documented here so Phase 4/5/6 don't repeat it.

1. **`wp_set_current_user(1)` is required before any `Document::save()` call.** `save()` checks `is_editable_by_current_user()` and returns `false` silently (no error) if there's no logged-in user context, which is the default in `wp eval`/`wp eval-file`.

2. **Every nested `container` defaults to `width: 100%`** (`.e-con{--width:100%}` in Elementor's base CSS). This is *not* true for widgets — only containers. Any container nested inside a flex row (e.g. a small "label + icon" wrapper) will force a line-wrap/stack unless you give it an explicit `width` (px). Figma's own frame dimensions are good values to reuse here.

3. **Always set `content_width: 'full'` on every container, including nested ones.** Leaving it unset defaults to `'boxed'`, which wraps children in an extra `.e-con-inner` div **and forces `flex-direction: column` on the outer wrapper** — the row layout silently breaks. `'full'` keeps a flat DOM and predictable flex behavior.

4. **To stop a flex child from growing/shrinking**, set `'_flex_size' => 'none'` in its settings (maps to `flex-grow:0; flex-shrink:0`). Without it, Elementor's default flex behavior can unevenly squeeze siblings (visible as text wrapping mid-word). This control is responsive: `_flex_size_tablet` / `_flex_size_mobile` can override it per-breakpoint (e.g. `'shrink'` to allow shrinking only on mobile).

5. **Responsive visibility control is `hide_{breakpoint}`** (e.g. `hide_tablet`, `hide_mobile`) but it's a SWITCHER control whose "on" value is **`'hidden-' . $breakpoint`** (e.g. `'hidden-tablet'`), not `'yes'`. Setting it to `'yes'` silently does nothing.

6. **The page needs `_wp_page_template` postmeta set to `elementor_canvas`** (`studio wp post meta update <id> _wp_page_template elementor_canvas`), otherwise the active block theme (twentytwentyfive) wraps Elementor's output in its own site header, footer, and a narrow `.entry-content` column — this was the very first bug hit and looks like "Elementor isn't working" when it's actually a template/theme-wrapping issue.

7. **Confirmed widget control names** (from reading plugin source directly, not guessing): `heading` → `title`, `link`, `header_size`, `title_color`, `typography_typography/_font_family/_font_size/_font_weight`. `button` → `text`, `link`, `size`, `background_color`, `button_text_color`, `border_radius` (DIMENSIONS shape), `text_padding` (DIMENSIONS shape), `align`. `image` → `image` (`{"url":...,"id":...}`), `image_size`, `link_to`, `link`, `width`.

8. **Verification workflow**: no visual editor access, so verify every change with headless Chrome screenshots: `"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless --disable-gpu --screenshot=out.png --window-size=W,H --hide-scrollbars "http://localhost:8882/"`, then read the PNG. Check desktop (1440), tablet (800), and mobile (390) each time. When layout looks wrong, fetch the actual generated CSS (`/wp-content/uploads/elementor/css/post-{id}.css`) rather than guessing — it shows exactly which CSS custom properties Elementor emitted from your settings.

9. **Figma image export**: `curl "https://api.figma.com/v1/images/{file_key}?ids={node_id}&format=png&scale=2" -H "X-FIGMA-TOKEN: ..."` returns a temporary S3 URL to download from. Find `node_id` by walking the cached JSON tree for the layer name (component-instance children have IDs like `I1:245;1:792`). Upload to WP via `studio wp media import <path> --title="..." --alt="..." --porcelain` (prints the new attachment ID).

10. **Use `const`, never top-level `$variables`, for values shared across functions in a build script.** `wp eval-file` executes the file's body inside a wrapper function, so top-level `$x = '#489737';` is *not* truly global — `global $x;` inside a function you define resolves to `null` silently (no error, no warning surfaced to the CLI). This cost a full debugging cycle: a button's `background_color` setting was being saved as literal `null`, which Elementor just... doesn't render (falls through to the global accent color) rather than erroring. `const GREEN = '#489737';` works correctly everywhere.

11. **`background_color` alone does nothing on the `button` widget (or likely any widget with a Background *group control*) — you must also set `background_background: 'classic'`.** Without it, the color control's value is stored but never applied; the button silently renders whatever the global/default background is (in our case the kit's accent color) instead of your override.

12. **Never use percentage (`%`) width values on nested containers — always use pixel values, including for `width_tablet` / `width_mobile` responsive overrides.** This was the single biggest time-sink in Phase 4: a paragraph inside 2-3 levels of nested flex containers, each set to `width: 100%`, rendered at its full *unwrapped* intrinsic width and overflowed straight past its own parent's visible boundary — confirmed with a temporary debug border that the parent container box was correctly sized while the text inside it simply refused to wrap. This is consistent with a known real CSS behavior: a percentage width can fail to resolve to a definite value when it depends on an ancestor whose own size is *also* a percentage (a "percentage of a percentage of a percentage..." chain), and the browser's fallback in that case is content-based auto-sizing, not 0 or the last known value. Swapping every nested `width`/`width_tablet`/`width_mobile` from `%` to an explicit `px` value fixed it immediately with no other changes needed. **Rule of thumb for Phase 5+: every container width, at every breakpoint, should be a concrete pixel number** (Figma's own frame dimensions are perfect for this, same as note #2 above). This includes the section root itself now that every section is capped at 1440px (see #14) — the *only* place `%` is still safe is leaving tablet/mobile width unset entirely, which falls through to the base CSS `width:100%` default (a genuinely single-level percentage against the viewport, not a chain).

13. **`heading` widget titles accept limited inline HTML** (confirmed via source: rendered through `wp_kses()` with a heading-specific allowed-tags list, not `esc_html()`), so a literal `<br>` inside the `title` string produces a real line break — useful for manually-set multi-line headlines like the hero's "Good Faith Exams<br>in Texas". The `style` attribute is also allowed (confirmed via `wp_kses_allowed_html('post')`), so `<span style="color:#FFFFFF">...</span>` works for recoloring part of a heading without a second widget.

14. **Every section root should be capped at Figma's canvas width (1440px), not left full-bleed.** Initially every section defaulted to `width:100%`, which stretched the whole page (header included) edge-to-edge on screens wider than 1440px — not matching the Figma design, which is a fixed 1440px canvas. Fix: a shared `site_max_width()` helper in `helpers.php` that sets `width: 1440px` (desktop-tier only, no `_tablet`/`_mobile` suffix — those keep defaulting to `width:100%`, which is correct since real tablet/mobile viewports are always narrower than 1440 anyway) on every section root's settings.

15. **Do not try to center a width-capped container with an explicit `margin: auto` via the `dim()`/DIMENSIONS control.** The control blindly concatenates `size` + `unit` with no awareness that `'auto'` is a CSS keyword, producing the literally invalid value `autopx`. The browser drops the whole invalid declaration, so the box silently sits flush-left instead of centering (no error, easy to miss). The fix was simply to **not** set margin at all: Elementor's own base CSS already ships `.e-con{--margin-left:auto;--margin-right:auto}` for exactly this scenario, so a width-capped container centers itself automatically the moment you stop fighting it with a broken override. Lesson: check what the base framework already does by default before adding an explicit override — verify via the generated CSS (`post-{id}.css`), not assumptions.

16. **Figma auto-layout frames can have children that intentionally escape the frame's own height** (visually "bleeding" into whatever comes after them in the flow), and this is easy to miss if you only look at the frame's declared `width x height` and assume everything must fit inside it. In this design, Frame 33 (hero) is fixed at 1440×530, but its decorative graphic is 503px tall starting near the very top of the frame's padding box — taller than the ~356px of vertical space actually available after padding, so it necessarily overflows past the frame's bottom edge into the next section. Reproducing this required **removing the image from normal flex flow** (`'position' => 'absolute'`, anchored via `_offset_orientation_h/v` + `_offset_x_end`/`_offset_y`) — a normal flex child would instead just grow its parent taller to fit, silently eliminating the bleed effect while still "fitting everything in," which looks plausible but doesn't match the design. When a design element looks like it's overflowing its container, check whether that's the actual intended layout before "fixing" it away.

17. **Elementor's `position: 'absolute'` control has no responsive variants** (confirmed: registered via `add_control`, not `add_responsive_control`), so an element can't be absolutely-positioned at desktop but normal-flow at tablet/mobile through settings alone. Where a bleed/overlap effect like #16 only makes sense at full desktop width, the pragmatic fix already used elsewhere in this build (mobile nav, mobile hero image) is to simply `hide_tablet`/`hide_mobile` the element rather than fight the layout at cramped widths it wasn't designed for.

18. **`position`/`_offset_orientation_h`/`_offset_x`/`_offset_orientation_v`/`_offset_y` are registered on the `container` element only — they do not exist on widgets (`image`, `heading`, `button`, etc).** Setting them directly on a widget's settings doesn't error, doesn't warn, and doesn't do anything — Elementor just silently ignores unrecognized keys. This produced a real bug: the hero image was set to `position:'absolute'` directly, which had zero effect, and the section rendered at 677px instead of the intended fixed 530px (the image was still a normal flex child, growing the parent to fit). Caught it by literally measuring the rendered section's height in pixels from a screenshot rather than trusting the settings I'd written. **Fix: to absolutely-position a widget, wrap it in a plain container first and put `position`/`_offset_*` on that wrapper**, not on the widget itself. General lesson: when an Elementor setting appears to have no visual effect, check the generated CSS (`post-{id}.css`) for the corresponding custom property before assuming a value/unit problem — its complete absence from the CSS means the *control itself* isn't valid for that element type, a different class of bug than the `autopx` case in #15.

19. **Every `.e-con` (container) carries an un-zeroed default padding of 10px on all sides from Elementor's base CSS, and it stacks through every level of nesting.** A 3-deep chain of plain wrapper containers (e.g. `nav_group > nav_links_row > nav_dropdown`, none of which were meant to have visible padding) silently added up to ~40-60px of extra height that had no visible element to point at — the header rendered 131px tall against a 94px spec, and nothing in the screenshot looked obviously wrong; the "extra" was empty padding on invisible wrapper boxes. **This is now fixed at the root: `flex_container()` in `helpers.php` defaults every container it builds to `padding: 0` (dim(0), overridable via the `$extra` array)** — so this bug class can't recur in Phase 5 as long as new sections keep using that helper rather than hand-rolling `'container_type' => 'flex'` settings arrays. If a section genuinely needs padding on a nested container, pass it explicitly; don't rely on the default. When a section's total height doesn't match its Figma spec and every individual element looks the right size, suspect stacked default padding on wrapper containers before anything else — measure the actual rendered height in pixels (crop + scan a screenshot, or note the y-coordinate where the background color changes) rather than trying to reason about it from the settings alone.

---

## 📱 Responsive Design Notes

- **Desktop**: Full width layout
- **Tablet**: Adjust spacing/padding, stack where needed
- **Mobile**: Single-column layout, optimize font sizes
- **Note**: Use Elementor's responsive controls for breakpoints

---

## 🖼️ Assets & Resources

### Images in Design
- Multiple image assets (50+ detected in Figma)
- **Action Required**: Export or source images before/during build
- **Tip**: Can use Figma's export feature or request from design team

### Fonts Required
- **Plus Jakarta Sans** — ✅ Confirmed live: auto-enqueued from Google Fonts by Elementor (weights 400-800), verified via `<link>` tag on rendered homepage

### Color Palette
See the verified table under **Design Specifications** above — 11 colors confirmed and already registered as named Elementor global colors (Site Settings → Global Colors). No further setup needed; pick them by name in the color picker while building.

---

## 🚀 Implementation Strategy

### Approach
1. **Section-by-section build** - Build one frame at a time, test responsiveness
2. **Elementor-first** - Use Elementor's visual builder for speed
3. **Design fidelity** - Match Figma specs as closely as possible
4. **Performance** - Optimize images and CSS as we go
5. **Testing** - Test on all devices at each phase

### Tools & Commands
```bash
# Check WordPress setup
studio status

# Access WP Admin
studio status  # Get auto-login URL

# Run WP-CLI commands
studio wp [command]

# Stop/Start site if needed
studio stop
studio start --skip-browser

# View site in browser
# Visit: http://localhost:8882/
```

---

## 📝 Next Steps

### Immediate (Next Session) — Phase 3: Header/Navigation
1. Build the Menu component in Elementor: logo image + nav links (How It Works, Pricing, About Us, Who We Serve [active/green], Locations [dropdown], Compliance [dropdown]) + navy pill "Contact Us" button
2. Reference `outlines/Menu.txt` in scratchpad for exact structure, or re-fetch node `1:245` if scratchpad was cleared
3. Then proceed to Phase 4 (Hero) using `outlines/Frame33` content already captured in this doc's Hero row

### Ongoing
1. Extract/source images from Figma per-section as each is built (don't batch this — do it section by section to keep momentum)
2. Export custom SVG icons per-section as needed (checkmarks, X icon, category icons)

### Implementation
1. Start Phase 1: Foundation
2. Build Header → Hero → Content sections → Footer
3. Continuous testing on responsive breakpoints

---

## 🔗 Important References

- **Figma File**: https://www.figma.com/design/tfaKYb3ewGawF9KQLyRIf5/Dev-Exam--Copy-?m=auto&t=Ixm5vD4ld3XEzMGz-6
- **Figma MCP Config**: `.mcp.json` (already configured)
- **WordPress Site**: http://localhost:8882/
- **Admin URL**: Check `studio status` for auto-login link

---

## 💡 Tips for Future Sessions

- **Token Management**: This brief captures all key info needed to resume work
- **Asset Organization**: Save extracted images to `/wp-content/uploads/figma-assets/`
- **Version Control**: Commit Elementor template changes regularly
- **Documentation**: Update this file as discovery happens

---

## ❓ Questions/Blockers

- **Resolved**: ~~Need detailed content for each frame~~ → All 13 frames analyzed, content documented above
- **Resolved**: ~~Font availability~~ → Plus Jakarta Sans confirmed live via Google Fonts
- **Open**: Image assets (50+) still need to be exported from Figma or sourced — plan is to handle this per-section during Phase 3+ build, not all upfront
- **Open**: Custom SVG icons (checkmarks, X icon, category icons) need exporting per-section as they're built

---

**Last Session**: 2026-07-16
**Ready to Continue**: Yes ✓ — Phase 5, Sections 1-5/11 complete (site-header, hero-section, what-is-gfe, why-matters, defensible, how-it-works, who-this-is-for all live on the page and match their build scripts in `build-scripts/`). Start at Section 6, Frame 112 "Pricing" (see the Phase 5 checklist above for full section list and node IDs). Two open items carried forward: (1) Sections 4-5's root vertical padding/internal gaps are flagged estimates, not measured — worth re-verifying if Figma API access improves; (2) Section 5's checklist icons are Font Awesome substitutes (`fa-check-circle`/`fa-times-circle`), not the real exported Figma SVGs — swap in the real assets if `/v1/images` becomes available for node range 1:526+.
