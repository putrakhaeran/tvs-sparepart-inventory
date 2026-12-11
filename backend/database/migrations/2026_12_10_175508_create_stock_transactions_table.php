<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                ->constrained('inventories')
                ->restrictOnDelete();

            $table->string('transaction_type', 30);

            $table->unsignedInteger('quantity');

            $table->unsignedInteger('stock_before');

            $table->unsignedInteger('stock_after');

            $table->foreignId('incoming_good_id')
                ->nullable()
                ->constrained('incoming_goods')
                ->restrictOnDelete();

            $table->foreignId('outgoing_request_item_id')
                ->nullable()
                ->constrained('outgoing_request_items')
                ->restrictOnDelete();

            $table->foreignId('performed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('transaction_at');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
