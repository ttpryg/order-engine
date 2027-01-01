<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withPhpSets() // otomatis mengikuti versi PHP di composer.json
    ->withCodeQualityLevel(0)
    ->withDeadCodeLevel(0);
