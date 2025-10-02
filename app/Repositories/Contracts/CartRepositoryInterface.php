<?php

namespace App\Repositories\Contracts;

interface CartRepositoryInterface extends BaseRepositoryInterface
{
    public function getByUser($userId);
}
