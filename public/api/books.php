<?php

declare(strict_types=1);

use App\BookCatalog;
use App\OpenLibraryClient;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

$query = trim((string) ($_GET['q'] ?? ''));
if ($query === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a book title or author.']);
    exit;
}

if (strlen($query) > 80) {
    http_response_code(400);
    echo json_encode(['error' => 'The search text must be 80 characters or less.']);
    exit;
}

try {
    $client = new OpenLibraryClient();
    $rawResults = $client->search($query);
    $books = BookCatalog::summarize($rawResults);

    echo json_encode([
        'query' => $query,
        'count' => count($books),
        'books' => $books,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(502);
    echo json_encode(['error' => $exception->getMessage()]);
}
