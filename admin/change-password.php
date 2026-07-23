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

$stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    setFlash('danger', 'Admin account not found.');
    redirect('profile.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errors[] = 'All password fields are required.';
    }

    if (!empty($currentPassword) && !password_verify($currentPassword, $admin['password_hash'])) {
        $errors[] = 'Current password is incorrect.';
    }

    if ($newPassword !== '' && strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters long.';
    }

    if ($newPassword !== '' && $confirmPassword !== '' && $newPassword !== $confirmPassword) {
        $errors[] = 'New password and confirmation must match.';
    }

    if ($newPassword !== '' && $currentPassword !== '' && password_verify($newPassword, $admin['password_hash'])) {
        $errors[] = 'New password must be different from your current password.';
    }

    if (empty($errors)) {
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $updateStmt = $pdo->prepare('UPDATE admin SET password_hash = :password_hash WHERE id = :id');
        $updateStmt->execute([
            ':password_hash' => $newPasswordHash,
            ':id' => $adminId,
        ]);

        setFlash('success', 'Password changed successfully.');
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

                <h2>Change Password</h2>

                <p class="text-muted mb-0">
                    Update your admin password securely.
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
                        <label class="form-label" for="current_password">
                            Current Password
                            <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="new_password">
                            New Password
                            <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="new_password" id="new_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="confirm_password">
                            Confirm New Password
                            <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Update Password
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
