<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Domain\Document;
use App\Validation\DocumentValidator;
use App\Validation\TenantRuleRegistry;
use App\Validation\Rules\MaxSizeRule;
use App\Validation\Rules\RequiredMetadataFieldsRule;
use App\Validation\Rules\ProhibitedWordsRule;

$validator = new DocumentValidator();
$registry = new TenantRuleRegistry();

$registry->registerTenantRules('tenant_alpha', [
    new MaxSizeRule(100),
    new RequiredMetadataFieldsRule(['author', 'category']),
]);

$registry->registerTenantRules('tenant_beta', [
    new ProhibitedWordsRule(['crypto', 'spam']),
    new MaxSizeRule(50),
]);

$docValid = new Document(
    id: 'doc_001',
    tenantId: 'tenant_alpha',
    content: 'Hello World! This is a clean document text.',
    metadata: ['author' => 'John Doe', 'category' => 'Tech']
);

$docInvalid = new Document(
    id: 'doc_002',
    tenantId: 'tenant_beta',
    content: 'Earn quick money with crypto schemes! This content is way too long for beta rules.',
    metadata: []
);

foreach ([$docValid, $docInvalid] as $doc) {
    echo "=== Validating Document ID: {$doc->id} for Tenant: {$doc->tenantId} ===\n";
    $rules = $registry->getRulesForTenant($doc->tenantId);
    $result = $validator->validate($doc, $rules);

    if ($result->isValid) {
        echo "Result: PASS\n";
    } else {
        echo "Result: FAIL\n";
        echo "Errors:\n";
        foreach ($result->errors as $error) {
            echo "  - $error\n";
        }
    }
    echo "\n";
}
