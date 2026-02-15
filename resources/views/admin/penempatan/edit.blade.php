@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/penempatan/create.css') }}">
@endpush

@section('content')
<div class="container">
    <h4>Edit Penempatan PKL</h4>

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

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.penempatan.update', $penempatan->id) }}" method="POST" id="editForm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Siswa</label>
            <select name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswa as $s)
                    <option value="{{ $s->id }}" 
                        {{ (old('siswa_id', $penempatan->siswa_id) == $s->id) ? 'selected' : '' }}>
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
                    <option value="{{ $t->id }}" 
                        {{ (old('tempat_pkl_id', $penempatan->tempat_pkl_id) == $t->id) ? 'selected' : '' }}>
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
                    <option value="{{ $g->id }}" 
                        {{ (old('guru_id', $penempatan->guru_id) == $g->id) ? 'selected' : '' }}>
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
            <input type="date" 
                   name="tanggal_mulai" 
                   class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                   value="{{ old('tanggal_mulai', $penempatan->tanggal_mulai) }}" 
                   required>
            @error('tanggal_mulai')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" 
                   name="tanggal_selesai" 
                   class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                   value="{{ old('tanggal_selesai', $penempatan->tanggal_selesai) }}" 
                   required>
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
                <option value="menunggu" {{ old('status', $penempatan->status) == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="aktif" {{ old('status', $penempatan->status) == 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="selesai" {{ old('status', $penempatan->status) == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
                </option>
                <option value="batal" {{ old('status', $penempatan->status) == 'batal' ? 'selected' : '' }}>
                    Batal
                </option>
            </select>
            @error('status')
                <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Hidden field untuk track changes -->
        <input type="hidden" id="originalData" value="{{ json_encode([
            'siswa_id' => $penempatan->siswa_id,
            'tempat_pkl_id' => $penempatan->tempat_pkl_id,
            'guru_id' => $penempatan->guru_id,
            'tanggal_mulai' => $penempatan->tanggal_mulai,
            'tanggal_selesai' => $penempatan->tanggal_selesai,
            'status' => $penempatan->status
        ]) }}">

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('admin.penempatan.index') }}" class="btn btn-secondary" id="btnKembali">Kembali</a>
        <button type="button" class="btn btn-reset" id="btnReset">
            <i class="fas fa-undo"></i> Reset
        </button>
    </form>

    <!-- Info Box untuk Edit History -->
    <div class="edit-info-box">
        <div class="edit-info-item">
            <i class="fas fa-calendar-plus"></i>
            <div>
                <small>Dibuat</small>
                <strong>{{ \Carbon\Carbon::parse($penempatan->created_at)->format('d M Y, H:i') }}</strong>
            </div>
        </div>
        @if($penempatan->updated_at && $penempatan->updated_at != $penempatan->created_at)
        <div class="edit-info-item">
            <i class="fas fa-calendar-check"></i>
            <div>
                <small>Terakhir Diubah</small>
                <strong>{{ \Carbon\Carbon::parse($penempatan->updated_at)->diffForHumans() }}</strong>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/penempatan/edit.js') }}"></script>
@endpush