<?php
/**
 * {{DEALER_NAME}} - Functions
 * Shared PHP functions for the website
 */

require_once __DIR__ . '/config.php';

/**
 * Footer credits: who built the site and what manages the stock.
 *
 * Both links are optional. If a link is missing the name goes with it - an
 * unattributed "Website by" is worse than no credit at all.
 */
function dsc_credits_html(): string
{
    $dsc   = defined('DSC_DIRECTORY_URL') ? trim((string) DSC_DIRECTORY_URL) : '';
    $carro = defined('CREDITS_URL_CARRO') ? trim((string) CREDITS_URL_CARRO) : '';

    $bits = [];
    if ($dsc !== '') {
        $bits[] = 'Website by <a class="link-underline-secondary link-offset-2" href="'
                . e($dsc) . '" rel="noopener">DSC</a>';
    }
    if ($carro !== '') {
        $bits[] = 'Stock managed with <a class="link-underline-secondary link-offset-2" href="'
                . e($carro) . '" rel="noopener">Carro</a>';
    }
    if (!$bits) {
        return '';
    }

    return '<p class="small lh-lg mb-0">' . implode('. ', $bits) . '.</p>';
}

/**
 * Social links for the contact panel. Returns '' when the dealer has no handles,
 * so callers can leave the block out instead of printing a heading over nothing.
 * Set DEALER_FACEBOOK, DEALER_INSTAGRAM, DEALER_TIKTOK and DEALER_YOUTUBE in
 * config.php as full URLs.
 */
function dsc_social_links_html() {
    $map = [
        'DEALER_FACEBOOK'  => ['fa-facebook-f', 'Facebook'],
        'DEALER_INSTAGRAM' => ['fa-instagram', 'Instagram'],
        'DEALER_TIKTOK'    => ['fa-tiktok', 'TikTok'],
        'DEALER_YOUTUBE'   => ['fa-youtube', 'YouTube'],
    ];
    $links = [];
    foreach ($map as $const => $meta) {
        if (!defined($const)) continue;
        $url = trim((string)constant($const));
        if ($url === '') continue;
        $links[] = '<a href="' . e($url) . '" target="_blank" rel="noopener" aria-label="' . $meta[1] . '"><i class="fa-brands ' . $meta[0] . '"></i></a>';
    }
    return implode('', $links);
}

/**
 * Clean a string coming out of the Carro export.
 *
 * The export double-encodes entities: an apostrophe arrives as &amp;#039; and a
 * "greater than" as &amp;amp;gt;, which then renders literally in the badge line and
 * in body copy. Decoding until the string stops changing clears the double and
 * triple encoding; anything still mojibake afterwards is UTF-8 that has been
 * through a Latin-1 step, which the second block repairs.
 *
 * Decoding happens here, at the edge, so callers get plain text and the template's
 * e() still escapes it on the way out.
 */
function dsc_clean_feed_text($s) {
    if (!is_string($s) || $s === '') return $s;
    for ($i = 0; $i < 3; $i++) {
        $decoded = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($decoded === $s) break;
        $s = $decoded;
    }
    // Mojibake repair. The string is already UTF-8, but it is the *wrong* UTF-8: the
    // original bytes were read as Windows-1252 and then encoded up, so the characters
    // read "Â£" and "â€“". Converting back DOWN to Windows-1252 restores the original
    // bytes, which are the correct UTF-8. Converting the other way (Windows-1252 ->
    // UTF-8) doubles the damage instead of undoing it.
    $dsc_moji = '/(â€|Â£|Ã©|Ã¨|Ã )/';
    if (preg_match($dsc_moji, $s)) {
        $fixed = @mb_convert_encoding($s, 'Windows-1252', 'UTF-8');
        if (is_string($fixed) && $fixed !== ''
            && mb_check_encoding($fixed, 'UTF-8')
            && !preg_match($dsc_moji, $fixed)) {
            $s = $fixed;
        } else {
            // A field that is part correct UTF-8 and part mojibake fails the whole
            // string conversion, because the correct characters have no Windows-1252
            // byte to come back to. Repair the known sequences in place instead, so
            // the already-correct half is left alone. Longest first: "â€“" must be
            // matched before "â€".
            $map = [
                'â€™' => '’', 'â€˜' => '‘', 'â€œ' => '“', 'â€“' => '–', 'â€”' => '—',
                'â€¦' => '…', 'â€' => '”', 'Â£' => '£', 'Â©' => '©', 'Â®' => '®',
                'Ã©' => 'é', 'Ã¨' => 'è', 'Ã¢' => 'â', 'Ã ' => 'à', 'Â ' => ' ', 'Â' => '',
            ];
            $keys = array_keys($map);
            usort($keys, function ($a, $b) { return strlen($b) - strlen($a); });
            foreach ($keys as $k) {
                $s = str_replace($k, $map[$k], $s);
            }
        }
    }
    return trim($s);
}

/**
 * Warranty and aftersales are the dealer's claims to make, not the template's.
 *
 * DEALER_WARRANTY_MONTHS is the number of months the dealer publishes (0 = they
 * have not stated one), DEALER_WARRANTY_OPTIONS is the extended cover in their own
 * words, and DEALER_MOT_SERVICE says whether they run their own MOT bay or service
 * centre. Every page reads these through the three helpers below, so a build for a
 * dealer with none of them publishes none of the claims.
 */
function dsc_warranty_months() {
    return defined('DEALER_WARRANTY_MONTHS') ? max(0, (int)DEALER_WARRANTY_MONTHS) : 0;
}

function dsc_warranty_options() {
    return defined('DEALER_WARRANTY_OPTIONS') ? trim((string)DEALER_WARRANTY_OPTIONS) : '';
}

/**
 * The firm that provides the warranty and motoring products named on warranty.php.
 * Blank leaves the partner band off the page entirely — a dealer using their own
 * provider, or nobody, must not get somebody else's name printed.
 */
function dsc_warranty_partner() {
    return defined('DEALER_WARRANTY_PARTNER') ? trim((string)DEALER_WARRANTY_PARTNER) : '';
}

function dsc_has_mot_service() {
    return defined('DEALER_MOT_SERVICE') && trim((string)DEALER_MOT_SERVICE) !== '';
}

/**
 * Clean every string field on every row. Used on the way in from the API and on the
 * way out of the cache: a cache written before this code existed (or by a build
 * whose fetch succeeded under an older version) still holds the double-encoded text,
 * and serving it for an hour after a deploy is exactly the window nobody notices.
 */
function dsc_clean_vehicle_rows($vehicles) {
    if (!is_array($vehicles)) return [];
    foreach ($vehicles as &$dsc_vehicle) {
        if (!is_array($dsc_vehicle)) continue;
        foreach ($dsc_vehicle as $dsc_key => $dsc_value) {
            if (is_string($dsc_value)) $dsc_vehicle[$dsc_key] = dsc_clean_feed_text($dsc_value);
        }
    }
    unset($dsc_vehicle);
    return $vehicles;
}

/**
 * Fetch vehicle stock from the Carro API with server-side caching
 * @return array Array of vehicle objects
 */
