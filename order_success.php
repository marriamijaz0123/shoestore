<?php
// order_success.php
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<div class="container my-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="py-5">
                <div class="mb-4 text-success display-1">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="fw-bold mb-3">Thank You!</h1>
                <p class="lead text-muted mb-5">Your order has been placed successfully. Our team is now preparing your shoes for delivery.</p>
                
                <div class="card shadow-sm border-0 rounded-4 mb-5">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Order Status</h5>
                        <p class="mb-0 text-muted">You can track your order status in your dashboard.</p>
                        <span class="badge bg-warning text-dark mt-2">Status: Pending Processing</span>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="shop.php" class="btn btn-primary btn-lg px-5 shadow">Continue Shopping</a>
                    <a href="index.php" class="btn btn-outline-secondary btn-lg px-5">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
