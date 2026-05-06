<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\InstrumenController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SurveyController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserInstrumenController;
use App\Http\Controllers\UserSurveyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;

// halaman guest dan user
Route::prefix('/')->name('')->group(function () {
    // Dashboard admin
    Route::resource('', DashboardController::class)->names([
        'index' => 'user.dashboard',
    ]);
    Route::resource('survey', UserSurveyController::class)->names([
        'index' => 'user.survey',
    ]);
    Route::resource('laporan', LaporanController::class)->names([
        'index' => 'user.laporan',
    ]);
    Route::resource('instrumen', UserInstrumenController::class)->names([
        'index' => 'user.instrumen',
    ]);
    // batas halaman guest dan user
});


    // Route untuk menampilkan form aduan
    Route::get('/contact', [ComplaintController::class, 'showForm'])->name('contact.form');

    // Route untuk mengirim email aduan
    Route::post('/send-email', [ComplaintController::class, 'sendEmail'])->name('contact.send');
    

Route::prefix('/')->group(function () {
    // Auth routes
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('login', [AuthController::class, 'login'])->name('user.login.submit');
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('user.register');
    Route::post('register', [AuthController::class, 'register'])->name('user.register.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('user.logout'); // Route untuk logout
    // ... route lainnya
});



// Route login admin untuk halaman admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Tampilkan form login
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('login');

    // Tangani permintaan login
    Route::post('login', [AdminController::class, 'login'])->name('login.submit');

    Route::post('logout', [AdminController::class, 'logout'])->name('logout');

    // Route untuk menampilkan form aduan


    // Lindungi route admin
    Route::middleware('auth:admin')->group(function () {
        // Dashboard admin
        Route::resource('', AdminController::class)->names([
            'index' => 'dashboard.index',
        ]);

        // Resource route untuk manajemen survei
        Route::resource('surveys', SurveyController::class)->names([
            'index' => 'survey.index',
            'create' => 'survey.create',
            'store' => 'survey.store',
            'show' => 'survey.show',
            'edit' => 'survey.edit',
            'update' => 'survey.update',
            'destroy' => 'survey.destroy',
        ]);

        // Resource route untuk manajemen laporan
        Route::resource('reports', ReportController::class)->names([
            'index' => 'report.index',
            'create' => 'report.create',
            'store' => 'report.store',
            'show' => 'report.show',
            'edit' => 'report.edit',
            'update' => 'report.update',
            'destroy' => 'report.destroy',
        ]);

        // Resource route untuk manajemen instrumen
        Route::resource('instrumens', InstrumenController::class)->names([
            'index' => 'instrumen.index',
            'create' => 'instrumen.create',
            'store' => 'instrumen.store',
            'show' => 'instrumen.show',
            'edit' => 'instrumen.edit',
            'update' => 'instrumen.update',
            'destroy' => 'instrumen.destroy',
        ]);
    });

});
