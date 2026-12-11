<?php
/**
 * footer.php — Footer, back-to-top, modal containers, scripts, closing tags.
 * Reads a one-shot session flash (set by contact.php) and exposes it to JS
 * so a toast can be shown after a PRG redirect.
 */
$toast = $toast ?? null; // set inline by contact.php on submit
$year = date('Y');
?>
  </main>

  <!-- ============================================================
       FOOTER
       ============================================================ -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="<?= e(url('index.php')) ?>" class="nav-logo">
            <span class="nav-logo-mark"><?= e($SITE['logoMark']) ?></span>
            <span class="nav-logo-text"><?= e($SITE['shortName']) ?><small><?= e($SITE['tagline']) ?></small></span>
          </a>
          <p><?= e(t('footer.desc')) ?></p>
        </div>
        <div class="footer-col">
          <h4><?= e(t('footer.nav')) ?></h4>
          <ul>
            <?php foreach ($NAV as $item): ?>
              <li><a href="<?= e(url($item['href'])) ?>"><?= e(t('nav.' . $item['key'])) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="footer-col">
          <h4><?= e(t('footer.connect')) ?></h4>
          <ul>
            <?php foreach ($SOCIALS as $s): ?>
              <li><a href="<?= e($s['href']) ?>" target="_blank" rel="noopener"><?= e($s['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <div class="footer-socials" style="margin-top:16px">
            <?php foreach ($SOCIALS as $s): ?>
              <?= social_link($s) ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?= e($year) ?> <?= e($SITE['name']) ?>. <?= e(t('footer.rights')) ?></p>
        <p><?= e(t('footer.built')) ?></p>
      </div>
    </div>
  </footer>

  <!-- Back to top -->
  <button class="back-to-top" id="backToTop" aria-label="Back to top"><?= icon('up') ?></button>

  <!-- Certificate preview modal (used by certificates.php) -->
  <div class="modal-overlay" id="certModal" role="dialog" aria-modal="true" aria-labelledby="certModalTitle">
    <div class="modal">
      <button class="modal-close" data-close-modal aria-label="Close modal"><?= icon('close') ?></button>
      <div class="modal-body" id="certModalBody"></div>
    </div>
  </div>

  <!-- Server-side flash -> toast -->
  <?php if ($toast): ?>
    <script>window.SERVER_TOAST = <?= json_encode($toast, JSON_UNESCAPED_UNICODE) ?>;</script>
  <?php endif; ?>

  <!-- Interactivity -->
  <script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>