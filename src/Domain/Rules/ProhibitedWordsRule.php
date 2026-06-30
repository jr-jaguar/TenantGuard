<?php

declare(strict_types=1);

namespace App\Domain\Rules;

use App\Domain\Model\Document;
use App\Domain\Rules\ValidationRuleInterface;

final readonly class ProhibitedWordsRule implements ValidationRuleInterface
{
    /** @var list<string> */
    private array $prohibitedWords;

    /**
     * @param list<string> $prohibitedWords
     */
    public function __construct(array $prohibitedWords)
    {
        $this->prohibitedWords = array_values(array_unique(array_map(
            static fn (string $word): string => mb_strtolower(trim($word)),
            $prohibitedWords
        )));
    }

    public function validate(Document $document): array
    {
        $haystack = mb_strtolower($document->content);
        $found = [];

        foreach ($this->prohibitedWords as $word) {
            if ($word === '') {
                continue;
            }

            $pattern = '/\b' . preg_quote($word, '/') . '\b/u';
            if (preg_match($pattern, $haystack) === 1) {
                $found[] = $word;
            }
        }

        if ($found === []) {
            return [];
        }

        return [
            sprintf('Document content contains prohibited word(s): %s.', implode(', ', $found)),
        ];
    }
}
