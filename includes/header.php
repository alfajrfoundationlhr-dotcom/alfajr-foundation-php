<?php
declare(strict_types=1);

require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/functions.php';

/*
|--------------------------------------------------------------------------
| Dynamic Page Title & Description
|--------------------------------------------------------------------------
*/

$pageTitle = $pageTitle ?? $foundationName;
$pageDescription = $pageDescription ?? $siteDescription;

// Dynamic URL Calculation
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$canonicalUrl = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$ogImage = $pageImage ?? $siteLogo;
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- =========================
         SEO
    ========================== -->

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">

    <meta name="robots" content="index,follow">

    <meta name="theme-color" content="#06142D">

    <meta name="author" content="<?= htmlspecialchars($foundationName) ?>">

    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

    <!-- =========================
         OPEN GRAPH
    ========================== -->

    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">

    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">

    <meta property="og:type" content="website">

    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">

    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">

    <meta property="og:site_name" content="<?= htmlspecialchars($foundationName) ?>">

    <!-- =========================
         TWITTER CARD
    ========================== -->

    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">

    <meta name="twitter:description" content="<?= htmlspecialchars($pageDescription) ?>">

    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

    <!-- =========================
         FAVICON
    ========================== -->

    <link rel="icon" type="image/png" href="<?= htmlspecialchars($favicon) ?>">

    <!-- =========================
         STRUCTURED SCHEMA DATA
    ========================== -->

    <?php
    $schema = [
        "@context" => "https://schema.org",
        "@graph" => [
            [
                "@type" => "Organization",
                "@id" => "http://localhost/alfajr-foundation-php/#organization",
                "name" => $foundationName,
                "url" => "http://localhost/alfajr-foundation-php/",
                "logo" => $siteLogo,
                "contactPoint" => [
                    "@type" => "ContactPoint",
                    "telephone" => $foundationPhone,
                    "contactType" => "customer support",
                    "email" => $foundationEmail
                ]
            ],
            [
                "@type" => "WebSite",
                "@id" => "http://localhost/alfajr-foundation-php/#website",
                "url" => "http://localhost/alfajr-foundation-php/",
                "name" => $foundationName,
                "description" => $siteDescription,
                "publisher" => [
                    "@id" => "http://localhost/alfajr-foundation-php/#organization"
                ]
            ]
        ]
    ];

    if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
        $schema['@graph'][] = [
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => "http://localhost/alfajr-foundation-php/index.php"
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => str_replace(['-list', '-detail', '.php'], '', basename($_SERVER['SCRIPT_NAME'])),
                    "item" => $canonicalUrl
                ]
            ]
        ];
    }
    ?>
    <script type="application/ld+json">
    <?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
    </script>

    <!-- =========================
         GOOGLE FONTS
    ========================== -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- =========================
         FONT AWESOME
    ========================== -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- =========================
         GLOBAL STYLES
    ========================== -->

    <link rel="stylesheet"
          href="assets/css/style.css">

    <link rel="stylesheet"
          href="assets/css/header.css">

    <link rel="stylesheet"
          href="assets/css/home-hero.css">

    <link rel="stylesheet"
          href="assets/css/about.css">

    <link rel="stylesheet"
          href="assets/css/institutions.css">

    <link rel="stylesheet"
          href="assets/css/projects.css">

    <link rel="stylesheet"
          href="assets/css/media.css">

    <link rel="stylesheet"
          href="assets/css/contact.css">

    <link rel="stylesheet"
          href="assets/css/footer.css">

    <!-- =========================
         MAIN JAVASCRIPT
    ========================== -->

    <script src="assets/js/main.js" defer></script>

</head>

<body>