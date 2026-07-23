<?php
declare(strict_types=1);

require_once __DIR__ . '/admin/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    header('Location: index.php#contact');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php#contact');
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO messages
    (
        name,
        email,
        phone,
        subject,
        message,
        is_read
    )
    VALUES
    (
        :name,
        :email,
        :phone,
        :subject,
        :message,
        0
    )
");

$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':phone' => $phone !== '' ? $phone : null,
    ':subject' => $subject !== '' ? $subject : null,
    ':message' => $message,
]);

header('Location: index.php#contact');
exit;
