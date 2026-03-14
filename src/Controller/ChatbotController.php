<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ChatbotController extends AbstractController
{
    #[Route('/api/chatbot', name: 'api_chatbot', methods: ['POST'])]
    public function chat(Request $request, HttpClientInterface $client): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = trim($data['message'] ?? '');

        if (!$userMessage) {
            return new JsonResponse(['reply' => 'Bạn chưa nhập nội dung!'], 400);
        }

        try {

            $session = $request->getSession();
            $chatHistory = $session->get('chat_history', []);

            // Nếu chưa có system message thì thêm
            if (empty($chatHistory)) {
                $chatHistory[] = [
                    'role' => 'system',
                    'content' => 'Bạn là nhân viên tư vấn của Fshop (cửa hàng trái cây). 
                    Trả lời thân thiện như nhân viên bán hàng.
                    Nếu khách gửi link hình ảnh, hãy mô tả và tư vấn dựa trên hình ảnh đó.'
                ];
            }

            // Check nếu user gửi link ảnh
            if (preg_match('/(https?:\/\/.*\.(?:png|jpg|jpeg|webp|gif))/i', $userMessage)) {
                $userMessage = "Khách gửi hình ảnh sau: " . $userMessage . ". Hãy xem và tư vấn sản phẩm phù hợp.";
            }

            // Thêm user message
            $chatHistory[] = [
                'role' => 'user',
                'content' => $userMessage
            ];

            // Giữ tối đa 10 tin nhắn gần nhất (không tính system)
            if (count($chatHistory) > 11) {
                $system = $chatHistory[0];
                $recent = array_slice($chatHistory, -10);
                $chatHistory = array_merge([$system], $recent);
            }

            $apiKey = $_ENV['OPENROUTER_API_KEY'];

            $response = $client->request('POST', 'https://openrouter.ai/api/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'model' => 'openai/gpt-4o-mini',
                    'messages' => $chatHistory
                ]
            ]);

            $result = $response->toArray(false);

            $aiReply =
                $result['choices'][0]['message']['content']
                ?? "Chatbot tạm thời chưa phản hồi 😅";

            // Thêm bot reply vào lịch sử
            $chatHistory[] = [
                'role' => 'assistant',
                'content' => $aiReply
            ];

            $session->set('chat_history', $chatHistory);

            return new JsonResponse(['reply' => $aiReply]);

        } catch (\Exception $e) {

            return new JsonResponse([
                'reply' => 'Hệ thống chatbot đang bảo trì, bạn thử lại sau nhé!'
            ], 500);
        }
    }

    #[Route('/api/chatbot/reset', name: 'api_chatbot_reset', methods: ['POST'])]
    public function reset(Request $request): JsonResponse
    {
        $request->getSession()->remove('chat_history');

        return new JsonResponse([
            'reply' => 'Đã reset cuộc trò chuyện ✅'
        ]);
    }
}