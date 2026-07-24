<?php
/**
 * AL-FAJR FOUNDATION
 * Common Helper Functions
 */

/**
 * Safe Output
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Create URL Slug
 */
function createSlug(string $text): string
{
    $text = strtolower(trim($text));

    $text = preg_replace('/[^a-z0-9]+/', '-', $text);

    return trim($text, '-');
}

/**
 * Upload Image
 */
function uploadImage(array $file, string $destination)
{
    if (empty($file['name'])) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        throw new Exception('Only JPG, JPEG, PNG and WEBP files are allowed.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception('Maximum image size is 2MB.');
    }

    $filename = uniqid() . '.' . $extension;

    $target = rtrim($destination, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception('Image upload failed.');
    }

    return $filename;
}

/**
 * Delete Image
 */
function deleteImage(?string $param1, ?string $param2 = null): void
{
    if (empty($param1)) {
        return;
    }

    $file = $param1;
    $folder = $param2 ?? '';

    // Dynamically support both (file, folder) and (folder, file) parameter orders
    if (is_dir($param1) && !empty($param2)) {
        $folder = $param1;
        $file = $param2;
    }

    $path = rtrim($folder, '/') . '/' . $file;

    if (is_file($path)) {
        unlink($path);
    }
}

/**
 * Status Badge
 */
function statusBadge(string $status): string
{
    return $status === 'active'
        ? '<span class="badge bg-success">Active</span>'
        : '<span class="badge bg-danger">Inactive</span>';
}

/**
 * Featured Badge
 */
function featuredBadge(int $featured): string
{
    return $featured
        ? '<span class="badge bg-warning text-dark">Featured</span>'
        : '<span class="badge bg-secondary">Normal</span>';
}

/**
 * Generate Unique Slug
 */
function generateUniqueSlug(PDO $pdo, string $table, string $text): string
{
    $table = preg_replace('/[^a-z0-9_]+/i', '', $table);
    $slug = createSlug($text) ?: 'item';
    $originalSlug = $slug;
    $counter = 1;

    while (true) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE slug = :slug");
        $stmt->execute([':slug' => $slug]);

        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $originalSlug . '-' . $counter;
        $counter++;
    }
}

/**
 * Redirect Helper
 */
function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

/**
 * Selected Helper
 */
function selected(mixed $value, mixed $expected): string
{
    return ((string)$value === (string)$expected)
        ? 'selected'
        : '';
}

/**
 * Checked Helper
 */
function checked(bool|int|string $value): string
{
    return !empty($value)
        ? 'checked'
        : '';
}

/**
 * Set Flash Message
 */
function setFlash(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Check Flash Exists
 */
function hasFlash(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    return isset($_SESSION['flash']);
}

/**
 * Get Flash Message
 */
function getFlash(): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Format Date
 */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (empty($date)) {
        return '';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date($format, $timestamp);
}

/**
 * Old Input Value
 */
function old(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

/**
 * Clean Text
 */
function clean(?string $text): string
{
    return trim(filter_var($text ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

/**
 * Is POST Request?
 */
function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/**
 * Is GET Request?
 */
function isGet(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET';
}
