<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderFileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Giriş sayfası
Route::view('/', 'welcome')->middleware('guest')->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'rol.atanmis',
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'home'])->name('dashboard');

    // Kullanıcı yönetimi
    Route::middleware('can:access admin area')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assignRole');
    });

    // Proje modülü
    Route::controller(ProjectController::class)->group(function () {
        Route::get('/dashboard/proje-liste', 'index')->name('proje-liste');
        Route::get('/dashboard/proje_ekle', 'create')->name('proje_ekle');
        Route::post('/proje-ekle', 'store')->name('proje.store');
        Route::get('/dashboard/proje-duzenle/{proje}', 'edit')->name('proje.edit');
        Route::put('/proje-duzenle/{proje}', 'update')->name('proje.update');
        Route::delete('/proje-sil/{proje}', 'destroy')->name('proje.delete')->middleware('can:access admin area');
        Route::get('/dashboard/proje-detay/{proje}', 'show')->name('proje.detay');
        Route::post('/proje/{proje}/ilerlet-surec', 'ilerletSurec')->name('proje.ilerletSurec');
        Route::get('/proje/{proje}/pdf-olustur', 'generatePDF')->name('proje.pdf');
        Route::post('/proje-not-ekle', 'storeNote')->name('note.store');
        Route::post('/proje-not/{not}/toggle-checkbox', 'toggleCheckbox')->name('note.toggle');
    });

    // Ürünler
    Route::post('/urun/store', [ProductController::class, 'storeUrun'])->name('urun.store');
    Route::put('/urun-duzenle/{urun}', [ProductController::class, 'updateUrun'])->name('urun.update');

    // Proje dosyaları
    Route::controller(FileController::class)->group(function () {
        Route::post('/file-upload', 'upload')->name('file.upload');
        Route::get('/file-download/{dosya}', 'download')->name('file.download');
        Route::get('/file/preview/{dosya}', 'preview')->name('file.preview');
        Route::delete('/file-delete/{dosya}', 'delete')->name('file.delete');
    });

    // Sipariş modülü
    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders-list', 'order_list')->name('order.list');
        Route::get('/orders-details/{order}', 'show')->name('order.details');
        Route::post('/siparis-not/{not}/toggle-checkbox', 'toggleCheckbox')->name('order.note.toggle');
        Route::post('/siparis-not-ekle', 'storeNote')->name('order.note.store')->middleware('can:view projects');

        Route::middleware('can:create orders')->group(function () {
            Route::get('/dashboard/orders', 'index')->name('order-create');
            Route::post('/orders/store', 'store')->name('orders.store');
            Route::get('/dashboard/order-edit/{order}', 'edit')->name('order.edit');
            Route::put('/order-update/{order}', 'update')->name('order.update');
            Route::post('/siparis/{order}/ilerlet-surec', 'ilerletSurec')->name('order.ilerletSurec');
        });
    });

    // Sipariş dosyaları
    Route::controller(OrderFileController::class)->prefix('order-files')->name('order-files.')->group(function () {
        Route::post('/upload/{order}', 'upload')->name('upload');
        Route::get('/preview/{dosya}', 'preview')->name('preview');
        Route::get('/download/{dosya}', 'download')->name('download');
        Route::delete('/{dosya}', 'delete')->name('delete');
    });

    // Firma modülü
    Route::controller(CompanyController::class)->group(function () {
        Route::get('/companies-list', 'company_list')->name('company.list');
        Route::get('/dashboard/company', 'create')->name('company-create');
        Route::post('/companies/store', 'store')->name('companies.store');
        Route::get('/companies-details/{company}', 'show')->name('company.details');
        Route::get('/companies-edit/{company}', 'edit')->name('company-edit');
        Route::put('/companies-update/{company}', 'update')->name('company-update');
    });

    // Sohbet ve bildirimler
    Route::view('/dashboard/chat', 'admin.include.chat.group-chat')->name('chat.index');
    Route::get('/notifications/{id}', [NotificationController::class, 'ac'])->name('notifications.ac');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
});
