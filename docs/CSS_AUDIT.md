# CSS / Gutenberg cross-audit

Audit date: 2026-11-30. Analysis only. The user authorized creation of these three reports as the sole exception to read-only operation. Existing files remain unchanged; no fixes or live access occurred.

Evidence: AGENTS.md, complete Additional CSS, original WXR, all extracted HTML and metadata, plus existing extraction reports. Saved Gutenberg comments/HTML are not frontend-rendered DOM. Core/Sydney/plugin styles, fonts, theme templates, dynamic icons, shortcodes and runtime state remain external dependencies.

Severity: Critical = demonstrated site-wide or comparably severe failure; High = confirmed substantial component contract/cascade conflict; Medium = bounded responsive/functionality issue or concrete runtime risk; Low = limited maintenance/polish issue. No Critical issue is supported. Static mismatch/cascade conclusions are distinguished from potential visual consequences.

## Inventory summary

- 10 pages, 430 blocks, 85 custom tokens.
- 425 qualified rules; 226 distinct individual selectors (comma lists split); 121 selectors occur more than once.
- 45 media-query blocks; 344 important declarations.
- 80 custom tokens have an exact-token CSS mention; 5 do not. Mention is not a full selector match.
- 0 Critical, 5 High, 7 Medium, 4 Low findings.

## Export scope

| Page | Saved file | Status | Blocks |
|---|---|---|---:|
| 3 | [wordpress/pages/privacy-policy.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/privacy-policy.html:1) | publish | 63 |
| 401 | [wordpress/pages/about.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/about.html:1) | publish | 113 |
| 553 | [wordpress/pages/contact-2.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/contact-2.html:1) | publish | 47 |
| 556 | [wordpress/pages/services.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:1) | publish | 65 |
| 741 | [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1) | publish | 129 |
| 1244 | [wordpress/pages/__trashed.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/__trashed.html:1) | trash | 13 |
| 1454 | [wordpress/pages/accounting-bookkeeping.html](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/accounting-bookkeeping.html) | publish | 0 |
| 1456 | [wordpress/pages/digital-marketing-seo.html](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/digital-marketing-seo.html) | publish | 0 |
| 1458 | [wordpress/pages/company-profile-development.html](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/company-profile-development.html) | publish | 0 |
| 1460 | [wordpress/pages/procurement-tender-documentation.html](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/procurement-tender-documentation.html) | publish | 0 |

Four published service pages have empty content and cannot support a block-layout audit. Trashed page 1244 is included for provenance, not published-page remediation. Front-page configuration is not established by WXR.

## Global and shared CSS

| Scope | Selectors | CSS locations and dependency |
|---|---|---|
| Tokens | `:root` | [css/additional.css:28](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:28); Colors,font,container; --baa-border/radius/transition have no local var() use. |
| Document | `html; body; *, *::before, *::after; img; button,input,textarea,select` | [css/additional.css:48](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:48); Global scroll,font,box-sizing,image/form inheritance. |
| Button baseline | `button, .wp-block-button__link` | [css/additional.css:75](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:75); All buttons, not only custom components. |
| Header | `.home .shfb-main_header_row; .sticky-header-active .has-sticky-header .shfb-main_header_row; .shfb .header-search-form` | [css/additional.css:87](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:87); Theme runtime states and Sydney color6 variable. |
| Forms/badge | `.syd-contact div.wpforms-container-full .wpforms-form button[type="submit"]; .grecaptcha-badge; .s-contact-form p, .s-contact-form .row` | [css/additional.css:1894](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1894); Dynamic WPForms shortcode744; badge hidden globally. No legal/compliance conclusion drawn. |
| Footer | `.footer-widget ul; .footer-widget .widget-title` | [css/additional.css:1918](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1918); Theme output outside exports. |
| Plugin overlay | `.at-block-flex-container.has-background-image-overlay::before` | [css/additional.css:1934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1934); aThemes generated DOM. |
| Outline buttons | `.is-style-outline a; .wp-block-button.is-style-outline a:hover` | [css/additional.css:1940](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1940); Any matching outline descendant link, broad scope. |
| Menus | `#mainnav ul ul; #mainnav .sub-menu; .main-header-menu .sub-menu; .main-navigation ul ul` | [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434); All matching desktop submenus, not only Services. Runtime navigation external. |
| Mobile overflow | `body` | [css/additional.css:2683](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2683); Site-wide ≤767px overflow-x:hidden; CSS-10. |

## Breakpoints

| Condition | Blocks | CSS lines |
|---|---:|---|
| `(hover: hover) and (pointer: fine)` | 2 | 659, 1074 |
| `(max-width: 1024px)` | 9 | 676, 944, 1085, 1253, 1702, 2103, 2172, 2636, 3765 |
| `(max-width: 767px)` | 12 | 698, 981, 1093, 1290, 1732, 2114, 2264, 2650, 2679, 3368, 3482, 3810 |
| `(max-width: 380px)` | 6 | 1376, 1797, 1848, 3066, 3431, 3886 |
| `(prefers-reduced-motion: reduce)` | 11 | 1399, 1821, 1835, 1875, 2157, 2549, 2590, 3106, 3449, 3907, 3927 |
| `(min-width: 1199px)` | 1 | 1962 |
| `(min-width: 1025px)` | 1 | 2431 |
| `(max-width: 780px)` | 1 | 2563 |
| `(max-width: 991px)` | 1 | 2577 |
| `(min-width: 768px) and (max-width: 1024px)` | 1 | 3333 |

Most ≤1024px rules include mobile and are layered with ≤767px rules. 780px centering and 991px page-title thresholds may be intentional; they are not defects solely for differing. The explicit768–1024px tablet query and ≥1025px menu query leave fractional-width intervals worth testing under zoom; no observed failure is asserted. Theme/Core breakpoints are external.

## Responsive component review

| Component | Desktop/tablet | Mobile | Assessment |
|---|---|---|---|
| Homepage hero | CSS680/620px minima lose to inline865px | CSS580px minimum also loses | CSS-03/04. H2 inline38px and missing hooks prevent custom responsive type. |
| Homepage About | Two grid tracks0.95/1.05fr; gap72/40px | One track, final gap24px | CSS-04. Inline padding/title persist. Inline50% flex-basis on grid items is inactive, not itself a grid defect. |
| Homepage services | Core Columns; inner vertical gaps depend on generated styles; cards280/270px | Explicit nested grids; gap14px; auto/min220px cards | CSS-04/05/06/11. Inline88px vertical padding persists. |
| Audience rows | Four inner grids32%+remaining track; gap28/20px | One track, padding10px; images180px,165px at≤380 | Inner grid works; outer chains fail (CSS-02). Fixed image heights crop intentionally via cover; inspect focal points. |
| Process | Three equal grid tracks, separators | Number/content rows48px then44px number track | Structure matches; some small fonts overwritten (CSS-09). |
| FAQ | 38%+remaining track, gap64/36px | One track, gap26px; summary min-height48px | Gap reduces the remaining track: not literally38/62 after gap. Inner Details match; outer/intro hooks absent. |
| CTA | Centered wrapped buttons | Full-width wrappers/links, gap10px | Missing900px container; inspect theme constrained layout and reduced-motion movement. |
| Services hero | Two tracks1.12/0.88 then1/0.9 | Flex-column stack preserves order | CSS-08 crop conflict. Flex-basis100% in auto-height column container requires runtime review, not assumed failure. |
| Services overview | Four Column cards in two tracks, gap28/22px | One track, gap22px; image16:9 | Flex cards and auto CTA margins support alignment. Link width100% is within its inner Button wrapper, so full-card width is not guaranteed; inspect before changing. |
| About/Contact pages | Mostly core/plugin layouts/settings | Core/plugin behavior | Lack of homepage about-* classes does not establish missing styling. |

Image aspect-ratio/object-fit combinations generally express intentional cropping, not automatic distortion. No screenshot/computed-style measurement proves overflow, clipping, card misalignment or font loading failure. Review at 200% zoom and with long content.

## Findings and conflict analysis

### CSS-01 — High — Literal .service-icon class does not match CSS

**Existing implementation / source:** Page 741: [wordpress/pages/my-front-page.html:73](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:73), L89, L107, L123; four self-closing `athemes-blocks/icon` blocks store `className:".service-icon"`. `.services-section .service-card .service-icon` / `svg`: [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555), [css/additional.css:582](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:582).

**Root cause:** The leading dot is part of the attribute token; CSS .service-icon selects token service-icon, not token .service-icon.

**Affected components / consequences:** Custom circle/graphic rules cannot select that literal token. Plugin attributes separately specify a 50px wrapper and 18px icon. Actual DOM is dynamic and absent from saved HTML.

**Recommendation (not implemented):** After approval correct the Additional CSS Class to service-icon in all four blocks, preserving every plugin attribute. Do not work around the typo by globally targeting icons.

**Acceptance check:** Verify generated DOM class, 44px circle/20px graphic, all four icons, hover/mobile and reduced motion. Check the ineffective 42px rule after correcting the token.

### CSS-02 — High — Who We Serve selectors target the wrong hierarchy

**Existing implementation / source:** Page 741 [wordpress/pages/my-front-page.html:160](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:160)–L235: `Columns.who-we-serve-list > Column.who-we-serve-card > four Columns.who-we-serve-card-inner > image/content Columns`. CSS `.who-we-serve-list > .wp-block-column > .who-we-serve-card` [css/additional.css:814](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:814), spacing [css/additional.css:805](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:805), hover [css/additional.css:839](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:839), mobile [css/additional.css:2862](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2862); direct `.who-we-serve-card > .who-we-serve-image/content` [css/additional.css:850](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:850), [css/additional.css:891](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:891).

**Root cause:** The card class is on the direct column itself, not on another child; image/content columns are children of the inner wrapper.

**Affected components / consequences:** Outer chain and direct-child image/content rules fail. Inner grid rules still match; four rows can remain usable. Outer spacing/borders/hover may differ from the intended design.

**Recommendation (not implemented):** Preserve the one-column/four-inner-row structure. Apply row presentation/spacing to who-we-serve-card-inner and scope image/content to it. Do not simply turn the single outer Column into the old two-track card grid.

**Acceptance check:** Verify four rows at 1440/1024/768/767/380/320px, correct children, gutters, no double shells and no overflow.

### CSS-03 — High — Homepage hero is missing the inner styling contract

**Existing implementation / source:** Page 741 [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1)–L24: Cover has hero-section hero-video-overlay; inner Group, H2, paragraphs and Buttons lack hero-container/content/eyebrow/title/description/actions/button. CSS [css/additional.css:166](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:166), [css/additional.css:192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:192), [css/additional.css:207](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:207), [css/additional.css:223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:223), [css/additional.css:238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:238), [css/additional.css:248](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:248).

**Root cause:** Inner selectors require hooks absent from exported blocks; fallback .hero-content h1 also lacks its ancestor and the saved heading is H2.

**Affected components / consequences:** Hero widths, responsive text sizes and custom CTA spacing do not apply; saved H2 is inline38px. Theme styles may still present it acceptably. Export alone cannot establish whether a theme H1 exists.

**Recommendation (not implemented):** Confirm intended design then map hooks onto existing blocks, reconciling inline settings. Review any heading-level change separately; do not invent wrappers.

**Acceptance check:** Check selector matches, theme+content heading outline, text wrapping, CTA focus and sizes across widths.

### CSS-04 — High — Inline styles override responsive section and heading rules

**Existing implementation / source:** Page 741 Cover min-height865px [wordpress/pages/my-front-page.html:2](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:2) versus .hero-section [css/additional.css:150](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:150), [css/additional.css:2176](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2176), [css/additional.css:2699](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2699). About inline88px top/bottom,22px right,32px left [wordpress/pages/my-front-page.html:28](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:28) and title38px [wordpress/pages/my-front-page.html:35](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:35) versus [css/additional.css:2303](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2303), [css/additional.css:2746](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2746), [css/additional.css:2758](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2758). Services inline88px top/bottom [wordpress/pages/my-front-page.html:56](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:56) and title38px [wordpress/pages/my-front-page.html:62](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:62) versus [css/additional.css:2772](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2772), [css/additional.css:2785](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2785).

**Root cause:** Ordinary inline same-property values win over ordinary stylesheet declarations irrespective of later media order.

**Affected components / consequences:** Mobile hero minimum580px, About/Services vertical padding48px, and heading28px do not win locally. Those elements remain tall/large relative to CSS intent; runtime external important rules could alter the result.

**Recommendation (not implemented):** Choose one responsive property owner. Reconcile fixed Gutenberg values with component CSS, retaining unrelated attributes; avoid blanket important resets.

**Acceptance check:** Compare computed min-height, padding sides and title font sizes at 1440/1024/768/767/380px.

### CSS-05 — High — Two service-card designs share unscoped selectors

**Existing implementation / source:** Page741 Group.service-card [wordpress/pages/my-front-page.html:72](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:72); page 556 Column.service-card [wordpress/pages/services.html:48](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:48). Scoped base [css/additional.css:513](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:513) versus .service-card [css/additional.css:3576](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3576); titles [css/additional.css:599](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:599), [css/additional.css:3649](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3649); descriptions [css/additional.css:615](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:615), [css/additional.css:3664](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3664); links [css/additional.css:631](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:631), [css/additional.css:3719](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3719).

**Root cause:** Overview rules use the same generic names. Cascade resolves each property; a later rule is not a wholesale replacement.

**Affected components / consequences:** Homepage retains scoped typography/margins/fixed heights, but inherits unscoped overflow:hidden and min-width0. Ungated .service-card:hover adds hover effects outside the homepage fine-pointer condition. Clipping is a risk, not a verified screenshot failure.

**Recommendation (not implemented):** Scope overview card descendants and states under services-overview-section or introduce approved variants. Preserve intentional shared foundation; supply complete component CSS after approval.

**Acceptance check:** Test both pages together, touch/pointer, zoom, long content, reduced motion and unchanged homepage typography/margins.

### CSS-06 — Medium — Card and icon sizes have ineffective responsive overrides

**Existing implementation / source:** .services-section .service-card important280px [css/additional.css:513](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:513), important270px [css/additional.css:678](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:678), important260px [css/additional.css:700](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:700); later ordinary250px/230px [css/additional.css:2243](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2243), [css/additional.css:2387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2387); final mobile auto/min220px [css/additional.css:2811](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2811). Ordinary42px icon [css/additional.css:2407](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2407) versus important44px [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555). Page741 [wordpress/pages/my-front-page.html:72](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:72).

**Root cause:** Importance wins before source order. Final mobile important declarations do win; intermediate ordinary size changes do not.

**Affected components / consequences:** Local card sizes are fixed280px desktop,270px tablet, auto/min220px mobile. Icon42px rule would still lose after typo correction.

**Recommendation (not implemented):** Agree final content-resilient sizing and consolidate each breakpoint; remove only proven superseded declarations.

**Acceptance check:** Inspect min/max/height/flex-basis and icon dimensions at supported widths, 200% zoom and long copy.

### CSS-07 — Medium — FAQ and CTA lack some section hooks

**Existing implementation / source:** Page741 outer FAQ Group [wordpress/pages/my-front-page.html:299](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:299) and intro paragraphs/H2 L302–L311 lack faq-section/eyebrow/title/description; CSS [css/additional.css:1423](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1423), [css/additional.css:1474](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1474), [css/additional.css:1486](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1486), [css/additional.css:1497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1497), [css/additional.css:2992](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2992). CTA inner Group [wordpress/pages/my-front-page.html:372](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:372) lacks contact-cta-container from [css/additional.css:1996](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1996).

**Root cause:** The generic blocks do not carry class names expected by custom outer/intro rules.

**Affected components / consequences:** FAQ outer padding and intro typography do not apply through these selectors; CTA 900px inner max-width does not apply. Core/theme styles may already supply acceptable layout. Inner FAQ classes and Details structure match.

**Recommendation (not implemented):** Review intended widths/gutters then add only required hooks to current blocks. Preserve Details structure and intended backgrounds.

**Acceptance check:** Check section gutters, intro typography, CTA width, summary keyboard focus and mobile stacking.

### CSS-08 — Medium — Services hero tablet image ratio is superseded

**Existing implementation / source:** Page556 image [wordpress/pages/services.html:24](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:24); .services-hero-image img base [css/additional.css:3309](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3309), tablet4/5 [css/additional.css:3358](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3358), later base5/4/15% position/9px radius [css/additional.css:3468](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3468), mobile16/9/25% [css/additional.css:3483](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3483).

**Root cause:** Equal specificity and importance make the later unconditional crop win over tablet crop.

**Affected components / consequences:** Effective desktop/tablet ratio5:4, mobile16:9; tablet4:5 never wins locally. Wrapper radius12px differs from image9px; visual impact requires inspection.

**Recommendation (not implemented):** Confirm focal point/ratio, then consolidate crop per breakpoint in the full component.

**Acceptance check:** Verify actual image subject and corners at desktop/tablet/mobile; preserve reduced-motion zoom suppression.

### CSS-09 — Medium — Some small-screen rules lose to later broader queries

**Existing implementation / source:** .how-we-work-step .how-we-work-number/title ≤380 rules [css/additional.css:1383](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1383), [css/additional.css:1387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1387) versus ≤767 rules [css/additional.css:2952](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2952), [css/additional.css:2965](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2965); .faq-contact-box15px [css/additional.css:1807](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1807) versus16px [css/additional.css:3010](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3010). Page741 [wordpress/pages/my-front-page.html:255](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:255), [wordpress/pages/my-front-page.html:314](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:314).

**Root cause:** A narrower media query has no extra specificity; later equal-specificity rules win while both apply.

**Affected components / consequences:** At ≤380 number/title use25/17px rather than24/16px; contact box padding16px rather than15px. Other small refinements are restored in the later small block.

**Recommendation (not implemented):** Group base/tablet/mobile/small overrides per component and restore approved narrow-width values after broader queries.

**Acceptance check:** Check320/375/380/381/767px and no abrupt wrapping/spacing regressions.

### CSS-10 — Medium — Full-width breakout and body clipping need runtime measurement

**Existing implementation / source:** .hero-section.alignfull/.about-section.alignfull/.services-section.alignfull100vw and negative margins [css/additional.css:125](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:125); mobile body overflow-x:hidden [css/additional.css:2683](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2683); max-width100% guard [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688). Matching roots page 741 [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1), [wordpress/pages/my-front-page.html:27](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:27), [wordpress/pages/my-front-page.html:55](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:55).

**Root cause:** Breakout depends on Sydney containing widths/gutters and scrollbar math. The mobile .section max-width guard has lower specificity than .section.alignfull.

**Affected components / consequences:** Potential horizontal overflow or clipped focus/content; hidden body overflow can mask the cause. No actual overflow is demonstrated by static markup.

**Recommendation (not implemented):** Measure first, then use one verified Sydney-compatible full-width strategy. Do not simply remove clipping without understanding the layout.

**Acceptance check:** Measure document scrollWidth/clientWidth and focused elements at mobile, tablet, desktop and scrollbar conditions.

### CSS-11 — Medium — Desktop services inner spacing relies on external layout

**Existing implementation / source:** Page741 two service-column Columns containing two card Groups each [wordpress/pages/my-front-page.html:70](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:70)–L136. CSS gap-only desktop/tablet rules [css/additional.css:2234](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2234), [css/additional.css:2238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2238); explicit display:grid only in final mobile [css/additional.css:2796](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2796), [css/additional.css:2802](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2802).

