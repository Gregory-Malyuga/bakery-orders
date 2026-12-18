<?php

namespace Domains\Product\Infrastructure\Repositories;

use Domains\Product\Application\Repositories\ProductRepositoryInterface;
use Domains\Product\Domain\Models\Product;
use Domains\StoreProductMinimum\Application\Repositories\StoreProductMinimumRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly StoreProductMinimumRepositoryInterface $minimums,
    ) {}

    public function photo(int $id): ?string
    {
        $value = DB::table('bakery_product_photos')->where('product_id', $id)->value('jpeg_base64');

        return is_string($value) ? base64_decode($value) : null;
    }

    public function saveNovelty(
        int $id,
        bool $published,
        ?string $description,
        ?string $jpeg,
        bool $remove,
    ): void {
        DB::transaction(function () use ($id, $published, $description, $jpeg, $remove): void {
            $product = Product::query()->lockForUpdate()->findOrFail($id);
            $product->is_new = $published;
            $product->new_description = $description;
            if ($jpeg !== null) {
                DB::table('bakery_product_photos')->updateOrInsert(
                    ['product_id' => $id],
                    ['jpeg_base64' => base64_encode($jpeg)],
                );
                $product->has_photo = true;
            } elseif ($remove) {
                DB::table('bakery_product_photos')->where('product_id', $id)->delete();
                $product->has_photo = false;
            }
            $product->save();
        });
    }

    public function packagingMode(int $id): ?string
    {
        $mode = Product::query()->whereKey($id)->value('packaging_mode');

        return is_string($mode) ? $mode : null;
    }

    public function save(?int $id, array $changes, int $minimumForPackaging): void
    {
        DB::transaction(function () use ($id, $changes, $minimumForPackaging): void {
            Product::query()->updateOrCreate(['id' => $id], $changes);

            if ($id !== null) {
                $this->minimums->normalizeForProduct($id, $minimumForPackaging);
            }
        });
    }
}
