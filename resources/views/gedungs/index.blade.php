@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Gedung</h5>
            @if(in_array(auth()->user()->role, ['admin_pcm', 'aum']))
            <a href="{{ route('gedungs.create') }}" class="btn btn-primary btn-sm">Tambah Data</a>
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
                            <th>Nama Gedung</th>
                            <th>Lokasi Gedung</th>
                            <th>Luas M2</th>
                            <th>Tahun Dibangun</th>
                            <th>Kondisi</th>
                            <th>Penggunaan</th>
                            <th>Pengelola</th>
                            <th>Berkas Pendukung</th>
                            <th>Status Berkas</th>
                            <th>Sumber Input</th>
                            <th>Status Validasi</th>
                            @if(in_array(auth()->user()->role, ['admin_pusat', 'admin_pcm', 'aum']))
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gedungs as $index => $gedung)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $gedung->pcm->nama_pcm ?? '-' }}</td>
                            <td>{{ $gedung->nama_gedung }}</td>
                            <td>{{ $gedung->lokasi_gedung }}</td>
                            <td>{{ number_format($gedung->luas_m2, 0, ',', '.') }}</td>
                            <td>{{ $gedung->tahun_dibangun }}</td>
                            <td>{{ $gedung->kondisi }}</td>
                            <td>{{ $gedung->penggunaan }}</td>
                            <td>{{ $gedung->pengelola }}</td>
                            <td>
                                @if($gedung->berkas_pendukung)
                                    <a href="{{ asset('storage/' . $gedung->berkas_pendukung) }}" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Lihat</a>
                                @else
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($gedung->status_berkas)
                                    <span class="badge {{ $gedung->status_berkas == 'asli' ? 'bg-success' : 'bg-warning' }}">{{ ucwords($gedung->status_berkas) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $gedung->sumber_input == 'AUM' ? 'bg-info' : 'bg-secondary' }}">
                                    {{ $gedung->sumber_input ?? 'PCM' }}
                                </span>
                            </td>
                            <td>
                                @if($gedung->is_valid)
                                    <span class="badge bg-success">Valid</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Valid</span>
                                @endif
                            </td>
                            @if(in_array(auth()->user()->role, ['admin_pusat', 'admin_pcm', 'aum']))
                            <td>
                                @if(auth()->user()->role == 'admin_pusat' && !$gedung->is_valid)
                                <form action="{{ route('gedungs.validate', $gedung->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Validasi data ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Validasi</button>
                                </form>
                                @endif
                                
                                @if(auth()->user()->role == 'admin_pcm' || (auth()->user()->role == 'aum' && $gedung->sumber_input == 'AUM'))
                                <a href="{{ route('gedungs.edit', $gedung->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('gedungs.destroy', $gedung->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="14" class="text-center">Data belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
