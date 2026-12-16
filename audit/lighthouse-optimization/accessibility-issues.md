# Accessibility Issues & Fixes

## Fixed
- image-alt: added alt to 96 decorative event-marquee images (alt="") and 1 content image
  (all-courses Python DS image, alt matching its sibling card). 103 missing-alt instances resolved.
- link-name: aria-label added to 365 links (social icon links on every page — Facebook, Instagram,
  WhatsApp, YouTube, LinkedIn — plus blog "Read More" links named from their card headings).
- link-text: visually-hidden descriptive spans added inside 24 "Read More" links
  (blog.html, blog/index.html) so link purpose is machine- and screen-reader-discoverable
  without changing visible text.
- frame-title: title added to 67 iframes (Google Maps embeds: "SkillEdU Academy location map").
- landmark-one-main: About.html (the only tested page without a main landmark) got role="main"
  on its first content section. Other template pages already contain <main>.
- heading-order: renumbered only class-styled headings whose computed rendering was verified
  identical before/after (font-size/weight/line-height/margins probed in browser):
  footer widget titles h4->h2 (200), sidebar widget titles h4->h3, course card titles h5->h3 (207),
  work-list titles h4->h3, sidebar post titles h5->h4 (70), blog post-content titles h4->h3,
  tutorial card titles h5->h3, no-results heading h4->h3, About program cards h3->h2 (3, with an
  explicit CSS rule preserving the original 20px/1.35 rendering).
- listitem: invalid <li> inside div.blog__post-content-five converted to <span> (9 instances,
  index/orig_384/resolved_test) — same classes/computed layout (flex item).

## Remaining (intentionally skipped)
- color-contrast (all pages): footer copyright text and bottom-menu links #6d6c80 on #1c1a4a
  = 3.16:1 (needs 4.5:1). Fixing requires changing the footer text colour, i.e. a visible UI
  change — prohibited by the task priority order (preserve UI above scores). This is the sole
  remaining accessibility failure; it caps Accessibility at 97 on the tested pages.
- Inline style attributes inside PHP-rendered markup and PHP-echoed scripts were left untouched
  (dynamic context) — see restructuring report of the previous phase.
