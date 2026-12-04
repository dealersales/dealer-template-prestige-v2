#!/usr/bin/env bash
# UK numbers in tel: links travel better in E.164 - a phone's dialler treats
# 07843 921160 as local to the phone, not to the dealer.
e164() {
    local d
    d="$(digits "$1")"
    case "$d" in
        0*)  printf '+44%s' "${d#0}" ;;
        44*) printf '+%s' "$d" ;;
        *)   printf '%s' "$d" ;;
    esac
}
# Start a new dealer from the blank template.
#
#   cd customer-websites/_template-prestige && ./new-dealer.sh
#   ./new-dealer.sh --domain example.co.uk --name "Example Motors" ...   (scripted)
#
# Copies the template to customer-websites/<domain>, answers the placeholders,
# writes config.php and then runs check-setup.sh so you can see exactly what is
# still missing before the site goes anywhere near a domain.
#
# Nothing is invented. Anything you leave blank stays as a {{PLACEHOLDER}} and
# the check at the end will keep failing until it is filled.

set -uo pipefail

HERE="$(cd "$(dirname "$0")" && pwd)"
REPO="$(cd "$HERE/../.." && pwd)"
CUSTOMER_WEBSITES="$REPO/customer-websites"

ask() {  # ask <variable> <prompt> [default] [required]
    local __var="$1" __prompt="$2" __default="${3:-}" __required="${4:-}"
    local __answer=""
    if [ -n "$__default" ]; then
        printf '  %s [%s]: ' "$__prompt" "$__default"
    else
        printf '  %s: ' "$__prompt"
    fi
    read -r __answer
    [ -z "$__answer" ] && __answer="$__default"
    if [ -n "$__required" ] && [ -z "$__answer" ]; then
        printf '    required - run it again\n' >&2
        exit 1
    fi
    printf -v "$__var" '%s' "$__answer"
}

digits() { printf '%s' "$1" | tr -cd '0-9'; }

echo "New dealer from the blank template"
echo "----------------------------------"

DOMAIN="${DOMAIN:-}"; DEALER_NAME="${DEALER_NAME:-}"; TOWN="${TOWN:-}"; CARRO_ID="${CARRO_ID:-}"

# flags win, prompts fill the gaps
while [ $# -gt 0 ]; do
    case "$1" in
        --domain) DOMAIN="$2"; shift 2 ;;
        --name) DEALER_NAME="$2"; shift 2 ;;
        --town) TOWN="$2"; shift 2 ;;
        --carro) CARRO_ID="$2"; shift 2 ;;
        *) echo "unknown option: $1" >&2; exit 2 ;;
    esac
done

[ -n "$DOMAIN" ]      || ask DOMAIN "Domain (no https, no www)" "" required

# A wrong domain is the most expensive typo in the process - it keys the folder,
# the canonical, the sitemap and every absolute URL. Warn (don't block) when the
# name doesn't resolve at all: a typo looks exactly like an unpointed domain.
if [ -z "${SKIP_DNS_CHECK:-}" ] && command -v dig >/dev/null 2>&1; then
    if [ -z "$(dig +short "$DOMAIN" A 2>/dev/null)$(dig +short "www.$DOMAIN" A 2>/dev/null)" ] && \
       ! dig +short NS "$DOMAIN" 2>/dev/null | grep -q . ; then
        printf '  ! %s does not resolve and has no nameservers - check the spelling\n' "$DOMAIN"
        printf '    (a brand-new domain looks the same; press Return to carry on)\n'
    fi
fi
[ -n "$DEALER_NAME" ] || ask DEALER_NAME "Dealer name as it appears on the site" "" required
[ -n "$TOWN" ]        || ask TOWN "Town" "" required
[ -n "$CARRO_ID" ]    || ask CARRO_ID "Carro dealer ID" "" required
CARRO_API_KEY="${CARRO_API_KEY:-}"; [ -n "$CARRO_API_KEY" ] || ask CARRO_API_KEY "Carro stock-export API key (ask Mike)" "" required

