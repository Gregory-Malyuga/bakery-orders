<?php

namespace Domains\Catalog\Application\Queries\Catalog;

use Shared\Bus\BaseQuery;

readonly class GetCatalogQuery implements BaseQuery
{
    public function __construct(
        public ?int $storeId,
        public string $tab,
        public int $page,
        public string $search,
        public string $status = '',
        public string $filter = '',
        public string $sort = '',
    ) {}

    public function matchesStatus(bool $active): bool
    {
        return $this->status === '' || $active === ($this->status === 'active');
    }

    public function matchesText(string ...$fields): bool
    {
        foreach ($fields as $field) {
            if ($this->search === '' || mb_stripos($field, $this->search) !== false) {
                return true;
            }
        }

        return false;
    }
}
