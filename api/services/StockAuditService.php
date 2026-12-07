<?php
declare(strict_types=1);

final class StockAuditService
{
    public function __construct(private StockAuditRepository $audits)
    {
    }

    public function create(array $input, int $userId): ?int
    {
        $productId = filter_var($input['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = Validator::positiveNumber($input, 'counted_quantity');
        $notes = $input['notes'] ?? null;

        if ($productId === false || $productId === null || $productId < 1 || $quantity === null
            || ($notes !== null && !is_string($notes))) {
            return null;
        }

        return $this->audits->create($productId, $userId, $quantity, $notes);
    }

    public function all(): array
    {
        return $this->audits->all();
    }
}
