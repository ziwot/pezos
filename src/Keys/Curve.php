<?php

declare(strict_types=1);

namespace Pezos\Keys;

interface Curve
{
    /**
     * @param string $privateKey hex-encoded private key
     *
     * @return string hex-encoded public key
     */
    public function getPublicKey(string $privateKey): string;

    /**
     * @param string $message    hex-encoded message bytes, hashed with Blake2b-32 before signing
     * @param string $privateKey hex-encoded private key
     */
    public function sign(string $message, string $privateKey): Signature;

    /**
     * @param string $signature Base58Check-encoded signature
     * @param string $message   hex-encoded message bytes, hashed with Blake2b-32 before verifying
     * @param string $publicKey hex-encoded public key
     */
    public function verifySignature(
        string $signature,
        string $message,
        string $publicKey,
    ): bool;
}
