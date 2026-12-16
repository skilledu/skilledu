# SkillEdU Website — Fresh Requirement & Gap Audit Report

**Project:** SkillEdU (`skilledu`)  
**Baseline Specification:** `skilledu_requirement.md` (20-Page Master Requirement & Gap Baseline, dated Nov 13, 2026)  
**Fresh Audit Date:** December 1, 2026  
**Audit Scope:** Full Read-Only Source Inspection (HTML, PHP, CSS, JS, File/Folder Structure, Links, Media)  
**Browser / Runtime Status:** Live PHP/MySQL execution and live Chrome DevTools rendering are marked **Not Verified** (Chrome remote debugging `DevToolsActivePort` inactive; PHP/MySQL server not started during read-only audit).

---

## A. Executive Summary

Since the November 13, 2026 baseline report, significant development work has been completed—most notably the creation of `About.html`, `blog.html` (+ `blog/index.html` and 12 article pages), `career-internship.html`, `ceremony.html`, `testimonial.html`, and updates to `index.html`, `contact.html`, `sms.html`, `ssl.html`, and `sss.html`. However, several critical gaps, broken links, missing pages, and order/implementation mismatches remain.

| Audit Metric | Count / Summary |
|---|---|
| **Total Pages Audited (from Spec)** | **20** (plus 17+ Course Detail pages, `sms.html`, `testimonial.html`, `ceremony.html`, `404.html`) |
| **Pages Now Existing on Disk** | **14** (`index.html`, `About.html`, `contact.html`, `all-courses.html`, 4/7 Category pages, 17+ Course Detail pages, `sai.skilledu.in` external subdomain, `ssl.html`, `sss.html`, `blog.html` + 12 articles, `ceremony.html`, `career-internship.html`, `certificate-detail.php`, `Privacy-Policy.html`, `Term-of-Use.html`) |
| **Pages Still Completely Missing (404)** | **6+** (`faq.html`, `free-learning.html`, `docker.html`/`git.html`/`html.html`/`css.html` internal pages, `gallery.html`*, `events.html`*, `Refund-Policy.html`, 3/7 Category pages) |
| **Critical Broken Functionality** | **5** (`contact.html` `#contact-form` posts to missing `mail.php`; `index.html` L5600 `https://sai.skilledu` missing `.in`; `index.html` L4644/4705/4775/5610 external `skillgro.websolutionus.com` template links; 17+ broken `ceremony-gallery.html` & `course-details.html` links; missing `site-header.css` & `plyr.css`) |
| **Not Verified Items** | Live MySQL/PHP execution of `certificate-detail.php`, `search_certificate.php`, `submit_certification.php`, and live responsive rendering in Chrome |

*\*Note: `ceremony.html` exists as an Events/Gallery page, but `gallery.html` and `events.html` do not exist while `index.html` and `About.html` still link to `gallery.html`.*

---

## B. Page-wise Gap Analysis

