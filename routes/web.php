<?php

// Pastikan semua komponen Livewire diimpor menggunakan namespace 'App\Livewire'
use App\Livewire\Auth\LoginForm;
use App\Livewire\Posts\EditPost;
use App\Livewire\Posts\PostItem;
use App\Livewire\Posts\PostList;
use App\Livewire\Posts\CreatePost;
use App\Livewire\Auth\RegisterForm;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Profile\EditProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    // Rute Login: Menggunakan LoginForm::class
    Route::get('/login', LoginForm::class)->name('login'); // Baris 37

    // Rute Register: Menggunakan RegisterForm::class
    Route::get('/register', RegisterForm::class)->name('register'); // Baris 40
});


Route::middleware('auth')->group(function () {

    // Home (Timeline): Menggunakan PostList::class
    Route::get('/home', PostList::class)->name('home'); // Baris 53

    // Create Post: Menggunakan CreatePost::class
    Route::get('/post/create', CreatePost::class)->name('post.create'); // Baris 56

    // Edit Post: Menggunakan EditPost::class
    Route::get('/post/{postId}/edit', EditPost::class)->name('post.edit'); // Baris 59

    // View Single Post: Menggunakan PostItem::class
    Route::get('/post/{postId}', PostItem::class)->name('post.show'); // Baris 62

    // Profile: Menggunakan EditProfile::class
    Route::get('/profile/edit', EditProfile::class)->name('profile.edit'); // Baris 65

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('landing');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Optional)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Pastikan Anda telah mengimpor kelas Dashboard yang benar di bagian atas (contoh: App\Livewire\Admin\Dashboard)
    // Route::get('/admin/dashboard', Dashboard::class)->name('admin.dashboard');
});