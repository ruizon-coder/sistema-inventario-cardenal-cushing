<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
class MasterSeeder extends Seeder {
 public function run():void {
  $ci=env('MASTER_CI');$password=env('MASTER_PASSWORD');
  if(!$ci||!$password||strlen($password)<8)throw new \RuntimeException('Definí MASTER_CI y MASTER_PASSWORD (mínimo 8 caracteres) en .env');
  User::updateOrCreate(['ci'=>$ci],['name'=>'Administrador Master','email'=>'master@cardenal.local','password'=>$password,'role'=>'master','active'=>true]);
 }
}
