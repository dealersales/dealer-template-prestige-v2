# New dealer: lead to live site

A plain-English run-through. Anything in a grey box is typed into **Terminal**
(Applications → Utilities → Terminal). Anything marked *panel* is a click path in
a web browser.

---

## Before you start — collect from the lead

You can start without these, but the build stops at each missing one.

| What | Where it comes from | Needed? |
|---|---|---|
| Domain name | the dealer | yes |
| Dealer name, town, street, postcode | the dealer | yes |
| Phone as displayed (e.g. `01482 123456`) | the dealer | yes |
| Email for enquiries | the dealer (defaults to `info@domain`) | yes |
| **Carro dealer ID** | Mike — he creates the dealer record | yes |
| Registered company name + Companies House number | Companies House search | yes |
| County / region | the dealer | yes |
| FCA firm reference number (FRN) | FCA register — **blank if not authorised** | yes |
| GA4 measurement ID (`G-XXXXXXXXXX`) | the dealer's Analytics, or create one | no |
| Facebook / Instagram / TikTok handles | the dealer — blank if none | no |
| **CodeWeavers key** | Mike / FMF — one key covers both the calculator and the application form | yes, before live |
| Logo + hero photo | the dealer | yes, before live |
| Old site's sitemap.xml | their existing site | only if they have one |

---

## Step 1 — Get the code onto your Mac

First time only:

```
cd ~/Documents && git clone https://github.com/onlinewebst-ship-it/dsc-websites.git
```

Every time after that:

```
cd ~/Documents/dsc-websites && git pull
```

---

## Step 2 — Run the builder

```
cd ~/Documents/dsc-websites/customer-websites/_template
./new-dealer.sh
```

It asks 22 questions in order. Press **Return** to accept a default shown in
square brackets. Blank is a valid answer for the optional ones — it removes the
thing rather than leaving a placeholder.

```
Domain (no https, no www): examplecars.co.uk
Dealer name as it appears on the site: Example Cars
Town: Leeds
Carro dealer ID: 1234
Phone as displayed (e.g. 01234 567890): 0113 123 4567
Registered company name [Example Cars Ltd]:
Second trading name (blank if none):
County / region: West Yorkshire
Street address: 1 Example Street
Postcode: LS1 1AA
Email [info@examplecars.co.uk]:
FCA firm reference number (blank if not authorised yet):
Companies House number (blank if not registered):
GA4 measurement ID (blank if none):
Facebook handle (blank if none):
Instagram handle (blank if none):
TikTok handle (blank if none):
YouTube handle (blank if none):
One line on how long they have traded (blank = neutral copy):
Headline offer, e.g. 3 Years Free Servicing (blank = none):
Offer detail and any conditions (who does the work):
CodeWeavers key (blank = leave for Mike):
```

It then creates `customer-websites/examplecars.co.uk/`, fills all 19 placeholders
across the whole build, writes `config.php` with `IS_STAGING` on, and runs the check.

**A FAIL at the end is normal.** It means something real is still missing —
usually the CodeWeavers key. That is the check working.

---

## Step 3 — Fill the four things the script can't

1. **CodeWeavers key.** Go to
   *panel* → GitHub → `customer-websites/examplecars.co.uk/` → open
   `_codeweavers.php` → pencil icon → paste the key on the line indicated →
   scroll down → **Commit changes**. Do the same in
   `_codeweavers_finance.php`. **Both files. Every time.** One key covers both.

2. **Logo and hero photo.** Replace, keeping the filenames:
   - `assets/logo.png`
   - `assets/hero0.jpg` — a photograph of *this dealer's own stock*, not stock imagery
   - `assets/favicon.ico`, `favicon-32.png`, `apple-touch-icon.png`

3. **Reviews.** `data/reviews.json` ships as `[]`. Either leave it empty — the
   page then says so and links to the Google profile — or have Jon enter them in
   Carro's review manager and point the page at the feed.

4. **The dealer's own story.** The generic copy has placeholders filled, but
   "serving {{TOWN}}" is not copywriting. Homepage intro, areas served, warranty
   terms and the About page all need the dealer's own words.

   Two of these are answers, not writing: **how long they have traded** and **any
   headline offer**. Both are blank by default and both are dangerous to guess —
   an inherited "over 20 years" or a servicing promise naming another dealer's
   workshop is a misdescription, not a typo.

---

## Step 4 — Upload to the host

*panel* → the hosting account → File Manager → the domain's folder.

1. Upload the contents of `examplecars.co.uk/` — **not the folder itself** — into `public_html`
2. `config.php` uploads too (it is not in git on purpose, it holds the keys)
3. Leave `IS_STAGING` **true**. It puts `noindex` on every page so a half-built
   site can't be found in Google

Then check on the real domain: homepage loads, a car page loads, the finance
calculator renders, each form submits once and the email lands.

---

## Step 5 — Redirects (only if they had a site before)

Fetch their old `sitemap.xml`, list every URL, and check each one against the new
site. Anything that resolves to a 404 needs a redirect in `.htaccess`. The ones
that matter are vehicle URLs — they carry the search traffic.

---

## Step 6 — Go live

1. `sed -i "s/define('IS_STAGING', true);/define('IS_STAGING', false);/" public_html/config.php`
2. Confirm `noindex` is gone from the page source
3. Search Console → verify the domain → submit `/sitemap.xml`
4. Search Console → **Change of address** if the domain changed
5. GBP → update the website link

---

## The five things that bite

Each of these has shipped to a live client site at least once.

1. **Two CodeWeavers files.** Fixing only the calculator leaves the application
   form dead — it shows a raw `401 Failed to authenticate` to customers.
2. **Invented reviews.** Never seed a review. If there are none, say so. Fake
   testimonials are a DMCC 2024 offence, not a placeholder.
3. **Stock photography.** A hero image of a car the dealer doesn't sell is an
   advert for someone else's stock.
4. **Old URLs 404ing.** A rebuild without a redirect map throws away the search
   traffic the old site earned.
5. **Hours copied from the old site.** Take them from the **Google Business
   Profile**, not the site being replaced — the profile is what customers see in
   Maps. Put a closed day in as `null`, never `['00:00','00:00']`.

6. **Social links that don't exist.** Leave a handle blank rather than guessing:
   the build drops the icon and the schema entry. A fabricated
   `facebook.com/` entry in `sameAs` is a dead link Google can see.
