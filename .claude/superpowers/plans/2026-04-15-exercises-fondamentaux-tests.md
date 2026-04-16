# Exercises Repo (Plan C) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a public GitHub repo `jdevelop-io/exercises-fondamentaux-tests` containing PHP 8.2 + PHPUnit 10 starter code for the 3 ateliers of the JDevelop "Fondamentaux des tests automatisés" formation, with separate `solutions/s1`, `solutions/s2`, `solutions/s3` branches holding the reference solutions.

**Architecture:** Single Composer project with PSR-4 autoload split across 3 atelier folders (`s1-calculator/`, `s2-review-tests/`, `s3-refactor-testable/`). Each atelier has its own `src/` and `tests/` directories. Branch `main` holds the starter code that stagiaires clone; 3 `solutions/*` branches hold the correct reference implementations. MIT license, public repo. CI uses GitHub Actions to run `composer validate`, `php -l` on every branch, and `phpunit` only on `solutions/*` branches (main contains intentionally-bad tests).

**Tech Stack:** PHP 8.2+ (system has 8.5, constrained via `composer.json`), Composer 2, PHPUnit 10.5+, GitHub Actions, gh CLI, MIT license.

**Spec reference:** `.claude/superpowers/specs/2026-04-15-exercises-fondamentaux-tests-design.md`

**Working directory:** `~/Development/Contributions/exercises-fondamentaux-tests/`

**Style constraints:**
- No em-dashes (`—`) or en-dashes (`–`) in any generated content (prose, comments, commits). Use `:`, `,`, `.`, `(...)` instead. The PHP arrow operator `->` is NOT a dash and is always allowed.
- Commit format: gitmoji + conventional commit (e.g. `:sparkles: feat(s1): add Calculator starter`).
- No `Co-Authored-By: Claude` or any AI mention in commit messages.
- French for all user-facing content (README, comments guides). English allowed for technical identifiers (class names, method names, file names).
- Never hand-edit composer.json's `require`/`require-dev`. Use `composer require`, `composer remove`, `composer update` CLI. Editing other fields (`autoload`, `name`, `scripts`) is fine.

---

## File structure after this plan

```
exercises-fondamentaux-tests/
├── .claude/superpowers/
│   ├── specs/2026-04-15-exercises-fondamentaux-tests-design.md  [EXISTS]
│   └── plans/2026-04-15-exercises-fondamentaux-tests.md         [EXISTS - this file]
├── .github/
│   └── workflows/
│       └── ci.yml                                  [CREATE Task 7]
├── .gitignore                                      [CREATE Task 1]
├── LICENSE                                         [CREATE Task 1]
├── README.md                                       [CREATE Task 1 stub, Task 6 full]
├── composer.json                                   [GENERATE Task 2 via composer init]
├── composer.lock                                   [IGNORED, never committed]
├── phpunit.xml                                     [CREATE Task 2]
├── s1-calculator/
│   ├── src/
│   │   └── Calculator.php                          [CREATE Task 3]
│   └── tests/
│       └── CalculatorTest.php                      [CREATE Task 3 stub]
├── s2-review-tests/
│   ├── src/
│   │   ├── User.php                                [CREATE Task 4]
│   │   └── UserService.php                         [CREATE Task 4]
│   └── tests/
│       └── UserServiceTest.php                     [CREATE Task 4 with bad tests]
└── s3-refactor-testable/
    ├── src/
    │   ├── DatabaseConnection.php                  [CREATE Task 5]
    │   ├── Order.php                               [CREATE Task 5]
    │   ├── OrderProcessor.php                      [CREATE Task 5 non-testable]
    │   └── Receipt.php                             [CREATE Task 5]
    └── tests/
        └── OrderProcessorTest.php                  [CREATE Task 5 skeleton]
```

Files created on `solutions/s1` (Task 9):
- `s1-calculator/tests/CalculatorTest.php` (replaced with 6 tests)

Files created on `solutions/s2` (Task 10):
- `s2-review-tests/tests/UserServiceTest.php` (replaced with 7 clean tests)

Files created on `solutions/s3` (Task 11):
- `s3-refactor-testable/src/Clock.php` (interface)
- `s3-refactor-testable/src/Mailer.php` (interface)
- `s3-refactor-testable/src/Logger.php` (interface)
- `s3-refactor-testable/src/SystemClock.php` (production impl)
- `s3-refactor-testable/src/NativeMailer.php` (production impl)
- `s3-refactor-testable/src/FileLogger.php` (production impl)
- `s3-refactor-testable/src/OrderProcessor.php` (modified with DI constructor)
- `s3-refactor-testable/tests/Doubles/FakeClock.php`
- `s3-refactor-testable/tests/Doubles/InMemoryMailer.php`
- `s3-refactor-testable/tests/Doubles/InMemoryLogger.php`
- `s3-refactor-testable/tests/OrderProcessorTest.php` (replaced with 5 tests)

---

## Phase 1 : Repo bootstrap

### Task 1: Initialize the repository with LICENSE, .gitignore, README stub

**Files:**
- Create: `LICENSE`
- Create: `.gitignore`
- Create: `README.md`

The working directory `~/Development/Contributions/exercises-fondamentaux-tests/` already exists (created during brainstorming to hold the spec). It contains the `.claude/` folder but no git history yet.

- [ ] **Step 1: Verify the working directory exists and contains the spec**

```bash
cd ~/Development/Contributions/exercises-fondamentaux-tests
ls -la .claude/superpowers/specs/
```

Expected: the file `2026-04-15-exercises-fondamentaux-tests-design.md` is listed.

- [ ] **Step 2: Initialize git with `main` as default branch**

```bash
git init -b main
```

Expected: `Initialized empty Git repository`. No error.

- [ ] **Step 3: Create `LICENSE` with MIT license text**

