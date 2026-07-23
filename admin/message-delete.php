<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirect('messages.php');

}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid message ID.'
    );

    redirect('messages.php');

}

$stmt = $pdo->prepare("
    SELECT id
    FROM messages
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {

    setFlash(
        'danger',
        'Message not found.'
    );

    redirect('messages.php');

}

$stmt = $pdo->prepare("
    DELETE FROM messages
    WHERE id = :id
");

$stmt->execute([
    ':id' => $id
]);

setFlash(
    'success',
    'Message deleted successfully.'
);

redirect('messages.php');