<?php
/**
 * {{DEALER_NAME}} - Buyers Guide
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'buyers-guide';
$page_title = 'Used Car Buyers Guide | {{DEALER_NAME}}';
$meta_description = 'Our guide to buying a used car, including budgeting, history checks, inspections, test drives, finance options and the questions to ask before you buy.';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-1', 'Car Buyers Guide', 'Practical advice for buying your next used car with confidence'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">Buying a Used Car</h2>
                <div class="divider sm border-bottom border-secondary my-3 opacity-50"></div>
                <p class="lead">Buying a used car does not have to be stressful. Follow our guide to help you get a great deal and choose the right vehicle for your needs.</p>

                <h3 class="mt-4">1. Set Your Budget</h3>
                <p>Consider not just the purchase price, but also:</p>
                <ul>
                    <li>Road tax and insurance costs</li>
                    <li>Fuel efficiency</li>
                    <li>Maintenance and servicing costs</li>
                    <?php if (FINANCE_ENABLED): ?><li>Finance costs if applicable</li><?php endif; ?>
                </ul>

                <h3 class="mt-4">2. Check the History</h3>
                <p>Always verify:</p>
                <ul>
                    <li><strong>HPI Check</strong> — confirm the car is not stolen, written off or subject to outstanding finance</li>
                    <li><strong>Service History</strong> — a full service history adds value and peace of mind</li>
                    <li><strong>Mileage</strong> — verify the mileage is genuine</li>
                    <li><strong>Previous Owners</strong> — fewer owners usually means less wear</li>
                </ul>

                <h3 class="mt-4">3. Inspect the Car</h3>
                <p>When viewing, check:</p>
                <ul>
                    <li><strong>Bodywork</strong> — look for rust, dents and mismatched paint</li>
                    <li><strong>Tyres</strong> — check tread depth and age</li>
                    <li><strong>Electrics</strong> — all lights, windows and features work</li>
                    <li><strong>Engine</strong> — starts smoothly with no unusual noises</li>
                    <li><strong>Brakes</strong> — test during the test drive</li>
                    <li><strong>Interior</strong> — check for wear and tear</li>
                </ul>

                <h3 class="mt-4">4. Take a Test Drive</h3>
                <p>The test drive is crucial. Make sure to:</p>
                <ul>
                    <li>Drive on a variety of roads, not just a quiet estate</li>
                    <li>Check mirrors and visibility</li>
                    <li>Test acceleration and braking</li>
                    <li>Listen for unusual noises</li>
                    <li>Check the heating and air conditioning</li>
                    <li>Ensure you are comfortable and can reach all controls</li>
                </ul>

                <?php if (FINANCE_ENABLED): ?>
                <h3 class="mt-4">5. Understand Your Finance Options</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h4 class="h5">Hire Purchase (HP)</h4>
                                <p class="mb-1"><strong>Best for:</strong> those who want to own the car at the end.</p>
                                <p class="mb-0"><strong>Consider:</strong> monthly payments are usually higher than PCP, but you own the car once paid off.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h4 class="h5">Personal Contract Purchase (PCP)</h4>
                                <p class="mb-1"><strong>Best for:</strong> those who like to change cars regularly.</p>
                                <p class="mb-0"><strong>Consider:</strong> lower monthly payments and flexibility at the end, but you do not own the car unless you pay the final amount.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <h3 class="mt-4">6. Questions to Ask the Dealer</h3>
                <ul>
                    <li>What is included in the warranty?</li>
                    <li>Is the car HPI clear?</li>
                    <li>What is the service history?</li>
                    <li>Has the car ever been in an accident?</li>
                    <li>When is the next MOT due?</li>
                    <li>Can I extend the warranty?</li>
                </ul>

                <h3 class="mt-4">7. Before You Sign</h3>
                <ul>
                    <li>Read all paperwork carefully</li>
                    <li>Understand the total amount payable</li>
                    <li>Check the cooling-off period, if applicable</li>
                    <li>Ensure you get copies of all documents</li>
                    <li>Get a receipt of payment</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <div class="sticky-lg-top">
                    <div class="card text-bg-primary">
                        <div class="card-body">
                            <h3 class="h5 mb-3">Why Buy From Us?</h3>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fa-solid fa-check text-secondary me-2"></i>All vehicles HPI checked</li>
                                <?php if (dsc_warranty_months() > 0): ?>
                                <li class="mb-2"><i class="fa-solid fa-check text-secondary me-2"></i>Minimum <?php echo dsc_warranty_months(); ?>-month warranty</li>
                                <?php endif; ?>
                                <?php if (FINANCE_ENABLED): ?><li class="mb-2"><i class="fa-solid fa-check text-secondary me-2"></i>Finance available from <?php echo FINANCE_RATE_FROM; ?>% APR</li><?php endif; ?>
                                <li class="mb-2"><i class="fa-solid fa-check text-secondary me-2"></i>Part exchange welcome</li>
                                <?php if (dsc_has_mot_service()): ?>
                                <li class="mb-2"><i class="fa-solid fa-check text-secondary me-2"></i>MOT and service centre</li>
                                <?php endif; ?>
                                <li class="mb-0"><i class="fa-solid fa-check text-secondary me-2"></i>Friendly, no-pressure service</li>
                            </ul>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h3 class="h5 mb-3">Ready to Buy?</h3>
                            <p>Browse our stock or contact us for help finding your perfect car.</p>
                            <a href="/stock.php" class="btn btn-secondary w-100 mb-2">View Cars</a>
                            <a href="/contact.php" class="btn btn-primary w-100">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
