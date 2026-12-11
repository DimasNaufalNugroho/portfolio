<?php
/**
 * skills.php — Skills & Expertise page.
 */
$page = 'skills';
$pageTitle = 'Skills';
$pageDesc  = 'Skills and expertise of Dimas Naufal Nugroho across cybersecurity, networking, development, and tools.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$skills = get_skills();
?>
    <section class="page-section" id="skills">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('skills.tag')) ?></span>
          <h2 class="section-title"><?= e(t('skills.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('skills.subtitle')) ?></p>
        </div>

        <div class="skills-grid">
          <?php $i = 0; foreach ($skills as $key => $cat): ?>
            <div class="skill-card reveal <?= $i % 2 ? 'delay-1' : '' ?>">
              <div class="skill-card-head">
                <div class="skill-card-icon <?= e($key) ?>"><?= icon($cat['icon']) ?></div>
                <div>
                  <h3><?= e(t($cat['titleKey'])) ?></h3>
                  <p><?= e(t($cat['subKey'])) ?></p>
                </div>
              </div>
              <div class="skill-list">
                <?php foreach ($cat['items'] as $item): ?>
                  <?php
                    [$skillName, $level] = $item;
                  ?>
                  <div class="skill-item">
                    <div class="skill-item-head">
                      <span class="skill-item-name"><?= e($skillName) ?></span>
                      <span class="skill-item-level" data-level="<?= (int)$level ?>"><?= (int)$level ?>%</span>
                    </div>
                    <div class="skill-bar"><div class="skill-bar-fill" data-fill="<?= (int)$level ?>"></div></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php $i++; endforeach; ?>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>