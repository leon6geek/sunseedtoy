#!/usr/bin/env bash
# Local test site: WordPress + GeneratePress + ACF + SQLite, theme and mu-plugin symlinked from this repo.
# Usage: scripts/local-wp.sh [/tmp/wp]   then open http://localhost:8080 (local only; never point at production).
set -euo pipefail
REPO="$(cd "$(dirname "$0")/.." && pwd)"; W="${1:-/tmp/wp}"; SITE="$W/site"; WP="php $W/wp-cli.phar --allow-root --path=$SITE"
mkdir -p "$W" && cd "$W"
[ -f wp-cli.phar ] || curl -sSfL -o wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
[ -f wp.zip ] || curl -sSfL -o wp.zip https://wordpress.org/latest.zip
for z in theme/generatepress plugin/advanced-custom-fields plugin/sqlite-database-integration; do
  f="$(basename $z).zip"; [ -f "$f" ] || curl -sSfL -o "$f" "https://downloads.wordpress.org/$z.zip"; done
rm -rf "$SITE" && unzip -q wp.zip && mv wordpress "$SITE"
cd "$SITE/wp-content"
unzip -q "$W/generatepress.zip" -d themes; unzip -q "$W/advanced-custom-fields.zip" -d plugins; unzip -q "$W/sqlite-database-integration.zip" -d plugins
S="$SITE/wp-content/plugins/sqlite-database-integration"
sed "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$S#; s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" "$S/db.copy" > db.php
ln -s "$REPO/source/sunseed-gp-child" themes/sunseed-gp-child
mkdir -p mu-plugins && ln -s "$REPO/source/mu-plugins/sunseed-core.php" mu-plugins/ && ln -s "$REPO/source/mu-plugins/sunseed-core" mu-plugins/
$WP config create --dbname=wp --dbuser=x --dbpass=x --skip-check
$WP config set WP_DEBUG true --raw; $WP config set WP_DEBUG_LOG true --raw; $WP config set WP_DEBUG_DISPLAY false --raw
$WP core install --url=http://localhost:8080 --title="Sunseed Toys" --admin_user=admin --admin_password=local-only --admin_email=admin@example.com --skip-email
$WP plugin activate advanced-custom-fields sqlite-database-integration
$WP theme activate sunseed-gp-child
$WP eval-file "$REPO/scripts/import.php" "$REPO"
cat > "$W/router.php" <<PHP
<?php
\$root = '$SITE'; \$p = parse_url(\$_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (\$p !== '/' && is_file(\$root.\$p)) return false;
if (is_dir(\$root.\$p) && is_file(\$root.rtrim(\$p,'/').'/index.php')) { require \$root.rtrim(\$p,'/').'/index.php'; return; }
\$_SERVER['SCRIPT_NAME'] = '/index.php'; require \$root.'/index.php';
PHP
echo "Start: php -S localhost:8080 -t $SITE $W/router.php"
