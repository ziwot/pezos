<?php

declare(strict_types=1);

namespace Pezos\Tests\Unit\Keys;

use Pezos\Keys\PubKey;
use Pezos\Tests\Unit\DataProvider\Ed25519;
use Pezos\Tests\Unit\DataProvider\Models\Account;
use Pezos\Tests\Unit\DataProvider\Models\Signature;
use Pezos\Tests\Unit\DataProvider\Secp256K1;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PubKeyTest extends TestCase
{
    public static function accountsProviderEd25519(): \Generator
    {
        yield 'alice' => [new Account(...Ed25519::ALICE)];
        yield 'bob' => [new Account(...Ed25519::BOB)];
    }

    public static function accountsProviderSecp256K1(): \Generator
    {
        yield 'alice' => [new Account(...Secp256K1::ALICE)];
        yield 'bob' => [new Account(...Secp256K1::BOB)];
    }

    public static function signaturesProviderEd25519(): \Generator
    {
        yield 'alice signature' => [
            new Signature(
                new Account(...Ed25519::ALICE),
                // tezos-client hash data '"Hello"' of type string
                '05010000000548656c6c6f',
                // tezos-client sign bytes '0x05010000000548656c6c6f' for alice
                'edsigtxHb4HCsgf3zLLcTx4Rj23Y3CSJf8jaRXwoVHZJgSsMhzFoxKtinx2TT5FgYKprLVQ9nq8o93MCpmxaTuRB7igT9b6nZyf',
            ),
        ];

        yield 'alice signature, other message' => [
            new Signature(
                new Account(...Ed25519::ALICE),
                '050100000003706f6f',
                'edsigtxHb4HCsgf3zLLcTx4Rj23Y3CSJf8jaRXwoVHZJgSsMhzFoxKtinx2TT5FgYKprLVQ9nq8o93MCpmxaTuRB7igT9b6nZyf',
                false,
            ),
        ];
    }

    public static function signaturesProviderSecp256K1(): \Generator
    {
        yield 'alice signature' => [
            new Signature(
                new Account(...Secp256K1::ALICE),
                // tezos-client hash data '"Hello"' of type string
                '05010000000548656c6c6f',
                // tezos-client sign bytes '0x05010000000548656c6c6f' for alice
                'spsig1f6UAm9sYiqBqvYpNzvD4WpPgesWjDfz35BKGuJsBZydtRVXXi9trhnq4vYCaKsb4ELsqZuSoJqdnKpWmjFiJ1gMgPEbhN',
            ),
        ];
    }

    #[DataProvider('accountsProviderEd25519')]
    public function testEd25519PubKey(Account $account): void
    {
        $pubKey = PubKey::fromBase58($account->publicKey);

        self::assertSame($account->publicKey, $pubKey->getPublicKey());
        self::assertSame($account->publicKeyHash, $pubKey->getAddress());
    }

    #[DataProvider('accountsProviderSecp256K1')]
    public function testSecp256K1PubKey(Account $account): void
    {
        $pubKey = PubKey::fromBase58($account->publicKey);

        self::assertSame($account->publicKey, $pubKey->getPublicKey());
        self::assertSame($account->publicKeyHash, $pubKey->getAddress());
    }

    #[DataProvider('signaturesProviderEd25519')]
    public function testEd25519VerifySignature(Signature $signature): void
    {
        $key = PubKey::fromBase58($signature->account->publicKey);

        self::assertSame(
            $signature->valid,
            $key->verifySignature($signature->signature, $signature->message),
        );
    }

    #[DataProvider('signaturesProviderSecp256K1')]
    public function testSecp256K1VerifySignature(Signature $signature): void
    {
        $key = PubKey::fromBase58($signature->account->publicKey);

        self::assertSame(
            $signature->valid,
            $key->verifySignature($signature->signature, $signature->message),
        );
    }

    public function testUnsupportedPrefixIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        PubKey::fromBase58(Ed25519::ALICE[2]);
    }
}
