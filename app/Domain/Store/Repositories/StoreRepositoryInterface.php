<?php

namespace App\Domain\Store\Repositories;

use App\Models\Store;

interface StoreRepositoryInterface
{
    public function findById(int $id): ?Store;

    public function all(): iterable;
}
