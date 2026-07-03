<?php
$pageTitle = '404 - Page Not Found';
require_once 'includes/header.php';
?>

<div class="error-page">
    <div>
        <div class="error-code">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-desc">
            The page you're looking for doesn't exist or has been moved. 
            Let's get you back on track.
        </p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-house"></i> Go Home
            </a>
            <a href="reviewer.php" class="btn btn-outline-light">
                <i class="bi bi-upload"></i> Analyze Resume
            </a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
