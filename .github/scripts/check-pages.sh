#!/usr/bin/env bash
# Usage: check-pages.sh BASE_URL
# Fails if a public page doesn't return 200/302, or the 404 page isn't a 404.
base="$1"
fail=0
for path in / /about-us /privacy-policy /terms-and-conditions /courses /contact \
            /recommendation-quiz /auth/login /auth/register /auth/forget-password \
            /dashboard /my-courses /admin; do
  code=$(curl -s -o /tmp/page.html -w '%{http_code}' "$base$path")
  echo "$code $path"
  case "$code" in
    200|302) ;;
    *) fail=1; head -c 3000 /tmp/page.html; echo ;;
  esac
done
code=$(curl -s -o /dev/null -w '%{http_code}' "$base/no-such-page-404")
echo "$code /no-such-page-404 (expect 404)"
[ "$code" = 404 ] || fail=1
exit $fail
