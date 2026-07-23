<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$errors = [];

$title = '';
$media_type = 'image';
$video_link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $media_type = $_POST['media_type'] ?? 'image';
    $video_link = trim($_POST['video_link'] ?? '');

    if ($title === '') {
        $errors[] = 'Media title is required.';
    }

    if (!in_array($media_type, ['image', 'video'], true)) {
        $errors[] = 'Invalid media type.';
    }

    $file_path = null;

    if ($media_type === 'image') {

        if (empty($_FILES['image']['name'])) {

            $errors[] = 'Please select an image.';

        } else {

            try {
                $file_path = uploadImage(
                    $_FILES['image'],
                    __DIR__ . '/uploads/media'
                );
            } catch (Exception $exception) {
                $errors[] = $exception->getMessage();
            }

        }

    } else {

        if ($video_link === '') {
            $errors[] = 'Video link is required.';
        }

    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO media
            (
                title,
                media_type,
                file_path,
                video_link
            )
            VALUES
            (
                :title,
                :media_type,
                :file_path,
                :video_link
            )
        ");

        $stmt->execute([

            ':title'      => $title,
            ':media_type' => $media_type,
            ':file_path'  => $file_path,
            ':video_link' => $video_link

        ]);

        setFlash(
            'success',
            'Media added successfully.'
        );

        redirect('media.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>Add New Media</h2>

            <p class="text-muted mb-0">

                Upload a new image or add a video.

            </p>

        </div>

        <a
            href="media.php"
            class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>

            Back to Media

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

                            Media Title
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

                            Media Type

                        </label>

                        <select
                            name="media_type"
                            id="media_type"
                            class="form-select">

                            <option
                                value="image"
                                <?= selected($media_type,'image'); ?>>

                                Image

                            </option>

                            <option
                                value="video"
                                <?= selected($media_type,'video'); ?>>

                                Video

                            </option>

                        </select>

                    </div>

                    <div
                        id="imageBox"
                        class="mb-4">

                        <label class="form-label">

                            Upload Image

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

                            Maximum Size:
                            2 MB

                        </div>

                    </div>

                    <div
                        id="videoBox"
                        class="mb-4">

                        <label class="form-label">

                            Video Link

                        </label>

                        <input
                            type="url"
                            name="video_link"
                            class="form-control"
                            placeholder="https://youtube.com/..."
                            value="<?= e($video_link); ?>">

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card bg-light border-0">

                        <div class="card-body">

                            <h5 class="mb-3">

                                Publish

                            </h5>
                                                        <div class="d-grid gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-check-circle"></i>

                                    Save Media

                                </button>

                                <a
                                    href="media.php"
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

<script>

document.addEventListener('DOMContentLoaded', 

    function () {

    const type = document.getElementById('media_type');
    const imageBox = document.getElementById('imageBox');
    const videoBox = document.getElementById('videoBox');

    function toggleFields() {

        if (type.value === 'image') {

            imageBox.style.display = 'block';
            videoBox.style.display = 'none';

        } else {

            imageBox.style.display = 'none';
            videoBox.style.display = 'block';

        }

    }

    toggleFields();

    type.addEventListener('change', toggleFields);

});

</script>

</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
