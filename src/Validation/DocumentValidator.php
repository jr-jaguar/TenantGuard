<?php

declare(strict_types=1);

namespace App\Validation;

use App\Domain\Document;
use App\Validation\Rules\ValidationRuleInterface;

class DocumentValidator
{
    /**
     * @param Document $document
     * @param iterable<ValidationRuleInterface> $rules
     * @return ValidationResult
     */
    public function validate(Document $document, iterable $rules): ValidationResult
    {
        $errors = [];

        foreach ($rules as $rule) {
            try {
                $error = $rule->validate($document);
                if ($error !== null) {
                    $errors[] = $error;
                }
            } catch (\Throwable $e) {
                $errors[] = sprintf('Rule [%s] failed with unexpected error: %s', $rule::class, $e->getMessage());
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }
}
