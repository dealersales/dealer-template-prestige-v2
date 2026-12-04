<?php
/**
 * {{DEALER_NAME}} - Complaints Policy
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$current_page = 'complaints-policy';
$page_title = 'Complaints Policy | {{DEALER_NAME}}';
$meta_description = '{{DEALER_NAME}} complaints policy. Learn how to make a complaint and how we handle and resolve it.';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="page-main">
<?php render_page_hero('hero-8', 'Complaints Policy', 'How {{DEALER_NAME}} handles complaints'); ?>

<section id="main" class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="h3 mb-4">{{DEALER_NAME}} — Complaints Policy</h2>

                <h3 class="h5 mt-4">1. Purpose</h3>
                <p>{{DEALER_NAME}} is committed to providing high-quality vehicles and customer service. We take all complaints seriously and view them as an opportunity to improve our services. This policy outlines how customers can raise concerns and how we will handle them.</p>

                <h3 class="h5 mt-4">2. How to Make a Complaint</h3>
                <p>You can submit a complaint using any of the following methods:</p>
                <ul>
                    <li><strong>In person:</strong> visit our dealership and speak with a member of staff.</li>
                    <li><strong>By phone:</strong> call us on <a href="tel:{{PHONE_TEL}}">{{PHONE}}</a> during business hours.</li>
                    <li><strong>By email:</strong> send details to <a href="mailto:<?php echo DEALER_EMAIL; ?>"><?php echo DEALER_EMAIL; ?></a>.</li>
                    <li><strong>In writing:</strong> address your complaint to <?php echo DEALER_ADDRESS; ?>.</li>
                </ul>
                <p class="mb-2"><strong>Please include:</strong></p>
                <ul>
                    <li>Your full name and contact details</li>
                    <li>Vehicle details, if applicable</li>
                    <li>A clear description of the issue</li>
                    <li>Any supporting documents or evidence</li>
                </ul>

                <h3 class="h5 mt-4">3. Acknowledgement of Complaints</h3>
                <p>We will acknowledge receipt of your complaint within <strong>3 working days</strong>. This may be by phone, email or letter.</p>

                <h3 class="h5 mt-4">4. Investigation Process</h3>
                <ul>
                    <li>A designated member of staff or management will review your complaint.</li>
                    <li>We may contact you for further information if required.</li>
                    <li>We aim to carry out a fair, thorough and impartial investigation.</li>
                </ul>

                <h3 class="h5 mt-4">5. Response Time</h3>
                <p>We aim to provide a full response within <strong>14 working days</strong> of receiving your complaint. If more time is required, we will explain the reason and provide an updated timescale.</p>

                <h3 class="h5 mt-4">6. Resolution</h3>
                <p>Where a complaint is upheld, we will aim to resolve the issue appropriately. This may include repair or replacement, a refund where applicable, an apology and explanation, or other appropriate remedial action.</p>

                <h3 class="h5 mt-4">7. Escalation</h3>
                <p>If you are not satisfied with our response, you may request that your complaint is escalated to senior management for further review.</p>

                <h3 class="h5 mt-4">8. External Resolution</h3>
                <p>If we are unable to resolve your complaint internally, you may seek independent advice or escalate the matter to relevant external bodies, such as Alternative Dispute Resolution (ADR) providers, Trading Standards, or The Motor Ombudsman where applicable.</p>
                <p>If your complaint relates to a financial product or service such as vehicle finance, you may also have the right to refer your complaint to the Financial Ombudsman Service (FOS). You can do this if you are not satisfied with our final response or if eight weeks have passed since you first raised your complaint.</p>
                <div class="card text-bg-primary mt-3">
                    <div class="card-body">
                        <h4 class="h6 mb-3">Financial Ombudsman Service</h4>
                        <ul class="mb-0">
                            <li class="mb-2"><strong>Website:</strong> <a href="https://www.financial-ombudsman.org.uk" target="_blank" rel="noopener">www.financial-ombudsman.org.uk</a></li>
                            <li class="mb-2"><strong>Telephone:</strong> 0800 023 4567</li>
                            <li class="mb-0"><strong>Email:</strong> <a href="mailto:complaint.info@financial-ombudsman.org.uk">complaint.info@financial-ombudsman.org.uk</a></li>
                        </ul>
                    </div>
                </div>

                <h3 class="h5 mt-4">9. Record Keeping</h3>
                <p>All complaints will be recorded and retained securely for monitoring and improvement purposes, in line with data protection regulations.</p>

                <h3 class="h5 mt-4">10. Continuous Improvement</h3>
                <p>We regularly review complaints to identify trends and improve our services, staff training and customer experience.</p>

                <h3 class="h5 mt-4">11. Contact Details</h3>
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1"><strong>{{DEALER_NAME}}</strong></p>
                        <p class="mb-1"><?php echo DEALER_ADDRESS; ?></p>
                        <p class="mb-1"><strong>Tel:</strong> <a href="tel:{{PHONE_TEL}}">{{PHONE}}</a></p>
                        <p class="mb-0"><strong>Email:</strong> <a href="mailto:<?php echo DEALER_EMAIL; ?>"><?php echo DEALER_EMAIL; ?></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
