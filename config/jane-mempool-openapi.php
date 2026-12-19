<?php

declare(strict_types=1);

return [
    'openapi-file'                 => 'https://gitlab.com/tezos/tezos/-/raw/master/docs/api/ushuaia2-mempool-openapi.json',
    'namespace'                    => 'Pezos\Generated\Mempool',
    'directory'                    => \dirname(__DIR__) . '/generated/mempool',
    'use-fixer'                    => true,
    'allow-external-refs'          => true,
    'throw-unexpected-status-code' => false,
    'generate-error-exceptions'    => false,
];
