@extends('layouts.app')

@section('title', 'Điều khoản sử dụng - Veloce Store')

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
        <span class="text-[#171717] font-medium">Điều khoản sử dụng</span>
    </nav>

    {{-- Editorial Header --}}
    <div class="border-b border-[#E5E5E0] pb-6 space-y-3">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745]">Quy định &amp; Thỏa thuận dịch vụ</p>
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-[#171717]">Điều khoản sử dụng website</h1>
        <p class="max-w-2xl text-xs sm:text-sm leading-relaxed text-[#737373]">
            Chào mừng quý khách đến với website thương mại điện tử <strong class="text-[#171717]">Veloce ShoeShop</strong>. Khi truy cập và thực hiện đặt hàng trên hệ thống, quý khách đồng ý tuân thủ các điều khoản và quy định dưới đây.
        </p>
    </div>

    {{-- Quick Policy Tabs Navigation --}}
    <div class="flex items-center gap-6 overflow-x-auto border-b border-[#E5E5E0] text-xs sm:text-sm scrollbar-none">
        <a href="{{ route('policy.returns') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Chính sách đổi trả
        </a>
        <a href="{{ route('policy.warranty') }}" class="shrink-0 border-b-2 border-transparent pb-3 font-medium text-[#737373] hover:text-[#171717] transition-colors">
            Chính sách bảo hành
        </a>
        <a href="{{ route('policy.terms') }}" class="shrink-0 border-b-2 border-[#171717] pb-3 font-semibold text-[#171717] transition-colors">
            Điều khoản sử dụng
        </a>
    </div>

    {{-- Main Terms Content --}}
    <div class="rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-10 space-y-8 text-[#171717] leading-relaxed">

        {{-- Section 1 --}}
        <section class="space-y-3">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">1. Chấp thuận điều khoản</h2>
            <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">
                Bằng việc truy cập, tạo tài khoản và mua sắm tại website <strong class="text-[#171717]">Veloce ShoeShop</strong>, quý khách cam kết đã đọc, hiểu rõ và đồng ý bị ràng buộc bởi các Điều khoản sử dụng này cũng như Chính sách đổi trả, Chính sách bảo hành và Chính sách bảo mật thông tin của chúng tôi. Veloce có quyền điều chỉnh nội dung điều khoản bất kỳ lúc nào và sẽ thông báo cập nhật công khai trên website.
            </p>
        </section>

        {{-- Section 2 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">2. Đăng ký tài khoản &amp; Bảo mật</h2>
            <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm text-[#737373] leading-relaxed">
                <li>Khách hàng chịu trách nhiệm cung cấp thông tin chính xác, đầy đủ và cập nhật (Họ tên, Số điện thoại, Địa chỉ nhận hàng, Email) khi đặt hàng hoặc tạo tài khoản.</li>
                <li>Khách hàng có trách nhiệm tự bảo mật mật khẩu tài khoản và thông tin đăng nhập của mình, không chia sẻ cho người khác. Mọi giao dịch phát sinh từ tài khoản của bạn sẽ được xem là hợp lệ.</li>
                <li>Veloce có quyền tạm khóa hoặc chấm dứt tài khoản nếu phát hiện hành vi gian lận, phá hoại hệ thống hoặc cung cấp thông tin giả mạo.</li>
            </ul>
        </section>

        {{-- Section 3 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">3. Đặt hàng &amp; Xác nhận đơn hàng</h2>
            <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm text-[#737373] leading-relaxed">
                <li>Khi đặt hàng thành công trên website, hệ thống sẽ gửi email thông báo xác nhận kèm mã đơn hàng duy nhất (ví dụ: <code class="px-1.5 py-0.5 rounded bg-[#F1F1EF] text-[#171717] font-mono text-xs">ORD-202611...</code>).</li>
                <li>Khách hàng có quyền tự hủy đơn hàng trực tiếp trên hệ thống khi đơn hàng đang ở trạng thái <strong class="text-[#171717]">"Chờ xác nhận"</strong>. Sau khi đơn đã được chuyển sang "Đang xử lý" hoặc "Đang giao hàng", khách hàng cần liên hệ hotline để được hỗ trợ.</li>
                <li>Veloce có quyền từ chối hoặc hủy bỏ đơn hàng trong trường hợp: sản phẩm hết hàng đột xuất, thông tin giao hàng không thể liên lạc được hoặc nghi vấn gian lận mã giảm giá.</li>
            </ul>
        </section>

        {{-- Section 4 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">4. Giá cả &amp; Phương thức thanh toán</h2>
            <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm text-[#737373] leading-relaxed">
                <li>Giá bán hiển thị trên website là giá chính thức bằng Việt Nam Đồng (VNĐ). Giá chưa bao gồm phí vận chuyển (sẽ được tự động tính toán chi tiết tại bước Thanh toán tùy theo khu vực nhận hàng).</li>
                <li>Chúng tôi hỗ trợ 2 hình thức thanh toán an toàn:
                    <ul class="list-disc pl-5 mt-2 space-y-1.5">
                        <li><strong class="text-[#171717]">COD (Thanh toán khi nhận hàng):</strong> Khách hàng thanh toán tiền mặt cho nhân viên giao hàng sau khi kiểm tra kiện hàng.</li>
                        <li><strong class="text-[#171717]">Thanh toán trực tuyến (VNPAY):</strong> Qua thẻ ATM nội địa, Internet Banking hoặc quét mã QR Code an toàn tuyệt đối.</li>
                    </ul>
                </li>
            </ul>
        </section>

        {{-- Section 5 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">5. Quyền đồng kiểm khi nhận hàng</h2>
            <div class="p-5 rounded-md bg-[#F1F1EF] border border-[#E5E5E0] text-xs sm:text-sm text-[#171717] space-y-2">
                <p>Khách hàng mua sắm tại Veloce có quyền <strong>ĐỒNG KIỂM HÀNG</strong> trước mặt bưu tá giao hàng:</p>
                <ul class="list-disc pl-5 space-y-1.5 text-[#737373]">
                    <li>Kiểm tra ngoại quan gói hàng, hộp giày, tem niêm phong.</li>
                    <li>Mở hộp kiểm tra đúng mẫu, đúng màu sắc và đúng size giày đã đặt.</li>
                    <li><em>Lưu ý: Không thử giày dơ ngoài đường hoặc làm rách hộp trước khi thanh toán. Nếu phát hiện sai sót, quý khách có quyền từ chối nhận hàng ngay tại chỗ mà không mất phí.</em></li>
                </ul>
            </div>
        </section>

        {{-- Section 6 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">6. Quyền sở hữu trí tuệ</h2>
            <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">
                Toàn bộ nội dung trên website bao gồm hình ảnh sản phẩm độc quyền, video, thiết kế giao diện, logo thương hiệu Veloce, bài viết blog và mã nguồn đều thuộc quyền sở hữu trí tuệ của Veloce ShoeShop. Nghiêm cấm mọi hành vi sao chép, trích dẫn nhằm mục đích thương mại mà không có sự đồng ý bằng văn bản từ chúng tôi.
            </p>
        </section>

        {{-- Section 7 --}}
        <section class="space-y-3 border-t border-[#E5E5E0] pt-7">
            <h2 class="text-base sm:text-lg font-bold text-[#171717]">7. Luật áp dụng &amp; Giải quyết tranh chấp</h2>
            <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">
                Các điều khoản này được diễn giải và điều chỉnh theo pháp luật của nước Cộng hòa Xã hội Chủ nghĩa Việt Nam. Mọi bất đồng hoặc khiếu nại phát sinh từ giao dịch mua sắm tại Veloce trước hết sẽ được ưu tiên thương lượng hòa giải trên tinh thần tôn trọng và bảo vệ tối đa quyền lợi chính đáng của khách hàng.
            </p>
        </section>

    </div>

    {{-- Contact CTA --}}
    <div class="rounded-lg bg-[#171717] text-white p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-5">
        <div class="space-y-1 text-center sm:text-left">
            <h3 class="font-bold text-base sm:text-lg">Bạn có bất kỳ câu hỏi nào về điều khoản?</h3>
            <p class="text-xs sm:text-sm text-[#A3A3A3]">Đội ngũ pháp lý và chăm sóc khách hàng của Veloce luôn sẵn lòng giải đáp minh bạch.</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="tel:{{ $cleanPhone }}" class="h-10 px-4 rounded-md border border-white/25 hover:border-white text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="phone-call" class="w-4 h-4"></i> {{ $sitePhone }}
            </a>
            <a href="{{ route('contact') }}" class="h-10 px-5 rounded-md bg-[#D97745] hover:bg-[#c56636] text-white text-xs font-semibold transition-colors flex items-center gap-2">
                <i data-lucide="help-circle" class="w-4 h-4"></i> Liên hệ trợ giúp
            </a>
        </div>
    </div>

</div>
@endsection
