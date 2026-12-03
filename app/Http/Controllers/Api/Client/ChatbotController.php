<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Services\AiChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    protected const SESSION_KEY = 'veloce_ai_chatbot_history';
    protected const MAX_HISTORY = 20;

    /**
     * GET /api/client/chatbot/history
     * Lấy lịch sử hội thoại của khách hàng trong phiên hiện tại
     */
    public function history(): JsonResponse
    {
        $history = session()->get(self::SESSION_KEY, []);

        return response()->json([
            'success' => true,
            'data'    => [
                'messages' => array_values($history),
            ],
        ]);
    }

    /**
     * POST /api/client/chatbot/message
     * Gửi tin nhắn tới AI Chatbot và nhận tư vấn + sản phẩm gợi ý từ database
     */
    public function message(Request $request, AiChatbotService $chatbotService): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|min:1|max:1000',
        ], [
            'message.required' => 'Vui lòng nhập nội dung câu hỏi.',
            'message.max'      => 'Câu hỏi không được vượt quá 1000 ký tự.',
        ]);

        $userMessage = trim($validated['message']);
        $history = session()->get(self::SESSION_KEY, []);

        // Chuẩn bị lịch sử dạng role/content để gửi cho AI hiểu ngữ cảnh
        $aiHistory = array_map(fn($item) => [
            'role'    => $item['role'] ?? 'user',
            'content' => $item['content'] ?? '',
        ], $history);

        $result = $chatbotService->chat($userMessage, $aiHistory);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Không thể kết nối trợ lý AI.',
            ], $result['status'] ?? 500);
        }

        $data = $result['data'];

        // Lưu lịch sử hội thoại vào session
        $history[] = [
            'role'      => 'user',
            'content'   => $userMessage,
            'timestamp' => now()->format('H:i'),
        ];

        $history[] = [
            'role'                => 'assistant',
            'content'             => $data['reply'],
            'products'            => $data['products'],
            'follow_up_questions' => $data['follow_up_questions'],
            'timestamp'           => now()->format('H:i'),
        ];

        if (count($history) > self::MAX_HISTORY) {
            $history = array_slice($history, -self::MAX_HISTORY);
        }

        session()->put(self::SESSION_KEY, $history);

        return response()->json([
            'success' => true,
            'data'    => [
                'reply'               => $data['reply'],
                'products'            => $data['products'],
                'follow_up_questions' => $data['follow_up_questions'],
                'timestamp'           => now()->format('H:i'),
            ],
        ]);
    }

    /**
     * DELETE /api/client/chatbot/history
     * Xóa lịch sử hội thoại để bắt đầu cuộc trò chuyện mới
     */
    public function clearHistory(): JsonResponse
    {
        session()->forget(self::SESSION_KEY);

        return response()->json([
            'success' => true,
            'message' => 'Đã làm mới cuộc trò chuyện.',
        ]);
    }
}
