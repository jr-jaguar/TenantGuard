<?php

declare(strict_types=1);

namespace App\Domain\Rules;

use App\Domain\Model\Document;
use App\Domain\Rules\ValidationRuleInterface;

final readonly class RequiredMetadataFieldsRule implements ValidationRuleInterface
{
    /**
     * @param list<string> $requiredFields
     */
    public function __construct(private array $requiredFields)
    {
    }

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->requiredFields as $field) {
            if (!array_key_exists($field, $document->metadata)) {
                $errors[] = sprintf('Missing required metadata field "%s".', $field);
                continue;
            }

            $value = $document->metadata[$field];
            if ($value === null || $value === '') {
                $errors[] = sprintf('Required metadata field "%s" must not be empty.', $field);
            }
        }

        return $errors;
    }
}
