<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class Order
{
    public function __construct(
        public readonly string $customerEmail,
        public readonly float $amount,
        public readonly string $description,
    ) {
    }
}
