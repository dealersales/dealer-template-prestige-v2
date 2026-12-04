<?php
/**
 * {{DEALER_NAME}} - Custom 404 Page
 * Served by Apache via: ErrorDocument 404 /404.php
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

http_response_code(404);
$current_page = 'notfound';
$use_base_href = true;
$page_title = 'Page Not Found';
$meta_description = 'Sorry, that page could not be found. Browse current used car stock at {{DEALER_NAME}} in {{TOWN}}, or get in touch.';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
    <section id="main" class="py-5">
        <div class="container py-4 py-lg-5">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="display-1 fw-bold text-secondary opacity-50">404</div>
                    <h1 class="fs-2 mb-3">Page Not Found</h1>
                    <p class="lead opacity-75 mb-4">The page you're looking for may have been moved, renamed or no longer exists. The good news is there are plenty of quality used cars waiting at our {{TOWN}} showroom.</p>
                    <div class="d-grid d-sm-flex gap-2 justify-content-center mb-5">
                        <a class="btn btn-secondary" href="/stock.php">Browse Current Stock</a>
                        <a class="btn btn-primary" href="/">Back to Home</a>
                        <a class="btn btn-outline-secondary" href="/contact.php">Contact Us</a>
                    </div>
                    <div class="card text-start mx-auto" style="max-width:480px;">
                        <div class="card-body">
                            <div class="h5 mb-3">Looking for something specific?</div>
                            <form class="search-form row g-3" method="get" action="/stock.php">
                                <div class="col-8">
                                    <select class="form-select option-dropdown" name="make">
                                        <option value="">Select a make</option>
                                        <?php foreach (get_unique_makes(fetch_stock()) as $m): ?>
                                        <option value="<?php echo e($m); ?>"><?php echo e($m); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-secondary w-100">Search</button>
                                </div>
                            </form>
                            <p class="small opacity-75 mt-3 mb-0">Or see a full map of the site in our <a class="link-underline-secondary link-offset-3" href="/sitemap.php">sitemap</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>