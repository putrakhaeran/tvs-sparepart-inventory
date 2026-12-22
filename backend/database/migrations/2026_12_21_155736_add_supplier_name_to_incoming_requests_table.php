<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incoming_requests', function (Blueprint $table) {
            $table->string('supplier_name')
                ->nullable()
                ->after('supplier_id');

            $table->foreignId('supplier_id')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('incoming_requests')
            ->whereNull('supplier_id')
            ->exists()) {
            throw new \RuntimeException(
                'Rollback dibatalkan: masih ada pengajuan tanpa supplier_id.'
            );
        }

        Schema::table('incoming_requests', function (Blueprint $table) {
            $table->foreignId('supplier_id')
                ->nullable(false)
                ->change();
        });

        Schema::table('incoming_requests', function (Blueprint $table) {
            $table->dropColumn('supplier_name');
        });
    }
};