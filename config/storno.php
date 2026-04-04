<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Connection
    |--------------------------------------------------------------------------
    |
    | Your Storno instance base URL, API key, and company UUID.
    | These are required for all API calls.
    |
    | Docs: https://docs.storno.ro/api/authentication
    |
    */

    'api_url' => env('STORNO_API_URL'),
    'api_key' => env('STORNO_API_KEY'),
    'company_id' => env('STORNO_COMPANY_ID'),

    /*
    |--------------------------------------------------------------------------
    | Invoice Defaults
    |--------------------------------------------------------------------------
    |
    | Default values applied when creating invoices. These can be overridden
    | per invoice by passing explicit values to the API methods.
    |
    */

    'auto_issue' => env('STORNO_AUTO_ISSUE', true),
    'auto_apply_vat_rules' => env('STORNO_AUTO_APPLY_VAT_RULES', true),
    'document_series_id' => env('STORNO_DOCUMENT_SERIES_ID'),
    'invoice_language' => env('STORNO_INVOICE_LANGUAGE'),
    'payment_term_days' => env('STORNO_PAYMENT_TERM_DAYS', 30),
    'default_vat_rate' => env('STORNO_DEFAULT_VAT_RATE', 21),
    'shipping_vat_rate' => env('STORNO_SHIPPING_VAT_RATE', 21),
    'default_unit' => env('STORNO_DEFAULT_UNIT', 'buc'),

    /*
    |--------------------------------------------------------------------------
    | Labels
    |--------------------------------------------------------------------------
    |
    | Labels used for shipping and discount line items on invoices.
    |
    */

    'shipping_label' => env('STORNO_SHIPPING_LABEL', 'Shipping'),
    'discount_label' => env('STORNO_DISCOUNT_LABEL', 'Discount'),

    /*
    |--------------------------------------------------------------------------
    | Notes
    |--------------------------------------------------------------------------
    |
    | Default invoice notes and internal note format.
    | Use {order_number} as a placeholder in internal_note_format.
    |
    */

    'invoice_notes' => env('STORNO_INVOICE_NOTES'),
    'internal_note_format' => env('STORNO_INTERNAL_NOTE_FORMAT', '#{order_number}'),

    /*
    |--------------------------------------------------------------------------
    | Webhook
    |--------------------------------------------------------------------------
    |
    | Secret used to verify incoming webhook signatures (HMAC-SHA256).
    | Path at which the webhook endpoint is registered.
    |
    | Docs: https://docs.storno.ro/webhooks
    |
    */

    'webhook_secret' => env('STORNO_WEBHOOK_SECRET'),
    'webhook_path' => env('STORNO_WEBHOOK_PATH', 'storno/webhook'),
    'webhook_middleware' => ['api'],

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Options
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds and retry configuration for API requests.
    |
    */

    'timeout' => env('STORNO_TIMEOUT', 30),
    'retry' => [
        'times' => 3,
        'sleep' => 1000, // milliseconds
    ],

];
