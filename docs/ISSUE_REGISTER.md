# Issue register

Audit date: 2026-11-30. Analysis only. The user authorized creation of these three reports as the sole exception to read-only operation. Existing files remain unchanged; no fixes or live access occurred.

Evidence: AGENTS.md, complete Additional CSS, original WXR, all extracted HTML and metadata, plus existing extraction reports. Saved Gutenberg comments/HTML are not frontend-rendered DOM. Core/Sydney/plugin styles, fonts, theme templates, dynamic icons, shortcodes and runtime state remain external dependencies.

Severity: Critical = demonstrated site-wide or comparably severe failure; High = confirmed substantial component contract/cascade conflict; Medium = bounded responsive/functionality issue or concrete runtime risk; Low = limited maintenance/polish issue. No Critical issue is supported. Static mismatch/cascade conclusions are distinguished from potential visual consequences.

## Priorities

| ID | Severity | Finding | Status |
|---|---|---|---|
| CSS-01 | High | Literal .service-icon class does not match CSS | Open; recommendation only |
| CSS-02 | High | Who We Serve selectors target the wrong hierarchy | Open; recommendation only |
| CSS-03 | High | Homepage hero is missing the inner styling contract | Open; recommendation only |
| CSS-04 | High | Inline styles override responsive section and heading rules | Open; recommendation only |
| CSS-05 | High | Two service-card designs share unscoped selectors | Open; recommendation only |
| CSS-06 | Medium | Card and icon sizes have ineffective responsive overrides | Open; recommendation only |
| CSS-07 | Medium | FAQ and CTA lack some section hooks | Open; recommendation only |
| CSS-08 | Medium | Services hero tablet image ratio is superseded | Open; recommendation only |
| CSS-09 | Medium | Some small-screen rules lose to later broader queries | Open; recommendation only |
| CSS-10 | Medium | Full-width breakout and body clipping need runtime measurement | Open; recommendation only |
| CSS-11 | Medium | Desktop services inner spacing relies on external layout | Open; recommendation only |
| CSS-12 | Medium | Service CTA markup lacks destinations | Open; recommendation only |
| CSS-13 | Low | Repeated rules and important declarations complicate maintenance | Open; recommendation only |
| CSS-14 | Low | Brand tokens, typography and inline formatting vary | Open; recommendation only |
| CSS-15 | Low | Reduced-motion transition removal leaves hover movement states | Open; recommendation only |
| CSS-16 | Low | Utility names and external scope need usage verification | Open; recommendation only |

## Evidence, causes and acceptance criteria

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
