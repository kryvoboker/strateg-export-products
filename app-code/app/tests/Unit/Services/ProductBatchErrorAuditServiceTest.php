<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Services\Products\ProductBatchErrorAuditService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Tests\TestCase;

class ProductBatchErrorAuditServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        Schema::dropIfExists('product_import_batches');
        Schema::dropIfExists('product_update_batches');
        Schema::dropIfExists('product_delete_batches');

        Schema::create('product_import_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_path')->nullable();
            $table->string('status')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('processed_items')->default(0);
            $table->integer('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_update_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_path')->nullable();
            $table->string('status')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('processed_items')->default(0);
            $table->integer('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_delete_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_path')->nullable();
            $table->string('status')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('processed_items')->default(0);
            $table->integer('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_writes_private_import_error_audit_and_exposes_filename(): void
    {
        $batch = ProductImportBatch::query()->create([
            'source_type' => 'google_sheet',
            'source_name' => 'Google Sheet Import',
            'options'     => [],
        ]);

        $metadata = app(ProductBatchErrorAuditService::class)->syncImportBatchAudit($batch, [
            [
                'sheet'       => 'Product',
                'row'         => 17,
                'source_path' => 'google-sheets://batch-48',
                'message'     => 'Missing Product Id',
            ],
        ]);

        $batch->forceFill([
            'options' => $metadata,
        ]);

        self::assertSame('Missing Product Id', $metadata['last_error']);
        self::assertIsString($metadata['error_log_path']);
        self::assertNotSame('', $metadata['error_log_path']);
        Storage::disk('local')->assertExists((string) $metadata['error_log_path']);
        self::assertTrue($batch->hasErrorLog());
        self::assertStringContainsString('import-batch-'.$batch->id.'-errors-', (string) $batch->getErrorLogFileName());
        self::assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_it_replaces_stale_update_error_audit_and_can_clear_it(): void
    {
        $batch = ProductUpdateBatch::query()->create([
            'source_type' => 'excel_file',
            'source_name' => 'Update File',
            'options'     => [],
        ]);

        $first_metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit($batch, [
            [
                'row'     => 3,
                'message' => 'Product not found',
            ],
        ]);

        $batch->forceFill([
            'options' => $first_metadata,
        ]);

        Storage::disk('local')->assertExists((string) $first_metadata['error_log_path']);

        $second_metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit($batch, [
            [
                'row'     => 4,
                'message' => 'External Product Id is missing',
            ],
        ]);

        self::assertNotSame($first_metadata['error_log_path'], $second_metadata['error_log_path']);
        Storage::disk('local')->assertMissing((string) $first_metadata['error_log_path']);
        Storage::disk('local')->assertExists((string) $second_metadata['error_log_path']);

        $batch->forceFill([
            'options' => $second_metadata,
        ]);

        $cleared_metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit($batch, []);

        self::assertNull($cleared_metadata['last_error']);
        self::assertNull($cleared_metadata['error_log_path']);
        Storage::disk('local')->assertMissing((string) $second_metadata['error_log_path']);
    }

    public function test_it_writes_delete_audit_from_exception_message(): void
    {
        $batch = ProductDeleteBatch::query()->create([
            'source_type' => 'admin_panel',
            'source_name' => 'Manual Delete',
            'options'     => [],
        ]);

        $metadata = app(ProductBatchErrorAuditService::class)->syncDeleteBatchAudit(
            $batch,
            [],
            new \RuntimeException('Delete batch exploded'),
        );

        self::assertSame('Delete batch exploded', $metadata['last_error']);
        Storage::disk('local')->assertExists((string) $metadata['error_log_path']);
    }

    #[DataProvider('failingWriteProvider')]
    public function test_it_reports_a_failed_write_and_drops_the_stale_file(bool $disk_throws): void
    {
        Storage::fake('local', ['throw' => $disk_throws]);
        // A file in place of the directory makes the write fail.
        Storage::disk('local')->put('logs', 'not a directory');
        Storage::disk('local')->put('stale/previous.log', 'previous errors');
        $stack = $this->spyStackChannel();

        $metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit(
            $this->createUpdateBatchWithErrorLog('stale/previous.log'),
            [['row' => 3, 'message' => 'Product not found']],
        );

        self::assertSame(['last_error' => 'Product not found', 'error_log_path' => null], $metadata);
        Storage::disk('local')->assertMissing('stale/previous.log');
        $stack->shouldHaveReceived('error')->once();
    }

    /**
     * @return iterable<string, array{bool}>
     */
    public static function failingWriteProvider(): iterable
    {
        yield 'disk returns false' => [false];
        yield 'disk throws' => [true];
    }

    #[DataProvider('failingWriteProvider')]
    public function test_it_reports_a_failed_cleanup_and_keeps_the_new_result(bool $disk_throws): void
    {
        Storage::fake('local', ['throw' => $disk_throws]);
        // A directory exists for the disk but cannot be deleted as a file.
        Storage::disk('local')->makeDirectory('stale');
        $stack = $this->spyStackChannel();

        $metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit(
            $this->createUpdateBatchWithErrorLog('stale'),
            [['row' => 3, 'message' => 'Product not found']],
        );

        self::assertSame('Product not found', $metadata['last_error']);
        Storage::disk('local')->assertExists((string) $metadata['error_log_path']);
        $stack->shouldHaveReceived('warning')->once();
        $stack->shouldNotHaveReceived('error');
    }

    private function createUpdateBatchWithErrorLog(string $error_log_path): ProductUpdateBatch
    {
        return ProductUpdateBatch::query()->create([
            'source_type' => 'excel_file',
            'source_name' => 'Update File',
            'options'     => ['error_log_path' => $error_log_path],
        ]);
    }

    private function spyStackChannel(): LoggerInterface&MockInterface
    {
        $stack = Mockery::spy(LoggerInterface::class);
        self::assertInstanceOf(LoggerInterface::class, $stack);

        Log::shouldReceive('channel')->with('stack')->andReturn($stack);
        Log::shouldReceive('channel')->andReturn(new NullLogger());

        return $stack;
    }
}
