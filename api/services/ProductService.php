<?php
declare(strict_types=1);

final class ProductService
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function all(): array
    {
        return $this->products->all();
    }

    public function create(array $input): ?int
    {
        $name = Validator::requiredString($input, 'name');
        $sku = Validator::requiredString($input, 'sku', 100);
        $quantity = Validator::positiveNumber($input, 'quantity');
        $unitPrice = Validator::positiveNumber($input, 'unit_price');

        if ($name === null || $sku === null || $quantity === null || $unitPrice === null) {
            return null;
        }

        return $this->products->create($name, $sku, $quantity, $unitPrice);
    }
}