```
MIT License

Copyright (c) 2026 Jean-Denis VIDOT / JDevelop

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

- [ ] **Step 4: Create `.gitignore`**

```
/vendor/
/.phpunit.cache/
/.phpunit.result.cache
composer.lock
.idea/
.vscode/
.DS_Store
*.log
```

- [ ] **Step 5: Create `README.md` stub (will be expanded in Task 6)**

```markdown
# exercises-fondamentaux-tests

Starter code pour les ateliers de la formation JDevelop : « Les fondamentaux des tests automatisés ».

Documentation complète à venir.
```

- [ ] **Step 6: Stage and commit**

```bash
git add LICENSE .gitignore README.md .claude/superpowers/specs/2026-04-15-exercises-fondamentaux-tests-design.md .claude/superpowers/plans/2026-04-15-exercises-fondamentaux-tests.md
git commit -m ":tada: chore: initialize exercises repo"
```

Expected: commit created on `main`. `git log --oneline` shows one commit.

- [ ] **Step 7: Verify**

```bash
git status
git log --oneline
```

Expected: clean tree, 1 commit with the initialization message.

---

### Task 2: Bootstrap Composer and PHPUnit

**Files:**
- Create: `composer.json` (via `composer init`)
- Modify: `composer.json` (manual edit for autoload only, not dependencies)
- Create: `phpunit.xml`

- [ ] **Step 1: Run `composer init` with the project metadata and PHPUnit devDep**

```bash
cd ~/Development/Contributions/exercises-fondamentaux-tests
composer init --no-interaction \
  --name="jdevelop-io/exercises-fondamentaux-tests" \
  --description="Starter code pour les ateliers de la formation JDevelop : Les fondamentaux des tests automatisés." \
  --type=project \
  --license=MIT \
  --require-dev="phpunit/phpunit:^10.5"
```

Expected: creates `composer.json`, downloads `phpunit/phpunit ^10.5` and its dependencies, creates `vendor/` directory, creates `composer.lock`. No error. Composer announces something like `Generating autoload files` and `No security vulnerability advisories found`.

- [ ] **Step 2: Add the `php` platform requirement via CLI**

Composer init does not let us pin the PHP version directly, so use `composer require` with a platform package. Since `php` is a platform package and not a real dep, we add it manually to the `require` section via CLI.

```bash
composer config platform.php 8.2.0
composer config require.php "^8.2"
```

Expected: `composer.json` now has both a `config.platform.php` entry and a `require.php` entry.

- [ ] **Step 3: Add the PSR-4 autoload configuration for the 3 ateliers**

Use `composer config` to add autoload entries (this is NOT editing dependencies, so it follows the CLAUDE.md rule).

```bash
composer config autoload.psr-4.JDevelop\\\\Exercises\\\\S1Calculator\\\\ s1-calculator/src/
composer config autoload.psr-4.JDevelop\\\\Exercises\\\\S2ReviewTests\\\\ s2-review-tests/src/
composer config autoload.psr-4.JDevelop\\\\Exercises\\\\S3RefactorTestable\\\\ s3-refactor-testable/src/
```

Note: each backslash must be escaped 4 times (twice for the shell, twice for PHP namespace separator) when passing via `composer config`.

Expected: composer.json now has an `autoload.psr-4` block with 3 entries.

- [ ] **Step 4: Add the PSR-4 autoload-dev configuration**

```bash
composer config autoload-dev.psr-4.JDevelop\\\\Exercises\\\\S1Calculator\\\\Tests\\\\ s1-calculator/tests/
composer config autoload-dev.psr-4.JDevelop\\\\Exercises\\\\S2ReviewTests\\\\Tests\\\\ s2-review-tests/tests/
composer config autoload-dev.psr-4.JDevelop\\\\Exercises\\\\S3RefactorTestable\\\\Tests\\\\ s3-refactor-testable/tests/
```

Expected: composer.json now has an `autoload-dev.psr-4` block with 3 entries.

- [ ] **Step 5: Regenerate the autoloader after the config changes**

```bash
composer dump-autoload
```

Expected: `Generating autoload files`. No warning about missing directories (the dirs don't exist yet, but composer tolerates that).

- [ ] **Step 6: Verify the final `composer.json`**

```bash
cat composer.json
```

Expected output (approximate, order of keys may vary):

```json
{
    "name": "jdevelop-io/exercises-fondamentaux-tests",
    "description": "Starter code pour les ateliers de la formation JDevelop : Les fondamentaux des tests automatisés.",
    "type": "project",
    "license": "MIT",
    "require": {
        "php": "^8.2"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.5"
    },
    "autoload": {
        "psr-4": {
            "JDevelop\\Exercises\\S1Calculator\\": "s1-calculator/src/",
            "JDevelop\\Exercises\\S2ReviewTests\\": "s2-review-tests/src/",
            "JDevelop\\Exercises\\S3RefactorTestable\\": "s3-refactor-testable/src/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "JDevelop\\Exercises\\S1Calculator\\Tests\\": "s1-calculator/tests/",
            "JDevelop\\Exercises\\S2ReviewTests\\Tests\\": "s2-review-tests/tests/",
            "JDevelop\\Exercises\\S3RefactorTestable\\Tests\\": "s3-refactor-testable/tests/"
        }
    },
    "config": {
        "platform": {
            "php": "8.2.0"
        }
    }
}
```

If any block is missing or wrong, re-run the corresponding `composer config` command.

- [ ] **Step 7: Create `phpunit.xml`**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         cacheDirectory=".phpunit.cache"
         failOnRisky="false"
         failOnWarning="false">
    <testsuites>
        <testsuite name="s1-calculator">
            <directory>s1-calculator/tests</directory>
        </testsuite>
        <testsuite name="s2-review-tests">
            <directory>s2-review-tests/tests</directory>
        </testsuite>
        <testsuite name="s3-refactor-testable">
            <directory>s3-refactor-testable/tests</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

- [ ] **Step 8: Verify PHPUnit runs without crashing (no tests yet, so it should report empty suites)**

```bash
./vendor/bin/phpunit --list-suites
```

Expected output: 3 suites listed (`s1-calculator`, `s2-review-tests`, `s3-refactor-testable`). No error.

- [ ] **Step 9: Commit**

```bash
git add composer.json phpunit.xml
git commit -m ":wrench: chore: add composer.json and phpunit.xml"
```

Expected: commit lands cleanly. `vendor/` and `composer.lock` are ignored.

---

## Phase 2 : Atelier starter code

### Task 3: Atelier 1, Calculator starter

**Files:**
- Create: `s1-calculator/src/Calculator.php`
- Create: `s1-calculator/tests/CalculatorTest.php`

- [ ] **Step 1: Create directory structure**

```bash
mkdir -p s1-calculator/src s1-calculator/tests
```

- [ ] **Step 2: Create `s1-calculator/src/Calculator.php`**

```php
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
```

- [ ] **Step 3: Create `s1-calculator/tests/CalculatorTest.php` (empty skeleton with guide)**

```php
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
```

- [ ] **Step 4: Regenerate the autoloader**

```bash
composer dump-autoload
```

Expected: no warning.

- [ ] **Step 5: Run phpunit to verify the suite is recognized and the placeholder is skipped**

```bash
./vendor/bin/phpunit --testsuite s1-calculator
```

Expected output: `OK, but some tests were skipped!` with 1 skipped test. Exit code 0.

- [ ] **Step 6: Commit**

```bash
git add s1-calculator/
git commit -m ":sparkles: feat(s1): add Calculator starter code"
```

---

### Task 4: Atelier 2, UserService with poorly-written tests

**Files:**
- Create: `s2-review-tests/src/User.php`
- Create: `s2-review-tests/src/UserService.php`
- Create: `s2-review-tests/tests/UserServiceTest.php`

- [ ] **Step 1: Create directory structure**

```bash
mkdir -p s2-review-tests/src s2-review-tests/tests
```

- [ ] **Step 2: Create `s2-review-tests/src/User.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S2ReviewTests;

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public bool $active = true,
    ) {
    }
}
```

Note: `$active` is NOT readonly because `UserService::deactivate()` mutates it.

- [ ] **Step 3: Create `s2-review-tests/src/UserService.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S2ReviewTests;

