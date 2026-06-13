<?php

namespace App\Providers;

use App\Models\Career;
use App\Models\Client;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Observers\LogsModelActivity;
use App\Services\Chatbot\FaqMatcher;
use App\Services\Chatbot\GeminiClient;
use App\Services\Chatbot\GrokClient;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Chatbot hybrid layers (Task 3.5) — wired from config/services.php.
        $this->app->singleton(FaqMatcher::class, fn () => new FaqMatcher(
            (int) config('services.chatbot.faq_threshold', 2),
        ));

        $this->app->singleton(GeminiClient::class, fn () => new GeminiClient(
            config('services.gemini.key'),
            (string) config('services.gemini.model'),
            rtrim((string) config('services.gemini.endpoint'), '/'),
            (int) config('services.chatbot.timeout', 20),
        ));

        $this->app->singleton(GrokClient::class, fn () => new GrokClient(
            config('services.grok.key'),
            (string) config('services.grok.model'),
            rtrim((string) config('services.grok.endpoint'), '/'),
            (int) config('services.chatbot.timeout', 20),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Task 4.5: paksa HTTPS di produksi (HSTS diset di middleware SecurityHeaders).
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Task 4.5: audit trail create/update/delete konten oleh admin.
        foreach ([
            Service::class, Project::class, Client::class, Gallery::class,
            Post::class, Document::class, Career::class, Faq::class,
            Setting::class, User::class,
        ] as $model) {
            $model::observe(LogsModelActivity::class);
        }
    }
}
