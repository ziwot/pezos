<?php

declare(strict_types=1);

return [
    'openapi-file'                 => __DIR__ . '/specs/dal-node-openapi.json',
    'namespace'                    => 'Pezos\Generated\Dal',
    'directory'                    => \dirname(__DIR__) . '/generated/dal-node',
    'use-fixer'                    => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
