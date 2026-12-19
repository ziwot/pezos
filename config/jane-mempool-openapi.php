<?php

declare(strict_types=1);

return [
    'openapi-file'                 => __DIR__ . '/specs/ushuaia2-mempool-openapi.json',
    'namespace'                    => 'Pezos\Generated\Mempool',
    'directory'                    => \dirname(__DIR__) . '/generated/mempool',
    'use-fixer'                    => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
