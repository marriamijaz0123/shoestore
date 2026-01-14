<?php
// about.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="py-5 bg-dark text-white border-bottom border-warning">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="text-warning fw-bold mb-2">OUR HERITAGE</p>
                <h1 class="display-3 fw-black text-uppercase mb-4" style="letter-spacing: -3px;">STAY <span class="text-danger">AHEAD</span> OF THE CURVE</h1>
                <p class="lead mb-4">Founded in 2026, ShoeStore was built on a simple premise: Everyone deserves to walk with confidence. We don't just sell footwear; we provide the foundation for your daily excellence.</p>
                <div class="d-flex gap-3">
                    <div class="pe-4 border-end border-secondary">
                        <h4 class="fw-bold mb-0">15K+</h4>
                        <small class="text-muted">Happy Clients</small>
                    </div>
                    <div class="px-4">
                        <h4 class="fw-bold mb-0">100%</h4>
                        <small class="text-muted">Premium Quality</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=800&q=80" class="img-fluid shadow-lg" alt="Workshop">
            </div>
        </div>
    </div>
</div>

<!-- Values Section -->
<div class="container my-5 py-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 bg-white shadow-sm border-top border-5 border-danger h-100">
                <i class="fas fa-gem fa-3x mb-3 text-warning"></i>
                <h4 class="fw-bold">QUALITY FIRST</h4>
                <p class="text-muted">We source only the finest materials from around the globe to ensure durability and comfort.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white shadow-sm border-top border-5 border-dark h-100">
                <i class="fas fa-truck fa-3x mb-3 text-danger"></i>
                <h4 class="fw-bold">FAST DELIVERY</h4>
                <p class="text-muted">Our logistics network is optimized to get your new favorite pair to your doorstep in record time.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white shadow-sm border-top border-5 border-warning h-100">
                <i class="fas fa-undo fa-3x mb-3 text-dark"></i>
                <h4 class="fw-bold">EASY RETURNS</h4>
                <p class="text-muted">Not the perfect fit? No problem. Our hassle-free return policy has you covered for 30 days.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container mb-5">
    <div class="bg-danger text-white p-5 text-center shadow">
        <h2 class="fw-black text-uppercase mb-3">Ready to find your perfect fit?</h2>
        <p class="mb-4">Explore our latest collection and experience the ShoeStore difference today.</p>
        <a href="shop.php" class="btn btn-dark btn-lg px-5 rounded-0 fw-bold">SHOP NOW</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
