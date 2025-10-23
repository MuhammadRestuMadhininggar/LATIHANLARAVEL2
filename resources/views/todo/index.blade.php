@extends('layout.app')

@section('title', 'Daftar ToDo')

@section('content')
<h2 class="mb-4 text-center">Daftar ToDo</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('todo.create') }}" class="btn btn-primary mb-3">+ Tambah ToDo Baru</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Tanggal Selesai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($todos as $todo)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $todo->title }}</td>
                <td>{{ $todo->description }}</td>
                <td>
                    @if ($todo->is_done)
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-warning">Belum</span>
                    @endif
                </td>
                <td>{{ $todo->completed_at ?? '-' }}</td>
                <td>
                    @if (!$todo->is_done)
                        <a href="{{ route('todo.done', $todo->id) }}" class="btn btn-success btn-sm">✔ Selesai</a>
                    @endif
                    <a href="{{ route('todo.delete', $todo->id) }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus?')">🗑 Hapus</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada ToDo</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
