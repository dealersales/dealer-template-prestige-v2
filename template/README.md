# TEMPLATE: Prestige — Version 2

**This is the Prestige template** — `ph-` prefixed markup, `css/theme-prestige.css`,
Playfair Display + Muli, brass accents, square corners. What Version 2 adds is listed in `VERSION`.

Do not confuse it with the other DSC build (`customer-websites/_template`: no `theme-*.css`, plain
Bootstrap `fs-1` headings). If a file has no `ph-` classes, you are in the wrong template.

---

# {{DEALER_NAME}} Website — Prestige skin

This is the **Prestige** build of the DSC dealer template: ink, warm paper and a brass accent,
Playfair Display for headings and prices over Mulish body text, square edges. It shares its PHP,
stock feed, config and page set with `customer-websites/_template` (the other DSC build) and
differs in `index.php`, `includes/header.php`, `includes/footer.php`, the hero imagery and
`css/theme-prestige.css`, which skins the compiled Bootstrap CSS rather than recompiling Sass.

Change a dealer's identity through `config.php` as normal; to re-skin, edit the `--ph-*` variables at
the top of `css/theme-prestige.css` and swap `assets/logo.png` / `assets/logo-light.png`.

Live demo: https://dealersales.github.io/prestige-demo/

A responsive PHP website for {{DEALER_NAME}}, a used car dealership based in {{TOWN}}, {{REGION}}.

## Overview

The site uses the Carro API to load vehicle inventory dynamically, with Bootstrap-based templates, SEO metadata, structured data and finance/part-exchange enquiry forms.

## Features

- **Dynamic vehicle inventory** - Fetches car data from the Carro API with server-side caching
- **Responsive design** - Works across desktop, tablet and mobile
- **Vehicle search & filtering** - Filter by make, model, price, year, fuel type and transmission
- **Vehicle detail pages** - Specifications, images, features and finance calculator
- **Finance calculator** - Monthly payment estimates and finance application
- **Part exchange** - Sell-your-car valuation and part-exchange enquiry form
- **Warranty information** - Standard and extended warranty options
- **Contact forms** - Vehicle and general enquiry forms with consent handling
- **Cookie consent** - Consent-gated analytics
- **SEO optimised** - Meta tags, structured data, dynamic sitemap, robots.txt and llms.txt

## Project Structure

```
{{DOMAIN}}/
├── index.php               # Homepage
├── stock.php               # Vehicle listings with filters
├── vehicle.php             # Individual vehicle detail page
├── contact.php             # Contact page
├── finance.php             # Finance information and calculator
├── sell-your-car.php       # Sell or part-exchange your car
├── warranty.php            # Warranty information
├── reviews.php             # Customer reviews
├── faq.php                 # Frequently asked questions
├── buyers-guide.php        # Used car buying guide
├── privacy.php             # Privacy and cookie policy
├── complaints-policy.php   # Complaints procedure
├── about-us.php            # About {{DEALER_NAME}}
├── 404.php                 # Custom 404 page
├── thank-you.php           # Enquiry confirmation page
├── stock-feed.php          # Stock JSON endpoint
├── sitemap.php             # Dynamic XML sitemap
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── critical.css
├── js/
│   └── site.js
└── assets/                 # Images, fonts and logos
```

## Configuration

Copy `config.example.php` to `config.php` on the server and set the deployment values, including the Carro API key, Codeweavers finance URL and reCAPTCHA keys. Do not commit `config.php`.

Vehicle data comes from the Carro Stock Export API. The API URL and dealer ID are defined in `config.php`; `functions.php` handles fetching and caching.

## External Dependencies

- **Bootstrap 5.3** - CSS framework
- **Font Awesome 6.4** - Icons
- **Swiper 11** - Image carousels
- **AOS (Animate On Scroll)** - Scroll animations
- **Vanilla LazyLoad** - Image lazy loading

## Running Locally

1. Copy `config.example.php` to `config.php` and set the local API credentials.
2. Serve the folder through PHP, for example:

```bash
php -S localhost:8080
```

3. Visit `http://localhost:8080`.

## Deployment

1. Upload the site files to the web server.
2. Create `config.php` from `config.example.php` and set production secrets.
3. Ensure the PHP server can write to the cache directory.
4. Confirm `https://www.{{DOMAIN}}/sitemap.xml` and `robots.txt` resolve correctly.
5. Update the Codeweavers finance key before enabling the finance application form.

## Colour Scheme

- **Primary**: #121212 (Dark charcoal)
- **Secondary**: #d21a1a (Red)
- **Tertiary**: #4b6e94 (Blue accent)
- **Card background**: #f0f3f5 (Light grey)

## Dealer Information

- **Name**: {{COMPANY_NAME}}
- **Address**: {{ADDRESS}}
- **Phone**: {{PHONE}}
- **Email**: {{EMAIL}}
- **Company No.**: {{COMPANY_NO}}
- **FCA No.**: {{FRN}}
- **Opening Hours**: Mon-Fri 08:00-18:00, Sat 09:00-17:00, Sun 10:00-16:00 (viewing by appointment)

## License

This website is for {{DEALER_NAME}} use only.
