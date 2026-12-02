<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('id');
            $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
            $table->boolean('vat_included')->default(false)->after('discount');
            $table->decimal('vat_amount', 10, 2)->default(0)->after('vat_included');
            $table->decimal('total_amount', 10, 2)->default(0)->change();
            $table->integer('points_earned')->default(0)->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount', 'vat_included', 'vat_amount', 'points_earned']);
        });
    }
};
