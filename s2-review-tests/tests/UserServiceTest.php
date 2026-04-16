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