function fetch_stock() {
    ensureCacheDir();

    // Check cache first
    if (file_exists(CACHE_FILE)) {
        $cacheData = json_decode(file_get_contents(CACHE_FILE), true);
        if (isset($cacheData['timestamp']) && (time() - $cacheData['timestamp'] < CACHE_TTL)
            && isset($cacheData['vehicles'])) {
            return dsc_clean_vehicle_rows($cacheData['vehicles']);
        }
    }

    // Fetch from API
    $apiUrl = getApiUrl();
    $context = stream_context_create([
        'http' => [
            'timeout' => 30,
            'header' => [
                'User-Agent: {{DEALER_NAME}}CarSales/1.0',
                'Accept: application/json',
            ],
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $response = @file_get_contents($apiUrl, false, $context);

    if ($response === false) {
        if (file_exists(CACHE_FILE)) {
            $cacheData = json_decode(file_get_contents(CACHE_FILE), true);
            if (isset($cacheData['vehicles'])) {
                return dsc_clean_vehicle_rows($cacheData['vehicles']);
            }
        }
        return [];
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        return [];
    }

    $vehicles = array_filter($data, function($v) {
        return ($v['salesstatus'] ?? '') === 'Available' || empty($v['salesstatus']);
    });

    // De-duplicate feed records by vehicle ID so no car appears twice at different prices.
    $seen = [];
    $vehicles = array_filter($vehicles, function($v) use (&$seen) {
        $key = $v['vehicleid'] ?? $v['stid'] ?? $v['regno'] ?? null;
        if ($key === null || $key === '') return true;
        if (isset($seen[$key])) return false;
        $seen[$key] = true;
        return true;
    });

    usort($vehicles, function($a, $b) {
        return strtotime($b['dateaddedtostock'] ?? '2000-01-01') - strtotime($a['dateaddedtostock'] ?? '2000-01-01');
    });

    $vehicles = array_values($vehicles);

    // Clean the export's double-encoded entities on the way in, so no page has to
    // think about it and the cached copy is already correct.
    $vehicles = dsc_clean_vehicle_rows($vehicles);

    $cacheData = [
        'timestamp' => time(),
        'expires' => time() + CACHE_TTL,
        'vehicles' => $vehicles,
    ];
    file_put_contents(CACHE_FILE, json_encode($cacheData));

    return $vehicles;
}

/**
 * Stable identifier for a vehicle in the Carro feed.
 */
function vehicle_identifier($vehicle) {
    foreach (['vehicleid', 'stid', 'regno', 'stockno'] as $field) {
        $value = trim((string)($vehicle[$field] ?? ''));
        if ($value !== '') return $value;
    }
    return '';
}

/**
 * Get a single vehicle by ID
 */
function get_vehicle($vehicleId) {
    $vehicleId = trim((string)$vehicleId);
    if ($vehicleId === '') return null;

    $vehicles = fetch_stock();
    foreach ($vehicles as $v) {
        foreach (['vehicleid', 'stid', 'regno', 'stockno'] as $field) {
            if ((string)($v[$field] ?? '') === $vehicleId) {
                return $v;
            }
        }
    }
    return null;
}

/**
 * Format price as GBP currency (with symbol)
 */
function format_price($price) {
    $num = floatval($price);
    if ($num <= 0) return 'POA';
    return '£' . number_format($num, 0, '.', ',');
}

/**
 * Format price number only (no symbol)
 */
function format_price_number($price) {
    $num = floatval($price);
    if ($num <= 0) return 'POA';
    return number_format($num, 0, '.', ',');
}

/**
 * Format mileage with thousands separator
 */
function format_mileage($mileage) {
    $num = intval($mileage);
    if ($num <= 0) return $mileage;
    return number_format($num, 0, '.', ',');
}

/**
 * Format date to readable format
 */
function format_date($dateStr) {
    if (!$dateStr || $dateStr === '0000-00-00 00:00:00') return '';
    $date = new DateTime($dateStr);
    return $date->format('j M Y');
}

/**
 * Get the primary image URL for a vehicle
 */
function get_vehicle_image($vehicle) {
    if (isset($vehicle['images']) && is_array($vehicle['images']) && count($vehicle['images']) > 0) {
        return $vehicle['images'][0];
    }
    if (isset($vehicle['thumbnails']) && is_array($vehicle['thumbnails']) && count($vehicle['thumbnails']) > 0) {
        return $vehicle['thumbnails'][0];
    }
    if (!empty($vehicle['img1'])) {
        return $vehicle['img1'];
    }
    return 'assets/img/default/webp/no-pic.webp';
}

/**
 * Get all images for a vehicle
 */
function get_vehicle_images($vehicle) {
    if (isset($vehicle['images']) && is_array($vehicle['images']) && count($vehicle['images']) > 0) {
        return $vehicle['images'];
    }
    if (isset($vehicle['thumbnails']) && is_array($vehicle['thumbnails']) && count($vehicle['thumbnails']) > 0) {
        return $vehicle['thumbnails'];
    }
    if (!empty($vehicle['img1'])) {
        return [$vehicle['img1']];
    }
    return ['assets/img/default/webp/no-pic.webp'];
}

/**
 * Get the small thumbnail images for a vehicle (falls back to full-size images).
 */
function get_vehicle_thumbnails($vehicle) {
    if (isset($vehicle['thumbnails']) && is_array($vehicle['thumbnails']) && count($vehicle['thumbnails']) > 0) {
        $thumbs = array_values(array_filter($vehicle['thumbnails']));
        if (!empty($thumbs)) return $thumbs;
    }
    return get_vehicle_images($vehicle);
}

/**
 * Extract a YouTube video ID from a YouTube URL (watch, youtu.be, embed,
 * shorts, live, v). Returns '' if empty or not a recognised YouTube link.
 */
function get_youtube_video_id($url) {
    $url = trim((string)$url);
    if ($url === '') return '';
    if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m)) {
        return $m[1];
    }
    return '';
}

/**
 * Get image count for a vehicle
 */
function get_vehicle_image_count($vehicle) {
    if (isset($vehicle['images']) && is_array($vehicle['images']) && count($vehicle['images']) > 0) {
        return count($vehicle['images']);
    }
    if (isset($vehicle['thumbnails']) && is_array($vehicle['thumbnails']) && count($vehicle['thumbnails']) > 0) {
        return count($vehicle['thumbnails']);
    }
    return 1;
}

/**
 * Lower-case ASCII URL slug.
 */
function slugify($text) {
    $text = mb_strtolower((string)$text, 'UTF-8');
    $text = preg_replace('/[\x{00A0}\x{2010}-\x{201F}]/u', '-', $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Cut a slug to $max characters on a word boundary.
 */
function slug_cap($slug, $max = 80) {
    if (strlen($slug) <= $max) return $slug;
    $cut = substr($slug, 0, $max);
    $pos = strrpos($cut, '-');
    if ($pos !== false && $pos > 20) $cut = substr($cut, 0, $pos);
    return rtrim($cut, '-');
}

/**
 * Opening phrase of a vehicle description, read as a title:
 * the standard sales lead-in and the colour/condition tail are dropped, and the
 * result is cut at the first comma or sentence end - whichever comes first.
 */
function vehicle_description_opening($vehicle) {
    foreach (['description', 'fulldescription'] as $field) {
        $text = trim((string)($vehicle[$field] ?? ''));
        if (mb_strlen($text) < 40) continue;

        $text = preg_replace('/\s+/u', ' ', normalize_description($text));
        $open = trim(preg_split('/(?<=[.!?])\s+/u', $text)[0]);

        // "WE ARE DELIGHTED TO OFFER THIS STUNNING ..." (tolerates a clipped first word)
        $open = preg_replace(
            '/^.{0,4}?\s*are\s+(?:absolutely\s+|very\s+)?(?:delighted|pleased|thrilled|happy)\s+to\s+offer\s+(?:this|our|the)\s+(?:stunning|exceptional|excellent|superb|beautiful|lovely|impressive|outstanding|amazing|rare)?\s*/iu',
            '', $open, 1
        );
        $open = trim($open, " \t.,;-");

        $cutoff = [];
        $comma = strpos($open, ',');
        if ($comma !== false && $comma > 20) $cutoff[] = $comma;
        if (preg_match('/[.!?](?:\s|$)/u', $open, $m, PREG_OFFSET_CAPTURE) && $m[0][1] > 20) {
            $cutoff[] = $m[0][1];
        }
        // "... ESTATE PRESENTED IN STUNNING BLACK ..." and friends
        if (preg_match('/\s(?:PRESENTED|FINISHED|DELIVERED|SUPPLIED)\s+(?:IN|WITH|FROM)\b|\sWE\s+ARE\s+(?:A|AN|THE|OPEN|ABSOLUTELY)\b/iu', $open, $m, PREG_OFFSET_CAPTURE) && $m[0][1] > 20) {
            $cutoff[] = $m[0][1];
        }
        if ($cutoff) $open = substr($open, 0, min($cutoff));

        if (mb_strlen(trim($open)) >= 20) return trim($open);
    }
    return '';
}

/**
 * Base slug for one vehicle, built only from that vehicle's own data so it
 * never depends on where it sits in the feed.
 */
function vehicle_slug_base($vehicle) {
    // Year-make-model, not the description's opening sentence: the feed's first
    // paragraph restates the title, which produced 90-character URLs like
    // /vehicle/the-2019-ford-kuga-2-0-tdci-ecoblue-titanium-x-edition-suv-is-a-top-of-ej69mvr
    $slug = slugify(trim(
        (vehicle_year($vehicle) ?: '') . ' ' .
        ($vehicle['make'] ?? '') . ' ' .
        ($vehicle['model'] ?? '')
    ));

    if ($slug === '') {
        $slug = slugify(vehicle_description_opening($vehicle));
    }

    // Every slug ends in a tag unique to this car: the stock number, failing that
    // the registration, failing that the VIN - so two identical cars never collide.
    $tag = '';
    foreach (['stockno', 'stid', 'regno', 'vin'] as $field) {
        $tag = slugify((string)($vehicle[$field] ?? ''));
        if ($tag !== '') break;
    }

    if ($slug === '' && $tag === '') {
        return slugify(vehicle_identifier($vehicle)) ?: 'vehicle';
    }

    $slug = slug_cap($slug, max(24, 80 - ($tag !== '' ? strlen($tag) + 1 : 0)));
    if ($tag !== '' && substr($slug, -strlen($tag)) !== $tag) $slug .= '-' . $tag;

    return $slug !== '' ? $slug : 'vehicle';
}

/**
 * stable vehicle identifier => slug for every vehicle currently in stock (built once per request)
 */
function vehicle_slug_map() {
    static $map = null;
    if ($map !== null) return $map;

    $map = [];
    $taken = [];
    foreach (fetch_stock() as $v) {
        $vid = vehicle_identifier($v);
        if ($vid === '') continue;

        $slug = vehicle_slug_base($v);
        if (isset($taken[$slug])) {
            $tag = slugify((string)($v['stockno'] ?? '')) ?: slugify($vid);
            $candidate = $slug . '-' . $tag;
            for ($i = 2; isset($taken[$candidate]); $i++) {
                $candidate = $slug . '-' . $tag . '-' . $i;
            }
            $slug = $candidate;
        }

        $taken[$slug] = true;
        $map[$vid] = $slug;
    }
    return $map;
}

/**
 * Canonical slug for a vehicle
 */
function vehicle_slug($vehicle) {
    $vid = vehicle_identifier($vehicle);
    if ($vid !== '') {
        $map = vehicle_slug_map();
        if (isset($map[$vid])) return $map[$vid];
    }
    return vehicle_slug_base($vehicle);
}

/**
 * Look up a vehicle id from its slug ("" when nothing matches)
 */
function vehicle_id_from_slug($slug) {
    $slug = strtolower(trim((string)$slug));
    if ($slug === '') return '';
    $map = vehicle_slug_map();
    $vid = array_search($slug, $map, true);
    return $vid === false ? '' : (string)$vid;
}

/**
 * Get the full vehicle URL (/vehicle/<slug>)
 */
function get_vehicle_url($vehicle) {
    return '/vehicle/' . vehicle_slug($vehicle);
}

/**
 * Absolute canonical address of a vehicle detail page
 */
function canonical_vehicle_url($vehicle) {
    return site_base_url() . '/vehicle/' . vehicle_slug($vehicle);
}

/**
 * Resolve an incoming /vehicle/<anything> path: the pretty slug first, then the
 * legacy numeric id form. Sends a 301 when the path is not already canonical
 * and returns null when nothing matches.
 */
function vehicle_from_path($path) {
    $path = trim((string)$path, '/');
    if ($path === '') return null;

    $vid = vehicle_id_from_slug($path);
    if ($vid !== '') {
        $vehicle = get_vehicle($vid);
        if (!$vehicle) return null;
        if (vehicle_slug($vehicle) !== $path) {
            header('Location: ' . canonical_vehicle_url($vehicle), true, 301);
            exit;
        }
        return $vehicle;
    }

    // Legacy /vehicle/<vehicleid>, /vehicle/<stid> and /vehicle/12345[-anything]
    $legacy = get_vehicle($path);
    if (!$legacy && preg_match('/^([0-9]+)(?:-|$)/', $path, $m)) {
        $legacy = get_vehicle($m[1]);
    }
    if ($legacy) {
        header('Location: ' . canonical_vehicle_url($legacy), true, 301);
        exit;
    }
    return null;
}

/**
 * Extract fuel type from spec/description
 */
function get_fuel_type($vehicle) {
    if (!empty($vehicle['fuel'])) {
        return $vehicle['fuel'];
    }
    $text = strtolower(($vehicle['spec'] ?? '') . ' ' . ($vehicle['description'] ?? '') . ' ' . ($vehicle['fulldescription'] ?? ''));
    if (preg_match('/diesel|tdi|cdti|dti|hdi|dci|cdi|ecoblue|\btd\b|\bsdv\b|d[0-9]{2,4}|[0-9]+d\b/i', $text)) return 'Diesel';
    if (preg_match('/hybrid|mhev|phev|self.?charging/i', $text)) return 'Hybrid';
    if (preg_match('/electric|\bbattery\b|\bev\b/i', $text)) return 'Electric';
    return 'Petrol';
}

/**
 * Detect ULEZ compliance (Euro 6 or newer)
 */
function is_ulez($vehicle) {
    $text = strtolower(($vehicle['spec'] ?? '') . ' ' . ($vehicle['fulldescription'] ?? '') . ' ' . ($vehicle['description'] ?? ''));
    if (strpos($text, 'ulez') !== false) return true;
    if (preg_match('/euro\s?6|euro\s?7/i', $text)) return true;
    return false;
}

/**
 * Parse a vehicle's full equipment list from the feed.
 * Primary source is the comma-delimited "options" string; falls back to standardfeatures.
 */
function get_vehicle_features($vehicle) {
    $raw = $vehicle['options'] ?? null;

    if (is_string($raw) && trim($raw) !== '') {
        $items = preg_split('/[,|;\r\n]+/', $raw);
    } elseif (is_array($raw) && $raw) {
        $items = $raw;
    } else {
        $items = [];
        $fallback = $vehicle['features'] ?? $vehicle['standardfeatures'] ?? [];
        if (is_array($fallback)) {
            foreach ($fallback as $f) {
                $items[] = is_array($f) ? ($f['name'] ?? '') : (string)$f;
            }
        }
    }

    $features = [];
    foreach ($items as $item) {
        $name = trim(preg_replace('/\s+/u', ' ', (string)$item));
        if ($name === '' || in_array($name, $features, true)) continue;
        $features[] = $name;
    }

    return $features;
}

/**
 * Get a short, uppercased list of key selling features
 */
function get_vehicle_key_features($vehicle, $n = 3) {
    $names = get_vehicle_features($vehicle);


    $map = [
        ['/panoramic|pano roof/i', 'PAN ROOF'],
        ['/sunroof|moonroof/i', 'SUNROOF'],
        ['/camera|reversing|rear view|rv cam/i', 'R/CAM'],
        ['/satellite navigation|sat nav|\bnavigation\b/i', 'SAT NAV'],
        ['/cruise/i', 'CRUISE'],
        ['/bluetooth/i', 'BLUETOOTH'],
        ['/leather/i', 'LEATHERS'],
        ['/heated seat/i', 'HEATED SEATS'],
        ['/keyless/i', 'KEYLESS'],
        ['/alloy/i', 'ALLOYS'],
        ['/four wheel|all wheel|4wd|quattro|4matic/i', '4WD'],
        ['/service history|full service|f s h/i', 'F S H'],
        ['/virtual cockpit|\bvirtual\b/i', 'VIRTUAL'],
        ['/dab/i', 'DAB'],
        ['/climate/i', 'CLIMATE'],
        ['/sensor/i', 'PARK SENSORS'],
        ['/parking aid|parking assistance/i', 'PARK SENSORS'],
    ];

    $codes = [];
    foreach ($names as $name) {
        foreach ($map as $rule) {
            if (preg_match($rule[0], $name)) {
                if (!in_array($rule[1], $codes, true)) {
                    $codes[] = $rule[1];
                }
                break;
            }
        }
        if (count($codes) >= $n) break;
    }

    return array_slice($codes, 0, $n);
}

/**
 * Monthly repayment on a standard quote basis:
 * 10% deposit, 60 months, 19.9% APR (representative).
 *
 * The rate quoted everywhere on this site is an APR, so it has to be converted to
 * a monthly rate properly: 19.9/12 would treat it as a nominal rate and produce
 * payments worth a 21.8% APR, understating the cost of credit by about two points.
 */
function calculate_monthly_payment($price, $months = 60, $deposit_percent = 10, $apr = 19.9) {
    $price = floatval($price);
    if ($price <= 0 || $months <= 0) return 0.0;

    $amount_financed = $price * (1 - (floatval($deposit_percent) / 100));
    if ($amount_financed <= 0) return 0.0;

    $monthly_rate = pow(1 + (floatval($apr) / 100), 1 / 12) - 1;
    if ($monthly_rate <= 0) return $amount_financed / $months;

    return $amount_financed * $monthly_rate / (1 - pow(1 + $monthly_rate, -$months));
}

/**
 * Usable marketing description for a vehicle.
 * Only accepts real prose: skips placeholders ("."), short spec lines that just
 * repeat the title, and anything under ~120 characters.
 */
function get_vehicle_description($vehicle, $title_parts = []) {
    $norm = function ($s) {
        return strtolower(preg_replace('/[^a-z0-9]+/i', '', (string)$s));
    };
    $title_key = $norm(trim(implode(' ', (array)$title_parts)));

    foreach ([$vehicle['description'] ?? '', $vehicle['fulldescription'] ?? ''] as $candidate) {
        $text = trim((string)$candidate);
        $key = $norm($text);
        if (strlen($key) < 120) continue;
        if ($title_key !== '' && $key === $title_key) continue;
        return normalize_description($text);
    }
    return '';
}

/**
 * Openers that start a new subject inside a feed description.
 * The feed ships one unbroken block of text with no line breaks, so paragraphs
 * are created where the copy actually changes topic rather than at line ends.
 */
function get_description_section_markers() {
    return [
        'THIS HIGHLY SPECIFIED',
        'THIS EXCEPTIONALLY HIGH-SPECIFICATION',
        'THIS HIGH-SPECIFICATION',
        'SPECIFICATION INCLUDES',
        'IMPORTED FROM JAPAN',
        'FOR FURTHER INFORMATION',
        'SUPPLIED WITH A 6 MONTH',
        'SUPPLIED WITH 6 MONTH',
        'SUPPLIED WITH A COMPREHENSIVE',
        'SUPPLIED WITH 12 MONTH',
        'WE ARE A FAMILY-RUN',
        'WE ARE A TRUSTED',
    ...(FINANCE_ENABLED ? ['LOW-RATE FINANCE AVAILABLE'] : []),
        'WE ARE OPEN',
        'OPEN MONDAY',
        'SECURE TODAY',
        'DEPOSIT WILL SECURE',
    ];
}

/**
 * Render a vehicle description as HTML paragraphs.
 * Real line breaks are honoured when present (blank line = new paragraph,
 * single line break = <br>); otherwise the text is split on section openers,
 * with very short fragments folded back into the paragraph before them.
 */
function description_to_html($text) {
    $text = trim((string)$text);
    if ($text === '') return '';

    $text = preg_replace('/^\.\s*/u', '', $text);

    $alt = implode('|', array_map(function ($m) {
        return preg_quote($m, '/');
    }, get_description_section_markers()));

    $paras = [];
    foreach (preg_split('/(?=(' . $alt . '))/iu', $text) as $chunk) {
        $chunk = trim($chunk);
        if ($chunk === '') continue;
        if ($paras && mb_strlen($chunk) < 60) {
            $paras[count($paras) - 1] .= ' ' . $chunk;
        } else {
            $paras[] = $chunk;
        }
    }
    if (count($paras) > 1 && mb_strlen($paras[0]) < 60) {
        $paras[1] = $paras[0] . ' ' . $paras[1];
        array_shift($paras);
    }

    $html = [];
    foreach ($paras as $para) {
        if (strpos($para, "\n") !== false) {
            foreach (preg_split('/\n{2,}/', $para) as $block) {
                $block = trim($block);
                if ($block !== '') $html[] = '<p>' . nl2br(e($block)) . '</p>';
            }
        } else {
            $html[] = '<p>' . e($para) . '</p>';
        }
    }
    return implode("\n", $html);
}

/**
 * UK registration identifier used on cards (e.g. "23", "66").
 * Uses the supplied reg number when available, otherwise derives it from the year.
 */
function get_vehicle_reg_identifier($vehicle) {
    $regno = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($vehicle['regno'] ?? '')));
    if (strlen($regno) >= 5) {
        $tail = substr($regno, -2);
        if (ctype_digit($tail)) return $tail;
    }
    $year = intval($vehicle['year'] ?? $vehicle['modelyear'] ?? 0);
    if ($year >= 2000) return (string)($year % 100);
    return '';
}

/**
 * Get monthly payment estimate (60 months, 10% deposit, 19.9% APR representative)
 */
function get_monthly_payment($vehicle) {
    // A monthly figure is a finance claim. Where the dealer publishes no FCA
    // reference (FINANCE_ENABLED false) there is no finance surface at all, so
    // the card must not quote a payment nobody has offered.
    if (!FINANCE_ENABLED) return '';
    $payment = calculate_monthly_payment($vehicle['price'] ?? 0);
    if ($payment > 0) {
        return '£' . number_format($payment, 2) . '/mo';
    }
    return '';
}

/**
 * Get all unique makes from vehicles
 */
function get_unique_makes($vehicles) {
    $makes = [];
    foreach ($vehicles as $v) {
        $make = trim($v['make'] ?? '');
        if ($make && !in_array($make, $makes, true)) {
            $makes[] = $make;
        }
    }
sort($makes);
    return $makes;
}

/**
 * Count of in-stock vehicles per manufacturer, most numerous first (then A-Z).
 * Case-insensitive so "BMW" and "Bmw" are counted together.
 * Returns [['make' => 'BMW', 'count' => 3], ...]
 */
function get_make_counts($vehicles) {
    $counts = [];
    foreach ($vehicles as $v) {
        $make = trim((string)($v['make'] ?? ''));
        if ($make === '') continue;
        $key = strtolower($make);
        if (!isset($counts[$key])) $counts[$key] = ['make' => $make, 'count' => 0];
        $counts[$key]['count']++;
    }
    uasort($counts, function ($a, $b) {
        if ($a['count'] === $b['count']) return strcasecmp($a['make'], $b['make']);
        return $b['count'] - $a['count'];
    });
    return array_values($counts);
}

/**
 * Get all unique models from vehicles (optionally filtered by make)
 */
function get_unique_models($vehicles, $make = '') {
    $models = [];
    foreach ($vehicles as $v) {
        if ($make !== '' && trim($v['make'] ?? '') !== $make) continue;
        $model = trim($v['model'] ?? '');
        if ($model && !in_array($model, $models, true)) {
            $models[] = $model;
        }
    }
    sort($models);
    return $models;
}

/**
 * Filter vehicles by criteria
 */
function filter_vehicles($vehicles, $filters) {
    return array_values(array_filter($vehicles, function($vehicle) use ($filters) {
        if (!empty($filters['make']) && ($vehicle['make'] ?? '') !== $filters['make']) return false;
        if (!empty($filters['model']) && ($vehicle['model'] ?? '') !== $filters['model']) return false;
        if (!empty($filters['minPrice']) && floatval($vehicle['price'] ?? 0) < $filters['minPrice']) return false;
        if (!empty($filters['maxPrice']) && floatval($vehicle['price'] ?? 0) > $filters['maxPrice']) return false;
        if (!empty($filters['minYear']) && vehicle_year($vehicle) < $filters['minYear']) return false;
        if (!empty($filters['maxYear']) && vehicle_year($vehicle) > $filters['maxYear']) return false;
        if (!empty($filters['fuel']) && get_fuel_type($vehicle) !== $filters['fuel']) return false;
        if (!empty($filters['transmission']) && ($vehicle['transmission'] ?? '') !== $filters['transmission']) return false;
        if (!empty($filters['bodytype']) && get_body_type($vehicle) !== $filters['bodytype']) return false;
        if (!empty($filters['maxMileage']) && intval($vehicle['mileage'] ?? 0) > $filters['maxMileage']) return false;
        if (!empty($filters['ulez']) && !is_ulez($vehicle)) return false;
        return true;
    }));
}

/**
 * Get all unique body types present in stock
 */
function get_unique_bodytypes($vehicles) {
    $out = [];
    foreach ($vehicles as $v) {
        $b = get_body_type($v);
        if ($b && !in_array($b, $out, true)) $out[] = $b;
    }
    sort($out);
    return $out;
}

/**
 * Model year. The feed populates `modelyear`; `year` exists but is empty on most
 * records, and filtering on it silently matched everything or nothing.
 */
function vehicle_year($vehicle) {
    $y = intval($vehicle['modelyear'] ?? 0);
    if ($y >= 1900) return $y;
    $reg = trim((string)($vehicle['1stregdate'] ?? ''));
    if ($reg !== '') {
        $ts = strtotime($reg);
        if ($ts) return (int)date('Y', $ts);
    }
    return 0;
}

/**
 * Body type. The feed field is `bodystyle` (not `bodytype`), and it is empty on
 * most records, so derive it from the model/spec/description text as a fallback.
 */
function get_body_type($vehicle) {
    $b = trim((string)($vehicle['bodystyle'] ?? $vehicle['bodytype'] ?? ''));
    if ($b !== '') {
        $map = ['suv' => 'SUV', 'hatchback' => 'Hatchback', 'estate' => 'Estate',
                'saloon' => 'Saloon', 'saloon car' => 'Saloon', 'mpv' => 'MPV',
                'coupe' => 'Coupe', 'convertible' => 'Convertible', 'van' => 'Van',
                'pickup' => 'Pickup'];
        $k = strtolower($b);
        return $map[$k] ?? $b;
    }
    $text = strtolower(($vehicle['model'] ?? '') . ' ' . ($vehicle['spec'] ?? '') . ' '
        . ($vehicle['fulldescription'] ?? '') . ' ' . ($vehicle['description'] ?? ''));
    foreach (['SUV' => '/\bsuv\b/', 'Hatchback' => '/\bhatchback\b/', 'Estate' => '/\bestate\b/',
              'Saloon' => '/\bsaloon\b/', 'MPV' => '/\bmpv\b/', 'Coupe' => '/\bcoup[eé]\b/',
              'Convertible' => '/\bconvertible\b/', 'Van' => '/\bpanel van\b|\bcrew van\b|\bvan\b/',
              'Pickup' => '/\bpick-?up\b/'] as $label => $re) {
        if (preg_match($re, $text)) return $label;
    }
    return '';
}

/**
 * Get all unique transmissions present in stock
 */
function get_unique_fuels($vehicles) {
    $out = [];
    foreach ($vehicles as $v) {
        $f = get_fuel_type($v);
        if ($f && !in_array($f, $out, true)) $out[] = $f;
    }
    sort($out);
    return $out;
}

function get_unique_transmissions($vehicles) {
    $out = [];
    foreach ($vehicles as $v) {
        $t = trim($v['transmission'] ?? '');
        if ($t && !in_array($t, $out, true)) $out[] = $t;
    }
    sort($out);
    return $out;
}

/**
 * Pluralised brand name for headings ("Used BMWs", "Used Mercedes-Benz")
 */
function make_plural_label($make) {
    $map = [
        'bmw' => 'BMWs',
        'mini' => 'MINI Cars',
        'mercedes' => 'Mercedes-Benz',
        'skoda' => 'Škoda',
        'seat' => 'SEATs',
        'ford' => 'Fords',
        'volkswagen' => 'Volkswagens',
        'vauxhall' => 'Vauxhalls',
        'audi' => 'Audis',
        'landrover' => 'Land Rovers',
        'land rover' => 'Land Rovers',
    ];
    $key = strtolower(trim((string)$make));
    if (isset($map[$key])) return $map[$key];
    $label = display_make($make);
    return substr($label, -1) === 's' ? $label : $label . 's';
}

/**
 * Sort vehicles
 */
function sort_vehicles($vehicles, $sort) {
    usort($vehicles, function($a, $b) use ($sort) {
        switch ($sort) {
            case 'date-asc':
                return strtotime($a['dateaddedtostock'] ?? '2000-01-01') - strtotime($b['dateaddedtostock'] ?? '2000-01-01');
            case 'price-asc':
                return floatval($a['price'] ?? 0) - floatval($b['price'] ?? 0);
            case 'price-desc':
                return floatval($b['price'] ?? 0) - floatval($a['price'] ?? 0);
            case 'mileage-asc':
                return intval($a['mileage'] ?? 0) - intval($b['mileage'] ?? 0);
            case 'mileage-desc':
                return intval($b['mileage'] ?? 0) - intval($a['mileage'] ?? 0);
            case 'date-desc':
            default:
                return strtotime($b['dateaddedtostock'] ?? '2000-01-01') - strtotime($a['dateaddedtostock'] ?? '2000-01-01');
        }
    });
    return $vehicles;
}

/**
 * Specification boxes in the stock-card style (ULEZ, year + reg, mileage,
 * transmission, body, engine + fuel, doors - max six). Shared by the stock and
 * homepage cards and by the vehicle detail page so both render identical boxes.
 *
 * $ulClass lets a caller drop the legacy ".details" hook (the vehicle page's
 * aside is scoped by "#aside ... .details" rules that would force one box per
 * row); $extraItems are appended after the capped stock set.
 */
function get_vehicle_spec_boxes($vehicle, $ulClass = 'list-unstyled details g-2 row flex-wrap mb-0 w-100', $extraItems = []) {
    $year = $vehicle['year'] ?? $vehicle['modelyear'] ?? '';
    $transmission = $vehicle['transmission'] ?? '';
    $mileage = format_mileage($vehicle['mileage'] ?? 0);
    $fuel = get_fuel_type($vehicle);
    $ulez = is_ulez($vehicle);
    // The feed writes `bodystyle`; reading `bodytype` directly dropped the body
    // box on every car whose record only carried the former.
    $bodytype = get_body_type($vehicle);
    $doors = trim((string)($vehicle['doors'] ?? ''));
    $regId = get_vehicle_reg_identifier($vehicle);
    $engineSize = intval($vehicle['enginesize'] ?? 0);
    $engineLabel = $engineSize > 0 ? (int)round($engineSize / 1000) . 'L' : '';

    $specBox = function ($value, $extra_class = '', $icon = '') {
        return '<div class="spec-box text-bg-card-d border border-card-d p-2 d-flex align-items-center gap-1' . $extra_class . '">'
            . '<strong class="value text-truncate">' . $icon . e($value) . '</strong></div>';
    };

    // The six buyers actually compare: year/reg, mileage, gearbox, fuel,
    // colour, body. Build those first, then let the extras (ULEZ, doors, style
    // trim) fill whatever room is left - an earlier version put ULEZ first and
    // sliced the list at six, which silently dropped the body style.
    $items = [];
    if ($year) $items[] = $specBox((string)$year . ($regId !== '' ? ' (' . $regId . ' reg)' : ''));
    if ($mileage) $items[] = $specBox($mileage . 'mi');
    if ($transmission) $items[] = $specBox($transmission);
    if ($engineLabel !== '' || $fuel) $items[] = $specBox(trim($engineLabel . ' ' . $fuel));
    foreach ($extraItems as $extra) {
        if (trim((string)$extra) !== '') $items[] = $specBox((string)$extra);
    }
    if ($bodytype) $items[] = $specBox($bodytype);
    $colour = trim((string)($vehicle['colour'] ?? ''));
    if ($colour !== '') $items[] = $specBox($colour);
    if ($doors !== '' && ctype_digit($doors)) $items[] = $specBox($doors . ' door');

    if (count($items) > 6) {
        $items = array_slice($items, 0, 6);
    }

    // ULEZ is a selling point, but it is the badge buyers can live without, so it
    // only goes in when one of the six slots is spare.
    if ($ulez && count($items) < 6) {
        array_unshift($items, $specBox('ULEZ Compliant', ' border-opacity-25 text-bg-ulez bg-opacity-10 border-ulez text-ulez', '<i class="fa-solid fa-fw fa-sm fa-leaf me-1"></i>'));
    }
    if (!$items) return '';

    $html = '<ul class="' . e($ulClass) . '">';
    foreach ($items as $item) {
        $html .= '<li class="col-6 col-sm-4">' . $item . '</li>';
    }
    $html .= '</ul>';
    return $html;
}

/**
 * Generate HTML for a vehicle card (mirrors live site markup)
 */
function generate_vehicle_card($vehicle, $options = []) {
    $colClass = $options['colClass'] ?? 'col-12 col-md-6 col-lg-4 col-xxl-3';

    $imageUrl = get_vehicle_image($vehicle);
    $imageCount = get_vehicle_image_count($vehicle);
    $vehicleUrl = get_vehicle_url($vehicle);
    $priceNum = format_price_number($vehicle['price'] ?? 0);
    $monthly = get_monthly_payment($vehicle);

    $year = $vehicle['year'] ?? $vehicle['modelyear'] ?? '';
    $transmission = $vehicle['transmission'] ?? '';
    $mileage = format_mileage($vehicle['mileage'] ?? 0);
    $fuel = get_fuel_type($vehicle);
    $make = $vehicle['make'] ?? '';
    $model = display_model($vehicle['model'] ?? '');
    $spec = $vehicle['spec'] ?? '';
    $fulldesc = $vehicle['fulldescription'] ?? trim($make . ' ' . $model . ' ' . $spec);
    $features = get_vehicle_key_features($vehicle, 3);
    // The feed can carry a dealer-curated "attentiongrabber" line (e.g. "PAN ROOF
    // + SAT NAV + R/CAM"). Prefer it over the auto-derived key features.
    $grabber = trim((string)($vehicle['attentiongrabber'] ?? ''));
    if ($grabber !== '') {
        // The feed ships this value HTML-encoded (some cars are double- and
        // triple-encoded, e.g. "B&amp;amp;amp;O"). Unwrap until stable so the
        // escape below renders "B&O" rather than a literal "&amp;".
        for ($gi = 0; $gi < 4; $gi++) {
            $unwrapped = html_entity_decode($grabber, ENT_QUOTES, 'UTF-8');
            if ($unwrapped === $grabber) break;
            $grabber = $unwrapped;
        }
    }
    $featureLine = $grabber !== '' ? $grabber : implode(' + ', $features);
    $ulez = is_ulez($vehicle);
    // The feed writes `bodystyle`; reading `bodytype` directly dropped the body
    // box on every car whose record only carried the former.
    $bodytype = get_body_type($vehicle);
    $doors = trim((string)($vehicle['doors'] ?? ''));
    $regId = get_vehicle_reg_identifier($vehicle);
    $engineSize = intval($vehicle['enginesize'] ?? 0);
    $engineLabel = $engineSize > 0 ? (int)round($engineSize / 1000) . 'L' : '';


    $html = '<div class="' . $colClass . '">';
    $html .= '<div class="card text-bg-card-l h-100 vehicle">';
    $html .= '<div class="position-relative">';
    $html .= '<a href="' . $vehicleUrl . '">';
    $html .= '<div class="img">';
    $html .= '<div class="Badges d-flex gap-1 position-absolute top-0 start-0 p-2 z-3">';
    $html .= '<span class="bg-secondary text-uppercase text-truncate px-2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Images">' . $imageCount . ' <i class="fa-solid fa-images"></i></span>';
    $html .= '</div>';
    $html .= '<img loading="lazy" class="img-fluid" width="640" height="427" alt="Used ' . e($make . ' ' . $model) . ' in {{TOWN}}, {{REGION}}" title="Used ' . e($make . ' ' . $model) . ' in {{TOWN}}, {{REGION}}" src="' . e($imageUrl) . '">';
    $html .= '</div>';
    $html .= '</a>';
    $html .= '</div>';
    $html .= '<div class="card-body d-flex h-100 flex-column gap-1 align-items-center">';
    $html .= '<a class="vstack gap-3" href="' . $vehicleUrl . '">';

if ($featureLine !== '') {
        $html .= '<div class="h6 opacity-75 border-bottom d-inline-block pb-2 mb-0">' . e($featureLine) . '</div>';
    }

    $html .= '<h4 class="mb-0 d-flex flex-column">';
    $html .= '<span class="fs-5 lh-sm mb-1">' . e($make . ' ' . $model) . ' For Sale</span>';
    if ($spec) {
        $html .= '<small class="fs-6 opacity-75 lh-sm">' . e($spec) . '</small>';
    }
    $html .= '</h4>';

    $html .= '<div class="d-flex flex-column mt-auto">';
    $html .= '<div class="finance-flex h3 text-secondary d-inline-flex align-items-center justify-content-center mb-0">';
    $html .= '<div class="price">';
    $html .= '<span class="d-inline-flex lh-1 align-items-center">';
    if ($priceNum === 'POA') {
        $html .= '<text>POA</text>';
    } else {
        $html .= '<text>&pound;</text>' . $priceNum;
    }
    $html .= '</span>';
    $html .= '</div>';
    if ($monthly) {
        $html .= '<div class="monthly"><span class="d-inline-flex lh-1 align-items-center">' . e($monthly) . '</span></div>';
    }
    $html .= '</div>';
    $html .= '</div>';

    $html .= get_vehicle_spec_boxes($vehicle);

    $html .= '</a>';
    $html .= '</div>';

    $waText = 'Hi, I am interested in the ' . trim(($year ? $year . ' ' : '') . $make . ' ' . $model . ' ' . $spec);
    $html .= '<div class="sl-btns d-flex flex-wrap gap-2 p-2 pt-0">';
    if (defined('DEALER_WHATSAPP') && trim((string)DEALER_WHATSAPP) !== '') {
        $html .= '<div><a class="btn btn-whatsapp text-white w-100" target="_blank" rel="noopener" href="https://wa.me/' . DEALER_WHATSAPP . '?text=' . urlencode($waText) . '">Chat</a></div>';
    }
    $html .= '<div><a class="btn btn-reserve w-100" href="' . $vehicleUrl . '">View car</a></div>';
    if (FINANCE_ENABLED) {
        $html .= '<div><a class="btn btn-finance text-white w-100" href="' . get_finance_calc_url($vehicle) . '">Finance</a></div>';
    }
    $html .= '</div>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}

/**
 * Headline finance rate and representative APR. One place, so the copy, the
 * cards and the example cannot drift apart.
 */
// Finance figures live in config.php so a dealer's rate is a one-line change.
// The fallbacks keep older builds working: Forward Motor Finance dealers quote
// 10.4% from / 19.9% representative; a dealer broking on its own FCA permission
// quotes its own published rate instead.
if (!defined('FINANCE_RATE_FROM')) define('FINANCE_RATE_FROM', '10.4');
if (!defined('FINANCE_APR_REP')) define('FINANCE_APR_REP', '19.9');
if (!defined('FINANCE_EXAMPLE_CASH_PRICE')) define('FINANCE_EXAMPLE_CASH_PRICE', 12995.00);

/**
 * Representative example. Deliberately a FIXED example: an earlier version
 * regenerated itself from whichever car was first in stock, so the cash price,
 * deposit, credit and payment all moved between visits.
 */
function get_rep_example_html() {
    $price   = FINANCE_EXAMPLE_CASH_PRICE;
    $term    = 60;
    $apr     = (float)FINANCE_APR_REP;
    $deposit = round($price * 0.10, 2);
    $credit  = $price - $deposit;
    $monthly = calculate_monthly_payment($price, $term, 10, $apr);
    $total   = $deposit + ($monthly * $term);
    $fmt = function ($n) { return '£' . number_format($n, 2, '.', ','); };

    // The lender or broker's own published wording wins where it exists. Rates and
    // representative examples are the lender's to state; a dealer site that recomputes
    // them from its own stock will sooner or later publish something the lender does not
    // recognise, and it is the dealer's name on the page.
    // No "Representative example:" lead-in when the lender's own example follows.
    $rep_tail = (defined('FINANCE_REP_EXAMPLE') && trim((string)FINANCE_REP_EXAMPLE) !== '')
        ? '' : ' Representative example:';

    if (defined('FINANCE_BROKER_DISCLOSURE') && trim((string)FINANCE_BROKER_DISCLOSURE) !== '') {
        $html = '<p class="mb-1"><b>' . e(FINANCE_BROKER_DISCLOSURE) . '</b> Rates from '
              . FINANCE_RATE_FROM . '% APR.' . $rep_tail . '</p>';
    } else {
        $firm = '';
        if (defined('DEALER_COMPANY_NAME') && trim((string)DEALER_COMPANY_NAME) !== ''
            && defined('DEALER_FCA') && trim((string)DEALER_FCA) !== '') {
            $firm = e(DEALER_COMPANY_NAME) . ' is a credit broker, not a lender, and is authorised and regulated by the Financial Conduct Authority (FRN ' . e(DEALER_FCA) . ').';
        } elseif (defined('DEALER_FCA') && trim((string)DEALER_FCA) !== '') {
            $firm = 'We are a credit broker, not a lender, and are authorised and regulated by the Financial Conduct Authority (FRN ' . e(DEALER_FCA) . ').';
        } else {
            $firm = 'We are a credit broker, not a lender.';
        }
        $html = '<p class="mb-1"><b>' . $firm . '</b> Rates from '
              . FINANCE_RATE_FROM . '% APR.' . $rep_tail . '</p>';
    }

    if (defined('FINANCE_REP_EXAMPLE') && trim((string)FINANCE_REP_EXAMPLE) !== '') {
        $html .= '<p class="mb-0"><small>' . e(FINANCE_REP_EXAMPLE) . '</small></p>';
        return $html;
    }

    $html .= '<p class="mb-0"><small>Cash price ' . $fmt($price)
           . ', deposit ' . $fmt($deposit)
           . ', total amount of credit ' . $fmt($credit)
           . ', ' . $term . ' monthly payments of ' . $fmt($monthly)
           . ', total amount payable ' . $fmt($total)
           . ', representative ' . FINANCE_APR_REP . '% APR. Finance is subject to status and '
           . 'affordability. Applicants must be 18 or over and a UK resident. Guarantees and '
           . 'indemnities may be required.</small></p>';
    return $html;
}

/**
 * Get price steps for search dropdowns (bounded by actual stock range)
 */
function get_price_steps() {
    $min = 2000;
    $max = 40000;
    $vehicles = fetch_stock();
    $prices = [];
    foreach ($vehicles as $v) {
        $p = floatval($v['price'] ?? 0);
        if ($p > 0) $prices[] = $p;
    }
    if (count($prices) > 0) {
        $min = floor(min($prices) / 1000) * 1000;
        $max = ceil(max($prices) / 1000) * 1000;
    }
    $steps = [2000, 3000, 4000, 5000, 6000, 7000, 8000, 9000, 10000, 12000, 14000, 16000, 18000, 20000, 25000, 30000, 35000, 40000, 50000, 60000, 70000, 80000, 90000, 100000];
    $out = [];
    foreach ($steps as $s) {
        if ($s < $min) continue;
        if ($s > $max) break;
        $out[] = $s;
    }
    return count($out) > 0 ? $out : [2000, 3000];
}

/**
 * Get the actual price range across stock as [min, max]
 */
function get_stock_price_range($vehicles = null) {
    if ($vehicles === null) $vehicles = fetch_stock();
    $prices = [];
    foreach ($vehicles as $v) {
        $p = floatval($v['price'] ?? 0);
        if ($p > 0) $prices[] = $p;
    }
    if (count($prices) === 0) return [0, 0];
    return [min($prices), max($prices)];
}

/**
 * Build a fully-qualified canonical URL for the current request (https forced unless local).
 * UI-only parameters (reserve, tracking) are stripped so ?reserve=1 never becomes a
 * second canonical address for the same page.
 */
function current_url() {
    $scheme = 'https://';
    if (in_array(($_SERVER['HTTP_HOST'] ?? ''), ['127.0.0.1', 'localhost'], true) || strpos($_SERVER['HTTP_HOST'] ?? '', '127.0.0.1') === 0) {
        $scheme = 'http://';
    }
    if (LIVE_DOMAIN) {
        $out = $scheme . LIVE_DOMAIN . $_SERVER['REQUEST_URI'];
    } else {
        $out = $scheme . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI'];
    }

    $qpos = strpos($out, '?');
    if ($qpos !== false) {
        $keep = [];
        foreach (explode('&', substr($out, $qpos + 1)) as $pair) {
            if ($pair === '') continue;
            $name = urldecode(explode('=', $pair, 2)[0]);
            if ($name === 'reserve' || $name === 'gclid' || $name === 'fbclid' ||
                strpos($name, 'utm_') === 0 || strpos($name, 'mc_') === 0) continue;
            $keep[] = $pair;
        }
        $out = substr($out, 0, $qpos) . ($keep ? '?' . implode('&', $keep) : '');
    }
    return $out;
}

/**
 * Live base URL used for share/WhatsApp links (https forced)
 */
function site_base_url() {
    if (LIVE_DOMAIN) return 'https://' . LIVE_DOMAIN;
    $scheme = (in_array(($_SERVER['HTTP_HOST'] ?? ''), ['127.0.0.1', 'localhost'], true) || strpos($_SERVER['HTTP_HOST'] ?? '', '127.0.0.1') === 0) ? 'http://' : 'https://';
    return rtrim($scheme . ($_SERVER['HTTP_HOST'] ?? 'localhost'), '/');
}

/**
 * Finance calculator URL used for "Adjust Finance" / Finance CTAs
 */
function get_finance_calc_url($vehicle = null) {
    if (CODEWEAVERS_URL) return CODEWEAVERS_URL;
    if (LIVE_DOMAIN) return site_base_url() . '/finance.php';
    return '/finance.php';
}

/**
 * Normalise whitespace in a user-supplied name
 */
function format_review_name($name) {
    return trim(preg_replace('/\s+/', ' ', (string)$name));
}

/**
 * Fix encoding defects that leak from the feed into descriptions:
 * over-encoded HTML entities (&amp;amp;amp; -> &), escape sequences that lost
 * their backslash (u00a399 -> £99) and literal \uXXXX sequences.
 */
function normalize_description($text) {
    $text = (string)$text;

    // Entities arrive encoded more than once; decode until nothing changes.
    for ($i = 0; $i < 5; $i++) {
        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($decoded === $text) break;
        $text = $decoded;
    }

    $char_for = function ($hex) {
        $chr = @mb_chr(hexdec($hex), 'UTF-8');
        if ($chr === false || preg_match('/[0-9a-z]/i', $chr)) return '';
        return $chr;
    };

    // u00a399 -> £99 (never rewrites a plain letter or digit)
    $text = preg_replace_callback('/(?<![\\\\&])u([0-9a-fA-F]{4})/', function ($m) use ($char_for) {
        return $char_for($m[1]) ?: $m[0];
    }, $text);

    // \uXXXX -> the character it names
    return preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($m) use ($char_for) {
        return $char_for($m[1]) ?: $m[0];
    }, $text);
}

/**
 * Present a brand name the way the marque styles itself (BMW, Mercedes-Benz, Škoda…)
 */
/**
 * Model names arrive from the feed in caps ("RANGE ROVER SPORT") and look like
 * shouting in headings. Title-case only all-caps values so feeds that already
 * send "Range Rover Sport" are untouched.
 */
function display_model($model) {
    $model = trim((string)$model);
    if ($model === '' || strtoupper($model) !== $model) return $model;
    $out = ucwords(strtolower($model));
    // Keep the shapes that are acronyms or alphanumerics as the feed sent them.
    return preg_replace_callback('/\b[a-z]{1,3}\d+[a-z]?\b/i', function ($m) { return strtoupper($m[0]); }, $out);
}

function display_make($make) {
    $map = [
        'bmw' => 'BMW',
        'mini' => 'MINI',
        'ds' => 'DS',
        'mercedes' => 'Mercedes-Benz',
        'skoda' => 'Škoda',
    ];
    $key = strtolower(trim((string)$make));
    if (isset($map[$key])) return $map[$key];
    return (string)$make;
}

/**
 * Get cache expiry info
 */
function get_cache_info() {
    if (file_exists(CACHE_FILE)) {
        $cacheData = json_decode(file_get_contents(CACHE_FILE), true);
        if (isset($cacheData['timestamp'])) {
            $expiresIn = CACHE_TTL - (time() - $cacheData['timestamp']);
            if ($expiresIn > 0) {
                $minutes = ceil($expiresIn / 60);
                return 'Data cached - refreshes in ' . $minutes . ' minutes';
            }
            return 'Cache expired - refreshing...';
        }
    }
    return '';
}

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Render a page hero banner (matches live site hero-wrap structure)
 */
function render_page_hero($img, $title, $subtitle) {
    $src = '/assets/img/hero/webp/' . $img . '-1920.webp';
    $srcset = '/assets/img/hero/webp/' . $img . '-1920.webp 1920w, /assets/img/hero/webp/' . $img . '-1280.webp 1280w';
    echo '<section id="hero-wrap" class="position-relative overflow-hidden">';
    echo '<div id="hero" class="cover-50">';
    echo '<img src="' . $src . '" sizes="100vw" srcset="' . $srcset . '" width="1920" height="800" class="w-100 h-100 d-block object-fit-cover" alt="">';
    echo '</div>';
    echo '<div class="position-absolute d-flex justify-content-center align-items-center h-100 w-100 top-0 caption-wrap px-2">';
    echo '<div class="hero-caption text-center text-white z-2">';
    echo '<h1 class="mb-0 text-balance">' . e($title) . '<span class="opacity-75 d-block fs-5"> ' . e($subtitle) . '</span></h1>';
    echo '</div>';
    echo '</div>';
    echo '</section>';
}

/**
 * Opening hours, in minutes, from the single source in config.php.
 * Returns [1 => [open, close], ...] with 1 = Monday.
 */
function dealer_hours_minutes() {
    $src = defined('DEALER_HOURS') ? DEALER_HOURS : [
        1 => ['08:00', '18:00'], 2 => ['08:00', '18:00'], 3 => ['08:00', '18:00'],
        4 => ['08:00', '18:00'], 5 => ['08:00', '18:00'],
        6 => ['09:00', '17:00'], 7 => ['10:00', '16:00'],
    ];
    $out = [];
    foreach ($src as $day => $span) {
        // Closed day: null, or a pair of empty strings. Skipped, so the "are we
        // open" test and the schema both treat it as not open rather than 00:00.
        if (!is_array($span) || count($span) < 2) continue;
        [$open, $close] = array_values($span);
        if ($open === '' || $close === '' || $open === null || $close === null) continue;
        $out[(int)$day] = [
            ((int)substr($open, 0, 2)) * 60 + (int)substr($open, 3, 2),
            ((int)substr($close, 0, 2)) * 60 + (int)substr($close, 3, 2),
        ];
    }
    return $out;
}

/** "08:00" -> "08:00 am", "20:00" -> "08:00 pm" */
function hours_label($hhmm) {
    $h = (int)substr($hhmm, 0, 2);
    $m = substr($hhmm, 3, 2);
    $suffix = $h >= 12 ? 'pm' : 'am';
    $h12 = $h % 12; if ($h12 === 0) $h12 = 12;
    return sprintf('%02d:%s %s', $h12, $m, $suffix);
}

/**
 * The three-row hours summary shown in the footer and the contact aside.
 * Weekdays collapse to one row only when they are genuinely identical.
 */
function render_hours_rows($tag = 'div') {
    $src = defined('DEALER_HOURS') ? DEALER_HOURS : [];
    if (!$src) return;
    $weekday_same = true;
    for ($d = 2; $d <= 5; $d++) {
        if (($src[$d] ?? null) !== ($src[1] ?? null)) { $weekday_same = false; break; }
    }
    $row = function ($label, $open, $close) use ($tag) {
        $closed = ($open === null || $close === null || $open === '' || $close === '');
        $text = $closed ? 'Closed' : hours_label($open) . ' - ' . hours_label($close);
        echo '<' . $tag . ' class="row g-3"><div class="col-6 days"><div class="day opacity-75">'
            . e($label) . '</div></div><div class="col-6 times"><div class="time text-end fw-bold">'
            . e($text) . '</div></div></' . $tag . '>';
    };
    $span = function ($d) use ($src) {
        $s = $src[$d] ?? null;
        return (is_array($s) && count($s) >= 2) ? array_values($s) + [0 => null, 1 => null] : [null, null];
    };
    if ($weekday_same) {
        [$o, $c] = $span(1);
        $row('Monday - Friday', $o, $c);
    } else {
        $names = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'];
        foreach ($names as $d => $n) { [$o, $c] = $span($d); $row($n, $o, $c); }
    }
    [$o, $c] = $span(6); $row('Saturday', $o, $c);
    [$o, $c] = $span(7); $row('Sunday', $o, $c);
}

/**
 * Render the contact details + opening hours aside cards
 */
function render_aside() {
    $hours = dealer_hours_minutes();
    $now = new DateTime('now', new DateTimeZone('Europe/London'));
    $dow = (int)$now->format('N');
    $t = (int)$now->format('G') * 60 + (int)$now->format('i');
    $is_open = isset($hours[$dow]) && $t >= $hours[$dow][0] && $t < $hours[$dow][1];

    echo '<div id="aside" class="sticky-lg-top vstack gap-3">';
    echo '<div class="card text-bg-primary"><div class="card-body">';
    echo '<div class="h5 mb-2">Contact Details</div>';
    echo '<div class="vstack gap-2">';
    echo '<a href="https://www.google.com/maps/search/?api=1&query=' . urlencode(DEALER_ADDRESS) . '" class="d-inline-flex contact-address" target="_blank" rel="noopener"><i class="fa-solid fa-fw fa-location-dot flex-shrink-0 me-2 mt-1 text-secondary"></i><span>' . DEALER_ADDRESS . '</span></a>';
    echo '<a href="tel:' . e(DEALER_PHONE_TEL) . '"><i class="fa-solid fa-fw fa-phone text-secondary me-2"></i>Telephone: ' . e(DEALER_PHONE) . '</a>';
    if (defined('DEALER_MOBILE') && DEALER_MOBILE !== '') {
        echo '<a href="tel:' . e(DEALER_MOBILE_TEL) . '"><i class="fa-solid fa-fw fa-mobile-screen text-secondary me-2"></i>Mobile: ' . e(DEALER_MOBILE) . '</a>';
    }
    echo '<a href="mailto:' . DEALER_EMAIL . '"><i class="fa-solid fa-fw fa-envelope text-secondary me-2"></i>' . DEALER_EMAIL . '</a>';
    echo '</div>';
    // Social block: only render the divider and heading when the dealer actually has
    // handles. new-dealer.sh blanks the constants it was not given, so this is the
    // difference between a link list and an empty panel headed "Social Media".
    $social_html = dsc_social_links_html();
    if ($social_html !== '') {
        echo '<div class="divider border-bottom border-white border-opacity-10 my-3"></div>';
        echo '<div class="h5 mb-2">Social Media</div>';
        echo '<span class="social">' . $social_html . '</span>';
    }
    echo '</div></div>';
    echo '<div class="card text-bg-primary-l"><div class="card-body">';
    echo '<div class="opening-hours"><div class="department-hours mb-2">';
    echo '<div class="is-open-container">';
    if ($is_open) {
        echo '<div class="ph-open-state p-1 fw-bold px-3 text-uppercase d-inline-block">We are Open</div>';
    } else {
        echo '<div class="ph-open-state is-closed p-1 fw-bold px-3 text-uppercase d-inline-block">We are Closed</div>';
    }
    echo '</div>';
    echo '<div class="vstack gap-3 my-3 small">';
    render_hours_rows();
    echo '</div>';
    echo '<p class="small opacity-75 mb-0">Viewing by appointment only.</p>';
    echo '</div></div>';
    echo '</div></div>';
    echo '</div>';
}

/**
 * GDPR consent checkbox used on enquiry forms
 */
function render_consent_checkbox() {
    echo '<div class="form-check mb-0">'
        . '<input class="form-check-input" type="checkbox" name="consent" value="1" required id="consentCheckbox">'
        . '<label class="form-check-label small opacity-75" for="consentCheckbox">I agree that {{DEALER_NAME}} can contact me about my enquiry. <a class="link-underline-secondary link-offset-3" href="/privacy.php">Privacy Policy</a></label>'
        . '</div>';
}

/**
 * Replace individual staff names in review copy so no-one is personally identified
 */
function scrub_review_text($t) {
    $t = (string)$t;
    $t = preg_replace('/\b(?:adam|stan)\s*(?:and|&|,|\/)\s*(?:adam|stan)\b/i', 'the team', $t);
    $t = preg_replace('/\badam\b|\bstan\b/i', 'the team', $t);
    return $t;
}

/**
 * Get the reviews data (title, name, source, date, text)
 */
/**
 * Normalise the Carro review webservice payload into what the template renders.
 *
 * Shape from the service (one object per review):
 *   {"name": "Sarah Johnson", "vehicle": "BMW 3 Series", "rating": 5, "comment": "..."}
 * `source` and `date` appear on newer records and are optional.
 *
 * Kept as its own function so it can be tested against a payload without
 * publishing anything: see tools/test_reviews.php.
 */
function normalise_reviews($raw) {
    if (!is_array($raw)) return [];

    $out = [];
    foreach ($raw as $r) {
        if (!is_array($r)) continue;

        $name    = trim((string)($r['name'] ?? ''));
        $vehicle = trim((string)($r['vehicle'] ?? ''));
        $text    = trim((string)($r['comment'] ?? $r['text'] ?? ''));
        $title   = trim((string)($r['title'] ?? ''));

        // A review with no words is not a review. Never invent one to fill the gap.
        if ($text === '') continue;

        $out[] = [
            'title'   => scrub_review_text($title),
            'name'    => scrub_review_text($name),
            'vehicle' => scrub_review_text($vehicle),
            'text'    => scrub_review_text($text),
            'source'  => trim((string)($r['source'] ?? '')),
            'date'    => trim((string)($r['date'] ?? '')),
            'rating'  => max(1, min(5, (int)($r['rating'] ?? 5))),
        ];
    }
    return $out;
}

/**
 * The reviews the site publishes.
 *
 * data/reviews.json is the curated set - verbatim copies of reviews on the
 * dealer's Google profile, taken from a Pleper export with the reviewer's name,
 * star rating and text exactly as posted. Edit that file to change the page;
 * it is deliberately not generated, so nothing can appear on the page that
 * nobody wrote.
 *
 * When the review manager (Mike's getreviews.php) carries the full set with
 * dates, swap this for fetch_reviews(CARRO_DEALER_ID): both return the same
 * shape, and the page renders either without changes.
 */
function site_reviews() {
    $file = __DIR__ . '/data/reviews.json';
    if (is_file($file)) {
        $rows = json_decode((string)file_get_contents($file), true);
        if (is_array($rows) && $rows) return normalise_reviews($rows);
    }
    return fetch_reviews(CARRO_DEALER_ID);
}

/**
 * Reviews for a dealer, cached for six hours.
 *
 * Returns an empty array when the dealer has none, when the service says
 * "No data", or when it is unreachable. It never falls back to a bundled list:
 * the page renders an honest empty state instead. Publishing reviews nobody
 * wrote is banned under the Digital Markets, Competition and Consumers Act 2024,
 * and a fallback list is the easiest way to do it by accident.
 */
function fetch_reviews($did) {
    $dir = __DIR__ . '/cache';
    $file = $dir . '/reviews-' . (int)$did . '.json';
    $ttl = 21600;

    if (is_file($file) && (time() - filemtime($file)) < $ttl) {
        $cached = json_decode((string)file_get_contents($file), true);
        if (is_array($cached)) return normalise_reviews($cached);
    }

    $url = 'https://api.carro.systems/carro/CarroApp/API/websitetools/getreviews.php?did=' . (int)$did;
    $response = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 15]]));

    if ($response === false) {
        // Fall back to a stale cache rather than to invented content.
        if (is_file($file)) {
            $stale = json_decode((string)file_get_contents($file), true);
            if (is_array($stale)) return normalise_reviews($stale);
        }
        return [];
    }

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        // "No data" is a plain string, not JSON - the review manager is empty.
        // Fall back to the curated set transcribed from the Google profile, so
        // the page shows real reviews rather than nothing while the manager is
        // being populated. See data/reviews.json - that file is the editable
        // copy, and Jon should check it against the profile before go-live.
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents($file, '[]', LOCK_EX);
        return [];
    }

    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    @file_put_contents($file, json_encode(array_values($decoded)), LOCK_EX);
    return normalise_reviews($decoded);
}

