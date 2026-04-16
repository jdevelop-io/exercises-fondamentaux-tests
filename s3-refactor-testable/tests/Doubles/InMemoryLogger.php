<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests\Doubles;

use JDevelop\Exercises\S3RefactorTestable\Logger;

final class InMemoryLogger implements Logger
{
    /** @var array<int, string> */
    public array $messages = [];

    public function log(string $message): void
    {
        $this->messages[] = $message;
    }
}
