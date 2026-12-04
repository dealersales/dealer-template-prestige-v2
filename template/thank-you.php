<?php
/**
 * {{DEALER_NAME}} - Enquiry confirmation page
 *
 * Every enquiry form (vehicle enquiries and Contact Us) posts here; this page
 * includes _sendenquiry.php, which forwards the captured data - name, email,
 * phone, message and the stock id for vehicle enquiries - to the Carro
 * lead-tracking webservice - and then shows the confirmation.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$noindex = true;
$current_page = 'thank-you';
$page_title = 'Thank You - Your Enquiry Has Been Sent';
$meta_description = 'Thank you for contacting {{DEALER_NAME}} in {{TOWN}}, {{REGION}}. Your enquiry has been received and our team will be in touch shortly.';

// Outcome of the submission: null = nothing submitted, true = sent, false = failed.
$enquirySent = null;
$enquiryName = '';
$enquiryForm = '';
$enquiryStid = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // _sendenquiry.php reads these two values from the $config array (the other
    // Carro sites define it in their config.php; {{DEALER_NAME}} uses constants instead).
    $config = [
        'dealer'  => ['did' => CARRO_DEALER_ID],
        'contact' => ['enquiryemail' => DEALER_EMAIL],
    ];

    // The lead-tracking webservice looks for name/email/phone, while our forms
    // post Name / Email / "Phone Number". Add the webservice's own field names
    // alongside the submitted ones so nothing is lost either way.
    $_POST['name']    = trim((string)($_POST['name'] ?? ($_POST['Name'] ?? '')));
    $_POST['email']   = trim(str_replace(["\r", "\n"], '', (string)($_POST['email'] ?? ($_POST['Email'] ?? ''))));
    $_POST['phone']   = trim((string)($_POST['phone'] ?? ($_POST['Phone_Number'] ?? ($_POST['Phone'] ?? ''))));
    $_POST['message'] = trim((string)($_POST['message'] ?? ($_POST['Message'] ?? '')));
    if (!isset($_POST['reg'])) {
        $_POST['reg'] = trim((string)($_POST['regno'] ?? ''));
    }

    // The reviews page asks for a star rating and the car bought as separate
    // fields. Fold them into the message so nothing is lost on the way to the
    // webservice, which only carries name/email/phone/message.
    if (strtolower((string)($_POST['form'] ?? '')) === 'review') {
        $dsc_rating = trim((string)($_POST['Rating'] ?? ''));
        $dsc_vehicle = trim((string)($_POST['Vehicle'] ?? ''));
        $dsc_prefix = '';
        if ($dsc_rating !== '') $dsc_prefix .= 'Rating: ' . $dsc_rating . " / 5\n";
        if ($dsc_vehicle !== '') $dsc_prefix .= 'Car bought: ' . $dsc_vehicle . "\n";
        if ($dsc_prefix !== '') $_POST['message'] = $dsc_prefix . "\n" . $_POST['message'];
    }

    require __DIR__ . '/_sendenquiry.php';

    // _sendenquiry.php leaves the webservice reply in $sendenq:
    // {"code":0,"message":"OK"} means the lead was accepted.
    $reply = json_decode(trim((string)($sendenq['filecontent'] ?? '')), true);
    $enquirySent = (($sendenq['err'] ?? '') === '') && is_array($reply) && (int)($reply['code'] ?? -1) === 0;
    $enquiryName = (string)($_POST['name'] ?? '');
    $enquiryForm = strtolower((string)($_POST['form'] ?? ''));
    $enquiryStid = (string)($_POST['stid'] ?? '');
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
    <section id="main" class="py-4 py-lg-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center border rounded p-4 p-lg-5">
                        <?php if ($enquirySent === false): ?>
                        <div class="display-5 fw-bold text-secondary mb-3"><i class="fa-solid fa-circle-exclamation"></i></div>
                        <h1 class="fs-2 mb-3">Sorry, something went wrong</h1>
                        <p class="lead opacity-75 mb-4">Your enquiry wasn't sent. Please call us on <a href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><?php echo e(DEALER_PHONE); ?></a> or try the form again.</p>
                        <div class="d-grid d-sm-flex gap-2 justify-content-center">
                            <a class="btn btn-secondary" href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><i class="fa-solid fa-phone me-2"></i><?php echo e(DEALER_PHONE); ?></a>
                            <a class="btn btn-primary-l" href="/contact.php">Back to Contact Us</a>
                        </div>
                        <?php elseif ($enquirySent === true): ?>
                        <div class="display-5 fw-bold text-secondary mb-3"><i class="fa-solid fa-circle-check"></i></div>
                        <h1 class="fs-2 mb-3">Thank you<?php echo $enquiryName !== '' ? ', ' . e($enquiryName) : ''; ?></h1>
                        <p class="lead opacity-75 mb-2">Your enquiry has been sent and one of our team will get back to you shortly.</p>
                        <?php if ($enquiryForm === 'vehicle'): ?>
                        <p class="opacity-75 mb-2">We have your details for this vehicle<?php echo $enquiryStid !== '' ? ' - stock ref <strong>' . e($enquiryStid) . '</strong>' : ''; ?>.</p>
                        <?php elseif ($enquiryForm === 'review'): ?>
                        <p class="opacity-75 mb-2">Your review has come through to us. Thank you for taking the time.</p>
                        <p class="opacity-75 mb-4">Part of what makes a visit easier for the next customer is knowing how yours went, so if you have a moment, leaving it on Google as well helps people find us.</p>
                        <?php endif; ?>
                        <p class="opacity-75 mb-4">Need an answer sooner? Call the showroom on <a href="tel:<?php echo e(DEALER_PHONE_TEL); ?>"><?php echo e(DEALER_PHONE); ?></a>.</p>
                        <div class="d-grid d-sm-flex gap-2 justify-content-center">
                            <a class="btn btn-secondary" href="/stock.php"><i class="fa-solid fa-car me-2"></i>Browse Our Stock</a>
                            <a class="btn btn-primary-l" href="/contact.php">Contact Us</a>
                        </div>
                        <?php else: ?>
                        <div class="display-5 fw-bold text-secondary mb-3"><i class="fa-solid fa-circle-check"></i></div>
                        <h1 class="fs-2 mb-3">Thank you</h1>
                        <p class="lead opacity-75 mb-4">If you have just submitted an enquiry, we have received it and will be in touch shortly.</p>
                        <div class="d-grid d-sm-flex gap-2 justify-content-center">
                            <a class="btn btn-secondary" href="/stock.php"><i class="fa-solid fa-car me-2"></i>Browse Our Stock</a>
                            <a class="btn btn-primary-l" href="/contact.php">Contact Us</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
