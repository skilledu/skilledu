# SkilledU — Zero Source-Code Change Lighthouse Optimization Report

**Constraint honoured:** no project source file (HTML/CSS/JS/PHP/images/fonts/folder
structure) was modified during this task. The only file created in the project is this
report. Measurements were made with Lighthouse CLI 13.8.0 against two read-only local
servers: (1) plain `python -m http.server`, (2) a temporary gzip+caching static server
(script kept outside the project, serving files read-only) emulating a correctly
configured production host.

## Scores

Reported current production scores (as given): Performance 71 / 58, Accessibility 92,
Best Practices 77 / 100, SEO 100.

Locally measured on index.html with identical conditions before/after:

| Config | Form factor | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|---|
| Plain local server | Mobile | 39 | 97 | 100 | 100 |
| Plain local server | Desktop | 77 | 97 | 100 | 100 |
| Gzip + cache server | Mobile | **58** | 97 | 100 | 100 |
| Gzip + cache server | Desktop | **93** | 97 | 100 | 100 |

Core Web Vitals (local):

| Metric | Mobile plain | Mobile gzip | Desktop plain | Desktop gzip |
|---|---|---|---|---|
| FCP | 8.5 s | **2.9 s** | 1.5 s | **0.7 s** |
| LCP | 11.7 s | **4.6 s** | 2.1 s | **0.9 s** |
| Speed Index | 9.5 s | **6.0 s** | 3.3 s | **1.9 s** |
| TBT | 710 ms | 650 ms | 40 ms | 30 ms |
| CLS | 0.000 | 0.000 | 0.065 | 0.065 |
| TTI | 19.3 s | **10.0 s** | 3.3 s | **2.1 s** |

The plain-local numbers are *pessimistic* vs production (no compression locally;
simulated Moto-G throttling). They are directly comparable to the gzip run because
only the server behaviour changed — that delta is the measured value of compression
plus caching headers alone: **mobile +19 points, desktop +16 points**, with LCP
cut by ~60% on mobile. No score improvement is claimed for production until
re-measured there; the production host may already compress (its 71/58 baseline sits
between the two local configs, consistent with partial/none compression plus real
network variance).

## Exact audit failures (plain local server, mobile)

Performance opportunities/diagnostics failing:
- `render-blocking-insight` — est. 6,090 ms savings (24 stylesheets + 2 head scripts;
  largest: main.css, my_css.css, index.css, Google Fonts CSS, uicons CSS before subsetting).
- `unused-css-rules` — 785 KiB wasted (bootstrap 94% unused on index, main.css 78%,
  fontawesome-all 99%, blog.css, aos.css, index.css…). With gzip the same waste
  compresses to ~83–97 KiB transferred.
- `unused-javascript` — 480 KiB (tg-cursor 161 KB, swiper partial, tween-max, select2,
  gtag). Gzipped: ~160 KiB.
- `unminified-css` (167 KiB) / `unminified-javascript` (38 KiB) — files are restored
  unminified state (the earlier minification was reverted with the cancelled task).
- `total-byte-weight` — top items: online-scam.png (360 KB), main.css, bootstrap.min.css,
  index.html itself (225 KB plain → 30 KB gzipped), gtag.js, tg-cursor.min.js.
- `lcp-discovery-insight` — LCP element is the hero image
  (`img.hero-person-img`, "Smiling Young Man at Laptop.jpg"); no fetchpriority hint
  (adding one is a source change — see below).
- `document-latency-insight`, `cache-insight` — local server sends no cache headers
  and adds no compression; both are hosting-config items (below).
- CLS desktop 0.065 on plain runs — late image/font layout settling; mobile 0.000.

Best Practices: **no weighted failures locally** in either config (100). The reported
production Desktop 77 is consistent with environment audits that localhost cannot
reproduce — most plausibly `third-party-cookies` (weight 5, Google Maps embed cookies
set only when the iframe actually loads over the real network) plus
`errors-in-console` (weight 1) from any production-only failed request.
Accessibility locally 97 (sole failure: footer text contrast #6d6c80 on #1c1a4a,
3.16:1 — a code/colour change to fix, intentionally preserved).

