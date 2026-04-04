<?php

use Illuminate\Support\Facades\Route;
use Storno\Laravel\Http\Controllers\WebhookController;
use Storno\Laravel\Http\Middleware\VerifyStornoSignature;

/*
|--------------------------------------------------------------------------
| Storno Webhook Route
|--------------------------------------------------------------------------
|
| This route is registered automatically by StornoServiceProvider.
| The path and middleware are configurable via config/storno.php.
|
*/

Route::post(
    config('storno.webhook_path', 'storno/webhook'),
    [WebhookController::class, 'handle']
)
    ->middleware(VerifyStornoSignature::class)
    ->name('storno.webhook');
