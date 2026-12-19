<?php

declare(strict_types=1);

namespace Pezos\Tests\Unit;

use Pezos\ValidationError;
use Pezos\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    private Validator $validator;

    public function setUp(): void
    {
        $this->validator = new Validator();
    }

    #[DataProvider('provideAddresses')]
    public function testValidateAddress(
        string $address,
        bool $isValid,
        ?ValidationError $error = null,
    ): void {
        $result = $this->validator->validateAddress($address);

        self::assertSame($isValid, $result->isValid());
        self::assertSame($error, $result->error);
    }

    public static function provideAddresses(): \Generator
    {
        yield 'no prefix' => ['xx', false, ValidationError::NoPrefixMatched];

        yield 'bad checksum' => [
            'tz1RzPWnTVr6wWMWPkQWK62zrHFSPESjXJFX',
            false,
            ValidationError::InvalidChecksum,
        ];

        yield 'tz1' => ['tz1cXuba7T3qkxLVMuuYMsPpWtHeuQ6eqTck', true];
        yield 'tz2' => ['tz2R1mrvbqZJ8vFM7XCUqhkGLQmd4txxxPBV', true];
        yield 'tz3' => ['tz3d2apFVhgqXYheXnGjqfCe9mf8qj54sQb3', true];
    }

    #[DataProvider('providePubKeys')]
    public function testValidatePubKey(
        string $pubKey,
        bool $isValid,
        ?ValidationError $error = null,
    ): void {
        $result = $this->validator->validatePubKey($pubKey);

        self::assertSame($isValid, $result->isValid());
        self::assertSame($error, $result->error);
    }

    public static function providePubKeys(): \Generator
    {
        yield 'no prefix' => ['xx', false, ValidationError::NoPrefixMatched];

        yield 'bad checksum' => [
            'edpkvRHnehMGZP8SeaDsxArwvPA8nUizvwiHkCyRgaHYTd4qPHaq8h',
            false,
            ValidationError::InvalidChecksum,
        ];

        yield 'edpk' => ['edpktmV1Dfn6uYKhXZ5bA19KQ26yqGkY3iNgRHtfu6hk5NKJoyggNS', true];
        yield 'sppk' => ['sppk7cQY2iPnn4sSBQW9vGrsdpcegz9jGXo8BkNRSKRPntdxhzobmKK', true];
    }
}