PHONE="${PHONE:-}";               [ -n "$PHONE" ] || ask PHONE "Phone as displayed (e.g. 01234 567890)" "" required
COMPANY_NAME="${COMPANY_NAME:-}"; [ -n "$COMPANY_NAME" ] || ask COMPANY_NAME "Registered company name" "$DEALER_NAME Ltd"
TRADE_NAME="${TRADE_NAME:-}";     [ -n "$TRADE_NAME" ] || ask TRADE_NAME "Second trading name (blank if none)" ""
REGION="${REGION:-}";             [ -n "$REGION" ] || ask REGION "County / region" ""
AREA="${AREA:-}";                 [ -n "$AREA" ] || AREA="$TOWN${REGION:+ and $REGION}"
STREET="${STREET:-}";             [ -n "$STREET" ] || ask STREET "Street address" ""
POSTCODE="${POSTCODE:-}";         [ -n "$POSTCODE" ] || ask POSTCODE "Postcode" ""
ADDRESS="${ADDRESS:-}";           [ -n "$ADDRESS" ] || ADDRESS="$STREET, $TOWN, $POSTCODE"
EMAIL="${EMAIL:-}";               [ -n "$EMAIL" ] || ask EMAIL "Email" "info@$DOMAIN"
FRN="${FRN:-}";                   [ -n "$FRN" ] || ask FRN "FCA firm reference number (blank if not authorised yet)" ""
COMPANY_NO="${COMPANY_NO:-}";     [ -n "$COMPANY_NO" ] || ask COMPANY_NO "Companies House number (blank if not registered)" ""
ICO="${ICO:-}";                   [ -n "$ICO" ] || ask ICO "ICO registration number (blank if not registered)" ""
GA4_ID="${GA4_ID:-}";             [ -n "$GA4_ID" ] || ask GA4_ID "GA4 measurement ID (blank if none)" ""
FACEBOOK_HANDLE="${FACEBOOK_HANDLE:-}";           [ -n "$FACEBOOK_HANDLE" ] || ask FACEBOOK_HANDLE "Facebook handle (blank if none)" ""
INSTAGRAM_HANDLE="${INSTAGRAM_HANDLE:-}";         [ -n "$INSTAGRAM_HANDLE" ] || ask INSTAGRAM_HANDLE "Instagram handle (blank if none)" ""
TIKTOK_HANDLE="${TIKTOK_HANDLE:-}";               [ -n "$TIKTOK_HANDLE" ] || ask TIKTOK_HANDLE "TikTok handle (blank if none)" ""
YOUTUBE_HANDLE="${YOUTUBE_HANDLE:-}";             [ -n "$YOUTUBE_HANDLE" ] || ask YOUTUBE_HANDLE "YouTube handle (blank if none)" ""
DEALER_HISTORY="${DEALER_HISTORY:-}";             [ -n "$DEALER_HISTORY" ] || ask DEALER_HISTORY "One line on how long they have traded (blank = neutral copy)" ""
DEALER_OFFER_TITLE="${DEALER_OFFER_TITLE:-}";     [ -n "$DEALER_OFFER_TITLE" ] || ask DEALER_OFFER_TITLE "Headline offer, e.g. 3 Years Free Servicing (blank = none)" ""
if [ -z "$DEALER_OFFER_TITLE" ]; then
    DEALER_OFFER_DETAIL=""
else
    DEALER_OFFER_DETAIL="${DEALER_OFFER_DETAIL:-}"
    [ -n "$DEALER_OFFER_DETAIL" ] || ask DEALER_OFFER_DETAIL "Offer detail and any conditions (who does the work)" ""
fi
CODEWEAVERS_KEY="${CODEWEAVERS_KEY:-}";           [ -n "$CODEWEAVERS_KEY" ] || ask CODEWEAVERS_KEY "CodeWeavers key (blank = leave for Mike)" ""

