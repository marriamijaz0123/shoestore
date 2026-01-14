<?php
// replace_kids_with_bags.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

$targets = ['Easy-Strap Sneakers', 'Sunny Sandals'];
$bags = [
    [
        'name' => 'Premium Leather Backpack',
        'price' => 18500,
        'size' => 'One Size',
        'image' => 'https://images.pexels.com/photos/2905238/pexels-photo-2905238.jpeg?auto=compress&cs=tinysrgb&w=600',
        'category' => 'Accessories', // Changing Category to Accessories
        'stock' => 15,
        'is_featured' => 0,
        'description' => 'Genuine leather backpack perfect for daily commute.'
    ],
    [
        'name' => 'Chic Tote Bag',
        'price' => 12000,
        'size' => 'Medium',
        'image' => 'https://images.pexels.com/photos/1152077/pexels-photo-1152077.jpeg?auto=compress&cs=tinysrgb&w=600',
        'category' => 'Accessories',
        'stock' => 20,
        'is_featured' => 1,
        'description' => 'Stylish and spacious, ideal for shopping or work.'
    ]
];

$bagIndex = 0;
foreach ($products as &$p) {
    if (in_array($p['name'], $targets) && $bagIndex < count($bags)) {
        // Overwrite the existing product with Bag data
        $bag = $bags[$bagIndex];
        
        $p['name'] = $bag['name'];
        $p['price'] = $bag['price'];
        $p['size'] = $bag['size'];
        $p['image'] = $bag['image'];
        $p['category'] = $bag['category'];
        $p['stock'] = $bag['stock'];
        $p['is_featured'] = $bag['is_featured'];
        $p['description'] = $bag['description'];
        
        // Enforce slider consistency
        $p['images'] = [$bag['image'], $bag['image'], $bag['image']];
        
        $bagIndex++;
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Replaced 'Easy-Strap Sneakers' and 'Sunny Sandals' with 2 Accessory Bags.";
?>
