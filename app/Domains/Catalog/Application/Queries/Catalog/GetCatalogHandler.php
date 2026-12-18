<?php

namespace Domains\Catalog\Application\Queries\Catalog;

use Domains\Catalog\Application\Data\CatalogPageData;
use Domains\Catalog\Application\Repositories\CatalogReadRepositoryInterface;
use Domains\Order\Application\OrderCutoff;
use Domains\Order\Application\Repositories\OrderRepositoryInterface;
use Domains\StoreAccount\Application\Queries\ListAll\ListStoreAccountsHandler;
use Domains\StoreAccount\Application\Queries\ListAll\ListStoreAccountsQuery;
use Shared\Bus\QueryHandlerInterface;

readonly class GetCatalogHandler implements QueryHandlerInterface
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private ListStoreAccountsHandler $storeAccounts,
        private OrderCutoff $cutoff,
        private CatalogReadRepositoryInterface $repository,
    ) {}

    public function handle(object $message): CatalogPageData
    {
        assert($message instanceof GetCatalogQuery);

        $tab = $message->tab;
        $clients = $tab === 'accounts';
        $people = $clients || $tab === 'employees';
        $stores = $this->orders->stores();
        $products = $this->orders->products();
        $selectedStore = (int) ($message->storeId ?? $stores->first()?->id);
        abort_if($selectedStore && ! $stores->contains('id', $selectedStore), 404);
        $showPrices = $tab === 'prices' && $selectedStore > 0;
        $prices = $showPrices ? $this->orders->prices($selectedStore, true, false) : [];
        $unavailableProducts = $showPrices ? $this->repository->unavailableProducts($selectedStore) : [];
        $storeOwners = $clients ? $this->repository->storeOwners() : [];
        $accounts = [];
        $count = 0;

        if ($people) {
            $matchingIds = $clients && $message->search !== ''
                ? $stores->filter(fn ($store): bool => $message->matchesText($store->name, $store->address))
                    ->modelKeys()
                : [];
            foreach ($this->storeAccounts->handle(new ListStoreAccountsQuery)->accounts as $account) {
                $ids = $account['store_ids'];
                if ($account['role'] !== ($clients ? 'user' : 'baker')
                    || ! $message->matchesStatus($account['status'] === 'verify')
                    || (! $message->matchesText($account['email'], $account['name'])
                        && ! array_intersect($ids, $matchingIds))) {
                    continue;
                }
                if ($clients && ! match ($message->filter) {
                    'linked' => count($ids) > 0,
                    'unlinked' => $ids === [],
                    'shared' => count($ids) > 1,
                    default => true,
                }) {
                    continue;
                }
                $accounts[] = $account;
            }
            $field = $message->sort === 'email' ? 'email' : 'name';
            $direction = $message->sort === 'reverse' ? -1 : 1;
            usort($accounts, static fn (array $a, array $b): int => $direction *
                strnatcmp(mb_strtolower($a[$field]), mb_strtolower($b[$field])));
            $count = count($accounts);
        } elseif ($tab === 'stores') {
            $stores = $stores->filter(fn ($store): bool => $message->matchesStatus($store->is_active)
                && $message->matchesText($store->name, $store->address)
                && match ($message->filter) {
                    'cash' => ! $store->is_cashless,
                    'cashless' => $store->is_cashless,
                    default => true,
                });
            if ($message->sort !== '') {
                $stores = $stores->sortBy(
                    fn ($s) => mb_strtolower($s->name),
                    SORT_NATURAL,
                    $message->sort === 'reverse',
                );
            }
            $count = $stores->count();
        } elseif ($tab === 'products' || $tab === 'prices') {
            $products = $products->filter(fn ($product): bool => $message->matchesStatus($product->is_active)
                && $message->matchesText($product->name)
                && match ($message->filter) {
                    'new' => $product->is_new,
                    'regular' => ! $product->is_new,
                    'available' => isset($prices[$product->id]) && ! isset($unavailableProducts[$product->id]),
                    'excluded' => isset($unavailableProducts[$product->id]),
                    'unpriced' => ! isset($prices[$product->id]),
                    default => true,
                });
            if ($message->sort !== '') {
                $products = $products->sortBy(
                    fn ($p) => mb_strtolower($p->name),
                    SORT_NATURAL,
                    $message->sort === 'reverse',
                );
            }
            $count = $products->count();
        }
        $perPage = $people ? 8 : 20;
        $pageCount = $people || $tab === 'stores' ? max(1, (int) ceil($count / $perPage)) : 1;
        $page = min($message->page, $pageCount);
        $visibleStores = $stores->forPage($page, $perPage);
        $visibleAccounts = array_slice($accounts, ($page - 1) * $perPage, $perPage);

        return new CatalogPageData(
            $stores,
            $visibleStores,
            $products,
            $selectedStore,
            $accounts,
            $visibleAccounts,
            $storeOwners,
            $unavailableProducts,
            $tab,
            $page,
            $pageCount,
            $message,
            $count,
            $prices,
            $showPrices ? $this->orders->minimums($selectedStore) : [],
            $this->cutoff->time(),
        );
    }
}
