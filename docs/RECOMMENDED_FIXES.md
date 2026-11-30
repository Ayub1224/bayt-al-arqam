# Recommended fixes and implementation roadmap

Audit date: 2026-11-30. Analysis only. The user authorized creation of these three reports as the sole exception to read-only operation. Existing files remain unchanged; no fixes or live access occurred.

Evidence: AGENTS.md, complete Additional CSS, original WXR, all extracted HTML and metadata, plus existing extraction reports. Saved Gutenberg comments/HTML are not frontend-rendered DOM. Core/Sydney/plugin styles, fonts, theme templates, dynamic icons, shortcodes and runtime state remain external dependencies.

Severity: Critical = demonstrated site-wide or comparably severe failure; High = confirmed substantial component contract/cascade conflict; Medium = bounded responsive/functionality issue or concrete runtime risk; Low = limited maintenance/polish issue. No Critical issue is supported. Static mismatch/cascade conclusions are distinguished from potential visual consequences.

## Prioritized roadmap

| Order | Issues | Proposed work | Approval / validation gate |
|---:|---|---|---|
| 0 | Baseline | Capture staging frontend, computed styles, core/Sydney/plugin CSS and page settings; back up affected components | Confirm actual front-page setting. No production settings changes. |
| 1 | CSS-01/02 | Correct four icon class tokens; reconcile audience selectors with the existing four inner row grids | Review block-aware diffs and complete affected component CSS; confirm generated icon class and row layout. |
| 2 | CSS-03/04/07 | Map existing hero/FAQ/CTA hooks and reconcile fixed inline sizing/padding/typography | Decide property ownership first. Approve heading-level changes separately; preserve existing structure and metadata. |
| 3 | CSS-05/06/11 | Scope overview card rules, consolidate sizing and establish desktop gap ownership | Regression-check both pages and actual core generated spacing. No global reset. |
| 4 | CSS-12 | Add confirmed service destinations through approved Gutenberg content edits | Do not invent URLs; verify all eight CTAs and keyboard activation. CSS cannot fix destinations. |
| 5 | CSS-08/09/10 | Consolidate image crop, restore approved small-screen refinements and resolve measured overflow | Use runtime measurements and actual subject crops before deciding changes. |
| 6 | CSS-13–16 | Remove proven redundancy; align approved brand exceptions, motion and utility documentation | Check cross-page/template impact; do not remove selectors merely absent from exports. |
| 7 | Verification/deployment | Review complete component diffs, update project documentation and prepare rollback | Explicit deployment approval required; no live publishing authorized by this audit. |

The four known issues map to CSS-01 (icon), CSS-02 (Who We Serve), CSS-03/04/07 (homepage hooks and inline ownership), CSS-05/06 (card overlap). No replacement CSS or implementation changes were produced.

## Proposed fix contracts

### CSS-01 — High

**Scope:** Page 741: [wordpress/pages/my-front-page.html:73](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:73), L89, L107, L123; four self-closing `athemes-blocks/icon` blocks store `className:".service-icon"`. `.services-section .service-card .service-icon` / `svg`: [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555), [css/additional.css:582](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:582).

**Proposed action:** After approval correct the Additional CSS Class to service-icon in all four blocks, preserving every plugin attribute. Do not work around the typo by globally targeting icons.

**Acceptance:** Verify generated DOM class, 44px circle/20px graphic, all four icons, hover/mobile and reduced motion. Check the ineffective 42px rule after correcting the token.

### CSS-02 — High

**Scope:** Page 741 [wordpress/pages/my-front-page.html:160](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:160)–L235: `Columns.who-we-serve-list > Column.who-we-serve-card > four Columns.who-we-serve-card-inner > image/content Columns`. CSS `.who-we-serve-list > .wp-block-column > .who-we-serve-card` [css/additional.css:814](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:814), spacing [css/additional.css:805](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:805), hover [css/additional.css:839](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:839), mobile [css/additional.css:2862](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2862); direct `.who-we-serve-card > .who-we-serve-image/content` [css/additional.css:850](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:850), [css/additional.css:891](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:891).

