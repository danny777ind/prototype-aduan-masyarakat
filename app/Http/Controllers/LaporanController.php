<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
            'kategori' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required',
        ]);

        DB::table('laporan')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'status' => 'Draft',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/dashboard')->with('success', 'Laporan berhasil disimpan di Draft!');
    }

    public function ajukan($id)
    {
        DB::table('laporan')->where('id', $id)->update(['status' => 'Menunggu']);

        return redirect('/dashboard')->with('success', 'Laporan berhasil diajukan!');
    }

    public function hapus($id)
    {
        DB::table('laporan')->where('id', $id)->delete();

        return redirect('/dashboard')->with('success', 'Laporan berhasil dihapus.');
    }
}