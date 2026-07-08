@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Edit Data Tanah</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tanahs.update', $tanah->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih PCM</label>
                        <select name="pcm_id" class="form-select" required>
                            <option value="">-- Pilih PCM --</option>
                            @foreach($pcms as $pcm)
                                <option value="{{ $pcm->id }}" {{ $tanah->pcm_id == $pcm->id ? 'selected' : '' }}>{{ $pcm->nama_pcm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi Tanah</label>
                        <input type="text" name="lokasi_tanah" class="form-control" value="{{ $tanah->lokasi_tanah }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Luas M2</label>
                        <input type="number" name="luas_m2" class="form-control" value="{{ $tanah->luas_m2 }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Tanah</label>
                        <select name="status_tanah" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            @foreach($status_tanahs as $status)
                                <option value="{{ $status->nama }}" {{ $tanah->status_tanah == $status->nama ? 'selected' : '' }}>{{ $status->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Atas Nama</label>
                        <input type="text" name="atas_nama" class="form-control" value="{{ $tanah->atas_nama }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Tanah</label>
                        <select name="jenis_tanah" class="form-select">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis_tanahs as $jenis)
                                <option value="{{ $jenis->nama }}" {{ $tanah->jenis_tanah == $jenis->nama ? 'selected' : '' }}>{{ $jenis->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penggunaan</label>
                        <input type="text" name="penggunaan" class="form-control" value="{{ $tanah->penggunaan }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pengelola</label>
                        <input type="text" name="pengelola" class="form-control" value="{{ $tanah->pengelola }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Arsip Asli</label>
                        <input type="text" name="tempat_arsip_asli" class="form-control" value="{{ $tanah->tempat_arsip_asli }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Upload Berkas Pendukung Baru</label>
                        <input type="file" name="berkas_pendukung" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if($tanah->berkas_pendukung)
                            <small class="text-success mt-1 d-block"><a href="{{ asset('storage/' . $tanah->berkas_pendukung) }}" target="_blank">Lihat Berkas Saat Ini</a></small>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Berkas</label>
                        <select name="status_berkas" class="form-select">
                            <option value="">-- Pilih Status Berkas --</option>
                            <option value="asli" {{ $tanah->status_berkas == 'asli' ? 'selected' : '' }}>Asli</option>
                            <option value="foto copy" {{ $tanah->status_berkas == 'foto copy' ? 'selected' : '' }}>Foto Copy</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('tanahs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
