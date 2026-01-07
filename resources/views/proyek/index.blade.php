@extends('layout.app')

@section('title','Data Proyek')
@section('page_title','Data Proyek')
@section('page_subtitle','Kelola proyek tugas akhir / kerja praktik mahasiswa')

@section('content')

    {{-- HEADER KARTU --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between gap-3 align-items-center">
            <div>
                <h5 class="card-title mb-1">Daftar Proyek</h5>
                <p class="text-muted mb-0">
                    Menampilkan {{ $items->count() }} dari total {{ $items->total() }} proyek.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('proyek.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-kanban-plus"></i> Proyek Baru
                </a>
            </div>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Judul</th>
                    <th>Mahasiswa</th>
                    <th>Dosen</th>
                    <th>Status</th>
                    <th>Periode</th>
                    <th>Dokumen</th>
                    <th style="width:150px;" class="text-center">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($items as $p)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}
                        </td>

                        {{-- Judul --}}
                        <td>
                            <div class="fw-semibold">{{ $p->judul }}</div>
                            @if($p->deskripsi)
                                <small class="text-muted">
                                    {{ Str::limit($p->deskripsi, 60) }}
                                </small>
                            @endif
                        </td>

                        {{-- Mahasiswa --}}
                        <td>
                            @if($p->mahasiswa)
                                <div class="fw-semibold">{{ $p->mahasiswa->nama }}</div>
                                <small class="text-muted">NPM: {{ $p->mahasiswa->npm }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Dosen --}}
                        <td>
                            @if($p->dosen)
                                <span class="badge rounded-pill text-bg-primary">
                                    {{ $p->dosen->nama }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($p->status === 'selesai')
                                <span class="badge text-bg-success">Selesai</span>
                            @elseif($p->status === 'berjalan')
                                <span class="badge text-bg-warning text-dark">Berjalan</span>
                            @else
                                <span class="badge text-bg-secondary">Draft</span>
                            @endif
                        </td>

                        {{-- Periode --}}
                        <td>
                            <small class="text-muted">
                                {{ $p->tanggal_mulai ?? '-' }} <br>
                                s/d <br>
                                {{ $p->tanggal_selesai ?? '-' }}
                            </small>
                        </td>

                        {{-- Dokumen --}}
                        <td>
                            @if($p->dokumen)
                                <a href="{{ asset('storage/' . $p->dokumen) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-text"></i> Lihat
                                </a>
                            @else
                                <span class="badge text-bg-light text-muted">Tidak ada</span>
                            @endif
                        </td>

                        {{-- Tombol Aksi --}}
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('proyek.edit', $p) }}" class="btn btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('proyek.destroy', $p) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                Belum ada data proyek.
                            </div>
                            <a href="{{ route('proyek.create') }}" class="btn btn-primary btn-sm mt-2">
                                Tambah Proyek Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="card-footer border-0 d-flex justify-content-between align-items-center">
                <small class="text-muted">Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</small>
                {{ $items->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