final class UserService
{
    /** @var array<int, User> */
    private array $users = [];

    private int $nextId = 1;

    public function create(string $name, string $email): User
    {
        $user = new User(
            id: $this->nextId++,
            name: $name,
            email: $email,
            active: true,
        );

        $this->users[$user->id] = $user;

        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->users as $user) {
            if ($user->email === $email) {
                return $user;
            }
        }

        return null;
    }

    public function deactivate(int $id): void
    {
        if (!isset($this->users[$id])) {
            return;
        }

        $this->users[$id]->active = false;
    }

    public function countActive(): int
    {
        $count = 0;
        foreach ($this->users as $user) {
            if ($user->active) {
                $count++;
            }
        }

        return $count;
    }
}
```

- [ ] **Step 4: Create `s2-review-tests/tests/UserServiceTest.php` with 3 intentionally-bad tests**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S2ReviewTests\Tests;

use JDevelop\Exercises\S2ReviewTests\UserService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Atelier 2 : ces 3 tests passent mais sont volontairement pourris.
 * Identifie les anti-patterns et réécris les tests proprement.
 *
 * Anti-pattern 1 (testIt) : nom vague, teste plusieurs comportements
 * dans un seul test, impossible à diagnostiquer quand ça casse.
 *
 * Anti-pattern 2 (testCreate) : assertion fragile (teste un détail
 * d'implémentation au lieu du comportement attendu), nom qui ne
 * dit pas ce qui est vérifié.
 *
 * Anti-pattern 3 (testUserFlow) : setup gigantesque, variables opaques,
 * plusieurs assertions sur des comportements différents, long à lire.
 */
final class UserServiceTest extends TestCase
{
    private UserService $service;

    protected function setUp(): void
    {
        $this->service = new UserService();
    }

    #[Test]
    public function testIt(): void
    {
        $user1 = $this->service->create('Alice', 'alice@example.com');
        $user2 = $this->service->create('Bob', 'bob@example.com');

        $found = $this->service->findByEmail('alice@example.com');
        $this->assertNotNull($found);
        $this->assertEquals($user1->id, $found->id);

        $this->service->deactivate($user2->id);
        $this->assertEquals(1, $this->service->countActive());

        $this->service->create('Charlie', 'charlie@example.com');
        $this->assertEquals(2, $this->service->countActive());
    }

    #[Test]
    public function testCreate(): void
    {
        $user = $this->service->create('Dave', 'dave@example.com');

        $this->assertTrue($user->id > 0);
    }

    #[Test]
    public function testUserFlow(): void
    {
        $u1 = $this->service->create('U1', 'u1@x.com');
        $u2 = $this->service->create('U2', 'u2@x.com');
        $u3 = $this->service->create('U3', 'u3@x.com');
        $u4 = $this->service->create('U4', 'u4@x.com');
        $u5 = $this->service->create('U5', 'u5@x.com');

        $this->assertEquals(5, $this->service->countActive());

        $this->service->deactivate($u1->id);
        $this->service->deactivate($u2->id);

        $this->assertEquals(3, $this->service->countActive());

        $found = $this->service->findByEmail('u3@x.com');
        $this->assertEquals($u3->id, $found->id);
        $this->assertEquals('U3', $found->name);
        $this->assertTrue($found->active);

        $this->service->deactivate($u3->id);
        $found2 = $this->service->findByEmail('u3@x.com');
        $this->assertFalse($found2->active);

        $this->assertEquals(2, $this->service->countActive());

        // Les variables $u4 et $u5 ne servent à rien, c'est volontaire
        // pour illustrer le setup fourre-tout.
        $this->assertNotNull($u4);
        $this->assertNotNull($u5);
    }
}
```

- [ ] **Step 5: Regenerate the autoloader**

```bash
composer dump-autoload
```

- [ ] **Step 6: Run phpunit on the s2 suite to verify the 3 bad tests PASS**

```bash
./vendor/bin/phpunit --testsuite s2-review-tests
```

