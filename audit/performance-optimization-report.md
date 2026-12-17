# SkilledU — Performance Optimization Report (contact.html, zero source-code changes)

**Constraint honoured:** no HTML/CSS/JS/PHP/image/font file, folder, or configuration
file in the project was modified, created, deleted, or renamed during this task.
The only file added is this report. Measurements used two temporary read-only local
servers (kept outside the project, now stopped): plain static server (no compression,
no cache headers — equivalent to an unconfigured Live Server) and the same files served
with gzip + cache headers (emulating a configured host). No hosting or server
configuration was changed; proposals in §5 await your approval.

## Scores

Reported production baseline (as given): Mobile Performance 48, Desktop 73,
Best Practices 77, Accessibility 95, SEO 100.

Locally measured on contact.html (Lighthouse CLI 13.8.0, 2 runs each, identical code):

| Config | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Mobile, plain server | 55, 55 → avg **55.0** | 95 | 100 | 100 |
| Desktop, plain server | 81, 81 → avg **81.0** | 95 | 100 | 100 |
| Mobile, gzip+cache server | 73, 62 → avg **67.5** | 95 | 100 | 100 |
| Desktop, gzip+cache server | 92, 92 → avg **92.0** | 95 | 100 | 100 |

"Before/after" here means plain-local vs configured-host emulation. Production
scores will differ (real network, HTTPS, host speed); no production improvement
is claimed until re-measured on the live host after approved changes.

## Core Web Vitals (means; ranges where runs diverge)

| Metric | Mobile plain | Mobile gzip | Desktop plain | Desktop gzip |
|---|---|---|---|---|
| FCP | 6.7 s | 2.9–3.0 s | 1.4 s | 0.8 s |
| LCP | 9.8–9.9 s | 4.2–4.3 s | 1.9 s | 1.1 s |
| Speed Index | 6.7–7.4 s | 4.9–5.6 s | 2.5–2.9 s | 2.4–2.5 s |
| TBT | 190–210 ms | 220–560 ms | 0 ms | 30 ms |
| CLS | 0.000 | 0.000 | 0.002 | 0.003 |
| TTI | 16.1 s | 7.2–7.5 s | 1.9–2.0 s | 1.4–1.5 s |

Mobile TBT is the main variance source (±30% between identical runs); gzip's effect
on TBT is not reliable, while FCP/LCP/TTI improvements are consistent in every run.

## Exact bottlenecks (measured, plain mobile run 1 unless noted)

| Audit | Measured value | Responsible resources | Class | No-code fix? |
|---|---|---|---|---|
| largest-contentful-paint + lcp-discovery-insight | LCP 9.9 s; element = `section.breadcrumb__area`; `fetchpriority` absent, request **not discoverable** in initial HTML (CSS background) | breadcrumb CSS background image, gated behind ~24 stylesheets | Source (discovery/priority hints) + hosting (CSS transfer) | Partly — gzip cut LCP to 4.3 s; preload/priority needs markup |
| render-blocking-insight | est. 5,480 ms | FA 4.7 cdnjs css (1,051 ms), Google Fonts css (911 ms), global-header-footer.css (920 ms), main.css/my_css.css/index.css, contact-events.js (2 KB, 168 ms) | Source volume; hosting transfer | Partly — gzip est. drops to ~2,050 ms; removing sheets needs code |
| unused-css-rules | 714 KiB wasted (est. 4,360 ms) | bootstrap.min.css 96% unused (224 KiB), main.css 89% (222 KiB), my_css.css 92%, animate.min.css 100%, fontawesome-all 99%, aos.css 100% (26 KiB) | Source | No (purge needs code; runtime-injected classes risk) |
| unused-javascript | ~469 KiB | swiper-bundle 86% unused on contact (127 KiB), tg-cursor 161 KB, tween-max, select2, bootstrap.js, jQuery partial | Source / third-party libs | No |
| unminified-css / -javascript | 107 KiB / 36 KiB | main.css, my_css.css, jQuery (19 KiB of it), main.js | Source (pre-compressed by server instead — see §5.1) | Via server compression only |
| total-byte-weight | 2,952 KiB plain → ~1.9 MB gzipped (mobile) | AI-study.png 324 KB, main.css 250 KB, bootstrap.min.css 233 KB, index/contact HTML, tg-cursor, swiper | Mixed | Partly — CDN edge image optimization |
| cache-insight | plain: 0 TTL on everything (est. 2,341 KiB); gzip server: headers present | local server sends no cache headers | Hosting | Yes — verify mod_expires (rules already in .htaccess) |
| document-latency-insight | 0.5 plain → pass gzipped | document size 225 KB plain → 30 KB gzipped | Hosting | Yes — compression |
| server-response-time | 0–10 ms locally | localhost TTFB not representative of production | Environment | CDN PoP proximity helps production TTFB |
| mainthread-work-breakdown | Style & Layout 1,056 ms, Other 1,423 ms, Script Evaluation 628 ms (mobile) | 24 stylesheets + 225 KB DOM + ~20 scripts | Source | No |
| image-delivery-insight | est. 363 KiB savings | AI-study.png (324 KB), header/footer logos oversized for display | Source/CDN | Partly — CDN Polish-style edge conversion |

