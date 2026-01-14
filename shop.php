<?php
// shop.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'All';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$sql = "SELECT * FROM products WHERE (is_active = 1 OR is_active IS NULL)";
$params = [];

if ($category !== 'All') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($sort === 'price_low') {
    $sql .= " ORDER BY price ASC";
} elseif ($sort === 'price_high') {
    $sql .= " ORDER BY price DESC";
} else {
    $sql .= " ORDER BY id DESC"; // Default to newest by ID
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}

// --- SEO META DATA ---
$pageTitle = ($category !== 'All' ? $category . " Shoes" : "Shop All") . " | ShoeStore Collection";
$metaDescription = "Browse our extensive collection of " . ($category !== 'All' ? strtolower($category) : "premium") . " footwear. Find the perfect style for any occasion at ShoeStore.";
$metaKeywords = "shoes, store, shop, " . strtolower($category) . ", buy footwear, online shoe shop";
// ---------------------

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-5 align-items-center">
        <div class="col-md-5">
            <h2 class="fw-black text-uppercase mb-0">OUR <span class="text-warning">COLLECTION</span></h2>
            <p class="text-muted mb-0">Showing <?php echo count($products); ?> premium products</p>
        </div>
        <div class="col-md-7">
            <form class="row g-3 justify-content-md-end" method="GET">
                <div class="col-md-5">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                        <span class="input-group-text bg-white border-end-0 ps-3 text-jade"><i class="fas fa-filter small"></i></span>
                        <select name="category" class="form-select border-start-0 ps-1" onchange="this.form.submit()" style="height: 45px;">
                            <option value="All" <?php echo $category == 'All' ? 'selected' : ''; ?>>All Categories</option>
                            <option value="Men" <?php echo $category == 'Men' ? 'selected' : ''; ?>>Men</option>
                            <option value="Women" <?php echo $category == 'Women' ? 'selected' : ''; ?>>Women</option>
                            <option value="Kids" <?php echo $category == 'Kids' ? 'selected' : ''; ?>>Kids</option>
                            <option value="Accessories" <?php echo $category == 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                        <span class="input-group-text bg-white border-end-0 ps-3 text-jade"><i class="fas fa-sort-amount-down small"></i></span>
                        <select name="sort" class="form-select border-start-0 ps-1" onchange="this.form.submit()" style="height: 45px;">
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if ($products): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3">
                    <div class="card h-100 product-card shadow-sm border-0 rounded-4 overflow-hidden">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark h-100">
                            <div class="position-relative">
                                <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2 fw-bold text-uppercase" style="z-index: 10; opacity: 0.8;"><?php echo $product['category']; ?></span>
                                <?php if($product['stock'] <= 0): ?>
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-2 fw-bold" style="z-index: 10;">OUT OF STOCK</span>
                                <?php endif; ?>
                                <img src="<?php echo $product['image']; ?>" class="card-img-top product-image" alt="<?php echo $product['name']; ?>">
                            </div>
                            <div class="card-body p-4 text-center">
                                <h6 class="fw-bold text-uppercase mb-2 text-dark" style="font-size: 0.85rem; letter-spacing: 0.5px;"><?php echo $product['name']; ?></h6>
                                <p class="text-muted small mb-3 text-truncate"><?php echo $product['description']; ?></p>
                                <div class="d-grid mt-auto">
                                    <span class="text-jade fw-black fs-5 mb-3"><?php echo formatPrice($product['price']); ?></span>
                                    <span class="btn btn-outline-dark rounded-pill fw-bold btn-sm">VIEW DETAILS</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h3>No products found.</h3>
                <p>Check back later for our new collection!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
