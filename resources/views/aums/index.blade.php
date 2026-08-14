@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data AUM</h5>
            <a href="{{ route('aums.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama AUM</th>
                        <th>Naungan PCM</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aums as $index => $aum)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $aum->nama_aum }}</td>
                        <td>{{ $aum->pcm->nama_pcm ?? '-' }}</td>
                        <td>{{ $aum->keterangan }}</td>
                        <td>
                            <a href="{{ route('aums.edit', $aum->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('aums.destroy', $aum->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Data belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
