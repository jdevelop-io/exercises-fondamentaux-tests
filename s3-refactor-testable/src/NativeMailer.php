<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class NativeMailer implements Mailer
{
    public function send(string $to, string $subject, string $body): void
    {
        mail($to, $subject, $body);
    }
}
