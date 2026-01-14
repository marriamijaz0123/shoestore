<?php
// update_third_image.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

// Generic "Lifestyle" or "Detail" images for the 3rd slide of each category
$categoryImages = [
    'Men' => 'https://images.pexels.com/photos/1478442/pexels-photo-1478442.jpeg?auto=compress&cs=tinysrgb&w=600', // Abstract architecture/motion suitable for men's vibe
    'Women' => 'https://images.pexels.com/photos/934070/pexels-photo-934070.jpeg?auto=compress&cs=tinysrgb&w=600', // Fashion/Textile detail
    'Kids' => 'https://images.pexels.com/photos/1001914/pexels-photo-1001914.jpeg?auto=compress&cs=tinysrgb&w=600', // Colorful/Playful texture
    'Accessories' => 'https://images.pexels.com/photos/2081199/pexels-photo-2081199.jpeg?auto=compress&cs=tinysrgb&w=600' // Leather texture/detail
];

foreach ($products as &$p) {
    if (isset($categoryImages[$p['category']])) {
        // Ensure the gallery has at least 3 slots
        if (count($p['images']) < 3) {
            $p['images'] = array_pad($p['images'], 3, $p['image']);
        }
        
        // Update the 3rd image (index 2)
        $p['images'][2] = $categoryImages[$p['category']];
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Updated the 3rd image of all products to a category-specific lifestyle shot.";
?>
