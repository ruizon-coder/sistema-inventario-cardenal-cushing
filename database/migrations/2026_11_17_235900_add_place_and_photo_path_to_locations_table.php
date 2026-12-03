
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

    if (!Schema::hasColumn('locations', 'photo_path')) {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('photo_path')->nullable();
        });
    }
}


    public function down(): void
    {
        // No eliminamos la columna porque puede
        // contener datos creados anteriormente.
    }
};
