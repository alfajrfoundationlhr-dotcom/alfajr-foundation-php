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
    name,
    email,
    phone,
    subject,
    is_read,
    created_at
FROM messages
";

$params = [];

if ($search !== '') {

    $sql .= "
    WHERE
        name LIKE :search
        OR email LIKE :search
        OR subject LIKE :search
    ";

    $params['search'] = "%{$search}%";

}

$sql .= "
ORDER BY
    is_read ASC,
    created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="mb-1">

            Messages

        </h2>

        <p class="text-muted mb-0">

            Manage contact form messages.

        </p>

    </div>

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

<?php endif; ?>

<div class="card shadow-sm border-0 mb-4">

<div class="card-body">

<form method="get">

<div class="row g-2">

<div class="col-md-10">

<input
    type="text"
    name="search"
    class="form-control"
    placeholder="Search by name, email or subject..."
    value="<?= e($search); ?>">

</div>

<div class="col-md-2 d-grid">

<button
    class="btn btn-outline-primary"
    type="submit">

    Search

</button>

</div>

</div>

</form>

</div>

</div><div class="card shadow-sm border-0">

<div class="card-body p-0">

<?php if (!empty($messages)) : ?>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead class="table-light">

<tr>

<th width="70">#</th>

<th>Name</th>

<th>Email</th>

<th>Subject</th>

<th width="120">Status</th>

<th width="170">Date</th>

<th width="180" class="text-end">

Actions

</th>

</tr>

</thead>

<tbody>

<?php foreach ($messages as $message) : ?>

<tr>

<td>

<?= (int)$message['id']; ?>

</td>

<td>

<strong>

<?= e($message['name']); ?>

</strong>

<?php if (!empty($message['phone'])) : ?>

<br>

<small class="text-muted">

<?= e($message['phone']); ?>

</small>

<?php endif; ?>

</td>

<td>

<?= e($message['email']); ?>

</td>

<td>

<?= e($message['subject'] ?: 'No Subject'); ?>

</td>

<td>

<?php if ((int)$message['is_read'] === 1) : ?>

<span class="badge bg-success">

Read

</span>

<?php else : ?>

<span class="badge bg-warning text-dark">

Unread

</span>

<?php endif; ?>

</td>

<td>

<?= formatDate($message['created_at']); ?>

</td>

<td class="text-end">

<a
    href="message-view.php?id=<?= (int)$message['id']; ?>"
    class="btn btn-sm btn-outline-primary">

View

</a>

<form
    method="post"
    action="message-delete.php"
    class="d-inline"
    onsubmit="return confirm('Delete this message?');">

    <?= csrf_field(); ?>

    <input
        type="hidden"
        name="id"
        value="<?= (int)$message['id']; ?>">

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

        <i class="bi bi-envelope display-3 text-muted"></i>

    </div>

    <h4>

        No Messages Found

    </h4>

    <p class="text-muted mb-0">

        <?php if ($search !== '') : ?>

            No messages matched your search.

        <?php else : ?>

            There are no contact messages yet.

        <?php endif; ?>

    </p>

</div>

<?php endif; ?>

</div>

</div>

</div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>