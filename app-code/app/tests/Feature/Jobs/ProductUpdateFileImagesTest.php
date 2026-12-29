<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\Updates\ProductUpdateItem;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductUpdateFileImagesTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();
        Http::preventStrayRequests();
        $this->createProductInShop(['uk' => true]);
    }

    /**
     * @param  list<string>  $paths
     * @param  array<string, string>  $row
     * @param  list<array{string, int}>  $expected_images
     * @param  list<string>|null  $expected_paths
     */
    #[DataProvider('changedImageProvider')]
    public function test_a_row_changes_the_named_image(array $paths, array $row, array $expected_images, ?array $expected_paths): void
    {
        $this->addImages(...$paths);

        $item = $this->prepareFile(['Image' => $row])[0];

        self::assertNull($item->error_message);
        self::assertSame($expected_images, $this->localImages());
        self::assertSame($expected_paths, $item->getPayloadValue('touched_rows.Image'));
    }

    /**
     * @return iterable<string, array{list<string>, array<string, string>, list<array{string, int}>, list<string>|null}>
     */
    public static function changedImageProvider(): iterable
    {
        $paths = ['a.jpg', 'b.jpg'];

        yield 'replace' => [$paths, ['Current Image' => ' b.jpg ', 'Image' => 'c.jpg'], [['a.jpg', 1], ['c.jpg', 2]], ['b.jpg', 'c.jpg']];
        yield 'replace and move' => [$paths, ['Current Image' => 'b.jpg', 'Image' => 'c.jpg', 'Sort Order' => '7'], [['a.jpg', 1], ['c.jpg', 7]], ['b.jpg', 'c.jpg']];
        yield 'the same path moves' => [$paths, ['Current Image' => 'b.jpg', 'Image' => 'b.jpg', 'Sort Order' => '7'], [['a.jpg', 1], ['b.jpg', 7]], ['b.jpg']];
        yield 'delete' => [$paths, ['Current Image' => 'b.jpg', 'Image' => 'x', 'Sort Order' => 'word'], [['a.jpg', 1]], ['b.jpg']];
        yield 'move' => [$paths, ['Current Image' => 'b.jpg', 'Image' => '', 'Sort Order' => '5'], [['a.jpg', 1], ['b.jpg', 5]], ['b.jpg']];
        yield 'clear the order' => [$paths, ['Current Image' => 'b.jpg', 'Sort Order' => 'x'], [['a.jpg', 1], ['b.jpg', 0]], ['b.jpg']];
        yield 'nothing to change' => [$paths, ['Current Image' => 'b.jpg', 'Image' => '', 'Sort Order' => ''], [['a.jpg', 1], ['b.jpg', 2]], null];
        yield 'empty row' => [$paths, ['Current Image' => '', 'Image' => '', 'Sort Order' => ''], [['a.jpg', 1], ['b.jpg', 2]], null];
        yield 'add' => [$paths, ['Current Image' => '', 'Image' => 'c.jpg', 'Sort Order' => '3'], [['a.jpg', 1], ['b.jpg', 2], ['c.jpg', 3]], ['c.jpg']];
        yield 'add without the column' => [$paths, ['Image' => 'c.jpg'], [['a.jpg', 1], ['b.jpg', 2], ['c.jpg', 0]], ['c.jpg']];
        yield 'add the first image' => [[], ['Image' => 'c.jpg'], [['c.jpg', 0]], ['c.jpg']];
        yield 'an added path that exists' => [$paths, ['Image' => 'b.jpg', 'Sort Order' => '4'], [['a.jpg', 1], ['b.jpg', 4]], ['b.jpg']];
        yield 'an added path that exists keeps its order' => [$paths, ['Image' => 'b.jpg'], [['a.jpg', 1], ['b.jpg', 2]], ['b.jpg']];
        yield 'a repeated path is replaced once' => [['a.jpg', 'b.jpg', 'b.jpg'], ['Current Image' => 'b.jpg', 'Image' => 'c.jpg'], [['a.jpg', 1], ['c.jpg', 2]], ['b.jpg', 'c.jpg']];
        yield 'a repeated path is deleted' => [['b.jpg', 'a.jpg', 'b.jpg'], ['Current Image' => 'b.jpg', 'Image' => 'x'], [['a.jpg', 2]], ['b.jpg']];
        yield 'a repeated path is moved' => [['b.jpg', 'b.jpg'], ['Current Image' => 'b.jpg', 'Sort Order' => '9'], [['b.jpg', 9], ['b.jpg', 9]], ['b.jpg']];
    }

    /**
     * @param  array<string, string>  $row
     */
    #[DataProvider('failedImageProvider')]
    public function test_a_row_that_names_no_usable_image_fails_and_changes_nothing(array $row, string $expected_error): void
    {
        $this->addImages('a.jpg', 'b.jpg');

        $item = $this->prepareFile(['Product' => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id, 'Quantity' => '50'], 'Image' => $row])[0];

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $item->status);
        self::assertStringContainsString($expected_error, (string) $item->error_message);
        self::assertSame([['a.jpg', 1], ['b.jpg', 2]], $this->localImages());
        self::assertSame(1, (int) $this->product->refresh()->quantity);
    }

    /**
     * @return iterable<string, array{array<string, string>, string}>
     */
    public static function failedImageProvider(): iterable
    {
        yield 'delete without a current image' => [['Image' => 'x'], 'Current Image'];
        yield 'order without a current image' => [['Sort Order' => '5'], 'Current Image'];
        yield 'cleared order without a current image' => [['Image' => '', 'Sort Order' => 'x'], 'Current Image'];
        yield 'unknown current image' => [['Current Image' => 'z.jpg', 'Image' => 'c.jpg'], 'z.jpg'];
        yield 'unknown current image alone' => [['Current Image' => 'z.jpg'], 'z.jpg'];
        yield 'other letter case' => [['Current Image' => 'B.jpg', 'Image' => 'c.jpg'], 'B.jpg'];
        yield 'an x as the current image' => [['Current Image' => 'x', 'Image' => 'c.jpg'], '"x"'];
        yield 'replacement by another image of the product' => [['Current Image' => 'b.jpg', 'Image' => 'a.jpg'], 'a.jpg'];
        yield 'order that is not a number' => [['Current Image' => 'b.jpg', 'Sort Order' => 'word'], 'word'];
    }

    /**
     * @param  list<array<string, string>>  $rows
     * @param  list<array{list<string>, list<string>}>  $expected_requests  For each request: sent and removed paths.
     */
    #[DataProvider('fileProvider')]
    public function test_each_row_sends_only_its_image(array $rows, array $expected_requests): void
    {
        $this->addImages('a.jpg', 'b.jpg');
        $this->fakeShop();

        foreach ($this->prepareFile(...array_map(static fn (array $row): array => ['Image' => $row], $rows)) as $item) {
            self::assertInstanceOf(ProductUpdateItem::class, $item);
            self::assertNull($item->error_message);
            self::assertNull($this->sendPreparedItem($item)->error_message);
        }

        $updates = $this->sentUpdates();
        self::assertSame($expected_requests, array_map(static fn (array $update): array => [
            array_column(array_value($update['images'] ?? []), 'image'),
            array_column(array_value(data_get($update, 'update_scopes.Image.removed')), 'image'),
        ], $updates));
        self::assertSame(array_fill(0, count($rows), 'rows'), array_map(
            static fn (array $update): mixed => data_get($update, 'update_scopes.Image.mode'),
            $updates,
        ));
        self::assertStringNotContainsString('current_image', (string) json_encode($updates));
    }

    /**
     * @return iterable<string, array{list<array<string, string>>, list<array{list<string>, list<string>}>}>
     */
    public static function fileProvider(): iterable
    {
        yield 'replace' => [[['Current Image' => 'b.jpg', 'Image' => 'c.jpg']], [[['c.jpg'], ['b.jpg']]]];
        yield 'delete' => [[['Current Image' => 'b.jpg', 'Image' => 'x']], [[[], ['b.jpg']]]];
        yield 'move' => [[['Current Image' => 'b.jpg', 'Sort Order' => '5']], [[['b.jpg'], []]]];
        yield 'add' => [[['Image' => 'c.jpg']], [[['c.jpg'], []]]];
        yield 'two images' => [
            [['Current Image' => 'a.jpg', 'Image' => 'c.jpg'], ['Current Image' => 'b.jpg', 'Image' => 'd.jpg']],
            [[['c.jpg'], ['a.jpg']], [['d.jpg'], ['b.jpg']]],
        ];
        // The rows are prepared before the first request, so the first one already knows that `c.jpg` is gone again.
        yield 'a chain' => [
            [['Current Image' => 'a.jpg', 'Image' => 'c.jpg'], ['Current Image' => 'c.jpg', 'Image' => 'd.jpg']],
            [[[], ['a.jpg', 'c.jpg']], [['d.jpg'], ['c.jpg']]],
        ];
    }
}
