<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\ProductAttributeRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Constants\CommonConstant;
use Exception;

class ProductController extends Controller
{
    protected ProductRepositoryInterface $products;
    protected ProductAttributeRepositoryInterface $attributes;
    protected MessageRepositoryInterface $messages;

    public function __construct(
        ProductRepositoryInterface $products,
        ProductAttributeRepositoryInterface $attributes,
        MessageRepositoryInterface $messages
    ) {
        $this->products = $products;
        $this->attributes = $attributes;
        $this->messages = $messages;
    }

    public function index()
    {
        try {
            $data = $this->products->allWithAttributes(); // product + attribute ids

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $data,
                'message'   => $this->messages->getMessageByCode('0200') // "Thành công"
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0500')
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|unique:products,name',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status'      => 'required|in:0,1',
            'attributes'  => 'nullable|array',
            'attributes.*'=> 'integer|exists:attributes,id'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $validator->errors()->first()
            ], 422);
        }

        try {
            $data = $request->only([
                'category_id',
                'name',
                'description',
                'price',
                'stock',
                'image',
                'status']);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image');
            }

            $product = $this->products->create($data); // BaseRepository sẽ tự upload


            // Lưu liên kết attribute nếu có
            if ($request->filled('attributes') && is_array($request->attributes)) {
                dd($request->attributes);
                foreach ($request->attributes as $attrId) {
                    $this->attributes->create([
                        'product_id'   => $product->id,
                        'attribute_id' => $attrId
                    ]);
                }
            }

            $productWithAttributes = $this->products->findWithAttributes($product->id);

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $productWithAttributes,
                'message'   => $this->messages->getMessageByCode('0201') // "Tạo sản phẩm thành công"
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
//                'message'   => $this->messages->getMessageByCode('0404')
                'message'   => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $product = $this->products->findWithAttributes($id);

            if (!$product) {
                return response()->json([
                    'result_cd' => CommonConstant::ERROR,
                    'body'      => null,
                    'message'   => $this->messages->getMessageByCode('0404')
                ], 404);
            }

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $product,
                'message'   => $this->messages->getMessageByCode('0200')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0500')
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $rules = $request->isMethod('put')
            ? [
                'category_id' => 'required|exists:categories,id',
                'name'        => 'required|string|unique:products,name,' . $id,
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'status'      => 'required|in:0,1',
                'attributes'  => 'nullable|array',
                'attributes.*'=> 'integer|exists:attributes,id'
            ]
            : [
                'category_id' => 'sometimes|exists:categories,id',
                'name'        => 'sometimes|string|unique:products,name,' . $id,
                'description' => 'sometimes|string',
                'price'       => 'sometimes|numeric|min:0',
                'stock'       => 'sometimes|integer|min:0',
                'image'       => 'sometimes|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'status'      => 'sometimes|in:0,1',
                'attributes'  => 'sometimes|array',
                'attributes.*'=> 'integer|exists:attributes,id'
            ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $validator->errors()->first()
            ], 422);
        }

        try {
            $data = $request->only(['name','price','stock','status','category_id']);

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image');
            }

            $product = $this->products->update($id, $data);

            // Xử lý attributes
            if ($request->has('attributes')) {
                $this->attributes->deleteByProductId($id);
                foreach ($request->attributes as $attrId) {
                    $this->attributes->create([
                        'product_id'   => $id,
                        'attribute_id' => $attrId
                    ]);
                }
            }

            $productWithAttributes = $this->products->findWithAttributes($id);

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $productWithAttributes,
                'message'   => $this->messages->getMessageByCode('0202') // "Cập nhật thành công"
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0500')
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            // Xóa attribute trước
            $this->attributes->deleteByProductId($id);

            $deleted = $this->products->delete($id);

            if (!$deleted) {
                return response()->json([
                    'result_cd' => CommonConstant::ERROR,
                    'body'      => null,
                    'message'   => $this->messages->getMessageByCode('0404')
                ], 404);
            }

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0203') // "Xóa thành công"
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0500')
            ], 500);
        }
    }
}
