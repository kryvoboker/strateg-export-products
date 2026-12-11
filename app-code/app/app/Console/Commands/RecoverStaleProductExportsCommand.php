<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Products\ProductExportRecoveryService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('products:recover-stale-exports')]
#[Description('Mark abandoned product exports for operator review and recalculate their batches.')]
class RecoverStaleProductExportsCommand extends Command
{
    public function handle(ProductExportRecoveryService $recovery_service): int
    {
        try {
            $recovered_count = $recovery_service->recoverStaleItems();
        } catch (Throwable $exception) {
            $this->error('Product export recovery failed: ' . $exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Marked {$recovered_count} stale export item(s) for review.");

        return self::SUCCESS;
    }
}
