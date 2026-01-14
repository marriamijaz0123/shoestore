<?php
// checkout.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    redirect('shop.php', 'Your cart is empty. Please add items before checking out.', 'warning');
}

$cart_items = [];
$total_price = 0;

foreach ($_SESSION['cart'] as $key => $item) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$item['id']]);
    $product = $stmt->fetch();
    
    if ($product) {
        $item_total = $product['price'] * $item['quantity'];
        $total_price += $item_total;
        $cart_items[] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'size' => $item['size'],
            'quantity' => $item['quantity'],
            'total' => $item_total
        ];
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Checkout</h2>
    
    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0">Shipping Information</h5>
                </div>
                <div class="card-body p-4">
                    <form action="place_order.php" method="POST" id="checkout-form">
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="fw-bold text-uppercase text-muted mb-3"><i class="fas fa-shipping-fast me-2"></i>Shipping Information</h6>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" required value="<?php echo $_SESSION['user_name']; ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Shipping Address</label>
                                <textarea name="shipping_address" class="form-control" rows="2" required placeholder="Street address, city, zip code"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" required placeholder="+92 300 1234567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required placeholder="your@email.com">
                            </div>
                            
                            <div class="col-12 mt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="sameAsShipping" checked onchange="toggleBillingAddress()">
                                    <label class="form-check-label fw-bold" for="sameAsShipping">
                                        Billing address same as shipping
                                    </label>
                                </div>
                            </div>
                            
                            <div id="billingSection" class="col-12" style="display: none;">
                                <h6 class="fw-bold text-uppercase text-muted mb-3 mt-3"><i class="fas fa-file-invoice me-2"></i>Billing Address</h6>
                                <textarea name="billing_address" class="form-control" rows="2" placeholder="Billing address (if different)"></textarea>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" disabled>
                                    <option selected>Cash on Delivery (COD)</option>
                                </select>
                                <small class="text-muted">Only COD is supported in this simulation.</small>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg shadow">
                                <i class="fas fa-check-circle me-2"></i>Place Order (COD)
                            </button>
                        </div>
                    </form>
                    
                    <script>
                        function toggleBillingAddress() {
                            const checkbox = document.getElementById('sameAsShipping');
                            const billingSection = document.getElementById('billingSection');
                            billingSection.style.display = checkbox.checked ? 'none' : 'block';
                        }
                    </script>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5 mt-4 mt-lg-0">
            <div class="card shadow-sm border-0 rounded-4 bg-light">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Your Order</h5>
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span>
                                <span class="fw-bold"><?php echo $item['quantity']; ?>x</span> 
                                <?php echo $item['name']; ?> 
                                <small class="text-muted">(Size: <?php echo $item['size']; ?>)</small>
                            </span>
                            <span><?php echo formatPrice($item['total']); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($total_price); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping Fee</span>
                        <span class="text-primary">Rs. 200</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5 fw-bold text-primary">Grand Total</span>
                        <span class="h5 fw-bold text-primary"><?php echo formatPrice($total_price + 200); ?></span>
                    </div>
                </div>
            </div>
            <div class="mt-3 p-3 bg-white border rounded shadow-sm">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1 text-primary"></i> 
                    By placing this order, you agree to our terms and conditions. This is a simulation and no real payment is required.
                </small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
