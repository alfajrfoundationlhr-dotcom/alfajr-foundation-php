<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('news.php');
}

verify_csrf();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {

    setFlash('danger', 'Invalid news ID.');

    redirect('news.php');

}

$stmt = $pdo->prepare("
    SELECT image
    FROM news
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {

    setFlash('danger', 'News article not found.');

    redirect('news.php');

}

if (!empty($news['image'])) {

    deleteImage(
        __DIR__ . '/uploads/news',
        $news['image']
    );

}

$stmt = $pdo->prepare("
    DELETE FROM news
    WHERE id = ?
");

$stmt->execute([$id]);

setFlash(
    'success',
    'News article deleted successfully.'
);

redirect('news.php');