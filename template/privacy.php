<?php
/**
 * {{DEALER_NAME}} - Privacy Policy
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'privacy';
$page_title = 'Privacy Policy | {{DEALER_NAME}}';
$meta_description = 'Privacy policy for {{DEALER_NAME}}, explaining how we collect, use and protect your personal information.';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-2', 'Privacy Policy', 'How {{DEALER_NAME}} collects and uses your personal information'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p class="lead">{{DEALER_NAME}} takes your privacy seriously. This Privacy Policy explains how we collect, use, share and protect your personal information when you use our website or contact us.</p>

                <h2 class="h3 mt-4">Who We Are</h2>
                <p>{{DEALER_NAME}} is the data controller for the personal information described in this policy. Our registered address is <?php echo DEALER_ADDRESS; ?>.<?php
                $dsc_credentials = array();
                if (DEALER_COMPANY_NO) $dsc_credentials[] = 'our company number is ' . DEALER_COMPANY_NO;
                if (defined('DEALER_ICO') && DEALER_ICO) $dsc_credentials[] = 'our ICO registration number is ' . DEALER_ICO;
                if (DEALER_FCA) $dsc_credentials[] = 'our FCA reference is ' . DEALER_FCA;
                if ($dsc_credentials) echo ' ' . ucfirst(implode(', ', $dsc_credentials)) . '.';
                ?></p>

                <h2 class="h3 mt-4">Information We Collect</h2>
                <ul>
                    <li>Name and contact details, including address, email address and phone number</li>
                    <li>Vehicle details and registration number</li>
                    <li>Information you include in an enquiry, valuation request or finance application</li>
                    <li>Financial information where needed to process a finance application</li>
                    <li>Technical information such as your IP address, browser type and pages visited</li>
                    <li>Cookie and analytics data, where you have consented</li>
                </ul>

                <h2 class="h3 mt-4">How We Use Your Information</h2>
                <p>We use your personal information to:</p>
                <ul>
                    <li>Respond to enquiries and provide quotes or valuations</li>
                    <li>Process vehicle sales, part exchanges and finance applications</li>
                    <li>Arrange servicing, MOT work and warranty claims</li>
                    <li>Contact you about vehicles or services you have asked about</li>
                    <li>Comply with legal, regulatory and accounting obligations</li>
                    <li>Improve our website and services, where you have consented to analytics</li>
                </ul>

                <h2 class="h3 mt-4">Lawful Basis</h2>
                <p>We rely on the following lawful bases: performance of a contract or steps taken before entering a contract; compliance with legal obligations; our legitimate interests in running and improving our business; and consent where required, including for optional cookies and marketing.</p>

                <h2 class="h3 mt-4">Sharing Your Information</h2>
                <p>We may share information with finance providers, warranty providers, service and MOT partners, our stock and enquiry software providers, professional advisers, and regulators or law enforcement where required. We do not sell your personal information.</p>

                <h2 class="h3 mt-4">Retention</h2>
                <p>We keep personal information only for as long as necessary for the purpose it was collected, including any legal, accounting or regulatory retention requirements. Enquiry records are normally kept for a reasonable period so we can deal with follow-up questions.</p>

                <h2 class="h3 mt-4">Cookies</h2>
                <p>We use necessary cookies to make the website work and, with your consent, analytics and preference cookies. You can manage your choices using the Cookie Preferences link in the footer or your browser settings. Blocking some cookies may affect how the website works.</p>

                <h2 class="h3 mt-4">Your Rights</h2>
                <p>You have the right to access your personal information, request correction of inaccurate information, request deletion, object to processing, request restriction, and request portability where applicable. Where processing is based on consent, you can withdraw consent at any time.</p>
                <p>To exercise your rights, contact us at <a href="mailto:<?php echo DEALER_EMAIL; ?>"><?php echo DEALER_EMAIL; ?></a> or call <a href="tel:{{PHONE_TEL}}">{{PHONE}}</a>. You also have the right to complain to the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a>.</p>

                <h2 class="h3 mt-4">Security</h2>
                <p>We use appropriate technical and organisational measures to protect your personal information against unauthorised access, alteration, disclosure or destruction. No method of transmission over the internet is completely secure, but we take reasonable steps to protect your data.</p>

                <h2 class="h3 mt-4">Contact Us</h2>
                <p>If you have any questions about this Privacy Policy or how we handle your data, please contact us:</p>
                <p class="mb-1"><strong>{{DEALER_NAME}}</strong></p>
                <p class="mb-1"><?php echo DEALER_ADDRESS; ?></p>
                <p class="mb-1">Telephone: <a href="tel:{{PHONE_TEL}}">{{PHONE}}</a></p>
                <p class="mb-0">Email: <a href="mailto:<?php echo DEALER_EMAIL; ?>"><?php echo DEALER_EMAIL; ?></a></p>

                <p class="text-muted mt-4"><small>Last updated: October 2026</small></p>
            </div>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
