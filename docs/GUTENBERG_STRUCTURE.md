# Gutenberg page structures

Source: `wordpress/exports/baytalarqam-export.xml` (WXR 1.2). Audit: 2026-11-30. Analysis/extraction only; no CSS, source XML or live WordPress changes.

Extracted `.html` files contain original `content:encoded` text: Gutenberg comments, complete JSON attributes and saved HTML, not frontend-rendered HTML. XML entities/CDATA are decoded by the XML parser; XML line-ending normalization applies. Content is not reformatted, sanitized or reserialized as blocks. Full page item metadata is retained in `wordpress/pages/export-metadata.json`; original XML remains authoritative.

Each tree is derived from Gutenberg comment nesting, not inferred from CSS comments. IDs such as `1.2.1` are document-local block paths; indentation represents parent-child relationships and sibling order. `classes` are literal `className` tokens, distinct from generated HTML classes. Labels come from saved heading text. All attributes remain in the extracted source and metadata sidecar.

## Privacy Policy — page 3

- Slug: `privacy-policy`; status: `publish`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/privacy-policy.html).
- Types: `core/heading` × 10, `core/paragraph` × 26, `core/list` × 4, `core/list-item` × 23.

### Section roots and names

- Root `1`: `core/heading`; classes: none; first heading: Last Updated: 24 October 2026.
- Root `2`: `core/heading`; classes: none; first heading: 1. Introduction.
- Root `3`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `4`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `5`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `6`: `core/heading`; classes: none; first heading: 2. Information We Collect.
- Root `7`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `8`: `core/list`; classes: none; first heading: (no heading label in this root).
- Root `9`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `10`: `core/heading`; classes: none; first heading: 3. How We Use Your Information.
- Root `11`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `12`: `core/list`; classes: none; first heading: (no heading label in this root).
- Root `13`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `14`: `core/heading`; classes: none; first heading: 4. Confidentiality of Financial Information.
- Root `15`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `16`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `17`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `18`: `core/heading`; classes: none; first heading: 5. Sharing of Information.
- Root `19`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `20`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `21`: `core/list`; classes: none; first heading: (no heading label in this root).
- Root `22`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `23`: `core/heading`; classes: none; first heading: 6. Data Storage and Security.
- Root `24`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `25`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `26`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `27`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `28`: `core/heading`; classes: none; first heading: 7. Data Retention.
- Root `29`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `30`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `31`: `core/heading`; classes: none; first heading: 8. Cookies and Website Analytics.
- Root `32`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `33`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `34`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `35`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `36`: `core/heading`; classes: none; first heading: 9. Your Privacy Rights.
- Root `37`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `38`: `core/list`; classes: none; first heading: (no heading label in this root).
- Root `39`: `core/paragraph`; classes: none; first heading: (no heading label in this root).
- Root `40`: `core/paragraph`; classes: none; first heading: (no heading label in this root).

### Complete block hierarchy

```text
1 core/heading [L1] — H5; Last Updated: 24 October 2026
2 core/heading [L5] — H2; 1. Introduction
3 core/paragraph [L9]
4 core/paragraph [L13]
5 core/paragraph [L17]
6 core/heading [L21] — H2; 2. Information We Collect
7 core/paragraph [L25]
8 core/list [L29]
  8.1 core/list-item [L30]
  8.2 core/list-item [L34]
  8.3 core/list-item [L38]
  8.4 core/list-item [L42]
  8.5 core/list-item [L46]
9 core/paragraph [L51]
10 core/heading [L55] — H2; 3. How We Use Your Information
11 core/paragraph [L59]
12 core/list [L63]
  12.1 core/list-item [L64]
  12.2 core/list-item [L68]
  12.3 core/list-item [L72]
  12.4 core/list-item [L76]
  12.5 core/list-item [L80]
  12.6 core/list-item [L84]
  12.7 core/list-item [L88]
  12.8 core/list-item [L92]
13 core/paragraph [L97]
14 core/heading [L101] — H2; 4. Confidentiality of Financial Information
15 core/paragraph [L105]
16 core/paragraph [L109]
17 core/paragraph [L113]
18 core/heading [L117] — H2; 5. Sharing of Information
19 core/paragraph [L121]
20 core/paragraph [L125]
21 core/list [L129]
  21.1 core/list-item [L130]
  21.2 core/list-item [L134]
  21.3 core/list-item [L138]
  21.4 core/list-item [L142]
  21.5 core/list-item [L146]
22 core/paragraph [L151]
23 core/heading [L155] — H2; 6. Data Storage and Security
24 core/paragraph [L159]
25 core/paragraph [L163]
26 core/paragraph [L167]
27 core/paragraph [L171]
28 core/heading [L175] — H2; 7. Data Retention
29 core/paragraph [L179]
30 core/paragraph [L183]
31 core/heading [L187] — H2; 8. Cookies and Website Analytics
32 core/paragraph [L191]
33 core/paragraph [L195]
34 core/paragraph [L199]
35 core/paragraph [L203]
36 core/heading [L207] — H2; 9. Your Privacy Rights
37 core/paragraph [L211]
38 core/list [L215]
  38.1 core/list-item [L216]
  38.2 core/list-item [L220]
  38.3 core/list-item [L224]
  38.4 core/list-item [L228]
  38.5 core/list-item [L232]
39 core/paragraph [L237]
40 core/paragraph [L241]
```

### Repeated components within this page

No repeated Additional CSS Class token was found; repeated block types alone do not establish a reusable component.

