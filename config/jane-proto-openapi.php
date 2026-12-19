<?php

declare(strict_types=1);

return [
    'openapi-file'                 => __DIR__ . '/specs/ushuaia2-openapi.json',
    'namespace'                    => 'Pezos\Generated\Proto',
    'directory'                    => \dirname(__DIR__) . '/generated/proto',
    'use-fixer'                    => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
