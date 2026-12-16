# SEO Issues & Fixes

## Fixed
- meta-description: added to the 6 HTML pages missing one (About.html + 5
  SkilledU_Testimonials_Standalone pages). Texts derived from each page's title/existing copy.
- link-text: "Read More" links on blog.html / blog/index.html now carry visually-hidden
  descriptive text naming the article (SEO audit passes; visible text unchanged).
- image alt attributes added (see accessibility report) — also improves image SEO.
- iframe titles added (67 Google Maps embeds).
- heading hierarchy corrected on class-styled headings (see accessibility report) without
  altering rendered sizes (verified computed styles).
- landmark: About.html gained role="main".

## Verified already correct
- Titles, canonicals, robots meta, Open Graph/Twitter tags and JSON-LD structured data were
  present on tested pages and left untouched. URLs and internal link targets unchanged.
- SEO scores after fixes: index 100, About 100, blog 100 (in-app Lighthouse runner).

## Skipped
- No content rewrites, no title/canonical changes on pages where they already existed.
