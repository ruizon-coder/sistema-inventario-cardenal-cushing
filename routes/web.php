<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\CiLoginController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\InventoryReportPdfController;
use App\Models\InventoryReport;
Route::middleware('guest')->group(function () {
 Route::get('/login',[CiLoginController::class,'show'])->name('login');
 Route::post('/login',[CiLoginController::class,'login'])->middleware('throttle:5,1');
});
Route::post('/logout',[CiLoginController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
 Route::get('/',fn()=>redirect()->route('dashboard'));
 Route::get('/dashboard',fn()=>view('dashboard',['items'=>\App\Models\InventoryItem::count(),'locations'=>\App\Models\Location::count(),'users'=>\App\Models\User::count()]))->name('dashboard');
 Route::get('/inventario/exportar/excel',[InventoryController::class,'exportExcel'])->name('inventario.export.excel');
 Route::get('/inventario/exportar/pdf',[InventoryController::class,'exportPdf'])->name('inventario.export.pdf');
 Route::resource('inventario',InventoryController::class)->parameters(['inventario'=>'item'])->except(['show']);
 Route::get('/reportes', [InventoryReportController::class, 'index'])->name('reportes.index');
 Route::get('/reportes/crear', [InventoryReportController::class, 'create'])->name('reportes.create');
 Route::post('/reportes', [InventoryReportController::class, 'store'])->name('reportes.store');
 Route::get('/reportes/{reporte}', [InventoryReportController::class, 'show'])->name('reportes.show');
 Route::get('/reportes/{reporte}/pdf', [InventoryReportController::class, 'pdf'])->name('reportes.pdf');
 Route::middleware('master')->group(function () {
  Route::resource('ubicaciones',LocationController::class)->parameters(['ubicaciones'=>'location'])->except(['show']);
  Route::resource('usuarios',UserController::class)->parameters(['usuarios'=>'user'])->except(['show']);
  Route::middleware('auth')->get(
    '/reportes/{report}/pdf',
    [InventoryReportPdfController::class, 'download']
)->name('reportes.pdf');
 });
});
