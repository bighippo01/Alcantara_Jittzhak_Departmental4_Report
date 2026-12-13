<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MuralInspectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;


Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

   
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
    ->name('reports.pdf');

Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])
    ->name('reports.excel');



    Route::Resource('inspections', MuralInspectionController::class);

    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
});

require __DIR__.'/auth.php';
