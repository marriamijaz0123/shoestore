<?php
// fix_specific_kids.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

$updates = [
    'Easy-Strap Sneakers' => 'https://images.pexels.com/photos/5559670/pexels-photo-5559670.jpeg?auto=compress&cs=tinysrgb&w=600', // Clear sneaker shot
    'Sunny Sandals' => 'https://images.pexels.com/photos/1667077/pexels-photo-1667077.jpeg?auto=compress&cs=tinysrgb&w=600' // Cute sandals
];

foreach ($products as &$p) {
    if (isset($updates[$p['name']])) {
        $p['image'] = $updates[$p['name']];
        $p['images'] = [$p['image'], $p['image'], $p['image']];
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Updated specific kid shoes with new images.";
?>
