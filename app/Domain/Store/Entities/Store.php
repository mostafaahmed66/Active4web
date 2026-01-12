<?php

namespace App\Domain\Store\Entities;

class Store
{
    public function __construct(
        public int $id,
        public int $shopkeeperId,
        public string $name
    ) {}
}
