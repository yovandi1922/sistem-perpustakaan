<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserBookController;
use App\Http\Controllers\UserLoanController;
use App\Http\Controllers\UserApprovalController;

// Halaman utama (dashboard setelah login)
Route::get('/', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Autentikasi sederhana
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route user (read-only katalog + pinjam + riwayat milik sendiri)
Route::middleware('auth')->group(function () {
    Route::get('/catalog', [UserBookController::class, 'index'])->name('user.catalog.index');
    Route::post('/catalog/{book}/borrow', [UserLoanController::class, 'store'])->name('user.catalog.borrow');
    Route::get('/my-loans', [UserLoanController::class, 'index'])->name('user.loans.index');
});

// Route manajemen perpustakaan (khusus admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::resource('loans', LoanController::class)->except(['edit', 'update']);

    Route::get('users/approvals', [UserApprovalController::class, 'index'])->name('users.approvals.index');
    Route::post('users/{user}/approve', [UserApprovalController::class, 'approve'])->name('users.approvals.approve');
    Route::post('users/{user}/reject', [UserApprovalController::class, 'reject'])->name('users.approvals.reject');

    Route::post('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::post('loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');

    // Route khusus pengembalian buku
    Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
});
