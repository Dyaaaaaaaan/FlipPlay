<?php

declare(strict_types=1);

/*
 * FlipPlay - Prototype Backend Engine (CLI)
 * Entry point demo praktikum Modul 3 (PHP OOP).
 *
 * Jalankan:
 *   php index.php            -> menu interaktif
 *   php index.php --demo     -> simulasi otomatis (cocok untuk presentasi)
 */

// Autoloader sederhana berbasis namespace (PSR-4 style): FlipPlay\Foo\Bar -> src/Foo/Bar.php
spl_autoload_register(function (string $class): void {
    $prefix = 'FlipPlay\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use FlipPlay\Console\App;

$app = new App();
$isDemo = in_array('--demo', $argv ?? [], true);

exit($app->run($isDemo));
