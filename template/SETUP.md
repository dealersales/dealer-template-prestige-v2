# New dealer setup — blank template

A clean copy of the **Prestige** skin (the second DSC dealer template — warm
paper, ink and brass, Playfair Display over Mulish) with every trace of the
previous dealer removed. The look lives entirely in `css/theme-prestige.css`,
which `includes/header.php` links after the compiled `css/style.css`; a dealer
re-skin is two custom properties plus their logo. Copy this folder to `customer-websites/<domain>`, replace the
`{{PLACEHOLDERS}}`, and run `./check-setup.sh` before anything goes live.

The point of a blank template rather than a copy of a finished site: every
"previous dealer" bug we have had came from a copy — a stranger's CodeWeavers
key, invented reviews, stock photographs of cars the dealer does not sell, and a
tile about the wrong business. This folder has none of it.

## 1. Files

```
config.example.php  ->  config.php      (never commit config.php)
data/reviews.json                       (empty array as shipped)
_codeweavers.php                        (key blanked)
_codeweavers_finance.php                (key blanked)
```

## 2. Placeholders

`check-setup.sh` fails while any of these remain.

| Placeholder | Where it lands |
|---|---|
| `{{DEALER_NAME}}` | page copy, titles, schema |
| `{{COMPANY_NAME}}` | footer, complaints policy |
| `{{TRADE_NAME}}` | only if they trade under a second name |
| `{{TOWN}}`, `{{REGION}}`, `{{AREA}}` | local copy and meta |
| `{{ADDRESS}}`, `{{STREET}}`, `{{POSTCODE}}` | NAP block, schema |
| `{{PHONE}}`, `{{PHONE_TEL}}`, `{{WHATSAPP}}` | header, footer, CTAs |
| `{{EMAIL}}`, `{{DOMAIN}}` | forms, canonical |
| `{{FRN}}`, `{{COMPANY_NO}}` | compliance block |
| `{{GA4_ID}}` | analytics |
| `{{FACEBOOK_HANDLE}}`, `{{INSTAGRAM_HANDLE}}`, `{{TIKTOK_HANDLE}}`, `{{YOUTUBE_HANDLE}}` | social links |
| `CODEWEAVERS_KEY` (config constant, not a placeholder) | both CodeWeavers files read it |

## 3. The five things that bite

1. **There are two CodeWeavers files, one key.** `_codeweavers.php` drives the
   calculator on vehicle pages; `_codeweavers_finance.php` drives the Apply for
   Finance form. Both read `CODEWEAVERS_KEY` from `config.php`, so the key is set
   in one place. A key from another site renders a blank calculator or prints
   `401 Failed to authenticate` at the customer; no key at all hides the widget and
   shows the apply-for-finance panel instead, which is the safe state.
2. **Reviews must be real and attributed.** Either point the page at the review
   manager (`fetch_reviews(CARRO_DEALER_ID)`) or put verbatim copies in
   `data/reviews.json` with the reviewer's name and the text exactly as posted.
   Never write a review nobody wrote — DMCC 2024. `check-setup.sh` refuses to
   pass if `reviews.json` carries text with no name.
3. **Redirect map.** `.htaccess` carries rules for the outgoing site's URLs.
   Get the old sitemap first; a dealer's indexed vehicle pages 404 otherwise.
4. **Photographs.** `assets/hero0.jpg`, `assets/logo.png`, the favicons and
   `assets/img/hero/webp/*` are all placeholders. Use the dealer's own stock —
   a hero showing a car they do not sell is a complaint waiting to happen.
5. **Hours come from the Google profile**, never from the old site. They live in
   `DEALER_HOURS` in `config.php`; the footer, the contact aside, the open/closed
   badge and the schema all read from it.

## 4. Before go-live

- `IS_STAGING` true while testing — every page carries `noindex, nofollow`
- Flip to false only when the dealer has signed off
- One real form submission, checked at the inbox
- One vehicle page: does the finance calculator render and quote?
- `robots.txt`, `sitemap.xml`, `llms.txt` all 200
- Any rate quoted in copy has the representative APR beside it (FCA)
