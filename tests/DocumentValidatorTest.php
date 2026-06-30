<?php

declare(strict_types=1);

namespace Tests;

use App\Application\DocumentValidator;
use App\Domain\Model\Document;
use App\Domain\Rules\MaxDocumentSizeRule;
use App\Domain\Rules\ProhibitedWordsRule;
use App\Domain\Rules\RequiredMetadataFieldsRule;
use App\Domain\Rules\ValidationRuleInterface;
use App\Infrastructure\Persistence\InMemoryTenantRuleRegistry;
use PHPUnit\Framework\TestCase;

final class DocumentValidatorTest extends TestCase
{
    public function testReturnsSuccessWhenAllRulesPass(): void
    {
        $registry = new InMemoryTenantRuleRegistry();
        $registry->registerRule(
            tenantId: 'tenant-a',
            rule: new MaxDocumentSizeRule(100)
        );
        $registry->registerRule(
            tenantId: 'tenant-a',
            rule: new RequiredMetadataFieldsRule(['author'])
        );

        $validator = new DocumentValidator($registry);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'ok content',
            metadata:['author' => 'Jane']
        );

        $result = $validator->validate($document);

        self::assertTrue($result->isValid());
        self::assertSame([], $result->getErrors());
    }

    public function testAggregatesErrorsFromMultipleFailingRules(): void
    {
        $registry = new InMemoryTenantRuleRegistry();
        $registry->registerRules(tenantId: 'tenant-a',
            rules: [
                new MaxDocumentSizeRule(5),
                new RequiredMetadataFieldsRule(['author']),
                new ProhibitedWordsRule(['banned']),
            ]);

        $validator = new DocumentValidator($registry);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'this is a banned word document',
        );

        $result = $validator->validate($document);

        self::assertFalse($result->isValid());
        self::assertCount(3, $result->getErrors());
    }

    public function testValidatorHandlesUnexpectedRuleExceptionsGracefully(): void
    {
        $registry = new InMemoryTenantRuleRegistry();

        $crashingRule = new class implements ValidationRuleInterface {
            public function validate(Document $document): array
            {
                throw new \RuntimeException('Unexpected database breakdown.');
            }
        };

        $registry->registerRule('tenant-a', $crashingRule);
        $validator = new DocumentValidator($registry);
        $document = new Document(
            id: 'id-1',
            tenantId: 'tenant-a',
            content: 'content',
        );

        $result = $validator->validate($document);

        self::assertFalse($result->isValid());
        self::assertCount(1, $result->getErrors());
        self::assertStringContainsString('crashed unexpectedly', $result->getErrors()[0]);
    }
}
