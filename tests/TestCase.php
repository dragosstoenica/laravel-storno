<?php

namespace Storno\Laravel\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Storno\Laravel\StornoServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            StornoServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Storno' => \Storno\Laravel\Facades\Storno::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('storno.api_url', 'https://invoices.example.com');
        $app['config']->set('storno.api_key', 'test-api-key');
        $app['config']->set('storno.company_id', 'test-company-uuid');
        $app['config']->set('storno.webhook_secret', 'test-webhook-secret');
    }
}
