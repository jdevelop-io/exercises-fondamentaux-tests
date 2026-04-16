<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S1Calculator\Tests;

use InvalidArgumentException;
use JDevelop\Exercises\S1Calculator\Calculator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    #[Test]
    public function test_add_returns_the_sum_of_two_positive_integers(): void
    {
        $result = $this->calculator->add(2, 3);

        $this->assertSame(5, $result);
    }

    #[Test]
    public function test_add_handles_negative_numbers(): void
    {
        $result = $this->calculator->add(-4, 1);

        $this->assertSame(-3, $result);
    }

    #[Test]
    public function test_subtract_returns_the_difference(): void
    {
        $result = $this->calculator->subtract(10, 4);

        $this->assertSame(6, $result);
    }

    #[Test]
    public function test_multiply_any_number_by_zero_returns_zero(): void
    {
        $result = $this->calculator->multiply(42, 0);

        $this->assertSame(0, $result);
    }

    #[Test]
    public function test_divide_returns_a_float_quotient(): void
    {
        $result = $this->calculator->divide(10, 4);

        $this->assertSame(2.5, $result);
    }

    #[Test]
    public function test_divide_by_zero_throws_invalid_argument_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->divide(5, 0);
    }
}
