<?php

declare(strict_types=1);

namespace App;

/**
 * Small HTTP client for the Open Library Search API.
 * Network access is kept here so BookCatalog can be tested without the internet.
 */
final class OpenLibraryClient
{
    private const API_URL = 'https://openlibrary.org/search.json';

    /**
     * @return array<string, mixed>
     */
    public function search(string $query): array
    {
        $url = self::API_URL . '?q=' . rawurlencode($query) . '&limit=12';

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 12,
                'header' => "User-Agent: BookScoutLab/1.0 (student project)\r\nAccept: application/json\r\n",
                'ignore_errors' => true,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            throw new \RuntimeException('The book service could not be reached. Please try again.');
        }

        $statusLine = $http_response_header[0] ?? '';
        if (preg_match('/\s([45]\d\d)\s/', $statusLine, $matches) === 1) {
            throw new \RuntimeException('The book service returned HTTP ' . $matches[1] . '.');
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            throw new \RuntimeException('The book service returned an invalid response.');
        }

        return $decoded;
    }
}
