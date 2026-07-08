@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Tambah PCM</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('pcms.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama PCM</label>
                    <input type="text" name="nama_pcm" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pcms.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
