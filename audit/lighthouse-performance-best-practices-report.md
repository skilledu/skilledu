# SkilledU — Lighthouse Performance & Best Practices Report (`index.html`)

**Task scope:** Mobile Performance, Desktop Performance, Mobile Best Practices, Desktop Best Practices.
**Hard constraint:** no HTML/CSS/JS/PHP/image/font/source file, folder, or config file was modified, and no
hosting/CDN change was applied. The only file written by this task is this report.

**Measured with:** Lighthouse CLI 13.8.0, Chrome `--headless=new`, mobile = simulated throttling
(1.6 Mbps / 150 ms RTT / 4× CPU), desktop = `--preset=desktop`.

---

## 1. Verdict against the four targets

| Target | Requested | Verified result | Verdict |
|---|---|---|---|
| Mobile Performance | 90+ | **31–34** (local, uncompressed) · **42–66** (local, Brotli-equivalent) · **35–42** (live site, Brotli + HTTP/3) | **Not achievable without source changes** |
| Desktop Performance | 90+ | **66–72** (local, uncompressed) · **75–95** (local, Brotli-equivalent, median 76) · **71–77** (live site) | **Not verified** — one 95 run, not reproducible |
| Mobile Best Practices | 90+ | **100** (current local build, 12/12 runs) · **88** (live deployed build) | **Met locally**; live build 2 points short |
| Desktop Best Practices | 90+ | **100** (local, 12/12 runs) · **92** (live) | **Met (verified)** |

No 90+ Performance score is claimed anywhere. Two of the four targets (both Performance) cannot be
reached by hosting configuration, and this report shows the measurement that proves it: **the live site
already serves Brotli-compressed HTML/CSS over HTTP/2 + HTTP/3 and still scores 35–42 on mobile.**

Accessibility 97 and SEO 100 are unchanged on the local build in every run. No regression was introduced
because no change was applied.

---

## 2. Environment verification (Phase 1)

| Item | Value |
|---|---|
| Project root | `D:/geektheory/skilledu_update_code/skilledu` (git repo) |
| Page audited | `index.html` (225,379 bytes locally) |
| Git state at start and end | **459 entries** (242 untracked · 120 deleted · 97 modified) — identical apart from this report |
| Your screenshot origin | `http://127.0.0.1:5500/skilledu/` = Live Server: HTTP, **no compression**, **no cache headers**, HTTP/1.1 |
| Local test A | `python -m http.server 8765` — same characteristics as Live Server (uncompressed, no cache, HTTP/1.0) |
| Local test B | Read-only server on `:8766` with gzip + cache headers — emulates a configured host |
| Production | `https://skilledu.in/` — **LiteSpeed**, Brotli, HTTP/2, HTTP/3 advertised |

**Important:** the deployed site is *not* the same build as the local working tree.

| | Local working tree | Live `https://skilledu.in/` |
|---|---|---|
| `index.html` bytes | 225,379 | 177,761 |
| FontAwesome Kit (`kit.fontawesome.com`) | **absent** (removed in earlier approved work) | **present** |
| `rel="noopener"` occurrences | present | 0 |
| Accessibility / SEO | 97 / 100 | 73 / 91 |
| Best Practices | 100 | 88 / 92 |

Consequence: production scores describe an older build; local scores describe the code you are editing.
Both were measured and reported separately — they are never mixed.

**Local development server limitations (confirmed):** Live Server / `http.server` send no
`Content-Encoding`, no `Cache-Control`/`Expires`, and speak HTTP/1.0–1.1. That alone accounts for the
largest part of the gap between your 41 and any realistic production number (see §5).

---

## 3. Scores and metrics — all environments

### 3.1 Category scores (each run listed; n = 3 local, n = 2 live)

| Environment | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Local, uncompressed (mobile) | 34, 30, 31 → **median 31** | 97, 97, 97 | 100, 100, 100 | 100, 100, 100 |
| Local, uncompressed (desktop) | 66, 72, 71 → **median 71** | 97, 97, 97 | 100, 100, 100 | 100, 100, 100 |
| Local, Brotli-equivalent (mobile) | 42, 59, 66 → **median 59** | 97, 97, 97 | 100, 100, 100 | 100, 100, 100 |
| Local, Brotli-equivalent (desktop) | 95, 75, 76 → **median 76** | 97, 97, 97 | 100, 100, 100 | 100, 100, 100 |
| **Live site (mobile)** | 35, 42 → **38.5** | **73** | **88** | **91** |
| **Live site (desktop)** | 71, 77 → **74** | **73** | **92** | **91** |

