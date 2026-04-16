<?php

declare(strict_types=1);

namespace JDevelop\Exercises\S3RefactorTestable;

/**
 * Atelier 3 : ce code fonctionne mais il est impossible à tester
 * sans acrobaties (monkey-patching, mocks globaux, fichiers réels).
 *
 * Ta mission : refactorer cette classe pour la rendre testable
 * en injectant ses dépendances via le constructeur.
 *
 * Anti-patterns présents :
 *
 *   1. Dépendance hard-codée : `new DatabaseConnection()` dans le
 *      constructeur. Impossible de la remplacer par un fake en test.
 *
 *   2. Dépendance implicite au temps : `time()` est appelé deux fois,
 *      ce qui rend les assertions sur le numéro de commande fragiles
 *      et dépendantes du moment d'exécution.
 *
 *   3. Effet de bord caché : `mail()` est appelé globalement. Impossible
 *      à vérifier en test sans intercepter la fonction globale.
 *
 *   4. I/O directe : `file_put_contents` écrit dans un fichier réel
 *      sur le système. Dépendance au système de fichiers, parasite
 *      les autres tests, laisse des traces.
 */
final class OrderProcessor
{
    private DatabaseConnection $database;

    public function __construct()
    {
        $this->database = new DatabaseConnection();
    }

    public function process(Order $order): Receipt
    {
        $timestamp = time();
        $orderNumber = 'ORD-' . $timestamp;

        $receipt = new Receipt(
            orderNumber: $orderNumber,
            total: $order->amount,
            timestamp: $timestamp,
        );

        $this->database->save($orderNumber, $receipt);

        mail(
            'admin@example.com',
            'Nouvelle commande : ' . $orderNumber,
            'Montant : ' . $order->amount,
        );

        file_put_contents(
            '/tmp/orders.log',
            sprintf("[%s] Commande %s traitée : %.2f\n", date('c'), $orderNumber, $order->amount),
            FILE_APPEND,
        );

        return $receipt;
    }
}
