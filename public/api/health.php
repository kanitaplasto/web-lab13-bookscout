<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$commit = getenv('RAILWAY_GIT_COMMIT_SHA')
    ?: getenv('RENDER_GIT_COMMIT')
    ?: getenv('COMMIT_SHA')
    ?: 'not-provided-by-host';

echo json_encode([
    'status' => 'ok',
    'app' => 'BookScout',
    'commit' => $commit,
], JSON_UNESCAPED_SLASHES);
