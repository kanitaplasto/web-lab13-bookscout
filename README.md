# BookScout – IT 2001 Lab 13

[![CI](https://github.com/YOUR-USERNAME/web-lab13-bookscout/actions/workflows/ci.yml/badge.svg)](https://github.com/YOUR-USERNAME/web-lab13-bookscout/actions/workflows/ci.yml)

**Live application:** https://YOUR-SERVICE.onrender.com

BookScout is a small PHP application for searching books by title or author. The page calls our own PHP endpoint, and that endpoint requests data from the public Open Library Search API. The browser does not call Open Library directly. This replaces the weather topic from the starter with a different public API, as required by the lab.

## Features

- Search books by title or author.
- Show the title, author, first publication year, edition count, and cover when available.
- Return JSON from `GET /api/books.php?q=...`.
- Return the application status and deployed commit from `GET /api/health.php`.
- Test the pure `BookCatalog::summarize()` function with PHPUnit and a manually created API response.
- Run syntax checks and tests automatically with GitHub Actions.
- Build and deploy the Dockerized PHP application on Render or Railway after CI checks pass.

## Project structure

```text
web-lab13-bookscout/
├── public/
│   ├── index.html
│   ├── css/style.css
│   ├── js/app.js
│   └── api/
│       ├── books.php
│       └── health.php
├── src/
│   ├── BookCatalog.php
│   └── OpenLibraryClient.php
├── tests/BookCatalogTest.php
├── .github/workflows/ci.yml
├── Dockerfile
├── composer.json
├── composer.lock
├── phpunit.xml
└── README.md
```

## Run locally

Requirements: PHP 8.3 or newer and Composer.

```bash
composer install
php -S localhost:8000 -t public
```

Open `http://localhost:8000` and search for a title such as `The Hobbit` or an author such as `Tolkien`.

Run the unit tests in a second terminal:

```bash
vendor/bin/phpunit
```

The tests use a fake API response written by hand. They do not call Open Library, so they can run even when the public API is unavailable.

## API endpoints

### Search books

```text
GET /api/books.php?q=The%20Hobbit
```

Example JSON shape:

```json
{
  "query": "The Hobbit",
  "count": 1,
  "books": [
    {
      "title": "The Hobbit",
      "author": "J. R. R. Tolkien",
      "first_publish_year": 1937,
      "edition_count": 245,
      "cover_url": "https://covers.openlibrary.org/b/id/14627506-M.jpg"
    }
  ]
}
```

The values in a real response depend on the Open Library catalogue.

### Health check

```text
GET /api/health.php
```

This endpoint returns the app status and a commit value supplied by the hosting platform when available.

## Tests and continuous integration

GitHub Actions runs on every push to `main` and on pull requests. The workflow installs Composer dependencies, checks PHP syntax, and runs `vendor/bin/phpunit`. The workflow file is `.github/workflows/ci.yml`.

## Deployment

The application is Dockerized. Connect this public GitHub repository to Render or Railway and use the `Dockerfile` in the repository root. Configure the hosting platform to deploy only after CI checks pass.

After deployment, open the live application and `/api/health.php` to check that the service responds and to see which commit is live.

## CI deployment-gate evidence

### Red run (not deployed)

Add the URL of the intentionally failed GitHub Actions run here after completing Task 5:

`PASTE-THE-RED-GITHUB-ACTIONS-RUN-URL-HERE`

### Final green run

The last run on `main` should be green after the failed test has been fixed.

## Lab submission

Submit these two links on the LMS:

1. Public GitHub repository URL.
2. Live application URL.

Keep the repository public and leave the deployed service running until grading is finished.

## Live Application

https://web-lab13-bookscout.onrender.com/

## Red run (not deployed)

The following GitHub Actions run failed because of an intentional test
failure. Render did not deploy this commit.

https://github.com/kanitaplasto/web-lab13-bookscout/actions/runs/52777227889