<?php
// fix_kids_products.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

$replacements = [
    'Tiny Toddler Boot' => [
        'name' => 'Little Explorer Boots',
        'image' => 'https://images.pexels.com/photos/1620760/pexels-photo-1620760.jpeg?auto=compress&cs=tinysrgb&w=600'
    ],
    'Velcro Runner' => [
        'name' => 'Easy-Strap Sneakers',
        'image' => 'https://images.pexels.com/photos/47220/shoes-pregnancy-pregnancy-shoes-mens-shoes-47220.jpeg?auto=compress&cs=tinysrgb&w=600'
    ],
    'Mini Sport' => [
        'name' => 'Junior Racer',
        'image' => 'https://images.pexels.com/photos/1598505/pexels-photo-1598505.jpeg?auto=compress&cs=tinysrgb&w=600'
    ],
    'Little Star Sneaker' => [
        'name' => 'Starry Night Kicks',
        'image' => 'https://images.pexels.com/photos/1598508/pexels-photo-1598508.jpeg?auto=compress&cs=tinysrgb&w=600'
    ],
    'Play Day Sandal' => [
        'name' => 'Sunny Sandals',
        'image' => 'https://images.pexels.com/photos/39369/girl-summer-shoe-child-39369.jpeg?auto=compress&cs=tinysrgb&w=600'
    ],
    'School Ready Shoe' => [
        'name' => 'Classic School Shoe',
        'image' => 'https://images.pexels.com/photos/267320/pexels-photo-267320.jpeg?auto=compress&cs=tinysrgb&w=600'
    ]
];

foreach ($products as &$p) {
    if ($p['category'] === 'Kids' && isset($replacements[$p['name']])) {
        // Change name to force refresh and better variety
        $newInfo = $replacements[$p['name']];
        $p['name'] = $newInfo['name']; 
        $p['image'] = $newInfo['image'];
        $p['images'] = [$newInfo['image'], $newInfo['image'], $newInfo['image']];
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Refreshed Kids products with new names and confirmed Pexels images.";
?>
