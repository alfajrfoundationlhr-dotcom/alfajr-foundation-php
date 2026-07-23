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
    title,
    media_type,
    file_path,
    video_link,
    created_at
FROM media
";

$params = [];

if ($search !== '') {

    $sql .= "
    WHERE title LIKE :search
    ";

    $params['search'] = "%{$search}%";
}

$sql .= "
ORDER BY created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$media = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="mb-1">

            Media Gallery

        </h2>

        <p class="text-muted mb-0">

            Manage images and videos.

        </p>

    </div>

    <a
        href="media-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add Media

    </a>

</div>

<?php if(hasFlash()) :

$flash=getFlash();

?>

<div class="alert alert-<?= e($flash['type']); ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<?php endif;?>
<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="get">

            <div class="row g-2">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search media..."
                        value="<?= e($search); ?>">

                </div>

                <div class="col-md-2 d-grid">

                    <button
                        class="btn btn-outline-primary"
                        type="submit">

                        <i class="bi bi-search"></i>

                        Search

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="card shadow-sm border-0">

    <div class="card-body p-0">

<?php if (!empty($media)) : ?>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

<th width="90">Preview</th>

<th>Title</th>

<th width="120">Type</th>

<th width="170">Created</th>

<th width="170" class="text-end">Actions</th>

</tr>

</thead>

<tbody>

<?php foreach ($media as $item) : ?>

<tr>

<td>

<?php if ($item['media_type'] === 'image') : ?>

    <?php if (!empty($item['file_path'])) : ?>

        <img
            src="uploads/media/<?= e($item['file_path']); ?>"
            class="img-thumbnail"
            style="width:70px;height:70px;object-fit:cover;"
            alt="<?= e($item['title']); ?>">

    <?php else : ?>

        <span class="text-muted">No Image</span>

    <?php endif; ?>

<?php else : ?>

<span class="badge bg-danger">

VIDEO

</span>

<?php endif; ?>

</td>

<td>

<div class="fw-semibold">

<?= e($item['title']); ?>

</div>

<?php if ($item['media_type'] === 'video') : ?>

<small class="text-muted">

<?= e($item['video_link']); ?>

</small>

<?php endif; ?>

</td>

<td>

<?php if ($item['media_type'] === 'image') : ?>

<span class="badge bg-success">

Image

</span>

<?php else : ?>

<span class="badge bg-primary">

Video

</span>

<?php endif; ?>

</td>

<td>

<?= formatDate($item['created_at']); ?>

</td>

<td class="text-end">

<a
    href="media-edit.php?id=<?= (int)$item['id']; ?>"
    class="btn btn-sm btn-outline-primary">

    Edit

</a>

<form method="post" action="media-delete.php" class="d-inline" onsubmit="return confirm('Delete this media?');">
    <input type="hidden" name="id" value="<?= (int) $item['id']; ?>">
    <?= csrf_field(); ?>
    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php else : ?>
    <div class="text-center py-5">

    <div class="mb-3">

        <i class="bi bi-images display-3 text-muted"></i>

    </div>

    <h4>

        No Media Found

    </h4>

    <p class="text-muted mb-4">

        <?php if ($search !== '') : ?>

            No media matched your search.

        <?php else : ?>

            Your media gallery is empty.

        <?php endif; ?>

    </p>

    <a
        href="media-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add First Media

    </a>

</div>

<?php endif; ?>

    </div>

</div>

</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
