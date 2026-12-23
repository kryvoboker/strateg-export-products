<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Resources\ProductDeletes\ProductDeleteResource;
use App\Filament\Resources\ProductImports\Pages\ListProductImportBatches;
use App\Filament\Resources\ProductImports\ProductImportBatchResource;
use App\Filament\Resources\ProductUpdates\ProductUpdateBatchResource;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Users\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class BatchErrorLogDownloadTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string ERROR_LOG_PATH = 'logs/product-batches/tests/2026/12/batch-1-errors.log';

    private const string ERROR_LOG_CONTENT = 'message=Distinctive row failure';

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');

        $this->owner = $this->createUser('owner');
    }

    /**
     * @param class-string<Resource> $resource
     */
    #[DataProvider('batchTypeProvider')]
    public function test_user_downloads_the_error_log_on_the_batch_page(string $resource): void
    {
        $batch = $this->createBatchWithErrorLog($resource);
        $this->actingAs($this->createUser('colleague'));

        Livewire::test($resource::getPages()['view']->getPage(), ['record' => $batch->getKey()])
            ->assertActionVisible('downloadErrorLog')
            ->callAction('downloadErrorLog')
            ->assertFileDownloaded('batch-1-errors.log', self::ERROR_LOG_CONTENT);
    }

    /**
     * @param class-string<Resource> $resource
     */
    #[DataProvider('batchTypeProvider')]
    public function test_user_downloads_the_error_log_in_the_batch_list(string $resource): void
    {
        $batch = $this->createBatchWithErrorLog($resource);
        $this->actingAs($this->createUser('colleague'));

        Livewire::test($resource::getPages()['index']->getPage())
            ->toggleAllTableColumns()
            ->assertSeeHtml(e("mountTableAction('downloadErrorLog', '{$batch->id}')"))
            ->callAction(TestAction::make('downloadErrorLog')->table($batch))
            ->assertFileDownloaded('batch-1-errors.log', self::ERROR_LOG_CONTENT);
    }

    /**
     * @param class-string<Resource> $resource
     */
    #[DataProvider('batchTypeProvider')]
    public function test_download_is_not_offered_when_the_file_is_missing(string $resource): void
    {
        $batch = $this->createBatchWithErrorLog($resource);
        Storage::disk('local')->delete(self::ERROR_LOG_PATH);
        $this->actingAs($this->owner);

        Livewire::test($resource::getPages()['view']->getPage(), ['record' => $batch->getKey()])
            ->assertActionHidden('downloadErrorLog');

        Livewire::test($resource::getPages()['index']->getPage())
            ->toggleAllTableColumns()
            ->assertSee('batch-1-errors.log')
            ->assertDontSeeHtml(e("mountTableAction('downloadErrorLog'"))
            ->assertActionHidden(TestAction::make('downloadErrorLog')->table($batch));
    }

    /**
     * @param class-string<Resource> $resource
     */
    #[DataProvider('batchTypeProvider')]
    public function test_guest_gets_neither_the_batch_pages_nor_the_file(string $resource): void
    {
        $batch = $this->createBatchWithErrorLog($resource);

        $this->get($resource::getUrl('view', ['record' => $batch]))->assertRedirect(Filament::getLoginUrl());
        $this->get($resource::getUrl('index'))->assertRedirect(Filament::getLoginUrl());

        $file_response = $this->get('/storage/' . self::ERROR_LOG_PATH);
        self::assertContains($file_response->getStatusCode(), [403, 404]);
    }

    /**
     * @return iterable<string, array{class-string<Resource>}>
     */
    public static function batchTypeProvider(): iterable
    {
        yield 'import' => [ProductImportBatchResource::class];
        yield 'update' => [ProductUpdateBatchResource::class];
        yield 'delete' => [ProductDeleteResource::class];
    }

    public function test_owner_deletes_the_import_error_log(): void
    {
        $batch = $this->createBatchWithErrorLog(ProductImportBatchResource::class);
        $this->actingAs($this->owner);

        Livewire::test(ListProductImportBatches::class)
            ->callAction(TestAction::make('deleteErrorLog')->table($batch));

        Storage::disk('local')->assertMissing(self::ERROR_LOG_PATH);
        self::assertNull($batch->refresh()->getErrorLogPath());
    }

    public function test_another_user_cannot_delete_the_import_error_log(): void
    {
        $batch = $this->createBatchWithErrorLog(ProductImportBatchResource::class);
        $this->actingAs($this->createUser('colleague'));

        Livewire::test(ListProductImportBatches::class)
            ->assertActionDisabled(TestAction::make('deleteErrorLog')->table($batch))
            ->call('mountTableAction', 'deleteErrorLog', (string) $batch->id)
            ->call('callMountedAction');

        Storage::disk('local')->assertExists(self::ERROR_LOG_PATH);
        self::assertSame(self::ERROR_LOG_PATH, $batch->refresh()->getErrorLogPath());
    }

    private function createUser(string $name): User
    {
        return User::query()->create([
            'name'      => $name,
            'email'     => $name . '@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
    }

    /**
     * @param class-string<Resource> $resource
     */
    private function createBatchWithErrorLog(string $resource): ProductImportBatch|ProductUpdateBatch|ProductDeleteBatch
    {
        Storage::disk('local')->put(self::ERROR_LOG_PATH, self::ERROR_LOG_CONTENT);

        $batch = $resource::getModel()::query()->create([
            'user_id'     => $this->owner->getKey(),
            'source_name' => 'Failed batch',
            'status'      => 'partial_failed',
            'options'     => ['last_error' => 'Row failed', 'error_log_path' => self::ERROR_LOG_PATH],
        ]);

        self::assertTrue($batch instanceof ProductImportBatch || $batch instanceof ProductUpdateBatch || $batch instanceof ProductDeleteBatch);

        return $batch;
    }
}
