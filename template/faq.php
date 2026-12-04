<?php
/**
 * {{DEALER_NAME}} - FAQ Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'faq';
$page_title = 'Frequently Asked Questions | {{DEALER_NAME}}';
$meta_description = 'Answers to common questions about buying a used car, finance, warranty and part exchange at {{DEALER_NAME}} in {{TOWN}}.';

$faqs = [
    ['q' => 'What documents do I need to buy a car?', 'a' => 'You will need your driving licence, proof of address (such as a utility bill or bank statement from the last 3 months) and proof of income. If you are part-exchanging, we will also need the V5C registration document.'],
    ['q' => 'Can I get finance with bad credit?', 'a' => 'We work with a range of finance providers and may be able to help even if you have had credit issues. Each application is assessed on its own merits. Contact us to discuss your options.'],
    ['q' => 'What is the difference between HP and PCP?', 'a' => '<strong>Hire Purchase (HP)</strong> — you pay a deposit and make fixed monthly payments. Once all payments are made, you own the car outright.<br><br><strong>Personal Contract Purchase (PCP)</strong> — lower monthly payments with a guaranteed future value. At the end of the term you can pay the final payment to own the car, return it, or part-exchange for a new one.'],
    ['q' => 'How do I get a valuation for my current car?', 'a' => 'Fill in our <a href="/sell-your-car.php">Sell Your Car</a> form with your vehicle details, registration and mileage. We will review the information and come back to you with an offer.'],
    ['q' => 'Can I sell my car without buying another?', 'a' => 'Yes. We buy cars outright whether or not you are buying from us. Payment is made once we have completed the paperwork and received all keys.'],
    // Warranty entries only appear when the dealer has told us what they give; an FAQ
    // entry is the most quotable thing on the site.
    ...(dsc_warranty_months() > 0 ? [[
        'q' => 'What does the warranty cover?',
        'a' => 'Every car comes with a minimum ' . dsc_warranty_months() . '-month warranty covering major mechanical components. See our <a href="/warranty.php">Warranty page</a> for full details.',
    ]] : []),
    ...(dsc_warranty_months() > 0 && dsc_warranty_options() !== '' ? [[
        'q' => 'Can I extend my warranty?',
        'a' => 'Yes, we offer ' . e(dsc_warranty_options()) . ' for additional peace of mind. Speak to a member of our team for a quote.',
    ]] : []),
    // Only appears when the dealer has an offer confirmed - an FAQ entry is the
    // most quotable thing on the site, so it must not be inherited from another dealer.
    ...((defined('DEALER_OFFER_TITLE') && trim((string)DEALER_OFFER_TITLE) !== '') ? [['q' => 'What is included with the car?', 'a' => DEALER_OFFER_TITLE . ' ' . DEALER_OFFER_DETAIL]] : []),
];
$page_jsonld = faq_jsonld($faqs);
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-2', 'Frequently Asked Questions', 'Helpful answers before you buy from {{DEALER_NAME}}'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-8">
                <h2 class="fs-1 mb-2">Buying a Used Car</h2>
                <div class="divider sm border-bottom border-secondary my-3 opacity-50"></div>
                <div class="accordion" id="faqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button <?php echo $i === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo $i; ?>" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="faq-<?php echo $i; ?>">
                                <?php echo e($faq['q']); ?>
                            </button>
                        </h3>
                        <div id="faq-<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body"><?php echo $faq['a']; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="sticky-lg-top">
                    <?php render_aside(); ?>
                    <div class="card text-bg-primary mt-3">
                        <div class="card-body">
                            <div class="h5">Still Have Questions?</div>
                            <p class="mb-3">Contact our friendly team who will be happy to help.</p>
                            <a href="/contact.php" class="btn btn-secondary w-100">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