Expected output: `OK (3 tests, N assertions)`. Exit code 0.

If any test fails, the bad tests were written incorrectly. Re-check the test bodies match the state transitions of UserService.

- [ ] **Step 7: Commit**

```bash
git add s2-review-tests/
git commit -m ":sparkles: feat(s2): add UserService with poorly-written tests"
```

---

### Task 5: Atelier 3, OrderProcessor non-testable starter

**Files:**
- Create: `s3-refactor-testable/src/Order.php`
- Create: `s3-refactor-testable/src/Receipt.php`
- Create: `s3-refactor-testable/src/DatabaseConnection.php`
- Create: `s3-refactor-testable/src/OrderProcessor.php`
- Create: `s3-refactor-testable/tests/OrderProcessorTest.php`

- [ ] **Step 1: Create directory structure**

```bash
mkdir -p s3-refactor-testable/src s3-refactor-testable/tests
```

- [ ] **Step 2: Create `s3-refactor-testable/src/Order.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class Order
{
    public function __construct(
        public readonly string $customerEmail,
        public readonly float $amount,
        public readonly string $description,
    ) {
    }
}
```

- [ ] **Step 3: Create `s3-refactor-testable/src/Receipt.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class Receipt
{
    public function __construct(
        public readonly string $orderNumber,
        public readonly float $total,
        public readonly int $timestamp,
    ) {
    }
}
```

- [ ] **Step 4: Create `s3-refactor-testable/src/DatabaseConnection.php` (stub in-memory, volontairement couplé)**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class DatabaseConnection
{
    /** @var array<string, mixed> */
    private array $records = [];

    public function save(string $key, mixed $value): void
    {
        $this->records[$key] = $value;
    }

    public function find(string $key): mixed
    {
        return $this->records[$key] ?? null;
    }
}
```

- [ ] **Step 5: Create `s3-refactor-testable/src/OrderProcessor.php` with 4 testability anti-patterns**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

/**
 * Atelier 3 : ce code fonctionne mais il est impossible à tester
 * sans acrobaties (monkey-patching, mocks globaux, fichiers réels).
 *
 * Ta mission : refactorer cette classe pour la rendre testable
 * en injectant ses dépendances via le constructeur.
 *
 * Anti-patterns présents :
 *
 *   1. Dépendance hard-codée : `new DatabaseConnection()` dans le
 *      constructeur. Impossible de la remplacer par un fake en test.
 *
 *   2. Dépendance implicite au temps : `time()` est appelé deux fois,
 *      ce qui rend les assertions sur le numéro de commande fragiles
 *      et dépendantes du moment d'exécution.
 *
 *   3. Effet de bord caché : `mail()` est appelé globalement. Impossible
 *      à vérifier en test sans intercepter la fonction globale.
 *
 *   4. I/O directe : `file_put_contents` écrit dans un fichier réel
 *      sur le système. Dépendance au système de fichiers, parasite
 *      les autres tests, laisse des traces.
 */
final class OrderProcessor
{
    private DatabaseConnection $database;

    public function __construct()
    {
        $this->database = new DatabaseConnection();
    }

    public function process(Order $order): Receipt
    {
        $timestamp = time();
        $orderNumber = 'ORD-' . $timestamp;

        $receipt = new Receipt(
            orderNumber: $orderNumber,
            total: $order->amount,
            timestamp: $timestamp,
        );

        $this->database->save($orderNumber, $receipt);

        mail(
            'admin@example.com',
            'Nouvelle commande : ' . $orderNumber,
            'Montant : ' . $order->amount,
        );

        file_put_contents(
            '/tmp/orders.log',
            sprintf("[%s] Commande %s traitée : %.2f\n", date('c'), $orderNumber, $order->amount),
            FILE_APPEND,
        );

        return $receipt;
    }
}
```

- [ ] **Step 6: Create `s3-refactor-testable/tests/OrderProcessorTest.php` (skeleton with guide)**

```php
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
```

- [ ] **Step 7: Regenerate the autoloader**

```bash
composer dump-autoload
```

- [ ] **Step 8: Verify PHP syntax of all created files**

```bash
find s3-refactor-testable -name "*.php" -exec php -l {} \;
```

Expected: `No syntax errors detected` for each file.

- [ ] **Step 9: Run the full phpunit suite to verify nothing is broken globally**

```bash
./vendor/bin/phpunit
```

Expected output summary:
- s1-calculator : 1 skipped
- s2-review-tests : 3 passing
- s3-refactor-testable : 1 skipped

Total : `Tests: 4, Assertions: N, Skipped: 2`. Exit code 0 (skipped is not a failure).

- [ ] **Step 10: Commit**

```bash
git add s3-refactor-testable/
git commit -m ":sparkles: feat(s3): add OrderProcessor non-testable starter"
```

---

## Phase 3 : Documentation and CI

### Task 6: Full README for participants

**Files:**
- Modify: `README.md`

- [ ] **Step 1: Replace the stub `README.md` with the full participant-oriented README**

```markdown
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
- `s3-refactor-testable/src/Order.php`, `Receipt.php`, `DatabaseConnection.php` : classes de support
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
```

- [ ] **Step 2: Verify no em-dash or en-dash was introduced**

```bash
grep -n "—\|–" README.md && echo "FOUND DASHES" || echo "clean"
```

Expected: `clean`.

- [ ] **Step 3: Commit**

```bash
git add README.md
git commit -m ":memo: docs: write full README for participants"
```

---

### Task 7: GitHub Actions CI workflow

**Files:**
- Create: `.github/workflows/ci.yml`

- [ ] **Step 1: Create directory**

```bash
mkdir -p .github/workflows
```

- [ ] **Step 2: Create `.github/workflows/ci.yml`**

