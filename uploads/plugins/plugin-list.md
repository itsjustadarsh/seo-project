# WordPress Plugin List

Install all plugins from WordPress Admin -> Plugins -> Add New. Do not commit plugin .zip files to git.

## Required Plugins (7 total)

| # | Plugin | Version | Install From | Purpose |
|---|---|---|---|---|
| 1 | Rank Math SEO (Free) | Latest | WP Plugin Directory | SEO: meta, sitemap, schema, redirects, breadcrumbs |
| 2 | Advanced Custom Fields (Free) | Latest | WP Plugin Directory | Custom fields for shoe data |
| 3 | WPForms Lite | Latest | WP Plugin Directory | Contact form |
| 4 | ShortPixel Image Optimizer (Free) | Latest | WP Plugin Directory | Image compression + WebP |
| 5 | UpdraftPlus (Free) | Latest | WP Plugin Directory | Automated backups |
| 6 | Wordfence Security (Free) | Latest | WP Plugin Directory | Firewall + security |
| 7 | WP Super Cache | Latest | WP Plugin Directory | Origin page caching |

## Configuration Notes

### Rank Math
- Run setup wizard on first activation
- Enable modules: SEO Analysis, Sitemap, Schema, Redirections, 404 Monitor, Link Counter
- Set default schema: Article for posts, Product for shoes (configure in Titles & Meta)
- Breadcrumbs: Enable in General Settings
- Sitemap: Exclude /compare/ and /shoe-finder/ pages

### ACF
- Field groups will be defined via PHP in the theme (inc/custom-fields.php)
- Alternatively, create field groups via ACF admin UI and export as PHP

### WP Super Cache
- Simple caching mode
- Exclude: /shoe-finder/, /compare/, /wp-admin/

### Wordfence
- Learning mode for first week, then switch to Enabled
- Brute force: 5 attempts / 5 minutes lockout
- Enable 2FA for admins

### UpdraftPlus
- Weekly backups (files + database)
- Remote storage: Google Drive or Dropbox

### ShortPixel
- 100 free credits/month
- Lossy compression, 80% quality
- Auto-generate WebP

## DO NOT Install

- Yoast SEO (overlaps with Rank Math)
- Elementor/page builders (using custom theme)
- WooCommerce (not an e-commerce site)
- Additional sitemap plugins (Rank Math includes this)
- Really Simple SSL (Cloudflare handles SSL)
