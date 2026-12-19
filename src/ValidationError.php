<?php

declare(strict_types=1);

namespace Pezos;

enum ValidationError: string
{
    case NoPrefixMatched = 'No Prefix Matched';
    case InvalidChecksum = 'Invalid Checksum';
    case InvalidLength   = 'Invalid Length';
}
