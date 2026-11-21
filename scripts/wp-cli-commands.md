# Useful WP-CLI Commands

WP-CLI is pre-installed on Bitnami WordPress instances. Run from the WordPress directory:

```bash
cd /opt/bitnami/wordpress
```

## General

```bash
# Check WordPress version
wp core version --allow-root

# Update WordPress
wp core update --allow-root

# Update all plugins
wp plugin update --all --allow-root

# Check site health
wp site health --allow-root
```

## Content Management

```bash
# List all posts
wp post list --allow-root

# List all shoes (custom post type)
wp post list --post_type=shoe --allow-root

# Create a page
wp post create --post_type=page --post_title="About Us" --post_status=publish --allow-root

# Delete default content
wp post delete 1 --force --allow-root  # Hello World
wp post delete 2 --force --allow-root  # Sample Page
wp comment delete 1 --force --allow-root  # Sample comment
```

## Options

```bash
# Update site URL
wp option update siteurl 'https://solequest.in' --allow-root
wp option update home 'https://solequest.in' --allow-root

# Update permalink structure
wp rewrite structure '/blog/%postname%/' --allow-root
wp rewrite flush --allow-root
```

## Themes

```bash
# List themes
wp theme list --allow-root

# Activate theme
wp theme activate solequest --allow-root

# Delete unused themes
wp theme delete twentytwentythree --allow-root
```

## Plugins

```bash
# List plugins
wp plugin list --allow-root

# Install and activate a plugin
wp plugin install wordpress-seo --activate --allow-root

# Deactivate a plugin
wp plugin deactivate hello --allow-root
```

## Database

```bash
# Export database
wp db export backup.sql --allow-root

# Import database
wp db import backup.sql --allow-root

# Search and replace (useful for domain changes)
wp search-replace 'http://old-url.com' 'https://solequest.in' --allow-root
```

## Users

```bash
# Create user
wp user create adarsh adarsh@example.com --role=administrator --allow-root

# List users
wp user list --allow-root
```

## Cache

```bash
# Flush all caches
wp cache flush --allow-root

# Flush rewrite rules
wp rewrite flush --allow-root
```
