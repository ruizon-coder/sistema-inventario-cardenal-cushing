<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('inventory_items',function(Blueprint $t){$t->id();$t->string('name');$t->text('description')->nullable();$t->unsignedInteger('quantity')->default(0);$t->foreignId('location_id')->constrained()->restrictOnDelete();$t->timestamps();});}
 public function down():void{Schema::dropIfExists('inventory_items');}
};
