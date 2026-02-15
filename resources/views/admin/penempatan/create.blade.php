@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/penempatan/create.css') }}">
@endpush

@section('content')
<div class="container">
    <h4>Tambah Penempatan PKL</h4>

    @if ($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Terdapat kesalahan input:</strong>
                <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.penempatan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Siswa</label>
            <select name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswa as $s)
                    <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }} - {{ $s->nisn ?? '' }}
                    </option>
                @endforeach
            </select>
            @error('siswa_id')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tempat PKL</label>
            <select name="tempat_pkl_id" class="form-control @error('tempat_pkl_id') is-invalid @enderror" required>
                <option value="">-- Pilih Tempat PKL --</option>
                @foreach($tempat as $t)
                    <option value="{{ $t->id }}" {{ old('tempat_pkl_id') == $t->id ? 'selected' : '' }}>
                        {{ $t->nama_tempat }}
                    </option>
                @endforeach
            </select>
            @error('tempat_pkl_id')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Pembimbing Lapangan</label>
            <select name="guru_id" class="form-control @error('guru_id') is-invalid @enderror" required>
                <option value="">-- Pilih Pembimbing --</option>
                @foreach($guru as $g)
                    <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                        {{ $g->nama }} - {{ $g->nip ?? '' }}
                    </option>
                @endforeach
            </select>
            @error('guru_id')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                   value="{{ old('tanggal_mulai') }}" required>
            @error('tanggal_mulai')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                   value="{{ old('tanggal_selesai') }}" required>
            @error('tanggal_selesai')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                <option value="">-- Pilih Status --</option>
                <option value="menunggu" {{ old('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
            @error('status')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.penempatan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/penempatan/create.js') }}"></script>
@endpush