<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LeadController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\CompanyController;
use App\Http\Controllers\Api\V1\DealController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes — Versioned (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public auth routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/user', [AuthController::class, 'user']);

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('/dashboard/sales-funnel', [DashboardController::class, 'salesFunnel']);
        Route::get('/dashboard/monthly-revenue', [DashboardController::class, 'monthlyRevenue']);
        Route::get('/dashboard/top-performers', [DashboardController::class, 'topPerformers']);

        // Leads
        Route::apiResource('leads', LeadController::class);
        Route::get('/leads-pipeline', [LeadController::class, 'pipeline']);
        Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus']);
        Route::patch('/leads/{lead}/assign', [LeadController::class, 'assign']);
        Route::post('/leads/{lead}/notes', [LeadController::class, 'addNote']);
        // AI endpoints
        Route::get('/leads/{lead}/ai-score', [LeadController::class, 'aiScore']);
        Route::get('/leads/{lead}/ai-follow-up-email', [LeadController::class, 'aiFollowUpEmail']);
        Route::get('/leads/{lead}/ai-summary', [LeadController::class, 'aiSummary']);

        // Contacts
        Route::apiResource('contacts', ContactController::class);

        // Companies
        Route::apiResource('companies', CompanyController::class);

        // Deals
        Route::apiResource('deals', DealController::class);
        Route::get('/deals-pipeline', [DealController::class, 'pipeline']);
        Route::get('/deals-revenue', [DealController::class, 'revenue']);

        // Tasks
        Route::apiResource('tasks', TaskController::class);
        Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);
    });
});
