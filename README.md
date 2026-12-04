# Dealer Template Prestige — Version 2

A dealer website template for UK used-car dealerships. PHP 8, Bootstrap 5.3, Carro stock feed.
Warm paper and ink with brass detail, Playfair Display over Mulish, editorial photography, square corners.

**Live preview:** https://dealersales.github.io/prestige-v2-demo/

This package is the **deployable template only**. It carries `{{PLACEHOLDER}}` tokens — no dealer's
name, phone, address or copy. Fill them in per dealer with `new-dealer.sh`.

## What's in here

```
Dealer-Template-Prestige-V2/
├── README.md          ← this file
├── VERSION            ← "Dealer Template Prestige Version 2"
└── template/          ← copy this into a new dealer's folder
    ├── new-dealer.sh  ← answers the placeholders, writes config.php, runs check-setup.sh
    ├── check-setup.sh ← tells you what's still missing before go-live
    ├── config.example.php
    └── …              25 pages, CSS, JS, fonts
```

## Making a new dealer

```bash
cd template
./new-dealer.sh --domain example.co.uk --name "Example Motors" --town "Sheffield"
```

Or run `./new-dealer.sh` with no flags and answer the prompts. Anything you leave blank stays a
`{{PLACEHOLDER}}` and `check-setup.sh` keeps failing until it's filled — nothing is invented.

Then:

0. `new-dealer.sh` asks for the **Carro stock-export API key** as well as the dealer ID — ask Mike
   for it. It is deliberately not stored in this repo: it is the shared platform credential. Any
   build that still carries the placeholder fails `check-setup.sh`.
1. Drop the dealer's `logo.png` into `assets/`, plus a knockout `logo-light.png` for the footer.
2. Set `DEALER_TAGLINE`.
3. Fill `DEALER_HISTORY` and `DEALER_WARRANTY_MONTHS` only if the dealer confirms them — the copy
   adapts when they're blank.
4. Set the opening hours from the dealer's Google profile. Wrong hours on the site and the profile
   is the finding customers act on.
5. First page load fills `cache/stock_cache.json`. Check the count against the feed.

## Reviews

`data/reviews.json` is the published review set — one object per review:

```json
{ "name": "", "rating": 5, "date": "", "source": "Google", "title": "", "vehicle": "", "text": "" }
```

It ships empty (`[]`). Both the homepage block and `/reviews` read it through `site_reviews()`, and
both filter to `REVIEW_MIN_RATING` (4) — 4 and 5 star reviews only. **Never publish a review the
Google profile doesn't carry**, and always leave `DEALER_GOOGLE_REVIEWS_URL` pointing at the full
profile so the selection is visibly a selection. An empty file renders an honest empty state; it
never falls back to invented testimonials.

## What Version 2 adds over Version 1

All dealer-neutral — no dealer copy was carried across.

- **Homepage reviews section**, driven by `data/reviews.json` via `site_reviews()`, showing 3 reviews.
- **`/reviews` reworked** — rating badge, honest count line, Google source badge, and a
  "leave a review" section with a Google CTA plus a fallback form.
- **`functions.php`** — feature list falls back to `$vehicle['features']`; colour added to the spec
  boxes; VDP heading reads "«Make» «Model» For Sale" and wraps instead of truncating.
- **Header** — `data-template` corrected to `prestige` (it carried a stale skin label);
  schema `telephone` uses `MOBILE_TEL` rather than prefixing `+` to the WhatsApp number; schema
  `streetAddress` includes `{{AREA}}`; `DEALER_FORCE_OPEN` freezes the open badge for static exports.
- **Footer** — same `DEALER_FORCE_OPEN` support; legal and copyright lines read `DEALER_NAME`.
- **`vehicle.php`** — better copy when a car has no features listed.
- **`theme-prestige.css`** — review star and Google badge styles, equal-height review cards, review
  text never clamped or scrolled, mobile gutter fixes, header logo scaling.

## What deliberately did NOT come across

The reference build this was lifted from carried a `services.php` page with that dealer's own
workshop claims and prices (bays, MOT at £50/£30, courtesy cars). That is dealer-specific copy and
publishing it for another dealer would be a misdescription under the Consumer Protection from Unfair
Trading Regulations. Write a services page per dealer, from what that dealer actually offers, and
confirm the prices with them in writing.

Its hero and editorial photographs were also that dealer's own — replace `assets/img/hero/webp/`
and `assets/img/editorial/` with the new dealer's photography before go-live, and check the licences
on anything you didn't shoot.

## Versioning

Version 1 is frozen. Anything a dealer would notice as a change becomes a new version in its own
folder. Fixes that keep the design exactly as shown (broken link, layout defect, factual error) are
patched in place.
