<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Class FaqSeeder
 *
 * Seeds the database with frequently asked questions.
 */
class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apa itu KGP?',
                'answer' => 'KGP (PT. Kreasindo Graha Persada) adalah perusahaan konsultan dan kontraktor yang berdiri sejak 2016, bergerak di bidang IT dan Desain Interior untuk instansi pemerintah, militer, BUMN, dan swasta.',
                'keywords' => 'apa itu kgp, profil, tentang kgp, kreasindo, perusahaan apa',
            ],
            [
                'question' => 'Bagaimana sejarah berdirinya KGP?',
                'answer' => 'KGP berdiri sejak tahun 2016 dan telah berkembang menjadi perusahaan konsultan & kontraktor yang dipercaya instansi pemerintah, militer, BUMN, dan swasta. Cerita lengkap beserta visi-misi kami dapat dibaca di halaman Tentang Kami (/tentang).',
                'keywords' => 'sejarah, berdiri, didirikan, terbentuk, visi, misi',
            ],
            [
                'question' => 'Apa saja layanan yang ditawarkan KGP?',
                'answer' => 'KGP menyediakan layanan IT (software & jaringan), desain interior, serta mekanikal-elektrikal dan konstruksi.',
                'keywords' => 'layanan, jasa, service, interior, konstruksi, software, jaringan',
            ],
            [
                'question' => 'Bagaimana cara menghubungi tim KGP?',
                'answer' => 'Anda dapat menghubungi kami melalui email info@kgp.co.id atau WhatsApp di +62 812 3456 7890.',
                'keywords' => 'kontak, hubungi, email, whatsapp, telepon',
            ],
            [
                'question' => 'Di mana lokasi kantor KGP?',
                'answer' => 'Kantor kami berada di Jl. Contoh No. 123, Jakarta Selatan.',
                'keywords' => 'lokasi, alamat, kantor, jakarta',
            ],
            [
                'question' => 'Apakah KGP melayani proyek pemerintah dan militer?',
                'answer' => 'Ya, KGP berpengalaman menangani proyek instansi militer, pemerintah, BUMN, dan swasta.',
                'keywords' => 'pemerintah, militer, bumn, klien, proyek',
            ],
            [
                'question' => 'Bagaimana cara mengajukan penawaran proyek?',
                'answer' => 'Silakan kirim kebutuhan proyek Anda melalui halaman Kontak, tim kami akan menindaklanjuti dengan penawaran.',
                'keywords' => 'penawaran, proyek, quotation, kerjasama, kerja sama',
            ],
            [
                'question' => 'Apakah ada lowongan pekerjaan di KGP?',
                'answer' => 'Info lowongan terbaru tersedia di halaman Karir pada website kami.',
                'keywords' => 'karir, lowongan, loker, rekrutmen, magang',
            ],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'keywords' => $faq['keywords'],
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );
        }
    }
}