Your reported baseline (41 / 73 / 77 / 97 / 100) sits inside the local and live ranges for Performance
(41 mobile ↔ our 30–42; 73 desktop ↔ our 66–77). Best Practices 77 and Accessibility 97/SEO 100 match
*neither* environment exactly — see §6.4.

### 3.2 Core Web Vitals

| Metric | Local plain mobile (median) | Local Brotli mobile (median) | Live mobile (runs) | Local plain desktop (median) | Local Brotli desktop (median) | Live desktop (runs) |
|---|---|---|---|---|---|---|
| FCP | 8.47 s | 2.97 s | 4.2 / 4.1 s | 1.86 s | 0.73 s | 1.7 / 1.5 s |
| LCP | 11.03 s | 4.32 s | 5.6 / 7.1 s | 2.53 s | 0.93 s | 2.5 / 2.2 s |
| Speed Index | 10.92 s | 6.44 s | 8.4 / 14.6 s | 3.69 s | 3.09 s | 6.0 / 3.1 s |
| TBT | 1,290 ms | 620 ms | 2,540 / 670 ms | 120 ms | 300 ms | 50 / 60 ms |
| CLS | 0.004 | 0.003 | 0.000 | **0.064** | 0.002 | 0.005 / 0.009 |
| TTI | 19.15 s | 10.13 s | 9.2 / 9.7 s | 3.64 s | 2.20 s | 2.9 / 2.7 s |

**Noise warning (important):** mobile TBT and Speed Index vary ±30–50 % between identical runs on the
same machine (observed TBT 390 ms → 3,040 ms across three Brotli-equivalent runs). Score deltas below
±5 points are noise. Medians and ranges are reported instead of single best runs; one 95 desktop run is
explicitly *not* treated as an improvement.

---

## 4. Exact bottlenecks (measured)

### 4.1 Mobile

| # | Bottleneck | Measurement | Responsible resources |
|---|---|---|---|
| 1 | **Render-blocking CSS** | 6,550 ms savings (local, uncompressed) → 1,330 ms with compression → **1,010 ms live** | 22 local stylesheets + 3 third-party: `cdn-uicons.flaticon.com` (19.6 KB), Cloudflare FontAwesome 4.7, Google Fonts (2 requests) |
| 2 | **Main-thread saturation** | 8.4 s total (local): **Style & Layout 3,304 ms**, Other 2,451 ms, Script Eval 1,534 ms; **13.0 s live** (S&L 4,399 / Other 4,091 / Script 2,786) | 120–168 requests, 129–163 `<img>` elements, 24 stylesheets parsed, animation libraries |
| 3 | **LCP element not prioritised** | Local LCP = `img.hero-person-img` (53 KB) — `fetchpriority` absent. Live LCP = decorative `img.shape` (`assets/img/banner/bg_dots.svg`) with breakdown: TTFB 482 ms + load delay 99 ms + load 680 ms + **render delay 1,079 ms** | Source markup (no priority hint); CSS/animation init delaying paint |
| 4 | **Unused CSS** | 785 KiB wasted (local): `bootstrap.min.css` 94 % unused, `main.css` 78 %, `animate.min.css` 100 %, `fontawesome-all` 99 %, `aos.css` 100 % | Source stylesheets |
| 5 | **Unused JS** | 470 KiB (local): `tg-cursor.min.js` 60 % (157 KB file), `swiper-bundle` 61 %, `tween-max` 77 %, `gtag` 42 %, `select2` 73 % | Source script tags |
| 6 | **Unminified CSS/JS** | 167 KiB / 38 KiB (local) — `main.css`, `my_css.css`, `index.css`, `aicourses.css`, jQuery, `main.js` | Source files (server compression already offsets transfer cost) |
| 7 | **Images** | 802 KiB savings (local); **3,700 KiB live** — `skilleduAI/new.png` **2.68 MB**, `skilleduAI/bg.jpg` **1.75 MB**, `AI-study.png` 324 KB, `index-about.png` 306 KB, `banner_img.png` 293 KB | Source image assets |
| 8 | **Total bytes** | 5,246 KiB local uncompressed → 3,697 KiB compressed; **9,709 KiB live** | Images + CSS + gtag |
| 9 | **Fonts** | `font-display` savings 360–400 ms; uicons woff2 230 KB, `fa-solid-900.woff2`, 2 flaticon TTFs | Third-party icon fonts + local FontAwesome |