**Root cause:** Gap does not create a formatting context; inner columns may rely on core block-gap margins rather than flex/grid.

**Affected components / consequences:** Desktop vertical spacing and outer gap ownership require core/generated styles. This is an identified dependency, not proof of broken columns.

**Recommendation (not implemented):** Inspect computed display and block-gap owners, then add scoped explicit layout only if needed; preserve working core spacing.

**Acceptance check:** Compare two cards per column at desktop/tablet and single-column source order/14px gaps on mobile.

### CSS-12 — Medium — Service CTA markup lacks destinations

**Existing implementation / source:** Homepage .service-card-link paragraphs [wordpress/pages/my-front-page.html:84](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:84), L100,L118,L134 have no anchor; CSS link rules [css/additional.css:643](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:643) do not match. Services .service-card-link .wp-block-button__link [css/additional.css:3724](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3724) matches anchors without href: [wordpress/pages/services.html:85](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:85), L127,L169,L211.

**Root cause:** CSS styling does not provide link semantics or destinations.

**Affected components / consequences:** Eight service CTA labels/buttons do not provide normal navigation in the saved content. Runtime JavaScript could change this but none is supplied.

**Recommendation (not implemented):** After confirming destinations, obtain approval for Gutenberg content edits to real links. Do not invent slugs or try to repair navigation with CSS.

**Acceptance check:** Verify href, keyboard focus/activation and actual destination for all eight CTAs.

### CSS-13 — Low — Repeated rules and important declarations complicate maintenance

**Existing implementation / source:** 425 qualified rules,226 distinct individual selectors,121 repeated selectors,344 important declarations. .center-mobile [css/additional.css:2418](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2418), [css/additional.css:2565](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2565); repeated reduced-motion cards [css/additional.css:3907](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3907), [css/additional.css:3927](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3927).

**Root cause:** Base, responsive and final correction layers are interleaved. Cross-media repetition is often legitimate; duplicate selectors alone are not defects.

**Affected components / consequences:** Harder to trace effective values; no evidence of significant runtime slowdown.

**Recommendation (not implemented):** First remove exact redundant same-context declarations; consolidate complete components only after recording effective cascade and external dependencies.

**Acceptance check:** Compare computed values before/after at all supported widths and reduced motion.

### CSS-14 — Low — Brand tokens, typography and inline formatting vary

**Existing implementation / source:** :root background#F4F6F8 and Inter [css/additional.css:28](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:28) versus AGENTS brand#F5F7FA/Manrope700 headings. .about-title [css/additional.css:340](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:340) and .who-we-serve-title [css/additional.css:751](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:751) use Inter; .services-hero-title [css/additional.css:3191](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3191) and .service-card-title [css/additional.css:3649](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3649) use Manrope. Page556 nested code eyebrow [wordpress/pages/services.html:36](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:36) and code CTA [wordpress/pages/services.html:85](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:85).

**Root cause:** Hardcoded values and semantic child code elements can override wrapper typography. Font loading is external.

**Affected components / consequences:** Potential cross-page font/color inconsistency or monospace code styling; exact rendering not verified. About inline background already matches the brand despite the token difference.

**Recommendation (not implemented):** Agree intentional exceptions and property ownership; verify font loading and accidental code formatting before scoped changes. Avoid broad code or global heading resets.

**Acceptance check:** Inspect computed fonts/colors and compare all heading/CTA variants on both custom pages.

### CSS-15 — Low — Reduced-motion transition removal leaves hover movement states

**Existing implementation / source:** CTA transition:all [css/additional.css:2045](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2045), [css/additional.css:2071](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2071); hover translateY(-2px) [css/additional.css:2063](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2063), [css/additional.css:2089](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2089); motion rules [css/additional.css:2157](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2157), [css/additional.css:3106](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3106). FAQ button translateY(-1px) [css/additional.css:1574](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1574) remains after transition:none [css/additional.css:1821](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1821). Page741 [wordpress/pages/my-front-page.html:324](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:324), L386.

**Root cause:** Removing a transition does not remove the transformed end state; transition:all also covers future property changes.

**Affected components / consequences:** Reduced-motion users may see instantaneous position changes. This alone does not prove a standards violation.

**Recommendation (not implemented):** Use explicit transitioned properties and suppress movement under reduced motion if that is the desired behavior. Preserve focus visibility.

**Acceptance check:** Check normal/reduced motion with pointer and keyboard; no movement where suppressed.

### CSS-16 — Low — Utility names and external scope need usage verification

**Existing implementation / source:** .zindex10 [css/additional.css:1953](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1953) only sets overflow:visible; stretch-left/right [css/additional.css:1962](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1962) assume1140px container. .main-page-title [css/additional.css:2577](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2577) and submenu rules [css/additional.css:2431](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2431) target theme DOM.

**Root cause:** Names and fixed assumptions do not fully document behavior; templates/runtime DOM are not in page exports.

**Affected components / consequences:** Future maintenance could assume nonexistent stacking behavior or incorrectly remove live theme styles.

**Recommendation (not implemented):** Document actual template/plugin uses before renaming/deleting; scope stretch utilities to verified containers.

**Acceptance check:** Inspect header/footer/menu/form and stacking context/gutters. No deletion solely for export absence.

## Mapping all 85 Additional CSS Class tokens

Every row exists in Gutenberg attributes. Source lines are opening block comments; paths encode ordered nesting. CSS lines identify all selector candidates mentioning that token. Structural matching uses saved element hierarchy, ignoring interaction state activation and media activation; pseudo-elements count originating elements. Dynamic output remains unresolved. A static match does not establish computed styling completeness.

