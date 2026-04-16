<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface DatabasePort
{
    public function save(string $key, mixed $value): void;

    public function find(string $key): mixed;
}
