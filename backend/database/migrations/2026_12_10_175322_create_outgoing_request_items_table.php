<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outgoing_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('outgoing_request_id')
                ->constrained('outgoing_requests')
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
        Schema::dropIfExists('outgoing_request_items');
    }
};
