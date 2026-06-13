<?php

namespace Tests\Unit;

use App\Models\Faq;
use App\Services\Chatbot\FaqMatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqMatcherTest extends TestCase
{
    use RefreshDatabase;

    private function faq(array $attrs = []): Faq
    {
        return Faq::create(array_merge([
            'question' => 'Apa saja layanan KGP?',
            'answer' => 'KGP melayani IT dan Interior.',
            'keywords' => 'layanan, jasa, service',
            'is_active' => true,
            'sort_order' => 0,
        ], $attrs));
    }

    public function test_matches_by_keyword(): void
    {
        $faq = $this->faq();

        $match = (new FaqMatcher(2))->match('Saya mau tahu layanan apa saja');

        $this->assertNotNull($match);
        $this->assertSame($faq->id, $match->id);
    }

    public function test_returns_null_when_no_relevant_match(): void
    {
        $this->faq();

        $match = (new FaqMatcher(2))->match('Bagaimana cuaca hari ini di Tokyo?');

        $this->assertNull($match);
    }

    public function test_ignores_inactive_faqs(): void
    {
        $this->faq(['is_active' => false]);

        $match = (new FaqMatcher(2))->match('layanan jasa service KGP');

        $this->assertNull($match);
    }

    public function test_partnership_question_matches_quotation_not_careers(): void
    {
        $careers = $this->faq([
            'question' => 'Apakah ada lowongan pekerjaan di KGP?',
            'answer' => 'Info lowongan di halaman Karir.',
            'keywords' => 'karir, lowongan, loker, rekrutmen, magang',
        ]);
        $quotation = $this->faq([
            'question' => 'Bagaimana cara mengajukan penawaran proyek?',
            'answer' => 'Kirim kebutuhan proyek lewat halaman Kontak.',
            'keywords' => 'penawaran, proyek, quotation, kerjasama, kerja sama',
        ]);

        $match = (new FaqMatcher(2))->match('bagaimana cara kerja sama');

        $this->assertNotNull($match);
        $this->assertSame($quotation->id, $match->id);
    }

    public function test_picks_highest_scoring_faq(): void
    {
        $this->faq([
            'question' => 'Apa saja layanan KGP?',
            'keywords' => 'layanan',
        ]);
        $contact = $this->faq([
            'question' => 'Bagaimana cara menghubungi KGP via email atau whatsapp?',
            'answer' => 'Email info@kgp.co.id',
            'keywords' => 'kontak, email, whatsapp, hubungi',
        ]);

        $match = (new FaqMatcher(2))->match('Saya ingin menghubungi lewat email atau whatsapp');

        $this->assertNotNull($match);
        $this->assertSame($contact->id, $match->id);
    }
}
