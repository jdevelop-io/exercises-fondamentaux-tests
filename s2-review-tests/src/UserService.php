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
