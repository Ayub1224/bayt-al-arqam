# Services page implementation review

Local draft on `feature/css-architecture`, reviewed 1 December 2026. The existing five-section Gutenberg layout and pre-redesign backups are preserved.

## Services and navigation

The overview follows the four categories in the README: Accounting Services, Digital Marketing, Company Profile and SEO Services. Bookkeeping, reporting and reconciliation sit within Accounting. The copy draws on the services described in the homepage and existing Services export. Each card links to its own detail section. Both Contact Us buttons use the existing `/contact-2/` destination.

## CSS integration

Production emits one inline `<style id="wp-custom-css">` alongside Sydney and Gutenberg styles. The repository master differs from the production stylesheet. The new component stays in one external file, `css/services.css`, with rules scoped to the Services wrapper. The root scroll-behavior override applies only when that wrapper exists and the visitor requests reduced motion.

The child-theme include in `wordpress/theme-integration/services-styles.php` registers a frontend enqueue on `wp_enqueue_scripts`. It checks `is_page(556)` and asset readability, then enqueues `baa-services` using the active stylesheet directory and the file modification time for cache invalidation. See the README for the include and file locations. The local file has no automatic connection to production.

## AIOSEO

The exported page metadata agrees with the public AIOSEO 5.0.5.1 output. The current title is “Accounting Services in UAE: Clear Financials for Your Biz” and the description is “Discover how accounting services in UAE streamline bookkeeping, reporting, and reconciliation. Contact Bayt Al Arqam to get started.”

| Page field | Prepared value |
| --- | --- |
| Title | Accounting Services in Dubai &#124; Bayt Al Arqam |
| Description | Explore accounting, bookkeeping, financial reporting and reconciliation services by Bayt Al Arqam for businesses in Dubai and the UAE. |

The live page contains one canonical pointing to `https://baytalarqam.com/services/`. Its single AIOSEO JSON-LD graph contains one each of BreadcrumbList, Organization, WebPage and WebSite, with distinct entity IDs. The draft adds no schema or head tags. Private plugin settings were outside this public-output and WXR inspection.

## Verification

A temporary WordPress installation with Sydney and a test child theme executed the actual PHP include. Chrome received one versioned Services CSS request on page 556. The response was HTTP 200 and its content matched the repository file. The homepage omitted the stylesheet. The WordPress editor's core parser validated all 55 blocks.

Responsive checks used locally rendered WordPress blocks, the public Services page shell and the stylesheet served by the test enqueue. Chrome loaded Manrope, Inter and the responsive hero image. The grid had four columns at 1440 px, two at 1024 and 768 px and one at 390 and 320 px. All five widths had equal card heights, one H1 and zero horizontal overflow.

Chrome reached all seven links in order with visible keyboard focus on desktop. At 320 px, direct tabbing cycled through the Sydney header in the preview. The existing Skip to content link reached the page, where all seven links had visible focus. Enter activated the five in-page anchors and the closing contact link. Both CTAs have the same verified contact URL. Under reduced motion, scrolling was automatic, card and button transitions were zero seconds, and card hover applied no transform. Heading levels progressed from H1 to H2 and H3 without skips. No console errors appeared in the final checks. The four public homepage cards and their descendants had identical computed styles before and after an explicit test injection of the component CSS.

[Desktop preview](services-preview/desktop.png) · [Mobile preview](services-preview/mobile.png)

## Approval still required

Confirm a durable theme integration point and verify the existing site's Customizer settings, menus and Additional CSS in staging before any theme activation. Review the page in the site's authenticated editor, approve the two AIOSEO field updates, and approve publication and production deployment separately.
