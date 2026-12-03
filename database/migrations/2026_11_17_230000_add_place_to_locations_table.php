
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('locations', 'place')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->string('place')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Conservamos la columna y sus datos.
    }
};
