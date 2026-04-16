# Spec : Repo `exercises-fondamentaux-tests`

**Date** : 2026-04-15
**Auteur** : Jean-Denis VIDOT (JDevelop)
**Statut** : Draft, à valider avant exécution
**Produit** : Repo public de starter code pour les 3 ateliers de la formation JDevelop « Les fondamentaux des tests automatisés »
**Projet parent** : Plan A (theme foundation) est complet et mergé. Plan C (ce spec) précède Plan B (rédaction du contenu des 3 sessions) pour débloquer les références aux ateliers depuis les slides.

---

## 1. Contexte et objectifs

JDevelop Formations propose une formation de 3 sessions sur les fondamentaux des tests automatisés (cible : développeurs juniors PHP). Chaque session contient un atelier pratique de 40 à 45 minutes pendant lequel les stagiaires codent sur leur propre machine.

Ce repo GitHub public fournit le starter code des 3 ateliers, cloné au début de chaque session. Il est référencé par les slides de la formation via des snippets Shiki et par des instructions d'atelier. Les solutions (les tests correctement écrits, le code refactoré) vivent sur des branches séparées pour que les stagiaires curieux puissent s'auto-corriger après la session sans que les solutions ne soient visibles avant.

**Livrables** :
- Un repo GitHub public `jdevelop-io/exercises-fondamentaux-tests` sous licence MIT
- 3 ateliers isolés dans des sous-dossiers (`s1-calculator/`, `s2-review-tests/`, `s3-refactor-testable/`)
- 3 branches de solutions (`solutions/s1`, `solutions/s2`, `solutions/s3`)
- CI GitHub Actions minimale (syntaxe, composer validate, phpunit sur solutions)
- README clair orienté participant

---

## 2. Audience

