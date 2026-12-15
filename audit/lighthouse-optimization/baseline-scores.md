# Baseline Lighthouse Scores (pre-optimization)

Runner: in-app Lighthouse (Chromium, local `python -m http.server` on 127.0.0.1:8765).
The in-app runner reports Accessibility, Best Practices and SEO categories; it does not emit a
Performance category score, so performance was assessed via resource audits (image weights,
render-blocking scripts, duplicate requests) and server logs instead.

| Page | Accessibility | Best Practices | SEO | Performance |
|---|---|---|---|---|
| index.html | 82 | 100 | 83 | not emitted by runner |
| About.html | 82 | 100 | 67 | not emitted by runner |
| blog.html | 88 | 100 | 83 | not emitted by runner |

Baseline failing audits:
- index: color-contrast, frame-title, heading-order, image-alt (24), link-name (3), listitem (3)
- About: color-contrast, frame-title, heading-order, image-alt (24), landmark-one-main, link-name (3), meta-description
- blog: color-contrast, frame-title, heading-order, link-name (3), link-text (12 "Read More")

Baseline programmatic findings:
- 103 images without alt (7 pages, mostly event-marquee photos); 1,712 images without loading optimization.
- 343 social icon links without accessible names; 67 iframes (Google Maps embeds) without title.
- About.html loads assets/css/global-header-footer.css twice; 42 render-blocking head scripts
  (10 gtag configs, 7 FontAwesome kit, 5 path-redirect scripts, 3 SweetAlert, 4 events.js, others).
- 12 HTML pages missing a favicon link (browser requests /favicon.ico -> 404);
  6 HTML pages missing meta description (About + 5 standalone sub-pages).
- Referenced images: 503 files; optimization candidates 137 files / 187 MB
  (ceremony JPGs up to 12.6 MB at 5568px wide, photographic PNGs 1-2.7 MB displayed at a few hundred px).
- Failed request in page: About.html SVGInject fetches assets/img/instructor/instructor_shape02.svg (missing file -> 404).
- .htaccess had no compression or cache headers.
- Console: no JS errors on index/About/blog; failed requests above are the "console errors" class of issues.