# Warranty and aftersales. Only asked because every page that used to say "3-month
# warranty" and "MOT and service centre" now reads these: a dealer who gives neither
# should not publish either claim.
DEALER_WARRANTY_MONTHS="${DEALER_WARRANTY_MONTHS:-}"
[ -n "$DEALER_WARRANTY_MONTHS" ] || ask DEALER_WARRANTY_MONTHS "Months of warranty included with every car (blank = none)" ""
case "$DEALER_WARRANTY_MONTHS" in
    ''|*[!0-9]*) DEALER_WARRANTY_MONTHS=0 ;;
esac
if [ "$DEALER_WARRANTY_MONTHS" != "0" ]; then
    DEALER_WARRANTY_OPTIONS="${DEALER_WARRANTY_OPTIONS:-}"
    [ -n "$DEALER_WARRANTY_OPTIONS" ] || ask DEALER_WARRANTY_OPTIONS "Extended warranty options, e.g. 6 or 12 months (blank = none)" ""
else
    DEALER_WARRANTY_OPTIONS=""
fi
DEALER_MOT_SERVICE="${DEALER_MOT_SERVICE:-}"
[ -n "$DEALER_MOT_SERVICE" ] || ask DEALER_MOT_SERVICE "Own MOT bay or service centre? (y/N)" "n"
case "$DEALER_MOT_SERVICE" in
    y|Y|yes|YES) DEALER_MOT_SERVICE="yes" ;;
    *)           DEALER_MOT_SERVICE="" ;;
esac

# WhatsApp is its own answer, never derived from the phone number. Deriving it put a
# landline into every wa.me link on the site, i.e. a chat that opens and never replies.
WHATSAPP_RAW="${WHATSAPP_RAW:-}"
[ -n "$WHATSAPP_RAW" ] || ask WHATSAPP_RAW "WhatsApp number, e.g. 07123 456789 (blank = none)" ""
if [ -n "$WHATSAPP_RAW" ]; then
    WHATSAPP="$(digits "$WHATSAPP_RAW")"
    case "$WHATSAPP" in
        0*) WHATSAPP="44${WHATSAPP#0}" ;;
    esac
else
    WHATSAPP=""
fi

MOBILE_RAW="${MOBILE_RAW:-}"
[ -n "$MOBILE_RAW" ] || ask MOBILE_RAW "Second number (mobile) as displayed, blank if none" ""
MOBILE="$MOBILE_RAW"
if [ -n "$MOBILE_RAW" ]; then
    MOBILE_TEL="$(e164 "$MOBILE_RAW")"
else
    MOBILE_TEL=""
fi

TRAVEL_SPEC="${TRAVEL_SPEC:-}"
[ -n "$TRAVEL_SPEC" ] || ask TRAVEL_SPEC "Travel row: 'mins|place|note' joined by ';' e.g. 10|Town centre|;35|Manchester Airport| (blank = no row)" ""

DSC_DIRECTORY_URL="${DSC_DIRECTORY_URL:-}"
[ -n "$DSC_DIRECTORY_URL" ] || ask DSC_DIRECTORY_URL "Dealer's page on the Cars For Sale directory (blank = no credit link)" ""

PHONE_TEL="$(e164 "$PHONE")"

DEST="$CUSTOMER_WEBSITES/${DOMAIN#www.}"
if [ -e "$DEST" ]; then
    echo
    echo "  $DEST already exists - refusing to overwrite. Move it or pick another domain." >&2
    exit 1
fi

echo
echo "  -> $DEST"
mkdir -p "$DEST"
# everything except this script, the guide and the check itself
( cd "$HERE" && tar -cf - --exclude="./new-dealer.sh" --exclude="./.git" . ) | tar -xf - -C "$DEST"

