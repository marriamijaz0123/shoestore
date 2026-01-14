<?php
// seed_products.php
require_once 'includes/db.php';

$products = [
    [
        'name' => 'Classic White Sneakers',
        'description' => 'Versatile white sneakers perfect for everyday wear. Made with premium synthetic leather and a comfortable cushioned sole.',
        'price' => 79.99,
        'size' => '8, 9, 10, 11',
        'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=800&q=80',
        'stock' => 15,
        'is_featured' => 1
    ],
    [
        'name' => 'Swift Runner Blue',
        'description' => 'Lightweight running shoes designed for maximum performance and breathability. Features advanced shock absorption technology.',
        'price' => 120.00,
        'size' => '7, 8, 9, 10, 12',
        'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
        'stock' => 10,
        'is_featured' => 1
    ],
    [
        'name' => 'Premium Leather Oxfords',
        'description' => 'Elegant brown leather shoes for formal occasions. Handcrafted with genuine leather for a sophisticated look.',
        'price' => 149.50,
        'size' => '8, 9, 10',
        'image' => 'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?auto=format&fit=crop&w=800&q=80',
        'stock' => 5,
        'is_featured' => 1
    ],
    [
        'name' => 'Casual Urban High-Tops',
        'description' => 'Streetwear-inspired high-top sneakers with a durable build and modern style.',
        'price' => 95.00,
        'size' => '9, 10, 11',
        'image' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=800&q=80',
        'stock' => 20,
        'is_featured' => 0
    ]
];

try {
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, size, image, stock, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->execute([$p['name'], $p['description'], $p['price'], $p['size'], $p['image'], $p['stock'], $p['is_featured']]);
    }
    echo "Products seeded successfully!\n";
} catch (PDOException $e) {
    echo "Seeding failed: " . $e->getMessage() . "\n";
}
?>
