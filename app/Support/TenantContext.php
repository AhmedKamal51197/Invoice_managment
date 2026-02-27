<?php

namespace App\Support;

class TenantContext
{
    public function __construct(
        public readonly int $tenantId
    ) {}
}