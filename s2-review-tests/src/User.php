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
