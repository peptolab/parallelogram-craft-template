# Craft CMS 5 Skeleton

A starter project for Craft CMS 5 with a webpack build pipeline, SCSS, and [@parallelogram-js/core](https://www.npmjs.com/package/@parallelogram-js/core).

## Requirements

- PHP 8.3+
- SSH access to the `parallelogram-dev` GitHub repositories (the Parallelogram plugins install from their tags with git)
- Composer
- Node.js 20+
- MySQL 8.0+ or PostgreSQL 13+

## Quick Start

```bash
git clone <repo-url> my-site
cd my-site
make setup
```

This will:
1. Install Composer and npm dependencies
2. Copy `.env.example.dev` to `.env`
3. Run the Craft setup wizard (database, admin account)

## Parallelogram plugins

The site starts on the Parallelogram suite:

- **SEO**: `{{ seo() }}` in `_meta.twig` writes the title, meta tags and JSON-LD. `_layout.twig` renders the page's content first, so entry templates can call `seo.set()` and `seo.schema()`. Pages get an SEO field from the setup migration. Fill in the site's identity under SEO's settings after setup.
- **Nav**: the setup migration creates the **Main menu**, read in `_header.twig` with `craft.pNav.tree('mainMenu')`.
- **Images**: the image blocks call `asset.picture()` with the `full`, `half` and `carousel` size sets (AVIF with a JPEG fallback), lazy-loaded by ParallelogramJS's Lazysrc, started in `asset/js/core/App.js`. Variants are written to `web/asset/variant` (git-ignored). Adjust the size sets to the design under Images' settings.
- **Critical CSS**: `asset/css/inline.scss` builds `web/asset/css/inline.css`, inlined with `{% criticalcss %}`; the full stylesheet loads with `{% deferredcss %}`.
- **Cache**: on in production only (`config/p-cache.php`). Set up the server with `php craft p-cache/nginx` when the site goes live, and turn on `edgeCaching` if Cloudflare caches its HTML. `asyncCsrfInputs` is on in `config/general.php`, so forms on cached pages get each visitor's own CSRF token.

## Commands

| Command | Description |
|---------|-------------|
| `make install` | Install Composer and npm dependencies |
| `make setup` | Full setup (install + env + Craft wizard) |
| `make dev` | Watch for changes with webpack (development mode) |
| `make build` | Production build |

Or use npm directly:

```bash
npm run dev      # Watch mode (development)
npm run build    # Production build
```

## Project Structure

```
├── asset/                  # Source assets (JS/SCSS)
│   ├── js/
│   │   ├── core/
│   │   │   └── App.js      # Core app bootstrap
│   │   └── app.js           # Main entry point
│   └── css/
│       ├── app.scss          # Main SCSS entry
│       ├── _variables.scss   # SCSS variables
│       ├── _mixins.scss      # SCSS mixins
│       ├── _base.scss        # Base/reset styles
│       └── components/       # Component styles
├── config/                 # Craft configuration
│   ├── general.php
│   ├── project/             # Project config (version controlled)
│   └── ...
├── templates/              # Twig templates
│   ├── _layout.twig         # Base layout
│   ├── _meta.twig           # Head meta/assets
│   ├── _header.twig         # Header/nav
│   ├── _footer.twig         # Footer
│   └── index.twig           # Homepage
├── web/                    # Document root
│   ├── cms/                 # Compiled assets (gitignored)
│   │   ├── js/app.js
│   │   └── css/app.css
│   └── index.php
├── webpack.config.js
├── postcss.config.js
└── Makefile
```

## Build Pipeline

- **Webpack 5** with Babel (ES2020+ transpilation)
- **SCSS** compiled with modern Sass API + PostCSS autoprefixer
- **MiniCssExtractPlugin** outputs CSS to `web/cms/css/`
- **TerserPlugin** minifies JS in production
- **@parallelogram-js/core** included with development condition exports

## New Project Checklist

When using this skeleton for a new project:

1. Update `package.json` — change `name`
2. Update `config/project/project.yaml` — change site `name`, `email`, `timeZone`
3. Update `config/project/sites/` and `siteGroups/` — change site names
4. Replace `web/favicon.ico` with your actual favicon
5. Run `make setup` to configure database and admin account
