<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Application\DocumentValidator;
use App\Domain\Model\Document;
use App\Domain\Rules\MaxDocumentSizeRule;
use App\Domain\Rules\ProhibitedWordsRule;
use App\Domain\Rules\RequiredMetadataFieldsRule;
use App\Domain\Rules\ValidationRuleInterface;
use App\Infrastructure\Persistence\InMemoryTenantRuleRegistry;

$registry = new InMemoryTenantRuleRegistry();
$registry->registerRules(
    tenantId: 'tenant-acme',
    rules: [
        new MaxDocumentSizeRule(50),
        new RequiredMetadataFieldsRule(['author', 'category'])
    ]
);

$brokenRule = new class implements ValidationRuleInterface {
    public function validate(Document $document): array
    {
        throw new \RuntimeException("Critical infrastructure error inside custom tenant rule.");
    }
};
$registry->registerRules(
    tenantId: 'tenant-globex',
    rules: [
        new ProhibitedWordsRule(['secret']),
        $brokenRule
    ]
);

$validator = new DocumentValidator($registry);

echo "--- Integration Demo ---\n\n";

$doc1 = new Document(
    id: 'doc-1',
    tenantId: 'tenant-acme',
    content: 'Clean content.',
    metadata: ['author' => 'Alex', 'category' => 'tech']
);
$res1 = $validator->validate($doc1);
echo "doc-1: " . ($res1->isValid() ? "VALID" : "INVALID") . "\n";

$doc2 = new Document(
    id: 'doc-2',
    tenantId: 'tenant-acme',
    content: str_repeat('x', 100),
    metadata: []
);
$res2 = $validator->validate($doc2);
echo "doc-2: INVALID\n";
foreach ($res2->getErrors() as $err) {
    echo "  - {$err}\n";
}

$doc3 = new Document(
    id: 'doc-3',
    tenantId: 'tenant-globex',
    content: 'This is a secret message.'
);
$res3 = $validator->validate($doc3);
echo "doc-3: PIPELINE SURVIVED (Fault Tolerance):\n";
foreach ($res3->getErrors() as $err) {
    echo "  - {$err}\n";
}
