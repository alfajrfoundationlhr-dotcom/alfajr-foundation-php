<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirect('donations.php');

}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid donation ID.'
    );

    redirect('donations.php');

}

$stmt = $pdo->prepare("
    SELECT image
    FROM donations
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {

    setFlash(
        'danger',
        'Donation not found.'
    );

    redirect('donations.php');

}

if (!empty($donation['image'])) {

    deleteImage(
        $donation['image'],
        __DIR__ . '/uploads/donations'
    );

}

$stmt = $pdo->prepare("
    DELETE
    FROM donations
    WHERE id = :id
");

$stmt->execute([
    ':id' => $id
]);

setFlash(
    'success',
    'Donation deleted successfully.'
);

redirect('donations.php');