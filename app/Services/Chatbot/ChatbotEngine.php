<?php

namespace App\Services\Chatbot;

use App\Models\ChatConversation;
use App\Models\ChatLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Orchestrates the 3-layer hybrid chatbot (Task 3.5):
 *   1. FAQ database    (instant, no API)
 *   2. Gemini 2.5 Flash (grounded with KGP context)
 *   3. Grok            (fallback when Gemini fails/quota)
 * Falls back to a friendly static message when every layer fails, and logs
 * every exchange to chat_conversations + chat_logs.
 */
class ChatbotEngine
{
    private const FALLBACK_REPLY = 'Maaf, saya belum dapat menjawab pertanyaan itu sekarang. '
        .'Silakan hubungi tim kami melalui halaman Kontak (/kontak) agar dapat dibantu lebih lanjut.';

    public function __construct(
        private readonly FaqMatcher $faqMatcher,
        private readonly GeminiClient $gemini,
        private readonly GrokClient $grok,
        private readonly KgpContext $context,
    ) {}

    /**
     * Resolve (or create) the conversation, run the layers, log, and return the reply.
     *
     * @return array{reply: string, source: string}
     */
    public function handle(string $message, string $sessionId, ?string $ip = null, ?string $userAgent = null): array
    {
        $conversation = $this->resolveConversation($sessionId, $ip, $userAgent);

        $start = microtime(true);
        [$reply, $source, $faqId] = $this->answer($message, $this->history($conversation));
        $elapsedMs = (int) round((microtime(true) - $start) * 1000);

        ChatLog::create([
            'chat_conversation_id' => $conversation->id,
            'faq_id' => $faqId,
            'user_message' => $message,
            'bot_reply' => $reply,
            'source' => $source,
            'response_time_ms' => $elapsedMs,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    /**
     * Run the three layers in order.
     *
     * @param  array<int, array{user: string, bot: string}>  $history
     * @return array{0: string, 1: string, 2: int|null} [reply, source, faqId]
     */
    private function answer(string $message, array $history = []): array
    {
        // Layer 1 — FAQ.
        if ($faq = $this->faqMatcher->match($message)) {
            $faq->increment('hit_count');

            return [$faq->answer, 'faq', $faq->id];
        }

        $systemPrompt = $this->context->systemPrompt();

        // Layer 2 — Gemini.
        try {
            return [$this->gemini->reply($message, $systemPrompt, $history), 'gemini', null];
        } catch (ChatbotException $e) {
            Log::info('Chatbot: Gemini gagal, mencoba Grok.', ['error' => $e->getMessage()]);
        }

        // Layer 3 — Grok fallback.
        try {
            return [$this->grok->reply($message, $systemPrompt, $history), 'grok', null];
        } catch (ChatbotException $e) {
            Log::warning('Chatbot: semua layer AI gagal.', ['error' => $e->getMessage()]);
        }

        // All layers failed — friendly static fallback.
        return [self::FALLBACK_REPLY, 'fallback', null];
    }

    /**
     * Recent exchanges in this conversation, oldest first, so the AI layers can
     * follow follow-up questions. Fallback replies are skipped (no informational value).
     *
     * @return array<int, array{user: string, bot: string}>
     */
    private function history(ChatConversation $conversation): array
    {
        return ChatLog::query()
            ->where('chat_conversation_id', $conversation->id)
            ->where('source', '!=', 'fallback')
            ->latest('id')
            ->take(6)
            ->get(['user_message', 'bot_reply'])
            ->reverse()
            ->map(fn (ChatLog $log) => [
                'user' => Str::limit($log->user_message, 1000, ''),
                'bot' => Str::limit($log->bot_reply, 1000, ''),
            ])
            ->values()
            ->all();
    }

    private function resolveConversation(string $sessionId, ?string $ip, ?string $userAgent): ChatConversation
    {
        $conversation = ChatConversation::firstOrNew(['session_id' => $sessionId]);

        if (! $conversation->exists) {
            $conversation->visitor_ip = $ip;
            $conversation->user_agent = $userAgent;
            $conversation->started_at = now();
        }

        $conversation->last_activity_at = now();
        $conversation->save();

        return $conversation;
    }
}
