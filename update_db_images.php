<?php
// update_db_images.php
$file = __DIR__ . '/database/json_data/products.json';

if (!file_exists($file)) {
    die("Products file not found.");
}

$products = json_decode(file_get_contents($file), true);
if (!$products) {
    die("Error decoding JSON.");
}

foreach ($products as &$p) {
    // Start with the main image
    $p['images'] = [$p['image']];
    
    // Add variations or category-specific backups to ensure at least 3 images
    if ($p['category'] == 'Men') {
        $p['images'][] = 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=600&q=80';
        $p['images'][] = 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=600&q=80';
    } elseif ($p['category'] == 'Women') {
        $p['images'][] = 'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=600&q=80';
        $p['images'][] = 'https://images.unsplash.com/photo-1542838132-92c53338571e?auto=format&fit=crop&w=600&q=80';
    } elseif ($p['category'] == 'High Heels') {
         $p['images'][] = 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80';
         $p['images'][] = 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80';
    } else { // Kids or others
         $p['images'][] = 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80';
         $p['images'][] = 'https://images.unsplash.com/photo-1507464098880-e3e90dd32251?auto=format&fit=crop&w=600&q=80';
    }
    
    // Ensure we have 3 images (if duplicate, just appended)
    // Also add a random query param to make duplicates technically 'distinct' URLs for browsers if needed, but different unsplash IDs is better.
    // The above hardcoded ones are distinct unsplash IDs.
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Successfully updated " . count($products) . " products with gallery images.";
?>
