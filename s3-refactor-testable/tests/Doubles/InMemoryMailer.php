<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests\Doubles;

use JDevelop\Exercises\S3RefactorTestable\Mailer;

final class InMemoryMailer implements Mailer
{
    /** @var array<int, array{to: string, subject: string, body: string}> */
    public array $sent = [];

    public function send(string $to, string $subject, string $body): void
    {
        $this->sent[] = [
            'to' => $to,
            'subject' => $subject,
            'body' => $body,
        ];
    }
}
