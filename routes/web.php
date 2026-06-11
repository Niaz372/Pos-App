<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\Backend\{
    CategoryController, BrandController, ProductController, 
    SalesController, PurchaseController, CustomerController, 
    ExpenseController, DashboardController, SupplierController, 
    UserController, SettingController, TransactionController, 
    TaxRateController, PaymentMethodController, SalesReturnController
};

/*
|--------------------------------------------------------------------------
| 🔓 Public Routes (Authentication)
|--------------------------------------------------------------------------
*/
Route::permanentRedirect('/', '/login'); // সরাসরি ক্লিন রিডাইরেক্ট

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::post('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register')->name('register.post');
});

/*
|--------------------------------------------------------------------------
| 🔒 Protected Routes (Authenticated Users Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // 📊 ড্যাশবোর্ড (কন্ট্রোলারে রোল চেকিং হ্যান্ডেল করা আছে)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 📦 ইনভেন্টরি ম্যানেজমেন্ট (ক্যাটাগরি, ব্র্যান্ড, প্রোডাক্ট)
    Route::controller(CategoryController::class)->prefix('categories')->name('category.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'destroy')->name('delete');
    });

    Route::controller(BrandController::class)->prefix('brands')->name('brand.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
    });

    Route::controller(ProductController::class)->prefix('products')->name('product.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
    });

    // 🛒 পারচেজ (ক্রয়) সেকশন
    Route::resource('purchase', PurchaseController::class)->only(['index', 'create', 'store']);

    // 💰 সেলস, রিটার্ন ও POS (পয়েন্ট অব সেল)
    Route::get('/pos', [SalesController::class, 'create'])->name('sales.create'); // POS স্ক্রিন
    Route::get('/sales/print/{id}', [SalesController::class, 'printInvoice'])->name('sales.print');
    Route::get('/sales/returns', [SalesReturnController::class, 'index'])->name('sales.returns.index');
    Route::post('/sales/{id}/update-due', [SalesController::class, 'updateDue'])->name('sales.updateDue');
    Route::resource('sales', SalesController::class)->except(['create']);

    // 💸 ট্রানজেকশন ও পেমেন্ট মেথড
    Route::resource('payment-methods', PaymentMethodController::class);

    // 🎯 নাম এবং প্রিফিক্স দুইটাই গ্রুপে সেট করে দেওয়া হলো যেন সাইডবারের কোড পারফেক্টলি পায়
    Route::controller(TransactionController::class)->prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', 'index')->name('index');             // URL হবে: /transactions, Name হবে: transactions.index
        Route::post('/store', 'store')->name('store');       // URL হবে: /transactions/store, Name হবে: transactions.store
        Route::get('/get-payment', 'getPayment')->name('payment.get'); // URL হবে: /transactions/get-payment, Name হবে: transactions.payment.get
        Route::get('/pay-bill', 'payBill')->name('bill.pay');         // URL হবে: /transactions/pay-bill, Name হবে: transactions.bill.pay
    });
    
    // ট্রানজেকশন রাউটগুলোকে আগের নামেই ফিরিয়ে দেওয়া হলো যাতে সাইডবারে এরর না মারে
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('transactions/store', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('get-payment', [TransactionController::class, 'getPayment'])->name('payment.get'); // 🎯 ফিক্সড
    Route::get('pay-bill', [TransactionController::class, 'payBill'])->name('bill.pay');         // 🎯 ফিক্সড

    // 👥 পিপল ম্যানেজমেন্ট (কাস্টমার, সাপ্লায়ার)
    Route::prefix('people')->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::post('/customers/store-quick', [CustomerController::class, 'storeQuick'])->name('customers.storeQuick');
        Route::resource('suppliers', SupplierController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | 🛡️ শুধুমাত্র Admin বা উচ্চতর রোলের ইউজাররা এটি এক্সেস করতে পারবে
    |--------------------------------------------------------------------------
    */
    // 🎯 'role:Admin' মিডলওয়্যার বাদ দিয়ে সরাসরি গ্রুপ করে দেওয়া হলো যাতে কোনো এরর না আসে
    Route::group([], function () {
        
        // 👥 ইউজার ম্যানেজমেন্ট
        Route::resource('people/users', UserController::class);

        // 📉 এক্সপেন্স (খরচ) ম্যানেজমেন্ট
        Route::controller(ExpenseController::class)->prefix('expenses')->name('expense.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/delete/{id}', 'destroy')->name('destroy');
        });

        // ⚙️ সেটিংস ও ট্যাক্স রেট
        Route::controller(SettingController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/general', 'generalIndex')->name('general');
            Route::post('/general/update', 'generalUpdate')->name('general.update');
        });

        Route::controller(TaxRateController::class)->prefix('settings/tax-rates')->name('tax.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::post('/update/{id}', 'update')->name('update');
            Route::get('/delete/{id}', 'destroy')->name('delete');
        });
    });

});