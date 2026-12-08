#!/usr/bin/env bash
# Builds dist/releaf-ap-landing.zip for upload via WordPress → Plugins → Add New → Upload.
set -euo pipefail
cd "$(dirname "$0")/../wp-plugin"
mkdir -p ../dist
rm -f ../dist/releaf-ap-landing.zip
zip -rq ../dist/releaf-ap-landing.zip releaf-ap-landing -x '*.DS_Store'
echo "dist/releaf-ap-landing.zip"