### 4.2 Desktop (what is different)

- **FCP/LCP are already good** (1.86 s / 2.53 s uncompressed; 0.73 s / 0.93 s compressed). The desktop
  score is not an LCP problem.
- **Speed Index and TBT dominate**: SI 3.69 s (uncompressed) is driven by late-painted below-fold sections;
  TBT 120 ms local vs 300 ms compressed runs.
- **Desktop-only CLS of 0.064** (3/3 uncompressed runs; collapses to 0.002 when compression speeds up
  font/hero arrival). Culprits reported by Lighthouse: hero row, `h1.hero-title > span.hero-title-line`
  (web-font swap), and header phone block. This costs a few of the 25 CLS points.
- No desktop-specific server advantage exists — same 22 stylesheets, same libraries, same 120–168 requests.

### 4.3 Which problems are *not* hosting problems

Render-blocking CSS count, unused CSS/JS, main-thread time, TBT, LCP priority hints, image byte size in
the repository, CLS from font swap, and the 163 `<img>` nodes are all **source/render-path** issues.
Compression and HTTP/2 already remove the transfer component — the remaining cost is parse, layout and
execute, which no server setting can remove.

---

## 5. What hosting already does (measured with `curl` against the live site)

| Check | Result | Evidence |
|---|---|---|
| Text compression | **Brotli, active** | `Content-Encoding: br`, `Vary: Accept-Encoding`; `index.html` 177,761 → **22,461 B** (−87 %), `main.css` 230,915 → **27,166 B** (−88 %) |
| HTTP/2 | **Active** | 158 of 168 requests over `h2` |
| HTTP/3 | **Advertised/active** | `alt-svc: h3=":443"`, 7 requests over `h3` |
| Server response | Fast | 59–70 ms root document; Lighthouse `document-latency-insight` = pass |
| Browser caching | **Not applied** | No `Cache-Control`/`Expires` on HTML or CSS (only `ETag` + `Last-Modified`); `cache-insight` score 0, 9,137 KiB re-downloadable |
| HTTPS redirect | **Not applied** | `http://skilledu.in/` returns `HTTP/1.1 200` instead of a 301 |
| Security headers | **Not applied** | No `Strict-Transport-Security`, `X-Frame-Options`, `Referrer-Policy`, `X-Content-Type-Options` on any response tested |
| Custom 404 | **Not applied** | Missing path returns a 796-byte default page; `404.html` is 18,121 bytes |

**Conclusion:** the `.htaccess` rules (compression, `mod_expires`, `mod_headers`, `ErrorDocument`,
HTTPS rewrite) are **not taking effect** in production — compression and HTTP/2/3 come from LiteSpeed
itself. Either `.htaccess` is not read for this document root or `AllowOverride` disables those modules.
This should be confirmed with the host, because the security headers approved in earlier work are
currently doing nothing live.

**Measured value of compression (local A/B, identical files):**

| Metric | Uncompressed | Compressed | Change |
|---|---|---|---|
| Mobile FCP | 8.47 s | 2.97 s | −65 % |
| Mobile LCP | 11.03 s | 4.32 s | −61 % |
| Mobile SI | 10.92 s | 6.44 s | −41 % |
| Mobile score | 31 | 59 | +28 |
| Desktop LCP | 2.53 s | 0.93 s | −63 % |
| Desktop score | 71 | 76 (median), 95 best | +5 … +24 |

That gain **is already realised on the live site** — which is why the live mobile score (35–42) is close
to the compressed local score (42–66) and not to the 31 seen on Live Server.

---

## 6. Best Practices — audit by audit (Phase 4)

### 6.1 Score arithmetic (Lighthouse 13, total weight 26)