**Proposed action:** Preserve the one-column/four-inner-row structure. Apply row presentation/spacing to who-we-serve-card-inner and scope image/content to it. Do not simply turn the single outer Column into the old two-track card grid.

**Acceptance:** Verify four rows at 1440/1024/768/767/380/320px, correct children, gutters, no double shells and no overflow.

### CSS-03 — High

**Scope:** Page 741 [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1)–L24: Cover has hero-section hero-video-overlay; inner Group, H2, paragraphs and Buttons lack hero-container/content/eyebrow/title/description/actions/button. CSS [css/additional.css:166](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:166), [css/additional.css:192](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:192), [css/additional.css:207](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:207), [css/additional.css:223](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:223), [css/additional.css:238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:238), [css/additional.css:248](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:248).

**Proposed action:** Confirm intended design then map hooks onto existing blocks, reconciling inline settings. Review any heading-level change separately; do not invent wrappers.

**Acceptance:** Check selector matches, theme+content heading outline, text wrapping, CTA focus and sizes across widths.

### CSS-04 — High

**Scope:** Page 741 Cover min-height865px [wordpress/pages/my-front-page.html:2](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:2) versus .hero-section [css/additional.css:150](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:150), [css/additional.css:2176](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2176), [css/additional.css:2699](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2699). About inline88px top/bottom,22px right,32px left [wordpress/pages/my-front-page.html:28](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:28) and title38px [wordpress/pages/my-front-page.html:35](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:35) versus [css/additional.css:2303](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2303), [css/additional.css:2746](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2746), [css/additional.css:2758](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2758). Services inline88px top/bottom [wordpress/pages/my-front-page.html:56](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:56) and title38px [wordpress/pages/my-front-page.html:62](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:62) versus [css/additional.css:2772](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2772), [css/additional.css:2785](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2785).

**Proposed action:** Choose one responsive property owner. Reconcile fixed Gutenberg values with component CSS, retaining unrelated attributes; avoid blanket important resets.

**Acceptance:** Compare computed min-height, padding sides and title font sizes at 1440/1024/768/767/380px.

### CSS-05 — High

**Scope:** Page741 Group.service-card [wordpress/pages/my-front-page.html:72](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:72); page 556 Column.service-card [wordpress/pages/services.html:48](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:48). Scoped base [css/additional.css:513](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:513) versus .service-card [css/additional.css:3576](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3576); titles [css/additional.css:599](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:599), [css/additional.css:3649](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3649); descriptions [css/additional.css:615](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:615), [css/additional.css:3664](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3664); links [css/additional.css:631](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:631), [css/additional.css:3719](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3719).

**Proposed action:** Scope overview card descendants and states under services-overview-section or introduce approved variants. Preserve intentional shared foundation; supply complete component CSS after approval.

**Acceptance:** Test both pages together, touch/pointer, zoom, long content, reduced motion and unchanged homepage typography/margins.

### CSS-06 — Medium

**Scope:** .services-section .service-card important280px [css/additional.css:513](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:513), important270px [css/additional.css:678](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:678), important260px [css/additional.css:700](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:700); later ordinary250px/230px [css/additional.css:2243](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2243), [css/additional.css:2387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2387); final mobile auto/min220px [css/additional.css:2811](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2811). Ordinary42px icon [css/additional.css:2407](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2407) versus important44px [css/additional.css:555](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:555). Page741 [wordpress/pages/my-front-page.html:72](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:72).

**Proposed action:** Agree final content-resilient sizing and consolidate each breakpoint; remove only proven superseded declarations.

**Acceptance:** Inspect min/max/height/flex-basis and icon dimensions at supported widths, 200% zoom and long copy.

### CSS-07 — Medium