| Class | Gutenberg page / block path / type / source | CSS exists? | Match / completeness |
|---|---|---|---|
| `.service-icon` | 741 `3.2.1.1.1` `athemes-blocks/icon` [wordpress/pages/my-front-page.html:73](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:73); 741 `3.2.1.2.1` `athemes-blocks/icon` [wordpress/pages/my-front-page.html:89](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:89); 741 `3.2.2.1.1` `athemes-blocks/icon` [wordpress/pages/my-front-page.html:107](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:107); 741 `3.2.2.2.1` `athemes-blocks/icon` [wordpress/pages/my-front-page.html:123](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:123) | No exact-token selector | Wrong literal token; plugin output dynamic. CSS-01. |
| `about-content` | 741 `2.1.1` `column` [wordpress/pages/my-front-page.html:29](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:29) | Yes: L315, L2315 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-description` | 741 `2.1.1.3` `paragraph` [wordpress/pages/my-front-page.html:38](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:38); 741 `2.1.1.4` `paragraph` [wordpress/pages/my-front-page.html:42](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:42) | Yes: L354, L2214, L2333, L2763 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-description-secondary` | 741 `2.1.1.4` `paragraph` [wordpress/pages/my-front-page.html:42](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:42) | Yes: L367, L2339, L2763 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-eyebrow` | 741 `2.1.1.1` `paragraph` [wordpress/pages/my-front-page.html:30](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:30) | Yes: L325, L2321, L2754 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-image` | 741 `2.1.2.1` `image` [wordpress/pages/my-front-page.html:48](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:48) | Yes: L380, L387, L2343 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-image-column` | 741 `2.1.2` `column` [wordpress/pages/my-front-page.html:47](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:47) | Yes: L373, L2315 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-layout` | 741 `2.1` `columns` [wordpress/pages/my-front-page.html:28](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:28) | Yes: L286, L304, L2205, L2307, L2750 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-section` | 741 `2` `group` [wordpress/pages/my-front-page.html:27](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:27) | Yes: L119, L125, L275, L286, L304, L315, L325, L340, L354, L367, L373, L380, L387, L2201, L2205, L2209, L2214, L2303, L2307, L2315, L2321, L2327, L2333, L2339, L2343, L2688, L2746, L2750, L2754, L2758, L2763, L3078 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `about-title` | 741 `2.1.1.2` `heading` [wordpress/pages/my-front-page.html:34](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:34) | Yes: L340, L2209, L2327, L2758 | Saved structural candidate exists; inline/preset overrides require review. CSS-04. |
| `contact-cta-buttons` | 741 `7.1.4` `buttons` [wordpress/pages/my-front-page.html:385](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:385) | Yes: L2036, L2137, L3045 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-description` | 741 `7.1.3` `paragraph` [wordpress/pages/my-front-page.html:381](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:381) | Yes: L2025, L2131, L3040 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-eyebrow` | 741 `7.1.1` `paragraph` [wordpress/pages/my-front-page.html:373](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:373) | Yes: L2001, L2119 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-primary` | 741 `7.1.4.1` `button` [wordpress/pages/my-front-page.html:386](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:386) | Yes: L2045, L2063, L2143, L2148 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-secondary` | 741 `7.1.4.2` `button` [wordpress/pages/my-front-page.html:390](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:390) | Yes: L2071, L2089, L2143, L2148 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-section` | 741 `7` `group` [wordpress/pages/my-front-page.html:371](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:371) | Yes: L1988, L2097, L2104, L2115, L2158, L2688, L3031, L3107 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `contact-cta-title` | 741 `7.1.2` `heading` [wordpress/pages/my-front-page.html:377](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:377) | Yes: L2013, L2108, L2124, L3035, L3084 | Saved structural candidate exists; base coverage; container/motion review CSS-07/15. |
| `faq-contact-box` | 741 `6.1.1.4` `group` [wordpress/pages/my-front-page.html:314](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:314) | Yes: L1512, L1717, L1762, L1807, L3010 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-contact-button` | 741 `6.1.1.4.3.1` `button` [wordpress/pages/my-front-page.html:324](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:324) | Yes: L1546, L1550, L1574, L1823 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-contact-description` | 741 `6.1.1.4.2` `paragraph` [wordpress/pages/my-front-page.html:319](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:319) | Yes: L1533 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-contact-title` | 741 `6.1.1.4.1` `heading` [wordpress/pages/my-front-page.html:315](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:315) | Yes: L1523, L1767 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-intro-column` | 741 `6.1.1` `column` [wordpress/pages/my-front-page.html:301](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:301) | Yes: L1469 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-item` | 741 `6.1.2.1` `details` [wordpress/pages/my-front-page.html:332](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:332); 741 `6.1.2.2` `details` [wordpress/pages/my-front-page.html:338](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:338); 741 `6.1.2.3` `details` [wordpress/pages/my-front-page.html:344](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:344); 741 `6.1.2.4` `details` [wordpress/pages/my-front-page.html:350](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:350); 741 `6.1.2.5` `details` [wordpress/pages/my-front-page.html:356](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:356); 741 `6.1.2.6` `details` [wordpress/pages/my-front-page.html:362](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:362) | Yes: L1596, L1611, L1633, L1637, L1644, L1668, L1675, L1691, L1721, L1771, L1777, L1783, L1811, L1823, L3015, L3022, L3107 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-layout` | 741 `6.1` `columns` [wordpress/pages/my-front-page.html:300](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:300) | Yes: L1444, L1456, L1708, L1740, L2996 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `faq-questions-column` | 741 `6.1.2` `column` [wordpress/pages/my-front-page.html:331](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:331) | Yes: L1585 | Saved structural candidate exists; inner coverage; outer/intro hooks missing CSS-07. |
| `hero-content` | 1244 `1.4.1.1` `group` [wordpress/pages/__trashed.html:16](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/__trashed.html:16) | Yes: L166, L207, L223, L2181, L2186, L2192, L2273, L2278, L2285, L2704, L2717, L2726, L3073 | Scoped selector fails: only on trashed page without hero-section ancestor. |
| `hero-section` | 741 `1` `cover` [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1) | Yes: L119, L125, L150, L166, L192, L207, L223, L238, L248, L2176, L2181, L2186, L2192, L2268, L2273, L2278, L2285, L2291, L2296, L2614, L2619, L2626, L2632, L2637, L2641, L2645, L2651, L2655, L2660, L2666, L2688, L2699, L2704, L2710, L2717, L2726, L2734, L2738, L3068, L3073 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `hero-video-overlay` | 741 `1` `cover` [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1); 1244 `1` `cover` [wordpress/pages/__trashed.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/__trashed.html:1) | Yes: L177 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `how-we-work-container` | 741 `5.1` `group` [wordpress/pages/my-front-page.html:238](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:238) | No exact-token selector | No local rule; explicit CSS exclusion; saved settings/core styles may suffice. Not proved incomplete. |
| `how-we-work-eyebrow` | 741 `5.1.1.1` `paragraph` [wordpress/pages/my-front-page.html:240](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:240) | Yes: L1124, L2915 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-header` | 741 `5.1.1` `group` [wordpress/pages/my-front-page.html:239](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:239) | Yes: L1117, L1255, L2911 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-number` | 741 `5.1.2.1.1` `paragraph` [wordpress/pages/my-front-page.html:255](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:255); 741 `5.1.2.2.1` `paragraph` [wordpress/pages/my-front-page.html:269](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:269); 741 `5.1.2.3.1` `paragraph` [wordpress/pages/my-front-page.html:283](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:283) | Yes: L1200, L1267, L1320, L1383, L2952 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-section` | 741 `5` `group` [wordpress/pages/my-front-page.html:237](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:237) | No exact-token selector | No local rule; explicit CSS exclusion; saved settings/core styles may suffice. Not proved incomplete. |
| `how-we-work-step` | 741 `5.1.2.1` `column` [wordpress/pages/my-front-page.html:254](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:254); 741 `5.1.2.2` `column` [wordpress/pages/my-front-page.html:268](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:268); 741 `5.1.2.3` `column` [wordpress/pages/my-front-page.html:282](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:282) | Yes: L1182, L1191, L1263, L1302, L1320, L1338, L1353, L1368, L1378, L1383, L1387, L1391, L1401, L1837, L2939, L2952, L2965, L2975, L2985, L3091 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-step-description` | 741 `5.1.2.1.3` `paragraph` [wordpress/pages/my-front-page.html:263](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:263); 741 `5.1.2.2.3` `paragraph` [wordpress/pages/my-front-page.html:277](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:277); 741 `5.1.2.3.3` `paragraph` [wordpress/pages/my-front-page.html:291](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:291) | Yes: L1237, L1276, L1353, L1391, L2975 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-step-title` | 741 `5.1.2.1.2` `heading` [wordpress/pages/my-front-page.html:259](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:259); 741 `5.1.2.2.2` `heading` [wordpress/pages/my-front-page.html:273](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:273); 741 `5.1.2.3.2` `heading` [wordpress/pages/my-front-page.html:287](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:287) | Yes: L1222, L1272, L1338, L1387, L2965 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-steps` | 741 `5.1.2` `columns` [wordpress/pages/my-front-page.html:253](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:253) | Yes: L1159, L1169, L1293, L1401, L1837, L2932 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `how-we-work-title` | 741 `5.1.1.2` `heading` [wordpress/pages/my-front-page.html:244](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:244) | Yes: L1135, L1259, L2920, L3084 | Saved structural candidate exists; base coverage; small-screen cascade CSS-09. |
| `is-style-default` | 1244 `1.4.1.1.1` `paragraph` [wordpress/pages/__trashed.html:17](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/__trashed.html:17); 1244 `1.4.1.1.2` `heading` [wordpress/pages/__trashed.html:21](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/__trashed.html:21) | No exact-token selector | No local rule; default-style token on trashed page. |
| `service-card` | 556 `2.1.2.1` `column` [wordpress/pages/services.html:48](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:48); 556 `2.1.2.2` `column` [wordpress/pages/services.html:90](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:90); 556 `2.1.2.3` `column` [wordpress/pages/services.html:132](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:132); 556 `2.1.2.4` `column` [wordpress/pages/services.html:174](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:174); 741 `3.2.1.1` `group` [wordpress/pages/my-front-page.html:72](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:72); 741 `3.2.1.2` `group` [wordpress/pages/my-front-page.html:88](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:88); 741 `3.2.2.1` `group` [wordpress/pages/my-front-page.html:106](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:106); 741 `3.2.2.2` `group` [wordpress/pages/my-front-page.html:122](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:122) | Yes: L513, L548, L555, L582, L661, L678, L700, L2243, L2387, L2596, L2811, L3107, L3116, L3576, L3595, L3625, L3836, L3909, L3915, L3928, L3934 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-category` | 556 `2.1.2.1.2` `paragraph` [wordpress/pages/services.html:53](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:53); 556 `2.1.2.2.2` `paragraph` [wordpress/pages/services.html:95](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:95); 556 `2.1.2.3.2` `paragraph` [wordpress/pages/services.html:137](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:137); 556 `2.1.2.4.2` `paragraph` [wordpress/pages/services.html:179](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:179) | Yes: L3634, L3783, L3844 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-description` | 556 `2.1.2.1.4` `paragraph` [wordpress/pages/services.html:61](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:61); 556 `2.1.2.2.4` `paragraph` [wordpress/pages/services.html:103](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:103); 556 `2.1.2.3.4` `paragraph` [wordpress/pages/services.html:145](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:145); 556 `2.1.2.4.4` `paragraph` [wordpress/pages/services.html:187](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:187); 741 `3.2.1.1.3` `paragraph` [wordpress/pages/my-front-page.html:79](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:79); 741 `3.2.1.2.3` `paragraph` [wordpress/pages/my-front-page.html:95](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:95); 741 `3.2.2.1.3` `paragraph` [wordpress/pages/my-front-page.html:113](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:113); 741 `3.2.2.2.3` `paragraph` [wordpress/pages/my-front-page.html:129](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:129) | Yes: L615, L714, L2402, L2826, L3664, L3788, L3854 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-features` | 556 `2.1.2.1.5` `list` [wordpress/pages/services.html:65](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:65); 556 `2.1.2.2.5` `list` [wordpress/pages/services.html:107](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:107); 556 `2.1.2.3.5` `list` [wordpress/pages/services.html:149](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:149); 556 `2.1.2.4.5` `list` [wordpress/pages/services.html:191](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:191) | Yes: L3679, L3693, L3699, L3710, L3794, L3860, L3867 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-image` | 556 `2.1.2.1.1` `image` [wordpress/pages/services.html:49](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:49); 556 `2.1.2.2.1` `image` [wordpress/pages/services.html:91](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:91); 556 `2.1.2.3.1` `image` [wordpress/pages/services.html:133](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:133); 556 `2.1.2.4.1` `image` [wordpress/pages/services.html:175](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:175) | Yes: L3606, L3615, L3625, L3840, L3909, L3915, L3928 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-link` | 556 `2.1.2.1.6` `buttons` [wordpress/pages/services.html:83](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:83); 556 `2.1.2.2.6` `buttons` [wordpress/pages/services.html:125](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:125); 556 `2.1.2.3.6` `buttons` [wordpress/pages/services.html:167](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:167); 556 `2.1.2.4.6` `buttons` [wordpress/pages/services.html:209](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:209); 741 `3.2.1.1.4` `paragraph` [wordpress/pages/my-front-page.html:83](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:83); 741 `3.2.1.2.4` `paragraph` [wordpress/pages/my-front-page.html:99](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:99); 741 `3.2.2.1.4` `paragraph` [wordpress/pages/my-front-page.html:117](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:117); 741 `3.2.2.2.4` `paragraph` [wordpress/pages/my-front-page.html:133](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:133) | Yes: L631, L643, L652, L2831, L3719, L3724, L3754, L3799, L3871, L3875, L3909, L3928, L3934 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-card-title` | 556 `2.1.2.1.3` `heading` [wordpress/pages/services.html:57](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:57); 556 `2.1.2.2.3` `heading` [wordpress/pages/services.html:99](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:99); 556 `2.1.2.3.3` `heading` [wordpress/pages/services.html:141](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:141); 556 `2.1.2.4.3` `heading` [wordpress/pages/services.html:183](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:183); 741 `3.2.1.1.2` `heading` [wordpress/pages/my-front-page.html:75](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:75); 741 `3.2.1.2.2` `heading` [wordpress/pages/my-front-page.html:91](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:91); 741 `3.2.2.1.2` `heading` [wordpress/pages/my-front-page.html:109](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:109); 741 `3.2.2.2.2` `heading` [wordpress/pages/my-front-page.html:125](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:125) | Yes: L599, L688, L710, L2252, L2398, L2821, L3649, L3779, L3788, L3848, L3897 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `service-column` | 741 `3.2.1` `column` [wordpress/pages/my-front-page.html:71](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:71); 741 `3.2.2` `column` [wordpress/pages/my-front-page.html:105](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:105) | Yes: L2238, L2379, L2802 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-eyebrow` | 741 `3.1.1` `paragraph` [wordpress/pages/my-front-page.html:57](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:57) | Yes: L456, L2780 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-grid` | 741 `3.2` `columns` [wordpress/pages/my-front-page.html:70](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:70) | Yes: L2234, L2238, L2374, L2379, L2796, L2802 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-header` | 741 `3.1` `group` [wordpress/pages/my-front-page.html:56](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:56) | Yes: L447, L2230, L2358, L2776 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-container` | 556 `1.1.1.1` `group` [wordpress/pages/services.html:4](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:4) | Yes: L3168, L3386 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-content` | 556 `1.1.1` `column` [wordpress/pages/services.html:3](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:3) | Yes: L3163 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-description` | 556 `1.1.1.1.3` `paragraph` [wordpress/pages/services.html:13](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:13) | Yes: L3209, L3350, L3404 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-eyebrow` | 556 `1.1.1.1.1` `paragraph` [wordpress/pages/services.html:5](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:5) | Yes: L3177, L3390 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-image` | 556 `1.1.2.1` `image` [wordpress/pages/services.html:24](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:24) | Yes: L3299, L3309, L3324, L3358, L3422, L3450, L3459, L3468, L3483 | Saved structural candidate exists; crop conflict CSS-08. |
| `services-hero-image-column` | 556 `1.1.2` `column` [wordpress/pages/services.html:23](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:23) | Yes: L3288 | Saved structural candidate exists; crop conflict CSS-08. |
| `services-hero-layout` | 556 `1.1` `columns` [wordpress/pages/services.html:2](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:2) | Yes: L3141, L3154, L3339, L3374, L3381, L3441 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-secondary` | 556 `1.1.1.1.4` `paragraph` [wordpress/pages/services.html:17](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:17) | Yes: L3223, L3354, L3410 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-section` | 556 `1` `group` [wordpress/pages/services.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:1) | Yes: L3132, L3335, L3370, L3433 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-hero-title` | 556 `1.1.1.1.2` `heading` [wordpress/pages/services.html:9](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:9) | Yes: L3191, L3344, L3395, L3437 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-intro` | 741 `3.1.3` `paragraph` [wordpress/pages/my-front-page.html:65](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:65) | Yes: L486, L2367, L2791 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-container` | 556 `2.1` `group` [wordpress/pages/services.html:32](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:32) | Yes: L3505, L3771 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-description` | 556 `2.1.1.3` `paragraph` [wordpress/pages/services.html:42](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:42) | Yes: L3541, L3826 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-eyebrow` | 556 `2.1.1.1` `paragraph` [wordpress/pages/services.html:34](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:34) | Yes: L3521 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-grid` | 556 `2.1.2` `columns` [wordpress/pages/services.html:47](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:47) | Yes: L3555, L3564, L3775, L3831 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-header` | 556 `2.1.1` `group` [wordpress/pages/services.html:33](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:33) | Yes: L3516, L3816 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-section` | 556 `2` `group` [wordpress/pages/services.html:31](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:31) | Yes: L3500, L3767, L3812, L3888 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-overview-title` | 556 `2.1.1.2` `heading` [wordpress/pages/services.html:38](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:38) | Yes: L3531, L3820, L3893 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `services-section` | 741 `3` `group` [wordpress/pages/my-front-page.html:55](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:55) | Yes: L119, L125, L435, L447, L456, L471, L486, L513, L548, L555, L582, L599, L615, L631, L643, L652, L661, L678, L688, L700, L710, L714, L2222, L2226, L2230, L2234, L2238, L2243, L2252, L2354, L2358, L2362, L2367, L2374, L2379, L2387, L2398, L2402, L2407, L2596, L2688, L2772, L2776, L2780, L2785, L2791, L2796, L2802, L2811, L2821, L2826, L2831, L3078, L3107, L3116 | Saved structural candidate exists; card overlap/inline settings/CTA semantics review. CSS-04/05/06/12. |
| `services-title` | 741 `3.1.2` `heading` [wordpress/pages/my-front-page.html:61](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:61) | Yes: L471, L2226, L2362, L2785 | Saved structural candidate exists; no specific missing rule demonstrated; verify runtime cascade. |
| `syd-contact` | 553 `3.1.1` `column` [wordpress/pages/contact-2.html:118](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/contact-2.html:118) | Yes: L1894 | Wrapper matches; descendant form selector requires runtime WPForms DOM. |
| `who-we-serve-card` | 741 `4.2.1` `column` [wordpress/pages/my-front-page.html:161](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:161) | Yes: L805, L814, L839, L850, L891, L954, L971, L1009, L1026, L1041, L1854, L1865, L1877, L1881, L2862, L3107, L3116 | Partial: generic/inner rules match; outer/direct-child chains fail. CSS-02. |
| `who-we-serve-card-description` | 741 `4.2.1.1.2.2` `paragraph` [wordpress/pages/my-front-page.html:174](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:174); 741 `4.2.1.2.2.2` `paragraph` [wordpress/pages/my-front-page.html:192](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:192); 741 `4.2.1.3.2.2` `paragraph` [wordpress/pages/my-front-page.html:210](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:210); 741 `4.2.1.4.2.2` `paragraph` [wordpress/pages/my-front-page.html:228](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:228) | Yes: L929, L1036, L2904 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-card-inner` | 741 `4.2.1.1` `columns` [wordpress/pages/my-front-page.html:162](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:162); 741 `4.2.1.2` `columns` [wordpress/pages/my-front-page.html:180](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:180); 741 `4.2.1.3` `columns` [wordpress/pages/my-front-page.html:198](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:198); 741 `4.2.1.4` `columns` [wordpress/pages/my-front-page.html:216](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:216) | Yes: L1049, L1076, L1086, L1094, L2868, L2877, L2892, L3107, L3116 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-card-title` | 741 `4.2.1.1.2.1` `heading` [wordpress/pages/my-front-page.html:170](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:170); 741 `4.2.1.2.2.1` `heading` [wordpress/pages/my-front-page.html:188](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:188); 741 `4.2.1.3.2.1` `heading` [wordpress/pages/my-front-page.html:206](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:206); 741 `4.2.1.4.2.1` `heading` [wordpress/pages/my-front-page.html:224](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:224) | Yes: L917, L967, L1030, L2898 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-content` | 741 `4.2.1.1.2` `column` [wordpress/pages/my-front-page.html:169](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:169); 741 `4.2.1.2.2` `column` [wordpress/pages/my-front-page.html:187](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:187); 741 `4.2.1.3.2` `column` [wordpress/pages/my-front-page.html:205](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:205); 741 `4.2.1.4.2` `column` [wordpress/pages/my-front-page.html:223](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:223) | Yes: L891, L971, L1026, L1865, L2892 | Partial: generic/inner rules match; outer/direct-child chains fail. CSS-02. |
| `who-we-serve-eyebrow` | 741 `4.1.1` `paragraph` [wordpress/pages/my-front-page.html:143](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:143) | Yes: L740, L987, L2841 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-header` | 741 `4.1` `group` [wordpress/pages/my-front-page.html:142](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:142) | Yes: L733, L946, L983, L2837 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-image` | 741 `4.2.1.1.1` `column` [wordpress/pages/my-front-page.html:163](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:163); 741 `4.2.1.2.1` `column` [wordpress/pages/my-front-page.html:181](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:181); 741 `4.2.1.3.1` `column` [wordpress/pages/my-front-page.html:199](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:199); 741 `4.2.1.4.1` `column` [wordpress/pages/my-front-page.html:217](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:217) | Yes: L850, L858, L867, L882, L960, L1016, L1858, L2877, L2883, L3096 | Partial: generic/inner rules match; outer/direct-child chains fail. CSS-02. |
| `who-we-serve-img` | 741 `4.2.1.1.1.1` `image` [wordpress/pages/my-front-page.html:164](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:164); 741 `4.2.1.2.1.1` `image` [wordpress/pages/my-front-page.html:182](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:182); 741 `4.2.1.3.1.1` `image` [wordpress/pages/my-front-page.html:200](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:200); 741 `4.2.1.4.1.1` `image` [wordpress/pages/my-front-page.html:218](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:218) | Yes: L858, L867, L960, L1016, L1858, L2883, L3096 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-intro` | 741 `4.1.4` `paragraph` [wordpress/pages/my-front-page.html:155](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:155) | Yes: L770, L1004, L2857 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-list` | 741 `4.2` `columns` [wordpress/pages/my-front-page.html:160](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:160) | Yes: L787, L794, L805, L814, L839, L954, L1009, L1041, L1854, L2862 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-section` | 741 `4` `group` [wordpress/pages/my-front-page.html:141](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:141) | No exact-token selector | No local rule; explicit CSS exclusion; saved settings/core styles may suffice. Not proved incomplete. |
| `who-we-serve-subtitle` | 741 `4.1.3` `paragraph` [wordpress/pages/my-front-page.html:151](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:151) | Yes: L761, L999, L2852 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |
| `who-we-serve-title` | 741 `4.1.2` `heading` [wordpress/pages/my-front-page.html:147](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:147) | Yes: L751, L950, L992, L1850, L2846, L3084 | Saved structural candidate exists; inner row rules covered; outer chain issue CSS-02. |

## Duplicate selectors — complete inventory

Repetition across media/state/base rules is often necessary. The inventory below does not mark every repetition as redundant.

| Selector | Occurrences | CSS lines |
|---|---:|---|
| `html` | 2 | 48, 2592 |
| `body` | 2 | 52, 2683 |
| `button` | 2 | 68, 75 |
| `.hero-section` | 7 | 119, 150, 2176, 2268, 2688, 2699, 3068 |
| `.about-section` | 7 | 119, 275, 2201, 2303, 2688, 2746, 3078 |
| `.services-section` | 7 | 119, 435, 2222, 2354, 2688, 2772, 3078 |
| `.hero-section .hero-container` | 7 | 166, 2181, 2273, 2614, 2637, 2651, 2704 |
| `.hero-section .hero-content` | 4 | 166, 2181, 2273, 2704 |
| `.hero-section .hero-eyebrow` | 3 | 192, 2291, 2710 |
| `.hero-section .hero-title` | 8 | 207, 2186, 2278, 2619, 2641, 2655, 2717, 3073 |
| `.hero-section .hero-content h1` | 5 | 207, 2186, 2278, 2717, 3073 |
| `.hero-section .hero-description` | 7 | 223, 2192, 2285, 2626, 2645, 2660, 2726 |
| `.hero-section .hero-content > p` | 4 | 223, 2192, 2285, 2726 |
| `.hero-section .hero-actions` | 4 | 238, 2632, 2666, 2734 |
| `.hero-section .hero-button` | 3 | 248, 2296, 2738 |
| `.about-section .about-layout` | 4 | 286, 2205, 2307, 2750 |
| `.about-section .about-content` | 2 | 315, 2315 |
| `.about-section .about-eyebrow` | 3 | 325, 2321, 2754 |
| `.about-section .about-title` | 4 | 340, 2209, 2327, 2758 |
| `.about-section .about-description` | 4 | 354, 2214, 2333, 2763 |
| `.about-section .about-description-secondary` | 3 | 367, 2339, 2763 |
| `.about-section .about-image-column` | 2 | 373, 2315 |
| `.about-section .about-image img` | 2 | 387, 2343 |
| `.services-section .services-header` | 4 | 447, 2230, 2358, 2776 |
| `.services-section .services-eyebrow` | 2 | 456, 2780 |
| `.services-section .services-title` | 4 | 471, 2226, 2362, 2785 |
| `.services-section .services-intro` | 3 | 486, 2367, 2791 |
| `.services-section .service-card` | 8 | 513, 678, 700, 2243, 2387, 2596, 2811, 3107 |
| `.services-section .service-card-title` | 6 | 599, 688, 710, 2252, 2398, 2821 |
| `.services-section .service-card-description` | 4 | 615, 714, 2402, 2826 |
| `.services-section .service-card-link` | 2 | 631, 2831 |
| `.services-section .service-card:hover` | 2 | 661, 3116 |
| `.who-we-serve-header` | 4 | 733, 946, 983, 2837 |
| `.who-we-serve-eyebrow` | 3 | 740, 987, 2841 |
| `.who-we-serve-title` | 6 | 751, 950, 992, 1850, 2846, 3084 |
| `.who-we-serve-subtitle` | 3 | 761, 999, 2852 |
| `.who-we-serve-intro` | 3 | 770, 1004, 2857 |
| `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | 5 | 814, 954, 1009, 1854, 2862 |
| `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` | 2 | 839, 1041 |
| `.who-we-serve-image figure` | 6 | 858, 960, 1016, 1858, 2883, 3096 |
| `.who-we-serve-img` | 6 | 858, 960, 1016, 1858, 2883, 3096 |
| `.who-we-serve-image img` | 6 | 867, 960, 1016, 1858, 2883, 3096 |
| `.who-we-serve-img img` | 6 | 867, 960, 1016, 1858, 2883, 3096 |
| `.who-we-serve-card > .who-we-serve-content` | 4 | 891, 971, 1026, 1865 |
| `.who-we-serve-card-title` | 4 | 917, 967, 1030, 2898 |
| `.who-we-serve-card-description` | 3 | 929, 1036, 2904 |
| `.who-we-serve-card-inner` | 5 | 1049, 1086, 1094, 2868, 3107 |
| `.who-we-serve-card-inner:hover` | 2 | 1076, 3116 |
| `.how-we-work-header` | 3 | 1117, 1255, 2911 |
| `.how-we-work-eyebrow` | 2 | 1124, 2915 |
| `.how-we-work-title` | 4 | 1135, 1259, 2920, 3084 |
| `.how-we-work-intro` | 2 | 1145, 2927 |
| `.how-we-work-steps` | 5 | 1159, 1293, 1401, 1837, 2932 |
| `.how-we-work-step` | 8 | 1182, 1263, 1302, 1378, 1401, 1837, 2939, 3091 |
| `.how-we-work-number` | 2 | 1200, 1267 |
| `.how-we-work-step-title` | 2 | 1222, 1272 |
| `.how-we-work-step-description` | 2 | 1237, 1276 |
| `.how-we-work-step .how-we-work-number` | 3 | 1320, 1383, 2952 |
| `.how-we-work-step .how-we-work-step-title` | 3 | 1338, 1387, 2965 |
| `.how-we-work-step .how-we-work-step-description` | 3 | 1353, 1391, 2975 |
| `.how-we-work-step:last-child` | 2 | 1368, 2985 |
| `.faq-section` | 6 | 1423, 1704, 1734, 1799, 2688, 2992 |
| `.faq-layout` | 4 | 1444, 1708, 1740, 2996 |
| `.faq-eyebrow` | 2 | 1474, 1745 |
| `.faq-title` | 6 | 1486, 1713, 1750, 1803, 3000, 3084 |
| `.faq-description` | 3 | 1497, 1757, 3005 |
| `.faq-contact-box` | 5 | 1512, 1717, 1762, 1807, 3010 |
| `.faq-contact-title` | 2 | 1523, 1767 |
| `.faq-contact-button .wp-block-button__link` | 2 | 1550, 1823 |
| `.faq-item summary` | 5 | 1611, 1721, 1771, 1811, 3015 |
| `.faq-item summary::after` | 4 | 1644, 1777, 1823, 3107 |
| `.faq-item > p` | 3 | 1675, 1783, 3022 |
| `.faq-item > div` | 3 | 1675, 1783, 3022 |
| `.faq-item > .wp-block-paragraph` | 3 | 1675, 1783, 3022 |
| `.who-we-serve-card` | 2 | 1877, 3107 |
| `.who-we-serve-card:hover` | 2 | 1881, 3116 |
| `.footer-widget .widget-title` | 2 | 1927, 3055 |
| `.contact-cta-section` | 5 | 1988, 2104, 2115, 2688, 3031 |
| `.contact-cta-eyebrow` | 2 | 2001, 2119 |
| `.contact-cta-title` | 5 | 2013, 2108, 2124, 3035, 3084 |
| `.contact-cta-description` | 3 | 2025, 2131, 3040 |
| `.contact-cta-buttons` | 3 | 2036, 2137, 3045 |
| `.contact-cta-primary .wp-block-button__link` | 2 | 2045, 2148 |
| `.contact-cta-secondary .wp-block-button__link` | 2 | 2071, 2148 |
| `.contact-cta-section *` | 2 | 2158, 3107 |
| `.services-section .services-grid` | 3 | 2234, 2374, 2796 |
| `.services-section .services-grid > .wp-block-column` | 3 | 2238, 2379, 2802 |
| `.services-section .service-column` | 3 | 2238, 2379, 2802 |
| `.center-mobile` | 2 | 2418, 2565 |
| `#mainnav .menu-item-has-children > a:after` | 2 | 2536, 2551 |
| `.services-hero-section` | 4 | 3132, 3335, 3370, 3433 |
| `.services-hero-layout` | 4 | 3141, 3339, 3374, 3441 |
| `.services-hero-layout > .wp-block-column` | 2 | 3154, 3381 |
| `.services-hero-container` | 2 | 3168, 3386 |
| `.services-hero-eyebrow` | 2 | 3177, 3390 |
| `.services-hero-title` | 4 | 3191, 3344, 3395, 3437 |
| `.services-hero-description` | 3 | 3209, 3350, 3404 |
| `.services-hero-secondary` | 3 | 3223, 3354, 3410 |
| `.services-hero-button .wp-block-button__link` | 3 | 3249, 3416, 3450 |
| `.services-hero-button .wp-block-button__link:hover` | 2 | 3276, 3455 |
| `.services-hero-image img` | 6 | 3309, 3358, 3422, 3450, 3468, 3483 |
| `.services-hero-image:hover img` | 2 | 3324, 3459 |
| `.services-overview-section` | 4 | 3500, 3767, 3812, 3888 |
| `.services-overview-container` | 2 | 3505, 3771 |
| `.services-overview-header` | 2 | 3516, 3816 |
| `.services-overview-title` | 3 | 3531, 3820, 3893 |
| `.services-overview-description` | 2 | 3541, 3826 |
| `.services-overview-grid` | 3 | 3555, 3775, 3831 |
| `.service-card` | 4 | 3576, 3836, 3909, 3928 |
| `.service-card:hover` | 3 | 3595, 3915, 3934 |
| `.service-card-image` | 2 | 3606, 3840 |
| `.service-card-image img` | 3 | 3615, 3909, 3928 |
| `.service-card:hover .service-card-image img` | 2 | 3625, 3915 |
| `.service-card-category` | 3 | 3634, 3783, 3844 |
| `.service-card-title` | 5 | 3649, 3779, 3788, 3848, 3897 |
| `.service-card-description` | 3 | 3664, 3788, 3854 |
| `.service-card-features` | 3 | 3679, 3794, 3860 |
| `.service-card-features li` | 2 | 3693, 3867 |
| `.service-card-link` | 3 | 3719, 3799, 3871 |
| `.service-card-link .wp-block-button__link` | 4 | 3724, 3875, 3909, 3928 |
| `.service-card-link .wp-block-button__link:hover` | 2 | 3754, 3934 |

