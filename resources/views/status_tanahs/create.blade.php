@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Tambah Status Tanah</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('status_tanahs.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Status</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('status_tanahs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