/**
 * Handle a POSTed enquiry form and return true/false, or null if not a POST
 */
function handle_enquiry() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return null;

    // Server-side reCAPTCHA v3 score check (only when a secret key is configured)
    if (RECAPTCHA_SECRET_KEY) {
        $token = trim($_POST['g-recaptcha-response'] ?? '');
        if ($token === '') return false;
        $verify = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'secret' => RECAPTCHA_SECRET_KEY,
                    'response' => $token,
                    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ]),
            ],
        ]));
        $result = $verify ? json_decode($verify, true) : [];
        if (empty($result['success'])) return false;
    }

    $name = trim($_POST['Name'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    // PHP rewrites spaces and dots in posted field names to underscores, so the
    // "Phone Number" input actually arrives as "Phone_Number".
    $phone = trim($_POST['Phone_Number'] ?? ($_POST['Phone Number'] ?? ($_POST['Phone'] ?? '')));
    $message = trim($_POST['Message'] ?? '');
    $subject = trim($_POST['Subject'] ?? 'Website Enquiry');

    // GDPR consent checkbox required before we can process an enquiry
    if (empty($_POST['consent'])) return false;

    $body = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message\n\n";
    $body .= "---\nSubmitted from " . ($_SERVER['HTTP_HOST'] ?? '') . $_SERVER['REQUEST_URI'] . "\n";
    $headers = "From: " . DEALER_EMAIL . "\r\n";
    if ($email) $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return @mail(DEALER_EMAIL, $subject, $body, $headers);
}

/**
 * FAQ content for the stock listing page (also emitted as FAQPage schema).
 * Returns array of ['q' => text, 'a' => HTML].
 */
function get_stock_faqs($make = '') {
    $plural = $make !== '' ? make_plural_label($make) : 'cars';
    $make_note = $make !== '' ? 'We stock a range of ' . htmlspecialchars($plural, ENT_QUOTES, 'UTF-8') . ' at our {{TOWN}} showroom, and new arrivals land regularly.' : 'Our {{TOWN}} showroom holds a constantly updating range of family cars, SUVs, hatchbacks and 7-seaters, with new arrivals landing regularly.';

    $faqs = [
        [
            'q' => 'Do you deliver vehicles to my home?',
            'a' => 'Delivery can be arranged by agreement. Please <a href="/contact.php">contact us</a> with your postcode and we will confirm the options and cost before you buy.',
        ],
    ];

    if (FINANCE_ENABLED) {
        $faqs[] = [
            'q' => 'Can I get finance on a used car from {{DEALER_NAME}}?',
            'a' => 'Yes. We work with a range of finance providers to offer competitive <a href="/finance.php">car finance</a>, with finance available from ' . FINANCE_RATE_FROM . '% APR. Rates depend on your circumstances, so call us for a quick, no-obligation quote.',
        ];
    }

    // The warranty answer is the dealer's product, not the template's: only ask and
    // answer it when the config says they offer one.
    if (dsc_warranty_months() > 0) {
        $faqs[] = [
            'q' => 'Does every car come with a warranty?',
            'a' => 'Every vehicle comes with a minimum ' . dsc_warranty_months() . '-month warranty'
                 . (dsc_warranty_options() !== '' ? ', with ' . e(dsc_warranty_options()) . ' available' : '')
                 . '. Find out more on our <a href="/warranty.php">warranty</a> page.',
        ];
    }

    return array_merge($faqs, [
        [
            'q' => 'What is the price range of your current stock?',
            'a' => 'Our stock ranges from around ' . htmlspecialchars(get_display_price(get_stock_price_range()[0]), ENT_QUOTES, 'UTF-8') . ' to ' . htmlspecialchars(get_display_price(get_stock_price_range()[1]), ENT_QUOTES, 'UTF-8') . ', covering economical small cars through to family SUVs and premium models.',
        ],
        [
            'q' => 'Can I part-exchange or sell my current car?',
            'a' => 'Yes. We offer competitive part-exchange and will buy your car outright, whether or not you buy from us. Use our <a href="/sell-your-car.php">Sell Your Car</a> form and we will price it fairly.',
        ],
        [
            'q' => 'Are your used cars inspected and safe?',
            'a' => $make_note . ' Every car is HPI checked and given a multi-point inspection before sale, so you can buy with confidence.',
        ],
    ]);
}

/**
 * Price display helper: integer/bool-safe £ formatting.
 */
function get_display_price($value) {
    return '£' . number_format((float)$value);
}

/**
 * Build an FAQPage JSON-LD script tag from a ['q' => ..., 'a' => ...] list.
 */
function faq_jsonld($faqs) {
    $payload = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($f['a']))]];
        }, $faqs),
    ];
    return '<script type="application/ld+json">' . json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}

