<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        id,
        name,
        slug,
        category,
        short_description,
        image,
        featured,
        status,
        display_order,
        created_at
    FROM institutions
";

$params = [];

if ($search !== '') {
    $sql .= " WHERE name LIKE :search OR category LIKE :search ";
    $params[':search'] = '%' . $search . '%';
}

$sql .= "
    ORDER BY
        display_order ASC,
        id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$institutions = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Institutions</h2>
                <p class="text-muted mb-0">Manage all educational institutions, categories and statuses.</p>
            </div>
            <a href="institution-add.php" class="btn btn-warning text-dark fw-bold">
                <i class="bi bi-plus-circle"></i> Add Institution
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4">
                <form method="get" class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Search Institutions</label>
                        <input type="text" name="search" class="form-control" placeholder="Search by name or category..." value="<?= htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-dark w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                    <?php if ($search !== '') : ?>
                        <div class="col-12 mt-2">
                            <a href="institutions.php" class="btn btn-sm btn-outline-secondary">Reset Search</a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <?php if (!empty($institutions)) : ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th style="width:70px;">Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Short Description</th>
                                    <th class="text-center">Featured</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Order</th>
                                    <th style="width:170px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($institutions as $item) : ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($item['image'])) : ?>
                                                <img src="uploads/institutions/<?= rawurlencode($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>" class="img-fluid rounded-3" style="width:70px;height:50px;object-fit:cover;">
                                            <?php else : ?>
                                                <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center" style="width:70px;height:50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                <?= htmlspecialchars($item['name']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($item['category']); ?></span>
                                        </td>
                                        <td style="max-width:250px;">
                                            <div class="text-truncate">
                                                <?= htmlspecialchars($item['short_description'] ?? ''); ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($item['featured']) : ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else : ?>
                                                <span class="badge bg-light text-dark border">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($item['status'] === 'active') : ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else : ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?= (int)$item['display_order']; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="institution-edit.php?id=<?= (int)$item['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="post" action="institution-delete.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this institution?');">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="id" value="<?= (int)$item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <div class="text-center py-5 bg-light border rounded-4">
                        <div class="mb-3">
                            <i class="bi bi-building fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No institutions found</h4>
                        <p class="text-muted">There are no institutions available yet.</p>
                        <a href="institution-add.php" class="btn btn-warning text-dark fw-bold">
                            <i class="fas fa-plus me-2"></i>Add Institution
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>