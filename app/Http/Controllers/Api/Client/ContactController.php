<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Contact\StoreContactApiRequest;
use App\Http\Resources\Client\ContactResource;
use App\Models\Contact;
use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * GET /api/client/contact
     * Lấy thông tin liên hệ cửa hàng & thông tin người dùng (nếu đăng nhập)
     */
    public function index()
    {
        $sitePhone   = \App\Models\Setting::get('site_phone', '0952269700');
        $siteEmail   = \App\Models\Setting::get('site_email', 'contact@veloce.vn');
        $siteAddress = \App\Models\Setting::get('site_address', 'Hà Nội');

        return response()->json([
            'success' => true,
            'data' => [
                'store_info' => [
                    'phone'   => $sitePhone,
                    'email'   => $siteEmail,
                    'address' => $siteAddress,
                ],
                'user' => Auth::check() ? [
                    'id'    => Auth::id(),
                    'name'  => Auth::user()->fullname,
                    'email' => Auth::user()->email,
                    'phone' => Auth::user()->phone_number,
                ] : null,
                'is_logged_in' => Auth::check(),
            ],
        ]);
    }

    /**
     * POST /api/client/contact
     * Gửi yêu cầu liên hệ / lời nhắn
     */
    public function store(StoreContactApiRequest $request)
    {
        // Kiểm tra chống spam tần suất cao (cooldown 30s giữa các lần gửi trong session)
        $sessionKey = 'last_contact_sent_at';
        $lastSent = session()->get($sessionKey);
        if ($lastSent && (now()->timestamp - $lastSent < 30)) {
            $waitSeconds = 30 - (now()->timestamp - $lastSent);
            return response()->json([
                'success' => false,
                'message' => "Bạn đang gửi liên hệ quá nhanh. Vui lòng thử lại sau {$waitSeconds} giây.",
            ], 429);
        }

        // Tạo bản ghi liên hệ mới với trạng thái mặc định là 'pending'
        $contact = Contact::create([
            'user_id' => Auth::id(),
            'name'    => strip_tags(trim($request->input('name'))),
            'email'   => strtolower(trim($request->input('email'))),
            'phone'   => $request->input('phone') ? trim($request->input('phone')) : null,
            'message' => strip_tags(trim($request->input('message'))),
            'status'  => 'pending',
        ]);

        // Cập nhật timestamp lần gửi cuối cùng vào session
        session()->put($sessionKey, now()->timestamp);

        // Gửi thông báo cho Admin (bọc try-catch để không gián đoạn người dùng nếu mail chưa cấu hình)
        try {
            if (class_exists(AdminNotificationService::class)) {
                app(AdminNotificationService::class)->sendNewContact($contact);
            }
        } catch (\Throwable $e) {
            Log::warning('Không thể gửi thông báo liên hệ mới tới admin: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Lời nhắn của bạn đã được gửi thành công! Đội ngũ Veloce sẽ phản hồi sớm nhất.',
            'data'    => new ContactResource($contact),
        ], 201);
    }

    /**
     * GET /api/client/contact/my-contacts
     * Lấy lịch sử liên hệ của khách hàng đang đăng nhập
     */
    public function myContacts(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem lịch sử liên hệ của bạn.',
            ], 401);
        }

        $perPage = (int) $request->input('per_page', 10);
        $contacts = Contact::where('user_id', Auth::id())
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ContactResource::collection($contacts),
            'meta'    => [
                'current_page' => $contacts->currentPage(),
                'last_page'    => $contacts->lastPage(),
                'per_page'     => $contacts->perPage(),
                'total'        => $contacts->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/contact/{id}
     * Xem chi tiết liên hệ (chỉ liên hệ của chính mình)
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện.',
            ], 401);
        }

        $contact = Contact::where('user_id', Auth::id())->find($id);

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin liên hệ hoặc bạn không có quyền xem.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new ContactResource($contact),
        ]);
    }
}
