<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Rules\ValidationRuleInterface;

interface TenantRuleRegistryInterface
{
    /**
     * @return iterable<ValidationRuleInterface>
     */
    public function getRulesForTenant(string $tenantId): iterable;
}
