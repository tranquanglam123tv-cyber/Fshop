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
        $key = $_ENV['GEMINI_API_KEY'] ?? ''; 
        return trim($key);
    }

    /**
     * API Chatbot dành cho khách hàng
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

            // Đã sửa thành gemini-1.5-flash chuẩn nhất
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

            $response = $client->request('POST', $url, [
                'json' => [
                    'contents' => $contents,
                    'systemInstruction' => [
                        'parts' => [['text' => 'Bạn là nhân viên tư vấn của Fshop (cửa hàng trái cây sạch). Trả lời thân thiện, ngắn gọn, dùng emoji phù hợp. Luôn trả lời bằng tiếng Việt.']]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.8,
                        'maxOutputTokens' => 800,
                    ]
                ]
            ]);

            if ($response->getStatusCode() !== 200) {
                throw new \Exception("Google API trả về lỗi: " . $response->getStatusCode());
            }

            $result = $response->toArray();
            $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? "Xin lỗi sếp, hệ thống đang bận hái táo!";

            // Lưu lịch sử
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
     */
    #[Route('/api/admin/ai-assistant', name: 'api_admin_ai_assistant', methods: ['POST'])]
    public function adminAssistant(Request $request, HttpClientInterface $client, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = trim($data['message'] ?? '');
        $type = $data['type'] ?? 'chat';
        $apiKey = $this->getGeminiKey();

        $soDon = 0;
        $tongTien = 0;
        
        try {
            $today = new \DateTimeImmutable('today');
            $donHangsToday = $em->getRepository(DonHang::class)->createQueryBuilder('d')
                ->where('d.ngayDat >= :today')
                ->setParameter('today', $today)
                ->getQuery()
                ->getResult();

            $soDon = count($donHangsToday);
            foreach ($donHangsToday as $dh) {
                $tongTien += $dh->getTongTien();
            }
        } catch (\Exception $e) {
            // Log lỗi nếu cần
        }

        if ($type === 'write_description') {
            $instruction = "Bạn là chuyên gia marketing nông sản. Hãy viết mô tả sản phẩm hấp dẫn, chuẩn SEO cho: " . $userMessage;
        } else {
            $instruction = "Bạn là trợ lý quản lý nội bộ Fshop. Báo cáo hôm nay: $soDon đơn hàng, tổng doanh thu " . number_format($tongTien) . " VNĐ. Hãy phân tích hoặc trả lời dựa trên dữ liệu này.";
        }

        try {
            // Sửa lại URL chuẩn, không bị dính code lặp lại
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

            $response = $client->request('POST', $url, [
                'json' => [
                    'contents' => [
                        ['parts' => [['text' => $instruction . "\n\nYêu cầu của Admin: " . $userMessage]]]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.9,
                    ]
                ]
            ]);

            $result = $response->toArray();
            $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? "AI Admin đang kiểm kho, sếp đợi tí nhé!";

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
        return new JsonResponse(['reply' => 'Đã làm mới cuộc trò chuyện! ✅']);
    }
}