| Audit | Weight | Local build | Live build |
|---|---|---|---|
| `is-on-https` | 5 | pass | pass |
| `deprecations` | 5 | pass | pass |
| `third-party-cookies` | 5 | pass | pass |
| `paste-preventing-inputs` | 3 | pass | pass |
| `geolocation-on-start`, `notification-on-start` | 1 + 1 | pass | pass |
| `image-aspect-ratio` | 1 | pass | **FAIL** |
| `image-size-responsive` | 1 | pass | **FAIL (mobile only)** |
| `doctype`, `charset` | 1 + 1 | pass | pass |
| `errors-in-console` | 1 | pass | **FAIL** |
| `inspector-issues` | 1 | pass | pass |
| `csp-xss`, `has-hsts`, `origin-isolation`, `clickjacking-mitigation`, `trusted-types-xss`, `baseline`, `js-libraries`, `valid-source-maps`, `redirects-http` | 0 | n/a | n/a |

- Local: **26/26 → 100** (12 of 12 runs).
- Live mobile: 23/26 → 88.5 → **88** ✔ arithmetic matches exactly.
- Live desktop: 24/26 → 92.3 → **92** ✔ arithmetic matches exactly.

### 6.2 Failures actually measured on the live site

| # | Audit | Affected resource | Root cause | Cause type | Fixable without source? | Risk / impact |
|---|---|---|---|---|---|---|
| 1 | `errors-in-console` (w 1) | `https://kit.fontawesome.com/a076d05399.js` | FontAwesome Kit v4 returns no `Access-Control-Allow-Origin` → CORS block + `net::ERR_FAILED` in the deployed build. **Already removed from the local build.** | Third-party service + source `<script>` | **No** (CORS is set by FontAwesome; removing the tag is a source edit) | −1 BP point; also breaks icon rendering and *is the reason the live build's Accessibility is 73, not 97* |
| 2 | `image-aspect-ratio` (w 1) | `assets/img/lang_logo/sqlite_logo.webp` (`.js-marquee .brand__item img`) | Image intrinsic ratio ≠ rendered box (marquee CSS sizing) | Source (image/CSS) | **No** | −1 BP point; mild distortion |
| 3 | `image-size-responsive` (w 1, mobile) | `assets/img/logo/skilledU_Logo.png` | Intrinsic size below displayed size at DPR 2 → soft logo | Source (image file) | **No** | −1 BP point (mobile), blurry logo |

All three also fail `image-alt`-adjacent accessibility checks in the deployed build (24 images without
`alt`), which is why live Accessibility is 73. **The local build passes all of these** — measured
Accessibility 97 (only `color-contrast` fails, the intentionally preserved footer link colour) and
Best Practices 100.

### 6.3 Audits that are scored but *cannot* differ by hosting

`is-on-https` (5) passes on any HTTPS origin; `deprecations` (5) and `paste-preventing-inputs` (3) are
source/JS properties; `geolocation`/`notification` (1 each) and `inspector-issues` (1) are page behaviour.
No server or CDN setting changes any of them.

### 6.4 Why your 77 cannot be reproduced here (honest analysis)

`77 % × 26 = 20.0` → exactly **six weighted points lost**. Available weights are {5, 5, 5, 3, 1×12, 0}.

- **5 + 1** is the only plausible combination: one 5-point audit plus one weight-1 audit.
- The 5-point audits are `is-on-https` (impossible to fail on HTTPS), `deprecations` (identical JS in both
  builds, passes everywhere) and **`third-party-cookies`** — the only 5-point audit that can flip with
  browser cookie policy. `index.html` embeds `https://www.google.com/maps/embed?...` (line 4221), and the
  deployed build also loads the FontAwesome Kit, both of which set third-party cookies on a profile that
  permits them.
- The weight-1 partner is most likely `image-size-responsive` or `image-aspect-ratio` (DPR/layout
  dependent) or `errors-in-console` (present in the deployed build).

Verification attempted: a local run with third-party-cookie protections explicitly disabled
(`--disable-features=TrackingProtection3pcd,ThirdPartyStoragePartitioning`) still passed
`third-party-cookies` → **the failure cannot be reproduced in this environment** (Lighthouse does not
count cookies from an iframe served inside a localhost origin here).

**What this means:** your 77 is environment-dependent (browser cookie policy, DPR, and whether
`kit.fontawesome.com` was reachable), not a defect that hosting configuration can remove. Exporting the
JSON of that exact run would pin the weight-1 audit definitively; until then the 5+1 attribution above is
the only one consistent with the weights.