### Page 1 — Home Page (`index.html`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001: Hero section with video background** | **Partially Completed** | Static image used; **0 `<video>` tags** exist in `index.html`. | `index.html:L1885` (`section.banner-area.hero-banner-custom`) | **P2** |
| **FR-002: Technology Logos section** | **Completed** | Brand marquee (`brand-area brand-area-two`) present at Pos #2. | `index.html:L2004` | — |
| **FR-003: Catalog Categories tab-based grid** | **Completed** | Category carousel (`categories-area`) present. | `index.html:L2164` | — |
| **FR-004: Featured/Popular Courses (top 6–8)** | **Partially Completed** | `#all-tab-pane` renders **108** `.courses__item` cards instead of top 6–8; now moved up to Pos #3 (spec expected Pos #4). | `index.html:L2248` (`section#our_courses`) | **P2** |
| **FR-005: AI Programs section** | **Partially Completed** | Still a single promo section (`about-area-four`, "Hands-On Learning") rather than separate clickable AI course cards; placed at Pos #4 (expected #5). | `index.html:L3762` | **P2** |
| **FR-006: "Why Skilled.U" section** | **Completed (Order Diff)** | Content present (`choose__area-four`), placed at Pos #6. | `index.html:L4012` | **P3** |
| **FR-007: Free Learning section (clickable cards)** | **Broken / Partially Completed** | 1) Template demo links `https://skillgro.websolutionus.com/...` still present.<br>2) Broken SAI link `https://sai.skilledu` (missing `.in`).<br>3) Split across Pos #11 (`blog__post-area-seven`) and Pos #20 (`find-courses`). | `index.html:L4644, L4705, L4775, L5600, L5610` | **P0** |
| **FR-008: Success Metrics section (static)** | **Completed (Order Diff)** | Static odometer metrics (`fact__area`) present at Pos #10 (expected #8). | `index.html:L4585` | **P3** |
| **FR-009: Student Testimonials (Google Reviews)** | **Partially Completed** | Hardcoded reviews (`section#testimonial`); not synced with Google Reviews API; at Pos #8 (expected #9). | `index.html:L4188` | **P2** |
| **FR-010: "Post a Review" CTA** | **Completed (Order Diff)** | Links to `https://skilledu.in/reviews/` at Pos #9 (expected #10). | `index.html:L4522, L4556` | **P3** |
| **FR-011: SSL highlight section** | **Partially Completed** | Wrong HTML ID `id="sss"` used on the Saturday Learning section (`Discover Something New Every Saturday`); `id="ssl"` does not exist. | `index.html:L4848` | **P1** |
| **FR-012: SSS highlight section → `sss.skilledu.in`** | **Partially Completed** | `webinar__marquee-copy` ("Skilled.U Sunday Special") exists at Pos #13; `sss.skilledu.in` link is at `L5761` (footer), not in the marquee section itself. | `index.html:L4899, L5761` | **P2** |
| **FR-013: "Latest Blogs" section** | **Completed** | **Fixed since old audit:** `section#home-blog.home-blog-area` now exists at Pos #17 with dynamic/JS blog cards. | `index.html:L5187` | — |
| **FR-014: Final CTA (Inquiry → Contact)** | **Missing** | No dedicated final inquiry banner to `contact.html` before footer. | `index.html` (before `L5704` / footer) | **P2** |
| **FR-015 / FR-016 / FR-017** | **Completed / N/A** | No popup, no live student counter, no news ticker. | `index.html` | — |
| **Broken Internal Links on Homepage** | **Broken** | Links to non-existent `/certificate.html`, `about-us.html`, `gallery.html`, `instructors.html`, and misspelled `forntend-Courses.html` + lowercase `about.html` (case-sensitive 404 risk on Linux). | `index.html:L63, L2187, L5031, L5109, L5713` | **P0** |

### Page 2 — About Us Page (`About.html`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001 to FR-008: Story, Mission/Vision, Team, Campus, Milestones, Partners, Events/Gallery nav** | **Completed (with 2 Link Bugs)** | **Fixed since old audit:** `About.html` now exists with Story/History (63 matches), Mission/Vision (18), Team/Founders (57), Campus (21), Milestones (12), and `ceremony.html` links (21).<br>**Remaining Gaps:** 1) Filename is `About.html` (capital `A`), while `index.html` links to `about.html` & `about-us.html`. 2) `About.html:L1853` links to missing `gallery.html`. | `About.html`, `About.html:L1853`, `index.html:L5031` | **P1** |

### Page 3 — Contact Us Page (`contact.html`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001 & Business Rule: Contact Form + DB/Email Backend** | **Broken** | **Updated since old audit:** `<form id="contact-form" action="mail.php" method="POST">` now exists and `ajax-form.js` posts to it, **BUT `mail.php` does NOT exist on disk** (404 on submit) and no `inquiries` DB table/backend script exists. | `contact.html:L702`, `assets/js/ajax-form.js` | **P0** |
| **FR-002 to FR-004, FR-006 to FR-009: Address, Phone, Email, Social, Map, WhatsApp, `mailto:`** | **Completed** | All present and wired (`+91 89890 99962`, `info@skilledu.in`, Ujjain address, Google Map, WhatsApp). | `contact.html:L322, L428, L436, L638, L888` | — |
| **FR-005: Office hours** | **Completed** | **Fixed since old audit:** Displays `Mon – Sat: 9:00 AM – 6:00 PM` and `Sunday: Closed`. | `contact.html:L678, L680` | — |
| **FR-010: Cloudflare spam protection** | **Missing** | Zero Turnstile / CAPTCHA integration on `#contact-form`. | `contact.html:L702` | **P1** |
| **Duplicate Footer Link** | **Minor Bug** | Footer has two `Testimonials` links (`index.html#testimonial` and `testimonial.html`). | `contact.html:L847, L849` | **P3** |