/**
 * Cache-busting query string for a local asset (returns "?v=<file mtime>").
 * Static files are served with no Cache-Control, so browsers heuristically keep
 * an old copy; changing the URL whenever the file is edited forces a fresh fetch.
 */
function asset_version($path) {
    $m = @filemtime(__DIR__ . '/' . ltrim((string)$path, '/'));
    return $m ? '?v=' . $m : '';
}

/**
 * Render a Bootstrap accordion section (visible FAQ content for humans + crawlers).
 */
function render_faq_section($faqs, $heading = 'Frequently Asked Questions', $intro = '', $id = 'faq') {
    if (!$faqs) return '';
    $html = '<section id="' . e($id) . '-faqs" class="py-4 py-lg-5 text-bg-light">' . "\n";
    $html .= '    <div class="container">' . "\n";
    $html .= '        <div class="row justify-content-center">' . "\n";
    $html .= '            <div class="col-lg-8">' . "\n";
    $html .= '                <div class="text-center mb-4">' . "\n";
    $html .= '                    <h2 class="fs-3 mb-2">' . e($heading) . '</h2>' . "\n";
    if ($intro !== '') $html .= '                    <p class="opacity-75 mb-0">' . e($intro) . '</p>' . "\n";
    $html .= '                </div>' . "\n";
    $html .= '                <div class="accordion" id="' . e($id) . '-accordion">' . "\n";
    foreach ($faqs as $fi => $faq) {
        $open = $fi === 0;
        $html .= '                    <div class="accordion-item">' . "\n";
        $html .= '                        <h3 class="accordion-header" id="' . e($id) . '-head-' . $fi . '">' . "\n";
        $html .= '                            <button class="accordion-button ' . ($open ? '' : 'collapsed') . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . e($id) . '-body-' . $fi . '" aria-expanded="' . ($open ? 'true' : 'false') . '" aria-controls="' . e($id) . '-body-' . $fi . '">' . e($faq['q']) . '</button>' . "\n";
        $html .= '                        </h3>' . "\n";
        $html .= '                        <div id="' . e($id) . '-body-' . $fi . '" class="accordion-collapse collapse ' . ($open ? 'show' : '') . '" aria-labelledby="' . e($id) . '-head-' . $fi . '" data-bs-parent="#' . e($id) . '-accordion">' . "\n";
        $html .= '                            <div class="accordion-body">' . $faq['a'] . '</div>' . "\n";
        $html .= '                        </div>' . "\n";
        $html .= '                    </div>' . "\n";
    }
    $html .= '                </div>' . "\n";
    $html .= '            </div>' . "\n";
    $html .= '        </div>' . "\n";
    $html .= '    </div>' . "\n";
    $html .= '</section>' . "\n";
    return $html;
}