## Best Practices (observed only — not modified in this task)

Locally BP = 100 in all 8 runs (no weighted failures; `errors-in-console`,
`inspector-issues`, `deprecations`, `third-party-cookies` all pass locally).
The reported production 77 cannot be reproduced on localhost; weighted-math
analysis (26 total weight; 77 ≈ 20/26) points to `third-party-cookies` (5,
Google Maps embed) + one weight-1 audit in the production environment.
No security headers were changed in this task (existing `.htaccess` headers from
earlier approved work remain as-is).

## Proposed no-code changes (NOT applied — your approval required)

1. **Verify compression is active on the production host** (`mod_deflate` or Brotli;
   rules already exist in `.htaccess`). Measured local equivalent: +12.5 mobile /
   +11 desktop average points, LCP roughly halved. Risk: none to content; confirm
   `Vary: Accept-Encoding` and spot-check one page after enabling.
2. **Verify cache headers are served** (`mod_expires` rules already in `.htaccess`:
   CSS/JS 1 month, images 3 months, fonts 1 year). First-load scores barely move;
   repeat views get much faster. Risk: stale assets until TTL expiry — existing
   `?v=` strings on key sheets mitigate; avoid caching PHP responses.
3. **Enable HTTP/2 or HTTP/3 + keep-alive** at host/CDN: ~45 subresources multiplex
   over one connection instead of HTTP/1.1 limits; localhost cannot show this gain
   (RTT ≈ 0), production mobile should benefit most. Risk: host/CDN console change only.
4. **CDN (e.g. Cloudflare free tier)**: Brotli at edge, edge cache for static assets,
   image optimization at the edge (converts/resizes e.g. AI-study.png without touching
   origin files or HTML), nearby PoP (Mumbai/Singapore) for TTFB.
   Risks: cache-purge discipline on deploys; bypass cache for PHP endpoints;
   test on a staging hostname first.
5. **Early Hints (103) at the edge** for the hero/breadcrumb image and critical CSS
   (edge configuration only, matching existing URLs). Risk: hint only assets that
   are certainly needed.
6. **Hosting region/plan**: if production TTFB is high from the audience region,
   moving origin closer or to a faster tier helps every metric; measure TTFB on
   the live host first (`curl -w` timing) before spending.

Each item is server/CDN configuration only — no project file changes. I will not
apply any of them without your explicit approval.

## Requires source-code changes (not applied)

CSS purge/split of unused rules (bootstrap/main/fontawesome ≈ 600–700 KiB unused on
contact), JS defer/dead-code removal (swiper/tg-cursor on this page), minification in
source, `fetchpriority`/preload for the breadcrumb background, responsive images
(`srcset`/WebP markup), font subsetting, HTML minification. The earlier defer
experiment measurably regressed mobile TBT and was reverted; gzip achieves part of
the same transfer saving without touching execution order.

## Regression check

Accessibility 95, Best Practices 100, SEO 100 in every local run (plain and gzip) —
no category regressed. (Production Accessibility was reported as 95, matching local;
its remaining gap is the intentionally preserved footer contrast from earlier tasks.)

## UI/functionality verification

No changes were applied, so the site is byte-identical to task start by construction
(each test server was read-only; temp scripts lived outside the project and have been
stopped). Consequently no visual or functional difference is possible; no screenshot
comparison was needed. Viewport-specific behaviour (390×844 / 768×1024 / 1440×900)
is likewise untouched.

## Remaining limitations — why 90+ mobile is unreachable without code changes

Even with perfect hosting config, mobile LCP (4.2 s gzipped locally) is gated by
~24 render-blocking stylesheets that must download/parse before the breadcrumb
background is even discovered, and TBT by ~20 library scripts executing on a
4×-throttled CPU. Configuration removes transfer cost, not parse/execute cost.
Desktop reaches 92 locally under gzip — plausibly ≥90 in production with the same
configuration verified, but that is an expectation, not a verified production score.
No 90+ production score is claimed anywhere in this report.
