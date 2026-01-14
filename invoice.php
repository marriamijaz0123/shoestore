<?php
// invoice.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

if (!$id) redirect('my_orders.php');

try {
    // Get order and verify it belongs to the user
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    $order = $stmt->fetch();
    
    if (!$order) redirect('my_orders.php', 'Order not found.', 'danger');
    
    // Get order items - handle both order_items table and cart-based orders
    $items = [];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$id]);
        $order_items = $stmt->fetchAll();
        
        if ($order_items) {
            // Enrich items with product data
            foreach ($order_items as $oi) {
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$oi['product_id']]);
                $product = $stmt->fetch();
                
                if ($product) {
                    $items[] = [
                        'product_id' => $product['id'],
                        'name' => $product['name'],
                        'image' => $product['image'],
                        'price' => $oi['price'],
                        'quantity' => $oi['quantity'],
                        'size' => $oi['size'] ?? 'N/A',
                        'total' => $oi['price'] * $oi['quantity']
                    ];
                }
            }
        }
    } catch (PDOException $e) {
        // order_items table might not exist, items will be empty
    }
    
    // Calculate subtotal and shipping
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['total'];
    }
    $shipping_fee = $order['shipping_fee'] ?? 200;
    
} catch (PDOException $e) {
    redirect('my_orders.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $order['id']; ?> - ShoeStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white !important; }
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            background: white;
        }
    </style>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="invoice-box">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-6">
                <h2 class="fw-black mb-0">SHOESTORE</h2>
                <p class="text-muted mb-0">Premium Footwear Collection</p>
                <p class="text-muted small">www.shoestore.com</p>
            </div>
            <div class="col-6 text-end">
                <h3 class="text-primary fw-bold">INVOICE</h3>
                <p class="mb-1"><strong>Invoice #:</strong> <?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p class="mb-1"><strong>Date:</strong> <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                <p class="mb-1"><strong>Time:</strong> <?php echo date('h:i A', strtotime($order['created_at'])); ?></p>
            </div>
        </div>

        <hr>

        <!-- Customer & Shipping Info -->
        <div class="row mb-4">
            <div class="col-6">
                <h6 class="fw-bold text-uppercase text-muted mb-2">Bill To:</h6>
                <p class="mb-1"><strong><?php echo htmlspecialchars($order['full_name']); ?></strong></p>
                <p class="mb-1"><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></p>
                <p class="mb-1"><?php echo htmlspecialchars($order['phone']); ?></p>
                <p class="mb-0 small"><?php echo nl2br(htmlspecialchars($order['billing_address'] ?? $order['address'])); ?></p>
            </div>
            <div class="col-6">
                <h6 class="fw-bold text-uppercase text-muted mb-2">Ship To:</h6>
                <p class="mb-1"><strong><?php echo htmlspecialchars($order['full_name']); ?></strong></p>
                <p class="mb-0 small"><?php echo nl2br(htmlspecialchars($order['shipping_address'] ?? $order['address'])); ?></p>
                
                <?php if (!empty($order['estimated_delivery'])): ?>
                <div class="mt-3 p-2 bg-light border-start border-primary border-3">
                    <small class="text-muted d-block">Estimated Delivery:</small>
                    <strong class="text-primary"><?php echo $order['estimated_delivery']; ?></strong>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Items Table -->
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Size</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                     class="rounded me-2" 
                                     style="width: 40px; height: 40px; object-fit: cover;" 
                                     alt="Product">
                                <?php endif; ?>
                                <div>
                                    <a href="product.php?id=<?php echo $item['product_id']; ?>" 
                                       class="text-decoration-none text-dark fw-bold no-print" 
                                       target="_blank">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                    <span class="d-none d-print-inline"><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($item['size']); ?></td>
                        <td class="text-end"><?php echo formatPrice($item['price']); ?></td>
                        <td class="text-center"><?php echo $item['quantity']; ?></td>
                        <td class="text-end"><?php echo formatPrice($item['total']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No items found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end fw-bold">Subtotal:</td>
                    <td class="text-end"><?php echo formatPrice($subtotal); ?></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-end fw-bold">Shipping Fee:</td>
                    <td class="text-end">Rs. <?php echo number_format($shipping_fee, 0); ?></td>
                </tr>
                <tr class="table-primary">
                    <td colspan="5" class="text-end fw-bold h5 mb-0">GRAND TOTAL:</td>
                    <td class="text-end fw-bold h5 mb-0"><?php echo formatPrice($order['total_amount']); ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Payment Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    <strong>Payment Method:</strong> Cash on Delivery (COD)
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <p class="mb-1">Thank you for shopping with ShoeStore!</p>
            <p class="mb-0">For support, contact us at support@shoestore.com</p>
        </div>

        <!-- Action Buttons -->
        <div class="mt-4 text-center no-print">
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="fas fa-print me-2"></i>Print Invoice
            </button>
            <a href="my_orders.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
    </div>
</div>

</body>
</html>
