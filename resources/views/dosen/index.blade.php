@extends('layout.app')

@section('title','Data Dosen')
@section('page_title','Data Dosen')
@section('page_subtitle','Kelola data dosen pembimbing proyek')

@section('content')
    {{-- HEADER KARTU ATAS --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between gap-3 align-items-center">
            <div>
                <h5 class="card-title mb-1">Daftar Dosen</h5>
                <p class="text-muted mb-0">
                    Menampilkan {{ $items->count() }} dari total {{ $items->total() }} dosen terdaftar.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('dosen.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Dosen Baru
                </a>
            </div>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>Bidang Keahlian</th>
                    <th style="width:150px;" class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($items as $d)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $d->nama }}</div>
                            <small class="text-muted">Dosen pembimbing</small>
                        </td>
                        <td>
                            <span class="badge text-bg-light">{{ $d->nip }}</span>
                        </td>
                        <td>
                            <i class="bi bi-envelope me-1 text-muted"></i>
                            {{ $d->email }}
                        </td>
                        <td>
                            @if($d->bidang_keahlian)
                                <span class="badge rounded-pill text-bg-primary">
                                    {{ $d->bidang_keahlian }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('dosen.edit', $d) }}"
                                   class="btn btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('dosen.destroy', $d) }}"
                                      onsubmit="return confirm('Yakin menghapus dosen ini?')">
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
                        <td colspan="6" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                Belum ada data dosen.
                            </div>
                            <a href="{{ route('dosen.create') }}" class="btn btn-sm btn-primary mt-2">
                                Tambah Dosen Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="card-footer border-0 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
                </small>
                {{ $items->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
