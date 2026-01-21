<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect('/admin/dashboard'),
        'dosen' => redirect('/dosen/dashboard'),
        default => redirect('/mahasiswa/dashboard'),
    };
})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {

    Route::middleware('role:admin')->get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::middleware('role:dosen')->get('/dosen/dashboard', function () {
        return view('dosen.dashboard');
    });

    Route::middleware('role:mahasiswa')->get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard');
    });

});


use App\Models\Jadwal;

Route::get('/calendar/events', function () {
    return Jadwal::where('is_available', true)
        ->get()
        ->map(fn ($j) => [
            'id' => (string) $j->id,
            'title' => 'Available',
            'start' => $j->tanggal.'T'.$j->jam_mulai,
            'end' => $j->tanggal.'T'.$j->jam_selesai,
        ]);
})->middleware('auth');


require __DIR__.'/auth.php';
