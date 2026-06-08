<?php

use App\Livewire\Auth\Login;
use App\Livewire\Home;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\User\Index as AdminUserIndex;
use App\Livewire\Admin\User\Create as AdminUserCreate;
use App\Livewire\Admin\User\Edit as AdminUserEdit;
use App\Livewire\Admin\Komponen\Index as AdminKomponenIndex;
use App\Livewire\Admin\Komponen\Create as AdminKomponenCreate;
use App\Livewire\Admin\Komponen\Edit as AdminKomponenEdit;
use App\Livewire\Admin\Brand\Index as AdminBrandIndex;
use App\Livewire\Admin\Brand\Create as AdminBrandCreate;
use App\Livewire\Admin\Brand\Edit as AdminBrandEdit;
use App\Livewire\Admin\Asset\Index as AdminAssetIndex;
use App\Livewire\Admin\Asset\Create as AdminAssetCreate;
use App\Livewire\Admin\Asset\Show as AdminAssetShow;
use App\Livewire\Admin\Asset\Edit as AdminAssetEdit;
use App\Livewire\Admin\Dashboard;
use App\Livewire\User\asset\Index as UserAssetIndex;
use App\Livewire\User\asset\Show as UserAssetShow;
use App\Livewire\User\Tiket\Index as UserTicketIndex;
use App\Livewire\User\Tiket\Create as UserTicketCreate;
use App\Livewire\User\Tiket\Show as UserTicketShow;

Route::get('/', Home::class)->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', AdminUserIndex::class)->name('index');
        Route::get('/create', AdminUserCreate::class)->name('create');
        Route::get('/{id}/edit', AdminUserEdit::class)->name('edit');
    });
    Route::prefix('komponen')->name('komponen.')->group(function () {
        Route::get('/', AdminKomponenIndex::class)->name('index');
        Route::get('/create', AdminKomponenCreate::class)->name('create');
        Route::get('/{id}/edit', AdminKomponenEdit::class)->name('edit');
    });
    Route::prefix('brand')->name('brand.')->group(function () {
        Route::get('/', AdminBrandIndex::class)->name('index');
        Route::get('/create', AdminBrandCreate::class)->name('create');
        Route::get('/{id}/edit', AdminBrandEdit::class)->name('edit');
    });
    Route::prefix('asset')->name('asset.')->group(function () {
        Route::get('/', AdminAssetIndex::class)->name('index');
        Route::get('/create', AdminAssetCreate::class)->name('create');
        Route::get('/{id}', AdminAssetShow::class)->name('show');
        Route::get('/{id}/edit', AdminAssetEdit::class)->name('edit');
    });

    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/tikets', \App\Livewire\Admin\Tiket\Index::class)->name('tiket.index');
    Route::get('/tiket/{id}', \App\Livewire\Admin\Tiket\Show::class)->name('tiket.show');
});


Route::middleware(['auth', 'user'])->group(function () {

    // Fitur "Asset Saya" untuk User
    Route::get('/my-assets', UserAssetIndex::class)->name('user.asset.index');
    Route::get('/my-assets/{id}', UserAssetShow::class)->name('user.asset.show');

    // Nanti kita bisa tambahkan route untuk Tiket di sini
    Route::get('/my-tickets', UserTicketIndex::class)->name('user.ticket.index');
    Route::get('/my-tickets/create', UserTicketCreate::class)->name('user.ticket.create');
    Route::get('/my-tickets/{id}', UserTicketShow::class)->name('user.ticket.show');
});

Route::middleware(['auth', 'teknisi'])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/tikets/{id}', \App\Livewire\Technician\Tiket\Show::class)->name('tiket.show');
    Route::get('/tikets', \App\Livewire\Technician\Tiket\Index::class)->name('tiket.index');
    Route::get('/tiket/history', \App\Livewire\Technician\Tiket\History::class)->name('tiket.history');
});
