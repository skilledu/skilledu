# CSS/JS Extraction Report

Project-wide extraction of internal `<style>` blocks, inline `style="..."` attributes, internal `<script>` blocks, and inline event handlers from every HTML file into same-directory external CSS/JS files.

## Summary totals

| Metric | Count |
|---|---|
| HTML files processed | 66 |
| `<style>` blocks extracted | 110 |
| CSS files created from `<style>` blocks | 110 |
| Inline `style=` attributes converted | 883 |
| Inline-style CSS files created (`*-inline.css`) | 66 |
| Inline `<script>` blocks extracted | 93 |
| JS files created from inline scripts | 93 |
| Inline event handlers converted | 35 |
| Event-handler JS files created (`*-events.js`) | 6 |
| `<script type="application/ld+json">` blocks left untouched | 42 |

## Extraction rules

- Each `<style>` block is written verbatim to a same-directory CSS file (`<stem>.css`, `<stem>-2.css`, …) and replaced **in place** by `<link rel="stylesheet" href="<file>">`, preserving cascade order.
- Each inline `<script>` block (no `src`, not JSON-LD) is written verbatim to a same-directory JS file (`<stem>.js`, `<stem>-2.js`, …) and replaced **in place** by `<script src="<file>"></script>`, preserving execution order.
- Each inline `style="..."` attribute is converted to a generated class (`sk-inline-N`) whose declaration is stored in `<stem>-inline.css` and linked last in `<head>`. Selectors are tripled (`.sk-inline-N.sk-inline-N.sk-inline-N`) so converted styles keep winning over page stylesheets exactly as the inline attribute did.
- Each inline `on*` handler is removed and re-implemented with `addEventListener` in `<stem>-events.js`, loaded in `<head>`. The element is marked with `data-sk-h="N"`. `error` handlers use a capture-phase delegated listener (registered before images load) and remove the marker before running, matching the original `this.onerror=null` guard.
- `application/ld+json` blocks are structured data, not executable script, and are left in place (42 blocks).
- Filenames are URL-encoded in `href`/`src` where needed (e.g. `Programming-with-C++.css`), so links resolve correctly.

## Verification

- Post-extraction scan of all 66 HTML files: **0** `<style>` blocks, **0** inline `style=` attributes, **0** inline scripts, **0** inline handlers remain.
- Content audit against `HEAD`: all 110 extracted CSS files and all 93 extracted JS files are byte-identical to the original block bodies (modulo CRLF/LF line endings). All 883 converted inline declarations and all 35 handler bodies match the originals, in order.
- All 99 generated JS files pass `node --check`. All generated CSS files have balanced braces and contain no `<style>` wrappers.
- Every generated stylesheet/script reference resolves to an existing same-directory file. (22 pre-existing broken references to `assets/css/site-header.css` / `assets/css/plyr.css` exist in `HEAD` and were not introduced by this extraction.)
- Baseline note: a naive regex count reported 888 inline styles / 36 handlers. Token-aware analysis (skipping comments and script/style contents) shows the true attribute counts are 883 / 35; the difference is 5 `style=` texts inside comments/scripts and 1 `onclick` inside a JavaScript template literal in `index.html` (now preserved verbatim in `index-3.js`).
- JavaScript that toggles `element.style.display`/`opacity` (blog search filter, testimonial player icons, scroll reveal) sets explicit values, which override the converted classes; elements it resets with `""` never carried a converted `display`/`opacity` inline style, so behaviour is unchanged.

## Inline handlers converted (35)

By event: `click` × 31, `error` × 4. Files affected: `About.html` (2), `all-courses.html` (2), `blog.html` (12), `contact.html` (1), `index.html` (6), `blog/index.html` (12).

## Per-file summary

