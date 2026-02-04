#!/usr/bin/env bash
# convert_html_to_php.sh
# WARNING: Run after creating a backup of microfinance-main.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
TARGET_DIR="${ROOT_DIR}/microfinance-main"

if [ ! -d "$TARGET_DIR" ]; then
  echo "Directory not found: $TARGET_DIR"
  exit 1
fi

echo "This script will rename all .html files under $TARGET_DIR to .php and update internal references."
read -p "Have you backed up microfinance-main? Type 'yes' to continue: " CONFIRM
if [ "$CONFIRM" != "yes" ]; then
  echo "Aborted."
  exit 1
fi

# Rename .html -> .php
find "$TARGET_DIR" -type f -name '*.html' -print0 | while IFS= read -r -d '' file; do
  new="${file%.html}.php"
  echo "Renaming: $file -> $new"
  mv "$file" "$new"
done

# Replace .html references in text files (php/js/css/md/html)
echo "Updating .html references to .php in text files..."
find "$TARGET_DIR" -type f \( -name '*.php' -o -name '*.js' -o -name '*.css' -o -name '*.md' -o -name '*.txt' \) -print0 | \
  xargs -0 perl -pi -e 's/(["'\''])((?:[^"'\''<>]*?)\.html)(["'\''])/$1 . ($2 =~ s/\.html$/.php/r) . $3/ge'
echo "Replacement pass complete. Please review changes with git or manual diff."
echo "Done."