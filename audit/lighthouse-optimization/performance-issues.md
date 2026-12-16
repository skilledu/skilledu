# Performance Issues & Fixes

## Findings
- Referenced image payload dominated by oversized files: 137 referenced images
  (187 MB total) far exceeded display sizes — e.g. ceremony JPGs at 5568px/12.6 MB shown in
  ~500px gallery cards, photographic PNGs of 1-2.7 MB (blog thumbs, SMS/SSL cards 1080x1350,
  course-details ~1800px) displayed at a few hundred px.
- 974 below-fold images had no loading="lazy"; 1,539 images had no decoding hint.
- 10 gtag-config scripts render-blocked in <head>; About.html loaded one stylesheet twice.
- No server compression/caching configuration (.htaccess).
- FontAwesome kit (7 pages) and SweetAlert (3 PHP pages) are render-blocking third-party scripts.
- events.js (4 pages) is render-blocking in <head> but registers an error-capture listener that
  must be active before images error — cannot be deferred safely.

## Fixes applied
- Images: 117 photographic PNGs converted to JPEG (q82, max 1200px wide where larger) with all
  references updated (327 swaps across 53 text files, 0 stale refs verified); oversized JPEGs/WebPs
  resized to 1600px/q80. Candidate payload 187 MB -> 14.5 MB. Displayed sizes unchanged, so
  rendering is visually identical (JPEG q82 at 2-4x display density).
- loading="lazy" added to 974 below-fold images (exempting header, first-section/hero, first two
  images, and hero/banner-classed images per page); decoding="async" added to 1,539 images.
- defer added to the 10 gtag-config scripts (assets/js/AI-Courses.js) — dataLayer queue pattern
  is order-safe with the async gtag.js.
- Duplicate global-header-footer.css <link> removed from About.html (first occurrence removed,
  later occurrence kept so the effective cascade is unchanged).
- .htaccess: mod_deflate compression + mod_expires caching for CSS/JS/images/fonts
  (guarded by IfModule; takes effect on Apache production hosting).

## Intentionally skipped (would risk UI/functionality)
- FontAwesome kit defer (icon font flashes/replaces <i> elements; FOUC risk).
- SweetAlert defer in PHP pages (load-order vs page scripts).
- events.js defer (error-capture listener must register before image errors can fire).
- Path-redirect scripts (AI-Courses-2.js/index-2.js group) defer: they redirect before first
  paint on certificate-like URLs; deferring would flash the wrong page.
- Blanket CSS/JS minification and unused-CSS removal: theme sheets (main.css, my_css.css,
  bootstrap) are shared across pages with runtime-injected classes (Swiper/AOS clones);
  removing rules without per-page coverage proof risks visual regressions. Not attempted.
- width/height attributes on images: existing containers fix display boxes; adding mismatched
  intrinsic-ratio attributes could trip aspect-ratio audits. Layout-shift risk is already
  bounded by fixed-size containers.
- Font weight reduction / preload changes: would alter rendered typography or waste bandwidth.
