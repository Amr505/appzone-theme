# SoftDown — WordPress Software Download Directory Theme

**Version:** 2.7.8  
**Author:** [Qalab.dev](https://qalab.dev)  
**License:** GPLv2 or later  
**Text Domain:** `sd`  
**Minimum PHP Version:** 8.1+

SoftDown is a fast, SEO-optimized, and RTL-ready WordPress theme purpose-built for software download portals, app repositories, and tech review websites.

---

## Table of Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [Core Features](#core-features)
4. [Custom Post Types & Taxonomies](#custom-post-types--taxonomies)
5. [Software Releases & Download System](#software-releases--download-system)
6. [Theme Dashboard & Settings](#theme-dashboard--settings)
7. [Widgets & Sidebars](#widgets--sidebars)
8. [Shortcodes](#shortcodes)
9. [SEO & Structured Data (Schema.org)](#seo--structured-data-schemaorg)
10. [Directory Structure](#directory-structure)
11. [Translations & RTL Support](#translations--rtl-support)

---

## Requirements

- **WordPress:** 5.8 or higher
- **PHP:** 8.1 or higher

---

## Installation

### Option 1: Via WordPress Admin
1. Compress the `softdown` theme folder into a `.zip` archive (where `style.css` is at the root of the archive).
2. In your WordPress admin panel, navigate to **Appearance → Themes → Add New → Upload Theme**.
3. Select the `.zip` archive, click **Install Now**, and then click **Activate**.

### Option 2: Via Git / FTP
1. Clone or upload this repository directly into your WordPress themes directory:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/grafine0/softdown.git
   ```
2. Go to **Appearance → Themes** in WordPress Admin and activate **SoftDown**.
3. Navigate to **Settings → Permalinks** and click **Save Changes** to flush rewrite rules for custom software/download/version URLs.

---

## Core Features

- **Dedicated Software Architecture:** Custom `software` post type (with optional support for attaching software metadata to standard `post` items), multi-version release manager, and dedicated download/versions/OS endpoints.
- **Built-in Vue.js Admin Panel:** Modern, reactive settings dashboard with instant AJAX saving, settings import/export, and theme backup management.
- **Skin & Typography Customization:** Includes 7 built-in color skins (`blue`, `dark`, `black`, `green`, `pink`, `red`, `white`), custom color pickers, and built-in web/Arabic fonts (`IBM Plex Sans`, `Tajawal`, `Roboto`, `PT Serif`, `Kufi`, `Naskh`, `IRANYekan`).
- **Performance Optimization:**
  - Critical/Inline CSS option (`inline_css`).
  - Lazy loading for images, background images, third-party scripts, and advertisements.
  - Built-in transient/object caching (`Cache` class).
  - Automatic removal of WordPress emoji scripts and oEmbed bloat.
- **Ad Management System:** Manage multiple AdSense publisher accounts or custom HTML/JS ad slots across header, footer, above/below content, download page, version page, in-article auto-ads, and shortcodes—with separate desktop and mobile sizes.

---

## Custom Post Types & Taxonomies

| Type | Slug / Key | Description |
| :--- | :--- | :--- |
| **Post Type** | `software` | Dedicated post type for software & apps (`single-software.php`). Can also be enabled on standard WordPress posts via **Theme Settings**. |
| **Taxonomy** | `categories` | Custom hierarchical taxonomy for App Categories (configurable slug, default: `apps`). Enabled via `enable_apps_category`. |
| **Taxonomy** | `developer` | Custom taxonomy for Software Developers (`taxonomy-developer.php`, configurable slug, default: `developer`). Enabled via `enable_developer`. |

### Allowed Upload MIME Types
SoftDown automatically enables direct media uploads for software packages and archives:
`.zip`, `.exe`, `.apk`, `.msi`, `.7z`, `.rar`, `.tar`, `.tgz`, `.img`, `.iso`, `.gz`, `.gzip`, and `.svg`.

---

## Software Releases & Download System

Each software item includes a comprehensive **Software Metabox** (`SoftDownMetabox`) allowing you to configure:
- **App Details:** Icon/Logo, Version number, License type, File size, Developer, Operating Systems (Windows, Mac, Linux, Android, iOS, etc.), and Languages.
- **Multi-Version Release Management (`ReleaseManager`):**
  - Maintain a full history of software versions (`versions.php`), each with its own release notes, file size, architecture, and multiple download mirrors/links.
  - Dedicated **Download Page** (`download.php`) with configurable countdown timer (`download_timer`) and direct/new-tab target options.
- **Pros & Cons / FAQs:** Per-post Pros & Cons lists and FAQ accordions.
- **User Ratings (`SoftRating`):** Interactive star rating system with AJAX submission.
- **Auto Post Date Refresh:** Optional per-post interval to automatically refresh publishing or modified dates (`post_update.interval`).

---

## Theme Dashboard & Settings

Accessible from the WordPress admin sidebar under **SoftDown**:

1. **Theme Settings (`admin.php?page=softdown_dashboard`):**
   - **General Settings:** Layout width, theme skin, custom post type toggles, breadcrumbs, and performance/lazy-loading toggles.
   - **Theme Header & Footer:** Logo dimensions, sticky header, social links, copyright text, and custom header/footer code injection.
   - **Pages Settings:** Layout & display templates (grid/list) for Homepage (custom block builder), App page, Post page, Download page, Version page, Category/Tag/Search pages.
   - **Advertisements:** Configure responsive AdSense or custom banner slots.
   - **Typography & Styling:** Font family, sizes, line heights, and custom CSS.
   - **SEO & Schema:** Toggle structured data schemas and Yoast JSON-LD overrides.
2. **Migrate Settings (`admin.php?page=softdown_import`):**
   - One-click Base64 export and import of all `soft_options` settings across sites.
3. **About & Backups (`admin.php?page=softdown_about`):**
   - Create and manage zip backups of the theme (`BackupManager`) and check for updates.

---

## Widgets & Sidebars

### Custom Widgets
- **SoftDown: Software Widget (`software-widget.php`)** — Display latest, most downloaded, or top-rated apps.
- **SoftDown: Posts Widget (`post-widget.php`)** — Display recent or popular articles.
- **SoftDown: Tabbed Widget (`tabbed-widget.php`)** — Multi-tabbed widget for popular/recent items.
- **SoftDown: Categories Widget (`category-widget.php` / `footer-category-widget.php`)** — Display software or post categories with icons.
- **SoftDown: Ad Widget (`ad-widget.php`)** — Render ad banners in any sidebar.
- **SoftDown: Footer Info Widget (`footer-widget.php`)** — About/logo widget for the footer area.

### Registered Widget Areas (Sidebars)
- `homepage-widget` — Home Page Widget Area
- `software-page-widget` — Software Page Widget Area
- `post-page-widget` — Post Page Widget Area
- `category-widget` — Category Page Widget Area
- `categories-widget` — Software Category Widget Area
- `developer-widget` — Developer Page Widget Area
- `download-widget` — Download Page Widget Area
- `version-widget` — Version Page Widget Area
- `os-widget` — OS Page Widget Area
- `page-widget` — Standard Page Widget Area
- `tags-widget` — Tags Page Widget Area
- `search-widget` — Search Page Widget Area
- `footer-widget` — Footer Widget Area

---

## Shortcodes

Use these shortcodes inside the WordPress editor:

- **Alert Boxes:**
  ```shortcode
  [box type="info|warning|danger|success" align="left|center|right"]Your message here[/box]
  ```
- **Pros / Cons Lists:**
  ```shortcode
  [soft_list type="proslist"]<ul><li>Fast installation</li></ul>[/soft_list]
  [soft_list type="conslist"]<ul><li>Requires registration</li></ul>[/soft_list]
  ```
- **Buttons:**
  ```shortcode
  [button link="https://example.com" size="small|medium|large" color="gray|blue|green|red" target="true" nofollow="true"]Download[/button]
  ```
- **Custom Headings:**
  ```shortcode
  [title format="h2" color="#228ae6" bg="#ffffff" size="18" align="center"]Section Title[/title]
  ```
- **Software Specs & FAQ Blocks:**
  ```shortcode
  [specs]
  [faq]
  ```
- **In-Content Ad Slots:**
  ```shortcode
  [ad1]
  [ad2]
  [ad3]
  ```

---

## SEO & Structured Data (Schema.org)

SoftDown automatically generates rich JSON-LD structured data (located in `app/views/schemas/`):
- `SoftwareApplication` schema (`application-schema.php`) — Includes operating system, category, file size, version, price (`0`), and aggregate star ratings.
- `FAQPage` schema (`faq-schema.php` & `post-faq-schema.php`)
- `NewsArticle` / `TechArticle` schema (`news-schema.php` & `tech-schema.php`)
- `WebSite` SearchAction schema (`search-box-schema.php`)

---

## Directory Structure

```text
softdown/
├── app/
│   ├── Admin/                 # Vue-powered dashboard panels, metaboxes, fields & REST API
│   ├── Classes/               # Core classes (ReleaseManager, SoftRating, Cache, BlockGenerator, etc.)
│   ├── functions/             # Theme setup, helpers, AJAX handlers, pagination & script loaders
│   ├── parts/                 # Header/footer/analytics/style template parts
│   ├── shortcodes/            # Shortcode definitions & TinyMCE shortcode generator
│   ├── translations/          # Dashboard UI translation strings
│   ├── views/                 # Frontend templates (app details, homepage blocks, schemas, common UI)
│   └── widgets/               # Custom WordPress widgets & sidebar registrations
├── assets/                    # Frontend CSS, skins, JS, SVG icons, and web fonts
├── languages/                 # Gettext translation files (.po, .mo, .pot)
├── download.php               # Dedicated software download template
├── os.php                     # Operating system archive template
├── single-software.php        # Single software/app template
├── taxonomy-categories.php    # App categories archive template
├── taxonomy-developer.php     # Software developer archive template
├── versions.php               # Software versions history template
├── functions.php              # Theme bootstrapper and constants
└── style.css                  # Main LTR stylesheet & theme header
```

---

## Translations & RTL Support

SoftDown is fully internationalized (`sd` text domain) and switches automatically between LTR (`style.css`) and RTL (`style-rtl.css` / `rtl.css`) layouts depending on the active site locale.

Included language packs in `languages/`:
- English (Default `default.pot`)
- Arabic (`ar`, `ar_MA`)
- Portuguese (`pt`)

---

# AppZone Theme — Custom Edition

This repository contains the AppZone visual redesign built on top of the original SoftDown theme. The original theme structure, PHP templates, download handlers, software post type, taxonomies, dashboard, and other core features are retained. AppZone adds a separate visual layer so the core templates can continue to be maintained independently.

## AppZone visual features

- Light interface using white surfaces with purple and blue accents.
- Optional dark interface using charcoal surfaces and neon-purple accents.
- Front-end theme switcher with the preference saved in the visitor's browser.
- Redesigned software cards, homepage content sections, software detail layout, archive/category pages, navigation, search panel, and footer.
- Responsive layouts and RTL-aware spacing.
- Reduced-motion support for visitors who request less animation.

## Installation

1. Download the ZIP for the **appzone-redesign** branch from the repository's Branches page.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate **AppZone Theme**.
4. Open **Settings → Permalinks** and click **Save Changes** once.
5. Check the theme's own settings/dashboard and configure the site menus, homepage blocks, logo, widgets, and software download entries as needed.

The ZIP must contain the theme files with `style.css` at the theme directory root. Do not upload the repository's source archive if it nests the theme one directory too deep; WordPress must detect `style.css` directly inside the uploaded theme folder.

## Compatibility and testing notes

- The AppZone layer is loaded from `assets/css/appzone-design.css` and `assets/js/appzone-theme.js`; the original SoftDown styles and scripts remain in place.
- The dark/light preference is stored in the browser under `appzone-theme-preference`. Clearing the browser's site storage resets the preference to light.
- After installing, test the homepage, navigation on desktop and mobile, search suggestions/results, category/archive pagination, a software detail page, download/version links, and the WordPress theme settings.
- Clear any WordPress, server, CDN, and browser caches after updating the theme.
- A successful source-code review does not replace a live WordPress compatibility test. Test on a staging site before using it on a production site.

## Upstream attribution

AppZone is derived from SoftDown. The original author attribution, GPL license notice, and upstream text domain are intentionally retained. Review the original license and upstream documentation before redistributing modified copies.
