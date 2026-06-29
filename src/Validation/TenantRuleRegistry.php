<?php

declare(strict_types=1);

namespace App\Validation;

use App\Validation\Rules\ValidationRuleInterface;

class TenantRuleRegistry
{
    /**
     * @var array<string, ValidationRuleInterface[]>
     */
    private array $registry = [];

    /**
     * @param string $tenantId
     * @param ValidationRuleInterface[] $rules
     */
    public function registerTenantRules(string $tenantId, array $rules): void
    {
        $this->registry[$tenantId] = $rules;
    }

    /**
     * @param string $tenantId
     * @return \Generator<int, ValidationRuleInterface>
     */
    public function getRulesForTenant(string $tenantId): \Generator
    {
        $rules = $this->registry[$tenantId] ?? [];

        foreach ($rules as $rule) {
            yield $rule;
        }
    }
}
