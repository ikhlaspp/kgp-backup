<?php

namespace App\Http\Controllers;

use App\Services\Chatbot\ChatbotEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Public chatbot endpoint (Task 3.5). Validates input, rate-limits per session,
 * then delegates the 3-layer answer + logging to {@see ChatbotEngine}.
 */
class ChatController extends Controller
{
    public function send(Request $request, ChatbotEngine $engine): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'session_id' => ['required', 'string', 'max:64'],
        ]);

        $limit = (int) config('services.chatbot.rate_limit', 20);
        $key = 'chatbot:'.$data['session_id'];

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return response()->json([
                'reply' => 'Terlalu banyak pesan dalam waktu singkat. Mohon tunggu sebentar lalu coba lagi.',
                'source' => 'fallback',
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $result = $engine->handle(
            message: $data['message'],
            sessionId: $data['session_id'],
            ip: $request->ip(),
            userAgent: $request->userAgent(),
        );

        return response()->json($result);
    }
}
