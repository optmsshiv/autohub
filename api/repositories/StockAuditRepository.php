<?php
declare(strict_types=1);

final class StockAuditRepository
{
    public function create(int $productId, int $userId, float $countedQuantity, ?string $notes): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO stock_audits (product_id, user_id, counted_quantity, notes, created_at)
             VALUES (:product_id, :user_id, :counted_quantity, :notes, CURRENT_TIMESTAMP)'
        );
        $statement->execute([
            'product_id' => $productId,
            'user_id' => $userId,
            'counted_quantity' => $countedQuantity,
            'notes' => $notes,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function all(): array
    {
        return Database::connection()->query(
            'SELECT sa.id, sa.product_id, p.name AS product_name, sa.user_id, u.name AS user_name,
                    sa.counted_quantity, sa.notes, sa.created_at
             FROM stock_audits sa
             JOIN products p ON p.id = sa.product_id
             JOIN users u ON u.id = sa.user_id
             ORDER BY sa.created_at DESC'
        )->fetchAll();
    }
}
