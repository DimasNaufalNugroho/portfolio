<?php
// api/index.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');

chdir(__DIR__ . '/..');

$routes = [
    ''                    => 'index.php',
    '/index'              => 'index.php',
    '/index.php'          => 'index.php',
    '/about'              => 'about.php',
    '/about.php'          => 'about.php',
    '/skills'             => 'skills.php',
    '/skills.php'         => 'skills.php',
    '/projects'           => 'projects.php',
    '/projects.php'       => 'projects.php',
    '/project-detail'     => 'project-detail.php',
    '/project-detail.php' => 'project-detail.php',
    '/experience'         => 'experience.php',
    '/experience.php'     => 'experience.php',
    '/education'          => 'education.php',
    '/education.php'      => 'education.php',
    '/certificates'       => 'certificates.php',
    '/certificates.php'   => 'certificates.php',
    '/cv'                 => 'cv.php',
    '/cv.php'             => 'cv.php',
    '/contact'            => 'contact.php',
    '/contact.php'        => 'contact.php',
];

if (array_key_exists($path, $routes)) {
    require __DIR__ . '/../' . $routes[$path];
} else {
    http_response_code(404);
    require __DIR__ . '/../404.php';
}
