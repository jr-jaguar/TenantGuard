<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\Model\Document;
use App\Domain\Rules\MaxDocumentSizeRule;
use PHPUnit\Framework\TestCase;

final class MaxDocumentSizeRuleTest extends TestCase
{
    public function testPassesWhenContentIsWithinLimit(): void
    {
        $rule = new MaxDocumentSizeRule(10);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'short'
        );

        self::assertSame([], $rule->validate($document));
    }

    public function testPassesWhenContentExactlyMatchesLimit(): void
    {
        $rule = new MaxDocumentSizeRule(5);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: '12345'
        );

        self::assertSame([], $rule->validate($document));
    }

    public function testFailsWhenContentExceedsLimit(): void
    {
        $rule = new MaxDocumentSizeRule(3);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content:'too long'
        );

        $errors = $rule->validate($document);

        self::assertCount(1, $errors);
        self::assertStringContainsString('exceeds maximum allowed size', $errors[0]);
    }

    public function testRejectsNonPositiveMaxSize(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new MaxDocumentSizeRule(0);
    }
}
