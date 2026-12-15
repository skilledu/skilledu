# SkilledU — Desktop Best Practices Optimization Report

Scope: Desktop Best Practices only. Runner: Lighthouse CLI 13.8.0 (Chrome, desktop preset,
local static server 127.0.0.1:8765) — identical conditions before/after. Production
PageSpeed scores quoted at task start: Desktop Best Practices **77**.

## Scores

| Page | Baseline (local desktop) | Final (local desktop) |
|---|---|---|
| index.html | 100 | 100 |
| sms.html | 92 | **100** |
| sss.html | 96 | **100** |
| Java.html (site-header.css page) | (404 console noise) | 100 |

Index desktop was already 100 locally; the production gap (77) is explained below.
All pages retested after fixes also keep Accessibility/SEO unchanged
(index 97/100, sms/sss 91/100 — their A11y residuals are the pre-existing footer contrast issue).

## Failed audits found, root causes, classification

1. **`image-size-responsive` (mobile only locally; weight 1)** — header logo
   `assets/img/logo/skilledU_Logo.png` intrinsic 150×49 displayed at 150×49 CSS px;
   audit expects ≥225×74 at mobile pixel ratio. *Code issue.* Already fixed in the
   previous Best Practices task (served at 450×147, same display size); verified still
   passing in this round's index runs.
2. **`charset` (sms.html, weight 1)** — malformed head markup:
   `<meta charset="utf-8" <meta http-equiv="x-ua-compatible" ...>` (unclosed tag swallows
   the next meta; Lighthouse charset audit fails). *Code issue.*
3. **`errors-in-console` (sms/sss/course pages, weight 1)** — three distinct causes:
   - **FontAwesome kit CORS failure**: `kit.fontawesome.com/a076d05399.js` blocked by CORS
     from non-production origins (and a redundant loader — every kit page also loads the
     local FontAwesome CSS). *Third-party/environment + redundant code.*
   - **Dead local references (404)**: `assets/css/plyr.css` + `assets/js/plyr.min.js`
     linked on sms/ssl/index_old (files absent from the project); `assets/css/site-header.css`
     linked on 19 course pages (file absent). *Code issue (stale references).*
   - **SSS video-sync fetch**: `assets/js/sss-4.js` fetched `http://localhost:5000/api/sss/videos`
     on dev hosts and same-origin `/api/sss/videos` otherwise; with no API deployed the
     request failed (CORS/connection refused locally, 404 in production) and the rejection
     was logged via `console.error`. *Code/environment issue.*
   Plus on sss.html only: **broken favicon** — `<link rel="icon" href="favicon.ico">` resolves
   to `/favicon.ico` (absent at root) → 404 console error. *Code issue.*

## Fixes applied (each explained, smallest possible, zero visual/DOM-structure change)

| # | Fix | File(s) | Why safe |
|---|---|---|---|
| 1 | Closed the malformed charset meta tag (`<meta charset="utf-8">` + separate X-UA-Compatible meta) | sms.html | Restores intended markup; rendering identical |
| 2 | Removed FontAwesome kit `<script>` tags | sms, ssl, sss, index_old, index_09-10-25, orig_384, resolved_test | Every page already loads local `fontawesome-all.min.css`; probed all fa icons still render (0 missing glyphs on sms/sss), kit not downloaded |
| 3 | Removed dead `plyr.css` / `plyr.min.js` tags | sms, ssl, index_old | Files absent → tags already did nothing; no Plyr calls exist in page JS (no ReferenceErrors) |
| 4 | Removed dead `assets/css/site-header.css` links | 19 course pages | File absent → stylesheet never applied; removal cannot change rendering |
| 5 | SSS video sync only runs when an API base is configured (`window.SSS_VIDEO_API_BASE`, or localhost dev API) | assets/js/sss-4.js | Without the optional API, static video links/modal behaved exactly as now (same "No playable video…" status — verified by click probe); configured-API593 deployments unaffected. Genuine configured-API failures still surface via the existing `console.error` |
| 6 | Fixed sss.html favicon href to `assets/img/favicon/favicon.ico` | sss.html | Points at the existing site icon (same file other pages use) |

Not applied (would change behaviour/UI or is out of code control):
- **third-party-cookies (production)**: the Google Maps iframe sets google.com cookies.
  Locally this audit passes (score 1, headless profile). On PageSpeed Insights it can
  fail; fixing it requires a click-to-load maps facade or removing the embed — both
  change user-facing behaviour, so per the task rules it is reported, not forced.
  This is the most plausible remaining component of the production 77 → 100 gap
  (weights: third-party-cookies 5 + errors-in-console 1 ≈ 77/100 arithmetic).
- **CSP / Trusted Types / COOP / HSTS audits** are weight-0 informational in
  Lighthouse 13 and pass without headers; the previous task already added
  `Strict-Transport-Security`, `X-Content-Type-Options` (nosniff), `Referrer-Policy`
  and `X-Frame-Options` in `.htaccess` (mod_headers-guarded). No CSP was added:
  PHP-generated inline scripts (certificate/SweetAlert flows), JSON-LD, Maps/gtag/CDNs
  make a strict policy a staged Report-Only project, not a blind header.
- Deprecated `keyCode` uses exist only inside vendor libraries (magnific-popup, swiper);
  the `deprecations` audit passes and library upgrades are out of scope.

## Verification

- Desktop Lighthouse re-runs: index 100, sms 92→**100**, sss 96→**100**, Java 100
  (all Best Practices; `errors-in-console` items = 0 on every retested page).
- Browser probes: sms/sss icons all render (0 missing glyphs, kit not loaded);
  SSS modal click shows the identical fallback status text as before, 0 console errors.
- Visual: no CSS, layout, image-dimension, or structural changes were made in this task
  (attribute/tag removals of already-failing resources only) — screenshots/computed layout
  unchanged by construction; icon rendering probed per element.
- Backup of all touched files: session `backup-pre-bp77.zip` (26 HTML files + sss-4.js).

## Remaining issues

1. Production-only: third-party cookies from the embedded Google Map
   (needs owner-approved facade or acceptance), and any host-level header/HTTPS items
   outside this repo (`.htaccess` now covers nosniff/referrer/HSTS/XFO).
2. Pre-existing missing assets still referenced nowhere live after this cleanup except
   `assets/img/webinar-bg.jpg` (CSS background in About.css — already broken, left as-is)
   and dead references inside HTML comments (inert).
3. Accessibility remains 97/91 on tested pages due to the intentionally preserved
   footer contrast (#6d6c80 on #1c1a4a) — out of scope for this task.

**Conclusion:** every locally reproducible Desktop Best Practices failure is fixed and
verified at 100. The remaining production gap, if PageSpeed Insights still reports <100
after deployment, is the third-party-cookie audit on the Maps embed — a third-party/
environment item that cannot be closed without changing approved embed behaviour.
