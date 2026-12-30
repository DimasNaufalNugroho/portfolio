<?php
/**
 * index.php — Home page (hero + featured projects teaser + CTA).
 */
$page = 'home';
$pageTitle = null; // header uses the full default title
$pageDesc  = null;
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$featured = array_slice(get_projects(), 0, 2);
?>
    <!-- ============================================================
         HERO
         ============================================================ -->
    <section class="hero" id="home">
      <div class="blob blob-1"></div>
      <div class="blob blob-2"></div>
      <div class="container hero-grid">
        <div class="hero-content reveal">
          <span class="hero-greeting">
            <span class="dot"></span>
            <span><?= e(t('hero.greeting')) ?></span>
          </span>
          <h1 class="hero-title">Dimas Naufal<br>Nugroho</h1>
          <div class="hero-typed-wrap">
            <span class="hero-typed">
              <span class="gradient-text" id="typedText"></span><span class="cursor">&nbsp;</span>
            </span>
          </div>
          <p class="hero-desc"><?= e(t('hero.desc')) ?></p>
          <div class="hero-actions">
            <a href="<?= e(url('projects.php')) ?>" class="btn btn-primary">
              <?= icon('arrow') ?>
              <span><?= e(t('hero.explore')) ?></span>
            </a>
            <a href="<?= e(url('cv.php')) ?>" target="_blank" rel="noopener" class="btn btn-outline">
              <?= icon('download') ?>
              <span><?= e(t('hero.cv')) ?></span>
            </a>
          </div>
          <div class="hero-socials">
            <?php foreach ($SOCIALS as $s): ?>
              <?= social_link($s) ?>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="hero-visual reveal delay-2">
          <div class="hero-photo-wrap">
            <div class="hero-photo-ring"></div>
            <div class="hero-photo">
              <div class="hero-photo-inner">
                <?= icon('shield') ?>
              </div>
            </div>
            <div class="hero-badge b1"><?= icon('shield') ?> Security</div>
            <div class="hero-badge b2"><?= icon('code') ?> Developer</div>
            <div class="hero-badge b3"><?= icon('network') ?> Networking</div>
          </div>
        </div>
      </div>

      <div class="scroll-indicator" aria-hidden="true">
        <div class="scroll-mouse"></div>
        <span><?= e(t('hero.scroll')) ?></span>
      </div>
    </section>

    <!-- ============================================================
         FEATURED PROJECTS TEASER
         ============================================================ -->
    <section id="featured">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('projects.tag')) ?></span>
          <h2 class="section-title"><?= e(t('projects.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('projects.subtitle')) ?></p>
        </div>

        <div class="featured-teaser">
          <?php foreach ($featured as $p): ?>
            <article class="project-card reveal">
              <div class="project-thumb <?= e($p['colorClass']) ?>">
                  <span class="project-cat-badge"><?= e($p['categoryLabel']) ?></span>
                  <?php if (!empty($p['image'])): ?>
                      <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" class="project-thumb-img" loading="lazy">
                  <?php elseif (!empty($p['icon'])): ?>
                      <?= icon($p['icon']) ?>
                  <?php endif; ?>
              </div>
              <div class="project-body">
                <h3><?= e($p['title']) ?></h3>
                <p><?= e($p['desc']) ?></p>
                <div class="project-tags">
                  <?php foreach ($p['tech'] as $tc): ?>
                    <span class="project-tag"><?= e($tc) ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="project-actions">
                  <a href="<?= e(url('project-detail.php?id=' . $p['id'])) ?>" class="btn btn-primary btn-sm"><?= e(t('projects.viewDetails')) ?></a>
                  <a href="<?= e($p['githubUrl']) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><?= icon('github') ?><span><?= e(t('projects.github')) ?></span></a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="view-all reveal">
          <a href="<?= e(url('projects.php')) ?>" class="btn btn-outline">
            <?= icon('arrow') ?>
            <span><?= e(t('projects.title')) ?></span>
          </a>
        </div>
      </div>
    </section>

    <!-- ============================================================
         CTA BAND
         ============================================================ -->
    <section id="cta">
      <div class="container">
        <div class="cta-band reveal">
          <h2><?= e(t('hero.cta.title')) ?></h2>
          <p><?= e(t('hero.cta.desc')) ?></p>
          <div class="hero-actions">
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-primary"><?= icon('mail') ?><span><?= e(t('nav.contact')) ?></span></a>
            <a href="<?= e(url('about.php')) ?>" class="btn btn-outline"><?= icon('user') ?><span><?= e(t('nav.about')) ?></span></a>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>