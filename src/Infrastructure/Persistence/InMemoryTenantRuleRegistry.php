<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Rules\ValidationRuleInterface;
use App\Infrastructure\Persistence\TenantRuleRegistryInterface;

final class InMemoryTenantRuleRegistry implements TenantRuleRegistryInterface
{
    /** @var array<string, list<ValidationRuleInterface>> */
    private array $rulesByTenant = [];

    public function registerRule(string $tenantId, ValidationRuleInterface $rule): void
    {
        $this->rulesByTenant[$tenantId][] = $rule;
    }

    public function registerRules(string $tenantId, array $rules): void
    {
        foreach ($rules as $rule) {
            $this->registerRule($tenantId, $rule);
        }
    }

    /**
     * @return \Generator<int, ValidationRuleInterface>
     */
    public function getRulesForTenant(string $tenantId): \Generator
    {
        $rules = $this->rulesByTenant[$tenantId] ?? [];
        foreach ($rules as $rule) {
            yield $rule;
        }
    }
}
