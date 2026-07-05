<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AddController;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\RegisterController;
use App\Models\Invoice;


Route::middleware(['web'])->group(function () {
    Route::get('/', function () {
    return view('index');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Pastikan nama selepas @ adalah 'approve'
Route::post('/admin/approve/{user_id}', [AdminController::class, 'approve']);

Route::get('/admin-dashboard', function () {
    // Pastikan function ini memanggil controller yang betul untuk paparkan data admin
    return app('App\Http\Controllers\AdminController')->index(request());
})->name('admin.dashboard');

Route::get('/admin/manage-accounts', [AdminController::class, 'manageAccounts'])->name('admin.manage');

// Pastikan nama fungsi di sini SAMA dengan nama fungsi di dalam Controller
Route::post('/admin/approve/{user_id}', [AdminController::class, 'approve']);

Route::post('/login', [LoginController::class, 'login']);

Route::get('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Admin Dashboard
Route::get('/administrator', [AdminController::class, 'index']);

Route::post('/staff/save',
    [AdminController::class, 'store']);

Route::delete('/staff/delete/{user_id}',
    [AdminController::class, 'destroy']);

// Finance Dashboard
Route::get('/finance-staff', function () {
    $bookedRooms = Invoice::pluck('room_number')->toArray();
    return view('billing', compact('bookedRooms'));
});

Route::post('/save-billing',
    [FinanceController::class, 'store']);

Route::get('/history',
    [HistoryController::class, 'index'])
    ->name('history');

Route::get('/payment-status',
    [FinanceController::class, 'paymentStatus'])
    ->name('payment-status');

Route::post('/finance/update-payment/{id}', [FinanceController::class, 'markAsPaid']);

Route::get('/edit-invoice', [AddController::class, 'index'])
    ->name('edit.invoice');

// Search Invoice (Select2 AJAX)
Route::get('/edit-invoice/search', [AddController::class, 'search'])
    ->name('edit.invoice.search');

// Load Selected Invoice Details
Route::get('/edit-invoice/details/{invoiceId}', [AddController::class, 'getDetails'])
    ->name('edit.invoice.details');

// Add Service Charge
Route::post('/edit-invoice/add-service', [AddController::class, 'store'])
    ->name('edit.invoice.add.service');

// Get Current Amendment Summary
Route::get('/edit-invoice/summary/{invoiceId}', [AddController::class, 'getSummary'])
    ->name('edit.invoice.summary');

// Remove Service Charge
Route::delete('/edit-invoice/remove-service/{id}', [AddController::class, 'removeService'])
    ->name('edit.invoice.remove.service');

Route::get('/edit-invoice/services/{invoiceId}',[AddController::class, 'getExistingServices'])
    ->name('edit.invoice.services');

Route::get('/edit-invoice/pdf/{invoiceId}',[AddController::class, 'generatePdf'])
    ->name('edit.invoice.pdf');

Route::post('/edit-invoice/send-email/{invoiceId}',[AddController::class, 'sendInvoiceEmail'])
    ->name('edit.invoice.email');

Route::get('/edit-invoice/download-pdf/{invoiceId}',[AddController::class, 'downloadPdf']);

Route::get('/test-email', function () {

    Mail::raw(
        'HANI MEMANG PADU',
        function ($message) {

            $message->to('dyleaazizol@gmail.com');

            $message->subject('SMTP Test');
        }
    );

    return 'Email Sent Successfully';
});
    
// Credit Manager
Route::get('/credit-manager', [RevenueController::class,'index']);

Route::get('/credit-history',[HistoryController::class, 'creditHistory'])
    ->name('credit-history');

Route::get('/revenue-analytics',[RevenueController::class, 'index'])
    ->name('revenue.analytics');

Route::get('/profit-analysis', [RevenueController::class, 'index']);

Route::get('/profit-analysis/filter', [RevenueController::class, 'filter']);

Route::get('/profit-analysis/pdf',
    [RevenueController::class,'downloadPdf']
);
});


