<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::post('/language-switch', function () {
    $locale = request('locale');
    if (in_array($locale, ['en', 'ar', 'de', 'ru'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('language.switch');

    Route::group(['middleware' => ['setlocale']], function () {
        Route::get('/', function () {
            return view('welcome');
        });
        Route::get('/',  [ DashboardController::class , 'index' ])->middleware(['auth', 'verified'])->name('dashboard');


        Route::middleware('guest')->group(function () {
            Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [AuthController::class, 'login']);
            Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
            Route::post('/register', [AuthController::class, 'register']);
        });
    
        Route::middleware('auth')->group(function () {

            Route::get('/customers/filter', [CustomerController::class, 'filterCustomers'])->name('customers.filter');
            Route::get('/drivers/filter', [DriverController::class, 'filterDrivers'])->name('drivers.filter');
            Route::get('/invoices/filter', [InvoiceController::class, 'filterInvoices'])->name('invoices.filter');



            Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
            Route::get('/invoices/{year}/{month}/{day}', [InvoiceController::class, 'showByDate'])
            ->name('invoices.byDate');
            
            Route::resource('customers', CustomerController::class);
            Route::resource('drivers', DriverController::class);
            Route::get('/customers/{customer}/invoices', [CustomerController::class, 'showInvoices'])->name('customers.invoices');
            Route::resource('invoices', InvoiceController::class);
    
    
            Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
            Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            
    
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        });        
    });
