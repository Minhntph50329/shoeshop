<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Attribute\StoreAttributeRequest;
use App\Http\Requests\Api\Admin\Attribute\UpdateAttributeRequest;
use App\Http\Requests\Api\Admin\Attribute\StoreAttributeValueRequest;
use App\Http\Resources\Admin\AttributeResource;
use App\Http\Resources\Admin\AttributeValueResource;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttributeController extends Controller
{
    /**
     * Danh sách thuộc tính
     */
    public function index(Request $request): JsonResponse
    {
        $query = Attribute::with(['values' => function ($q) {
            $q->latest();
        }])->withCount('values');

        // Tìm kiếm theo tên
        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where('name', 'like', "%{$search}%");
        }

        // Lọc theo thuộc tính biến thể (is_variant: 1/0)
        if ($request->filled('is_variant')) {
            $val = $request->input('is_variant');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_variant', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_variant', 0);
            }
        }

        // Lọc theo trạng thái hoạt động (is_active: 1/0)
        if ($request->filled('is_active')) {
            $val = $request->input('is_active');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_active', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_active', 0);
            }
        }

        // Lấy tất cả (không phân trang nếu all = true)
        if ($request->boolean('all')) {
            $attributes = $query->latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách thuộc tính thành công.',
                'data'    => AttributeResource::collection($attributes)
            ]);
        }

        // Phân trang mặc định
        $perPage = (int) $request->input('per_page', 10);
        $attributes = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách thuộc tính thành công.',
            'data'    => AttributeResource::collection($attributes),
            'meta'    => [
                'current_page' => $attributes->currentPage(),
                'last_page'    => $attributes->lastPage(),
                'per_page'     => $attributes->perPage(),
                'total'        => $attributes->total(),
            ]
        ]);
    }

    /**
     * Chi tiết một thuộc tính
     */
    public function show($id): JsonResponse
    {
        $attribute = Attribute::with(['values' => function ($q) {
            $q->latest();
        }])
        ->withCount('values')
        ->find($id);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thuộc tính yêu cầu.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin thuộc tính thành công.',
            'data'    => new AttributeResource($attribute)
        ]);
    }

    /**
     * Tạo thuộc tính mới
     */
    public function store(StoreAttributeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_variant'] = $request->boolean('is_variant', true);
        $data['is_active']  = $request->boolean('is_active', true);

        $attribute = Attribute::create($data);
        $attribute->load('values');

        return response()->json([
            'success' => true,
            'message' => 'Tạo thuộc tính mới thành công.',
            'data'    => new AttributeResource($attribute)
        ], 201);
    }

    /**
     * Cập nhật thuộc tính
     */
    public function update(UpdateAttributeRequest $request, $id): JsonResponse
    {
        $attribute = Attribute::find($id);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thuộc tính cần cập nhật.'
            ], 404);
        }

        $data = $request->validated();
        if ($request->has('is_variant')) {
            $data['is_variant'] = $request->boolean('is_variant');
        }
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $attribute->update($data);
        $attribute->load('values');

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thuộc tính thành công.',
            'data'    => new AttributeResource($attribute)
        ]);
    }

    /**
     * Xóa mềm thuộc tính (kiểm tra ràng buộc biến thể và sản phẩm)
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $attribute = Attribute::find($id);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thuộc tính để xóa.'
            ], 404);
        }

        // Lấy tất cả id giá trị của thuộc tính này
        $valueIds = $attribute->values()->pluck('id');
        if ($valueIds->isNotEmpty()) {
            $variantCount = DB::table('attribute_value_product_variant')->whereIn('attribute_value_id', $valueIds)->count();
            $productCount = DB::table('attribute_value_product')->whereIn('attribute_value_id', $valueIds)->count();

            if (($variantCount > 0 || $productCount > 0) && !$request->boolean('force')) {
                $total = $variantCount + $productCount;
                return response()->json([
                    'success'       => false,
                    'message'       => "Không thể xóa thuộc tính '{$attribute->name}' vì các giá trị của nó đang được liên kết với {$total} biến thể/sản phẩm.",
                    'variant_count' => $variantCount,
                    'product_count' => $productCount
                ], 422);
            }
        }

        // Xóa mềm các giá trị thuộc tính trước
        $attribute->values()->delete();
        $attribute->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển thuộc tính vào thùng rác.'
        ]);
    }

    /**
     * Danh sách thuộc tính trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Attribute::onlyTrashed()->with('values')->withCount('values');

        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where('name', 'like', "%{$search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách thuộc tính đã xóa thành công.',
            'data'    => AttributeResource::collection($trashed),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục thuộc tính đã xóa mềm
     */
    public function restore($id): JsonResponse
    {
        $attribute = Attribute::onlyTrashed()->find($id);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thuộc tính trong thùng rác.'
            ], 404);
        }

        $attribute->restore();
        // Khôi phục các giá trị thuộc tính đi kèm
        AttributeValue::onlyTrashed()->where('attribute_id', $attribute->id)->restore();

        $attribute->load('values');

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục thuộc tính thành công.',
            'data'    => new AttributeResource($attribute)
        ]);
    }

    /**
     * Xóa vĩnh viễn thuộc tính (kiểm tra ràng buộc biến thể và sản phẩm)
     */
    public function forceDelete($id): JsonResponse
    {
        $attribute = Attribute::onlyTrashed()->find($id);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thuộc tính để xóa vĩnh viễn.'
            ], 404);
        }

        $valueIds = $attribute->values()->withTrashed()->pluck('id');
        if ($valueIds->isNotEmpty()) {
            $variantCount = DB::table('attribute_value_product_variant')->whereIn('attribute_value_id', $valueIds)->count();
            $productCount = DB::table('attribute_value_product')->whereIn('attribute_value_id', $valueIds)->count();

            if ($variantCount > 0 || $productCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Không thể xóa vĩnh viễn thuộc tính '{$attribute->name}' vì các giá trị của nó vẫn còn liên kết trong hệ thống."
                ], 422);
            }
        }

        // Xóa vĩnh viễn các giá trị thuộc tính trước
        $attribute->values()->withTrashed()->forceDelete();
        $attribute->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn thuộc tính thành công.'
        ]);
    }

    // ==========================================
    // QUẢN LÝ GIÁ TRỊ THUỘC TÍNH (ATTRIBUTE VALUES)
    // ==========================================

    /**
     * Thêm giá trị cho thuộc tính
     */
    public function storeValue(StoreAttributeValueRequest $request, $attributeId): JsonResponse
    {
        $attribute = Attribute::find($attributeId);

        if (!$attribute) {
            return response()->json([
                'success' => false,
                'message' => 'Thuộc tính không tồn tại.'
            ], 404);
        }

        // Kiểm tra trùng giá trị trong cùng một thuộc tính
        $exists = AttributeValue::where('attribute_id', $attribute->id)
            ->where('value', $request->value)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => "Giá trị '{$request->value}' đã tồn tại trong thuộc tính {$attribute->name}."
            ], 422);
        }

        $value = AttributeValue::create([
            'attribute_id' => $attribute->id,
            'value'        => $request->value,
            'color_code'   => $request->color_code,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thêm giá trị thuộc tính thành công.',
            'data'    => new AttributeValueResource($value)
        ], 201);
    }

    /**
     * Xóa mềm giá trị thuộc tính (kiểm tra ràng buộc biến thể và sản phẩm)
     */
    public function destroyValue(Request $request, $id): JsonResponse
    {
        $val = AttributeValue::find($id);

        if (!$val) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giá trị thuộc tính để xóa.'
            ], 404);
        }

        // Kiểm tra ràng buộc
        $variantCount = DB::table('attribute_value_product_variant')->where('attribute_value_id', $val->id)->count();
        $productCount = DB::table('attribute_value_product')->where('attribute_value_id', $val->id)->count();

        if (($variantCount > 0 || $productCount > 0) && !$request->boolean('force')) {
            $total = $variantCount + $productCount;
            return response()->json([
                'success'       => false,
                'message'       => "Không thể xóa giá trị '{$val->value}' vì đang được sử dụng bởi {$total} biến thể/sản phẩm.",
                'variant_count' => $variantCount,
                'product_count' => $productCount
            ], 422);
        }

        $val->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển giá trị thuộc tính vào thùng rác.'
        ]);
    }

    /**
     * Danh sách giá trị thuộc tính trong thùng rác
     */
    public function valueTrash(Request $request): JsonResponse
    {
        $query = AttributeValue::onlyTrashed()->with('attribute');

        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where('value', 'like', "%{$search}%");
        }

        $perPage = (int) $request->input('per_page', 20);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách giá trị thuộc tính đã xóa thành công.',
            'data'    => AttributeValueResource::collection($trashed),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục giá trị thuộc tính
     */
    public function valueRestore($id): JsonResponse
    {
        $val = AttributeValue::onlyTrashed()->find($id);

        if (!$val) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giá trị thuộc tính trong thùng rác.'
            ], 404);
        }

        $val->restore();

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục giá trị thuộc tính thành công.',
            'data'    => new AttributeValueResource($val)
        ]);
    }

    /**
     * Xóa vĩnh viễn giá trị thuộc tính
     */
    public function valueForceDelete($id): JsonResponse
    {
        $val = AttributeValue::onlyTrashed()->find($id);

        if (!$val) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giá trị thuộc tính để xóa vĩnh viễn.'
            ], 404);
        }

        $variantCount = DB::table('attribute_value_product_variant')->where('attribute_value_id', $val->id)->count();
        $productCount = DB::table('attribute_value_product')->where('attribute_value_id', $val->id)->count();

        if ($variantCount > 0 || $productCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Không thể xóa vĩnh viễn giá trị '{$val->value}' vì đang được liên kết trong hệ thống."
            ], 422);
        }

        $val->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn giá trị thuộc tính thành công.'
        ]);
    }
}

