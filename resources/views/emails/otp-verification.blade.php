<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã xác thực OTP - Veloce Shoe Shop</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background-color:#ffffff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;box-shadow:0 10px 25px rgba(15,23,42,0.06);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#4f46e5,#7c3aed);padding:24px 28px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:800;letter-spacing:0.5px;">VELOCE SHOE SHOP</h1>
                            <p style="margin:6px 0 0;color:#e0e7ff;font-size:12px;">
                                {{ $purpose === 'change_email' ? 'Xác nhận thay đổi địa chỉ Email' : 'Xác nhận đăng ký tài khoản mới' }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px;font-size:14px;">Xin chào <strong>{{ $recipientName }}</strong>,</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                                @if($purpose === 'change_email')
                                    Bạn vừa yêu cầu thay đổi địa chỉ email tài khoản sang địa chỉ email này. Vui lòng nhập mã OTP dưới đây để hoàn tất:
                                @else
                                    Cảm ơn bạn đã đăng ký tài khoản tại <strong>Veloce Shoe Shop</strong>. Vui lòng nhập mã OTP dưới đây để hoàn tất đăng ký:
                                @endif
                            </p>

                            <div style="background-color:#eef2ff;border:1px dashed #6366f1;border-radius:12px;padding:18px;text-align:center;margin:20px 0;">
                                <span style="display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#4f46e5;margin-bottom:8px;">Mã xác thực OTP</span>
                                <span style="font-size:32px;font-weight:900;letter-spacing:8px;color:#1e1b4b;">{{ $otp }}</span>
                            </div>

                            <p style="margin:0 0 8px;font-size:13px;color:#dc2626;font-weight:700;text-align:center;">
                                Mã OTP chỉ có hiệu lực trong {{ $ttlSeconds }} giây (1 phút).
                            </p>
                            <p style="margin:16px 0 0;font-size:12px;line-height:1.5;color:#64748b;">
                                Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này và không chia sẻ mã cho bất kỳ ai.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f8fafc;padding:16px 28px;text-align:center;border-top:1px solid #e2e8f0;font-size:11px;color:#94a3b8;">
                            &copy; {{ date('Y') }} Veloce Shoe Shop. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
