@extends('layout.app')

@section('title', 'Tambah ToDo')

@section('content')
<h2 class="mb-4 text-center">Tambah ToDo Baru</h2>

<form action="{{ route('todo.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Judul ToDo</label>
        <input type="text" name="title" class="form-control" placeholder="Contoh: Belajar Laravel" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Keterangan</label>
        <textarea name="description" rows="4" class="form-control" placeholder="Deskripsi kegiatan..." required></textarea>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_done" class="form-check-input" id="is_done">
        <label class="form-check-label" for="is_done">Tandai sebagai selesai</label>
    </div>

    <button type="submit" class="btn btn-success w-100">Simpan</button>
</form>
@endsection
