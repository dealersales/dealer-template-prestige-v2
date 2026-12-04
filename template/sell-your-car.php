<?php
/**
 * Sell Your Car — rebuilt in the directory network's sell-page format.
 *
 * Same argument as the directory version (one form, one straight answer, no
 * auction, no admin fee) but pointed at a single dealer who buys outright or
 * takes a part exchange, and carrying the aftersales story: cover through
 * Spectrum Insurance Services Limited on the cars sold on.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'sell-your-car';
$page_title = 'Sell Your Car in ' . DEALER_TOWN . ' | Free Valuation from ' . DEALER_NAME;
$meta_description = 'Sell your car to ' . DEALER_NAME . ' in ' . DEALER_TOWN . '. One short form, a straight offer, no auction and no admin fee. Outright purchase or part exchange, paid the same day the paperwork is done.';

$sent = handle_enquiry();

$faqs = [
    [
        'q' => 'How much is my car worth?',
        'a' => 'Your car\'s value depends on its make, model, year, mileage, condition and service history. Send the details using the form and we will come back with a real offer - not a range, and not a book price that shrinks when we see the car. <a href="#valuation">Get your free valuation</a>.',
    ],
    [
        'q' => 'How quickly will I get an offer?',
        'a' => 'Usually the same day, and within 2 hours during opening times. If we need to see the car before committing, we will say so straight away and book a time rather than leaving you waiting.',
    ],
    [
        'q' => 'Will you buy my car if I am not buying one from you?',
        'a' => 'Yes. We buy cars outright, not only as part exchange. There is no obligation to buy anything from us and no fee for a valuation.',
    ],
    [
        'q' => 'Is there an admin fee or a commission?',
        'a' => 'No. The figure we offer is the figure you are paid. We do not charge a seller\'s fee and we do not knock a percentage off after the inspection for preparation.',
    ],
    [
        'q' => 'How does part exchange work?',
        'a' => 'We value your current car, take it as part of the payment on your next one, and you only cover the difference. Both numbers are agreed before you commit to anything.',
    ],
    [
        'q' => 'What documents do I need?',
        'a' => 'The V5C logbook, your MOT certificate where one applies, the service record if you have it, and every key you hold. If there is outstanding finance, have the settlement figure to hand.',
    ],
    [
        'q' => 'Can I sell a car with outstanding finance?',
        'a' => 'In most cases yes. We check for finance, settle it directly with the lender and pay you the difference, so the car changes hands with a clear title.',
    ],
    [
        'q' => 'How and when do I get paid?',
        'a' => 'By bank transfer, the same day, once the paperwork is complete and the funds have cleared. We do not do cheques in the post or payment on a later date.',
    ],
    [
        'q' => 'Do you collect the car?',
        'a' => 'Yes. If the car is not roadworthy, or you would rather not drive it to us, we will collect it locally at no cost. Ask when you accept the offer.',
    ],
];
$page_jsonld = faq_jsonld($faqs);
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">

<!-- ── Hero with the valuation form ─────────────────────────────────────── -->
<section class="ph-sell-hero">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <div class="ph-eyebrow">Sell your car</div>
                <h1 class="ph-sell-h1">A straight offer for your car, usually the same day.</h1>
                <p class="ph-sell-lead">No auction. No admin fee. No &ldquo;we&rsquo;ll be in touch&rdquo; and then a lower number
                    two days later. Tell us what you have and we will tell you what it is worth &mdash; buying outright, or against
                    something in stock.</p>
                <ul class="ph-sell-points">
                    <li><i class="fa-solid fa-check"></i> Offer within 2 hours in opening times</li>
                    <li><i class="fa-solid fa-check"></i> Paid by bank transfer the same day</li>
                    <li><i class="fa-solid fa-check"></i> Finance settled directly with the lender</li>
                    <li><i class="fa-solid fa-check"></i> Free local collection if it is not driveable</li>
                </ul>
                <p class="ph-sell-alt mb-0">Rather talk it through? <a href="tel:<?php echo e(preg_replace('/\s+/', '', DEALER_PHONE)); ?>"><?php echo e(DEALER_PHONE); ?></a></p>
            </div>
            <div class="col-lg-6" id="valuation">
                <div class="ph-sell-form">
                    <h2 class="ph-sell-form-title">What&rsquo;s my car worth?</h2>
                    <p class="ph-sell-form-sub">The more you tell us, the closer the first offer.</p>
                    <?php if ($sent === true): ?>
                    <div class="alert alert-success py-2">Thank you, your valuation request has been sent. We will get back to you shortly.</div>
                    <?php elseif ($sent === false): ?>
                    <div class="alert alert-danger py-2">Sorry, that did not send. Please call us on <?php echo e(DEALER_PHONE); ?>.</div>
                    <?php endif; ?>
                    <form method="post" action="/thank-you.php">
                        <input type="hidden" name="form" value="sell-your-car">
                        <input type="hidden" name="page_url" value="/sell-your-car.php">
                        <input type="hidden" name="Subject" value="Sell Your Car Enquiry">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="sell-vrm">Registration</label>
                                <input type="text" id="sell-vrm" name="VRM" class="form-control text-uppercase" placeholder="YF20 XKD" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="sell-make">Make</label>
                                <input type="text" id="sell-make" name="Make" class="form-control" placeholder="BMW" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="sell-model">Model</label>
                                <input type="text" id="sell-model" name="Model" class="form-control" placeholder="X5" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="sell-mileage">Mileage</label>
                                <input type="number" id="sell-mileage" name="Mileage" class="form-control" placeholder="42000" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="sell-finance">Finance on it?</label>
                                <select id="sell-finance" name="Finance Outstanding" class="form-select">
                                    <option value="No">No, mine outright</option>
                                    <option value="Yes">Yes, there is finance</option>
                                    <option value="Not sure">Not sure</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="sell-name">Your name</label>
                                <input type="text" id="sell-name" name="Name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="sell-phone">Phone</label>
                                <input type="text" id="sell-phone" name="Phone Number" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="sell-email">Email</label>
                                <input type="email" id="sell-email" name="Email" class="form-control" required>
                            </div>
                        </div>

                        <details class="ph-sell-more mt-3">
                            <summary>Add more detail (optional)</summary>
                            <div class="row g-3 mt-1">
                                <div class="col-6">
                                    <label class="form-label" for="sell-version">Version</label>
                                    <input type="text" id="sell-version" name="Version" class="form-control" placeholder="xDrive40d M Sport">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="sell-colour">Colour</label>
                                    <input type="text" id="sell-colour" name="Colour" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="sell-trans">Transmission</label>
                                    <select id="sell-trans" name="Transmission" class="form-select"><option value="">Please select</option><option>Manual</option><option>Automatic</option><option>Semi-Automatic</option></select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="sell-fuel">Fuel</label>
                                    <select id="sell-fuel" name="Fuel Type" class="form-select"><option value="">Please select</option><option>Petrol</option><option>Diesel</option><option>Electric</option><option>Hybrid</option></select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="sell-condition">Condition &mdash; note any damage to bodywork or wheels</label>
                                    <textarea id="sell-condition" name="Vehicle Condition" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </details>

                        <?php render_consent_checkbox(); ?>
                        <button type="submit" class="btn btn-secondary w-100 mt-3">Get my free valuation</button>
                        <p class="small opacity-75 mt-2 mb-0">No obligation, no fee, and we will not pass your details to anyone else.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── The argument ─────────────────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-end mb-2">
            <div class="col-lg-7">
                <h2 class="fs-1 mb-3">One form, one straight answer, no auction</h2>
                <p class="lead mb-0">Every other way of selling hands the advantage over first: an online buyer gives you a number then
                    cuts it at the inspection, an auction puts your car in front of whoever turns up, and a private sale puts strangers on
                    your driveway. We do none of those.</p>
            </div>
            <div class="col-lg-5">
                <div class="ph-sell-contrast">
                    <div class="row g-0">
                        <div class="col-6 ph-sell-yes">
                            <div class="ph-sell-contrast-title">What happens</div>
                            <ul>
                                <li>Send the details</li>
                                <li>Get a real offer</li>
                                <li>Agree a handover</li>
                                <li>Paid the same day</li>
                            </ul>
                        </div>
                        <div class="col-6 ph-sell-no">
                            <div class="ph-sell-contrast-title">What doesn&rsquo;t</div>
                            <ul>
                                <li>No auction</li>
                                <li>No admin fee</li>
                                <li>No price cut on arrival</li>
                                <li>No calls from other dealers</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── What we buy ──────────────────────────────────────────────────────── -->
<section class="py-5 ph-band-paper">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <h2 class="fs-2 mb-3">What we buy</h2>
                <p>We are looking for the same kind of car we sell: prestige and performance models, well specified 4x4s, executive saloons
                    and estates with sensible mileage and a history. If your car is older or higher mileage we will still look at it &mdash;
                    the offer just reflects it.</p>
                <p class="mb-0">We are not a scrap buyer and we are not a queue. If it is not right for us we will tell you, rather than
                    waste your afternoon.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="ph-sell-card h-100">
                            <i class="fa-solid fa-gauge-high"></i>
                            <h3 class="h6 mb-1">Mileage that matches the year</h3>
                            <p class="small mb-0">Average or below, with an MOT history that backs it up.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ph-sell-card h-100">
                            <i class="fa-solid fa-book"></i>
                            <h3 class="h6 mb-1">Service history</h3>
                            <p class="small mb-0">Main dealer or a reputable independent. Stamps beat receipts, but either is fine.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ph-sell-card h-100">
                            <i class="fa-solid fa-car-side"></i>
                            <h3 class="h6 mb-1">Condition, warts and all</h3>
                            <p class="small mb-0">Tell us about the kerbed alloys. We price the car once, not twice.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ph-sell-card h-100">
                            <i class="fa-solid fa-file-signature"></i>
                            <h3 class="h6 mb-1">Clear title</h3>
                            <p class="small mb-0">No outstanding finance, or a settlement we can handle for you.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Outright or part exchange ────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <h2 class="fs-1 text-center mb-2">Selling outright, or part-exchanging?</h2>
        <p class="text-center opacity-75 mb-5">Same valuation, two ways to use it.</p>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="ph-sell-option h-100">
                    <div class="ph-sell-option-tag">Outright</div>
                    <h3 class="fs-4 mb-2">We buy the car, you take the money</h3>
                    <p>You are not buying anything from us, so this is the simplest version: an offer, a handover, a bank transfer.
                        Nothing is tied to stock and there is no obligation to look at a single car on the forecourt.</p>
                    <ul class="ph-sell-list">
                        <li>Paid in full, same day</li>
                        <li>We settle any finance directly</li>
                        <li>Free collection locally</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ph-sell-option h-100">
                    <div class="ph-sell-option-tag">Part exchange</div>
                    <h3 class="fs-4 mb-2">Put it against your next car</h3>
                    <p>Your car becomes the deposit. We agree both numbers &mdash; what yours is worth and what the next one costs &mdash;
                        before anything is signed, so there is no &ldquo;we can do you a deal if you take the finance&rdquo; routine.</p>
                    <ul class="ph-sell-list">
                        <li>One visit, both cars sorted</li>
                        <li>Drive away in the new one the same day</li>
                        <li>Any surplus paid to you, not held on account</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Comparison ───────────────────────────────────────────────────────── -->
<section class="py-5 ph-band-paper">
    <div class="container">
        <h2 class="fs-1 text-center mb-2">Who is the best place to sell a car to?</h2>
        <p class="text-center opacity-75 mb-4">It depends what you want out of it. This is the honest comparison.</p>
        <div class="table-responsive">
            <table class="table ph-sell-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col"><span class="visually-hidden">Comparison</span></th>
                        <th scope="col">Selling to us</th>
                        <th scope="col">Online car buyer</th>
                        <th scope="col">Private sale</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Offer</th>
                        <td><i class="fa-solid fa-check"></i> One figure, agreed before you drive over</td>
                        <td>Online figure, re-checked &mdash; and cut &mdash; at the appointment</td>
                        <td>Whatever the buyer turns up with</td>
                    </tr>
                    <tr>
                        <th scope="row">Fees</th>
                        <td><i class="fa-solid fa-check"></i> None</td>
                        <td>Admin fees are common</td>
                        <td>Adverts, time, and no-shows</td>
                    </tr>
                    <tr>
                        <th scope="row">Payment</th>
                        <td><i class="fa-solid fa-check"></i> Bank transfer, same day</td>
                        <td>Usually same day, after deductions</td>
                        <td>Cash, bank transfer or a story</td>
                    </tr>
                    <tr>
                        <th scope="row">Paperwork</th>
                        <td><i class="fa-solid fa-check"></i> We do the V5C and the finance settlement</td>
                        <td>Handled, at their pace</td>
                        <td>Yours to get right</td>
                    </tr>
                    <tr>
                        <th scope="row">Your time</th>
                        <td><i class="fa-solid fa-check"></i> One visit, or free local collection</td>
                        <td>Appointment, often a queue</td>
                        <td>Viewings, tyre-kickers, test pilots</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="small opacity-75 mt-3 mb-0">A private sale can still beat a trade offer if you have the patience and the car is easy to
            sell. It is your call &mdash; we would rather you made it with the numbers in front of you.</p>
    </div>
</section>

<!-- ── How it works ─────────────────────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <h2 class="fs-1 text-center mb-5">How it works</h2>
        <div class="row g-4 ph-sell-steps">
            <div class="col-md-6 col-lg-3">
                <div class="ph-sell-step">
                    <div class="ph-sell-step-n">1</div>
                    <h3 class="h6">Tell us about the car</h3>
                    <p class="small mb-0">Registration, mileage, and anything that needs doing. Two minutes, no account to set up.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ph-sell-step">
                    <div class="ph-sell-step-n">2</div>
                    <h3 class="h6">We come back with a figure</h3>
                    <p class="small mb-0">Usually within 2 hours in opening times. If we need to see the car, we say so.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ph-sell-step">
                    <div class="ph-sell-step-n">3</div>
                    <h3 class="h6">Bring it in, or we collect</h3>
                    <p class="small mb-0">We check it matches what you told us, do the V5C, and settle any finance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ph-sell-step">
                    <div class="ph-sell-step-n">4</div>
                    <h3 class="h6">Get paid</h3>
                    <p class="small mb-0">Bank transfer the same day. The money is in your account before the car leaves.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Cover through Spectrum ───────────────────────────────────────────── -->
<section class="ph-partner-band" id="cover">
    <div class="container">
        <div class="inner">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="ph-partner-kicker"><span class="dot"></span><span>Our cover partner &mdash; Spectrum Insurance Services</span></div>
                    <h2 class="fs-1 mb-3">Every car we sell goes out with cover</h2>
                    <p>The cars we buy are the cars we sell, so the standard is the same either way: prepared properly, and backed
                        after the sale. Our warranty and aftersales cover is provided through
                        <strong>Spectrum Insurance Services Limited</strong>, who administer motor warranty, breakdown recovery,
                        GAP and cosmetic repair for dealers across the UK and Europe.</p>
                    <p>It is cover you can use &mdash; claims handled by people who answer the phone, repairs done by garages you can
                        get to, and no small print about where the car has to be fixed.</p>
                    <a class="btn btn-secondary mt-2" href="#valuation">Value my car</a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="ph-partner-card">
                                <h3 class="h6 mb-1">Warranty</h3>
                                <p class="small mb-0">Mechanical and electrical cover for unexpected repairs, with unlimited claims and travel benefits.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ph-partner-card">
                                <h3 class="h6 mb-1">Breakdown recovery</h3>
                                <p class="small mb-0">Roadside assistance, home start and onward travel, including European and light commercial cover.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ph-partner-card">
                                <h3 class="h6 mb-1">Smartcare</h3>
                                <p class="small mb-0">Paintless dent removal, alloy wheel refurbishment and paint repair, at your home or work.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ph-partner-card">
                                <h3 class="h6 mb-1">Optional extras</h3>
                                <p class="small mb-0">GAP, MOT and tyre &amp; alloy cover are available through Spectrum on their own terms, if you want them.</p>
                            </div>
                        </div>
                    </div>
                    <p class="ph-partner-note small mt-3 mb-0">Warranty, breakdown and cosmetic products are arranged and administered by Spectrum
                        Insurance Services Limited; eligibility, limits and exclusions are theirs and are explained before you buy. Optional
                        insurance-backed products are separate policies, not part of the car.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── What to have ready / finance ─────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <h2 class="fs-3 mb-3">What to have ready</h2>
                <ul class="ph-sell-list ph-sell-list-lg">
                    <li><strong>V5C logbook</strong> &mdash; in your name, at your current address</li>
                    <li><strong>Photo ID</strong> &mdash; driving licence or passport</li>
                    <li><strong>MOT certificate</strong> where one applies, and the service record</li>
                    <li><strong>All the keys</strong> you hold &mdash; a second key is worth money</li>
                    <li><strong>Finance settlement letter</strong> if the car is on finance</li>
                </ul>
                <p class="small opacity-75 mb-0">Missing paperwork is usually fixable. Tell us before you travel and we will tell you what matters.</p>
            </div>
            <div class="col-lg-6">
                <h2 class="fs-3 mb-3">If there is finance on the car</h2>
                <p>Most cars sold to a dealer at this end of the market still have finance on them. It is not a problem and it does not stop
                    the sale &mdash; it just changes the order of the payments.</p>
                <ol class="ph-sell-list ph-sell-list-lg ph-sell-ordered">
                    <li>We ask the lender for a settlement figure on the day.</li>
                    <li>We pay the lender directly, so the finance is cleared before the car moves.</li>
                    <li>Anything left over is paid to you, the same day.</li>
                </ol>
                <p class="small opacity-75 mb-0">If the car is worth less than the settlement, we will say so up front rather than let you find
                    out at the counter.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── Closing CTA ──────────────────────────────────────────────────────── -->
<section class="ph-cta-band ph-sell-cta">
    <div class="container">
        <div class="inner">
            <h2 class="mb-2">Find out what your car is worth</h2>
            <p class="mb-4">Free, no obligation, and answered by a person who can actually buy it.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-secondary" href="#valuation">Get my valuation</a>
                <a class="btn btn-outline-light" href="tel:<?php echo e(preg_replace('/\s+/', '', DEALER_PHONE)); ?>">Call <?php echo e(DEALER_PHONE); ?></a>
            </div>
        </div>
    </div>
</section>

<?php echo render_faq_section($faqs, 'Selling your car — common questions', 'Valuations, part exchange, paperwork and payment, answered.', 'sell-your-car'); ?>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
