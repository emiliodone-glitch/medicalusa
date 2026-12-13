#!/usr/bin/env bash
# Builds dist/benecorp-health.zip, ready to upload in WordPress
# (Appearance → Themes → Add New → Upload Theme).
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/benecorp-health.zip
zip -rq dist/benecorp-health.zip benecorp-health -x '*.DS_Store'
echo "dist/benecorp-health.zip ($(du -h dist/benecorp-health.zip | cut -f1))"
