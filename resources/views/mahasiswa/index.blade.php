@extends('layout.app')

@section('title','Data Mahasiswa')
@section('page_title','Data Mahasiswa')
@section('page_subtitle','Kelola data mahasiswa dan dosen pembimbing')

@section('content')
    {{-- HEADER KARTU ATAS --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between gap-3 align-items-center">
            <div>
                <h5 class="card-title mb-1">Daftar Mahasiswa</h5>
                <p class="text-muted mb-0">
                    Menampilkan {{ $items->count() }} dari total {{ $items->total() }} mahasiswa.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus"></i> Mahasiswa Baru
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
                    <th style="width:80px;">Foto</th>
                    <th>Nama & NPM</th>
                    <th>Email</th>
                    <th>Dosen Pembimbing</th>
                    <th style="width:150px;" class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($items as $m)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}
                        </td>
                        <td>
                            @if($m->foto)
                                <img src="{{ asset('storage/'.$m->foto) }}"
                                     alt="Foto {{ $m->nama }}"
                                     class="rounded-circle"
                                     style="width:52px;height:52px;object-fit:cover;">
                            @else
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                     style="width:52px;height:52px;">
                                    <i class="bi bi-person text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $m->nama }}</div>
                            <small class="text-muted">NPM: {{ $m->npm }}</small>
                        </td>
                        <td>
                            <i class="bi bi-envelope me-1 text-muted"></i>
                            {{ $m->email }}
                        </td>
                        <td>
                            @if(optional($m->dosen)->nama)
                                <span class="badge rounded-pill text-bg-primary">
                                    {{ $m->dosen->nama }}
                                </span>
                            @else
                                <span class="text-muted">Belum ada pembimbing</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('mahasiswa.edit', $m) }}"
                                   class="btn btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('mahasiswa.destroy', $m) }}"
                                      onsubmit="return confirm('Yakin menghapus data mahasiswa ini?')">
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
                                Belum ada data mahasiswa.
                            </div>
                            <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-primary mt-2">
                                Tambah Mahasiswa Pertama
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
