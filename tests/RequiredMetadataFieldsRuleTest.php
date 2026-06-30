<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\Model\Document;
use App\Domain\Rules\RequiredMetadataFieldsRule;
use PHPUnit\Framework\TestCase;

final class RequiredMetadataFieldsRuleTest extends TestCase
{
    public function testPassesWhenAllRequiredFieldsArePresentAndNonEmpty(): void
    {
        $rule = new RequiredMetadataFieldsRule(['author', 'category']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'content',
            metadata: [
                'author' => 'Jane',
                'category' => 'finance',
            ]
        );

        self::assertSame([], $rule->validate($document));
    }

    public function testFailsWhenFieldIsMissing(): void
    {
        $rule = new RequiredMetadataFieldsRule(['author', 'category']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'content',
            metadata: ['author' => 'Jane']
        );

        $errors = $rule->validate($document);

        self::assertCount(1, $errors);
        self::assertStringContainsString('category', $errors[0]);
    }

    public function testReportsEveryMissingFieldIndependently(): void
    {
        $rule = new RequiredMetadataFieldsRule(['author', 'category', 'language']);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'content',
            metadata: []
        );

        self::assertCount(3, $rule->validate($document));
    }
}
