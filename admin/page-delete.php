<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages.php');
}

verify_csrf();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid page ID.'
    );

    redirect('pages.php');

}

$stmt = $pdo->prepare("
    SELECT id
    FROM pages
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {

    setFlash(
        'danger',
        'Page not found.'
    );

    redirect('pages.php');

}

$stmt = $pdo->prepare("
    DELETE FROM pages
    WHERE id = ?
");

$stmt->execute([$id]);

setFlash(
    'success',
    'Page deleted successfully.'
);

redirect('pages.php');