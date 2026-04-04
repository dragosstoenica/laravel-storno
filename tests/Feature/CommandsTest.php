<?php

namespace Storno\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Http;
use Storno\Laravel\Tests\TestCase;

class CommandsTest extends TestCase
{
    // -----------------------------------------------------------------------
    // storno:test
    // -----------------------------------------------------------------------

    public function test_storno_test_command_shows_success_on_valid_response(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/companies' => Http::response([
                ['id' => 'comp-1', 'name' => 'My Company SRL'],
            ], 200),
        ]);

        $this->artisan('storno:test')
            ->expectsOutputToContain('Connection successful')
            ->assertExitCode(0);
    }

    public function test_storno_test_command_shows_company_list(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/companies' => Http::response([
                ['id' => 'comp-1', 'name' => 'Acme SRL'],
                ['id' => 'comp-2', 'name' => 'Beta SA'],
            ], 200),
        ]);

        $this->artisan('storno:test')
            ->expectsOutputToContain('Acme SRL')
            ->expectsOutputToContain('Beta SA')
            ->assertExitCode(0);
    }

    public function test_storno_test_command_fails_on_api_error(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/companies' => Http::response(
                ['message' => 'Unauthorized'],
                401
            ),
        ]);

        $this->artisan('storno:test')
            ->expectsOutputToContain('API error')
            ->assertExitCode(1);
    }

    public function test_storno_test_command_shows_config_info(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/companies' => Http::response([], 200),
        ]);

        $this->artisan('storno:test')
            ->expectsOutputToContain('https://invoices.example.com')
            ->assertExitCode(0);
    }

    // -----------------------------------------------------------------------
    // storno:series
    // -----------------------------------------------------------------------

    public function test_storno_series_command_displays_table(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/document-series' => Http::response([
                ['id' => 's-1', 'name' => 'Default', 'prefix' => 'FAC', 'nextNumber' => 42],
                ['id' => 's-2', 'name' => 'Proforma', 'prefix' => 'PRO', 'nextNumber' => 7],
            ], 200),
        ]);

        $this->artisan('storno:series')
            ->expectsOutputToContain('FAC')
            ->expectsOutputToContain('PRO')
            ->assertExitCode(0);
    }

    public function test_storno_series_command_warns_on_empty(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/document-series' => Http::response([], 200),
        ]);

        $this->artisan('storno:series')
            ->expectsOutputToContain('No document series found')
            ->assertExitCode(0);
    }

    public function test_storno_series_command_fails_on_api_error(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/document-series' => Http::response(
                ['message' => 'Server Error'],
                500
            ),
        ]);

        $this->artisan('storno:series')
            ->expectsOutputToContain('API error')
            ->assertExitCode(1);
    }

    // -----------------------------------------------------------------------
    // storno:webhook:register
    // -----------------------------------------------------------------------

    public function test_storno_webhook_register_command_shows_success(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/webhooks' => Http::response([
                'uuid' => 'wh-uuid-001',
                'secret' => 'generated-secret-abc',
            ], 201),
        ]);

        $this->artisan('storno:webhook:register', [
            '--url' => 'https://myapp.com/storno/webhook',
        ])
            ->expectsOutputToContain('Webhook registered successfully')
            ->expectsOutputToContain('wh-uuid-001')
            ->assertExitCode(0);
    }

    public function test_storno_webhook_register_shows_secret(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/webhooks' => Http::response([
                'uuid' => 'wh-uuid-001',
                'secret' => 'my-webhook-secret',
            ], 201),
        ]);

        $this->artisan('storno:webhook:register', [
            '--url' => 'https://myapp.com/storno/webhook',
        ])
            ->expectsOutputToContain('my-webhook-secret')
            ->assertExitCode(0);
    }

    public function test_storno_webhook_register_fails_without_url_and_app_url(): void
    {
        $this->app['config']->set('app.url', '');

        $this->artisan('storno:webhook:register')
            ->expectsOutputToContain('Could not determine webhook URL')
            ->assertExitCode(1);
    }

    public function test_storno_webhook_register_uses_app_url_when_no_option(): void
    {
        $this->app['config']->set('app.url', 'https://myapp.com');

        Http::fake([
            'https://invoices.example.com/api/v1/webhooks' => Http::response([
                'uuid' => 'wh-uuid-002',
                'secret' => 'auto-secret',
            ], 201),
        ]);

        $this->artisan('storno:webhook:register')
            ->expectsOutputToContain('https://myapp.com/storno/webhook')
            ->assertExitCode(0);
    }

    public function test_storno_webhook_register_fails_on_api_error(): void
    {
        Http::fake([
            'https://invoices.example.com/api/v1/webhooks' => Http::response(
                ['message' => 'Invalid URL'],
                422
            ),
        ]);

        $this->artisan('storno:webhook:register', [
            '--url' => 'not-a-url',
        ])
            ->expectsOutputToContain('API error')
            ->assertExitCode(1);
    }
}
