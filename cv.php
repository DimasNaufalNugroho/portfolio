<?php
/**
 * cv.php — Printable Curriculum Vitae (standalone, no shared navbar).
 * Uses init.php for data + translations, then renders a print-optimized
 * layout with a "Save as PDF" button (window.print()).
 */
require __DIR__ . '/includes/init.php';

$projects   = get_projects();
$experience = get_experience();
$education  = get_education();
$certs      = get_certs();
$skills     = get_skills();
$year       = date('Y');
?>
<!DOCTYPE html>
<html lang="<?= e($lang === 'id' ? 'id' : 'en') ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($SITE['name']) ?> — Curriculum Vitae</title>
  <meta name="description" content="Curriculum Vitae of <?= e($SITE['name']) ?> — <?= e($SITE['role']) ?>" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%230B0F19'/%3E%3Ctext x='50' y='68' font-family='Arial' font-size='52' font-weight='700' text-anchor='middle' fill='%2338BDF8'%3EDN%3C/text%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    :root { --ink:#0F172A; --muted:#475569; --line:#E2E8F0; --accent:#0284C7; --accent2:#7C3AED; --bg:#F8FAFC; --card:#FFFFFF; }
    body { font-family:'Inter',sans-serif; color:var(--ink); background:var(--bg); line-height:1.6; font-size:15px; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .toolbar { position:sticky; top:0; z-index:10; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:14px 24px; background:#0B0F19; color:#F8FAFC; flex-wrap:wrap; }
    .toolbar .tb-title { font-weight:600; font-size:0.95rem; display:flex; align-items:center; gap:10px; }
    .toolbar .tb-title .mark { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#38BDF8,#8B5CF6); display:grid; place-items:center; color:#0B0F19; font-weight:800; font-size:0.8rem; }
    .toolbar .actions { display:flex; gap:10px; }
    .toolbar .btn { display:inline-flex; align-items:center; gap:8px; padding:9px 18px; border-radius:999px; font-weight:600; font-size:0.85rem; cursor:pointer; border:none; text-decoration:none; }
    .toolbar .btn-primary { background:linear-gradient(135deg,#38BDF8,#8B5CF6); color:#0B0F19; }
    .toolbar .btn-ghost { background:rgba(255,255,255,0.08); color:#F8FAFC; border:1px solid rgba(255,255,255,0.15); }
    .toolbar .btn svg { width:16px; height:16px; }
    .cv { max-width:820px; margin:28px auto; background:var(--card); padding:48px 52px; box-shadow:0 10px 40px rgba(15,23,42,0.08); border-radius:6px; }
    .cv-header { display:flex; align-items:center; gap:24px; padding-bottom:24px; border-bottom:2px solid var(--ink); margin-bottom:28px; }
    .cv-avatar { width:88px; height:88px; border-radius:50%; background:linear-gradient(135deg,#38BDF8,#8B5CF6); display:grid; place-items:center; color:#fff; font-weight:800; font-size:1.8rem; flex-shrink:0; }
    .cv-name { font-size:1.7rem; font-weight:800; letter-spacing:-0.02em; }
    .cv-role { color:var(--accent); font-weight:600; font-size:0.98rem; margin-top:2px; }
    .cv-contact { display:flex; flex-wrap:wrap; gap:6px 18px; margin-top:10px; font-size:0.82rem; color:var(--muted); }
    .cv-grid { display:grid; grid-template-columns:1.4fr 1fr; gap:32px; }
    .cv-section { margin-bottom:22px; }
    .cv-section:last-child { margin-bottom:0; }
    .cv-h { font-size:0.78rem; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent); padding-bottom:6px; border-bottom:1px solid var(--line); margin-bottom:12px; }
    .cv-item { margin-bottom:14px; }
    .cv-item:last-child { margin-bottom:0; }
    .cv-item-head { display:flex; justify-content:space-between; align-items:baseline; gap:10px; flex-wrap:wrap; }
    .cv-item-title { font-weight:700; font-size:0.98rem; }
    .cv-item-org { color:var(--muted); font-size:0.88rem; }
    .cv-item-period { font-family:'JetBrains Mono',monospace; font-size:0.76rem; color:var(--accent2); white-space:nowrap; }
    .cv-item ul { margin-top:6px; padding-left:16px; }
    .cv-item ul li { font-size:0.86rem; color:var(--muted); margin-bottom:3px; }
    .skill-group { margin-bottom:12px; }
    .skill-group h5 { font-size:0.82rem; font-weight:700; margin-bottom:5px; }
    .skill-chips { display:flex; flex-wrap:wrap; gap:5px; }
    .chip { font-size:0.74rem; font-family:'JetBrains Mono',monospace; padding:3px 9px; border-radius:4px; background:#F1F5F9; color:var(--ink); border:1px solid var(--line); }
    .cv-summary { font-size:0.9rem; color:var(--muted); margin-bottom:20px; }
    .cv-meta { font-size:0.82rem; color:var(--muted); }
    .cv-meta div { margin-bottom:4px; }
    .cv-meta strong { color:var(--ink); }
    @media (max-width:640px){ .cv{padding:28px 22px;margin:16px;} .cv-grid{grid-template-columns:1fr;gap:20px;} .cv-header{flex-direction:column;text-align:center;align-items:center;} .cv-contact{justify-content:center;} }
    @media print{ .toolbar{display:none;} body{background:#fff;} .cv{box-shadow:none;margin:0;max-width:100%;border-radius:0;padding:0;} .cv-header{border-bottom:2px solid #000;} a{color:#000 !important;text-decoration:none;} }
  </style>
</head>
<body>
  <div class="toolbar">
    <div class="tb-title"><span class="mark"><?= e($SITE['logoMark']) ?></span> Curriculum Vitae — <?= e($SITE['name']) ?></div>
    <div class="actions">
      <button class="btn btn-primary" onclick="window.print()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        Save as PDF
      </button>
      <a href="<?= e(url('index.php')) ?>" class="btn btn-ghost">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back to Portfolio
      </a>
    </div>
  </div>

  <div class="cv">
    <header class="cv-header">
      <div class="cv-avatar"><?= e($SITE['logoMark']) ?></div>
      <div style="flex:1">
        <h1 class="cv-name"><?= e($SITE['name']) ?></h1>
        <div class="cv-role"><?= e($SITE['role']) ?></div>
        <div class="cv-contact">
          <span>📧 <?= e($SITE['email']) ?></span>
          <span>🔗 /in/dimas-naufal</span>
          <span>🐙 @dimasnaufal</span>
          <span>📍 <?= e($SITE['location']) ?></span>
        </div>
      </div>
    </header>

    <p class="cv-summary"><?= e(t('hero.desc')) ?></p>

    <div class="cv-grid">
      <!-- Left column -->
      <div>
        <section class="cv-section">
          <h2 class="cv-h"><?= e(t('exp.title')) ?></h2>
          <?php foreach ($experience as $item): ?>
            <div class="cv-item">
              <div class="cv-item-head">
                <div>
                  <div class="cv-item-title"><?= e($item['role']) ?></div>
                  <div class="cv-item-org"><?= e($item['org']) ?></div>
                </div>
                <span class="cv-item-period"><?= e($item['period']) ?></span>
              </div>
              <ul>
                <?php foreach ($item['bullets'] as $b): ?>
                  <li><?= e($b) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </section>

        <section class="cv-section">
          <h2 class="cv-h"><?= e(t('projects.title')) ?></h2>
          <?php foreach ($projects as $p): ?>
            <div class="cv-item">
              <div class="cv-item-head">
                <div class="cv-item-title"><?= e($p['title']) ?></div>
                <span class="cv-item-period"><?= e($p['categoryLabel']) ?></span>
              </div>
              <p class="cv-item-org"><?= e($p['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </section>
      </div>

      <!-- Right column -->
      <div>
        <section class="cv-section">
          <h2 class="cv-h"><?= e(t('edu.title')) ?></h2>
          <?php foreach ($education as $edu):
            $period = $edu['period'] ?? t('edu.item2.period');
            $name   = $edu['name']   ?? t('edu.item2.name');
            $major  = $edu['major']  ?? t('edu.item2.major');
            $desc   = $edu['desc']   ?? t('edu.item2.desc');
          ?>
            <div class="cv-item">
              <div class="cv-item-head">
                <div class="cv-item-title"><?= e($name) ?></div>
                <span class="cv-item-period"><?= e($period) ?></span>
              </div>
              <div class="cv-item-org"><?= e($major) ?></div>
              <p class="cv-item-org" style="margin-top:4px"><?= e($desc) ?></p>
            </div>
          <?php endforeach; ?>
        </section>

        <section class="cv-section">
          <h2 class="cv-h"><?= e(t('skills.title')) ?></h2>
          <?php foreach ($skills as $key => $cat): ?>
            <div class="skill-group">
              <h5><?= e(t($cat['titleKey'])) ?></h5>
              <div class="skill-chips">
                <?php foreach ($cat['items'] as $item): ?>
                  <span class="chip"><?= e($item[0]) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </section>

        <section class="cv-section">
          <h2 class="cv-h"><?= e(t('cert.title')) ?></h2>
          <?php foreach ($certs as $c): ?>
            <div class="cv-item">
              <div class="cv-item-head"><div class="cv-item-title"><?= e($c['name']) ?></div><span class="cv-item-period"><?= e($c['year']) ?></span></div>
              <div class="cv-item-org"><?= e($c['issuer']) ?></div>
            </div>
          <?php endforeach; ?>
        </section>

        <section class="cv-section">
          <h2 class="cv-h">Profile</h2>
          <div class="cv-meta">
            <div><strong><?= e(t('about.info.interest')) ?>:</strong> <?= e(t('about.info.interestVal')) ?></div>
            <div><strong><?= e(t('about.info.focus')) ?>:</strong> <?= e(t('about.info.focusVal')) ?></div>
            <div><strong><?= e(t('about.info.location')) ?>:</strong> <?= e($SITE['locationNote']) ?></div>
            <div><strong>Languages:</strong> Indonesian, English</div>
          </div>
        </section>
      </div>
    </div>
  </div>
</body>
</html>