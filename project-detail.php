<?php
/**
 * project-detail.php — Single project detail page.
 * Reads ?id=<project-id> from the URL. Renders a 404 block if not found.
 */
$page = 'projects';
require __DIR__ . '/includes/init.php';

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
$project = get_project($id);

if (!$project) {
    // Hand off to the 404 page with a real 404 status.
    http_response_code(404);
    $pageTitle = t('notfound.title');
    $pageDesc  = t('notfound.desc');
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/includes/404-content.php';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $project['title'];
$pageDesc  = $project['desc'];
require __DIR__ . '/includes/header.php';
?>
    <section class="page-section" id="project-detail">
      <div class="container">
        <nav class="breadcrumb reveal" aria-label="Breadcrumb">
          <a href="<?= e(url('index.php')) ?>"><?= e(t('nav.home')) ?></a>
          <span class="sep">/</span>
          <a href="<?= e(url('projects.php')) ?>"><?= e(t('nav.projects')) ?></a>
          <span class="sep">/</span>
          <span><?= e($project['categoryLabel']) ?></span>
        </nav>

        <div class="project-detail">
          <div class="project-detail-main reveal">
            <div class="project-thumb <?= e($project['colorClass']) ?>">
              <span class="project-cat-badge"><?= e($project['categoryLabel']) ?></span>
              <?php if (!empty($project['image'])): ?>
                  <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" class="project-thumb-img">
              <?php elseif (!empty($project['icon'])): ?>
                  <?= icon($project['icon']) ?>
              <?php endif; ?>
            </div>
            <h1><?= e($project['title']) ?></h1>
            <p class="lead"><?= e($project['desc']) ?></p>

            <div class="detail-section">
              <h3><span class="ico"><?= icon('shield') ?></span><?= e(t('project.challenge')) ?></h3>
              <ul><li><?= e($project['challenge']) ?></li></ul>
            </div>

            <div class="detail-section">
              <h3><span class="ico"><?= icon('code') ?></span><?= e(t('project.solution')) ?></h3>
              <ul><li><?= e($project['solution']) ?></li></ul>
            </div>

            <div class="detail-section">
              <h3><span class="ico"><?= icon('award') ?></span><?= e(t('project.features')) ?></h3>
              <ul>
                <?php foreach ($project['features'] as $f): ?>
                  <li><?= e($f) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <aside class="project-detail-aside reveal delay-1">
            <div class="detail-card">
              <h4><?= e(t('project.tech')) ?></h4>
              <div class="project-tags">
                <?php foreach ($project['tech'] as $tc): ?>
                  <span class="project-tag"><?= e($tc) ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="detail-card">
              <h4><?= e(t('projects.title')) ?></h4>
              <div class="meta-row"><span class="k"><?= e(t('cert.category')) ?></span><span class="v"><?= e($project['categoryLabel']) ?></span></div>
              <div class="meta-row"><span class="k"><?= e(t('project.tech')) ?></span><span class="v"><?= e(count($project['tech'])) ?></span></div>
              <div class="meta-row"><span class="k"><?= e(t('project.features')) ?></span><span class="v"><?= e(count($project['features'])) ?></span></div>
            </div>

            <div class="detail-card">
              <h4>Links</h4>
              <div class="detail-cta">
                <a href="<?= e($project['demoUrl']) ?>" target="_blank" rel="noopener" class="btn btn-primary" <?= $project['demoUrl']==='#'?'data-demo':'' ?>><?= icon('external') ?><span><?= e(t('projects.liveDemo')) ?></span></a>
                <a href="<?= e($project['githubUrl']) ?>" target="_blank" rel="noopener" class="btn btn-ghost"><?= icon('github') ?><span><?= e(t('projects.github')) ?></span></a>
              </div>
            </div>

            <a href="<?= e(url('projects.php')) ?>" class="btn btn-outline"><?= e(t('projects.back')) ?></a>
          </aside>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>