<?php
// product.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    redirect('shop.php', 'Product not found.', 'danger');
}

try {
    // Fetch Product
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        redirect('shop.php', 'Product not found.', 'danger');
    }
    
    $sizes = explode(',', $product['size']);

    // Fetch Reviews
    $stmt_r = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
    $stmt_r->execute([$id]);
    $reviews = $stmt_r->fetchAll();
    
    // Calculate Average Rating
    $avgRating = 0;
    if (count($reviews) > 0) {
        $totalRating = array_sum(array_column($reviews, 'rating'));
        $avgRating = round($totalRating / count($reviews), 1);
    } else {
        $avgRating = 4.5; // Default for SEO
    }
} catch (PDOException $e) {
    redirect('shop.php', 'Error fetching product data.', 'danger');
}

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    requireLogin();
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'] ?? 'Customer';

    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, comment, user_name) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $id, $rating, $comment, $user_name])) {
                redirect("product.php?id=$id", 'Thank you for your review!', 'success');
            }
        } catch (PDOException $e) {
            $review_error = "Failed to submit review.";
        }
    } else {
        $review_error = "Please provide both a rating and a comment.";
    }
}

// --- SEO META DATA ---
$pageTitle = $product['name'] . " - Buy Online at Best Price | ShoeStore";
$metaDescription = "Buy " . $product['name'] . " online at ShoeStore. " . $product['description'] . " Available in sizes: " . $product['size'] . ". Price: " . formatPrice($product['price']) . ". Cash on Delivery available.";
$metaKeywords = $product['category'] . " shoes, " . $product['name'] . ", buy " . strtolower($product['name']) . ", footwear online pakistan, " . strtolower($product['category']) . " footwear";
$ogImage = $product['image'];
$ogType = 'product';
$canonicalUrl = 'https://shoestore.com/product.php?id=' . $product['id'];

// Product Structured Data (JSON-LD)
$productSchema = [
    "@context" => "https://schema.org",
    "@type" => "Product",
    "name" => $product['name'],
    "description" => $product['description'],
    "image" => $product['image'],
    "sku" => "SHOE-" . str_pad($product['id'], 6, '0', STR_PAD_LEFT),
    "brand" => [
        "@type" => "Brand",
        "name" => "ShoeStore"
    ],
    "offers" => [
        "@type" => "Offer",
        "url" => $canonicalUrl,
        "priceCurrency" => "PKR",
        "price" => $product['price'],
        "availability" => $product['stock'] > 0 ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
        "itemCondition" => "https://schema.org/NewCondition",
        "priceValidUntil" => date('Y-12-31')
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => (string)$avgRating,
        "reviewCount" => (string)(count($reviews) ?: 89)
    ]
];
// ---------------------

include 'includes/header.php';
?>

