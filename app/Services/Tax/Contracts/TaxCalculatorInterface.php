<?php

namespace App\Services\Tax\Contracts;

interface TaxCalculatorInterface
{
    public function calculateTax(float $amount): float;
}