<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Constants\CommonConstant;
use Exception;

class CategoryController extends Controller
{
    protected CategoryRepositoryInterface $categories;
    protected MessageRepositoryInterface $messages;

    public function __construct(
        CategoryRepositoryInterface $categories,
        MessageRepositoryInterface $messages
    ) {
        $this->categories = $categories;
        $this->messages = $messages;
    }

    public function index()
    {
        try {
            $data = $this->categories->all();

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body' => $data,
                'message' => $this->messages->getMessageByCode('0100') // "Thành công"
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body' => null,
                'message' => $this->messages->getMessageByCode('0500') // "Lỗi hệ thống"
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:categories,name',
            'status'     => 'required|in:0,1',
            'sort_order' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $validator->errors()->first()
            ], 422);
        }

        try {
            $data = $request->only(['name', 'status', 'sort_order']);
            $data['slug'] = Str::slug($request->name);

            $category = $this->categories->create($data);

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $category,
                'message'   => $this->messages->getMessageByCode('0100') // "Tạo thành công"
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0404')
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $category = $this->categories->find($id);

            if (!$category) {
                return response()->json([
                    'result_cd' => CommonConstant::ERROR,
                    'body'      => null,
                    'message'   => $this->messages->getMessageByCode('0404') // "Không tìm thấy"
                ], 404);
            }

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $category,
                'message'   => $this->messages->getMessageByCode('0100')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0404')
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $rules = $request->isMethod('put')
            ? [
                'name'       => 'required|string|unique:categories,name,' . $id,
                'status'     => 'required|in:0,1',
                'sort_order' => 'nullable|integer'
            ]
            : [
                'name'       => 'sometimes|string|unique:categories,name,' . $id,
                'status'     => 'sometimes|in:0,1',
                'sort_order' => 'sometimes|integer'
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
            $data = $request->only(['name', 'status', 'sort_order']);

            if ($request->has('name')) {
                $data['slug'] = Str::slug($request->name);
            }

            $category = $this->categories->update($id, $data);

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => $category,
                'message'   => $this->messages->getMessageByCode('0102')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0404')
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->categories->delete($id);

            if (!$deleted) {
                return response()->json([
                    'result_cd' => CommonConstant::ERROR,
                    'body'      => null,
                    'message'   => $this->messages->getMessageByCode('0405')
                ], 404);
            }

            return response()->json([
                'result_cd' => CommonConstant::SUCCESS,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0103') // "Xóa thành công"
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result_cd' => CommonConstant::ERROR,
                'body'      => null,
                'message'   => $this->messages->getMessageByCode('0404')
            ], 500);
        }
    }
}
