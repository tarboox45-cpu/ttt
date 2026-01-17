<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            if (!Schema::hasColumn('servers', 'paid_until')) {
                $table->dateTime('paid_until')->nullable()->after('last_billed');
            }
            if (!Schema::hasColumn('servers', 'period_price')) {
                $table->bigInteger('period_price')->default(0)->after('paid_until');
            }
            if (!Schema::hasColumn('servers', 'period_key')) {
                $table->string('period_key')->nullable()->after('period_price');
            }
            if (!Schema::hasColumn('servers', 'custom_cpu')) {
                $table->integer('custom_cpu')->nullable()->after('period_key');
            }
            if (!Schema::hasColumn('servers', 'custom_memory')) {
                $table->integer('custom_memory')->nullable()->after('custom_cpu');
            }
            if (!Schema::hasColumn('servers', 'custom_disk')) {
                $table->integer('custom_disk')->nullable()->after('custom_memory');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $columns = [
                'paid_until',
                'period_price',
                'period_key',
                'custom_cpu',
                'custom_memory',
                'custom_disk',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('servers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