### Responsive dependencies

- No page-specific responsive custom class mapping established. Core/theme styles and saved block attributes govern presentation.

## About — page 401

- Slug: `about`; status: `publish`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/about.html).
- Types: `core/group` × 6, `core/columns` × 14, `core/column` × 28, `core/heading` × 20, `core/spacer` × 4, `core/paragraph` × 20, `core/image` × 2, `core/cover` × 1, `athemes-blocks/icon` × 10, `core/list` × 1, `core/list-item` × 3, `core/icon` × 2, `core/buttons` × 1, `core/button` × 1.

### Section roots and names

- Root `1`: `core/group`; classes: none; first heading: 01 · ABOUT BAYT AL ARQAM.
- Root `2`: `core/group`; classes: none; first heading: Focused on UAE Businesses.
- Root `3`: `core/group`; classes: none; first heading: 03 · OUR APPROACH.
- Root `4`: `core/group`; classes: none; first heading: 04 · OUR VALUES.
- Root `5`: `core/group`; classes: none; first heading: 05 · YOUR BUSINESS PARTNER.
- Root `6`: `core/group`; classes: none; first heading: 06 · LET'S WORK TOGETHER.

### Complete block hierarchy

```text
1 core/group [L1] — align=full
  1.1 core/columns [L2]
    1.1.1 core/column [L3] — width=33.33%
      1.1.1.1 core/heading [L4] — H6; 01 · ABOUT BAYT AL ARQAM
      1.1.1.2 core/heading [L8] — H2; Behind Every Number, There Is a Business Story.
      1.1.1.3 core/heading [L12] — H3; accounting services in UAE
      1.1.1.4 core/spacer [L16]
      1.1.1.5 core/paragraph [L20]
    1.1.2 core/column [L25] — width=66.66%
      1.1.2.1 core/image [L26]
2 core/group [L33] — align=full
  2.1 core/columns [L34]
    2.1.1 core/column [L35] — width=66.66%
      2.1.1.1 core/cover [L36]
        2.1.1.1.1 core/columns [L37]
          2.1.1.1.1.1 core/column [L38]
            2.1.1.1.1.1.1 core/columns [L39]
              2.1.1.1.1.1.1.1 core/column [L40] — width=20%
                2.1.1.1.1.1.1.1.1 athemes-blocks/icon [L41]
                2.1.1.1.1.1.1.1.2 core/spacer [L43]
                2.1.1.1.1.1.1.1.3 athemes-blocks/icon [L47]
                2.1.1.1.1.1.1.1.4 core/spacer [L49]
                2.1.1.1.1.1.1.1.5 athemes-blocks/icon [L53]
              2.1.1.1.1.1.1.2 core/column [L56] — width=66.66%
                2.1.1.1.1.1.1.2.1 core/heading [L57] — H6; Focused on UAE Businesses
                2.1.1.1.1.1.1.2.2 core/paragraph [L61]
                2.1.1.1.1.1.1.2.3 core/heading [L65] — H6; Practical Accounting Support
                2.1.1.1.1.1.1.2.4 core/paragraph [L69]
                2.1.1.1.1.1.1.2.5 core/heading [L73] — H6; Clear Financial Reporting
                2.1.1.1.1.1.1.2.6 core/paragraph [L77]
          2.1.1.1.1.2 core/column [L84]
    2.1.2 core/column [L91] — width=40%
      2.1.2.1 core/heading [L92] — H4; 02 · WHO WE ARE
      2.1.2.2 core/heading [L96] — H2; A Simple Purpose, A Clear Focus.
      2.1.2.3 core/spacer [L100]
      2.1.2.4 core/list [L104]
        2.1.2.4.1 core/list-item [L105]
        2.1.2.4.2 core/list-item [L109]
        2.1.2.4.3 core/list-item [L113]
3 core/group [L121] — align=full
  3.1 core/columns [L122]
    3.1.1 core/column [L123]
      3.1.1.1 core/heading [L124] — H6; 03 · OUR APPROACH
      3.1.1.2 core/heading [L128] — H2; More Than Recording Numbers
      3.1.1.3 core/paragraph [L132]
    3.1.2 core/column [L137] — width=54.9%
      3.1.2.1 core/columns [L138]
        3.1.2.1.1 core/column [L139]
          3.1.2.1.1.1 athemes-blocks/icon [L140]
          3.1.2.1.1.2 core/paragraph [L142]
          3.1.2.1.1.3 core/paragraph [L146]
        3.1.2.1.2 core/column [L151] — width=32px
          3.1.2.1.2.1 core/icon [L152] — align=center
        3.1.2.1.3 core/column [L155]
          3.1.2.1.3.1 athemes-blocks/icon [L156]
          3.1.2.1.3.2 core/paragraph [L158]
          3.1.2.1.3.3 core/paragraph [L162]
        3.1.2.1.4 core/column [L167] — width=30px
          3.1.2.1.4.1 core/icon [L168] — align=center
        3.1.2.1.5 core/column [L171]
          3.1.2.1.5.1 athemes-blocks/icon [L172]
          3.1.2.1.5.2 core/paragraph [L174]
          3.1.2.1.5.3 core/paragraph [L178]
4 core/group [L187] — align=full
  4.1 core/columns [L188]
    4.1.1 core/column [L189]
      4.1.1.1 core/heading [L190] — H6; 04 · OUR VALUES
      4.1.1.2 core/heading [L194] — H2; What We Stand For
      4.1.1.3 core/columns [L198]
        4.1.1.3.1 core/column [L199]
          4.1.1.3.1.1 core/columns [L200]
            4.1.1.3.1.1.1 core/column [L201]
              4.1.1.3.1.1.1.1 athemes-blocks/icon [L202]
              4.1.1.3.1.1.1.2 core/heading [L204] — H4; Accuracy
              4.1.1.3.1.1.1.3 core/paragraph [L208]
            4.1.1.3.1.1.2 core/column [L213]
              4.1.1.3.1.1.2.1 athemes-blocks/icon [L214]
              4.1.1.3.1.1.2.2 core/heading [L216] — H4; Clarity
              4.1.1.3.1.1.2.3 core/paragraph [L220]
        4.1.1.3.2 core/column [L227]
          4.1.1.3.2.1 core/columns [L228]
            4.1.1.3.2.1.1 core/column [L229]
              4.1.1.3.2.1.1.1 athemes-blocks/icon [L230]
              4.1.1.3.2.1.1.2 core/heading [L232] — H4; Integrity
              4.1.1.3.2.1.1.3 core/paragraph [L236]
            4.1.1.3.2.1.2 core/column [L241]
              4.1.1.3.2.1.2.1 athemes-blocks/icon [L242]
              4.1.1.3.2.1.2.2 core/heading [L244] — H4; Reliability
              4.1.1.3.2.1.2.3 core/paragraph [L248]
5 core/group [L259] — align=full
  5.1 core/columns [L260]
    5.1.1 core/column [L261]
      5.1.1.1 core/heading [L262] — H6; 05 · YOUR BUSINESS PARTNER
      5.1.1.2 core/heading [L266] — H2; Supporting Your Business Journey.
      5.1.1.3 core/paragraph [L270]
      5.1.1.4 core/paragraph [L274]
      5.1.1.5 core/paragraph [L278]
      5.1.1.6 core/paragraph [L282]
    5.1.2 core/column [L287] — width=40%
      5.1.2.1 core/columns [L288]
        5.1.2.1.1 core/column [L289]
          5.1.2.1.1.1 core/image [L290]
6 core/group [L299] — align=full
  6.1 core/columns [L300]
    6.1.1 core/column [L301]
      6.1.1.1 core/heading [L302] — H6; 06 · LET'S WORK TOGETHER
      6.1.1.2 core/columns [L306]
        6.1.1.2.1 core/column [L307] — width=66.66%
          6.1.1.2.1.1 core/heading [L308] — H2; Let’s Bring Clarity to Your Numbers
          6.1.1.2.1.2 core/paragraph [L312]
        6.1.1.2.2 core/column [L317] — width=33.33%
          6.1.1.2.2.1 core/buttons [L318]
            6.1.1.2.2.1.1 core/button [L319]
```

