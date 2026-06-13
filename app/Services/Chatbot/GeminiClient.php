<?php

namespace App\Services\Chatbot;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Layer 2 — Google Gemini (2.5 Flash) with KGP grounding context.
 *
 * Throws {@see ChatbotException} on any failure (missing key, quota, timeout,
 * malformed response) so the orchestrator can fall back to Grok.
 */
class GeminiClient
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
            throw new ChatbotException('Gemini API key tidak dikonfigurasi.');
        }

        $contents = [];

        foreach ($history as $exchange) {
            $contents[] = ['role' => 'user', 'parts' => [['text' => $exchange['user']]]];
            $contents[] = ['role' => 'model', 'parts' => [['text' => $exchange['bot']]]];
        }

        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        try {
            $response = Http::timeout($this->timeout)
                ->retry(2, 200, throw: false)
                ->withQueryParameters(['key' => $this->apiKey])
                ->post("{$this->endpoint}/models/{$this->model}:generateContent", [
                    'system_instruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 512,
                    ],
                ]);
        } catch (Throwable $e) {
            throw new ChatbotException('Gemini request gagal: '.$e->getMessage(), 0, $e);
        }

        if ($response->failed()) {
            throw new ChatbotException("Gemini mengembalikan status {$response->status()}.");
        }

        $text = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            throw new ChatbotException('Gemini mengembalikan respons kosong.');
        }

        return trim($text);
    }
}
