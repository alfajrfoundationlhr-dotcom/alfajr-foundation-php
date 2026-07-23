<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$adminId = (int) ($_SESSION['admin_id'] ?? 0);

if ($adminId <= 0) {
    setFlash('danger', 'Invalid admin session.');
    redirect('login.php');
}

$stmt = $pdo->prepare('SELECT id, username, created_at FROM admin WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    setFlash('danger', 'Admin account not found.');
    redirect('profile.php');
}

$errors = [];
$username = $admin['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');

    if ($username === '') {
        $errors[] = 'Username is required.';
    }

    if (mb_strlen($username) > 100) {
        $errors[] = 'Username must be 100 characters or fewer.';
    }

    if (empty($errors)) {
        $checkStmt = $pdo->prepare('SELECT id FROM admin WHERE username = :username AND id != :id LIMIT 1');
        $checkStmt->execute([
            ':username' => $username,
            ':id' => $adminId,
        ]);

        if ($checkStmt->fetch(PDO::FETCH_ASSOC)) {
            $errors[] = 'Username already exists. Please choose another one.';
        }
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare('UPDATE admin SET username = :username WHERE id = :id');
        $updateStmt->execute([
            ':username' => $username,
            ':id' => $adminId,
        ]);

        setFlash('success', 'Username updated successfully.');
        redirect('profile.php');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>Edit Username</h2>

                <p class="text-muted mb-0">
                    Update your admin username.
                </p>

            </div>

            <a href="profile.php" class="btn btn-outline-secondary">
                ← Back
            </a>

        </div>

        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= e($error); ?></li>
                    <?php endforeach; ?>
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <form method="post">

                    <?= csrf_field(); ?>

                    <div class="mb-3">

                        <label class="form-label" for="username">
                            Username
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            maxlength="100"
                            value="<?= e($username); ?>"
                            required>

                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            Save Username
                        </button>

                        <a href="profile.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
