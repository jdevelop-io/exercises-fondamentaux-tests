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
