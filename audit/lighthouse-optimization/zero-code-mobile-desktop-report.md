# SkilledU — Zero Source-Code Change Lighthouse Report (Mobile + Desktop)

**Constraint honoured:** no project source file (HTML/CSS/JS/PHP/images/fonts/structure/UI)
was modified, created, deleted, or renamed during this task. The only file added to the
project is this report. No hosting/server configuration was changed either — the gzip
server below was a temporary, read-only local process (script kept outside the project,
now stopped) used only to measure the effect of server configuration.

Environment: Lighthouse CLI 13.8.0 + Chrome, `index.html`, identical conditions within
each pair. Three runs per mode per configuration; averages reported.

## Scores

Reported production starting scores (as given): Performance 71 / 58,
Accessibility 92, Best Practices 77 / 100, SEO 100.

Locally measured (this session):

| Config | Performance (3 runs, avg) | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Mobile, plain server | 46, 46, 46 → **46.0** | 97 | 100 | 100 |
| Desktop, plain server | 82, 81, 76 → **79.7** | 97 | 100 | 100 |
| Mobile, gzip+cache server | 53, 53, 50 → **52.0** | 97 | 100 | 100 |
| Desktop, gzip+cache server | 88, 89, 91 → **89.3** | 97 | 100 | 100 |

No production score is claimed. The local plain server applies no compression and
no cache headers (like an unconfigured Live Server); the gzip server emulates a
configured host. Production numbers sit between the two local configs, consistent
with partial host configuration plus real-network variance.

## Core Web Vitals (means of displayed values)

| Metric | Mobile plain | Mobile gzip | Desktop plain | Desktop gzip |
|---|---|---|---|---|
| FCP | 8.4 s | 2.9 s | 1.6 s | 1.0 s |
| LCP | 8.9–11.0 s | 4.6–7.4 s | 1.7–2.0 s | 1.0–1.3 s |
| Speed Index | 9.2–9.7 s | 6.5–6.9 s | 2.9–3.3 s | 2.6–2.7 s |
| TBT | 410–440 ms | 590–840 ms | 0–60 ms | 40–110 ms |
| CLS | 0.000 | 0.003–0.006 | 0.004–0.066 | 0.002–0.065 |
| TTI | 18.6–18.8 s | 10.1–10.4 s | 1.7–3.5 s | 2.0–2.1 s |

Compression's effect is consistent on FCP/LCP/TTI every run; TBT on mobile is
noisy (±30% between identical runs) and did not improve reliably.

## Exact bottlenecks (plain mobile run 1, all measured)

| Audit | Measured value | Responsible resources | Fixable without source change? |
|---|---|---|---|
| render-blocking-insight | est. 6,590 ms | ~24 stylesheets + 2 head scripts; worst: uicons CDN css (1,866 ms), Google Fonts css (894 ms), FA 4.7 cdnjs (1,094 ms), main.css/my_css.css/index.css | Partly — gzip cuts transfer ~85%; removing/splitting sheets needs code |
| unused-css-rules | 785 KiB wasted (est. 4,520 ms) | bootstrap.min.css 94% unused (219 KiB), main.css 78% (195 KiB), animate.min.css 100% (72 KiB), my_css, fontawesome-all, blog.css | No — purge/split is source work (runtime-injected classes risk) |
| unused-javascript | ~480 KiB | tg-cursor.min.js 161 KB, swiper, tween-max, gtag, select2, bootstrap.js | No — removal/conditional load is source work |
| unminified-css / -javascript | 167 KiB / 38 KiB | main.css, my_css.css, index.css, aicourses.css, main.js, jQuery | No in-source minification was reverted earlier by user request; server minification (mod_pagespeed-type) alters served HTML — approval needed |
| total-byte-weight | 5,246 KiB plain (3,696 KiB gzipped) | online-scam.png 360 KB, main.css, bootstrap.min.css, uicons woff2 230 KB, index.html 225 KB (30 KB gzipped), gtag 185 KB | Partly — edge image optimization at CDN (no source change) |
| cache-insight | plain: everything 0 TTL (est. 4,463 KiB); gzip server: 16 KiB est. | local server sends no cache headers | Yes — hosting headers (already in .htaccess; verify modules active) |
| document-latency-insight | plain 0.5 → gzip 1.0 | document request latency under throttling | Partly — compression + CDN PoP proximity |
| lcp-discovery-insight | hero image, no fetchpriority | `img.hero-person-img` ("Smiling Young Man at Laptop.jpg") | No — priority hint is markup (source) |
| Main-thread work | Style & Layout dominates mobile | ~45 subresources, 225 KB document, 24 stylesheets | No — DOM/CSS volume is source |

