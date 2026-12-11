<?php

declare(strict_types=1);

return [
    'stale_after_seconds' => (int) env('PRODUCT_EXPORT_STALE_AFTER_SECONDS', 300),
];
