<?php
// cart.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$item['id']]);
        $product = $stmt->fetch();
        
        if ($product) {
            $item_total = $product['price'] * $item['quantity'];
            $total_price += $item_total;
            $cart_items[] = [
                'key' => $key,
                'id' => $product['id'],
                'name' => $product['name'],
                'image' => $product['image'],
                'price' => $product['price'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'total' => $item_total
            ];
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Your Shopping <span class="text-primary">Cart</span></h2>

    <div class="row">
        <?php if (!empty($cart_items)): ?>
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Size</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th class="pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $item['image']; ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                    <span class="fw-bold"><?php echo $item['name']; ?></span>
                                                </div>
                                            </td>
                                            <td><?php echo $item['size']; ?></td>
                                            <td><?php echo formatPrice($item['price']); ?></td>
                                            <td>
                                                <form action="cart_action.php" method="POST" class="d-flex align-items-center" style="max-width: 120px;">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="cart_key" value="<?php echo $item['key']; ?>">
                                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control form-control-sm me-2" onchange="this.form.submit()">
                                                </form>
                                            </td>
                                            <td class="fw-bold"><?php echo formatPrice($item['total']); ?></td>
                                            <td class="pe-4">
                                                <form action="cart_action.php" method="POST">
                                                    <input type="hidden" name="action" value="remove">
                                                    <input type="hidden" name="cart_key" value="<?php echo $item['key']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="shop.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <span class="fw-bold"><?php echo formatPrice($total_price); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping</span>
                            <span class="text-success fw-bold">FREE</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">Total</span>
                            <span class="h5 fw-bold text-primary"><?php echo formatPrice($total_price); ?></span>
                        </div>
                        <div class="d-grid">
                            <a href="checkout.php" class="btn btn-primary btn-lg shadow">Proceed to Checkout</a>
                        </div>
                        <div class="mt-3 text-center">
                            <small class="text-muted">Cash on Delivery available</small>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="display-1 text-muted mb-4"><i class="fas fa-shopping-basket"></i></div>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Look like you haven't added anything to your cart yet.</p>
                <a href="shop.php" class="btn btn-primary btn-lg mt-3 px-5">Go Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
