<?php

use App\Http\Controllers\DashboardArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardKontenController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

// Home Route
Route::get('/', [HomeController::class, 'index']);

Route::get('/visi-misi', [ProfilController::class, 'visimisi']);
Route::get('/daftar-kabinet', [ProfilController::class, 'daftar']);
Route::get('/struktur-kabinet', [ProfilController::class, 'struktur']);

Route::get('/article', [ProfilController::class, 'articles']);
Route::get('/article/{id}', [ProfilController::class, 'article_dump']);

// Feedback Routes
Route::prefix('feedback')->group(function () {
    Route::get('/', [FeedbackController::class, 'index']);
    Route::post('/send', [FeedbackController::class, 'store']);
});

// Article Resource Routes
Route::resource('articles', DashboardArticleController::class);

// Authentication Routes
Route::get('/login', [DashboardController::class, 'login'])->middleware('guest')->name('login');
Route::post('/authenticate', [DashboardController::class, 'authenticate']);
Route::get('/logout', [DashboardController::class, 'logout']);

// Dashboard Routes
Route::group(['prefix' => 'dashboard', 'middleware' => ['auth']], function () {
    Route::get('/home', [DashboardController::class, 'index']);
    Route::get('/konten', [DashboardKontenController::class, 'index']);
    Route::get('/artikel', [DashboardArticleController::class, 'index']);
    Route::patch('/konten/{id}/konfirmasi', [DashboardKontenController::class, 'konfirmasi'])->name('konten.konfirmasi');
    Route::delete('/konten/hapus-semua', [DashboardKontenController::class, 'hapusSemua'])->name('konten.hapus_semua');
});

// Storage Route
Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    $file = file_get_contents($path);
    $type = mime_content_type($path);
    return Response::make($file, 200)->header("Content-Type", $type);
})->where('filename', '.*');
