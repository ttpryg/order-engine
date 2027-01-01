<?php

declare(strict_types=1);

namespace Ttpryg\OrderEngine\ValueObjects;

/**
 * Hasil satu halaman kueri beserta metadata paginasi.
 *
 * @template T
 */
final readonly class PaginatedResult
{
    /**
     * @param  list<T>  $items
     */
    public function __construct(
        public array $items,
        public int $page,
        public int $perPage,
        public int $total,
        public int $totalPages
    ) {}

    public function hasMore(): bool
    {
        return $this->page < $this->totalPages;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }
}
