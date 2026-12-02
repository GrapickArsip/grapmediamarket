<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('grapick505@gmail.com')
            ->assertSee('+62 819-9269-9963')
            ->assertSee('https://wa.me/6281992699963', false);
    }

    public function test_vite_assets_use_https_when_request_is_forwarded_by_ngrok(): void
    {
        $response = $this->withServerVariables([
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/');

        $response->assertOk();
        $this->assertMatchesRegularExpression(
            '#(?:href|src)="https://[^"]+/build/assets/app-[^"]+\.(?:css|js)"#',
            $response->getContent(),
        );
    }
}
