<?php
/**
 * {{DEALER_NAME}} - Stock Feed JSON Endpoint
 * 
 * Returns vehicle stock data as JSON with server-side caching.
 * Called by frontend JS for AJAX requests.
 */
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$vehicles = fetch_stock();
echo json_encode($vehicles);
?>
