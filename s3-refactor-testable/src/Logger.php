<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Logger
{
    public function log(string $message): void;
}