**Stagiaires** : développeurs juniors PHP (zéro à trois ans d'expérience) qui suivent la formation JDevelop. Ils clonent le repo en début de session, codent pendant l'atelier, peuvent le consulter après la session pour révision.

**Formateur** (Jean-Denis) : animateur des sessions, peut checkout les branches `solutions/*` pour montrer la référence pendant le debrief.

**Public externe** : n'importe quel développeur peut cloner le repo. Le README leur explique que c'est un support pédagogique associé à une formation commerciale JDevelop, mais ils peuvent l'utiliser librement sous licence MIT.

---

## 3. Scope

**Inclus** :
- Starter code PHP 8.2 pour 3 ateliers
- Configuration `composer.json` (PSR-4 par atelier, PHPUnit 10 en dev)
- Configuration `phpunit.xml` (testsuite par atelier)
- 3 branches `solutions/*` avec le code de référence
- README.md orienté participant
- CI GitHub Actions (syntaxe, composer validate, phpunit conditionnel)
- MIT LICENSE
- `.gitignore` standard PHP

**Exclus (hors scope)** :
- Code pour les autres formations à venir (TDD, etc.) : repos séparés plus tard
- Docker / devcontainer pour démarrer sans installer PHP en local : YAGNI pour v1, ajoutable si demande
- Traduction en anglais : français seulement (cohérent avec la formation)
- Intégration Slidev : les slides pointent vers ce repo mais le repo ne connait pas Slidev
- Outils de linting (PHPStan, PHP-CS-Fixer) : volontairement absent pour simplifier le premier contact des stagiaires

---

## 4. Structure du repo

```
exercises-fondamentaux-tests/
├── .github/
│   └── workflows/
│       └── ci.yml                          # 3 jobs : lint-php, test-solutions, matrix-check
├── .gitignore                              # /vendor, /.phpunit.cache, etc.
├── LICENSE                                 # MIT, copyright JDevelop 2026
├── README.md                               # Présentation, installation, 3 ateliers, solutions
├── composer.json                           # PHP 8.2, PHPUnit 10, PSR-4 par atelier
├── phpunit.xml                             # 3 testsuites
├── s1-calculator/
│   ├── src/
│   │   └── Calculator.php
│   └── tests/
│       └── CalculatorTest.php
├── s2-review-tests/
│   ├── src/
│   │   └── UserService.php
│   └── tests/
│       └── UserServiceTest.php
└── s3-refactor-testable/
    ├── src/
    │   └── OrderProcessor.php
    └── tests/
        └── OrderProcessorTest.php
```

**Emplacement local** : `~/Development/Contributions/exercises-fondamentaux-tests/`

Raison : c'est une contribution publique open source sous MIT, même si elle est produite dans le cadre du business JDevelop. Cohérent avec la catégorie `Contributions/` de CLAUDE.md.

**Namespaces PSR-4** :
- `JDevelop\Exercises\S1Calculator\`
- `JDevelop\Exercises\S2ReviewTests\`
- `JDevelop\Exercises\S3RefactorTestable\`
- Tests correspondants sous `\Tests\` respectifs

---

## 5. Contenu pédagogique des ateliers

### 5.1 Atelier 1 : `s1-calculator`

**Session** : 1 (Pourquoi et comment écrire un test)
**Objectif pédagogique** : écrire ses tout premiers tests. Focus sur l'anatomie AAA, le nommage explicite des méthodes de test, et l'utilisation basique de PHPUnit 10 avec les attributs.

**Starter `src/Calculator.php`** : classe `Calculator` en PHP 8.2 avec 4 méthodes pures, type-hintées :
- `add(int $a, int $b): int`
- `subtract(int $a, int $b): int`
- `multiply(int $a, int $b): int`
- `divide(int $a, int $b): float` : lève `InvalidArgumentException` si `$b === 0`

Zéro dépendance externe. Classe triviale, immédiatement testable.

**Starter `tests/CalculatorTest.php`** : squelette PHPUnit vide. Attribut `#[Test]` importé. 1 commentaire guide demandant au stagiaire d'écrire 3 tests couvrant :
1. Un cas nominal (ex : `add(2, 3)` retourne `5`)
2. Un cas limite (ex : `multiply(0, n)` retourne toujours `0`)
3. Un cas d'erreur (ex : `divide(n, 0)` lève une exception)

**Solution branche `solutions/s1`** : 5 à 6 tests couvrant les 4 méthodes, chacun bien nommé (ex : `test_add_returns_the_sum_of_two_positive_integers`), illustrant l'anatomie AAA claire, avec l'assertion explicite attendue.

---

### 5.2 Atelier 2 : `s2-review-tests`

**Session** : 2 (Bien tester, pyramide et bonnes pratiques)
**Objectif pédagogique** : identifier les anti-patterns dans des tests existants et apprendre par contraste à écrire mieux. Le code de prod est propre, les tests sont volontairement mauvais.

**Starter `src/UserService.php`** : classe simple simulant un service utilisateurs, avec un tableau interne comme stockage pour éviter toute dépendance externe.

Méthodes publiques :
- `create(string $name, string $email): User`
- `findByEmail(string $email): ?User`
- `deactivate(int $id): void`
- `countActive(): int`

Classe `User` comme value object avec `id`, `name`, `email`, `active`.

**Starter `tests/UserServiceTest.php`** : contient 3 tests existants, volontairement pourris, chacun illustrant un anti-pattern distinct :

1. **`testIt()`** : nom vague ; teste 4 choses à la fois (`create`, `findByEmail`, `deactivate`, `countActive`) dans un seul test de 25 lignes ; si un seul comportement casse, impossible de savoir lequel
2. **`testCreate()`** : dépend de l'ordre d'exécution du test précédent (utilise un état partagé) ; assertion fragile comme `assertTrue($user->id > 0)` au lieu de vérifier le comportement réel attendu
3. **`testUserFlow()`** : setup gigantesque ; accède à des détails d'implémentation internes (propriété protégée si on peut ou raisonnement sur l'état interne) ; teste l'implémentation pas le comportement

