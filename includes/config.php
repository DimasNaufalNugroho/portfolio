<?php
/**
 * config.php — Site-wide configuration.
 * Edit this file to change identity, navigation, and social links.
 */

$SITE = [
    'name'          => 'Dimas Naufal Nugroho',
    'shortName'     => 'Dimas',
    'role'          => 'Cybersecurity Enthusiast & Technology Developer',
    'tagline'       => 'Cybersecurity & Dev',
    'email'         => 'dimasnn03@gmail.com',
    'location'      => 'Indonesia',
    'locationNote'  => 'Indonesia — Bandung',
    'url'           => 'https://dimasporto.vercel.app',
    'logoMark'      => 'D~  ',
    // Default Open Graph / SEO image (replace with a real 1200x630 image when available)
    'ogImage'       => 'https://dimasnaufal.dev/og-image.png',
];

/**
 * Primary navigation. The "key" is matched against $page (set in each page file)
 * to mark the active link. Add or reorder items here.
 */
$NAV = [
    ['key' => 'home',         'label' => 'Home',         'href' => 'index.php'],
    ['key' => 'about',        'label' => 'About',        'href' => 'about.php'],
    ['key' => 'projects',     'label' => 'Projects',     'href' => 'projects.php'],
    ['key' => 'experience',   'label' => 'Experience',   'href' => 'experience.php'],
    ['key' => 'education',    'label' => 'Education',    'href' => 'education.php'],
    ['key' => 'certificates', 'label' => 'Certificates', 'href' => 'certificates.php'],
    ['key' => 'contact',      'label' => 'Contact',      'href' => 'contact.php'],
];

/**
 * Social links shown in the navbar hero, contact, and footer.
 * Replace the # placeholders with real profile URLs.
 */
$SOCIALS = [
    ['name' => 'GitHub',    'href' => 'https://github.com/DimasNaufalNugroho',                  'icon' => 'github'],
    ['name' => 'LinkedIn',  'href' => 'https://www.linkedin.com/in/dimas-naufal-nugroho',       'icon' => 'linkedin'],
    ['name' => 'Instagram', 'href' => 'https://www.instagram.com/dimasnaufalnugroho/',          'icon' => 'instagram'],
    ['name' => 'Email',     'href' => 'mailto:dimasnn03@gmail.com',                             'icon' => 'mail'],
];