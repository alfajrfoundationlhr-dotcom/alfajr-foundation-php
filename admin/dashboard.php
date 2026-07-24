<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

function getTotal(PDO $pdo, string $table): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}

$totalProjects = getTotal($pdo, 'projects');
$totalInstitutions = getTotal($pdo, 'institutions');
$totalNews = getTotal($pdo, 'news');
$totalMedia = getTotal($pdo, 'media');
$totalPages = getTotal($pdo, 'pages');

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="container-fluid">

    <div class="mb-4">

        <h2>Dashboard</h2>

        <p class="text-muted">

            Welcome to <?= htmlspecialchars($foundationName) ?> Admin Panel.

        </p>

    </div>

    <div class="row g-4">
        <div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-body text-center">

            <i class="bi bi-folder2-open display-5 text-primary"></i>

            <h3 class="mt-3">

                <?= $totalProjects; ?>

            </h3>

            <p class="text-muted mb-0">

                Projects

            </p>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-body text-center">

            <i class="bi bi-building display-5 text-success"></i>

            <h3 class="mt-3">

                <?= $totalInstitutions; ?>

            </h3>

            <p class="text-muted mb-0">

                Institutions

            </p>

        </div>

    </div>

</div>
<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-body text-center">

            <i class="bi bi-newspaper display-5 text-warning"></i>

            <h3 class="mt-3">

                <?= $totalNews; ?>

            </h3>

            <p class="text-muted mb-0">

                News

            </p>

        </div>

    </div>

</div>

<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-body text-center">

            <i class="bi bi-images display-5 text-info"></i>

            <h3 class="mt-3">

                <?= $totalMedia; ?>

            </h3>

            <p class="text-muted mb-0">

                Media

            </p>

        </div>

    </div>

</div>
<div class="col-lg-3 col-md-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-body text-center">

            <i class="bi bi-file-earmark-text display-5 text-secondary"></i>

            <h3 class="mt-3">

                <?= $totalPages; ?>

            </h3>

            <p class="text-muted mb-0">

                Pages

            </p>

        </div>

    </div>

</div>

</div>

<div class="card border-0 shadow-sm mt-4">

    <div class="card-body">

        <h4 class="mb-3">

            Welcome

        </h4>

        <p class="text-muted mb-4">

            Welcome to the <?= htmlspecialchars($foundationName) ?> Administration Panel.
            Use the sidebar to manage projects, institutions, media,
            news, pages and website settings.

        </p>

        <div class="row g-2">

            <div class="col-md-3">

                <a href="project-add.php" class="btn btn-primary w-100">

                    <i class="bi bi-folder-plus"></i>

                    New Project

                </a>

            </div>

            <div class="col-md-3">

                <a href="institution-add.php" class="btn btn-success w-100">

                    <i class="bi bi-building-add"></i>

                    New Institution

                </a>

            </div>

            <div class="col-md-3">

                <a href="news-add.php" class="btn btn-warning w-100">

                    <i class="bi bi-newspaper"></i>

                    Add News

                </a>

            </div>

            <div class="col-md-3">

                <a href="media-add.php" class="btn btn-info w-100 text-white">

                    <i class="bi bi-images"></i>

                    Add Media

                </a>

            </div>

        </div>

    </div>

</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>