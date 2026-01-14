<?php
// fix_missing_images.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

$targets = [
    'Midnight Derby' => ['keywords' => 'men,shoes,leather', 'id' => 6],
    'Suede Loafer' => ['keywords' => 'shoes,loafer', 'id' => 5],
    'Leather Ankle Boot' => ['keywords' => 'women,boots,leather', 'id' => 12],
    'Gold Party Heel' => ['keywords' => 'heels,gold,fashion', 'id' => 13],
    'Active Trainer' => ['keywords' => 'running,shoes,sneaker', 'id' => 14],
    'Tiny Toddler Boot' => ['keywords' => 'kid,shoes,boots', 'id' => 16],
    'Velcro Runner' => ['keywords' => 'kid,sneaker', 'id' => 17],
    'Mini Sport' => ['keywords' => 'kid,sport,shoes', 'id' => 18]
];

foreach ($products as &$p) {
    if (array_key_exists($p['name'], $targets)) {
        $t = $targets[$p['name']];
        $lock = $t['id'] * 100; // unique seed
        
        // Use LoremFlickr as requested "other source"
        // It provides reliable placeholder images
        $baseUrl = "https://loremflickr.com/600/600/" . $t['keywords'];
        
        $p['image'] = $baseUrl . "?lock=" . $lock;
        $p['images'] = [
            $baseUrl . "?lock=" . $lock,
            $baseUrl . "?lock=" . ($lock + 1),
            $baseUrl . "?lock=" . ($lock + 2)
        ];
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Fixed images for specific products using LoremFlickr.";
?>
