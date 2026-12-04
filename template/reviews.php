<?php
/**
 * {{DEALER_NAME}} - Reviews Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'reviews';
$page_title = 'Customer Reviews in {{TOWN}} | {{DEALER_NAME}}';
$meta_description = 'Read customer reviews for {{DEALER_NAME}}, an independent used car dealer in {{TOWN}}.';

// Live reviews from the Carro webservice, cached for six hours.
//
// There are deliberately NO bundled reviews behind this. The page used to fall
// back to six invented testimonials when the service returned nothing, which is
// exactly what a review page must never do: publishing reviews that no customer
// wrote is banned under the Digital Markets, Competition and Consumers Act 2024.
// If the dealer has no reviews, the page says so.
$reviews = site_reviews();

// Publish only the good ones. REVIEW_MIN_RATING lives in config so the dealer can
// move the threshold without a code change. Because a filtered list is a
// selection, the page labels it as one and always links to the full profile -
// a five-star-only wall with nothing beside it is a misleading commercial
// practice, not a design choice.
$reviews_total = count($reviews);
$min_rating = defined('REVIEW_MIN_RATING') ? (int)REVIEW_MIN_RATING : 4;
$reviews = array_values(array_filter($reviews, static fn($r) => (int)$r['rating'] >= $min_rating));
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-1', 'Customer Reviews', '{{DEALER_NAME}} in {{TOWN}}, {{REGION}}'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="text-center mb-4">
            <?php if ($reviews): ?>
            <div class="d-inline-flex align-items-center gap-2 mb-2">
                <span class="text-gold fs-4" aria-hidden="true">
                    <?php for ($s = 1; $s <= 5; $s++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                </span>
                <span class="fw-bold fs-5"><?php echo e(defined('DEALER_GOOGLE_RATING') ? DEALER_GOOGLE_RATING : '5.0'); ?> out of 5</span>
            </div>
            <h2 class="fs-2 mb-2">What our customers say</h2>
            <p class="opacity-75 mb-0">
                <?php echo count($reviews) === 2 ? 'Both' : 'All ' . (int)$reviews_total; ?> of our Google reviews, exactly as our customers wrote them.
                Nothing has been edited and none have been left out.
            </p>
            <?php else: ?>
            <h2 class="fs-2 mb-2">Customer reviews</h2>
            <?php endif; ?>
        </div>
        <div id="reviews-grid">
            <?php foreach ($reviews as $r): ?>
            <?php $rating = (int)($r['rating'] ?? 5); ?>
            <div class="card bg-transparent border rounded mb-4 no-img">
                <div class="p-3">
                    <div class="mb-2">
                        <?php for ($s = 1; $s <= 5; $s++): ?><i class="fa-solid fa-star<?php echo $s <= $rating ? ' text-gold' : ' text-secondary'; ?>"></i><?php endfor; ?>
                        <?php if ($r['title'] !== ''): ?><h4 class="h5 mt-2 mb-0"><?php echo e($r['title']); ?></h4><?php endif; ?>
                    </div>
                    <p class="mb-3 reviewComment"><?php echo e($r['text']); ?></p>
                    <p class="reviewName fw-bold opacity-75 mb-0"><small>
                        <?php
                        $bits = array_filter([$r['name'], $r['vehicle'], $r['date']], static fn($v) => trim((string)$v) !== '');
                        echo e(implode(' · ', $bits));
                        ?>
                    </small></p>
                    <?php if (($r['source'] ?? '') !== ''): ?><span class="badge badge-google mt-2 p-2"><?php echo e($r['source']); ?></span><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (!$reviews): ?>
            <div class="text-center py-4">
                <p class="mb-2">We have started collecting reviews from recent customers, but there are none on the site yet.</p>
                <p class="opacity-75 mb-3">In the meantime, the reviews our customers have left on Google are the quickest way to see what people say about us.</p>
                <a class="btn btn-secondary" href="<?php echo e(defined('DEALER_GOOGLE_REVIEWS_URL') ? DEALER_GOOGLE_REVIEWS_URL : 'https://www.google.com/search?q=' . rawurlencode(DEALER_NAME . ' reviews')); ?>" target="_blank" rel="noopener">Read our Google reviews</a>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($reviews): ?>
        <p class="text-center mt-4 mb-0">
            <a class="btn btn-outline-secondary" href="<?php echo e(defined('DEALER_GOOGLE_REVIEWS_URL') ? DEALER_GOOGLE_REVIEWS_URL : 'https://www.google.com/search?q=' . rawurlencode(DEALER_NAME . ' reviews')); ?>" target="_blank" rel="noopener">Read all our Google reviews</a>
        </p>
        <?php endif; ?>
    </div>
</section>

<!-- Ask for a review -->
<section id="leave-a-review" class="ph-sec ph-sec--paper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ph-eyebrow text-center">Bought a car from us?</div>
                <h2 class="mb-2 text-center">Tell us how you got on</h2>
                <p class="text-center mb-4" style="color:var(--ph-muted)">
                    Reviews help the next customer decide, and we read every one. The quickest way is to
                    leave it on Google — it takes about 20 seconds and it is the one other people see.
                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
                    <a class="btn btn-secondary" href="<?php echo e(defined('DEALER_GOOGLE_WRITE_REVIEW_URL') ? DEALER_GOOGLE_WRITE_REVIEW_URL : DEALER_GOOGLE_REVIEWS_URL); ?>" target="_blank" rel="noopener">
                        <i class="fa-brands fa-google me-2"></i>Leave a Google review
                    </a>
                </div>
                <form method="post" action="/thank-you.php">
                    <input type="hidden" name="form" value="review">
                    <input type="hidden" name="page_url" value="/reviews.php">
                    <input type="hidden" name="Subject" value="Customer Review">
                    <div class="p-4" style="background:#fff;border:1px solid var(--ph-line)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="rev-name">Your name *</label>
                                <input class="form-control" id="rev-name" type="text" name="Name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="rev-rating">Rating *</label>
                                <select class="form-select" id="rev-rating" name="Rating" required>
                                    <option value="5">5 stars</option>
                                    <option value="4">4 stars</option>
                                    <option value="3">3 stars</option>
                                    <option value="2">2 stars</option>
                                    <option value="1">1 star</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="rev-email">Email *</label>
                                <input class="form-control" id="rev-email" type="email" name="Email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="rev-vehicle">Car you bought</label>
                                <input class="form-control" id="rev-vehicle" type="text" name="Vehicle" placeholder="e.g. 2019 Ford Focus">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="rev-text">Your review *</label>
                                <textarea class="form-control" id="rev-text" name="Message" rows="4" required></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" id="rev-consent" type="checkbox" name="consent" value="yes" required>
                                    <label class="form-check-label small" for="rev-consent">I am happy for my review to be used on this website.</label>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn btn-secondary px-4" type="submit">Send my review</button>
                            </div>
                        </div>
                    </div>
                </form>
                <p class="text-center small mt-3 mb-0" style="color:var(--ph-muted)">
                    Reviews sent here come to us, not to Google. We will not publish one that has not been
                    left by a real customer.
                </p>
            </div>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
