<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Pezos\Crypto;
use Pezos\Prefix;

final class Ed25519 implements Curve
{
    public function getPublicKey(string $privateKey): string
    {
        return bin2hex(
            sodium_crypto_sign_publickey_from_secretkey($this->secretKey($privateKey)),
        );
    }

    public function sign(string $message, string $privateKey): Signature
    {
        return new Signature(
            bin2hex(sodium_crypto_sign_detached(
                Crypto::blake2b(Crypto::hexToBin($message)),
                $this->secretKey($privateKey),
            )),
            Prefix::EDSIG,
        );
    }

    public function verifySignature(
        string $signature,
        string $message,
        string $publicKey,
    ): bool {
        try {
            $signature = Crypto::hexToBin(Crypto::base58Decode($signature, Prefix::EDSIG));
            $hash      = Crypto::blake2b(Crypto::hexToBin($message));
            $publicKey = Crypto::hexToBin($publicKey);

            if ('' === $signature || '' === $publicKey) {
                return false;
            }

            return sodium_crypto_sign_verify_detached(
                $signature,
                $hash,
                $publicKey,
            );
        } catch (\Exception) {
            return false;
        }
    }

    /**
     * Accepts both the 32-byte seed and the 64-byte secret key forms.
     *
     * @return non-empty-string
     */
    private function secretKey(string $privateKey): string
    {
        $secretKey = Crypto::hexToBin($privateKey);

        if (SODIUM_CRYPTO_SIGN_SEEDBYTES === \strlen($secretKey)) {
            $keyPair   = sodium_crypto_sign_seed_keypair($secretKey);
            $secretKey = $keyPair[1];
        }

        if (SODIUM_CRYPTO_SIGN_SECRETKEYBYTES !== \strlen($secretKey)) {
            throw new \InvalidArgumentException('The private key must be a 32-byte seed or a 64-byte Ed25519 secret key.');
        }

        return $secretKey;
    }
}
