@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Edit AUM</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('aums.update', $aum->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama AUM</label>
                    <input type="text" name="nama_aum" class="form-control" value="{{ $aum->nama_aum }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Naungan PCM</label>
                    <select name="pcm_id" class="form-select" required>
                        <option value="">-- Pilih PCM --</option>
                        @foreach($pcms as $pcm)
                            <option value="{{ $pcm->id }}" {{ $aum->pcm_id == $pcm->id ? 'selected' : '' }}>{{ $pcm->nama_pcm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ $aum->keterangan }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('aums.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
