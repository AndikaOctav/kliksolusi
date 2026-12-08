<?php

// Pastikan direktori sementara (/tmp) tersedia untuk Blade & cache di lingkungan read-only Vercel
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

putenv('VIEW_COMPILED_PATH=/tmp/views');
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/views';

require __DIR__ . '/../public/index.php';
