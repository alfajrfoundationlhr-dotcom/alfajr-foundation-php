<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$success = '';
$form = [
    'title' => '',
    'short_description' => '',
    'full_description' => '',
    'featured' => '0',
    'status' => 'active',
    'display_order' => '0'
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

    $imageFileName = '';
    if (empty($_FILES['image']['name'])) {
        $errors[] = 'Project image is required.';
    } else {
        try {
            $imageFileName = uploadImage($_FILES['image'], __DIR__ . '/uploads/projects');
        } catch (Exception $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if (empty($errors)) {
        $slug = createSlug($form['title']);

        $columnStmt = $pdo->query('SHOW COLUMNS FROM projects');
        $columns = $columnStmt->fetchAll(PDO::FETCH_COLUMN);

        $insertFields = ['title', 'description', 'image', 'status', 'created_at'];
        $insertValues = [':title', ':description', ':image', ':status', 'NOW()'];
        $params = [
            ':title' => $form['title'],
            ':description' => $form['short_description'],
            ':image' => $imageFileName,
            ':status' => $form['status']
        ];

        if (in_array('short_description', $columns, true)) {
            $insertFields[] = 'short_description';
            $insertValues[] = ':short_description';
            $params[':short_description'] = $form['short_description'];
        }

        if (in_array('full_description', $columns, true)) {
            $insertFields[] = 'full_description';
            $insertValues[] = ':full_description';
            $params[':full_description'] = $form['full_description'];
        }

        if (in_array('featured', $columns, true)) {
            $insertFields[] = 'featured';
            $insertValues[] = ':featured';
            $params[':featured'] = (int) $form['featured'];
        }

        if (in_array('display_order', $columns, true)) {
            $insertFields[] = 'display_order';
            $insertValues[] = ':display_order';
            $params[':display_order'] = (int) $form['display_order'];
        }

        if (in_array('slug', $columns, true)) {
            $slugCheck = $pdo->prepare('SELECT id FROM projects WHERE slug = :slug LIMIT 1');
            $slugCheck->execute([':slug' => $slug]);
            if ($slugCheck->fetch()) {
                $slug = $slug . '-' . time();
            }
            $insertFields[] = 'slug';
            $insertValues[] = ':slug';
            $params[':slug'] = $slug;
        }

        $sql = 'INSERT INTO projects (' . implode(', ', $insertFields) . ') VALUES (' . implode(', ', $insertValues) . ')';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $_SESSION['project_success'] = 'Project added successfully.';
        header('Location: projects.php?success=1');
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
                <h2 class="fw-bold text-dark mb-1">Add New Project</h2>
                <p class="text-muted mb-0">Create a new project entry with image, metadata and status.</p>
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
                                <label class="form-label fw-semibold">Project Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="<?php echo e($form['title']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Short Description <span class="text-danger">*</span></label>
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
                                    <label class="form-label fw-semibold">Project Image <span class="text-danger">*</span></label>
                                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                                    <div class="form-text">Allowed formats: JPG, JPEG, PNG, WEBP. Max 2MB.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="projects.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="fas fa-save me-2"></i>Save Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
