@extends('layouts.admin')

@section('title', 'Cấu hình Phí Vận Chuyển - Veloce Admin')
@section('page_title', 'Phí Vận Chuyển')

@section('content')

<style>
    .shipping-rates-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    @media (max-width: 767px) {
        .shipping-rates-table,
        .shipping-rates-table tbody,
        .shipping-rates-table tr,
        .shipping-rates-table td {
            display: block;
            width: 100%;
        }

        .shipping-rates-table thead { display: none; }

        .shipping-rates-table tbody { padding: 12px; }

        .shipping-rates-table tr {
            margin-bottom: 12px;
            overflow: hidden;
            border: 1px solid #EAEAE7;
            border-radius: 12px;
            background: #FFFFFF;
        }

        .shipping-rates-table tr:last-child { margin-bottom: 0; }
        .shipping-rates-table td { padding: 0; border: 0; }

        .shipping-rates-table td:first-child {
            padding: 14px 15px;
            border-bottom: 1px solid #EAEAE7;
            background: #FAFAF8;
        }

        .shipping-rates-table td:first-child .region-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .shipping-rates-table td.fee-cell {
            padding: 13px 15px;
            border-bottom: 1px solid #EEEEEB;
        }

        .shipping-rates-table td.fee-cell:last-child { border-bottom: 0; }

        .shipping-rates-table td.fee-cell::before {
            display: block;
            margin-bottom: 7px;
            color: #737373;
            font-size: 11px;
            font-weight: 600;
        }

        .shipping-rates-table .fee-input { width: 100%; }
        .shipping-rates-table .region-name { font-size: 14px; }
    }

    @media (min-width: 768px) {
        .shipping-rates-table tbody tr:hover { background: #FAFAF8; }
        .shipping-rates-table th,
        .shipping-rates-table td { vertical-align: middle; }
        .shipping-rates-table td.fee-cell { min-width: 190px; }
        .shipping-rates-table .fee-input { min-width: 150px; }
    }
</style>

<div class="w-full max-w-full space-y-5 overflow-x-hidden sm:space-y-6">

    {{-- HEADER --}}
    <div class="rounded-xl border border-[#EAEAE7] bg-white p-4 sm:p-5 lg:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#FCF5F0] sm:h-11 sm:w-11">
                    <i data-lucide="truck" class="h-5 w-5 text-[#D97745]"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">Thiết lập giao hàng</p>
                    <h1 class="mt-1 text-lg font-semibold tracking-tight text-[#171717] sm:text-xl lg:text-2xl">
                        Bảng Phí Vận Chuyển
                    </h1>
                    <p class="mt-1 text-xs leading-relaxed text-[#737373] sm:text-sm">
                        Quản lý và cấu hình phí vận chuyển theo từng vùng miền.
                    </p>
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 rounded-md border border-[#F0E6DF] bg-[#FCF8F5] px-2.5 py-1 text-[10px] font-semibold text-[#A65A34] sm:text-xs">
                            <i data-lucide="warehouse" class="h-3.5 w-3.5"></i>
                            Kho hàng: Hà Nội
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="flex items-start gap-2 rounded-xl border border-[#DCE9DF] bg-[#F5FAF6] p-3.5 text-xs text-[#416B4D] sm:items-center sm:p-4 sm:text-sm">
            <i data-lucide="check-circle" class="mt-0.5 h-5 w-5 shrink-0 sm:mt-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('admin.shipping-rates.store') }}" method="POST" class="overflow-hidden rounded-xl border border-[#EAEAE7] bg-white">
        @csrf

        {{-- GENERAL SETTINGS --}}
        <div class="border-b border-[#EAEAE7] px-4 py-5 sm:px-6 sm:py-6">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F5F5F2]">
                    <i data-lucide="settings" class="h-4 w-4 text-[#666660]"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#171717] sm:text-base">Cấu hình chung</h3>
                    <p class="mt-0.5 text-[10px] text-[#8A8A86] sm:text-xs">Thiết lập các thông số vận chuyển mặc định</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2 lg:gap-6">
                {{-- PHÍ MẶC ĐỊNH --}}
                <div class="rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-4">
                    <label class="mb-2 block text-xs font-semibold text-[#404040]">Phí vận chuyển mặc định</label>
                    <div class="relative">
                        <input type="number" min="0" name="shipping_fee"
                            value="{{ old('shipping_fee', \App\Models\Setting::get('shipping_fee', '30000')) }}"
                            class="w-full rounded-lg border border-[#E5E5E2] bg-white px-3.5 py-2.5 pr-9 text-sm text-[#171717] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#8A8A86]">đ</span>
                    </div>
                    <p class="mt-2 text-[10px] leading-relaxed text-[#737373]">Phí áp dụng chung cho đơn hàng chưa đạt điều kiện miễn phí vận chuyển.</p>
                </div>

                {{-- MIỄN PHÍ TỪ --}}
                <div class="rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-4">
                    <label class="mb-2 block text-xs font-semibold text-[#404040]">Miễn phí vận chuyển từ</label>
                    <div class="relative">
                        <input type="number" min="0" name="free_shipping_min"
                            value="{{ old('free_shipping_min', \App\Models\Setting::get('free_shipping_min', '500000')) }}"
                            class="w-full rounded-lg border border-[#E5E5E2] bg-white px-3.5 py-2.5 pr-9 text-sm text-[#171717] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#8A8A86]">đ</span>
                    </div>
                    <p class="mt-2 text-[10px] leading-relaxed text-[#737373]">Đơn hàng đạt hoặc vượt mức này sẽ được miễn phí vận chuyển.</p>
                </div>

                {{-- THỜI GIAN GIAO --}}
                <div class="rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-4">
                    <label class="mb-2 block text-xs font-semibold text-[#404040]">Thời gian giao hàng dự kiến</label>
                    <input type="text" name="shipping_time"
                        value="{{ old('shipping_time', \App\Models\Setting::get('shipping_time', '2 - 5 ngày')) }}"
                        class="w-full rounded-lg border border-[#E5E5E2] bg-white px-3.5 py-2.5 text-sm text-[#171717] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10">
                    <p class="mt-2 text-[10px] text-[#737373]">Ví dụ: 2 - 5 ngày.</p>
                </div>

                {{-- GIAO TOÀN QUỐC --}}
                <div class="flex items-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-4">
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="checkbox" name="allow_national_shipping" value="1" class="peer sr-only"
                            {{ \App\Models\Setting::get('allow_national_shipping', '1') == '1' ? 'checked' : '' }}>
                        <div class="relative h-6 w-11 shrink-0 rounded-full bg-[#D4D4D0] transition after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-[#D4D4D0] after:bg-white after:transition-all peer-focus:outline-none peer-checked:bg-[#D97745] peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                        <div class="ml-3">
                            <span class="block text-sm font-semibold text-[#404040]">Cho phép giao hàng toàn quốc</span>
                            <span class="mt-0.5 block text-[10px] text-[#8A8A86]">Cho phép khách hàng đặt hàng trên toàn quốc.</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        @php
            $regionLabels = [
                'north' => 'Miền Bắc',
                'central' => 'Miền Trung',
                'south' => 'Miền Nam',
            ];

            $typeLabels = [
                'same_province' => 'Cùng Tỉnh / Thành phố (Nội tỉnh)',
                'different_province' => 'Khác Tỉnh / Cùng miền (Ngoại tỉnh)',
                'different_region' => 'Khác miền (Liên miền)',
            ];

            // Hàm helper để lấy giá trị hiện tại
            function getFee($rates, $region, $type) {
                if (isset($rates[$region])) {
                    $rate = $rates[$region]->where('type', $type)->first();

                    if ($rate) return $rate->fee;
                }

                return 0;
            }
        @endphp

        {{-- SHIPPING RATES --}}
        <div>
            <div class="border-b border-[#EAEAE7] px-4 py-4 sm:px-6 sm:py-5">
                <div class="flex items-start gap-3 sm:items-center">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#FCF5F0]">
                        <i data-lucide="map" class="h-4 w-4 text-[#D97745]"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#171717] sm:text-base">Phí vận chuyển theo vùng</h3>
                        <p class="mt-0.5 text-[10px] leading-relaxed text-[#8A8A86] sm:text-xs">
                            Thiết lập mức phí dựa trên khoảng cách giữa kho hàng và địa chỉ nhận hàng.
                        </p>
                    </div>
                </div>
            </div>

            {{-- DESKTOP TABLE / MOBILE CARD --}}
            <div class="overflow-hidden">
                <table class="shipping-rates-table w-full text-left text-sm">
                    <thead class="border-b border-[#EAEAE7] bg-[#FAFAF8] font-semibold text-[#525252]">
                        <tr>
                            <th class="px-5 py-4 lg:px-6">Vùng miền</th>
                            <th class="px-5 py-4 lg:px-6">
                                Cùng Tỉnh
                                <span class="mt-0.5 block text-[10px] font-normal text-[#8A8A86]">Nội tỉnh</span>
                            </th>
                            <th class="px-5 py-4 lg:px-6">
                                Khác Tỉnh
                                <span class="mt-0.5 block text-[10px] font-normal text-[#8A8A86]">Cùng miền</span>
                            </th>
                            <th class="px-5 py-4 lg:px-6">
                                Khác Miền
                                <span class="mt-0.5 block text-[10px] font-normal text-[#8A8A86]">Liên miền</span>
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEEEEB] text-[#404040]">
                        @foreach(['north', 'central', 'south'] as $region)
                            <tr class="transition">
                                {{-- VÙNG --}}
                                <td class="px-5 py-4 lg:px-6">
                                    <div class="region-title">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                                                    {{ $region == 'north'
                                                        ? 'bg-[#FCF5F0] text-[#B9653C]'
                                                        : ($region == 'central'
                                                            ? 'bg-[#F5F5F2] text-[#737373]'
                                                            : 'bg-[#F3F7F3] text-[#66836B]') }}">
                                                    <i data-lucide="{{ $region == 'north'
                                                        ? 'mountain'
                                                        : ($region == 'central'
                                                            ? 'sun'
                                                            : 'map-pin') }}" class="h-4 w-4"></i>
                                                </div>
                                                <div>
                                                    <div class="region-name font-semibold text-[#171717]">{{ $regionLabels[$region] }}</div>
                                                    @if($region == 'north')
                                                        <span class="mt-1 inline-block rounded-md border border-[#F0E6DF] bg-[#FCF8F5] px-2 py-0.5 text-[9px] font-semibold text-[#A65A34]">Kho hàng</span>
                                                    @else
                                                        <span class="mt-1 inline-block text-[9px] text-[#8A8A86]">Khu vực giao hàng</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- CÙNG TỈNH --}}
                                <td class="fee-cell px-5 py-4 lg:px-6" data-label="Cùng Tỉnh / Thành phố (Nội tỉnh)">
                                    <div class="relative">
                                        <input type="number" name="rates[{{ $region }}][same_province]"
                                            value="{{ old("rates.$region.same_province", getFee($rates, $region, 'same_province')) }}"
                                            class="fee-input w-full rounded-lg border border-[#E5E5E2] bg-white py-2.5 pl-3.5 pr-9 text-sm font-semibold text-[#404040] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10"
                                            min="0" required>
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#8A8A86]">đ</span>
                                    </div>
                                </td>

                                {{-- KHÁC TỈNH --}}
                                <td class="fee-cell px-5 py-4 lg:px-6" data-label="Khác Tỉnh / Cùng miền (Ngoại tỉnh)">
                                    <div class="relative">
                                        <input type="number" name="rates[{{ $region }}][different_province]"
                                            value="{{ old("rates.$region.different_province", getFee($rates, $region, 'different_province')) }}"
                                            class="fee-input w-full rounded-lg border border-[#E5E5E2] bg-white py-2.5 pl-3.5 pr-9 text-sm font-semibold text-[#404040] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10"
                                            min="0" required>
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#8A8A86]">đ</span>
                                    </div>
                                </td>

                                {{-- KHÁC MIỀN --}}
                                <td class="fee-cell px-5 py-4 lg:px-6" data-label="Khác Miền (Liên miền)">
                                    <div class="relative">
                                        <input type="number" name="rates[{{ $region }}][different_region]"
                                            value="{{ old("rates.$region.different_region", getFee($rates, $region, 'different_region')) }}"
                                            class="fee-input w-full rounded-lg border border-[#E5E5E2] bg-white py-2.5 pl-3.5 pr-9 text-sm font-semibold text-[#404040] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/10"
                                            min="0" required>
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#8A8A86]">đ</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="border-t border-[#EAEAE7] bg-[#FAFAF8] px-4 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-2 text-[#737373]">
                    <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#8A8A86]"></i>
                    <p class="text-[10px] leading-relaxed sm:text-xs">Kiểm tra lại mức phí trước khi lưu cấu hình.</p>
                </div>
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#D97745] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#C56838] active:bg-[#B85E34] sm:w-auto sm:px-6 sm:text-sm">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Lưu cấu hình phí vận chuyển</span>
                </button>
            </div>
        </div>
    </form>
</div>

@endsection
