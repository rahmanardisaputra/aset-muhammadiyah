@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Dashboard</h4>
            <p class="text-secondary mb-0" style="font-size: 0.9rem;">Ringkasan Data Aset Muhammadiyah</p>
        </div>
        <div>
            <span class="text-secondary" style="font-size: 0.9rem;">
                <i class="fas fa-calendar-alt me-1"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-secondary fw-semibold mb-2" style="font-size: 0.85rem;">
                            <i class="fas fa-sitemap rounded bg-light p-2 text-success me-1"></i> Total PCM
                        </div>
                        <h2 class="fw-bold mb-0">{{ $totalPcm }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-secondary fw-semibold mb-2" style="font-size: 0.85rem;">
                            <i class="fas fa-map rounded bg-light p-2 text-success me-1"></i> Total Aset Tanah
                        </div>
                        <h2 class="fw-bold mb-0">{{ $totalTanah }} <span style="font-size: 1rem; color: #999;">Bidang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-secondary fw-semibold mb-2" style="font-size: 0.85rem;">
                            <i class="fas fa-building rounded bg-light p-2 text-success me-1"></i> Total Aset Gedung
                        </div>
                        <h2 class="fw-bold mb-0">{{ $totalGedung }} <span style="font-size: 1rem; color: #999;">Unit</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-chart-area fs-3 text-success"></i>
                    </div>
                    <div>
                        <div class="text-secondary fw-semibold mb-1" style="font-size: 0.85rem;">Total Luas Tanah Keseluruhan</div>
                        <h4 class="fw-bold mb-0">{{ number_format($luasTanah, 0, ',', '.') }} m<sup>2</sup></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-chart-bar fs-3 text-success"></i>
                    </div>
                    <div>
                        <div class="text-secondary fw-semibold mb-1" style="font-size: 0.85rem;">Total Luas Bangunan Keseluruhan</div>
                        <h4 class="fw-bold mb-0">{{ number_format($luasGedung, 0, ',', '.') }} m<sup>2</sup></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pb-0 pt-4">
                    <h5 class="fw-bold mb-0" style="font-size: 1.1rem;">Aset Tanah Terbaru</h5>
                    <a href="{{ route('tanahs.index') }}" class="btn btn-sm btn-outline-success border-0 fw-semibold">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>PCM</th>
                                    <th>Lokasi</th>
                                    <th>Luas (m2)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTanah as $tanah)
                                <tr>
                                    <td class="fw-semibold">{{ $tanah->pcm->nama_pcm ?? '-' }}</td>
                                    <td>{{ $tanah->lokasi_tanah }}</td>
                                    <td>{{ number_format($tanah->luas_m2, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill border border-success-subtle">
                                            {{ $tanah->status_tanah }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">Belum ada data tanah yang dicatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
