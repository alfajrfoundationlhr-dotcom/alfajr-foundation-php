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
        slug,
        short_description,
        image,
        featured,
        status,
        display_order,
        created_at
    FROM news
";

$params = [];

if ($search !== '') {

    $sql .= " WHERE title LIKE :search ";

    $params[':search'] = '%' . $search . '%';

}

$sql .= "
    ORDER BY
        display_order ASC,
        created_at DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>News</h2>

        <p class="text-muted mb-0">

            Manage all news articles.

        </p>

    </div>

    <a
        href="news-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add News

    </a>

</div>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form
            method="get"
            class="row g-3">

            <div class="col-md-5">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search news..."
                    value="<?= e($search); ?>">

            </div>

            <div class="col-auto">

                <button
                    class="btn btn-outline-primary">

                    <i class="bi bi-search"></i>

                    Search

                </button>

            </div>

<?php if ($search !== '') : ?>

            <div class="col-auto">

                <a
                    href="news.php"
                    class="btn btn-outline-secondary">

                    Reset

                </a>

            </div>

<?php endif; ?>

        </form>

    </div>

</div>

<div class="card shadow-sm border-0">

<div class="card-body p-0">
    <?php if (!empty($news)) : ?>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

    <th style="width:70px;">Image</th>

    <th>Title</th>

    <th>Description</th>

    <th class="text-center">Featured</th>

    <th class="text-center">Status</th>

    <th class="text-center">Order</th>

    <th style="width:170px;" class="text-end">

        Actions

    </th>

</tr>

</thead>

<tbody>

<?php foreach ($news as $item) : ?>

<tr>

<td>

<?php if (!empty($item['image'])) : ?>

<img
    src="uploads/news/<?= rawurlencode($item['image']); ?>"
    alt="<?= e($item['title']); ?>"
    class="img-thumbnail"
    width="60"
    height="60">

<?php else : ?>

<span class="text-muted">&mdash;</span>

<?php endif; ?>

</td>

<td>

<div class="fw-semibold">

<?= e($item['title']); ?>

</div>

<?php if (!empty($item['slug'])) : ?>

<small class="text-muted">

<?= e($item['slug']); ?>

</small>

<?php endif; ?>

</td>

<td>

<?= e(truncateText($item['short_description'] ?? '', 80)); ?>

</td>
<td class="text-center">

<?php if ((int)$item['featured'] === 1) : ?>

    <span class="badge bg-warning text-dark">

        Featured

    </span>

<?php else : ?>

    <span class="badge bg-secondary">

        No

    </span>

<?php endif; ?>

</td>

<td class="text-center">

<?php if ((string)$item['status'] === 'active') : ?>

    <span class="badge bg-success">

        Active

    </span>

<?php else : ?>

    <span class="badge bg-danger">

        Inactive

    </span>

<?php endif; ?>

</td>

<td class="text-center">

<?= (int)$item['display_order']; ?>

</td>

<td class="text-end">

<a
    href="news-edit.php?id=<?= (int)$item['id']; ?>"
    class="btn btn-sm btn-outline-primary">

    Edit

</a>

<form method="post" action="news-delete.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this news article?');">
    <input type="hidden" name="id" value="<?= (int)$item['id']; ?>">
    <?= csrf_field(); ?>
    <button type="submit" class="btn btn-sm btn-outline-danger">
        Delete
    </button>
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

        <i class="bi bi-newspaper fs-1 text-muted"></i>

    </div>

    <h5>No news found</h5>

    <p class="text-muted mb-4">

        <?php if ($search !== '') : ?>

            No news matched your search.

        <?php else : ?>

            There are no news articles available yet.

        <?php endif; ?>

    </p>

    <a
        href="news-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add News

    </a>

</div>

<?php endif; ?>

</div>

</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>