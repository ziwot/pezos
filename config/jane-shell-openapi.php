<?php

declare(strict_types=1);

return [
    'openapi-file'                 => __DIR__ . '/specs/rpc-openapi.json',
    'namespace'                    => 'Pezos\Generated\Shell',
    'directory'                    => \dirname(__DIR__) . '/generated/shell',
    'use-fixer'                    => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
