<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM institutions WHERE id = ? AND status = 'active' LIMIT 1");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header('Location: index.php');
    exit;
}

$pageTitle = $item['name'] . " | " . $foundationName;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div style="padding: 120px 0 80px; min-height: 70vh; background: #06142D; color: #fff;">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
        <div style="margin-bottom: 30px;">
            <a href="index.php#institutions" style="color: #D4AF37; text-decoration: none; font-weight: 500; font-family: 'Outfit', sans-serif;">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to Institutions
            </a>
        </div>
        
        <div style="display: inline-block; background: rgba(212, 175, 55, 0.1); color: #D4AF37; padding: 6px 16px; border-radius: 50px; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 1px;">
            <?= htmlspecialchars($item['category'] ?? 'Institution'); ?>
        </div>

        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 20px; line-height: 1.2;">
            <?= htmlspecialchars($item['name']); ?>
        </h1>
        
        <?php if (!empty($item['image'])): ?>
            <div style="margin-bottom: 40px; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                <img src="<?= imageUrl('institutions', $item['image']); ?>" style="width: 100%; height: auto; max-height: 480px; object-fit: cover; display: block;" alt="<?= htmlspecialchars($item['name']); ?>">
            </div>
        <?php endif; ?>
        
        <div style="font-family: 'Inter', sans-serif; font-size: 1.1rem; line-height: 1.8; color: #b0c4de; margin-bottom: 40px;">
            <?= nl2br(htmlspecialchars($item['description'] ?: $item['short_description'])); ?>
        </div>
        
        <div style="text-align: center; margin-top: 50px;">
            <a href="index.php#contact" class="btn btn-primary" style="background: #D4AF37; color: #06142D; font-weight: 600; padding: 12px 35px; border-radius: 50px; text-decoration: none; transition: 0.3s; display: inline-block;">
                Support this Institution
            </a>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