**Scope:** Page741 outer FAQ Group [wordpress/pages/my-front-page.html:299](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:299) and intro paragraphs/H2 L302–L311 lack faq-section/eyebrow/title/description; CSS [css/additional.css:1423](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1423), [css/additional.css:1474](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1474), [css/additional.css:1486](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1486), [css/additional.css:1497](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1497), [css/additional.css:2992](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2992). CTA inner Group [wordpress/pages/my-front-page.html:372](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:372) lacks contact-cta-container from [css/additional.css:1996](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1996).

**Proposed action:** Review intended widths/gutters then add only required hooks to current blocks. Preserve Details structure and intended backgrounds.

**Acceptance:** Check section gutters, intro typography, CTA width, summary keyboard focus and mobile stacking.

### CSS-08 — Medium

**Scope:** Page556 image [wordpress/pages/services.html:24](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:24); .services-hero-image img base [css/additional.css:3309](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3309), tablet4/5 [css/additional.css:3358](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3358), later base5/4/15% position/9px radius [css/additional.css:3468](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3468), mobile16/9/25% [css/additional.css:3483](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3483).

**Proposed action:** Confirm focal point/ratio, then consolidate crop per breakpoint in the full component.

**Acceptance:** Verify actual image subject and corners at desktop/tablet/mobile; preserve reduced-motion zoom suppression.

### CSS-09 — Medium

**Scope:** .how-we-work-step .how-we-work-number/title ≤380 rules [css/additional.css:1383](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1383), [css/additional.css:1387](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1387) versus ≤767 rules [css/additional.css:2952](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2952), [css/additional.css:2965](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2965); .faq-contact-box15px [css/additional.css:1807](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1807) versus16px [css/additional.css:3010](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3010). Page741 [wordpress/pages/my-front-page.html:255](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:255), [wordpress/pages/my-front-page.html:314](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:314).

**Proposed action:** Group base/tablet/mobile/small overrides per component and restore approved narrow-width values after broader queries.

**Acceptance:** Check320/375/380/381/767px and no abrupt wrapping/spacing regressions.

### CSS-10 — Medium

**Scope:** .hero-section.alignfull/.about-section.alignfull/.services-section.alignfull100vw and negative margins [css/additional.css:125](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:125); mobile body overflow-x:hidden [css/additional.css:2683](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2683); max-width100% guard [css/additional.css:2688](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2688). Matching roots page 741 [wordpress/pages/my-front-page.html:1](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:1), [wordpress/pages/my-front-page.html:27](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:27), [wordpress/pages/my-front-page.html:55](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:55).

**Proposed action:** Measure first, then use one verified Sydney-compatible full-width strategy. Do not simply remove clipping without understanding the layout.

**Acceptance:** Measure document scrollWidth/clientWidth and focused elements at mobile, tablet, desktop and scrollbar conditions.

### CSS-11 — Medium

**Scope:** Page741 two service-column Columns containing two card Groups each [wordpress/pages/my-front-page.html:70](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:70)–L136. CSS gap-only desktop/tablet rules [css/additional.css:2234](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2234), [css/additional.css:2238](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2238); explicit display:grid only in final mobile [css/additional.css:2796](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2796), [css/additional.css:2802](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2802).

**Proposed action:** Inspect computed display and block-gap owners, then add scoped explicit layout only if needed; preserve working core spacing.

**Acceptance:** Compare two cards per column at desktop/tablet and single-column source order/14px gaps on mobile.

### CSS-12 — Medium

**Scope:** Homepage .service-card-link paragraphs [wordpress/pages/my-front-page.html:84](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:84), L100,L118,L134 have no anchor; CSS link rules [css/additional.css:643](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:643) do not match. Services .service-card-link .wp-block-button__link [css/additional.css:3724](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3724) matches anchors without href: [wordpress/pages/services.html:85](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:85), L127,L169,L211.

**Proposed action:** After confirming destinations, obtain approval for Gutenberg content edits to real links. Do not invent slugs or try to repair navigation with CSS.

**Acceptance:** Verify href, keyboard focus/activation and actual destination for all eight CTAs.

### CSS-13 — Low