### Page 4 — FAQ Page (`faq.html`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001 to FR-004: Dedicated `faq.html`, Search, Hinglish, Direct Share** | **Missing** | `faq.html` does not exist on disk (only an inline English FAQ accordion exists on `index.html:L5465`). | Root directory (`faq.html` missing) | **P2** |

### Page 5 — Catalog / All Courses Page (`all-courses.html`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001, FR-002, FR-005: Cards, Category Tabs, Detail Links** | **Completed** | 206 `.courses__item` entries across category tabs linking to course pages. | `all-courses.html` | — |
| **FR-003 & FR-004: Duration Filter & Search Bar** | **Missing** | No search input (`search_input=False`) and no duration filter (`duration_filter=False`) exist on `all-courses.html`. | `all-courses.html` | **P1** |
| **Broken Header Link & CSS Override** | **Broken / UI** | Links to missing `ceremony-gallery.html`; `assets/css/all-courses.css:L27676` overwrites `--tg-theme-primary: #0b66c3` with old purple `#5751E1`. | `all-courses.html:L94`, `assets/css/all-courses.css:L27675-L27676` | **P1** |

### Page 6 — Course Category Pages

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001: All 7 Category Pages** | **Partially Completed (4/7)** | Only `AI-Courses.html`, `Backend-Courses.html`, `Full-Stack-Courses.html`, and misspelled `forntend-Courses.html` exist. `Mobile App-Courses.html`, `Hybrid App-Courses.html`, and `Machine Learning-Courses.html` are missing. | Root directory; `index.html:L2187` | **P1** |
| **FR-003: Duration Filter** | **Missing** | Search bar exists on all 4 category pages, **but duration filter is missing on all 4**. | `AI-Courses.html`, `Backend-Courses.html`, `Full-Stack-Courses.html`, `forntend-Courses.html` | **P2** |
| **Broken Images** | **Broken** | Missing `assets/img/new-course-img/advance-ai.webp` and `assets/img/new-course-img/c &amp; c++.jpg`. | `AI-Courses.html:L431`, `forntend-Courses.html:L352` | **P1** |

### Page 7 — Individual Course Detail Pages (20 Files Inspected)

*(Includes 17 core pages + `React-Native-development.html` + duplicate space/hyphen files `Advanced AI Engineering.html`/`Advanced-AI-Engineering.html` and `Next-Gen AI.html`/`Next-Gen-AI.html`)*

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001, FR-002, FR-004, FR-007, FR-008, FR-010, FR-013** | **Completed** | Name, description, duration, expandable accordion, Level (`Beginner`), Certification (`Yes`), Ratings, and course-specific `wa.me` Enroll CTA exist across all inspected pages. | `Java.html`, `Mern-stack-development.html`, etc. | — |
| **FR-005, FR-006, FR-009, FR-011, FR-012, FR-014, FR-015, FR-016** | **Missing** | **Missing on all 20 files:** Batch timings, Total seats, Demo class `<form>`, Frequently Bought Together, Salary/career growth, Scholarship tier, Pricing, and Free Tutorial links. | All 20 course `.html` files | **P2** |
| **Wrong `<title>`, Missing CSS, Broken Links** | **Broken** | 1) `Frontend-Basic.html:L7` has C/C++ `<title>`.<br>2) `Electron.html:L1193` has `© 2025`.<br>3) `assets/css/site-header.css`, `ceremony-gallery.html`, and `course-details.html` are missing on disk but linked across 15+ course pages.<br>4) Duplicate files (`Advanced AI Engineering.html` & `Advanced-AI-Engineering.html`; `Next-Gen AI.html` & `Next-Gen-AI.html`). | `Frontend-Basic.html:L7`, `Electron.html:L1193`, `Cordova.html:L36, L584, L673`, etc. | **P1** |

### Page 8 & 9 — Free Learning Hub & Internal Free Tutorial Pages

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **Page 8 (`free-learning.html`)** | **Missing** | No centralized `free-learning.html` hub page exists on disk. | Root directory | **P2** |
| **Page 9 (`docker.html`, `git.html`, `html.html`, `css.html`)** | **Missing (Internal)** | Internal single-page tutorial HTML files do not exist on disk (external subdomains `docker.skilledu.in` / `skilledu.in/git/` are referenced instead). | Root directory | **P2** |

