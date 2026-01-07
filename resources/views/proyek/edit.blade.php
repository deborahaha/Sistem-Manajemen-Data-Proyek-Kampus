@extends('layout.app')

@section('title','Edit Proyek')
@section('page_title','Edit Proyek')
@section('page_subtitle','Perbarui data proyek yang sudah ada')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-pencil-square me-1"></i>
                        Form Edit Proyek
                    </h5>

                    <form class="row g-3" method="POST" action="{{ route('proyek.update', $proyek) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="col-12">
                            <label class="form-label">Judul Proyek</label>
                            <input type="text" name="judul"
                                   value="{{ old('judul', $proyek->judul ?? $proyek->judul) }}"
                                   class="form-control @error('judul') is-invalid @enderror">
                            @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                            @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Dokumen Proyek (Opsional)</label>

                            {{-- Input upload --}}
                            <input type="file" name="dokumen"
                                  class="form-control @error('dokumen') is-invalid @enderror"
                                  accept=".pdf,.doc,.docx">

                            @error('dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            {{-- Tampilkan dokumen lama jika ada --}}
                            @if($proyek->dokumen)
                                <div class="mt-2">
                                    <small class="text-muted">Dokumen saat ini:</small><br>
                                    <a href="{{ asset('storage/' . $proyek->dokumen) }}" target="_blank" class="btn btn-sm btn-secondary mt-1">
                                        <i class="bi bi-file-earmark-text"></i> Lihat Dokumen
                                    </a>
                                </div>
                            @endif

                            <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengganti dokumen.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mahasiswa</label>
                            <select name="mahasiswa_id"
                                    class="form-select @error('mahasiswa_id') is-invalid @enderror">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswa as $m)
                                    <option value="{{ $m->id }}"
                                        {{ old('mahasiswa_id', $proyek->mahasiswa_id) == $m->id ? 'selected' : '' }}>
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
                                        {{ old('dosen_id', $proyek->dosen_id) == $d->id ? 'selected' : '' }}>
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
                                   value="{{ old('tanggal_mulai', $proyek->tanggal_mulai) }}"
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror">
                            @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai"
                                   value="{{ old('tanggal_selesai', $proyek->tanggal_selesai) }}"
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror">
                            @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            @php $st = old('status', $proyek->status ?? 'belum_dimulai'); @endphp
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                <option value="belum_dimulai" {{ $st == 'belum_dimulai' ? 'selected' : '' }}>Belum Dimulai</option>
                                <option value="berjalan" {{ $st == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                <option value="selesai" {{ $st == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-between mt-3">
                            <a href="{{ route('proyek.index') }}" class="btn btn-light border">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Proyek
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light small text-muted">
                    Periksa kembali perubahan sebelum disimpan.
                </div>
            </div>
        </div>
    </div>
@endsection
