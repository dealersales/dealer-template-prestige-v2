<?php
/**
 * {{DEALER_NAME}} - Stock Listing Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'stock';
$active_make = $_GET['make'] ?? '';
$base_meta_description = 'Browse our full range of quality used cars and vehicles for sale in {{TOWN}}, {{REGION}}. Filter by make, model, price and more.';

$vehicles = fetch_stock();
$total_stock = count($vehicles);

// Process filters from URL
$filters = [];
if (!empty($_GET['make'])) $filters['make'] = $_GET['make'];
if (!empty($_GET['model'])) $filters['model'] = $_GET['model'];
if (!empty($_GET['min_price']) && is_numeric($_GET['min_price'])) $filters['minPrice'] = (float)$_GET['min_price'];
if (!empty($_GET['max_price']) && is_numeric($_GET['max_price'])) $filters['maxPrice'] = (float)$_GET['max_price'];
if (!empty($_GET['min_year']) && is_numeric($_GET['min_year'])) $filters['minYear'] = (int)$_GET['min_year'];
if (!empty($_GET['max_year']) && is_numeric($_GET['max_year'])) $filters['maxYear'] = (int)$_GET['max_year'];
if (!empty($_GET['fuel'])) $filters['fuel'] = $_GET['fuel'];
if (!empty($_GET['transmission'])) $filters['transmission'] = $_GET['transmission'];
if (!empty($_GET['bodytype'])) $filters['bodytype'] = $_GET['bodytype'];
if (!empty($_GET['max_mileage']) && is_numeric($_GET['max_mileage'])) $filters['maxMileage'] = (float)$_GET['max_mileage'];
if (!empty($_GET['ulez'])) $filters['ulez'] = true;

$filtered_vehicles = filter_vehicles($vehicles, $filters);

// Sort
$sort = $_GET['sort'] ?? 'price-desc';
$filtered_vehicles = sort_vehicles($filtered_vehicles, $sort);

// Pagination
$current_page_num = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$total_pages = ceil(count($filtered_vehicles) / ITEMS_PER_PAGE);
if ($total_pages < 1) $total_pages = 1;
if ($current_page_num > $total_pages) $current_page_num = $total_pages;
$offset = ($current_page_num - 1) * ITEMS_PER_PAGE;
$page_vehicles = array_slice($filtered_vehicles, $offset, ITEMS_PER_PAGE);

$makes = get_unique_makes($vehicles);
$models = get_unique_models($vehicles, $filters['make'] ?? '');
$price_steps = get_price_steps();
$bodytypes = get_unique_bodytypes($vehicles);
$transmissions = get_unique_transmissions($vehicles);

$active_make = $filters['make'] ?? '';
$active_model = trim((string)($filters['model'] ?? ''));
if ($active_make !== '' && $active_model !== '') {
    // A model page should name the model. "Used BMWs for Sale in Leeds" is the
    // weaker of the two headings, and the model is what the page can rank for.
    $model_label = display_make($active_make) . ' ' . $active_model;
    $h1 = 'Used ' . $model_label . ' for Sale in {{TOWN}}';
    $page_title = 'Used ' . $model_label . ' for Sale in {{TOWN}}, {{REGION}}';
    $meta_description = 'Shop used ' . $model_label . ' cars for Sale in {{TOWN}}, {{REGION}} at {{DEALER_NAME}}. View photos, specs and prices, with finance and part exchange available.';
} elseif ($active_make !== '') {
    $h1 = 'Used ' . make_plural_label($active_make) . ' for Sale in {{TOWN}}';
    $page_title = 'Used ' . make_plural_label($active_make) . ' for Sale in {{TOWN}}, {{REGION}}';
    $meta_description = 'Shop used ' . make_plural_label($active_make) . ' for Sale in {{TOWN}}, {{REGION}} at {{DEALER_NAME}}. View photos, specs and prices, with finance and part exchange available.';
} else {
    $h1 = 'Used Cars and Vehicles for Sale in {{TOWN}}';
    $page_title = 'Used Vehicles for Sale in {{TOWN}}, {{REGION}}';
    $meta_description = $base_meta_description;
}

// Structured data: breadcrumbs + vehicle ItemList
$stock_item_list = [];
foreach ($page_vehicles as $pv) {
    $stock_item_list[] = [
        '@type' => 'ListItem',
        'position' => count($stock_item_list) + 1,
        'url' => site_base_url() . get_vehicle_url($pv),
        'name' => trim(($pv['year'] ?? '') . ' ' . ($pv['make'] ?? '') . ' ' . ($pv['model'] ?? '') . ($pv['variant'] ?? '' === '' ? '' : ' ' . ($pv['variant'] ?? ''))),
    ];
}
$breadcrumb_label = $active_make !== '' ? 'Used ' . make_plural_label($active_make) . ' for sale' : 'Used cars for sale';
$stock_jsonld = [
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_base_url() . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Used Cars for Sale', 'item' => site_base_url() . '/stock.php'],
        ],
    ],
];
if ($active_make !== '') {
    $stock_jsonld[0]['itemListElement'][] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Used ' . make_plural_label($active_make)];
}
if ($stock_item_list) {
    $stock_jsonld[] = ['@type' => 'ItemList', 'itemListElement' => $stock_item_list];
}
$stock_faqs = get_stock_faqs($active_make);
$stock_faq_schema = array_map(function ($f) {
    return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($f['a']))]];
}, $stock_faqs);
$stock_jsonld[] = ['@type' => 'FAQPage', 'mainEntity' => $stock_faq_schema];
$page_jsonld = '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@graph' => $stock_jsonld], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="py-2">
    <div class="container">
        <ol class="breadcrumb small text-secondary m-0">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item"><a href="/stock.php">Used Cars for Sale</a></li>
            <?php if ($active_make !== ''): ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e(make_plural_label($active_make)); ?></li>
            <?php endif; ?>
        </ol>
    </div>
</nav>

<!-- Search bar -->
<section id="search-wrap" class="py-4 text-bg-primary" data-bs-theme="dark">
    <div class="container">
        <form id="main-search-form" class="search-form row g-3 align-items-end" method="get" action="/stock.php">
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Make</label>
                <select name="make" class="form-select option-dropdown">
                    <option value="">Select Make</option>
                    <?php foreach ($makes as $m): ?>
                    <option value="<?php echo e($m); ?>" <?php echo (($filters['make'] ?? '') === $m) ? 'selected' : ''; ?>><?php echo e($m); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Model</label>
                <select name="model" class="form-select option-dropdown">
                    <option value="">Select Model</option>
                    <?php foreach ($models as $mo): ?>
                    <option value="<?php echo e($mo); ?>" <?php echo (($filters['model'] ?? '') === $mo) ? 'selected' : ''; ?>><?php echo e($mo); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Fuel Type</label>
                <select name="fuel" class="form-select option-dropdown">
                    <option value="">Any</option>
                    <?php foreach (get_unique_fuels($vehicles) as $f): ?>
                    <option value="<?php echo $f; ?>" <?php echo (($filters['fuel'] ?? '') === $f) ? 'selected' : ''; ?>><?php echo $f; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Transmission</label>
                <select name="transmission" class="form-select option-dropdown">
                    <option value="">Any</option>
                    <?php foreach ($transmissions as $t): ?>
                    <option value="<?php echo e($t); ?>" <?php echo (($filters['transmission'] ?? '') === $t) ? 'selected' : ''; ?>><?php echo e($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Body Type</label>
                <select name="bodytype" class="form-select option-dropdown">
                    <option value="">Any</option>
                    <?php foreach ($bodytypes as $b): ?>
                    <option value="<?php echo e($b); ?>" <?php echo (($filters['bodytype'] ?? '') === $b) ? 'selected' : ''; ?>><?php echo e($b); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Min Price</label>
                <select name="min_price" class="form-select option-dropdown">
                    <option value="">From £</option>
                    <?php foreach ($price_steps as $p): ?>
                    <option value="<?php echo $p; ?>" <?php echo (($filters['minPrice'] ?? 0) == $p) ? 'selected' : ''; ?>>£<?php echo number_format($p); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Max Price</label>
                <select name="max_price" class="form-select option-dropdown">
                    <option value="">Up to £</option>
                    <?php foreach ($price_steps as $p): ?>
                    <option value="<?php echo $p; ?>" <?php echo (($filters['maxPrice'] ?? 0) == $p) ? 'selected' : ''; ?>>£<?php echo number_format($p); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label lh-lg mb-1">Max Mileage</label>
                <select name="max_mileage" class="form-select option-dropdown">
                    <option value="">Any</option>
                    <?php foreach (['20000','30000','40000','50000','60000','75000','100000'] as $maxm): ?>
                    <option value="<?php echo $maxm; ?>" <?php echo (($filters['maxMileage'] ?? '') == $maxm) ? 'selected' : ''; ?>><?php echo number_format((int)$maxm); ?> miles</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3 d-flex align-items-end pb-2">
                <div class="form-check form-switch d-flex align-items-center gap-2 mb-0">
                    <input class="form-check-input" type="checkbox" id="ulezFilter" name="ulez" value="1" <?php echo !empty($filters['ulez']) ? 'checked' : ''; ?>>
                    <label class="form-check-label fw-bold opacity-75" for="ulezFilter">ULEZ compliant</label>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <button type="submit" class="btn btn-secondary w-100">Search <span class="total-count d-inline-block"><?php echo count($filtered_vehicles); ?></span></button>
            </div>
        </form>
    </div>
</section>

<!-- Results -->
<section id="stocklist" class="py-4 py-lg-5">
    <div class="pb-3 mb-3">
        <div class="container text-center">
            <h1 class="fs-2 mb-0"><?php echo e($h1); ?></h1>
            <h2 class="fs-4 opacity-75 text-secondary mb-0"><?php echo count($filtered_vehicles); ?> vehicles in stock</h2>
        </div>
    </div>
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div class="d-flex align-items-center gap-2">
                <a href="/stock.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
            <form method="get" action="/stock.php" class="d-flex align-items-center gap-2">
                <?php foreach (array_diff_key($_GET, array_flip(['sort','page'])) as $k => $v): ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
                <?php endforeach; ?>
                <label class="fw-bold opacity-75" for="sort-order-dropdown">Sort</label>
                <select id="sort-order-dropdown" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="date-desc" <?php echo ($sort === 'date-desc') ? 'selected' : ''; ?>>Latest Added</option>
                    <option value="date-asc" <?php echo ($sort === 'date-asc') ? 'selected' : ''; ?>>Oldest First</option>
                    <option value="price-asc" <?php echo ($sort === 'price-asc') ? 'selected' : ''; ?>>Price Lowest to Highest</option>
                    <option value="price-desc" <?php echo ($sort === 'price-desc') ? 'selected' : ''; ?>>Price Highest to Lowest</option>
                    <option value="mileage-asc" <?php echo ($sort === 'mileage-asc') ? 'selected' : ''; ?>>Mileage Lowest to Highest</option>
                    <option value="mileage-desc" <?php echo ($sort === 'mileage-desc') ? 'selected' : ''; ?>>Mileage Highest to Lowest</option>
                </select>
            </form>
        </div>

        <?php if (count($page_vehicles) > 0): ?>
        <div class="row g-3">
            <?php foreach ($page_vehicles as $vehicle): ?>
                <?php echo generate_vehicle_card($vehicle, ['colClass' => 'col-md-6 col-lg-4']); ?>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <p class="opacity-75">No vehicles found matching your criteria. Try adjusting your filters.</p>
            <a href="/stock.php" class="btn btn-secondary">Clear Filters</a>
        </div>
        <?php endif; ?>

        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="d-flex flex-column flex-lg-row align-items-center gap-3 mt-4">
            <div class="fw-bold"><span class="opacity-75">Page </span><?php echo $current_page_num; ?><span class="opacity-75"> / <?php echo $total_pages; ?></span></div>
            <div class="vr d-none d-lg-block"></div>
            <ul class="pagination m-0 flex-wrap justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo ($i == $current_page_num) ? 'active' : ''; ?>">
                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php if (count($makes) > 3): ?>
        <div class="text-center mt-5 pt-2">
            <h2 class="fs-4 mb-3">Browse cars by make</h2>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <?php foreach ($makes as $bm): ?>
                <a class="btn btn-sm btn-outline-secondary rounded-pill" href="/stock.php?make=<?php echo e(urlencode($bm)); ?>"><?php echo e($bm); ?></a>
                <?php endforeach; ?>
                <a class="btn btn-sm btn-secondary rounded-pill" href="/stock.php">View all stock</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- FAQ -->
<section id="stock-faqs" class="py-4 py-lg-5 text-bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h2 class="fs-3 mb-2">Frequently Asked Questions</h2>
                </div>
                <div class="accordion" id="faq-accordion">
                    <?php foreach (get_stock_faqs($active_make) as $fi => $faq): ?>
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

