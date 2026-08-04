<?php

declare(strict_types=1);

use App\Databank;
use App\GlossaryStatements;
use Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $dotenv = Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->load();

    $database = new Databank(
        $_ENV['DB_HOST'],
        $_ENV['DB_NAME'],
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD']
    );

    $repository = new GlossaryStatements(
        $database->getConnection()
    );

    $search = trim($_GET['search'] ?? '');

if ($search === '') {
    $entries = $repository->findAllForApi();
} else {
    $entries = $repository->search($search);
}

    echo json_encode(
        $entries,
        JSON_PRETTY_PRINT
        | JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_THROW_ON_ERROR
    );
} catch (Throwable $exception) {
    http_response_code(500);

    echo json_encode(
        [
            'error' => 'Die Glossardaten konnten nicht geladen werden.',
            'details' => $exception->getMessage(),
        ],
        JSON_PRETTY_PRINT
        | JSON_UNESCAPED_UNICODE
        | JSON_THROW_ON_ERROR
    );
}