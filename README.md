# SoleQuest

**Find Your Fit. Own Your Pace.**

An athletic footwear discovery, comparison and affiliate review site built on WordPress with a custom theme, developed as a university SEO project.

🌐 **Live site:** [solequest.in](https://solequest.in)

## Team

| Member | Roll Number | GitHub |
|---|---|---|
| Adarsh | E23CSEU1189 | [itsjustadarsh](https://github.com/itsjustadarsh) |
| Abhijeet Singh | E23CSEU1142 | [Abhi20037500](https://github.com/Abhi20037500) |
| Parth Azad | E23CSEU1032 | [parthazad0812](https://github.com/parthazad0812) |

## Features

- **Shoe reviews:** custom `shoe` post type with specs tables, ratings, pros/cons and affiliate links
- **Smart Shoe Finder:** answers a short quiz and recommends shoes using a scoring algorithm
- **Comparison tool:** compare shoes side by side
- **Browse by brand, activity and category:** custom taxonomies with dedicated archive pages
- **SEO built in:** JSON-LD structured data, breadcrumbs, clean URLs, Rank Math integration
- **Performance:** lightweight theme with no page builder, Apache caching and compression config, Cloudflare CDN

## Tech Stack

| Layer | Technology |
|---|---|
| CMS | WordPress 6.x |
| Theme | Custom (PHP, HTML, CSS, vanilla JS) |
| Database | MySQL 8.0 |
| Hosting | AWS Lightsail (ap-south-1, Mumbai) |
| CDN / DNS / SSL | Cloudflare Free |
| Domain | solequest.in (Hostinger) |
| Plugins | Rank Math SEO, ACF, WPForms Lite, ShortPixel, UpdraftPlus, Wordfence, WP Super Cache |

## Architecture

```
Hostinger (domain registrar)
  └─> Cloudflare (DNS + CDN + SSL)
        └─> AWS Lightsail (Apache + PHP + MySQL)
              └─> WordPress + SoleQuest theme
```

## Repository Structure

```
.
├── theme/solequest/              # Custom WordPress theme
│   ├── style.css                 # Theme header + base styles
│   ├── functions.php             # Theme bootstrap
│   ├── front-page.php            # Homepage
│   ├── single-shoe.php           # Shoe review page
│   ├── archive-shoe.php          # Shoe listing
│   ├── page-shoe-finder.php      # Shoe Finder page
│   ├── page-compare.php          # Comparison page
│   ├── taxonomy-*.php            # Brand / activity / category archives
│   ├── inc/                      # CPT, taxonomies, custom fields, schema, SEO tweaks, finder algorithm
│   ├── template-parts/           # Reusable partials (cards, specs table, CTAs, breadcrumbs)
│   └── assets/                   # css/, js/, images/
├── scripts/
│   ├── seed-shoes.php            # Seed shoe reviews
│   ├── seed-more-shoes.php       # Additional shoe data
│   ├── seed-content.php          # Seed pages and posts
│   ├── seo-setup.php             # Rank Math / SEO configuration
│   ├── apache-solequest-perf.conf# Apache caching and compression rules
│   ├── wp-cli-commands.md        # WP-CLI reference
│   └── deployment-notes.md       # Deployment checklist
├── database/
│   └── seed-data.sql             # Sample shoe data (reference SQL)
└── uploads/
    ├── plugins/plugin-list.md    # Required plugins and their configuration
    └── media/                    # Media placeholder
```

## Getting Started

1. Set up a WordPress install (local, or a Lightsail WordPress instance).
2. Install the plugins listed in [uploads/plugins/plugin-list.md](uploads/plugins/plugin-list.md).
3. Copy the theme into WordPress:
   ```bash
   scp -r theme/solequest/ <user>@<server-ip>:/var/www/html/wp-content/themes/
   ```
   Or zip `theme/solequest/` and upload it through **Appearance → Themes → Add New → Upload**.
4. Activate **SoleQuest** under **Appearance → Themes**.
5. Optionally load demo content with the seed scripts in `scripts/` (WP-CLI reference: [wp-cli-commands.md](scripts/wp-cli-commands.md)).

## License

Developed for educational purposes as part of a university SEO course.
