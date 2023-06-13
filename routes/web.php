<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StyleController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
/* Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */

Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Routes accessible only to administrators
Route::middleware('admin')->group(function () {
    Route::resource('styles', StyleController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
});
// Routes accessible to all users
Route::resource('styles', StyleController::class)->only(['index', 'show']);

Route::get('/dancers',[ProfileController::class, 'index'])->name('dancers.index');
Route::get('/dancers/{user}',[ProfileController::class, 'show'])->name('dancers.show');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes accessible to all users
Route::resource('schools', SchoolController::class)->only(['index', 'show']);




Route::get('locale/{locale}', function ($locale) {
    return redirect()->back()->withCookie('locale', $locale);
});
Route::get('/test', function () {
    dd(App::getLocale());
});
require __DIR__ . '/auth.php';