### Page 10 — Skilled.U AI (SAI)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001 & FR-002: SAI Entry & Header Nav** | **Partially Completed** | `https://sai.skilledu.in` is linked at `index.html:L5633`, **but `index.html:L5600` has broken `https://sai.skilledu` (missing `.in`)**, and SAI is absent from the main Header Nav. | `index.html:L5600, L5633` | **P0** |

### Page 11 & 12 — SSL (`ssl.html`) & SSS (`sss.html`) *(plus `sms.html`)*

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **SSL (`ssl.html`)** | **Partially Completed** | Displays SSL topics, 4 `wa.me` links, and social proof, **but guest lecturer profiles (`guest=False`) and "included with course enrollment" text (`False`) are missing**. Typo `Skilldu SSL` at `L7, L739, L745`. | `ssl.html:L7, L739, L745` | **P2** |
| **SSS (`sss.html`)** | **Partially Completed** | Has 22 Google Drive folder links (`drive.google.com`) instead of YouTube video embeds/links (`youtube=0`), and **no link to `https://sss.skilledu.in` on `sss.html` itself**. Typo `Skilldu Sunday Special` at `L1653, L1659`. | `sss.html:L1653, L1659` | **P2** |

### Pages 13 to 16 — Content & Community Pages

| Page | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **Page 13: Blog (`blog.html`, `blog/index.html`, 12 articles)** | **Completed (Minor Gaps)** | **Fixed since old audit:** Listing (`blog.html` + duplicate `blog/index.html`), 12 detail pages, search (`#blog-search-input`), category filter, reading time, and share buttons all exist. Minor typo `How AI Helps Developer,` at `blog.html:L618`. | `blog.html`, `blog/index.html`, `blog/*/index.html` | **P3** |
| **Page 14 & 15: Gallery & Events (`ceremony.html`)** | **Partially Completed** | `ceremony.html` exists with lightbox/modals (85 matches) and album/category filters (29), **but standalone `gallery.html` and `events.html` do not exist**; `ceremony.html:L2015` links to missing `ceremony-gallery.html` and `L3299` has unreplaced `href="%url%"`. | `ceremony.html:L2015, L3299`, `About.html:L1853`, `index.html:L5109` | **P1** |
| **Page 16: Career / Internship (`career-internship.html`)** | **Partially Completed** | **Fixed since old audit:** `career-internship.html` exists with partner highlights, eligibility, LinkedIn links (5), and Apply/WhatsApp CTAs. **Gaps:** 1) **Stipend info missing (`0` matches)**; 2) Uses old purple theme (`#5751E1` / `#1C1A4A`, 14x) instead of SkilledU blue; 3) `L3024` links to missing `testimonials.html`. | `career-internship.html:L103-L112, L3024` | **P1** |

### Page 17 — Verify Certificate (`certificate-detail.php`)

| Requirement | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **FR-001 to FR-006: Search, Display, PDF.js, Download, Share** | **Implemented in Code (Runtime Not Verified)** | Uses `prepare()` prepared statements and PDF.js viewer. Live DB query not executed in read-only audit. | `certificate-detail.php`, `search_certificate.php`, `submit_certification.php` | **Not Verified** |
| **FR-007 & FR-008: Anti-bot / Turnstile & QR / `$_GET` Auto-fill** | **Missing** | **Zero** Turnstile/CAPTCHA/rate-limiting (`False`) and **zero** QR code generation or `$_GET` auto-fill (`False`). | `certificate-detail.php` | **P1** |

### Pages 18 to 20 — Legal Pages

| Page | Current Status | Exact Missing / Broken Item | Evidence / File Location | Priority |
|---|---|---|---|---|
| **Page 18 (`Privacy-Policy.html`) & Page 20 (`Term-of-Use.html`)** | **Completed** | Both exist and load complete legal terms. | `Privacy-Policy.html`, `Term-of-Use.html` | — |
| **Page 19 (`Refund-Policy.html`)** | **Missing** | `Refund-Policy.html` does not exist on disk. | Root directory | **P1** |

---

## C. Critical Issues

