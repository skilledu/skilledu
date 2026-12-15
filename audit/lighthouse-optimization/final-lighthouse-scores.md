# Final Lighthouse Scores

Runner conditions: in-app Lighthouse (Chromium) against local static server
127.0.0.1:8765 — same conditions before/after. The runner emits Accessibility,
Best Practices and SEO categories only; no Performance score is reported by it (see below).

| Page | Category | Baseline | Final |
|---|---|---|---|
| index.html | Accessibility | 82 | 97 |
| index.html | Best Practices | 100 | 100 |
| index.html | SEO | 83 | 100 |
| About.html | Accessibility | 82 | 97 |
| About.html | Best Practices | 100 | 100 |
| About.html | SEO | 67 | 100 |
| blog.html | Accessibility | 88 | 97 |
| blog.html | Best Practices | 100 | 100 |
| blog.html | SEO | 83 | 100 |

Performance (no score emitted by runner): measured by payload and requests instead —
referenced-image candidate payload 187 MB -> 14.5 MB; 974 images lazy-loaded;
1,539 images decoding=async; 10 render-blocking gtag scripts deferred; 1 duplicate
stylesheet request removed; gzip + cache headers configured in .htaccess for production.
Localhost scores would not be representative of production network conditions in any case.

Remaining failure (all pages): color-contrast — footer text #6d6c80 on #1c1a4a (3.16:1).
Not fixed because the task's priority order puts preserving the approved UI above scores;
lightening the footer text would visibly change the design. If the design owner approves a
footer text colour of e.g. #9a97ad (~5.5:1), Accessibility can reach 100 with a one-line CSS change.

Console: 0 errors on index/About/blog after fixes; the missing-SVG 404 on About is eliminated.
No new console errors introduced (verified per page).
