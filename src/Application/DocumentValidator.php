<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Model\Document;
use App\Domain\Model\ValidationResult;
use App\Infrastructure\Persistence\TenantRuleRegistryInterface;

final readonly class DocumentValidator
{
    public function __construct(private TenantRuleRegistryInterface $registry)
    {
    }

    public function validate(Document $document): ValidationResult
    {
        $rules = $this->registry->getRulesForTenant($document->tenantId);
        $errors = [];

        foreach ($rules as $rule) {
            try {
                foreach ($rule->validate($document) as $error) {
                    $errors[] = $error;
                }
            } catch (\Throwable $e) {
                $errors[] = sprintf(
                    'Rule "%s" crashed unexpectedly. Internal details logged.',
                    $rule::class
                );
            }
        }

        return $errors === [] ? ValidationResult::success() : ValidationResult::failure($errors);
    }
}
