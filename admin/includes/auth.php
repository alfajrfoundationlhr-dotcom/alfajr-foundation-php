<?php
/**
 * AL-FAJR FOUNDATION
 * Authentication & Session Protection
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// اگر لاگ اِن نہیں ہے
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// سیشن ٹائم آؤٹ (30 منٹ)
$timeout = 1800;

if (isset($_SESSION['last_activity'])) {

    if ((time() - $_SESSION['last_activity']) > $timeout) {

        session_unset();
        session_destroy();

        header("Location: login.php?timeout=1");
        exit;
    }
}

$_SESSION['last_activity'] = time();