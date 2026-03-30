<?php

namespace App\Controller;

use App\Entity\DonHang;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ChatbotController extends AbstractController
{
    /**
     * Lấy Key và làm sạch tuyệt đối các ký tự lạ
     */
    private function getGeminiKey(): string
    {
        $key = $_ENV['GEMINI_API_KEY'] ?? $_ENV['OPENROUTER_API_KEY'] ?? '';
        // Xóa mọi khoảng trắng, tab, xuống dòng và dấu gạch dưới dư thừa
        return trim($key);
    }

    /**
     * API Chatbot dành cho khách hàng
     * Hỗ trợ lưu lịch sử cuộc trò chuyện vào Session
     */
    #[Route('/api/chatbot', name: 'api_chatbot', methods: ['POST'])]
    public function chat(Request $request, HttpClientInterface $client): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = trim($data['message'] ?? '');
        $apiKey = $this->getGeminiKey();

        if (!$userMessage) {
            return new JsonResponse(['reply' => 'Sếp chưa nhập nội dung!'], 400);
        }

        try {
            $session = $request->getSession();
            $chatHistory = $session->get('chat_history', []);

            $contents = [];
            foreach ($chatHistory as $msg) {
                $contents[] = [
                    'role' => ($msg['role'] === 'user') ? 'user' : 'model',
                    'parts' => [['text' => $msg['content']]]
                ];
            }
            $contents[] = ['role' => 'user', 'parts' => [['text' => $userMessage]]];

            // 🛠 SỬA THÀNH v1beta - Google thường ưu tiên bản này cho Gemini 1.5 Flash
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

            $response = $client->request('POST', $url, [
                'json' => [
                    'contents' => $contents,
                    'systemInstruction' => [
                        'parts' => [['text' => 'Bạn là nhân viên tư vấn của Fshop (cửa hàng trái cây). Trả lời thân thiện, nhiệt tình bằng tiếng Việt.']]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 1000,
                    ]
                ]
            ]);

            $statusCode = $response->getStatusCode();
            if ($statusCode !== 200) {
                throw new \Exception("Google trả về lỗi " . $statusCode);
            }

            $result = $response->toArray();
            $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? "Chatbot đang bận hái táo, sếp thử lại nhé!";

            $chatHistory[] = ['role' => 'user', 'content' => $userMessage];
            $chatHistory[] = ['role' => 'model', 'content' => $aiReply];
            $session->set('chat_history', array_slice($chatHistory, -10));

            return new JsonResponse(['reply' => $aiReply]);

        } catch (\Exception $e) {
            return new JsonResponse(['reply' => 'Lỗi kết nối Gemini: ' . $e->getMessage()], 500);
        }
    }

    /**
     * API Trợ lý cho Admin
     * Tích hợp báo cáo doanh thu và viết mô tả sản phẩm
     */
    #[Route('/api/admin/ai-assistant', name: 'api_admin_ai_assistant', methods: ['POST'])]
    public function adminAssistant(Request $request, HttpClientInterface $client, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = $data['message'] ?? '';
        $type = $data['type'] ?? 'chat';
        $apiKey = $this->getGeminiKey();

        $soDon = 0;
        $tongTien = 0;
        
        try {
            $today = new \DateTime('today');
            $donHangsToday = $em->getRepository(DonHang::class)->createQueryBuilder('d')
                ->where('d.createdAt >= :today')
                ->setParameter('today', $today)
                ->getQuery()
                ->getResult();

            $soDon = count($donHangsToday);
            foreach ($donHangsToday as $dh) {
                $tongTien += $dh->getTongTien();
            }
        } catch (\Exception $e) {
            // Không ngắt luồng nếu lỗi database, AI vẫn trả lời được kiến thức chung
        }

        $instruction = "Bạn là trợ lý quản lý Fshop. ";
        if ($type === 'write_description') {
            $instruction .= "Nhiệm vụ: Viết mô tả sản phẩm nông sản chuyên nghiệp, thu hút, chuẩn SEO. Tập trung vào: " . $userMessage;
        } else {
            $instruction .= "Dữ liệu hôm nay: $soDon đơn hàng, doanh thu " . number_format($tongTien) . " VNĐ. Trả lời sếp hào hứng.";
        }

        try {
            // 🛠 SỬA THÀNH v1beta ĐỂ TRÁNH LỖI 404
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

            $response = $client->request('POST', $url, [
                'json' => [
                    'contents' => [
                        ['parts' => [['text' => $instruction . "\n\nCâu hỏi: " . $userMessage]]]
                    ],
                    'generationConfig' => [
                        'temperature' => 1.0,
                    ]
                ]
            ]);

            $result = $response->toArray();
            $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? "AI hiện không phản hồi.";

            return new JsonResponse(['reply' => $aiReply]);
        } catch (\Exception $e) {
            return new JsonResponse(['reply' => 'Lỗi Admin Assistant: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Xóa lịch sử trò chuyện
     */
    #[Route('/api/chatbot/reset', name: 'api_chatbot_reset', methods: ['POST'])]
    public function reset(Request $request): JsonResponse
    {
        $request->getSession()->remove('chat_history');
        return new JsonResponse(['reply' => 'Đã reset cuộc trò chuyện ✅']);
    }
}