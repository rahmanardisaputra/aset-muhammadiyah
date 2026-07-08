@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Jenis Tanah</h5>
            <a href="{{ route('jenis_tanahs.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Jenis</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jenis_tanahs as $index => $jenis)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $jenis->nama }}</td>
                            <td>
                                <a href="{{ route('jenis_tanahs.edit', $jenis->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('jenis_tanahs.destroy', $jenis->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Data belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
