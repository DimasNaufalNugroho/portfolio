<?php
/**
 * projects.php — Featured Projects listing with category filtering.
 */
$page = 'projects';
$pageTitle = 'Projects';
$pageDesc  = 'Featured projects by Dimas Naufal Nugroho across cybersecurity, IoT, networking, and web development.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$projects = get_projects();
$filters = [
  'all'           => t('projects.filter.all'),
  'cybersecurity' => t('projects.filter.cybersecurity'),
  'iot'           => t('projects.filter.iot'),
  'networking'    => t('projects.filter.networking'),
  'web'           => t('projects.filter.web'),
];
?>
    <section class="page-section" id="projects">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('projects.tag')) ?></span>
          <h2 class="section-title"><?= e(t('projects.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('projects.subtitle')) ?></p>
        </div>

        <div class="project-filters reveal">
          <?php foreach ($filters as $key => $label): ?>
            <button class="filter-btn <?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
          <?php endforeach; ?>
        </div>

        <div class="projects-grid" id="projectsGrid">
          <?php foreach ($projects as $p): ?>
            <article class="project-card reveal" data-category="<?= e($p['category']) ?>">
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
                  <a href="<?= e($p['githubUrl']) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" aria-label="GitHub repository"><?= icon('github') ?><span><?= e(t('projects.github')) ?></span></a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
          <div class="no-results"><?= e(t('projects.noResults')) ?></div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>