### Repeated components within this page

No repeated Additional CSS Class token was found; repeated block types alone do not establish a reusable component.

### Responsive dependencies

- Layout primarily depends on Gutenberg Columns/Groups, saved inline attributes, theme presets and aThemes plugin block settings rather than the custom about-/contact-cta section families. Plugin attributes contain desktop/tablet/mobile settings; these are preserved and not regenerated locally.

## Contact — page 553

- Slug: `contact-2`; status: `publish`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/contact-2.html).
- Types: `core/group` × 3, `core/cover` × 1, `core/columns` × 7, `core/column` × 14, `core/heading` × 7, `core/paragraph` × 11, `athemes-blocks/icon` × 3, `core/shortcode` × 1.

### Section roots and names

- Root `1`: `core/group`; classes: none; first heading: CONTACT US.
- Root `2`: `core/group`; classes: none; first heading: We're Here to Help.
- Root `3`: `core/group`; classes: none; first heading: We’d Love to Hear From You.

### Complete block hierarchy

```text
1 core/group [L1] — align=full
  1.1 core/cover [L2]
    1.1.1 core/columns [L4]
      1.1.1.1 core/column [L5] — width=48.4%
        1.1.1.1.1 core/heading [L6] — H6; CONTACT US
        1.1.1.1.2 core/heading [L10] — H2; Let's Talk About Your Numbers
        1.1.1.1.3 core/paragraph [L14]
2 core/group [L22] — align=full
  2.1 core/columns [L23] — align=full
    2.1.1 core/column [L24] — width=
      2.1.1.1 core/paragraph [L25]
      2.1.1.2 core/heading [L29] — H2; We're Here to Help
      2.1.1.3 core/paragraph [L33]
      2.1.1.4 core/columns [L37] — align=full
        2.1.1.4.1 core/column [L38]
          2.1.1.4.1.1 core/columns [L39]
            2.1.1.4.1.1.1 core/column [L40] — width=20%
              2.1.1.4.1.1.1.1 athemes-blocks/icon [L41]
            2.1.1.4.1.1.2 core/column [L44] — width=66.66%
              2.1.1.4.1.1.2.1 core/heading [L45] — H6; Email Us
              2.1.1.4.1.1.2.2 core/paragraph [L49]
              2.1.1.4.1.1.2.3 core/paragraph [L53]
        2.1.1.4.2 core/column [L60] — width=2%
        2.1.1.4.3 core/column [L64]
          2.1.1.4.3.1 core/columns [L65]
            2.1.1.4.3.1.1 core/column [L66] — width=20%
              2.1.1.4.3.1.1.1 athemes-blocks/icon [L67]
            2.1.1.4.3.1.2 core/column [L70] — width=66.66%
              2.1.1.4.3.1.2.1 core/heading [L71] — H6; WhatsApp
              2.1.1.4.3.1.2.2 core/paragraph [L75]
              2.1.1.4.3.1.2.3 core/paragraph [L79]
        2.1.1.4.4 core/column [L86] — width=2%
        2.1.1.4.5 core/column [L90]
          2.1.1.4.5.1 core/columns [L91]
            2.1.1.4.5.1.1 core/column [L92] — width=20%
              2.1.1.4.5.1.1.1 athemes-blocks/icon [L93]
            2.1.1.4.5.1.2 core/column [L96] — width=66.66%
              2.1.1.4.5.1.2.1 core/heading [L97] — H6; Our Location
              2.1.1.4.5.1.2.2 core/paragraph [L101]
              2.1.1.4.5.1.2.3 core/paragraph [L105]
3 core/group [L116] — align=full
  3.1 core/columns [L117] — align=wide
    3.1.1 core/column [L118] — classes=syd-contact; width=100%
      3.1.1.1 core/paragraph [L119]
      3.1.1.2 core/heading [L123] — H2; We’d Love to Hear From You
      3.1.1.3 core/paragraph [L127]
      3.1.1.4 core/shortcode [L131]
```

