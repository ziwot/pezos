<?php

declare(strict_types=1);

namespace Pezos;

final class Validator
{
    public function validateAddress(string $value): ValidationResult
    {
        return $this->validate($value, [Prefix::TZ1, Prefix::TZ2, Prefix::TZ3]);
    }

    public function validatePubKey(string $value): ValidationResult
    {
        return $this->validate($value, [Prefix::EDPK, Prefix::SPPK, Prefix::P2PK]);
    }

    /**
     * @param list<Prefix> $prefixes
     */
    private function validate(string $value, array $prefixes): ValidationResult
    {
        $prefix = $this->matchPrefix($value, $prefixes);

        if (null === $prefix) {
            return ValidationResult::invalid(ValidationError::NoPrefixMatched);
        }

        try {
            $decoded = Crypto::base58Decode($value, $prefix);
        } catch (\Exception) {
            return ValidationResult::invalid(ValidationError::InvalidChecksum);
        }

        $length = \strlen(Crypto::hexToBin($decoded));

        if (!\in_array($length, $prefix->payloadLengths(), true)) {
            return ValidationResult::invalid(ValidationError::InvalidLength);
        }

        return ValidationResult::valid();
    }

    /**
     * @param list<Prefix> $prefixes
     */
    private function matchPrefix(string $value, array $prefixes): ?Prefix
    {
        foreach ($prefixes as $prefix) {
            if (str_starts_with($value, $prefix->value)) {
                return $prefix;
            }
        }

        return null;
    }
}
