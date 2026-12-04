<?php
/**
 * {{DEALER_NAME}} - Vehicle Detail Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'vehicle';
$use_swiper = true;

$vehicle = null;

// Legacy vehicle.php?id=... links keep working, permanently redirected to the
// canonical /vehicle/<slug> form so only one URL is ever indexed.
if (isset($_GET['id']) && trim((string)$_GET['id']) !== '') {
    $legacy = get_vehicle(trim((string)$_GET['id']));
    if ($legacy) {
        header('Location: ' . canonical_vehicle_url($legacy), true, 301);
        exit;
    }
} elseif (isset($_GET['vehicle_path'])) {
    $vehicle = vehicle_from_path($_GET['vehicle_path']);
} elseif (isset($_GET['slug'])) {
    $vehicle = vehicle_from_path($_GET['slug']);
}

if (!$vehicle) {
    http_response_code(404);
    $page_title = 'Vehicle Not Found';
    $meta_description = 'Sorry, that vehicle is no longer available. Browse our current used car stock at {{DEALER_NAME}} in {{TOWN}}.';
    $notFound = true;
} else {
    $notFound = false;

    $make = $vehicle['make'] ?? '';
    $model = display_model($vehicle['model'] ?? '');
    $spec = $vehicle['spec'] ?? '';
    // Short enough to survive a SERP cut: the derivative lives in the H1 and the
    // description, not the title tag.
    $page_title = 'Used ' . $make . ' ' . $model . ' for Sale in {{TOWN}}';
    $meta_description = 'Used ' . $make . ' ' . $model . ' in {{TOWN}} from {{DEALER_NAME}} — £' . number_format(floatval($vehicle['price'] ?? 0)) . ', finance available and part exchange welcome.';

    $year = $vehicle['year'] ?? $vehicle['modelyear'] ?? '';
    $mileage = format_mileage($vehicle['mileage'] ?? 0);
    $price = format_price($vehicle['price'] ?? 0);
    $fuel = get_fuel_type($vehicle);
    $transmission = $vehicle['transmission'] ?? '';
    $colour = $vehicle['colour'] ?? '';
    $regno = $vehicle['regno'] ?? '';
    $images = get_vehicle_images($vehicle);
    $thumbnails = get_vehicle_thumbnails($vehicle);
    $imageCount = get_vehicle_image_count($vehicle);
    $features = get_vehicle_features($vehicle);
    $monthly = get_monthly_payment($vehicle);
    $description = normalize_description($vehicle['description'] ?? $vehicle['fulldescription'] ?? '');
    $fulldescription = normalize_description($vehicle['fulldescription'] ?? '');
    $enginesize = $vehicle['enginesize'] ?? '';
    $bodytype = $vehicle['bodytype'] ?? '';
    $doors = $vehicle['doors'] ?? '';
    $servicehistory = $vehicle['servicehistory'] ?? '';
    $keyFeatures = get_vehicle_key_features($vehicle, 3);
    $ulez = is_ulez($vehicle);
    $vehicleUrl = get_vehicle_url($vehicle);
    $absUrl = current_url();

    // Similar vehicles for internal linking: prefer same make, fall back to same body type
    $all_vehicles = fetch_stock();
    $similar = array_values(array_filter($all_vehicles, function ($v) use ($vehicle, $make, $bodytype) {
        $vid = vehicle_identifier($v);
        $cur = vehicle_identifier($vehicle);
        if ($vid !== '' && $vid === $cur) return false;
        $vm = $v['make'] ?? '';
        return $vm === $make;
    }));
    if (count($similar) < 4) {
        $similar = array_values(array_filter($all_vehicles, function ($v) use ($vehicle, $make, $bodytype) {
            $vid = $v['vehicleid'] ?? '';
            $cur = $vehicle['vehicleid'] ?? '';
            if ($vid !== '' && $vid === $cur) return false;
            if (($v['make'] ?? '') === $make) return false; // already in the set
            return ($v['bodytype'] ?? '') === $bodytype && $bodytype !== '';
        }));
    }
    $similar = array_slice($similar, 0, 4);

    $og_type = 'product';
    $og_image = $images[0] ?? 'assets/logo.png';
    $makeCrumb = $make;
    $mileageValue = (int) preg_replace('/\D/', '', (string) ($vehicle['mileage'] ?? 0));
    $engineLitres = (float) preg_replace('/[^0-9.]/', '', (string) $enginesize);
    if ($engineLitres > 20) {
        // Carro sends cubic centimetres; LTR is litres. 2480 in an LTR
        // QuantitativeValue claims a 2,480-litre engine.
        $engineLitres = round($engineLitres / 1000, 1);
    }
    $vehicleDescription = trim((string) $description) !== ''
        ? trim((string) $description)
        : trim('Used ' . $year . ' ' . $make . ' ' . $model . ' ' . $spec . ' for sale at ' . DEALER_NAME . ' in ' . DEALER_TOWN . '.');
    $sellerName = defined('DEALER_NAME') && DEALER_NAME !== '' ? DEALER_NAME : '{{DEALER_NAME}}';

    // 'Vehicle' is not a schema.org type: the parser had nothing to attach the
    // offer to, which is why Search Console reported the Product snippet fields
    // as missing on every vehicle page. Car is a subtype of Product, so one node
    // serves both. Date fields are dates, numbers are numbers, and a null field
    // is dropped rather than emitted as an empty claim.
    $page_jsonld = '<script type="application/ld+json">' . json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => ['Product', 'Car'],
        'name' => trim($year . ' ' . $make . ' ' . $model . ' ' . $spec),
        'description' => $vehicleDescription,
        'url' => $absUrl,
        'image' => array_values(array_filter(array_map(function ($u) {
            // Absolute URLs only, and a "no photo" placeholder is not a photo of
            // this car - both were being emitted as-is.
            $u = trim((string) $u);
            if ($u === '' || preg_match('#(no-pic|comingsoon|placeholder|noimage)#i', $u)) {
                return null;
            }
            if (preg_match('#^https?://#i', $u)) {
                return $u;
            }
            return rtrim(site_base_url(), '/') . '/' . ltrim($u, '/');
        }, array_slice($images, 0, 10)))),
        'brand' => ['@type' => 'Brand', 'name' => $make],
        'model' => $model,
        'vehicleModelDate' => $year !== '' ? (string) $year : null,
        'mileageFromOdometer' => $mileageValue > 0
            ? ['@type' => 'QuantitativeValue', 'value' => $mileageValue, 'unitCode' => 'SMI']
            : null,
        'vehicleTransmission' => trim((string) $transmission) !== '' ? $transmission : null,
        'fuelType' => trim((string) $fuel) !== '' ? $fuel : null,
        'color' => trim((string) $colour) !== '' ? $colour : null,
        'bodyType' => trim((string) $bodytype) !== '' ? $bodytype : null,
        'vehicleEngine' => $engineLitres > 0
            ? ['@type' => 'EngineSpecification', 'engineDisplacement' => [
                '@type' => 'QuantitativeValue', 'value' => $engineLitres, 'unitCode' => 'LTR',
              ]]
            : null,
        'offers' => [
            '@type' => 'Offer',
            'price' => (float) preg_replace('/[^0-9.]/', '', (string) ($vehicle['price'] ?? 0)),
            'priceCurrency' => 'GBP',
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/UsedCondition',
            'url' => $absUrl,
            'seller' => ['@type' => 'AutoDealer', 'name' => $sellerName],
        ],
    ], function ($v) { return $v !== null && $v !== []; }), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
    $page_jsonld .= '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_base_url() . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Used Cars for Sale', 'item' => site_base_url() . '/stock.php'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Used ' . $makeCrumb, 'item' => site_base_url() . '/stock.php?make=' . urlencode($makeCrumb)],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $year . ' ' . $make . ' ' . $model . ' ' . $spec],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<?php if (!$notFound): ?>
<main id="page-main">
<nav aria-label="Breadcrumb" class="py-2">
    <div class="container">
        <ol class="breadcrumb small text-secondary m-0">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/stock.php">Used Cars for Sale</a></li>
            <li class="breadcrumb-item"><a href="/stock.php?make=<?php echo e(urlencode($make)); ?>"><?php echo e($make); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e(trim($year . ' ' . $make . ' ' . $model . ' ' . $spec)); ?></li>
        </ol>
    </div>
</nav>
<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <!-- Gallery -->
            <div class="col-lg-8 pe-lg-5 d-print-none">
                <div id="Images" class="mb-2 position-relative swiper">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="position-absolute bottom-0 end-0 m-2 px-2 py-1 rounded bg-dark bg-opacity-75 text-white small" id="galleryBadge" aria-hidden="true">1 / <?php echo count($images); ?></div>
                    <div id="vehicleImages" class="swiper-wrapper">
                        <?php foreach ($images as $img_i => $img): ?>
                        <div class="swiper-slide">
                            <div class="img rounded overflow-hidden">
                                <img class="img-fluid" <?php echo $img_i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="1024" height="683" src="<?php echo e($img); ?>" alt="<?php echo $img_i === 0 ? 'Used ' . e($make . ' ' . $model . ' ' . $spec) . ' for sale in {{TOWN}}' : 'Used ' . e($make . ' ' . $model); ?>" title="<?php echo e($make . ' ' . $model); ?>">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (count($images) > 1): ?>
                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                    <h2 class="fs-6 mb-0 text-truncate">All <?php echo count($images); ?> photos</h2>
                    <span class="small opacity-75 text-nowrap" id="galleryCounter" aria-live="polite">1 / <?php echo count($images); ?></span>
                </div>
                <div class="vdp-thumbs-wrap">
                    <button type="button" class="vdp-thumbs-nav" id="thumbsPrev" aria-label="Scroll thumbnails left" aria-controls="Thumbs"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <div id="Thumbs" class="vdp-thumbs" role="group" aria-label="Vehicle image thumbnails">
                        <?php foreach ($images as $img_i => $img): ?>
                        <?php $thumb = $thumbnails[$img_i] ?? $img; ?>
                        <button type="button" class="vdp-thumb<?php echo $img_i === 0 ? ' is-active' : ''; ?>" data-index="<?php echo $img_i; ?>" aria-label="View image <?php echo $img_i + 1; ?> of <?php echo count($images); ?>" aria-current="<?php echo $img_i === 0 ? 'true' : 'false'; ?>">
                            <img<?php echo $img_i < 8 ? '' : ' loading="lazy"'; ?> width="160" height="120" src="<?php echo e($thumb); ?>" alt="">
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="vdp-thumbs-nav" id="thumbsNext" aria-label="Scroll thumbnails right" aria-controls="Thumbs"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                </div>
                <?php endif; ?>

                <!-- How to Buy -->
                <section id="how-to-buy" class="border-top mt-4 pt-4 d-print-none">
                    <div class="text-center mb-3">
                        <h2 class="fs-5 mb-1">How to Buy</h2>
                        <p class="opacity-75 small mb-0">Two simple ways to get your next car from {{DEALER_NAME}}.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card text-bg-background h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="btn btn-icon btn-sm rounded-circle btn-secondary-d flex-shrink-0"><i class="fa-solid fa-store fa-lg"></i></span>
                                        <h3 class="h5 mb-0">Click &amp; Collect</h3>
                                    </div>
                                    <p class="opacity-75 flex-grow-1 mb-3">All our vehicles are available for Click and Collect, click the reserve button below to start your journey.</p>
                                    <div>
                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#vehicleEnquiryModal">Enquire Today</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card text-bg-background h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="btn btn-icon btn-sm rounded-circle btn-primary flex-shrink-0"><i class="fa-solid fa-truck-fast fa-lg"></i></span>
                                        <h3 class="h5 mb-0">Ask About Delivery</h3>
                                    </div>
                                    <p class="opacity-75 flex-grow-1 mb-3">Delivery can be arranged by prior agreement. Contact us to discuss your requirements.</p>
                                    <div>
                                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#vehicleEnquiryModal">Enquire Today</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Aside -->
            <div class="col-lg-4">
                <div id="aside" class="aside-alt sticky-lg-top vstack gap-3">
                    <div class="col-12 vehicle-price lh-1 mt-0">
                        <div class="finance-flex h3 text-secondary d-inline-flex align-items-center justify-content-center mb-0">
                            <div class="price"><span class="d-inline-flex lh-1 align-items-center"><a href="<?php echo FINANCE_ENABLED ? '#financecalccw' : '#enquiry'; ?>"><?php echo str_replace('£', '<text>&pound;</text>', $price); ?></a></span></div>
                            <?php if (FINANCE_ENABLED && $monthly): ?>
                            <div class="monthly"><span class="d-inline-flex lh-1 align-items-center"><a href="#financecalccw"><?php echo e($monthly); ?></a></span></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (count($keyFeatures) > 0): ?>
                    <div class="border-bottom"><div class="h5 opacity-75 mb-2"><?php echo e(implode(' + ', $keyFeatures)); ?></div></div>
                    <?php endif; ?>
                    <div id="makemodel">
                        <h1 class="mb-0"><?php echo e($make . ' ' . $model); ?> for Sale in {{TOWN}}</h1>
                        <h2 class="fs-5 opacity-75 text-wrap mb-0"><?php echo e($spec); ?></h2>
                    </div>

                    <?php echo get_vehicle_spec_boxes(
                        $vehicle,
                        'list-unstyled row g-2 flex-wrap mb-0 w-100 vdp-specs',
                        ($colour !== '' ? [$colour] : [])
                    ); ?>

                    <div class="vstack gap-2">
                        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#vehicleEnquiryModal">Enquire now</button>
                        <a class="btn btn-primary-l" href="/sell-your-car.php?id=<?php echo urlencode(vehicle_identifier($vehicle)); ?>">Part Exchange</a>
                        <?php if (defined('DEALER_WHATSAPP') && trim((string)DEALER_WHATSAPP) !== ''): ?>
                        <a class="btn btn-whatsapp text-white" target="_blank" rel="noopener" href="https://wa.me/<?php echo e(DEALER_WHATSAPP); ?>?text=I%20am%20interested%20in%20this%20<?php echo urlencode($year . ' ' . $make . ' ' . $model); ?>:%20<?php echo urlencode($absUrl); ?>"><i class="fa-brands fa-whatsapp me-2"></i>Chat</a>
                        <?php endif; ?>
                        <a class="btn btn-outline-secondary d-print-none" onclick="window.print()"><i class="fa-solid fa-print me-2"></i>Print / Save</a>
                        <a class="btn btn-outline-primary d-print-none" href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><i class="fa-solid fa-phone me-2"></i><?php echo e(DEALER_PHONE); ?></a>
                    </div>

                    <?php
                    $youtube_url = trim((string)($vehicle['youtubeurl1'] ?? ''));
                    $youtube_id = get_youtube_video_id($youtube_url);
                    if ($youtube_id !== ''):
                    ?>
                    <div class="ratio ratio-16x9 mt-1">
                        <iframe src="https://www.youtube-nocookie.com/embed/<?php echo e($youtube_id); ?>" title="Video of <?php echo e(trim($year . ' ' . $make . ' ' . $model)); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <?php $techspec_html = get_vehicle_techspec($regno); ?>
        <ul class="nav nav-tabs mt-4" id="navTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a id="vehicle-tab" class="nav-link show active" data-bs-target="#vehicle-tabs" data-bs-toggle="tab" role="tab" aria-selected="true">Vehicle Info</a>
            </li>
            <?php if ($techspec_html !== ''): ?>
            <li class="nav-item" role="presentation">
                <a id="spec-tab" class="nav-link" data-bs-target="#spec-tabs" data-bs-toggle="tab" role="tab" aria-selected="false">Specification</a>
            </li>
            <?php endif; ?>
        </ul>

        <div class="tab-content vdp-tab-content">
            <div class="tab-pane active" id="vehicle-tabs" role="tabpanel" aria-labelledby="vehicle-tab">
                <div class="row g-4 mt-1">
                    <div class="col-lg-8">
                        <?php $display_desc = get_vehicle_description($vehicle, [$year, $make, $model, $spec]); ?>
                        <h3 class="mb-3">More about this <?php echo e($make . ' ' . $model); ?></h3>
                        <div id="vehicleDesc">
                            <?php if ($display_desc !== ''): ?>
                            <?php echo description_to_html($display_desc); ?>
                            <?php else: ?>
                            <p>Full specification, service history and photos are available on request, or come and see this <?php echo e($model); ?> at our {{TOWN}} showroom.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <h3>Vehicle Features<?php if ($features): ?> <span class="opacity-75 fs-6">(<?php echo count($features); ?>)</span><?php endif; ?></h3>
                        <?php if ($features): ?>
                        <ul class="fa-ul">
                            <?php foreach (array_slice($features, 0, 12) as $f): ?>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span><?php echo e($f); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (count($features) > 12): ?>
                        <ul class="fa-ul collapse" id="vehicleFeaturesMore">
                            <?php foreach (array_slice($features, 12) as $f): ?>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span><?php echo e($f); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button class="btn btn-sm btn-outline-secondary mt-3" type="button" id="vehicleFeaturesToggle" data-bs-toggle="collapse" data-bs-target="#vehicleFeaturesMore" aria-expanded="false" aria-controls="vehicleFeaturesMore">Show all <?php echo count($features); ?> features</button>
                        <?php endif; ?>
                        <?php else: ?>
                        <p class="opacity-75">We have the full equipment list for this car — call us on <?php echo e(DEALER_PHONE); ?> and we'll talk you through the full specification.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ($techspec_html !== ''): ?>
            <div class="tab-pane" id="spec-tabs" role="tabpanel" aria-labelledby="spec-tab">
                <?php echo $techspec_html; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if (FINANCE_ENABLED): ?>
        <!-- Finance calculator -->
        <?php
        $cw_regdate_raw = trim((string)($vehicle['firstregdate'] ?? ''));
        $cw_regdate_ts = $cw_regdate_raw !== '' ? strtotime($cw_regdate_raw) : false;
        $codeweavers = [
            'regno' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($vehicle['regno'] ?? ''))),
            'price' => floatval($vehicle['price'] ?? 0),
            'mileage' => intval($vehicle['mileage'] ?? 0),
            'regdate' => $cw_regdate_ts ? date('Y-m-d', $cw_regdate_ts) : '',
        ];
        ?>
        <div class="mt-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="mb-3">Apply for Finance</h3>
                    <div id="financecalccw">
                    <?php if (defined('CODEWEAVERS_KEY') && trim((string)CODEWEAVERS_KEY) !== '' && $codeweavers['regno'] !== ''): ?>
                        <?php include __DIR__ . '/_codeweavers.php'; ?>
                    <?php else: ?>
                        <p class="mb-0">Start an application and we will come straight back with options for this vehicle. <a href="<?php echo e(get_finance_calc_url()); ?>">Apply for finance</a>, call <a href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><?php echo e(DEALER_PHONE); ?></a>, or <a href="/contact.php">send us an enquiry</a>.</p>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (count($similar) > 0): ?>
<section id="similar-vehicles" class="py-4 py-lg-5 text-bg-card">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h2 class="fs-3 mb-0">Similar Cars in Stock</h2>
            <a class="btn btn-sm btn-outline-secondary" href="/stock.php<?php echo $make ? '?make=' . e(urlencode($make)) : ''; ?>">View all <?php echo e($make); ?> cars</a>
        </div>
        <div class="row g-3">
            <?php foreach ($similar as $sv): ?>
                <?php echo generate_vehicle_card($sv, ['colClass' => 'col-6 col-md-6 col-lg-3']); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
</main>

<?php endif; ?>
        <!-- Enquiry Modal -->
<div class="modal fade" id="vehicleEnquiryModal" tabindex="-1" aria-labelledby="vehicleEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title fs-5" id="vehicleEnquiryModalLabel">Enquire: <?php echo e($make . ' ' . $model); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="/thank-you.php">
                    <input type="hidden" name="form" value="vehicle">
                    <input type="hidden" name="Subject" value="Vehicle Enquiry: <?php echo e($make . ' ' . $model . ' - ' . $regno); ?>">
                    <input type="hidden" name="stid" value="<?php echo e($vehicle['stid'] ?? ''); ?>">
                    <input type="hidden" name="vehicleid" value="<?php echo e(vehicle_identifier($vehicle)); ?>">
                    <input type="hidden" name="regno" value="<?php echo e($regno); ?>">
                    <input type="hidden" name="vehicle" value="<?php echo e(trim($year . ' ' . $make . ' ' . $model . ' ' . $spec)); ?>">
                    <input type="hidden" name="page_url" value="<?php echo e($vehicleUrl); ?>">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Full Name *</label><input type="text" name="Name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Email Address *</label><input type="email" name="Email" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Phone Number *</label><input type="text" name="Phone Number" class="form-control" required></div>
                        <div class="col-12"><label class="form-label">Message</label><textarea class="form-control" name="Message" rows="4" placeholder="I'd like more information about this vehicle..."></textarea></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mt-3">
                        <small class="text-danger ms-auto fw-bold"><i>* required fields</i></small>
                        <button type="submit" class="btn btn-secondary">Submit</button>
                    </div>
                    <?php render_consent_checkbox(); ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<main id="page-main">
    <section id="main" class="py-4 py-lg-5">
        <div class="container text-center py-5">
            <h1 class="h2">Vehicle Not Found</h1>
            <p class="lead mb-4">Sorry, we couldn't find that vehicle — it may have just been sold.</p>
            <a class="btn btn-secondary" href="/stock.php">Browse Current Stock</a>
            <a class="btn btn-primary" href="/contact.php">Contact Us</a>
        </div>
    </section>
</main>
<?php endif; ?>

<?php
$sent = handle_enquiry();
if ($sent === true) {
    echo '<div class="position-fixed top-0 start-50 translate-middle-x mt-3 z-3"><div class="alert alert-success">Thank you, your enquiry has been sent.</div></div>';
} elseif ($sent === false) {
    echo '<div class="position-fixed top-0 start-50 translate-middle-x mt-3 z-3"><div class="alert alert-danger">Sorry, something went wrong. Please call us on ' . e(DEALER_PHONE) . '.</div></div>';
}
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var galleryEl = document.querySelector('#Images');
    var thumbsEl = document.querySelector('#Thumbs');
    var counterEl = document.getElementById('galleryCounter');
    var badgeEl = document.getElementById('galleryBadge');

    if (galleryEl) {
        var total = galleryEl.querySelectorAll('.swiper-slide').length;
        var gallery = new Swiper('#Images', {
            loop: true,
            navigation: { nextEl: '#Images .swiper-button-next', prevEl: '#Images .swiper-button-prev' },
            on: {
                slideChange: function(swiper) {
                    var real = swiper.realIndex;
                    var label = (real + 1) + ' / ' + total;
                    if (counterEl) counterEl.textContent = label;
                    if (badgeEl) badgeEl.textContent = label;
                    if (thumbsEl) {
                        var active = thumbsEl.querySelector('.vdp-thumb.is-active');
                        if (active) { active.classList.remove('is-active'); active.setAttribute('aria-current', 'false'); }
                        var next = thumbsEl.querySelector('.vdp-thumb[data-index="' + real + '"]');
                        if (next) {
                            next.classList.add('is-active');
                            next.setAttribute('aria-current', 'true');
                            if (next.scrollIntoView) next.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                        }
                    }
                }
            }
        });

        if (thumbsEl) {
            thumbsEl.addEventListener('click', function(e) {
                var btn = e.target.closest('.vdp-thumb');
                if (!btn) return;
                var idx = parseInt(btn.getAttribute('data-index'), 10);
                if (!isNaN(idx)) gallery.slideTo(idx);
            });
        }
    }

    // Prev/next arrows scroll the thumbnail strip a page at a time.
    var strip = document.getElementById('Thumbs');
    var prevBtn = document.getElementById('thumbsPrev');
    var nextBtn = document.getElementById('thumbsNext');
    if (strip && prevBtn && nextBtn) {
        var pageStep = function () {
            var t = strip.querySelector('.vdp-thumb');
            if (!t) return 200;
            var w = t.getBoundingClientRect().width + 8; // thumb + gap
            return Math.round(w * 3);
        };
        var syncArrows = function () {
            var max = strip.scrollWidth - strip.clientWidth;
            var x = Math.round(strip.scrollLeft);
            var none = max <= 1;
            // scroll-snap rests the strip one padding-step in from each edge, so
            // compare against the padding rather than zero.
            var pad = parseFloat(getComputedStyle(strip).paddingLeft) || 0;
            prevBtn.disabled = none || x <= pad + 1;
            nextBtn.disabled = none || x >= max - 1 - pad;
        };
        prevBtn.addEventListener('click', function () {
            strip.scrollBy({ left: -pageStep(), behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', function () {
            strip.scrollBy({ left: pageStep(), behavior: 'smooth' });
        });
        strip.addEventListener('scroll', syncArrows, { passive: true });
        window.addEventListener('resize', syncArrows);
        if (window.ResizeObserver) new ResizeObserver(syncArrows).observe(strip);
        syncArrows();
    }
    if (new URLSearchParams(window.location.search).get('reserve') === '1') {
        var modal = document.getElementById('vehicleEnquiryModal');
        if (modal && window.bootstrap) new bootstrap.Modal(modal).show();
    }
    var featureToggle = document.getElementById('vehicleFeaturesToggle');
    if (featureToggle) {
        var featureMore = document.getElementById('vehicleFeaturesMore');
        var labelWhenClosed = featureToggle.textContent;
        featureMore.addEventListener('show.bs.collapse', function() { featureToggle.textContent = 'Show fewer features'; });
        featureMore.addEventListener('hide.bs.collapse', function() { featureToggle.textContent = labelWhenClosed; });
    }
});
</script>

<?php if (!$notFound):
$print_reg = get_vehicle_reg_identifier($vehicle);
$print_engine = intval($enginesize) > 0 ? (int)round(intval($enginesize) / 1000) . 'L' : '';
$print_specs = [];
if ($ulez) $print_specs[] = 'ULEZ Compliant';
if ($year) $print_specs[] = $year . ($print_reg !== '' ? ' (' . $print_reg . ' reg)' : '');
if ($mileage) $print_specs[] = $mileage . 'mi';
if ($transmission) $print_specs[] = $transmission;
if ($bodytype) $print_specs[] = $bodytype;
if ($print_engine !== '' || $fuel) $print_specs[] = trim($print_engine . ' ' . $fuel);
if ($doors !== '' && ctype_digit((string)$doors)) $print_specs[] = $doors . ' door';
if ($colour) $print_specs[] = $colour;
if ($servicehistory) $print_specs[] = $servicehistory;
?>
<div id="printSheet" class="d-none" aria-hidden="true">
    <div class="ps-head">
        <div>
            <div class="ps-dealer">{{DEALER_NAME}}</div>
            <div class="ps-contact"><?php echo e(DEALER_PHONE); ?> &middot; {{ADDRESS}}</div>
        </div>
        <div class="ps-ref">Stock ref: <?php echo e($vehicle['stid'] ?? $vehicle['stockno'] ?? 'n/a'); ?></div>
    </div>

    <div class="ps-title"><?php echo e(trim($year . ' ' . $make . ' ' . $model . ' ' . $spec)); ?></div>

    <div class="ps-price-row">
        <div class="ps-price"><?php echo e($price); ?></div>
        <?php if ($monthly): ?>
        <div class="ps-monthly"><?php echo e($monthly); ?><span>60 months, 10% deposit, <?php echo FINANCE_APR_REP; ?>% APR &mdash; subject to status</span></div>
        <?php endif; ?>
    </div>

    <?php if ($print_specs): ?>
    <ul class="ps-specs">
        <?php foreach ($print_specs as $ps): ?><li><?php echo e($ps); ?></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <?php $print_images = array_values(array_filter($images, function ($pi) { return stripos($pi, 'no-pic') === false; })); ?>
    <?php if (count($print_images) > 0): ?>
    <div class="ps-gallery">
        <?php foreach (array_slice($print_images, 0, 6) as $pi => $pimg): ?>
        <img src="<?php echo e($pimg); ?>" alt="<?php echo e($make . ' ' . $model . ' photo ' . ($pi + 1)); ?>" width="320" height="213">
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php $print_desc = get_vehicle_description($vehicle, [$year, $make, $model, $spec]); ?>
    <?php if ($print_desc !== ''): ?>
    <h2>Description</h2>
    <div class="ps-desc"><?php echo description_to_html($print_desc); ?></div>
    <?php endif; ?>

    <?php if ($features): ?>
    <h2>Equipment &amp; features (<?php echo count($features); ?>)</h2>
    <ul class="ps-features">
        <?php foreach (array_slice($features, 0, 30) as $pf): ?><li><?php echo e($pf); ?></li><?php endforeach; ?>
    </ul>
    <?php if (count($features) > 30): ?>
    <p class="ps-note"><?php echo count($features) - 30; ?> further features listed on our website.</p>
    <?php endif; ?>
    <?php endif; ?>

    <div class="ps-foot">
        <?php if (dsc_warranty_months() > 0): ?>Every car includes a minimum <?php echo dsc_warranty_months(); ?>-month warranty<?php echo dsc_warranty_options() !== '' ? ', with ' . e(dsc_warranty_options()) . ' available' : ''; ?>. <?php endif; ?>Part exchange and finance available.
        Images and details are for guidance; please contact us to confirm specification.
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