### Repeated components within this page

No repeated Additional CSS Class token was found; repeated block types alone do not establish a reusable component.

### Responsive dependencies

- Layout primarily depends on Gutenberg Columns/Groups, saved inline attributes, theme presets and aThemes plugin block settings rather than the custom about-/contact-cta section families. Plugin attributes contain desktop/tablet/mobile settings; these are preserved and not regenerated locally.
- Shortcode output is dynamic; its form DOM and responsive behavior cannot be verified from the saved shortcode block.

## Services — page 556

- Slug: `services`; status: `publish`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/services.html).
- Types: `core/group` × 5, `core/columns` × 2, `core/column` × 6, `core/paragraph` × 13, `core/heading` × 6, `core/image` × 5, `core/list` × 4, `core/list-item` × 16, `core/buttons` × 4, `core/button` × 4.

### Section roots and names

- Root `1`: `core/group`; classes: `services-hero-section`; first heading: Business Support Services Designed Around Your Needs.
- Root `2`: `core/group`; classes: `services-overview-section`; first heading: Business Support Services Tailored to Your Needs.

### Complete block hierarchy

```text
1 core/group [L1] — classes=services-hero-section; align=full
  1.1 core/columns [L2] — classes=services-hero-layout; align=wide
    1.1.1 core/column [L3] — classes=services-hero-content
      1.1.1.1 core/group [L4] — classes=services-hero-container; align=wide
        1.1.1.1.1 core/paragraph [L5] — classes=services-hero-eyebrow
        1.1.1.1.2 core/heading [L9] — classes=services-hero-title; H1; Business Support Services Designed Around Your Needs
        1.1.1.1.3 core/paragraph [L13] — classes=services-hero-description
        1.1.1.1.4 core/paragraph [L17] — classes=services-hero-secondary
    1.1.2 core/column [L23] — classes=services-hero-image-column
      1.1.2.1 core/image [L24] — classes=services-hero-image
2 core/group [L31] — classes=services-overview-section; align=full
  2.1 core/group [L32] — classes=services-overview-container
    2.1.1 core/group [L33] — classes=services-overview-header; align=wide
      2.1.1.1 core/paragraph [L34] — classes=services-overview-eyebrow
      2.1.1.2 core/heading [L38] — classes=services-overview-title; H2; Business Support Services Tailored to Your Needs
      2.1.1.3 core/paragraph [L42] — classes=services-overview-description
    2.1.2 core/columns [L47] — classes=services-overview-grid; align=wide
      2.1.2.1 core/column [L48] — classes=service-card
        2.1.2.1.1 core/image [L49] — classes=service-card-image
        2.1.2.1.2 core/paragraph [L53] — classes=service-card-category
        2.1.2.1.3 core/heading [L57] — classes=service-card-title; H3; Accounting & Bookkeeping
        2.1.2.1.4 core/paragraph [L61] — classes=service-card-description
        2.1.2.1.5 core/list [L65] — classes=service-card-features
          2.1.2.1.5.1 core/list-item [L66]
          2.1.2.1.5.2 core/list-item [L70]
          2.1.2.1.5.3 core/list-item [L74]
          2.1.2.1.5.4 core/list-item [L78]
        2.1.2.1.6 core/buttons [L83] — classes=service-card-link
          2.1.2.1.6.1 core/button [L84]
      2.1.2.2 core/column [L90] — classes=service-card
        2.1.2.2.1 core/image [L91] — classes=service-card-image
        2.1.2.2.2 core/paragraph [L95] — classes=service-card-category
        2.1.2.2.3 core/heading [L99] — classes=service-card-title; H3; Digital Marketing & SEO
        2.1.2.2.4 core/paragraph [L103] — classes=service-card-description
        2.1.2.2.5 core/list [L107] — classes=service-card-features
          2.1.2.2.5.1 core/list-item [L108]
          2.1.2.2.5.2 core/list-item [L112]
          2.1.2.2.5.3 core/list-item [L116]
          2.1.2.2.5.4 core/list-item [L120]
        2.1.2.2.6 core/buttons [L125] — classes=service-card-link
          2.1.2.2.6.1 core/button [L126]
      2.1.2.3 core/column [L132] — classes=service-card
        2.1.2.3.1 core/image [L133] — classes=service-card-image
        2.1.2.3.2 core/paragraph [L137] — classes=service-card-category
        2.1.2.3.3 core/heading [L141] — classes=service-card-title; H3; Company Profile Development
        2.1.2.3.4 core/paragraph [L145] — classes=service-card-description
        2.1.2.3.5 core/list [L149] — classes=service-card-features
          2.1.2.3.5.1 core/list-item [L150]
          2.1.2.3.5.2 core/list-item [L154]
          2.1.2.3.5.3 core/list-item [L158]
          2.1.2.3.5.4 core/list-item [L162]
        2.1.2.3.6 core/buttons [L167] — classes=service-card-link
          2.1.2.3.6.1 core/button [L168]
      2.1.2.4 core/column [L174] — classes=service-card
        2.1.2.4.1 core/image [L175] — classes=service-card-image
        2.1.2.4.2 core/paragraph [L179] — classes=service-card-category
        2.1.2.4.3 core/heading [L183] — classes=service-card-title; H3; Procurement & Tender Documentation.
        2.1.2.4.4 core/paragraph [L187] — classes=service-card-description
        2.1.2.4.5 core/list [L191] — classes=service-card-features
          2.1.2.4.5.1 core/list-item [L192]
          2.1.2.4.5.2 core/list-item [L196]
          2.1.2.4.5.3 core/list-item [L200]
          2.1.2.4.5.4 core/list-item [L204]
        2.1.2.4.6 core/buttons [L209] — classes=service-card-link
          2.1.2.4.6.1 core/button [L210]
```