```yaml
name: CI

on:
  push:
    branches:
      - main
      - 'solutions/**'
  pull_request:
    branches:
      - main
      - 'solutions/**'

jobs:
  lint-php:
    name: Lint PHP
    runs-on: ubuntu-latest
    steps:
      - name: Checkout
        uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          tools: composer:v2
          coverage: none

      - name: Validate composer.json
        run: composer validate --strict

      - name: Check PHP syntax
        run: |
          set -e
          find . -type f -name "*.php" -not -path "./vendor/*" -print0 | xargs -0 -n1 php -l

  test-solutions:
    name: Run PHPUnit (solutions branches only)
    runs-on: ubuntu-latest
    if: startsWith(github.ref, 'refs/heads/solutions/') || startsWith(github.head_ref, 'solutions/')
    steps:
      - name: Checkout
        uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          tools: composer:v2
          coverage: none

      - name: Install dependencies
        run: composer install --no-progress --prefer-dist

      - name: Run PHPUnit
        run: ./vendor/bin/phpunit

  matrix-check:
    name: PHP compatibility (${{ matrix.php }})
    runs-on: ubuntu-latest
    if: startsWith(github.ref, 'refs/heads/solutions/') || startsWith(github.head_ref, 'solutions/')
    strategy:
      fail-fast: false
      matrix:
        php: ['8.2', '8.3']
    steps:
      - name: Checkout
        uses: actions/checkout@v4

      - name: Setup PHP ${{ matrix.php }}
        uses: shivammathur/setup-php@v2
        with:
          php-version: ${{ matrix.php }}
          tools: composer:v2
          coverage: none

      - name: Install dependencies
        run: composer install --no-progress --prefer-dist

      - name: Run PHPUnit
        run: ./vendor/bin/phpunit
```

- [ ] **Step 3: Validate YAML syntax locally (basic check)**

```bash
python3 -c "import yaml; yaml.safe_load(open('.github/workflows/ci.yml'))" && echo "YAML OK"
```

Expected: `YAML OK`.

If python3 yaml is not available, use:

```bash
cat .github/workflows/ci.yml | head -1
```

Just to confirm the file exists.

- [ ] **Step 4: Commit**

```bash
git add .github/workflows/ci.yml
git commit -m ":construction_worker: ci: add GitHub Actions workflow"
```

---

## Phase 4 : Publish to GitHub

### Task 8: Create the public GitHub repo and push main

**Files:** None (remote operation).

- [ ] **Step 1: Verify `gh` is authenticated and the `jdevelop-io` org is accessible**

```bash
gh auth status
gh api /user/orgs --jq '.[].login' | grep jdevelop-io
```

Expected: `jdevelop-io` appears in the output.

- [ ] **Step 2: Create the public repo and push `main`**

```bash
cd ~/Development/Contributions/exercises-fondamentaux-tests
gh repo create jdevelop-io/exercises-fondamentaux-tests \
  --public \
  --description "Starter code pour la formation JDevelop : Les fondamentaux des tests automatisés." \
  --source=. \
  --remote=origin \
  --push
```

Expected: repo created, origin remote set to SSH, `main` pushed. No error.

If push fails because the SSH agent is not unlocked, run `ssh-add` then retry just the push:

```bash
git push -u origin main
```

- [ ] **Step 3: Verify the repo exists on GitHub**

```bash
gh repo view jdevelop-io/exercises-fondamentaux-tests --json url,visibility,description
```

Expected output: `{"url": "https://github.com/jdevelop-io/exercises-fondamentaux-tests", "visibility": "PUBLIC", "description": "..."}`.

- [ ] **Step 4: Verify the CI triggered on the initial push and the `lint-php` job passes**

```bash
gh run list --limit 1
```

Wait about 30 to 60 seconds, then:

```bash
gh run view --log --log-failed 2>/dev/null || gh run list --limit 1
```

Expected: the most recent workflow run has `lint-php` in status `completed success`. The `test-solutions` and `matrix-check` jobs are skipped on `main` (by design).

If `lint-php` fails, read the log and fix the reported issue.

- [ ] **Step 5: No commit (this task only publishes what already exists).**

---

## Phase 5 : Solutions branches

### Task 9: `solutions/s1` branch with Calculator reference tests

**Files:**
- Modify: `s1-calculator/tests/CalculatorTest.php` (replace the stub with 6 tests)

- [ ] **Step 1: Ensure you are on `main` with a clean tree, then create the branch**

```bash
git checkout main
git status
git checkout -b solutions/s1
```

Expected: `Switched to a new branch 'solutions/s1'`.

- [ ] **Step 2: Overwrite `s1-calculator/tests/CalculatorTest.php` with the reference solution**

```php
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
```

- [ ] **Step 3: Run phpunit to verify all 6 tests pass**

```bash
./vendor/bin/phpunit --testsuite s1-calculator
```

Expected output: `OK (6 tests, 6 assertions)`. Exit code 0.

- [ ] **Step 4: Commit and push**

```bash
git add s1-calculator/tests/CalculatorTest.php
git commit -m ":white_check_mark: test(s1): add solution tests for Calculator"
git push -u origin solutions/s1
```

Expected: branch pushed, CI triggers on the remote.

- [ ] **Step 5: Verify CI runs green on the solutions/s1 branch**

Wait 30 to 60 seconds, then:

```bash
gh run list --branch solutions/s1 --limit 1
```

Expected: status `completed success`. If it fails, read the log and fix.

---

### Task 10: `solutions/s2` branch with UserService tests rewritten

**Files:**
- Modify: `s2-review-tests/tests/UserServiceTest.php` (replace the 3 bad tests with 7 clean tests)

- [ ] **Step 1: Create the branch from `main` (not from `solutions/s1`)**

```bash
git checkout main
git checkout -b solutions/s2
```

- [ ] **Step 2: Overwrite `s2-review-tests/tests/UserServiceTest.php` with the reference solution**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S2ReviewTests\Tests;

