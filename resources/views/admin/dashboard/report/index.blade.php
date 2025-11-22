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
                        {{-- <a href="{{ route('admin.laporan.show', $item->id) }}">
                        </a> --}}
                    </td>

                    <td>{{ $item->nama_lengkap }}</td>

                    <td>
                        @if ($item->status != 'Ditolak')
                            <form action="{{ route('admin.report.accept', $item->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button class="btn-green" onclick="return confirm('Terima laporan ini?')">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.report.reject', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button class="@if ($item->status == 'Ditolak') btn-reddark2 @else btn-red2 @endif "
                                onclick="return confirm('Tolak laporan ini?')"
                                @if ($item->status == 'Ditolak') disabled @endif>
                                <i class="fa-solid fa-x"></i>
                            </button>
                        </form>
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
