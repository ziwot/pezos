<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Pezos\Crypto;

final readonly class PubKey
{
    /**
     * @param string $publicKey hex-encoded public key
     */
    private function __construct(
        private string $publicKey,
        private KeyType $type,
    ) {
    }

    public static function fromHex(string $hex, KeyType $type): self
    {
        return new self($hex, $type);
    }

    /**
     * @throws \InvalidArgumentException when the value carries no known key prefix
     */
    public static function fromBase58(string $publicKey): self
    {
        $type = KeyType::fromBase58($publicKey);

        return new self(
            Crypto::base58Decode($publicKey, $type->publicKeyPrefix()),
            $type,
        );
    }

    public function getPublicKey(): string
    {
        return Crypto::base58Encode($this->publicKey, $this->type->publicKeyPrefix());
    }

    public function getAddress(): string
    {
        return Crypto::base58Encode(
            bin2hex(Crypto::blake2b(Crypto::hexToBin($this->publicKey), 20)),
            $this->type->addressPrefix(),
        );
    }

    public function verifySignature(string $signature, string $message): bool
    {
        return $this->type->curve()->verifySignature($signature, $message, $this->publicKey);
    }
}
