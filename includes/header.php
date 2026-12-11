<?php
/**
 * header.php — Shared <head>, navbar, and opening <main>.
 * Expects (set by each page before including init.php):
 *   $page       — current nav key (e.g. 'about')
 *   $pageTitle  — page <title> text (without site name)
 *   $pageDesc   — meta description
 */
$fullTitle = $pageTitle ? $pageTitle . ' — ' . $SITE['name'] : $SITE['name'] . ' — ' . $SITE['role'];
$desc      = $pageDesc ?? t('hero.desc');
?>
<!DOCTYPE html>
<html lang="<?= e($lang === 'id' ? 'id' : 'en') ?>" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0B0F19" />

  <!-- Primary SEO -->
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($desc) ?>" />
  <meta name="keywords" content="Dimas Naufal Nugroho, Cybersecurity, Penetration Testing, Web Security, MikroTik, IoT, Web Developer, Portfolio" />
  <meta name="author" content="<?= e($SITE['name']) ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="<?= e($SITE['url']) ?>" />

  <!-- Open Graph -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= e($fullTitle) ?>" />
  <meta property="og:description" content="<?= e($desc) ?>" />
  <meta property="og:url" content="<?= e($SITE['url']) ?>" />
  <meta property="og:site_name" content="<?= e($SITE['name']) ?>" />
  <meta property="og:image" content="<?= e($SITE['ogImage']) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($fullTitle) ?>" />
  <meta name="twitter:description" content="<?= e($desc) ?>" />

  <!-- Structured data -->
  <script type="application/ld+json">
  {"@context":"https://schema.org","@type":"Person","name":"<?= e($SITE['name']) ?>","jobTitle":"<?= e($SITE['role']) ?>","url":"<?= e($SITE['url']) ?>"}
  </script>

  <!-- Favicon (inline SVG) -->
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%230B0F19'/%3E%3Ctext x='50' y='68' font-family='Arial' font-size='52' font-weight='700' text-anchor='middle' fill='%2338BDF8'%3EDN%3C/text%3E%3C/svg%3E" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

  <!-- Styles -->
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>" />
</head>
<body>
  <!-- Loader -->
  <div class="loader" id="loader"><div class="loader-mark"><?= e($SITE['logoMark']) ?></div></div>

  <!-- Toast container -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ============================================================
       NAVBAR
       ============================================================ -->
  <nav class="navbar" id="navbar" aria-label="Main navigation">
    <div class="container nav-inner">
      <a href="<?= e(url('index.php')) ?>" class="nav-logo" aria-label="<?= e($SITE['name']) ?> home">
        <span class="nav-logo-mark"><?= e($SITE['logoMark']) ?></span>
        <span class="nav-logo-text">
          <?= e($SITE['shortName']) ?>
          <small><?= e($SITE['tagline']) ?></small>
        </span>
      </a>

      <ul class="nav-menu" id="navMenu">
        <?php foreach ($NAV as $item): ?>
          <li><a href="<?= e(url($item['href'])) ?>" class="nav-link <?= nav_active($item['key'], $page) ?>"><?= e(t('nav.' . $item['key'])) ?></a></li>
        <?php endforeach; ?>
      </ul>

      <div class="nav-actions">
        <div class="lang-toggle" role="group" aria-label="Language selection">
          <a href="<?= e(lang_switch_url('en')) ?>" class="<?= $lang === 'en' ? 'active' : '' ?>" aria-label="English">EN</a>
          <a href="<?= e(lang_switch_url('id')) ?>" class="<?= $lang === 'id' ? 'active' : '' ?>" aria-label="Bahasa Indonesia">ID</a>
        </div>
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle color theme">
          <?= icon('sun') ?>
          <?= icon('moon') ?>
        </button>
        <a href="<?= e(url('cv.php')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
          <?= icon('download') ?>
          <span><?= e(t('nav.cv')) ?></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </nav>

  <!-- Mobile menu -->
  <div class="mobile-menu" id="mobileMenu">
    <?php foreach ($NAV as $item): ?>
      <a href="<?= e(url($item['href'])) ?>" class="nav-link <?= nav_active($item['key'], $page) ?>"><?= e(t('nav.' . $item['key'])) ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('cv.php')) ?>" target="_blank" rel="noopener" class="btn btn-primary">
      <?= icon('download') ?>
      <span><?= e(t('nav.cv')) ?></span>
    </a>
  </div>

  <main>