<?php

namespace App\Extensions\PaymentGateways\Kashier;

use Spatie\LaravelSettings\Settings;

class KashierSettings extends Settings
{
    /** Enable/disable Kashier gateway */
    public bool $enabled = false;

    /** If true, use Kashier TEST endpoints/keys */
    public bool $test_mode = true;

    /** LIVE credentials */
    public ?string $merchant_id;
    public ?string $authorization_key;
    public ?string $api_key;

    /** TEST credentials */
    public ?string $test_merchant_id;
    public ?string $test_authorization_key;
    public ?string $test_api_key;

    /** Optional extra token to require on webhook requests */
    public ?string $webhook_token;

    public static function group(): string
    {
        return 'kashier';
    }

    public static function getOptionInputData()
    {
        return [
            'category_icon' => 'fas fa-credit-card',
            'position' => 55,

            'enabled' => [
                'type' => 'boolean',
                'label' => 'Enabled',
                'description' => 'Enable or disable Kashier payment gateway',
            ],
            'test_mode' => [
                'type' => 'boolean',
                'label' => 'Test mode',
                'description' => 'If enabled, the gateway uses Kashier TEST API endpoints and TEST keys',
            ],

            'merchant_id' => [
                'type' => 'string',
                'label' => 'LIVE Merchant ID (MID)',
                'description' => 'Your Kashier Merchant ID (MID-xxx-xxx) for LIVE environment',
            ],
            'authorization_key' => [
                'type' => 'string',
                'label' => 'LIVE Authorization (secret key)',
                'description' => 'The secret key used in Authorization header (from Kashier dashboard)',
            ],
            'api_key' => [
                'type' => 'string',
                'label' => 'LIVE Payment API Key (api-key)',
                'description' => 'Payment API key used for creating sessions and for webhook signature validation',
            ],

            'test_merchant_id' => [
                'type' => 'string',
                'label' => 'TEST Merchant ID (MID)',
                'description' => 'Your Kashier Merchant ID (MID-xxx-xxx) for TEST environment',
            ],
            'test_authorization_key' => [
                'type' => 'string',
                'label' => 'TEST Authorization (secret key)',
                'description' => 'The TEST secret key used in Authorization header (from Kashier dashboard)',
            ],
            'test_api_key' => [
                'type' => 'string',
                'label' => 'TEST Payment API Key (api-key)',
                'description' => 'TEST Payment API key used for creating sessions and for webhook signature validation',
            ],

            'webhook_token' => [
                'type' => 'string',
                'label' => 'Optional webhook token',
                'description' => 'If set, we will require ?token=... on webhook requests (extra protection). Leave empty to disable.',
            ],
        ];
    }

    public static function getValidations()
    {
        return [
            'merchant_id' => 'nullable|string|max:255',
            'authorization_key' => 'nullable|string|max:255',
            'api_key' => 'nullable|string|max:255',
            'test_merchant_id' => 'nullable|string|max:255',
            'test_authorization_key' => 'nullable|string|max:255',
            'test_api_key' => 'nullable|string|max:255',
            'webhook_token' => 'nullable|string|max:255',
        ];
    }
}
