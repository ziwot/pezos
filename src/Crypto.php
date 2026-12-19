<?php

declare(strict_types=1);

namespace Pezos;

use Tuupola\Base58;

final class Crypto
{
    /**
     * @param string $hex    hex-encoded payload
     * @param Prefix $prefix Tezos prefix of the payload
     */
    public static function base58Encode(string $hex, Prefix $prefix): string
    {
        $bytes = $prefix->bytes();

        return self::base58Check($bytes)->encode(
            pack('C*', ...\array_slice($bytes, 1)).self::hexToBin($hex),
        );
    }

    /**
     * @return string the hex-encoded payload, prefix bytes removed
     */
    public static function base58Decode(string $encoded, Prefix $prefix): string
    {
        $bytes    = $prefix->bytes();
        $expected = pack('C*', ...\array_slice($bytes, 1));

        try {
            $decoded = self::base58Check($bytes)->decode($encoded);
        } catch (\RuntimeException $exception) {
            throw new \InvalidArgumentException(\sprintf('Invalid Base58Check payload for the "%s" prefix: %s', $prefix->value, $exception->getMessage()), 0, $exception);
        }

        if (!str_starts_with($decoded, $expected)) {
            throw new \InvalidArgumentException(\sprintf('The payload does not carry the "%s" prefix.', $prefix->value));
        }

        return bin2hex(substr($decoded, \strlen($expected)));
    }

    public static function blake2b(string $input, int $length = 32): string
    {
        return sodium_crypto_generichash($input, '', $length);
    }

    /**
     * @throws \InvalidArgumentException when the value is not an even-length hex string
     */
    public static function hexToBin(string $hex): string
    {
        if (1 === \strlen($hex) % 2 || ('' !== $hex && !ctype_xdigit($hex))) {
            throw new \InvalidArgumentException(\sprintf('Invalid hex payload "%s".', $hex));
        }

        return pack('H*', $hex);
    }

    /**
     * @param list<int> $bytes
     */
    private static function base58Check(array $bytes): Base58
    {
        return new Base58([
            'characters' => Base58::BITCOIN,
            'check'      => true,
            'version'    => $bytes[0],
        ]);
    }
}
