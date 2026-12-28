<?php
/**
 * certificates.php — Certifications gallery with preview modal.
 * Embeds cert data as JSON (window.CERTS_DATA) so main.js can populate the
 * modal without an extra request.
 */
$page = 'certificates';
$pageTitle = 'Certificates';
$pageDesc  = 'Certifications and achievements of Dimas Naufal Nugroho.';
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/header.php';

$certs = get_certs();

// Build JSON payload for the modal (keyed by cert id).
$certsData = [];
foreach ($certs as $c) {
    $certsData[$c['id']] = [
        'name'          => $c['name'],
        'issuer'        => $c['issuer'],
        'year'          => $c['year'],
        'category'      => $c['category'],
        'credentialId'  => $c['credentialId'],
        'credentialUrl' => $c['credentialUrl'],
        'colorClass'    => $c['colorClass'],
        'iconHtml'      => icon('award'),
        'image'         => !empty($c['image'])? asset($c['image']): '',
        'issuerLabel'   => t('cert.issuer'),
        'yearLabel'     => t('cert.year'),
        'idLabel'       => t('cert.id'),
        'catLabel'      => t('cert.category'),
        'viewLabel'     => t('cert.viewCert'),
        'verifyLabel'   => t('cert.verify'),
    ];
}
?>
    <section class="page-section" id="certificates">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('cert.tag')) ?></span>
          <h2 class="section-title"><?= e(t('cert.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('cert.subtitle')) ?></p>
        </div>

        <div class="cert-grid" id="certGrid">
          <?php foreach ($certs as $c): ?>
            <div class="cert-card reveal" data-cert="<?= e($c['id']) ?>" tabindex="0" role="button" aria-label="<?= e($c['name']) ?>">
              <div class="cert-thumb">
                  <?php if (!empty($c['image'])): ?>
                      <img
                          src="<?= e(asset($c['image'])) ?>"
                          alt="<?= e($c['name']) ?>"
                          loading="lazy">
                  <?php else: ?>
                      <?= icon($c['icon']) ?>
                  <?php endif; ?>
              </div>
              <div class="cert-body">
                <span class="cat"><?= e($c['category']) ?></span>
                <h3><?= e($c['name']) ?></h3>
                <p class="issuer"><?= e($c['issuer']) ?></p>
                <p class="year"><?= e($c['year']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <script>window.CERTS_DATA = <?= json_encode($certsData, JSON_UNESCAPED_UNICODE) ?>;</script>

<?php require __DIR__ . '/includes/footer.php'; ?>