/**
 * Vehicle technical specification block from the Carro techspec endpoint, or '' when
 * there is nothing to show. Returns '' for an empty/unknown reg, for the endpoint's
 * "unavailable" response, and for responses that come back with no values (every
 * field rendered as "--") so the Specification tab is never offered empty.
 * Raw responses are cached for 6 hours to keep the VDP off the upstream network.
 */
function get_vehicle_techspec($regno) {
    $regno = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$regno));
    if ($regno === '') return '';

    $dir = __DIR__ . '/cache/techspec';
    $file = $dir . '/' . sha1($regno) . '.html';
    $ttl = 21600;
    $html = '';

    if (is_file($file) && (time() - filemtime($file)) < $ttl) {
        $html = (string)file_get_contents($file);
    } else {
        $url = 'https://app.carro.systems/carro/CarroApp/API/websitetools/vehicle-techspec.php?regno=' . rawurlencode($regno);
        $ctx = stream_context_create(['http' => ['timeout' => 15]]);
        $html = (string)@file_get_contents($url, false, $ctx);
        if ($html !== '') {
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            @file_put_contents($file, $html, LOCK_EX);
        } elseif (is_file($file)) {
            $html = (string)file_get_contents($file); // keep serving the last good copy
        }
    }

    if ($html === '') return '';
    if (stripos($html, 'Vehicle specification unavailable') !== false) return '';
    if (!preg_match('/data-vt-value="[^"]+"/', $html)) return '';

    return strip_empty_techspec_items($html);
}

