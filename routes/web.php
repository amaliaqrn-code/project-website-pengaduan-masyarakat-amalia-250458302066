<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    $nama = 'Farhan';
    $jurusan = 'Teknik Informatika';
    $asal = 'Bandung';
    return view('index', compact('nama', 'jurusan', 'asal'));
});

Route::get('/table', function () {
    return view('table');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// prefix = penanda kita masuk sebagai apa admin atau user kah?
Route::prefix('admin')->middleware(['auth', 'IniAdmin'])->group(function () {
    // Route per controller
    Route::controller(FrontController::class)->group(function () {
        Route::get('/dashboard', 'IndexFront')->name('dashboard.admin');
    });

    // Name route sama URL ga boleh sama, terserah dan custom aja
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category', 'IndexCategory')->name('index.category');
        Route::post('/create-category', 'createCategory')->name('create.category');
        Route::put('/update-category', 'updateCategory')->name('update.category');
        Route::delete('/delete-category', 'deleteCategory')->name('delete.category');
    });
       Route::controller(UserController::class)->group(function () {
        Route::get('/user', 'IndexUser')->name('user.admin');
        Route::post('/user-create', 'createUser')->name('user.create');
    });
});
