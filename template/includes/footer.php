<?php
/**
 * {{DEALER_NAME}} - Footer Include
 * Prestige skin: dark editorial footer, honest empty states for anything the
 * dealer has not confirmed (finance block, social icons, travel times).
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

// Simple open/closed calculation
$now = new DateTime('now', new DateTimeZone('Europe/London'));
$dow = (int)$now->format('N'); // 1=Mon .. 7=Sun
$t = (int)$now->format('G') * 60 + (int)$now->format('i');
$hours = dealer_hours_minutes();
$is_open = (defined('DEALER_FORCE_OPEN') && DEALER_FORCE_OPEN)
    ? true
    : (isset($hours[$dow]) && $t >= $hours[$dow][0] && $t < $hours[$dow][1]);
?>
<footer id="footer" class="ph-footer">
    <div class="container">
        <div class="row g-4 g-lg-5 pb-4 pb-lg-5">
            <div class="col-12 col-lg-5">
                <a class="logo mb-3 d-inline-block" rel="home" href="/" aria-label="{{DEALER_NAME}} home">
                    <?php $dsc_footer_logo = is_file(__DIR__ . '/../assets/logo-light.png') ? '/assets/logo-light.png' : '/assets/logo.png'; ?>
                    <img src="<?php echo $dsc_footer_logo; ?>" alt="{{DEALER_NAME}}" title="{{DEALER_NAME}}" width="400" height="120">
                </a>
                <p class="mb-4" style="max-width:22rem"><?php echo (defined('DEALER_TAGLINE') && trim((string)DEALER_TAGLINE) !== '') ? e(DEALER_TAGLINE) : 'Hand-picked used cars, prepared and inspected, sold by people who answer the phone.'; ?></p>
                <div class="d-flex flex-column gap-2">
                    <a href="tel:{{PHONE_TEL}}"><i class="fa-solid fa-fw fa-phone me-2" style="color:var(--ph-brass-lt)"></i>{{PHONE}}</a>
                    <a href="mailto:<?php echo DEALER_EMAIL; ?>"><i class="fa-solid fa-fw fa-envelope me-2" style="color:var(--ph-brass-lt)"></i><?php echo DEALER_EMAIL; ?></a>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener"><i class="fa-solid fa-fw fa-location-dot me-2" style="color:var(--ph-brass-lt)"></i>{{ADDRESS}}</a>
                </div>
                <?php $footer_socials = dsc_social_links_html(); if ($footer_socials !== ''): ?>
                <div class="social mt-4"><?php echo $footer_socials; ?></div>
                <?php endif; ?>
            </div>

            <div class="col-6 col-lg-3">
                <div class="ph-f-title">Explore</div>
                <ul>
                    <li><a href="/stock.php">Cars for Sale</a></li>
                    <?php if (FINANCE_ENABLED): ?><li><a href="/finance.php">Finance</a></li><?php endif; ?>
                    <li><a href="/warranty.php">Warranty</a></li>
                    <li><a href="/sell-your-car.php">Sell Your Car</a></li>
                    <li><a href="/buyers-guide.php">Buyers Guide</a></li>
                    <li><a href="/reviews.php">Reviews</a></li>
                    <li><a href="/faq.php">FAQ</a></li>
                    <li><a href="/contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <div class="ph-f-title">Opening Hours</div>
                <?php if ($is_open): ?>
                <div class="ph-badge-open mb-3"><span class="d"></span>Open now</div>
                <?php else: ?>
                <div class="ph-badge-open is-closed mb-3"><span class="d"></span>Closed now</div>
                <?php endif; ?>
                <ul class="ph-hours" style="color:rgba(255,255,255,.7)">
                    <?php render_hours_rows('li'); ?>
                </ul>
                <p class="small mt-3 mb-0" style="color:rgba(255,255,255,.45)">Viewing by appointment is always welcome &mdash; call ahead and we will have the car ready.</p>
            </div>

        </div>

        <?php
        // Manufacturer index: internal links to the make-filtered stock search.
        $footer_makes = get_make_counts(fetch_stock());
        if ($footer_makes):
        ?>
        <div id="footer-makes" class="border-top py-4 d-print-none">
            <div class="row g-0">
                <div class="col-12">
                    <div class="ph-f-title mb-3">Makes in stock</div>
                    <ul class="list-unstyled row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 mb-0">
                        <?php foreach ($footer_makes as $fm): ?>
                        <li class="col">
                            <a class="d-flex align-items-center gap-2" href="/stock.php?make=<?php echo urlencode($fm['make']); ?>">
                                <span class="make-count"><?php echo (int)$fm['count']; ?></span>
                                <span class="small make-name"><?php
                                    echo (int)$fm['count'] === 1
                                        ? e(display_make($fm['make']))
                                        : e(make_plural_label($fm['make']));
                                ?> for Sale</span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="ph-legal py-4">
            <p class="mb-2">
                <span>{{DEALER_NAME}}</span>
                <?php if (DEALER_FCA): ?><span><text class="mx-2">|</text>FCA No. <?php echo DEALER_FCA; ?></span><?php endif; ?>
                <?php if (defined('DEALER_ICO') && DEALER_ICO): ?><span><text class="mx-2">|</text>ICO No. <?php echo DEALER_ICO; ?></span><?php endif; ?>
                <?php if (DEALER_COMPANY_NO): ?><?php if (DEALER_COMPANY_NAME): ?><span><text class="mx-2">|</text><?php echo DEALER_COMPANY_NAME; ?></span><?php endif; ?><span><text class="mx-2">|</text>Registered in England &amp; Wales No. <?php echo DEALER_COMPANY_NO; ?></span><?php endif; ?>
            </p>
            <?php if (FINANCE_ENABLED): ?>
            <p class="mb-2"><?php echo DEALER_COMPANY_NAME; ?> is authorised and regulated by the Financial Conduct Authority for consumer credit activities. Our firm reference number is <?php echo DEALER_FCA; ?> &mdash; you can check this on the Financial Services Register at www.fca.org.uk/register. We act as a credit broker, not a lender, and introduce customers to a limited number of lenders to provide finance options including Hire Purchase (HP) and Personal Contract Purchase (PCP). We do not offer independent financial advice. We may receive a commission from the lender for introducing you to them, which may be a fixed fee or a percentage of the amount borrowed and may influence the interest rate or other terms offered to you. You will be told the amount of commission we receive before you enter into the agreement, where required. Finance is subject to status and affordability. Applicants must be aged 18 or over and a UK resident. Guarantees and indemnities may be required. Terms and conditions apply.</p>
            <?php endif; ?>
            <p class="mb-0">
                <a href="/faq.php">FAQ</a>
                <text class="mx-2">|</text>
                <a href="/buyers-guide.php">Buyers Guide</a>
                <text class="mx-2">|</text>
                <a href="/privacy.php">Privacy Policy</a>
                <text class="mx-2">|</text>
                <a href="/complaints-policy.php">Complaints Policy</a>
                <text class="mx-2">|</text>
                <a id="show-cookie-popup" class="cursor-pointer" aria-label="Open Cookie Preferences">Cookie Preferences</a>
            </p>
        </div>

        <div class="ph-bar-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div>&copy; <?php echo date('Y'); ?> {{DEALER_NAME}}. All rights reserved.</div>
            <div><?php echo dsc_credits_html(); ?></div>
        </div>
    </div>
</footer>

<div id="fixed-btns" class="position-fixed mt-5 d-none d-xl-flex flex-column align-items-center top-50 end-0 gap-2 p-1 px-2 border border-end-0 fw-bold">
    <a id="scroll-to-top" role="button" class="btn btn-icon btn-sm no-gradient text-inherit d-none d-lg-inline-block" data-bs-toggle="tooltip" data-bs-placement="left" title="Jump to top"><i class="fa-solid fa-angle-up fa-xl"></i></a>
    <a class="vstack align-items-center text-decoration-none" title="Find Us" href="/contact.php#map">
        <span class="btn btn-icon btn-sm btn-secondary"><i class="fa-solid fa-location-dot"></i></span>
        <div class="small">Find Us</div>
    </a>
    <a role="button" data-bs-toggle="offcanvas" href="#offcanvasSearch" aria-controls="offcanvasSearch" class="vstack align-items-center text-decoration-none" title="Search our stock">
        <span class="btn btn-icon btn-sm btn-primary"><i class="fa-solid fa-search"></i></span>
        <div class="small">Search</div>
    </a>
    <a target="_blank" itemprop="sameAs" rel="me noopener" href="https://wa.me/{{WHATSAPP}}" class="vstack align-items-center text-decoration-none" title="Chat with {{DEALER_NAME}} via WhatsApp">
        <span class="btn btn-icon btn-sm btn-whatsapp"><i class="fa-brands fa-whatsapp"></i></span>
        <div class="small">Chat</div>
    </a>
</div>

<div id="fixed-mobile-btns" class="sticky-bottom justify-content-evenly d-xl-none bottom-0 start-0 d-flex w-100 border-top py-2 z-index-10">
    <a href="/stock.php" data-jump-filters title="Filter our stock by make, model and price" class="text-center px-2 py-1 col lh-1">
        <i class="fa-solid fa-filter d-block fa-sm lh-1 mb-1"></i>
        <small class="lh-1 opacity-75">Filter Results</small>
    </a>
    <?php if (FINANCE_ENABLED): ?>
    <a href="/finance.php" title="Adjust your finance" class="text-center px-2 py-1 border-start col lh-1">
        <i class="fa-solid fa-calculator d-block fa-sm lh-1 mb-1"></i>
        <small class="lh-1 opacity-75">Adjust Finance</small>
    </a>
    <?php endif; ?>
    <a href="tel:{{PHONE_TEL}}" title="Call {{DEALER_NAME}}" class="text-center px-2 py-1 border-start col lh-1">
        <i class="fa-solid fa-phone d-block fa-sm lh-1 mb-1"></i>
        <small class="lh-1 opacity-75">Call Us</small>
    </a>
</div>

<div id="cookie-consent-banner" class="d-print-none card shadow m-1 p-3 position-fixed bottom-0 start-0" role="alert">
    <div class="h5">Cookie settings</div>
    <p>This website uses cookies to ensure you get the best experience on our website.<br><a href="/privacy.php">Learn More.</a></p>
    <div class="d-grid gap-2 d-flex flex-column flex-sm-row mb-2">
        <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#cookieModal"><i class="fa-solid fa-sliders me-1"></i>Cookie Preferences</button>
        <button id="accept-all-cookies" class="cookie-consent-button btn btn-sm btn-secondary">Accept All</button>
    </div>
</div>

<div class="modal fade" id="cookieModal" tabindex="-1" aria-labelledby="cookieModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title fs-5" id="cookieModalLabel">Cookie Preferences</div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Cookies are small data files that websites store on your device (computer, phone, tablet) when you visit them. They act like tiny pieces of information websites remember about you. Here are some key things to know about cookies:</p>
                <ul>
                    <li>They make websites work better: Cookies can help websites remember things you've done on previous visits.</li>
                    <li>They personalise your experience: Cookies can be used to show you content relevant to your interests and browsing habits.</li>
                    <li>They provide website analytics: Websites can use cookies to understand how your site visitors behave, helping them improve your experience.</li>
                </ul>
                <div class="h6">It's important to note:</div>
                <p>Cookies typically don't store personal information that identifies you directly (like your name or email address).</p>
                <div class="cookie-consent-options d-grid gap-lg-4 gap-2 d-md-flex mb-2">
                    <label class="fs-5" for="consent-necessary"><input id="consent-necessary" type="checkbox" value="Necessary" checked disabled class="me-2 form-check-input">Necessary</label>
                    <label class="fs-5" for="consent-analytics"><input id="consent-analytics" type="checkbox" value="Analytics" class="me-2 form-check-input">Analytics</label>
                    <label class="fs-5" for="consent-preferences"><input id="consent-preferences" type="checkbox" value="Preferences" class="me-2 form-check-input">Preferences</label>
                    <label class="fs-5" for="consent-marketing"><input id="consent-marketing" type="checkbox" value="Marketing" class="me-2 form-check-input">Marketing</label>
                </div>
            </div>
            <div class="modal-footer">
                <button id="reject-all-cookies" class="cookie-consent-button btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Reject All</button>
                <button id="accept-some-cookies" class="cookie-consent-button btn btn-sm btn-secondary" data-bs-dismiss="modal">Accept Selection</button>
            </div>
        </div>
    </div>
</div>

<script src="/assets/vendor/bootstrap.bundle.min.js<?php echo asset_version('assets/vendor/bootstrap.bundle.min.js'); ?>"></script>
<?php if (!empty($use_swiper)): ?>
<script src="/assets/vendor/swiper-bundle.min.js<?php echo asset_version('assets/vendor/swiper-bundle.min.js'); ?>"></script>
<?php endif; ?>
<script src="/assets/vendor/lazyload.min.js<?php echo asset_version('assets/vendor/lazyload.min.js'); ?>"></script>

<script src="/js/site.js<?php echo asset_version('js/site.js'); ?>"></script>

</body>
</html>
