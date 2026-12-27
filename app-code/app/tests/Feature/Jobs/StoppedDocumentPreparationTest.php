<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Delete\ProductDeleteBatchesSourceTypeEnum;
use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductDeleteBatchJob;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Users\User;
use Illuminate\Queue\TimeoutExceededException;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsAbandonedJobs;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * The preparation of an update or delete file saves all rows in one transaction, so a stop leaves all of them or none.
 */
class StoppedDocumentPreparationTest extends TestCase
{
    use RunsAbandonedJobs;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     */
    #[DataProvider('batchProvider')]
    public function test_a_preparation_stopped_by_the_timeout_fails_the_batch(string $batch_class, string $prepared_status): void
    {
        $batch = $this->createBatch($batch_class);

        $this->makeJob($batch)->failed(new TimeoutExceededException('The job has timed out.'));

        $this->assertNothingPrepared($batch);
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     */
    #[DataProvider('batchProvider')]
    public function test_an_abandoned_preparation_fails_the_batch(string $batch_class, string $prepared_status): void
    {
        $batch = $this->createBatch($batch_class);

        $this->runAbandonedJob($this->makeJob($batch));

        $this->assertNothingPrepared($batch);
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     */
    #[DataProvider('batchProvider')]
    public function test_a_stop_after_the_rows_were_saved_keeps_their_result(string $batch_class, string $prepared_status): void
    {
        $batch = $this->createBatch($batch_class);
        $this->createItem($batch, $prepared_status);
        $this->createItem($batch, 'failed', 'Product not found by product_id');

        $this->runAbandonedJob($this->makeJob($batch));

        $batch->refresh();
        self::assertSame('partial_failed', $batch->status);
        self::assertSame(2, (int) $batch->total_items);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertNotNull($batch->finished_at);
        self::assertNotNull($batch->getOption('prepare_finished_at'));
        self::assertSame('Product not found by product_id', $batch->getOption('last_error'));
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     */
    #[DataProvider('batchProvider')]
    public function test_a_finished_preparation_does_not_change(string $batch_class, string $prepared_status): void
    {
        $batch = $this->createBatch($batch_class, ['prepare_finished_at' => now()->toDateTimeString()]);
        $this->createItem($batch, 'processing');
        $before = $batch->refresh()->getAttributes();

        $this->runAbandonedJob($this->makeJob($batch));

        self::assertSame($before, $batch->refresh()->getAttributes());
        self::assertSame('processing', $batch->items()->sole()->status);
    }

    /**
     * @return iterable<string, array{class-string, string}>
     */
    public static function batchProvider(): iterable
    {
        yield 'update' => [ProductUpdateBatch::class, 'successed'];
        yield 'delete' => [ProductDeleteBatch::class, 'new'];
    }

    private function assertNothingPrepared(ProductUpdateBatch|ProductDeleteBatch $batch): void
    {
        $batch->refresh();
        self::assertSame('failed', $batch->status);
        self::assertSame(0, $batch->items()->count());
        self::assertNotNull($batch->finished_at);
        self::assertNotNull($batch->getOption('prepare_finished_at'));
        self::assertStringContainsString('preparation was stopped', string_value($batch->getOption('last_error')));
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);
        self::assertStringContainsString('preparation was stopped', (string) Storage::disk('local')->get($path));
    }

    private function makeJob(ProductUpdateBatch|ProductDeleteBatch $batch): ProcessProductUpdateBatchJob|ProcessProductDeleteBatchJob
    {
        return $batch instanceof ProductUpdateBatch
            ? new ProcessProductUpdateBatchJob((int) $batch->id)
            : new ProcessProductDeleteBatchJob((int) $batch->id);
    }

    /**
     * The state that handle() leaves before it reads the file.
     *
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     * @param array<string, mixed>                                              $options
     */
    private function createBatch(string $batch_class, array $options = []): ProductUpdateBatch|ProductDeleteBatch
    {
        return $batch_class::query()->create([
            'user_id' => User::query()->create([
                'name'      => 'Batch Owner',
                'email'     => 'batch-owner@example.test',
                'password'  => 'password',
                'is_active' => true,
            ])->id,
            'source_type' => $batch_class === ProductUpdateBatch::class
                ? ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value
                : ProductDeleteBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Document batch',
            'source_path' => 'upload/excel/missing.xlsx',
            'status'      => 'processing',
            'started_at'  => now(),
            'options'     => ['prepare_finished_at' => null, ...$options],
        ]);
    }

    private function createItem(ProductUpdateBatch|ProductDeleteBatch $batch, string $status, ?string $error_message = null): void
    {
        $attributes = ['payload' => ['source_meta' => ['row_number' => 2]], 'status' => $status, 'error_message' => $error_message];

        if ($batch instanceof ProductUpdateBatch) {
            ProductUpdateItem::query()->create(['product_update_batch_id' => $batch->id, ...$attributes]);

            return;
        }

        ProductDeleteItem::query()->create(['product_delete_batch_id' => $batch->id, ...$attributes]);
    }
}
