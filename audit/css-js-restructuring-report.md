# CSS/JS Restructuring Report

All project CSS files were centralized into `assets/css/` and all project JS files into `assets/js/`. HTML/PHP files stayed in place; every stylesheet/script reference was recomputed from the referencing file's directory. Exact-duplicate files (identical normalized content, and for CSS identical resolved `url()`/`@import` targets) were consolidated to a single canonical file. A zip backup of all 383 affected files was taken before any change.

## Naming scheme

- Root files keep their names (`About.css` → `assets/css/About.css`).
- Nested files flatten the relative path with `-` (`blog/<slug>/index.css` → `assets/css/blog-<slug>-index.css`; `enq/alpine-clg.css` → `assets/css/enq-alpine-clg.css`; `reviews/style.css` → `assets/css/reviews-style.css`).
- Name collisions with different content already in `assets/css|js` take a `-page` suffix (only case: generated `blog.css` → `assets/css/blog-page.css`, because the pre-existing `assets/css/blog.css` is a different file).
- CSS `url()`/`@import` relative paths were rewritten for the new location (e.g. `assets/img/...` → `../img/...`; `@import assets/css/course-sections.css` → `course-sections.css`). One pre-existing broken image (`assets/img/webinar-bg.jpg`, absent from the project) stays broken as before.

## Moved / consolidated

| | CSS | JS |
|---|---|---|
| Source files moved from page directories | 177 | 101 |
| Files created in central dirs | 87 | 39 |
| Redundant duplicate sources removed | 95 | 67 |
| Reference rewrites in HTML/PHP | 269 total (CSS+JS) | |

Duplicate groups consolidated (canonical target ← member sources):

