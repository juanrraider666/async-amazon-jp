<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
        __DIR__ . '/migrations',
        __DIR__ . '/public',
        __DIR__ . '/intranet',
    ])
    ->withSkip([
        __DIR__ . '/vendor',
        __DIR__ . '/var',
    ])
    ->withPhpSets(php84: true);
