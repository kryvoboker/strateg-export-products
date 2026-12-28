<?php

declare(strict_types=1);

namespace App\Models\Products\Deletes;

use App\Enums\Product\Delete\ProductDeleteItemsStatusEnum;
use App\Models\Products\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ProductDeleteItem extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'product_delete_batch_id',
        'product_id',
        'payload',
        'status',
        'error_message',
        'processed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'processed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ProductDeleteBatch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductDeleteBatch::class, 'product_delete_batch_id');
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getPayloadValue(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->payload ?? [], $key, $default);
    }

    public function getSourceRowNumber(): ?int
    {
        $row_number = $this->getPayloadValue('source_meta.row_number');
        if (! is_numeric($row_number)) {
            return null;
        }

        return (int) $row_number;
    }

    public function getSourceFilePath(): ?string
    {
        $source_file_path = Str::trim(string_value($this->getPayloadValue('source_meta.path', '')));

        return $source_file_path === '' ? null : $source_file_path;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function ensureBatchProductItem(
        int $product_delete_batch_id,
        int $product_id,
        array $payload = [],
        ?string $status = null
    ): self {
        $existing_item = static::query()
            ->where('product_delete_batch_id', $product_delete_batch_id)
            ->where('product_id', $product_id)
            ->orderByDesc('id')
            ->first();

        if ($existing_item instanceof self) {
            return $existing_item;
        }

        return static::query()->create([
            'product_delete_batch_id' => $product_delete_batch_id,
            'product_id'              => $product_id,
            'payload'                 => $payload,
            'status'                  => $status ?? ProductDeleteItemsStatusEnum::NEW->value,
            'error_message'           => null,
            'processed_at'            => null,
        ]);
    }

    public static function resolveLatestDeleteOperationItem(
        int $product_delete_batch_id,
        int $product_id,
        int $shop_id
    ): ?self {
        if ($product_delete_batch_id <= 0 || $product_id <= 0 || $shop_id <= 0) {
            return null;
        }

        $product_delete_item = static::query()
            ->where('product_delete_batch_id', $product_delete_batch_id)
            ->where('product_id', $product_id)
            ->whereRaw("(payload->>'operation') = 'delete'")
            ->whereRaw("(payload->>'shop_id')::int = ?", [$shop_id])
            ->orderByDesc('id')
            ->first();

        return $product_delete_item instanceof self ? $product_delete_item : null;
    }

    /**
     * @return array{
     *     total:int,
     *     processing:int,
     *     deleted:int,
     *     failed:int
     * }
     */
    public static function resolveStatusCountersByBatchId(int $product_delete_batch_id): array
    {
        if ($product_delete_batch_id <= 0) {
            return [
                'total'      => 0,
                'processing' => 0,
                'deleted'    => 0,
                'failed'     => 0,
            ];
        }

        $status_rows = static::query()
            ->selectRaw('status, COUNT(*) AS status_total')
            ->where('product_delete_batch_id', $product_delete_batch_id)
            ->groupBy('status')
            ->get();

        return [
            'total'      => integer_value($status_rows->sum('status_total')),
            'processing' => integer_value($status_rows->firstWhere('status', ProductDeleteItemsStatusEnum::PROCESSING->value)->status_total ?? 0),
            'deleted'    => integer_value($status_rows->firstWhere('status', ProductDeleteItemsStatusEnum::DELETED->value)->status_total ?? 0),
            'failed'     => integer_value($status_rows->firstWhere('status', ProductDeleteItemsStatusEnum::FAILED->value)->status_total ?? 0),
        ];
    }

    /**
     * The failed items for the error file of the batch, with the file row when the item has one.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function failedAuditDetails(int $product_delete_batch_id): array
    {
        return static::query()
            ->where('product_delete_batch_id', $product_delete_batch_id)
            ->where('status', ProductDeleteItemsStatusEnum::FAILED->value)
            ->orderBy('id')
            ->get(['id', 'product_id', 'payload', 'status', 'error_message'])
            ->map(static fn (self $item): array => [
                'status'      => $item->status,
                'item_id'     => $item->id,
                'product_id'  => $item->product_id,
                'shop_id'     => $item->getPayloadValue('shop_id'),
                'sheet'       => $item->getSourceRowNumber() === null ? null : 'Product',
                'row'         => $item->getSourceRowNumber(),
                'source_path' => $item->getSourceFilePath(),
                'message'     => filled($item->error_message) ? $item->error_message : 'Unknown error',
            ])
            ->all();
    }
}
