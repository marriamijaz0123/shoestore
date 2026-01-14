<?php
// unify_slider_images.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

if (!$products) {
    die("Error reading products.json");
}

foreach ($products as &$p) {
    // Set the gallery to be the main image repeated 3 times
    $p['images'] = [
        $p['image'],
        $p['image'],
        $p['image']
    ];
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Updated " . count($products) . " products. All sliders now use the main image repeated 3 times.";
?>
