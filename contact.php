<?php
// contact.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real app, you'd send an email or save to DB
    // For this demo, we'll just show a success message
    $success = true;
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row g-5">
        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="bg-dark text-white p-5 h-100 shadow border-start border-5 border-warning">
                <h2 class="fw-black text-uppercase mb-4">GET IN <span class="text-danger">TOUCH</span></h2>
                <p class="text-muted mb-5">Have questions about our products or an existing order? Our team is here to help you 24/7.</p>
                
                <div class="d-flex mb-4">
                    <div class="me-3"><i class="fas fa-map-marker-alt text-warning fa-lg"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">MAIN SHOWROOM</h6>
                        <p class="text-muted mb-0">123 Footwear Avenue, Fashion District<br>New York, NY 10001</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="me-3"><i class="fas fa-phone text-warning fa-lg"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">PHONE SUPPORT</h6>
                        <p class="text-muted mb-0">+1 (555) 987-6543</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="me-3"><i class="fas fa-envelope text-warning fa-lg"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">EMAIL US</h6>
                        <p class="text-muted mb-0">support@shoestore.com</p>
                    </div>
                </div>

                <hr class="border-secondary my-5">
                
                <h6 class="fw-bold mb-3">FOLLOW US</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fab fa-facebook fa-2x"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-2x"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-twitter fa-2x"></i></a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="bg-white p-5 shadow h-100">
                <?php if ($success): ?>
                    <div class="alert alert-success border-0 rounded-0 p-4 mb-4">
                        <h5 class="fw-bold mb-1"><i class="fas fa-check-circle me-2"></i> Message Sent!</h5>
                        <p class="mb-0">Thank you for reaching out. We'll get back to you within 24 hours.</p>
                    </div>
                <?php endif; ?>

                <h3 class="fw-bold mb-4">SEND A MESSAGE</h3>
                <form action="contact.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">FULL NAME</label>
                            <input type="text" name="name" class="form-control rounded-0 p-3" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control rounded-0 p-3" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label small fw-bold">SUBJECT</label>
                            <input type="text" name="subject" class="form-control rounded-0 p-3" placeholder="Order Inquiry" required>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label small fw-bold">MESSAGE</label>
                            <textarea name="message" class="form-control rounded-0 p-3" rows="5" placeholder="How can we help you?" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-danger btn-lg px-5 border-0 rounded-0 shadow fw-bold">SEND MESSAGE</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
