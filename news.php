<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/functions.php';

$newsList = getNews();
$pageTitle = "News & Updates | " . $foundationName;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div style="padding: 120px 0 80px; min-height: 70vh; background: #06142D; color: #fff;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="margin-bottom: 30px;">
            <a href="index.php" style="color: #D4AF37; text-decoration: none; font-weight: 500; font-family: 'Outfit', sans-serif;">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to Home
            </a>
        </div>
        
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 40px;">
            News & Recent Updates
        </h1>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
            <?php if (!empty($newsList)): ?>
                <?php foreach ($newsList as $item): ?>
                    <article style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; transition: 0.3s;">
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?= imageUrl('news', $item['image']); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?= htmlspecialchars($item['title']); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: #0b1e3f; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-newspaper" style="font-size: 3rem; color: rgba(255,255,255,0.1);"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column;">
                            <div style="color: #D4AF37; font-size: 0.85rem; margin-bottom: 10px; font-weight: 500;">
                                <?= date('F j, Y', strtotime($item['created_at'])); ?>
                            </div>
                            <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 600; margin-bottom: 12px; color: #fff;">
                                <?= htmlspecialchars($item['title']); ?>
                            </h3>
                            <p style="font-family: 'Inter', sans-serif; font-size: 0.95rem; line-height: 1.6; color: #b0c4de; margin-bottom: 20px; flex-grow: 1;">
                                <?= htmlspecialchars($item['short_description']); ?>
                            </p>
                            <a href="news-detail.php?id=<?= (int)$item['id']; ?>" style="color: #D4AF37; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                                Read Full Article <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #b0c4de; font-size: 1.1rem;">No recent news articles published yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
