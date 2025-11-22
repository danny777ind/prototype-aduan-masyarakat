@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
    <h2>Daftar Laporan</h2>

    <table>
        <thead>
            <tr style="text-align: left">
                <th>No</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Detail</th>
                <th>Pelapor</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($reports as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->judul }}</td>

                    <td>
                        <i class="fa-regular fa-envelope"></i>
                    </td>

                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->status }}</td>

                    <td>
                        @if ($item->status != 'Selesai')
                            <form action="{{ route('admin.report.finish', $item->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button class="btn-green" onclick="return confirm('Selesaikan laporan ini?')">
                                    <i class="fa-solid fa-flag"></i>
                                </button>
                            </form>
                        @endif

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
