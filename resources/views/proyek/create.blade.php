@extends('layout.app')

@section('title','Tambah Proyek')
@section('page_title','Tambah Proyek')
@section('page_subtitle','Isi form di bawah untuk menambahkan proyek baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-kanban-plus me-1"></i>
                        Form Tambah Proyek
                    </h5>

                    {{-- FORM SATU-SATUNYA --}}
                    <form class="row g-3" method="POST" action="{{ route('proyek.store') }}" enctype="multipart/form-data">
                        @csrf


                        <div class="col-12">
                            <label class="form-label">Judul Proyek</label>
                            <input type="text" name="judul"
                                   value="{{ old('judul') }}"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   placeholder="Contoh: Sistem Informasi Manajemen Proyek Kampus">
                            @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Tuliskan gambaran singkat proyek...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Dokumen Proyek (Opsional)</label>
                            <input type="file" name="dokumen"
                                  class="form-control @error('dokumen') is-invalid @enderror"
                                  accept=".pdf,.doc,.docx">
                            @error('dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: PDF, DOC, atau DOCX. Maks 2 MB.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mahasiswa</label>
                            <select name="mahasiswa_id"
                                    class="form-select @error('mahasiswa_id') is-invalid @enderror">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswa as $m)
                                    <option value="{{ $m->id }}"
                                        {{ old('mahasiswa_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama }} ({{ $m->npm ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('mahasiswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai"
                                   value="{{ old('tanggal_mulai') }}"
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror">
                            @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai"
                                   value="{{ old('tanggal_selesai') }}"
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror">
                            @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            @php $st = old('status','draft'); @endphp>
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                <option value="draft" {{ $st == 'draft' ? 'selected' : '' }}>Draft / Belum Dimulai</option>
                                <option value="berjalan" {{ $st == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                <option value="selesai" {{ $st == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TOMBOL ADA DI DALAM FORM INI --}}
                        <div class="col-12 d-flex justify-content-between mt-3">
                            <a href="{{ route('proyek.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan Proyek
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light small text-muted">
                    Pastikan data proyek sudah sesuai dengan kesepakatan pembimbing.
                </div>
            </div>
        </div>
    </div>
@endsection
