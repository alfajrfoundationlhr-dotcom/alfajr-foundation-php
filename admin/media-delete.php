<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('danger', 'Invalid request method.');
    redirect('media.php');
}

verify_csrf();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {

    setFlash('danger', 'Invalid media ID.');

    redirect('media.php');

}

$stmt = $pdo->prepare("
    SELECT file_path
    FROM media
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$media = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$media) {

    setFlash('danger', 'Media not found.');

    redirect('media.php');

}

if (!empty($media['file_path'])) {

    deleteImage(
        __DIR__ . '/uploads/media',
        $media['file_path']
    );

}

$stmt = $pdo->prepare("
    DELETE FROM media
    WHERE id = ?
");

$stmt->execute([$id]);

setFlash(
    'success',
    'Media deleted successfully.'
);

redirect('media.php');
