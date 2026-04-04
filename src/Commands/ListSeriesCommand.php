<?php

namespace Storno\Laravel\Commands;

use Illuminate\Console\Command;
use Storno\Laravel\Exceptions\StornoApiException;
use Storno\Laravel\Exceptions\StornoConnectionException;
use Storno\Laravel\StornoClient;

class ListSeriesCommand extends Command
{
    protected $signature = 'storno:series';

    protected $description = 'List available document series from Storno.';

    public function handle(StornoClient $client): int
    {
        $this->info('Fetching document series...');

        try {
            $series = $client->listDocumentSeries();

            if (empty($series)) {
                $this->warn('No document series found.');

                return self::SUCCESS;
            }

            $headers = ['ID', 'Name', 'Prefix', 'Next Number'];
            $rows = [];

            foreach ($series as $s) {
                $rows[] = [
                    $s['id'] ?? '—',
                    $s['name'] ?? '—',
                    $s['prefix'] ?? '—',
                    $s['nextNumber'] ?? '—',
                ];
            }

            $this->table($headers, $rows);

            $this->newLine();
            $this->line('To use a series, set STORNO_DOCUMENT_SERIES_ID in your .env file.');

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
