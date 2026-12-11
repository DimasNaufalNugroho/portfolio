<?php
/**
 * init.php — Bootstrap loaded at the top of every page.
 * Requires the shared includes in the correct order and resolves the
 * active language (from ?lang= query, then the lang cookie, then 'en').
 *
 * IMPORTANT: header operations (setcookie, http_response_code) MUST happen
 * before any body output. We deliberately do NOT call session_start() here
 * (and the contact form is processed inline instead of via PRG) so that
 * http_response_code(404) in project-detail.php and the lang cookie always
 * work on every PHP build.
 *
 * Usage at the top of each page:
 *   <?php $page = 'about'; $pageTitle = 'About'; require __DIR__ . '/includes/init.php'; ?>
 */

require __DIR__ . '/config.php';
require __DIR__ . '/lang.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/data.php';

// ---- Language resolution (setcookie runs before any output) --------------
if (isset($_GET['lang']) && isset($LANG[$_GET['lang']])) {
    $lang = $_GET['lang'];
    setcookie('lang', $lang, time() + 31536000, '/');
} else {
    $lang = $_COOKIE['lang'] ?? 'en';
    if (!isset($LANG[$lang])) $lang = 'en';
}

// ---- Page defaults (overridden by each page) -----------------------------
$page          = $page          ?? 'home';
$pageTitle     = $pageTitle     ?? null;
$pageDesc      = $pageDesc      ?? null;