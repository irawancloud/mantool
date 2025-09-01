<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MyActivityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Business Management Routes
    Route::resource('projects', ProjectController::class)->parameters(['projects' => 'project:project_id']);

    Route::get('/categories', function () {
        return view('placeholder', ['title' => 'Categories', 'entity' => 'categories']);
    })->name('categories.index');

    // System Management Routes
    Route::resource('users', UserController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('notes', NoteController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('activities', ActivityController::class);
    Route::resource('stages', StageController::class);
    Route::resource('quotations', QuotationController::class);
    Route::get('quotations/{quotation}/print', [QuotationController::class, 'print'])->name('quotations.print');
    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // My Activity Routes
    Route::get('/my-activities', [MyActivityController::class, 'index'])->name('my-activities.index');
    Route::post('/my-activities', [MyActivityController::class, 'store'])->name('my-activities.store');
    Route::put('/my-activities/{myActivity}', [MyActivityController::class, 'update'])->name('my-activities.update');
    Route::delete('/my-activities/{myActivity}', [MyActivityController::class, 'destroy'])->name('my-activities.destroy');
    Route::post('/my-activities/{myActivity}/move', [MyActivityController::class, 'moveToStage'])->name('my-activities.move');
    Route::get('/my-activities/stage/{stageId}/activities', [MyActivityController::class, 'getActivitiesByStage']);
});
