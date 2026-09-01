<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontoController;
use App\Http\Controllers\RecipientController;
Auth::routes();
Route::get('', [HomeController::class, 'index'])->name('home');

Route::group([
    'prefix'  => 'konto',
    'middleware' => 'auth',
], function() {
    Route::get('importRecipients', [KontoController::class, 'importRecipients'])->name('konto.importRecipients');
    Route::get('create', [KontoController::class, 'create'])->name('konto.create');
    Route::post('store', [KontoController::class, 'store'])->name('konto.store');
    Route::get('{konto}', [KontoController::class, 'show'])->name('konto.show');
    Route::match(['get','post'],'', [KontoController::class, 'index'])->name('konto');
});

Route::group([
    'middleware' => 'auth',
], function() {
    Route::resource('recipients', RecipientController::class)->except(['show','create','store']);
    Route::post('recipients/toggle/{recipient}', [RecipientController::class, 'toggle'])->name('toggle');
});
