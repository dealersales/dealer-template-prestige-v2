<?php
/**
 * {{DEALER_NAME}} - About Us Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$abt_vehicles = fetch_stock();
$abt_stock_count = count($abt_vehicles);
[$abt_min, $abt_max] = get_stock_price_range($abt_vehicles);
$abt_price_text = ($abt_min > 0 && $abt_max > 0) ? '£' . number_format($abt_min) . ' to £' . number_format($abt_max) : '';

$current_page = 'about';
$page_title = 'About {{DEALER_NAME}} | Used Cars in {{TOWN}}';
$meta_description = '{{DEALER_NAME}} is an independent used car dealer in {{TOWN}}.';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-1', 'About {{DEALER_NAME}}', 'Independent used car dealer in {{TOWN}}.'); ?>

<!-- Our Story -->
<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">Our Story</h2>
                <div class="divider sm border-bottom border-dark my-3 opacity-25"></div>
                <p class="lead"><?php if (defined('DEALER_HISTORY') && trim((string)DEALER_HISTORY) !== ''): ?><?php echo e(DEALER_HISTORY); ?><?php else: ?>{{DEALER_NAME}} is an independent used car dealer in {{TOWN}}, buying and selling quality used cars and looking after our customers locally.<?php endif; ?></p>
                <p>The workshop came first, and it is still on site. Every car we sell is inspected and prepared by our own technicians, and anything that needs doing afterwards is done by the same team. Our aim is to provide affordable, reliable vehicles with honest service and fair pricing, whether that is a first car, a family vehicle or an affordable daily driver.</p>
            </div>
        </div>
    </div>
</section>

<!-- What We Do -->
<section class="py-4 py-lg-5 text-bg-card">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">What We Do</h2>
                <div class="divider sm border-bottom border-dark my-3 opacity-25"></div>
                <p>At any one time, we carry around <strong><?php echo $abt_stock_count; ?> quality used cars</strong> in stock<?php if ($abt_price_text): ?>, ranging from <strong><?php echo $abt_price_text; ?></strong><?php endif; ?> — so whether you are buying your first car or need a dependable family vehicle, there is something at {{DEALER_NAME}} to suit.</p>
                <p class="mb-2">Our range includes:</p>
                <ul class="fa-ul d-flex flex-wrap flex-column gap-2 mb-3">
                    <li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>First cars</strong> — affordable, reliable and economical to run</li>
                    <li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>Family vehicles</strong> — practical hatchbacks, estates and SUVs</li>
                    <li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>Daily drivers</strong> — dependable cars for commuting and longer journeys</li>
                </ul>
                <p>We also buy cars outright and accept part exchange, so you can sell your current vehicle directly to us. Use our <a href="/sell-your-car.php">Sell Your Car</a> form to get started.</p>
            </div>
        </div>
    </div>
</section>

<!-- Buying With Confidence -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">Buying With Confidence</h2>
                <div class="divider sm border-bottom border-dark my-3 opacity-25"></div>
                <p>We believe buying a car should be straightforward, transparent and stress-free. Every vehicle comes with:</p>
                <ul class="fa-ul d-flex flex-wrap flex-column gap-2 mb-3">
                    <?php if (dsc_warranty_months() > 0): ?>
                    <li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>Minimum <?php echo dsc_warranty_months(); ?> months warranty</strong><?php echo dsc_warranty_options() !== '' ? ', with ' . e(dsc_warranty_options()) : ''; ?></li>
                    <?php endif; ?>
                    <li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>HPI checks and a multi-point inspection</strong></li>
                    <?php if (FINANCE_ENABLED): ?><li><span class="fa-li lh-base"><i class="fa-solid fa-check text-secondary"></i></span><strong>Finance available from <?php echo FINANCE_RATE_FROM; ?>% APR</strong></li><?php endif; ?>
                </ul>
                <p>Our service does not stop when you drive away. If something needs sorting after you have bought, call us and we will talk it through rather than leaving you to find a garage on your own.</p>
                <?php if (defined('DEALER_OFFER_TITLE') && trim((string)DEALER_OFFER_TITLE) !== ''): ?><p><strong><?php echo e(DEALER_OFFER_TITLE); ?></strong> <?php echo e(DEALER_OFFER_DETAIL); ?></p><?php endif; ?>
                <?php if (FINANCE_ENABLED): ?><p>Need finance? We work with a range of trusted providers to offer HP and PCP options, with friendly, no-pressure advice from our team.</p><?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Why Drivers Choose -->
<section class="py-4 py-lg-5 text-bg-primary-l">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-3 text-white">Why Drivers Choose {{DEALER_NAME}}</h2>
                <div class="divider sm border-bottom border-dark my-3 opacity-25"></div>
                <div class="row g-2">
                    <?php
                    $reasons = [
                        'Independent and local - you deal with the people who own it',
                        'Affordable, reliable vehicles with honest service and fair pricing',
                        $abt_stock_count . ' quality used cars in stock at any time',
                        'Cars from ' . $abt_price_text,
                        'First cars, family vehicles and affordable daily drivers',
                        'HPI checked and multi-point inspected',
                        ...(FINANCE_ENABLED ? ['Finance available from ' . FINANCE_RATE_FROM . '% APR'] : []),
                        'Part exchange and outright car buying',
                    ];
                    // Warranty and aftersales are the dealer's claims, not the template's.
                    if (dsc_warranty_months() > 0) {
                        $reasons[] = 'Minimum ' . dsc_warranty_months() . '-month warranty'
                            . (dsc_warranty_options() !== '' ? ' with ' . dsc_warranty_options() : '');
                    }
                    if (dsc_has_mot_service()) {
                        $reasons[] = 'MOT and service centre for ongoing care';
                    }
                    foreach ($reasons as $r):
                    ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2 text-white">
                            <i class="fa-solid fa-circle-check text-secondary mt-1 flex-shrink-0"></i>
                            <span><?php echo e($r); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Looking Ahead -->
<section class="py-4 py-lg-5 text-center">
    <div class="container-sm">
        <h2 class="fs-1 mb-3">Looking Ahead</h2>
        <div class="divider sm border-bottom border-dark my-3 opacity-25"></div>
        <p class="lead mb-4">We are committed to helping drivers across {{TOWN}} find the right car, at the right price, with none of the hassle. Come and see the difference for yourself.</p>
        <div class="d-grid d-sm-flex gap-2 justify-content-center">
            <a class="btn btn-secondary" href="/stock.php">Browse Our Cars</a>
            <a class="btn btn-outline-secondary" href="/sell-your-car.php">Sell Your Car</a>
            <a class="btn ph-btn-ink" href="/contact.php">Contact Us</a>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
