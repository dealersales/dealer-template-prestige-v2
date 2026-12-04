<?php
/**
 * {{DEALER_NAME}} - llms.txt, built from config
 *
 * Served at /llms.txt by the .htaccess rewrite, the same way /sitemap.xml is served
 * by sitemap.php. The static file this replaces carried somebody else's opening
 * hours, a finance rate and a warranty claim, none of which any later edit to
 * config.php could reach.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

header('Content-Type: text/plain; charset=utf-8');

$dsc_town   = defined('DEALER_TOWN') ? trim((string)DEALER_TOWN) : '';
$dsc_region = defined('DEALER_REGION') ? trim((string)DEALER_REGION) : '';
$dsc_area   = $dsc_town . ($dsc_region !== '' ? ', ' . $dsc_region : '');

$dsc_out = [];
$dsc_out[] = '# ' . DEALER_NAME;
$dsc_out[] = '';

$dsc_summary = DEALER_NAME . ' is an independent used car dealer'
    . ($dsc_area !== '' ? ' in ' . $dsc_area : '') . '.';
$dsc_summary .= ' We can arrange finance through a panel of lenders, subject to status, and welcome part exchange';
if (dsc_warranty_months() > 0) {
    $dsc_summary .= ', and include a minimum ' . dsc_warranty_months() . '-month warranty with every car';
}
$dsc_out[] = '> ' . $dsc_summary . '.';
$dsc_out[] = '';

$dsc_out[] = 'Based at ' . DEALER_ADDRESS . ', we also buy cars outright and part-exchange.'
    . ' Finance is arranged through a panel of lenders, and we are a credit broker, not a lender.'
    . (dsc_has_mot_service() ? ' We run our own MOT and service centre.' : '');
$dsc_out[] = '';

$dsc_out[] = '## Key pages';
$dsc_out[] = '';
$dsc_out[] = '- [Home](https://www.{{DOMAIN}}/): current stock overview, latest arrivals and highlights';
$dsc_out[] = '- [Stock](https://www.{{DOMAIN}}/stock.php): filter used cars by make, model, body type, fuel, price and mileage';
if (FINANCE_ENABLED) { $dsc_out[] = '- [Vehicle finance](https://www.{{DOMAIN}}/finance.php): HP and PCP finance from '
    . FINANCE_RATE_FROM . '% APR, representative ' . FINANCE_APR_REP . '% APR, subject to status'; }
$dsc_out[] = '- [Sell your car](https://www.{{DOMAIN}}/sell-your-car.php): sell or part-exchange your car';
$dsc_out[] = dsc_warranty_months() > 0
    ? '- [Warranty](https://www.{{DOMAIN}}/warranty.php): minimum ' . dsc_warranty_months() . '-month warranty'
      . (dsc_warranty_options() !== '' ? ' and ' . dsc_warranty_options() . ' extended cover' : '')
    : '- [Warranty](https://www.{{DOMAIN}}/warranty.php): what cover comes with the car, confirmed before you buy';
$dsc_out[] = '- [Reviews](https://www.{{DOMAIN}}/reviews.php): verified customer reviews';
$dsc_out[] = '- [About us](https://www.{{DOMAIN}}/about-us.php): independent dealer serving ' . $dsc_area;
$dsc_out[] = '- [Contact](https://www.{{DOMAIN}}/contact.php): call ' . DEALER_PHONE . ($dsc_town !== '' ? ' or visit our ' . $dsc_town . ' showroom' : '');
$dsc_out[] = '- [FAQ](https://www.{{DOMAIN}}/faq.php): buying, finance, warranty and part exchange questions';
$dsc_out[] = '- [Buyers guide](https://www.{{DOMAIN}}/buyers-guide.php): step-by-step used car buying advice';
$dsc_out[] = '- [Privacy policy](https://www.{{DOMAIN}}/privacy.php)';
$dsc_out[] = '- [Complaints policy](https://www.{{DOMAIN}}/complaints-policy.php)';
$dsc_out[] = '';

$dsc_out[] = '## Company details';
$dsc_out[] = '';
$dsc_out[] = '- Name: ' . DEALER_COMPANY_NAME;
if (defined('DEALER_COMPANY_NO') && trim((string)DEALER_COMPANY_NO) !== '') {
    $dsc_out[] = '- Company number: ' . DEALER_COMPANY_NO;
}
if (defined('DEALER_FCA') && trim((string)DEALER_FCA) !== '') {
    $dsc_out[] = '- FCA number: ' . DEALER_FCA;
}
$dsc_out[] = '- Address: ' . DEALER_ADDRESS;
$dsc_out[] = '- Phone: ' . DEALER_PHONE;
$dsc_out[] = '- Email: ' . DEALER_EMAIL;

// Opening hours come from DEALER_HOURS, the same source the footer renders and the
// JSON-LD publishes, so the three can never disagree.
$dsc_days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$dsc_hours_src = defined('DEALER_HOURS') ? DEALER_HOURS : [];
if ($dsc_hours_src) {
    $dsc_out[] = '- Opening hours:';
    foreach ($dsc_days as $dsc_n => $dsc_label) {
        $dsc_span = $dsc_hours_src[$dsc_n] ?? null;
        $dsc_shut = !is_array($dsc_span) || count($dsc_span) < 2
            || $dsc_span[0] === '' || $dsc_span[0] === null
            || $dsc_span[1] === '' || $dsc_span[1] === null;
        $dsc_out[] = '  - ' . $dsc_label . ': '
            . ($dsc_shut ? 'Closed' : $dsc_span[0] . ' - ' . $dsc_span[1]);
    }
}
$dsc_out[] = '- Viewing: by appointment only';

echo implode("\n", $dsc_out) . "\n";
