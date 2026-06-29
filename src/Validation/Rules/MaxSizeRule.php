<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use App\Domain\Document;

readonly class MaxSizeRule implements ValidationRuleInterface
{
    public function __construct(private int $maxBytes) {}

    public function validate(Document $document): ?string
    {
        $size = mb_strlen($document->content, '8bit');
        if ($size > $this->maxBytes) {
            return sprintf('Document size (%d bytes) exceeds maximum allowed size of %d bytes.', $size, $this->maxBytes);
        }
        return null;
    }
}
