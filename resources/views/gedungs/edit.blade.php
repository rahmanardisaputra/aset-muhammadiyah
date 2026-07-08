@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Edit Data Gedung</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('gedungs.update', $gedung->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih PCM</label>
                        <select name="pcm_id" class="form-select" required>
                            <option value="">-- Pilih PCM --</option>
                            @foreach($pcms as $pcm)
                                <option value="{{ $pcm->id }}" {{ $gedung->pcm_id == $pcm->id ? 'selected' : '' }}>{{ $pcm->nama_pcm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Gedung</label>
                        <input type="text" name="nama_gedung" class="form-control" value="{{ $gedung->nama_gedung }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi Gedung</label>
                        <input type="text" name="lokasi_gedung" class="form-control" value="{{ $gedung->lokasi_gedung }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Luas M2</label>
                        <input type="number" name="luas_m2" class="form-control" value="{{ $gedung->luas_m2 }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Dibangun</label>
                        <input type="number" name="tahun_dibangun" class="form-control" min="1900" max="{{ date('Y') }}" value="{{ $gedung->tahun_dibangun }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <input type="text" name="kondisi" class="form-control" value="{{ $gedung->kondisi }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penggunaan</label>
                        <input type="text" name="penggunaan" class="form-control" value="{{ $gedung->penggunaan }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pengelola</label>
                        <input type="text" name="pengelola" class="form-control" value="{{ $gedung->pengelola }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Upload Berkas Pendukung Baru</label>
                        <input type="file" name="berkas_pendukung" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if($gedung->berkas_pendukung)
                            <small class="text-success mt-1 d-block"><a href="{{ asset('storage/' . $gedung->berkas_pendukung) }}" target="_blank">Lihat Berkas Saat Ini</a></small>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Berkas</label>
                        <select name="status_berkas" class="form-select">
                            <option value="">-- Pilih Status Berkas --</option>
                            <option value="asli" {{ $gedung->status_berkas == 'asli' ? 'selected' : '' }}>Asli</option>
                            <option value="foto copy" {{ $gedung->status_berkas == 'foto copy' ? 'selected' : '' }}>Foto Copy</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('gedungs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
