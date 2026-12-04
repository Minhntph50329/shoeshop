@extends('layouts.admin')

@section('title', 'Chỉnh sửa Sản phẩm')
@section('page_title', 'Chỉnh sửa Sản phẩm')

@section('content')
<form id="product-edit-form" enctype="multipart/form-data" class="space-y-4 lg:space-y-6">
    @csrf

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold text-[#171717]">Chỉnh sửa: {{ $product->name }}</h2>
            <p class="text-sm text-[#737373]">Cập nhật thông tin chi tiết, hình ảnh và biến thể sản phẩm qua API</p>
        </div>
        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-[#F3F3F0] hover:bg-[#EAEAE7] text-[#404040] rounded-md text-sm font-semibold transition">
                Hủy bỏ
            </a>
            <button type="submit" id="btn-submit" class="px-6 py-2 bg-[#D97745] hover:bg-[#BD6338] text-white rounded-md text-sm font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span id="btn-submit-text">Cập nhật sản phẩm (API)</span>
            </button>
        </div>
    </div>

    <!-- Alert Box for API messages -->
    <div id="form-alert" class="hidden p-4 rounded-md text-xs font-semibold flex items-start gap-2"></div>

    <!-- WordPress Style 2-Column Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">

        <!-- CỘT CHÍNH (BÊN TRÁI - 2 COLS) -->
        <div class="lg:col-span-2 space-y-4 lg:space-y-6">
            
            <!-- Tên sản phẩm -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-[#171717] mb-1">Tên sản phẩm <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="product_name" value="{{ $product->name }}" required class="w-full px-4 py-3 text-base border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] font-medium text-[#171717] placeholder:text-[#A3A3A3]">
                    <div id="error-name" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
                    </div>
                </div>
            </div>

            <!-- Loại sản phẩm -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-[#171717] mb-1">Loại sản phẩm <span class="text-rose-500">*</span></label>
                    <select name="product_type" id="product_type" class="w-full px-4 py-3 text-base border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] font-medium text-[#171717] placeholder:text-[#A3A3A3]">
                        <option value="simple" {{ $product->variants->count() > 0 ? '' : 'selected' }}>Sản phẩm đơn giản</option>
                        <option value="variable" {{ $product->variants->count() > 0 ? 'selected' : '' }}>Sản phẩm biến thể</option>
                    </select>
                </div>
            </div>

            <!-- Mô tả ngắn -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-2">
                <label class="block text-sm font-semibold text-[#171717]">Mô tả ngắn sản phẩm</label>
                <textarea name="short_description" rows="3" class="w-full px-4 py-2.5 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717] placeholder:text-[#A3A3A3]">{{ $product->short_description }}</textarea>
            </div>

            <!-- Mô tả chi tiết -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-2">
                <label class="block text-sm font-semibold text-[#171717]">Mô tả chi tiết sản phẩm</label>
                <textarea name="description" rows="8" class="w-full px-4 py-2.5 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717] placeholder:text-[#A3A3A3]">{{ $product->description }}</textarea>
            </div>

            <!-- Giá, Tồn kho & Giảm giá -->
            <div id="simple_product_fields" class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-6">
                <h3 class="font-semibold text-[#171717] text-base flex items-center gap-2 border-b border-[#EAEAE7] pb-3">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-[#D97745]"></i> Dữ liệu sản phẩm & Giá bán
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-1">Mã SKU</label>
                        <input type="text" name="sku" value="{{ $product->sku }}" placeholder="VD: PRD123456" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-1">Giá bán gốc (VNĐ) <span class="text-rose-500">*</span></label>
                        <input type="number" name="price" value="{{ $product->price }}" min="0" step="1000" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md focus:outline-none focus:ring-1 focus:ring-[#D97745] font-bold">
                        <div id="error-price" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-1">Số lượng tồn kho <span class="text-rose-500">*</span></label>
                        <input type="number" name="stock" value="{{ $product->stock }}" min="0" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                        <div id="error-stock" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
                        </div>
                    </div>
                </div>

                <!-- Giảm giá & Thời gian -->
                <div class="p-4 bg-[#FAFAF8] rounded-md border border-[#EAEAE7] space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#525252] flex items-center gap-1.5">
                        <i data-lucide="percent" class="w-4 h-4 text-emerald-600"></i> Chương trình Giảm giá / Khuyến mãi
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#525252] mb-1">Số tiền giảm (VNĐ)</label>
                            <input type="number" name="discount" value="{{ $product->discount }}" min="0" step="1000" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#525252] mb-1">Thời gian bắt đầu</label>
                            <input type="datetime-local" name="discount_start" value="{{ $product->discount_start ? $product->discount_start->format('Y-m-d\TH:i') : '' }}" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#525252] mb-1">Thời gian kết thúc</label>
                            <input type="datetime-local" name="discount_end" value="{{ $product->discount_end ? $product->discount_end->format('Y-m-d\TH:i') : '' }}" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thư viện ảnh sản phẩm (Gallery) -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <h3 class="font-semibold text-[#171717] text-base flex items-center gap-2">
                    <i data-lucide="images" class="w-5 h-5 text-[#D97745]"></i> Thư viện ảnh sản phẩm (Gallery)
                </h3>
                @if(!empty($product->gallery) && is_array($product->gallery))
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-3 mb-3">
                        @foreach($product->gallery as $imgUrl)
                            <img src="{{ str_starts_with($imgUrl, 'http') ? $imgUrl : '/' . ltrim($imgUrl, '/') }}" alt="Gallery Img" class="w-full h-20 object-cover rounded-md border border-[#EAEAE7] bg-[#FAFAF8]">
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery[]" id="gallery_input" multiple accept="image/*" class="w-full text-sm text-[#737373] file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#FDF1EA] file:text-[#BD6338] hover:file:bg-indigo-100">
                <div id="gallery_preview" class="grid grid-cols-4 sm:grid-cols-6 gap-3 pt-2"></div>
            </div>

            <!-- Thuộc tính thông tin (Không tạo biến thể) -->
            @if(isset($infoAttributes) && $infoAttributes->count() > 0)
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <div class="border-b border-[#EAEAE7] pb-3">
                    <h3 class="font-semibold text-[#171717] text-base flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-[#D97745]"></i> Thuộc tính thông tin (Không biến thể)
                    </h3>
                    <p class="text-xs text-[#737373] mt-1">Các thuộc tính này sẽ được hiển thị ở phần thông tin thêm trên trang chi tiết sản phẩm.</p>
                </div>
                @php
                    $selectedInfoValues = $product->infoAttributeValues->pluck('id')->toArray();
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($infoAttributes as $infoAttr)
                        <div>
                            <label class="block text-sm font-semibold text-[#404040] mb-1">{{ $infoAttr->name }}</label>
                            <select name="info_attribute_value_ids[]" multiple class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md focus:outline-none focus:ring-1 focus:ring-[#D97745] h-24">
                                @foreach($infoAttr->values as $val)
                                    <option value="{{ $val->id }}" {{ in_array($val->id, $selectedInfoValues) ? 'selected' : '' }}>{{ $val->value }}</option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-[#A3A3A3] mt-1">Giữ phím Ctrl/Cmd để chọn nhiều giá trị.</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Thuộc tính & Biến thể Sản phẩm -->
            <div id="variable_product_fields" class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <div class="flex items-center justify-between border-b border-[#EAEAE7] pb-3">
                    <h3 class="font-semibold text-[#171717] text-base flex items-center gap-2">
                        <i data-lucide="layers" class="w-5 h-5 text-[#D97745]"></i> Thuộc tính & Biến thể sản phẩm
                    </h3>
                    <button type="button" id="add_variant_btn" class="px-3 py-1.5 bg-[#FDF1EA] text-[#BD6338] hover:bg-[#F8E3D7] rounded-md text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Thêm biến thể
                    </button>
                </div>

                <div id="variants_wrapper" class="space-y-4">
                    @php $vIndex = 0; @endphp
                    @forelse($product->variants as $variant)
                        <div class="p-4 bg-[#FAFAF8] rounded-md border border-[#EAEAE7] space-y-3 relative">
                            <input type="hidden" name="variants[{{ $vIndex }}][id]" value="{{ $variant->id }}">
                            <button type="button" onclick="this.closest('.relative').remove()" class="absolute top-2 right-2 text-[#A3A3A3] hover:text-rose-500 text-xs">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                                @foreach($variantAttributes as $attr)
                                    @if($attr->values && $attr->values->count() > 0)
                                        @php
                                            $selectedValId = $variant->attributeValues->pluck('id')->toArray();
                                        @endphp
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#737373]">{{ $attr->name }}</label>
                                            <select name="variants[{{ $vIndex }}][attribute_value_ids][]" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                                                <option value="">-- Chọn {{ $attr->name }} --</option>
                                                @foreach($attr->values as $v)
                                                    <option value="{{ $v->id }}" {{ in_array($v->id, $selectedValId) ? 'selected' : '' }}>{{ $v->value }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                @endforeach
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#737373]">Mã SKU biến thể</label>
                                    <input type="text" name="variants[{{ $vIndex }}][sku]" value="{{ $variant->sku }}" placeholder="Để trống tự sinh PRD..." class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#737373]">Giá riêng (VNĐ)</label>
                                    <input type="number" name="variants[{{ $vIndex }}][price]" value="{{ $variant->price }}" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#737373]">Tồn kho biến thể</label>
                                    <input type="number" name="variants[{{ $vIndex }}][stock]" value="{{ $variant->stock }}" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#737373] mb-1">Ảnh riêng biến thể</label>
                                    @if($variant->image)
                                        <div id="variant_image_preview_box_{{ $vIndex }}" class="mb-2 relative w-16 h-16">
                                            <img id="variant_image_preview_{{ $vIndex }}" src="{{ str_starts_with($variant->image, 'http') ? $variant->image : '/' . ltrim($variant->image, '/') }}" class="w-full h-full object-cover rounded border border-[#EAEAE7]">
                                            <button type="button" onclick="removeVariantImage({{ $vIndex }})" class="absolute -top-1 -right-1 bg-rose-500 hover:bg-rose-600 text-white rounded-full w-4 h-4 flex items-center justify-center shadow-none">
                                                <i data-lucide="x" class="w-2 h-2"></i>
                                            </button>
                                        </div>
                                    @else
                                        <div id="variant_image_preview_box_{{ $vIndex }}" class="mb-2 hidden relative w-16 h-16">
                                            <img id="variant_image_preview_{{ $vIndex }}" src="#" class="w-full h-full object-cover rounded border border-[#EAEAE7]">
                                            <button type="button" onclick="removeVariantImage({{ $vIndex }})" class="absolute -top-1 -right-1 bg-rose-500 hover:bg-rose-600 text-white rounded-full w-4 h-4 flex items-center justify-center shadow-none">
                                                <i data-lucide="x" class="w-2 h-2"></i>
                                            </button>
                                        </div>
                                    @endif
                                    <input type="file" name="variants[{{ $vIndex }}][image]" id="variant_image_input_{{ $vIndex }}" onchange="previewVariantImage(this, {{ $vIndex }})" accept="image/*" class="w-full text-[11px] text-[#737373] file:mr-1 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-[#FDF1EA] file:text-[#BD6338]">
                                </div>
                            </div>
                        </div>
                        @php $vIndex++; @endphp
                    @empty
                        <p class="text-xs text-[#A3A3A3] font-italic text-center py-4" id="no_variants_msg">Chưa có biến thể nào. Nhấn "Thêm biến thể" để tạo.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- CỘT PHỤ (SIDEBAR BÊN PHẢI - 1 COL) -->
        <div class="space-y-4 lg:space-y-6">

            <!-- Khối Đăng bài / Trạng thái -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <h3 class="font-semibold text-[#171717] text-base border-b border-[#EAEAE7] pb-3 flex items-center gap-2">
                    <i data-lucide="send" class="w-4 h-4 text-[#D97745]"></i> Trạng thái xuất bản
                </h3>
                <div>
                    <label class="block text-xs font-semibold text-[#525252] mb-1">Trạng thái sản phẩm</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] font-medium text-[#171717]">
                        <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Hiển thị (Public)</option>
                        <option value="draft" {{ $product->status == 'draft' ? 'selected' : '' }}>Bản nháp (Draft)</option>
                        <option value="hidden" {{ $product->status == 'hidden' ? 'selected' : '' }}>Ẩn sản phẩm (Hidden)</option>
                    </select>
                </div>
                <div class="pt-2">
                    <button type="submit" id="btn-sidebar-submit" class="w-full py-2.5 bg-[#D97745] hover:bg-[#BD6338] text-white rounded-md text-sm font-bold transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Cập nhật sản phẩm (API)
                    </button>
                </div>
            </div>

            <!-- Ảnh đại diện chính (Featured Image) -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-4">
                <h3 class="font-semibold text-[#171717] text-base border-b border-[#EAEAE7] pb-3 flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-[#D97745]"></i> Ảnh đại diện sản phẩm
                </h3>
                <div class="text-center">
                    <div id="main_image_preview_box" class="mb-3 relative {{ $product->image ? '' : 'hidden' }}">
                        <img id="main_image_preview" src="{{ $product->image ? (str_starts_with($product->image, 'http') ? $product->image : '/' . ltrim($product->image, '/')) : '#' }}" alt="Preview" class="w-full h-48 object-contain rounded-md border border-[#EAEAE7] bg-[#FAFAF8] p-2">
                        <button type="button" id="remove_main_image_btn" class="absolute top-2 right-2 bg-rose-500 hover:bg-rose-600 text-white rounded-full w-6 h-6 flex items-center justify-center shadow-none">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </div>
                    <input type="file" name="image" id="main_image_input" accept="image/*" class="w-full text-xs text-[#737373] file:mr-2 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#F3F3F0] file:text-[#404040] hover:file:bg-slate-200">
                </div>
            </div>

            <!-- Khối Danh mục sản phẩm (Categories Select) -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-3">
                <h3 class="font-semibold text-[#171717] text-base border-b border-[#EAEAE7] pb-3 flex items-center gap-2">
                    <i data-lucide="folder" class="w-4 h-4 text-[#D97745]"></i> Danh mục sản phẩm
                </h3>
                @php
                    $selectedCategoryIds = $product->categories->pluck('id')->toArray();
                @endphp
                <div class="space-y-2">
                    <select name="category_ids[]" multiple class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md focus:outline-none focus:ring-1 focus:ring-[#D97745] h-32">
                        @forelse($categories as $cat)
                            <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCategoryIds) ? 'selected' : '' }} class="font-bold">{{ $cat->name }}</option>
                            @if($cat->children->count() > 0)
                                @foreach($cat->children as $child)
                                    @if(isset($child->is_active) && !$child->is_active) @continue @endif
                                    <option value="{{ $child->id }}" {{ in_array($child->id, $selectedCategoryIds) ? 'selected' : '' }}>&nbsp;&nbsp;-- {{ $child->name }}</option>
                                @endforeach
                            @endif
                        @empty
                            <option value="" disabled>Chưa có danh mục nào.</option>
                        @endforelse
                    </select>
                    <p class="text-xs text-[#737373] mt-1">Giữ phím Ctrl (Windows) hoặc Command (Mac) để chọn nhiều danh mục.</p>
                </div>
            </div>

            <!-- Khối Thương hiệu (Brand Select) -->
            <div class="bg-white p-6 rounded-md shadow-none border border-[#EAEAE7] space-y-3">
                <h3 class="font-semibold text-[#171717] text-base border-b border-[#EAEAE7] pb-3 flex items-center gap-2">
                    <i data-lucide="tag" class="w-4 h-4 text-[#D97745]"></i> Thương hiệu
                </h3>
                <select name="brand_id" class="w-full px-3 py-2 text-sm border border-[#EAEAE7] rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-[#D97745] focus:border-[#D97745] text-[#171717]">
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>
</form>

<!-- JS Previews, Variant Builder & API Submit -->
<script>
    // Live Preview ảnh chính
    document.getElementById('main_image_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('main_image_preview').src = evt.target.result;
                document.getElementById('main_image_preview_box').classList.remove('hidden');
                lucide.createIcons();
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('remove_main_image_btn').addEventListener('click', function() {
        document.getElementById('main_image_input').value = '';
        document.getElementById('main_image_preview').src = '#';
        document.getElementById('main_image_preview_box').classList.add('hidden');
    });

    // Live Preview Thư viện ảnh
    let selectedGalleryFiles = [];
    document.getElementById('gallery_input').addEventListener('change', function(e) {
        const newFiles = Array.from(e.target.files);
        selectedGalleryFiles = selectedGalleryFiles.concat(newFiles);
        updateGalleryInputAndPreview();
    });

    function updateGalleryInputAndPreview() {
        const preview = document.getElementById('gallery_preview');
        const input = document.getElementById('gallery_input');
        
        const dt = new DataTransfer();
        selectedGalleryFiles.forEach(file => dt.items.add(file));
        input.files = dt.files;
        
        preview.innerHTML = '';
        selectedGalleryFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${evt.target.result}" class="w-full h-20 object-cover rounded-md border border-[#EAEAE7] bg-[#FAFAF8]">
                    <button type="button" onclick="removeGalleryImage(${index})" class="absolute top-1 right-1 bg-rose-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                        <i data-lucide="x" class="w-3 h-3"></i>
                    </button>
                `;
                preview.appendChild(div);
                lucide.createIcons();
            }
            reader.readAsDataURL(file);
        });
    }

    window.removeGalleryImage = function(index) {
        selectedGalleryFiles.splice(index, 1);
        updateGalleryInputAndPreview();
    };

    // Variant Builder Logic
    let variantIndex = {{ $product->variants->count() }};
    const attributesData = @json($variantAttributes ?? []);

    document.getElementById('add_variant_btn').addEventListener('click', function() {
        const noVariantsMsg = document.getElementById('no_variants_msg');
        if (noVariantsMsg) noVariantsMsg.classList.add('hidden');
        const container = document.getElementById('variants_wrapper');
        
        let attrSelectsHtml = '';
        attributesData.forEach(attr => {
            if (attr.values && attr.values.length > 0) {
                attrSelectsHtml += `
                    <div>
                        <label class="block text-[11px] font-semibold text-[#737373]">${attr.name}</label>
                        <select name="variants[${variantIndex}][attribute_value_ids][]" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                            <option value="">-- Chọn ${attr.name} --</option>
                            ${attr.values.map(v => `<option value="${v.id}">${v.value}</option>`).join('')}
                        </select>
                    </div>
                `;
            }
        });

        const card = document.createElement('div');
        card.className = 'p-4 bg-[#FAFAF8] rounded-md border border-[#EAEAE7] space-y-3 relative';
        card.innerHTML = `
            <button type="button" onclick="this.closest('.relative').remove()" class="absolute top-2 right-2 text-[#A3A3A3] hover:text-rose-500 text-xs">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                ${attrSelectsHtml}
                <div>
                    <label class="block text-[11px] font-semibold text-[#737373]">Mã SKU biến thể</label>
                    <input type="text" name="variants[${variantIndex}][sku]" placeholder="SKU Riêng" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#737373]">Giá riêng (VNĐ)</label>
                    <input type="number" name="variants[${variantIndex}][price]" placeholder="Để trống nếu bằng giá gốc" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#737373]">Tồn kho biến thể</label>
                    <input type="number" name="variants[${variantIndex}][stock]" value="10" class="w-full px-2.5 py-1.5 border border-[#EAEAE7] rounded text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#737373] mb-1">Ảnh riêng biến thể</label>
                    <div id="variant_image_preview_box_${variantIndex}" class="mb-2 hidden relative w-16 h-16">
                        <img id="variant_image_preview_${variantIndex}" src="#" alt="Preview" class="w-full h-full object-cover rounded border border-[#EAEAE7]">
                        <button type="button" onclick="removeVariantImage(${variantIndex})" class="absolute -top-1 -right-1 bg-rose-500 hover:bg-rose-600 text-white rounded-full w-4 h-4 flex items-center justify-center shadow-none">
                            <i data-lucide="x" class="w-2 h-2"></i>
                        </button>
                    </div>
                    <input type="file" name="variants[${variantIndex}][image]" id="variant_image_input_${variantIndex}" onchange="previewVariantImage(this, ${variantIndex})" accept="image/*" class="w-full text-[11px] text-[#737373] file:mr-1 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-[#FDF1EA] file:text-[#BD6338]">
                </div>
            </div>
        `;
        container.appendChild(card);
        variantIndex++;
        lucide.createIcons();
    });

    window.previewVariantImage = function(input, index) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('variant_image_preview_' + index).src = e.target.result;
                document.getElementById('variant_image_preview_box_' + index).classList.remove('hidden');
                lucide.createIcons();
            }
            reader.readAsDataURL(input.files[0]);
        }
    };

    window.removeVariantImage = function(index) {
        document.getElementById('variant_image_input_' + index).value = '';
        document.getElementById('variant_image_preview_' + index).src = '#';
        document.getElementById('variant_image_preview_box_' + index).classList.add('hidden');
    };

    // Toggle Product Type Fields
    const productTypeSelect = document.getElementById('product_type');
    const simpleFields = document.getElementById('simple_product_fields');
    const variableFields = document.getElementById('variable_product_fields');

    function toggleProductType() {
        const type = productTypeSelect.value;
        if (type === 'simple') {
            simpleFields.classList.remove('hidden');
            variableFields.classList.add('hidden');
        } else {
            simpleFields.classList.add('hidden');
            variableFields.classList.remove('hidden');
        }
    }

    productTypeSelect.addEventListener('change', toggleProductType);
    toggleProductType();

    // ==========================================
    // FORM SUBMISSION VIA RESTful API
    // ==========================================
    const form = document.getElementById('product-edit-form');
    const btnSubmit = document.getElementById('btn-submit');
    const btnSubmitText = document.getElementById('btn-submit-text');
    const productId = {{ $product->id }};

    function clearErrors() {
        ['name', 'price', 'stock'].forEach(field => {
            const errEl = document.getElementById(`error-${field}`);
            if (errEl) {
                errEl.classList.add('hidden');
                errEl.querySelector('span').textContent = '';
            }
        });
        const alertBox = document.getElementById('form-alert');
        alertBox.className = 'hidden p-4 rounded-md text-xs font-semibold flex items-start gap-2';
        alertBox.innerHTML = '';
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const formData = new FormData(form);

        btnSubmit.disabled = true;
        btnSubmitText.textContent = 'Đang cập nhật...';

        try {
            // We use POST /api/products/{id} to reliably upload files in PHP
            const res = await fetch(`/api/products/${productId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const json = await res.json();

            if (res.ok && json.success) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-md text-xs font-semibold flex items-start gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Cập nhật sản phẩm thành công! Đang chuyển hướng...'}</span>`;
                alertBox.classList.remove('hidden');
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = "{{ route('admin.products.index') }}";
                }, 1000);
            } else if (res.status === 422) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-md text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
                
                let errListHtml = '';
                if (json.errors) {
                    for (const [key, msgs] of Object.entries(json.errors)) {
                        errListHtml += `<li>${msgs[0]}</li>`;
                        const errEl = document.getElementById(`error-${key}`);
                        if (errEl) {
                            errEl.classList.remove('hidden');
                            errEl.querySelector('span').textContent = msgs[0];
                        }
                    }
                }

                alertBox.innerHTML = `
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-bold">${json.message || 'Dữ liệu không hợp lệ:'}</div>
                        <ul class="list-disc list-inside mt-1 space-y-0.5">${errListHtml}</ul>
                    </div>
                `;
                alertBox.classList.remove('hidden');
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                lucide.createIcons();

                btnSubmit.disabled = false;
                btnSubmitText.textContent = 'Cập nhật sản phẩm (API)';
            } else {
                throw new Error(json.message || 'Lỗi khi cập nhật sản phẩm.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-md text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Lỗi kết nối API.'}</span>`;
            alertBox.classList.remove('hidden');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            lucide.createIcons();

            btnSubmit.disabled = false;
            btnSubmitText.textContent = 'Cập nhật sản phẩm (API)';
        }
    });
</script>
@endsection
