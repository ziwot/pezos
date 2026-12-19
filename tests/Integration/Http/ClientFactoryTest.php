<?php

declare(strict_types=1);

namespace Pezos\Tests\Integration\Shell;

use Pezos\Generated\Proto\Client as ProtoClient;
use Pezos\Generated\Proto\Model\ContextConstantsGetResponse200;
use Pezos\Generated\Shell\Client as ShellClient;
use Pezos\Generated\Shell\Model\ChainsChainIdIsBootstrappedGetResponse200;
use Pezos\Http\ClientFactory;
use PHPUnit\Framework\TestCase;

class ClientFactoryTest extends TestCase
{
    private ShellClient $shellClient;
    private ProtoClient $protoClient;

    public function setUp(): void
    {
        $nodeUrl = $_ENV['NODE_URL'] ?? '';
        if (!\is_string($nodeUrl) || '' === $nodeUrl) {
            self::markTestSkipped('NODE_URL is not set.');
        }

        $this->shellClient = ClientFactory::createShell($nodeUrl);
        $this->protoClient = ClientFactory::createProto(
            $nodeUrl,
            '/chains/main/blocks/head',
        );
    }

    public function testBoostrapped(): void
    {
        $response = $this->shellClient->getChainsByChainIdIsBootstrapped(
            'main',
        );

        self::assertInstanceOf(
            ChainsChainIdIsBootstrappedGetResponse200::class,
            $response,
        );
        self::assertTrue($response->bootstrapped);
        self::assertSame('synced', $response->syncState);
    }

    public function testConstants(): void
    {
        $response = $this->protoClient->getContextConstant();

        self::assertInstanceOf(
            ContextConstantsGetResponse200::class,
            $response,
        );
    }

    public function testContractBalance(): void
    {
        $response = $this->protoClient->getContextContractsByContractIdBalance('tz1VSUr8wwNhLAzempoch5d6hLRiTh8Cjcjb');

        self::assertIsNumeric($response);
        self::assertGreaterThanOrEqual(0, (int) $response);
    }
}
