# Codebase Bug & Security Audit Report — Skilled.U Website

**Audit Scope:** Full-project static & structural inspection of `d:\InternshipSKILLEDU\doomsday\skilledu` (PHP backend, custom JavaScript, HTML templates, CSS, and static assets).  
**Status:** Inspection complete. **No application code was modified.**

---

## Summary

| Severity | Count |
|---|---:|
| **Critical** | 3 |
| **High** | 6 |
| **Medium** | 7 |
| **Low** | 4 |
| **Total** | **20** |

---

## Detailed Bug List

### BUG-001 — Unauthenticated Admin Certificate Upload & DB Insertion
- **Severity:** Critical
- **File & Line Number:** [submit_certification.php#L1-L163](file:///d:/InternshipSKILLEDU/doomsday/skilledu/submit_certification.php#L1-L163)
- **What is Wrong:** Unlike `certificate-form.php` (which includes `auth.php` at line 5), `submit_certification.php` never includes `auth.php` and never checks `$_SESSION['user_id']`. Any unauthenticated visitor can send a direct `POST` request to `submit_certification.php` to upload PDFs and insert records into `certifications`.
- **How to Reproduce / Trigger:** Send an unauthenticated `POST` multipart request with `certificate_number` and `certificate` file directly to `/submit_certification.php`.
- **Exact Fix:**
```php
<?php
require_once __DIR__ . '/auth.php';
error_reporting(0);
ini_set('display_errors', 0);
```

---

### BUG-002 — Hardcoded Third-Party AI API Key Committed in Web-Accessible Config
- **Severity:** Critical
- **File & Line Number:** [reviews/config.php#L13](file:///d:/InternshipSKILLEDU/doomsday/skilledu/reviews/config.php#L13)
- **What is Wrong:** `'ollama_api_key' => 'bq-a1b2c3d4e5f6g7h8i9j0k'` is hardcoded in plaintext inside the repository and web root. Anyone with repo access or directory/backup exposure obtains the live API key.
- **How to Reproduce / Trigger:** Inspect `reviews/config.php` or commit history.
- **Exact Fix:** Move the key to `.env` (outside web root or blocked via `.htaccess`) and load it via environment variables:
```php
'ollama_api_key' => getenv('OLLAMA_API_KEY') ?: '',
```

---

### BUG-003 — Arbitrary File Overwrite & Unsafe Upload Handling
- **Severity:** Critical
- **File & Line Number:** [submit_certification.php#L53-L81](file:///d:/InternshipSKILLEDU/doomsday/skilledu/submit_certification.php#L53-L81), [certificate-form.php#L67-L95](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-form.php#L67-L95)
- **What is Wrong:** Both upload handlers save files using `basename($file_name)` directly into `uploads/` with `0777` directory permissions. `certificate-form.php` performs no MIME or extension check at all (allowing `.php` or arbitrary executable uploads if the server executes `uploads/`), and `submit_certification.php` allows overwriting existing files with the same filename.
- **How to Reproduce / Trigger:** Upload a `.php` file via `certificate-form.php` or upload a PDF with the same filename as an existing certificate to overwrite it.
- **Exact Fix:** Validate both `.pdf` extension and `finfo` MIME type, enforce size limits, use `0755`, and generate a random/safe filename:
```php
$ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file_tmp);
if ($ext !== 'pdf' || $mime !== 'application/pdf' || $file_size > 5 * 1024 * 1024) {
    exit('Invalid PDF file.');
}
$safeName = bin2hex(random_bytes(16)) . '.pdf';
$upload_path = $upload_dir . $safeName;
```

---

### BUG-004 — SQL String Interpolation & Unchecked `$_POST['certificate_id']`
- **Severity:** High
- **File & Line Number:** [search_certificate.php#L24-L28](file:///d:/InternshipSKILLEDU/doomsday/skilledu/search_certificate.php#L24-L28), [certificate-form.php#L43-L45](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-form.php#L43-L45)
- **What is Wrong:** Both files access `$_POST['certificate_id']` / `$_POST['certificate_number']` without `isset()` / `?? ''` (causing PHP undefined array key warnings on malformed POSTs) and interpolate escaped strings directly into SQL instead of using prepared statements. `search_certificate.php` also returns `SELECT *` raw rows.
- **How to Reproduce / Trigger:** Send a `POST` request to `search_certificate.php` without a `certificate_id` field, or inspect query construction.
- **Exact Fix:**
```php
$certificate_id = trim((string)($_POST['certificate_id'] ?? ''));
$stmt = $conn->prepare("SELECT certificate_id, pdf, status FROM certifications WHERE certificate_id = ?");
$stmt->bind_param("s", $certificate_id);
$stmt->execute();
$result = $stmt->get_result();
```

---

### BUG-005 — Reflected/Stored JS Injection via Unescaped `$conn->error` Inside `<script>`
- **Severity:** High
- **File & Line Number:** [submit_certification.php#L111](file:///d:/InternshipSKILLEDU/doomsday/skilledu/submit_certification.php#L111)
- **What is Wrong:** Database error output `$conn->error` is concatenated unescaped directly into a JavaScript string literal (`text: "' . $conn->error . '"`). Quotes or `</script>` sequences in error messages break out of the JS string/tag and cause XSS or syntax errors.
- **How to Reproduce / Trigger:** Trigger a MySQL error containing quotes (e.g., malformed value or constraint error) during `submit_certification.php` submission.
- **Exact Fix:**
```php
text: <?php echo json_encode('Database error occurred.', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
```

---

### BUG-006 — TLS Verification Disabled & API Key Passed via `shell_exec` CLI
- **Severity:** High
- **File & Line Number:** [reviews/generate.php#L204-L227](file:///d:/InternshipSKILLEDU/doomsday/skilledu/reviews/generate.php#L204-L227)
- **What is Wrong:** `CURLOPT_SSL_VERIFYPEER` and `CURLOPT_SSL_VERIFYHOST` are explicitly set to `false` (exposing outbound API requests to MITM attacks). On failure, the fallback executes `shell_exec($cmd)` with the Bearer API key embedded in the process command line (visible in OS process lists).
- **How to Reproduce / Trigger:** Any call to `reviews/generate.php`, especially when native cURL fails and triggers the `shell_exec` fallback.
- **Exact Fix:** Enable TLS verification and remove the `shell_exec` fallback:
```php
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
```

---

### BUG-007 — Missing Rate Limiting on Public AI Review Generator Endpoint
- **Severity:** High
- **File & Line Number:** [reviews/generate.php#L22-L265](file:///d:/InternshipSKILLEDU/doomsday/skilledu/reviews/generate.php#L22-L265)
- **What is Wrong:** `reviews/generate.php` accepts unauthenticated `POST` requests and forwards them directly to the paid `ollama_base_url` endpoint with zero session/IP rate limiting or CSRF/origin protection.
- **How to Reproduce / Trigger:** Send repeated `POST` requests to `/reviews/generate.php` in a loop.
- **Exact Fix:** Add session/IP rate limiting (e.g., max 5 requests per minute per IP) before invoking the external AI API.

---

### BUG-008 — Hardcoded Local DB Credentials (`root` / Empty Password) Across 5 PHP Files
- **Severity:** High
- **File & Line Number:** [certificate-detail.php#L10-L13](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-detail.php#L10-L13), [certificate-form.php#L11-L14](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-form.php#L11-L14), [login.php#L5-L8](file:///d:/InternshipSKILLEDU/doomsday/skilledu/login.php#L5-L8), [search_certificate.php#L4-L7](file:///d:/InternshipSKILLEDU/doomsday/skilledu/search_certificate.php#L4-L7), [submit_certification.php#L11-L14](file:///d:/InternshipSKILLEDU/doomsday/skilledu/submit_certification.php#L11-L14)
- **What is Wrong:** Database host, username (`root`), empty password, and DB name (`skilledu_dummy`) are duplicated and hardcoded across five files instead of using `.env` or a shared `db.php` config.
- **How to Reproduce / Trigger:** Deploy to any staging/production environment with non-default DB credentials.
- **Exact Fix:** Centralize connection setup in a single `config/db.php` reading from `.env` (similar to `send-contact.php`).

---

### BUG-009 — Missing `response.ok` Check Before `.json()` in Enquiry Form Handlers
- **Severity:** High
- **File & Line Number:** [assets/js/enq-index.js#L54-L61](file:///d:/InternshipSKILLEDU/doomsday/skilledu/assets/js/enq-index.js#L54-L61), [assets/js/enq-alpine-clg.js#L54-L61](file:///d:/InternshipSKILLEDU/doomsday/skilledu/assets/js/enq-alpine-clg.js#L54-L61)
- **What is Wrong:** `fetch(...).then((res) => res.json())` attempts to parse JSON even when the server returns HTTP `404`/`500`/`429` HTML or empty bodies, throwing a `SyntaxError` instead of surfacing the HTTP status error.
- **How to Reproduce / Trigger:** Submit the enquiry form when `admin.skilledu.in` returns a non-JSON 5xx/4xx response.
- **Exact Fix:**
```javascript
.then((res) => {
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    return res.json();
})
```

---

### BUG-010 — `display_errors = 1` Enabled on Public Verification Page
- **Severity:** Medium
- **File & Line Number:** [certificate-detail.php#L3-L5](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-detail.php#L3-L5)
- **What is Wrong:** `error_reporting(E_ALL); ini_set('display_errors', 1);` is enabled in `certificate-detail.php`, exposing internal server file paths and PHP notices/warnings to public users if an error occurs.
- **How to Reproduce / Trigger:** Trigger any PHP notice/warning on `certificate-detail.php`.
- **Exact Fix:**
```php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
```

---

### BUG-011 — Broken `Call Us` Link Missing `tel:` Scheme
- **Severity:** Medium
- **File & Line Number:** [certificate-form.php#L343](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-form.php#L343)
- **What is Wrong:** `<a href="+918989099962" class="btn">` omits the `tel:` URI scheme, causing browsers to treat `+918989099962` as a relative URL (`/skilledu/+918989099962` → 404 Not Found).
- **How to Reproduce / Trigger:** Click the "Call Us" button on `certificate-form.php`.
- **Exact Fix:**
```html
<a href="tel:+918989099962" class="btn"><i class="fa fa-phone px-2"></i>Call Us</a>
```

---

### BUG-012 — Broken Local Images & Third-Party Theme Links on `About.html`
- **Severity:** Medium
- **File & Line Number:** [About.html#L419](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L419), [About.html#L433](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L433), [About.html#L443](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L443), [About.html#L457](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L457)
- **What is Wrong:** `assets/img/instructor/instructor_two01.png` and `instructor_two02.png` do not exist on disk (404), and the "Our Mission" / "Our Vision" headings link externally to `https://html.themegenix.com/skillgro/contact.html` instead of `contact.html`.
- **How to Reproduce / Trigger:** Open `About.html` and scroll to the "Our Purpose" section or click "Our Mission" / "Our Vision".
- **Exact Fix:** Replace both `href="https://html.themegenix.com/skillgro/contact.html"` with `href="contact.html"` and point the two `<img>` tags to valid local assets (or remove the missing `<img>` elements).

---

### BUG-013 — Unsanitized Template-Literal `innerHTML` & Inline `onclick` in Blog Grid
- **Severity:** Medium
- **File & Line Number:** [assets/js/index-3.js#L138-L157](file:///d:/InternshipSKILLEDU/doomsday/skilledu/assets/js/index-3.js#L138-L157)
- **What is Wrong:** Blog metadata (`blog.url`, `blog.image`, `blog.alt`, `blog.date`, `blog.author`, `blog.title`) is interpolated raw into `col.innerHTML` and an inline `onclick` string without HTML/attribute escaping. Any quote or HTML character in a post breaks markup or introduces DOM XSS.
- **How to Reproduce / Trigger:** Render a blog entry containing `'` or `<` in `title`, `alt`, or `url`.
- **Exact Fix:** Build DOM nodes via `document.createElement` and `textContent`, or escape values before insertion and attach a delegated `addEventListener('click', ...)` instead of inline `onclick`.

---

### BUG-014 — External Third-Party Asset Dependency (`skillgro.websolutionus.com`) Across 40 Pages
- **Severity:** Medium
- **File & Line Number:** [About.html#L994](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L994) and 39 other HTML/blog pages (e.g., `Electron.html#L530`, `Mern-stack-development.html#L539`, `blog/can-ai-think-like-a-human-ai-agents/index.html#L672`)
- **What is Wrong:** The `.find-courses` CTA section loads `https://skillgro.websolutionus.com/frontend/img/others/h7_cta_shape.svg` from an external theme vendor domain, creating a single point of failure (broken image if the third-party host goes down or blocks hotlinking).
- **How to Reproduce / Trigger:** Load any affected page offline or when `skillgro.websolutionus.com` is unreachable.
- **Exact Fix:** Download `h7_cta_shape.svg` into `assets/img/others/h7_cta_shape.svg` and reference the local path.

---

### BUG-015 — Raw `<script>` Echoed Before `<!DOCTYPE html>`
- **Severity:** Medium
- **File & Line Number:** [certificate-form.php#L8](file:///d:/InternshipSKILLEDU/doomsday/skilledu/certificate-form.php#L8), [submit_certification.php#L8](file:///d:/InternshipSKILLEDU/doomsday/skilledu/submit_certification.php#L8)
- **What is Wrong:** Both scripts unconditionally `echo '<script src="...sweetalert2..."></script>';` before `<!DOCTYPE html>` (and before redirect/HTML output), producing invalid HTML structure and preventing `header()` redirects if needed later.
- **How to Reproduce / Trigger:** View page source on `certificate-form.php` or submit `submit_certification.php`.
- **Exact Fix:** Output the SweetAlert2 `<script>` only inside a valid `<!DOCTYPE html>` shell when rendering an alert, or redirect with session flash messages.

---

### BUG-016 — Unoptimized Multi-Megabyte Image Assets (65 Files > 1 MB, Up to 13.41 MB)
- **Severity:** Medium
- **File & Line Number:** [assets/img/ceremony1/DSC_7413 - Copy.JPG](file:///d:/InternshipSKILLEDU/doomsday/skilledu/assets/img/ceremony1/DSC_7413%20-%20Copy.JPG) (`13.41 MB`), `DSC_7429.JPG` (`13.04 MB`), `assets/img/changed/PD_classes.png` (`12.72 MB`), plus 62 additional ceremony/gallery assets > 1 MB.
- **What is Wrong:** Raw DSLR `.JPG` and uncompressed `.png` files (10–13.4 MB each) are stored in `assets/img/`, severely degrading page load time and bandwidth on mobile/slow connections.
- **How to Reproduce / Trigger:** Open pages referencing uncompressed `.JPG`/`.png` ceremony assets on throttled networks.
- **Exact Fix:** Compress and convert gallery/ceremony images to WebP (`<= 250 KB` per image) and ensure all `<img>` references point to the `.webp` versions.

---

### BUG-017 — Wrong Breadcrumb Label on `Frontend-Basic.html`
- **Severity:** Low
- **File & Line Number:** [Frontend-Basic.html#L225](file:///d:/InternshipSKILLEDU/doomsday/skilledu/Frontend-Basic.html#L225)
- **What is Wrong:** The breadcrumb current-page label on `Frontend-Basic.html` reads `Programming With C++` instead of `Frontend Basic`.
- **How to Reproduce / Trigger:** Open `Frontend-Basic.html` and inspect the banner breadcrumb.
- **Exact Fix:**
```html
<span property="itemListElement" typeof="ListItem">Frontend Basic</span>
```

---

### BUG-018 — Unbounded `setInterval` Polling Without Visibility Check
- **Severity:** Low
- **File & Line Number:** [assets/js/sss-4.js#L146](file:///d:/InternshipSKILLEDU/doomsday/skilledu/assets/js/sss-4.js#L146)
- **What is Wrong:** `window.setInterval(refreshVideos, 5 * 60 * 1000)` continues polling even when the browser tab is hidden/inactive.
- **How to Reproduce / Trigger:** Leave `sss.html` open in a background tab.
- **Exact Fix:** Guard `refreshVideos()` with `if (!document.hidden)` or pause/resume on `visibilitychange`.

---

### BUG-019 — Commented-Out Dead Code & Broken Placeholder References
- **Severity:** Low
- **File & Line Number:** [index.html#L65](file:///d:/InternshipSKILLEDU/doomsday/skilledu/index.html#L65), [index.html#L4651](file:///d:/InternshipSKILLEDU/doomsday/skilledu/index.html#L4651), [About.html#L319](file:///d:/InternshipSKILLEDU/doomsday/skilledu/About.html#L319), [AI-Courses.html#L622](file:///d:/InternshipSKILLEDU/doomsday/skilledu/AI-Courses.html#L622), [Frontend-Basic.html#L222](file:///d:/InternshipSKILLEDU/doomsday/skilledu/Frontend-Basic.html#L222)
- **What is Wrong:** Commented-out links/scripts referencing non-existent files (`plyr.css`, `index-4.js`, `AI-Courses-3.js`, `gallery.html`, `course-details.html`) clutter templates across multiple pages.
- **How to Reproduce / Trigger:** Inspect HTML source of listed files.
- **Exact Fix:** Remove unused commented-out `<link>`, `<script>`, and `<a>` blocks during cleanup.

---

### BUG-020 — Leftover Temporary/Log Files in Project Root
- **Severity:** Low
- **File & Line Number:** [tatus](file:///d:/InternshipSKILLEDU/doomsday/skilledu/tatus), [cert_log.txt](file:///d:/InternshipSKILLEDU/doomsday/skilledu/cert_log.txt)
- **What is Wrong:** `tatus` (an accidental `git diff` output file) and `cert_log.txt` (an unprotected request log written by `cert.php`) sit in the public web root.
- **How to Reproduce / Trigger:** Request `/tatus` or `/cert_log.txt` via HTTP.
- **Exact Fix:** Delete `tatus`, and move `cert_log.txt` outside the web root (or block access via `.htaccess`).
