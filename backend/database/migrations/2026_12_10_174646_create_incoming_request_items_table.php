<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('incoming_request_id')
                ->constrained('incoming_requests')
                ->cascadeOnDelete();

            $table->foreignId('sparepart_id')
                ->constrained('spareparts')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity_requested');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_request_items');
    }
};
