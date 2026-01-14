<?php
// place_order.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('shop.php');
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    redirect('shop.php', 'Your cart is empty.', 'warning');
}

$user_id = $_SESSION['user_id'];
$full_name = sanitize($_POST['full_name']);
$shipping_address = sanitize($_POST['shipping_address']);
$billing_address = !empty($_POST['billing_address']) ? sanitize($_POST['billing_address']) : $shipping_address;
$phone = sanitize($_POST['phone']);
$email = sanitize($_POST['email']);

// Shipping fee constant
$shipping_fee = 200;

// Calculate estimated delivery (4-5 days from now)
$order_date = date('Y-m-d H:i:s');
$min_delivery = date('Y-m-d', strtotime('+4 days'));
$max_delivery = date('Y-m-d', strtotime('+5 days'));
$estimated_delivery = $min_delivery . ' to ' . $max_delivery;

// Calculate total
$subtotal = 0;
$order_items = [];

foreach ($_SESSION['cart'] as $item) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$item['id']]);
    $product = $stmt->fetch();
    
    if ($product) {
        $subtotal += $product['price'] * $item['quantity'];
        $order_items[] = [
            'product_id' => $product['id'],
            'quantity' => $item['quantity'],
            'price' => $product['price'],
            'size' => $item['size'] ?? 'N/A'
        ];
    }
}

// Add shipping fee to total
$total_amount = $subtotal + $shipping_fee;

try {
    $pdo->beginTransaction();
    
    // Insert order with new fields and shipping fee
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, full_name, address, phone, email, shipping_address, billing_address, estimated_delivery, shipping_fee, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $total_amount, $full_name, $shipping_address, $phone, $email, $shipping_address, $billing_address, $estimated_delivery, $shipping_fee]);
    $order_id = $pdo->lastInsertId();
    
    // Insert order items with size and update stock
    $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)");
    $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
    
    foreach ($order_items as $item) {
        $stmt_item->execute([$order_id, $item['product_id'], $item['quantity'], $item['price'], $item['size']]);
        $stmt_stock->execute([$item['quantity'], $item['product_id']]);
    }
    
    $pdo->commit();
    
    // Clear cart
    unset($_SESSION['cart']);
    
    redirect('order_success.php', 'Order placed successfully!', 'success');
} catch (PDOException $e) {
    $pdo->rollBack();
    redirect('checkout.php', 'Order placement failed: ' . $e->getMessage(), 'danger');
}
?>
