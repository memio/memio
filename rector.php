<?php

declare(strict_types=1);

use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\Config\RectorConfig;
use Rector\Php55\Rector\String_\StringClassNameToClassConstantRector;

return RectorConfig::configure()
    ->withCache(
        '/tmp/rector',
        FileCacheStorage::class,
    )
    ->withPaths([
        __DIR__,
    ])
    ->withSkip([
        // —— Excluded paths ———————————————————————————————————————————————————
        // Excluded folders
        __DIR__.'/vendor',

        // —— Excluded rules ———————————————————————————————————————————————————
        StringClassNameToClassConstantRector::class,
    ])
    ->withPhpSets(php80: true)
    ->withRules([
    ]);
