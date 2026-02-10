<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [PageController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [PageController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pages
    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/leads', [PageController::class, 'leads'])->name('leads');
    Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
    Route::get('/companies', [PageController::class, 'companies'])->name('companies');
    Route::get('/deals', [PageController::class, 'deals'])->name('deals');
    Route::get('/tasks', [PageController::class, 'tasks'])->name('tasks');

    // CRUD — Leads
    Route::post('/leads', [CrudController::class, 'storeLead'])->name('leads.store');
    Route::put('/leads/{id}', [CrudController::class, 'updateLead'])->name('leads.update');
    Route::delete('/leads/{id}', [CrudController::class, 'destroyLead'])->name('leads.destroy');

    // CRUD — Contacts
    Route::post('/contacts', [CrudController::class, 'storeContact'])->name('contacts.store');
    Route::put('/contacts/{id}', [CrudController::class, 'updateContact'])->name('contacts.update');
    Route::delete('/contacts/{id}', [CrudController::class, 'destroyContact'])->name('contacts.destroy');

    // CRUD — Companies
    Route::post('/companies', [CrudController::class, 'storeCompany'])->name('companies.store');
    Route::put('/companies/{id}', [CrudController::class, 'updateCompany'])->name('companies.update');
    Route::delete('/companies/{id}', [CrudController::class, 'destroyCompany'])->name('companies.destroy');

    // CRUD — Deals
    Route::post('/deals', [CrudController::class, 'storeDeal'])->name('deals.store');
    Route::put('/deals/{id}', [CrudController::class, 'updateDeal'])->name('deals.update');
    Route::delete('/deals/{id}', [CrudController::class, 'destroyDeal'])->name('deals.destroy');

    // CRUD — Tasks
    Route::post('/tasks', [CrudController::class, 'storeTask'])->name('tasks.store');
    Route::put('/tasks/{id}', [CrudController::class, 'updateTask'])->name('tasks.update');
    Route::delete('/tasks/{id}', [CrudController::class, 'destroyTask'])->name('tasks.destroy');
    Route::patch('/tasks/{id}/complete', [CrudController::class, 'completeTask'])->name('tasks.complete');
});
