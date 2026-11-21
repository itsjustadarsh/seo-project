# Deployment Checklist

## Pre-Deployment

- [ ] All theme files committed to git
- [ ] Tested locally (if local WP environment available)
- [ ] No hardcoded IPs or credentials in theme files
- [ ] All images optimized

## Deployment Steps

1. [ ] SSH into Lightsail: `ssh -i ~/key.pem bitnami@STATIC_IP`
2. [ ] Take a snapshot/backup before deploying
3. [ ] Upload theme via SCP:
   ```
   scp -i ~/key.pem -r theme/solequest/ bitnami@STATIC_IP:/opt/bitnami/wordpress/wp-content/themes/
   ```
4. [ ] Fix permissions if needed:
   ```
   sudo chown -R bitnami:daemon /opt/bitnami/wordpress/wp-content/themes/solequest/
   ```
5. [ ] Clear WP Super Cache
6. [ ] Clear Cloudflare cache (if CSS/JS changed)
7. [ ] Test site in incognito window
8. [ ] Test on mobile device
9. [ ] Check browser console for errors

## Post-Deployment Verification

- [ ] Homepage loads correctly
- [ ] Navigation works
- [ ] Shoe pages render with custom fields
- [ ] Shoe Finder quiz works
- [ ] Comparison tool works
- [ ] Blog posts display correctly
- [ ] Contact form submits
- [ ] HTTPS working (padlock icon)
- [ ] No mixed content warnings
- [ ] Mobile responsive

## Rollback

If something breaks:
1. Restore from Lightsail snapshot
2. Or re-upload the previous theme version from git history