- `assets/css/AI-Courses-inline.css` ← 21 files: `AI-Courses-inline.css`, `Backend-Courses-inline.css`, `Full-Stack-Courses-inline.css`, `Mobile-App-Courses-inline.css`, `Privacy-Policy-inline.css`, `Refund-Policy-inline.css`, `SkilledU_Testimonials_Standalone/Privacy-Policy-inline.css`, `SkilledU_Testimonials_Standalone/Term-of-Use-inline.css`, `SkilledU_Testimonials_Standalone/all-courses-inline.css`, `SkilledU_Testimonials_Standalone/contact-inline.css`, `SkilledU_Testimonials_Standalone/sms-inline.css`, `Term-of-Use-inline.css`, `Terms-and-Conditions-inline.css`, `all-courses-inline.css`, `blog/frontend-vs-backend-vs-full-stack/index-inline.css`, `blog/how-ai-helps-developers/index-inline.css`, `blog/why-some-applications-use-java-others-cpp/index-inline.css`, `ceremony-inline.css`, `forntend-Courses-inline.css`, `index_09-10-25-inline.css`, `index_old-inline.css`
- `assets/css/Advanced AI Engineering-2.css` ← 2 files: `Advanced AI Engineering-2.css`, `Advanced-AI-Engineering-2.css`
- `assets/css/Advanced AI Engineering-3.css` ← 18 files: `Advanced AI Engineering-3.css`, `Advanced-AI-Engineering-3.css`, `Cordova-2.css`, `Electron-3.css`, `Frontend-Advance-3.css`, `Frontend-Basic-2.css`, `IOT-3.css`, `Java-3.css`, `Master-Python-Data-Science-ML-2.css`, `Mern-stack-development-2.css`, `Next-Gen AI-3.css`, `Next-Gen-AI-3.css`, `generative-AI-builder-3.css`, `node-js-3.css`, `php-with-laravel-3.css`, `php-without-framework-3.css`, `python-django-4.css`, `python-ml-3.css`
- `assets/css/Advanced AI Engineering-4.css` ← 2 files: `Advanced AI Engineering-4.css`, `Next-Gen AI-4.css`
- `assets/css/Advanced AI Engineering-inline.css` ← 5 files: `Advanced AI Engineering-inline.css`, `Next-Gen AI-inline.css`, `sms-inline.css`, `ssl-inline.css`, `sss-inline.css`
- `assets/css/Advanced AI Engineering.css` ← 14 files: `Advanced AI Engineering.css`, `Advanced-AI-Engineering.css`, `Electron.css`, `Frontend-Advance.css`, `IOT.css`, `Java.css`, `Next-Gen AI.css`, `Next-Gen-AI.css`, `generative-AI-builder.css`, `node-js.css`, `php-with-laravel.css`, `php-without-framework.css`, `python-django.css`, `python-ml.css`
- `assets/css/Advanced-AI-Engineering-inline.css` ← 9 files: `Advanced-AI-Engineering-inline.css`, `Cordova-inline.css`, `Frontend-Basic-inline.css`, `IOT-inline.css`, `Java-inline.css`, `Master-Python-Data-Science-ML-inline.css`, `Mern-stack-development-inline.css`, `Next-Gen-AI-inline.css`, `generative-AI-builder-inline.css`
- `assets/css/Backend-Courses.css` ← 3 files: `Backend-Courses.css`, `Full-Stack-Courses.css`, `forntend-Courses.css`
- `assets/css/Cordova.css` ← 3 files: `Cordova.css`, `Master-Python-Data-Science-ML.css`, `Mern-stack-development.css`
- `assets/css/Electron-inline.css` ← 8 files: `Electron-inline.css`, `Frontend-Advance-inline.css`, `React-Native-development-inline.css`, `node-js-inline.css`, `php-with-laravel-inline.css`, `php-without-framework-inline.css`, `python-django-inline.css`, `python-ml-inline.css`
- `assets/css/Next-Gen AI-2.css` ← 2 files: `Next-Gen AI-2.css`, `Next-Gen-AI-2.css`
- `assets/css/Refund-Policy.css` ← 2 files: `Refund-Policy.css`, `Term-of-Use.css`
- `assets/css/SkilledU_Testimonials_Standalone-Privacy-Policy.css` ← 5 files: `SkilledU_Testimonials_Standalone/Privacy-Policy.css`, `SkilledU_Testimonials_Standalone/Term-of-Use.css`, `SkilledU_Testimonials_Standalone/all-courses.css`, `SkilledU_Testimonials_Standalone/contact.css`, `SkilledU_Testimonials_Standalone/sms.css`
- `assets/css/blog-can-ai-think-like-a-human-ai-agents-index.css` ← 4 files: `blog/can-ai-think-like-a-human-ai-agents/index.css`, `blog/can-machines-learn-from-their-mistakes/index.css`, `blog/why-developers-use-frameworks/index.css`, `blog/why-some-websites-feel-amazing-others-frustrating/index.css`
- `assets/css/blog-can-machines-learn-from-their-mistakes-index-inline.css` ← 2 files: `blog/can-machines-learn-from-their-mistakes/index-inline.css`, `blog/why-some-websites-feel-amazing-others-frustrating/index-inline.css`
- `assets/css/blog-frontend-vs-backend-vs-full-stack-index.css` ← 8 files: `blog/frontend-vs-backend-vs-full-stack/index.css`, `blog/how-ai-helps-developers/index.css`, `blog/how-apis-help-applications-communicate/index.css`, `blog/how-github-changed-developer-collaboration/index.css`, `blog/what-does-a-full-stack-developer-do/index.css`, `blog/what-makes-a-website-fast-secure-user-friendly/index.css`, `blog/why-javascript-powers-interactive-websites/index.css`, `blog/why-some-applications-use-java-others-cpp/index.css`
- `assets/css/blog-inline.css` ← 2 files: `blog-inline.css`, `blog/index-inline.css`
- `assets/css/blog-page.css` ← 2 files: `blog.css`, `blog/index.css`
- `assets/css/enq-alpine-clg.css` ← 2 files: `enq/alpine-clg.css`, `enq/index.css`
- `assets/js/AI-Courses-2.js` ← 5 files: `AI-Courses-2.js`, `Backend-Courses-2.js`, `Full-Stack-Courses-2.js`, `Mobile-App-Courses-2.js`, `forntend-Courses-2.js`
- `assets/js/AI-Courses-3.js` ← 46 files: `AI-Courses-3.js`, `Advanced AI Engineering.js`, `Advanced-AI-Engineering.js`, `Backend-Courses-3.js`, `Cordova.js`, `Electron.js`, `Frontend-Advance.js`, `Frontend-Basic.js`, `Full-Stack-Courses-3.js`, `IOT.js`, `Java.js`, `Master-Python-Data-Science-ML.js`, `Mern-stack-development.js`, `Next-Gen AI.js`, `Next-Gen-AI.js`, `Privacy-Policy.js`, `Programming-with-C++.js`, `Refund-Policy.js`, `Term-of-Use.js`, `all-courses.js`, `blog/can-ai-think-like-a-human-ai-agents/index.js`, `blog/can-machines-learn-from-their-mistakes/index.js`, `blog/frontend-vs-backend-vs-full-stack/index.js`, `blog/how-ai-helps-developers/index.js`, `blog/how-apis-help-applications-communicate/index.js`, `blog/how-github-changed-developer-collaboration/index.js`, `blog/what-does-a-full-stack-developer-do/index.js`, `blog/what-makes-a-website-fast-secure-user-friendly/index.js`, `blog/why-developers-use-frameworks/index.js`, `blog/why-javascript-powers-interactive-websites/index.js`, `blog/why-some-applications-use-java-others-cpp/index.js`, `blog/why-some-websites-feel-amazing-others-frustrating/index.js`, `forntend-Courses-3.js`, `generative-AI-builder.js`, `index-4.js`, `index_09-10-25-3.js`, `node-js.js`, `orig_384-3.js`, `php-with-laravel.js`, `php-without-framework.js`, `python-django.js`, `python-ml.js`, `resolved_test-3.js`, `sms-2.js`, `ssl-2.js`, `sss-5.js`
- `assets/js/AI-Courses.js` ← 10 files: `AI-Courses.js`, `Backend-Courses.js`, `Full-Stack-Courses.js`, `Mobile-App-Courses.js`, `forntend-Courses.js`, `index.js`, `index_09-10-25.js`, `orig_384.js`, `resolved_test.js`, `sss.js`
- `assets/js/Frontend-Basic-2.js` ← 2 files: `Frontend-Basic-2.js`, `Programming-with-C++-2.js`
- `assets/js/SkilledU_Testimonials_Standalone-testimonial-2.js` ← 2 files: `SkilledU_Testimonials_Standalone/testimonial-2.js`, `testimonial-2.js`
- `assets/js/blog.js` ← 2 files: `blog.js`, `blog/index.js`
- `assets/js/index-2.js` ← 5 files: `index-2.js`, `index_09-10-25-2.js`, `orig_384-2.js`, `resolved_test-2.js`, `sss-2.js`
- `assets/js/sms-3.js` ← 2 files: `sms-3.js`, `ssl-3.js`
- `assets/js/sms.js` ← 2 files: `sms.js`, `ssl.js`

