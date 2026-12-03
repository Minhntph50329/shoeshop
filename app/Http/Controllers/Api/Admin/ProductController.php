<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Product\StoreProductRequest;
use App\Http\Requests\Api\Admin\Product\UpdateProductRequest;
use App\Http\Resources\Admin\ProductResource;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Tự động sinh mã SKU dạng PRD123456
     */
    private function generateSku(): string
    {
        do {
            $sku = 'PRD' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (Product::where('sku', $sku)->exists() || ProductVariant::where('sku', $sku)->exists());

        return $sku;
    }

    /**
     * Danh sách sản phẩm với bộ lọc, tìm kiếm và phân trang
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['brand', 'categories', 'variants.attributeValues.attribute']);

        // Tìm kiếm theo tên hoặc SKU
        if ($request->filled('keyword') || $request->filled('search')) {
            $search = $request->input('keyword', $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo thương hiệu (ID hoặc slug)
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        } elseif ($request->filled('brand')) {
            $brand = $request->brand;
            $query->whereHas('brand', function ($q) use ($brand) {
                if (is_numeric($brand)) {
                    $q->where('id', $brand);
                } else {
                    $q->where('slug', $brand);
                }
            });
        }

        // Lọc theo danh mục (ID, mảng IDs hoặc slug)
        if ($request->filled('category_id')) {
            $catId = $request->category_id;
            $query->whereHas('categories', function ($q) use ($catId) {
                if (is_array($catId)) {
                    $q->whereIn('categories.id', $catId);
                } else {
                    $q->where('categories.id', $catId);
                }
            });
        } elseif ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('categories', function ($q) use ($category) {
                if (is_numeric($category)) {
                    $q->where('categories.id', $category);
                } else {
                    $q->where('categories.slug', $category);
                }
            });
        }

        // Lọc theo khoảng giá
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->max_price);
        }

        // Sắp xếp
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['price', 'created_at', 'views', 'name', 'discount', 'stock'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage = (int) $request->input('per_page', 10);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách sản phẩm thành công.',
            'data'    => ProductResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ]
        ]);
    }

    /**
     * Chi tiết sản phẩm theo ID hoặc Slug
     */
    public function show($id): JsonResponse
    {
        $product = Product::with([
            'brand',
            'categories',
            'variants.attributeValues.attribute',
            'variants.images',
            'infoAttributeValues'
        ])
        ->where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('slug', $id);
            }
        })
        ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm yêu cầu.'
            ], 404);
        }

        // Tự động tăng lượt xem
        $product->increment('views');

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết sản phẩm thành công.',
            'data'    => new ProductResource($product)
        ]);
    }

    /**
     * Tạo mới sản phẩm
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        // Kiểm tra trùng lặp tổ hợp thuộc tính biến thể nếu có
        if ($request->product_type === 'variable' && $request->has('variants')) {
            $combinations = [];
            foreach ($request->variants as $variantData) {
                if (empty($variantData['attribute_value_ids'])) continue;
                $sortedIds = $variantData['attribute_value_ids'];
                sort($sortedIds);
                $comboKey = implode('-', $sortedIds);
                if (in_array($comboKey, $combinations)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Các biến thể không được có cùng một tổ hợp thuộc tính.',
                        'errors'  => ['variants' => ['Trùng lặp tổ hợp thuộc tính giữa các biến thể.']]
                    ], 422);
                }
                $combinations[] = $comboKey;
            }
        }

        $data = $request->only([
            'brand_id', 'name', 'price', 'stock', 'discount',
            'discount_start', 'discount_end', 'status',
            'description', 'short_description', 'sku'
        ]);

        if ($request->product_type === 'variable') {
            $firstVariant = collect($request->variants)->first();
            $data['price'] = !empty($firstVariant['price']) ? $firstVariant['price'] : 0;
            $data['stock'] = isset($firstVariant['stock']) ? $firstVariant['stock'] : 0;
        }

        if (empty($data['sku'])) {
            $data['sku'] = $this->generateSku();
        }

        $data['slug'] = Str::slug($request->name) . '-' . time();
        $data['views'] = 0;
        $data['status'] = $data['status'] ?? 'active';

        // Xử lý ảnh chính
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $product = Product::create($data);

        // Xử lý gallery ảnh
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products/gallery', 'public');
                $url = 'storage/' . $path;
                $galleryPaths[] = $url;

                ProductImage::create([
                    'product_id'         => $product->id,
                    'product_variant_id' => null,
                    'url'                => $url,
                ]);
            }
            $product->gallery = $galleryPaths;
            $product->save();
        }

        // Gắn danh mục
        if ($request->filled('category_ids')) {
            $product->categories()->sync($request->category_ids);
        }

        // Gắn thuộc tính thông tin
        if ($request->filled('info_attribute_value_ids')) {
            $product->infoAttributeValues()->sync($request->info_attribute_value_ids);
        }

        // Xử lý biến thể
        if ($request->product_type === 'variable' && $request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $index => $variantData) {
                if (empty($variantData['attribute_value_ids'])) continue;

                $variantSku = !empty($variantData['sku']) ? $variantData['sku'] : $this->generateSku();

                $variant = $product->variants()->create([
                    'sku'       => $variantSku,
                    'price'     => !empty($variantData['price']) ? $variantData['price'] : $product->price,
                    'stock'     => isset($variantData['stock']) ? $variantData['stock'] : $product->stock,
                    'is_active' => true,
                ]);

                // Upload ảnh riêng cho biến thể nếu có
                if ($request->hasFile("variants.{$index}.image")) {
                    $vPath = $request->file("variants.{$index}.image")->store('products/variants', 'public');
                    $vUrl = 'storage/' . $vPath;

                    $variant->image = $vUrl;
                    $variant->save();

                    ProductImage::create([
                        'product_id'         => $product->id,
                        'product_variant_id' => $variant->id,
                        'url'                => $vUrl,
                    ]);
                }

                $variant->attributeValues()->sync($variantData['attribute_value_ids']);
            }
        }

        $product->load(['brand', 'categories', 'variants.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => 'Tạo sản phẩm mới thành công.',
            'data'    => new ProductResource($product)
        ], 201);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update(UpdateProductRequest $request, $id): JsonResponse
    {
        $product = Product::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('slug', $id);
            }
        })->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm cần cập nhật.'
            ], 404);
        }

        // Kiểm tra trùng lặp tổ hợp biến thể nếu có
        if ($request->has('variants') && is_array($request->variants)) {
            $combinations = [];
            foreach ($request->variants as $variantData) {
                if (empty($variantData['attribute_value_ids'])) continue;
                $sortedIds = $variantData['attribute_value_ids'];
                sort($sortedIds);
                $comboKey = implode('-', $sortedIds);
                if (in_array($comboKey, $combinations)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Các biến thể không được có cùng một tổ hợp thuộc tính.',
                        'errors'  => ['variants' => ['Trùng lặp tổ hợp thuộc tính giữa các biến thể.']]
                    ], 422);
                }
                $combinations[] = $comboKey;
            }
        }

        $data = $request->only([
            'brand_id', 'name', 'price', 'stock', 'discount',
            'discount_start', 'discount_end', 'status',
            'description', 'short_description', 'sku'
        ]);

        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']) . '-' . time();
        }

        // Upload ảnh đại diện mới nếu có
        if ($request->hasFile('image')) {
            if ($product->image) {
                $oldPath = str_replace('storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $path;
        }

        // Upload thêm gallery ảnh nếu có
        if ($request->hasFile('gallery')) {
            $galleryPaths = $product->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products/gallery', 'public');
                $url = 'storage/' . $path;
                $galleryPaths[] = $url;

                ProductImage::create([
                    'product_id'         => $product->id,
                    'product_variant_id' => null,
                    'url'                => $url,
                ]);
            }
            $data['gallery'] = $galleryPaths;
        }

        $product->update($data);

        // Cập nhật danh mục
        if ($request->has('category_ids')) {
            $product->categories()->sync($request->category_ids ?? []);
        }

        // Cập nhật thuộc tính thông tin
        if ($request->has('info_attribute_value_ids')) {
            $product->infoAttributeValues()->sync($request->info_attribute_value_ids ?? []);
        }

        // Cập nhật biến thể
        if ($request->has('variants') && is_array($request->variants)) {
            $existingVariantIds = [];

            foreach ($request->variants as $index => $variantData) {
                if (empty($variantData['attribute_value_ids'])) continue;

                $variantSku = !empty($variantData['sku']) ? $variantData['sku'] : $this->generateSku();

                if (!empty($variantData['id'])) {
                    $variant = ProductVariant::where('product_id', $product->id)->find($variantData['id']);
                    if ($variant) {
                        $variant->update([
                            'sku'   => $variantSku,
                            'price' => !empty($variantData['price']) ? $variantData['price'] : $product->price,
                            'stock' => isset($variantData['stock']) ? $variantData['stock'] : 0,
                        ]);

                        if ($request->hasFile("variants.{$index}.image")) {
                            $vPath = $request->file("variants.{$index}.image")->store('products/variants', 'public');
                            $vUrl = 'storage/' . $vPath;

                            $variant->image = $vUrl;
                            $variant->save();

                            ProductImage::create([
                                'product_id'         => $product->id,
                                'product_variant_id' => $variant->id,
                                'url'                => $vUrl,
                            ]);
                        }

                        $variant->attributeValues()->sync($variantData['attribute_value_ids']);
                        $existingVariantIds[] = $variant->id;
                    }
                } else {
                    $variant = $product->variants()->create([
                        'sku'       => $variantSku,
                        'price'     => !empty($variantData['price']) ? $variantData['price'] : $product->price,
                        'stock'     => isset($variantData['stock']) ? $variantData['stock'] : 0,
                        'is_active' => true,
                    ]);

                    if ($request->hasFile("variants.{$index}.image")) {
                        $vPath = $request->file("variants.{$index}.image")->store('products/variants', 'public');
                        $vUrl = 'storage/' . $vPath;

                        $variant->image = $vUrl;
                        $variant->save();

                        ProductImage::create([
                            'product_id'         => $product->id,
                            'product_variant_id' => $variant->id,
                            'url'                => $vUrl,
                        ]);
                    }

                    $variant->attributeValues()->sync($variantData['attribute_value_ids']);
                    $existingVariantIds[] = $variant->id;
                }
            }

            // Xóa các variant cũ không còn được gửi lên
            $product->variants()->whereNotIn('id', $existingVariantIds)->delete();
        }

        $product->load(['brand', 'categories', 'variants.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật sản phẩm thành công.',
            'data'    => new ProductResource($product)
        ]);
    }

    /**
     * Xóa mềm sản phẩm
     */
    public function destroy($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm để xóa.'
            ], 404);
        }

        // Kiểm tra ràng buộc giỏ hàng active
        $isInCart = CartItem::where('product_id', $id)
            ->whereHas('cart', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        if ($isInCart) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm này đang có trong giỏ hàng của người dùng, không thể xóa.'
            ], 400);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển sản phẩm vào thùng rác.'
        ]);
    }

    /**
     * Danh sách sản phẩm trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Product::onlyTrashed()->with(['brand', 'categories']);

        if ($request->filled('keyword') || $request->filled('search')) {
            $search = $request->input('keyword', $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $trashed = $query->latest('deleted_at')->paginate((int)$request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách sản phẩm trong thùng rác thành công.',
            'data'    => ProductResource::collection($trashed),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục sản phẩm đã xóa mềm
     */
    public function restore($id): JsonResponse
    {
        $product = Product::onlyTrashed()->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm trong thùng rác.'
            ], 404);
        }

        $product->restore();
        $product->load(['brand', 'categories', 'variants.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục sản phẩm thành công.',
            'data'    => new ProductResource($product)
        ]);
    }

    /**
     * Xóa vĩnh viễn sản phẩm khỏi database
     */
    public function forceDelete($id): JsonResponse
    {
        $product = Product::onlyTrashed()->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm để xóa vĩnh viễn.'
            ], 404);
        }

        $isInCart = CartItem::where('product_id', $id)
            ->whereHas('cart', function ($query) {
                $query->where('status', 'active');
            })
            ->exists();

        if ($isInCart) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm này đang có trong giỏ hàng của người dùng, không thể xóa vĩnh viễn.'
            ], 400);
        }

        // Xóa file ảnh trên storage nếu có
        if ($product->image) {
            $oldPath = str_replace('storage/', '', $product->image);
            Storage::disk('public')->delete($oldPath);
        }

        if (!empty($product->gallery) && is_array($product->gallery)) {
            foreach ($product->gallery as $imgUrl) {
                $oldPath = str_replace('storage/', '', $imgUrl);
                Storage::disk('public')->delete($oldPath);
            }
        }

        $product->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn sản phẩm thành công.'
        ]);
    }
}

