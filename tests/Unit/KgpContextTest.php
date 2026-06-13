<?php

namespace Tests\Unit;

use App\Models\Setting;
use App\Services\Chatbot\KgpContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KgpContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_prompt_uses_cms_settings_keys(): void
    {
        foreach ([
            ['key' => 'contact_address', 'value' => 'Jl. Margonda Raya 99, Depok', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 21 999 8877', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '+62 811 2233 4455', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'cs@kgp.co.id', 'group' => 'contact'],
            ['key' => 'contact_hours', 'value' => 'Senin - Sabtu (09:00 - 16:00 WIB)', 'group' => 'contact'],
        ] as $setting) {
            Setting::create($setting + ['type' => 'text']);
        }

        $prompt = app(KgpContext::class)->systemPrompt();

        $this->assertStringContainsString('Jl. Margonda Raya 99, Depok', $prompt);
        $this->assertStringContainsString('+62 21 999 8877', $prompt);
        $this->assertStringContainsString('+62 811 2233 4455', $prompt);
        $this->assertStringContainsString('cs@kgp.co.id', $prompt);
        $this->assertStringContainsString('Senin - Sabtu (09:00 - 16:00 WIB)', $prompt);
    }

    public function test_prompt_includes_company_history_vision_and_mission(): void
    {
        foreach ([
            ['key' => 'company_history', 'value' => 'Dirintis tiga sekawan pada 2016 di Depok.'],
            ['key' => 'company_vision', 'value' => 'Menjadi mitra teknologi nomor satu.'],
            ['key' => 'company_mission', 'value' => "Misi pertama unik.\nMisi kedua unik."],
        ] as $setting) {
            Setting::create($setting + ['type' => 'text', 'group' => 'company']);
        }

        $prompt = app(KgpContext::class)->systemPrompt();

        $this->assertStringContainsString('SEJARAH:', $prompt);
        $this->assertStringContainsString('Dirintis tiga sekawan pada 2016 di Depok.', $prompt);
        $this->assertStringContainsString('Menjadi mitra teknologi nomor satu.', $prompt);
        $this->assertStringContainsString('- Misi pertama unik.', $prompt);
        $this->assertStringContainsString('- Misi kedua unik.', $prompt);
    }
}
