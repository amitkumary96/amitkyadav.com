# amitkyadav.com • D2.1 execution checklist

**Execution status** — Phase 4B.1 local acceptance passed. See full Astro and Gutenberg evidence below.

Read this with [PROGRESS.md](PROGRESS.md) on [docs/website-progress](https://github.com/amitkumary96/amitkyadav.com/tree/docs/website-progress). This checklist supersedes earlier tool shortlists and rough time estimates. D2 is the chosen direction. D2.1 is the review reference. No approval to implement, install, deploy, send messages, merge or migrate is implied by these notes.

**Next action after Amit says start** — 4B.0 read-only preflight. First prove a safe PHP path, data isolation and rollback. Code work can proceed locally if the host is blocked. No write on a shared setting. No production or dramawala.com operation. Budget ₹0 incremental. Stop before any paid dependency, broader scope or model change and explain the decision to Amit.

## 1 · Evidence and handoff

- [x] P01 Read prior phases and inspect [Amit Write](amit-write/amit-write.php), local migration script, staging snapshot, D2.1 references and the four [workflow definitions](.github/workflows). Reviewed official references below.
- [x] P02 Select tools, define boundaries, tests, fallbacks and release order. Future checkboxes require evidence.
- [ ] P03 Confirm D2.1 interactions on the owner's phone and record changes before visual sign-off. Approval of staging strategy is separate from permission to start.
- [ ] P04 Before coding, check out a clean code worktree from an identified commit containing Amit Write. This planning directory is not a Git checkout. Make a non-deploying feature branch such as feature/d21-staging. Inspect workflow filters again before first push. Never push master or staging, dispatch publish/sync, or merge the documentation PR as a shortcut.

**What exists.** Staging Astro is at the staging root. The separate WordPress installation is at `https://staging.amitkyadav.com/editorlab/`. Earlier records show WP 7.2, PHP 8.2.37, MariaDB 12.3.4, Amit Write 0.1.2. Local MariaDB 12.3.2 restore passed 19 tables / 270 rows. The local migration rehearsal validated 46 blocks across eight source items, two published poems and six drafts. These are historical counts, not today's staging inventory. Mobile editor, preview, revisions and due publishing were exercised. Exact publication lag and automatic repair of a lost event remain unverified. No current hPanel settings were inspected during this planning pass.

**Portable reference.** Copy the standalone HTML privately to another laptop if needed. GitHub contains the plan, not the offline binaries or backups. Current files relative to the original workspace:

| File | SHA-256 |
|---|---|
| outputs/D21.html | 5F374E4929D2B5B6FA8DD20E60D42ECAB7DB2B30A2E8A0922C4ACED408039839 |
| outputs/Compare-D21.html | D9E9706EE8BBA336253F1CD332338FB058F0EA67919DE33C8D8720EF9F4C0C51 |

Use D21-home390.png, D21-home1440.png, D21-poem*, D21-lab* and D21-hindi* for visual checks. Recreate the layout in WordPress. Do not ship inline base64 assets, fake dates, generated portraits presented as Amit, sample articles, test credentials or the public translation lab. Before another laptop takes over, record the approved visual baseline in the code branch with cleared assets or transfer these files privately and verify hashes.

**Per change.** Fetch both docs at the branch head. Compare local files before editing. Preserve other changes. Record the code commit ID, affected check IDs, test result, rollback package, blocker, next action and suggested effort in PROGRESS.md. Tick here only after passing. Use the current file SHA for GitHub writes and read both files back. Mirror both in local outputs/. If interrupted, compare GitHub and local evidence. Mark an unpushed update pending. Never upload SQL, uploads, secrets, browser sessions, environment files, private backups or access links. No background sync exists.

## 2 · Architecture and tool decisions

```mermaid
flowchart LR
  A[Phone • Gutenberg] --> B[WordPress posts and revisions]
  W[Local research worker] -->|draft only| P[Editorial plugin]
  T[Telegram • approved action] --> P
  P --> B
  B --> C[Scheduled event or immediate publication]
  C --> D[Theme • lists • feed • sitemap • search]
  G[GitHub code] --> H[Local build and tests]
  H --> I[Reviewed theme and plugin ZIPs]
  I --> J[Staging editorlab only]
```

One WordPress installation per environment. One editorial store. GitHub carries code and docs. Publishing an article never triggers an Astro build. Keep the existing Astro tree available for rollback. No changes to shared registrars, DNS, account PHP, parent rewrite rules, shared caches, shared credentials or sibling databases.

| Area | Decision | Constraint / alternative |
|---|---|---|
| Runtime | WP 7.2 line with verified maintenance patch, core Gutenberg, PHP 8.4 supported patch, existing staging MariaDB | Verify real web runtime and plugins first. No standalone Gutenberg plugin, server Node or database upgrade. |
| Theme | Custom block theme amit-journal, theme.json v3, style.css, templates/index.html, parts, patterns, editor styles, CSS variables, plain JS | Native buttons and CSS scroll snap, no autoplay, no builder, Tailwind or carousel library. File templates can be overridden by DB customizations. Export or reconcile them before a release. |
| Domain logic | Modular amit-editorial plugin for metadata, routing, blocks, translation pairs, preview rules and search. Keep Amit Write shortcuts separate. | Its existing hardcoded editorlab guard is intentional. Keep it until an explicit per-environment allowlist is tested. Never remove the guard globally. Disable duplicate language filters. |
| Build | Existing Node 24 LTS locally, npm lockfile and npm ci. Plain WP-provided editor APIs, block.json API v3 and PHP render files. No JSX build required initially. | Local Node detected 24.22.3 and Playwright core 1.66.1. Pin matching runner/browser builds before tests. No change to Astro Node 22 workflows. |
| QA | Local isolated WP clone, PHP lint, PHPUnit 12.5 for plain PHP rules on 8.4, Playwright, axe-core, Chrome Lighthouse | PHP, Composer and Ollama were not found on PATH in planning. Check existing portable binaries. Docker CLI exists, engine readiness and images must be checked. Pin compatible versions and digests in the first setup commit. Avoid new global installs. Use portable PHP or a pinned local container. |
| Layout and media | Verify existing Literata, Plex Sans and Devanagari font identities, weights, shaping and redistribution licenses. Self-host WOFF2, inline original SVG controls. Core responsive attachments with WebP/JPEG. | AVIF only after thumbnail generation passes. No arbitrary SVG uploads. Do not load Instagram trackers on first paint. Use a poster and source link when embedding is unavailable. |
| Delivery | Versioned ZIP for each component, SHA-256 manifest, staged via authenticated WP admin at the exact path. No new broad Hostinger connector needed. | If admin upload fails, check limits and use only a verified path-restricted file manager. No root FTPS sync. A separate change is required for any unattended deploy. |

## 3 · Phase 4B in dependency order

### 4B.0 • Preflight and isolation — first work package

- [ ] G01 Record branch SHA, current theme and plugin versions, WP Site Health, exact home/siteurl, HTTPS and redirect path, folder mapping, independent database identity/prefix, cron list, timezone, robots/noindex, cache layers and recent error counts. Never log passwords. Confirm staging origin and path before each write. Stop on redirects outside editorlab.
- [ ] G02 Check editorlab disk/inodes, memory, file and POST sizes, request timeout, PHP workers, extensions including mysqli, curl, mbstring, intl, GD/Imagick, fileinfo and ZIP, REST permalinks, loopback, scheduled calls, ability to upload and roll back. Plan quotas may be shared. Do not load-test the shared host. Record unavailable metrics as unknown.
- [x] G03 Create fresh dated private SQL + files including uploads, hidden config, plugins and theme. Verify checksums and restore to an offline clone with mail, external requests, analytics, scheduled events and webhooks disabled. Match table counts, sample media, published/draft state and admin access. Keep previous theme and ZIPs ready. Never assume the Phase 1 copy includes later work.
- [x] G04 PHP 8.2 upstream support ended 31 Dec 2026. Confirm actual runtime or documented vendor coverage. Test 8.4 on the clone first. With staging execution authorized, use only a proven editorlab folder override if required. Preserve the original local .htaccess contents including rewrite rules. Hostinger documents a folder handler but does not carry over PHP options/extensions. Check web Site Health again, not just CLI. Verify login, upload, REST, preview, feed, cron, no fatal errors. Restore only the saved folder configuration on failure. If isolation cannot be proved, stay local and ask Hostinger about scope.
- [ ] G05 Confirm current access restrictions and noindex. Noindex does not restrict visitors. Preserve private draft authorization. Check that any staging access gate allows the legitimate cron path without exposing admin. No public debug logs. Confirm the previously visible staging credential was replaced privately before privileged sessions.
- [x] G06 Record a pass/fail table and package size limits. A failed host gate blocks deployment, not independent local work.

### 4B.1 • Content contract and migration tests

- [ ] C01 Standard posts, one required primary category engineer / poet / story / life. Display Technology / Poetry / Stories / Life. Use separate topic taxonomy for AI, tools, engineering, QA, tutorials. Do not let extra topics change permalinks. Pages for About and static content. Contact in footer. Add sections via a validated registry, labels and feature flags.
- [ ] C02 Register typed, sanitized post meta with authorization and revision support as appropriate. Store language, translation group, source version and review state, Roman override, series and chapter order, sources with dates, original media URL, audio attachment, pin rank and optional summary. Keep core title, excerpt, author, thumbnail, dates and status. Use attachment IDs and environment URL helpers. Keep private fields out of anonymous REST responses. Never use a nonce as authorization.
- [ ] C03 Backfill from astro_path, astro_lang, series_name and series_order. Preserve astro_source privately. Preserve legacy hi-Latn separately from English. Do not run the old migration script directly on a live DB. It assumes a category/slug layout and changes permalink settings. Dry-run a manifest keyed by stable path, source checksum and attachment ID mapping. Rerun without duplicating records. Report conflicts rather than overwriting newer edits.
- [x] C04 Confirm the two poems /poet/rat-aur-tum/ and /poet/jo-soya-nahi/ retain title, body, whitespace and date. Verify six drafts stay private, chapters 1–3 stay ordered, audio, gallery, alt text, captions, code, callout, OG and video links survive. Validate Gutenberg save/reopen and revision restore. No test fixture goes live.

### 4B.2 • Languages and publishing

- [ ] L01 Two linked WP posts for independent Hindi/English editorial versions. Use a group UUID with one active post per language, validate reciprocal links, concurrent creation, trash and restore. Enforce uniqueness with a small mapping table keyed by group + language and unique post ID if concurrent writers can create pairs. No full-site auto-translation. Avoid depending on the paid Polylang Site Editor navigation workflow. Core translation strings + editable labels, no paid plugin.
- [ ] L02 Preserve public legacy paths first. For new articles use /technology/slug/ and /hi/technology/slug/ as the first fixtures. Give translated records distinct internal slugs, resolve public path through an explicit mapping and test collisions against pages, feeds, paging, canonical redirects and previews. Rewrite only within the WP base. Flush once on registration changes. Never rewrite the staging root. Use separate self-canonicals, reciprocal hreflang only for published equivalents. Roman Hindi is a reading mode, not a duplicate indexed article.
- [ ] L03 UI locale independent of article language. Technology defaults English, Poetry Hindi, Life and Stories explicit author choice. Port and test the existing ScriptToggle/transliterate rules for Devanagari to Roman, preserving inline elements, code, line breaks and links. Add manual overrides. Test रात / raat / rat and both poems. English meaning is a separate reviewed work. No automatic translation of poetry by default.
- [ ] L04 Author writes original → optional separate draft → edit → authenticated same-theme preview of each version / both → approve → publish original or release approved pair. The original can publish alone. Tie review to source and target content fingerprints including title, blocks, media, categories and metadata. Stale or restored content requires review. Keep the last approved public translation until replaced or explicitly withdrawn. Never expose a pending draft in switchers, OG, search, feeds or sitemaps. Pair release checks both before publishing and reconciles partial failure with a clear status. Do not promise atomic dual publication.
- [ ] L05 Native Gutenberg save, autosave, preview and revisions remain the manual path. Keep a clear preview step before final confirmation and verify it references the latest saved content. Use the same validation for mobile and approved bot actions. Check role capabilities and ownership. Schedule via native future posts in UTC, display Asia/Kolkata, verify site timezone before any change. Preserve existing one-minute job. Do not disable page-triggered cron until the scheduled path has passed separate checks.

### 4B.3 • D2.1 screens

- [ ] U01 Extract D2.1 tokens for warm paper, deep teal, accent, spacing, radii, light/dark modes and editorial fonts. Header, mobile menu, locale, theme, author, footer, social, contact and search. Use approved photo or initials. No dead buttons, placeholders, false dates or empty sections.
- [ ] U02 Dynamic home. Pinned eligible post then newest AI fallback then newest eligible post. Maximum four features, explicit previous/next, swipe, keyboard, meaningful labels, no autoplay. Two other recent AI items and a distinct poetry area. Six more items then URL-backed pagination. Deduplicate by translation group within the default page, deterministic order by date then ID. Explicit topic filters return all matching posts. Test 0, 1, 3 and many posts and very long titles.
- [ ] U03 Single post template with author, real published and materially updated dates, summary, reading time from cleaned language-specific text, share/copy canonical link, related posts and previous/next. Reading progress, text size, saved posts and position are optional local preferences with a storage-denied fallback. No admin or private content stored. No cross-device reader sync. Use native Web Share only when available. Restore filters and scroll on Back.
- [ ] U04 Poetry line breaks, reviewed language modes and author recording via core audio. Device voice optional and clearly labelled. Stories with accessible chapter index, missing chapter fallback and continue reading. Life with lazy gallery, zoom, caption, source link and optional click-to-load embed. AI with takeaways, citations and correction date. QA with escaped code, copy and long-line scrolling. Auto table of contents only for long structured articles.
- [ ] U05 Archive by date, filters, saved, search, About, privacy information, 404, loading/error/no results, broken covers and offline feedback. Keep newsletter hidden until Phase 9. Public pages must work without JS for reading and navigation.
- [ ] U06 Search starts with a server-rendered GET page and bounded WP REST enhancement, paginated WP queries and normalized public title/alias/topic matching. Exact token handling for AI and QA, not substring search. Normalize Unicode, support curated Hindi/Roman aliases. Provide a non-JS form. No full-content download on first paint. Test AI excludes Chai/train, raat finds रात और तुम, Hindi spelling variants and unpublish. If query latency misses budget on local 2,000-post fixtures, use a rebuildable indexed token table with visibility rechecks. MiniSearch stays deferred because its index lives in memory.

### 4B.4 • Local validation and authorized staging delivery

- [ ] D01 Run isolated tests and build allowlisted archives excluding dependencies, secrets, debug logs, SQL and sample data. Verify paths and hashes. Compare theme options and existing Site Editor DB overrides. Package only the new theme and necessary plugins. Start schema changes additive and reversible.
- [ ] D02 After G01–G06 and local acceptance, install inactive packages inside editorlab only. Enable dependency plugin first, preview theme then activate on staging. Verify paths, admin health and cache. On errors revert to the previous theme then previous compatible plugins. Preserve new author content. Do not blindly restore a stale DB over edits.
- [ ] D03 Repeat Phase 2 and 3 with a disposable staging post. Mobile keyboard, gallery picker, caption, draft, autosave, interruption, preview, edit, publish, withdraw, restore, schedule, change time, cancel. Verify anonymous article, home, search, REST, RSS and cache before/after. Take timestamps. Confirm missed task recovery with a clone, not by disabling host cron. Remove test visibility, log outcomes, obtain owner review.

## 4 · Phase 5 release checks

| ID | Exit condition and failure action |
|---|---|
| Q1 | Playwright on 320/390/768/1024/1440, Chromium, WebKit and Firefox where available. Compare both themes, key pages and Hindi line wraps to approved screenshots. Actual phone keyboard, gallery, share, zoom, landscape and back gestures require owner device evidence. |
| Q2 | WCAG 2.2 AA goal. axe-core plus keyboard, focus return, Escape, skip link, TalkBack or VoiceOver, 200% zoom, reduced motion, alt text and contrasting images. Aim 44×44 CSS px touch targets as a design choice. Automated checks alone cannot certify accessibility. |
| Q3 | Three repeatable mobile Lighthouse runs on representative routes, record median, device and cache state. Aim 95+ per applicable category. Staging noindex is intentional. Evaluate indexing on an isolated release fixture. Field p75 goals LCP ≤2.5s, INP ≤200ms, CLS ≤0.1 only after real traffic. Size images, eager lead, lazy below fold, defer nonessential JS. |
| Q4 | Test stale page and withdrawal. First use uncached baseline. Inspect existing LiteSpeed/CDN before enabling anything. Exclude admin, previews, logged-in pages, private REST, schedule routes and feeds from shared caching. Separate locale variants. Purge only affected editorlab URLs on changes. No shared server purge. |
| Q5 | Inventory canonical paths, tags, series, /engineer/, /poet/, /story/, /life/, /rss.xml, media, about, archive, contact and 404. Same URL where possible, otherwise one-hop permanent redirects to the corresponding equivalent. Test sitemap, both language links, OG, structured article data and feeds. Keep drafts out. No global robots change. |
| Q6 | Timed rollback rehearsal on a clone. Include file manifest, DB backup, expected counts, media hashes, old theme, change journal and recheck latest content. For three scheduled tests target no early publication and verify by 120 seconds after due. Measure actual delay, alert on failure. This is a proposed threshold. |

- [ ] Q1 functional and visual evidence
- [ ] Q2 accessibility evidence
- [ ] Q3 performance baseline
- [ ] Q4 cache isolation and invalidation
- [ ] Q5 URL and visibility matrix
- [ ] Q6 backup, rollback and schedule evidence

**Production remains out of scope.** A future owner-authorized release needs a separate plan after observing the then-current source. Rehearse importing only the authoritative content and approved media into a clean target. Freeze edits briefly or reconcile deltas by checksum. Never promote staging SQL, test uploads, staging account data, cron jobs or API keys. Hostinger staging Publish replaces live files and DB. Do not use it for this separate Astro/WordPress setup. Preserve the old deployment, isolate nested directories, migrate serialized settings with scoped WP-CLI dry-run only if available. Confirm approvals, switch control, URL checks and rollback before cutover. The old 2–4 hour estimate is not a commitment.

## 5 · Later phases and cost boundaries

- [ ] 6A Telegram Bot API via separate staging bot and HTTPS webhook on the plugin. No public deployment during planning. A private owner chat ID and user ID, secret header, random short opaque callback IDs within 64 bytes, expiry and capability checks are mandatory. Never send credentials in URLs to the reader. Preview link requires WP sign-in. Acknowledge taps quickly, deduplicate update ID and atomically claim one action for the exact fingerprint. Webhook and polling are alternatives. Telegram retains pending updates for at most 24 hours, so store the durable decision state in WP.
- [ ] 6B State machine draft → in review → approved now / scheduled / rejected / superseded → published or failed. Provide Publish Now, Review, Schedule via date/time buttons and preset, Regenerate and Reject. Display IST and UTC. Confirmation for ambiguous custom time. On edits invalidate approval and move an approved future item back to draft before it can publish. A plugin-owned scheduled action must revalidate at execution before invoking the common publish service. Do not leave an independent core future event for that bot draft. Test retries, races, changed terms/media, expired buttons, duplicate schedule and missing event. Use unique event args, reconciliation and bounded retries, then manual alert. Report success only after anonymous URL verification. Manual publishing remains independent if Telegram fails.
- [ ] 7A Research via approved official feeds, e.g. OpenAI, Google and model project release feeds only after feed and reuse checks. Validate original URLs and dates, source attribution and duplicates by canonical URL + topic. Allowlist HTTPS sources, limit redirects, size and duration, treat retrieved content as untrusted text. No arbitrary tool actions from feeds. One lead draft per day maximum. Skip weak or unverified news. Publish only after review.
- [ ] 7B Selected zero-fee experiment: Node 24 worker under Windows Task Scheduler on owner's machine, local Ollama with Qwen3 4B as first candidate. Keep service loopback only. Fetch jobs outbound over HTTPS with revocable, draft-only WP integration credentials. No admin key. Machine reports 16 GiB RAM, model download around 2.5 GB, runtime memory and speed untested. Benchmark Hindi, source fidelity, 10 representative drafts and cold start before adopting. Reject unsupported claims and regressions. Pin accepted model digest. If offline queue for next start and expire stale news. No always-on free inference guarantee. Without a reliable worker use curated source links and manual drafting. No paid fallback.
- [ ] 7C Translation adapter uses the same private draft path. Offer side-by-side review, no automatic publication. Original and translation revisions independent. Permit manual translation with no model installed. Do not silently upload unpublished text to hosted AI.
- [ ] 8 Measure readership using aggregated data only after approval. Define reach metric and timezone first, compare equivalent days and topics. Do not hardcode 07:00 as an optimum. No external tracking by default.
- [ ] 9 RSS first. Brevo free tier only as an optional later mail adapter, currently 300 sends per day, no rollover. Confirm actual account eligibility, branding, domain verification, sender authentication, consent, unsubscribe, suppression and quota before use. Domain changes require separate scope. No live form or addresses during staging. If quota or permissions fail retain RSS and hide signup.

## 6 · Low-token execution protocol

Use one task ID per bounded change. Read only that section, current progress and touched source files. Reuse the same five viewports, eight migration cases and compact logs. Parallelize read-only tests and independent UI tasks. Serialize schema edits, deployment, scheduled test posts and GitHub doc writes. Start with the lower-cost available model for inventories, documentation, CSS, fixtures and repeatable tests. Before switching to higher reasoning for routing, concurrent approvals, migration or rollback, tell Amit the concrete risk and wait for his model choice. No automatic switch. If a validation fails, make one reasoned fix, rerun the focused check and record any unresolved issue before expanding scope.

**Record format**

| Date | Task ID | Code SHA / package | Test and evidence | Rollback | Pending / next |
|---|---|---|---|---|---|
| 2027-01-02 | P01–P02 | Docs only | Sources and local records checked | No runtime change | Await explicit start, then G01 |

## 7 · Official references checked 2027-01-02

Recheck volatile versions, free quotas and actual plan limits at the relevant gate. The next person need not repeat the entire survey.

- [PHP end of life](https://www.php.net/eol.php)
- [Supported branches](https://www.php.net/supported-versions.php)
- [WP requirements](https://wordpress.org/about/requirements/)
- [Compatibility matrix](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/)
- [Release archive](https://wordpress.org/download/releases/)
- [Hostinger subfolder PHP](https://www.hostinger.com/support/4047803-how-to-change-the-php-version-for-subfolders-or-subdomains-in-hostinger/)
- [Resource usage](https://www.hostinger.com/support/2436138-how-to-check-resource-usage-in-hostinger/)
- [Staging overwrite](https://www.hostinger.com/support/5720286-how-to-create-a-wordpress-staging-environment-in-hostinger/)
- [Backups](https://developer.wordpress.org/advanced-administration/security/backup/)
- [Theme files](https://developer.wordpress.org/themes/core-concepts/theme-structure/)
- [Template precedence](https://developer.wordpress.org/themes/templates/templates/)
- [Theme JSON v3](https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/theme-json-living/)
- [Block metadata](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/)
- [Revisioned meta](https://developer.wordpress.org/reference/functions/register_meta/)
- [REST fields](https://developer.wordpress.org/rest-api/extending-the-rest-api/modifying-responses/)
- [Nonces and permissions](https://developer.wordpress.org/apis/security/nonces/)
- [REST auth](https://developer.wordpress.org/rest-api/using-the-rest-api/authentication/)
- [Rewrite rules](https://developer.wordpress.org/reference/functions/add_rewrite_rule/)
- [Polylang Pro workflow](https://polylang.pro/documentation/support/guides/multilingual-navigation-site-editor/)
- [Multilingual URLs](https://developers.google.com/search/docs/specialty/international/localized-versions)
- [Noindex](https://developers.google.com/search/docs/crawling-indexing/block-indexing)
- [URL changes](https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes)
- [WP query](https://developer.wordpress.org/reference/classes/wp_query/)
- [MiniSearch](https://github.com/lucaong/minisearch)
- [Images](https://make.wordpress.org/core/2024/02/23/wordpress-6-5-adds-avif-support/)
- [Cache options](https://docs.litespeedtech.com/lscache/lscwp/cache/)
- [WP cron](https://developer.wordpress.org/plugins/cron/hooking-wp-cron-into-the-system-task-scheduler/)
- [Event deduplication](https://developer.wordpress.org/reference/functions/wp_schedule_single_event/)
- [WP-CLI dry run](https://developer.wordpress.org/cli/commands/search-replace/)
- [Branch triggers](https://docs.github.com/en/actions/how-tos/write-workflows/choose-when-workflows-run/trigger-a-workflow)
- [Node LTS](https://nodejs.org/en/about/previous-releases)
- [PHPUnit](https://phpunit.de/supported-versions.html)
- [Playwright and axe](https://playwright.dev/docs/accessibility-testing)
- [WCAG](https://www.w3.org/TR/WCAG22/)
- [Core Web Vitals](https://web.dev/articles/vitals)
- [Telegram API](https://core.telegram.org/bots/api)
- [Safe HTTP](https://developer.wordpress.org/reference/functions/wp_safe_remote_get/)
- [Model card](https://huggingface.co/Qwen/Qwen3-4B)
- [Ollama package](https://ollama.com/library/qwen3:4b)
- [Ollama settings](https://docs.ollama.com/faq)
- [Mail quota](https://help.brevo.com/hc/en-us/articles/208580669-FAQs-What-are-the-limits-of-the-Free-plan)

## Phase 4B.0 • staging preflight evidence

- REST index, authenticated Site Health and RSS returned HTTP 200. Site URL and Home URL both resolve to HTTPS staging.amitkyadav.com/editorlab. WordPress and uploads are under public_html/staging/editorlab.
- WP 7.2, Ipsum 1.0, Amit Write 0.1.2, PHP 8.2.37, MariaDB 12.3.4 with mysqli. Imagick active. PHP memory, upload and POST limits each 1536M. Execution limit 360 seconds. Site timezone +00:00. Actual permalink /%postname%/. WP_DEBUG and WP_CACHE disabled. Server/CDN cache needs separate verification.
- Local Docker engine responded. Only hello-world was cached. hPanel displayed its security verification screen. Current DB export, full files including hidden configuration, account quotas, host cron, restore proof and PHP 8.4 compatibility remain open. Preserve earlier archives as historical recovery points. Next action: complete hPanel verification on the staging dashboard, then resume G02/G03.

## Phase 4B.0 • Hostinger connector checkpoint

- G01/G02 partial. Authenticated connector confirmed the valid editorlab installation and its dedicated folder. WordPress blog_public=0. PHP 8.4.29 CLI is available with mysqli, curl, mbstring, intl, imagick and zip. Web runtime remains the previously observed PHP 8.2.37.
- G03 partial. Captured private staging database (19 CREATE TABLE statements) and complete editorlab files.tar (260 MiB, 10,848 entries including wp-config.php and .htaccess). Rechecked both SHA-256 on Hostinger. SQL abe48b78d797c46b9ee7b2a9fc247b448902db981bf4edc3430bb09bd9bdd418. TAR 4ba480078f4ac1691c6262ba537b481731bafdf43fbbe4bcd1a48c5890ec4725. Private host directory mode 0700. Use files.tar from SHA256SUMS. The initial gzip attempt was incomplete.
- Next: transfer SQL, TAR and manifest over authenticated file access, verify both hashes on laptop, then isolate and restore. The connector offers shell and upload operations. Local authenticated file download access was not available in this session. G03–G06 remain open.

### Same-machine handoff • Phase 4B.0 restore verified

- Resume from docs/website-progress in work/phase4-tracker. On the original Windows machine the workspace is Documents/Codex/2027-01-01/https-github-com-amitkumary96-amitkyadav-com under the same Windows user. Open this workspace from the new ChatGPT account and read outputs/PROGRESS.md plus outputs/EXECUTION-PLAN.md. Confirm the GitHub branch head. Keep private files local.
- work/private-4b/editorlab.sql and work/private-4b/files.tar match the two SHA-256 values in the preceding Hostinger checkpoint. Check existing hashes before downloading anything. Historical Downloads and work/editorlab.sql match each other but represent an earlier snapshot. A temporary authenticated staging download handler was removed and removal was verified.
- Docker editorlab-4b-restore uses network none. Its local lab DB was restored from this SQL. Fresh extraction of files.tar with local-only config and PHP 8.4.29 booted WordPress 7.2 / Ipsum / MariaDB 12.3.4. All 19 tables passed CHECK TABLE, 1 published post and 4 drafts were counted, both attached media files existed and an existing administrator role passed capability checks. Actual password login remains a separate check. Hostinger lists a cron command targeting the staging WP cron endpoint. SSH status last reported disabled.
- Next: reconcile live counts and outstanding G01/G02/G05 checks, including scope of quotas, private draft access and administrator credential rotation, then stage the folder-scoped PHP handler with independent rollback and verify via web Site Health. Local PHP compatibility evidence and backup restore are reusable. Phase 4B.0 remains in progress.

### Phase 4B.0 • Staging web PHP and rollback

| Check | Result |
|---|---|
| Local backup and restore (G03) | PASS. Previously verified SQL and TAR hashes still match. Isolated restore and staging both show one published post and four drafts. Two restored attachments resolve to files. Existing admin session works on staging. Password-based login to the clone was not tested. |
| Scoped PHP and rollback (G04) | PASS for the web runtime and read-only smoke test. Site Health reported 8.2.37 → 8.4.29 → 8.2.37. The only host edit was the temporary PHP handler in editorlab/.htaccess. The full file listing matched its original after rollback. REST index, RSS, login page, editor list and media library returned 200 in all three states. Upload, fresh login and due schedule regression under PHP 8.4 remain open. |
| Draft privacy and cron (G05) | All four staged drafts returned authenticated preview 200, anonymous preview 404 and anonymous REST 401 after rollback. Earlier connector evidence shows blog_public=0 and the staging cron entry. Password rotation has not been independently confirmed. |
| Host limits (G01/G02/G06) | PHP memory, upload and POST each 1536M. Execution limit 360 seconds. Account quotas, worker limits, CDN behavior and recent error counts were not verified. Treat PHP numbers as upper bounds, not package acceptance. |

The locally verified backup stays in work/private-4b. Use the hashes above when resuming on this machine. Remaining host gates apply to staging deployment. Independent local work can proceed under the next authorized phase. Final observed staging runtime after rollback is PHP 8.2.37.

### Phase 4B.0 • PHP 8.4 functional verification

| Check | Evidence |
|---|---|
| Runtime and rollback (G04) | WordPress Site Health confirmed 8.4.29 in editorlab with the folder-scoped handler. The temporary handler was removed after testing. The rollback probe confirmed 8.2.37 and working REST, RSS and admin pages. The restored .htaccess matched the archived file, and the post counts returned to one published and four drafts. |
| Fresh authentication | A generated disposable subscriber signed in with a fresh non-authenticated session and opened its WordPress profile. Removed the subscriber after the test. Existing administrator credentials were not used for the fresh login test. |
| Media upload | Uploaded a PNG through the authenticated WordPress media API. The attachment URL returned HTTP 200 and WordPress reported five generated sizes. Removed the test attachment. |
| Scheduled publishing | Scheduled for 2027-01-02 17:03:41 UTC. Anonymous REST returned 401 before the deadline. At 17:05:04 UTC, anonymous REST showed publish and the article returned HTTP 200. Removed the temporary article. The connector showed the editorlab cron configured for every minute. Exact second of publication and which request executed the due event were not measured. |
| Effective editorlab limits (G02/G06) | Site Health on PHP 8.4.29 showed 256 MB upload, 256 MB POST, 512 MB PHP memory and 300 seconds execution time, with Imagick and mysqli active. These are runtime caps. A small PNG was tested. No testing at quota limits. |
| Shared hosting plan | Connector reported Premium v2. Hostinger lists Web Premium at one CPU core, 2 GB RAM, 20 GB disk, 400,000 inodes, 40 PHP workers and 12,288 KB/s I/O. These are published plan figures. Account-specific assigned quotas and current headroom were not independently readable through the connector. [Hostinger plan limits](https://www.hostinger.com/support/6976044-parameters-and-limits-of-hosting-plans-in-hostinger/) |

Resume from this docs branch and the existing verified local backup. Phase 4B.0 functional tests are complete. Account resource headroom and confirmation of earlier credential rotation remain deployment checks. No permanent PHP change was part of this verification.

### Phase 4B.1 • D2.1 content contract and local rehearsal

- Code is on [feature/d21-content-contract](https://github.com/amitkumary96/amitkyadav.com/tree/feature/d21-content-contract) at fafe15b, branched from 8b8575b. Resume code work on that branch. Deployment workflows are separate.
- Registered Technology, Poetry, Stories and Life as a section registry matching legacy category slugs, with a separate topics taxonomy and private typed metadata for language, editorial review, series, sources, media and homepage selection. Topics do not own permalinks. Publisher enforcement, editor controls and language pairing come later.
- Fresh network-isolated PHP 8.4 clone lab42 imported the verified editorlab SQL. The backfill found five unmarked posts and applied zero changes. Six repository fixtures were then seeded locally, including two poems, one Roman Hindi draft and three story chapters. Applied six metadata records, then zero on rerun. Core post data, whitespace, date, status, categories and permalink settings matched before and after. Anonymous REST kept drafts and private fields hidden. Chapter sequence verified. An author edit blocked the old manifest and was still flagged after dry-run refresh.
- Source: core post fields plus Astro path, language and series metadata. Manifest ties a stable path to an existing post ID, checksum and same-database featured attachment ID. Full Astro ingestion, cross-environment media remapping and all-eight fixture media/Gutenberg revision regression are still open. Hostinger onboarding emits a PHP 8.4 deprecation warning on the clone. Bootstrap diagnostics are routed away from the JSON manifest.
- Same-machine rerun evidence lives under work/private-4b. The original SQL and TAR are reusable and were not modified. Locally run only in a separate network-isolated clone. Phase 4B.1 remains open for the full content fixture matrix.

### Phase 4B.1 • Full local Astro and Gutenberg rehearsal

- Restored the existing editorlab archive and SQL into a fresh trial database for a loopback-only WordPress 7.2 run. Browser DNS was limited to loopback and WordPress external HTTP and cron were disabled. Native PHP 8.2.37 / MariaDB 12.3.2 was used for the browser rehearsal. The earlier isolated PHP 8.4 run remains documented above.
- Imported the eight items from the archived Astro snapshot, including both published poems, all six drafts and all three ordered chapters. The local fixture importer reused the existing category slugs to avoid poet-2. Confirmed the two legacy poem paths, source dates, stanza breaks and two-item imported RSS scope. Kept the existing draft content.
- Cover PNG and WAV source/copy hashes matched. Both served over local HTTP. The PNG generated derivative sizes. Checked gallery, alt text, captions, code, callouts and the embedded video reference in the fixture markup. External video playback and frontend OG output were outside the local checks.
- D2.1 metadata backfill applied eight records and zero on rerun. The before/after snapshot matched for core content, status, dates, category, thumbnail and permalink settings. Anonymous REST kept the drafts and private metadata hidden. Earlier stale-manifest conflict check remains valid.
- Chrome/Gutenberg reopened all eight imported posts and validated 46 blocks. On the component reference draft, saved two title revisions, reopened the editor, restored an earlier version through the native WordPress Revisions screen and confirmed content bytes and draft status were preserved.
- Feature branch checkpoint 4d35d76 accepts a loopback database with a port. Same-machine scripts work/complete41.cjs and work/browser-complete41.cjs plus work/private-4b/matrix.json preserve test evidence. No archive or credentials committed. Phase 4B.1 local acceptance complete. Next planned section is 4B.2 language pairing and publication rules.

### Phase 4B.2 • Local bilingual publishing checkpoint

- [x] Started from tracker 6a551ff and feature baseline 4d35d76. Feature commit 7c3fef4 contains the local-only module and the WordPress integration test. The restored editorlab database was copied into a fresh loopback trial for each run. No hosting configuration or deployment branch was changed.
- [x] English to Hindi, Hindi to English and Roman Hindi to English pairing. Two simultaneous PHP requests returned the same working draft. Trash and restore retained its identity. The English poem draft starts empty for the author to write independently.
- [x] Original-only publication, pair preflight, approved pair release, role and ownership checks, authenticated preview of both editions, anonymous draft REST denial. Source summary or term changes, referenced image alt text, translation edits and native revision restore invalidate approval. A saved translation stays private while a stable public post holds the last approved edition.
- [x] Mobile-width Chrome on WordPress 7.2, PHP 8.2.37, MariaDB 12.3.2: logged in, opened both theme previews, approved, published and scheduled using the Asia/Kolkata time input. Native future status stores UTC. A translation-specific WP-Cron callback checks approval and reviewer capabilities at execution. Local tests advanced the due timestamp and invoked the actual callback for early, stale and approved jobs. Hosting scheduler timing still requires a separate staging run.
- [ ] Remaining 4B.2 acceptance: public route and canonical collision tests, reciprocal language links and discovery checks across feeds/search/sitemaps, independent UI locale and Roman reading mode for both archived poems. Exercise partial pair-release recovery, permanent deletion/replacement, interrupted jobs, autosaves, and the existing Amit Write plugin alongside the new editor workflow before staging. The local module currently requires activation in a local environment.
- Resume on the same machine using work/test42.cjs and work/browser42.cjs with work/phase4-tracker on feature/d21-content-contract. Run node work/test42.cjs with the existing local backup and native PHP permissions. Windows sandbox PHP reported is_readable=false even though the header was readable; the native run activated the plugin normally. Keep private trial databases, credentials, logs and archives out of Git.

### Phase 4B.2 • Local acceptance follow-up

- Resumed at ce26917 and restored the existing private editorlab backup to a fresh loopback WordPress 7.2 trial using PHP 8.2.37 and MariaDB 12.3.2. Re-imported all eight fixtures and applied their content metadata. Feature checkpoint 938fc94 is on feature/d21-content-contract.
- Checked English and Hindi article URLs, existing page precedence on route collision, reciprocal public language links and self-canonicals. Native WordPress search, RSS and sitemap included both released editions and excluded the private fixture. Existing poem URLs served both original poems.
- Both archived poems switched to Roman Hindi and back with their stanza breaks intact. Verified रात → raat and the manual override. The reading language lives on the content element. WordPress retains its UI locale.
- Simulated a failed translation write after the original published. The failed snapshot rolled back and retry published one replacement. A deleted public snapshot required fresh approval. Native Gutenberg autosave left the saved source and review stamp unchanged.
- Mobile Chrome covered preview, approval, publish, IST schedule confirmation and the Amit Write Technology shortcut through a Gutenberg save and Hindi draft creation. Amit Write's existing editorlab check is preserved, with an explicit loopback test opt-in.
- Resume with work/test42-full.cjs, work/browser42.cjs and work/public42.cjs. The runner reuses the private backup and existing local runtimes. The next work package is 4B.3 for the D2.1 screens. Hosting scheduler and deployment verification remain in scope for authorized staging validation.
