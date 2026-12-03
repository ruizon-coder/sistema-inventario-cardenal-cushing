<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::table('users',function(Blueprint $t){$t->string('ci',30)->unique();$t->enum('role',['master','usuario'])->default('usuario');$t->boolean('active')->default(true);});}
 public function down():void{Schema::table('users',fn(Blueprint $t)=>$t->dropColumn(['ci','role','active']));}
};
