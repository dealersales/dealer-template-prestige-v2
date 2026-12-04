<?php
/**
 * {{DEALER_NAME}} - Dynamic XML Sitemap
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$base = 'https://www.{{DOMAIN}}';

/**
 * lastmod for a static page, taken from the file's own mtime so it moves when the
 * page is edited rather than every time the sitemap is requested.
 */
function sitemap_lastmod_for($file) {
    $path = __DIR__ . '/' . ltrim((string)$file, '/');
    $ts = is_file($path) ? filemtime($path) : time();
    return gmdate('Y-m-d', $ts);
}

$urls = [];
$urls[] = [$base . '/', '1.0', 'hourly', sitemap_lastmod_for('index.php')];
$urls[] = [$base . '/stock.php', '0.9', 'daily', sitemap_lastmod_for('stock.php')];
$urls[] = [$base . '/about-us.php', '0.5', 'monthly', sitemap_lastmod_for('about-us.php')];
if (FINANCE_ENABLED) { $urls[] = [$base . '/finance.php', '0.5', 'monthly', sitemap_lastmod_for('finance.php')]; }
$urls[] = [$base . '/contact.php', '0.5', 'monthly', sitemap_lastmod_for('contact.php')];
$urls[] = [$base . '/sell-your-car.php', '0.5', 'monthly', sitemap_lastmod_for('sell-your-car.php')];
$urls[] = [$base . '/warranty.php', '0.5', 'monthly', sitemap_lastmod_for('warranty.php')];
$urls[] = [$base . '/reviews.php', '0.5', 'monthly', sitemap_lastmod_for('reviews.php')];
$urls[] = [$base . '/faq.php', '0.5', 'monthly', sitemap_lastmod_for('faq.php')];
$urls[] = [$base . '/buyers-guide.php', '0.4', 'monthly', sitemap_lastmod_for('buyers-guide.php')];
$urls[] = [$base . '/privacy.php', '0.2', 'yearly', sitemap_lastmod_for('privacy.php')];
$urls[] = [$base . '/complaints-policy.php', '0.2', 'yearly', sitemap_lastmod_for('complaints-policy.php')];

// Per-make stock landing pages use the /stock.php?make= filter URLs
foreach (get_unique_makes(fetch_stock()) as $make) {
    $urls[] = [$base . '/stock.php?make=' . urlencode($make), '0.6', 'weekly', gmdate('Y-m-d')];
}

// Individual vehicles - dated from the day each car was added to stock
foreach (fetch_stock() as $v) {
    $added = strtotime((string)($v['dateaddedtostock'] ?? ''));
    $urls[] = [$base . get_vehicle_url($v), '0.8', 'weekly', gmdate('Y-m-d', $added ?: time())];
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $priority, $freq, $lastmod]) {
    echo "\t<url>\n";
    echo "\t\t<loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
    echo "\t\t<lastmod>" . $lastmod . "</lastmod>\n";
    echo "\t\t<changefreq>" . $freq . "</changefreq>\n";
    echo "\t\t<priority>" . $priority . "</priority>\n";
    echo "\t</url>\n";
}
echo '</urlset>' . "\n";