### Exact duplicate selector-list/context/declaration sequences

- `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` in `(prefers-reduced-motion: reduce)`: L3909, L3928.

## Potentially unused selectors: evidence limits

No selector is approved for deletion. Headers, footers, document elements, template parts, WPForms, icons and unexported pages may supply matches. The five Gutenberg tokens without local selector mentions are `.service-icon`, `is-style-default`, `who-we-serve-section`, `how-we-work-section`, `how-we-work-container`; the last three are explicitly excluded in CSS comments and may rely on block settings. Dynamic icons are not considered unused merely for lacking saved HTML.

### CSS class tokens absent from all saved page HTML

These are unmatched in the saved fragments, not proven unused. Consult full selector inventory for conditions and candidate dependencies.

- `at-block-flex-container` — first CSS mention [css/additional.css:1934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1934).
- `center-mobile` — first CSS mention [css/additional.css:2418](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2418).
- `contact-cta-container` — first CSS mention [css/additional.css:1995](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1995).
- `current-menu-item` — first CSS mention [css/additional.css:2524](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2524).
- `faq-description` — first CSS mention [css/additional.css:1497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1497).
- `faq-eyebrow` — first CSS mention [css/additional.css:1474](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1474).
- `faq-section` — first CSS mention [css/additional.css:1423](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1423).
- `faq-title` — first CSS mention [css/additional.css:1486](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1486).
- `footer-widget` — first CSS mention [css/additional.css:1920](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1920).
- `grecaptcha-badge` — first CSS mention [css/additional.css:1907](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1907).
- `has-background-image-overlay` — first CSS mention [css/additional.css:1934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1934).
- `has-sticky-header` — first CSS mention [css/additional.css:93](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:93).
- `header-search-form` — first CSS mention [css/additional.css:100](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:100).
- `hero-actions` — first CSS mention [css/additional.css:238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:238).
- `hero-button` — first CSS mention [css/additional.css:248](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:248).
- `hero-container` — first CSS mention [css/additional.css:166](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:166).
- `hero-description` — first CSS mention [css/additional.css:223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:223).
- `hero-eyebrow` — first CSS mention [css/additional.css:192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:192).
- `hero-title` — first CSS mention [css/additional.css:207](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:207).
- `home` — first CSS mention [css/additional.css:87](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:87).
- `how-we-work-intro` — first CSS mention [css/additional.css:1145](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1145).
- `is-style-outline` — first CSS mention [css/additional.css:1940](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1940).
- `main-header-menu` — first CSS mention [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434).
- `main-navigation` — first CSS mention [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434).
- `main-page-title` — first CSS mention [css/additional.css:2579](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2579).
- `menu-item-has-children` — first CSS mention [css/additional.css:2536](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2536).
- `row` — first CSS mention [css/additional.css:1913](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1913).
- `s-contact-form` — first CSS mention [css/additional.css:1913](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1913).
- `service-icon` — first CSS mention [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555).
- `services-hero-actions` — first CSS mention [css/additional.css:3237](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3237).
- `services-hero-button` — first CSS mention [css/additional.css:3249](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3249).
- `shfb` — first CSS mention [css/additional.css:100](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:100).
- `shfb-main_header_row` — first CSS mention [css/additional.css:87](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:87).
- `sticky-header-active` — first CSS mention [css/additional.css:93](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:93).
- `stretch-left` — first CSS mention [css/additional.css:1972](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1972).
- `stretch-right` — first CSS mention [css/additional.css:1964](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1964).
- `sub-menu` — first CSS mention [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434).
- `who-we-serve-number` — first CSS mention [css/additional.css:905](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:905).
- `widget-title` — first CSS mention [css/additional.css:1927](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1927).
- `wp-block-paragraph` — first CSS mention [css/additional.css:1675](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1675).
- `wpforms-container-full` — first CSS mention [css/additional.css:1894](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1894).
- `wpforms-form` — first CSS mention [css/additional.css:1894](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1894).
- `zindex10` — first CSS mention [css/additional.css:1953](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1953).

## Complete CSS selector inventory

All 226 individual selectors appear below with every occurrence, media context and complete declaration values. Saved candidate counts come from a static HTMLParser tree, not browser HTML repair, WordPress rendering or computed CSS. Hover/focus states are treated as possible; [open] needs a saved attribute. Pseudo-elements count originating elements. Document root/global selectors can have no fragment match while still applying at runtime. Selector absence cannot prove dead CSS.

### `:root`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:28](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:28); condition `base`; `--baa-navy: #102744`; `--baa-navy-light: #17365D`; `--baa-yellow: #FFCC00`; `--baa-background: #F4F6F8`; `--baa-white: #FFFFFF`; `--baa-text: #172B4D`; `--baa-text-muted: #64748B`; `--baa-border: #E2E8F0`; `--baa-font: "Inter", sans-serif`; `--baa-container: 1140px`; `--baa-radius: 8px`; `--baa-transition: 200ms ease`.

### `html`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:48](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:48); condition `base`; `scroll-behavior: smooth`.
- [css/additional.css:2592](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2592); condition `(prefers-reduced-motion: reduce)`; `scroll-behavior: auto`.

### `body`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:52](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:52); condition `base`; `font-family: var(--baa-font)`; `color: var(--baa-text)`.
- [css/additional.css:2683](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2683); condition `(max-width: 767px)`; `overflow-x: hidden`.

### `*`

Saved structural candidates: page 3: 70, page 401: 132, page 553: 49, page 556: 91, page 741: 197, page 1244: 17.

- [css/additional.css:57](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:57); condition `base`; `box-sizing: border-box`.

### `*::before`

Saved structural candidates: page 3: 70, page 401: 132, page 553: 49, page 556: 91, page 741: 197, page 1244: 17.

- [css/additional.css:57](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:57); condition `base`; `box-sizing: border-box`.

### `*::after`

Saved structural candidates: page 3: 70, page 401: 132, page 553: 49, page 556: 91, page 741: 197, page 1244: 17.

- [css/additional.css:57](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:57); condition `base`; `box-sizing: border-box`.

### `img`

Saved structural candidates: page 401: 3, page 553: 1, page 556: 5, page 741: 5.

- [css/additional.css:63](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:63); condition `base`; `max-width: 100%`; `height: auto`.

### `button`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:68](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:68); condition `base`; `font-family: inherit`.
- [css/additional.css:75](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:75); condition `base`; `letter-spacing: normal`.

### `input`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:68](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:68); condition `base`; `font-family: inherit`.

### `textarea`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:68](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:68); condition `base`; `font-family: inherit`.

### `select`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:68](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:68); condition `base`; `font-family: inherit`.

### `.wp-block-button__link`

Saved structural candidates: page 401: 1, page 556: 4, page 741: 4, page 1244: 1.

- [css/additional.css:75](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:75); condition `base`; `letter-spacing: normal`.

### `.home .shfb-main_header_row`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:87](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:87); condition `base`; `background-color: transparent`.

### `.sticky-header-active .has-sticky-header .shfb-main_header_row`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:93](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:93); condition `base`; `background-color: var(--sydney-global-color-6)`.

### `.shfb .header-search-form`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:100](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:100); condition `base`; `background-color: var(--sydney-global-color-6)`.

### `.hero-section`

Saved structural candidates: page 741: 1.

- [css/additional.css:119](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:119); condition `base`; `box-sizing: border-box`.
- [css/additional.css:150](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:150); condition `base`; `display: flex`; `align-items: center`; `justify-content: flex-start`; `width: 100%`; `min-height: 680px`; `padding: 80px 32px`; `margin: 0`; `overflow: hidden`.
- [css/additional.css:2176](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2176); condition `(max-width: 1024px)`; `min-height: 620px`; `padding: 72px 28px`.
- [css/additional.css:2268](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2268); condition `(max-width: 767px)`; `min-height: 620px`; `padding: 64px 22px`.
- [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688); condition `(max-width: 767px)`; `max-width: 100%`; `box-sizing: border-box`.
- [css/additional.css:2699](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2699); condition `(max-width: 767px)`; `min-height: 580px`; `padding: 64px 22px`.
- [css/additional.css:3068](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3068); condition `(max-width: 380px)`; `padding-left: 18px`; `padding-right: 18px`.

### `.about-section`

Saved structural candidates: page 741: 1.

- [css/additional.css:119](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:119); condition `base`; `box-sizing: border-box`.
- [css/additional.css:275](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:275); condition `base`; `width: 100%`; `background-color: var(--baa-background)`; `padding: 88px 32px`; `margin: 0`.
- [css/additional.css:2201](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2201); condition `(max-width: 1024px)`; `padding: 72px 28px`.
- [css/additional.css:2303](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2303); condition `(max-width: 767px)`; `padding: 52px 22px`.
- [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688); condition `(max-width: 767px)`; `max-width: 100%`; `box-sizing: border-box`.
- [css/additional.css:2746](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2746); condition `(max-width: 767px)`; `padding: 48px 20px`.
- [css/additional.css:3078](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3078); condition `(max-width: 380px)`; `padding-left: 16px`; `padding-right: 16px`.

### `.services-section`

Saved structural candidates: page 741: 1.

- [css/additional.css:119](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:119); condition `base`; `box-sizing: border-box`.
- [css/additional.css:435](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:435); condition `base`; `width: 100%`; `background-color: var(--baa-white)`; `padding: 88px 32px`; `margin: 0`.
- [css/additional.css:2222](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2222); condition `(max-width: 1024px)`; `padding: 72px 28px`.
- [css/additional.css:2354](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2354); condition `(max-width: 767px)`; `padding: 52px 22px`.
- [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688); condition `(max-width: 767px)`; `max-width: 100%`; `box-sizing: border-box`.
- [css/additional.css:2772](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2772); condition `(max-width: 767px)`; `padding: 48px 20px`.
- [css/additional.css:3078](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3078); condition `(max-width: 380px)`; `padding-left: 16px`; `padding-right: 16px`.

### `.hero-section.alignfull`

Saved structural candidates: page 741: 1.

- [css/additional.css:125](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:125); condition `base`; `width: 100vw`; `max-width: 100vw`; `margin-left: calc(50% - 50vw)`; `margin-right: calc(50% - 50vw)`.

### `.about-section.alignfull`

Saved structural candidates: page 741: 1.

- [css/additional.css:125](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:125); condition `base`; `width: 100vw`; `max-width: 100vw`; `margin-left: calc(50% - 50vw)`; `margin-right: calc(50% - 50vw)`.

### `.services-section.alignfull`

Saved structural candidates: page 741: 1.

- [css/additional.css:125](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:125); condition `base`; `width: 100vw`; `max-width: 100vw`; `margin-left: calc(50% - 50vw)`; `margin-right: calc(50% - 50vw)`.

### `.hero-section .hero-container`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:166](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:166); condition `base`; `width: 100%`; `max-width: 680px`; `margin-left: 0`; `margin-right: auto`.
- [css/additional.css:2181](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2181); condition `(max-width: 1024px)`; `max-width: 600px`.
- [css/additional.css:2273](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2273); condition `(max-width: 767px)`; `max-width: 100%`.
- [css/additional.css:2614](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2614); condition `base`; `width: 100%`; `max-width: 640px`.
- [css/additional.css:2637](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2637); condition `(max-width: 1024px)`; `max-width: 560px`.
- [css/additional.css:2651](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2651); condition `(max-width: 767px)`; `max-width: 100%`.
- [css/additional.css:2704](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2704); condition `(max-width: 767px)`; `width: 100%`; `max-width: 100%`.

### `.hero-section .hero-content`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:166](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:166); condition `base`; `width: 100%`; `max-width: 680px`; `margin-left: 0`; `margin-right: auto`.
- [css/additional.css:2181](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2181); condition `(max-width: 1024px)`; `max-width: 600px`.
- [css/additional.css:2273](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2273); condition `(max-width: 767px)`; `max-width: 100%`.
- [css/additional.css:2704](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2704); condition `(max-width: 767px)`; `width: 100%`; `max-width: 100%`.

### `.hero-video-overlay .wp-block-cover__background`

Saved structural candidates: page 741: 1, page 1244: 1.

- [css/additional.css:177](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:177); condition `base`; `background: linear-gradient( 90deg, rgba(16, 39, 68, 0.95) 0%, rgba(16, 39, 68, 0.82) 30%, rgba(16, 39, 68, 0.55) 50%, rgba(16, 39, 68, 0.18) 75%, rgba(16, 39, 68, 0) 100% ) !important`; `opacity: 1 !important`.

### `.hero-section .hero-eyebrow`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:192); condition `base`; `color: var(--baa-yellow)`; `font-family: var(--baa-font)`; `font-size: 13px`; `font-weight: 600`; `line-height: 1.4`; `letter-spacing: 1.5px`; `text-transform: uppercase`; `margin: 0 0 20px`.
- [css/additional.css:2291](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2291); condition `(max-width: 767px)`; `font-size: 12px`; `margin-bottom: 16px`.
- [css/additional.css:2710](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2710); condition `(max-width: 767px)`; `font-size: 11px`; `line-height: 1.5`; `letter-spacing: 1.2px`; `margin-bottom: 14px`.

### `.hero-section .hero-title`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:207](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:207); condition `base`; `color: var(--baa-white)`; `font-family: var(--baa-font)`; `font-size: 56px`; `font-weight: 700`; `line-height: 1.08`; `letter-spacing: -1px`; `max-width: 680px`; `margin: 0 0 22px`.
- [css/additional.css:2186](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2186); condition `(max-width: 1024px)`; `font-size: 46px`; `max-width: 600px`.
- [css/additional.css:2278](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2278); condition `(max-width: 767px)`; `font-size: 36px`; `line-height: 1.15`; `letter-spacing: -0.5px`.
- [css/additional.css:2619](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2619); condition `base`; `max-width: 600px`; `margin-bottom: 22px`; `line-height: 1.12`; `letter-spacing: -0.8px`.
- [css/additional.css:2641](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2641); condition `(max-width: 1024px)`; `max-width: 540px`.
- [css/additional.css:2655](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2655); condition `(max-width: 767px)`; `max-width: 100%`; `margin-bottom: 18px`.
- [css/additional.css:2717](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2717); condition `(max-width: 767px)`; `max-width: 100%`; `font-size: clamp(30px, 8vw, 36px)`; `line-height: 1.15`; `letter-spacing: -0.6px`; `margin-bottom: 18px`.
- [css/additional.css:3073](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3073); condition `(max-width: 380px)`; `font-size: 30px`.

### `.hero-section .hero-content h1`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:207](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:207); condition `base`; `color: var(--baa-white)`; `font-family: var(--baa-font)`; `font-size: 56px`; `font-weight: 700`; `line-height: 1.08`; `letter-spacing: -1px`; `max-width: 680px`; `margin: 0 0 22px`.
- [css/additional.css:2186](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2186); condition `(max-width: 1024px)`; `font-size: 46px`; `max-width: 600px`.
- [css/additional.css:2278](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2278); condition `(max-width: 767px)`; `font-size: 36px`; `line-height: 1.15`; `letter-spacing: -0.5px`.
- [css/additional.css:2717](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2717); condition `(max-width: 767px)`; `max-width: 100%`; `font-size: clamp(30px, 8vw, 36px)`; `line-height: 1.15`; `letter-spacing: -0.6px`; `margin-bottom: 18px`.
- [css/additional.css:3073](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3073); condition `(max-width: 380px)`; `font-size: 30px`.

### `.hero-section .hero-description`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:223); condition `base`; `color: var(--baa-white)`; `font-family: var(--baa-font)`; `font-size: 17px`; `font-weight: 400`; `line-height: 1.7`; `max-width: 650px`; `margin: 0 0 28px`.
- [css/additional.css:2192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2192); condition `(max-width: 1024px)`; `font-size: 16px`; `max-width: 560px`.
- [css/additional.css:2285](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2285); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.65`.
- [css/additional.css:2626](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2626); condition `base`; `max-width: 590px`; `line-height: 1.7`; `margin-bottom: 24px`.
- [css/additional.css:2645](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2645); condition `(max-width: 1024px)`; `max-width: 520px`.
- [css/additional.css:2660](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2660); condition `(max-width: 767px)`; `max-width: 100%`; `line-height: 1.65`; `margin-bottom: 20px`.
- [css/additional.css:2726](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2726); condition `(max-width: 767px)`; `max-width: 100%`; `font-size: 14px`; `line-height: 1.7`; `margin-bottom: 20px`.

### `.hero-section .hero-content > p`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:223); condition `base`; `color: var(--baa-white)`; `font-family: var(--baa-font)`; `font-size: 17px`; `font-weight: 400`; `line-height: 1.7`; `max-width: 650px`; `margin: 0 0 28px`.
- [css/additional.css:2192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2192); condition `(max-width: 1024px)`; `font-size: 16px`; `max-width: 560px`.
- [css/additional.css:2285](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2285); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.65`.
- [css/additional.css:2726](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2726); condition `(max-width: 767px)`; `max-width: 100%`; `font-size: 14px`; `line-height: 1.7`; `margin-bottom: 20px`.

### `.hero-section .hero-actions`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:238); condition `base`; `display: flex`; `flex-wrap: wrap`; `gap: 12px`; `margin: 0`.
- [css/additional.css:2632](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2632); condition `base`; `gap: 14px`.
- [css/additional.css:2666](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2666); condition `(max-width: 767px)`; `gap: 12px`.
- [css/additional.css:2734](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2734); condition `(max-width: 767px)`; `gap: 10px`.

### `.hero-section .hero-button`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:248](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:248); condition `base`; `font-family: var(--baa-font)`; `font-size: 14px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: 1px`.
- [css/additional.css:2296](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2296); condition `(max-width: 767px)`; `font-size: 13px`.
- [css/additional.css:2738](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2738); condition `(max-width: 767px)`; `min-height: 44px`; `font-size: 12px`; `letter-spacing: 0.4px`.

### `.about-section .about-layout`

Saved structural candidates: page 741: 1.

- [css/additional.css:286](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:286); condition `base`; `display: grid`; `grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr)`; `align-items: center`; `gap: 72px`; `width: 100%`; `max-width: var(--baa-container)`; `margin: 0 auto`.
- [css/additional.css:2205](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2205); condition `(max-width: 1024px)`; `gap: 40px`.
- [css/additional.css:2307](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2307); condition `(max-width: 767px)`; `display: grid`; `grid-template-columns: minmax(0, 1fr)`; `gap: 30px`.
- [css/additional.css:2750](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2750); condition `(max-width: 767px)`; `gap: 24px`.

### `.about-section .about-layout > .wp-block-column`

Saved structural candidates: page 741: 2.

- [css/additional.css:304](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:304); condition `base`; `width: auto`; `min-width: 0`; `flex-basis: auto`; `margin: 0`.

### `.about-section .about-content`

