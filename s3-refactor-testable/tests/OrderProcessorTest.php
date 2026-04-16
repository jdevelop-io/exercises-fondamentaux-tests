<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable\Tests;

use JDevelop\Exercises\S3RefactorTestable\DatabaseConnection;
use JDevelop\Exercises\S3RefactorTestable\Order;
use JDevelop\Exercises\S3RefactorTestable\OrderProcessor;
use JDevelop\Exercises\S3RefactorTestable\Receipt;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\FakeClock;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\InMemoryLogger;
use JDevelop\Exercises\S3RefactorTestable\Tests\Doubles\InMemoryMailer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class OrderProcessorTest extends TestCase
{
    private DatabaseConnection $database;
    private FakeClock $clock;
    private InMemoryMailer $mailer;
    private InMemoryLogger $logger;
    private OrderProcessor $processor;

    protected function setUp(): void
    {
        $this->database = new DatabaseConnection();
        $this->clock = new FakeClock(1_700_000_000);
        $this->mailer = new InMemoryMailer();
        $this->logger = new InMemoryLogger();
        $this->processor = new OrderProcessor(
            database: $this->database,
            clock: $this->clock,
            mailer: $this->mailer,
            logger: $this->logger,
        );
    }

    #[Test]
    public function test_process_returns_a_receipt_with_the_expected_fields(): void
    {
        $order = new Order(
            customerEmail: 'alice@example.com',
            amount: 99.99,
            description: 'Une babiole',
        );

        $receipt = $this->processor->process($order);

        $this->assertInstanceOf(Receipt::class, $receipt);
        $this->assertSame('ORD-1700000000', $receipt->orderNumber);
        $this->assertSame(99.99, $receipt->total);
        $this->assertSame(1_700_000_000, $receipt->timestamp);
    }

    #[Test]
    public function test_process_notifies_the_admin_by_email(): void
    {
        $order = new Order(
            customerEmail: 'bob@example.com',
            amount: 42.0,
            description: 'Un truc',
        );

        $this->processor->process($order);

        $this->assertCount(1, $this->mailer->sent);
        $this->assertSame('admin@example.com', $this->mailer->sent[0]['to']);
        $this->assertStringContainsString('Nouvelle commande', $this->mailer->sent[0]['subject']);
    }

    #[Test]
    public function test_process_generates_order_number_from_injected_clock(): void
    {
        $customClock = new FakeClock(1_800_000_000);
        $customProcessor = new OrderProcessor(
            database: $this->database,
            clock: $customClock,
            mailer: $this->mailer,
            logger: $this->logger,
        );

        $order = new Order('x@example.com', 10.0, 'Test');
        $receipt = $customProcessor->process($order);

        $this->assertSame('ORD-1800000000', $receipt->orderNumber);
    }

    #[Test]
    public function test_process_writes_a_log_entry(): void
    {
        $order = new Order(
            customerEmail: 'carol@example.com',
            amount: 15.5,
            description: 'Autre chose',
        );

        $this->processor->process($order);

        $this->assertCount(1, $this->logger->messages);
        $this->assertStringContainsString('ORD-1700000000', $this->logger->messages[0]);
        $this->assertStringContainsString('15.50', $this->logger->messages[0]);
    }

    #[Test]
    public function test_process_saves_the_receipt_in_the_database(): void
    {
        $order = new Order(
            customerEmail: 'dave@example.com',
            amount: 200.0,
            description: 'Gros achat',
        );

        $receipt = $this->processor->process($order);

        $stored = $this->database->find($receipt->orderNumber);
        $this->assertSame($receipt, $stored);
    }
}
