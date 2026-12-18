<?php

namespace Domains\Production\Presentation\Http\Controllers;

use Domains\DeliverySchedule\Application\DeliveryCalendar;
use Domains\Order\Application\Repositories\OrderRepositoryInterface;
use Domains\Production\Application\Data\ProductionDashboardData;
use Domains\Production\Application\ProductionPlan;
use Domains\Production\Application\Queries\Dashboard\ProductionDashboardHandler;
use Domains\Production\Application\Queries\Dashboard\ProductionDashboardQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

readonly class ProductionDashboardController
{
    public function __construct(private ProductionDashboardHandler $dashboard, private DeliveryCalendar $calendar) {}

    public function baker(Request $request, OrderRepositoryInterface $orders, ProductionPlan $plan): View
    {
        $tab = $request->query('tab', 'production');
        abort_unless(in_array($tab, ['production', 'prep'], true), 404);
        $date = $this->calendar->tomorrow();
        $products = $orders->products();
        [, $totals, $productionTotal, $production] = $plan->build($orders->orders($date), $products);
        $lines = [];
        foreach ($products as $product) {
            if (isset($totals[$product->id])) {
                $lines[] = ['name' => $product->name, 'quantity' => $totals[$product->id]];
            }
        }

        return view('bakery.baker', compact('date', 'tab', 'lines', 'productionTotal', 'production'));
    }

    public function index(Request $request): View
    {
        /** @var array{date?:string,tab?:string,page?:int|string} $input */
        $input = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'tab' => ['nullable', 'in:orders,production,packaging,labels,prep'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        return $this->renderDashboard(
            $this->dashboard->handle(
                new ProductionDashboardQuery(
                    $input['date'] ?? $this->calendar->tomorrow(),
                    $input['tab'] ?? 'orders',
                    isset($input['page']) ? (int) $input['page'] : 1,
                ),
            ),
        );
    }

    private function renderDashboard(ProductionDashboardData $data): View
    {
        return view('bakery.admin', $data->viewData());
    }
}
