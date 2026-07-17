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
- [x] Phase 5: Content Sections (11/11 COMPLETE — all sections built with real photo assets; only 2 icon placeholders remain: Section 5's checklist icons and Section 8's 6 grid icons pending real Figma exports)
- [x] Phase 6: Footer (COMPLETE — all 14 sections live and feature-complete)
- [ ] Phase 7: Responsive Testing
- [ ] Phase 8: Optimization & Launch

See PROJECT_BRIEF.md for detailed scope. **Before writing any more Elementor page content, read the "Elementor Container Build Notes" section in PROJECT_BRIEF.md** — it documents several non-obvious Elementor container/flexbox behaviors (width defaults, responsive visibility control values, page template requirements) discovered while building the header in Phase 3. Skipping it means re-debugging the same issues.

Pages are built headlessly (no visual editor) via PHP scripts in `build-scripts/` that call Elementor's `Document::save()` through `studio wp eval-file`, using shared helpers in `build-scripts/helpers.php`. `01-header.php` through `07-who-this-is-for.php` are working reference implementations — `05`-`07` are the most relevant recent examples (they also document the Figma `/nodes` API rate-limit workarounds, see below). **Always use pixel widths, never `%`, for container `width`/`width_tablet`/`width_mobile`** — see Container Build Notes item #12 for why (percentage widths silently fail to constrain nested content). **Every section root must call the `site_max_width()` helper** (caps at Figma's 1440px canvas width, centers automatically — do not add an explicit `margin:auto`, see Build Notes #14–15).

**Figma API note**: `/v1/files/{key}/nodes` and `/v1/images` (asset export) have both been 429ing since Section 3 of this build. **Root cause found 2026-07-17**: this is NOT a transient rate limit — the Figma account is on the **Starter plan**, which has a hard, long-duration REST API quota. A direct fetch via the `figma-developer-mcp` CLI returned `Figma API rate limit hit (429). Retry after 266074 seconds` (~3.1 days, i.e. resets around 2026-07-20) with an explicit "Your starter plan has limited API access" message. This applies to the token account-wide regardless of which tool/client calls it (raw curl, MCP server, etc.) — retrying more often or switching tools will NOT help before the quota resets. `/v1/me` (account info) is on a separate, unthrottled quota and still works instantly — useful only for confirming the token itself is valid, not for getting design data. Until the quota resets, the fallback workflow is: ask the user for direct Figma inspector screenshots (Position/Auto-Layout panel), or use the arithmetic-derivation method (PROJECT_BRIEF.md Section 3/5) against the older cached outlines in `scratchpad/outlines/*.txt` (child box WIDTHxHEIGHT, no positions). Once past 2026-07-20, retry the REST API before falling back to screenshots. The Figma MCP server config in `.mcp.json` now points to the community `figma-developer-mcp` package (the previously-configured `@anthropic-ai/figma-mcp` was never a real npm package — confirmed 404, which is why `/mcp` reconnect always failed with `-32000`); Figma's own official Dev Mode MCP Server is not usable on this account (requires Professional/Organization/Enterprise, account is Starter). **Update 2026-07-17**: MCP now connects successfully (`mcp__figma__get_figma_data` / `download_figma_images` are live tools after running `/mcp`) — but it still calls the same rate-limited REST API under the same token, so it returns the same 429/quota error until 2026-07-20. Worth a quick `get_figma_data` call at the start of each session to check if the quota has reset before falling back to screenshots.

---

@AGENTS.md
