<?php
/**
 * about.php — About Me page.
 */
$page = 'about';
$pageTitle = 'About';
$pageDesc  = 'About Dimas Naufal Nugroho — a cybersecurity enthusiast and junior web developer focused on web security, networking, and building technology.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';
?>
    <section class="page-section" id="about">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('about.tag')) ?></span>
          <h2 class="section-title"><?= e(t('about.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('about.subtitle')) ?></p>
        </div>

        <div class="about-grid">
          <div class="about-visual reveal">
            <div class="about-card">
              <div class="about-avatar">
                <div class="about-avatar-inner"><?= icon('user') ?></div>
              </div>
              <div class="about-stats">
                <div class="about-stat">
                  <div class="num" data-count="4">4+</div>
                  <div class="lbl"><?= e(t('about.stats.projects')) ?></div>
                </div>
                <div class="about-stat">
                  <div class="num" data-count="8">8</div>
                  <div class="lbl"><?= e(t('about.stats.skills')) ?></div>
                </div>
                <div class="about-stat">
                  <div class="num" data-count="3">3+</div>
                  <div class="lbl"><?= e(t('about.stats.years')) ?></div>
                </div>
              </div>
            </div>
          </div>

          <div class="about-content reveal delay-1">
            <h3><?= e(t('about.heading')) ?></h3>
            <p><?= e(t('about.p1')) ?></p>
            <p><?= e(t('about.p2')) ?></p>
            <p><?= e(t('about.p3')) ?></p>

            <div class="about-info">
              <div class="about-info-item">
                <span class="ico"><?= icon('grad') ?></span>
                <div><div class="lbl"><?= e(t('about.info.education')) ?></div><div class="val"><?= e(t('about.info.educationVal')) ?></div></div>
              </div>
              <div class="about-info-item">
                <span class="ico"><?= icon('pin') ?></span>
                <div><div class="lbl"><?= e(t('about.info.location')) ?></div><div class="val"><?= e(t('about.info.locationVal')) ?></div></div>
              </div>
              <div class="about-info-item">
                <span class="ico"><?= icon('shield') ?></span>
                <div><div class="lbl"><?= e(t('about.info.interest')) ?></div><div class="val"><?= e(t('about.info.interestVal')) ?></div></div>
              </div>
              <div class="about-info-item">
                <span class="ico"><?= icon('user') ?></span>
                <div><div class="lbl"><?= e(t('about.info.focus')) ?></div><div class="val"><?= e(t('about.info.focusVal')) ?></div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>