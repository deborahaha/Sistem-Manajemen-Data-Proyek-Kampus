@extends('layout.app')

@section('title','Tambah Dosen')
@section('page_title','Tambah Dosen')
@section('page_subtitle','Isi form di bawah untuk menambahkan dosen baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-person-plus me-1"></i>
                        Form Tambah Dosen
                    </h5>

                    <form class="row g-3" method="POST" action="{{ route('dosen.store') }}">
                        @csrf

                        <div class="col-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                   value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Dr. Ahmad Fulan, S.T., M.T.">
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="text" name="nip"
                                   value="{{ old('nip') }}"
                                   class="form-control @error('nip') is-invalid @enderror"
                                   placeholder="Masukkan NIP">
                            @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@kampus.ac.id">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bidang Keahlian</label>
                            <input type="text" name="bidang_keahlian"
                                   value="{{ old('bidang_keahlian') }}"
                                   class="form-control @error('bidang_keahlian') is-invalid @enderror"
                                   placeholder="Contoh: Jaringan Komputer, Data Mining">
                            @error('bidang_keahlian')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-between mt-3">
                            <a href="{{ route('dosen.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan Dosen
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
