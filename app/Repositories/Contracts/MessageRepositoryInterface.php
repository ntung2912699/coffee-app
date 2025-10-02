<?php

namespace App\Repositories\Contracts;

interface MessageRepositoryInterface extends BaseRepositoryInterface
{
    public function getByCode(string $code);
    public function getMessageByCode(string $code);
}
