<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

interface Mailer
{
    public function send(string $to, string $subject, string $body): void;
}
