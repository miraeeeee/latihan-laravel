<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

Route::prefix('auth')->group(function () {
  Route::get('/login', [AuthController::class,'login'])->name('auth.login');
  Route::get('/register', [AuthController::class,'register'])->name('auth.register');
  Route::get('/logout', [AuthController::class,'logout'])->name('auth.logout');
});

Route::prefix('app')->middleware('check.auth')->group(function () {
  Route::get('/home', [HomeController::class,'index'])->name('app.home');

  Route::view('/finance',        'finance.index')->name('app.finance.index');
  Route::view('/finance-stats',  'finance.stats')->name('app.finance.stats');
  Route::get('/finance/{id}', fn($id) => view('finance.detail', compact('id')))
    ->whereNumber('id')->name('app.finance.detail');
});

Route::get('/', fn()=>redirect()->route('app.finance.index'));
