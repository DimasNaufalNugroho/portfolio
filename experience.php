<?php
/**
 * experience.php — Experience & Involvement timeline.
 */
$page = 'experience';
$pageTitle = 'Experience';
$pageDesc  = 'Professional, organizational, and project-based experience of Dimas Naufal Nugroho.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$experience = get_experience();
?>
    <section class="page-section" id="experience">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('exp.tag')) ?></span>
          <h2 class="section-title"><?= e(t('exp.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('exp.subtitle')) ?></p>
        </div>

        <div class="timeline">
          <?php foreach ($experience as $item): ?>
            <div class="timeline-item reveal">
              <span class="timeline-dot"></span>
              <div class="timeline-card">
                <div class="timeline-period">
                  <?= icon('calendar') ?>
                  <span><?= e($item['period']) ?></span>
                </div>
                <h3><?= e($item['role']) ?></h3>
                <p class="org"><?= e($item['org']) ?></p>
                <ul>
                  <?php foreach ($item['bullets'] as $b): ?>
                    <li><?= e($b) ?></li>
                  <?php endforeach; ?>
                </ul>
                <div class="timeline-tags">
                  <?php foreach ($item['tags'] as $tag): ?>
                    <span class="project-tag"><?= e($tag) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>