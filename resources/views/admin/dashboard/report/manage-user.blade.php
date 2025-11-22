@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
    <h2>Daftar Laporan</h2>

    <table>
        <thead>
            <tr style="text-align: left">
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->role }}</td>
                    <td>
                        <form action="{{ route('admin.user-delete', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-red2" onclick="return confirm('Yakin Hapus users?')">
                                <i class="fa-solid fa-trash"></i>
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
