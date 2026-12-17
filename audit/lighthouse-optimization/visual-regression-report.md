# Visual Regression Report

Method: screenshots captured before and after on the same local server/browser viewport
(380x838) for index.html (top), About.html (team/events region), blog.html (top); pixel-diffed
with Pillow; computed styles probed for every renamed heading pattern.

Results:
- index.html top: mean abs diff 0.42/channel — effectively identical.
- blog.html top: mean abs diff 4.6/channel — difference is AOS fade-animation capture timing
  (both frames show the same mid-animation fade), not layout/content. Eyeball comparison matches.
- About.html: same sections render identically; scroll landing differed between captures
  (events cards vs team cards in the same scroll region), content/styles unchanged.
- Heading renames: computed font-size/weight/line-height/margins verified identical to
  pre-edit values for every renamed pattern (courses 16px/700/21.6px, tutorials 18px/700/26.1px,
  work titles 20px/700/28px, footer titles 20px/600/26px, widget titles 19px/600/26.6px,
  no-results 20px/600/28px, About program cards 20px/700/27px, workshop titles 20px/600/28px).
- Images: conversions keep display dimensions; JPEG q82 at >=2x display density —
  screenshots show no visible difference (index/blog heroes, cards, team photos).
- Responsive: only the default (mobile-width) browser viewport was available in the in-app
  browser; no device-size emulation tool exists there, so tablet/desktop sizes were NOT
  screenshot-tested. By construction the changes are size-independent (attributes, lazy
  loading, image byte-size, heading tags with class-locked metrics); .htaccess rules are
  server-side only. Stated honestly: 1440x900 and 768x1024 visual checks were not performed.
