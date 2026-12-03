<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('inventory_items', 'photo_path')) {
            Schema::table('inventory_items', function (Blueprint $table) {
                $table->string('photo_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Conservar las fotos y sus referencias al revertir.
    }
};