**Solution branche `solutions/s2`** : remplacement des 3 tests pourris par 5 à 7 tests propres, chacun nommé explicitement, un comportement par test, pas de dépendance d'ordre, assertions précises et orientées comportement.

---

### 5.3 Atelier 3 : `s3-refactor-testable`

**Session** : 3 (Rendre son code testable)
**Objectif pédagogique** : refactorer du code qui marche mais qui est impossible à tester sans acrobaties. Introduction pragmatique à la dependency injection via le constructeur.

**Starter `src/OrderProcessor.php`** : classe avec une méthode `process(Order $order): Receipt`. Le code fonctionne en production mais contient 4 problèmes de testabilité volontaires :

1. **Dépendance hard-codée** : `new DatabaseConnection()` instancié dans le constructeur ou dans `process()`
2. **Effet de bord caché** : appel à `mail('admin@example.com', ...)` pour notifier l'administrateur
3. **Dépendance implicite au temps** : `time()` appelé pour générer un numéro de commande basé sur l'horodatage, donc 2 appels consécutifs donnent 2 numéros différents
4. **I/O directe** : `file_put_contents('/tmp/orders.log', ...)` pour logger, dépendance au système de fichiers

Classes de support dans le même fichier ou dans `src/` : `Order`, `Receipt`, `DatabaseConnection` (fake en mémoire pour que le code tourne sans vraie DB mais reste untestable au sens du découplage).

**Starter `tests/OrderProcessorTest.php`** : vide avec un commentaire :

```
// Refactore OrderProcessor pour le rendre testable (dependency injection),
// puis écris 4 à 5 tests qui vérifient :
//  1. Le Receipt retourné contient les bonnes infos
//  2. L'admin est bien notifié par email
//  3. Le numéro de commande est basé sur le temps injecté
//  4. Le log est bien écrit
//  5. Un cas d'erreur (DB down)
```

**Solution branche `solutions/s3`** : refactoring complet :
- Interfaces extraites : `Clock`, `Mailer`, `Logger`, `DatabaseConnection`
- Implémentations fake in-memory : `FakeClock`, `InMemoryMailer`, `InMemoryLogger`, `InMemoryDatabase`
- `OrderProcessor::__construct` reçoit les 4 dépendances
- 4 à 5 tests utilisent les fakes pour vérifier le comportement sans I/O réel

---

## 6. Branches et solutions

**`main`** : contient tout le starter code (3 ateliers). État initial donné aux stagiaires. Les 3 tests pourris de `s2-review-tests` doivent passer sous `phpunit` pour que le stagiaire voie qu'ils "marchent" malgré leurs problèmes.

**`solutions/s1`** : branchée depuis main, ajoute uniquement le contenu de `s1-calculator/tests/CalculatorTest.php`. Aucune modification du starter. Merge-able théoriquement dans main mais jamais mergée (reste une branche de référence).

**`solutions/s2`** : branchée depuis main, remplace le contenu de `s2-review-tests/tests/UserServiceTest.php`. Aucune modification du `src/`.

**`solutions/s3`** : branchée depuis main, modifie `s3-refactor-testable/src/OrderProcessor.php` (refactoring avec DI), ajoute les fichiers `Clock.php`, `Mailer.php`, `Logger.php` et leurs implémentations in-memory si besoin, et remplit `tests/OrderProcessorTest.php` avec 4 à 5 tests utilisant les fakes.

Les 3 branches sont poussées sur origin et servent de référence. Les stagiaires qui veulent s'auto-corriger peuvent les consulter ou les cloner.

---

## 7. Licence et visibilité

**Licence** : MIT. Choisie pour maximiser la simplicité juridique et la réutilisabilité. Le starter code est banal (classe Calculator, service utilisateurs, order processor) donc aucune valeur commerciale à protéger. La valeur de JDevelop réside dans la formation livrée, pas dans ces 3 fichiers.

