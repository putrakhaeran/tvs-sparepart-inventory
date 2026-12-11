<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_validations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('incoming_good_id')
                ->constrained('incoming_goods')
                ->restrictOnDelete();

            $table->foreignId('validated_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('status', 30);
            $table->text('notes')->nullable();

            $table->dateTime('validated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_validations');
    }
};
