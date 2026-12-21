<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outgoing_validations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('outgoing_request_id')
                ->unique()
                ->constrained('outgoing_requests')
                ->restrictOnDelete();

            $table->foreignId('validated_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('status', 30);
            $table->text('notes')->nullable();
            $table->timestamp('validated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outgoing_validations');
    }
};