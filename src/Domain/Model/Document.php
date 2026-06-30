<?php

declare(strict_types=1);

namespace App\Domain\Model;

/**
 * @psalm-immutable
 */
readonly class Document
{
    /**
     * @param string $id
     * @param string $tenantId
     * @param string $content
     * @param array<string, string|int|bool> $metadata
     */
    public function __construct(
        public string $id,
        public string $tenantId,
        public string $content,
        public array $metadata = [],
    ) {}

    public function sizeInBytes(): int
    {
        return strlen($this->content);
    }
}