### Repeated components within this page

- `service-card` × 4: blocks `2.1.2.1`, `2.1.2.2`, `2.1.2.3`, `2.1.2.4`.
- `service-card-image` × 4: blocks `2.1.2.1.1`, `2.1.2.2.1`, `2.1.2.3.1`, `2.1.2.4.1`.
- `service-card-category` × 4: blocks `2.1.2.1.2`, `2.1.2.2.2`, `2.1.2.3.2`, `2.1.2.4.2`.
- `service-card-title` × 4: blocks `2.1.2.1.3`, `2.1.2.2.3`, `2.1.2.3.3`, `2.1.2.4.3`.
- `service-card-description` × 4: blocks `2.1.2.1.4`, `2.1.2.2.4`, `2.1.2.3.4`, `2.1.2.4.4`.
- `service-card-features` × 4: blocks `2.1.2.1.5`, `2.1.2.2.5`, `2.1.2.3.5`, `2.1.2.4.5`.
- `service-card-link` × 4: blocks `2.1.2.1.6`, `2.1.2.2.6`, `2.1.2.3.6`, `2.1.2.4.6`.

### Responsive dependencies

- Services hero changes from two-track grid to stacked flex at ≤767px; overview grid changes from two tracks to one. Column widths, inline styles and core layout CSS must also be checked.
- Later image crop rules override the tablet 4:5 declaration to 5:4; mobile retains 16:9.
- services-hero-actions and services-hero-button hooks are absent; no hero button is present. Four overview card buttons use service-card-link.

## My front page — page 741

- Slug: `my-front-page`; status: `publish`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/my-front-page.html).
- Types: `core/cover` × 1, `core/group` × 17, `core/paragraph` × 43, `core/heading` × 19, `core/buttons` × 3, `core/button` × 4, `core/columns` × 9, `core/column` × 18, `core/image` × 5, `athemes-blocks/icon` × 4, `core/details` × 6.

### Section roots and names

- Root `1`: `core/cover`; classes: `hero-section`, `hero-video-overlay`; first heading: One partner. Essential business services..
- Root `2`: `core/group`; classes: `about-section`; first heading: One partner. Essential business services..
- Root `3`: `core/group`; classes: `services-section`; first heading: Business support services designed around your needs..
- Root `4`: `core/group`; classes: `who-we-serve-section`; first heading: Accounting Support for Businesses at Every Stage.
- Root `5`: `core/group`; classes: `how-we-work-section`; first heading: A Clear Approach to Supporting Your Business.
- Root `6`: `core/group`; classes: none; first heading: Frequently Asked Questions.
- Root `7`: `core/group`; classes: `contact-cta-section`; first heading: Let's Discuss Your Business Requirements.

### Complete block hierarchy

