<?php
/**
 * functions.php — Helper functions used across all pages.
 * Depends on: config.php (in same scope), lang.php ($LANG), data.php ($PROJECTS, $CERTS, ...).
 */

/**
 * Escape output safely (use for every piece of user/data output in HTML).
 */
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Translate a key for the current language. Falls back to English, then to the key.
 */
function t(string $key): string {
    global $LANG, $lang;
    if (isset($LANG[$lang][$key]))      return $LANG[$lang][$key];
    if (isset($LANG['en'][$key]))       return $LANG['en'][$key];
    return $key;
}

/**
 * Build a URL that preserves the current language (so links keep ?lang=id).
 */
function url(string $path = ''): string {
    global $lang;
    $sep = (strpos($path, '?') !== false) ? '&' : '?';
    // Only append lang when it's not the default English (keeps URLs clean by default).
    if ($lang !== 'en') {
        return $path . $sep . 'lang=' . $lang;
    }
    return $path;
}

/**
 * Absolute asset path (CSS/JS/images).
 */
function asset(string $path): string {
    return 'assets/' . ltrim($path, '/');
}

/**
 * Return "active" class for the current nav item.
 */
function nav_active(string $key, string $current): string {
    return ($key === $current) ? 'active' : '';
}

/**
 * Switch-language link (toggles between en and id) preserving the current page.
 */
function lang_switch_url(string $to): string {
    // Keep current script + query, but override lang.
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $query  = $_GET;
    unset($query['lang']);
    $query['lang'] = $to;
    return basename($script) . '?' . http_build_query($query);
}

/**
 * Return the SVG markup for a named icon (inline, no external dependency).
 */
function icon(string $name): string {
    $icons = [
        'shield'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
        'bot'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4M8 16h.01M16 16h.01"/></svg>',
        'network'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="M12 7v4M12 11l-5 6M12 11l5 6"/></svg>',
        'code'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
        'award'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.5 13.5L17 22l-5-3-5 3 1.5-8.5"/></svg>',
        'external' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>',
        'github'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2c-3.2.7-3.88-1.54-3.88-1.54-.53-1.34-1.3-1.7-1.3-1.7-1.06-.72.08-.71.08-.71 1.17.08 1.79 1.2 1.79 1.2 1.04 1.79 2.73 1.27 3.4.97.11-.75.41-1.27.74-1.56-2.55-.29-5.23-1.28-5.23-5.7 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11 11 0 0 1 5.79 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.76.11 3.05.74.81 1.19 1.84 1.19 3.1 0 4.43-2.69 5.41-5.25 5.69.42.36.79 1.08.79 2.18v3.23c0 .31.21.68.8.56A10.52 10.52 0 0 0 23.5 12C23.5 5.73 18.27.5 12 .5z"/></svg>',
        'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z"/></svg>',
        'instagram'=> '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'mail'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'download' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'arrow'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
        'sun'      => '<svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>',
        'moon'     => '<svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>',
        'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'pin'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'grad'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        'book'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'user'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'close'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'up'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
        'tools'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/**
 * Render a social icon button.
 */
function social_link(array $s): string {
    return '<a href="' . e($s['href']) . '" class="social-link" aria-label="' . e($s['name'])
        . '" target="_blank" rel="noopener">' . icon($s['icon']) . '</a>';
}

/* ------------------------------------------------------------------
   Data accessors (data.php must be loaded first)
------------------------------------------------------------------ */

function get_projects(): array {
    global $PROJECTS; return $PROJECTS;
}

function get_project(string $id): ?array {
    global $PROJECTS;
    foreach ($PROJECTS as $p) {
        if ($p['id'] === $id) return $p;
    }
    return null;
}

function get_project_categories(): array {
    global $PROJECTS;
    $cats = [];
    foreach ($PROJECTS as $p) {
        if (!isset($cats[$p['category']])) $cats[$p['category']] = $p['categoryLabel'];
    }
    return $cats;
}

function get_certs(): array {
    global $CERTS; return $CERTS;
}

function get_skills(): array {
    global $SKILLS; return $SKILLS;
}

function get_experience(): array {
    global $EXPERIENCE; return $EXPERIENCE;
}

function get_education(): array {
    global $EDUCATION; return $EDUCATION;
}

/**
 * Validate the contact form input server-side. Returns ['ok'=>bool, 'errors'=>[...], 'values'=>[...]].
 */
function validate_contact(array $post): array {
    $errors = [];
    $name    = trim($post['name'] ?? '');
    $email   = trim($post['email'] ?? '');
    $subject = trim($post['subject'] ?? '');
    $message = trim($post['message'] ?? '');

    if (strlen($name) < 2)        $errors['name']    = t('contact.form.nameErr');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email']   = t('contact.form.emailErr');
    if (strlen($subject) < 3)     $errors['subject'] = t('contact.form.subjectErr');
    if (strlen($message) < 10)    $errors['message'] = t('contact.form.messageErr');

    return [
        'ok'     => empty($errors),
        'errors' => $errors,
        'values' => compact('name', 'email', 'subject', 'message'),
        'spam'   => !empty($post['company_website']), // honeypot filled => bot
    ];
}

/**
 * Persist a valid contact submission to storage/messages.log (no DB needed).
 */
function save_message(array $values): void {
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = sprintf(
        "[%s] name=%s | email=%s | subject=%s | message=%s\n",
        date('c'),
        $values['name'],
        $values['email'],
        $values['subject'],
        str_replace(["\r", "\n"], ' ', $values['message'])
    );
    @file_put_contents($dir . '/messages.log', $line, FILE_APPEND | LOCK_EX);
}