<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {

    setFlash('danger', 'Invalid news ID.');

    redirect('news.php');

}

$stmt = $pdo->prepare("
    SELECT *
    FROM news
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {

    setFlash('danger', 'News article not found.');

    redirect('news.php');

}

$errors = [];

$title = $news['title'];
$slug = $news['slug'];
$short_description = $news['short_description'];
$description = $news['description'];
$image = $news['image'];
$featured = (int)$news['featured'];
$status = $news['status'];
$display_order = (int)$news['display_order'];

if (isPost()) {

    verify_csrf();

    $title = clean($_POST['title'] ?? '');

    $slug = clean($_POST['slug'] ?? '');

    $short_description = clean($_POST['short_description'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $featured = isset($_POST['featured']) ? 1 : 0;

    $status = normalizeStatus($_POST['status'] ?? 'active');

    $display_order = (int)($_POST['display_order'] ?? 0);

    if ($title === '') {

        $errors[] = 'News title is required.';

    }

    if ($slug === '') {

        $slug = createSlug($title);

    }

    $slug = uniqueSlug(
        $pdo,
        'news',
        $slug,
        $id
    );
        if (!empty($_FILES['image']['name'])) {

        $newImage = uploadImage(
            $_FILES['image'],
            __DIR__ . '/uploads/news',
            $errors
        );

        if ($newImage !== null) {

            deleteImage(
                __DIR__ . '/uploads/news',
                $image
            );

            $image = $newImage;

        }

    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE news
            SET
                title = :title,
                slug = :slug,
                short_description = :short_description,
                description = :description,
                image = :image,
                featured = :featured,
                status = :status,
                display_order = :display_order
            WHERE id = :id
        ");

        $stmt->execute([

            ':title' => $title,
            ':slug' => $slug,
            ':short_description' => $short_description,
            ':description' => $description,
            ':image' => $image,
            ':featured' => $featured,
            ':status' => $status,
            ':display_order' => $display_order,
            ':id' => $id

        ]);

        setFlash(
            'success',
            'News article updated successfully.'
        );

        redirect('news.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>Edit News</h2>

        <p class="text-muted mb-0">

            Update news article information.

        </p>

    </div>

    <a
        href="news.php"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>

        Back to News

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
            method="post"
            enctype="multipart/form-data">

            <?= csrf_field(); ?>

            <div class="row">

                <div class="col-lg-8">

                    <div class="mb-3">

                        <label class="form-label">

                            News Title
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

                    <div class="mb-3">

                        <label class="form-label">

                            Short Description

                        </label>

                        <textarea
                            name="short_description"
                            rows="3"
                            class="form-control"><?= e($short_description); ?></textarea>

                    </div>
                                        <div class="mb-3">

                        <label class="form-label">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="8"
                            class="form-control"><?= e($description); ?></textarea>

                    </div>

                    <?php if (!empty($image)) : ?>

                    <div class="mb-4">

                        <label class="form-label">

                            Current Image

                        </label>

                        <div>

                            <img
                                src="uploads/news/<?= rawurlencode($image); ?>"
                                alt="<?= e($title); ?>"
                                class="img-thumbnail"
                                style="max-width:220px;">

                        </div>

                    </div>

                    <?php endif; ?>

                    <div class="mb-4">

                        <label class="form-label">

                            Replace Image

                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <div class="form-text">

                            Leave this field empty to keep the current image.

                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card bg-light border-0">

                        <div class="card-body">

                            <h5 class="mb-3">

                                Publish

                            </h5>

                            <div class="form-check mb-3">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="featured"
                                    name="featured"
                                    value="1"
                                    <?= checked($featured); ?>

                                >

                                <label
                                    class="form-check-label"
                                    for="featured">

                                    Featured News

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

                            <div class="mb-4">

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
                                                        <div class="d-grid gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-check-circle"></i>

                                    Update News

                                </button>

                                <a
                                    href="news.php"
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