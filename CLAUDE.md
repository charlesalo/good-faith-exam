## 🎯 Project: Good Faith Exam Website

**Build Goal**: Convert Figma design to WordPress + Elementor website

**Key Resources**:
- Figma File: https://www.figma.com/design/tfaKYb3ewGawF9KQLyRIf5/Dev-Exam--Copy-
- Project Brief: @PROJECT_BRIEF.md (detailed phases, design specs, implementation plan)
- Site URL: http://localhost:8882/
- Page Builder: Elementor v4.1.5 (already active)

**Build Checklist**:
- [x] Phase 1: Foundation & Theme Setup
- [x] Phase 2: Component Analysis & Design System
- [x] Phase 3: Header/Navigation
- [x] Phase 4: Hero Section
- [ ] Phase 5: Content Sections (5/11 done — Frame 103, 99, 54, 32, 46; next up: Frame 112 "Pricing")
- [ ] Phase 6: Footer
- [ ] Phase 7: Responsive Testing
- [ ] Phase 8: Optimization & Launch

See PROJECT_BRIEF.md for detailed scope. **Before writing any more Elementor page content, read the "Elementor Container Build Notes" section in PROJECT_BRIEF.md** — it documents several non-obvious Elementor container/flexbox behaviors (width defaults, responsive visibility control values, page template requirements) discovered while building the header in Phase 3. Skipping it means re-debugging the same issues.

Pages are built headlessly (no visual editor) via PHP scripts in `build-scripts/` that call Elementor's `Document::save()` through `studio wp eval-file`, using shared helpers in `build-scripts/helpers.php`. `01-header.php` through `07-who-this-is-for.php` are working reference implementations — `05`-`07` are the most relevant recent examples (they also document the Figma `/nodes` API rate-limit workarounds, see below). **Always use pixel widths, never `%`, for container `width`/`width_tablet`/`width_mobile`** — see Container Build Notes item #12 for why (percentage widths silently fail to constrain nested content). **Every section root must call the `site_max_width()` helper** (caps at Figma's 1440px canvas width, centers automatically — do not add an explicit `margin:auto`, see Build Notes #14–15).

**Figma API note**: `/v1/files/{key}/nodes` (the endpoint that returns full node trees with exact positions/padding/gaps) has been persistently rate-limited (429) for extended periods (15+ min), independent of which personal access token is used. `/v1/images` (asset export) and `/v1/me` are on separate, usually-unthrottled quotas — try those first if `/nodes` is down. When neither works, PROJECT_BRIEF.md documents an arithmetic-derivation fallback (Section 3/5) using the older cached outlines in `scratchpad/outlines/*.txt`, which give child box WIDTHxHEIGHT (not positions) for every frame.

---

@AGENTS.md