```text
1 core/cover [L1] — classes=hero-section,hero-video-overlay; align=full
  1.1 core/group [L2] — align=wide
    1.1.1 core/paragraph [L3]
    1.1.2 core/heading [L7] — H2; One partner. Essential business services.
    1.1.3 core/paragraph [L11]
    1.1.4 core/paragraph [L15]
    1.1.5 core/buttons [L19]
      1.1.5.1 core/button [L20]
2 core/group [L27] — classes=about-section; align=full
  2.1 core/columns [L28] — classes=about-layout; align=wide
    2.1.1 core/column [L29] — classes=about-content; width=50%
      2.1.1.1 core/paragraph [L30] — classes=about-eyebrow
      2.1.1.2 core/heading [L34] — classes=about-title; H2; One partner. Essential business services.
      2.1.1.3 core/paragraph [L38] — classes=about-description
      2.1.1.4 core/paragraph [L42] — classes=about-description,about-description-secondary
    2.1.2 core/column [L47] — classes=about-image-column; width=50%
      2.1.2.1 core/image [L48] — classes=about-image
3 core/group [L55] — classes=services-section; align=full
  3.1 core/group [L56] — classes=services-header; align=wide
    3.1.1 core/paragraph [L57] — classes=services-eyebrow
    3.1.2 core/heading [L61] — classes=services-title; H2; Business support services designed around your needs.
    3.1.3 core/paragraph [L65] — classes=services-intro
  3.2 core/columns [L70] — classes=services-grid; align=wide
    3.2.1 core/column [L71] — classes=service-column
      3.2.1.1 core/group [L72] — classes=service-card
        3.2.1.1.1 athemes-blocks/icon [L73] — classes=.service-icon
        3.2.1.1.2 core/heading [L75] — classes=service-card-title; H3; Accounting & Bookkeeping
        3.2.1.1.3 core/paragraph [L79] — classes=service-card-description
        3.2.1.1.4 core/paragraph [L83] — classes=service-card-link
      3.2.1.2 core/group [L88] — classes=service-card
        3.2.1.2.1 athemes-blocks/icon [L89] — classes=.service-icon
        3.2.1.2.2 core/heading [L91] — classes=service-card-title; H3; Company Profile Development
        3.2.1.2.3 core/paragraph [L95] — classes=service-card-description
        3.2.1.2.4 core/paragraph [L99] — classes=service-card-link
    3.2.2 core/column [L105] — classes=service-column
      3.2.2.1 core/group [L106] — classes=service-card
        3.2.2.1.1 athemes-blocks/icon [L107] — classes=.service-icon
        3.2.2.1.2 core/heading [L109] — classes=service-card-title; H3; Digital Marketing & SEO
        3.2.2.1.3 core/paragraph [L113] — classes=service-card-description
        3.2.2.1.4 core/paragraph [L117] — classes=service-card-link
      3.2.2.2 core/group [L122] — classes=service-card
        3.2.2.2.1 athemes-blocks/icon [L123] — classes=.service-icon
        3.2.2.2.2 core/heading [L125] — classes=service-card-title; H3; Procurement & Tender Documentation
        3.2.2.2.3 core/paragraph [L129] — classes=service-card-description
        3.2.2.2.4 core/paragraph [L133] — classes=service-card-link
4 core/group [L141] — classes=who-we-serve-section; align=full
  4.1 core/group [L142] — classes=who-we-serve-header; align=wide
    4.1.1 core/paragraph [L143] — classes=who-we-serve-eyebrow
    4.1.2 core/heading [L147] — classes=who-we-serve-title; H2; Accounting Support for Businesses at Every Stage
    4.1.3 core/paragraph [L151] — classes=who-we-serve-subtitle
    4.1.4 core/paragraph [L155] — classes=who-we-serve-intro
  4.2 core/columns [L160] — classes=who-we-serve-list; align=wide
    4.2.1 core/column [L161] — classes=who-we-serve-card
      4.2.1.1 core/columns [L162] — classes=who-we-serve-card-inner
        4.2.1.1.1 core/column [L163] — classes=who-we-serve-image; width=33.33%
          4.2.1.1.1.1 core/image [L164] — classes=who-we-serve-img
        4.2.1.1.2 core/column [L169] — classes=who-we-serve-content; width=66.66%
          4.2.1.1.2.1 core/heading [L170] — classes=who-we-serve-card-title; H3; Startups & New Businesses
          4.2.1.1.2.2 core/paragraph [L174] — classes=who-we-serve-card-description
      4.2.1.2 core/columns [L180] — classes=who-we-serve-card-inner
        4.2.1.2.1 core/column [L181] — classes=who-we-serve-image; width=33.33%
          4.2.1.2.1.1 core/image [L182] — classes=who-we-serve-img
        4.2.1.2.2 core/column [L187] — classes=who-we-serve-content; width=66.66%
          4.2.1.2.2.1 core/heading [L188] — classes=who-we-serve-card-title; H3; Small & Medium Businesses
          4.2.1.2.2.2 core/paragraph [L192] — classes=who-we-serve-card-description
      4.2.1.3 core/columns [L198] — classes=who-we-serve-card-inner
        4.2.1.3.1 core/column [L199] — classes=who-we-serve-image; width=33.33%
          4.2.1.3.1.1 core/image [L200] — classes=who-we-serve-img
        4.2.1.3.2 core/column [L205] — classes=who-we-serve-content; width=66.66%
          4.2.1.3.2.1 core/heading [L206] — classes=who-we-serve-card-title; H3; Established Businesses
          4.2.1.3.2.2 core/paragraph [L210] — classes=who-we-serve-card-description
      4.2.1.4 core/columns [L216] — classes=who-we-serve-card-inner
        4.2.1.4.1 core/column [L217] — classes=who-we-serve-image; width=33.33%
          4.2.1.4.1.1 core/image [L218] — classes=who-we-serve-img
        4.2.1.4.2 core/column [L223] — classes=who-we-serve-content; width=66.66%
          4.2.1.4.2.1 core/heading [L224] — classes=who-we-serve-card-title; H3; Entrepreneurs & Business Owners
          4.2.1.4.2.2 core/paragraph [L228] — classes=who-we-serve-card-description
5 core/group [L237] — classes=how-we-work-section; align=full
  5.1 core/group [L238] — classes=how-we-work-container; align=wide
    5.1.1 core/group [L239] — classes=how-we-work-header; align=wide
      5.1.1.1 core/paragraph [L240] — classes=how-we-work-eyebrow
      5.1.1.2 core/heading [L244] — classes=how-we-work-title; H2; A Clear Approach to Supporting Your Business
      5.1.1.3 core/paragraph [L248]
    5.1.2 core/columns [L253] — classes=how-we-work-steps; align=wide
      5.1.2.1 core/column [L254] — classes=how-we-work-step
        5.1.2.1.1 core/paragraph [L255] — classes=how-we-work-number
        5.1.2.1.2 core/heading [L259] — classes=how-we-work-step-title; H3; Understand Your Requirements
        5.1.2.1.3 core/paragraph [L263] — classes=how-we-work-step-description
      5.1.2.2 core/column [L268] — classes=how-we-work-step
        5.1.2.2.1 core/paragraph [L269] — classes=how-we-work-number
        5.1.2.2.2 core/heading [L273] — classes=how-we-work-step-title; H3; Identify the Right Services
        5.1.2.2.3 core/paragraph [L277] — classes=how-we-work-step-description
      5.1.2.3 core/column [L282] — classes=how-we-work-step
        5.1.2.3.1 core/paragraph [L283] — classes=how-we-work-number
        5.1.2.3.2 core/heading [L287] — classes=how-we-work-step-title; H3; Agree on the Next Steps
        5.1.2.3.3 core/paragraph [L291] — classes=how-we-work-step-description
6 core/group [L299] — align=full
  6.1 core/columns [L300] — classes=faq-layout
    6.1.1 core/column [L301] — classes=faq-intro-column; width=33.33%
      6.1.1.1 core/paragraph [L302]
      6.1.1.2 core/heading [L306] — H2; Frequently Asked Questions
      6.1.1.3 core/paragraph [L310]
      6.1.1.4 core/group [L314] — classes=faq-contact-box
        6.1.1.4.1 core/heading [L315] — classes=faq-contact-title; H3; Still have questions?
        6.1.1.4.2 core/paragraph [L319] — classes=faq-contact-description
        6.1.1.4.3 core/buttons [L323]
          6.1.1.4.3.1 core/button [L324] — classes=faq-contact-button
    6.1.2 core/column [L331] — classes=faq-questions-column; width=66.66%
      6.1.2.1 core/details [L332] — classes=faq-item
        6.1.2.1.1 core/paragraph [L333]
      6.1.2.2 core/details [L338] — classes=faq-item
        6.1.2.2.1 core/paragraph [L339]
      6.1.2.3 core/details [L344] — classes=faq-item
        6.1.2.3.1 core/paragraph [L345]
      6.1.2.4 core/details [L350] — classes=faq-item
        6.1.2.4.1 core/paragraph [L351]
      6.1.2.5 core/details [L356] — classes=faq-item
        6.1.2.5.1 core/paragraph [L357]
      6.1.2.6 core/details [L362] — classes=faq-item
        6.1.2.6.1 core/paragraph [L363]
7 core/group [L371] — classes=contact-cta-section; align=full
  7.1 core/group [L372] — align=wide
    7.1.1 core/paragraph [L373] — classes=contact-cta-eyebrow
    7.1.2 core/heading [L377] — classes=contact-cta-title; H2; Let's Discuss Your Business Requirements
    7.1.3 core/paragraph [L381] — classes=contact-cta-description
    7.1.4 core/buttons [L385] — classes=contact-cta-buttons
      7.1.4.1 core/button [L386] — classes=contact-cta-primary
      7.1.4.2 core/button [L390] — classes=contact-cta-secondary
  7.2 core/paragraph [L396]
```

