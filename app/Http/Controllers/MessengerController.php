<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MessengerController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Request Received:', ['method' => $request->method(), 'data' => $request->all()]);
        // 1. التحقق من الـ Webhook (فيسبوك بيستخدم GET)
        if ($request->isMethod('get')) {
            return $this->verifyWebhook($request);
        }

        // 2. استقبال الرسائل (فيسبوك بيستخدم POST)
        return $this->handleMessage($request);
    }

    protected function verifyWebhook(Request $request)
    {
        // الكلمة السرية اللي هتكتبيها في فيسبوك
        $verifyToken = env('FB_VERIFY_TOKEN'); 
        
        $mode = $request->input('hub_mode');
        $token = $request->input('hub_verify_token');
        $challenge = $request->input('hub_challenge');

        if ($mode === 'subscribe' && $token === $verifyToken) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    protected function handleMessage(Request $request)
    {
        $data = $request->all();
        
        // تسجيل الرسائل في الـ Log عشان تشوفيها
        Log::info('Messenger Event:', $data);

        // التأكد من وجود رسالة نصية من المستخدم
        if (isset($data['entry'][0]['messaging'][0]['message']['text'])) {
            $senderId = $data['entry'][0]['messaging'][0]['sender']['id'];
            $userMessage = $data['entry'][0]['messaging'][0]['message']['text'];

            // رد تلقائي بسيط
            $this->sendMessage($senderId, "أهلاً بك! لقد استلمت رسالتك: " . $userMessage);
        }

        return response('EVENT_RECEIVED', 200);
    }

    protected function sendMessage($recipientId, $messageText)
    {
        $accessToken = env('FB_PAGE_ACCESS_TOKEN');

        Http::post("https://graph.facebook.com/v21.0/me/messages?access_token={$accessToken}", [
            'recipient' => ['id' => $recipientId],
            'message' => ['text' => $messageText],
        ]);
    }
}