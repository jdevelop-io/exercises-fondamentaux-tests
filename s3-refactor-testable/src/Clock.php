<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Clock
{
    public function now(): int;
}
