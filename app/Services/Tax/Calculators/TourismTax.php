<?php

namespace App\Services\Tax\Calculators;

use App\Services\Tax\Contracts\TaxCalculatorInterface;

class TourismTax implements TaxCalculatorInterface
{
    public function calculateTax(float $amount): float
    {
        return $amount * 0.05;
    }
}
