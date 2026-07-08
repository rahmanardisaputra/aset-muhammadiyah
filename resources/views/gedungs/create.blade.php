@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Tambah Data Gedung</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('gedungs.store') }}" method="POST" enctype="multipart/form-data">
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
                        <label class="form-label">Nama Gedung</label>
                        <input type="text" name="nama_gedung" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi Gedung</label>
                        <input type="text" name="lokasi_gedung" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Luas M2</label>
                        <input type="number" name="luas_m2" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Dibangun</label>
                        <input type="number" name="tahun_dibangun" class="form-control" min="1900" max="{{ date('Y') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <input type="text" name="kondisi" class="form-control">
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
                <a href="{{ route('gedungs.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
