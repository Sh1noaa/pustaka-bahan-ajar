<?php

// Vercel Serverless Entry Point for Laravel 13
// Ensures writable /tmp storage & pre-seeded SQLite demo database when running on Vercel.

if (isset($_ENV['VERCEL']) || getenv('VERCEL')) {
    $tmpBase = '/tmp/modul-ajar';
    $dirs = [
        $tmpBase . '/storage/framework/cache/data',
        $tmpBase . '/storage/framework/sessions',
        $tmpBase . '/storage/framework/views',
        $tmpBase . '/storage/logs',
        $tmpBase . '/storage/app/private',
        $tmpBase . '/bootstrap/cache',
    ];

    foreach ($dirs as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    // Copy bundled pre-migrated & pre-seeded SQLite database to writable /tmp on cold start
    $dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? 'sqlite');
    if ($dbConnection === 'sqlite') {
        $targetDb = '/tmp/database.sqlite';
        $sourceDb = __DIR__ . '/../database/demo.sqlite';
        if (! file_exists($targetDb) && file_exists($sourceDb)) {
            @copy($sourceDb, $targetDb);
        }
    }
}

require __DIR__ . '/../public/index.php';