1. **Broken Contact Form Submission (`contact.html:L702`):** `#contact-form` submits via `ajax-form.js` to `mail.php`, which **does not exist** in the project, causing a 404 error on form submission.
2. **Broken Links & Missing Pages Across Site:**
   - `index.html:L5600` (`https://sai.skilledu` missing `.in`), `L5031` (`about-us.html`), `L5109` (`gallery.html`), `L5713` (`instructors.html`), `L63` (`/certificate.html`), `L2187` (`forntend-Courses.html`).
   - 15+ course pages + `all-courses.html` + `ceremony.html` link to non-existent `ceremony-gallery.html`, `course-details.html`, and `assets/css/site-header.css`.
   - `career-internship.html:L3024` links to `testimonials.html` (404; file is `testimonial.html`).
3. **Template Demo Links Left on Homepage:** `index.html:L4644, L4705, L4775, L5610` still reference `https://skillgro.websolutionus.com/...`.
4. **Missing Assets Affecting UI/Media:** `assets/css/plyr.css` (linked on 7 pages), `assets/css/site-header.css` (linked on 15+ course pages), `AI-Courses.html:L431` (`advance-ai.webp`), `forntend-Courses.html:L352` (`c &amp; c++.jpg`).
5. **Theme Color & Navigation Inconsistency:** `career-internship.html` (`#5751E1` / `#1C1A4A`), `assets/css/all-courses.css:L27676` (`#5751E1`), `Frontend-Basic.html:L251` (`#5751e1`), and `assets/css/my_css.css:L296, L344` (`#5751e1`) use old purple instead of SkilledU Blue (`#0b66c3`). Top navbar menu items differ across `index.html`, `testimonial.html`, `contact.html`, and `About.html`/`blog.html`.
6. **Security / Anti-Bot Gaps:** Neither `contact.html` nor `certificate-detail.php` has Cloudflare Turnstile, CAPTCHA, or rate-limiting.

---

## D. Homepage Section Order Audit (`index.html` `<main>`)

Currently `<main>` in `index.html` contains **22 `<section>` blocks** (plus `brand-area-two` at `L2004`). Comparing against the 14-step required sequence:

| Current Pos | Line | Section ID / Class | Required Pos | Status |
|---|---|---|---|---|
| **#1** | `L1885` | `banner-area hero-banner-custom` (Hero) | **#1** | ✅ Order OK (needs `<video>` bg) |
| **#2** | `L2004` | `brand-area brand-area-two` (Tech Logos) | **#2** | ✅ Order OK |
| **#3** | `L2164` | `categories-area` (Catalog Categories) | **#3** | ✅ Order OK |
| **#4** | `L2248` | `section#our_courses` (Courses) | **#4** | ✅ Order OK (limit to 6–8 featured) |
| **#5** | `L3762` | `about-area-four` (AI / Hands-On) | **#5** | ✅ Order OK (needs AI course cards) |
| **#6** | `L3890` | `mern-hero-section` | — | ⚠️ **Extra Section** |
| **#7** | `L4012` | `choose__area-four` (Why Skilled.U) | **#6** | ❌ Shifted by extra section |
| **#8** | `L4075` | `features__area-two` (Achieve Your Goal) | — | ⚠️ **Extra Section** |
| **#9** | `L4188` | `section#testimonial` (Testimonials) | **#9** | ✅ Near target |
| **#10** | `L4522` | `cta__area` (Post a Review CTA) | **#10** | ✅ Order OK |
| **#11** | `L4585` | `fact__area` (Success Metrics) | **#8** | ❌ Should be before Testimonials |
| **#12** | `L4629` | `blog__post-area-seven` (Tech Tutorials) | **#7** | ❌ Should be after Why Skilled.U |
| **#13** | `L4848` | `section#sss` (Actually SSL Saturday) | **#11** | ❌ Wrong `id="sss"` (should be `id="ssl"`) |
| **#14** | `L4899` | `webinar__marquee-copy` (Sunday Special) | **#12** | ❌ Needs `sss.skilledu.in` link |
| **#15–#17** | `L4987, L5025, L5072` | SMS (`#sms`), Personality Classes, Vibrant Life | — | ⚠️ **Extra Sections** |
| **#18** | `L5187` | `section#home-blog` (Latest Blogs) | **#13** | ❌ Order shifted |
| **#19–#23** | `L5465–L5704` | Inline FAQ, Finding Courses (`sai.skilledu`), `find-courses` (SAI), Skill Classes, Scan QR | — | ⚠️ **Extra / Scattered** (Final Inquiry CTA to `contact.html` still missing) |