Saved structural candidates: page 741: 1.

- [css/additional.css:315](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:315); condition `base`; `display: flex`; `flex-direction: column`; `justify-content: center`; `min-width: 0`.
- [css/additional.css:2315](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2315); condition `(max-width: 767px)`; `width: 100%`; `min-width: 0`.

### `.about-section .about-eyebrow`

Saved structural candidates: page 741: 1.

- [css/additional.css:325](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:325); condition `base`; `color: var(--baa-navy-light)`; `font-family: var(--baa-font)`; `font-size: 12px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: 1.2px`; `text-transform: uppercase`; `margin: 0 0 24px`.
- [css/additional.css:2321](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2321); condition `(max-width: 767px)`; `font-size: 11px`; `margin-bottom: 18px`; `letter-spacing: 1.1px`.
- [css/additional.css:2754](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2754); condition `(max-width: 767px)`; `margin-bottom: 12px`.

### `.about-section .about-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:340](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:340); condition `base`; `color: var(--baa-navy)`; `font-family: var(--baa-font)`; `font-size: 38px`; `font-weight: 700`; `line-height: 1.15`; `letter-spacing: -0.8px`; `margin: 0`.
- [css/additional.css:2209](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2209); condition `(max-width: 1024px)`; `font-size: 34px`; `line-height: 1.18`.
- [css/additional.css:2327](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2327); condition `(max-width: 767px)`; `font-size: 30px`; `line-height: 1.2`; `letter-spacing: -0.5px`.
- [css/additional.css:2758](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2758); condition `(max-width: 767px)`; `font-size: 28px`; `line-height: 1.22`.

### `.about-section .about-description`

Saved structural candidates: page 741: 2.

- [css/additional.css:354](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:354); condition `base`; `color: var(--baa-text)`; `font-family: var(--baa-font)`; `font-size: 16px`; `font-weight: 400`; `line-height: 1.6`; `margin: 20px 0 0`.
- [css/additional.css:2214](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2214); condition `(max-width: 1024px)`; `font-size: 16px`; `line-height: 1.6`.
- [css/additional.css:2333](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2333); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.65`; `margin-top: 18px`.
- [css/additional.css:2763](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2763); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`; `margin-top: 14px`.

### `.about-section .about-description-secondary`

Saved structural candidates: page 741: 1.

- [css/additional.css:367](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:367); condition `base`; `margin-top: 24px`.
- [css/additional.css:2339](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2339); condition `(max-width: 767px)`; `margin-top: 18px`.
- [css/additional.css:2763](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2763); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`; `margin-top: 14px`.

### `.about-section .about-image-column`

Saved structural candidates: page 741: 1.

- [css/additional.css:373](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:373); condition `base`; `width: 100%`; `min-width: 0`.
- [css/additional.css:2315](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2315); condition `(max-width: 767px)`; `width: 100%`; `min-width: 0`.

### `.about-section .about-image`

Saved structural candidates: page 741: 1.

- [css/additional.css:380](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:380); condition `base`; `width: 100%`; `margin: 0`.

### `.about-section .about-image img`

Saved structural candidates: page 741: 1.

- [css/additional.css:387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:387); condition `base`; `display: block`; `width: 100%`; `height: auto`; `aspect-ratio: 3 / 2`; `object-fit: cover`; `border-radius: 5px`.
- [css/additional.css:2343](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2343); condition `(max-width: 767px)`; `width: 100%`; `aspect-ratio: 3 / 2`; `object-fit: cover`; `border-radius: 5px`.

### `.services-section .services-header`

Saved structural candidates: page 741: 1.

- [css/additional.css:447](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:447); condition `base`; `width: 100%`; `max-width: var(--baa-container)`; `margin: 0 auto 40px`.
- [css/additional.css:2230](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2230); condition `(max-width: 1024px)`; `margin-bottom: 32px`.
- [css/additional.css:2358](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2358); condition `(max-width: 767px)`; `margin-bottom: 28px`.
- [css/additional.css:2776](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2776); condition `(max-width: 767px)`; `margin-bottom: 24px`.

### `.services-section .services-eyebrow`

Saved structural candidates: page 741: 1.

- [css/additional.css:456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:456); condition `base`; `color: #B58A00`; `font-family: var(--baa-font)`; `font-size: 13px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: 1.5px`; `text-transform: uppercase`; `margin: 0 0 12px`.
- [css/additional.css:2780](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2780); condition `(max-width: 767px)`; `font-size: 11px`; `margin-bottom: 10px`.

### `.services-section .services-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:471](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:471); condition `base`; `color: var(--baa-navy)`; `font-family: var(--baa-font)`; `font-size: 38px`; `font-weight: 700`; `line-height: 1.2`; `max-width: 760px`; `margin: 0 0 16px`.
- [css/additional.css:2226](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2226); condition `(max-width: 1024px)`; `font-size: 34px`.
- [css/additional.css:2362](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2362); condition `(max-width: 767px)`; `font-size: 30px`; `line-height: 1.2`.
- [css/additional.css:2785](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2785); condition `(max-width: 767px)`; `font-size: 28px`; `line-height: 1.25`; `margin-bottom: 12px`.

### `.services-section .services-intro`

Saved structural candidates: page 741: 1.

- [css/additional.css:486](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:486); condition `base`; `color: var(--baa-text-muted)`; `font-family: var(--baa-font)`; `font-size: 16px`; `font-weight: 400`; `line-height: 1.7`; `max-width: 720px`; `margin: 0`.
- [css/additional.css:2367](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2367); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.65`.
- [css/additional.css:2791](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2791); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`.

### `.services-section .service-card`

Saved structural candidates: page 741: 4.

- [css/additional.css:513](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:513); condition `base`; `display: flex !important`; `flex-direction: column !important`; `align-items: center !important`; `justify-content: center !important`; `width: 100% !important`; `height: 280px !important`; `min-height: 280px !important`; `max-height: 280px !important`; `flex: 0 0 280px !important`; `box-sizing: border-box !important`; `padding: 24px 28px !important`; `gap: 10px`; `text-align: center !important`; `background: #FFFFFF`; `border: 1px solid #E2E8F0`; `border-radius: 8px`; `box-shadow: 0 1px 3px rgba(16, 39, 68, 0.04)`; `transition: transform 200ms ease, border-color 200ms ease, box-shadow 200ms ease`.
- [css/additional.css:678](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:678); condition `(max-width: 1024px)`; `height: 270px !important`; `min-height: 270px !important`; `max-height: 270px !important`; `flex-basis: 270px !important`; `padding: 22px !important`.
- [css/additional.css:700](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:700); condition `(max-width: 767px)`; `height: 260px !important`; `min-height: 260px !important`; `max-height: 260px !important`; `flex-basis: 260px !important`; `padding: 22px 20px !important`.
- [css/additional.css:2243](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2243); condition `(max-width: 1024px)`; `height: 250px`; `min-height: 250px`; `flex-basis: 250px`; `padding: 22px`.
- [css/additional.css:2387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2387); condition `(max-width: 767px)`; `width: 100%`; `height: 230px`; `min-height: 230px`; `flex-basis: 230px`; `padding: 22px 20px`.
- [css/additional.css:2596](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2596); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:2811](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2811); condition `(max-width: 767px)`; `width: 100% !important`; `min-height: 220px !important`; `height: auto !important`; `max-height: none !important`; `flex: initial !important`; `padding: 22px 18px !important`; `gap: 9px`.
- [css/additional.css:3107](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3107); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.

### `.services-section .service-card > *`

Saved structural candidates: page 741: 12.

- [css/additional.css:548](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:548); condition `base`; `margin-block: 0 !important`; `text-align: center !important`.

### `.services-section .service-card .service-icon`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555); condition `base`; `display: flex !important`; `align-items: center !important`; `justify-content: center !important`; `width: 44px !important`; `height: 44px !important`; `min-width: 44px !important`; `min-height: 44px !important`; `flex: 0 0 44px !important`; `padding: 0 !important`; `margin: 0 auto !important`; `background: #FFCC00 !important`; `color: #102744 !important`; `border: none !important`; `border-radius: 50% !important`; `outline: none !important`; `box-shadow: none !important`.

### `.services-section .service-card .service-icon svg`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:582](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:582); condition `base`; `display: block !important`; `width: 20px !important`; `height: 20px !important`; `margin: 0 !important`; `padding: 0 !important`; `background: transparent !important`; `border: none !important`; `outline: none !important`; `box-shadow: none !important`.

### `.services-section .service-card-title`

Saved structural candidates: page 741: 4.

- [css/additional.css:599](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:599); condition `base`; `width: 100% !important`; `color: #102744 !important`; `font-family: 'Inter', sans-serif`; `font-size: 21px !important`; `font-weight: 700 !important`; `line-height: 1.3 !important`; `margin: 0 !important`; `text-align: center !important`.
- [css/additional.css:688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:688); condition `(max-width: 1024px)`; `font-size: 19px !important`.
- [css/additional.css:710](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:710); condition `(max-width: 767px)`; `font-size: 19px !important`.
- [css/additional.css:2252](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2252); condition `(max-width: 1024px)`; `font-size: 19px`.
- [css/additional.css:2398](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2398); condition `(max-width: 767px)`; `font-size: 19px`.
- [css/additional.css:2821](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2821); condition `(max-width: 767px)`; `font-size: 18px !important`; `line-height: 1.35 !important`.

### `.services-section .service-card-description`

Saved structural candidates: page 741: 4.

- [css/additional.css:615](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:615); condition `base`; `width: 100% !important`; `color: #64748B !important`; `font-family: 'Inter', sans-serif`; `font-size: 15px !important`; `font-weight: 400 !important`; `line-height: 1.6 !important`; `margin: 0 !important`; `text-align: center !important`.
- [css/additional.css:714](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:714); condition `(max-width: 767px)`; `font-size: 15px !important`.
- [css/additional.css:2402](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2402); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.6`.
- [css/additional.css:2826](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2826); condition `(max-width: 767px)`; `font-size: 14px !important`; `line-height: 1.65 !important`.

### `.services-section .service-card-link`

Saved structural candidates: page 741: 4.

- [css/additional.css:631](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:631); condition `base`; `width: 100% !important`; `font-family: 'Inter', sans-serif`; `font-size: 13px !important`; `font-weight: 700 !important`; `line-height: 1.5 !important`; `margin: 0 !important`; `text-align: center !important`.
- [css/additional.css:2831](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2831); condition `(max-width: 767px)`; `font-size: 12px !important`.

### `.services-section .service-card-link a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:643](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:643); condition `base`; `display: inline-block`; `color: #102744 !important`; `text-decoration: none`; `transition: color 200ms ease`.

### `.services-section .service-card-link a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:652](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:652); condition `base`; `color: #B58A00 !important`; `text-decoration: underline`.

### `.services-section .service-card:hover`

Saved structural candidates: page 741: 4.

- [css/additional.css:661](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:661); condition `(hover: hover) and (pointer: fine)`; `transform: translateY(-4px)`; `border-color: #FFCC00`; `box-shadow: 0 10px 24px rgba(16, 39, 68, 0.09)`.
- [css/additional.css:3116](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3116); condition `(prefers-reduced-motion: reduce)`; `transform: none !important`.

### `.who-we-serve-header`

Saved structural candidates: page 741: 1.

- [css/additional.css:733](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:733); condition `base`; `width: 100%`; `max-width: 1140px`; `margin: 0 auto 38px`; `text-align: left`.
- [css/additional.css:946](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:946); condition `(max-width: 1024px)`; `margin-bottom: 32px`.
- [css/additional.css:983](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:983); condition `(max-width: 767px)`; `margin-bottom: 26px`.
- [css/additional.css:2837](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2837); condition `(max-width: 767px)`; `margin-bottom: 22px`.

### `.who-we-serve-eyebrow`

Saved structural candidates: page 741: 1.

- [css/additional.css:740](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:740); condition `base`; `margin: 0 0 12px`; `color: #B58B00`; `font-family: 'Inter', sans-serif`; `font-size: 12px`; `font-weight: 700`; `line-height: 1.5`; `letter-spacing: 1.4px`; `text-transform: uppercase`.
- [css/additional.css:987](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:987); condition `(max-width: 767px)`; `margin-bottom: 9px`; `font-size: 11px`.
- [css/additional.css:2841](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2841); condition `(max-width: 767px)`; `font-size: 11px`; `margin-bottom: 9px`.

### `.who-we-serve-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:751](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:751); condition `base`; `margin: 0 0 12px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 36px`; `font-weight: 700`; `line-height: 1.25`; `letter-spacing: -0.7px`.
- [css/additional.css:950](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:950); condition `(max-width: 1024px)`; `font-size: 32px`.
- [css/additional.css:992](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:992); condition `(max-width: 767px)`; `margin-bottom: 10px`; `font-size: 27px`; `line-height: 1.3`; `letter-spacing: -0.4px`.
- [css/additional.css:1850](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1850); condition `(max-width: 380px)`; `font-size: 25px`.
- [css/additional.css:2846](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2846); condition `(max-width: 767px)`; `font-size: 27px`; `line-height: 1.28`; `margin-bottom: 10px`.
- [css/additional.css:3084](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3084); condition `(max-width: 380px)`; `font-size: 25px`.

### `.who-we-serve-subtitle`

Saved structural candidates: page 741: 1.

- [css/additional.css:761](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:761); condition `base`; `margin: 0 0 12px`; `color: #17365D`; `font-family: 'Inter', sans-serif`; `font-size: 16px`; `font-weight: 500`; `line-height: 1.65`.
- [css/additional.css:999](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:999); condition `(max-width: 767px)`; `font-size: 15px`; `line-height: 1.6`.
- [css/additional.css:2852](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2852); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.65`.

### `.who-we-serve-intro`

Saved structural candidates: page 741: 1.

- [css/additional.css:770](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:770); condition `base`; `max-width: 1000px`; `margin: 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1004](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1004); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.75`.
- [css/additional.css:2857](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2857); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.75`.

### `.who-we-serve-list`

Saved structural candidates: page 741: 1.

- [css/additional.css:787](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:787); condition `base`; `display: block !important`; `width: 100%`; `max-width: 1140px`; `margin: 0 auto !important`.

### `.who-we-serve-list > .wp-block-column`

Saved structural candidates: page 741: 1.

- [css/additional.css:794](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:794); condition `base`; `display: block`; `flex-basis: 100% !important`; `width: 100% !important`; `max-width: 100%`; `min-width: 0`; `margin: 0 !important`.

### `.who-we-serve-list > .wp-block-column > .who-we-serve-card:not(:last-child)`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:805](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:805); condition `base`; `margin-bottom: 18px !important`.

### `.who-we-serve-list > .wp-block-column > .who-we-serve-card`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:814](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:814); condition `base`; `display: grid !important`; `grid-template-columns: minmax(0, 32%) minmax(0, 1fr)`; `align-items: center`; `column-gap: 28px`; `width: 100%`; `min-width: 0`; `padding: 16px`; `box-sizing: border-box`; `background-color: #FFFFFF`; `border: 1px solid #E2E8F0`; `border-radius: 8px`; `box-shadow: 0 2px 8px rgba(16, 39, 68, 0.035)`; `transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease`.
- [css/additional.css:954](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:954); condition `(max-width: 1024px)`; `grid-template-columns: minmax(0, 34%) minmax(0, 1fr)`; `column-gap: 22px`; `padding: 14px`.
- [css/additional.css:1009](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1009); condition `(max-width: 767px)`; `grid-template-columns: minmax(0, 1fr)`; `gap: 0`; `padding: 12px`; `margin-bottom: 16px !important`.
- [css/additional.css:1854](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1854); condition `(max-width: 380px)`; `padding: 10px`.
- [css/additional.css:2862](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2862); condition `(max-width: 767px)`; `display: block !important`; `padding: 8px !important`; `margin-bottom: 14px !important`.

### `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:839](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:839); condition `base`; `border-color: rgba(255, 204, 0, 0.7)`; `box-shadow: 0 8px 22px rgba(16, 39, 68, 0.065)`; `transform: translateY(-2px)`.
- [css/additional.css:1041](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1041); condition `(max-width: 767px)`; `transform: none`.

### `.who-we-serve-card > .who-we-serve-image`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:850](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:850); condition `base`; `width: 100%`; `min-width: 0`; `margin: 0 !important`; `overflow: hidden`; `border-radius: 5px`.

### `.who-we-serve-image figure`

Saved structural candidates: page 741: 4.

- [css/additional.css:858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:858); condition `base`; `display: block`; `width: 100%`; `height: 190px`; `margin: 0 !important`; `overflow: hidden`.
- [css/additional.css:960](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:960); condition `(max-width: 1024px)`; `height: 180px`.
- [css/additional.css:1016](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1016); condition `(max-width: 767px)`; `width: 100%`; `height: 190px`.
- [css/additional.css:1858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1858); condition `(max-width: 380px)`; `height: 170px`.
- [css/additional.css:2883](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2883); condition `(max-width: 767px)`; `width: 100%`; `height: 180px`; `object-fit: cover`.
- [css/additional.css:3096](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3096); condition `(max-width: 380px)`; `height: 165px`.

### `.who-we-serve-img`

Saved structural candidates: page 741: 4.

- [css/additional.css:858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:858); condition `base`; `display: block`; `width: 100%`; `height: 190px`; `margin: 0 !important`; `overflow: hidden`.
- [css/additional.css:960](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:960); condition `(max-width: 1024px)`; `height: 180px`.
- [css/additional.css:1016](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1016); condition `(max-width: 767px)`; `width: 100%`; `height: 190px`.
- [css/additional.css:1858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1858); condition `(max-width: 380px)`; `height: 170px`.
- [css/additional.css:2883](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2883); condition `(max-width: 767px)`; `width: 100%`; `height: 180px`; `object-fit: cover`.
- [css/additional.css:3096](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3096); condition `(max-width: 380px)`; `height: 165px`.

### `.who-we-serve-image img`

Saved structural candidates: page 741: 4.

- [css/additional.css:867](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:867); condition `base`; `display: block`; `width: 100%`; `height: 190px`; `max-width: 100%`; `object-fit: cover`; `object-position: center`; `border-radius: 5px`.
- [css/additional.css:960](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:960); condition `(max-width: 1024px)`; `height: 180px`.
- [css/additional.css:1016](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1016); condition `(max-width: 767px)`; `width: 100%`; `height: 190px`.
- [css/additional.css:1858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1858); condition `(max-width: 380px)`; `height: 170px`.
- [css/additional.css:2883](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2883); condition `(max-width: 767px)`; `width: 100%`; `height: 180px`; `object-fit: cover`.
- [css/additional.css:3096](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3096); condition `(max-width: 380px)`; `height: 165px`.

### `.who-we-serve-img img`

Saved structural candidates: page 741: 4.

- [css/additional.css:867](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:867); condition `base`; `display: block`; `width: 100%`; `height: 190px`; `max-width: 100%`; `object-fit: cover`; `object-position: center`; `border-radius: 5px`.
- [css/additional.css:960](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:960); condition `(max-width: 1024px)`; `height: 180px`.
- [css/additional.css:1016](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1016); condition `(max-width: 767px)`; `width: 100%`; `height: 190px`.
- [css/additional.css:1858](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1858); condition `(max-width: 380px)`; `height: 170px`.
- [css/additional.css:2883](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2883); condition `(max-width: 767px)`; `width: 100%`; `height: 180px`; `object-fit: cover`.
- [css/additional.css:3096](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3096); condition `(max-width: 380px)`; `height: 165px`.

