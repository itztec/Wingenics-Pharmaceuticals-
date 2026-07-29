<?php
// Shared Company Data & Products Repository
require_once __DIR__ . '/admin/data/db-helper.php';

$companyName = "Wingenics Pharmaceuticals LLP";
$phoneDisplay = "+91 74785 00583";
$phoneRaw = "917478500583";
$email = "wingenicspharma@gmail.com";
$address = "82/1/A, Naskar Para Road, Putiary, Kolkata - 700041";
$hours = "11:00 AM - 5:00 PM";

// Load products dynamically from admin data store
$rawProducts = get_all_products();
$products = [];

foreach ($rawProducts as $p) {
    if (isset($p['id'])) {
        $products[$p['id']] = $p;
    }
}

// Helper to generate WhatsApp URL
function getWhatsAppLink($medName, $phoneRaw) {
    $msg = "Hello Wingenics Pharmaceuticals LLP,\n\nI would like to know more about this medicine.\n\nMedicine Name: " . $medName . "\n\nPlease share price and availability.\n\nThank you.";
    return "https://wa.me/" . $phoneRaw . "?text=" . rawurlencode($msg);
}
?>
