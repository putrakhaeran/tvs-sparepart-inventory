<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart_motorcycle', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sparepart_id')
                ->constrained('spareparts')
                ->cascadeOnDelete();

            $table->foreignId('motorcycle_id')
                ->constrained('motorcycles')
                ->cascadeOnDelete();

            $table->unique(['sparepart_id', 'motorcycle_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_motorcycle');
    }
};
