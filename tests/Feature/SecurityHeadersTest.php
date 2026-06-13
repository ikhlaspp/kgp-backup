<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_send_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_hsts_only_sent_over_https(): void
    {
        $plain = $this->get('/');
        $this->assertFalse($plain->headers->has('Strict-Transport-Security'));

        $secure = $this->get('https://localhost/');
        $secure->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}
