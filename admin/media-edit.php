<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {

    setFlash('danger', 'Invalid media ID.');

    redirect('media.php');

}

$stmt = $pdo->prepare("
    SELECT *
    FROM media
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$media = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$media) {

    setFlash('danger', 'Media not found.');

    redirect('media.php');

}

$errors = [];

$title      = $media['title'];
$media_type = $media['media_type'];
$file_path  = $media['file_path'];
$video_link = $media['video_link'];

if (isPost()) {

    verify_csrf();

    $title = clean($_POST['title'] ?? '');

    $media_type = $_POST['media_type'] ?? 'image';

    $video_link = trim($_POST['video_link'] ?? '');

    if ($title === '') {

        $errors[] = 'Media title is required.';

    }

    if (!in_array($media_type, ['image', 'video'], true)) {

        $errors[] = 'Invalid media type.';

    }
        if ($media_type === 'image') {

        if (!empty($_FILES['image']['name'])) {

            $newImage = uploadImage(
                $_FILES['image'],
                __DIR__ . '/uploads/media',
                $errors
            );

            if ($newImage !== null) {

                deleteImage(
                    __DIR__ . '/uploads/media',
                    $file_path
                );

                $file_path = $newImage;
            }

        }

        $video_link = null;

    } else {

        $file_path = $media['file_path'];

        if ($video_link === '') {

            $errors[] = 'Video link is required.';

        } elseif (!isValidUrl($video_link)) {

            $errors[] = 'Please enter a valid video URL.';

        }

    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE media
            SET
                title = :title,
                media_type = :media_type,
                file_path = :file_path,
                video_link = :video_link
            WHERE id = :id
        ");

        $stmt->execute([

            ':title'      => $title,
            ':media_type' => $media_type,
            ':file_path'  => $file_path,
            ':video_link' => $video_link,
            ':id'         => $id

        ]);

        setFlash(
            'success',
            'Media updated successfully.'
        );

        redirect('media.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>Edit Media</h2>

        <p class="text-muted mb-0">

            Update image or video information.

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
                                <?= selected($media_type, 'image'); ?>>

                                Image

                            </option>

                            <option
                                value="video"
                                <?= selected($media_type, 'video'); ?>>

                                Video

                            </option>

                        </select>

                    </div>

                    <?php if (!empty($file_path)) : ?>

                    <div class="mb-4">

                        <label class="form-label">

                            Current Image

                        </label>

                        <div>

                            <img
                                src="uploads/media/<?= e($file_path); ?>"
                                class="img-thumbnail"
                                style="max-width:220px;">

                        </div>

                    </div>

                    <?php endif; ?>
                                        <div
                        id="imageBox"
                        class="mb-4">

                        <label class="form-label">

                            Replace Image

                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <div class="form-text">

                            Leave empty to keep the current image.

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
                            value="<?= e((string)$video_link); ?>">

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

                                    Update Media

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

document.addEventListener('DOMContentLoaded', function () {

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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
