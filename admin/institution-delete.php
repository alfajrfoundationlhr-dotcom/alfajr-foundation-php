<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('institutions.php');
}

verify_csrf();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid institution ID.'
    );

    redirect('institutions.php');
}

$stmt = $pdo->prepare("
    SELECT id, image
    FROM institutions
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$institution = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$institution) {

    setFlash(
        'danger',
        'Institution not found.'
    );

    redirect('institutions.php');
}

try {

    $pdo->beginTransaction();

    $delete = $pdo->prepare("
        DELETE FROM institutions
        WHERE id = ?
    ");

    $delete->execute([$id]);

    if (!empty($institution['image'])) {

        deleteImage(
            __DIR__ . '/uploads/institutions',
            $institution['image']
        );

    }
        $pdo->commit();

    setFlash(
        'success',
        'Institution deleted successfully.'
    );

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash(
        'danger',
        'Unable to delete the institution. Please try again.'
    );

}

redirect('institutions.php');