DOMAIN="$DOMAIN" DEALER_NAME="$DEALER_NAME" COMPANY_NAME="$COMPANY_NAME" TRADE_NAME="$TRADE_NAME" \
TOWN="$TOWN" REGION="$REGION" AREA="$AREA" STREET="$STREET" POSTCODE="$POSTCODE" ADDRESS="$ADDRESS" \
PHONE="$PHONE" PHONE_TEL="$PHONE_TEL" WHATSAPP="$WHATSAPP" EMAIL="$EMAIL" FRN="$FRN" \
COMPANY_NO="$COMPANY_NO" GA4_ID="$GA4_ID" FACEBOOK_HANDLE="$FACEBOOK_HANDLE" \
INSTAGRAM_HANDLE="$INSTAGRAM_HANDLE" TIKTOK_HANDLE="$TIKTOK_HANDLE" YOUTUBE_HANDLE="$YOUTUBE_HANDLE" CARRO_ID="$CARRO_ID" \
CODEWEAVERS_KEY="$CODEWEAVERS_KEY" CARRO_API_KEY="$CARRO_API_KEY" MOBILE="$MOBILE" MOBILE_TEL="$MOBILE_TEL" \
DSC_DIRECTORY_URL="$DSC_DIRECTORY_URL" \
/usr/bin/env python3 - "$DEST" <<'PY'
import os, re, sys

root = sys.argv[1]
v = {k: os.environ.get(k, "") for k in (
    "DEALER_NAME","COMPANY_NAME","TRADE_NAME","TOWN","REGION","AREA","STREET","POSTCODE","ADDRESS",
    "PHONE","PHONE_TEL","WHATSAPP","EMAIL","DOMAIN","FRN","COMPANY_NO","GA4_ID",
    "FACEBOOK_HANDLE","INSTAGRAM_HANDLE","TIKTOK_HANDLE","YOUTUBE_HANDLE",
    "MOBILE","MOBILE_TEL","DSC_DIRECTORY_URL","CARRO_API_KEY")}

