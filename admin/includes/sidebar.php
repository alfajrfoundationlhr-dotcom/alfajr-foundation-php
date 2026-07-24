<div class="col-lg-2 col-md-3 bg-dark text-white min-vh-100 p-0">

    <!-- Logo -->
    <div class="text-center py-4 border-bottom border-secondary">

        <h4 class="fw-bold text-warning mb-1">
            <?= htmlspecialchars($foundationName) ?>
        </h4>

        <small class="text-light">
            Foundation Admin
        </small>

    </div>

    <!-- Navigation -->
    <div class="list-group list-group-flush">

        <a href="dashboard.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-gauge-high me-2"></i>
            Dashboard

        </a>

        <a href="settings.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-gears me-2"></i>
            Website Settings

        </a>

        <a href="projects.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-folder-open me-2"></i>
            Projects

        </a>

        <a href="institutions.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-building-columns me-2"></i>
            Institutions

        </a>

        <a href="media.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-images me-2"></i>
            Media Gallery

        </a>

        <a href="donations.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-hand-holding-heart me-2"></i>
            Donations

        </a>

        <a href="messages.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-envelope me-2"></i>
            Messages

        </a>

        <a href="profile.php"
           class="list-group-item list-group-item-action bg-dark text-white border-secondary">

            <i class="fas fa-user me-2"></i>
            Profile

        </a>

    </div>

    <!-- Logout -->
    <div class="p-3 mt-auto">

        <a href="logout.php"
           class="btn btn-danger w-100">

            <i class="fas fa-right-from-bracket me-2"></i>
            Logout

        </a>

    </div>

</div>