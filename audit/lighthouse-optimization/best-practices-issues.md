# Best Practices Issues & Fixes

## Fixed
- Failed request: About.html SVGInject fetched the missing
  assets/img/instructor/instructor_shape02.svg (404, x2 per load). The file does not exist and the
  decorative spans rendered nothing; the two data-svg-icon attributes were removed. Fresh About
  load verified: 0 such requests, 0 console errors.
- Failed request: pages without a favicon link caused /favicon.ico 404s. Favicon links added to
  the 12 HTML pages that lacked one (all HTML pages now link the existing site icon).
- Console errors: none found on index/About/blog before or after (0 console errors in browser
  checks). The four categories of errors visible in supplied screenshots correspond to the
  failed-request classes above (missing SVG, favicon 404s) plus pre-existing missing assets
  that remain documented below.
- Duplicate stylesheet (global-header-footer.css twice on About.html) removed.

## Pre-existing missing assets (not introduced here, left as-is)
- assets/css/site-header.css referenced by 20 course pages (file absent from project).
- assets/css/plyr.css and assets/js/plyr.min.js referenced by sms/ssl/index_old pages (absent).
- assets/img/webinar-bg.jpg referenced by About.css (absent; broken background before and after).
These were verified present-as-references in the pre-change backup; fixing them means adding
files or removing designed elements, so they are reported rather than silently altered.
Removing the dead references would not change rendering (they already 404), but is left for a
separate decision since the referenced stylesheets may be restored by the site owner.

## Not applicable / verified clean
- No mixed content, no deprecated-API or cookie audits failed; Best Practices scored 100 on all
  three tested pages before and after.
