<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('wallet_balance')->default(0)->after('credits');
        });

        Schema::table('servers', function (Blueprint $table) {
            $table->dateTime('paid_until')->nullable()->after('last_billed');
            $table->bigInteger('period_price')->default(0)->after('paid_until');
            $table->string('period_key')->nullable()->after('period_price');
            $table->integer('custom_cpu')->nullable()->after('period_key');
            $table->integer('custom_memory')->nullable()->after('custom_cpu');
            $table->integer('custom_disk')->nullable()->after('custom_memory');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->json('meta')->nullable()->after('payer');
            $table->string('gateway_transaction_id')->nullable()->after('payment_id');
            $table->unique('gateway_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_transaction_id']);
            $table->dropColumn(['meta', 'gateway_transaction_id']);
        });

        Schema::table('servers', function (Blueprint $table) {
            $table->dropColumn(['paid_until', 'period_price', 'period_key', 'custom_cpu', 'custom_memory', 'custom_disk']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('wallet_balance');
        });
    }
};
