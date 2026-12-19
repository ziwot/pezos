<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Pezos\Crypto;

final readonly class Key
{
    /**
     * @param string $privateKey hex-encoded private key
     */
    public function __construct(
        private string $privateKey,
        private KeyType $type,
    ) {
    }

    /**
     * @throws \InvalidArgumentException when the value carries no known key prefix
     */
    public static function fromBase58(string $privateKey): self
    {
        $type = KeyType::fromBase58($privateKey);

        return new self(
            Crypto::base58Decode($privateKey, $type->privateKeyPrefix()),
            $type,
        );
    }

    public function sign(string $message): Signature
    {
        return $this->type->curve()->sign($message, $this->privateKey);
    }

    public function getPublicKey(): PubKey
    {
        return PubKey::fromHex(
            $this->type->curve()->getPublicKey($this->privateKey),
            $this->type,
        );
    }

    public function getAddress(): string
    {
        return $this->getPublicKey()->getAddress();
    }
}
