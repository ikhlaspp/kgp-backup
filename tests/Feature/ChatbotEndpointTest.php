<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\ChatLog;
use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotEndpointTest extends TestCase
{
    use RefreshDatabase;

    private function geminiBody(string $text): array
    {
        return ['candidates' => [['content' => ['parts' => [['text' => $text]]]]]];
    }

    private function grokBody(string $text): array
    {
        return ['choices' => [['message' => ['content' => $text]]]];
    }

    public function test_validation_requires_message_and_session(): void
    {
        $this->postJson('/api/chat', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message', 'session_id']);
    }

    public function test_faq_layer_answers_without_calling_any_api(): void
    {
        Http::preventStrayRequests();

        $faq = Faq::create([
            'question' => 'Apa saja layanan KGP?',
            'answer' => 'KGP melayani IT dan Interior.',
            'keywords' => 'layanan, jasa, service',
            'is_active' => true,
        ]);

        $this->postJson('/api/chat', ['message' => 'apa saja layanan kalian', 'session_id' => 'sess-faq'])
            ->assertOk()
            ->assertJson(['source' => 'faq', 'reply' => 'KGP melayani IT dan Interior.']);

        $this->assertSame(1, $faq->fresh()->hit_count);
        $this->assertDatabaseHas('chat_logs', ['source' => 'faq', 'faq_id' => $faq->id]);
        $this->assertDatabaseHas('chat_conversations', ['session_id' => 'sess-faq']);
    }

    public function test_gemini_layer_used_when_no_faq_matches(): void
    {
        config(['services.gemini.key' => 'test-gemini']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiBody('Jawaban dari Gemini.')),
        ]);

        $this->postJson('/api/chat', ['message' => 'Berapa lama pengerjaan proyek interior?', 'session_id' => 'sess-gem'])
            ->assertOk()
            ->assertJson(['source' => 'gemini', 'reply' => 'Jawaban dari Gemini.']);

        $this->assertDatabaseHas('chat_logs', ['source' => 'gemini']);
    }

    public function test_falls_back_to_grok_when_gemini_fails(): void
    {
        config(['services.gemini.key' => 'test-gemini', 'services.grok.key' => 'test-grok']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response('quota exceeded', 429),
            'api.x.ai/*' => Http::response($this->grokBody('Jawaban dari Grok.')),
        ]);

        $this->postJson('/api/chat', ['message' => 'Pertanyaan acak di luar FAQ', 'session_id' => 'sess-grok'])
            ->assertOk()
            ->assertJson(['source' => 'grok', 'reply' => 'Jawaban dari Grok.']);

        $this->assertDatabaseHas('chat_logs', ['source' => 'grok']);
    }

    public function test_static_fallback_when_all_layers_fail(): void
    {
        config(['services.gemini.key' => 'test-gemini', 'services.grok.key' => 'test-grok']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response('error', 500),
            'api.x.ai/*' => Http::response('error', 500),
        ]);

        $response = $this->postJson('/api/chat', ['message' => 'Pertanyaan acak di luar FAQ', 'session_id' => 'sess-fb'])
            ->assertOk()
            ->assertJson(['source' => 'fallback']);

        $this->assertStringContainsString('Kontak', $response->json('reply'));
        $this->assertDatabaseHas('chat_logs', ['source' => 'fallback']);
    }

    public function test_rate_limit_returns_429(): void
    {
        config(['services.chatbot.rate_limit' => 2]);

        Http::preventStrayRequests();

        Faq::create([
            'question' => 'layanan',
            'answer' => 'ok',
            'keywords' => 'layanan',
            'is_active' => true,
        ]);

        $payload = ['message' => 'layanan', 'session_id' => 'sess-rl'];

        $this->postJson('/api/chat', $payload)->assertOk();
        $this->postJson('/api/chat', $payload)->assertOk();
        $this->postJson('/api/chat', $payload)
            ->assertStatus(429)
            ->assertJson(['source' => 'fallback']);
    }

    public function test_gemini_receives_conversation_history(): void
    {
        config(['services.gemini.key' => 'test-gemini']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiBody('Jawaban bot.')),
        ]);

        $this->postJson('/api/chat', ['message' => 'pertanyaan pertama', 'session_id' => 'sess-hist'])->assertOk();
        $this->postJson('/api/chat', ['message' => 'pertanyaan lanjutan', 'session_id' => 'sess-hist'])->assertOk();

        Http::assertSent(function ($request) {
            $contents = $request->data()['contents'] ?? [];

            // The follow-up request must carry the first exchange + the new question.
            return count($contents) === 3
                && $contents[0]['role'] === 'user'
                && $contents[0]['parts'][0]['text'] === 'pertanyaan pertama'
                && $contents[1]['role'] === 'model'
                && $contents[1]['parts'][0]['text'] === 'Jawaban bot.'
                && $contents[2]['parts'][0]['text'] === 'pertanyaan lanjutan';
        });
    }

    public function test_same_session_reuses_one_conversation(): void
    {
        config(['services.gemini.key' => 'test-gemini']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response($this->geminiBody('Halo.')),
        ]);

        $this->postJson('/api/chat', ['message' => 'pertanyaan satu', 'session_id' => 'sess-dup'])->assertOk();
        $this->postJson('/api/chat', ['message' => 'pertanyaan dua', 'session_id' => 'sess-dup'])->assertOk();

        $this->assertSame(1, ChatConversation::where('session_id', 'sess-dup')->count());
        $this->assertSame(2, ChatLog::count());
    }
}
