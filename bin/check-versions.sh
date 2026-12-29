#!/usr/bin/env bash
# Fails if a theme or plugin changed since <base> without a higher Version.
# WordPress only offers an update when the version goes up, so a missed bump
# means the change never reaches the sites.
# Usage: bin/check-versions.sh origin/main
set -euo pipefail
cd "$(dirname "$0")/.."
base=$(git merge-base "$1" HEAD)
fail=0

version_in() { sed -nE 's/^[[:space:]*]*Version:[[:space:]]*([^[:space:]]+).*/\1/p' | head -n1; }

for dir in themes/*/ plugins/*/; do
  dir=${dir%/}; slug=${dir##*/}
  case $dir in themes/*) file=$dir/style.css ;; *) file=$dir/$slug.php ;; esac
  git diff --quiet "$base" HEAD -- "$dir" && continue
  new=$(version_in < "$file")
  old=$(git show "$base:$file" 2>/dev/null | version_in || true)
  if [ -n "$old" ] && { [ "$old" = "$new" ] || [ "$(printf '%s\n%s\n' "$old" "$new" | sort -V | tail -n1)" != "$new" ]; }; then
    echo "$slug changed but its version is still $new (was $old). Raise Version in $file."
    fail=1
  else
    echo "$slug: ${old:-new} -> $new"
  fi
done
exit $fail
