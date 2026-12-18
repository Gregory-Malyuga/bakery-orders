<?php

namespace Domains\Production\Application;

use Domains\Order\Domain\Models\Order;
use Domains\Product\Domain\Models\Product;
use Domains\Production\Application\Data\ProductionDashboardData;
use Illuminate\Database\Eloquent\Collection;

/** @phpstan-import-type ProductionResult from ProductionDashboardData */
readonly class ProductionPlan
{
    public function __construct(private ProductionCalculator $production) {}

    /**
     * @param  Collection<int, Order>  $orders
     * @param  Collection<int, Product>  $products
     * @return array{array<int,array<int,int>>,array<int,int>,int,ProductionResult}
     */
    public function build(Collection $orders, Collection $products): array
    {
        $quantities = [];
        $totals = [];
        $productsById = $products->keyBy('id');
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $quantities[$item->product_id][$order->bakery_id] =
                    ($quantities[$item->product_id][$order->bakery_id] ?? 0) + $item->quantity;
                $totals[$item->product_id] = ($totals[$item->product_id] ?? 0) + $item->quantity;
            }
        }
        $productionQuantities = [];
        $productionProductIds = [];
        foreach ($totals as $productId => $quantity) {
            $product = $productsById->get($productId);
            if ($product === null) {
                continue;
            }
            $name = $product->name;
            $productionQuantities[$name] = ($productionQuantities[$name] ?? 0) + $quantity;
            $productionProductIds[$name] = (int) $productId;
        }
        $production = $this->production->calculate($productionQuantities, $productionProductIds);
        $productionTotal = array_sum($totals);

        return [$quantities, $totals, $productionTotal, $production];
    }
}
