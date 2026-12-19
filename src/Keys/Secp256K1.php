<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Elliptic\EC;
use Pezos\Crypto;
use Pezos\Prefix;

final class Secp256K1 implements Curve
{
    public function getPublicKey(string $privateKey): string
    {
        $publicKey = (new EC('secp256k1'))
            ->keyFromPrivate($privateKey, 'hex')
            ->getPublic(true, 'hex');

        if (!\is_string($publicKey)) {
            throw new \LogicException('The Secp256k1 public key could not be encoded.');
        }

        return $publicKey;
    }

    public function sign(string $message, string $privateKey): Signature
    {
        $hash      = Crypto::blake2b(Crypto::hexToBin($message));
        $ec        = new EC('secp256k1');
        $signature = $ec->keyFromPrivate($privateKey, 'hex')->sign(bin2hex($hash));

        // Tezos only accepts the canonical (low-S) form.
        $s = $signature->s;
        if ($s->cmp($ec->nh) > 0) {
            $s = $ec->n->sub($s);
        }

        // r and s must be exactly 32 bytes each: toArray() drops leading zeroes.
        $hex = bin2hex(
            pack('C*', ...$signature->r->toArray('be', 32)).
                pack('C*', ...$s->toArray('be', 32)),
        );

        return new Signature($hex, Prefix::SPSIG);
    }

    public function verifySignature(
        string $signature,
        string $message,
        string $publicKey,
    ): bool {
        $hash      = bin2hex(Crypto::blake2b(Crypto::hexToBin($message)));
        $signature = Crypto::base58Decode($signature, Prefix::SPSIG);
        $sign      = [
            'r' => substr($signature, 0, 64),
            's' => substr($signature, 64, 64),
        ];

        try {
            $ec  = new EC('secp256k1');
            $key = $ec->keyFromPublic($publicKey, 'hex');

            return $ec->verify($hash, $sign, $key);
        } catch (\Throwable) {
            return false;
        }
    }
}
