<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Domain\Document;
use App\Validation\DocumentValidator;
use App\Validation\Rules\MaxSizeRule;
use App\Validation\Rules\RequiredMetadataFieldsRule;
use App\Validation\Rules\ProhibitedWordsRule;
use App\Validation\Rules\ValidationRuleInterface;

class DocumentValidatorTest extends TestCase
{
    private DocumentValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new DocumentValidator();
    }

    public function testValidationPassesWhenNoRulesApplied(): void
    {
        $document = new Document('1', 'tenant_1', 'Content', []);
        $result = $this->validator->validate($document, []);
        $this->assertTrue($result->isValid);
    }

    public function testMaxSizeRuleFailsWhenContentIsTooLong(): void
    {
        $document = new Document('1', 'tenant_1', '123456', []);
        $result = $this->validator->validate($document, [new MaxSizeRule(5)]);
        $this->assertFalse($result->isValid);
        $this->assertStringContainsString('exceeds maximum allowed size', $result->errors[0]);
    }

    public function testRequiredMetadataFieldsRuleFailsWhenFieldsMissing(): void
    {
        $document = new Document('1', 'tenant_1', 'Content', ['author' => 'Alex']);
        $result = $this->validator->validate($document, [new RequiredMetadataFieldsRule(['author', 'geo'])]);
        $this->assertFalse($result->isValid);
        $this->assertStringContainsString('Missing required metadata fields: geo', $result->errors[0]);
    }

    /**
     * @dataProvider prohibitedWordsProvider
     */
    public function testProhibitedWordsRuleLogic(string $content, array $words, bool $expectedValid): void
    {
        $document = new Document('test_id', 'tenant_1', $content, []);
        $rule = new ProhibitedWordsRule($words);

        $result = $this->validator->validate($document, [$rule]);

        $this->assertSame($expectedValid, $result->isValid);
    }

    public static function prohibitedWordsProvider(): array
    {
        return [
            'clean content' => ['This is a completely safe text', ['malware', 'crypto'], true],
            'contains bad word' => ['This text contains crypto references', ['crypto'], false],
            'case insensitive check' => ['CRyPtO tokens here', ['crypto'], false],
        ];
    }

    public function testValidatorHandlesUnexpectedRuleExceptionsGracefully(): void
    {
        $document = new Document('1', 'tenant_1', 'Content', []);

        $brokenRule = new class implements ValidationRuleInterface {
            public function validate(Document $document): ?string {
                throw new \RuntimeException('Unexpected database or network crash');
            }
        };

        $result = $this->validator->validate($document, [$brokenRule]);

        $this->assertFalse($result->isValid);
        $this->assertStringContainsString('failed with unexpected error', $result->errors[0]);
    }
}
