<?php
/**
 * Codeweavers finance calculator embed.
 * The including page must set $codeweavers = ['regno', 'price', 'mileage', 'regdate'].
 */
if (!function_exists('cw_str')) {
    function cw_str($value) {
        return json_encode((string)$value, JSON_UNESCAPED_SLASHES);
    }
}
$cw_regno = trim((string)($codeweavers['regno'] ?? ''));
$cw_price = (float)($codeweavers['price'] ?? 0);
$cw_mileage = (int)($codeweavers['mileage'] ?? 0);
$cw_regdate = trim((string)($codeweavers['regdate'] ?? ''));
$cw_back = site_base_url();
?>
<div id="financeapply">
    <?php /* The CodeWeavers widget stays blank until cookies are enabled - show a
             readable stand-in rather than a 1,400px empty box. js/site.js hides
             this as soon as the plugin actually paints. */ ?>
    <div id="cw-placeholder" class="border rounded p-4 my-4 text-center">
        <p class="fw-bold mb-2">Your finance quote loads here</p>
        <p class="opacity-75 small mb-3">It needs cookies enabled to fetch your monthly payments. Enable them and the calculator appears straight away &mdash; nothing is shared until you apply.</p>
        <button type="button" class="btn btn-secondary" id="cw-enable-cookies">Enable cookies</button>
    </div>
    <div id="codeweaversplugin" align="center"></div>
    <script>
    window.addEventListener('load', function () {
        if (typeof codeweavers === 'undefined' || !codeweavers.main) return;
        var vehicle = {
            identifierType: 'VRM',
            identifier: <?php echo cw_str($cw_regno); ?>,
            type: 'CAR',
            isNew: false,
            cashPrice: <?php echo $cw_price > 0 ? number_format($cw_price, 2, '.', '') : '0'; ?>,
            linkBackUrl: <?php echo cw_str($cw_back); ?>,
            mileage: <?php echo $cw_mileage; ?>
        };
<?php if ($cw_regno !== ''): ?>
        vehicle.registration = {
            number: <?php echo cw_str($cw_regno); ?>,
            date: <?php echo cw_str($cw_regdate); ?>
        };
<?php endif; ?>
        vehicle.defaultParameters = {
            deposit: {
                defaultValue: 10,
                defaultType: 'percentage'
            },
            term: {
                defaultValue: 60
            },
            annualMileage: {
                defaultValue: 10000
            }
        };
        codeweavers.main({
            pluginContentDivId: 'codeweaversplugin',
            vehicle: vehicle
        });
    });
    </script>
    <script type="text/javascript" src="https://plugins.codeweavers.app/scripts/v1/platform/finance?ApiKey='<?php echo e(CODEWEAVERS_KEY); ?>'></script>
</div>

<!--ApiKey='<?php echo e(CODEWEAVERS_KEY); ?>'>
