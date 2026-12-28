<?php
/**
 * education.php — Education cards.
 */
$page = 'education';
$pageTitle = 'Education';
$pageDesc  = 'Academic background and learning experiences of Dimas Naufal Nugroho.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$education = get_education();
?>
    <section class="page-section" id="education">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('edu.tag')) ?></span>
          <h2 class="section-title"><?= e(t('edu.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('edu.subtitle')) ?></p>
        </div>

        <div class="edu-grid">
          <?php foreach ($education as $edu): ?>
            <?php
              $period = $edu['period'] ?? t('edu.item2.period');
              $name   = $edu['name']   ?? t('edu.item2.name');
              $major  = $edu['major']  ?? t('edu.item2.major');
              $desc   = $edu['desc']   ?? t('edu.item2.desc');
            ?>
            <div class="edu-card reveal">
              <div class="edu-icon"><?= icon($edu['icon']) ?></div>
              <div>
                <div class="period"><?= e($period) ?></div>
                <h3><?= e($name) ?></h3>
                <div class="major"><?= e($major) ?></div>
                <p><?= e($desc) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>