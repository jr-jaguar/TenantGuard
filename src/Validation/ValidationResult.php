<?php

declare(strict_types=1);

namespace App\Validation;

/**
 * @psalm-immutable
 */
readonly class ValidationResult
{
    /**
     * @param bool $isValid
     * @param string[] $errors
     */
    public function __construct(
        public bool $isValid,
        public array $errors = []
    ) {}
}
