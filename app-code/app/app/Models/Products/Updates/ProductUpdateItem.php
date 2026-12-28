<?php

declare(strict_types=1);

namespace App\Models\Products\Updates;

use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ProductUpdateItem extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'product_update_batch_id',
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
     * @return BelongsTo<ProductUpdateBatch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductUpdateBatch::class, 'product_update_batch_id');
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
        int $product_update_batch_id,
        int $product_id,
        array $payload = [],
        ?string $status = null
    ): self {
        $existing_item = static::query()
            ->where('product_update_batch_id', $product_update_batch_id)
            ->where('product_id', $product_id)
            ->orderBy('id')
            ->first();

        if ($existing_item instanceof self) {
            return $existing_item;
        }

        return static::query()->create([
            'product_update_batch_id' => $product_update_batch_id,
            'product_id'              => $product_id,
            'payload'                 => $payload,
            'status'                  => $status ?? ProductUpdateItemsStatusEnum::SUCCESSED->value,
            'error_message'           => null,
            'processed_at'            => now(),
        ]);
    }

    public static function resolveLatestUpdateOperationItem(
        int $product_update_batch_id,
        int $product_id,
        int $shop_id
    ): ?self {
        if ($product_update_batch_id <= 0 || $product_id <= 0 || $shop_id <= 0) {
            return null;
        }

        $product_update_item = static::query()
            ->where('product_update_batch_id', $product_update_batch_id)
            ->where('product_id', $product_id)
            ->where('payload->operation', 'update')
            ->where('payload->shop_id', $shop_id)
            ->orderByDesc('id')
            ->first();

        return $product_update_item instanceof self ? $product_update_item : null;
    }

    /**
     * @return array{
     *     total:int,
     *     processing:int,
     *     successed:int,
     *     failed:int
     * }
     */
    public static function resolveStatusCountersByBatchId(int $product_update_batch_id, string $operation = 'update'): array
    {
        if ($product_update_batch_id <= 0) {
            return [
                'total'      => 0,
                'processing' => 0,
                'successed'  => 0,
                'failed'     => 0,
            ];
        }

        /** @var Collection<int, object{status:string,status_total:int}> $status_rows */
        $status_rows = static::query()
            ->selectRaw('status, COUNT(*) AS status_total')
            ->where('product_update_batch_id', $product_update_batch_id)
            ->where('payload->operation', $operation)
            ->groupBy('status')
            ->get();

        return [
            'total'      => integer_value($status_rows->sum('status_total')),
            'processing' => integer_value($status_rows->firstWhere('status', ProductUpdateItemsStatusEnum::PROCESSING->value)->status_total ?? 0),
            'successed'  => integer_value($status_rows->firstWhere('status', ProductUpdateItemsStatusEnum::SUCCESSED->value)->status_total ?? 0),
            'failed'     => integer_value($status_rows->firstWhere('status', ProductUpdateItemsStatusEnum::FAILED->value)->status_total ?? 0),
        ];
    }

    /**
     * The failed items of one operation for the error file of the batch. Reads only the shop ID of the payload,
     * because the payload of an update item holds all its instructions.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function failedAuditDetails(int $product_update_batch_id, string $operation): array
    {
        return static::query()
            ->where('product_update_batch_id', $product_update_batch_id)
            ->where('payload->operation', $operation)
            ->where('status', ProductUpdateItemsStatusEnum::FAILED->value)
            ->orderBy('id')
            ->get(['id', 'product_id', 'payload->shop_id as shop_id', 'status', 'error_message'])
            ->map(static fn (self $item): array => [
                'status'     => $item->status,
                'item_id'    => $item->id,
                'product_id' => $item->product_id,
                'shop_id'    => $item->getAttribute('shop_id'),
                'message'    => filled($item->error_message) ? $item->error_message : 'Unknown error',
            ])
            ->all();
    }
}
