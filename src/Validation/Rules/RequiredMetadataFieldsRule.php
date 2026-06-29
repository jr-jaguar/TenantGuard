<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use App\Domain\Document;

readonly class RequiredMetadataFieldsRule implements ValidationRuleInterface
{
    /**
     * @param string[] $requiredFields
     */
    public function __construct(private array $requiredFields) {}

    public function validate(Document $document): ?string
    {
        $missingFields = [];
        foreach ($this->requiredFields as $field) {
            if (!array_key_exists($field, $document->metadata)) {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            return sprintf('Missing required metadata fields: %s.', implode(', ', $missingFields));
        }
        return null;
    }
}