Best Practices failures: **none locally** in any of the 12 runs
(`errors-in-console`, `inspector-issues`, `deprecations`, `third-party-cookies`
all pass locally; details in the previous Best Practices report).

## Best Practices 77 (production) — analysis

Weighted math (Lighthouse 13 BP weights sum to 26): 77 ≈ 20/26, i.e. ~6 weight missing.
Ranked hypotheses, none reproduced locally:
1. `third-party-cookies` (weight 5) — Google Maps iframe sets google.com cookies when
   it actually loads over the real network (localhost headless runs pass consistently).
   **Not fixable by server config**; only a click-to-load facade (source change) or
   embed removal (UI change) closes it.
2. One weight-1 audit — most likely `errors-in-console` from a production-only failed
   request (e.g. source-map fetches for main.css-family files that reference missing
   `.map` files, or third-party script errors). Locally no console errors occur.
3. `is-on-https` (weight 5) cannot be assessed from localhost (secure context);
   if the live host already serves HTTPS it passes.

## Proposed no-code changes (NOT applied — approval required)

1. **Verify compression is active on the host** (mod_deflate/Brotli; rules already in
   `.htaccess`). Measured local value: +6 mobile / +10 desktop average points this
   session (+19/+18 in the previous zero-code session). Risk: none to content;
   confirm `Vary: Accept-Encoding` and test one page after enabling.
2. **Verify cache headers are served** (mod_expires rules already in `.htaccess`:
   CSS/JS 1 month, images 3 months, fonts 1 year). Risk: stale assets after deploys
   until TTL expiry — existing `?v=` strings on key sheets mitigate.
3. **Enable HTTP/2 or HTTP/3 + keep-alive** at host/CDN: ~45 subresources multiplex
   instead of serializing; localhost cannot show this gain (RTT ≈ 0).
4. **CDN (e.g. Cloudflare free tier)**: Brotli at edge, HTTP/3, edge caching,
   image optimization/convert at edge (online-scam.png class of assets without
   touching origin files/HTML), nearby PoP for TTFB. Risks: cache-purge discipline,
   exclude PHP endpoints from caching, test on staging hostname first.
5. **Early Hints (103)** configured at the edge for the hero image + critical CSS
   (URLs already exist; no HTML change). Risk: only hint certainly-needed assets.
6. **Verify security headers are actually served** (mod_headers rules already in
   `.htaccess`: nosniff, Referrer-Policy, X-Frame-Options, HSTS). Curl the live
   responses to confirm; HSTS activates automatically over HTTPS.

## Actions requiring source-code changes (not applied)

CSS purge/split of bootstrap/main/fontawesome; JS defer/dead-code/minify;
fetchpriority/preload/preconnect hints; srcset/responsive images or WebP swaps in
markup; font subsetting/self-hosting; Maps click-to-load facade (production
third-party-cookies); footer contrast colour (sole local Accessibility failure);
CSP rollout (staged Report-Only first).

## Remaining blockers (why 90+ mobile is unreachable without code changes)

Mobile Performance is capped by render-blocking CSS volume and JS execution
(main-thread Style & Layout + script evaluation), not by transfer size alone:
even gzipped, LCP sits at 3.9–7.4 s under simulated throttling because ~24
stylesheets must parse before first paint and the hero image queues behind them.
Desktop is within reach of 90+ from configuration alone (89.3 avg measured;
HTTP/2/CDN latency gains would plausibly cross it), but that is an expectation,
not a verified production result. No 90+ score is claimed anywhere in this report
except the locally measured configurations shown above.

**No project files were modified for this report.** Temporary servers were
read-only and have been stopped; git status before/after this task is unchanged
apart from this report file.
