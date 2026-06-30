<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\Model\Document;
use App\Domain\Rules\ProhibitedWordsRule;
use PHPUnit\Framework\TestCase;

final class ProhibitedWordsRuleTest extends TestCase
{
    public function testPassesWhenNoProhibitedWordPresent(): void
    {
        $rule = new ProhibitedWordsRule(['secret', 'classified']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'This is a public memo.'
        );

        self::assertSame([], $rule->validate($document));
    }

    public function testFailsWhenProhibitedWordIsPresent(): void
    {
        $rule = new ProhibitedWordsRule(['secret']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'This document is secret.'
        );

        $errors = $rule->validate($document);

        self::assertCount(1, $errors);
        self::assertStringContainsString('secret', $errors[0]);
    }

    public function testMatchIsCaseInsensitive(): void
    {
        $rule = new ProhibitedWordsRule(['secret']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'This is SECRET information.'
        );

        self::assertNotEmpty($rule->validate($document));
    }

    public function testDoesNotMatchSubstringsWithinLargerWords(): void
    {
        $rule = new ProhibitedWordsRule(['class']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'This is a classic example.'
        );

        self::assertSame([], $rule->validate($document));
    }
}
