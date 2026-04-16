<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S1Calculator;

use InvalidArgumentException;

final class Calculator
{
    public function add(int $a, int $b): int
    {
        return $a + $b;
    }

    public function subtract(int $a, int $b): int
    {
        return $a - $b;
    }

    public function multiply(int $a, int $b): int
    {
        return $a * $b;
    }

    public function divide(int $a, int $b): float
    {
        if ($b === 0) {
            throw new InvalidArgumentException('Division par zéro interdite.');
        }

        return $a / $b;
    }
}
