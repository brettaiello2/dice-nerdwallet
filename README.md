# Dice NerdWallet — Child Theme

A WordPress child theme built for the MoveBuddha / Dice developer assessment. It renders a NerdWallet-style financial-advisor landing page from a modular, component-driven page builder, and provides the front-end templates for a custom **Dice** post type.

## Requirements

- WordPress
- Parent theme: **`dice`** (this is a child theme — `Template: dice`)
- **Advanced Custom Fields (Pro)** — the landing page is assembled from an ACF Flexible Content field (`page_components`)
- **Dice CPT** companion plugin — registers the `dice` post type and `campaign` taxonomy that the single/loop templates display (see the separate `dice-cpt` plugin repo)

## Architecture

### Component-driven landing page
The front page uses a single Flexible Content field and a custom page template (`template-front-page.php`) that loops the layouts. For each component it:

1. Normalizes the layout slug (e.g. `faq_accordion` → `faq-accordion`)
2. Injects that component's stylesheet once from `assets/css/section-{slug}.css` (deduped per request)
3. Renders the matching markup via `template-parts/section-{slug}.php`

This keeps each component's markup and styles self-contained, and only ships the CSS for components actually present on the page.

### Components

| Layout slug | Template part | Notes |
|---|---|---|
| `hero` | `section-hero.php` | Above-the-fold hero with breadcrumb + JSON-LD `BreadcrumbList` |
| `trust_badges` | `section-trust-badges.php` | "As seen in" logos in an auto-scrolling infinite carousel |
| `comparison_table` | `section-comparison-table.php` | Standard advisor comparison table (card layout on mobile) |
| `comparison_table_horizontal` | `section-comparison-table-horizontal.php` | Transposed/scrollable variant with interactive controls |
| `author_box` | `section-author-box.php` | One or more author profile cards |
| `faq_accordion` | `section-faq-accordion.php` | Native `<details>` accordions + JSON-LD `FAQPage` |
| `conversion_banner` | `section-conversion-banner.php` | Lead-capture form |

## Dice CPT front-end

The `dice-cpt` plugin registers the data; this theme renders it:

- **`single-dice.php`** — single article layout: featured-image hero, breadcrumbs, title, campaign terms, author byline, content, and an author bio box (avatar + name + bio). Includes a small "press `g`" easter egg that toggles a hero variant and remembers it via a cookie.
- **`template-dice-loop.php`** — a `Template Name: Dice CPT Loop` page template. Assign it to a Page (e.g. at `/dice`) for a 3-per-row grid of dice posts (featured image, title, excerpt, Read More).
- **`template-parts/element-dice-card.php`** — the single card markup, shared by the loop template and the AJAX handler so there's one source of truth.
- **AJAX "Load More"** — `assets/js/dice-loop.js` posts to an `admin-ajax` action (`dice_load_more`, nonce-verified) registered in `functions.php`, which re-renders the next page of cards from the same partial and appends them.

> Note: the Dice CPT registers with `has_archive => false` so a Page can own the `/dice` URL via the loop template; single posts live at `/dice/{slug}`.

## Notable features

- **Horizontal comparison table** — firms become columns, attributes become rows, with a sticky label column and horizontal scroll. Vanilla-JS controls (no dependencies) for **Pin** (move a firm to the front), **Remove** (hide a column), and **Add Advisor** (re-reveal hidden columns).
- **Accessible tooltips** that escape the table's scroll container via `position: fixed` so they're never clipped.
- **Infinite trust-badge carousel** — pure CSS marquee with edge fades and `prefers-reduced-motion` support.
- **Mobile navigation drawer** with an animated hamburger ↔ X toggle.
- **CLS-friendly images** — explicit `width`/`height` resolved from attachment metadata (`dice_img_meta()` in `functions.php`), plus meaningful `alt` text.
- **Plugin-free custom author avatar** — a `pre_get_avatar_data` filter overrides one author's Gravatar with a theme/Media image.
- **Portable ACF fields** — Local JSON: field-group definitions are saved to / loaded from `acf-json/` so they travel with the theme and can be synced on any site (ACF still required).

## Project layout

```
dice-nerdwallet/
├── functions.php                # enqueues, AJAX loop handler, image + avatar helpers, ACF Local JSON points
├── style.css                    # theme header, design tokens, header/nav, single + loop styles
├── template-front-page.php      # Flexible Content renderer
├── single-dice.php              # single Dice post template
├── template-dice-loop.php       # page template: 3-per-row dice grid + AJAX load more
├── acf-json/                    # exported ACF field-group definitions (Local JSON)
├── template-parts/              # section-*.php components + element-dice-card.php
└── assets/
    ├── css/                     # one section-*.css per component
    ├── js/                      # vanilla-JS behaviour (carousel controls, nav, dice loop)
    └── img/                     # theme images (e.g. author avatar)
```

## Roadmap

- **`template-front-page-api.php`** — a headless-style variant that renders the identical page entirely from the WordPress REST API (`/wp-json/wp/v2/pages`, with ACF fields exposed under `acf`), demonstrating consumption of the data layer the way a decoupled (React/Next) front end would.

## Author

Brett Aiello
