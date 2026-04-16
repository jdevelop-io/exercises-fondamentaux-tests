<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

final class OrderProcessor
{
    public function __construct(
        private readonly DatabaseConnection $database,
        private readonly Clock $clock,
        private readonly Mailer $mailer,
        private readonly Logger $logger,
    ) {
    }

    public function process(Order $order): Receipt
    {
        $timestamp = $this->clock->now();
        $orderNumber = 'ORD-' . $timestamp;

        $receipt = new Receipt(
            orderNumber: $orderNumber,
            total: $order->amount,
            timestamp: $timestamp,
        );

        $this->database->save($orderNumber, $receipt);

        $this->mailer->send(
            'admin@example.com',
            'Nouvelle commande : ' . $orderNumber,
            'Montant : ' . $order->amount,
        );

        $this->logger->log(sprintf(
            'Commande %s traitée : %.2f',
            $orderNumber,
            $order->amount,
        ));

        return $receipt;
    }
}
