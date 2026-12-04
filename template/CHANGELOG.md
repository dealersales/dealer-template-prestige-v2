# Prestige — Version 2 changelog

Version 2 is the Brookroyd build's improvements folded back into the template, with the dealer
identity removed. `VERSION` carries the summary; this file records the build fixes made since.

## 4 December 2026 — build fixes

**Schema telephone kept a literal `{{MOBILE_TEL}}`.**
`includes/header.php` put a build-time placeholder in the AutoDealer JSON-LD. `new-dealer.sh` only
substitutes a value it was given, so any dealer without a second (mobile) number shipped
`"telephone": "{{MOBILE_TEL}}"` in their structured data, and any dealer who later changed number in
`config.php` kept the old one in schema. Now reads the constant at runtime:
`DEALER_MOBILE_TEL ?: DEALER_PHONE_TEL`.

**Contact page shipped a placeholder URL and a broken image.**
`contact.php` pointed the showroom map at `/assets/map-{{TOWN_SLUG}}.jpg`. `TOWN_SLUG` is not in
`new-dealer.sh`'s substitution list, so every build published the literal token, and no template
build has ever contained a map image. Now resolves `map-<town-slug>.jpg` at runtime and falls back to
a styled "Find us on Google Maps" panel when the dealer has no map image — no placeholder, no broken
image.

**README named the donor dealerships.** The "which template am I in" note referred to three donor
dealers by name, so `check-setup.sh` failed every build on another dealer's name.
Reworded to describe the difference without naming clients. The heading also said
"TEMPLATE: <old skin name>" — now "TEMPLATE: Prestige — Version 2".

## Verified

Built end to end with `new-dealer.sh` (Prestige Motors, Sheffield) and rendered:
`check-setup.sh` reports **no placeholders left**, **no other dealer names**, no bundled reviews.
Only remaining flag is `CARRO_DEALER_ID is 0`, which is correct for a template with no dealer yet.

Pages checked at 1280px: homepage, stock (20 vehicles, 6 spec boxes per card, "Make Model For Sale"
titles), vehicle detail (price, 6 spec boxes, Enquire / Part Exchange / Print / Call), reviews,
contact (map fallback), finance (410 when no CodeWeavers key — deliberate).
