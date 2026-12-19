<?php

declare(strict_types=1);

return [
    'openapi-file'                 => 'https://gitlab.com/tezos/tezos/-/raw/master/docs/api/ushuaia2-openapi.json',
    'namespace'                    => 'Pezos\Generated\Proto',
    'directory'                    => \dirname(__DIR__) . '/generated/proto',
    'use-fixer'                    => true,
    'allow-external-refs'          => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
