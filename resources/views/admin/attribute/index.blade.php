@extends('layouts.admin')

@section('title', 'Quản lý Thuộc tính')
@section('page_title', 'Thuộc tính Sản phẩm')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thuộc tính & Giá trị thuộc tính</h2>
            <p class="text-sm text-slate-500">Tạo thuộc tính (Size, Màu sắc...) để phân loại và làm biến thể sản phẩm</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.openAddAttributeModal()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Thêm thuộc tính
            </button>
            <a href="{{ route('admin.attributes.values.trash') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                <i data-lucide="archive" class="w-4 h-4 text-amber-500"></i>
                Thùng rác Giá trị
            </a>
            <a href="{{ route('admin.attributes.trash') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                <i data-lucide="trash-2" class="w-4 h-4 text-red-500"></i>
                Thùng rác Thuộc tính
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-16 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải thuộc tính từ API...</span>
    </div>

    <!-- Main Container -->
    <div id="attribute-main-container" class="hidden space-y-8">
        <!-- 3 MAIN ATTRIBUTES (SIZE, COLOR, MATERIAL) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- KHỐI QUẢN LÝ SIZE -->
            <div id="size-card-container" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
                <!-- Rendered via JS -->
            </div>

            <!-- KHỐI QUẢN LÝ MÀU SẮC -->
            <div id="color-card-container" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
                <!-- Rendered via JS -->
            </div>

            <!-- KHỐI QUẢN LÝ CHẤT LIỆU -->
            <div id="material-card-container" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col">
                <!-- Rendered via JS -->
            </div>
        </div>

        <!-- CÁC THUỘC TÍNH KHÁC -->
        <div id="other-attributes-section" class="hidden">
            <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i data-lucide="layers" class="w-5 h-5 text-slate-500"></i> Các thuộc tính khác
            </h3>
            <div id="other-attributes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Rendered via JS -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Thêm thuộc tính mới -->