| HTML File | CSS Files | JS Files | `<style>` Blocks | Inline Styles | Inline Scripts | Handlers |
|---|---|---|---|---|---|---|
| 404.html | 2 | 0 | 1 | 12 | 0 | 0 |
| AI-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| About.html | 8 | 3 | 7 | 11 | 2 | 2 |
| Advanced AI Engineering.html | 5 | 1 | 4 | 7 | 1 | 0 |
| Advanced-AI-Engineering.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Backend-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| Cordova.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Electron.html | 4 | 1 | 3 | 9 | 1 | 0 |
| Frontend-Advance.html | 4 | 1 | 3 | 9 | 1 | 0 |
| Frontend-Basic.html | 3 | 2 | 2 | 10 | 2 | 0 |
| Full-Stack-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| IOT.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Java.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Master-Python-Data-Science-ML.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Mern-stack-development.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Mobile-App-Courses.html | 2 | 2 | 1 | 6 | 2 | 0 |
| Next-Gen AI.html | 5 | 1 | 4 | 7 | 1 | 0 |
| Next-Gen-AI.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Privacy-Policy.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Programming-with-C++.html | 2 | 2 | 1 | 10 | 2 | 0 |
| React-Native-development.html | 3 | 1 | 2 | 9 | 1 | 0 |
| Refund-Policy.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Term-of-Use.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Terms-and-Conditions.html | 2 | 1 | 1 | 6 | 1 | 0 |
| all-courses.html | 2 | 2 | 1 | 6 | 1 | 2 |
| blog.html | 2 | 2 | 1 | 11 | 1 | 12 |
| career-internship.html | 2 | 2 | 1 | 7 | 2 | 0 |
| ceremony.html | 1 | 0 | 0 | 6 | 0 | 0 |
| contact.html | 2 | 2 | 1 | 8 | 1 | 1 |
| forntend-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| generative-AI-builder.html | 4 | 1 | 3 | 10 | 1 | 0 |
| index.html | 4 | 5 | 3 | 27 | 4 | 6 |
| index_09-10-25.html | 2 | 3 | 1 | 6 | 3 | 0 |
| index_old.html | 2 | 2 | 1 | 6 | 2 | 0 |
| node-js.html | 4 | 1 | 3 | 9 | 1 | 0 |
| orig_384.html | 2 | 3 | 1 | 56 | 3 | 0 |
| php-with-laravel.html | 4 | 1 | 3 | 9 | 1 | 0 |
| php-without-framework.html | 4 | 1 | 3 | 9 | 1 | 0 |
| python-django.html | 5 | 1 | 4 | 9 | 1 | 0 |
| python-ml.html | 4 | 1 | 3 | 9 | 1 | 0 |
| resolved_test.html | 2 | 3 | 1 | 54 | 3 | 0 |
| sms.html | 3 | 3 | 2 | 7 | 3 | 0 |
| ssl.html | 2 | 3 | 1 | 7 | 3 | 0 |
| sss.html | 2 | 6 | 1 | 7 | 6 | 0 |
| testimonial.html | 2 | 2 | 1 | 88 | 2 | 0 |
| SkilledU_Testimonials_Standalone/Privacy-Policy.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/Term-of-Use.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/all-courses.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/contact.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/sms.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/testimonial.html | 2 | 2 | 1 | 85 | 2 | 0 |
| blog/index.html | 2 | 2 | 1 | 11 | 1 | 12 |
| blog/can-ai-think-like-a-human-ai-agents/index.html | 2 | 1 | 1 | 10 | 1 | 0 |
| blog/can-machines-learn-from-their-mistakes/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| blog/frontend-vs-backend-vs-full-stack/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/how-ai-helps-developers/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/how-apis-help-applications-communicate/index.html | 2 | 1 | 1 | 32 | 1 | 0 |
| blog/how-github-changed-developer-collaboration/index.html | 2 | 1 | 1 | 12 | 1 | 0 |
| blog/what-does-a-full-stack-developer-do/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| blog/what-makes-a-website-fast-secure-user-friendly/index.html | 2 | 1 | 1 | 11 | 1 | 0 |
| blog/why-developers-use-frameworks/index.html | 2 | 1 | 1 | 15 | 1 | 0 |
| blog/why-javascript-powers-interactive-websites/index.html | 2 | 1 | 1 | 39 | 1 | 0 |
| blog/why-some-applications-use-java-others-cpp/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/why-some-websites-feel-amazing-others-frustrating/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| enq/alpine-clg.html | 2 | 1 | 1 | 7 | 1 | 0 |
| enq/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| 404.html | 2 | 0 | 1 | 12 | 0 | 0 |
| AI-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| About.html | 8 | 3 | 7 | 11 | 2 | 2 |
| Advanced AI Engineering.html | 5 | 1 | 4 | 7 | 1 | 0 |
| Advanced-AI-Engineering.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Backend-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| Cordova.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Electron.html | 4 | 1 | 3 | 9 | 1 | 0 |
| Frontend-Advance.html | 4 | 1 | 3 | 9 | 1 | 0 |
| Frontend-Basic.html | 3 | 2 | 2 | 10 | 2 | 0 |
| Full-Stack-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| IOT.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Java.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Master-Python-Data-Science-ML.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Mern-stack-development.html | 3 | 1 | 2 | 10 | 1 | 0 |
| Mobile-App-Courses.html | 2 | 2 | 1 | 6 | 2 | 0 |
| Next-Gen AI.html | 5 | 1 | 4 | 7 | 1 | 0 |
| Next-Gen-AI.html | 4 | 1 | 3 | 10 | 1 | 0 |
| Privacy-Policy.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Programming-with-C++.html | 2 | 2 | 1 | 10 | 2 | 0 |
| React-Native-development.html | 3 | 1 | 2 | 9 | 1 | 0 |
| Refund-Policy.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Term-of-Use.html | 2 | 1 | 1 | 6 | 1 | 0 |
| Terms-and-Conditions.html | 2 | 1 | 1 | 6 | 1 | 0 |
| all-courses.html | 2 | 2 | 1 | 6 | 1 | 2 |
| blog.html | 2 | 2 | 1 | 11 | 1 | 12 |
| career-internship.html | 2 | 2 | 1 | 7 | 2 | 0 |
| ceremony.html | 1 | 0 | 0 | 6 | 0 | 0 |
| contact.html | 2 | 2 | 1 | 8 | 1 | 1 |
| forntend-Courses.html | 2 | 3 | 1 | 6 | 3 | 0 |
| generative-AI-builder.html | 4 | 1 | 3 | 10 | 1 | 0 |
| index.html | 4 | 5 | 3 | 27 | 4 | 6 |
| index_09-10-25.html | 2 | 3 | 1 | 6 | 3 | 0 |
| index_old.html | 2 | 2 | 1 | 6 | 2 | 0 |
| node-js.html | 4 | 1 | 3 | 9 | 1 | 0 |
| orig_384.html | 2 | 3 | 1 | 56 | 3 | 0 |
| php-with-laravel.html | 4 | 1 | 3 | 9 | 1 | 0 |
| php-without-framework.html | 4 | 1 | 3 | 9 | 1 | 0 |
| python-django.html | 5 | 1 | 4 | 9 | 1 | 0 |
| python-ml.html | 4 | 1 | 3 | 9 | 1 | 0 |
| resolved_test.html | 2 | 3 | 1 | 54 | 3 | 0 |
| sms.html | 3 | 3 | 2 | 7 | 3 | 0 |
| ssl.html | 2 | 3 | 1 | 7 | 3 | 0 |
| sss.html | 2 | 6 | 1 | 7 | 6 | 0 |
| testimonial.html | 2 | 2 | 1 | 88 | 2 | 0 |
| SkilledU_Testimonials_Standalone/Privacy-Policy.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/Term-of-Use.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/all-courses.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/contact.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/sms.html | 2 | 0 | 1 | 6 | 0 | 0 |
| SkilledU_Testimonials_Standalone/testimonial.html | 2 | 2 | 1 | 85 | 2 | 0 |
| blog/index.html | 2 | 2 | 1 | 11 | 1 | 12 |
| blog/can-ai-think-like-a-human-ai-agents/index.html | 2 | 1 | 1 | 10 | 1 | 0 |
| blog/can-machines-learn-from-their-mistakes/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| blog/frontend-vs-backend-vs-full-stack/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/how-ai-helps-developers/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/how-apis-help-applications-communicate/index.html | 2 | 1 | 1 | 32 | 1 | 0 |
| blog/how-github-changed-developer-collaboration/index.html | 2 | 1 | 1 | 12 | 1 | 0 |
| blog/what-does-a-full-stack-developer-do/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| blog/what-makes-a-website-fast-secure-user-friendly/index.html | 2 | 1 | 1 | 11 | 1 | 0 |
| blog/why-developers-use-frameworks/index.html | 2 | 1 | 1 | 15 | 1 | 0 |
| blog/why-javascript-powers-interactive-websites/index.html | 2 | 1 | 1 | 39 | 1 | 0 |
| blog/why-some-applications-use-java-others-cpp/index.html | 2 | 1 | 1 | 6 | 1 | 0 |
| blog/why-some-websites-feel-amazing-others-frustrating/index.html | 2 | 1 | 1 | 16 | 1 | 0 |
| enq/alpine-clg.html | 2 | 1 | 1 | 7 | 1 | 0 |
| enq/index.html | 2 | 1 | 1 | 6 | 1 | 0 |

See `css-js-extraction-file-mapping.md` for the exact file-by-file mapping.
