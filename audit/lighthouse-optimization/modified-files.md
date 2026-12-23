# Modified Files

Backup taken before changes: `backup-pre-lighthouse.zip` (344 files) and
`backup-pre-lighthouse-images.zip` (137 candidate images) in the session temp directory.

## HTML/PHP pages (attributes/semantics only, no layout or structure changes)
77 files received: img alt/lazy/decoding attributes, social-link aria-labels, iframe titles,
heading renames (class-styled only), li->span (3 files), duplicate stylesheet removal (About.html),
data-svg-icon removal for the missing SVG (About.html), gtag defer (10 pages), role="main"
(About.html), meta descriptions (6 pages), favicon links (12 pages), Read More sr-only spans
(24 links). Full list via `git status` (modified tracked HTML/PHP).

## CSS patches (rendering-preserving, verified by computed-style probes)
- assets/css/About-2.css — program-card h2 rule (20px/1.35, matches former h3 rendering)
- assets/css/index-inline.css, orig_384-inline.css, resolved_test-inline.css —
  tutorial-card heading rules gained font-size:18px; line-height:1.45 (former h5 metrics)
- assets/css/blog-inline.css — no-results heading line-height:1.4
- assets/css/blog.css — sidebar widget-title line-height:1.4
- assets/css/main.css, all-courses.css, career-main.css, Terms-and-Conditions.css —
  work-list title line-height:1.4; appended `.blog__post-content h3.title { line-height: 1.4; }`
  where the base rule exists