use JDevelop\Exercises\S2ReviewTests\UserService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UserServiceTest extends TestCase
{
    private UserService $service;

    protected function setUp(): void
    {
        $this->service = new UserService();
    }

    #[Test]
    public function test_create_returns_a_user_with_the_given_name_and_email(): void
    {
        $user = $this->service->create('Alice', 'alice@example.com');

        $this->assertSame('Alice', $user->name);
        $this->assertSame('alice@example.com', $user->email);
    }

    #[Test]
    public function test_create_marks_the_user_as_active_by_default(): void
    {
        $user = $this->service->create('Bob', 'bob@example.com');

        $this->assertTrue($user->active);
    }

    #[Test]
    public function test_find_by_email_returns_the_user_when_it_exists(): void
    {
        $created = $this->service->create('Carol', 'carol@example.com');

        $found = $this->service->findByEmail('carol@example.com');

        $this->assertNotNull($found);
        $this->assertSame($created->id, $found->id);
    }

    #[Test]
    public function test_find_by_email_returns_null_when_the_user_does_not_exist(): void
    {
        $found = $this->service->findByEmail('nobody@example.com');

        $this->assertNull($found);
    }

    #[Test]
    public function test_deactivate_marks_the_user_as_inactive(): void
    {
        $user = $this->service->create('Dave', 'dave@example.com');

        $this->service->deactivate($user->id);

        $found = $this->service->findByEmail('dave@example.com');
        $this->assertNotNull($found);
        $this->assertFalse($found->active);
    }

    #[Test]
    public function test_count_active_excludes_deactivated_users(): void
    {
        $alice = $this->service->create('Alice', 'alice@example.com');
        $this->service->create('Bob', 'bob@example.com');
        $this->service->deactivate($alice->id);

        $this->assertSame(1, $this->service->countActive());
    }

    #[Test]
    public function test_count_active_is_zero_when_no_users_exist(): void
    {
        $this->assertSame(0, $this->service->countActive());
    }
}
```

- [ ] **Step 3: Run phpunit on the s2 suite**

```bash
./vendor/bin/phpunit --testsuite s2-review-tests
```

Expected output: `OK (7 tests, N assertions)`. Exit code 0.

- [ ] **Step 4: Commit and push**

```bash
git add s2-review-tests/tests/UserServiceTest.php
git commit -m ":recycle: test(s2): rewrite tests with correct patterns"
git push -u origin solutions/s2
```

- [ ] **Step 5: Verify CI**

```bash
gh run list --branch solutions/s2 --limit 1
```

Expected: `completed success` after 30 to 60 seconds.

---

### Task 11: `solutions/s3` branch with OrderProcessor refactored for DI

**Files:**
- Create: `s3-refactor-testable/src/Clock.php`
- Create: `s3-refactor-testable/src/Mailer.php`
- Create: `s3-refactor-testable/src/Logger.php`
- Create: `s3-refactor-testable/src/SystemClock.php`
- Create: `s3-refactor-testable/src/NativeMailer.php`
- Create: `s3-refactor-testable/src/FileLogger.php`
- Modify: `s3-refactor-testable/src/OrderProcessor.php`
- Create: `s3-refactor-testable/tests/Doubles/FakeClock.php`
- Create: `s3-refactor-testable/tests/Doubles/InMemoryMailer.php`
- Create: `s3-refactor-testable/tests/Doubles/InMemoryLogger.php`
- Modify: `s3-refactor-testable/tests/OrderProcessorTest.php`

This task is the biggest single commit. Do it step by step, do not try to make everything at once.

- [ ] **Step 1: Create the branch from `main`**

```bash
git checkout main
git checkout -b solutions/s3
```

- [ ] **Step 2: Create `s3-refactor-testable/src/Clock.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Clock
{
    public function now(): int;
}
```

- [ ] **Step 3: Create `s3-refactor-testable/src/Mailer.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Mailer
{
    public function send(string $to, string $subject, string $body): void;
}
```

- [ ] **Step 4: Create `s3-refactor-testable/src/Logger.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Logger
{
    public function log(string $message): void;
}
```

- [ ] **Step 5: Create `s3-refactor-testable/src/SystemClock.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class SystemClock implements Clock
{
    public function now(): int
    {
        return time();
    }
}
```

- [ ] **Step 6: Create `s3-refactor-testable/src/NativeMailer.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class NativeMailer implements Mailer
{
    public function send(string $to, string $subject, string $body): void
    {
        mail($to, $subject, $body);
    }
}
```

- [ ] **Step 7: Create `s3-refactor-testable/src/FileLogger.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class FileLogger implements Logger
{
    public function __construct(private readonly string $path)
    {
    }

    public function log(string $message): void
    {
        file_put_contents($this->path, $message . "\n", FILE_APPEND);
    }
}
```

- [ ] **Step 8: Replace `s3-refactor-testable/src/OrderProcessor.php` with the refactored version**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class OrderProcessor
{
    public function __construct(
        private readonly DatabaseConnection $database,
        private readonly Clock $clock,
        private readonly Mailer $mailer,
        private readonly Logger $logger,
    ) {
    }

    public function process(Order $order): Receipt
    {
        $timestamp = $this->clock->now();
        $orderNumber = 'ORD-' . $timestamp;

        $receipt = new Receipt(
            orderNumber: $orderNumber,
            total: $order->amount,
            timestamp: $timestamp,
        );

        $this->database->save($orderNumber, $receipt);

        $this->mailer->send(
            'admin@example.com',
            'Nouvelle commande : ' . $orderNumber,
            'Montant : ' . $order->amount,
        );

        $this->logger->log(sprintf(
            'Commande %s traitée : %.2f',
            $orderNumber,
            $order->amount,
        ));

        return $receipt;
    }
}
```

- [ ] **Step 9: Create `s3-refactor-testable/tests/Doubles/` directory**

```bash
mkdir -p s3-refactor-testable/tests/Doubles
```

- [ ] **Step 10: Create `s3-refactor-testable/tests/Doubles/FakeClock.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests\Doubles;

use JDevelop\Exercises\S3RefactorTestable\Clock;

final class FakeClock implements Clock
{
    public function __construct(private int $time)
    {
    }

    public function now(): int
    {
        return $this->time;
    }
}
```

