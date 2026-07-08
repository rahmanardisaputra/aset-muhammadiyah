@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Edit Jenis Tanah</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('jenis_tanahs.update', $jenis_tanah->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Jenis</label>
                    <input type="text" name="nama" class="form-control" value="{{ $jenis_tanah->nama }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('jenis_tanahs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