<div id="modal-add-attribute" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 max-w-md w-full p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-base flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-5 h-5 text-indigo-600"></i>
                Thêm thuộc tính mới
            </h3>
            <button type="button" onclick="window.closeAddAttributeModal()" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="form-create-attribute" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Tên thuộc tính <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="modal-attr-name" required placeholder="VD: Chiều cao cổ giày, Loại đế..."
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <div id="error-attr-name" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="modal-attr-is-variant" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                    <span class="text-sm font-medium text-slate-700">Dùng làm biến thể sản phẩm (SKU)</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="modal-attr-is-active" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                    <span class="text-sm font-medium text-slate-700">Kích hoạt hoạt động</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="window.closeAddAttributeModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                    Hủy
                </button>
                <button type="submit" id="btn-save-attr" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Tạo thuộc tính</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/attributes') }}";
    let attributesData = [];

    // Toast helper
    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Modal controls
    window.openAddAttributeModal = function() {
        document.getElementById('modal-attr-name').value = '';
        document.getElementById('modal-attr-is-variant').checked = true;
        document.getElementById('modal-attr-is-active').checked = true;
        const errDiv = document.getElementById('error-attr-name');
        if (errDiv) errDiv.classList.add('hidden');
        document.getElementById('modal-add-attribute').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.closeAddAttributeModal = function() {
        document.getElementById('modal-add-attribute').classList.add('hidden');
    };

    // Fetch all attributes
    async function fetchAttributes() {
        const loading = document.getElementById('loading-state');
        const main = document.getElementById('attribute-main-container');

        loading.classList.remove('hidden');
        main.classList.add('hidden');

        try {
            const res = await fetch(`${API_URL}?all=true`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            loading.classList.add('hidden');

            if (json.success && Array.isArray(json.data)) {
                attributesData = json.data;
                renderAllAttributes();
                main.classList.remove('hidden');
                if (window.lucide) lucide.createIcons();
            } else {
                showToast('error', json.message || 'Không thể tải danh sách thuộc tính.');
            }
        } catch (err) {
            loading.classList.add('hidden');
            showToast('error', 'Lỗi kết nối khi tải dữ liệu thuộc tính.');
            console.error(err);
        }
    }

    // Render all blocks
    function renderAllAttributes() {
        const sizeAttr = attributesData.find(a => a.name.toLowerCase() === 'size');
        const colorAttr = attributesData.find(a => a.name.toLowerCase() === 'màu sắc' || a.name.toLowerCase() === 'color');
        const materialAttr = attributesData.find(a => a.name.toLowerCase() === 'chất liệu' || a.name.toLowerCase() === 'material');

        const otherAttrs = attributesData.filter(a => {
            const lower = a.name.toLowerCase();
            return lower !== 'size' && lower !== 'màu sắc' && lower !== 'color' && lower !== 'chất liệu' && lower !== 'material';
        });

        renderSizeCard(sizeAttr);
        renderColorCard(colorAttr);
        renderMaterialCard(materialAttr);
        renderOtherAttributes(otherAttrs);
    }

    // Render Size Card
    function renderSizeCard(sizeAttr) {
        const container = document.getElementById('size-card-container');
        if (!container) return;

        if (sizeAttr) {
            const values = sizeAttr.values || [];
            const valuesHtml = values.length > 0
                ? values.map(val => `
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded-lg text-sm font-bold shadow-sm">
                        ${escapeHtml(val.value)}
                        <button type="button" onclick="window.deleteValue(${val.id}, '${escapeHtml(val.value)}')" class="text-slate-400 hover:text-rose-500 transition ml-1" title="Xóa">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                `).join('')
                : `<span class="text-sm text-slate-400 italic">Chưa có size nào.</span>`;

            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="flex items-center gap-2">
                        <i data-lucide="ruler" class="w-5 h-5 text-indigo-600"></i> Quản lý Size
                    </span>
                    <button type="button" onclick="window.deleteAttribute(${sizeAttr.id}, 'Size')" class="text-slate-400 hover:text-rose-500 transition p-1" title="Xóa thuộc tính Size">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form id="form-add-size" onsubmit="window.handleAddValue(event, ${sizeAttr.id}, 'size')" class="flex flex-col gap-2 mb-6">
                    <input type="text" id="input-size-value" placeholder="Nhập Size mới (VD: 41, 42)" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                    <button type="submit" id="btn-add-size" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="plus" class="w-4 h-4"></i> Thêm Size
                    </button>
                </form>

                <div class="flex-1">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Các Size hiện có:</div>
                    <div class="flex flex-wrap gap-2">
                        ${valuesHtml}
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="ruler" class="w-5 h-5 text-indigo-600"></i> Quản lý Size
                </h3>
                <div class="flex-1 flex flex-col items-center justify-center py-6 text-center">
                    <p class="text-sm text-slate-500 mb-4">Bạn chưa thiết lập thuộc tính Size cho hệ thống.</p>
                    <button type="button" onclick="window.createAttribute('Size', 1, 1)" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold shadow-md transition">
                        Khởi tạo thuộc tính Size
                    </button>
                </div>
            `;
        }
    }

    // Render Color Card
    function renderColorCard(colorAttr) {
        const container = document.getElementById('color-card-container');
        if (!container) return;

        if (colorAttr) {
            const values = colorAttr.values || [];
            const valuesHtml = values.length > 0
                ? values.map(val => {
                    const colorCircle = val.color_code
                        ? `<span class="w-4 h-4 rounded-full border border-slate-300 shadow-inner" style="background-color: ${escapeHtml(val.color_code)}"></span>`
                        : '';
                    return `
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded-lg text-sm font-bold shadow-sm">
                            ${colorCircle}
                            ${escapeHtml(val.value)}
                            <button type="button" onclick="window.deleteValue(${val.id}, '${escapeHtml(val.value)}')" class="text-slate-400 hover:text-rose-500 transition ml-1" title="Xóa">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    `;
                }).join('')
                : `<span class="text-sm text-slate-400 italic">Chưa có màu nào.</span>`;

            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="flex items-center gap-2">
                        <i data-lucide="palette" class="w-5 h-5 text-rose-500"></i> Quản lý Màu sắc
                    </span>
                    <button type="button" onclick="window.deleteAttribute(${colorAttr.id}, 'Màu sắc')" class="text-slate-400 hover:text-rose-500 transition p-1" title="Xóa thuộc tính Màu sắc">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form id="form-add-color" onsubmit="window.handleAddValue(event, ${colorAttr.id}, 'color')" class="flex flex-col gap-2 mb-6">
                    <div class="flex gap-2">
                        <input type="text" id="input-color-value" placeholder="Tên màu (VD: Đỏ, Trắng)" required class="flex-1 min-w-0 px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm">
                        <input type="color" id="input-color-code" value="#ef4444" class="w-10 h-10 shrink-0 p-1 rounded-lg border border-slate-200 cursor-pointer bg-white" title="Chọn mã màu">
                    </div>
                    <button type="submit" id="btn-add-color" class="w-full py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg text-sm font-bold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="plus" class="w-4 h-4"></i> Thêm Màu
                    </button>
                </form>

                <div class="flex-1">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Các Màu hiện có:</div>
                    <div class="flex flex-wrap gap-2">
                        ${valuesHtml}
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="palette" class="w-5 h-5 text-rose-500"></i> Quản lý Màu sắc
                </h3>
                <div class="flex-1 flex flex-col items-center justify-center py-6 text-center">
                    <p class="text-sm text-slate-500 mb-4">Bạn chưa thiết lập thuộc tính Màu sắc cho hệ thống.</p>
                    <button type="button" onclick="window.createAttribute('Màu sắc', 1, 1)" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg text-sm font-bold shadow-md transition">
                        Khởi tạo thuộc tính Màu sắc
                    </button>
                </div>
            `;
        }
    }

    // Render Material Card
    function renderMaterialCard(materialAttr) {
        const container = document.getElementById('material-card-container');
        if (!container) return;

        if (materialAttr) {
            const values = materialAttr.values || [];
            const valuesHtml = values.length > 0
                ? values.map(val => `
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded-lg text-sm font-bold shadow-sm">
                        ${escapeHtml(val.value)}
                        <button type="button" onclick="window.deleteValue(${val.id}, '${escapeHtml(val.value)}')" class="text-slate-400 hover:text-rose-500 transition ml-1" title="Xóa">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                `).join('')
                : `<span class="text-sm text-slate-400 italic">Chưa có chất liệu nào.</span>`;

            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="flex items-center gap-2">
                        <i data-lucide="box" class="w-5 h-5 text-emerald-500"></i> Quản lý Chất liệu
                    </span>
                    <button type="button" onclick="window.deleteAttribute(${materialAttr.id}, 'Chất liệu')" class="text-slate-400 hover:text-rose-500 transition p-1" title="Xóa thuộc tính Chất liệu">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form id="form-add-material" onsubmit="window.handleAddValue(event, ${materialAttr.id}, 'material')" class="flex flex-col gap-2 mb-6">
                    <input type="text" id="input-material-value" placeholder="Nhập Chất liệu (VD: Da, Vải, Cao su)" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                    <button type="submit" id="btn-add-material" class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-bold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="plus" class="w-4 h-4"></i> Thêm Chất liệu
                    </button>
                </form>

                <div class="flex-1">
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Các Chất liệu hiện có:</div>
                    <div class="flex flex-wrap gap-2">
                        ${valuesHtml}
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = `
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="box" class="w-5 h-5 text-emerald-500"></i> Quản lý Chất liệu
                </h3>
                <div class="flex-1 flex flex-col items-center justify-center py-6 text-center">
                    <p class="text-sm text-slate-500 mb-4">Bạn chưa thiết lập thuộc tính Chất liệu cho hệ thống.</p>
                    <button type="button" onclick="window.createAttribute('Chất liệu', 0, 1)" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-bold shadow-md transition">
                        Khởi tạo thuộc tính Chất liệu
                    </button>
                </div>
            `;
        }
    }

    // Render Other Attributes
    function renderOtherAttributes(otherAttrs) {
        const section = document.getElementById('other-attributes-section');
        const grid = document.getElementById('other-attributes-grid');
        if (!section || !grid) return;

        if (!otherAttrs || otherAttrs.length === 0) {
            section.classList.add('hidden');
            grid.innerHTML = '';
            return;
        }

        section.classList.remove('hidden');
        grid.innerHTML = otherAttrs.map(attr => {
            const values = attr.values || [];
            const valuesHtml = values.length > 0
                ? values.map(val => `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-700 rounded-lg text-xs font-medium">
                        ${escapeHtml(val.value)}
                        <button type="button" onclick="window.deleteValue(${val.id}, '${escapeHtml(val.value)}')" class="text-slate-400 hover:text-rose-500 transition ml-1">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </span>
                `).join('')
                : `<span class="text-xs text-slate-400 italic">Chưa có giá trị nào.</span>`;

            const variantBadge = attr.is_variant
                ? `<span class="px-2 py-0.5 text-[10px] uppercase font-bold bg-indigo-50 text-indigo-600 border border-indigo-200 rounded">Biến thể</span>`
                : '';

            return `
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <h4 class="font-bold text-slate-800 flex items-center gap-2">
                                ${escapeHtml(attr.name)}
                                ${variantBadge}
                            </h4>
                            <button type="button" onclick="window.deleteAttribute(${attr.id}, '${escapeHtml(attr.name)}')" class="p-1.5 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-md transition" title="Xóa thuộc tính">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="p-4">
                            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Giá trị hiện có:</div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                ${valuesHtml}
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50/50 border-t border-slate-100">
                        <form onsubmit="window.handleOtherAddValue(event, ${attr.id})" class="flex items-center gap-2">
                            <input type="text" name="value" placeholder="Nhập giá trị mới" required class="flex-1 px-3 py-1.5 rounded-md border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-slate-500">
                            <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-md text-xs font-semibold transition shrink-0 flex items-center gap-1">
                                <i data-lucide="plus" class="w-3 h-3"></i> Thêm
                            </button>
                        </form>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Add Value Submit Handler for Size / Color / Material
    window.handleAddValue = async function(event, attributeId, type) {
        event.preventDefault();
        let value = '';
        let colorCode = null;
        let submitBtn = null;

        if (type === 'size') {
            const input = document.getElementById('input-size-value');
            value = input ? input.value.trim() : '';
            submitBtn = document.getElementById('btn-add-size');
        } else if (type === 'color') {
            const inputVal = document.getElementById('input-color-value');
            const inputColor = document.getElementById('input-color-code');
            value = inputVal ? inputVal.value.trim() : '';
            colorCode = inputColor ? inputColor.value : null;
            submitBtn = document.getElementById('btn-add-color');
        } else if (type === 'material') {
            const input = document.getElementById('input-material-value');
            value = input ? input.value.trim() : '';
            submitBtn = document.getElementById('btn-add-material');
        }

        if (!value) return;

        if (submitBtn) submitBtn.disabled = true;

        try {
            const payload = { value: value };
            if (colorCode) payload.color_code = colorCode;

            const res = await fetch(`${API_URL}/${attributeId}/values`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Thêm giá trị thành công.');
                fetchAttributes();
            } else {
                showToast('error', json.message || 'Lỗi khi thêm giá trị.');
                if (submitBtn) submitBtn.disabled = false;
            }
        } catch (err) {
            showToast('error', 'Không thể kết nối đến API.');
            console.error(err);
            if (submitBtn) submitBtn.disabled = false;
        }
    };

    // Add Value for other custom attributes
    window.handleOtherAddValue = async function(event, attributeId) {
        event.preventDefault();
        const form = event.target;
        const input = form.querySelector('input[name="value"]');
        const submitBtn = form.querySelector('button[type="submit"]');
        const value = input ? input.value.trim() : '';

        if (!value) return;
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(`${API_URL}/${attributeId}/values`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ value: value })
            });

            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Thêm giá trị thành công.');
                fetchAttributes();
            } else {
                showToast('error', json.message || 'Lỗi khi thêm giá trị.');
                if (submitBtn) submitBtn.disabled = false;
            }
        } catch (err) {
            showToast('error', 'Không thể gửi dữ liệu đến API.');
            console.error(err);
            if (submitBtn) submitBtn.disabled = false;
        }
    };

    // Delete Value
    window.deleteValue = async function(valId, valName) {
        if (!confirm(`Bạn có chắc muốn xóa giá trị "${valName}"?`)) {
            return;
        }

        try {
            const res = await fetch(`${API_URL}/values/${valId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Đã chuyển giá trị vào thùng rác.');
                fetchAttributes();
            } else {
                showToast('error', json.message || 'Không thể xóa giá trị.');
            }
        } catch (err) {
            showToast('error', 'Lỗi khi gửi yêu cầu xóa giá trị.');
            console.error(err);
        }
    };

    // Create Attribute
    window.createAttribute = async function(name, isVariant = true, isActive = true) {
        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: name,
                    is_variant: isVariant ? 1 : 0,
                    is_active: isActive ? 1 : 0
                })
            });
            const json = await res.json();

            if (res.status === 201 || json.success) {
                showToast('success', json.message || `Đã tạo thuộc tính ${name}.`);
                closeAddAttributeModal();
                fetchAttributes();
            } else {
                showToast('error', json.message || 'Lỗi tạo thuộc tính.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi tạo thuộc tính.');
            console.error(err);
        }
    };

    // Delete Attribute
    window.deleteAttribute = async function(attrId, attrName) {
        if (!confirm(`Bạn có chắc muốn chuyển thuộc tính "${attrName}" và các giá trị của nó vào thùng rác?`)) {
            return;
        }

        try {
            const res = await fetch(`${API_URL}/${attrId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Đã chuyển thuộc tính vào thùng rác.');
                fetchAttributes();
            } else {
                showToast('error', json.message || 'Không thể xóa thuộc tính.');
            }
        } catch (err) {
            showToast('error', 'Lỗi khi gửi yêu cầu xóa thuộc tính.');
            console.error(err);
        }
    };

    // Modal Form Create Attribute Submit
    const formCreateAttr = document.getElementById('form-create-attribute');
    if (formCreateAttr) {
        formCreateAttr.addEventListener('submit', async function(e) {
            e.preventDefault();
            const name = document.getElementById('modal-attr-name').value.trim();
            const isVariant = document.getElementById('modal-attr-is-variant').checked;
            const isActive = document.getElementById('modal-attr-is-active').checked;
            const btnSave = document.getElementById('btn-save-attr');
            const errDiv = document.getElementById('error-attr-name');

            if (!name) return;
            btnSave.disabled = true;

            try {
                const res = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name,
                        is_variant: isVariant ? 1 : 0,
                        is_active: isActive ? 1 : 0
                    })
                });
                const json = await res.json();

                if (res.status === 201 || json.success) {
                    showToast('success', json.message || 'Thêm thuộc tính mới thành công!');
                    closeAddAttributeModal();
                    fetchAttributes();
                } else if (res.status === 422 && json.errors && json.errors.name) {
                    if (errDiv) {
                        errDiv.classList.remove('hidden');
                        errDiv.querySelector('span').textContent = json.errors.name[0];
                    }
                } else {
                    showToast('error', json.message || 'Lỗi xử lý API.');
                }
            } catch (err) {
                showToast('error', 'Không thể kết nối đến API.');
                console.error(err);
            } finally {
                btnSave.disabled = false;
            }
        });
    }

    // Init
    fetchAttributes();
})();
</script>
@endsection
