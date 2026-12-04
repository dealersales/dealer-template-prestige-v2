#!/usr/bin/env bash
# Refuse to call a new dealer build "done" while it still carries placeholders,
# a previous dealer's data, or an invented review.
#
#   ./check-setup.sh            check this folder
#   ./check-setup.sh path/      check another build
#
# Exit 0 = clean. Exit 1 = something is still generic or inherited.

set -uo pipefail
ROOT="${1:-$(cd "$(dirname "$0")" && pwd)}"
cd "$ROOT" || exit 2

fail=0
say() { printf '%s\n' "$*"; }
bad() { printf '  FAIL  %s\n' "$*"; fail=1; }
ok()  { printf '  ok    %s\n' "$*"; }

say "Checking $ROOT"

# 1. placeholders left behind -------------------------------------------------
left=$(grep -rIl --include='*.php' --include='*.txt' --include='*.json' --include='*.md' -E '\{\{[A-Z_]+\}\}' . 2>/dev/null \
        | grep -v 'check-setup.sh' | grep -v 'SETUP.md' | grep -v 'CHANGELOG.md' || true)
if [ -n "$left" ]; then
  n=$(grep -rIoh --include='*.php' --include='*.txt' --include='*.json' -E '\{\{[A-Z_]+\}\}' . 2>/dev/null \
        | grep -v 'check-setup' | grep -v 'SETUP.md' | grep -v 'CHANGELOG.md' | sort -u | wc -l | tr -d ' ')
  bad "$n distinct placeholders still present in $([ -n "$left" ] && printf '%s\n' "$left" | wc -l | tr -d ' ') files"
  printf '%s\n' "$left" | sed 's/^/          /' | head -8
else
  ok "no placeholders left"
fi

# 2. other dealers' fingerprints ----------------------------------------------
# The dealer this build is FOR is read from config, so it is never flagged.
OWN=$(grep -hE "define\('DEALER_NAME'" config.php config.example.php 2>/dev/null | head -1 | sed -E "s/.*'DEALER_NAME',[[:space:]]*'([^']*)'.*/\1/")
[ -n "$OWN" ] && say "  dealer: $OWN"
for term in Southcoate Parkside Motorplug Belgrave "Centre Motor" "MND Automotive" "Southcoates"; do
  case "$(printf '%s' "$OWN" | tr 'A-Z' 'a-z')" in
    *"$(printf '%s' "$term" | tr 'A-Z' 'a-z')"*) continue ;;
  esac
  hits=$(grep -rIl --include='*.php' --include='*.txt' --include='*.json' --include='*.md' -i -- "$term" . 2>/dev/null | grep -v SETUP.md | grep -v check-setup.sh || true)
  [ -n "$hits" ] && bad "another dealer's name still present: $term ($(printf '%s\n' "$hits" | wc -l | tr -d ' ') files)"
done
[ $fail -eq 0 ] && ok "no other dealer names"

# 2b. donor fingerprints that are not a name ----------------------------------
# These shipped in the template's defaults and passed every earlier check, because
# none of them is a dealer's name.
for pat in ZC109046 53.758997 -0.294028 southcoatescarsales; do
  hits=$(grep -rIl -- "$pat" . 2>/dev/null | grep -v 'check-setup.sh' || true)
  [ -n "$hits" ] && bad "donor fingerprint still present: $pat ($(printf '%s\n' "$hits" | wc -l | tr -d ' ') files)"
done

# 3. config sanity ------------------------------------------------------------
if [ -f config.php ]; then
  did=$(grep -E "define\('CARRO_DEALER_ID'" config.php | grep -oE '[0-9]+' | head -1)
  [ "${did:-0}" = "0" ] && bad "CARRO_DEALER_ID is 0 - nothing loads without the dealer's Carro ID" || ok "Carro dealer id: $did"
  grep -q "IS_STAGING', true" config.php && say "  note  IS_STAGING is true (noindex) - correct until sign-off"
  if grep -q "TEMPLATE-DEFAULT-HOURS" config.php; then
    say "  note  opening hours are still the template default - take them from the dealer's Google profile"
  fi
else
  say "  note  no config.php yet - copy config.example.php and fill it in"
fi

# 4. CodeWeavers keys ---------------------------------------------------------
if [ -f config.php ] && grep -q "define('CODEWEAVERS_KEY', *'[^']\+'" config.php; then
  ok "CodeWeavers key set - on-site calculator on"
else
  say "  note  no CodeWeavers key yet - calculator hidden, Finance buttons open the questionnaire"
fi

# 5. reviews must be attributed ----------------------------------------------
if [ -f data/reviews.json ]; then
  python3 - "$ROOT" <<'PY'
import json, sys, os
p = os.path.join(sys.argv[1], "data/reviews.json")
try:
    rows = json.load(open(p, encoding="utf-8"))
except Exception as e:
    print(f"  FAIL  data/reviews.json is not valid JSON: {e}")
    sys.exit(1)
if not rows:
    print("  ok    no bundled reviews (page will read the manager or show an empty state)")
    sys.exit(0)
unattributed = [r for r in rows if not str(r.get("name", "")).strip() or not str(r.get("text", "")).strip()]
if unattributed:
    print(f"  FAIL  {len(unattributed)} review(s) with no name or no text - never publish those")
    sys.exit(1)
print(f"  ok    {len(rows)} reviews, all attributed")
PY
  [ $? -ne 0 ] && fail=1
fi

say ""
[ $fail -eq 0 ] && say "Clean. Nothing inherited, nothing generic." || say "Not ready - fix the FAIL lines above."
exit $fail