**Visibilité** : public. Zéro friction pour les stagiaires (clone direct sans invitation), visibilité de marque pour JDevelop (chaque stagiaire qui clone voit un README brandé), possibilité que le repo serve de vitrine pédagogique.

**Attribution** : le README inclut une mention « Ce repo fait partie de la formation JDevelop : Les fondamentaux des tests automatisés » avec lien vers un site JDevelop futur (ou placeholder si absent).

---

## 8. Configuration technique

### `composer.json`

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
  }
}
```

### `phpunit.xml`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         cacheDirectory=".phpunit.cache">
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

Permet de cibler une suite : `vendor/bin/phpunit --testsuite s1-calculator`.

### `.gitignore`

```
/vendor/
/.phpunit.cache/
/.phpunit.result.cache
composer.lock
.idea/
.vscode/
.DS_Store
```

Note : `composer.lock` ignoré parce qu'on accepte les variations mineures de dépendances dev entre stagiaires. Si reproductibilité stricte devient un besoin, on le committera plus tard.

---

## 9. CI GitHub Actions

**Fichier** : `.github/workflows/ci.yml`

**Jobs** :

1. **`lint-php`** (déclenché sur `main`, `solutions/*`, et toutes les PR)
   - Action `shivammathur/setup-php@v2` avec PHP 8.2
   - `composer validate --strict`
   - Boucle `find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;`
   - Échoue si syntaxe ou manifeste invalide

2. **`test-solutions`** (déclenché uniquement si la branche courante matche `solutions/*`)
   - Setup PHP 8.2
   - `composer install --no-progress --prefer-dist`
   - `vendor/bin/phpunit`
   - Sur `main`, ce job est skip via une condition `if: startsWith(github.ref, 'refs/heads/solutions/')`. Sinon les tests pourris de s2 et le code non testable de s3 feraient échouer la CI de `main`, ce qui est faux comportement.

3. **`matrix-check`** (optionnel, déclenché sur `solutions/*`)
   - Matrix sur PHP 8.2 et PHP 8.3
   - Même steps que `test-solutions`
   - Vérifie la compatibilité dual version

Badge CI dans le README pointant sur le workflow.

---

## 10. Plan de production

Exécution inline en une session. Ordre précis :

| Étape | Durée | Contenu | Commit |
|---|---|---|---|
| C0 | ~10 min | `mkdir ~/Development/Contributions/exercises-fondamentaux-tests`, `git init -b main`, LICENSE MIT, `.gitignore`, README squelette | `:tada: chore: initialize exercises repo` |
| C1 | ~10 min | `composer.json`, `phpunit.xml`, `composer install` local | `:wrench: chore: add composer.json and phpunit.xml` |
| C2 | ~20 min | Starter `s1-calculator/` (Calculator.php + CalculatorTest.php vide) | `:sparkles: feat(s1): add Calculator starter code` |
| C3 | ~30 min | Starter `s2-review-tests/` (UserService.php + User.php + 3 tests pourris) | `:sparkles: feat(s2): add UserService with poorly-written tests` |
| C4 | ~30 min | Starter `s3-refactor-testable/` (OrderProcessor.php non testable + squelette test vide) | `:sparkles: feat(s3): add OrderProcessor non-testable starter` |
| C5 | ~20 min | README complet (installation, 3 ateliers, solutions, licence) | `:memo: docs: write full README for participants` |
| C6 | ~20 min | `.github/workflows/ci.yml` complet | `:construction_worker: ci: add GitHub Actions workflow` |
| C7 | ~10 min | `gh repo create jdevelop-io/exercises-fondamentaux-tests --public --source=. --remote=origin --push` | (pas de commit, push) |
| C8 | ~20 min | Branche `solutions/s1` : tests Calculator complets, push | `:white_check_mark: test(s1): add solution tests for Calculator` |
| C9 | ~30 min | Branche `solutions/s2` : réécriture des 3 tests pourris en 5 à 7 tests propres, push | `:recycle: test(s2): rewrite tests with correct patterns` |
| C10 | ~40 min | Branche `solutions/s3` : refactoring DI de OrderProcessor, fakes, 4 à 5 tests, push | `:recycle: refactor(s3): make OrderProcessor testable via DI` |
| C11 | ~10 min | Validation finale : CI verte sur toutes les branches, badge README OK | (pas de commit) |

**Total estimé** : environ 3h30 à 4h.

---

## 11. Critères de validation

- **Repo public accessible** : n'importe qui peut `git clone https://github.com/jdevelop-io/exercises-fondamentaux-tests` sans auth
- **`composer install` passe** sans erreur sur PHP 8.2
- **`vendor/bin/phpunit` sur main** : les 3 tests pourris de s2 passent volontairement (tests vides ou volontairement incorrects mais ne cassant pas la CI). Les suites s1 et s3 n'ont pas de tests du tout, donc phpunit ne rapporte rien pour ces suites. Aucune erreur fatale.
- **Les 3 branches `solutions/*`** existent sur origin et sont à jour
- **`vendor/bin/phpunit` sur chaque branche solutions** : tous les tests passent verts
- **CI GitHub Actions** : badge vert sur main, et vert sur les 3 branches solutions
- **README** : clair, installable en 5 minutes par un dev qui ne connait pas le repo
- **Aucun em-dash ni en-dash** dans le README, les commentaires ou les commits (règle CLAUDE.md)
- **Aucune mention AI, Claude ou Co-Authored-By** dans les commits (règle CLAUDE.md)

---

## 12. Hors scope (explicite)

- **Formation Plan B** : le contenu des slides est écrit séparément après ce Plan C
- **Autres formations** (TDD, etc.) : leurs starter codes iront dans des repos séparés `exercises-tdd`, etc.
- **Docker / devcontainer** : les stagiaires installent PHP en local
- **Anglais** : français uniquement
- **Linting / CS fixer** : pas de PHPStan, PHP-CS-Fixer, ou Rector. Le starter doit rester le plus simple possible pour ne pas submerger les débutants
- **Intégration Slidev directe** : ce repo ne connait pas Slidev. Les slides de la formation en Plan B font les références entrantes
- **Tests de mutation, coverage reports, PHPUnit XML output** : overkill pour un repo d'exercices
- **Automatic dependency updates (Dependabot, Renovate)** : ajoutable plus tard si le repo vit longtemps

---

## 13. Questions ouvertes à trancher en cours d'implémentation

1. **Nombre exact de tests dans chaque solution** : « 5 à 6 » pour s1, « 5 à 7 » pour s2, « 4 à 5 » pour s3 sont des fourchettes. À ajuster selon ce qui semble pédagogiquement juste quand je code les solutions
2. **Noms exacts des méthodes de test** dans les solutions : conventions à valider pendant l'écriture (`test_feature_expected_behavior` vs `it_does_something`)
3. **Style des exceptions** dans `Calculator::divide` : `InvalidArgumentException` ou une exception custom `DivisionByZeroException` ? À décider pendant le code
4. **Structure des fakes** dans la solution s3 : une classe par interface ou un seul `InMemoryGateway` qui implémente plusieurs interfaces ? À décider pendant le refactoring
5. **Lien JDevelop** dans le README : quel URL ? Site pas encore créé, placeholder `https://jdevelop.io` à remplacer plus tard

---

## 14. Références

- Spec original de la formation (supprimé de `main` après Plan A, dispo dans git history : commit `5fa3be8` sur le repo `jdevelop-formations`)
- Plan A : `theme-foundation-v0.1.0` (tag), branche mergée et delete
- CLAUDE.md règles appliquées : em-dashes interdits, spec/plan dans `.claude/superpowers/`, MIT pour open source, pas d'édition manuelle des manifestes
