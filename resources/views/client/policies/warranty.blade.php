@extends('layouts.app')

@section('title', 'Chính sách bảo hành - Veloce Store')

@section('content')
@php
    $sitePhone = \App\Models\Setting::get('site_phone', '0123456789');
    $cleanPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
@endphp
<div class="max-w-5xl mx-auto space-y-8 sm:space-y-10 pb-12">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <span>Chính sách</span>
        <span class="text-[#D4D4CE]">/</span>
        <span class="text-[#171717] font-medium">Chính sách bảo hành</span>
    </nav>

    {{-- Editorial Header --}}
    <div class="border-b border-[#E5E5E0] pb-6 space-y-3">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745]">Bảo hành chuẩn chính hãng</p>
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-[#171717]">Chính sách bảo hành giày</h1>
        <p class="max-w-2xl text-xs sm:text-sm leading-relaxed text-[#737373]">
            Tại <strong class="text-[#171717]">Veloce ShoeShop</strong>, mỗi đôi giày bán ra đều được bảo hành kỹ thuật toàn diện lên đến <strong class="text-[#171717]">06 tháng</strong> về keo dán, đường may và phụ kiện. Hãy để chúng tôi đồng hành cùng từng bước chân của bạn.
        </p>
    </div>

    {{-- Quick Policy Tabs Navigation --}}
    <div class="flex items-center gap-6 overflow-x-auto border-b border-[#E5E5E0] text-xs sm:text-sm scrollbar-none">
        <a href="{{ route('policy.returns') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Chính sách đổi trả
        </a>
        <a href="{{ route('policy.warranty') }}" class="shrink-0 border-b-2 border-[#171717] pb-3 font-semibold text-[#171717] transition-colors">
            Chính sách bảo hành
        </a>
        <a href="{{ route('policy.terms') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Điều khoản sử dụng
        </a>
    </div>

    {{-- Key Highlights --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">01 • Thời hạn</p>
            <h4 class="font-bold text-sm text-[#171717]">Bảo hành 06 tháng</h4>
            <p class="text-xs leading-relaxed text-[#737373]">Bảo hành miễn phí toàn bộ lỗi bung keo, đứt chỉ trên thân và đế giày.</p>
        </div>

        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">02 • Chăm sóc</p>
            <h4 class="font-bold text-sm text-[#171717]">Vệ sinh &amp; Chăm sóc</h4>
            <p class="text-xs leading-relaxed text-[#737373]">Hỗ trợ làm sạch cơ bản và bảo dưỡng da/vải giày khi gửi về bảo hành.</p>
        </div>

        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">03 • Thời gian</p>
            <h4 class="font-bold text-sm text-[#171717]">Xử lý nhanh chóng</h4>
            <p class="text-xs leading-relaxed text-[#737373]">Thời gian sửa chữa và hoàn trả từ 3 - 5 ngày làm việc.</p>
        </div>
    </div>

    {{-- Main Policy Content --}}
    <div class="space-y-8 sm:space-y-10">

        {{-- Section 1: Thời hạn & Điều kiện bảo hành --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-4">
            <div class="border-b border-[#E5E5E0] pb-3.5">
                <h2 class="text-base sm:text-lg font-bold text-[#171717]">1. Thời hạn &amp; Điều kiện bảo hành</h2>
            </div>

            <div class="overflow-x-auto rounded-md border border-[#E5E5E0]">
                <table class="w-full text-left text-xs sm:text-sm">
                    <tbody class="divide-y divide-[#E5E5E0]">
                        <tr>
                            <th class="w-44 sm:w-56 bg-[#F1F1EF] px-4 py-3 font-semibold text-[#171717] align-top">Thời hạn áp dụng</th>
                            <td class="px-4 py-3 text-[#737373]">
                                Tất cả giày Sneaker, Giày thể thao, Giày da mua tại Veloce được áp dụng chính sách bảo hành <strong class="text-[#171717]">06 tháng</strong> tính từ ngày giao hàng thành công.
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-[#F1F1EF] px-4 py-3 font-semibold text-[#171717] align-top">Điều kiện xác nhận</th>
                            <td class="px-4 py-3 text-[#737373]">
                                Áp dụng bảo hành điện tử thông qua <strong class="text-[#171717]">Số điện thoại đặt hàng</strong> hoặc <strong class="text-[#171717]">Mã đơn hàng</strong> (không bắt buộc phải giữ lại phiếu giấy).
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Section 2: Trường hợp được bảo hành / Không được bảo hành --}}
        <section class="space-y-4">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">2. Phạm vi tiếp nhận bảo hành</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-6 rounded-lg bg-[#F1F1EF] border border-[#171717] space-y-3">
                    <h3 class="font-bold text-xs sm:text-sm text-[#171717] flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#171717] shrink-0"></i>
                        <span>Các lỗi ĐƯỢC bảo hành miễn phí</span>
                    </h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#171717] pl-5 list-disc leading-relaxed">
                        <li><strong>Bung keo:</strong> Hở keo mép đế giày, bung keo mũi giày, tách lớp lót hoặc đế giữa (midsole).</li>
                        <li><strong>Đứt chỉ:</strong> Bung chỉ viền may, đứt đường chỉ may trang trí hoặc may chịu lực trên thân giày.</li>
                        <li><strong>Lỗi phụ kiện:</strong> Hỏng mắt cáo xỏ dây, đứt khóa kéo, gãy móc kim loại do lỗi kỹ thuật sản xuất.</li>
                        <li><strong>Lỗi đệm khí / đệm lót:</strong> Bể túi khí (air unit) trong điều kiện vận động bình thường trong 30 ngày đầu.</li>
                    </ul>
                </div>

                <div class="p-6 rounded-lg bg-white border border-[#E5E5E0] space-y-3">
                    <h3 class="font-bold text-xs sm:text-sm text-[#171717] flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-[#D97745] shrink-0"></i>
                        <span>Các trường hợp KHÔNG thuộc phạm vi bảo hành</span>
                    </h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#737373] pl-5 list-disc leading-relaxed">
                        <li>Đế giày bị mòn tự nhiên sau quá trình sử dụng hoặc chơi thể thao trên mặt sân nhám.</li>
                        <li>Thân giày bị trầy xước, rách thủng do va quẹt vật sắc nhọn hoặc động vật cắn.</li>
                        <li>Giày bị biến dạng, nứt gãy da do phơi nắng gắt, sấy nhiệt cao hoặc ngâm nước xà phòng tẩy mạnh.</li>
                        <li>Giày đã được tự ý dán keo 502 (gây cháy da/chảy cao su) hoặc sửa chữa tại các tiệm ngoài.</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- Section 3: Quy trình bảo hành --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#E5E5E0] pb-3.5">
                <h2 class="text-base sm:text-lg font-bold text-[#171717]">3. Quy trình gửi giày bảo hành</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div class="p-4 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 1</span>
                    <p class="text-[#171717] leading-relaxed">
                        Liên hệ Hotline <strong>{{ $sitePhone }}</strong> hoặc gửi hình ảnh tình trạng hư hỏng qua Zalo/Fanpage của Veloce để được thẩm định sơ bộ.
                    </p>
                </div>

                <div class="p-4 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 2</span>
                    <p class="text-[#171717] leading-relaxed">
                        Đóng gói giày sạch sẽ và gửi về Trung tâm kỹ thuật Veloce theo hướng dẫn của nhân viên tư vấn.
                    </p>
                </div>

                <div class="p-4 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 3</span>
                    <p class="text-[#171717] leading-relaxed">
                        Kỹ thuật viên Veloce tiến hành dán keo ép nhiệt chuyên dụng hoặc may gia cố tỉ mỉ trong vòng 3 - 5 ngày.
                    </p>
                </div>

                <div class="p-4 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 4</span>
                    <p class="text-[#171717] leading-relaxed">
                        Vệ sinh làm sạch và gửi trả giày tận tay khách hàng.
                    </p>
                </div>
            </div>
        </section>

        {{-- Section 4: Hỗ trợ trọn đời sau bảo hành --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] p-6 sm:p-8 space-y-2.5">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">4. Hỗ trợ kỹ thuật trọn đời (Sau thời gian bảo hành)</h2>
            <p class="text-xs sm:text-sm leading-relaxed text-[#737373]">
                Đối với những đôi giày đã hết thời hạn 06 tháng bảo hành, Veloce vẫn tiếp tục hỗ trợ sửa chữa, dán keo, may viền đế và thay thế phụ kiện với <strong class="text-[#171717]">mức phí ưu đãi hỗ trợ (chỉ từ 20.000đ - 50.000đ)</strong> giúp khách hàng luôn giữ được đôi giày yêu thích của mình trong trạng thái tốt nhất.
            </p>
        </section>

    </div>

    {{-- Contact CTA --}}
    <div class="rounded-lg bg-[#171717] text-white p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-5">
        <div class="space-y-1 text-center sm:text-left">
            <h3 class="font-bold text-base sm:text-lg">Giày của bạn đang gặp vấn đề kỹ thuật?</h3>
            <p class="text-xs sm:text-sm text-[#A3A3A3]">Gửi ảnh ngay cho đội ngũ kỹ thuật Veloce để được hỗ trợ xử lý nhanh nhất.</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="tel:{{ $cleanPhone }}" class="h-10 px-4 rounded-md border border-white/25 hover:border-white text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="phone-call" class="w-4 h-4"></i> {{ $sitePhone }}
            </a>
            <a href="{{ route('contact') }}" class="h-10 px-5 rounded-md bg-[#D97745] hover:bg-[#c56636] text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="wrench" class="w-4 h-4"></i> Gửi yêu cầu bảo hành
            </a>
        </div>
    </div>

</div>
@endsection
