<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('danger', 'Invalid donation ID.');
    redirect('donations.php');
}

$stmt = $pdo->prepare("
    SELECT *
    FROM donations
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {
    setFlash('danger', 'Donation not found.');
    redirect('donations.php');
}

$errors = [];

$title = $donation['title'];
$short_description = $donation['short_description'];
$description = $donation['description'];
$bank_name = $donation['bank_name'];
$account_title = $donation['account_title'];
$account_number = $donation['account_number'];
$iban = $donation['iban'];
$featured = (int)$donation['featured'];
$status = $donation['status'];
$display_order = (int)$donation['display_order'];
$image = $donation['image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $account_title = trim($_POST['account_title'] ?? '');
    $account_number = trim($_POST['account_number'] ?? '');
    $iban = trim($_POST['iban'] ?? '');

    $featured = isset($_POST['featured']) ? 1 : 0;

    $status = ($_POST['status'] ?? 'active') === 'inactive'
        ? 'inactive'
        : 'active';

    $display_order = (int)($_POST['display_order'] ?? 0);

    if ($title === '') {
        $errors[] = 'Donation title is required.';
    }    $slug = generateUniqueSlug(
        $pdo,
        'donations',
        $title,
        $id
    );

    if (!empty($_FILES['image']['name'])) {

        try {

            $newImage = uploadImage(
                $_FILES['image'],
                __DIR__ . '/uploads/donations'
            );

            if (!empty($image)) {

                deleteImage(
                    $image,
                    __DIR__ . '/uploads/donations'
                );

            }

            $image = $newImage;

        } catch (Exception $exception) {

            $errors[] = $exception->getMessage();

        }

    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE donations
            SET
                title = :title,
                slug = :slug,
                image = :image,
                short_description = :short_description,
                description = :description,
                bank_name = :bank_name,
                account_title = :account_title,
                account_number = :account_number,
                iban = :iban,
                featured = :featured,
                status = :status,
                display_order = :display_order
            WHERE id = :id
        ");

        $stmt->execute([

            ':title' => $title,
            ':slug' => $slug,
            ':image' => $image,
            ':short_description' => $short_description,
            ':description' => $description,
            ':bank_name' => $bank_name,
            ':account_title' => $account_title,
            ':account_number' => $account_number,
            ':iban' => $iban,
            ':featured' => $featured,
            ':status' => $status,
            ':display_order' => $display_order,
            ':id' => $id

        ]);

        setFlash(
            'success',
            'Donation updated successfully.'
        );

        redirect('donations.php');

    }

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>Edit Donation</h2>

        <p class="text-muted mb-0">

            Update donation details.

        </p>

    </div>

    <a
        href="donations.php"
        class="btn btn-outline-secondary">

        ← Back

    </a>

</div><?php if (!empty($errors)) : ?>

<div class="alert alert-danger alert-dismissible fade show" role="alert">

    <strong>Please fix the following errors:</strong>

    <ul class="mb-0 mt-2">

        <?php foreach ($errors as $error) : ?>

            <li><?= e($error); ?></li>

        <?php endforeach; ?>

    </ul>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php endif; ?>

<div class="card shadow-sm border-0">

<div class="card-body">

<form method="post" enctype="multipart/form-data">

<?= csrf_field(); ?>

<div class="row">

<div class="col-lg-8">

<div class="mb-3">

<label class="form-label">
Donation Title
<span class="text-danger">*</span>
</label>

<input
    type="text"
    name="title"
    class="form-control"
    required
    value="<?= e($title); ?>">

</div>

<div class="mb-3">

<label class="form-label">Short Description</label>

<textarea
    name="short_description"
    class="form-control"
    rows="4"><?= e($short_description); ?></textarea>

</div>

<div class="mb-4">

<label class="form-label">Full Description</label>

<textarea
    name="description"
    class="form-control"
    rows="8"><?= e($description); ?></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Bank Name</label>

<input
    type="text"
    name="bank_name"
    class="form-control"
    value="<?= e($bank_name); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Account Title</label>

<input
    type="text"
    name="account_title"
    class="form-control"
    value="<?= e($account_title); ?>">

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Account Number</label>

<input
    type="text"
    name="account_number"
    class="form-control"
    value="<?= e($account_number); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">IBAN</label>

<input
    type="text"
    name="iban"
    class="form-control"
    value="<?= e($iban); ?>">

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-light border-0">

<div class="card-body">

<h5 class="mb-3">

Donation Settings

</h5>

<?php if (!empty($image)) : ?>

<div class="mb-3 text-center">

<img
    src="uploads/donations/<?= e($image); ?>"
    class="img-fluid rounded border"
    style="max-height:180px;"
    alt="Donation Image">

</div>

<?php endif; ?>

<div class="mb-3">

<label class="form-label">

Replace Image

</label>

<input
    type="file"
    name="image"
    class="form-control"
    accept=".jpg,.jpeg,.png,.webp">

</div>

<div class="form-check form-switch mb-3">

<input
    class="form-check-input"
    type="checkbox"
    name="featured"
    id="featured"
    value="1"
    <?= checked($featured); ?>>

<label
    class="form-check-label"
    for="featured">

Featured Donation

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
    <?= selected($status,'active'); ?>>

Active

</option>

<option
    value="inactive"
    <?= selected($status,'inactive'); ?>>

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
    value="<?= (int)$display_order; ?>">

</div>

<div class="d-grid gap-2">

<button
    type="submit"
    class="btn btn-primary">

<i class="bi bi-check-circle"></i>

Update Donation

</button>

<a
    href="donations.php"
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