# A public-facing string is only replaced when we actually know it; otherwise the
# placeholder stays and the check at the end keeps complaining.
changed = 0
for dirpath, dirnames, filenames in os.walk(root):
    dirnames[:] = [d for d in dirnames if d not in ("cache", ".git")]
    for name in filenames:
        if name != ".htaccess" and os.path.splitext(name)[1].lower() not in (".php", ".txt", ".json", ".css", ".js", ".md", ".html"):
            continue
        p = os.path.join(dirpath, name)
        try:
            s = open(p, encoding="utf-8").read()
        except Exception:
            continue
        o = s
        for k, val in v.items():
            if not val:
                continue
            if k == "DOMAIN" and name == ".htaccess":
                # In .htaccess the domain is a rewrite pattern: the dots must be literal.
                s = s.replace("{{DOMAIN}}", val.replace(".", r"\."))
            else:
                s = s.replace("{{%s}}" % k, val)

        # A blank analytics id has to blank the constant. Left as '{{GA4_ID}}' the
        # placeholder is a truthy string, so the gtag block renders with the literal
        # in it on every page of a build that has no analytics at all.
        if not v.get("GA4_ID"):
            s = s.replace("'{{GA4_ID}}'", "''")

        # A dealer with no TikTok should not ship a broken icon or a false
        # sameAs. Drop the link and the schema entry rather than leave a
        # placeholder in the markup.
        # A dealer with no FCA number or no company number must not publish the
        # line at all - "FCA number: " with nothing after it reads as a claim.
        for token, line_re in (("FRN", r'^- FCA number:.*\n'),
                               ("COMPANY_NO", r'^- Company number:.*\n')):
            if v.get(token):
                continue
            s = re.sub(line_re, "", s, flags=re.M)
            s = s.replace("'{{%s}}'" % token, "''")
            s = s.replace("{{%s}}" % token, "")

        for token in ("FACEBOOK_HANDLE", "INSTAGRAM_HANDLE", "TIKTOK_HANDLE", "YOUTUBE_HANDLE", "TRADE_NAME"):
            if v.get(token):
                continue
            if token == "TRADE_NAME":
                s = s.replace("{{TRADE_NAME}}", v["DEALER_NAME"])
                continue
            s = re.sub(r'<a[^>]*\{\{%s\}\}[^>]*>.*?</a>\s*' % token, "", s, flags=re.S)
            s = re.sub(r'"https://[^"]*\{\{%s\}\}[^"]*"\s*,\s*' % token, "", s)
            s = re.sub(r',\s*"https://[^"]*\{\{%s\}\}[^"]*"' % token, "", s)
            s = s.replace("{{%s}}" % token, "")

        # No WhatsApp number: drop the buttons rather than ship wa.me/ links. The
        # number is its own answer now, so a landline dealer simply has no WhatsApp.
        if not v.get("WHATSAPP"):
            s = re.sub(r'<a[^>]*\{\{WHATSAPP\}\}[^>]*>.*?</a>\s*', "", s, flags=re.S)
            s = re.sub(r"echo '<div><a class=\"btn btn-whatsapp[^\n]*\n", "", s)
            s = s.replace("'{{WHATSAPP}}'", "''")
            s = s.replace("{{WHATSAPP}}", "")

        # Social links live in config.php now. A blank handle removes its line, so the
        # contact panel can tell it has nothing to show and drops the whole block.
        for token, const in (("FACEBOOK_HANDLE", "DEALER_FACEBOOK"),
                             ("INSTAGRAM_HANDLE", "DEALER_INSTAGRAM"),
                             ("TIKTOK_HANDLE", "DEALER_TIKTOK"),
                             ("YOUTUBE_HANDLE", "DEALER_YOUTUBE")):
            if v.get(token):
                continue
            s = re.sub(r"^define\('%s',\s*'[^']*'\);\n" % const, "", s, flags=re.M)
            s = s.replace("{{%s}}" % token, "")

        # Blank answers must not leave literal {{TOKENS}} in the schema address.
        for token in ("STREET", "POSTCODE", "ADDRESS", "AREA", "EMAIL", "REGION", "TOWN"):
            if not v.get(token):
                s = s.replace("{{%s}}" % token, "")

        # No handles at all: nothing left to strip beyond the token, the panel is
        # already conditional at runtime.
        if s != o:
            open(p, "w", encoding="utf-8").write(s)
            changed += 1

# dealer id + CodeWeavers key are code, not copy
cfg = os.path.join(root, "config.example.php")
if os.path.exists(cfg):
    s = open(cfg, encoding="utf-8").read()
    s = s.replace("define('CARRO_DEALER_ID', 0);", "define('CARRO_DEALER_ID', %s);" % os.environ.get("CARRO_ID", "0"))
    # The key is a config constant and both widget files read it. This script used to
    # write it into the widget markup, which stopped working the moment the markup
    # started reading CODEWEAVERS_KEY: the key was asked for, then dropped, and the
    # calculator stayed hidden.
    key = os.environ.get("CODEWEAVERS_KEY", "").strip()
    if key:
        esc = key.replace("\\", "\\\\").replace("'", "\\'")
        s = re.sub(r"define\('CODEWEAVERS_KEY',\s*''\);", "define('CODEWEAVERS_KEY', '%s');" % esc, s, count=1)
    open(cfg, "w", encoding="utf-8").write(s)

print("  rewrote %d files" % changed)
PY

# config.php for the build, staging on until the dealer signs off
if [ -f "$DEST/config.example.php" ]; then
    cp "$DEST/config.example.php" "$DEST/config.php"
    sed -i '' "s/define('IS_STAGING', false);/define('IS_STAGING', true);/" "$DEST/config.php" 2>/dev/null \
      || sed -i "s/define('IS_STAGING', false);/define('IS_STAGING', true);/" "$DEST/config.php"

    # The second number and the footer credit are constants rather than tokens: a
    # blank answer has to blank the constant, or the site prints "Mobile:" with
    # nothing after it.
    python3 - "$DEST/config.php" "$MOBILE" "$MOBILE_TEL" "$DSC_DIRECTORY_URL" "$TRAVEL_SPEC" <<'PYMOB'
