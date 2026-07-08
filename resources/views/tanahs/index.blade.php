@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Tanah</h5>
            @if(auth()->user()->role == 'admin_pcm')
            <a href="{{ route('tanahs.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
            @endif
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>PCM</th>
                            <th>Lokasi Tanah</th>
                            <th>Luas M2</th>
                            <th>Status Tanah</th>
                            <th>Atas Nama</th>
                            <th>Jenis Tanah</th>
                            <th>Penggunaan</th>
                            <th>Pengelola</th>
                            <th>Arsip Asli</th>
                            <th>Berkas Pendukung</th>
                            <th>Status Berkas</th>
                            @if(auth()->user()->role == 'admin_pcm')
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tanahs as $index => $tanah)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $tanah->pcm->nama_pcm ?? '-' }}</td>
                            <td>{{ $tanah->lokasi_tanah }}</td>
                            <td>{{ number_format($tanah->luas_m2, 0, ',', '.') }}</td>
                            <td>{{ $tanah->status_tanah }}</td>
                            <td>{{ $tanah->atas_nama }}</td>
                            <td>{{ $tanah->jenis_tanah }}</td>
                            <td>{{ $tanah->penggunaan }}</td>
                            <td>{{ $tanah->pengelola }}</td>
                            <td>{{ $tanah->tempat_arsip_asli }}</td>
                            <td>
                                @if($tanah->berkas_pendukung)
                                    <a href="{{ asset('storage/' . $tanah->berkas_pendukung) }}" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Lihat</a>
                                @else
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($tanah->status_berkas)
                                    <span class="badge {{ $tanah->status_berkas == 'asli' ? 'bg-success' : 'bg-warning' }}">{{ ucwords($tanah->status_berkas) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            @if(auth()->user()->role == 'admin_pcm')
                            <td>
                                <a href="{{ route('tanahs.edit', $tanah->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('tanahs.destroy', $tanah->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="13" class="text-center">Data belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
