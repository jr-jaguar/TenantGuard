<?php

declare(strict_types=1);

namespace App\Domain\Rules;

use App\Domain\Model\Document;

interface ValidationRuleInterface
{
    /**
     * @param Document $document
     * @return list<string>
     */
    public function validate(Document $document): array;
}
