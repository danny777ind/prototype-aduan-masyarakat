<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function indexAdmin()
    {
        $reports = Laporan::whereNotIn('status', ['Diproses', 'Selesai', 'Draft'])->get();
        return view('admin.dashboard.report.index', compact('reports'));
    }
    public function indexAdminProses()
    {
        $reports = Laporan::whereIn('status', ['Diproses', 'Selesai'])->get();
        return view('admin.dashboard.report.proses', compact('reports'));
    }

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
        if ($request->action == 'draft') {
            $status = 'Draft';
        } else {
            $status = 'Menunggu';
        }

        DB::table('laporan')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'created_at' => now(),
            'updated_at' => now(),
             'status' => $status,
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

    public function accept($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => 'Diproses']);

        return back()->with('success', 'Laporan berhasil Diproses.');
    }
    public function finish($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => 'Selesai']);

        return back()->with('success', 'Laporan berhasil Diseelsaikan.');
    }

    public function reject($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => 'Ditolak']);

        return back()->with('success', 'Laporan ditolak.');
    }

}