9 sources were referenced only from HTML comments (commented-out `<script src>` tags in `AI-Courses.html`, `Backend-Courses.html`, `Full-Stack-Courses.html`, `forntend-Courses.html`, `index.html`, `index_09-10-25.html`, `orig_384.html`, `resolved_test.html`, `sss.html`). Their content is consolidated into canonical targets; the inert comments were left untouched.

## PHP pages

Static `<style>`/`<script>` blocks in HTML regions of PHP files were extracted into the central dirs (13 blocks):

- `SkilledU_Testimonials_Standalone/certificate-detail.php` [css] → `assets/css/SkilledU_Testimonials_Standalone-certificate-detail.css`
- `certificate-detail.php` [css] → `assets/css/certificate-detail.css`
- `certificate-detail.php` [js] → `assets/js/index_old-2.js`
- `certificate-form.php` [js] → `assets/js/certificate-form.js`
- `certificate-form.php` [js] → `assets/js/certificate-form-2.js`
- `certificate-form.php` [css] → `assets/css/certificate-form.css`
- `certificate-form.php` [js] → `assets/js/certificate-form-3.js`
- `certificate-form.php` [js] → `assets/js/certificate-form-4.js`
- `certificate-form.php` [js] → `assets/js/React-Native-development.js`
- `login.php` [css] → `assets/css/login.css`
- `login.php` [js] → `assets/js/login.js`
- `login.php` [js] → `assets/js/React-Native-development.js`
- `reviews/index.php` [css] → `assets/css/reviews-index.css`

Retained inline in PHP (dynamic — must not be moved to static files):

- `certificate-detail.php`: validation script containing PHP; JSON-LD schema block.
- `certificate-form.php`: 4 SweetAlert toast scripts echoed from PHP; inline `style=` attributes (PHP context).
- `login.php`, `reviews/index.php`: inline `style=` attributes in PHP-rendered markup.
- `reviews/index.php`: main script (`<?= json_encode($config['google_review_link']) ?>`); the GSAP loader keeps its `onerror` CDN-fallback attribute by design.
- `submit_certification.php` (6 echoed SweetAlert scripts) and `logout.php` (redirect script): emitted from inside PHP code, retained inline.
- Inline `style=` attributes in PHP files were left in place (PHP-rendered dynamic context).

## Exceptions (retained in place)

- `SkilledU_Testimonials_Standalone/assets/` — self-contained standalone app tree (theme/vendor copies used by its 6 pages via local `assets/...` paths). Preserved per application-boundary rule.
- `Skilledu_career_internship/` — asset-only mirror tree (14 CSS + 18 JS), not referenced by any HTML/PHP page (the career page uses `assets/css/career-main.css` / `career-my_css.css` in the main dirs). Retained unchanged and reported for manual review rather than deleted.
- Third-party/vendor files already centralized under `assets/css/` and `assets/js/` (incl. `assets/js/vendor/jquery-3.6.0.min.js`) were not moved.
- `application/ld+json` blocks remain inline in HTML/PHP (structured data, not executable script).

## Files removed and why

- 278 page-directory CSS/JS files deleted after their canonical replacements were created and verified: each was either moved 1:1 or an exact duplicate of its canonical file.
- No other files were deleted. Tracked deletions in git: `mail-submission-handler.js`, `reviews/style.css`, `reviews/gsap.min.js` (all moved into the central dirs).
