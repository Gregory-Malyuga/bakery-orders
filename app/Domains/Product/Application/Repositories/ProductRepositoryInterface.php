<?php

namespace Domains\Product\Application\Repositories;

interface ProductRepositoryInterface
{
    public function photo(int $id): ?string;

    public function saveNovelty(
        int $id,
        bool $published,
        ?string $description,
        ?string $jpeg,
        bool $remove,
    ): void;

    public function packagingMode(int $id): ?string;

    /** @param array<string, mixed> $changes */
    public function save(?int $id, array $changes, int $minimumForPackaging): void;
}
