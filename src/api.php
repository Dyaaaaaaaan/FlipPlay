<?php

declare(strict_types=1);

/*
 * API JSON FlipPlay (engine PHP OOP dari folder backend/).
 * Contoh pemakaian (dijalankan dari folder src):
 *   php -S localhost:8000 (dari folder src)
 *   http://localhost:8000/api.php?action=list
 *   http://localhost:8000/api.php?action=search&q=one
 *   http://localhost:8000/api.php?action=detail&id=3
 *   http://localhost:8000/api.php?action=collection
 */

spl_autoload_register(function (string $class): void {
    $prefix = 'FlipPlay\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/../backend/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use FlipPlay\Services\SeedData;

header('Content-Type: application/json; charset=utf-8');

/** @param array<string, mixed> $payload */
function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$library = SeedData::library();
$user = SeedData::user($library);
$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        respond(['data' => array_map(fn ($m) => $m->toArray(), $library->all())]);

    case 'search':
        $keyword = trim((string) ($_GET['q'] ?? ''));
        respond([
            'query' => $keyword,
            'data' => array_map(fn ($m) => $m->toArray(), $library->searchByTitle($keyword)),
        ]);

    case 'detail':
        $media = $library->findById((int) ($_GET['id'] ?? 0));
        if ($media === null) {
            respond(['error' => 'Media tidak ditemukan.'], 404);
        }
        respond(['data' => $media->toArray(), 'detail' => $media->getDetail()]);

    case 'collection':
        respond([
            'user' => $user->getName(),
            'data' => array_map(fn ($m) => $m->toArray(), $user->getCollection()),
        ]);

    default:
        respond(['error' => 'Action tidak dikenal.'], 400);
}
