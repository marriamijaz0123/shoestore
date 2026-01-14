<?php
// cart_action.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    if ($action === 'add') {
        $product_id = (int)$_POST['product_id'];
        $size = sanitize($_POST['size']);
        $quantity = (int)$_POST['quantity'];
        
        $cart_key = $product_id . '_' . $size;
        
        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'id' => $product_id,
                'size' => $size,
                'quantity' => $quantity
            ];
        }
        
        redirect('cart.php', 'Product added to cart!', 'success');
    }
    
    if ($action === 'remove') {
        $cart_key = $_POST['cart_key'];
        if (isset($_SESSION['cart'][$cart_key])) {
            unset($_SESSION['cart'][$cart_key]);
        }
        redirect('cart.php', 'Item removed from cart.', 'info');
    }
    
    if ($action === 'update') {
        $cart_key = $_POST['cart_key'];
        $quantity = (int)$_POST['quantity'];
        
        if (isset($_SESSION['cart'][$cart_key])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$cart_key]);
            } else {
                $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
            }
        }
        redirect('cart.php', 'Cart updated.', 'success');
    }
}

redirect('shop.php');
?>
