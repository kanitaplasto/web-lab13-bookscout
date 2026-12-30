<?php

declare(strict_types=1);

namespace Tests;

use App\BookCatalog;
use PHPUnit\Framework\TestCase;

final class BookCatalogTest extends TestCase
{
    public function test_summarize_returns_the_book_details_needed_by_the_page(): void
    {
        $raw = [
            'docs' => [[
                'title' => 'The Hobbit',
                'author_name' => ['J. R. R. Tolkien'],
                'first_publish_year' => 1937,
                'edition_count' => 245,
                'cover_i' => 14627506,
                'language' => ['eng'],
            ]],
        ];

        $this->assertSame([
            [
                'title' => 'The Hobbits',
                'author' => 'J. R. R. Tolkien',
                'first_publish_year' => 1937,
                'edition_count' => 245,
                'cover_url' => 'https://covers.openlibrary.org/b/id/14627506-M.jpg',
            ],
        ], BookCatalog::summarize($raw));
    }

    public function test_summarize_returns_an_empty_list_when_no_books_are_found(): void
    {
        $this->assertSame([], BookCatalog::summarize(['docs' => []]));
    }

    public function test_summarize_uses_safe_defaults_when_api_fields_are_missing(): void
    {
        $raw = [
            'docs' => [[
                'title' => '  ',
                'first_publish_year' => 'not-a-year',
                'edition_count' => null,
            ]],
        ];

        $this->assertSame([
            [
                'title' => 'Untitled',
                'author' => 'Unknown author',
                'first_publish_year' => null,
                'edition_count' => 0,
                'cover_url' => null,
            ],
        ], BookCatalog::summarize($raw));
    }
}
