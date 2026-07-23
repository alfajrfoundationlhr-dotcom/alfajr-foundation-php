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
        status,
        created_at
    FROM pages
";

$params = [];

if ($search !== '') {

    $sql .= " WHERE title LIKE :search ";

    $params[':search'] = '%' . $search . '%';

}

$sql .= "
    ORDER BY
        created_at DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>Pages</h2>

        <p class="text-muted mb-0">

            Manage website pages.

        </p>

    </div>

    <a
        href="page-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add Page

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
    placeholder="Search pages..."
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
    href="pages.php"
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
    <?php if (!empty($pages)) : ?>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

    <th style="width:80px;">ID</th>

    <th>Title</th>

    <th>Slug</th>

    <th class="text-center">Status</th>

    <th style="width:170px;" class="text-end">

        Actions

    </th>

</tr>

</thead>

<tbody>

<?php foreach ($pages as $page) : ?>

<tr>

<td>

<?= (int)$page['id']; ?>

</td>

<td>

<div class="fw-semibold">

<?= e($page['title']); ?>

</div>

</td>

<td>

<small class="text-muted">

<?= e($page['slug']); ?>

</small>

</td>

<td class="text-center">

<?php if ((string)$page['status'] === 'active') : ?>

<span class="badge bg-success">

Active

</span>

<?php else : ?>

<span class="badge bg-danger">

Inactive

</span>

<?php endif; ?>

</td>

<td class="text-end">

<a
    href="page-edit.php?id=<?= (int)$page['id']; ?>"
    class="btn btn-sm btn-outline-primary">

    Edit

</a>

<form method="post" action="page-delete.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this page?');">
    <input type="hidden" name="id" value="<?= (int)$page['id']; ?>">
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

        <i class="bi bi-file-earmark-text fs-1 text-muted"></i>

    </div>

    <h5>No pages found</h5>

    <p class="text-muted mb-4">

        <?php if ($search !== '') : ?>

            No pages matched your search.

        <?php else : ?>

            There are no pages available yet.

        <?php endif; ?>

    </p>

    <a
        href="page-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add Page

    </a>

</div>

<?php endif; ?>

</div>

</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>