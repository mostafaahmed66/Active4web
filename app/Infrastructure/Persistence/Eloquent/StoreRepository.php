<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Store\Repositories\StoreRepositoryInterface;
use App\Models\Store;

class StoreRepository implements StoreRepositoryInterface
{
    public function findById(int $id): ?Store
    {
        return Store::find($id);
    }

    public function all(): iterable
    {
        return Store::all();
    }
}
