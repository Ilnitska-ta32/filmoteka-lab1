<?php

require __DIR__ . '/../vendor/autoload.php';

use App\FilmRepository;

function respond(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(['error' => 'Метод не дозволений'], 405);
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$films = new FilmRepository(__DIR__ . '/../data/films.json');

try {
    if ($path === '/api/films') {
        respond($films->all());
    }

    if (preg_match('#^/api/films/(\d+)$#', $path, $matches)) {
        $film = $films->find((int) $matches[1]);
        $film === null
            ? respond(['error' => 'Фільм не знайдено'], 404)
            : respond($film);
    }

    respond(['error' => 'Сторінку не знайдено'], 404);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(['error' => 'Помилка сервера'], 500);
}
