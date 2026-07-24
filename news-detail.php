<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND status = 'published' LIMIT 1");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header('Location: news.php');
    exit;
}

$pageTitle = $item['title'] . " | " . $foundationName;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div style="padding: 120px 0 80px; min-height: 70vh; background: #06142D; color: #fff;">
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        <div style="margin-bottom: 30px;">
            <a href="news.php" style="color: #D4AF37; text-decoration: none; font-weight: 500; font-family: 'Outfit', sans-serif;">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to News
            </a>
        </div>
        
        <div style="color: #D4AF37; font-size: 0.95rem; margin-bottom: 12px; font-weight: 500; font-family: 'Inter', sans-serif;">
            Published on <?= date('F j, Y', strtotime($item['created_at'])); ?>
        </div>

        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 25px; line-height: 1.2;">
            <?= htmlspecialchars($item['title']); ?>
        </h1>
        
        <?php if (!empty($item['image'])): ?>
            <div style="margin-bottom: 40px; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                <img src="<?= imageUrl('news', $item['image']); ?>" style="width: 100%; height: auto; max-height: 450px; object-fit: cover; display: block;" alt="<?= htmlspecialchars($item['title']); ?>">
            </div>
        <?php endif; ?>
        
        <div style="font-family: 'Inter', sans-serif; font-size: 1.1rem; line-height: 1.8; color: #b0c4de;">
            <?= nl2br(htmlspecialchars($item['description'] ?: $item['short_description'])); ?>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
