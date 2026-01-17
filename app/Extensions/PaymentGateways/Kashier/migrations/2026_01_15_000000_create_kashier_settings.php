<?php

use App\Extensions\PaymentGateways\Kashier\KashierSettings;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add(KashierSettings::group() . '.enabled', false);
        $this->migrator->add(KashierSettings::group() . '.test_mode', true);

        $this->migrator->add(KashierSettings::group() . '.merchant_id', '');
        $this->migrator->add(KashierSettings::group() . '.authorization_key', '');
        $this->migrator->add(KashierSettings::group() . '.api_key', '');

        $this->migrator->add(KashierSettings::group() . '.test_merchant_id', '');
        $this->migrator->add(KashierSettings::group() . '.test_authorization_key', '');
        $this->migrator->add(KashierSettings::group() . '.test_api_key', '');

        $this->migrator->add(KashierSettings::group() . '.webhook_token', '');
    }

    public function down(): void
    {
        $this->migrator->delete(KashierSettings::group() . '.enabled');
        $this->migrator->delete(KashierSettings::group() . '.test_mode');

        $this->migrator->delete(KashierSettings::group() . '.merchant_id');
        $this->migrator->delete(KashierSettings::group() . '.authorization_key');
        $this->migrator->delete(KashierSettings::group() . '.api_key');

        $this->migrator->delete(KashierSettings::group() . '.test_merchant_id');
        $this->migrator->delete(KashierSettings::group() . '.test_authorization_key');
        $this->migrator->delete(KashierSettings::group() . '.test_api_key');

        $this->migrator->delete(KashierSettings::group() . '.webhook_token');
    }
};
