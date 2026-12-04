<?php
/**
 * {{DEALER_NAME}} - Warranty & cover
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'warranty';
$page_title = 'Used Car Warranty in {{TOWN}} | {{DEALER_NAME}}';
$warranty_months  = dsc_warranty_months();
$warranty_options = dsc_warranty_options();
$partner          = dsc_warranty_partner();
// Only claim a warranty the dealer has told us they give. With no months configured
// this page explains how cover is agreed and who provides it, rather than describing
// somebody else's product as if it came free with every car.
$meta_description = 'Warranty and motoring cover on used cars at {{DEALER_NAME}} in {{TOWN}}, provided by '
    . ($partner !== '' ? $partner . ', ' : '')
    . 'our warranty partner. What is covered, how claims work and what to check before you buy.';

$faqs = [
    [
        'q' => 'Is a warranty included with every car?',
        'a' => 'Cover depends on the car, its age and mileage, and on what we agree with you at the point of sale. We will tell you exactly what cover comes with the car you are looking at, who provides it and how long it runs for, and we confirm it in writing before you sign. Nothing about cover is left for you to find out later.',
    ],
    [
        'q' => 'Who provides the warranty?',
        'a' => 'Our motoring products are provided and administered by ' . ($partner !== '' ? $partner . ', ' : '') . 'a motor warranty and insurance specialist. They handle the policy, the claims line and the repair authorisation, so there is no gap between what we promise at the desk and what happens when something goes wrong.',
    ],
    [
        'q' => 'What does a mechanical and electrical warranty cover?',
        'a' => 'It covers the cost of unexpected mechanical and electrical failures, including in-car technology. Depending on the level of cover, the policy pays for parts and labour on authorised repairs, with cover per claim and an unlimited number of claims up to the vehicle\'s original purchase price, subject to the policy terms.',
    ],
    [
        'q' => 'How much can a claim be worth?',
        'a' => 'The per-claim limit depends on the level of cover on the policy, and the number of claims is not capped — what is capped is the total against the car\'s original value. The exact figure for your car is on the policy schedule, and we will show it to you before you buy.',
    ],
    [
        'q' => 'Do I have to pay for the repair and claim it back?',
        'a' => 'Not usually. The provider works with an approved repairer network and settles authorised work directly wherever it can. If you would rather use your own garage, the claims team will talk you through what is needed for the work to be approved before it starts.',
    ],
    [
        'q' => 'What happens if the car breaks down away from home?',
        'a' => 'Warranty policies with the provider include travel benefits — help towards accommodation and rail fare if a covered failure leaves you stranded — and breakdown recovery can be added to the policy as an upgrade. Check the policy schedule for the limits that apply to your cover.',
    ],
    [
        'q' => 'Are there things that are not covered?',
        'a' => 'Yes, and they are the same on every policy of this kind: routine servicing and wear-and-tear items such as brake pads, discs, tyres and consumables, faults that existed before cover started, and damage from accident, misuse or neglect. The policy booklet lists the exclusions in full and we will go through them with you.',
    ],
    [
        'q' => 'Can I cancel the policy?',
        'a' => 'If no claim has been made, you can cancel within the first 14 days for a full refund. After that a pro-rata refund is available provided no claim has been made, less an administration fee. That is the provider\'s cancellation terms and they are set out in the policy documents.',
    ],
    [
        'q' => 'Do I have to keep servicing the car at a main dealer?',
        'a' => 'No. The car needs to be serviced to the manufacturer\'s schedule, on time, by a competent garage, and the servicing needs to be evidenced. Keep the invoices — an unevidenced service history is the most common reason a claim gets held up.',
    ],
];

$page_jsonld = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ];
    }, $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-9', 'Warranty & cover', 'What is covered, who provides it and how a claim is handled'); ?>

<!-- Intro -->
<section class="ph-sec">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="ph-eyebrow">Cover that travels with the car</div>
                <h2 class="mb-3">A warranty is only worth what happens on the day you need it</h2>
                <p class="lead">Anyone can print &ldquo;3 months warranty&rdquo; on a windscreen card. What matters is who is behind it, what the policy actually pays for, and whether the garage doing the repair gets paid without an argument.</p>
                <p>Ours is arranged through a specialist motor warranty provider rather than run in-house, so the cover is a proper policy with a schedule, a claims line and an ombudsman behind it — not a promise from a forecourt that might not be there in 12 months.</p>
                <?php if ($warranty_months > 0): ?>
                <p>Every car we retail leaves with a minimum <?php echo $warranty_months; ?>-month warranty<?php echo $warranty_options !== '' ? ', and ' . e($warranty_options) . ' are available' : '' ?>.</p>
                <?php else: ?>
                <p>Cover varies by car, by age and by mileage, so we do not pretend one policy fits everything. Ask about the car you are interested in and we will tell you what it qualifies for, what it costs and what it covers — and put it in writing.</p>
                <?php endif; ?>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-secondary" href="#cover-levels">See the levels of cover</a>
                    <a class="btn btn-outline-secondary" href="/contact.php">Ask about a specific car</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ph-sell-option h-100">
                    <div class="ph-eyebrow">The short version</div>
                    <ul class="ph-sell-points ph-sell-yes mt-3 mb-0">
                        <li>Mechanical, electrical and in-car tech failures covered</li>
                        <li>Parts and labour paid on authorised repairs</li>
                        <li>Unlimited claims, up to the car&rsquo;s original value</li>
                        <li>Travel benefits if a covered failure strands you</li>
                        <li>Breakdown recovery can be added to the policy</li>
                        <li>Claims handled by the provider, not by us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($partner !== ''): ?>
<!-- The partner -->
<section class="ph-sec ph-partner-band" id="partner">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="ph-partner-kicker">Our warranty partner</div>
                <h2 class="mb-3"><?php echo e($partner); ?></h2>
                <p class="mb-3">Our cover is arranged through <?php echo e($partner); ?>, a motor warranty and insurance specialist that supports drivers and dealer groups across the UK. They design and administer the products — Warranty, GAP Insurance, Tyre &amp; Alloy Wheel Insurance, MOT Insurance, Breakdown Recovery and Smartcare — and they handle the claims side when something needs putting right.</p>
                <p class="mb-0">When you ring the claims line you are speaking to people who deal with these products every day, not a call centre reading a script.</p>
            </div>
            <div class="col-lg-5">
                <div class="ph-partner-card">
                    <div class="ph-partner-kicker">The firm behind the policy</div>
                    <ul class="list-unstyled mb-0 mt-3 d-flex flex-column gap-3">
                        <li><strong><?php echo e($partner); ?></strong><br><span class="small">Motor warranty and insurance administration</span></li>
                        <li><strong>Cover</strong><br><span class="small">The insurer and administrator are named in your policy documents</span></li>
                        <li><strong>Claims</strong><br><span class="small">Handled by the administrator, not by the showroom</span></li>
                        <li><strong>Complaints</strong><br><span class="small">The policy documents set out the complaints route and the Financial Ombudsman Service</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <p class="ph-partner-note mt-4 mb-0">Products are provided and administered by <?php echo e($partner); ?>. Cover, eligibility, limits and exclusions are set by them and are confirmed in your policy documents. Optional insurance products are separate policies and are not included unless you buy them.</p>
    </div>
</section>
<?php endif; ?>

<!-- Levels of cover -->
<section class="ph-sec ph-sec--paper2" id="cover-levels">
    <div class="container">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-7">
                <div class="ph-eyebrow">Three levels</div>
                <h2 class="mb-3">Cover is matched to the age and mileage of the car</h2>
                <p class="mb-0">A 2-year-old car and a 14-year-old car do not carry the same risk, so they are not sold the same policy. This is how the levels compare — the exact level available to you depends on the car you are buying.</p>
            </div>
            <div class="col-lg-5">
                <p class="mb-0 small opacity-75">Eligibility below is a guide. The provider confirms what your car qualifies for before the policy starts, and nothing is sold to you on the assumption that it will.</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table ph-sell-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col"><span class="visually-hidden">Level</span></th>
                        <th scope="col">Platinum</th>
                        <th scope="col">Gold</th>
                        <th scope="col">Silver</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Best suited to</th>
                        <td>Newer, lower-mileage cars</td>
                        <td>Cars of a few years old</td>
                        <td>Older or higher-mileage cars</td>
                    </tr>
                    <tr>
                        <th scope="row">Vehicle eligibility</th>
                        <td>Up to 8 years or under 80,000 miles</td>
                        <td>Up to 12 years or under 120,000 miles</td>
                        <td>12 to 16 years</td>
                    </tr>
                    <tr>
                        <th scope="row">What it covers</th>
                        <td>The most comprehensive list of components</td>
                        <td>Strong cover for slightly older cars</td>
                        <td>Protection for older, high-mileage cars</td>
                    </tr>
                    <tr>
                        <th scope="row">Repairs paid</th>
                        <td>Parts and labour on authorised repairs</td>
                        <td>Parts and labour on authorised repairs</td>
                        <td>Parts and labour on authorised repairs</td>
                    </tr>
                    <tr>
                        <th scope="row">Claims</th>
                        <td>Unlimited, up to the car&rsquo;s original value</td>
                        <td>Unlimited, up to the car&rsquo;s original value</td>
                        <td>Unlimited, up to the car&rsquo;s original value</td>
                    </tr>
                    <tr>
                        <th scope="row">Travel benefits</th>
                        <td>Accommodation and rail fare included</td>
                        <td>Accommodation and rail fare included</td>
                        <td>Accommodation and rail fare included</td>
                    </tr>
                    <tr>
                        <th scope="row">Breakdown recovery</th>
                        <td>Available as an upgrade</td>
                        <td>Available as an upgrade</td>
                        <td>Available as an upgrade</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- What is covered -->
<section class="ph-sec">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="ph-eyebrow">What is covered</div>
                <h2 class="mb-3">The parts that actually cost money</h2>
                <p class="mb-0">A warranty that only covers the bits that never fail is a warranty that never pays. These are the systems a mechanical and electrical policy is built around.</p>
            </div>
            <div class="col-lg-7">
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <?php
                    $covered = [
                        ['Engine', 'Internals, oil pump, timing chain, turbo and supercharger assemblies.'],
                        ['Gearbox', 'Manual and automatic, including the mechatronic units on modern autos.'],
                        ['Electrical', 'ECUs, sensors, alternators, starters and the wiring that ties them together.'],
                        ['In-car technology', 'Infotainment screens, cameras, parking sensors and driver-assist modules.'],
                        ['Drivetrain', 'Differential, driveshafts, propshaft, clutch and flywheel.'],
                        ['Cooling and fuel', 'Water pump, radiator, injectors, fuel pump and associated pipework.'],
                    ];
                    foreach ($covered as $c): ?>
                    <div class="col">
                        <div class="border h-100 p-3" style="border-color: var(--ph-line) !important; background:#fff">
                            <div class="h6 mb-1"><i class="fa-solid fa-check text-secondary me-2"></i><?php echo $c[0]; ?></div>
                            <p class="small mb-0 opacity-75"><?php echo $c[1]; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="small mt-3 mb-0 opacity-75">Component lists, claim limits and exclusions are set out in the policy booklet. Ask us for a copy before you decide — we would rather you read it now than discover it at claim time.</p>
            </div>
        </div>
    </div>
</section>

<!-- The rest of the products -->
<section class="ph-sec ph-sec--ink">
    <div class="container">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-8">
                <div class="ph-eyebrow">Beyond the warranty</div>
                <h2 class="mb-3">The other cover worth knowing about</h2>
                <p class="mb-0">None of these come as standard, and we will not add them to your invoice without asking. They exist because they solve problems a warranty does not.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-secondary" href="/contact.php">Talk it through</a>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <?php
            $products = [
                ['Breakdown Recovery', 'Roadside assistance that gets you home: Home Start, European cover and light commercial vehicle recovery available.', 'https://spectrumcover.co.uk/product-details/breakdown-recovery/'],
                ['MOT Insurance', 'Takes the sting out of the test. Covers eligible repairs so a failed MOT is an inconvenience rather than a bill.', 'https://spectrumcover.co.uk/product-details/mot-insurance/'],
                ['Tyre &amp; Alloy Wheel', 'Potholes, kerbs and debris are not covered by a mechanical warranty. This policy is.', 'https://spectrumcover.co.uk/product-details/tyre-and-alloy-wheel-insurance/'],
                ['GAP Insurance', 'If the car is written off or stolen, GAP bridges the gap between the insurer&rsquo;s settlement and what the car cost you.', 'https://spectrumcover.co.uk/product-details/gap-insurance/'],
                ['Smartcare', 'SMART paint repair, alloy refurbishment and paintless dent removal — the marks that make a good car look tired.', 'https://spectrumcover.co.uk/product-details/smartcare/'],
                ['Warranty', 'The policy this page is about. Mechanical, electrical and in-car technology failures, on unlimited claims.', 'https://spectrumcover.co.uk/product-details/warranty/'],
            ];
            foreach ($products as $p): ?>
            <div class="col">
                <div class="h-100 p-3" style="border:1px solid rgba(255,255,255,.14)">
                    <h3 class="h6 mb-2"><span class="text-gold"><?php echo $p[0]; ?></span></h3>
                    <p class="small mb-3" style="color:rgba(255,255,255,.72)"><?php echo $p[1]; ?></p>
                    <a class="small text-decoration-none" style="color:var(--ph-brass-lt)" href="<?php echo $p[2]; ?>" target="_blank" rel="noopener">Read the details <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="small mt-4 mb-0" style="color:rgba(255,255,255,.6)">Optional insurance products are separate policies with their own terms, eligibility and price. They are never a condition of buying a car from us.</p>
    </div>
</section>

<!-- How a claim works -->
<section class="ph-sec ph-sec--paper2">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="ph-eyebrow">If something goes wrong</div>
                <h2 class="mb-3">How a claim is handled</h2>
                <p class="mb-0">The policy is the provider&rsquo;s, so the claim is theirs to settle — but you ring us first if you like and we will point you at the right door. This is the order things happen in.</p>
            </div>
            <div class="col-lg-7">
                <ol class="list-unstyled ps-0 mb-0 d-flex flex-column gap-4">
                    <li><strong>1. Ring the claims line before any work starts.</strong><br>Diagnosis is covered where the fault turns out to be a valid claim, but unauthorised work is not. One phone call before the bonnet goes up saves arguments later.</li>
                    <li><strong>2. The fault is diagnosed and authorised.</strong><br>The repairer reports the fault, the provider confirms whether it is covered, and the work is authorised in writing.</li>
                    <li><strong>3. The repair is carried out and settled.</strong><br>Approved repairers are paid directly wherever possible. If you use your own garage, the claims team will tell you what is needed for approval.</li>
                    <li><strong>4. Keep the paperwork.</strong><br>Service invoices, repair invoices and the policy schedule. These are what a claim is decided on, and they are the only thing that ever slows one down.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- What isn't covered -->
<section class="ph-sec">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="ph-eyebrow">Straight answers</div>
                <h2 class="mb-3">What is not covered</h2>
                <p>Every policy of this kind excludes the same categories, and it is better to hear them from us now:</p>
                <ul class="ph-sell-points ph-sell-no">
                    <li>Routine servicing and wear-and-tear items — brake pads and discs, tyres, clutches worn by use, consumables</li>
                    <li>Faults that existed, or were developing, before the policy started</li>
                    <li>Damage from accident, misuse, neglect, overheating or running low on oil</li>
                    <li>Work carried out without prior authorisation from the claims team</li>
                    <li>Consequential loss — a hotel bill, a hire car or lost earnings, beyond the travel benefits the policy states</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="ph-eyebrow">Before you buy</div>
                <h2 class="mb-3">What we confirm in writing</h2>
                <ul class="ph-sell-points ph-sell-yes">
                    <li>The level of cover and how long it runs for</li>
                    <li>Who provides it, and the policy number once it is live</li>
                    <li>The per-claim limit and the total limit for your car</li>
                    <li>What you need to do to keep the cover valid — servicing on time, evidenced</li>
                    <li>Anything the car does not qualify for, before you pay a deposit, not after</li>
                </ul>
                <?php if (defined('DEALER_OFFER_TITLE') && trim((string)DEALER_OFFER_TITLE) !== ''): ?>
                <div class="mt-4 p-3" style="background: var(--ph-paper-2)">
                    <div class="h6 mb-1"><?php echo e(DEALER_OFFER_TITLE); ?></div>
                    <p class="small mb-0"><?php echo e(DEALER_OFFER_DETAIL); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- FAQs -->
<section class="ph-sec ph-sec--paper2" id="warranty-faqs">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="ph-eyebrow">Questions we get asked</div>
                <h2 class="mb-3">Warranty questions, answered</h2>
                <p class="mb-0 opacity-75">If your question is not here, ring us on <a href="tel:<?php echo preg_replace('/\s+/', '', DEALER_PHONE); ?>"><?php echo e(DEALER_PHONE); ?></a> and ask. We would rather answer it before you buy.</p>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="warrantyAccordion">
                    <?php foreach ($faqs as $i => $f): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="wq<?php echo $i; ?>">
                            <button class="accordion-button <?php echo $i === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#wa<?php echo $i; ?>" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="wa<?php echo $i; ?>">
                                <?php echo e($f['q']); ?>
                            </button>
                        </h3>
                        <div id="wa<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" aria-labelledby="wq<?php echo $i; ?>" data-bs-parent="#warrantyAccordion">
                            <div class="accordion-body">
                                <p class="mb-0"><?php echo e($f['a']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="ph-cta-band ph-sell-cta">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="mb-2">Ask what the car you like actually comes with</h2>
                <p class="mb-0">One question, one straight answer, in writing. That is the whole policy.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-secondary btn-lg" href="/contact.php">Ask about cover</a>
            </div>
        </div>
    </div>
</section>
</main>

<?php echo $page_jsonld; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
