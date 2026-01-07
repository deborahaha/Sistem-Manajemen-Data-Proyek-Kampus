@extends('layout.app')

@section('title','Tambah Mahasiswa')
@section('page_title','Tambah Mahasiswa')
@section('page_subtitle','Isi form di bawah untuk menambahkan mahasiswa baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-person-plus me-1"></i>
                        Form Tambah Mahasiswa
                    </h5>

                    <form class="row g-3" method="POST"
                          action="{{ route('mahasiswa.store') }}"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="col-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                   value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Dimas Galih Giovan">
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">NPM</label>
                            <input type="text" name="npm"
                                   value="{{ old('npm') }}"
                                   class="form-control @error('npm') is-invalid @enderror"
                                   placeholder="Masukkan NPM">
                            @error('npm')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@mahasiswa.ac.id">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/*">
                            @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: jpg, jpeg, png. Maks 1 MB.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Dosen Pembimbing</label>
                            <select name="dosen_id"
                                    class="form-select @error('dosen_id') is-invalid @enderror">
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosen as $d)
                                    <option value="{{ $d->id }}"
                                        {{ old('dosen_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dosen_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-between mt-3">
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan Mahasiswa
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light small text-muted">
                    Pastikan data sudah benar sebelum menyimpan.
                </div>
            </div>
        </div>
    </div>
@endsection
