<?php

namespace App\Services\Chatbot;

use App\Models\Faq;
use Illuminate\Support\Str;

/**
 * Layer 1 — matches an incoming message against the active FAQ entries using a
 * lightweight keyword/word-overlap scoring heuristic (no external API call).
 */
class FaqMatcher
{
    /** Indonesian/English stop words ignored during scoring. */
    private const STOP_WORDS = [
        'yang', 'untuk', 'dari', 'dengan', 'pada', 'adalah', 'apa', 'apakah',
        'bagaimana', 'dimana', 'di', 'ke', 'dan', 'atau', 'saya', 'kami', 'anda',
        'ada', 'bisa', 'mau', 'ingin', 'tentang', 'the', 'and', 'for', 'are', 'you',
    ];

    public function __construct(private readonly int $threshold = 2) {}

    /**
     * Return the best-matching active FAQ, or null when nothing scores high enough.
     */
    public function match(string $message): ?Faq
    {
        $normalized = $this->normalize($message);

        if ($normalized === '') {
            return null;
        }

        $tokens = $this->tokens($normalized);

        $best = null;
        $bestScore = 0;

        foreach (Faq::where('is_active', true)->get() as $faq) {
            $score = $this->score($faq, $normalized, $tokens);

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $faq;
            }
        }

        return $bestScore >= $this->threshold ? $best : null;
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function score(Faq $faq, string $message, array $tokens): int
    {
        $score = 0;

        // Each configured keyword present in the message is a strong signal.
        // Match on word boundaries so short keywords (e.g. "it", "me") don't
        // match inside unrelated words ("ed-it", "reko-me-ndasikan").
        foreach ($this->splitKeywords($faq->keywords) as $keyword) {
            if ($keyword !== '' && preg_match('/\b'.preg_quote($keyword, '/').'\b/u', $message) === 1) {
                $score += 2;
            }
        }

        // Overlap between the FAQ question words and the message words.
        $questionTokens = $this->tokens($this->normalize($faq->question));
        $overlap = array_intersect($tokens, $questionTokens);
        $score += count($overlap);

        // The whole question (or message) appearing verbatim is a near-certain match.
        $normalizedQuestion = $this->normalize($faq->question);
        if ($normalizedQuestion !== '' && (Str::contains($message, $normalizedQuestion) || Str::contains($normalizedQuestion, $message))) {
            $score += 5;
        }

        return $score;
    }

    private function normalize(string $value): string
    {
        $value = Str::lower($value);
        $value = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $value) ?? '';

        return trim(preg_replace('/\s+/', ' ', $value) ?? '');
    }

    /**
     * @return array<int, string>
     */
    private function tokens(string $normalized): array
    {
        return collect(explode(' ', $normalized))
            ->filter(fn (string $w) => Str::length($w) >= 3 && ! in_array($w, self::STOP_WORDS, true))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function splitKeywords(?string $keywords): array
    {
        if (! $keywords) {
            return [];
        }

        return collect(explode(',', Str::lower($keywords)))
            ->map(fn (string $k) => trim($k))
            ->filter()
            ->all();
    }
}
