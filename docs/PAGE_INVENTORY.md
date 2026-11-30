# WordPress page inventory

Source: `wordpress/exports/baytalarqam-export.xml` (WXR 1.2). Audit: 2026-11-30. Analysis/extraction only; no CSS, source XML or live WordPress changes.

Extracted `.html` files contain original `content:encoded` text: Gutenberg comments, complete JSON attributes and saved HTML, not frontend-rendered HTML. XML entities/CDATA are decoded by the XML parser; XML line-ending normalization applies. Content is not reformatted, sanitized or reserialized as blocks. Full page item metadata is retained in `wordpress/pages/export-metadata.json`; original XML remains authoritative.

| ID | Title (XML value) | Slug | Status | WP parent | Blocks | Content bytes | Extraction |
|---|---|---|---|---|---:|---:|---|
| 3 | Privacy Policy | `privacy-policy` | publish | 0 | 63 | 9034 | [source](../wordpress/pages/privacy-policy.html) |
| 401 | About | `about` | publish | 0 | 113 | 45983 | [source](../wordpress/pages/about.html) |
| 553 | Contact | `contact-2` | publish | 0 | 47 | 18697 | [source](../wordpress/pages/contact-2.html) |
| 556 | Services | `services` | publish | 0 | 65 | 12140 | [source](../wordpress/pages/services.html) |
| 741 | My front page | `my-front-page` | publish | 0 | 129 | 41737 | [source](../wordpress/pages/my-front-page.html) |
| 1244 | Home – New Design | `__trashed` | trash | 0 | 13 | 3739 | [source](../wordpress/pages/__trashed.html) |
| 1454 | Accounting &amp; bookkeeping | `accounting-bookkeeping` | publish | 556 | 0 | 0 | [source](../wordpress/pages/accounting-bookkeeping.html) |
| 1456 | Digital Marketing &amp; SEO | `digital-marketing-seo` | publish | 556 | 0 | 0 | [source](../wordpress/pages/digital-marketing-seo.html) |
| 1458 | Company Profile Development | `company-profile-development` | publish | 556 | 0 | 0 | [source](../wordpress/pages/company-profile-development.html) |
| 1460 | Procurement &amp; Tender Documentation | `procurement-tender-documentation` | publish | 556 | 0 | 0 | [source](../wordpress/pages/procurement-tender-documentation.html) |

## Completeness and identity

- Export contains 28 items: 10 pages and 18 attachments. All page items were extracted, including trash and empty content. No page item was filtered out.
- Titles retain XML-decoded values, including literal HTML entities in title text; display labels may decode those entities differently.
- The export does not establish the configured WordPress front page. `my-front-page` is a slug, not proof of the front-page setting.
- No standalone Who We Serve page item is exported. That section is present within page 741; export absence does not prove site-wide absence.
- Existing empty `homepage.html`, `contact.html` and `who-we-serve.html` placeholders were preserved, and must not be mistaken for extracted pages. `about.html` now contains its matching exported content. The empty page-index.json was preserved; this inventory is the metadata index for this task.
- The trashed page is preserved as `__trashed.html`, preserving slug `__trashed`; its original slug and status remain documented.

## Parsing results

- Page 3: parsed 63 blocks; balanced block comments and valid attribute JSON.
- Page 401: parsed 113 blocks; balanced block comments and valid attribute JSON.
- Page 553: parsed 47 blocks; balanced block comments and valid attribute JSON.
- Page 556: parsed 65 blocks; balanced block comments and valid attribute JSON.
- Page 741: parsed 129 blocks; balanced block comments and valid attribute JSON.
- Page 1244: parsed 13 blocks; balanced block comments and valid attribute JSON.
- Page 1454: empty content; no block hierarchy to reconstruct.
- Page 1456: empty content; no block hierarchy to reconstruct.
- Page 1458: empty content; no block hierarchy to reconstruct.
- Page 1460: empty content; no block hierarchy to reconstruct.

## Limitations

WXR is not a complete site backup. Theme settings, generated plugin CSS, runtime shortcode output, navigation configuration and external assets are not reconstructed by this extraction. No live rendering was performed.
