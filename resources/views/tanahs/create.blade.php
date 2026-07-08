@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Tambah Data Tanah</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tanahs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih PCM</label>
                        <select name="pcm_id" class="form-select" required>
                            @if(count($pcms) > 1)
                                <option value="">-- Pilih PCM --</option>
                            @endif
                            @foreach($pcms as $pcm)
                                <option value="{{ $pcm->id }}">{{ $pcm->nama_pcm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi Tanah</label>
                        <input type="text" name="lokasi_tanah" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Luas M2</label>
                        <input type="number" name="luas_m2" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Tanah</label>
                        <select name="status_tanah" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            @foreach($status_tanahs as $status)
                                <option value="{{ $status->nama }}">{{ $status->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Atas Nama</label>
                        <input type="text" name="atas_nama" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Tanah</label>
                        <select name="jenis_tanah" class="form-select">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis_tanahs as $jenis)
                                <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penggunaan</label>
                        <input type="text" name="penggunaan" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pengelola</label>
                        <input type="text" name="pengelola" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Arsip Asli</label>
                        <input type="text" name="tempat_arsip_asli" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Upload Berkas Pendukung</label>
                        <input type="file" name="berkas_pendukung" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Berkas</label>
                        <select name="status_berkas" class="form-select">
                            <option value="">-- Pilih Status Berkas --</option>
                            <option value="asli">Asli</option>
                            <option value="foto copy">Foto Copy</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('tanahs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
