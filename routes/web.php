<?php

use App\Http\Controllers\WorkAllocationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InformationController;

Route::get('/', function () {
    return redirect()->route('workallocation.index');
});
Route::get(
    '/workallocation/{id}/print',
    [WorkAllocationController::class, 'print']
)->name('workallocation.print');

Route::resource('workallocation', WorkAllocationController::class);

Route::get(
    '/information',
    [InformationController::class, 'index']
)->name('information.index');


Route::get(
    '/information/{tanggal}',
    [InformationController::class, 'detail']
)->name('information.detail');
