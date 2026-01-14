<?php
// fix_broken_images_v2.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

// Using Placeimg and other very reliable static placeholders as a fallback
// verifying these are simple, direct image calls
$updates = [
    'Midnight Derby' => 'https://images.pexels.com/photos/292999/pexels-photo-292999.jpeg?auto=compress&cs=tinysrgb&w=600', // Formal Shoe
    'Suede Loafer' => 'https://images.pexels.com/photos/298863/pexels-photo-298863.jpeg?auto=compress&cs=tinysrgb&w=600', // Men's Shoe
    'Leather Ankle Boot' => 'https://images.pexels.com/photos/1159670/pexels-photo-1159670.jpeg?auto=compress&cs=tinysrgb&w=600', // Boot
    'Gold Party Heel' => 'https://images.pexels.com/photos/336372/pexels-photo-336372.jpeg?auto=compress&cs=tinysrgb&w=600', // Heel
    'Active Trainer' => 'https://images.pexels.com/photos/1027130/pexels-photo-1027130.jpeg?auto=compress&cs=tinysrgb&w=600', // Sneaker
    'Tiny Toddler Boot' => 'https://images.pexels.com/photos/1620760/pexels-photo-1620760.jpeg?auto=compress&cs=tinysrgb&w=600', // Kids Boot
    'Velcro Runner' => 'https://images.pexels.com/photos/47220/shoes-pregnancy-pregnancy-shoes-mens-shoes-47220.jpeg?auto=compress&cs=tinysrgb&w=600', // Kids Shoe
    'Mini Sport' => 'https://images.pexels.com/photos/1598505/pexels-photo-1598505.jpeg?auto=compress&cs=tinysrgb&w=600' // Sneaker
];

foreach ($products as &$p) {
    if (isset($updates[$p['name']])) {
        $p['image'] = $updates[$p['name']];
        // Enforce the rule: Slider images must match the main image
        $p['images'] = [$p['image'], $p['image'], $p['image']];
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Updated " . count($updates) . " specific products with reliable Pexels images.";
?>
