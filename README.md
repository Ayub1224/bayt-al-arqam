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

The local Gutenberg content for page 556 is in [wordpress/pages/services.html](wordpress/pages/services.html). Its complete page-specific component stylesheet is [css/services.css](css/services.css). Use this component alongside the current WordPress Additional CSS. The local master stylesheet differs from production.

[Project status](docs/PROJECT_STATUS.md) records verification, SEO fields and pending WordPress checks. [Pre-redesign backups](backups/services-pre-redesign/) contain the previous Gutenberg source, local master stylesheet and public production Additional CSS.
