<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Page Not Found | " . $foundationName;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div style="padding: 150px 0 100px; min-height: 75vh; background: #06142D; color: #fff; text-align: center;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 0 20px;">
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 6rem; font-weight: 800; color: #D4AF37; margin-bottom: 20px; line-height: 1;">404</h1>
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 2rem; margin-bottom: 20px; color: #fff;">Oops! Page Not Found</h2>
        <p style="font-family: 'Inter', sans-serif; font-size: 1.15rem; color: #b0c4de; margin-bottom: 40px; line-height: 1.6;">
            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        <a href="index.php" style="background: #D4AF37; color: #06142D; font-weight: 600; padding: 12px 35px; border-radius: 50px; text-decoration: none; display: inline-block; transition: 0.3s; font-family: 'Outfit', sans-serif;">
            Return to Homepage
        </a>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
