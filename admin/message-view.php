<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {

    setFlash(
        'danger',
        'Invalid message ID.'
    );

    redirect('messages.php');

}

$pdo->prepare("
    UPDATE messages
    SET is_read = 1
    WHERE id = :id
")->execute([
    ':id' => $id
]);

$stmt = $pdo->prepare("
    SELECT *
    FROM messages
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {

    setFlash(
        'danger',
        'Message not found.'
    );

    redirect('messages.php');

}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>

            View Message

        </h2>

        <p class="text-muted mb-0">

            Contact message details.

        </p>

    </div>

    <a
        href="messages.php"
        class="btn btn-outline-secondary">

        ← Back

    </a>

</div>
<div class="card shadow-sm border-0">

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <tr>

                <th width="220">

                    Name

                </th>

                <td>

                    <?= e($message['name']); ?>

                </td>

            </tr>

            <tr>

                <th>

                    Email

                </th>

                <td>

                    <a href="mailto:<?= e($message['email']); ?>">

                        <?= e($message['email']); ?>

                    </a>

                </td>

            </tr>

            <tr>

                <th>

                    Phone

                </th>

                <td>

                    <?= e($message['phone'] ?: '-'); ?>

                </td>

            </tr>

            <tr>

                <th>

                    Subject

                </th>

                <td>

                    <?= e($message['subject'] ?: 'No Subject'); ?>

                </td>

            </tr>

            <tr>

                <th>

                    Date

                </th>

                <td>

                    <?= formatDate($message['created_at']); ?>

                </td>

            </tr>

            <tr>

                <th>

                    Status

                </th>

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

            </tr>

            <tr>

                <th>

                    Message

                </th>

                <td style="white-space:pre-wrap;">

                    <?= e($message['message']); ?>

                </td>

            </tr>

        </table>

    </div>

</div>
<div class="mt-4 d-flex gap-2">

    <a
        href="messages.php"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>

        Back to Messages

    </a>

</div>

</div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>