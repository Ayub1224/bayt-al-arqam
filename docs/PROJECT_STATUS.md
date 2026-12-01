# Services page redesign

Local draft for WordPress page 556, prepared 1 December 2026. Publication requires separate approval.

## Content and design

The existing Services page source now uses core Group, Heading, Paragraph, Image, Buttons, Button, List and List Item blocks. The five sections cover the accounting introduction, service overview, practical benefits with service details, enquiry steps and closing contact CTA. The hero uses existing media attachment 1477 with descriptive alt text and WordPress responsive image support. Four decorative CSS icons identify the service cards.

Bookkeeping, reporting and reconciliation are described under the existing accounting offering. Digital marketing and SEO, company profiles and tender documentation retain distinct descriptions in the fourth category. All four existing service child pages responded successfully but had empty content areas in the audit. The overview therefore links to relevant details on the same page.

## SEO fields for the existing All in One SEO record

| Field | Draft value |
| --- | --- |
| Title | Accounting Services in Dubai &#124; Bayt Al Arqam |
| Description | Explore accounting, bookkeeping, financial reporting and reconciliation services by Bayt Al Arqam for businesses in Dubai and the UAE. |
| Canonical | https://baytalarqam.com/services/ |

The SEO title and description await entry in the page's AIOSEO fields. The current canonical already matches. Keep existing plugin-generated structured data.

## Review and restoration

The pre-redesign page source and stylesheet snapshots are under `backups/services-pre-redesign/`. The complete new component is `css/services.css`. The draft uses its own classes inside the page, with a page-conditional reduced-motion override for smooth scrolling. The legacy Services and homepage rules are preserved.

Browser testing used the public Sydney page shell and loaded theme styles, with draft content and CSS substituted in the local browser. Check the page in an authenticated Gutenberg preview before publication, including block validation, server-generated block classes, SEO output and permalink. The sitewide Services submenu currently links all four entries to the same overview page. Menu editing is outside this draft.

## Verification results

Chrome showed four service cards across at 1440 px, two at 1024 and 768 px, and one at 390 and 320 px. All five widths had equal-height cards, zero horizontal overflow, one H1, valid anchor targets, a loaded hero image, and loaded Inter and Manrope fonts. The overview CTA navigated to its anchor, the closing CTA opened the existing contact page, and the draft produced no browser console errors. All four homepage cards and their descendants retained identical computed styles when the new stylesheet was loaded. The draft has balanced Gutenberg comments and valid block attribute JSON.

[Desktop capture](services-preview/desktop.png) and [mobile capture](services-preview/mobile.png).
