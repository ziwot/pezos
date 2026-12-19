<?php

declare(strict_types=1);

namespace Pezos;

enum Prefix: string
{
    case TZ1 = 'tz1';
    case TZ2 = 'tz2';
    case TZ3 = 'tz3';

    case EDPK = 'edpk';
    case SPPK = 'sppk';
    case P2PK = 'p2pk';

    case EDSK = 'edsk';
    case SPSK = 'spsk';
    case P2SK = 'p2sk';

    case EDSIG = 'edsig';
    case SPSIG = 'spsig';
    case P2SIG = 'p2sig';

    /**
     * Tezos prefix bytes: the first one is the Base58Check version byte.
     *
     * @return list<int>
     */
    public function bytes(): array
    {
        return match ($this) {
            self::TZ1   => [6, 161, 159],
            self::TZ2   => [6, 161, 161],
            self::TZ3   => [6, 161, 164],
            self::EDPK  => [13, 15, 37, 217],
            self::SPPK  => [3, 254, 226, 86],
            self::P2PK  => [3, 178, 139, 127],
            self::EDSK  => [43, 246, 78, 7],
            self::SPSK  => [17, 162, 224, 201],
            self::P2SK  => [16, 225, 242, 198],
            self::EDSIG => [9, 245, 205, 134, 18],
            self::SPSIG => [13, 115, 101, 19, 63],
            self::P2SIG => [54, 240, 60, 205],
        };
    }

    /**
     * Accepted payload lengths, in bytes.
     *
     * An `edsk` is either a 32-byte seed or a 64-byte secret key.
     *
     * @return list<int>
     */
    public function payloadLengths(): array
    {
        return match ($this) {
            self::TZ1, self::TZ2, self::TZ3       => [20],
            self::EDPK                            => [32],
            self::SPPK, self::P2PK                => [33],
            self::EDSK                            => [32, 64],
            self::SPSK, self::P2SK                => [32],
            self::EDSIG, self::SPSIG, self::P2SIG => [64],
        };
    }
}
