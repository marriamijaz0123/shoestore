<?php
// fix_images_final.php
$file = __DIR__ . '/database/json_data/products.json';
$products = json_decode(file_get_contents($file), true);

// Map of Product Name -> Specific, Safe Unsplash Image URL
$imageMap = [
    'Suede Loafer' => [
        'main' => 'https://images.unsplash.com/photo-1614252369045-84060d46d366?auto=format&fit=crop&w=600&q=80', // Classic Loafer style
        'gallery' => [
            'https://images.unsplash.com/photo-1533867617858-e7b97e0605df?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1534653299134-96a171b61581?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Midnight Derby' => [
        'main' => 'https://images.unsplash.com/photo-1478145046317-39f10e56b5e9?auto=format&fit=crop&w=600&q=80', // Dark formal shoe
        'gallery' => [
            'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Leather Ankle Boot' => [
        'main' => 'https://images.unsplash.com/photo-1542838132-92c53338571e?auto=format&fit=crop&w=600&q=80', // Classic brown boot
        'gallery' => [
            'https://images.unsplash.com/photo-1551107696-a4bc610cc778?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Gold Party Heel' => [
        'main' => 'https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?auto=format&fit=crop&w=600&q=80', // Sparkly heel
        'gallery' => [
            'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1560343090-f0409e92791a?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Active Trainer' => [
        'main' => 'https://images.unsplash.com/photo-1551107696-a4bc610cc778?auto=format&fit=crop&w=600&q=80', // Sporty shoe
        'gallery' => [
            'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1581009137042-c552e485697a?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Tiny Toddler Boot' => [
        'main' => 'https://images.unsplash.com/photo-1520639885833-92c51bda163e?auto=format&fit=crop&w=600&q=80', // Small boot
        'gallery' => [
            'https://images.unsplash.com/photo-1515347619252-60a4bdad8880?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1595341888016-a392ef81b7de?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Velcro Runner' => [
        'main' => 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=600&q=80', // Kids sneaker
        'gallery' => [
            'https://images.unsplash.com/photo-1579338909241-e68526bc2a2d?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=600&q=80'
        ]
    ],
    'Mini Sport' => [
        'main' => 'https://images.unsplash.com/photo-1543784013-1768846c2415?auto=format&fit=crop&w=600&q=80', // Sport shoe
        'gallery' => [
            'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1519076976370-4c6535c9e477?auto=format&fit=crop&w=600&q=80'
        ]
    ]
];

foreach ($products as &$p) {
    if (array_key_exists($p['name'], $imageMap)) {
        $data = $imageMap[$p['name']];
        $p['image'] = $data['main'];
        $p['images'] = array_merge([$data['main']], $data['gallery']);
    }
}

file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));
echo "Refreshed images with specific curated selections.";
?>
