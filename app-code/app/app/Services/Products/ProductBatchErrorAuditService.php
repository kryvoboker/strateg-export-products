<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Updates\ProductUpdateBatch;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductBatchErrorAuditService
{
    /** Private disk: error files have no public address (ADR 0014). */
    public const string ERROR_LOG_DISK = 'local';

    /**
     * @param ProductImportBatch $batch
     * @param array<int, array<string, mixed>> $failed_details
     * @param Throwable|null     $exception
     * @param string|null        $reason
     *
     * @return array{last_error: ?string, error_log_path: ?string}
     */
    public function syncImportBatchAudit(
        ProductImportBatch $batch,
        array              $failed_details = [],
        ?Throwable         $exception = null,
        ?string            $reason = null
    ): array {
        return $this->syncBatchAudit(
            batch_type    : 'imports',
            batch_id      : (int)$batch->id,
            source_type   : (string)$batch->source_type,
            source_name   : (string)$batch->source_name,
            old_log_path  : $batch->getErrorLogPath(),
            failed_details: $failed_details,
            exception     : $exception,
            reason        : $reason,
        );
    }

    /**
     * @param ProductUpdateBatch $batch
     * @param array<int, array<string, mixed>> $failed_details
     * @param Throwable|null     $exception
     * @param string|null        $reason
     *
     * @return array{last_error: ?string, error_log_path: ?string}
     */
    public function syncUpdateBatchAudit(
        ProductUpdateBatch $batch,
        array              $failed_details = [],
        ?Throwable         $exception = null,
        ?string            $reason = null
    ): array {
        return $this->syncBatchAudit(
            batch_type    : 'updates',
            batch_id      : (int)$batch->id,
            source_type   : (string)$batch->source_type,
            source_name   : (string)$batch->source_name,
            old_log_path  : $batch->getErrorLogPath(),
            failed_details: $failed_details,
            exception     : $exception,
            reason        : $reason,
        );
    }

    /**
     * @param ProductDeleteBatch $batch
     * @param array<int, array<string, mixed>> $failed_details
     * @param Throwable|null     $exception
     * @param string|null        $reason
     *
     * @return array{last_error: ?string, error_log_path: ?string}
     */
    public function syncDeleteBatchAudit(
        ProductDeleteBatch $batch,
        array              $failed_details = [],
        ?Throwable         $exception = null,
        ?string            $reason = null
    ): array {
        return $this->syncBatchAudit(
            batch_type    : 'deletes',
            batch_id      : (int)$batch->id,
            source_type   : (string)$batch->source_type,
            source_name   : (string)$batch->source_name,
            old_log_path  : $batch->getErrorLogPath(),
            failed_details: $failed_details,
            exception     : $exception,
            reason        : $reason,
        );
    }

    /**
     * @param string         $batch_type
     * @param int            $batch_id
     * @param string         $source_type
     * @param string         $source_name
     * @param string|null    $old_log_path
     * @param array<int, array<string, mixed>> $failed_details
     * @param Throwable|null $exception
     * @param string|null    $reason
     *
     * @return array{last_error: ?string, error_log_path: ?string}
     */
    private function syncBatchAudit(
        string     $batch_type,
        int        $batch_id,
        string     $source_type,
        string     $source_name,
        ?string    $old_log_path,
        array      $failed_details = [],
        ?Throwable $exception = null,
        ?string    $reason = null
    ): array {
        $normalized_reason = $this->resolveLastError($failed_details, $exception, $reason);
        $has_errors        = $normalized_reason !== null || $failed_details !== [] || $exception !== null;

        $error_log_path = $has_errors
            ? $this->writeErrorLog($batch_type, $batch_id, $source_type, $source_name, $failed_details, $exception, $normalized_reason)
            : null;

        // The batch no longer refers to the old file, even when the new one could not be written.
        if ($old_log_path !== null && $old_log_path !== $error_log_path) {
            $this->deleteErrorLog($old_log_path);
        }

        Log::channel('audit')->info('Product batch audit written', [
            'service'        => self::class,
            'batch_type'     => $batch_type,
            'batch_id'       => $batch_id,
            'failed_rows'    => count($failed_details),
            'last_error'     => $normalized_reason,
            'error_log_path' => $error_log_path,
            'exception'      => $exception,
            'source_type'    => $source_type,
            'source_name'    => $source_name,
            'stack'          => log_stack_trace(),
        ]);

        return [
            'last_error'     => $normalized_reason,
            'error_log_path' => $error_log_path,
        ];
    }

    /**
     * A storage problem is reported, not thrown: it must not change the result of the batch.
     *
     * @param array<int, array<string, mixed>> $failed_details
     */
    private function writeErrorLog(
        string     $batch_type,
        int        $batch_id,
        string     $source_type,
        string     $source_name,
        array      $failed_details,
        ?Throwable $exception,
        ?string    $reason,
    ): ?string {
        $path = $this->buildErrorLogPath($batch_type, $batch_id);

        try {
            $body = $this->buildErrorLogBody($batch_type, $batch_id, $source_type, $source_name, $failed_details, $exception, $reason);

            // The disk is configured not to throw: a failed write returns false.
            if (Storage::disk(self::ERROR_LOG_DISK)->put($path, $body)) {
                return $path;
            }

            $problem = 'The disk rejected the write';
        } catch (Throwable $throwable) {
            $problem = $throwable->getMessage();
        }

        Log::channel('stack')->error('Failed to write product batch error log', [
            'service'        => self::class,
            'batch_type'     => $batch_type,
            'batch_id'       => $batch_id,
            'error_log_path' => $path,
            'message'        => $problem,
        ]);

        return null;
    }

    private function deleteErrorLog(string $path): void
    {
        try {
            $disk = Storage::disk(self::ERROR_LOG_DISK);

            if (!$disk->exists($path) || $disk->delete($path)) {
                return;
            }

            $problem = 'The disk rejected the deletion';
        } catch (Throwable $throwable) {
            $problem = $throwable->getMessage();
        }

        Log::channel('stack')->warning('Failed to delete stale product batch error log', [
            'service'        => self::class,
            'error_log_path' => $path,
            'message'        => $problem,
        ]);
    }

    private function buildErrorLogPath(string $batch_type, int $batch_id): string
    {
        $now = now();

        return sprintf(
            'logs/product-batches/%s/%s/%s-batch-%d-errors-%s.log',
            $batch_type,
            $now->format('Y/m'),
            Str::singular($batch_type),
            $batch_id,
            $now->format('Ymd_His_u'),
        );
    }

    /**
     * @param array<int, array<string, mixed>> $failed_details
     */
    private function buildErrorLogBody(
        string     $batch_type,
        int        $batch_id,
        string     $source_type,
        string     $source_name,
        array      $failed_details,
        ?Throwable $exception,
        ?string    $reason,
    ): string {
        $lines = [
            'datetime: ' . now()->toDateTimeString(),
            'batch_type: ' . $batch_type,
            'batch_id: ' . $batch_id,
            'source_type: ' . Str::squish($source_type),
            'source_name: ' . Str::squish($source_name),
        ];

        if ($reason !== null) {
            $lines[] = 'last_error: ' . $reason;
        }

        if ($exception !== null) {
            $lines[] = 'exception_class: ' . $exception::class;
            $lines[] = 'exception_message: ' . Str::squish($exception->getMessage());
            $lines[] = 'exception_file: ' . $exception->getFile();
            $lines[] = 'exception_line: ' . $exception->getLine();
        }

        $lines[] = 'failed_rows: ' . count($failed_details);

        foreach (array_values($failed_details) as $index => $failed_detail) {
            $lines[] = '';
            $lines[] = sprintf(
                '#%d status=%s item_id=%s product_id=%s shop_id=%s sheet=%s row=%s source=%s message=%s',
                $index + 1,
                $this->normalizeLogValue(Arr::get($failed_detail, 'status', 'failed')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'item_id')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'product_id')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'shop_id')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'sheet')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'row')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'source_path')),
                $this->normalizeLogValue(Arr::get($failed_detail, 'message', 'Unknown error')),
            );
        }

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }

    private function normalizeLogValue(mixed $value): string
    {
        return is_scalar($value) ? Str::squish((string)$value) : '-';
    }

    /**
     * @param array<int, array<string, mixed>> $failed_details
     */
    private function resolveLastError(array $failed_details, ?Throwable $exception, ?string $reason): ?string
    {
        $normalized_reason = Str::limit(Str::trim((string)$reason), 10000);
        if ($normalized_reason !== '') {
            return $normalized_reason;
        }

        if ($exception !== null) {
            $exception_message = Str::limit(Str::trim($exception->getMessage()), 10000);

            return $exception_message !== '' ? $exception_message : 'Unhandled batch exception';
        }

        foreach ($failed_details as $failed_detail) {
            $message = Str::limit(Str::trim((string)Arr::get($failed_detail, 'message', '')), 10000);

            if ($message !== '') {
                return $message;
            }
        }

        return null;
    }
}
