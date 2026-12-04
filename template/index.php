<?php
/**
 * {{DEALER_NAME}} - Homepage (Prestige skin)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'home';
$page_title = 'Used Cars for Sale in {{TOWN}} | {{DEALER_NAME}}';
$meta_description = 'Hand-picked used cars for sale in {{TOWN}} from {{DEALER_NAME}}. Every car prepared and inspected, part exchange welcome and straightforward, no-pressure service.';

$vehicles = fetch_stock();
$total_stock = count($vehicles);

// Only cars with real photographs go in the featured grid - a card for a car
// with no photo must not borrow somebody else's picture.
$featured = array_values(array_filter($vehicles, function ($v) {
    return get_vehicle_image_count($v) > 0;
}));
$featured = array_slice($featured, 0, 8);

$makes = get_unique_makes($vehicles);
$price_steps = get_price_steps();
[$price_min, $price_max] = get_stock_price_range($vehicles);
$priceText = ($price_min > 0 && $price_max > 0) ? '£' . number_format($price_min) . ' – £' . number_format($price_max) : '';

// Body types present in stock, with counts, for the "shop by" band.
$body_counts = [];
foreach ($vehicles as $bv) {
    $bt = get_body_type($bv);
    // A feed that writes bodystyle "0" (or "Unlisted") is not a body type - a
    // tile reading "0 - 0 in stock" is worse than one tile fewer.
    if ($bt === '' || !preg_match('/[A-Za-z]/', $bt) || strcasecmp($bt, 'Unlisted') === 0) continue;
    $body_counts[$bt] = ($body_counts[$bt] ?? 0) + 1;
}
arsort($body_counts);
$body_counts = array_slice($body_counts, 0, 7, true);

// Three of the Google reviews, verbatim. The whole set lives on /reviews.php
// and comes from data/reviews.json - nothing here is written by us.
$home_reviews = array_values(array_filter(
    site_reviews(),
    static fn($r) => (int)($r['rating'] ?? 0) >= 4 && mb_strlen((string)($r['text'] ?? '')) < 400
));
$home_reviews = array_slice($home_reviews, 0, 3);

$faqs = get_stock_faqs('');
$page_jsonld = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($f['a']))]];
    }, $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">

<!-- Hero -->
<section class="ph-hero">
    <div id="hero" class="ph-hero-bg" style="background-image:url('/assets/img/hero/webp/hero-2-1920.webp')"></div>
    <div class="ph-hero-inner">
        <div class="container">
            <div class="ph-hero-copy">
                <div class="ph-eyebrow">Independent prestige &amp; performance specialists</div>
                <h1 class="ph-hero-title">Cars worth<br><em>travelling for.</em></h1>
                <p class="ph-hero-sub">Hand-picked stock, properly prepared and honestly described. <?php echo $total_stock > 0 ? $total_stock . ' cars in stock today, from ' . e($price_min > 0 ? '£' . number_format($price_min) : 'POA') . '.' : 'Our next consignment is being prepared now.' ?></p>
                <div class="ph-hero-actions">
                    <a class="btn btn-secondary" href="/stock.php">Browse the stock</a>
                    <a class="btn btn-outline-light" href="/sell-your-car.php">Sell your car</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Overlapping search card -->
<div class="ph-searchwrap">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-12 col-lg-9 col-xl-8">
                <div id="quickSearch" class="ph-searchcard">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                        <div>
                            <div class="ph-searchcard-title">Find your next car</div>
                            <div class="ph-searchcard-note">Search <?php echo $total_stock; ?> cars in stock<?php if ($priceText): ?> &middot; <?php echo $priceText; ?><?php endif; ?></div>
                        </div>
                        <a class="small" href="/stock.php" style="color:var(--ph-muted)">Advanced search</a>
                    </div>
                    <form class="search-form row g-3 mt-1" method="get" action="/stock.php">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="qs-make">Make</label>
                            <select id="qs-make" class="form-select" name="make">
                                <option value="">Any make</option>
                                <?php foreach ($makes as $m): ?>
                                <option value="<?php echo e($m); ?>"><?php echo e(display_make($m)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="qs-model">Model</label>
                            <select id="qs-model" class="form-select" name="model">
                                <option value="">Any model</option>
                                <?php foreach (get_unique_models($vehicles) as $mo): ?>
                                <option value="<?php echo e($mo); ?>"><?php echo e($mo); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label" for="qs-min">Min price</label>
                            <select id="qs-min" class="form-select" name="min_price">
                                <option value="">From</option>
                                <?php foreach ($price_steps as $p): ?>
                                <option value="<?php echo $p; ?>">£<?php echo number_format($p); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label" for="qs-max">Max price</label>
                            <select id="qs-max" class="form-select" name="max_price">
                                <option value="">Up to</option>
                                <?php foreach ($price_steps as $p): ?>
                                <option value="<?php echo $p; ?>">£<?php echo number_format($p); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trust strip: only claims the dealer has confirmed -->
<section class="ph-trust">
    <div class="container-fluid px-0">
        <div class="ph-trust-grid">
            <div class="ph-trust-item">
                <i class="fa-solid fa-magnifying-glass-chart"></i>
                <div>
                    <div class="t">HPI checked</div>
                    <div class="s">History and finance checked before every sale</div>
                </div>
            </div>
            <div class="ph-trust-item">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <div>
                    <div class="t">Prepared &amp; inspected</div>
                    <div class="s">Workshop checked, valeted and photographed</div>
                </div>
            </div>
            <div class="ph-trust-item">
                <i class="fa-solid fa-right-left"></i>
                <div>
                    <div class="t">Part exchange</div>
                    <div class="s">A firm figure against your current car</div>
                </div>
            </div>
            <?php if (FINANCE_ENABLED): ?>
            <div class="ph-trust-item">
                <i class="fa-solid fa-percent"></i>
                <div>
                    <div class="t">Finance from <?php echo FINANCE_RATE_FROM; ?>% APR</div>
                    <div class="s">Subject to status, terms and conditions apply</div>
                </div>
            </div>
            <?php elseif (dsc_warranty_months() > 0): ?>
            <div class="ph-trust-item">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <div class="t"><?php echo dsc_warranty_months(); ?>-month warranty</div>
                    <div class="s">Included with every car we sell</div>
                </div>
            </div>
            <?php else: ?>
            <div class="ph-trust-item">
                <i class="fa-solid fa-store"></i>
                <div>
                    <div class="t">Independent &amp; local</div>
                    <div class="s">You deal directly with the people who own it</div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Welcome -->
<section id="main" class="ph-sec ph-sec--paper">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="ph-welcome-media">
                    <img src="/assets/img/editorial/coupe.webp" width="1200" height="900" alt="A sports car prepared and ready for collection at {{DEALER_NAME}}" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6 ph-welcome-copy">
                <div class="ph-eyebrow">Welcome to {{DEALER_NAME}}</div>
                <h2 class="mb-3"><?php if (defined('DEALER_HISTORY') && trim((string)DEALER_HISTORY) !== ''): ?>A family business, <?php echo e(DEALER_HISTORY); ?> in <?php echo e(DEALER_TOWN); ?><?php else: ?>Buying a car should feel like a good day out<?php endif; ?></h2>
                <p><?php if (defined('DEALER_HISTORY') && trim((string)DEALER_HISTORY) !== ''): ?><?php echo e(DEALER_HISTORY); ?> of doing things properly, <?php endif; ?>we are an independent used car dealer in {{TOWN}}, and we only retail cars we would be happy to put our own family in.</p>
                <p>Every car is hand-picked, HPI checked, inspected and prepared before it reaches the forecourt. We describe stock honestly, photograph it properly and tell you what we know about it — including the bits other dealers leave out.</p>
                <p class="mb-0">No pressure, no gimmicks and no disappearing after the sale. Come and see the car, take it for a drive, ask the awkward questions.</p>
                <div class="ph-stats">
                    <div class="ph-stat">
                        <div class="n"><?php echo $total_stock; ?></div>
                        <div class="l">Cars in stock</div>
                    </div>
                    <div class="ph-stat">
                        <div class="n"><?php echo $price_min > 0 ? '£' . number_format($price_min / 1000, ($price_min % 1000 === 0 ? 0 : 1)) . 'k' : 'POA'; ?></div>
                        <div class="l">Starting from</div>
                    </div>
                    <div class="ph-stat">
                        <div class="n"><?php echo $price_max > 0 ? '£' . number_format($price_max / 1000, ($price_max % 1000 === 0 ? 0 : 1)) . 'k' : 'POA'; ?></div>
                        <div class="l">Up to</div>
                    </div>
                </div>
                <div class="ph-signature">&mdash; the team at {{DEALER_NAME}}</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured stock -->
<section id="stock" class="ph-sec ph-sec--white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div class="ph-sec-head mb-0">
                <div class="ph-eyebrow">Latest arrivals</div>
                <h2 class="mb-2">Recently added to the showroom</h2>
                <p>Fresh in and ready to view. Every car carries its full photo set, spec and history.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="/stock.php">View all <?php echo $total_stock; ?> cars</a>
        </div>
        <?php if ($featured): ?>
        <div class="row g-4">
            <?php foreach ($featured as $vehicle): ?>
                <?php echo generate_vehicle_card($vehicle, ['colClass' => 'col-12 col-sm-6 col-lg-3']); ?>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="mb-0" style="color:var(--ph-muted)">Our next cars are being photographed and added now. Call us for what is landing this week.</p>
        <?php endif; ?>
    </div>
</section>

<?php if ($body_counts): ?>
<!-- Shop by body type -->
<section class="ph-sec ph-sec--ink">
    <div class="container">
        <div class="row g-4 align-items-end">
            <div class="col-lg-5">
                <div class="ph-eyebrow">Start with the shape you need</div>
                <h2 class="mb-3">Browse by body type</h2>
                <p class="mb-0">Coupes and convertibles for the weekend, estates for the dogs, SUVs for everything else. Our stock changes weekly.</p>
            </div>
            <div class="col-lg-7">
                <div class="ph-tiles" style="grid-template-columns:repeat(<?php echo min(4, count($body_counts) + 1); ?>,1fr)">
                    <?php foreach ($body_counts as $bt => $count): ?>
                    <a class="ph-tile" href="/stock.php?bodytype=<?php echo urlencode($bt); ?>">
                        <div class="n"><?php echo e($bt); ?></div>
                        <div class="c"><?php echo (int)$count; ?> in stock</div>
                    </a>
                    <?php endforeach; ?>
                    <a class="ph-tile" href="/stock.php">
                        <div class="n">Everything</div>
                        <div class="c"><?php echo $total_stock; ?> cars in stock</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- The standard -->
<section class="ph-sec ph-sec--paper2">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="ph-eyebrow">The {{DEALER_NAME}} standard</div>
                <h2 class="mb-3">What we do to every car before you see it</h2>
                <p class="mb-0" style="color:var(--ph-muted)">Not a checklist for the website — the actual process. Ask us about any car and we will talk you through what it has had done.</p>
                <?php if (dsc_warranty_months() > 0): ?>
                <p class="mt-3 mb-0" style="color:var(--ph-muted)">Every car also leaves with a <?php echo dsc_warranty_months(); ?>-month warranty<?php echo dsc_warranty_options() !== '' ? ', with ' . e(dsc_warranty_options()) . ' options available' : ''; ?>.</p>
                <?php endif; ?>
            </div>
            <div class="col-lg-8">
                <div class="ph-reasons">
                    <div class="ph-reason">
                        <div class="num">01</div>
                        <div>
                            <h3>Sourced, not auctions-by-the-lorry</h3>
                            <p>We buy cars we know the history of — main dealer part exchanges, private cars we have seen, stock we would retail ourselves.</p>
                        </div>
                    </div>
                    <div class="ph-reason">
                        <div class="num">02</div>
                        <div>
                            <h3>HPI checked, every time</h3>
                            <p>Outstanding finance, theft, write-off and mileage checks before we advertise the car — and we will show you the report.</p>
                        </div>
                    </div>
                    <div class="ph-reason">
                        <div class="num">03</div>
                        <div>
                            <h3>Workshop inspected and prepared</h3>
                            <p>Multi-point inspection, service where it is due, fresh MOT where needed, then a proper valet and a full photo set.</p>
                        </div>
                    </div>
                    <div class="ph-reason">
                        <div class="num">04</div>
                        <div>
                            <h3>Honest descriptions</h3>
                            <p>Age-related marks, kerbed alloys and gaps in service history are in the advert. You should not find anything on the day that we did not tell you about.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews -->
<?php if ($home_reviews): ?>
<section class="ph-sec ph-sec--paper">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div class="ph-sec-head mb-0">
                <div class="ph-eyebrow">What our customers say</div>
                <h2 class="mb-2">What our customers say</h2>
                <p class="mb-0">Reviews left by people who bought a car from us. Unedited, every one we have.</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="/reviews.php">Read all our reviews</a>
        </div>
        <div class="row g-4">
            <?php foreach ($home_reviews as $r): ?>
            <div class="col-12 <?php echo count($home_reviews) === 2 ? 'col-md-6' : 'col-md-4'; ?>">
                <div class="h-100 p-4" style="background:#fff;border:1px solid var(--ph-line)">
                    <div class="text-gold mb-3" aria-label="<?php echo (int)$r['rating']; ?> out of 5">
                        <?php for ($s = 1; $s <= (int)$r['rating']; $s++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                    </div>
                    <p class="mb-4" style="line-height:1.6">&ldquo;<?php echo e($r['text']); ?>&rdquo;</p>
                    <p class="mb-0 fw-bold"><?php echo e($r['name']); ?></p>
                    <p class="mb-0 small" style="color:var(--ph-muted)"><?php echo e(trim(($r['source'] ?: 'Google') . ' review')); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sell your car -->
<section class="ph-cta-band">
    <div class="bg" style="background-image:url('/assets/img/hero/webp/hero-3-1920.webp')"></div>
    <div class="inner">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="ph-eyebrow">We buy cars too</div>
                    <h2 class="mb-3">Selling up? We will make you an offer the same day.</h2>
                    <p class="mb-4">Send us the registration, mileage and a couple of photographs and we will come back with a firm figure — whether or not you buy from us. Part exchange figures are settled against the car you are buying.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-secondary" href="/sell-your-car.php">Value my car</a>
                        <a class="btn btn-outline-light" href="tel:{{PHONE_TEL}}">Call {{PHONE}}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (FINANCE_ENABLED): ?>
<!-- Finance -->
<section class="ph-sec ph-sec--white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="ph-eyebrow">Ways to pay</div>
                <h2 class="mb-3">Finance, explained in plain English</h2>
                <p>We work with a panel of lenders to find a sensible way to spread the cost, whether that is Hire Purchase or PCP. Rates start from <?php echo FINANCE_RATE_FROM; ?>% APR and the figures are worked out on the car you are actually interested in.</p>
                <ul class="fa-ul d-flex flex-column gap-2 mb-4">
                    <li><span class="fa-li"><i class="fa-solid fa-check" style="color:var(--ph-brass)"></i></span>HP and PCP options</li>
                    <li><span class="fa-li"><i class="fa-solid fa-check" style="color:var(--ph-brass)"></i></span>Part exchange put towards the deposit</li>
                    <li><span class="fa-li"><i class="fa-solid fa-check" style="color:var(--ph-brass)"></i></span>A written quotation before you commit to anything</li>
                </ul>
                <a class="btn btn-primary" href="/finance.php">See finance options</a>
            </div>
            <div class="col-lg-6">
                <div class="vehicle-price p-4 p-lg-5" style="background:var(--ph-paper);border:1px solid var(--ph-line)">
                    <div class="ph-eyebrow" style="margin-bottom:.6rem">Representative example</div>
                    <?php echo get_rep_example_html(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Visit -->
<section class="ph-sec ph-sec--paper">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="ph-eyebrow">Come and see us</div>
                <h2 class="mb-3">The showroom</h2>
                <p style="color:var(--ph-muted)">You are welcome to look around unaccompanied, but we would rather be here to answer questions — a quick call before you set off means the car is out front and ready.</p>
                <div class="ph-visit-card mt-4">
                    <div class="h5 mb-3" style="font-family:var(--ph-display)">Contact &amp; opening hours</div>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener" class="text-decoration-none" style="color:var(--ph-text)"><i class="fa-solid fa-fw fa-location-dot me-2" style="color:var(--ph-brass)"></i><?php echo DEALER_ADDRESS; ?></a>
                        <a href="tel:{{PHONE_TEL}}" class="text-decoration-none" style="color:var(--ph-text)"><i class="fa-solid fa-fw fa-phone me-2" style="color:var(--ph-brass)"></i>{{PHONE}}</a>
                        <a href="mailto:<?php echo DEALER_EMAIL; ?>" class="text-decoration-none" style="color:var(--ph-text)"><i class="fa-solid fa-fw fa-envelope me-2" style="color:var(--ph-brass)"></i><?php echo DEALER_EMAIL; ?></a>
                    </div>
                    <ul class="ph-hours">
                        <?php
                        $dsc_day_names = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
                        $dsc_today = (int)(new DateTime('now', new DateTimeZone('Europe/London')))->format('N');
                        foreach ($dsc_day_names as $dsc_d => $dsc_name):
                            $dsc_span = defined('DEALER_HOURS') ? (DEALER_HOURS[$dsc_d] ?? null) : null;
                            $dsc_closed = !is_array($dsc_span) || count($dsc_span) < 2 || $dsc_span[0] === '' || $dsc_span[1] === '' || $dsc_span[0] === null;
                            $dsc_text = $dsc_closed ? 'Closed' : hours_label($dsc_span[0]) . ' – ' . hours_label($dsc_span[1]);
                        ?>
                        <li<?php echo $dsc_d === $dsc_today ? ' class="is-today"' : ''; ?>>
                            <span><?php echo $dsc_name; ?></span>
                            <span><?php echo e($dsc_text); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn btn-outline-secondary btn-sm mt-4" href="/contact.php">Contact &amp; directions</a>
                </div>
            </div>
            <div class="col-lg-7">
                <a class="ph-visit-media" href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener">
                    <img src="/assets/img/editorial/showroom.webp" width="1200" height="800" alt="Inside the {{DEALER_NAME}} showroom in {{TOWN}}" loading="lazy">
                    <span class="ph-visit-media-tag"><i class="fa-solid fa-location-dot"></i> Open in Google Maps</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="home-faqs" class="ph-sec ph-sec--white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="ph-eyebrow">Before you ask</div>
                <h2 class="mb-3">Used car buying questions</h2>
                <p class="mb-0" style="color:var(--ph-muted)">If your question is not here, ring us or send a message — you will get a straight answer, not a sales pitch.</p>
                <a class="btn btn-outline-secondary btn-sm mt-4" href="/faq.php">All FAQs</a>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="faq-accordion">
                    <?php foreach ($faqs as $fi => $faq): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-head-<?php echo $fi; ?>">
                            <button class="accordion-button <?php echo $fi === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-body-<?php echo $fi; ?>" aria-expanded="<?php echo $fi === 0 ? 'true' : 'false'; ?>" aria-controls="faq-body-<?php echo $fi; ?>"><?php echo e($faq['q']); ?></button>
                        </h3>
                        <div id="faq-body-<?php echo $fi; ?>" class="accordion-collapse collapse <?php echo $fi === 0 ? 'show' : ''; ?>" aria-labelledby="faq-head-<?php echo $fi; ?>" data-bs-parent="#faq-accordion">
                            <div class="accordion-body"><?php echo $faq['a']; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
