<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| AL FAJR FOUNDATION
| Global Website Settings
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/*
|--------------------------------------------------------------------------
| Default Settings & Data Structure
|--------------------------------------------------------------------------
*/

$site = [
    'logo' => '',
    'foundation_name' => 'AL-FAJR FOUNDATION',
    'urdu_name' => '',
    'tagline' => 'Serving Humanity Through Education and Welfare',
    'registration_number' => '',
    'registration_date' => '',
    'office_address' => 'Pakistan',
    'phone' => '',
    'whatsapp' => '',
    'email' => '',
    'website' => '',
    'facebook' => '',
    'youtube' => '',
    'twitter' => '',
    'google_map_url' => '',
    'footer_copyright' => '',
];

/*
|--------------------------------------------------------------------------
| Load Latest Settings From Database
|--------------------------------------------------------------------------
*/

try {
    if ($pdo) {
        $stmt = $pdo->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            foreach ($site as $key => $value) {
                if (isset($row[$key]) && $row[$key] !== '') {
                    $site[$key] = $row[$key];
                }
            }
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
}

/*
|--------------------------------------------------------------------------
| Short Variables & Backward Compatibility
|--------------------------------------------------------------------------
*/

$foundationName = $site['foundation_name'];
$foundationUrduName = $site['urdu_name'];
$foundationTagline = $site['tagline'];
$foundationRegistrationNumber = $site['registration_number'];
$foundationRegistrationDate = $site['registration_date'];
$foundationAddress = $site['office_address'];
$foundationPhone = $site['phone'];
$foundationWhatsapp = $site['whatsapp'];
$foundationEmail = $site['email'];
$foundationWebsite = $site['website'];
$facebook = $site['facebook'];
$youtube = $site['youtube'];
$twitter = $site['twitter'];
$googleMapUrl = $site['google_map_url'];
$footerCopyright = $site['footer_copyright'];

// Legacy and Mapped Variables
$instagram = ''; // Not supported in DB table, placeholder for backward compatibility
$donationAccount = ''; // Not supported in DB table, placeholder for backward compatibility

// Logo Path Resolution
$siteLogo = !empty($site['logo']) ? UPLOAD_URL . $site['logo'] : 'assets/images/logo/logo.png';
$siteFavicon = 'assets/images/logo/favicon.png';
$favicon = $siteFavicon; // Legacy icon path

$siteTitle = $foundationName;
$siteDescription = $foundationTagline;