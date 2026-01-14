<?php
// reset_password.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

// Check if reset session exists
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_expiry'])) {
    redirect('forgot_password.php', 'Please request a password reset first.', 'warning');
}

// Check if token expired
if (strtotime($_SESSION['reset_expiry']) < time()) {
    unset($_SESSION['reset_email'], $_SESSION['reset_token'], $_SESSION['reset_expiry']);
    redirect('forgot_password.php', 'Reset link expired. Please request a new one.', 'danger');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    } elseif (strlen($password) < 8 || strlen($password) > 15) {
        $errors[] = "Password must be between 8 and 15 characters.";
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter, one lowercase, one number, and one symbol.";
    } else {
        // Update password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];
        
        try {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->execute([$hashed_password, $email]);
            
            // Clear reset session
            unset($_SESSION['reset_email'], $_SESSION['reset_token'], $_SESSION['reset_expiry']);
            
            redirect('login.php', 'Password reset successfully! Please login with your new password.', 'success');
        } catch (PDOException $e) {
            $errors[] = "Failed to reset password. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-success text-white text-center py-4">
                <h4 class="mb-0 fw-bold"><i class="fas fa-lock-open me-2"></i>Reset Password</h4>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Resetting password for:</strong><br>
                    <?php echo htmlspecialchars($_SESSION['reset_email']); ?>
                </div>

                <form action="reset_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" id="newPassword" required>
                            <span class="input-group-text bg-white cursor-pointer" onclick="togglePassword('newPassword', this)" style="cursor: pointer;">
                                <i class="fas fa-eye text-muted"></i>
                            </span>
                        </div>
                        <small class="text-muted">8-15 characters, with uppercase, lowercase, number, and symbol</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" class="form-control" id="confirmPassword" required>
                            <span class="input-group-text bg-white cursor-pointer" onclick="togglePassword('confirmPassword', this)" style="cursor: pointer;">
                                <i class="fas fa-eye text-muted"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check-circle me-2"></i>Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconSpan) {
        const input = document.getElementById(inputId);
        const icon = iconSpan.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
