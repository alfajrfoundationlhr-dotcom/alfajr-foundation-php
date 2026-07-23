<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$errors = [];

$title = '';
$slug = '';
$content = '';
$status = 'active';

if (isPost()) {

    verify_csrf();

    $title = clean($_POST['title'] ?? '');

    $slug = clean($_POST['slug'] ?? '');

    $content = trim($_POST['content'] ?? '');

    $status = normalizeStatus($_POST['status'] ?? 'active');

    if ($title === '') {

        $errors[] = 'Page title is required.';

    }

    if ($slug === '') {

        $slug = createSlug($title);

    }

    $slug = uniqueSlug(
        $pdo,
        'pages',
        $slug
    );

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO pages
            (
                title,
                slug,
                content,
                status
            )
            VALUES
            (
                :title,
                :slug,
                :content,
                :status
            )
        ");

        $stmt->execute([

            ':title'   => $title,
            ':slug'    => $slug,
            ':content' => $content,
            ':status'  => $status

        ]);

        setFlash(
            'success',
            'Page created successfully.'
        );

        redirect('pages.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>Add Page</h2>

        <p class="text-muted mb-0">

            Create a new website page.

        </p>

    </div>

    <a
        href="pages.php"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>

        Back to Pages

    </a>

</div>
<?php if (!empty($errors)) : ?>

<div class="alert alert-danger alert-dismissible fade show">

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

<div class="card shadow-sm border-0">

    <div class="card-body">

        <form
            method="post">

            <?= csrf_field(); ?>

            <div class="row">

                <div class="col-lg-8">

                    <div class="mb-3">

                        <label class="form-label">

                            Page Title
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            maxlength="255"
                            required
                            value="<?= e($title); ?>">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Slug

                        </label>

                        <input
                            type="text"
                            name="slug"
                            class="form-control"
                            maxlength="255"
                            value="<?= e($slug); ?>">

                        <div class="form-text">

                            Leave blank to generate automatically.

                        </div>

                    </div>
                                        <div class="mb-4">

                        <label class="form-label">

                            Page Content

                        </label>

                        <textarea
                            name="content"
                            rows="12"
                            class="form-control"><?= e($content); ?></textarea>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card bg-light border-0">

                        <div class="card-body">

                            <h5 class="mb-3">

                                Publish

                            </h5>

                            <div class="mb-4">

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

                            <div class="d-grid gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-check-circle"></i>

                                    Save Page

                                </button>

                                <a
                                    href="pages.php"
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>