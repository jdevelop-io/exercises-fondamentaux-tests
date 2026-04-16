<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S1Calculator\Tests;

use JDevelop\Exercises\S1Calculator\Calculator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Atelier 1 : écris 3 tests sur la classe Calculator.
 *
 * Couvre au minimum :
 *   1. Un cas nominal, par exemple `add(2, 3)` retourne `5`.
 *   2. Un cas limite, par exemple `multiply(0, n)` retourne toujours `0`.
 *   3. Un cas d'erreur, par exemple `divide(n, 0)` lève une InvalidArgumentException.
 *
 * Utilise l'attribut PHPUnit 10 `#[Test]` au dessus de chaque méthode.
 * Nomme tes méthodes de façon explicite, par exemple :
 *   test_add_returns_the_sum_of_two_positive_integers
 */
final class CalculatorTest extends TestCase
{
    #[Test]
    public function placeholder_a_remplacer_par_un_vrai_test(): void
    {
        $this->markTestSkipped('Atelier 1 : remplace ce placeholder par tes 3 tests.');
    }
}
