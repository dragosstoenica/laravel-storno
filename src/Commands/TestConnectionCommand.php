<?php

namespace Storno\Laravel\Commands;

use Illuminate\Console\Command;
use Storno\Laravel\Exceptions\StornoApiException;
use Storno\Laravel\Exceptions\StornoConnectionException;
use Storno\Laravel\StornoClient;

class TestConnectionCommand extends Command
{
    protected $signature = 'storno:test';

    protected $description = 'Test the Storno API connection and display company info.';

    public function handle(StornoClient $client): int
    {
        $this->info('Testing Storno API connection...');
        $this->line('  URL:        ' . (config('storno.api_url') ?: '<not set>'));
        $this->line('  Company ID: ' . (config('storno.company_id') ?: '<not set>'));
        $this->newLine();

        try {
            $companies = $client->listCompanies();

            $this->info('Connection successful!');
            $this->newLine();

            if (! empty($companies)) {
                $this->line('Companies on this instance:');
                foreach ($companies as $company) {
                    $id = $company['id'] ?? '—';
                    $name = $company['name'] ?? '—';
                    $this->line("  [{$id}] {$name}");
                }
            } else {
                $this->line('No companies found.');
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
}
