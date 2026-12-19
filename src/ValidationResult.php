<?php

declare(strict_types=1);

namespace Pezos;

final readonly class ValidationResult
{
    private function __construct(public ?ValidationError $error)
    {
    }

    public static function valid(): self
    {
        return new self(null);
    }

    public static function invalid(ValidationError $error): self
    {
        return new self($error);
    }

    public function isValid(): bool
    {
        return null === $this->error;
    }
}
