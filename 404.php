<?php
/**
 * 404.php — Custom not-found page (status 404).
 * init.php is required BEFORE any t() calls so translations are available.
 */
$page = 'home'; // no nav active
require __DIR__ . '/includes/init.php';

http_response_code(404);
$pageTitle = t('notfound.title');
$pageDesc  = t('notfound.desc');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/404-content.php';
require __DIR__ . '/includes/footer.php';