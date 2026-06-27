<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Class SettingSeeder
 *
 * Seeds the database with default application settings.
 */
class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'PT. Kreasindo Graha Persada', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Solusi IT, Interior, dan Konstruksi Terpercaya', 'type' => 'text', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@kgp.co.id', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 21 1234567', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '+62 812 3456 7890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Jl. Contoh No. 123, Jakarta Selatan', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_hours', 'value' => 'Senin - Jumat (08:00 - 17:00 WIB)', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'company_history', 'value' => 'Berdiri sejak tahun 2016, PT. Kreasindo Graha Persada telah berkembang menjadi perusahaan konsultan dan kontraktor yang dipercaya oleh berbagai instansi pemerintah, militer, dan swasta. Kami memulai perjalanan ini dengan semangat untuk memberikan solusi yang tepat guna dan bernilai tinggi bagi setiap klien kami.', 'type' => 'text', 'group' => 'company'],
            ['key' => 'company_vision', 'value' => 'Menjadi perusahaan penyedia jasa IT dan Interior terdepan yang inovatif, profesional, dan memberikan dampak positif secara berkelanjutan.', 'type' => 'text', 'group' => 'company'],
            ['key' => 'company_mission', 'value' => "Memberikan layanan berkualitas tinggi yang memenuhi standar industri.\nMembangun hubungan jangka panjang yang saling menguntungkan dengan klien dan mitra.\nMendorong inovasi dalam setiap solusi teknologi dan desain yang ditawarkan.\nMenjaga profesionalisme dan integritas dalam setiap proses bisnis.", 'type' => 'text', 'group' => 'company'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/kgp', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/kgp', 'type' => 'text', 'group' => 'social'],
            ['key' => 'chatbot_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'chatbot'],
            ['key' => 'chatbot_greeting', 'value' => 'Halo! Ada yang bisa kami bantu seputar layanan KGP?', 'type' => 'text', 'group' => 'chatbot'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