- [ ] **Step 11: Create `s3-refactor-testable/tests/Doubles/InMemoryMailer.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests\Doubles;

use JDevelop\Exercises\S3RefactorTestable\Mailer;

final class InMemoryMailer implements Mailer
{
    /** @var array<int, array{to: string, subject: string, body: string}> */
    public array $sent = [];

    public function send(string $to, string $subject, string $body): void
    {
        $this->sent[] = [
            'to' => $to,
            'subject' => $subject,
            'body' => $body,
        ];
    }
}
```

- [ ] **Step 12: Create `s3-refactor-testable/tests/Doubles/InMemoryLogger.php`**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests\Doubles;

use JDevelop\Exercises\S3RefactorTestable\Logger;

final class InMemoryLogger implements Logger
{
    /** @var array<int, string> */
    public array $messages = [];

    public function log(string $message): void
    {
        $this->messages[] = $message;
    }
}
```

- [ ] **Step 13: Replace `s3-refactor-testable/tests/OrderProcessorTest.php` with 5 real tests**

```php
<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests;

use JDevelop\Exercises\S3RefactorTestable\DatabaseConnection;
use JDevelop\Exercises\S3RefactorTestable\Order;
use JDevelop\Exercises\S3RefactorTestable\OrderProcessor;
use JDevelop\Exercises\S3RefactorTestable\Receipt;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\FakeClock;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\InMemoryLogger;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\InMemoryMailer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class OrderProcessorTest extends TestCase
{
    private DatabaseConnection $database;
    private FakeClock $clock;
    private InMemoryMailer $mailer;
    private InMemoryLogger $logger;
    private OrderProcessor $processor;

    protected function setUp(): void
    {
        $this->database = new DatabaseConnection();
        $this->clock = new FakeClock(1_700_000_000);
        $this->mailer = new InMemoryMailer();
        $this->logger = new InMemoryLogger();
        $this->processor = new OrderProcessor(
            database: $this->database,
            clock: $this->clock,
            mailer: $this->mailer,
            logger: $this->logger,
        );
    }

    #[Test]
    public function test_process_returns_a_receipt_with_the_expected_fields(): void
    {
        $order = new Order(
            customerEmail: 'alice@example.com',
            amount: 99.99,
            description: 'Une babiole',
        );

        $receipt = $this->processor->process($order);

        $this->assertInstanceOf(Receipt::class, $receipt);
        $this->assertSame('ORD-1700000000', $receipt->orderNumber);
        $this->assertSame(99.99, $receipt->total);
        $this->assertSame(1_700_000_000, $receipt->timestamp);
    }

    #[Test]
    public function test_process_notifies_the_admin_by_email(): void
    {
        $order = new Order(
            customerEmail: 'bob@example.com',
            amount: 42.0,
            description: 'Un truc',
        );

        $this->processor->process($order);

        $this->assertCount(1, $this->mailer->sent);
        $this->assertSame('admin@example.com', $this->mailer->sent[0]['to']);
        $this->assertStringContainsString('Nouvelle commande', $this->mailer->sent[0]['subject']);
    }

    #[Test]
    public function test_process_generates_order_number_from_injected_clock(): void
    {
        $customClock = new FakeClock(1_800_000_000);
        $customProcessor = new OrderProcessor(
            database: $this->database,
            clock: $customClock,
            mailer: $this->mailer,
            logger: $this->logger,
        );

        $order = new Order('x@example.com', 10.0, 'Test');
        $receipt = $customProcessor->process($order);

        $this->assertSame('ORD-1800000000', $receipt->orderNumber);
    }

    #[Test]
    public function test_process_writes_a_log_entry(): void
    {
        $order = new Order(
            customerEmail: 'carol@example.com',
            amount: 15.5,
            description: 'Autre chose',
        );

        $this->processor->process($order);

        $this->assertCount(1, $this->logger->messages);
        $this->assertStringContainsString('ORD-1700000000', $this->logger->messages[0]);
        $this->assertStringContainsString('15.50', $this->logger->messages[0]);
    }

    #[Test]
    public function test_process_saves_the_receipt_in_the_database(): void
    {
        $order = new Order(
            customerEmail: 'dave@example.com',
            amount: 200.0,
            description: 'Gros achat',
        );

        $receipt = $this->processor->process($order);

        $stored = $this->database->find($receipt->orderNumber);
        $this->assertSame($receipt, $stored);
    }
}
```

- [ ] **Step 14: The `tests/Doubles/` directory is outside the existing PSR-4 autoload-dev mapping. Add it via `composer config`**

```bash
composer config autoload-dev.psr-4.JDevelop\\\\Exercises\\\\S3RefactorTestable\\\\Tests\\\\Doubles\\\\ s3-refactor-testable/tests/Doubles/
```

Expected: composer.json gets an additional autoload-dev entry for the Doubles namespace. Because the parent `JDevelop\\Exercises\\S3RefactorTestable\\Tests\\` is already mapped to `s3-refactor-testable/tests/`, Composer's autoloader should actually resolve `Doubles\FakeClock` to `s3-refactor-testable/tests/Doubles/FakeClock.php` automatically via the parent mapping. If that is the case, this step is technically unnecessary but adding the explicit entry is harmless and avoids surprises.

- [ ] **Step 15: Regenerate the autoloader**

```bash
composer dump-autoload
```

- [ ] **Step 16: Run phpunit on the s3 suite**

```bash
./vendor/bin/phpunit --testsuite s3-refactor-testable
```

Expected output: `OK (5 tests, N assertions)`. Exit code 0.

If tests fail:
- Assertion errors usually mean the test setup does not match the OrderProcessor behavior. Re-read Step 8 and Step 13 carefully.
- Class not found usually means the autoloader was not regenerated or the namespace is wrong. Re-run `composer dump-autoload`.

- [ ] **Step 17: Also run the full phpunit to make sure nothing else is broken on this branch**

```bash
./vendor/bin/phpunit
```

Expected output summary:
- s1-calculator : 1 skipped (still the starter)
- s2-review-tests : 3 passing (still the bad tests)
- s3-refactor-testable : 5 passing

Note: the solutions/s3 branch only fixes s3. The other ateliers stay in their starter state on this branch. That is intentional: each solutions branch is additive on a single atelier.

- [ ] **Step 18: Commit and push**

```bash
git add s3-refactor-testable/ composer.json
git commit -m ":recycle: refactor(s3): make OrderProcessor testable via DI"
git push -u origin solutions/s3
```

- [ ] **Step 19: Verify CI runs green**

```bash
gh run list --branch solutions/s3 --limit 1
```

Expected: `completed success` after the CI finishes (matrix with PHP 8.2 and 8.3 takes about 1 to 2 minutes).

---

## Phase 6 : Final validation

### Task 12: Final validation and return to main

**Files:** None (verification task).

- [ ] **Step 1: Return to main and verify clean state**

```bash
git checkout main
git status
git branch -a
```

Expected: on `main`, clean tree, all 3 `solutions/*` branches visible both locally and remotely (`remotes/origin/solutions/s1`, etc.).

- [ ] **Step 2: Verify all CI runs are green**

```bash
gh run list --limit 10
```

Expected: recent runs for main, solutions/s1, solutions/s2, solutions/s3 all show `completed success`.

- [ ] **Step 3: Verify the repo visibility and description on GitHub**

```bash
gh repo view jdevelop-io/exercises-fondamentaux-tests --json url,visibility,description,defaultBranchRef
```

Expected: `visibility: PUBLIC`, `defaultBranchRef.name: main`.

- [ ] **Step 4: Sanity check by cloning the repo fresh in `/tmp` and running phpunit on main**

```bash
cd /tmp
rm -rf exercises-fondamentaux-tests-verify
git clone https://github.com/jdevelop-io/exercises-fondamentaux-tests.git exercises-fondamentaux-tests-verify
cd exercises-fondamentaux-tests-verify
composer install
./vendor/bin/phpunit
```

Expected output summary:
- s1-calculator : 1 skipped
- s2-review-tests : 3 passing
- s3-refactor-testable : 1 skipped

Total: `Tests: 4, Assertions: N, Skipped: 2`. Exit code 0.

- [ ] **Step 5: Clean up**

```bash
cd ~/Development/Contributions/exercises-fondamentaux-tests
rm -rf /tmp/exercises-fondamentaux-tests-verify
```

- [ ] **Step 6: No commit (validation only).**

Plan C is complete. The repo is live at `https://github.com/jdevelop-io/exercises-fondamentaux-tests`. Plan B (content authoring for the formation slides) can now reference the 3 ateliers.

---

## Self-review (performed)

**Spec coverage check:**

| Spec section | Covered by tasks |
|---|---|
| §1 Contexte et objectifs | README (Task 6) |
| §2 Audience | README (Task 6) |
| §3 Scope | Entire plan stays within scope, no extra features |
| §4 Structure du repo | Tasks 1, 3, 4, 5, 7 (all file creation) |
| §5.1 Atelier 1 Calculator | Task 3 (starter), Task 9 (solution) |
| §5.2 Atelier 2 UserService | Task 4 (starter), Task 10 (solution) |
| §5.3 Atelier 3 OrderProcessor | Task 5 (starter), Task 11 (solution) |
| §6 Branches et solutions | Tasks 9, 10, 11 (3 solutions branches) |
| §7 Licence et visibilité | Task 1 (MIT file), Task 8 (public repo) |
| §8 Configuration technique | Task 2 (composer, phpunit) |
| §9 CI GitHub Actions | Task 7 |
| §10 Plan de production | Tasks 1 to 12 map 1:1 to §10 steps C0 to C11 |
| §11 Critères de validation | Task 12 (final validation) |
| §12 Hors scope | Respected, no Docker, no anglais, no PHPStan |
| §13 Questions ouvertes | Q1-Q4 resolved inline during implementation, Q5 (URL jdevelop.io) kept as placeholder in README |

**Placeholder scan:** no TBD, no TODO, no vague "add error handling". All code blocks are complete. All commands are explicit.

**Type consistency:**
- `Calculator::add(int, int): int` used identically in starter and solution
- `UserService::create(string, string): User` used identically
- `OrderProcessor::process(Order): Receipt` signature is identical between non-testable version (Task 5) and refactored version (Task 11)
- `Clock::now(): int` interface used by `SystemClock`, `FakeClock`, and `OrderProcessor`
- Namespace prefix `JDevelop\Exercises\S[1|2|3]*` consistent across all files
- Test class names match their subject class names with `Test` suffix

**Potential pitfalls noted:**

- The `\\\\` quadruple-escaping in `composer config` for namespaces must be exact. If shell or composer interprets them differently, the PSR-4 entries become invalid. Mitigation: Step 6 of Task 2 verifies the final `composer.json` matches the expected shape, and the engineer re-runs the config command if not.
- The `composer.lock` file is gitignored. This means CI on different runs may pick different minor versions of dependencies. Accepted for a learning repo.
- The `solutions/s1`, `solutions/s2`, `solutions/s3` branches are created from `main`, not from each other. This keeps them isolated so a problem in one does not cascade to the others.
- The `test-solutions` and `matrix-check` CI jobs are gated by a branch-ref condition. If GitHub ever changes how `github.ref` or `github.head_ref` is populated for workflow triggers, the condition may break. Acceptable risk for a learning repo.
- Task 11 step 14 adds a composer autoload-dev entry for `Doubles\\` that is technically redundant with the parent `Tests\\` mapping. It is harmless and safer to include.

---

## Execution handoff

Plan complete and saved to `.claude/superpowers/plans/2026-04-15-exercises-fondamentaux-tests.md`.

**Two execution options:**

1. **Subagent-Driven (recommended for the publishing phase)** : dispatch a fresh subagent per task with two-stage review. Slower but safer for the CI and GitHub publish steps.

2. **Inline execution** : execute tasks directly in this session. Faster because no dispatch overhead, appropriate for a ~4h mechanical project.

**Which approach?**
