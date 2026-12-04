<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'additional_info')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->text('additional_info')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'additional_info')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('additional_info');
            });
        }
    }

};
