<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');

/*
|--------------------------------------------------------------------------
| Query
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id,
    title,
    image,
    featured,
    status,
    display_order,
    created_at
FROM donations
";

$params = [];

if ($search !== '') {

    $sql .= "
    WHERE
        title LIKE :search
    ";

    $params['search'] = "%{$search}%";

}

$sql .= "
ORDER BY
    display_order ASC,
    id DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Layout
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="mb-1">
            Donations
        </h2>

        <p class="text-muted mb-0">
            Manage donation campaigns.
        </p>

    </div>

    <a
        href="donation-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add Donation

    </a>

</div>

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

<?php endif; ?><div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form method="get">

            <div class="row g-2">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search donations..."
                        value="<?= e($search); ?>">

                </div>

                <div class="col-md-2 d-grid">

                    <button
                        type="submit"
                        class="btn btn-outline-primary">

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

<?php if (!empty($donations)) : ?>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

    <th width="90">Image</th>

    <th>Title</th>

    <th width="110">Featured</th>

    <th width="110">Status</th>

    <th width="120">Order</th>

    <th width="160">Created</th>

    <th width="180" class="text-end">

        Actions

    </th>

</tr>

</thead>

<tbody>

<?php foreach ($donations as $donation) : ?>

<tr>

<td>

<?php if (!empty($donation['image'])) : ?>

<img
    src="uploads/donations/<?= e($donation['image']); ?>"
    class="img-thumbnail"
    style="width:70px;height:70px;object-fit:cover;"
    alt="<?= e($donation['title']); ?>">

<?php else : ?>

<span class="text-muted">

No Image

</span>

<?php endif; ?>

</td>

<td>

<div class="fw-semibold">

<?= e($donation['title']); ?>

</div>

</td>

<td>

<?= featuredBadge((int)$donation['featured']); ?>

</td>

<td>

<?= statusBadge($donation['status']); ?>

</td>

<td>

<?= (int)$donation['display_order']; ?>

</td>

<td>

<?= formatDate($donation['created_at']); ?>

</td>

<td class="text-end">

<a
    href="donation-edit.php?id=<?= (int)$donation['id']; ?>"
    class="btn btn-sm btn-outline-primary">

    Edit

</a>

<form
    method="post"
    action="donation-delete.php"
    class="d-inline"
    onsubmit="return confirm('Delete this donation?');">

    <?= csrf_field(); ?>

    <input
        type="hidden"
        name="id"
        value="<?= (int)$donation['id']; ?>">

    <button
        type="submit"
        class="btn btn-sm btn-outline-danger">

        Delete

    </button>

</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php else : ?><div class="text-center py-5">

    <div class="mb-3">

        <i class="bi bi-heart-fill display-3 text-muted"></i>

    </div>

    <h4>

        No Donations Found

    </h4>

    <p class="text-muted mb-4">

        <?php if ($search !== '') : ?>

            No donations matched your search.

        <?php else : ?>

            There are no donation records yet.

        <?php endif; ?>

    </p>

    <a
        href="donation-add.php"
        class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add First Donation

    </a>

</div>

<?php endif; ?>

    </div>

</div>

</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>