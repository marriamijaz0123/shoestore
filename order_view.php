<?php
// order_view.php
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
    
    // Get order items - handle missing order_items table
    $items = [];
    try {
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$id]);
        $order_items = $stmt->fetchAll();
        
        // Enrich items with product data
        foreach ($order_items as $oi) {
            // Check if product_id exists in the order item
            if (!isset($oi['product_id'])) continue;
            
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$oi['product_id']]);
            $product = $stmt->fetch();
            
            if ($product) {
                $items[] = [
                    'product_id' => $product['id'],
                    'name' => $product['name'],
                    'image' => $product['image'],
                    'price' => $oi['price'] ?? 0,
                    'quantity' => $oi['quantity'] ?? 1,
                    'size' => $oi['size'] ?? 'N/A'
                ];
            }
        }
    } catch (PDOException $e) {
        // order_items table might not exist or be empty
        $items = [];
    }
} catch (PDOException $e) {
    redirect('my_orders.php');
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Order <span class="text-primary">#<?php echo $order['id']; ?></span></h2>
                <a href="my_orders.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to History
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white py-3 border-0">
                            <h5 class="fw-bold mb-0">Items Ordered</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th class="pe-4 text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($items)): ?>
                                        <?php foreach ($items as $item): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($item['image'])): ?>
                                                        <a href="product.php?id=<?php echo $item['product_id'] ?? '#'; ?>" target="_blank">
                                                            <img src="<?php echo $item['image']; ?>" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                        </a>
                                                        <?php endif; ?>
                                                        <div>
                                                            <a href="product.php?id=<?php echo $item['product_id'] ?? '#'; ?>" class="text-decoration-none text-dark fw-bold" target="_blank">
                                                                <?php echo $item['name']; ?>
                                                            </a>
                                                            <div class="small text-muted">Size: <?php echo $item['size']; ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo formatPrice($item['price']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td class="pe-4 text-end fw-bold text-primary"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                                                <p class="mb-0">No items found for this order.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold ps-4">Subtotal</td>
                                        <td class="pe-4 text-end"><?php echo formatPrice($order['total_amount'] - ($order['shipping_fee'] ?? 200)); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold ps-4">Shipping Fee</td>
                                        <td class="pe-4 text-end">Rs. <?php echo number_format($order['shipping_fee'] ?? 200, 0); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold ps-4">Grand Total</td>
                                        <td class="pe-4 text-end fw-bold text-primary h5"><?php echo formatPrice($order['total_amount']); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Order Information</h5>
                            <div class="mb-3">
                                <label class="text-muted small">STATUS</label>
                                <div>
                                    <?php
                                    $badge_class = 'bg-secondary';
                                    if ($order['status'] === 'pending') $badge_class = 'bg-warning text-dark';
                                    elseif ($order['status'] === 'processing') $badge_class = 'bg-info';
                                    elseif ($order['status'] === 'delivered') $badge_class = 'bg-success';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($order['status']); ?></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">ORDER DATE</label>
                                <div class="fw-bold"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                                <div class="small text-muted"><?php echo date('h:i A', strtotime($order['created_at'])); ?></div>
                            </div>
                            
                            <?php if (!empty($order['estimated_delivery'])): ?>
                            <div class="mb-3">
                                <label class="text-muted small">ESTIMATED DELIVERY</label>
                                <div class="fw-bold text-success">
                                    <i class="fas fa-truck me-1"></i>
                                    <?php echo $order['estimated_delivery']; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <hr>
                            <h5 class="fw-bold mb-3">Shipping Details</h5>
                            <div class="mb-2">
                                <div class="fw-bold"><?php echo $order['full_name']; ?></div>
                                <div class="text-muted small"><?php echo $order['phone']; ?></div>
                                <?php if (!empty($order['email'])): ?>
                                <div class="text-muted small"><?php echo $order['email']; ?></div>
                                <?php endif; ?>
                                <div class="mt-2"><?php echo nl2br($order['address']); ?></div>
                            </div>
                            
                            <hr>
                            <div class="d-grid">
                                <a href="invoice.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary" target="_blank">
                                    <i class="fas fa-file-invoice me-2"></i>View Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
