<?php
require_once __DIR__ . '/includes/db.php';
require_login();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM projects');
$projects_count = (int) $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM institutions');
$institutions_count = (int) $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM media');
$media_count = (int) $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM messages');
$messages_count = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT foundation_name, tagline FROM settings ORDER BY id DESC LIMIT 1');
$stmt->execute();
$settings = $stmt->fetch();
$foundation_name = $settings['foundation_name'] ?? 'AL-FAJR FOUNDATION';
$tagline = $settings['tagline'] ?? 'Serving Humanity Through Education and Welfare';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | <?php echo htmlspecialchars($foundation_name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; color: #06142D; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #06142D 0%, #0f2b54 100%); }
        .sidebar .nav-link { color: rgba(255,255,255,0.85); border-radius: 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(212,175,55,0.18); color: #fff; }
        .card { border: 0; border-radius: 18px; box-shadow: 0 12px 30px rgba(6,20,45,0.06); }
        .btn-gold { background: #D4AF37; color: #06142D; font-weight: 700; }
        .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; background: rgba(212,175,55,0.14); color: #D4AF37; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar p-3">
                <h4 class="text-white mb-4">AL-FAJR Admin</h4>
                <ul class="nav flex-column gap-1">
                    <li><a class="nav-link active" href="index.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
                    <li><a class="nav-link" href="settings.php"><i class="fa-solid fa-sliders me-2"></i>Website Settings</a></li>
                    <li><a class="nav-link" href="projects.php"><i class="fa-solid fa-diagram-project me-2"></i>Projects</a></li>
                    <li><a class="nav-link" href="institutions.php"><i class="fa-solid fa-building-columns me-2"></i>Institutions</a></li>
                    <li><a class="nav-link" href="media.php"><i class="fa-solid fa-images me-2"></i>Media Gallery</a></li>
                    <li><a class="nav-link" href="donation.php"><i class="fa-solid fa-hand-holding-heart me-2"></i>Donation</a></li>
                    <li><a class="nav-link" href="messages.php"><i class="fa-solid fa-envelope me-2"></i>Messages</a></li>
                    <li><a class="nav-link" href="profile.php"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
                    <li><a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
                </ul>
            </aside>

            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">Dashboard</h2>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($tagline); ?></p>
                    </div>
                    <a href="logout.php" class="btn btn-gold">Logout</a>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total Projects</h6>
                                    <h3 class="mb-0"><?php echo $projects_count; ?></h3>
                                </div>
                                <div class="stat-icon"><i class="fa-solid fa-diagram-project"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total Institutions</h6>
                                    <h3 class="mb-0"><?php echo $institutions_count; ?></h3>
                                </div>
                                <div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total Gallery Items</h6>
                                    <h3 class="mb-0"><?php echo $media_count; ?></h3>
                                </div>
                                <div class="stat-icon"><i class="fa-solid fa-images"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total Messages</h6>
                                    <h3 class="mb-0"><?php echo $messages_count; ?></h3>
                                </div>
                                <div class="stat-icon"><i class="fa-solid fa-envelope"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card p-4">
                            <h5 class="mb-3">Quick Actions</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="projects.php?action=add" class="btn btn-gold">Add Project</a>
                                <a href="media.php?action=add" class="btn btn-outline-dark">Upload Media</a>
                                <a href="donation.php" class="btn btn-outline-dark">Donation Settings</a>
                                <a href="settings.php" class="btn btn-outline-dark">Website Settings</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card p-4">
                            <h5 class="mb-3">Welcome</h5>
                            <p class="text-muted mb-0">This admin panel is designed for a single administrator and can be extended safely as the foundation grows.</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
