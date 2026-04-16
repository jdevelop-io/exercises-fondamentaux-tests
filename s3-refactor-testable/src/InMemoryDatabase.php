<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class InMemoryDatabase implements DatabasePort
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
