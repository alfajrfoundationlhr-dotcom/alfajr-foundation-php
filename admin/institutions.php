<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$stmt = $pdo->query("
    SELECT *
    FROM institutions
    ORDER BY display_order ASC, id DESC
");

$institutions = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>Institutions</h2>

            <p class="text-muted mb-0">

                Manage all institutions.

            </p>

        </div>

        <a
            href="institution-add.php"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Institution

        </a>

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

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="90">Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Display Order</th>
                        <th width="170" class="text-center">Actions</th>

                    </tr>

                </thead>

                <tbody>
                    <?php if (empty($institutions)) : ?>

                        <tr>

                            <td colspan="7" class="text-center text-muted py-4">

                                No institutions found.

                            </td>

                        </tr>

                    <?php else : ?>

                        <?php foreach ($institutions as $institution) : ?>

                            <tr>

                                <td>
                                    <?php if (!empty($institution['image'])) : ?>
                                        <img src="uploads/institutions/<?= e($institution['image']); ?>" alt="<?= e($institution['name']); ?>" class="img-fluid rounded" style="max-height: 60px; object-fit: cover;">
                                    <?php else : ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <strong><?= e($institution['name']); ?></strong>
                                </td>

                                <td>
                                    <?= e($institution['category']); ?>
                                </td>

                                <td>
                                    <?php if (($institution['status'] ?? 'active') === 'active') : ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if (!empty($institution['featured'])) : ?>
                                        <span class="badge bg-warning text-dark">Featured</span>
                                    <?php else : ?>
                                        <span class="badge bg-light text-dark">Normal</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= (int) ($institution['display_order'] ?? 0); ?>
                                </td>

                                <td class="text-center">
                                    <a href="institution-edit.php?id=<?= (int) $institution['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form method="post" action="institution-delete.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this institution?');">
                                        <input type="hidden" name="id" value="<?= (int) $institution['id']; ?>">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>