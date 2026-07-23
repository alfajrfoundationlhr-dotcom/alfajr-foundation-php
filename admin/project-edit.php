<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$success = '';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: projects.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: projects.php');
    exit;
}

$form = [
    'title' => $project['title'] ?? '',
    'short_description' => $project['short_description'] ?? '',
    'full_description' => $project['full_description'] ?? '',
    'featured' => (string) ($project['featured'] ?? 0),
    'status' => $project['status'] ?? 'active',
    'display_order' => (string) ($project['display_order'] ?? 0),
    'image' => $project['image'] ?? ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
    } catch (RuntimeException $exception) {
        $errors[] = $exception->getMessage();
    }

    $form['title'] = trim($_POST['title'] ?? '');
    $form['short_description'] = trim($_POST['short_description'] ?? '');
    $form['full_description'] = trim($_POST['full_description'] ?? '');
    $form['featured'] = isset($_POST['featured']) ? '1' : '0';
    $form['status'] = in_array($_POST['status'] ?? 'active', ['active', 'inactive'], true) ? $_POST['status'] : 'active';
    $form['display_order'] = trim($_POST['display_order'] ?? '0');

    if ($form['title'] === '') {
        $errors[] = 'Project title is required.';
    }

    if ($form['short_description'] === '') {
        $errors[] = 'Short description is required.';
    }

    if ($form['display_order'] !== '' && !ctype_digit($form['display_order'])) {
        $errors[] = 'Display order must be a whole number.';
    }

    $newImageName = $form['image'];
    if (!empty($_FILES['image']['name'])) {
        try {
            $newImageName = uploadImage($_FILES['image'], __DIR__ . '/uploads/projects');
            if ($newImageName && $form['image'] && $form['image'] !== $newImageName) {
                deleteImage($form['image'], __DIR__ . '/uploads/projects');
            }
        } catch (Exception $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if (empty($errors)) {
        $slug = createSlug($form['title']);

        $columnStmt = $pdo->query('SHOW COLUMNS FROM projects');
        $columns = $columnStmt->fetchAll(PDO::FETCH_COLUMN);

        $updateFields = [
            'title = :title',
            'description = :description'
        ];
        $params = [
            ':title' => $form['title'],
            ':description' => $form['short_description'],
            ':id' => $id
        ];

        if (in_array('short_description', $columns, true)) {
            $updateFields[] = 'short_description = :short_description';
            $params[':short_description'] = $form['short_description'];
        }

        if (in_array('full_description', $columns, true)) {
            $updateFields[] = 'full_description = :full_description';
            $params[':full_description'] = $form['full_description'];
        }

        if (in_array('featured', $columns, true)) {
            $updateFields[] = 'featured = :featured';
            $params[':featured'] = (int) $form['featured'];
        }

        if (in_array('display_order', $columns, true)) {
            $updateFields[] = 'display_order = :display_order';
            $params[':display_order'] = (int) $form['display_order'];
        }

        if (in_array('slug', $columns, true)) {
            $slugCheck = $pdo->prepare('SELECT id FROM projects WHERE slug = :slug AND id != :id LIMIT 1');
            $slugCheck->execute([':slug' => $slug, ':id' => $id]);
            if ($slugCheck->fetch()) {
                $slug = $slug . '-' . time();
            }
            $updateFields[] = 'slug = :slug';
            $params[':slug'] = $slug;
        }

        $updateFields[] = 'status = :status';
        $params[':status'] = $form['status'];

        $updateFields[] = 'image = :image';
        $params[':image'] = $newImageName;

        $sql = 'UPDATE projects SET ' . implode(', ', $updateFields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $_SESSION['project_success'] = 'Project updated successfully.';
        header('Location: projects.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Edit Project</h2>
                <p class="text-muted mb-0">Update project details, visibility and media.</p>
            </div>
            <a href="projects.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Projects
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <form method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Project Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo e($form['title']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="3" required><?php echo e($form['short_description']); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Description</label>
                                <textarea name="full_description" class="form-control" rows="6"><?php echo e($form['full_description']); ?></textarea>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="border rounded-4 p-3 bg-light h-100">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Featured</label>
                                    <select name="featured" class="form-select">
                                        <option value="0" <?php echo $form['featured'] === '0' ? 'selected' : ''; ?>>No</option>
                                        <option value="1" <?php echo $form['featured'] === '1' ? 'selected' : ''; ?>>Yes</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" <?php echo $form['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $form['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Display Order</label>
                                    <input type="number" name="display_order" class="form-control" value="<?php echo e($form['display_order']); ?>" min="0">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Current Image Preview</label>
                                    <?php if (!empty($form['image'])): ?>
                                        <img src="uploads/projects/<?php echo e($form['image']); ?>" alt="Current Project Image" class="img-fluid rounded-3 mb-3" style="max-height:160px;object-fit:cover;">
                                    <?php else: ?>
                                        <div class="border rounded-3 p-3 text-center bg-white text-muted">No image uploaded</div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label fw-semibold">Replace Image</label>
                                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                    <div class="form-text">Allowed formats: JPG, JPEG, PNG, WEBP. Max 2MB.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="projects.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="fas fa-save me-2"></i>Update Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
