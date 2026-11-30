# CSS class mapping and conflicts

Source: `wordpress/exports/baytalarqam-export.xml` (WXR 1.2). Audit: 2026-11-30. Analysis/extraction only; no CSS, source XML or live WordPress changes.

Extracted `.html` files contain original `content:encoded` text: Gutenberg comments, complete JSON attributes and saved HTML, not frontend-rendered HTML. XML entities/CDATA are decoded by the XML parser; XML line-ending normalization applies. Content is not reformatted, sanitized or reserialized as blocks. Full page item metadata is retained in `wordpress/pages/export-metadata.json`; original XML remains authoritative.

## Match confidence

The class table maps literal Gutenberg `className` tokens to selectors mentioning that class. A token match is a candidate, not proof that ancestry, direct children, pseudo-classes, generated markup or cascade conditions match. Saved HTML classes are inventoried separately. No browser computed-style validation was performed. CSS without an exported token is not necessarily unused: headers, footers, plugin output and unexported pages can supply matches.

## Additional CSS Classes → blocks → selector candidates

| Literal class | Page / block path / type | CSS selector candidates (line) | Status |
|---|---|---|---|
| `.service-icon` | 741:3.2.1.1.1 `athemes-blocks/icon`; 741:3.2.1.2.1 `athemes-blocks/icon`; 741:3.2.2.1.1 `athemes-blocks/icon`; 741:3.2.2.2.1 `athemes-blocks/icon` | No matching class token in local CSS | No local custom selector |
| `about-content` | 741:2.1.1 `core/column` | `.about-section .about-content` (L315); `.about-section .about-content, .about-section .about-image-column` (L2315) | Candidate; inspect structure/cascade |
| `about-description` | 741:2.1.1.3 `core/paragraph`; 741:2.1.1.4 `core/paragraph` | `.about-section .about-description` (L354); `.about-section .about-description` (L2214); `.about-section .about-description` (L2333); `.about-section .about-description, .about-section .about-description-secondary` (L2763) | Candidate; inspect structure/cascade |
| `about-description-secondary` | 741:2.1.1.4 `core/paragraph` | `.about-section .about-description-secondary` (L367); `.about-section .about-description-secondary` (L2339); `.about-section .about-description, .about-section .about-description-secondary` (L2763) | Candidate; inspect structure/cascade |
| `about-eyebrow` | 741:2.1.1.1 `core/paragraph` | `.about-section .about-eyebrow` (L325); `.about-section .about-eyebrow` (L2321); `.about-section .about-eyebrow` (L2754) | Candidate; inspect structure/cascade |
| `about-image` | 741:2.1.2.1 `core/image` | `.about-section .about-image` (L380); `.about-section .about-image img` (L387); `.about-section .about-image img` (L2343) | Candidate; inspect structure/cascade |
| `about-image-column` | 741:2.1.2 `core/column` | `.about-section .about-image-column` (L373); `.about-section .about-content, .about-section .about-image-column` (L2315) | Candidate; inspect structure/cascade |
| `about-layout` | 741:2.1 `core/columns` | `.about-section .about-layout` (L286); `.about-section .about-layout > .wp-block-column` (L304); `.about-section .about-layout` (L2205); `.about-section .about-layout` (L2307); `.about-section .about-layout` (L2750) | Candidate; inspect structure/cascade |
| `about-section` | 741:2 `core/group` | `.hero-section, .about-section, .services-section` (L119); `.hero-section.alignfull, .about-section.alignfull, .services-section.alignfull` (L125); `.about-section` (L275); `.about-section .about-layout` (L286); `.about-section .about-layout > .wp-block-column` (L304); `.about-section .about-content` (L315); `.about-section .about-eyebrow` (L325); `.about-section .about-title` (L340); `.about-section .about-description` (L354); `.about-section .about-description-secondary` (L367); `.about-section .about-image-column` (L373); `.about-section .about-image` (L380); `.about-section .about-image img` (L387); `.about-section` (L2201); `.about-section .about-layout` (L2205); `.about-section .about-title` (L2209); `.about-section .about-description` (L2214); `.about-section` (L2303); `.about-section .about-layout` (L2307); `.about-section .about-content, .about-section .about-image-column` (L2315); `.about-section .about-eyebrow` (L2321); `.about-section .about-title` (L2327); `.about-section .about-description` (L2333); `.about-section .about-description-secondary` (L2339); `.about-section .about-image img` (L2343); `.hero-section, .about-section, .services-section, .faq-section, .contact-cta-section` (L2688); `.about-section` (L2746); `.about-section .about-layout` (L2750); `.about-section .about-eyebrow` (L2754); `.about-section .about-title` (L2758); `.about-section .about-description, .about-section .about-description-secondary` (L2763); `.services-section, .about-section` (L3078) | Candidate; inspect structure/cascade |
| `about-title` | 741:2.1.1.2 `core/heading` | `.about-section .about-title` (L340); `.about-section .about-title` (L2209); `.about-section .about-title` (L2327); `.about-section .about-title` (L2758) | Candidate; inspect structure/cascade |
| `contact-cta-buttons` | 741:7.1.4 `core/buttons` | `.contact-cta-buttons` (L2036); `.contact-cta-buttons` (L2137); `.contact-cta-buttons` (L3045) | Candidate; inspect structure/cascade |
| `contact-cta-description` | 741:7.1.3 `core/paragraph` | `.contact-cta-description` (L2025); `.contact-cta-description` (L2131); `.contact-cta-description` (L3040) | Candidate; inspect structure/cascade |
| `contact-cta-eyebrow` | 741:7.1.1 `core/paragraph` | `.contact-cta-eyebrow` (L2001); `.contact-cta-eyebrow` (L2119) | Candidate; inspect structure/cascade |
| `contact-cta-primary` | 741:7.1.4.1 `core/button` | `.contact-cta-primary .wp-block-button__link` (L2045); `.contact-cta-primary .wp-block-button__link:hover` (L2063); `.contact-cta-primary, .contact-cta-secondary` (L2143); `.contact-cta-primary .wp-block-button__link, .contact-cta-secondary .wp-block-button__link` (L2148) | Candidate; inspect structure/cascade |
| `contact-cta-secondary` | 741:7.1.4.2 `core/button` | `.contact-cta-secondary .wp-block-button__link` (L2071); `.contact-cta-secondary .wp-block-button__link:hover` (L2089); `.contact-cta-primary, .contact-cta-secondary` (L2143); `.contact-cta-primary .wp-block-button__link, .contact-cta-secondary .wp-block-button__link` (L2148) | Candidate; inspect structure/cascade |
| `contact-cta-section` | 741:7 `core/group` | `.contact-cta-section` (L1988); `.contact-cta-section a:focus-visible` (L2097); `.contact-cta-section` (L2104); `.contact-cta-section` (L2115); `.contact-cta-section *, .contact-cta-section *::before, .contact-cta-section *::after` (L2158); `.hero-section, .about-section, .services-section, .faq-section, .contact-cta-section` (L2688); `.contact-cta-section` (L3031); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107) | Candidate; inspect structure/cascade |
| `contact-cta-title` | 741:7.1.2 `core/heading` | `.contact-cta-title` (L2013); `.contact-cta-title` (L2108); `.contact-cta-title` (L2124); `.contact-cta-title` (L3035); `.who-we-serve-title, .how-we-work-title, .faq-title, .contact-cta-title` (L3084) | Candidate; inspect structure/cascade |
| `faq-contact-box` | 741:6.1.1.4 `core/group` | `.faq-contact-box` (L1512); `.faq-contact-box` (L1717); `.faq-contact-box` (L1762); `.faq-contact-box` (L1807); `.faq-contact-box` (L3010) | Candidate; inspect structure/cascade |
| `faq-contact-button` | 741:6.1.1.4.3.1 `core/button` | `.faq-contact-button` (L1546); `.faq-contact-button .wp-block-button__link` (L1550); `.faq-contact-button .wp-block-button__link:hover` (L1574); `.faq-item summary::after, .faq-contact-button .wp-block-button__link` (L1823) | Candidate; inspect structure/cascade |
| `faq-contact-description` | 741:6.1.1.4.2 `core/paragraph` | `.faq-contact-description` (L1533) | Candidate; inspect structure/cascade |
| `faq-contact-title` | 741:6.1.1.4.1 `core/heading` | `.faq-contact-title` (L1523); `.faq-contact-title` (L1767) | Candidate; inspect structure/cascade |
| `faq-intro-column` | 741:6.1.1 `core/column` | `.faq-intro-column` (L1469) | Candidate; inspect structure/cascade |
| `faq-item` | 741:6.1.2.1 `core/details`; 741:6.1.2.2 `core/details`; 741:6.1.2.3 `core/details`; 741:6.1.2.4 `core/details`; 741:6.1.2.5 `core/details`; 741:6.1.2.6 `core/details` | `.faq-item` (L1596); `.faq-item summary` (L1611); `.faq-item summary::-webkit-details-marker` (L1633); `.faq-item summary::marker` (L1637); `.faq-item summary::after` (L1644); `.faq-item[open] summary::after` (L1668); `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` (L1675); `.faq-item summary:focus-visible` (L1691); `.faq-item summary` (L1721); `.faq-item summary` (L1771); `.faq-item summary::after` (L1777); `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` (L1783); `.faq-item summary` (L1811); `.faq-item summary::after, .faq-contact-button .wp-block-button__link` (L1823); `.faq-item summary` (L3015); `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` (L3022); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107) | Candidate; inspect structure/cascade |
| `faq-layout` | 741:6.1 `core/columns` | `.faq-layout` (L1444); `.faq-layout > .wp-block-column` (L1456); `.faq-layout` (L1708); `.faq-layout` (L1740); `.faq-layout` (L2996) | Candidate; inspect structure/cascade |
| `faq-questions-column` | 741:6.1.2 `core/column` | `.faq-questions-column` (L1585) | Candidate; inspect structure/cascade |
| `hero-content` | 1244:1.4.1.1 `core/group` | `.hero-section .hero-container, .hero-section .hero-content` (L166); `.hero-section .hero-title, .hero-section .hero-content h1` (L207); `.hero-section .hero-description, .hero-section .hero-content > p` (L223); `.hero-section .hero-container, .hero-section .hero-content` (L2181); `.hero-section .hero-title, .hero-section .hero-content h1` (L2186); `.hero-section .hero-description, .hero-section .hero-content > p` (L2192); `.hero-section .hero-container, .hero-section .hero-content` (L2273); `.hero-section .hero-title, .hero-section .hero-content h1` (L2278); `.hero-section .hero-description, .hero-section .hero-content > p` (L2285); `.hero-section .hero-container, .hero-section .hero-content` (L2704); `.hero-section .hero-title, .hero-section .hero-content h1` (L2717); `.hero-section .hero-description, .hero-section .hero-content > p` (L2726); `.hero-section .hero-title, .hero-section .hero-content h1` (L3073) | Candidate; inspect structure/cascade |
| `hero-section` | 741:1 `core/cover` | `.hero-section, .about-section, .services-section` (L119); `.hero-section.alignfull, .about-section.alignfull, .services-section.alignfull` (L125); `.hero-section` (L150); `.hero-section .hero-container, .hero-section .hero-content` (L166); `.hero-section .hero-eyebrow` (L192); `.hero-section .hero-title, .hero-section .hero-content h1` (L207); `.hero-section .hero-description, .hero-section .hero-content > p` (L223); `.hero-section .hero-actions` (L238); `.hero-section .hero-button` (L248); `.hero-section` (L2176); `.hero-section .hero-container, .hero-section .hero-content` (L2181); `.hero-section .hero-title, .hero-section .hero-content h1` (L2186); `.hero-section .hero-description, .hero-section .hero-content > p` (L2192); `.hero-section` (L2268); `.hero-section .hero-container, .hero-section .hero-content` (L2273); `.hero-section .hero-title, .hero-section .hero-content h1` (L2278); `.hero-section .hero-description, .hero-section .hero-content > p` (L2285); `.hero-section .hero-eyebrow` (L2291); `.hero-section .hero-button` (L2296); `.hero-section .hero-container` (L2614); `.hero-section .hero-title` (L2619); `.hero-section .hero-description` (L2626); `.hero-section .hero-actions` (L2632); `.hero-section .hero-container` (L2637); `.hero-section .hero-title` (L2641); `.hero-section .hero-description` (L2645); `.hero-section .hero-container` (L2651); `.hero-section .hero-title` (L2655); `.hero-section .hero-description` (L2660); `.hero-section .hero-actions` (L2666); `.hero-section, .about-section, .services-section, .faq-section, .contact-cta-section` (L2688); `.hero-section` (L2699); `.hero-section .hero-container, .hero-section .hero-content` (L2704); `.hero-section .hero-eyebrow` (L2710); `.hero-section .hero-title, .hero-section .hero-content h1` (L2717); `.hero-section .hero-description, .hero-section .hero-content > p` (L2726); `.hero-section .hero-actions` (L2734); `.hero-section .hero-button` (L2738); `.hero-section` (L3068); `.hero-section .hero-title, .hero-section .hero-content h1` (L3073) | Candidate; inspect structure/cascade |
| `hero-video-overlay` | 741:1 `core/cover`; 1244:1 `core/cover` | `.hero-video-overlay .wp-block-cover__background` (L177) | Candidate; inspect structure/cascade |
| `how-we-work-container` | 741:5.1 `core/group` | No matching class token in local CSS | No local custom selector |
| `how-we-work-eyebrow` | 741:5.1.1.1 `core/paragraph` | `.how-we-work-eyebrow` (L1124); `.how-we-work-eyebrow` (L2915) | Candidate; inspect structure/cascade |
| `how-we-work-header` | 741:5.1.1 `core/group` | `.how-we-work-header` (L1117); `.how-we-work-header` (L1255); `.how-we-work-header` (L2911) | Candidate; inspect structure/cascade |
| `how-we-work-number` | 741:5.1.2.1.1 `core/paragraph`; 741:5.1.2.2.1 `core/paragraph`; 741:5.1.2.3.1 `core/paragraph` | `.how-we-work-number` (L1200); `.how-we-work-number` (L1267); `.how-we-work-step .how-we-work-number` (L1320); `.how-we-work-step .how-we-work-number` (L1383); `.how-we-work-step .how-we-work-number` (L2952) | Candidate; inspect structure/cascade |
| `how-we-work-section` | 741:5 `core/group` | No matching class token in local CSS | No local custom selector |
| `how-we-work-step` | 741:5.1.2.1 `core/column`; 741:5.1.2.2 `core/column`; 741:5.1.2.3 `core/column` | `.how-we-work-step` (L1182); `.how-we-work-step:not(:first-child)` (L1191); `.how-we-work-step` (L1263); `.how-we-work-step` (L1302); `.how-we-work-step .how-we-work-number` (L1320); `.how-we-work-step .how-we-work-step-title` (L1338); `.how-we-work-step .how-we-work-step-description` (L1353); `.how-we-work-step:last-child` (L1368); `.how-we-work-step` (L1378); `.how-we-work-step .how-we-work-number` (L1383); `.how-we-work-step .how-we-work-step-title` (L1387); `.how-we-work-step .how-we-work-step-description` (L1391); `.how-we-work-steps, .how-we-work-step` (L1401); `.how-we-work-steps, .how-we-work-step` (L1837); `.how-we-work-step` (L2939); `.how-we-work-step .how-we-work-number` (L2952); `.how-we-work-step .how-we-work-step-title` (L2965); `.how-we-work-step .how-we-work-step-description` (L2975); `.how-we-work-step:last-child` (L2985); `.how-we-work-step` (L3091) | Candidate; inspect structure/cascade |
| `how-we-work-step-description` | 741:5.1.2.1.3 `core/paragraph`; 741:5.1.2.2.3 `core/paragraph`; 741:5.1.2.3.3 `core/paragraph` | `.how-we-work-step-description` (L1237); `.how-we-work-step-description` (L1276); `.how-we-work-step .how-we-work-step-description` (L1353); `.how-we-work-step .how-we-work-step-description` (L1391); `.how-we-work-step .how-we-work-step-description` (L2975) | Candidate; inspect structure/cascade |
| `how-we-work-step-title` | 741:5.1.2.1.2 `core/heading`; 741:5.1.2.2.2 `core/heading`; 741:5.1.2.3.2 `core/heading` | `.how-we-work-step-title` (L1222); `.how-we-work-step-title` (L1272); `.how-we-work-step .how-we-work-step-title` (L1338); `.how-we-work-step .how-we-work-step-title` (L1387); `.how-we-work-step .how-we-work-step-title` (L2965) | Candidate; inspect structure/cascade |
| `how-we-work-steps` | 741:5.1.2 `core/columns` | `.how-we-work-steps` (L1159); `.how-we-work-steps > .wp-block-column` (L1169); `.how-we-work-steps` (L1293); `.how-we-work-steps, .how-we-work-step` (L1401); `.how-we-work-steps, .how-we-work-step` (L1837); `.how-we-work-steps` (L2932) | Candidate; inspect structure/cascade |
| `how-we-work-title` | 741:5.1.1.2 `core/heading` | `.how-we-work-title` (L1135); `.how-we-work-title` (L1259); `.how-we-work-title` (L2920); `.who-we-serve-title, .how-we-work-title, .faq-title, .contact-cta-title` (L3084) | Candidate; inspect structure/cascade |
| `is-style-default` | 1244:1.4.1.1.1 `core/paragraph`; 1244:1.4.1.1.2 `core/heading` | No matching class token in local CSS | No local custom selector |
| `service-card` | 556:2.1.2.1 `core/column`; 556:2.1.2.2 `core/column`; 556:2.1.2.3 `core/column`; 556:2.1.2.4 `core/column`; 741:3.2.1.1 `core/group`; 741:3.2.1.2 `core/group`; 741:3.2.2.1 `core/group`; 741:3.2.2.2 `core/group` | `.services-section .service-card` (L513); `.services-section .service-card > *` (L548); `.services-section .service-card .service-icon` (L555); `.services-section .service-card .service-icon svg` (L582); `.services-section .service-card:hover` (L661); `.services-section .service-card` (L678); `.services-section .service-card` (L700); `.services-section .service-card` (L2243); `.services-section .service-card` (L2387); `.services-section .service-card, .services-section .service-card a` (L2596); `.services-section .service-card` (L2811); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107); `.who-we-serve-card:hover, .who-we-serve-card-inner:hover, .services-section .service-card:hover` (L3116); `.service-card` (L3576); `.service-card:hover` (L3595); `.service-card:hover .service-card-image img` (L3625); `.service-card` (L3836); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3909); `.service-card:hover, .service-card:hover .service-card-image img` (L3915); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3928); `.service-card:hover, .service-card-link .wp-block-button__link:hover` (L3934) | Candidate; inspect structure/cascade |
| `service-card-category` | 556:2.1.2.1.2 `core/paragraph`; 556:2.1.2.2.2 `core/paragraph`; 556:2.1.2.3.2 `core/paragraph`; 556:2.1.2.4.2 `core/paragraph` | `.service-card-category` (L3634); `.service-card-category` (L3783); `.service-card-category` (L3844) | Candidate; inspect structure/cascade |
| `service-card-description` | 556:2.1.2.1.4 `core/paragraph`; 556:2.1.2.2.4 `core/paragraph`; 556:2.1.2.3.4 `core/paragraph`; 556:2.1.2.4.4 `core/paragraph`; 741:3.2.1.1.3 `core/paragraph`; 741:3.2.1.2.3 `core/paragraph`; 741:3.2.2.1.3 `core/paragraph`; 741:3.2.2.2.3 `core/paragraph` | `.services-section .service-card-description` (L615); `.services-section .service-card-description` (L714); `.services-section .service-card-description` (L2402); `.services-section .service-card-description` (L2826); `.service-card-description` (L3664); `.service-card-title, .service-card-description` (L3788); `.service-card-description` (L3854) | Candidate; inspect structure/cascade |
| `service-card-features` | 556:2.1.2.1.5 `core/list`; 556:2.1.2.2.5 `core/list`; 556:2.1.2.3.5 `core/list`; 556:2.1.2.4.5 `core/list` | `.service-card-features` (L3679); `.service-card-features li` (L3693); `.service-card-features li::before` (L3699); `.service-card-features li:last-child` (L3710); `.service-card-features` (L3794); `.service-card-features` (L3860); `.service-card-features li` (L3867) | Candidate; inspect structure/cascade |
| `service-card-image` | 556:2.1.2.1.1 `core/image`; 556:2.1.2.2.1 `core/image`; 556:2.1.2.3.1 `core/image`; 556:2.1.2.4.1 `core/image` | `.service-card-image` (L3606); `.service-card-image img` (L3615); `.service-card:hover .service-card-image img` (L3625); `.service-card-image` (L3840); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3909); `.service-card:hover, .service-card:hover .service-card-image img` (L3915); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3928) | Candidate; inspect structure/cascade |
| `service-card-link` | 556:2.1.2.1.6 `core/buttons`; 556:2.1.2.2.6 `core/buttons`; 556:2.1.2.3.6 `core/buttons`; 556:2.1.2.4.6 `core/buttons`; 741:3.2.1.1.4 `core/paragraph`; 741:3.2.1.2.4 `core/paragraph`; 741:3.2.2.1.4 `core/paragraph`; 741:3.2.2.2.4 `core/paragraph` | `.services-section .service-card-link` (L631); `.services-section .service-card-link a` (L643); `.services-section .service-card-link a:hover` (L652); `.services-section .service-card-link` (L2831); `.service-card-link` (L3719); `.service-card-link .wp-block-button__link` (L3724); `.service-card-link .wp-block-button__link:hover` (L3754); `.service-card-link` (L3799); `.service-card-link` (L3871); `.service-card-link .wp-block-button__link` (L3875); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3909); `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` (L3928); `.service-card:hover, .service-card-link .wp-block-button__link:hover` (L3934) | Candidate; inspect structure/cascade |
| `service-card-title` | 556:2.1.2.1.3 `core/heading`; 556:2.1.2.2.3 `core/heading`; 556:2.1.2.3.3 `core/heading`; 556:2.1.2.4.3 `core/heading`; 741:3.2.1.1.2 `core/heading`; 741:3.2.1.2.2 `core/heading`; 741:3.2.2.1.2 `core/heading`; 741:3.2.2.2.2 `core/heading` | `.services-section .service-card-title` (L599); `.services-section .service-card-title` (L688); `.services-section .service-card-title` (L710); `.services-section .service-card-title` (L2252); `.services-section .service-card-title` (L2398); `.services-section .service-card-title` (L2821); `.service-card-title` (L3649); `.service-card-title` (L3779); `.service-card-title, .service-card-description` (L3788); `.service-card-title` (L3848); `.service-card-title` (L3897) | Candidate; inspect structure/cascade |
| `service-column` | 741:3.2.1 `core/column`; 741:3.2.2 `core/column` | `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2238); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2379); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2802) | Candidate; inspect structure/cascade |
| `services-eyebrow` | 741:3.1.1 `core/paragraph` | `.services-section .services-eyebrow` (L456); `.services-section .services-eyebrow` (L2780) | Candidate; inspect structure/cascade |
| `services-grid` | 741:3.2 `core/columns` | `.services-section .services-grid` (L2234); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2238); `.services-section .services-grid` (L2374); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2379); `.services-section .services-grid` (L2796); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2802) | Candidate; inspect structure/cascade |
| `services-header` | 741:3.1 `core/group` | `.services-section .services-header` (L447); `.services-section .services-header` (L2230); `.services-section .services-header` (L2358); `.services-section .services-header` (L2776) | Candidate; inspect structure/cascade |
| `services-hero-container` | 556:1.1.1.1 `core/group` | `.services-hero-container` (L3168); `.services-hero-container` (L3386) | Candidate; inspect structure/cascade |
| `services-hero-content` | 556:1.1.1 `core/column` | `.services-hero-content` (L3163) | Candidate; inspect structure/cascade |
| `services-hero-description` | 556:1.1.1.1.3 `core/paragraph` | `.services-hero-description` (L3209); `.services-hero-description` (L3350); `.services-hero-description` (L3404) | Candidate; inspect structure/cascade |
| `services-hero-eyebrow` | 556:1.1.1.1.1 `core/paragraph` | `.services-hero-eyebrow` (L3177); `.services-hero-eyebrow` (L3390) | Candidate; inspect structure/cascade |
| `services-hero-image` | 556:1.1.2.1 `core/image` | `.services-hero-image` (L3299); `.services-hero-image img` (L3309); `.services-hero-image:hover img` (L3324); `.services-hero-image img` (L3358); `.services-hero-image img` (L3422); `.services-hero-button .wp-block-button__link, .services-hero-image img` (L3450); `.services-hero-image:hover img` (L3459); `.services-hero-image img` (L3468); `.services-hero-image img` (L3483) | Candidate; inspect structure/cascade |
| `services-hero-image-column` | 556:1.1.2 `core/column` | `.services-hero-image-column` (L3288) | Candidate; inspect structure/cascade |
| `services-hero-layout` | 556:1.1 `core/columns` | `.services-hero-layout` (L3141); `.services-hero-layout > .wp-block-column` (L3154); `.services-hero-layout` (L3339); `.services-hero-layout` (L3374); `.services-hero-layout > .wp-block-column` (L3381); `.services-hero-layout` (L3441) | Candidate; inspect structure/cascade |
| `services-hero-secondary` | 556:1.1.1.1.4 `core/paragraph` | `.services-hero-secondary` (L3223); `.services-hero-secondary` (L3354); `.services-hero-secondary` (L3410) | Candidate; inspect structure/cascade |
| `services-hero-section` | 556:1 `core/group` | `.services-hero-section` (L3132); `.services-hero-section` (L3335); `.services-hero-section` (L3370); `.services-hero-section` (L3433) | Candidate; inspect structure/cascade |
| `services-hero-title` | 556:1.1.1.1.2 `core/heading` | `.services-hero-title` (L3191); `.services-hero-title` (L3344); `.services-hero-title` (L3395); `.services-hero-title` (L3437) | Candidate; inspect structure/cascade |
| `services-intro` | 741:3.1.3 `core/paragraph` | `.services-section .services-intro` (L486); `.services-section .services-intro` (L2367); `.services-section .services-intro` (L2791) | Candidate; inspect structure/cascade |
| `services-overview-container` | 556:2.1 `core/group` | `.services-overview-container` (L3505); `.services-overview-container` (L3771) | Candidate; inspect structure/cascade |
| `services-overview-description` | 556:2.1.1.3 `core/paragraph` | `.services-overview-description` (L3541); `.services-overview-description` (L3826) | Candidate; inspect structure/cascade |
| `services-overview-eyebrow` | 556:2.1.1.1 `core/paragraph` | `.services-overview-eyebrow` (L3521) | Candidate; inspect structure/cascade |
| `services-overview-grid` | 556:2.1.2 `core/columns` | `.services-overview-grid` (L3555); `.services-overview-grid > .wp-block-column` (L3564); `.services-overview-grid` (L3775); `.services-overview-grid` (L3831) | Candidate; inspect structure/cascade |
| `services-overview-header` | 556:2.1.1 `core/group` | `.services-overview-header` (L3516); `.services-overview-header` (L3816) | Candidate; inspect structure/cascade |
| `services-overview-section` | 556:2 `core/group` | `.services-overview-section` (L3500); `.services-overview-section` (L3767); `.services-overview-section` (L3812); `.services-overview-section` (L3888) | Candidate; inspect structure/cascade |
| `services-overview-title` | 556:2.1.1.2 `core/heading` | `.services-overview-title` (L3531); `.services-overview-title` (L3820); `.services-overview-title` (L3893) | Candidate; inspect structure/cascade |
| `services-section` | 741:3 `core/group` | `.hero-section, .about-section, .services-section` (L119); `.hero-section.alignfull, .about-section.alignfull, .services-section.alignfull` (L125); `.services-section` (L435); `.services-section .services-header` (L447); `.services-section .services-eyebrow` (L456); `.services-section .services-title` (L471); `.services-section .services-intro` (L486); `.services-section .service-card` (L513); `.services-section .service-card > *` (L548); `.services-section .service-card .service-icon` (L555); `.services-section .service-card .service-icon svg` (L582); `.services-section .service-card-title` (L599); `.services-section .service-card-description` (L615); `.services-section .service-card-link` (L631); `.services-section .service-card-link a` (L643); `.services-section .service-card-link a:hover` (L652); `.services-section .service-card:hover` (L661); `.services-section .service-card` (L678); `.services-section .service-card-title` (L688); `.services-section .service-card` (L700); `.services-section .service-card-title` (L710); `.services-section .service-card-description` (L714); `.services-section` (L2222); `.services-section .services-title` (L2226); `.services-section .services-header` (L2230); `.services-section .services-grid` (L2234); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2238); `.services-section .service-card` (L2243); `.services-section .service-card-title` (L2252); `.services-section` (L2354); `.services-section .services-header` (L2358); `.services-section .services-title` (L2362); `.services-section .services-intro` (L2367); `.services-section .services-grid` (L2374); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2379); `.services-section .service-card` (L2387); `.services-section .service-card-title` (L2398); `.services-section .service-card-description` (L2402); `.services-section .service-icon` (L2407); `.services-section .service-card, .services-section .service-card a` (L2596); `.hero-section, .about-section, .services-section, .faq-section, .contact-cta-section` (L2688); `.services-section` (L2772); `.services-section .services-header` (L2776); `.services-section .services-eyebrow` (L2780); `.services-section .services-title` (L2785); `.services-section .services-intro` (L2791); `.services-section .services-grid` (L2796); `.services-section .services-grid > .wp-block-column, .services-section .service-column` (L2802); `.services-section .service-card` (L2811); `.services-section .service-card-title` (L2821); `.services-section .service-card-description` (L2826); `.services-section .service-card-link` (L2831); `.services-section, .about-section` (L3078); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107); `.who-we-serve-card:hover, .who-we-serve-card-inner:hover, .services-section .service-card:hover` (L3116) | Candidate; inspect structure/cascade |
| `services-title` | 741:3.1.2 `core/heading` | `.services-section .services-title` (L471); `.services-section .services-title` (L2226); `.services-section .services-title` (L2362); `.services-section .services-title` (L2785) | Candidate; inspect structure/cascade |
| `syd-contact` | 553:3.1.1 `core/column` | `.syd-contact div.wpforms-container-full .wpforms-form button[type="submit"]` (L1894) | Candidate; inspect structure/cascade |
| `who-we-serve-card` | 741:4.2.1 `core/column` | `.who-we-serve-list > .wp-block-column > .who-we-serve-card:not(:last-child)` (L805); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L814); `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` (L839); `.who-we-serve-card > .who-we-serve-image` (L850); `.who-we-serve-card > .who-we-serve-content` (L891); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L954); `.who-we-serve-card > .who-we-serve-content` (L971); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L1009); `.who-we-serve-card > .who-we-serve-content` (L1026); `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` (L1041); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L1854); `.who-we-serve-card > .who-we-serve-content` (L1865); `.who-we-serve-card` (L1877); `.who-we-serve-card:hover` (L1881); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L2862); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107); `.who-we-serve-card:hover, .who-we-serve-card-inner:hover, .services-section .service-card:hover` (L3116) | Candidate; inspect structure/cascade |
| `who-we-serve-card-description` | 741:4.2.1.1.2.2 `core/paragraph`; 741:4.2.1.2.2.2 `core/paragraph`; 741:4.2.1.3.2.2 `core/paragraph`; 741:4.2.1.4.2.2 `core/paragraph` | `.who-we-serve-card-description` (L929); `.who-we-serve-card-description` (L1036); `.who-we-serve-card-description` (L2904) | Candidate; inspect structure/cascade |
| `who-we-serve-card-inner` | 741:4.2.1.1 `core/columns`; 741:4.2.1.2 `core/columns`; 741:4.2.1.3 `core/columns`; 741:4.2.1.4 `core/columns` | `.who-we-serve-card-inner` (L1049); `.who-we-serve-card-inner:hover` (L1076); `.who-we-serve-card-inner` (L1086); `.who-we-serve-card-inner` (L1094); `.who-we-serve-card-inner` (L2868); `.who-we-serve-image, .who-we-serve-card-inner .who-we-serve-image` (L2877); `.who-we-serve-content, .who-we-serve-card-inner .who-we-serve-content` (L2892); `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` (L3107); `.who-we-serve-card:hover, .who-we-serve-card-inner:hover, .services-section .service-card:hover` (L3116) | Candidate; inspect structure/cascade |
| `who-we-serve-card-title` | 741:4.2.1.1.2.1 `core/heading`; 741:4.2.1.2.2.1 `core/heading`; 741:4.2.1.3.2.1 `core/heading`; 741:4.2.1.4.2.1 `core/heading` | `.who-we-serve-card-title` (L917); `.who-we-serve-card-title` (L967); `.who-we-serve-card-title` (L1030); `.who-we-serve-card-title` (L2898) | Candidate; inspect structure/cascade |
| `who-we-serve-content` | 741:4.2.1.1.2 `core/column`; 741:4.2.1.2.2 `core/column`; 741:4.2.1.3.2 `core/column`; 741:4.2.1.4.2 `core/column` | `.who-we-serve-card > .who-we-serve-content` (L891); `.who-we-serve-card > .who-we-serve-content` (L971); `.who-we-serve-card > .who-we-serve-content` (L1026); `.who-we-serve-card > .who-we-serve-content` (L1865); `.who-we-serve-content, .who-we-serve-card-inner .who-we-serve-content` (L2892) | Candidate; inspect structure/cascade |
| `who-we-serve-eyebrow` | 741:4.1.1 `core/paragraph` | `.who-we-serve-eyebrow` (L740); `.who-we-serve-eyebrow` (L987); `.who-we-serve-eyebrow` (L2841) | Candidate; inspect structure/cascade |
| `who-we-serve-header` | 741:4.1 `core/group` | `.who-we-serve-header` (L733); `.who-we-serve-header` (L946); `.who-we-serve-header` (L983); `.who-we-serve-header` (L2837) | Candidate; inspect structure/cascade |
| `who-we-serve-image` | 741:4.2.1.1.1 `core/column`; 741:4.2.1.2.1 `core/column`; 741:4.2.1.3.1 `core/column`; 741:4.2.1.4.1 `core/column` | `.who-we-serve-card > .who-we-serve-image` (L850); `.who-we-serve-image figure, .who-we-serve-img` (L858); `.who-we-serve-image img, .who-we-serve-img img` (L867); `.who-we-serve-image .wp-block-image` (L882); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L960); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L1016); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L1858); `.who-we-serve-image, .who-we-serve-card-inner .who-we-serve-image` (L2877); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L2883); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L3096) | Candidate; inspect structure/cascade |
| `who-we-serve-img` | 741:4.2.1.1.1.1 `core/image`; 741:4.2.1.2.1.1 `core/image`; 741:4.2.1.3.1.1 `core/image`; 741:4.2.1.4.1.1 `core/image` | `.who-we-serve-image figure, .who-we-serve-img` (L858); `.who-we-serve-image img, .who-we-serve-img img` (L867); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L960); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L1016); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L1858); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L2883); `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` (L3096) | Candidate; inspect structure/cascade |
| `who-we-serve-intro` | 741:4.1.4 `core/paragraph` | `.who-we-serve-intro` (L770); `.who-we-serve-intro` (L1004); `.who-we-serve-intro` (L2857) | Candidate; inspect structure/cascade |
| `who-we-serve-list` | 741:4.2 `core/columns` | `.who-we-serve-list` (L787); `.who-we-serve-list > .wp-block-column` (L794); `.who-we-serve-list > .wp-block-column > .who-we-serve-card:not(:last-child)` (L805); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L814); `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` (L839); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L954); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L1009); `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` (L1041); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L1854); `.who-we-serve-list > .wp-block-column > .who-we-serve-card` (L2862) | Candidate; inspect structure/cascade |
| `who-we-serve-section` | 741:4 `core/group` | No matching class token in local CSS | No local custom selector |
| `who-we-serve-subtitle` | 741:4.1.3 `core/paragraph` | `.who-we-serve-subtitle` (L761); `.who-we-serve-subtitle` (L999); `.who-we-serve-subtitle` (L2852) | Candidate; inspect structure/cascade |
| `who-we-serve-title` | 741:4.1.2 `core/heading` | `.who-we-serve-title` (L751); `.who-we-serve-title` (L950); `.who-we-serve-title` (L992); `.who-we-serve-title` (L1850); `.who-we-serve-title` (L2846); `.who-we-serve-title, .how-we-work-title, .faq-title, .contact-cta-title` (L3084) | Candidate; inspect structure/cascade |

## Confirmed mismatches and potential conflicts

1. **Homepage icon typo:** four aThemes icons declare literal `.service-icon` (leading dot). CSS `.service-icon` targets token `service-icon`, not `.service-icon`. The extracted markup remains unchanged.
2. **Who We Serve structure mismatch:** exported page 741 has `.who-we-serve-list > .wp-block-column.who-we-serve-card > .who-we-serve-card-inner`. CSS expects `.who-we-serve-list > .wp-block-column > .who-we-serve-card`. Outer-card grid, padding, spacing and hover selectors with that chain cannot match; inner-wrapper rules still can. Image/content columns are children of the inner wrapper, so `.who-we-serve-card > .who-we-serve-image/content` rules also miss.
3. **Hero hooks and inline sizing:** page 741 has hero-section/hero-video-overlay, but lacks the inner hero-container/content/title/description/actions/button classes. Many hero CSS rules do not reach its generic blocks. Its Cover has saved inline min-height:865px, which outranks ordinary 680/620/580px CSS min-height declarations.
4. **FAQ/CTA hooks missing:** page 741 has FAQ inner layout and Details classes but no faq-section/eyebrow/title/description classes. CTA has no contact-cta-container. Missing hooks do not automatically require new CSS; inline/preset styles may supply the intended presentation.
5. **Two service-card designs share names:** pages 741 and 556 use the same card/title/description/link tokens. Scoped homepage declarations coexist with later unscoped overview rules, including overflow:hidden and typography. Global changes affect both pages; fixed desktop/tablet homepage heights can clip growing content.
6. **Ineffective card size overrides:** homepage cards retain earlier important 280px desktop/270px tablet sizing; later ordinary 250px/230px declarations lose. Final mobile important rules set auto height and 220px minimum. Ordinary mobile 42px icon declarations lose to earlier important 44px rules where the icon selector matches.
7. **Services image crop:** later unconditional important 5:4 ratio defeats earlier tablet 4:5; mobile resets to 16:9. Image radius ends at 9px while its wrapper remains 12px.
8. **Small-mobile overrides:** earlier ≤380px FAQ padding and process font refinements lose to later ≤767px rules at equal specificity. A narrower media query does not increase specificity.
9. **Inline attributes and generated styles:** Group backgrounds, column flex-basis, spacing, font settings and plugin desktop/tablet/mobile attributes coexist with custom CSS. Important rules can override ordinary inline styles; other conflicts require runtime generated CSS and source-order inspection.
10. **Global/theme scope:** body typography/overflow, global image/form rules, outline-button styles, footer rules and all matching desktop submenus extend beyond these page sections. Preserve their wider dependencies.

## Additional CSS potentially needed — review only

- Verify intended styling for the missing homepage hero and FAQ hooks before proposing changes to class placement or CSS. The mismatch is established; intended appearance is not.
- Correctly scoped audience-card layout may be needed to match the exported hierarchy; inspect existing inner-wrapper layout first.
- Published empty-content service pages have no Gutenberg components to style. Theme templates or later content may exist outside this export.
- About page uses mostly core/plugin settings rather than about-* classes. That is not proof of missing CSS.
- No new CSS is implemented or proposed as replacement code in this report.

## CSS class tokens absent from all saved page HTML

These have no identifiable match in this export; theme/plugin/runtime output or other pages may supply them. Do not delete on this evidence alone.

- `at-block-flex-container` — first CSS mention L1934.
- `center-mobile` — first CSS mention L2418.
- `contact-cta-container` — first CSS mention L1995.
- `current-menu-item` — first CSS mention L2524.
- `faq-description` — first CSS mention L1497.
- `faq-eyebrow` — first CSS mention L1474.
- `faq-section` — first CSS mention L1423.
- `faq-title` — first CSS mention L1486.
- `footer-widget` — first CSS mention L1920.
- `grecaptcha-badge` — first CSS mention L1907.
- `has-background-image-overlay` — first CSS mention L1934.
- `has-sticky-header` — first CSS mention L93.
- `header-search-form` — first CSS mention L100.
- `hero-actions` — first CSS mention L238.
- `hero-button` — first CSS mention L248.
- `hero-container` — first CSS mention L166.
- `hero-description` — first CSS mention L223.
- `hero-eyebrow` — first CSS mention L192.
- `hero-title` — first CSS mention L207.
- `home` — first CSS mention L87.
- `how-we-work-intro` — first CSS mention L1145.
- `is-style-outline` — first CSS mention L1940.
- `main-header-menu` — first CSS mention L2434.
- `main-navigation` — first CSS mention L2434.
- `main-page-title` — first CSS mention L2579.
- `menu-item-has-children` — first CSS mention L2536.
- `row` — first CSS mention L1913.
- `s-contact-form` — first CSS mention L1913.
- `service-icon` — first CSS mention L555.
- `services-hero-actions` — first CSS mention L3237.
- `services-hero-button` — first CSS mention L3249.
- `shfb` — first CSS mention L100.
- `shfb-main_header_row` — first CSS mention L87.
- `sticky-header-active` — first CSS mention L93.
- `stretch-left` — first CSS mention L1972.
- `stretch-right` — first CSS mention L1964.
- `sub-menu` — first CSS mention L2434.
- `who-we-serve-number` — first CSS mention L905.
- `widget-title` — first CSS mention L1927.
- `wp-block-paragraph` — first CSS mention L1675.
- `wpforms-container-full` — first CSS mention L1894.
- `wpforms-form` — first CSS mention L1894.
- `zindex10` — first CSS mention L1953.

## Saved HTML class inventory by page

This includes generated/style/plugin classes, not only Additional CSS Classes.

### Page 3 — Privacy Policy

`wp-block-heading`, `wp-block-list`

### Page 401 — About

`alignfull`, `has-background`, `has-background-dim`, `has-custom-border`, `has-link-color`, `has-regular-font-size`, `has-small-font-size`, `has-text-align-center`, `has-text-color`, `has-white-background-color`, `is-vertically-aligned-bottom`, `is-vertically-aligned-center`, `is-vertically-aligned-top`, `size-full`, `size-large`, `wp-block-button`, `wp-block-button__link`, `wp-block-buttons`, `wp-block-column`, `wp-block-columns`, `wp-block-cover`, `wp-block-cover__background`, `wp-block-cover__image-background`, `wp-block-cover__inner-container`, `wp-block-group`, `wp-block-heading`, `wp-block-image`, `wp-block-list`, `wp-block-spacer`, `wp-element-button`, `wp-image-1076`, `wp-image-1105`, `wp-image-1126`

### Page 553 — Contact

`alignfull`, `alignwide`, `has-background`, `has-background-dim`, `has-custom-content-position`, `has-global-color-9-background-color`, `has-link-color`, `has-text-color`, `is-position-center-left`, `is-vertically-aligned-center`, `syd-contact`, `wp-block-column`, `wp-block-columns`, `wp-block-cover`, `wp-block-cover__background`, `wp-block-cover__image-background`, `wp-block-cover__inner-container`, `wp-block-group`, `wp-block-heading`, `wp-image-1147`

### Page 556 — Services

`alignfull`, `alignwide`, `has-background`, `has-global-color-9-background-color`, `has-text-align-left`, `service-card`, `service-card-category`, `service-card-description`, `service-card-features`, `service-card-image`, `service-card-link`, `service-card-title`, `services-hero-container`, `services-hero-content`, `services-hero-description`, `services-hero-eyebrow`, `services-hero-image`, `services-hero-image-column`, `services-hero-layout`, `services-hero-secondary`, `services-hero-section`, `services-hero-title`, `services-overview-container`, `services-overview-description`, `services-overview-eyebrow`, `services-overview-grid`, `services-overview-header`, `services-overview-section`, `services-overview-title`, `size-large`, `wp-block-button`, `wp-block-button__link`, `wp-block-buttons`, `wp-block-column`, `wp-block-columns`, `wp-block-group`, `wp-block-heading`, `wp-block-image`, `wp-block-list`, `wp-element-button`, `wp-image-1477`, `wp-image-1496`, `wp-image-1497`, `wp-image-1498`, `wp-image-1500`

### Page 741 — My front page

`about-content`, `about-description`, `about-description-secondary`, `about-eyebrow`, `about-image`, `about-image-column`, `about-layout`, `about-section`, `about-title`, `alignfull`, `alignwide`, `contact-cta-buttons`, `contact-cta-description`, `contact-cta-eyebrow`, `contact-cta-primary`, `contact-cta-secondary`, `contact-cta-section`, `contact-cta-title`, `faq-contact-box`, `faq-contact-button`, `faq-contact-description`, `faq-contact-title`, `faq-intro-column`, `faq-item`, `faq-layout`, `faq-questions-column`, `has-background`, `has-background-dim`, `has-background-dim-10`, `has-border-color`, `has-custom-border`, `has-custom-font-size`, `has-global-color-1-color`, `has-global-color-9-background-color`, `has-global-color-9-color`, `has-link-color`, `has-medium-font-size`, `has-regular-font-size`, `has-small-font-size`, `has-text-color`, `has-white-background-color`, `hero-section`, `hero-video-overlay`, `how-we-work-container`, `how-we-work-eyebrow`, `how-we-work-header`, `how-we-work-number`, `how-we-work-section`, `how-we-work-step`, `how-we-work-step-description`, `how-we-work-step-title`, `how-we-work-steps`, `how-we-work-title`, `intrinsic-ignore`, `is-light`, `service-card`, `service-card-description`, `service-card-link`, `service-card-title`, `service-column`, `services-eyebrow`, `services-grid`, `services-header`, `services-intro`, `services-section`, `services-title`, `size-large`, `who-we-serve-card`, `who-we-serve-card-description`, `who-we-serve-card-inner`, `who-we-serve-card-title`, `who-we-serve-content`, `who-we-serve-eyebrow`, `who-we-serve-header`, `who-we-serve-image`, `who-we-serve-img`, `who-we-serve-intro`, `who-we-serve-list`, `who-we-serve-section`, `who-we-serve-subtitle`, `who-we-serve-title`, `wp-block-button`, `wp-block-button__link`, `wp-block-buttons`, `wp-block-column`, `wp-block-columns`, `wp-block-cover`, `wp-block-cover__background`, `wp-block-cover__inner-container`, `wp-block-cover__video-background`, `wp-block-details`, `wp-block-group`, `wp-block-heading`, `wp-block-image`, `wp-element-button`, `wp-image-1126`, `wp-image-1422`, `wp-image-1424`, `wp-image-1426`, `wp-image-1428`

### Page 1244 — Home – New Design

`alignfull`, `has-background-dim`, `has-background-dim-0`, `has-custom-content-position`, `has-custom-css`, `has-global-color-9-color`, `has-link-color`, `has-regular-font-size`, `has-small-font-size`, `has-text-color`, `hero-content`, `hero-video-overlay`, `intrinsic-ignore`, `is-light`, `is-position-top-left`, `is-style-default`, `wp-block-button`, `wp-block-button__link`, `wp-block-buttons`, `wp-block-cover`, `wp-block-cover__background`, `wp-block-cover__inner-container`, `wp-block-cover__video-background`, `wp-block-group`, `wp-block-heading`, `wp-element-button`

### Page 1454 — Accounting & bookkeeping

None; empty content.

### Page 1456 — Digital Marketing & SEO

None; empty content.

### Page 1458 — Company Profile Development

None; empty content.

### Page 1460 — Procurement & Tender Documentation

None; empty content.

## Selector-level candidate coverage

Each row is a selector list from the source. An absent required class prevents an individual selector from matching these saved page fragments. For comma-separated lists, an absent token in one branch does not rule out the other branches; coverage is aggregated across the list. No missing tokens means a candidate only. This is not full selector execution.

| CSS line | Selector list | Class-token coverage |
|---:|---|---|
| 28 | `:root` | Candidate or global; structure/state unverified |
| 48 | `html` | Candidate or global; structure/state unverified |
| 52 | `body` | Candidate or global; structure/state unverified |
| 57 | `*, *::before, *::after` | Candidate or global; structure/state unverified |
| 63 | `img` | Candidate or global; structure/state unverified |
| 68 | `button, input, textarea, select` | Candidate or global; structure/state unverified |
| 75 | `button, .wp-block-button__link` | Candidate or global; structure/state unverified |
| 87 | `.home .shfb-main_header_row` | Absent tokens: `home`, `shfb-main_header_row` |
| 93 | `.sticky-header-active .has-sticky-header .shfb-main_header_row` | Absent tokens: `has-sticky-header`, `shfb-main_header_row`, `sticky-header-active` |
| 100 | `.shfb .header-search-form` | Absent tokens: `header-search-form`, `shfb` |
| 119 | `.hero-section, .about-section, .services-section` | Candidate or global; structure/state unverified |
| 125 | `.hero-section.alignfull, .about-section.alignfull, .services-section.alignfull` | Candidate or global; structure/state unverified |
| 150 | `.hero-section` | Candidate or global; structure/state unverified |
| 166 | `.hero-section .hero-container, .hero-section .hero-content` | Absent tokens: `hero-container` |
| 177 | `.hero-video-overlay .wp-block-cover__background` | Candidate or global; structure/state unverified |
| 192 | `.hero-section .hero-eyebrow` | Absent tokens: `hero-eyebrow` |
| 207 | `.hero-section .hero-title, .hero-section .hero-content h1` | Absent tokens: `hero-title` |
| 223 | `.hero-section .hero-description, .hero-section .hero-content > p` | Absent tokens: `hero-description` |
| 238 | `.hero-section .hero-actions` | Absent tokens: `hero-actions` |
| 248 | `.hero-section .hero-button` | Absent tokens: `hero-button` |
| 275 | `.about-section` | Candidate or global; structure/state unverified |
| 286 | `.about-section .about-layout` | Candidate or global; structure/state unverified |
| 304 | `.about-section .about-layout > .wp-block-column` | Candidate or global; structure/state unverified |
| 315 | `.about-section .about-content` | Candidate or global; structure/state unverified |
| 325 | `.about-section .about-eyebrow` | Candidate or global; structure/state unverified |
| 340 | `.about-section .about-title` | Candidate or global; structure/state unverified |
| 354 | `.about-section .about-description` | Candidate or global; structure/state unverified |
| 367 | `.about-section .about-description-secondary` | Candidate or global; structure/state unverified |
| 373 | `.about-section .about-image-column` | Candidate or global; structure/state unverified |
| 380 | `.about-section .about-image` | Candidate or global; structure/state unverified |
| 387 | `.about-section .about-image img` | Candidate or global; structure/state unverified |
| 435 | `.services-section` | Candidate or global; structure/state unverified |
| 447 | `.services-section .services-header` | Candidate or global; structure/state unverified |
| 456 | `.services-section .services-eyebrow` | Candidate or global; structure/state unverified |
| 471 | `.services-section .services-title` | Candidate or global; structure/state unverified |
| 486 | `.services-section .services-intro` | Candidate or global; structure/state unverified |
| 513 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 548 | `.services-section .service-card > *` | Candidate or global; structure/state unverified |
| 555 | `.services-section .service-card .service-icon` | Absent tokens: `service-icon` |
| 582 | `.services-section .service-card .service-icon svg` | Absent tokens: `service-icon` |
| 599 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 615 | `.services-section .service-card-description` | Candidate or global; structure/state unverified |
| 631 | `.services-section .service-card-link` | Candidate or global; structure/state unverified |
| 643 | `.services-section .service-card-link a` | Candidate or global; structure/state unverified |
| 652 | `.services-section .service-card-link a:hover` | Candidate or global; structure/state unverified |
| 661 | `.services-section .service-card:hover` | Candidate or global; structure/state unverified |
| 678 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 688 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 700 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 710 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 714 | `.services-section .service-card-description` | Candidate or global; structure/state unverified |
| 733 | `.who-we-serve-header` | Candidate or global; structure/state unverified |
| 740 | `.who-we-serve-eyebrow` | Candidate or global; structure/state unverified |
| 751 | `.who-we-serve-title` | Candidate or global; structure/state unverified |
| 761 | `.who-we-serve-subtitle` | Candidate or global; structure/state unverified |
| 770 | `.who-we-serve-intro` | Candidate or global; structure/state unverified |
| 787 | `.who-we-serve-list` | Candidate or global; structure/state unverified |
| 794 | `.who-we-serve-list > .wp-block-column` | Candidate or global; structure/state unverified |
| 805 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card:not(:last-child)` | Candidate or global; structure/state unverified |
| 814 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | Candidate or global; structure/state unverified |
| 839 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` | Candidate or global; structure/state unverified |
| 850 | `.who-we-serve-card > .who-we-serve-image` | Candidate or global; structure/state unverified |
| 858 | `.who-we-serve-image figure, .who-we-serve-img` | Candidate or global; structure/state unverified |
| 867 | `.who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 882 | `.who-we-serve-image .wp-block-image` | Candidate or global; structure/state unverified |
| 891 | `.who-we-serve-card > .who-we-serve-content` | Candidate or global; structure/state unverified |
| 905 | `.who-we-serve-number` | Absent tokens: `who-we-serve-number` |
| 917 | `.who-we-serve-card-title` | Candidate or global; structure/state unverified |
| 929 | `.who-we-serve-card-description` | Candidate or global; structure/state unverified |
| 946 | `.who-we-serve-header` | Candidate or global; structure/state unverified |
| 950 | `.who-we-serve-title` | Candidate or global; structure/state unverified |
| 954 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | Candidate or global; structure/state unverified |
| 960 | `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 967 | `.who-we-serve-card-title` | Candidate or global; structure/state unverified |
| 971 | `.who-we-serve-card > .who-we-serve-content` | Candidate or global; structure/state unverified |
| 983 | `.who-we-serve-header` | Candidate or global; structure/state unverified |
| 987 | `.who-we-serve-eyebrow` | Candidate or global; structure/state unverified |
| 992 | `.who-we-serve-title` | Candidate or global; structure/state unverified |
| 999 | `.who-we-serve-subtitle` | Candidate or global; structure/state unverified |
| 1004 | `.who-we-serve-intro` | Candidate or global; structure/state unverified |
| 1009 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | Candidate or global; structure/state unverified |
| 1016 | `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 1026 | `.who-we-serve-card > .who-we-serve-content` | Candidate or global; structure/state unverified |
| 1030 | `.who-we-serve-card-title` | Candidate or global; structure/state unverified |
| 1036 | `.who-we-serve-card-description` | Candidate or global; structure/state unverified |
| 1041 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card:hover` | Candidate or global; structure/state unverified |
| 1049 | `.who-we-serve-card-inner` | Candidate or global; structure/state unverified |
| 1076 | `.who-we-serve-card-inner:hover` | Candidate or global; structure/state unverified |
| 1086 | `.who-we-serve-card-inner` | Candidate or global; structure/state unverified |
| 1094 | `.who-we-serve-card-inner` | Candidate or global; structure/state unverified |
| 1117 | `.how-we-work-header` | Candidate or global; structure/state unverified |
| 1124 | `.how-we-work-eyebrow` | Candidate or global; structure/state unverified |
| 1135 | `.how-we-work-title` | Candidate or global; structure/state unverified |
| 1145 | `.how-we-work-intro` | Absent tokens: `how-we-work-intro` |
| 1159 | `.how-we-work-steps` | Candidate or global; structure/state unverified |
| 1169 | `.how-we-work-steps > .wp-block-column` | Candidate or global; structure/state unverified |
| 1182 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 1191 | `.how-we-work-step:not(:first-child)` | Candidate or global; structure/state unverified |
| 1200 | `.how-we-work-number` | Candidate or global; structure/state unverified |
| 1222 | `.how-we-work-step-title` | Candidate or global; structure/state unverified |
| 1237 | `.how-we-work-step-description` | Candidate or global; structure/state unverified |
| 1255 | `.how-we-work-header` | Candidate or global; structure/state unverified |
| 1259 | `.how-we-work-title` | Candidate or global; structure/state unverified |
| 1263 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 1267 | `.how-we-work-number` | Candidate or global; structure/state unverified |
| 1272 | `.how-we-work-step-title` | Candidate or global; structure/state unverified |
| 1276 | `.how-we-work-step-description` | Candidate or global; structure/state unverified |
| 1293 | `.how-we-work-steps` | Candidate or global; structure/state unverified |
| 1302 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 1320 | `.how-we-work-step .how-we-work-number` | Candidate or global; structure/state unverified |
| 1338 | `.how-we-work-step .how-we-work-step-title` | Candidate or global; structure/state unverified |
| 1353 | `.how-we-work-step .how-we-work-step-description` | Candidate or global; structure/state unverified |
| 1368 | `.how-we-work-step:last-child` | Candidate or global; structure/state unverified |
| 1378 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 1383 | `.how-we-work-step .how-we-work-number` | Candidate or global; structure/state unverified |
| 1387 | `.how-we-work-step .how-we-work-step-title` | Candidate or global; structure/state unverified |
| 1391 | `.how-we-work-step .how-we-work-step-description` | Candidate or global; structure/state unverified |
| 1401 | `.how-we-work-steps, .how-we-work-step` | Candidate or global; structure/state unverified |
| 1423 | `.faq-section` | Absent tokens: `faq-section` |
| 1430 | `.faq-section.alignfull` | Absent tokens: `faq-section` |
| 1444 | `.faq-layout` | Candidate or global; structure/state unverified |
| 1456 | `.faq-layout > .wp-block-column` | Candidate or global; structure/state unverified |
| 1469 | `.faq-intro-column` | Candidate or global; structure/state unverified |
| 1474 | `.faq-eyebrow` | Absent tokens: `faq-eyebrow` |
| 1486 | `.faq-title` | Absent tokens: `faq-title` |
| 1497 | `.faq-description` | Absent tokens: `faq-description` |
| 1512 | `.faq-contact-box` | Candidate or global; structure/state unverified |
| 1523 | `.faq-contact-title` | Candidate or global; structure/state unverified |
| 1533 | `.faq-contact-description` | Candidate or global; structure/state unverified |
| 1546 | `.faq-contact-button` | Candidate or global; structure/state unverified |
| 1550 | `.faq-contact-button .wp-block-button__link` | Candidate or global; structure/state unverified |
| 1574 | `.faq-contact-button .wp-block-button__link:hover` | Candidate or global; structure/state unverified |
| 1585 | `.faq-questions-column` | Candidate or global; structure/state unverified |
| 1596 | `.faq-item` | Candidate or global; structure/state unverified |
| 1611 | `.faq-item summary` | Candidate or global; structure/state unverified |
| 1633 | `.faq-item summary::-webkit-details-marker` | Candidate or global; structure/state unverified |
| 1637 | `.faq-item summary::marker` | Candidate or global; structure/state unverified |
| 1644 | `.faq-item summary::after` | Candidate or global; structure/state unverified |
| 1668 | `.faq-item[open] summary::after` | Candidate or global; structure/state unverified |
| 1675 | `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` | Absent tokens: `wp-block-paragraph` |
| 1691 | `.faq-item summary:focus-visible` | Candidate or global; structure/state unverified |
| 1704 | `.faq-section` | Absent tokens: `faq-section` |
| 1708 | `.faq-layout` | Candidate or global; structure/state unverified |
| 1713 | `.faq-title` | Absent tokens: `faq-title` |
| 1717 | `.faq-contact-box` | Candidate or global; structure/state unverified |
| 1721 | `.faq-item summary` | Candidate or global; structure/state unverified |
| 1734 | `.faq-section` | Absent tokens: `faq-section` |
| 1740 | `.faq-layout` | Candidate or global; structure/state unverified |
| 1745 | `.faq-eyebrow` | Absent tokens: `faq-eyebrow` |
| 1750 | `.faq-title` | Absent tokens: `faq-title` |
| 1757 | `.faq-description` | Absent tokens: `faq-description` |
| 1762 | `.faq-contact-box` | Candidate or global; structure/state unverified |
| 1767 | `.faq-contact-title` | Candidate or global; structure/state unverified |
| 1771 | `.faq-item summary` | Candidate or global; structure/state unverified |
| 1777 | `.faq-item summary::after` | Candidate or global; structure/state unverified |
| 1783 | `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` | Absent tokens: `wp-block-paragraph` |
| 1799 | `.faq-section` | Absent tokens: `faq-section` |
| 1803 | `.faq-title` | Absent tokens: `faq-title` |
| 1807 | `.faq-contact-box` | Candidate or global; structure/state unverified |
| 1811 | `.faq-item summary` | Candidate or global; structure/state unverified |
| 1823 | `.faq-item summary::after, .faq-contact-button .wp-block-button__link` | Candidate or global; structure/state unverified |
| 1837 | `.how-we-work-steps, .how-we-work-step` | Candidate or global; structure/state unverified |
| 1850 | `.who-we-serve-title` | Candidate or global; structure/state unverified |
| 1854 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | Candidate or global; structure/state unverified |
| 1858 | `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 1865 | `.who-we-serve-card > .who-we-serve-content` | Candidate or global; structure/state unverified |
| 1877 | `.who-we-serve-card` | Candidate or global; structure/state unverified |
| 1881 | `.who-we-serve-card:hover` | Candidate or global; structure/state unverified |
| 1894 | `.syd-contact div.wpforms-container-full .wpforms-form button[type="submit"]` | Absent tokens: `wpforms-container-full`, `wpforms-form` |
| 1907 | `.grecaptcha-badge` | Absent tokens: `grecaptcha-badge` |
| 1913 | `.s-contact-form p, .s-contact-form .row` | Absent tokens: `row`, `s-contact-form` |
| 1920 | `.footer-widget ul` | Absent tokens: `footer-widget` |
| 1927 | `.footer-widget .widget-title` | Absent tokens: `footer-widget`, `widget-title` |
| 1934 | `.at-block-flex-container.has-background-image-overlay::before` | Absent tokens: `at-block-flex-container`, `has-background-image-overlay` |
| 1940 | `.is-style-outline a` | Absent tokens: `is-style-outline` |
| 1946 | `.wp-block-button.is-style-outline a:hover` | Absent tokens: `is-style-outline` |
| 1953 | `.zindex10` | Absent tokens: `zindex10` |
| 1964 | `.stretch-right .wp-block-image` | Absent tokens: `stretch-right` |
| 1972 | `.stretch-left .wp-block-image` | Absent tokens: `stretch-left` |
| 1988 | `.contact-cta-section` | Candidate or global; structure/state unverified |
| 1995 | `.contact-cta-container` | Absent tokens: `contact-cta-container` |
| 2001 | `.contact-cta-eyebrow` | Candidate or global; structure/state unverified |
| 2013 | `.contact-cta-title` | Candidate or global; structure/state unverified |
| 2025 | `.contact-cta-description` | Candidate or global; structure/state unverified |
| 2036 | `.contact-cta-buttons` | Candidate or global; structure/state unverified |
| 2045 | `.contact-cta-primary .wp-block-button__link` | Candidate or global; structure/state unverified |
| 2063 | `.contact-cta-primary .wp-block-button__link:hover` | Candidate or global; structure/state unverified |
| 2071 | `.contact-cta-secondary .wp-block-button__link` | Candidate or global; structure/state unverified |
| 2089 | `.contact-cta-secondary .wp-block-button__link:hover` | Candidate or global; structure/state unverified |
| 2097 | `.contact-cta-section a:focus-visible` | Candidate or global; structure/state unverified |
| 2104 | `.contact-cta-section` | Candidate or global; structure/state unverified |
| 2108 | `.contact-cta-title` | Candidate or global; structure/state unverified |
| 2115 | `.contact-cta-section` | Candidate or global; structure/state unverified |
| 2119 | `.contact-cta-eyebrow` | Candidate or global; structure/state unverified |
| 2124 | `.contact-cta-title` | Candidate or global; structure/state unverified |
| 2131 | `.contact-cta-description` | Candidate or global; structure/state unverified |
| 2137 | `.contact-cta-buttons` | Candidate or global; structure/state unverified |
| 2143 | `.contact-cta-primary, .contact-cta-secondary` | Candidate or global; structure/state unverified |
| 2148 | `.contact-cta-primary .wp-block-button__link, .contact-cta-secondary .wp-block-button__link` | Candidate or global; structure/state unverified |
| 2158 | `.contact-cta-section *, .contact-cta-section *::before, .contact-cta-section *::after` | Candidate or global; structure/state unverified |
| 2176 | `.hero-section` | Candidate or global; structure/state unverified |
| 2181 | `.hero-section .hero-container, .hero-section .hero-content` | Absent tokens: `hero-container` |
| 2186 | `.hero-section .hero-title, .hero-section .hero-content h1` | Absent tokens: `hero-title` |
| 2192 | `.hero-section .hero-description, .hero-section .hero-content > p` | Absent tokens: `hero-description` |
| 2201 | `.about-section` | Candidate or global; structure/state unverified |
| 2205 | `.about-section .about-layout` | Candidate or global; structure/state unverified |
| 2209 | `.about-section .about-title` | Candidate or global; structure/state unverified |
| 2214 | `.about-section .about-description` | Candidate or global; structure/state unverified |
| 2222 | `.services-section` | Candidate or global; structure/state unverified |
| 2226 | `.services-section .services-title` | Candidate or global; structure/state unverified |
| 2230 | `.services-section .services-header` | Candidate or global; structure/state unverified |
| 2234 | `.services-section .services-grid` | Candidate or global; structure/state unverified |
| 2238 | `.services-section .services-grid > .wp-block-column, .services-section .service-column` | Candidate or global; structure/state unverified |
| 2243 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 2252 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 2268 | `.hero-section` | Candidate or global; structure/state unverified |
| 2273 | `.hero-section .hero-container, .hero-section .hero-content` | Absent tokens: `hero-container` |
| 2278 | `.hero-section .hero-title, .hero-section .hero-content h1` | Absent tokens: `hero-title` |
| 2285 | `.hero-section .hero-description, .hero-section .hero-content > p` | Absent tokens: `hero-description` |
| 2291 | `.hero-section .hero-eyebrow` | Absent tokens: `hero-eyebrow` |
| 2296 | `.hero-section .hero-button` | Absent tokens: `hero-button` |
| 2303 | `.about-section` | Candidate or global; structure/state unverified |
| 2307 | `.about-section .about-layout` | Candidate or global; structure/state unverified |
| 2315 | `.about-section .about-content, .about-section .about-image-column` | Candidate or global; structure/state unverified |
| 2321 | `.about-section .about-eyebrow` | Candidate or global; structure/state unverified |
| 2327 | `.about-section .about-title` | Candidate or global; structure/state unverified |
| 2333 | `.about-section .about-description` | Candidate or global; structure/state unverified |
| 2339 | `.about-section .about-description-secondary` | Candidate or global; structure/state unverified |
| 2343 | `.about-section .about-image img` | Candidate or global; structure/state unverified |
| 2354 | `.services-section` | Candidate or global; structure/state unverified |
| 2358 | `.services-section .services-header` | Candidate or global; structure/state unverified |
| 2362 | `.services-section .services-title` | Candidate or global; structure/state unverified |
| 2367 | `.services-section .services-intro` | Candidate or global; structure/state unverified |
| 2374 | `.services-section .services-grid` | Candidate or global; structure/state unverified |
| 2379 | `.services-section .services-grid > .wp-block-column, .services-section .service-column` | Candidate or global; structure/state unverified |
| 2387 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 2398 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 2402 | `.services-section .service-card-description` | Candidate or global; structure/state unverified |
| 2407 | `.services-section .service-icon` | Absent tokens: `service-icon` |
| 2418 | `.center-mobile` | Absent tokens: `center-mobile` |
| 2434 | `#mainnav ul ul, #mainnav .sub-menu, .main-header-menu .sub-menu, .main-navigation ul ul` | Absent tokens: `main-header-menu`, `main-navigation`, `sub-menu` |
| 2456 | `#mainnav ul ul li a, #mainnav .sub-menu li a, .main-header-menu .sub-menu li a, .main-navigation ul ul li a` | Absent tokens: `main-header-menu`, `main-navigation`, `sub-menu` |
| 2487 | `#mainnav ul ul li, #mainnav .sub-menu li, .main-header-menu .sub-menu li, .main-navigation ul ul li` | Absent tokens: `main-header-menu`, `main-navigation`, `sub-menu` |
| 2497 | `#mainnav ul ul li a:hover, #mainnav .sub-menu li a:hover, .main-header-menu .sub-menu li a:hover, .main-navigation ul ul li a:hover` | Absent tokens: `main-header-menu`, `main-navigation`, `sub-menu` |
| 2510 | `#mainnav ul ul li a:focus-visible, #mainnav .sub-menu li a:focus-visible, .main-header-menu .sub-menu li a:focus-visible, .main-navigation ul ul li a:focus-visible` | Absent tokens: `main-header-menu`, `main-navigation`, `sub-menu` |
| 2524 | `#mainnav ul ul li.current-menu-item > a, #mainnav .sub-menu li.current-menu-item > a, .main-header-menu .sub-menu li.current-menu-item > a, .main-navigation ul ul li.current-menu-item > a` | Absent tokens: `current-menu-item`, `main-header-menu`, `main-navigation`, `sub-menu` |
| 2536 | `#mainnav .menu-item-has-children > a:after` | Absent tokens: `menu-item-has-children` |
| 2541 | `#mainnav .menu-item-has-children:hover > a:after` | Absent tokens: `menu-item-has-children` |
| 2551 | `#mainnav .sub-menu *, #mainnav .menu-item-has-children > a:after` | Absent tokens: `menu-item-has-children`, `sub-menu` |
| 2565 | `.center-mobile` | Absent tokens: `center-mobile` |
| 2579 | `.main-page-title` | Absent tokens: `main-page-title` |
| 2592 | `html` | Candidate or global; structure/state unverified |
| 2596 | `.services-section .service-card, .services-section .service-card a` | Candidate or global; structure/state unverified |
| 2614 | `.hero-section .hero-container` | Absent tokens: `hero-container` |
| 2619 | `.hero-section .hero-title` | Absent tokens: `hero-title` |
| 2626 | `.hero-section .hero-description` | Absent tokens: `hero-description` |
| 2632 | `.hero-section .hero-actions` | Absent tokens: `hero-actions` |
| 2637 | `.hero-section .hero-container` | Absent tokens: `hero-container` |
| 2641 | `.hero-section .hero-title` | Absent tokens: `hero-title` |
| 2645 | `.hero-section .hero-description` | Absent tokens: `hero-description` |
| 2651 | `.hero-section .hero-container` | Absent tokens: `hero-container` |
| 2655 | `.hero-section .hero-title` | Absent tokens: `hero-title` |
| 2660 | `.hero-section .hero-description` | Absent tokens: `hero-description` |
| 2666 | `.hero-section .hero-actions` | Absent tokens: `hero-actions` |
| 2683 | `body` | Candidate or global; structure/state unverified |
| 2688 | `.hero-section, .about-section, .services-section, .faq-section, .contact-cta-section` | Absent tokens: `faq-section` |
| 2699 | `.hero-section` | Candidate or global; structure/state unverified |
| 2704 | `.hero-section .hero-container, .hero-section .hero-content` | Absent tokens: `hero-container` |
| 2710 | `.hero-section .hero-eyebrow` | Absent tokens: `hero-eyebrow` |
| 2717 | `.hero-section .hero-title, .hero-section .hero-content h1` | Absent tokens: `hero-title` |
| 2726 | `.hero-section .hero-description, .hero-section .hero-content > p` | Absent tokens: `hero-description` |
| 2734 | `.hero-section .hero-actions` | Absent tokens: `hero-actions` |
| 2738 | `.hero-section .hero-button` | Absent tokens: `hero-button` |
| 2746 | `.about-section` | Candidate or global; structure/state unverified |
| 2750 | `.about-section .about-layout` | Candidate or global; structure/state unverified |
| 2754 | `.about-section .about-eyebrow` | Candidate or global; structure/state unverified |
| 2758 | `.about-section .about-title` | Candidate or global; structure/state unverified |
| 2763 | `.about-section .about-description, .about-section .about-description-secondary` | Candidate or global; structure/state unverified |
| 2772 | `.services-section` | Candidate or global; structure/state unverified |
| 2776 | `.services-section .services-header` | Candidate or global; structure/state unverified |
| 2780 | `.services-section .services-eyebrow` | Candidate or global; structure/state unverified |
| 2785 | `.services-section .services-title` | Candidate or global; structure/state unverified |
| 2791 | `.services-section .services-intro` | Candidate or global; structure/state unverified |
| 2796 | `.services-section .services-grid` | Candidate or global; structure/state unverified |
| 2802 | `.services-section .services-grid > .wp-block-column, .services-section .service-column` | Candidate or global; structure/state unverified |
| 2811 | `.services-section .service-card` | Candidate or global; structure/state unverified |
| 2821 | `.services-section .service-card-title` | Candidate or global; structure/state unverified |
| 2826 | `.services-section .service-card-description` | Candidate or global; structure/state unverified |
| 2831 | `.services-section .service-card-link` | Candidate or global; structure/state unverified |
| 2837 | `.who-we-serve-header` | Candidate or global; structure/state unverified |
| 2841 | `.who-we-serve-eyebrow` | Candidate or global; structure/state unverified |
| 2846 | `.who-we-serve-title` | Candidate or global; structure/state unverified |
| 2852 | `.who-we-serve-subtitle` | Candidate or global; structure/state unverified |
| 2857 | `.who-we-serve-intro` | Candidate or global; structure/state unverified |
| 2862 | `.who-we-serve-list > .wp-block-column > .who-we-serve-card` | Candidate or global; structure/state unverified |
| 2868 | `.who-we-serve-card-inner` | Candidate or global; structure/state unverified |
| 2877 | `.who-we-serve-image, .who-we-serve-card-inner .who-we-serve-image` | Candidate or global; structure/state unverified |
| 2883 | `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 2892 | `.who-we-serve-content, .who-we-serve-card-inner .who-we-serve-content` | Candidate or global; structure/state unverified |
| 2898 | `.who-we-serve-card-title` | Candidate or global; structure/state unverified |
| 2904 | `.who-we-serve-card-description` | Candidate or global; structure/state unverified |
| 2911 | `.how-we-work-header` | Candidate or global; structure/state unverified |
| 2915 | `.how-we-work-eyebrow` | Candidate or global; structure/state unverified |
| 2920 | `.how-we-work-title` | Candidate or global; structure/state unverified |
| 2927 | `.how-we-work-intro` | Absent tokens: `how-we-work-intro` |
| 2932 | `.how-we-work-steps` | Candidate or global; structure/state unverified |
| 2939 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 2952 | `.how-we-work-step .how-we-work-number` | Candidate or global; structure/state unverified |
| 2965 | `.how-we-work-step .how-we-work-step-title` | Candidate or global; structure/state unverified |
| 2975 | `.how-we-work-step .how-we-work-step-description` | Candidate or global; structure/state unverified |
| 2985 | `.how-we-work-step:last-child` | Candidate or global; structure/state unverified |
| 2992 | `.faq-section` | Absent tokens: `faq-section` |
| 2996 | `.faq-layout` | Candidate or global; structure/state unverified |
| 3000 | `.faq-title` | Absent tokens: `faq-title` |
| 3005 | `.faq-description` | Absent tokens: `faq-description` |
| 3010 | `.faq-contact-box` | Candidate or global; structure/state unverified |
| 3015 | `.faq-item summary` | Candidate or global; structure/state unverified |
| 3022 | `.faq-item > p, .faq-item > div, .faq-item > .wp-block-paragraph` | Absent tokens: `wp-block-paragraph` |
| 3031 | `.contact-cta-section` | Candidate or global; structure/state unverified |
| 3035 | `.contact-cta-title` | Candidate or global; structure/state unverified |
| 3040 | `.contact-cta-description` | Candidate or global; structure/state unverified |
| 3045 | `.contact-cta-buttons` | Candidate or global; structure/state unverified |
| 3051 | `.footer-widget` | Absent tokens: `footer-widget` |
| 3055 | `.footer-widget .widget-title` | Absent tokens: `footer-widget`, `widget-title` |
| 3059 | `.footer-widget ul li` | Absent tokens: `footer-widget` |
| 3068 | `.hero-section` | Candidate or global; structure/state unverified |
| 3073 | `.hero-section .hero-title, .hero-section .hero-content h1` | Absent tokens: `hero-title` |
| 3078 | `.services-section, .about-section` | Candidate or global; structure/state unverified |
| 3084 | `.who-we-serve-title, .how-we-work-title, .faq-title, .contact-cta-title` | Absent tokens: `faq-title` |
| 3091 | `.how-we-work-step` | Candidate or global; structure/state unverified |
| 3096 | `.who-we-serve-image figure, .who-we-serve-img, .who-we-serve-image img, .who-we-serve-img img` | Candidate or global; structure/state unverified |
| 3107 | `.who-we-serve-card, .who-we-serve-card-inner, .services-section .service-card, .contact-cta-section *, .faq-item summary::after` | Candidate or global; structure/state unverified |
| 3116 | `.who-we-serve-card:hover, .who-we-serve-card-inner:hover, .services-section .service-card:hover` | Candidate or global; structure/state unverified |
| 3132 | `.services-hero-section` | Candidate or global; structure/state unverified |
| 3141 | `.services-hero-layout` | Candidate or global; structure/state unverified |
| 3154 | `.services-hero-layout > .wp-block-column` | Candidate or global; structure/state unverified |
| 3163 | `.services-hero-content` | Candidate or global; structure/state unverified |
| 3168 | `.services-hero-container` | Candidate or global; structure/state unverified |
| 3177 | `.services-hero-eyebrow` | Candidate or global; structure/state unverified |
| 3191 | `.services-hero-title` | Candidate or global; structure/state unverified |
| 3209 | `.services-hero-description` | Candidate or global; structure/state unverified |
| 3223 | `.services-hero-secondary` | Candidate or global; structure/state unverified |
| 3237 | `.services-hero-actions` | Absent tokens: `services-hero-actions` |
| 3249 | `.services-hero-button .wp-block-button__link` | Absent tokens: `services-hero-button` |
| 3276 | `.services-hero-button .wp-block-button__link:hover` | Absent tokens: `services-hero-button` |
| 3288 | `.services-hero-image-column` | Candidate or global; structure/state unverified |
| 3299 | `.services-hero-image` | Candidate or global; structure/state unverified |
| 3309 | `.services-hero-image img` | Candidate or global; structure/state unverified |
| 3324 | `.services-hero-image:hover img` | Candidate or global; structure/state unverified |
| 3335 | `.services-hero-section` | Candidate or global; structure/state unverified |
| 3339 | `.services-hero-layout` | Candidate or global; structure/state unverified |
| 3344 | `.services-hero-title` | Candidate or global; structure/state unverified |
| 3350 | `.services-hero-description` | Candidate or global; structure/state unverified |
| 3354 | `.services-hero-secondary` | Candidate or global; structure/state unverified |
| 3358 | `.services-hero-image img` | Candidate or global; structure/state unverified |
| 3370 | `.services-hero-section` | Candidate or global; structure/state unverified |
| 3374 | `.services-hero-layout` | Candidate or global; structure/state unverified |
| 3381 | `.services-hero-layout > .wp-block-column` | Candidate or global; structure/state unverified |
| 3386 | `.services-hero-container` | Candidate or global; structure/state unverified |
| 3390 | `.services-hero-eyebrow` | Candidate or global; structure/state unverified |
| 3395 | `.services-hero-title` | Candidate or global; structure/state unverified |
| 3404 | `.services-hero-description` | Candidate or global; structure/state unverified |
| 3410 | `.services-hero-secondary` | Candidate or global; structure/state unverified |
| 3416 | `.services-hero-button .wp-block-button__link` | Absent tokens: `services-hero-button` |
| 3422 | `.services-hero-image img` | Candidate or global; structure/state unverified |
| 3433 | `.services-hero-section` | Candidate or global; structure/state unverified |
| 3437 | `.services-hero-title` | Candidate or global; structure/state unverified |
| 3441 | `.services-hero-layout` | Candidate or global; structure/state unverified |
| 3450 | `.services-hero-button .wp-block-button__link, .services-hero-image img` | Absent tokens: `services-hero-button` |
| 3455 | `.services-hero-button .wp-block-button__link:hover` | Absent tokens: `services-hero-button` |
| 3459 | `.services-hero-image:hover img` | Candidate or global; structure/state unverified |
| 3468 | `.services-hero-image img` | Candidate or global; structure/state unverified |
| 3483 | `.services-hero-image img` | Candidate or global; structure/state unverified |
| 3500 | `.services-overview-section` | Candidate or global; structure/state unverified |
| 3505 | `.services-overview-container` | Candidate or global; structure/state unverified |
| 3516 | `.services-overview-header` | Candidate or global; structure/state unverified |
| 3521 | `.services-overview-eyebrow` | Candidate or global; structure/state unverified |
| 3531 | `.services-overview-title` | Candidate or global; structure/state unverified |
| 3541 | `.services-overview-description` | Candidate or global; structure/state unverified |
| 3555 | `.services-overview-grid` | Candidate or global; structure/state unverified |
| 3564 | `.services-overview-grid > .wp-block-column` | Candidate or global; structure/state unverified |
| 3576 | `.service-card` | Candidate or global; structure/state unverified |
| 3595 | `.service-card:hover` | Candidate or global; structure/state unverified |
| 3606 | `.service-card-image` | Candidate or global; structure/state unverified |
| 3615 | `.service-card-image img` | Candidate or global; structure/state unverified |
| 3625 | `.service-card:hover .service-card-image img` | Candidate or global; structure/state unverified |
| 3634 | `.service-card-category` | Candidate or global; structure/state unverified |
| 3649 | `.service-card-title` | Candidate or global; structure/state unverified |
| 3664 | `.service-card-description` | Candidate or global; structure/state unverified |
| 3679 | `.service-card-features` | Candidate or global; structure/state unverified |
| 3693 | `.service-card-features li` | Candidate or global; structure/state unverified |
| 3699 | `.service-card-features li::before` | Candidate or global; structure/state unverified |
| 3710 | `.service-card-features li:last-child` | Candidate or global; structure/state unverified |
| 3719 | `.service-card-link` | Candidate or global; structure/state unverified |
| 3724 | `.service-card-link .wp-block-button__link` | Candidate or global; structure/state unverified |
| 3754 | `.service-card-link .wp-block-button__link:hover` | Candidate or global; structure/state unverified |
| 3767 | `.services-overview-section` | Candidate or global; structure/state unverified |
| 3771 | `.services-overview-container` | Candidate or global; structure/state unverified |
| 3775 | `.services-overview-grid` | Candidate or global; structure/state unverified |
| 3779 | `.service-card-title` | Candidate or global; structure/state unverified |
| 3783 | `.service-card-category` | Candidate or global; structure/state unverified |
| 3788 | `.service-card-title, .service-card-description` | Candidate or global; structure/state unverified |
| 3794 | `.service-card-features` | Candidate or global; structure/state unverified |
| 3799 | `.service-card-link` | Candidate or global; structure/state unverified |
| 3812 | `.services-overview-section` | Candidate or global; structure/state unverified |
| 3816 | `.services-overview-header` | Candidate or global; structure/state unverified |
| 3820 | `.services-overview-title` | Candidate or global; structure/state unverified |
| 3826 | `.services-overview-description` | Candidate or global; structure/state unverified |
| 3831 | `.services-overview-grid` | Candidate or global; structure/state unverified |
| 3836 | `.service-card` | Candidate or global; structure/state unverified |
| 3840 | `.service-card-image` | Candidate or global; structure/state unverified |
| 3844 | `.service-card-category` | Candidate or global; structure/state unverified |
| 3848 | `.service-card-title` | Candidate or global; structure/state unverified |
| 3854 | `.service-card-description` | Candidate or global; structure/state unverified |
| 3860 | `.service-card-features` | Candidate or global; structure/state unverified |
| 3867 | `.service-card-features li` | Candidate or global; structure/state unverified |
| 3871 | `.service-card-link` | Candidate or global; structure/state unverified |
| 3875 | `.service-card-link .wp-block-button__link` | Candidate or global; structure/state unverified |
| 3888 | `.services-overview-section` | Candidate or global; structure/state unverified |
| 3893 | `.services-overview-title` | Candidate or global; structure/state unverified |
| 3897 | `.service-card-title` | Candidate or global; structure/state unverified |
| 3909 | `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` | Candidate or global; structure/state unverified |
| 3915 | `.service-card:hover, .service-card:hover .service-card-image img` | Candidate or global; structure/state unverified |
| 3928 | `.service-card, .service-card-image img, .service-card-link .wp-block-button__link` | Candidate or global; structure/state unverified |
| 3934 | `.service-card:hover, .service-card-link .wp-block-button__link:hover` | Candidate or global; structure/state unverified |
