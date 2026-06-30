<?php

declare(strict_types=1);

namespace App\Domain\Model;

final readonly class ValidationResult
{
    /**
     * @param list<string> $errors
     */
    private function __construct(
        private bool $isValid,
        private array $errors,
    ) {
    }

    public static function success(): self
    {
        return new self(true, []);
    }

    /**
     * @param list<string> $errors
     */
    public static function failure(array $errors): self
    {
        if ($errors === []) {
            throw new \InvalidArgumentException('A failing ValidationResult must contain at least one error.');
        }

        return new self(false, $errors);
    }

    public function isValid(): bool
    {
        return $this->isValid;
    }

    /**
     * @return list<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
