<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;


// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [LeadController::class, 'index'])->name('leads.index');
Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
Route::post('/leads/{lead}/notes', [LeadController::class, 'storeNote'])->name('leads.notes.store');
