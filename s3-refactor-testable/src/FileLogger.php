<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class FileLogger implements Logger
{
    public function __construct(private readonly string $path)
    {
    }

    public function log(string $message): void
    {
        file_put_contents($this->path, $message . "\n", FILE_APPEND);
    }
}
