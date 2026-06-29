<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use App\Domain\Document;

interface ValidationRuleInterface
{
    /**
     * @param Document $document
     * @return string|null
     */
    public function validate(Document $document): ?string;
}
