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
