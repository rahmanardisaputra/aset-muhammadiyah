@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-sitemap me-2"></i> Pilih Naungan PCM</h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <p class="text-muted">Selamat datang! Akun Amal Usaha Anda saat ini belum terhubung dengan PCM manapun. Silakan pilih PCM yang menaungi instansi Anda sebelum dapat menggunakan sistem.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('aum.store-pcm') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="pcm_id" class="form-label fw-bold">Daftar Pimpinan Cabang Muhammadiyah (PCM)</label>
                            <select name="pcm_id" id="pcm_id" class="form-select form-select-lg" required>
                                <option value="">-- Pilih PCM --</option>
                                @foreach($pcms as $pcm)
                                    <option value="{{ $pcm->id }}">{{ $pcm->nama_pcm }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">Simpan & Lanjutkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
