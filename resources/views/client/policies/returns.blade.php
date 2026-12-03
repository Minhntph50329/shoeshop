@extends('layouts.app')

@section('title', 'Chính sách đổi trả - Veloce Store')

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
        <span class="text-[#171717] font-medium">Chính sách đổi trả</span>
    </nav>

    {{-- Editorial Header --}}
    <div class="border-b border-[#E5E5E0] pb-6 space-y-3">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745]">Cam kết quyền lợi khách hàng</p>
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-[#171717]">Chính sách đổi trả &amp; Hoàn tiền</h1>
        <p class="max-w-2xl text-xs sm:text-sm leading-relaxed text-[#737373]">
            Tại <strong class="text-[#171717]">Veloce ShoeShop</strong>, chúng tôi hiểu việc chọn đúng đôi giày ưng ý và vừa vặn là vô cùng quan trọng. Chính sách đổi trả linh hoạt lên đến <strong class="text-[#171717]">7 ngày</strong> sẽ giúp bạn luôn an tâm khi mua sắm.
        </p>
    </div>

    {{-- Quick Policy Tabs Navigation --}}
    <div class="flex items-center gap-6 overflow-x-auto border-b border-[#E5E5E0] text-xs sm:text-sm scrollbar-none">
        <a href="{{ route('policy.returns') }}" class="shrink-0 border-b-2 border-[#171717] pb-3 font-semibold text-[#171717] transition-colors">
            Chính sách đổi trả
        </a>
        <a href="{{ route('policy.warranty') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Chính sách bảo hành
        </a>
        <a href="{{ route('policy.terms') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Điều khoản sử dụng
        </a>
    </div>

    {{-- Highlight Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">01 • Linh hoạt</p>
            <h4 class="font-bold text-sm text-[#171717]">7 ngày đổi size miễn phí</h4>
            <p class="text-xs leading-relaxed text-[#737373]">Hỗ trợ đổi size hoặc đổi mẫu nhanh chóng nếu mang không vừa chân.</p>
        </div>

        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">02 • Bảo vệ</p>
            <h4 class="font-bold text-sm text-[#171717]">Miễn phí ship khi lỗi</h4>
            <p class="text-xs leading-relaxed text-[#737373]">100% chi phí vận chuyển 2 chiều do shop chịu nếu giày bị lỗi do nhà sản xuất.</p>
        </div>

        <div class="rounded-lg border border-[#E5E5E0] bg-white p-5 space-y-1.5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#D97745]">03 • Tiện lợi</p>
            <h4 class="font-bold text-sm text-[#171717]">Thu hồi tận nhà</h4>
            <p class="text-xs leading-relaxed text-[#737373]">Shipper sẽ đến tận địa chỉ của bạn lấy lại giày đổi, không cần đem ra bưu cục.</p>
        </div>
    </div>

    {{-- Main Policy Content --}}
    <div class="space-y-8 sm:space-y-10">

        {{-- Section 1 --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">1. Thời gian &amp; Phạm vi áp dụng</h2>
            <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm text-[#737373] leading-relaxed">
                <li>Khách hàng được hỗ trợ đổi trả sản phẩm trong vòng <strong class="text-[#171717]">07 ngày</strong> kể từ thời điểm nhận hàng thành công từ đơn vị vận chuyển.</li>
                <li>Áp dụng cho toàn bộ các đơn hàng đặt mua trực tiếp tại website <strong class="text-[#171717]">Veloce ShoeShop</strong>.</li>
                <li>Mỗi đơn hàng được hỗ trợ đổi tối đa <strong class="text-[#171717]">01 lần</strong> (trừ các trường hợp phát sinh lỗi kỹ thuật từ nhà sản xuất).</li>
            </ul>
        </section>

        {{-- Section 2 --}}
        <section class="space-y-4">
            <div class="space-y-1.5">
                <h2 class="text-base sm:text-lg font-bold text-[#171717]">2. Điều kiện để được đổi trả sản phẩm</h2>
                <p class="text-xs sm:text-sm text-[#737373]">
                    Để đảm bảo chất lượng giày đến tay khách hàng sau luôn hoàn hảo, sản phẩm yêu cầu đổi trả cần đáp ứng các tiêu chuẩn sau:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-6 rounded-lg bg-[#F1F1EF] border border-[#171717] space-y-3">
                    <h3 class="font-bold text-xs sm:text-sm text-[#171717] flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#171717] shrink-0"></i>
                        <span>Đủ điều kiện chấp nhận đổi trả</span>
                    </h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#171717] pl-5 list-disc leading-relaxed">
                        <li>Giày <strong>chưa qua sử dụng</strong>, không mang ra ngoài đường (chỉ thử giày trên sàn nhà sạch hoặc thảm).</li>
                        <li>Đế giày, lót giày và thân giày còn nguyên vẹn, không dính bụi đất, trầy xước hay có mùi lạ.</li>
                        <li>Còn đầy đủ <strong>hộp giày gốc (Original Box)</strong>, nguyên tag/mác, dây giày dự phòng, giấy gói và túi bảo quản đi kèm (nếu có).</li>
                        <li>Có mã đơn hàng hoặc số điện thoại đã mua hàng tại Veloce.</li>
                    </ul>
                </div>

                <div class="p-6 rounded-lg bg-white border border-[#E5E5E0] space-y-3">
                    <h3 class="font-bold text-xs sm:text-sm text-[#171717] flex items-center gap-2">
                        <i data-lucide="x-circle" class="w-4 h-4 text-[#D97745] shrink-0"></i>
                        <span>Từ chối hỗ trợ đổi trả</span>
                    </h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#737373] pl-5 list-disc leading-relaxed">
                        <li>Giày đã mang ngoài trời, đế bị mòn, dơ bẩn hoặc gập gãy nếp nặng ở mũi giày.</li>
                        <li>Hộp giày bị rách nát, dán băng keo trực tiếp lên hộp gốc hoặc làm mất hộp.</li>
                        <li>Sản phẩm đã bị can thiệp sửa chữa, giặt tẩy hoặc dán keo bên ngoài.</li>
                        <li>Sản phẩm trong chương trình <strong class="text-[#171717]">Xả hàng tồn kho (Final Clearance)</strong> hoặc Flash Sale có ghi chú không đổi trả.</li>
                        <li>Quá thời hạn 07 ngày kể từ khi nhận hàng.</li>
                    </ul>
                </div>
            </div>

            <div class="p-4 bg-[#D97745]/10 rounded-md border border-[#D97745]/40 text-[#171717] text-xs sm:text-sm flex items-start gap-2.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0 text-[#D97745] mt-0.5"></i>
                <span><strong>Lưu ý khi gửi trả giày:</strong> Vui lòng dùng một thùng carton hoặc bọc túi nilong bên ngoài hộp giày gốc trước khi dán tem vận chuyển. Không dán trực tiếp băng dính lên hộp giày chính hãng của sản phẩm.</span>
            </div>
        </section>

        {{-- Section 3 --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-5">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">3. Quy trình 4 bước đổi trả đơn giản</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="p-4 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 01</span>
                    <h4 class="font-bold text-xs sm:text-sm text-[#171717]">Gửi yêu cầu</h4>
                    <p class="text-xs text-[#737373] leading-relaxed">Vào mục <a href="{{ route('my-orders') }}" class="text-[#171717] font-semibold underline hover:text-[#D97745]">Đơn hàng của tôi</a> chọn Đổi/Trả hoặc nhắn tin cho CSKH.</p>
                </div>

                <div class="p-4 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 02</span>
                    <h4 class="font-bold text-xs sm:text-sm text-[#171717]">Xác nhận đơn</h4>
                    <p class="text-xs text-[#737373] leading-relaxed">Chuyên viên Veloce xác nhận thông tin đổi size / mẫu và duyệt yêu cầu trong 2 - 4 giờ.</p>
                </div>

                <div class="p-4 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 03</span>
                    <h4 class="font-bold text-xs sm:text-sm text-[#171717]">Giao nhận tận nơi</h4>
                    <p class="text-xs text-[#737373] leading-relaxed">Shipper mang đôi giày mới đến đổi đồng thời nhận lại đôi giày cũ ngay tại nhà bạn.</p>
                </div>

                <div class="p-4 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">Bước 04</span>
                    <h4 class="font-bold text-xs sm:text-sm text-[#171717]">Hoàn tất</h4>
                    <p class="text-xs text-[#737373] leading-relaxed">Bạn nhận được đôi giày ưng ý nhất hoặc nhận tiền hoàn lại qua tài khoản ngân hàng.</p>
                </div>
            </div>
        </section>

        {{-- Section 4 --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-4">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">4. Chi phí vận chuyển khi đổi trả</h2>
            <div class="overflow-x-auto rounded-md border border-[#E5E5E0]">
                <table class="w-full text-xs sm:text-sm text-left">
                    <thead class="bg-[#F1F1EF] text-[#171717] font-semibold border-b border-[#E5E5E0]">
                        <tr>
                            <th class="p-3.5">Lý do đổi hàng</th>
                            <th class="p-3.5">Phí vận chuyển</th>
                            <th class="p-3.5">Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E5E0] text-[#737373]">
                        <tr>
                            <td class="p-3.5 font-semibold text-[#171717]">Lỗi do sản xuất (Bung keo, rách da, đứt chỉ)</td>
                            <td class="p-3.5 text-emerald-700 font-semibold">Miễn phí 100%</td>
                            <td class="p-3.5">Veloce chi trả toàn bộ phí vận chuyển 2 chiều.</td>
                        </tr>
                        <tr>
                            <td class="p-3.5 font-semibold text-[#171717]">Giao nhầm size, sai màu, sai sản phẩm</td>
                            <td class="p-3.5 text-emerald-700 font-semibold">Miễn phí 100%</td>
                            <td class="p-3.5">Đổi mới ngay lập tức cho khách hàng.</td>
                        </tr>
                        <tr>
                            <td class="p-3.5 font-semibold text-[#171717]">Đổi size do mang không vừa (Khách chọn nhầm)</td>
                            <td class="p-3.5 text-[#D97745] font-semibold">Đồng giá 30.000đ</td>
                            <td class="p-3.5">Shop hỗ trợ 50% phí, khách hàng chỉ thanh toán 30.000đ cho shipper.</td>
                        </tr>
                        <tr>
                            <td class="p-3.5 font-semibold text-[#171717]">Đổi sang mẫu khác theo nhu cầu cá nhân</td>
                            <td class="p-3.5 text-[#171717] font-medium">Khách chi trả phí ship</td>
                            <td class="p-3.5">Khách bù thêm chênh lệch nếu mẫu mới có giá cao hơn.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Section 5 --}}
        <section class="rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] p-6 sm:p-8 space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">5. Quy định hoàn tiền (Refund)</h2>
            <p class="text-xs sm:text-sm text-[#737373]">
                Trong trường hợp sản phẩm hết size để đổi hoặc khách hàng không lựa chọn được sản phẩm thay thế ưng ý:
            </p>
            <ul class="list-disc pl-5 space-y-1.5 text-xs sm:text-sm text-[#737373] leading-relaxed">
                <li>Tiền sẽ được hoàn trả qua số tài khoản ngân hàng chính chủ của khách hàng.</li>
                <li>Thời gian xử lý hoàn tiền: Từ <strong class="text-[#171717]">24h - 48h làm việc</strong> kể từ khi bộ phận kho Veloce nhận được sản phẩm hoàn về và kiểm tra hợp lệ.</li>
                <li>Trường hợp thanh toán trực tuyến qua <strong class="text-[#171717]">VNPAY</strong>: Tiền sẽ được hoàn trả về đúng thẻ/tài khoản ngân hàng đã thanh toán theo quy định của cổng thanh toán.</li>
            </ul>
        </section>

    </div>

    {{-- Contact CTA --}}
    <div class="rounded-lg bg-[#171717] text-white p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-5">
        <div class="space-y-1 text-center sm:text-left">
            <h3 class="font-bold text-base sm:text-lg">Cần hỗ trợ đổi size hoặc tư vấn thêm?</h3>
            <p class="text-xs sm:text-sm text-[#A3A3A3]">Đội ngũ chuyên viên của Veloce luôn sẵn sàng hỗ trợ bạn từ 8:00 - 22:00 hàng ngày.</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="tel:{{ $cleanPhone }}" class="h-10 px-4 rounded-md border border-white/25 hover:border-white text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="phone-call" class="w-4 h-4"></i> {{ $sitePhone }}
            </a>
            <a href="{{ route('contact') }}" class="h-10 px-5 rounded-md bg-[#D97745] hover:bg-[#c56636] text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="message-square" class="w-4 h-4"></i> Gửi tin nhắn
            </a>
        </div>
    </div>

</div>
@endsection
