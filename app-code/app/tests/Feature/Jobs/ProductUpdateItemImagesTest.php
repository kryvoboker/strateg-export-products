<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductUpdateItemImagesTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const array SET = ['action' => 'set', 'value' => null];

    private const array DELETE = ['action' => 'delete', 'value' => null];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Http::preventStrayRequests();
        $this->fakeShop();
        $this->createProductInShop(['uk' => true]);
        $this->addImages('a.jpg', 'b.jpg', 'c.jpg');
    }

    /**
     * @param  array<string, array{action: string, value: null}>  $fields
     * @param  array<string, mixed>  $scope
     * @param  list<string>  $expected_images
     * @param  array<string, mixed>  $expected_scope
     */
    #[DataProvider('sentImageProvider')]
    public function test_the_request_changes_only_the_chosen_images(array $fields, array $scope, array $expected_images, array $expected_scope): void
    {
        $item = $this->sendFields(['Image' => $fields], $scope);

        self::assertNull($item->error_message);
        $update = $this->sentUpdates()[0];
        self::assertSame($expected_images, array_column(array_value($update['images']), 'image'));
        self::assertSame(['Image' => $expected_scope], $update['update_scopes']);
        self::assertCount(3, $this->localImages());
    }

    /**
     * @return iterable<string, array{array<string, array{action: string, value: null}>, array<string, mixed>, list<string>, array<string, mixed>}>
     */
    public static function sentImageProvider(): iterable
    {
        $all    = ['a.jpg', 'b.jpg', 'c.jpg'];
        $chosen = ['mode' => 'replace', 'touched_rows' => ['Image' => ['b.jpg', 'c.jpg']]];

        yield 'an item without a choice' => [['image' => self::SET], ['mode' => 'replace'], $all, ['mode' => 'replace']];
        yield 'an item with chosen languages only' => [
            ['image' => self::SET],
            ['mode' => 'replace', 'touched_rows' => ['Description' => ['uk']]],
            $all,
            ['mode' => 'replace'],
        ];
        yield 'update' => [['image' => self::SET, 'sort_order' => self::SET], $chosen, ['b.jpg', 'c.jpg'], ['mode' => 'rows', 'removed' => []]];
        yield 'move' => [['sort_order' => self::SET], $chosen, ['b.jpg', 'c.jpg'], ['mode' => 'rows', 'removed' => []]];
        yield 'delete' => [['image' => self::DELETE], $chosen, [], ['mode' => 'rows', 'removed' => [['image' => 'b.jpg'], ['image' => 'c.jpg']]]];
        yield 'delete with an order' => [
            ['image' => self::DELETE, 'sort_order' => self::SET],
            $chosen,
            [],
            ['mode' => 'rows', 'removed' => [['image' => 'b.jpg'], ['image' => 'c.jpg']]],
        ];
        yield 'delete all without a choice' => [['image' => self::DELETE], ['mode' => 'replace'], $all, ['mode' => 'replace']];
        yield 'a file row' => [
            ['image' => self::SET],
            ['mode' => 'rows', 'touched_rows' => ['Image' => ['old.jpg', 'b.jpg']]],
            ['b.jpg'],
            ['mode' => 'rows', 'removed' => [['image' => 'old.jpg']]],
        ];
    }

    public function test_chosen_images_do_not_limit_the_other_lists(): void
    {
        $this->sendFields(
            ['Image' => ['image' => self::SET], 'Special' => ['price' => self::DELETE]],
            ['mode' => 'replace', 'touched_rows' => ['Image' => ['b.jpg']]],
        );

        self::assertSame(
            ['Image' => ['mode' => 'rows', 'removed' => []], 'Special' => ['mode' => 'replace']],
            $this->sentUpdates()[0]['update_scopes'],
        );
    }
}
