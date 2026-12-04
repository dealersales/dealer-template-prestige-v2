<?php
/**
 * {{DEALER_NAME}} - Header Include
 * Shared header markup with navigation (mirrors live site structure)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

// make -> models map used to drive dependent model dropdowns (header / mobile filters)
$header_vehicles = fetch_stock();
$header_stock_count = count($header_vehicles);
$cp = $current_page ?? '';
$header_makes_models = [];
foreach ($header_vehicles as $hcv) {
    $hm = trim($hcv['make'] ?? '');
    $hmo = trim($hcv['model'] ?? '');
    if ($hm === '' || $hmo === '') continue;
    if (!isset($header_makes_models[$hm])) $header_makes_models[$hm] = [];
    if (!in_array($hmo, $header_makes_models[$hm], true)) $header_makes_models[$hm][] = $hmo;
}

function nav_active($cp, $keys) {
    return in_array($cp, (array)$keys, true) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="en-GB" data-template="prestige"<?php if (RECAPTCHA_SITE_KEY): ?> data-recaptcha-key="<?php echo e(RECAPTCHA_SITE_KEY); ?>"<?php endif; ?>>
<head>
    <meta charset="UTF-8">
    <?php if (!empty($use_base_href)): ?>
    <base href="/">
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo isset($meta_description) ? e($meta_description) : e('Quality used cars in {{TOWN}} from {{DEALER_NAME}}. Explore our latest stock, part exchange and friendly local service.'); ?>">
    <meta name="author" content="{{DEALER_NAME}}">
    <meta name="theme-color" content="black">
    <title><?php echo isset($page_title) && $page_title !== '' ? (stripos($page_title, '{{DEALER_NAME}}') !== false || $cp === 'home' ? e($page_title) : e($page_title) . ' | {{DEALER_NAME}}') : '{{DEALER_NAME}}'; ?></title>
    <script type="application/json" id="makes-models-json"><?php echo json_encode($header_makes_models, JSON_UNESCAPED_UNICODE); ?></script>

    <?php if (empty($noindex)): ?>
    <link rel="canonical" href="<?php echo e(current_url()); ?>">
    <?php endif; ?>
    <?php if (!empty($noindex)): ?>
    <meta name="robots" content="noindex, nofollow">
    <?php elseif (IS_STAGING): ?>
    <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <!-- Favicons -->
    <link rel="icon" href="/assets/img/favicon.ico" sizes="32x32">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/apple-touch-icon.png">
    <link rel="alternate" type="text/markdown" href="/llms.txt" title="LLM-friendly summary of {{DEALER_NAME}}">
    <!-- Preconnect to asset origins -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://stockimages.lon1.cdn.digitaloceanspaces.com">
    <!-- Self-hosted brand fonts -->
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/muli-latin.woff2" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/playfair-latin.woff2" crossorigin>
    <!-- Header logo: the first image painted once the splash has faded -->
    <link rel="preload" as="image" href="/assets/logo.png" fetchpriority="high">
    <?php if ($cp === 'home'): ?>
    <!-- LCP: preload the homepage hero frame -->
    <link rel="preload" as="image" href="/assets/img/hero/webp/hero-2-1920.webp" fetchpriority="high">
    <?php endif; ?>
    <!-- Bootstrap CSS -->
    <link href="/assets/vendor/bootstrap.min.css<?php echo asset_version('assets/vendor/bootstrap.min.css'); ?>" rel="stylesheet">
    <!-- Critical CSS -->
    <link href="/css/critical.css<?php echo asset_version('css/critical.css'); ?>" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="/css/style.css<?php echo asset_version('css/style.css'); ?>" rel="stylesheet">
    <!-- Prestige theme skin (loaded last so it wins) -->
    <link href="/css/theme-prestige.css<?php echo asset_version('css/theme-prestige.css'); ?>" rel="stylesheet">
    <!-- Font Awesome (core + solid + brands only) -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/fontawesome.min.css" onload="this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/solid.min.css" onload="this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/brands.min.css" onload="this.rel='stylesheet'">
    <?php if (!empty($use_swiper)): ?>
    <!-- Swiper -->
    <link rel="preload" as="style" onload="this.rel='stylesheet'" href="/assets/vendor/swiper-bundle.min.css<?php echo asset_version('assets/vendor/swiper-bundle.min.css'); ?>">
    <?php endif; ?>
    <?php if ($cp === 'vehicle'): ?>
    <link href="/css/print.css<?php echo asset_version('css/print.css'); ?>" rel="stylesheet" media="print">
    <?php endif; ?>
    <!-- Open Graph -->
    <meta property="og:type" content="<?php echo isset($og_type) ? e($og_type) : 'website'; ?>">
    <meta property="og:title" content="<?php echo e((isset($page_title) && $page_title !== '') ? $page_title . ($cp === 'home' ? '' : ' | {{DEALER_NAME}}') : '{{DEALER_NAME}}'); ?>">
    <meta property="og:description" content="<?php echo e($meta_description ?? ''); ?>">
    <meta property="og:url" content="<?php echo e(current_url()); ?>">
    <meta property="og:site_name" content="{{DEALER_NAME}}">
    <meta property="og:locale" content="en_GB">
    <meta property="og:image" content="<?php echo e(isset($og_image) ? site_base_url() . '/' . ltrim($og_image, '/') : site_base_url() . '/assets/logo.png'); ?>">
    <meta name="twitter:card" content="<?php echo isset($og_type) && $og_type === 'product' ? 'summary_large_image' : 'summary'; ?>">
    <meta name="twitter:title" content="<?php echo e((isset($page_title) && $page_title !== '') ? $page_title . ($cp === 'home' ? '' : ' | {{DEALER_NAME}}') : '{{DEALER_NAME}}'); ?>">
    <meta name="twitter:description" content="<?php echo e($meta_description ?? ''); ?>">
    <meta name="twitter:image" content="<?php echo e(isset($og_image) ? site_base_url() . '/' . ltrim($og_image, '/') : site_base_url() . '/assets/logo.png'); ?>">
    <!-- Organization + Website schema (AutoDealer is our LocalBusiness type) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "AutoDealer",
                "@id": "<?php echo site_base_url(); ?>/#organization",
                "name": "{{DEALER_NAME}}",
                "url": "<?php echo site_base_url(); ?>/",
                "image": "<?php echo site_base_url(); ?>/assets/logo.png",
                "logo": "<?php echo site_base_url(); ?>/assets/logo.png",
                "telephone": "<?php echo DEALER_MOBILE_TEL ?: DEALER_PHONE_TEL; ?>",
                "email": "<?php echo DEALER_EMAIL; ?>",
                <?php $dsc_range = get_stock_price_range(); ?>
                <?php if ($dsc_range[1] > 0): ?>"priceRange": "£<?php echo number_format($dsc_range[0]); ?>-£<?php echo number_format($dsc_range[1]); ?>",<?php endif; ?>
                "address": {"@type": "PostalAddress", "streetAddress": "{{STREET}}, {{AREA}}", "addressLocality": "{{TOWN}}", "addressRegion": "{{REGION}}", "postalCode": "{{POSTCODE}}", "addressCountry": "GB"},
                <?php if (DEALER_LAT !== null && DEALER_LAT !== '' && DEALER_LNG !== null && DEALER_LNG !== ''): ?>                "geo": {"@type": "GeoCoordinates", "latitude": <?php echo DEALER_LAT; ?>, "longitude": <?php echo DEALER_LNG; ?>},
                <?php endif; ?>
                "hasMap": "https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode('{{DEALER_NAME}} {{TOWN}} {{POSTCODE}}'); ?>",
                "openingHoursSpecification": <?php
                    // Generated from the same DEALER_HOURS the page renders, so the
                    // schema can never disagree with the visible hours block.
                    $dsc_days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday',
                                 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
                    $dsc_spec = [];
                    foreach ((defined('DEALER_HOURS') ? DEALER_HOURS : []) as $dsc_d => $dsc_span) {
                        // A closed day is null (or a blank pair) and is left out of the
                        // schema entirely - opens/closes with empty strings is invalid
                        // structured data and Google reports it as a syntax error.
                        if (!is_array($dsc_span) || count($dsc_span) < 2) continue;
                        [$dsc_o, $dsc_c] = array_values($dsc_span);
                        if ($dsc_o === '' || $dsc_c === '' || $dsc_o === null || $dsc_c === null) continue;
                        $dsc_spec[] = ['@type' => 'OpeningHoursSpecification',
                                       'dayOfWeek' => $dsc_days[(int)$dsc_d], 'opens' => $dsc_o, 'closes' => $dsc_c];
                    }
                    echo json_encode($dsc_spec, JSON_UNESCAPED_SLASHES);
                ?>,
                "sameAs": <?php
                    // Built at runtime so a dealer with no Facebook (or no YouTube)
                    // cannot publish "https://www.facebook.com/" as a sameAs URL -
                    // a dead profile link in structured data is a data-quality error.
                    $dsc_socials = [
                        "https://www.facebook.com/{{FACEBOOK_HANDLE}}",
                        "https://www.instagram.com/{{INSTAGRAM_HANDLE}}/",
                        "https://www.tiktok.com/@{{TIKTOK_HANDLE}}",
                        "https://www.youtube.com/@{{YOUTUBE_HANDLE}}",
                    ];
                    $dsc_same = [];
                    foreach ($dsc_socials as $dsc_u) {
                        $dsc_path = trim(preg_replace('#^https?://[^/]+#', '', $dsc_u), '/');
                        if ($dsc_path !== '' && $dsc_path !== '@') $dsc_same[] = $dsc_u;
                    }
                    echo json_encode($dsc_same, JSON_UNESCAPED_SLASHES);
                ?>
            },
            {
                "@type": "WebSite",
                "@id": "<?php echo site_base_url(); ?>/#website",
                "url": "<?php echo site_base_url(); ?>/",
                "name": "{{DEALER_NAME}}",
                "publisher": {"@id": "<?php echo site_base_url(); ?>/#organization"},
                "inLanguage": "en-GB",
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": {
                        "@type": "EntryPoint",
                        "urlTemplate": "<?php echo site_base_url(); ?>/stock.php?make={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                }
            }
        ]
    }
    </script>
    <?php if (isset($page_jsonld) && $page_jsonld): echo $page_jsonld; endif; ?>
</head>
<body itemscope itemtype='https://schema.org/WebPage' class='<?php echo ($cp === 'home') ? 'Home' : 'Page'; ?> '>
<a class="skip-link" href="#page-main">Skip to main content</a>
<div id="top"></div>



<script>
/* Consent-gated analytics (GA4 / GTM). Only loads after the visitor consents. */
(function () {
    var analytics = false;
    try {
        var c = JSON.parse(localStorage.getItem('consentMode') || 'null');
        analytics = !!(c && c.analytics);
    } catch (e) { analytics = false; }
    if (!analytics) return;
    <?php if (GTM_ID): ?>
    (function (w, d, s, l, i) {
        w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
        var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', '<?php echo GTM_ID; ?>');
    <?php endif; ?>
    <?php if (GA4_MEASUREMENT_ID && preg_match('/^G-[A-Z0-9]+$/', GA4_MEASUREMENT_ID)): ?>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', '<?php echo GA4_MEASUREMENT_ID; ?>', { send_page_view: true });
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=<?php echo GA4_MEASUREMENT_ID; ?>';
    document.head.appendChild(s);
    <?php endif; ?>
})();
</script>

<header id="header" class="ph-header">
    <?php
    // Today's opening state, straight from the same config the footer renders.
    $ph_hours = dealer_hours_minutes();
    $ph_now = new DateTime('now', new DateTimeZone('Europe/London'));
    $ph_dow = (int)$ph_now->format('N');
    $ph_today_min = (int)$ph_now->format('G') * 60 + (int)$ph_now->format('i');
    $ph_open = (defined('DEALER_FORCE_OPEN') && DEALER_FORCE_OPEN)
        ? true
        : (isset($ph_hours[$ph_dow]) && $ph_today_min >= $ph_hours[$ph_dow][0] && $ph_today_min < $ph_hours[$ph_dow][1]);
    $ph_today = 'Closed today';
    if (isset(DEALER_HOURS[$ph_dow]) && is_array(DEALER_HOURS[$ph_dow]) && count(DEALER_HOURS[$ph_dow]) >= 2) {
        [$ph_o, $ph_c] = array_values(DEALER_HOURS[$ph_dow]);
        if ($ph_o !== '' && $ph_c !== '' && $ph_o !== null && $ph_c !== null) {
            $ph_today = hours_label($ph_o) . ' - ' . hours_label($ph_c);
        }
    }
    ?>
    <div class="ph-topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <div class="d-flex align-items-center">
                <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener"><i class="fa-solid fa-fw fa-location-dot me-2"></i>{{TOWN}}, {{REGION}}</a>
                <span class="ph-sep"></span>
                <span><span class="ph-dot<?php echo $ph_open ? '' : ' is-closed'; ?>"></span><?php echo $ph_open ? 'Open now' : 'Closed now'; ?> &middot; <?php echo e($ph_today); ?></span>
            </div>
            <div class="d-flex align-items-center">
                <a href="/sell-your-car.php">Sell your car</a>
                <?php if (FINANCE_ENABLED): ?><span class="ph-sep"></span><a href="/finance.php">Finance available</a><?php endif; ?>
                <span class="ph-sep"></span>
                <a href="tel:{{PHONE_TEL}}"><i class="fa-solid fa-fw fa-phone me-2"></i>{{PHONE}}</a>
            </div>
        </div>
    </div>

    <div class="ph-bar">
        <div class="container d-flex align-items-center justify-content-between gap-2">
            <button class="ph-burger d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Open menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>

            <a class="logo py-2" rel="home" href="/" aria-label="{{DEALER_NAME}} home">
                <img src="/assets/logo.png" alt="{{DEALER_NAME}}" title="{{DEALER_NAME}}" width="1202" height="282">
            </a>

            <nav class="ph-nav d-none d-lg-flex align-items-center mx-auto" aria-label="Main navigation">
                <a class="<?php echo $cp === 'home' ? 'active' : ''; ?>" href="/">Home</a>
                <a class="<?php echo nav_active($cp, ['stock', 'vehicle']); ?>" href="/stock.php">Cars for Sale</a>
                <?php if (FINANCE_ENABLED): ?>
                <a class="<?php echo nav_active($cp, 'finance'); ?>" href="/finance.php">Finance</a>
                <?php endif; ?>
                <a class="<?php echo nav_active($cp, 'sell-your-car'); ?>" href="/sell-your-car.php">Sell Your Car</a>
                <a class="<?php echo nav_active($cp, 'warranty'); ?>" href="/warranty.php">Warranty</a>
                <a class="<?php echo nav_active($cp, 'about'); ?>" href="/about-us.php">About</a>
                <a class="<?php echo nav_active($cp, ['reviews', 'faq']); ?>" href="/reviews.php">Reviews</a>
                <a class="<?php echo nav_active($cp, 'contact'); ?>" href="/contact.php">Contact</a>
            </nav>

            <div class="d-none d-lg-flex align-items-center gap-3">
                <a class="ph-phone" href="tel:{{PHONE_TEL}}"><i class="fa-solid fa-fw fa-phone"></i>{{PHONE}}</a>
                <a class="btn btn-secondary btn-sm" href="/stock.php">View Stock</a>
            </div>

            <a class="ph-phone d-lg-none" href="tel:{{PHONE_TEL}}" aria-label="Call {{DEALER_NAME}}"><i class="fa-solid fa-fw fa-phone"></i></a>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h4" id="offcanvasNavbarLabel">Menu</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav mb-4">
                <li class="nav-item"><a href="/" class="nav-link<?php echo $cp === 'home' ? ' active' : ''; ?>">Home</a></li>
                <li class="nav-item"><a href="/stock.php" class="nav-link<?php echo nav_active($cp, ['stock', 'vehicle']); ?>">Cars for Sale</a></li>
                <?php if (FINANCE_ENABLED): ?>
                <li class="nav-item"><a href="/finance.php" class="nav-link<?php echo nav_active($cp, 'finance'); ?>">Finance</a></li>
                <?php endif; ?>
                <li class="nav-item"><a href="/sell-your-car.php" class="nav-link<?php echo nav_active($cp, 'sell-your-car'); ?>">Sell Your Car</a></li>
                <li class="nav-item"><a href="/warranty.php" class="nav-link<?php echo nav_active($cp, 'warranty'); ?>">Warranty</a></li>
                <li class="nav-item"><a href="/about-us.php" class="nav-link<?php echo nav_active($cp, 'about'); ?>">About Us</a></li>
                <li class="nav-item"><a href="/reviews.php" class="nav-link<?php echo nav_active($cp, 'reviews'); ?>">Reviews</a></li>
                <li class="nav-item"><a href="/faq.php" class="nav-link<?php echo nav_active($cp, 'faq'); ?>">FAQ</a></li>
                <li class="nav-item"><a href="/contact.php" class="nav-link<?php echo nav_active($cp, 'contact'); ?>">Contact Us</a></li>
            </ul>
            <a class="btn btn-secondary w-100 mb-2" href="/stock.php">View Stock</a>
            <a class="btn btn-outline-secondary w-100 mb-4" href="tel:{{PHONE_TEL}}"><i class="fa-solid fa-fw fa-phone me-2"></i>{{PHONE}}</a>
            <div class="small" style="color:var(--ph-muted)">{{ADDRESS}}</div>
            <div class="small" style="color:var(--ph-muted)"><?php echo e($ph_today); ?></div>
            <?php $ph_socials = dsc_social_links_html(); if ($ph_socials !== ''): ?>
            <div class="social mt-3"><?php echo $ph_socials; ?></div>
            <?php endif; ?>
        </div>
    </div>
</header>




<!-- Search Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSearch" aria-labelledby="offcanvasSearchLabel">
    <div class="offcanvas-header">
        <div class="offcanvas-title h5" id="offcanvasSearchLabel">Search our stock</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex gap-3 flex-column">
        <form class="search-form row g-3" method="get" action="/stock.php">
            <div class="d-flex justify-content-between gap-3 align-items-center">
                <div class="h4 mb-0">Let's get started...</div>
                <a href="/stock.php" class="lh-1 py-2 btn btn-sm rounded-pill btn-danger text-white reset-btn">Reset</a>
            </div>
            <div class="col-12">
                <label class="form-label lh-lg">Make</label>
                <select class="form-select option-dropdown" name="make">
                    <option value="">Select Make</option>
                    <?php foreach (get_unique_makes(fetch_stock()) as $m): ?>
                    <option value="<?php echo e($m); ?>"><?php echo e($m); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label lh-lg">Model</label>
                <select class="form-select option-dropdown" name="model"><option value="">Select Model</option></select>
            </div>
            <div class="col-6">
                <label class="form-label lh-lg">Min Price</label>
                <select class="form-select option-dropdown" name="min_price"><option value="">From £</option><?php foreach (get_price_steps() as $p): ?><option value="<?php echo $p; ?>">£<?php echo number_format($p); ?></option><?php endforeach; ?></select>
            </div>
            <div class="col-6">
                <label class="form-label lh-lg">Max Price</label>
                <select class="form-select option-dropdown" name="max_price"><option value="">Up to £</option><?php foreach (get_price_steps() as $p): ?><option value="<?php echo $p; ?>">£<?php echo number_format($p); ?></option><?php endforeach; ?></select>
            </div>
            <div class="col-12 sticky-bottom mt-3">
                <button type="submit" class="btn btn-secondary w-100">Search <span class="total-count d-inline-block"><?php echo $header_stock_count; ?></span></button>
            </div>
        </form>
    </div>
</div>
