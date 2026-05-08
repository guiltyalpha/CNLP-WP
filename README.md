# CNLP-WP

WordPress install (themes, plugins, uploads) that backs the Collectible: NFT Launchpad (CNLP) blog. Content is consumed by `CNLP-WP-front` via WPGraphQL.

This is a **legacy** repo, kept for historical reference.

## Setup

1. Copy `wp-config-sample.php` to `wp-config.php` and configure DB credentials, salts and the WPGraphQL endpoint. `wp-config.php` is gitignored.
2. Set up a WordPress install pointing the document root at this directory.
3. Activate the bundled themes and the `wp-graphql*` plugins.

## CI/CD

GitHub Actions config lives in `.github/workflows/`. SonarCloud checks run on pushes to `main`, `dev`, `stage` and on pull requests.
