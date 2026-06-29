<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use App\Domain\Document;

readonly class ProhibitedWordsRule implements ValidationRuleInterface
{
    /**
     * @param string[] $prohibitedWords
     */
    public function __construct(private array $prohibitedWords) {}

    public function validate(Document $document): ?string
    {
        foreach ($this->prohibitedWords as $word) {
            if (mb_stripos($document->content, $word) !== false) {
                return sprintf('Document content contains prohibited word: "%s".', $word);
            }
        }
        return null;
    }
}
