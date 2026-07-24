<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';


require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('projects.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid project ID.'
    );

    redirect('projects.php');

}

$stmt = $pdo->prepare("
    SELECT image
    FROM projects
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {

    setFlash(
        'danger',
        'Project not found.'
    );

    redirect('projects.php');

}

if (!empty($project['image'])) {

   deleteImage(
    __DIR__ . '/uploads/projects',
    $project['image']
);

}

$stmt = $pdo->prepare("
    DELETE FROM projects
    WHERE id = ?
");

$stmt->execute([$id]);

setFlash(
    'success',
    'Project deleted successfully.'
);

redirect('projects.php');