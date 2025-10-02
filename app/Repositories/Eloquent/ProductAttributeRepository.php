<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductAttribute;
use App\Repositories\Contracts\ProductAttributeRepositoryInterface;

class ProductAttributeRepository extends BaseRepository implements ProductAttributeRepositoryInterface
{
    public function __construct(ProductAttribute $model)
    {
        parent::__construct($model);
    }

    /**
     * Tạo liên kết product ↔ attribute
     */
    public function create(array $data)
    {
        return ProductAttribute::create($data);
    }

    /**
     * Xóa tất cả attribute liên kết với 1 product
     */
    public function deleteByProductId(int $productId): int
    {
        return ProductAttribute::where('product_id', $productId)->delete();
    }

    /**
     * Lấy các attribute theo product_id
     */
    public function getByProductId(int $productId)
    {
        return ProductAttribute::where('product_id', $productId)->pluck('attribute_id')->toArray();
    }
}
