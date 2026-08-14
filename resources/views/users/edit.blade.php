@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Edit Pengguna</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ old('role', $user->role) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3" id="pcm-container" style="{{ old('role', $user->role) == 'admin_pcm' ? 'display:block;' : 'display:none;' }}">
                    <label class="form-label">Naungan PCM (Wajib untuk Admin PCM)</label>
                    <select name="pcm_id" id="pcm_id" class="form-select">
                        <option value="">-- Pilih PCM --</option>
                        @foreach($pcms as $pcm)
                            <option value="{{ $pcm->id }}" {{ old('pcm_id', $user->pcm_id) == $pcm->id ? 'selected' : '' }}>{{ $pcm->nama_pcm }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3" id="aum-container" style="{{ old('role', $user->role) == 'aum' ? 'display:block;' : 'display:none;' }}">
                    <label class="form-label">Amal Usaha Muhammadiyah (Wajib untuk AUM)</label>
                    <select name="aum_id" id="aum_id" class="form-select">
                        <option value="">-- Pilih AUM --</option>
                        @foreach($aums as $aum)
                            <option value="{{ $aum->id }}" {{ old('aum_id', $user->aum_id) == $aum->id ? 'selected' : '' }}>{{ $aum->nama_aum }}</option>
                        @endforeach
                    </select>
                </div>

                <hr class="my-4">
                <h6>Ganti Password (Kosongkan jika tidak ingin mengubah)</h6>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        var pcmContainer = document.getElementById('pcm-container');
        var aumContainer = document.getElementById('aum-container');
        
        if (this.value === 'admin_pcm') {
            pcmContainer.style.display = 'block';
            aumContainer.style.display = 'none';
        } else if (this.value === 'aum') {
            pcmContainer.style.display = 'none';
            aumContainer.style.display = 'block';
        } else {
            pcmContainer.style.display = 'none';
            aumContainer.style.display = 'none';
        }
    });
    // Trigger on load
    window.onload = function() {
        var role = document.getElementById('role').value;
        if (role === 'admin_pcm') {
            document.getElementById('pcm-container').style.display = 'block';
        } else if (role === 'aum') {
            document.getElementById('aum-container').style.display = 'block';
        }
    };
</script>
@endsection
