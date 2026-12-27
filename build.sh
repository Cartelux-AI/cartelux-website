#!/usr/bin/env bash
set -euo pipefail

rm -rf dist
mkdir -p dist

for page in *.php; do
  php "$page" > "dist/${page%.php}.html"
done

# French and German versions of the home, solutions and demo pages
php lang/build.php

cp -r css js images fonts dist/
cp robots.txt sitemap.xml llms.txt favicon.ico _headers dist/
cp .htaccess dist/ 2>/dev/null || true