### Repeated components within this page

- `about-description` × 2: blocks `2.1.1.3`, `2.1.1.4`.
- `service-column` × 2: blocks `3.2.1`, `3.2.2`.
- `service-card` × 4: blocks `3.2.1.1`, `3.2.1.2`, `3.2.2.1`, `3.2.2.2`.
- `.service-icon` × 4: blocks `3.2.1.1.1`, `3.2.1.2.1`, `3.2.2.1.1`, `3.2.2.2.1`.
- `service-card-title` × 4: blocks `3.2.1.1.2`, `3.2.1.2.2`, `3.2.2.1.2`, `3.2.2.2.2`.
- `service-card-description` × 4: blocks `3.2.1.1.3`, `3.2.1.2.3`, `3.2.2.1.3`, `3.2.2.2.3`.
- `service-card-link` × 4: blocks `3.2.1.1.4`, `3.2.1.2.4`, `3.2.2.1.4`, `3.2.2.2.4`.
- `who-we-serve-card-inner` × 4: blocks `4.2.1.1`, `4.2.1.2`, `4.2.1.3`, `4.2.1.4`.
- `who-we-serve-image` × 4: blocks `4.2.1.1.1`, `4.2.1.2.1`, `4.2.1.3.1`, `4.2.1.4.1`.
- `who-we-serve-img` × 4: blocks `4.2.1.1.1.1`, `4.2.1.2.1.1`, `4.2.1.3.1.1`, `4.2.1.4.1.1`.
- `who-we-serve-content` × 4: blocks `4.2.1.1.2`, `4.2.1.2.2`, `4.2.1.3.2`, `4.2.1.4.2`.
- `who-we-serve-card-title` × 4: blocks `4.2.1.1.2.1`, `4.2.1.2.2.1`, `4.2.1.3.2.1`, `4.2.1.4.2.1`.
- `who-we-serve-card-description` × 4: blocks `4.2.1.1.2.2`, `4.2.1.2.2.2`, `4.2.1.3.2.2`, `4.2.1.4.2.2`.
- `how-we-work-step` × 3: blocks `5.1.2.1`, `5.1.2.2`, `5.1.2.3`.
- `how-we-work-number` × 3: blocks `5.1.2.1.1`, `5.1.2.2.1`, `5.1.2.3.1`.
- `how-we-work-step-title` × 3: blocks `5.1.2.1.2`, `5.1.2.2.2`, `5.1.2.3.2`.
- `how-we-work-step-description` × 3: blocks `5.1.2.1.3`, `5.1.2.2.3`, `5.1.2.3.3`.
- `faq-item` × 6: blocks `6.1.2.1`, `6.1.2.2`, `6.1.2.3`, `6.1.2.4`, `6.1.2.5`, `6.1.2.6`.

