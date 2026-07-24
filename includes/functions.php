<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Escape HTML Output
 */
function e(?string $value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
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
function selected(
    mixed $value,
    mixed $expected
): string
{
    return ((string)$value === (string)$expected)
        ? 'selected'
        : '';
}

/**
 * Checked Helper
 */
function checked(
    bool|int|string $value
): string
{
    return !empty($value)
        ? 'checked'
        : '';
}
/**
 * Set Flash Message
 */
function setFlash(
    string $type,
    string $message
): void {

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
    return isset($_SESSION['flash']);
}

/**
 * Get Flash Message
 */
function getFlash(): ?array
{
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
function formatDate(
    ?string $date,
    string $format = 'd M Y'
): string {

    if (empty($date)) {
        return '';
    }

    return date(
        $format,
        strtotime($date)
    );
}
/**
 * Create SEO Friendly Slug
 */
function createSlug(string $text): string
{
    $text = strtolower(trim($text));

    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);

    $text = trim($text, '-');

    return $text ?: uniqid('item-');
}

/**
 * Generate Unique Filename
 */
function generateFileName(string $extension): string
{
    return uniqid('', true) . '.' . strtolower($extension);
}

/**
 * Get File Extension
 */
function fileExtension(string $filename): string
{
    return strtolower(
        pathinfo($filename, PATHINFO_EXTENSION)
    );
}

/**
 * Check Allowed Image Extension
 */
function isAllowedImage(string $extension): bool
{
    return in_array(
        strtolower($extension),
        [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ],
        true
    );
}

/**
 * Format File Size
 */
function formatBytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . ' MB';
    }

    if ($bytes >= 1024) {
        return round($bytes / 1024, 2) . ' KB';
    }

    return $bytes . ' Bytes';
}
/**
 * Upload Image
 */
function uploadImage(
    array $file,
    string $destination,
    array &$errors = []
): ?string {

    if (!isset($file['error']) || is_array($file['error'])) {
        $errors[] = 'Invalid file upload.';
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed.';
        return null;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Image size must not exceed 2 MB.';
        return null;
    }

    $extension = fileExtension($file['name']);

    if (!isAllowedImage($extension)) {
        $errors[] = 'Only JPG, JPEG, PNG and WEBP images are allowed.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!in_array($mime, $allowedMime, true)) {
        $errors[] = 'Invalid image file.';
        return null;
    }

    if (!is_dir($destination)) {

        if (!mkdir($destination, 0755, true)) {
            $errors[] = 'Upload directory could not be created.';
            return null;
        }

    }

    $filename = generateFileName($extension);

    $target = rtrim($destination, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR
        . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $errors[] = 'Unable to save uploaded image.';
        return null;
    }

    return $filename;
}
/**
 * Delete Image
 */
