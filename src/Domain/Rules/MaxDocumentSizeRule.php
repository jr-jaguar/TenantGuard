<?php

declare(strict_types=1);

namespace App\Domain\Rules;

use App\Domain\Model\Document;
use App\Domain\Rules\ValidationRuleInterface;

final readonly class MaxDocumentSizeRule implements ValidationRuleInterface
{
    public function __construct(private int $maxSizeInBytes)
    {
        if ($maxSizeInBytes <= 0) {
            throw new \InvalidArgumentException('maxSizeInBytes must be a positive integer.');
        }
    }

    public function validate(Document $document): array
    {
        $actualSize = $document->sizeInBytes();

        if ($actualSize > $this->maxSizeInBytes) {
            return [
                sprintf(
                    'Document exceeds maximum allowed size of %d bytes (actual: %d bytes).',
                    $this->maxSizeInBytes,
                    $actualSize
                ),
            ];
        }

        return [];
    }
}
