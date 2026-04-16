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
