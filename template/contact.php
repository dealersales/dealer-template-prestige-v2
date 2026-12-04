<?php
/**
 * {{DEALER_NAME}} - Contact Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'contact';
$page_title = 'Contact {{DEALER_NAME}} in {{TOWN}}';
$meta_description = 'Contact {{DEALER_NAME}} in {{TOWN}}. Call {{PHONE}} or visit {{ADDRESS}}.';
$sent = handle_enquiry();
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-6', 'Contact Us', '{{DEALER_NAME}} in {{TOWN}}, {{REGION}}'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-5 col-xl-4">
                <?php render_aside(); ?>
            </div>
            <div class="col-lg-7">
                <?php if ($sent === true): ?>
                <div class="alert alert-success">Thank you, your message has been sent. We will get back to you shortly.</div>
                <?php elseif ($sent === false): ?>
                <div class="alert alert-danger">Sorry, something went wrong. Please call us on {{PHONE}}.</div>
                <?php endif; ?>
                <form method="post" action="/thank-you.php">
                    <input type="hidden" name="form" value="contact">
                    <input type="hidden" name="page_url" value="/contact.php">
                    <input type="hidden" name="Subject" value="General Enquiry">
                    <div class="card">
                        <div class="card-body">
                            <div class="vstack gap-3">
                                <fieldset>
                                    <legend>Contact {{DEALER_NAME}}</legend>
                                    <div class="row g-3">
                                        <div class="col-12"><label class="form-label">Full Name *</label><input type="text" name="Name" class="form-control" required></div>
                                        <div class="col-md-6"><label class="form-label">Email Address *</label><input type="email" name="Email" class="form-control" required></div>
                                        <div class="col-md-6"><label class="form-label">Phone Number *</label><input type="text" name="Phone Number" class="form-control" required></div>
                                        <div class="col-12"><label class="form-label">Message</label><textarea class="form-control" name="Message" rows="4" placeholder="Please enter a message here"></textarea></div>
                                    </div>
                                </fieldset>
                                <?php render_consent_checkbox(); ?>
                                <div class="d-flex align-items-center gap-3">
                                    <small class="text-danger ms-auto fw-bold"><i>* required fields</i></small>
                                    <button type="submit" class="btn btn-secondary">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="map" class="pb-4 pb-lg-5">
    <div class="container">
        <h2 class="mb-3">Find the showroom</h2>
        <?php $dsc_map = '/assets/map-' . slugify(DEALER_TOWN) . '.jpg'; ?>
        <div class="map" style="min-height:380px">
            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener">
                <?php if (is_file(__DIR__ . $dsc_map)): ?>
                <img src="<?php echo e($dsc_map); ?>" alt="Map showing {{DEALER_NAME}} on {{STREET}}, {{AREA}}, {{TOWN}}" style="width:100%;height:100%;min-height:380px;object-fit:cover;display:block">
                <?php else: ?>
                <span style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:380px;border:1px solid #e3ded4;background:#faf7f2;text-align:center;padding:2rem;">
                    <i class="fa-solid fa-location-dot" style="font-size:2rem;color:#a8874f;margin-bottom:.75rem;"></i>
                    <strong style="display:block;margin-bottom:.25rem;">Find us on Google Maps</strong>
                    <span style="font-size:.9rem;">{{ADDRESS}}</span>
                </span>
                <?php endif; ?>
            </a>
        </div>
        <p class="small mt-3 mb-0"><i class="fa-solid fa-location-dot me-2" style="color:var(--ph-brass)"></i>{{ADDRESS}} &middot; <a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode(DEALER_ADDRESS); ?>" target="_blank" rel="noopener">Get directions</a></p>
    </div>
</section>


<?php include __DIR__ . '/includes/footer.php'; ?>
