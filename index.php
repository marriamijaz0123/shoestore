<?php
// index.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get featured products
try {
    $stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 LIMIT 3");
    $featured_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_products = [];
}

// --- SEO META DATA ---
$pageTitle = "ShoeStore | Premium Footwear for Men, Women & Kids";
$metaDescription = "Welcome to ShoeStore, your ultimate destination for high-quality shoes. Explore our exclusive collection of sneakers, formal wear, and heels.";
$metaKeywords = "shoe store, buy shoes online, premium footwear, sneakers, heels, pakistan";
// ---------------------

include 'includes/header.php';
?>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1: Men -->
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=1920&q=80" class="carousel-img" alt="Men's Collection">
            <div class="carousel-caption d-none d-md-block animate__animated animate__fadeInUp">
                <p class="text-uppercase tracking-widest text-warning fw-bold mb-2">Power & Style</p>
                <h2 class="display-3 fw-black mb-3 text-white">MEN'S <br>COLLECTION</h2>
                <a href="shop.php?category=Men" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Shop Men</a>
            </div>
        </div>
        <!-- Slide 2: Women -->
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=1920&q=80" class="carousel-img" alt="Women's Collection">
            <div class="carousel-caption d-none d-md-block">
                <p class="text-uppercase tracking-widest text-warning fw-bold mb-2">Elegance Defined</p>
                <h2 class="display-3 fw-black mb-3 text-white">WOMEN'S <br>ESSENTIALS</h2>
                <a href="shop.php?category=Women" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Shop Women</a>
            </div>
        </div>
        <!-- Slide 3: High Heels -->
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=1920&q=80" class="carousel-img" alt="High Heels">
            <div class="carousel-caption d-none d-md-block">
                <p class="text-uppercase tracking-widest text-warning fw-bold mb-2">Statement Pieces</p>
                <h2 class="display-3 fw-black mb-3 text-white">HIGH <br>HEELS</h2>
                <a href="shop.php?category=Women" class="btn btn-primary btn-lg rounded-pill px-5 shadow">View Heels</a>
            </div>
        </div>
        <!-- Slide 4: Kids -->
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=1920&q=80" class="carousel-img" alt="Kids Collection">
            <div class="carousel-caption d-none d-md-block">
                <p class="text-uppercase tracking-widest text-warning fw-bold mb-2">Youthful Energy</p>
                <h2 class="display-3 fw-black mb-3 text-white">KIDS' <br>ZONE</h2>
                <a href="shop.php?category=Kids" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Shop Kids</a>
            </div>
        </div>
        <!-- Slide 5: Accessories -->
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1920&q=80" class="carousel-img" alt="Accessories">
            <div class="carousel-caption d-none d-md-block">
                <p class="text-uppercase tracking-widest text-warning fw-bold mb-2">The Perfect Match</p>
                <h2 class="display-3 fw-black mb-3 text-white">LUXURY <br>ACCESSORIES</h2>
                <a href="shop.php?category=Accessories" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Explore More</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon rounded-circle bg-dark p-4"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon rounded-circle bg-dark p-4"></span>
    </button>
</div>

<!-- Featured Product Callout (Active Trainer) -->
<div class="bg-dark py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <div class="position-relative">
                    <a href="product.php?id=14">
                        <img src="https://images.pexels.com/photos/1027130/pexels-photo-1027130.jpeg?auto=compress&cs=tinysrgb&w=800" class="img-fluid rounded-4 shadow-lg border border-warning border-4" alt="Active Trainer">
                    </a>
                    <span class="position-absolute top-0 start-0 m-4 badge bg-warning text-dark px-3 py-2 fw-bold rounded-pill shadow">HOT DEAL</span>
                </div>
            </div>
            <div class="col-md-6 text-white text-md-start text-center">
                <h6 class="text-warning text-uppercase fw-bold mb-3">Best Seller of the Month</h6>
                <h1 class="display-4 fw-black text-uppercase mb-4">ACTIVE <span class="text-warning">TRAINER</span></h1>
                <p class="lead text-secondary mb-4">Experience ultimate comfort and high performance with the Active Trainer. Designed for those who never stop moving. Lightweight, breathable, and incredibly stylish.</p>
                <div class="d-flex align-items-center justify-content-md-start justify-content-center gap-4 mb-5">
                    <h2 class="fw-bold mb-0 text-jade">Rs. 7,500</h2>
                    <del class="text-muted">Rs. 9,000</del>
                </div>
                <a href="product.php?id=14" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow">GET IT NOW</a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products Section -->
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h6 class="text-warning text-uppercase fw-bold">Curated Collection</h6>
        <h2 class="display-5 fw-black text-uppercase">FEATURED <span class="text-warning">STYLES</span></h2>
        <div class="mx-auto bg-warning" style="height: 4px; width: 80px;"></div>
    </div>

    <div class="row g-4">
        <?php if ($featured_products): ?>
            <?php foreach ($featured_products as $product): ?>
                <div class="col-md-4">
                    <div class="card h-100 product-card shadow-sm border-0 rounded-4 overflow-hidden">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark h-100">
                            <div class="position-relative">
                                <img src="<?php echo $product['image']; ?>" class="card-img-top product-image" alt="<?php echo $product['name']; ?>">
                                <span class="position-absolute bottom-0 end-0 m-3 badge bg-dark opacity-75"><?php echo $product['category']; ?></span>
                            </div>
                            <div class="card-body text-center p-4">
                                <h5 class="fw-bold text-uppercase mb-2 text-dark"><?php echo $product['name']; ?></h5>
                                <p class="text-jade fw-black fs-4 mb-4"><?php echo formatPrice($product['price']); ?></p>
                                <span class="btn btn-outline-dark w-100 rounded-pill fw-bold">VIEW PRODUCT</span>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="lead text-muted">No featured products available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Benefits Section -->
<div class="py-5" style="background: linear-gradient(rgba(78, 52, 46, 0.95), rgba(78, 52, 46, 0.95)), url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1920&q=80') fixed center/cover;">
    <div class="container py-4">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border border-warning border-opacity-25 rounded-4 h-100">
                    <div class="mb-4 text-warning"><i class="fas fa-shipping-fast fa-3x"></i></div>
                    <h5 class="fw-bold text-white text-uppercase">Express Delivery</h5>
                    <p class="text-secondary small">Free shipping on all orders over Rs. 10,000. Delivered within 48 hours across Pakistan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border border-warning border-opacity-25 rounded-4 h-100">
                    <div class="mb-4 text-warning"><i class="fas fa-undo fa-3x"></i></div>
                    <h5 class="fw-bold text-white text-uppercase">Verified Returns</h5>
                    <p class="text-secondary small">Don't like what you got? No worries. Our 30-day return policy is designed for your peace of mind.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border border-warning border-opacity-25 rounded-4 h-100">
                    <div class="mb-4 text-warning"><i class="fas fa-shield-alt fa-3x"></i></div>
                    <h5 class="fw-bold text-white text-uppercase">Secure Shopping</h5>
                    <p class="text-secondary small">Your data is safe with us. We use premium encryption to ensure your shopping experience is 100% secure.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
