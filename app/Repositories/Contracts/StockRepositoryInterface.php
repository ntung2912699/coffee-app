<?php

namespace App\Repositories\Contracts;

interface StockRepositoryInterface extends BaseRepositoryInterface
{
    public function getByProduct($productId);
}
