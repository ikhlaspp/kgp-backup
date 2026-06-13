<?php

namespace App\Services\Chatbot;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Layer 3 — xAI Grok (OpenAI-compatible chat completions), used as the fallback
 * when Gemini fails or its quota is exhausted.
 *
 * Throws {@see ChatbotException} on any failure so the orchestrator can serve a
 * friendly static fallback message.
 */
class GrokClient
{
    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $model,
        private readonly string $endpoint,
        private readonly int $timeout,
    ) {}

    public function configured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * @param  array<int, array{user: string, bot: string}>  $history  Previous exchanges, oldest first.
     */
    public function reply(string $message, string $systemPrompt, array $history = []): string
    {
        if (! $this->configured()) {
            throw new ChatbotException('Grok API key tidak dikonfigurasi.');
        }

        $messages = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($history as $exchange) {
            $messages[] = ['role' => 'user', 'content' => $exchange['user']];
            $messages[] = ['role' => 'assistant', 'content' => $exchange['bot']];
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $response = Http::timeout($this->timeout)
                ->retry(2, 200, throw: false)
                ->withToken($this->apiKey)
                ->post("{$this->endpoint}/chat/completions", [
                    'model' => $this->model,
                    'temperature' => 0.4,
                    'max_tokens' => 512,
                    'messages' => $messages,
                ]);
        } catch (Throwable $e) {
            throw new ChatbotException('Grok request gagal: '.$e->getMessage(), 0, $e);
        }

        if ($response->failed()) {
            throw new ChatbotException("Grok mengembalikan status {$response->status()}.");
        }

        $text = $response->json('choices.0.message.content');

        if (! is_string($text) || trim($text) === '') {
            throw new ChatbotException('Grok mengembalikan respons kosong.');
        }

        return trim($text);
    }
}