import sys
p, mobile, mobile_tel, directory, travel_spec = sys.argv[1:6]
s = open(p, encoding="utf-8").read()
for const, val in (("DEALER_MOBILE", mobile),
                   ("DEALER_MOBILE_TEL", mobile_tel),
                   ("DSC_DIRECTORY_URL", directory)):
    s = s.replace("define('%s', '');" % const,
                  "define('%s', '%s');" % (const, val.replace("'", "")))

rows = []
for part in [x for x in travel_spec.split(";") if x.strip()]:
    bits = [b.strip() for b in part.split("|")]
    if len(bits) >= 2 and bits[1]:
        rows.append((bits[0] or "", bits[1], bits[2] if len(bits) > 2 else ""))

if rows:
    body = "".join(
        "    ['minutes' => '%s', 'label' => '%s', 'note' => '%s'],\n"
        % (m, l.replace("'", ""), n.replace("'", "")) for m, l, n in rows)
    s = s.replace("define('TRAVEL_LANDMARKS', []);",
                  "define('TRAVEL_LANDMARKS', [\n%s]);" % body)

open(p, "w", encoding="utf-8").write(s)
PYMOB

    # History and offer are dealer facts, not placeholders: they are only written
    # when supplied, so an unanswered question leaves neutral copy rather than a
    # claim nobody at this dealership has made.
    python3 - "$DEST/config.php" "$DEALER_HISTORY" "$DEALER_OFFER_TITLE" "$DEALER_OFFER_DETAIL" \
             "$DEALER_WARRANTY_MONTHS" "$DEALER_WARRANTY_OPTIONS" "$DEALER_MOT_SERVICE" "$ICO" <<'PYCFG'
import re, sys
path, history, title, detail, wmonths, woptions, wmot, ico = sys.argv[1:9]
s = open(path, encoding="utf-8").read()
for name, val in (("DEALER_HISTORY", history), ("DEALER_OFFER_TITLE", title), ("DEALER_OFFER_DETAIL", detail)):
    if not val:
        continue
    esc = val.replace("\\", "\\\\").replace("'", "\\'")
    s = re.sub(r"define\('%s',\s*''\);" % name, "define('%s', '%s');" % (name, esc), s, count=1)

# Warranty and aftersales: written only from an answer, never assumed.
def put(name, value):
    global s
    s = re.sub(r"define\('%s',\s*[^;]*\);" % name, "define('%s', %s);" % (name, value), s, count=1)

if str(wmonths).isdigit():
    put("DEALER_WARRANTY_MONTHS", str(int(wmonths)))
if woptions:
    put("DEALER_WARRANTY_OPTIONS", "'%s'" % woptions.replace("\\", "\\\\").replace("'", "\\'"))
if wmot:
    put("DEALER_MOT_SERVICE", "'yes'")
if ico:
    put("DEALER_ICO", "'%s'" % ico.replace("\\", "\\\\").replace("'", "\\'"))

open(path, "w", encoding="utf-8").write(s)
PYCFG
fi

echo
echo "Still to do by hand:"
echo "  - the opening hours in config.php (the template default is not this dealer's)"
echo "  - local copy (the placeholders are gone, the words are not written for you yet)"
echo "  - assets/hero0.jpg, assets/logo.png, favicons, assets/img/hero/webp/*"
echo "  - the redirect map in .htaccess, from the outgoing site's sitemap"
echo "  - data/reviews.json, or point the page at the review manager"
[ -z "$CODEWEAVERS_KEY" ] && echo "  - the CodeWeavers key, in config.php (CODEWEAVERS_KEY)"
[ "$DEALER_WARRANTY_MONTHS" != "0" ] && echo "  - the warranty page's cover bullets, against what the dealer actually gives"
echo
echo "Then check it:"
echo "  $DEST/check-setup.sh"
echo

"$DEST/check-setup.sh" "$DEST"
