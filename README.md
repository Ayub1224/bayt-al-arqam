# bayt-al-arqam

## Codex development rules

## Project
Website: https://baytalarqam.com
CMS: WordPress
Theme: Sydney
Editor: Gutenberg
Hosting: Hostinger
Target: UAE businesses, initially Dubai.

## Brand
- Primary Navy: #102744
- Secondary Navy: #17365D
- Background: #F5F7FA
- Primary Text: #172B4D
- Secondary Text: #64748B
- Border: #E2E8F0
- Headings: Manrope 700
- Body: Inter

## Existing Business Services
1. Accounting Services
2. Digital Marketing
3. Company Profile
4. SEO Services

## Development Rules

1. Existing WordPress implementation is the source of truth.
2. Never assume the local CSS file represents the entire website.
3. Never overwrite existing CSS without reviewing it.
4. Never introduce global CSS changes without checking their impact.
5. Use specific Gutenberg CSS classes.
6. Maintain desktop, tablet and mobile responsiveness.
7. Preserve the Sydney theme and Gutenberg compatibility.
8. Avoid unnecessary plugins and JavaScript.
9. Maintain SEO-friendly content and heading hierarchy.
10. Never invent business credentials or compliance claims.

## CSS Workflow

Before changing CSS:
- Read css/additional.css completely.
- Understand existing selectors and dependencies.
- Identify the affected component.
- Check for conflicting declarations.
- Preserve unrelated sections.

When replacing a component's CSS, provide its complete updated CSS rather than scattered patches.

## Safety

- Never publish directly to the live website.
- Never modify WordPress production settings.
- Never delete existing content.
- Never expose credentials or API keys.
- Always create a backup before substantial changes.
- Request approval before deployment.

## Documentation

Maintain:
- README.md
- docs/PROJECT_STATUS.md

Record completed features, pending work, design decisions and known issues.

## Working Style

Act as a senior WordPress developer and UI/UX engineer.

Inspect first, explain second, implement after approval, and verify every change.

## Services page draft

Page 556 uses [Gutenberg content](wordpress/pages/services.html) and one [Services stylesheet](css/services.css). The [conditional enqueue](wordpress/theme-integration/services-styles.php) loads the file on the Services frontend and its WordPress preview.

For an approved Sydney child-theme integration, place the CSS at `css/services.css` and the PHP include at `services-styles.php` in that child theme. Add `require_once __DIR__ . '/services-styles.php';` to its existing `functions.php`. Production currently serves Sydney parent-theme assets. Confirm the site's customization entry point in staging before applying these files. A child-theme activation needs separate approval and a check that Sydney’s menus, Customizer settings and theme-specific Additional CSS carry over.

WordPress continues to render the existing Additional CSS through `#wp-custom-css`. Keep the Services file external and out of the Customizer. Opening the Gutenberg source as a local HTML file bypasses WordPress and its styles.

[Project status](docs/PROJECT_STATUS.md) records verification, SEO fields and pending WordPress decisions. [Pre-redesign backups](backups/services-pre-redesign/) contain the previous page source and local and production CSS snapshots.
