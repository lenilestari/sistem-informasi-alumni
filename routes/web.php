<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\AlumniController;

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

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Public dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // (dashboard moved to public route)

    // Tutor (AI) page - keep index only, remove dictionary & history
    Route::view('/tutor', 'tutor.index')->name('tutor.index');
    // Removed: tutor.dictionary, tutor.history, tutor.entries, tutor.history.store
    Route::post('/tutor/ai/explain', [TutorController::class, 'aiExplain'])->name('tutor.ai.explain');
    Route::post('/tutor/ai/s2t', [TutorController::class, 'aiS2T'])->name('tutor.ai.s2t');

    // Admin area - super_admin only
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    });

    // Posts
    // View: accessible to pengguna biasa (role `user`) dan di atasnya via permission
    Route::get('/posts', [PostController::class, 'index'])
        ->middleware('permission:posts.view')
        ->name('posts.index');

    // CRUD: tetap dibatasi untuk `waka` dan `super_admin`
    Route::middleware(['role:waka|super_admin'])->group(function () {
        Route::get('/posts/create', [PostController::class, 'create'])
            ->middleware('permission:posts.create')
            ->name('posts.create');
        Route::post('/posts', [PostController::class, 'store'])
            ->middleware('permission:posts.create')
            ->name('posts.store');

        Route::get('/posts/{id}/edit', [PostController::class, 'edit'])
            ->middleware('permission:posts.edit')
            ->name('posts.edit');
        Route::put('/posts/{id}', [PostController::class, 'update'])
            ->middleware('permission:posts.edit')
            ->name('posts.update');

        Route::delete('/posts/{id}', [PostController::class, 'destroy'])
            ->middleware('permission:posts.delete')
            ->name('posts.destroy');
    });

    // Jobs (Loker) - accessible to mitra and super_admin
    Route::middleware(['role:mitra|super_admin'])->group(function () {
        Route::get('/jobs/create', [JobController::class, 'create'])
            ->middleware('permission:jobs.create')
            ->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])
            ->middleware('permission:jobs.create')
            ->name('jobs.store');
    });

    // Create Alumni (role user only; super_admin tidak boleh add)
    Route::get('/create-alumni', [AlumniController::class, 'create'])->name('alumni.create');
    Route::post('/create-alumni', [AlumniController::class, 'store'])->name('alumni.store');

    // Edit/Update/Delete Alumni (pemilik atau super_admin)
    Route::get('/alumni/{alumni}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{alumni}', [AlumniController::class, 'update'])->name('alumni.update');
    Route::delete('/alumni/{alumni}', [AlumniController::class, 'destroy'])->name('alumni.destroy');
});

// Public: DataTable Alumni listing
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
Route::get('/alumni/data', [AlumniController::class, 'data'])->name('alumni.data');