### `.who-we-serve-image .wp-block-image`

Saved structural candidates: page 741: 4.

- [css/additional.css:882](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:882); condition `base`; `margin: 0 !important`.

### `.who-we-serve-card > .who-we-serve-content`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:891](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:891); condition `base`; `display: flex`; `flex-direction: column`; `justify-content: center`; `align-self: stretch`; `width: 100%`; `min-width: 0`; `padding: 12px 20px 12px 0`; `box-sizing: border-box`.
- [css/additional.css:971](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:971); condition `(max-width: 1024px)`; `padding-right: 10px`.
- [css/additional.css:1026](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1026); condition `(max-width: 767px)`; `padding: 17px 5px 5px`.
- [css/additional.css:1865](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1865); condition `(max-width: 380px)`; `padding-top: 15px`.

### `.who-we-serve-number`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:905](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:905); condition `base`; `margin: 0 0 8px`; `color: #B58B00`; `font-family: 'Inter', sans-serif`; `font-size: 12px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: 1px`.

### `.who-we-serve-card-title`

Saved structural candidates: page 741: 4.

- [css/additional.css:917](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:917); condition `base`; `margin: 0 0 10px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 23px`; `font-weight: 700`; `line-height: 1.35`; `letter-spacing: -0.35px`.
- [css/additional.css:967](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:967); condition `(max-width: 1024px)`; `font-size: 21px`.
- [css/additional.css:1030](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1030); condition `(max-width: 767px)`; `margin-bottom: 8px`; `font-size: 20px`; `line-height: 1.35`.
- [css/additional.css:2898](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2898); condition `(max-width: 767px)`; `font-size: 18px`; `line-height: 1.35`; `margin-bottom: 7px`.

### `.who-we-serve-card-description`

Saved structural candidates: page 741: 4.

- [css/additional.css:929](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:929); condition `base`; `margin: 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`; `max-width: 680px`.
- [css/additional.css:1036](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1036); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`.
- [css/additional.css:2904](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2904); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.7`.

### `.who-we-serve-card-inner`

Saved structural candidates: page 741: 4.

- [css/additional.css:1049](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1049); condition `base`; `display: grid !important`; `grid-template-columns: minmax(0, 32%) minmax(0, 1fr)`; `align-items: center`; `column-gap: 28px`; `width: calc(100% - 12px)`; `margin: 6px !important`; `padding: 18px`; `box-sizing: border-box`; `background: #F8FAFC`; `border: 1px solid #E8EDF3`; `border-radius: 8px`; `box-shadow: 0 2px 6px rgba(16, 39, 68, 0.025)`; `transition: background-color 220ms ease, border-color 220ms ease, box-shadow 220ms ease`.
- [css/additional.css:1086](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1086); condition `(max-width: 1024px)`; `column-gap: 20px`; `padding: 14px`.
- [css/additional.css:1094](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1094); condition `(max-width: 767px)`; `grid-template-columns: minmax(0, 1fr)`; `gap: 0`; `width: 100%`; `margin: 0 !important`; `padding: 12px`.
- [css/additional.css:2868](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2868); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr) !important`; `gap: 0 !important`; `width: 100% !important`; `margin: 0 !important`; `padding: 10px !important`.
- [css/additional.css:3107](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3107); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.

### `.who-we-serve-card-inner:hover`

Saved structural candidates: page 741: 4.

- [css/additional.css:1076](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1076); condition `(hover: hover) and (pointer: fine)`; `background: #FFFFFF`; `border-color: rgba(255, 204, 0, 0.75)`; `box-shadow: 0 6px 18px rgba(16, 39, 68, 0.07)`.
- [css/additional.css:3116](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3116); condition `(prefers-reduced-motion: reduce)`; `transform: none !important`.

### `.how-we-work-header`

Saved structural candidates: page 741: 1.

- [css/additional.css:1117](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1117); condition `base`; `width: 100%`; `max-width: 760px`; `margin: 0 0 48px`; `text-align: left`.
- [css/additional.css:1255](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1255); condition `(max-width: 1024px)`; `margin-bottom: 38px`.
- [css/additional.css:2911](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2911); condition `(max-width: 767px)`; `margin-bottom: 24px`.

### `.how-we-work-eyebrow`

Saved structural candidates: page 741: 1.

- [css/additional.css:1124](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1124); condition `base`; `margin: 0 0 12px`; `color: #B58B00`; `font-family: 'Inter', sans-serif`; `font-size: 12px`; `font-weight: 700`; `line-height: 1.5`; `letter-spacing: 1.4px`; `text-transform: uppercase`.
- [css/additional.css:2915](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2915); condition `(max-width: 767px)`; `font-size: 11px`; `margin-bottom: 10px`.

### `.how-we-work-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:1135](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1135); condition `base`; `margin: 0 0 14px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 36px`; `font-weight: 700`; `line-height: 1.25`; `letter-spacing: -0.7px`.
- [css/additional.css:1259](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1259); condition `(max-width: 1024px)`; `font-size: 32px`.
- [css/additional.css:2920](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2920); condition `(max-width: 767px)`; `font-size: 27px`; `line-height: 1.28`; `letter-spacing: -0.4px`; `margin-bottom: 12px`.
- [css/additional.css:3084](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3084); condition `(max-width: 380px)`; `font-size: 25px`.

### `.how-we-work-intro`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1145](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1145); condition `base`; `margin: 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 15px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:2927](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2927); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`.

### `.how-we-work-steps`

Saved structural candidates: page 741: 1.

- [css/additional.css:1159](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1159); condition `base`; `display: grid !important`; `grid-template-columns: repeat(3, minmax(0, 1fr))`; `align-items: stretch`; `gap: 0`; `width: 100%`; `margin: 0 !important`.
- [css/additional.css:1293](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1293); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr) !important`; `gap: 0 !important`; `width: 100%`; `margin: 28px 0 0 !important`.
- [css/additional.css:1401](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1401); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.
- [css/additional.css:1837](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1837); condition `(prefers-reduced-motion: reduce)`; `scroll-behavior: auto`.
- [css/additional.css:2932](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2932); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr) !important`; `gap: 0 !important`; `margin-top: 24px !important`.

### `.how-we-work-steps > .wp-block-column`

Saved structural candidates: page 741: 3.

- [css/additional.css:1169](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1169); condition `base`; `width: auto !important`; `min-width: 0`; `max-width: 100%`; `flex-basis: auto !important`; `margin: 0 !important`.

### `.how-we-work-step`

Saved structural candidates: page 741: 3.

- [css/additional.css:1182](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1182); condition `base`; `position: relative`; `min-width: 0`; `padding: 0 24px`; `box-sizing: border-box`.
- [css/additional.css:1263](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1263); condition `(max-width: 1024px)`; `padding: 0 18px`.
- [css/additional.css:1302](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1302); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: 48px minmax(0, 1fr)`; `grid-template-rows: auto auto`; `column-gap: 14px`; `row-gap: 5px`; `width: 100%`; `min-width: 0`; `padding: 20px 0 !important`; `margin: 0 !important`; `border: 0 !important`; `border-bottom: 1px solid #DCE4ED !important`; `box-sizing: border-box`.
- [css/additional.css:1378](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1378); condition `(max-width: 380px)`; `grid-template-columns: 44px minmax(0, 1fr)`; `column-gap: 12px`.
- [css/additional.css:1401](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1401); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.
- [css/additional.css:1837](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1837); condition `(prefers-reduced-motion: reduce)`; `scroll-behavior: auto`.
- [css/additional.css:2939](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2939); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: 48px minmax(0, 1fr)`; `grid-template-rows: auto auto`; `column-gap: 14px`; `row-gap: 5px`; `padding: 18px 0 !important`; `margin: 0 !important`; `border: 0 !important`; `border-bottom: 1px solid #DCE4ED !important`; `box-sizing: border-box`.
- [css/additional.css:3091](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3091); condition `(max-width: 380px)`; `grid-template-columns: 44px minmax(0, 1fr)`; `column-gap: 11px`.

### `.how-we-work-step:not(:first-child)`

Saved structural candidates: page 741: 2.

- [css/additional.css:1191](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1191); condition `base`; `border-left: 1px solid #E2E8F0`.

### `.how-we-work-number`

Saved structural candidates: page 741: 3.

- [css/additional.css:1200](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1200); condition `base`; `display: block`; `width: 100%`; `margin: 0 0 22px`; `padding: 0 0 18px`; `color: #B58B00`; `border-bottom: 2px solid #E2E8F0`; `font-family: 'Inter', sans-serif`; `font-size: 36px`; `font-weight: 700`; `line-height: 1.2`; `letter-spacing: -1px`.
- [css/additional.css:1267](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1267); condition `(max-width: 1024px)`; `font-size: 32px`; `margin-bottom: 18px`.

### `.how-we-work-step-title`

Saved structural candidates: page 741: 3.

- [css/additional.css:1222](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1222); condition `base`; `margin: 0 0 12px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 21px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: -0.3px`.
- [css/additional.css:1272](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1272); condition `(max-width: 1024px)`; `font-size: 19px`.

### `.how-we-work-step-description`

Saved structural candidates: page 741: 3.

- [css/additional.css:1237](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1237); condition `base`; `max-width: 300px`; `margin: 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1276](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1276); condition `(max-width: 1024px)`; `font-size: 14px`.

### `.how-we-work-step .how-we-work-number`

Saved structural candidates: page 741: 3.

- [css/additional.css:1320](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1320); condition `(max-width: 767px)`; `grid-column: 1`; `grid-row: 1 / 3`; `align-self: start`; `margin: 0 !important`; `padding: 0 !important`; `border: none !important`; `color: #B58B00`; `font-size: 25px`; `font-weight: 700`; `line-height: 1.3`; `letter-spacing: -0.5px`.
- [css/additional.css:1383](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1383); condition `(max-width: 380px)`; `font-size: 24px`.
- [css/additional.css:2952](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2952); condition `(max-width: 767px)`; `grid-column: 1`; `grid-row: 1 / 3`; `align-self: start`; `margin: 0 !important`; `padding: 0 !important`; `border: none !important`; `color: #B58B00`; `font-size: 25px`; `font-weight: 700`; `line-height: 1.3`.

### `.how-we-work-step .how-we-work-step-title`

Saved structural candidates: page 741: 3.

- [css/additional.css:1338](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1338); condition `(max-width: 767px)`; `grid-column: 2`; `grid-row: 1`; `margin: 0 !important`; `padding: 0 !important`; `color: #172B4D`; `font-size: 17px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: -0.2px`.
- [css/additional.css:1387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1387); condition `(max-width: 380px)`; `font-size: 16px`.
- [css/additional.css:2965](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2965); condition `(max-width: 767px)`; `grid-column: 2`; `grid-row: 1`; `margin: 0 !important`; `padding: 0 !important`; `color: #172B4D`; `font-size: 17px`; `line-height: 1.4`.

### `.how-we-work-step .how-we-work-step-description`

Saved structural candidates: page 741: 3.

- [css/additional.css:1353](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1353); condition `(max-width: 767px)`; `grid-column: 2`; `grid-row: 2`; `max-width: 100%`; `margin: 0 !important`; `padding: 0 !important`; `color: #64748B`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.65`.
- [css/additional.css:1391](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1391); condition `(max-width: 380px)`; `font-size: 14px`.
- [css/additional.css:2975](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2975); condition `(max-width: 767px)`; `grid-column: 2`; `grid-row: 2`; `max-width: 100%`; `margin: 0 !important`; `padding: 0 !important`; `font-size: 14px`; `line-height: 1.65`.

### `.how-we-work-step:last-child`

Saved structural candidates: page 741: 1.

- [css/additional.css:1368](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1368); condition `(max-width: 767px)`; `border-bottom: none !important`; `padding-bottom: 20px !important`.
- [css/additional.css:2985](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2985); condition `(max-width: 767px)`; `border-bottom: none !important`; `padding-bottom: 18px !important`.

### `.faq-section`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1423](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1423); condition `base`; `width: 100%`; `padding: 80px 24px`; `background: #F5F7FA`; `box-sizing: border-box`.
- [css/additional.css:1704](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1704); condition `(max-width: 1024px)`; `padding: 64px 24px`.
- [css/additional.css:1734](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1734); condition `(max-width: 767px)`; `padding: 48px 18px`.
- [css/additional.css:1799](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1799); condition `(max-width: 380px)`; `padding: 40px 14px`.
- [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688); condition `(max-width: 767px)`; `max-width: 100%`; `box-sizing: border-box`.
- [css/additional.css:2992](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2992); condition `(max-width: 767px)`; `padding: 44px 20px`.

### `.faq-section.alignfull`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1430](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1430); condition `base`; `width: 100%`; `max-width: none`; `margin-left: 0`; `margin-right: 0`.

### `.faq-layout`

Saved structural candidates: page 741: 1.

- [css/additional.css:1444](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1444); condition `base`; `display: grid !important`; `grid-template-columns: minmax(0, 38%) minmax(0, 1fr)`; `align-items: start`; `gap: 64px`; `width: 100%`; `max-width: 1140px`; `margin: 0 auto !important`; `box-sizing: border-box`.
- [css/additional.css:1708](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1708); condition `(max-width: 1024px)`; `grid-template-columns: minmax(0, 38%) minmax(0, 1fr)`; `gap: 36px`.
- [css/additional.css:1740](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1740); condition `(max-width: 767px)`; `grid-template-columns: minmax(0, 1fr)`; `gap: 32px`.
- [css/additional.css:2996](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2996); condition `(max-width: 767px)`; `gap: 26px`.

### `.faq-layout > .wp-block-column`

Saved structural candidates: page 741: 2.

- [css/additional.css:1456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1456); condition `base`; `width: auto !important`; `min-width: 0`; `max-width: 100%`; `flex-basis: auto !important`; `margin: 0 !important`.

### `.faq-intro-column`

Saved structural candidates: page 741: 1.

- [css/additional.css:1469](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1469); condition `base`; `width: 100%`; `min-width: 0`.

### `.faq-eyebrow`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1474](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1474); condition `base`; `margin: 0 0 12px`; `color: #B58B00`; `font-family: 'Inter', sans-serif`; `font-size: 12px`; `font-weight: 700`; `line-height: 1.5`; `letter-spacing: 1.4px`; `text-transform: uppercase`.
- [css/additional.css:1745](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1745); condition `(max-width: 767px)`; `font-size: 11px`; `margin-bottom: 10px`.

### `.faq-title`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1486](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1486); condition `base`; `margin: 0 0 16px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 36px`; `font-weight: 700`; `line-height: 1.25`; `letter-spacing: -0.7px`.
- [css/additional.css:1713](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1713); condition `(max-width: 1024px)`; `font-size: 32px`.
- [css/additional.css:1750](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1750); condition `(max-width: 767px)`; `font-size: 27px`; `line-height: 1.3`; `letter-spacing: -0.4px`; `margin-bottom: 12px`.
- [css/additional.css:1803](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1803); condition `(max-width: 380px)`; `font-size: 25px`.
- [css/additional.css:3000](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3000); condition `(max-width: 767px)`; `font-size: 27px`; `line-height: 1.28`.
- [css/additional.css:3084](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3084); condition `(max-width: 380px)`; `font-size: 25px`.

### `.faq-description`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1497); condition `base`; `margin: 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 15px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1757](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1757); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.75`.
- [css/additional.css:3005](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3005); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`.

### `.faq-contact-box`

Saved structural candidates: page 741: 1.

- [css/additional.css:1512](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1512); condition `base`; `margin-top: 30px`; `padding: 22px`; `background: #FFF5CC`; `border: 1px solid rgba(181, 139, 0, 0.12)`; `border-radius: 6px`; `box-sizing: border-box`.
- [css/additional.css:1717](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1717); condition `(max-width: 1024px)`; `padding: 18px`.
- [css/additional.css:1762](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1762); condition `(max-width: 767px)`; `margin-top: 22px`; `padding: 18px`.
- [css/additional.css:1807](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1807); condition `(max-width: 380px)`; `padding: 15px`.
- [css/additional.css:3010](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3010); condition `(max-width: 767px)`; `margin-top: 18px`; `padding: 16px`.

### `.faq-contact-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:1523](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1523); condition `base`; `margin: 0 0 8px`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 18px`; `font-weight: 700`; `line-height: 1.4`.
- [css/additional.css:1767](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1767); condition `(max-width: 767px)`; `font-size: 17px`.

### `.faq-contact-description`

Saved structural candidates: page 741: 1.

- [css/additional.css:1533](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1533); condition `base`; `margin: 0 0 16px`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.7`.

### `.faq-contact-button`

Saved structural candidates: page 741: 1.

- [css/additional.css:1546](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1546); condition `base`; `margin: 0`.

### `.faq-contact-button .wp-block-button__link`

Saved structural candidates: page 741: 1.

- [css/additional.css:1550](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1550); condition `base`; `display: inline-flex`; `align-items: center`; `justify-content: center`; `padding: 12px 20px`; `background: #FFCC00`; `color: #102744`; `border: none`; `border-radius: 3px`; `font-family: 'Inter', sans-serif`; `font-size: 13px`; `font-weight: 700`; `line-height: 1.4`; `text-decoration: none`; `transition: background-color 0.2s ease, transform 0.2s ease`.
- [css/additional.css:1823](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1823); condition `(prefers-reduced-motion: reduce)`; `transition: none`.

### `.faq-contact-button .wp-block-button__link:hover`

Saved structural candidates: page 741: 1.

- [css/additional.css:1574](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1574); condition `base`; `background: #EAB900`; `color: #102744`; `transform: translateY(-1px)`.

### `.faq-questions-column`

Saved structural candidates: page 741: 1.

- [css/additional.css:1585](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1585); condition `base`; `width: 100%`; `min-width: 0`.

### `.faq-item`

Saved structural candidates: page 741: 6.

- [css/additional.css:1596](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1596); condition `base`; `display: block`; `width: 100%`; `margin: 0 !important`; `padding: 0`; `background: transparent`; `border: none`; `border-bottom: 1px solid #E2E8F0`.

### `.faq-item summary`

Saved structural candidates: page 741: 6.

- [css/additional.css:1611](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1611); condition `base`; `display: flex`; `align-items: center`; `justify-content: space-between`; `gap: 18px`; `width: 100%`; `padding: 20px 0`; `color: #17365D`; `font-family: 'Inter', sans-serif`; `font-size: 16px`; `font-weight: 600`; `line-height: 1.5`; `cursor: pointer`; `list-style: none`.
- [css/additional.css:1721](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1721); condition `(max-width: 1024px)`; `font-size: 15px`; `padding: 18px 0`.
- [css/additional.css:1771](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1771); condition `(max-width: 767px)`; `padding: 17px 0`; `font-size: 15px`; `gap: 12px`.
- [css/additional.css:1811](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1811); condition `(max-width: 380px)`; `font-size: 14px`.
- [css/additional.css:3015](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3015); condition `(max-width: 767px)`; `min-height: 48px`; `padding: 15px 0`; `font-size: 14px`; `line-height: 1.5`.

### `.faq-item summary::-webkit-details-marker`

Saved structural candidates: page 741: 6.

- [css/additional.css:1633](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1633); condition `base`; `display: none`.

### `.faq-item summary::marker`

Saved structural candidates: page 741: 6.

- [css/additional.css:1637](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1637); condition `base`; `content: ""`.

### `.faq-item summary::after`

