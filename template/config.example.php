<?php
// TEMPLATE: prestige — see README.md before copying this file for a new dealer.
/**
 * {{DEALER_NAME}} - Configuration
 * Central configuration for the website
 */

// API Configuration
define('CARRO_API_URL', 'https://api.carro.systems/carro/CarroApp/API/StockExportWebsites.php');
// The stock-export key is issued by Carro per platform - ask Mike for it.
// Nothing loads without it, and check-setup.sh fails while it is a placeholder.
define('CARRO_API_KEY', '{{CARRO_API_KEY}}');
define('CARRO_DEALER_ID', 0); // TODO: the dealer's Carro ID - nothing loads without it

// Cache Configuration
define('CACHE_FILE', __DIR__ . '/cache/stock_cache.json');
define('CACHE_TTL', 60 * 60); // 1 hour in seconds
define('CACHE_DIR', __DIR__ . '/cache');

// Site Configuration
define('SITE_URL', 'https://www.{{DOMAIN}}');
define('SITE_NAME', '{{DEALER_NAME}}');
define('BASE_URL', '/');

// Launch / environment
// Set to true on the staging/preview host so search engines are blocked until go-live.
define('IS_STAGING', false);
// Canonical host used for self-referencing canonicals and share URLs. Empty = use the
// request host (https forced). Set for production, e.g. 'www.{{DOMAIN}}'.
define('LIVE_DOMAIN', 'www.{{DOMAIN}}');

// Analytics (consent-gated)
define('GA4_MEASUREMENT_ID', '');
define('GTM_ID', '');

// Google reCAPTCHA v3
define('RECAPTCHA_SITE_KEY', '');
// Server-side secret key. MUST be set in production to enable the score check.
define('RECAPTCHA_SECRET_KEY', '');

// Finance calculator (Codeweavers / Close Brothers).
define('CODEWEAVERS_URL', '');
// CodeWeavers calculator key, issued by Mike per dealer. Blank hides the on-site
// calculator and shows the "apply for finance" panel instead: a widget with an
// empty key in it is a JavaScript error on the page customers trust with money.
define('CODEWEAVERS_KEY', '');

// Company registration details
define('DEALER_COMPANY_NAME', '{{DEALER_NAME}}');
define('DEALER_COMPANY_NO', '');

// Dealer Information
define('DEALER_NAME', '{{DEALER_NAME}}');
define('DEALER_TOWN', '{{TOWN}}');
define('DEALER_REGION', '{{REGION}}');
define('DEALER_ADDRESS', '{{ADDRESS}}');
define('DEALER_PHONE', '{{PHONE}}');
define('DEALER_PHONE_TEL', '{{PHONE_TEL}}');
// A second number, if the dealer has one. Left blank the site shows the phone only.
define('DEALER_MOBILE', '');
define('DEALER_MOBILE_TEL', '');
define('DEALER_WHATSAPP', '{{WHATSAPP}}');
define('DEALER_EMAIL', '{{EMAIL}}');

// Footer credits. DSC_DIRECTORY_URL is this dealer's page on the Cars For Sale
// directory - and the directory is regional, so it is the one for the dealer's own
// county (Rochdale and Blackpool in Lancashire, Stockport in Manchester, Hull in
// East Yorkshire), not whichever host you had open. Blank it and the "Website by"
// link drops out along with the name - never ship an unattributed credit.
define('DSC_DIRECTORY_URL', '');
define('CREDITS_URL_CARRO', 'https://carro.systems');

// Travel times in the footer, measured from the dealership with a driving route
// (OSRM is fine) and rounded up for traffic. Blank hides the row: a wrong airport
// is worse than no airport, and every dealer in the estate used to inherit one.
define('TRAVEL_LANDMARKS', []);
define('DEALER_FCA', '{{FRN}}');

// Finance renders only where the dealership holds an FCA reference. A blank FRN
// switches off every finance surface in one move: the nav item, the hero and
// homepage CTAs, the monthly figures on cards and vehicle pages, the calculator,
// the footer compliance block, the llms.txt summary and the sitemap entry.
define('FINANCE_ENABLED', trim((string)DEALER_FCA) !== '');
// Data protection registration. Blank removes the ICO line from the footer and the
// sentence in privacy.php rather than publishing a number that is not the dealer's.
define('DEALER_ICO', '');
// Social profiles as full URLs. new-dealer.sh removes any line whose handle was left
// blank, and the contact panel drops the whole block when none are set.
define('DEALER_FACEBOOK', 'https://www.facebook.com/{{FACEBOOK_HANDLE}}');
// Forecourt coordinates, used for the schema geo block. Left null the geo block is
// omitted: the template used to ship the donor's Hull coordinates, so every build that
// did not set them published a location it had no reason to claim.
define('DEALER_LAT', null);
define('DEALER_LNG', null);

// Pagination
define('ITEMS_PER_PAGE', 12);

