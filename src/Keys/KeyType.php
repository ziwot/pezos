<?php

declare(strict_types=1);

namespace Pezos\Keys;

use Pezos\Prefix;

enum KeyType
{
    case Ed25519;
    case Secp256k1;

    public function curve(): Curve
    {
        return match ($this) {
            self::Ed25519   => new Ed25519(),
            self::Secp256k1 => new Secp256K1(),
        };
    }

    public function addressPrefix(): Prefix
    {
        return match ($this) {
            self::Ed25519   => Prefix::TZ1,
            self::Secp256k1 => Prefix::TZ2,
        };
    }

    public function publicKeyPrefix(): Prefix
    {
        return match ($this) {
            self::Ed25519   => Prefix::EDPK,
            self::Secp256k1 => Prefix::SPPK,
        };
    }

    public function privateKeyPrefix(): Prefix
    {
        return match ($this) {
            self::Ed25519   => Prefix::EDSK,
            self::Secp256k1 => Prefix::SPSK,
        };
    }

    public function signaturePrefix(): Prefix
    {
        return match ($this) {
            self::Ed25519   => Prefix::EDSIG,
            self::Secp256k1 => Prefix::SPSIG,
        };
    }

    /**
     * @throws \InvalidArgumentException when the value carries no known key prefix
     */
    public static function fromBase58(string $value): self
    {
        foreach (self::cases() as $case) {
            foreach ([$case->publicKeyPrefix(), $case->privateKeyPrefix(), $case->signaturePrefix()] as $prefix) {
                if (str_starts_with($value, $prefix->value)) {
                    return $case;
                }
            }
        }

        throw new \InvalidArgumentException(\sprintf('Unsupported key prefix in "%s".', $value));
    }
}
