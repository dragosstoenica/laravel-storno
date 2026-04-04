<?php

namespace Storno\Laravel\Commands;

use Illuminate\Console\Command;
use Storno\Laravel\Exceptions\StornoApiException;
use Storno\Laravel\Exceptions\StornoConnectionException;
use Storno\Laravel\StornoClient;

class RegisterWebhookCommand extends Command
{
    protected $signature = 'storno:webhook:register
                            {--url= : The webhook URL (defaults to APP_URL + webhook path)}
                            {--events=* : Events to subscribe to (default: all invoice events)}
                            {--description= : Human-readable description for the webhook}';

    protected $description = 'Register a webhook with Storno and save the secret to .env.';

    private const DEFAULT_EVENTS = [
        'invoice.issued',
        'invoice.validated',
        'invoice.rejected',
        'invoice.paid',
    ];

    public function handle(StornoClient $client): int
    {
        $url = $this->option('url') ?: $this->resolveWebhookUrl();
        $events = $this->option('events') ?: self::DEFAULT_EVENTS;
        $description = $this->option('description') ?: 'Laravel app webhook';

        if (empty($url)) {
            $this->error('Could not determine webhook URL. Use --url= or set APP_URL in .env.');

            return self::FAILURE;
        }

        $this->info("Registering webhook at: {$url}");
        $this->line('Events: ' . implode(', ', $events));

        try {
            $result = $client->createWebhook($url, $events, $description);

            $webhookId = $result['uuid'] ?? $result['id'] ?? '—';
            $secret = $result['secret'] ?? null;

            $this->newLine();
            $this->info('Webhook registered successfully!');
            $this->line("  ID:     {$webhookId}");

            if ($secret) {
                $this->line("  Secret: {$secret}");
                $this->newLine();
                $this->warn('Add the following to your .env file:');
                $this->line("  STORNO_WEBHOOK_SECRET={$secret}");

                $this->updateEnvFile($secret);
            }

            return self::SUCCESS;
        } catch (StornoConnectionException $e) {
            $this->error('Connection failed: ' . $e->getMessage());

            return self::FAILURE;
        } catch (StornoApiException $e) {
            $this->error("API error (HTTP {$e->getStatusCode()}): " . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function resolveWebhookUrl(): string
    {
        $appUrl = rtrim(config('app.url', ''), '/');
        $webhookPath = ltrim(config('storno.webhook_path', 'storno/webhook'), '/');

        return $appUrl ? "{$appUrl}/{$webhookPath}" : '';
    }

    private function updateEnvFile(string $secret): void
    {
        $envPath = base_path('.env');

        if (! file_exists($envPath)) {
            return;
        }

        $contents = file_get_contents($envPath);

        if (str_contains($contents, 'STORNO_WEBHOOK_SECRET=')) {
            $contents = preg_replace(
                '/^STORNO_WEBHOOK_SECRET=.*/m',
                "STORNO_WEBHOOK_SECRET={$secret}",
                $contents
            );
            $this->line('Updated STORNO_WEBHOOK_SECRET in .env');
        } else {
            $contents .= "\nSTORNO_WEBHOOK_SECRET={$secret}\n";
            $this->line('Added STORNO_WEBHOOK_SECRET to .env');
        }

        file_put_contents($envPath, $contents);
    }
}
