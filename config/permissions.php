<?php
declare(strict_types=1);

return [
    'admin' => ['*'],
    'staff' => ['products.read', 'products.write', 'stock-audit.read', 'stock-audit.write'],
];
