<?php
/**
 * contact.php — Contact page with a working, server-validated form.
 *
 * Processed INLINE (no session, no redirect): on POST the input is validated
 * server-side, a valid message is persisted to storage/messages.log, and the
 * page re-renders with either sticky values + errors or a success toast.
 * This keeps all header operations (setcookie in init.php) working on every
 * PHP build, including the built-in dev server.
 */
$page = 'contact';
$pageTitle = 'Contact';
$pageDesc  = 'Get in touch with Dimas Naufal Nugroho for projects, opportunities, or collaboration.';

require __DIR__ . '/includes/init.php';

/* ---------- Handle POST inline ---------- */
$toast  = null;
$values = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_contact($_POST);

    if ($result['spam']) {
        // Honeypot filled => likely a bot. Silently render a fresh form.
        $toast = ['type' => 'info', 'message' => t('contact.form.spam')];
    } elseif ($result['ok']) {
        // Success: persist and notify. Form is cleared.
        save_message($result['values']);
        $toast = ['type' => 'success', 'message' => t('contact.form.success')];
    } else {
        // Validation failed: keep the submitted values + show errors inline.
        $values = $result['values'];
        $errors = $result['errors'];
        $toast  = ['type' => 'error', 'message' => t('contact.form.error')];
    }
}

require __DIR__ . '/includes/header.php';

/** print a sticky value */
function val(string $key, array $values): string { return e($values[$key] ?? ''); }
/** print error class on a control */
function errc(string $key, array $errors): string { return isset($errors[$key]) ? 'error' : ''; }
/** print "show" class on an error message */
function errmsg(string $key, array $errors): string { return isset($errors[$key]) ? 'show' : ''; }
?>
    <section class="page-section" id="contact">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag"><?= e(t('contact.tag')) ?></span>
          <h2 class="section-title"><?= e(t('contact.title')) ?></h2>
          <p class="section-subtitle"><?= e(t('contact.subtitle')) ?></p>
        </div>

        <div class="contact-grid">
          <div class="contact-info-card reveal">
            <h3><?= e(t('contact.info.title')) ?></h3>
            <p><?= e(t('contact.info.desc')) ?></p>
            <div class="contact-list">
              <div class="contact-item">
                <span class="ico"><?= icon('mail') ?></span>
                <div><div class="lbl">Email</div><div class="val"><?= e($SITE['email']) ?></div></div>
              </div>
              <div class="contact-item">
                <span class="ico"><?= icon('linkedin') ?></span>
                <div><div class="lbl">LinkedIn</div><div class="val">dimas-naufal-nugroho</div></div>
              </div>
              <div class="contact-item">
                <span class="ico"><?= icon('github') ?></span>
                <div><div class="lbl">GitHub</div><div class="val">DimasNaufalNugroho</div></div>
              </div>
              <div class="contact-item">
                <span class="ico"><?= icon('pin') ?></span>
                <div><div class="lbl"><?= e(t('contact.info.location')) ?></div><div class="val"><?= e($SITE['locationNote']) ?></div></div>
              </div>
            </div>
            <div class="contact-socials">
              <?php foreach ($SOCIALS as $s): ?>
                <?= social_link($s) ?>
              <?php endforeach; ?>
            </div>
          </div>

          <form class="contact-form reveal delay-1" id="contactForm" method="post" action="<?= e(url('contact.php')) ?>" novalidate data-err-msg="<?= e(t('contact.form.error')) ?>">
            <!-- Honeypot (hidden from humans, traps bots) -->
            <div class="honeypot" aria-hidden="true">
              <label>Leave this field empty<input type="text" name="company_website" tabindex="-1" autocomplete="off" /></label>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="cf-name"><span><?= e(t('contact.form.name')) ?></span> <span class="req">*</span></label>
                <input type="text" id="cf-name" name="name" class="form-control <?= errc('name', $errors) ?>" placeholder="Your name" value="<?= val('name', $values) ?>" required minlength="2" />
                <div class="form-error <?= errmsg('name', $errors) ?>" data-error-for="cf-name"><?= e($errors['name'] ?? t('contact.form.nameErr')) ?></div>
              </div>
              <div class="form-group">
                <label for="cf-email"><span><?= e(t('contact.form.email')) ?></span> <span class="req">*</span></label>
                <input type="email" id="cf-email" name="email" class="form-control <?= errc('email', $errors) ?>" placeholder="you@example.com" value="<?= val('email', $values) ?>" required />
                <div class="form-error <?= errmsg('email', $errors) ?>" data-error-for="cf-email"><?= e($errors['email'] ?? t('contact.form.emailErr')) ?></div>
              </div>
            </div>
            <div class="form-group">
              <label for="cf-subject"><span><?= e(t('contact.form.subject')) ?></span> <span class="req">*</span></label>
              <input type="text" id="cf-subject" name="subject" class="form-control <?= errc('subject', $errors) ?>" placeholder="What's this about?" value="<?= val('subject', $values) ?>" required minlength="3" />
              <div class="form-error <?= errmsg('subject', $errors) ?>" data-error-for="cf-subject"><?= e($errors['subject'] ?? t('contact.form.subjectErr')) ?></div>
            </div>
            <div class="form-group">
              <label for="cf-message"><span><?= e(t('contact.form.message')) ?></span> <span class="req">*</span></label>
              <textarea id="cf-message" name="message" class="form-control <?= errc('message', $errors) ?>" placeholder="Tell me about your project or inquiry..." required minlength="10"><?= val('message', $values) ?></textarea>
              <div class="form-error <?= errmsg('message', $errors) ?>" data-error-for="cf-message"><?= e($errors['message'] ?? t('contact.form.messageErr')) ?></div>
            </div>
            <button type="submit" class="btn btn-primary form-submit">
              <?= icon('mail') ?>
              <span><?= e(t('contact.form.send')) ?></span>
            </button>
          </form>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/footer.php'; ?>