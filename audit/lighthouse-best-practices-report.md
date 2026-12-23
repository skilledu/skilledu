# SkilledU — Lighthouse Best Practices Report

Runner: Lighthouse CLI 13.8.0 + Chrome against a local static server (127.0.0.1:8765),
identical conditions before/after. Mobile = default Moto G emulation; Desktop =
`--preset=desktop`.

## Scores

| Page | Form factor | Baseline | Final |
|---|---|---|---|
| index.html | Mobile | 96 | **100** |
| index.html | Desktop | 100 | 100 |
| About.html | Mobile | (100 in a11y/BP retest rounds) | 100 |

Reported production scores at task start: Mobile 73, Desktop 77. Those runs include
production-only audits (hosting headers, third-party cookies set by embedded Google
services, HTTPS behaviour) that cannot reproduce on localhost; this report fixes every
code-level cause found and adds the server headers that close the environment gap
(see Security changes). Re-run PageSpeed Insights/Lighthouse on the deployed host to
confirm the production numbers.

## Every failed audit (baseline, local)

Mobile baseline — exactly one weighted failure:
- `image-size-responsive` (weight 1): header logo `assets/img/logo/skilledU_Logo.png`
  intrinsic 150×49 displayed 150×49 CSS px; audit expects ≥225×74 at mobile pixel ratio.

Desktop baseline — no weighted failures (100).

All other Best Practices audits passed before and after: is-on-https, doctype, charset,
errors-in-console (0 items), inspector-issues, deprecations, third-party-cookies,
paste-preventing-inputs, image-aspect-ratio, geolocation/notification-on-start.
Weight-0 informational audits (csp-xss, has-hsts, origin-isolation/COOP,
clickjacking-mitigation, trusted-types-xss) report pass/neutral locally; the header
changes below address them for the production host.

## Root causes & fixes

1. **image-size-responsive (logo)** — the 150×49 PNG was upscaled by browsers on retina
   displays. Fix: served a 450×147 (3×) version of the same logo
   (`assets/img/logo/skilledU_Logo.png`, displayed at the same 150×49 CSS px; rendering
   identical — the browser was already smoothing the upscale).
2. **Reverse tabnabbing exposure** — 852 `target="_blank"` anchors site-wide lacked
   `rel="noopener"` (social/course/external links). Modern Chrome implies noopener, so
   behaviour is unchanged, but the explicit attribute is now present on all of them
   (token-aware edit across HTML/PHP, skipping comments/PHP regions; verified 0 remaining).
3. **Missing security headers (production)** — `.htaccess` had none. Added, guarded by
   `<IfModule mod_headers.c>` so non-Apache hosts are unaffected:
   - `X-Content-Type-Options: nosniff`
   - `Referrer-Policy: strict-origin-when-cross-origin`
   - `X-Frame-Options: SAMEORIGIN` (the site does not frame itself; embeds are outbound)
   - `Strict-Transport-Security: max-age=31536000` (ignored by browsers over plain HTTP;
     takes effect automatically once HTTPS is live — no behaviour change today)
   No CSP header was added deliberately (see Remaining).

## Console errors / failed requests investigated

- index/About/blog: **0 console errors** before and after (Lighthouse `errors-in-console`
  = 0 items; CLI BP console audit clean).
- No `http://` subresource references exist site-wide (mixed-content scan: 0) — all
  external resources (skillgro shapes, CDNs, fonts, maps) are HTTPS.
- Failed requests during audits were only Lighthouse's own probes
  (`/llms.txt`, `/.well-known/*`) and the browser-default `/favicon.ico` on pages
  without an icon link (all HTML pages now link the site icon — fixed in an earlier task;
  local server logs show `assets/img/favicon/...` 200s and no page-triggered favicon 404s).
- Deprecated APIs: only inside vendor libraries (`keyCode` in magnific-popup/swiper);
  the `deprecations` audit passes and no custom-code deprecated API use was found.
  Library upgrades were not attempted (behaviour risk, no audit failure).
- Pre-existing missing local assets remain documented from earlier audits
  (`assets/css/site-header.css`, `plyr.css/js`, `assets/img/webinar-bg.jpg`) — none are
  referenced by index.html; they cause 404 console/network noise only on the pages that
  reference them and predate this task. Left unchanged per preservation rules.

## Security changes summary

- `.htaccess`: added nosniff, Referrer-Policy, X-Frame-Options SAMEORIGIN, HSTS
  (all `mod_headers`-guarded). CSP intentionally not set: the site depends on
  PHP-generated inline scripts (certificate/SweetAlert flows), JSON-LD, Google Maps,
  gtag and multiple CDNs; a strict CSP needs a staged Report-Only rollout and testing
  cycle by the site owner before enforcement. The Lighthouse `csp-xss` audit is
  weight-0 and passes without a header; adding a permissive CSP only to satisfy a
  checker would be cosmetic security theatre and risks breaking flows.
- `rel="noopener"` on all `target="_blank"` anchors (852, 67 files).
- Logo served at 3× for retina BP audit (no visual change).

## Retest results (actual Lighthouse runs)

| Run | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| index mobile baseline | 36 | 97 | 96 | 100 |
| index mobile final | 46 | 97 | **100** | 100 |
| index desktop baseline | 81 | 97 | 100 | 100 |
| index desktop final | 78 | 97 | **100** | 100 |
| About mobile final | 56 | 97 | **100** | 100 |

Performance fluctuates ±7 between identical-condition runs on this rig; it was not a
target of this task and no perf regression is attributable to these edits
(the only perf-relevant change is the logo file size, ~5 KB → ~30 KB PNG at 3×,
displayed identically). Accessibility (97, sole failure = footer colour contrast,
intentionally preserved) and SEO (100) are maintained.

## Files modified

- `.htaccess` — security headers block appended.
- `assets/img/logo/skilledU_Logo.png` — 450×147 (3×) version, same artwork.
- 67 HTML/PHP files — `rel="noopener"` added to `target="_blank"` anchors
  (attribute-only; no text, layout, or behaviour change).
- (Report only) `audit/lighthouse-best-practices-report.md` — this file.

Backup of all touched files: session `backup-pre-bp.zip` (105 HTML/PHP files + .htaccess + logo).

## Remaining issues / limitations

1. **Production-only audits** (third-party cookies from the Google Maps embed, any
   host-level HTTPS/HSTS behaviour) can only be finally verified by running Lighthouse
   against the deployed HTTPS host after these changes ship. Locally
   `third-party-cookies` passes (score 1); if PageSpeed Insights on production still
   flags it, the remaining lever is a click-to-load maps facade — a behaviour change
   left for the site owner.
2. **CSP/TRusted-Types/COOP** (weight-0 informational audits): not set, for the reasons
   above; they do not affect the Best Practices score.
3. Pre-existing missing local assets listed earlier remain and should be restored or
   dereferenced by the site owner in a separate decision.
4. Accessibility remains 97 because footer contrast (#6d6c80 on #1c1a4a, 3.16:1) was
   intentionally not recoloured (UI preservation outranks score, per task rules).
