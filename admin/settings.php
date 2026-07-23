<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Ensure the admin is authenticated before accessing this page.
if (!function_exists('require_login')) {
    die('Authentication helper is unavailable.');
}
require_login();

// Load the existing settings row from the database.
$settings = [];
$stmt = $pdo->prepare('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
$stmt->execute();
$settings = $stmt->fetch();

if (!$settings) {
    $settings = [
        'id' => null,
        'logo' => '',
        'foundation_name' => '',
        'urdu_name' => '',
        'tagline' => '',
        'registration_number' => '',
        'registration_date' => '',
        'office_address' => '',
        'phone' => '',
        'whatsapp' => '',
        'email' => '',
        'website' => '',
        'facebook' => '',
        'youtube' => '',
        'twitter' => '',
        'google_map_url' => '',
        'footer_copyright' => ''
    ];
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }

    if (empty($errors)) {
        $foundationName = trim($_POST['foundation_name'] ?? '');
        $urduName = trim($_POST['urdu_name'] ?? '');
        $tagline = trim($_POST['tagline'] ?? '');
        $registrationNumber = trim($_POST['registration_number'] ?? '');
        $registrationDate = trim($_POST['registration_date'] ?? '');
        $officeAddress = trim($_POST['office_address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $facebook = trim($_POST['facebook'] ?? '');
        $youtube = trim($_POST['youtube'] ?? '');
        $twitter = trim($_POST['twitter'] ?? '');
        $googleMapUrl = trim($_POST['google_map_url'] ?? '');
        $footerCopyright = trim($_POST['footer_copyright'] ?? '');

        // Basic validation.
        if ($foundationName === '') {
            $errors[] = 'Foundation name is required.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($website !== '' && !filter_var($website, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid website URL.';
        }
        if ($facebook !== '' && !filter_var($facebook, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid Facebook URL.';
        }
        if ($youtube !== '' && !filter_var($youtube, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid YouTube URL.';
        }
        if ($twitter !== '' && !filter_var($twitter, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid X/Twitter URL.';
        }
        if ($googleMapUrl !== '' && !filter_var($googleMapUrl, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid Google Map URL.';
        }

        $logoFileName = $settings['logo'] ?? '';
        if (!empty($_FILES['logo']['name'])) {
            $file = $_FILES['logo'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'There was a problem uploading the logo.';
            } else {
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                if (!in_array($mime, $allowedTypes, true)) {
                    $errors[] = 'Only JPG, JPEG, PNG, and WebP images are allowed.';
                }
                if ($file['size'] > 2097152) {
                    $errors[] = 'Logo file size must be 2MB or less.';
                }

                if (empty($errors)) {
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $safeName = 'logo-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($extension);
                    $targetDir = __DIR__ . '/uploads/';
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    $targetPath = $targetDir . $safeName;

                    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $errors[] = 'Unable to save the uploaded logo.';
                    } else {
                        $logoFileName = $safeName;
                    }
                }
            }
        }

        if (empty($errors)) {
            $sql = 'UPDATE settings SET
                logo = :logo,
                foundation_name = :foundation_name,
                urdu_name = :urdu_name,
                tagline = :tagline,
                registration_number = :registration_number,
                registration_date = :registration_date,
                office_address = :office_address,
                phone = :phone,
                whatsapp = :whatsapp,
                email = :email,
                website = :website,
                facebook = :facebook,
                youtube = :youtube,
                twitter = :twitter,
                google_map_url = :google_map_url,
                footer_copyright = :footer_copyright,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':logo' => $logoFileName,
                ':foundation_name' => $foundationName,
                ':urdu_name' => $urduName,
                ':tagline' => $tagline,
                ':registration_number' => $registrationNumber,
                ':registration_date' => $registrationDate,
                ':office_address' => $officeAddress,
                ':phone' => $phone,
                ':whatsapp' => $whatsapp,
                ':email' => $email,
                ':website' => $website,
                ':facebook' => $facebook,
                ':youtube' => $youtube,
                ':twitter' => $twitter,
                ':google_map_url' => $googleMapUrl,
                ':footer_copyright' => $footerCopyright,
                ':id' => (int) ($settings['id'] ?? 0)
            ]);

            $success = 'Settings saved successfully.';
            $stmt = $pdo->prepare('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
            $stmt->execute();
            $settings = $stmt->fetch();
            if (!$settings) {
                $settings = [];
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Website Settings</h2>
                <p class="text-muted mb-0">Manage your foundation details, contact information and branding.</p>
            </div>
            <span class="badge bg-warning text-dark px-3 py-2">Premium Admin</span>
        </div>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <form method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="border rounded-4 p-3 bg-light h-100">
                                <h5 class="fw-bold text-dark mb-3">Branding</h5>

                                <div class="mb-3">
                                    <label class="form-label">Current Logo</label>
                                    <div class="border rounded-3 p-3 text-center bg-white">
                                        <?php if (!empty($settings['logo'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($settings['logo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Current Logo" class="img-fluid" style="max-height: 140px;">
                                        <?php else: ?>
                                            <p class="text-muted mb-0">No logo uploaded yet.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload New Logo</label>
                                    <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                    <div class="form-text">Allowed: JPG, JPEG, PNG, WebP. Max size: 2MB.</div>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Footer Copyright</label>
                                    <input type="text" name="footer_copyright" class="form-control" value="<?php echo htmlspecialchars($settings['footer_copyright'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Foundation Name</label>
                                    <input type="text" name="foundation_name" class="form-control" value="<?php echo htmlspecialchars($settings['foundation_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Urdu Name</label>
                                    <input type="text" name="urdu_name" class="form-control" value="<?php echo htmlspecialchars($settings['urdu_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Tagline</label>
                                    <input type="text" name="tagline" class="form-control" value="<?php echo htmlspecialchars($settings['tagline'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Registration Number</label>
                                    <input type="text" name="registration_number" class="form-control" value="<?php echo htmlspecialchars($settings['registration_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Registration Date</label>
                                    <input type="date" name="registration_date" class="form-control" value="<?php echo htmlspecialchars($settings['registration_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($settings['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">WhatsApp</label>
                                    <input type="text" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($settings['whatsapp'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($settings['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Website</label>
                                    <input type="url" name="website" class="form-control" value="<?php echo htmlspecialchars($settings['website'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Facebook</label>
                                    <input type="url" name="facebook" class="form-control" value="<?php echo htmlspecialchars($settings['facebook'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">YouTube</label>
                                    <input type="url" name="youtube" class="form-control" value="<?php echo htmlspecialchars($settings['youtube'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">X (Twitter)</label>
                                    <input type="url" name="twitter" class="form-control" value="<?php echo htmlspecialchars($settings['twitter'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Office Address</label>
                                    <textarea name="office_address" class="form-control" rows="3"><?php echo htmlspecialchars($settings['office_address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Google Map URL</label>
                                    <input type="url" name="google_map_url" class="form-control" value="<?php echo htmlspecialchars($settings['google_map_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-warning btn-lg px-4 fw-bold text-dark">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