## Images
- Converted PNG -> JPG (117 files, references updated, 0 stale verified):
- `assets/img/SMS/10.png` -> `assets/img/SMS/10.jpg`
- `assets/img/SMS/11.png` -> `assets/img/SMS/11.jpg`
- `assets/img/SMS/12.png` -> `assets/img/SMS/12.jpg`
- `assets/img/SMS/13.png` -> `assets/img/SMS/13.jpg`
- `assets/img/SMS/14.png` -> `assets/img/SMS/14.jpg`
- `assets/img/SMS/15.png` -> `assets/img/SMS/15.jpg`
- `assets/img/SMS/16.png` -> `assets/img/SMS/16.jpg`
- `assets/img/SMS/17.png` -> `assets/img/SMS/17.jpg`
- `assets/img/SMS/18.png` -> `assets/img/SMS/18.jpg`
- `assets/img/SMS/19.png` -> `assets/img/SMS/19.jpg`
- `assets/img/SMS/2.png` -> `assets/img/SMS/2.jpg`
- `assets/img/SMS/20.png` -> `assets/img/SMS/20.jpg`
- `assets/img/SMS/21.png` -> `assets/img/SMS/21.jpg`
- `assets/img/SMS/22.png` -> `assets/img/SMS/22.jpg`
- `assets/img/SMS/23.png` -> `assets/img/SMS/23.jpg`
- `assets/img/SMS/24.png` -> `assets/img/SMS/24.jpg`
- `assets/img/SMS/3.png` -> `assets/img/SMS/3.jpg`
- `assets/img/SMS/4.png` -> `assets/img/SMS/4.jpg`
- `assets/img/SMS/5.png` -> `assets/img/SMS/5.jpg`
- `assets/img/SMS/6.png` -> `assets/img/SMS/6.jpg`
- `assets/img/SMS/8.png` -> `assets/img/SMS/8.jpg`
- `assets/img/SMS/9.png` -> `assets/img/SMS/9.jpg`
- `assets/img/SSL/1.png` -> `assets/img/SSL/1.jpg`
- `assets/img/SSL/11.png` -> `assets/img/SSL/11.jpg`
- `assets/img/SSL/12.png` -> `assets/img/SSL/12.jpg`
- `assets/img/SSL/13.png` -> `assets/img/SSL/13.jpg`
- `assets/img/SSL/14.png` -> `assets/img/SSL/14.jpg`
- `assets/img/SSL/15.png` -> `assets/img/SSL/15.jpg`
- `assets/img/SSL/16.png` -> `assets/img/SSL/16.jpg`
- `assets/img/SSL/17.png` -> `assets/img/SSL/17.jpg`
- `assets/img/SSL/18.png` -> `assets/img/SSL/18.jpg`
- `assets/img/SSL/2.png` -> `assets/img/SSL/2.jpg`
- `assets/img/SSL/20.png` -> `assets/img/SSL/20.jpg`
- `assets/img/SSL/22.png` -> `assets/img/SSL/22.jpg`
- `assets/img/SSL/23.png` -> `assets/img/SSL/23.jpg`
- `assets/img/SSL/24.png` -> `assets/img/SSL/24.jpg`
- `assets/img/SSL/25.png` -> `assets/img/SSL/25.jpg`
- `assets/img/SSL/27.png` -> `assets/img/SSL/27.jpg`
- `assets/img/SSL/28.png` -> `assets/img/SSL/28.jpg`
- `assets/img/SSL/29.png` -> `assets/img/SSL/29.jpg`
- `assets/img/SSL/3.png` -> `assets/img/SSL/3.jpg`
- `assets/img/SSL/4.png` -> `assets/img/SSL/4.jpg`
- `assets/img/SSL/6.png` -> `assets/img/SSL/6.jpg`
- `assets/img/SSL/8.png` -> `assets/img/SSL/8.jpg`
- `assets/img/SSL/9.png` -> `assets/img/SSL/9.jpg`
- `assets/img/ai courses/Learn, Grow and Build Your Future.png` -> `assets/img/ai courses/Learn, Grow and Build Your Future.jpg`
- `assets/img/ai courses/Modern FAQ Help Desk Illustration.png` -> `assets/img/ai courses/Modern FAQ Help Desk Illustration.jpg`
- `assets/img/ai courses/Pastel MERN Coding Study Scene.png` -> `assets/img/ai courses/Pastel MERN Coding Study Scene.jpg`
- `assets/img/ai courses/Smiling Young Man at Laptop.png` -> `assets/img/ai courses/Smiling Young Man at Laptop.jpg`
- `assets/img/ai courses/Thoughtful Student in a Tech Learning World.png` -> `assets/img/ai courses/Thoughtful Student in a Tech Learning World.jpg`
- `assets/img/ai courses/docker.png` -> `assets/img/ai courses/docker.jpg`
- `assets/img/banner/RRR.png` -> `assets/img/banner/RRR.jpg`
- `assets/img/banner/job search guid.png` -> `assets/img/banner/job search guid.jpg`
- `assets/img/banner/parallex.png` -> `assets/img/banner/parallex.jpg`
- `assets/img/banner/prepair (1).png` -> `assets/img/banner/prepair (1).jpg`
- `assets/img/banner/smart_device.png` -> `assets/img/banner/smart_device.jpg`
- `assets/img/banner/worksuit.png` -> `assets/img/banner/worksuit.jpg`
- `assets/img/bg/review_cta_bg.png` -> `assets/img/bg/review_cta_bg.jpg`
- `assets/img/blog/can-ai-think-like-a-human-ai-agents.png` -> `assets/img/blog/can-ai-think-like-a-human-ai-agents.jpg`
- `assets/img/blog/can-machines-learn-from-their-mistakes.png` -> `assets/img/blog/can-machines-learn-from-their-mistakes.jpg`
- `assets/img/blog/frontend-vs-backend-vs-full-stack.png` -> `assets/img/blog/frontend-vs-backend-vs-full-stack.jpg`
- `assets/img/blog/how-ai-helps-developers.png` -> `assets/img/blog/how-ai-helps-developers.jpg`
- `assets/img/blog/how-apis-help-applications-communicate.png` -> `assets/img/blog/how-apis-help-applications-communicate.jpg`
- `assets/img/blog/how-github-changed-developer-collaboration.png` -> `assets/img/blog/how-github-changed-developer-collaboration.jpg`
- `assets/img/blog/what-does-a-full-stack-developer-do.png` -> `assets/img/blog/what-does-a-full-stack-developer-do.jpg`
- `assets/img/blog/what-makes-a-website-fast-secure-user-friendly.png` -> `assets/img/blog/what-makes-a-website-fast-secure-user-friendly.jpg`
- `assets/img/blog/why-developers-use-frameworks.png` -> `assets/img/blog/why-developers-use-frameworks.jpg`
- `assets/img/blog/why-javascript-powers-interactive-websites.png` -> `assets/img/blog/why-javascript-powers-interactive-websites.jpg`
- `assets/img/blog/why-some-applications-use-java-others-cpp.png` -> `assets/img/blog/why-some-applications-use-java-others-cpp.jpg`
- `assets/img/blog/why-some-websites-feel-amazing-others-frustrating.png` -> `assets/img/blog/why-some-websites-feel-amazing-others-frustrating.jpg`
- `assets/img/course-details/Ai advance eng. img.png` -> `assets/img/course-details/Ai advance eng. img.jpg`
- `assets/img/course-details/Ai and genrative new img.png` -> `assets/img/course-details/Ai and genrative new img.jpg`
- `assets/img/course-details/IOT  new img.png` -> `assets/img/course-details/IOT  new img.jpg`
- `assets/img/course-details/Mern stack development img.png` -> `assets/img/course-details/Mern stack development img.jpg`
- `assets/img/course-details/PHP LARAVEL IMAGE.png` -> `assets/img/course-details/PHP LARAVEL IMAGE.jpg`
- `assets/img/course-details/React-nativeimg.png` -> `assets/img/course-details/React-nativeimg.jpg`
- `assets/img/course-details/ai and advance ai new img.png` -> `assets/img/course-details/ai and advance ai new img.jpg`
- `assets/img/course-details/ai and genrative.png` -> `assets/img/course-details/ai and genrative.jpg`
- `assets/img/course-details/ai and next genration new img.png` -> `assets/img/course-details/ai and next genration new img.jpg`
- `assets/img/course-details/ai and next-gen ai.png` -> `assets/img/course-details/ai and next-gen ai.jpg`
- `assets/img/course-details/basic python and django.png` -> `assets/img/course-details/basic python and django.jpg`
- `assets/img/course-details/basic pythone and django new img.png` -> `assets/img/course-details/basic pythone and django new img.jpg`
- `assets/img/course-details/cordova new img.png` -> `assets/img/course-details/cordova new img.jpg`
- `assets/img/course-details/electron new img.png` -> `assets/img/course-details/electron new img.jpg`
- `assets/img/course-details/frontend advance new img.png` -> `assets/img/course-details/frontend advance new img.jpg`
- `assets/img/course-details/frontend baisc.png` -> `assets/img/course-details/frontend baisc.jpg`
- `assets/img/course-details/frontend basic new image.png` -> `assets/img/course-details/frontend basic new image.jpg`
- `assets/img/course-details/full c++ image.png` -> `assets/img/course-details/full c++ image.jpg`
- `assets/img/course-details/java and spring img.png` -> `assets/img/course-details/java and spring img.jpg`
- `assets/img/course-details/java and spring new img.png` -> `assets/img/course-details/java and spring new img.jpg`
- `assets/img/course-details/node js new img.png` -> `assets/img/course-details/node js new img.jpg`
- `assets/img/course-details/php with laravel new img.png` -> `assets/img/course-details/php with laravel new img.jpg`
- `assets/img/course-details/php without framework image.png` -> `assets/img/course-details/php without framework image.jpg`
- `assets/img/course-details/php without framework new img.png` -> `assets/img/course-details/php without framework new img.jpg`
- `assets/img/course-details/python ds img new.png` -> `assets/img/course-details/python ds img new.jpg`
- `assets/img/course-details/python ml ds new img.png` -> `assets/img/course-details/python ml ds new img.jpg`
- `assets/img/face/face poster/Google suit.png` -> `assets/img/face/face poster/Google suit.jpg`
- `assets/img/face/face poster/Internship.png` -> `assets/img/face/face poster/Internship.jpg`
- `assets/img/face/face poster/LLM.png` -> `assets/img/face/face poster/LLM.jpg`
- `assets/img/face/face poster/Resume Hacks.png` -> `assets/img/face/face poster/Resume Hacks.jpg`
- `assets/img/face/face poster/my business 1.png` -> `assets/img/face/face poster/my business 1.jpg`
- `assets/img/face/face poster/my business.png` -> `assets/img/face/face poster/my business.jpg`
- `assets/img/face/face poster/rrr faceook.png` -> `assets/img/face/face poster/rrr faceook.jpg`
- `assets/img/leadership/bhupendra-kashyap.png` -> `assets/img/leadership/bhupendra-kashyap.jpg`
- `assets/img/mini-img/IOT.png` -> `assets/img/mini-img/IOT.jpg`
- `assets/img/mini-img/Node.png` -> `assets/img/mini-img/Node.jpg`
- `assets/img/mini-img/ai image.png` -> `assets/img/mini-img/ai image.jpg`
- `assets/img/mini-img/c++.png` -> `assets/img/mini-img/c++.jpg`
- `assets/img/mini-img/cordova.png` -> `assets/img/mini-img/cordova.jpg`
- `assets/img/mini-img/electron.png` -> `assets/img/mini-img/electron.jpg`
- `assets/img/mini-img/frontend advance.png` -> `assets/img/mini-img/frontend advance.jpg`
- `assets/img/mini-img/frontend basic.png` -> `assets/img/mini-img/frontend basic.jpg`
- `assets/img/mini-img/php with laravel.png` -> `assets/img/mini-img/php with laravel.jpg`
- `assets/img/mini-img/php without framework.png` -> `assets/img/mini-img/php without framework.jpg`
- `assets/img/mini-img/python-django.png` -> `assets/img/mini-img/python-django.jpg`
- `assets/img/mini-img/pythone ml and ds.png` -> `assets/img/mini-img/pythone ml and ds.jpg`
- `assets/img/skilleduAI/new.png` -> `assets/img/skilleduAI/new.jpg`
- Resized/recompressed in place (20):
- `assets/img/ai courses/ChatGPT-Logo.png`
- `assets/img/ai courses/git.png`
- `assets/img/ai courses/github1.png`
- `assets/img/banner/banner_bg.png`
- `assets/img/banner/skilleduteam.jpeg`
- `assets/img/banner/skilleduteam.webp`
- `assets/img/banner/teamskilledu.webp`
- `assets/img/bg/fact_bg.jpg`
- `assets/img/bg/fact_bg.webp`
- `assets/img/ceramony3/_DSC7802.JPG`
- `assets/img/ceremony2/DSC_8188.JPG`
- `assets/img/lang_logo/Arduino_Logo.webp`
- `assets/img/lang_logo/Keras_logo.webp`
- `assets/img/lang_logo/Node.js_logo.webp`
- `assets/img/lang_logo/PHP-logo.webp`
- `assets/img/logo/skilledU.png`
- `assets/img/new-course-img/Mobile-login.jpg`
- `assets/img/objects/skilledu_team2.jpg`
- `assets/img/skilleduAI/bg.jpg`
- `assets/img/skilleduAI/bg.webp`

## Server config
- `.htaccess` — appended mod_deflate compression and mod_expires caching (IfModule-guarded).

## Restored after tokenizer incident (verified byte-identical to backup)
- reviews/generate.php, send-contact.php, 404.php, reviews/config.php,
  certificate/index.php, Certificates/index.php — a token-stream pass corrupted pure-PHP
  regions; these files were restored from backup verbatim. Doctype `<` losses in
  certificate-detail.php / certificate-form.php / login.php / reviews/index.php and one
  malformed div in index.html were repaired and re-verified (tag-count and '<'-count audits
  against backup are clean except intended insertions).
