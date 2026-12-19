<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Pezos\Crypto;
use Pezos\Prefix;

final readonly class Signature
{
    /**
     * @param string $hex    hex-encoded signature bytes
     * @param Prefix $prefix Tezos signature prefix
     */
    public function __construct(
        public string $hex,
        public Prefix $prefix,
    ) {
    }

    public function toBase58(): string
    {
        return Crypto::base58Encode($this->hex, $this->prefix);
    }
}
