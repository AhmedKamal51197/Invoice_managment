<?php

namespace App\Services\Tax;

class TaxService
{
    protected array $taxCalculators;
    public function __construct(iterable $taxCalculators)
    {
        $this->taxCalculators = $taxCalculators;
    }

    public function calculateTax(float $amount): float
    {
        $tax = 0;
        foreach ($this->taxCalculators as $taxCalculator) {
            $tax += $taxCalculator->calculateTax($amount);
        }
        return $tax;
    }
}
