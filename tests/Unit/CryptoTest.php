<?php

declare(strict_types=1);

namespace Pezos\Tests\Unit;

use Pezos\Crypto;
use Pezos\Prefix;
use PHPUnit\Framework\TestCase;

class CryptoTest extends TestCase
{
    public function testBase58Decoding(): void
    {
        self::assertSame(
            'b72cb1fef08993d8c53d7db31a6e9008c790569eba3710ee217a7f2aa6247e21',
            Crypto::base58Decode(
                'edpkv2ttLericWCYLjWsm1uXnWgUBjhTF8MFGLhyMawbjFW7v5Yvc3',
                Prefix::EDPK,
            ),
        );

        self::assertSame(
            '663be8c5c57ee773f1631266fe4a356e06cb4929',
            Crypto::base58Decode(
                'tz1UxbPFjP22Hmc4tz2cxEXUx3cz17W4L7ow',
                Prefix::TZ1,
            ),
        );
    }

    public function testBase58Encoding(): void
    {
        self::assertSame(
            'edpkv2ttLericWCYLjWsm1uXnWgUBjhTF8MFGLhyMawbjFW7v5Yvc3',
            Crypto::base58Encode(
                'b72cb1fef08993d8c53d7db31a6e9008c790569eba3710ee217a7f2aa6247e21',
                Prefix::EDPK,
            ),
        );

        self::assertSame(
            'tz1UxbPFjP22Hmc4tz2cxEXUx3cz17W4L7ow',
            Crypto::base58Encode(
                '663be8c5c57ee773f1631266fe4a356e06cb4929',
                Prefix::TZ1,
            ),
        );
    }

    public function testDecodingRejectsAMismatchedPrefix(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Crypto::base58Decode(
            'tz1UxbPFjP22Hmc4tz2cxEXUx3cz17W4L7ow',
            Prefix::EDPK,
        );
    }

    public function testEncodingRejectsInvalidHex(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Crypto::base58Encode('not-hex', Prefix::TZ1);
    }

    public function testBlake2b(): void
    {
        self::assertSame(
            '0e5751c026e543b2e8ab2eb06099daa1d1e5df47778f7787faab45cdf12fe3a8',
            bin2hex(Crypto::blake2b('')),
        );

        self::assertSame(20, \strlen(Crypto::blake2b('pezos', 20)));
    }
}
