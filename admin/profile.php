<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$adminId = (int) ($_SESSION['admin_id'] ?? 0);

$admin = null;

if ($adminId > 0) {
    $stmt = $pdo->prepare('SELECT id, username, created_at FROM admin WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $adminId]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$admin) {
    setFlash('danger', 'Admin account not found.');
    redirect('login.php');
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="mb-1">
                    Profile
                </h2>

                <p class="text-muted mb-0">
                    Manage your admin account details.
                </p>

            </div>

        </div>

        <?php if (hasFlash()) :
            $flash = getFlash();
        ?>
            <div class="alert alert-<?= e($flash['type']); ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Username
                        </label>

                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <?= e($admin['username']); ?>
                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Account Created Date
                        </label>

                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <?= e(formatDate($admin['created_at'])); ?>
                        </div>

                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">

                    <a href="profile-edit.php" class="btn btn-primary">
                        Edit Username
                    </a>

                    <a href="change-password.php" class="btn btn-outline-secondary">
                        Change Password
                    </a>

                </div>

            </div>

        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
