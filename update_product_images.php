<?php
// update_product_images.php
$file = __DIR__ . '/database/json_data/products.json';

// A diverse list of high-quality shoe images from Unsplash
$imagePool = [
    'Men' => [
        'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1520639885833-92c51bda163e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1542838132-92c53338571e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1533279159273-0230230c1445?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1603792803173-d8c3b1e2b0f2?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1594637046776-be117769502f?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1584735174165-5c749379f566?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80', // Canvas
        'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?auto=format&fit=crop&w=600&q=80', // Oxford
        'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=600&q=80', 
        'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80'
    ],
    'Women' => [
        'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1542838132-92c53338571e?auto=format&fit=crop&w=600&q=80', // Boots
        'https://images.unsplash.com/photo-1552346154-21d32810cb97?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=600&q=80', // Bow
        'https://images.unsplash.com/photo-1515347619252-60a4bdad8880?auto=format&fit=crop&w=600&q=80', // Espadrille
        'https://images.unsplash.com/photo-1551107696-a4bc610cc778?auto=format&fit=crop&w=600&q=80', // Boots
        'https://images.unsplash.com/photo-1496171367470-9ed9a91ea931?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1542838132-92c53338571e?auto=format&fit=crop&w=600&q=80', // Suede
        'https://images.unsplash.com/photo-1596702892301-f513a070197c?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=600&q=80', // Flats
        'https://images.unsplash.com/photo-1596702892301-f513a070197c?auto=format&fit=crop&w=600&q=80', // Lace
        'https://images.unsplash.com/photo-1551107696-a4bc610cc778?auto=format&fit=crop&w=600&q=80', // Trainers
        'https://images.unsplash.com/photo-1554568218-0f1715e72254?auto=format&fit=crop&w=600&q=80'
    ],
    'High Heels' => [
        'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1549416801-65369c02d7df?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1515347619252-60a4bdad8880?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1582587391740-58074d289196?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519033090022-b89892c556dc?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1596702892301-f513a070197c?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?auto=format&fit=crop&w=600&q=80', // Royal
        'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80', // Velvet
        'https://images.unsplash.com/photo-1515347619252-60a4bdad8880?auto=format&fit=crop&w=600&q=80', // Gold
        'https://images.unsplash.com/photo-1551107696-a4bc610cc778?auto=format&fit=crop&w=600&q=80', // Night
        'https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?auto=format&fit=crop&w=600&q=80', // Sparkle
        'https://images.unsplash.com/photo-1515347619252-60a4bdad8880?auto=format&fit=crop&w=600&q=80', // Party
        'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=600&q=80'
    ],
    'Kids' => [
        'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1579338909241-e68526bc2a2d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80', // Light up
        'https://images.unsplash.com/photo-1584735174165-5c749379f566?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1579338909241-e68526bc2a2d?auto=format&fit=crop&w=600&q=80', // Toddler
        'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80', // Rainbow
        'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80', // Sporty
        'https://images.unsplash.com/photo-1519076976370-4c6535c9e477?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1465829293146-5654324d55ce?auto=format&fit=crop&w=600&q=80'
    ]
];

$products = json_decode(file_get_contents($file), true);

if (!$products) {
    die("Error decoding products.");
}

$counter = 0;
foreach ($products as &$p) {
    $cat = $p['category'];
    if (!isset($imagePool[$cat])) continue;
    
    // Assign a unique main image from pool based on index to ensure variety
    // Using modulo to loop if we run out of unique images
    $poolSize = count($imagePool[$cat]);
    $imgIndex = $counter % $poolSize;
    $p['image'] = $imagePool[$cat][$imgIndex];
    
    // Assign 3 distinct images for the gallery
    $p['images'] = [];
    $p['images'][] = $p['image']; // Main image is first
    
    // Add 2 more distinct images from the same category
    $secondIndex = ($imgIndex + 1) % $poolSize;
    $thirdIndex = ($imgIndex + 2) % $poolSize;
    
    $p['images'][] = $imagePool[$cat][$secondIndex];
    $p['images'][] = $imagePool[$cat][$thirdIndex];
    
    $counter++;
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "updated " . count($products) . " products with distinct images.";
?>
