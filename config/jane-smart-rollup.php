<?php

declare(strict_types=1);

return [
    'openapi-file'                 => __DIR__ . '/specs/ushuaia2-smart-rollup-node-openapi.json',
    'namespace'                    => 'Pezos\Generated\Rollup',
    'directory'                    => \dirname(__DIR__) . '/generated/smart-rollup-node',
    'use-fixer'                    => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
