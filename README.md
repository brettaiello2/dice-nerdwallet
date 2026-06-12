# Dice NerdWallet — Child Theme

A WordPress child theme built for the MoveBuddha / Dice developer assessment. It renders a NerdWallet-style financial-advisor landing page from a modular, component-driven page builder.

## Requirements

- WordPress
- Parent theme: **`dice`** (this is a child theme — `Template: dice`)
- **Advanced Custom Fields (Pro)** — the page is assembled from an ACF Flexible Content field (`page_components`)

## Architecture

The front page uses a single Flexible Content field and a custom page template (`template-front-page.php`) that loops the layouts. For each component it:

1. Normalizes the layout slug (e.g. `faq_accordion` → `faq-accordion`)
2. Injects that component's stylesheet once from `assets/css/section-{slug}.css` (deduped per request)
3. Renders the matching markup via `template-parts/section-{slug}.php`

This keeps each component's markup and styles self-contained, and only ships the CSS for components actually present on the page.

## Components

| Layout slug | Template part | Notes |
|---|---|---|
| `hero` | `section-hero.php` | Above-the-fold hero with breadcrumb + JSON-LD `BreadcrumbList` |
| `trust_badges` | `section-trust-badges.php` | "As seen in" logos in an auto-scrolling infinite carousel |
| `comparison_table` | `section-comparison-table.php` | Standard advisor comparison table (card layout on mobile) |
| `comparison_table_horizontal` | `section-comparison-table-horizontal.php` | Transposed/scrollable variant with interactive controls |
| `author_box` | `section-author-box.php` | One or more author profile cards |
| `faq_accordion` | `section-faq-accordion.php` | Native `<details>` accordions + JSON-LD `FAQPage` |
| `conversion_banner` | `section-conversion-banner.php` | Lead-capture form |

## Notable features

- **Horizontal comparison table** — firms become columns, attributes become rows, with a sticky label column and horizontal scroll. Vanilla-JS controls (no dependencies) for **Pin** (move a firm to the front), **Remove** (hide a column), and **Add Advisor** (re-reveal hidden columns). See `assets/js/comparison-table-horizontal.js`.
- **Accessible tooltips** that escape the table's scroll container via `position: fixed` so they're never clipped.
- **Infinite trust-badge carousel** — pure CSS marquee with edge fades and `prefers-reduced-motion` support.
- **Mobile navigation drawer** with an animated hamburger ↔ X toggle.
- **CLS-friendly images** — explicit `width`/`height` derived from attachment metadata, plus meaningful `alt` text.

## Project layout

```
dice-nerdwallet/
├── functions.php                # asset enqueue + image-dimension helper
├── style.css                    # theme header, design tokens, header/nav
├── template-front-page.php      # Flexible Content renderer
├── template-parts/              # one section-*.php per component
└── assets/
    ├── css/                     # one section-*.css per component
    └── js/                      # component behaviour (vanilla JS)
```

## Roadmap

- **`template-front-page-api.php`** — a headless-style variant that renders the identical page entirely from the WordPress REST API (`/wp-json/wp/v2/pages`, with ACF fields exposed under `acf`), demonstrating consumption of the data layer the way a decoupled (React/Next) front end would.

## Author

Brett Aiello
