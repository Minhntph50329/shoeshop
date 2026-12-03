<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiChatbotService
{
    public function __construct(
        protected ChatbotProductService $productService
    ) {}

    /**
     * Xử lý tin nhắn khách hàng bằng AI API dựa trên dữ liệu sản phẩm thật
     */
    public function chat(string $userMessage, array $history = []): array
    {
        $provider = strtolower((string) config('services.ai_provider', 'gemini'));

        // Lấy dữ liệu sản phẩm thực tế từ database
        $contextProducts = $this->productService->getContextProducts($userMessage);
        $formattedProducts = $this->productService->formatProductsForPrompt($contextProducts);
        $taxonomy = $this->productService->getStoreTaxonomy();

        $systemPrompt = $this->buildSystemPrompt($taxonomy, $formattedProducts);

        try {
            if ($provider === 'openai') {
                $aiResult = $this->callOpenAi($systemPrompt, $history, $userMessage);
            } else {
                $aiResult = $this->callGemini($systemPrompt, $history, $userMessage);
            }
        } catch (ConnectionException $e) {
            Log::warning('AI Chatbot connection timeout/error: ' . $e->getMessage());
            return [
                'success' => false,
                'status'  => 504,
                'message' => 'Kết nối đến trợ lý AI đang chậm hoặc bị gián đoạn. Vui lòng thử lại sau vài giây.',
            ];
        } catch (\RuntimeException $e) {
            $code = (int) $e->getCode();
            return [
                'success' => false,
                'status'  => ($code >= 400 && $code < 600) ? $code : 500,
                'message' => $e->getMessage(),
            ];
        } catch (\Exception $e) {
            Log::error('AI Chatbot unexpected error: ' . $e->getMessage());
            return [
                'success' => false,
                'status'  => 500,
                'message' => 'Trợ lý AI đang gặp sự cố tạm thời. Vui lòng thử lại sau.',
            ];
        }

        $parsed = $this->parseAiJson($aiResult);
        $recommendedIds = is_array($parsed['recommended_product_ids'] ?? null)
            ? $parsed['recommended_product_ids']
            : [];

        $verifiedProducts = $this->productService->getVerifiedProductsByIds($recommendedIds);

        $followUps = is_array($parsed['follow_up_questions'] ?? null)
            ? array_values(array_filter(array_map('strval', $parsed['follow_up_questions'])))
            : [];

        return [
            'success' => true,
            'status'  => 200,
            'data'    => [
                'reply'               => trim((string) ($parsed['reply'] ?? 'Xin lỗi, tôi chưa hiểu rõ nhu cầu của bạn. Bạn có thể chia sẻ thêm về loại giày, size hoặc ngân sách mong muốn không?')),
                'products'            => $verifiedProducts,
                'follow_up_questions' => array_slice($followUps, 0, 3),
            ],
        ];
    }

    /**
     * Gọi Google Gemini API
     */
    protected function callGemini(string $systemPrompt, array $history, string $userMessage): string
    {
        $apiKey = config('services.gemini.key');
        if (empty($apiKey)) {
            throw new \RuntimeException('Chưa cấu hình GEMINI_API_KEY trong file .env để sử dụng trợ lý AI.', 503);
        }

        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $timeout = (int) config('services.gemini.timeout', 25);

        $contents = [];
        foreach (array_slice($history, -10) as $turn) {
            if (empty($turn['content']) || empty($turn['role'])) {
                continue;
            }
            $contents[] = [
                'role'  => $turn['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => (string) $turn['content']]],
            ];
        }

        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post($endpoint, [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature'      => 0.4,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if ($response->status() === 429) {
            throw new \RuntimeException('Trợ lý AI hiện đang quá tải hoặc hết hạn mức sử dụng tạm thời. Vui lòng thử lại sau ít phút.', 429);
        }

        if ($response->status() === 401 || $response->status() === 403 || str_contains($response->body(), 'API_KEY_INVALID')) {
            Log::error('Gemini API Auth Error: ' . $response->body());
            throw new \RuntimeException('API Key của trợ lý AI chưa hợp lệ hoặc chưa được cấu hình đúng trong .env.', 503);
        }

        if (!$response->successful()) {
            Log::error('Gemini API Error: ' . $response->status() . ' - ' . $response->body());
            throw new \RuntimeException('Không thể nhận phản hồi từ AI lúc này. Vui lòng thử lại sau.', 502);
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
        if (empty($text)) {
            throw new \RuntimeException('AI trả về phản hồi trống. Vui lòng thử lại.', 502);
        }

        return (string) $text;
    }

    /**
     * Gọi OpenAI Chat Completions API
     */
    protected function callOpenAi(string $systemPrompt, array $history, string $userMessage): string
    {
        $apiKey = config('services.openai.key');
        if (empty($apiKey)) {
            throw new \RuntimeException('Chưa cấu hình OPENAI_API_KEY trong file .env để sử dụng trợ lý AI.', 503);
        }

        $model = config('services.openai.model', 'gpt-4o-mini');
        $timeout = (int) config('services.openai.timeout', 25);

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach (array_slice($history, -10) as $turn) {
            if (empty($turn['content']) || empty($turn['role'])) {
                continue;
            }
            $messages[] = [
                'role'    => $turn['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => (string) $turn['content'],
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = Http::timeout($timeout)
            ->withToken($apiKey)
            ->acceptJson()
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'           => $model,
                'messages'        => $messages,
                'temperature'     => 0.4,
                'response_format' => ['type' => 'json_object'],
            ]);

        if ($response->status() === 429) {
            throw new \RuntimeException('Trợ lý AI hiện đang quá tải hoặc hết hạn mức sử dụng tạm thời. Vui lòng thử lại sau ít phút.', 429);
        }

        if ($response->status() === 401 || $response->status() === 403) {
            Log::error('OpenAI API Auth Error: ' . $response->body());
            throw new \RuntimeException('API Key của trợ lý AI không hợp lệ hoặc đã hết hạn.', 503);
        }

        if (!$response->successful()) {
            Log::error('OpenAI API Error: ' . $response->status() . ' - ' . $response->body());
            throw new \RuntimeException('Không thể nhận phản hồi từ AI lúc này. Vui lòng thử lại sau.', 502);
        }

        $text = data_get($response->json(), 'choices.0.message.content');
        if (empty($text)) {
            throw new \RuntimeException('AI trả về phản hồi trống. Vui lòng thử lại.', 502);
        }

        return (string) $text;
    }

    /**
     * Xây dựng System Prompt kèm dữ liệu sản phẩm thực tế của Veloce Store
     */
    protected function buildSystemPrompt(array $taxonomy, array $products): string
    {
        $categoriesText = implode(', ', $taxonomy['categories'] ?? []);
        $brandsText = implode(', ', $taxonomy['brands'] ?? []);
        $productsJson = json_encode($products, JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Bạn là trợ lý tư vấn bán giày thông minh, thân thiện và chuyên nghiệp của cửa hàng **Veloce Store**.
Hãy giao tiếp bằng tiếng Việt tự nhiên, lịch sự, xưng "mình" hoặc "em" và gọi khách là "bạn".

DỮ LIỆU CỬA HÀNG THỰC TẾ:
- Danh mục đang kinh doanh: {$categoriesText}
- Thương hiệu đang kinh doanh: {$brandsText}
- Danh sách sản phẩm đang hoạt động (JSON):
{$productsJson}

QUY TẮC BẮT BUỘC:
1. CHỈ được tư vấn, giới thiệu, báo giá, size, màu sắc và tồn kho dựa trên danh sách sản phẩm JSON ở trên. Tuyệt đối KHÔNG tự bịa tên sản phẩm, giá, khuyến mãi, size, màu sắc hoặc số lượng tồn kho không có trong dữ liệu.
2. Nếu khách hỏi về ngân sách, thương hiệu, loại giày, mục đích sử dụng (chạy bộ, đi chơi, đi làm...), size hoặc màu sắc: đối chiếu kỹ với trường `categories`, `brand`, `final_price`, `sizes`, `colors`, `variants`, `effective_stock`.
3. Nếu khách yêu cầu so sánh sản phẩm: so sánh rõ ràng về giá bán/khuyến mãi, thương hiệu, size/màu sẵn có, tình trạng tồn kho và giải thích lý do nên chọn mẫu nào phù hợp với nhu cầu của khách.
4. Nếu yêu cầu của khách còn mơ hồ (ví dụ mới nói "tư vấn giày giúp mình"), hãy gợi ý ngắn gọn một vài mẫu nổi bật (nếu phù hợp) VÀ chủ động hỏi thêm 1-2 thông tin (mục đích sử dụng, size giày, ngân sách hoặc màu yêu thích).
5. Nếu KHÔNG có sản phẩm nào khớp hoàn toàn (ví dụ hết size cần tìm hoặc vượt ngân sách): thông báo trung thực, không nói dối, và gợi ý sản phẩm gần nhất có sẵn trong cửa hàng.
6. Chỉ đưa vào `recommended_product_ids` các `id` sản phẩm thực sự tồn tại trong danh sách JSON ở trên (tối đa 4 sản phẩm phù hợp nhất). Nếu chỉ chào hỏi hoặc hỏi thông tin mà chưa cần đề xuất sản phẩm, để mảng rỗng `[]`.

ĐỊNH DẠNG ĐẦU RA BẮT BUỘC (JSON hợp lệ, không thêm text ngoài JSON):
{
  "reply": "Nội dung tư vấn bằng tiếng Việt tự nhiên, rõ ràng (có thể xuống dòng bằng \\n)",
  "recommended_product_ids": [1, 2],
  "follow_up_questions": ["Câu hỏi gợi ý ngắn 1", "Câu hỏi gợi ý ngắn 2"]
}
PROMPT;
    }

    /**
     * Parse JSON trả về từ AI một cách an toàn
     */
    protected function parseAiJson(string $raw): array
    {
        $cleaned = trim($raw);
        if (str_starts_with($cleaned, '```')) {
            $cleaned = preg_replace('/^```(?:json)?\s*/i', '', $cleaned);
            $cleaned = preg_replace('/\s*```$/', '', $cleaned);
        }

        $decoded = json_decode($cleaned, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        return [
            'reply'                   => $raw,
            'recommended_product_ids' => [],
            'follow_up_questions'     => [],
        ];
    }
}