function deleteImage(
    string $directory,
    ?string $filename
): bool {

    if (empty($filename)) {
        return false;
    }

    $path = rtrim($directory, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR
        . $filename;

    if (is_file($path)) {
        return unlink($path);
    }

    return false;
}

/**
 * Validate URL
 */
function isValidUrl(?string $url): bool
{
    if (empty($url)) {
        return false;
    }

    return filter_var(
        $url,
        FILTER_VALIDATE_URL
    ) !== false;
}

/**
 * Return Old Value
 */
function old(
    string $key,
    mixed $default = ''
): mixed {

    return $_POST[$key] ?? $default;

}

/**
 * Clean Text
 */
function clean(
    ?string $text
): string {

    return trim(
        strip_tags(
            (string)$text
        )
    );

}

/**
 * Convert Empty String To Null
 */
function nullIfEmpty(
    ?string $value
): ?string {

    $value = trim((string)$value);

    return $value === ''
        ? null
        : $value;

}
/**
 * Truncate Text
 */
function truncateText(
    ?string $text,
    int $length = 100
): string {

    $text = trim((string)$text);

    if ($text === '') {
        return '';
    }

    if (mb_strlen($text) <= $length) {
        return $text;
    }

    return mb_substr($text, 0, $length) . '...';

}

/**
 * Status Badge Class
 */
function statusBadgeClass(
    string $status
): string {

    return strtolower($status) === 'active'
        ? 'success'
        : 'danger';

}

/**
 * Featured Badge
 */
function featuredBadge(
    int|bool $featured
): string {

    return $featured
        ? '<span class="badge bg-warning text-dark">Featured</span>'
        : '<span class="badge bg-secondary">No</span>';

}

/**
 * Status Badge
 */
function statusBadge(
    string $status
): string {

    $class = statusBadgeClass($status);

    return sprintf(
        '<span class="badge bg-%s">%s</span>',
        $class,
        ucfirst($status)
    );

}

/**
 * Safe Integer
 */
function toInt(
    mixed $value
): int {

    return (int)$value;

}
/**
 * Convert value to float
 */
function toFloat(
    mixed $value
): float {

    return (float)$value;

}

/**
 * Is POST Request
 */
function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Is GET Request
 */
function isGet(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Return Uploaded Image URL
 */
function imageUrl(
    string $folder,
    ?string $file
): string {

    if (empty($file)) {
        return 'assets/images/no-image.png';
    }

    return UPLOAD_URL
        . trim($folder, '/')
        . '/'
        . rawurlencode($file);

}

/**
 * Generate Random Token
 */
function randomToken(
    int $length = 32
): string {

    return bin2hex(
        random_bytes($length)
    );

}

/**
 * Normalize Status
 */
function normalizeStatus(
    ?string $status
): string {

    return strtolower(
        trim((string)$status)
    ) === 'inactive'
        ? 'inactive'
        : 'active';

}
/**
 * Is Active Status
 */
function isActive(
    ?string $status
): bool {

    return normalizeStatus($status) === 'active';

}

/**
 * Return Yes / No
 */
function yesNo(
    bool|int $value
): string {

    return $value ? 'Yes' : 'No';

}

/**
 * Safe Array Value
 */
function arrayValue(
    array $array,
    string|int $key,
    mixed $default = null
): mixed {

    return array_key_exists($key, $array)
        ? $array[$key]
        : $default;

}

/**
 * Generate Upload Path
 */
function uploadPath(
    string $folder
): string {

    return __DIR__
        . '/../uploads/'
        . trim($folder, '/');

}

/**
 * Ensure Directory Exists
 */
function ensureDirectory(
    string $directory
): bool {

    if (is_dir($directory)) {
        return true;
    }

    return mkdir(
        $directory,
        0755,
        true
    );

}

/**
 * Delete File If Exists
 */
function deleteFile(
    string $path
): bool {

    if (!is_file($path)) {
        return false;
    }

    return unlink($path);

}
/**
 * Redirect Back
 */
function redirectBack(
    string $fallback = 'index.php'
): never {

    $url = $_SERVER['HTTP_REFERER'] ?? $fallback;

    header('Location: ' . $url);

    exit;

}

/**
 * Current URL
 */
function currentUrl(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';

    return $scheme . '://' .
        $_SERVER['HTTP_HOST'] .
        $_SERVER['REQUEST_URI'];
}

/**
 * Asset Helper
 */
function asset(
    string $path
): string {

    return ltrim($path, '/');

}

/**
 * Check Image File
 */
function isImageFile(
    string $filename
): bool {

    return isAllowedImage(
        fileExtension($filename)
    );

}

/**
 * Sanitize Filename
 */
function sanitizeFilename(
    string $filename
): string {

    $filename = preg_replace(
        '/[^A-Za-z0-9._-]/',
        '_',
        $filename
    );

    return trim(
        (string)$filename,
        '_'
    );

}

/**
 * Generate Unique Slug
 */
function uniqueSlug(
    PDO $pdo,
    string $table,
    string $slug,
    ?int $ignoreId = null
): string {

    $original = $slug;

    $counter = 1;

    while (true) {

        if ($ignoreId) {

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM {$table}
                WHERE slug = ?
                AND id <> ?
            ");

            $stmt->execute([
                $slug,
                $ignoreId
            ]);

        } else {

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM {$table}
                WHERE slug = ?
            ");

            $stmt->execute([$slug]);

        }

        if ((int)$stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $original . '-' . $counter;

        $counter++;

    }

}
/**
 * Safe JSON Response
 */
function jsonResponse(
    array $data,
    int $statusCode = 200
): never {

    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;

}

/**
 * Debug Helper
 * (Development Only)
 */
function dd(
    mixed $value
): never {

    echo '<pre>';

    print_r($value);

    echo '</pre>';

    exit;

}

/**
 * Application Version
 */
function appVersion(): string
{
    return '1.0.0';
}

/**
 * Fetch active institutions
 */
function getInstitutions(): array
{
    global $pdo;
    if (!$pdo) return [];
    try {
        $stmt = $pdo->query("
            SELECT id, name, name AS title, slug, category, short_description, description, image, featured, status, display_order, display_order AS sort_order
            FROM institutions
            WHERE status = 'active'
            ORDER BY display_order ASC, id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

/**
 * Fetch active projects
 */
function getProjects(int $limit = 0): array
{
    global $pdo;
    if (!$pdo) return [];
    try {
        $sql = "
            SELECT id, title, slug, short_description, description, image, featured, status, display_order
            FROM projects
            WHERE status = 'active'
            ORDER BY display_order ASC, id DESC
        ";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

/**
 * Fetch media gallery items
 */
function getMedia(int $limit = 0): array
{
    global $pdo;
    if (!$pdo) return [];
    try {
        $sql = "
            SELECT id, title, media_type, file_path AS image, video_link
            FROM media
            ORDER BY id DESC
        ";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

/**
 * Fetch active donation options
 */
function getDonations(): array
{
    global $pdo;
    if (!$pdo) return [];
    try {
        $stmt = $pdo->query("
            SELECT id, title, slug, image, short_description, description, bank_name, account_title, account_number, iban, featured, status, display_order
            FROM donations
            WHERE status = 'active'
            ORDER BY display_order ASC, id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

/**
 * Fetch active news articles
 */
function getNews(int $limit = 0): array
{
    global $pdo;
    if (!$pdo) return [];
    try {
        $sql = "
            SELECT id, title, slug, short_description, description, image, featured, status, display_order, created_at
            FROM news
            WHERE status = 'published'
            ORDER BY display_order ASC, id DESC
        ";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return [];
    }
}

/**
 * Fetch a page by slug
 */
function getPageBySlug(string $slug): ?array
{
    global $pdo;
    if (!$pdo) return null;
    try {
        $stmt = $pdo->prepare("
            SELECT id, title, slug, content, status
            FROM pages
            WHERE slug = ? AND status = 'published'
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        $page = $stmt->fetch(PDO::FETCH_ASSOC);
        return $page ?: null;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return null;
    }
}