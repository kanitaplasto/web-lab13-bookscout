<?php

declare(strict_types=1);

namespace App;

/**
 * Pure formatting functions for Open Library search results.
 * This class does not make network requests and is safe to unit test.
 */
final class BookCatalog
{
    /**
     * Keep only the fields needed by the web page.
     *
     * @param array<string, mixed> $raw
     * @return array<int, array<string, mixed>>
     */
    public static function summarize(array $raw): array
    {
        $documents = $raw['docs'] ?? [];
        if (!is_array($documents)) {
            return [];
        }

        $books = [];
        foreach ($documents as $document) {
            if (!is_array($document)) {
                continue;
            }

            $title = self::cleanText($document['title'] ?? null, 'Untitled');
            $authors = $document['author_name'] ?? [];
            $author = is_array($authors) && isset($authors[0])
                ? self::cleanText($authors[0], 'Unknown author')
                : 'Unknown author';

            $year = $document['first_publish_year'] ?? null;
            $year = is_numeric($year) ? (int) $year : null;

            $coverId = $document['cover_i'] ?? null;
            $coverUrl = is_numeric($coverId)
                ? 'https://covers.openlibrary.org/b/id/' . (int) $coverId . '-M.jpg'
                : null;

            $editionCount = $document['edition_count'] ?? 0;
            $editionCount = is_numeric($editionCount) ? (int) $editionCount : 0;

            $books[] = [
                'title' => $title,
                'author' => $author,
                'first_publish_year' => $year,
                'edition_count' => $editionCount,
                'cover_url' => $coverUrl,
            ];
        }

        return $books;
    }

    private static function cleanText(mixed $value, string $fallback): string
    {
        if (!is_string($value)) {
            return $fallback;
        }

        $value = trim($value);
        return $value !== '' ? $value : $fallback;
    }
}
