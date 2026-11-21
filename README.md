# SoleQuest

**Find Your Fit. Own Your Pace.**

A premium athletic footwear discovery, comparison, and affiliate marketing platform built as a university SEO project.

## Team

| Member | Roll Number | GitHub |
|---|---|---|
| Adarsh | E23CSEU1189 | itsjustadarsh |
| Abhijeet Singh | E23CSEU1142 | Abhi20037500 |
| Parth Azad | E23CSEU1032 | parthazad0812 |

## Tech Stack

- **CMS:** WordPress 6.x
- **Theme:** Custom lightweight theme (PHP + HTML + CSS)
- **Database:** MySQL 8.0
- **Hosting:** AWS Lightsail (WordPress blueprint, ap-south-1 Mumbai)
- **CDN/DNS/SSL:** Cloudflare Free
- **Domain:** solequest.in (Hostinger)
- **SEO:** Rank Math Free
- **Custom Fields:** ACF Free

## Architecture

```
Hostinger (domain registrar)
  -> Cloudflare Free (DNS + CDN + SSL)
    -> AWS Lightsail (WordPress blueprint, $5/mo)
      -> Custom WordPress Theme (PHP + HTML + CSS)
        -> Content managed via WordPress Admin
```

## Project Structure

```
seo-project/
├── theme/solequest/          # Custom WordPress theme
│   ├── style.css             # Theme metadata + base styles
│   ├── functions.php         # Theme setup, CPT, taxonomies
│   ├── front-page.php        # Homepage
│   ├── single-shoe.php       # Individual shoe review
│   ├── template-parts/       # Reusable partials
│   ├── inc/                  # PHP includes
│   └── assets/               # CSS, JS, images
├── docs/                     # Documentation (per-phase)
│   ├── deployment/           # Deployment step-by-step guides
│   └── university/           # SEO research & evidence
├── uploads/                  # Files to upload to WordPress
├── database/                 # Seed data
└── scripts/                  # Deployment notes & WP-CLI reference
```

## Development Phases

| Phase | Description | Status |
|---|---|---|
| 1 | Architecture & Planning | Done |
| 2 | UI/UX Design System | Pending |
| 3 | WordPress Setup (Lightsail) | Pending |
| 4 | Custom WordPress Theme | Pending |
| 5 | Product CPT & Fields | Pending |
| 6 | Public Pages & Styling | Pending |
| 7 | Smart Shoe Finder | Pending |
| 8 | Comparison Tool | Pending |
| 9 | SEO & Performance | Pending |
| 10 | Deployment | Pending |
| 11 | Testing & University Docs | Pending |

## How to Deploy Theme

1. Develop theme files locally in `theme/solequest/`
2. Upload to Lightsail via SFTP or SCP:
   ```
   scp -r theme/solequest/ bitnami@<lightsail-ip>:/opt/bitnami/wordpress/wp-content/themes/
   ```
3. Or zip and upload via WordPress Admin -> Appearance -> Themes -> Add New -> Upload

## Documentation

- [Phase 1: Architecture](docs/phase-1-architecture.md)
- [AWS Lightsail Setup](docs/deployment/aws-lightsail-setup.md)
- [Cloudflare DNS Setup](docs/deployment/cloudflare-dns-setup.md)
- [WordPress Configuration](docs/deployment/wordpress-configuration.md)
- [SSL Setup](docs/deployment/ssl-setup.md)
- [Theme Deployment](docs/deployment/theme-deployment.md)

## License

This project is developed for educational purposes as part of a university SEO course.
