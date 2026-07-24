<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$item = getPageBySlug($slug);

if (!$item) {
    header('Location: index.php');
    exit;
}

$pageTitle = $item['title'] . " | " . $foundationName;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div style="padding: 120px 0 80px; min-height: 70vh; background: #06142D; color: #fff;">
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        <div style="margin-bottom: 30px;">
            <a href="index.php" style="color: #D4AF37; text-decoration: none; font-weight: 500; font-family: 'Outfit', sans-serif;">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to Home
            </a>
        </div>
        
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 30px; line-height: 1.2;">
            <?= htmlspecialchars($item['title']); ?>
        </h1>
        
        <div style="font-family: 'Inter', sans-serif; font-size: 1.1rem; line-height: 1.8; color: #b0c4de;">
            <?= nl2br(htmlspecialchars($item['content'])); ?>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