**Scope:** 425 qualified rules,226 distinct individual selectors,121 repeated selectors,344 important declarations. .center-mobile [css/additional.css:2418](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2418), [css/additional.css:2565](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2565); repeated reduced-motion cards [css/additional.css:3907](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3907), [css/additional.css:3927](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3927).

**Proposed action:** First remove exact redundant same-context declarations; consolidate complete components only after recording effective cascade and external dependencies.

**Acceptance:** Compare computed values before/after at all supported widths and reduced motion.

### CSS-14 — Low

**Scope:** :root background#F4F6F8 and Inter [css/additional.css:28](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:28) versus AGENTS brand#F5F7FA/Manrope700 headings. .about-title [css/additional.css:340](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:340) and .who-we-serve-title [css/additional.css:751](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:751) use Inter; .services-hero-title [css/additional.css:3191](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3191) and .service-card-title [css/additional.css:3649](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3649) use Manrope. Page556 nested code eyebrow [wordpress/pages/services.html:36](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:36) and code CTA [wordpress/pages/services.html:85](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/services.html:85).

**Proposed action:** Agree intentional exceptions and property ownership; verify font loading and accidental code formatting before scoped changes. Avoid broad code or global heading resets.

**Acceptance:** Inspect computed fonts/colors and compare all heading/CTA variants on both custom pages.

### CSS-15 — Low

**Scope:** CTA transition:all [css/additional.css:2045](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2045), [css/additional.css:2071](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2071); hover translateY(-2px) [css/additional.css:2063](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2063), [css/additional.css:2089](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2089); motion rules [css/additional.css:2157](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2157), [css/additional.css:3106](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:3106). FAQ button translateY(-1px) [css/additional.css:1574](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1574) remains after transition:none [css/additional.css:1821](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1821). Page741 [wordpress/pages/my-front-page.html:324](/Users/ayubyusuf/Documents/bayt-al-arqam/wordpress/pages/my-front-page.html:324), L386.

**Proposed action:** Use explicit transitioned properties and suppress movement under reduced motion if that is the desired behavior. Preserve focus visibility.

**Acceptance:** Check normal/reduced motion with pointer and keyboard; no movement where suppressed.

### CSS-16 — Low

**Scope:** .zindex10 [css/additional.css:1953](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1953) only sets overflow:visible; stretch-left/right [css/additional.css:1962](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:1962) assume1140px container. .main-page-title [css/additional.css:2577](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2577) and submenu rules [css/additional.css:2431](/Users/ayubyusuf/Documents/bayt-al-arqam/css/additional.css:2431) target theme DOM.

**Proposed action:** Document actual template/plugin uses before renaming/deleting; scope stretch utilities to verified containers.

**Acceptance:** Inspect header/footer/menu/form and stacking context/gutters. No deletion solely for export absence.

## Verification matrix after approval

- Pages: custom homepage content741, Services556, About401, Contact553 and Privacy Policy3; inspect runtime header/footer/navigation, icons and WPForms744. Keep trash1244 out of published-page acceptance.
- Widths:320,375,380,381,767,768,780,781,991,992,1024,1025,1198,1199,1440 CSS pixels plus representative intermediate widths. Test fractional boundaries/zoom where applicable.
- Interactions:keyboard navigation and visible focus, pointer/touch hover, FAQ expanded/collapsed, reduced motion,200% zoom, long text and service links.
- Layout evidence:computed display/gap/font/min-height/padding sides, real image ratio/focal point, card content fit/CTA alignment, scrollWidth versus clientWidth, and full-width gutter behavior with scrollbars.
- Integrity:preserve original WXR/baseline CSS; keep unrelated Gutenberg attributes/metadata; compare approved block counts/nesting; no business-claim or production-setting changes.
- Delivery:complete component CSS updates, staging verification, reviewed rollback and explicit deployment approval.

## Completion boundary

Only the three requested audit reports were created. All existing files were checked for byte-for-byte preservation. No CSS, Gutenberg, WordPress, deployment or live-setting change was implemented. Recommendations remain pending explicit approval.
