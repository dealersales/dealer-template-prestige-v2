

<style>
    .finance-apply__card {
        background: #ffffff;
        border-radius: 12px;
        padding: 32px 28px;
        max-width: 960px;
        margin: 0 auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
        color: #1a1a1a;
    }
    .finance-apply__card h2 { color: #111111; }
    .finance-apply__card .lead { color: #555555; }
    .finance-apply__card #cwdiv { width: 100%; background: #ffffff; }
    .finance-apply__card #cwdiv iframe {
        display: block;
        width: 100% !important;
        border: 0;
    }
</style>

<!-- Finance Application -->
<section class="py-5 my-5">
    <div class="container">
        <div class="finance-apply__card">
            <div class="text-center mb-4">
                <h2 class="mb-3">Apply For Finance</h2>
                <p class="lead mb-0">
                    Complete the secure application below to see what you could borrow and
                    what monthly payments could look like. It takes only a couple of minutes
                    and does not affect your credit score.
                </p>
            </div>

            <!-- Codeweavers form is injected here via JavaScript -->
            <div class="cw-form-wrapper d-flex justify-content-center">
                <div id="cwdiv"></div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript" src="https://plugins.codeweavers.app/scripts/v1/platform/universal-form"></script>

<script type="text/javascript">
    window.onload = () => {
        codeweavers.forms.main({
            //= The following properties are required.
            pluginContentDivId: 'cwdiv',
            apiKey: '<?php echo e(CODEWEAVERS_KEY); ?>',
            quoteReference: '',
            proposalEntityType: 'Private individual',
            formType: 'CustomerFinanceApplication',

            //= The following properties are optional.
            hideAcceptedPrivacyPolicy: false,
            developerMode: false,
            disableAnalytics: false,
            onDomainEvent: (name, data) => {
                //= This callback is invoked each time an event occurs.
            },
            onUserEvent: (name, data) => {
                //= This callback is invoked each time an event occurs.
            },
            utmParameters: {
                utmCampaign: 'none',
                utmContent: 'none',
                utmMedium: 'none',
                utmSource: 'none', //= optionally, include 'in store' or 'online' to show a different icon in our Showroom and Lender Decision applications
                utmTerm: '36'
            }
        });
    };
</script>
