<?php
declare(strict_types=1);

final class ProductRepository
{
    public function all(): array
    {
        return Database::connection()
            ->query('SELECT id, name, sku, quantity, unit_price, created_at FROM products ORDER BY name')
            ->fetchAll();
    }

    public function create(string $name, string $sku, float $quantity, float $unitPrice): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO products (name, sku, quantity, unit_price) VALUES (:name, :sku, :quantity, :unit_price)'
        );
        $statement->execute([
            'name' => $name,
            'sku' => $sku,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);

        return (int) Database::connection()->lastInsertId();
    }
}
