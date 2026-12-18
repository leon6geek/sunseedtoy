#!/usr/bin/env bash
# Build upload packages into dist/: child theme zip and mu-plugin zip. Parent GeneratePress is installed from wordpress.org, never bundled.
set -euo pipefail
REPO="$(cd "$(dirname "$0")/.." && pwd)"; mkdir -p "$REPO/dist"; cd "$REPO/source"
rm -f "$REPO/dist/"*.zip
zip -qr "$REPO/dist/sunseed-gp-child.zip" sunseed-gp-child -x '*.DS_Store'
zip -qr "$REPO/dist/sunseed-core-mu-plugin.zip" mu-plugins -x '*.DS_Store'
ls -la "$REPO/dist"
