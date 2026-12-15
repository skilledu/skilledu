# Project File Inventory

Inventory taken before restructuring (baseline) and after. HTML/PHP locations are unchanged; project CSS/JS now live in `assets/css/` and `assets/js/`.

## Totals

| File type | Before | After |
|---|---|---|
| .html | 66 | 66 |
| .php | 39 | 39 |
| .css | 231 | 141 |
| .js | 157 | 95 |
| **Total** | **493** | **341** |

## CSS locations

| Location | Before | After |
|---|---|---|
| assets/css | 26 | 113 |
| subapp-tree (exception) | 28 | 28 |
| other | 177 | 0 |

## JS locations

| Location | Before | After |
|---|---|---|
| assets/js | 20 | 59 |
| subapp-tree (exception) | 36 | 36 |
| other | 101 | 0 |

## Original → final locations (summary)

- 177 CSS sources (root, `blog/`, `enq/`, `SkilledU_Testimonials_Standalone/`, `reviews/`) consolidated/moved into `assets/css/` as 87 files.
- 101 JS sources consolidated/moved into `assets/js/` as 39 files.
- 13 static style/script blocks extracted from PHP pages into `assets/css|js` (see restructuring report).
- Pre-existing files already in `assets/css/` (26) and `assets/js/` (20, incl. `vendor/`) were not moved.
- Sub-app asset trees retained in place as documented exceptions: `SkilledU_Testimonials_Standalone/assets/` (32 files) and `Skilledu_career_internship/` (32 files).
- HTML files (66) and PHP files (39) remain in their original directory locations.

Full source→target mapping is in `css-js-file-mapping.md`; consolidation groups are listed in `css-js-restructuring-report.md`.
