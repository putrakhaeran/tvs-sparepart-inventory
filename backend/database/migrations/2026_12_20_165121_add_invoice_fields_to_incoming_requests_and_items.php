<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incoming_requests', function (Blueprint $table) {
            $table->string('invoice_number')->nullable();
            $table->date('invoice_date')->nullable();
        });

        Schema::table('incoming_request_items', function (Blueprint $table) {
            $table->decimal('unit_price', 15, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('incoming_request_items', function (Blueprint $table) {
            $table->dropColumn('unit_price');
        });

        Schema::table('incoming_requests', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_number',
                'invoice_date',
            ]);
        });
    }
};