**Blocked target:** Mobile Best Practices 90+ requires removing the Google Maps iframe (or replacing it
with a click-to-load facade), because `third-party-cookies` is worth 5 points and no HTTP header, caching
rule, CDN setting or MIME change affects it. That is a DOM/source change and is therefore **not applied**.

---

## 7. No-source-code options — state and proposal (Phase 6/7)

Nothing below has been applied. Each item is server/CDN configuration only.

| # | Proposed change | Current state | Measured / expected effect | Risk | Recommendation |
|---|---|---|---|---|---|
| 1 | **Confirm Brotli/gzip at the host** | **Already active** (`br`, −87 % HTML) | Already counted in the live numbers | none | **No action needed** |
| 2 | **HTTP/2 + HTTP/3** | **Already active** (`h2` 158, `h3` 7, `alt-svc`) | Already counted | none | **No action needed** |
| 3 | **Cache-Control for static assets** (host panel / LiteSpeed cache policy; `.htaccess` `mod_expires` currently ineffective) | Missing | Lighthouse first-load score: **no change** (`cache-insight` weight 0). Repeat visits: 5.2–9.7 MB no longer re-downloaded | Stale assets after deploy → use `?v=` (already on `my_css.css`, `aicourses.css`) or short HTML TTL. Cache purge on release | **Recommended, low risk, score-neutral** |
| 4 | **HTTP→HTTPS 301 at the host** | Port 80 returns 200 | Lighthouse: **no change** (`redirects-http` weight 0). Real benefit: no duplicate HTTP origin, correct canonical | Minimal; verify no redirect loop and valid certificate | **Recommended (security/canonical), not a score lever** |
| 5 | **Security headers at the host** (HSTS, XFO, `Referrer-Policy`, `nosniff`) | Missing (rules exist in `.htaccess` but are not served) | Lighthouse: **no change** (`has-hsts`, `clickjacking-mitigation` are weight 0) | HSTS is sticky — start with `max-age=300`; XFO `SAMEORIGIN` is safe (the Maps iframe is *embedded by* us, we are not framed) | **Recommended for real security; ask host why `.htaccess` is ignored** |
| 6 | **Edge image optimisation** (Cloudflare Polish/Image Resizing or LiteSpeed image optimisation) | 2.68 MB + 1.75 MB hero images served as-is | Live `image-delivery-insight`: **3.7 MB** savings. Expected mobile LCP −0.5…−1.5 s → **+5–10 mobile points**, desktop +2–5. **Will not reach 90** | Format negotiation must preserve appearance — verify the two hero images at 390×844, 768×1024, 1440×900; cache purge; possible cost | **Best remaining lever, with staging check and your approval** |
| 7 | **CDN / closer PoP** | TTFB 59–70 ms server, 482 ms LCP TTFB on throttled mobile | Small (tens of ms); mobile bottleneck is CPU/parse, not RTT | Cache-purge discipline; exclude any PHP | **Low priority** |
| 8 | **Server-side CSS/JS minify + combine** (LiteSpeed page optimisation / CDN auto-minify) | Not active | Render-blocking 1,010 ms live is mostly third-party CSS; could shave several hundred ms → estimated **+5–15 mobile** | **High:** reordering/combining changes the cascade and can alter layout or break scripts; conflicts with the "no UI change" rule | **Only with staging + explicit approval + 3-viewport visual diff** |

**Explicitly rejected (functional risk):** Rocket Loader / automatic JS deferral (already tried earlier and
it regressed TBT), removing stylesheet links, rewriting the Maps iframe, lazy-loading below-fold images,
adding `fetchpriority`, deleting GA — all require source edits.

**Not repeated:** JS `defer` experiment (previously regressed mobile TBT), CSS link removal, logo/content
rewrites. No measured bottleneck was re-tested with a method that already failed.

---

## 8. Why 90+ Performance is blocked (measured, not asserted)

