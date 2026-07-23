<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['search'] ?? '');

$columns = [];
$columnStmt = $pdo->query('SHOW COLUMNS FROM projects');
if ($columnStmt) {
    $columns = $columnStmt->fetchAll(PDO::FETCH_COLUMN);
}

$hasDisplayOrder = in_array('display_order', $columns, true);
$hasFeatured = in_array('featured', $columns, true);

if ($hasDisplayOrder && $hasFeatured) {
    $sql = 'SELECT id, title, description, image, status, created_at, display_order, featured FROM projects WHERE title LIKE :search ORDER BY display_order ASC, created_at DESC';
} elseif ($hasDisplayOrder) {
    $sql = 'SELECT id, title, description, image, status, created_at, display_order FROM projects WHERE title LIKE :search ORDER BY display_order ASC, created_at DESC';
} else {
    $sql = 'SELECT id, title, description, image, status, created_at FROM projects WHERE title LIKE :search ORDER BY created_at DESC';
}

$stmt = $pdo->prepare($sql);
$stmt->execute([':search' => '%' . $search . '%']);
$projects = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Projects</h2>
                <p class="text-muted mb-0">Manage foundation projects, statuses and featured listings.</p>
            </div>
            <a href="project-add.php" class="btn btn-warning text-dark fw-bold">
                <i class="fas fa-plus me-2"></i>Add New Project
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <form method="get" class="row g-2 align-items-end mb-4">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Search Projects</label>
                        <input type="text" name="search" class="form-control" value="<?php echo e($search); ?>" placeholder="Search by title...">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </form>

                <?php if (empty($projects)): ?>
                    <div class="text-center py-5 border rounded-4 bg-light">
                        <div class="mb-3">
                            <i class="fas fa-folder-open fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold text-dark">No projects found</h4>
                        <p class="text-muted mb-4">Start by creating your first project for the foundation website.</p>
                        <a href="project-add.php" class="btn btn-warning text-dark fw-bold">
                            <i class="fas fa-plus me-2"></i>Add Project
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Featured</th>
                                    <th>Status</th>
                                    <th>Display Order</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($project['image'])): ?>
                                                <img src="uploads/projects/<?php echo e($project['image']); ?>" alt="<?php echo e($project['title']); ?>" class="img-fluid rounded-3" style="width:70px;height:50px;object-fit:cover;">
                                            <?php else: ?>
                                                <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center" style="width:70px;height:50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold text-dark"><?php echo e($project['title']); ?></td>
                                        <td style="max-width:280px;">
                                            <?php echo e(mb_substr($project['description'] ?? '', 0, 110)); ?>
                                            <?php if (mb_strlen($project['description'] ?? '') > 110): ?>
                                                <span>...</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $hasFeatured ? featuredBadge((int) ($project['featured'] ?? 0)) : '<span class="badge bg-secondary">N/A</span>'; ?></td>
                                        <td><?php echo statusBadge((string) ($project['status'] ?? 'inactive')); ?></td>
                                        <td><?php echo e((string) ($project['display_order'] ?? 0)); ?></td>
                                        <td><?php echo e(date('M d, Y', strtotime($project['created_at'] ?? 'now'))); ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="project-edit.php?id=<?php echo (int) $project['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form method="post" action="project-delete.php" class="d-inline" onsubmit="return confirm('Delete this project?');">
                                                    <input type="hidden" name="id" value="<?php echo (int) $project['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
