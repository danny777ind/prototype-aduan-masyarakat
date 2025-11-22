<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LaporanController;
use App\Models\User;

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


Route::middleware('guest.admin')->group(function () {
    Route::get('/login/admin', function () {
        return view('admin.auth.login');
    })->name('admin.login');

    Route::post('/login/admin', function (Request $request) {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials['role'] = 'admin';

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.report');
        }

        dd($credentials);


        return back()->withErrors([
            'email' => 'Email atau Password salah, atau anda bukan admin.',
        ]);
    })->name('admin.login.store');
});


Route::middleware(['admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::prefix('report')->name('report.')->group(function () {
            Route::get('/', [LaporanController::class, 'indexAdmin'])->name('index');        // report.index
            Route::get('/proses', [LaporanController::class, 'indexAdminProses'])->name('index-proses');        // report.index
            Route::patch('/{id}/accept', [LaporanController::class, 'accept'])->name('accept');       // report.accept
            Route::patch('/{id}/reject', [LaporanController::class, 'reject'])->name('reject');       // report.reject
            Route::patch('/{id}/finish', [LaporanController::class, 'finish'])->name('finish');       // report.reject
        });

        Route::get('manage-users', function () {
            $users = User::all();
            return view('admin.dashboard.report.manage-user', compact('users'));
        })->name('manage-users');
        Route::delete('user/{id}', function ($id) {
            User::findOrFail($id)->delete();
            return back()->with('success', 'User deleted.');
        })->name('user-delete');

});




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