Saved structural candidates: page 741: 6.

- [css/additional.css:1644](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1644); condition `base`; `content: "+"`; `display: flex`; `align-items: center`; `justify-content: center`; `flex-shrink: 0`; `width: 26px`; `height: 26px`; `color: #B58B00`; `font-family: 'Inter', sans-serif`; `font-size: 22px`; `font-weight: 400`; `line-height: 1`; `transition: transform 0.2s ease`.
- [css/additional.css:1777](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1777); condition `(max-width: 767px)`; `width: 24px`; `height: 24px`; `font-size: 21px`.
- [css/additional.css:1823](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1823); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:3107](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3107); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.

### `.faq-item[open] summary::after`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1668](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1668); condition `base`; `content: "−"`.

### `.faq-item > p`

Saved structural candidates: page 741: 6.

- [css/additional.css:1675](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1675); condition `base`; `margin: 0`; `padding: 0 38px 20px 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1783](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1783); condition `(max-width: 767px)`; `padding: 0 30px 17px 0`; `font-size: 14px`; `line-height: 1.75`.
- [css/additional.css:3022](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3022); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.7`.

### `.faq-item > div`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1675](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1675); condition `base`; `margin: 0`; `padding: 0 38px 20px 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1783](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1783); condition `(max-width: 767px)`; `padding: 0 30px 17px 0`; `font-size: 14px`; `line-height: 1.75`.
- [css/additional.css:3022](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3022); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.7`.

### `.faq-item > .wp-block-paragraph`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1675](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1675); condition `base`; `margin: 0`; `padding: 0 38px 20px 0`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.8`.
- [css/additional.css:1783](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1783); condition `(max-width: 767px)`; `padding: 0 30px 17px 0`; `font-size: 14px`; `line-height: 1.75`.
- [css/additional.css:3022](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3022); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.7`.

### `.faq-item summary:focus-visible`

Saved structural candidates: page 741: 6.

- [css/additional.css:1691](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1691); condition `base`; `outline: 2px solid #B58B00`; `outline-offset: 4px`; `border-radius: 2px`.

### `.who-we-serve-card`

Saved structural candidates: page 741: 1.

- [css/additional.css:1877](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1877); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:3107](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3107); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.

### `.who-we-serve-card:hover`

Saved structural candidates: page 741: 1.

- [css/additional.css:1881](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1881); condition `(prefers-reduced-motion: reduce)`; `transform: none`.
- [css/additional.css:3116](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3116); condition `(prefers-reduced-motion: reduce)`; `transform: none !important`.

### `.syd-contact div.wpforms-container-full .wpforms-form button[type="submit"]`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1894](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1894); condition `base`; `display: block`; `width: 100%`; `color: #00102E`; `background: var(--sydney-global-color-1)`; `border: 0`.

### `.grecaptcha-badge`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1907](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1907); condition `base`; `visibility: hidden`.

### `.s-contact-form p`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1913](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1913); condition `base`; `margin-bottom: 40px`.

### `.s-contact-form .row`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1913](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1913); condition `base`; `margin-bottom: 40px`.

### `.footer-widget ul`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1920](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1920); condition `base`; `padding: 0`; `list-style: none`.

### `.footer-widget .widget-title`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1927](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1927); condition `base`; `font-size: 16px`; `text-transform: uppercase`.
- [css/additional.css:3055](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3055); condition `(max-width: 767px)`; `margin-bottom: 12px`.

### `.at-block-flex-container.has-background-image-overlay::before`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1934); condition `base`; `opacity: 0.9`.

### `.is-style-outline a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1940](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1940); condition `base`; `background-color: transparent`.

### `.wp-block-button.is-style-outline a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1946](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1946); condition `base`; `background-color: var(--baa-white)`; `color: #00102E !important`.

### `.zindex10`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1953](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1953); condition `base`; `overflow: visible`.

### `.stretch-right .wp-block-image`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1964](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1964); condition `(min-width: 1199px)`; `margin-right: calc((100vw - 1140px) / -2) !important`; `width: calc( 100% + ((100vw - 1140px) / 2) )`.

### `.stretch-left .wp-block-image`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1972](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1972); condition `(min-width: 1199px)`; `margin-left: calc((100vw - 1140px) / -2)`; `width: calc( 100% + ((100vw - 1140px) / 2) )`.

### `.contact-cta-section`

Saved structural candidates: page 741: 1.

- [css/additional.css:1988](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1988); condition `base`; `background: #F5F7FA`; `padding: 76px 24px`; `color: #172B4D`; `text-align: center`.
- [css/additional.css:2104](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2104); condition `(max-width: 1024px)`; `padding: 64px 24px`.
- [css/additional.css:2115](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2115); condition `(max-width: 767px)`; `padding: 52px 20px`.
- [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688); condition `(max-width: 767px)`; `max-width: 100%`; `box-sizing: border-box`.
- [css/additional.css:3031](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3031); condition `(max-width: 767px)`; `padding: 46px 20px`.

### `.contact-cta-container`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:1995](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1995); condition `base`; `max-width: 900px`; `margin: 0 auto`.

### `.contact-cta-eyebrow`

Saved structural candidates: page 741: 1.

- [css/additional.css:2001](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2001); condition `base`; `color: #A77A00`; `font-family: 'Inter', sans-serif`; `font-size: 13px`; `font-weight: 700`; `line-height: 1.4`; `letter-spacing: 1.6px`; `text-transform: uppercase`; `margin: 0 0 18px`.
- [css/additional.css:2119](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2119); condition `(max-width: 767px)`; `font-size: 12px`; `margin-bottom: 14px`.

### `.contact-cta-title`

Saved structural candidates: page 741: 1.

- [css/additional.css:2013](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2013); condition `base`; `color: #102744`; `font-family: 'Inter', sans-serif`; `font-size: 38px`; `font-weight: 700`; `line-height: 1.25`; `letter-spacing: -0.7px`; `max-width: 760px`; `margin: 0 auto 20px`.
- [css/additional.css:2108](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2108); condition `(max-width: 1024px)`; `font-size: 34px`.
- [css/additional.css:2124](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2124); condition `(max-width: 767px)`; `font-size: 28px`; `line-height: 1.3`; `letter-spacing: -0.4px`; `margin-bottom: 16px`.
- [css/additional.css:3035](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3035); condition `(max-width: 767px)`; `font-size: 27px`; `line-height: 1.3`.
- [css/additional.css:3084](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3084); condition `(max-width: 380px)`; `font-size: 25px`.

### `.contact-cta-description`

Saved structural candidates: page 741: 1.

- [css/additional.css:2025](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2025); condition `base`; `color: #64748B`; `font-family: 'Inter', sans-serif`; `font-size: 16px`; `font-weight: 400`; `line-height: 1.75`; `max-width: 680px`; `margin: 0 auto 32px`.
- [css/additional.css:2131](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2131); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`; `margin-bottom: 26px`.
- [css/additional.css:3040](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3040); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`.

### `.contact-cta-buttons`

Saved structural candidates: page 741: 1.

- [css/additional.css:2036](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2036); condition `base`; `display: flex`; `align-items: center`; `justify-content: center`; `flex-wrap: wrap`; `gap: 14px`.
- [css/additional.css:2137](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2137); condition `(max-width: 767px)`; `flex-direction: column`; `gap: 12px`; `width: 100%`.
- [css/additional.css:3045](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3045); condition `(max-width: 767px)`; `gap: 10px`.

### `.contact-cta-primary .wp-block-button__link`

Saved structural candidates: page 741: 1.

- [css/additional.css:2045](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2045); condition `base`; `display: inline-flex`; `align-items: center`; `justify-content: center`; `min-height: 48px`; `padding: 13px 28px`; `background: #FFCC00`; `color: #102744`; `border: 1px solid #FFCC00`; `border-radius: 6px`; `font-family: 'Inter', sans-serif`; `font-size: 15px`; `font-weight: 700`; `line-height: 1.4`; `text-decoration: none`; `transition: all 0.2s ease`.
- [css/additional.css:2148](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2148); condition `(max-width: 767px)`; `width: 100%`; `min-height: 46px`; `box-sizing: border-box`; `font-size: 14px`.

### `.contact-cta-primary .wp-block-button__link:hover`

Saved structural candidates: page 741: 1.

- [css/additional.css:2063](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2063); condition `base`; `background: #EAB900`; `border-color: #EAB900`; `color: #102744`; `transform: translateY(-2px)`.

### `.contact-cta-secondary .wp-block-button__link`

Saved structural candidates: page 741: 1.

- [css/additional.css:2071](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2071); condition `base`; `display: inline-flex`; `align-items: center`; `justify-content: center`; `min-height: 48px`; `padding: 13px 28px`; `background: transparent`; `color: #102744`; `border: 1px solid #CBD5E1`; `border-radius: 6px`; `font-family: 'Inter', sans-serif`; `font-size: 15px`; `font-weight: 600`; `line-height: 1.4`; `text-decoration: none`; `transition: all 0.2s ease`.
- [css/additional.css:2148](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2148); condition `(max-width: 767px)`; `width: 100%`; `min-height: 46px`; `box-sizing: border-box`; `font-size: 14px`.

### `.contact-cta-secondary .wp-block-button__link:hover`

Saved structural candidates: page 741: 1.

- [css/additional.css:2089](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2089); condition `base`; `background: #102744`; `color: #FFFFFF`; `border-color: #102744`; `transform: translateY(-2px)`.

### `.contact-cta-section a:focus-visible`

Saved structural candidates: page 741: 2.

- [css/additional.css:2097](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2097); condition `base`; `outline: 3px solid #A77A00`; `outline-offset: 4px`.

### `.contact-cta-primary`

Saved structural candidates: page 741: 1.

- [css/additional.css:2143](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2143); condition `(max-width: 767px)`; `width: 100%`.

### `.contact-cta-secondary`

Saved structural candidates: page 741: 1.

- [css/additional.css:2143](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2143); condition `(max-width: 767px)`; `width: 100%`.

### `.contact-cta-section *`

Saved structural candidates: page 741: 15.

- [css/additional.css:2158](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2158); condition `(prefers-reduced-motion: reduce)`; `transition-duration: 0.01ms !important`; `animation-duration: 0.01ms !important`.
- [css/additional.css:3107](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3107); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`; `animation: none !important`.

### `.contact-cta-section *::before`

Saved structural candidates: page 741: 15.

- [css/additional.css:2158](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2158); condition `(prefers-reduced-motion: reduce)`; `transition-duration: 0.01ms !important`; `animation-duration: 0.01ms !important`.

### `.contact-cta-section *::after`

Saved structural candidates: page 741: 15.

- [css/additional.css:2158](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2158); condition `(prefers-reduced-motion: reduce)`; `transition-duration: 0.01ms !important`; `animation-duration: 0.01ms !important`.

### `.services-section .services-grid`

Saved structural candidates: page 741: 1.

- [css/additional.css:2234](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2234); condition `(max-width: 1024px)`; `gap: 20px`.
- [css/additional.css:2374](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2374); condition `(max-width: 767px)`; `grid-template-columns: minmax(0, 1fr)`; `gap: 18px`.
- [css/additional.css:2796](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2796); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr) !important`; `gap: 14px !important`.

### `.services-section .services-grid > .wp-block-column`

Saved structural candidates: page 741: 2.

- [css/additional.css:2238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2238); condition `(max-width: 1024px)`; `gap: 20px`.
- [css/additional.css:2379](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2379); condition `(max-width: 767px)`; `width: 100%`; `gap: 18px`.
- [css/additional.css:2802](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2802); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr)`; `gap: 14px !important`; `width: 100% !important`; `margin: 0 !important`.

### `.services-section .service-column`

Saved structural candidates: page 741: 2.

- [css/additional.css:2238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2238); condition `(max-width: 1024px)`; `gap: 20px`.
- [css/additional.css:2379](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2379); condition `(max-width: 767px)`; `width: 100%`; `gap: 18px`.
- [css/additional.css:2802](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2802); condition `(max-width: 767px)`; `display: grid !important`; `grid-template-columns: minmax(0, 1fr)`; `gap: 14px !important`; `width: 100% !important`; `margin: 0 !important`.

### `.services-section .service-icon`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2407](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2407); condition `(max-width: 767px)`; `width: 42px`; `height: 42px`; `min-width: 42px`; `min-height: 42px`.

### `.center-mobile`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2418](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2418); condition `(max-width: 767px)`; `text-align: center`; `justify-content: center !important`.
- [css/additional.css:2565](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2565); condition `(max-width: 780px)`; `text-align: center`; `justify-content: center !important`.

### `#mainnav ul ul`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434); condition `(min-width: 1025px)`; `min-width: 290px`; `padding: 9px`; `margin-top: 12px`; `background: #FFFFFF !important`; `border: 1px solid #E2E8F0`; `border-top: 3px solid #FFCC00`; `border-radius: 9px`; `box-shadow: 0 14px 35px rgba(16, 39, 68, 0.14)`; `z-index: 9999`.

### `#mainnav .sub-menu`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434); condition `(min-width: 1025px)`; `min-width: 290px`; `padding: 9px`; `margin-top: 12px`; `background: #FFFFFF !important`; `border: 1px solid #E2E8F0`; `border-top: 3px solid #FFCC00`; `border-radius: 9px`; `box-shadow: 0 14px 35px rgba(16, 39, 68, 0.14)`; `z-index: 9999`.

### `.main-header-menu .sub-menu`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434); condition `(min-width: 1025px)`; `min-width: 290px`; `padding: 9px`; `margin-top: 12px`; `background: #FFFFFF !important`; `border: 1px solid #E2E8F0`; `border-top: 3px solid #FFCC00`; `border-radius: 9px`; `box-shadow: 0 14px 35px rgba(16, 39, 68, 0.14)`; `z-index: 9999`.

### `.main-navigation ul ul`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2434](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2434); condition `(min-width: 1025px)`; `min-width: 290px`; `padding: 9px`; `margin-top: 12px`; `background: #FFFFFF !important`; `border: 1px solid #E2E8F0`; `border-top: 3px solid #FFCC00`; `border-radius: 9px`; `box-shadow: 0 14px 35px rgba(16, 39, 68, 0.14)`; `z-index: 9999`.

### `#mainnav ul ul li a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2456); condition `(min-width: 1025px)`; `display: flex`; `align-items: center`; `min-height: 46px`; `padding: 12px 15px`; `color: #000000 !important`; `background: transparent !important`; `font-size: 14px`; `font-weight: 500`; `line-height: 1.5`; `text-decoration: none`; `border: none`; `border-radius: 6px`; `transition: background-color 180ms ease, color 180ms ease, padding-left 180ms ease`.

### `#mainnav .sub-menu li a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2456); condition `(min-width: 1025px)`; `display: flex`; `align-items: center`; `min-height: 46px`; `padding: 12px 15px`; `color: #000000 !important`; `background: transparent !important`; `font-size: 14px`; `font-weight: 500`; `line-height: 1.5`; `text-decoration: none`; `border: none`; `border-radius: 6px`; `transition: background-color 180ms ease, color 180ms ease, padding-left 180ms ease`.

### `.main-header-menu .sub-menu li a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2456); condition `(min-width: 1025px)`; `display: flex`; `align-items: center`; `min-height: 46px`; `padding: 12px 15px`; `color: #000000 !important`; `background: transparent !important`; `font-size: 14px`; `font-weight: 500`; `line-height: 1.5`; `text-decoration: none`; `border: none`; `border-radius: 6px`; `transition: background-color 180ms ease, color 180ms ease, padding-left 180ms ease`.

### `.main-navigation ul ul li a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2456](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2456); condition `(min-width: 1025px)`; `display: flex`; `align-items: center`; `min-height: 46px`; `padding: 12px 15px`; `color: #000000 !important`; `background: transparent !important`; `font-size: 14px`; `font-weight: 500`; `line-height: 1.5`; `text-decoration: none`; `border: none`; `border-radius: 6px`; `transition: background-color 180ms ease, color 180ms ease, padding-left 180ms ease`.

### `#mainnav ul ul li`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2487](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2487); condition `(min-width: 1025px)`; `border: none !important`.

### `#mainnav .sub-menu li`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2487](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2487); condition `(min-width: 1025px)`; `border: none !important`.

### `.main-header-menu .sub-menu li`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2487](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2487); condition `(min-width: 1025px)`; `border: none !important`.

### `.main-navigation ul ul li`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2487](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2487); condition `(min-width: 1025px)`; `border: none !important`.

### `#mainnav ul ul li a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2497); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `padding-left: 20px`.

### `#mainnav .sub-menu li a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2497); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `padding-left: 20px`.

### `.main-header-menu .sub-menu li a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2497); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `padding-left: 20px`.

### `.main-navigation ul ul li a:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2497); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `padding-left: 20px`.

### `#mainnav ul ul li a:focus-visible`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2510](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2510); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `outline: 2px solid #B58B00`; `outline-offset: -2px`.

### `#mainnav .sub-menu li a:focus-visible`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2510](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2510); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `outline: 2px solid #B58B00`; `outline-offset: -2px`.

### `.main-header-menu .sub-menu li a:focus-visible`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2510](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2510); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `outline: 2px solid #B58B00`; `outline-offset: -2px`.

### `.main-navigation ul ul li a:focus-visible`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2510](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2510); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `outline: 2px solid #B58B00`; `outline-offset: -2px`.

### `#mainnav ul ul li.current-menu-item > a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2524](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2524); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `font-weight: 700`.

### `#mainnav .sub-menu li.current-menu-item > a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2524](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2524); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `font-weight: 700`.

### `.main-header-menu .sub-menu li.current-menu-item > a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2524](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2524); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `font-weight: 700`.

### `.main-navigation ul ul li.current-menu-item > a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2524](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2524); condition `(min-width: 1025px)`; `color: #000000 !important`; `background: #FFF7D6 !important`; `font-weight: 700`.

### `#mainnav .menu-item-has-children > a:after`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2536](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2536); condition `(min-width: 1025px)`; `transition: transform 180ms ease`.
- [css/additional.css:2551](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2551); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`.

### `#mainnav .menu-item-has-children:hover > a:after`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2541](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2541); condition `(min-width: 1025px)`; `transform: rotate(180deg)`.

### `#mainnav .sub-menu *`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2551](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2551); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`.

### `.main-page-title`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2579](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2579); condition `(max-width: 991px)`; `font-size: 42px !important`.

### `.services-section .service-card a`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:2596](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2596); condition `(prefers-reduced-motion: reduce)`; `transition: none`.

### `.who-we-serve-image`

Saved structural candidates: page 741: 4.

- [css/additional.css:2877](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2877); condition `(max-width: 767px)`; `width: 100%`; `margin: 0 !important`.

### `.who-we-serve-card-inner .who-we-serve-image`

Saved structural candidates: page 741: 4.

- [css/additional.css:2877](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2877); condition `(max-width: 767px)`; `width: 100%`; `margin: 0 !important`.

### `.who-we-serve-content`

Saved structural candidates: page 741: 4.

- [css/additional.css:2892](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2892); condition `(max-width: 767px)`; `width: 100%`; `padding: 14px 4px 4px !important`.

### `.who-we-serve-card-inner .who-we-serve-content`

Saved structural candidates: page 741: 4.

- [css/additional.css:2892](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2892); condition `(max-width: 767px)`; `width: 100%`; `padding: 14px 4px 4px !important`.

### `.footer-widget`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:3051](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3051); condition `(max-width: 767px)`; `margin-bottom: 26px`.