/**
 * The upstream tech-spec fragment renders every field it does not hold as "--",
 * so a car without urban/extra-urban figures, 0-62 or peak-power rpm prints about
 * forty dashes across the Specification tab. Drop those items; if nothing with a
 * real value is left, return '' so the tab is not offered at all.
 */
function strip_empty_techspec_items($html) {
    $kept = preg_replace_callback(
        '#<div class="vt-item[^"]*"[^>]*>.*?</div>\s*</div>\s*</div>#s',
        function ($m) {
            $block = $m[0];
            // A value that is only dashes, or an empty counter, carries no information.
            if (preg_match('/data-vt-value="(?:\s*--\s*|\s*)"\s*>/i', $block)) return '';
            // The endpoint fills the VED band with the fuel type ("Tax Band: Petrol").
            // Publishing that as a tax band is wrong data, so the row is dropped
            // rather than relabelled - fuel is already in the vehicle summary.
            if (preg_match('/Tax Band:\s*(?:Petrol|Diesel|Hybrid|Electric)\b/i', $block)) return '';
            if (preg_match('/<i class="vt-counter[^"]*"[^>]*>\s*--\s*<\/i>/i', $block)) return '';
            return $block;
        },
        $html
    );
    if ($kept === null) return $html;

    // Also drop any bare "--" left in a label/value span.
    $kept = preg_replace('#<(span|div)[^>]*class="vt-(?:value|label)"[^>]*>\s*--\s*</\1>#i', '', $kept);

    // If nothing real survives, offer no Specification tab.
    if (!preg_match('/data-vt-value="(?!\s*--\s*")([0-9][^"]*)"/', $kept)
        && substr_count($kept, '--') > substr_count($kept, 'data-vt-value')) {
        return '';
    }
    return $kept;
}
