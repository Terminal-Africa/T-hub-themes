#!/usr/bin/env bash
# Builds upload-ready zips into dist/:
#   dist/bole-<version>.zip       upload in Network Admin > Themes > Add New
#   dist/thub-core-<version>.zip  upload in Network Admin > Plugins > Add New
# Usage: bin/build.sh
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p dist

version_of() { grep -m1 -E "^\s*\*?\s*Version:" "$1" | sed -E 's/.*Version:\s*//' | tr -d '[:space:]'; }

for theme in themes/*/; do
  slug=$(basename "$theme")
  ver=$(version_of "$theme/style.css")
  rm -f "dist/$slug-$ver.zip"
  (cd themes && zip -qr "../dist/$slug-$ver.zip" "$slug" -x '*.DS_Store')
  echo "dist/$slug-$ver.zip"
done

for plugin in plugins/*/; do
  slug=$(basename "$plugin")
  ver=$(version_of "$plugin/$slug.php")
  rm -f "dist/$slug-$ver.zip"
  (cd plugins && zip -qr "../dist/$slug-$ver.zip" "$slug" -x '*.DS_Store')
  echo "dist/$slug-$ver.zip"
done
