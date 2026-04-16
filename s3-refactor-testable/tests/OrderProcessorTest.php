<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Atelier 3 : refactore OrderProcessor pour le rendre testable via
 * dependency injection, puis écris 4 à 5 tests qui vérifient :
 *
 *   1. Le Receipt retourné contient les bonnes informations
 *   2. L'admin est bien notifié par email
 *   3. Le numéro de commande est basé sur le Clock injecté
 *   4. Le log est bien écrit
 *   5. Un cas d'erreur ou un comportement limite
 *
 * Indice : commence par extraire les interfaces Clock, Mailer, Logger.
 * Crée des implémentations fake en mémoire dans tests/Doubles/,
 * puis injecte les dépendances dans le constructeur d'OrderProcessor.
 *
 * Consulte la branche `solutions/s3` si tu veux voir une solution de
 * référence après ton atelier.
 */
final class OrderProcessorTest extends TestCase
{
    #[Test]
    public function placeholder_a_remplacer_apres_refactoring(): void
    {
        $this->markTestSkipped('Atelier 3 : refactore OrderProcessor puis écris tes tests ici.');
    }
}