### `.footer-widget ul li`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:3059](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3059); condition `(max-width: 767px)`; `margin-bottom: 7px`.

### `.services-hero-section`

Saved structural candidates: page 556: 1.

- [css/additional.css:3132](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3132); condition `base`; `background: #F5F7FA !important`; `padding: 82px 24px !important`; `overflow: hidden`.
- [css/additional.css:3335](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3335); condition `(min-width: 768px) and (max-width: 1024px)`; `padding: 68px 36px !important`.
- [css/additional.css:3370](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3370); condition `(max-width: 767px)`; `padding: 48px 22px !important`.
- [css/additional.css:3433](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3433); condition `(max-width: 380px)`; `padding: 42px 18px !important`.

### `.services-hero-layout`

Saved structural candidates: page 556: 1.

- [css/additional.css:3141](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3141); condition `base`; `max-width: 1140px !important`; `width: 100% !important`; `margin: 0 auto !important`; `display: grid !important`; `grid-template-columns: 1.12fr 0.88fr !important`; `gap: 56px !important`; `align-items: center !important`.
- [css/additional.css:3339](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3339); condition `(min-width: 768px) and (max-width: 1024px)`; `grid-template-columns: 1fr 0.9fr !important`; `gap: 34px !important`.
- [css/additional.css:3374](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3374); condition `(max-width: 767px)`; `display: flex !important`; `flex-direction: column !important`; `align-items: stretch !important`; `gap: 32px !important`.
- [css/additional.css:3441](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3441); condition `(max-width: 380px)`; `gap: 26px !important`.

### `.services-hero-layout > .wp-block-column`

Saved structural candidates: page 556: 2.

- [css/additional.css:3154](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3154); condition `base`; `min-width: 0 !important`; `flex-basis: auto !important`; `margin: 0 !important`.
- [css/additional.css:3381](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3381); condition `(max-width: 767px)`; `width: 100% !important`; `flex-basis: 100% !important`.

### `.services-hero-content`

Saved structural candidates: page 556: 1.

- [css/additional.css:3163](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3163); condition `base`; `display: flex !important`; `align-items: center !important`.

### `.services-hero-container`

Saved structural candidates: page 556: 1.

- [css/additional.css:3168](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3168); condition `base`; `width: 100% !important`; `max-width: 620px !important`; `margin: 0 !important`.
- [css/additional.css:3386](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3386); condition `(max-width: 767px)`; `max-width: 100% !important`.

### `.services-hero-eyebrow`

Saved structural candidates: page 556: 1.

- [css/additional.css:3177](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3177); condition `base`; `color: #A77A00 !important`; `font-family: "Inter", sans-serif !important`; `font-size: 12px !important`; `font-weight: 700 !important`; `letter-spacing: 1.2px !important`; `line-height: 1.4 !important`; `margin: 0 0 22px !important`.
- [css/additional.css:3390](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3390); condition `(max-width: 767px)`; `font-size: 11px !important`; `margin-bottom: 15px !important`.

### `.services-hero-title`

Saved structural candidates: page 556: 1.

- [css/additional.css:3191](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3191); condition `base`; `color: #102744 !important`; `font-family: "Manrope", sans-serif !important`; `font-size: 46px !important`; `font-weight: 700 !important`; `line-height: 1.16 !important`; `letter-spacing: -1.3px !important`; `max-width: 620px !important`; `margin: 0 0 22px !important`; `overflow-wrap: normal !important`; `word-break: normal !important`.
- [css/additional.css:3344](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3344); condition `(min-width: 768px) and (max-width: 1024px)`; `font-size: 38px !important`; `line-height: 1.2 !important`; `letter-spacing: -0.8px !important`.
- [css/additional.css:3395](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3395); condition `(max-width: 767px)`; `font-size: 32px !important`; `line-height: 1.22 !important`; `letter-spacing: -0.6px !important`; `max-width: 100% !important`; `margin-bottom: 18px !important`.
- [css/additional.css:3437](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3437); condition `(max-width: 380px)`; `font-size: 29px !important`.

### `.services-hero-description`

Saved structural candidates: page 556: 1.

- [css/additional.css:3209](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3209); condition `base`; `color: #475569 !important`; `font-family: "Inter", sans-serif !important`; `font-size: 16px !important`; `font-weight: 400 !important`; `line-height: 1.75 !important`; `max-width: 590px !important`; `margin: 0 0 15px !important`.
- [css/additional.css:3350](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3350); condition `(min-width: 768px) and (max-width: 1024px)`; `font-size: 15px !important`.
- [css/additional.css:3404](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3404); condition `(max-width: 767px)`; `font-size: 15px !important`; `line-height: 1.75 !important`; `margin-bottom: 12px !important`.

### `.services-hero-secondary`

Saved structural candidates: page 556: 1.

- [css/additional.css:3223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3223); condition `base`; `color: #64748B !important`; `font-family: "Inter", sans-serif !important`; `font-size: 15px !important`; `font-weight: 400 !important`; `line-height: 1.7 !important`; `max-width: 590px !important`; `margin: 0 0 26px !important`.
- [css/additional.css:3354](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3354); condition `(min-width: 768px) and (max-width: 1024px)`; `font-size: 14px !important`.
- [css/additional.css:3410](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3410); condition `(max-width: 767px)`; `font-size: 14px !important`; `line-height: 1.7 !important`; `margin-bottom: 22px !important`.

### `.services-hero-actions`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:3237](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3237); condition `base`; `display: flex !important`; `justify-content: flex-start !important`; `align-items: center !important`; `gap: 12px !important`; `margin: 0 !important`.

### `.services-hero-button .wp-block-button__link`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:3249](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3249); condition `base`; `display: inline-flex !important`; `align-items: center !important`; `justify-content: center !important`; `background: #FFCC00 !important`; `color: #102744 !important`; `font-family: "Inter", sans-serif !important`; `font-size: 14px !important`; `font-weight: 700 !important`; `padding: 15px 28px !important`; `min-height: 50px !important`; `border: 1px solid #FFCC00 !important`; `border-radius: 6px !important`; `text-decoration: none !important`; `transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease !important`.
- [css/additional.css:3416](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3416); condition `(max-width: 767px)`; `min-height: 46px !important`; `padding: 12px 22px !important`; `font-size: 13px !important`.
- [css/additional.css:3450](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3450); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`.

### `.services-hero-button .wp-block-button__link:hover`

Saved structural candidates: none; dynamic/theme/missing-hook review required.

- [css/additional.css:3276](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3276); condition `base`; `background: #102744 !important`; `color: #FFFFFF !important`; `border-color: #102744 !important`; `transform: translateY(-2px)`; `box-shadow: 0 8px 18px rgba(16, 39, 68, 0.15)`.
- [css/additional.css:3455](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3455); condition `(prefers-reduced-motion: reduce)`; `transform: none !important`.

### `.services-hero-image-column`

Saved structural candidates: page 556: 1.

- [css/additional.css:3288](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3288); condition `base`; `display: flex !important`; `align-items: center !important`; `justify-content: center !important`; `min-width: 0 !important`.

### `.services-hero-image`

Saved structural candidates: page 556: 1.

- [css/additional.css:3299](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3299); condition `base`; `width: 100% !important`; `max-width: 100% !important`; `margin: 0 !important`; `overflow: hidden !important`; `border-radius: 12px !important`.

### `.services-hero-image img`

Saved structural candidates: page 556: 1.

- [css/additional.css:3309](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3309); condition `base`; `display: block !important`; `width: 100% !important`; `height: auto !important`; `aspect-ratio: 5 / 4 !important`; `object-fit: cover !important`; `object-position: center center !important`; `border-radius: 12px !important`; `transition: transform 0.5s ease !important`.
- [css/additional.css:3358](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3358); condition `(min-width: 768px) and (max-width: 1024px)`; `aspect-ratio: 4 / 5 !important`.
- [css/additional.css:3422](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3422); condition `(max-width: 767px)`; `aspect-ratio: 16 / 9 !important`; `object-position: center center !important`.
- [css/additional.css:3450](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3450); condition `(prefers-reduced-motion: reduce)`; `transition: none !important`.
- [css/additional.css:3468](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3468); condition `base`; `display: block !important`; `width: 100% !important`; `aspect-ratio: 5 / 4 !important`; `object-fit: cover !important`; `object-position: 15% center !important`; `border-radius: 9px !important`; `box-sizing: border-box !important`.
- [css/additional.css:3483](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3483); condition `(max-width: 767px)`; `aspect-ratio: 16 / 9 !important`; `object-position: 25% center !important`.

### `.services-hero-image:hover img`

Saved structural candidates: page 556: 1.

- [css/additional.css:3324](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3324); condition `base`; `transform: scale(1.025)`.
- [css/additional.css:3459](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3459); condition `(prefers-reduced-motion: reduce)`; `transform: none !important`.

### `.services-overview-section`

Saved structural candidates: page 556: 1.

- [css/additional.css:3500](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3500); condition `base`; `background: #F5F7FA`; `padding: 90px 24px`.
- [css/additional.css:3767](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3767); condition `(max-width: 1024px)`; `padding: 72px 24px`.
- [css/additional.css:3812](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3812); condition `(max-width: 767px)`; `padding: 55px 18px`.
- [css/additional.css:3888](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3888); condition `(max-width: 380px)`; `padding-left: 14px`; `padding-right: 14px`.

### `.services-overview-container`

Saved structural candidates: page 556: 1.

- [css/additional.css:3505](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3505); condition `base`; `max-width: 1200px`; `margin: 0 auto`; `width: 100%`.
- [css/additional.css:3771](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3771); condition `(max-width: 1024px)`; `max-width: 900px`.

### `.services-overview-header`

Saved structural candidates: page 556: 1.

- [css/additional.css:3516](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3516); condition `base`; `max-width: 760px`; `margin: 0 0 38px`.
- [css/additional.css:3816](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3816); condition `(max-width: 767px)`; `margin-bottom: 28px`.

### `.services-overview-eyebrow`

Saved structural candidates: page 556: 1.

- [css/additional.css:3521](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3521); condition `base`; `color: #A77B00`; `font-family: "Inter", sans-serif`; `font-size: 12px`; `font-weight: 700`; `letter-spacing: 1.5px`; `text-transform: uppercase`; `margin: 0 0 14px`.

### `.services-overview-title`

Saved structural candidates: page 556: 1.

- [css/additional.css:3531](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3531); condition `base`; `color: #102744`; `font-family: "Manrope", sans-serif`; `font-size: clamp(30px, 3.2vw, 42px)`; `font-weight: 700`; `line-height: 1.2`; `letter-spacing: -0.8px`; `margin: 0 0 16px`.
- [css/additional.css:3820](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3820); condition `(max-width: 767px)`; `font-size: 29px`; `line-height: 1.25`; `letter-spacing: -0.5px`.
- [css/additional.css:3893](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3893); condition `(max-width: 380px)`; `font-size: 26px`.

### `.services-overview-description`

Saved structural candidates: page 556: 1.

- [css/additional.css:3541](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3541); condition `base`; `color: #64748B`; `font-family: "Inter", sans-serif`; `font-size: 16px`; `font-weight: 400`; `line-height: 1.8`; `margin: 0`.
- [css/additional.css:3826](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3826); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.75`.

### `.services-overview-grid`

Saved structural candidates: page 556: 1.

- [css/additional.css:3555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3555); condition `base`; `display: grid !important`; `grid-template-columns: repeat(2, minmax(0, 1fr))`; `gap: 28px`; `margin: 0 !important`; `align-items: stretch`.
- [css/additional.css:3775](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3775); condition `(max-width: 1024px)`; `gap: 22px`.
- [css/additional.css:3831](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3831); condition `(max-width: 767px)`; `grid-template-columns: 1fr`; `gap: 22px`.

### `.services-overview-grid > .wp-block-column`

Saved structural candidates: page 556: 4.

- [css/additional.css:3564](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3564); condition `base`; `width: auto !important`; `flex-basis: auto !important`; `margin: 0 !important`; `min-width: 0`.

### `.service-card`

Saved structural candidates: page 556: 4, page 741: 4.

- [css/additional.css:3576](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3576); condition `base`; `display: flex !important`; `flex-direction: column`; `height: 100%`; `min-width: 0`; `background: #FFFFFF`; `border: 1px solid #E2E8F0`; `border-radius: 14px`; `overflow: hidden`; `box-shadow: 0 3px 12px rgba(16, 39, 68, 0.035)`; `transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease`.
- [css/additional.css:3836](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3836); condition `(max-width: 767px)`; `border-radius: 12px`.
- [css/additional.css:3909](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3909); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:3928](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3928); condition `(prefers-reduced-motion: reduce)`; `transition: none`.

### `.service-card:hover`

Saved structural candidates: page 556: 4, page 741: 4.

- [css/additional.css:3595](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3595); condition `base`; `transform: translateY(-4px)`; `border-color: #D8C27A`; `box-shadow: 0 12px 28px rgba(16, 39, 68, 0.09)`.
- [css/additional.css:3915](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3915); condition `(prefers-reduced-motion: reduce)`; `transform: none`.
- [css/additional.css:3934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3934); condition `(prefers-reduced-motion: reduce)`; `transform: none`.

### `.service-card-image`

Saved structural candidates: page 556: 4.

- [css/additional.css:3606](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3606); condition `base`; `width: 100%`; `height: auto`; `aspect-ratio: 16 / 8.5`; `overflow: hidden`; `margin: 0 !important`; `background: #E2E8F0`.
- [css/additional.css:3840](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3840); condition `(max-width: 767px)`; `aspect-ratio: 16 / 9`.

### `.service-card-image img`

Saved structural candidates: page 556: 4.

- [css/additional.css:3615](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3615); condition `base`; `display: block`; `width: 100%`; `height: 100%`; `object-fit: cover`; `object-position: center`; `transition: transform 0.4s ease`.
- [css/additional.css:3909](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3909); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:3928](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3928); condition `(prefers-reduced-motion: reduce)`; `transition: none`.

### `.service-card:hover .service-card-image img`

Saved structural candidates: page 556: 4.

- [css/additional.css:3625](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3625); condition `base`; `transform: scale(1.03)`.
- [css/additional.css:3915](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3915); condition `(prefers-reduced-motion: reduce)`; `transform: none`.

### `.service-card-category`

Saved structural candidates: page 556: 4.

- [css/additional.css:3634](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3634); condition `base`; `color: #A77B00`; `font-family: "Inter", sans-serif`; `font-size: 12px`; `font-weight: 700`; `letter-spacing: 1.2px`; `margin: 22px 24px 8px`.
- [css/additional.css:3783](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3783); condition `(max-width: 1024px)`; `margin-left: 20px`; `margin-right: 20px`.
- [css/additional.css:3844](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3844); condition `(max-width: 767px)`; `margin: 19px 20px 7px`.

### `.service-card-title`

Saved structural candidates: page 556: 4, page 741: 4.

- [css/additional.css:3649](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3649); condition `base`; `color: #102744`; `font-family: "Manrope", sans-serif`; `font-size: 23px`; `font-weight: 700`; `line-height: 1.3`; `margin: 0 24px 12px`.
- [css/additional.css:3779](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3779); condition `(max-width: 1024px)`; `font-size: 21px`.
- [css/additional.css:3788](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3788); condition `(max-width: 1024px)`; `margin-left: 20px`; `margin-right: 20px`.
- [css/additional.css:3848](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3848); condition `(max-width: 767px)`; `font-size: 21px`; `line-height: 1.3`; `margin: 0 20px 10px`.
- [css/additional.css:3897](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3897); condition `(max-width: 380px)`; `font-size: 19px`.

### `.service-card-description`

Saved structural candidates: page 556: 4, page 741: 4.

- [css/additional.css:3664](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3664); condition `base`; `color: #64748B`; `font-family: "Inter", sans-serif`; `font-size: 14px`; `font-weight: 400`; `line-height: 1.7`; `margin: 0 24px 18px`.
- [css/additional.css:3788](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3788); condition `(max-width: 1024px)`; `margin-left: 20px`; `margin-right: 20px`.
- [css/additional.css:3854](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3854); condition `(max-width: 767px)`; `font-size: 14px`; `line-height: 1.7`; `margin: 0 20px 16px`.

### `.service-card-features`

Saved structural candidates: page 556: 4.

- [css/additional.css:3679](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3679); condition `base`; `list-style: none !important`; `border-top: 1px solid #E9EEF4`; `padding: 17px 0 0 !important`; `margin: 0 24px 24px !important`; `color: #475569`; `font-family: "Inter", sans-serif`; `font-size: 14px`; `line-height: 1.65`.
- [css/additional.css:3794](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3794); condition `(max-width: 1024px)`; `margin-left: 20px !important`; `margin-right: 20px !important`.
- [css/additional.css:3860](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3860); condition `(max-width: 767px)`; `font-size: 13px`; `line-height: 1.65`; `padding-top: 15px !important`; `margin: 0 20px 20px !important`.

### `.service-card-features li`

Saved structural candidates: page 556: 16.

- [css/additional.css:3693](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3693); condition `base`; `position: relative`; `padding-left: 24px`; `margin: 0 0 10px`.
- [css/additional.css:3867](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3867); condition `(max-width: 767px)`; `margin-bottom: 9px`.

### `.service-card-features li::before`

Saved structural candidates: page 556: 16.

- [css/additional.css:3699](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3699); condition `base`; `content: "✓"`; `position: absolute`; `left: 0`; `top: 0`; `color: #28734D`; `font-size: 14px`; `font-weight: 700`.

### `.service-card-features li:last-child`

Saved structural candidates: page 556: 4.

- [css/additional.css:3710](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3710); condition `base`; `margin-bottom: 0`.

### `.service-card-link`

Saved structural candidates: page 556: 4, page 741: 4.

- [css/additional.css:3719](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3719); condition `base`; `width: auto`; `margin: auto 24px 24px !important`.
- [css/additional.css:3799](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3799); condition `(max-width: 1024px)`; `margin-left: 20px !important`; `margin-right: 20px !important`.
- [css/additional.css:3871](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3871); condition `(max-width: 767px)`; `margin: auto 20px 20px !important`.

### `.service-card-link .wp-block-button__link`

Saved structural candidates: page 556: 4.

- [css/additional.css:3724](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3724); condition `base`; `display: flex`; `align-items: center`; `justify-content: center`; `width: 100%`; `min-height: 48px`; `box-sizing: border-box`; `padding: 12px 16px`; `background: #102744`; `color: #FFFFFF`; `border: 1px solid #102744`; `border-radius: 7px`; `font-family: "Inter", sans-serif`; `font-size: 13px`; `font-weight: 600`; `line-height: 1.5`; `text-align: center`; `text-decoration: none`; `transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease`.
- [css/additional.css:3875](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3875); condition `(max-width: 767px)`; `min-height: 46px`; `font-size: 12px`.
- [css/additional.css:3909](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3909); condition `(prefers-reduced-motion: reduce)`; `transition: none`.
- [css/additional.css:3928](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3928); condition `(prefers-reduced-motion: reduce)`; `transition: none`.

### `.service-card-link .wp-block-button__link:hover`

Saved structural candidates: page 556: 4.

- [css/additional.css:3754](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3754); condition `base`; `background: #FFCC00`; `color: #102744`; `border-color: #FFCC00`.
- [css/additional.css:3934](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3934); condition `(prefers-reduced-motion: reduce)`; `transform: none`.