### Responsive dependencies

- Hero Cover stores inline min-height:865px; ordinary CSS min-height rules cannot override that inline value. Hero inner content lacks the hero-container/hero-content and hero-title/description/action/button hooks used by most hero rules.
- About uses Columns with direct Column children; CSS replaces the layout with two grid tracks and one at ≤767px.
- Services grid contains two service-column columns, each with two cards; final mobile rules convert both levels to one-track grids.
- Who We Serve list has one direct Column carrying who-we-serve-card, containing four who-we-serve-card-inner Columns blocks. The CSS selector list > .wp-block-column > .who-we-serve-card does not match that actual placement.
- How We Work has three step Columns; CSS uses three desktop tracks and number/content rows at ≤767px.
- FAQ has six core/details blocks with summary HTML and child paragraphs. faq-layout and question/contact classes exist, but outer faq-section and FAQ intro typography hooks are absent.
- CTA is a Group with button wrappers; contact-cta-container is absent. Group background presets and generated classes may override ordinary component backgrounds depending on loaded styles.

## Home – New Design — page 1244

- Slug: `__trashed`; status: `trash`; WordPress parent: `0`.
- Content: [original saved markup](../wordpress/pages/__trashed.html).
- Types: `core/cover` × 1, `core/paragraph` × 6, `core/group` × 3, `core/heading` × 1, `core/buttons` × 1, `core/button` × 1.

### Section roots and names

- Root `1`: `core/cover`; classes: `hero-video-overlay`; first heading: Practical business support. Clearer business decisions..
- Root `2`: `core/paragraph`; classes: none; first heading: (no heading label in this root).

### Complete block hierarchy

```text
1 core/cover [L1] — classes=hero-video-overlay; align=full
  1.1 core/paragraph [L2]
  1.2 core/paragraph [L6]
  1.3 core/paragraph [L10]
  1.4 core/group [L14]
    1.4.1 core/group [L15]
      1.4.1.1 core/group [L16] — classes=hero-content
        1.4.1.1.1 core/paragraph [L17] — classes=is-style-default
        1.4.1.1.2 core/heading [L21] — classes=is-style-default; H1; Practical business support. Clearer business decisions.
        1.4.1.1.3 core/paragraph [L25]
        1.4.1.1.4 core/buttons [L29]
          1.4.1.1.4.1 core/button [L30]
2 core/paragraph [L39]
```

### Repeated components within this page

- `is-style-default` × 2: blocks `1.4.1.1.1`, `1.4.1.1.2`.

### Responsive dependencies

- This trashed page has hero-content/hero-video-overlay hooks but no hero-section wrapper, so selectors requiring hero-section ancestry do not apply.

## Accounting & bookkeeping — page 1454

- Slug: `accounting-bookkeeping`; status: `publish`; WordPress parent: `556`.
- Content: [original saved markup](../wordpress/pages/accounting-bookkeeping.html).
- Types: none; empty content.

No structure can be reconstructed from empty exported content. This does not establish what theme templates might display.

## Digital Marketing & SEO — page 1456

- Slug: `digital-marketing-seo`; status: `publish`; WordPress parent: `556`.
- Content: [original saved markup](../wordpress/pages/digital-marketing-seo.html).
- Types: none; empty content.

No structure can be reconstructed from empty exported content. This does not establish what theme templates might display.

## Company Profile Development — page 1458

- Slug: `company-profile-development`; status: `publish`; WordPress parent: `556`.
- Content: [original saved markup](../wordpress/pages/company-profile-development.html).
- Types: none; empty content.

No structure can be reconstructed from empty exported content. This does not establish what theme templates might display.

## Procurement & Tender Documentation — page 1460

- Slug: `procurement-tender-documentation`; status: `publish`; WordPress parent: `556`.
- Content: [original saved markup](../wordpress/pages/procurement-tender-documentation.html).
- Types: none; empty content.

No structure can be reconstructed from empty exported content. This does not establish what theme templates might display.

## Shared components and unresolved runtime dependencies

- Pages 741 and 556 both use service-card/title/description/link classes, but with distinct icon-card and image-card structures. These are repeated styling conventions, not evidence of synced reusable blocks.
- Repeated image/content rows, process steps, FAQ Details and card groups are visible in the trees. No exported wp_block item is present; reference IDs, if any, require their source item before expansion.
- aThemes icon blocks and core/icon blocks depend on installed block implementations; shortcode output is not saved frontend HTML. Group layout, presets, colors and spacing also depend on WordPress and Sydney styles.
- CSS breakpoints: ≤380, ≤767, ≤780, ≤991, ≤1024; explicit services-hero tablet range 768–1024; desktop menu ≥1025; stretched images ≥1199. Reduced-motion and hover/pointer conditions apply separately. Rules cascade cumulatively, and do not establish theme breakpoints.
