<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$errors = [];

$name = '';
$category = '';
$short_description = '';
$description = '';
$featured = 0;
$status = 'active';
$display_order = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = ($_POST['status'] ?? 'active') === 'inactive'
        ? 'inactive'
        : 'active';
    $display_order = (int)($_POST['display_order'] ?? 0);

    if ($name === '') {
        $errors[] = 'Institution name is required.';
    }

    if ($category === '') {
        $errors[] = 'Category is required.';
    }

    $slug = generateUniqueSlug(
        $pdo,
        'institutions',
        $name
    );

    $image = null;

    if (!empty($_FILES['image']['name'])) {

        $image = uploadImage(
            $_FILES['image'],
            __DIR__ . '/uploads/institutions',
            $errors
        );

    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO institutions
            (
                name,
                slug,
                category,
                short_description,
                description,
                image,
                featured,
                status,
                display_order
            )
            VALUES
            (
                :name,
                :slug,
                :category,
                :short_description,
                :description,
                :image,
                :featured,
                :status,
                :display_order
            )
        ");

        $stmt->execute([

            ':name' => $name,
            ':slug' => $slug,
            ':category' => $category,
            ':short_description' => $short_description,
            ':description' => $description,
            ':image' => $image,
            ':featured' => $featured,
            ':status' => $status,
            ':display_order' => $display_order

        ]);

        setFlash(
            'success',
            'Institution added successfully.'
        );

        redirect('institutions.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>Add New Institution</h2>

            <p class="text-muted mb-0">
                Create a new institution.
            </p>

        </div>

        <a href="institutions.php"
           class="btn btn-outline-secondary">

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

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>

<?php if (hasFlash()) :

    $flash = getFlash();

?>

    <div class="alert alert-<?= e($flash['type']); ?> alert-dismissible fade show" role="alert">

        <?= e($flash['message']); ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>

<div class="card shadow-sm border-0">

    <div class="card-body">

        <form
            method="post"
            enctype="multipart/form-data">

            <?= csrf_field(); ?>

            <div class="row">

                <div class="col-lg-8">

                    <div class="mb-3">

                        <label class="form-label">

                            Institution Name
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= e($name); ?>"
                            maxlength="255"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Category
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="category"
                            class="form-control"
                            value="<?= e($category); ?>"
                            maxlength="150"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Short Description

                        </label>

                        <textarea
                            name="short_description"
                            class="form-control"
                            rows="4"><?= e($short_description); ?></textarea>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">

                            Full Description

                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="8"><?= e($description); ?></textarea>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card bg-light border-0">

                        <div class="card-body">

                            <h5 class="mb-3">

                                Institution Settings

                            </h5>
                                                        <div class="form-check form-switch mb-4">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="featured"
                                    name="featured"
                                    value="1"
                                    <?= checked($featured); ?>>

                                <label
                                    class="form-check-label"
                                    for="featured">

                                    Featured Institution

                                </label>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Status

                                </label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option
                                        value="active"
                                        <?= selected($status, 'active'); ?>>

                                        Active

                                    </option>

                                    <option
                                        value="inactive"
                                        <?= selected($status, 'inactive'); ?>>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Display Order

                                </label>

                                <input
                                    type="number"
                                    name="display_order"
                                    class="form-control"
                                    min="0"
                                    value="<?= (int)$display_order; ?>">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Institution Image

                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <div class="form-text">

                                    Allowed:
                                    JPG, JPEG, PNG, WEBP

                                    <br>

                                    Maximum size:
                                    2 MB

                                </div>

                            </div>

                            <div class="d-grid gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-check-circle"></i>

                                    Save Institution

                                </button>

                                <a
                                    href="institutions.php"
                                    class="btn btn-outline-secondary">

                                    Cancel

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
                    </form>

    </div>

</div>

</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>