#!/usr/bin/env bash
set -euo pipefail

file="site/plugins/icons/index.js"

perl -i -pe '
  s/#5[Dd]5[Dd]5[Dd]/var(--elevation-1)/g;
  s/#8[Aa]8[Aa]8[Aa]/var(--elevation-2)/g;
  s/#[Aa]3[Aa]3[Aa]3/var(--elevation-3)/g;
  s/#[Aa][Dd][Aa][Dd][Aa][Dd]/var(--elevation-4)/g;
' "$file"

echo "Done — replaced hex colors in $file"