---

## E. Missing Pages and Features

- **Missing Pages (404 on disk):** `faq.html`, `free-learning.html`, `docker.html`, `git.html`, `html.html`, `css.html`, `Refund-Policy.html`, `gallery.html`, `events.html`, `Mobile App-Courses.html`, `Hybrid App-Courses.html`, `Machine Learning-Courses.html`, `mail.php`.
- **Incomplete Features:**
  - Course Detail pages (20 files): missing batch timings, seat counts, demo form, salary info, pricing, free tutorial links, frequently bought together.
  - `all-courses.html`: missing search input and duration filter.
  - Category pages (4 files): missing duration filter.
  - `career-internship.html`: missing stipend info.
  - `certificate-detail.php`: missing Turnstile/anti-bot protection, QR code, and `$_GET` auto-fill.
  - `contact.html`: missing Turnstile/CAPTCHA and working PHP/DB backend.

---

## F. Priority-wise Action Plan

- **P0 – Critical:**
  1. Implement `mail.php` (and DB/email handler) or update `#contact-form` in `contact.html:L702` so inquiries do not 404.
  2. Fix `https://sai.skilledu` → `https://sai.skilledu.in` at `index.html:L5600` and remove all `skillgro.websolutionus.com` template links (`index.html:L4644, L4705, L4775, L5610`).
  3. Fix broken internal links across `index.html` (`about-us.html`, `about.html`, `gallery.html`, `instructors.html`, `/certificate.html`), `About.html` (`gallery.html`), `career-internship.html` (`testimonials.html`), and 15+ course pages (`ceremony-gallery.html`, `course-details.html`).
- **P1 – High:**
  1. Create `Refund-Policy.html` and resolve `forntend-Courses.html` typo + missing 3 category pages (or align links).
  2. Fix missing `assets/css/site-header.css`, `assets/css/plyr.css`, and broken images (`advance-ai.webp`, `c &amp; c++.jpg`).
  3. Add Cloudflare Turnstile / anti-bot protection to `contact.html` and `certificate-detail.php`, plus QR/`$_GET` support on `certificate-detail.php`.
  4. Add search + duration filter to `all-courses.html`, stipend info to `career-internship.html`, and fix `id="sss"` → `id="ssl"` on `index.html:L4848`.
- **P2 – Medium:**
  1. Reorder `index.html` sections (`fact__area`, `blog__post-area-seven`, `home-blog`, add Final Inquiry CTA) and limit `#all-tab-pane` to 6–8 featured courses.
  2. Add missing course metadata (batch timings, seats, demo form, salary, tutorial links) on Course Detail pages, plus `faq.html` and `free-learning.html`.
  3. Standardize `#5751E1` purple overrides to SkilledU Blue (`#0b66c3`) in `career-internship.html`, `all-courses.css`, `Frontend-Basic.html`, and `my_css.css`.
- **P3 – Low:**
  1. Fix typos (`Skilldu` in `sms.html`/`ssl.html`/`sss.html`, `Developement` in `Cordova.html`, `programing` in `Java.html`, `How AI Helps Developer,` in `blog.html`, `Yuvraj chouhan Chouhan` in `testimonial.html`, `© 2025` in `Electron.html`, `Frontend-Basic.html` `<title>`).
  2. Clean up duplicate course files (`Advanced AI Engineering.html` vs `Advanced-AI-Engineering.html`, `Next-Gen AI.html` vs `Next-Gen-AI.html`) and remove `href="%url%"` at `ceremony.html:L3299`.

---

## G. Final Developer Verification Checklist

- [ ] Implement and test `mail.php` for `#contact-form` in `contact.html` + add Turnstile.
- [ ] Verify all internal links (zero 404s across `index.html`, `About.html`, `career-internship.html`, `ceremony.html`, and all course pages).
- [ ] Remove all `skillgro.websolutionus.com` URLs and fix `sai.skilledu.in` on `index.html`.
- [ ] Add `Refund-Policy.html`, `faq.html`, and missing category/tutorial pages (or confirm scope).
- [ ] Standardize `#0b66c3` Blue theme and consistent Navbar across all pages.
- [ ] Run live PHP/MySQL verification on `certificate-detail.php` and responsive browser checks (320px–1440px).
