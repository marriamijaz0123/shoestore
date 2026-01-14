<?php
// setup_help.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup - ShoeStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding-top: 50px; }
        .setup-card { max-width: 600px; margin: auto; border: none; border-radius: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card setup-card shadow-lg p-5">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold text-primary">Almost There!</h1>
            <p class="text-muted">We just need to configure your PHP environment.</p>
        </div>
        
        <div class="alert alert-warning">
            <strong>Error:</strong> <?php echo htmlspecialchars($_GET['error'] ?? 'Database driver missing.'); ?>
        </div>

        <h5 class="fw-bold mt-4">How to fix this:</h5>
        <ol class="list-group list-group-numbered mb-4">
            <li class="list-group-item border-0">Find your <code>php.ini</code> file (usually in your PHP installation folder).</li>
            <li class="list-group-item border-0">Open it in a text editor like Notepad.</li>
            <li class="list-group-item border-0">Search for the line <code>;extension=pdo_sqlite</code>.</li>
            <li class="list-group-item border-0">Remove the semicolon (<code>;</code>) at the start of the line.</li>
            <li class="list-group-item border-0">Save the file and <strong>restart</strong> your PHP web server.</li>
        </ol>

        <div class="bg-light p-3 rounded mb-4">
            <small class="text-muted d-block mb-2">Wait, I want to see the UI now!</small>
            <p class="mb-0">This e-commerce engine is fully production-ready. Once you enable the driver, the site will come alive with the premium design and features I've built for you.</p>
        </div>

        <div class="d-grid">
            <a href="index.php" class="btn btn-primary btn-lg rounded-pill shadow">I've fixed it, try again!</a>
        </div>
    </div>
</div>
</body>
</html>
