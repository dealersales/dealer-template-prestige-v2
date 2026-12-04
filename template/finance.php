<?php
/**
 * {{DEALER_NAME}} - Finance Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// No FCA authorisation: there is no finance product to describe. 410 so the
// page leaves the index instead of being re-crawled forever.
if (!FINANCE_ENABLED) {
    http_response_code(410);
    $current_page = 'finance';
    $page_title = 'Vehicle Finance | ' . SITE_NAME;
    $meta_description = 'Contact ' . SITE_NAME . ' to discuss payment options for any vehicle in stock.';
    include __DIR__ . '/includes/header.php';
    echo '<main id="page-main"><div class="container py-5" style="max-width:760px">';
    echo '<h1 class="mb-3">Vehicle Finance</h1>';
    echo '<p class="lead">We do not advertise vehicle finance on this website.</p>';
    echo '<p>If you are interested in a car in stock, please <a href="/contact.php">get in touch</a> and we will talk you through how to pay for it.</p>';
    echo '<p class="mt-4"><a class="btn btn-primary me-2" href="/stock.php">View our stock</a><a class="btn btn-outline-primary" href="/contact.php">Contact us</a></p>';
    echo '</div></main>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$current_page = 'finance';
$page_title = 'Car Finance in {{TOWN}} | {{DEALER_NAME}}';
$meta_description = 'Car finance in {{TOWN}} with {{DEALER_NAME}}. HP and PCP options available from ' . FINANCE_RATE_FROM . '% APR. Apply online or speak to our friendly team.';

$faqs = [
    [
        'q' => 'Can I get a car loan with bad credit?',
        'a' => 'We work with a range of finance providers, some of whom may be able to help if you have a limited or imperfect credit history. Every application is assessed on your individual circumstances. <a href="/contact.php">Get in touch</a> for a no-obligation chat.',
    ],
    [
        'q' => 'How does car finance work?',
        'a' => 'Car finance lets you spread the cost of a vehicle over time through monthly payments instead of paying the full amount upfront. Once you have found the right car on our <a href="/stock.php">stock page</a>, we can discuss the options available to you.',
    ],
    [
        'q' => 'What deposit do I need for car finance?',
        'a' => 'A deposit reduces the amount you borrow, which can lower your monthly payments. The required deposit varies by vehicle and finance provider, but many customers put down around 10% or more. We will confirm the exact figure with your application.',
    ],
    [
        'q' => 'Can I pay off my car finance early?',
        'a' => 'Many finance agreements allow you to settle early, often subject to an early-settlement fee. This can save you interest. Speak to the finance provider to check the terms of your specific agreement.',
    ],
    [
        'q' => 'Does applying for finance affect my credit score?',
        'a' => 'A soft-search eligibility check generally does not affect your credit score. Some providers may run a hard search before approving an agreement, which does count. We are always transparent about the checks required.',
    ],
    [
        'q' => 'Can I use finance together with part-exchange?',
        'a' => 'Yes. You can part-exchange your current car and use its value towards your deposit. Visit our <a href="/sell-your-car.php">Sell Your Car</a> page or get in touch to arrange a valuation.',
    ],
];
$page_jsonld = faq_jsonld($faqs);
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-7', 'Vehicle Finance', 'Finance available from ' . FINANCE_RATE_FROM . '% APR at {{DEALER_NAME}} in {{TOWN}}'); ?>

<!-- Finance Options -->
<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">Finance Available From <?php echo FINANCE_RATE_FROM; ?>% APR</h2>
                <div class="divider sm border-bottom border-secondary my-3 opacity-50"></div>
                <p class="lead mb-0">{{DEALER_NAME}} works with a range of trusted finance providers to help you find a deal that suits your circumstances. Whether you are considering Hire Purchase or PCP finance, we can help.</p>
            </div>
            <div class="col-lg-4">
                <a class="btn btn-secondary w-100" href="#apply">Apply for Finance</a>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="h4"><i class="fa-solid fa-car text-secondary me-2"></i>Hire Purchase (HP)</h3>
                        <p>Hire Purchase is a straightforward way to buy a car. You pay a deposit, then make fixed monthly payments over an agreed term. Once all payments are made, the car is yours.</p>
                        <ul class="fa-ul mb-0">
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>Own the car at the end</li>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>Fixed monthly payments</li>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>No mileage restrictions</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="h4"><i class="fa-solid fa-rotate text-secondary me-2"></i>Personal Contract Purchase (PCP)</h3>
                        <p>PCP offers lower monthly payments with flexibility at the end of the agreement. You pay a deposit, make monthly payments, then choose to return the car, pay the optional final payment, or part-exchange.</p>
                        <ul class="fa-ul mb-0">
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>Lower monthly payments</li>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>Flexibility at the end</li>
                            <li><span class="fa-li"><i class="fa-solid fa-check text-secondary"></i></span>Easy to upgrade regularly</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card text-bg-primary mt-4">
            <div class="card-body">
                <?php echo get_rep_example_html(); ?>
                <p class="small opacity-75 mt-2 mb-0">Written quotations are available on request.</p>
            </div>
        </div>
    </div>
</section>

<div id="apply">
<?php if (defined('CODEWEAVERS_KEY') && trim((string)CODEWEAVERS_KEY) !== ''): ?>
<?php include __DIR__ . '/_codeweavers_finance.php'; ?>
<?php else: ?>
<?php // No calculator key yet: a widget with a blank key in it is a JavaScript error on a
      // page the customer is trusting with their finances. Point them at the questionnaire
      // the dealer actually uses, or at the phone, until Mike issues a key. ?>
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card text-bg-primary-l">
                    <div class="card-body p-4 p-lg-5 text-center">
                        <h2 class="fs-2 mb-3">Apply for finance</h2>
                        <p class="mb-4">Tell us about yourself and the car you have in mind and we will come back to you with options. No obligation, and it does not affect your credit score to ask.</p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <a class="btn btn-secondary" href="<?php echo e(get_finance_calc_url()); ?>">Start your application</a>
                            <a class="btn btn-outline-secondary" href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><i class="fa-solid fa-phone me-2"></i><?php echo e(DEALER_PHONE); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
</div>

<?php echo render_faq_section($faqs, 'Car Finance FAQs', 'Straight answers on car finance, credit applications, deposits and early settlement.', 'finance'); ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
