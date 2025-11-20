<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    $email = Auth::user()->email;

    $drafts = DB::table('laporan')->where('email', $email)->where('status', 'Draft')->get();
    $pengajuans = DB::table('laporan')->where('email', $email)->whereIn('status', ['Menunggu', 'Ditolak'])->get();
    $proses = DB::table('laporan')->where('email', $email)->whereIn('status', ['Diproses', 'Ditangani'])->get();
    $riwayats = DB::table('laporan')->where('email', $email)->where('status', 'Selesai')->get();

    return view('dashboard', compact('drafts', 'pengajuans', 'proses', 'riwayats'));
})->name('dashboard');

Route::get('/login', function () {
    if (Auth::check()) { return redirect('/dashboard'); }
    return view('login');
})->name('login');


Route::post('/auth/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard'); 
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

Route::get('/daftar', function () {
    return view('daftar');
});
Route::post('/daftar', [RegisterController::class, 'store']);

Route::get('/laporan', function () {
    return view('laporan');
});
Route::post('/laporan', [LaporanController::class, 'store']);

Route::post('/laporan/{id}/ajukan', [LaporanController::class, 'ajukan']);

Route::post('/laporan/{id}/hapus', [LaporanController::class, 'hapus']);