| Requirement for 90+ | Current measured value | Can hosting fix it? |
|---|---|---|
| LCP < 2.5 s (mobile) | 4.32 s compressed local; 5.6–7.1 s live | **No** — 24 render-blocking stylesheets delay discovery/paint; LCP element has no `fetchpriority`; live LCP is a decorative SVG painted after 1,079 ms of render delay |
| TBT < 200 ms (mobile) | 620 ms compressed local; 670–2,540 ms live | **No** — main-thread Style & Layout alone is 3.3–4.4 s from DOM size and 20+ scripts |
| Speed Index < 3.4 s (mobile) | 6.44 s compressed local; 8.4–14.6 s live | **No** — same parse/layout cause |
| FCP < 1.8 s (mobile) | 2.97 s compressed local; 4.1–4.2 s live | Partly (compression already applied); remaining is render-blocking CSS |
| Desktop score ≥ 90 | median 76, one run 95 | **Not reliably** — desktop needs the same TBT/SI reductions (TBT is already 50–120 ms, so SI/CLS are the blockers) |

The live site is the proof: Brotli + HTTP/2 + HTTP/3 are already serving, and mobile is still 35–42.
Removing transfer cost does not remove parse/execute cost.

---

## 9. Regression check

| Category | Local (12 runs) | Live (2 runs) | Regression caused by this task |
|---|---|---|---|
| Accessibility | **97** (only `color-contrast`, the preserved footer link colour) | 73 (deployed build: missing alt text, CORS-blocked icon kit) | None — no change made |
| SEO | **100** | 91 (deployed build: 24 images without `alt`; local build passes) | None |
| Best Practices | **100** | 88 / 92 | None |
| Performance | unchanged (no change applied) | unchanged | None |

The live Accessibility 73 / SEO 91 are properties of the **older deployed build**, not of the local tree
and not of anything done in this task. Deploying the current local build would remove the FontAwesome
console error and the missing `alt` attributes (that build measures 100 BP / 97 A11y / 100 SEO locally),
but deployment is out of scope and was not performed.

---

## 10. UI and functionality verification

- **Zero edits:** `git status` is identical before and after (459 entries); the only new path is this
  report.
- Test servers were read-only; no file was served modified, and no HTML/CSS/JS was rewritten on the fly.
- Because output bytes are unchanged, layout, typography, images, responsive breakpoints, navigation and
  forms are unchanged **by construction** at 390×844, 768×1024 and 1440×900. The only writes to production
  were four `GET` requests made by Lighthouse (plus `curl` header checks) — no state, cookie or content was
  altered.
- No package, plugin or dependency was installed.

---

## 11. Files and reproduction

Evidence (outside the project, in `%TEMP%\opencode`):

- `idx-plain-{mobile,desktop}-{1,2,3}.json` — local uncompressed, 6 runs
- `idx-gzip-{mobile,desktop}-{1,2,3}.json` — local compressed, 6 runs
- `idx-3pc-mobile-1.json` — third-party-cookie test run
- `prod-{mobile,desktop}-{1,2}.json` — live site, 4 runs

Commands (identical conditions for every run):

```
python -m http.server 8765 --bind 127.0.0.1                       # local uncompressed
python gzip_server2.py                                            # local gzip+cache :8766 (read-only)
npx lighthouse <url> --output=json --chrome-flags="--headless=new --disable-gpu \
  --disable-background-timer-throttling --disable-renderer-backgrounding \
  --disable-backgrounding-occluded-windows" [--preset=desktop]
```

## 12. Remaining blockers (final statement)

1. **Mobile Performance 90+ cannot be achieved without source changes** — verified on the live host with
   Brotli and HTTP/3 already enabled (38.5 average). The ceiling observed under hosting-only conditions is
   **66** (best run), median **59**.
2. **Desktop Performance 90+ is not verified** — median 76, mean 82, one 95 run not reproducible.
3. **Mobile Best Practices 90+ is met on the current local build (100)**; the live build is 88 because of
   three source-level items, two of which are image attributes and one a FontAwesome Kit console error that
   the local build has already removed.
4. **Your 77 is not reproducible in either environment**; the weights allow only a 5+1 split, and the
   5-point audit that can vary is `third-party-cookies` from the Google Maps iframe — a DOM change to fix.
5. The `.htaccess` caching/security rules are **not being served** by the live host; confirm with the
   provider before assuming any earlier header work is live.

Within the preservation rules, the honest deliverable is: keep compression/HTTP-2-3 (already on), add
caching + HTTPS redirect + security headers at the host (real gains, zero score change), optionally add
edge image optimisation (the only remaining lever with a measurable effect, still not 90+), and accept
that the two Performance targets require the source-level work listed in §8.
