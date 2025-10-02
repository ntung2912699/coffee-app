<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function findByCategory(int $categoryId)
    {
        return $this->model->where('category_id', $categoryId)->get();
    }

    public function allWithAttributes(): Collection
    {
        return Product::with('attributes')->get();
    }

    // Lấy 1 product theo id kèm attributes
    public function findWithAttributes(int $id): ?Product
    {
        return Product::with('attributes')->find($id);
    }

    // Tạo product, có thể kèm file image
    public function create(array $data): Product
    {
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $data['image'] = $this->uploadImage($data['image'], 'products', $data['name'] ?? null);
        }

        return Product::create($data);
    }

    // Cập nhật product
    public function update(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);

        // Upload image mới, xóa image cũ nếu có
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($product->image) {
                Storage::delete('public/products/' . $product->image);
            }
            $data['image'] = $this->uploadImage($data['image'], 'products', $data['name'] ?? null);
        }

        $product->update($data);

        return $product;
    }

//    // Xóa product
//    public function delete(int $id): bool
//    {
//        $product = Product::find($id);
//
//        if (!$product) {
//            return false;
//        }
//
//        // Xóa image nếu có
//        if ($product->image) {
//            Storage::delete('public/products/' . $product->image);
//        }
//
//        // Xóa product (quan hệ attributes nên xóa bảng trung gian ở controller/repository attribute)
//        return $product->delete();
//    }
}