## No-code optimization opportunities (hosting/server/CDN only)

1. **Verify compression is actually active on the host** — the single biggest lever
   measured above (+19/+16 locally). `.htaccess` already contains `mod_deflate` rules
   (added in an earlier approved task). Action: confirm `mod_deflate` (or Brotli module)
   is enabled on the production host; if the host is LiteSpeed/Nginx, translate the same
   rules (`gzip_types` / Brotli). index.html alone drops 225 KB → ~30 KB.
2. **Verify cache headers are served** — `.htaccess` already sets
   `mod_expires` (CSS/JS 1 month, images 3 months, fonts 1 year). Confirm the host
   honours them (check response headers on the live site). First-load Lighthouse
   scores barely move, but repeat-view TTFB/transfer drops sharply; `cache-insight`
   on a production run should pass once verified.
3. **Put the site behind a CDN (e.g. Cloudflare free tier)** — zero source changes:
   Brotli compression at the edge, HTTP/3 (QUIC), edge caching of static assets
   (cuts origin round-trips for CSS/JS/images — the render-blocking waterfall
   shrinks because assets come from a nearby PoP), and **image optimization at the
   edge** (Polish-style format conversion/resizing of e.g. `online-scam.png` 360 KB
   without touching origin files or HTML).
4. **HTTP/2 or HTTP/3 + keep-alive + TLS session resumption** at the host/CDN:
   ~24 stylesheets and ~20 scripts multiplex over one connection instead of
   serializing behind connection limits — directly attacks the render-blocking
   and document-latency diagnostics on mobile.
5. **Edge location**: serve from a PoP near the Indian audience (Mumbai/Delhi/Singapore
   in any major CDN) to cut document latency (TTFB) — `document-latency-insight`.
6. **Early Hints (103)** at the CDN/host: advertise the hero image and critical CSS
   before HTML arrives; requires only edge configuration matching existing URLs
   (no HTML change). Expected to help LCP discovery on mobile.
7. **Origin hardening already in `.htaccess`** (nosniff, Referrer-Policy, HSTS,
   X-Frame-Options, gzip/deflate, expires) — verify mod_headers/mod_deflate/mod_expires
   are loaded on the host (`mod_headers` directives are silently ignored otherwise).

Expected impact (directional, from the measured local deltas — not a guarantee):
compression alone was worth roughly **+15–25 Performance points** in local tests;
CDN edge caching + HTTP/3 typically add a further smaller gain by cutting TTFB and
connection overhead, which local loopback cannot reproduce.

## Actions that require source-code changes (NOT applied)

- Purging/splitting unused CSS (bootstrap/main/fontawesome ≈ 600–800 KiB unused on index).
- JS defer/async restructuring (measured regression on mobile TBT in a prior task),
  dead-code removal (select2/tg-cursor conditioning, minification).
- `fetchpriority`/preload hints, `srcset`/responsive image variants, WebP `<picture>`
  fallbacks, font subsetting/self-hosting, HTML minification in source.
- Google Maps click-to-load facade (production `third-party-cookies` audit).
- Footer contrast colour change (Accessibility 97 → 100 locally).
- CSP rollout (staged Report-Only first).

## Limitations

- Production scores (71/58, BP 77, A11y 92) could not be reproduced locally; the
  local harness differs in network, TLS, cookies and PageSpeed's newer Lighthouse.
  Production Best Practices 77 is most consistent with third-party-cookie +
  console-error weights (5+1 of 26), but that attribution is inference, not measurement.
- Mobile TBT varies ±30% between identical runs; treat single-run deltas <±5 points
  as noise (the gzip deltas above are far larger and consistent across both form factors).
- Cache-header benefits do not show in first-load Lighthouse runs; they affect
  repeat visits and real-user metrics.

**No project files were modified for this report.** The two test servers were
temporary read-only processes outside the project and have been stopped.