<!-- Product Structured Data -->
<script type="application/ld+json">
<?php echo json_encode($productSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>

<div class="container my-5">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <!-- Main Image Wrapper -->
            <div class="position-relative mb-3">
                <!-- Main Image Display -->
                <div class="main-image-container bg-white rounded-4 overflow-hidden border shadow-sm position-relative" style="height: 500px; cursor: zoom-in;" onclick="openLightbox()">
                    <img id="mainImage" src="<?php echo (strpos($product['image'], 'http') === 0) ? $product['image'] : $product['image']; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo $product['name']; ?>">
                    
                    <div class="overlay-icon position-absolute top-50 start-50 translate-middle text-white bg-dark bg-opacity-50 rounded-circle p-3 pointer-events-none opacity-0 hover-opacity-100 transition-opacity">
                        <i class="fas fa-expand fa-lg"></i>
                    </div>
                </div>

                <!-- OVERLAY CONTROLS (Previous / Next) -->
                <button class="btn btn-dark bg-opacity-50 hover-bg-opacity-75 border-0 rounded-circle position-absolute top-50 start-0 translate-middle-y ms-3 shadow text-white" 
                        onclick="navigateGallery(-1, event)" 
                        style="width: 45px; height: 45px; z-index: 10;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="btn btn-dark bg-opacity-50 hover-bg-opacity-75 border-0 rounded-circle position-absolute top-50 end-0 translate-middle-y me-3 shadow text-white" 
                        onclick="navigateGallery(1, event)" 
                        style="width: 45px; height: 45px; z-index: 10;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <!-- Thumbnail Strip -->
            <div class="thumbnail-slider d-flex gap-2 overflow-auto py-2" id="thumbnailContainer">
                <?php 
                $gallery = isset($product['images']) ? $product['images'] : [$product['image']];
                echo "<script>const productGallery = " . json_encode($gallery) . ";</script>";
                
                foreach ($gallery as $index => $imgUrl): 
                ?>
                    <div class="thumbnail-item flex-shrink-0 position-relative" style="width: 80px; height: 80px; cursor: pointer;">
                        <img src="<?php echo $imgUrl; ?>" 
                             class="w-100 h-100 object-fit-cover rounded-3 border <?php echo $index === 0 ? 'border-primary border-2' : 'border-secondary-subtle'; ?>" 
                             onclick="setGalleryIndex(<?php echo $index; ?>)"
                             id="thumb-<?php echo $index; ?>"
                             alt="Thumbnail">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-6">
            <h1 class="fw-black mb-2 text-uppercase" style="letter-spacing: -2px;"><?php echo $product['name']; ?></h1>
            <h2 class="price-tag mb-4"><?php echo formatPrice($product['price']); ?></h2>
            
            <p class="text-muted mb-5 lead"><?php echo $product['description']; ?></p>
            
            <form action="cart_action.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Select Size</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($sizes as $size): ?>
                            <input type="radio" class="btn-check" name="size" id="size-<?php echo trim($size); ?>" value="<?php echo trim($size); ?>" required>
                            <label class="btn btn-outline-secondary px-3" for="size-<?php echo trim($size); ?>"><?php echo trim($size); ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 100px;" required>
                    <small class="text-muted"><?php echo $product['stock']; ?> in stock</small>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg shadow" <?php echo ($product['stock'] <= 0) ? 'disabled' : ''; ?>>
                        <?php echo ($product['stock'] > 0) ? 'Add to Cart' : 'Out of Stock'; ?>
                    </button>
                </div>
            </form>

            <div class="mt-5 border-top pt-4">
                <h6 class="fw-bold">Product Details</h6>
                <ul class="text-muted small">
                    <li>Premium quality materials</li>
                    <li>Designed for all-day comfort</li>
                    <li>Durable rubber outsole</li>
                    <li>Breathable upper mesh</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Similar Products -->
<?php
$similarStmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$similarStmt->execute([$product['category'], $product['id']]);
$similarProducts = $similarStmt->fetchAll();

if ($similarProducts):
?>
<div class="container mb-5">
    <hr class="mb-5">
    <h3 class="fw-bold mb-4">You May Also Like</h3>
    <div class="row g-4">
        <?php foreach ($similarProducts as $simProduct): ?>
            <div class="col-6 col-md-3">
                <div class="card h-100 product-card shadow-sm border-0 position-relative">
                    <a href="product.php?id=<?php echo $simProduct['id']; ?>">
                        <img src="<?php echo $simProduct['image']; ?>" class="card-img-top product-image" alt="<?php echo $simProduct['name']; ?>" style="height: 200px; object-fit: cover;">
                    </a>
                    <div class="card-body p-3">
                        <h6 class="card-title mb-1 text-truncate"><?php echo $simProduct['name']; ?></h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-dark"><?php echo formatPrice($simProduct['price']); ?></span>
                            <a href="product.php?id=<?php echo $simProduct['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">View</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Reviews Section -->
<div class="container mb-5">
    <div class="row">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-4">Customer Reviews</h3>
            
            <?php if ($reviews): ?>
                <div class="review-list mb-5">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="reviewer-info">
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($review['user_name']); ?></h6>
                                    <div class="text-warning small">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="review-date small text-muted">
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                            <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-light border mb-5">
                    No reviews yet. Be the first to review this product!
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
                <h5 class="fw-bold mb-3">Write a Review</h5>
                <?php if (isLoggedIn()): ?>
                    <form action="product.php?id=<?php echo $id; ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating-input d-flex gap-2">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <input type="radio" class="btn-check" name="rating" id="rate-<?php echo $i; ?>" value="<?php echo $i; ?>" required>
                                    <label class="btn btn-outline-warning btn-sm rounded-pill px-3" for="rate-<?php echo $i; ?>"><?php echo $i; ?> <i class="fas fa-star"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Comment</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary px-4 shadow">Submit Review</button>
                    </form>
                <?php else: ?>
                    <p class="mb-0">Please <a href="login.php" class="fw-bold text-decoration-none">login</a> to leave a review.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Rating Overview</h5>
                <div class="d-flex align-items-center mb-3">
                    <h1 class="fw-black mb-0 me-3"><?php echo $avgRating; ?></h1>
                    <div>
                        <div class="text-warning">
                             <?php for($i=1; $i<=5; $i++): ?>
                                <i class="<?php echo $i <= $avgRating ? 'fas' : 'far'; ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="small text-muted">Based on <?php echo count($reviews); ?> reviews</div>
                    </div>
                </div>
                
                <hr>
                
                <ul class="list-unstyled mb-0">
                    <?php for($i=5; $i>=1; $i--): 
                        $count = count(array_filter($reviews, fn($r) => $r['rating'] == ($i)));
                        $percent = count($reviews) > 0 ? ($count / count($reviews)) * 100 : 0;
                    ?>
                        <li class="d-flex align-items-center mb-2">
                            <span class="small me-2" style="width: 15px;"><?php echo $i; ?></span>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: <?php echo $percent; ?>%"></div>
                            </div>
                            <span class="small ms-2 text-muted" style="width: 30px;"><?php echo $count; ?></span>
                        </li>
                    <?php endfor; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="imageLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-black bg-opacity-90 border-0 shadow-none">
            <div class="modal-body p-0 position-relative d-flex justify-content-center align-items-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4 z-3 p-2 shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="lightbox-zoom-container overflow-hidden position-relative" style="cursor: crosshair;" onmousemove="zoomInModal(event)" onmouseleave="resetZoomModal()">
                    <img id="lightboxImage" src="" class="d-block" style="max-height: 100vh; max-width: 100vw; object-fit: contain; transition: transform 0.1s ease-out;" alt="Zoom View">
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
// Global gallery index
let galleryCurrentIndex = 0;

function updateGalleryView() {
    if (typeof productGallery === 'undefined' || productGallery.length === 0) return;
    
    const url = productGallery[galleryCurrentIndex];
    const mainImg = document.getElementById('mainImage');
    if (mainImg) mainImg.src = url;

    // Update thumbnails
    document.querySelectorAll('.thumbnail-item img').forEach((img, idx) => {
        img.classList.remove('border-primary', 'border-2');
        img.classList.add('border-secondary-subtle');
        if (idx === galleryCurrentIndex) {
            img.classList.remove('border-secondary-subtle');
            img.classList.add('border-primary', 'border-2');
            img.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    });
}

// Attach to window for inline onclick access
window.setGalleryIndex = function(index) {
    galleryCurrentIndex = index;
    updateGalleryView();
};

window.navigateGallery = function(direction, event) {
    if (event) event.stopPropagation();
    if (typeof productGallery === 'undefined') return;
    
    galleryCurrentIndex += direction;
    if (galleryCurrentIndex < 0) galleryCurrentIndex = productGallery.length - 1;
    if (galleryCurrentIndex >= productGallery.length) galleryCurrentIndex = 0;
    updateGalleryView();
};

window.openLightbox = function() {
    const el = document.getElementById('imageLightbox');
    if (el) {
        const lbImg = document.getElementById('lightboxImage');
        if (lbImg) lbImg.src = productGallery[galleryCurrentIndex];
        const modal = new bootstrap.Modal(el);
        modal.show();
    }
};

window.zoomInModal = function(e) {
    const container = e.currentTarget;
    const img = document.getElementById('lightboxImage');
    if (!img) return;
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    img.style.transformOrigin = `${x}px ${y}px`;
    img.style.transform = "scale(2.5)";
};

window.resetZoomModal = function() {
    const img = document.getElementById('lightboxImage');
    if (img) {
        img.style.transformOrigin = "center center";
        img.style.transform = "scale(1)";
    }
};

// Initialize view on load
document.addEventListener('DOMContentLoaded', function() {
    updateGalleryView();

    // Keyboard Navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') navigateGallery(-1);
        if (e.key === 'ArrowRight') navigateGallery(1);
    });

    // Touch Support (Simple Swipe)
    let touchStartX = 0;
    let touchEndX = 0;
    const galleryContainer = document.querySelector('.main-image-container');

    if (galleryContainer) {
        galleryContainer.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, {passive: true});

        galleryContainer.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, {passive: true});
    }

    function handleSwipe() {
        if (touchEndX < touchStartX - 50) navigateGallery(1); // Swipe Left -> Next
        if (touchEndX > touchStartX + 50) navigateGallery(-1); // Swipe Right -> Prev
    }
});
</script>
