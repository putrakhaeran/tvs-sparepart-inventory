<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart_suppliers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sparepart_id')
                ->constrained('spareparts')
                ->cascadeOnDelete();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->restrictOnDelete();

            $table->string('supplier_part_number')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();

            $table->unique(['sparepart_id', 'supplier_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_suppliers');
    }
};