/**
 * Opening hours - the SINGLE source for the whole site.
 *
 * The Google Business Profile is the authoritative listing, so these must match
 * it. Everything reads from here: the footer block, the contact aside, the
 * "We are Open" badge, the OpeningHoursSpecification in the JSON-LD, and the
 * hours line in /llms.txt. Keys are ISO day numbers (1 = Monday .. 7 = Sunday).
 *
 * The values below are a template default, not any dealer's hours. Replace them
 * from the dealer's Google profile before the site is shown to anyone: wrong
 * opening hours on a site and on the profile is the finding customers act on.
 * check-setup.sh reports the block while it is still the default.
 *
 * A day the dealership is shut is null, which removes it from the schema entirely
 * and prints "Closed" in the visible table. Do not use ['00:00','00:00'].
 */
define('DEALER_HOURS', [ // TEMPLATE-DEFAULT-HOURS
    1 => ['08:00', '20:00'],
    2 => ['08:00', '20:00'],
    3 => ['08:00', '20:00'],
    4 => ['08:00', '20:00'],
    5 => ['08:00', '20:00'],
    6 => ['09:00', '17:00'],
    7 => ['09:00', '17:00'],
]);

// Reviews: only publish at or above this star rating, and always link to the
// full Google profile so the selection is visibly a selection.
define('REVIEW_MIN_RATING', 4);
define('DEALER_GOOGLE_REVIEWS_URL', 'https://www.google.com/search?q={{DEALER_NAME}}+Car+Sales+{{TOWN}}+reviews');

/**
 * Optional headline offer, e.g. "3 Years Free Servicing & MOT". Leave both blank
 * and the servicing band, the warranty section, the FAQ answer and the about-us
 * paragraph are simply not rendered.
 *
 * Never fill this in without the dealer confirming the terms in writing. A
 * servicing promise that names a workshop they do not control is a
 * misdescription under the Consumer Protection from Unfair Trading Regulations,
 * and it is the single most common thing carried over from another dealer's site.
 */
define('DEALER_OFFER_TITLE', '');
define('DEALER_OFFER_DETAIL', '');

/**
 * Optional: the dealer's own sentence about how long they have traded and how
 * they started. Leave blank for neutral copy that is true of any dealer - a
 * borrowed "over 20 years" is a claim nobody at this dealership can stand behind.
 */
define('DEALER_HISTORY', '');

// One line under the footer logo. Leave blank and the footer uses a neutral line.
define('DEALER_TAGLINE', '');

// Months of warranty included with every car, as the dealer publishes it. 0 removes
// the homepage badge and the "minimum N-month warranty" wording, because a warranty
// claim the dealer has not made is worse than no badge at all. Every page that used
// to hardcode "3 months" reads this now: index, about-us, buyers-guide, warranty,
// the stock FAQ, the vehicle print footer and /llms.txt.
define('DEALER_WARRANTY_MONTHS', 0);

// Extended cover in the dealer's own words, e.g. '6 or 12 months'. Blank removes the
// extended-cover card and bullet. Only read when DEALER_WARRANTY_MONTHS is above 0.
// When you set a warranty, confirm the warranty page's cover bullets (nationwide
// cover, claims line, component list) actually match what the dealer gives.
define('DEALER_WARRANTY_OPTIONS', '');

// The firm that provides the warranty and motoring products on warranty.php.
// Blank hides the partner band. The address, FCA reference and accreditations
// printed in that band belong to Spectrum Insurance Services Limited — edit
// warranty.php if the dealer's partner is somebody else.
define('DEALER_WARRANTY_PARTNER', '');

// Set to anything non-blank when the dealership runs its own MOT bay or service
// centre. Blank keeps the claim off the homepage.
define('DEALER_MOT_SERVICE', '');

// Finance figures. These appear in the copy, the finance cards and the representative
// example, so they live here rather than in three code paths.
//   Forward Motor Finance dealers: 10.4 from-rate, 19.9 representative.
//   Dealer broking on its own FCA permission: their own published rate, and their
//   own name and FRN in the disclosure - never another firm's.
define('FINANCE_RATE_FROM', '10.4');
define('FINANCE_APR_REP', '19.9');
define('FINANCE_EXAMPLE_CASH_PRICE', 12995.00);

// Optional: the lender's or broker's own published disclosure and representative
// example, verbatim. Rates and examples are theirs to state - a dealer site that
// recomputes them will eventually publish something they do not recognise, and it
// is the dealer's name on the page. Blank = built from the figures above.
define('FINANCE_BROKER_DISCLOSURE', '');
define('FINANCE_REP_EXAMPLE', '');
/**
 * Ensure the cache directory exists
 */
function ensureCacheDir() {
    if (!is_dir(CACHE_DIR)) {
        mkdir(CACHE_DIR, 0755, true);
    }
}

/**
 * Get the full API URL with parameters
 */
function getApiUrl() {
    return CARRO_API_URL . '?apikey=' . CARRO_API_KEY . '&did=' . CARRO_DEALER_ID . '&tracking=1';
}
?>
