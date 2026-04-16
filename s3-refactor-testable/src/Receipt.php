<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class Receipt
{
    public function __construct(
        public readonly string $orderNumber,
        public readonly float $total,
        public readonly int $timestamp,
    ) {
    }
}
