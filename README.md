# exercises-fondamentaux-tests

[![CI](https://github.com/jdevelop-io/exercises-fondamentaux-tests/actions/workflows/ci.yml/badge.svg)](https://github.com/jdevelop-io/exercises-fondamentaux-tests/actions/workflows/ci.yml)

Starter code pour les ateliers de la formation **JDevelop : Les fondamentaux des tests automatisés**.

## À quoi ça sert

Ce repo contient le code de départ des 3 ateliers pratiques de la formation. Tu le clones au début de chaque session et tu codes dans ton IDE habituel. Le formateur te guide, les tests que tu écris dans ton atelier restent sur ta machine.

## Prérequis

- PHP 8.2 ou supérieur
- [Composer 2](https://getcomposer.org/)
- Un IDE PHP (PHPStorm, VSCode avec PHP Intelephense, ou équivalent)

Vérifie ta version de PHP :

    php --version

Si tu es en dessous de 8.2, mets à jour avant la formation.

## Installation

Clone le repo et installe les dépendances de développement :

    git clone https://github.com/jdevelop-io/exercises-fondamentaux-tests.git
    cd exercises-fondamentaux-tests
    composer install

Vérifie que PHPUnit est bien installé :

    ./vendor/bin/phpunit --version

Tu dois voir quelque chose comme `PHPUnit 10.5.x`.

## Les 3 ateliers

### Session 1 : atelier `s1-calculator`

Objectif : écrire tes tout premiers tests PHPUnit sur une classe `Calculator` simple. Focus sur l'anatomie Arrange / Act / Assert et le nommage explicite des méthodes de test.

Fichiers :
- `s1-calculator/src/Calculator.php` : la classe à tester
- `s1-calculator/tests/CalculatorTest.php` : ton terrain de jeu

Lancer les tests de cet atelier uniquement :

    ./vendor/bin/phpunit --testsuite s1-calculator

### Session 2 : atelier `s2-review-tests`

Objectif : identifier des anti-patterns dans 3 tests existants volontairement pourris, puis les réécrire proprement. Apprentissage par contraste entre mauvais et bon tests.

Fichiers :
- `s2-review-tests/src/UserService.php` : code de production, propre
- `s2-review-tests/src/User.php` : value object
- `s2-review-tests/tests/UserServiceTest.php` : 3 tests pourris à réécrire

Lancer les tests de cet atelier uniquement :

    ./vendor/bin/phpunit --testsuite s2-review-tests

### Session 3 : atelier `s3-refactor-testable`

Objectif : refactorer une classe `OrderProcessor` qui fonctionne mais qui est impossible à tester sans acrobaties. Introduction à la dependency injection par le constructeur.

Fichiers :
- `s3-refactor-testable/src/OrderProcessor.php` : le code non testable à refactorer
- `s3-refactor-testable/src/Order.php`, `Receipt.php` : value objects, déjà propres
- `s3-refactor-testable/src/DatabaseConnection.php` : fake en mémoire déjà fourni, pas besoin de le toucher
- `s3-refactor-testable/tests/OrderProcessorTest.php` : ton terrain de jeu après refactoring

Lancer les tests de cet atelier uniquement :

    ./vendor/bin/phpunit --testsuite s3-refactor-testable

## Lancer tous les tests

    ./vendor/bin/phpunit

## Solutions de référence

Si tu veux comparer ton travail à une solution de référence après ton atelier, consulte les branches dédiées :

- `solutions/s1` : solution Calculator avec 6 tests
- `solutions/s2` : UserServiceTest réécrit proprement avec 7 tests
- `solutions/s3` : OrderProcessor refactoré avec DI, fakes, et 5 tests

Exemple :

    git fetch origin
    git checkout solutions/s1
    ./vendor/bin/phpunit --testsuite s1-calculator

Reviens sur `main` pour retrouver le starter :

    git checkout main

**Joue le jeu** : essaie d'écrire la solution toi-même avant de regarder la branche.

## Licence

MIT. Voir [LICENSE](./LICENSE).

Ce repo fait partie de la formation **JDevelop : Les fondamentaux des tests automatisés**. Plus d'infos sur [jdevelop.io](https://jdevelop.io).
