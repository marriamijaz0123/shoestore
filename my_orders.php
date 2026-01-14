<?php
// my_orders.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="fw-bold mb-4">My <span class="text-primary">Orders</span></h2>

            <?php if ($orders): ?>
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Order ID</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold">#<?php echo $order['id']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td class="fw-bold text-primary"><?php echo formatPrice($order['total_amount']); ?></td>
                                        <td>
                                            <?php
                                            $badge_class = 'bg-secondary';
                                            if ($order['status'] === 'pending') $badge_class = 'bg-warning text-dark';
                                            elseif ($order['status'] === 'processing') $badge_class = 'bg-info';
                                            elseif ($order['status'] === 'delivered') $badge_class = 'bg-success';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($order['status']); ?></span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <a href="order_view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="display-1 text-muted mb-4"><i class="fas fa-history"></i></div>
                    <h3>No orders yet</h3>
                    <p class="text-muted">You haven't placed any orders with us yet.</p>
                    <a href="shop.php" class="btn btn-primary mt-3">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
